@extends('layouts.app')

@section('title', $wisata->nama_wisata . ' - Wisata Alam Desa Tutur')

@section('content')

<style>
    @keyframes fadeInUp {
        from { opacity:0; transform:translateY(20px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .afu { opacity:0; animation:fadeInUp .65s cubic-bezier(.16,1,.3,1) forwards; }
    .d1{animation-delay:80ms} .d2{animation-delay:200ms}
    .info-row { display:flex; align-items:flex-start; gap:14px; padding-bottom:16px; border-bottom:1px solid #f1f5f9; }
    .info-row:last-child { border-bottom:none; padding-bottom:0; }
    .info-icon { width:38px; height:38px; background:#f0fdf4; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
</style>

{{-- BREADCRUMB --}}
<div class="bg-white border-b border-slate-100">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <nav class="flex items-center gap-2 text-xs font-semibold text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-emerald-600 transition-colors">Beranda</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('wisata') }}" class="hover:text-emerald-600 transition-colors">Destinasi Wisata</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-700 font-bold truncate max-w-[200px]">{{ $wisata->nama_wisata }}</span>
        </nav>
    </div>
</div>

<div class="bg-slate-50 min-h-screen py-8 lg:py-14">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">

        {{-- BACK LINK --}}
        <div class="mb-6 max-w-6xl mx-auto afu d1">
            <a href="{{ route('wisata') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-emerald-600 transition-colors group">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar Wisata
            </a>
        </div>

        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-10 items-start">

            {{-- LEFT: FOTO + DESKRIPSI --}}
            <div class="lg:col-span-7 space-y-6 afu d1">

                {{-- Foto Card --}}
                <div class="bg-white p-3 rounded-3xl shadow-lg shadow-slate-200/40 border border-slate-100/80 overflow-hidden group">
                    <div class="relative aspect-[4/3] w-full rounded-2xl overflow-hidden bg-slate-100">
                        <img
                            src="{{ $wisata->foto ? asset('storage/' . $wisata->foto) : '' }}"
                            alt="{{ $wisata->nama_wisata }}"
                            class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-700 ease-out"
                            onerror="this.src='https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=1200'"
                        >
                        @if($wisata->kategori)
                        <span class="absolute top-4 left-4 bg-slate-900/90 backdrop-blur-sm text-white text-[10px] font-black px-3 py-1.5 rounded-xl uppercase tracking-wider">
                            {{ $wisata->kategori }}
                        </span>
                        @endif
                    </div>
                </div>

                {{-- Deskripsi Card --}}
                <div class="bg-white p-7 sm:p-9 rounded-3xl shadow-lg shadow-slate-200/40 border border-slate-100/80">
                    <h2 class="text-base font-black text-slate-900 uppercase tracking-widest flex items-center gap-2.5 mb-5">
                        <span class="w-1 h-5 bg-emerald-500 rounded-full"></span>
                        Tentang Destinasi
                    </h2>
                    <div class="text-slate-600 text-sm sm:text-[15px] leading-relaxed space-y-4 font-medium">
                        {!! nl2br(e($wisata->deskripsi)) !!}
                    </div>
                </div>

                {{-- Aturan / Tips --}}
                <div class="bg-gradient-to-br from-teal-50 to-emerald-50/50 border border-teal-100 p-6 rounded-3xl">
                    <h4 class="text-xs font-black text-teal-800 uppercase tracking-widest mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Panduan Berkunjung
                    </h4>
                    <ul class="text-xs text-teal-800/80 space-y-2.5 font-medium">
                        <li class="flex items-start gap-2"><span class="text-teal-500 font-black mt-0.5">✓</span> Bawa jaket atau pakaian hangat, suhu di Kecamatan Tutur relatif sejuk/dingin.</li>
                        <li class="flex items-start gap-2"><span class="text-teal-500 font-black mt-0.5">✓</span> Pastikan selalu menjaga kebersihan area sekitar dengan membuang sampah pada tempatnya.</li>
                        <li class="flex items-start gap-2"><span class="text-teal-500 font-black mt-0.5">✓</span> Dukung UMKM setempat dengan membeli produk kerajinan atau kuliner dari warga lokal.</li>
                    </ul>
                </div>

            </div>

            {{-- RIGHT: INFO + CTA (sticky) --}}
            <div class="lg:col-span-5 space-y-5 afu d2 lg:sticky lg:top-24">

                {{-- Main Info Card --}}
                <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/40 border border-slate-100/80 overflow-hidden">
                    {{-- Header --}}
                    <div class="bg-gradient-to-r from-slate-900 to-slate-800 p-6">
                        <span class="inline-flex items-center gap-1.5 bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 text-[9px] font-black uppercase tracking-widest px-2.5 py-1 rounded-full mb-3">
                            <span class="w-1 h-1 rounded-full bg-emerald-400 animate-pulse"></span>
                            Destinasi Unggulan Desa
                        </span>
                        <h1 class="text-xl sm:text-2xl font-black text-white leading-tight tracking-tight">
                            {{ $wisata->nama_wisata }}
                        </h1>
                    </div>

                    {{-- Info list --}}
                    <div class="p-6 space-y-5">

                        {{-- Tiket Masuk --}}
                        <div class="info-row">
                            <div class="info-icon bg-amber-50">
                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Tiket Masuk</p>
                                <p class="text-lg font-black text-emerald-600 mt-0.5">
                                    @if(($wisata->harga ?? 0) > 0)
                                        Rp {{ number_format($wisata->harga, 0, ',', '.') }}
                                    @else
                                        Gratis
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- Jam Operasional --}}
                        <div class="info-row">
                            <div class="info-icon">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Jam Operasional</p>
                                <p class="text-sm font-black text-slate-900 mt-0.5">{{ $wisata->jam_buka ?? '08:00 - 17:00 WIB' }}</p>
                            </div>
                        </div>

                        {{-- Lokasi --}}
                        <div class="info-row">
                            <div class="info-icon">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Alamat / Lokasi</p>
                                @if(Str::startsWith($wisata->lokasi, ['http://', 'https://']))
                                    <p class="text-sm font-bold text-slate-700 mt-0.5 truncate">Lihat via Google Maps</p>
                                @else
                                    <p class="text-sm font-semibold text-slate-700 mt-0.5 leading-relaxed">{{ $wisata->lokasi ?? 'Kecamatan Tutur' }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- CTA Buttons --}}
                    <div class="px-6 pb-6 space-y-3 border-t border-slate-50 pt-5 mt-2">
                        @if(Str::startsWith($wisata->lokasi, ['http://', 'https://']))
                        <a href="{{ $wisata->lokasi }}" target="_blank"
                           class="flex items-center justify-center gap-2.5 w-full bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-black py-4 rounded-2xl shadow-lg shadow-emerald-600/20 active:scale-[0.98] transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            Buka Petunjuk Rute Lokasi
                        </a>
                        @endif
                        <a href="{{ route('wisata') }}" class="flex items-center justify-center w-full text-sm font-bold border border-slate-200 text-slate-500 hover:text-emerald-600 hover:bg-emerald-50 hover:border-emerald-200 py-3.5 rounded-2xl transition-all duration-200">
                            ← Jelajahi Destinasi Lain
                        </a>
                    </div>
                </div>

                {{-- Share Card --}}
                <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
                    <p class="text-xs font-black text-slate-500 uppercase tracking-widest mb-3">Bagikan Ke Teman</p>
                    <div class="flex gap-2">
                        <a href="https://wa.me/?text={{ urlencode('Yuk liburan ke '.$wisata->nama_wisata.' di Desa Tutur! Cek info lengkapnya di sini: '.url()->current()) }}" target="_blank"
                           class="flex-1 flex items-center justify-center gap-2 bg-[#25D366] hover:opacity-90 text-white text-xs font-bold py-2.5 rounded-xl transition-opacity">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                            Kirim WA
                        </a>
                        <button onclick="navigator.clipboard.writeText(window.location.href); this.textContent='✓ Disalin!'; setTimeout(()=>this.textContent='Salin Link',2000)"
                                class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold py-2.5 rounded-xl transition-colors">
                            Salin Link
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection