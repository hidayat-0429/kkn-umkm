@extends('layouts.app')

@section('title', 'Destinasi Wisata Desa Pakukerto')

@section('content')

<section class="relative bg-slate-900 pt-16 pb-20 lg:pt-20 lg:pb-28 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.08),transparent_50%)]"></div>
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-96 h-96 bg-emerald-500/10 rounded-full blur-[100px]"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide uppercase">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Pesona Wisata Desa Pakukerto
        </span>
        
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white mt-6 tracking-tight">
            Jelajahi Ragam Destinasi <span class="bg-gradient-to-r from-emerald-400 to-teal-300 bg-clip-text text-transparent">Wisata Lokal</span>
        </h1>
        
        <p class="mt-4 text-base text-slate-400 max-w-2xl mx-auto leading-relaxed">
            Mulai dari bersantai di cafe estetik, edukasi di Kampung Susu, hingga menikmati keasrian alam. Temukan pengalaman tak unutuk terlupakan di Desa Pakukerto.
        </p>
    </div>
</section>

<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-10 mb-12 z-20">
    <div class="bg-white rounded-3xl shadow-2xl shadow-slate-200/50 p-3 sm:p-4 border border-slate-100 max-w-4xl mx-auto flex flex-col md:flex-row items-center gap-4">
        
        <div class="hidden md:flex flex-col items-center justify-center px-6 border-r border-slate-100">
            <span class="text-2xl font-extrabold text-slate-800">{{ $wisatas->total() }}</span>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">
                {{ request('search') ? 'Ditemukan' : 'Destinasi' }}
            </span>
        </div>

        <form method="GET" action="{{ route('wisata') }}" class="flex-1 w-full flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1 w-full flex items-center group">
                <svg class="absolute left-4 w-5 h-5 text-slate-400 group-focus-within:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}" 
                    placeholder="Cari spot wisata, cafe, kampung susu..." 
                    class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border-0 ring-1 ring-slate-200 focus:ring-2 focus:ring-emerald-500 rounded-2xl text-slate-700 text-sm transition-all duration-300"
                >
            </div>
            
            <div class="flex w-full sm:w-auto gap-2 shrink-0">
                @if(request('search'))
                    <a href="{{ route('wisata') }}" class="flex-1 sm:flex-none flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-600 px-5 py-3.5 rounded-xl text-sm font-semibold transition-colors">
                        Reset
                    </a>
                @endif
                <button 
                    type="submit" 
                    class="flex-1 sm:flex-none bg-emerald-600 hover:bg-emerald-500 text-white px-8 py-3.5 rounded-xl shadow-lg shadow-emerald-600/20 active:scale-[0.98] transition-all duration-200 text-sm font-bold tracking-wide cursor-pointer"
                >
                    Cari
                </button>
            </div>
        </form>

    </div>
</section>

<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 sm:gap-8">
        
        @forelse($wisatas as $wisata)
        <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col border border-slate-100 h-full">
            
            <div class="relative overflow-hidden bg-slate-100 aspect-[4/3] w-full">
                <img 
                    src="{{ $wisata->foto ? asset('storage/' . $wisata->foto) : asset('images/no-image.png') }}" 
                    alt="{{ $wisata->nama_wisata }}" 
                    loading="lazy" 
                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                <span class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm text-slate-800 text-[10px] font-bold px-2.5 py-1 rounded-lg border border-slate-200/60 shadow-sm uppercase tracking-wider">
                    {{ $wisata->kategori }}
                </span>
            </div>

            <div class="p-5 flex flex-col flex-1 justify-between space-y-4">
                <div class="space-y-2">
                    <h3 class="text-base font-bold text-slate-900 line-clamp-1 group-hover:text-emerald-600 transition-colors tracking-tight">
                        {{ $wisata->nama_wisata }}
                    </h3>
                    <p class="text-slate-500 text-xs sm:text-sm line-clamp-2 leading-relaxed">
                        {{ \Illuminate\Support\Str::limit($wisata->deskripsi, 90) }}
                    </p>
                </div>

                <div class="space-y-2 pt-3 border-t border-slate-100/80">
                    <div class="flex items-center gap-1.5 text-xs font-medium text-slate-500">
                        <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ $wisata->jam_buka ?? '08:00 - 17:00' }}</span>
                    </div>

                    <div class="flex items-center gap-1.5 text-xs font-medium text-slate-500">
                        <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="font-bold text-slate-700">
                            @if($wisata->harga && $wisata->harga > 0)
                                Rp {{ number_format($wisata->harga, 0, ',', '.') }}
                            @else
                                Gratis / Terbuka
                            @endif
                        </span>
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <a href="{{ route('wisata.detail', $wisata->id) }}" class="w-full text-center text-xs font-bold text-emerald-600 bg-emerald-50 hover:bg-emerald-600 hover:text-white py-2.5 rounded-xl transition-all duration-200">
                        Detail Spot Wisata
                    </a>
                </div>
            </div>
            
        </div>
        
        @empty
        <div class="col-span-full text-center py-20 bg-slate-50 rounded-3xl border border-dashed border-slate-200 px-4">
            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-5 shadow-sm border border-slate-100">
                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h2a2.5 2.5 0 002.5-2.5V8a2 2 0 00-2-2h-.5A2.5 2.5 0 0113 3.5V2M14 22a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-slate-800">
                {{ request('search') ? 'Destinasi Tidak Ditemukan' : 'Belum Ada Destinasi Wisata' }}
            </h2>
            <p class="mt-2 text-slate-500 max-w-sm mx-auto text-sm leading-relaxed">
                {{ request('search') ? 'Maaf, tidak ada objek wisata yang cocok dengan kata kunci "'.request('search').'".' : 'Data objek wisata Desa Pakukerto belum dimasukkan.' }}
            </p>
            @if(request('search'))
                <a href="{{ route('wisata') }}" class="mt-6 inline-flex items-center justify-center bg-white text-slate-700 font-bold px-6 py-3 rounded-xl border border-slate-200 hover:bg-slate-50 hover:border-slate-300 shadow-sm text-sm transition-all">
                    Kembali ke Wisata
                </a>
            @endif
        </div>
        @endforelse

    </div>
</section>

@if($wisatas->hasPages())
<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-24 flex justify-center">
    <div class="bg-white py-2 px-4 rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        {{ $wisatas->links() }}
    </div>
</section>
@endif

@endsection