<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use App\Models\Wisata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    /**
     * Halaman Utama (Landing Page)
     */
    public function home()
    {
        // 2. Ambil data UMKM dan hitung totalnya untuk counter di hero banner
        $umkms = Umkm::latest()->get();
        $total_umkm = Umkm::count(); 
        
        // 3. Ambil data Wisata agar tidak error undefined lagi
        $wisatas = Wisata::latest()->get(); 

        // 4. Lempar semua variabel ke halaman welcome
        return view('welcome', compact('umkms', 'wisatas', 'total_umkm'));
    }

    /**
     * Katalog UMKM Publik (Dilengkapi Pencarian & Pagination)
     */
    public function index(Request $request)
    {
        $query = Umkm::query();

        // Fitur Pencarian Fleksibel
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_umkm', 'like', '%' . $search . '%')
                  ->orWhere('kategori', 'like', '%' . $search . '%')
                  ->orWhere('pemilik', 'like', '%' . $search . '%');
            });
        }

        // Pakai paginate (9 item per halaman) + menjaga keyword pencarian tidak hilang di halaman berikutnya
        $umkms = $query->latest()->paginate(9)->withQueryString();

        return view('umkm', compact('umkms'));
    }

    /**
     * Detail Tunggal UMKM
     */
    public function show($id)
    {
        $umkm = Umkm::findOrFail($id);

        return view('detail', compact('umkm'));
    }

    /**
     * Form Tambah UMKM (Admin)
     */
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Simpan Data UMKM Baru (Admin)
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_umkm' => 'required|string|max:255',
            'pemilik'   => 'required|string|max:255',
            'kategori'  => 'required|string',
            'deskripsi' => 'required',
            'alamat'    => 'required',
            'whatsapp'  => 'required|numeric',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('umkm', 'public');
        }

        Umkm::create([
            'nama_umkm' => $request->nama_umkm,
            'pemilik'   => $request->pemilik,
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'alamat'    => $request->alamat,
            'whatsapp'  => $request->whatsapp,
            'foto'      => $foto,
        ]);

        return redirect()->route('admin.umkm')
            ->with('success', 'UMKM berhasil ditambahkan');
    }

    /**
     * Form Edit UMKM (Admin)
     */
    public function edit($id)
    {
        $umkm = Umkm::findOrFail($id);

        return view('admin.edit', compact('umkm'));
    }

    /**
     * Update Data UMKM (Admin)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_umkm' => 'required|string|max:255',
            'pemilik'   => 'required|string|max:255',
            'kategori'  => 'required|string',
            'deskripsi' => 'required',
            'alamat'    => 'required',
            'whatsapp'  => 'required|numeric',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $umkm = Umkm::findOrFail($id);
        $foto = $umkm->foto;

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada fisik filenya
            if ($umkm->foto && Storage::disk('public')->exists($umkm->foto)) {
                Storage::disk('public')->delete($umkm->foto);
            }
            $foto = $request->file('foto')->store('umkm', 'public');
        }

        $umkm->update([
            'nama_umkm' => $request->nama_umkm,
            'pemilik'   => $request->pemilik,
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'alamat'    => $request->alamat,
            'whatsapp'  => $request->whatsapp,
            'foto'      => $foto,
        ]);

        return redirect()->route('admin.umkm')
            ->with('success', 'UMKM berhasil diperbarui');
    }

    /**
     * Hapus Data UMKM (Admin)
     */
    public function destroy($id)
    {
        $umkm = Umkm::findOrFail($id);

        if ($umkm->foto && Storage::disk('public')->exists($umkm->foto)) {
            Storage::disk('public')->delete($umkm->foto);
        }

        $umkm->delete();

        return redirect()->route('admin.umkm')
            ->with('success', 'UMKM berhasil dihapus');
    }

    /**
     * Dashboard List UMKM (Admin Panel)
     */
    public function admin()
    {
        // Kita batasi 10 data per halaman di dashboard admin supaya rapi
        $umkms = Umkm::latest()->paginate(10);

        return view('admin.index', compact('umkms'));
    }
}