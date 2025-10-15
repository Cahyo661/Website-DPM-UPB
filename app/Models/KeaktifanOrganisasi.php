<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KeaktifanOrganisasi extends Model
{
    use HasFactory;

    protected $table = 'keaktifan_organisasi';

    protected $fillable = ['nama_organisasi', 'nama_kegiatan', 'nama_ketua', 'prodi', 'nim', 'no_hp', 'tanggal_pelaksana', 'foto_dokumentasi'];
}
