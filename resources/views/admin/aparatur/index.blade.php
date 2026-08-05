@extends('layouts.admin')
@section('title', 'Perangkat Desa - Dashboard Admin')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- HEADER BANNER --}}
    <div class="relative bg-slate-950 rounded-[32px] p-6 sm:p-10 text-white shadow-xl mb-8 overflow-hidden border border-slate-900 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.15),transparent_50%)]"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-emerald-800/10 rounded-full blur-[80px]"></div>

        <div class="relative z-10 space-y-4">
            <span class="inline-flex items-center gap-1.5 bg-emerald-800/10 border border-emerald-800/20 text-emerald-400 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                Struktur Organisasi
            </span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Perangkat Desa</h1>
            <p class="text-slate-400 text-sm sm:text-base leading-relaxed max-w-xl opacity-90">
                Kelola data nama, jabatan, level posisi, dan foto wajah seluruh aparatur desa secara terpusat.
            </p>
        </div>

        <div class="relative z-10 shrink-0 self-start md:self-center">
            <a href="{{ route('admin.aparatur.create') }}" class="inline-flex items-center gap-2 bg-emerald-800 hover:bg-emerald-800 text-white font-bold py-3.5 px-6 rounded-xl shadow-lg shadow-emerald-900/20 hover:-translate-y-0.5 transition-all duration-200 text-sm border border-emerald-800/50">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Perangkat
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl mb-8 shadow-sm flex items-center gap-3">
        <svg class="w-5 h-5 text-emerald-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p class="font-bold text-sm">{{ session('success') }}</p>
    </div>
    @endif

    <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100 text-slate-500 text-xs uppercase tracking-wider font-bold">
                        <th class="p-6 w-24">Foto</th>
                        <th class="p-6">Nama Lengkap</th>
                        <th class="p-6">Jabatan</th>
                        <th class="p-6 w-36">Level</th>
                        <th class="p-6 w-36 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 text-sm">
                    @forelse($aparaturs as $aparatur)
                    <tr class="hover:bg-slate-50/80 transition-colors duration-200 group">
                        <td class="p-6">
                            @if($aparatur->foto)
                                <img src="{{ asset('storage/' . $aparatur->foto) }}" class="w-12 h-12 rounded-full object-cover border-2 border-slate-200 shadow-sm">
                            @else
                                <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 border-2 border-slate-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                            @endif
                        </td>
                        <td class="p-6">
                            <p class="font-bold text-slate-900">{{ $aparatur->nama }}</p>
                        </td>
                        <td class="p-6">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-100">
                                {{ $aparatur->jabatan }}
                            </span>
                        </td>
                        <td class="p-6">
                            @php
                                $levelLabels = [1 => 'Kepala Desa', 2 => 'Sekretaris/Bendahara', 3 => 'Kaur / Kasi'];
                                $levelColors = [1 => 'bg-emerald-50 text-emerald-800 border-emerald-100', 2 => 'bg-emerald-50 text-emerald-800 border-emerald-100', 3 => 'bg-slate-50 text-slate-600 border-slate-200'];
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $levelColors[$aparatur->level] ?? 'bg-slate-50 text-slate-600 border-slate-200' }}">
                                L{{ $aparatur->level }} &mdash; {{ $levelLabels[$aparatur->level] ?? '-' }}
                            </span>
                        </td>
                        <td class="p-6 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.aparatur.edit', $aparatur->id) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-emerald-50 text-emerald-800 hover:bg-emerald-600 hover:text-white transition-all duration-200 shadow-sm" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <form action="{{ route('admin.aparatur.destroy', $aparatur->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus perangkat ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-red-50 text-red-600 hover:bg-red-500 hover:text-white transition-all duration-200 shadow-sm" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-12 text-center">
                            <div class="flex flex-col items-center gap-3 text-slate-400">
                                <svg class="w-12 h-12 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <p class="text-sm font-bold">Belum ada data perangkat desa.</p>
                                <a href="{{ route('admin.aparatur.create') }}" class="text-emerald-800 font-bold text-xs hover:underline">+ Tambah sekarang</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection




