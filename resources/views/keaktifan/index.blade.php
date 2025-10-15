@extends('layouts.admin')

@section('title', 'DPM | Keaktifan ORMAWA')

@section('main-content')
<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800">{{ __('Data Keaktifan Organisasi Mahasiswa') }}</h1>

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
              <th class="text-center">Ketua</th>
              <th class="text-center">Program Studi</th>
              <th class="text-center">NIM</th>
              <th class="text-center">No. HP</th>
              <th class="text-center">Tanggal</th>
              <th class="text-center">Dokumentasi</th>
              <th class="text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($keaktifan_organisasi as $item)
            <tr>
              <td class="text-center">{{ $loop->iteration }}</td>
              <td class="text-center">{{ $item->nama_organisasi }}</td>
              <td class="text-center">{{ $item->nama_kegiatan }}</td>
              <td class="text-center">{{ $item->nama_ketua }}</td>
              <td class="text-center">{{ $item->prodi }}</td>
              <td class="text-center">{{ $item->nim }}</td>
              <td class="text-center">{{ $item->no_hp }}</td>
              <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_pelaksana)->format('d M Y') }}</td>
              <td class="text-center">
                  @if ($item->foto_dokumentasi)
                    <img src="{{ asset('storage/keaktifan_foto/' . $item->foto_dokumentasi) }}" width="100">
                  @else
                    <span class="text-muted">Tidak ada dokumentasi.</span>
                  @endif
              </td>
              <td class="text-center">
                <a href="{{ route('keaktifan.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('keaktifan.destroy', $item->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus data ini?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="9" class="text-center text-muted">Belum ada data keaktifan.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection