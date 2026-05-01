<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalPelajaran extends Model
{
    protected $table = 'jadwal_pelajaran';

    protected $fillable = [
        'hari',
        'jam_ke',
        'waktu_mulai',
        'waktu_selesai',
        'id_kelas',
        'id_mata_pelajaran',
        'id_tenaga_pendidik',
        'tahun_ajaran',
        'semester',
        'status_aktif',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mata_pelajaran');
    }

    public function guru()
    {
        return $this->belongsTo(TenagaPendidik::class, 'id_tenaga_pendidik');
    }
}
