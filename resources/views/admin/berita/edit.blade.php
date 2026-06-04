@extends('layouts.app')

@section('title', 'Edit Berita - Admin Panel')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="max-w-3xl mx-auto">

        <div class="mb-8">
            <a href="{{ route('admin.berita') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-emerald-600 transition-colors duration-200 group">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Manajemen Berita
            </a>
        </div>

        <div class="relative bg-slate-950 rounded-[32px] p-6 sm:p-10 text-white shadow-xl mb-10 overflow-hidden border border-slate-900">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.15),transparent_50%)]"></div>
            <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-emerald-500/10 rounded-full blur-[80px]"></div>

            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="space-y-4">
                    <span class="inline-flex items-center gap-1.5 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                        Mode Koreksi Data Berita
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Perbarui Berita Desa</h1>
                    <p class="text-slate-400 text-sm sm:text-base leading-relaxed max-w-xl opacity-90">
                        Lakukan perubahan informasi, koreksi kesalahan teks, atau ganti foto sampul berita utama agar tetap aktual bagi para pembaca warga desa.
                    </p>
                </div>
                <div class="self-start sm:self-center shrink-0 flex items-center gap-2 bg-white/5 border border-white/10 px-4 py-2 rounded-xl backdrop-blur-sm shadow-inner">
                    <span class="text-lg">📝</span>
                    <span class="text-xs font-bold text-slate-300">ID: #{{ $berita->id }}</span>
                </div>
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
            <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6" novalidate>
                @csrf
                @method('PUT')

                <x-input 
                    label="Judul Berita" 
                    name="judul" 
                    :value="old('judul', $berita->judul)" 
                    required 
                />

                <div class="space-y-3 w-full">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Gambar Berita <span class="text-slate-400 font-normal lowercase">(Kosongkan jika tidak diganti)</span>
                    </label>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center p-4 bg-slate-50 rounded-2xl border border-slate-100">
                        <div>
                            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Gambar Saat Ini:</p>
                            @if($berita->gambar)
                                <img src="{{ asset('storage/' . $berita->gambar) }}" class="w-full h-32 object-cover rounded-xl shadow-sm border border-slate-200">
                            @else
                                <div class="w-full h-32 bg-slate-200 rounded-xl flex items-center justify-center text-3xl select-none opacity-50">📭</div>
                            @endif
                        </div>

                        <div>
                            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Preview Perubahan:</p>
                            <div id="wrapper-preview" class="w-full h-32 bg-slate-100 rounded-xl flex items-center justify-center border-2 border-dashed border-slate-300 overflow-hidden relative">
                                <img id="output-image" class="hidden w-full h-full object-cover absolute inset-0 z-10">
                                <span id="placeholder-text" class="text-[11px] font-medium text-slate-400 text-center px-4 z-0">
                                    Pilih file baru untuk melihat preview
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-center w-full">
                        <label for="gambar" class="group flex flex-col items-center justify-center w-full py-4 border-2 border-slate-200 border-dashed rounded-xl cursor-pointer bg-white hover:bg-emerald-50/50 hover:border-emerald-400 transition-all duration-200">
                            <div class="flex flex-col items-center justify-center">
                                <p class="text-sm font-medium text-slate-500 group-hover:text-emerald-700 transition-colors">
                                    <span class="font-bold text-emerald-600">Klik untuk mengganti gambar</span> (Opsional)
                                </p>
                                <p class="text-[11px] font-bold text-slate-400 mt-1">Format: JPG, JPEG, PNG (Maks. 2MB)</p>
                            </div>
                            <input 
                                type="file" 
                                name="gambar" 
                                id="gambar" 
                                accept="image/*" 
                                class="hidden" 
                                onchange="previewImage(event)"
                            >
                        </label>
                    </div>

                    @error('gambar')
                        <p class="text-xs text-rose-600 font-medium mt-1 flex items-center gap-1">
                            ⚠️ {{ $message }}
                        </p>
                    @enderror
                </div>

                <x-textarea 
                    label="Isi Konten Berita" 
                    name="isi" 
                    rows="10" 
                    required
                >{{ old('isi', $berita->isi) }}</x-textarea>

                <div class="pt-6 border-t border-slate-100 flex justify-end items-center gap-3">
                    <a href="{{ route('admin.berita') }}" class="px-6 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold transition-all duration-200 text-sm">
                        Batalkan
                    </a>
                    <button type="submit" class="px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-md shadow-emerald-600/20 hover:shadow-none transition-all duration-200 text-sm flex items-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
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
            placeholder.classList.add('hidden');
            wrapper.classList.add('border-emerald-400');
            wrapper.classList.remove('border-slate-300');
        }
        
        if(file) {
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection