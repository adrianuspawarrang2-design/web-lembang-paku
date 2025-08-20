<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatKematian extends Model
{
    protected $table = 'riwayat_kematian';

    protected $fillable = [
        'id_penduduk',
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
        'tanggal_meninggal',
        'tempat_meninggal',
        'penyebab_kematian',
    ];

    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class, 'id_penduduk');
    }
}
