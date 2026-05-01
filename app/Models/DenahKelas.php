<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DenahKelas extends Model
{
    protected $table = 'denah_kelas';

    protected $fillable = ['id_kelas', 'id_tenaga_pendidik', 'nama_denah', 'tahun_ajaran', 'semester', 'status_aktif'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function items()
    {
        return $this->hasMany(DenahKelasItem::class, 'id_denah');
    }
}
