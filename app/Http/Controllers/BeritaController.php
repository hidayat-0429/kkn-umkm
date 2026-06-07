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
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $fotoPath = null;

        if ($request->hasFile('foto')) {
            // Diseragamkan menggunakan Storage (Disimpan di folder storage/app/public/berita)
                        $file = $request->file('foto');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $path = storage_path('app/public/berita');
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }
            $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
            $manager->read($file)->scaleDown(width: 800)->save($path . '/' . $filename, quality: 80);
            $fotoPath = 'berita/' . $filename;
        }

        Berita::create([
            'judul'  => $request->judul,
            'slug'   => Str::slug($request->judul) . '-' . time(), // Ditambah timestamp unik di ujung slug untuk hindari duplikat URL
            'isi'    => $request->isi,
            'foto' => $fotoPath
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
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $berita = Berita::findOrFail($id);

        $data = [
            'judul' => $request->judul,
            'slug'  => Str::slug($request->judul),
            'isi'   => $request->isi,
        ];

        if ($request->hasFile('foto')) {
            // SOLUSI BUG: Hapus file foto lama dari server jika admin upload foto baru
            if ($berita->foto && Storage::disk('public')->exists($berita->foto)) {
                Storage::disk('public')->delete($berita->foto);
            }

                        $file = $request->file('foto');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $path = storage_path('app/public/berita');
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }
            $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
            $manager->read($file)->scaleDown(width: 800)->save($path . '/' . $filename, quality: 80);
            $data['foto'] = 'berita/' . $filename;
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

        // Hapus fisik file foto dari storage sebelum datanya dihapus dari database
        if ($berita->foto && Storage::disk('public')->exists($berita->foto)) {
            Storage::disk('public')->delete($berita->foto);
        }

        $berita->delete();

        return redirect()->route('admin.berita')
            ->with('success', 'Berita berhasil dihapus secara permanen!');
    }
}


