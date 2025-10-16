<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KelasMapelSeeder extends Seeder
{
    public function run(): void
    {
        // Contoh data dummy untuk 3 mapel
        DB::table('kelas_mapels')->insert([
            [
                'kelas_id'     => 1, // pastikan id ini sesuai dengan data di tabel 'kelas'
                'nama_mapel'   => 'Matematika',
                'deskripsi'    => 'Mempelajari dasar-dasar aritmetika, aljabar, dan geometri.',
                'gambar'       => 'matematika.jpg',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'kelas_id'     => 1,
                'nama_mapel'   => 'Bahasa Indonesia',
                'deskripsi'    => 'Pembelajaran tata bahasa, membaca dan menulis dalam Bahasa Indonesia.',
                'gambar'       => 'bahasa_indonesia.jpg',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'kelas_id'     => 2,
                'nama_mapel'   => 'IPA',
                'deskripsi'    => 'Ilmu Pengetahuan Alam: Fisika, Biologi, dan Kimia dasar.',
                'gambar'       => 'ipa.jpg',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);
    }
}
