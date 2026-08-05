    <footer class="bg-slate-950 text-slate-400 border-t-4 border-emerald-500">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">

            {{-- Top Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8">

                {{-- Branding (wide) --}}
                <div class="lg:col-span-4 space-y-5">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-500 to-emerald-600 flex items-center justify-center shadow-lg shadow-emerald-600/20 shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-black text-white tracking-tight">Portal Desa Tutur</h2>
                            <p class="text-xs text-slate-500 font-medium">Kecamatan Tutur · Kab. Pasuruan</p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-500 leading-relaxed max-w-sm">
                        Infrastruktur digital penunjang ekonomi kreatif warga dan transparansi informasi publik. Mewujudkan tata kelola desa yang akuntabel, modern, dan berdaya saing.
                    </p>
                    <div class="flex items-center gap-1 pt-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-semibold text-emerald-500">Portal aktif & terus diperbarui</span>
                    </div>
                </div>

                {{-- Tautan Pintar --}}
                <div class="lg:col-span-3 space-y-5">
                    <h3 class="text-sm font-black text-white uppercase tracking-widest flex items-center gap-2">
                        <span class="w-1 h-4 bg-emerald-500 rounded-full"></span>
                        Navigasi
                    </h3>
                    <ul class="space-y-2.5">
                        <li><a href="{{ route('home') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-500 hover:translate-x-1 transition-all duration-200 inline-flex items-center gap-2"><span class="text-emerald-800/60">→</span> Beranda</a></li>
                        <li><a href="{{ route('profil') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-500 hover:translate-x-1 transition-all duration-200 inline-flex items-center gap-2"><span class="text-emerald-800/60">→</span> Profil Wilayah</a></li>
                        <li><a href="{{ route('struktur') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-500 hover:translate-x-1 transition-all duration-200 inline-flex items-center gap-2"><span class="text-emerald-800/60">→</span> Aparatur Desa</a></li>
                        <li><a href="{{ route('umkm') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-500 hover:translate-x-1 transition-all duration-200 inline-flex items-center gap-2"><span class="text-emerald-800/60">→</span> Sentra UMKM</a></li>
                        <li><a href="{{ route('wisata') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-500 hover:translate-x-1 transition-all duration-200 inline-flex items-center gap-2"><span class="text-emerald-800/60">→</span> Destinasi Wisata</a></li>
                        <li><a href="{{ route('berita') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-500 hover:translate-x-1 transition-all duration-200 inline-flex items-center gap-2"><span class="text-emerald-800/60">→</span> Kabar Berita</a></li>
                    </ul>
                </div>

                {{-- Layanan --}}
                <div class="lg:col-span-2 space-y-5">
                    <h3 class="text-sm font-black text-white uppercase tracking-widest flex items-center gap-2">
                        <span class="w-1 h-4 bg-emerald-500 rounded-full"></span>
                        Layanan
                    </h3>
                    <ul class="space-y-2.5">
                        <li>
                             <a href="{{ route('lapor.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-emerald-500 hover:text-emerald-400 transition-colors duration-200">
                                 <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6"/></svg>
                                 Lapor / Aspirasi
                             </a>
                         </li>
                        <li><a href="{{ route('umkm') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-500 transition-colors">Daftar UMKM Baru</a></li>
                        <li><a href="{{ route('wisata') }}" class="text-sm font-medium text-slate-500 hover:text-emerald-500 transition-colors">Info Wisata</a></li>
                    </ul>
                </div>

                {{-- Kontak --}}
                <div class="lg:col-span-3 space-y-5">
                    <h3 class="text-sm font-black text-white uppercase tracking-widest flex items-center gap-2">
                        <span class="w-1 h-4 bg-emerald-500 rounded-full"></span>
                        Kontak
                    </h3>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-slate-800 flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <span class="text-sm text-slate-500 leading-relaxed">Jl. Raya Tutur, Kecamatan Tutur, Kabupaten Pasuruan, Jawa Timur</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-slate-800 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            </div>
                             <a href="https://wa.me/6285655555555" target="_blank" class="text-sm text-slate-500 hover:text-emerald-500 transition-colors">+62 856-5555-5555</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-slate-800 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                             <a href="mailto:tutur@pasuruan.go.id" class="text-sm text-slate-500 hover:text-emerald-500 transition-colors">tutur@pasuruan.go.id</a>
                        </li>
                    </ul>
                </div>

            </div>

            {{-- Footer Bottom --}}
            <div class="mt-12 pt-8 border-t border-slate-800/60 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-slate-600 text-xs font-medium text-center sm:text-left">
                    &copy; {{ date('Y') }} Pemerintah Desa Tutur, Kecamatan Tutur, Kabupaten Pasuruan. Hak Cipta Dilindungi Undang-Undang.
                </p>
                <p class="text-slate-700 text-xs font-semibold flex items-center gap-1.5">
                    Dibangun dengan <span class="text-emerald-500">♥</span> untuk warga Desa Tutur
                </p>
            </div>

        </div>
    </footer>

    {{-- FLOATING WHATSAPP (Ditambahkan glow amber saat hover) --}}
    <a href="https://wa.me/6285655555555?text=Halo%2C%20saya%20ingin%20bertanya%20tentang%20Desa%20Tutur" target="_blank" aria-label="Chat WhatsApp Admin Desa" title="Hubungi Admin Desa"
       class="fixed bottom-20 right-5 sm:bottom-8 sm:right-8 w-14 h-14 rounded-full bg-[#25D366] text-white flex items-center justify-center shadow-xl shadow-green-500/30 hover:shadow-[0_0_20px_rgba(245,158,11,0.5)] hover:scale-110 active:scale-95 transition-all duration-300 z-50 group">
        <svg class="w-7 h-7 group-hover:rotate-12 transition-transform duration-300" fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 00-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
        </svg>
    </a>

    {{-- BACK TO TOP --}}
    <button id="back-to-top" onclick="window.scrollTo({top:0,behavior:'smooth'})" aria-label="Kembali ke atas"
            class="fixed bottom-5 right-5 sm:bottom-8 sm:right-8 w-11 h-11 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white flex items-center justify-center shadow-lg transition-all duration-300 z-40">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
    </button>
