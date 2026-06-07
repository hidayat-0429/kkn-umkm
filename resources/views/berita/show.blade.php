@extends('layouts.app')

@section('title', $berita->judul . ' - Berita Desa Tutur')

@section('content')

<style>
    @keyframes fadeInUp {
        from { opacity:0; transform:translateY(24px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .afu { opacity:0; animation:fadeInUp .75s cubic-bezier(.16,1,.3,1) forwards; }
    .d1{animation-delay:80ms} .d2{animation-delay:200ms} .d3{animation-delay:350ms}
</style>

{{-- ===== HERO: DARK HEADER ===== --}}
<section class="relative bg-slate-950 pt-16 pb-32 lg:pt-20 lg:pb-40 overflow-hidden">
    {{-- Glow Effects --}}
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.1),transparent_50%)]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(20,184,166,0.06),transparent_50%)]"></div>
    <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-emerald-800/30 to-transparent"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 max-w-4xl">
        
        {{-- TOMBOL KEMBALI --}}
        <div class="mb-8 afu d1">
            <a href="{{ route('berita') }}" class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-slate-400 hover:text-emerald-400 transition-colors group">
                <div class="bg-slate-900 border border-slate-800 p-1.5 rounded-lg group-hover:border-emerald-800/30 group-hover:bg-emerald-800/10 transition-all">
                    <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </div>
                <span>Kembali ke Daftar Berita</span>
            </a>
        </div>

        {{-- METADATA --}}
        <div class="flex flex-wrap items-center gap-3.5 mb-5 afu d2">
            <span class="inline-flex items-center gap-1.5 bg-emerald-800/10 text-emerald-400 px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-wider border border-emerald-800/20">
                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                Berita Desa
            </span>
            
            <span class="text-slate-700 text-xs hidden sm:inline">|</span>
            
            <div class="flex items-center gap-4 text-xs text-slate-400 font-bold">
                <div class="flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    <span>{{ $berita->created_at->format('d M Y') }}</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span>{{ $berita->created_at->format('H:i') }} WIB</span>
                </div>
            </div>
        </div>

        {{-- JUDUL --}}
        <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-black text-white leading-[1.15] tracking-tight max-w-3xl afu d3">
            {{ $berita->judul }}
        </h1>

    </div>
</section>

{{-- ===== KONTEN ARTIKEL (OVERLAPPING) ===== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-20 lg:-mt-24 z-20 pb-20 afu d3">
    <div class="max-w-4xl mx-auto">
        
        <article class="bg-white rounded-[32px] overflow-hidden shadow-2xl shadow-slate-200/50 border border-slate-100">
            {{-- FOTO UTAMA --}}
            @if($berita->foto || $berita->foto)
            <div class="w-full h-[250px] sm:h-[400px] md:h-[500px] bg-slate-50 overflow-hidden relative group">
                <img
                    src="{{ asset('storage/' . ($berita->foto ?? $berita->foto)) }}"
                    alt="{{ $berita->judul }}"
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/20 to-transparent"></div>
            </div>
            @endif

            <div class="p-6 sm:p-10 md:p-12 lg:p-16">
                
                {{-- ISI ARTIKEL --}}
                <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed text-base md:text-[17px] text-left sm:text-justify font-medium">
                    {!! nl2br(e($berita->konten ?? $berita->isi)) !!}
                </div>

                {{-- FOOTER / SHARE --}}
                <div class="mt-14 pt-8 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6">
                    
                    {{-- Penulis --}}
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 bg-emerald-50 rounded-2xl flex items-center justify-center border border-emerald-100">
                            <svg class="w-5 h-5 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Diterbitkan Oleh</p>
                            <p class="text-sm font-black text-slate-800 mt-0.5">Admin Desa Tutur</p>
                        </div>
                    </div>
                    
                    {{-- Tombol Bagikan --}}
                    <div class="flex items-center gap-3 w-full sm:w-auto bg-slate-50 p-2 pl-4 rounded-2xl border border-slate-100">
                        <span class="text-slate-400 text-[10px] font-black uppercase tracking-wider">Bagikan</span>
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($berita->judul . ' - ' . url()->current()) }}" target="_blank" 
                           class="flex-1 sm:flex-none bg-[#25D366] hover:bg-[#20b858] text-white px-4 py-2 rounded-xl transition-all duration-300 flex items-center justify-center gap-2 shadow-sm font-bold active:scale-95 text-xs">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                            WhatsApp
                        </a>
                    </div>
                </div>

            </div>
        </article>

        {{-- TOMBOL NAV BAWAH --}}
        <div class="mt-8 text-center">
            <a href="{{ route('berita') }}" class="inline-flex items-center justify-center bg-white border border-slate-200 text-slate-500 hover:text-emerald-800 hover:border-emerald-200 font-bold px-8 py-3.5 rounded-2xl text-sm shadow-sm hover:shadow-md transition-all duration-300">
                ← Kembali ke Daftar Berita
            </a>
        </div>

    </div>
</section>

@endsection





