@extends('layouts.app')

@section('title', 'Destinasi Wisata Desa Tutur - Eksplorasi Alam Kecamatan Tutur, Pasuruan')

@section('content')

<style>
    @keyframes fadeInUp {
        from { opacity:0; transform:translateY(24px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .afu { opacity:0; animation:fadeInUp .75s cubic-bezier(.16,1,.3,1) forwards; }
    .d1{animation-delay:80ms} .d2{animation-delay:200ms} .d3{animation-delay:340ms}
    .reveal-up { opacity:0; transform:translateY(36px); transition:all .65s cubic-bezier(.16,1,.3,1); }
    .reveal-up.is-visible { opacity:1; transform:translateY(0); }
    .s1{transition-delay:60ms} .s2{transition-delay:140ms} .s3{transition-delay:220ms} .s4{transition-delay:300ms}
    .card-wisata { transition: transform .35s cubic-bezier(.16,1,.3,1), box-shadow .35s ease; }
    .card-wisata:hover { transform:translateY(-6px); box-shadow:0 24px 48px rgba(0,0,0,0.1); }
    .search-input { transition:all .25s ease; }
    .search-input:focus { background:white; box-shadow:0 0 0 4px rgba(16,185,129,0.1); border-color:#10b981; }
    .price-badge { font-variant-numeric: tabular-nums; }
</style>

{{-- ===== HERO ===== --}}
<section class="relative bg-slate-950 pt-16 pb-32 lg:pt-20 lg:pb-40 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_35%,rgba(16,185,129,0.12),transparent_55%)]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_75%,rgba(20,184,166,0.07),transparent_50%)]"></div>
    <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-emerald-500/40 to-transparent"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-5">
        <div class="afu d1">
            <span class="inline-flex items-center gap-2 border border-emerald-500/25 bg-emerald-500/8 text-emerald-400 px-4 py-1.5 rounded-full text-[11px] font-black tracking-widest uppercase">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                Pesona Wisata Alam Kec. Tutur
            </span>
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.12] afu d2">
            Jelajahi Ragam
            <span class="bg-gradient-to-r from-emerald-400 to-teal-300 bg-clip-text text-transparent"> Destinasi Wisata</span>
        </h1>
        <p class="text-slate-400 text-base max-w-xl mx-auto leading-relaxed font-medium afu d3">
            Dari hamparan kebun apel, Kampung Susu edukatif, hingga panorama pegunungan Tengger yang memukau. Temukan pengalaman tak terlupakan di Tutur.
        </p>

        {{-- HIGHLIGHTS --}}
        <div class="flex flex-wrap justify-center gap-4 pt-4 afu d3">
            @php
            $highlights = [
                ['emoji'=>'🍎','label'=>'Agrowisata Apel'],
                ['emoji'=>'🐄','label'=>'Kampung Susu'],
                ['emoji'=>'🌄','label'=>'Panorama Tengger'],
                ['emoji'=>'☕','label'=>'Cafe Alam'],
            ];
            @endphp
            @foreach($highlights as $h)
            <div class="flex items-center gap-2 bg-white/6 border border-white/10 backdrop-blur-sm rounded-full px-4 py-2">
                <span class="text-base">{{ $h['emoji'] }}</span>
                <span class="text-xs font-bold text-white/80">{{ $h['label'] }}</span>
            </div>
            @endforeach
        </div>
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
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white px-8 py-3.5 rounded-xl text-sm font-black tracking-wide transition-all duration-200 active:scale-[0.98] shadow-md shadow-emerald-600/15 cursor-pointer whitespace-nowrap">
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
            <a href="{{ route('wisata') }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold transition-all duration-200 {{ !$currentCat ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-50 text-slate-500 border border-slate-200 hover:border-emerald-300 hover:text-emerald-600' }}">
                Semua
            </a>
            @foreach($cats as $cat)
            <a href="{{ route('wisata', ['kategori'=>$cat, 'search'=>request('search')]) }}"
               class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold transition-all duration-200 {{ $currentCat == $cat ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-50 text-slate-500 border border-slate-200 hover:border-emerald-300 hover:text-emerald-600' }}">
                {{ $cat }}
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== WISATA GRID ===== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 sm:gap-6">

        @forelse($wisatas as $wisata)
        <div class="card-wisata reveal-up s{{ ($loop->index % 4) + 1 }} group bg-white rounded-3xl overflow-hidden border border-slate-200/60 shadow-sm flex flex-col h-full">

            {{-- Image --}}
            <div class="relative overflow-hidden bg-slate-100 aspect-[4/3]">
                <img
                    src="{{ $wisata->foto ? asset('storage/' . $wisata->foto) : '' }}"
                    alt="{{ $wisata->nama_wisata }}"
                    loading="lazy"
                    class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-107"
                    onerror="this.src='https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=800'"
                >
                {{-- Overlay on hover --}}
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-400"></div>

                {{-- Badges --}}
                <div class="absolute top-3.5 left-3.5 right-3.5 flex justify-between items-start">
                    @if($wisata->kategori)
                    <span class="bg-white/95 backdrop-blur-sm text-slate-800 text-[9px] font-black px-2 py-1 rounded-lg border border-slate-200/60 uppercase tracking-wider shadow-sm">
                        {{ $wisata->kategori }}
                    </span>
                    @endif
                    <span class="price-badge ml-auto text-[9px] font-black px-2.5 py-1 rounded-lg shadow-sm
                        {{ ($wisata->harga ?? 0) > 0 ? 'bg-amber-500 text-white' : 'bg-emerald-500 text-white' }}">
                        @if(($wisata->harga ?? 0) > 0)
                            Rp {{ number_format($wisata->harga, 0, ',', '.') }}
                        @else
                            Gratis
                        @endif
                    </span>
                </div>

                {{-- Quick view on hover --}}
                <div class="absolute inset-x-0 bottom-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-400 ease-out">
                    <a href="{{ route('wisata.detail', $wisata->id) }}"
                       class="block w-full bg-white/95 backdrop-blur-sm text-slate-900 text-xs font-black text-center py-2.5 rounded-xl hover:bg-emerald-500 hover:text-white transition-all duration-300">
                        Lihat Detail Lengkap
                    </a>
                </div>
            </div>

            {{-- Content --}}
            <div class="p-5 flex flex-col flex-1 gap-4">
                <div class="flex-1 space-y-1.5">
                    <h3 class="text-base font-black text-slate-900 line-clamp-1 group-hover:text-emerald-600 transition-colors duration-300 tracking-tight">
                        {{ $wisata->nama_wisata }}
                    </h3>
                    <p class="text-slate-500 text-xs line-clamp-2 leading-relaxed font-medium">
                        {{ \Illuminate\Support\Str::limit($wisata->deskripsi, 85) }}
                    </p>
                </div>

                {{-- Info Row --}}
                <div class="flex items-center gap-3 text-xs font-bold text-slate-400">
                    @if($wisata->jam_buka)
                    <span class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ $wisata->jam_buka }}
                    </span>
                    @endif
                </div>

                {{-- Action --}}
                <div class="pt-3 border-t border-slate-100">
                    <a href="{{ route('wisata.detail', $wisata->id) }}"
                       class="block w-full text-center text-xs font-black text-emerald-600 bg-emerald-50/80 hover:bg-emerald-600 hover:text-white py-2.5 rounded-xl transition-all duration-300">
                        Detail & Rute →
                    </a>
                </div>
            </div>

        </div>

        @empty
        {{-- Empty State --}}
        <div class="col-span-full text-center py-24 bg-slate-50/60 rounded-3xl border border-dashed border-slate-200 px-6 reveal-up">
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
<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-24 flex justify-center reveal-up">
    <div class="bg-white py-2 px-4 rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        {{ $wisatas->appends(request()->query())->links() }}
    </div>
</section>
@endif

{{-- ===== TIPS WISATA BANNER ===== --}}
<section class="bg-gradient-to-br from-slate-900 to-slate-950 border-t border-slate-800 py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl reveal-up">
        <div class="text-center mb-10">
            <span class="inline-block text-[10px] font-black text-emerald-400 uppercase tracking-widest border border-emerald-500/20 bg-emerald-500/8 px-3 py-1 rounded-full mb-3">Tips Berkunjung</span>
            <h2 class="text-2xl font-black text-white">Persiapkan Kunjungan Anda</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @php
            $tips = [
                ['icon'=>'🌡️','judul'=>'Bawa Jaket','desc'=>'Suhu di Tutur sejuk, sekitar 15–22°C. Terutama di pagi dan malam hari.'],
                ['icon'=>'📸','judul'=>'Waktu Terbaik','desc'=>'Pagi hari (06.00–09.00) untuk foto alam dengan kabut tipis yang indah.'],
                ['icon'=>'🚗','judul'=>'Akses Mudah','desc'=>'Dari Malang ±45 menit, dari Pasuruan kota ±60 menit via jalur pegunungan.'],
            ];
            @endphp
            @foreach($tips as $i => $tip)
            <div class="reveal-up s{{ $i+1 }} bg-slate-800/50 border border-slate-700/50 rounded-2xl p-5 hover:border-emerald-500/30 transition-colors duration-300">
                <span class="text-2xl block mb-3">{{ $tip['icon'] }}</span>
                <h4 class="text-sm font-black text-white mb-1.5">{{ $tip['judul'] }}</h4>
                <p class="text-xs text-slate-400 font-medium leading-relaxed">{{ $tip['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => { if(e.isIntersecting){ e.target.classList.add('is-visible'); observer.unobserve(e.target); } });
        }, { rootMargin:'0px 0px -40px 0px', threshold:0.05 });
        document.querySelectorAll('.reveal-up').forEach(el => observer.observe(el));
    });
</script>

@endsection