<?php

namespace App\Http\Controllers;

use App\Models\AspirasiMahasiswa;
use App\Models\IsuKampus;
use App\Models\VisiMisi;
use App\Models\AnggotaDpm;
use App\Models\KeaktifanOrganisasi;
use App\Models\LPJKegiatan;
use App\Models\ProposalKegiatan;
use App\Models\Komisi;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $komisiList = Komisi::all();
        $proposal = ProposalKegiatan::latest()->get();
        $lpj = LPJKegiatan::latest()->get();
        $keaktifan = KeaktifanOrganisasi::latest()->get();
        $aspirasi = AspirasiMahasiswa::latest()->take(3)->get();
        $isu = IsuKampus::latest()->take(3)->get();
        $visiMisi = VisiMisi::latest()->first();
        $anggota = AnggotaDpm::all();
        
        return view('landing.index', compact('aspirasi', 'isu', 'visiMisi', 'anggota', 'keaktifan', 'lpj', 'proposal', 'komisiList'));
    }

    // public function create()
    // {
    //     return view('landing.aspirasi_create');
    // }

    public function publik()
    {
        $isu = IsuKampus::latest()->get();

        return view('landing.isu_publik', compact('isu'));
    }

    public function publikByKategori($kategori)
    {
        $isu = IsuKampus::where('kategori', $kategori)->latest()->get();

        return view('landing.isu_publik', compact('isu', 'kategori'));
    }

    public function publikCreate()
    {
        return view('landing.keaktifan_create');
    }

    public function LPJCreate()
    {
        return view('landing.lpj_create');
    }

    public function ProposalCreate()
    {
        return view('landing.proposal_create');
    }

    public function komisiLanding()
    {
        $komisiList = Komisi::all();

        return view('landing.komisi', compact('komisiList'));
    }

}
