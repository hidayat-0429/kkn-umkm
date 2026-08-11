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
        // 1. Buat akun admin default.
        // Ganti email & password ini sesuai kebutuhanmu sebelum deploy!
        User::factory()->create([
            'name' => 'Admin Desa',
            'email' => 'admin@desa-tutur.id',
            'role' => 'admin',
        ]);

        // 2. Jalankan Seeder Pengaturan & Peta
        $this->call(SettingSeeder::class);

        // 3. Jalankan Seeder Perangkat Desa (Aparatur)
        $this->call(AparaturSeeder::class);

        // 4. Jalankan Seeder Dummy Data (UMKM, Wisata, Berita)
        $this->call(DummyDataSeeder::class);
    }
}
