@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    body {
        background-color: #FCE7F3;
        background-image:
            linear-gradient(rgba(255, 253, 247, 0.35), rgba(247, 246, 229, 0.35)),
            url("{{ asset('images/pinkdinding.jpeg') }}");
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        background-repeat: no-repeat;
        font-size: 1rem;
    }

    .dash-banner {
        background-color: #123458;
        color: #F7F6E5;
        border: 1.5px solid #0b223a;
        border-bottom: 4px solid #F472B6;
        border-radius: 18px;
        padding: 20px 24px;
        box-shadow: 0 12px 26px rgba(18, 52, 88, 0.14);
    }

    .dash-banner h4 {
        font-size: 1.6rem;
    }

    .dash-banner small {
        font-size: 1rem;
    }

    .dash-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: #FCE7F3;
        color: #9D174D;
        font-size: 0.8rem;
        font-weight: 800;
        padding: 4px 12px;
        border-radius: 999px;
        text-transform: uppercase;
        letter-spacing: 0.35px;
    }

    /* Foto Profil di Ujung Banner */
    .dash-user-chip {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        background-color: rgba(255, 253, 247, 0.14);
        border: 1.5px solid rgba(247, 246, 229, 0.35);
        border-radius: 999px;
        padding: 6px 16px 6px 7px;
        color: #FFFDF7;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .dash-user-chip:hover {
        background-color: rgba(252, 231, 243, 0.22);
        border-color: #F472B6;
        transform: translateY(-1px);
    }

    .dash-avatar-mini {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        object-fit: cover;
        border: 2.5px solid #F472B6;
        background-color: #FCE7F3;
        color: #9D174D;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.15rem;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .dash-user-nama {
        font-size: 0.98rem;
        font-weight: 700;
        line-height: 1.2;
        color: #FFFDF7;
        max-width: 185px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .dash-user-aksi {
        font-size: 0.82rem;
        color: #F9A8D4;
        font-weight: 700;
        line-height: 1.25;
        margin-top: 2px;
    }

    @media (max-width: 575.98px) {
        .dash-avatar-mini {
            width: 52px;
            height: 52px;
        }

        .dash-user-nama {
            font-size: 0.92rem;
            max-width: 145px;
        }
    }

    .stat-card-ncp {
        background-color: rgba(255, 253, 247, 0.96);
        border: 1.5px solid #E5E1C5;
        border-radius: 16px;
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
    }

    .stat-card-ncp:hover {
        transform: translateY(-3px);
        border-color: #F472B6;
        box-shadow: 0 12px 24px rgba(18, 52, 88, 0.1);
    }

    .stat-card-ncp .card-body .small {
        font-size: 0.98rem !important;
    }

    .card-header-navy {
        background-color: #123458 !important;
        color: #F7F6E5 !important;
        border-bottom: 3px solid #F472B6 !important;
        border-radius: 15px 15px 0 0 !important;
        font-weight: 700;
        font-size: 1.05rem;
    }

    .stat-num-ncp {
        color: #123458;
        font-weight: 800;
        font-size: 2.2rem;
        line-height: 1.15;
    }

    .stat-img-box {
        width: 58px;
        height: 58px;
        border-radius: 14px;
        background-color: #F7F6E5;
        border: 1.5px solid #E5E1C5;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        overflow: hidden;
    }

    .stat-img-box img {
        width: 44px;
        height: 44px;
        object-fit: contain;
    }

    .btn-add-nilai {
        background-color: #FCE7F3;
        color: #9D174D;
        border: 1.5px solid #F472B6;
        font-weight: 700;
        font-size: 0.96rem;
        border-radius: 10px;
        transition: all 0.15s ease;
    }

    .btn-add-nilai:hover {
        background-color: #DB2777;
        color: #FFFFFF;
        border-color: #DB2777;
    }

    .filter-bar-ncp {
        background-color: rgba(255, 253, 247, 0.96);
        border: 1.5px solid #E5E1C5;
        border-radius: 16px;
        padding: 15px 18px;
    }

    .filter-bar-ncp .form-label {
        font-size: 0.96rem !important;
    }

    .filter-select-ncp {
        border: 1.5px solid #DFDAA8;
        background-color: #F7F6E5;
        color: #123458;
        font-weight: 600;
        font-size: 0.98rem;
        border-radius: 10px;
        padding: 8px 12px;
    }

    .filter-select-ncp:focus {
        background-color: #FFFFFF;
        border-color: #DB2777;
        box-shadow: 0 0 0 0.2rem rgba(219, 39, 119, 0.14);
    }

    #ringkasanFilterText {
        font-size: 0.96rem !important;
    }

    .btn-reset-filter {
        border: 1.5px solid #DFDAA8;
        background-color: #FCE7F3;
        color: #9D174D;
        font-weight: 700;
        font-size: 0.94rem;
        border-radius: 10px;
        padding: 8px 15px;
        white-space: nowrap;
    }

    .btn-reset-filter:hover {
        background-color: #DB2777;
        color: #FFFFFF;
        border-color: #DB2777;
    }

    .donut-box {
        position: relative;
        height: 220px;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .donut-center-text {
        position: absolute;
        text-align: center;
        pointer-events: none;
        margin-bottom: 18px;
    }

    #persenTuntasLabel {
        font-size: 1.35rem !important;
    }

    .table-nilai-terbaru thead th {
        padding: 14px 18px;
        font-size: 0.96rem;
        font-weight: 800;
        color: #9D174D;
        background-color: #FCE7F3;
        border-bottom: 2px solid #F472B6;
        white-space: nowrap;
        text-align: left;
    }

    .table-nilai-terbaru thead th.col-center {
        text-align: center;
    }

    .table-nilai-terbaru tbody td {
        padding: 14px 18px;
        font-size: 1.04rem;
        border-color: #EFEBD4;
        text-align: left;
    }

    .table-nilai-terbaru tbody td small {
        font-size: 0.9rem;
    }

    .table-nilai-terbaru tbody td .badge {
        font-size: 0.9rem;
    }

    .table-nilai-terbaru tbody td.col-center {
        text-align: center;
    }

    .table-nilai-terbaru tbody tr:hover {
        background-color: #F7F6E5;
    }

    .remedial-chip {
        background-color: #FFFDF7;
        border: 1.5px solid #E5E1C5;
        border-radius: 12px;
        padding: 11px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
    }

    .remedial-chip .fw-bold {
        font-size: 0.98rem !important;
    }

    .remedial-chip small {
        font-size: 0.88rem;
    }

    .remedial-chip .badge {
        font-size: 0.88rem;
    }
</style>
@endpush

@section('content')
@php
    $user = auth()->user();
    $isGuru = $user && $user->role === 'guru';

    $fotoPath = $user->foto ?? $user->photo ?? $user->avatar ?? null;
    $fotoUrl = null;
    if (!empty($fotoPath)) {
        if (\Illuminate\Support\Str::startsWith($fotoPath, ['http://', 'https://', '/'])) {
            $fotoUrl = $fotoPath;
        } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($fotoPath)) {
            $fotoUrl = \Illuminate\Support\Facades\Storage::url($fotoPath);
        } elseif (file_exists(public_path($fotoPath))) {
            $fotoUrl = asset($fotoPath);
        } elseif (file_exists(public_path('images/' . ltrim($fotoPath, '/')))) {
            $fotoUrl = asset('images/' . ltrim($fotoPath, '/'));
        }
    }

    $inisialUser = strtoupper(mb_substr(trim($user->name ?? 'U'), 0, 1));

    $imgSiswa = "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><circle cx="32" cy="20" r="11" fill="#123458"/><path d="M12 52c0-11 9-19 20-19s20 8 20 19v3H12v-3z" fill="#EC4899"/><circle cx="48" cy="23" r="8" fill="#1b4978"/><path d="M40 52c0-7 5-13 12-14 4 1 7 5 7 10v4H40v-0z" fill="#F472B6"/></svg>');

    $imgMapel = "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><path d="M10 14c0-3 2-5 5-5h17v44H15c-3 0-5-2-5-5V14z" fill="#123458"/><path d="M54 14c0-3-2-5-5-5H32v44h17c3 0 5-2 5-5V14z" fill="#EC4899"/><rect x="16" y="17" width="10" height="3" rx="1.5" fill="#F7F6E5"/><rect x="16" y="24" width="10" height="3" rx="1.5" fill="#F7F6E5"/><rect x="38" y="17" width="10" height="3" rx="1.5" fill="#FFFDF7"/><rect x="38" y="24" width="10" height="3" rx="1.5" fill="#FFFDF7"/></svg>');

    $imgNilai = "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect x="14" y="8" width="36" height="48" rx="6" fill="#FFFDF7" stroke="#123458" stroke-width="3"/><rect x="23" y="5" width="18" height="7" rx="3" fill="#EC4899"/><path d="M21 24l4 4 7-7" fill="none" stroke="#123458" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><line x1="36" y1="24" x2="43" y2="24" stroke="#123458" stroke-width="3" stroke-linecap="round"/><path d="M21 37l4 4 7-7" fill="none" stroke="#EC4899" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><line x1="36" y1="37" x2="43" y2="37" stroke="#123458" stroke-width="3" stroke-linecap="round"/></svg>');

    $imgRata = "data:image/svg+xml;utf8," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect x="10" y="10" width="44" height="44" rx="10" fill="#123458"/><rect x="18" y="34" width="6" height="12" rx="2" fill="#F7F6E5"/><rect x="29" y="26" width="6" height="20" rx="2" fill="#F472B6"/><rect x="40" y="18" width="6" height="28" rx="2" fill="#EC4899"/><path d="M18 27l11-7 11-4" fill="none" stroke="#FFFDF7" stroke-width="2.5" stroke-linecap="round"/></svg>');

    $totalKetuntasan = max((int) $jumlahTuntas + (int) $jumlahRemedial, 1);
    $persenTuntas = round(((int) $jumlahTuntas / $totalKetuntasan) * 100);
@endphp

<div class="dash-banner d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <span class="dash-pill mb-2">
            <i class="bi bi-mortarboard-fill"></i>
            {{ $isGuru ? 'Mode Guru' : 'Mode Siswa' }}
        </span>
        <h4 class="mb-0 fw-bold text-white">Dashboard Penilaian Hasil Belajar</h4>
        <small style="color: rgba(247, 246, 229, 0.82);">Ringkasan data akademik siswa SMP</small>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        @if ($isGuru)
            <a href="{{ route('nilais.create') }}" class="btn btn-add-nilai btn-sm px-3 py-2">
                <i class="bi bi-plus-lg me-1"></i> Input Nilai Baru
            </a>
        @endif

        @if ($user)
            <button type="button"
                    class="dash-user-chip"
                    data-bs-toggle="modal"
                    data-bs-target="#modalGantiFotoDashboard"
                    title="Lihat atau ganti foto profil">
                @if ($fotoUrl)
                    <img src="{{ $fotoUrl }}" alt="Foto {{ $user->name }}" class="dash-avatar-mini">
                @else
                    <span class="dash-avatar-mini">{{ $inisialUser }}</span>
                @endif
                <div class="text-start pe-1">
                    <div class="dash-user-nama">{{ $user->name }}</div>
                    <div class="dash-user-aksi"><i class="bi bi-camera-fill me-1"></i>Ganti Foto</div>
                </div>
            </button>
        @endif
    </div>
</div>

@if (session('status') === 'foto-updated' || session('success_foto'))
    <div class="alert alert-success py-2 px-3 small rounded-3 mb-4">
        <i class="bi bi-check-circle-fill me-1"></i> Foto profil berhasil diperbarui.
    </div>
