<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    protected $table = 'penduduk';

    protected $fillable = [
        'id_admin',
        'id_kartu_keluarga',
        'nama_lengkap',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'status_hubungan',
        'agama',
        'pendidikan',
        'pekerjaan',
        'nama_lengkap_ayah',
        'nama_lengkap_ibu',
    ];

    public function household()
    {
        return $this->belongsTo(KartuKeluarga::class, 'id_kartu_keluarga');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }

    public function movements()
    {
        return $this->hasMany(PindahPenduduk::class, 'id_penduduk');
    }

    public function death()
    {
        return $this->hasOne(RiwayatKematian::class, 'id_penduduk');
    }
}
