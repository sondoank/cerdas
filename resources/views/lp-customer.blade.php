<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>AIWhat.in - AI Costumer</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    {{-- <link href="{{ url('/') }}/assets-lpc/img/favicon.ico" rel="icon"> --}}

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Roboto:wght@500;700;900&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="shortcut icon" href="/assets/img/vavicon_ai.png" type="image/x-icon">

    <!-- Libraries Stylesheet -->
    <link href="{{ url('/') }}/assets-lpc/lib/animate/animate.min.css" rel="stylesheet">
    <link href="{{ url('/') }}/assets-lpc/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="{{ url('/') }}/assets-lpc/lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ url('/') }}/assets-lpc/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ url('/') }}/assets-lpc/css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light sticky-top p-0">
        <a href="index.html" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <h2 class="m-0 text-primary">AIWHAT</h2>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="#1" class="nav-item nav-link active">Home</a>
                <a href="#2" class="nav-item nav-link">Tentang</a>
                <a href="#3" class="nav-item nav-link">Info</a>
                <a href="#daftar" class="btn btn-primary py-4 px-lg-5 ">Hubungi<i
                        class="fa fa-arrow-right ms-3"></i></a>
            </div>

        </div>
    </nav>
    <!-- Navbar End -->
    <!-- Carousel Start -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('message'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="container-fluid p-0 pb-5" style="display: {{ $lp->banner == 1 ? 'block' : 'none' }};">
        <div class="owl-carousel header-carousel position-relative" id="1">
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="https://bacaini.id/wp-content/uploads/2024/04/logo-whatsapp.jpg"
                    alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                    style="background: {{ $lp->background_color ?? '' }}b3">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-12 col-lg-8 text-center" style="color: {{ $lp->text_color }} !important">
                                <h5 style="color: {{ $lp->text_color }} !important"
                                    class="text-white text-uppercase mb-3 animated slideInDown">Aiwhat.in</h5>
                                <h1 style="color: {{ $lp->text_color }} !important"
                                    class="display-3 text-white animated slideInDown mb-4">{{ $lp->judul ?? '' }}</h1>
                                <p style="color: {{ $lp->text_color }} !important"
                                    class="fs-5 fw-medium text-white mb-4 pb-2">{{ $lp->headline ?? '' }}</p>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center">
                            {{-- <img style="max-height: 200px; max-width: 300px"
                                src="https://img.youtube.com/vi/{{ $lp->yt_link ?? '' }}/hqdefault.jpg"
                                alt="Thumbnail" /> --}}
                            {{-- <iframe src="https://www.youtube.com/embed/{{ $lp->yt_link ?? '' }}" frameborder="0"
                                allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen>
                            </iframe> --}}
                            @if (!empty($lp->yt_link))
                                @php
                                    // Ubah link jika masih dalam format "watch?v="
                                    $yt_id = '';
                                    if (
                                        preg_match(
                                            '/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/',
                                            $lp->yt_link,
                                            $matches,
                                        )
                                    ) {
                                        $yt_id = $matches[1]; // Ambil ID video
                                    }
                                @endphp

                                @if (!empty($yt_id))
                                    <iframe src="https://www.youtube.com/embed/{{ $yt_id }}" frameborder="0"
                                        allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen>
                                    </iframe>
                                @else
                                    <p>Link YouTube tidak valid</p>
                                @endif
                            @else
                                <p>Tidak ada video tersedia</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->
    <!-- Team Start -->
    <div class="container-xxl py-5" id="2">
        <div class="container">
            <div class="section-title text-center">
                {{-- <h1 class="display-5 mb-5">Team Members</h1> --}}
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s"
                    style="display: {{ $lp->section_1 == 1 ? 'block' : 'none' }};">
                    <div class="team-item">
                        <div class="overflow-hidden position-relative">
                            <img class="img-fluid" src="{{ url('/storage') . '/' . $lp->section_1_foto ?? '' }}"
                                alt="">
                        </div>
                        <div class="text-center border border-5 border-light border-top-0 p-4"
                            style="background: {{ $lp->section_1_bg ?? '' }}b3">
                            <h5 style="color: {{ $lp->section_1_text }} !important" class="mb-0">
                                {{ $lp->section_1_head1 ?? '' }}</h5>
                            <small
                                style="color: {{ $lp->section_1_text }} !important">{{ $lp->section_1_head2 ?? '' }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s"
                    style="display: {{ $lp->section_2 == 1 ? 'block' : 'none' }};">
                    <div class="team-item">
                        <div class="overflow-hidden position-relative">
                            <img class="img-fluid" src="{{ url('/storage') . '/' . $lp->section_2_foto ?? '' }}"
                                alt="">
                        </div>
                        <div class="text-center border border-5 border-light border-top-0 p-4"
                            style="background: {{ $lp->section_2_bg ?? '' }}b3">
                            <h5 style="color: {{ $lp->section_2_text }} !important" class="mb-0">
                                {{ $lp->section_2_head1 ?? '' }}</h5>
                            <small
                                style="color: {{ $lp->section_2_text }} !important">{{ $lp->section_2_head2 ?? '' }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s"
                    style="display: {{ $lp->section_3 == 1 ? 'block' : 'none' }};">
                    <div class="team-item">
                        <div class="overflow-hidden position-relative">
                            <img class="img-fluid" src="{{ url('/storage') . '/' . $lp->section_3_foto ?? '' }}"
                                alt="">
                        </div>
                        <div class="text-center border border-5 border-light border-top-0 p-4"
                            style="background: {{ $lp->section_3_bg ?? '' }}b3">
                            <h5 style="color: {{ $lp->section_3_text }} !important" class="mb-0">
                                {{ $lp->section_3_head1 ?? '' }}</h5>
                            <small
                                style="color: {{ $lp->section_3_text }} !important">{{ $lp->section_3_head2 ?? '' }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-light overflow-hidden my-5 px-lg-0" id="3">
        <div class="container feature px-lg-0">
            <div class="text-center">
                <h1 class="display-5 mb-5">{{ $lp->info_head ?? '' }}</h1>
            </div>
            <div class="row g-0 mx-lg-0">
                <div class="col-lg-8 pe-lg-0" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute img-fluid w-100 h-100" src="/assets/img/bgaiwhat.png"
                            style="object-fit: cover;" alt="">
                    </div>
                </div>
                <div class="col-lg-4 feature-text py-5 wow fadeIn" data-wow-delay="0.5s"
                    style="background: {{ $lp->info_bg ?? '' }}b3">
                    <div class="p-lg-5 ps-lg-0">
                        <div class=" text-start">
                            <h3 style="color: {{ $lp->info_text }} !important" class=" mb-4">
                                {{ $lp->info_1 }}
                            </h3>
                        </div>
                        <div class=" text-start">
                            <h4 style="color: {{ $lp->info_text }} !important" class=" mb-4">
                                {{ $lp->info_2 }}
                            </h4>
                        </div>
                        <div class=" text-start">
                            <h5 style="color: {{ $lp->info_text }} !important" class=" mb-4">
                                {{ $lp->info_3 }}
                            </h5>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Projects End -->
    <!-- Quote Start -->
    <div class="container-fluid bg-light overflow-hidden my-5 px-lg-0" id="daftar">
        <div class="container quote px-lg-0">
            <div class="row g-0 mx-lg-0">
                <div class="col-lg-6 bg-dark ps-lg-0" style="min-height: 400px;">
                    <!-- <div class="position-relative h-100"> -->
                    <div class="p-lg-5 pe-lg-0">
                        <!-- <img class="position-absolute img-fluid w-100 h-100" src="{{ url('/') }}/assets-lpc/img/quote.jpg"
                            style="object-fit: cover;" alt=""> -->
                        <div class="section-title text-white">
                            <h1 class="display-5 mb-4 " style="color: {{ $lp->form_text_1 ?? '#fff' }}">
                                {{ $lp->penutup_1 ?? '' }}</h1>
                        </div>
                        <h3 class="mb-4  pb-2" style="color: {{ $lp->form_text_1 ?? '#fff' }}">
                            {{ $lp->penutup_2 ?? '' }}</h3>
                        <p style="color: {{ $lp->form_text_1 ?? '#fff' }}">{{ $lp->phone ?? '' }}</p>
                        <p style="color: {{ $lp->form_text_1 ?? '#fff' }}">{{ $lp->whatsapp ?? '' }}</p>
                        <p style="color: {{ $lp->form_text_1 ?? '#fff' }}">{{ $lp->email ?? '' }}</p>
                    </div>
                </div>
                <div class="col-lg-6 quote-text py-5 wow fadeIn" data-wow-delay="0.5s">
                    <div class="p-lg-5 pe-lg-0">
                        <div class=" text-start">
                            <h1 class="display-5 mb-4">{{ $lp->form_title ?? '' }}</h1>
                        </div>
                        <p class="mb-4 pb-2">{{ $lp->form_desc ?? '' }}</p>
                        <form action="{{ url('/') }}/contact/save" method="POST">
                            @csrf
                            <div class="row g-3">
                                <input type="hidden" name="user_id" value="{{ $lp->user_id }}">
                                <input type="hidden" name="id" value="{{ $lp->id ?? '' }}" />
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_sapaan == 1 ? 'block' : 'none' }};">
                                    <label for="sapaan" class="form-label">Sapaan</label>
                                    <select class="form-select border-0 " id="sapaan" name="sapaan"
                                        style="height: 55px;">
                                        <option disabled selected>Pilih Sapaan</option>
                                        <option value="Pak">Pak</option>
                                        <option value="Bu">Bu</option>
                                        <option value="Mas">Mas</option>
                                        <option value="Mbak">Mbak</option>
                                        <option value="Kak">Kak</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_panggilan == 1 ? 'block' : 'none' }};">
                                    <label for="panggilan" class="form-label">Panggilan</label>
                                    <input type="text" class="form-control border-0" id="panggilan"
                                        placeholder="Masukkan Panggilan" name="panggilan" style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="nama" class="form-label">Nama</label>
                                    <input type="text" class="form-control border-0" id="nama" required
                                        placeholder="Masukkan Nama Anda" name="nama" style="height: 55px;">

                                </div>
                                <div class="col-12 col-sm-6">
                                    <label for="phone" class="form-label">No. Telepon</label>
                                    <input type="text" class="form-control border-0" id="phone"
                                        placeholder="Masukkan Nomor Telepon" name="phone" required
                                        style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_email == 1 ? 'block' : 'none' }};">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="text" class="form-control border-0" id="email"
                                        placeholder="Masukkan email Anda" name="email" style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_alamat == 1 ? 'block' : 'none' }};">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <input type="text" class="form-control border-0" id="alamat"
                                        placeholder="Masukkan alamat Anda" name="alamat" style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_tgl_lahir == 1 ? 'block' : 'none' }};">
                                    <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                                    <div class="d-flex gap-2">
                                        <select class="form-select border-0" style="height: 55px;" id="day">
                                            <option value="">Tanggal</option>
                                            @for ($i = 1; $i <= 31; $i++)
                                                <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}">
                                                    {{ $i }}</option>
                                            @endfor
                                        </select>

                                        <select class="form-select border-0" style="height: 55px;" id="month">
                                            <option value="">Bulan</option>
                                            @for ($i = 1; $i <= 12; $i++)
                                                <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}">
                                                    {{ $i }}</option>
                                            @endfor
                                        </select>

                                        <select class="form-select border-0" style="height: 55px;" id="year">
                                            <option value="">Tahun</option>
                                            @for ($i = now()->year; $i >= 1900; $i--)
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <input type="date" class="form-control d-none border-0" name="tgl_lahir"
                                        id="tgl_lahir" style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_provinsi == 1 ? 'block' : 'none' }};">
                                    <label for="provinsi" class="form-label">Provinsi</label>
                                    <select class="form-select border-0 " id="provinsi" name="provinsi"
                                        style="height: 55px;">
                                        <option disabled selected>Pilih Provinsi</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_kabupaten == 1 ? 'block' : 'none' }};">
                                    <label for="kabupaten" class="form-label">Kabupaten</label>
                                    <select class="form-select border-0 " id="kabupaten" name="kabupaten"
                                        style="height: 55px;">
                                        <option disabled selected>Pilih kabupaten</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_kecamatan == 1 ? 'block' : 'none' }};">
                                    <label for="kecamatan" class="form-label">Kecamatan</label>
                                    <select class="form-select border-0 " id="kecamatan" name="kecamatan"
                                        style="height: 55px;">
                                        <option disabled selected>Pilih kecamatan</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_jenis_kelamin == 1 ? 'block' : 'none' }};">
                                    <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label> <select
                                        class="form-select border-0 " name="jenis_kelamin" style="height: 55px;">
                                        <option disabled selected>Pilih jenis kelamin</option>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_pekerjaan == 1 ? 'block' : 'none' }};">
                                    <label for="pekerjaan" class="form-label">Pekerjaan</label>
                                    <input type="text" class="form-control border-0"
                                        placeholder="Masukkan pekerjaan Anda" name="pekerjaan" style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_agama == 1 ? 'block' : 'none' }};">
                                    <label for="agama" class="form-label">Agama</label>
                                    <select class="form-select border-0 " name="agama" style="height: 55px;">
                                        <option disabled selected>Pilih agama</option>
                                        <option value="Islam">Islam</option>
                                        <option value="Katolik">Katolik</option>
                                        <option value="Kristen">Kristen</option>
                                        <option value="Budha">Budha</option>
                                        <option value="Hindu">Hindu</option>
                                        <option value="Konghuchu">Konghuchu</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_parameter_1 == 1 ? 'block' : 'none' }};">
                                    <label for="parameter_1"
                                        class="form-label">{{ $lp->nama_form_parameter_1 }}</label>
                                    <input type="text" class="form-control border-0" name="parameter_1"
                                        id="parameter_1" placeholder="masukkan {{ $lp->nama_form_parameter_1 }}"
                                        style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_parameter_2 == 1 ? 'block' : 'none' }};">
                                    <label for="parameter_2"
                                        class="form-label">{{ $lp->nama_form_parameter_2 }}</label>
                                    <input type="text" class="form-control border-0" name="parameter_2"
                                        id="parameter_2" placeholder="masukkan {{ $lp->nama_form_parameter_2 }}"
                                        style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_parameter_3 == 1 ? 'block' : 'none' }};">
                                    <label for="parameter_3"
                                        class="form-label">{{ $lp->nama_form_parameter_3 }}</label>
                                    <input type="text" class="form-control border-0" name="parameter_3"
                                        id="parameter_3" placeholder="masukkan {{ $lp->nama_form_parameter_3 }}"
                                        style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_parameter_4 == 1 ? 'block' : 'none' }};">
                                    <label for="parameter_4"
                                        class="form-label">{{ $lp->nama_form_parameter_4 }}</label>
                                    <input type="text" class="form-control border-0" name="parameter_4"
                                        id="parameter_4" placeholder="masukkan {{ $lp->nama_form_parameter_4 }}"
                                        style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6"
                                    style="display: {{ $lp->form_parameter_5 == 1 ? 'block' : 'none' }};">
                                    <label for="parameter_5"
                                        class="form-label">{{ $lp->nama_form_parameter_5 }}</label>
                                    <input type="text" class="form-control border-0" name="parameter_5"
                                        id="parameter_5" placeholder="masukkan {{ $lp->nama_form_parameter_5 }}"
                                        style="height: 55px;">
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3" type="submit">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quote End -->
    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Kontak</h4>
                    {{-- <p class="mb-2"><i class="fa fa-whatsapp me-3"></i>123 Street, New York, USA</p> --}}
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>{{ $lp->phone ?? '' }}</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>{{ $lp->email ?? '' }}</p>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" target="_blank"
                            href="{{ $lp->twitter ?? '' }}"><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" target="_blank" href="{{ $lp->fb ?? '' }}"><i
                                class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" target="_blank" href="{{ $lp->ig ?? '' }}"><i
                                class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">

                </div>
                <div class="col-lg-3 col-md-6">
                </div>
                <div class="col-lg-3 col-md-6">
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->
    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-0 back-to-top"><i
            class="bi bi-arrow-up"></i></a>
    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ url('/') }}/assets-lpc/lib/wow/wow.min.js"></script>
    <script src="{{ url('/') }}/assets-lpc/lib/easing/easing.min.js"></script>
    <script src="{{ url('/') }}/assets-lpc/lib/waypoints/waypoints.min.js"></script>
    <script src="{{ url('/') }}/assets-lpc/lib/counterup/counterup.min.js"></script>
    <script src="{{ url('/') }}/assets-lpc/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="{{ url('/') }}/assets-lpc/lib/isotope/isotope.pkgd.min.js"></script>
    <script src="{{ url('/') }}/assets-lpc/lib/lightbox/js/lightbox.min.js"></script>

    <!-- Template Javascript -->
    <script src="{{ url('/') }}/assets-lpc/js/main.js"></script>

    <script>
        // ajax
        $(document).ready(function() {
            $.ajax({
                url: "/api/prov",
                type: "GET",
                dataType: "json",
                success: function(response) {
                    // console.log(response)
                    if (response.length > 0) {
                        $.each(response, function(index, item) {
                            $('#provinsi').append(
                                '<option value="' + item.id + '">' + item.name + '</option>'
                            );
                        });
                    }
                }
            });

            //perubahan di form provinsi
            $('#provinsi').change(function() {
                var provinsiId = $(this).val(); // Ambil ID provinsi yang dipilih

                // Kosongkan dropdown kabupaten sebelum diisi ulang
                $('#kabupaten').empty().append('<option disabled selected>Pilih kabupaten</option>');
                $('#kecamatan').empty().append('<option disabled selected>Pilih kecamatan</option>');
                // Panggil API kabupaten berdasarkan ID provinsi
                $.ajax({
                    url: "/api/kab",
                    type: "GET",
                    data: {
                        provinsi_id: provinsiId
                    }, // Kirim ID provinsi sebagai parameter
                    dataType: "json",
                    success: function(response) {
                        // console.log(response)
                        if (response.length > 0) {
                            $.each(response, function(index, item) {
                                $('#kabupaten').append(
                                    '<option value="' + item.id + '">' + item
                                    .full_name +
                                    '</option>'
                                );
                            });
                        }
                    }
                });
            });

            //perubahan di form kecamatan
            $('#kabupaten').change(function() {
                let kabupatenId = $(this).val();

                $('#kecamatan').empty().append('<option disabled selected>Pilih kecamatan</option>');

                $.ajax({
                    url: "/api/kec",
                    type: "GET",
                    data: {
                        kab_id: kabupatenId
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.length > 0) {
                            $.each(response, function(index, item) {
                                $('#kecamatan').append(
                                    '<option value="' + item.id + '">' + item
                                    .name +
                                    '</option>'
                                );
                            });

                        }
                    }
                });
            });
        });

        function updateTanggalLahir() {

            const day = document.getElementById('day').value;
            const month = document.getElementById('month').value;
            const year = document.getElementById('year').value;
            // console.log('cons', day, month, year);

            if (day && month && year) {
                const fullDate = `${year}-${month}-${day}`;
                document.getElementById('tgl_lahir').value = fullDate;
            } else {
                document.getElementById('tgl_lahir').value = '';
            }
        }

        document.getElementById('day').addEventListener('change', updateTanggalLahir);
        document.getElementById('month').addEventListener('change', updateTanggalLahir);
        document.getElementById('year').addEventListener('change', updateTanggalLahir);
    </script>
</body>

</html>
