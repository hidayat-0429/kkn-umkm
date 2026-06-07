<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wisata extends Model
{
    use HasFactory;

    protected $table = 'wisatas';
    
    protected $fillable = [
        'nama_wisata', 
        'kategori', 
        'deskripsi', 
        'jam_buka', 
        'harga', 
        'lokasi', 
        'foto',
        'video_url'
    ];
}