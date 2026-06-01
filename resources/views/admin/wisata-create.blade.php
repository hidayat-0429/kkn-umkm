@extends('layouts.app')

@section('title', 'Tambah Wisata Baru - Admin')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Tombol Kembali -->
    <a href="{{ route('admin.wisata') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-emerald-600 mb-6 transition">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke Daftar Wisata
    </a>

    <div class="max-w-2xl">
        <h2 class="text-2xl font-bold text-slate-900 mb-1">Tambah Destinasi Wisata</h2>
        <p class="text-slate-500 mb-8 text-sm">Masukkan detail destinasi wisata baru ke dalam portal desa.</p>

        <!-- Form Tambah -->
        <form action="{{ route('admin.wisata.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6">
            @csrf

            <!-- Nama Wisata -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Destinasi Wisata</label>
                <input type="text" name="nama_wisata" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition @error('nama_wisata') border-rose-500 @enderror" placeholder="Contoh: Danau Biru Desa">
                @error('nama_wisata') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                    <select name="kategori" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition">
                        <option value="Alam">Wisata Alam</option>
                        <option value="Budaya">Wisata Budaya</option>
                        <option value="Kuliner">Wisata Kuliner</option>
                        <option value="Sejarah">Wisata Sejarah</option>
                    </select>
                </div>
                <!-- Jam Buka -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Jam Buka</label>
                    <input type="text" name="jam_buka" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition" placeholder="Contoh: 08:00 - 17:00">
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi Lengkap</label>
                <textarea name="deskripsi" rows="5" required class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition" placeholder="Jelaskan keunikan wisata ini..."></textarea>
            </div>

            <!-- Foto -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Foto Destinasi</label>
                <input type="file" name="foto" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
                <p class="text-xs text-slate-400 mt-2">Maksimal 2MB (Format: JPG, PNG, WEBP)</p>
            </div>

            <!-- Submit Button -->
            <div class="pt-4">
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-emerald-600/20 transition-all active:scale-95">
                    Simpan Data Wisata
                </button>
            </div>
        </form>
    </div>
</div>
@endsection