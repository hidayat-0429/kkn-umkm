@extends('layouts.app')

@section('title', 'Tentang Portal - Desa Pakukerto')

@section('content')

<!-- HERO SECTION: Premium Dark Style -->
<section class="relative bg-slate-900 pt-16 pb-28 lg:pt-20 lg:pb-36 overflow-hidden">
    <!-- Efek Cahaya / Glow Ambient -->
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.08),transparent_50%)]"></div>
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-96 h-96 bg-emerald-500/10 rounded-full blur-[100px]"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide uppercase">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Transparansi & Inovasi
        </span>
        
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white mt-6 tracking-tight">
            Tentang <span class="bg-gradient-to-r from-emerald-400 to-teal-300 bg-clip-text text-transparent">Sistem Informasi</span> Desa
        </h1>
        
        <p class="mt-4 text-base text-slate-400 max-w-2xl mx-auto leading-relaxed">
            Satu pintu aplikasi digital terpadu untuk mempermudah akses informasi publik dan mempercepat laju pertumbuhan ekonomi warga lokal.
        </p>
    </div>
</section>

<!-- MAIN CARD SECTION: Overlapping Style -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-16 lg:-mt-20 z-20 mb-20 max-w-4xl">
    <div class="bg-white rounded-[32px] p-8 sm:p-12 border border-slate-100 shadow-2xl shadow-slate-200/50 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-emerald-50/10 to-transparent pointer-events-none"></div>
        
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center relative z-10">
            <!-- Kolom Ikon Aksentuasi -->
            <div class="md:col-span-3 text-center md:text-left">
                <div class="w-20 h-20 bg-emerald-50 text-emerald-600 rounded-3xl flex items-center justify-center border border-emerald-100/60 shadow-inner mx-auto md:mx-0 transform rotate-3">
                    <svg class="w-10 h-10 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 00.495-7.467 5.99 5.99 0 00-1.925 3.546 5.974 5.974 0 01-2.133-1A3.75 3.75 0 0012 18z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 21m3.613-5.096L13 21m-1.387-5.096a5.122 5.122 0 002.572-1.065 4 4 0 10-7.135 0 5.122 5.122 0 002.573 1.065z" />
                    </svg>
                </div>
            </div>
            
            <!-- Kolom Teks Narasi -->
            <div class="md:col-span-9 space-y-3">
                <h3 class="text-xl font-black text-slate-900 tracking-tight">Kenapa Menggunakan Digitalisasi?</h3>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed text-justify font-medium">
                    Portal Website Desa Pakukerto dirancang khusus untuk mengatasi hambatan jarak dan waktu dalam pelayanan publik. Kami percaya bahwa transparansi tata kelola berita desa serta publikasi katalog UMKM yang menarik mampu mengundang minat investor sekaligus menjangkau konsumen luar daerah secara organik.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- LAYANAN UNGGULAN SECTION -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-24 max-w-5xl">
    <div class="text-center mb-12">
        <span class="text-xs font-black text-emerald-600 uppercase tracking-widest bg-emerald-50 px-3 py-1 rounded-lg border border-emerald-100">Ekosistem Platform</span>
        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-3">Layanan Unggulan Website</h2>
        <div class="w-12 h-1 bg-emerald-600 mx-auto mt-4 rounded-full"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Layanan 1: UMKM -->
        <div class="group bg-white p-6 sm:p-8 rounded-[28px] border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col sm:flex-row gap-5 h-full">
            <div class="w-14 h-14 bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white rounded-2xl flex items-center justify-center transition-colors duration-300 border border-emerald-100/50 shadow-inner shrink-0">
                <svg class="w-7 h-7 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.119-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
            </div>
            <div>
                <h4 class="font-black text-slate-800 text-base tracking-tight group-hover:text-emerald-600 transition-colors">Etalase Digital UMKM</h4>
                <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed font-medium">
                    Membantu seluruh produk kerajinan dan kuliner khas warga desa agar tampil rapi, profesional, dan mudah dikenal di mesin pencarian internet skala luas.
                </p>
            </div>
        </div>

        <!-- Layanan 2: Kabar Berita -->
        <div class="group bg-white p-6 sm:p-8 rounded-[28px] border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col sm:flex-row gap-5 h-full">
            <div class="w-14 h-14 bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white rounded-2xl flex items-center justify-center transition-colors duration-300 border border-emerald-100/50 shadow-inner shrink-0">
                <svg class="w-7 h-7 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125H3.375A1.125 1.125 0 012.25 20.25V4.625c0-.621.504-1.125 1.125-1.125H16.5M16.5 4.625V20.25M16.5 4.625A2.25 2.25 0 0118.75 2.5h1.375c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125H18.75" />
                </svg>
            </div>
            <div>
                <h4 class="font-black text-slate-800 text-base tracking-tight group-hover:text-emerald-600 transition-colors">Kanal Berita Resmi</h4>
                <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed font-medium">
                    Menyajikan pengumuman transparan, agenda rapat, penyaluran bantuan sosial, hingga kegiatan kepemudaan secara akurat demi menangkal disinformasi.
                </p>
            </div>
        </div>

        <!-- Layanan 3: Lapor Desa -->
        <div class="group bg-white p-6 sm:p-8 rounded-[28px] border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col sm:flex-row gap-5 h-full">
            <div class="w-14 h-14 bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white rounded-2xl flex items-center justify-center transition-colors duration-300 border border-emerald-100/50 shadow-inner shrink-0">
                <svg class="w-7 h-7 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 01-.923 1.785A5.969 5.969 0 006 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337z" />
                </svg>
            </div>
            <div>
                <h4 class="font-black text-slate-800 text-base tracking-tight group-hover:text-emerald-600 transition-colors">Layanan Aspirasi & Aduan</h4>
                <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed font-medium">
                    Fasilitas interaktif bagi warga untuk melaporkan infrastruktur rusak, keluhan, maupun saran konstruktif yang langsung diteruskan ke perangkat desa.
                </p>
            </div>
        </div>

        <!-- Layanan 4: Promosi Wisata (BARU) -->
        <div class="group bg-white p-6 sm:p-8 rounded-[28px] border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col sm:flex-row gap-5 h-full">
            <div class="w-14 h-14 bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white rounded-2xl flex items-center justify-center transition-colors duration-300 border border-emerald-100/50 shadow-inner shrink-0">
                <svg class="w-7 h-7 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z" />
                </svg>
            </div>
            <div>
                <h4 class="font-black text-slate-800 text-base tracking-tight group-hover:text-emerald-600 transition-colors">Promosi Potensi Wisata</h4>
                <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed font-medium">
                    Memperkenalkan pesona alam, budaya, dan destinasi wisata unggulan desa untuk menarik minat wisatawan dan menggerakkan ekonomi kreatif.
                </p>
            </div>
        </div>

    </div>
</section>

@endsection