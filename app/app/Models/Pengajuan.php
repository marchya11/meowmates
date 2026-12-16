<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $table = 'pengajuan';
    protected $guarded = ['id'];

    public function kucing()
    {
        return $this->belongsTo(Kucing::class, 'id_kucing');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}