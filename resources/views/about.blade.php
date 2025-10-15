@extends('layouts.admin')

@section('title', 'DPM | Tentang Website')

@section('main-content')

<h1 class="h3 mb-4 text-gray-800">{{ __('Tentang Website') }}</h1>

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card shadow mb-4">
            <div class="card-body">

                <div class="text-center mb-4">
                    <img src="{{ asset('img/favicon.png') }}" class="rounded-circle shadow" alt="Logo DPM" style="height: 100px;">
                    <h4 class="mt-3 font-weight-bold">Website DPM FT Universitas Peradaban</h4>
                    <p class="text-muted">Sistem Informasi Aspirasi & Transparansi Organisasi Mahasiswa</p>
                </div>

                <p>Website ini dikembangkan sebagai media digital resmi <strong>Dewan Perwakilan Mahasiswa FT Universitas Peradaban</strong> untuk menyampaikan informasi organisasi, menjaring aspirasi mahasiswa, serta menampilkan isu-isu terkini di lingkungan kampus maupun luar kampus.</p>

                <hr>

                <h5 class="font-weight-bold">Fitur Utama:</h5>
                <ul>
                    <li>Pengelolaan Struktur Organisasi DPM</li>
                    <li>Publikasi Isu Kampus dan Luar Kampus</li>
                    <li>Formulir Aspirasi Mahasiswa</li>
                    <li>Notifikasi Aspirasi Masuk</li>
                    <li>Panel Admin untuk pengelolaan konten</li>
                </ul>

                <hr>

                <h5 class="font-weight-bold">Teknologi yang Digunakan</h5>
                <ul>
                    <li><strong>Laravel</strong> - Framework backend modern & powerful.</li>
                    <li><strong>SB Admin 2</strong> - Template dashboard berbasis Bootstrap.</li>
                    <li><strong>Blade</strong> - Engine template Laravel yang ringan & fleksibel.</li>
                    <li><strong>AOS</strong> (Animate on Scroll) - Animasi UI saat scroll.</li>
                </ul>

                <hr>

                <h5 class="font-weight-bold">Dikembangkan Oleh</h5>
                <p>Website ini dibuat oleh mahasiswa <strong>Teknik Informatika</strong> sebagai bagian dari pengembangan.</p>

                <a href="https://github.com/aleckrh/laravel-sb-admin-2" target="_blank" class="btn btn-dark">
                    <i class="fab fa-github fa-fw"></i> Template SB Admin 2 di GitHub
                </a>

                <hr>

                <h5 class="font-weight-bold">Kontak Developer</h5>
                <ul class="mb-3">
                    <li><i class="fab fa-github fa-fw"></i> Github: <a href="https://github.com/pangeran-droid">github.com/pangeran-droid</a></li>
                </ul>

                <h5 class="font-weight-bold">Kontak Resmi DPM</h5>
                <ul>
                    <li>WhatsApp: <a href="https://wa.me/6288221478078">dewanpmupb</a></li>
                    <li>Email: <a href="mailto:dewanpmupb@gmail.com">dewanpmupb@gmail.com</a></li>
                    <li>Instagram: <a href="https://www.instagram.com/dpm.upb?igsh=MTJhcW85eXBjaWZpag==" target="_blank">@dpm_upb</a></li>
                </ul>

            </div>
        </div>

    </div>

</div>

@endsection