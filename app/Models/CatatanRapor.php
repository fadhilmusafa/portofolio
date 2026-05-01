<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanRapor extends Model
{
    protected $table = 'catatan_rapor';

    protected $fillable = ['id_rapor', 'id_tenaga_pendidik', 'catatan'];
}
