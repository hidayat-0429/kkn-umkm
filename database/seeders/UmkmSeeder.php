<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Umkm;

class UmkmSeeder extends Seeder
{
    public function run(): void
    {
        Umkm::create([
            'nama_umkm' => 'Keripik Singkong Makmur',
            'pemilik' => 'Pak Budi',
            'kategori' => 'Makanan',
            'deskripsi' => 'Keripik singkong khas desa dengan rasa tradisional.',
            'alamat' => 'Desa Contoh',
            'whatsapp' => '628123456789',
            'foto' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?q=80&w=1200'
        ]);

        Umkm::create([
            'nama_umkm' => 'Kopi Desa',
            'pemilik' => 'Bu Siti',
            'kategori' => 'Minuman',
            'deskripsi' => 'Kopi lokal hasil petani desa.',
            'alamat' => 'Desa Contoh',
            'whatsapp' => '628987654321',
            'foto' => 'https://images.unsplash.com/photo-1514996937319-344454492b37?q=80&w=1200'
        ]);
    }
}