@endif

@if ($errors->has('foto'))
    <div class="alert alert-danger py-2 px-3 small rounded-3 mb-4">
        {{ $errors->first('foto') }}
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card stat-card-ncp h-100">
            <div class="card-body d-flex justify-content-between align-items-center gap-3">
                <div>
                    <div class="small fw-semibold" style="color: #5A6B7C;">Total Siswa</div>
                    <h3 class="stat-num-ncp mt-1 mb-0">{{ $totalSiswa }}</h3>
                </div>
                <div class="stat-img-box">
                    <img src="{{ $imgSiswa }}" alt="Ilustrasi Total Siswa">
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card-ncp h-100">
            <div class="card-body d-flex justify-content-between align-items-center gap-3">
                <div>
                    <div class="small fw-semibold" style="color: #5A6B7C;">Total Mata Pelajaran</div>
                    <h3 class="stat-num-ncp mt-1 mb-0">{{ $totalMapel }}</h3>
                </div>
                <div class="stat-img-box">
                    <img src="{{ $imgMapel }}" alt="Ilustrasi Total Mata Pelajaran">
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card-ncp h-100">
            <div class="card-body d-flex justify-content-between align-items-center gap-3">
                <div>
                    <div class="small fw-semibold" style="color: #5A6B7C;">Total Data Nilai</div>
                    <h3 class="stat-num-ncp mt-1 mb-0">{{ $totalNilai }}</h3>
                </div>
                <div class="stat-img-box">
                    <img src="{{ $imgNilai }}" alt="Ilustrasi Total Data Nilai">
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card-ncp h-100">
            <div class="card-body d-flex justify-content-between align-items-center gap-3">
                <div>
                    <div class="small fw-semibold" style="color: #5A6B7C;">Rata-Rata Nilai Akhir</div>
                    <h3 class="stat-num-ncp mt-1 mb-0">{{ number_format($rataRataNilai, 2) }}</h3>
                </div>
                <div class="stat-img-box">
                    <img src="{{ $imgRata }}" alt="Ilustrasi Rata-Rata Nilai Akhir">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Kelas & Mata Pelajaran -->
