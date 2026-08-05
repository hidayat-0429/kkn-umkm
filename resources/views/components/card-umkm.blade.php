@props(['umkm'])

<div {{ $attributes->merge(['class' => 'group bg-white rounded-3xl overflow-hidden border border-slate-200/60 shadow-sm flex flex-col h-full card-umkm']) }}>
    {{-- Image --}}
    <div class="relative overflow-hidden bg-slate-100 aspect-[4/3]">
        <img src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : '' }}" 
             alt="{{ $umkm->nama_umkm }}" loading="lazy" 
             class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" 
             onerror="this.src='https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=800'">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

        {{-- Kategori badge --}}
        @if($umkm->kategori)
        <div class="absolute top-3.5 left-3.5 bg-white/95 backdrop-blur-sm text-slate-800 text-[9px] font-black px-2.5 py-1.5 rounded-lg border border-slate-200/60 uppercase tracking-wider shadow-sm">
            {{ $umkm->kategori }}
        </div>
        @endif
    </div>

    {{-- Content --}}
    <div class="p-5 flex flex-col flex-1 gap-3">
        <div class="flex-1 space-y-1.5">
            <h3 class="text-base font-black text-slate-900 line-clamp-1 group-hover:text-emerald-800 transition-colors duration-300 tracking-tight">
                {{ $umkm->nama_umkm }}
            </h3>
            <p class="text-slate-500 text-xs line-clamp-2 leading-relaxed font-medium">
                {{ \Illuminate\Support\Str::limit($umkm->deskripsi, 85) }}
            </p>
        </div>

        {{-- Info Row: Nama Pemilik --}}
        <div class="flex items-center gap-1.5 truncate min-w-0 pb-1">
            <div class="w-5 h-5 rounded-full bg-slate-100 flex items-center justify-center shrink-0">
                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </div>
            <span class="text-[11px] font-bold text-slate-400 truncate">
                {{ \Illuminate\Support\Str::limit($umkm->nama_pemilik ?? $umkm->pemilik ?? 'Warga Desa', 20) }}
            </span>
        </div>

        {{-- Action Footer --}}
        <div class="pt-3 border-t border-slate-100">
            <a href="{{ route('umkm.show', $umkm->id) }}" class="flex items-center justify-center w-full text-[11px] font-black text-emerald-800 bg-emerald-50 hover:bg-emerald-800 hover:text-white py-2.5 min-h-[44px] rounded-xl transition-all duration-300">
                Lihat Produk →
            </a>
        </div>
    </div>
</div>
