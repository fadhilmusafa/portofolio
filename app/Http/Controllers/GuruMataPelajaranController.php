<?php

namespace App\Http\Controllers;

use App\Models\GuruMataPelajaran;
use App\Models\TenagaPendidik;
use App\Models\MataPelajaran;
use App\Models\Kelas;
use Illuminate\Http\Request;

class GuruMataPelajaranController extends Controller
{
    public function index(Request $request)
    {
        $query = GuruMataPelajaran::with(['guru', 'mataPelajaran', 'kelas']);

        if ($request->filled('search')) {
            $query->whereHas('guru', function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                    ->orWhere('kode_guru', 'like', '%' . $request->search . '%');
            })
            ->orWhereHas('mataPelajaran', function ($q) use ($request) {
                $q->where('nama_mapel', 'like', '%' . $request->search . '%');
            })
            ->orWhereHas('kelas', function ($q) use ($request) {
                $q->where('nama_kelas', 'like', '%' . $request->search . '%');
            });
        }

        $data = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('guru_mapel.index', compact('data'));
    }

    public function create()
    {
        $guru = TenagaPendidik::where('status_aktif', true)
            ->orderBy('nama_lengkap')
            ->get();

        $mapel = MataPelajaran::where('status_aktif', true)
            ->orderBy('nama_mapel')
            ->get();

        $kelas = Kelas::where('status_aktif', true)
            ->orderBy('nama_kelas')
            ->get();

        return view('guru_mapel.create', compact('guru', 'mapel', 'kelas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_tenaga_pendidik' => ['required', 'exists:tenaga_pendidik,id'],
            'id_mata_pelajaran' => ['required', 'exists:mata_pelajaran,id'],
            'id_kelas' => ['nullable', 'exists:kelas,id'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'string', 'max:20'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $validated['status_aktif'] = $request->has('status_aktif');

        GuruMataPelajaran::updateOrCreate(
            [
                'id_tenaga_pendidik' => $validated['id_tenaga_pendidik'],
                'id_mata_pelajaran' => $validated['id_mata_pelajaran'],
                'id_kelas' => $validated['id_kelas'] ?? null,
                'tahun_ajaran' => $validated['tahun_ajaran'],
                'semester' => $validated['semester'],
            ],
            [
                'status_aktif' => $validated['status_aktif'],
            ]
        );

        return redirect()
            ->route('guru-mapel.index')
            ->with('success', 'Assign guru mata pelajaran berhasil disimpan.');
    }

    public function show(string $id)
    {
        $guruMapel = GuruMataPelajaran::with(['guru', 'mataPelajaran', 'kelas'])
            ->findOrFail($id);

        return view('guru_mapel.show', compact('guruMapel'));
    }

    public function edit(string $id)
    {
        $guruMapel = GuruMataPelajaran::findOrFail($id);

        $guru = TenagaPendidik::where('status_aktif', true)
            ->orderBy('nama_lengkap')
            ->get();

        $mapel = MataPelajaran::where('status_aktif', true)
            ->orderBy('nama_mapel')
            ->get();

        $kelas = Kelas::where('status_aktif', true)
            ->orderBy('nama_kelas')
            ->get();

        return view('guru_mapel.edit', compact('guruMapel', 'guru', 'mapel', 'kelas'));
    }

    public function update(Request $request, string $id)
    {
        $guruMapel = GuruMataPelajaran::findOrFail($id);

        $validated = $request->validate([
            'id_tenaga_pendidik' => ['required', 'exists:tenaga_pendidik,id'],
            'id_mata_pelajaran' => ['required', 'exists:mata_pelajaran,id'],
            'id_kelas' => ['nullable', 'exists:kelas,id'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'string', 'max:20'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $validated['status_aktif'] = $request->has('status_aktif');

        $guruMapel->update($validated);

        return redirect()
            ->route('guru-mapel.index')
            ->with('success', 'Assign guru mata pelajaran berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $guruMapel = GuruMataPelajaran::findOrFail($id);
        $guruMapel->delete();

        return redirect()
            ->route('guru-mapel.index')
            ->with('success', 'Assign guru mata pelajaran berhasil dihapus.');
    }
}