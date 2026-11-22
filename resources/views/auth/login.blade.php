@extends('layouts.app')

@section('title', 'Masuk ke Akun - SPORTIVA Lapangan Miniso')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            <div class="card sp-card border-0 p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="sp-brand justify-content-center mb-2">
                        <span class="brand-badge fs-5"><i class="bi bi-lightning-charge-fill"></i></span>
                        <span class="fs-3">SPORTIVA</span>
                    </div>
                    <h4 class="fw-bold mb-1">Selamat Datang Kembali</h4>
                    <p class="text-muted small">Masuk untuk memesan lapangan atau mengelola turnamen.</p>
                </div>

                @include('partials.flash')

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                            <input type="email" class="form-control bg-light border-start-0 @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="password" class="form-label fw-semibold small mb-0">Password</label>
                        </div>
                        <div class="input-group mt-1">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
                            <input type="password" class="form-control bg-light border-start-0 @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat saya di perangkat ini</label>
                    </div>

                    <button type="submit" class="btn btn-sportiva w-100 py-2 mb-3">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk Sekarang
                    </button>

                    <div class="text-center small text-muted">
                        Belum punya akun? <a href="{{ route('register') }}" class="fw-bold text-danger">Daftar Akun Baru</a>
                    </div>
                </form>

                <!-- Quick Login Demo Credentials Card -->
                <div class="mt-4 pt-4 border-top">
                    <p class="small fw-bold text-muted mb-2 text-center text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                        <i class="bi bi-key-fill text-warning me-1"></i>Akun Demo Tersedia (Klik untuk isi otomatis)
                    </p>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary text-start" onclick="fillLogin('admin@sportiva.com', 'password')">
                            <span class="badge bg-danger me-1">Admin</span> admin@sportiva.com (pass: password)
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary text-start" onclick="fillLogin('kasir@sportiva.com', 'password')">
                            <span class="badge bg-primary me-1">Kasir</span> kasir@sportiva.com (pass: password)
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary text-start" onclick="fillLogin('reza@gmail.com', 'password')">
                            <span class="badge bg-warning text-dark me-1">VIP Member</span> reza@gmail.com (pass: password)
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary text-start" onclick="fillLogin('budi@gmail.com', 'password')">
                            <span class="badge bg-secondary me-1">Regular</span> budi@gmail.com (pass: password)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function fillLogin(email, password) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = password;
    }
</script>
@endpush
