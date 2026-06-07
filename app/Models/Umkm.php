<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    use HasFactory;

    // Tambahkan baris ini jika nama tabel di database Anda bukan "umkms" (opsional)
    // protected $table = 'umkm';

    // INI KUNCI UTAMANYA: Daftarkan semua kolom yang boleh diisi dari form
    protected $fillable = [
        'nama_umkm',
        'pemilik',
        'kategori',
        'deskripsi',
        'alamat',
        'whatsapp',
        'foto',
        'sosmed_link',
    ];
}