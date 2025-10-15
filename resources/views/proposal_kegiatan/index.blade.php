@extends('layouts.admin')

@section('title', 'DPM | Proposal Kegiatan ORMAWA')

@section('main-content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">{{ __('Daftar Proposal Kegiatan Oganisasi Mahasiswa') }}</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <select name="organisasi" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Semua Organisasi --</option>
                    @foreach ($organisasiList as $org)
                        <option value="{{ $org }}" {{ request('organisasi') == $org ? 'selected' : '' }}>
                        {{ $org }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">Organisasi</th>
                            <th class="text-center">Nama Kegiatan</th>
                            <th class="text-center">Nama Ketua</th>
                            <th class="text-center">Program Studi</th>
                            <th class="text-center">NIM</th>
                            <th class="text-center">No. HP</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">File Proposal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($proposal as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">{{ $item->nama_organisasi }}</td>
                            <td class="text-center">{{ $item->nama_kegiatan }}</td>
                            <td class="text-center">{{ $item->nama_ketua }}</td>
                            <td class="text-center">{{ $item->prodi }}</td>
                            <td class="text-center">{{ $item->nim }}</td>
                            <td class="text-center">{{ $item->no_hp }}</td>
                            <td class="text-center">{{ $item->tanggal_pelaksanaan }}</td>
                            <td class="text-center">
                                @if ($item->file_proposal)
                                <a href="{{ route('proposal-kegiatan.download', $item->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">Download</a>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('proposal-kegiatan.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('proposal-kegiatan.destroy', $item->id) }}" method="POST" style="display:inline-block;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach

                        @if($proposal->isEmpty())
                        <tr><td colspan="9" class="text-center text-muted">Belum ada data proposal.</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection