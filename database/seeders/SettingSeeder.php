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
                'value' => '', // Empty by default until uploaded
                'type' => 'image'
            ]
        ];

        foreach ($settings as $setting) {
            \App\Models\Setting::updateOrCreate(
                ['key' => $setting['key']],
                ['value' => $setting['value'], 'type' => $setting['type']]
            );
        }
    }
}
