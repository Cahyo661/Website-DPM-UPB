<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Laravel SB Admin 2">
    <meta name="author" content="Alejandro RH">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield( 'title', 'DPM' )</title>

    <!-- Fonts -->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- Favicon -->
    <link href="{{ asset('img/favicon.png') }}" rel="icon" type="image/png">

    <!-- Summernote CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">
</head>
<body id="page-top">

<!-- Page Wrapper -->
<div id="wrapper">
    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

        <!-- Sidebar - Brand -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
            <div class="sidebar-brand-icon">
                <img src="{{ asset('img/logo.png') }}" alt="Logo DPM" style="height: 45px;">
            </div>
            <div class="sidebar-brand-text mx-3" style="line-height: 1.5;"> <strong>DPM</strong> </div>
        </a>

        <!-- Divider -->
        <hr class="sidebar-divider my-0">

        <!-- Nav Item - Dashboard -->
        <li class="nav-item {{ Nav::isRoute('dashboard') }}">
            <a class="nav-link" href="{{ route('dashboard') }}">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>{{ __('Dashboard') }}</span></a>
        </li>

        <!-- Divider -->
        <hr class="sidebar-divider">

        <!-- Heading -->
        <div class="sidebar-heading">
            {{ __('Data Management') }}
        </div>


        <!-- Nav Item - Anggota -->
        <li class="nav-item {{ request()->routeIs('anggota-dpm.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('anggota-dpm.index') }}">
                <i class="fas fa-fw fa-users"></i>
                <span>{{ __('Anggota DPM') }}</span>
            </a>
        </li>

        <!-- Nav Item - Visi Misi -->
        <li class="nav-item {{ request()->routeIs('visi-misi.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('visi-misi.index') }}">
                <i class="fas fa-fw fa-bullseye"></i>
                <span>{{ __('Visi & Misi') }}</span>
            </a>
        </li>

        <!-- Nav Item - Aspirasi Mahasiswa -->
        <li class="nav-item {{ request()->routeIs('aspirasi.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('aspirasi.index') }}">
                <i class="fas fa-fw fa-comments"></i>
                <span>{{ __('Aspirasi Mahasiswa') }}</span>
            </a>
        </li>

        <!-- Nav Item - Isu Kampus -->
        <li class="nav-item {{ request()->routeIs('isu-kampus.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('isu-kampus.index') }}">
                <i class="fas fa-fw fa-question-circle"></i>
                <span>{{ __('Isu Kampus') }}</span>
            </a>
        </li>

        <!-- Nav Item - Keaktifan Organisasi -->
        <li class="nav-item {{ request()->routeIs('keaktifan.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('keaktifan.index') }}">
                <i class="fas fa-fw fa-calendar"></i>
                <span>{{ __('Keaktifan ORMAWA') }}</span>
            </a>
        </li>

        <!-- Nav Item - LPJ Organisasi -->
        <li class="nav-item {{ request()->routeIs('lpj-organisasi.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('lpj-organisasi.index') }}">
                <i class="fas fa-fw fa-file-alt"></i>
                <span>{{ __('LPJ ORMAWA') }}</span>
            </a>
        </li>

        <!-- Nav Item - Proposal Organisasi -->
        <li class="nav-item {{ request()->routeIs('proposal-kegiatan.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('proposal-kegiatan.index') }}">
                <i class="fas fa-fw fa-archive"></i>
                <span>{{ __('Proposal ORMAWA') }}</span>
            </a>
        </li>

        <!-- Nav Item - Proposal Organisasi -->
        <li class="nav-item {{ request()->routeIs('komisi.*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('komisi.index') }}">
                <i class="fas fa-fw fa-handshake"></i>
                <span>{{ __('KOMISI') }}</span>
            </a>
        </li>

        <!-- Heading -->
        <div class="sidebar-heading">
            {{ __('Settings') }}
        </div>

        <!-- Nav Item - Profile -->
        <li class="nav-item {{ Nav::isRoute('profile') }}">
            <a class="nav-link" href="{{ route('profile') }}">
                <i class="fas fa-fw fa-user"></i>
                <span>{{ __('Profile') }}</span>
            </a>
        </li>

        <!-- Nav Item - About -->
        <li class="nav-item {{ Nav::isRoute('about') }}">
            <a class="nav-link" href="{{ route('about') }}">
                <i class="fas fa-fw fa-hands-helping"></i>
                <span>{{ __('About') }}</span>
            </a>
        </li>

        <!-- Divider -->
        <hr class="sidebar-divider d-none d-md-block">

        <!-- Sidebar Toggler (Sidebar) -->
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>

    </ul>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

        <!-- Main Content -->
        <div id="content">

            <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                <!-- Sidebar Toggle (Topbar) -->
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <!-- Topbar Navbar -->
                <ul class="navbar-nav ml-auto">

                    <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                    <li class="nav-item dropdown no-arrow d-sm-none">
                        <!-- Dropdown - Messages -->
                        <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                            <form class="form-inline mr-auto w-100 navbar-search">
                                <div class="input-group">
                                    <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="button">
                                            <i class="fas fa-search fa-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </li>

                    @php
                        $keaktifanBaru = \App\Models\KeaktifanOrganisasi::latest()->take(5)->get();
                    @endphp

                    <!-- Nav Item - Alerts -->
                    <li class="nav-item dropdown no-arrow mx-1">
                        <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-bell fa-fw"></i>
                            @if ($keaktifanBaru->count())
                                <span class="badge badge-danger badge-counter">{{ $keaktifanBaru->count() }}</span>
                            @endif
                        </a>

                        <!-- Dropdown - Alerts -->
                        <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="alertsDropdown">
                            <h6 class="dropdown-header">
                                Keaktifan Organisasi Terbaru
                            </h6>

                            @forelse ($keaktifanBaru as $item)
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('keaktifan.index') }}">
                                <div class="mr-3">
                                    <div class="icon-circle bg-success">
                                        <i class="fas fa-calendar-check text-white"></i>
                                    </div>
                                </div>
                                <div>
                                    <div class="small text-gray-500">{{ \Carbon\Carbon::parse($item->tanggal_pelaksana)->format('d M Y') }}</div>
                                    <span class="font-weight-bold">{{ $item->nama_kegiatan }}</span><br>
                                    <small class="text-muted">{{ $item->nama_organisasi }} - {{ $item->nama_ketua }}</small>
                                </div>
                            </a>
                            @empty
                            <div class="dropdown-item text-center text-muted small">
                                Tidak ada data keaktifan terbaru.
                            </div>
                            @endforelse

                            <a class="dropdown-item text-center small text-gray-500" href="{{ route('keaktifan.index') }}">Lihat Semua</a>
                        </div>
                    </li>

                    <!-- Nav Item - Messages -->
                    <li class="nav-item dropdown no-arrow mx-1">
                        @php
                            $aspirasiBaru = \App\Models\AspirasiMahasiswa::where('status', 'Menunggu')->latest()->take(5)->get();
                        @endphp

                        <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-envelope fa-fw"></i>
                            @if ($aspirasiBaru->count())
                                <span class="badge badge-danger badge-counter">{{ $aspirasiBaru->count() }}</span>
                            @endif
                        </a>

                        <!-- Dropdown - Messages -->
                        <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="messagesDropdown">
                            <h6 class="dropdown-header">
                                Aspirasi Terbaru
                            </h6>

                            @if ($aspirasiBaru->count())
                                @foreach ($aspirasiBaru as $asp)
                                <a class="dropdown-item d-flex align-items-center" href="{{ route('aspirasi.index') }}">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="{{ asset('img/svg/messages.jpeg') }}" alt="">
                                    </div>
                                    <div class="font-weight-bold">
                                        <div class="text-truncate"><strong>{{ $asp->nama }}</strong></div>
                                        <div class="small text-muted">{{ Str::limit($asp->aspirasi, 50) }}</div>
                                        <div class="small text-gray-500">{{ $asp->created_at->format('d M Y H:i') }}</div>
                                    </div>
                                </a>
                                @endforeach
                            @else
                                <div class="dropdown-item text-center text-muted small">Tidak ada aspirasi baru.</div>
                            @endif

                            <a class="dropdown-item text-center small text-gray-500" href="{{ route('aspirasi.index') }}">Lihat Semua</a>
                        </div>
                    </li>

                    <div class="topbar-divider d-none d-sm-block"></div>

                    <!-- Nav Item - User Information -->
                    <li class="nav-item dropdown no-arrow">
                        @auth
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name }}</span>
                                <figure class="img-profile rounded-circle avatar font-weight-bold" data-initial="{{ Auth::user()->name[0] }}"></figure>
                            </a>
                        @endauth
                        <!-- Dropdown - User Information -->
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="{{ route('profile') }}">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                {{ __('Profile') }}
                            </a>
                            <!-- <a class="dropdown-item" href="javascript:void(0)">
                                <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                {{ __('Settings') }}
                            </a>
                            <a class="dropdown-item" href="javascript:void(0)">
                                <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                {{ __('Activity Log') }}
                            </a> -->
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                {{ __('Logout') }}
                            </a>
                        </div>
                    </li>

                </ul>

            </nav>
            <!-- End of Topbar -->

            <!-- Begin Page Content -->
            <div class="container-fluid">

                @yield('main-content')

            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- End of Main Content -->

        <!-- Footer -->
        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Copyright &copy; <a href="{{ route('dashboard') }}">DEWAN PERWAKILAN MAHASISWA</a> {{ now()->year }}</span>
                </div>
            </div>
        </footer>
        <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

</div>

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ __('Ready to Leave?') }}</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
            <div class="modal-footer">
                <button class="btn btn-link" type="button" data-dismiss="modal">{{ __('Cancel') }}</button>
                <a class="btn btn-danger" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ __('Logout') }}</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

<!-- Summernote JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>

<script>
    $('#summernote').summernote({
        height: 250,
        callbacks: {
            onImageUpload: function(files) {
                uploadImage(files[0]);
            }
        }
    });

    function uploadImage(file) {
        var data = new FormData();
        data.append("file", file);
        $.ajax({
            url: "{{ route('summernote.upload') }}",
            method: "POST",
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: data,
            contentType: false,
            processData: false,
            success: function(url) {
                $('#summernote').summernote('insertImage', url);
            },
            error: function(data) {
                console.error("Upload gagal");
            }
        });
    }
</script>
</body>
</html>
