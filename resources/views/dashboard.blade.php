@extends('layouts.app')

@section('title', 'Panel Dashboard Admin - Desa Pakukerto')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <div class="relative bg-slate-950 rounded-[32px] p-6 sm:p-10 text-white shadow-2xl mb-10 overflow-hidden border border-slate-900">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.15),transparent_50%)] pointer-events-none"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-emerald-500/10 rounded-full blur-[80px] pointer-events-none"></div>

        <div class="relative z-10 max-w-2xl space-y-4">
            <span class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                Sistem Pusat Data Desa Pakukerto
            </span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight leading-none">Selamat Datang, Admin!</h1>
            <p class="text-slate-400 text-sm sm:text-base leading-relaxed font-medium opacity-90">
                Melalui panel kendali utama ini, Anda memiliki otoritas penuh untuk memantau perkembangan ekonomi UMKM warga, mempublikasikan warta desa terkini, mengelola potensi wisata, serta merespons segala bentuk laporan dan aduan masyarakat secara responsif.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        
        <div class="bg-white p-6 rounded-[28px] border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-2xl hover:shadow-emerald-600/5 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300 shadow-sm shrink-0" aria-hidden="true">
                    <svg class="w-6 h-6 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6m-6 4h3" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Berita</p>
                    <h3 class="text-2xl font-black text-slate-900 mt-0.5 tracking-tight">{{ $totalBerita ?? 0 }}</h3>
                </div>
            </div>
            <a href="{{ route('admin.berita') }}" class="text-xs font-black text-emerald-600 hover:text-white bg-emerald-50 hover:bg-emerald-600 px-3.5 py-2 rounded-xl transition-all duration-200 shadow-inner">
                Kelola
            </a>
        </div>

        <div class="bg-white p-6 rounded-[28px] border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-2xl hover:shadow-amber-500/5 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition-all duration-300 shadow-sm shrink-0" aria-hidden="true">
                    <svg class="w-6 h-6 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">UMKM Binaan</p>
                    <h3 class="text-2xl font-black text-slate-900 mt-0.5 tracking-tight">{{ $totalUmkm ?? 0 }}</h3>
                </div>
            </div>
            <a href="{{ route('admin.umkm') }}" class="text-xs font-black text-amber-600 hover:text-white bg-amber-50 hover:bg-amber-500 px-3.5 py-2 rounded-xl transition-all duration-200 shadow-inner">
                Kelola
            </a>
        </div>

        <div class="bg-white p-6 rounded-[28px] border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-2xl hover:shadow-indigo-600/5 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300 shadow-sm shrink-0" aria-hidden="true">
                    <svg class="w-6 h-6 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Wisata Desa</p>
                    <h3 class="text-2xl font-black text-slate-900 mt-0.5 tracking-tight">{{ $totalWisata ?? 0 }}</h3>
                </div>
            </div>
            <a href="{{ route('admin.wisata') }}" class="text-xs font-black text-indigo-600 hover:text-white bg-indigo-50 hover:bg-indigo-600 px-3.5 py-2 rounded-xl transition-all duration-200 shadow-inner">
                Kelola
            </a>
        </div>

        <div class="bg-white p-6 rounded-[28px] border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-2xl hover:shadow-blue-600/5 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all duration-300 shadow-sm shrink-0" aria-hidden="true">
                    <svg class="w-6 h-6 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Aduan Masuk</p>
                    <h3 class="text-2xl font-black text-slate-900 mt-0.5 tracking-tight">{{ $totalPengaduan ?? 0 }}</h3>
                </div>
            </div>
            <a href="{{ route('admin.pengaduan.index') }}" class="text-xs font-black text-blue-600 hover:text-white bg-blue-50 hover:bg-blue-600 px-3.5 py-2 rounded-xl transition-all duration-200 shadow-inner">
                Pantau
            </a>
        </div>

    </div>

    <div class="flex items-center gap-2.5 mb-6">
        <div class="w-1.5 h-6 bg-emerald-600 rounded-full"></div>
        <h2 class="text-lg font-black text-slate-900 tracking-tight">Akses Cepat Manajemen Terintegrasi</h2>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5">
        
        <a href="{{ route('admin.berita.create') }}" class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:border-emerald-500 hover:shadow-2xl hover:shadow-emerald-600/5 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group h-full">
            <div>
                <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-700 group-hover:bg-emerald-50 group-hover:text-emerald-600 flex items-center justify-center transition-colors mb-4 shadow-inner" aria-hidden="true">
                    <svg class="w-5 h-5 transform group-hover:rotate-12 transition-transform stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <h4 class="font-black text-slate-800 text-sm group-hover:text-emerald-600 transition-colors tracking-tight">Tulis Berita</h4>
                <p class="text-[11px] leading-relaxed text-slate-400 mt-1.5 font-medium">Buat rilis berita publikasi atau pengumuman desa baru.</p>
            </div>
        </a>

        <a href="{{ route('admin.berita') }}" class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:border-emerald-500 hover:shadow-2xl hover:shadow-emerald-600/5 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group h-full">
            <div>
                <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-700 group-hover:bg-emerald-50 group-hover:text-emerald-600 flex items-center justify-center transition-colors mb-4 shadow-inner" aria-hidden="true">
                    <svg class="w-5 h-5 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </div>
                <h4 class="font-black text-slate-800 text-sm group-hover:text-emerald-600 transition-colors tracking-tight">Daftar Berita</h4>
                <p class="text-[11px] leading-relaxed text-slate-400 mt-1.5 font-medium">Modifikasi, hapus, atau tinjau seluruh arsip berita desa.</p>
            </div>
        </a>

        <a href="{{ route('admin.umkm.create') }}" class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:border-amber-500 hover:shadow-2xl hover:shadow-amber-500/5 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group h-full">
            <div>
                <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-700 group-hover:bg-amber-50 group-hover:text-amber-500 flex items-center justify-center transition-colors mb-4 shadow-inner" aria-hidden="true">
                    <svg class="w-5 h-5 transform group-hover:rotate-12 transition-transform stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="font-black text-slate-800 text-sm group-hover:text-amber-500 transition-colors tracking-tight">Registrasi UMKM</h4>
                <p class="text-[11px] leading-relaxed text-slate-400 mt-1.5 font-medium">Masukkan data profil usaha komersial dagang warga baru.</p>
            </div>
        </a>

        <a href="{{ route('admin.umkm') }}" class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:border-amber-500 hover:shadow-2xl hover:shadow-amber-500/5 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group h-full">
            <div>
                <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-700 group-hover:bg-amber-50 group-hover:text-amber-500 flex items-center justify-center transition-colors mb-4 shadow-inner" aria-hidden="true">
                    <svg class="w-5 h-5 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <h4 class="font-black text-slate-800 text-sm group-hover:text-amber-500 transition-colors tracking-tight">Database UMKM</h4>
                <p class="text-[11px] leading-relaxed text-slate-400 mt-1.5 font-medium">Pantau, validasi, dan perbarui data legalitas usaha warga.</p>
            </div>
        </a>

        <a href="{{ route('admin.wisata') }}" class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:border-indigo-500 hover:shadow-2xl hover:shadow-indigo-600/5 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group h-full">
            <div>
                <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-700 group-hover:bg-indigo-50 group-hover:text-indigo-600 flex items-center justify-center transition-colors mb-4 shadow-inner" aria-hidden="true">
                    <svg class="w-5 h-5 transform group-hover:scale-110 transition-transform stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a3 3 0 013 3l.35 1.4A3 3 0 0021.92 14M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="font-black text-slate-800 text-sm group-hover:text-indigo-600 transition-colors tracking-tight">Manajemen Wisata</h4>
                <p class="text-[11px] leading-relaxed text-slate-400 mt-1.5 font-medium">Kelola destinasi, tiket masuk, dan daya tarik wisata desa.</p>
            </div>
        </a>

        <a href="{{ route('admin.pengaduan.index') }}" class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm hover:border-blue-500 hover:shadow-2xl hover:shadow-blue-600/5 hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between group h-full">
            <div>
                <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-700 group-hover:bg-blue-50 group-hover:text-blue-600 flex items-center justify-center transition-colors mb-4 shadow-inner" aria-hidden="true">
                    <svg class="w-5 h-5 transform group-hover:translate-y-0.5 transition-transform stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h4 class="font-black text-slate-800 text-sm group-hover:text-blue-600 transition-colors tracking-tight">Aduan Warga</h4>
                <p class="text-[11px] leading-relaxed text-slate-400 mt-1.5 font-medium">Verifikasi status laporan aduan dan aspirasi interaktif warga.</p>
            </div>
        </a>

    </div>

</div>
@endsection