<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 - Kesalahan Server | Portal Desa Tutur</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-900 flex items-center justify-center min-h-screen overflow-hidden">
    <div class="relative w-full max-w-2xl px-4 sm:px-6 mx-auto text-center z-10 py-16">
        {{-- Background elements --}}
        <div class="absolute inset-0 z-0 flex items-center justify-center pointer-events-none">
            <div class="w-64 h-64 bg-red-500/10 rounded-full blur-[80px]"></div>
            <div class="w-64 h-64 bg-rose-500/10 rounded-full blur-[80px] -ml-20 mt-20"></div>
        </div>

        <div class="relative z-10">
            <h1 class="text-[120px] sm:text-[180px] font-black leading-none bg-gradient-to-br from-red-600 to-rose-400 bg-clip-text text-transparent opacity-90 drop-shadow-sm">
                500
            </h1>
            <h2 class="text-2xl sm:text-3xl font-black mt-2 mb-4 tracking-tight">Waduh! Ada Kesalahan Sistem</h2>
            <p class="text-slate-500 text-sm sm:text-base mb-10 max-w-md mx-auto font-medium">
                Sistem kami sedang mengalami sedikit kendala teknis. Admin kami sedang meninjau masalah ini. Silakan coba lagi nanti.
            </p>
            
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-900 text-white font-black px-6 py-3.5 rounded-2xl shadow-lg shadow-slate-800/20 transition-all duration-300 hover:scale-[1.02] active:scale-95 text-sm uppercase tracking-wide">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Muat Ulang Beranda
            </a>
        </div>
    </div>
</body>
</html>
