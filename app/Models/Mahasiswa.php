<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // ← TAMBAH INI (3 baris)
    protected $fillable = [
        'nim',
        'nama', 
        'domisili'
    ];
}