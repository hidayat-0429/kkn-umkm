@extends('layouts.admin')

@section('title', 'Profil Administrator')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="max-w-4xl mx-auto space-y-8">
        
        <div class="relative bg-slate-900 rounded-[32px] p-8 sm:p-10 text-white shadow-xl overflow-hidden border border-slate-800">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(16,185,129,0.15),transparent_50%)]"></div>
            <div class="relative z-10">
                <div class="w-16 h-16 bg-emerald-800 rounded-2xl flex items-center justify-center text-emerald-400 mb-6 border border-emerald-700 shadow-inner">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <h2 class="text-3xl font-black tracking-tight mb-2">Profil Administrator</h2>
                <p class="text-slate-400 font-medium">Kelola informasi pribadi dan keamanan akun Anda di sini.</p>
            </div>
        </div>

        <div class="space-y-6">
            <div class="p-6 sm:p-8 bg-white shadow-sm border border-slate-200/60 sm:rounded-3xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-white shadow-sm border border-slate-200/60 sm:rounded-3xl">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-6 sm:p-8 bg-rose-50 shadow-sm border border-rose-100 sm:rounded-3xl">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>

    </div>
</div>
@endsection





