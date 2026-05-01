<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisTagihan extends Model
{
    protected $table = 'jenis_tagihan';

    protected $fillable = ['nama_tagihan', 'nominal_default', 'keterangan', 'status_aktif'];
}
