<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatPenduduk extends Model
{
    use HasFactory;

    protected $table = 'riwayat_penduduk';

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
        'tanggal_pindah',
        'alamat_baru',
        'alasan_pindah',
    ];
}
