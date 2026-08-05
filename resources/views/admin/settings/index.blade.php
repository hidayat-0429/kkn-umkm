@extends('layouts.admin')
@section('title', 'Pengaturan Website - Admin')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- HEADER BANNER --}}
    <div class="relative bg-slate-950 rounded-[32px] p-6 sm:p-10 text-white shadow-xl mb-8 overflow-hidden border border-slate-900 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(99,102,241,0.12),transparent_50%)]"></div>
        <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-emerald-800/10 rounded-full blur-[80px]"></div>

        <div class="relative z-10 space-y-4">
            <span class="inline-flex items-center gap-1.5 bg-emerald-800/10 border border-emerald-800/20 text-emerald-400 text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
                Konfigurasi Sistem
            </span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight">Pengaturan Website</h1>
            <p class="text-slate-400 text-sm sm:text-base leading-relaxed max-w-xl opacity-90">
                Kelola peta lokasi, data statistik, riwayat sejarah, tradisi budaya, serta komoditas unggulan desa.
            </p>
        </div>

        <div class="relative z-10 shrink-0 self-start md:self-center">
            <div class="inline-flex items-center gap-4 bg-slate-900/50 border border-slate-800 p-4 rounded-2xl backdrop-blur-sm shadow-inner">
                <div class="w-12 h-12 rounded-xl bg-emerald-800/20 border border-emerald-800/30 flex items-center justify-center text-2xl shadow-sm">
                    ⚙️
                </div>
                <div class="flex flex-col pr-2">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Fitur Aktif</span>
                    <span class="text-base font-black text-white leading-none">Profil & Konten</span>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-4 rounded-2xl mb-8 shadow-sm flex items-center gap-3">
        <svg class="w-5 h-5 text-emerald-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p class="font-bold text-sm">{{ session('success') }}</p>
    </div>
    @endif

    @if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 p-5 rounded-2xl mb-8 shadow-sm">
        <p class="font-bold mb-2 text-sm">Terdapat kesalahan pengisian form:</p>
        <ul class="space-y-1 text-xs list-disc list-inside opacity-90">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- TAB SWITCHER --}}
    <div class="flex border-b border-slate-200 mb-8 overflow-x-auto gap-2 pb-px select-none scrollbar-none">
        <button type="button" onclick="switchTab('tab-maps')" id="btn-tab-maps" class="tab-btn px-5 py-3 text-sm font-black text-emerald-800 border-b-2 border-emerald-800 transition-all cursor-pointer flex items-center gap-2 shrink-0">
            🗺️ <span>Google Maps</span>
        </button>
        <button type="button" onclick="switchTab('tab-stats')" id="btn-tab-stats" class="tab-btn px-5 py-3 text-sm font-bold text-slate-500 hover:text-slate-800 transition-all cursor-pointer flex items-center gap-2 shrink-0">
            📊 <span>Statistik</span>
        </button>
        <button type="button" onclick="switchTab('tab-sejarah')" id="btn-tab-sejarah" class="tab-btn px-5 py-3 text-sm font-bold text-slate-500 hover:text-slate-800 transition-all cursor-pointer flex items-center gap-2 shrink-0">
            📖 <span>Sejarah</span>
        </button>
        <button type="button" onclick="switchTab('tab-budaya')" id="btn-tab-budaya" class="tab-btn px-5 py-3 text-sm font-bold text-slate-500 hover:text-slate-800 transition-all cursor-pointer flex items-center gap-2 shrink-0">
            🎭 <span>Kearifan Lokal</span>
        </button>
        <button type="button" onclick="switchTab('tab-potensi')" id="btn-tab-potensi" class="tab-btn px-5 py-3 text-sm font-bold text-slate-500 hover:text-slate-800 transition-all cursor-pointer flex items-center gap-2 shrink-0">
            🍎 <span>Potensi & Batas</span>
        </button>
    </div>

    <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 p-6 sm:p-10">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            {{-- 1. TAB: GOOGLE MAPS --}}
            <div id="tab-maps" class="tab-panel space-y-6">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center text-lg shrink-0">🗺️</div>
                    <div>
                        <h2 class="text-base font-black text-slate-900">Lokasi Peta Desa (Google Maps)</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Tampilkan peta wilayah interaktif pada halaman publik profil desa.</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">
                            Link Iframe — Embed HTML
                        </label>
                        <textarea name="map_iframe" rows="5"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all font-mono"
                            placeholder='<iframe src="https://www.google.com/maps/embed?pb=..." width="600" height="450" ...></iframe>'>{{ old('map_iframe', $settings['map_iframe'] ?? '') }}</textarea>
                        <div class="mt-2 bg-emerald-50 border border-emerald-100 rounded-xl p-3 flex gap-2">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-xs text-emerald-800">Buka <strong>Google Maps</strong> → Cari lokasi → Klik <strong>Bagikan</strong> → <strong>Sematkan Peta</strong> → Salin kode <code class="bg-emerald-100 px-1 rounded">&lt;iframe ...&gt;</code> lalu tempel di sini.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">
                            Link Pendek Maps — URL Rute
                        </label>
                        <input type="url" name="map_link" value="{{ old('map_link', $settings['map_link'] ?? '') }}"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all"
                            placeholder="https://maps.app.goo.gl/...">
                        <p class="text-xs text-slate-400 mt-2">Dipakai untuk tombol <strong>"Buka Peta Lengkap & Rute Jalan"</strong> di halaman Profil Desa.</p>
                    </div>
                </div>
            </div>

            {{-- 2. TAB: STATISTIK --}}
            <div id="tab-stats" class="tab-panel space-y-6 hidden">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center text-lg shrink-0">📊</div>
                    <div>
                        <h2 class="text-base font-black text-slate-900">Statistik Wilayah</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Angka data penting yang diletakkan pada header halaman profil desa.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Total Penduduk (Jiwa)</label>
                        <input type="text" name="profil_total_jiwa" value="{{ old('profil_total_jiwa', $settings['profil_total_jiwa'] ?? '± 8.500') }}"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all"
                            placeholder="Misal: ± 8.500">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Luas Wilayah</label>
                        <input type="text" name="profil_luas_wilayah" value="{{ old('profil_luas_wilayah', $settings['profil_luas_wilayah'] ?? '± 3.200 Ha') }}"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all"
                            placeholder="Misal: ± 3.200 Ha">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Jumlah Desa</label>
                        <input type="text" name="profil_jumlah_desa" value="{{ old('profil_jumlah_desa', $settings['profil_jumlah_desa'] ?? '12 Desa') }}"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all"
                            placeholder="Misal: 12 Desa">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Ketinggian Tempat</label>
                        <input type="text" name="profil_ketinggian" value="{{ old('profil_ketinggian', $settings['profil_ketinggian'] ?? '±1.100 mdpl') }}"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all"
                            placeholder="Misal: ±1.100 mdpl">
                    </div>
                </div>
            </div>

            {{-- 3. TAB: SEJARAH --}}
            <div id="tab-sejarah" class="tab-panel space-y-6 hidden">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-800 flex items-center justify-center text-lg shrink-0">📖</div>
                    <div>
                        <h2 class="text-base font-black text-slate-900">Sejarah & Riwayat</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Atur teks narasi sejarah desa serta tahun pendiriannya.</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Judul Blok Sejarah</label>
                            <input type="text" name="profil_sejarah_title" value="{{ old('profil_sejarah_title', $settings['profil_sejarah_title'] ?? 'Riwayat & Asal-Usul') }}"
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Subjudul Blok Sejarah</label>
                            <input type="text" name="profil_sejarah_subtitle" value="{{ old('profil_sejarah_subtitle', $settings['profil_sejarah_subtitle'] ?? 'Sejarah Kecamatan Tutur') }}"
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Narasi Sejarah Paragraf 1</label>
                        <textarea name="profil_sejarah_text1" rows="3"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">{{ old('profil_sejarah_text1', $settings['profil_sejarah_text1'] ?? 'Kecamatan Tutur memiliki riwayat historis panjang yang telah diwariskan secara turun-temurun. Kawasan ini terkenal sebagai daerah agraris subur di lereng Pegunungan Tengger, dengan ketinggian yang menghasilkan iklim sejuk dan tanah yang produktif.') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Narasi Sejarah Paragraf 2</label>
                        <textarea name="profil_sejarah_text2" rows="3"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">{{ old('profil_sejarah_text2', $settings['profil_sejarah_text2'] ?? 'Komoditas utama berupa apel, sayuran dataran tinggi, dan susu sapi perah menjadikan Tutur sebagai salah satu kecamatan penyangga ekonomi Kabupaten Pasuruan. Nilai kegotongroyongan tetap dijaga sebagai pilar fondasi kehidupan masyarakat hingga era digital saat ini.') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Catatan Fakta Unik</label>
                        <input type="text" name="profil_sejarah_fakta" value="{{ old('profil_sejarah_fakta', $settings['profil_sejarah_fakta'] ?? 'Kec. Tutur merupakan salah satu penghasil apel terbesar di Jawa Timur dan memiliki Kampung Susu yang menjadi destinasi wisata edukatif terkenal.') }}"
                            class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                    </div>

                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Tahun / Periode Berdiri</label>
                            <input type="text" name="profil_sejarah_tahun" value="{{ old('profil_sejarah_tahun', $settings['profil_sejarah_tahun'] ?? 'Tahun 1920') }}"
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Keterangan Pendukung</label>
                            <input type="text" name="profil_sejarah_tahun_desc" value="{{ old('profil_sejarah_tahun_desc', $settings['profil_sejarah_tahun_desc'] ?? 'Lebih dari 1 abad melayani warga') }}"
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 uppercase tracking-wider mb-2">Foto Sampul Sejarah</label>
                        <div class="flex flex-col sm:flex-row items-center gap-6 p-6 bg-slate-50 rounded-2xl border border-slate-200">
                            <div class="shrink-0">
                                @if(!empty($settings['profil_sejarah_foto']))
                                    <img id="img-preview" src="{{ asset('storage/' . $settings['profil_sejarah_foto']) }}" class="w-28 h-20 rounded-xl object-cover border-2 border-white shadow-md">
                                @else
                                    <img id="img-preview" src="https://images.unsplash.com/photo-1599707367072-cd6ada2bc375?q=80&w=800" class="w-28 h-20 rounded-xl object-cover border-2 border-white shadow-md">
                                @endif
                            </div>
                            <div class="w-full">
                                <input type="file" name="profil_sejarah_foto" id="profil_sejarah_foto" accept="image/*" class="hidden" onchange="previewHistoryImg(this)">
                                <label for="profil_sejarah_foto" class="inline-flex items-center gap-2 bg-white hover:bg-slate-100 text-slate-700 font-bold py-2.5 px-4 rounded-xl border border-slate-200 shadow-sm cursor-pointer transition-colors text-xs">
                                    📁 Unggah Foto Baru
                                </label>
                                <p class="text-[10px] text-slate-400 mt-2">Format berkas: JPG, JPEG, PNG, WEBP (Maksimal 2MB)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4. TAB: KEARIFAN LOKAL --}}
            <div id="tab-budaya" class="tab-panel space-y-6 hidden">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg shrink-0">🎭</div>
                    <div>
                        <h2 class="text-base font-black text-slate-900">Kearifan Lokal (Budaya & Tradisi)</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Sesuaikan 3 budaya khas kemasyarakatan yang ada di dalam desa.</p>
                    </div>
                </div>

                <div class="space-y-6 pl-0 sm:pl-4">
                    {{-- Budaya 1 --}}
                    <div class="p-6 bg-slate-50/50 border border-slate-100 rounded-3xl space-y-4">
                        <span class="inline-flex items-center gap-1 bg-purple-50 text-purple-700 text-[10px] font-bold px-3 py-1 rounded-full uppercase border border-purple-100">Budaya 1</span>
                        <div class="grid md:grid-cols-3 gap-4">
                            <div class="md:col-span-1">
                                <label class="block text-[11px] font-black text-slate-600 uppercase tracking-wider mb-2">Nama Budaya</label>
                                <input type="text" name="profil_budaya1_title" value="{{ old('profil_budaya1_title', $settings['profil_budaya1_title'] ?? 'Gugur Gunung') }}"
                                    class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[11px] font-black text-slate-600 uppercase tracking-wider mb-2">Deskripsi Budaya</label>
                                <input type="text" name="profil_budaya1_desc" value="{{ old('profil_budaya1_desc', $settings['profil_budaya1_desc'] ?? 'Tradisi gotong royong membersihkan saluran irigasi, merawat fasilitas umum, dan membangun sarana desa secara bersama-sama setiap musim tanam.') }}"
                                    class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                            </div>
                        </div>
                    </div>

                    {{-- Budaya 2 --}}
                    <div class="p-6 bg-slate-50/50 border border-slate-100 rounded-3xl space-y-4">
                        <span class="inline-flex items-center gap-1 bg-purple-50 text-purple-700 text-[10px] font-bold px-3 py-1 rounded-full uppercase border border-purple-100">Budaya 2</span>
                        <div class="grid md:grid-cols-3 gap-4">
                            <div class="md:col-span-1">
                                <label class="block text-[11px] font-black text-slate-600 uppercase tracking-wider mb-2">Nama Budaya</label>
                                <input type="text" name="profil_budaya2_title" value="{{ old('profil_budaya2_title', $settings['profil_budaya2_title'] ?? 'Ritual Sedekah Bumi') }}"
                                    class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[11px] font-black text-slate-600 uppercase tracking-wider mb-2">Deskripsi Budaya</label>
                                <input type="text" name="profil_budaya2_desc" value="{{ old('profil_budaya2_desc', $settings['profil_budaya2_desc'] ?? 'Upacara adat tahunan sebagai wujud syukur atas hasil panen. Perayaan yang mempererat tali persaudaraan antar warga dan melestarikan warisan leluhur.') }}"
                                    class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                            </div>
                        </div>
                    </div>

                    {{-- Budaya 3 --}}
                    <div class="p-6 bg-slate-50/50 border border-slate-100 rounded-3xl space-y-4">
                        <span class="inline-flex items-center gap-1 bg-purple-50 text-purple-700 text-[10px] font-bold px-3 py-1 rounded-full uppercase border border-purple-100">Budaya 3</span>
                        <div class="grid md:grid-cols-3 gap-4">
                            <div class="md:col-span-1">
                                <label class="block text-[11px] font-black text-slate-600 uppercase tracking-wider mb-2">Nama Budaya</label>
                                <input type="text" name="profil_budaya3_title" value="{{ old('profil_budaya3_title', $settings['profil_budaya3_title'] ?? 'Guyub Rukun') }}"
                                    class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-[11px] font-black text-slate-600 uppercase tracking-wider mb-2">Deskripsi Budaya</label>
                                <input type="text" name="profil_budaya3_desc" value="{{ old('profil_budaya3_desc', $settings['profil_budaya3_desc'] ?? 'Pola kehidupan sosial yang mengutamakan musyawarah mufakat, toleransi, dan mitigasi konflik secara kekeluargaan demi keharmonisan desa.') }}"
                                    class="w-full bg-white border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 5. TAB: POTENSI & BATAS --}}
            <div id="tab-potensi" class="tab-panel space-y-6 hidden">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div class="w-9 h-9 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center text-lg shrink-0">🍎</div>
                    <div>
                        <h2 class="text-base font-black text-slate-900">Potensi Komoditas & Batas Wilayah</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Ubah 4 komoditas unggulan desa serta data administrasi batas luar wilayah.</p>
                    </div>
                </div>

                {{-- POTENSI --}}
                <div class="space-y-6">
                    <h3 class="text-sm font-black text-slate-700 tracking-wider uppercase">4 Komoditas Unggulan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Potensi 1 --}}
                        <div class="p-5 bg-slate-50/50 border border-slate-100 rounded-3xl space-y-3">
                            <div class="flex items-center gap-2">
                                <input type="text" name="profil_potensi1_icon" value="{{ old('profil_potensi1_icon', $settings['profil_potensi1_icon'] ?? '🍎') }}" class="w-10 text-center bg-white border border-slate-200 rounded-xl px-2 py-1 text-sm outline-none" placeholder="Emoji">
                                <input type="text" name="profil_potensi1_title" value="{{ old('profil_potensi1_title', $settings['profil_potensi1_title'] ?? 'Apel Malang') }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold outline-none" placeholder="Nama Komoditas">
                            </div>
                            <input type="text" name="profil_potensi1_desc" value="{{ old('profil_potensi1_desc', $settings['profil_potensi1_desc'] ?? 'Komoditas utama, dikenal hingga mancanegara') }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs outline-none" placeholder="Deskripsi Komoditas">
                        </div>

                        {{-- Potensi 2 --}}
                        <div class="p-5 bg-slate-50/50 border border-slate-100 rounded-3xl space-y-3">
                            <div class="flex items-center gap-2">
                                <input type="text" name="profil_potensi2_icon" value="{{ old('profil_potensi2_icon', $settings['profil_potensi2_icon'] ?? '🥛') }}" class="w-10 text-center bg-white border border-slate-200 rounded-xl px-2 py-1 text-sm outline-none" placeholder="Emoji">
                                <input type="text" name="profil_potensi2_title" value="{{ old('profil_potensi2_title', $settings['profil_potensi2_title'] ?? 'Susu Sapi Perah') }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold outline-none" placeholder="Nama Komoditas">
                            </div>
                            <input type="text" name="profil_potensi2_desc" value="{{ old('profil_potensi2_desc', $settings['profil_potensi2_desc'] ?? 'Kampung Susu sebagai wisata edukatif populer') }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs outline-none" placeholder="Deskripsi Komoditas">
                        </div>

                        {{-- Potensi 3 --}}
                        <div class="p-5 bg-slate-50/50 border border-slate-100 rounded-3xl space-y-3">
                            <div class="flex items-center gap-2">
                                <input type="text" name="profil_potensi3_icon" value="{{ old('profil_potensi3_icon', $settings['profil_potensi3_icon'] ?? '🥦') }}" class="w-10 text-center bg-white border border-slate-200 rounded-xl px-2 py-1 text-sm outline-none" placeholder="Emoji">
                                <input type="text" name="profil_potensi3_title" value="{{ old('profil_potensi3_title', $settings['profil_potensi3_title'] ?? 'Sayuran Dataran Tinggi') }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold outline-none" placeholder="Nama Komoditas">
                            </div>
                            <input type="text" name="profil_potensi3_desc" value="{{ old('profil_potensi3_desc', $settings['profil_potensi3_desc'] ?? 'Kubis, wortel, bawang — hasil bumi segar berkualitas') }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs outline-none" placeholder="Deskripsi Komoditas">
                        </div>

                        {{-- Potensi 4 --}}
                        <div class="p-5 bg-slate-50/50 border border-slate-100 rounded-3xl space-y-3">
                            <div class="flex items-center gap-2">
                                <input type="text" name="profil_potensi4_icon" value="{{ old('profil_potensi4_icon', $settings['profil_potensi4_icon'] ?? '🌿') }}" class="w-10 text-center bg-white border border-slate-200 rounded-xl px-2 py-1 text-sm outline-none" placeholder="Emoji">
                                <input type="text" name="profil_potensi4_title" value="{{ old('profil_potensi4_title', $settings['profil_potensi4_title'] ?? 'Tanaman Obat & Herbal') }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-bold outline-none" placeholder="Nama Komoditas">
                            </div>
                            <input type="text" name="profil_potensi4_desc" value="{{ old('profil_potensi4_desc', $settings['profil_potensi4_desc'] ?? 'Rimpang dan toga sebagai potensi UMKM herbal') }}" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs outline-none" placeholder="Deskripsi Komoditas">
                        </div>
                    </div>
                </div>

                {{-- BATAS WILAYAH --}}
                <div class="space-y-6 pt-6 border-t border-slate-100">
                    <h3 class="text-sm font-black text-slate-700 tracking-wider uppercase">Batas Wilayah</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-wider mb-2">Batas Utara</label>
                            <input type="text" name="profil_batas_utara" value="{{ old('profil_batas_utara', $settings['profil_batas_utara'] ?? 'Kec. Puspo & Tosari') }}"
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-wider mb-2">Batas Selatan</label>
                            <input type="text" name="profil_batas_selatan" value="{{ old('profil_batas_selatan', $settings['profil_batas_selatan'] ?? 'Kec. Purwodadi') }}"
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-wider mb-2">Batas Timur</label>
                            <input type="text" name="profil_batas_timur" value="{{ old('profil_batas_timur', $settings['profil_batas_timur'] ?? 'Kec. Lumbang') }}"
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-black text-slate-500 uppercase tracking-wider mb-2">Batas Barat</label>
                            <input type="text" name="profil_batas_barat" value="{{ old('profil_batas_barat', $settings['profil_batas_barat'] ?? 'Kec. Nongkojajar') }}"
                                class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-emerald-800/20 focus:border-emerald-800 outline-none transition-all">
                        </div>
                    </div>
                </div>
            </div>

            {{-- FOOTER BUTTONS --}}
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-4">
                <a href="{{ route('dashboard') }}" class="text-sm font-bold text-slate-500 hover:text-slate-800 transition-colors">Kembali ke Dashboard</a>
                <button type="submit" class="inline-flex items-center gap-2 bg-emerald-800 hover:bg-emerald-800 text-white font-bold py-3.5 px-8 rounded-2xl transition-all shadow-lg shadow-emerald-800/20 hover:-translate-y-0.5 active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

</div>

<script>
function switchTab(tabId) {
    // Hide all tab panels
    document.querySelectorAll('.tab-panel').forEach(panel => {
        panel.classList.add('hidden');
    });

    // Remove active styles from all tab buttons
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('border-b-2', 'border-emerald-800', 'text-emerald-800');
        btn.classList.add('text-slate-500');
    });

    // Show current panel
    document.getElementById(tabId).classList.remove('hidden');

    // Add active styles to clicked button
    const activeBtn = document.getElementById('btn-' + tabId);
    if (activeBtn) {
        activeBtn.classList.remove('text-slate-500');
        activeBtn.classList.add('border-b-2', 'border-emerald-800', 'text-emerald-800');
    }
}

function previewHistoryImg(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('img-preview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection




