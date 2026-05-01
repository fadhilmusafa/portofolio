<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Kelas;
use App\Models\NilaiSiswa;
use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\TenagaPendidik;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index', [
            'totalSiswa' => Siswa::count(),
            'totalGuru' => TenagaPendidik::count(),
            'totalKelas' => Kelas::count(),
            'absensiHariIni' => Absensi::whereDate('tanggal', now()->toDateString())->count(),
            'rataNilai' => NilaiSiswa::avg('nilai'),
            'totalTagihan' => Tagihan::sum('nominal'),
            'totalPembayaran' => Pembayaran::sum('nominal_bayar'),
            'tunggakan' => max(0, Tagihan::sum('nominal') - Pembayaran::sum('nominal_bayar')),
        ]);
    }
}
