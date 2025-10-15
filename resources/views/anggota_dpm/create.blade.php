@extends('layouts.admin')

@section('title', 'DPM | Tambah Anggota')

@section('main-content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">{{ __('Tambah Data Anggota DPM') }}</h1>

    <a href="{{ route('anggota-dpm.index') }}" class="btn btn-secondary mb-3">← Kembali</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('anggota-dpm.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Nama Anggota</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
                </div>

                <div class="form-group">
                    <label>Jabatan</label>
                    <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan') }}" required>
                </div>

                <div class="form-group">
                    <label>Fakultas</label>
                    <input type="text" name="fakultas" class="form-control" value="{{ old('fakultas') }}" required>
                </div>

                <div class="form-group">
                    <label>Program Studi</label>
                    <input type="text" name="prodi" class="form-control" value="{{ old('prodi') }}" required>
                </div>

                <div class="form-group">
                    <label>Semester</label>
                    <input type="text" name="semester" class="form-control" value="{{ old('semester') }}" required>
                </div>

                <div class="form-group">
                    <label>Foto (opsional)</label>
                    <input type="file" name="foto" class="form-control-file">
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>
        </div>
    </div>
</div>
@endsection