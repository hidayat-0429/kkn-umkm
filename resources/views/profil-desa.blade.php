@extends('layouts.app')

@section('title', 'Profil & Sejarah - Desa Pakukerto')

@section('content')

<!-- HERO SECTION: Premium Dark Style -->
<section class="relative bg-slate-900 pt-16 pb-28 lg:pt-20 lg:pb-36 overflow-hidden">
    <!-- Efek Cahaya / Glow Ambient -->
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.08),transparent_50%)]"></div>
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-96 h-96 bg-emerald-500/10 rounded-full blur-[100px]"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide uppercase">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Mengenal Lebih Dekat
        </span>
        
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white mt-6 tracking-tight">
            Profil & Sejarah <span class="bg-gradient-to-r from-emerald-400 to-teal-300 bg-clip-text text-transparent">Desa Pakukerto</span>
        </h1>
        
        <p class="mt-4 text-base text-slate-400 max-w-2xl mx-auto leading-relaxed">
            Menjelajahi jejak sejarah luhur, merawat warisan adat kebudayaan, dan memetakan bentang geografis desa yang asri, mandiri, serta penuh kearifan lokal.
        </p>
    </div>
</section>

<!-- SEJARAH DESA SECTION: Overlapping Card Style -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-16 lg:-mt-20 z-20 mb-20 max-w-5xl">
    <div class="bg-white rounded-[32px] shadow-2xl shadow-slate-200/50 border border-slate-100 overflow-hidden flex flex-col md:flex-row">
        
        <!-- Kolom Gambar / Dokumentasi Masa Lalu -->
        <div class="md:w-2/5 bg-slate-950 relative min-h-[300px] md:min-h-full overflow-hidden group">
            <img 
                src="https://images.unsplash.com/photo-1599707367072-cd6ada2bc375?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                alt="Sejarah Desa Pakukerto" 
                class="absolute inset-0 w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-700"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent flex items-end p-8">
                <div class="relative">
                    <div class="w-12 h-1 bg-emerald-500 mb-3 rounded-full"></div>
                    <span class="text-[10px] uppercase tracking-widest font-black text-emerald-400">Linimasa Berdiri</span>
                    <h3 class="text-2xl font-black text-white tracking-wide mt-0.5">Sejak Tahun 1920</h3>
                </div>
            </div>
        </div>
        
        <!-- Kolom Isi Narasi Sejarah -->
        <div class="md:w-3/5 p-8 sm:p-10 lg:p-14 flex flex-col justify-center">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 border border-emerald-100">
                    <svg class="w-5 h-5 stroke-[2]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Riwajat & Asal-Usul Desa</h2>
            </div>
            
            <div class="space-y-4 text-slate-600 text-sm sm:text-base leading-relaxed text-justify font-medium">
                <p>
                    Desa Pakukerto memiliki riwayat historis panjang yang telah diwariskan secara turun-temurun dari para sesepuh babat alas. Konon, penamaan desa diambil dari gabungan filosofi luhur yang mencerminkan keteguhan tekad serta kehidupan masyarakat yang gemah ripah loh jinawi (makmur dan sejahtera).
                </p>
                <p>
                    Sejak zaman kolonial, wilayah geografi Pakukerto terkenal sebagai kawasan agraris subur penjaga lumbung pangan daerah. Seiring berkembangnya peradaban, nilai kegotongroyongan tetap dijaga ketat menjadi pilar fondasi utama roda pemerintahan desa dan kerukunan warga hingga era digital saat ini.
                </p>
                
                <div class="mt-4 p-4 rounded-2xl bg-slate-50 border border-slate-100 flex gap-3 items-start">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-xs text-slate-400 leading-relaxed font-bold italic">
                        Catatan Teknis: Narasi sejarah resmi di atas dapat disunting secara berkala melalui berkas arsip atau disesuaikan dengan hasil wawancara narasumber otentik saksi sejarah Desa Pakukerto.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- BUDAYA & KEARIFAN LOKAL SECTION -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 mb-24 max-w-5xl">
    <div class="text-center mb-12">
        <span class="text-xs font-black text-emerald-600 uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100">Kultur Sosial</span>
        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-3">Budaya & Kebiasaan Warga</h2>
        <div class="w-12 h-1 bg-emerald-600 mx-auto mt-4 rounded-full"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Budaya 1 -->
        <div class="group bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col h-full">
            <div class="w-14 h-14 bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white rounded-2xl flex items-center justify-center transition-colors duration-300 mb-6 border border-emerald-100/50 shadow-inner">
                <svg class="w-7 h-7 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <h4 class="text-lg font-bold text-slate-900 mb-3 group-hover:text-emerald-600 transition-colors">Gugur Gunung (Gotong Royong)</h4>
            <p class="text-sm text-slate-500 leading-relaxed font-medium">
                Tradisi bahu-membahu membersihkan saluran irigasi pertanian, pemeliharaan fasilitas umum, dan pembangunan sarana ibadah yang rutin diselenggarakan warga.
            </p>
        </div>

        <!-- Budaya 2 -->
        <div class="group bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col h-full">
            <div class="w-14 h-14 bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white rounded-2xl flex items-center justify-center transition-colors duration-300 mb-6 border border-emerald-100/50 shadow-inner">
                <svg class="w-7 h-7 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                </svg>
            </div>
            <h4 class="text-lg font-bold text-slate-900 mb-3 group-hover:text-emerald-600 transition-colors">Ritual Sedekah Bumi</h4>
            <p class="text-sm text-slate-500 leading-relaxed font-medium">
                Upacara adat berkala pasca-panen sebagai representasi ungkapan rasa syukur kolektif masyarakat atas karunia kelimpahan hasil bumi tani yang subur.
            </p>
        </div>

        <!-- Budaya 3 -->
        <div class="group bg-white p-8 rounded-[32px] border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col h-full">
            <div class="w-14 h-14 bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white rounded-2xl flex items-center justify-center transition-colors duration-300 mb-6 border border-emerald-100/50 shadow-inner">
                <svg class="w-7 h-7 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h4 class="text-lg font-bold text-slate-900 mb-3 group-hover:text-emerald-600 transition-colors">Guyub Rukun</h4>
            <p class="text-sm text-slate-500 leading-relaxed font-medium">
                Pola tata kehidupan kekeluargaan sosial yang mengutamakan musyawarah mufakat, tegur sapa ramah, serta mitigasi konflik secara internal kekerabatan.
            </p>
        </div>
    </div>
</section>

<!-- GEOGRAFIS & MAPS SECTION -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-20 max-w-5xl">
    <div class="bg-white rounded-[32px] p-3 sm:p-4 shadow-xl shadow-slate-200/40 border border-slate-100">
        <div class="bg-slate-50 rounded-[24px] p-6 sm:p-8 md:p-12">
            
            <div class="flex flex-col lg:flex-row gap-12 items-center">
                <!-- Deskripsi Wilayah -->
                <div class="lg:w-2/5 space-y-6 w-full">
                    <div>
                        <span class="inline-flex items-center gap-1.5 bg-slate-200 text-slate-700 px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider mb-3">
                            Letak Geografis
                        </span>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Peta Batas Wilayah</h2>
                        <p class="text-sm text-slate-500 leading-relaxed mt-2 font-medium">
                            Secara topografi, kawasan tata ruang Desa Pakukerto berada pada area strategis jalur ekonomi utama yang didominasi hamparan hijau ladang perkebunan datar.
                        </p>
                    </div>

                    <div class="border-t border-slate-200/80 pt-5 space-y-3">
                        <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest">Batas Batas Geografis:</h4>
                        <ul class="text-sm text-slate-700 space-y-3 font-semibold">
                            <li class="flex items-center gap-3">
                                <span class="w-2 h-2 bg-emerald-500 rounded-full shrink-0"></span>
                                <span class="text-slate-400 font-medium w-14">Utara:</span>
                                <span class="text-slate-800">Desa Suka Makmur</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="w-2 h-2 bg-emerald-500 rounded-full shrink-0"></span>
                                <span class="text-slate-400 font-medium w-14">Selatan:</span>
                                <span class="text-slate-800">Kecamatan Seberang</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="w-2 h-2 bg-emerald-500 rounded-full shrink-0"></span>
                                <span class="text-slate-400 font-medium w-14">Timur:</span>
                                <span class="text-slate-800">Aliran Sungai Brantas</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="w-2 h-2 bg-emerald-500 rounded-full shrink-0"></span>
                                <span class="text-slate-400 font-medium w-14">Barat:</span>
                                <span class="text-slate-800">Jalan Raya Provinsi KM 12</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Google Maps Card Block -->
                <div class="lg:w-3/5 w-full h-[320px] sm:h-[420px] rounded-2xl overflow-hidden border border-slate-200/60 shadow-inner relative group shrink-0">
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

@endsection