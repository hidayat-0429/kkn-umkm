@extends('layouts.app')

@section('title', $umkm->nama_umkm . ' - UMKM Desa Tutur')

@section('content')

<style>
    @keyframes fadeInUp {
        from { opacity:0; transform:translateY(30px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .afu { opacity:0; animation:fadeInUp .7s cubic-bezier(.16,1,.3,1) forwards; }
    .d1 { animation-delay: 100ms; } 
    .d2 { animation-delay: 200ms; }
    .d3 { animation-delay: 300ms; }
    .hero-mask { mask-image: linear-gradient(to bottom, black 60%, transparent 100%); }
    .info-row { display:flex; align-items:flex-start; gap:14px; padding-bottom:16px; border-bottom:1px solid #f1f5f9; }
    .info-row:last-child { border-bottom:none; padding-bottom:0; }
    .info-icon { width:42px; height:42px; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
</style>

{{-- HERO SECTION --}}
<div class="relative w-full h-[60vh] min-h-[400px] bg-slate-900 overflow-hidden">
    {{-- Background Image --}}
    <div class="absolute inset-0 hero-mask">
        <img src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : 'https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=1920' }}" 
             alt="{{ $umkm->nama_umkm }}" 
             class="w-full h-full object-cover opacity-80"
             loading="lazy"
             onerror="this.src='https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=1920'">
    </div>
    
    {{-- Gradient Overlay --}}
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/60 to-transparent"></div>

    {{-- Content in Hero --}}
    <div class="absolute inset-0 flex flex-col justify-end pb-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 afu d1">
            <nav class="flex items-center gap-2 text-[11px] font-black text-emerald-400 uppercase tracking-widest mb-4">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
                <span class="text-slate-500">/</span>
                <a href="{{ route('umkm') }}" class="hover:text-white transition-colors">UMKM</a>
                <span class="text-slate-500">/</span>
                <span class="text-white">{{ $umkm->kategori ?? 'Produk' }}</span>
            </nav>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-tight tracking-tight max-w-4xl drop-shadow-lg">
                {{ $umkm->nama_umkm }}
            </h1>
            <div class="mt-6 flex flex-wrap gap-4 items-center">
                @if($umkm->kategori)
                <span class="inline-flex items-center gap-2 bg-emerald-800/20 border border-emerald-800/30 backdrop-blur-md text-emerald-400 text-xs font-black px-4 py-2 rounded-xl shadow-lg">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    {{ $umkm->kategori }}
                </span>
                @endif
                <span class="inline-flex items-center gap-1.5 text-white text-sm font-semibold bg-white/10 backdrop-blur-md px-3 py-1.5 rounded-lg border border-white/10">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    {{ $umkm->nama_pemilik ?? $umkm->pemilik }}
                </span>
            </div>
        </div>
    </div>
</div>

{{-- MAIN CONTENT --}}
<div class="bg-slate-50 min-h-screen py-10 lg:py-16 -mt-8 relative z-10 rounded-t-[32px] border-t border-slate-200 shadow-[0_-20px_40px_rgba(0,0,0,0.1)]">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="max-w-6xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

            {{-- LEFT: DESKRIPSI & KONTEN --}}
            <div class="lg:col-span-8 space-y-8 afu d2">
                
                {{-- Deskripsi Card --}}
                <div class="bg-white p-7 sm:p-10 rounded-3xl shadow-sm border border-slate-200/60">
                    <h2 class="text-xl font-black text-slate-900 flex items-center gap-3 mb-6">
                        <span class="w-1.5 h-6 bg-amber-500 rounded-full"></span>
                        Profil & Deskripsi Produk
                    </h2>
                    <div class="prose prose-slate max-w-none text-slate-600 text-[15px] leading-relaxed font-medium">
                        {!! nl2br(e($umkm->deskripsi)) !!}
                    </div>
                </div>

                {{-- Tips Berbelanja --}}
                <div class="bg-gradient-to-br from-emerald-50 to-amber-50/50 border border-emerald-100 p-6 sm:p-8 rounded-3xl">
                    <h4 class="text-sm font-black text-emerald-800 uppercase tracking-widest mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Tips Berbelanja Aman & Nyaman
                    </h4>
                    <ul class="text-sm text-emerald-800/80 space-y-3 font-medium">
                        <li class="flex items-start gap-2.5"><span class="text-emerald-800 font-black mt-0.5">✓</span> Hubungi pemilik via WA untuk memastikan ketersediaan stok terbaru.</li>
                        <li class="flex items-start gap-2.5"><span class="text-emerald-800 font-black mt-0.5">✓</span> Tanyakan varian, ukuran, dan sistem pengiriman sebelum memesan.</li>
                        <li class="flex items-start gap-2.5"><span class="text-emerald-800 font-black mt-0.5">✓</span> Setiap pembelian Anda langsung mendukung kesejahteraan warga Desa Tutur.</li>
                    </ul>
                </div>

            </div>

            {{-- RIGHT: INFORMASI PRAKTIS (Sticky) --}}
            <div class="lg:col-span-4 space-y-6 afu d3 lg:sticky lg:top-24">
                
                {{-- Card Info --}}
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/60">
                    <h3 class="text-lg font-black text-slate-900 mb-6">Informasi Pemesanan</h3>
                    
                    <div class="space-y-5">
                        
                        {{-- Pemilik --}}
                        <div class="info-row">
                            <div class="info-icon bg-slate-50 text-slate-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Pemilik Usaha</p>
                                <p class="text-[15px] font-bold text-slate-800 mt-0.5">{{ $umkm->nama_pemilik ?? $umkm->pemilik }}</p>
                            </div>
                        </div>

                        {{-- WhatsApp --}}
                        @if($umkm->whatsapp)
                        <div class="info-row">
                            <div class="info-icon bg-emerald-50 text-emerald-800">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Nomor WhatsApp</p>
                                <p class="text-[15px] font-bold text-slate-800 mt-0.5">{{ $umkm->whatsapp }}</p>
                            </div>
                        </div>
                        @endif

                        {{-- Alamat --}}
                        @if($umkm->alamat)
                        <div class="info-row">
                            <div class="info-icon bg-emerald-50 text-emerald-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Lokasi Outlet / Produksi</p>
                                <p class="text-[15px] font-bold text-slate-800 mt-0.5 leading-relaxed">{{ $umkm->alamat }}</p>
                            </div>
                        </div>
                        @endif

                    </div>

                    {{-- CTA Buttons --}}
                    <div class="mt-6 pt-6 border-t border-slate-100 space-y-3">
                        @php
                            $phone = preg_replace('/[^0-9]/', '', $umkm->whatsapp ?? '');
                            if (str_starts_with($phone, '0')) $phone = '62' . substr($phone, 1);
                            $msg = urlencode("Halo, saya melihat profil *".$umkm->nama_umkm."* di Portal Desa Tutur. Saya tertarik untuk memesan/bertanya lebih lanjut tentang produk ini. 🙏");
                            
                            $mapsUrl = Str::startsWith($umkm->alamat, ['http://', 'https://']) 
                                ? $umkm->alamat 
                                : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($umkm->nama_umkm . ' ' . $umkm->alamat . ' Tutur Pasuruan');
                        @endphp
                        
                        @if($phone)
                        <a href="https://wa.me/{{ $phone }}?text={{ $msg }}" target="_blank"
                           class="flex items-center justify-center gap-2.5 w-full bg-emerald-800 hover:bg-emerald-800 text-white text-sm font-black py-4 rounded-2xl shadow-lg shadow-emerald-800/20 active:scale-[0.98] transition-all duration-300">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                            Pesan via WhatsApp
                        </a>
                        @endif
                        
                        @if($umkm->sosmed_link)
                        <a href="{{ $umkm->sosmed_link }}" target="_blank" rel="noopener noreferrer"
                           class="flex items-center justify-center gap-2.5 w-full bg-slate-900 hover:bg-slate-800 text-white text-sm font-black py-4 rounded-2xl shadow-lg shadow-slate-900/20 active:scale-[0.98] transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                            Kunjungi Toko / Medsos
                        </a>
                        @endif

                        @if($umkm->alamat)
                        <a href="{{ $mapsUrl }}" target="_blank"
                           class="flex items-center justify-center gap-2.5 w-full bg-amber-500 hover:bg-amber-600 text-white text-sm font-black py-4 rounded-2xl shadow-lg shadow-amber-500/20 active:scale-[0.98] transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            Buka di Google Maps
                        </a>
                        @endif
                    </div>
                </div>

                {{-- Share --}}
                <div class="bg-white p-5 rounded-3xl shadow-sm border border-slate-200/60 flex items-center justify-between gap-4">
                    <p class="text-xs font-black text-slate-500 uppercase tracking-widest">Bagikan</p>
                    <div class="flex gap-2">
                        <a href="https://wa.me/?text={{ urlencode('Cek produk UMKM menarik dari Desa Tutur: '.$umkm->nama_umkm.' - '.url()->current()) }}" target="_blank"
                           class="w-10 h-10 rounded-xl bg-[#25D366]/10 text-[#25D366] hover:bg-[#25D366] hover:text-white flex items-center justify-center transition-colors" title="Share via WhatsApp">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </a>
                        <button onclick="navigator.clipboard.writeText(window.location.href); this.classList.add('bg-slate-800','text-white'); setTimeout(()=>this.classList.remove('bg-slate-800','text-white'),2000)"
                                class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 flex items-center justify-center transition-colors" title="Copy Link">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        </button>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection



