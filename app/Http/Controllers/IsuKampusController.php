<?php

namespace App\Http\Controllers;

use App\Models\IsuKampus;

use Illuminate\Http\Request;

class IsuKampusController extends Controller
{
    public function index()
    {
        $isu = IsuKampus::latest()->get();
        return view('isu_kampus.index', compact('isu'));
    }

    public function create()
    {
        return view('isu_kampus.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => 'required|in:Kampus,Luar Kampus',
        ]);

        IsuKampus::create($request->all());

        return redirect()->route('isu-kampus.index')->with('success', 'Isu berhasil ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        $isu = IsuKampus::findOrFail($id);
        $isu->delete();

        return redirect()->route('isu-kampus.index')->with('success', 'Isu berhasil dihapus');
    }
}
