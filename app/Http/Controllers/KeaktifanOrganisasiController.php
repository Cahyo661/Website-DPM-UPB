<?php

namespace App\Http\Controllers;

use App\Models\KeaktifanOrganisasi;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KeaktifanOrganisasiController extends Controller
{
    public function index(Request $request)
    {
        $query = KeaktifanOrganisasi::query();

        if ($request->filled('organisasi')) {
            $query->where('nama_organisasi', $request->organisasi);
        }

        $keaktifan_organisasi = $query->latest()->get();

        $organisasiList = KeaktifanOrganisasi::select('nama_organisasi')->distinct()->pluck('nama_organisasi');

        return view('keaktifan.index', compact('keaktifan_organisasi', 'organisasiList'));
    }

        public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_organisasi' => 'required',
            'nama_kegiatan' => 'required',
            'nama_ketua' => 'required',
            'prodi' => 'required',
            'nim' => 'required',
            'no_hp' => 'required',
            'tanggal_pelaksana' => 'required|date',
            'foto_dokumentasi' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'nama_organisasi', 'nama_kegiatan', 'nama_ketua',
            'prodi', 'nim', 'no_hp', 'tanggal_pelaksana'
        ]);

        if ($request->hasFile('foto_dokumentasi')) {
            $foto = $request->file('foto_dokumentasi');
            $filename = time() . '_' . $foto->getClientOriginalName();
            $foto->storeAs('public/keaktifan_foto', $filename);
            $data['foto_dokumentasi'] = $filename;
        }

        KeaktifanOrganisasi::create($data);

        return redirect()->route('keaktifan_create')->with('success', 'Data berhasil dikirim.');
    }

    public function edit($id)
    {
        $keaktifan_organisasi = KeaktifanOrganisasi::findOrFail($id);

        return view('keaktifan.edit', compact('keaktifan_organisasi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_organisasi' => 'required',
            'nama_kegiatan' => 'required',
            'nama_ketua' => 'required',
            'prodi' => 'required',
            'nim' => 'required',
            'no_hp' => 'required',
            'tanggal_pelaksana' => 'required|date',
            'foto_dokumentasi' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $keaktifan = KeaktifanOrganisasi::findOrFail($id);

        $data = $request->only([
            'nama_organisasi', 'nama_kegiatan', 'nama_ketua',
            'prodi', 'nim', 'no_hp', 'tanggal_pelaksana'
        ]);

        if ($request->hasFile('foto_dokumentasi')) {

            if ($keaktifan->foto_dokumentasi && Storage::exists('public/keaktifan_foto/' . $keaktifan->foto_dokumentasi)) {
                Storage::delete('public/keaktifan_foto/' . $keaktifan->foto_dokumentasi);
            }

            $foto = $request->file('foto_dokumentasi');
            $filename = time() . '_' . $foto->getClientOriginalName();
            $foto->storeAs('public/keaktifan_foto', $filename);
            $data['foto_dokumentasi'] = $filename;
        }

        $keaktifan->update($data);

        return redirect()->route('keaktifan.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $keaktifan = KeaktifanOrganisasi::findOrFail($id);

        if ($keaktifan->foto_dokumentasi && Storage::exists('public/keaktifan_foto/' . $keaktifan->foto_dokumentasi)) {
            Storage::delete('public/keaktifan_foto/' . $keaktifan->foto_dokumentasi);
        }

        $keaktifan->delete();

        return back()->with('success', 'Data berhasil dihapus.');
    }
}
