<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenagaKependidikan extends Model
{
    protected $table = 'tenaga_kependidikan';

    protected $fillable = [
        'no_urut',
        'gelar_depan',
        'nama_tanpa_gelar',
        'gelar_belakang',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir_teks',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'jabatan_tugas',
        'status_kepegawaian',
        'nip_nuptk',
        'golongan_inpassing',
        'tmt_menjadi_guru_tu',
        'ijazah_terakhir',
        'tahun_lulus',
        'jurusan',
        'bidang_studi_diajarkan',
        'alamat_rumah',
        'status_aktif',
    ];
}
