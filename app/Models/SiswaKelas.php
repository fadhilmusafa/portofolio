<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiswaKelas extends Model
{
    protected $table = 'siswa_kelas';

    protected $fillable = [
        'id_siswa',
        'id_kelas',
        'tahun_ajaran',
        'semester',
        'status_aktif',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }
	
	public function absensi()
{
    return $this->hasOne(\App\Models\Absensi::class, 'id_siswa_kelas');
}
}