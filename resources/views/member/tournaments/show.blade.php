@extends('layouts.dashboard')

@section('title', 'Detail Pendaftaran Turnamen - ' . $registration->team_name)
@section('page_title', 'Detail Pendaftaran Turnamen')

@section('content')
<div class="row g-4 justify-content-center">
    <div class="col-lg-8">
        <div class="sp-card border-0 p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge bg-danger fs-6 font-monospace">{{ $registration->registration_code }}</span>
                {!! $registration->status_badge !!}
            </div>

            <h3 class="fw-bold mb-1">{{ $registration->team_name }}</h3>
            <p class="text-secondary small mb-4">Turnamen: <strong>{{ $registration->tournament->title }}</strong></p>

            <div class="row g-3 p-3 bg-light rounded-3 mb-4 small">
                <div class="col-sm-6">
                    <span class="text-muted d-block">Manajer Tim:</span>
                    <strong>{{ $registration->manager_name }}</strong>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted d-block">WhatsApp:</span>
                    <strong>{{ $registration->manager_phone }}</strong>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted d-block">Biaya Pendaftaran:</span>
                    <strong class="text-danger fs-6">Rp {{ number_format($registration->total_fee, 0, ',', '.') }}</strong>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted d-block">Status Pembayaran:</span>
                    {!! $registration->payment_status_badge !!}
                </div>
            </div>

            <!-- Daftar Anggota Tim -->
            <h5 class="fw-bold border-bottom pb-2 mb-3">Susunan Pemain Terdaftar</h5>
            <div class="table-responsive mb-4">
                <table class="table table-sm table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 40px;">No</th>
                            <th>Nama Pemain</th>
                            <th>No. Punggung</th>
                            <th>Posisi / Peran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($registration->team->members as $index => $m)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark">{{ $m->player_name }}</td>
                                <td>{{ $m->jersey_number ?? '-' }}</td>
                                <td>{{ $m->position_or_role ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-muted text-center py-2">Belum ada daftar pemain.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($registration->proof_image)
                <div class="p-3 bg-light rounded-3 border mb-3">
                    <span class="small text-muted d-block mb-2">Bukti Pembayaran Pendaftaran:</span>
                    <a href="{{ $registration->proof_url }}" target="_blank">
                        <img src="{{ $registration->proof_url }}" alt="Bukti Transfer" class="img-fluid rounded border shadow-sm mb-2" style="max-height: 180px; object-fit: contain;">
                    </a>
                    <div>
                        <a href="{{ $registration->proof_url }}" target="_blank" class="small text-danger fw-semibold text-decoration-none">
                            <i class="bi bi-arrows-fullscreen me-1"></i>Buka Ukuran Penuh
                        </a>
                    </div>
                </div>
            @endif

            <div class="mt-4 pt-3 border-top">
                <a href="{{ route('member.tournaments.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Turnamen
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
