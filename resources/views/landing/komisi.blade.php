@extends('layouts.app')

@section('title', 'DPM | Komisi DPM')

@section('content')
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-4">{{ __('Struktur Komisi DPM') }}</h2>

        <div class="row">
            @foreach ($komisiList as $komisi)
            <div class="col-md-6 mb-4">
                <div class="card shadow h-100">
                    @if($komisi->foto)
                    <img src="{{ asset('storage/foto_komisi/' . $komisi->foto) }}" class="card-img-top" alt="Foto Komisi">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $komisi->nama_komisi }}</h5>
                        <p><strong>Ketua:</strong> {{ $komisi->ketua }}</p>
                        <p><strong>Anggota:</strong> {{ $komisi->anggota }}</p>
                        <p>{{ $komisi->deskripsi }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection