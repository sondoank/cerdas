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
        .password-box {
            background: #e9ecef;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 2px;
            margin: 20px 0;
            color: #333;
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
            <h1>Reset Password Berhasil</h1>
        </div>
        <div class="content">
            <p>Halo <span class="highlight">{{ $user->panggilan ?? $user->name }}</span>,</p>
            <p>Kami telah menerima permintaan untuk mereset password akun Anda. Berikut adalah password sementara yang dapat Anda gunakan untuk login:</p>
            
            <div class="password-box">
                {{ $password }}
            </div>

            <p>Demi keamanan, kami sangat menyarankan untuk langsung mengubah password ini di halaman profil setelah Anda berhasil login.</p>
            
            <center>
                <a href="{{ url('/login') }}" class="btn">Login Sekarang</a>
            </center>
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} AiWhat.in - Solusi AI & WhatsApp Marketing Terpercaya</p>
        </div>
    </div>
</body>
</html>
