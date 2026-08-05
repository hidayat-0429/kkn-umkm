@extends('layouts.admin')
@section('title', 'Manajemen Wisata Desa - Dashboard Admin')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Header Section (Premium Dark Mode Style) -->
    <div class="relative bg-slate-950 rounded-[32px] p-6 sm:p-10 text-white shadow-xl mb-8 overflow-hidden border border-slate-900 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.15),transparent_50%)]"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-emerald-800/10 rounded-full blur-[80px]"></div>

        <div class="relative z-10 space-y-4">
            <span class="inline-flex items-center gap-1.5 bg-emerald-800/10 border border-emerald-800/20 text-emerald-400 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                Pariwisata Desa
            </span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Wisata Desa</h1>
            <p class="text-slate-400 text-sm sm:text-base leading-relaxed max-w-xl opacity-90">
                Kelola data, tambah, ubah, atau hapus destinasi wisata komersial dan alam di desa secara terpusat.
            </p>
        </div>

        <div class="relative z-10 shrink-0 self-start md:self-center">
            <a href="{{ route('admin.wisata.create') }}" class="inline-flex items-center gap-2 bg-emerald-800 hover:bg-emerald-50 text-white font-bold py-3.5 px-6 rounded-xl shadow-lg shadow-emerald-900/20 hover:shadow-emerald-900/40 hover:-translate-y-0.5 transition-all duration-200 text-sm border border-emerald-800/50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Wisata
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl mb-8 shadow-sm flex items-center gap-3">
            <span class="text-xl">✅</span>
            <p class="font-bold text-sm">{{ session('success') }}</p>
        </div>
    @endif


    {{-- Filter / Search Bar --}}
    <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 overflow-hidden mb-6">
        <div class="p-5 border-b border-slate-100 bg-slate-50/40 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <form action="{{ route('admin.wisata') }}" method="GET" class="flex items-center gap-3 w-full sm:max-w-sm">
                <div class="relative w-full">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari destinasi wisata..."
                        class="w-full pl-10 pr-4 py-2.5 text-sm border border-slate-200 rounded-xl bg-white focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                </div>
                <button type="submit" class="shrink-0 bg-slate-800 hover:bg-slate-900 text-white px-4 py-2.5 rounded-xl font-bold text-xs transition-colors cursor-pointer">
                    Cari
                </button>
                @if(request('search'))
                <a href="{{ route('admin.wisata') }}" class="shrink-0 text-xs font-bold text-slate-400 hover:text-red-500 transition-colors">Reset</a>
                @endif
            </form>
            <p class="text-xs font-bold text-slate-400 shrink-0">{{ $wisatas->total() }} destinasi ditemukan</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 text-slate-500 text-xs uppercase tracking-wider font-bold border-b border-slate-100">
                        <th class="p-6 w-20 text-center">No</th>
                        <th class="p-6 w-28">Foto</th>
                        <th class="p-6">Nama Destinasi Wisata</th>
                        <th class="p-6 w-44">Kategori</th>
                        <th class="p-6 w-48">Jam Operasional</th>
                        <th class="p-6 w-36 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                    @forelse($wisatas as $index => $wisata)
                        <tr class="hover:bg-slate-50/80 transition-colors duration-200 group">
                            
                            <td class="p-6 text-center font-bold text-slate-400">
                                {{ $wisatas->firstItem() + $index }}
                            </td>

                            <td class="p-6">
                                <div class="w-16 h-14 rounded-xl overflow-hidden shadow-sm border border-slate-200 bg-slate-100">
                                    @if($wisata->foto)
                                        <img 
                                            src="{{ asset('storage/' . $wisata->foto) }}" 
                                            alt="{{ $wisata->nama_wisata }}" 
                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                        >
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-xl opacity-40 select-none">
                                            🏞️
                                        </div>
                                    @endif
                                </div>
                            </td>
                            
                            <td class="p-6 font-extrabold text-slate-800 text-base max-w-xs md:max-w-md">
                                <div class="truncate" title="{{ $wisata->nama_wisata }}">
                                    {{ $wisata->nama_wisata }}
                                </div>
                                <div class="flex items-center gap-1.5 mt-1.5 flex-wrap">
                                    @if($wisata->video_url)
                                        <span class="inline-flex items-center gap-1 bg-red-50 text-red-500 border border-red-100 text-[10px] font-black px-2 py-0.5 rounded-md uppercase tracking-wide">
                                            ▶ Video
                                        </span>
                                    @endif
                                    @if($wisata->lokasi)
                                        <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-600 border border-emerald-100 text-[10px] font-black px-2 py-0.5 rounded-md uppercase tracking-wide">
                                            📍 Maps
                                        </span>
                                    @endif
                                </div>
                            </td>
                            
                            <td class="p-6">
                                <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-800 px-3 py-1.5 rounded-lg text-xs font-bold border border-emerald-100 uppercase tracking-wide">
                                    🌲 {{ $wisata->kategori }}
                                </span>
                            </td>
                            
                            <td class="p-6">
                                @if($wisata->jam_buka)
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 bg-slate-100 px-3 py-1.5 rounded-lg border border-slate-200">
                                        ⏰ {{ $wisata->jam_buka }}
                                    </span>
                                @else
                                    <span class="text-xs font-medium text-slate-400 italic">Tidak Diatur</span>
                                @endif
                            </td>
                            
                            <td class="p-6">
                                <div class="flex items-center justify-center gap-2">
                                    <a 
                                        href="{{ route('admin.wisata.edit', $wisata->id) }}" 
                                        class="inline-flex items-center justify-center w-10 h-10 bg-emerald-50 hover:bg-emerald-600 text-emerald-800 hover:text-white rounded-xl transition-all duration-300 shadow-sm" 
                                        title="Ubah Data"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                    </a>
                                    
                                    <form 
                                        action="{{ route('admin.wisata.destroy', $wisata->id) }}" 
                                        method="POST" 
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus destinasi wisata ini? Semua data dan foto akan hilang secara permanen.');" 
                                        class="inline"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            type="submit" 
                                            class="inline-flex items-center justify-center w-10 h-10 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white rounded-xl transition-all duration-300 shadow-sm cursor-pointer" 
                                            title="Hapus Data"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-50 text-slate-300 rounded-full mb-4">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375 0 11-.75 0 .375 0 01.75 0z"/>
                                    </svg>
                                </div>
                                <h3 class="text-base font-extrabold text-slate-700 mb-1">Data Wisata Masih Kosong</h3>
                                <p class="text-sm font-medium text-slate-500">Gunakan tombol di atas untuk mendaftarkan destinasi wisata desa pertama Anda.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($wisatas->hasPages())
        <div class="mt-8 flex justify-center">
            <div class="bg-white px-4 py-2 rounded-2xl shadow-sm border border-slate-100">
                {{ $wisatas->links() }}
            </div>
        </div>
    @endif

</div>
@endsection



