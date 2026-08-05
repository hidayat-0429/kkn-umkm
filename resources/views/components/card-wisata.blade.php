@props(['wisata'])

<div {{ $attributes->merge(['class' => 'group bg-white rounded-3xl overflow-hidden border border-slate-200/60 shadow-sm flex flex-col h-full card-hover']) }}>
    {{-- Image --}}
    <div class="relative overflow-hidden bg-slate-100 aspect-[4/3]">
        <img src="{{ $wisata->foto ? asset('storage/' . $wisata->foto) : '' }}"
             alt="{{ $wisata->nama_wisata }}" loading="lazy"
             class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
             onerror="this.src='https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=800'">
        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
        
        {{-- Kategori badge --}}
        @if($wisata->kategori)
        <span class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm text-slate-800 text-[10px] font-black px-2.5 py-1.5 rounded-lg border border-slate-200/60 uppercase tracking-wider shadow-sm">
            {{ $wisata->kategori }}
        </span>
        @endif
        
        {{-- Harga badge --}}
        @if($wisata->harga > 0)
        <span class="absolute top-4 right-4 bg-amber-500 text-white text-[10px] font-black px-2.5 py-1.5 rounded-lg shadow-sm uppercase">
            Rp {{ number_format($wisata->harga, 0, ',', '.') }}
        </span>
        @else
        <span class="absolute top-4 right-4 bg-emerald-800 text-white text-[10px] font-black px-2.5 py-1.5 rounded-lg shadow-sm uppercase">
            Gratis
        </span>
        @endif
    </div>

    {{-- Content --}}
    <div class="p-5 flex flex-col flex-1">
        <div class="flex-1 space-y-1.5 mb-5">
            <h3 class="text-base font-black text-slate-900 group-hover:text-emerald-800 transition-colors line-clamp-1">
                {{ $wisata->nama_wisata }}
            </h3>
            <p class="text-slate-500 text-xs line-clamp-2 leading-relaxed font-medium">
                {{ \Illuminate\Support\Str::limit($wisata->deskripsi, 85) }}
            </p>
        </div>
        
        {{-- Action Footer --}}
        <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
            @if($wisata->jam_buka)
            <span class="flex items-center gap-1.5 text-[11px] font-bold text-slate-400">
                <svg class="w-3.5 h-3.5 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ $wisata->jam_buka }}
            </span>
            @endif
            <a href="{{ route('wisata.show', $wisata->id) }}" class="ml-auto flex items-center justify-center text-[11px] font-black text-emerald-800 bg-emerald-50 hover:bg-emerald-800 hover:text-white px-4 py-2.5 min-h-[44px] rounded-xl transition-all duration-300 whitespace-nowrap">
                Lihat Detail →
            </a>
        </div>
    </div>
</div>
