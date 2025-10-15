@extends('layouts.admin')

@section('title', 'DPM | Edit Anggota')

@section('main-content')
<div class="container">
    <h1 class="h3 mb-4 text-gray-800">{{ __('Edit Data Anggota DPM') }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Ups!</strong> Ada masalah dengan input kamu.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('anggota-dpm.update', $anggota->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $anggota->nama) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label>Jabatan</label>
                    <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $anggota->jabatan) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label>Fakultas</label>
                    <input type="text" name="fakultas" class="form-control" value="{{ old('fakultas', $anggota->fakultas) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label>Program Studi</label>
                    <input type="text" name="prodi" class="form-control" value="{{ old('prodi', $anggota->prodi) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label>Semester</label>
                    <input type="text" name="semester" class="form-control" value="{{ old('semester', $anggota->semester) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label>Foto Baru (opsional)</label>
                    <input type="file" name="foto" class="form-control">
                    @if ($anggota->foto)
                        <div class="mt-2">
                            <label>Foto Saat Ini:</label><br>
                            <img src="{{ asset('storage/foto_anggota/' . $anggota->foto) }}" width="100">
                        </div>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('anggota-dpm.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection