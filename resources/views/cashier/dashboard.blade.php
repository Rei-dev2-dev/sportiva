@extends('layouts.dashboard')

@section('title', 'Dashboard Kasir')
@section('page_title', 'Dashboard Operasional Kasir')

@section('content')
<div class="row g-4 mb-4">
    <!-- Metrik Kasir -->
    <div class="col-sm-6 col-lg-3">
        <div class="sp-card border-0 p-4">
            <span class="text-muted small fw-semibold text-uppercase">Reservasi Hari Ini</span>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <h3 class="fw-bold text-dark mb-0">{{ $todayBookingsCount }}</h3>
                <div class="bg-primary-subtle text-primary p-2 rounded-circle fs-4">
                    <i class="bi bi-calendar2-event-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="sp-card border-0 p-4">
            <span class="text-muted small fw-semibold text-uppercase">Perlu Verifikasi</span>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <h3 class="fw-bold text-warning mb-0">{{ $pendingVerificationsCount }}</h3>
                <div class="bg-warning-subtle text-warning p-2 rounded-circle fs-4">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="sp-card border-0 p-4">
            <span class="text-muted small fw-semibold text-uppercase">Status DP (Menunggu Lunas)</span>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <h3 class="fw-bold text-info mb-0">{{ $dpPaidCount }}</h3>
                <div class="bg-info-subtle text-info p-2 rounded-circle fs-4">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-3">
        <div class="sp-card border-0 p-4">
            <span class="text-muted small fw-semibold text-uppercase">Pemasukan Hari Ini</span>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <h4 class="fw-bold text-success mb-0">Rp {{ number_format($todayIncome, 0, ',', '.') }}</h4>
                <div class="bg-success-subtle text-success p-2 rounded-circle fs-4">
                    <i class="bi bi-wallet2"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Antrean Verifikasi Bukti Pembayaran -->
    <div class="col-lg-6">
        <div class="sp-card border-0 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Verifikasi Pembayaran Tertunda</h5>
                <span class="badge bg-warning text-dark">{{ $pendingPayments->count() }} Menunggu</span>
            </div>

            <div class="d-flex flex-column gap-3">
                @forelse ($pendingPayments as $p)
                    <div class="p-3 bg-light rounded-3 border">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <strong class="text-dark">{{ $p->booking->court->name }}</strong>
                                <span class="d-block small text-muted font-monospace">{{ $p->booking->booking_code }} &bull; {{ $p->user->name }}</span>
                            </div>
                            <span class="badge bg-danger fs-6">Rp {{ number_format($p->amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                            <span class="small text-muted">{{ $p->method_label }} ({{ strtoupper($p->payment_phase) }})</span>
                            <a href="{{ route('cashier.bookings.show', $p->booking_id) }}" class="btn btn-sm btn-sportiva">
                                Periksa Bukti Bayar <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center py-4 small">Semua bukti pembayaran telah diverifikasi.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Jadwal Lapangan Hari Ini -->
    <div class="col-lg-6">
        <div class="sp-card border-0 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Jadwal Main Hari Ini ({{ date('d M Y') }})</h5>
                <a href="{{ route('cashier.bookings.index', ['date' => date('Y-m-d')]) }}" class="small fw-semibold text-danger">Lihat Semua</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Jam</th>
                            <th>Lapangan</th>
                            <th>Penyewa</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($todaySchedules as $s)
                            <tr>
                                <td class="fw-bold text-danger">{{ substr($s->start_time, 0, 5) }} - {{ substr($s->end_time, 0, 5) }}</td>
                                <td>{{ $s->court->name }}</td>
                                <td>{{ $s->user->name }}</td>
                                <td>{!! $s->status_badge !!}</td>
                                <td>
                                    <a href="{{ route('cashier.bookings.show', $s->id) }}" class="btn btn-sm btn-outline-secondary">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada jadwal hari ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
