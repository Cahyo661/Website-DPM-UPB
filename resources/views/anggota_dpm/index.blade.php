@extends('layouts.admin')

@section('title', 'DPM | Daftar Anggota')

@section('main-content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">{{ __('Daftar Anggota DPM') }}</h1>

    <a href="{{ route('anggota-dpm.create') }}" class="btn btn-primary mb-3">Tambah Anggota</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">Foto</th>
                            <th class="text-center">Nama</th>
                            <th class="text-center">Jabatan</th>
                            <th class="text-center">Fakultas</th>
                            <th class="text-center">Program Studi</th>
                            <th class="text-center">Semester</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($anggota as $a)
                            <tr>
                                <td class="text-center">
                                    @if ($a->foto)
                                        <img src="{{ asset('storage/foto_anggota/' . $a->foto) }}" width="100">
                                    @else
                                        <span class="text-muted">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $a->nama }}</td>
                                <td class="text-center">{{ $a->jabatan }}</td>
                                <td class="text-center">{{ $a->fakultas }}</td>
                                <td class="text-center">{{ $a->prodi }}</td>
                                <td class="text-center">{{ $a->semester }}</td>
                                <td class="text-center">
                                    <a href="{{ route('anggota-dpm.edit', $a->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('anggota-dpm.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        @if ($anggota->isEmpty())
                            <tr><td colspan="4" class="text-center">Belum ada data</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection