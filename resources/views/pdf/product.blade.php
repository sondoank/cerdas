<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.6;
            color: #333;
            padding: 40px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid #00d1d1;
        }
        
        .header h1 {
            font-size: 24pt;
            color: #00d1d1;
            margin-bottom: 10px;
            font-weight: bold;
        }
        
        .header .category {
            font-size: 10pt;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .product-icon {
            font-size: 48pt;
            margin: 20px 0;
        }
        
        .price-section {
            background: linear-gradient(135deg, #00d1d1 0%, #00a8a8 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            margin: 30px 0;
        }
        
        .price-section .label {
            font-size: 10pt;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        
        .price-section .price {
            font-size: 28pt;
            font-weight: bold;
        }
        
        .section {
            margin: 30px 0;
        }
        
        .section-title {
            font-size: 14pt;
            font-weight: bold;
            color: #00d1d1;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .section-content {
            font-size: 11pt;
            text-align: justify;
            line-height: 1.8;
        }
        
        .meta-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        
        .meta-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .meta-row:last-child {
            border-bottom: none;
        }
        
        .meta-label {
            font-weight: bold;
            color: #666;
        }
        
        .meta-value {
            color: #333;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #e0e0e0;
            text-align: center;
            font-size: 9pt;
            color: #999;
        }
        
        .badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 9pt;
            font-weight: bold;
            margin: 5px;
        }
        
        .badge-physical {
            background: #fff3cd;
            color: #856404;
        }
        
        .badge-digital {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .badge-service {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-active {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-draft {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="header">
        @if($product->icon)
        <div class="product-icon">{{ $product->icon }}</div>
        @endif
        <h1>{{ $product->name }}</h1>
        @if($product->category)
        <div class="category">{{ $product->category->name }}</div>
        @endif
    </div>

    <div class="price-section">
        <div class="label">Harga</div>
        <div class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
    </div>

    <div class="meta-info">
        <div class="meta-row">
            <span class="meta-label">Tipe Produk:</span>
            <span class="meta-value">
                @if($product->type === 'physical')
                    <span class="badge badge-physical">📦 Produk Fisik</span>
                @elseif($product->type === 'digital')
                    <span class="badge badge-digital">💻 Produk Digital</span>
                @else
                    <span class="badge badge-service">🤝 Jasa/Layanan</span>
                @endif
            </span>
        </div>
        <div class="meta-row">
            <span class="meta-label">Status:</span>
            <span class="meta-value">
                @if($product->status === 'active')
                    <span class="badge badge-active">✓ Aktif</span>
                @else
                    <span class="badge badge-draft">○ Draft</span>
                @endif
            </span>
        </div>
        @if($product->meta_data && isset($product->meta_data['location_name']))
        <div class="meta-row">
            <span class="meta-label">Lokasi:</span>
            <span class="meta-value">{{ $product->meta_data['location_name'] }}</span>
        </div>
        @endif
    </div>

    @if($product->short_description)
    <div class="section">
        <div class="section-title">Ringkasan</div>
        <div class="section-content">
            {{ $product->short_description }}
        </div>
    </div>
    @endif

    @if($product->description)
    <div class="section">
        <div class="section-title">Deskripsi Lengkap</div>
        <div class="section-content">
            {!! nl2br(e($product->description)) !!}
        </div>
    </div>
    @endif

    @if($product->meta_data && isset($product->meta_data['keywords']))
    <div class="section">
        <div class="section-title">Kata Kunci SEO</div>
        <div class="section-content">
            {{ $product->meta_data['keywords'] }}
        </div>
    </div>
    @endif

    @if($product->meta_data && isset($product->meta_data['hashtags']))
    <div class="section">
        <div class="section-title">Hashtags</div>
        <div class="section-content">
            {{ $product->meta_data['hashtags'] }}
        </div>
    </div>
    @endif

    <div class="footer">
        <p>Dokumen ini di-generate otomatis oleh AiWhat SEO Booster</p>
        <p>{{ date('d F Y, H:i') }} WIB</p>
    </div>
</body>
</html>
