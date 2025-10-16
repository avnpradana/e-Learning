<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kelas')->insert([
            [
                'nama_kelas' => 'XIRA',
                'deskripsi' => 'Kelas untuk mempelajari dasar-dasar matematika',
                'avatar' => 'avatars/gambar.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nama_kelas' => 'XIRB',
                'deskripsi' => 'Belajar Bahasa Inggris dari dasar hingga mahir',
                'avatar' => 'avatars/gambar.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'nama_kelas' => 'XIRC',
                'deskripsi' => 'Mengenal dasar-dasar sains seperti fisika dan kimia',
                'avatar' => 'avatars/gambar.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
