@extends('layouts.app')

@section('title', 'Destinasi Wisata Desa Tutur - Eksplorasi Alam Kecamatan Tutur, Pasuruan')

@section('content')


{{-- ===== HERO ===== --}}
<section class="relative bg-slate-950 pt-16 pb-32 lg:pt-20 lg:pb-40 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_35%,rgba(16,185,129,0.12),transparent_55%)]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_75%,rgba(20,184,166,0.07),transparent_50%)]"></div>
    <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-emerald-800/40 to-transparent"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-5">
        <div class="afu d1">
            <span class="inline-flex items-center gap-2 border border-emerald-800/25 bg-emerald-800/8 text-emerald-400 px-4 py-1.5 rounded-full text-[11px] font-black tracking-widest uppercase">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                Pesona Wisata Alam Kec. Tutur
            </span>
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.12] afu d2">
            Jelajahi Ragam
            <span class="bg-gradient-to-r from-emerald-400 to-amber-300 bg-clip-text text-transparent"> Destinasi Wisata</span>
        </h1>
        <p class="text-slate-400 text-base max-w-xl mx-auto leading-relaxed font-medium afu d3">
            Dari hamparan kebun apel, Kampung Susu edukatif, hingga panorama pegunungan Tengger yang memukau. Temukan pengalaman tak terlupakan di Tutur.
        </p>


    </div>
</section>

