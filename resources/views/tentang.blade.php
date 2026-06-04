@extends('layouts.app')

@section('title', 'Tentang Portal - Desa Tutur')

@section('content')

<style>
    @keyframes fadeInUp {
        from { opacity:0; transform:translateY(24px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .afu { opacity:0; animation:fadeInUp .75s cubic-bezier(.16,1,.3,1) forwards; }
    .d1{animation-delay:80ms} .d2{animation-delay:200ms} .d3{animation-delay:350ms}
    .reveal-up { opacity:0; transform:translateY(36px); transition:all .65s cubic-bezier(.16,1,.3,1); }
    .reveal-up.is-visible { opacity:1; transform:translateY(0); }
    .s1{transition-delay:60ms} .s2{transition-delay:140ms} .s3{transition-delay:220ms} .s4{transition-delay:300ms}
</style>

{{-- ===== HERO ===== --}}
<section class="relative bg-slate-950 pt-16 pb-28 lg:pt-20 lg:pb-36 overflow-hidden">
    {{-- Glow Ambient --}}
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.1),transparent_50%)]"></div>
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-96 h-96 bg-emerald-500/10 rounded-full blur-[100px]"></div>
    <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-emerald-500/30 to-transparent"></div>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center space-y-5">
        <div class="afu d1">
            <span class="inline-flex items-center gap-2 border border-emerald-500/25 bg-emerald-500/8 text-emerald-400 px-4 py-1.5 rounded-full text-[11px] font-black tracking-widest uppercase">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                Inovasi & Transparansi Publik
            </span>
        </div>
        
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.12] afu d2">
            Tentang <span class="bg-gradient-to-r from-emerald-400 to-teal-300 bg-clip-text text-transparent">Portal Website</span>
        </h1>
        
        <p class="text-slate-400 text-base max-w-2xl mx-auto leading-relaxed font-medium afu d3">
            Satu pintu aplikasi digital terpadu untuk mempermudah akses informasi publik dan mempercepat laju pertumbuhan ekonomi UMKM serta Pariwisata lokal.
        </p>
    </div>
</section>

{{-- ===== OVERLAPPING MAIN CARD ===== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 relative -mt-16 lg:-mt-20 z-20 mb-20 max-w-4xl afu d3">
    <div class="bg-white rounded-[32px] p-8 sm:p-12 border border-slate-100 shadow-2xl shadow-slate-200/50 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-emerald-50/10 to-transparent pointer-events-none"></div>
        
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center relative z-10">
            {{-- Icon Accent --}}
            <div class="md:col-span-3 text-center md:text-left">
                <div class="w-20 h-20 bg-emerald-50 text-emerald-600 rounded-3xl flex items-center justify-center border border-emerald-100/60 shadow-inner mx-auto md:mx-0 transform rotate-3">
                    <svg class="w-10 h-10 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 00.495-7.467 5.99 5.99 0 00-1.925 3.546 5.974 5.974 0 01-2.133-1A3.75 3.75 0 0012 18z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 21m3.613-5.096L13 21m-1.387-5.096a5.122 5.122 0 002.572-1.065 4 4 0 10-7.135 0 5.122 5.122 0 002.573 1.065z" />
                    </svg>
                </div>
            </div>
            
            {{-- Narration --}}
            <div class="md:col-span-9 space-y-3">
                <h3 class="text-xl font-black text-slate-900 tracking-tight">Kenapa Harus Go Digital?</h3>
                <p class="text-slate-600 text-sm sm:text-[15px] leading-relaxed text-justify font-medium">
                    Portal Website Resmi Desa Tutur dirancang khusus untuk mengatasi hambatan jarak dan waktu dalam pelayanan publik. Kami percaya bahwa transparansi tata kelola berita desa serta publikasi katalog potensi (UMKM & Wisata) yang modern mampu mengundang minat investor sekaligus menjangkau konsumen dari luar daerah secara berkelanjutan.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ===== LAYANAN UNGGULAN GRID ===== --}}
