@extends('layouts.app')

@section('title', 'Lapor Desa - Pusat Aspirasi & Pengaduan Warga Tutur')

@section('content')

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(24px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .afu { opacity:0; animation: fadeInUp .7s cubic-bezier(.16,1,.3,1) forwards; }
    .d1{animation-delay:80ms} .d2{animation-delay:200ms} .d3{animation-delay:340ms}
    .step-line::after {
        content: '';
        position: absolute;
        left: 19px;
        top: 44px;
        width: 2px;
        height: calc(100% + 8px);
        background: linear-gradient(to bottom, #10b981, transparent);
        border-radius: 2px;
    }
    .form-input {
        width: 100%;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        font-size: 14px;
        font-weight: 500;
        color: #1e293b;
        transition: all .25s ease;
        outline: none;
        font-family: 'Inter', sans-serif;
    }
    .form-input::placeholder { color: #94a3b8; font-weight: 400; }
    .form-input:focus {
        background: #fff;
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16,185,129,.1);
    }
    .form-input.is-error { border-color: #ef4444; box-shadow: 0 0 0 3px rgba(239,68,68,.08); }
    @keyframes slideDown {
        from { opacity:0; transform:translateY(-8px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .alert-success { animation: slideDown .4s cubic-bezier(.16,1,.3,1) forwards; }
</style>

{{-- ===== HERO ===== --}}
<section class="relative bg-slate-950 pt-16 pb-32 lg:pt-20 lg:pb-40 overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_60%_30%,rgba(16,185,129,0.1),transparent_55%)]"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_80%,rgba(20,184,166,0.06),transparent_50%)]"></div>
    <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-emerald-800/30 to-transparent"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-6">
        <div class="afu d1">
            <span class="inline-flex items-center gap-2 border border-emerald-800/25 bg-emerald-800/8 text-emerald-400 px-4 py-1.5 rounded-full text-[11px] font-black tracking-widest uppercase">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                Layanan Aspirasi & Pengaduan Warga
            </span>
        </div>
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.12] afu d2">
            Suarakan Aspirasi<br>
            <span class="bg-gradient-to-r from-emerald-400 to-amber-300 bg-clip-text text-transparent">Warga Desa Tutur</span>
        </h1>
        <p class="text-slate-400 text-base max-w-xl mx-auto leading-relaxed font-medium afu d3">
            Ada keluhan fasilitas, saran pembangunan, atau laporan kejadian? Sampaikan langsung — aman, transparan, dan ditindaklanjuti perangkat desa.
        </p>
    </div>
</section>

{{-- ===== MAIN CONTENT ===== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-20 pb-24 z-20">
    <div class="grid lg:grid-cols-12 gap-8 max-w-6xl mx-auto">

        {{-- LEFT: PANDUAN (STICKY) --}}
        <div class="lg:col-span-5 space-y-5">

            {{-- Tata Cara --}}
            <div class="bg-white border border-slate-200/80 rounded-3xl p-7 shadow-sm">
                <div class="flex items-center gap-3 mb-7">
                    <div class="w-9 h-9 rounded-xl bg-emerald-800 flex items-center justify-center shadow-md shadow-emerald-800/20">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <h2 class="text-base font-black text-slate-900">Tata Cara Melapor</h2>
                </div>

                <div class="space-y-5">
                    {{-- Step 1 --}}
                    <div class="flex gap-4 relative step-line">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 border-2 border-emerald-200 flex items-center justify-center shrink-0 z-10">
                            <span class="text-emerald-800 font-black text-sm">1</span>
                        </div>
                        <div class="pb-6">
                            <h4 class="text-sm font-bold text-slate-900 mb-1">Isi Data Diri</h4>
                            <p class="text-xs text-slate-500 font-medium leading-relaxed">Masukkan nama lengkap sesuai KTP dan nomor WhatsApp aktif agar admin dapat menghubungi Anda.</p>
                        </div>
                    </div>
                    {{-- Step 2 --}}
                    <div class="flex gap-4 relative step-line">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 border-2 border-emerald-200 flex items-center justify-center shrink-0 z-10">
                            <span class="text-emerald-800 font-black text-sm">2</span>
                        </div>
                        <div class="pb-6">
                            <h4 class="text-sm font-bold text-slate-900 mb-1">Tuliskan Laporan</h4>
                            <p class="text-xs text-slate-500 font-medium leading-relaxed">Ceritakan secara detail — sebutkan lokasi kejadian, kronologi, dan apa yang Anda harapkan dari desa.</p>
                        </div>
                    </div>
                    {{-- Step 3 --}}
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 border-2 border-emerald-200 flex items-center justify-center shrink-0">
                            <span class="text-emerald-800 font-black text-sm">3</span>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-900 mb-1">Kirim & Pantau</h4>
                            <p class="text-xs text-slate-500 font-medium leading-relaxed">Tekan tombol kirim. Admin desa akan menghubungi Anda via WhatsApp untuk konfirmasi tindak lanjut.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Status Cards --}}
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white border border-slate-200/80 rounded-2xl p-5 space-y-2 shadow-sm group hover:border-emerald-200 transition-colors">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center group-hover:bg-emerald-800 transition-colors">
                        <svg class="w-4 h-4 text-emerald-800 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Respons</p>
                    <p class="text-sm font-black text-slate-800">Cepat & Tepat</p>
                </div>
                <div class="bg-white border border-slate-200/80 rounded-2xl p-5 space-y-2 shadow-sm group hover:border-emerald-200 transition-colors">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center group-hover:bg-emerald-800 transition-colors">
                        <svg class="w-4 h-4 text-emerald-800 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Privasi</p>
                    <p class="text-sm font-black text-slate-800">Terjamin Aman</p>
                </div>
            </div>

            {{-- Info Kontak Darurat --}}
            <div class="bg-slate-900 rounded-2xl p-5 flex items-start gap-4 border border-slate-800">
                <div class="w-10 h-10 rounded-xl bg-emerald-800/15 border border-emerald-800/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-emerald-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest mb-0.5">Hubungi Langsung</p>
                    <p class="text-sm font-black text-white">Admin Desa Tutur</p>
                    <a href="https://wa.me/6285655555555" target="_blank" class="text-xs text-emerald-400 font-semibold hover:text-emerald-300 transition-colors">+62 856-5555-5555</a>
                </div>
            </div>

        </div>

        {{-- RIGHT: FORM (Overlaps Hero) --}}
        <div class="lg:col-span-7">
            <div class="bg-white border border-slate-200/60 rounded-3xl shadow-2xl shadow-slate-300/30 overflow-hidden">

                {{-- Form Header --}}
                <div class="bg-gradient-to-r from-slate-900 to-slate-800 p-6 sm:p-8">
                    <h3 class="text-xl font-black text-white">Formulir Pengaduan Resmi</h3>
                    <p class="text-slate-400 text-sm font-medium mt-1">Semua laporan ditangani secara rahasia oleh perangkat desa.</p>
                </div>

                <div class="p-6 sm:p-8 space-y-6">

                    {{-- SUCCESS ALERT --}}
                    @if(session('success'))
                    <div class="alert-success flex items-start gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 p-4 rounded-2xl">
                        <div class="w-8 h-8 rounded-xl bg-emerald-800 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <p class="font-black text-sm">Laporan Terkirim!</p>
                            <p class="text-xs text-emerald-800 mt-0.5">{{ session('success') }}</p>
                        </div>
                    </div>
                    @endif

                    <form action="{{ route('lapor.store') }}" method="POST" class="space-y-5">
                        @csrf

                        {{-- Nama --}}
                        <div class="space-y-1.5">
                            <label for="nama" class="block text-sm font-bold text-slate-700">
                                Nama Lengkap
                                <span class="text-rose-400 ml-0.5">*</span>
                            </label>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                value="{{ old('nama') }}"
                                placeholder="Masukkan nama sesuai KTP"
                                required
                                class="form-input {{ $errors->has('nama') ? 'is-error' : '' }}"
                            >
                            @error('nama')
                            <p class="text-xs text-rose-500 font-semibold flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- WhatsApp --}}
                        <div class="space-y-1.5">
                            <label for="nomor_hp" class="block text-sm font-bold text-slate-700">
                                Nomor WhatsApp Aktif
                                <span class="text-rose-400 ml-0.5">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                    <span class="text-slate-400 text-sm font-bold">+62</span>
                                </div>
                                <input
                                    type="tel"
                                    id="nomor_hp"
                                    name="nomor_hp"
                                    value="{{ old('nomor_hp') }}"
                                    placeholder="8xx-xxxx-xxxx"
                                    required
                                    class="form-input pl-14 {{ $errors->has('nomor_hp') ? 'is-error' : '' }}"
                                >
                            </div>
                            @error('nomor_hp')
                            <p class="text-xs text-rose-500 font-semibold flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- Kategori Laporan --}}
                        <div class="space-y-1.5">
                            <label for="kategori" class="block text-sm font-bold text-slate-700">
                                Kategori Laporan
                            </label>
                            <div class="relative">
                                <select id="kategori" name="kategori" class="form-input appearance-none cursor-pointer">
                                    <option value="">-- Pilih kategori laporan --</option>
                                    <option value="Infrastruktur & Jalan" {{ old('kategori') == 'Infrastruktur & Jalan' ? 'selected' : '' }}>🏗️ Infrastruktur & Jalan</option>
                                    <option value="Administrasi Kependudukan" {{ old('kategori') == 'Administrasi Kependudukan' ? 'selected' : '' }}>📋 Administrasi Kependudukan</option>
                                    <option value="Kebersihan & Lingkungan" {{ old('kategori') == 'Kebersihan & Lingkungan' ? 'selected' : '' }}>🌿 Kebersihan & Lingkungan</option>
                                    <option value="Keamanan & Ketertiban" {{ old('kategori') == 'Keamanan & Ketertiban' ? 'selected' : '' }}>🛡️ Keamanan & Ketertiban</option>
                                    <option value="Layanan Sosial" {{ old('kategori') == 'Layanan Sosial' ? 'selected' : '' }}>🤝 Layanan Sosial</option>
                                    <option value="Saran & Aspirasi" {{ old('kategori') == 'Saran & Aspirasi' ? 'selected' : '' }}>💡 Saran & Aspirasi</option>
                                    <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>📝 Lainnya</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                        </div>

                        {{-- Isi Laporan --}}
                        <div class="space-y-1.5">
                            <label for="isi_laporan" class="block text-sm font-bold text-slate-700">
                                Isi Laporan / Keluhan
                                <span class="text-rose-400 ml-0.5">*</span>
                            </label>
                            <textarea
                                id="isi_laporan"
                                name="isi_laporan"
                                rows="6"
                                required
                                placeholder="Tuliskan secara detail: lokasi kejadian, kronologi, dan harapan Anda agar mudah kami tindaklanjuti..."
                                class="form-input resize-none {{ $errors->has('isi_laporan') ? 'is-error' : '' }}"
                            >{{ old('isi_laporan') }}</textarea>
                            @error('isi_laporan')
                            <p class="text-xs text-rose-500 font-semibold flex items-center gap-1 mt-1">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $message }}
                            </p>
                            @enderror
                        </div>

                        {{-- SUBMIT --}}
                        <div class="pt-2">
                            <button type="submit"
                                class="group w-full bg-slate-900 hover:bg-emerald-800 text-white font-black text-sm py-4 rounded-2xl shadow-xl shadow-slate-900/15 hover:shadow-emerald-800/25 transition-all duration-350 active:scale-[0.98] flex items-center justify-center gap-3">
                                <svg class="w-5 h-5 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                </svg>
                                Kirim Laporan Resmi
                            </button>
                        </div>

                        <p class="text-[11px] text-slate-400 text-center font-medium leading-relaxed pt-1">
                            🔒 Data laporan Anda tersimpan aman dan hanya dapat diakses oleh perangkat desa yang berwenang.
                        </p>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>

@endsection





