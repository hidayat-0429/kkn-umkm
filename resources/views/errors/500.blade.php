@extends('layouts.app')

@section('title', '500 - Terjadi Kesalahan | Desa Tutur')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4">
    <div class="text-center">
        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-amber-50 text-amber-500 mb-8">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <h1 class="text-6xl font-black text-slate-900 mb-4 tracking-tight">500</h1>
        <h2 class="text-2xl font-bold text-slate-800 mb-4">Terjadi Kesalahan Server</h2>
        <p class="text-slate-500 mb-8 max-w-md mx-auto">Sistem kami sedang mengalami gangguan sementara. Silakan coba muat ulang halaman ini beberapa saat lagi.</p>
        <div class="flex items-center justify-center gap-4">
            <button onclick="window.location.reload()" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-8 rounded-full shadow-lg shadow-amber-500/30 transition-all duration-300 hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                Muat Ulang
            </button>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-3 px-8 rounded-full transition-all duration-300 hover:-translate-y-0.5">
                Ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection


