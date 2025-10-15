<?php

namespace App\Http\Controllers;

use App\Models\LPJKegiatan;

use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;

class LPJKegiatanController extends Controller
{
    public function index(Request $request)
    {
        $query = LPJKegiatan::query();

        if ($request->filled('organisasi')) {
            $query->where('nama_organisasi', $request->organisasi);
        }

        $lpj = $query->latest()->get();

        $organisasiList = LPJKegiatan::select('nama_organisasi')->distinct()->pluck('nama_organisasi');

        return view('lpj_organisasi.index', compact('lpj', 'organisasiList'));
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
            'no_hp' => 'required',
            'tanggal_pelaksanaan' => 'required|date',
            'file_lpj' => 'required|mimes:pdf,docx,doc|max:2048',
        ]);

        $file = $request->file('file_lpj');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('public/lpj', $filename);

        LPJKegiatan::create([
            'nama_organisasi' => $request->nama_organisasi,
            'nama_kegiatan' => $request->nama_kegiatan,
            'no_hp' => $request->no_hp,
            'tanggal_pelaksanaan' => $request->tanggal_pelaksanaan,
            'file_lpj' => $filename,
        ]);

        return redirect()->route('lpj_create')->with('success', 'Laporan berhasil dikirim.');
    }

    public function show(LPJKegiatan $lPJKegiatan)
    {
        //
    }

    public function edit($id)
    {
        $lpj = LPJKegiatan::findOrFail($id);

        return view('lpj_organisasi.edit', compact('lpj'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_organisasi' => 'required',
            'nama_kegiatan' => 'required',
            'no_hp' => 'required',
            'tanggal_pelaksanaan' => 'required|date',
            'file_lpj' => 'nullable|mimes:pdf,docx,doc|max:2048',
        ]);

        $lpj = LPJKegiatan::findOrFail($id);

        $data = [
            'nama_organisasi' => $request->nama_organisasi,
            'nama_kegiatan' => $request->nama_kegiatan,
            'no_hp' => $request->no_hp,
            'tanggal_pelaksanaan' => $request->tanggal_pelaksanaan,
        ];

        if ($request->hasFile('file_lpj')) {
            
            $file = $request->file('file_lpj');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/lpj', $filename);

            if ($lpj->file_lpj && Storage::exists('public/lpj/' . $lpj->file_lpj)) {
                Storage::delete('public/lpj/' . $lpj->file_lpj);
            }

            $data['file_lpj'] = $filename;
        }

        $lpj->update($data);

        return redirect()->route('lpj-organisasi.index')->with('success', 'Data Laporan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $lpj = LPJKegiatan::findOrFail($id);

        if ($lpj->file_lpj && Storage::exists('public/lpj/' . $lpj->file_lpj)) {
            Storage::delete('public/lpj/' . $lpj->file_lpj);
        }

        $lpj->delete();

        return redirect()->back()->with('success', 'Data Laporan berhasil dihapus.');
    }

    public function download($id)
    {
        $lpj = LPJKegiatan::findOrFail($id);

        $filePath = 'public/lpj/' . $lpj->file_lpj;

        if (Storage::exists($filePath)) {
            return Storage::download($filePath, $lpj->file_lpj);
        }

        return back()->with('error', 'File tidak ditemukan.');
    }
}
