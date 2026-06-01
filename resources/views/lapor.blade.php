@extends('layouts.app')

@section('title', 'Lapor Desa - Pusat Pengaduan Warga')

@section('content')
<div class="container mx-auto px-4 py-12 max-w-2xl">
    <div class="text-center mb-10">
        <h1 class="text-3xl font-extrabold text-slate-950">📢 Layanan Aspirasi & <span class="text-emerald-600">Lapor Desa</span></h1>
        <p class="text-slate-500 mt-2 text-sm">Ada keluhan atau saran fasilitas desa? Laporkan langsung secara aman dan transparan di sini.</p>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-medium text-center shadow-sm">
            🎉 {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-[28px] p-8 border border-slate-100 shadow-xl shadow-slate-100/50">
        <form action="{{ route('lapor.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Nama Lengkap</label>
                <input type="text" name="nama" required class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Nomor HP / WhatsApp Active</label>
                <input type="number" name="nomor_hp" required placeholder="Contoh: 081234..." class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Isi Laporan / Keluhan</label>
                <textarea name="isi_laporan" rows="5" required placeholder="Tuliskan secara detail kejadian, lokasi, atau saran Anda..." class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition"></textarea>
            </div>

            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm py-4 rounded-xl shadow-lg shadow-emerald-600/10 transition duration-200">
                Kirim Laporan Resmi
            </button>
        </form>
    </div>
</div>
@endsection