@extends('layouts.app')

@section('title', 'Kabar Berita - Desa Tutur')

@section('content')

<style>
    @keyframes fadeInUp {
        from { opacity:0; transform:translateY(24px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .afu { opacity:0; animation:fadeInUp .75s cubic-bezier(.16,1,.3,1) forwards; }
    .d1{animation-delay:80ms} .d2{animation-delay:200ms} .d3{animation-delay:340ms}
    .card-berita { transition: transform .35s cubic-bezier(.16,1,.3,1), box-shadow .35s ease; }
    .card-berita:hover { transform:translateY(-6px); box-shadow:0 24px 48px rgba(0,0,0,0.08); }
    .search-input { transition:all .25s ease; }
    .search-input:focus { background:white; box-shadow:0 0 0 4px rgba(16,185,129,0.1); border-color:#10b981; }
</style>

{{-- ===== HERO ===== --}}
<section class="relative bg-slate-950 pt-16 pb-32 lg:pt-20 lg:pb-40 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_35%,rgba(16,185,129,0.12),transparent_55%)]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_75%,rgba(20,184,166,0.07),transparent_50%)]"></div>
    <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-emerald-800/40 to-transparent"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-5">
        <div class="afu d1">
            <span class="inline-flex items-center gap-2 border border-emerald-800/25 bg-emerald-800/8 text-emerald-400 px-4 py-1.5 rounded-full text-[11px] font-black tracking-widest uppercase">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                Informasi & Liputan Terkini
            </span>
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.12] afu d2">
            Kabar Berita
            <span class="bg-gradient-to-r from-emerald-400 to-amber-300 bg-clip-text text-transparent">Desa Tutur</span>
        </h1>
        <p class="text-slate-400 text-base max-w-xl mx-auto leading-relaxed font-medium afu d3">
            Pusat informasi kegiatan desa, pembangunan, agenda masyarakat, dan pencapaian Desa Tutur yang dirangkum secara transparan.
        </p>
    </div>
</section>

{{-- ===== SEARCH FLOATING CARD ===== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-14 z-20 mb-14 afu d3">
    <div class="bg-white border border-slate-200/60 rounded-3xl shadow-2xl shadow-slate-200/50 p-4 sm:p-5 max-w-4xl mx-auto">
        <div class="flex flex-col md:flex-row items-center gap-4">

            {{-- Count badge --}}
            <div class="hidden md:flex flex-col items-center justify-center px-6 border-r border-slate-100 min-w-[110px] py-2">
                <span class="text-3xl font-black text-slate-900 leading-none tabular-nums">{{ $berita->total() }}</span>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center mt-1.5">
                    {{ request('search') ? 'Ditemukan' : 'Artikel' }}
                </span>
            </div>

            {{-- Search form --}}
            <form method="GET" action="{{ route('berita') }}" class="flex-1 w-full flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari judul atau topik berita..."
                           class="search-input w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 focus:outline-none rounded-2xl text-slate-700 text-sm font-medium">
                </div>
                <div class="flex gap-2 shrink-0">
                    @if(request('search'))
                    <a href="{{ route('berita') }}" class="flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-600 px-5 py-3.5 rounded-xl text-sm font-bold transition-colors whitespace-nowrap">
                        ✕ Reset
                    </a>
                    @endif
                    <button type="submit" class="bg-emerald-800 hover:bg-emerald-900 text-white px-8 py-3.5 rounded-xl text-sm font-black tracking-wide transition-all duration-200 active:scale-[0.98] shadow-md shadow-emerald-800/15 cursor-pointer whitespace-nowrap">
                        Cari Berita
                    </button>
                </div>
            </form>
        </div>

        {{-- Quick Topic Filters (Keyword Search Shortcuts) --}}
        <div class="mt-4 pt-4 border-t border-slate-50 flex flex-wrap gap-2">
            <span class="text-xs font-bold text-slate-400 flex items-center mr-1">Topik Cepat:</span>
            @php
            $topiks = ['Pembangunan', 'Bantuan', 'Kesehatan', 'Kegiatan', 'Pendidikan'];
            $currentSearch = request('search');
            @endphp
            <a href="{{ route('berita') }}" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold transition-all duration-200 {{ !$currentSearch || !in_array($currentSearch, $topiks) ? 'bg-emerald-800 text-white shadow-sm' : 'bg-slate-50 text-slate-500 border border-slate-200 hover:border-emerald-300 hover:text-emerald-800' }}">
                Semua Berita
            </a>
            @foreach($topiks as $topik)
            <a href="{{ route('berita', ['search' => $topik]) }}"
               class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold transition-all duration-200 {{ $currentSearch == $topik ? 'bg-emerald-800 text-white shadow-sm' : 'bg-slate-50 text-slate-500 border border-slate-200 hover:border-emerald-300 hover:text-emerald-800' }}">
                {{ $topik }}
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== BERITA GRID ===== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 gsap-stagger">

        @forelse($berita as $b)
        <a href="{{ route('berita.show', $b->slug) }}" class="gsap-item card-berita group bg-white rounded-3xl overflow-hidden border border-slate-200/60 shadow-sm flex flex-col h-full block" style="opacity:0; transform:translateY(40px)">

            {{-- Image --}}
            <div class="relative overflow-hidden bg-slate-100 aspect-[16/10]">
                @if($b->foto || $b->foto)
                <img
                    src="{{ asset('storage/' . ($b->foto ?? $b->foto)) }}"
                    alt="{{ $b->judul }}"
                    loading="lazy"
                    class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                >
                @else
                <div class="w-full h-full bg-gradient-to-br from-slate-100 to-slate-200 flex flex-col items-center justify-center text-slate-400 group-hover:scale-105 transition-transform duration-700">
                    <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-.586-1.414l-4.5-4.5A2 2 0 0015.5 3H15m3 12h-3"/></svg>
                    <span class="text-[10px] font-black uppercase tracking-widest">No Image</span>
                </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                {{-- Date badge --}}
                <span class="absolute bottom-4 left-4 bg-white/95 backdrop-blur-sm text-slate-800 text-[9px] font-black px-2.5 py-1.5 rounded-lg shadow-sm border border-slate-200/50 flex items-center gap-1.5 uppercase tracking-wider">
                    <svg class="w-3.5 h-3.5 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ $b->created_at->format('d M Y') }}
                </span>
            </div>

            {{-- Content --}}
            <div class="p-6 flex flex-col flex-1">
                <h3 class="text-lg font-black text-slate-900 leading-snug line-clamp-2 group-hover:text-emerald-800 transition-colors duration-300 mb-3 tracking-tight">
                    {{ $b->judul }}
                </h3>
                <p class="text-slate-500 text-sm line-clamp-3 leading-relaxed font-medium flex-1">
                    {{ \Illuminate\Support\Str::limit(strip_tags($b->konten ?? $b->isi), 120) }}
                </p>

                {{-- Action --}}
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-emerald-800 text-xs font-black">
                    Baca Artikel Lengkap
                    <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </div>
            </div>

        </a>

        @empty
        {{-- Empty State --}}
        <div class="col-span-full text-center py-24 bg-slate-50/60 rounded-3xl border border-dashed border-slate-200 px-6 gsap-up">
            <div class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center mx-auto mb-5 shadow-sm border border-slate-100">
                <svg class="w-9 h-9 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-.586-1.414l-4.5-4.5A2 2 0 0015.5 3H15m3 12h-3"/>
                </svg>
            </div>
            <h2 class="text-xl font-black text-slate-800">
                {{ request('search') ? 'Berita Tidak Ditemukan' : 'Belum Ada Kabar Berita' }}
            </h2>
            <p class="mt-2 text-slate-500 max-w-sm mx-auto text-sm font-medium leading-relaxed">
                {{ request('search')
                    ? 'Tidak ada artikel yang cocok dengan pencarian Anda. Coba gunakan kata kunci lain.'
                    : 'Pihak desa belum mempublikasikan informasi atau artikel berita.' }}
            </p>
            @if(request('search'))
            <a href="{{ route('berita') }}" class="mt-6 inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-900 hover:text-white hover:border-slate-900 text-slate-700 font-bold px-6 py-3 rounded-2xl text-sm transition-all duration-300 shadow-sm">
                ← Tampilkan Semua Berita
            </a>
            @endif
        </div>
        @endforelse

    </div>
</section>

{{-- ===== PAGINATION ===== --}}
@if($berita->hasPages())
<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-24 flex justify-center gsap-up">
    <div class="bg-white py-2 px-4 rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        {{ $berita->appends(request()->query())->links() }}
    </div>
</section>
@endif



@endsection






