<?php

namespace App\Models;

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KelasMapel extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function videoMateris()
    {
        return $this->hasMany(VideoMateri::class, 'mapel_id');
    }
     public function ujianSoal()
    {
        return $this->hasMany(UjianSoal::class, 'mapel_id', 'id');
    }
   public function materials()
    {
        return $this->hasMany(Material::class, 'mapel_id');
    }


    
   

    
}
