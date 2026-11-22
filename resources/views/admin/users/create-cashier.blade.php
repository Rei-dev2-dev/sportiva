@extends('layouts.dashboard')

@section('title', 'Tambah Akun Kasir Baru')
@section('page_title', 'Tambah Akun Staf Kasir')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="sp-card border-0 p-4 p-md-5">
            <h5 class="fw-bold mb-3 border-bottom pb-2">Data Akun Kasir Baru</h5>
            <p class="small text-muted mb-4">Kasir dapat memverifikasi bukti pembayaran, mengubah status reservasi, dan mencetak nota resmi.</p>

            <form action="{{ route('admin.users.store-cashier') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Nama Lengkap Kasir</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Kasir Shift Pagi" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Alamat Email Login</label>
                    <input type="email" name="email" class="form-control" placeholder="kasir2@sportiva.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Nomor WhatsApp / HP</label>
                    <input type="text" name="phone" class="form-control" placeholder="081234567890" required>
                </div>
                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <label class="form-label small fw-semibold text-muted">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold text-muted">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-sportiva flex-grow-1 py-2">
                        <i class="bi bi-save me-1"></i>Buat Akun Kasir
                    </button>
                    <a href="{{ route('admin.users.index', ['role' => 'cashier']) }}" class="btn btn-outline-secondary py-2">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
