@extends('layouts.app')

@section('title', 'Beranda - Portal Resmi Desa Tutur | UMKM & Wisata Kecamatan Tutur')

@section('content')

<style>
    @keyframes ambientPulse {
        0%, 100% { transform: scale(1) translate(0, 0); opacity: 0.6; }
        50% { transform: scale(1.08) translate(3%, 4%); opacity: 0.8; }
    }
    @keyframes gradientMove {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    .ambient1 { animation: ambientPulse 9s ease-in-out infinite alternate; }
    .ambient2 { animation: ambientPulse 13s ease-in-out infinite alternate-reverse; }
    .hero-gradient-text {
        background: linear-gradient(135deg, #6ee7b7, #f59e0b, #6ee7b7);
        background-size: 200% 200%;
        animation: gradientMove 3.5s ease infinite;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .stat-num { font-variant-numeric: tabular-nums; }
    .grid-bg {
        background-image: linear-gradient(rgba(15,23,42,1) 1px, transparent 1px),
                          linear-gradient(90deg, rgba(15,23,42,1) 1px, transparent 1px);
        background-size: 48px 48px;
        mask-image: radial-gradient(ellipse 80% 60% at 50% 0%, #000 60%, transparent 100%);
    }
    .card-hover { transition: all 0.4s cubic-bezier(0.16,1,0.3,1); }
    .card-hover:hover { transform: translateY(-6px); box-shadow: 0 24px 50px rgba(0,0,0,0.08); }

    /* Swiper custom */
    .swiper-pagination-bullet { background: #94a3b8; opacity: 1; }
    .swiper-pagination-bullet-active { background: #d97706; transform: scaleX(2.5); border-radius: 4px; transition: all 0.3s; }
    .swiper-button-next, .swiper-button-prev {
        width: 44px; height: 44px;
        background: white; border-radius: 50%;
        box-shadow: 0 4px 20px rgba(0,0,0,0.10);
        border: 1px solid #e2e8f0;
        color: #475569 !important;
    }
    .swiper-button-next::after, .swiper-button-prev::after { font-size: 14px !important; font-weight: 900; }
    .swiper-button-disabled { opacity: 0 !important; }

    /* Hero word reveal */
    .hero-word { display: inline-block; overflow: hidden; }
    .hero-word-inner { display: inline-block; transform: translateY(110%); }
</style>

{{-- ============================= --}}
{{-- 1. HERO SECTION               --}}
{{-- ============================= --}}
<section id="hero" class="relative bg-slate-950 min-h-[92vh] flex items-center overflow-hidden border-b border-slate-900">
    {{-- Grid bg --}}
    <div class="absolute inset-0 grid-bg opacity-40"></div>
    {{-- Radial glows --}}
    <div class="gsap-glow absolute inset-0 bg-[radial-gradient(circle_at_65%_40%,rgba(16,185,129,0.14),transparent_55%)]"></div>
    <div class="gsap-glow absolute inset-0 bg-[radial-gradient(circle_at_20%_70%,rgba(20,184,166,0.09),transparent_50%)]" style="--delay:0.3s"></div>
    {{-- Blobs --}}
    <div class="absolute -top-40 -left-32 w-[500px] h-[500px] bg-emerald-800/8 rounded-full blur-[120px] ambient1"></div>
    <div class="absolute -bottom-20 right-0 w-96 h-96 bg-amber-500/8 rounded-full blur-[100px] ambient2"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-20 lg:py-28">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-8 items-center">

            {{-- LEFT CONTENT --}}
            <div class="lg:col-span-6 space-y-7">
                {{-- Badge --}}
                <div id="hero-badge" style="opacity:0; transform:translateY(20px)">
                    <span class="inline-flex items-center gap-2 border border-amber-500/25 bg-amber-500/8 text-amber-400 px-4 py-1.5 rounded-full text-[11px] font-bold tracking-widest uppercase backdrop-blur-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                        Kecamatan Tutur · Kabupaten Pasuruan
                    </span>
                </div>

                {{-- Headline --}}
                <div id="hero-headline" class="space-y-3" style="opacity:0">
                    <h1 class="text-4xl sm:text-5xl lg:text-[56px] font-black text-white leading-[1.1] tracking-tight">
                        Gerbang Digital<br>
                        <span class="hero-gradient-text">Desa Tutur</span>
                    </h1>
                    <p id="hero-desc" class="text-slate-400 text-base sm:text-lg leading-relaxed max-w-lg font-medium" style="opacity:0; transform:translateY(16px)">
                        Temukan keindahan alam tersembunyi, dukung UMKM warga lokal, dan akses layanan informasi desa semua dalam satu platform modern.
                    </p>
                </div>

                {{-- CTA BUTTONS --}}
                <div id="hero-cta" class="flex flex-wrap gap-3" style="opacity:0; transform:translateY(20px)">
                    <a href="{{ route('wisata') }}" id="btn-wisata"
                       class="magnetic inline-flex items-center gap-2.5 bg-gradient-to-r from-emerald-800 to-emerald-900 hover:from-emerald-800 hover:to-emerald-950 text-white font-black text-sm px-6 py-3.5 rounded-2xl shadow-xl shadow-emerald-900/30 transition-colors duration-300 active:scale-[0.98]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h2a2.5 2.5 0 002.5-2.5V8a2 2 0 00-2-2h-.5A2.5 2.5 0 0113 3.5V2"/></svg>
                        Jelajahi Wisata
                    </a>
                    <a href="{{ route('umkm') }}" id="btn-umkm"
                       class="magnetic inline-flex items-center gap-2.5 bg-white/8 hover:bg-white/12 text-white border border-white/15 font-bold text-sm px-6 py-3.5 rounded-2xl backdrop-blur-sm transition-colors duration-300 hover:border-amber-500/40">
                        <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        Katalog UMKM
                    </a>
                </div>

                {{-- SMART SEARCH --}}
                <div id="hero-search" class="max-w-lg" style="opacity:0; transform:translateY(20px)">
                    <form id="smartSearchForm" action="{{ route('wisata') }}" method="GET"
                          class="flex items-center gap-2 p-1.5 bg-slate-900/70 backdrop-blur-xl border border-slate-800/80 rounded-2xl shadow-2xl focus-within:border-emerald-800/50 focus-within:ring-2 focus-within:ring-emerald-800/10 transition-all duration-500">
                        <div class="relative shrink-0">
                            <select id="searchType" onchange="updateSearchRoute()"
                                    class="h-full bg-slate-800 text-slate-200 text-xs font-bold rounded-xl pl-3 pr-8 py-3.5 border-0 focus:outline-none appearance-none cursor-pointer">
                                <option value="wisata">🏕 Wisata</option>
                                <option value="umkm">🛍 UMKM</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center">
                                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                        <div class="flex-1 flex items-center gap-2.5 border-l border-slate-700/80 pl-3">
                            <svg class="w-4 h-4 text-emerald-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" name="search" id="searchInput" placeholder="Cari destinasi, wisata alam..."
                                   class="w-full bg-transparent text-white placeholder-slate-500 text-sm font-medium focus:outline-none py-2">
                        </div>
                        <button type="submit" class="bg-emerald-800 hover:bg-emerald-400 text-white font-black text-xs px-5 py-3.5 rounded-xl transition-all duration-300 shadow-lg shadow-emerald-800/20 active:scale-[0.98] whitespace-nowrap">
                            Telusuri
                        </button>
                    </form>
                </div>

                {{-- STATS --}}
                <div id="hero-stats" class="grid grid-cols-3 gap-4 pt-6 border-t border-slate-800/60 max-w-md" style="opacity:0; transform:translateY(20px)">
                    <div class="space-y-1 group">
                        <h3 class="stat-num gsap-counter text-2xl sm:text-3xl font-black text-white group-hover:text-amber-400 transition-colors"
                            data-target="{{ $wisatas->count() ?? 5 }}" data-suffix="+">5+</h3>
                        <p class="text-[10px] font-bold text-amber-400 uppercase tracking-widest">Zona Wisata</p>
                    </div>
                    <div class="space-y-1 group">
                        <h3 class="stat-num gsap-counter text-2xl sm:text-3xl font-black text-white group-hover:text-amber-400 transition-colors"
                            data-target="{{ $umkms->count() ?? 40 }}" data-suffix="+">40+</h3>
                        <p class="text-[10px] font-bold text-amber-400 uppercase tracking-widest">Mitra UMKM</p>
                    </div>
                    <div class="space-y-1 group">
                        <h3 class="stat-num text-2xl sm:text-3xl font-black text-white group-hover:text-amber-400 transition-colors">100%</h3>
                        <p class="text-[10px] font-bold text-amber-400 uppercase tracking-widest">Lokal & Asli</p>
                    </div>
                </div>
            </div>

            {{-- RIGHT: BENTO GRID --}}
            <div class="lg:col-span-6" id="hero-bento" style="opacity:0; transform:translateX(60px)">
                <div class="relative">
                    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-gradient-to-tr from-emerald-800/10 to-amber-500/8 rounded-full blur-[80px] -z-10"></div>
                    <div class="grid grid-cols-12 grid-rows-2 gap-3 h-[460px] sm:h-[500px]">

                        {{-- Main Photo: Wisata --}}
                        <div class="col-span-7 row-span-2 relative rounded-[28px] overflow-hidden border border-slate-800/60 shadow-2xl group">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/30 to-transparent z-10"></div>
                            <img src="{{ asset('images/danau biru.jpg') }}"
                                 alt="Wisata Alam Desa Tutur" loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000 ease-out"
                                 onerror="this.src='https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=600&auto=format&fit=crop'">
                            <div class="absolute bottom-0 left-0 right-0 p-6 z-20">
                                <span class="inline-block bg-amber-500/20 text-amber-300 border border-amber-500/30 backdrop-blur-md text-[9px] font-black px-2.5 py-0.5 rounded-md uppercase tracking-widest mb-2">Destinasi</span>
                                <h3 class="text-xl font-black text-white leading-tight">Pesona Alam<br>Kec. Tutur</h3>
                                <p class="text-slate-400 text-xs mt-1 font-medium">Kabupaten Pasuruan, Jawa Timur</p>
                            </div>
                        </div>

                        {{-- Top Right: UMKM --}}
                        <div class="col-span-5 row-span-1 relative rounded-[28px] overflow-hidden border border-slate-800/60 shadow-xl group">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent z-10"></div>
                            <img src="{{ asset('images/umkm-desa.jpg') }}"
                                 alt="Produk UMKM Desa Tutur" loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000 ease-out"
                                 onerror="this.src='https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=600&auto=format&fit=crop'">
                            <div class="absolute bottom-4 left-4 z-20">
                                <h3 class="text-sm font-black text-white leading-snug">Produk UMKM</h3>
                                <p class="text-amber-400 text-[10px] font-bold">Karya Warga Lokal</p>
                            </div>
                        </div>

                        {{-- Bottom Right: Info Card --}}
                        <div class="col-span-5 row-span-1 bg-slate-900/90 backdrop-blur-xl border border-slate-700/40 rounded-[28px] p-5 flex flex-col justify-between relative overflow-hidden group hover:border-emerald-800/30 transition-colors duration-500 cursor-default">
                            <div class="absolute -right-4 -bottom-4 w-24 h-24 bg-emerald-800/10 rounded-full blur-xl group-hover:bg-emerald-800/20 transition-all duration-700"></div>
                            <div class="flex items-start justify-between">
                                <div class="w-10 h-10 rounded-2xl bg-slate-800 border border-slate-700/50 flex items-center justify-center group-hover:-translate-y-1 transition-transform duration-500">
                                    <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse mt-1"></span>
                            </div>
                            <div class="relative z-10">
                                <p class="text-[9px] text-slate-500 font-extrabold uppercase tracking-widest mb-1">Lokasi Desa</p>
                                <p class="text-sm font-black text-white leading-snug">Kec. Tutur,<br><span class="text-amber-400">Kab. Pasuruan</span></p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ============================= --}}
{{-- 2. KEUNGGULAN / FITUR         --}}
{{-- ============================= --}}
<section class="bg-white py-24 relative overflow-hidden">
    <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-emerald-200 to-transparent"></div>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto space-y-3 mb-16 gsap-up">
            <span class="inline-block text-xs font-black text-emerald-800 uppercase tracking-widest bg-emerald-50 border border-emerald-100 px-4 py-1.5 rounded-full">Keunggulan Portal</span>
            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">Sinergi Digital,<br>Penggerak Ekonomi Desa</h2>
            <p class="text-slate-500 text-sm font-medium leading-relaxed">Platform tunggal yang menghubungkan wisatawan, pembeli, dan warga dengan potensi asli Desa Tutur.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6 gsap-stagger">
            <div class="gsap-item card-hover group bg-gradient-to-b from-slate-50 to-white border border-slate-100 rounded-3xl p-8 relative overflow-hidden" style="opacity:0; transform:translateY(40px)">
                <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-800/5 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 group-hover:bg-emerald-800 group-hover:text-white flex items-center justify-center transition-all duration-400 mb-6 relative z-10 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h2a2.5 2.5 0 002.5-2.5V8a2 2 0 00-2-2h-.5A2.5 2.5 0 0113 3.5V2"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-800 transition-colors mb-3 relative z-10">Ekowisata Berkelanjutan</h3>
                <p class="text-slate-500 text-sm leading-relaxed font-medium relative z-10">Destinasi alam asli yang dikelola penuh oleh Pokdarwis demi menjaga keasrian ekosistem dan kelestarian lingkungan.</p>
            </div>

            <div class="gsap-item card-hover group bg-gradient-to-b from-slate-50 to-white border border-slate-100 rounded-3xl p-8 relative overflow-hidden" style="opacity:0; transform:translateY(40px)">
                <div class="absolute top-0 right-0 w-32 h-32 bg-amber-500/5 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 group-hover:bg-amber-500 group-hover:text-white flex items-center justify-center transition-all duration-400 mb-6 relative z-10 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 group-hover:text-amber-600 transition-colors mb-3 relative z-10">UMKM Terkurasi</h3>
                <p class="text-slate-500 text-sm leading-relaxed font-medium relative z-10">Produk kuliner, kerajinan, dan komoditas unggulan diproduksi langsung oleh warga lokal secara otentik tanpa perantara.</p>
            </div>

            <div class="gsap-item card-hover group bg-gradient-to-b from-slate-50 to-white border border-slate-100 rounded-3xl p-8 relative overflow-hidden" style="opacity:0; transform:translateY(40px)">
                <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-800/5 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 group-hover:bg-emerald-800 group-hover:text-white flex items-center justify-center transition-all duration-400 mb-6 relative z-10 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-800 transition-colors mb-3 relative z-10">Aspirasi Terbuka</h3>
                <p class="text-slate-500 text-sm leading-relaxed font-medium relative z-10">Warga bisa melaporkan keluhan, aspirasi, dan saran pembangunan langsung ke pemerintah desa secara transparan.</p>
            </div>
        </div>
    </div>
</section>

{{-- ============================= --}}
{{-- 3. WISATA SWIPER SECTION      --}}
{{-- ============================= --}}
<section class="bg-slate-50 py-24 border-y border-slate-100 overflow-hidden">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4 gsap-up">
            <div>
                <span class="text-xs font-black text-emerald-800 uppercase tracking-widest bg-emerald-100/60 border border-emerald-200 px-3 py-1 rounded-lg">Eksplorasi Alam</span>
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 mt-3 tracking-tight">Jelajahi Ragam<br>Destinasi Wisata Desa</h2>
            </div>
            <a href="{{ route('wisata') }}" class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50 px-5 py-2.5 rounded-2xl text-sm font-bold shadow-sm text-slate-700 hover:text-emerald-800 transition-all duration-300 group">
                Lihat Semua
                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if($wisatas->count())
        <div class="relative gsap-up" data-delay="0.15">
            <div class="swiper wisata-swiper pb-12">
                <div class="swiper-wrapper">
                    @foreach($wisatas as $wisata)
                    <div class="swiper-slide !h-auto">
                        <div class="card-hover group bg-white border border-slate-200/60 rounded-3xl overflow-hidden shadow-sm flex flex-col h-full">
                            <div class="relative overflow-hidden bg-slate-100 aspect-[4/3]">
                                <img src="{{ $wisata->foto ? asset('storage/' . $wisata->foto) : '' }}"
                                     alt="{{ $wisata->nama_wisata }}" loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                                     onerror="this.src='https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=800'">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                @if($wisata->kategori)
                                <span class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm text-slate-800 text-[10px] font-black px-2.5 py-1 rounded-lg border border-slate-200/60 uppercase tracking-wider shadow-sm">{{ $wisata->kategori }}</span>
                                @endif
                                @if($wisata->harga > 0)
                                <span class="absolute top-4 right-4 bg-amber-500 text-white text-[10px] font-black px-2.5 py-1 rounded-lg shadow-sm">Rp {{ number_format($wisata->harga, 0, ',', '.') }}</span>
                                @else
                                <span class="absolute top-4 right-4 bg-emerald-800 text-white text-[10px] font-black px-2.5 py-1 rounded-lg shadow-sm">Gratis</span>
                                @endif
                            </div>
                            <div class="p-6 flex flex-col flex-1">
                                <div class="flex-1 space-y-1.5 mb-5">
                                    <h3 class="text-lg font-black text-slate-900 group-hover:text-emerald-800 transition-colors line-clamp-1">{{ $wisata->nama_wisata }}</h3>
                                    <p class="text-slate-500 text-sm line-clamp-2 leading-relaxed font-medium">{{ $wisata->deskripsi }}</p>
                                </div>
                                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                                    @if($wisata->jam_buka)
                                    <span class="flex items-center gap-1.5 text-xs font-bold text-slate-400">
                                        <svg class="w-3.5 h-3.5 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        {{ $wisata->jam_buka }}
                                    </span>
                                    @endif
                                    <a href="{{ route('wisata.show', $wisata->id) }}" class="ml-auto text-xs font-black text-emerald-800 bg-emerald-50 hover:bg-emerald-800 hover:text-white px-4 py-2 rounded-xl transition-all duration-300 whitespace-nowrap">
                                        Lihat Detail →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="swiper-pagination mt-6"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
        @else
        <div class="flex flex-col items-center justify-center py-24 text-center px-4">
            <div class="w-24 h-24 mb-6 rounded-full bg-slate-100 flex items-center justify-center">
                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h2a2.5 2.5 0 002.5-2.5V8a2 2 0 00-2-2h-.5A2.5 2.5 0 0113 3.5V2"/></svg>
            </div>
            <h3 class="text-xl font-black text-slate-800 mb-2">Belum Ada Destinasi</h3>
            <p class="text-slate-500 text-sm font-medium max-w-sm">Data destinasi wisata sedang dalam tahap penyusunan oleh pengelola. Silakan kembali lagi nanti.</p>
        </div>
        @endif
    </div>
</section>

{{-- ============================= --}}
{{-- 4. UMKM SWIPER SECTION        --}}
{{-- ============================= --}}
<section class="bg-white py-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4 gsap-up">
            <div>
                <span class="text-xs font-black text-amber-700 uppercase tracking-widest bg-amber-50 border border-amber-200 px-3 py-1 rounded-lg">Karya Warga</span>
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 mt-3 tracking-tight">Etalase UMKM<br>Produk Kreatif Lokal</h2>
            </div>
            <a href="{{ route('umkm') }}" class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:border-amber-300 hover:bg-amber-50 px-5 py-2.5 rounded-2xl text-sm font-bold shadow-sm text-slate-700 hover:text-amber-600 transition-all duration-300 group">
                Semua Produk
                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if($umkms->count())
        <div class="relative gsap-up" data-delay="0.15">
            <div class="swiper umkm-swiper pb-12">
                <div class="swiper-wrapper">
                    @foreach($umkms as $umkm)
                    <div class="swiper-slide !h-auto">
                        <div class="card-hover group bg-white border border-slate-200/60 rounded-3xl overflow-hidden shadow-sm flex flex-col h-full">
                            <div class="relative overflow-hidden bg-slate-100 aspect-[4/3]">
                                <img src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : '' }}"
                                     alt="{{ $umkm->nama_umkm }}" loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                                     onerror="this.src='https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=800'">
                                @if($umkm->kategori)
                                <span class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm text-slate-800 text-[10px] font-black px-2.5 py-1 rounded-lg border border-slate-200/60 uppercase tracking-wider shadow-sm">{{ $umkm->kategori }}</span>
                                @endif
                            </div>
                            <div class="p-6 flex flex-col flex-1">
                                <div class="flex-1 space-y-1.5 mb-5">
                                    <h3 class="text-lg font-black text-slate-900 group-hover:text-amber-600 transition-colors line-clamp-1">{{ $umkm->nama_umkm }}</h3>
                                    <p class="text-slate-500 text-sm line-clamp-2 leading-relaxed font-medium">{{ \Illuminate\Support\Str::limit($umkm->deskripsi, 90) }}</p>
                                </div>
                                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 truncate">
                                        <svg class="w-3.5 h-3.5 text-slate-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        {{ \Illuminate\Support\Str::limit($umkm->nama_pemilik ?? $umkm->pemilik, 14) }}
                                    </span>
                                    <a href="{{ route('umkm.show', $umkm->id) }}" class="text-xs font-black text-amber-700 bg-amber-50 hover:bg-amber-600 hover:text-white px-4 py-2 rounded-xl transition-all duration-300 whitespace-nowrap">
                                        Lihat Produk →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="swiper-pagination mt-6"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </div>
        @else
        <div class="flex flex-col items-center justify-center py-24 text-center px-4">
            <div class="w-24 h-24 mb-6 rounded-full bg-slate-100 flex items-center justify-center">
                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <h3 class="text-xl font-black text-slate-800 mb-2">Etalase Masih Kosong</h3>
            <p class="text-slate-500 text-sm font-medium max-w-sm">Belum ada produk UMKM yang dipublikasikan. Pelaku usaha dapat mendaftarkan produknya melalui admin.</p>
        </div>
        @endif
    </div>
</section>

{{-- ============================= --}}
{{-- 5. BERITA TERBARU             --}}
{{-- ============================= --}}
@if(isset($beritas) && $beritas->count())
<section class="bg-slate-50 py-24 border-t border-slate-100">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4 gsap-up">
            <div>
                <span class="text-xs font-black text-slate-600 uppercase tracking-widest bg-slate-100 border border-slate-200 px-3 py-1 rounded-lg">Info Terkini</span>
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 mt-3 tracking-tight">Kabar Berita Desa</h2>
            </div>
            <a href="{{ route('berita') }}" class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-900 hover:text-white hover:border-slate-900 px-5 py-2.5 rounded-2xl text-sm font-bold shadow-sm text-slate-700 transition-all duration-300 group">
                Semua Berita
                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 gsap-stagger">
            @foreach($beritas->take(3) as $index => $berita)
            <a href="{{ route('berita.show', $berita->slug) }}"
               class="gsap-item card-hover group block bg-white border border-slate-200/60 rounded-3xl overflow-hidden shadow-sm"
               style="opacity:0; transform:translateY(40px)">
                @if($berita->foto)
                <div class="relative overflow-hidden bg-slate-100 aspect-[16/9]">
                    <img src="{{ asset('storage/' . $berita->foto) }}" alt="{{ $berita->judul }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                </div>
                @endif
                <div class="p-6 space-y-3">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $berita->created_at->format('d M Y') }}</p>
                    <h3 class="font-black text-slate-900 group-hover:text-emerald-800 transition-colors line-clamp-2 leading-snug">{{ $berita->judul }}</h3>
                    <p class="text-slate-500 text-sm line-clamp-2 font-medium leading-relaxed">{{ \Illuminate\Support\Str::limit(strip_tags($berita->konten), 100) }}</p>
                    <span class="inline-flex items-center gap-1.5 text-xs font-black text-emerald-800">Baca Selengkapnya <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============================= --}}
{{-- 6. CTA BANNER                 --}}
{{-- ============================= --}}
<section class="bg-white py-16 sm:py-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 gsap-scale">
        <div class="relative bg-slate-950 rounded-[32px] overflow-hidden border border-slate-800 shadow-2xl">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(16,185,129,0.12),transparent_45%)]"></div>
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_right,rgba(20,184,166,0.08),transparent_45%)]"></div>
            <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-emerald-800/50 to-transparent"></div>

            <div class="relative z-10 grid lg:grid-cols-12 gap-8 items-center p-8 sm:p-12 lg:p-16">
                <div class="lg:col-span-7 space-y-4">
                    <span class="inline-block text-[10px] font-black text-emerald-400 uppercase tracking-widest border border-emerald-800/20 bg-emerald-800/8 px-3 py-1 rounded-full">Bergabung Bersama Kami</span>
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white leading-tight">Kembangkan Usaha Anda<br>Bersama <span class="text-amber-400">Digitalisasi Desa</span></h2>
                    <p class="text-slate-400 text-sm sm:text-base font-medium max-w-xl leading-relaxed">Pelaku UMKM Desa Tutur? Daftarkan produk kuliner, kerajinan, atau komoditas unggulan Anda secara gratis dan jangkau lebih banyak pembeli.</p>
                </div>
                <div class="lg:col-span-5 flex flex-col sm:flex-row lg:flex-col gap-3">
                    <a href="https://wa.me/6285655555555?text=Halo%2C%20saya%20ingin%20mendaftarkan%20UMKM%20di%20Portal%20Desa%20Tutur" target="_blank"
                       class="magnetic inline-flex items-center justify-center gap-2.5 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-white font-black px-7 py-4 rounded-2xl shadow-xl shadow-amber-500/25 transition-colors duration-300 active:scale-[0.98] text-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        Daftar UMKM via WhatsApp
                    </a>
                    <a href="{{ route('lapor.index') }}"
                       class="magnetic inline-flex items-center justify-center gap-2.5 bg-white/8 hover:bg-white/15 border border-white/15 text-white font-bold px-7 py-4 rounded-2xl transition-colors duration-300 text-sm backdrop-blur-sm">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6"/></svg>
                        Lapor / Aspirasi Warga
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Smart Search
    const searchForm = document.getElementById('smartSearchForm');
    const searchType = document.getElementById('searchType');
    const searchInput = document.getElementById('searchInput');
    const placeholders = { wisata: 'Cari destinasi, wisata alam, spot foto...', umkm: 'Cari kerajinan lokal, kuliner khas...' };
    function updateSearchRoute() {
        const val = searchType.value;
        searchForm.action = val === 'wisata' ? "{{ route('wisata') }}" : "{{ route('umkm') }}";
        searchInput.placeholder = placeholders[val];
    }
    searchType.addEventListener('change', updateSearchRoute);
    updateSearchRoute();

    // ============================================================
    // GSAP HERO CINEMATIC ENTRANCE
    // ============================================================
    document.addEventListener('DOMContentLoaded', () => {
        const heroTl = gsap.timeline({ delay: 0.15 });

        // Badge
        heroTl.to('#hero-badge', {
            opacity: 1, y: 0, duration: 0.4, ease: 'power3.out'
        })
        // Headline
        .to('#hero-headline', {
            opacity: 1, duration: 0.01
        }, '-=0.15')
        .from('#hero-headline h1', {
            y: 40, opacity: 0, duration: 0.5, ease: 'power3.out'
        }, '<')
        // Description
        .to('#hero-desc', {
            opacity: 1, y: 0, duration: 0.5, ease: 'power3.out'
        }, '-=0.35')
        // CTA
        .to('#hero-cta', {
            opacity: 1, y: 0, duration: 0.5, ease: 'power3.out'
        }, '-=0.35')
        // Search
        .to('#hero-search', {
            opacity: 1, y: 0, duration: 0.5, ease: 'power3.out'
        }, '-=0.35')
        // Stats
        .to('#hero-stats', {
            opacity: 1, y: 0, duration: 0.5, ease: 'power3.out'
        }, '-=0.35')
        // Bento grid from right
        .to('#hero-bento', {
            opacity: 1, x: 0, duration: 0.7, ease: 'power3.out'
        }, 0.2);

        // Continuous floating effect (breathing) after entrance
        gsap.to('#hero-bento .col-span-7', {
            y: -8,
            duration: 3,
            ease: 'sine.inOut',
            yoyo: true,
            repeat: -1,
            delay: 1.5
        });
        gsap.to('#hero-bento .col-span-5.row-span-1:first-of-type', {
            y: -6,
            duration: 2.5,
            ease: 'sine.inOut',
            yoyo: true,
            repeat: -1,
            delay: 1.2
        });

        // Magnetic buttons on hero
        document.querySelectorAll('.magnetic').forEach(btn => {
            btn.addEventListener('mousemove', e => {
                const rect = btn.getBoundingClientRect();
                const x = (e.clientX - rect.left - rect.width / 2) * 0.3;
                const y = (e.clientY - rect.top - rect.height / 2) * 0.3;
                gsap.to(btn, { x, y, duration: 0.4, ease: 'power2.out' });
            });
            btn.addEventListener('mouseleave', () => {
                gsap.to(btn, { x: 0, y: 0, duration: 0.6, ease: 'elastic.out(1,0.5)' });
            });
        });
    });

    // ============================================================
    // SWIPER INIT
    // ============================================================
    document.addEventListener('DOMContentLoaded', () => {
        const swiperConfig = {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: false,
            grabCursor: true,
            pagination: { el: '.swiper-pagination', clickable: true, dynamicBullets: true },
            navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
            breakpoints: {
                640:  { slidesPerView: 2 },
                1024: { slidesPerView: 3 }
            }
        };

        new Swiper('.wisata-swiper', swiperConfig);
        new Swiper('.umkm-swiper', { ...swiperConfig,
            pagination: { el: '.umkm-swiper .swiper-pagination', clickable: true, dynamicBullets: true },
            navigation: { nextEl: '.umkm-swiper .swiper-button-next', prevEl: '.umkm-swiper .swiper-button-prev' }
        });
    });
</script>

@endsection





