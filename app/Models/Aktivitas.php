<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\JadwalAktivitas;
use Illuminate\Database\Eloquent\Model;

class Aktivitas extends Model
{
    protected $table = 'aktivitas';

    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
        'jenis',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(Admin::class, 'updated_by');
    }

    public function schedules()
    {
        return $this->hasMany(JadwalAktivitas::class, 'id_aktivitas');
    }

    public function getFormattedStartDateAttribute()
    {
        return Carbon::parse($this->tanggal_mulai)->format('d M Y');
    }

    public function getFormattedEndDateAttribute()
    {
        return Carbon::parse($this->tanggal_selesai)->format('d M Y');
    }
}
