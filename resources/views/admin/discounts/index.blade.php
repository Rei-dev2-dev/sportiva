@extends('layouts.dashboard')

@section('title', 'Manajemen Promo & Diskon')
@section('page_title', 'Kelola Diskon & Promo Lapangan')

@section('content')
<div class="sp-card border-0 p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold mb-1">Daftar Diskon & Promo</h5>
            <p class="small text-muted mb-0">Kelola diskon Member Tetap, diskon Off-Peak (jam sepi), dan kode voucher promo.</p>
        </div>
        <a href="{{ route('admin.discounts.create') }}" class="btn btn-sportiva">
            <i class="bi bi-plus-circle me-1"></i>Buat Promo Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Nama Promo</th>
                    <th>Kode Voucher</th>
                    <th>Besaran Potongan</th>
                    <th>Target Diskon</th>
                    <th>Periode Aktif</th>
                    <th>Dipakai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($discounts as $d)
                    <tr>
                        <td>
                            <strong>{{ $d->name }}</strong>
                            @if ($d->min_order_amount > 0)
                                <span class="d-block text-muted" style="font-size: 0.72rem;">Min. Order: Rp {{ number_format($d->min_order_amount, 0, ',', '.') }}</span>
                            @endif
                        </td>
                        <td>
                            @if ($d->code)
                                <span class="badge bg-dark font-monospace">{{ $d->code }}</span>
                            @else
                                <span class="text-muted">(Otomatis)</span>
                            @endif
                        </td>
                        <td class="fw-bold text-danger">
                            {{ $d->type === 'percentage' ? number_format($d->value, 0) . '%' : 'Rp ' . number_format($d->value, 0, ',', '.') }}
                        </td>
                        <td>
                            @if ($d->applies_to === 'member_tetap')
                                <span class="badge bg-warning text-dark"><i class="bi bi-star-fill text-danger me-1"></i>Member Tetap</span>
                            @elseif ($d->applies_to === 'off_peak')
                                <span class="badge bg-info text-dark">
                                    <i class="bi bi-clock me-1"></i>Off-Peak ({{ substr($d->off_peak_start ?? '07:00', 0, 5) }}-{{ substr($d->off_peak_end ?? '15:00', 0, 5) }})
                                </span>
                            @elseif ($d->applies_to === 'promo_code')
                                <span class="badge bg-secondary">Kode Voucher</span>
                            @else
                                <span class="badge bg-light text-dark border">Semua User</span>
                            @endif
                        </td>
                        <td>
                            @if ($d->start_date && $d->end_date)
                                <span>{{ $d->start_date->format('d/m/Y') }} - {{ $d->end_date->format('d/m/Y') }}</span>
                            @else
                                <span class="text-muted">Tanpa Batas</span>
                            @endif
                        </td>
                        <td>{{ $d->current_uses }} kali</td>
                        <td>
                            @if ($d->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Non-Aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.discounts.edit', $d->id) }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.discounts.destroy', $d->id) }}" method="POST" onsubmit="return confirm('Hapus promo ini?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data diskon & promo.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $discounts->links() }}
    </div>
</div>
@endsection
