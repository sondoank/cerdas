<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - AiWhat</title>
    <meta name="description" content="Hubungi tim AiWhat untuk pertanyaan, dukungan teknis, atau kemitraan bisnis. Kami siap membantu Anda.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; }
        .contact-hero { background: #ff1493; color: white; padding: 80px 0; text-align: center; }
        .contact-card { background: white; border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-top: -50px; }
        .icon-box { width: 60px; height: 60px; background: #fff1f2; color: #ff1493; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 20px; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ url('/') }}/assets/img/logo-ah.png" height="30" alt="AiWhat Logo">
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/blog') }}">Blog</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="contact-hero">
        <div class="container">
            <h1 class="fw-bold">Kontak Kami</h1>
            <p>Punya pertanyaan? Kami siap mendengarkan.</p>
        </div>
    </header>

    <main class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="contact-card">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="icon-box"><i class="fab fa-whatsapp"></i></div>
                            <h4>WhatsApp</h4>
                            <p>Respon cepat melalui chat WhatsApp.</p>
                            <a href="https://wa.me/628112663637" target="_blank" class="btn btn-outline-primary rounded-pill">Chat Sekarang</a>
                        </div>
                        <div class="col-md-4">
                            <div class="icon-box"><i class="fas fa-envelope"></i></div>
                            <h4>Email</h4>
                            <p>Kirimkan pertanyaan mendalam Anda.</p>
                            <a href="mailto:support@aiwhat.in" class="text-primary">support@aiwhat.in</a>
                        </div>
                        <div class="col-md-4">
                            <div class="icon-box"><i class="fas fa-map-marker-alt"></i></div>
                            <h4>Lokasi</h4>
                            <p>Indonesia<br>Tersedia layanan daring nasional.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-dark text-white py-4 text-center mt-5">
        &copy; 2023 - AiWhat Indonesia
    </footer>
</body>
</html>
