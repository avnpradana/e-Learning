<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Users;

class UsersSeeder extends Seeder
{
    /**
     * Jalankan seeder.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Utama',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'avatar' => 'avatars/gambar.jpg',
            ],
            [
                'name' => 'Guru Matematika',
                'email' => 'guru@example.com',
                'password' => Hash::make('password'),
                'role' => 'guru',
                'avatar' => 'avatars/gambar.jpg',
            ],
            [
                'name' => 'Siswa Satu',
                'email' => 'siswa@example.com',
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'avatar' => 'avatars/gambar.jpg',
            ],
        ];

        foreach ($users as $user) {
            Users::create($user);
        }
    }
}
