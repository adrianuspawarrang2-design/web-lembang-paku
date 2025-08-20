<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StrukturPemerintahan extends Model
{
    protected $table = 'struktur_pemerintahan';

    protected $fillable = [
        'jabatan',
        'nama',
        'deskripsi',
        'foto',
        'posisi',
    ];

    public function subStructures(): HasMany
    {
        return $this->hasMany(SubStrukturPemerintahan::class, 'id_struktur_pemerintahan');
    }
}
