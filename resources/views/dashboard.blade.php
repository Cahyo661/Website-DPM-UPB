@extends('layouts.admin')

@section('title', 'DPM | Dashboard')

@section('main-content')

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">{{ __('Selamat Datang,') }} {{ Auth::user()->name }}!</h1>

@if (session('success'))
<div class="alert alert-success border-left-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

@if (session('status'))
<div class="alert alert-success border-left-success" role="alert">
    {{ session('status') }}
</div>
@endif

<!-- Row Statistik -->
<div class="row">
    <!-- Users -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Users</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $widget['users'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-tie fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Anggota DPM -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Anggota DPM</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $widget['anggota'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Aspirasi Masuk -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Aspirasi Masuk</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $widget['aspirasi'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-envelope fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Aspirasi Menunggu -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Belum Diproses</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $widget['aspirasi_menunggu'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Isu Kampus -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Isu Kampus</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $widget['isu'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bullhorn fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Keaktifan Organisasi -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-secondary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Keaktifan ORMAWA</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $widget['keaktifan'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- LPJ Organisasi -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-dark shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">LPJ ORMAWA</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $widget['lpj-organisasi'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-alt fa-2x text-dark"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Proposal Organisasi -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Proposal ORMAWA</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $widget['proposal-kegiatan'] }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-archive fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Aspirasi Terbaru -->
<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            Aspirasi Baru (Menunggu)
            @if ($aspirasiBaru = \App\Models\AspirasiMahasiswa::where('status', 'Menunggu')->latest()->take(5)->get() and $aspirasiBaru->count())
                <span class="badge badge-danger ml-2">{{ $aspirasiBaru->count() }}</span>
            @endif
        </h6>
        <a href="{{ route('aspirasi.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body">
        @if ($aspirasiBaru->count())
        <ul class="list-group">
            @foreach ($aspirasiBaru as $asp)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <strong>{{ $asp->nama }}</strong><br>
                    <small class="text-muted">{{ Str::limit($asp->aspirasi, 60) }} | {{ $asp->created_at->format('d M Y H:i') }}</small>
                </div>
                <a href="{{ route('aspirasi.index') }}" class="btn btn-sm btn-outline-secondary">Lihat</a>
            </li>
            @endforeach
        </ul>
        @else
        <p class="text-muted mb-0">Tidak ada aspirasi baru.</p>
        @endif
    </div>
</div>

@endsection