<div class="filter-bar-ncp mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-md-4">
            <label for="filterKelasStat" class="form-label small fw-bold mb-1" style="color: #123458;">
                Filter Kelas
            </label>
            <select id="filterKelasStat" class="form-select filter-select-ncp">
                <option value="all">Semua Kelas</option>
                @foreach ($daftarKelas ?? [] as $kls)
                    <option value="{{ $kls }}">Kelas {{ $kls }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label for="filterMapelStat" class="form-label small fw-bold mb-1" style="color: #123458;">
                Filter Mata Pelajaran
            </label>
            <select id="filterMapelStat" class="form-select filter-select-ncp">
                <option value="all">Semua Mata Pelajaran (10 Mapel)</option>
                @foreach ($daftarMapel ?? [] as $mpl)
                    <option value="{{ $mpl }}">{{ $mpl }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 d-flex justify-content-between justify-content-md-end align-items-center gap-3">
            <span class="small fw-semibold text-truncate" id="ringkasanFilterText" style="color: #5A6B7C;">
                Menampilkan semua data
            </span>
            <button type="button" class="btn btn-reset-filter" id="btnResetFilterStat">
                Reset Filter
            </button>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card stat-card-ncp h-100">
            <div class="card-header card-header-navy">
                Statistik Ketuntasan (Tuntas vs Remedial)
            </div>
            <div class="card-body d-flex flex-column gap-4 justify-content-center">
                <div class="donut-box">
                    <canvas id="ketuntasanChart"></canvas>
                    <div class="donut-center-text">
                        <div class="fw-bold" id="persenTuntasLabel" style="color: #123458; line-height: 1.1;">{{ $persenTuntas }}%</div>
                        <div style="color: #5A6B7C; font-size: 0.78rem; font-weight: 700;">TUNTAS</div>
                    </div>
                </div>

                <div style="border-top: 1px dashed #DFDAA8; padding-top: 14px;">
                    <div class="fw-bold mb-2" style="color: #123458; font-size: 0.98rem;">Grafik Rata-Rata per Mata Pelajaran</div>
                    <div style="height: 190px; width: 100%; position: relative;">
                        <canvas id="mapelChart"></canvas>
                        <div id="mapelEmptyNote" class="text-center py-4 d-none" style="color: #5A6B7C; font-size: 0.96rem;">
                            Tidak ada data nilai untuk filter yang dipilih.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="d-flex flex-column gap-4 h-100">
            <div class="card stat-card-ncp">
                <div class="card-header card-header-navy d-flex justify-content-between align-items-center">
                    <span>Data Nilai Terbaru</span>
                    <a href="{{ route('nilais.index') }}" class="btn btn-link text-decoration-none p-0 fw-semibold" style="color: #F9A8D4; font-size: 0.96rem;">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body p-2">
                    <div class="table-responsive">
                        <table class="table table-hover table-nilai-terbaru align-middle mb-0" id="tabelNilaiDashboard">
                            <thead>
                                <tr>
                                    <th>Siswa</th>
                                    <th>Mapel</th>
                                    <th class="col-center">Nilai Akhir</th>
                                    <th class="col-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($nilaiTerbaru as $item)
                                    @php
                                        $kelasRow = \App\Http\Controllers\DashboardController::normalizeKelas($item->siswa->kelas ?? '');
                                        $mapelRow = trim((string) ($item->mataPelajaran->nama_mapel ?? ''));
                                    @endphp
                                    <tr data-kelas="{{ $kelasRow }}"
                                        data-mapel="{{ $mapelRow }}">
                                        <td>
                                            <div class="fw-semibold" style="color: #123458;">{{ $item->siswa->nama_siswa ?? '-' }}</div>
                                            <small style="color: #5A6B7C;">Kelas {{ $kelasRow }}</small>
                                        </td>
                                        <td class="fw-medium" style="color: #123458;">{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                                        <td class="fw-bold col-center" style="color: #123458;">{{ number_format($item->nilai_akhir, 2) }}</td>
                                        <td class="col-center">
                                            <span class="badge rounded-pill px-3 py-1 {{ $item->status === 'Tuntas' ? 'bg-success' : '' }}"
                                                  style="{{ $item->status === 'Tuntas' ? '' : 'background-color: #FCE7F3; color: #9D174D; border: 1px solid #F472B6;' }}">
                                                {{ $item->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr id="rowNilaiKosongAwal">
                                        <td colspan="4" class="text-center py-4" style="color: #5A6B7C;">Belum ada data nilai.</td>
                                    </tr>
                                @endforelse
                                <tr id="rowNilaiFilterKosong" class="d-none">
                                    <td colspan="4" class="text-center py-4" style="color: #5A6B7C;">Tidak ada data nilai sesuai filter.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card stat-card-ncp">
                <div class="card-header card-header-navy d-flex justify-content-between align-items-center">
                    <span>Remedial per Kategori Kelas &amp; Mata Pelajaran</span>
                    <span class="fw-semibold" id="totalRemedialBadge" style="color: #F9A8D4; font-size: 0.98rem;">0 Siswa</span>
                </div>
                <div class="card-body">
                    <div style="height: 175px; width: 100%; position: relative;" class="mb-3">
                        <canvas id="remedialChart"></canvas>
                        <div id="remedialEmptyNote" class="text-center py-4 d-none" style="color: #5A6B7C; font-size: 0.96rem;">
                            Tidak ada data remedial untuk filter ini.
                        </div>
                    </div>
                    <div class="row g-2" id="remedialKategoriContainer"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ganti Foto Profil -->
<div class="modal fade" id="modalGantiFotoDashboard" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background-color: #FFFDF7; border: 1.5px solid #E5E1C5; border-radius: 16px;">
            <div class="modal-header" style="background-color: #123458; color: #F7F6E5; border-bottom: 3px solid #F472B6; border-radius: 14px 14px 0 0;">
                <h6 class="modal-title fw-bold mb-0">
                    <i class="bi bi-camera-fill me-2" style="color: #F9A8D4;"></i>Ganti Foto Profil
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form method="POST"
                  action="{{ Route::has('profile.photo.update') ? route('profile.photo.update') : url('/profile/photo') }}"
                  enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="modal-body">
                    <div class="text-center mb-3">
                        @if ($fotoUrl)
                            <img src="{{ $fotoUrl }}"
                                 alt="Preview Foto Profil"
                                 id="previewFotoDashModal"
                                 style="width: 104px; height: 104px; border-radius: 50%; object-fit: cover; border: 3px solid #DB2777; background-color: #FCE7F3;">
                        @else
                            <div id="placeholderFotoDashModal"
                                 class="mx-auto d-inline-flex align-items-center justify-content-center"
                                 style="width: 104px; height: 104px; border-radius: 50%; border: 3px solid #DB2777; background-color: #FCE7F3; color: #9D174D; font-size: 2.1rem; font-weight: 800;">
                                {{ $inisialUser }}
                            </div>
                            <img src=""
                                 alt="Preview Foto Profil"
                                 id="previewFotoDashModal"
                                 class="d-none"
                                 style="width: 104px; height: 104px; border-radius: 50%; object-fit: cover; border: 3px solid #DB2777; background-color: #FCE7F3;">
                        @endif
                        <div class="small fw-bold mt-2" style="color: #123458;">{{ $user->name ?? '' }}</div>
                    </div>

                    <label for="inputFotoDashBaru" class="form-label small fw-bold" style="color: #123458;">
                        Pilih Foto Baru (Wajib file gambar, maks. 10 MB)
                    </label>
                    <input type="file"
                           id="inputFotoDashBaru"
                           name="foto"
                           accept="image/jpeg,image/png,image/webp"
                           class="form-control filter-select-ncp"
                           required>
                    <div class="small mt-1" id="hintFotoDashBaru" style="color: #5A6B7C;">
                        JPG/PNG/WEBP (maks. 10 MB)
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-reset-filter" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-add-nilai px-3 py-2">
                        <i class="bi bi-check2 me-1"></i> Simpan Foto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function () {
        const maxBytes = 10 * 1024 * 1024; // 10 MB
        const inputFotoDash = document.getElementById('inputFotoDashBaru');
        const previewFotoDash = document.getElementById('previewFotoDashModal');
        const placeholderFotoDash = document.getElementById('placeholderFotoDashModal');
        const hintFotoDash = document.getElementById('hintFotoDashBaru');

        if (inputFotoDash && previewFotoDash) {
            inputFotoDash.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) return;

                if (file.size > maxBytes) {
                    this.value = '';
                    if (hintFotoDash) {
                        hintFotoDash.textContent = 'Ukuran file melebihi batas maksimal 10 MB.';
                        hintFotoDash.style.color = '#DC2626';
                    }
                    return;
                }

                if (hintFotoDash) {
                    hintFotoDash.textContent = 'JPG/PNG/WEBP (maks. 10 MB)';
                    hintFotoDash.style.color = '#5A6B7C';
                }

                const reader = new FileReader();
                reader.onload = function (e) {
                    previewFotoDash.src = e.target.result;
                    previewFotoDash.classList.remove('d-none');
                    if (placeholderFotoDash) {
                        placeholderFotoDash.classList.add('d-none');
                    }
                };
                reader.readAsDataURL(file);
            });
        }

        const rawData = @json($dataNilaiStatistik ?? []);
        const filterKelas = document.getElementById('filterKelasStat');
        const filterMapel = document.getElementById('filterMapelStat');
        const btnReset = document.getElementById('btnResetFilterStat');
        const ringkasanText = document.getElementById('ringkasanFilterText');
        const persenLabel = document.getElementById('persenTuntasLabel');
        const totalRemedialBadge = document.getElementById('totalRemedialBadge');
        const remedialContainer = document.getElementById('remedialKategoriContainer');
        const mapelEmptyNote = document.getElementById('mapelEmptyNote');
        const remedialEmptyNote = document.getElementById('remedialEmptyNote');

        const palette = ['#123458', '#EC4899', '#F472B6', '#1b4978'];

        let donutChart = null;
        let mapelChart = null;
        let remedialChart = null;

        const donutCanvas = document.getElementById('ketuntasanChart');
        if (donutCanvas) {
            donutChart = new Chart(donutCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['Tuntas', 'Remedial'],
                    datasets: [{
                        data: [{{ (int) $jumlahTuntas }}, {{ (int) $jumlahRemedial }}],
                        backgroundColor: ['#123458', '#EC4899'],
                        borderColor: '#FFFDF7',
                        borderWidth: 2,
                        cutout: '64%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 13
                                }
                            }
                        }
                    }
                }
            });
        }

        const mapelCanvas = document.getElementById('mapelChart');
        if (mapelCanvas) {
            mapelChart = new Chart(mapelCanvas, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Rata-Rata Nilai',
                        data: [],
                        backgroundColor: [],
                        borderRadius: 8,
                        maxBarThickness: 56
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                font: {
                                    size: 12
                                }
                            }
                        },
                        x: {
                            ticks: {
                                font: {
                                    size: 12
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return 'Rata-Rata: ' + Number(context.parsed.y || 0).toFixed(2);
                                }
                            }
                        }
                    }
                }
            });
        }

        const remedialCanvas = document.getElementById('remedialChart');
        if (remedialCanvas) {
            remedialChart = new Chart(remedialCanvas, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Jumlah Remedial',
                        data: [],
                        backgroundColor: [],
                        borderRadius: 8,
                        maxBarThickness: 48
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                precision: 0,
                                font: {
                                    size: 12
                                }
                            }
                        },
                        x: {
                            ticks: {
                                font: {
                                    size: 12
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return 'Jumlah Remedial: ' + Number(context.parsed.y || 0);
                                }
                            }
                        }
                    }
                }
            });
        }

        function updateDashboardFilter() {
            const klsVal = filterKelas ? filterKelas.value : 'all';
            const mplVal = filterMapel ? filterMapel.value : 'all';

            const filtered = rawData.filter(function (row) {
                const matchKls = (klsVal === 'all') || (String(row.kelas || '') === klsVal);
                const matchMpl = (mplVal === 'all') || (String(row.mapel || '') === mplVal);
                return matchKls && matchMpl;
            });

            let tuntasCount = 0;
            let remedialCount = 0;
            const mapelStats = {};
            const remedialStats = {};

            filtered.forEach(function (row) {
                const isTuntas = String(row.status || '').toLowerCase() === 'tuntas';
                if (isTuntas) {
                    tuntasCount++;
                } else {
                    remedialCount++;
                    const remKey = 'Kelas ' + (row.kelas || '-') + ' - ' + (row.mapel || '-');
                    remedialStats[remKey] = (remedialStats[remKey] || 0) + 1;
                }

                const mplName = row.mapel || '-';
                const nilai = Number(row.nilai_akhir || 0);
                if (!mapelStats[mplName]) {
                    mapelStats[mplName] = { sum: 0, count: 0 };
                }
                mapelStats[mplName].sum += nilai;
                mapelStats[mplName].count += 1;
            });

            const totalKet = Math.max(tuntasCount + remedialCount, 1);
            const persen = Math.round((tuntasCount / totalKet) * 100);
            if (persenLabel) {
                persenLabel.textContent = persen + '%';
            }

            if (donutChart) {
                donutChart.data.datasets[0].data = [tuntasCount, remedialCount];
                donutChart.update();
            }

            const mapelKeys = Object.keys(mapelStats);
            const mapelAvgs = mapelKeys.map(function (k) {
                return Number((mapelStats[k].sum / mapelStats[k].count).toFixed(2));
            });

            if (mapelEmptyNote) {
                mapelEmptyNote.classList.toggle('d-none', mapelKeys.length > 0);
            }
            if (mapelChart) {
                mapelChart.data.labels = mapelKeys;
                mapelChart.data.datasets[0].data = mapelAvgs;
                mapelChart.data.datasets[0].backgroundColor = mapelKeys.map(function (_, idx) {
                    return palette[idx % palette.length];
                });
                mapelChart.update();
            }

            const remKeys = Object.keys(remedialStats);
            const remVals = remKeys.map(function (k) {
                return remedialStats[k];
            });

            if (totalRemedialBadge) {
                totalRemedialBadge.textContent = remedialCount + ' Siswa';
            }
            if (remedialEmptyNote) {
                remedialEmptyNote.classList.toggle('d-none', remKeys.length > 0);
            }
            if (remedialChart) {
                remedialChart.data.labels = remKeys;
                remedialChart.data.datasets[0].data = remVals;
                remedialChart.data.datasets[0].backgroundColor = remKeys.map(function (_, idx) {
                    return palette[idx % palette.length];
                });
                remedialChart.update();
            }

            if (remedialContainer) {
                remedialContainer.innerHTML = '';
                remKeys.forEach(function (label) {
                    const col = document.createElement('div');
                    col.className = 'col-md-6';
                    col.innerHTML =
                        '<div class="remedial-chip">' +
                            '<div>' +
                                '<div class="fw-bold" style="color: #123458;">' + label + '</div>' +
                                '<small style="color: #5A6B7C;">Perlu tindak lanjut remedial</small>' +
                            '</div>' +
                            '<span class="badge rounded-pill px-3 py-1" style="background-color: #FCE7F3; color: #9D174D; border: 1px solid #F472B6;">' +
                                remedialStats[label] + ' Siswa' +
                            '</span>' +
                        '</div>';
                    remedialContainer.appendChild(col);
                });
            }

            const rows = document.querySelectorAll('#tabelNilaiDashboard tbody tr[data-kelas]');
            let visibleRows = 0;
            rows.forEach(function (tr) {
                const trKls = tr.getAttribute('data-kelas') || '';
                const trMpl = tr.getAttribute('data-mapel') || '';
                const show = (klsVal === 'all' || trKls === klsVal) && (mplVal === 'all' || trMpl === mplVal);
                tr.classList.toggle('d-none', !show);
                if (show) visibleRows++;
            });

            const emptyFilterRow = document.getElementById('rowNilaiFilterKosong');
            if (emptyFilterRow && rows.length > 0) {
                emptyFilterRow.classList.toggle('d-none', visibleRows > 0);
            }

            if (ringkasanText) {
                if (klsVal === 'all' && mplVal === 'all') {
                    ringkasanText.textContent = 'Menampilkan semua data';
                } else {
                    const parts = [];
                    if (klsVal !== 'all') parts.push('Kelas ' + klsVal);
                    if (mplVal !== 'all') parts.push(mplVal);
                    ringkasanText.textContent = 'Filter: ' + parts.join(' • ');
                }
            }
        }

        if (filterKelas) {
            filterKelas.addEventListener('change', updateDashboardFilter);
        }
        if (filterMapel) {
            filterMapel.addEventListener('change', updateDashboardFilter);
        }
        if (btnReset) {
            btnReset.addEventListener('click', function () {
                if (filterKelas) filterKelas.value = 'all';
                if (filterMapel) filterMapel.value = 'all';
                updateDashboardFilter();
            });
        }

        updateDashboardFilter();
    })();
</script>
@endpush