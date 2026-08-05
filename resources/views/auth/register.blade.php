@extends('layouts.guest')

@section('title', 'Pendaftaran Akun')

@section('content')

<div class="text-center mb-8">

    <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-100 flex items-center justify-center text-emerald-800 mb-6 border border-emerald-200">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
        </svg>
    </div>

    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
        Daftar Akun
    </h1>

    <p class="text-slate-500 mt-2 font-medium text-sm">
        Bergabung dengan portal digital Desa Tutur
    </p>

</div>

<form method="POST" action="{{ route('register') }}" class="space-y-5">
    @csrf

    <!-- Name -->
    <div>
        <label for="name" class="block mb-2 text-sm font-semibold text-slate-700">Nama Lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 transition-all duration-200"
            placeholder="John Doe"
        >
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <!-- Email Address -->
    <div>
        <label for="email" class="block mb-2 text-sm font-semibold text-slate-700">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 transition-all duration-200"
            placeholder="nama@email.com"
        >
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <!-- Password -->
    <div>
        <label for="password" class="block mb-2 text-sm font-semibold text-slate-700">Password</label>
        <input id="password" type="password" name="password" required autocomplete="new-password"
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 transition-all duration-200"
            placeholder="••••••••"
        >
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <!-- Confirm Password -->
    <div>
        <label for="password_confirmation" class="block mb-2 text-sm font-semibold text-slate-700">Konfirmasi Password</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 transition-all duration-200"
            placeholder="••••••••"
        >
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
    </div>

    <div class="pt-2">
        <button type="submit" class="w-full bg-emerald-800 hover:bg-emerald-700 text-white py-3.5 rounded-xl font-bold tracking-wide shadow-lg shadow-emerald-800/20 hover:shadow-xl hover:shadow-emerald-800/30 hover:-translate-y-0.5 transition-all duration-300">
            Daftar Sekarang
        </button>
    </div>

    <p class="text-center text-sm font-medium text-slate-600 mt-6">
        Sudah punya akun? 
        <a href="{{ route('login') }}" class="text-emerald-700 hover:text-emerald-800 font-bold transition-colors">Masuk di sini</a>
    </p>
</form>

@endsection



