@extends('layouts.dashboard')

@section('title', 'Profil Pengguna')
@section('page_title', 'Profil Pengguna')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="sp-card border-0 p-4 p-md-5">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                <div class="bg-danger text-white rounded-circle fs-2 fw-bold d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h4 class="fw-bold mb-0">{{ $user->name }}</h4>
                    <span class="small text-muted">{{ $user->email }}</span>
                    <div class="mt-1">
                        @if ($user->is_member_tetap)
                            <span class="badge bg-warning text-dark"><i class="bi bi-star-fill text-danger me-1"></i>Member Tetap VIP</span>
                        @else
                            <span class="badge bg-secondary">Member Regular</span>
                        @endif
                    </div>
                </div>
            </div>

            <form action="{{ route('member.profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <h5 class="fw-bold mb-3">Informasi Akun</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Nomor WhatsApp / HP</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold text-muted">Alamat Email (Tidak dapat diubah)</label>
                        <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly>
                    </div>
                </div>

                <h5 class="fw-bold mb-3 border-top pt-3">Ganti Password (Kosongkan jika tidak ingin mengubah)</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Password Saat Ini</label>
                        <input type="password" name="current_password" class="form-control" placeholder="••••••••">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Password Baru</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Min. 6 karakter">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Ulangi Password Baru</label>
                        <input type="password" name="new_password_confirmation" class="form-control" placeholder="Ulangi password">
                    </div>
                </div>

                <button type="submit" class="btn btn-sportiva btn-lg w-100 py-3">
                    <i class="bi bi-save2-fill me-2"></i>Simpan Perubahan Profil
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
