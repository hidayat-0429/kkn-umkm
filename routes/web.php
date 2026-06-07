<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\WisataController; // <-- BARU: Import Controller Wisata
use App\Http\Controllers\SettingController;
use App\Http\Controllers\AparaturController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Akses Tanpa Login)
|--------------------------------------------------------------------------
*/

// Halaman Utama & Statis Desa
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil-desa', function () {
    $settings = \Illuminate\Support\Facades\Cache::remember('settings_all', 60*24, function () {
        return \App\Models\Setting::pluck('value', 'key');
    });
    return view('profil-desa', compact('settings'));
})->name('profil');

Route::get('/struktur-organisasi', function () {
    $aparaturs = \Illuminate\Support\Facades\Cache::remember('aparaturs_all', 60*24, function () {
        return \App\Models\Aparatur::all();
    });
    $kades = $aparaturs->where('level', 1)->first();
    $level2 = $aparaturs->where('level', 2);
    $level3 = $aparaturs->where('level', 3);
    return view('struktur-organisasi', compact('kades', 'level2', 'level3'));
})->name('struktur');

Route::view('/tentang', 'tentang')->name('tentang');

// Katalog UMKM Publik
Route::get('/umkm', [UmkmController::class, 'index'])->name('umkm');
Route::get('/umkm/{id}', [UmkmController::class, 'show'])->name('umkm.show');

// Destinasi Wisata Publik (BARU)
Route::get('/wisata', [WisataController::class, 'index'])->name('wisata');
Route::get('/wisata/{id}', [WisataController::class, 'show'])->name('wisata.show');

// Berita Desa Publik
Route::get('/berita', [BeritaController::class, 'index'])->name('berita');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

// Rute untuk Publik (Warga)
Route::get('/lapor', [PengaduanController::class, 'index'])->name('lapor.index');
Route::post('/lapor', [PengaduanController::class, 'store'])->name('lapor.store');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Wajib Login & Dikelompokkan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // Dashboard Utama Admin
    Route::get('/dashboard', function () {
        $totalBerita = \App\Models\Berita::count();
        $totalUmkm = \App\Models\Umkm::count();
        $totalPengaduan = \App\Models\Pengaduan::count(); 
        $totalWisata = \App\Models\Wisata::count(); // <-- BARU: Tambahan hitungan untuk widget wisata di dashboard

        return view('dashboard', compact('totalBerita', 'totalUmkm', 'totalPengaduan', 'totalWisata'));
    })->name('dashboard');

    // Pengaturan Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // PANEL UTAMA ADMIN
    Route::prefix('admin')->name('admin.')->group(function () {
        
        // CRUD Berita Desa
        Route::get('/berita', [BeritaController::class, 'admin'])->name('berita');
        Route::get('/berita/create', [BeritaController::class, 'create'])->name('berita.create');
        Route::post('/berita', [BeritaController::class, 'store'])->name('berita.store');
        Route::get('/berita/{id}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
        Route::put('/berita/{id}', [BeritaController::class, 'update'])->name('berita.update');
        Route::delete('/berita/{id}', [BeritaController::class, 'destroy'])->name('berita.destroy');

        // CRUD UMKM Desa
        Route::get('/umkm', [UmkmController::class, 'admin'])->name('umkm');
        Route::get('/umkm/create', [UmkmController::class, 'create'])->name('umkm.create');
        Route::post('/umkm', [UmkmController::class, 'store'])->name('umkm.store');
        Route::get('/umkm/{id}/edit', [UmkmController::class, 'edit'])->name('umkm.edit');
        Route::put('/umkm/{id}', [UmkmController::class, 'update'])->name('umkm.update');
        Route::delete('/umkm/{id}', [UmkmController::class, 'destroy'])->name('umkm.destroy');

        // CRUD Wisata Desa (BARU)
        Route::get('/wisata', [WisataController::class, 'admin'])->name('wisata');
        Route::get('/wisata/create', [WisataController::class, 'create'])->name('wisata.create');
        Route::post('/wisata', [WisataController::class, 'store'])->name('wisata.store');
        Route::get('/wisata/{id}/edit', [WisataController::class, 'edit'])->name('wisata.edit');
        Route::put('/wisata/{id}', [WisataController::class, 'update'])->name('wisata.update');
        Route::delete('/wisata/{id}', [WisataController::class, 'destroy'])->name('wisata.destroy');

        // CRUD Pengaduan (Disederhanakan)
        Route::get('/pengaduan', [PengaduanController::class, 'adminIndex'])->name('pengaduan.index');
        Route::patch('/pengaduan/{id}/{status}', [PengaduanController::class, 'updateStatus'])->name('pengaduan.status');

        // Pengaturan Website / Profil Desa
        Route::get('/settings', [SettingController::class, 'index'])->name('settings');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

        // CRUD Aparatur
        Route::get('/aparatur', [AparaturController::class, 'index'])->name('aparatur');
        Route::get('/aparatur/create', [AparaturController::class, 'create'])->name('aparatur.create');
        Route::post('/aparatur', [AparaturController::class, 'store'])->name('aparatur.store');
        Route::get('/aparatur/{id}/edit', [AparaturController::class, 'edit'])->name('aparatur.edit');
        Route::put('/aparatur/{id}', [AparaturController::class, 'update'])->name('aparatur.update');
        Route::delete('/aparatur/{id}', [AparaturController::class, 'destroy'])->name('aparatur.destroy');
    });
});

require __DIR__ . '/auth.php';
