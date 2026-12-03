<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Personal Task Manager</title>
    <script>
        (function () {
            var savedTheme = localStorage.getItem('ptm_theme') || 'dark';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 py-4">

<div class="auth-theme-float">
    <button type="button" class="btn-theme-toggle" id="themeToggleBtn" title="Mode Siang" aria-label="Mode Siang">
        <i class="bi bi-sun-fill" id="themeToggleIcon"></i>
    </button>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-sm-10 col-md-7 col-lg-5 col-xl-4">
            <div class="auth-card">
                <div class="auth-header text-center">
                    <div class="position-relative" style="z-index: 1;">
                        <div class="auth-logo-box mb-3">
                            <i class="bi bi-check2-square fs-3 text-white"></i>
                        </div>
                        <h4 class="mb-1 fw-bold">Personal Task Manager</h4>
                        <p class="mb-0 small opacity-75">Masuk untuk mengelola dan memantau tugas Anda</p>
                    </div>
                </div>

                <div class="p-4">
                    @if (session('success'))
                        <div class="alert alert-success small py-2 d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger small py-2 d-flex align-items-center gap-2">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group has-validation">
                                <span class="input-group-text border-end-0" style="border-radius: 10px 0 0 10px;">
                                    <i class="bi bi-envelope"></i>
                                </span>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       class="form-control border-start-0 @error('email') is-invalid @enderror"
                                       style="border-radius: 0 10px 10px 0;"
                                       value="{{ old('email') }}"
                                       placeholder="nama@email.com"
                                       required
                                       autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group has-validation">
                                <span class="input-group-text border-end-0" style="border-radius: 10px 0 0 10px;">
                                    <i class="bi bi-lock"></i>
                                </span>
                                <input type="password"
                                       id="password"
                                       name="password"
                                       class="form-control border-start-0 border-end-0 @error('password') is-invalid @enderror"
                                       value=""
                                       placeholder="Masukkan password"
                                       required>
                                <button class="btn btn-outline-secondary border-start-0"
                                        type="button"
                                        id="togglePassword"
                                        style="border-radius: 0 10px 10px 0; border-color: var(--ptm-input-border); background-color: var(--ptm-surface-subtle); color: var(--ptm-ink-muted);"
                                        aria-label="Tampilkan password">
                                    <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check mb-0">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary py-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                            </button>
                        </div>
                    </form>
                </div>

                <div class="px-4 pb-4 pt-0">
                    <div class="rounded-3 bg-light border px-3 py-2 text-center">
                        <small class="text-muted d-block" style="font-size: 0.78rem;">
                            <i class="bi bi-info-circle me-1 text-primary"></i>
                            Akun Demo: <strong class="text-dark">admin@gmail.com</strong> / <strong class="text-dark">password123</strong>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const themeToggleBtn = document.getElementById('themeToggleBtn');
        const themeToggleIcon = document.getElementById('themeToggleIcon');

        function syncThemeUI(theme) {
            if (!themeToggleIcon || !themeToggleBtn) return;
            if (theme === 'light') {
                themeToggleIcon.className = 'bi bi-moon-stars-fill';
                themeToggleBtn.title = 'Mode Gelap';
                themeToggleBtn.setAttribute('aria-label', 'Mode Gelap');
            } else {
                themeToggleIcon.className = 'bi bi-sun-fill';
                themeToggleBtn.title = 'Mode Siang';
                themeToggleBtn.setAttribute('aria-label', 'Mode Siang');
            }
        }

        syncThemeUI(document.documentElement.getAttribute('data-theme') || 'dark');

        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', function () {
                const current = document.documentElement.getAttribute('data-theme') || 'dark';
                const next = current === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-theme', next);
                localStorage.setItem('ptm_theme', next);
                syncThemeUI(next);
            });
        }

        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const icon = document.getElementById('togglePasswordIcon');

        if (toggleBtn && passwordInput && icon) {
            toggleBtn.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                icon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        }

        const loginForm = document.querySelector('form');
        if (loginForm) {
            const btn = loginForm.querySelector('button[type="submit"]');
            const originalBtnHtml = btn ? btn.innerHTML : '';

            loginForm.addEventListener('submit', function () {
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<span class="ptm-btn-spinner me-2"></span>Memproses...';
                }
            });

            window.addEventListener('pageshow', function (event) {
                if (event.persisted && btn) {
                    btn.disabled = false;
                    btn.innerHTML = originalBtnHtml;
                }
            });
        }
    });
</script>
</body>
</html>
