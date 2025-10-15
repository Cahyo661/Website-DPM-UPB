@extends('layouts.admin')

@section('title', 'DPM | Tambah Komisi')

@section('main-content')
<div class="container py-4">
    <h1 class="h3 mb-4 text-gray-800">{{ __('Tambah Data KOMISI') }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('komisi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="nama_komisi" class="form-label">Nama Komisi</label>
                    <select name="nama_komisi" class="form-control" required>
                        <option value="">-- Pilih Komisi --</option>
                        @foreach (['Komisi A', 'Komisi B', 'Komisi C', 'Komisi D'] as $komisi)
                            <option value="{{ $komisi }}" {{ old('nama_komisi') == $komisi ? 'selected' : '' }}>{{ $komisi }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="ketua" class="form-label">Nama Ketua Komisi</label>
                    <input type="text" name="ketua" class="form-control" value="{{ old('ketua') }}" required>
                </div>

                <div class="mb-3">
                    <label for="anggota" class="form-label">Daftar Anggota (pisahkan dengan koma)</label>
                    <textarea name="anggota" class="form-control" rows="3" required>{{ old('anggota') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="foto" class="form-label">Upload Foto Anggota/Ketua</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('komisi.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection