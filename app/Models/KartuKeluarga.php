<?php

namespace App\Models;

use App\Models\Masyarakat;
use Illuminate\Database\Eloquent\Model;

class KartuKeluarga extends Model
{
 
    protected $table = 'kartu_keluarga';
    protected $fillable = ['nomor_kartu_keluarga', 'alamat'];

    public function residents()
    {
        return $this->hasMany(Penduduk::class, 'id_kartu_keluarga');
    }


}
