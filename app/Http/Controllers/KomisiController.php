<?php

namespace App\Http\Controllers;

use App\Models\Komisi;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KomisiController extends Controller
{
    public function index()
    {
        $komisi = Komisi::all();
        
        return view('komisi.index', compact('komisi'));
    }

    public function create()
    {
        return view('komisi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_komisi' => 'required',
            'deskripsi' => 'nullable|string',
            'ketua' => 'required|string',
            'anggota' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['nama_komisi', 'deskripsi', 'ketua', 'anggota']);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $filename = time() . '_' . $foto->getClientOriginalName();
            $foto->storeAs('public/foto_komisi', $filename);
            $data['foto'] = $filename;
        }

        Komisi::create($data);

        return redirect()->route('komisi.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit($id)
    {
        $komisi = Komisi::findOrFail($id);
        return view('komisi.edit', compact('komisi'));
    }

    public function update(Request $request, $id)
    {
        $komisi = Komisi::findOrFail($id);

        $request->validate([
            'nama_komisi' => 'required',
            'deskripsi' => 'nullable|string',
            'ketua' => 'required|string',
            'anggota' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['nama_komisi', 'deskripsi', 'ketua', 'anggota']);

        if ($request->hasFile('foto')) {
            if ($komisi->foto && Storage::exists('public/foto_komisi/' . $komisi->foto)) {
                Storage::delete('public/foto_komisi/' . $komisi->foto);
            }
            $foto = $request->file('foto');
            $filename = time() . '_' . $foto->getClientOriginalName();
            $foto->storeAs('public/foto_komisi', $filename);
            $data['foto'] = $filename;
        }

        $komisi->update($data);

        return redirect()->route('komisi.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $komisi = Komisi::findOrFail($id);

        if ($komisi->foto && Storage::exists('public/foto_komisi/' . $komisi->foto)) {
            Storage::delete('public/foto_komisi/' . $komisi->foto);
        }

        $komisi->delete();

        return back()->with('success', 'Data berhasil dihapus.');
    }
}
