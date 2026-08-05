@extends('layouts.app')

@section('title', 'Profil Desa Tutur - Sejarah, Geografi & Budaya Kecamatan Tutur')

@section('content')

<style>
    @keyframes fadeInUp {
        from { opacity:0; transform:translateY(24px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .afu { opacity:0; animation:fadeInUp .75s cubic-bezier(.16,1,.3,1) forwards; }
    .d1{animation-delay:80ms} .d2{animation-delay:200ms} .d3{animation-delay:350ms}
    .stat-pill {
        display:inline-flex; align-items:center; gap:8px;
        background: rgba(30, 41, 59, 0.4); border: 1.5px solid rgba(255, 255, 255, 0.08);
        padding:10px 16px; border-radius:14px;
        backdrop-filter: blur(4px);
        transition:all .3s ease;
    }
    .stat-pill:hover { border-color:#10b981; background: rgba(16, 185, 129, 0.1); }
</style>

{{-- ===== HERO ===== --}}
<section class="relative bg-slate-950 pt-16 pb-32 lg:pt-20 lg:pb-40 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_40%,rgba(16,185,129,0.1),transparent_55%)]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_70%,rgba(20,184,166,0.06),transparent_50%)]"></div>
    <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-emerald-800/30 to-transparent"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-6">
        <div class="afu d1">
            <span class="inline-flex items-center gap-2 border border-emerald-800/25 bg-emerald-800/8 text-emerald-400 px-4 py-1.5 rounded-full text-[11px] font-black tracking-widest uppercase">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                Mengenal Lebih Dekat
            </span>
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.12] afu d2">
            Profil & Sejarah<br>
            <span class="bg-gradient-to-r from-emerald-400 to-amber-300 bg-clip-text text-transparent">Desa Tutur</span>
        </h1>
        <p class="text-slate-400 text-base max-w-2xl mx-auto leading-relaxed font-medium afu d3">
            Menjelajahi jejak sejarah, merawat warisan budaya, dan memetakan bentang alam Kecamatan Tutur yang asri dan penuh kearifan lokal.
        </p>

        {{-- QUICK STATS --}}
        <div class="flex flex-wrap justify-center gap-3 pt-6 afu d3">
            <div class="stat-pill px-5 py-3">
                <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <div class="text-left">
                    <p class="text-lg font-black text-white leading-none">{{ !empty($settings['profil_total_jiwa']) ? $settings['profil_total_jiwa'] : '± 8.500' }}</p>
                    <p class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Jiwa</p>
                </div>
            </div>
            <div class="stat-pill px-5 py-3">
                <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                <div class="text-left">
                    <p class="text-lg font-black text-white leading-none">{{ !empty($settings['profil_luas_wilayah']) ? $settings['profil_luas_wilayah'] : '± 3.200 Ha' }}</p>
                    <p class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Luas Wilayah</p>
                </div>
            </div>
            <div class="stat-pill px-5 py-3">
                <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <div class="text-left">
                    <p class="text-lg font-black text-white leading-none">{{ !empty($settings['profil_jumlah_desa']) ? $settings['profil_jumlah_desa'] : '12 Desa' }}</p>
                    <p class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Dalam Kec. Tutur</p>
                </div>
            </div>
            <div class="stat-pill px-5 py-3">
                <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
                <div class="text-left">
                    <p class="text-lg font-black text-white leading-none">{{ !empty($settings['profil_ketinggian']) ? $settings['profil_ketinggian'] : '±1.100 mdpl' }}</p>
                    <p class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider mt-0.5">Ketinggian</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== SEJARAH DESA (Overlapping) ===== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-16 z-20 mb-20 max-w-5xl">
    <div class="bg-white rounded-3xl shadow-2xl shadow-slate-200/50 border border-slate-100/80 overflow-hidden">
        <div class="grid md:grid-cols-2">

            {{-- Foto Sejarah --}}
            <div class="relative min-h-[300px] md:min-h-full bg-slate-950 overflow-hidden group">
                <img src="{{ !empty($settings['profil_sejarah_foto']) ? asset('storage/' . $settings['profil_sejarah_foto']) : 'https://images.unsplash.com/photo-1599707367072-cd6ada2bc375?q=80&w=800' }}"
                     alt="Suasana Desa Tutur tempo dulu"
                     class="absolute inset-0 w-full h-full object-cover opacity-75 group-hover:scale-105 group-hover:opacity-90 transition-all duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/30 to-transparent flex items-end p-8">
                    <div>
                        <div class="w-10 h-1 bg-emerald-800 mb-3 rounded-full"></div>
                        <span class="text-[10px] uppercase tracking-widest font-black text-emerald-400 block mb-1">Berdiri Sejak</span>
                        <h3 class="text-3xl font-black text-white">{{ !empty($settings['profil_sejarah_tahun']) ? $settings['profil_sejarah_tahun'] : 'Tahun 1920' }}</h3>
                        <p class="text-slate-400 text-xs font-medium mt-1">{{ !empty($settings['profil_sejarah_tahun_desc']) ? $settings['profil_sejarah_tahun_desc'] : 'Lebih dari 1 abad melayani warga' }}</p>
                    </div>
                </div>
            </div>

            {{-- Narasi Sejarah --}}
            <div class="p-8 sm:p-10 lg:p-12 flex flex-col justify-center">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center border border-emerald-100 shrink-0">
                        <svg class="w-6 h-6 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-black text-slate-900 tracking-tight">{{ !empty($settings['profil_sejarah_title']) ? $settings['profil_sejarah_title'] : 'Riwayat & Asal-Usul' }}</h2>
                        <p class="text-xs text-slate-400 font-medium">{{ !empty($settings['profil_sejarah_subtitle']) ? $settings['profil_sejarah_subtitle'] : 'Sejarah Kecamatan Tutur' }}</p>
                    </div>
                </div>

                <div class="space-y-4 text-slate-600 text-sm leading-relaxed font-medium">
                    <p>
                        {{ !empty($settings['profil_sejarah_text1']) ? $settings['profil_sejarah_text1'] : 'Kecamatan Tutur memiliki riwayat historis panjang yang telah diwariskan secara turun-temurun. Kawasan ini terkenal sebagai daerah agraris subur di lereng Pegunungan Tengger, dengan ketinggian yang menghasilkan iklim sejuk dan tanah yang produktif.' }}
                    </p>
                    <p>
                        {{ !empty($settings['profil_sejarah_text2']) ? $settings['profil_sejarah_text2'] : 'Komoditas utama berupa apel, sayuran dataran tinggi, dan susu sapi perah menjadikan Tutur sebagai salah satu kecamatan penyangga ekonomi Kabupaten Pasuruan. Nilai kegotongroyongan tetap dijaga sebagai pilar fondasi kehidupan masyarakat hingga era digital saat ini.' }}
                    </p>
                </div>

                <div class="mt-6 p-4 rounded-2xl bg-emerald-50/60 border border-emerald-100">
                    <p class="text-xs text-emerald-800 font-semibold leading-relaxed">
                        📌 <strong>Fakta Unik:</strong> {{ !empty($settings['profil_sejarah_fakta']) ? $settings['profil_sejarah_fakta'] : 'Kec. Tutur merupakan salah satu penghasil apel terbesar di Jawa Timur dan memiliki Kampung Susu yang menjadi destinasi wisata edukatif terkenal.' }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ===== BUDAYA & KEARIFAN LOKAL ===== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 mb-20 max-w-5xl">
    <div class="text-center mb-12 gsap-up">
        <span class="inline-block text-xs font-black text-emerald-800 uppercase tracking-widest bg-emerald-50 border border-emerald-100 px-4 py-1.5 rounded-full">Kearifan Lokal</span>
        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-3">Budaya & Tradisi Warga</h2>
        <div class="w-12 h-1 bg-gradient-to-r from-emerald-400 to-amber-400 mx-auto mt-4 rounded-full"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="gsap-up s1 group bg-white p-7 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-400 flex flex-col">
            <div class="w-12 h-12 bg-emerald-50 group-hover:bg-emerald-800 text-emerald-800 group-hover:text-white rounded-2xl flex items-center justify-center transition-all duration-400 mb-5 border border-emerald-100/50 shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <h4 class="text-base font-black text-slate-900 mb-2 group-hover:text-emerald-800 transition-colors">{{ !empty($settings['profil_budaya1_title']) ? $settings['profil_budaya1_title'] : 'Gugur Gunung' }}</h4>
            <p class="text-sm text-slate-500 leading-relaxed font-medium flex-1">{{ !empty($settings['profil_budaya1_desc']) ? $settings['profil_budaya1_desc'] : 'Tradisi gotong royong membersihkan saluran irigasi, merawat fasilitas umum, dan membangun sarana desa secara bersama-sama setiap musim tanam.' }}</p>
        </div>

        <div class="gsap-up s2 group bg-white p-7 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-400 flex flex-col">
            <div class="w-12 h-12 bg-emerald-50 group-hover:bg-emerald-800 text-emerald-800 group-hover:text-white rounded-2xl flex items-center justify-center transition-all duration-400 mb-5 border border-emerald-100/50 shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
            </div>
            <h4 class="text-base font-black text-slate-900 mb-2 group-hover:text-emerald-800 transition-colors">{{ !empty($settings['profil_budaya2_title']) ? $settings['profil_budaya2_title'] : 'Ritual Sedekah Bumi' }}</h4>
            <p class="text-sm text-slate-500 leading-relaxed font-medium flex-1">{{ !empty($settings['profil_budaya2_desc']) ? $settings['profil_budaya2_desc'] : 'Upacara adat tahunan sebagai wujud syukur atas hasil panen. Perayaan yang mempererat tali persaudaraan antar warga dan melestarikan warisan leluhur.' }}</p>
        </div>

        <div class="gsap-up s3 group bg-white p-7 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-2 transition-all duration-400 flex flex-col">
            <div class="w-12 h-12 bg-emerald-50 group-hover:bg-emerald-800 text-emerald-800 group-hover:text-white rounded-2xl flex items-center justify-center transition-all duration-400 mb-5 border border-emerald-100/50 shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </div>
            <h4 class="text-base font-black text-slate-900 mb-2 group-hover:text-emerald-800 transition-colors">{{ !empty($settings['profil_budaya3_title']) ? $settings['profil_budaya3_title'] : 'Guyub Rukun' }}</h4>
            <p class="text-sm text-slate-500 leading-relaxed font-medium flex-1">{{ !empty($settings['profil_budaya3_desc']) ? $settings['profil_budaya3_desc'] : 'Pola kehidupan sosial yang mengutamakan musyawarah mufakat, toleransi, dan mitigasi konflik secara kekeluargaan demi keharmonisan desa.' }}</p>
        </div>

    </div>
</section>

{{-- ===== POTENSI ALAM ===== --}}
<section class="bg-slate-50 border-y border-slate-100 py-20 mb-0">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl">
        <div class="grid md:grid-cols-2 gap-8 items-center">
            <div class="gsap-up space-y-5">
                <span class="inline-block text-xs font-black text-emerald-800 uppercase tracking-widest bg-emerald-50 border border-emerald-100 px-4 py-1.5 rounded-full">Potensi Unggulan</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Kekayaan Alam<br>& Komoditas Desa</h2>
                <p class="text-slate-500 text-sm leading-relaxed font-medium">Kecamatan Tutur dianugerahi alam pegunungan yang subur, mendukung berbagai komoditas pertanian dan wisata yang bernilai tinggi.</p>

                <div class="space-y-3">
                    @php
                    $potensi = [
                        [
                            'icon' => !empty($settings['profil_potensi1_icon']) ? $settings['profil_potensi1_icon'] : '🍎',
                            'nama' => !empty($settings['profil_potensi1_title']) ? $settings['profil_potensi1_title'] : 'Apel Malang',
                            'desc' => !empty($settings['profil_potensi1_desc']) ? $settings['profil_potensi1_desc'] : 'Komoditas utama, dikenal hingga mancanegara'
                        ],
                        [
                            'icon' => !empty($settings['profil_potensi2_icon']) ? $settings['profil_potensi2_icon'] : '🥛',
                            'nama' => !empty($settings['profil_potensi2_title']) ? $settings['profil_potensi2_title'] : 'Susu Sapi Perah',
                            'desc' => !empty($settings['profil_potensi2_desc']) ? $settings['profil_potensi2_desc'] : 'Kampung Susu sebagai wisata edukatif populer'
                        ],
                        [
                            'icon' => !empty($settings['profil_potensi3_icon']) ? $settings['profil_potensi3_icon'] : '🥦',
                            'nama' => !empty($settings['profil_potensi3_title']) ? $settings['profil_potensi3_title'] : 'Sayuran Dataran Tinggi',
                            'desc' => !empty($settings['profil_potensi3_desc']) ? $settings['profil_potensi3_desc'] : 'Kubis, wortel, bawang — hasil bumi segar berkualitas'
                        ],
                        [
                            'icon' => !empty($settings['profil_potensi4_icon']) ? $settings['profil_potensi4_icon'] : '🌿',
                            'nama' => !empty($settings['profil_potensi4_title']) ? $settings['profil_potensi4_title'] : 'Tanaman Obat & Herbal',
                            'desc' => !empty($settings['profil_potensi4_desc']) ? $settings['profil_potensi4_desc'] : 'Rimpang dan toga sebagai potensi UMKM herbal'
                        ]
                    ];
                    @endphp
                    @foreach($potensi as $item)
                    <div class="flex items-center gap-4 p-3.5 bg-white rounded-2xl border border-slate-100 hover:border-emerald-200 hover:shadow-sm transition-all duration-300">
                        <span class="text-2xl w-10 text-center shrink-0">{{ $item['icon'] }}</span>
                        <div>
                            <p class="text-sm font-black text-slate-900">{{ $item['nama'] }}</p>
                            <p class="text-xs text-slate-500 font-medium">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="gsap-up s2">
                <div class="bg-white rounded-3xl p-4 border border-slate-100 shadow-sm">
                    <div class="bg-slate-50 rounded-2xl p-6 space-y-4">
                        <div class="flex items-center gap-2 mb-4">
                            <svg class="w-5 h-5 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <h3 class="font-black text-slate-900 text-sm">Batas Wilayah Kec. Tutur</h3>
                        </div>
                        @php
                        $batas = [
                            ['arah'=>'Utara','batas'=> !empty($settings['profil_batas_utara']) ? $settings['profil_batas_utara'] : 'Kec. Puspo & Tosari'],
                            ['arah'=>'Selatan','batas'=> !empty($settings['profil_batas_selatan']) ? $settings['profil_batas_selatan'] : 'Kec. Purwodadi'],
                            ['arah'=>'Timur','batas'=> !empty($settings['profil_batas_timur']) ? $settings['profil_batas_timur'] : 'Kec. Lumbang'],
                            ['arah'=>'Barat','batas'=> !empty($settings['profil_batas_barat']) ? $settings['profil_batas_barat'] : 'Kec. Nongkojajar']
                        ];
                        @endphp
                        @foreach($batas as $b)
                        <div class="flex items-center gap-3 py-2.5 border-b border-slate-100 last:border-0">
                            <span class="w-16 text-xs font-bold text-slate-400 shrink-0">{{ $b['arah'] }}</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-800 shrink-0"></span>
                            <span class="text-sm font-semibold text-slate-800">{{ $b['batas'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== PETA ===== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 py-20 max-w-5xl">
    <div class="gsap-up text-center mb-10">
        <span class="inline-block text-xs font-black text-slate-600 uppercase tracking-widest bg-slate-100 border border-slate-200 px-4 py-1.5 rounded-full">Letak Geografis</span>
        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-3">Peta Wilayah</h2>
    </div>
    <div class="gsap-up bg-white rounded-3xl p-3 shadow-xl border border-slate-100 overflow-hidden">
        <div class="rounded-2xl overflow-hidden h-[380px] relative group border border-slate-100">
            @if(!empty($settings['map_iframe']))
                {!! $settings['map_iframe'] !!}
            @else
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31741.15!2d112.8!3d-7.85!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd6276bad8e0e0b%3A0xfe3398ef3c1fee54!2sKecamatan%20Tutur%2C%20Pasuruan%2C%20Jawa%20Timur!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                    class="grayscale-[40%] group-hover:grayscale-0 transition-all duration-700">
                </iframe>
            @endif
            <div class="absolute bottom-4 left-4 bg-white/95 backdrop-blur-sm rounded-2xl px-4 py-2.5 shadow-md border border-slate-100/80">
                <p class="text-xs font-black text-slate-900">📍 Kec. Tutur, Kab. Pasuruan</p>
                <p class="text-[10px] text-slate-400 font-medium">Jawa Timur · ±1.100 mdpl</p>
            </div>
        </div>
        <div class="mt-3">
            <a href="{{ !empty($settings['map_link']) ? $settings['map_link'] : 'https://maps.app.goo.gl/9aPzZ1zB1xXy4t5x9' }}" target="_blank"
               class="flex items-center justify-center gap-2.5 w-full bg-emerald-50 hover:bg-emerald-800 text-emerald-800 hover:text-white text-sm font-black py-3 rounded-2xl transition-all duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Buka Peta Lengkap & Rute Jalan
            </a>
        </div>
    </div>
</section>



@endsection





