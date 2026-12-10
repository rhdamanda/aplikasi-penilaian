<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public static function normalizeKelas(?string $kelas): string
    {
        $clean = strtoupper(trim((string) $kelas));
        $clean = preg_replace('/\s+/', ' ', $clean);

        // Tangani typo huruf L yang sering tertukar dengan huruf I (misal: VLLL, VIIL)
        $romanFixed = str_replace('L', 'I', $clean);

        return match ($romanFixed) {
            '7', 'VII', 'KELAS 7', 'KELAS VII' => 'VII',
            '8', 'VIII', 'KELAS 8', 'KELAS VIII' => 'VIII',
            '9', 'IX', 'KELAS 9', 'KELAS IX' => 'IX',
            default => $romanFixed,
        };
    }

    public static function mapelStandarSmp(): array
    {
        return [
            'Pendidikan Agama dan Budi Pekerti',
            'PPKn',
            'Bahasa Indonesia',
            'Matematika',
            'IPA',
            'IPS',
            'Bahasa Inggris',
            'Seni Budaya',
            'PJOK',
            'Informatika',
        ];
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $isSiswa = $user && $user->role === 'siswa';
        $siswaId = $user->siswa_id ?? 0;

        $nilaiQuery = Nilai::query();
        if ($isSiswa) {
            $nilaiQuery->where('siswa_id', $siswaId);
        }

        $totalSiswa = $isSiswa ? 1 : Siswa::count();
        $totalMapel = MataPelajaran::count();
        $totalNilai = (clone $nilaiQuery)->count();
        $rataRataNilai = round((float) (clone $nilaiQuery)->avg('nilai_akhir'), 2);

        $jumlahTuntas = (clone $nilaiQuery)->where('status', 'Tuntas')->count();
        $jumlahRemedial = (clone $nilaiQuery)->where('status', 'Remedial')->count();

        $allFilteredNilai = (clone $nilaiQuery)->with(['siswa', 'mataPelajaran'])->get();

        $nilaiTerbaru = $allFilteredNilai
            ->sortByDesc('created_at')
            ->take(5)
            ->values();

        $rataPerMapel = $allFilteredNilai
            ->filter(fn ($item) => !empty($item->mataPelajaran?->nama_mapel))
            ->groupBy(fn ($item) => trim((string) $item->mataPelajaran->nama_mapel))
            ->map(fn ($items) => round((float) $items->avg('nilai_akhir'), 2))
            ->sortKeys();

        $grafikMapelLabel = $rataPerMapel->keys()->values();
        $grafikMapelNilai = $rataPerMapel->values();

        $remedialPerKelasMapel = $allFilteredNilai
            ->filter(fn ($item) => strtolower((string) $item->status) === 'remedial')
            ->groupBy(function ($item) {
                $kelas = self::normalizeKelas($item->siswa->kelas ?? '') ?: 'Tanpa Kelas';
                $mapel = trim((string) ($item->mataPelajaran->nama_mapel ?? 'Tanpa Mapel'));
                return "Kelas {$kelas} - {$mapel}";
            })
            ->map(function ($items, $kategori) {
                $first = $items->first();
                return [
                    'kategori' => $kategori,
                    'kelas' => self::normalizeKelas($first->siswa->kelas ?? '') ?: 'Tanpa Kelas',
                    'mapel' => trim((string) ($first->mataPelajaran->nama_mapel ?? 'Tanpa Mapel')),
                    'jumlah' => $items->count(),
                ];
            })
            ->sortByDesc('jumlah')
            ->values();

        // Kelas standar SMP (VII, VIII, IX) + kelas lain dari data siswa bila ada
        $kelasDariDb = $isSiswa
            ? $allFilteredNilai->map(fn ($item) => self::normalizeKelas($item->siswa->kelas ?? ''))
            : Siswa::query()->whereNotNull('kelas')->pluck('kelas')->map(fn ($k) => self::normalizeKelas($k));

        $daftarKelas = collect(['VII', 'VIII', 'IX'])
            ->merge($kelasDariDb)
            ->filter()
            ->unique()
            ->values();

        // 10 Mapel standar SMP + mapel dari database bila ada
        $mapelDariDb = MataPelajaran::query()
            ->whereNotNull('nama_mapel')
            ->pluck('nama_mapel')
            ->map(fn ($m) => trim((string) $m));

        $daftarMapel = collect(self::mapelStandarSmp())
            ->merge($mapelDariDb)
            ->filter()
            ->unique(fn ($m) => strtolower($m))
            ->values();

        $dataNilaiStatistik = $allFilteredNilai->map(function ($item) {
            return [
                'siswa' => $item->siswa->nama_siswa ?? '-',
                'kelas' => self::normalizeKelas($item->siswa->kelas ?? ''),
                'mapel' => trim((string) ($item->mataPelajaran->nama_mapel ?? '')),
                'nilai_akhir' => round((float) ($item->nilai_akhir ?? 0), 2),
                'status' => (string) ($item->status ?? ''),
            ];
        })->values();

        return view('dashboard', compact(
            'totalSiswa',
            'totalMapel',
            'totalNilai',
            'rataRataNilai',
            'jumlahTuntas',
            'jumlahRemedial',
            'nilaiTerbaru',
            'grafikMapelLabel',
            'grafikMapelNilai',
            'remedialPerKelasMapel',
            'daftarKelas',
            'daftarMapel',
            'dataNilaiStatistik'
        ));
    }
}