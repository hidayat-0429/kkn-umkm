<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Portal Resmi Desa Tutur - Gerbang digital informasi publik, UMKM lokal, dan destinasi wisata Kecamatan Tutur, Kabupaten Pasuruan, Jawa Timur.')">
    <meta name="keywords" content="@yield('meta_keywords', 'Desa Tutur, UMKM Tutur, Wisata Tutur, Pasuruan, Jawa Timur, Portal Desa')">
    
    <!-- Open Graph / Social Media -->
    <meta property="og:title" content="@yield('og_title', 'Portal Resmi Desa Tutur')">
    <meta property="og:description" content="@yield('og_description', 'Gerbang digital informasi publik, UMKM lokal, dan destinasi wisata Kecamatan Tutur, Kabupaten Pasuruan, Jawa Timur.')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:image" content="@yield('og_image', asset('images/default-og.jpg'))">
    <meta property="og:url" content="{{ url()->current() }}">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'Portal Resmi Desa Tutur')">
    <meta name="twitter:description" content="@yield('og_description', 'Gerbang digital informasi publik, UMKM lokal, dan destinasi wisata Kecamatan Tutur, Kabupaten Pasuruan, Jawa Timur.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/default-og.jpg'))">

    @vite('resources/css/app.css')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,300;0,14..32,400;0,14..32,500;0,14..32,600;0,14..32,700;1,14..32,400&family=Plus+Jakarta+Sans:wght@500;600;700;800;900&display=swap" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    {{-- GSAP + ScrollTrigger --}}
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>

    {{-- Swiper.js --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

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
        ::-webkit-scrollbar-thumb { background: #059669; border-radius: 99px; } /* Emerald 600 */

        /* === NAVBAR SCROLL === */
        .navbar-scrolled {
            background: rgba(255,255,255,0.85) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            box-shadow: 0 10px 40px -10px rgba(0,0,0,0.08) !important;
            border-bottom-color: transparent !important;
        }
        .navbar-scrolled .nav-inner {
            height: 64px !important;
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

        /* === GSAP INITIAL STATES === */
        .gsap-fade { opacity: 0; }
        .gsap-up { opacity: 0; transform: translateY(40px); }
        .gsap-left { opacity: 0; transform: translateX(-40px); }
        .gsap-right { opacity: 0; transform: translateX(40px); }
        .gsap-scale { opacity: 0; transform: scale(0.92); }

        /* === MAGNETIC BUTTON === */
        .magnetic { transition: transform 0.3s cubic-bezier(0.16,1,0.3,1); }

        /* === SMOOTH IMAGE REVEAL === */
        .img-reveal-wrap { overflow: hidden; }
        .img-reveal-wrap img { transform-origin: center; }

        /* === NAV LINK ACTIVE (Emerald & Amber Sync) === */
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
            background: #10B981; /* Emerald 500 */
            border-radius: 2px;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        .nav-link.active { color: #059669; } /* Emerald 600 */
    </style>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col antialiased selection:bg-emerald-500 selection:text-white" x-data="{ mobileMenuOpen: false }">

    {{-- ===== NAVBAR ===== --}}
    @include('partials.navbar')

    {{-- MAIN CONTENT --}}
    <main class="flex-1 w-full">
        {{-- Flash Messages --}}
        @if(session('error') || session('success'))
            <div id="toast-message" class="fixed top-24 left-1/2 -translate-x-1/2 z-50 px-6 py-3 rounded-2xl shadow-xl shadow-slate-900/10 border font-bold text-sm transition-all duration-500 ease-out flex items-center gap-2 {{ session('error') ? 'bg-red-50 text-red-600 border-red-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }}">
                @if(session('error'))
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    {{ session('error') }}
                @else
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    {{ session('success') }}
                @endif
            </div>
            <script>
                setTimeout(() => {
                    const toast = document.getElementById('toast-message');
                    if (toast) {
                        toast.style.opacity = '0';
                        toast.style.transform = 'translate(-50%, -20px)';
                        setTimeout(() => toast.remove(), 500);
                    }
                }, 4000);
            </script>
        @endif

        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    @include('partials.footer')

    @livewireScripts

    <script>
        // =============================================
        // CORE INIT
        // =============================================
        lucide.createIcons();
        document.addEventListener('livewire:init', () => {
            Livewire.hook('morph.updated', () => { 
                lucide.createIcons(); 
                ScrollTrigger.refresh(); // Memastikan trigger GSAP di-refresh saat komponen Livewire berubah
            });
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

        // =============================================
        // GSAP GLOBAL INIT
        // =============================================
        gsap.registerPlugin(ScrollTrigger);

        // --- Global Scroll Reveal ---
        function initGsapReveal() {
            // Fade up elements
            gsap.utils.toArray('.gsap-up').forEach((el, i) => {
                gsap.to(el, {
                    opacity: 1, y: 0,
                    duration: 0.55,
                    ease: 'power3.out',
                    delay: el.dataset.delay || 0,
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 88%',
                        once: true
                    }
                });
            });

            // Stagger children
            gsap.utils.toArray('.gsap-stagger').forEach(container => {
                const children = container.querySelectorAll('.gsap-item');
                gsap.to(children, {
                    opacity: 1, y: 0,
                    duration: 0.5,
                    ease: 'power3.out',
                    stagger: 0.08,
                    scrollTrigger: {
                        trigger: container,
                        start: 'top 85%',
                        once: true
                    }
                });
            });

            // Scale in
            gsap.utils.toArray('.gsap-scale').forEach(el => {
                gsap.to(el, {
                    opacity: 1, scale: 1,
                    duration: 0.6,
                    ease: 'back.out(1.4)',
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 88%',
                        once: true
                    }
                });
            });

            // Fade left
            gsap.utils.toArray('.gsap-left').forEach(el => {
                gsap.to(el, {
                    opacity: 1, x: 0,
                    duration: 0.55,
                    ease: 'power3.out',
                    scrollTrigger: {
                        trigger: el,
                        start: 'top 88%',
                        once: true
                    }
                });
            });
        }
        
        // Panggil inisialisasi GSAP
        document.addEventListener('DOMContentLoaded', initGsapReveal);
    </script>
</body>
</html>
