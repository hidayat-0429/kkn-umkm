<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Umkm;
use App\Models\Wisata;
use App\Models\Berita;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        // === SEED UMKM ===
        $umkms = [
            [
                'nama_umkm' => 'Kopi Robusta Lereng Bromo',
                'pemilik' => 'Pak Budi',
                'kategori' => 'Minuman',
                'deskripsi' => 'Kopi robusta asli petikan petani lokal Desa Tutur yang disangrai dengan kayu bakar tradisional. Memiliki aroma khas dan cita rasa pekat yang cocok untuk teman pagi Anda.',
                'alamat' => 'Dusun Krajan, Desa Tutur',
                'whatsapp' => '6281234567890',
                'foto' => '',
            ],
            [
                'nama_umkm' => 'Susu Pasteurisasi Segar Murni',
                'pemilik' => 'Koperasi Peternak Susu Tutur',
                'kategori' => 'Minuman',
                'deskripsi' => 'Susu sapi murni yang diproses secara pasteurisasi langsung setelah diperah dari peternakan sapi perah andalan Desa Tutur. Aman, sehat, dan bergizi tinggi.',
                'alamat' => 'Dusun Wonosari, Desa Tutur',
                'whatsapp' => '6281234567891',
                'foto' => '',
            ],
            [
                'nama_umkm' => 'Keripik Buah Apel Manalagi',
                'pemilik' => 'Ibu Siti',
                'kategori' => 'Makanan Ringan',
                'deskripsi' => 'Keripik sehat yang dibuat dari apel manalagi pilihan hasil panen kebun apel Tutur. Digoreng dengan metode vacuum frying sehingga vitamin tetap terjaga.',
                'alamat' => 'Dusun Andonosari, Desa Tutur',
                'whatsapp' => '6281234567892',
                'foto' => '',
            ],
            [
                'nama_umkm' => 'Kerajinan Bambu Anyam',
                'pemilik' => 'Bapak Joko',
                'kategori' => 'Kerajinan',
                'deskripsi' => 'Berbagai macam produk kerajinan tangan dari anyaman bambu seperti besek, tudung saji, hingga hiasan dinding yang dibuat oleh pengrajin lokal berpengalaman.',
                'alamat' => 'Dusun Tlogosari, Desa Tutur',
                'whatsapp' => '6281234567893',
                'foto' => '',
            ],
            [
                'nama_umkm' => 'Madu Hutan Liar Tengger',
                'pemilik' => 'Kelompok Tani Hutan',
                'kategori' => 'Kesehatan',
                'deskripsi' => 'Madu murni yang dipanen langsung dari hutan sekitar kawasan Taman Nasional Bromo Tengger Semeru. Kaya akan manfaat untuk daya tahan tubuh.',
                'alamat' => 'Dusun Ngadirejo, Desa Tutur',
                'whatsapp' => '6281234567894',
                'foto' => '',
            ],
        ];

        foreach ($umkms as $umkm) {
            Umkm::create($umkm);
        }

        // === SEED WISATA ===
        $wisatas = [
            [
                'nama_wisata' => 'Agrowisata Petik Apel Nongkojajar',
                'kategori' => 'Agrowisata',
                'deskripsi' => 'Pengalaman seru memetik apel langsung dari pohonnya dengan pemandangan bukit hijau yang menyejukkan mata. Pengunjung bisa makan apel sepuasnya di dalam kebun. Jangan lupa membawa jaket karena udara cukup dingin.',
                'jam_buka' => '07:00 - 16:00',
                'harga' => 25000,
                'lokasi' => 'Kawasan Kebun Apel Tutur',
                'foto' => '',
            ],
            [
                'nama_wisata' => 'Kampung Susu Edukasi (KPSP)',
                'kategori' => 'Edukasi',
                'deskripsi' => 'Wisata edukasi peternakan sapi perah terbesar di Jawa Timur. Pengunjung bisa melihat langsung proses pemerasan susu menggunakan mesin modern hingga proses pengemasan susu segar siap minum.',
                'jam_buka' => '08:00 - 15:00',
                'harga' => 15000,
                'lokasi' => 'Pusat Koperasi Tutur',
                'foto' => '',
            ],
            [
                'nama_wisata' => 'Bukit Flora Nongkojajar',
                'kategori' => 'Alam',
                'deskripsi' => 'Destinasi taman bunga nan cantik dan asri, dilengkapi dengan wahana outbond untuk anak-anak dan keluarga. Banyak spot foto menarik dengan latar belakang bunga warna-warni khas dataran tinggi.',
                'jam_buka' => '09:00 - 16:30',
                'harga' => 35000,
                'lokasi' => 'Jalan Raya Gunung Bromo, Tutur',
                'foto' => '',
            ],
            [
                'nama_wisata' => 'Air Terjun Rondo Kuning',
                'kategori' => 'Petualangan',
                'deskripsi' => 'Air terjun tersembunyi dengan debit air yang menyegarkan. Akses jalannya cukup menantang melewati area perkebunan warga dan hutan bambu yang rimbun. Cocok bagi para pecinta alam.',
                'jam_buka' => '06:00 - 15:00',
                'harga' => 5000,
                'lokasi' => 'Hutan Lindung Desa Tutur',
                'foto' => '',
            ],
        ];

        foreach ($wisatas as $wisata) {
            Wisata::create($wisata);
        }

        // === SEED BERITA ===
        $beritas = [
            [
                'judul' => 'Penyaluran Bantuan Bibit Apel Unggul untuk Petani Desa Tutur',
                'isi' => '<p>Pada hari ini, Pemerintah Desa Tutur bersama dengan Dinas Pertanian Kabupaten Pasuruan telah menyalurkan lebih dari 5.000 bibit apel varietas manalagi kepada 10 kelompok tani setempat.</p><p>Program ini bertujuan untuk meremajakan perkebunan apel warga yang mulai menua, serta meningkatkan kualitas panen di musim depan. Kepala Desa berharap bantuan ini dapat mengembalikan kejayaan apel Tutur sebagai komoditas utama.</p>',
                'gambar' => '',
            ],
            [
                'judul' => 'Kerja Bakti Rutin Pembangunan Drainase Dusun Krajan',
                'isi' => '<p>Menghadapi musim penghujan, warga Dusun Krajan melaksanakan kerja bakti massal pada akhir pekan. Kegiatan difokuskan pada pembersihan selokan dan perbaikan drainase sepanjang 500 meter di area jalan utama desa.</p><p>Kegiatan ini merupakan wujud nyata gotong royong warga Desa Tutur dalam mencegah potensi genangan air yang bisa merusak jalan aspal desa.</p>',
                'gambar' => '',
            ],
            [
                'judul' => 'Sukses Digelar! Festival Susu Nusantara 2026 di Nongkojajar',
                'isi' => '<p>Festival Susu Nusantara yang diadakan di lapangan desa telah berlangsung dengan sangat meriah. Acara ini dihadiri oleh ribuan pengunjung dari berbagai wilayah.</p><p>Dalam acara ini, UMKM lokal berkesempatan menjajakan produk olahan susu, mulai dari yogurt, keju, hingga permen karamel susu. Puncak acara dimeriahkan dengan minum susu segar gratis untuk 2.000 anak sekolah dasar.</p>',
                'gambar' => '',
            ],
            [
                'judul' => 'Sosialisasi Kesehatan Stunting di Posyandu Melati',
                'isi' => '<p>Sebagai upaya preventif masalah gizi pada balita, Puskesmas Tutur mengadakan sosialisasi pencegahan stunting kepada ibu-ibu PKK dan kader Posyandu.</p><p>Para peserta diberikan edukasi pentingnya asupan protein hewani, salah satunya dengan memanfaatkan susu sapi murni yang melimpah di desa kita, serta telur dan ikan laut. Diharapkan generasi penerus Desa Tutur tumbuh sehat dan cerdas.</p>',
                'gambar' => '',
            ]
        ];

        foreach ($beritas as $berita) {
            Berita::create([
                'judul' => $berita['judul'],
                'slug' => Str::slug($berita['judul']),
                'isi' => $berita['isi'],
                'gambar' => $berita['gambar']
            ]);
        }
    }
}
