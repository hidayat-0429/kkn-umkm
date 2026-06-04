@extends('layouts.app')

@section('title', 'Katalog UMKM Desa Tutur - Produk Lokal Kecamatan Tutur')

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
    .card-umkm {
        transition: transform .35s cubic-bezier(.16,1,.3,1), box-shadow .35s ease;
    }
    .card-umkm:hover { transform: translateY(-6px); box-shadow: 0 24px 48px rgba(0,0,0,0.08); }
    .search-input { transition: all .25s ease; }
    .search-input:focus { background: white; box-shadow: 0 0 0 4px rgba(16,185,129,0.1); border-color: #10b981; }
</style>

{{-- ===== HERO ===== --}}
<section class="relative bg-slate-950 pt-16 pb-32 lg:pt-20 lg:pb-40 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_30%,rgba(20,184,166,0.1),transparent_55%)]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_70%,rgba(16,185,129,0.06),transparent_50%)]"></div>
    <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-teal-500/30 to-transparent"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-5">
        <div class="afu d1">
            <span class="inline-flex items-center gap-2 border border-teal-500/25 bg-teal-500/8 text-teal-400 px-4 py-1.5 rounded-full text-[11px] font-black tracking-widest uppercase">
                <span class="w-1.5 h-1.5 rounded-full bg-teal-400 animate-pulse"></span>
                Katalog UMKM Desa Tutur
            </span>
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.12] afu d2">
            Etalase Produk
            <span class="bg-gradient-to-r from-teal-400 to-emerald-400 bg-clip-text text-transparent"> UMKM Lokal</span>
        </h1>
        <p class="text-slate-400 text-base max-w-xl mx-auto leading-relaxed font-medium afu d3">
            Dukung pergerakan ekonomi desa dengan memilih produk otentik karya warga Tutur. Setiap pembelian langsung menopang kesejahteraan keluarga lokal.
        </p>
    </div>
</section>

{{-- ===== SEARCH FLOATING CARD ===== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-14 z-20 mb-14 afu d3">
    <div class="bg-white border border-slate-200/60 rounded-3xl shadow-2xl shadow-slate-200/50 p-4 sm:p-5 max-w-4xl mx-auto">
        <div class="flex flex-col md:flex-row items-center gap-4">

            {{-- Count badge --}}
            <div class="hidden md:flex flex-col items-center justify-center px-6 border-r border-slate-100 min-w-[110px] py-2">
                <span class="text-3xl font-black text-slate-900 leading-none tabular-nums">{{ $umkms->total() }}</span>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center mt-1.5">
                    {{ request('search') ? 'Ditemukan' : 'Produk UMKM' }}
                </span>
            </div>

            {{-- Search form --}}
            <form method="GET" action="{{ route('umkm') }}" class="flex-1 w-full flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari nama toko, kerajinan, kuliner desa..."
                           class="search-input w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 focus:outline-none rounded-2xl text-slate-700 text-sm font-medium">
                </div>
                <div class="flex gap-2 shrink-0">
                    @if(request('search'))
                    <a href="{{ route('umkm') }}" class="flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-600 px-5 py-3.5 rounded-xl text-sm font-bold transition-colors whitespace-nowrap">
                        ✕ Reset
                    </a>
                    @endif
                    <button type="submit" class="bg-teal-600 hover:bg-teal-500 text-white px-8 py-3.5 rounded-xl text-sm font-black tracking-wide transition-all duration-200 active:scale-[0.98] shadow-md shadow-teal-600/15 cursor-pointer whitespace-nowrap">
                        Cari Produk
                    </button>
                </div>
            </form>

        </div>

        {{-- Category filter pills --}}
        <div class="mt-4 pt-4 border-t border-slate-50 flex flex-wrap gap-2">
            <span class="text-xs font-bold text-slate-400 flex items-center mr-1">Filter:</span>
            @php
            $cats = ['Kuliner','Kerajinan','Pertanian','Herbal','Fashion','Minuman'];
            $currentCat = request('kategori');
            @endphp
            <a href="{{ route('umkm') }}" class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold transition-all duration-200 {{ !$currentCat ? 'bg-teal-600 text-white shadow-sm' : 'bg-slate-50 text-slate-500 border border-slate-200 hover:border-teal-300 hover:text-teal-600' }}">
                Semua
            </a>
            @foreach($cats as $cat)
            <a href="{{ route('umkm', ['kategori'=>$cat, 'search'=>request('search')]) }}"
               class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold transition-all duration-200 {{ $currentCat == $cat ? 'bg-teal-600 text-white shadow-sm' : 'bg-slate-50 text-slate-500 border border-slate-200 hover:border-teal-300 hover:text-teal-600' }}">
                {{ $cat }}
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== PRODUCT GRID ===== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-20">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 sm:gap-6">

        @forelse($umkms as $umkm)
        <div class="card-umkm reveal-up s{{ ($loop->index % 4) + 1 }} group bg-white rounded-3xl overflow-hidden border border-slate-200/60 shadow-sm flex flex-col h-full">

            {{-- Image --}}
            <div class="relative overflow-hidden bg-slate-100 aspect-[4/3]">
                <img
                    src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : '' }}"
                    alt="{{ $umkm->nama_umkm }}"
                    loading="lazy"
                    class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                    onerror="this.src='https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=800'"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                {{-- Kategori badge --}}
                @if($umkm->kategori)
                <span class="absolute top-3.5 left-3.5 bg-white/95 backdrop-blur-sm text-slate-800 text-[9px] font-black px-2 py-1 rounded-lg border border-slate-200/60 uppercase tracking-wider shadow-sm">
                    {{ $umkm->kategori }}
                </span>
                @endif
            </div>

            {{-- Content --}}
            <div class="p-5 flex flex-col flex-1 gap-4">
                <div class="flex-1 space-y-1.5">
                    <h3 class="text-base font-black text-slate-900 line-clamp-1 group-hover:text-teal-600 transition-colors duration-300">
                        {{ $umkm->nama_umkm }}
                    </h3>
                    <p class="text-slate-500 text-xs line-clamp-2 leading-relaxed font-medium">
                        {{ \Illuminate\Support\Str::limit($umkm->deskripsi, 90) }}
                    </p>
                </div>

                {{-- Card Footer --}}
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5 truncate min-w-0">
                        <div class="w-6 h-6 rounded-full bg-slate-100 flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-400 truncate">
                            {{ \Illuminate\Support\Str::limit($umkm->nama_pemilik ?? $umkm->pemilik ?? 'Warga Desa', 14) }}
                        </span>
                    </div>
                    <a href="{{ route('umkm.detail', $umkm->id) }}"
                       class="shrink-0 text-[11px] font-black text-teal-600 bg-teal-50/80 hover:bg-teal-600 hover:text-white px-3.5 py-2 rounded-xl transition-all duration-300 whitespace-nowrap">
                        Detail →
                    </a>
                </div>
            </div>

        </div>

        @empty
        {{-- Empty State --}}
        <div class="col-span-full text-center py-24 bg-slate-50/60 rounded-3xl border border-dashed border-slate-200 px-6 reveal-up">
            <div class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center mx-auto mb-5 shadow-sm border border-slate-100">
                <svg class="w-9 h-9 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <h2 class="text-xl font-black text-slate-800">
                {{ request('search') ? 'Produk Tidak Ditemukan' : 'Belum Ada Produk UMKM' }}
            </h2>
            <p class="mt-2 text-slate-500 max-w-sm mx-auto text-sm font-medium leading-relaxed">
                {{ request('search')
                    ? 'Tidak ada produk yang cocok dengan "'.request('search').'". Coba kata kunci lain.'
                    : 'Data UMKM Desa Tutur masih kosong. Admin sedang memperbarui katalog.' }}
            </p>
            @if(request('search'))
            <a href="{{ route('umkm') }}" class="mt-6 inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-900 hover:text-white hover:border-slate-900 text-slate-700 font-bold px-6 py-3 rounded-2xl text-sm transition-all duration-300 shadow-sm">
                ← Kembali ke Katalog
            </a>
            @endif
        </div>
        @endforelse

    </div>
</section>

{{-- ===== PAGINATION ===== --}}
@if($umkms->hasPages())
<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-24 flex justify-center reveal-up">
    <div class="bg-white py-2 px-4 rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        {{ $umkms->appends(request()->query())->links() }}
    </div>
</section>
@endif

{{-- ===== CTA: DAFTAR UMKM ===== --}}
<section class="bg-slate-50 border-t border-slate-100 py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-2xl text-center reveal-up">
        <div class="w-14 h-14 bg-teal-50 border border-teal-100 rounded-2xl flex items-center justify-center mx-auto mb-5">
            <svg class="w-7 h-7 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"/></svg>
        </div>
        <h2 class="text-2xl font-black text-slate-900">Punya Produk Unggulan?</h2>
        <p class="text-slate-500 text-sm font-medium mt-2 mb-6 leading-relaxed">Daftarkan UMKM Anda secara gratis dan jangkau lebih banyak pembeli dari seluruh penjuru daerah.</p>
        <a href="https://wa.me/6285655555555?text=Halo%2C%20saya%20ingin%20mendaftarkan%20UMKM%20saya%20di%20Portal%20Desa%20Tutur" target="_blank"
           class="inline-flex items-center gap-2.5 bg-teal-600 hover:bg-teal-500 text-white font-black px-7 py-4 rounded-2xl shadow-lg shadow-teal-600/20 transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] text-sm">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
            Daftar via WhatsApp — Gratis
        </a>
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