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
            background-color: #f1f1f1;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            border-top: 5px solid #6c757d;
        }
        .header {
            background-color: #343a40;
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
            <h1>Masa Aktif Akun Berakhir</h1>
        </div>
        <div class="content">
            <p>Halo <span style="font-weight: bold;">{{ $user->panggilan ?? $user->name }}</span>,</p>
            <p>Masa aktif akun **AiWhat** Anda telah berakhir hari ini. Layanan AI & WhatsApp Anda sementara dinonaktifkan.</p>
            
            <p>Jangan biarkan bisnis Anda terhenti. Aktifkan kembali akun Anda sekarang untuk melanjutkan pemakaian fitur otomasi kami.</p>

            @php
                $renewalUrl = $order ? route('order.status', $order->id) : url('/dashboard');
            @endphp
            <a href="{{ $renewalUrl }}" class="btn">Re-Aktivasi Akun</a>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} AiWhat.in - Solusi AI & WhatsApp Marketing Terpercaya</p>
        </div>
    </div>
</body>
</html>
