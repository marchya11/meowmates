<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $table = 'pengajuan';
    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_serah_terima' => 'date',
        'diserahkan_at' => 'datetime',
        'batal_diminta_at' => 'datetime',
    ];

    public const LABEL_STATUS = [
        'menunggu' => 'Menunggu',
        'ditinjau' => 'Ditinjau',
        'disetujui' => 'Disetujui',
        'serah_terima' => 'Menunggu serah terima',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
        'dibatalkan' => 'Dibatalkan',
    ];

    public function kucing()
    {
        return $this->belongsTo(Kucing::class, 'id_kucing');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function kabar()
    {
        return $this->hasMany(KabarKucing::class, 'id_pengajuan')->latest();
    }

    public function getLabelStatusAttribute()
    {
        return self::LABEL_STATUS[$this->status] ?? ucfirst($this->status);
    }

    public function statusBerikutnya()
    {
        switch ($this->status) {
            case 'menunggu':
                return ['ditinjau', 'disetujui', 'ditolak'];
            case 'ditinjau':
                return ['disetujui', 'ditolak'];
            case 'disetujui':
                return ['serah_terima'];
            case 'serah_terima':
                return ['selesai'];
            default:
                return [];
        }
    }

    public function bolehCetakBukti()
    {
        return in_array($this->status, ['serah_terima', 'selesai']);
    }

    public function bisaDibatalkanSetelahDisetujui()
    {
        return in_array($this->status, ['disetujui', 'serah_terima', 'selesai']);
    }

    public function adaPermintaanBatal()
    {
        return $this->batal_diminta_at !== null && $this->status !== 'dibatalkan';
    }
}
