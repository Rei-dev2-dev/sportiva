@extends('layouts.app')

@section('title', 'Katalog Lapangan Olahraga - SPORTIVA Lapangan Miniso')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom">
        <div>
            <h2 class="fw-bold mb-1">Katalog Lapangan Olahraga</h2>
            <p class="text-secondary small mb-0">Pilih lapangan futsal atau badminton terbaik berstandar BWF dan FIFA.</p>
        </div>

        <!-- Filter Tipe Olahraga -->
        <div class="d-flex gap-2 mt-3 mt-md-0 flex-wrap">
            <a href="{{ route('courts.index') }}" class="btn {{ empty($typeSlug) ? 'btn-sportiva' : 'btn-outline-secondary' }} btn-sm px-3 py-2">
                Semua Kategori
            </a>
            @foreach ($courtTypes as $type)
                <a href="{{ route('courts.index', ['type' => $type->slug]) }}" class="btn {{ $typeSlug === $type->slug ? 'btn-sportiva' : 'btn-outline-secondary' }} btn-sm px-3 py-2">
                    <i class="bi {{ $type->icon }} me-1"></i>{{ $type->name }}
                </a>
            @endforeach
        </div>
    </div>

    @include('partials.flash')

    <div class="row g-4">
        @forelse ($courts as $court)
            <div class="col-md-6 col-lg-4">
                <div class="sp-card sp-card-interactive h-100 d-flex flex-column overflow-hidden border">
                    <div class="court-card-img-wrapper">
                        <img src="{{ $court->image_url }}" alt="{{ $court->name }}" class="court-card-img" loading="lazy">
                        <span class="badge bg-danger position-absolute top-0 start-0 m-3 shadow-sm">{{ $court->courtType->name }}</span>
                        <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-3 font-monospace">{{ $court->code }}</span>
                    </div>

                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold mb-0 text-dark">{{ $court->name }}</h5>
                        </div>
                        <p class="small text-muted mb-2"><i class="bi bi-layers me-1 text-danger"></i>Lantai: {{ $court->floor_type }}</p>
                        <p class="small text-secondary mb-4">{{ Str::limit($court->description, 100) }}</p>

                        <div class="mt-auto pt-3 border-top">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="text-muted small d-block leading-none">Tarif Weekday</span>
                                    <span class="fs-5 fw-bold text-danger">Rp {{ number_format($court->price_per_hour, 0, ',', '.') }}</span>
                                    <span class="small text-muted">/jam</span>
                                </div>
                                @if ($court->weekend_price_per_hour)
                                    <div class="text-end">
                                        <span class="text-muted small d-block leading-none">Tarif Weekend</span>
                                        <span class="fw-bold text-dark">Rp {{ number_format($court->weekend_price_per_hour, 0, ',', '.') }}</span>
                                        <span class="small text-muted">/jam</span>
                                    </div>
                                @endif
                            </div>

                            <a href="{{ route('courts.show', $court->id) }}" class="btn btn-sportiva w-100">
                                <i class="bi bi-calendar2-range me-2"></i>Lihat Jadwal & Pesan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center text-muted">
                <i class="bi bi-inbox display-3 d-block mb-3 text-secondary"></i>
                <h5>Tidak ada lapangan ditemukan</h5>
                <p class="small">Silakan pilih kategori lain.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-5 d-flex justify-content-center">
        {{ $courts->links() }}
    </div>
</div>
@endsection
