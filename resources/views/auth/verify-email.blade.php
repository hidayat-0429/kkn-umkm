@extends('layouts.guest')

@section('title', 'Verifikasi Email')

@section('content')

<div class="text-center mb-8">

    <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-600 mb-6 border border-emerald-200">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
    </div>

    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
        Verifikasi Email
    </h1>

    <p class="text-slate-500 mt-2 font-medium text-sm leading-relaxed">
        Terima kasih telah mendaftar! Sebelum memulai, mohon verifikasi alamat email Anda dengan mengeklik tautan yang baru saja kami kirim. Jika Anda tidak menerimanya, kami akan mengirimkan ulang.
    </p>

</div>

@if (session('status') == 'verification-link-sent')
    <div class="mb-6 font-medium text-sm text-emerald-700 bg-emerald-50 border border-emerald-200 p-4 rounded-xl text-center">
        Tautan verifikasi baru telah dikirimkan ke alamat email yang Anda berikan saat pendaftaran.
    </div>
@endif

<div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
    <form method="POST" action="{{ route('verification.send') }}" class="w-full sm:w-auto">
        @csrf
        <button type="submit" class="w-full sm:w-auto bg-emerald-800 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-bold tracking-wide shadow-lg shadow-emerald-800/20 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
            Kirim Ulang Tautan
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
        @csrf
        <button type="submit" class="w-full sm:w-auto px-6 py-3 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 font-semibold transition-colors">
            Log Out
        </button>
    </form>
</div>

@endsection



