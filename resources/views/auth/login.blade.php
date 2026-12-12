<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Pengelola - {{ config('panti.nama') }}</title>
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
<body class="d-flex flex-column min-vh-100 justify-content-center py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="{{ route('beranda') }}" class="text-decoration-none text-primary-panti fw-semibold small">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                    </a>
                    <button type="button" class="theme-toggle-btn js-theme-toggle" aria-label="Ganti Mode Tampilan" title="Mode Gelap / Terang">
                        <i class="bi bi-moon-stars-fill"></i>
                    </button>
                </div>

                <div class="panti-card p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="brand-badge mx-auto mb-3 overflow-hidden" style="width: 52px; height: 52px;">
                            <img src="{{ asset('images/logo-bale-asuh.svg') }}" alt="Logo {{ config('panti.nama') }}" width="52" height="52">
                        </div>
                        <h1 class="h4 font-heading fw-bold mb-1">Masuk Panel Pengelola</h1>
                        <p class="small opacity-80 mb-0">{{ config('panti.nama') }}</p>
                    </div>

                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">Username Pengelola</label>
                            <input type="text"
                                class="form-control @error('username') is-invalid @enderror"
                                id="username"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username pengelola"
                                required
                                autofocus>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Kata Sandi</label>
                            <div class="input-group">
                                <input type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    id="password"
                                    name="password"
                                    placeholder="Masukkan kata sandi"
                                    required>
                                <button type="button" class="btn btn-outline-primary-panti" id="btnTogglePassword" title="Tampilkan / Sembunyikan Kata Sandi">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                <label class="form-check-label small" for="remember">Ingat sesi saya</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary-panti btn-lg w-100">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btnToggle = document.getElementById('btnTogglePassword');
            const inputPass = document.getElementById('password');

            if (btnToggle && inputPass) {
                btnToggle.addEventListener('click', function () {
                    const isHidden = inputPass.type === 'password';
                    inputPass.type = isHidden ? 'text' : 'password';
                    btnToggle.innerHTML = isHidden ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
                });
            }
        });
    </script>
</body>
</html>