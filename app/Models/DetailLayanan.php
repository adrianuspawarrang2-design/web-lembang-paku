<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailLayanan extends Model
{
    protected $table = 'detail_layanan';

    protected $fillable = [
        'id_layanan',
        'kata_kunci',
        'nilai',
    ];

    public function service()
    {
        return $this->belongsTo(Layanan::class, 'id_layanan');
    }
}
