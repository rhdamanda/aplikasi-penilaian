

<?php $__env->startSection('title', 'Data Siswa'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    body {
        background-color: #FCE7F3;
        background-image:
            linear-gradient(rgba(255, 253, 247, 0.35), rgba(247, 246, 229, 0.35)),
            url("<?php echo e(asset('images/pinkdinding.jpeg')); ?>");
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        background-repeat: no-repeat;
    }

    .siswa-page-wrap,
    .siswa-page-wrap .btn,
    .siswa-page-wrap .form-control,
    .siswa-page-wrap .form-select,
    .siswa-page-wrap .table {
        font-family: 'Plus Jakarta Sans', 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
    }

    .page-head-ncp {
        background-color: #123458;
        color: #F7F6E5;
        border: 1.5px solid #0b223a;
        border-bottom: 4px solid #F472B6;
        border-radius: 18px;
        padding: 20px 24px;
        box-shadow: 0 10px 24px rgba(18, 52, 88, 0.14);
    }

    .page-head-ncp h4 {
        font-size: 1.6rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .page-head-ncp small {
        font-size: 1rem;
        font-weight: 500;
    }

    .stat-card-ncp {
        background-color: rgba(255, 253, 247, 0.96);
        border: 1.5px solid #E5E1C5;
        border-radius: 16px;
        box-shadow: 0 10px 22px rgba(18, 52, 88, 0.08);
    }

    .kelas-card-interaktif {
        position: relative;
        width: 100%;
        text-align: left;
        background-color: rgba(255, 253, 247, 0.96);
        border: 1.5px solid #E5E1C5;
        border-radius: 16px;
        padding: 15px 18px;
        cursor: pointer;
        transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background-color 0.18s ease;
        box-shadow: 0 8px 20px rgba(18, 52, 88, 0.08);
    }

    .kelas-card-interaktif:hover {
        transform: translateY(-2px);
        border-color: #F472B6;
        background-color: rgba(247, 246, 229, 0.98);
        box-shadow: 0 12px 22px rgba(18, 52, 88, 0.12);
    }

    .kelas-card-interaktif.is-active {
        background-color: #123458;
        border-color: #123458;
        box-shadow: 0 12px 22px rgba(18, 52, 88, 0.18);
    }

    .kelas-card-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 6px;
    }

    .kelas-card-judul {
        font-size: 0.9rem;
        font-weight: 800;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        color: #5A6B7C;
        transition: color 0.18s ease;
    }

    .kelas-card-interaktif.is-active .kelas-card-judul {
        color: #F9A8D4;
    }

    .kelas-card-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #FCE7F3;
        color: #9D174D;
        border: 1.5px solid #F472B6;
        flex-shrink: 0;
        transition: all 0.18s ease;
    }

    .kelas-card-icon i {
        font-size: 1.65rem;
        line-height: 1;
    }

    .kelas-card-interaktif.is-active .kelas-card-icon {
        background-color: #EC4899;
        color: #FFFFFF;
        border-color: #F472B6;
    }

    .kelas-card-angka {
        font-size: 1.95rem;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.02em;
        font-variant-numeric: tabular-nums;
        color: #123458;
        transition: color 0.18s ease;
    }

    .kelas-card-interaktif.is-active .kelas-card-angka {
        color: #FFFDF7;
    }

    .kelas-card-sub {
        font-size: 0.84rem;
        font-weight: 600;
        color: #7A8A9A;
        margin-top: 6px;
        transition: color 0.18s ease;
    }

    .kelas-card-interaktif.is-active .kelas-card-sub {
        color: #F7F6E5;
    }

    .btn-pink-ncp {
        background-color: #FCE7F3;
        color: #9D174D;
        border: 1.5px solid #F472B6;
        font-weight: 700;
        font-size: 0.98rem;
        border-radius: 10px;
        transition: all 0.15s ease;
        white-space: nowrap;
    }

    .btn-pink-ncp:hover {
        background-color: #DB2777;
        color: #FFFFFF;
        border-color: #DB2777;
    }

    .btn-pdf-ncp {
        background-color: #1d446e;
        color: #FFFFFF;
        border: 1.5px solid rgba(247, 246, 229, 0.28);
        font-weight: 700;
        font-size: 0.98rem;
        border-radius: 10px;
        padding: 9px 16px;
        white-space: nowrap;
        transition: all 0.15s ease;
    }

    .btn-pdf-ncp:hover {
        background-color: #27588c;
        color: #FFFFFF;
        border-color: #F472B6;
    }

    .cari-siswa-input,
    .sort-siswa-select {
        border: 1.5px solid #DFDAA8;
        background-color: #F7F6E5;
        color: #123458;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 10px;
        padding: 9px 15px;
    }

    .cari-siswa-input:focus,
    .sort-siswa-select:focus {
        background-color: #FFFFFF;
        border-color: #DB2777;
        box-shadow: 0 0 0 0.2rem rgba(219, 39, 119, 0.14);
    }

    .btn-reset-siswa {
        border: 1.5px solid #DFDAA8;
        background-color: #FCE7F3;
        color: #9D174D;
        font-weight: 700;
        font-size: 0.98rem;
        border-radius: 10px;
        padding: 9px 16px;
        white-space: nowrap;
        transition: all 0.15s ease;
    }

    .btn-reset-siswa:hover {
        background-color: #DB2777;
        color: #FFFFFF;
        border-color: #DB2777;
    }

    #labelStatusFilterSiswa {
        font-size: 1.02rem !important;
    }

    .table-siswa-ncp {
        background-color: #FFFDF7;
    }

    .table-siswa-ncp thead th {
        padding: 14px 18px;
        font-size: 0.98rem;
        font-weight: 800;
        letter-spacing: 0.02em;
        color: #9D174D;
        background-color: #FCE7F3;
        border-bottom: 2px solid #F472B6;
        white-space: nowrap;
    }

    .table-siswa-ncp tbody td {
        padding: 14px 18px;
        font-size: 1.06rem;
        border-color: #EFEBD4;
    }

    .table-siswa-ncp tbody tr:hover {
        background-color: #F7F6E5;
    }

    .nis-chip {
        background-color: #F7F6E5;
        color: #123458;
        border: 1px solid #DFDAA8;
        font-weight: 700;
        font-size: 0.96rem;
        font-variant-numeric: tabular-nums;
        padding: 5px 12px;
        border-radius: 8px;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    }

    .kelas-chip {
        background-color: #FCE7F3;
        color: #9D174D;
        font-weight: 700;
        font-size: 0.96rem;
        padding: 5px 13px;
        border-radius: 999px;
    }

    .nama-siswa-link {
        color: #123458;
        font-weight: 800;
        font-size: 1.06rem;
        text-decoration: none;
        cursor: pointer;
    }

    .nama-siswa-link:hover {
        color: #DB2777;
        text-decoration: underline;
    }

    #paginationSiswaWrap svg {
        width: 16px !important;
        height: 16px !important;
        max-width: 16px !important;
        max-height: 16px !important;
        display: inline-block !important;
    }

    #paginationSiswaWrap nav[role="navigation"] > div:first-child,
    #paginationSiswaWrap p.text-sm.text-gray-700 {
        display: none !important;
    }

    .dokumen-laporan-siswa {
        background-color: #FFFFFF;
        color: #000000;
        font-family: "Times New Roman", Times, Georgia, serif;
        padding: 8px 4px;
    }

    .kop-siswa-pdf {
        display: grid;
        grid-template-columns: 78px 1fr 78px;
        align-items: center;
        gap: 10px;
        border-bottom: 2.5px solid #000000;
        padding-bottom: 10px;
        margin-bottom: 12px;
    }

    .kop-siswa-pdf img {
        width: 72px;
        height: 72px;
        object-fit: contain;
        justify-self: start;
    }

    .kop-siswa-tengah {
        text-align: center;
    }

    .kop-siswa-judul {
        font-size: 13pt;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        line-height: 1.25;
        margin: 0;
    }

    .kop-siswa-instansi {
        font-size: 12pt;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        line-height: 1.25;
        margin: 2px 0 0 0;
    }

    .kop-siswa-alamat {
        font-size: 10pt;
        line-height: 1.35;
        margin: 2px 0 0 0;
    }

    .meta-siswa-pdf {
        display: flex;
        justify-content: space-between;
        gap: 24px;
        font-size: 10.5pt;
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 1px solid #000000;
    }

    .meta-siswa-table {
        border-collapse: collapse;
    }

    .meta-siswa-table td {
        padding: 2px 6px 2px 0;
        font-size: 10.5pt;
        line-height: 1.4;
        color: #000000;
    }

    .tabel-cetak-siswa {
        width: 100%;
        border-collapse: collapse;
        margin-top: 6px;
        font-size: 10.5pt;
        color: #000000;
    }

    .tabel-cetak-siswa th,
    .tabel-cetak-siswa td {
        border: 1px solid #000000;
        padding: 6px 8px;
        color: #000000;
    }

    .tabel-cetak-siswa th {
        font-weight: 700;
        background-color: #F8FAFC;
    }

    .ttd-siswa-pdf {
        display: flex;
        justify-content: flex-end;
        margin-top: 34px;
        page-break-inside: avoid;
        break-inside: avoid;
        font-size: 11pt;
        line-height: 1.45;
        color: #000000;
    }

    .ttd-siswa-box {
        width: 230px;
        text-align: center;
    }

    .ttd-siswa-jarak {
        height: 72px;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 15mm 16mm 15mm 16mm;
        }

        html,
        body,
        main,
        section,
        div,
        .siswa-page-wrap,
        .container,
        .container-fluid,
        .content-wrapper,
        .card,
        .card-body,
        .table-responsive,
        .modal,
        .modal-dialog,
        .modal-content,
        .modal-body {
            background: #FFFFFF !important;
            background-color: #FFFFFF !important;
            background-image: none !important;
            color: #000000 !important;
            border: none !important;
            box-shadow: none !important;
        }

        body,
        .siswa-page-wrap,
        .siswa-page-wrap .table,
        .siswa-page-wrap .btn,
        .siswa-page-wrap .form-control,
        .siswa-page-wrap .form-select,
        .dokumen-laporan-siswa {
            padding: 0 !important;
            margin: 0 !important;
            font-family: "Times New Roman", Times, Georgia, serif !important;
            font-size: 11pt !important;
            line-height: 1.4 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        nav,
        header,
        footer,
        .navbar,
        .no-print,
        .page-head-ncp,
        .kelas-interaktif-grid,
        .stat-card-ncp,
        .modal-header,
        .modal-footer,
        .modal-backdrop {
            display: none !important;
        }

        .modal {
            position: static !important;
            display: block !important;
            opacity: 1 !important;
            overflow: visible !important;
        }

        .modal-dialog {
            max-width: 100% !important;
            width: 100% !important;
            margin: 0 !important;
            transform: none !important;
        }

        .modal-body {
            padding: 0 !important;
        }

        .dokumen-laporan-siswa {
            display: block !important;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<?php
    $isGuru = auth()->check() && auth()->user()->role === 'guru';

    $normalisasiKelas = function (?string $kelas): string {
        $clean = strtoupper(trim((string) $kelas));
        $clean = preg_replace('/\s+/', ' ', $clean);
        $fixed = str_replace('L', 'I', $clean);

        return match ($fixed) {
            '7', 'VII', 'KELAS 7', 'KELAS VII' => 'VII',
            '8', 'VIII', 'KELAS 8', 'KELAS VIII' => 'VIII',
            '9', 'IX', 'KELAS 9', 'KELAS IX' => 'IX',
            default => $fixed,
        };
    };

    $koleksiHalaman = method_exists($siswas, 'getCollection') ? $siswas->getCollection() : collect($siswas);

    if (isset($semuaSiswa) && is_iterable($semuaSiswa)) {
        $daftarSemuaSiswa = collect($semuaSiswa);
    } elseif (class_exists(\App\Models\Siswa::class)) {
        $daftarSemuaSiswa = \App\Models\Siswa::orderBy('id')->get();
    } else {
        $daftarSemuaSiswa = $koleksiHalaman;
    }

    $kelasNormalList = $daftarSemuaSiswa->map(fn ($s) => $normalisasiKelas($s->kelas ?? ''));

    $jmlTotal = $daftarSemuaSiswa->count();
    $jmlVii = $kelasNormalList->filter(fn ($k) => $k === 'VII')->count();
    $jmlViii = $kelasNormalList->filter(fn ($k) => $k === 'VIII')->count();
    $jmlIx = $kelasNormalList->filter(fn ($k) => $k === 'IX')->count();

    $pembagi = max($jmlTotal, 1);
    $pctVii = round(($jmlVii / $pembagi) * 100);
    $pctViii = round(($jmlViii / $pembagi) * 100);
    $pctIx = round(($jmlIx / $pembagi) * 100);

    $kartuInteraktif = [
        [
            'kelas' => 'all',
            'judul' => 'Semua Kelas',
            'icon' => 'bi-people-fill',
            'jumlah' => $jmlTotal,
            'sub' => 'Klik untuk tampilkan semua',
        ],
        [
            'kelas' => 'VII',
            'judul' => 'Kelas VII',
            'icon' => 'bi-mortarboard-fill',
            'jumlah' => $jmlVii,
            'sub' => $pctVii . '% dari total siswa',
        ],
        [
            'kelas' => 'VIII',
            'judul' => 'Kelas VIII',
            'icon' => 'bi-journal-bookmark-fill',
            'jumlah' => $jmlViii,
            'sub' => $pctViii . '% dari total siswa',
        ],
        [
            'kelas' => 'IX',
            'judul' => 'Kelas IX',
            'icon' => 'bi-award-fill',
            'jumlah' => $jmlIx,
            'sub' => $pctIx . '% dari total siswa',
        ],
    ];

    $routePdfSiswa = Route::has('siswas.export-pdf')
        ? route('siswas.export-pdf')
        : (Route::has('siswas.pdf') ? route('siswas.pdf') : null);

    $jumlahKolom = $isGuru ? 5 : 4;
?>

<div class="siswa-page-wrap">
    <div class="page-head-ncp d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="mb-1 fw-bold text-white">
                <i class="bi bi-people-fill me-2" style="color: #F9A8D4;"></i>Data Siswa
            </h4>
            <small style="color: rgba(247, 246, 229, 0.85);">
                <?php if($isGuru): ?>
                    Kelola data identitas siswa, NIS, dan kelas aktif
                <?php else: ?>
                    Menampilkan data siswa pada kelas yang sama
                <?php endif; ?>
            </small>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 no-print">
            <button type="button" class="btn btn-pdf-ncp" id="btnBukaPreviewPdfSiswa" title="Cek pratinjau & ekspor PDF data siswa">
                <i class="bi bi-printer-fill me-1"></i> Ekspor PDF
            </button>
            <?php if($isGuru && Route::has('siswas.create')): ?>
                <a href="<?php echo e(route('siswas.create')); ?>" class="btn btn-pink-ncp btn-sm px-3 py-2">
                    <i class="bi bi-person-plus-fill me-1"></i> Tambah Siswa
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-3 mb-4 kelas-interaktif-grid no-print" id="kartuFilterKelasGrid">
        <?php $__currentLoopData = $kartuInteraktif; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kartu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-lg-3">
                <button type="button"
                        class="kelas-card-interaktif <?php echo e($kartu['kelas'] === 'all' ? 'is-active' : ''); ?>"
                        data-kelas="<?php echo e($kartu['kelas']); ?>">
                    <div class="kelas-card-top">
                        <span class="kelas-card-judul"><?php echo e($kartu['judul']); ?></span>
                        <span class="kelas-card-icon">
                            <i class="bi <?php echo e($kartu['icon']); ?>"></i>
                        </span>
                    </div>
                    <div class="kelas-card-angka"><?php echo e($kartu['jumlah']); ?></div>
                    <div class="kelas-card-sub"><?php echo e($kartu['sub']); ?></div>
                </button>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="stat-card-ncp p-3 mb-4 no-print">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div class="small fw-bold" style="color: #123458;" id="labelStatusFilterSiswa">
                Menampilkan: Semua Kelas
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <input
                    type="text"
                    id="cariSiswaInput"
                    class="form-control cari-siswa-input"
                    style="min-width: 215px;"
                    placeholder="Cari nama atau NIS..."
                >
                <select id="urutkanSiswaSelect" class="form-select sort-siswa-select" style="width: auto;">
                    <option value="default">Urutan Awal</option>
                    <option value="nama-asc">Nama (A - Z)</option>
                    <option value="nama-desc">Nama (Z - A)</option>
                    <option value="nis-asc">NIS (Kecil - Besar)</option>
                </select>
                <button type="button" class="btn btn-reset-siswa" id="btnResetSiswa">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <div class="card stat-card-ncp overflow-hidden">
        <div class="card-body p-2">
            <div class="table-responsive">
                <table class="table table-hover table-siswa-ncp align-middle mb-0" id="tabelSiswa">
                    <thead>
                        <tr>
                            <th width="65" class="text-center">No</th>
                            <th width="140" class="text-center">NIS</th>
                            <th>Nama Siswa</th>
                            <th width="130" class="text-center">Kelas</th>
                            <?php if($isGuru): ?>
                                <th width="185" class="text-center no-print">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $daftarSemuaSiswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $noUrut = $index + 1;
                                $nisSiswa = (string) ($siswa->nis ?? '-');
                                $namaSiswa = (string) ($siswa->nama_siswa ?? $siswa->nama ?? '-');
                                $klsBersih = $normalisasiKelas($siswa->kelas ?? '');

                                $nilaiSiswaPayload = [];
                                if (isset($siswa->nilais)) {
                                    $nilaiSiswaPayload = collect($siswa->nilais)->map(function ($n) {
                                        return [
                                            'mapel' => $n->mataPelajaran->nama_mapel ?? '-',
                                            'nilai_akhir' => number_format((float) ($n->nilai_akhir ?? 0), 2),
                                            'status' => $n->status ?? '-',
                                        ];
                                    })->values()->all();
                                }
                            ?>
                            <tr data-kelas="<?php echo e($klsBersih); ?>"
                                data-no-awal="<?php echo e($noUrut); ?>"
                                data-nis="<?php echo e($nisSiswa); ?>"
                                data-nama-asli="<?php echo e($namaSiswa); ?>"
                                data-nama="<?php echo e(strtolower($namaSiswa)); ?>"
                                data-nis-sort="<?php echo e(strtolower($nisSiswa)); ?>"
                                data-search="<?php echo e(strtolower($nisSiswa . ' ' . $namaSiswa . ' ' . $klsBersih)); ?>">
                                <td class="text-center fw-semibold no-urut-cell" style="color: #5A6B7C;"><?php echo e($noUrut); ?></td>
                                <td class="text-center"><span class="nis-chip"><?php echo e($nisSiswa); ?></span></td>
                                <td class="fw-bold" style="color: #123458;">
                                    <span class="nama-siswa-link btn-detail-siswa"
                                          data-nis="<?php echo e($nisSiswa); ?>"
                                          data-nama="<?php echo e($namaSiswa); ?>"
                                          data-kelas="<?php echo e($klsBersih ?: '-'); ?>"
                                          data-nilais='<?php echo json_encode($nilaiSiswaPayload, 15, 512) ?>'
                                          title="Lihat detail siswa">
                                        <?php echo e($namaSiswa); ?>

                                    </span>
                                </td>
                                <td class="text-center"><span class="kelas-chip"><?php echo e($klsBersih ?: '-'); ?></span></td>
                                <?php if($isGuru): ?>
                                    <td class="text-center no-print">
                                        <div class="d-inline-flex gap-1">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary rounded-3 btn-detail-siswa"
                                                    data-nis="<?php echo e($nisSiswa); ?>"
                                                    data-nama="<?php echo e($namaSiswa); ?>"
                                                    data-kelas="<?php echo e($klsBersih ?: '-'); ?>"
                                                    data-nilais='<?php echo json_encode($nilaiSiswaPayload, 15, 512) ?>'
                                                    title="Detail Siswa">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <?php if(Route::has('siswas.edit')): ?>
                                                <a href="<?php echo e(route('siswas.edit', $siswa->id)); ?>" class="btn btn-sm btn-outline-secondary rounded-3" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                            <?php endif; ?>
                                            <?php if(Route::has('siswas.destroy')): ?>
                                                <form action="<?php echo e(route('siswas.destroy', $siswa->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus data siswa ini?')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="<?php echo e($jumlahKolom); ?>" class="text-center py-4" style="color: #5A6B7C;">
                                    Belum ada data siswa.
                                </td>
                            </tr>
                        <?php endif; ?>
                        <tr id="rowSiswaKosongFilter" class="d-none">
                            <td colspan="<?php echo e($jumlahKolom); ?>" class="text-center py-4" style="color: #5A6B7C;">
                                Tidak ada data siswa yang sesuai dengan filter atau kata kunci.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    
    <div class="modal fade" id="modalPreviewPdfSiswa" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content" style="background-color: #FFFDF7; border: 1.5px solid #E5E1C5; border-radius: 16px;">
                <div class="modal-header" style="background-color: #123458; color: #F7F6E5; border-bottom: 3px solid #F472B6; border-radius: 14px 14px 0 0;">
                    <h6 class="modal-title fw-bold mb-0">
                        <i class="bi bi-file-earmark-pdf-fill me-2" style="color: #F9A8D4;"></i>Cek Pratinjau Laporan Data Siswa Sebelum Unduh / Cetak
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4" style="background-color: #F1EFE2;">
                    <div class="p-3 p-md-4 rounded-3 shadow-sm dokumen-laporan-siswa" id="areaPratinjauPdfSiswa">
                        <div class="kop-siswa-pdf">
                            <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo SMP Negeri 1 Bukittinggi" onerror="this.style.visibility='hidden'">
                            <div class="kop-siswa-tengah">
                                <div class="kop-siswa-judul">LAPORAN DATA SISWA SMP N 1 BUKITTINGGI</div>
                                <div class="kop-siswa-instansi">SMP NEGERI 1 BUKITTINGGI</div>
                                <div class="kop-siswa-alamat">Jl. Sudirman No. 1, Benteng Pasar Atas, Kec. Guguk Panjang, Kota Bukittinggi</div>
                            </div>
                            <div style="width: 78px;"></div>
                        </div>

                        <div class="meta-siswa-pdf">
                            <table class="meta-siswa-table">
                                <tr>
                                    <td><strong>Filter Kelas</strong></td>
                                    <td>:</td>
                                    <td id="pdfSiswaMetaKelas">Semua Kelas</td>
                                </tr>
                                <tr>
                                    <td><strong>Pencarian</strong></td>
                                    <td>:</td>
                                    <td id="pdfSiswaMetaCari">-</td>
                                </tr>
                            </table>

                            <table class="meta-siswa-table">
                                <tr>
                                    <td><strong>Jumlah Data</strong></td>
                                    <td>:</td>
                                    <td id="pdfSiswaMetaJumlah"><?php echo e($jmlTotal); ?> Siswa</td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal Cetak</strong></td>
                                    <td>:</td>
                                    <td><?php echo e(now()->translatedFormat('d F Y')); ?></td>
                                </tr>
                            </table>
                        </div>

                        <div class="table-responsive">
                            <table class="tabel-cetak-siswa">
                                <thead>
                                    <tr>
                                        <th width="55" class="text-center">No</th>
                                        <th width="140" class="text-center">NIS</th>
                                        <th>Nama Siswa</th>
                                        <th width="120" class="text-center">Kelas</th>
                                    </tr>
                                </thead>
                                <tbody id="pdfSiswaPreviewBody"></tbody>
                            </table>
                        </div>

                        <div class="ttd-siswa-pdf">
                            <div class="ttd-siswa-box">
                                <div>Bukittinggi, <?php echo e(now()->translatedFormat('d F Y')); ?></div>
                                <div>Petugas / Wali Kelas</div>
                                <div class="ttd-siswa-jarak"></div>
                                <div>_____________________________</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between" style="background-color: #FFFDF7; border-top: 1.5px solid #E5E1C5;">
                    <button type="button" class="btn btn-reset-siswa px-3 py-2" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i> Batal / Cek Lagi
                    </button>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-pdf-ncp px-3 py-2" id="btnKonfirmasiCetakPdfSiswa">
                            <i class="bi bi-printer me-1"></i> Konfirmasi Cetak / Simpan PDF
                        </button>
                        <?php if($routePdfSiswa): ?>
                            <a href="<?php echo e($routePdfSiswa); ?>" target="_blank" class="btn btn-pink-ncp px-3 py-2" id="btnKonfirmasiUnduhPdfSiswa">
                                <i class="bi bi-file-earmark-arrow-down-fill me-1"></i> Konfirmasi Unduh PDF
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalDetailSiswa" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background-color: #FFFDF7; border: 1.5px solid #E5E1C5; border-radius: 16px;">
                <div class="modal-header" style="background-color: #123458; color: #F7F6E5; border-bottom: 3px solid #F472B6; border-radius: 14px 14px 0 0;">
                    <h6 class="modal-title fw-bold mb-0">
                        <i class="bi bi-person-vcard me-2" style="color: #F9A8D4;"></i>Detail Data Siswa
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3 p-3 rounded-3" style="background-color: #F7F6E5; border: 1px solid #DFDAA8;">
                        <div class="fw-bold fs-6" style="color: #123458;" id="detailNamaSiswa">-</div>
                        <div class="small mt-1" style="color: #5A6B7C;">
                            NIS: <strong style="color: #123458;" id="detailNisSiswa">-</strong> &bull;
                            Kelas: <strong style="color: #9D174D;" id="detailKelasSiswa">-</strong>
                        </div>
                    </div>

                    <div class="small fw-bold mb-2" style="color: #123458;">Ringkasan Nilai Mata Pelajaran</div>
                    <div id="detailNilaiSiswaWrap" class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead>
                                <tr style="background-color: #FCE7F3; color: #9D174D;">
                                    <th>Mapel</th>
                                    <th class="text-center">Nilai</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody id="detailNilaiSiswaBody"></tbody>
                        </table>
                    </div>
                    <div id="detailNilaiKosong" class="text-center py-3 small d-none" style="color: #5A6B7C;">
                        Belum ada data nilai tercatat untuk siswa ini.
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-reset-siswa" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    (function () {
        const cards = document.querySelectorAll('.kelas-card-interaktif');
        const tbody = document.querySelector('#tabelSiswa tbody');
        const rows = tbody ? Array.from(tbody.querySelectorAll('tr[data-kelas]')) : [];
        const cariInput = document.getElementById('cariSiswaInput');
        const sortSelect = document.getElementById('urutkanSiswaSelect');
        const btnReset = document.getElementById('btnResetSiswa');
        const labelStatus = document.getElementById('labelStatusFilterSiswa');
        const rowKosongFilter = document.getElementById('rowSiswaKosongFilter');

        let activeKelas = 'all';

        function applyFilterAndSort() {
            const q = (cariInput ? cariInput.value : '').trim().toLowerCase();
            const sortVal = sortSelect ? sortSelect.value : 'default';

            const sortedRows = rows.slice().sort(function (a, b) {
                if (sortVal === 'nama-asc') {
                    return (a.dataset.nama || '').localeCompare(b.dataset.nama || '', 'id');
                }
                if (sortVal === 'nama-desc') {
                    return (b.dataset.nama || '').localeCompare(a.dataset.nama || '', 'id');
                }
                if (sortVal === 'nis-asc') {
                    return (a.dataset.nisSort || '').localeCompare(b.dataset.nisSort || '', 'id', { numeric: true });
                }
                return Number(a.dataset.noAwal || 0) - Number(b.dataset.noAwal || 0);
            });

            if (tbody) {
                sortedRows.forEach(function (tr) {
                    tbody.insertBefore(tr, rowKosongFilter || null);
                });
            }

            let visibleCount = 0;
            sortedRows.forEach(function (tr) {
                const trKelas = tr.dataset.kelas || '';
                const trSearch = tr.dataset.search || '';
                const matchKelas = activeKelas === 'all' || trKelas === activeKelas;
                const matchQuery = !q || trSearch.includes(q);
                const show = matchKelas && matchQuery;

                tr.classList.toggle('d-none', !show);
                if (show) {
                    visibleCount++;
                    const noCell = tr.querySelector('.no-urut-cell');
                    if (noCell) {
                        noCell.textContent = String(visibleCount);
                    }
                }
            });

            if (rowKosongFilter && rows.length > 0) {
                rowKosongFilter.classList.toggle('d-none', visibleCount > 0);
            }

            if (labelStatus) {
                const kelasText = activeKelas === 'all' ? 'Semua Kelas' : 'Kelas ' + activeKelas;
                const cariText = q ? ' • Pencarian: "' + cariInput.value.trim() + '"' : '';
                labelStatus.textContent = 'Menampilkan: ' + kelasText + ' (' + visibleCount + ' siswa)' + cariText;
            }
        }

        cards.forEach(function (card) {
            card.addEventListener('click', function () {
                activeKelas = this.dataset.kelas || 'all';
                cards.forEach(function (c) {
                    c.classList.toggle('is-active', c === card);
                });
                applyFilterAndSort();
            });
        });

        if (cariInput) {
            cariInput.addEventListener('input', applyFilterAndSort);
        }
        if (sortSelect) {
            sortSelect.addEventListener('change', applyFilterAndSort);
        }
        if (btnReset) {
            btnReset.addEventListener('click', function () {
                activeKelas = 'all';
                if (cariInput) cariInput.value = '';
                if (sortSelect) sortSelect.value = 'default';
                cards.forEach(function (c) {
                    c.classList.toggle('is-active', (c.dataset.kelas || 'all') === 'all');
                });
                applyFilterAndSort();
            });
        }

        const modalDetailEl = document.getElementById('modalDetailSiswa');
        const modalDetail = modalDetailEl && window.bootstrap ? new bootstrap.Modal(modalDetailEl) : null;

        document.querySelectorAll('.btn-detail-siswa').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const nama = this.dataset.nama || '-';
                const nis = this.dataset.nis || '-';
                const kelas = this.dataset.kelas || '-';
                let nilais = [];
                try {
                    nilais = JSON.parse(this.dataset.nilais || '[]');
                } catch (e) {
                    nilais = [];
                }

                const elNama = document.getElementById('detailNamaSiswa');
                const elNis = document.getElementById('detailNisSiswa');
                const elKelas = document.getElementById('detailKelasSiswa');
                const elBody = document.getElementById('detailNilaiSiswaBody');
                const elWrap = document.getElementById('detailNilaiSiswaWrap');
                const elKosong = document.getElementById('detailNilaiKosong');

                if (elNama) elNama.textContent = nama;
                if (elNis) elNis.textContent = nis;
                if (elKelas) elKelas.textContent = kelas;

                if (elBody && elWrap && elKosong) {
                    elBody.innerHTML = '';
                    if (Array.isArray(nilais) && nilais.length > 0) {
                        elWrap.classList.remove('d-none');
                        elKosong.classList.add('d-none');
                        nilais.forEach(function (n) {
                            const tr = document.createElement('tr');
                            const isTuntas = String(n.status || '').toLowerCase() === 'tuntas';
                            tr.innerHTML =
                                '<td>' + (n.mapel || '-') + '</td>' +
                                '<td class="text-center fw-bold">' + (n.nilai_akhir || '0.00') + '</td>' +
                                '<td class="text-center"><span class="badge rounded-pill ' +
                                    (isTuntas ? 'bg-success' : 'text-dark') +
                                    '" style="' + (!isTuntas ? 'background-color: #FCE7F3; color: #9D174D;' : '') + '">' +
                                    (n.status || '-') +
                                '</span></td>';
                            elBody.appendChild(tr);
                        });
                    } else {
                        elWrap.classList.add('d-none');
                        elKosong.classList.remove('d-none');
                    }
                }

                if (modalDetail) {
                    modalDetail.show();
                }
            });
        });

        const btnBukaPdf = document.getElementById('btnBukaPreviewPdfSiswa');
        const modalPdfEl = document.getElementById('modalPreviewPdfSiswa');
        const modalPdf = modalPdfEl && window.bootstrap ? new bootstrap.Modal(modalPdfEl) : null;
        const btnCetakPdf = document.getElementById('btnKonfirmasiCetakPdfSiswa');

        if (btnBukaPdf) {
            btnBukaPdf.addEventListener('click', function () {
                const visibleRows = rows.filter(function (tr) {
                    return !tr.classList.contains('d-none');
                });

                const previewBody = document.getElementById('pdfSiswaPreviewBody');
                const metaKelas = document.getElementById('pdfSiswaMetaKelas');
                const metaCari = document.getElementById('pdfSiswaMetaCari');
                const metaJumlah = document.getElementById('pdfSiswaMetaJumlah');

                if (metaKelas) {
                    metaKelas.textContent = activeKelas === 'all' ? 'Semua Kelas' : 'Kelas ' + activeKelas;
                }
                if (metaCari) {
                    const qVal = (cariInput ? cariInput.value : '').trim();
                    metaCari.textContent = qVal || '-';
                }
                if (metaJumlah) {
                    metaJumlah.textContent = visibleRows.length + ' Siswa';
                }

                if (previewBody) {
                    previewBody.innerHTML = '';
                    if (visibleRows.length === 0) {
                        previewBody.innerHTML = '<tr><td colspan="4" class="text-center py-3">Tidak ada data siswa untuk dicetak.</td></tr>';
                    } else {
                        visibleRows.forEach(function (tr, idx) {
                            const row = document.createElement('tr');
                            row.innerHTML =
                                '<td class="text-center">' + (idx + 1) + '</td>' +
                                '<td class="text-center">' + (tr.dataset.nis || '-') + '</td>' +
                                '<td>' + (tr.dataset.namaAsli || '-') + '</td>' +
                                '<td class="text-center">' + (tr.dataset.kelas || '-') + '</td>';
                            previewBody.appendChild(row);
                        });
                    }
                }

                if (modalPdf) {
                    modalPdf.show();
                } else {
                    window.print();
                }
            });
        }

        if (btnCetakPdf) {
            btnCetakPdf.addEventListener('click', function () {
                window.print();
            });
        }

        applyFilterAndSort();
    })();
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\nilai\resources\views/siswas/index.blade.php ENDPATH**/ ?>