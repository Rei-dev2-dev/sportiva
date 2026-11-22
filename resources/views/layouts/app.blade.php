<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SPORTIVA - Arena Olahraga & Turnamen Lapangan Miniso')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Custom Sportiva CSS -->
    <link rel="stylesheet" href="{{ asset('css/sportiva.css') }}">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sp-navbar sticky-top py-3">
        <div class="container">
            <a class="navbar-brand sp-brand" href="{{ route('home') }}">
                <span class="brand-badge"><i class="bi bi-lightning-charge-fill"></i></span>
                <div>
                    <span>SPORTIVA</span>
                    <span class="brand-sub">LAPANGAN MINISO</span>
                </div>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-semibold">
                    <li class="nav-item">
                        <a class="nav-link px-3 {{ request()->routeIs('home') ? 'text-danger' : 'text-dark' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 {{ request()->routeIs('courts.*') ? 'text-danger' : 'text-dark' }}" href="{{ route('courts.index') }}">Lapangan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 {{ request()->routeIs('tournaments.*') ? 'text-danger' : 'text-dark' }}" href="{{ route('tournaments.index') }}">Turnamen</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-sportiva-dark dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i>
                                <span>{{ Auth::user()->name }}</span>
                                <span class="badge bg-danger ms-1 text-uppercase">{{ Auth::user()->role }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2">
                                @if (Auth::user()->isAdmin())
                                    <li><a class="dropdown-item py-2" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2 text-danger"></i>Dashboard Admin</a></li>
                                @elseif (Auth::user()->isCashier())
                                    <li><a class="dropdown-item py-2" href="{{ route('cashier.dashboard') }}"><i class="bi bi-cash-coin me-2 text-danger"></i>Dashboard Kasir</a></li>
                                @else
                                    <li><a class="dropdown-item py-2" href="{{ route('member.dashboard') }}"><i class="bi bi-grid-fill me-2 text-danger"></i>Dashboard Member</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('member.bookings.index') }}"><i class="bi bi-calendar2-check me-2 text-danger"></i>Reservasi Saya</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('member.profile.index') }}"><i class="bi bi-person me-2 text-danger"></i>Profil</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sportiva-outline">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-sportiva">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-dark text-white pt-5 pb-4 mt-5 border-top border-secondary">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="sp-brand mb-3 text-white">
                        <span class="brand-badge"><i class="bi bi-lightning-charge-fill"></i></span>
                        <div>
                            <span>SPORTIVA</span>
                            <span class="brand-sub text-secondary">LAPANGAN MINISO</span>
                        </div>
                    </div>
                    <p class="text-secondary small mb-3">
                        Pusat reservasi lapangan olahraga futsal dan badminton premium dengan standar BWF dan FIFA. Dilengkapi fasilitas modern, sistem booking transparan, dan penyelenggaraan turnamen resmi.
                    </p>
                    <div class="d-flex gap-3 text-secondary">
                        <span class="badge bg-secondary"><i class="bi bi-geo-alt-fill me-1"></i>Miniso Arena Lt. 2 & 3</span>
                        <span class="badge bg-secondary"><i class="bi bi-clock-fill me-1"></i>07:00 - 23:00 WIB</span>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h6 class="text-white fw-bold mb-3">Navigasi</h6>
                    <ul class="list-unstyled small text-secondary">
                        <li class="mb-2"><a href="{{ route('home') }}" class="text-secondary text-decoration-none">Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('courts.index') }}" class="text-secondary text-decoration-none">Katalog Lapangan</a></li>
                        <li class="mb-2"><a href="{{ route('tournaments.index') }}" class="text-secondary text-decoration-none">Turnamen Olahraga</a></li>
                        <li class="mb-2"><a href="{{ route('login') }}" class="text-secondary text-decoration-none">Masuk / Daftar</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold mb-3">Fasilitas Arena</h6>
                    <ul class="list-unstyled small text-secondary">
                        <li class="mb-2"><i class="bi bi-check2 text-danger me-2"></i>Lantai Vinyl Taraflex & Rumput Sintetis</li>
                        <li class="mb-2"><i class="bi bi-check2 text-danger me-2"></i>Karpet Badminton Standar BWF</li>
                        <li class="mb-2"><i class="bi bi-check2 text-danger me-2"></i>Lampu Glare-Free 500 Lux</li>
                        <li class="mb-2"><i class="bi bi-check2 text-danger me-2"></i>Kantin, Shower Room, & Musholla</li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold mb-3">Kontak & Reservasi</h6>
                    <p class="small text-secondary mb-2"><i class="bi bi-whatsapp text-success me-2"></i>+62 812-3456-7890 (Customer Care)</p>
                    <p class="small text-secondary mb-2"><i class="bi bi-envelope text-danger me-2"></i>kontak@sportiva-arena.com</p>
                    <p class="small text-secondary mb-3"><i class="bi bi-geo text-warning me-2"></i>Jl. Miniso Sport Center No. 88, Pusat Olahraga</p>
                </div>
            </div>

            <hr class="border-secondary my-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-secondary">
                <p class="mb-0">&copy; {{ date('Y') }} SPORTIVA - Lapangan Miniso. Seluruh hak cipta dilindungi.</p>
                <p class="mb-0">Sistem Reservasi & Turnamen Olahraga Terpadu</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
