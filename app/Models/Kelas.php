<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'jurusan',
        'kode_kelas',
        'status_aktif',
    ];
	public function siswaKelasAktif()
{
    return $this->hasMany(\App\Models\SiswaKelas::class, 'id_kelas')
        ->where('status_aktif', true);
}
public function guruMataPelajaran()
{
    return $this->hasMany(GuruMataPelajaran::class, 'id_kelas');
}

public function nilaiSiswa()
{
    return $this->hasMany(NilaiSiswa::class, 'id_kelas');
}

public function jadwalPelajaran()
{
    return $this->hasMany(JadwalPelajaran::class, 'id_kelas');
}

public function waliKelasAktif()
{
    return $this->hasOne(WaliKelas::class, 'id_kelas')->where('status_aktif', true);
}
}
