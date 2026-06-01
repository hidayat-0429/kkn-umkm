@extends('layouts.app') @section('title', 'Panel Admin - Pengaduan Warga')

@section('content')
<div class="container mx-auto px-4 py-8">
    
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">📋 Manajemen Pengaduan Warga</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau, proses, dan selesaikan semua aspirasi serta keluhan dari warga desa.</p>
        </div>
        <div class="bg-slate-100 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl border border-slate-200/60 w-fit">
            Total: {{ $laporans->total() }} Laporan
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-medium shadow-sm">
            ✨ {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-[24px] border border-slate-100 shadow-xl shadow-slate-100/40 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-100 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <th class="py-4 px-6">Warga / Kontak</th>
                        <th class="py-4 px-6">Isi Laporan / Keluhan</th>
                        <th class="py-4 px-6 text-center">Status</th>
                        <th class="py-4 px-6 text-center">Tindakan Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    @forelse($laporans as $laporan)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-5 px-6 vertical-align-top min-w-[200px]">
                                <p class="font-bold text-slate-800 text-base">{{ $laporan->nama }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $laporan->created_at->diffForHumans() }}</p>
                                <div class="mt-2">
                                    <a href="https://wa.me/{{ str_starts_with($laporan->nomor_hp, '0') ? '62'.substr($laporan->nomor_hp, 1) : $laporan->nomor_hp }}" 
                                       target="_blank" 
                                       class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 hover:text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg transition">
                                        💬 Hubungi via WA
                                    </a>
                                </div>
                            </td>

                            <td class="py-5 px-6 max-w-[400px]">
                                <p class="leading-relaxed whitespace-pre-line text-justify text-slate-700">
                                    {{ $laporan->isi_laporan }}
                                </p>
                            </td>

                            <td class="py-5 px-6 text-center whitespace-nowrap">
                                @if($laporan->status == 'Pending')
                                    <span class="inline-block px-3 py-1.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200/60 uppercase tracking-wide">🟡 Pending</span>
                                @elseif($laporan->status == 'Diproses')
                                    <span class="inline-block px-3 py-1.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200/60 uppercase tracking-wide">🔵 Diproses</span>
                                @else
                                    <span class="inline-block px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60 uppercase tracking-wide">🟢 Selesai</span>
                                @endif
                            </td>

                            <td class="py-5 px-6 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-2">
                                    @if($laporan->status == 'Pending')
                                        <form action="{{ route('admin.pengaduan.status', [$laporan->id, 'Diproses']) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-3 py-2 rounded-xl transition shadow-md shadow-blue-100">
                                                Proses Laporan
                                            </button>
                                        </form>
                                    @endif

                                    @if($laporan->status == 'Diproses' || $laporan->status == 'Pending')
                                        <form action="{{ route('admin.pengaduan.status', [$laporan->id, 'Selesai']) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-2 rounded-xl transition shadow-md shadow-emerald-100">
                                                Tandai Selesai
                                            </button>
                                        </form>
                                    @endif

                                    @if($laporan->status == 'Selesai')
                                        <span class="text-xs font-medium text-slate-400 italic">Tidak ada tindakan lanjutan</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400 italic">
                                📭 Belum ada laporan atau aspirasi yang masuk dari warga.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($laporans->hasPages())
            <div class="p-6 bg-slate-50/50 border-t border-slate-100 flex justify-center">
                {{ $laporans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection