<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanSiswa extends Model
{
    protected $table = 'jawaban_siswa';

    protected $guarded = [
        
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function soalDetail()
    {
        return $this->belongsTo(SoalDetail::class);
    }
    
}
