<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensi';

    protected $fillable = [
        'id_siswa_kelas',
        'tanggal',
        'status',
        'keterangan',
    ];

    public function siswaKelas()
    {
        return $this->belongsTo(SiswaKelas::class, 'id_siswa_kelas')
            ->with(['siswa', 'kelas']);
    }
}
