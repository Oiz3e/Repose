<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin; // <-- PENTING: Import model Admin
use Illuminate\Support\Facades\Hash; // <-- PENTING: Import Hash untuk enkripsi

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'name' => 'Username',
            'username' => 'admin', // Ini untuk login
            'email' => 'admin@repose.com',
            'password' => Hash::make('password') // Ganti 'password' dengan password aman Anda
        ]);
    }
}