<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KabarKucing extends Model
{
    protected $table = 'kabar_kucing';
    protected $guarded = ['id'];

    protected $casts = [
        'dibalas_at' => 'datetime',
    ];

    public const LABEL_KONDISI = [
        'sehat' => 'Sehat',
        'kurang_sehat' => 'Kurang sehat',
        'sakit' => 'Sakit',
    ];

    public function getLabelKondisiAttribute()
    {
        return self::LABEL_KONDISI[$this->kondisi] ?? ucfirst($this->kondisi);
    }

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class, 'id_pengajuan');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function kucing()
    {
        return $this->belongsTo(Kucing::class, 'id_kucing');
    }
}
