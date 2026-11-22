<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - SPORTIVA</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <!-- Custom Sportiva CSS -->
    <link rel="stylesheet" href="{{ asset('css/sportiva.css') }}">
    @stack('styles')
</head>
<body class="bg-light">

    <!-- SIDEBAR -->
    <aside class="sp-sidebar" id="sidebarMenu">
        <div class="sidebar-brand d-flex align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="sp-brand text-white text-decoration-none">
                <span class="brand-badge"><i class="bi bi-lightning-charge-fill"></i></span>
                <div>
                    <span>SPORTIVA</span>
                    <span class="brand-sub text-white-50">LAPANGAN MINISO</span>
                </div>
            </a>
            <button class="btn btn-link text-white d-lg-none p-0" id="closeSidebarBtn">
                <i class="bi bi-x-lg fs-5"></i>
            </button>
        </div>

        <div class="py-3">
            <div class="px-4 mb-2 text-uppercase text-white-50" style="font-size: 0.65rem; letter-spacing: 1px;">
                Menu Utama ({{ Auth::user()->role }})
            </div>

            <ul class="nav flex-column">
                @if (Auth::user()->isAdmin())
                    <!-- ADMIN MENU -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.courts.*') ? 'active' : '' }}" href="{{ route('admin.courts.index') }}">
                            <i class="bi bi-grid-3x3-gap-fill"></i> Kelola Lapangan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}" href="{{ route('admin.bookings.index') }}">
                            <i class="bi bi-calendar2-range-fill"></i> Data Reservasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                            <i class="bi bi-people-fill"></i> Member & Kasir
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.discounts.*') ? 'active' : '' }}" href="{{ route('admin.discounts.index') }}">
                            <i class="bi bi-tags-fill"></i> Diskon & Promo
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.tournaments.*') ? 'active' : '' }}" href="{{ route('admin.tournaments.index') }}">
                            <i class="bi bi-trophy-fill"></i> Turnamen
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                            <i class="bi bi-graph-up-arrow"></i> Laporan & Okupansi
                        </a>
                    </li>

                @elseif (Auth::user()->isCashier())
                    <!-- CASHIER MENU -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('cashier.dashboard') ? 'active' : '' }}" href="{{ route('cashier.dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard Kasir
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('cashier.bookings.*') ? 'active' : '' }}" href="{{ route('cashier.bookings.index') }}">
                            <i class="bi bi-calendar-check-fill"></i> Verifikasi Reservasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('cashier.payments.*') ? 'active' : '' }}" href="{{ route('cashier.payments.index') }}">
                            <i class="bi bi-receipt"></i> Riwayat Transaksi
                        </a>
                    </li>

                @else
                    <!-- MEMBER MENU -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('member.dashboard') ? 'active' : '' }}" href="{{ route('member.dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('member.bookings.create') ? 'active' : '' }}" href="{{ route('member.bookings.create') }}">
                            <i class="bi bi-plus-circle-fill"></i> Booking Lapangan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('member.bookings.index', 'member.bookings.show') ? 'active' : '' }}" href="{{ route('member.bookings.index') }}">
                            <i class="bi bi-calendar-event-fill"></i> Riwayat Reservasi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('member.tournaments.*') ? 'active' : '' }}" href="{{ route('member.tournaments.index') }}">
                            <i class="bi bi-trophy-fill"></i> Turnamen Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('member.profile.*') ? 'active' : '' }}" href="{{ route('member.profile.index') }}">
                            <i class="bi bi-person-bounding-box"></i> Profil Saya
                        </a>
                    </li>
                @endif
            </ul>

            <div class="px-4 mt-4 mb-2 text-uppercase text-white-50" style="font-size: 0.65rem; letter-spacing: 1px;">
                Link Cepat
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}" target="_blank">
                        <i class="bi bi-box-arrow-up-right"></i> Lihat Website
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('courts.index') }}" target="_blank">
                        <i class="bi bi-eye"></i> Jadwal Publik
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <!-- MAIN DASHBOARD CONTENT -->
    <div class="sp-main-content">

        <!-- TOPBAR -->
        <header class="sp-topbar sticky-top">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary d-lg-none" id="toggleSidebarBtn">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h5 class="mb-0 fw-bold d-none d-sm-block">@yield('page_title', 'Dashboard')</h5>
            </div>

            <div class="d-flex align-items-center gap-3">
                <!-- Status Member Badge -->
                @if (Auth::user()->isMember())
                    @if (Auth::user()->is_member_tetap)
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold">
                            <i class="bi bi-star-fill text-danger me-1"></i> Member Tetap (15% OFF)
                        </span>
                    @else
                        <span class="badge bg-secondary px-3 py-2 rounded-pill">
                            Member Regular
                        </span>
                    @endif
                @endif

                <!-- User Profile Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-light border d-flex align-items-center gap-2 rounded-pill px-3 py-2" type="button" data-bs-toggle="dropdown">
                        <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px;">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="text-start d-none d-md-block">
                            <div class="fw-semibold small text-dark leading-none">{{ Auth::user()->name }}</div>
                            <div class="text-muted text-uppercase" style="font-size: 0.68rem;">{{ Auth::user()->role }}</div>
                        </div>
                        <i class="bi bi-chevron-down text-muted small ms-1"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2">
                        @if (Auth::user()->isMember())
                            <li><a class="dropdown-item py-2" href="{{ route('member.profile.index') }}"><i class="bi bi-person me-2 text-danger"></i>Edit Profil</a></li>
                        @endif
                        <li><a class="dropdown-item py-2" href="{{ route('home') }}"><i class="bi bi-house me-2"></i>Halaman Depan</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- CONTENT BODY -->
        <main class="p-3 p-md-4 flex-grow-1">
            <div class="container-fluid px-0">
                @include('partials.flash')
                @yield('content')
            </div>
        </main>

        <!-- DASHBOARD FOOTER -->
        <footer class="bg-white border-top py-3 px-4 text-center text-muted small">
            &copy; {{ date('Y') }} SPORTIVA Arena (Sistem Reservasi & Turnamen Lapangan Miniso). All Rights Reserved.
        </footer>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Sidebar Mobile Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebarMenu');
            const toggleBtn = document.getElementById('toggleSidebarBtn');
            const closeBtn = document.getElementById('closeSidebarBtn');

            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function () {
                    sidebar.classList.toggle('show');
                });
            }
            if (closeBtn && sidebar) {
                closeBtn.addEventListener('click', function () {
                    sidebar.classList.remove('show');
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
