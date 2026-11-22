@extends('layouts.dashboard')

@section('title', 'Riwayat Transaksi Kasir')
@section('page_title', 'Riwayat Transaksi & Pembayaran')

@section('content')
<div class="sp-card border-0 p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold mb-1">Riwayat Seluruh Transaksi</h5>
            <p class="small text-muted mb-0">Catatan pembayaran DP, pelunasan, maupun bayar lunas.</p>
        </div>

        <form action="{{ route('cashier.payments.index') }}" method="GET" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Disetujui</option>
                <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <input type="date" name="date" class="form-control form-control-sm" value="{{ $date }}">
            <button type="submit" class="btn btn-sportiva btn-sm">Filter</button>
            <a href="{{ route('cashier.payments.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-counterclockwise"></i></a>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Kode Pembayaran</th>
                    <th>Kode Booking</th>
                    <th>Penyewa</th>
                    <th>Nominal</th>
                    <th>Fase Bayar</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Waktu Transaksi</th>
                    <th>Verifikator</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $p)
                    <tr>
                        <td class="fw-bold font-monospace">{{ $p->payment_code }}</td>
                        <td>
                            <a href="{{ route('cashier.bookings.show', $p->booking_id) }}" class="fw-bold text-danger text-decoration-none font-monospace">
                                {{ $p->booking->booking_code }}
                            </a>
                        </td>
                        <td>{{ $p->user->name }}</td>
                        <td class="fw-bold text-dark">Rp {{ number_format($p->amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-secondary text-uppercase">{{ $p->payment_phase }}</span></td>
                        <td>{{ $p->method_label }}</td>
                        <td>{!! $p->status_badge !!}</td>
                        <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $p->verifier ? $p->verifier->name : '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            Tidak ada riwayat transaksi ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $payments->links() }}
    </div>
</div>
@endsection
