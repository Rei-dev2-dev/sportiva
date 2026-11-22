@extends('layouts.app')

@section('title', 'SPORTIVA - Arena Olahraga Futsal & Badminton Lapangan Miniso')

@section('content')
<!-- HERO SECTION -->
<section class="hero-gradient py-5 py-lg-6">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-2 bg-white px-3 py-1 rounded-pill border shadow-sm mb-3">
                    <span class="badge bg-danger rounded-pill"><i class="bi bi-star-fill"></i> RESMI</span>
                    <span class="small fw-semibold text-dark">Sistem Reservasi Arena Miniso Standar Internasional</span>
                </div>
                <h1 class="display-4 fw-extrabold mb-3 text-dark">
                    Booking Lapangan Futsal & Badminton Lebih Cepat & <span class="text-danger">Bebas Bentrok</span>
                </h1>
                <p class="lead text-secondary mb-4">
                    Rasakan sensasi bermain di atas lantai vinyl Taraflex dan karpet BWF bersertifikat. Kalender ketersediaan real-time, sistem DP fleksibel, dan ikuti turnamen bergengsi musim ini.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('courts.index') }}" class="btn btn-sportiva btn-lg px-4 py-3">
                        <i class="bi bi-calendar-check me-2"></i>Pesan Lapangan Sekarang
                    </a>
                    <a href="{{ route('tournaments.index') }}" class="btn btn-sportiva-outline btn-lg px-4 py-3">
                        <i class="bi bi-trophy me-2"></i>Lihat Turnamen Terbuka
                    </a>
                </div>

                <div class="row mt-5 pt-3 border-top g-4">
                    <div class="col-4">
                        <h4 class="fw-bold mb-0 text-dark">5</h4>
                        <p class="small text-muted mb-0">Court Premium</p>
                    </div>
                    <div class="col-4">
                        <h4 class="fw-bold mb-0 text-danger">100%</h4>
                        <p class="small text-muted mb-0">Anti Double-Booking</p>
                    </div>
                    <div class="col-4">
                        <h4 class="fw-bold mb-0 text-dark">07 - 23</h4>
                        <p class="small text-muted mb-0">Jam Operasional</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <!-- HERO BANNER SHOWCASE -->
                <div class="hero-banner-frame mb-4 position-relative">
                    <img src="{{ asset('images/hero/hero-arena.jpg') }}" alt="SPORTIVA Arena Lapangan Miniso" class="hero-banner-img">
                    <div class="position-absolute bottom-0 start-0 w-100 p-3" style="background: linear-gradient(180deg, transparent 0%, rgba(15, 23, 42, 0.85) 100%);">
                        <span class="badge bg-danger mb-1"><i class="bi bi-geo-alt-fill me-1"></i>Miniso Sport Center Lt. 2 & 3</span>
                        <h6 class="text-white fw-bold mb-0">Arena Standar Nasional & Internasional</h6>
                    </div>
                </div>

                <div class="card sp-card border-0 p-4 shadow-lg position-relative overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0">Cek Jadwal Lapangan Cepat</h5>
                        <span class="badge bg-danger-subtle text-danger fw-semibold px-2 py-1 rounded">Live Slot</span>
                    </div>
                    <p class="small text-muted mb-4">Pilih jenis lapangan dan tanggal untuk melihat ketersediaan slot terkini.</p>

                    <form action="{{ route('courts.index') }}" method="GET">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Kategori Olahraga</label>
                            <select name="type" class="form-select bg-light">
                                <option value="">Semua Lapangan (Futsal & Badminton)</option>
                                @foreach ($courtTypes as $type)
                                    <option value="{{ $type->slug }}">{{ $type->name }} ({{ $type->courts->count() }} Lapangan)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-muted">Tanggal Main</label>
                            <input type="date" name="date" class="form-control bg-light" value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}">
                        </div>
                        <button type="submit" class="btn btn-sportiva w-100 py-2">
                            <i class="bi bi-search me-2"></i>Cek Jadwal & Tarif
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KATEGORI OLAHRAGA -->
<section class="py-5 bg-white border-bottom">
    <div class="container py-3">
        <div class="text-center max-w-xl mx-auto mb-5">
            <h6 class="text-danger text-uppercase fw-bold tracking-wider mb-2" style="font-size: 0.8rem;">Pilihan Cabang</h6>
            <h2 class="fw-bold">Fasilitas Olahraga Berkualitas Tinggi</h2>
            <p class="text-secondary small">Lapangan dirancang dengan spesifikasi lantai profesional untuk meredam kejut dan mencegah cedera.</p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach ($courtTypes as $type)
                <div class="col-md-6 col-lg-5">
                    <div class="sp-card p-4 h-100 d-flex flex-column justify-content-between border">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="bg-danger text-white rounded-3 p-3 fs-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                    <i class="bi {{ $type->icon }}"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0">Arena {{ $type->name }}</h4>
                                    <span class="small text-danger fw-semibold">{{ $type->courts->count() }} Lapangan Siap Pakai</span>
                                </div>
                            </div>
                            <p class="text-secondary small mb-4">{{ $type->description }}</p>
                        </div>
                        <a href="{{ route('courts.index', ['type' => $type->slug]) }}" class="btn btn-sportiva-outline w-100">
                            Lihat Court {{ $type->name }} <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- PROMO & DISKON AKTIF -->
@if ($activePromos->count() > 0)
<section class="py-5 bg-light border-bottom">
    <div class="container py-2">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
            <div>
                <h6 class="text-danger text-uppercase fw-bold tracking-wider mb-1" style="font-size: 0.8rem;">Promo & Penawaran</h6>
                <h3 class="fw-bold mb-0">Diskon Spesial Untuk Anda</h3>
            </div>
            <p class="text-muted small mb-0 mt-2 mt-md-0">Diskon otomatis diterapkan saat reservasi memenuhi syarat.</p>
        </div>

        <div class="row g-4">
            @foreach ($activePromos as $promo)
                <div class="col-md-4">
                    <div class="sp-card p-4 h-100 bg-white border-0 shadow-sm position-relative overflow-hidden">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill fw-semibold">
                                @if ($promo->applies_to === 'member_tetap')
                                    <i class="bi bi-star-fill me-1"></i>Member Tetap
                                @elseif ($promo->applies_to === 'off_peak')
                                    <i class="bi bi-clock-history me-1"></i>Off-Peak (Jam Sepi)
                                @else
                                    <i class="bi bi-ticket-perforated-fill me-1"></i>Voucher Promo
                                @endif
                            </span>
                            @if ($promo->code)
                                <span class="badge bg-dark font-monospace">{{ $promo->code }}</span>
                            @endif
                        </div>
                        <h5 class="fw-bold text-dark mb-2">{{ $promo->name }}</h5>
                        <p class="small text-muted mb-3">{{ $promo->description }}</p>
                        <div class="d-flex align-items-baseline gap-2 mt-auto pt-2 border-top">
                            <span class="fs-4 fw-extrabold text-danger">
                                {{ $promo->type === 'percentage' ? number_format($promo->value, 0) . '%' : 'Rp ' . number_format($promo->value, 0, ',', '.') }}
                            </span>
                            <span class="small text-muted">Potongan Harga</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- DAFTAR LAPANGAN PILIHAN -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
            <div>
                <h6 class="text-danger text-uppercase fw-bold tracking-wider mb-1" style="font-size: 0.8rem;">Pilihan Lapangan</h6>
                <h2 class="fw-bold mb-0">Court Populer Siap Pesan</h2>
            </div>
            <a href="{{ route('courts.index') }}" class="btn btn-sportiva-outline mt-3 mt-md-0">
                Lihat Semua Lapangan ({{ $featuredCourts->count() }}) <i class="bi bi-chevron-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach ($featuredCourts as $court)
                <div class="col-md-6 col-lg-3">
                    <div class="sp-card sp-card-interactive h-100 d-flex flex-column overflow-hidden border">
                        <div class="court-card-img-wrapper">
                            <img src="{{ $court->image_url }}" alt="{{ $court->name }}" class="court-card-img" loading="lazy">
                            <span class="badge bg-danger position-absolute top-0 start-0 m-3 shadow-sm">{{ $court->courtType->name }}</span>
                            <span class="badge bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-3 font-monospace">{{ $court->code }}</span>
                        </div>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <h5 class="fw-bold mb-1">{{ $court->name }}</h5>
                            <p class="small text-muted mb-3"><i class="bi bi-layers me-1 text-danger"></i>{{ $court->floor_type }}</p>
                            
                            <div class="mt-auto pt-3 border-top">
                                <div class="d-flex justify-content-between align-items-baseline mb-3">
                                    <div>
                                        <span class="fs-5 fw-bold text-danger">Rp {{ number_format($court->price_per_hour, 0, ',', '.') }}</span>
                                        <span class="small text-muted">/jam</span>
                                    </div>
                                    @if ($court->weekend_price_per_hour)
                                        <span class="badge bg-light text-muted border small" title="Tarif Sabtu & Minggu">
                                            Wkd: Rp {{ number_format($court->weekend_price_per_hour / 1000, 0) }}k
                                        </span>
                                    @endif
                                </div>
                                <a href="{{ route('courts.show', $court->id) }}" class="btn btn-sportiva w-100">
                                    <i class="bi bi-calendar2-week me-1"></i>Cek Jadwal Slot
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FASILITAS OLAHRAGA MODERN -->
<section class="py-5 bg-light border-bottom">
    <div class="container py-3">
        <div class="text-center max-w-xl mx-auto mb-5">
            <h6 class="text-danger text-uppercase fw-bold tracking-wider mb-1" style="font-size: 0.8rem;">Standar Arena</h6>
            <h2 class="fw-bold mb-0">Fasilitas Lengkap & Higienis</h2>
            <p class="text-secondary small mt-2">Kenyamanan atlet dan komunitas olahraga adalah prioritas utama kami di SPORTIVA Miniso.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="sp-card h-100 overflow-hidden border">
                    <div class="facility-card-img-wrapper">
                        <img src="{{ asset('images/facilities/facility-locker.jpg') }}" alt="Ruang Ganti & Shower" class="facility-card-img" loading="lazy">
                    </div>
                    <div class="p-3">
                        <h6 class="fw-bold text-dark mb-1">Ruang Ganti & Shower</h6>
                        <p class="small text-muted mb-0">Loker pribadi aman dan shower air hangat bersih higienis setiap saat.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="sp-card h-100 overflow-hidden border">
                    <div class="facility-card-img-wrapper">
                        <img src="{{ asset('images/facilities/facility-lounge.jpg') }}" alt="Sport Lounge & Cafe" class="facility-card-img" loading="lazy">
                    </div>
                    <div class="p-3">
                        <h6 class="fw-bold text-dark mb-1">Sport Lounge & Cafe</h6>
                        <p class="small text-muted mb-0">Area istirahat sofa santai, water station gratis, dan aneka minuman segar.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="sp-card h-100 overflow-hidden border">
                    <div class="facility-card-img-wrapper">
                        <img src="{{ asset('images/facilities/facility-proshop.jpg') }}" alt="Pro Shop & Rental" class="facility-card-img" loading="lazy">
                    </div>
                    <div class="p-3">
                        <h6 class="fw-bold text-dark mb-1">Pro Shop & Rental</h6>
                        <p class="small text-muted mb-0">Sewa raket badminton profesional, bola futsal FIFA, sepatu, dan rompi tim.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="sp-card h-100 overflow-hidden border">
                    <div class="facility-card-img-wrapper">
                        <img src="{{ asset('images/facilities/facility-lighting.jpg') }}" alt="Lighting & Scoreboard" class="facility-card-img" loading="lazy">
                    </div>
                    <div class="p-3">
                        <h6 class="fw-bold text-dark mb-1">Lighting 500 Lux</h6>
                        <p class="small text-muted mb-0">Lampu arena vertikal anti-silau dan papan skor digital presisi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TURNAMEN OLAHRAGA TERBUKA -->
@if ($tournaments->count() > 0)
<section class="py-5 bg-dark text-white">
    <div class="container py-3">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
            <div>
                <span class="badge bg-danger mb-2">KOMPETISI RESMI</span>
                <h2 class="fw-bold text-white mb-0">Turnamen & Kejuaraan Aktif</h2>
            </div>
            <a href="{{ route('tournaments.index') }}" class="btn btn-outline-light mt-3 mt-md-0">
                Semua Turnamen <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach ($tournaments as $t)
                <div class="col-lg-6">
                    <div class="sp-card bg-secondary bg-opacity-25 border-secondary text-white overflow-hidden h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="tournament-card-img-wrapper">
                                <img src="{{ $t->banner_url }}" alt="{{ $t->title }}" class="tournament-card-img" loading="lazy">
                                <span class="badge bg-danger position-absolute top-0 start-0 m-3">{{ strtoupper(str_replace('_', ' ', $t->category)) }}</span>
                                <span class="badge bg-success position-absolute top-0 end-0 m-3"><i class="bi bi-check-circle me-1"></i>Pendaftaran Buka</span>
                            </div>
                            <div class="p-4">
                                <h4 class="fw-bold text-white mb-2">{{ $t->title }}</h4>
                                <p class="text-white-50 small mb-3">{{ Str::limit($t->description, 140) }}</p>

                                <div class="row g-2 text-white-50 small">
                                    <div class="col-sm-6">
                                        <i class="bi bi-calendar-event text-danger me-2"></i>{{ $t->start_date->translatedFormat('d M Y') }} - {{ $t->end_date->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="col-sm-6">
                                        <i class="bi bi-trophy text-warning me-2"></i>Hadiah: {{ $t->prize_pool }}
                                    </div>
                                    <div class="col-sm-6">
                                        <i class="bi bi-people text-info me-2"></i>Kuota: {{ $t->current_participants }} / {{ $t->max_participants }} Tim
                                    </div>
                                    <div class="col-sm-6">
                                        <i class="bi bi-cash text-success me-2"></i>Biaya: Rp {{ number_format($t->registration_fee, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 pt-0">
                            <a href="{{ route('tournaments.show', $t->slug) }}" class="btn btn-sportiva w-100">
                                Detail & Daftar Tim <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- FITUR UNGGULAN & KEUNGGULAN -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="text-center max-w-xl mx-auto mb-5">
            <h6 class="text-danger text-uppercase fw-bold tracking-wider mb-2" style="font-size: 0.8rem;">Keunggulan Sistem</h6>
            <h2 class="fw-bold">Mengapa Memilih SPORTIVA Lapangan Miniso?</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="sp-card p-4 h-100 text-center">
                    <div class="bg-danger-subtle text-danger rounded-circle mx-auto p-3 d-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-shield-lock-fill fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Pencegahan Double Booking</h5>
                    <p class="text-muted small">Sistem backend dengan locking database transaction menjamin 100% tidak ada jadwal bentrok di slot jam yang sama.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="sp-card p-4 h-100 text-center">
                    <div class="bg-warning-subtle text-warning rounded-circle mx-auto p-3 d-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-cash-coin fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Opsi DP & Pelunasan Kasir</h5>
                    <p class="text-muted small">Meringankan pengguna dengan sistem bayar Down Payment (DP) 50% saat reservasi, dan pelunasan fleksibel di kasir.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="sp-card p-4 h-100 text-center">
                    <div class="bg-success-subtle text-success rounded-circle mx-auto p-3 d-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px;">
                        <i class="bi bi-lightning-charge-fill fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Kalender Interaktif 4 Warna</h5>
                    <p class="text-muted small">Pantau status slot secara langsung: Hijau (Tersedia), Kuning (Menunggu Bayar), Merah (Dipesan), dan Abu-abu (Tutup).</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
