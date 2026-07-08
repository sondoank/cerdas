<!-- filepath: /www/wwwroot/aiwhat.in/aiweb/resources/views/lp-cgpt-ku.blade.php -->
{{-- @php
    $set = \DB::table('websites')->where('id', 1)->first();
@endphp --}}

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>AiWhat - CRM WhatsApp & Asisten CS Otomatis Berbasis AI</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <!-- SEO Meta Descriptions -->
    <meta name="description" content="Tingkatkan penjualan bisnis Anda dengan AiWhat. Aplikasi CRM WhatsApp otomatis dengan kecerdasan buatan (AI) yang melayani pelanggan 24/7, auto-reply cerdas, dan personalisasi pesan untuk closing lebih cepat.">
    <meta name="keywords" content="CRM WhatsApp, WhatsApp API, Chatbot AI Indonesia, CS Otomatis, Auto Reply WhatsApp, Aplikasi Follow Up Customer, WhatsApp Marketing Tool, AiWhat">
    <meta name="author" content="AiWhat Indonesia">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url('/') }}" />

    <!-- Open Graph / Sebaran Media Sosial -->
    <meta property="og:title" content="AiWhat - Solusi CS WhatsApp Otomatis 24/7">
    <meta property="og:description" content="Jangan biarkan calon pembeli menunggu! Gunakan AiWhat untuk merespon chat pelanggan secara instan, ramah, dan manusiawi menggunakan teknologi AI terbaru.">
    <meta property="og:image" content="{{ url('/') }}/assets/img/aiwhat2.jpg">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:type" content="website">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700&family=Rubik:wght@400;500&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "SoftwareApplication",
      "name": "AiWhat",
      "operatingSystem": "Web, Android, iOS",
      "applicationCategory": "BusinessApplication",
      "offers": {
        "@type": "Offer",
        "price": "1500000",
        "priceCurrency": "IDR"
      },
      "description": "Aplikasi CRM WhatsApp otomatis dengan kecerdasan buatan (AI) yang melayani pelanggan 24/7.",
      "image": "{{ url('/') }}/assets/img/logo-ah.png",
      "author": {
          "@type": "Organization",
          "name": "AiWhat Indonesia",
          "url": "{{ url('/') }}"
      }
    }
    </script>

    <!-- Libraries Stylesheet -->
    <link href="{{ url('/') }}/assets/lib/animate/animate.min.css" rel="stylesheet">
    <link href="{{ url('/') }}/assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="{{ url('/') }}/assets/lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <link rel="shortcut icon" href="{{ url('/') }}/assets/img/vavicon_ai.png" type="image/x-icon">
    <!-- animate.css -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

    <!-- WOW.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>

    <!-- Inisialisasi WOW.js -->
    <script>
        new WOW().init();
    </script>

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ url('/') }}/assets/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ url('/') }}/assets/css/style.css" rel="stylesheet">
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-YEFN6SY1TP"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-YEFN6SY1TP');
    </script>

    <!-- Facebook Pixel Code -->
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', 'YOUR_PIXEL_ID');
    fbq('track', 'PageView');
    </script>
    <!-- End Facebook Pixel Code -->

    <!-- Custom Landing Page Stylesheet -->
    <link href="{{ url('/') }}/assets/css/landing.css" rel="stylesheet">

    <!-- Midtrans Snap.js -->
    <script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg navbar-pink bg-pink shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex justify-content-center align-items-center" href="/login">
                <img src="{{ url('/') }}/assets/img/logo-ah.png" alt="AiWhat Logo - Aplikasi CRM WhatsApp AI" class="logo"
                    aria-label="Website Logo" style="height: 30px;">
            </a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#" id="home-link" onclick="setActive(this)">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#fitur" id="features-link" onclick="setActive(this)">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#harga" id="pricing-link" onclick="setActive(this)">Harga</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimoni" id="testimoni-link" onclick="setActive(this)">Testimoni</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/blog') }}" id="blog-link">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact" id="contact-link" onclick="setActive(this)">Contact</a>
                    </li>
                </ul>
                <button id="career-button" class="btn btn-primary">Affiliate</button>
                <div class="d-flex">
                    @if (Auth::check())
                        <!-- <button id="career-button" class="btn btn-primary">Career</button> -->
                        <!-- <a href="#career" class="btn btn-primary me-2">Career</a> -->
                    @else
                        <!-- <a href="#daftar" class="btn btn-primary me-2">Register Now</a> -->
                        <!-- <a href="/login" class="btn btn-outline-primary">Log In</a> -->
                    @endif
                </div>
            </div>
        </div>
    </nav>
    <!-- Navbar End -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('data'))
        <div id="invoiceSection" style="" class="container mt-2">
            <div class="row justify-content-center">
                <div class="col-lg-10 col-md-8 col-sm-12 mb-2">
                    <div id="summaryContainer" class="summary-container bg-white border rounded shadow p-4 w-100 mt-3">

                        <!-- Invoice Title and Number -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="invoice-title text-primary">Invoice</h2>
                            {{-- <span id="invoice-number" class="badge badge-primary">INV-123456</span> --}}
                        </div>

                        <!-- Invoice Information -->
                        <div class="invoice-info mb-3">
                            <p>Selamat! <strong><span id="invoice-nama">{{ session('data.sapaan') }}
                                        {{ session('data.name') }}</span></strong>,
                                Anda telah berhasil mendaftar
                                untuk berlangganan <b>AiWhat.in</b> dengan menggunakan:</p>
                            <p>Email: <strong><span id="invoice-email">{{ session('data.email') }}</span></strong> |
                                Phone: <strong><span id="invoice-phone">{{ session('data.phone') }}</span></strong>
                            </p>
                        </div>

                        <!-- Payment Summary -->
                        <div class="payment-summary mb-3">
                            <h4 style="font-size: 20px;">Ringkasan Pembayaran</h4>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm small-font">
                                    {{-- <tr>
                                        <td class="col-8">Biaya Registrasi:
                                        </td>
                                        <td class="col-4"><span id="invoice-biaya">Rp 1.500.000</span></td>
                                    </tr> --}}
                                    <tr>
                                        <td class="col-8">Harga Langganan untuk <span
                                                id="invoice-paket-name">{{ session('data.produk') }}</span>
                                            (<span id="invoice-durasi">{{ session('data.langganan') }} Bulan</span>) :
                                        <td class="col-4"><span id="invoice-harga">Rp.
                                                {{ number_format(session('data.harga'), 0, ',', '.') }}</span></td>
                                    </tr>
                                    <tr>
                                        <td class="col-8">Diskon:</td>
                                        <td class="col-4"><span id="invoice-diskon">Rp. 0</span></td>
                                    </tr>
                                    <tr>
                                        <td class="col-8"><strong>Jumlah Yang harus Dibayar:</strong></td>
                                        <td class="col-4 total-amount"><strong><span id="invoice-total">Rp.
                                                    {{ number_format(session('data.harga'), 0, ',', '.') }}</span></strong>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <!-- <p>Silakan Transfer ke bank: <strong id="selected-bank">BCA</strong><br>Nomor Rekening:
                                <strong id="bank-account">8915456851</strong><br>Atas Nama: <strong>Ahmad
                                    Muchlison</strong>
                            </p> -->
                                <p class="note"><strong>CATATAN:</strong> Pastikan Anda transfer sesuai nominal yang
                                tertera.
                                <!-- di atas. Harap segera transfer sebelum <strong><span
                                        id="invoice-batas-transfer">{{ session('data.batas') }}</span></strong> agar
                                dapat segera kami proses.</p> -->
                            
                            @if(session('data.snap_token'))
                                <div class="text-center mt-4">
                                    <button class="btn btn-primary btn-lg rounded-pill px-5 shadow" id="pay-button">
                                        <i class="fas fa-credit-card me-2"></i> Bayar Sekarang via Midtrans
                                    </button>
                                    <p class="small text-muted mt-2">Dukungan pembayaran: VA (BCA, Mandiri, BNI, BRI), QRIS (Gopay, ShopeePay), Alfamart, dll.</p>
                                </div>
                            @endif
                        </div>

                        <!-- Payment Method Section -->
                        {{-- <div class="payment-method">
                            <div id="bank-selection" class="bank-container d-flex align-items-center flex-wrap mb-10">
                                <h4 style="font-size: 20px;">Pilih Pembayaran Melalui:</h4>
                                <img src="{{url('/')}}assets/img/logo-bca.png" alt="BCA"
                                    class="bank-logo img-fluid rounded-circle m-3" data-bank="BCA">
                                <img src="{{url('/')}}assets/img/logo-bri.png" alt="BRI"
                                    class="bank-logo img-fluid rounded-circle m-3" data-bank="BRI">
                                <img src="{{url('/')}}assets/img/logo-mandiri.png" alt="Mandiri"
                                    class="bank-logo img-fluid rounded-circle m-3" data-bank="Mandiri">
                            </div>
                        </div> --}}

                        <!-- Bank Info Section -->
                        <div id="bank-info-details" class="d-flex justify-content-center align-items-center"
                            style="height: 120vh; ">
                            <div class="info-container bg-light p-4 rounded text-center"
                                style="width: 80%; max-width: 900px;">
                                <p>Silakan Transfer ke bank: <strong id="selected-bank"></strong><br>Nomor Rekening:
                                    <strong id="bank-account"></strong>
                                </p>
                                <p>Nominal yang harus di transfer Sejumlah: <i><strong>
                                            <span id="summary-totalhide"></span></strong></i></p>
                                <!-- <p>Harap segera transfer sebelum: <strong id="transfer-expired"></strong></p>
                                <p>Waktu tersisa untuk transfer:<br><span class="countdown" id="timer"></span></p> -->
                                <div class="d-flex justify-content-between mt-3">
                                    <button id="sudah-transfer" class="btn btn-success btn-sm">Saya Sudah
                                        Transfer</button>
                                    <button id="cetak-invoice" class="btn btn-primary btn-sm">Cetak Invoice</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <!-- Hero Start -->
    <div class="container-fluid p-0"
        style="background: url({{ url('/') }}/assets/img/bgaiwhat.png') no-repeat center center fixed; background-size: cover; position: relative;">
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;"></div>
        <div class="container d-flex justify-content-center align-items-center"
            style="position: relative; z-index: 1;">
            <div class="col-lg-10 text-center">
                {{-- <div class="hero-header col-lg-10 text-center"> --}}
                <div class="row gy-5 align-items-center d-flex justify-content-center">
                    <div class="col-lg-12 wow fadeInRight justify-content-center d-flex" data-wow-delay="0.2s">
                        <div class="container-fluid d-flex justify-content-center align-items-center vh-50">
                            <div class="text-center">
                                <h1 class="display-4 text-dark mb-4 wow fadeInUp" data-wow-delay="0.3s"
                                style="font-weight: 800; line-height: 1.2;">
                                Jagonya CS Otomatis & <span class="text-primary">CRM WhatsApp</span> Berbasis AI
                            </h1>
                                <h4 class="mb-3 fw-bold text-primary">Siap Melejitkan Omset & Profit Bisnis Anda Secara Otomatis?</h4>
                                <h4 class="mb-3">Optimalkan Kinerja CS Anda Menjadi 10x Lebih Efisien & Responsif</h4>
                                <h4 class="mb-5 h2 text-danger fw-bold">AiWhat Engine: Solusi Cerdas Masa Kini!</h4>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <img src="{{ url('/') }}/assets/img/aiwhat2.jpg" class="img-fluid zoom-delay" alt="AiWhat Dashboard - CRM WhatsApp Otomatis"
                            style="cursor: pointer; width: 200px; height: auto;"
                            onclick="alert('Fitur ini sedang dikembangkan')" />
                        <br>
                        <h2 class="display-4 text-dark mb-4 wow fadeInUp" data-wow-delay="0.3s"
                            style="font-size: 2.5rem; font-weight: 700;">Kenapa Harus AiWhat?</h2>
                        <h4 class="mt-4 text-dark mb-4 wow fadeInUp" data-wow-delay="0.3s"
                            style="text-align: justify; line-height: 1.8;">
                            <strong>AiWhat</strong> berbeda. Kami tidak berusaha menjadi segalanya (Omnichannel). Kami <b>FOKUS 100%</b> pada channel tempat uang Anda berada: <b>WhatsApp</b>.
                            <br><br>
                            Dibandingkan platform lain yang rumit, AiWhat dirancang khusus untuk pebisnis yang butuh <b>Solusi Praktis</b>. Tanpa setup berbelit, tanpa fitur gimmick yang tidak terpakai. Hanya fitur yang Anda butuhkan untuk <b>Closing Lebih Banyak</b>.
                            <br><br>
                            Ucapkan selamat tinggal pada calon pembeli yang kabur karena respon lambat. Dengan <strong>AiWhat</strong>, bisnis Anda beroperasi 24/7 tanpa henti, membangun loyalitas pelanggan, dan memastikan setiap peluang berubah menjadi <b>Closing</b> yang nyata!
                        </h4>

                    </div>
                </div>

                <div class="col-lg-12 text-center wow fadeInLeft" data-wow-delay="0.1s">
                    <h2 class="display-4 text-dark mt-5 wow fadeInUp" data-wow-delay="0.3s"
                        style="font-size: 2.5rem; font-weight: 700;">Pengelolaan Tanpa Batas</h2>
                </div>
                <div class="col-lg-12 d-flex flex-column flex-md-row align-items-center wow fadeInLeft text-center"
                    data-wow-delay="0.1s">
                    <img src="{{ url('/') }}/assets/img/pic-1.png" class="img-fluid mb-4 img-center-mobile" loading="lazy"
                        alt="Fitur Pengelolaan Pelanggan AiWhat" style="max-width: 50%; height: auto; margin-right: 20px;">
                    <div class="text-left mt-1" style="margin-top: 20px;">
                        <p class="fs-6 mb-3 wow fadeInUp text-justify-mobile" data-wow-delay="0.5s"
                            style="text-align: justify;">
                        <div class="row g-4">
                            <div class="card-body p-1 mb-0">
                                <h5 class="card-title text-primary mb-1"><strong>Respon Cepat dan Tepat</strong></h5>
                                <p class="card-text mb-1" style="text-align: justify;">AiWhat secara otomatis
                                    merespons pertanyaan pelanggan, memberikan informasi lengkap tentang produk atau
                                    layanan Bisnis Anda dalam dalam waktu cepat.</p>
                            </div>
                            <div class="card-body p-1 mt-0">
                                <h5 class="card-title text-primary mb-1"><strong>Personalisasi yang Menguatkan
                                        Hubungan</strong></h5>
                                <p class="card-text mb-1" style="text-align: justify;">AiWhat menciptakan komunikasi
                                    yang terasa personal dengan menyebut nama pelanggan di setiap interaksi.</p>
                            </div>
                            <div class="card-body p-1 mt-0">
                                <h5 class="card-title text-primary mb-1"><strong>Follow-Up Otomatis</strong></h5>
                                <p class="card-text mb-1" style="text-align: justify;">Tingkatkan konversi dengan
                                    fitur follow-up otomatis yang menghubungi pelanggan potensial secara proaktif.</p>
                            </div>
                            <div class="card-body p-1 mt-0">
                                <h5 class="card-title text-primary mb-1"><strong>Dukungan untuk Semua Jenis
                                        Bisnis</strong></h5>
                                <p class="card-text mb-1" style="text-align: justify;">Apapun bisnis Anda, AiWhat
                                    hadir untuk membantu Anda mengelola pelanggan lebih efektif dan efisien.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12 text-center wow fadeInRight" data-wow-delay="0.1s">
                    <h2 class="display-4 text-dark mt-4 wow fadeInUp" data-wow-delay="0.3s"
                        style="font-size: 2.5rem;">Fokus Closing</h2>
                </div>
                <div class="col-lg-12 d-flex flex-column flex-md-row align-items-center wow fadeInRight text-center"
                    data-wow-delay="0.1s">
                    <div class="text-left order-2 order-md-1" style="margin-top: 20px; margin-right: 20px;">
                        <p class="fs-6 mb-3 wow fadeInUp text-justify-mobile" data-wow-delay="0.5s"
                            style="text-align: justify;">
                            "Anda Fokuslah pada Closing saja, biarkan AiWhat yang menangani semua pertanyaan calon
                            pelanggan Anda. Dengan respon otomatis, cepat, dan tepat, AiWhat siap menjawab setiap
                            pertanyaan dari calon pelanggan, menjelaskan produk atau layanan Anda, dan memastikan
                            pelanggan merasa dilayani dengan baik. Hemat waktu Anda, tingkatkan konversi, dan
                            biarkan
                            AiWhat bekerja untuk bisnis Anda!"
                        </p>
                        <p class="fs-6 mb-3 wow fadeInUp text-justify-mobile" data-wow-delay="0.5s"
                            style="text-align: justify;">
                            "Dengan AiWhat, Anda tidak perlu khawatir lagi tentang kapan harus menjawab pesan
                            pelanggan,
                            atau bagaimana menjawabnya. AiWhat akan menjawab semua pertanyaan pelanggan Anda,
                            menjelaskan
                            produk atau layanan Anda, dan memastikan pelanggan merasa dilayani dengan baik. Hemat
                            waktu
                            Anda, tingkatkan konversi, dan biarkan AiWhat bekerja untuk bisnis Anda!"
                    </div>
                    <img src="{{ url('/') }}/assets/img/pic-2.png" loading="lazy"
                        class="img-fluid mb-4 order-1 order-md-2 img-center-mobile" alt="Fokus Pada Closing dengan AiWhat"
                        style="max-width: 50%; height: auto;">
                </div>

                <div class="col-lg-12 wow fadeInLeft text-center" data-wow-delay="0.1s">
                    <h2 class="display-4 text-white mb-4 wow fadeInUp bg-danger py-3 rounded-4 shadow" data-wow-delay="0.3s" style="font-weight: 800;">
                        Upgrade Bisnis Anda ke Level "Autopilot" Sekarang!
                    </h2>
                    <h4 class="mt-4 text-dark mb-4 wow fadeInUp" data-wow-delay="0.3s" style="text-align: justify;">
                        Dengan teknologi <b>AiWhat</b>, kini Anda memiliki CS, admin, atau asisten
                        pribadi virtual yang selalu siap menjawab semua kebutuhan calon pelanggan Anda secara cepat dan
                        akurat. Tidak hanya itu, fitur <b>CRM</b> (Customer Relationship Management) yang terintegrasi
                        memungkinkan melacak dan menyimpan semua interaksi pelanggan secara otomatis, Mengelola hubungan
                        pelanggan melalui personalisasi komunikasi, dan memberikan insight berbasis
                        data untuk membantu Anda memahami kebutuhan pelanggan dan
                        meningkatkan strategi bisnis Anda.
                        <br>
                        <br>
                        Dengan <strong>AiWhat</strong>, tidak hanya kebutuhan pelanggan Anda yang terpenuhi, tetapi juga
                        efisiensi tim atau karyawan Anda meningkat secara signifikan. Mereka dapat fokus pada
                        tugas-tugas strategis yang mendukung pertumbuhan bisnis, sementara <strong>AiWhat</strong>
                        menangani komunikasi pelanggan secara otomatis dan cerdas.
                    </h4>

                    {{-- <a href="https://wa.me/62895366483838?text=%F0%9F%93%B2Hallo%2C%20ini%20dengan%20Aplikasi%20%2AAiWhat%2A%20ya..%3F"
                        class="btn rounded-pill py-3 px-5 wow fadeInUp text-white"
                        style="background-color: #ff69b4; border-color: #ff69b4;" data-wow-delay="0.7s"
                        target="_blank">
                        COBA SEKARANG
                    </a> --}}
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->

    <!-- Features Section -->
    <section id="fitur" style="background: #ffffff; padding: 100px 0; position: relative;">
        <div class="container-fluid p-0">
            {{-- <hr style="border-top: 2px solid #ddd; margin: 10px 0;"> --}}
        </div>
        <div class="container">
            <div class="col-md-12 mb-5 wow fadeInDown" data-wow-delay="0.1s">
                <h2 class="text-center mb-4 text-dark fs-1 fw-bold">Fitur Layanan Unggulan</h2>
                <p class="text-center text-muted mb-5">Teknologi chatbot tercanggih yang dirancang untuk melejitkan performa bisnis Anda</p>
            </div>
            <div class="row">
                <!-- Fitur 1 -->
                <div class="col-6 col-md-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">
                    <div class="card text-center">
                        <i class="fas fa-desktop fa-3x mt-3"></i>
                        <div class="card-body">
                            <h3 class="card-title">Multi Device WA</h3>
                            <p class="card-text">Satu nomor WhatsApp bisa diakses banyak CS sekaligus dari berbagai perangkat.</p>
                        </div>
                    </div>
                </div>
                <!-- Fitur 2 -->
                <div class="col-6 col-md-4 mb-4 wow fadeInDown" data-wow-delay="0.2s">
                    <div class="card text-center">
                        <i class="fas fa-mobile-alt fa-3x mt-3"></i>
                        <div class="card-body">
                            <h3 class="card-title">UI Multi Device</h3>
                            <p class="card-text">Desain sangat responsif bisa digunakan untuk semua perangkat.</p>
                        </div>
                    </div>
                </div>
                <!-- Fitur 3 -->
                <div class="col-6 col-md-4 mb-4 wow fadeInDown" data-wow-delay="0.3s">
                    <div class="card text-center">
                        <i class="fas fa-clock fa-3x mt-3"></i>
                        <div class="card-body">
                            <h3 class="card-title">24 Jam NonStop</h3>
                            <p class="card-text">Berjalan 24 Jam Non Stop Sehingga tidak ada pertanyaan yang
                                terlewatkan.</p>
                        </div>
                    </div>
                </div>
                <!-- Fitur 4 -->
                <div class="col-6 col-md-4 mb-4 wow animate__animated animate__zoomIn" data-wow-delay="0.1s">
                    <div class="card text-center">
                        <i class="fas fa-robot fa-3x mt-3"></i>
                        <div class="card-body">
                            <h3 class="card-title">Brain-Based AI</h3>
                            <p class="card-text">Bukan sekadar balas chat, tapi "Mikir" dulu sebelum menjawab sesuai data bisnis Anda.</p>
                        </div>
                    </div>
                </div>
                <!-- Fitur 5 -->
                <div class="col-6 col-md-4 mb-4 wow animate__animated animate__zoomIn" data-wow-delay="0.2s">
                    <div class="card text-center">
                        <i class="fas fa-cloud fa-3x mt-3"></i>
                        <div class="card-body">
                            <h3 class="card-title">Cloud System</h3>
                            <p class="card-text">System berbasis Cloud sehingga tidak membebani recourse perangkat
                                Anda.</p>
                        </div>
                    </div>
                </div>
                <!-- Fitur 6 -->
                <div class="col-6 col-md-4 mb-4 wow animate__animated animate__zoomIn" data-wow-delay="0.3s">
                    <div class="card text-center">
                        <i class="fas fa-paper-plane fa-3x mt-3"></i>
                        <div class="card-body">
                            <h3 class="card-title">Automasi Pesan</h3>
                            <p class="card-text">Permudah komunikasi otomatis dengan pelanggan tanpa intervensi
                                manual.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Fitur 7 -->
                <div class="col-6 col-md-4 mb-4 wow fadeInDown" data-wow-delay="0.2s">
                    <div class="card text-center">
                        <i class="fas fa-users fa-3x mt-3"></i>
                        <div class="card-body">
                            <h3 class="card-title">CRM</h3>
                            <p class="card-text">Memungkinkan kirim pesan Followup berkala dan terjadwal secara
                                otomatis.</p>
                        </div>
                    </div>
                </div>
                {{-- <div class="col-6 col-md-4 mb-4 wow fadeInLeft" data-wow-delay="0.1s">
                    <div class="card text-center">
                        <i class="fas fa-headset fa-3x mt-3"></i>
                        <div class="card-body">
                            <h3 class="card-title">Customer Service</h3>
                            <p class="card-text">Layanan CS responsif Setiap saat untuk semua kebutuhan Anda.</p>
                        </div>
                    </div>
                </div> --}}
                <!-- Fitur 8 -->
                <div class="col-6 col-md-4 mb-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="card text-center">
                        <i class="fas fa-cogs fa-3x mt-3"></i>
                        <div class="card-body">
                            <h3 class="card-title">Custom Optimasi</h3>
                            <p class="card-text">Optimalkan proses bisnis sesuai kebutuhan Usaha dan Bisnis Anda.
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Fitur 9 -->
                <div class="col-6 col-md-4 mb-4 wow fadeInRight" data-wow-delay="0.1s">
                    <div class="card text-center">
                        <i class="fas fa-brain fa-3x mt-3"></i>
                        <div class="card-body">
                            <h3 class="card-title">Integrasi AI</h3>
                            <p class="card-text">Memungkinkan sistem untuk merespons pesan otomatis dengan akurasi
                                tinggi.</p>
                        </div>
                    </div>
                </div>

                <!-- Fitur 10 -->
                <div class="col-6 col-md-4 mb-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="card text-center">
                        <i class="fas fa-microphone fa-3x mt-3"></i>
                        <div class="card-body">
                            <h3 class="card-title">Multimedia Bot</h3>
                            <p class="card-text">Mampu memahami dan merespons Gambar, Voice Note (Audio), hingga Video untuk interaksi yang nyata.</p>
                        </div>
                    </div>
                </div>

                <!-- Fitur 11 -->
                <div class="col-6 col-md-4 mb-4 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="card text-center">
                        <i class="fas fa-reply-all fa-3x mt-3"></i>
                        <div class="card-body">
                            <h3 class="card-title">Sistem Follow-up</h3>
                            <p class="card-text">Otomatis mengejar (follow-up) calon pelanggan yang belum closing agar omset naik signifikan.</p>
                        </div>
                    </div>
                </div>

                <!-- Fitur 12 -->
                <div class="col-6 col-md-4 mb-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="card text-center">
                        <i class="fas fa-keyboard fa-3x mt-3"></i>
                        <div class="card-body">
                            <h3 class="card-title">Human-like Interaction</h3>
                            <p class="card-text">Simulasi mengetik dan jeda waktu respon yang alami, membuat bot Anda tidak terasa kaku.</p>
                        </div>
                    </div>
                </div>

                <!-- Fitur 13 -->
                <div class="col-6 col-md-4 mb-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="card text-center">
                        <i class="fas fa-user-shield fa-3x mt-3"></i>
                        <div class="card-body">
                            <h3 class="card-title">Smart Bot Control</h3>
                            <p class="card-text">Mute bot secara cerdas atau pindahkan handle ke Admin/Human saat dibutuhkan interaksi mendalam.</p>
                        </div>
                    </div>
                </div>

                <!-- Fitur 14 -->
                <div class="col-md-4 mb-4 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="card text-center">
                        <i class="fas fa-database fa-3x mt-3"></i>
                        <div class="card-body">
                            <h3 class="card-title">AI Data Source (ADS)</h3>
                            <p class="card-text">Gunakan database produk/layanan Anda sendiri sebagai sumber jawaban bot yang sangat akurat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Free Trial Section -->
    <section class="py-5 bg-primary text-white text-center">
        <div class="container">
            <h2 class="fw-bold mb-4">Coba AiWhat Gratis Sekarang!</h2>
            <p class="lead mb-5">Dapatkan akses trial 7 hari untuk mencoba semua fitur canggih kami tanpa komitmen apapun.</p>
            <a href="#daftar" class="btn btn-light btn-lg rounded-pill px-5 shadow-sm" onclick="document.getElementById('daftar').style.display='block'; document.getElementById('paket-label').textContent='Trial'; document.getElementById('paket').value='Trial'; document.getElementById('paket').dispatchEvent(new Event('change')); document.getElementById('daftar').scrollIntoView({behavior: 'smooth'}); return false;">Mulai Trial Gratis</a>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="harga" style="background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%); padding: 100px 0;">
        <div class="container-fluid p-0">
            {{-- <hr style="border-top: 0px solid #ddd; margin: 10;"> --}}
        </div>
        <div class="container">
            <div class="col-md-12 mb-5 wow fadeInDown" data-wow-delay="0.1s">
                <h2 class="text-center mb-2 text-dark fs-1 fw-bold">Pilihan Paket Investasi</h2>
                <p class="text-center text-muted mb-5">Pilih paket yang paling sesuai dengan skala bisnis dan kebutuhan otomasi Anda</p>
                <div class="row mb-4">
                    <div class="row">
                        <!-- Basic Package -->
                        @foreach ($pakets as $item)
                            <div class="col-md-4 mb-4 paket-item">
                                @php
                                    $cardClass = '';
                                    $headerClass = 'bg-primary text-white';
                                    if (trim(strtolower($item->name)) == 'office') {
                                        $cardClass = 'card-office';
                                        $headerClass = ''; // Handled by CSS gradient
                                    } elseif (trim(strtolower($item->name)) == 'corporate') {
                                        $cardClass = 'card-corporate';
                                        $headerClass = ''; // Handled by CSS gradient
                                    }
                                @endphp
                                <div class="card text-center d-flex flex-column shadow-lg {{ $cardClass }}"
                                    style="min-height: 100%; position: relative;">
                                    @if (trim(strtolower($item->name)) == 'office')
                                        <div class="badge-recommended">Recommended</div>
                                    @endif
                                    @if (trim(strtolower($item->name)) == 'corporate')
                                        <div class="badge-premium">Premium</div>
                                    @endif
                                    <div class="card-header {{ $headerClass }}">
                                        <h3 class="card-title mb-0">{{ $item->name ?? '' }}</h3>
                                    </div>
                                    <div class="card-body flex-grow-1">
                                        <div class="price mb-3">
                                            <span class="h3">Rp
                                                {{ number_format($item->perbulan ?? 0, 0, ',', '.') ?? '' }}</span>
                                            <small class="text-muted">/ bulan</small>
                                        </div>
                                        {!! $item->description ?? '' !!}
                                    </div>
                                    <div class="card-footer bg-transparent border-0 pb-4">
                                        <button class="btn btn-primary w-100 py-2 rounded-pill shadow-sm"
                                            data-paket="{{ $item->name ?? '' }}"
                                            data-perbulan="{{ $item->perbulan ?? 0 }}"
                                            data-persemester="{{ $item->persemester ?? 0 }}"
                                            data-pertahun="{{ $item->pertahun ?? 0 }}"
                                            data-paket-id="{{ $item->id ?? 0 }}">Pilih
                                            Paket</button>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        {{-- <!-- Office Package -->
                        <div class="col-md-4 mb-4">
                            <div class="card text-center d-flex flex-column shadow-lg" style="min-height: 100%;">
                                <div class="card-header bg-success text-white">
                                    <h3 class="card-title mb-0">Office</h3>
                                </div>
                                <div class="card-body flex-grow-1">
                                    <div class="price mb-3">
                                        <span class="h3">Rp 29.000</span>
                                        <small class="text-muted">/ bulan</small>
                                    </div>
                                    <ul class="list-unstyled custom-list">
                                        <li class="mb-2"><i class="fas fa-users text-success me-2"></i> Multiple
                                            user support</li>
                                        <li class="mb-2"><i class="fas fa-server text-success me-2"></i> 1
                                            Server
                                            Whatsapp</li>
                                        <li class="mb-2"><i class="fas fa-question-circle text-success me-2"></i>
                                            5.000 question</li>
                                        <li class="mb-2"><i class="fas fa-broadcast-tower text-success me-2"></i>
                                            Broadcast</li>
                                        <li class="mb-2"><i class="fas fa-code text-success me-2"></i> Integrasi
                                            API
                                        </li>
                                    </ul>
                                </div>
                                <div class="card-footer">
                                    <button class="btn btn-primary w-100" data-paket="Office">Pilih Paket</button>
                                </div>
                            </div>
                        </div>

                        <!-- Corporate Package -->
                        <div class="col-md-4 mb-4">
                            <div class="card text-center d-flex flex-column shadow-lg" style="min-height: 100%;">
                                <div class="card-header bg-warning text-dark">
                                    <h3 class="card-title mb-0">Corporate</h3>
                                </div>
                                <div class="card-body flex-grow-1">
                                    <div class="price mb-3">
                                        <span class="h3">Rp 59.000</span>
                                        <small class="text-muted">/ bulan</small>
                                    </div>
                                    <ul class="list-unstyled custom-list">
                                        <li class="mb-2"><i class="fas fa-users text-success me-2"></i> Multiple
                                            user support</li>
                                        <li class="mb-2"><i class="fas fa-server text-success me-2"></i> 2
                                            Server
                                            Whatsapp</li>
                                        <li class="mb-2"><i class="fas fa-question-circle text-success me-2"></i>
                                            10.000 question</li>
                                        <li class="mb-2"><i class="fas fa-broadcast-tower text-success me-2"></i>
                                            Broadcast</li>
                                        <li class="mb-2"><i class="fas fa-clock text-success me-2"></i>
                                            Scheduled
                                            message</li>
                                        <li class="mb-2"><i class="fas fa-code text-success me-2"></i> Integrasi
                                            API
                                        </li>
                                        <li class="mb-2"><i class="fas fa-desktop text-success me-2"></i>
                                            Dukungan
                                            multi-platform</li>
                                    </ul>
                                </div>
                                <div class="card-footer">
                                    <button class="btn btn-primary w-100" data-paket="Corporate">Pilih Paket</button>
                                </div>
                            </div>
                        </div> --}}
                </div>

                <div class="text-center mt-5 mb-5 wow fadeInUp" data-wow-delay="0.1s">
                    <a href="#daftar" class="btn btn-danger btn-lg rounded-pill px-5 shadow-lg wow pulse infinite" 
                       data-wow-duration="2s" 
                       style="font-weight: 800; letter-spacing: 1px; border: 4px solid rgba(255,255,255,0.3); font-size: 1.5rem;" 
                       onclick="document.getElementById('daftar').style.display='block'; document.getElementById('paket-label').textContent='Trial'; document.getElementById('paket').value='Trial'; document.getElementById('paket').dispatchEvent(new Event('change')); document.getElementById('daftar').scrollIntoView({behavior: 'smooth'}); return false;">
                        <i class="fas fa-rocket me-2"></i>DAFTAR FREE TRIAL SEKARANG!
                    </a>
                    <p class="mt-3 text-muted fw-bold">🎁 Gratis Akses Penuh Selama 7 Hari</p>
                </div>

                <p class="text-center">Kami juga menyediakan paket <b>Enterprise</b> bisa Rebranding untuk kebutuhan bisnis Anda dan bisa
                    jual kembali. Silakan hubungi kami untuk informasi lebih lanjut <a href="https://wa.me/628112663637?text=Halo%20Admin,%20Saya%20tertarik%20dengan%20Paket%20Enterprise" target="_blank"><b style="color: red;">KLIK
                        DISINI</b></a></p>
            </div>
        </div>
    </section>
    <!-- Pricing End -->

    <!-- Pendaftaran Section -->
    <div id="daftar" class="container-fluid price py-5" style="display: none;">
        <div class="container py-5">
            <div class="text-center mx-auto mb-5 wow fadeInUp bg-warning p-3" data-wow-delay="0.1s"
                style="max-width: 900px;">
                <h4 class="text-primary">Daftar Sekarang Juga Dan Dapatkan Discount Menarik</h4>
            </div>
            <div class="row g-5 justify-content-center">
                <div class="col-md-12 col-lg-12 col-xl-12 wow fadeInUp" data-wow-delay="0.3s">

                    <div class="price-item bg-light rounded text-center">
                        <div class="text-center text-primary d-flex flex-column justify-content-center p-4"
                            style="width: 100%; height: 160px;">
                            <p class="fs-2 fw-bold text-uppercase mb-1">Form Pendaftaran</p>
                            <div class="d-flex justify-content-center mb-1">
                                <strong class="align-self-start me-1">Paket:</strong>
                                <p class="mb-0"><span class="display-7" id="paket-label">Belum dipilih</span>
                                </p>
                            </div>
                        </div>
                        <div class="text-start p-5 pt-0">
                            {{-- form sementara --}}
                            <form method="POST" action="/order/form-store">
                                @csrf
                                <div class="row g-3">
                                    <!-- Sapaan, Panggilan, dan Nama -->
                                    <div class="col-lg-4 col-md-12">
                                        <div class="mb-3">
                                            <label for="sapaan" class="form-label">Sapaan</label>
                                                <select id="sapaan" name="sapaan" class="form-select" required
                                                value="{{ old('sapaan') }}">
                                                <option value="" disabled>Pilih Sapaan</option>
                                                <option value="Pak">Pak</option>
                                                <option value="Bu">Bu</option>
                                                <option value="Mas">Mas</option>
                                                <option value="Mbak">Mbak</option>
                                                <option value="Kak">Kak</option>
                                                <option value="Ko">Ko</option>
                                                <option value="Ci">Ci</option>
                                                <option value="Bang">Bang</option>
                                                <option value="Bro">Bro</option>
                                                <option value="Sis">Sis</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12">
                                        <div class="mb-3">
                                            <label for="panggilan" class="form-label">Panggilan</label>
                                            <input type="text" id="panggilan" name="panggilan"
                                                value="{{ old('panggilan') }}" class="form-control" required
                                                placeholder="Masukkan Nama Panggilan Anda">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Nama Lengkap</label>
                                            <input type="text" id="name" name="name" class="form-control"
                                                value="{{ old('name') }}" required
                                                placeholder="Masukkan Nama Lengkap Anda">
                                        </div>
                                    </div>
                                    <!-- Jenis Kelamin -->
                                    <div class="col-lg-4 col-md-12">
                                        <div class="mb-3">
                                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                            <select id="jenis_kelamin" name="jenis_kelamin" class="form-select"
                                                value="{{ old('jenis_kelamin') }}" required>
                                                <option value="" disabled>Pilih Jenis Kelamin</option>
                                                <option value="L">Laki-laki</option>
                                                <option value="P">Perempuan</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Nomor Whatsapp dan Email -->
                                    <div class="col-lg-4 col-md-12">
                                        <div class="mb-3">
                                            <label for="phone" class="form-label">Nomor Whatsapp</label>
                                            <input type="text" id="phone" name="phone"
                                                class="form-control @error('phone') is-invalid @enderror"
                                                value="{{ old('phone') }}" required
                                                placeholder="Masukkan Nomor Whatsapp Aktif Anda">
                                            @error('phone')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12">
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" id="email" name="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                value="{{ old('email') }}" required
                                                placeholder="Masukkan Alamat Email Anda">
                                            @error('email')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <!-- Paket dan Sewa Bulan -->
                                    <div class="col-lg-4 col-md-12">
                                        <div class="mb-3">
                                            <label for="paket" class="form-label">Akun</label>
                                            <select id="paket" name="paket" class="form-select"
                                                value="{{ old('paket') }}" required>
                                                <option value=""disabled>Jenis Akun</option>
                                                 <option value="Trial">Trial</option>
                                                <option value="Pro">Pro</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12" id="diskon-form" style="display: none;">
                                        <div class="mb-3">
                                            <label for="kode_diskon" class="form-label">
                                                <i class="fas fa-ticket-alt me-1 text-primary"></i> Kode Diskon
                                                <span style="color: red; font-size: 12px;">*kalau ada</span>
                                            </label>
                                            <input type="text" id="kode_diskon" name="kode_diskon"
                                                class="form-control" value="{{ old('kode_diskon') }}"
                                                placeholder="Contoh: SEMINAR-AI">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12" id="langganan-form" style="display: none;">
                                        <div class="mb-3">
                                            <label for="langganan" class="form-label">Langganan</label>
                                            <select id="langganan" name="langganan" class="form-select"
                                                value="{{ old('langganan') }}">
                                                <option value="" disabled selected>Pilih Langganan</option>
                                                <option value="1">1 Bulan </option>
                                                <option value="6">6 Bulan <span
                                                        style="color: red; font-size: 12px; font-style: italic;">(discount
                                                        1 bulan)</span></option>
                                                <option value="12">12 Bulan <span
                                                        style="color: red; font-size: 12px; font-style: italic;">(discount
                                                        2 bulan)</span></option>
                                            </select>
                                        </div>
                                    </div>
                                    <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            const kodeDiskonInput = document.getElementById('kode_diskon');
                                            const langgananSelect = document.getElementById('langganan');

                                            kodeDiskonInput.addEventListener('input', function() {
                                                if (kodeDiskonInput.value.trim() !== '') {
                                                    // Jika kode diskon diisi, hanya tampilkan opsi 12 Bulan
                                                    langgananSelect.innerHTML = `
                                                            <option value="12">12 Bulan</option>
                                                        `;
                                                } else {
                                                    // Jika kode diskon dikosongkan, tampilkan semua opsi
                                                    langgananSelect.innerHTML = `
                                                            <option value="" disabled selected>Pilih Langganan</option>
                                                            <option value="1">1 Bulan</option>
                                                            <option value="6">6 Bulan</option>
                                                            <option value="12">12 Bulan</option>
                                                        `;
                                                }
                                            });
                                        });
                                    </script>
                                    <input type="hidden" id="paket_id" name="paket_id">
                                    <div class="col-lg-4 col-md-12" id="produk-form" style="display: none;">
                                        <div class="mb-3">
                                            <label for="produk" class="form-label">Produk</label>
                                            <select id="produk" name="produk" class="form-select">
                                                <option value="Trial">Trial</option>
                                                <option value="Personal">Personal</option>
                                                <option value="Office">Office</option>
                                                <option value="Corporate">Corporate</option>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- Baris Baru untuk Referral dan Alamat -->
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-12" id="referral-form">
                                                <div class="mb-3">
                                                    <label for="referral" class="form-label">
                                                        <i class="fas fa-user-friends me-1 text-primary"></i> Kode Referral
                                                        <span style="color: red; font-size: 12px;">{{ $kode ? '' : '*kalau ada' }}</span>
                                                    </label>
                                                    <input type="text" id="referral" name="referral"
                                                        value="{{ $kode ?? old('referral') }}" class="form-control"
                                                        {{ $kode ? 'readonly' : '' }}
                                                        placeholder="Masukkan Kode Referral Teman">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label for="alamat" class="form-label">Alamat</label>
                                            <textarea id="alamat" name="alamat" class="form-control" rows="3" required value="{{ old('alamat') }}"
                                                placeholder="Masukkan Alamat Lengkap Anda">{{ old('alamat') }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <button class="btn btn-light rounded-pill py-2 px-5 mx-auto d-block" type="submit">D
                                    A F T A R</button>
                                
                                <div class="text-center mt-4">
                                    <div class="d-flex align-items-center justify-content-center mb-3">
                                        <hr class="w-100"><span class="px-2 text-white small" style="white-space: nowrap;">Atau</span><hr class="w-100">
                                    </div>
                                    <a href="{{ route('login.google') }}" class="btn btn-white bg-white rounded-pill py-2 px-4 shadow-sm text-dark fw-bold">
                                        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google" style="width: 20px; margin-right: 10px;">
                                        Daftar / Login dengan Google
                                    </a>
                                </div>
                            </form>
                            {{-- form asli --}}
                            {{-- <form id="registrationForm">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-lg-2 col-md-12">
                                        <div class="mb-3">
                                            <label for="sapaan" class="form-label"><b>Sapaan</b></label>
                                            <select id="sapaan" name="sapaan" class="form-select" required>
                                                <option value="" disabled selected>pilih sapaan</option>
                                                <option value="Pak">Pak</option>
                                                <option value="Bu">Bu</option>
                                                <option value="Mas">Mas</option>
                                                <option value="Mbak">Mbak</option>
                                                <option value="Bro">Bro</option>
                                                <option value="Sis">Sis</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12">
                                        <div class="mb-3">
                                            <label for="panggilan" class="form-label"><b>Panggilan</b></label>
                                            <input type="text" id="panggilan" name="panggilan"
                                                class="form-control" required placeholder="isi nama panggilan Anda">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12">
                                        <div class="mb-3">
                                            <label for="name" class="form-label"><b>Nama Lengkap</b></label>
                                            <input type="text" id="name" name="name" class="form-control"
                                                required placeholder="isikan nama lengkap Anda">
                                        </div>
                                    </div>

                                    <!-- Jenis Kelamin -->
                                    <div class="col-lg-4 col-md-12">
                                        <div class="mb-3">
                                            <label for="jenis_kelamin" class="form-label"><b>Jenis
                                                    Kelamin</b></label>
                                            <select id="jenis_kelamin" name="jenis_kelamin" class="form-select"
                                                required>
                                                <option value="" disabled selected>pilih jenis kelamin
                                                </option>
                                                <option value="L">Laki-laki</option>
                                                <option value="P">Perempuan</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Nomor Whatsapp dan Email -->
                                    <div class="col-lg-4 col-md-12">
                                        <div class="mb-3">
                                            <label for="phone" class="form-label"><b>Nomor Whatsapp</b></label>
                                            <input type="number" id="phone" name="phone" class="form-control"
                                                required placeholder="masukkan nomor whatsapp aktif Anda">
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12">
                                        <div class="mb-3">
                                            <label for="email" class="form-label"><b>Email</b></label>
                                            <input type="email" id="email" name="email" class="form-control"
                                                required placeholder="masukkan alamat email Anda">
                                        </div>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-lg-4 col-md-12">
                                            <div class="mb-3">
                                                <label for="kota" class="form-label"><b>Kota</b></label>
                                                <input id="kota" name="kota" class="form-control"
                                                    rows="3" required placeholder="isikan kota Anda"></input>
                                            </div>
                                        </div>

                                        <!-- Langganan -->
                                        <div class="col-lg-4 col-md-12 position-relative">
                                            <div class="mb-3">
                                                <label for="langganan" class="form-label"><b>Langganan</b></label>
                                                <select id="langganan" name="langganan" class="form-select" required>
                                                    <option value="" disabled selected>pilih langganan
                                                    </option>
                                                    <option value="3b">3 Bulan</option>
                                                    <option value="6b">6 Bulan</option>
                                                    <option value="12b">12 Bulan</option>
                                                </select>
                                                <div id="warning-message" class="warning-message"
                                                    style="display: none;">
                                                    <i class="fas fa-exclamation-triangle" style="color: red;"></i>
                                                    <b>Special Discount</b><br>
                                                    - Jika pilih 6 bln maka discount 1 bln<br>
                                                    - Jika pilih 12 bln maka discount 2 bln
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-light rounded-pill py-2 px-5 mx-auto d-block submit-btn"
                                    type="submit">
                                    <b>S U B M I T</b>
                                </button>
                            </form> --}}
                        </div>
                    </div>
                </div>
            </div>
            {{-- end form pendaftaran --}}
        </div>
    </div>
    <!-- Form End -->

    <!-- Summary Section -->
    <div id="invoiceSection" style="display: none;" class="container mt-2">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-8 col-sm-12 mb-2">
                <div id="summaryContainer" class="summary-container bg-white border rounded shadow p-4 w-100 mt-3">

                    <!-- Invoice Title and Number -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="invoice-title text-primary">Invoice</h2>
                        <span id="invoice-number" class="badge badge-primary">INV-123456</span>
                    </div>

                    <!-- Invoice Information -->
                    <div class="invoice-info mb-3">
                        <p>Selamat! <strong><span id="invoice-nama"></span></strong>, Anda telah berhasil mendaftar
                            untuk berlangganan <b>AiWhat.in</b> dengan menggunakan:</p>
                        <p>Email: <strong><span id="invoice-email"></span></strong> | Phone: <strong><span
                                    id="invoice-phone"></span></strong></p>
                    </div>

                    <!-- Payment Summary -->
                    <div class="payment-summary mb-3">
                        <h4 style="font-size: 20px;">Ringkasan Pembayaran</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm small-font">
                                <tr>
                                    <td class="col-8">Biaya Registrasi <i><small>(hanya sekali di
                                                awal)</small></i>:
                                    </td>
                                    <td class="col-4"><span id="invoice-biaya">Rp 1.500.000</span></td>
                                </tr>
                                <tr>
                                    <td class="col-8">Harga Langganan untuk <span id="invoice-paket-name"></span>
                                        (<span id="invoice-durasi"></span>) :</td>
                                    <td class="col-4"><span id="invoice-harga"></span></td>
                                </tr>
                                <tr>
                                    <td class="col-8">Diskon:</td>
                                    <td class="col-4"><span id="invoice-diskon"></span></td>
                                </tr>
                                <tr>
                                    <td class="col-8"><strong>Jumlah Yang harus Dibayar:</strong></td>
                                    <td class="col-4 total-amount"><strong><span id="invoice-total"></span></strong>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <p class="note"><strong>CATATAN:</strong> Pastikan Anda transfer sesuai nominal yang
                            tertera
                            di atas. Harap segera transfer sebelum <strong><span id="invoice-batas-transfer">31
                                    Desember 2024</span></strong> agar dapat segera kami proses.</p>
                    </div>

                    <!-- Payment Method Section -->
                    <div class="payment-method">
                        <div id="bank-selection" class="bank-container d-flex align-items-center flex-wrap mb-10">
                            <h4 style="font-size: 20px;">Pilih Pembayaran Melalui:</h4>
                            <img src="{{ url('/') }}/assets/img/logo-bca.png" alt="BCA"
                                class="bank-logo img-fluid rounded-circle m-3" data-bank="BCA">
                            <img src="{{ url('/') }}/assets/img/logo-bri.png" alt="BRI"
                                class="bank-logo img-fluid rounded-circle m-3" data-bank="BRI">
                            <img src="{{ url('/') }}/assets/img/logo-mandiri.png" alt="Mandiri"
                                class="bank-logo img-fluid rounded-circle m-3" data-bank="Mandiri">
                        </div>
                    </div>

                    <!-- Bank Info Section -->
                    <div id="bank-info-details" class="d-flex justify-content-center align-items-center"
                        style="height: 120vh; display: none;">
                        <div class="info-container bg-light p-4 rounded text-center"
                            style="width: 80%; max-width: 900px;">
                            <p>Silakan Transfer ke bank: <strong id="selected-bank"></strong><br>Nomor Rekening:
                                <strong id="bank-account"></strong>
                            </p>
                            <p>Nominal yang harus di transfer Sejumlah: <i><strong>
                                        <span id="summary-totalhide"></span></strong></i></p>
                            <p>Harap segera transfer sebelum: <strong id="transfer-expired"></strong></p>
                            <p>Waktu tersisa untuk transfer:<br><span class="countdown" id="timer"></span></p>
                            <div class="d-flex justify-content-between mt-3">
                                <button id="sudah-transfer" class="btn btn-success btn-sm">Saya Sudah
                                    Transfer</button>
                                <button id="cetak-invoice" class="btn btn-primary btn-sm">Cetak Invoice</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <section id="faq" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5 wow fadeInDown">
                <h2 class="fw-bold">Pertanyaan Umum (FAQ)</h2>
                <p class="text-muted">Masih punya pertanyaan? Berikut adalah jawaban untuk hal-hal yang sering ditanyakan.</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="accordionFAQ">
                        <div class="accordion-item mb-3 border-0 shadow-sm rounded">
                            <h2 class="accordion-header">
                                <button class="accordion-button rounded" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Apakah saya butuh WhatsApp Business API?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    Tidak harus. AiWhat dapat digunakan dengan nomor WhatsApp biasa maupun WhatsApp Business tanpa memerlukan API resmi yang mahal.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3 border-0 shadow-sm rounded">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed rounded" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Apakah nomor saya aman dari blokir?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    Sistem kami dirancang dengan simulasi "Human-like Interaction" (mengetik dan jeda waktu) untuk meminimalisir risiko blokir. Namun, kami tetap menyarankan penggunaan yang wajar sesuai kebijakan WhatsApp.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3 border-0 shadow-sm rounded">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed rounded" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Apakah bisa diintegrasikan dengan database produk saya?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                                <div class="accordion-body">
                                    Sangat bisa! Fitur AI Data Source (ADS) kami memungkinkan Anda mengunggah data produk/layanan sendiri agar AI bisa menjawab dengan akurat sesuai bisnis Anda.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimoni Section -->
    <section id="testimoni" style="background-color:#e3f2fd; padding: 10px 0;" class="py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="mb-3">Testimoni Pengguna</h2>
                <p class="text-muted">
                    Berikut adalah ulasan dari pengguna yang puas dengan layanan kami. Kami selalu berusaha
                    memberikan
                    pengalaman terbaik untuk setiap pelanggan.
                </p>
            </div>
            <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <!-- Testimonial 1 -->
                    <div class="carousel-item active">
                        <div class="row justify-content-center">
                            <div class="col-md-6">
                                <div class="card text-center border-0 shadow-sm">
                                    <img src="{{ url('/') }}/assets/img/testi-1.webp" loading="lazy"
                                        class="rounded-circle mx-auto mt-4" alt="User Image"
                                        style="width: 50px; height: 50px;">
                                    <div class="card-body">
                                        <h5 class="card-title">Budi Santoso</h5>
                                        <p class="text-muted">CEO, PT. Abadi</p>
                                        <p class="card-text">
                                            "Layanan yang sangat membantu! Dengan menggunakan AiWhat, komunikasi
                                            dengan
                                            pelanggan kami menjadi jauh lebih efisien dan responsif. Sangat
                                            direkomendasikan!"
                                        </p>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 2 -->
                    <div class="carousel-item">
                        <div class="row justify-content-center">
                            <div class="col-md-6">
                                <div class="card text-center border-0 shadow-sm">
                                    <div class="card-body">
                                        <img src="{{ url('/') }}/assets/img/testi-2.webp" loading="lazy"
                                            class="rounded-circle mx-auto mt-4" alt="User Image"
                                            style="width: 50px; height: 50px;">
                                        <h5 class="card-title">Siti Nurhaliza</h5>
                                        <p class="text-muted">Marketing Manager, CV. Maju Terus</p>
                                        <p class="card-text">
                                            "Fitur Auto Follow-Up dan Schedul Message sangat memudahkan kami untuk
                                            tetap
                                            terhubung dengan pelanggan tanpa harus bekerja lebih keras. Benar-benar
                                            menghemat waktu!"
                                        </p>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 3 -->
                    <div class="carousel-item">
                        <div class="row justify-content-center">
                            <div class="col-md-6">
                                <div class="card text-center border-0 shadow-sm">
                                    <img src="{{ url('/') }}/assets/img/testimonial-img-3.jpg" loading="lazy"
                                        class="rounded-circle mx-auto mt-4" alt="User Image"
                                        style="width: 50px; height: 50px;">
                                    <div class="card-body">
                                        <h5 class="card-title">Andi Prasetyo</h5>
                                        <p class="text-muted">Founder, AndiTech</p>
                                        <p class="card-text">
                                            "AiWhat benar-benar mengubah cara kami berinteraksi dengan pelanggan.
                                            Respon
                                            yang lebih cepat dan akurat, serta kemudahan dalam mengelola pesan
                                            membuat
                                            bisnis kami lebih berkembang!"
                                        </p>
                                        <div class="rating">
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                            <i class="fas fa-star text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Carousel Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>
    <!-- Testimoni End -->

    <!-- Career Section -->
    <section id="career" class="py-5 bg-light" style="display: none;">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="mb-3">Affiliate Program</h2>
                <p class="text-muted">Bergabunglah dengan program affiliate kami dan jadilah bagian dari kesuksesan
                    AiWhat!</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h4 class="card-title text-center">Mengapa Bergabung?</h4>
                            <p class="card-text mt-3">
                                Dapatkan <strong>komisi sampai 30%</strong> untuk setiap penjualan yang Anda
                                referensikan.
                                Program ini memberikan kesempatan besar untuk menghasilkan pendapatan tambahan
                                dengan
                                mempromosikan aplikasi AiWhat.
                            </p>
                            <ul class="list-unstyled text-left">
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Proses mudah dan transparan tanpa memerlukan keahlian khusus.
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Penghasilan pasif untuk setiap pelanggan yang terus berlangganan.
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Akses ke materi promosi eksklusif untuk memudahkan Anda.
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    Sistem pelaporan real-time untuk memantau kinerja Anda.
                                </li>
                            </ul>

                            <h4 class="card-title text-center">Syarat menjadi Affiliate</h4>
                            <p class="text-left">Untuk menjadi Affiliate AiWhat, Anda harus memenuhi:</p>
                            <ul class="list-unstyled text-left">
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Memiliki
                                    akun
                                    AiWhat aktif</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Langganan
                                    Akun
                                    AiWhat minimal 12 bulan</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Memiliki
                                    passion di bidang teknologi</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Memiliki
                                    kemampuan komunikasi yang baik</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Memiliki
                                    kemampuan marketing yang baik</li>
                            </ul>

                            <h4 class="card-title text-center">Benefit Affiliate</h4>
                            <p class="text-left">Dengan bergabung sebagai Affiliate AiWhat, Anda akan mendapatkan
                                berbagai benefit menarik, antara lain:</p>
                            <ul class="list-unstyled text-left">
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Komisi sampai
                                    30%
                                    untuk setiap penjualan yang Anda referensikan</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Akses ke
                                    dashboard Reseller untuk melihat performa Anda</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Bantuan
                                    dan
                                    dukungan dari tim marketing kami</li>
                                <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Kesempatan
                                    untuk menjadi bagian dari tim kami</li>
                            </ul>

                            <div class="text-center mt-4">
                                <p>Setelah pendaftaran Anda disetujui, Anda akan menerima link referral unik yang
                                    dapat
                                    Anda bagikan kepada calon pelanggan. Setiap pembelian melalui link referral Anda
                                    akan memberikan komisi sebesar 10% dari total penjualan.</p>
                                <p class="fw-bold">Jangan lewatkan kesempatan ini untuk menjadi bagian dari
                                    pertumbuhan
                                    kami dan mendapatkan penghasilan tambahan seumur hidup!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                {{-- <a href="#" class="btn btn-primary btn-lg">Daftar Sekarang</a> --}}
            </div>
        </div>
    </section>
    <!-- Career End -->

    <!-- Footer Start -->
    <footer id="contact" class="bg-dark text-white pt-5 pb-4">
        <div class="container text-center text-md-start">
            <div class="row text-center text-md-start">
                <!-- Brand Profile -->
                <div class="col-md-3 col-lg-3 col-xl-3 mx-auto mt-3">
                    <img src="{{ url('/') }}/assets/img/logo-ah.png" height="40" class="mb-4" alt="AiWhat Logo">
                    <p class="text-light small">
                        AiWhat adalah solusi CRM WhatsApp otomatis berbasis AI yang dirancang untuk membantu bisnis Anda tumbuh lebih cepat dengan layanan pelanggan 24/7.
                    </p>
                </div>

                <!-- Navigation -->
                <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold text-primary">Navigasi</h5>
                    <p><a href="{{ url('/') }}" class="text-white text-decoration-none">Beranda</a></p>
                    <p><a href="#fitur" class="text-white text-decoration-none">Fitur</a></p>
                    <p><a href="#harga" class="text-white text-decoration-none">Harga</a></p>
                    <p><a href="{{ url('/blog') }}" class="text-white text-decoration-none">Blog</a></p>
                </div>

                <!-- Legal -->
                <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold text-primary">Legal</h5>
                    <p><a href="{{ url('/kebijakan-privasi') }}" class="text-white text-decoration-none">Kebijakan Privasi</a></p>
                    <p><a href="{{ url('/syarat-dan-ketentuan') }}" class="text-white text-decoration-none">Syarat & Ketentuan</a></p>
                </div>

                <!-- Contact -->
                <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
                    <h5 class="text-uppercase mb-4 font-weight-bold text-primary">Kontak</h5>
                    <p><i class="fas fa-envelope mr-3"></i> support@aiwhat.in</p>
                    <p><i class="fab fa-whatsapp mr-3"></i> +62 811-2663-637</p>
                    <p><i class="fas fa-home mr-3"></i> Indonesia</p>
                </div>
            </div>

            <hr class="mb-4">

            <div class="row align-items-center">
                <div class="col-md-7 col-lg-8">
                    <p class="text-light">
                        Copyright &copy; 2023 - All rights reserved by:
                        <a href="{{ url('/') }}" style="text-decoration: none;">
                            <strong class="text-primary">AiWhat</strong>
                        </a>
                    </p>
                </div>
                <!-- Social Media (Placeholders) -->
                <div class="col-md-5 col-lg-4">
                    <div class="text-center text-md-end">
                        <ul class="list-unstyled list-inline">
                            <li class="list-inline-item">
                                <a href="#" class="btn-floating btn-sm text-white" style="font-size: 23px;"><i class="fab fa-facebook"></i></a>
                            </li>
                            <li class="list-inline-item">
                                <a href="#" class="btn-floating btn-sm text-white" style="font-size: 23px;"><i class="fab fa-instagram"></i></a>
                            </li>
                            <li class="list-inline-item">
                                <a href="#" class="btn-floating btn-sm text-white" style="font-size: 23px;"><i class="fab fa-linkedin"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Floating WhatsApp Button -->
        <a href="{{ 'https://wa.me/' . ($nomor_ref ?? '628112663637') }}" class="whatsapp-float" target="_blank" id="whatsapp-link">
            <i class="fab fa-whatsapp whatsapp-icon"></i>
        </a>
    </footer>
    <!-- Footer End -->
</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<!-- JavaScript Libraries -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ url('/') }}/assets/lib/wow/wow.min.js"></script>
<script src="{{ url('/') }}/assets/lib/easing/easing.min.js"></script>
<script src="{{ url('/') }}/assets/lib/waypoints/waypoints.min.js"></script>
<script src="{{ url('/') }}/assets/lib/counterup/counterup.min.js"></script>
<script src="{{ url('/') }}/assets/lib/owlcarousel/owl.carousel.min.js"></script>
<script src="{{ url('/') }}/assets/lib/lightbox/js/lightbox.min.js"></script>


