<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenagaPendidik extends Model
{
    protected $table = 'tenaga_pendidik';

    protected $fillable = [
        'no_urut',
        'gelar_depan',
        'nama_tanpa_gelar',
        'gelar_belakang',
        'nama_lengkap',
        'kode_guru',
        'tempat_lahir',
        'tanggal_lahir_teks',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'jabatan_tugas',
        'status_kepegawaian',
        'nip_nuptk_pegawai_id',
        'golongan_inpassing',
        'tmt_menjadi_guru_tu',
        'ijazah_terakhir',
        'tahun_lulus',
        'jurusan',
        'bidang_studi_diajarkan',
        'alamat_rumah',
        'status_aktif',
    ];
    public function guruMataPelajaran()
{
    return $this->hasMany(GuruMataPelajaran::class, 'id_tenaga_pendidik');
}

public function nilaiSiswa()
{
    return $this->hasMany(NilaiSiswa::class, 'id_tenaga_pendidik');
}

public function waliKelas()
{
    return $this->hasMany(WaliKelas::class, 'id_tenaga_pendidik');
}
}
