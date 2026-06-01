@extends('layouts.app')

@section('title', $berita->judul)

@section('content')

<section class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
    <div class="max-w-3xl mx-auto">

        <!-- TOMBOL KEMBALI (PREMIUM BACK BUTTON) -->
        <div class="mb-6">
            <a
                href="{{ route('berita') }}"
                class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-slate-400 hover:text-emerald-600 transition-colors group"
            >
                <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Kabar Desa</span>
            </a>
        </div>

        <!-- KARTU UTAMA ARTIKEL (EDITORIAL CONTAINER) -->
        <article class="bg-white rounded-[32px] overflow-hidden shadow-xl shadow-slate-200/40 border border-slate-100/80">

            <!-- FOTO SAMPUL BERITA -->
            @if($berita->gambar)
                <div class="w-full h-[240px] sm:h-[380px] md:h-[450px] bg-slate-50 overflow-hidden relative">
                    <img
                        src="{{ asset('storage/' . $berita->gambar) }}"
                        alt="{{ $berita->judul }}"
                        class="w-full h-full object-cover"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/20 to-transparent"></div>
                </div>
            @endif

            <!-- KONTEN INTI ARTIKEL -->
            <div class="p-6 sm:p-10 md:p-12 lg:p-14">
                
                <!-- METADATA & BADGE ARTIKEL -->
                <div class="flex flex-wrap items-center gap-3.5">
                    <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-wider border border-emerald-200/30">
                        <span class="w-1 h-1 bg-emerald-500 rounded-full"></span>
                        Berita Resmi
                    </span>
                    
                    <span class="text-slate-200 text-xs hidden sm:inline">|</span>
                    
                    <div class="flex items-center gap-4 text-xs text-slate-400 font-bold">
                        <!-- Tanggal -->
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>{{ $berita->created_at->format('d M Y') }}</span>
                        </div>
                        
                        <!-- Waktu -->
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ $berita->created_at->format('H:i') }} WIB</span>
                        </div>
                    </div>
                </div>

                <!-- JUDUL UTAMA ARTIKEL -->
                <h1 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-black text-slate-900 mt-5 leading-tight tracking-tight">
                    {{ $berita->judul }}
                </h1>

                <!-- GARIS AKSEN PEMBATAS DEKORATIF -->
                <div class="w-16 h-1 bg-emerald-600 rounded-full mt-5 mb-8"></div>

                <!-- ISI ARTIKEL (PREMIUM READABILITY MODE) -->
                <div class="text-slate-600 leading-relaxed text-sm sm:text-base md:text-lg text-justify whitespace-pre-line antialiased space-y-5 font-medium tracking-normal">
                    {!! nl2br(e($berita->isi)) !!}
                </div>

                <!-- FOOTER ARTIKEL & FITUR INTEGRASI BAGIKAN -->
                <div class="mt-12 pt-6 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 text-xs font-bold text-slate-400">
                    <div>
                        <p class="tracking-wide">Diterbitkan Resmi Oleh: <span class="text-slate-700 font-extrabold">Pemerintah Desa Pakukerto</span></p>
                    </div>
                    
                    <div class="flex items-center gap-2.5">
                        <span class="text-slate-400 font-medium">Bagikan warta:</span>
                        <a 
                            href="https://api.whatsapp.com/send?text={{ urlencode($berita->judul . ' - ' . url()->current()) }}" 
                            target="_blank" 
                            class="bg-emerald-600 hover:bg-emerald-700 text-white px-3.5 py-2 rounded-xl transition-all duration-300 flex items-center gap-2 shadow-md shadow-emerald-600/10"
                        >
                            <!-- Ikon Mini WhatsApp Vektor -->
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.713-1.457L0 24zm6.59-4.846c1.66.986 3.292 1.481 5.353 1.482 5.485 0 9.948-4.464 9.952-9.95.002-2.659-1.023-5.158-2.887-7.022A9.856 9.856 0 0 0 12.008 1.94c-5.49 0-9.957 4.468-9.96 9.953-.001 2.074.55 4.103 1.595 5.885l-.999 3.65 3.753-.984z"/>
                            </svg>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>

            </div>

        </article>

        <!-- TOMBOL NAVIGASI FOOTER -->
        <div class="mt-10 flex justify-center">
            <a 
                href="{{ route('berita') }}" 
                class="bg-white border border-slate-200 text-slate-500 hover:text-emerald-600 font-bold px-6 py-3 rounded-2xl text-xs sm:text-sm shadow-sm hover:shadow-md transition-all duration-300"
            >
                Lihat Berita Lainnya
            </a>
        </div>
    </div>
</section>

@endsection