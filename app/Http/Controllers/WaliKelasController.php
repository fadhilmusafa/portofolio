<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\TenagaPendidik;
use App\Models\WaliKelas;
use Illuminate\Http\Request;

class WaliKelasController extends Controller
{
    public function index(Request $request)
    {
        $query = WaliKelas::with(['guru', 'kelas'])
            ->when($request->filled('tahun_ajaran'), fn ($q) => $q->where('tahun_ajaran', $request->tahun_ajaran))
            ->when($request->filled('semester'), fn ($q) => $q->where('semester', $request->semester))
            ->when($request->filled('status'), fn ($q) => $q->where('status_aktif', $request->status === 'aktif'))
            ->latest();

        return view('wali_kelas.index', [
            'data' => $query->paginate(12)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('wali_kelas.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $this->validated($request);

        if ($validated['status_aktif']) {
            WaliKelas::where('id_kelas', $validated['id_kelas'])
                ->where('tahun_ajaran', $validated['tahun_ajaran'])
                ->where('semester', $validated['semester'])
                ->update(['status_aktif' => false, 'tanggal_selesai' => now()->toDateString()]);
        }

        WaliKelas::create($validated);

        return redirect()->route('wali-kelas.index')->with('success', 'Wali kelas berhasil ditetapkan.');
    }

    public function edit(string $id)
    {
        return view('wali_kelas.edit', array_merge($this->formData(), [
            'waliKelas' => WaliKelas::findOrFail($id),
        ]));
    }

    public function update(Request $request, string $id)
    {
        $waliKelas = WaliKelas::findOrFail($id);
        $validated = $this->validated($request);

        if ($validated['status_aktif']) {
            WaliKelas::where('id_kelas', $validated['id_kelas'])
                ->where('tahun_ajaran', $validated['tahun_ajaran'])
                ->where('semester', $validated['semester'])
                ->whereKeyNot($waliKelas->id)
                ->update(['status_aktif' => false, 'tanggal_selesai' => now()->toDateString()]);
        }

        $waliKelas->update($validated);

        return redirect()->route('wali-kelas.index')->with('success', 'Wali kelas berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        WaliKelas::findOrFail($id)->delete();

        return redirect()->route('wali-kelas.index')->with('success', 'Penugasan wali kelas dihapus.');
    }

    private function formData(): array
    {
        return [
            'guru' => TenagaPendidik::where('status_aktif', true)->orderBy('nama_lengkap')->get(),
            'kelas' => Kelas::where('status_aktif', true)->orderBy('nama_kelas')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'id_tenaga_pendidik' => ['required', 'exists:tenaga_pendidik,id'],
            'id_kelas' => ['required', 'exists:kelas,id'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'string', 'max:20'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $validated['status_aktif'] = $request->has('status_aktif');

        return $validated;
    }
}
