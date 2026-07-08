<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Label Barcode - {{ $product->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #fff;
        }
        .print-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            justify-content: center;
        }
        .barcode-label {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            page-break-inside: avoid;
        }
        .product-name {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .product-price {
            font-size: 13px;
            margin-top: 5px;
            font-weight: bold;
        }
        .barcode-img {
            max-width: 100%;
            height: auto;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none !important; }
        }
    </style>
    <!-- Include jsbarcode via CDN for print view -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #10b981; color: #fff; border: none; border-radius: 5px; font-weight: bold; cursor: pointer;">
            Cetak Sekarang
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #6b7280; color: #fff; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; margin-left: 10px;">
            Tutup
        </button>
    </div>

    <div class="print-container">
        @for ($i = 0; $i < $qty; $i++)
        <div class="barcode-label">
            <div class="product-name" title="{{ $product->name }}">{{ Str::limit($product->name, 25) }}</div>
            <svg class="barcode-img" data-value="{{ $product->sku }}"></svg>
            <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
        </div>
        @endfor
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            JsBarcode(".barcode-img").init({
                format: "CODE128",
                lineColor: "#000",
                width: 2,
                height: 50,
                displayValue: true,
                fontSize: 14
            });
            
            // Auto print after a slight delay to ensure barcodes are rendered
            setTimeout(() => {
                window.print();
            }, 500);
        });
    </script>
</body>
</html>
