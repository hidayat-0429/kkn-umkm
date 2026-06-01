@extends('layouts.app')

@section('title', 'Manajemen UMKM - Desa Pakukerto')

@section('content')

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl mb-8 shadow-sm flex items-center gap-3 animate-fade-in-down">
        <svg class="w-6 h-6 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="font-bold text-sm">{{ session('success') }}</span>
    </div>
    @endif

    <!-- BANNER UTAMA -->
    <div class="relative bg-slate-950 rounded-[32px] p-6 sm:p-10 text-white shadow-xl mb-10 overflow-hidden border border-slate-900">
        <!-- Glow Backdrop Effects -->
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.15),transparent_50%)]"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-emerald-500/10 rounded-full blur-[80px]"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
            <div class="max-w-2xl space-y-4">
                <span class="inline-flex items-center gap-1.5 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                    Modul Admin
                </span>
                <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Kelola Direktori UMKM</h1>
                <p class="text-slate-400 text-sm sm:text-base leading-relaxed">
                    Pantau, tambahkan, perbarui, dan hapus data direktori UMKM desa dengan mudah untuk memastikan informasi warga selalu akurat dan terpusat.
                </p>
            </div>

            <div class="shrink-0">
                <a href="{{ route('admin.umkm.create') }}" class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold px-8 py-4 rounded-2xl shadow-lg shadow-emerald-600/20 hover:shadow-emerald-600/40 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah UMKM Baru
                </a>
            </div>
        </div>
    </div>

    <!-- STATISTIK RINGKASAN -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        
        <!-- Total UMKM -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-xl hover:shadow-slate-100 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Total UMKM</p>
                    <h3 class="text-2xl font-black text-slate-800 mt-0.5 tracking-tight">{{ $umkms->count() }}</h3>
                </div>
            </div>
        </div>

        <!-- Hak Akses -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-xl hover:shadow-slate-100 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-slate-50 text-slate-600 rounded-2xl flex items-center justify-center group-hover:bg-slate-800 group-hover:text-white transition-all duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Hak Akses</p>
                    <h3 class="text-xl font-black text-slate-800 mt-0.5 tracking-tight">Administrator</h3>
                </div>
            </div>
        </div>

        <!-- Status Web -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-xl hover:shadow-slate-100 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center group-hover:bg-emerald-500 group-hover:text-white transition-all duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Status Web</p>
                    <h3 class="text-xl font-black text-emerald-600 mt-0.5 tracking-tight">Aktif & Stabil</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- TITLE LIST -->
    <div class="flex items-center gap-2.5 mb-6">
        <div class="w-1 h-6 bg-emerald-500 rounded-full"></div>
        <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Daftar Direktori UMKM Desa</h2>
    </div>

    <!-- GRID CARD UMKM -->
    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-8">
        
        @forelse($umkms as $umkm)
        <div class="group bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl hover:shadow-emerald-500/10 hover:-translate-y-1 transition-all duration-300 flex flex-col">
            
            <div class="relative overflow-hidden aspect-video bg-slate-100">
                <img
                    src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : asset('images/no-image.png') }}"
                    alt="{{ $umkm->nama_umkm }}"
                    class="w-full h-full object-cover group-hover:scale-110 transition duration-700 ease-in-out"
                >
                <div class="absolute top-4 right-4 bg-white/95 backdrop-blur-sm text-emerald-600 px-3.5 py-1.5 rounded-xl text-[11px] uppercase font-black tracking-wider shadow-sm border border-emerald-100">
                    {{ $umkm->kategori }}
                </div>
            </div>

            <div class="p-6 flex-1 flex flex-col">
                <h2 class="text-lg font-extrabold text-slate-800 line-clamp-1 mb-2 group-hover:text-emerald-600 transition-colors">
                    {{ $umkm->nama_umkm }}
                </h2>
                
                <p class="text-sm text-slate-500 leading-relaxed line-clamp-3 flex-1 mb-6">
                    {{ \Illuminate\Support\Str::limit($umkm->deskripsi, 100) }}
                </p>

                <div class="grid grid-cols-2 gap-3 mt-auto pt-5 border-t border-slate-100">
                    <a
                        href="{{ route('admin.umkm.edit', $umkm->id) }}"
                        class="flex items-center justify-center gap-1.5 bg-slate-50 text-slate-600 hover:bg-emerald-600 hover:text-white py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition duration-300"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit
                    </a>

                    <form
                        method="POST"
                        action="{{ route('admin.umkm.destroy', $umkm->id) }}"
                        class="w-full"
                    >
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            onclick="return confirm('Yakin ingin menghapus UMKM {{ $umkm->nama_umkm }}? Data yang dihapus tidak dapat dikembalikan.')"
                            class="w-full flex items-center justify-center gap-1.5 bg-red-50 text-red-600 hover:bg-red-500 hover:text-white py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider transition duration-300"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>

        @empty
        <div class="col-span-full">
            <div class="bg-white border border-slate-100 rounded-3xl shadow-sm p-12 md:p-20 text-center flex flex-col items-center justify-center">
                <div class="w-20 h-20 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                    </svg>
                </div>
                <h2 class="text-2xl font-black text-slate-800 tracking-tight">Belum Ada Data UMKM</h2>
                <p class="mt-3 text-slate-500 text-sm max-w-md mx-auto leading-relaxed">
                    Direktori masih kosong. Tambahkan data UMKM warga pertama kali untuk memulai langkah digitalisasi promosi ekonomi desa.
                </p>
                <a
                    href="{{ route('admin.umkm.create') }}"
                    class="inline-flex items-center gap-2 mt-8 bg-slate-900 text-white font-bold px-8 py-3.5 rounded-2xl hover:bg-emerald-600 transition duration-300"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah UMKM Perdana
                </a>
            </div>
        </div>
        @endforelse

    </div>

</div>

@endsection