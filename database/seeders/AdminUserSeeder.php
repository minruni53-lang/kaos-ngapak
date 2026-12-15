<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ngapak.test'],
            [
                'name' => 'Admin Ngapak',
                'password' => 'password123', // otomatis di-hash jika User model pakai cast 'hashed'
                'role' => 'admin',
            ]
        );
    }
}