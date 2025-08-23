<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KartuKeluarga extends Model
{
    protected $table = 'kartu_keluarga';

    protected $fillable = [
        'id_admin',
        'nomor_kartu_keluarga',
        'alamat',
    ];

    public function residents()
    {
        return $this->hasMany(Penduduk::class, 'id_kartu_keluarga');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }
}
