<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;   // <-- Pastikan ini ada
use Illuminate\Support\Facades\Hash; // <-- Pastikan ini ada

class AdminUserSeeder extends Seeder
{
    /**
     * Jalankan seed database.
     */
    public function run(): void
    {
        // Perintah ini akan memasukkan data admin
        // dengan password yang di-hash secara OTOMATIS
        DB::table('users')->insert([
            'nama' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('password'), // <-- KUNCINYA DI SINI
            'jabatan' => 'System Admin',
            'role' => 'admin',
            'status' => 'aktif',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}