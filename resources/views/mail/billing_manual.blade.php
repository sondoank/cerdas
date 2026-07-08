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
            background-color: #6f42c1;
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
            color: #6f42c1;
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
        .details-box {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ url('assets/img/logo-ah.png') }}" alt="AiWhat.in">
            <h1>Pengingat Tagihan</h1>
        </div>
        <div class="content">
            <p>Halo <span class="highlight">{{ $user->panggilan ?? $user->name }}</span>,</p>
            <p>Kami ingin mengingatkan kembali mengenai tagihan layanan AiWhat Anda yang perlu diselesaikan.</p>
            
            <div class="details-box">
                <p style="margin: 0;"><strong>Paket:</strong> {{ $order->produk }} ({{ $order->sewa }} Bulan)</p>
                <p style="margin: 5px 0 0 0;"><strong>Total Bayar:</strong> Rp {{ number_format($order->bayar, 0, ',', '.') }}</p>
            </div>

            <p>Silakan klik tombol di bawah ini untuk melihat detail pembayaran dan status pesanan Anda.</p>
            
            <a href="{{ route('order.status', $order->id) }}" class="btn">Cek Status & Bayar</a>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} AiWhat.in - Solusi AI & WhatsApp Marketing Terpercaya</p>
        </div>
    </div>
</body>
</html>
