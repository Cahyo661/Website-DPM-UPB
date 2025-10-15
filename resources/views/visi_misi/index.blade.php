@extends('layouts.admin')

@section('main-content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">{{ __('Visi & Misi DPM') }}</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('visi-misi.update') }}" method="POST">
                @csrf
                @method('PUT')
        
                <div class="form-group mb-3">
                    <label>Visi</label>
                    <textarea name="visi" class="form-control" rows="4" required>{{ old('visi', $data->visi ?? '') }}</textarea>
                </div>
        
                <div class="form-group mb-3">
                    <label>Misi</label>
                    <textarea name="misi" class="form-control" rows="6" required>{{ old('misi', $data->misi ?? '') }}</textarea>
                </div>
        
                <button type="submit" class="btn btn-primary">Simpan</button>
            </form>

        </div>
    </div>
</div>
@endsection