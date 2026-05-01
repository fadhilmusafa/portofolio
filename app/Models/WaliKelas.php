<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaliKelas extends Model
{
    protected $table = 'wali_kelas';

    protected $fillable = [
        'id_tenaga_pendidik',
        'id_kelas',
        'tahun_ajaran',
        'semester',
        'tanggal_mulai',
        'tanggal_selesai',
        'status_aktif',
    ];

    public function guru()
    {
        return $this->belongsTo(TenagaPendidik::class, 'id_tenaga_pendidik');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }
}
