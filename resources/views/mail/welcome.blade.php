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
            background: linear-gradient(135deg, #43e97b, #38f9d7);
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
        .login-details {
            margin: 20px 0;
            padding: 20px;
            background: #eefaf3;
            border: 1px dashed #43e97b;
            border-radius: 8px;
        }
        .login-details table {
            width: 100%;
        }
        .login-details td {
            padding: 5px 0;
        }
        .login-details .label {
            font-weight: bold;
            color: #555;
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
            background: #43e97b;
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
            <h1>Selamat Datang di AiWhat!</h1>
            <p>Akun Anda Telah Aktif</p>
        </div>
        <div class="content">
            <p>Halo <strong>{{ $user->name }}</strong>,</p>
            <p>Kabar gembira! Pembayaran Anda telah kami terima dan akun AiWhat.in Anda sekarang sudah aktif.</p>
            
            <p>Silakan gunakan detail berikut untuk masuk ke dashboard Anda:</p>
            
            <div class="login-details">
                <table>
                    <tr>
                        <td class="label">Email:</td>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <td class="label">Password:</td>
                        <td><code>{{ $password }}</code></td>
                    </tr>
                </table>
            </div>

            <p>Kami menyarankan Anda untuk segera merubah password Anda setelah login pertama kali di menu Profil.</p>
            
            <center>
                <a href="https://aiwhat.in/login" class="btn">Login ke Dashboard</a>
            </center>
            
            <p style="margin-top: 30px;">Selamat mengeksplorasi fitur-fitur AI dan WhatsApp Marketing kami!</p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} AiWhat.in. All rights reserved.<br>
            Email otomatis, mohon tidak membalas.
        </div>
    </div>
</body>
</html>
