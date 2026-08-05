@extends('layouts.admin')

@section('title', 'Panel Dashboard Admin - Desa Tutur')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <div class="relative bg-slate-950 rounded-[32px] p-6 sm:p-10 text-white shadow-2xl mb-10 overflow-hidden border border-slate-900">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.12),transparent_50%)] pointer-events-none"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-emerald-500/8 rounded-full blur-[80px] pointer-events-none"></div>

        <div class="relative z-10 max-w-2xl space-y-4">
            <span class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                Sistem Pusat Data Desa Tutur
            </span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight leading-none">Selamat Datang, Admin!</h1>
            <p class="text-slate-400 text-sm sm:text-base leading-relaxed font-medium opacity-90">
                Melalui panel kendali utama ini, Anda memiliki otoritas penuh untuk memantau perkembangan ekonomi UMKM warga, mempublikasikan warta desa terkini, mengelola potensi wisata, serta merespons segala bentuk laporan dan aduan masyarakat secara responsif.
            </p>
        </div>
    </div>

    {{-- STAT COUNTERS (compact row) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">

        <div class="bg-white px-5 py-4 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4 group hover:-translate-y-0.5 hover:shadow-lg transition-all duration-300">
            <div class="w-10 h-10 bg-emerald-50 text-emerald-800 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-emerald-800 group-hover:text-white transition-all duration-300">
                <svg class="w-5 h-5 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6m-6 4h3" /></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Berita</p>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight leading-none mt-0.5">{{ $totalBerita ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white px-5 py-4 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4 group hover:-translate-y-0.5 hover:shadow-lg transition-all duration-300">
            <div class="w-10 h-10 bg-emerald-50 text-emerald-800 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-emerald-800 group-hover:text-white transition-all duration-300">
                <svg class="w-5 h-5 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">UMKM Binaan</p>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight leading-none mt-0.5">{{ $totalUmkm ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white px-5 py-4 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4 group hover:-translate-y-0.5 hover:shadow-lg transition-all duration-300">
            <div class="w-10 h-10 bg-emerald-50 text-emerald-800 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-emerald-800 group-hover:text-white transition-all duration-300">
                <svg class="w-5 h-5 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Wisata Desa</p>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight leading-none mt-0.5">{{ $totalWisata ?? 0 }}</h3>
            </div>
        </div>

        <div class="bg-white px-5 py-4 rounded-2xl border border-slate-100 shadow-sm flex items-center gap-4 group hover:-translate-y-0.5 hover:shadow-lg transition-all duration-300">
            <div class="w-10 h-10 bg-emerald-50 text-emerald-800 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-emerald-800 group-hover:text-white transition-all duration-300">
                <svg class="w-5 h-5 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
            </div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Aduan Masuk</p>
                <h3 class="text-2xl font-black text-slate-900 tracking-tight leading-none mt-0.5">{{ $totalPengaduan ?? 0 }}</h3>
            </div>
        </div>

    </div>

    {{-- UNIFIED QUICK ACCESS --}}
    <div class="flex items-center gap-2.5 mb-6">
        <div class="w-1.5 h-6 bg-emerald-600 rounded-full"></div>
        <h2 class="text-lg font-black text-slate-900 tracking-tight">Akses Cepat Manajemen Terintegrasi</h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

        {{-- Berita Desa --}}
        <a href="{{ route('admin.berita') }}"
           class="group bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-emerald-900/5 hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col">
            <div class="h-1 w-full bg-emerald-800 rounded-t-2xl"></div>
            <div class="p-5 flex-1 flex flex-col gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center group-hover:bg-emerald-800 group-hover:text-white transition-all duration-300">
                    <svg class="w-5 h-5 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6m-6 4h3" /></svg>
                </div>
                <div class="flex-1">
                    <h4 class="font-black text-slate-800 text-sm group-hover:text-emerald-800 transition-colors tracking-tight">Manajemen Berita</h4>
                    <p class="text-[11px] leading-relaxed text-slate-400 mt-1 font-medium">Tulis, modifikasi, hapus, atau tinjau seluruh arsip berita dan pengumuman desa.</p>
                </div>
                <span class="text-[10px] font-black text-emerald-800 uppercase tracking-wider flex items-center gap-1 group-hover:gap-2 transition-all duration-200">
                    Buka <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </span>
            </div>
        </a>

        {{-- UMKM --}}
        <a href="{{ route('admin.umkm') }}"
           class="group bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-emerald-900/5 hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col">
            <div class="h-1 w-full bg-emerald-600 rounded-t-2xl"></div>
            <div class="p-5 flex-1 flex flex-col gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center group-hover:bg-emerald-800 group-hover:text-white transition-all duration-300">
                    <svg class="w-5 h-5 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                </div>
                <div class="flex-1">
                    <h4 class="font-black text-slate-800 text-sm group-hover:text-emerald-800 transition-colors tracking-tight">Manajemen UMKM</h4>
                    <p class="text-[11px] leading-relaxed text-slate-400 mt-1 font-medium">Daftarkan, pantau, validasi, dan perbarui data usaha warga desa.</p>
                </div>
                <span class="text-[10px] font-black text-emerald-800 uppercase tracking-wider flex items-center gap-1 group-hover:gap-2 transition-all duration-200">
                    Buka <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </span>
            </div>
        </a>

        {{-- Manajemen Wisata --}}
        <a href="{{ route('admin.wisata') }}"
           class="group bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-emerald-900/5 hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col">
            <div class="h-1 w-full bg-emerald-800 rounded-t-2xl"></div>
            <div class="p-5 flex-1 flex flex-col gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center group-hover:bg-emerald-800 group-hover:text-white transition-all duration-300">
                    <svg class="w-5 h-5 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a3 3 0 013 3l.35 1.4A3 3 0 0021.92 14M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="flex-1">
                    <h4 class="font-black text-slate-800 text-sm group-hover:text-emerald-800 transition-colors tracking-tight">Manajemen Wisata</h4>
                    <p class="text-[11px] leading-relaxed text-slate-400 mt-1 font-medium">Kelola destinasi, tiket masuk, dan daya tarik wisata desa.</p>
                </div>
                <span class="text-[10px] font-black text-emerald-800 uppercase tracking-wider flex items-center gap-1 group-hover:gap-2 transition-all duration-200">
                    Buka <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </span>
            </div>
        </a>

        {{-- Aduan Warga --}}
        <a href="{{ route('admin.pengaduan.index') }}"
           class="group bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-emerald-900/5 hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col">
            <div class="h-1 w-full bg-emerald-600 rounded-t-2xl"></div>
            <div class="p-5 flex-1 flex flex-col gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center group-hover:bg-emerald-800 group-hover:text-white transition-all duration-300">
                    <svg class="w-5 h-5 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                </div>
                <div class="flex-1">
                    <h4 class="font-black text-slate-800 text-sm group-hover:text-emerald-800 transition-colors tracking-tight">Aduan Warga</h4>
                    <p class="text-[11px] leading-relaxed text-slate-400 mt-1 font-medium">Verifikasi status laporan aduan dan aspirasi interaktif warga.</p>
                </div>
                <span class="text-[10px] font-black text-emerald-800 uppercase tracking-wider flex items-center gap-1 group-hover:gap-2 transition-all duration-200">
                    Buka <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </span>
            </div>
        </a>

        {{-- Perangkat Desa --}}
        <a href="{{ route('admin.aparatur') }}"
           class="group bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-emerald-900/5 hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col">
            <div class="h-1 w-full bg-emerald-800 rounded-t-2xl"></div>
            <div class="p-5 flex-1 flex flex-col gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center group-hover:bg-emerald-800 group-hover:text-white transition-all duration-300">
                    <svg class="w-5 h-5 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <div class="flex-1">
                    <h4 class="font-black text-slate-800 text-sm group-hover:text-emerald-800 transition-colors tracking-tight">Perangkat Desa</h4>
                    <p class="text-[11px] leading-relaxed text-slate-400 mt-1 font-medium">Kelola nama, jabatan, dan foto bagan struktur organisasi.</p>
                </div>
                <span class="text-[10px] font-black text-emerald-800 uppercase tracking-wider flex items-center gap-1 group-hover:gap-2 transition-all duration-200">
                    Buka <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </span>
            </div>
        </a>

        {{-- Pengaturan Web --}}
        <a href="{{ route('admin.settings') }}"
           class="group bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-slate-500/5 hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col">
            <div class="h-1 w-full bg-slate-500 rounded-t-2xl"></div>
            <div class="p-5 flex-1 flex flex-col gap-3">
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center group-hover:bg-slate-700 group-hover:text-white transition-all duration-300">
                    <svg class="w-5 h-5 stroke-[1.5] group-hover:rotate-90 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div class="flex-1">
                    <h4 class="font-black text-slate-800 text-sm group-hover:text-slate-700 transition-colors tracking-tight">Pengaturan Web</h4>
                    <p class="text-[11px] leading-relaxed text-slate-400 mt-1 font-medium">Ubah konfigurasi Peta Lokasi Desa (Google Maps).</p>
                </div>
                <span class="text-[10px] font-black text-slate-500 uppercase tracking-wider flex items-center gap-1 group-hover:gap-2 transition-all duration-200">
                    Buka <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </span>
            </div>
        </a>

    </div>
    </div>

</div>
@endsection



