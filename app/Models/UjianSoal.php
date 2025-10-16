<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UjianSoal extends Model
{
    protected $table = 'ujian_soal';

    protected $guarded = [
        
    ];

   public function soaldetail()
{
    return $this->hasMany(SoalDetail::class, 'ujian_id');
}

    public function soalDetails()
    {
        return $this->hasMany(SoalDetail::class, 'ujian_id');
    }
    public function jawabanSiswa()
{
    return $this->hasMany(JawabanSiswa::class, 'ujian_id');
}



}
