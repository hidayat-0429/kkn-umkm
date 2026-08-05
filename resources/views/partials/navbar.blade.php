    <nav id="navbar" class="sticky top-0 z-50 backdrop-blur-xl bg-white/80 border-b border-slate-200/50 transition-all duration-500 ease-out">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="nav-inner flex items-center justify-between h-[76px] transition-all duration-500 ease-out">

                {{-- LOGO --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                    <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-600/30 group-hover:scale-105 transition-transform duration-300">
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
                    <a href="{{ route('home') }}" class="nav-link px-3 py-2 text-sm font-semibold rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition-all {{ request()->routeIs('home') ? 'active' : 'text-slate-600' }}">Beranda</a>
                    <a href="{{ route('profil') }}" class="nav-link px-3 py-2 text-sm font-semibold rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition-all {{ request()->routeIs('profil') ? 'active' : 'text-slate-600' }}">Profil</a>
                    <a href="{{ route('struktur') }}" class="nav-link px-3 py-2 text-sm font-semibold rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition-all {{ request()->routeIs('struktur') ? 'active' : 'text-slate-600' }}">Aparatur</a>
                    <a href="{{ route('umkm') }}" class="nav-link px-3 py-2 text-sm font-semibold rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition-all {{ request()->routeIs('umkm*') ? 'active' : 'text-slate-600' }}">Katalog UMKM</a>
                    <a href="{{ route('wisata') }}" class="nav-link px-3 py-2 text-sm font-semibold rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition-all {{ request()->routeIs('wisata*') ? 'active' : 'text-slate-600' }}">Wisata</a>
                    <a href="{{ route('berita') }}" class="nav-link px-3 py-2 text-sm font-semibold rounded-lg hover:text-emerald-600 hover:bg-emerald-50 transition-all {{ request()->routeIs('berita*') ? 'active' : 'text-slate-600' }}">Berita</a>

                    {{-- Tombol Utama dengan Ambient Glow Amber --}}
                    <a href="{{ route('lapor.index') }}" class="ml-2 inline-flex items-center gap-2 bg-[#059669] hover:bg-[#047857] text-white text-sm font-bold px-4 py-2 rounded-xl shadow-md transition-all duration-300 hover:shadow-[0_0_20px_rgba(245,158,11,0.4)] hover:scale-[1.02] active:scale-[0.98] {{ request()->routeIs('lapor*') ? 'ring-2 ring-emerald-400' : '' }}">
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
                <button @click="mobileMenuOpen = !mobileMenuOpen" :aria-expanded="mobileMenuOpen.toString()" aria-controls="mobile-menu" aria-label="Toggle navigasi menu" class="lg:hidden p-2.5 rounded-xl text-slate-700 hover:bg-emerald-50 hover:text-emerald-600 transition focus:outline-none">
                    <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- MOBILE MENU --}}
        <div id="mobile-menu"
             x-show="mobileMenuOpen"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="lg:hidden border-t border-slate-100 bg-white px-4 py-4 space-y-1 shadow-xl">
            <a href="{{ route('home') }}" @click="mobileMenuOpen=false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-600' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Beranda
            </a>
            <a href="{{ route('profil') }}" @click="mobileMenuOpen=false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('profil') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-600' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Profil Desa
            </a>
            <a href="{{ route('struktur') }}" @click="mobileMenuOpen=false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('struktur') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-600' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Aparatur Desa
            </a>
            <a href="{{ route('umkm') }}" @click="mobileMenuOpen=false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('umkm*') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-600' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                Katalog UMKM
            </a>
            <a href="{{ route('wisata') }}" @click="mobileMenuOpen=false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('wisata*') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-600' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h2a2.5 2.5 0 002.5-2.5V8a2 2 0 00-2-2h-.5A2.5 2.5 0 0113 3.5V2"/></svg>
                Wisata Desa
            </a>
            <a href="{{ route('berita') }}" @click="mobileMenuOpen=false" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('berita*') ? 'bg-emerald-50 text-emerald-600' : 'text-slate-700 hover:bg-emerald-50 hover:text-emerald-600' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                Kabar Berita
            </a>
            <div class="pt-3 border-t border-slate-100">
                {{-- Tombol Lapor Mobile --}}
                <a href="{{ route('lapor.index') }}" @click="mobileMenuOpen=false" class="flex items-center justify-center gap-2 w-full bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm py-3 rounded-xl transition-all duration-300 shadow-md hover:shadow-[0_0_20px_rgba(245,158,11,0.4)]">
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
