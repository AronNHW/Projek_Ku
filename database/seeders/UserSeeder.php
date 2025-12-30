<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'usertype' => 'admin',
            'phone' => '081234567890',
            'address' => 'Admin Office',
            'password' => Hash::make('12345678'),
        ]);

        // Regular User
        User::create([
            'name' => 'John User',
            'email' => 'user@gmail.com',
            'usertype' => 'user',
            'phone' => '089876543210',
            'address' => 'User Home',
            'password' => Hash::make('12345678'),
        ]);
    }
}
