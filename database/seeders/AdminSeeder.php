<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@aroma.com'],
            [
                'name' => 'Admin Aroma',
                'password' => 'Admin12345',
                'role' => 'Super Admin',
            ]
        );
    }
}