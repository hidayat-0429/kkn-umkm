@extends('layouts.app') <!-- Sesuaikan dengan nama layout admin kamu jika berbeda, misal: layouts.admin -->

@section('title', 'Manajemen Wisata Desa - Dashboard Admin')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Manajemen Wisata Desa</h2>
            <p class="text-sm text-slate-500 mt-1">Kelola data, tambah, ubah, atau hapus destinasi wisata di desa.</p>
        </div>
        <a href="{{ route('admin.wisata.create') }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-5 rounded-xl shadow-md shadow-emerald-600/20 transition-all duration-200 active:scale-95">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Wisata
        </a>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="mb-6 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl shadow-sm" role="alert">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="block sm:inline font-medium text-sm">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Card Wrapper -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        
        <!-- Search Bar -->
        <div class="p-5 border-b border-slate-200 bg-slate-50/50">
            <form action="{{ route('admin.wisata') }}" method="GET" class="flex w-full md:w-1/3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari destinasi wisata..." class="w-full px-4 py-2.5 text-sm border border-slate-300 rounded-l-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition">
                <button type="submit" class="bg-slate-800 text-white px-5 rounded-r-xl hover:bg-slate-900 font-medium text-sm transition">Cari</button>
            </form>
        </div>

        <!-- Table Data -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="bg-slate-100/70 text-slate-600 text-xs uppercase tracking-wider border-b border-slate-200">
                        <th class="p-5 font-semibold">Foto</th>
                        <th class="p-5 font-semibold">Nama Wisata</th>
                        <th class="p-5 font-semibold">Kategori</th>
                        <th class="p-5 font-semibold">Jam Buka</th>
                        <th class="p-5 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($wisatas as $wisata)
                        <tr class="hover:bg-slate-50/80 transition duration-150">
                            <td class="p-5">
                                @if($wisata->foto)
                                    <img src="{{ asset('storage/' . $wisata->foto) }}" alt="{{ $wisata->nama_wisata }}" class="w-16 h-16 object-cover rounded-xl shadow-sm border border-slate-100">
                                @else
                                    <div class="w-16 h-16 bg-slate-100 rounded-xl flex items-center justify-center text-xs text-slate-400 font-medium border border-slate-200">
                                        No Image
                                    </div>
                                @endif
                            </td>
                            <td class="p-5 font-bold text-slate-800">{{ $wisata->nama_wisata }}</td>
                            <td class="p-5">
                                <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-lg text-xs font-bold tracking-wide">
                                    {{ $wisata->kategori }}
                                </span>
                            </td>
                            <td class="p-5 text-slate-600 font-medium">{{ $wisata->jam_buka ?? '-' }}</td>
                            <td class="p-5">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol Edit -->
                                    <a href="{{ route('admin.wisata.edit', $wisata->id) }}" class="inline-flex items-center justify-center w-9 h-9 text-blue-600 bg-blue-50 hover:bg-blue-600 hover:text-white rounded-lg transition-colors duration-200" title="Edit Data">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </a>
                                    
                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('admin.wisata.destroy', $wisata->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus destinasi wisata ini? Semua data dan fotonya akan hilang permanen.');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center justify-center w-9 h-9 text-rose-600 bg-rose-50 hover:bg-rose-600 hover:text-white rounded-lg transition-colors duration-200" title="Hapus Data">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-10 text-center">
                                <div class="flex flex-col items-center justify-center text-slate-400">
                                    <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <p class="text-sm font-medium">Belum ada data destinasi wisata.</p>
                                    <p class="text-xs mt-1">Silakan tambah data baru terlebih dahulu.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($wisatas->hasPages())
            <div class="p-5 border-t border-slate-200 bg-slate-50/50">
                {{ $wisatas->links() }}
            </div>
        @endif
    </div>
</div>
@endsection