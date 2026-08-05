<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    // Halaman Form Pengaduan untuk Warga
    public function index()
    {
        return view('lapor');
    }

    // Simpan Laporan dari Warga
    public function store(Request $request)
    {
        // Tangkap data yang sudah lolos validasi saja
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nomor_hp' => 'required|numeric',
            'isi_laporan' => 'required|string|max:5000', // Batasi panjang teks agar tidak abuse
        ]);

        // Simpan data yang tervalidasi (Otomatis menyaring & membuang _token)
        Pengaduan::create($validated);

        return redirect()->back()->with('success', 'Laporan Anda berhasil dikirim! Tim desa akan segera menindaklanjuti.');
    }

    // Dashboard Admin untuk melihat semua laporan warga
    public function adminIndex()
    {
        $laporans = Pengaduan::latest()->paginate(10);
        return view('admin.pengaduan.index', compact('laporans'));
    }

    // Ubah Status Laporan (Hanya izinkan status yang valid)
    public function updateStatus($id, $status)
    {
        // Whitelist: hanya status ini yang diperbolehkan
        $allowedStatuses = ['Pending', 'Diproses', 'Selesai'];

        if (!in_array($status, $allowedStatuses)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $laporan = Pengaduan::findOrFail($id);
        $laporan->update(['status' => $status]);

        return redirect()->back()->with('success', 'Status laporan berhasil diperbarui!');
    }
}