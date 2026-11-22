@extends('layouts.dashboard')

@section('title', 'Pendaftaran Turnamen: ' . $tournament->title)
@section('page_title', 'Formulir Pendaftaran Tim Turnamen')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="sp-card border-0 p-4 p-md-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge bg-danger fs-6">{{ strtoupper(str_replace('_', ' ', $tournament->category)) }}</span>
                <span class="text-muted small">Biaya: <strong class="text-danger fs-6">Rp {{ number_format($tournament->registration_fee, 0, ',', '.') }}</strong></span>
            </div>
            <h3 class="fw-bold mb-2">{{ $tournament->title }}</h3>
            <p class="small text-muted mb-4">Lengkapi data tim dan susunan pemain di bawah ini.</p>

            <form action="{{ route('member.tournaments.store-registration', $tournament->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Informasi Tim & Manajer -->
                <h5 class="fw-bold border-bottom pb-2 mb-3">1. Data Tim & Penanggung Jawab</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Nama Tim / Pasangan</label>
                        <input type="text" name="team_name" class="form-control" value="{{ old('team_name') }}" placeholder="Contoh: Garuda Sport FC" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Nama Manajer / Kapten</label>
                        <input type="text" name="manager_name" class="form-control" value="{{ old('manager_name', auth()->user()->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Nomor WhatsApp Manajer</label>
                        <input type="text" name="manager_phone" class="form-control" value="{{ old('manager_phone', auth()->user()->phone) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Email Manajer</label>
                        <input type="email" name="manager_email" class="form-control" value="{{ old('manager_email', auth()->user()->email) }}" required>
                    </div>
                </div>

                <!-- Susunan Nama Pemain Dinamis -->
                <h5 class="fw-bold border-bottom pb-2 mb-3 d-flex justify-content-between align-items-center">
                    <span>2. Daftar Nama Pemain</span>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="addPlayerRow()">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Pemain
                    </button>
                </h5>

                <div id="playerList" class="mb-4">
                    <!-- Default Player 1 -->
                    <div class="row g-2 mb-2 player-row">
                        <div class="col-md-6">
                            <input type="text" name="players[0][name]" class="form-control form-control-sm" placeholder="Nama Lengkap Pemain 1 (Kapten)" required>
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="players[0][number]" class="form-control form-control-sm" placeholder="No. Punggung">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="players[0][role]" class="form-control form-control-sm" placeholder="Posisi / Peran">
                        </div>
                    </div>
                    <!-- Default Player 2 -->
                    <div class="row g-2 mb-2 player-row">
                        <div class="col-md-6">
                            <input type="text" name="players[1][name]" class="form-control form-control-sm" placeholder="Nama Lengkap Pemain 2" required>
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="players[1][number]" class="form-control form-control-sm" placeholder="No. Punggung">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="players[1][role]" class="form-control form-control-sm" placeholder="Posisi / Peran">
                        </div>
                    </div>
                </div>

                <!-- Bukti Pembayaran Pendaftaran -->
                <h5 class="fw-bold border-bottom pb-2 mb-3">3. Pembayaran Biaya Pendaftaran (Rp {{ number_format($tournament->registration_fee, 0, ',', '.') }})</h5>
                <div class="p-3 bg-light rounded-3 mb-3 small">
                    <span class="text-muted d-block mb-1">Transfer biaya registrasi ke rekening panitia:</span>
                    <strong>BCA: 8820-1234-5678 (a.n. SPORTIVA ARENA MINISO)</strong>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Upload Bukti Transfer (Opsional saat daftar)</label>
                        <input type="file" name="proof_image" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Catatan Tambahan</label>
                        <input type="text" name="notes" class="form-control" placeholder="Contoh: Warna jersey, asal instansi/sekolah">
                    </div>
                </div>

                <button type="submit" class="btn btn-sportiva btn-lg w-100 py-3">
                    <i class="bi bi-send-check-fill me-2"></i>Kirim Formulir Pendaftaran Turnamen
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let playerCount = 2;
    function addPlayerRow() {
        if (playerCount >= 12) {
            alert('Maksimal 12 pemain per pendaftaran.');
            return;
        }
        const container = document.getElementById('playerList');
        const row = document.createElement('div');
        row.className = 'row g-2 mb-2 player-row';
        row.innerHTML = `
            <div class="col-md-6">
                <input type="text" name="players[${playerCount}][name]" class="form-control form-control-sm" placeholder="Nama Lengkap Pemain ${playerCount + 1}" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="players[${playerCount}][number]" class="form-control form-control-sm" placeholder="No. Punggung">
            </div>
            <div class="col-md-3">
                <input type="text" name="players[${playerCount}][role]" class="form-control form-control-sm" placeholder="Posisi / Peran">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-sm btn-outline-secondary w-100" onclick="this.closest('.player-row').remove()"><i class="bi bi-trash"></i></button>
            </div>
        `;
        container.appendChild(row);
        playerCount++;
    }
</script>
@endpush
