<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IsuKampus extends Model
{
    use HasFactory;

    protected $table = 'isu_kampus';

    protected $fillable = ['judul', 'isi', 'kategori'];
}
