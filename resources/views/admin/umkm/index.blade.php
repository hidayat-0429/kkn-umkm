@extends('layouts.admin')
@section('title', 'Manajemen UMKM - Desa Tutur')

@section('content')

<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- 1. NOTIFIKASI SUKSES (Menggunakan x-alert) --}}
    @if(session('success'))
        <x-alert type="success" dismissible class="mb-8">
            <p class="font-bold">Berhasil!</p>
            <p class="text-sm">{{ session('success') }}</p>
        </x-alert>
    @endif

    {{-- 2. BANNER UTAMA --}}
    <div class="relative bg-slate-950 rounded-3xl p-6 sm:p-10 text-white shadow-xl mb-10 overflow-hidden border border-slate-900">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.15),transparent_50%)]"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-emerald-800/10 rounded-full blur-[80px]"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
            <div class="max-w-2xl space-y-4">
                <span class="inline-flex items-center gap-1.5 bg-emerald-800/10 border border-emerald-800/20 text-emerald-400 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                    Modul Admin
                </span>
                <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Kelola Direktori UMKM</h1>
                <p class="text-slate-400 text-sm sm:text-base leading-relaxed">
                    Pantau, tambahkan, perbarui, dan hapus data direktori UMKM desa dengan mudah untuk memastikan informasi warga selalu akurat dan terpusat.
                </p>
            </div>

            {{-- Tombol Tambah Menggunakan x-button --}}
            <div class="shrink-0">
                <x-button :href="route('admin.umkm.create')" variant="primary" size="lg">
                    <x-slot:icon>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                    </x-slot:icon>
                    Tambah UMKM Baru
                </x-button>
            </div>
        </div>
    </div>

    {{-- 3. STATISTIK RINGKASAN --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-xl transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-800 rounded-xl flex items-center justify-center group-hover:bg-emerald-800 group-hover:text-white transition-all duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Total UMKM</p>
                    <h3 class="text-2xl font-black text-slate-800 mt-0.5 tracking-tight">{{ $umkms->total() }}</h3>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-xl transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-slate-100 text-slate-600 rounded-xl flex items-center justify-center group-hover:bg-slate-800 group-hover:text-white transition-all duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Hak Akses</p>
                    <h3 class="text-xl font-black text-slate-800 mt-0.5 tracking-tight">Administrator</h3>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between group hover:shadow-xl transition-all duration-300">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-800 rounded-xl flex items-center justify-center group-hover:bg-emerald-800 group-hover:text-white transition-all duration-300 shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Status Web</p>
                    <h3 class="text-xl font-black text-emerald-800 mt-0.5 tracking-tight">Aktif & Stabil</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- 4. JUDUL DAFTAR --}}
    <div class="flex items-center gap-2.5 mb-6">
        <div class="w-1 h-6 bg-emerald-800 rounded-full"></div>
        <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Daftar Direktori UMKM Desa</h2>
    </div>

    {{-- 5. GRID CARD UMKM (Looping dengan x-card) --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-8">
        
        @forelse($umkms as $umkm)
            <x-card 
                :image="$umkm->foto ? asset('storage/' . $umkm->foto) : asset('images/no-image.png')"
                :imageAlt="$umkm->nama_umkm"
                :category="$umkm->kategori"
                categoryColor="emerald"
                :title="$umkm->nama_umkm"
                :description="$umkm->deskripsi"
                :hoverable="true"
            >
                {{-- Badge indikator kelengkapan data --}}
                @if($umkm->sosmed_link || $umkm->whatsapp)
                <div class="flex flex-wrap gap-1.5 mb-4">
                    @if($umkm->whatsapp)
                        <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-800 border border-emerald-100 text-[10px] font-black px-2 py-0.5 rounded-md uppercase tracking-wide">
                            📱 WA
                        </span>
                    @endif
                    @if($umkm->sosmed_link)
                        <span class="inline-flex items-center gap-1 bg-purple-50 text-purple-600 border border-purple-100 text-[10px] font-black px-2 py-0.5 rounded-md uppercase tracking-wide">
                            🔗 Sosmed
                        </span>
                    @endif
                </div>
                @endif

                {{-- Bagian Tombol Aksi (Otomatis masuk ke slot footer x-card) --}}
                <div class="grid grid-cols-2 gap-3 w-full">
                    {{-- Tombol Edit --}}
                    <x-button :href="route('admin.umkm.edit', $umkm->id)" variant="secondary" size="sm" class="w-full">
                        <x-slot:icon>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </x-slot:icon>
                        Edit
                    </x-button>

                    {{-- Form & Tombol Hapus --}}
                    <form 
                        method="POST" 
                        action="{{ route('admin.umkm.destroy', $umkm->id) }}" 
                        class="w-full"
                        onsubmit="return confirm('Yakin ingin menghapus UMKM {{ $umkm->nama_umkm }}? Data yang dihapus tidak dapat dikembalikan.')"
                    >
                        @csrf
                        @method('DELETE')
                        <x-button type="submit" variant="danger" size="sm" class="w-full">
                            <x-slot:icon>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </x-slot:icon>
                            Hapus
                        </x-button>
                    </form>
                </div>
            </x-card>

        @empty
            {{-- TAMPILAN JIKA DATA KOSONG --}}
            <div class="col-span-full">
                <div class="bg-white border border-slate-100 rounded-3xl shadow-sm p-12 md:p-20 text-center flex flex-col items-center justify-center">
                    <div class="w-20 h-20 bg-emerald-50 text-emerald-800 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2 2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-black text-slate-800 tracking-tight">Belum Ada Data UMKM</h2>
                    <p class="mt-3 text-slate-500 text-sm max-w-md mx-auto leading-relaxed">
                        Direktori masih kosong. Tambahkan data UMKM warga pertama kali untuk memulai langkah digitalisasi promosi ekonomi desa.
                    </p>
                    
                    <x-button :href="route('admin.umkm.create')" variant="primary" size="md" class="mt-8">
                        <x-slot:icon>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                        </x-slot:icon>
                        Tambah UMKM Perdana
                    </x-button>
                </div>
            </div>
        @endforelse

    </div>

    {{-- Pagination --}}
    @if($umkms->hasPages())
        <div class="mt-10 flex justify-center">
            <div class="bg-white px-4 py-2 rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                {{ $umkms->links() }}
            </div>
        </div>
    @endif

</div>

@endsection


