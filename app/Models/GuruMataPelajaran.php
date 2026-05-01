<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuruMataPelajaran extends Model
{
    protected $table = 'guru_mata_pelajaran';

    protected $fillable = [
        'id_tenaga_pendidik',
        'id_mata_pelajaran',
        'id_kelas',
        'tahun_ajaran',
        'semester',
        'status_aktif',
    ];

    public function guru()
    {
        return $this->belongsTo(TenagaPendidik::class, 'id_tenaga_pendidik');
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mata_pelajaran');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }
}