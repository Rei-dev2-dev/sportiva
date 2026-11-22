@extends('layouts.app')

@section('title', $tournament->title . ' - Turnamen SPORTIVA Miniso')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('tournaments.index') }}">Turnamen</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $tournament->title }}</li>
        </ol>
    </nav>

    @include('partials.flash')

    <div class="row g-4">
        <!-- DETAIL TURNAMEN & SYARAT (Kiri) -->
        <div class="col-lg-8">
            <div class="sp-card border-0 overflow-hidden mb-4 shadow-sm">
                <div class="tournament-card-img-wrapper" style="height: 260px;">
                    <img src="{{ $tournament->banner_url }}" alt="{{ $tournament->title }}" class="tournament-card-img" loading="lazy">
                    <span class="badge bg-danger fs-6 px-3 py-2 rounded-pill position-absolute top-0 start-0 m-4 shadow-sm">
                        {{ strtoupper(str_replace('_', ' ', $tournament->category)) }}
                    </span>
                    <div class="position-absolute bottom-0 end-0 m-4">
                        {!! $tournament->status_badge !!}
                    </div>
                </div>

                <div class="p-4 p-md-5">
                    <h2 class="fw-bold text-dark mb-3">{{ $tournament->title }}</h2>
                    <p class="text-secondary mb-4 lead" style="font-size: 1.05rem;">{{ $tournament->description }}</p>

                    <h5 class="fw-bold mb-3 border-bottom pb-2">Peraturan & Ketentuan Turnamen</h5>
                    <div class="bg-light p-4 rounded-3 mb-4">
                        <pre class="mb-0 text-secondary" style="font-family: inherit; white-space: pre-wrap; font-size: 0.95rem;">{{ $tournament->rules ?? 'Peraturan turnamen mengikuti standar resmi federasi olahraga terkait.' }}</pre>
                    </div>

                    <!-- DAFTAR PESERTA YANG TELAH DIVERIFIKASI -->
                    <h5 class="fw-bold mb-3 border-bottom pb-2">Daftar Tim Terdaftar ({{ $tournament->approvedRegistrations->count() }} Tim Terkonfirmasi)</h5>
                    @if ($tournament->approvedRegistrations->count() > 0)
                        <div class="row g-3">
                            @foreach ($tournament->approvedRegistrations as $index => $reg)
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3 border d-flex align-items-center gap-3">
                                        <div class="bg-danger text-white rounded-circle fw-bold d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                            {{ $index + 1 }}
                                        </div>
                                        <div>
                                            <h6 class="fw-bold mb-0 text-dark">{{ $reg->team_name }}</h6>
                                            <span class="small text-muted">Manajer: {{ $reg->manager_name }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted small">Belum ada tim yang menyelesaikan verifikasi administrasi. Jadilah tim pertama yang mendaftar!</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- SIDEBAR INFO & PENDAFTARAN (Kanan) -->
        <div class="col-lg-4">
            <div class="sp-card border-0 p-4 mb-4 sticky-top" style="top: 90px;">
                <h5 class="fw-bold mb-3">Informasi Kompetisi</h5>

                <div class="mb-3">
                    <span class="small text-muted d-block">Biaya Pendaftaran:</span>
                    <span class="fs-4 fw-extrabold text-danger">Rp {{ number_format($tournament->registration_fee, 0, ',', '.') }}</span>
                    <span class="small text-muted">/ tim</span>
                </div>

                <div class="mb-3">
                    <span class="small text-muted d-block">Total Hadiah (Prize Pool):</span>
                    <span class="fw-bold text-dark fs-6">{{ $tournament->prize_pool ?? 'Trophy & Piagam' }}</span>
                </div>

                <div class="mb-3">
                    <span class="small text-muted d-block">Lokasi Pertandingan:</span>
                    <span class="small fw-semibold text-dark"><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $tournament->location }}</span>
                </div>

                <div class="mb-3">
                    <span class="small text-muted d-block">Batas Pendaftaran:</span>
                    <span class="small fw-semibold text-danger"><i class="bi bi-hourglass-split me-1"></i>{{ $tournament->registration_deadline->translatedFormat('d F Y') }}</span>
                </div>

                <div class="mb-4">
                    <span class="small text-muted d-block">Kapasitas Slot Peserta:</span>
                    <div class="progress mt-2 mb-1" style="height: 10px;">
                        @php
                            $pct = ($tournament->current_participants / $tournament->max_participants) * 100;
                        @endphp
                        <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $pct }}%"></div>
                    </div>
                    <span class="small text-muted">{{ $tournament->current_participants }} dari {{ $tournament->max_participants }} tim telah mendaftar</span>
                </div>

                @if ($tournament->isRegistrationOpen())
                    @auth
                        <a href="{{ route('member.tournaments.register', $tournament->id) }}" class="btn btn-sportiva btn-lg w-100 py-3 mb-2">
                            <i class="bi bi-pencil-square me-2"></i>Daftarkan Tim Sekarang
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sportiva btn-lg w-100 py-3 mb-2">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Masuk untuk Mendaftar
                        </a>
                    @endauth
                @else
                    <button class="btn btn-secondary btn-lg w-100 py-3 mb-2" disabled>
                        Pendaftaran Ditutup
                    </button>
                @endif

                <p class="small text-muted text-center mb-0" style="font-size: 0.75rem;">
                    Setelah mengisi form, silakan unggah bukti transfer pendaftaran untuk diverifikasi panitia.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
