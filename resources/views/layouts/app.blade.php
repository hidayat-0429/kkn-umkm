<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <title>@yield('title', 'Portal Resmi Digitalisasi Desa')</title>
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col antialiased">

    <nav class="sticky top-0 z-50 backdrop-blur-md bg-white/85 border-b border-slate-200/60 shadow-sm transition-all duration-300">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 flex items-center justify-center text-white shadow-lg shadow-emerald-600/20 group-hover:scale-105 transition duration-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div>
                        <h1 class="font-bold text-slate-900 text-base tracking-tight leading-tight group-hover:text-emerald-600 transition-colors">
                            Desa Mandiri
                        </h1>
                        <p class="text-xs font-medium text-slate-500 tracking-wider uppercase mt-0.5">
                            Portal UMKM & Informasi
                        </p>
                    </div>
                </a>

                <div class="hidden lg:flex items-center gap-8 text-sm font-semibold text-slate-600">
                    <a href="{{ route('home') }}" 
                       class="transition-colors py-2 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:bg-emerald-600 after:transition-all hover:text-emerald-600 hover:after:w-full {{ request()->routeIs('home') ? 'text-emerald-600 after:w-full' : 'text-slate-600 after:w-0' }}">
                       Beranda
                    </a>
                    
                    <a href="{{ route('profil') }}" 
                       class="transition-colors py-2 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:bg-emerald-600 after:transition-all hover:text-emerald-600 hover:after:w-full {{ request()->routeIs('profil') ? 'text-emerald-600 after:w-full' : 'text-slate-600 after:w-0' }}">
                       Profil
                    </a>
                    
                    <a href="{{ route('struktur') }}" 
                       class="transition-colors py-2 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:bg-emerald-600 after:transition-all hover:text-emerald-600 hover:after:w-full {{ request()->routeIs('struktur') ? 'text-emerald-600 after:w-full' : 'text-slate-600 after:w-0' }}">
                       Aparatur
                    </a>
                    
                    <a href="{{ route('umkm') }}" 
                       class="transition-colors py-2 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:bg-emerald-600 after:transition-all hover:text-emerald-600 hover:after:w-full {{ request()->routeIs('umkm*') ? 'text-emerald-600 after:w-full' : 'text-slate-600 after:w-0' }}">
                       Katalog UMKM
                    </a>

                    <a href="{{ route('wisata') }}" 
                       class="transition-colors py-2 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:bg-emerald-600 after:transition-all hover:text-emerald-600 hover:after:w-full {{ request()->routeIs('wisata*') ? 'text-emerald-600 after:w-full' : 'text-slate-600 after:w-0' }}">
                       Wisata Desa
                    </a>
                    
                    <a href="{{ route('berita') }}" 
                       class="transition-colors py-2 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:bg-emerald-600 after:transition-all hover:text-emerald-600 hover:after:w-full {{ request()->routeIs('berita*') ? 'text-emerald-600 after:w-full' : 'text-slate-600 after:w-0' }}">
                       Berita
                    </a>
                    
                    <a href="{{ route('lapor.index') }}" 
                       class="px-3.5 py-1.5 rounded-xl transition-all duration-200 border flex items-center gap-1.5 shadow-sm {{ request()->routeIs('lapor*') ? 'bg-emerald-600 text-white border-emerald-600' : 'text-emerald-600 bg-emerald-50 border-emerald-200/50 hover:bg-emerald-100' }}">
                       <span>📢</span> Lapor Desa
                    </a>
                    
                    <a href="{{ route('tentang') }}" 
                       class="transition-colors py-2 relative after:absolute after:bottom-0 after:left-0 after:h-0.5 after:bg-emerald-600 after:transition-all hover:text-emerald-600 hover:after:w-full {{ request()->routeIs('tentang') ? 'text-emerald-600 after:w-full' : 'text-slate-600 after:w-0' }}">
                       Tentang
                    </a>
                </div>

                <div class="hidden lg:flex items-center gap-5">
                    @auth
                        <a href="{{ route('dashboard') }}" class="bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs px-5 py-2.5 rounded-xl shadow-md transition duration-200">
                            Dashboard Admin
                        </a>
                        <form method="POST" action="/logout" class="inline">
                            @csrf
                            <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-700 transition">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="/login" class="text-xs font-bold text-slate-600 hover:text-emerald-600 transition">
                            Login Staf
                        </a>
                    @endauth
                </div>

                <button id="mobileBtn" class="lg:hidden p-2 rounded-xl text-slate-700 hover:bg-slate-100 transition focus:outline-none">
                    <svg id="hamburgerIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg id="closeIcon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

            </div>
        </div>

        <div id="mobileMenu" class="hidden lg:hidden border-t border-slate-200 bg-white/95 backdrop-blur-md px-4 pt-4 pb-6 space-y-2 shadow-inner">
            <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">Beranda</a>
            <a href="{{ route('profil') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('profil') ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">Profil Desa</a>
            <a href="{{ route('struktur') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('struktur') ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">Struktur Organisasi</a>
            <a href="{{ route('umkm') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('umkm*') ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">Katalog UMKM</a>
            <a href="{{ route('wisata') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('wisata*') ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">Wisata Desa</a>
            <a href="{{ route('berita') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('berita*') ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">Berita Desa</a>
            <a href="{{ route('lapor.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-bold transition {{ request()->routeIs('lapor*') ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-600 border border-emerald-100' }}">📢 Layanan Lapor Desa</a>
            <a href="{{ route('tentang') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('tentang') ? 'bg-emerald-50 text-emerald-600 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">Tentang</a>
            
            <div class="pt-4 border-t border-slate-100 flex flex-col gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="block w-full bg-slate-900 text-white text-center font-bold text-sm py-3 rounded-xl shadow-sm">Dashboard Admin</a>
                    <form method="POST" action="/logout" class="w-full">
                        @csrf
                        <button type="submit" class="w-full text-center text-sm font-bold text-rose-600 py-2.5 hover:bg-rose-50 rounded-xl transition">Keluar Aplikasi</button>
                    </form>
                @else
                    <a href="/login" class="block w-full bg-emerald-50 text-emerald-600 text-center font-bold text-sm py-3 rounded-xl border border-emerald-100">Login Staf Desa</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-1 w-full">
        @yield('content')
    </main>

    <footer class="bg-slate-950 text-slate-400 mt-auto border-t border-slate-900">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 lg:gap-8">

                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-emerald-600 flex items-center justify-center text-white font-black text-sm shadow-md shadow-emerald-600/10">
                            DM
                        </div>
                        <h3 class="text-xl font-bold text-white tracking-tight">Portal Resmi Desa</h3>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed max-w-sm">
                        Infrastruktur digital penunjang ekonomi kreatif dan transparansi informasi publik guna mewujudkan tata kelola desa yang akuntabel dan modern.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-slate-200">Tautan Pintar</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('profil') }}" class="hover:text-white transition-colors">Profil Wilayah</a></li>
                        <li><a href="{{ route('struktur') }}" class="hover:text-white transition-colors">Pemerintahan</a></li>
                        <li><a href="{{ route('umkm') }}" class="hover:text-white transition-colors">Sentra Industri UMKM</a></li>
                        <li><a href="{{ route('wisata') }}" class="hover:text-white transition-colors">Destinasi Wisata</a></li>
                        <li><a href="{{ route('berita') }}" class="hover:text-white transition-colors">Kabar Berita</a></li>
                        <li><a href="{{ route('lapor.index') }}" class="text-emerald-400 hover:text-emerald-300 font-semibold transition-colors">📢 Layanan Aspirasi Warga</a></li>
                    </ul>
                </div>

                <div class="md:col-span-4 space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-widest text-slate-200">Kontak Pengaduan</h4>
                    <ul class="space-y-3.5 text-sm">
                        <li class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-emerald-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="leading-relaxed">Jl. Raya Utama No. 12, Kompleks Balai Desa, Kec. Sukamaju, Indonesia</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>+62 812-3456-7890</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>sekretariat@desa.go.id</span>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="border-t border-slate-900 mt-14 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <p>© {{ date('Y') }} Pemerintah Desa Mandiri. Seluruh hak cipta dilindungi undang-undang.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-slate-400 transition">Kebijakan Privasi</a>
                    <a href="#" class="hover:text-slate-400 transition">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/628123456789" target="_blank" aria-label="Hubungi Kami Via WhatsApp" class="fixed bottom-6 right-6 w-14 h-14 rounded-full bg-emerald-600 text-white flex items-center justify-center shadow-xl shadow-emerald-600/30 hover:bg-emerald-500 hover:scale-105 active:scale-95 transition-all duration-300 z-50 group">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-message-circle group-hover:rotate-12 transition-transform duration-300"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
    </a>

    <script>
        const mobileBtn = document.getElementById('mobileBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const hamburgerIcon = document.getElementById('hamburgerIcon');
        const closeIcon = document.getElementById('closeIcon');

        mobileBtn.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            if (isHidden) {
                hamburgerIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
            } else {
                hamburgerIcon.classList.add('hidden');
                closeIcon.classList.remove('hidden');
            }
        });
    </script>

</body>
</html>