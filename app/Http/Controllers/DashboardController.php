<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Umkm;
use App\Models\Pengaduan;
use App\Models\Wisata;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard admin dengan statistik.
     */
    public function index()
    {
        $totalBerita = Berita::count();
        $totalUmkm = Umkm::count();
        $totalPengaduan = Pengaduan::count(); 
        $totalWisata = Wisata::count();

        return view('dashboard', compact('totalBerita', 'totalUmkm', 'totalPengaduan', 'totalWisata'));
    }
}
