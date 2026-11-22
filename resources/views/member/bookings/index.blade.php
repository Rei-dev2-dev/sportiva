@extends('layouts.dashboard')

@section('title', 'Riwayat Reservasi Lapangan')
@section('page_title', 'Riwayat Reservasi Lapangan')

@section('content')
<div class="sp-card border-0 p-4 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Daftar Reservasi Anda</h5>
            <p class="small text-muted mb-0">Pantau status pembayaran dan voucher sewa lapangan Anda.</p>
        </div>
        <a href="{{ route('member.bookings.create') }}" class="btn btn-sportiva">
            <i class="bi bi-plus-circle me-1"></i>Pesan Lapangan Baru
        </a>
    </div>

    <!-- Filter Status -->
    <div class="d-flex gap-2 flex-wrap mb-4 pb-3 border-bottom">
        <a href="{{ route('member.bookings.index') }}" class="btn {{ empty($status) ? 'btn-sportiva' : 'btn-outline-secondary' }} btn-sm px-3">
            Semua
        </a>
        <a href="{{ route('member.bookings.index', ['status' => 'pending']) }}" class="btn {{ $status === 'pending' ? 'btn-sportiva' : 'btn-outline-secondary' }} btn-sm px-3">
            Menunggu Pembayaran
        </a>
        <a href="{{ route('member.bookings.index', ['status' => 'dp_paid']) }}" class="btn {{ $status === 'dp_paid' ? 'btn-sportiva' : 'btn-outline-secondary' }} btn-sm px-3">
            DP Terbayar
        </a>
        <a href="{{ route('member.bookings.index', ['status' => 'paid']) }}" class="btn {{ $status === 'paid' ? 'btn-sportiva' : 'btn-outline-secondary' }} btn-sm px-3">
            Lunas
        </a>
        <a href="{{ route('member.bookings.index', ['status' => 'completed']) }}" class="btn {{ $status === 'completed' ? 'btn-sportiva' : 'btn-outline-secondary' }} btn-sm px-3">
            Selesai
        </a>
    </div>

    <!-- Tabel Reservasi -->
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Kode Booking</th>
                    <th>Lapangan</th>
                    <th>Tanggal & Waktu</th>
                    <th>Durasi</th>
                    <th>Total Biaya</th>
                    <th>Status</th>
                    <th>Batas Pembayaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($bookings as $b)
                    <tr>
                        <td class="fw-bold font-monospace">{{ $b->booking_code }}</td>
                        <td>
                            <strong>{{ $b->court->name }}</strong>
                            <span class="d-block text-muted" style="font-size: 0.75rem;">{{ $b->court->courtType->name }}</span>
                        </td>
                        <td>
                            <span>{{ $b->booking_date->translatedFormat('d F Y') }}</span>
                            <span class="d-block text-muted">{{ substr($b->start_time, 0, 5) }} - {{ substr($b->end_time, 0, 5) }} WIB</span>
                        </td>
                        <td>{{ $b->duration_hours }} Jam</td>
                        <td>
                            <span class="fw-bold text-danger">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</span>
                            @if ($b->payment_type === 'dp')
                                <span class="d-block text-muted" style="font-size: 0.72rem;">DP: Rp {{ number_format($b->dp_amount, 0, ',', '.') }}</span>
                            @endif
                        </td>
                        <td>{!! $b->status_badge !!}</td>
                        <td>
                            @if ($b->isPending())
                                <span class="text-danger fw-semibold">
                                    <i class="bi bi-clock me-1"></i>{{ $b->payment_deadline->format('d/m H:i') }} WIB
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('member.bookings.show', $b->id) }}" class="btn btn-sm btn-outline-danger">
                                    Detail / Bayar
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x display-4 d-block mb-3 text-secondary"></i>
                            Belum ada riwayat reservasi pada kategori ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
