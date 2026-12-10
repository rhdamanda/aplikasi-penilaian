@extends('layouts.app')

@section('title', 'Input & Rekap Nilai')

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
    }

    .nilai-rekap-wrap,
    .nilai-rekap-wrap .btn,
    .nilai-rekap-wrap .form-control,
    .nilai-rekap-wrap .form-select,
    .nilai-rekap-wrap .table {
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
        transition: all 0.15s ease;
        white-space: nowrap;
    }

    .btn-pdf-ncp:hover {
        background-color: #27588c;
        color: #FFFFFF;
        border-color: #F472B6;
    }

    /* Kotak Statistik Ukuran Pas & Simbol Di Dalamnya Diperbesar */
    .mini-stat-ncp {
        width: 100%;
        text-align: left;
        background-color: rgba(255, 253, 247, 0.96);
        border: 1.5px solid #E5E1C5;
        border-radius: 16px;
        padding: 15px 18px;
        box-shadow: 0 8px 20px rgba(18, 52, 88, 0.08);
        transition: transform 0.18s ease, border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
    }

    .mini-stat-ncp.is-clickable {
        cursor: pointer;
    }

    .mini-stat-ncp.is-clickable:hover {
        transform: translateY(-2px);
        border-color: #F472B6;
        background-color: rgba(247, 246, 229, 0.98);
        box-shadow: 0 12px 22px rgba(18, 52, 88, 0.12);
    }

    .mini-stat-ncp.is-active {
        background-color: #123458;
        border-color: #123458;
        box-shadow: 0 12px 22px rgba(18, 52, 88, 0.18);
    }

    .mini-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .mini-stat-label {
        font-size: 0.88rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #5A6B7C;
    }

    .mini-stat-ncp.is-active .mini-stat-label {
        color: #F9A8D4;
    }

    .mini-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background-color: #FCE7F3;
        color: #9D174D;
        border: 1.5px solid #F472B6;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.18s ease;
    }

    .mini-stat-icon i {
        font-size: 1.85rem;
        line-height: 1;
    }

    .mini-stat-ncp.is-active .mini-stat-icon {
        background-color: #EC4899;
        color: #FFFFFF;
        border-color: #F472B6;
    }

    .mini-stat-val {
        font-size: 1.95rem;
        font-weight: 800;
        line-height: 1.15;
        color: #123458;
        margin-top: 6px;
        font-variant-numeric: tabular-nums;
    }

    .mini-stat-ncp.is-active .mini-stat-val {
        color: #FFFDF7;
    }

    /* Card Filter & Tabel */
    .rekap-card-ncp {
        background-color: rgba(255, 253, 247, 0.96);
        border: 1.5px solid #E5E1C5;
        border-radius: 16px;
        box-shadow: 0 10px 22px rgba(18, 52, 88, 0.08);
    }

    .rekap-card-ncp .form-label {
        font-size: 1rem;
        font-weight: 800;
        color: #123458;
    }

    .rekap-input-ncp,
    .rekap-select-ncp {
        border: 1.5px solid #DFDAA8;
        background-color: #F7F6E5;
        color: #123458;
        font-weight: 600;
        font-size: 1rem;
        border-radius: 10px;
        padding: 9px 13px;
    }

    .rekap-input-ncp:focus,
    .rekap-select-ncp:focus {
        background-color: #FFFFFF;
        border-color: #DB2777;
        box-shadow: 0 0 0 0.2rem rgba(219, 39, 119, 0.14);
    }

    .btn-filter-ncp {
        background-color: #DB2777;
        color: #FFFFFF;
        border: 1.5px solid #DB2777;
        font-weight: 700;
        font-size: 0.98rem;
        border-radius: 10px;
        padding: 9px 15px;
        white-space: nowrap;
        transition: all 0.15s ease;
    }

    .btn-filter-ncp:hover {
        background-color: #BE185D;
        border-color: #BE185D;
        color: #FFFFFF;
    }

    .btn-reset-ncp {
        border: 1.5px solid #DFDAA8;
        background-color: #FCE7F3;
        color: #9D174D;
        font-weight: 700;
        font-size: 0.98rem;
        border-radius: 10px;
        padding: 9px 13px;
        white-space: nowrap;
        transition: all 0.15s ease;
    }

    .btn-reset-ncp:hover {
        background-color: #DB2777;
        color: #FFFFFF;
        border-color: #DB2777;
    }

    .table-rekap-ncp thead th {
        padding: 14px 16px;
        font-size: 1rem;
        font-weight: 800;
        color: #9D174D;
        background-color: #FCE7F3;
        border-bottom: 2px solid #F472B6;
        white-space: nowrap;
    }

    .table-rekap-ncp tbody td {
        padding: 15px 16px;
        font-size: 1.08rem;
        border-color: #EFEBD4;
        font-variant-numeric: tabular-nums;
    }

    .table-rekap-ncp tbody tr:hover {
        background-color: #F7F6E5;
    }

    .nama-siswa-rekap {
        font-weight: 800;
        font-size: 1.08rem;
        color: #123458;
        cursor: pointer;
    }

    .nama-siswa-rekap:hover {
        color: #DB2777;
        text-decoration: underline;
    }

    .badge-tuntas {
        background-color: #DCFCE7;
        color: #166534;
        border: 1px solid #86EFAC;
        font-weight: 700;
        font-size: 0.94rem;
        padding: 5px 14px;
        border-radius: 999px;
    }

    .badge-remedial {
        background-color: #FCE7F3;
        color: #9D174D;
        border: 1px solid #F9A8D4;
        font-weight: 700;
        font-size: 0.94rem;
        padding: 5px 14px;
        border-radius: 999px;
    }

    /* Format Dokumen Laporan / PDF (Header Logo, Meta & TTD) */
    .dokumen-laporan-rekap {
        background-color: #FFFFFF;
        color: #000000;
        font-family: "Times New Roman", Times, Georgia, serif;
        padding: 8px 4px;
    }

    .kop-rekap-pdf {
        display: grid;
        grid-template-columns: 78px 1fr 78px;
        align-items: center;
        gap: 10px;
        border-bottom: 2.5px solid #000000;
        padding-bottom: 10px;
        margin-bottom: 12px;
    }

    .kop-rekap-pdf img {
        width: 72px;
        height: 72px;
        object-fit: contain;
        justify-self: start;
    }

    .kop-rekap-tengah {
        text-align: center;
    }

    .kop-rekap-judul {
        font-size: 13pt;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        line-height: 1.25;
        margin: 0;
    }

    .kop-rekap-instansi {
        font-size: 12pt;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        line-height: 1.25;
        margin: 2px 0 0 0;
    }

    .kop-rekap-alamat {
        font-size: 10pt;
        line-height: 1.35;
        margin: 2px 0 0 0;
    }

    .meta-rekap-pdf {
        display: flex;
        justify-content: space-between;
        gap: 24px;
        font-size: 10.5pt;
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 1px solid #000000;
    }

    .meta-rekap-table {
        border-collapse: collapse;
    }

    .meta-rekap-table td {
        padding: 2px 6px 2px 0;
        font-size: 10.5pt;
        line-height: 1.4;
        color: #000000;
    }

    .tabel-cetak-rekap {
        width: 100%;
        border-collapse: collapse;
        margin-top: 6px;
        font-size: 10.5pt;
        color: #000000;
    }

    .tabel-cetak-rekap th,
    .tabel-cetak-rekap td {
        border: 1px solid #000000;
        padding: 6px 8px;
        color: #000000;
    }

    .tabel-cetak-rekap th {
        font-weight: 700;
        background-color: #F8FAFC;
    }

    .ttd-rekap-pdf {
        display: flex;
        justify-content: flex-end;
        margin-top: 34px;
        page-break-inside: avoid;
        break-inside: avoid;
        font-size: 11pt;
        line-height: 1.45;
        color: #000000;
    }

    .ttd-rekap-box {
        width: 230px;
        text-align: center;
    }

    .ttd-rekap-jarak {
        height: 72px;
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 14mm 15mm 14mm 15mm;
        }

        html,
        body,
        main,
        section,
        div,
        .nilai-rekap-wrap,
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
        .nilai-rekap-wrap,
        .nilai-rekap-wrap .table,
        .nilai-rekap-wrap .btn,
        .nilai-rekap-wrap .form-control,
        .nilai-rekap-wrap .form-select,
        .dokumen-laporan-rekap {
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
        #statNilaiGrid,
        .rekap-card-ncp,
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

        .dokumen-laporan-rekap {
            display: block !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $isGuru = auth()->check() && auth()->user()->role === 'guru';

    $opsiKelas = $kelasList ?? ($kelass ?? null);
    if (empty($opsiKelas) && class_exists(\App\Models\Siswa::class)) {
        $opsiKelas = \App\Models\Siswa::whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas')
            ->pluck('kelas');
    }

    $opsiMapel = $mapelList ?? ($mataPelajarans ?? ($mapels ?? null));
    if (empty($opsiMapel) && class_exists(\App\Models\MataPelajaran::class)) {
        $opsiMapel = \App\Models\MataPelajaran::orderBy('nama_mapel')->get();
    }

    if (Route::has('nilais.export.pdf')) {
        $pdfUrl = route('nilais.export.pdf', request()->query());
    } elseif (Route::has('nilais.pdf')) {
        $pdfUrl = route('nilais.pdf', request()->query());
    } elseif (Route::has('nilais.cetak')) {
        $pdfUrl = route('nilais.cetak', request()->query());
    } else {
        $qs = http_build_query(request()->query());
        $pdfUrl = url('/nilais/export-pdf') . ($qs ? '?' . $qs : '');
    }

    $koleksiNilai = method_exists($nilais, 'getCollection') ? $nilais->getCollection() : collect($nilais);
    $jumlahBaris = $koleksiNilai->count();
    $rataBaris = $jumlahBaris > 0
        ? $koleksiNilai->avg(function ($row) {
            return (float) ($row->nilai_akhir ?? $row->akhir ?? 0);
        })
        : 0;
    $tuntasBaris = $koleksiNilai->where('status', 'Tuntas')->count();
    $remedialBaris = $jumlahBaris - $tuntasBaris;
@endphp

<div class="nilai-rekap-wrap">
    {{-- Header Halaman --}}
    <div class="page-head-ncp d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <h4 class="mb-1 fw-bold text-white">
                <i class="bi bi-clipboard-data-fill me-2" style="color: #F9A8D4;"></i>Input &amp; Rekap Nilai
            </h4>
            <small style="color: rgba(247, 246, 229, 0.85);">
                Rekapitulasi nilai siswa, filter kelas, mata pelajaran, status, dan ekspor PDF A4 Landscape
            </small>
        </div>

        <div class="d-flex flex-wrap gap-2 no-print">
            <button type="button" class="btn btn-pdf-ncp px-3 py-2" id="btnBukaPreviewPdf">
                <i class="bi bi-printer-fill me-1"></i> Ekspor PDF
            </button>

            @if ($isGuru && Route::has('nilais.create'))
                <a href="{{ route('nilais.create') }}" class="btn btn-pink-ncp px-3 py-2">
                    <i class="bi bi-plus-lg me-1"></i> Input Nilai
                </a>
            @endif
        </div>
    </div>

    {{-- Ringkasan Singkat Interaktif --}}
    <div class="row g-3 mb-4" id="statNilaiGrid">
        <div class="col-6 col-md-3">
            <div class="mini-stat-ncp">
                <div class="mini-stat-top">
                    <span class="mini-stat-label">Jumlah Data</span>
                    <span class="mini-stat-icon"><i class="bi bi-list-check"></i></span>
                </div>
                <div class="mini-stat-val">{{ method_exists($nilais, 'total') ? $nilais->total() : $jumlahBaris }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="mini-stat-ncp">
                <div class="mini-stat-top">
                    <span class="mini-stat-label">Rata-Rata Nilai</span>
                    <span class="mini-stat-icon"><i class="bi bi-bar-chart-line-fill"></i></span>
                </div>
                <div class="mini-stat-val">{{ number_format((float) $rataBaris, 2) }}</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <button type="button"
                    class="mini-stat-ncp is-clickable {{ request('status') === 'Tuntas' ? 'is-active' : '' }}"
                    data-quick-status="Tuntas"
                    title="Klik untuk saring status Tuntas">
                <div class="mini-stat-top">
                    <span class="mini-stat-label">Tuntas</span>
                    <span class="mini-stat-icon"><i class="bi bi-check-circle-fill"></i></span>
                </div>
                <div class="mini-stat-val" style="{{ request('status') === 'Tuntas' ? '' : 'color: #166534;' }}">{{ $tuntasBaris }}</div>
            </button>
        </div>
        <div class="col-6 col-md-3">
            <button type="button"
                    class="mini-stat-ncp is-clickable {{ request('status') === 'Remedial' ? 'is-active' : '' }}"
                    data-quick-status="Remedial"
                    title="Klik untuk saring status Remedial">
                <div class="mini-stat-top">
                    <span class="mini-stat-label">Remedial</span>
                    <span class="mini-stat-icon"><i class="bi bi-exclamation-circle-fill"></i></span>
                </div>
                <div class="mini-stat-val" style="{{ request('status') === 'Remedial' ? '' : 'color: #9D174D;' }}">{{ $remedialBaris }}</div>
            </button>
        </div>
    </div>

    {{-- Filter Kelas, Mapel, Status & Pencarian --}}
    <div class="card rekap-card-ncp mb-4">
        <div class="card-body py-3 px-4">
            <form method="GET" action="{{ route('nilais.index') }}" id="formRekapNilai" class="row g-2 align-items-end">
                <div class="col-sm-6 col-lg-3">
                    <label for="filterKelas" class="form-label mb-1">Kelas</label>
                    <select id="filterKelas" name="kelas" class="form-select rekap-select-ncp">
                        <option value="">Semua Kelas</option>
                        @foreach ($opsiKelas ?? [] as $kls)
                            <option value="{{ $kls }}" {{ (string) request('kelas') === (string) $kls ? 'selected' : '' }}>
                                {{ $kls }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <label for="filterMapel" class="form-label mb-1">Mata Pelajaran</label>
                    <select id="filterMapel" name="mata_pelajaran_id" class="form-select rekap-select-ncp">
                        <option value="">Semua Mata Pelajaran</option>
                        @foreach ($opsiMapel ?? [] as $mpl)
                            @php
                                $mapelId = is_object($mpl) ? $mpl->id : $mpl;
                                $mapelNama = is_object($mpl) ? ($mpl->nama_mapel ?? $mpl->nama ?? '-') : $mpl;
                            @endphp
                            <option value="{{ $mapelId }}" {{ (string) request('mata_pelajaran_id') === (string) $mapelId ? 'selected' : '' }}>
                                {{ $mapelNama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-sm-6 col-lg-2">
                    <label for="filterStatus" class="form-label mb-1">Status</label>
                    <select id="filterStatus" name="status" class="form-select rekap-select-ncp">
                        <option value="">Semua Status</option>
                        <option value="Tuntas" {{ request('status') === 'Tuntas' ? 'selected' : '' }}>Tuntas</option>
                        <option value="Remedial" {{ request('status') === 'Remedial' ? 'selected' : '' }}>Remedial</option>
                    </select>
                </div>

                <div class="col-sm-6 col-lg-2">
                    <label for="filterCari" class="form-label mb-1">Cari Siswa / NIS</label>
                    <input id="filterCari" type="text" name="search" value="{{ request('search') }}" class="form-control rekap-input-ncp" placeholder="Nama atau NIS...">
                </div>

                <div class="col-12 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-filter-ncp flex-grow-1">
                        <i class="bi bi-funnel-fill me-1"></i> Filter
                    </button>
                    <a href="{{ route('nilais.index') }}" class="btn btn-reset-ncp" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Rekap Nilai --}}
    <div class="card rekap-card-ncp overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-rekap-ncp align-middle mb-0" id="tabelRekapNilai">
                    <thead>
                        <tr>
                            <th width="60" class="text-center">No</th>
                            <th width="120">NIS</th>
                            <th>Siswa</th>
                            <th width="95" class="text-center">Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th width="85" class="text-center">Tugas</th>
                            <th width="85" class="text-center">UTS</th>
                            <th width="85" class="text-center">UAS</th>
                            <th width="120" class="text-center">Nilai Akhir</th>
                            <th width="120" class="text-center">Status</th>
                            @if ($isGuru)
                                <th width="120" class="text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($nilais as $index => $nilai)
                            @php
                                $noUrut = method_exists($nilais, 'firstItem') ? $nilais->firstItem() + $index : $index + 1;
                                $nisStr = (string) ($nilai->siswa->nis ?? '-');
                                $namaStr = (string) ($nilai->siswa->nama_siswa ?? $nilai->siswa->nama ?? '-');
                                $kelasStr = (string) ($nilai->siswa->kelas ?? '-');
                                $mapelStr = (string) ($nilai->mataPelajaran->nama_mapel ?? $nilai->mataPelajaran->nama ?? '-');
                                $tugas = $nilai->nilai_tugas ?? $nilai->tugas ?? null;
                                $uts = $nilai->nilai_uts ?? $nilai->uts ?? null;
                                $uas = $nilai->nilai_uas ?? $nilai->uas ?? null;
                                $akhir = $nilai->nilai_akhir ?? $nilai->akhir ?? 0;
                                $statusStr = (string) ($nilai->status ?? 'Remedial');
                                $tugasTampil = !is_null($tugas) ? number_format((float) $tugas, 0) : '-';
                                $utsTampil = !is_null($uts) ? number_format((float) $uts, 0) : '-';
                                $uasTampil = !is_null($uas) ? number_format((float) $uas, 0) : '-';
                                $akhirTampil = number_format((float) $akhir, 2);
                            @endphp
                            <tr class="rekap-baris-data"
                                data-no="{{ $noUrut }}"
                                data-nis="{{ $nisStr }}"
                                data-nama="{{ $namaStr }}"
                                data-kelas="{{ $kelasStr }}"
                                data-mapel="{{ $mapelStr }}"
                                data-tugas="{{ $tugasTampil }}"
                                data-uts="{{ $utsTampil }}"
                                data-uas="{{ $uasTampil }}"
                                data-akhir="{{ $akhirTampil }}"
                                data-akhir-num="{{ (float) $akhir }}"
                                data-status="{{ $statusStr }}"
                                data-search="{{ strtolower($nisStr . ' ' . $namaStr . ' ' . $kelasStr . ' ' . $mapelStr) }}">
                                <td class="text-center fw-semibold" style="color: #5A6B7C;">{{ $noUrut }}</td>
                                <td>{{ $nisStr }}</td>
                                <td>
                                    <span class="nama-siswa-rekap btn-detail-nilai"
                                          data-nis="{{ $nisStr }}"
                                          data-nama="{{ $namaStr }}"
                                          data-kelas="{{ $kelasStr }}"
                                          data-mapel="{{ $mapelStr }}"
                                          data-tugas="{{ $tugasTampil }}"
                                          data-uts="{{ $utsTampil }}"
                                          data-uas="{{ $uasTampil }}"
                                          data-akhir="{{ $akhirTampil }}"
                                          data-status="{{ $statusStr }}">
                                        {{ $namaStr }}
                                    </span>
                                </td>
                                <td class="text-center">{{ $kelasStr }}</td>
                                <td>{{ $mapelStr }}</td>
                                <td class="text-center">{{ $tugasTampil }}</td>
                                <td class="text-center">{{ $utsTampil }}</td>
                                <td class="text-center">{{ $uasTampil }}</td>
                                <td class="text-center fw-bold" style="color: #123458;">{{ $akhirTampil }}</td>
                                <td class="text-center">
                                    @if ($statusStr === 'Tuntas')
                                        <span class="badge-tuntas">Tuntas</span>
                                    @else
                                        <span class="badge-remedial">{{ $statusStr }}</span>
                                    @endif
                                </td>
                                @if ($isGuru)
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            @if (Route::has('nilais.edit'))
                                                <a href="{{ route('nilais.edit', $nilai->id) }}" class="btn btn-sm btn-outline-secondary rounded-3" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                            @endif
                                            @if (Route::has('nilais.destroy'))
                                                <form action="{{ route('nilais.destroy', $nilai->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data nilai ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isGuru ? 11 : 10 }}" class="text-center py-4" style="color: #5A6B7C;">
                                    Belum ada data nilai yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                        <tr id="rowRekapLiveKosong" class="d-none">
                            <td colspan="{{ $isGuru ? 11 : 10 }}" class="text-center py-4" style="color: #5A6B7C;">
                                Tidak ada data nilai yang cocok pada halaman ini.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        @if (method_exists($nilais, 'hasPages') && $nilais->hasPages())
            <div class="card-footer bg-transparent border-top-0 py-3">
                {{ $nilais->withQueryString()->links() }}
            </div>
        @endif
    </div>

    {{-- Modal Cek Pratinjau & Konfirmasi Ekspor PDF --}}
    <div class="modal fade" id="modalPreviewPdfRekap" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content" style="background-color: #FFFDF7; border: 1.5px solid #E5E1C5; border-radius: 16px;">
                <div class="modal-header" style="background-color: #123458; color: #F7F6E5; border-bottom: 3px solid #F472B6; border-radius: 14px 14px 0 0;">
                    <h6 class="modal-title fw-bold mb-0">
                        <i class="bi bi-file-earmark-pdf-fill me-2" style="color: #F9A8D4;"></i>Cek Pratinjau Laporan Nilai Sebelum Unduh / Cetak
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4" style="background-color: #F1EFE2;">
                    <div class="p-3 p-md-4 rounded-3 shadow-sm dokumen-laporan-rekap" id="areaPratinjauPdfRekap">
                        {{-- Header Kop Berlogo --}}
                        <div class="kop-rekap-pdf">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo Sekolah" onerror="this.style.visibility='hidden'">
                            <div class="kop-rekap-tengah">
                                <div class="kop-rekap-judul">LAPORAN REKAPITULASI NILAI SISWA</div>
                                <div class="kop-rekap-instansi">SMP NEGERI 1 BUKITTINGGI</div>
                                <div class="kop-rekap-alamat">Jl. Sudirman No. 1, Benteng Pasar Atas, Kec. Guguk Panjang, Kota Bukittinggi</div>
                            </div>
                            <div style="width: 78px;"></div>
                        </div>

                        {{-- Informasi Filter & Ringkasan --}}
                        <div class="meta-rekap-pdf">
                            <table class="meta-rekap-table">
                                <tr>
                                    <td><strong>Filter Kelas</strong></td>
                                    <td>:</td>
                                    <td id="pdfMetaKelas">Semua Kelas</td>
                                </tr>
                                <tr>
                                    <td><strong>Mata Pelajaran</strong></td>
                                    <td>:</td>
                                    <td id="pdfMetaMapel">Semua Mata Pelajaran</td>
                                </tr>
                                <tr>
                                    <td><strong>Status / Pencarian</strong></td>
                                    <td>:</td>
                                    <td id="pdfMetaStatusCari">Semua Status &bull; -</td>
                                </tr>
                            </table>

                            <table class="meta-rekap-table">
                                <tr>
                                    <td><strong>Jumlah Data</strong></td>
                                    <td>:</td>
                                    <td id="pdfMetaJumlah">0 Data</td>
                                </tr>
                                <tr>
                                    <td><strong>Rata-Rata Nilai</strong></td>
                                    <td>:</td>
                                    <td id="pdfMetaRata">0.00</td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal Cetak</strong></td>
                                    <td>:</td>
                                    <td>{{ now()->translatedFormat('d F Y') }}</td>
                                </tr>
                            </table>
                        </div>

                        {{-- Tabel Data Laporan --}}
                        <div class="table-responsive">
                            <table class="tabel-cetak-rekap">
                                <thead>
                                    <tr>
                                        <th width="45" class="text-center">No</th>
                                        <th width="105">NIS</th>
                                        <th>Nama Siswa</th>
                                        <th width="75" class="text-center">Kelas</th>
                                        <th>Mata Pelajaran</th>
                                        <th width="65" class="text-center">Tugas</th>
                                        <th width="65" class="text-center">UTS</th>
                                        <th width="65" class="text-center">UAS</th>
                                        <th width="85" class="text-center">Akhir</th>
                                        <th width="90" class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="pdfRekapPreviewBody"></tbody>
                            </table>
                        </div>

                        <div class="ttd-rekap-pdf">
                            <div class="ttd-rekap-box">
                                <div>Bukittinggi, {{ now()->translatedFormat('d F Y') }}</div>
                                <div>Guru Mata Pelajaran / Wali Kelas</div>
                                <div class="ttd-rekap-jarak"></div>
                                <div>_____________________________</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between" style="background-color: #FFFDF7; border-top: 1.5px solid #E5E1C5;">
                    <button type="button" class="btn btn-reset-ncp px-3 py-2" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i> Batal / Cek Lagi
                    </button>

                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-pdf-ncp px-3 py-2" id="btnKonfirmasiCetakPdf">
                            <i class="bi bi-printer me-1"></i> Konfirmasi Cetak / Simpan PDF
                        </button>
                        @if (!empty($pdfUrl))
                            <a href="{{ $pdfUrl }}" target="_blank" class="btn btn-pink-ncp px-3 py-2" id="btnKonfirmasiUnduhPdf">
                                <i class="bi bi-file-earmark-arrow-down-fill me-1"></i> Konfirmasi Unduh PDF
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Detail Nilai --}}
    <div class="modal fade" id="modalDetailNilai" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background-color: #FFFDF7; border: 1.5px solid #E5E1C5; border-radius: 16px;">
                <div class="modal-header" style="background-color: #123458; color: #F7F6E5; border-bottom: 3px solid #F472B6; border-radius: 14px 14px 0 0;">
                    <h6 class="modal-title fw-bold mb-0">
                        <i class="bi bi-clipboard-check me-2" style="color: #F9A8D4;"></i>Rincian Nilai Siswa
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="p-3 rounded-3 mb-3" style="background-color: #F7F6E5; border: 1px solid #DFDAA8;">
                        <div class="fw-bold fs-6" style="color: #123458;" id="detailNilaiNama">-</div>
                        <div class="small mt-1" style="color: #5A6B7C;">
                            NIS: <strong style="color: #123458;" id="detailNilaiNis">-</strong> &bull;
                            Kelas: <strong style="color: #9D174D;" id="detailNilaiKelas">-</strong> &bull;
                            Mapel: <strong style="color: #123458;" id="detailNilaiMapel">-</strong>
                        </div>
                    </div>

                    <div class="row g-2 text-center mb-3">
                        <div class="col-4">
                            <div class="p-2 rounded-3" style="background-color: #F7F6E5; border: 1px solid #DFDAA8;">
                                <div class="small" style="color: #5A6B7C;">Tugas</div>
                                <div class="fw-bold fs-6" style="color: #123458;" id="detailNilaiTugas">-</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 rounded-3" style="background-color: #F7F6E5; border: 1px solid #DFDAA8;">
                                <div class="small" style="color: #5A6B7C;">UTS</div>
                                <div class="fw-bold fs-6" style="color: #123458;" id="detailNilaiUts">-</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 rounded-3" style="background-color: #F7F6E5; border: 1px solid #DFDAA8;">
                                <div class="small" style="color: #5A6B7C;">UAS</div>
                                <div class="fw-bold fs-6" style="color: #123458;" id="detailNilaiUas">-</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3" style="background-color: #FCE7F3;">
                        <div>
                            <div class="small fw-semibold" style="color: #9D174D;">Nilai Akhir &amp; Status</div>
                            <div class="fw-bold fs-4" style="color: #123458;" id="detailNilaiAkhir">0.00</div>
                        </div>
                        <span id="detailNilaiStatusBadge" class="badge-remedial">-</span>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-reset-ncp" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const formFilter = document.getElementById('formRekapNilai');
        const selectKelas = document.getElementById('filterKelas');
        const selectMapel = document.getElementById('filterMapel');
        const selectStatus = document.getElementById('filterStatus');
        const inputCari = document.getElementById('filterCari');
        const quickStatusBtns = document.querySelectorAll('[data-quick-status]');
        const rows = Array.from(document.querySelectorAll('#tabelRekapNilai tbody tr.rekap-baris-data'));
        const rowKosong = document.getElementById('rowRekapLiveKosong');

        function applyLiveFilter() {
            const q = (inputCari ? inputCari.value : '').trim().toLowerCase();
            const st = selectStatus ? selectStatus.value : '';

            let visible = 0;
            rows.forEach(function (tr) {
                const trSearch = tr.dataset.search || '';
                const trStatus = tr.dataset.status || '';
                const matchCari = !q || trSearch.includes(q);
                const matchStatus = !st || trStatus === st;
                const show = matchCari && matchStatus;

                tr.classList.toggle('d-none', !show);
                if (show) visible++;
            });

            if (rowKosong && rows.length > 0) {
                rowKosong.classList.toggle('d-none', visible > 0);
            }

            quickStatusBtns.forEach(function (btn) {
                const targetStatus = btn.getAttribute('data-quick-status') || '';
                btn.classList.toggle('is-active', st !== '' && st === targetStatus);
            });
        }

        quickStatusBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetStatus = btn.getAttribute('data-quick-status') || '';
                if (selectStatus) {
                    selectStatus.value = selectStatus.value === targetStatus ? '' : targetStatus;
                }
                applyLiveFilter();
            });
        });

        if (inputCari) {
            inputCari.addEventListener('input', applyLiveFilter);
        }
        if (selectStatus) {
            selectStatus.addEventListener('change', applyLiveFilter);
        }

        // Modal Detail Nilai
        const modalDetailEl = document.getElementById('modalDetailNilai');
        const modalDetail = modalDetailEl && window.bootstrap ? new bootstrap.Modal(modalDetailEl) : null;

        document.querySelectorAll('.btn-detail-nilai').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const nama = this.dataset.nama || '-';
                const nis = this.dataset.nis || '-';
                const kelas = this.dataset.kelas || '-';
                const mapel = this.dataset.mapel || '-';
                const tugas = this.dataset.tugas || '-';
                const uts = this.dataset.uts || '-';
                const uas = this.dataset.uas || '-';
                const akhir = this.dataset.akhir || '0.00';
                const status = this.dataset.status || '-';

                document.getElementById('detailNilaiNama').textContent = nama;
                document.getElementById('detailNilaiNis').textContent = nis;
                document.getElementById('detailNilaiKelas').textContent = kelas;
                document.getElementById('detailNilaiMapel').textContent = mapel;
                document.getElementById('detailNilaiTugas').textContent = tugas;
                document.getElementById('detailNilaiUts').textContent = uts;
                document.getElementById('detailNilaiUas').textContent = uas;
                document.getElementById('detailNilaiAkhir').textContent = akhir;

                const badge = document.getElementById('detailNilaiStatusBadge');
                if (badge) {
                    badge.textContent = status;
                    badge.className = status === 'Tuntas' ? 'badge-tuntas' : 'badge-remedial';
                }

                if (modalDetail) {
                    modalDetail.show();
                }
            });
        });

        // Modal Pratinjau & Cetak PDF
        const btnBukaPdf = document.getElementById('btnBukaPreviewPdf');
        const modalPdfEl = document.getElementById('modalPreviewPdfRekap');
        const modalPdf = modalPdfEl && window.bootstrap ? new bootstrap.Modal(modalPdfEl) : null;
        const btnCetakPdf = document.getElementById('btnKonfirmasiCetakPdf');

        if (btnBukaPdf) {
            btnBukaPdf.addEventListener('click', function () {
                const visibleRows = rows.filter(function (tr) {
                    return !tr.classList.contains('d-none');
                });

                const previewBody = document.getElementById('pdfRekapPreviewBody');
                const metaKelas = document.getElementById('pdfMetaKelas');
                const metaMapel = document.getElementById('pdfMetaMapel');
                const metaStatusCari = document.getElementById('pdfMetaStatusCari');
                const metaJumlah = document.getElementById('pdfMetaJumlah');
                const metaRata = document.getElementById('pdfMetaRata');

                const klsVal = selectKelas && selectKelas.value ? selectKelas.options[selectKelas.selectedIndex].text : 'Semua Kelas';
                const mplVal = selectMapel && selectMapel.value ? selectMapel.options[selectMapel.selectedIndex].text : 'Semua Mata Pelajaran';
                const stVal = selectStatus && selectStatus.value ? selectStatus.value : 'Semua Status';
                const cariVal = (inputCari ? inputCari.value : '').trim() || '-';

                if (metaKelas) metaKelas.textContent = klsVal;
                if (metaMapel) metaMapel.textContent = mplVal;
                if (metaStatusCari) metaStatusCari.textContent = stVal + ' • ' + cariVal;
                if (metaJumlah) metaJumlah.textContent = visibleRows.length + ' Data';

                let totalNilai = 0;
                if (previewBody) {
                    previewBody.innerHTML = '';
                    if (visibleRows.length === 0) {
                        previewBody.innerHTML = '<tr><td colspan="10" class="text-center py-3">Tidak ada data nilai untuk dicetak.</td></tr>';
                    } else {
                        visibleRows.forEach(function (tr, idx) {
                            const numVal = Number(tr.dataset.akhirNum || 0);
                            totalNilai += isNaN(numVal) ? 0 : numVal;

                            const row = document.createElement('tr');
                            row.innerHTML =
                                '<td class="text-center">' + (idx + 1) + '</td>' +
                                '<td>' + (tr.dataset.nis || '-') + '</td>' +
                                '<td>' + (tr.dataset.nama || '-') + '</td>' +
                                '<td class="text-center">' + (tr.dataset.kelas || '-') + '</td>' +
                                '<td>' + (tr.dataset.mapel || '-') + '</td>' +
                                '<td class="text-center">' + (tr.dataset.tugas || '-') + '</td>' +
                                '<td class="text-center">' + (tr.dataset.uts || '-') + '</td>' +
                                '<td class="text-center">' + (tr.dataset.uas || '-') + '</td>' +
                                '<td class="text-center">' + (tr.dataset.akhir || '0.00') + '</td>' +
                                '<td class="text-center">' + (tr.dataset.status || '-') + '</td>';
                            previewBody.appendChild(row);
                        });
                    }
                }

                if (metaRata) {
                    const avg = visibleRows.length > 0 ? (totalNilai / visibleRows.length).toFixed(2) : '0.00';
                    metaRata.textContent = avg;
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

        applyLiveFilter();
    })();
</script>
@endpush