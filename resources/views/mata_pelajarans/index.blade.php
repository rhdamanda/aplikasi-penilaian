@extends('layouts.app')

@section('title', 'Mata Pelajaran')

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

    .mapel-page-wrap,
    .mapel-page-wrap .btn,
    .mapel-page-wrap .form-control,
    .mapel-page-wrap .form-select,
    .mapel-page-wrap .table {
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
        border-radius: 11px;
        transition: all 0.15s ease;
        white-space: nowrap;
    }

    .btn-pink-ncp:hover {
        background-color: #DB2777;
        color: #FFFFFF;
        border-color: #DB2777;
    }

    .mapel-stat-btn {
        width: 100%;
        text-align: left;
        background-color: rgba(255, 253, 247, 0.96);
        border: 1.5px solid #E5E1C5;
        border-radius: 16px;
        padding: 16px 18px;
        box-shadow: 0 8px 20px rgba(18, 52, 88, 0.08);
        transition: transform 0.18s ease, border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
    }

    .mapel-stat-btn.is-clickable {
        cursor: pointer;
    }

    .mapel-stat-btn.is-clickable:hover {
        transform: translateY(-3px);
        border-color: #F472B6;
        background-color: rgba(247, 246, 229, 0.98);
        box-shadow: 0 12px 24px rgba(18, 52, 88, 0.12);
    }

    .mapel-stat-btn.is-filter-active {
        background-color: #123458;
        border-color: #123458;
        box-shadow: 0 12px 24px rgba(18, 52, 88, 0.2);
    }

    .mapel-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }

    .mapel-stat-title {
        font-size: 0.92rem;
        font-weight: 700;
        color: #5A6B7C;
    }

    .mapel-stat-btn.is-filter-active .mapel-stat-title {
        color: #F9A8D4;
    }

    .mapel-stat-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background-color: #FCE7F3;
        color: #9D174D;
        border: 1px solid #F472B6;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .mapel-stat-btn.is-filter-active .mapel-stat-icon {
        background-color: #EC4899;
        color: #FFFFFF;
        border-color: #F472B6;
    }

    .mapel-stat-num {
        font-size: 1.95rem;
        font-weight: 800;
        color: #123458;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
    }

    .mapel-stat-btn.is-filter-active .mapel-stat-num {
        color: #FFFDF7;
    }

    .mapel-stat-hint {
        font-size: 0.82rem;
        font-weight: 600;
        color: #7A8A9A;
        margin-top: 6px;
    }

    .mapel-stat-btn.is-filter-active .mapel-stat-hint {
        color: #F7F6E5;
    }

    .toolbar-card-ncp {
        background-color: rgba(255, 253, 247, 0.96);
        border: 1.5px solid #E5E1C5;
        border-radius: 16px;
        padding: 16px 18px;
        box-shadow: 0 10px 22px rgba(18, 52, 88, 0.08);
    }

    .filter-input-ncp,
    .filter-select-ncp {
        border: 1.5px solid #DFDAA8;
        background-color: #F7F6E5;
        color: #123458;
        font-weight: 600;
        font-size: 0.98rem;
        border-radius: 10px;
        padding: 9px 14px;
    }

    .filter-input-ncp:focus,
    .filter-select-ncp:focus {
        background-color: #FFFFFF;
        border-color: #DB2777;
        box-shadow: 0 0 0 0.2rem rgba(219, 39, 119, 0.14);
    }

    .view-switch-group .btn {
        border: 1.5px solid #DFDAA8;
        background-color: #F7F6E5;
        color: #123458;
        font-weight: 700;
        font-size: 0.92rem;
        padding: 8px 13px;
    }

    .view-switch-group .btn.active {
        background-color: #123458;
        border-color: #123458;
        color: #FFFDF7;
    }

    .table-card-ncp {
        background-color: rgba(255, 253, 247, 0.96);
        border: 1.5px solid #E5E1C5;
        border-radius: 16px;
        box-shadow: 0 10px 22px rgba(18, 52, 88, 0.08);
    }

    .table-mapel-ncp thead th {
        padding: 14px 18px;
        font-size: 0.96rem;
        font-weight: 800;
        color: #9D174D;
        background-color: #FCE7F3;
        border-bottom: 2px solid #F472B6;
        white-space: nowrap;
    }

    .table-mapel-ncp tbody td {
        padding: 15px 18px;
        font-size: 1.05rem;
        border-color: #EFEBD4;
    }

    .table-mapel-ncp tbody tr:hover {
        background-color: #F7F6E5;
    }

    .kode-pill-ncp {
        display: inline-block;
        background-color: #FCE7F3;
        color: #9D174D;
        border: 1px solid #F9A8D4;
        font-weight: 800;
        font-size: 0.9rem;
        padding: 4px 12px;
        border-radius: 999px;
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
    }

    .kkm-badge {
        background-color: #123458;
        color: #F7F6E5;
        font-weight: 800;
        font-size: 0.96rem;
        padding: 5px 14px;
        border-radius: 999px;
        font-variant-numeric: tabular-nums;
    }

    .nama-mapel-link {
        color: #123458;
        font-weight: 800;
        cursor: pointer;
    }

    .nama-mapel-link:hover {
        color: #DB2777;
        text-decoration: underline;
    }

    .mapel-grid-card {
        background-color: rgba(255, 253, 247, 0.96);
        border: 1.5px solid #E5E1C5;
        border-top: 4px solid #123458;
        border-radius: 16px;
        padding: 18px;
        height: 100%;
        box-shadow: 0 8px 20px rgba(18, 52, 88, 0.08);
        transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 14px;
    }

    .mapel-grid-card:hover {
        transform: translateY(-3px);
        border-color: #F472B6;
        border-top-color: #DB2777;
        box-shadow: 0 14px 26px rgba(18, 52, 88, 0.12);
    }

    .kkm-meter-track {
        height: 7px;
        width: 100%;
        border-radius: 999px;
        background-color: #EAE4C7;
        overflow: hidden;
        margin-top: 8px;
    }

    .kkm-meter-fill {
        height: 100%;
        border-radius: 999px;
        background-color: #EC4899;
    }
</style>
@endpush

@section('content')
@php
    $isGuru = auth()->check() && auth()->user()->role === 'guru';
    $sumberMentah = $mataPelajarans ?? ($mapels ?? collect());

    if (is_object($sumberMentah) && method_exists($sumberMentah, 'getCollection')) {
        $itemsMentah = $sumberMentah->getCollection();
    } elseif (is_array($sumberMentah) && isset($sumberMentah['data']) && is_iterable($sumberMentah['data'])) {
        $itemsMentah = collect($sumberMentah['data']);
    } elseif ($sumberMentah instanceof \Illuminate\Support\Collection && $sumberMentah->has('data') && is_iterable($sumberMentah->get('data'))) {
        $itemsMentah = collect($sumberMentah->get('data'));
    } else {
        $itemsMentah = collect(is_iterable($sumberMentah) ? $sumberMentah : []);
    }

    $isRecordMapel = function ($item): bool {
        if (!is_object($item) && !is_array($item)) {
            return false;
        }
        return data_get($item, 'nama_mapel') !== null
            || data_get($item, 'nama') !== null
            || data_get($item, 'kode_mapel') !== null
            || data_get($item, 'kode') !== null
            || data_get($item, 'kkm') !== null;
    };

    $dataMapel = $itemsMentah
        ->filter($isRecordMapel)
        ->values()
        ->map(function ($item, int $idx): array {
            $nomor = $idx + 1;
            $kode = data_get($item, 'kode_mapel') ?? data_get($item, 'kode') ?? ('MP-' . $nomor);
            $nama = data_get($item, 'nama_mapel') ?? data_get($item, 'nama') ?? '-';
            $kkm = (float) (data_get($item, 'kkm') ?? 75);

            return [
                'id' => data_get($item, 'id'),
                'kode' => (string) $kode,
                'nama' => (string) $nama,
                'kkm' => $kkm,
            ];
        });

    $totalMapel = $dataMapel->count();
    $rataKkm = $totalMapel > 0 ? round($dataMapel->avg('kkm'), 2) : 0;
    $jmlGte75 = $dataMapel->filter(fn ($m) => $m['kkm'] >= 75)->count();
    $jmlLt75 = $dataMapel->filter(fn ($m) => $m['kkm'] < 75)->count();
@endphp

<div class="mapel-page-wrap">
    <div class="page-head-ncp d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h4 class="mb-1 fw-bold text-white">
                <i class="bi bi-book-half me-2" style="color: #F9A8D4;"></i>Mata Pelajaran
            </h4>
            <small style="color: rgba(247, 246, 229, 0.85);">Daftar mata pelajaran dan standar ketuntasan (KKM)</small>
        </div>

        @if ($isGuru && Route::has('mata-pelajarans.create'))
            <a href="{{ route('mata-pelajarans.create') }}" class="btn btn-pink-ncp px-3 py-2">
                <i class="bi bi-plus-lg me-1"></i> Tambah Mapel
            </a>
        @endif
    </div>

    <!-- Kotak Statistik Interaktif -->
    <div class="row g-3 mb-4" id="kartuStatMapel">
        <div class="col-6 col-lg-3">
            <button type="button" class="mapel-stat-btn is-clickable is-filter-active" data-filter-kkm="all">
                <div class="mapel-stat-top">
                    <span class="mapel-stat-title">Total Mapel</span>
                    <span class="mapel-stat-icon"><i class="bi bi-journal-bookmark-fill"></i></span>
                </div>
                <div class="mapel-stat-num">{{ $totalMapel }}</div>
                <div class="mapel-stat-hint">Klik untuk tampilkan semua</div>
            </button>
        </div>
        <div class="col-6 col-lg-3">
            <div class="mapel-stat-btn">
                <div class="mapel-stat-top">
                    <span class="mapel-stat-title">Rata-Rata KKM</span>
                    <span class="mapel-stat-icon"><i class="bi bi-bar-chart-line-fill"></i></span>
                </div>
                <div class="mapel-stat-num">{{ number_format($rataKkm, 2) }}</div>
                <div class="mapel-stat-hint">Standar ketuntasan rata-rata</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <button type="button" class="mapel-stat-btn is-clickable" data-filter-kkm="gte75">
                <div class="mapel-stat-top">
                    <span class="mapel-stat-title">KKM &ge; 75.00</span>
                    <span class="mapel-stat-icon"><i class="bi bi-check-circle-fill"></i></span>
                </div>
                <div class="mapel-stat-num">{{ $jmlGte75 }}</div>
                <div class="mapel-stat-hint">Klik untuk saring KKM &ge; 75</div>
            </button>
        </div>
        <div class="col-6 col-lg-3">
            <button type="button" class="mapel-stat-btn is-clickable" data-filter-kkm="lt75">
                <div class="mapel-stat-top">
                    <span class="mapel-stat-title">KKM &lt; 75.00</span>
                    <span class="mapel-stat-icon"><i class="bi bi-sliders"></i></span>
                </div>
                <div class="mapel-stat-num">{{ $jmlLt75 }}</div>
                <div class="mapel-stat-hint">Klik untuk saring KKM &lt; 75</div>
            </button>
        </div>
    </div>

    <!-- Kotak Pencarian, Filter, Urutan & Mode Tampilan -->
    <div class="toolbar-card-ncp mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-4">
                <input
                    type="text"
                    id="cariMapelInput"
                    class="form-control filter-input-ncp"
                    placeholder="Cari kode atau nama mata pelajaran..."
                >
            </div>
            <div class="col-sm-6 col-md-3">
                <select id="filterKkmSelect" class="form-select filter-select-ncp">
                    <option value="all">Semua Standar KKM</option>
                    <option value="gte75">KKM &ge; 75.00</option>
                    <option value="lt75">KKM &lt; 75.00</option>
                </select>
            </div>
            <div class="col-sm-6 col-md-3">
                <select id="urutkanMapelSelect" class="form-select filter-select-ncp">
                    <option value="default">Urutan Awal</option>
                    <option value="nama-asc">Nama (A - Z)</option>
                    <option value="kkm-desc">KKM Tertinggi</option>
                    <option value="kkm-asc">KKM Terendah</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <div class="btn-group view-switch-group" role="group" aria-label="Mode tampilan">
                    <button type="button" class="btn active" id="btnModeTabel" title="Tampilan Tabel">
                        <i class="bi bi-table"></i>
                    </button>
                    <button type="button" class="btn" id="btnModeKartu" title="Tampilan Kartu">
                        <i class="bi bi-grid-3x2-gap-fill"></i>
                    </button>
                </div>
                <button type="button" class="btn btn-pink-ncp flex-grow-1" id="btnResetMapel" title="Reset filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </button>
            </div>
        </div>
        <div class="mt-2 fw-semibold" style="color: #5A6B7C; font-size: 0.96rem;" id="infoJumlahMapel">
            Menampilkan {{ $totalMapel }} mata pelajaran
        </div>
    </div>

    <!-- Tampilan Tabel -->
    <div class="card table-card-ncp overflow-hidden" id="wadahTabelMapel">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-mapel-ncp align-middle mb-0" id="tabelMapel">
                    <thead>
                        <tr>
                            <th width="70" class="text-center">No</th>
                            <th width="145">Kode</th>
                            <th>Nama Mata Pelajaran</th>
                            <th width="140" class="text-center">KKM</th>
                            @if ($isGuru)
                                <th width="185" class="text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dataMapel as $m)
                            @php
                                $noAwal = $loop->iteration;
                                $kodeMapel = $m['kode'];
                                $namaMapel = $m['nama'];
                                $kkmAngka = $m['kkm'];
                                $mapelId = $m['id'];
                            @endphp
                            <tr class="mapel-item-row"
                                data-no-awal="{{ $noAwal }}"
                                data-nama="{{ strtolower($namaMapel) }}"
                                data-kkm="{{ $kkmAngka }}"
                                data-search="{{ strtolower($kodeMapel . ' ' . $namaMapel . ' ' . number_format($kkmAngka, 2)) }}">
                                <td class="text-center fw-semibold no-urut-cell">{{ $noAwal }}</td>
                                <td><span class="kode-pill-ncp">{{ $kodeMapel }}</span></td>
                                <td>
                                    <span class="nama-mapel-link btn-detail-mapel"
                                          data-kode="{{ $kodeMapel }}"
                                          data-nama="{{ $namaMapel }}"
                                          data-kkm="{{ number_format($kkmAngka, 2) }}">
                                        {{ $namaMapel }}
                                    </span>
                                </td>
                                <td class="text-center"><span class="kkm-badge">{{ number_format($kkmAngka, 2) }}</span></td>
                                @if ($isGuru)
                                    <td class="text-center">
                                        <div class="d-inline-flex gap-1">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary rounded-3 btn-detail-mapel"
                                                    data-kode="{{ $kodeMapel }}"
                                                    data-nama="{{ $namaMapel }}"
                                                    data-kkm="{{ number_format($kkmAngka, 2) }}"
                                                    title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            @if ($mapelId && Route::has('mata-pelajarans.edit'))
                                                <a href="{{ route('mata-pelajarans.edit', ['mata_pelajaran' => $mapelId]) }}" class="btn btn-sm btn-outline-secondary rounded-3" title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                            @endif
                                            @if ($mapelId && Route::has('mata-pelajarans.destroy'))
                                                <form action="{{ route('mata-pelajarans.destroy', ['mata_pelajaran' => $mapelId]) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus mata pelajaran ini?')">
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
                                <td colspan="{{ $isGuru ? 5 : 4 }}" class="text-center py-4" style="color: #5A6B7C;">
                                    Belum ada data mata pelajaran.
                                </td>
                            </tr>
                        @endforelse
                        <tr id="rowMapelKosong" class="d-none">
                            <td colspan="{{ $isGuru ? 5 : 4 }}" class="text-center py-4" style="color: #5A6B7C;">
                                Tidak ada mata pelajaran yang sesuai dengan pencarian atau filter.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tampilan Kartu Interaktif Mata Pelajaran -->
    <div class="row g-3 d-none" id="wadahKartuMapel">
        @foreach ($dataMapel as $m)
            @php
                $noAwal = $loop->iteration;
                $kodeMapel = $m['kode'];
                $namaMapel = $m['nama'];
                $kkmAngka = $m['kkm'];
                $mapelId = $m['id'];
                $pctKkm = max(0, min(100, $kkmAngka));
            @endphp
            <div class="col-md-6 col-xl-4 mapel-item-card"
                 data-no-awal="{{ $noAwal }}"
                 data-nama="{{ strtolower($namaMapel) }}"
                 data-kkm="{{ $kkmAngka }}"
                 data-search="{{ strtolower($kodeMapel . ' ' . $namaMapel . ' ' . number_format($kkmAngka, 2)) }}">
                <div class="mapel-grid-card">
                    <div>
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            <span class="kode-pill-ncp">{{ $kodeMapel }}</span>
                            <span class="kkm-badge">KKM {{ number_format($kkmAngka, 2) }}</span>
                        </div>
                        <h5 class="fw-bold mb-1 nama-mapel-link btn-detail-mapel"
                            data-kode="{{ $kodeMapel }}"
                            data-nama="{{ $namaMapel }}"
                            data-kkm="{{ number_format($kkmAngka, 2) }}">
                            {{ $namaMapel }}
                        </h5>
                        <div class="kkm-meter-track">
                            <div class="kkm-meter-fill" style="width: {{ $pctKkm }}%;"></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-2 border-top" style="border-color: #EFEBD4 !important;">
                        <span class="small fw-semibold" style="color: #5A6B7C;">#{{ $noAwal }}</span>
                        <div class="d-inline-flex gap-1">
                            <button type="button"
                                    class="btn btn-sm btn-outline-primary rounded-3 btn-detail-mapel"
                                    data-kode="{{ $kodeMapel }}"
                                    data-nama="{{ $namaMapel }}"
                                    data-kkm="{{ number_format($kkmAngka, 2) }}"
                                    title="Detail">
                                <i class="bi bi-eye"></i>
                            </button>
                            @if ($isGuru && $mapelId && Route::has('mata-pelajarans.edit'))
                                <a href="{{ route('mata-pelajarans.edit', ['mata_pelajaran' => $mapelId]) }}" class="btn btn-sm btn-outline-secondary rounded-3" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            @endif
                            @if ($isGuru && $mapelId && Route::has('mata-pelajarans.destroy'))
                                <form action="{{ route('mata-pelajarans.destroy', ['mata_pelajaran' => $mapelId]) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus mata pelajaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Modal Detail Mapel -->
    <div class="modal fade" id="modalDetailMapel" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="background-color: #FFFDF7; border: 1.5px solid #E5E1C5; border-radius: 16px;">
                <div class="modal-header" style="background-color: #123458; color: #F7F6E5; border-bottom: 3px solid #F472B6; border-radius: 14px 14px 0 0;">
                    <h6 class="modal-title fw-bold mb-0">
                        <i class="bi bi-book-half me-2" style="color: #F9A8D4;"></i>Detail Mata Pelajaran
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="p-3 rounded-3 mb-3" style="background-color: #F7F6E5; border: 1px solid #DFDAA8;">
                        <span class="kode-pill-ncp mb-2" id="detailKodeMapel">-</span>
                        <h5 class="fw-bold mb-0 mt-1" style="color: #123458;" id="detailNamaMapel">-</h5>
                    </div>
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <span style="color: #5A6B7C; font-size: 1rem;">Standar Ketuntasan (KKM)</span>
                        <span class="kkm-badge" id="detailKkmMapel">75.00</span>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-pink-ncp px-3 py-1" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const statFilterBtns = document.querySelectorAll('#kartuStatMapel .mapel-stat-btn[data-filter-kkm]');
        const cariInput = document.getElementById('cariMapelInput');
        const filterKkm = document.getElementById('filterKkmSelect');
        const sortSelect = document.getElementById('urutkanMapelSelect');
        const btnReset = document.getElementById('btnResetMapel');
        const btnModeTabel = document.getElementById('btnModeTabel');
        const btnModeKartu = document.getElementById('btnModeKartu');
        const wadahTabel = document.getElementById('wadahTabelMapel');
        const wadahKartu = document.getElementById('wadahKartuMapel');
        const infoJumlah = document.getElementById('infoJumlahMapel');
        const tbody = document.querySelector('#tabelMapel tbody');
        const rows = Array.from(document.querySelectorAll('#tabelMapel tbody tr.mapel-item-row'));
        const cards = Array.from(document.querySelectorAll('#wadahKartuMapel .mapel-item-card'));
        const emptyRow = document.getElementById('rowMapelKosong');

        function sinkronKartuStat(kkmMode) {
            statFilterBtns.forEach(function (btn) {
                btn.classList.toggle('is-filter-active', btn.getAttribute('data-filter-kkm') === kkmMode);
            });
        }

        function bandingkanItem(a, b, mode) {
            if (mode === 'nama-asc') {
                return (a.getAttribute('data-nama') || '').localeCompare(b.getAttribute('data-nama') || '', 'id');
            }
            if (mode === 'kkm-desc') {
                return Number(b.getAttribute('data-kkm') || 0) - Number(a.getAttribute('data-kkm') || 0);
            }
            if (mode === 'kkm-asc') {
                return Number(a.getAttribute('data-kkm') || 0) - Number(b.getAttribute('data-kkm') || 0);
            }
            return Number(a.getAttribute('data-no-awal') || 0) - Number(b.getAttribute('data-no-awal') || 0);
        }

        function urutkan() {
            const mode = sortSelect ? sortSelect.value : 'default';

            if (tbody && rows.length > 0) {
                rows.slice().sort(function (a, b) { return bandingkanItem(a, b, mode); })
                    .forEach(function (r) { tbody.insertBefore(r, emptyRow || null); });
            }

            if (wadahKartu && cards.length > 0) {
                cards.slice().sort(function (a, b) { return bandingkanItem(a, b, mode); })
                    .forEach(function (c) { wadahKartu.appendChild(c); });
            }
        }

        function saringData() {
            urutkan();

            const kata = (cariInput ? cariInput.value : '').trim().toLowerCase();
            const kkmMode = filterKkm ? filterKkm.value : 'all';
            const sortMode = sortSelect ? sortSelect.value : 'default';
            const sedangFilter = kata.length > 0 || kkmMode !== 'all' || sortMode !== 'default';

            sinkronKartuStat(kkmMode);

            let tampil = 0;
            const currentRows = Array.from(document.querySelectorAll('#tabelMapel tbody tr.mapel-item-row'));

            currentRows.forEach(function (row) {
                const teks = row.getAttribute('data-search') || '';
                const kkmVal = Number(row.getAttribute('data-kkm') || 0);
                const noAwal = row.getAttribute('data-no-awal') || '';

                const cocokKata = !kata || teks.includes(kata);
                const cocokKkm = kkmMode === 'all' || (kkmMode === 'gte75' ? kkmVal >= 75 : kkmVal < 75);
                const terlihat = cocokKata && cocokKkm;

                row.style.display = terlihat ? '' : 'none';

                const cellNo = row.querySelector('.no-urut-cell');
                if (terlihat) {
                    tampil++;
                    if (cellNo) cellNo.textContent = sedangFilter ? tampil : noAwal;
                }
            });

            const currentCards = Array.from(document.querySelectorAll('#wadahKartuMapel .mapel-item-card'));
            currentCards.forEach(function (card) {
                const teks = card.getAttribute('data-search') || '';
                const kkmVal = Number(card.getAttribute('data-kkm') || 0);
                const cocokKata = !kata || teks.includes(kata);
                const cocokKkm = kkmMode === 'all' || (kkmMode === 'gte75' ? kkmVal >= 75 : kkmVal < 75);
                card.style.display = (cocokKata && cocokKkm) ? '' : 'none';
            });

            if (emptyRow) {
                emptyRow.classList.toggle('d-none', tampil > 0 || currentRows.length === 0);
            }

            if (infoJumlah) {
                infoJumlah.textContent = 'Menampilkan ' + tampil + ' dari ' + currentRows.length + ' mata pelajaran';
            }
        }

        statFilterBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetMode = btn.getAttribute('data-filter-kkm') || 'all';
                if (filterKkm) filterKkm.value = targetMode;
                saringData();
            });
        });

        if (cariInput) cariInput.addEventListener('input', saringData);
        if (filterKkm) filterKkm.addEventListener('change', saringData);
        if (sortSelect) sortSelect.addEventListener('change', saringData);

        if (btnModeTabel && btnModeKartu && wadahTabel && wadahKartu) {
            btnModeTabel.addEventListener('click', function () {
                btnModeTabel.classList.add('active');
                btnModeKartu.classList.remove('active');
                wadahTabel.classList.remove('d-none');
                wadahKartu.classList.add('d-none');
            });

            btnModeKartu.addEventListener('click', function () {
                btnModeKartu.classList.add('active');
                btnModeTabel.classList.remove('active');
                wadahKartu.classList.remove('d-none');
                wadahTabel.classList.add('d-none');
            });
        }

        if (btnReset) {
            btnReset.addEventListener('click', function () {
                if (cariInput) cariInput.value = '';
                if (filterKkm) filterKkm.value = 'all';
                if (sortSelect) sortSelect.value = 'default';
                saringData();
            });
        }

        const detailBtns = document.querySelectorAll('.btn-detail-mapel');
        const modalEl = document.getElementById('modalDetailMapel');
        const bsModal = (modalEl && typeof bootstrap !== 'undefined') ? new bootstrap.Modal(modalEl) : null;

        detailBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const elKode = document.getElementById('detailKodeMapel');
                const elNama = document.getElementById('detailNamaMapel');
                const elKkm = document.getElementById('detailKkmMapel');

                if (elKode) elKode.textContent = btn.getAttribute('data-kode') || '-';
                if (elNama) elNama.textContent = btn.getAttribute('data-nama') || '-';
                if (elKkm) elKkm.textContent = btn.getAttribute('data-kkm') || '75.00';

                if (bsModal) bsModal.show();
            });
        });

        saringData();
    })();
</script>
@endpush