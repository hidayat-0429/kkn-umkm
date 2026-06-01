@extends('layouts.app')

@section('title', 'Profil & Sejarah - Desa Pakukerto')

@section('content')

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14 overflow-hidden">
    
    <!-- HEADER SECTION -->
    <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 px-4 py-1.5 rounded-full text-xs font-bold border border-emerald-200/40 uppercase tracking-wider">
            Mengenal Lebih Dekat
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-none">
            Profil <span class="bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">Desa Pakukerto</span>
        </h1>
        <p class="mt-4 text-base sm:text-lg text-slate-500 leading-relaxed max-w-2xl mx-auto">
            Menjelajahi jejak sejarah, merawat warisan budaya, dan memetakan letak geografis desa kami yang asri dan penuh kearifan lokal.
        </p>
    </div>

    <!-- BAGIAN 1: SEJARAH DESA -->
    <section class="max-w-5xl mx-auto mb-20">
        <div class="bg-white rounded-[32px] shadow-xl shadow-slate-200/40 border border-slate-100 overflow-hidden flex flex-col md:flex-row">
            <!-- Kolom Gambar / Ilustrasi -->
            <div class="md:w-2/5 bg-slate-50 relative min-h-[250px] md:min-h-full">
                <!-- Placeholder Gambar Sejarah (Ganti src dengan foto jaman dulu/balai desa) -->
                <img src="https://images.unsplash.com/photo-1599707367072-cd6ada2bc375?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Sejarah Desa" class="absolute inset-0 w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent flex items-end p-8">
                    <div class="text-white">
                        <div class="w-10 h-1 bg-emerald-500 mb-3 rounded-full"></div>
                        <h3 class="text-xl font-bold tracking-wide">Sejak 1920</h3>
                    </div>
                </div>
            </div>
            
            <!-- Kolom Teks Sejarah -->
            <div class="md:w-3/5 p-8 sm:p-10 lg:p-12">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-extrabold text-slate-800">Sejarah Desa</h2>
                </div>
                
                <div class="space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed text-justify">
                    <p>
                        Desa Pakukerto memiliki sejarah panjang yang telah diwariskan secara turun-temurun. Konon, nama desa ini diambil dari gabungan kata peninggalan leluhur yang mencerminkan tekad masyarakat yang kuat dan kehidupan yang makmur.
                    </p>
                    <p>
                        Pada masa penjajahan, wilayah ini merupakan kawasan agraris yang menjadi salah satu lumbung pangan. Seiring berjalannya waktu, masyarakat mulai membangun tata pemerintahan desa yang terstruktur, mempertahankan semangat gotong royong sebagai fondasi utama dalam setiap pembangunan.
                    </p>
                    <p class="font-medium text-slate-800">
                        *Catatan: Teks sejarah ini dapat disesuaikan kembali dengan data riwayat asli dari narasumber sesepuh Desa Pakukerto.*
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- BAGIAN 2: BUDAYA & KEARIFAN LOKAL -->
    <section class="max-w-5xl mx-auto mb-20">
        <div class="text-center mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800">Budaya & Kearifan Lokal</h2>
            <div class="w-16 h-1 bg-emerald-600 mx-auto mt-4 rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Kartu Budaya 1 -->
            <div class="bg-white p-8 rounded-[28px] border border-slate-100 shadow-lg shadow-slate-200/30 hover:-translate-y-2 transition-transform duration-300">
                <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h4 class="text-lg font-bold text-slate-800 mb-3">Gotong Royong</h4>
                <p class="text-sm text-slate-500 leading-relaxed">
                    Tradisi kerja bakti membersihkan lingkungan dan membangun fasilitas umum yang masih mengakar kuat di setiap hari Minggu.
                </p>
            </div>

            <!-- Kartu Budaya 2 -->
            <div class="bg-white p-8 rounded-[28px] border border-slate-100 shadow-lg shadow-slate-200/30 hover:-translate-y-2 transition-transform duration-300">
                <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                    </svg>
                </div>
                <h4 class="text-lg font-bold text-slate-800 mb-3">Sedekah Bumi</h4>
                <p class="text-sm text-slate-500 leading-relaxed">
                    Ritual tahunan pasca panen raya sebagai wujud rasa syukur masyarakat agraris kepada Sang Pencipta atas hasil alam yang melimpah.
                </p>
            </div>

            <!-- Kartu Budaya 3 -->
            <div class="bg-white p-8 rounded-[28px] border border-slate-100 shadow-lg shadow-slate-200/30 hover:-translate-y-2 transition-transform duration-300">
                <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 mb-6">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="text-lg font-bold text-slate-800 mb-3">Ramah Tamah</h4>
                <p class="text-sm text-slate-500 leading-relaxed">
                    Sistem sosial kekerabatan yang erat, di mana budaya sapa, senyum, dan musyawarah mufakat selalu diutamakan dalam penyelesaian masalah.
                </p>
            </div>
        </div>
    </section>

    <!-- BAGIAN 3: DENAH & LOKASI DESA -->
    <section class="max-w-5xl mx-auto">
        <div class="bg-white rounded-[32px] p-2 sm:p-4 shadow-xl shadow-slate-200/40 border border-slate-100">
            <div class="bg-slate-50 rounded-[24px] p-6 sm:p-10">
                
                <div class="flex flex-col md:flex-row gap-10 items-center">
                    <!-- Deskripsi Lokasi -->
                    <div class="md:w-1/3 space-y-6">
                        <div>
                            <div class="inline-flex items-center gap-1.5 bg-slate-200 text-slate-700 px-3 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider mb-4">
                                Geografis
                            </div>
                            <h2 class="text-2xl font-extrabold text-slate-800 mb-2">Peta Lokasi</h2>
                            <p class="text-sm text-slate-500 leading-relaxed">
                                Secara geografis, Desa Pakukerto terletak di wilayah strategis yang didominasi oleh dataran rendah dan area perkebunan.
                            </p>
                        </div>

                        <div class="space-y-3">
                            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Batas Wilayah:</h4>
                            <ul class="text-sm text-slate-700 space-y-2 font-medium">
                                <li class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                    Utara: Desa Tetangga A
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                    Selatan: Desa Tetangga B
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                    Timur: Sungai Utama
                                </li>
                                <li class="flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                    Barat: Jalan Raya Lintas
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Embed Google Maps -->
                    <div class="md:w-2/3 w-full h-[300px] sm:h-[400px] rounded-2xl overflow-hidden border border-slate-200 shadow-inner relative group">
                        <!-- Ganti URL iframe ini dengan URL Share "Embed Map" dari Google Maps balai desa aslinya -->
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126907.03434105232!2d106.74233215160862!3d-6.229728026131102!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e945e34b9d%3A0x5371bf0fdad786a2!2sJakarta%2C%20Daerah%20Khusus%20Ibukota%20Jakarta!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade"
                            class="grayscale opacity-90 group-hover:grayscale-0 group-hover:opacity-100 transition-all duration-700"
                        ></iframe>
                    </div>
                </div>

            </div>
        </div>
    </section>

</div>

@endsection