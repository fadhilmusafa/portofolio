<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_logs';

    protected $fillable = [
        'id_pengguna',
        'nama_user',
        'role',
        'aksi',
        'modul',
        'data_id',
        'nilai_sebelum',
        'nilai_sesudah',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'nilai_sebelum' => 'array',
        'nilai_sesudah' => 'array',
    ];

    public static function catat(string $aksi, string $modul, ?string $dataId = null, ?array $before = null, ?array $after = null): void
    {
        $user = auth()->user();

        static::create([
            'id_pengguna' => $user?->id,
            'nama_user' => $user?->nama_pengguna,
            'role' => $user?->role,
            'aksi' => $aksi,
            'modul' => $modul,
            'data_id' => $dataId,
            'nilai_sebelum' => $before,
            'nilai_sesudah' => $after,
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
        ]);
    }
}
