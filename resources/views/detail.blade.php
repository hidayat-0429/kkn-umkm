@extends('layouts.app')

@section('title', $umkm->nama_umkm . ' - UMKM Desa Tutur')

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
            <a href="{{ route('umkm') }}" class="hover:text-emerald-600 transition-colors">Katalog UMKM</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-slate-700 font-bold truncate max-w-[200px]">{{ $umkm->nama_umkm }}</span>
        </nav>
    </div>
</div>

<div class="bg-slate-50 min-h-screen py-8 lg:py-14">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">

        {{-- BACK LINK --}}
        <div class="mb-6 max-w-6xl mx-auto afu d1">
            <a href="{{ route('umkm') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-emerald-600 transition-colors group">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Katalog UMKM
            </a>
        </div>

        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-10 items-start">

            {{-- LEFT: FOTO + DESKRIPSI --}}
            <div class="lg:col-span-7 space-y-6 afu d1">

                {{-- Foto Card --}}
                <div class="bg-white p-3 rounded-3xl shadow-lg shadow-slate-200/40 border border-slate-100/80 overflow-hidden group">
                    <div class="relative aspect-[4/3] w-full rounded-2xl overflow-hidden bg-slate-100">
                        <img
                            src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : '' }}"
                            alt="{{ $umkm->nama_umkm }}"
                            class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-700 ease-out"
                            onerror="this.src='https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=1200'"
                        >
                        @if($umkm->kategori)
                        <span class="absolute top-4 left-4 bg-slate-900/90 backdrop-blur-sm text-white text-[10px] font-black px-3 py-1.5 rounded-xl uppercase tracking-wider">
                            {{ $umkm->kategori }}
                        </span>
                        @endif
                        <span class="absolute top-4 right-4 bg-emerald-500/90 backdrop-blur-sm text-white text-[10px] font-black px-3 py-1.5 rounded-xl flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                            Aktif Berproduksi
                        </span>
                    </div>
                </div>

                {{-- Deskripsi Card --}}
                <div class="bg-white p-7 sm:p-9 rounded-3xl shadow-lg shadow-slate-200/40 border border-slate-100/80">
                    <h2 class="text-base font-black text-slate-900 uppercase tracking-widest flex items-center gap-2.5 mb-5">
                        <span class="w-1 h-5 bg-teal-500 rounded-full"></span>
                        Profil & Deskripsi Produk
                    </h2>
                    <div class="text-slate-600 text-sm sm:text-[15px] leading-relaxed space-y-4 font-medium">
                        {!! nl2br(e($umkm->deskripsi)) !!}
                    </div>
                </div>

                {{-- Tips Berbelanja --}}
                <div class="bg-gradient-to-br from-emerald-50 to-teal-50/50 border border-emerald-100 p-6 rounded-3xl">
                    <h4 class="text-xs font-black text-emerald-800 uppercase tracking-widest mb-4 flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Tips Berbelanja Aman
                    </h4>
                    <ul class="text-xs text-emerald-800/80 space-y-2.5 font-medium">
                        <li class="flex items-start gap-2"><span class="text-emerald-500 font-black mt-0.5">✓</span> Hubungi pemilik via WA untuk memastikan ketersediaan stok terbaru.</li>
                        <li class="flex items-start gap-2"><span class="text-emerald-500 font-black mt-0.5">✓</span> Tanyakan varian, ukuran, dan sistem pengiriman sebelum memesan.</li>
                        <li class="flex items-start gap-2"><span class="text-emerald-500 font-black mt-0.5">✓</span> Setiap pembelian langsung mendukung kesejahteraan warga Desa Tutur.</li>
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
                            Mitra Resmi Desa Tutur
                        </span>
                        <h1 class="text-xl sm:text-2xl font-black text-white leading-tight tracking-tight">
                            {{ $umkm->nama_umkm }}
                        </h1>
                    </div>

                    {{-- Info list --}}
                    <div class="p-6 space-y-5">

                        {{-- Pemilik --}}
                        <div class="info-row">
                            <div class="info-icon">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Pemilik Usaha</p>
                                <p class="text-sm font-black text-slate-900 mt-0.5">{{ $umkm->nama_pemilik ?? $umkm->pemilik }}</p>
                            </div>
                        </div>

                        {{-- WhatsApp --}}
                        @if($umkm->whatsapp)
                        <div class="info-row">
                            <div class="info-icon">
                                <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">WhatsApp</p>
                                <p class="text-sm font-black text-slate-900 mt-0.5">{{ $umkm->whatsapp }}</p>
                            </div>
                        </div>
                        @endif

                        {{-- Alamat --}}
                        @if($umkm->alamat)
                        <div class="info-row">
                            <div class="info-icon">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider">Alamat</p>
                                <p class="text-sm font-semibold text-slate-700 mt-0.5 leading-relaxed">{{ $umkm->alamat }}</p>
                            </div>
                        </div>
                        @endif

                        {{-- Status --}}
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-wider mb-2">Status Produksi</p>
                            <span class="inline-flex items-center gap-2 bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-black px-3.5 py-2 rounded-xl">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                Aktif Menerima Pesanan
                            </span>
                        </div>
                    </div>

                    {{-- CTA Buttons --}}
                    <div class="px-6 pb-6 space-y-3">
                        @php
                            $phone = preg_replace('/[^0-9]/', '', $umkm->whatsapp ?? '');
                            if (str_starts_with($phone, '0')) $phone = '62' . substr($phone, 1);
                            $msg = urlencode("Halo, saya melihat profil *".$umkm->nama_umkm."* di Portal Desa Tutur. Saya tertarik untuk memesan/bertanya lebih lanjut tentang produk ini. 🙏");
                        @endphp
                        @if($phone)
                        <a href="https://wa.me/{{ $phone }}?text={{ $msg }}" target="_blank"
                           class="flex items-center justify-center gap-2.5 w-full bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-black py-4 rounded-2xl shadow-lg shadow-emerald-600/20 active:scale-[0.98] transition-all duration-300">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                            Hubungi & Pesan via WhatsApp
                        </a>
                        @endif
                        <a href="{{ route('umkm') }}" class="flex items-center justify-center w-full text-sm font-bold border border-slate-200 text-slate-500 hover:text-emerald-600 hover:bg-emerald-50 hover:border-emerald-200 py-3.5 rounded-2xl transition-all duration-200">
                            ← Jelajahi UMKM Lainnya
                        </a>
                    </div>
                </div>

                {{-- Share Card --}}
                <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm">
                    <p class="text-xs font-black text-slate-500 uppercase tracking-widest mb-3">Bagikan Produk Ini</p>
                    <div class="flex gap-2">
                        <a href="https://wa.me/?text={{ urlencode('Cek produk UMKM keren dari Desa Tutur: '.$umkm->nama_umkm.' - '.url()->current()) }}" target="_blank"
                           class="flex-1 flex items-center justify-center gap-2 bg-[#25D366] hover:opacity-90 text-white text-xs font-bold py-2.5 rounded-xl transition-opacity">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                            WA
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