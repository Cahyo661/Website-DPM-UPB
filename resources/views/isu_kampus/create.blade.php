@extends('layouts.admin')

@section('title', 'DPM | Tambah Isu')

@section('main-content')
<div class="container">
    <h1 class="h3 mb-4 text-gray-800">{{ __('Tambah Isu Kampus / Luar Kampus') }}</h1>

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('isu-kampus.store') }}" method="POST">
                @csrf
        
                <div class="form-group mb-3">
                    <label>Judul</label>
                    <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
                </div>
        
                <div class="form-group mb-3">
                    <label>Isi Isu</label>
                    <textarea id="summernote" name="isi" class="form-control" value="{{ old('isi') }}" required></textarea>
                </div>
        
                <div class="form-group mb-3">
                    <label>Kategori</label>
                    <select name="kategori" class="form-select" value="{{ old('kategori') }}" required>
                        <option value="">Pilih</option>
                        <option value="Kampus">Kampus</option>
                        <option value="Luar Kampus">Luar Kampus</option>
                    </select>
                </div>
        
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('isu-kampus.index') }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>
@endsection