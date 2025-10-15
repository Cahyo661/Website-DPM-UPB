<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProposalKegiatan;
use Illuminate\Support\Facades\Storage;

class ProposalKegiatanController extends Controller
{
    public function index(Request $request)
    {
        $query = ProposalKegiatan::query();

        if ($request->filled('organisasi')) {
            $query->where('nama_organisasi', $request->organisasi);
        }

        $proposal = $query->latest()->get();
        $organisasiList = ProposalKegiatan::select('nama_organisasi')->distinct()->pluck('nama_organisasi');

        return view('proposal_kegiatan.index', compact('proposal', 'organisasiList'));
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
            'tanggal_pelaksanaan' => 'required|date',
            'file_proposal' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        $file = $request->file('file_proposal');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('public/proposal', $filename);

        ProposalKegiatan::create([
            'nama_organisasi' => $request->nama_organisasi,
            'nama_kegiatan' => $request->nama_kegiatan,
            'nama_ketua' => $request->nama_ketua,
            'prodi' => $request->prodi,
            'nim' => $request->nim,
            'no_hp' => $request->no_hp,
            'tanggal_pelaksanaan' => $request->tanggal_pelaksanaan,
            'file_proposal' => $filename,
        ]);

        return redirect()->back()->with('success', 'Proposal berhasil dikirim.');
    }

    public function edit($id)
    {
        $proposal = ProposalKegiatan::findOrFail($id);
        return view('proposal_kegiatan.edit', compact('proposal'));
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
            'tanggal_pelaksanaan' => 'required|date',
            'file_proposal' => 'nullable|mimes:pdf,doc,docx|max:2048',
        ]);

        $proposal = ProposalKegiatan::findOrFail($id);

        $data = $request->only([
            'nama_organisasi', 'nama_kegiatan', 'nama_ketua',
            'prodi', 'nim', 'no_hp', 'tanggal_pelaksanaan'
        ]);

        if ($request->hasFile('file_proposal')) {
            if ($proposal->file_proposal && Storage::exists('public/proposal/' . $proposal->file_proposal)) {
                Storage::delete('public/proposal/' . $proposal->file_proposal);
            }

            $file = $request->file('file_proposal');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/proposal', $filename);
            $data['file_proposal'] = $filename;
        }

        $proposal->update($data);

        return redirect()->route('proposal-kegiatan.index')->with('success', 'Data Proposal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $proposal = ProposalKegiatan::findOrFail($id);

        if ($proposal->file_proposal && Storage::exists('public/proposal/' . $proposal->file_proposal)) {
            Storage::delete('public/proposal/' . $proposal->file_proposal);
        }

        $proposal->delete();

        return redirect()->back()->with('success', 'Data Proposal berhasil dihapus.');
    }

    public function download($id)
    {
        $proposal = ProposalKegiatan::findOrFail($id);
        $path = 'public/proposal/' . $proposal->file_proposal;

        if (Storage::exists($path)) {
            return Storage::download($path, $proposal->file_proposal);
        }

        return back()->with('error', 'File tidak ditemukan.');
    }
}