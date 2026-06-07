<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AparaturSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $aparaturs = [
            ['nama' => 'H. Sudirman, S.Sos', 'jabatan' => 'Kepala Desa', 'level' => 1],
            ['nama' => 'Rini Astuti, S.Kom', 'jabatan' => 'Sekretaris Desa', 'level' => 2],
            ['nama' => 'Ahmad Fauzi', 'jabatan' => 'Bendahara Desa', 'level' => 2],
            ['nama' => 'Budi Santoso', 'jabatan' => 'Kasi Pemerintahan', 'level' => 3],
            ['nama' => 'Siti Aminah', 'jabatan' => 'Kasi Kesejahteraan', 'level' => 3],
            ['nama' => 'Wahyu Pratama', 'jabatan' => 'Kaur Umum', 'level' => 3],
            ['nama' => 'Dewi Lestari', 'jabatan' => 'Kaur Keuangan', 'level' => 3],
        ];

        foreach ($aparaturs as $aparatur) {
            \App\Models\Aparatur::create($aparatur);
        }
    }
}
