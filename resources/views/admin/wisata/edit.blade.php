@extends('layouts.admin')
@section('title', 'Edit Wisata - Admin Panel')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="max-w-3xl mx-auto">

        <div class="mb-8">
            <a href="{{ route('admin.wisata') }}" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 font-semibold py-2.5 px-5 rounded-xl border border-slate-200 shadow-sm transition-all duration-200 group text-sm">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Manajemen Wisata
            </a>
        </div>

        <div class="relative bg-slate-950 rounded-[32px] p-6 sm:p-10 text-white shadow-xl mb-10 overflow-hidden border border-slate-900">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.15),transparent_50%)]"></div>
            <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-emerald-800/10 rounded-full blur-[80px]"></div>

            <div class="relative z-10 space-y-4">
                <span class="inline-flex items-center gap-1.5 bg-emerald-800/10 border border-emerald-800/20 text-emerald-400 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                    Form Administrasi Pariwisata
                </span>
                <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Edit Destinasi Wisata</h1>
                <p class="text-slate-400 text-sm sm:text-base leading-relaxed max-w-2xl opacity-90">
                    Perbarui rincian informasi untuk destinasi wisata "{{ $wisata->nama_wisata }}".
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
            <form action="{{ route('admin.wisata.update', $wisata->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6" novalidate>
                @csrf
                @method('PUT')

                <x-input 
                    label="Nama Destinasi Wisata" 
                    name="nama_wisata" 
                    :value="old('nama_wisata', $wisata->nama_wisata)" 
                    placeholder="Contoh: Danau Biru Desa Tutur" 
                    required 
                />

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="kategori" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Kategori Wisata <span class="text-red-600 ml-0.5">*</span>
                        </label>
                        <select name="kategori" id="kategori" required class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition text-sm text-slate-700 bg-white font-medium shadow-sm">
                            <option value="Alam" {{ old('kategori', $wisata->kategori) == 'Alam' ? 'selected' : '' }}>Wisata Alam</option>
                            <option value="Budaya" {{ old('kategori', $wisata->kategori) == 'Budaya' ? 'selected' : '' }}>Wisata Budaya</option>
                            <option value="Kuliner" {{ old('kategori', $wisata->kategori) == 'Kuliner' ? 'selected' : '' }}>Wisata Kuliner</option>
                            <option value="Sejarah" {{ old('kategori', $wisata->kategori) == 'Sejarah' ? 'selected' : '' }}>Wisata Sejarah</option>
                        </select>
                    </div>

                    <x-input 
                        label="Jam Operasional" 
                        name="jam_buka" 
                        :value="old('jam_buka', $wisata->jam_buka)" 
                        placeholder="Contoh: 08:00 - 17:00" 
                        required 
                    />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <x-input 
                        label="Harga Tiket (Rp)" 
                        name="harga" 
                        type="number"
                        :value="old('harga', $wisata->harga)" 
                        placeholder="Contoh: 15000" 
                        required 
                    />

                    <x-input 
                        label="Lokasi / Link Maps" 
                        name="lokasi" 
                        :value="old('lokasi', $wisata->lokasi)" 
                        placeholder="Contoh: Jl. Raya Desa / Link Maps" 
                        required 
                    />
                </div>

                <div class="space-y-3 w-full">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Foto / foto Pendukung 
                    </label>
                    
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex justify-center">
                        <div id="wrapper-preview" class="w-full max-w-md h-48 bg-slate-100 rounded-xl flex items-center justify-center border-2 border-dashed {{ $wisata->foto ? 'border-emerald-400' : 'border-slate-300' }} overflow-hidden relative">
                            @if($wisata->foto)
                                <img id="output-image" src="{{ asset('storage/' . $wisata->foto) }}" class="w-full h-full object-cover absolute inset-0 z-10">
                                <span id="placeholder-text" class="hidden text-xs font-semibold text-slate-400 text-center px-6 z-0">
                                    Preview foto akan otomatis muncul di sini setelah file dipilih
                                </span>
                            @else
                                <img id="output-image" class="hidden w-full h-full object-cover absolute inset-0 z-10">
                                <span id="placeholder-text" class="text-xs font-semibold text-slate-400 text-center px-6 z-0">
                                    Preview foto akan otomatis muncul di sini setelah file dipilih
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-center w-full">
                        <label for="foto" class="group flex flex-col items-center justify-center w-full py-4 border-2 border-slate-200 border-dashed rounded-xl cursor-pointer bg-white hover:bg-emerald-50/50 hover:border-emerald-400 transition-all duration-200">
                            <div class="flex flex-col items-center justify-center">
                                <p class="text-sm font-medium text-slate-500 group-hover:text-emerald-800 transition-colors">
                                    <span class="font-bold text-emerald-800">Klik untuk mencari foto</span> dari perangkat Anda
                                </p>
                                <p class="text-[11px] font-bold text-slate-400 mt-1">Kosongkan jika tidak ingin mengubah foto</p>
                            </div>
                            <input 
                                type="file" 
                                name="foto" 
                                id="foto" 
                                accept="image/*" 
                                class="hidden" 
                                onchange="previewImage(event)"
                            >
                        </label>
                    </div>
                </div>

                <x-textarea 
                    label="Deskripsi Lengkap" 
                    name="deskripsi" 
                    rows="8" 
                    placeholder="Tuliskan daya tarik, fasilitas, atau rute menuju lokasi secara lengkap di sini..." 
                    required
                >{{ old('deskripsi', $wisata->deskripsi) }}</x-textarea>

                <x-input 
                    label="Link Video YouTube (Opsional)" 
                    name="video_url" 
                    value="{{ old('video_url', $wisata->video_url) }}" 
                    placeholder="Contoh: https://www.youtube.com/watch?v=xxxxxx" 
                />

                <div class="pt-6 border-t border-slate-100 flex justify-end items-center gap-3">
                    <a href="{{ route('admin.wisata') }}" class="px-6 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold transition-all duration-200 text-sm">
                        Batalkan
                    </a>
                    <button type="submit" class="px-6 py-3 rounded-xl bg-emerald-800 hover:bg-emerald-800 text-white font-bold shadow-md shadow-emerald-800/20 hover:shadow-none transition-all duration-200 text-sm flex items-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        var reader = new FileReader();
        var file = event.target.files[0];
        
        reader.onload = function() {
            var output = document.getElementById('output-image');
            var placeholder = document.getElementById('placeholder-text');
            var wrapper = document.getElementById('wrapper-preview');
            
            output.src = reader.result;
            output.classList.remove('hidden');
            if(placeholder) placeholder.classList.add('hidden');
            wrapper.classList.add('border-emerald-400');
        }
        
        if(file) {
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection


