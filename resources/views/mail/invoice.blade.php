<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f7f6;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #6e8efb, #a777e3);
            color: #fff;
            padding: 20px 30px;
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
        .invoice-details {
            margin-bottom: 20px;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 8px;
        }
        .invoice-details table {
            width: 100%;
        }
        .invoice-details td {
            padding: 5px 0;
        }
        .invoice-details .label {
            font-weight: bold;
            color: #777;
        }
        .total {
            font-size: 20px;
            font-weight: bold;
            color: #6e8efb;
            text-align: right;
            margin-top: 10px;
        }
        .footer {
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #999;
            background: #f4f7f6;
        }
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #6e8efb;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ url('assets/img/logo-ah.png') }}" alt="AiWhat.in">
            <h1>Invoice Pembayaran</h1>
            <p>AiWhat.in - Solusi AI & WhatsApp Marketing</p>
        </div>
        <div class="content">
            <p>Halo <strong>{{ $order->panggilan }}</strong>,</p>
            <p>Terima kasih telah melakukan pendaftaran di AiWhat.in. Berikut adalah rincian tagihan Anda:</p>
            
            <div class="invoice-details">
                <table>
                    <tr>
                        <td class="label">ID Order:</td>
                        <td>#{{ $order->id }}</td>
                    </tr>
                    <tr>
                        <td class="label">Paket:</td>
                        <td>{{ $order->produk }}</td>
                    </tr>
                    <tr>
                        <td class="label">Durasi:</td>
                        <td>{{ $order->sewa }} Bulan</td>
                    </tr>
                    <tr>
                        <td class="label">Email:</td>
                        <td>{{ $order->email }}</td>
                    </tr>
                </table>
                <div class="total">
                    Total: Rp {{ number_format($order->bayar, 0, ',', '.') }}
                </div>
            </div>

            <p>Silakan lakukan pembayaran sesuai dengan rincian di atas. Setelah pembayaran berhasil, akun Anda akan segera kami aktifkan.</p>
            
            <center>
                <a href="{{ route('order.status', $order->id) }}" class="btn">Cek Status Order</a>
            </center>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} AiWhat.in. All rights reserved.<br>
            Email otomatis, mohon tidak membalas.
        </div>
    </div>
</body>
</html>
