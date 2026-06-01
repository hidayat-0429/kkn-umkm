@extends('layouts.app')

@section('title', 'Tentang Portal - Portal Resmi Desa Mandiri')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <div class="text-center max-w-3xl mx-auto mb-16">
        <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight sm:text-5xl">
            Tentang <span class="text-emerald-600">Sistem Informasi</span> Desa
        </h1>
        <p class="mt-4 text-lg text-slate-500">
            Satu pintu aplikasi digital terpadu untuk mempermudah akses informasi publik dan mempercepat laju pertumbuhan ekonomi warga lokal.
        </p>
    </div>

    <div class="max-w-4xl mx-auto bg-white rounded-[32px] p-8 sm:p-12 border border-slate-100 shadow-sm mb-12">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-4 text-center md:text-left">
                <div class="w-24 h-24 bg-emerald-50 text-emerald-600 text-4xl font-black rounded-3xl flex items-center justify-center shadow-inner mx-auto md:mx-0">
                    💡
                </div>
            </div>
            <div class="md:col-span-8 space-y-4">
                <h3 class="text-xl font-bold text-slate-800">Kenapa Menggunakan Digitalisasi?</h3>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    Portal Website Desa Mandiri dirancang untuk mengatasi hambatan jarak dan waktu. Kami percaya bahwa transparansi berita desa dan publikasi katalog UMKM yang menarik mampu mengundang minat investor serta konsumen luar kota secara organik.
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto">
        <h3 class="text-xl font-bold text-slate-800 mb-6 text-center">Layanan Unggulan Website</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            
            <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 flex gap-4">
                <span class="text-2xl">🛍️</span>
                <div>
                    <h4 class="font-bold text-slate-800 text-sm">Etalase Digital UMKM</h4>
                    <p class="text-xs text-slate-400 mt-1">Membantu seluruh produk kerajinan dan kuliner khas warga desa agar tampil rapi dan dikenal di mesin pencarian internet.</p>
                </div>
            </div>

            <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100 flex gap-4">
                <span class="text-2xl">📰</span>
                <div>
                    <h4 class="font-bold text-slate-800 text-sm">Kanal Kabar Berita Resmi</h4>
                    <p class="text-xs text-slate-400 mt-1">Menyajikan pengumuman, agenda rapat, penyaluran bansos, hingga kegiatan karang taruna secara akurat demi menangkal hoaks.</p>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection