<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Sistem Informasi Penilaian Hasil Belajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background-color: #F7F6E5;
            background-image: url("{{ asset('images/bg-register.jpeg') }}");
            background-size: 280px auto;
            background-position: top left;
            background-repeat: repeat;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: #123458;
            font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }

        .register-wrapper {
            width: 100%;
            max-width: 1040px;
            background-color: #FFFDF7;
            border: 1.5px solid #E5E1C5;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(18, 52, 88, 0.14);
            display: grid;
            grid-template-columns: 0.92fr 1.28fr;
        }

        @media (max-width: 820px) {
            .register-wrapper {
                grid-template-columns: 1fr;
            }
        }

        .register-left {
            background-color: #123458;
            background-image: linear-gradient(180deg, rgba(18, 52, 88, 0.65), rgba(18, 52, 88, 0.78)), url("{{ asset('images/panel-kiri.jpeg') }}");
            background-size: 240px auto;
            background-position: top left;
            background-repeat: repeat;
            color: #F7F6E5;
            padding: 36px 32px;
            border-right: 4px solid #F472B6;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .badge-registrasi {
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

        .ketentuan-box {
            background-color: #F7F6E5;
            color: #123458;
            border: 1.5px solid #DFDAA8;
            border-radius: 16px;
            padding: 16px 18px;
            margin-top: 22px;
        }

        .ketentuan-box ul {
            margin: 8px 0 0;
            padding-left: 18px;
            font-size: 0.88rem;
            line-height: 1.6;
        }

        .register-right {
            background-color: #FFFDF7;
            background-image: linear-gradient(180deg, rgba(255, 253, 247, 0.45), rgba(255, 253, 247, 0.58)), url("{{ asset('images/panel-kanan.jpeg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 32px 36px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-label-reg {
            font-weight: 700;
            font-size: 0.86rem;
            color: #123458;
            margin-bottom: 6px;
        }

        .input-group-reg {
            display: flex;
            align-items: center;
            border: 1.5px solid #DFDAA8;
            border-radius: 12px;
            background-color: rgba(247, 246, 229, 0.95);
            overflow: hidden;
            transition: all 0.15s ease;
        }

        .input-group-reg:focus-within {
            background-color: #FFFFFF;
            border-color: #DB2777;
            box-shadow: 0 0 0 0.22rem rgba(219, 39, 119, 0.14);
        }

        .input-group-reg .input-group-text {
            background-color: transparent;
            border: none;
            color: #64748B;
            padding: 0 0 0 12px;
        }

        .input-group-reg .form-control {
            border: none;
            background-color: transparent;
            padding: 10px 12px;
            color: #123458;
            font-size: 0.92rem;
            box-shadow: none !important;
        }

        .form-select-reg {
            background-color: rgba(247, 246, 229, 0.95);
            border: 1.5px solid #DFDAA8;
            border-radius: 12px;
            padding: 10px 12px;
            color: #123458;
            font-size: 0.92rem;
        }

        .form-select-reg:focus {
            background-color: #FFFFFF;
            border-color: #DB2777;
            box-shadow: 0 0 0 0.22rem rgba(219, 39, 119, 0.14);
        }

        .foto-strip-reg {
            display: flex;
            align-items: center;
            gap: 12px;
            background-color: rgba(247, 246, 229, 0.95);
            border: 1.5px solid #DFDAA8;
            border-radius: 12px;
            padding: 8px 12px;
        }

        .foto-avatar-reg {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #F472B6;
            background-color: #FCE7F3;
            color: #9D174D;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .btn-toggle-pass {
            background: transparent;
            border: none;
            color: #64748B;
            padding: 0 12px;
        }

        .btn-daftar-ncp {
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

        .btn-daftar-ncp:hover {
            background-color: #1d4975;
            color: #FFFFFF;
        }

        .link-masuk-pink {
            background-color: #FCE7F3;
            color: #DB2777;
            font-weight: 700;
            text-decoration: none;
            padding: 3px 10px;
            border-radius: 8px;
        }

        .link-masuk-pink:hover {
            background-color: #F472B6;
            color: #FFFFFF;
        }
    </style>
</head>
<body>
    <div class="register-wrapper">
        <div class="register-left">
            <div>
                <div class="badge-registrasi">
                    <i class="bi bi-person-plus-fill"></i>
                    Registrasi Pengguna
                </div>

                <h2 class="fw-bold text-white mb-2" style="line-height: 1.25;">
                    Buat Akun Sistem Penilaian
                </h2>

                <p class="mb-0 small" style="color: rgba(247, 246, 229, 0.85); line-height: 1.65;">
                    Daftarkan akun sesuai peran agar hak akses data nilai dan daftar kelas terkelola dengan tepat.
                </p>

                <div class="ketentuan-box">
                    <div class="fw-bold small">
                        <i class="bi bi-info-circle-fill me-1" style="color: #DB2777;"></i>
                        Ketentuan Akun
                    </div>
                    <ul>
                        <li>Pilih peran sesuai status akun yang didaftarkan (<strong>Siswa</strong> atau <strong>Guru</strong>).</li>
                        <li>Foto profil wajib diunggah dan bisa diganti di dashboard.</li>
                        <li>Password minimal <strong>8 karakter</strong>.</li>
                    </ul>
                </div>
            </div>

            <div class="pt-4 mt-4 small" style="color: rgba(247, 246, 229, 0.82);">
                <i class="bi bi-check2-square me-1" style="color: #F472B6;"></i>
                Penilaian Hasil Belajar
            </div>
        </div>

        <div class="register-right">
            <h4 class="fw-bold mb-1">Daftar Akun</h4>
            <p class="text-muted small mb-3">Lengkapi data di bawah ini untuk membuat akun baru.</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2 small rounded-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" autocomplete="off">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label form-label-reg">Nama Lengkap</label>
                        <div class="input-group input-group-reg">
                            <span class="input-group-text"><i class="bi bi-person-vcard"></i></span>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                class="form-control"
                                placeholder="Nama lengkap Anda"
                                autocomplete="off"
                                required
                            >
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="username" class="form-label form-label-reg">Username</label>
                        <div class="input-group input-group-reg">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input
                                id="username"
                                type="text"
                                name="username"
                                value="{{ old('username') }}"
                                class="form-control"
                                placeholder="Username unik"
                                autocomplete="off"
                                required
                            >
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="email" class="form-label form-label-reg">Email</label>
                        <div class="input-group input-group-reg">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control"
                                placeholder="nama@email.com"
                                autocomplete="off"
                                required
                            >
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="role" class="form-label form-label-reg">Daftar Sebagai</label>
                        <select id="role" name="role" class="form-select form-select-reg" required>
                            <option value="siswa" {{ old('role', 'siswa') === 'siswa' ? 'selected' : '' }}>Siswa</option>
                            <option value="guru" {{ old('role') === 'guru' ? 'selected' : '' }}>Guru</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label form-label-reg">Foto Profil (Wajib)</label>
                    <div class="foto-strip-reg">
                        <span class="foto-avatar-reg" id="fotoIconReg"><i class="bi bi-person-bounding-box"></i></span>
                        <img src="" alt="Preview Foto" id="fotoImgReg" class="foto-avatar-reg d-none">
                        <div class="flex-grow-1">
                            <input
                                id="foto"
                                type="file"
                                name="foto"
                                accept="image/jpeg,image/png,image/webp"
                                class="form-control form-control-sm"
                                required
                            >
                            <div class="small mt-1" style="color: #5A6B7C;">
                                JPG/PNG/WEBP (maks. 2 MB)
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="password" class="form-label form-label-reg">Password (min. 8 karakter)</label>
                        <div class="input-group input-group-reg">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                                required
                            >
                            <button type="button" class="btn-toggle-pass toggle-pass" data-target="password" aria-label="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label form-label-reg">Konfirmasi Password</label>
                        <div class="input-group input-group-reg">
                            <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password"
                                autocomplete="new-password"
                                required
                            >
                            <button type="button" class="btn-toggle-pass toggle-pass" data-target="password_confirmation" aria-label="Tampilkan konfirmasi password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-daftar-ncp">
                    <i class="bi bi-person-plus me-1"></i> Daftar
                </button>

                @if (Route::has('login'))
                    <div class="text-center mt-4 pt-3 small text-muted" style="border-top: 1px dashed #DFDAA8;">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="link-masuk-pink ms-1">Masuk di sini</a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            document.querySelectorAll('.toggle-pass').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const targetId = btn.getAttribute('data-target');
                    const input = document.getElementById(targetId);
                    const icon = btn.querySelector('i');
                    if (input && icon) {
                        const isPass = input.type === 'password';
                        input.type = isPass ? 'text' : 'password';
                        icon.className = isPass ? 'bi bi-eye-slash' : 'bi bi-eye';
                    }
                });
            });

            const fotoInput = document.getElementById('foto');
            const fotoImg = document.getElementById('fotoImgReg');
            const fotoIcon = document.getElementById('fotoIconReg');

            if (fotoInput && fotoImg && fotoIcon) {
                fotoInput.addEventListener('change', function () {
                    const file = this.files && this.files[0];
                    if (!file) {
                        fotoImg.src = '';
                        fotoImg.classList.add('d-none');
                        fotoIcon.classList.remove('d-none');
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        fotoImg.src = e.target.result;
                        fotoImg.classList.remove('d-none');
                        fotoIcon.classList.add('d-none');
                    };
                    reader.readAsDataURL(file);
                });
            }
        })();
    </script>
</body>
</html>