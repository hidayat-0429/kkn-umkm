@extends('layouts.app')

@section('title', $berita->judul . ' - Berita Desa')

@section('content')

<!-- DARK HEADER SECTION: Konsisten dengan halaman Index -->
<section class="relative bg-slate-900 pt-16 pb-32 lg:pt-20 lg:pb-40 overflow-hidden">
    <!-- Efek Cahaya (Glow) -->
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.08),transparent_50%)]"></div>
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-96 h-96 bg-emerald-500/10 rounded-full blur-[100px]"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 max-w-4xl">
        
        <!-- TOMBOL KEMBALI (PREMIUM DARK MODE) -->
        <div class="mb-8">
            <a
                href="{{ route('berita') }}"
                class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-slate-400 hover:text-emerald-400 transition-colors group"
            >
                <div class="bg-slate-800/50 p-1.5 rounded-lg border border-slate-700/50 group-hover:border-emerald-500/30 group-hover:bg-emerald-500/10 transition-all">
                    <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </div>
                <span>Kembali ke Kabar Desa</span>
            </a>
        </div>

        <!-- METADATA & BADGE ARTIKEL -->
        <div class="flex flex-wrap items-center gap-3.5 mb-5">
            <span class="inline-flex items-center gap-1.5 bg-emerald-500/10 text-emerald-400 px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-wider border border-emerald-500/20">
                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                Berita Resmi
            </span>
            
            <span class="text-slate-600 text-xs hidden sm:inline">|</span>
            
            <div class="flex items-center gap-4 text-xs text-slate-400 font-medium">
                <!-- Tanggal -->
                <div class="flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>{{ $berita->created_at->format('d M Y') }}</span>
                </div>
                
                <!-- Waktu -->
                <div class="flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ $berita->created_at->format('H:i') }} WIB</span>
                </div>
            </div>
        </div>

        <!-- JUDUL UTAMA ARTIKEL -->
        <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-black text-white leading-tight tracking-tight max-w-3xl">
            {{ $berita->judul }}
        </h1>

    </div>
</section>

<!-- KARTU ARTIKEL MENGAMBANG (OVERLAPPING LAYOUT) -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-20 lg:-mt-24 z-20 pb-20">
    <div class="max-w-4xl mx-auto">
        <article class="bg-white rounded-[32px] overflow-hidden shadow-2xl shadow-slate-200/50 border border-slate-100">

            <!-- FOTO SAMPUL BERITA -->
            @if($berita->gambar)
                <div class="w-full h-[250px] sm:h-[400px] md:h-[500px] bg-slate-50 overflow-hidden relative group">
                    <img
                        src="{{ asset('storage/' . $berita->gambar) }}"
                        alt="{{ $berita->judul }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/20 to-transparent"></div>
                </div>
            @endif

            <!-- KONTEN INTI ARTIKEL -->
            <div class="p-6 sm:p-10 md:p-12 lg:p-16">
                
                <!-- ISI ARTIKEL (PREMIUM READABILITY MODE) -->
                <div class="prose prose-slate prose-emerald max-w-none text-slate-600 leading-relaxed text-base md:text-lg text-justify whitespace-pre-line antialiased font-medium">
                    {!! nl2br(e($berita->isi)) !!}
                </div>

                <!-- FOOTER ARTIKEL & FITUR INTEGRASI BAGIKAN -->
                <div class="mt-14 pt-8 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 text-sm font-medium text-slate-500">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-emerald-50 rounded-full flex items-center justify-center border border-emerald-100">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400">Diterbitkan Resmi Oleh</p>
                            <p class="font-bold text-slate-800">Pemerintah Desa Pakukerto</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center gap-3 w-full sm:w-auto">
                        <span class="text-slate-400 text-xs font-bold uppercase tracking-wider">Bagikan:</span>
                        <a 
                            href="https://api.whatsapp.com/send?text={{ urlencode($berita->judul . ' - ' . url()->current()) }}" 
                            target="_blank" 
                            class="flex-1 sm:flex-none bg-[#25D366] hover:bg-[#20b858] text-white px-5 py-2.5 rounded-xl transition-all duration-300 flex items-center justify-center gap-2 shadow-lg shadow-[#25D366]/20 font-bold active:scale-95"
                        >
                            <!-- Ikon Mini WhatsApp -->
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.713-1.457L0 24zm6.59-4.846c1.66.986 3.292 1.481 5.353 1.482 5.485 0 9.948-4.464 9.952-9.95.002-2.659-1.023-5.158-2.887-7.022A9.856 9.856 0 0 0 12.008 1.94c-5.49 0-9.957 4.468-9.96 9.953-.001 2.074.55 4.103 1.595 5.885l-.999 3.65 3.753-.984z"/>
                            </svg>
                            <span>WhatsApp</span>
                        </a>
                    </div>
                </div>

            </div>
        </article>

        <!-- TOMBOL NAVIGASI BAWAH -->
        <div class="mt-8 text-center">
            <a 
                href="{{ route('berita') }}" 
                class="inline-flex items-center justify-center bg-white border border-slate-200 text-slate-500 hover:text-emerald-600 hover:border-emerald-200 font-bold px-8 py-3.5 rounded-2xl text-sm shadow-sm hover:shadow-md transition-all duration-300"
            >
                Lihat Berita Lainnya
            </a>
        </div>

    </div>
</section>

@endsection