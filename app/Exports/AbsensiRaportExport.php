<?php

namespace App\Exports;

use App\Models\SiswaKelas;
use App\Models\Absensi;
use Maatwebsite\Excel\Concerns\FromView;
use Illuminate\Contracts\View\View;

class AbsensiRaportExport implements FromView
{
    protected $id_kelas;
    protected $bulan;
    protected $tahun;

    public function __construct($id_kelas, $bulan, $tahun)
    {
        $this->id_kelas = $id_kelas;
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }

    public function view(): View
    {
        $siswa = SiswaKelas::with('siswa')
            ->where('id_kelas', $this->id_kelas)
            ->get();

        $rekap = [];

        foreach ($siswa as $item) {

            $absen = Absensi::where('id_siswa_kelas', $item->id)
                ->whereMonth('tanggal', $this->bulan)
                ->whereYear('tanggal', $this->tahun)
                ->get();

            $rekap[] = [
                'nama' => $item->siswa->nama_lengkap,
                'hadir' => $absen->where('status', 'hadir')->count(),
                'izin' => $absen->where('status', 'izin')->count(),
                'sakit' => $absen->where('status', 'sakit')->count(),
                'alpha' => $absen->where('status', 'alpha')->count(),
            ];
        }

        return view('exports.absensi_raport', [
            'data' => $rekap,
            'bulan' => $this->bulan,
            'tahun' => $this->tahun
        ]);
    }
}