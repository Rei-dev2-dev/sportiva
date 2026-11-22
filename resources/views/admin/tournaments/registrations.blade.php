@extends('layouts.dashboard')

@section('title', 'Peserta Turnamen: ' . $tournament->title)
@section('page_title', 'Kelola Pendaftaran Peserta Turnamen')

@section('content')
<div class="sp-card border-0 p-4 mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <span class="badge bg-danger mb-1">{{ strtoupper(str_replace('_', ' ', $tournament->category)) }}</span>
            <h5 class="fw-bold mb-1">{{ $tournament->title }}</h5>
            <p class="small text-muted mb-0">Total Pendaftar: <strong>{{ $registrations->total() }} Tim</strong> &bull; Kuota: <strong>{{ $tournament->max_participants }} Tim</strong></p>
        </div>
        <a href="{{ route('admin.tournaments.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Turnamen
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Tim</th>
                    <th>Manajer / Kontak</th>
                    <th>Susunan Pemain</th>
                    <th>Biaya & Bayar</th>
                    <th>Bukti Bayar</th>
                    <th>Status Pendaftaran</th>
                    <th>Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($registrations as $r)
                    <tr>
                        <td class="fw-bold font-monospace">{{ $r->registration_code }}</td>
                        <td>
                            <strong class="text-dark fs-6">{{ $r->team_name }}</strong>
                        </td>
                        <td>
                            <strong>{{ $r->manager_name }}</strong>
                            <span class="d-block text-muted" style="font-size: 0.72rem;">{{ $r->manager_phone }}</span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-dark" data-bs-toggle="modal" data-bs-target="#playersModal{{ $r->id }}">
                                <i class="bi bi-people me-1"></i>Lihat ({{ $r->team->members->count() }} Pemain)
                            </button>

                            <!-- Modal Pemain -->
                            <div class="modal fade" id="playersModal{{ $r->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h6 class="modal-title fw-bold">Susunan Pemain: {{ $r->team_name }}</h6>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-0">
                                            <ul class="list-group list-group-flush small">
                                                @foreach ($r->team->members as $idx => $m)
                                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <span class="badge bg-danger me-2">#{{ $m->jersey_number ?? ($idx+1) }}</span>
                                                            <strong>{{ $m->player_name }}</strong>
                                                        </div>
                                                        <span class="text-muted">{{ $m->position_or_role ?? '-' }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="fw-bold text-dark">Rp {{ number_format($r->total_fee, 0, ',', '.') }}</span>
                            <div class="mt-1">{!! $r->payment_status_badge !!}</div>
                        </td>
                        <td>
                            @if ($r->proof_image)
                                <a href="{{ asset('storage/' . $r->proof_image) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-image"></i> Bukti
                                </a>
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>
                        <td>{!! $r->status_badge !!}</td>
                        <td>
                            <!-- Form Verifikasi Cepat -->
                            <form action="{{ route('admin.tournaments.update-registration-status', $r->id) }}" method="POST" class="d-flex flex-column gap-1">
                                @csrf
                                @method('PUT')
                                <div class="d-flex gap-1">
                                    <select name="status" class="form-select form-select-sm" style="font-size: 0.72rem;">
                                        <option value="registered" {{ $r->status === 'registered' ? 'selected' : '' }}>Pending</option>
                                        <option value="approved" {{ $r->status === 'approved' ? 'selected' : '' }}>Setujui</option>
                                        <option value="rejected" {{ $r->status === 'rejected' ? 'selected' : '' }}>Tolak</option>
                                    </select>
                                    <select name="payment_status" class="form-select form-select-sm" style="font-size: 0.72rem;">
                                        <option value="pending" {{ $r->payment_status === 'pending' ? 'selected' : '' }}>Belum Lunas</option>
                                        <option value="paid" {{ $r->payment_status === 'paid' ? 'selected' : '' }}>Lunas</option>
                                        <option value="rejected" {{ $r->payment_status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-dark btn-sm py-0" style="font-size: 0.72rem;">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada tim yang mendaftar pada turnamen ini.</td>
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
