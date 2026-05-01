<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisNilai extends Model
{
    protected $table = 'jenis_nilai';

    protected $fillable = [
        'nama_jenis',
        'bobot',
        'status_aktif',
    ];

    public function nilaiSiswa()
    {
        return $this->hasMany(NilaiSiswa::class, 'id_jenis_nilai');
    }
}