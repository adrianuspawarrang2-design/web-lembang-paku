<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = [
        'jenis_layanan',
        'status',
        'nik_pemohon',
        'nama_pemohon',
        'alamat_pemohon',
        'no_hp_pemohon',
        'email_pemohon',
        'waktu_diserahkan',
        'waktu_diproses'
    ];
    

    public function processor()
    {
        return $this->belongsTo(Admin::class, 'processed_by');
    }

    public function details()
    {
        return $this->hasMany(DetailLayanan::class, 'id_layanan');
    }
}
