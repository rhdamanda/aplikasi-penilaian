<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Nilai Siswa</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 14mm 14mm 14mm 14mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12.5px;
            color: #123458;
            background-color: #FFFFFF;
            margin: 0;
            padding: 16px 18px;
            line-height: 1.5;
        }

        .pdf-sheet {
            max-width: 1080px;
            margin: 0 auto;
        }

        @media print {
            body {
                padding: 0;
            }
            .pdf-sheet {
                max-width: 100%;
            }
        }

        /* Kop / Header Laporan */
        .header {
            background-color: #123458;
            border: 1px solid #0b223a;
            border-bottom: 4px solid #F472B6;
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 12px;
            text-align: center;
        }

        .header h3 {
            margin: 0 0 5px 0;
            font-size: 18.5px;
            font-weight: bold;
            color: #FFFFFF;
            letter-spacing: 0.4px;
        }

        .meta {
            font-size: 11.5px;
            color: #F7F6E5;
        }

        /* Informasi Filter */
        .filter-info {
            background-color: #F7F6E5;
            border: 1px solid #E5E1C5;
            border-left: 4px solid #DB2777;
            border-radius: 6px;
            padding: 9px 14px;
            margin-bottom: 14px;
            font-size: 12px;
            color: #123458;
        }

        .filter-info strong {
            color: #9D174D;
        }

        /* Bagian Per Kelas */
        .kelas-section {
            margin-top: 6px;
        }

        .page-break {
            page-break-before: always;
        }

        .kelas-banner {
            background-color: #FCE7F3;
            border: 1px solid #F9C5DF;
            border-left: 5px solid #123458;
            padding: 9px 14px;
            border-radius: 0 6px 6px 0;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: bold;
            color: #123458;
        }

        .kelas-count {
            font-weight: normal;
            font-size: 12px;
            color: #9D174D;
            margin-left: 4px;
        }

        /* Ringkasan Statistik */
        .stats-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 0;
            margin: 0 -10px 12px -10px;
        }

        .stat-card {
            width: 25%;
            background-color: #FFFDF7;
            border: 1px solid #E5E1C5;
            border-radius: 6px;
            padding: 10px 13px;
            vertical-align: top;
        }

        .stat-card.accent-navy { border-top: 3px solid #123458; }
        .stat-card.accent-pink { border-top: 3px solid #DB2777; }
        .stat-card.accent-green { border-top: 3px solid #10b981; }
        .stat-card.accent-amber { border-top: 3px solid #f59e0b; }

        .stats-label {
            font-size: 11px;
            color: #5A6B7C;
            display: block;
            margin-bottom: 3px;
            font-weight: bold;
        }

        .stats-value {
            font-size: 17px;
            font-weight: bold;
            color: #123458;
        }

        .val-green { color: #047857; }
        .val-amber { color: #b45309; }
        .val-pink { color: #9D174D; }

        /* Tabel Data Nilai */
        table.data {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            background-color: #FFFFFF;
        }

        table.data thead th {
            background-color: #123458;
            color: #F7F6E5;
            font-weight: bold;
            font-size: 11.5px;
            padding: 9px 5px;
            border: 1px solid #0b223a;
            border-bottom: 2.5px solid #F472B6;
            word-wrap: break-word;
        }

        table.data tbody td {
            padding: 9px 5px;
            border-bottom: 1px solid #EDE9D5;
            color: #123458;
            font-size: 12px;
            vertical-align: middle;
            word-wrap: break-word;
        }

        table.data tbody tr:nth-child(even) td {
            background-color: #FFFDF7;
        }

        .text-center { text-align: center !important; }
        .text-right { text-align: right !important; }
        .fw-bold { font-weight: bold; }

        .nilai-highlight {
            font-weight: bold;
            color: #9D174D;
        }

        /* Badge Status */
        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-tuntas {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .badge-remedial {
            background-color: #FCE7F3;
            color: #9D174D;
            border: 1px solid #F9A8D4;
        }

        .badge-ada {
            background-color: #F7F6E5;
            color: #123458;
            border: 1px solid #DFDAA8;
            padding: 2px 8px;
            border-radius: 8px;
            font-size: 10.8px;
            font-weight: bold;
        }

        .footer {
            margin-top: 14px;
            padding-top: 8px;
            border-top: 1px dashed #DFDAA8;
            font-size: 11px;
            text-align: right;
            color: #5A6B7C;
        }
    </style>
</head>
<body>
    <div class="pdf-sheet">
        @php
            $activeFilters = [];
            if (!empty($filters['search'])) {
                $activeFilters[] = 'Pencarian: "' . $filters['search'] . '"';
            }
            if (!empty($filters['kelas'])) {
                $activeFilters[] = 'Kelas: ' . $filters['kelas'];
            }
            if (!empty($filters['mata_pelajaran_id'])) {
                $namaMapelFilter = $mataPelajarans[$filters['mata_pelajaran_id']] ?? $filters['mata_pelajaran_id'];
                $activeFilters[] = 'Mata Pelajaran: ' . $namaMapelFilter;
            }
            if (!empty($filters['status'])) {
                $activeFilters[] = 'Status: ' . $filters['status'];
            }

            $groupedNilais = $nilaisPerKelas ?? $nilais->groupBy(function ($item) {
                $kls = trim((string) ($item->siswa->kelas ?? ''));
                return $kls !== '' ? $kls : 'Tanpa Kelas';
            });
        @endphp

        <div class="header">
            <h3>REKAPITULASI NILAI HASIL BELAJAR SISWA</h3>
            <div class="meta">
                Rumus Nilai Akhir: 30% Tugas + 30% UTS + 40% UAS &nbsp;|&nbsp; Tanggal Cetak: {{ $tanggal }}
            </div>
        </div>

        <div class="filter-info">
            <strong>Filter Aktif:</strong>
            {{ count($activeFilters) ? implode(' • ', $activeFilters) : 'Semua Data (Dipisah per Kelas)' }}
        </div>

        @forelse ($groupedNilais as $namaKelas => $itemsKelas)
            @php
                $kelasStats = $statsPerKelas[$namaKelas] ?? [
                    'total' => $itemsKelas->count(),
                    'tuntas' => $itemsKelas->where('status', 'Tuntas')->count(),
                    'remedial' => $itemsKelas->where('status', 'Remedial')->count(),
                    'rata_rata' => $itemsKelas->count() > 0 ? round((float) $itemsKelas->avg('nilai_akhir'), 2) : 0,
                ];
            @endphp

            <div class="kelas-section {{ !$loop->first && empty($filters['kelas']) ? 'page-break' : '' }}">
                <div class="kelas-banner">
                    KELAS {{ $namaKelas }}
                    <span class="kelas-count">({{ $kelasStats['total'] }} Data Nilai)</span>
                </div>

                <table class="stats-table">
                    <tr>
                        <td class="stat-card accent-navy">
                            <span class="stats-label">Total Data Kelas</span>
                            <span class="stats-value">{{ $kelasStats['total'] }}</span>
                        </td>
                        <td class="stat-card accent-green">
                            <span class="stats-label">Tuntas</span>
                            <span class="stats-value val-green">{{ $kelasStats['tuntas'] }}</span>
                        </td>
                        <td class="stat-card accent-amber">
                            <span class="stats-label">Remedial</span>
                            <span class="stats-value val-amber">{{ $kelasStats['remedial'] }}</span>
                        </td>
                        <td class="stat-card accent-pink">
                            <span class="stats-label">Rata-rata Nilai Akhir</span>
                            <span class="stats-value val-pink">{{ number_format($kelasStats['rata_rata'], 2) }}</span>
                        </td>
                    </tr>
                </table>

                <table class="data">
                    <thead>
                        <tr>
                            <th style="width: 4%;" class="text-center">No</th>
                            <th style="width: 9%;">NIS</th>
                            <th style="width: 17%;">Nama Siswa</th>
                            <th style="width: 7%;" class="text-center">Kelas</th>
                            <th style="width: 17%;">Mata Pelajaran</th>
                            <th style="width: 6%;" class="text-center">KKM</th>
                            <th style="width: 7%;" class="text-center">Tugas</th>
                            <th style="width: 7%;" class="text-center">UTS</th>
                            <th style="width: 7%;" class="text-center">UAS</th>
                            <th style="width: 9%;" class="text-center">Nilai Akhir</th>
                            <th style="width: 9%;" class="text-center">Status</th>
                            <th style="width: 8%;" class="text-center">Lampiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($itemsKelas as $i => $nilai)
                            <tr>
                                <td class="text-center">{{ $i + 1 }}</td>
                                <td>{{ $nilai->siswa->nis ?? '-' }}</td>
                                <td class="fw-bold">{{ $nilai->siswa->nama_siswa ?? '-' }}</td>
                                <td class="text-center">{{ $nilai->siswa->kelas ?? '-' }}</td>
                                <td>{{ $nilai->mataPelajaran->nama_mapel ?? '-' }}</td>
                                <td class="text-center">{{ number_format($nilai->mataPelajaran->kkm ?? 0, 0) }}</td>
                                <td class="text-center">{{ number_format($nilai->tugas, 2) }}</td>
                                <td class="text-center">{{ number_format($nilai->uts, 2) }}</td>
                                <td class="text-center">{{ number_format($nilai->uas, 2) }}</td>
                                <td class="text-center nilai-highlight">{{ number_format($nilai->nilai_akhir, 2) }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $nilai->status === 'Tuntas' ? 'badge-tuntas' : 'badge-remedial' }}">
                                        {{ $nilai->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if ($nilai->lampiran)
                                        <span class="badge-ada">Ada</span>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @empty
            <table class="data">
                <tbody>
                    <tr>
                        <td class="text-center" style="padding: 16px;">Tidak ada data nilai untuk ditampilkan.</td>
                    </tr>
                </tbody>
            </table>
        @endforelse

        <div class="footer">
            Dicetak pada: {{ $tanggal }}
        </div>
    </div>
</body>
</html>