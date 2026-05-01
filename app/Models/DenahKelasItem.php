<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DenahKelasItem extends Model
{
    protected $table = 'denah_kelas_items';

    protected $fillable = ['id_denah', 'tipe_item', 'posisi_x', 'posisi_y', 'lebar', 'tinggi', 'rotasi', 'id_siswa', 'label'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }
}
