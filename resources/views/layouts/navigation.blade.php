<nav x-data="{ open: false }" class="sticky top-0 z-50 backdrop-blur-md bg-white/85 border-b border-slate-200/60 shadow-sm transition-all duration-300">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-emerald-800 to-emerald-600 flex items-center justify-center text-white shadow-lg shadow-emerald-800/20 group-hover:scale-105 transition duration-300">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="font-bold text-slate-900 text-base group-hover:text-emerald-800 transition-colors">Admin Area</h2>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Desa Mandiri</p>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-6">
                
                <a href="/admin/umkm" class="flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-emerald-800 transition">
                    <i data-lucide="store" class="w-4 h-4"></i> Katalog UMKM
                </a>
                
                <a href="{{ route('admin.settings') }}" class="flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-emerald-800 transition ml-4">
                    <i data-lucide="settings" class="w-4 h-4"></i> Pengaturan Web
                </a>
                
                <a href="{{ route('admin.aparatur') }}" class="flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-emerald-800 transition ml-4">
                    <i data-lucide="users" class="w-4 h-4"></i> Perangkat Desa
                </a>
                
                <a href="/admin/umkm/create" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-800 text-white text-sm font-bold shadow-md shadow-emerald-800/20 hover:bg-emerald-800 hover:-translate-y-0.5 transition-all duration-300">
                    <i data-lucide="plus-circle" class="w-4 h-4"></i> Tambah UMKM
                </a>
                
                <div class="flex items-center gap-4 ml-4 pl-6 border-l border-slate-200">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-600">
                            <i data-lucide="user" class="w-5 h-5"></i>
                        </div>
                        <div class="text-left hidden lg:block">
                            <p class="font-bold text-sm text-slate-900 leading-tight">{{ Auth::user()->name ?? 'Administrator' }}</p>
                            <p class="text-[10px] font-bold text-emerald-800 uppercase tracking-wider">Admin</p>
                        </div>
                    </div>
                    
                    <form method="POST" action="{{ route('logout') }}" class="ml-2">
                        @csrf
                        <button type="submit" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors group" title="Keluar">
                            <i data-lucide="log-out" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                        </button>
                    </form>
                </div>
            </div>

            <button @click="open = !open" class="md:hidden p-2 rounded-xl text-slate-700 hover:bg-slate-100 transition focus:outline-none">
                <i data-lucide="menu" x-show="!open" class="w-6 h-6"></i>
                <i data-lucide="x" x-show="open" x-cloak class="w-6 h-6"></i>
            </button>

        </div>
    </div>

    <div x-show="open" 
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="md:hidden border-t border-slate-200 bg-white/95 backdrop-blur-md px-4 pt-4 pb-6 space-y-3 shadow-inner">
        
        <div class="flex items-center gap-3 mb-4 pb-4 border-b border-slate-100">
            <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-600">
                <i data-lucide="user" class="w-5 h-5"></i>
            </div>
            <div>
                <p class="font-bold text-sm text-slate-900">{{ Auth::user()->name ?? 'Administrator' }}</p>
                <p class="text-xs font-medium text-slate-500">Admin Area</p>
            </div>
        </div>

        <a href="/admin/umkm" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
            <i data-lucide="store" class="w-5 h-5"></i> Kelola UMKM
        </a>

        <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
            <i data-lucide="settings" class="w-5 h-5"></i> Pengaturan Web
        </a>
        
        <a href="{{ route('admin.aparatur') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
            <i data-lucide="users" class="w-5 h-5"></i> Perangkat Desa
        </a>
        
        <a href="/admin/umkm/create" class="flex items-center justify-center gap-2 w-full px-4 py-3 rounded-xl bg-emerald-800 text-white text-sm font-bold shadow-md shadow-emerald-800/20 transition">
            <i data-lucide="plus-circle" class="w-4 h-4"></i> Tambah UMKM Baru
        </a>

        <form method="POST" action="{{ route('logout') }}" class="mt-4 pt-2 border-t border-slate-100">
            @csrf
            <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-sm font-bold text-rose-600 hover:bg-rose-50 transition">
                <i data-lucide="log-out" class="w-5 h-5"></i> Keluar Aplikasi
            </button>
        </form>
    </div>
</nav>


