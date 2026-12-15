<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@asetkampus.com'],
            [
                'name' => 'Admin AsetKampus',
                'password' => 'admin123',
                'role' => 'admin',
            ]
        );
    }
}
