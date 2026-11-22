@extends('layouts.dashboard')

@section('title', 'Kelola Seluruh Reservasi')
@section('page_title', 'Manajemen Seluruh Reservasi')

@section('content')
<div class="sp-card border-0 p-4">
    <!-- Filter Bar -->
    <form action="{{ route('admin.bookings.index') }}" method="GET" class="row g-2 mb-4 pb-3 border-bottom">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari Kode / Nama / Email..." value="{{ $search }}">
        </div>
        <div class="col-md-2">
            <select name="court_id" class="form-select form-select-sm">
                <option value="">Semua Lapangan</option>
                @foreach ($courts as $c)
                    <option value="{{ $c->id }}" {{ $courtId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="dp_paid" {{ $status === 'dp_paid' ? 'selected' : '' }}>DP Terbayar</option>
                <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>Lunas</option>
                <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Selesai</option>
                <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                <option value="expired" {{ $status === 'expired' ? 'selected' : '' }}>Kedaluwarsa</option>
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="date" class="form-control form-control-sm" value="{{ $date }}">
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sportiva btn-sm flex-grow-1"><i class="bi bi-funnel"></i> Filter</button>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Penyewa</th>
                    <th>Lapangan</th>
                    <th>Jadwal</th>
                    <th>Durasi</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $b)
                    <tr>
                        <td class="fw-bold font-monospace">{{ $b->booking_code }}</td>
                        <td>
                            <strong>{{ $b->user->name }}</strong>
                            <span class="d-block text-muted" style="font-size: 0.72rem;">{{ $b->user->phone }}</span>
                        </td>
                        <td>{{ $b->court->name }}</td>
                        <td>
                            <span>{{ $b->booking_date->translatedFormat('d M Y') }}</span>
                            <span class="d-block text-danger">{{ substr($b->start_time, 0, 5) }} - {{ substr($b->end_time, 0, 5) }}</span>
                        </td>
                        <td>{{ $b->duration_hours }} Jam</td>
                        <td class="fw-bold text-dark">Rp {{ number_format($b->total_amount, 0, ',', '.') }}</td>
                        <td>{!! $b->status_badge !!}</td>
                        <td>
                            <a href="{{ route('admin.bookings.show', $b->id) }}" class="btn btn-sm btn-outline-secondary">
                                Kelola
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">Tidak ada data reservasi ditemukan.</td>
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
