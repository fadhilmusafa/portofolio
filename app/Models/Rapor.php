<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rapor extends Model
{
    protected $table = 'rapor';

    protected $fillable = ['id_siswa', 'id_kelas', 'tahun_ajaran', 'semester', 'status', 'verified_at', 'approved_at', 'finalized_at'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function catatan()
    {
        return $this->hasOne(CatatanRapor::class, 'id_rapor');
    }
}
