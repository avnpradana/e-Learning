<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $guarded = [];

   
    public function siswa(): BelongsToMany
    {
        return $this->belongsToMany(
            Users::class,
            'kelas_siswa', 
            'kelas_id',    
            'user_id'      
        )->withTimestamps();
    }

    
    public function guru()
    {
        return $this->belongsTo(Users::class, 'user_id'); 
    }


    public function pendaftaranKelas(): HasMany
    {
        return $this->hasMany(PendaftaranKelas::class, 'kelas_id');
    }

    public function pengajuanSiswa(): HasMany
    {
        return $this->hasMany(PendaftaranKelas::class, 'kelas_id');
    }

  
    public function materials(): HasMany
    {
        return $this->hasMany(Material::class, 'mapel_id', 'mapel_id');
    }
}
