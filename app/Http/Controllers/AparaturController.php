<?php

namespace App\Http\Controllers;

use App\Models\Aparatur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AparaturController extends Controller
{
    public function index()
    {
        $aparaturs = Aparatur::orderBy('level', 'asc')->get();
        return view('admin.aparatur.index', compact('aparaturs'));
    }

    public function create()
    {
        return view('admin.aparatur.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'level' => 'required|integer|in:1,2,3',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('foto')) {
                        $file = $request->file('foto');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $path = storage_path('app/public/aparatur');
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }
            $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
            $manager->read($file)->scaleDown(width: 800)->save($path . '/' . $filename, quality: 80);
            $data\['foto'\] = 'aparatur/' . $filename;
        }

        Aparatur::create($data);
        \Illuminate\Support\Facades\Cache::forget('aparaturs_all');
        return redirect()->route('admin.aparatur')->with('success', 'Perangkat desa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $aparatur = Aparatur::findOrFail($id);
        return view('admin.aparatur.edit', compact('aparatur'));
    }

    public function update(Request $request, $id)
    {
        $aparatur = Aparatur::findOrFail($id);

        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'level' => 'required|integer|in:1,2,3',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            if ($aparatur->foto) {
                Storage::disk('public')->delete($aparatur->foto);
            }
                        $file = $request->file('foto');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $path = storage_path('app/public/aparatur');
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }
            $manager = new \Intervention\Image\ImageManager(new \Intervention\Image\Drivers\Gd\Driver());
            $manager->read($file)->scaleDown(width: 800)->save($path . '/' . $filename, quality: 80);
            $data\['foto'\] = 'aparatur/' . $filename;
        }

        $aparatur->update($data);
        \Illuminate\Support\Facades\Cache::forget('aparaturs_all');
        return redirect()->route('admin.aparatur')->with('success', 'Perangkat desa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $aparatur = Aparatur::findOrFail($id);
        if ($aparatur->foto) {
            Storage::disk('public')->delete($aparatur->foto);
        }
        $aparatur->delete();
        return back()->with('success', 'Perangkat desa berhasil dihapus!');
    }
}


