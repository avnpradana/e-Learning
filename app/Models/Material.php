<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
     protected $guarded = [];
      public function mapel()
    {
        return $this->belongsTo(KelasMapel::class, 'mapel_id');
    }
     
}