<section class="container mx-auto px-4 sm:px-6 lg:px-8 pb-24 max-w-5xl">
    <div class="text-center mb-12 reveal-up">
        <span class="inline-block text-xs font-black text-emerald-600 uppercase tracking-widest bg-emerald-50 border border-emerald-100 px-4 py-1.5 rounded-full">Ekosistem Platform</span>
        <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight mt-3">Layanan Integrasi Desa</h2>
        <div class="w-12 h-1 bg-gradient-to-r from-emerald-400 to-teal-400 mx-auto mt-4 rounded-full"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        {{-- Feature 1: UMKM --}}
        <div class="reveal-up s1 group bg-white p-7 rounded-[28px] border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-400 flex flex-col sm:flex-row gap-5">
            <div class="w-14 h-14 bg-emerald-50 group-hover:bg-emerald-500 text-emerald-600 group-hover:text-white rounded-2xl flex items-center justify-center transition-all duration-400 border border-emerald-100/50 shadow-inner shrink-0">
                <svg class="w-7 h-7 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.119-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
            </div>
            <div>
                <h4 class="font-black text-slate-900 text-base tracking-tight group-hover:text-emerald-600 transition-colors">Katalog Digital UMKM</h4>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed font-medium">
                    Membantu seluruh produk kerajinan dan kuliner khas warga desa agar tampil rapi, profesional, dan mudah dikenal melalui mesin pencari internet.
                </p>
            </div>
        </div>

        {{-- Feature 2: Wisata --}}
        <div class="reveal-up s2 group bg-white p-7 rounded-[28px] border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-400 flex flex-col sm:flex-row gap-5">
            <div class="w-14 h-14 bg-emerald-50 group-hover:bg-emerald-500 text-emerald-600 group-hover:text-white rounded-2xl flex items-center justify-center transition-all duration-400 border border-emerald-100/50 shadow-inner shrink-0">
                <svg class="w-7 h-7 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z" /></svg>
            </div>
            <div>
                <h4 class="font-black text-slate-900 text-base tracking-tight group-hover:text-emerald-600 transition-colors">Promosi Potensi Wisata</h4>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed font-medium">
                    Memperkenalkan pesona alam dan destinasi unggulan desa untuk menarik minat wisatawan serta menggerakkan roda ekonomi kreatif.
                </p>
            </div>
        </div>

        {{-- Feature 3: Berita --}}
        <div class="reveal-up s3 group bg-white p-7 rounded-[28px] border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-400 flex flex-col sm:flex-row gap-5">
            <div class="w-14 h-14 bg-emerald-50 group-hover:bg-emerald-500 text-emerald-600 group-hover:text-white rounded-2xl flex items-center justify-center transition-all duration-400 border border-emerald-100/50 shadow-inner shrink-0">
                <svg class="w-7 h-7 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125H3.375A1.125 1.125 0 012.25 20.25V4.625c0-.621.504-1.125 1.125-1.125H16.5M16.5 4.625V20.25M16.5 4.625A2.25 2.25 0 0118.75 2.5h1.375c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125H18.75" /></svg>
            </div>
            <div>
                <h4 class="font-black text-slate-900 text-base tracking-tight group-hover:text-emerald-600 transition-colors">Kanal Berita Transparan</h4>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed font-medium">
                    Menyajikan pengumuman, agenda pembangunan, hingga kegiatan masyarakat secara akurat dan terbuka demi menangkal informasi yang salah.
                </p>
            </div>
        </div>

        {{-- Feature 4: Lapor --}}
        <div class="reveal-up s4 group bg-white p-7 rounded-[28px] border border-slate-100 shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-400 flex flex-col sm:flex-row gap-5">
            <div class="w-14 h-14 bg-emerald-50 group-hover:bg-emerald-500 text-emerald-600 group-hover:text-white rounded-2xl flex items-center justify-center transition-all duration-400 border border-emerald-100/50 shadow-inner shrink-0">
                <svg class="w-7 h-7 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25c4.97 0 9-3.694 9-8.25s-4.03-8.25-9-8.25S3 7.444 3 12c0 2.104.859 4.023 2.273 5.48.432.447.74 1.04.586 1.641a4.483 4.483 0 01-.923 1.785A5.969 5.969 0 006 21c1.282 0 2.47-.402 3.445-1.087.81.22 1.668.337 2.555.337z" /></svg>
            </div>
            <div>
                <h4 class="font-black text-slate-900 text-base tracking-tight group-hover:text-emerald-600 transition-colors">Layanan Pengaduan</h4>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed font-medium">
                    Fasilitas interaktif 24/7 bagi warga untuk melaporkan infrastruktur rusak, keluhan, maupun saran konstruktif kepada perangkat desa.
                </p>
            </div>
        </div>

    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => { if(e.isIntersecting){ e.target.classList.add('is-visible'); observer.unobserve(e.target); } });
        }, { rootMargin:'0px 0px -50px 0px', threshold:0.1 });
        document.querySelectorAll('.reveal-up').forEach(el => observer.observe(el));
    });
</script>

@endsection