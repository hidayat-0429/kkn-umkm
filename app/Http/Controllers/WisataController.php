<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wisata;
use Illuminate\Support\Facades\Storage;

class WisataController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | FUNGSI UNTUK PUBLIK (WARGA / PENGUNJUNG)
    |--------------------------------------------------------------------------
    */

    // 1. Tampilan List Wisata Publik
    public function index(Request $request)
    {
        $query = Wisata::query();

        // Fitur Pencarian Selaras dengan UMKM
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_wisata', 'like', '%' . $request->search . '%')
                  ->orWhere('kategori', 'like', '%' . $request->search . '%')
                  ->orWhere('deskripsi', 'like', '%' . $request->search . '%');
        }

        // Fitur Filter Kategori / Tipe Wisata
        if ($request->filled('kategori')) {
            $query->where('kategori', 'like', '%' . $request->kategori . '%');
        }

        // Ambil data terbaru, batasi 8 data per halaman
        $wisatas = $query->latest()->paginate(8)->withQueryString();

        return view('wisata.index', compact('wisatas'));
    }

    // 2. Tampilan Detail Wisata Publik
    public function show($id)
    {
        $wisata = Wisata::findOrFail($id);
        return view('wisata.show', compact('wisata'));
    }


    /*
    |--------------------------------------------------------------------------
    | FUNGSI UNTUK PANEL ADMIN (CRUD)
    |--------------------------------------------------------------------------
    */

    // 3. Halaman Utama Manajemen Wisata di Admin
    public function admin(Request $request)
    {
        $query = Wisata::query();

        if ($request->has('search') && $request->search != '') {
            $query->where('nama_wisata', 'like', '%' . $request->search . '%');
        }

        $wisatas = $query->latest()->paginate(10)->withQueryString();

        // Mengarah ke file resources/views/admin/wisata.blade.php
        return view('admin.wisata.index', compact('wisatas'));
    }

    // 4. Form Tambah Wisata Baru
    public function create()
    {
        return view('admin.wisata.create');
    }

    // 5. Proses Simpan Wisata Baru ke Database
    public function store(Request $request)
    {
        $request->validate([
            'nama_wisata' => 'required|string|max:255',
            'kategori'    => 'required|string',
            'deskripsi'   => 'required|string',
            'jam_buka'    => 'nullable|string|max:100',
            'harga'       => 'required|numeric', // <-- Tambahan kolom Harga
            'lokasi'      => 'required|string',  // <-- Tambahan kolom Lokasi
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Maksimal 2MB
            'video_url'   => 'nullable|url|max:255', // <-- Baru: Link YouTube
        ]);

        $data = $request->only(['nama_wisata', 'kategori', 'deskripsi', 'jam_buka', 'harga', 'lokasi', 'video_url']);

        // Handle Upload Foto jika ada
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('wisata', 'public');
        }

        Wisata::create($data);

        return redirect()->route('admin.wisata')->with('success', 'Destinasi wisata baru berhasil ditambahkan!');
    }

    // 6. Form Edit Wisata
    public function edit($id)
    {
        $wisata = Wisata::findOrFail($id);
        return view('admin.wisata.edit', compact('wisata'));
    }

    // 7. Proses Update / Simpan Perubahan Data Wisata
    public function update(Request $request, $id)
    {
        $wisata = Wisata::findOrFail($id);

        $request->validate([
            'nama_wisata' => 'required|string|max:255',
            'kategori'    => 'required|string',
            'deskripsi'   => 'required|string',
            'jam_buka'    => 'nullable|string|max:100',
            'harga'       => 'required|numeric', // <-- Tambahan kolom Harga
            'lokasi'      => 'required|string',  // <-- Tambahan kolom Lokasi
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'video_url'   => 'nullable|url|max:255', // <-- Baru: Link YouTube
        ]);

        $data = $request->only(['nama_wisata', 'kategori', 'deskripsi', 'jam_buka', 'harga', 'lokasi', 'video_url']);

        // Handle Ganti Foto Baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama dari storage jika ada sebelum upload yang baru
            if ($wisata->foto) {
                Storage::disk('public')->delete($wisata->foto);
            }
            $data['foto'] = $request->file('foto')->store('wisata', 'public');
        }

        $wisata->update($data);

        return redirect()->route('admin.wisata')->with('success', 'Data destinasi wisata berhasil diperbarui!');
    }

    // 8. Proses Hapus Data Wisata
    public function destroy($id)
    {
        $wisata = Wisata::findOrFail($id);

        // Hapus file fotonya juga di folder storage agar tidak menumpuk sampah gambar
        if ($wisata->foto) {
            Storage::disk('public')->delete($wisata->foto);
        }

        $wisata->delete();

        return redirect()->route('admin.wisata')->with('success', 'Destinasi wisata berhasil dihapus dari sistem.');
    }
}

