<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubStrukturPemerintahan extends Model
{
    protected $table = 'sub_struktur_pemerintahan';

    protected $fillable = [
        'id_struktur_pemerintahan',
        'jabatan',
        'nama',
        'deskripsi',
        'foto',
        'posisi'
    ];

    public function governmentStructure(): BelongsTo
    {
        return $this->belongsTo(StrukturPemerintahan::class, 'id_struktur_pemerintahan');
    }
}
