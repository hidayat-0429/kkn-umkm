<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BeritaController extends Controller
{
    /**
     * Halaman Utama Berita Publik (Dilengkapi Pencarian & Pagination)
     */
    public function index(Request $request)
    {
        $query = Berita::query();

        // Fitur Pencarian Berita Desa
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', '%' . $search . '%')
                  ->orWhere('isi', 'like', '%' . $search . '%');
            });
        }

        // Membagi halaman (6 berita per halaman) & mengunci kata kunci pencarian
        $berita = $query->latest()->paginate(6)->withQueryString();

        return view('berita.index', compact('berita'));
    }

    /**
     * Detail Tunggal Berita Berdasarkan Slug URL
     */
    public function show($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        
        return view('berita.show', compact('berita'));
    }

    /**
     * Dashboard List Berita (Admin Panel)
     */
    public function admin()
    {
        // Pagination 10 berita di halaman admin agar rapi
        $berita = Berita::latest()->paginate(10);

        return view('admin.berita.index', compact('berita'));
    }

    /**
     * Form Tambah Berita (Admin)
     */
    public function create()
    {
        return view('admin.berita.create');
    }

    /**
     * Simpan Berita Baru (Admin)
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'  => 'required|string|max:255',
            'isi'    => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $gambarPath = null;

        if ($request->hasFile('gambar')) {
            // Diseragamkan menggunakan Storage (Disimpan di folder storage/app/public/berita)
            $gambarPath = $request->file('gambar')->store('berita', 'public');
        }

        Berita::create([
            'judul'  => $request->judul,
            'slug'   => Str::slug($request->judul) . '-' . time(), // Ditambah timestamp unik di ujung slug untuk hindari duplikat URL
            'isi'    => $request->isi,
            'gambar' => $gambarPath
        ]);

        return redirect()->route('admin.berita')
            ->with('success', 'Berita baru berhasil diterbitkan!');
    }

    /**
     * Form Edit Berita (Admin)
     */
    public function edit($id)
    {
        $berita = Berita::findOrFail($id);

        return view('admin.berita.edit', compact('berita'));
    }

    /**
     * Update Data Berita (Admin)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul'  => 'required|string|max:255',
            'isi'    => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $berita = Berita::findOrFail($id);

        $data = [
            'judul' => $request->judul,
            'slug'  => Str::slug($request->judul),
            'isi'   => $request->isi,
        ];

        if ($request->hasFile('gambar')) {
            // SOLUSI BUG: Hapus file gambar lama dari server jika admin upload gambar baru
            if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
                Storage::disk('public')->delete($berita->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        $berita->update($data);

        return redirect()->route('admin.berita')
            ->with('success', 'Data berita berhasil diperbarui!');
    }

    /**
     * Hapus Data Berita (Admin)
     */
    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        // Hapus fisik file gambar dari storage sebelum datanya dihapus dari database
        if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
            Storage::disk('public')->delete($berita->gambar);
        }

        $berita->delete();

        return redirect()->route('admin.berita')
            ->with('success', 'Berita berhasil dihapus secara permanen!');
    }
}