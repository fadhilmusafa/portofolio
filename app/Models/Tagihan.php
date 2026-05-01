<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    protected $table = 'tagihan';

    protected $fillable = ['id_siswa', 'id_kelas', 'id_jenis_tagihan', 'periode_bulan', 'nominal', 'total_bayar', 'tanggal_tagihan', 'jatuh_tempo', 'status', 'keterangan'];

    protected $casts = [
        'periode_bulan' => 'date',
        'tanggal_tagihan' => 'date',
        'jatuh_tempo' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function jenisTagihan()
    {
        return $this->belongsTo(JenisTagihan::class, 'id_jenis_tagihan');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_tagihan');
    }
}
