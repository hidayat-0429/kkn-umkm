@extends('layouts.app')

@section('title', 'Aparatur Pemerintahan - Desa Pakukerto')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14 overflow-hidden">
    
    <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
        <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 px-4 py-1.5 rounded-full text-xs font-bold border border-emerald-200/40 uppercase tracking-wider">
            Aparatur Pemerintahan
        </span>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-none">
            Struktur Organisasi <span class="bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">Desa Pakukerto</span>
        </h1>
        <p class="mt-4 text-base sm:text-lg text-slate-500 leading-relaxed max-w-2xl mx-auto">
            Sinergi para perangkat desa yang berdedikasi tinggi dalam melayani kebutuhan administrasi, pembangunan, dan pemberdayaan masyarakat.
        </p>
    </div>

    <div class="max-w-5xl mx-auto relative pb-10">
        
        <div class="flex justify-center relative z-20">
            <div class="bg-white p-8 rounded-[32px] border border-emerald-100 shadow-xl shadow-emerald-900/5 text-center w-72 sm:w-80 group hover:-translate-y-1 transition-all duration-300 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-b from-emerald-50/50 to-transparent"></div>
                
                <div class="relative w-20 h-20 bg-white border border-emerald-100 rounded-2xl mx-auto flex items-center justify-center text-emerald-600 mb-5 shadow-sm transform rotate-3 group-hover:rotate-0 transition-transform duration-300">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 11l-2 3h4l-2 3" />
                    </svg>
                </div>
                
                <div class="relative z-10">
                    <h3 class="font-extrabold text-slate-900 text-lg">H. Sudirman, S.Sos</h3>
                    <p class="text-[11px] text-emerald-600 font-black uppercase tracking-widest mt-1.5">Kepala Desa</p>
                    <div class="mt-5 pt-4 border-t border-slate-100">
                        <p class="text-[11px] text-slate-400 font-medium">Masa Jabatan: 2021 - 2027</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="hidden sm:block relative h-10 z-10">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-px h-full bg-slate-200"></div>
        </div>

        <div class="relative z-20 mt-6 sm:mt-0">
            <div class="hidden sm:block absolute top-0 left-1/4 right-1/4 h-px bg-slate-200"></div>
            <div class="hidden sm:block absolute top-0 left-1/4 -translate-x-1/2 w-px h-6 bg-slate-200"></div>
            <div class="hidden sm:block absolute top-0 right-1/4 translate-x-1/2 w-px h-6 bg-slate-200"></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 sm:gap-16 pt-0 sm:pt-6 max-w-3xl mx-auto">
                
                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-lg shadow-slate-200/30 text-center group hover:-translate-y-1 transition-all duration-300">
                    <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-2xl mx-auto flex items-center justify-center text-slate-500 mb-4 transform -rotate-3 group-hover:rotate-0 transition-transform duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h4 class="font-extrabold text-slate-800 text-base">Rini Astuti, S.Kom</h4>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Sekretaris Desa</p>
                </div>

                <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-lg shadow-slate-200/30 text-center group hover:-translate-y-1 transition-all duration-300">
                    <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-2xl mx-auto flex items-center justify-center text-slate-500 mb-4 transform rotate-3 group-hover:rotate-0 transition-transform duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h4 class="font-extrabold text-slate-800 text-base">Ahmad Fauzi</h4>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-1">Bendahara Desa</p>
                </div>

            </div>
        </div>

        <div class="hidden sm:block relative h-12 z-10">
            <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-px h-[calc(100%+2.5rem)] bg-slate-200 -z-10"></div>
        </div>

        <div class="relative z-20 mt-6 sm:mt-0">
            <div class="hidden sm:block absolute top-0 left-1/6 right-1/6 w-2/3 mx-auto h-px bg-slate-200"></div>
            <div class="hidden sm:block absolute top-0 left-1/6 -translate-x-1/2 w-px h-6 bg-slate-200"></div>
            <div class="hidden sm:block absolute top-0 left-1/2 -translate-x-1/2 w-px h-6 bg-slate-200"></div>
            <div class="hidden sm:block absolute top-0 right-1/6 translate-x-1/2 w-px h-6 bg-slate-200"></div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 sm:gap-6 pt-0 sm:pt-6">
                
                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm text-center group hover:shadow-md transition-all duration-300">
                    <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl mx-auto flex items-center justify-center text-slate-400 mb-3 group-hover:bg-slate-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h5 class="font-extrabold text-slate-800 text-sm">Budi Santoso</h5>
                    <p class="text-[9px] text-slate-400 uppercase tracking-widest font-bold mt-1.5">Kaur Pemerintahan</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm text-center group hover:shadow-md transition-all duration-300">
                    <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl mx-auto flex items-center justify-center text-slate-400 mb-3 group-hover:bg-slate-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h5 class="font-extrabold text-slate-800 text-sm">Siti Aminah</h5>
                    <p class="text-[9px] text-slate-400 uppercase tracking-widest font-bold mt-1.5">Kaur Kesra</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm text-center group hover:shadow-md transition-all duration-300">
                    <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl mx-auto flex items-center justify-center text-slate-400 mb-3 group-hover:bg-slate-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h5 class="font-extrabold text-slate-800 text-sm">Dedi Wijaya</h5>
                    <p class="text-[9px] text-slate-400 uppercase tracking-widest font-bold mt-1.5">Kaur Umum & Logistik</p>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection