@extends('layouts.admin')
@section('title', 'Panel Admin - Pengaduan Warga')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <!-- Header Section (Premium Dark Mode Style) -->
    <div class="relative bg-slate-950 rounded-[32px] p-6 sm:p-10 text-white shadow-xl mb-8 overflow-hidden border border-slate-900 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.15),transparent_50%)]"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-emerald-800/10 rounded-full blur-[80px]"></div>

        <div class="relative z-10 space-y-4">
            <span class="inline-flex items-center gap-1.5 bg-emerald-800/10 border border-emerald-800/20 text-emerald-400 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                Layanan Masyarakat
            </span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Pengaduan Warga</h1>
            <p class="text-slate-400 text-sm sm:text-base leading-relaxed max-w-xl opacity-90">
                Pantau, proses, dan selesaikan semua aspirasi serta keluhan dari warga desa secara terpadu.
            </p>
        </div>

        <div class="relative z-10 shrink-0 self-start md:self-center">
            <div class="inline-flex items-center gap-4 bg-slate-900/50 border border-slate-800 p-4 rounded-2xl backdrop-blur-sm shadow-inner">
                <div class="w-12 h-12 rounded-xl bg-emerald-800/20 border border-emerald-800/30 flex items-center justify-center text-2xl shadow-sm">
                    📋
                </div>
                <div class="flex flex-col pr-2">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Total Pengaduan</span>
                    <span class="text-xl font-black text-white leading-none">
                        {{ $laporans->total() }} <span class="text-sm font-medium text-slate-400 ml-1">Laporan</span>
                    </span>
                </div>
            </div>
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
                        <th class="p-6 w-56">Warga / Kontak</th>
                        <th class="p-6">Isi Laporan / Keluhan</th>
                        <th class="p-6 w-36 text-center">Status</th>
                        <th class="p-6 w-48 text-center">Tindakan Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm text-slate-600">
                    @forelse($laporans as $laporan)
                        <tr class="hover:bg-slate-50/80 transition-colors duration-200 group">
                            
                            <td class="p-6 align-top">
                                <p class="font-extrabold text-slate-800 text-base mb-1">{{ $laporan->nama }}</p>
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-400 mb-3">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $laporan->created_at->diffForHumans() }}
                                </span>
                                <div>
                                    <a href="https://wa.me/{{ str_starts_with($laporan->nomor_hp, '0') ? '62'.substr($laporan->nomor_hp, 1) : $laporan->nomor_hp }}" 
                                       target="_blank" 
                                       class="inline-flex items-center gap-1.5 px-3 py-2 bg-emerald-50 hover:bg-emerald-800 text-emerald-800 hover:text-white rounded-xl text-xs font-bold transition-all duration-300 w-fit"
                                       title="Chat via WhatsApp"
                                    >
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                        </svg>
                                        Hubungi WA
                                    </a>
                                </div>
                            </td>

                            <td class="p-6 align-top max-w-[400px]">
                                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 group-hover:bg-white group-hover:shadow-sm transition-all duration-200">
                                    <p class="leading-relaxed whitespace-pre-line text-slate-700 text-sm font-medium">
                                        {{ $laporan->isi_laporan }}
                                    </p>
                                </div>
                            </td>

                            <td class="p-6 align-top text-center">
                                @if($laporan->status == 'Pending')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/60 uppercase tracking-wide">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Pending
                                    </span>
                                @elseif($laporan->status == 'Diproses')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/60 uppercase tracking-wide">
                                        <svg class="w-3.5 h-3.5 animate-spin text-emerald-500" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        Diproses
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200/60 uppercase tracking-wide">
                                        <svg class="w-3.5 h-3.5 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Selesai
                                    </span>
                                @endif
                            </td>

                            <td class="p-6 align-top text-center">
                                <div class="flex flex-col gap-2">
                                    @if($laporan->status == 'Pending')
                                        <form action="{{ route('admin.pengaduan.status', [$laporan->id, 'Diproses']) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="w-full bg-emerald-50 hover:bg-emerald-800 text-emerald-800 hover:text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-all duration-300 shadow-sm">
                                                Proses Laporan
                                            </button>
                                        </form>
                                    @endif

                                    @if($laporan->status == 'Diproses' || $laporan->status == 'Pending')
                                        <form action="{{ route('admin.pengaduan.status', [$laporan->id, 'Selesai']) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="w-full bg-emerald-50 hover:bg-emerald-800 text-emerald-800 hover:text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-all duration-300 shadow-sm">
                                                Tandai Selesai
                                            </button>
                                        </form>
                                    @endif

                                    @if($laporan->status == 'Selesai')
                                        <div class="px-4 py-2.5 bg-slate-50 rounded-xl border border-slate-100">
                                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wide">Tuntas</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-12 text-center">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-slate-50 text-slate-300 rounded-full mb-4">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                </div>
                                <h3 class="text-base font-extrabold text-slate-700 mb-1">Belum Ada Pengaduan</h3>
                                <p class="text-sm font-medium text-slate-500">Belum ada aspirasi atau laporan terbaru dari warga desa.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($laporans->hasPages())
        <div class="mt-8 flex justify-center">
            <div class="bg-white px-4 py-2 rounded-2xl shadow-sm border border-slate-100">
                {{ $laporans->links() }}
            </div>
        </div>
    @endif

</div>
@endsection



