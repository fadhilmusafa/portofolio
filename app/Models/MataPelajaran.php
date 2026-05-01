<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MataPelajaran extends Model
{
    protected $table = 'mata_pelajaran';

    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'kelompok',
        'status_aktif',
    ];

    public function guruMataPelajaran()
    {
        return $this->hasMany(GuruMataPelajaran::class, 'id_mata_pelajaran');
    }

    public function nilaiSiswa()
    {
        return $this->hasMany(NilaiSiswa::class, 'id_mata_pelajaran');
    }
}