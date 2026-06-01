@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<section class="relative bg-slate-950 overflow-hidden min-h-[85vh] flex items-center border-b border-slate-900">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.1),transparent_50%)]"></div>
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-emerald-500/10 rounded-full blur-[120px]"></div>
    <div class="absolute bottom-10 right-10 w-80 h-80 bg-teal-500/10 rounded-full blur-[100px]"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 py-16 lg:py-24">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            
            <div class="lg:col-span-6 space-y-6 text-center lg:text-left">
                <span class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide uppercase">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Digitalisasi UMKM Desa Pakukerto
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-[1.15] tracking-tight">
                    Bawa Produk Lokal <br>
                    <span class="bg-gradient-to-r from-emerald-400 to-teal-300 bg-clip-text text-transparent">
                        Menembus Pasar Digital
                    </span>
                </h1>

                <p class="text-base sm:text-lg text-slate-400 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                    Platform resmi katalisasi ekonomi kreatif desa. Membantu promosi UMKM lokal, memperluas jangkauan pasar, dan mempercepat transformasi digital secara mandiri.
                </p>

                <div class="pt-4 max-w-xl mx-auto lg:mx-0">
                    <form action="/umkm" method="GET" class="p-2 bg-slate-900/80 backdrop-blur-md border border-slate-800 rounded-2xl shadow-2xl flex flex-col sm:flex-row gap-2 focus-within:border-emerald-500/50 transition-all duration-300">
                        <div class="flex-1 flex items-center px-3 gap-3">
                            <svg class="w-5 h-5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input type="text" name="search" placeholder="Cari kuliner, kerajinan, atau toko..." class="w-full bg-transparent text-white placeholder-slate-500 text-sm focus:outline-none py-2.5">
                        </div>
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm px-6 py-3 rounded-xl transition duration-200 shadow-lg shadow-emerald-600/20">
                            Cari Produk
                        </button>
                    </form>
                </div>

                <div class="grid grid-cols-3 gap-6 pt-10 border-t border-slate-900 max-w-md mx-auto lg:mx-0">
                    <div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">{{ $umkms->count() }}+</h3>
                        <p class="text-xs font-medium text-slate-500 mt-1 uppercase tracking-wider">Mitra Binaan</p>
                    </div>
                    <div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">100%</h3>
                        <p class="text-xs font-medium text-slate-500 mt-1 uppercase tracking-wider">Produk Lokal</p>
                    </div>
                    <div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Satu</h3>
                        <p class="text-xs font-medium text-slate-500 mt-1 uppercase tracking-wider">Pintu Data</p>
                    </div>
                </div>
            </div>

            <!-- KANAN: AREA FOTO YANG SUDAH JELAS BESAR DAN TIDAK AKAN PINDAH/RUSAK -->
            <div class="lg:col-span-6 relative hidden lg:block"> {{-- Kembalikan ke 5 agar tidak merusak grid --}}
                <div class="relative w-full max-w-xl mx-auto"> {{-- Diubah dari max-w-md ke max-w-xl supaya melebar --}}
                    
                    <!-- Efek Bayangan Belakang -->
                    <div class="absolute inset-0 bg-gradient-to-tr from-emerald-600 to-teal-500 rounded-[32px] transform rotate-3 scale-102 opacity-25 blur-sm"></div>
                    
                    <!-- Bingkai Foto -->
                    <div class="bg-slate-900/60 p-3.5 backdrop-blur-sm border border-slate-800 rounded-[32px] shadow-2xl relative z-10">
                        <img 
                            src="{{ asset('images/umkm-desa.jpg') }}" 
                            alt="UMKM Desa Pakukerto" 
                            loading="lazy" 
                            class="w-full h-[500px] object-cover rounded-[22px] filter brightness-90 contrast-105" {{-- Tinggi dinaikkan ke 600px --}}
                            onerror="this.src='https://images.unsplash.com/photo-1542838132-92c53300491e?q=80&w=1000&auto=format&fit=crop'"
                        >
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-24 border-b border-slate-100">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto space-y-3">
            <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest bg-emerald-50 px-3.5 py-1.5 rounded-full">
                Fitur Utama Portal
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                Mendorong Potensi Ekonomi Kreatif Desa
            </h2>
        </div>

        <div class="grid md:grid-cols-3 gap-8 mt-16">
            <div class="group bg-slate-50/60 hover:bg-white border border-slate-100/80 rounded-2xl p-8 hover:shadow-xl hover:border-transparent transition-all duration-300">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white flex items-center justify-center transition-all duration-300 mb-6 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Promosi Digital Efektif</h3>
                <p class="mt-2.5 text-slate-600 text-sm leading-relaxed">
                    Etalase daring yang memudahkan konsumen publik menemukan seluruh portofolio produk unggulan desa secara transparan, kapan saja dan di mana saja.
                </p>
            </div>

            <div class="group bg-slate-50/60 hover:bg-white border border-slate-100/80 rounded-2xl p-8 hover:shadow-xl hover:border-transparent transition-all duration-300">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white flex items-center justify-center transition-all duration-300 mb-6 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Direct Contact (Katalisator)</h3>
                <p class="mt-2.5 text-slate-600 text-sm leading-relaxed">
                    Menghubungkan langsung calon pembeli ke personal WhatsApp pemilik usaha resmi tanpa potongan komisi sepeser pun dari pihak ketiga.
                </p>
            </div>

            <div class="group bg-slate-50/60 hover:bg-white border border-slate-100/80 rounded-2xl p-8 hover:shadow-xl hover:border-transparent transition-all duration-300">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white flex items-center justify-center transition-all duration-300 mb-6 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9h18"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Satu Pintu Data Terpadu</h3>
                <p class="mt-2.5 text-slate-600 text-sm leading-relaxed">
                    Memudahkan aparatur Pemerintah Desa memetakan klaster industri kecil guna program pendampingan, pemodalan, atau pelatihan berkala.
                </p>
            </div>
        </div>

    </div>
</section>

<section class="bg-slate-50 py-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-xs font-bold text-emerald-600 uppercase tracking-widest bg-emerald-100/60 px-3 py-1 rounded-full">
                    Katalog Unggulan
                </span>
                <h2 class="text-3xl font-bold text-slate-900 mt-2.5 tracking-tight">Jelajahi Produk Pilihan</h2>
            </div>
            <a href="/umkm" class="text-sm font-bold text-emerald-600 hover:text-emerald-700 flex items-center gap-1.5 group transition">
                Lihat semua produk 
                <span class="transform group-hover:translate-x-1 transition-transform font-normal">→</span>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($umkms->take(6) as $umkm)
            <div class="group bg-white border border-slate-100 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col h-full">
                
                <div class="relative overflow-hidden bg-slate-100 aspect-[4/3] w-full">
                    <img 
                        src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : asset('images/no-image.png') }}" 
                        alt="{{ $umkm->nama_umkm }}" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                    >
                    <span class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm text-slate-800 text-[11px] font-bold px-3 py-1 rounded-lg border border-slate-200/60 shadow-sm uppercase tracking-wider">
                        {{ $umkm->kategori }}
                    </span>
                </div>

                <div class="p-6 flex flex-col flex-1 justify-between space-y-4">
                    <div class="space-y-2">
                        <h3 class="text-lg font-bold text-slate-900 line-clamp-1 group-hover:text-emerald-600 transition-colors">
                            {{ $umkm->nama_umkm }}
                        </h3>
                        <p class="text-slate-500 text-sm line-clamp-2 leading-relaxed">
                            {{ \Illuminate\Support\Str::limit($umkm->deskripsi, 100) }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-400">
                            <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Desa Pakukerto
                        </span>
                        
                        <a href="/umkm/{{ $umkm->id }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 inline-flex items-center gap-0.5 group/link">
                            Detail Produk 
                            <span class="transform group-hover/link:translate-x-0.5 transition-transform">→</span>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-20 bg-white border border-dashed border-slate-200 rounded-2xl">
                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-slate-100">
                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2M7 8h10M7 12h4"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-slate-800">Belum Ada Mitra Terdaftar</h3>
                <p class="text-slate-400 text-sm mt-1 max-w-xs mx-auto">Data etalase katalog UMKM akan segera diperbarui berkala oleh operator admin desa.</p>
            </div>
            @endforelse
        </div>

    </div>
</section>

@endsection