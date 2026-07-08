<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - {{ $product->name }}</title>
    
    <!-- jQuery (Required for DFlip) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- DFlip Lite CSS -->
    <link href="https://unpkg.com/dflip@1.0.12/css/dflip.min.css" rel="stylesheet" type="text/css">
    
    <!-- Icons -->
    <link href="https://unpkg.com/dflip@1.0.12/css/themify-icons.min.css" rel="stylesheet" type="text/css">

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #1a1a1b;
            font-family: Arial, sans-serif;
            overflow: hidden;
            height: 100vh;
        }
        #flipbook-container {
            height: 100vh;
            width: 100vw;
        }
        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            z-index: 9999;
            background: rgba(0, 209, 209, 0.8);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        .back-button:hover {
            background: #00d1d1;
            transform: scale(1.05);
        }
        .back-button span {
            margin-right: 8px;
        }
    </style>
</head>
<body>

    <a href="javascript:window.close();" class="back-button">
        <span>&larr;</span> Tutup
    </a>

    <div id="flipbook-container" class="_df_book" 
         source="{{ $pdfUrl }}"
         data-df-show-outline="true"
         data-df-show-thumbnails="true"
         data-df-show-share="false"
         data-df-show-more="false"
         data-df-show-download="true">
    </div>

    <!-- DFlip Lite JS -->
    <script src="https://unpkg.com/dflip@1.0.12/js/dflip.min.js"></script>

</body>
</html>
