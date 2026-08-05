@extends('layouts.guest')

@section('title', 'Konfirmasi Password')

@section('content')

<div class="text-center mb-8">

    <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-800 mb-6 border border-emerald-200">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
    </div>

    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
        Keamanan Akses
    </h1>

    <p class="text-slate-500 mt-2 font-medium text-sm leading-relaxed">
        Ini adalah area aplikasi yang aman. Harap konfirmasi password Anda sebelum melanjutkan ke langkah berikutnya.
    </p>

</div>

<form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
    @csrf

    <!-- Password -->
    <div>
        <label for="password" class="block mb-2 text-sm font-semibold text-slate-700">Password Akun</label>
        <input id="password" type="password" name="password" required autocomplete="current-password"
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600 transition-all duration-200"
            placeholder="••••••••"
        >
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <div class="pt-2">
        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white py-3.5 rounded-xl font-bold tracking-wide shadow-lg shadow-slate-900/20 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
            Konfirmasi Password
        </button>
    </div>
</form>

@endsection


