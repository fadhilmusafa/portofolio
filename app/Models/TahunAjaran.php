<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajaran';

    protected $fillable = ['nama', 'tanggal_mulai', 'tanggal_selesai', 'status_aktif'];

    public function semesters()
    {
        return $this->hasMany(SemesterAkademik::class, 'id_tahun_ajaran');
    }
}
