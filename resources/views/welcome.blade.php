@extends('layouts.app')

@section('title', 'Beranda - Desa Pakukerto')

@section('content')

{{-- 1. HERO SECTION: Ultra Modern & Immersive --}}
<section class="relative bg-slate-950 overflow-hidden min-h-[90vh] flex items-center border-b border-slate-900">
    <!-- Grid Pattern Background -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#0f172a_1px,transparent_1px),linear-gradient(to_bottom,#0f172a_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_60%_50%_at_50%_0%,#000_70%,transparent_100%)] opacity-60"></div>
    
    <!-- Ambient Glows -->
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_30%,rgba(16,185,129,0.15),transparent_50%)]"></div>
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-emerald-500/10 rounded-full blur-[120px]"></div>
    <div class="absolute bottom-10 right-10 w-80 h-80 bg-teal-500/10 rounded-full blur-[100px]"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-20 lg:py-28">
        <div class="grid lg:grid-cols-12 gap-16 items-center">
            
            <div class="lg:col-span-6 space-y-8 text-center lg:text-left">
                <span class="inline-flex items-center gap-2 bg-gradient-to-r from-emerald-500/10 to-teal-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide uppercase shadow-sm shadow-emerald-500/5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Portal Ekonomi & Pariwisata Digital
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-[1.12] tracking-tight">
                    Jelajahi Pesona,<br>
                    <span class="bg-gradient-to-r from-emerald-400 via-teal-300 to-emerald-400 bg-size-200 animate-gradient bg-clip-text text-transparent">
                        Miliki Karya Otentik
                    </span>
                </h1>

                <p class="text-base sm:text-lg text-slate-400 max-w-xl mx-auto lg:mx-0 leading-relaxed font-medium">
                    Selamat datang di Desa Pakukerto. Temukan destinasi wisata alam tersembunyi yang asri dan dukung usaha warga lokal melalui produk UMKM unggulan kami.
                </p>

                <!-- Smart Search Bar Upgrade -->
                <div class="pt-2 max-w-xl mx-auto lg:mx-0">
                    <form id="smartSearchForm" action="{{ route('wisata') }}" method="GET" class="p-2 bg-slate-900/60 backdrop-blur-xl border border-slate-800/80 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] flex flex-col sm:flex-row gap-2 focus-within:border-emerald-500/40 focus-within:ring-4 focus-within:ring-emerald-500/5 transition-all duration-300">
                        
                        <div class="relative shrink-0">
                            <select id="searchType" onchange="updateSearchRoute()" class="h-full w-full sm:w-36 bg-slate-800/80 text-slate-200 text-sm font-bold rounded-xl px-4 py-3.5 sm:py-0 border border-slate-700/50 focus:outline-none cursor-pointer appearance-none">
                                <option value="wisata">🏕️ Wisata</option>
                                <option value="umkm">🛍️ UMKM</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>

                        <div class="flex-1 flex items-center px-3 gap-3 border-t sm:border-t-0 sm:border-l border-slate-800 pt-2 sm:pt-0">
                            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text" name="search" id="searchInput" placeholder="Cari spot foto alam..." class="w-full bg-transparent text-white placeholder-slate-500 text-sm font-medium focus:outline-none py-2.5">
                        </div>
                        
                        <button type="submit" class="bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-extrabold text-sm px-7 py-3.5 rounded-xl transition-all duration-300 shadow-lg shadow-emerald-500/20 active:scale-95 cursor-pointer">
                            Jelajahi
                        </button>
                    </form>
                </div>

                <!-- Stats Counters -->
                <div class="grid grid-cols-3 gap-6 pt-10 border-t border-slate-900 max-w-md mx-auto lg:mx-0">
                    <div class="space-y-1">
                        <h3 class="text-3xl font-black text-white tracking-tight">Keren</h3>
                        <p class="text-[10px] font-bold text-emerald-400 uppercase tracking-widest">Spot Wisata</p>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-3xl font-black text-white tracking-tight">{{ $total_umkm ?? $umkms->count() ?? '40' }}+</h3>
                        <p class="text-[10px] font-bold text-teal-400 uppercase tracking-widest">Mitra UMKM</p>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-3xl font-black text-white tracking-tight">Direct</h3>
                        <p class="text-[10px] font-bold text-emerald-400 uppercase tracking-widest">Ke WhatsApp</p>
                    </div>
                </div>
            </div>

            {{-- Photo Collage Upgrade with Hover Glows --}}
            <div class="lg:col-span-6 relative hidden lg:block select-none">
                <div class="relative w-full max-w-xl mx-auto h-[550px] flex items-center justify-center">
                    
                    <!-- Glow Behind Collage -->
                    <div class="absolute w-80 h-80 bg-teal-500/20 rounded-full blur-[100px] animate-pulse"></div>
                    
                    <!-- FOTO 1 (Wisata) -->
                    <div class="absolute top-4 left-0 w-[65%] h-[380px] bg-slate-900 p-2 border border-slate-800 rounded-[32px] shadow-[0_30px_60px_rgba(0,0,0,0.8)] transform -rotate-3 hover:rotate-0 hover:scale-[1.03] transition-all duration-500 z-20 group/img1">
                        <div class="relative w-full h-full overflow-hidden rounded-[24px]">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent z-10"></div>
                            <img 
                                src="{{ asset('images/wisata-desa.jpg') }}" 
                                alt="Wisata Pakukerto" 
                                class="w-full h-full object-cover group-hover/img1:scale-110 transition-transform duration-1000 ease-out"
                                onerror="this.src='https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=600&auto=format&fit=crop'"
                            >
                            <div class="absolute bottom-5 left-5 z-20 space-y-1">
                                <span class="bg-emerald-500 text-slate-950 text-[10px] font-black px-2.5 py-1 rounded-md uppercase tracking-wider">
                                    Pariwisata
                                </span>
                                <h4 class="text-white font-bold text-lg shadow-sm">Pesona Alam Asri</h4>
                            </div>
                        </div>
                    </div>

                    <!-- FOTO 2 (UMKM) -->
                    <div class="absolute bottom-2 right-2 w-[58%] h-[280px] bg-slate-900 p-2 border border-slate-800 rounded-[32px] shadow-[0_30px_60px_rgba(0,0,0,0.8)] transform rotate-3 hover:rotate-0 hover:scale-[1.03] transition-all duration-500 z-30 group/img2">
                        <div class="relative w-full h-full overflow-hidden rounded-[24px]">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent z-10"></div>
                            <img 
                                src="{{ asset('images/umkm-desa.jpg') }}" 
                                alt="UMKM Pakukerto" 
                                class="w-full h-full object-cover group-hover/img2:scale-110 transition-transform duration-1000 ease-out"
                                onerror="this.src='https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=600&auto=format&fit=crop'"
                            >
                            <div class="absolute bottom-5 left-5 z-20 space-y-1">
                                <span class="bg-teal-400 text-slate-950 text-[10px] font-black px-2.5 py-1 rounded-md uppercase tracking-wider">
                                    Produk Lokal
                                </span>
                                <h4 class="text-white font-bold text-lg shadow-sm">Kerajinan & Kuliner</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Card Location -->
                    <div class="absolute top-16 right-4 z-40 bg-slate-900/80 backdrop-blur-xl border border-slate-800 p-4 rounded-2xl shadow-2xl flex items-center gap-3.5 transform hover:-translate-y-1 transition duration-300">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center text-emerald-400 shadow-inner">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-[9px] text-slate-500 font-extrabold uppercase tracking-widest">Lokasi Desa</p>
                            <p class="text-sm font-black text-white">Pasuruan, Jatim</p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

{{-- 2. SECTION FEATURES: Clean & Sharp --}}
<section class="bg-white py-24 relative overflow-hidden">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto space-y-3">
            <span class="text-xs font-black text-emerald-600 uppercase tracking-widest bg-emerald-50 px-4 py-1.5 rounded-full border border-emerald-100">
                Mengapa Pakukerto?
            </span>
            <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">
                Satu Portal untuk Kemajuan Desa
            </h2>
            <p class="text-slate-500 text-sm font-medium">Kami memangkas jarak antara potensi lokal desa dengan para wisatawan dan pembeli digital.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 mt-16">
            <!-- Feature 1 -->
            <div class="group relative bg-slate-50/60 hover:bg-white border border-slate-100 rounded-2xl p-8 hover:shadow-[0_20px_40px_rgba(0,0,0,0.05)] transition-all duration-300 overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-[3px] bg-emerald-500 scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-500 group-hover:text-white flex items-center justify-center transition-all duration-300 mb-6 shadow-sm font-bold">
                    🏕️
                </div>
                <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-600 transition-colors">Ekowisata Berkelanjutan</h3>
                <p class="mt-3 text-slate-600 text-sm leading-relaxed font-medium">
                    Destinasi alam yang dikelola penuh oleh kelompok sadar wisata (Pokdarwis) demi menjaga keasrian lingkungan dan kenyamanan Anda.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="group relative bg-slate-50/60 hover:bg-white border border-slate-100 rounded-2xl p-8 hover:shadow-[0_20px_40px_rgba(0,0,0,0.05)] transition-all duration-300 overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-[3px] bg-teal-400 scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
                <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 group-hover:bg-teal-400 group-hover:text-white flex items-center justify-center transition-all duration-300 mb-6 shadow-sm font-bold">
                    🍪
                </div>
                <h3 class="text-lg font-bold text-slate-900 group-hover:text-teal-500 transition-colors">UMKM Terkurasi</h3>
                <p class="mt-3 text-slate-600 text-sm leading-relaxed font-medium">
                    Setiap produk kuliner dan kerajinan tangan diproduksi langsung dari dapur dan rumah warga dengan standar kualitas terbaik.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="group relative bg-slate-50/60 hover:bg-white border border-slate-100 rounded-2xl p-8 hover:shadow-[0_20px_40px_rgba(0,0,0,0.05)] transition-all duration-300 overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-[3px] bg-emerald-500 scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left"></div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-500 group-hover:text-white flex items-center justify-center transition-all duration-300 mb-6 shadow-sm font-bold">
                    ⚡
                </div>
                <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-600 transition-colors">Tanpa Perantara</h3>
                <p class="mt-3 text-slate-600 text-sm leading-relaxed font-medium">
                    Hubungi penjual secara langsung via otomatisasi WhatsApp. Dukungan Anda 100% masuk ke kantong keluarga warga desa.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- 3. SECTION WISATA: Airbnb Style Cards --}}
<section class="bg-slate-50/50 py-24 border-t border-b border-slate-100">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-14 gap-4">
            <div>
                <span class="text-xs font-black text-emerald-600 uppercase tracking-widest bg-emerald-100/50 px-3 py-1 rounded-md">
                    Eksplorasi Pakukerto
                </span>
                <h2 class="text-3xl font-black text-slate-900 mt-3 tracking-tight">Destinasi Wisata Pilihan</h2>
            </div>
            <a href="{{ route('wisata') }}" class="inline-flex items-center gap-2 bg-white hover:bg-slate-100 border border-slate-200 px-5 py-2.5 rounded-xl text-sm font-bold text-slate-800 transition shadow-sm group">
                Lihat Semua Wisata 
                <span class="transform group-hover:translate-x-1 transition-transform text-emerald-500">→</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($wisatas->take(3) ?? [] as $wisata)
            <div class="group bg-white border border-slate-200/60 rounded-3xl overflow-hidden shadow-sm hover:shadow-[0_30px_60px_rgba(0,0,0,0.08)] hover:-translate-y-1.5 transition-all duration-500 flex flex-col h-full">
                
                <div class="relative overflow-hidden aspect-[4/3] w-full bg-slate-100">
                    <img 
                        src="{{ $wisata->foto ? asset('storage/' . $wisata->foto) : asset('images/no-image.png') }}" 
                        alt="{{ $wisata->nama_wisata }}" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                        onerror="this.src='https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=1000'"
                    >
                    <span class="absolute top-4 left-4 bg-slate-950/70 backdrop-blur-md text-white border border-white/10 text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-wider">
                        🏕️ {{ $wisata->kategori ?? 'Wisata Alam' }}
                    </span>
                </div>

                <div class="p-6 flex flex-col flex-1 justify-between space-y-5">
                    <div class="space-y-2">
                        <div class="flex items-baseline justify-between">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">HTM Tiket</span>
                            <span class="text-emerald-600 font-black text-lg">
                                {{ $wisata->harga == 0 ? 'Gratis' : 'Rp ' . number_format($wisata->harga, 0, ',', '.') }}
                            </span>
                        </div>
                        <h3 class="text-xl font-black text-slate-900 group-hover:text-emerald-600 transition-colors line-clamp-1">
                            {{ $wisata->nama_wisata }}
                        </h3>
                        <p class="text-slate-500 text-sm font-medium line-clamp-2 leading-relaxed">
                            {{ $wisata->deskripsi }}
                        </p>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('wisata.detail', $wisata->id) }}" class="text-sm font-extrabold text-emerald-600 w-full text-center block bg-emerald-50/50 hover:bg-emerald-50 border border-emerald-500/10 py-3 rounded-xl transition duration-300">
                            Lihat Detail Spot
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-16 bg-white border border-slate-200/60 rounded-3xl">
                <p class="text-slate-400 text-sm font-medium">Data destinasi wisata sedang diperbarui.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- 4. SECTION UMKM: Premium E-Commerce Grid --}}
<section class="bg-white py-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-14 gap-4">
            <div>
                <span class="text-xs font-black text-teal-600 uppercase tracking-widest bg-teal-50 px-3 py-1 rounded-md border border-teal-100">
                    Karya Warga Desa
                </span>
                <h2 class="text-3xl font-black text-slate-900 mt-3 tracking-tight">Etalase UMKM Unggulan</h2>
            </div>
            <a href="{{ route('umkm') }}" class="inline-flex items-center gap-2 bg-white hover:bg-slate-100 border border-slate-200 px-5 py-2.5 rounded-xl text-sm font-bold text-slate-800 transition shadow-sm group">
                Jelajahi Produk 
                <span class="transform group-hover:translate-x-1 transition-transform text-teal-500">→</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($umkms->take(3) as $umkm)
            <div class="group bg-white border border-slate-200/60 rounded-3xl overflow-hidden shadow-sm hover:shadow-[0_30px_60px_rgba(0,0,0,0.08)] hover:-translate-y-1.5 transition-all duration-500 flex flex-col h-full">
                
                <div class="relative overflow-hidden aspect-[4/3] w-full bg-slate-100">
                    <img 
                        src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : asset('images/no-image.png') }}" 
                        alt="{{ $umkm->nama_umkm }}" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out"
                        onerror="this.src='https://images.unsplash.com/photo-1563013544-824ae1d704d3?q=80&w=1000'"
                    >
                    <span class="absolute top-4 left-4 bg-white border border-slate-200 text-slate-800 text-[10px] font-black px-3 py-1 rounded-full shadow-sm uppercase tracking-wider">
                        🛍️ {{ $umkm->kategori }}
                    </span>
                </div>

                <div class="p-6 flex flex-col flex-1 justify-between space-y-5">
                    <div class="space-y-2">
                        <h3 class="text-xl font-black text-slate-900 group-hover:text-teal-500 transition-colors line-clamp-1">
                            {{ $umkm->nama_umkm }}
                        </h3>
                        <p class="text-slate-500 text-sm font-medium line-clamp-2 leading-relaxed">
                            {{ $umkm->deskripsi }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-xs font-bold shadow-inner">
                                👤
                            </div>
                            <span class="text-xs font-bold text-slate-600">
                                {{ \Illuminate\Support\Str::limit($umkm->nama_pemilik ?? $umkm->pemilik, 14) }}
                            </span>
                        </div>
                        
                        <a href="{{ route('umkm.detail', $umkm->id) }}" class="text-xs font-black text-teal-600 bg-teal-50 hover:bg-teal-100 px-4 py-2 rounded-xl transition duration-300">
                            Beli Produk
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-20 bg-slate-50/50 border border-dashed border-slate-200 rounded-3xl">
                <h3 class="text-base font-bold text-slate-700">Belum Ada Mitra Terdaftar</h3>
                <p class="text-slate-400 text-xs mt-1 font-medium">Etalase produk warga sedang disiapkan oleh admin.</p>
            </div>
            @endforelse
        </div>

    </div>
</section>

{{-- 5. NEW: Call to Action (CTA) Banner --}}
<section class="bg-white pb-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative bg-gradient-to-r from-slate-900 via-slate-950 to-slate-900 rounded-[32px] p-8 sm:p-12 lg:p-16 overflow-hidden border border-slate-800 text-center lg:text-left shadow-2xl">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(16,185,129,0.1),transparent_40%)]"></div>
            
            <div class="relative z-10 grid lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-8 space-y-4">
                    <h2 class="text-2xl sm:text-4xl font-black text-white leading-tight">
                        Punya Usaha UMKM di Desa Pakukerto?
                    </h2>
                    <p class="text-slate-400 text-sm sm:text-base font-medium max-w-2xl mx-auto lg:mx-0">
                        Yuk, daftarkan produk kerajinan atau kuliner Anda secara gratis di portal resmi ini agar bisa dijangkau oleh pembeli luar daerah!
                    </p>
                </div>
                <div class="lg:col-span-4 text-center lg:text-right">
                    <a href="https://wa.me/XXXXXXXXXXX" target="_blank" class="inline-flex items-center justify-center bg-white hover:bg-slate-100 text-slate-950 font-black px-7 py-4 rounded-xl shadow-lg transition-all duration-300 transform active:scale-95 w-full sm:w-auto text-sm cursor-pointer">
                        Hubungi Admin Desa
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    const formSearch = document.getElementById('smartSearchForm');
    const selectType = document.getElementById('searchType');
    const inputSearch = document.getElementById('searchInput');

    const routeWisata = "{{ route('wisata') }}";
    const routeUmkm = "{{ route('umkm') }}";

    function updateSearchRoute() {
        if (selectType.value === 'wisata') {
            formSearch.action = routeWisata;
            inputSearch.placeholder = "Cari spot foto, alam, atau tempat liburan...";
        } else {
            formSearch.action = routeUmkm;
            inputSearch.placeholder = "Cari kerajinan, kuliner, atau warung...";
        }
    }

    // Set awal pas load halaman
    updateSearchRoute();
</script>

@endsection