@extends('layouts.admin')
@section('title', 'Manajemen Berita - Admin Panel')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="relative bg-slate-950 rounded-[32px] p-6 sm:p-10 text-white shadow-xl mb-8 overflow-hidden border border-slate-900 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.15),transparent_50%)]"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-emerald-800/10 rounded-full blur-[80px]"></div>

        <div class="relative z-10 space-y-4">
            <span class="inline-flex items-center gap-1.5 bg-emerald-800/10 border border-emerald-800/20 text-emerald-400 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                Pusat Informasi Desa
            </span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Manajemen Berita</h1>
            <p class="text-slate-400 text-sm sm:text-base leading-relaxed max-w-xl opacity-90">
                Kelola seluruh publikasi berita, pengumuman, dan agenda kegiatan Desa Tutur secara terpusat.
            </p>
        </div>

        <div class="relative z-10 shrink-0 self-start md:self-center">
            <a href="{{ route('admin.berita.create') }}" class="inline-flex items-center gap-2 bg-emerald-800 hover:bg-emerald-800 text-white font-bold py-3.5 px-6 rounded-xl shadow-lg shadow-emerald-900/20 hover:shadow-emerald-900/40 hover:-translate-y-0.5 transition-all duration-200 text-sm border border-emerald-800/50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tulis Berita Baru
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl mb-8 shadow-sm flex items-center gap-3">
            <span class="text-xl">✅</span>
            <p class="font-bold text-sm">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-slate-500 text-xs uppercase tracking-wider font-bold">
                        <th class="p-6 w-20 text-center">No</th>
                        <th class="p-6 w-32">Sampul</th>
                        <th class="p-6">Judul Berita</th>
                        <th class="p-6 w-48">Tanggal Rilis</th>
                        <th class="p-6 w-40 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 text-sm">
                    @forelse($berita as $index => $b)
                        <tr class="hover:bg-slate-50/80 transition-colors duration-200 group">
                            <td class="p-6 text-center font-bold text-slate-400">
                                {{ $berita->firstItem() + $index }}
                            </td>
                            
                            <td class="p-6">
                                <div class="w-20 h-16 rounded-xl overflow-hidden shadow-sm border border-slate-200 bg-slate-100">
                                    @if($b->foto)
                                        <img 
                                            src="{{ asset('storage/' . $b->foto) }}" 
                                            alt="Thumbnail" 
                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                        >
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-2xl opacity-50">
                                            📰
                                        </div>
                                    @endif
                                </div>
                            </td>
                            
                            <td class="p-6 font-extrabold text-slate-800 text-base max-w-xs md:max-w-md">
                                <div class="truncate" title="{{ $b->judul }}">
                                    {{ $b->judul }}
                                </div>
                            </td>
                            
                            <td class="p-6">
                                <span class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-600 px-3 py-1.5 rounded-lg text-xs font-bold border border-slate-200">
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $b->created_at->format('d M Y, H:i') }}
                                </span>
                            </td>
                            
                            <td class="p-6">
                                <div class="flex items-center justify-center gap-2">
                                    <a 
                                        href="{{ route('admin.berita.edit', $b->id) }}" 
                                        class="inline-flex items-center justify-center w-10 h-10 bg-emerald-50 hover:bg-emerald-600 text-emerald-800 hover:text-white rounded-xl transition-all duration-300 shadow-sm"
                                        title="Edit Berita"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </a>

                                    <form 
                                        action="{{ route('admin.berita.destroy', $b->id) }}" 
                                        method="POST" 
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini secara permanen?')"
                                        class="inline"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            type="submit" 
                                            class="inline-flex items-center justify-center w-10 h-10 bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white rounded-xl transition-all duration-300 shadow-sm cursor-pointer"
                                            title="Hapus Berita"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-50 text-slate-300 rounded-full mb-4">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H15" />
                                    </svg>
                                </div>
                                <h3 class="text-base font-extrabold text-slate-700 mb-1">Belum Ada Berita</h3>
                                <p class="text-sm font-medium text-slate-500">Mulai informasikan kegiatan desa dengan menambahkan berita pertama.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($berita->hasPages())
        <div class="mt-8 flex justify-center">
            <div class="bg-white px-4 py-2 rounded-2xl shadow-sm border border-slate-100">
                {{ $berita->links() }}
            </div>
        </div>
    @endif

</div>
@endsection


