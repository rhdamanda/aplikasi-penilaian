<?php

namespace App\Http\Controllers;

use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $query = MataPelajaran::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_mapel', 'like', "%{$search}%")
                    ->orWhere('nama_mapel', 'like', "%{$search}%");
            });
        }

        $mataPelajarans = $query->orderBy('kode_mapel')->paginate(10)->withQueryString();

        return view('mata_pelajarans.index', compact('mataPelajarans'));
    }

    public function create()
    {
        return view('mata_pelajarans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => ['required', 'string', 'max:30', 'unique:mata_pelajarans,kode_mapel'],
            'nama_mapel' => ['required', 'string', 'max:150'],
            'kkm' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        MataPelajaran::create($validated);

        return redirect()->route('mata-pelajarans.index')->with('success', 'Data mata pelajaran berhasil ditambahkan.');
    }

    public function edit(MataPelajaran $mataPelajaran)
    {
        return view('mata_pelajarans.edit', compact('mataPelajaran'));
    }

    public function update(Request $request, MataPelajaran $mataPelajaran)
    {
        $validated = $request->validate([
            'kode_mapel' => ['required', 'string', 'max:30', 'unique:mata_pelajarans,kode_mapel,' . $mataPelajaran->id],
            'nama_mapel' => ['required', 'string', 'max:150'],
            'kkm' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $mataPelajaran->update($validated);

        return redirect()->route('mata-pelajarans.index')->with('success', 'Data mata pelajaran berhasil diperbarui.');
    }

    public function destroy(MataPelajaran $mataPelajaran)
    {
        $mataPelajaran->delete();

        return redirect()->route('mata-pelajarans.index')->with('success', 'Data mata pelajaran berhasil dihapus.');
    }
}