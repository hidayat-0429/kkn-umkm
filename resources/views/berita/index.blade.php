@extends('layouts.app')

@section('title', 'Berita Resmi - Desa Pakukerto')

@section('content')

<section class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">

    <!-- HEADLINE HALAMAN -->
    <div class="text-center mb-10 space-y-4">
        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 px-4 py-1.5 rounded-full text-xs font-bold border border-emerald-200/40 uppercase tracking-wider">
            Warta & Liputan Terkini
        </span>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-none">
            Kabar Berita <span class="bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">Desa Pakukerto</span>
        </h1>

        <p class="text-base sm:text-lg text-slate-500 max-w-2xl mx-auto leading-relaxed">
            Kumpulan informasi terbaru mengenai agenda pembangunan infrastruktur, profil UMKM warga, jaminan sosial, dan berbagai aktivitas positif di lingkungan masyarakat.
        </p>
    </div>

    <!-- FORM PENCARIAN (PREMIUM SEARCH CONSOLE) -->
    <div class="max-w-2xl mx-auto mb-16">
        <form method="GET" action="{{ route('berita') }}">
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/40 p-2 flex items-center gap-2 border border-slate-100 focus-within:border-emerald-500 focus-within:ring-4 focus-within:ring-emerald-500/5 transition-all duration-300">
                <div class="relative flex-1 flex items-center pl-3">
                    <!-- Ikon Kaca Pembesar SVG -->
                    <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        placeholder="Cari judul berita atau topik hangat desa..." 
                        class="w-full pl-3 pr-4 py-3 text-sm rounded-xl focus:outline-none text-slate-700 bg-transparent placeholder-slate-400"
                    >
                </div>
                
                <div class="flex gap-2">
                    @if(request('search'))
                        <a href="{{ route('berita') }}" class="bg-slate-50 hover:bg-slate-100 text-slate-600 px-4 py-3 rounded-xl text-sm font-bold transition border border-slate-200/60">
                            Reset
                        </a>
                    @endif
                    <button 
                        type="submit" 
                        class="bg-slate-950 hover:bg-emerald-600 text-white px-5 py-3 rounded-xl text-sm font-extrabold shadow-md transition-all duration-300"
                    >
                        Cari
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- GRID BERITA (EDITORIAL STYLE) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

        @forelse($berita as $b)
            <div class="group bg-white rounded-[32px] overflow-hidden shadow-xl shadow-slate-200/20 hover:shadow-xl hover:shadow-slate-200/50 hover:-translate-y-1.5 transition-all duration-300 border border-slate-100 flex flex-col justify-between h-full">
                
                <div>
                    <!-- Container Foto Berita -->
                    <div class="relative h-56 w-full bg-slate-50 overflow-hidden">
                        @if($b->gambar)
                            <img
                                src="{{ asset('storage/' . $b->gambar) }}"
                                alt="{{ $b->judul }}"
                                loading="lazy"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                            >
                        @else
                            <!-- Placeholder Gambar Vektor Kosong -->
                            <div class="w-full h-full bg-gradient-to-br from-slate-100 to-slate-200 flex flex-col items-center justify-center text-slate-400 gap-2">
                                <svg class="w-10 h-10 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a1 1 0 011.414 0L16 17m0 0l2.586-2.586a1 1 0 011.414 0L21 18M9 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span class="text-[10px] uppercase tracking-widest font-bold text-slate-400">Gambar Belum Tersedia</span>
                            </div>
                        @endif

                        <!-- Floating Badges Kaca (Glassmorphism) -->
                        <div class="absolute bottom-4 left-4 bg-white/80 backdrop-blur-md px-3 py-1.5 rounded-xl text-[11px] font-bold text-slate-700 shadow-sm border border-white/20 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $b->created_at->diffForHumans() }}
                        </div>
                    </div>

                    <!-- Informasi Tulisan Content -->
                    <div class="p-6 sm:p-7 pb-2 space-y-3">
                        <h2 class="text-lg sm:text-xl font-black text-slate-800 line-clamp-2 group-hover:text-emerald-600 transition-colors duration-200 tracking-tight leading-snug">
                            {{ $b->judul }}
                        </h2>

                        <p class="text-slate-400 text-xs sm:text-sm leading-relaxed line-clamp-3 font-medium">
                            {{ strip_tags($b->isi) }}
                        </p>
                    </div>
                </div>

                <!-- Footer Tombol Aksi -->
                <div class="p-6 sm:p-7 pt-0 mt-4 border-t border-slate-50/80">
                    <a
                        href="{{ route('berita.show', $b->slug) }}"
                        class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 hover:text-emerald-700 group/btn transition-colors mt-4"
                    >
                        <span>Baca Selengkapnya</span>
                        <svg class="w-4 h-4 transform group-hover/btn:translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </a>
                </div>

            </div>
        @empty
            <!-- EMPTY STATE CONSOLE (SAAT DATA GA KETEMU) -->
            <div class="col-span-full">
                <div class="bg-white rounded-[32px] border border-slate-100 p-10 sm:p-14 text-center shadow-xl shadow-slate-100/40">
                    <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-slate-100">
                        <svg class="w-8 h-8 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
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

    <!-- PAGINASI INTEGRATED -->
    @if($berita->hasPages())
        <div class="mt-16 flex justify-center">
            <div class="bg-white p-2 rounded-2xl shadow-xl shadow-slate-200/40 border border-slate-100 max-w-full overflow-x-auto">
                {{ $berita->links() }}
            </div>
        </div>
    @endif

</section>

@endsection