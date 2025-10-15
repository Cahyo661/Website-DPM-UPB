@extends('layouts.admin')

@section('title', 'DPM | Edit Proposal Kegiatan')

@section('main-content')
<div class="container py-4">
    <h1 class="h3 mb-4 text-gray-800">{{ __('Edit Proposal Kegiatan ORMAWA/UKM') }}</h1>
    
    <div class="card shadow">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('proposal-kegiatan.update', $proposal->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Organisasi</label>
                    <select name="nama_organisasi" class="form-control" required>
                        <option value="">-- Pilih Organisasi --</option>
                        @foreach (config('organisasi') as $key => $label)
                        <option value="{{ $key }}" {{ old('nama_organisasi', $proposal->nama_organisasi) == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" value="{{ $proposal->nama_kegiatan }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Nama Ketua</label>
                    <input type="text" name="nama_ketua" value="{{ $proposal->nama_ketua }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Prodi</label>
                    <input type="text" name="prodi" value="{{ $proposal->prodi }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>NIM</label>
                    <input type="text" name="nim" value="{{ $proposal->nim }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>No HP</label>
                    <input type="text" name="no_hp" value="{{ $proposal->no_hp }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Tanggal Pelaksanaan</label>
                    <input type="date" name="tanggal_pelaksanaan" value="{{ $proposal->tanggal_pelaksanaan }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>File Proposal (Kosongkan jika tidak ingin mengganti)</label>
                    <input type="file" name="file_proposal" class="form-control" accept=".pdf,.doc,.docx">
                    @if ($proposal->file_proposal)
                        <p class="mt-2">
                            File saat ini: <a href="{{ route('proposal-kegiatan.download', $proposal->id) }}" target="_blank">{{ $proposal->file_proposal }}</a>
                        </p>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('proposal-kegiatan.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection