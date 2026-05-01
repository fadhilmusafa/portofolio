<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\SiswaKelas;
use Illuminate\Http\Request;

class SiswaKelasController extends Controller
{
    public function index(Request $request)
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $query = SiswaKelas::with(['siswa', 'kelas'])
            ->when($request->filled('id_kelas'), fn ($q) => $q->where('id_kelas', $request->id_kelas))
            ->when($request->filled('tahun_ajaran'), fn ($q) => $q->where('tahun_ajaran', $request->tahun_ajaran))
            ->when($request->filled('semester'), fn ($q) => $q->where('semester', $request->semester))
            ->orderByDesc('status_aktif')
            ->latest();

        $data = $query->paginate(15)->withQueryString();

        return view('siswa_kelas.index', compact('data', 'kelasList'));
    }

    public function create()
    {
        return view('siswa_kelas.create', [
            'siswa' => Siswa::where('status_aktif', true)->orderBy('nama_lengkap')->get(),
            'kelas' => Kelas::where('status_aktif', true)->orderBy('nama_kelas')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_siswa' => ['required', 'exists:siswa,id'],
            'id_kelas' => ['required', 'exists:kelas,id'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'string', 'max:20'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        if ($request->has('status_aktif')) {
            SiswaKelas::where('id_siswa', $validated['id_siswa'])->update(['status_aktif' => false]);
        }

        $validated['status_aktif'] = $request->has('status_aktif');
        SiswaKelas::updateOrCreate(
            [
                'id_siswa' => $validated['id_siswa'],
                'id_kelas' => $validated['id_kelas'],
                'tahun_ajaran' => $validated['tahun_ajaran'],
                'semester' => $validated['semester'],
            ],
            ['status_aktif' => $validated['status_aktif']]
        );

        return redirect()->route('siswa-kelas.index')->with('success', 'Mapping siswa ke kelas berhasil disimpan.');
    }

    public function edit(string $id)
    {
        return view('siswa_kelas.edit', [
            'mapping' => SiswaKelas::findOrFail($id),
            'siswa' => Siswa::where('status_aktif', true)->orderBy('nama_lengkap')->get(),
            'kelas' => Kelas::where('status_aktif', true)->orderBy('nama_kelas')->get(),
        ]);
    }

    public function update(Request $request, string $id)
    {
        $mapping = SiswaKelas::findOrFail($id);
        $validated = $request->validate([
            'id_siswa' => ['required', 'exists:siswa,id'],
            'id_kelas' => ['required', 'exists:kelas,id'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'string', 'max:20'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        if ($request->has('status_aktif')) {
            SiswaKelas::where('id_siswa', $validated['id_siswa'])->whereKeyNot($mapping->id)->update(['status_aktif' => false]);
        }

        $validated['status_aktif'] = $request->has('status_aktif');
        $mapping->update($validated);

        return redirect()->route('siswa-kelas.index')->with('success', 'Mapping siswa ke kelas berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        SiswaKelas::findOrFail($id)->delete();

        return redirect()->route('siswa-kelas.index')->with('success', 'Mapping siswa ke kelas berhasil dihapus.');
    }
}
