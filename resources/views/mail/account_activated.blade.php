<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f7f6;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .header {
            background: linear-gradient(135deg, #6f42c1 0%, #9b59b6 100%);
            color: #ffffff;
            padding: 35px 30px;
            text-align: center;
        }
        .header img {
            max-width: 150px;
            margin-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 26px;
            font-weight: 700;
        }
        .header p {
            margin: 8px 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.5);
            border-radius: 50px;
            padding: 6px 20px;
            font-size: 13px;
            font-weight: 600;
            margin-top: 12px;
            letter-spacing: 0.5px;
        }
        .content {
            padding: 35px 30px;
        }
        .greeting {
            font-size: 18px;
            margin-bottom: 15px;
        }
        .highlight {
            color: #6f42c1;
            font-weight: bold;
        }
        .details-box {
            background: linear-gradient(135deg, #f8f5ff 0%, #f0ebff 100%);
            border: 1px solid #d4b8ff;
            border-left: 4px solid #6f42c1;
            padding: 20px 25px;
            border-radius: 8px;
            margin: 25px 0;
        }
        .details-box h3 {
            margin: 0 0 15px 0;
            color: #6f42c1;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid rgba(111,66,193,0.1);
            font-size: 14px;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: #666;
        }
        .detail-value {
            font-weight: 600;
            color: #333;
        }
        .features {
            margin: 25px 0;
        }
        .features h3 {
            color: #333;
            font-size: 15px;
            margin-bottom: 12px;
        }
        .feature-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .feature-icon {
            color: #28a745;
            font-size: 16px;
            margin-right: 10px;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .btn {
            display: inline-block;
            padding: 14px 32px;
            background: linear-gradient(135deg, #6f42c1 0%, #9b59b6 100%);
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 15px;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(111,66,193,0.3);
        }
        .text-center {
            text-align: center;
            margin: 20px 0 10px;
        }
        .footer {
            background-color: #f8f9fa;
            color: #6c757d;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            border-top: 1px solid #e9ecef;
        }
        .footer a {
            color: #6f42c1;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ url('assets/img/logo-ah.png') }}" alt="AiWhat.in">
            <h1>🎉 Akun Anda Telah Aktif!</h1>
            <p>Selamat! Langganan AiWhat.in Anda sudah berhasil diaktifkan.</p>
            <span class="badge">✓ AKTIF {{ $durationMonths }} BULAN</span>
        </div>

        <div class="content">
            <p class="greeting">Halo <span class="highlight">{{ $user->panggilan ?? $user->name }}</span>,</p>

            <p>Kabar baik! Akun <strong>AiWhat.in</strong> Anda telah berhasil diaktifkan oleh tim kami. Anda kini bisa menikmati semua fitur platform secara penuh.</p>

            <div class="details-box">
                <h3>📋 Detail Langganan</h3>
                <div class="detail-row">
                    <span class="detail-label">Nama</span>
                    <span class="detail-value">{{ $user->name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email</span>
                    <span class="detail-value">{{ $user->email }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Paket</span>
                    <span class="detail-value">{{ $user->produk ?? 'Personal' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Durasi</span>
                    <span class="detail-value">{{ $durationMonths }} Bulan</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Aktif Mulai</span>
                    <span class="detail-value">{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Berlaku Hingga</span>
                    <span class="detail-value highlight">{{ \Carbon\Carbon::parse($expDate)->translatedFormat('d F Y') }}</span>
                </div>
            </div>

            <div class="features">
                <h3>🚀 Yang Bisa Anda Nikmati Sekarang:</h3>
                <div class="feature-item">
                    <span class="feature-icon">✅</span>
                    <span>WhatsApp Marketing Automation — Blast & Smart Campaign</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">✅</span>
                    <span>AI Content Generator — Buat konten dalam hitungan detik</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">✅</span>
                    <span>Smart CRM — Kelola leads & customer journey</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">✅</span>
                    <span>Social Media Scheduler — Jadwalkan konten otomatis</span>
                </div>
                <div class="feature-item">
                    <span class="feature-icon">✅</span>
                    <span>Local SEO Tools — Tingkatkan visibilitas bisnis Anda</span>
                </div>
            </div>

            <div class="text-center">
                <a href="{{ url('login') }}" class="btn">🚀 Masuk ke Dashboard</a>
            </div>

            <p style="font-size: 13px; color: #888; margin-top: 25px;">
                Jika ada pertanyaan, hubungi kami melalui WhatsApp atau email support kami. Tim kami siap membantu Anda.
            </p>
        </div>

        <div class="footer">
            <p>© {{ date('Y') }} <a href="{{ url('/') }}">AiWhat.in</a> — Platform AI & WhatsApp Marketing Terpercaya</p>
            <p>Email ini dikirim otomatis, mohon tidak membalas langsung ke email ini.</p>
        </div>
    </div>
</body>
</html>
