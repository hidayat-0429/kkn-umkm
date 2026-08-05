@extends('layouts.admin')
@section('title', 'Edit Perangkat Desa - Admin')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-8">
        <a href="{{ route('admin.aparatur') }}" class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 font-semibold py-2.5 px-5 rounded-xl border border-slate-200 shadow-sm transition-all duration-200 group text-sm">
            <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Perangkat Desa
        </a>
    </div>

    {{-- HEADER BANNER --}}
    <div class="relative bg-slate-950 rounded-[32px] p-6 sm:p-10 text-white shadow-xl mb-8 overflow-hidden border border-slate-900">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(245,158,11,0.12),transparent_50%)]"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-emerald-600/10 rounded-full blur-[80px]"></div>
        <div class="relative z-10 space-y-4">
            <span class="inline-flex items-center gap-1.5 bg-emerald-600/10 border border-emerald-600/20 text-emerald-400 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                Mode Edit
            </span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Edit Perangkat Desa</h1>
            <p class="text-slate-400 text-sm sm:text-base leading-relaxed max-w-xl opacity-90">
                Perbarui data <span class="text-white font-bold">{{ $aparatur->nama }}</span> sesuai informasi terbaru.
            </p>
        </div>
    </div>

    @if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-5 rounded-2xl mb-8 shadow-sm">
        <p class="font-bold mb-2 text-sm">Terdapat kesalahan pengisian form:</p>
        <ul class="space-y-1 text-xs list-disc list-inside opacity-90">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 p-6 sm:p-10">
        <form action="{{ route('admin.aparatur.update', $aparatur->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama', $aparatur->nama) }}" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all"
                        placeholder="Misal: H. Sudirman, S.Sos">
                </div>

                <div>
                    <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Jabatan <span class="text-red-500">*</span></label>
                    <input type="text" name="jabatan" value="{{ old('jabatan', $aparatur->jabatan) }}" required
                        class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all"
                        placeholder="Misal: Kepala Desa">
                </div>
            </div>

            <div>
                <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Level Posisi <span class="text-red-500">*</span></label>
                <select name="level" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                    <option value="1" {{ old('level', $aparatur->level) == 1 ? 'selected' : '' }}>Level 1 — Kepala Desa (paling atas, paling besar)</option>
                    <option value="2" {{ old('level', $aparatur->level) == 2 ? 'selected' : '' }}>Level 2 — Sekretaris / Bendahara (lapis tengah)</option>
                    <option value="3" {{ old('level', $aparatur->level) == 3 ? 'selected' : '' }}>Level 3 — Kaur / Kasi / Staf (lapis bawah)</option>
                </select>
                <p class="text-xs text-slate-400 mt-2">Level menentukan posisi di bagan Struktur Organisasi pada halaman publik.</p>
            </div>

            <div>
                <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Foto Wajah <span class="text-slate-400 font-medium normal-case">(opsional — kosongkan jika tidak ingin mengubah)</span></label>
                <div class="border-2 border-dashed border-slate-200 rounded-2xl p-6 text-center hover:border-emerald-400 transition-colors">
                    <input type="file" name="foto" id="foto" accept="image/*" class="hidden" onchange="previewFoto(this)">
                    <label for="foto" class="cursor-pointer flex flex-col items-center gap-3">
                        @if($aparatur->foto)
                        <div id="foto-preview-wrap">
                            <img id="foto-preview" src="{{ asset('storage/' . $aparatur->foto) }}" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-lg mx-auto">
                        </div>
                        <div id="foto-placeholder" class="hidden flex flex-col items-center gap-2">
                        @else
                        <div id="foto-preview-wrap" class="hidden">
                            <img id="foto-preview" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-lg mx-auto">
                        </div>
                        <div id="foto-placeholder" class="flex flex-col items-center gap-2">
                        @endif
                            <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <p class="text-sm font-bold text-slate-600">Klik untuk upload foto baru</p>
                            <p class="text-xs text-slate-400">PNG, JPG, JPEG maks. 2MB</p>
                        </div>
                        <p class="text-xs text-emerald-800 font-bold mt-1">Klik foto untuk menggantinya</p>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-4">
                <a href="{{ route('admin.aparatur') }}" class="text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors">Batal</a>
                <button type="submit" class="inline-flex items-center gap-2 bg-emerald-800 hover:bg-emerald-800 text-white font-bold py-3.5 px-8 rounded-2xl transition-all shadow-lg shadow-emerald-800/20 hover:-translate-y-0.5 active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewFoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('foto-preview').src = e.target.result;
            document.getElementById('foto-preview-wrap').classList.remove('hidden');
            document.getElementById('foto-placeholder').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection



