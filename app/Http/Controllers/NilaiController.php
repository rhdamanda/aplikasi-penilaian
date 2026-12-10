<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use App\Models\Nilai;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $filteredQuery = $this->buildFilteredQuery($request);
        $stats = $this->hitungStatistik($filteredQuery);

        $nilais = $this->applySorting(clone $filteredQuery, $request)
            ->paginate(10)
            ->withQueryString();

        $kelasList = Siswa::select('kelas')->whereNotNull('kelas')->distinct()->orderBy('kelas')->pluck('kelas');
        $mataPelajarans = MataPelajaran::orderBy('nama_mapel')->get();

        return view('nilais.index', compact('nilais', 'kelasList', 'mataPelajarans', 'stats'));
    }

    public function exportPdf(Request $request)
    {
        $filteredQuery = $this->buildFilteredQuery($request);
        $stats = $this->hitungStatistik($filteredQuery);
        $nilais = $this->applySorting(clone $filteredQuery, $request)->get();
        $mataPelajarans = MataPelajaran::orderBy('nama_mapel')->pluck('nama_mapel', 'id');

        // Kelompokkan per kelas agar setiap kelas terpisah dan tidak digabung dalam satu tabel
        $nilaisPerKelas = $nilais->groupBy(function ($nilai) {
            $kelas = trim((string) ($nilai->siswa->kelas ?? ''));
            return $kelas !== '' ? $kelas : 'Tanpa Kelas';
        });

        // Hitung statistik terpisah per kelas (berguna jika ingin menampilkan ringkasan tiap kelas di PDF)
        $statsPerKelas = $nilaisPerKelas->map(function ($items) {
            $total = $items->count();
            $tuntas = $items->where('status', 'Tuntas')->count();
            $remedial = $items->where('status', 'Remedial')->count();
            $rataRata = $total > 0 ? round((float) $items->avg('nilai_akhir'), 2) : 0;

            return [
                'total' => $total,
                'tuntas' => $tuntas,
                'remedial' => $remedial,
                'rata_rata' => $rataRata,
            ];
        });

        $pdf = Pdf::loadView('nilais.pdf', [
            'nilais' => $nilais,
            'nilaisPerKelas' => $nilaisPerKelas,
            'stats' => $stats,
            'statsPerKelas' => $statsPerKelas,
            'mataPelajarans' => $mataPelajarans,
            'filters' => $request->only(['search', 'kelas', 'mata_pelajaran_id', 'status', 'sort', 'direction']),
            'tanggal' => now()->translatedFormat('d F Y'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('rekap-nilai-siswa-' . now()->format('Ymd_His') . '.pdf');
    }

    public function create()
    {
        $siswas = Siswa::orderBy('kelas')->orderBy('nama_siswa')->get();
        $mataPelajarans = MataPelajaran::orderBy('nama_mapel')->get();

        return view('nilais.create', compact('siswas', 'mataPelajarans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'exists:siswas,id'],
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajarans,id'],
            'tugas' => ['required', 'numeric', 'min:0', 'max:100'],
            'uts' => ['required', 'numeric', 'min:0', 'max:100'],
            'uas' => ['required', 'numeric', 'min:0', 'max:100'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:2048'],
        ]);

        $isDuplicate = Nilai::where('siswa_id', $validated['siswa_id'])
            ->where('mata_pelajaran_id', $validated['mata_pelajaran_id'])
            ->exists();

        if ($isDuplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'mata_pelajaran_id' => 'Nilai untuk siswa dan mata pelajaran ini sudah ada. Silakan edit data yang sudah ada.',
                ]);
        }

        $mapel = MataPelajaran::findOrFail($validated['mata_pelajaran_id']);
        $calculated = $this->hitungNilai(
            (float) $validated['tugas'],
            (float) $validated['uts'],
            (float) $validated['uas'],
            (float) $mapel->kkm
        );

        $lampiranPath = null;
        if ($request->hasFile('lampiran')) {
            $lampiranPath = $request->file('lampiran')->store('lampiran-nilai', 'public');
        }

        Nilai::create([
            'siswa_id' => $validated['siswa_id'],
            'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
            'tugas' => $validated['tugas'],
            'uts' => $validated['uts'],
            'uas' => $validated['uas'],
            'nilai_akhir' => $calculated['nilai_akhir'],
            'status' => $calculated['status'],
            'lampiran' => $lampiranPath,
        ]);

        return redirect()->route('nilais.index')->with('success', 'Data nilai dan lampiran berhasil disimpan.');
    }

    public function edit(Nilai $nilai)
    {
        $siswas = Siswa::orderBy('kelas')->orderBy('nama_siswa')->get();
        $mataPelajarans = MataPelajaran::orderBy('nama_mapel')->get();

        return view('nilais.edit', compact('nilai', 'siswas', 'mataPelajarans'));
    }

    public function update(Request $request, Nilai $nilai)
    {
        $validated = $request->validate([
            'siswa_id' => ['required', 'exists:siswas,id'],
            'mata_pelajaran_id' => ['required', 'exists:mata_pelajarans,id'],
            'tugas' => ['required', 'numeric', 'min:0', 'max:100'],
            'uts' => ['required', 'numeric', 'min:0', 'max:100'],
            'uas' => ['required', 'numeric', 'min:0', 'max:100'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx', 'max:2048'],
            'hapus_lampiran' => ['nullable', 'boolean'],
        ]);

        $isDuplicate = Nilai::where('siswa_id', $validated['siswa_id'])
            ->where('mata_pelajaran_id', $validated['mata_pelajaran_id'])
            ->where('id', '!=', $nilai->id)
            ->exists();

        if ($isDuplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'mata_pelajaran_id' => 'Kombinasi siswa dan mata pelajaran ini sudah digunakan pada data nilai lain.',
                ]);
        }

        $mapel = MataPelajaran::findOrFail($validated['mata_pelajaran_id']);
        $calculated = $this->hitungNilai(
            (float) $validated['tugas'],
            (float) $validated['uts'],
            (float) $validated['uas'],
            (float) $mapel->kkm
        );

        $lampiranPath = $nilai->lampiran;

        if ($request->boolean('hapus_lampiran')) {
            if ($lampiranPath && Storage::disk('public')->exists($lampiranPath)) {
                Storage::disk('public')->delete($lampiranPath);
            }
            $lampiranPath = null;
        }

        if ($request->hasFile('lampiran')) {
            if ($lampiranPath && Storage::disk('public')->exists($lampiranPath)) {
                Storage::disk('public')->delete($lampiranPath);
            }
            $lampiranPath = $request->file('lampiran')->store('lampiran-nilai', 'public');
        }

        $nilai->update([
            'siswa_id' => $validated['siswa_id'],
            'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
            'tugas' => $validated['tugas'],
            'uts' => $validated['uts'],
            'uas' => $validated['uas'],
            'nilai_akhir' => $calculated['nilai_akhir'],
            'status' => $calculated['status'],
            'lampiran' => $lampiranPath,
        ]);

        return redirect()->route('nilais.index')->with('success', 'Data nilai berhasil diperbarui.');
    }

    public function destroy(Nilai $nilai)
    {
        if ($nilai->lampiran && Storage::disk('public')->exists($nilai->lampiran)) {
            Storage::disk('public')->delete($nilai->lampiran);
        }

        $nilai->delete();

        return redirect()->route('nilais.index')->with('success', 'Data nilai berhasil dihapus.');
    }

    private function buildFilteredQuery(Request $request): Builder
    {
        $query = Nilai::with(['siswa', 'mataPelajaran']);

        $user = $request->user();
        if ($user && $user->role === 'siswa') {
            $query->where('siswa_id', $user->siswa_id ?? 0);
        }

        if ($request->filled('kelas')) {
            $kelasDipilih = trim((string) $request->kelas);
            $query->whereHas('siswa', function (Builder $q) use ($kelasDipilih) {
                $q->where('kelas', $kelasDipilih);
            });
        }

        if ($request->filled('mata_pelajaran_id')) {
            $query->where('mata_pelajaran_id', $request->mata_pelajaran_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], (string) $request->search);
            $query->whereHas('siswa', function (Builder $q) use ($escaped) {
                $q->where('nama_siswa', 'like', "%{$escaped}%")
                    ->orWhere('nis', 'like', "%{$escaped}%");
            });
        }

        return $query;
    }

    private function applySorting(Builder $query, Request $request): Builder
    {
        $sort = $request->get('sort');
        $dir = strtolower((string) $request->get('direction', 'desc')) === 'asc' ? 'asc' : 'desc';

        if ($sort === 'nilai_akhir') {
            return $query->orderBy('nilai_akhir', $dir)->orderByDesc('id');
        }

        if ($sort === 'nama_siswa') {
            return $query
                ->leftJoin('siswas', 'nilais.siswa_id', '=', 'siswas.id')
                ->orderBy('siswas.nama_siswa', $dir)
                ->orderByDesc('nilais.id')
                ->select('nilais.*');
        }

        return $query->latest();
    }

    private function hitungStatistik(Builder $query): array
    {
        return [
            'total' => (clone $query)->count(),
            'tuntas' => (clone $query)->where('status', 'Tuntas')->count(),
            'remedial' => (clone $query)->where('status', 'Remedial')->count(),
            'rata_rata' => round((float) (clone $query)->avg('nilai_akhir'), 2),
        ];
    }

    private function hitungNilai(float $tugas, float $uts, float $uas, float $kkm): array
    {
        $nilaiAkhir = round(($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40), 2);
        $status = $nilaiAkhir >= $kkm ? 'Tuntas' : 'Remedial';

        return [
            'nilai_akhir' => $nilaiAkhir,
            'status' => $status,
        ];
    }
}