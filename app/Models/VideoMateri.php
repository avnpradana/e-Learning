<?php

// app/Models/VideoMateri.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VideoMateri extends Model
{
    use HasFactory;

    protected $guarded = [
       
    ];

   public function kelasMapel()
{
    return $this->belongsTo(KelasMapel::class, 'mapel_id');
}

}
