<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Maps & Location
            [
                'key' => 'map_iframe',
                'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31741.15!2d112.8!3d-7.85!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd6276bad8e0e0b%3A0xfe3398ef3c1fee54!2sKecamatan%20Tutur%2C%20Pasuruan%2C%20Jawa%20Timur!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid',
                'type' => 'text'
            ],
            [
                'key' => 'map_link',
                'value' => 'https://maps.app.goo.gl/9aPzZ1zB1xXy4t5x9',
                'type' => 'url'
            ],
            [
                'key' => 'struktur_foto',
                'value' => '',
                'type' => 'image'
            ],
            
            // Profil Desa - Stats
            [
                'key' => 'profil_total_jiwa',
                'value' => '± 8.500',
                'type' => 'text'
            ],
            [
                'key' => 'profil_luas_wilayah',
                'value' => '± 3.200 Ha',
                'type' => 'text'
            ],
            [
                'key' => 'profil_jumlah_desa',
                'value' => '12 Desa',
                'type' => 'text'
            ],
            [
                'key' => 'profil_ketinggian',
                'value' => '±1.100 mdpl',
                'type' => 'text'
            ],

            // Profil Desa - Sejarah
            [
                'key' => 'profil_sejarah_foto',
                'value' => '',
                'type' => 'image'
            ],
            [
                'key' => 'profil_sejarah_tahun',
                'value' => 'Tahun 1920',
                'type' => 'text'
            ],
            [
                'key' => 'profil_sejarah_tahun_desc',
                'value' => 'Lebih dari 1 abad melayani warga',
                'type' => 'text'
            ],
            [
                'key' => 'profil_sejarah_title',
                'value' => 'Riwayat & Asal-Usul',
                'type' => 'text'
            ],
            [
                'key' => 'profil_sejarah_subtitle',
                'value' => 'Sejarah Kecamatan Tutur',
                'type' => 'text'
            ],
            [
                'key' => 'profil_sejarah_text1',
                'value' => 'Kecamatan Tutur memiliki riwayat historis panjang yang telah diwariskan secara turun-temurun. Kawasan ini terkenal sebagai daerah agraris subur di lereng Pegunungan Tengger, dengan ketinggian yang menghasilkan iklim sejuk dan tanah yang produktif.',
                'type' => 'text'
            ],
            [
                'key' => 'profil_sejarah_text2',
                'value' => 'Komoditas utama berupa apel, sayuran dataran tinggi, dan susu sapi perah menjadikan Tutur sebagai salah satu kecamatan penyangga ekonomi Kabupaten Pasuruan. Nilai kegotongroyongan tetap dijaga sebagai pilar fondasi kehidupan masyarakat hingga era digital saat ini.',
                'type' => 'text'
            ],
            [
                'key' => 'profil_sejarah_fakta',
                'value' => 'Kec. Tutur merupakan salah satu penghasil apel terbesar di Jawa Timur dan memiliki Kampung Susu yang menjadi destinasi wisata edukatif terkenal.',
                'type' => 'text'
            ],

            // Profil Desa - Budaya
            [
                'key' => 'profil_budaya1_title',
                'value' => 'Gugur Gunung',
                'type' => 'text'
            ],
            [
                'key' => 'profil_budaya1_desc',
                'value' => 'Tradisi gotong royong membersihkan saluran irigasi, merawat fasilitas umum, dan membangun sarana desa secara bersama-sama setiap musim tanam.',
                'type' => 'text'
            ],
            [
                'key' => 'profil_budaya2_title',
                'value' => 'Ritual Sedekah Bumi',
                'type' => 'text'
            ],
            [
                'key' => 'profil_budaya2_desc',
                'value' => 'Upacara adat tahunan sebagai wujud syukur atas hasil panen. Perayaan yang mempererat tali persaudaraan antar warga dan melestarikan warisan leluhur.',
                'type' => 'text'
            ],
            [
                'key' => 'profil_budaya3_title',
                'value' => 'Guyub Rukun',
                'type' => 'text'
            ],
            [
                'key' => 'profil_budaya3_desc',
                'value' => 'Pola kehidupan sosial yang mengutamakan musyawarah mufakat, toleransi, dan mitigasi konflik secara kekeluargaan demi keharmonisan desa.',
                'type' => 'text'
            ],

            // Profil Desa - Potensi
            [
                'key' => 'profil_potensi1_icon',
                'value' => '🍎',
                'type' => 'text'
            ],
            [
                'key' => 'profil_potensi1_title',
                'value' => 'Apel Malang',
                'type' => 'text'
            ],
            [
                'key' => 'profil_potensi1_desc',
                'value' => 'Komoditas utama, dikenal hingga mancanegara',
                'type' => 'text'
            ],
            [
                'key' => 'profil_potensi2_icon',
                'value' => '🥛',
                'type' => 'text'
            ],
            [
                'key' => 'profil_potensi2_title',
                'value' => 'Susu Sapi Perah',
                'type' => 'text'
            ],
            [
                'key' => 'profil_potensi2_desc',
                'value' => 'Kampung Susu sebagai wisata edukatif populer',
                'type' => 'text'
            ],
            [
                'key' => 'profil_potensi3_icon',
                'value' => '🥦',
                'type' => 'text'
            ],
            [
                'key' => 'profil_potensi3_title',
                'value' => 'Sayuran Dataran Tinggi',
                'type' => 'text'
            ],
            [
                'key' => 'profil_potensi3_desc',
                'value' => 'Kubis, wortel, bawang — hasil bumi segar berkualitas',
                'type' => 'text'
            ],
            [
                'key' => 'profil_potensi4_icon',
                'value' => '🌿',
                'type' => 'text'
            ],
            [
                'key' => 'profil_potensi4_title',
                'value' => 'Tanaman Obat & Herbal',
                'type' => 'text'
            ],
            [
                'key' => 'profil_potensi4_desc',
                'value' => 'Rimpang dan toga sebagai potensi UMKM herbal',
                'type' => 'text'
            ],

            // Profil Desa - Batas Wilayah
            [
                'key' => 'profil_batas_utara',
                'value' => 'Kec. Puspo & Tosari',
                'type' => 'text'
            ],
            [
                'key' => 'profil_batas_selatan',
                'value' => 'Kec. Purwodadi',
                'type' => 'text'
            ],
            [
                'key' => 'profil_batas_timur',
                'value' => 'Kec. Lumbang',
                'type' => 'text'
            ],
            [
                'key' => 'profil_batas_barat',
                'value' => 'Kec. Nongkojajar',
                'type' => 'text'
            ],
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'type' => $setting['type']]
            );
        }
    }
}
