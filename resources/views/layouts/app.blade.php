<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Portal Resmi Desa Tutur - Gerbang digital informasi publik, UMKM lokal, dan destinasi wisata Kecamatan Tutur, Kabupaten Pasuruan, Jawa Timur.">
    <meta name="keywords" content="Desa Tutur, UMKM Tutur, Wisata Tutur, Pasuruan, Jawa Timur, Portal Desa">
    <meta property="og:title" content="Portal Resmi Desa Tutur">
    <meta property="og:description" content="Gerbang digital UMKM & Wisata Kecamatan Tutur">
    <meta property="og:type" content="website">

    @vite('resources/css/app.css')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,300;0,14..32,400;0,14..32,500;0,14..32,600;0,14..32,700;1,14..32,400&family=Plus+Jakarta+Sans:wght@500;600;700;800;900&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    @livewireStyles

    <title>@yield('title', 'Portal Resmi Desa Tutur - UMKM & Wisata Kecamatan Tutur')</title>

    <style>
        /* === BASE === */
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }

        /* === SCROLLBAR === */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #10b981; border-radius: 99px; }

        /* === NAVBAR SCROLL === */
        .navbar-scrolled {
            background: rgba(255,255,255,0.98) !important;
            box-shadow: 0 4px 30px rgba(0,0,0,0.06) !important;
        }

        /* === BACK TO TOP === */
        #back-to-top {
            opacity: 0;
            transform: translateY(12px);
            pointer-events: none;
            transition: all 0.3s cubic-bezier(0.16,1,0.3,1);
        }
        #back-to-top.visible {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        /* === GRADIENT ANIMATION === */
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        .animate-gradient-x {
            background-size: 200% 200%;
            animation: gradientShift 4s ease infinite;
        }

        /* === NAV LINK ACTIVE === */
        .nav-link {
            position: relative;
            padding-bottom: 2px;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #10b981;
            border-radius: 2px;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        .nav-link.active { color: #059669; }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col antialiased selection:bg-emerald-500 selection:text-white" x-data="{ mobileMenuOpen: false }">

    {{-- ===== NAVBAR ===== --}}
    <nav id="navbar" class="sticky top-0 z-50 backdrop-blur-xl bg-white/90 border-b border-slate-200/50 transition-all duration-500">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[72px]">

                {{-- LOGO --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-lg shadow-emerald-500/25 group-hover:scale-105 transition-transform duration-300">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <p class="font-black text-slate-900 text-[15px] tracking-tight group-hover:text-emerald-600 transition-colors">Desa Tutur</p>
                        <p class="text-[10px] font-semibold text-slate-400 tracking-widest uppercase">Kec. Tutur · Pasuruan</p>
                    </div>
                </a>

                {{-- DESKTOP NAV --}}
                <div class="hidden lg:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="nav-link px-3 py-2 text-sm font-semibold rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition-all {{ request()->routeIs('home') ? 'text-emerald-600 active' : 'text-slate-600' }}">Beranda</a>
                    <a href="{{ route('profil') }}" class="nav-link px-3 py-2 text-sm font-semibold rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition-all {{ request()->routeIs('profil') ? 'text-emerald-600 active' : 'text-slate-600' }}">Profil</a>
                    <a href="{{ route('struktur') }}" class="nav-link px-3 py-2 text-sm font-semibold rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition-all {{ request()->routeIs('struktur') ? 'text-emerald-600 active' : 'text-slate-600' }}">Aparatur</a>
                    <a href="{{ route('umkm') }}" class="nav-link px-3 py-2 text-sm font-semibold rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition-all {{ request()->routeIs('umkm*') ? 'text-emerald-600 active' : 'text-slate-600' }}">Katalog UMKM</a>
                    <a href="{{ route('wisata') }}" class="nav-link px-3 py-2 text-sm font-semibold rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition-all {{ request()->routeIs('wisata*') ? 'text-emerald-600 active' : 'text-slate-600' }}">Wisata</a>
                    <a href="{{ route('berita') }}" class="nav-link px-3 py-2 text-sm font-semibold rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition-all {{ request()->routeIs('berita*') ? 'text-emerald-600 active' : 'text-slate-600' }}">Berita</a>

                    <a href="{{ route('lapor.index') }}" class="ml-2 inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-bold px-4 py-2 rounded-xl shadow-md shadow-emerald-500/20 transition-all duration-200 hover:scale-[1.02] active:scale-[0.98] {{ request()->routeIs('lapor*') ? 'ring-2 ring-emerald-300' : '' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        Lapor Desa
                    </a>
                </div>

                {{-- DESKTOP AUTH --}}
                <div class="hidden lg:flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-slate-900 hover:bg-slate-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow transition duration-200 flex items-center gap-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            Dashboard
                        </a>
                        <form method="POST" action="/logout" class="inline">
                            @csrf
                            <button type="submit" class="text-xs font-bold text-rose-500 hover:text-rose-600 transition px-2 py-1 rounded-lg hover:bg-rose-50">Keluar</button>
                        </form>
                    @else
                        <a href="/login" class="text-xs font-semibold text-slate-500 hover:text-emerald-600 transition px-2 py-1">Login Staf</a>
                    @endauth
                </div>

                {{-- MOBILE TOGGLE --}}
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2.5 rounded-xl text-slate-700 hover:bg-slate-100 transition focus:outline-none">
                    <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- MOBILE MENU --}}
        <div x-show="mobileMenuOpen"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="lg:hidden border-t border-slate-100 bg-white px-4 py-4 space-y-1 shadow-xl">
            <a href="{{ route('home') }}" @click="mobileMenuOpen=false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-700 hover:bg-slate-50' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Beranda
            </a>
            <a href="{{ route('profil') }}" @click="mobileMenuOpen=false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('profil') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-700 hover:bg-slate-50' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Profil Desa
            </a>
            <a href="{{ route('struktur') }}" @click="mobileMenuOpen=false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('struktur') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-700 hover:bg-slate-50' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Aparatur Desa
            </a>
            <a href="{{ route('umkm') }}" @click="mobileMenuOpen=false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('umkm*') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-700 hover:bg-slate-50' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                Katalog UMKM
            </a>
            <a href="{{ route('wisata') }}" @click="mobileMenuOpen=false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('wisata*') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-700 hover:bg-slate-50' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h2a2.5 2.5 0 002.5-2.5V8a2 2 0 00-2-2h-.5A2.5 2.5 0 0113 3.5V2"/></svg>
                Wisata Desa
            </a>
            <a href="{{ route('berita') }}" @click="mobileMenuOpen=false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('berita*') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-700 hover:bg-slate-50' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                Kabar Berita
            </a>
            <div class="pt-3 border-t border-slate-100">
                <a href="{{ route('lapor.index') }}" @click="mobileMenuOpen=false" class="flex items-center justify-center gap-2 w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm py-3 rounded-xl transition shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                    Lapor Desa
                </a>
                @auth
                    <div class="flex gap-2 mt-2">
                        <a href="{{ route('dashboard') }}" class="flex-1 block bg-slate-900 text-white text-center font-bold text-sm py-2.5 rounded-xl">Dashboard</a>
                        <form method="POST" action="/logout" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full text-center font-bold text-sm text-rose-500 py-2.5 rounded-xl bg-rose-50 border border-rose-100">Keluar</button>
                        </form>
                    </div>
                @else
                    <a href="/login" class="block mt-2 text-center text-sm font-semibold text-slate-500 hover:text-emerald-600 py-2 transition">Login Staf Desa</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 w-full">
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-slate-950 text-slate-400 border-t-4 border-emerald-500">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">

            {{-- Top Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8">

                {{-- Branding (wide) --}}
                <div class="lg:col-span-4 space-y-5">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-lg shadow-emerald-500/20 shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-black text-white tracking-tight">Portal Desa Tutur</h2>
                            <p class="text-xs text-slate-500 font-medium">Kecamatan Tutur · Kab. Pasuruan</p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-500 leading-relaxed max-w-sm">
                        Infrastruktur digital penunjang ekonomi kreatif warga dan transparansi informasi publik. Mewujudkan tata kelola desa yang akuntabel, modern, dan berdaya saing.
                    </p>
                    <div class="flex items-center gap-1 pt-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="text-xs font-semibold text-emerald-400">Portal aktif & terus diperbarui</span>
                    </div>
                </div>

                {{-- Tautan Pintar --}}
                <div class="lg:col-span-3 space-y-5">
                    <h3 class="text-sm font-black text-white uppercase tracking-widest flex items-center gap-2">
                        <span class="w-1 h-4 bg-emerald-500 rounded-full"></span>
                        Navigasi
                    </h3>
                    <ul class="space-y-2.5">
                        <li><a href="{{ route('home') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-400 hover:translate-x-1 transition-all duration-200 inline-flex items-center gap-2"><span class="text-emerald-600/60">→</span> Beranda</a></li>
                        <li><a href="{{ route('profil') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-400 hover:translate-x-1 transition-all duration-200 inline-flex items-center gap-2"><span class="text-emerald-600/60">→</span> Profil Wilayah</a></li>
                        <li><a href="{{ route('struktur') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-400 hover:translate-x-1 transition-all duration-200 inline-flex items-center gap-2"><span class="text-emerald-600/60">→</span> Aparatur Desa</a></li>
                        <li><a href="{{ route('umkm') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-400 hover:translate-x-1 transition-all duration-200 inline-flex items-center gap-2"><span class="text-emerald-600/60">→</span> Sentra UMKM</a></li>
                        <li><a href="{{ route('wisata') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-400 hover:translate-x-1 transition-all duration-200 inline-flex items-center gap-2"><span class="text-emerald-600/60">→</span> Destinasi Wisata</a></li>
                        <li><a href="{{ route('berita') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-400 hover:translate-x-1 transition-all duration-200 inline-flex items-center gap-2"><span class="text-emerald-600/60">→</span> Kabar Berita</a></li>
                    </ul>
                </div>

                {{-- Layanan --}}
                <div class="lg:col-span-2 space-y-5">
                    <h3 class="text-sm font-black text-white uppercase tracking-widest flex items-center gap-2">
                        <span class="w-1 h-4 bg-teal-400 rounded-full"></span>
                        Layanan
                    </h3>
                    <ul class="space-y-2.5">
                        <li>
                            <a href="{{ route('lapor.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-emerald-400 hover:text-emerald-300 transition-colors duration-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6"/></svg>
                                Lapor / Aspirasi
                            </a>
                        </li>
                        <li><a href="{{ route('umkm') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-400 transition-colors">Daftar UMKM Baru</a></li>
                        <li><a href="{{ route('wisata') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-400 transition-colors">Info Wisata</a></li>
                    </ul>
                </div>

                {{-- Kontak --}}
                <div class="lg:col-span-3 space-y-5">
                    <h3 class="text-sm font-black text-white uppercase tracking-widest flex items-center gap-2">
                        <span class="w-1 h-4 bg-emerald-500 rounded-full"></span>
                        Kontak
                    </h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-slate-800 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <span class="text-sm text-slate-500 leading-relaxed">Jl. Raya Tutur, Kecamatan Tutur, Kabupaten Pasuruan, Jawa Timur</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-slate-800 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </div>
                            <a href="https://wa.me/6285655555555" target="_blank" class="text-sm text-slate-500 hover:text-emerald-400 transition-colors">+62 856-5555-5555</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-slate-800 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <a href="mailto:tutur@pasuruan.go.id" class="text-sm text-slate-500 hover:text-emerald-400 transition-colors">tutur@pasuruan.go.id</a>
                        </li>
                    </ul>
                </div>

            </div>

            {{-- Footer Bottom --}}
            <div class="mt-12 pt-8 border-t border-slate-800/60 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-slate-600 text-xs font-medium text-center sm:text-left">
                    &copy; {{ date('Y') }} Pemerintah Desa Tutur, Kecamatan Tutur, Kabupaten Pasuruan. Hak Cipta Dilindungi Undang-Undang.
                </p>
                <p class="text-slate-700 text-xs font-semibold flex items-center gap-1.5">
                    Dibangun dengan <span class="text-rose-400">♥</span> untuk warga Desa Tutur
                </p>
            </div>

        </div>
    </footer>

    {{-- FLOATING WHATSAPP --}}
    <a href="https://wa.me/6285655555555?text=Halo%2C%20saya%20ingin%20bertanya%20tentang%20Desa%20Tutur" target="_blank" aria-label="Chat WhatsApp Admin Desa" title="Hubungi Admin Desa"
       class="fixed bottom-20 right-5 sm:bottom-8 sm:right-8 w-14 h-14 rounded-full bg-[#25D366] text-white flex items-center justify-center shadow-xl shadow-green-500/30 hover:scale-110 active:scale-95 transition-all duration-300 z-50 group">
        <svg class="w-7 h-7 group-hover:rotate-12 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>

    {{-- BACK TO TOP --}}
    <button id="back-to-top" onclick="window.scrollTo({top:0,behavior:'smooth'})" aria-label="Kembali ke atas"
            class="fixed bottom-5 right-5 sm:bottom-8 sm:right-8 w-11 h-11 rounded-full bg-slate-900 hover:bg-emerald-600 text-white flex items-center justify-center shadow-lg transition-all duration-300 z-40">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
    </button>

    @livewireScripts

    <script>
        // Init Lucide Icons
        lucide.createIcons();
        document.addEventListener('livewire:init', () => {
            Livewire.hook('morph.updated', () => { lucide.createIcons(); });
        });

        // Navbar scroll effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('navbar-scrolled', window.scrollY > 40);
        });

        // Back to top
        const btt = document.getElementById('back-to-top');
        window.addEventListener('scroll', () => {
            btt.classList.toggle('visible', window.scrollY > 400);
        });
    </script>

</body>
</html>