<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f4f7f6; }
        .container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .header { background-color: #ffffff; padding: 20px; text-align: center; border-bottom: 3px solid #6e8efb; }
        .header img { max-width: 150px; }
        .content { padding: 30px; }
        .footer { background-color: #f8f9fa; color: #6c757d; padding: 20px; text-align: center; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ url('assets/img/logo-aiwhat-white.png') }}" alt="AiWhat.in">
        </div>
        <div class="content">
            {!! $htmlContent !!}
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} AiWhat.in - Solusi AI & WhatsApp Marketing Terpercaya</p>
        </div>
    </div>
</body>
</html>
