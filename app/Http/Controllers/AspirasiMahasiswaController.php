<?php

namespace App\Http\Controllers;

use App\Models\AspirasiMahasiswa;

use Illuminate\Http\Request;

class AspirasiMahasiswaController extends Controller
{
    public function index()
    {
        $query = AspirasiMahasiswa::query();

        if (request('status')) {
            $query->where('status', request('status'));
        }

        $aspirasi = $query->latest()->get();
        
        return view('aspirasi.index', compact('aspirasi'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nim' => 'required|string|max:20',
            'fakultas' => 'required|string|max:100',
            'prodi' => 'required|string|max:100',
            'aspirasi' => 'required|string',
        ]);

        AspirasiMahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'fakultas' => $request->fakultas,
            'prodi' => $request->prodi,
            'aspirasi' => $request->aspirasi,
        ]);

        return redirect()->back()->with('success', 'Aspirasi kamu berhasil dikirim!');
    }

    public function setujui($id)
    {
        $aspirasi = AspirasiMahasiswa::findOrFail($id);
        $aspirasi->status = 'Diterima';
        $aspirasi->save();

        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi telah disetujui');
    }

    public function destroy($id)
    {
        $aspirasi = AspirasiMahasiswa::findOrFail($id);
        $aspirasi->delete();

        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil dihapus');
    }
}