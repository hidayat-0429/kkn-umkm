<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login') | Portal Desa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-900 flex items-center justify-center p-4">
    
    <!-- Background Decoration -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-600/30 rounded-full blur-[128px]"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-teal-600/30 rounded-full blur-[128px]"></div>
    </div>

    <!-- Login Card -->
    <div class="relative w-full max-w-md bg-white/10 backdrop-blur-2xl border border-white/10 rounded-[32px] shadow-2xl p-8 md:p-10">
        <div class="mb-8 text-center">
            <div class="w-16 h-16 bg-emerald-500 rounded-2xl flex items-center justify-center text-white mx-auto shadow-lg mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Selamat Datang</h1>
            <p class="text-emerald-200/70 text-sm">Silakan masuk ke portal admin</p>
        </div>

        @yield('content')
        {{ $slot ?? '' }}
    </div>
</body>
</html>