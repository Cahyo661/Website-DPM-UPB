@extends('layouts.admin')

@section('title', 'DPM | Edit LPJ Kegiatan Organisasi')

@section('main-content')
<div class="container py-4">
    <h1 class="h3 mb-4 text-gray-800">{{ __('Edit Data Laporan Pertanggung Jawaban Kegiatan ORMAWA?UKM') }}</h1>
    
    <div class="card shadow">
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('lpj-organisasi.update', $lpj->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Nama Organisasi</label>
                    <select name="nama_organisasi" class="form-control" required>
                        <option value="">-- Pilih Organisasi --</option>
                        @foreach (config('organisasi') as $key => $label)
                        <option value="{{ $key }}" {{ old('nama_organisasi', $lpj->nama_organisasi ?? '') == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" value="{{ $lpj->nama_kegiatan }}" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label>No HP Ketua Panitia</label>
                    <input type="text" name="no_hp" value="{{ $lpj->no_hp }}" class="form-control" required>
                </div>
                
                <div class="mb-3">
                    <label>Tanggal Pelaksanaan</label>
                    <input type="date" name="tanggal_pelaksanaan" value="{{ $lpj->tanggal_pelaksanaan }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>File LPJ (Kosongkan jika tidak ingin mengganti)</label>
                    <input type="file" name="file_lpj" class="form-control" accept=".pdf,.doc,.docx">
                    @if ($lpj->file_lpj)
                        <p class="mt-2">
                            File saat ini:
                            <a href="{{ route('lpj-organisasi.download', $lpj->id) }}" target="_blank">{{ $lpj->file_lpj }}</a>
                        </p>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('lpj-organisasi.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection