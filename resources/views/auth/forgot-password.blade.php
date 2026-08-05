@extends('layouts.guest')

@section('title', 'Lupa Password')

@section('content')

<div class="text-center mb-8">

    <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-800 mb-6 border border-emerald-200">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
        </svg>
    </div>

    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
        Lupa Password?
    </h1>

    <p class="text-slate-500 mt-2 font-medium text-sm">
        Tidak masalah. Masukkan email Anda dan kami akan mengirimkan tautan untuk mereset password.
    </p>

</div>

<x-auth-session-status class="mb-4" :status="session('status')" />

<form method="POST" action="{{ route('password.email') }}" class="space-y-6">
    @csrf

    <!-- Email Address -->
    <div>
        <label for="email" class="block mb-2 text-sm font-semibold text-slate-700">Email yang terdaftar</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600 transition-all duration-200"
            placeholder="admin@desatutur.go.id"
        >
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div class="pt-2">
        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white py-3.5 rounded-xl font-bold tracking-wide shadow-lg shadow-slate-900/20 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
            Kirim Tautan Reset
        </button>
    </div>

    <p class="text-center text-sm font-medium text-slate-600 mt-6">
        Kembali ke halaman 
        <a href="{{ route('login') }}" class="text-emerald-800 hover:text-emerald-700 font-bold transition-colors">Login</a>
    </p>
</form>

@endsection


