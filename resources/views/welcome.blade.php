@extends('layouts.app')

@section('title', 'Beranda - Portal Resmi Desa Tutur | UMKM & Wisata Kecamatan Tutur')

@section('content')


{{-- ======================================= --}}
{{-- 1. HERO SECTION (NATURE & AMBER ACCENT) --}}
{{-- ======================================= --}}
<section id="hero" class="relative min-h-[92vh] flex items-center overflow-hidden border-b border-slate-900 bg-slate-950">
    
    {{-- FOTO LANSKAP UTAMA --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/bg-tutur.jpg') }}" 
             alt="Keindahan Desa Tutur" 
             class="w-full h-full object-cover object-center scale-105 motion-safe:animate-[subtle-zoom_20s_infinite_alternate]"
             onerror="this.src='https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=1600&auto=format&fit=crop'">
    </div>

    {{-- Grid bg overlay bawaan --}}
    <div class="absolute inset-0 grid-bg opacity-30 z-10"></div>

    {{-- GELAPKAN BACKGROUND (Overlay Gradasi Sinematik) --}}
    <div class="absolute inset-0 z-10 bg-gradient-to-r from-slate-950 via-slate-950/90 to-slate-950/40 lg:to-transparent"></div>
    <div class="absolute inset-0 z-10 bg-gradient-to-t from-slate-950 via-transparent to-transparent"></div>
    
    {{-- Blobs Efek Cahaya Sorot Ambient (Kiri Hijau, Kanan Emas) --}}
    <div class="absolute -top-40 -left-32 w-[500px] h-[500px] bg-emerald-600/15 rounded-full blur-[120px] ambient1 z-10"></div>
    <div class="absolute -bottom-20 right-0 w-96 h-96 bg-emerald-500/15 rounded-full blur-[120px] ambient2 z-10"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-20 py-20 lg:py-28">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-8 items-center">

            {{-- LEFT KONTEN --}}
            <div class="lg:col-span-7 space-y-7">
                {{-- Badge Amber --}}
                <div id="hero-badge">
                    <span class="inline-flex items-center gap-2 border border-emerald-500/30 bg-emerald-500/10 text-emerald-400 px-4 py-1.5 rounded-full text-[11px] font-bold tracking-widest uppercase backdrop-blur-md">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        Kecamatan Tutur · Kabupaten Pasuruan
                    </span>
                </div>

                {{-- Headline dengan Gradasi Emerald ke Amber --}}
                <div id="hero-headline" class="space-y-3">
                    <h1 class="text-4xl sm:text-5xl lg:text-[56px] font-black text-white leading-[1.1] tracking-tight drop-shadow-sm">
                        Gerbang Digital<br>
                        <span class="bg-gradient-to-r from-emerald-400 to-amber-400 text-transparent bg-clip-text drop-shadow-md">Desa Tutur</span>
                    </h1>
                    <p id="hero-desc" class="text-slate-300 text-base sm:text-lg leading-relaxed max-w-lg font-medium drop-shadow">
                        Temukan keindahan alam tersembunyi, dukung UMKM warga lokal, dan akses layanan informasi desa semua dalam satu platform modern.
                    </p>
                </div>

                {{-- CTA BUTTONS --}}
                <div id="hero-cta" class="flex flex-wrap gap-3">
                    {{-- Primary Button: Emerald Base, Amber Icon on Hover --}}
                    <a href="{{ route('wisata') }}" id="btn-wisata"
                       class="group magnetic inline-flex items-center gap-2.5 bg-gradient-to-r from-emerald-600 to-emerald-800 hover:from-emerald-500 hover:to-emerald-700 text-white font-black text-sm px-6 py-3.5 rounded-2xl shadow-xl shadow-emerald-900/40 transition-all duration-300 active:scale-[0.98]">
                        <svg class="w-4 h-4 text-white group-hover:text-emerald-300 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h2a2.5 2.5 0 002.5-2.5V8a2 2 0 00-2-2h-.5A2.5 2.5 0 0113 3.5V2"/></svg>
                        Jelajahi Wisata
                    </a>
                    {{-- Secondary Button: Glassmorphism with Amber Border --}}
                    <a href="{{ route('umkm') }}" id="btn-umkm"
                       class="group magnetic inline-flex items-center gap-2.5 bg-white/5 hover:bg-emerald-500/10 text-white border border-white/15 hover:border-emerald-500/50 font-bold text-sm px-6 py-3.5 rounded-2xl backdrop-blur-md transition-all duration-300">
                        <svg class="w-4 h-4 text-emerald-400 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        Katalog UMKM
                    </a>
                </div>

                {{-- SMART SEARCH --}}
                <div id="hero-search" class="max-w-lg">
                    <form id="smartSearchForm" action="{{ route('wisata') }}" method="GET"
                          class="flex items-center gap-2 p-1.5 bg-slate-900/70 backdrop-blur-xl border border-slate-700/50 rounded-2xl shadow-2xl focus-within:border-emerald-500/50 focus-within:ring-2 focus-within:ring-emerald-500/20 transition-all duration-500 group">
                        <div class="relative shrink-0">
                            <select id="searchType" onchange="updateSearchRoute()"
                                    class="h-full bg-slate-800 hover:bg-slate-700 text-emerald-400 text-xs font-bold rounded-xl pl-3 pr-8 py-3.5 border-0 focus:outline-none appearance-none cursor-pointer transition-colors">
                                <option value="wisata">🏕 Wisata</option>
                                <option value="umkm">🛍 UMKM</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-2 flex items-center">
                                <svg class="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </div>
                        </div>
                        <div class="flex-1 flex items-center gap-2.5 border-l border-slate-600/80 pl-3">
                            <svg class="w-4 h-4 text-slate-400 group-focus-within:text-emerald-400 transition-colors shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" name="search" id="searchInput" placeholder="Cari destinasi, wisata alam..."
                                   class="w-full bg-transparent text-white placeholder-slate-400 text-sm font-medium focus:outline-none py-2">
                        </div>
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-black text-xs px-5 py-3.5 rounded-xl transition-all duration-300 shadow-lg shadow-emerald-900/30 active:scale-[0.98] whitespace-nowrap">
                            Telusuri
                        </button>
                    </form>
                </div>

                {{-- STATS --}}
                <div id="hero-stats" class="grid grid-cols-3 gap-4 p-5 rounded-2xl bg-white/[0.02] border border-white/5 backdrop-blur-md max-w-md pt-5 hover:border-white/10 transition-colors">
                    <div class="space-y-1 group text-center border-r border-white/10 last:border-0">
                        <h3 class="stat-num text-2xl font-black text-emerald-400 group-hover:text-emerald-300 transition-colors">5+</h3>
                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Zona Wisata</p>
                    </div>
                    <div class="space-y-1 group text-center border-r border-white/10 last:border-0">
                        <h3 class="stat-num text-2xl font-black text-emerald-400 group-hover:text-emerald-300 transition-colors">40+</h3>
                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Mitra UMKM</p>
                    </div>
                    <div class="space-y-1 group text-center">
                        <h3 class="stat-num text-2xl font-black text-emerald-400 group-hover:text-emerald-300 transition-colors">100%</h3>
                        <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Lokal & Asli</p>
                    </div>
                </div>
            </div>

            {{-- RIGHT SECTION (Sengaja Kosong untuk Asimetris) --}}
            <div class="lg:col-span-5 hidden lg:block"></div>

        </div>
    </div>
</section>

{{-- ============================= --}}
{{-- 2. KEUNGGULAN / FITUR         --}}
{{-- ============================= --}}
<section class="bg-white py-16 lg:py-24 relative overflow-hidden">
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
                <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-800/5 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-800 group-hover:bg-emerald-800 group-hover:text-white flex items-center justify-center transition-all duration-400 mb-6 relative z-10 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-800 transition-colors mb-3 relative z-10">UMKM Terkurasi</h3>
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
<section class="bg-slate-50 py-16 lg:py-24 border-y border-slate-100 overflow-hidden">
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
                        <x-card-wisata :wisata="$wisata" />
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
<section class="bg-white py-16 lg:py-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4 gsap-up">
            <div>
                <span class="text-xs font-black text-emerald-800 uppercase tracking-widest bg-emerald-100/60 border border-emerald-200 px-3 py-1 rounded-lg">Karya Warga</span>
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 mt-3 tracking-tight">Etalase UMKM<br>Produk Kreatif Lokal</h2>
            </div>
            <a href="{{ route('umkm') }}" class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50 px-5 py-2.5 rounded-2xl text-sm font-bold shadow-sm text-slate-700 hover:text-emerald-800 transition-all duration-300 group">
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
                        <x-card-umkm :umkm="$umkm" />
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

<script>
    // Smart Search Routing
    function updateSearchRoute() {
        const type = document.getElementById('searchType').value;
        const form = document.getElementById('smartSearchForm');
        // Route prefix
        const baseUrl = "{{ url('/') }}";
        form.action = baseUrl + '/' + type;
        
        // Update placeholder
        const input = document.getElementById('searchInput');
        if(type === 'wisata') {
            input.placeholder = "Cari destinasi, wisata alam...";
        } else {
            input.placeholder = "Cari produk, nama usaha...";
        }
    }

    // Initialize Swipers when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        // Init Wisata Swiper
        if(document.querySelector('.wisata-swiper')) {
            new Swiper('.wisata-swiper', {
                slidesPerView: 1,
                spaceBetween: 20,
                loop: false,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    640: { slidesPerView: 2, spaceBetween: 24 },
                    1024: { slidesPerView: 3, spaceBetween: 32 },
                }
            });
        }

        // Init UMKM Swiper
        if(document.querySelector('.umkm-swiper')) {
            new Swiper('.umkm-swiper', {
                slidesPerView: 1,
                spaceBetween: 20,
                loop: false,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    640: { slidesPerView: 2, spaceBetween: 24 },
                    768: { slidesPerView: 3, spaceBetween: 24 },
                    1024: { slidesPerView: 4, spaceBetween: 24 },
                }
            });
        }
    });
</script>

@endsection