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
            background-color: #fff5f5;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border-top: 5px solid #dc3545;
        }
        .header {
            background-color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .header img {
            max-width: 150px;
            margin-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            color: #dc3545;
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
            color: #dc3545;
            font-weight: bold;
        }
        .btn {
            display: inline-block;
            padding: 12px 25px;
            background-color: #007bff;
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
            <h1>Masa Aktif Hampir Habis!</h1>
        </div>
        <div class="content">
            <p>Halo <span class="highlight">{{ $user->panggilan ?? $user->name }}</span>,</p>
            <p>Kami ingin menginformasikan bahwa masa aktif akun **AiWhat** Anda akan berakhir dalam <span class="highlight">2 hari lagi</span>.</p>
            
            <p>Agar layanan tidak terputus dan Anda tetap bisa menikmati fitur AI & WhatsApp marketing kami, silakan lakukan perpanjangan sebelum tanggal kedaluwarsa.</p>

            @php
                $renewalUrl = $order ? route('order.status', $order->id) : url('/dashboard');
            @endphp
            <a href="{{ $renewalUrl }}" class="btn">Perpanjang Sekarang</a>
            
            <p style="margin-top: 25px; font-size: 14px; color: #666;">
                Abaikan email ini jika Anda sudah melakukan perpanjangan.
            </p>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} AiWhat.in - Solusi AI & WhatsApp Marketing Terpercaya</p>
        </div>
    </div>
</body>
</html>
