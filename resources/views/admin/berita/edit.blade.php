@extends('layouts.app')

@section('title', 'Edit Berita - Admin Panel')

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
                <h1 class="text-2xl font-bold text-slate-800">Perbarui Berita Desa</h1>
                <p class="text-slate-400 text-sm mt-1">Lakukan perubahan informasi atau detail berita yang diperlukan.</p>
            </div>

            <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="judul" class="block text-sm font-semibold text-slate-700 mb-2">Judul Berita</label>
                    <input 
                        type="text" 
                        name="judul" 
                        id="judul" 
                        value="{{ old('judul', $berita->judul) }}"
                        class="w-full px-4 py-3 rounded-xl border @error('judul') border-rose-500 focus:ring-rose-500 @else border-slate-200 focus:ring-green-500 focus:border-green-500 @enderror text-slate-800 focus:outline-none focus:ring-2 transition text-sm"
                    >
                    @error('judul')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">⚠️ {{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Gambar Berita</label>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center p-4 bg-slate-50 rounded-2xl border border-slate-100 mb-4">
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Gambar Saat Ini:</p>
                            @if($berita->gambar)
                                <img src="{{ asset('storage/' . $berita->gambar) }}" class="w-full h-32 object-cover rounded-xl shadow-sm border border-slate-200">
                            @else
                                <div class="w-full h-32 bg-slate-200 rounded-xl flex items-center justify-center text-3xl select-none">📭</div>
                            @endif
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Preview Gambar Baru:</p>
                            <div id="wrapper-preview" class="w-full h-32 bg-slate-200 rounded-xl flex items-center justify-center border-2 border-dashed border-slate-300 overflow-hidden">
                                <img id="output-image" class="hidden w-full h-full object-cover">
                                <span id="placeholder-text" class="text-xs text-slate-400 text-center px-4">Pilih file di bawah untuk melihat preview</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-center w-full">
                        <label for="gambar" class="flex flex-col items-center justify-center w-full h-20 border-2 border-slate-200 border-dashed rounded-xl cursor-pointer bg-white hover:bg-slate-50 hover:border-green-400 transition">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <p class="text-sm text-slate-600"><span class="font-semibold text-green-600">Klik untuk mengganti gambar</span> atau biarkan kosong jika tidak ingin diubah</p>
                                <p class="text-xs text-slate-400 mt-1">Format: JPG, JPEG, PNG (Maks. 2MB)</p>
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
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">⚠️ {{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="isi" class="block text-sm font-semibold text-slate-700 mb-2">Isi Konten Berita</label>
                    <textarea 
                        name="isi" 
                        id="isi" 
                        rows="12" 
                        class="w-full px-4 py-3 rounded-xl border @error('isi') border-rose-500 focus:ring-rose-500 @else border-slate-200 focus:ring-green-500 focus:border-green-500 @enderror text-slate-800 focus:outline-none focus:ring-2 transition text-sm leading-relaxed"
                    >{{ old('isi', $berita->isi) }}</textarea>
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
                        class="bg-amber-500 hover:bg-amber-600 text-white font-semibold px-6 py-3 rounded-xl shadow-md shadow-amber-100 hover:shadow-none transition text-sm"
                    >
                        💾 Simpan Perubahan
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
            
            output.src = reader.result;
            output.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
        
        if(file) {
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection