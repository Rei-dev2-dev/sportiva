@extends('layouts.dashboard')

@section('title', 'Turnamen Saya')
@section('page_title', 'Turnamen Yang Anda Ikuti')

@section('content')
<div class="sp-card border-0 p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold mb-1">Pendaftaran Turnamen Anda</h5>
            <p class="small text-muted mb-0">Lihat status tim dan persetujuan panitia untuk turnamen yang Anda ikuti.</p>
        </div>
        <a href="{{ route('tournaments.index') }}" class="btn btn-sportiva">
            <i class="bi bi-trophy me-1"></i>Jelajahi Turnamen Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Kode Pendaftaran</th>
                    <th>Turnamen</th>
                    <th>Nama Tim</th>
                    <th>Kategori</th>
                    <th>Biaya Pendaftaran</th>
                    <th>Status Pendaftaran</th>
                    <th>Status Bayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($registrations as $r)
                    <tr>
                        <td class="fw-bold font-monospace">{{ $r->registration_code }}</td>
                        <td>
                            <strong>{{ $r->tournament->title }}</strong>
                            <span class="d-block text-muted" style="font-size: 0.75rem;">
                                {{ $r->tournament->start_date->translatedFormat('d M Y') }} s/d {{ $r->tournament->end_date->translatedFormat('d M Y') }}
                            </span>
                        </td>
                        <td class="fw-bold text-dark">{{ $r->team_name }}</td>
                        <td>
                            <span class="badge bg-danger-subtle text-danger text-uppercase">{{ str_replace('_', ' ', $r->tournament->category) }}</span>
                        </td>
                        <td class="fw-semibold text-danger">Rp {{ number_format($r->total_fee, 0, ',', '.') }}</td>
                        <td>{!! $r->status_badge !!}</td>
                        <td>{!! $r->payment_status_badge !!}</td>
                        <td>
                            <a href="{{ route('member.tournaments.show', $r->id) }}" class="btn btn-sm btn-outline-secondary">
                                Detail Tim
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="bi bi-trophy display-4 d-block mb-3 text-secondary"></i>
                            Anda belum mendaftar pada turnamen apapun.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $registrations->links() }}
    </div>
</div>
@endsection
