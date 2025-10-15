<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $users = User::count();

        $widget = [
            'users' => $users,
            //...
            'anggota' => \App\Models\AnggotaDpm::count(),
            'aspirasi' => \App\Models\AspirasiMahasiswa::count(),
            'aspirasi_menunggu' => \App\Models\AspirasiMahasiswa::where('status', 'Menunggu')->count(),
            'isu' => \App\Models\IsuKampus::count(),
            'keaktifan' => \App\Models\KeaktifanOrganisasi::count(),
            'lpj-organisasi' => \App\Models\LPJKegiatan::count(),
            'proposal-kegiatan' => \App\Models\ProposalKegiatan::count(),
        ];

        return view('dashboard', compact('widget'));
    }
}
