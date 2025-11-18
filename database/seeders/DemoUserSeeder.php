<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User Demo',
                'password' => bcrypt('password123'),
                'is_admin' => false,
                'is_super_admin' => false,
                'is_active' => true,
            ]
        );
    }
}
