<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AspirasiMahasiswa extends Model
{
    use HasFactory;

    protected $table = 'aspirasi_mahasiswa';

    protected $fillable = ['nama', 'nim', 'fakultas', 'prodi', 'aspirasi', 'status'];
}
