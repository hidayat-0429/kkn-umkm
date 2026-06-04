@extends('layouts.app')

@section('title', 'Katalog UMKM Desa Pakukerto')

@section('content')

{{-- HERO SECTION: Dark Elegant Mode --}}
<section class="relative bg-slate-900 pt-16 pb-20 lg:pt-20 lg:pb-28 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.08),transparent_50%)]"></div>
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-96 h-96 bg-teal-500/10 rounded-full blur-[100px]"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide uppercase">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Katalog UMKM Desa Pakukerto
        </span>
        
        {{-- NETRAL: Kata 'Lokal Unggulan' diubah menjadi 'UMKM Lokal' --}}
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white mt-6 tracking-tight">
            Etalase Produk <span class="bg-gradient-to-r from-emerald-400 to-teal-300 bg-clip-text text-transparent">UMKM Lokal</span>
        </h1>
        
        <p class="mt-4 text-base text-slate-400 max-w-2xl mx-auto leading-relaxed">
            Dukung pergerakan ekonomi desa dengan membeli produk otentik karya masyarakat setempat. Jelajahi, hubungi, dan majukan UMKM Desa Pakukerto.
        </p>
    </div>
</section>

{{-- SEARCH BAR SECTION: Floating Dashboard Card --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-10 mb-12 z-20">
    <div class="bg-white rounded-3xl shadow-2xl shadow-slate-200/50 p-3 sm:p-4 border border-slate-100 max-w-4xl mx-auto flex flex-col md:flex-row items-center gap-4">
        
        <div class="hidden md:flex flex-col items-center justify-center px-6 border-r border-slate-100">
            <span class="text-2xl font-extrabold text-slate-800">{{ $umkms->total() }}</span>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">
                {{ request('search') ? 'Ditemukan' : 'Mitra' }}
            </span>
        </div>

        <form method="GET" action="{{ route('umkm') }}" class="flex-1 w-full flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1 w-full flex items-center group">
                <svg class="absolute left-4 w-5 h-5 text-slate-400 group-focus-within:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Cari nama toko, kerajinan, kuliner..." 
                    class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border-0 ring-1 ring-slate-200 focus:ring-2 focus:ring-emerald-500 rounded-2xl text-slate-700 text-sm transition-all duration-300"
                >
            </div>
            
            <div class="flex w-full sm:w-auto gap-2 shrink-0">
                @if(request('search'))
                    <a href="{{ route('umkm') }}" class="flex-1 sm:flex-none flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-600 px-5 py-3.5 rounded-xl text-sm font-semibold transition-colors">
                        Reset
                    </a>
                @endif
                <button 
                    type="submit" 
                    class="flex-1 sm:flex-none bg-emerald-600 hover:bg-emerald-500 text-white px-8 py-3.5 rounded-xl shadow-lg shadow-emerald-600/20 active:scale-[0.98] transition-all duration-200 text-sm font-bold tracking-wide"
                >
                    Cari
                </button>
            </div>
        </form>

    </div>
</section>

{{-- MITRA UMKM GRID LIST --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 sm:gap-8">
        
        @forelse($umkms as $umkm)
        <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col border border-slate-100 h-full">
            
            {{-- Bagian Foto Produk --}}
            <div class="relative overflow-hidden bg-slate-100 aspect-[4/3] w-full">
                <img 
                    src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : asset('images/no-image.png') }}" 
                    alt="{{ $umkm->nama_umkm }}" 
                    loading="lazy" 
                    class="w-full h-full object-cover transition-all duration-500 group-hover:scale-105 filter brightness-95 group-hover:brightness-100"
                    onerror="this.src='https://images.unsplash.com/photo-1563013544-824ae1d704d3?q=80&w=1000'"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <span class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm text-slate-800 text-[10px] font-bold px-2.5 py-1 rounded-lg border border-slate-200/60 shadow-sm uppercase tracking-wider">
                    {{ $umkm->kategori }}
                </span>
            </div>

            {{-- Bagian Teks & Konten --}}
            <div class="p-5 flex flex-col flex-1 justify-between space-y-4">
                <div class="space-y-1.5">
                    <h3 class="text-lg font-bold text-slate-900 line-clamp-1 group-hover:text-emerald-600 transition-colors">
                        {{ $umkm->nama_umkm }}
                    </h3>
                    <p class="text-slate-500 text-xs sm:text-sm line-clamp-2 leading-relaxed text-justify">
                        {{ \Illuminate\Support\Str::limit($umkm->deskripsi, 90) }}
                    </p>
                </div>

                {{-- Card Footer --}}
                <div class="pt-4 border-t border-slate-100/80 flex justify-between items-center">
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-medium text-slate-400">
                        <svg class="w-3.5 h-3.5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        {{ \Illuminate\Support\Str::limit($umkm->nama_pemilik ?? $umkm->pemilik, 12) }}
                    </span>
                    
                    <a href="{{ route('umkm.detail', $umkm->id) }}" class="text-[11px] font-bold text-emerald-600 bg-emerald-50 hover:bg-emerald-600 hover:text-white px-3.5 py-2 rounded-xl transition-all duration-200">
                        Detail Produk
                    </a>
                </div>
            </div>
            
        </div>
        
        @empty
        {{-- Tampilan jika pencarian / database kosong --}}
        <div class="col-span-full text-center py-20 bg-slate-50 rounded-3xl border border-dashed border-slate-200 px-4">
            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-5 shadow-sm border border-slate-100">
                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-slate-800">
                {{ request('search') ? 'Hasil Pencarian Kosong' : 'Belum Ada Mitra Terdaftar' }}
            </h2>
            <p class="mt-2 text-slate-500 max-w-sm mx-auto text-sm leading-relaxed">
                {{ request('search') ? 'Maaf, tidak ada produk atau toko yang cocok dengan kata kunci "'.request('search').'". Coba gunakan kata kunci lain.' : 'Data UMKM warga Desa Pakukerto masih kosong dan akan segera diperbarui.' }}
            </p>
            @if(request('search'))
                <a href="{{ route('umkm') }}" class="mt-6 inline-flex items-center justify-center bg-white text-slate-700 font-bold px-6 py-3 rounded-xl border border-slate-200 hover:bg-slate-50 hover:border-slate-300 shadow-sm text-sm transition-all">
                    Kembali ke Katalog
                </a>
            @endif
        </div>
        @endforelse

    </div>
</section>

{{-- PAGINATION --}}
@if($umkms->hasPages())
<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-24 flex justify-center">
    <div class="bg-white py-2 px-4 rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        {{ $umkms->links() }}
    </div>
</section>
@endif

@endsection