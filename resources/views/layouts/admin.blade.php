<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - Desa Tutur')</title>

    @vite('resources/css/app.css')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col antialiased selection:bg-emerald-500 selection:text-white" x-data="{ mobileMenuOpen: false }">

    {{-- NAVBAR ADMIN --}}
    <nav class="sticky top-0 z-50 bg-slate-900 border-b border-slate-800 text-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                {{-- LOGO & KEMBALI KE WEB --}}
                <div class="flex items-center gap-6">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-black tracking-tight text-lg text-white hover:text-emerald-400 transition-colors">
                        <div class="w-8 h-8 rounded-lg bg-emerald-500 flex items-center justify-center">
                            <i data-lucide="shield-check" class="w-5 h-5 text-white"></i>
                        </div>
                        Admin Panel
                    </a>
                    
                    <div class="hidden md:block w-px h-6 bg-slate-700"></div>
                    
                    <a href="{{ route('home') }}" class="hidden md:flex items-center gap-2 text-sm font-medium text-slate-400 hover:text-white transition-colors">
                        <i data-lucide="external-link" class="w-4 h-4"></i>
                        Lihat Web Publik
                    </a>
                </div>

                {{-- USER MENU --}}
                <div class="hidden md:flex items-center gap-4">
                    <span class="text-sm font-medium text-slate-300">Halo, {{ auth()->user()->name ?? 'Admin' }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-rose-500/10 hover:bg-rose-500 hover:text-white text-rose-500 border border-rose-500/20 text-xs font-bold px-3 py-1.5 rounded-lg transition-all flex items-center gap-1.5">
                            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                            Keluar
                        </button>
                    </form>
                </div>

                {{-- MOBILE TOGGLE --}}
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 focus:outline-none">
                    <i data-lucide="menu" x-show="!mobileMenuOpen" class="w-5 h-5"></i>
                    <i data-lucide="x" x-show="mobileMenuOpen" x-cloak class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        {{-- MOBILE MENU ADMIN --}}
        <div x-show="mobileMenuOpen" x-cloak class="md:hidden border-t border-slate-800 bg-slate-900 px-4 py-4 space-y-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-sm text-slate-300 hover:text-white pb-3 border-b border-slate-800">
                <i data-lucide="external-link" class="w-4 h-4"></i> Lihat Web Publik
            </a>
            <div class="flex items-center justify-between pt-1">
                <span class="text-sm font-medium text-slate-300">{{ auth()->user()->name ?? 'Admin' }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs font-bold text-rose-500">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 w-full relative">
        @yield('content')
    </main>

    {{-- FOOTER ADMIN --}}
    <footer class="bg-white border-t border-slate-200 mt-auto py-6">
        <div class="container mx-auto px-4 text-center">
            <p class="text-slate-500 text-sm font-medium">
                &copy; {{ date('Y') }} Panel Admin - Sistem Pusat Data Desa Tutur.
            </p>
        </div>
    </footer>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" 
         class="fixed top-20 right-5 bg-emerald-500 text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-3 z-50 animate-bounce">
        <i data-lucide="check-circle" class="w-5 h-5"></i>
        <span class="font-bold text-sm">{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" 
         class="fixed top-20 right-5 bg-rose-500 text-white px-5 py-3 rounded-xl shadow-xl flex items-center gap-3 z-50">
        <i data-lucide="alert-circle" class="w-5 h-5"></i>
        <span class="font-bold text-sm">{{ session('error') }}</span>
    </div>
    @endif

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
