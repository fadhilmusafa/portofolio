<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
		'rombel',
        'nis',
        'nisn',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat',
        'nama_ayah',
        'nama_ibu',
        'no_hp_orang_tua',
        'status_aktif',
    ];
    public function nilaiSiswa()
{
    return $this->hasMany(NilaiSiswa::class, 'id_siswa');
}

public function kelasAktif()
{
    return $this->hasOne(SiswaKelas::class, 'id_siswa')->where('status_aktif', true);
}

public function riwayatKelas()
{
    return $this->hasMany(SiswaKelas::class, 'id_siswa');
}
}
