<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('panti.nama')) - {{ config('panti.nama') }}</title>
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
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg sticky-top panti-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('beranda') }}">
                <span class="brand-badge overflow-hidden">
                    <img src="{{ asset('images/logo-bale-asuh.svg') }}" alt="Logo {{ config('panti.nama') }}" width="38" height="38">
                </span>
                <span class="brand-text">{{ config('panti.nama') }}</span>
            </a>

            <div class="d-flex align-items-center gap-2 d-lg-none">
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navPublik" aria-controls="navPublik" aria-expanded="false" aria-label="Menu">
                    <i class="bi bi-list fs-2 text-primary-panti"></i>
                </button>
                <button type="button" class="theme-toggle-btn js-theme-toggle" aria-label="Ganti Mode Tampilan" title="Mode Gelap / Terang">
                    <i class="bi bi-moon-stars-fill"></i>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="navPublik">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 my-3 my-lg-0">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}" href="{{ route('tentang') }}">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('kegiatan') ? 'active' : '' }}" href="{{ route('kegiatan') }}">Kegiatan</a></li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a href="{{ route('donasi.form') }}" class="btn btn-accent w-100"><i class="bi bi-heart-fill me-1"></i> Donasi Sekarang</a>
                    </li>
                    <li class="nav-item d-none d-lg-block ms-lg-2">
                        <button type="button" class="theme-toggle-btn js-theme-toggle" aria-label="Ganti Mode Tampilan" title="Mode Gelap / Terang">
                            <i class="bi bi-moon-stars-fill"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @if (session('success'))
            <div class="container pt-3">
                <div class="alert panti-alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="container pt-3">
                <div class="alert panti-alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="panti-footer mt-5 pt-5 pb-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-badge brand-badge-light overflow-hidden">
                            <img src="{{ asset('images/logo-bale-asuh.svg') }}" alt="Logo {{ config('panti.nama') }}" width="38" height="38">
                        </span>
                        <h5 class="mb-0 font-heading text-cream">{{ config('panti.nama') }}</h5>
                    </div>
                    <p class="mb-2">{{ config('panti.tagline') }}.</p>
                    <p class="small mb-0"><i class="bi bi-geo-alt-fill me-1 text-accent"></i> {{ config('panti.alamat') }}</p>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <h6 class="font-heading text-accent mb-3">Navigasi</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('beranda') }}" class="footer-link">Beranda</a></li>
                        <li><a href="{{ route('tentang') }}" class="footer-link">Tentang Kami</a></li>
                        <li><a href="{{ route('kegiatan') }}" class="footer-link">Jadwal Kegiatan</a></li>
                        <li><a href="{{ route('donasi.form') }}" class="footer-link">Donasi Online</a></li>
                        <li><a href="{{ route('login') }}" class="footer-link">Masuk Pengelola</a></li>
                    </ul>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <h6 class="font-heading text-accent mb-3">Kontak Sekretariat</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small">
                        <li><i class="bi bi-telephone-fill me-2 text-accent"></i>{{ config('panti.telepon') }}</li>
                        <li><i class="bi bi-whatsapp me-2 text-accent"></i>{{ config('panti.whatsapp') }}</li>
                        <li><i class="bi bi-envelope-fill me-2 text-accent"></i>{{ config('panti.email') }}</li>
                        <li><i class="bi bi-clock-fill me-2 text-accent"></i>{{ config('panti.jam_operasional') }}</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 footer-divider">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small">
                <span>© {{ date('Y') }} {{ config('panti.nama') }}</span>
                <span>Transparansi Pengasuhan & Donasi Sosial</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>