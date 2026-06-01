@extends('layouts.app')

@section('title', 'Edit Wisata - Admin')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <a href="{{ route('admin.wisata') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-emerald-600 mb-6 transition">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke Daftar Wisata
    </a>

    <div class="max-w-2xl">
        <h2 class="text-2xl font-bold text-slate-900 mb-1">Edit Destinasi Wisata</h2>
        <p class="text-slate-500 mb-8 text-sm">Update informasi destinasi wisata yang ada.</p>

        <form action="{{ route('admin.wisata.update', $wisata->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama Wisata -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Destinasi Wisata</label>
                <input type="text" name="nama_wisata" value="{{ old('nama_wisata', $wisata->nama_wisata) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Kategori -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Kategori</label>
                    <select name="kategori" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition">
                        <option value="Alam" {{ $wisata->kategori == 'Alam' ? 'selected' : '' }}>Wisata Alam</option>
                        <option value="Budaya" {{ $wisata->kategori == 'Budaya' ? 'selected' : '' }}>Wisata Budaya</option>
                        <option value="Kuliner" {{ $wisata->kategori == 'Kuliner' ? 'selected' : '' }}>Wisata Kuliner</option>
                        <option value="Sejarah" {{ $wisata->kategori == 'Sejarah' ? 'selected' : '' }}>Wisata Sejarah</option>
                    </select>
                </div>
                <!-- Jam Buka -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Jam Buka</label>
                    <input type="text" name="jam_buka" value="{{ old('jam_buka', $wisata->jam_buka) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition" placeholder="Contoh: 08:00 - 17:00">
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Deskripsi Lengkap</label>
                <textarea name="deskripsi" rows="5" required class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition">{{ old('deskripsi', $wisata->deskripsi) }}</textarea>
            </div>

            <!-- Foto -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Foto Saat Ini</label>
                @if($wisata->foto)
                    <img src="{{ asset('storage/' . $wisata->foto) }}" class="w-32 h-32 object-cover rounded-xl mb-4 border border-slate-200">
                @else
                    <p class="text-sm text-slate-400 mb-2 italic">Tidak ada foto.</p>
                @endif
                <input type="file" name="foto" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition cursor-pointer">
                <p class="text-xs text-slate-400 mt-2">Biarkan kosong jika tidak ingin mengubah foto.</p>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-emerald-600/20 transition-all active:scale-95">
                    Update Data Wisata
                </button>
            </div>
        </form>
    </div>
</div>
@endsection