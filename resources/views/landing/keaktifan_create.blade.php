@extends('layouts.app')

@section('title', 'DPM | Form Keaktifan ORMAWA')

@section('content')
<div class="container py-4">
  <div class="card shadow">
    <div class="card-body">
      <h2 class="text-center mb-4">{{ __('Form Keaktifan ORMAWA') }}</h2>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
        @endif

      <form action="{{ route('keaktifan.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Nama Organisasi</label>
            <select name="nama_organisasi" class="form-control" required>
                <option value="">-- Pilih Organisasi --</option>
                @foreach (config('organisasi') as $key => $label)
                <option value="{{ $key }}" {{ old('nama_organisasi', $keaktifan_organisasi->nama_organisasi ?? '') == $key ? 'selected' : '' }}>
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
          <label>Nama Ketua</label>
          <input type="text" name="nama_ketua" class="form-control" value="{{ old('nama_ketua') }}" required>
        </div>
        
        <div class="mb-3">
          <label>Program Studi</label>
          <input type="text" name="prodi" class="form-control" value="{{ old('prodi') }}" required>
        </div>

        <div class="mb-3">
          <label>NIM</label>
          <input type="text" name="nim" class="form-control" value="{{ old('nim') }}" required>
        </div>

        <div class="mb-3">
          <label>No. HP</label>
          <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
        </div>

        <div class="mb-3">
          <label>Tanggal Pelaksanaan</label>
          <input type="date" name="tanggal_pelaksana" class="form-control" value="{{ old('tanggal_pelaksana') }}" required>
        </div>

        <div class="mb-3">
          <label>Dokumentasi Kegiatan (opsional)</label>
          <input type="file" name="foto_dokumentasi" class="form-control" accept="image/*">
          @if (isset($keaktifan->foto_dokumentasi))
              <div class="mt-2">
                  <img src="{{ asset('storage/keaktifan_foto/' . $keaktifan->foto_dokumentasi) }}" width="150" alt="Dokumentasi">
              </div>
          @endif
        </div>

        <div class="text-center mt-4">
          <button type="submit" class="btn btn-primary">Kirim Keaktifan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection