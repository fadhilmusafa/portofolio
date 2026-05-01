<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiSiswa extends Model
{
    protected $table = 'nilai_siswa';

    protected $fillable = [
        'id_siswa',
        'id_kelas',
        'id_mata_pelajaran',
        'id_jenis_nilai',
        'id_tenaga_pendidik',
        'nilai',
        'tahun_ajaran',
        'semester',
        'keterangan',
        'status',
        'submitted_at',
        'locked_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'locked_at' => 'datetime',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'id_mata_pelajaran');
    }

    public function jenisNilai()
    {
        return $this->belongsTo(JenisNilai::class, 'id_jenis_nilai');
    }

    public function guru()
    {
        return $this->belongsTo(TenagaPendidik::class, 'id_tenaga_pendidik');
    }
}
