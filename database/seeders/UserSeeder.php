<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Budi Hartono',
                'email' => 'budi.hartono@smkn1.sch.id',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => true,
                'bio' => 'Administrator utama sistem galeri sekolah',
                'created_at' => now()->subDays(280),
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti.aminah@smkn1.sch.id',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => true,
                'bio' => 'Administrator media dan konten',
                'created_at' => now()->subDays(275),
            ],
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@smkn1.sch.id',
                'password' => Hash::make('password123'),
                'role' => 'guest',
                'status' => true,
                'bio' => 'Pengajar dan dokumenter kegiatan sekolah',
                'created_at' => now()->subDays(260),
            ],
            [
                'name' => 'Dewi Kusuma',
                'email' => 'dewi.kusuma@smkn1.sch.id',
                'password' => Hash::make('password123'),
                'role' => 'guest',
                'status' => true,
                'bio' => 'Pengguna aktif galeri sekolah',
                'created_at' => now()->subDays(255),
            ],
            [
                'name' => 'Rudi Santoso',
                'email' => 'rudi.santoso@smkn1.sch.id',
                'password' => Hash::make('password123'),
                'role' => 'guest',
                'status' => false,
                'bio' => 'Alumni yang tidak aktif lagi',
                'created_at' => now()->subDays(250),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
