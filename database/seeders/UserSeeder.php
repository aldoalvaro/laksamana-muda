<?php

// ============================================
// 1. UserSeeder.php
// Path: database/seeders/UserSeeder.php
// ============================================

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Owner Laksamana',
                'email' => 'owner@laksamanamuda.com',
                'password' => Hash::make('password123'),
                'role' => 'owner',
            ],
            [
                'name' => 'Admin Cafe',
                'email' => 'admin@laksamanamuda.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ],
       

        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
