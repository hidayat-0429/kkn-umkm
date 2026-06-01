@extends('layouts.app')

@section('title', 'Manajemen Berita - Admin Panel')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Manajemen Berita Desa</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola seluruh publikasi berita dan kegiatan desa di sini.</p>
        </div>
        <a 
            href="{{ route('admin.berita.create') }}" 
            class="bg-green-600 hover:bg-green-700 text-white font-semibold px-5 py-3 rounded-xl shadow-sm transition flex items-center gap-2 text-sm"
        >
            <span>➕</span> Tulis Berita Baru
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center gap-3 text-sm shadow-sm animate-fade-in">
            <span>✅</span>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-[24px] shadow-md border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-slate-600 text-sm font-semibold">
                        <th class="p-5 w-20 text-center">No</th>
                        <th class="p-5 w-32">Gambar</th>
                        <th class="p-5">Judul Berita</th>
                        <th class="p-5 w-44">Tanggal Rilis</th>
                        <th class="p-5 w-40 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 text-sm">
                    @forelse($berita as $index => $b)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-5 text-center font-medium text-slate-400">
                                {{ $berita->firstItem() + $index }}
                            </td>
                            
                            <td class="p-5">
                                @if($b->gambar)
                                    <img 
                                        src="{{ asset('storage/' . $b->gambar) }}" 
                                        alt="Thumbnail" 
                                        class="w-20 h-14 object-cover rounded-lg shadow-sm border border-slate-100"
                                    >
                                @else
                                    <div class="w-20 h-14 bg-slate-100 rounded-lg flex items-center justify-center text-xl select-none">
                                        📰
                                    </div>
                                @endif
                            </td>
                            
                            <td class="p-5 font-semibold text-slate-800 max-w-xs md:max-w-md">
                                <div class="truncate" title="{{ $b->judul }}">
                                    {{ $b->judul }}
                                </div>
                            </td>
                            
                            <td class="p-5 text-slate-500">
                                {{ $b->created_at->format('d M Y, H:i') }} WIB
                            </td>
                            
                            <td class="p-5">
                                <div class="flex items-center justify-center gap-2">
                                    <a 
                                        href="{{ route('admin.berita.edit', $b->id) }}" 
                                        class="bg-amber-50 hover:bg-amber-100 text-amber-700 font-medium px-3 py-2 rounded-lg border border-amber-200/50 transition text-xs"
                                    >
                                        Edit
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
                                            class="bg-rose-50 hover:bg-rose-100 text-rose-700 font-medium px-3 py-2 rounded-lg border border-rose-200/50 transition text-xs"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-10 text-center text-slate-400">
                                <div class="text-4xl mb-2">📭</div>
                                <p class="font-medium">Belum ada data berita di database desa.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($berita->hasPages())
        <div class="mt-8 flex justify-center">
            <div class="bg-white p-2 rounded-xl shadow-sm border border-slate-100">
                {{ $berita->links() }}
            </div>
        </div>
    @endif

</div>
@endsection