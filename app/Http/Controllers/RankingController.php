<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\NilaiSiswa;
use App\Models\Siswa;
use App\Models\SiswaKelas;
use App\Models\WaliKelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RankingController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $kelasList = Kelas::where('status_aktif', true)->orderBy('nama_kelas')->get();
        $kelasId = $request->integer('id_kelas') ?: $this->defaultKelasId();
        $tahunAjaran = $request->input('tahun_ajaran', '2025/2026');
        $semester = $request->input('semester', 'Ganjil');

        if ($user->role === 'guru' && $kelasId) {
            $allowed = WaliKelas::where('id_tenaga_pendidik', $user->id_tenaga_pendidik)
                ->where('id_kelas', $kelasId)
                ->where('status_aktif', true)
                ->exists();
            abort_unless($allowed, 403, 'Guru hanya bisa melihat ranking kelas yang diwalikan.');
        }

        $rankings = collect();
        if ($kelasId) {
            $averages = NilaiSiswa::query()
                ->select('id_siswa', DB::raw('AVG(nilai) as rata_nilai'), DB::raw('COUNT(*) as jumlah_nilai'))
                ->where('id_kelas', $kelasId)
                ->where('tahun_ajaran', $tahunAjaran)
                ->where('semester', $semester)
                ->whereIn('status', ['submitted', 'locked'])
                ->groupBy('id_siswa')
                ->orderByDesc('rata_nilai')
                ->get()
                ->keyBy('id_siswa');

            $rankings = SiswaKelas::with('siswa')
                ->where('id_kelas', $kelasId)
                ->where('status_aktif', true)
                ->get()
                ->map(function ($row) use ($averages) {
                    $nilai = $averages->get($row->id_siswa);

                    return [
                        'siswa' => $row->siswa,
                        'rata_nilai' => $nilai ? round((float) $nilai->rata_nilai, 2) : null,
                        'jumlah_nilai' => $nilai?->jumlah_nilai ?? 0,
                    ];
                })
                ->sortByDesc(fn ($row) => $row['rata_nilai'] ?? -1)
                ->values()
                ->map(function ($row, $index) {
                    $row['ranking'] = $row['rata_nilai'] === null ? null : $index + 1;

                    return $row;
                });
        }

        return view('ranking.index', [
            'kelasList' => $kelasList,
            'kelasId' => $kelasId,
            'tahunAjaran' => $tahunAjaran,
            'semester' => $semester,
            'rankings' => $rankings,
            'kelasAktif' => $kelasId ? Kelas::find($kelasId) : null,
        ]);
    }

    private function defaultKelasId(): ?int
    {
        $user = auth()->user();
        if ($user->role === 'guru') {
            return WaliKelas::where('id_tenaga_pendidik', $user->id_tenaga_pendidik)
                ->where('status_aktif', true)
                ->value('id_kelas');
        }

        return Kelas::where('status_aktif', true)->orderBy('id')->value('id');
    }
}
