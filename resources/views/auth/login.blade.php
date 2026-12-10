<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Sistem - Sistem Informasi Penilaian Hasil Belajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            position: relative;
            overflow-x: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: #123458;
            background-color: #123458;
        }

        /* Background slideshow 4 foto */
        .bg-slideshow {
            position: fixed;
            inset: 0;
            z-index: -2;
            overflow: hidden;
            background-color: #123458;
        }

        .bg-slide {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            opacity: 0;
            transform: scale(1);
            transition: opacity 1.1s ease-in-out, transform 6s ease-out;
            will-change: opacity, transform;
            image-rendering: -webkit-optimize-contrast;
        }

        .bg-slide.active {
            opacity: 1;
            transform: scale(1.03);
        }

        .bg-slideshow::after {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(18, 52, 88, 0.22);
            z-index: 1;
            pointer-events: none;
        }

        .login-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 960px;
            background-color: #FFFDF7;
            border: 1.5px solid #E5E1C5;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 22px 48px rgba(10, 28, 48, 0.28);
            display: grid;
            grid-template-columns: 1fr 1.15fr;
        }

        @media (max-width: 767.98px) {
            .login-wrapper {
                grid-template-columns: 1fr;
            }
        }

        /* Kotak kiri: gambar statis */
        .login-left {
            position: relative;
            background-image: url("{{ asset('images/panel-kiri.jpeg') }}");
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            color: #F7F6E5;
            padding: 40px 34px;
            border-right: 4px solid #F472B6;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            image-rendering: -webkit-optimize-contrast;
        }

        .login-left::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(18, 52, 88, 0.52) 0%, rgba(18, 52, 88, 0.68) 100%);
            z-index: 0;
        }

        .login-left > * {
            position: relative;
            z-index: 1;
        }

        .badge-akademik {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: #FCE7F3;
            color: #9D174D;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 999px;
            width: fit-content;
            margin-bottom: 18px;
        }

        /* Kotak kanan: tekstur kertas statis */
        .login-right {
            position: relative;
            padding: 40px 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            overflow: hidden;
            background-color: #F4F2EC;
        }

        .login-right-texture {
            position: absolute;
            inset: 0;
            background-image: url("{{ asset('images/panel-kanan.jpeg') }}");
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            opacity: 0.85;
            z-index: 0;
            pointer-events: none;
            image-rendering: -webkit-optimize-contrast;
        }

        .login-right-tint {
            position: absolute;
            inset: 0;
            background: rgba(255, 253, 247, 0.35);
            z-index: 1;
            pointer-events: none;
        }

        .login-right-content {
            position: relative;
            z-index: 2;
        }

        .form-label-login {
            font-weight: 700;
            font-size: 0.9rem;
            color: #123458;
            margin-bottom: 6px;
        }

        .input-group-login {
            border: 1.5px solid #DFDAA8;
            border-radius: 12px;
            background-color: rgba(255, 255, 255, 0.92);
            overflow: hidden;
            transition: all 0.15s ease;
        }

        .input-group-login:focus-within {
            background-color: #FFFFFF;
            border-color: #DB2777;
            box-shadow: 0 0 0 0.22rem rgba(219, 39, 119, 0.16);
        }

        .input-group-login .input-group-text {
            background-color: transparent;
            border: none;
            color: #DB2777;
            padding-left: 14px;
        }

        .input-group-login .form-control {
            border: none;
            box-shadow: none !important;
            padding: 11px 12px;
            color: #123458;
            background-color: transparent;
        }

        .btn-toggle-pass {
            background: transparent;
            border: none;
            color: #64748B;
            padding: 0 14px;
        }

        .btn-masuk-ncp {
            background-color: #123458;
            color: #F7F6E5;
            border: none;
            border-bottom: 3px solid #F472B6;
            border-radius: 12px;
            padding: 11px 18px;
            font-weight: 700;
            width: 100%;
            transition: all 0.15s ease;
        }

        .btn-masuk-ncp:hover {
            background-color: #1d4975;
            color: #FFFFFF;
        }

        .link-daftar-pink {
            background-color: #FCE7F3;
            color: #DB2777;
            font-weight: 700;
            text-decoration: none;
            padding: 3px 10px;
            border-radius: 8px;
        }

        .link-daftar-pink:hover {
            background-color: #F472B6;
            color: #FFFFFF;
        }
    </style>
</head>
<body>
    <div class="bg-slideshow" aria-hidden="true">
        <div class="bg-slide active" style="background-image: url('{{ asset('images/bg1.jpeg') }}');"></div>
        <div class="bg-slide" style="background-image: url('{{ asset('images/bg2.jpeg') }}');"></div>
        <div class="bg-slide" style="background-image: url('{{ asset('images/bg3.jpeg') }}');"></div>
        <div class="bg-slide" style="background-image: url('{{ asset('images/bg4.jpeg') }}');"></div>
    </div>

    <div class="login-wrapper">
        <div class="login-left">
            <div>
                <div class="badge-akademik">
                    <i class="bi bi-sparkles"></i>
                    Akademik &amp; Evaluasi
                </div>

                <h2 class="fw-bold text-white mb-3" style="line-height: 1.25;">
                    Sistem Informasi Penilaian Hasil Belajar
                </h2>

                <p class="mb-0" style="color: rgba(247, 246, 229, 0.9); line-height: 1.65;">
                    Kelola data nilai, rekap per kelas, dan ketuntasan KKM dengan tampilan yang tenang, jelas, dan terstruktur.
                </p>
            </div>

            <div class="pt-4 mt-4 small" style="color: rgba(247, 246, 229, 0.88);">
                <i class="bi bi-shield-check me-1" style="color: #F472B6;"></i>
                Akses Guru &amp; Siswa
            </div>
        </div>

        <div class="login-right">
            <div class="login-right-texture" aria-hidden="true"></div>
            <div class="login-right-tint" aria-hidden="true"></div>

            <div class="login-right-content">
                <h4 class="fw-bold mb-1">Masuk ke Sistem</h4>
                <p class="text-muted small mb-4">Gunakan akun terdaftar untuk melanjutkan.</p>

                @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show py-2 small rounded-3" role="alert">
                        {{ session('status') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small rounded-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" autocomplete="off">
                    @csrf

                    <div class="mb-3">
                        <label for="username" class="form-label form-label-login">Username</label>
                        <div class="input-group input-group-login">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input
                                id="username"
                                type="text"
                                name="username"
                                value="{{ old('username') }}"
                                class="form-control"
                                autocomplete="off"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label form-label-login">Password</label>
                        <div class="input-group input-group-login">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control"
                                autocomplete="new-password"
                                required
                            >
                            <button type="button" class="btn-toggle-pass" id="togglePassword" aria-label="Tampilkan password">
                                <i class="bi bi-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-masuk-ncp">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </button>

                    @if (Route::has('register'))
                        <div class="text-center mt-4 pt-3 small text-muted" style="border-top: 1px dashed #DFDAA8;">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="link-daftar-pink ms-1">Daftar di sini</a>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const btn = document.getElementById('togglePassword');
            const input = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');

            if (btn && input && icon) {
                btn.addEventListener('click', function () {
                    const isPass = input.type === 'password';
                    input.type = isPass ? 'text' : 'password';
                    icon.className = isPass ? 'bi bi-eye-slash' : 'bi bi-eye';
                });
            }

            const slides = document.querySelectorAll('.bg-slideshow .bg-slide');
            if (slides.length > 1) {
                let currentIndex = 0;
                setInterval(function () {
                    slides[currentIndex].classList.remove('active');
                    currentIndex = (currentIndex + 1) % slides.length;
                    slides[currentIndex].classList.add('active');
                }, 4000);
            }
        })();
    </script>
</body>
</html>