<?php

namespace App\Http\Controllers;

use App\Models\AnggotaDpm;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnggotaDpmController extends Controller
{
    public function index()
    {
        $anggota = AnggotaDpm::all();

        return view('anggota_dpm.index', compact('anggota'));
    }

    public function create()
    {
        return view('anggota_dpm.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'jabatan' => 'required|string|max:100',
            'fakultas' => 'required|string|max:100',
            'prodi' => 'required|string|max:100',
            'semester' => 'required|string|max:10',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['nama', 'jabatan', 'fakultas', 'prodi', 'semester']);

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFile = time() . '.' . $foto->getClientOriginalExtension();
            $foto->storeAs('foto_anggota', $namaFile, 'public');
            $data['foto'] = $namaFile;        }

        AnggotaDpm::create($data);

        return redirect()->route('anggota-dpm.index')->with('success', 'Data berhasil disimpan!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $anggota = AnggotaDpm::findOrFail($id);
        return view('anggota_dpm.edit', compact('anggota'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'jabatan' => 'required|string|max:100',
            'fakultas' => 'required|string|max:100',
            'prodi' => 'required|string|max:100',
            'semester' => 'required|string|max:10',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $anggota = AnggotaDpm::findOrFail($id);

        $data = [
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'fakultas' => $request->fakultas,
            'prodi' => $request->prodi,
            'semester' => $request->semester,
        ];

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFile = time() . '.' . $foto->getClientOriginalExtension();
            $foto->storeAs('foto_anggota', $namaFile, 'public');

            if ($anggota->foto && Storage::disk('public')->exists('foto_anggota/' . $anggota->foto)) {
                Storage::disk('public')->delete('foto_anggota/' . $anggota->foto);
            }

            $data['foto'] = $namaFile;
        }

        $anggota->update($data);

        return redirect()->route('anggota-dpm.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $anggota = AnggotaDpm::findOrFail($id);

        // Hapus foto dari storage jika ada
        if ($anggota->foto && Storage::disk('public')->exists('foto_anggota/' . $anggota->foto)) {
            Storage::disk('public')->delete('foto_anggota/' . $anggota->foto);
        }

        $anggota->delete();

        return redirect()->route('anggota-dpm.index')->with('success', 'Data berhasil dihapus');
    }
}
