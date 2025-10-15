<?php

namespace App\Http\Controllers;

use App\Models\VisiMisi;

use Illuminate\Http\Request;

class VisiMisiController extends Controller
{
    public function index()
    {
        $data = VisiMisi::first();
        return view('visi_misi.index', compact('data'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'visi' => 'required',
            'misi' => 'required',
        ]);

        $data = VisiMisi::first();
        if (!$data) {
            $data = new VisiMisi();
        }

        $data->visi = $request->visi;
        $data->misi = $request->misi;
        $data->save();

        return redirect()->back()->with('success', 'Visi & Misi berhasil diperbarui');
    }
}