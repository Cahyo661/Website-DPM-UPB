<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LPJKegiatan extends Model
{
    use HasFactory;

    protected $table = 'lpj_kegiatan';

    protected $fillable = ['nama_organisasi', 'nama_kegiatan', 'no_hp', 'tanggal_pelaksanaan', 'file_lpj'];
}
