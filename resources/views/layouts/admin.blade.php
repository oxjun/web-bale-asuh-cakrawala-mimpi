<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - {{ config('panti.nama') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-bale-asuh.svg') }}?v=2">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}?v=2">
    <script>
        (function () {
            var savedTheme = localStorage.getItem('panti_theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="d-flex min-vh-100">
        <aside class="admin-sidebar d-none d-lg-flex flex-column p-3">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-4 px-2 pt-2">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <span class="brand-badge brand-badge-light overflow-hidden">
                        <img src="{{ asset('images/logo-bale-asuh.svg') }}" alt="Logo {{ config('panti.nama') }}" width="38" height="38">
                    </span>
                    <div>
                        <div class="font-heading text-cream fw-bold lh-sm">{{ config('panti.nama') }}</div>
                        <small class="text-accent">Panel Pengelola</small>
                    </div>
                </a>
                <button type="button" class="theme-toggle-btn theme-toggle-sidebar js-theme-toggle" aria-label="Ganti Mode Tampilan" title="Mode Gelap / Terang">
                    <i class="bi bi-moon-stars-fill"></i>
                </button>
            </div>
            <ul class="nav nav-pills flex-column gap-1 mb-auto">
                <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                <li class="nav-item"><a href="{{ route('admin.anak-asuh.index') }}" class="admin-nav-link {{ request()->routeIs('admin.anak-asuh.*') ? 'active' : '' }}"><i class="bi bi-people-fill me-2"></i> Anak Asuh</a></li>
                <li class="nav-item"><a href="{{ route('admin.donasi.index') }}" class="admin-nav-link {{ request()->routeIs('admin.donasi.*') ? 'active' : '' }}"><i class="bi bi-cash-coin me-2"></i> Data Donasi</a></li>
                <li class="nav-item"><a href="{{ route('admin.kebutuhan.index') }}" class="admin-nav-link {{ request()->routeIs('admin.kebutuhan.*') ? 'active' : '' }}"><i class="bi bi-box-seam-fill me-2"></i> Kebutuhan Harian</a></li>
                <li class="nav-item"><a href="{{ route('admin.jadwal.index') }}" class="admin-nav-link {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}"><i class="bi bi-calendar-event-fill me-2"></i> Jadwal Kegiatan</a></li>
            </ul>
            <hr class="footer-divider my-3">
            <div class="px-2 mb-3 small text-cream"><i class="bi bi-person-circle me-1"></i> {{ auth()->user()->nama }}</div>
            <div class="d-flex flex-column gap-2">
                <a href="{{ route('beranda') }}" class="btn btn-outline-cream btn-sm"><i class="bi bi-globe me-1"></i> Halaman Publik</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-accent btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i> Keluar</button>
                </form>
            </div>
        </aside>

        <div class="flex-grow-1 d-flex flex-column min-w-0">
            <header class="admin-topbar d-lg-none p-3 d-flex justify-content-between align-items-center">
                <span class="font-heading fw-bold text-primary-panti">{{ config('panti.nama') }}</span>
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-primary-panti btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileAdminMenu" aria-controls="mobileAdminMenu">
                        <i class="bi bi-list fs-5"></i> Menu
                    </button>
                    <button type="button" class="theme-toggle-btn js-theme-toggle" aria-label="Ganti Mode Tampilan" title="Mode Gelap / Terang">
                        <i class="bi bi-moon-stars-fill"></i>
                    </button>
                </div>
            </header>

            <div class="offcanvas offcanvas-start admin-offcanvas" tabindex="-1" id="mobileAdminMenu" aria-labelledby="mobileAdminMenuLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title font-heading text-cream" id="mobileAdminMenuLabel">Panel Pengelola</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
                </div>
                <div class="offcanvas-body d-flex flex-column">
                    <ul class="nav nav-pills flex-column gap-2 mb-auto">
                        <li class="nav-item"><a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
                        <li class="nav-item"><a href="{{ route('admin.anak-asuh.index') }}" class="admin-nav-link {{ request()->routeIs('admin.anak-asuh.*') ? 'active' : '' }}"><i class="bi bi-people-fill me-2"></i> Anak Asuh</a></li>
                        <li class="nav-item"><a href="{{ route('admin.donasi.index') }}" class="admin-nav-link {{ request()->routeIs('admin.donasi.*') ? 'active' : '' }}"><i class="bi bi-cash-coin me-2"></i> Data Donasi</a></li>
                        <li class="nav-item"><a href="{{ route('admin.kebutuhan.index') }}" class="admin-nav-link {{ request()->routeIs('admin.kebutuhan.*') ? 'active' : '' }}"><i class="bi bi-box-seam-fill me-2"></i> Kebutuhan Harian</a></li>
                        <li class="nav-item"><a href="{{ route('admin.jadwal.index') }}" class="admin-nav-link {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}"><i class="bi bi-calendar-event-fill me-2"></i> Jadwal Kegiatan</a></li>
                    </ul>
                    <hr class="footer-divider my-3">
                    <a href="{{ route('beranda') }}" class="btn btn-outline-cream btn-sm mb-2"><i class="bi bi-globe me-1"></i> Halaman Publik</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-accent btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i> Keluar</button>
                    </form>
                </div>
            </div>

            <main class="p-3 p-md-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert panti-alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert panti-alert-warning alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>