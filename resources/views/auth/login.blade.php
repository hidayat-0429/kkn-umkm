@extends('layouts.guest')

@section('title', 'Login Admin')

@section('content')

<div class="text-center mb-8">

    <!-- Ikon disamakan dengan Logo Navbar di layouts.app -->
    <div class="w-20 h-20 mx-auto rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 flex items-center justify-center text-white shadow-lg shadow-emerald-600/30 mb-6">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
        </svg>
    </div>

    <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">
        Login Admin
    </h1>

    <p class="text-slate-500 mt-2 font-medium text-sm">
        Digitalisasi UMKM Desa Pakukerto
    </p>

</div>

<x-auth-session-status class="mb-4" :status="session('status')" />

<form method="POST" action="{{ route('login') }}" class="space-y-6">

    @csrf

    <!-- Kolom Input Email -->
    <div>
        <label for="email" class="block mb-2 text-sm font-semibold text-slate-700">
            Email
        </label>
        <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            autofocus
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200"
            placeholder="admin@desapakukerto.go.id"
        >
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <!-- Kolom Input Password -->
    <div>
        <label for="password" class="block mb-2 text-sm font-semibold text-slate-700">
            Password
        </label>
        <input
            id="password"
            type="password"
            name="password"
            required
            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-200"
            placeholder="••••••••"
        >
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <!-- Checkbox Ingat Saya -->
    <div class="flex items-center justify-between">
        <label class="flex items-center gap-2 text-sm font-medium text-slate-600 cursor-pointer">
            <input
                type="checkbox"
                name="remember"
                class="rounded border-slate-300 text-emerald-600 shadow-sm focus:ring-emerald-500 focus:ring-offset-0 transition-colors"
            >
            Ingat Saya
        </label>
    </div>

    <!-- Tombol Eksekusi -->
    <button
        type="submit"
        class="w-full bg-gradient-to-r from-emerald-600 to-teal-500 text-white py-3.5 rounded-xl font-bold tracking-wide shadow-lg shadow-emerald-600/20 hover:shadow-xl hover:shadow-emerald-600/30 hover:-translate-y-0.5 transition-all duration-300"
    >
        Masuk ke Dashboard
    </button>

</form>

@endsection