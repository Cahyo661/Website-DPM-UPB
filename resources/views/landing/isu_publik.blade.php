@extends('layouts.app')

@section('title', 'DPM | Isu Kampus Publik')

@section('content')
<div class="container">
    <h4>{{ __('Informasi Isu') }} {{ isset($kategori) ? $kategori : 'Kampus & Luar Kampus' }}</h4>

    <div class="mb-3">
        <a href="{{ route('isu_publik') }}" class="btn btn-sm btn-outline-secondary">Semua</a>
        <a href="{{ route('isu_publik.kategori', 'Kampus') }}" class="btn btn-sm btn-outline-primary">Kampus</a>
        <a href="{{ route('isu_publik.kategori', 'Luar Kampus') }}" class="btn btn-sm btn-outline-primary">Luar Kampus</a>
    </div>

    @forelse ($isu as $i)
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">{{ $i->judul }}</h5>
                <p class="card-text">{!! $i->isi !!}</p>
                <small class="text-muted">
                    Kategori: <strong>{{ $i->kategori }}</strong> • 
                    {{ $i->created_at->format('d M Y') }}
                </small>
            </div>
        </div>
    @empty
        <div class="alert alert-info">Belum ada isu yang ditampilkan.</div>
    @endforelse
</div>
@endsection