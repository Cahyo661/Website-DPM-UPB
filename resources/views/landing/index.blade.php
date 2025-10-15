<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>DPM | UPB</title>
    <meta name="description" content="" />
    <meta name="keywords" content="" />

    <!-- Favicons -->
    <link href="{{ asset('landing/img/favicon.png') }}" rel="icon" />
    <link href="{{ asset('landing/img/apple-touch-icon.png') }}" rel="apple-touch-icon" />

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />

    <!-- Vendor CSS Files -->
    <link
      href="{{ asset('landing/vendor/bootstrap/css/bootstrap.min.css') }}"
      rel="stylesheet"
    />
    <link
      href="{{ asset('landing/vendor/bootstrap-icons/bootstrap-icons.css') }}"
      rel="stylesheet"
    />
    <link href="{{ asset('landing/vendor/aos/aos.css') }}" rel="stylesheet" />
    <link
      href="{{ asset('landing/vendor/glightbox/css/glightbox.min.css') }}"
      rel="stylesheet"
    />
    <link href="{{ asset('landing/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet" />

    <!-- Main CSS File -->
    <link href="{{ asset('landing/css/main.css') }}" rel="stylesheet" />

    <!-- =======================================================
  * Template Name: Bootslander
  * Template URL: https://bootstrapmade.com/bootslander-free-bootstrap-landing-page-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
  </head>

  <body class="starter-page-page">
    <header id="header" class="header d-flex align-items-center fixed-top">
      <div
        class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between"
      >
        <a href="{{ url('/') }}" class="logo d-flex align-items-center">
          <!-- Uncomment the line below if you also wish to use an image logo -->
          <img src="{{ asset('landing/img/logo.png') }}" alt="" />
          <h1 class="sitename">DEWAN PERWAKILAN MAHASISWA</h1>
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="#beranda" class="active">Beranda</a></li>
            <li class="dropdown">
              <a href="#"
                ><span>Tentang DPM</span>
                <i class="bi bi-chevron-down toggle-dropdown"></i
              ></a>
              <ul>
                <li><a href="#tentang">Tentang DPM</a></li>
                <li><a href="#visi&misi">Visi & Misi</a></li>
                <li><a href="#struktur">Struktur Organisasi</a></li>
                <li><a href="#isu">Isu Kampus</a></li>
              </ul>
            </li>
            <li class="dropdown">
              <a href="#"
                ><span>Dokumen ORMAWA</span>
                <i class="bi bi-chevron-down toggle-dropdown"></i
              ></a>
              <ul>
                <li><a href="#proposal&lpj">Proposal Kegiatan</a></li>
                <li><a href="#proposal&lpj">Laporan Penanggungjawaban (LPJ)</a></li>
                <li><a href="#keaktifan">Keaktifan ORMAWA</a></li>
              </ul>
            </li>
            <li class="dropdown">
              <a href="#"
                ><span>Divisi</span>
                <i class="bi bi-chevron-down toggle-dropdown"></i
              ></a>
              <ul>
                <li><a href="{{ route('komisiList') }}">Komisi</a></li>
              </ul>
            </li>
            <li><a href="{{ route('login') }}">Login</a></li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
      </div>
    </header>

    <main class="main">

      <!-- Hero Section -->
      <section id="beranda" class="hero section dark-background">
        <img src="{{ asset('landing/img/hero-bg-2.jpg') }}" alt="" class="hero-bg" />

        <div class="container">
          <div class="row gy-4 justify-content-between">
            <div
              class="col-lg-4 order-lg-last hero-img"
              data-aos="zoom-out"
              data-aos-delay="100"
            >
              <img
                src="{{ asset('landing/img/hero-img.png') }}"
                class="img-fluid animated"
                alt=""
              />
            </div>

            <div
              class="col-lg-6 d-flex flex-column justify-content-center"
              data-aos="fade-in"
            >
              <h1>DEWAN PERWAKILAN MAHASISWA <span>UPB</span></h1>
              <p>
                Menampung, Menyampaikan, dan Mewujudkan Aspirasi Mahasiswa
              </p>
              <div class="d-flex">
                <a href="#aspirasi" class="btn-get-started">Kirim Aspirasimu</a>
              </div>
            </div>
          </div>
        </div>

        <svg
          class="hero-waves"
          xmlns="http://www.w3.org/2000/svg"
          xmlns:xlink="http://www.w3.org/1999/xlink"
          viewBox="0 24 150 28 "
          preserveAspectRatio="none"
        >
          <defs>
            <path
              id="wave-path"
              d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z"
            ></path>
          </defs>
          <g class="wave1">
            <use xlink:href="#wave-path" x="50" y="3"></use>
          </g>
          <g class="wave2">
            <use xlink:href="#wave-path" x="50" y="0"></use>
          </g>
          <g class="wave3">
            <use xlink:href="#wave-path" x="50" y="9"></use>
          </g>
        </svg>
      </section>
      <!-- /Hero Section -->

      <!-- About Section -->
      <section id="tentang" class="about section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
          <div class="row align-items-xl-center gy-5">
            <div class="col-xl-5 content">
              <h3>Tentang DPM</h3>
              <h2>Dewan Perwakilan Mahasiswa Universitas</h2>
              <p>
                Dewan Perwakilan Mahasiswa (DPM) adalah lembaga legislatif mahasiswa di lingkungan kampus yang memiliki tugas utama sebagai pengawas, legislator, dan penyalur aspirasi mahasiswa. DPM berperan penting dalam menjaga keseimbangan antara kebutuhan mahasiswa, organisasi kemahasiswaan, dan pihak kampus.
              </p>
              <p>
                Melalui berbagai fungsi dan kewenangan, DPM turut membangun iklim organisasi yang sehat, demokratis, dan partisipatif, demi mewujudkan kehidupan kampus yang berintegritas dan progresif.
              </p>
              <a href="#team" class="read-more"
                ><span>Lihat Struktur Organisasi</span><i class="bi bi-arrow-right"></i
              ></a>
            </div>

            <div class="col-xl-7">
              <div class="row gy-4 icon-boxes">
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                  <div class="icon-box">
                    <i class="bi bi-people"></i>
                    <h3>Legislatif Mahasiswa</h3>
                    <p>
                      Mewakili suara mahasiswa melalui pembentukan kebijakan dan keputusan bersama antar organisasi mahasiswa.
                    </p>
                  </div>
                </div>

                <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                  <div class="icon-box">
                    <i class="bi bi-megaphone"></i>
                    <h3>Penyalur Aspirasi</h3>
                    <p>
                      Menampung dan menyampaikan aspirasi mahasiswa kepada pihak kampus secara transparan dan solutif.
                    </p>
                  </div>
                </div>

                <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
                  <div class="icon-box">
                    <i class="bi bi-shield-check"></i>
                    <h3>Pengawas Organisasi</h3>
                    <p>
                      Mengawasi dan mengevaluasi pelaksanaan kegiatan organisasi mahasiswa agar sesuai dengan aturan dan etika.
                    </p>
                  </div>
                </div>

                <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
                  <div class="icon-box">
                    <i class="bi bi-lightbulb"></i>
                    <h3>Inisiatif Progresif</h3>
                    <p>
                      Mendorong lahirnya gagasan baru demi perbaikan tata kelola organisasi dan kehidupan kampus secara umum.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- /About Section -->

      <!-- Starter Section Section -->
      @if ($visiMisi)
      <section id="visi&misi" class="starter-section section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Visi & Misi</h2>
          <div>
            <span>Visi</span>
            <!-- <span class="description-title">Visi</span> -->
          </div>
        </div>
        <div class="container" data-aos="fade-up">
          <p>{{ $visiMisi->visi }}</p>
        </div>

        <div class="container section-title" data-aos="fade-up">
          <div>
            <span>Misi</span>
            <!-- <span class="description-title">Misi</span> -->
          </div>
        </div>
        <div class="container" data-aos="fade-up">
          <p>{!! nl2br(e($visiMisi->misi)) !!}</p>
        </div>
        <!-- End Section Title -->

      </section>
      @endif
      <!-- /Starter Section Section -->
      
      <!-- Team Section -->
      <section id="struktur" class="team section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Organisasi</h2>
          <div>
            <span>Struktur</span>
            <span class="description-title">Organisasi</span>
          </div>
        </div>
        <!-- End Section Title -->

        <div class="container">
          <div class="row gy-5 justify-content-center">
            <div
              class="card shadow col-lg-8 col-md-6 border-0"
              data-aos="fade-up"
              data-aos-delay="100"
            >
              @foreach ($anggota->groupBy('jabatan') as $jabatan => $grup)
                <div class="mb-5">
                  <h5 class="fw-bold text-center text-primary font-weight-bold border-bottom pb-2 mb-4" data-aos="fade-down" data-aos-delay="100">{{ strtoupper($jabatan) }}</h5>
                  <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="100">
                    @foreach ($grup as $a)
                      <div class="col-md-3 col-sm-6 mb-6 text-center">
                          <img src="{{ asset('storage/foto_anggota/' . $a->foto) }}" class="img-fluid rounded-circle mb-2 shadow-sm" style="height: 120px; width: 120px; object-fit: cover;">
                          <h6>{{ $a->nama }}</h6>
                          <span>{{ $a->jabatan }}</span>
                      </div>
                    @endforeach
                  </div>
                </div>
              @endforeach

            </div>
            <!-- End Team Member -->
          </div>
        </div>
      </section>
      <!-- /Team Section -->
      
      <!-- Starter Section Section -->
      <section id="proposal&lpj" class="starter-section section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Proposal & LPJ</h2>
          <div>
            <span>Formulir Proposal &</span>
            <span class="description-title">LPJ Organisasi</span>
          </div>
        </div>
        <!-- End Section Title -->

        <div class="container" data-aos="fade-up">
          <p class="mb-4 text-center">Gunakan halaman ini untuk mengirim dokumen proposal kegiatan atau laporan pertanggungjawaban organisasi mahasiswa.</p>
        </div>
		
        <div class="d-flex justify-content-center flex-wrap gap-3">
          <a href="{{ route('proposal-create') }}" class="btn btn-primary">
            Kirim Proposal Organisasi <i class="bi bi-arrow-right ms-2"></i>
          </a>
          <a href="{{ route('lpj-create') }}" class="btn btn-outline-primary">
            Kirim LPJ Organisasi <i class="bi bi-arrow-right ms-2"></i>
          </a>
        </div>

      </section>
      <!-- /Starter Section Section -->

      <!-- Gallery Section -->
      <section id="keaktifan" class="gallery section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Kegiatan</h2>
          <div>
            <span>Foto Dokumentasi</span>
            <span class="description-title">Kegiatan</span>
          </div>
        </div>
        <!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">
          <div class="row g-0">
            @forelse ($keaktifan->take(8) as $k)
            <div class="col-lg-3 col-md-4">
              <div class="gallery-item">
                <a
                  href="{{ asset('storage/keaktifan_foto/' . $k->foto_dokumentasi) }}"
                  class="glightbox"
                  data-gallery="images-gallery"
                >
                  <img
                    src="{{ asset('storage/keaktifan_foto/' . $k->foto_dokumentasi) }}"
                    alt="Foto dokumentasi {{ $k->nama_kegiatan }}"
                    class="img-fluid"
                    style="object-fit: cover; height: 220px; width: 100%;"
                  />
                </a>
              </div>
            </div>
            @empty
            <div class="col-12 text-center py-4">
              <span class="text-muted">Tidak ada dokumentasi kegiatan ORMAWA.</span>
            </div>
            @endforelse
          </div>
        </div>

        <div class="text-center">
          <a href="{{ route('keaktifan_create') }}" class="btn btn-primary">
            Kirim Data Keaktifan <i class="bi bi-arrow-right ms-2"></i>
          </a>
        </div>

      </section>
      <!-- /Gallery Section -->

      <!-- Faq Section -->
      <section id="isu" class="faq section light-background">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Isu</h2>
          <div>
            <span>Isu</span>
            <span class="description-title">Kampus</span>
          </div>
        </div>
        <!-- End Section Title -->

        <div class="container-fluid">
          <div class="row gy-4 align-items-center">
            <div class="col-lg-7 order-2 order-lg-1">
              <div class="content px-xl-5" data-aos="fade-up" data-aos-delay="100">
                <p class="text-muted">
                  Berbagai topik dan dinamika yang terjadi di lingkungan kampus maupun luar kampus akan kami tampilkan di sini. DPM berkomitmen untuk menyuarakan, merespon, dan menyampaikan setiap isu penting secara terbuka kepada mahasiswa.
                </p>
              </div>

              @forelse ($isu as $i)
              <div class="faq-container px-xl-5" data-aos="fade-up" data-aos-delay="{{ $loop->index * 200 }}">
                <div class="faq-item position-relative border rounded p-3 mb-3 shadow-sm bg-white">
                  <div class="d-flex align-items-start">
                    <i class="faq-icon bi bi-exclamation-triangle text-danger fs-4 me-3"></i>
                    <div>
                      <h5 class="mb-1">{{ $i->judul }}</h5>
                      <div class="faq-content small text-muted mb-2">
                        {!! Str::limit(strip_tags($i->isi), 150) !!}
                      </div>
                      <small class="text-muted">
                        {{ $i->kategori }} • {{ $i->created_at->format('d M Y') }}
                      </small>
                    </div>
                  </div>
                </div>
              </div>
              @empty
              <div class="text-center text-muted px-xl-5 mt-3">Belum ada isu terkini.</div>
              @endforelse

              <div class="px-xl-5 mt-4 text-end">
                <a href="{{ route('isu_publik') }}" class="btn btn-outline-primary">
                  Lihat Semua Isu Kampus <i class="bi bi-arrow-right ms-2"></i>
                </a>
              </div>
            </div>

            <div class="col-lg-5 order-1 order-lg-2">
              <img src="{{ asset('landing/img/faq.jpg') }}" class="img-fluid rounded shadow" alt="Ilustrasi Isu Kampus"
                data-aos="zoom-in" data-aos-delay="100">
            </div>
          </div>

        </div>
      </section>
      <!-- /Faq Section -->

      <!-- Contact Section -->
      <section id="aspirasi" class="contact section">
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
          <h2>Aspirasi</h2>
          <div>
            <span>Kirimkan</span>
            <span class="description-title">Aspirasimu</span>
          </div>
        </div>
        <!-- End Section Title -->

        <div class="container" data-aos="fade" data-aos-delay="100">
          <div class="row gy-4">
            <div class="col-lg-8">

              @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
              @endif

              <form action="{{ route('aspirasi.store') }}" method="POST">
                @csrf

                <div class="form-group">
                  <label for="nama">Nama Lengkap</label>
                  <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" required value="{{ old('nama') }}">
                  @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                  <label for="nim">NIM</label>
                  <input type="text" name="nim" class="form-control @error('nim') is-invalid @enderror" required value="{{ old('nim') }}">
                  @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                  <label for="fakultas">Fakultas</label>
                  <input type="text" name="fakultas" class="form-control @error('fakultas') is-invalid @enderror" value="{{ old('fakultas') }}">
                  @error('fakultas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                  <label for="prodi">Program Studi</label>
                  <input type="text" name="prodi" class="form-control @error('prodi') is-invalid @enderror" value="{{ old('prodi') }}">
                  @error('prodi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                  <label for="aspirasi">Isi Aspirasi</label>
                  <textarea name="aspirasi" rows="5" class="form-control @error('aspirasi') is-invalid @enderror" required>{{ old('aspirasi') }}</textarea>
                  @error('aspirasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="text-center mt-4">
                  <button type="submit" class="btn btn-primary">Kirim Aspirasi</button>
                </div>
              </form>

            </div>
            <!-- End Contact Form -->

            <div class="col-lg-4">
              <div
                class="info-item d-flex"
                data-aos="fade-up"
                data-aos-delay="200"
              >
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h3>Lokasi</h3>
                  <a href="https://maps.app.goo.gl/LTNgT8ef1XuxyYC2A" target="_blank">
                    <p>Glempang, Pagojengan, Kec. Paguyangan, Kabupaten Brebes, Jawa Tengah 52276</p>
                  </a>
                </div>
              </div>
              <!-- End Info Item -->

              <div
                class="info-item d-flex"
                data-aos="fade-up"
                data-aos-delay="300"
              >
                <i class="bi bi-whatsapp flex-shrink-0"></i>
                <div>
                  <h3>Kirim Aspirasimu Melalui WhatsApp</h3>
                  <a href="https://wa.me/6288221478078" target="_blank">
                    <p>dewanpmupb</p>
                  </a>
                </div>
              </div>
              <!-- End Info Item -->

              <div
                class="info-item d-flex"
                data-aos="fade-up"
                data-aos-delay="300"
              >
                <i class="bi bi-whatsapp flex-shrink-0"></i>
                <div>
                  <h3>Join Sekarang dan Dapatkan Informasi Terbaru</h3>
                  <a href="https://whatsapp.com/channel/0029VbASiNaCMY0CmwoJIC1w" target="_blank">
                    <p>ASPIRASIROOM</p>
                  </a>
                </div>
              </div>
              <!-- End Info Item -->

              <div
                class="info-item d-flex"
                data-aos="fade-up"
                data-aos-delay="400"
              >
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                  <h3>Email Kami</h3>
                  <a href="mailto:dewanpmupb@gmail.com" target="_blank">
                    <p>dewanpmupb@kampus.ac.id</p>
                  </a>
                </div>
              </div>
              <!-- End Info Item -->

              <div
                class="info-item d-flex"
                data-aos="fade-up"
                data-aos-delay="400"
              >
                <i class="bi bi-instagram flex-shrink-0"></i>
                <div>
                  <h3>Instagram Kami</h3>
                  <a href="https://www.instagram.com/dpm.upb?igsh=MTJhcW85eXBjaWZpag==" target="_blank">
                    <p>@dpm_upb</p>
                  </a>
                </div>
              </div>
              <!-- End Info Item -->

              <!-- <div
                class="info-item d-flex"
                data-aos="fade-up"
                data-aos-delay="400"
              >
                <i class="bi bi-facebook flex-shrink-0"></i>
                <div>
                  <h3>Facebook Kami</h3>
                  <a href="#" target="_blank">
                    <p>@dpm_upb</p>
                  </a>
                </div>
              </div> -->
              <!-- End Info Item -->

              <!-- <div
                class="info-item d-flex"
                data-aos="fade-up"
                data-aos-delay="400"
              >
                <i class="bi bi-tiktok flex-shrink-0"></i>
                <div>
                  <h3>Tiktok Kami</h3>
                  <a href="#" target="_blank">
                    <p>@dpm_upb</p>
                  </a>
                </div>
              </div> -->
              <!-- End Info Item -->
            </div>
          </div>
        </div>
      </section>
      <!-- /Contact Section -->

    </main>

    <footer id="footer" class="footer dark-background">
      <div class="container footer-top">
        <div class="row gy-4">
          <div class="col-lg-4 col-md-6 footer-about">
            <a href="{{ url('/') }}" class="logo d-flex align-items-center">
              <span class="sitename">DEWAN PERWAKILAN MAHASISWA</span>
            </a>
            <div class="footer-contact pt-3">
              <p>Glempang, Pagojengan</p>
              <p>Kec. Paguyangan, Kabupaten Brebes, Jawa Tengah 52276</p>
            </div>
            <div class="social-links d-flex mt-4">
              <a href="https://www.instagram.com/dpm.upb?igsh=MTJhcW85eXBjaWZpag==" target="_blank"><i class="bi bi-instagram"></i></a>
              <a href="mailto:dewanpmupb@gmail.com" target="_blank"><i class="bi bi-envelope"></i></a>
              <a href="https://wa.me/6288221478078" target="_blank"><i class="bi bi-whatsapp"></i></a>
              <a href="https://www.facebook.com/profile.php?id=61579134602748&mibextid=rS40aB7S9Ucbxw6v"><i class="bi bi-facebook" target="_blank"></i></a>
              <a href="https://www.tiktok.com/@dpm.upb?_t=ZS-8yflcKg1JqB&_r=1"><i class="bi bi-tiktok" target="_blank"></i></a>
            </div>
          </div>

          <div class="col-lg-2 col-md-3 footer-links">
            <h4>Menu Navigasi</h4>
            <ul>
              <li><a href="#beranda" class="active">Beranda</a></li>
              <li><a href="#tentang">Tentang DPM</a></li>
              <li><a href="#visi&misi">Visi & Misi</a></li>
              <li><a href="#struktur">Struktur Organisasi</a></li>
              <li><a href="#isu">Isu Kampus</a></li>
            </ul>
          </div>

          <div class="col-lg-2 col-md-3 footer-links">
            <h4>Kontak Kami</h4>
            <ul>
              <li>WhatsApp: <a href="https://wa.me/6288221478078" target="_blank">dewanpmupb</a></li>
              <li>Email: <a href="mailto:dewanpmupb@gmail.com" target="_blank">dewanpmupb@kampus.ac.id</a></li>
              <li>IG: <a href="https://www.instagram.com/dpm.upb?igsh=MTJhcW85eXBjaWZpag==" target="_blank">@dpm_upb</a></li>
              <li>Tiktok: <a href="https://www.tiktok.com/@dpm.upb?_t=ZS-8yflcKg1JqB&_r=1" target="_blank">@dpm_upb</a></li>
              <li>Facebook: <a href="https://www.facebook.com/profile.php?id=61579134602748&mibextid=rS40aB7S9Ucbxw6v" target="_blank">@dpm_upb</a></li>
              <!-- <li><a href="#">Web Design</a></li>
              <li><a href="#">Web Development</a></li>
              <li><a href="#">Product Management</a></li>
              <li><a href="#">Marketing</a></li>
              <li><a href="#">Graphic Design</a></li> -->
            </ul>
          </div>
        </div>
      </div>

      <div class="container copyright text-center mt-4">
        <p>
          <span>&copy; {{ date('Y') }}</span>
          <strong class="px-1 sitename">DEWAN PERWAKILAN MAHASISWA.</strong>
          <span>All Rights Reserved.</span>
        </p>
        <div class="credits">
          <!-- All the links in the footer should remain intact. -->
          <!-- You can delete the links only if you've purchased the pro version. -->
          <!-- Licensing information: https://bootstrapmade.com/license/ -->
          <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
          <!-- Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> -->
        </div>
      </div>
    </footer>

    <!-- Scroll Top -->
    <a
      href="#"
      id="scroll-top"
      class="scroll-top d-flex align-items-center justify-content-center"
      ><i class="bi bi-arrow-up-short"></i
    ></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('landing/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('landing/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('landing/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('landing/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('landing/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('landing/vendor/swiper/swiper-bundle.min.js') }}"></script>

    <!-- Main JS File -->
    <script src="{{ asset('landing/js/main.js') }}"></script>
  </body>
</html>