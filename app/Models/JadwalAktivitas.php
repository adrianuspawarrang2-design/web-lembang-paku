<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalAktivitas extends Model
{
    protected $table = 'jadwal_aktivitas';

    protected $fillable = [
        'id_aktivitas',
        'jadwal',
    ];

    public function activity()
    {
        return $this->belongsTo(Aktivitas::class, 'id_aktivitas');
    }
}
