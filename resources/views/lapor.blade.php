@extends('layouts.app')

@section('title', 'Lapor Desa - Pusat Pengaduan Warga')

@section('content')

<section class="relative bg-slate-900 pt-16 pb-24 lg:pt-20 lg:pb-32 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.08),transparent_50%)]"></div>
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-96 h-96 bg-emerald-500/10 rounded-full blur-[100px]"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <span class="inline-flex items-center gap-2 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-1.5 rounded-full text-xs font-bold tracking-wide uppercase">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
            Layanan Aspirasi & Pengaduan
        </span>
        
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white mt-6 tracking-tight">
            Suarakan Aspirasi <span class="bg-gradient-to-r from-emerald-400 to-teal-300 bg-clip-text text-transparent">Warga Desa</span>
        </h1>
        
        <p class="mt-4 text-base text-slate-400 max-w-xl mx-auto leading-relaxed">
            Ada keluhan fasilitas umum, kendala administrasi, atau saran pembangunan? Laporkan secara aman, transparan, dan langsung ditinjau oleh admin desa.
        </p>
    </div>
</section>

<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-12 mb-20 z-20">
    <div class="max-w-2xl mx-auto">
        
        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-500 text-white rounded-2xl text-sm font-bold text-center shadow-lg shadow-emerald-500/20 animate-fade-in">
                <span class="mr-2">🎉</span> {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-[32px] p-8 sm:p-10 shadow-2xl shadow-slate-200/60 border border-slate-100">
            <form action="{{ route('lapor.store') }}" method="POST" class="space-y-6">
                @csrf
                
                <x-input 
                    label="Nama Lengkap" 
                    name="nama" 
                    placeholder="Masukkan nama sesuai KTP"
                    :value="old('nama')" 
                    required 
                />

                <x-input 
                    label="Nomor WhatsApp Aktif" 
                    name="nomor_hp" 
                    type="number"
                    placeholder="Contoh: 08123456789"
                    :value="old('nomor_hp')" 
                    required 
                />

                <x-textarea 
                    label="Isi Laporan / Keluhan" 
                    name="isi_laporan" 
                    rows="6" 
                    placeholder="Tuliskan secara detail kejadian, lokasi, atau saran Anda agar mudah kami tindaklanjuti..."
                    required
                >{{ old('isi_laporan') }}</x-textarea>

                <div class="pt-4">
                    <button type="submit" class="group w-full bg-slate-900 hover:bg-emerald-600 text-white font-black text-sm py-4 rounded-2xl shadow-xl shadow-slate-900/10 hover:shadow-emerald-600/20 transition-all duration-300 active:scale-[0.98] flex items-center justify-center gap-3">
                        <span>Kirim Laporan Resmi</span>
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
                
                <p class="text-[11px] text-slate-400 text-center font-medium leading-relaxed mt-4">
                    <i class="fa-solid fa-shield-halved mr-1"></i> Data laporan Anda tersimpan secara aman dalam database desa dan akan diproses sesuai antrean aspirasi masyarakat.
                </p>
            </form>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-4 text-center">
            <div class="p-4 rounded-2xl bg-white border border-slate-100 shadow-sm">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Status Laporan</p>
                <p class="text-sm font-bold text-slate-700">Real-Time Update</p>
            </div>
            <div class="p-4 rounded-2xl bg-white border border-slate-100 shadow-sm">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Privasi</p>
                <p class="text-sm font-bold text-slate-700">Terjamin Aman</p>
            </div>
        </div>
    </div>
</section>

@endsection