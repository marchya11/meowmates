<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kucing extends Model
{
    protected $table = 'kucing';
    protected $guarded = ['id'];

    public const LABEL_STATUS = [
        'siap' => 'Siap diadopsi',
        'dipesan' => 'Dipesan',
        'diadopsi' => 'Sudah diadopsi',
    ];

    public const LABEL_KONDISI = [
        'sehat' => 'Sehat',
        'pemeriksaan' => 'Dalam pemeriksaan',
    ];

    public function getLabelStatusAttribute()
    {
        return self::LABEL_STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function getLabelKondisiAttribute()
    {
        return self::LABEL_KONDISI[$this->kondisi ?: 'sehat'] ?? ucfirst($this->kondisi);
    }

    public function dalamPemeriksaan()
    {
        return $this->kondisi === 'pemeriksaan';
    }
}
