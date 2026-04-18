<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@tokobaju.com',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'address' => 'Jakarta',
            'role' => 'admin',
        ]);
    }
}
