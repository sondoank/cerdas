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
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .header {
            background-color: #007bff;
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .header img {
            max-width: 150px;
            margin-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .footer {
            background-color: #f8f9fa;
            color: #6c757d;
            padding: 20px;
            text-align: center;
            font-size: 12px;
        }
        .highlight {
            color: #007bff;
            font-weight: bold;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background-color: #28a745;
            color: #ffffff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ url('assets/img/logo-ah.png') }}" alt="AiWhat.in">
            <h1>Selamat! Referral Berhasil</h1>
        </div>
        <div class="content">
            <p>Halo <span class="highlight">{{ $user->panggilan ?? $user->name }}</span>,</p>
            <p>Kabar gembira! Teman Anda baru saja mendaftar di AiWhat.in menggunakan kode referral Anda.</p>
            
            <div style="background: #e9ecef; padding: 20px; border-radius: 5px; margin: 20px 0;">
                <p style="margin: 0;"><strong>Nama Teman:</strong> {{ $invitedName }}</p>
                <p style="margin: 5px 0 0 0;"><strong>Status:</strong> Menunggu Verifikasi Pembayaran</p>
            </div>

            <p>Terima kasih telah merekomendasikan layanan kami. Anda dapat mengecek status komisi Anda di dashboard.</p>
            
            <a href="{{ url('/dashboard') }}" class="btn">Cek Dashboard</a>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} AiWhat.in - Solusi AI & WhatsApp Marketing Terpercaya</p>
        </div>
    </div>
</body>
</html>
