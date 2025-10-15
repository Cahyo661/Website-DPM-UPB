@extends('layouts.admin')

@section('title', 'DPM | Edit Keaktifan Organisasi')

@section('main-content')
<div class="container">
  <h1 class="h3 mb-4 text-gray-800">{{ __('Edit Data Keaktifan Organisasi Mahasiswa') }}</h1>

  <div class="card shadow">
    <div class="card-body">
      <form action="{{ route('keaktifan.update', $keaktifan_organisasi->id) }}" method="POST">
        @csrf
        @method('PUT')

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
          <input type="text" name="nama_kegiatan" class="form-control" value="{{ $keaktifan_organisasi->nama_kegiatan }}" required>
        </div>

        <div class="mb-3">
          <label>Nama Ketua</label>
          <input type="text" name="nama_ketua" class="form-control" value="{{ $keaktifan_organisasi->nama_ketua }}" required>
        </div>

        <div class="mb-3">
          <label>Program Studi</label>
          <input type="text" name="prodi" class="form-control" value="{{ $keaktifan_organisasi->prodi }}" required>
        </div>

        <div class="mb-3">
          <label>NIM</label>
          <input type="text" name="nim" class="form-control" value="{{ $keaktifan_organisasi->nim }}" required>
        </div>

        <div class="mb-3">
          <label>No. HP</label>
          <input type="text" name="no_hp" class="form-control" value="{{ $keaktifan_organisasi->no_hp }}" required>
        </div>

        <div class="mb-3">
          <label>Tanggal Pelaksanaan</label>
          <input type="date" name="tanggal_pelaksana" class="form-control" value="{{ $keaktifan_organisasi->tanggal_pelaksana }}" required>
        </div>

        <div class="mb-3">
          <label>Foto Dokumentasi (opsional)</label>
          <input type="file" name="foto_dokumentasi" class="form-control" accept="image/*">
          @if (isset($keaktifan->foto_dokumentasi))
              <div class="mt-2">
                  <img src="{{ asset('storage/keaktifan_foto/' . $keaktifan->foto_dokumentasi) }}" width="150" alt="Dokumentasi">
              </div>
          @endif
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('keaktifan.index') }}" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>
</div>
@endsection