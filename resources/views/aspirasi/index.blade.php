@extends('layouts.admin')

@section('title', 'DPM | Aspirasi Mahasiswa')

@section('main-content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">{{ __('Daftar Aspirasi Mahasiswa') }}</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('aspirasi.index') }}" class="mb-3 d-flex align-items-center">
        <select name="status" onchange="this.form.submit()" class="form-select w-auto">
            <option value="">Semua</option>
            <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
            <option value="Diterima" {{ request('status') == 'Diterima' ? 'selected' : '' }}>Diterima</option>
        </select>
    </form>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th class="text-center">Nama</th>
                            <th class="text-center">NIM</th>
                            <th class="text-center">Aspirasi</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Tanggal</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($aspirasi as $a)
                            <tr>
                                <td class="text-center">{{ $a->nama }}</td>
                                <td class="text-center">{{ $a->nim }}</td>
                                <td class="text-center">{{ $a->aspirasi }}</td>
                                <td class="text-center">
                                    @if ($a->status == 'Menunggu')
                                        <form action="{{ route('aspirasi.setujui', $a->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                                        </form>
                                    @else
                                        <span class="badge bg-success">{{ $a->status }}</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $a->created_at->format('d M Y') }}</td>
                                <td class="text-center">
                                    <form action="{{ route('aspirasi.destroy', $a->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus aspirasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Tidak ada data aspirasi untuk status ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection