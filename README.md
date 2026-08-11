# 🌟 Pusat Data Desa Tutur & Katalog UMKM

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white)
![GSAP](https://img.shields.io/badge/GSAP-88CE02?style=for-the-badge&logo=greensock&logoColor=white)

Website portal terpadu untuk Desa Tutur yang mengintegrasikan profil desa, katalog UMKM lokal, direktori wisata, berita desa, dan layanan pengaduan warga. Dibangun dengan desain modern (glassmorphism & micro-animations) yang memberikan kesan profesional setara dengan website premium.

## ✨ Fitur Utama
- **Profil Desa Lengkap:** Informasi sejarah, visi-misi, budaya, data statistik, peta interaktif, dan struktur perangkat desa.
- **Katalog UMKM & Wisata:** Etalase digital untuk produk lokal dan destinasi wisata lengkap dengan foto, deskripsi, dan tombol integrasi WhatsApp untuk pemesanan/reservasi langsung.
- **Berita Desa:** Portal informasi untuk membagikan kegiatan terbaru desa.
- **Layanan Pengaduan (Lapor):** Form aduan warga yang dilindungi sistem anti-spam (Rate Limiting).
- **Admin Dashboard Terpusat:** Pengelolaan penuh (CRUD) untuk semua data di atas dengan akses terotorisasi (*Role-Based Access Control*).

## 🚀 Teknologi yang Digunakan
- **Backend:** [Laravel 12](https://laravel.com/) (PHP)
- **Frontend / Styling:** [Tailwind CSS v4](https://tailwindcss.com/)
- **Javascript (Interactivity):** [Alpine.js](https://alpinejs.dev/) & [GSAP](https://gsap.com/) untuk animasi

## ⚙️ Persyaratan Sistem (Prerequisites)
Pastikan sistem/komputer Anda telah menginstal:
- PHP >= 8.2 (Bisa menggunakan XAMPP versi terbaru)
- Composer
- Node.js & NPM
- Database Server (MySQL / MariaDB via XAMPP)

## 🛠️ Panduan Instalasi (Local Development)

1. **Clone repository (Atau letakkan folder project di komputer Anda)**
2. **Install Dependensi Backend (PHP):**
   Buka terminal di dalam folder project dan jalankan:
   ```bash
   composer install
   ```
3. **Install Dependensi Frontend (Asset):**
   ```bash
   npm install
   npm run build
   ```
4. **Konfigurasi Environment:**
   Duplikat file `.env.example` menjadi `.env`, lalu atur koneksi database Anda.
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` dan atur ke MySQL XAMPP Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kkn_umkm   # Pastikan sudah membuat database bernama kkn_umkm di phpMyAdmin
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```
6. **Migrasi dan Seed Database (Wajib):**
   Perintah ini akan membuat semua struktur tabel dan mengisi data awal (Admin, Profil Desa, UMKM, dll).
   ```bash
   php artisan migrate:fresh --seed
   ```
7. **Jalankan Server Lokal:**
   ```bash
   php artisan serve
   ```
   Akses website melalui browser: `http://localhost:8000`

## 🔐 Akses Administrator Default
Setelah proses migrasi dan *seed* selesai, Anda bisa login ke Dashboard Admin menggunakan akun berikut:

- **URL Login:** `http://localhost:8000/login`
- **Email:** `admin@desa-tutur.id`
- **Password:** `password`

> **Peringatan Keamanan:** Segera ubah password admin melalui menu profil di dalam dashboard setelah login jika Anda berencana mem-publish website ini (Production).

## 🛡️ Standar Keamanan (Security)
Website ini mengimplementasikan lapisan keamanan bawaan Laravel:
- Middleware `auth` & `admin` untuk melindungi akses rute (Dashboard).
- `throttle:5,1` Rate limiting untuk formulir publik (Lapor) guna mencegah spamming.
- Validasi unggahan file untuk membatasi ukuran maksimal (2MB) dan jenis ekstensi (hanya JPG, JPEG, PNG).
- Proteksi CSRF (Cross-Site Request Forgery) pada seluruh metode input data.
- Enkripsi password menggunakan `bcrypt`.

---
*Dikembangkan untuk Program KKN Universitas & Dedikasi kepada Masyarakat Desa Tutur.*
