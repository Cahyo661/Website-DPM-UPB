@extends('layouts.admin')

@section('title', 'DPM | Daftar Komisi')

@section('main-content')
<div class="container fluid">
    <h1 class="h3 mb-4 text-gray-800">{{ __('KOMISI') }}</h1>

    <a href="{{ route('komisi.create') }}" class="btn btn-primary mb-3">Tambah Komisi</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @foreach ($komisi as $item)
        <div class="card shadow">
            <div class="card mb-3">
                <div class="card-body d-flex">
                    <img src="{{ asset('storage/foto_komisi/' . $item->foto) }}" width="100" class="mr-4" alt="Foto Komisi">
                    <div>
                        <h5>{{ $item->nama_komisi }} - Ketua: {{ $item->ketua }}</h5>
                        <p>{{ $item->deskripsi }}</p>
                        <strong>Anggota:</strong>
                        <p>{{ $item->anggota }}</p>
                        <a href="{{ route('komisi.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('komisi.destroy', $item->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Hapus komisi ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    @if ($komisi->isEmpty())
        <tr><td colspan="4" class="text-center">Belum ada data</td></tr>
    @endif

</div>
@endsection