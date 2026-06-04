<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    // Jika nama tabel di databasemu adalah 'pengaduan' (bukan 'pengaduans'), aktifkan baris di bawah ini:
    // protected $table = 'pengaduan';

    /**
     * Kolom yang diizinkan untuk mass assignment.
     * Laravel akan otomatis membuang [_token] karena tidak terdaftar di sini.
     */
    protected $fillable = [
        'nama',
        'nomor_hp',
        'isi_laporan',
        'status', 
    ];
}