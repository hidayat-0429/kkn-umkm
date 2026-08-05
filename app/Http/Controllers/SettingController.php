<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'map_iframe' => 'nullable|string',
            'map_link' => 'nullable|url',
            'profil_total_jiwa' => 'nullable|string|max:100',
            'profil_luas_wilayah' => 'nullable|string|max:100',
            'profil_jumlah_desa' => 'nullable|string|max:100',
            'profil_ketinggian' => 'nullable|string|max:100',
            'profil_sejarah_title' => 'nullable|string|max:255',
            'profil_sejarah_subtitle' => 'nullable|string|max:255',
            'profil_sejarah_text1' => 'nullable|string',
            'profil_sejarah_text2' => 'nullable|string',
            'profil_sejarah_fakta' => 'nullable|string',
            'profil_sejarah_tahun' => 'nullable|string|max:100',
            'profil_sejarah_tahun_desc' => 'nullable|string|max:255',
            'profil_sejarah_gambar' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'profil_budaya1_title' => 'nullable|string|max:255',
            'profil_budaya1_desc' => 'nullable|string',
            'profil_budaya2_title' => 'nullable|string|max:255',
            'profil_budaya2_desc' => 'nullable|string',
            'profil_budaya3_title' => 'nullable|string|max:255',
            'profil_budaya3_desc' => 'nullable|string',
            'profil_potensi1_icon' => 'nullable|string|max:50',
            'profil_potensi1_title' => 'nullable|string|max:255',
            'profil_potensi1_desc' => 'nullable|string',
            'profil_potensi2_icon' => 'nullable|string|max:50',
            'profil_potensi2_title' => 'nullable|string|max:255',
            'profil_potensi2_desc' => 'nullable|string',
            'profil_potensi3_icon' => 'nullable|string|max:50',
            'profil_potensi3_title' => 'nullable|string|max:255',
            'profil_potensi3_desc' => 'nullable|string',
            'profil_potensi4_icon' => 'nullable|string|max:50',
            'profil_potensi4_title' => 'nullable|string|max:255',
            'profil_potensi4_desc' => 'nullable|string',
            'profil_batas_utara' => 'nullable|string|max:255',
            'profil_batas_selatan' => 'nullable|string|max:255',
            'profil_batas_timur' => 'nullable|string|max:255',
            'profil_batas_barat' => 'nullable|string|max:255',
        ]);

        $textFields = [
            'map_iframe', 'profil_total_jiwa', 'profil_luas_wilayah', 'profil_jumlah_desa', 
            'profil_ketinggian', 'profil_sejarah_title', 'profil_sejarah_subtitle', 
            'profil_sejarah_text1', 'profil_sejarah_text2', 'profil_sejarah_fakta', 
            'profil_sejarah_tahun', 'profil_sejarah_tahun_desc',
            'profil_budaya1_title', 'profil_budaya1_desc',
            'profil_budaya2_title', 'profil_budaya2_desc',
            'profil_budaya3_title', 'profil_budaya3_desc',
            'profil_potensi1_icon', 'profil_potensi1_title', 'profil_potensi1_desc',
            'profil_potensi2_icon', 'profil_potensi2_title', 'profil_potensi2_desc',
            'profil_potensi3_icon', 'profil_potensi3_title', 'profil_potensi3_desc',
            'profil_potensi4_icon', 'profil_potensi4_title', 'profil_potensi4_desc',
            'profil_batas_utara', 'profil_batas_selatan', 'profil_batas_timur', 'profil_batas_barat'
        ];

        foreach ($textFields as $field) {
            if ($request->has($field)) {
                $value = $request->input($field) ?? '';

                // Sanitasi khusus untuk map_iframe — hanya izinkan tag <iframe> dari Google Maps
                if ($field === 'map_iframe' && !empty($value)) {
                    $value = strip_tags($value, '<iframe>');
                    // Pastikan src berasal dari domain Google Maps yang terpercaya
                    if (!preg_match('/src=["\']https:\/\/(www\.)?google\.com\/maps\/embed/i', $value)) {
                        $value = ''; // Tolak jika bukan dari Google Maps
                    }
                }

                Setting::updateOrCreate(
                    ['key' => $field],
                    ['value' => $value, 'type' => 'text']
                );
            }
        }

        if ($request->has('map_link')) {
            Setting::updateOrCreate(['key' => 'map_link'], ['value' => $request->map_link ?? '', 'type' => 'url']);
        }

        if ($request->hasFile('profil_sejarah_gambar')) {
            $oldSetting = Setting::where('key', 'profil_sejarah_gambar')->first();
            if ($oldSetting && $oldSetting->value && Storage::disk('public')->exists($oldSetting->value)) {
                Storage::disk('public')->delete($oldSetting->value);
            }
            $path = $request->file('profil_sejarah_gambar')->store('settings', 'public');
            Setting::updateOrCreate(['key' => 'profil_sejarah_gambar'], ['value' => $path, 'type' => 'image']);
        }

        return back()->with('success', 'Pengaturan berhasil diperbarui!');
    }
}

