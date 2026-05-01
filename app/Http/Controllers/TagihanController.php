<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\JenisTagihan;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\SiswaKelas;
use App\Models\Tagihan;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    public function index(Request $request)
    {
        return view('keuangan.tagihan.index', [
            'data' => Tagihan::with(['siswa', 'kelas', 'jenisTagihan'])
                ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
                ->latest()
                ->paginate(15),
        ]);
    }

    public function create()
    {
        return view('keuangan.tagihan.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mode' => ['required', 'in:siswa,kelas'],
            'id_siswa' => ['nullable', 'exists:siswa,id'],
            'id_kelas' => ['nullable', 'exists:kelas,id'],
            'id_jenis_tagihan' => ['required', 'exists:jenis_tagihan,id'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'tanggal_tagihan' => ['nullable', 'date'],
            'jatuh_tempo' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $targets = collect();
        if ($validated['mode'] === 'kelas') {
            $targets = SiswaKelas::where('id_kelas', $validated['id_kelas'])->where('status_aktif', true)->get()->map(fn ($row) => [$row->id_siswa, $row->id_kelas]);
        } else {
            $targets = collect([[$validated['id_siswa'], $validated['id_kelas'] ?? null]]);
        }

        foreach ($targets as [$siswaId, $kelasId]) {
            $tagihan = Tagihan::create([
                'id_siswa' => $siswaId,
                'id_kelas' => $kelasId,
                'id_jenis_tagihan' => $validated['id_jenis_tagihan'],
                'nominal' => $validated['nominal'],
                'tanggal_tagihan' => $validated['tanggal_tagihan'] ?? now()->toDateString(),
                'jatuh_tempo' => $validated['jatuh_tempo'] ?? null,
                'status' => 'belum_bayar',
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
            AuditLog::catat('create', 'tagihan', (string) $tagihan->id, null, $tagihan->toArray());
        }

        return redirect()->route('tagihan.index')->with('success', 'Tagihan berhasil dibuat.');
    }

    private function formData(): array
    {
        return [
            'siswa' => Siswa::where('status_aktif', true)->orderBy('nama_lengkap')->get(),
            'kelas' => Kelas::where('status_aktif', true)->orderBy('nama_kelas')->get(),
            'jenis' => JenisTagihan::where('status_aktif', true)->orderBy('nama_tagihan')->get(),
        ];
    }
}
