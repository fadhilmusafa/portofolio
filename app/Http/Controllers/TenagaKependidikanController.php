<?php

namespace App\Http\Controllers;

use App\Models\TenagaKependidikan;
use Illuminate\Http\Request;

class TenagaKependidikanController extends Controller
{
    public function index(Request $request)
    {
        $query = TenagaKependidikan::query()
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                    ->orWhere('jabatan_tugas', 'like', '%' . $request->search . '%')
                    ->orWhere('nip_nuptk', 'like', '%' . $request->search . '%');
            });

        return view('tenaga_kependidikan.index', [
            'data' => $query->orderBy('nama_lengkap')->paginate(10)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('tenaga_kependidikan.create');
    }

    public function store(Request $request)
    {
        TenagaKependidikan::create($this->validated($request));

        return redirect()->route('tenaga-kependidikan.index')->with('success', 'Data tenaga kependidikan berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        return view('tenaga_kependidikan.edit', ['pegawai' => TenagaKependidikan::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        TenagaKependidikan::findOrFail($id)->update($this->validated($request));

        return redirect()->route('tenaga-kependidikan.index')->with('success', 'Data tenaga kependidikan berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        TenagaKependidikan::findOrFail($id)->delete();

        return redirect()->route('tenaga-kependidikan.index')->with('success', 'Data tenaga kependidikan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'no_urut' => ['nullable', 'integer'],
            'gelar_depan' => ['nullable', 'string', 'max:100'],
            'nama_tanpa_gelar' => ['required', 'string', 'max:255'],
            'gelar_belakang' => ['nullable', 'string', 'max:100'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir_teks' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'agama' => ['nullable', 'string', 'max:50'],
            'jabatan_tugas' => ['nullable', 'string', 'max:255'],
            'status_kepegawaian' => ['nullable', 'string', 'max:100'],
            'nip_nuptk' => ['nullable', 'string', 'max:100'],
            'golongan_inpassing' => ['nullable', 'string', 'max:100'],
            'tmt_menjadi_guru_tu' => ['nullable', 'string', 'max:100'],
            'ijazah_terakhir' => ['nullable', 'string', 'max:100'],
            'tahun_lulus' => ['nullable', 'integer'],
            'jurusan' => ['nullable', 'string'],
            'bidang_studi_diajarkan' => ['nullable', 'string'],
            'alamat_rumah' => ['nullable', 'string'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $nama = trim($validated['nama_tanpa_gelar']);
        if (!empty($validated['gelar_depan'])) {
            $nama = trim($validated['gelar_depan']) . ' ' . $nama;
        }
        if (!empty($validated['gelar_belakang'])) {
            $nama .= ', ' . trim($validated['gelar_belakang']);
        }

        $validated['nama_lengkap'] = $nama;
        $validated['status_aktif'] = $request->has('status_aktif');

        return $validated;
    }
}
