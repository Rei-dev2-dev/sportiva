@extends('layouts.dashboard')

@section('title', 'Manajemen Lapangan Olahraga')
@section('page_title', 'Manajemen Lapangan Olahraga')

@section('content')
<div class="sp-card border-0 p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold mb-1">Daftar Lapangan SPORTIVA</h5>
            <p class="small text-muted mb-0">Kelola tarif per jam, tipe lantai, status ketersediaan, dan jadwal operasional.</p>
        </div>
        <a href="{{ route('admin.courts.create') }}" class="btn btn-sportiva">
            <i class="bi bi-plus-circle me-1"></i>Tambah Lapangan Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Lapangan</th>
                    <th>Kategori</th>
                    <th>Tipe Permukaan / Lantai</th>
                    <th>Tarif Normal</th>
                    <th>Tarif Weekend</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($courts as $court)
                    <tr>
                        <td class="fw-bold font-monospace">{{ $court->code }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $court->image_url }}" alt="{{ $court->name }}" class="rounded-3 shadow-sm" style="width: 52px; height: 38px; object-fit: cover; flex-shrink: 0;">
                                <div>
                                    <strong class="d-block">{{ $court->name }}</strong>
                                    <span class="text-muted small">{{ $court->floor_type }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-danger-subtle text-danger">{{ $court->courtType->name }}</span>
                        </td>
                        <td>{{ $court->floor_type }}</td>
                        <td class="fw-bold text-dark">Rp {{ number_format($court->price_per_hour, 0, ',', '.') }}/jam</td>
                        <td>
                            @if ($court->weekend_price_per_hour)
                                <span class="fw-semibold text-danger">Rp {{ number_format($court->weekend_price_per_hour, 0, ',', '.') }}/jam</span>
                            @else
                                <span class="text-muted">Sama</span>
                            @endif
                        </td>
                        <td>
                            @if ($court->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Non-Aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.courts.edit', $court->id) }}" class="btn btn-outline-secondary" title="Edit & Jadwal">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.courts.destroy', $court->id) }}" method="POST" onsubmit="return confirm('Hapus lapangan ini?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data lapangan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $courts->links() }}
    </div>
</div>
@endsection
