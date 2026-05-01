<?php

namespace App\Http\Controllers;

use App\Exports\AbsensiRaportExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AbsensiExport;
use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\SiswaKelas;
use App\Models\Absensi;

class AbsensiController extends Controller
{
    public function exportRaport(Request $request)
{
    return Excel::download(
        new AbsensiRaportExport(
            $request->id_kelas,
            $request->bulan,
            $request->tahun
        ),
        'raport-absensi.xlsx'
    );
}

    public function pilihKelas()
    {
        $kelas = Kelas::withCount(['siswaKelasAktif'])
            ->orderBy('nama_kelas')
            ->get();

        return view('absensi.pilih_kelas', compact('kelas'));
    }

    public function form(Request $request, $id_kelas)
    {
        $tanggal = $request->tanggal ?? date('Y-m-d');

        $kelas = Kelas::findOrFail($id_kelas);

        $data = SiswaKelas::with(['siswa', 'absensi' => function ($q) use ($tanggal) {
                $q->where('tanggal', $tanggal);
            }])
            ->where('id_kelas', $id_kelas)
            ->where('status_aktif', true)
            ->get();

        return view('absensi.form', compact('data', 'kelas', 'id_kelas', 'tanggal'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'tanggal' => ['required', 'date'],
            'id_kelas' => ['required'],
            'absensi' => ['required', 'array'],
        ]);

        foreach ($request->absensi as $id_siswa_kelas => $status) {
            Absensi::updateOrCreate(
                [
                    'id_siswa_kelas' => $id_siswa_kelas,
                    'tanggal' => $request->tanggal,
                ],
                [
                    'status' => $status,
                    'keterangan' => $request->keterangan[$id_siswa_kelas] ?? null,
                ]
            );
        }

        return redirect()
            ->route('absensi.form', [
                'id_kelas' => $request->id_kelas,
                'tanggal' => $request->tanggal,
            ])
            ->with('success', 'Absensi berhasil disimpan / diperbarui.');
    }
	public function rekap(Request $request)
{
    $tanggal = $request->tanggal ?? date('Y-m-d');
    $id_kelas = $request->id_kelas;

    $kelasList = Kelas::orderBy('nama_kelas')->get();

    $query = Absensi::with(['siswaKelas.siswa', 'siswaKelas.kelas'])
        ->where('tanggal', $tanggal);

    if ($id_kelas) {
        $query->whereHas('siswaKelas', function ($q) use ($id_kelas) {
            $q->where('id_kelas', $id_kelas);
        });
    }

    $data = $query->get();

    $summary = [
        'hadir' => $data->where('status', 'hadir')->count(),
        'izin' => $data->where('status', 'izin')->count(),
        'sakit' => $data->where('status', 'sakit')->count(),
        'alpha' => $data->where('status', 'alpha')->count(),
    ];

    return view('absensi.rekap', compact(
        'data',
        'summary',
        'kelasList',
        'tanggal',
        'id_kelas'
    ));
}
public function rekapSiswa($id_siswa)
{
    $data = Absensi::with(['siswaKelas.kelas'])
        ->whereHas('siswaKelas', function ($q) use ($id_siswa) {
            $q->where('id_siswa', $id_siswa);
        })
        ->orderBy('tanggal', 'desc')
        ->get();

    $total = $data->count();

    $hadir = $data->where('status', 'hadir')->count();

    $persen = $total > 0 ? round(($hadir / $total) * 100, 2) : 0;

    return view('absensi.rekap_siswa', compact(
        'data',
        'total',
        'hadir',
        'persen'
    ));
}
public function export(Request $request)
{
    $tanggal = $request->tanggal;
    $id_kelas = $request->id_kelas;

    $namaFile = 'rekap-absensi-' . ($tanggal ?? date('Y-m-d')) . '.xlsx';

    return Excel::download(new AbsensiExport($tanggal, $id_kelas), $namaFile);
}
public function dashboard(Request $request)
{
    $tanggal = $request->tanggal ?? date('Y-m-d');

    $data = Absensi::where('tanggal', $tanggal)->get();

    $summary = [
        'hadir' => $data->where('status', 'hadir')->count(),
        'izin' => $data->where('status', 'izin')->count(),
        'sakit' => $data->where('status', 'sakit')->count(),
        'alpha' => $data->where('status', 'alpha')->count(),
    ];

    return view('absensi.dashboard', compact('summary', 'tanggal'));
}
}