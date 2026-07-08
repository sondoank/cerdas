<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo special Aiwhat hari ini..!</title>
    <meta name="description" content="Dapatkan paket lengkap 12 software premium dari AiWhat hanya dengan Rp 950.000,- saja. Kelola operasional bisnis Anda dengan Satu Ekosistem terintegrasi!">
    
    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="Promo special Aiwhat hari ini..!">
    <meta property="og:description" content="Dapatkan paket lengkap 12 software premium dari AiWhat hanya dengan Rp 950.000,- saja. Kelola operasional bisnis Anda dengan Satu Ekosistem terintegrasi!">
    <meta property="og:image" content="https://aiwhat.in/img/promo-aiwhat-950.png">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="Promo special Aiwhat hari ini..!">
    <meta property="twitter:description" content="Dapatkan paket lengkap 12 software premium dari AiWhat hanya dengan Rp 950.000,- saja. Kelola operasional bisnis Anda dengan Satu Ekosistem terintegrasi!">
    <meta property="twitter:image" content="https://aiwhat.in/img/promo-aiwhat-950.png">

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0f172a;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --accent: #8b5cf6;
            --card-bg: rgba(30, 41, 59, 0.7);
            --card-border: rgba(255, 255, 255, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            line-height: 1.6;
            overflow-x: hidden;
            background-image: 
                radial-gradient(circle at 15% 50%, rgba(59, 130, 246, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 85% 30%, rgba(139, 92, 246, 0.15) 0%, transparent 50%);
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 4rem 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        header {
            text-align: center;
            margin-bottom: 3rem;
            animation: fadeInDown 1s ease-out;
        }

        h1 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #60a5fa, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
        }

        .subtitle {
            font-size: 1.25rem;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto;
            font-weight: 300;
        }

        .content-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            width: 100%;
            align-items: center;
            margin-bottom: 4rem;
        }

        @media (max-width: 768px) {
            .container {
                padding: 2rem 1.25rem;
            }
            header {
                margin-bottom: 2rem;
            }
            h1 {
                font-size: 1.5rem;
                line-height: 1.3;
            }
            .subtitle {
                font-size: 1rem;
            }
            .content-wrapper {
                grid-template-columns: 1fr;
                gap: 2rem;
                margin-bottom: 2.5rem;
            }
            .highlight-box {
                padding: 1rem 1.25rem;
                font-size: 0.95rem;
            }
            .features-list li {
                font-size: 0.95rem;
                margin-bottom: 0.75rem;
            }
            .image-content {
                order: -1;
                max-width: 85%;
                margin: 0 auto;
            }
            .floating-badge {
                top: -10px;
                right: -5px;
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
            }
            .promo-image {
                border-radius: 16px;
            }
            .cta-section {
                padding: 2rem 1.5rem;
                border-radius: 20px;
            }
            .cta-section h2 {
                font-size: 1.4rem !important;
            }
            .price-container {
                flex-direction: column;
                gap: 0.25rem;
            }
            .price-normal {
                font-size: 1.1rem;
            }
            .price-promo {
                font-size: 2.25rem;
            }
            .cta-button {
                padding: 0.85rem 2rem;
                font-size: 1.1rem;
                width: 100%;
                text-align: center;
            }
        }

        @media (max-width: 400px) {
            .container {
                padding: 1.5rem 1rem;
            }
            h1 {
                font-size: 1.3rem;
            }
            .price-promo {
                font-size: 2rem;
            }
        }

        .text-content {
            animation: fadeInLeft 1s ease-out;
        }

        .highlight-box {
            background: rgba(59, 130, 246, 0.1);
            border-left: 4px solid var(--primary);
            padding: 1.5rem;
            border-radius: 0 12px 12px 0;
            margin-bottom: 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            color: #e2e8f0;
        }

        .features-list {
            list-style: none;
            margin-bottom: 2rem;
        }

        .features-list li {
            position: relative;
            padding-left: 2rem;
            margin-bottom: 1rem;
            font-size: 1.05rem;
            color: #cbd5e1;
            transition: transform 0.2s ease;
        }

        .features-list li:hover {
            transform: translateX(5px);
            color: #fff;
        }

        .features-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            top: 0;
            color: #10b981;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .image-content {
            position: relative;
            animation: fadeInRight 1s ease-out;
        }

        .promo-image {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            border: 1px solid var(--card-border);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .promo-image:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.5), 0 0 20px rgba(59, 130, 246, 0.3);
        }

        .floating-badge {
            position: absolute;
            top: -15px;
            right: -15px;
            background: linear-gradient(135deg, #ef4444, #f97316);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 30px;
            font-weight: bold;
            font-size: 1.1rem;
            box-shadow: 0 10px 20px rgba(239, 68, 68, 0.3);
            transform: rotate(5deg);
            animation: pulse 2s infinite;
        }

        .cta-section {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 3rem;
            text-align: center;
            width: 100%;
            max-width: 800px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 1s ease-out 0.5s both;
        }

        .price-container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin: 1.5rem 0;
        }

        .price-normal {
            text-decoration: line-through;
            color: var(--text-muted);
            font-size: 1.25rem;
        }

        .price-promo {
            font-size: 3rem;
            font-weight: 800;
            color: #10b981;
            text-shadow: 0 0 20px rgba(16, 185, 129, 0.3);
        }

        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            text-decoration: none;
            padding: 1rem 2.5rem;
            font-size: 1.25rem;
            font-weight: bold;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
            margin-top: 1rem;
            border: none;
            cursor: pointer;
        }

        .cta-button:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 25px rgba(59, 130, 246, 0.4);
        }

        .cta-note {
            display: block;
            margin-top: 1rem;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        /* Animations */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes pulse {
            0% { transform: rotate(5deg) scale(1); }
            50% { transform: rotate(5deg) scale(1.05); }
            100% { transform: rotate(5deg) scale(1); }
        }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <h1>Lagi pusing kelola operasional bisnis yang aplikasinya misah-misah?</h1>
            <p class="subtitle">CS pakai apa, pembukuan pakai apa, absen karyawan beda lagi...</p>
        </header>

        <div class="content-wrapper">
            <div class="text-content">
                <div class="highlight-box">
                    Sekarang, Anda bisa kelola bisnis Lebih Cerdas & Lebih Efisien cuma lewat <strong>SATU EKOSISTEM terintegrasi dari AiWhat</strong>.
                </div>
                
                <p style="margin-bottom: 1.5rem; font-size: 1.1rem; color: #e2e8f0;">
                    Gak perlu ribet pindah-pindah sistem lagi! Cukup dengan satu tempat, Anda sudah dapat <strong>12 Produk Software Premium</strong> sekaligus:
                </p>

                <ul class="features-list">
                    <li><strong>AiWhat CRM & CS Automator</strong> (Otomatisasi CS & Pelanggan)</li>
                    <li><strong>Data Prospek</strong> (Scrape Data)</li>
                    <li><strong>Shop Online</strong> (Toko Online Terintegrasi)</li>
                    <li><strong>Social Automator</strong> (Otomatisasi Sosmed)</li>
                    <li><strong>Absensi, Inventory, POS Kasir, Akuntansi, hingga HRD!</strong></li>
                </ul>
            </div>

            <div class="image-content">
                <div class="floating-badge">🔥 Promo Terbatas!</div>
                <img src="/img/promo-aiwhat-950.png" alt="Promo Bundle AiWhat" class="promo-image">
            </div>
        </div>

        <div class="cta-section">
            <h2 style="font-size: 2rem; margin-bottom: 0.5rem; color: #fff;">PROMO KHUSUS HARI INI</h2>
            <p style="font-size: 1.1rem; color: var(--text-muted);">Dapatkan paket lengkap 12 software premium ini</p>
            
            <div class="price-container">
                <span class="price-normal">Rp 2.500.000</span>
                <span class="price-promo">Rp 950.000</span>
            </div>
            
            <p style="font-size: 1.2rem; margin-bottom: 1.5rem; font-weight: 600;">
                Jangan sampai kelewatan kesempatan bikin bisnis makin auto-pilot dan rapi hari ini.
            </p>

            <a href="https://wa.me/628112663637?text=Halo%20Admin%20AiWhat,%20saya%20tertarik%20dengan%20Promo%20Khusus%20Hari%20Ini%20Rp%20950.000%20untuk%2012%20Software%20Premium" class="cta-button" target="_blank">
                Ambil Promo Sekarang
            </a>
            <span class="cta-note">*Promo dapat berakhir sewaktu-waktu.</span>
        </div>
    </div>

</body>
</html>
