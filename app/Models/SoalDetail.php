<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoalDetail extends Model
{
    protected $table = 'soal_detail';

    protected $guarded = [
    ];

    public function ujianSoal()
    {
        return $this->belongsTo(UjianSoal::class, 'ujian_soal_id');
    }
    public function jawabanSiswa()
    {
        return $this->hasMany(JawabanSiswa::class, 'soal_detail_id');
    }

}
