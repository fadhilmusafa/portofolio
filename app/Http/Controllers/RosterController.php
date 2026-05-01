<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\TenagaPendidik;
use Illuminate\Http\Request;

class RosterController extends Controller
{
    public function index(Request $request)
    {
        $query = JadwalPelajaran::with(['kelas', 'mataPelajaran', 'guru'])
            ->when($request->filled('hari'), fn ($q) => $q->where('hari', $request->hari))
            ->when($request->filled('id_kelas'), fn ($q) => $q->where('id_kelas', $request->id_kelas))
            ->orderByRaw("CASE hari WHEN 'SENIN' THEN 1 WHEN 'SELASA' THEN 2 WHEN 'RABU' THEN 3 WHEN 'KAMIS' THEN 4 WHEN 'JUMAT' THEN 5 WHEN 'SABTU' THEN 6 WHEN 'MINGGU' THEN 7 ELSE 8 END")
            ->orderBy('jam_ke')
            ->orderBy('id_kelas');

        return view('roster.index', [
            'data' => $query->paginate(20)->withQueryString(),
            'kelasList' => Kelas::orderBy('nama_kelas')->get(),
            'hariList' => $this->hariList(),
        ]);
    }

    public function create()
    {
        return view('roster.create', $this->formData());
    }

    public function store(Request $request)
    {
        JadwalPelajaran::updateOrCreate(
            collect($this->validated($request))->only(['hari', 'jam_ke', 'id_kelas', 'tahun_ajaran', 'semester'])->all(),
            $this->validated($request)
        );

        return redirect()->route('roster.index')->with('success', 'Jadwal pelajaran berhasil disimpan.');
    }

    public function edit(string $id)
    {
        return view('roster.edit', array_merge($this->formData(), [
            'jadwal' => JadwalPelajaran::findOrFail($id),
        ]));
    }

    public function update(Request $request, string $id)
    {
        JadwalPelajaran::findOrFail($id)->update($this->validated($request));

        return redirect()->route('roster.index')->with('success', 'Jadwal pelajaran berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        JadwalPelajaran::findOrFail($id)->delete();

        return redirect()->route('roster.index')->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'hariList' => $this->hariList(),
            'kelas' => Kelas::where('status_aktif', true)->orderBy('nama_kelas')->get(),
            'mapel' => MataPelajaran::where('status_aktif', true)->orderBy('nama_mapel')->get(),
            'guru' => TenagaPendidik::where('status_aktif', true)->orderBy('nama_lengkap')->get(),
        ];
    }

    private function hariList(): array
    {
        return ['SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU', 'MINGGU'];
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'hari' => ['required', 'string', 'max:20'],
            'jam_ke' => ['required', 'integer', 'min:1'],
            'waktu_mulai' => ['nullable', 'date_format:H:i'],
            'waktu_selesai' => ['nullable', 'date_format:H:i'],
            'id_kelas' => ['required', 'exists:kelas,id'],
            'id_mata_pelajaran' => ['required', 'exists:mata_pelajaran,id'],
            'id_tenaga_pendidik' => ['nullable', 'exists:tenaga_pendidik,id'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'string', 'max:20'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $validated['status_aktif'] = $request->has('status_aktif');

        return $validated;
    }
}
