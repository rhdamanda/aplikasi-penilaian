<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sistem Penilaian Hasil Belajar</title>

    {{-- Bootstrap 5 & Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-canvas: #fff7fa;
            --bg-glow: #fce7f3;
            --surface: #ffffff;
            --surface-tint: #fff1f7;
            --border-soft: #f5cfe1;
            --border-strong: #eb9fc2;
            --primary-pink: #db2777;
            --primary-deep: #9d174d;
            --primary-dark: #831843;
            --text-ink: #2a1d24;
            --text-sub: #745866;
            --shadow-sm: 0 4px 16px rgba(157, 23, 77, 0.05);
            --shadow-md: 0 12px 28px rgba(219, 39, 119, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background-color: var(--bg-canvas);
            background-image:
                radial-gradient(circle at 12% 8%, rgba(244, 114, 182, 0.16) 0%, transparent 38%),
                radial-gradient(circle at 88% 14%, rgba(251, 207, 232, 0.45) 0%, transparent 42%);
            color: var(--text-ink);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
        }

        /* Navbar Modern & Interaktif */
        .app-navbar {
            background: linear-gradient(115deg, #831843 0%, #be185d 52%, #db2777 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow: 0 8px 24px rgba(131, 24, 67, 0.18);
            transition: background 0.25s ease, box-shadow 0.25s ease, backdrop-filter 0.25s ease;
        }
        .app-navbar.is-scrolled {
            background: rgba(157, 23, 77, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 10px 28px rgba(131, 24, 67, 0.24);
        }

        .brand-mark {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #ffffff !important;
            letter-spacing: 0.2px;
            transition: transform 0.2s ease;
        }
        .brand-mark:hover {
            transform: translateY(-1px);
        }
        .brand-badge {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.28);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
        }

        .app-navbar .nav-link {
            position: relative;
            color: rgba(255, 255, 255, 0.86) !important;
            padding: 0.48rem 0.9rem !important;
            border-radius: 999px;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        .app-navbar .nav-link:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.14);
            transform: translateY(-1px);
        }
        .app-navbar .nav-link.active {
            color: var(--primary-dark) !important;
            background-color: #ffffff;
            font-weight: 600 !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        .user-chip {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.24);
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 0.82rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .role-tag {
            background: #ffffff;
            color: var(--primary-deep);
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 1px 7px;
            border-radius: 999px;
            letter-spacing: 0.4px;
        }

        .btn-logout-soft {
            border-radius: 999px;
            padding: 0.32rem 0.85rem;
            font-size: 0.8rem;
            font-weight: 500;
            border: 1px solid rgba(255, 255, 255, 0.55);
            color: #ffffff;
            background: transparent;
            transition: all 0.2s ease;
        }
        .btn-logout-soft:hover {
            background: #ffffff;
            color: var(--primary-dark);
            border-color: #ffffff;
            transform: translateY(-1px);
        }

        /* Komponen Konten Global yang Bisa Dipakai di Halaman Anak */
        .main-shell {
            animation: fadeUp 0.32s ease-out;
        }
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card,
        .panel-soft {
            border: 1px solid var(--border-soft) !important;
            border-radius: 16px !important;
            box-shadow: var(--shadow-sm) !important;
            background-color: var(--surface);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }
        .card-interactive:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md) !important;
            border-color: var(--border-strong) !important;
        }

        .btn-primary,
        .btn-pink {
            background: linear-gradient(135deg, #ec4899 0%, #db2777 100%) !important;
            border: none !important;
            border-radius: 10px;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(219, 39, 119, 0.24);
            transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
        }
        .btn-primary:hover,
        .btn-pink:hover {
            transform: translateY(-1px);
            box-shadow: 0 7px 18px rgba(219, 39, 119, 0.34);
            filter: brightness(1.03);
        }

        .table thead th {
            background-color: var(--surface-tint) !important;
            color: var(--primary-dark) !important;
            border-bottom: 2px solid #f472b6 !important;
            font-size: 0.84rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .table tbody tr {
            transition: background-color 0.15s ease;
        }
        .table tbody tr:hover td {
            background-color: #fff5fa !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #ec4899;
            box-shadow: 0 0 0 0.22rem rgba(236, 72, 153, 0.18);
        }

        .alert {
            border-radius: 14px;
            border: 1px solid transparent;
            box-shadow: var(--shadow-sm);
        }
        .alert-success {
            background-color: #ecfdf5;
            border-color: #a7f3d0;
            color: #065f46;
        }
        .alert-danger {
            background-color: #fff1f2;
            border-color: #fecdd3;
            color: #9f1239;
        }

        .app-footer {
            border-top: 1px dashed var(--border-soft);
            color: var(--text-sub);
            font-size: 0.82rem;
        }
    </style>

    @stack('styles')
</head>
<body>
    <nav id="mainNavbar" class="navbar navbar-expand-lg navbar-dark app-navbar sticky-top mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold brand-mark" href="{{ route('dashboard') }}">
                <span class="brand-badge">
                    <i class="bi bi-journal-check"></i>
                </span>
                <span>Penilaian SMP</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto gap-1 my-2 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-grid-1x2-fill me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('siswas.*') ? 'active fw-semibold' : '' }}" href="{{ route('siswas.index') }}">
                            <i class="bi bi-people-fill me-1"></i> Data Siswa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('mata-pelajarans.*') ? 'active fw-semibold' : '' }}" href="{{ route('mata-pelajarans.index') }}">
                            <i class="bi bi-book-half me-1"></i> Mata Pelajaran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('nilais.*') ? 'active fw-semibold' : '' }}" href="{{ route('nilais.index') }}">
                            <i class="bi bi-clipboard-data-fill me-1"></i> Input & Rekap Nilai
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 flex-wrap">
                    @auth
                        <div class="user-chip text-white">
                            <i class="bi bi-person-circle"></i>
                            <span class="fw-medium">{{ auth()->user()->name }}</span>
                            @if (!empty(auth()->user()->role))
                                <span class="role-tag">{{ auth()->user()->role }}</span>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-logout-soft">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container main-shell pb-5">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger d-flex align-items-start gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-5 mt-0.5"></i>
                <ul class="mb-0 small ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="container app-footer py-3 mt-auto">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <span>Sistem Informasi Penilaian Hasil Belajar • SMP</span>
            <span>Laravel &amp; Bootstrap 5</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const navbar = document.getElementById('mainNavbar');
            if (!navbar) return;

            const toggleScroll = () => {
                navbar.classList.toggle('is-scrolled', window.scrollY > 12);
            };

            toggleScroll();
            window.addEventListener('scroll', toggleScroll, { passive: true });
        })();
    </script>
    @stack('scripts')
</body>
</html>