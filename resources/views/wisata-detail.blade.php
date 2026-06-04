@extends('layouts.app')

@section('title', $wisata->nama_wisata . ' - Wisata Desa Pakukerto')

@section('content')

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
    
    <div class="mb-8 max-w-5xl mx-auto">
        <a href="{{ route('wisata') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 hover:text-emerald-600 transition-colors group">
            <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Ragam Wisata
        </a>
    </div>

    <article class="max-w-5xl mx-auto bg-white rounded-[32px] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
        
        {{-- BAGIAN FOTO/HERO BANNER --}}
        <div class="relative w-full h-56 sm:h-72 lg:h-96 bg-slate-100 overflow-hidden">
            <img 
                src="{{ $wisata->foto ? asset('storage/' . $wisata->foto) : asset('images/no-image.png') }}" 
                alt="{{ $wisata->nama_wisata }}"
                class="w-full h-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-slate-950/20 to-transparent"></div>
            
            <span class="absolute top-6 left-6 bg-emerald-600 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-md uppercase tracking-wider">
                {{ $wisata->kategori }}
            </span>
        </div>

        {{-- BAGIAN KONTEN UTAMA & SIDEBAR INFO --}}
        <div class="p-6 sm:p-10 lg:p-12">
            <div class="flex flex-col lg:flex-row gap-10">
                
                {{-- Kolom Kiri: Judul dan Deskripsi --}}
                <div class="flex-1 space-y-6">
                    <div class="space-y-2">
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-slate-900 tracking-tight leading-tight">
                            {{ $wisata->nama_wisata }}
                        </h1>
                        <div class="w-12 h-1 bg-emerald-500 rounded-full"></div>
                    </div>

                    <div class="text-slate-600 text-sm sm:text-base leading-relaxed space-y-4 text-justify">
                        {!! nl2br(e($wisata->deskripsi)) !!}
                    </div>
                </div>

                {{-- Kolom Kanan: Kotak Informasi Spot --}}
                <div class="w-full lg:w-80 shrink-0 space-y-6">
                    
                    <div class="bg-slate-50 border border-slate-100 p-6 rounded-2xl space-y-4">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200/60 pb-2">
                            Informasi Spot
                        </h3>

                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-500">Jam Operasional</h4>
                                <p class="text-sm font-semibold text-slate-800 mt-0.5">
                                    {{ $wisata->jam_buka ?? '08:00 - 17:00 WIB' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-500">Harga Tiket</h4>
                                <p class="text-sm font-semibold text-slate-800 mt-0.5">
                                    @if($wisata->harga && $wisata->harga > 0)
                                        Rp {{ number_format($wisata->harga, 0, ',', '.') }}
                                    @else
                                        Gratis / Terbuka
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-500">Lokasi</h4>
                                <div class="mt-0.5">
                                    @if(Str::startsWith($wisata->lokasi, ['http://', 'https://']))
                                        <a href="{{ $wisata->lokasi }}" target="_blank" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 hover:underline">
                                            Buka Google Maps →
                                        </a>
                                    @else
                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ $wisata->lokasi ?? 'Wilayah Desa Pakukerto' }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-xs font-bold text-slate-500">Status Destinasi</h4>
                                <p class="text-sm font-semibold text-emerald-700 flex items-center gap-1.5 mt-0.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Aktif Terbuka
                                </p>
                            </div>
                        </div>

                    </div>

                    {{-- Tips Berkunjung --}}
                    <div class="border border-dashed border-slate-200 p-6 rounded-2xl">
                        <h4 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                            💡 Tips Berkunjung:
                        </h4>
                        <ul class="text-xs text-slate-500 space-y-1.5 list-disc pl-4 leading-relaxed">
                            <li>Jagalah kebersihan area sekitar wisata dengan membuang sampah pada tempatnya.</li>
                            <li>Gunakan pakaian yang nyaman sesuai tipe wisata alam/edukasi.</li>
                            <li>Dukung ekonomi lokal dengan membeli produk makanan/kerajinan di sekitar lokasi.</li>
                        </ul>
                    </div>

                </div>

            </div>
        </div>
        
    </article>
</div>

@endsection