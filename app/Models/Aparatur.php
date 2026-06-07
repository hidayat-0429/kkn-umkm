<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Aparatur extends Model
{
    use HasFactory;
    
    protected $fillable = ['nama', 'jabatan', 'level', 'foto'];
}
