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
            $query->where('nama_mapel', 'like', '%' . $request->search . '%')
                ->orWhere('kode_mapel', 'like', '%' . $request->search . '%');
        }

        $data = $query->orderBy('nama_mapel')
            ->paginate(10)
            ->withQueryString();

        return view('mata_pelajaran.index', compact('data'));
    }

    public function create()
    {
        return view('mata_pelajaran.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_mapel' => ['nullable', 'string', 'max:50'],
            'nama_mapel' => ['required', 'string', 'max:255'],
            'kelompok' => ['nullable', 'string', 'max:100'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $validated['status_aktif'] = $request->has('status_aktif');

        MataPelajaran::create($validated);

        return redirect()
            ->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $mataPelajaran = MataPelajaran::findOrFail($id);

        return view('mata_pelajaran.show', compact('mataPelajaran'));
    }

    public function edit(string $id)
    {
        $mataPelajaran = MataPelajaran::findOrFail($id);

        return view('mata_pelajaran.edit', compact('mataPelajaran'));
    }

    public function update(Request $request, string $id)
    {
        $mataPelajaran = MataPelajaran::findOrFail($id);

        $validated = $request->validate([
            'kode_mapel' => ['nullable', 'string', 'max:50'],
            'nama_mapel' => ['required', 'string', 'max:255'],
            'kelompok' => ['nullable', 'string', 'max:100'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $validated['status_aktif'] = $request->has('status_aktif');

        $mataPelajaran->update($validated);

        return redirect()
            ->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $mataPelajaran = MataPelajaran::findOrFail($id);
        $mataPelajaran->delete();

        return redirect()
            ->route('mata-pelajaran.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}