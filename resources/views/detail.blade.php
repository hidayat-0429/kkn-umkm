@extends('layouts.app')

@section('title', $umkm->nama_umkm . ' - UMKM Desa Pakukerto')

@section('content')

<section class="container mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">

    <!-- TOMBOL KEMBALI: Modern Minimalist -->
    <div class="mb-6 lg:mb-8">
        <a
            href="{{ route('umkm') }}"
            class="inline-flex items-center gap-2.5 bg-white border border-slate-200/80 text-slate-600 hover:text-emerald-600 hover:border-emerald-500 hover:shadow-lg hover:shadow-slate-100 transition-all duration-300 px-5 py-3 rounded-2xl text-sm font-semibold group"
        >
            <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Katalog
        </a>
    </div>

    <!-- KARTU UTAMA DETAIL UMKM: Premium Framed Layout -->
    <div class="bg-white rounded-[32px] overflow-hidden shadow-xl shadow-slate-200/40 border border-slate-100">
        <div class="grid lg:grid-cols-12">

            <!-- Kiri: FOTO PRODUK / UMKM -->
            <div class="lg:col-span-5 relative bg-slate-50 min-h-[320px] sm:min-h-[400px] lg:min-h-[550px] flex items-center justify-center overflow-hidden border-b lg:border-b-0 lg:border-r border-slate-100">
                <img
                    src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : asset('images/no-image.png') }}"
                    alt="{{ $umkm->nama_umkm }}"
                    class="w-full h-full object-cover transition duration-700 hover:scale-102 filter brightness-95"
                >
                <!-- Floating Category Tag -->
                <div class="absolute top-6 left-6 bg-white/95 backdrop-blur-md px-4 py-2 rounded-xl text-xs font-bold text-slate-800 shadow-sm border border-slate-200/40 uppercase tracking-wider flex items-center gap-2">
                    <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M6 20n2 2h12a2 2 0 002-2V8a2 2 0 00-2-2h-3.93a2 2 0 01-1.66-.9l-.82-1.2a2 2 0 00-1.66-.9H8a2 2 0 00-2 2v12z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    {{ $umkm->kategori }}
                </div>
            </div>

            <!-- Kanan: DETAIL INFORMASI UMKM -->
            <div class="lg:col-span-7 p-6 sm:p-10 lg:p-14 flex flex-col justify-between bg-white">
                <div>
                    <!-- Badge Status Komunitas -->
                    <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 px-3.5 py-1.5 rounded-full text-xs font-bold border border-emerald-200/40 uppercase tracking-wide">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                        Mitra Binaan Desa Pakukerto
                    </span>

                    <!-- Nama Toko / UMKM -->
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 mt-4 tracking-tight leading-tight">
                        {{ $umkm->nama_umkm }}
                    </h1>

                    <!-- Ringkasan Deskripsi Usaha -->
                    <div class="mt-6 pt-6 border-t border-slate-100">
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2.5">Profil & Deskripsi Produk</h4>
                        <p class="text-slate-600 leading-relaxed text-justify whitespace-pre-line text-sm sm:text-base">
                            {{ $umkm->deskripsi }}
                        </p>
                    </div>

                    <!-- Informasi Detail Grid Kontak & Alamat -->
                    <div class="grid sm:grid-cols-2 gap-4 mt-8">
                        <!-- Kartu Pemilik -->
                        <div class="bg-slate-50/60 border border-slate-100/80 rounded-2xl p-4 flex gap-3.5 items-start">
                            <div class="w-9 h-9 rounded-xl bg-white border border-slate-200/60 flex items-center justify-center text-slate-400 shrink-0 shadow-sm">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pemilik Usaha</p>
                                <p class="font-bold text-slate-800 text-sm mt-0.5">{{ $umkm->pemilik }}</p>
                            </div>
                        </div>

                        <!-- Kartu Nomor Kontak -->
                        <div class="bg-slate-50/60 border border-slate-100/80 rounded-2xl p-4 flex gap-3.5 items-start">
                            <div class="w-9 h-9 rounded-xl bg-white border border-slate-200/60 flex items-center justify-center text-slate-400 shrink-0 shadow-sm">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Nomor WhatsApp</p>
                                <p class="font-bold text-slate-800 text-sm mt-0.5 tracking-wide">{{ $umkm->whatsapp }}</p>
                            </div>
                        </div>

                        <!-- Kartu Alamat Lengkap -->
                        <div class="bg-slate-50/60 border border-slate-100/80 rounded-2xl p-4 sm:col-span-2 flex gap-3.5 items-start">
                            <div class="w-9 h-9 rounded-xl bg-white border border-slate-200/60 flex items-center justify-center text-slate-400 shrink-0 shadow-sm">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Alamat Operasional Rumah/Toko</p>
                                <p class="font-semibold text-slate-700 text-xs sm:text-sm mt-0.5 leading-relaxed">{{ $umkm->alamat }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TOMBOL AKSI HUBUNGI PENJUAL -->
                <div class="flex flex-col sm:flex-row gap-3.5 mt-10 pt-6 border-t border-slate-100">
                    @php
                        // Logika pembersihan dan format nomor telepon Anda yang luar biasa
                        $cleanPhone = preg_replace('/[^0-9]/', '', $umkm->whatsapp);
                        if (str_starts_with($cleanPhone, '0')) {
                            $cleanPhone = '62' . substr($cleanPhone, 1);
                        }
                        
                        $message = urlencode("Halo, saya melihat profil UMKM Anda di Website Portal Desa Pakukerto. Saya tertarik untuk memesan atau mengetahui lebih lanjut mengenai produk: *" . $umkm->nama_umkm . "*.");
                    @endphp

                    <a
                        href="https://wa.me/{{ $cleanPhone }}?text={{ $message }}"
                        target="_blank"
                        class="flex-1 inline-flex items-center justify-center gap-2.5 bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-8 py-4 rounded-xl shadow-lg shadow-emerald-600/20 active:scale-[0.99] transition duration-200 text-sm tracking-wide"
                    >
                        <!-- WhatsApp SVG Icon -->
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L0 24l6.335-1.662c1.746.953 3.71 1.454 5.709 1.455h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Hubungi & Pesan via WA
                    </a>

                    <a
                        href="{{ route('umkm') }}"
                        class="inline-flex items-center justify-center border border-slate-200 text-slate-500 hover:text-emerald-600 hover:bg-slate-50 font-semibold px-6 py-4 rounded-xl active:scale-[0.99] transition duration-200 text-sm"
                    >
                        Jelajahi Toko Lain
                    </a>
                </div>

            </div>

        </div>
    </div>

</section>

@endsection