{{-- ===== SEARCH FLOATING CARD ===== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-14 z-20 mb-14 afu d3">
    <div class="bg-white border border-slate-200/60 rounded-3xl shadow-2xl shadow-slate-200/50 p-4 sm:p-5 max-w-4xl mx-auto">
        <div class="flex flex-col md:flex-row items-center gap-4">

            {{-- Count badge --}}
            <div class="hidden md:flex flex-col items-center justify-center px-6 border-r border-slate-100 min-w-[110px] py-2">
                <span class="text-3xl font-black text-slate-900 leading-none tabular-nums">{{ $wisatas->total() }}</span>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center mt-1.5">
                    {{ request('search') ? 'Ditemukan' : 'Destinasi' }}
                </span>
            </div>

            {{-- Search form --}}
            <form method="GET" action="{{ route('wisata') }}" class="flex-1 w-full flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari destinasi, spot foto, cafe alam..."
                           class="search-input w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 focus:outline-none rounded-2xl text-slate-700 text-sm font-medium">
                </div>
                <div class="flex gap-2 shrink-0">
                    @if(request('search'))
                    <a href="{{ route('wisata') }}" class="flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-600 px-5 py-3.5 rounded-xl text-sm font-bold transition-colors whitespace-nowrap">
                        ✕ Reset
                    </a>
                    @endif
                    <button type="submit" class="bg-emerald-800 hover:bg-emerald-900 text-white px-8 py-3.5 rounded-xl text-sm font-black tracking-wide transition-all duration-200 active:scale-[0.98] shadow-md shadow-emerald-800/15 cursor-pointer whitespace-nowrap">
                        Cari Wisata
                    </button>
                </div>
            </form>
        </div>

        {{-- Category pills --}}
        <div class="mt-4 pt-4 border-t border-slate-50 flex flex-wrap gap-2">
            <span class="text-xs font-bold text-slate-400 flex items-center mr-1">Tipe:</span>
            @php
            $cats = ['Agrowisata','Edukasi','Alam','Kuliner','Petualangan'];
            $currentCat = request('kategori');
            @endphp
            <a href="{{ route('wisata') }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold transition-all duration-200 {{ !$currentCat ? 'bg-emerald-800 text-white shadow-sm' : 'bg-slate-50 text-slate-500 border border-slate-200 hover:border-emerald-300 hover:text-emerald-800' }}">
                Semua
            </a>
            @foreach($cats as $cat)
            <a href="{{ route('wisata', ['kategori'=>$cat, 'search'=>request('search')]) }}"
               class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold transition-all duration-200 {{ $currentCat == $cat ? 'bg-emerald-800 text-white shadow-sm' : 'bg-slate-50 text-slate-500 border border-slate-200 hover:border-emerald-300 hover:text-emerald-800' }}">
                {{ $cat }}
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== WISATA GRID ===== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 sm:gap-6 gsap-stagger">

        @forelse($wisatas as $wisata)
        <x-card-wisata :wisata="$wisata" class="gsap-item" style="opacity:0; transform:translateY(40px)" />

        @empty
        {{-- Empty State --}}
        <div class="col-span-full text-center py-24 bg-slate-50/60 rounded-3xl border border-dashed border-slate-200 px-6 gsap-up">
            <div class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center mx-auto mb-5 shadow-sm border border-slate-100">
                <svg class="w-9 h-9 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h2a2.5 2.5 0 002.5-2.5V8a2 2 0 00-2-2h-.5A2.5 2.5 0 0113 3.5V2"/>
                </svg>
            </div>
            <h2 class="text-xl font-black text-slate-800">
                {{ request('search') ? 'Destinasi Tidak Ditemukan' : 'Belum Ada Destinasi Wisata' }}
            </h2>
            <p class="mt-2 text-slate-500 max-w-sm mx-auto text-sm font-medium leading-relaxed">
                {{ request('search')
                    ? 'Tidak ada wisata yang cocok dengan "'.request('search').'". Coba kata kunci lain.'
                    : 'Data destinasi wisata Desa Tutur sedang diperbarui oleh admin.' }}
            </p>
            @if(request('search'))
            <a href="{{ route('wisata') }}" class="mt-6 inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-900 hover:text-white hover:border-slate-900 text-slate-700 font-bold px-6 py-3 rounded-2xl text-sm transition-all duration-300 shadow-sm">
                ← Kembali ke Wisata
            </a>
            @endif
        </div>
        @endforelse

    </div>
</section>

{{-- ===== PAGINATION ===== --}}
@if($wisatas->hasPages())
<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-24 flex justify-center gsap-up">
    <div class="bg-white py-2 px-4 rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        {{ $wisatas->appends(request()->query())->links() }}
    </div>
</section>
@endif

{{-- ===== TIPS WISATA BANNER ===== --}}
<section class="bg-gradient-to-br from-slate-900 to-slate-950 border-t border-slate-800 py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl gsap-up">
        <div class="text-center mb-10">
            <span class="inline-block text-[10px] font-black text-emerald-400 uppercase tracking-widest border border-emerald-800/20 bg-emerald-800/8 px-3 py-1 rounded-full mb-3">Tips Berkunjung</span>
            <h2 class="text-2xl font-black text-white">Persiapkan Kunjungan Anda</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 gsap-stagger">
            @php
            $tips = [
                ['icon'=>'🌡️','judul'=>'Bawa Jaket','desc'=>'Suhu di Tutur sejuk, sekitar 15–22°C. Terutama di pagi dan malam hari.'],
                ['icon'=>'📸','judul'=>'Waktu Terbaik','desc'=>'Pagi hari (06.00–09.00) untuk foto alam dengan kabut tipis yang indah.'],
                ['icon'=>'🚗','judul'=>'Akses Mudah','desc'=>'Dari Malang ±45 menit, dari Pasuruan kota ±60 menit via jalur pegunungan.'],
            ];
            @endphp
            @foreach($tips as $i => $tip)
            <div class="gsap-item bg-slate-800/50 border border-slate-700/50 rounded-2xl p-5 hover:border-emerald-800/30 transition-colors duration-300" style="opacity:0; transform:translateY(40px)">
                <span class="text-2xl block mb-3">{{ $tip['icon'] }}</span>
                <h4 class="text-sm font-black text-white mb-1.5">{{ $tip['judul'] }}</h4>
                <p class="text-xs text-slate-400 font-medium leading-relaxed">{{ $tip['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>


@endsection






