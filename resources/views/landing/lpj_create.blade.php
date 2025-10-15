@extends('layouts.app')

@section('title', 'DPM | Form Pengumpulan LPJ ORMAWA/UKM')

@section('content')
<div class="container py-5">
    <div class="card shadow">
        <div class="card-body">
            <h2 class="mb-4 text-center">{{ __('Form Pengumpulan Laporan Pertanggung Jawaban Kegiatan ORMAWA?UKM Periode 2025/2026') }}</h2>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('lpj-organisasi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label>Nama Organisasi</label>
                    <select name="nama_organisasi" class="form-control" required>
                        <option value="">-- Pilih Organisasi --</option>
                        @foreach (config('organisasi') as $key => $label)
                        <option value="{{ $key }}" {{ old('nama_organisasi', $lpjs->nama_organisasi ?? '') == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" class="form-control" value="{{ old('nama_kegiatan') }}" required>
                </div>
                
                <div class="mb-3">
                    <label>Nomor HP Ketua Panitia</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
                </div>
                
                <div class="mb-3">
                    <label>Tanggal Pelaksanaan</label>
                    <input type="date" name="tanggal_pelaksanaan" class="form-control" value="{{ old('tanggal_pelaksanaan') }}" required>
                </div>
                
                <div class="mb-3">
                    <label>Upload File LPJ yang sudah di Tanda Tangani (PDF/DOC)</label>
                    <input type="file" name="file_lpj" class="form-control" accept=".pdf,.doc,.docx" required>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary">Kirim LPJ</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection