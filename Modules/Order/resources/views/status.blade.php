<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Order - AiWhat.in</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <script type="text/javascript" src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7f6;
            margin: 0;
            padding: 20px;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .status-card {
            background: #fff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        .logo {
            font-size: 24px;
            font-weight: 800;
            color: #6e8efb;
            margin-bottom: 20px;
            display: block;
            text-decoration: none;
        }
        .order-id {
            background: #f0f4ff;
            color: #6e8efb;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 14px;
            display: inline-block;
            margin-bottom: 30px;
        }
        h1 { margin: 0 0 10px 0; font-size: 22px; }
        p { color: #666; margin-bottom: 30px; }
        
        .info-grid {
            text-align: left;
            margin-bottom: 30px;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 12px;
        }
        .info-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .info-item:last-child { border: none; margin: 0; padding: 0; }
        .label { color: #888; font-size: 14px; }
        .value { font-weight: 600; }

        .status-badge {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 700;
            margin-top: 20px;
            width: 100%;
            box-sizing: border-box;
        }
        .status-pending { background: #fff8e1; color: #f57c00; border: 1px solid #ffe0b2; }
        .status-approved { background: #e8f5e9; color: #2e7d32; border: 1px solid #c8e6c9; }

        .steps {
            text-align: left;
            margin-top: 30px;
            font-size: 14px;
            color: #777;
        }
        .steps ul { padding-left: 20px; }
        .steps li { margin-bottom: 8px; }
    </style>
</head>
<body>
    <div class="status-card">
        <a href="https://aiwhat.in" class="logo">
            <img src="{{ url('assets/img/logo-ah.png') }}" alt="AiWhat.in" style="max-width: 150px;">
        </a>
        <div class="order-id">ORDER #{{ $order->id }}</div>
        
        <h1>Cek Status Pesanan</h1>
        <p>Terima kasih telah bergabung bersama kami.</p>

        <div class="info-grid">
            <div class="info-item">
                <span class="label">Nama Produk</span>
                <span class="value">{{ $order->produk }}</span>
            </div>
            <div class="info-item">
                <span class="label">Durasi Sewa</span>
                <span class="value">{{ $order->sewa }} Bulan</span>
            </div>
            <div class="info-item">
                <span class="label">Total Bayar</span>
                <span class="value">Rp {{ number_format($order->bayar, 0, ',', '.') }}</span>
            </div>
        </div>

        @if($order->status == '1')
            <div class="status-badge status-approved">
                STATUS: DIAKTIFKAN ✅
            </div>
            <div class="steps">
                <strong>Langkah Selanjutnya:</strong>
                <ul>
                    <li>Cek email Anda untuk detail Login dan Password.</li>
                    <li>Silakan Login di <a href="https://aiwhat.in/login">halaman login</a>.</li>
                </ul>
            </div>
        @else
            <div class="status-badge status-pending">
                STATUS: MENUNGGU AKTIVASI ⏳
            </div>
            <div class="steps">
                <strong>Langkah Selanjutnya:</strong>
                <ul>
                    <li>Lakukan pembayaran sesuai total di atas.</li>
                    @if(isset($snapToken))
                        <button id="pay-button" class="status-badge" style="background: #007bff; color: #fff; border: none; cursor: pointer; margin-top: 15px;">
                            BAYAR SEKARANG 💳
                        </button>
                    @endif
                    <li>Admin kami akan memverifikasi dan mengaktifkan akun Anda segera.</li>
                    <li>Anda akan menerima email otomatis jika akun sudah aktif.</li>
                </ul>
            </div>
        @endif

        <div style="margin-top: 40px; font-size: 12px; color: #bbb;">
            &copy; {{ date('Y') }} AiWhat.in. Seluruh hak cipta dilindungi.
        </div>
    </div>

    @if(isset($snapToken))
    <script type="text/javascript">
        var payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function () {
            window.snap.pay('{{ $snapToken }}', {
                onSuccess: function(result) {
                    window.location.reload();
                },
                onPending: function(result) {
                    window.location.reload();
                },
                onError: function(result) {
                    alert("Pembayaran gagal!");
                },
                onClose: function() {
                    console.log('Customer closed the popup without finishing the payment');
                }
            });
        });
    </script>
    @endif
</body>
</html>
