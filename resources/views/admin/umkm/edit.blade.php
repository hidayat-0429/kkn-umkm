@extends('layouts.admin')
@section('title', 'Edit Data UMKM - Desa Tutur')

@section('content')

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-8">
        <a href="{{ route('admin.umkm') }}" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 font-semibold py-2.5 px-5 rounded-xl border border-slate-200 shadow-sm transition-all duration-200 group text-sm">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Direktori UMKM
        </a>
    </div>

    <div class="relative bg-slate-950 rounded-[32px] p-6 sm:p-10 text-white shadow-xl mb-10 overflow-hidden border border-slate-900">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.15),transparent_50%)]"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-emerald-800/10 rounded-full blur-[80px]"></div>

        <div class="relative z-10 space-y-4">
            <span class="inline-flex items-center gap-1.5 bg-emerald-800/10 border border-emerald-800/20 text-emerald-400 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                Mode Koreksi Data
            </span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Edit Data UMKM</h1>
            <p class="text-slate-400 text-sm sm:text-base leading-relaxed max-w-2xl">
                Perbarui informasi berkas usaha warga yang mengalami perubahan. Pastikan nomor kontak dan alamat tetap akurat agar calon pembeli tidak kesulitan terhubung.
            </p>
        </div>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 p-5 rounded-2xl mb-8 shadow-sm">
            <p class="font-bold mb-2 text-sm sm:text-base">Terdapat kesalahan pengisian form:</p>
            <ul class="space-y-1 text-xs sm:text-sm list-disc list-inside opacity-90">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 p-6 sm:p-10">

        <form method="POST" action="{{ route('admin.umkm.update', $umkm->id) }}" enctype="multipart/form-data" class="space-y-8" novalidate>
            @csrf
            @method('PUT') <div class="grid md:grid-cols-2 gap-6">
                <x-input 
                    label="Nama UMKM" 
                    name="nama_umkm" 
                    value="{{ old('nama_umkm', $umkm->nama_umkm) }}" 
                    required 
                    placeholder="Masukkan nama merek usaha..." 
                />

                <x-input 
                    label="Nama Pemilik" 
                    name="pemilik" 
                    value="{{ old('pemilik', $umkm->pemilik) }}" 
                    required 
                    placeholder="Nama lengkap penanggung jawab..." 
                />

                <x-input 
                    label="Kategori" 
                    name="kategori" 
                    value="{{ old('kategori', $umkm->kategori) }}" 
                    required 
                    placeholder="Contoh: Makanan, Minuman, Kerajinan, Jasa" 
                />

                <x-input 
                    label="Nomor WhatsApp" 
                    name="whatsapp" 
                    value="{{ old('whatsapp', $umkm->whatsapp) }}" 
                    required 
                    placeholder="Contoh: 628xxxxxxxxxx" 
                />
            </div>

            <x-input 
                label="Alamat Operasional" 
                name="alamat" 
                value="{{ old('alamat', $umkm->alamat) }}" 
                required 
                placeholder="Tuliskan nama dusun, RT/RW, atau jalan lokasi usaha..." 
            />

            <x-textarea 
                label="Deskripsi UMKM / Produk" 
                name="deskripsi" 
                required 
                rows="5" 
                placeholder="fotokan keunggulan produk, varian, harga rata-rata..."
            >{{ old('deskripsi', $umkm->deskripsi) }}</x-textarea>

            <x-input 
                label="Link Media Sosial / Toko Online (Opsional)" 
                name="sosmed_link" 
                value="{{ old('sosmed_link', $umkm->sosmed_link) }}" 
                placeholder="Contoh: https://instagram.com/namatoko atau https://tokopedia.com/toko" 
            />

            <div>
                <label class="block mb-1.5 text-xs font-bold text-slate-700 uppercase tracking-wider">
                    Foto Sampul UMKM <span class="text-slate-400 font-normal lowercase">(Kosongkan jika tidak ingin diganti)</span>
                </label>
                
                <input
                    type="file"
                    name="foto"
                    id="fotoInput"
                    class="w-full border-2 border-slate-200 rounded-xl p-3 text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:uppercase file:tracking-wider file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 transition-all duration-200 cursor-pointer focus:border-emerald-800 focus:ring-4 focus:ring-emerald-800/10 outline-none"
                >

                <div class="mt-4 flex flex-col sm:flex-row gap-6 items-start">
                    @if($umkm->foto)
                        <div>
                            <span class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Foto Saat Ini:</span>
                            <img src="{{ asset('storage/' . $umkm->foto) }}" alt="Foto Lama" class="w-48 rounded-xl shadow-sm border border-slate-200 object-cover h-32">
                        </div>
                    @endif

                    <div id="previewContainer" class="hidden">
                        <span class="block text-xs font-bold text-emerald-800 uppercase tracking-wider mb-2">Pratinjau Foto Baru:</span>
                        <img id="preview" alt="Pratinjau Foto Baru" class="w-48 rounded-xl shadow-md border border-emerald-200 object-cover h-32">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <button type="submit" class="w-full bg-emerald-800 hover:bg-emerald-800 text-white font-bold py-4 px-4 rounded-xl shadow-lg shadow-emerald-800/10 transition-all duration-200 flex items-center justify-center gap-2 text-base cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    Simpan Perubahan Data UMKM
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
        const container = document.getElementById('previewContainer');
        preview.src = URL.createObjectURL(file);
        container.classList.remove('hidden');
    }
});
</script>

@endsection


