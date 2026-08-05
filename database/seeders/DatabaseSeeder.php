<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat akun admin default.
        // Ganti email & password ini sesuai kebutuhanmu sebelum deploy!
        User::factory()->create([
            'name' => 'Admin Desa',
            'email' => 'admin@desa-tutur.id',
            'role' => 'admin',
        ]);
    }
}
