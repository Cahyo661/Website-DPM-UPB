<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProposalKegiatan extends Model
{
    use HasFactory;

    protected $table = 'proposal_kegiatan';

    protected $fillable = ['nama_organisasi', 'nama_kegiatan', 'nama_ketua', 'prodi', 'nim', 'no_hp', 'tanggal_pelaksanaan', 'file_proposal'];
}
