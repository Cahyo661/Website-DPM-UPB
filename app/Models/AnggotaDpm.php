<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnggotaDpm extends Model
{
    use HasFactory;

    protected $table = 'anggota_dpm';

    protected $fillable = ['nama', 'jabatan', 'fakultas', 'prodi', 'semester', 'foto'];
}
