<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $guarded = [];

    /**
     * Relasi ke model User: satu kelas memiliki banyak user.
     */
    public function users(): HasMany
    {
        return $this->hasMany(Users::class, 'id'); // Pastikan ini konsisten
    }
    public function videoMateris()
    {
        return $this->hasMany(VideoMateri::class);
    }
     public function pendaftaranKelas()
    {
        return $this->hasMany(PendaftaranKelas::class, 'kelas_id');
    }
    
    public function waliKelas()
        {
            return $this->belongsTo(User::class, 'wali_kelas_id');
        }

     public function materials()
    {
        return $this->hasMany(Material::class, 'mapel_id', 'mapel_id');
    }



}
