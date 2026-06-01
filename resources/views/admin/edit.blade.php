@extends('layouts.app')

@section('title', 'Edit UMKM - Desa Pakukerto')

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
                Form Edit UMKM
            </span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Perbarui Data UMKM</h1>
            <p class="text-slate-400 text-sm sm:text-base leading-relaxed max-w-2xl">
                Perbarui informasi UMKM agar data yang tampil pada website selalu akurat, terbaru, dan relevan untuk menunjang promosi produk warga desa.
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
            action="{{ route('admin.umkm.update', $umkm->id) }}"
            enctype="multipart/form-data"
            class="space-y-8"
        >
            @csrf
            @method('PUT')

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
                        value="{{ old('nama_umkm', $umkm->nama_umkm) }}"
                        required
                        class="w-full border border-slate-200 rounded-2xl p-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-300 text-slate-800 bg-slate-50/50 hover:bg-slate-50 font-medium"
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
                        value="{{ old('pemilik', $umkm->pemilik) }}"
                        required
                        class="w-full border border-slate-200 rounded-2xl p-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-300 text-slate-800 bg-slate-50/50 hover:bg-slate-50 font-medium"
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
                        value="{{ old('kategori', $umkm->kategori) }}"
                        required
                        class="w-full border border-slate-200 rounded-2xl p-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-300 text-slate-800 bg-slate-50/50 hover:bg-slate-50 font-medium"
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
                        value="{{ old('whatsapp', $umkm->whatsapp) }}"
                        required
                        class="w-full border border-slate-200 rounded-2xl p-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-300 text-slate-800 bg-slate-50/50 hover:bg-slate-50 font-medium"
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
                    value="{{ old('alamat', $umkm->alamat) }}"
                    required
                    class="w-full border border-slate-200 rounded-2xl p-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-300 text-slate-800 bg-slate-50/50 hover:bg-slate-50 font-medium"
                >
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block mb-2 text-sm font-extrabold text-slate-800">
                    Deskripsi UMKM / Produk <span class="text-red-500">*</span>
                </label>
                <textarea
                    name="deskripsi"
                    rows="6"
                    required
                    class="w-full border border-slate-200 rounded-2xl p-4 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-300 text-slate-800 bg-slate-50/50 hover:bg-slate-50 font-medium resize-none leading-relaxed"
                >{{ old('deskripsi', trim($umkm->deskripsi)) }}</textarea>
            </div>

            <!-- BAGIAN FOTO -->
            <div class="grid md:grid-cols-2 gap-8 border-t border-slate-100 pt-8">
                
                <!-- Foto Saat Ini -->
                <div class="bg-slate-50 p-6 rounded-3xl border border-slate-100">
                    <label class="flex items-center gap-2 mb-4 text-sm font-extrabold text-slate-800 uppercase tracking-wider">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Foto Saat Ini
                    </label>
                    <div class="relative group rounded-2xl overflow-hidden border border-slate-200 shadow-sm">
                        <img
                            src="{{ $umkm->foto ? asset('storage/' . $umkm->foto) : asset('images/no-image.png') }}"
                            alt="{{ $umkm->nama_umkm }}"
                            class="w-full h-48 md:h-64 object-cover group-hover:scale-105 transition duration-500"
                        >
                    </div>
                </div>

                <!-- Ganti Foto -->
                <div class="flex flex-col justify-center">
                    <label class="flex items-center gap-2 mb-3 text-sm font-extrabold text-slate-800 uppercase tracking-wider">
                        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                        </svg>
                        Ganti Foto (Opsional)
                    </label>
                    
                    <input
                        type="file"
                        name="foto"
                        id="fotoInput"
                        class="w-full border border-slate-200 rounded-2xl p-4 bg-slate-50/50 text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-xs file:font-black file:uppercase file:tracking-wider file:bg-emerald-100 file:text-emerald-700 hover:file:bg-emerald-200 hover:file:text-emerald-800 transition-all duration-300 cursor-pointer"
                    >
                    <p class="text-xs text-slate-400 mt-3 font-medium flex items-center gap-1.5">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Biarkan kosong jika tidak ingin mengubah foto.
                    </p>

                    <img
                        id="preview"
                        alt="Preview Foto Baru"
                        class="hidden mt-6 w-full h-48 rounded-2xl shadow-sm object-cover border border-emerald-200"
                    >
                </div>

            </div>

            <!-- BUTTONS AREA -->
            <div class="flex flex-col sm:flex-row gap-4 pt-8 border-t border-slate-100">
                <button
                    type="submit"
                    class="flex-1 flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-500 text-white py-4 rounded-2xl text-base font-extrabold shadow-lg shadow-emerald-600/20 hover:shadow-emerald-600/40 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    Simpan Perubahan UMKM
                </button>

                <a
                    href="{{ route('admin.umkm') }}"
                    class="flex-none sm:w-48 flex items-center justify-center text-center border-2 border-slate-200 text-slate-500 font-bold py-4 rounded-2xl hover:bg-slate-50 hover:text-slate-800 hover:border-slate-300 active:scale-[0.99] transition-all duration-300"
                >
                    Batal
                </a>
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