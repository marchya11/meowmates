<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $guarded = ['id'];

    protected $casts = [
        'dibaca_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public static function kirim($idUser, $judul, $isi, $tautan = null)
    {
        if ($tautan && preg_match('#^https?://#i', $tautan)) {
            $tautan = parse_url($tautan, PHP_URL_PATH);
        }

        return static::create([
            'id_user' => $idUser,
            'judul' => $judul,
            'isi' => $isi,
            'tautan' => $tautan,
        ]);
    }

    public static function kirimKeAdmin($judul, $isi, $tautan = null)
    {
        foreach (User::where('role_id', 1)->pluck('id') as $idAdmin) {
            static::kirim($idAdmin, $judul, $isi, $tautan);
        }
    }
}