<!-- Template Javascript -->
<script src="{{ url('/') }}/assets/js/main.js"></script>
<script>
    // const pakets = @json($pakets); // Konversi data PHP ke JSON
    // console.log(pakets);
    // Function to set active link in the navbar
    function setActive(link) {
        document.querySelectorAll('.nav-link').forEach(item => {
            item.classList.remove('active');
        });
        link.classList.add('active');
    }

    // Function to show career section
    document.getElementById('career-button').addEventListener('click', function() {
        var careerSection = document.getElementById('career');
        if (careerSection.style.display === 'none' || careerSection.style.display === '') {
            careerSection.style.display = 'block';
            careerSection.scrollIntoView({
                behavior: 'smooth'
            });
        } else {
            careerSection.style.display = 'none';
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const image = document.querySelector('.zoom-delay');
        if (image) {
            setTimeout(() => {
                image.classList.add('visible');
            }, 300);
        }
    });
    // ambil data paket dari $paket

    document.getElementById('paket').addEventListener('change', function() {
        const langgananForm = document.getElementById('langganan-form');
        const produkForm = document.getElementById('produk-form');
        const diskonForm = document.getElementById('diskon-form');
        const paketLabel = document.getElementById('paket-label');

        if (this.value === 'Pro') {
            langgananForm.style.display = 'block';
            produkForm.style.display = 'block';
            diskonForm.style.display = 'block';
            paketLabel.textContent = 'Pro';
            // Default select Personal if Pro but nothing selected
            if (document.getElementById('produk').value === 'Trial' || !document.getElementById('produk').value) {
                document.getElementById('produk').value = 'Personal';
            }
        } else if (this.value === 'Trial') {
            langgananForm.style.display = 'none';
            produkForm.style.display = 'none';
            diskonForm.style.display = 'none';
            paketLabel.textContent = 'Trial';
            document.getElementById('produk').value = 'Trial';
        } else {
            langgananForm.style.display = 'none';
            produkForm.style.display = 'none';
            diskonForm.style.display = 'none';
            paketLabel.textContent = 'Belum dipilih';
        }

    });

    // Fungsi untuk memunculkan form pendaftaran setelah pilih paket
    document.querySelectorAll('button[data-paket]').forEach(button => {
        // document.getElementById('invoiceSection').style.display = 'block';
        button.addEventListener('click', function() {

            const paket = this.getAttribute('data-paket');
            const perbulan = this.getAttribute('data-perbulan');
            const persemester = this.getAttribute('data-persemester');
            const pertahun = this.getAttribute('data-pertahun');
            const paketId = this.getAttribute('data-paket-id');
            // console.log(paketId);

            document.getElementById('paket-label').textContent = paket;
            document.getElementById('daftar').style.display = 'block';
            document.getElementById('daftar').scrollIntoView({
                behavior: 'smooth'
            });
            // masukkan paket ke input #produk
            document.getElementById('produk').value = paket;
            // masukkan perbulan ke input #perbulan
            document.querySelector('#langganan option[value="1"]').textContent = '1 Bulan Rp. ' +
                Number(perbulan).toLocaleString('id-ID');
            document.querySelector('#langganan option[value="6"]').textContent = '6 Bulan Rp. ' +
                Number(
                    persemester).toLocaleString('id-ID');
            document.querySelector('#langganan option[value="12"]').textContent = '1 Tahun Rp. ' +
                Number(
                    pertahun).toLocaleString('id-ID');
            document.getElementById('paket_id').value = paketId;

        });
    });

    // Fungsi untuk menampilkan invoice setelah submit
    // document.getElementById('registrationForm').addEventListener('submit', function(e) {
    //     e.preventDefault();
    //     const nama = document.getElementById('name').value;
    //     const email = document.getElementById('email').value;
    //     const phone = document.getElementById('phone').value;
    //     const paket = document.getElementById('paket-label').textContent;
    //     document.getElementById('invoice-nama').textContent = nama;
    //     document.getElementById('invoice-email').textContent = email;
    //     document.getElementById('invoice-phone').textContent = phone;
    //     document.getElementById('invoice-paket-name').textContent = paket;
    //     const total = "Rp 150.000";
    //     document.getElementById('invoice-total').textContent = total;
    //     document.getElementById('invoiceSection').style.display = 'block';
    //     document.getElementById('daftar').style.display = 'none';
    // });

    // Data rekening berdasarkan bank
    const bankData = {
        BCA: {
            account: "1234567890",
            transferDeadline: "24:00:00"
        },
        BRI: {
            account: "9876543210",
            transferDeadline: "24:00:00"
        },
        Mandiri: {
            account: "1122334455",
            transferDeadline: "24:00:00"
        },
    };

    // Tangkap elemen logo bank
    const bankLogos = document.querySelectorAll(".bank-logo");
    const bankInfoDetails = document.getElementById("bank-info-details");
    const selectedBankEl = document.getElementById("selected-bank");
    const bankAccountEl = document.getElementById("bank-account");
    const transferExpiredEl = document.getElementById("transfer-expired");

    // Tambahkan event listener untuk setiap logo
    bankLogos.forEach(logo => {
        logo.addEventListener("click", function() {
            const bank = this.dataset.bank;
            selectedBankEl.textContent = bank;
            bankAccountEl.textContent = bankData[bank].account;
            transferExpiredEl.textContent = bankData[bank].transferDeadline;
            bankInfoDetails.style.display = "none";
        });
    });

    // Fungsi menampilkan Judul paket di formulir pendaftaran
    // const paketButtons = document.querySelectorAll('.btn.btn-primary');
    // const paketLabel = document.querySelector('#paket-label');

    // paketButtons.forEach(button => {
    //     button.addEventListener('click', function() {

    //         const paketName = button.getAttribute('data-paket');
    //         paketLabel.textContent = paketName;
    //         const paketSelect = document.querySelector('#produk');
    //         paketSelect.value = paketName;
    //         // console.log(paketLabel);
    //     });
    // });

    // // Warning message for langganan
    // document.getElementById('langganan').addEventListener('mouseover', function() {
    //     document.getElementById('warning-message').style.display = 'block';
    // });

    // document.getElementById('langganan').addEventListener('mouseout', function() {
    //     document.getElementById('warning-message').style.display = 'none';
    // });

    // Fungsi untuk menampilkan tombol WhatsApp
    window.addEventListener('scroll', function() {
        var whatsappLink = document.getElementById('whatsapp-link');
        if (window.scrollY > 100) {
            whatsappLink.style.display = 'block';
        } else {
            whatsappLink.style.display = 'none';
        }
    });

    function setActive(element) {
        var links = document.querySelectorAll('.nav-link, .nav-link-footer');
        links.forEach(function(link) {
            link.classList.remove('active');
        });
        element.classList.add('active');
    }
</script>

<!-- Notifikasi Daftar Baru -->
<div id="notif-daftar-baru"
    style="display:none;position:fixed;bottom:30px;right:30px;z-index:9999;min-width:260px;max-width:320px;background:#fff;border-radius:8px;box-shadow:0 4px 16px rgba(0,0,0,0.15);padding:16px 20px; border-left:6px solid #ff69b4;">
    <div style="font-weight:bold;color:#ff69b4;"><i class="fas fa-user-plus"></i> Pendaftaran Baru!</div>
    <div id="notif-nama" style="font-size:1.1em;margin-top:4px;"></div>
    <div id="notif-paket" style="font-size:0.95em;color:#555;"></div>
    <div style="font-size:0.85em;color:#888;margin-top:2px;" id="notif-waktu"></div>
</div>
<script>
    // filepath: /www/wwwroot/aiwhat.in/aiweb/resources/views/lp-cgpt-ku.blade.php
    // ...existing code...
    (function() {
        // Data nama dan paket acak
        const namaList = [
            "Budi Santoso", "Siti Nurhaliza", "Andi Prasetyo", "Dewi Lestari", "Rizky Ramadhan", "Putri Ayu",
            "Agus Salim", "Maya Sari", "Fajar Nugroho", "Lina Marlina"
        ];
        const paketList = [
            "Personal", "Office", "Corporate"
        ];
        // Helper waktu
        function waktuBaru() {
            const menit = Math.floor(Math.random() * 5) + 1;
            return `${menit} menit lalu`;
        }
        // Tampilkan notifikasi
        function showNotif() {
            const nama = namaList[Math.floor(Math.random() * namaList.length)];
            const paket = paketList[Math.floor(Math.random() * paketList.length)];
            document.getElementById('notif-nama').textContent = nama;
            document.getElementById('notif-paket').textContent = `Mendaftar paket: ${paket}`;
            document.getElementById('notif-waktu').textContent = waktuBaru();
            const notif = document.getElementById('notif-daftar-baru');
            notif.style.display = 'block';
            notif.style.opacity = 1;
            // Sembunyikan setelah 4 detik
            setTimeout(() => {
                notif.style.opacity = 0;
                setTimeout(() => {
                    notif.style.display = 'none';
                }, 600);
            }, 5000);
        }
        // Munculkan notifikasi setiap 20-40 detik (acak)
        function loopNotif() {
            setTimeout(() => {
                showNotif();
                loopNotif();
            }, Math.floor(Math.random() * 20000) + 20000);
        }
        // Mulai setelah halaman siap
        window.addEventListener('DOMContentLoaded', function() {
            setTimeout(loopNotif, 6000); // mulai setelah 6 detik
        });
    })();
</script>

@if(session('data.snap_token'))
<script type="text/javascript">
    const payButton = document.getElementById('pay-button');
    const snapToken = "{{ session('data.snap_token') }}";

    function triggerSnap() {
        window.snap.pay(snapToken, {
            onSuccess: function(result) {
                alert("Pembayaran Berhasil!");
                window.location.href = "{{ url('/dashboard') }}";
            },
            onPending: function(result) {
                alert("Menunggu pembayaran...");
            },
            onError: function(result) {
                alert("Pembayaran Gagal!");
            },
            onClose: function() {
                alert('Anda menutup pop-up pembayaran tanpa menyelesaikan transaksi.');
            }
        });
    }

    // Auto trigger on load
    window.addEventListener('load', function() {
        setTimeout(triggerSnap, 1000);
    });

    // Manual trigger on button click
    if(payButton) {
        payButton.addEventListener('click', function() {
            triggerSnap();
        });
    }
</script>
@endif
<!-- End Notifikasi Daftar Baru -->

</html>
