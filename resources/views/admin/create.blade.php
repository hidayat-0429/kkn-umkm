@extends('layouts.app')

@section('title', 'Tambah UMKM Baru - Desa Pakukerto')

@section('content')

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- TOMBOL KEMBALI -->
    <div class="mb-8">
        <a
            href="{{ route('admin.umkm') }}"
            class="inline-flex items-center gap-2 bg-white border border-slate-200 text-slate-600 hover:text-emerald-600 hover:border-emerald-500 hover:shadow-md transition-all duration-300 px-5 py-3 rounded-2xl text-sm font-bold group"
        >
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Direktori UMKM
        </a>
    </div>

    <!-- BANNER HEADER FORM -->
    <div class="relative bg-slate-950 rounded-[32px] p-6 sm:p-10 text-white shadow-xl mb-10 overflow-hidden border border-slate-900">
        <!-- Glow Backdrop Effects -->
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.15),transparent_50%)]"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-emerald-500/10 rounded-full blur-[80px]"></div>

        <div class="relative z-10 space-y-4">
            <span class="inline-flex items-center gap-1.5 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                Form Administrasi
            </span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Tambahkan UMKM Baru</h1>
            <p class="text-slate-400 text-sm sm:text-base leading-relaxed max-w-2xl">
                Lengkapi data UMKM desa untuk ditampilkan pada website digitalisasi. Pastikan data kontak dan foto produk yang diunggah sudah benar demi optimalnya promosi produk lokal.
            </p>
        </div>
    </div>

    <!-- NOTIFIKASI ERROR VALIDASI -->
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-3xl p-6 mb-8 shadow-sm animate-fade-in-down">
            <div class="flex items-center gap-2 mb-3 font-bold">
                <svg class="w-6 h-6 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Terdapat kesalahan pengisian form:</span>
            </div>
            <ul class="space-y-1.5 text-sm list-disc list-inside text-red-600 pl-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- KARTU FORM UTAMA -->
    <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 p-6 sm:p-10">

        <form
            method="POST"
            action="{{ route('admin.umkm.store') }}"
            enctype="multipart/form-data"
            class="space-y-8"
        >
            @csrf

            <!-- INPUT GRID -->
            <div class="grid md:grid-cols-2 gap-6">

                <!-- Nama UMKM -->
                <div>
                    <label class="block mb-2 text-sm font-extrabold text-slate-800">
                        Nama UMKM <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="nama_umkm"
                        value="{{ old('nama_umkm') }}"
                        required
                        placeholder="Masukkan nama merek usaha..."
                        class="w-full border border-slate-200 rounded-2xl p-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-300 text-slate-800 placeholder-slate-400 bg-slate-50/50 hover:bg-slate-50 font-medium"
                    >
                </div>

                <!-- Pemilik -->
                <div>
                    <label class="block mb-2 text-sm font-extrabold text-slate-800">
                        Nama Pemilik <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="pemilik"
                        value="{{ old('pemilik') }}"
                        required
                        placeholder="Nama lengkap penanggung jawab..."
                        class="w-full border border-slate-200 rounded-2xl p-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-300 text-slate-800 placeholder-slate-400 bg-slate-50/50 hover:bg-slate-50 font-medium"
                    >
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block mb-2 text-sm font-extrabold text-slate-800">
                        Kategori <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="kategori"
                        value="{{ old('kategori') }}"
                        required
                        placeholder="Contoh: Makanan, Minuman, Kerajinan, Jasa"
                        class="w-full border border-slate-200 rounded-2xl p-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-300 text-slate-800 placeholder-slate-400 bg-slate-50/50 hover:bg-slate-50 font-medium"
                    >
                </div>

                <!-- WhatsApp -->
                <div>
                    <label class="block mb-2 text-sm font-extrabold text-slate-800">
                        Nomor WhatsApp <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="whatsapp"
                        value="{{ old('whatsapp') }}"
                        required
                        placeholder="Contoh: 628xxxxxxxxxx"
                        class="w-full border border-slate-200 rounded-2xl p-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-300 text-slate-800 placeholder-slate-400 bg-slate-50/50 hover:bg-slate-50 font-medium"
                    >
                </div>

            </div>

            <!-- Alamat -->
            <div>
                <label class="block mb-2 text-sm font-extrabold text-slate-800">
                    Alamat Operasional <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    name="alamat"
                    value="{{ old('alamat') }}"
                    required
                    placeholder="Tuliskan nama dusun, RT/RW, atau jalan lokasi usaha..."
                    class="w-full border border-slate-200 rounded-2xl p-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-300 text-slate-800 placeholder-slate-400 bg-slate-50/50 hover:bg-slate-50 font-medium"
                >
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block mb-2 text-sm font-extrabold text-slate-800">
                    Deskripsi UMKM / Produk <span class="text-red-500">*</span>
                </label>
                <textarea
                    name="deskripsi"
                    required
                    rows="5"
                    placeholder="Gambarkan keunggulan produk, varian, harga rata-rata, atau cerita singkat usaha ini..."
                    class="w-full border border-slate-200 rounded-2xl p-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-300 text-slate-800 placeholder-slate-400 bg-slate-50/50 hover:bg-slate-50 font-medium resize-none leading-relaxed"
                >{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Unggah Foto -->
            <div>
                <label class="block mb-3 text-sm font-extrabold text-slate-800">
                    Foto Sampul UMKM <span class="text-red-500">*</span>
                </label>
                
                <input
                    type="file"
                    name="foto"
                    id="fotoInput"
                    required
                    class="w-full border border-slate-200 rounded-2xl p-4 bg-slate-50/50 text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-xs file:font-black file:uppercase file:tracking-wider file:bg-emerald-100 file:text-emerald-700 hover:file:bg-emerald-200 hover:file:text-emerald-800 transition-all duration-300 cursor-pointer"
                >

                <!-- Preview Area -->
                <div class="mt-6 flex justify-start">
                    <img
                        id="preview"
                        alt="Pratinjau Foto"
                        class="hidden w-full max-w-sm rounded-2xl shadow-sm border border-slate-200 object-cover max-h-64"
                    >
                </div>
            </div>

            <!-- BUTTON SIMPAN -->
            <div class="pt-6">
                <button
                    type="submit"
                    class="w-full flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white py-4 rounded-2xl text-base font-extrabold shadow-lg shadow-emerald-600/20 hover:shadow-emerald-600/40 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    Simpan Data UMKM Baru
                </button>
            </div>

        </form>

    </div>
</div>

<script>
document.getElementById('fotoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if(file){
        const preview = document.getElementById('preview');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    }
});
</script>

@endsection