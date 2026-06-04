@extends('layouts.app')

@section('title', 'Aparatur Pemerintahan - Desa Pakukerto')

@section('content')

<!-- HERO SECTION: Premium Dark Style -->
<section class="relative bg-slate-900 pt-16 pb-28 lg:pt-20 lg:pb-36 overflow-hidden">
    <!-- Efek Cahaya / Glow Ambient -->
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.08),transparent_50%)]"></div>
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-96 h-96 bg-emerald-500/10 rounded-full blur-[100px]"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide uppercase">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Aparatur Pemerintahan
        </span>
        
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white mt-6 tracking-tight">
            Struktur Organisasi <span class="bg-gradient-to-r from-emerald-400 to-teal-300 bg-clip-text text-transparent">Desa Pakukerto</span>
        </h1>
        
        <p class="mt-4 text-base text-slate-400 max-w-2xl mx-auto leading-relaxed">
            Sinergi para perangkat desa yang berdedikasi tinggi dalam melayani kebutuhan administrasi, pembangunan, dan pemberdayaan masyarakat.
        </p>
    </div>
</section>

<!-- ORG CHART SECTION: Overlapping Hierarchy Style -->
<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-16 lg:-mt-20 z-20 pb-24 max-w-5xl">
    
    <!-- LEVEL 1: Kepala Desa (Overlaps the Dark Hero) -->
    <div class="flex justify-center relative z-20">
        <div class="bg-white p-8 rounded-[32px] border border-emerald-100 shadow-2xl shadow-slate-200/60 text-center w-72 sm:w-80 group hover:-translate-y-1.5 transition-all duration-300 relative overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-emerald-50/40 to-transparent pointer-events-none"></div>
            
            <div class="relative w-20 h-20 bg-white border border-emerald-100 rounded-2xl mx-auto flex items-center justify-center text-emerald-600 mb-5 shadow-sm transform rotate-3 group-hover:rotate-0 transition-transform duration-300 shadow-emerald-100/50">
                <svg class="w-10 h-10 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11l-2 3h4l-2 3" />
                </svg>
            </div>
            
            <div class="relative z-10">
                <h3 class="font-black text-slate-900 text-lg tracking-tight">H. Sudirman, S.Sos</h3>
                <p class="text-[11px] text-emerald-600 font-black uppercase tracking-widest mt-2 bg-emerald-50 inline-block px-3 py-0.5 rounded-md border border-emerald-100/40">Kepala Desa</p>
                <div class="mt-5 pt-4 border-t border-slate-100">
                    <p class="text-[11px] text-slate-400 font-bold tracking-wide">Masa Jabatan: 2021 - 2027</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Hubungan Garis Penghubung Level 1 ke Level 2 -->
    <div class="hidden sm:block relative h-10 z-10">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-px h-full bg-slate-200"></div>
    </div>

    <!-- LEVEL 2: Sekretaris & Bendahara -->
    <div class="relative z-20 mt-6 sm:mt-0">
        <div class="hidden sm:block absolute top-0 left-1/4 right-1/4 h-px bg-slate-200"></div>
        <div class="hidden sm:block absolute top-0 left-1/4 -translate-x-1/2 w-px h-6 bg-slate-200"></div>
        <div class="hidden sm:block absolute top-0 right-1/4 translate-x-1/2 w-px h-6 bg-slate-200"></div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-16 pt-0 sm:pt-6 max-w-3xl mx-auto">
            
            <!-- Sekretaris Desa -->
            <div class="bg-white p-6 sm:p-8 rounded-[28px] border border-slate-100 shadow-xl shadow-slate-200/40 text-center group hover:-translate-y-1.5 transition-all duration-300">
                <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-2xl mx-auto flex items-center justify-center text-slate-500 mb-4 transform -rotate-3 group-hover:rotate-0 transition-transform duration-300 shadow-sm">
                    <svg class="w-8 h-8 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <h4 class="font-black text-slate-800 text-base tracking-tight">Rini Astuti, S.Kom</h4>
                <p class="text-[10px] text-slate-500 font-extrabold uppercase tracking-widest mt-1.5 bg-slate-50 inline-block px-2.5 py-0.5 rounded-md border border-slate-100/60">Sekretaris Desa</p>
            </div>

            <!-- Bendahara Desa -->
            <div class="bg-white p-6 sm:p-8 rounded-[28px] border border-slate-100 shadow-xl shadow-slate-200/40 text-center group hover:-translate-y-1.5 transition-all duration-300">
                <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-2xl mx-auto flex items-center justify-center text-slate-500 mb-4 transform rotate-3 group-hover:rotate-0 transition-transform duration-300 shadow-sm">
                    <svg class="w-8 h-8 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <h4 class="font-black text-slate-800 text-base tracking-tight">Ahmad Fauzi</h4>
                <p class="text-[10px] text-slate-500 font-extrabold uppercase tracking-widest mt-1.5 bg-slate-50 inline-block px-2.5 py-0.5 rounded-md border border-slate-100/60">Bendahara Desa</p>
            </div>

        </div>
    </div>

    <!-- Hubungan Garis Penghubung Level 2 ke Level 3 -->
    <div class="hidden sm:block relative h-12 z-10">
        <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-px h-[calc(100%+2.5rem)] bg-slate-200 -z-10"></div>
    </div>

    <!-- LEVEL 3: Para Kepala Urusan (Kaur) -->
    <div class="relative z-20 mt-6 sm:mt-0">
        <div class="hidden sm:block absolute top-0 left-1/6 right-1/6 w-2/3 mx-auto h-px bg-slate-200"></div>
        <div class="hidden sm:block absolute top-0 left-1/6 -translate-x-1/2 w-px h-6 bg-slate-200"></div>
        <div class="hidden sm:block absolute top-0 left-1/2 -translate-x-1/2 w-px h-6 bg-slate-200"></div>
        <div class="hidden sm:block absolute top-0 right-1/6 translate-x-1/2 w-px h-6 bg-slate-200"></div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 sm:gap-6 pt-0 sm:pt-6">
            
            <!-- Kaur Pemerintahan -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-md shadow-slate-200/30 text-center group hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl mx-auto flex items-center justify-center text-slate-400 mb-3 group-hover:bg-emerald-50 group-hover:text-emerald-600 transition-colors shadow-inner">
                    <svg class="w-6 h-6 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <h5 class="font-bold text-slate-800 text-sm tracking-tight">Budi Santoso</h5>
                <p class="text-[9px] text-slate-400 uppercase tracking-widest font-black mt-1.5">Kaur Pemerintahan</p>
            </div>

            <!-- Kaur Kesra -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-md shadow-slate-200/30 text-center group hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl mx-auto flex items-center justify-center text-slate-400 mb-3 group-hover:bg-emerald-50 group-hover:text-emerald-600 transition-colors shadow-inner">
                    <svg class="w-6 h-6 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <h5 class="font-bold text-slate-800 text-sm tracking-tight">Siti Aminah</h5>
                <p class="text-[9px] text-slate-400 uppercase tracking-widest font-black mt-1.5">Kaur Kesra</p>
            </div>

            <!-- Kaur Umum & Logistik -->
            <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-md shadow-slate-200/30 text-center group hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl mx-auto flex items-center justify-center text-slate-400 mb-3 group-hover:bg-emerald-50 group-hover:text-emerald-600 transition-colors shadow-inner">
                    <svg class="w-6 h-6 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <h5 class="font-bold text-slate-800 text-sm tracking-tight">Dedi Wijaya</h5>
                <p class="text-[9px] text-slate-400 uppercase tracking-widest font-black mt-1.5">Kaur Umum & Logistik</p>
            </div>

        </div>
    </div>

</section>
@endsection