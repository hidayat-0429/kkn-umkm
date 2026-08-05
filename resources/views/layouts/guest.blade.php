<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Login Admin') | Portal Desa</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    @livewireStyles

    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="h-full bg-slate-950 flex items-center justify-center p-4 selection:bg-emerald-800 selection:text-white antialiased">
    
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-24 -left-24 w-[500px] h-[500px] bg-emerald-800/20 rounded-full blur-[120px] mix-blend-screen"></div>
        <div class="absolute -bottom-24 -right-24 w-[500px] h-[500px] bg-emerald-800/20 rounded-full blur-[120px] mix-blend-screen"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[400px] bg-emerald-900/20 rounded-full blur-[150px]"></div>
    </div>

    <div class="relative w-full max-w-md bg-white rounded-[32px] shadow-[0_30px_60px_rgba(0,0,0,0.2)] p-8 md:p-10 border border-slate-100">
        
        @yield('content')
        {{ $slot ?? '' }}
        
    </div>

    @livewireScripts

    <script>
        lucide.createIcons();
    </script>
</body>
</html>


