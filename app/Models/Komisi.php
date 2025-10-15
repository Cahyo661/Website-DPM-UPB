<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Komisi extends Model
{
    use HasFactory;

    protected $table = 'komisi';

    protected $fillable = ['nama_komisi', 'deskripsi', 'ketua', 'anggota', 'foto'];
}
