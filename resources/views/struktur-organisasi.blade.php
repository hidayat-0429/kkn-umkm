@extends('layouts.app')

@section('title', 'Aparatur Pemerintahan - Struktur Organisasi Desa Tutur')

@section('content')

<style>
    @keyframes fadeInUp {
        from { opacity:0; transform:translateY(24px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .afu { opacity:0; animation:fadeInUp .75s cubic-bezier(.16,1,.3,1) forwards; }
    .d1{animation-delay:80ms} .d2{animation-delay:200ms} .d3{animation-delay:340ms}
    .reveal-up { opacity:0; transform:translateY(36px); transition:all .7s cubic-bezier(.16,1,.3,1); }
    .reveal-up.is-visible { opacity:1; transform:translateY(0); }
    .s1{transition-delay:60ms} .s2{transition-delay:150ms} .s3{transition-delay:240ms}
    .s4{transition-delay:330ms} .s5{transition-delay:420ms}

    /* Org Chart connector lines */
    .connector-v {
        width: 2px;
        background: linear-gradient(to bottom, #10b981, #e2e8f0);
        border-radius: 2px;
        margin: 0 auto;
    }
    .connector-h {
        height: 2px;
        background: linear-gradient(to right, transparent, #e2e8f0, transparent);
        border-radius: 2px;
        position: relative;
    }
    .connector-h::before,
    .connector-h::after {
        content: '';
        position: absolute;
        top: 0;
        width: 2px;
        height: 20px;
        background: #e2e8f0;
        border-radius: 2px;
    }
    .connector-h::before { left: 25%; }
    .connector-h::after  { right: 25%; }

    /* Avatar placeholder */
    .avatar-ring {
        background: linear-gradient(135deg, #10b981, #14b8a6);
        padding: 2px;
        border-radius: 9999px;
    }
    .avatar-inner {
        background: white;
        border-radius: 9999px;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>

{{-- ===== HERO ===== --}}
<section class="relative bg-slate-950 pt-16 pb-32 lg:pt-20 lg:pb-40 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_60%_30%,rgba(16,185,129,0.1),transparent_55%)]"></div>
    <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-emerald-500/30 to-transparent"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-6">
        <div class="afu d1">
            <span class="inline-flex items-center gap-2 border border-emerald-500/25 bg-emerald-500/8 text-emerald-400 px-4 py-1.5 rounded-full text-[11px] font-black tracking-widest uppercase">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                Aparatur Pemerintahan Desa
            </span>
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.12] afu d2">
            Struktur Organisasi<br>
            <span class="bg-gradient-to-r from-emerald-400 to-teal-300 bg-clip-text text-transparent">Desa Tutur</span>
        </h1>
        <p class="text-slate-400 text-base max-w-xl mx-auto leading-relaxed font-medium afu d3">
            Para perangkat desa yang berdedikasi tinggi dalam melayani kebutuhan administrasi, pembangunan, dan pemberdayaan masyarakat Kecamatan Tutur.
        </p>
    </div>
</section>

{{-- ===== ORG CHART ===== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-16 z-20 pb-28 max-w-4xl">

    {{-- LEVEL 1: Kepala Desa --}}
    <div class="flex justify-center reveal-up">
        <div class="group relative bg-white rounded-[28px] border-2 border-emerald-200/80 shadow-2xl shadow-slate-200/60 p-8 text-center w-72 sm:w-80 hover:-translate-y-2 transition-all duration-400 overflow-hidden">
            {{-- Subtle gradient top --}}
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-400 to-teal-400 rounded-t-[26px]"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-emerald-50/40 to-transparent pointer-events-none"></div>

            {{-- Avatar --}}
            <div class="relative z-10 mx-auto mb-5">
                <div class="avatar-ring w-20 h-20 mx-auto">
                    <div class="avatar-inner">
                        <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="relative z-10 space-y-2">
                <span class="inline-block bg-emerald-500 text-white text-[9px] font-black uppercase tracking-widest px-3 py-1 rounded-full shadow-sm shadow-emerald-500/30">Kepala Desa</span>
                <h3 class="font-black text-slate-900 text-lg tracking-tight mt-2">H. Sudirman, S.Sos</h3>
                <p class="text-xs text-slate-400 font-semibold">Masa Jabatan 2021–2027</p>
            </div>

            {{-- Contact badge --}}
            <div class="mt-5 pt-4 border-t border-slate-100 flex justify-center">
                <a href="https://wa.me/6285600000001" target="_blank"
                   class="inline-flex items-center gap-1.5 text-[10px] font-black text-emerald-600 bg-emerald-50 border border-emerald-100 px-3 py-1.5 rounded-xl hover:bg-emerald-500 hover:text-white hover:border-emerald-500 transition-all duration-300">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                    Hubungi via WA
                </a>
            </div>
        </div>
    </div>

    {{-- Connector L1 → L2 --}}
    <div class="hidden sm:block">
        <div class="connector-v h-10 w-0.5"></div>
    </div>

    {{-- LEVEL 2: Sekretaris & Bendahara --}}
    <div class="reveal-up relative">
        {{-- Horizontal line --}}
        <div class="hidden sm:block absolute top-0 left-1/2 -translate-x-1/2 w-1/2 h-px bg-slate-200"></div>
        <div class="hidden sm:block absolute top-0 left-1/4 w-px h-5 bg-slate-200"></div>
        <div class="hidden sm:block absolute top-0 right-1/4 w-px h-5 bg-slate-200"></div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-10 pt-5 sm:pt-0 max-w-2xl mx-auto">
            @php
            $level2 = [
                ['nama'=>'Rini Astuti, S.Kom', 'jabatan'=>'Sekretaris Desa', 'color'=>'slate', 'rotate'=>'-rotate-1'],
                ['nama'=>'Ahmad Fauzi', 'jabatan'=>'Bendahara Desa', 'color'=>'slate', 'rotate'=>'rotate-1'],
            ];
            @endphp
            @foreach($level2 as $person)
            <div class="group bg-white rounded-[24px] border border-slate-200/80 shadow-lg shadow-slate-100/80 p-7 text-center hover:-translate-y-1.5 hover:shadow-xl transition-all duration-400">
                <div class="w-16 h-16 bg-slate-100 rounded-2xl mx-auto flex items-center justify-center text-slate-500 mb-4 {{ $person['rotate'] }} group-hover:rotate-0 transition-transform duration-400 border border-slate-200/60">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <h4 class="font-black text-slate-900 text-base">{{ $person['nama'] }}</h4>
                <span class="inline-block mt-2 text-[9px] font-black text-slate-500 uppercase tracking-widest bg-slate-50 border border-slate-100 px-3 py-1 rounded-full">{{ $person['jabatan'] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Connector L2 → L3 --}}
    <div class="hidden sm:block">
        <div class="connector-v h-10 w-0.5"></div>
    </div>

    {{-- LEVEL 3: Kepala Urusan --}}
    <div class="reveal-up relative mt-5 sm:mt-0">
        <div class="text-center mb-6">
            <span class="inline-block text-[10px] font-black text-slate-500 uppercase tracking-widest bg-slate-100 border border-slate-200 px-3 py-1 rounded-full">Kepala Urusan (Kaur)</span>
        </div>
        @php
        $kaur = [
            ['nama'=>'Budi Santoso','jabatan'=>'Kaur Pemerintahan','icon'=>'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
            ['nama'=>'Siti Aminah','jabatan'=>'Kaur Kesra','icon'=>'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
            ['nama'=>'Dedi Wijaya','jabatan'=>'Kaur Umum','icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
        ];
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @foreach($kaur as $i => $k)
            <div class="reveal-up s{{ $i+1 }} group bg-white p-6 rounded-2xl border border-slate-200/70 shadow-md shadow-slate-100/80 text-center hover:shadow-xl hover:-translate-y-1 hover:border-emerald-200 transition-all duration-400">
                <div class="w-12 h-12 bg-slate-50 border border-slate-100 rounded-xl mx-auto flex items-center justify-center text-slate-400 mb-4 group-hover:bg-emerald-50 group-hover:text-emerald-600 group-hover:border-emerald-100 transition-all duration-400">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $k['icon'] }}"/>
                    </svg>
                </div>
                <h5 class="font-black text-slate-900 text-sm">{{ $k['nama'] }}</h5>
                <span class="inline-block mt-2 text-[9px] font-black text-slate-400 uppercase tracking-widest bg-slate-50 px-2.5 py-1 rounded-lg">{{ $k['jabatan'] }}</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- LEVEL 4: Kepala Dusun --}}
    <div class="reveal-up mt-12 pt-10 border-t border-slate-100">
        <div class="text-center mb-6">
            <span class="inline-block text-[10px] font-black text-slate-500 uppercase tracking-widest bg-slate-100 border border-slate-200 px-3 py-1 rounded-full">Kepala Dusun (Kasun)</span>
        </div>
        @php
        $kasun = [
            ['nama'=>'Mardiono','dusun'=>'Dusun Krajan'],
            ['nama'=>'Suparno','dusun'=>'Dusun Gondang'],
            ['nama'=>'Heri Wahyono','dusun'=>'Dusun Ngepung'],
            ['nama'=>'Slamet R.','dusun'=>'Dusun Kayukebek'],
        ];
        @endphp
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            @foreach($kasun as $i => $k)
            <div class="reveal-up s{{ $i+1 }} group bg-white p-5 rounded-2xl border border-slate-100 shadow-sm text-center hover:border-emerald-200 hover:shadow-md transition-all duration-300">
                <div class="w-10 h-10 bg-slate-50 rounded-xl mx-auto flex items-center justify-center mb-3 border border-slate-100 group-hover:bg-emerald-50 group-hover:border-emerald-100 transition-all">
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-emerald-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </div>
                <h6 class="font-bold text-slate-900 text-xs">{{ $k['nama'] }}</h6>
                <p class="text-[10px] text-slate-400 font-semibold mt-1">{{ $k['dusun'] }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Info Note --}}
    <div class="reveal-up mt-10 p-5 bg-slate-50 border border-slate-200/60 rounded-2xl flex items-start gap-4">
        <div class="w-9 h-9 rounded-xl bg-slate-200 flex items-center justify-center shrink-0">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <p class="text-xs text-slate-500 font-medium leading-relaxed">
            <strong class="text-slate-700">Catatan:</strong> Struktur organisasi di atas adalah representasi resmi perangkat desa berdasarkan Peraturan Menteri Dalam Negeri. Data dapat diperbarui oleh admin desa melalui dashboard.
        </p>
    </div>

</section>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => { if(e.isIntersecting){ e.target.classList.add('is-visible'); observer.unobserve(e.target); } });
        }, { rootMargin:'0px 0px -50px 0px', threshold:0.08 });
        document.querySelectorAll('.reveal-up').forEach(el => observer.observe(el));
    });
</script>

@endsection