<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Siswa::orderBy('nama_siswa');

        if ($user && $user->role === 'siswa') {
            $kelasUser = trim((string) ($user->siswa?->kelas ?? ''));

            if ($kelasUser !== '') {
                $query->where('kelas', $kelasUser);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $siswas = $query->paginate(10)->withQueryString();

        return view('siswas.index', compact('siswas'));
    }

    public function create(Request $request)
    {
        $this->ensureGuru($request);

        return view('siswas.create');
    }

    public function store(Request $request)
    {
        $this->ensureGuru($request);

        $validated = $request->validate([
            'nis'        => 'required|string|max:30|unique:siswas,nis',
            'nama_siswa' => 'required|string|max:150',
            'kelas'      => 'required|string|max:50',
        ]);

        Siswa::create($validated);

        return redirect()->route('siswas.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Request $request, Siswa $siswa)
    {
        $this->ensureGuru($request);

        return view('siswas.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $this->ensureGuru($request);

        $validated = $request->validate([
            'nis'        => 'required|string|max:30|unique:siswas,nis,' . $siswa->id,
            'nama_siswa' => 'required|string|max:150',
            'kelas'      => 'required|string|max:50',
        ]);

        $siswa->update($validated);

        return redirect()->route('siswas.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Request $request, Siswa $siswa)
    {
        $this->ensureGuru($request);

        $siswa->delete();

        return redirect()->route('siswas.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    private function ensureGuru(Request $request): void
    {
        $user = $request->user();
        if (!$user || $user->role !== 'guru') {
            abort(403, 'Akses khusus guru.');
        }
    }
}