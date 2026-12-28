<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'alamat',
        'password',
        'role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

        public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class, 'id_user');
    }

    public function totalPengajuanAktif()
    {
        return $this->pengajuan()
            ->whereIn('status', ['menunggu', 'ditinjau', 'disetujui', 'serah_terima'])
            ->count();
    }

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'id_user');
    }

    public function notifikasiBelumDibaca()
    {
        return $this->notifikasi()->whereNull('dibaca_at')->count();
    }
}
