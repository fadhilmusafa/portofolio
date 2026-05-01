<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SemesterAkademik extends Model
{
    protected $table = 'semester_akademik';

    protected $fillable = ['id_tahun_ajaran', 'nama', 'tanggal_mulai', 'tanggal_selesai', 'status_aktif'];

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'id_tahun_ajaran');
    }
}
