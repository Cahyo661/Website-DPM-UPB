@extends('layouts.admin')

@section('title', 'DPM | Isu Kampus')

@section('main-content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">{{ __('Daftar Isu Kampus & Luar Kampus') }}</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('isu-kampus.create') }}" class="btn btn-primary mb-3">Tambah Isu</a>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">Judul</th>
                            <th class="text-center">Isi</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($isu as $i)
                            <tr>
                                <td class="text-center">{{ $i->judul }}</td>
                                <td class="text-center">{!! $i->isi !!}</td>
                                <td class="text-center"><span class="badge bg-info">{{ $i->kategori }}</span></td>
                                <td class="text-center">{{ $i->created_at->format('d M Y') }}</td>
                                <td class="text-center">
                                    <form action="{{ route('isu-kampus.destroy', $i->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada isu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection