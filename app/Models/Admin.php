<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guard = 'admin';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi ke tabel kartu_keluarga (households)
    public function households()
    {
        return $this->hasMany(KartuKeluarga::class, 'admin_id');
    }

    // Relasi ke penduduk dengan foreign key: id_admin
    public function residents()
    {
        return $this->hasMany(Penduduk::class, 'id_admin'); // pastikan nama kolom ini sesuai DB
    }

    // Relasi ke profil desa yang dibuat
    public function createdVillageProfiles()
    {
        return $this->hasMany(ProfilDesa::class, 'created_by');
    }

    // Relasi ke profil desa yang diperbarui
    public function updatedVillageProfiles()
    {
        return $this->hasMany(ProfilDesa::class, 'updated_by');
    }

    // Relasi ke aktivitas yang dibuat
    public function createdActivities()
    {
        return $this->hasMany(Aktivitas::class, 'created_by');
    }

    // Relasi ke aktivitas yang diperbarui
    public function updatedActivities()
    {
        return $this->hasMany(Aktivitas::class, 'updated_by');
    }

    // Relasi ke layanan yang diproses
    public function processedServices()
    {
        return $this->hasMany(Layanan::class, 'processed_by');
    }
}
