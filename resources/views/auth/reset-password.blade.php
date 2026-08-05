@extends('layouts.guest')

@section('title', 'Buat Password Baru')

@section('content')

<div class="text-center mb-8">

    <div class="w-16 h-16 mx-auto rounded-2xl bg-emerald-50 flex items-center justify-center text-emerald-800 mb-6 border border-emerald-200">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
    </div>

    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
        Buat Password Baru
    </h1>

    <p class="text-slate-500 mt-2 font-medium text-sm">
        Silakan masukkan password baru untuk akun Anda.
    </p>

</div>

<form method="POST" action="{{ route('password.store') }}" class="space-y-5">
    @csrf

    <!-- Password Reset Token -->
    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <!-- Email Address -->
    <div>
        <label for="email" class="block mb-2 text-sm font-semibold text-slate-700">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600 transition-all duration-200"
            placeholder="admin@desatutur.go.id"
        >
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <!-- Password -->
    <div>
        <label for="password" class="block mb-2 text-sm font-semibold text-slate-700">Password Baru</label>
        <input id="password" type="password" name="password" required autocomplete="new-password"
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600 transition-all duration-200"
            placeholder="••••••••"
        >
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <!-- Confirm Password -->
    <div>
        <label for="password_confirmation" class="block mb-2 text-sm font-semibold text-slate-700">Konfirmasi Password Baru</label>
        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-600/20 focus:border-emerald-600 transition-all duration-200"
            placeholder="••••••••"
        >
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
    </div>

    <div class="pt-2">
        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white py-3.5 rounded-xl font-bold tracking-wide shadow-lg shadow-slate-900/20 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
            Simpan Password Baru
        </button>
    </div>
</form>

@endsection


