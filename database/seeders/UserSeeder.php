<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = [
            'name' => 'Administrator',
            'email' => 'admin@coolbreeze.com',
            'password' => Hash::make('admin123'),
            'phone' => '081234567890',
            'address' => 'Yogyakarta',
            'role' => 'admin',
        ];

        User::updateOrCreate(
            [
                'email' => $admin['email'],
            ],
            $admin
        );
    }
}