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
                ->when($request->filled('id_siswa'), fn ($q) => $q->where('id_siswa', $request->id_siswa))
                ->when($request->filled('bulan'), fn ($q) => $q->whereMonth('periode_bulan', substr($request->bulan, 5, 2))->whereYear('periode_bulan', substr($request->bulan, 0, 4)))
                ->latest()
                ->paginate(15),
            'siswa' => Siswa::where('status_aktif', true)->orderBy('nama_lengkap')->limit(300)->get(),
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
            'periode_bulan' => ['nullable', 'date'],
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
                'periode_bulan' => $validated['periode_bulan'] ?? null,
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

    public function edit(string $id)
    {
        return view('keuangan.tagihan.edit', array_merge($this->formData(), [
            'tagihan' => Tagihan::findOrFail($id),
        ]));
    }

    public function update(Request $request, string $id)
    {
        $tagihan = Tagihan::findOrFail($id);
        $validated = $request->validate([
            'id_siswa' => ['required', 'exists:siswa,id'],
            'id_kelas' => ['nullable', 'exists:kelas,id'],
            'id_jenis_tagihan' => ['required', 'exists:jenis_tagihan,id'],
            'periode_bulan' => ['nullable', 'date'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'tanggal_tagihan' => ['nullable', 'date'],
            'jatuh_tempo' => ['nullable', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $before = $tagihan->toArray();
        $totalBayar = $tagihan->pembayaran()->sum('nominal_bayar');
        $validated['total_bayar'] = $totalBayar;
        $validated['status'] = $totalBayar <= 0
            ? 'belum_bayar'
            : ($totalBayar >= $validated['nominal'] ? 'lunas' : 'cicilan');
        $tagihan->update($validated);
        AuditLog::catat('update', 'tagihan', (string) $tagihan->id, $before, $tagihan->fresh()->toArray());

        return redirect()->route('tagihan.index')->with('success', 'Tagihan berhasil diperbarui.');
    }

    public function spp(Request $request)
    {
        $siswa = Siswa::where('status_aktif', true)->orderBy('nama_lengkap')->limit(500)->get();
        $siswaId = $request->integer('id_siswa') ?: $siswa->first()?->id;
        $selected = $siswaId ? Siswa::with('kelasAktif.kelas')->find($siswaId) : null;

        $tagihanSpp = collect();
        $tagihanLain = collect();
        $lunasSampai = null;

        if ($selected) {
            $query = Tagihan::with(['jenisTagihan', 'pembayaran'])
                ->where('id_siswa', $selected->id)
                ->orderBy('periode_bulan')
                ->orderBy('tanggal_tagihan');

            $all = $query->get();
            $tagihanSpp = $all->filter(fn ($item) => str_contains(strtolower($item->jenisTagihan->nama_tagihan ?? ''), 'spp'))->values();
            $tagihanLain = $all->reject(fn ($item) => str_contains(strtolower($item->jenisTagihan->nama_tagihan ?? ''), 'spp'))->values();
            $lunasSampai = $tagihanSpp
                ->filter(fn ($item) => $item->status === 'lunas')
                ->sortByDesc('periode_bulan')
                ->first()?->periode_bulan;
        }

        return view('keuangan.spp.index', compact('siswa', 'siswaId', 'selected', 'tagihanSpp', 'tagihanLain', 'lunasSampai'));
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
