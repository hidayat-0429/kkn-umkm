<nav x-data="{ open: false }" class="sticky top-0 z-50 backdrop-blur-md bg-white/85 border-b border-slate-200/60 shadow-sm">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-500 flex items-center justify-center text-white shadow-lg shadow-emerald-600/20">
                    <span class="font-bold text-lg">U</span>
                </div>
                <div>
                    <h2 class="font-bold text-slate-900 text-base">Admin UMKM</h2>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Digitalisasi Desa</p>
                </div>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center gap-6">
                <a href="/admin/umkm" class="text-sm font-semibold text-slate-600 hover:text-emerald-600 transition">Dashboard</a>
                <a href="/admin/umkm/create" class="px-5 py-2 rounded-xl bg-emerald-600 text-white text-sm font-bold shadow-md shadow-emerald-600/20 hover:bg-emerald-700 transition">
                    + Tambah UMKM
                </a>
                <div class="flex items-center gap-4 ml-4 pl-4 border-l border-slate-200">
                    <div class="text-right">
                        <p class="font-bold text-sm text-slate-900">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-slate-500">Administrator</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-700 transition">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>