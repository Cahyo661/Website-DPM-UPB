@extends('layouts.app')

@section('title', 'DPM | Form Pengajuan Proposal Kegiatan ORMAWA/UKM')

@section('content')
<div class="container py-5">
    <div class="card shadow">
		<div class="card-body">
			<h2 class="text-center mb-4">{{ __('Form Pengajuan Proposal Kegiatan ORMAWA/UKM Periode 2025/2026') }}</h2>

			@if(session('success'))
				<div class="alert alert-success">{{ session('success') }}</div>
			@endif

			<form action="{{ route('proposal-kegiatan.store') }}" method="POST" enctype="multipart/form-data">
				@csrf

                <div class="mb-3">
                    <label>Nama Organisasi</label>
                    <select name="nama_organisasi" class="form-control" required>
                        <option value="">-- Pilih Organisasi --</option>
                        @foreach (config('organisasi') as $key => $label)
                        <option value="{{ $key }}" {{ old('nama_organisasi', $proposal->nama_organisasi ?? '') == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>

				<div class="mb-3">
					<label>Nama Kegiatan</label>
					<input type="text" name="nama_kegiatan" class="form-control" value="{{ old('nama_kegiatan') }}" required>
				</div>

				<div class="mb-3">
					<label>Nama Ketua</label>
					<input type="text" name="nama_ketua" class="form-control" value="{{ old('nama_ketua') }}" required>
				</div>

				<div class="mb-3">
					<label>Program Studi</label>
					<input type="text" name="prodi" class="form-control" value="{{ old('prodi') }}" required>
				</div>

				<div class="mb-3">
					<label>NIM</label>
					<input type="text" name="nim" class="form-control" value="{{ old('nim') }}" required>
				</div>

				<div class="mb-3">
					<label>No. HP</label>
					<input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
				</div>

				<div class="mb-3">
					<label>Tanggal Pelaksanaan</label>
					<input type="date" name="tanggal_pelaksanaan" class="form-control" value="{{ old('tanggal_pelaksanaan') }}" required>
				</div>

				<div class="mb-3">
					<label>Upload Proposal yang sudah di Tanda Tangani (PDF/DOC)</label>
					<input type="file" name="file_proposal" class="form-control" accept=".pdf,.doc,.docx" required>
				</div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary">Kirim Proposal</button>
                </div>
			</form>
		</div>
    </div>
</div>
@endsection