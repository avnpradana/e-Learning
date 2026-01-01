<?php

namespace App\Models;

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class KelasMapel extends Model
{
    protected $fillable = [
        'kelas_id',
        'nama_mapel',
        'deskripsi',
        'gambar'
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function videoMateris()
    {
        return $this->hasMany(VideoMateri::class, 'mapel_id');
    }

    public function ujianSoal()
    {
        return $this->hasMany(UjianSoal::class, 'mapel_id');
    }

    public function materials()
    {
        return $this->hasMany(Material::class, 'mapel_id');
    }
    public function pengajuanSiswa()
    {
        return $this->hasMany(PendaftaranKelas::class, 'kelas_id');
    }

}
