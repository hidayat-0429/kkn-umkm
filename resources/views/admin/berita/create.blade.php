@extends('layouts.app')

@section('title', 'Tulis Berita Baru - Admin Panel')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="max-w-3xl mx-auto">

        <div class="mb-6">
            <a href="{{ route('admin.berita') }}" class="text-sm font-semibold text-slate-500 hover:text-green-600 transition flex items-center gap-2">
                <span>←</span> Kembali ke Dashboard Berita
            </a>
        </div>

        <div class="bg-white rounded-[28px] shadow-xl border border-slate-100 p-6 sm:p-10">
            <div class="mb-8 border-b border-slate-100 pb-5">
                <h1 class="text-2xl font-bold text-slate-800">Tulis Berita Desa Baru</h1>
                <p class="text-slate-400 text-sm mt-1">Publikasikan informasi atau agenda kegiatan desa terbaru.</p>
            </div>

            <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label for="judul" class="block text-sm font-semibold text-slate-700 mb-2">Judul Berita</label>
                    <input 
                        type="text" 
                        name="judul" 
                        id="judul" 
                        value="{{ old('judul') }}"
                        placeholder="Contoh: Kerja Bakti Massal Menyambut HUT RI ke-81"
                        class="w-full px-4 py-3 rounded-xl border @error('judul') border-rose-500 focus:ring-rose-500 @else border-slate-200 focus:ring-green-500 focus:border-green-500 @enderror text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition text-sm"
                    >
                    @error('judul')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">⚠️ {{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="gambar" class="block text-sm font-semibold text-slate-700 mb-2">Foto / Gambar Pendukung</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-xl hover:border-green-400 transition cursor-pointer relative bg-slate-50/50">
                        <div class="space-y-1 text-center">
                            <span class="text-3xl inline-block mb-2">📸</span>
                            <div class="flex text-sm text-slate-600">
                                <label for="gambar" class="relative cursor-pointer font-semibold text-green-600 hover:text-green-700 focus-within:outline-none">
                                    <span>Pilih file gambar</span>
                                    <input 
                                        type="file" 
                                        name="gambar" 
                                        id="gambar" 
                                        accept="image/*"
                                        class="sr-only"
                                        onchange="previewImage(event)"
                                    >
                                </label>
                            </div>
                            <p class="text-xs text-slate-400">Format JPG, JPEG, PNG (Maks. 2MB)</p>
                        </div>
                    </div>
                    
                    <div id="wrapper-preview" class="hidden mt-4 p-3 bg-slate-50 rounded-xl border border-slate-200 w-44">
                        <img id="output-image" class="w-full h-28 object-cover rounded-lg shadow-sm">
                        <p class="text-[11px] text-slate-400 text-center mt-1.5 truncate" id="nama-file"></p>
                    </div>

                    @error('gambar')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">⚠️ {{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="isi" class="block text-sm font-semibold text-slate-700 mb-2">Isi Konten Berita</label>
                    <textarea 
                        name="isi" 
                        id="isi" 
                        rows="10" 
                        placeholder="Tuliskan detail berita atau kronologi kegiatan desa secara lengkap di sini..."
                        class="w-full px-4 py-3 rounded-xl border @error('isi') border-rose-500 focus:ring-rose-500 @else border-slate-200 focus:ring-green-500 focus:border-green-500 @enderror text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 transition text-sm leading-relaxed"
                    >{{ old('isi') }}</textarea>
                    @error('isi')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">⚠️ {{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                    <a 
                        href="{{ route('admin.berita') }}" 
                        class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold px-5 py-3 rounded-xl transition text-sm"
                    >
                        Batalkan
                    </a>
                    <button 
                        type="submit" 
                        class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-xl shadow-md shadow-green-100 hover:shadow-none transition text-sm"
                    >
                        🚀 Terbitkan Berita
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
            var wrapper = document.getElementById('wrapper-preview');
            var labelNama = document.getElementById('nama-file');
            
            output.src = reader.result;
            labelNama.innerText = file.name;
            wrapper.classList.remove('hidden');
        }
        
        if(file) {
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection