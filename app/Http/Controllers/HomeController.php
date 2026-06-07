<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Umkm;
use App\Models\Wisata;
use App\Models\Berita;

class HomeController extends Controller
{
    /**
     * Halaman Utama (Landing Page)
     */
    public function index()
    {
        $umkms = Umkm::latest()->take(8)->get();
        $total_umkm = Umkm::count(); 
        
        $wisatas = Wisata::latest()->take(8)->get(); 
        
        $beritas = Berita::latest()->take(3)->get();

        return view('welcome', compact('umkms', 'wisatas', 'total_umkm', 'beritas'));
    }
}
