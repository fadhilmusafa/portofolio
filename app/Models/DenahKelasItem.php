<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DenahKelasItem extends Model
{
    protected $table = 'denah_kelas_items';

    protected $fillable = ['id_denah', 'tipe_item', 'posisi_x', 'posisi_y', 'lebar', 'tinggi', 'rotasi', 'id_siswa', 'id_siswa_2', 'label'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function siswaKedua()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa_2');
    }
}
