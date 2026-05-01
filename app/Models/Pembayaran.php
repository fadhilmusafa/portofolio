<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = ['id_tagihan', 'id_pengguna', 'tanggal_bayar', 'nominal_bayar', 'metode', 'nomor_kwitansi', 'keterangan'];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class, 'id_tagihan');
    }
}
