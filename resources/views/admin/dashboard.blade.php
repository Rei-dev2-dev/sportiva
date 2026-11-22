@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')
@section('page_title', 'Statistik & Ringkasan Pengelola')

@section('content')
<!-- KPI STATISTIK -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="sp-card border-0 p-4">
            <span class="text-muted small fw-semibold text-uppercase">Total Pendapatan</span>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <h4 class="fw-bold text-success mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                <div class="bg-success-subtle text-success p-2 rounded-circle fs-4">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="sp-card border-0 p-4">
            <span class="text-muted small fw-semibold text-uppercase">Total Reservasi</span>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <h3 class="fw-bold text-dark mb-0">{{ $totalBookings }}</h3>
                <div class="bg-primary-subtle text-primary p-2 rounded-circle fs-4">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="sp-card border-0 p-4">
            <span class="text-muted small fw-semibold text-uppercase">Member Terdaftar</span>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <h3 class="fw-bold text-danger mb-0">{{ $totalMembers }}</h3>
                <div class="bg-danger-subtle text-danger p-2 rounded-circle fs-4">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="sp-card border-0 p-4">
            <span class="text-muted small fw-semibold text-uppercase">Lapangan Aktif</span>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <h3 class="fw-bold text-dark mb-0">{{ $activeCourts }} Court</h3>
                <div class="bg-info-subtle text-info p-2 rounded-circle fs-4">
                    <i class="bi bi-grid-3x3-gap-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GRAFIK CHART.JS -->
<div class="row g-4 mb-4">
    <!-- Chart Pendapatan -->
    <div class="col-lg-8">
        <div class="sp-card border-0 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Tren Pendapatan 7 Hari Terakhir</h5>
                <span class="badge bg-light text-muted border small">Grafik Harian</span>
            </div>
            <div style="height: 300px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Chart Okupansi Lapangan -->
    <div class="col-lg-4">
        <div class="sp-card border-0 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Okupansi per Lapangan</h5>
                <span class="badge bg-light text-muted border small">Total Booking</span>
            </div>
            <div style="height: 300px;">
                <canvas id="courtOccupancyChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- TABEL RESERVASI TERBARU & TURNAMEN -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="sp-card border-0 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Aktivitas Reservasi Terbaru</h5>
                <a href="{{ route('admin.bookings.index') }}" class="small fw-semibold text-danger">Kelola Semua <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Penyewa</th>
                            <th>Lapangan</th>
                            <th>Jadwal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentBookings as $b)
                            <tr>
                                <td class="fw-bold font-monospace">{{ $b->booking_code }}</td>
                                <td>{{ $b->user->name }}</td>
                                <td>{{ $b->court->name }}</td>
                                <td>{{ $b->booking_date->translatedFormat('d M') }} ({{ substr($b->start_time, 0, 5) }}-{{ substr($b->end_time, 0, 5) }})</td>
                                <td class="fw-bold text-danger">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                                <td>{!! $b->status_badge !!}</td>
                                <td>
                                    <a href="{{ route('admin.bookings.show', $b->id) }}" class="btn btn-sm btn-outline-secondary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada reservasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="sp-card border-0 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Turnamen Berjalan</h5>
                <a href="{{ route('admin.tournaments.index') }}" class="small fw-semibold text-danger">Kelola</a>
            </div>

            <div class="d-flex flex-column gap-3">
                @forelse ($activeTournaments as $t)
                    <div class="p-3 bg-light rounded-3 border">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <strong class="text-dark small">{{ $t->title }}</strong>
                            {!! $t->status_badge !!}
                        </div>
                        <div class="small text-muted mb-2">
                            {{ $t->start_date->translatedFormat('d M') }} - {{ $t->end_date->translatedFormat('d M Y') }}
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                            <span class="text-muted">{{ $t->current_participants }}/{{ $t->max_participants }} Tim Terisi</span>
                            <a href="{{ route('admin.tournaments.registrations', $t->id) }}" class="text-danger fw-semibold">
                                Peserta <i class="bi bi-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small text-center py-4">Belum ada turnamen aktif.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // 1. Chart Pendapatan 7 Hari
    const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctxRevenue, {
        type: 'line',
        data: {
            labels: {!! json_encode($revenueDates) !!},
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode($revenueValues) !!},
                borderColor: '#E11D48',
                backgroundColor: 'rgba(225, 29, 72, 0.08)',
                borderWidth: 3,
                fill: true,
                tension: 0.35,
                pointBackgroundColor: '#E11D48',
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(val) {
                            return 'Rp ' + Number(val).toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });

    // 2. Chart Okupansi per Lapangan
    const ctxOccupancy = document.getElementById('courtOccupancyChart').getContext('2d');
    new Chart(ctxOccupancy, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($courtNames) !!},
            datasets: [{
                data: {!! json_encode($courtBookingsCount) !!},
                backgroundColor: [
                    '#E11D48', '#BE123C', '#0F172A', '#334155', '#64748B'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>
@endpush
