@extends('layouts.app')

@section('title', $wisata->nama_wisata . ' - Wisata Alam Desa Tutur')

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
        <img src="{{ $wisata->foto ? asset('storage/' . $wisata->foto) : 'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=1920' }}" 
             alt="{{ $wisata->nama_wisata }}" 
             class="w-full h-full object-cover opacity-80"
             loading="lazy"
             onerror="this.src='https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=1920'">
    </div>
    
    {{-- Gradient Overlay --}}
    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-900/50 to-transparent"></div>

    {{-- Content in Hero --}}
    <div class="absolute inset-0 flex flex-col justify-end pb-12">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 afu d1">
            <nav class="flex items-center gap-2 text-[11px] font-black text-emerald-400 uppercase tracking-widest mb-4">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
                <span class="text-slate-500">/</span>
                <a href="{{ route('wisata') }}" class="hover:text-white transition-colors">Wisata</a>
                <span class="text-slate-500">/</span>
                <span class="text-white">{{ $wisata->kategori ?? 'Destinasi' }}</span>
            </nav>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-tight tracking-tight max-w-4xl drop-shadow-lg">
                {{ $wisata->nama_wisata }}
            </h1>
            <div class="mt-6 flex flex-wrap gap-4">
                @if($wisata->kategori)
                <span class="inline-flex items-center gap-2 bg-emerald-800/20 border border-emerald-800/30 backdrop-blur-md text-emerald-400 text-xs font-black px-4 py-2 rounded-xl shadow-lg">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    {{ $wisata->kategori }}
                </span>
                @endif
                <a href="#lokasi" class="inline-flex items-center gap-2 bg-white/10 border border-white/20 backdrop-blur-md hover:bg-white/20 text-white text-xs font-bold px-4 py-2 rounded-xl transition-all duration-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Lihat Peta
                </a>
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
                        <span class="w-1.5 h-6 bg-emerald-800 rounded-full"></span>
                        Tentang Destinasi
                    </h2>
                    <div class="prose prose-slate max-w-none text-slate-600 text-[15px] leading-relaxed font-medium">
                        {!! nl2br(e($wisata->deskripsi)) !!}
                    </div>
                </div>

                {{-- Aturan / Tips --}}
                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="bg-gradient-to-br from-emerald-50 to-amber-50 border border-emerald-100 p-6 rounded-3xl">
                        <h4 class="text-sm font-black text-emerald-800 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Saran Berkunjung
                        </h4>
                        <ul class="text-sm text-emerald-800/80 space-y-3 font-medium">
                            <li class="flex items-start gap-2.5"><span class="text-emerald-800 font-black mt-0.5">✓</span> Gunakan pakaian hangat (suhu sejuk).</li>
                            <li class="flex items-start gap-2.5"><span class="text-emerald-800 font-black mt-0.5">✓</span> Datang pagi hari untuk kabut & embun terbaik.</li>
                            <li class="flex items-start gap-2.5"><span class="text-emerald-800 font-black mt-0.5">✓</span> Bawa kamera untuk spot foto alami.</li>
                        </ul>
                    </div>
                    <div class="bg-gradient-to-br from-rose-50 to-orange-50 border border-rose-100 p-6 rounded-3xl">
                        <h4 class="text-sm font-black text-rose-800 uppercase tracking-widest mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            Aturan Lokasi
                        </h4>
                        <ul class="text-sm text-rose-800/80 space-y-3 font-medium">
                            <li class="flex items-start gap-2.5"><span class="text-rose-500 font-black mt-0.5">✗</span> Dilarang membuang sampah sembarangan.</li>
                            <li class="flex items-start gap-2.5"><span class="text-rose-500 font-black mt-0.5">✗</span> Dilarang merusak vegetasi/tanaman asli.</li>
                            <li class="flex items-start gap-2.5"><span class="text-rose-500 font-black mt-0.5">✗</span> Patuhi batas aman area tebing/jurang.</li>
                        </ul>
                    </div>
                </div>

                {{-- Video YouTube --}}
                @if($wisata->video_url)
                @php
                    $videoUrl = $wisata->video_url;
                    if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $videoUrl, $m)) {
                        $embedUrl = 'https://www.youtube.com/embed/' . $m[1] . '?rel=0&modestbranding=1';
                    } else {
                        $embedUrl = $videoUrl;
                    }
                @endphp
                <div class="bg-slate-900 rounded-3xl shadow-xl overflow-hidden p-2">
                    <div class="relative w-full rounded-2xl overflow-hidden bg-black" style="padding-bottom: 56.25%;">
                        <iframe src="{{ $embedUrl }}" class="absolute inset-0 w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy" title="Video {{ $wisata->nama_wisata }}"></iframe>
                    </div>
                </div>
                @endif

            </div>

            {{-- RIGHT: INFORMASI PRAKTIS (Sticky) --}}
            <div class="lg:col-span-4 space-y-6 afu d3 lg:sticky lg:top-24">
                
                {{-- Card Info --}}
                <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200/60">
                    <h3 class="text-lg font-black text-slate-900 mb-6">Informasi Praktis</h3>
                    
                    <div class="space-y-5">
                        {{-- Harga --}}
                        <div class="info-row">
                            <div class="info-icon bg-amber-50 text-amber-500">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Tiket Masuk</p>
                                <p class="text-xl font-black text-emerald-800 mt-0.5">
                                    @if(($wisata->harga ?? 0) > 0)
                                        Rp {{ number_format($wisata->harga, 0, ',', '.') }}
                                    @else
                                        Gratis
                                    @endif
                                </p>
                            </div>
                        </div>

                        {{-- Jam --}}
                        <div class="info-row">
                            <div class="info-icon bg-emerald-50 text-emerald-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Jam Operasional</p>
                                <p class="text-[15px] font-bold text-slate-800 mt-0.5">{{ $wisata->jam_buka ?? '08:00 - 17:00 WIB' }}</p>
                            </div>
                        </div>

                        {{-- Alamat --}}
                        <div class="info-row" id="lokasi">
                            <div class="info-icon bg-emerald-50 text-emerald-800">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-[11px] font-black text-slate-400 uppercase tracking-wider">Lokasi</p>
                                @if(Str::startsWith($wisata->lokasi, ['http://', 'https://']))
                                    <p class="text-[15px] font-bold text-slate-800 mt-0.5 truncate">Lihat via Google Maps</p>
                                @else
                                    <p class="text-[15px] font-bold text-slate-800 mt-0.5 leading-relaxed">{{ $wisata->lokasi ?? 'Kecamatan Tutur' }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- CTA Google Maps --}}
                    @php
                        $mapsUrl = Str::startsWith($wisata->lokasi, ['http://', 'https://']) 
                            ? $wisata->lokasi 
                            : 'https://www.google.com/maps/search/?api=1&query=' . urlencode($wisata->nama_wisata . ' ' . $wisata->lokasi . ' Tutur Pasuruan');
                    @endphp
                    @if($wisata->lokasi)
                    <div class="mt-6 pt-6 border-t border-slate-100">
                        <a href="{{ $mapsUrl }}" target="_blank"
                           class="flex items-center justify-center gap-2.5 w-full bg-amber-500 hover:bg-amber-600 text-white text-sm font-black py-4 rounded-2xl shadow-lg shadow-amber-500/20 active:scale-[0.98] transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            Buka di Google Maps
                        </a>
                    </div>
                    @endif
                </div>

                {{-- Share --}}
                <div class="bg-white p-5 rounded-3xl shadow-sm border border-slate-200/60 flex items-center justify-between gap-4">
                    <p class="text-xs font-black text-slate-500 uppercase tracking-widest">Bagikan</p>
                    <div class="flex gap-2">
                        <a href="https://wa.me/?text={{ urlencode('Yuk liburan ke '.$wisata->nama_wisata.' di Desa Tutur! Cek info lengkapnya di sini: '.url()->current()) }}" target="_blank"
                           class="w-10 h-10 rounded-xl bg-[#25D366]/10 text-[#25D366] hover:bg-[#25D366] hover:text-white flex items-center justify-center transition-colors" title="Share via WhatsApp">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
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



