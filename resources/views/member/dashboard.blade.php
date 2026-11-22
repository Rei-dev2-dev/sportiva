@extends('layouts.dashboard')

@section('title', 'Dashboard Member')
@section('page_title', 'Dashboard Member')

@section('content')
<div class="row g-4 mb-4">
    <!-- Card Status Member -->
    <div class="col-12">
        <div class="sp-card border-0 p-4" style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%); color: white;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="fs-4 fw-bold">Halo, {{ $user->name }}!</span>
                        @if ($user->is_member_tetap)
                            <span class="badge bg-warning text-dark"><i class="bi bi-star-fill text-danger me-1"></i>Member Tetap VIP</span>
                        @else
                            <span class="badge bg-secondary">Member Regular</span>
                        @endif
                    </div>
                    <p class="text-white-50 small mb-0">
                        @if ($user->is_member_tetap)
                            Selamat! Anda berhak mendapatkan diskon otomatis 15% untuk seluruh pemesanan lapangan SPORTIVA.
                        @else
                            Tingkatkan frekuensi bermain Anda untuk mendapatkan status Member Tetap dengan diskon eksklusif 15%!
                        @endif
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('member.bookings.create') }}" class="btn btn-sportiva">
                        <i class="bi bi-plus-circle me-1"></i>Pesan Lapangan
                    </a>
                    <a href="{{ route('tournaments.index') }}" class="btn btn-outline-light">
                        <i class="bi bi-trophy me-1"></i>Ikut Turnamen
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Metrik Statistik -->
    <div class="col-sm-6 col-lg-4">
        <div class="sp-card border-0 p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Reservasi Berjalan</span>
                    <h2 class="fw-bold text-danger mb-0 mt-1">{{ $activeBookingsCount }}</h2>
                </div>
                <div class="bg-danger-subtle text-danger p-3 rounded-circle fs-3">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-4">
        <div class="sp-card border-0 p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Selesai Bermain</span>
                    <h2 class="fw-bold text-success mb-0 mt-1">{{ $completedBookingsCount }}</h2>
                </div>
                <div class="bg-success-subtle text-success p-3 rounded-circle fs-3">
                    <i class="bi bi-flag-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-4">
        <div class="sp-card border-0 p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small fw-semibold text-uppercase">Turnamen Diikuti</span>
                    <h2 class="fw-bold text-dark mb-0 mt-1">{{ $tournamentsCount }}</h2>
                </div>
                <div class="bg-primary-subtle text-primary p-3 rounded-circle fs-3">
                    <i class="bi bi-trophy-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Reservasi Terbaru -->
    <div class="col-lg-8">
        <div class="sp-card border-0 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Reservasi Terakhir</h5>
                <a href="{{ route('member.bookings.index') }}" class="small fw-semibold text-danger">Lihat Semua <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small">
                        <tr>
                            <th>Kode</th>
                            <th>Lapangan</th>
                            <th>Jadwal</th>
                            <th>Total Tagihan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse ($recentBookings as $b)
                            <tr>
                                <td class="fw-bold font-monospace">{{ $b->booking_code }}</td>
                                <td>
                                    <strong>{{ $b->court->name }}</strong>
                                    <span class="d-block text-muted" style="font-size: 0.75rem;">{{ $b->court->courtType->name }}</span>
                                </td>
                                <td>
                                    <span>{{ $b->booking_date->translatedFormat('d M Y') }}</span>
                                    <span class="d-block text-muted">{{ substr($b->start_time, 0, 5) }} - {{ substr($b->end_time, 0, 5) }}</span>
                                </td>
                                <td class="fw-bold text-danger">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                                <td>{!! $b->status_badge !!}</td>
                                <td>
                                    <a href="{{ route('member.bookings.show', $b->id) }}" class="btn btn-sm btn-outline-secondary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada aktivitas reservasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Notifikasi & Pengumuman -->
    <div class="col-lg-4">
        <div class="sp-card border-0 p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-bell-fill text-danger me-2"></i>Pemberitahuan</h5>

            <div class="d-flex flex-column gap-3">
                @forelse ($notifications as $n)
                    <div class="p-3 bg-light rounded-3 border-start border-danger border-3">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <strong class="small text-dark">{{ $n->title }}</strong>
                            <span class="text-muted" style="font-size: 0.7rem;">{{ $n->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="small text-muted mb-0">{{ $n->message }}</p>
                    </div>
                @empty
                    <p class="small text-muted text-center py-3">Tidak ada notifikasi baru.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
