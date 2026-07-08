<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Zoom AIWhat — Tingkatkan Bisnis Digitalmu!</title>
    <meta name="description" content="Ikuti training eksklusif AIWhat via Zoom. Khusus pengguna aktif AIWhat. Daftar sekarang dan optimalkan bisnis digitalmu bersama para ahli.">
    <meta property="og:title" content="Training Zoom AIWhat — Tingkatkan Bisnis Digitalmu!">
    <meta property="og:description" content="Ikuti training eksklusif AIWhat via Zoom. Khusus pengguna aktif AIWhat. Daftar sekarang dan optimalkan bisnis digitalmu bersama para ahli.">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="AIWhat">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('assets/img/new-logo-aiwhat.png') }}">
    <meta property="og:image:width" content="500">
    <meta property="og:image:height" content="210">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/assets/img/new-logo-aiwhat.png?v=2">
    <link rel="shortcut icon" type="image/png" href="/assets/img/new-logo-aiwhat.png?v=2">
    <link rel="apple-touch-icon" href="/assets/img/new-logo-aiwhat.png?v=2">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #6C63FF;
            --primary-dark: #4F46E5;
            --primary-glow: rgba(108, 99, 255, 0.35);
            --secondary: #06B6D4;
            --accent: #F59E0B;
            --success: #10B981;
            --danger: #EF4444;
            --dark: #0F0C29;
            --dark2: #1a1740;
            --card-bg: rgba(255,255,255,0.06);
            --card-border: rgba(255,255,255,0.12);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--dark);
            color: #fff;
            overflow-x: hidden;
        }

        /* ===== HERO ===== */
        .hero-section {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f0c29 0%, #1a1046 40%, #0d1f4a 70%, #0a1628 100%);
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            width: 700px;
            height: 700px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(108,99,255,0.18) 0%, transparent 70%);
            top: -200px;
            right: -200px;
            animation: pulse-glow 4s ease-in-out infinite;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(6,182,212,0.12) 0%, transparent 70%);
            bottom: -150px;
            left: -100px;
            animation: pulse-glow 6s ease-in-out infinite reverse;
        }

        @keyframes pulse-glow {
            0%, 100% { transform: scale(1); opacity: 0.7; }
            50% { transform: scale(1.1); opacity: 1; }
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(108,99,255,0.2);
            border: 1px solid rgba(108,99,255,0.4);
            border-radius: 50px;
            padding: 8px 18px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #a5b4fc;
            letter-spacing: 0.5px;
            margin-bottom: 24px;
            backdrop-filter: blur(10px);
        }

        .hero-badge .dot {
            width: 8px; height: 8px;
            background: var(--success);
            border-radius: 50%;
            animation: blink 1.5s infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .hero-title {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 20px;
        }

        .hero-title .gradient-text {
            background: linear-gradient(135deg, #6C63FF, #06B6D4, #a78bfa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 1.05rem;
            color: rgba(255,255,255,0.65);
            line-height: 1.7;
            max-width: 540px;
            margin-bottom: 32px;
        }

        /* ===== INFO CARDS ===== */
        .info-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            padding: 20px 24px;
            backdrop-filter: blur(12px);
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all 0.3s;
        }

        .info-card:hover {
            border-color: rgba(108,99,255,0.4);
            transform: translateY(-2px);
        }

        .info-card .icon-wrap {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .info-card .label { font-size: 0.75rem; color: rgba(255,255,255,0.5); margin-bottom: 4px; }
        .info-card .value { font-size: 0.95rem; font-weight: 700; }

        /* ===== CTA BUTTON ===== */
        @keyframes pulseGlow {
            0% { box-shadow: 0 0 0 0 rgba(108, 99, 255, 0.7), 0 8px 32px var(--primary-glow); }
            70% { box-shadow: 0 0 0 15px rgba(108, 99, 255, 0), 0 8px 32px var(--primary-glow); }
            100% { box-shadow: 0 0 0 0 rgba(108, 99, 255, 0), 0 8px 32px var(--primary-glow); }
        }

        .btn-zoom {
            background: linear-gradient(135deg, #6C63FF, #4F46E5);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 18px 40px;
            font-size: 1.15rem;
            font-weight: 800;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 32px var(--primary-glow);
            animation: pulseGlow 2s infinite;
        }

        .btn-zoom::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transition: left 0.5s;
        }

        .btn-zoom:hover::before { left: 100%; }
        .btn-zoom:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 48px rgba(108,99,255,0.5);
            animation: none;
            border-color: rgba(255, 255, 255, 0.4);
        }

        .btn-zoom:active { transform: translateY(0); }

        .btn-zoom .zoom-icon {
            width: 28px; height: 28px;
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
        }

        /* ===== COUNTDOWN ===== */
        .countdown-section {
            background: linear-gradient(135deg, rgba(108,99,255,0.1), rgba(6,182,212,0.08));
            border: 1px solid rgba(108,99,255,0.2);
            border-radius: 24px;
            padding: 32px;
            text-align: center;
            backdrop-filter: blur(12px);
        }

        .countdown-grid {
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .countdown-item {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 16px 20px;
            min-width: 80px;
            text-align: center;
        }

        .countdown-item .num {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #6C63FF, #06B6D4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }

        .countdown-item .lbl {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 6px;
        }

        /* ===== BENEFITS ===== */
        .benefit-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 16px 0;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .benefit-item:last-child { border-bottom: none; }

        .benefit-icon {
            width: 36px; height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, rgba(108,99,255,0.3), rgba(6,182,212,0.2));
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
            margin-top: 2px;
        }

        /* ===== MODAL ===== */
        .modal-content {
            background: linear-gradient(145deg, #1a1740, #0d1f4a) !important;
            border: 1px solid rgba(108,99,255,0.3) !important;
            border-radius: 24px !important;
            color: white !important;
        }

        .modal-header { border-bottom: 1px solid rgba(255,255,255,0.1) !important; }
        .modal-footer { border-top: 1px solid rgba(255,255,255,0.1) !important; }

        .form-control-dark {
            background: rgba(255,255,255,0.07) !important;
            border: 1px solid rgba(255,255,255,0.15) !important;
            border-radius: 12px !important;
            color: white !important;
            padding: 14px 18px !important;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control-dark:focus {
            background: rgba(255,255,255,0.1) !important;
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px var(--primary-glow) !important;
            outline: none;
            color: white !important;
        }

        .form-control-dark::placeholder { color: rgba(255,255,255,0.35) !important; }

        /* ===== RESULT CARDS ===== */
        .result-success {
            background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(6,182,212,0.1));
            border: 1px solid rgba(16,185,129,0.3);
            border-radius: 20px;
            padding: 28px;
            text-align: center;
            animation: fadeInUp 0.5s ease;
        }

        .result-error {
            background: linear-gradient(135deg, rgba(239,68,68,0.15), rgba(245,158,11,0.08));
            border: 1px solid rgba(239,68,68,0.3);
            border-radius: 20px;
            padding: 28px;
            text-align: center;
            animation: fadeInUp 0.5s ease;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .zoom-link-box {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(16,185,129,0.3);
            border-radius: 12px;
            padding: 14px 20px;
            word-break: break-all;
            font-size: 0.9rem;
            margin: 16px 0;
        }

        .btn-join-zoom {
            background: linear-gradient(135deg, #10B981, #06B6D4);
            border: none;
            border-radius: 12px;
            padding: 14px 32px;
            font-size: 1rem;
            font-weight: 700;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-join-zoom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(16,185,129,0.4);
            color: white;
        }

        .btn-register {
            background: linear-gradient(135deg, #6C63FF, #4F46E5);
            border: none;
            border-radius: 12px;
            padding: 12px 28px;
            font-size: 0.95rem;
            font-weight: 700;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(108,99,255,0.4);
            color: white;
        }

        /* ===== MISC ===== */
        .tag-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(108,99,255,0.15);
            border: 1px solid rgba(108,99,255,0.3);
            border-radius: 50px;
            padding: 5px 14px;
            font-size: 0.75rem;
            font-weight: 600;
            color: #a5b4fc;
        }

        .no-training-msg {
            background: rgba(255,255,255,0.04);
            border: 1px dashed rgba(255,255,255,0.15);
            border-radius: 20px;
            padding: 48px 32px;
            text-align: center;
        }

        footer.training-footer {
            background: rgba(0,0,0,0.3);
            border-top: 1px solid rgba(255,255,255,0.06);
            padding: 24px;
            text-align: center;
            font-size: 0.82rem;
            color: rgba(255,255,255,0.4);
        }

        footer.training-footer a { color: #a5b4fc; text-decoration: none; font-weight: 600; }
        footer.training-footer a:hover { color: #6C63FF; }

        .spinner-ring {
            display: inline-block;
            width: 20px; height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 768px) {
            .hero-section { padding: 80px 0 60px; min-height: auto; }
            .countdown-item .num { font-size: 1.8rem; }
            .btn-zoom { width: 100%; justify-content: center; }
        }

        /* ===== FAQ SECTION ===== */
        .faq-section {
            padding: 80px 0;
            background: linear-gradient(180deg, #0d1f4a 0%, #0a1628 100%);
            position: relative;
        }
        .faq-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 16px;
            margin-bottom: 16px;
            backdrop-filter: blur(12px);
            transition: all 0.3s;
        }
        .faq-card:hover {
            border-color: rgba(108,99,255,0.3);
        }
        .faq-trigger {
            padding: 20px 24px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            user-select: none;
        }
        .faq-trigger h5 {
            margin: 0;
            font-size: 1.02rem;
            font-weight: 700;
        }
        .faq-icon-arrow {
            transition: transform 0.3s;
            color: var(--primary);
        }
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out, padding 0.3s ease-out;
            padding: 0 24px;
            color: rgba(255,255,255,0.65);
            font-size: 0.88rem;
            line-height: 1.6;
            border-top: 1px solid transparent;
        }
        .faq-card.open .faq-icon-arrow {
            transform: rotate(180deg);
        }
        .faq-card.open .faq-answer {
            padding-bottom: 20px;
            border-top-color: rgba(255,255,255,0.06);
        }
        
        /* ===== FLOATING WHATSAPP ===== */
        .floating-wa {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #25D366;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            box-shadow: 0 4px 16px rgba(37, 211, 102, 0.4);
            transition: all 0.3s;
            z-index: 9999;
            text-decoration: none !important;
        }
        .floating-wa:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 24px rgba(37, 211, 102, 0.6);
            color: white;
        }
    </style>
</head>
<body>

    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center gy-5">
                <!-- LEFT: Content -->
                <div class="col-lg-6">
                    @if($training && $training->is_ongoing)
                        <div class="hero-badge" style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.45); color: #fca5a5;">
                            <span class="dot" style="background: var(--danger);"></span>
                            TRAINING SEDANG BERLANGSUNG (LIVE ON ZOOM)
                        </div>
                    @else
                        <div class="hero-badge">
                            <span class="dot"></span>
                            Eksklusif untuk Pengguna AIWhat Aktif
                        </div>
                    @endif

                    <h1 class="hero-title">
                        @if($training)
                            {{ $training->title }}
                        @else
                            Training <span class="gradient-text">Digital Marketing</span><br>via Zoom Bersama AIWhat
                        @endif
                    </h1>

                    <p class="hero-subtitle">
                        @if($training && $training->description)
                            {{ $training->description }}
                        @else
                            Pelajari cara memaksimalkan fitur AIWhat untuk mengembangkan bisnis digitalmu bersama para mentor berpengalaman. Gratis untuk pengguna aktif!
                        @endif
                    </p>

                    <!-- Info Cards -->
                    @if($training)
                    <div class="row g-3 mb-4">
                        <div class="col-12 col-sm-6">
                            <div class="info-card">
                                <div class="icon-wrap" style="background: rgba(108,99,255,0.2);">
                                    <i class="fa-solid fa-calendar-days" style="color: #a5b4fc;"></i>
                                </div>
                                <div>
                                    <div class="label">Tanggal & Waktu</div>
                                    <div class="value" style="font-size: 0.85rem;">
                                        {{ \Carbon\Carbon::parse($training->scheduled_at)->locale('id')->isoFormat('D MMM YYYY, HH:mm') }} WIB
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="info-card">
                                <div class="icon-wrap" style="background: rgba(6,182,212,0.2);">
                                    <i class="fa-solid fa-clock" style="color: #67e8f9;"></i>
                                </div>
                                <div>
                                    <div class="label">Durasi</div>
                                    <div class="value">{{ $training->duration_minutes }} Menit</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="info-card">
                                <div class="icon-wrap" style="background: rgba(245,158,11,0.2);">
                                    <i class="fa-solid fa-user-tie" style="color: #fcd34d;"></i>
                                </div>
                                <div>
                                    <div class="label">Host / Instruktur</div>
                                    <div class="value">{{ $training->host_name ?? 'Tim AIWhat' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-6">
                            <div class="info-card">
                                <div class="icon-wrap" style="background: rgba(16,185,129,0.2);">
                                    <i class="fa-brands fa-zoom" style="color: #6ee7b7;"></i>
                                </div>
                                <div>
                                    <div class="label">Platform</div>
                                    <div class="value">Zoom Meeting</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="no-training-msg mb-4">
                        <i class="fa-solid fa-calendar-xmark mb-3" style="font-size: 2.5rem; color: rgba(255,255,255,0.3);"></i>
                        <h5 class="fw-bold mb-2">Belum Ada Training Terjadwal</h5>
                        <p style="color: rgba(255,255,255,0.5); font-size: 0.9rem;">Pantau halaman ini untuk info training berikutnya. Follow WhatsApp kami untuk pemberitahuan!</p>
                        <a href="https://wa.me/628112663637" target="_blank" class="btn-register mt-3 d-inline-flex">
                            <i class="fa-brands fa-whatsapp"></i> Info via WhatsApp
                        </a>
                    </div>
                    @endif

                    @if($training)
                    <!-- CTA Button -->
                    <button class="btn-zoom w-100 d-flex align-items-center justify-content-center" onclick="openVerifyModal()" id="btn-main-cta">
                        <span class="zoom-icon"><i class="fa-solid fa-video"></i></span>
                        Akses Link Zoom — Gratis!
                    </button>
                    <p class="mt-3" style="font-size: 0.8rem; color: rgba(255,255,255,0.4);">
                        <i class="fa-solid fa-lock me-1"></i> Khusus pengguna AIWhat aktif · Verifikasi cepat
                    </p>
                    @endif
                </div>

                <!-- RIGHT: Countdown + Benefits -->
                <div class="col-lg-6">
                    @if($training)
                    <!-- Countdown Timer -->
                    <div class="countdown-section mb-4" id="countdown-section">
                        <div class="tag-badge mb-3"><i class="fa-solid fa-hourglass-half"></i> Training dimulai dalam</div>
                        <div class="countdown-grid" id="countdown-timer"
                             data-scheduled="{{ $training->scheduled_at->timestamp * 1000 }}">
                            <div class="countdown-item">
                                <div class="num" id="cd-days">00</div>
                                <div class="lbl">Hari</div>
                            </div>
                            <div class="countdown-item">
                                <div class="num" id="cd-hours">00</div>
                                <div class="lbl">Jam</div>
                            </div>
                            <div class="countdown-item">
                                <div class="num" id="cd-minutes">00</div>
                                <div class="lbl">Menit</div>
                            </div>
                            <div class="countdown-item">
                                <div class="num" id="cd-seconds">00</div>
                                <div class="lbl">Detik</div>
                            </div>
                        </div>
                        <p class="mt-3" style="font-size: 0.8rem; color: rgba(255,255,255,0.4);">
                            <i class="fa-solid fa-circle-info me-1"></i>
                            Pastikan kamu sudah verifikasi akun sebelum training dimulai
                        </p>
                    </div>
                    @endif

                    <!-- Benefits -->
                    <div style="background: var(--card-bg); border: 1px solid var(--card-border); border-radius: 20px; padding: 28px; backdrop-filter: blur(12px);">
                        <h6 class="fw-bold mb-3" style="color: rgba(255,255,255,0.7); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px;">
                            Syarat Mengikuti Training
                        </h6>
                        <div class="benefit-item">
                            <div class="benefit-icon"><i class="fa-solid fa-user-check" style="color: #a5b4fc;"></i></div>
                            <div>
                                <div class="fw-bold mb-1" style="font-size: 0.95rem;">Terdaftar di AIWhat</div>
                                <div style="font-size: 0.82rem; color: rgba(255,255,255,0.5);">Kamu harus memiliki akun terdaftar di platform AIWhat.in.</div>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon"><i class="fa-solid fa-calendar-check" style="color: #67e8f9;"></i></div>
                            <div>
                                <div class="fw-bold mb-1" style="font-size: 0.95rem;">Langganan Sedang Aktif</div>
                                <div style="font-size: 0.82rem; color: rgba(255,255,255,0.5);">Masa aktif langganan kamu belum kedaluwarsa pada saat training dimulai.</div>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon"><i class="fa-solid fa-desktop" style="color: #fcd34d;"></i></div>
                            <div>
                                <div class="fw-bold mb-1" style="font-size: 0.95rem;">Siapkan 2 Perangkat</div>
                                <div style="font-size: 0.82rem; color: rgba(255,255,255,0.5);">Disarankan menggunakan Laptop untuk praktik langsung dan HP/Tablet untuk memonitor Zoom agar lebih efektif.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ SECTION -->
    <section class="faq-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold"><span class="gradient-text">F.A.Q</span> — Pertanyaan Umum</h2>
                <p style="color: rgba(255, 255, 255, 0.6); font-size: 0.95rem;">Jawaban atas kendala dan pertanyaan yang sering ditanyakan mengenai training Zoom AIWhat.</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- FAQ Item 1 -->
                    <div class="faq-card">
                        <div class="faq-trigger" onclick="toggleFaq(this)">
                            <h5>Apakah training Zoom ini gratis?</h5>
                            <span class="faq-icon-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                        </div>
                        <div class="faq-answer">
                            <p class="m-0">Ya, training Zoom ini 100% gratis khusus untuk seluruh pengguna AIWhat yang memiliki paket langganan aktif saat training diadakan.</p>
                        </div>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div class="faq-card">
                        <div class="faq-trigger" onclick="toggleFaq(this)">
                            <h5>Mengapa nomor HP atau email saya tidak terdaftar?</h5>
                            <span class="faq-icon-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                        </div>
                        <div class="faq-answer">
                            <p class="m-0">Pastikan Anda memasukkan email atau nomor HP dengan benar dan sesuai dengan data akun Anda di aplikasi AIWhat. Jika mendaftar menggunakan nomor HP, pastikan formatnya benar (e.g. 0812xxx atau 62812xxx).</p>
                        </div>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div class="faq-card">
                        <div class="faq-trigger" onclick="toggleFaq(this)">
                            <h5>Akun saya terdeteksi tidak aktif/expired, bagaimana solusinya?</h5>
                            <span class="faq-icon-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                        </div>
                        <div class="faq-answer">
                            <p class="m-0">Halaman verifikasi akan mengarahkan Anda ke portal registrasi/perpanjangan langganan. Setelah Anda melakukan aktivasi paket langganan kembali, Anda bisa langsung mengakses link Zoom di halaman ini tanpa kendala.</p>
                        </div>
                    </div>

                    <!-- FAQ Item 4 -->
                    <div class="faq-card">
                        <div class="faq-trigger" onclick="toggleFaq(this)">
                            <h5>Kenapa saya tidak disarankan belajar hanya dengan satu HP saja?</h5>
                            <span class="faq-icon-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                        </div>
                        <div class="faq-answer">
                            <p class="m-0">Karena training ini bersifat praktik langsung (hands-on). Menggunakan laptop/PC untuk praktik dan HP/tablet untuk melihat layar Zoom instruktur akan membuat Anda jauh lebih mudah memahami alur materi tanpa harus sering berpindah jendela.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- MODAL VERIFIKASI -->
    <!-- ============================================ -->
    <div class="modal fade" id="verifyModal" tabindex="-1" aria-labelledby="verifyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="verifyModalLabel">
                        <i class="fa-solid fa-shield-halved me-2" style="color: #a5b4fc;"></i>
                        Verifikasi Pengguna AIWhat
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" onclick="resetModal()"></button>
                </div>
                <div class="modal-body p-4">

                    <!-- FORM STATE -->
                    <div id="form-state">
                        <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem; margin-bottom: 20px;">
                            Masukkan email atau nomor HP yang kamu gunakan saat mendaftar di AIWhat.
                        </p>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" style="font-size: 0.85rem; color: rgba(255,255,255,0.8);">
                                Email atau Nomor HP
                            </label>
                            <input
                                type="text"
                                class="form-control form-control-dark"
                                id="identifier-input"
                                placeholder="contoh@email.com atau 0812xxxxxxxx"
                                autocomplete="off"
                            >
                            <div id="input-error" class="mt-2" style="display:none; font-size: 0.82rem; color: #fca5a5;"></div>
                        </div>
                        <div class="d-grid">
                            <button class="btn-zoom w-100 d-flex align-items-center justify-content-center" id="btn-verify" onclick="doVerify()">
                                <span class="zoom-icon me-2"><i class="fa-solid fa-check"></i></span>
                                Verifikasi Sekarang
                            </button>
                        </div>
                        <p class="text-center mt-3" style="font-size: 0.78rem; color: rgba(255,255,255,0.35);">
                            <i class="fa-solid fa-lock me-1"></i> Data kamu aman. Kami hanya memeriksa status akun.
                        </p>
                    </div>

                    <!-- LOADING STATE -->
                    <div id="loading-state" style="display:none; text-align:center; padding: 32px 0;">
                        <div class="spinner-ring mb-3" style="width:40px; height:40px; border-width: 4px;"></div>
                        <p style="color: rgba(255,255,255,0.5); font-size: 0.9rem;">Sedang memverifikasi akun kamu...</p>
                    </div>

                    <!-- SUCCESS STATE -->
                    <div id="success-state" style="display:none;">
                        <div class="result-success">
                            <div style="font-size: 2.5rem; margin-bottom: 12px;">🎉</div>
                            <h5 class="fw-bold mb-1" style="color: #6ee7b7;">Verifikasi Berhasil!</h5>
                            <p id="success-username" style="color: rgba(255,255,255,0.6); font-size: 0.85rem; margin-bottom: 4px;"></p>
                            <p id="success-expdate" style="color: rgba(255,255,255,0.5); font-size: 0.78rem; margin-bottom: 20px;"></p>

                            <div style="background: rgba(255,255,255,0.04); border-radius: 12px; padding: 16px; margin-bottom: 16px; text-align: left;">
                                <div style="font-size: 0.75rem; color: rgba(255,255,255,0.4); margin-bottom: 4px;">📅 Jadwal Training:</div>
                                <div id="success-schedule" class="fw-bold" style="font-size: 0.9rem; margin-bottom: 12px;"></div>
                                <div style="font-size: 0.75rem; color: rgba(255,255,255,0.4); margin-bottom: 4px;">🎙️ Dipandu oleh:</div>
                                <div id="success-host" class="fw-bold" style="font-size: 0.9rem;"></div>
                            </div>

                            <!-- Zoom Link Box -->
                            <div style="font-size: 0.75rem; color: rgba(255,255,255,0.4); margin-bottom: 8px;">🔗 Link Zoom Meeting:</div>
                            <div class="zoom-link-box" id="zoom-link-display"></div>

                            <!-- Meeting ID & Password (if available) -->
                            <div id="meeting-details" style="display:none; background: rgba(255,255,255,0.04); border-radius: 12px; padding: 12px 16px; margin-bottom: 16px; text-align: left;">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <div style="font-size: 0.72rem; color: rgba(255,255,255,0.4);">Meeting ID</div>
                                        <div id="meeting-id" class="fw-bold" style="font-size: 0.9rem;"></div>
                                    </div>
                                    <div class="col-6">
                                        <div style="font-size: 0.72rem; color: rgba(255,255,255,0.4);">Password</div>
                                        <div id="meeting-password" class="fw-bold" style="font-size: 0.9rem;"></div>
                                    </div>
                                </div>
                            </div>

                            <a id="btn-join-zoom-link" href="#" target="_blank" rel="noopener" class="btn-join-zoom">
                                <i class="fa-solid fa-video"></i> Buka Zoom Meeting
                            </a>
                        </div>
                    </div>

                    <!-- ERROR STATE -->
                    <div id="error-state" style="display:none;">
                        <div class="result-error">
                            <div style="font-size: 2.5rem; margin-bottom: 12px;" id="error-emoji">😔</div>
                            <h5 class="fw-bold mb-2" id="error-title" style="color: #fca5a5;">Akun Tidak Ditemukan</h5>
                            <p id="error-message" style="color: rgba(255,255,255,0.6); font-size: 0.88rem; margin-bottom: 20px;"></p>
                            <div class="d-flex gap-2 justify-content-center flex-wrap">
                                <button class="btn-zoom" style="padding: 12px 24px; font-size: 0.9rem;" onclick="resetModal()">
                                    <i class="fa-solid fa-arrow-left me-2"></i> Coba Lagi
                                </button>
                                <a id="error-register-link" href="{{ route('register') }}" class="btn-register">
                                    <i class="fa-solid fa-rocket me-2"></i> Daftar AIWhat
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="training-footer">
        <p>
            <i class="fa-solid fa-shield-halved me-1"></i>
            Halaman ini khusus untuk pengguna aktif <a href="https://aiwhat.in" target="_blank">AIWhat.in</a>.
            &nbsp;·&nbsp;
            <a href="https://aiwhat.in" target="_blank">Kunjungi Website</a>
            &nbsp;·&nbsp;
            <a href="{{ route('register') }}">Daftar Sekarang</a>
        </p>
        <p class="mt-1">© {{ date('Y') }} AIWhat.in — All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let verifyModal;

        document.addEventListener('DOMContentLoaded', function () {
            verifyModal = new bootstrap.Modal(document.getElementById('verifyModal'));

            // Countdown Timer
            const timerEl = document.getElementById('countdown-timer');
            if (timerEl) {
                const scheduledAt = parseInt(timerEl.dataset.scheduled);
                startCountdown(scheduledAt);
            }

            // Enter key to submit
            document.getElementById('identifier-input')?.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') doVerify();
            });
        });

        function openVerifyModal() {
            resetModal();
            verifyModal.show();
            setTimeout(() => document.getElementById('identifier-input')?.focus(), 300);
        }

        function resetModal() {
            document.getElementById('form-state').style.display = 'block';
            document.getElementById('loading-state').style.display = 'none';
            document.getElementById('success-state').style.display = 'none';
            document.getElementById('error-state').style.display = 'none';
            document.getElementById('identifier-input').value = '';
            document.getElementById('input-error').style.display = 'none';
        }

        async function doVerify() {
            const input = document.getElementById('identifier-input');
            const errorDiv = document.getElementById('input-error');
            const identifier = input.value.trim();

            if (!identifier) {
                errorDiv.textContent = 'Harap masukkan email atau nomor HP kamu.';
                errorDiv.style.display = 'block';
                input.focus();
                return;
            }

            // Show loading
            document.getElementById('form-state').style.display = 'none';
            document.getElementById('loading-state').style.display = 'block';

            try {
                const res = await fetch('/training-zoom/verify', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ identifier })
                });

                const data = await res.json();

                document.getElementById('loading-state').style.display = 'none';

                if (data.status === 'success') {
                    showSuccess(data);
                } else {
                    showError(data);
                }
            } catch (err) {
                document.getElementById('loading-state').style.display = 'none';
                showError({
                    status: 'error',
                    message: 'Terjadi kesalahan jaringan. Coba lagi beberapa saat.',
                });
            }
        }

        function showSuccess(data) {
            const t = data.training;

            document.getElementById('success-username').textContent = `Halo, ${data.user_name}! 👋`;
            document.getElementById('success-expdate').textContent = `Akun aktif hingga: ${data.exp_date}`;
            document.getElementById('success-schedule').textContent = t.scheduled_at;
            document.getElementById('success-host').textContent = t.host_name;
            document.getElementById('zoom-link-display').textContent = t.zoom_link;
            document.getElementById('btn-join-zoom-link').href = t.zoom_link;

            // Meeting ID & Password
            if (t.zoom_meeting_id || t.zoom_password) {
                document.getElementById('meeting-details').style.display = 'block';
                document.getElementById('meeting-id').textContent = t.zoom_meeting_id || '-';
                document.getElementById('meeting-password').textContent = t.zoom_password || '-';
            }

            document.getElementById('success-state').style.display = 'block';
        }

        function showError(data) {
            const errorEmojis = {
                'not_found': '🔍',
                'expired': '⏰',
                'no_training': '📅',
                'error': '⚠️'
            };
            const errorTitles = {
                'not_found': 'Akun Tidak Ditemukan',
                'expired': 'Akun Kedaluwarsa',
                'no_training': 'Belum Ada Training',
                'error': 'Terjadi Kesalahan'
            };

            document.getElementById('error-emoji').textContent = errorEmojis[data.status] || '😔';
            document.getElementById('error-title').textContent = errorTitles[data.status] || 'Verifikasi Gagal';
            document.getElementById('error-message').textContent = data.message;

            const regLink = document.getElementById('error-register-link');
            if (data.register_url) {
                regLink.href = data.register_url;
                regLink.style.display = 'inline-flex';
            } else {
                regLink.style.display = 'none';
            }

            document.getElementById('error-state').style.display = 'block';
        }

        // Countdown Timer
        function startCountdown(targetTimestamp) {
            function update() {
                const now = Date.now();
                const diff = targetTimestamp - now;

                if (diff <= 0) {
                    document.getElementById('countdown-section')?.remove();
                    return;
                }

                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                document.getElementById('cd-days').textContent = String(days).padStart(2, '0');
                document.getElementById('cd-hours').textContent = String(hours).padStart(2, '0');
                document.getElementById('cd-minutes').textContent = String(minutes).padStart(2, '0');
                document.getElementById('cd-seconds').textContent = String(seconds).padStart(2, '0');
            }

            update();
            setInterval(update, 1000);
        }

        // FAQ Toggle
        function toggleFaq(el) {
            const card = el.parentElement;
            const answer = card.querySelector('.faq-answer');
            const isOpen = card.classList.contains('open');
            
            document.querySelectorAll('.faq-card').forEach(c => {
                if (c !== card) {
                    c.classList.remove('open');
                    c.querySelector('.faq-answer').style.maxHeight = null;
                }
            });
            
            if (isOpen) {
                card.classList.remove('open');
                answer.style.maxHeight = null;
            } else {
                card.classList.add('open');
                answer.style.maxHeight = answer.scrollHeight + "px";
            }
        }
    </script>

    <!-- FLOATING WHATSAPP CS WIDGET -->
    <a href="https://wa.me/628112663637?text=Halo%20CS%20AIWhat,%20saya%20butuh%20bantuan%20untuk%20mengikuti%20training%20Zoom." target="_blank" class="floating-wa" style="display: none !important;" title="Hubungi Bantuan CS">
        <i class="fa-brands fa-whatsapp"></i>
    </a>

</body>
</html>
