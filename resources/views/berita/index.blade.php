@extends('layouts.app')

@section('title', 'Berita Resmi - Desa Pakukerto')

@section('content')

<!-- HERO SECTION: Premium Dark Style (Selaras dengan Wisata & UMKM) -->
<section class="relative bg-slate-900 pt-16 pb-20 lg:pt-20 lg:pb-28 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.08),transparent_50%)]"></div>
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-96 h-96 bg-emerald-500/10 rounded-full blur-[100px]"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide uppercase">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Warta & Liputan Terkini
        </span>
        
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white mt-6 tracking-tight">
            Kabar Berita <span class="bg-gradient-to-r from-emerald-400 to-teal-300 bg-clip-text text-transparent">Desa Pakukerto</span>
        </h1>
        
        <p class="mt-4 text-base text-slate-400 max-w-2xl mx-auto leading-relaxed">
            Kumpulan informasi terbaru mengenai agenda pembangunan infrastruktur, profil UMKM warga, jaminan sosial, dan berbagai aktivitas positif di lingkungan masyarakat.
        </p>
    </div>
</section>

<!-- SEARCH & FILTER SECTION: Meniru struktur mengambang premium -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-10 mb-16 z-20">
    <div class="bg-white rounded-3xl shadow-2xl shadow-slate-200/50 p-3 sm:p-4 border border-slate-100 max-w-4xl mx-auto flex flex-col md:flex-row items-center gap-4">
        
        <div class="hidden md:flex flex-col items-center justify-center px-6 border-r border-slate-100">
            <span class="text-2xl font-extrabold text-slate-800">{{ $berita->total() }}</span>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">
                {{ request('search') ? 'Ditemukan' : 'Artikel' }}
            </span>
        </div>

        <form method="GET" action="{{ route('berita') }}" class="flex-1 w-full flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1 w-full flex items-center group">
                <svg class="absolute left-4 w-5 h-5 text-slate-400 group-focus-within:text-emerald-500 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Cari judul berita atau topik hangat desa..." 
                    class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border-0 ring-1 ring-slate-200 focus:ring-2 focus:ring-emerald-500 rounded-2xl text-slate-700 text-sm transition-all duration-300 font-medium"
                >
            </div>
            
            <div class="flex w-full sm:w-auto gap-2 shrink-0">
                @if(request('search'))
                    <a href="{{ route('berita') }}" class="flex-1 sm:flex-none flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-600 px-5 py-3.5 rounded-xl text-sm font-semibold transition-colors">
                        Reset
                    </a>
                @endif
                <button 
                    type="submit" 
                    class="flex-1 sm:flex-none bg-emerald-600 hover:bg-emerald-500 text-white px-8 py-3.5 rounded-xl shadow-lg shadow-emerald-600/20 active:scale-[0.98] transition-all duration-200 text-sm font-bold tracking-wide"
                >
                    Cari
                </button>
            </div>
        </form>

    </div>
</section>

<!-- GRID BERITA (EDITORIAL STYLE) -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

        @forelse($berita as $b)
            <div class="group bg-white rounded-[32px] overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 border border-slate-100 flex flex-col h-full">
                
                <!-- Container Foto Berita -->
                <div class="relative h-56 w-full bg-slate-50 overflow-hidden shrink-0">
                    @if($b->gambar)
                        <img
                            src="{{ asset('storage/' . $b->gambar) }}"
                            alt="{{ $b->judul }}"
                            loading="lazy"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        >
                    @else
                        <!-- Placeholder Gambar Vektor Kosong -->
                        <div class="w-full h-full bg-gradient-to-br from-slate-50 to-slate-100 flex flex-col items-center justify-center text-slate-400 gap-2 border-b border-slate-100">
                            <svg class="w-10 h-10 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-[10px] uppercase tracking-widest font-bold text-slate-400">Gambar Kosong</span>
                        </div>
                    @endif

                    <!-- Floating Badges Kaca (Glassmorphism) -->
                    <div class="absolute bottom-4 left-4 bg-white/90 backdrop-blur-md px-3 py-1.5 rounded-xl text-[11px] font-bold text-slate-700 shadow-sm border border-white/30 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ $b->created_at->diffForHumans() }}
                    </div>
                </div>

                <!-- Informasi Tulisan Content -->
                <div class="p-6 sm:p-7 flex flex-col flex-1">
                    <h2 class="text-lg font-bold text-slate-900 line-clamp-2 group-hover:text-emerald-600 transition-colors duration-200 tracking-tight leading-snug mb-2">
                        {{ $b->judul }}
                    </h2>

                    <p class="text-slate-500 text-xs sm:text-sm leading-relaxed line-clamp-3 font-medium flex-1">
                        {{ strip_tags($b->isi) }}
                    </p>
                </div>

                <!-- Footer Tombol Aksi -->
                <div class="px-6 sm:px-7 pb-6 sm:pb-7 pt-4 mt-auto border-t border-slate-50/80">
                    <a
                        href="{{ route('berita.show', $b->slug) }}"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 hover:text-emerald-700 group/btn transition-colors"
                    >
                        <span>Baca Selengkapnya</span>
                        <svg class="w-4 h-4 transform group-hover/btn:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>

            </div>
        @empty
            <!-- EMPTY STATE CONSOLE (SAAT DATA TIDAK KETEMU) -->
            <div class="col-span-full">
                <div class="bg-white rounded-[32px] border border-slate-100 p-10 sm:p-14 text-center shadow-xl shadow-slate-100/40 max-w-2xl mx-auto">
                    <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-slate-100">
                        <svg class="w-8 h-8 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                    
                    <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">
                        {{ request('search') ? 'Warta Berita Tidak Ditemukan' : 'Belum Ada Kabar Publikasi' }}
                    </h2>
                    
                    <p class="mt-2 text-slate-400 max-w-sm mx-auto text-xs sm:text-sm leading-relaxed font-medium">
                        {{ request('search') ? 'Sistem tidak menemukan artikel berita yang cocok dengan kata kunci "'.request('search').'".' : 'Saat ini divisi dokumentasi admin desa belum mempublikasikan rilisan berita terbaru.' }}
                    </p>
                    
                    @if(request('search'))
                        <a href="{{ route('berita') }}" class="mt-6 inline-flex items-center bg-slate-950 hover:bg-slate-900 text-white text-xs font-bold px-5 py-3 rounded-xl transition shadow-md">
                            Kembali Lihat Semua Berita
                        </a>
                    @endif
                </div>
            </div>
        @endforelse

    </div>
</section>

<!-- PAGINASI INTEGRATED -->
@if($berita->hasPages())
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 pb-24 flex justify-center">
        <div class="bg-white p-2 rounded-2xl shadow-sm border border-slate-100 max-w-full overflow-x-auto">
            {{ $berita->links() }}
        </div>
    </div>
@endif

@endsection