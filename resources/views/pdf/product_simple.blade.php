<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 40px;
            font-size: 12pt;
            line-height: 1.6;
        }
        h1 {
            color: #00d1d1;
            font-size: 20pt;
            margin-bottom: 10px;
        }
        h2 {
            color: #00a8a8;
            font-size: 14pt;
            margin-top: 20px;
            margin-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 5px;
        }
        .price {
            background-color: #00d1d1;
            color: white;
            padding: 15px;
            text-align: center;
            margin: 20px 0;
            font-size: 18pt;
            font-weight: bold;
        }
        .info-box {
            background-color: #f5f5f5;
            padding: 15px;
            margin: 15px 0;
        }
        .info-row {
            margin: 8px 0;
        }
        .label {
            font-weight: bold;
            color: #666;
        }
    </style>
</head>
<body>
    <h1>{{ $product->name }}</h1>
    
    @if($product->category)
    <p style="color: #666; text-transform: uppercase; font-size: 10pt;">{{ $product->category->name }}</p>
    @endif
    
    <div class="price">
        Rp {{ number_format($product->price, 0, ',', '.') }}
    </div>
    
    <div class="info-box">
        <div class="info-row">
            <span class="label">Tipe:</span>
            @if($product->type === 'physical')
                Produk Fisik
            @elseif($product->type === 'digital')
                Produk Digital
            @else
                Jasa/Layanan
            @endif
        </div>
        <div class="info-row">
            <span class="label">Status:</span>
            {{ $product->status === 'active' ? 'Aktif' : 'Draft' }}
        </div>
    </div>
    
    @if($product->short_description)
    <h2>Ringkasan</h2>
    <p>{{ $product->short_description }}</p>
    @endif
    
    @if($product->description)
    <h2>Deskripsi Lengkap</h2>
    <p style="text-align: justify;">{!! nl2br(e($product->description)) !!}</p>
    @endif
    
    <div style="margin-top: 40px; padding-top: 20px; border-top: 1px solid #ccc; text-align: center; font-size: 9pt; color: #999;">
        <p>Dokumen ini di-generate otomatis oleh AiWhat SEO Booster</p>
        <p>{{ date('d F Y, H:i') }} WIB</p>
    </div>
</body>
</html>
