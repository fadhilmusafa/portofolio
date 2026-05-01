<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory;
    use Notifiable;

    protected $table = 'pengguna';

    protected $fillable = [
        'id_tenaga_pendidik',
        'nama_pengguna',
        'name',
        'nama_lengkap',
        'email',
        'email_verified_at',
        'password',
        'kata_sandi',
        'status_aktif',
        'terakhir_login',
        'role',
    ];

    protected $hidden = [
        'kata_sandi',
        'remember_token',
    ];

    public const CREATED_AT = 'created_at';
    public const UPDATED_AT = 'updated_at';

    public function getAuthPassword()
    {
        return $this->kata_sandi;
    }

    public function getNameAttribute(): ?string
    {
        return $this->nama_lengkap;
    }

    public function setNameAttribute(?string $value): void
    {
        $this->attributes['nama_lengkap'] = $value;
    }

    public function getPasswordAttribute(): ?string
    {
        return $this->kata_sandi;
    }

    public function setPasswordAttribute(?string $value): void
    {
        $this->attributes['kata_sandi'] = $value;
    }
    public function tenagaPendidik()
{
    return $this->belongsTo(\App\Models\TenagaPendidik::class, 'id_tenaga_pendidik');
}
}
