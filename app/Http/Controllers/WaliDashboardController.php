<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\GuruMataPelajaran;
use App\Models\JenisNilai;
use App\Models\NilaiSiswa;
use App\Models\SiswaKelas;
use App\Models\WaliKelas;

class WaliDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $wali = WaliKelas::with(['kelas', 'guru'])
            ->where('id_tenaga_pendidik', $user->id_tenaga_pendidik)
            ->where('status_aktif', true)
            ->first();

        abort_if(!$wali && $user->role !== 'operator', 403, 'Anda belum ditetapkan sebagai wali kelas aktif.');

        $kelasId = $wali?->id_kelas;
        $siswa = $kelasId ? SiswaKelas::with('siswa')->where('id_kelas', $kelasId)->where('status_aktif', true)->get() : collect();
        $mapelCount = $kelasId ? GuruMataPelajaran::where('id_kelas', $kelasId)->where('status_aktif', true)->count() : 0;
        $jenisCount = JenisNilai::where('status_aktif', true)->count();
        $expected = $siswa->count() * max(1, $mapelCount) * max(1, $jenisCount);
        $actual = $kelasId ? NilaiSiswa::where('id_kelas', $kelasId)->whereIn('status', ['submitted', 'locked'])->count() : 0;

        return view('wali.dashboard', [
            'wali' => $wali,
            'siswa' => $siswa,
            'absensiBulanIni' => $kelasId ? Absensi::whereHas('siswaKelas', fn ($q) => $q->where('id_kelas', $kelasId))->whereMonth('tanggal', now()->month)->count() : 0,
            'expectedNilai' => $expected,
            'actualNilai' => $actual,
            'nilaiLengkap' => $expected > 0 && $actual >= $expected,
        ]);
    }
}
