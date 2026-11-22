@extends('layouts.app')

@section('title', 'Turnamen & Kejuaraan Olahraga - SPORTIVA Lapangan Miniso')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom">
        <div>
            <span class="badge bg-danger mb-1">KOMPETISI RESMI</span>
            <h2 class="fw-bold mb-1">Turnamen Olahraga Arena Miniso</h2>
            <p class="text-secondary small mb-0">Uji kemampuan tim Anda dalam kompetisi futsal dan kejuaraan bulu tangkis bergengsi.</p>
        </div>

        <!-- Filter Kategori -->
        <div class="d-flex gap-2 mt-3 mt-md-0 flex-wrap">
            <a href="{{ route('tournaments.index') }}" class="btn {{ empty($category) ? 'btn-sportiva' : 'btn-outline-secondary' }} btn-sm px-3 py-2">
                Semua Kategori
            </a>
            <a href="{{ route('tournaments.index', ['category' => 'futsal']) }}" class="btn {{ $category === 'futsal' ? 'btn-sportiva' : 'btn-outline-secondary' }} btn-sm px-3 py-2">
                <i class="bi bi-futbol me-1"></i>Futsal
            </a>
            <a href="{{ route('tournaments.index', ['category' => 'badminton_ganda']) }}" class="btn {{ $category === 'badminton_ganda' ? 'btn-sportiva' : 'btn-outline-secondary' }} btn-sm px-3 py-2">
                <i class="bi bi-trophy me-1"></i>Badminton Ganda
            </a>
            <a href="{{ route('tournaments.index', ['category' => 'badminton_tunggal']) }}" class="btn {{ $category === 'badminton_tunggal' ? 'btn-sportiva' : 'btn-outline-secondary' }} btn-sm px-3 py-2">
                <i class="bi bi-person-fill me-1"></i>Badminton Tunggal
            </a>
        </div>
    </div>

    @include('partials.flash')

    <div class="row g-4">
        @forelse ($tournaments as $t)
            <div class="col-lg-6">
                <div class="sp-card sp-card-interactive border-0 overflow-hidden h-100 d-flex flex-column justify-content-between shadow-sm">
                    <div class="tournament-card-img-wrapper">
                        <img src="{{ $t->banner_url }}" alt="{{ $t->title }}" class="tournament-card-img" loading="lazy">
                        <span class="badge bg-danger position-absolute top-0 start-0 m-3 shadow-sm">
                            {{ strtoupper(str_replace('_', ' ', $t->category)) }}
                        </span>
                        <div class="position-absolute bottom-0 end-0 m-3">
                            {!! $t->status_badge !!}
                        </div>
                    </div>

                    <div class="p-4 d-flex flex-column flex-grow-1 justify-content-between">
                        <div>
                            <h4 class="fw-bold mb-2 text-dark">{{ $t->title }}</h4>
                            <p class="small text-muted mb-4">{{ Str::limit($t->description, 160) }}</p>

                            <div class="row g-3 p-3 bg-light rounded-3 mb-4 small text-secondary">
                                <div class="col-sm-6">
                                    <i class="bi bi-calendar-check text-danger me-2"></i><strong>Jadwal:</strong><br>
                                    {{ $t->start_date->translatedFormat('d M Y') }} s/d {{ $t->end_date->translatedFormat('d M Y') }}
                                </div>
                                <div class="col-sm-6">
                                    <i class="bi bi-trophy-fill text-warning me-2"></i><strong>Total Hadiah:</strong><br>
                                    {{ $t->prize_pool ?? 'Trophy & Piagam' }}
                                </div>
                                <div class="col-sm-6">
                                    <i class="bi bi-cash-stack text-success me-2"></i><strong>Biaya Registrasi:</strong><br>
                                    Rp {{ number_format($t->registration_fee, 0, ',', '.') }} / tim
                                </div>
                                <div class="col-sm-6">
                                    <i class="bi bi-people-fill text-info me-2"></i><strong>Kuota Peserta:</strong><br>
                                    {{ $t->current_participants }} dari {{ $t->max_participants }} Tim Terisi
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 pt-2 border-top">
                            <a href="{{ route('tournaments.show', $t->slug) }}" class="btn btn-sportiva flex-grow-1">
                                <i class="bi bi-info-circle me-1"></i>Lihat Detail & Aturan
                            </a>
                            @if ($t->isRegistrationOpen())
                                <a href="{{ route('member.tournaments.register', $t->id) }}" class="btn btn-sportiva-dark">
                                    <i class="bi bi-pencil-square me-1"></i>Daftar
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center text-muted">
                <i class="bi bi-trophy display-3 d-block mb-3 text-secondary"></i>
                <h5>Belum ada turnamen dalam kategori ini</h5>
                <p class="small">Silakan pantau berkala untuk jadwal turnamen mendatang.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $tournaments->links() }}
    </div>
</div>
@endsection
