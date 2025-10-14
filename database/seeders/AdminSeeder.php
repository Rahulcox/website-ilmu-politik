<?php

namespace Database\Seeders; // ← Tambahkan baris ini

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Lab',
            'email' => 'admin@labpolitik.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }
}
