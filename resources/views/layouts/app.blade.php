<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Personal Task Manager')</title>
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
<body>
<div class="ptm-nav-progress" id="ptmNavProgress"></div>
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="wrapper">
    <!-- Sidebar Kiri -->
    <aside class="sidebar" id="sidebarMenu">
        <div class="brand-box d-flex justify-content-between align-items-center">
            <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <span class="brand-logo-badge">
                    <i class="bi bi-check2-square"></i>
                </span>
                <div>
                    <div class="brand-title">Task Manager</div>
                    <small class="brand-subtitle d-block">Manajemen Tugas Pribadi</small>
                </div>
            </a>
            <button class="btn btn-sm sidebar-close-btn d-lg-none" id="sidebarCloseBtn" type="button" aria-label="Tutup Menu">
                <i class="bi bi-x-lg fs-5"></i>
            </button>
        </div>

        <div class="sidebar-section-label">Menu Utama</div>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>
            <a class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}" href="{{ route('tasks.index') }}">
                <i class="bi bi-check2-circle"></i>
                <span>Daftar Tugas</span>
            </a>
            <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                <i class="bi bi-folder2-open"></i>
                <span>Kategori</span>
            </a>
            <a class="nav-link {{ request()->routeIs('calendar.*') ? 'active' : '' }}" href="{{ route('calendar.index') }}">
                <i class="bi bi-calendar3"></i>
                <span>Kalender Tugas</span>
            </a>
            <a class="nav-link {{ request()->routeIs('history.*') ? 'active' : '' }}" href="{{ route('history.index') }}">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat Tugas</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="{{ route('tasks.create') }}" class="btn btn-primary w-100 btn-sm py-2 d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-plus-circle"></i>
                <span>Buat Tugas Baru</span>
            </a>
        </div>
    </aside>
    <script>
        if (window.innerWidth >= 992 && localStorage.getItem('ptm_sidebar_collapsed') === 'true') {
            document.getElementById('sidebarMenu').classList.add('collapsed');
        }
    </script>

    <!-- Konten Utama -->
    <div class="main-content">
        <!-- Navbar Atas -->
        <header class="top-navbar d-flex justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2 gap-md-3 min-w-0">
                <button class="btn-nav-toggle flex-shrink-0" id="sidebarToggleBtn" type="button" title="Toggle Menu" aria-label="Toggle Menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div class="min-w-0">
                    <h5 class="navbar-page-title">@yield('page_title', 'Dashboard')</h5>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
                <button type="button" class="btn-theme-toggle" id="themeToggleBtn" title="Mode Siang" aria-label="Mode Siang">
                    <i class="bi bi-sun-fill" id="themeToggleIcon"></i>
                </button>

                <div class="user-pill">
                    <span class="user-avatar-circle">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </span>
                    <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-logout d-inline-flex align-items-center gap-1"
                            onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="d-none d-sm-inline">Logout</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Isi Halaman -->
        <main class="p-3 p-md-4 flex-grow-1">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="app-footer d-flex flex-column flex-sm-row justify-content-between align-items-center gap-1">
            <span>Personal Task Manager &copy; {{ date('Y') }}</span>
            <span>Proyek Perangkat Lunak</span>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 0. Theme Toggle (Mode Gelap Hitam Galaxy <-> Mode Siang)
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

        const sidebar = document.getElementById('sidebarMenu');
        const backdrop = document.getElementById('sidebarBackdrop');
        const toggleBtn = document.getElementById('sidebarToggleBtn');
        const closeBtn = document.getElementById('sidebarCloseBtn');

        function closeMobileSidebar() {
            sidebar.classList.remove('show');
            if (backdrop) backdrop.classList.remove('show');
        }

        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                if (window.innerWidth >= 992) {
                    const isCollapsed = sidebar.classList.toggle('collapsed');
                    localStorage.setItem('ptm_sidebar_collapsed', isCollapsed ? 'true' : 'false');
                } else {
                    sidebar.classList.toggle('show');
                    if (backdrop) backdrop.classList.toggle('show');
                }
            });
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                closeMobileSidebar();
            });
        }

        if (backdrop) {
            backdrop.addEventListener('click', closeMobileSidebar);
        }

        document.querySelectorAll('.sidebar .nav-link').forEach(function (navItem) {
            navItem.addEventListener('click', function () {
                if (window.innerWidth < 992) {
                    closeMobileSidebar();
                }
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeMobileSidebar();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 992) {
                closeMobileSidebar();
            }
        });

        // 1. Lightweight staggered entrance choreography
        const revealTargets = document.querySelectorAll('main .welcome-banner, main .stat-card, main .app-card');
        revealTargets.forEach(function (el, idx) {
            el.style.setProperty('--ptm-stagger', Math.min(idx, 6));
            el.classList.add('ptm-anim-item');
        });

        const tableRows = document.querySelectorAll('main .table-modern tbody tr');
        tableRows.forEach(function (row, idx) {
            row.style.setProperty('--ptm-row-idx', Math.min(idx, 6));
            row.classList.add('ptm-row-anim');
        });

        // 2. Smooth animated progress bars
        requestAnimationFrame(function () {
            document.querySelectorAll('[data-progress]').forEach(function (bar) {
                const target = bar.getAttribute('data-progress') || '0';
                setTimeout(function () {
                    bar.style.width = target + '%';
                }, 60);
            });
        });

        // 3. Snappy ease-out-expo count-up for KPI numbers
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!reducedMotion) {
            document.querySelectorAll('[data-countup]').forEach(function (el) {
                const target = parseInt(el.getAttribute('data-countup'), 10);
                if (isNaN(target) || target <= 0) return;

                const duration = 360;
                const start = performance.now();

                function tick(now) {
                    const elapsed = Math.min((now - start) / duration, 1);
                    const eased = 1 - Math.pow(2, -10 * elapsed);
                    el.textContent = Math.round(target * eased);
                    if (elapsed < 1) {
                        requestAnimationFrame(tick);
                    } else {
                        el.textContent = target;
                    }
                }

                el.textContent = '0';
                requestAnimationFrame(tick);
            });
        }

        // 4. Top navigation progress bar on route transitions & form submits
        const navProgress = document.getElementById('ptmNavProgress');
        function startNavProgress() {
            if (!navProgress) return;
            navProgress.classList.remove('is-done');
            void navProgress.offsetWidth;
            navProgress.classList.add('is-loading');
        }

        window.addEventListener('pageshow', function (event) {
            if (navProgress) {
                navProgress.classList.remove('is-loading', 'is-done');
                navProgress.style.width = '0';
            }
            if (event.persisted) {
                document.querySelectorAll('button[type="submit"][disabled]').forEach(function (btn) {
                    btn.disabled = false;
                });
            }
        });

        document.querySelectorAll('a[href]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                const href = link.getAttribute('href');
                if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.target === '_blank' || e.metaKey || e.ctrlKey || e.shiftKey) {
                    return;
                }
                startNavProgress();
            });
        });

        document.querySelectorAll('.status-select').forEach(function (select) {
            select.addEventListener('change', startNavProgress);
        });

        document.querySelectorAll('form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                if (e.defaultPrevented) return;
                startNavProgress();
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn && !submitBtn.dataset.noSpinner) {
                    submitBtn.disabled = true;
                    const icon = submitBtn.querySelector('i');
                    if (icon) {
                        icon.outerHTML = '<span class="ptm-btn-spinner me-1"></span>';
                    }
                }
            });
        });
    });
</script>
@stack('scripts')
</body>
</html>
