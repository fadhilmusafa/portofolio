<?php

namespace App\Http\Controllers;

use App\Models\TenagaPendidik;
use Illuminate\Http\Request;

class TenagaPendidikController extends Controller
{
public function index(Request $request)
{
    $query = TenagaPendidik::query();

    if ($request->filled('search')) {
        $query->where(function ($q) use ($request) {
            $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                ->orWhere('kode_guru', 'like', '%' . $request->search . '%')
                ->orWhere('jabatan_tugas', 'like', '%' . $request->search . '%')
                ->orWhere('bidang_studi_diajarkan', 'like', '%' . $request->search . '%');
        });
    }

    $data = $query
        ->orderBy('nama_lengkap', 'asc')
        ->paginate(10)
        ->withQueryString();

    return view('tenaga_pendidik.index', compact('data'));
}

public function create()
{
    return view('tenaga_pendidik.create');
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_urut' => ['nullable', 'integer'],
            'gelar_depan' => ['nullable', 'string', 'max:100'],
            'nama_tanpa_gelar' => ['required', 'string', 'max:255'],
            'gelar_belakang' => ['nullable', 'string', 'max:100'],
            'kode_guru' => ['nullable', 'string', 'max:50'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir_teks' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'agama' => ['nullable', 'string', 'max:50'],
            'jabatan_tugas' => ['nullable', 'string', 'max:255'],
            'status_kepegawaian' => ['nullable', 'string', 'max:100'],
            'nip_nuptk_pegawai_id' => ['nullable', 'string', 'max:100'],
            'golongan_inpassing' => ['nullable', 'string', 'max:100'],
            'tmt_menjadi_guru_tu' => ['nullable', 'string', 'max:100'],
            'ijazah_terakhir' => ['nullable', 'string', 'max:100'],
            'tahun_lulus' => ['nullable', 'integer'],
            'jurusan' => ['nullable', 'string'],
            'bidang_studi_diajarkan' => ['nullable', 'string'],
            'alamat_rumah' => ['nullable', 'string'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $validated['status_aktif'] = $request->has('status_aktif');

        $validated['nama_lengkap'] = $this->buatNamaLengkap(
            $validated['gelar_depan'] ?? null,
            $validated['nama_tanpa_gelar'],
            $validated['gelar_belakang'] ?? null
        );

        TenagaPendidik::create($validated);

        return redirect()
            ->route('tenaga-pendidik.index')
            ->with('success', 'Data tenaga pendidik berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $guru = TenagaPendidik::findOrFail($id);

        return view('tenaga_pendidik.show', compact('guru'));
    }

    public function edit(string $id)
    {
        $guru = TenagaPendidik::findOrFail($id);

        return view('tenaga_pendidik.edit', compact('guru'));
    }

    public function update(Request $request, string $id)
    {
        $guru = TenagaPendidik::findOrFail($id);

        $validated = $request->validate([
            'no_urut' => ['nullable', 'integer'],
            'gelar_depan' => ['nullable', 'string', 'max:100'],
            'nama_tanpa_gelar' => ['required', 'string', 'max:255'],
            'gelar_belakang' => ['nullable', 'string', 'max:100'],
            'kode_guru' => ['nullable', 'string', 'max:50'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir_teks' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'agama' => ['nullable', 'string', 'max:50'],
            'jabatan_tugas' => ['nullable', 'string', 'max:255'],
            'status_kepegawaian' => ['nullable', 'string', 'max:100'],
            'nip_nuptk_pegawai_id' => ['nullable', 'string', 'max:100'],
            'golongan_inpassing' => ['nullable', 'string', 'max:100'],
            'tmt_menjadi_guru_tu' => ['nullable', 'string', 'max:100'],
            'ijazah_terakhir' => ['nullable', 'string', 'max:100'],
            'tahun_lulus' => ['nullable', 'integer'],
            'jurusan' => ['nullable', 'string'],
            'bidang_studi_diajarkan' => ['nullable', 'string'],
            'alamat_rumah' => ['nullable', 'string'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $validated['status_aktif'] = $request->has('status_aktif');

        $validated['nama_lengkap'] = $this->buatNamaLengkap(
            $validated['gelar_depan'] ?? null,
            $validated['nama_tanpa_gelar'],
            $validated['gelar_belakang'] ?? null
        );

        $guru->update($validated);

        return redirect()
            ->route('tenaga-pendidik.index')
            ->with('success', 'Data tenaga pendidik berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $guru = TenagaPendidik::findOrFail($id);
        $guru->delete();

        return redirect()
            ->route('tenaga-pendidik.index')
            ->with('success', 'Data tenaga pendidik berhasil dihapus.');
    }

    private function buatNamaLengkap(?string $gelarDepan, string $namaTanpaGelar, ?string $gelarBelakang): string
    {
        $nama = trim($namaTanpaGelar);

        if (!empty($gelarDepan)) {
            $nama = trim($gelarDepan) . ' ' . $nama;
        }

        if (!empty($gelarBelakang)) {
            $nama = $nama . ', ' . trim($gelarBelakang);
        }

        return $nama;
    }
}