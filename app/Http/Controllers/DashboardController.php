<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\TenagaPendidik;
use App\Models\Absensi;
use App\Models\NilaiSiswa;
use App\Models\TenagaKependidikan;
use App\Models\WaliKelas;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;

        $data = [
            'total_siswa' => Siswa::count(),
            'total_kelas' => Kelas::count(),
            'total_guru' => TenagaPendidik::count(),
            'absensi_hari_ini' => Absensi::whereDate('tanggal', date('Y-m-d'))->count(),
            'total_nilai' => NilaiSiswa::count(),
            'total_tendik' => TenagaKependidikan::count(),
            'total_wali_kelas' => WaliKelas::where('status_aktif', true)->count(),
        ];

        if ($role === 'operator') {
            return view('dashboard.operator', compact('data'));
        }

        if ($role === 'guru') {
            return view('dashboard.guru', compact('data'));
        }

        if ($role === 'kepsek') {
            return view('dashboard.kepsek', compact('data'));
        }

        return view('dashboard.default', compact('data'));
    }
}
