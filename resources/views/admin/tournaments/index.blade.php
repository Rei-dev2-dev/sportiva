@extends('layouts.dashboard')

@section('title', 'Manajemen Turnamen')
@section('page_title', 'Kelola Turnamen Olahraga')

@section('content')
<div class="sp-card border-0 p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold mb-1">Daftar Turnamen & Kejuaraan</h5>
            <p class="small text-muted mb-0">Kelola kuota peserta, biaya pendaftaran, aturan turnamen, dan jadwal laga.</p>
        </div>
        <a href="{{ route('admin.tournaments.create') }}" class="btn btn-sportiva">
            <i class="bi bi-plus-circle me-1"></i>Buat Turnamen Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Judul Turnamen</th>
                    <th>Kategori Olahraga</th>
                    <th>Jadwal Pelaksanaan</th>
                    <th>Biaya Daftar</th>
                    <th>Kuota Terisi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tournaments as $t)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $t->banner_url }}" alt="{{ $t->title }}" class="rounded-3 shadow-sm" style="width: 52px; height: 38px; object-fit: cover; flex-shrink: 0;">
                                <div>
                                    <strong class="d-block">{{ $t->title }}</strong>
                                    <span class="d-block text-muted" style="font-size: 0.72rem;">Hadiah: {{ $t->prize_pool ?? 'Trophy & Piagam' }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-danger-subtle text-danger text-uppercase">{{ str_replace('_', ' ', $t->category) }}</span>
                        </td>
                        <td>
                            <span>{{ $t->start_date->translatedFormat('d M Y') }}</span> s/d
                            <span>{{ $t->end_date->translatedFormat('d M Y') }}</span>
                        </td>
                        <td class="fw-bold text-dark">Rp {{ number_format($t->registration_fee, 0, ',', '.') }}</td>
                        <td>
                            <span class="fw-semibold text-danger">{{ $t->current_participants }}</span> / {{ $t->max_participants }} Tim
                        </td>
                        <td>{!! $t->status_badge !!}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.tournaments.registrations', $t->id) }}" class="btn btn-outline-danger" title="Verifikasi Pendaftaran">
                                    <i class="bi bi-people-fill"></i> Peserta
                                </a>
                                <a href="{{ route('admin.tournaments.edit', $t->id) }}" class="btn btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.tournaments.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Hapus turnamen ini?');" class="d-inline">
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
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada turnamen yang dibuat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $tournaments->links() }}
    </div>
</div>
@endsection
