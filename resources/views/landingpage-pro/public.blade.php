<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lp->title }}</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="{{ $lp->meta_description ?? 'Kunjungi halaman kami untuk informasi lebih lanjut.' }}">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $lp->title }}">
    <meta property="og:description" content="{{ $lp->meta_description ?? 'Kunjungi halaman kami untuk informasi lebih lanjut.' }}">
    <meta property="og:image" content="{{ $lp->meta_image ?? '' }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="{{ $lp->title }}">
    <meta property="twitter:description" content="{{ $lp->meta_description ?? 'Kunjungi halaman kami untuk informasi lebih lanjut.' }}">
    <meta property="twitter:image" content="{{ $lp->meta_image ?? '' }}">
    
    <!-- Google Analytics -->
    @if(!empty($lp->google_analytics))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $lp->google_analytics }}"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', '{{ $lp->google_analytics }}');
    </script>
    @endif

    <!-- Facebook Pixel -->
    @if(!empty($lp->fb_pixel))
    <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '{{ $lp->fb_pixel }}');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ $lp->fb_pixel }}&ev=PageView&noscript=1"/></noscript>
    @endif

    {!! $lp->header_scripts !!}

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Poppins:wght@400;600;700&family=Montserrat:wght@400;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- AOS Animation -->
    @if($lp->design['animations'] ?? false)
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    @endif
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary-color: {{ $lp->design['primaryColor'] ?? '#3b82f6' }};
            --border-radius: {{ $lp->design['borderRadius'] ?? 8 }}px;
            --font-family: {{ $lp->design['fontFamily'] ?? 'Inter' }};
        }
        body {
            background-color: #ffffff;
            font-family: var(--font-family), 'Segoe UI', sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            overflow-x: hidden;
        }
        .lp-container {
            width: 100%;
            margin: 0;
            padding: 0;
            position: relative;
        }
        /* Konten di dalam setiap section akan terpusat */
        .section-content {
            max-width: 850px; /* Lebar konten yang nyaman dibaca */
            margin: 0 auto;
            width: 100%;
            padding-left: 20px;
            padding-right: 20px;
        }
        .btn, .form-control, .rounded, .card, .accordion-item {
            border-radius: var(--border-radius) !important;
        }
        .text-primary { color: var(--primary-color) !important; }
        .bg-primary { background-color: var(--primary-color) !important; }
        .btn-primary { background-color: var(--primary-color) !important; border-color: var(--primary-color) !important; }
        
        @media (max-width: 768px) {
            .section-content {
                max-width: 100%;
            }
        }

        .img-fluid { max-width: 100%; height: auto; }
        .btn-cta { transition: transform 0.2s; }
        .btn-cta:active { transform: scale(0.98); }

        /* Floating WA */
        .floating-wa {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 1000;
            width: 60px;
            height: 60px;
            background-color: #25D366;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            text-decoration: none;
            transition: all 0.3s;
        }
        .floating-wa:hover { transform: scale(1.1); color: white; }

        /* Countdown */
        .countdown-box {
            display: inline-block;
            min-width: 60px;
            padding: 10px;
            margin: 0 5px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        /* FAQ */
        .accordion-button:not(.collapsed) {
            background-color: rgba(59, 130, 246, 0.1);
            color: var(--primary-color);
        }

        /* Social Proof Bubble */
        #social-proof-bubble {
            position: fixed;
            bottom: 25px;
            left: 20px;
            background: white;
            padding: 12px 18px;
            border-radius: 50px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 1000;
            transform: translateX(-150%);
            transition: transform 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            max-width: 300px;
            border: 1px solid #eee;
        }
        #social-proof-bubble.show { transform: translateX(0); }
        .sp-icon { background: var(--primary-color); color: white; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .sp-text { font-size: 11px; line-height: 1.3; }
        .sp-text b { display: block; font-size: 12px; margin-bottom: 2px; }
        .sp-time { font-size: 9px; color: #999; margin-top: 2px; display: block; }
    </style>
</head>
<body>

    <div class="lp-container">
        
        @if(is_array($lp->components) || is_object($lp->components))
            @foreach($lp->components as $block)
                @php
                    $visibilityClass = '';
                    if(isset($block['visibility'])) {
                        if($block['visibility'] === 'desktop_only') $visibilityClass = ' d-none d-md-block';
                        elseif($block['visibility'] === 'mobile_only') $visibilityClass = ' d-block d-md-none';
                    }
                @endphp
                
                @if($block['type'] === 'hero')
                    <div class="pb-2{{ $visibilityClass }}" style="background-color: {{ $block['data']['bgColor'] ?? '#fff' }}; color: {{ $block['data']['textColor'] ?? '#000' }};" data-aos="fade-up">
                        @if(!empty($block['data']['image']))
                            <div class="w-100 mb-1 shadow-sm position-relative">
                                <img src="{{ $block['data']['image'] }}" class="img-fluid w-100 d-block" style="object-fit: cover; object-position: center; height: auto; max-height: 300px; width: 100%;" alt="Hero Banner">
                                <div class="position-absolute bottom-0 start-0 w-100" style="height: 30px; background: linear-gradient(to top, {{ $block['data']['bgColor'] ?? '#fff' }} 0%, transparent 100%);"></div>
                            </div>
                        @endif
                        <div class="section-content text-center {{ empty($block['data']['image']) ? 'pt-3' : '' }}">
                            <h1 class="fw-bold mb-1 fs-4" style="white-space: pre-line;">{{ $block['data']['headline'] }}</h1>
                            <p class="opacity-75 mb-0" style="font-size: 0.9rem; white-space: pre-line;">{{ $block['data']['subheadline'] }}</p>
                        </div>
                    </div>

                @elseif($block['type'] === 'text')
                    <div class="py-4{{ $visibilityClass }}" style="background-color: {{ $block['data']['bgColor'] ?? '#fff' }};" data-aos="fade-up">
                        <div class="section-content" style="text-align: {{ $block['data']['align'] ?? 'left' }}; line-height: 1.8; font-size: 1.1rem;">
                            {!! $block['data']['content'] !!}
                        </div>
                    </div>

                @elseif($block['type'] === 'cta')
                    <div class="py-4{{ $visibilityClass }}" style="background-color: {{ $block['data']['bgColor'] ?? 'transparent' }};" data-aos="zoom-in">
                        <div class="section-content text-center">
                            <a href="{{ $block['data']['link'] ?? '#' }}" 
                            class="btn py-3 px-5 fw-bold shadow-sm btn-cta text-decoration-none d-inline-block w-100" 
                            target="_blank"
                            style="background-color: {{ $block['data']['btnColor'] ?? '#25D366' }}; color: {{ $block['data']['btnTextColor'] ?? '#fff' }}; border-radius: 50px; font-size: 1.2rem; max-width: 500px;">
                            {{ $block['data']['label'] ?? 'Beli Sekarang' }} <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                
                @elseif($block['type'] === 'image')
                    <div class="py-2{{ $visibilityClass }}" style="background-color: {{ $block['data']['bgColor'] ?? 'transparent' }};" data-aos="fade-up">
                        <div class="section-content p-0 text-center">
                            <img src="{{ $block['data']['url'] }}" class="img-fluid w-100 d-block rounded shadow-sm" alt="Image">
                        </div>
                    </div>

                @elseif($block['type'] === 'video')
                    <div class="py-4{{ $visibilityClass }}" style="background-color: {{ $block['data']['bgColor'] ?? 'transparent' }};" data-aos="fade-up">
                        <div class="section-content">
                            <div class="ratio ratio-16x9 rounded overflow-hidden shadow-lg border">
                                @php
                                    $url = $block['data']['url'];
                                    $embedUrl = $url;
                                    if(str_contains($url, 'youtu')) {
                                    preg_match('/(?:youtu\.be\/|youtube\.com\/.*v=|embed\/)([^#&?]*).*/', $url, $matches);
                                    if(isset($matches[1])) $embedUrl = 'https://www.youtube.com/embed/' . $matches[1];
                                    }
                                @endphp
                                <iframe src="{{ $embedUrl }}" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>

                @elseif($block['type'] === 'features')
                    <div class="py-5{{ $visibilityClass }}" style="background-color: {{ $block['data']['bgColor'] ?? '#fff' }};" data-aos="fade-up">
                        <div class="section-content">
                            <div class="row g-4 justify-content-center">
                                @foreach($block['data']['items'] as $item)
                                    <div class="col-6 col-md-{{ 12 / ($block['data']['columns'] ?? 2) }}">
                                        <div class="text-center p-4 border rounded-4 bg-white shadow-sm h-100 hover-lift">
                                            <div class="mb-3 d-inline-block p-3 rounded-circle bg-primary bg-opacity-10">
                                                <i class="{{ $item['icon'] }} fs-1 text-primary"></i>
                                            </div>
                                            <h5 class="fw-bold mb-2">{{ $item['title'] }}</h5>
                                            <p class="small text-muted mb-0">{{ $item['text'] }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                @elseif($block['type'] === 'contact_form')
                    <div class="py-5{{ $visibilityClass }}" style="background-color: {{ $block['data']['bgColor'] ?? '#f8f9fa' }};" id="form-section" data-aos="fade-up">
                        <div class="section-content">
                            <form action="#" method="POST" class="p-4 p-md-5 border rounded-4 bg-white shadow-lg mx-auto" style="max-width: 600px;">
                                <h2 class="fw-bold mb-4 text-center">{{ $block['data']['title'] ?? 'Hubungi Kami' }}</h2>
                                @foreach($block['data']['fields'] as $field)
                                    <div class="mb-4 text-start">
                                        <label class="form-label small fw-bold">{{ $field['label'] }} @if($field['required'] ?? false)<span class="text-danger">*</span>@endif</label>
                                        @if($field['type'] === 'textarea')
                                            <textarea name="{{ $field['label'] }}" class="form-control form-control-lg" rows="3" placeholder="{{ $field['placeholder'] ?? '' }}" {{ ($field['required'] ?? false) ? 'required' : '' }}></textarea>
                                        @else
                                            <input type="{{ $field['type'] ?? 'text' }}" name="{{ $field['label'] }}" class="form-control form-control-lg" placeholder="{{ $field['placeholder'] ?? '' }}" {{ ($field['required'] ?? false) ? 'required' : '' }}>
                                        @endif
                                    </div>
                                @endforeach
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold text-white shadow-lg btn-lg" style="background-color: {{ $block['data']['btnColor'] ?? '' }} !important; border-color: {{ $block['data']['btnColor'] ?? '' }} !important;">
                                    {{ $block['data']['btnLabel'] ?? 'Kirim Sekarang' }}
                                </button>
                            </form>
                        </div>
                    </div>

                @elseif($block['type'] === 'spacer')
                    <div class="{{ $visibilityClass }}" style="height: {{ $block['data']['height'] ?? 20 }}px; background-color: {{ $block['data']['bgColor'] ?? 'transparent' }};"></div>

                @elseif($block['type'] === 'countdown')
                    <div class="py-5{{ $visibilityClass }}" style="background-color: {{ $block['data']['bgColor'] ?? '#fff4f4' }}; color: {{ $block['data']['textColor'] ?? '#000' }};" data-aos="fade-up">
                        <div class="section-content text-center">
                            <h4 class="fw-bold mb-4">{{ $block['data']['label'] }}</h4>
                            <div class="countdown-timer d-flex justify-content-center gap-2 gap-md-4" data-endtime="{{ $block['data']['endTime'] }}">
                                <div class="countdown-box shadow-lg border-0" style="width: 80px; height: 90px; display: flex; flex-direction: column; justify-content: center;">
                                    <div class="h2 fw-bold mb-0 days">00</div>
                                    <div class="small text-muted text-uppercase" style="font-size: 10px;">Hari</div>
                                </div>
                                <div class="countdown-box shadow-lg border-0" style="width: 80px; height: 90px; display: flex; flex-direction: column; justify-content: center;">
                                    <div class="h2 fw-bold mb-0 hours">00</div>
                                    <div class="small text-muted text-uppercase" style="font-size: 10px;">Jam</div>
                                </div>
                                <div class="countdown-box shadow-lg border-0" style="width: 80px; height: 90px; display: flex; flex-direction: column; justify-content: center;">
                                    <div class="h2 fw-bold mb-0 minutes">00</div>
                                    <div class="small text-muted text-uppercase" style="font-size: 10px;">Menit</div>
                                </div>
                                <div class="countdown-box shadow-lg border-0" style="width: 80px; height: 90px; display: flex; flex-direction: column; justify-content: center;">
                                    <div class="h2 fw-bold mb-0 seconds">00</div>
                                    <div class="small text-muted text-uppercase" style="font-size: 10px;">Detik</div>
                                </div>
                            </div>
                        </div>
                    </div>

                @elseif($block['type'] === 'faq')
                    <div class="py-5{{ $visibilityClass }}" style="background-color: {{ $block['data']['bgColor'] ?? '#fff' }};" data-aos="fade-up">
                        <div class="section-content">
                            <div class="accordion accordion-flush mx-auto" id="faq-{{ $loop->index }}" style="max-width: 700px;">
                                @foreach($block['data']['items'] as $idx => $faq)
                                    <div class="accordion-item border mb-3 rounded-4 overflow-hidden shadow-sm">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed fw-bold py-3 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#faq-{{ $loop->parent->index }}-{{ $idx }}">
                                                {{ $faq['q'] }}
                                            </button>
                                        </h2>
                                        <div id="faq-{{ $loop->parent->index }}-{{ $idx }}" class="accordion-collapse collapse" data-bs-parent="#faq-{{ $loop->parent->index }}">
                                            <div class="accordion-body text-muted py-3 px-4" style="line-height: 1.6;">
                                                {{ $faq['a'] }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                @elseif($block['type'] === 'testimonial')
                    <div class="py-5{{ $visibilityClass }}" style="background-color: {{ $block['data']['bgColor'] ?? '#f8f9fa' }};" data-aos="fade-up">
                        <div class="section-content">
                            <div class="row g-4 justify-content-center">
                                @foreach($block['data']['items'] as $testi)
                                    <div class="col-md-6">
                                        <div class="p-4 border-0 rounded-4 bg-white shadow-sm h-100">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                                    <i class="fa-solid fa-quote-left text-primary"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold">{{ $testi['name'] }}</div>
                                                    <div class="text-warning small">
                                                        @for($i=1; $i<=5; $i++)
                                                            <i class="fa{{ $i <= $testi['rating'] ? '-solid' : '-regular' }} fa-star"></i>
                                                        @endfor
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="text-muted mb-0 italic" style="font-style: italic; line-height: 1.6;">"{{ $testi['review'] }}"</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                @elseif($block['type'] === 'product_list')
                    @php
                        $sourceType = $block['data']['sourceType'] ?? 'manual';
                        $catId = $block['data']['categoryId'] ?? null;
                        
                        if ($sourceType === 'inventory') {
                            $itemsToRender = $inventoryProducts ?? collect([]);
                            if ($catId) {
                                $itemsToRender = $itemsToRender->where('category_id', $catId);
                            }
                        } else {
                            $itemsToRender = $block['data']['items'] ?? [];
                        }
                    @endphp
                    
                    <div class="pt-0 pb-3{{ $visibilityClass }} product-catalog-section" style="background-color: {{ $block['data']['bgColor'] ?? '#fff' }};" data-aos="fade-up">
                        <div class="section-content" style="max-width: 1100px;">
                            @if($sourceType === 'inventory')
                                <!-- Live Search & Categories inline row -->
                                <div class="d-flex align-items-center gap-3 mb-3 w-100 flex-nowrap overflow-hidden py-1">
                                    <!-- Left: Search Box -->
                                    <div class="flex-shrink-0" style="width: 32%; min-width: 170px; max-width: 280px;">
                                        <div class="input-group shadow-sm rounded-pill overflow-hidden">
                                            <span class="input-group-text bg-white border-0 ps-3 pe-1"><i class="fa-solid fa-search text-muted" style="font-size: 0.85rem;"></i></span>
                                            <input type="text" id="live-search-input" class="form-control border-0 ps-2 pe-3 bg-white shadow-none" placeholder="Cari produk..." style="font-size: 0.85rem; height: 38px;">
                                        </div>
                                    </div>
                                    <!-- Right: Category Pills with horizontal scroll -->
                                    @if(isset($inventoryCategories) && count($inventoryCategories) > 0)
                                    <div class="d-flex align-items-center gap-2 overflow-x-auto flex-grow-1 py-1" id="category-pills" style="white-space: nowrap; -webkit-overflow-scrolling: touch; scrollbar-width: none;">
                                        <button class="btn btn-primary rounded-pill px-3 py-1.5 fw-bold btn-category-filter active" data-filter="all" style="font-size: 0.82rem; flex-shrink: 0; height: 38px; display: inline-flex; align-items: center; justify-content: center;">Semua</button>
                                        @foreach($inventoryCategories as $cat)
                                            <button class="btn btn-outline-primary bg-white rounded-pill px-3 py-1.5 fw-bold btn-category-filter" data-filter="{{ $cat->id }}" style="font-size: 0.82rem; flex-shrink: 0; height: 38px; display: inline-flex; align-items: center; justify-content: center;">{{ $cat->name }}</button>
                                        @endforeach
                                    </div>
                                    @endif
                                </div>
                            @endif

                            <div class="row g-2 justify-content-start" id="product-list-container">
                                @foreach($itemsToRender as $item)
                                    @php
                                        if ($sourceType === 'inventory') {
                                            $pId = $item->id;
                                            $pImage = $item->image;
                                            $pName = $item->name;
                                            $pPrice = $item->price;
                                            $pOriginalPrice = 0;
                                            $isWA = false; 
                                        } else {
                                            $pId = 'm_'.uniqid();
                                            $pImage = $item['image'] ?? '';
                                            $pName = $item['name'] ?? '';
                                            $pPrice = $item['price'] ?? 0;
                                            $pOriginalPrice = $item['originalPrice'] ?? 0;
                                            $isWA = $item['isWA'] ?? false;
                                            $pLink = $item['link'] ?? '#';
                                            $pWaNum = $item['waNumber'] ?? '';
                                        }
                                        if ($sourceType === 'inventory') {
                                            $pCatId = $item->category_id ?? 'none';
                                            $pBadge = $item->badge ?? null;
                                        } else {
                                            $pCatId = 'none';
                                            $pBadge = null;
                                        }

                                        // Handle Gallery
                                        $pGallery = [];
                                        if ($sourceType === 'inventory') {
                                            $rawGallery = $item->gallery ?? null;
                                            if (is_string($rawGallery)) {
                                                $rawGallery = json_decode($rawGallery, true);
                                            }
                                            $pGallery = is_array($rawGallery) && count($rawGallery) > 0 ? $rawGallery : [$pImage];
                                            $pGallery = array_map(function($img) {
                                                if ($img && !preg_match('/^(http:\/\/|https:\/\/|\/)/', $img)) {
                                                    return '/storage/' . $img;
                                                }
                                                return $img;
                                            }, $pGallery);
                                        } else {
                                            $pGallery = [$pImage];
                                        }
                                        $pGallery = array_filter($pGallery);
                                        $firstImage = array_values($pGallery)[0] ?? '';

                                        // Stock status
                                        $isOutOfStock = false;
                                        if ($sourceType === 'inventory') {
                                            if (isset($item->variants) && count($item->variants) > 0) {
                                                $totalStock = $item->variants->sum('stock');
                                                $isOutOfStock = $totalStock <= 0;
                                            } else {
                                                $isOutOfStock = isset($item->stock) && $item->stock <= 0;
                                            }
                                        }

                                        // Click Action Handle
                                        $onclickStr = "";
                                        $isBekas = false;
                                        if ($sourceType === 'inventory') {
                                            $isBekas = isset($item->condition) && $item->condition == 'Bekas';
                                            $itemDesc = $item->description ?? '';
                                            $safeDescJson = htmlspecialchars(json_encode($itemDesc));
                                            $safeNameJson = htmlspecialchars(json_encode($pName));
                                            $quickViewGalleryJson = htmlspecialchars(json_encode(array_values($pGallery)));
                                            $quickViewVariantsJson = isset($item->variants) ? htmlspecialchars(json_encode($item->variants->toArray())) : '[]';
                                            // Marketplace links
                                            $mktLinks = $item->marketplace_links ?? [];
                                            $quickViewMarketplaceJson = htmlspecialchars(json_encode((object)$mktLinks));
                                            $onclickStr = "openQuickView('{$pId}', {$safeNameJson}, '{$pPrice}', '{$pOriginalPrice}', '{$quickViewGalleryJson}', {$safeDescJson}, '{$quickViewVariantsJson}', '{$quickViewMarketplaceJson}')";

                                            // Quick add to cart string (for inventory products without variants)
                                            $hasVariants = isset($item->variants) && count($item->variants) > 0;
                                            if (!$hasVariants && !$isOutOfStock) {
                                                $safeQuickAddName = addslashes($pName);
                                                $quickAddStr = "event.stopPropagation(); quickAddToCart({$pId}, '{$safeQuickAddName}', {$pPrice}, '{$firstImage}')";
                                            } else {
                                                $quickAddStr = null;
                                            }
                                        } else {
                                            $isBekas = false;
                                            $hasVariants = false;
                                            $finalLink = $pLink ?? '#';
                                            if($isWA && !empty($pWaNum)) {
                                                $msg = "Halo Admin, saya ingin memesan *" . $pName . "* seharga *Rp" . number_format($pPrice, 0, ',', '.') . "*. Mohon diproses ya!";
                                                $finalLink = "https://wa.me/" . preg_replace('/[^0-9]/', '', $pWaNum) . "?text=" . urlencode($msg);
                                            }
                                            $onclickStr = "window.open('" . addslashes($finalLink) . "', '_blank')";
                                            $quickAddStr = null;
                                        }
                                    @endphp

                                    <div class="col-6 col-md-3 col-lg-2 product-item-col mb-2" data-category="{{ $pCatId }}" data-name="{{ strtolower($pName) }}">
                                        <div class="card h-100 border shadow-sm overflow-hidden hover-lift rounded product-card transition-all position-relative{{ $isOutOfStock ? ' product-out-of-stock' : '' }}" onclick="{!! $isOutOfStock ? '' : $onclickStr !!}" style="cursor: {{ $isOutOfStock ? 'not-allowed' : 'pointer' }};">
                                            @if($pBadge)
                                                <div class="position-absolute top-0 start-0 z-3 m-2">
                                                    <span class="badge bg-danger shadow-sm" style="font-size: 0.65rem;">{{ $pBadge }}</span>
                                                </div>
                                            @endif
                                            @if($isOutOfStock)
                                                <div class="position-absolute top-0 start-0 w-100 h-100 z-3 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.45); border-radius: inherit;">
                                                    <span class="badge text-white fw-bold px-3 py-2 shadow" style="background: rgba(0,0,0,0.7); font-size: 0.75rem; border-radius: 20px; letter-spacing: 0.5px;"><i class="fa-solid fa-ban me-1"></i> Stok Habis</span>
                                                </div>
                                            @elseif($isBekas)
                                                <div class="position-absolute top-0 end-0 z-3 m-2">
                                                    <span class="badge bg-secondary shadow-sm" style="font-size: 0.65rem;">Bekas</span>
                                                </div>
                                            @endif

                                            <div class="position-relative">
                                                <div class="ratio ratio-1x1 bg-light product-image-wrapper border-bottom">
                                                    <img src="{{ $firstImage }}" class="object-fit-cover w-100 h-100{{ $isOutOfStock ? ' opacity-50' : '' }}" alt="{{ $pName }}">
                                                </div>
                                                @if(!$isOutOfStock && $quickAddStr)
                                                    <button type="button" class="btn-quick-add-cart" onclick="{!! $quickAddStr !!}" title="Tambah ke Keranjang">
                                                        <i class="fa-solid fa-cart-plus"></i>
                                                    </button>
                                                @elseif(!$isOutOfStock && $hasVariants)
                                                    <button type="button" class="btn-quick-add-cart" onclick="event.stopPropagation(); {!! $onclickStr !!}" title="Pilih Varian">
                                                        <i class="fa-solid fa-list-ul"></i>
                                                    </button>
                                                @endif
                                            </div>
                                            
                                            <div class="card-body p-2 d-flex flex-column text-start bg-white">
                                                <div class="product-title mb-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; white-space: normal; line-height: 1.4; font-size: 0.85rem; height: 2.8em; color: #212529;">{{ $pName }}</div>
                                                
                                                <div class="mt-auto">
                                                    <div class="fw-bold mb-1" style="font-size: 0.95rem; color: {{ $isOutOfStock ? '#aaa' : '#ee4d2d' }};">
                                                        @if($isOutOfStock)
                                                            <span class="text-muted" style="font-size: 0.8rem;">Tidak tersedia</span>
                                                        @elseif($sourceType === 'inventory' && isset($item->variants) && count($item->variants) > 0)
                                                            @php
                                                                $minPrice = $item->variants->min('price');
                                                                $maxPrice = $item->variants->max('price');
                                                            @endphp
                                                            @if($minPrice == $maxPrice)
                                                                Rp{{ number_format($minPrice, 0, ',', '.') }}
                                                            @else
                                                                Rp{{ number_format($minPrice, 0, ',', '.') }} - {{ number_format($maxPrice, 0, ',', '.') }}
                                                            @endif
                                                        @else
                                                            Rp{{ number_format($pPrice, 0, ',', '.') }}
                                                        @endif
                                                    </div>

                                                    @if(!$isOutOfStock && $pOriginalPrice > 0)
                                                        <div class="mb-1 d-flex align-items-center flex-wrap gap-1">
                                                            <span class="badge bg-danger bg-opacity-10 text-danger fw-bold" style="font-size: 0.6rem; padding: 2px 4px;">Hemat {{ round((($pOriginalPrice - $pPrice) / $pOriginalPrice) * 100) }}%</span>
                                                            <small class="text-muted text-decoration-line-through" style="font-size: 0.7rem;">Rp{{ number_format($pOriginalPrice, 0, ',', '.') }}</small>
                                                        </div>
                                                    @endif
                                                    
                                                    <div class="text-muted mt-1 d-flex align-items-center justify-content-between" style="font-size: 0.7rem;">
                                                        <span><i class="fa-solid fa-store text-success me-1"></i> Toko Resmi</span>
                                                        @if($hasVariants && !$isOutOfStock)
                                                            <span class="badge bg-light text-secondary border" style="font-size: 0.6rem; font-weight: 500;"><i class="fa-solid fa-swatchbook me-1"></i>Varian</span>
                                                        @endif
                                                    </div>

                                                    @if($sourceType === 'inventory' && isset($item->marketplace_links) && is_array($item->marketplace_links) && count(array_filter($item->marketplace_links)) > 0)
                                                        <div class="mt-2 d-flex flex-wrap gap-1">
                                                            @foreach([
                                                                'shopee' => ['domain' => 'shopee.co.id', 'label' => 'Shopee'],
                                                                'tokopedia' => ['domain' => 'tokopedia.com', 'label' => 'Tokopedia'],
                                                                'lazada' => ['domain' => 'lazada.co.id', 'label' => 'Lazada'],
                                                                'blibli' => ['domain' => 'blibli.com', 'label' => 'Blibli'],
                                                                'tiktok' => ['domain' => 'tiktok.com', 'label' => 'TikTok Shop']
                                                            ] as $key => $m)
                                                                @if(!empty($item->marketplace_links[$key]))
                                                                    <a href="{{ $item->marketplace_links[$key] }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none" onclick="event.stopPropagation()">
                                                                        <span class="badge d-inline-flex align-items-center gap-1 shadow-sm hover-lift" style="background: white; color: #333; border: 1px solid #dee2e6; font-size: 0.6rem; padding: 4px 6px; font-weight: 500; border-radius: 12px;">
                                                                            <img src="https://www.google.com/s2/favicons?domain={{ $m['domain'] }}&sz=32" alt="{{ $m['label'] }}" style="width: 14px; height: 14px; object-fit: contain;">
                                                                            {{ $m['label'] }}
                                                                        </span>
                                                                    </a>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Empty Search State --}}
                            <div id="product-empty-state" style="display:none;" class="text-center py-5 w-100">
                                <div style="font-size: 3rem; margin-bottom: 12px;">🔍</div>
                                <h6 class="fw-bold text-dark mb-1">Produk tidak ditemukan</h6>
                                <p class="text-muted small mb-3">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
                                <button class="btn btn-sm btn-outline-primary rounded-pill px-4" onclick="resetProductFilter()">Tampilkan Semua Produk</button>
                            </div>
                        </div>
                    </div>

                @elseif($block['type'] === 'profile_header')
                    <div class="py-5{{ $visibilityClass }}" style="background-color: {{ $block['data']['bgColor'] ?? 'transparent' }}; color: {{ $block['data']['textColor'] ?? '#000' }};" data-aos="fade-up">
                        <div class="section-content text-center">
                            @if(!empty($block['data']['image']))
                                <img src="{{ $block['data']['image'] }}" class="rounded-circle shadow-sm border mb-4" style="width: {{ $block['data']['imageSize'] ?? 100 }}px; height: {{ $block['data']['imageSize'] ?? 100 }}px; object-fit: cover;" alt="Profile">
                            @endif
                            <h2 class="fw-bold mb-1">{{ $block['data']['name'] }}</h2>
                            <p class="opacity-75 lead mb-0">{{ $block['data']['title'] }}</p>
                        </div>
                    </div>

                @endif
            @endforeach
        @endif

        <div class="text-center py-5 bg-light">
            <small class="text-muted">Powered by <a href="https://aiwhat.in" class="text-decoration-none fw-bold text-primary">AiWhat.in</a></small>
        </div>

    </div>

    @if($lp->floating_wa)
        @php
            $waNum = $lp->floating_wa_number;
            if(empty($waNum) && $lp->device) $waNum = $lp->device->phone;
            $waMsg = urlencode($lp->floating_wa_text ?? 'Halo admin...');
        @endphp
        <a href="https://wa.me/{{ $waNum }}?text={{ $waMsg }}" class="floating-wa shadow-lg" target="_blank">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form Handler
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    const btn = form.querySelector('button[type="submit"]');
                    const orig = btn.innerHTML;
                    btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
                    const formData = new FormData(form);
                    const data = {}; formData.forEach((v, k) => data[k] = v);

                    // Capture UTM
                    const urlParams = new URLSearchParams(window.location.search);
                    const utm = {
                        utm_source: urlParams.get('utm_source'),
                        utm_medium: urlParams.get('utm_medium'),
                        utm_campaign: urlParams.get('utm_campaign'),
                        source: urlParams.get('source')
                    };

                    try {
                        const res = await fetch(window.location.pathname + '/submit', {
                            method: 'POST',
                            headers: { 
                                'Content-Type': 'application/json', 
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}' 
                            },
                            body: JSON.stringify({ form_data: data, ...utm })
                        });
                        const result = await res.json();
                        
                        if(result.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: result.message,
                                confirmButtonColor: 'var(--primary-color)'
                            }).then(() => {
                                @if(!empty($lp->redirect_url))
                                    window.location.href = "{{ $lp->redirect_url }}";
                                @else
                                    form.reset();
                                @endif
                            });
                        } else {
                            Swal.fire({ icon: 'error', title: 'Oops...', text: result.message });
                        }
                    } catch (e) { 
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Terjadi kesalahan sistem.' });
                    } 
                    finally { btn.disabled = false; btn.innerHTML = orig; }
                });
            });

            // Countdown Logic
            document.querySelectorAll('.countdown-timer').forEach(timer => {
                const endTimeStr = timer.dataset.endtime;
                let endTime;
                if(endTimeStr) endTime = new Date(endTimeStr).getTime();
                else endTime = new Date().getTime() + (24 * 60 * 60 * 1000); // Default 24h

                setInterval(() => {
                    const now = new Date().getTime();
                    const diff = endTime - now;
                    if(diff < 0) return;
                    
                    const daysElement = timer.querySelector('.days');
                    if (daysElement) {
                        daysElement.innerText = String(Math.floor(diff / (1000 * 60 * 60 * 24))).padStart(2, '0');
                    }
                    
                    timer.querySelector('.hours').innerText = String(Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))).padStart(2, '0');
                    timer.querySelector('.minutes').innerText = String(Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
                    timer.querySelector('.seconds').innerText = String(Math.floor((diff % (1000 * 60)) / 1000)).padStart(2, '0');
                }, 1000);
            });
        });
    </script>
    @if($lp->design['animations'] ?? false)
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });
    </script>
    @endif
    
    <!-- Social Proof Logic -->
    @if($lp->design['socialProof'] ?? false)
    <script>
        const spData = [
            { name: "Budi Santoso", city: "Jakarta", action: "baru saja membeli" },
            { name: "Siti Aminah", city: "Surabaya", action: "mengambil promo hari ini" },
            { name: "Andi Wijaya", city: "Bandung", action: "berhasil mendaftar" },
            { name: "Rina Kartika", city: "Medan", action: "baru saja memesan" },
            { name: "Dewi Lestari", city: "Semarang", action: "sedang bertanya via WA" },
            { name: "Fajar Pratama", city: "Makassar", action: "checkout via WhatsApp" }
        ];

        function showSocialProof() {
            const bubble = document.createElement('div');
            bubble.id = 'social-proof-bubble';
            bubble.innerHTML = `
                <div class="sp-icon"><i class="fa-solid fa-shopping-bag"></i></div>
                <div class="sp-text">
                    <b id="sp-title"></b>
                    <span id="sp-desc"></span>
                    <span class="sp-time"><i class="fa-solid fa-clock me-1"></i> baru saja</span>
                </div>
            `;
            document.body.appendChild(bubble);

            function updateAndShow() {
                const item = spData[Math.floor(Math.random() * spData.length)];
                document.getElementById('sp-title').innerText = item.name + " (" + item.city + ")";
                document.getElementById('sp-desc').innerText = item.action;
                
                bubble.classList.add('show');
                setTimeout(() => {
                    bubble.classList.remove('show');
                }, 5000);
            }

            setInterval(updateAndShow, 12000);
            setTimeout(updateAndShow, 3000);
        }
        showSocialProof();
    </script>
    @endif

    <!-- Exit Intent Popup Logic -->
    @if($lp->design['exitIntent']['enable'] ?? false)
    <script>
        let exitPopupShown = false;
        document.addEventListener('mouseleave', function(e) {
            if (e.clientY < 0 && !exitPopupShown) {
                exitPopupShown = true;
                Swal.fire({
                    title: '{{ $lp->design['exitIntent']['title'] }}',
                    text: '{{ $lp->design['exitIntent']['message'] }}',
                    imageUrl: '{{ $lp->design['exitIntent']['image'] }}',
                    imageWidth: 400,
                    imageAlt: 'Special Offer',
                    confirmButtonText: '{{ $lp->design['exitIntent']['buttonText'] }}',
                    confirmButtonColor: '{{ $lp->design['primaryColor'] }}',
                    showCloseButton: true,
                    backdrop: `rgba(0,0,123,0.4)`
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Scroll to form or specific section
                        const formSection = document.getElementById('form-section');
                        if (formSection) formSection.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            }
        });
    </script>
    @endif
    {!! $lp->footer_scripts !!}

    <!-- TOKO PINTAR CART SYSTEM (GLASSMORPHISM UI) -->
    @php
        // Priority 1: Nomor WA yang diatur manual via tombol "Nomor WA" di dashboard (rotator_numbers)
        $shopWaNum = '';
        if ($lp->enable_lead_rotator && !empty($lp->rotator_numbers)) {
            $rotatorNums = is_array($lp->rotator_numbers) ? $lp->rotator_numbers : json_decode($lp->rotator_numbers, true);
            if (!empty($rotatorNums[0])) {
                $shopWaNum = $rotatorNums[0];
            }
        }
        // Priority 2: floating_wa_number dari pengaturan Landing Page
        if (empty($shopWaNum)) {
            $shopWaNum = $lp->floating_wa_number;
        }
        // Priority 3: Nomor dari perangkat WA yang terhubung (Device)
        if (empty($shopWaNum) && $lp->device) {
            $shopWaNum = $lp->device->phone;
        }
        $shopWaNum = preg_replace('/[^0-9]/', '', $shopWaNum ?? '');
    @endphp

    <style>
        /* Hide scrollbar on category pills container */
        #category-pills::-webkit-scrollbar {
            display: none;
        }

        /* Premium Category Pills Override */
        #category-pills .btn-category-filter {
            transition: all 0.2s ease-in-out;
            border: 1px solid #e5e7eb !important;
            background-color: #f3f4f6 !important;
            color: #4b5563 !important;
        }
        #category-pills .btn-category-filter:hover {
            background-color: #e5e7eb !important;
            color: #1f2937 !important;
            border-color: #d1d5db !important;
        }
        #category-pills .btn-category-filter.active {
            background-color: {{ $lp->design['primaryColor'] ?? '#3b82f6' }} !important;
            border-color: {{ $lp->design['primaryColor'] ?? '#3b82f6' }} !important;
            color: white !important;
            box-shadow: 0 4px 10px rgba(59, 130, 246, 0.2);
        }

        /* Quick Add to Cart Button on Product Image */
        .btn-quick-add-cart {
            position: absolute;
            bottom: 8px;
            right: 8px;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ee4d2d, #ff6633);
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            box-shadow: 0 4px 12px rgba(238, 77, 45, 0.4);
            opacity: 0;
            transform: translateY(6px) scale(0.9);
            transition: opacity 0.25s ease, transform 0.25s ease, background 0.2s ease;
            cursor: pointer;
            z-index: 10;
        }
        .product-card:hover .btn-quick-add-cart {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        .btn-quick-add-cart:hover {
            background: linear-gradient(135deg, #d43f1e, #ee4d2d);
            transform: scale(1.1) !important;
        }

        /* Out-of-stock product */
        .product-out-of-stock .product-image-wrapper {
            filter: grayscale(80%) opacity(0.8);
        }

        /* Product Card Image Hover Zoom */
        .product-card .product-image-wrapper img {
            transition: transform 0.3s ease-in-out;
        }
        .product-card:hover .product-image-wrapper img {
            transform: scale(1.05);
        }

        /* Cart Floating Button */
        #cart-floating-btn {
            position: fixed;
            bottom: 90px; /* Above floating WA */
            right: 20px;
            background: linear-gradient(135deg, {{ $lp->design['primaryColor'] ?? '#3b82f6' }}, #1e3a8a);
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: none; /* Hidden by default */
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            cursor: pointer;
            z-index: 1040;
            transition: all 0.3s ease;
        }
        #cart-floating-btn:hover {
            transform: translateY(-5px) scale(1.05);
        }
        #cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: white;
            font-size: 12px;
            font-weight: bold;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            border: 2px solid white;
        }

        /* Glassmorphism Offcanvas */
        .cart-offcanvas {
            background: rgba(255, 255, 255, 0.85) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-left: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: -10px 0 30px rgba(0,0,0,0.1);
        }
        .cart-item {
            background: white;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
            border: 1px solid rgba(0,0,0,0.06);
        }
        .cart-item-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 12px;
            border: 1px solid #f1f5f9;
        }
        .cart-item-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            line-height: 1.3;
            margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            white-space: normal;
        }
        .cart-item-price {
            color: #ee4d2d;
            font-weight: 700;
            font-size: 0.95rem;
        }
        .cart-qty-wrapper {
            background: #f8fafc;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            display: inline-flex;
            align-items: center;
        }
        .cart-qty-btn {
            background: transparent;
            border: none;
            width: 26px;
            height: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-weight: bold;
            color: #64748b;
            transition: 0.2s;
            font-size: 1rem;
        }
        .cart-qty-btn:hover { color: #0f172a; background: #e2e8f0; border-radius: 4px; }
        .checkout-footer {
            background: rgba(255, 255, 255, 0.98);
            border-top: 2px dashed rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            box-shadow: 0 -4px 15px rgba(0,0,0,0.02);
        }
        .form-icon-wrapper {
            position: relative;
        }
        .form-icon-wrapper i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
        .form-icon-wrapper .form-control {
            padding-left: 36px;
            border-radius: 8px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            transition: all 0.2s;
        }
        .form-icon-wrapper .form-control:focus {
            background-color: #ffffff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15);
        }
    </style>

    <!-- Cart Floating Button -->
    <div id="cart-floating-btn" onclick="toggleCart()">
        <i class="fa-solid fa-shopping-cart fs-4"></i>
        <div id="cart-badge">0</div>
    </div>

    <!-- Cart Offcanvas -->
    <div class="offcanvas offcanvas-end cart-offcanvas" tabindex="-1" id="cartOffcanvas" aria-labelledby="cartOffcanvasLabel">
        <div class="offcanvas-header border-bottom border-light">
            <h5 class="offcanvas-title fw-bold" id="cartOffcanvasLabel">
                <i class="fa-solid fa-shopping-bag text-primary me-2"></i>Keranjang Belanja
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0 d-flex flex-column h-100" style="overflow-y: hidden;">
            <!-- Scrollable content area -->
            <div class="flex-grow-1 overflow-y-auto p-3" id="cart-scroll-area">
                <!-- Cart Items List Container -->
                <div id="cart-items-list"></div>

                <!-- Empty State -->
                <div class="text-center text-muted py-5" id="cart-empty-state">
                    <i class="fa-solid fa-cart-shopping fs-1 mb-3 opacity-25"></i>
                    <p>Keranjang Anda masih kosong.</p>
                    <button class="btn btn-outline-primary btn-sm mt-2" data-bs-dismiss="offcanvas">Mulai Belanja</button>
                </div>

                <!-- Checkout Form Container (only visible when cart has items) -->
                <div id="checkout-form-container" style="display: none;" class="mt-4 border-top pt-4">
                    <h6 class="fw-bold mb-3"><i class="fa-solid fa-truck-fast me-2 text-primary"></i>Informasi Pengiriman</h6>
                    <form id="checkout-form">
                        <!-- Metode Pengiriman Toggle -->
                        <p class="xx-small text-muted mb-2 fw-semibold">Metode Pengambilan:</p>
                        <div class="d-flex gap-2 mb-3" id="delivery-method-toggle">
                            <button type="button" id="btn-kirim" onclick="setDeliveryMethod('kirim')"
                                class="flex-fill btn btn-sm fw-semibold py-2 btn-delivery active-delivery"
                                style="border-radius: 10px; border: 2px solid #3b82f6; background: #eff6ff; color: #1d4ed8;">
                                <i class="fa-solid fa-truck me-1"></i> Kirim
                            </button>
                            <button type="button" id="btn-ambil" onclick="setDeliveryMethod('ambil')"
                                class="flex-fill btn btn-sm fw-semibold py-2 btn-delivery"
                                style="border-radius: 10px; border: 2px solid #e2e8f0; background: #f8fafc; color: #64748b;">
                                <i class="fa-solid fa-store me-1"></i> Ambil Sendiri
                            </button>
                        </div>

                        <!-- Nama Lengkap (selalu tampil) -->
                        <div class="form-icon-wrapper mb-2">
                            <i class="fa-regular fa-user"></i>
                            <input type="text" class="form-control form-control-sm py-2" id="checkout-name" placeholder="Nama Lengkap" required>
                        </div>

                        <!-- Alamat (hanya tampil saat Kirim) -->
                        <div id="address-section">
                            <div class="form-icon-wrapper mb-2">
                                <i class="fa-solid fa-map-location-dot"></i>
                                <input type="text" class="form-control form-control-sm py-2" id="checkout-address" placeholder="Jalan, RT/RW, No. Rumah" required>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <select class="form-select form-select-sm py-2 bg-light text-truncate" id="checkout-province" required>
                                        <option value="">Pilih Provinsi</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <select class="form-select form-select-sm py-2 bg-light text-truncate" id="checkout-city" required disabled>
                                        <option value="">Pilih Kota/Kabupaten</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Static Region: District & Subdistrict -->
                            <div class="row g-2 mb-2" id="district-subdistrict-row">
                                <div class="col-6">
                                    <select class="form-select form-select-sm py-2 bg-light text-truncate" id="checkout-district" required disabled>
                                        <option value="">Pilih Kecamatan</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <select class="form-select form-select-sm py-2 bg-light text-truncate" id="checkout-subdistrict" required disabled>
                                        <option value="">Pilih Kelurahan</option>
                                    </select>
                                </div>
                            </div>

                            <!-- RajaOngkir: Text Inputs for District & Subdistrict -->
                            <div class="row g-2 mb-2" id="ro-district-subdistrict-row" style="display: none;">
                                <div class="col-6">
                                    <input type="text" class="form-control form-control-sm py-2" id="checkout-district-text" placeholder="Kecamatan">
                                </div>
                                <div class="col-6">
                                    <input type="text" class="form-control form-control-sm py-2" id="checkout-subdistrict-text" placeholder="Kelurahan">
                                </div>
                            </div>
                            
                            <!-- RajaOngkir: Courier Selection -->
                            <div id="courier-section" style="display: none;" class="mb-2 p-2 bg-light rounded border">
                                <label class="xx-small fw-semibold text-muted mb-1 d-block">Pilih Kurir & Layanan:</label>
                                <select class="form-select form-select-sm py-2 bg-white text-truncate mb-2" id="checkout-courier" disabled>
                                    <option value="">Pilih Kurir</option>
                                </select>
                                <select class="form-select form-select-sm py-2 bg-white text-truncate" id="checkout-courier-service" style="display: none;">
                                    <option value="">Pilih Layanan</option>
                                </select>
                                <div id="shipping-cost-info" class="mt-2 text-primary fw-bold text-end" style="font-size: 0.85rem; display: none;"></div>
                            </div>
                        </div>

                        <!-- Ambil Sendiri Info -->
                        <div id="pickup-info" style="display:none;" class="alert alert-info py-2 px-3 mb-2" style="border-radius: 10px; font-size: 0.82rem;">
                            <i class="fa-solid fa-circle-info me-1"></i> Anda memilih ambil sendiri. Silakan konfirmasi waktu pengambilan lewat WhatsApp.
                        </div>

                        <div class="form-icon-wrapper mb-3">
                            <i class="fa-regular fa-clipboard"></i>
                            <input type="text" class="form-control form-control-sm py-2" id="checkout-note" placeholder="Catatan Pesanan (Opsional)">
                        </div>

                        <!-- Coupon Code -->
                        <div class="mb-3">
                            <label class="xx-small fw-semibold text-muted mb-1 d-block">Kode Promo / Voucher:</label>
                            <div class="input-group input-group-sm shadow-sm rounded overflow-hidden">
                                <input type="text" id="checkout-coupon-code" class="form-control text-uppercase" placeholder="Masukkan Kode">
                                <button class="btn btn-dark fw-bold px-3" type="button" onclick="applyCoupon()">Gunakan</button>
                            </div>
                            <div id="coupon-message" class="mt-1" style="font-size: 0.75rem; display: none;"></div>
                        </div>

                    </form>
                </div>
            </div>
            
            <!-- Sticky Footer for Total Price & Checkout Button -->
            <div class="offcanvas-footer checkout-footer p-3 border-top bg-white" id="cart-footer-sticky" style="display: none; z-index: 10;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <span class="text-secondary fw-bold" style="font-size: 0.9rem;">Total Pembayaran</span>
                        <small class="text-muted d-block" id="cart-total-items-count" style="font-size: 0.75rem;"></small>
                    </div>
                    <span class="fs-4 fw-bolder" id="cart-total-price" style="color: #ee4d2d;">Rp0</span>
                </div>
                <button type="button" onclick="submitCheckoutForm()" class="btn btn-success w-100 fw-bold py-2 shadow-sm d-flex align-items-center justify-content-center gap-2" style="border-radius: 12px; background-color: #25D366; border-color: #25D366;">
                    <i class="fa-brands fa-whatsapp fs-5"></i> Checkout via WhatsApp
                </button>
            </div>
        </div>
    </div>

    <!-- Variant Selection Modal -->
    <div class="modal fade" id="variantModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(16px);">
                <div class="modal-header border-bottom border-light pb-2 pt-3 px-3">
                    <h6 class="fw-bold mb-0">Pilih Varian</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 text-center">
                    <img id="variant-modal-img" src="" class="img-fluid rounded-3 mb-3 shadow-sm" style="max-height: 120px; object-fit: cover;">
                    <h6 id="variant-modal-title" class="fw-bold mb-3 text-truncate-2" style="font-size: 14px;"></h6>
                    
                    <div class="text-start">
                        <select id="variant-modal-select" class="form-select mb-3 bg-light" onchange="updateVariantPrice()">
                            <!-- Options injected via JS -->
                        </select>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3 text-start bg-light p-2 rounded-3">
                        <div>
                            <small class="text-muted d-block" style="font-size: 11px;">Harga:</small>
                            <span id="variant-modal-price" class="fs-6 fw-bolder text-primary">Rp0</span>
                        </div>
                        <div>
                            <small class="text-muted d-block text-end" style="font-size: 11px;">Stok:</small>
                            <span id="variant-modal-stock" class="badge bg-dark">0</span>
                        </div>
                    </div>
                    
                    <button type="button" id="variant-modal-btn" class="btn btn-primary w-100 py-2 fw-bold rounded-pill shadow-sm" onclick="addToCartFromVariant()">
                        <i class="fa-solid fa-cart-plus me-2"></i>Masukkan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick View Modal -->
    <div class="modal fade" id="quickViewModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-body p-0">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3 z-3 bg-white rounded-circle shadow-sm p-2" data-bs-dismiss="modal" aria-label="Close" style="opacity: 1;"></button>
                    <div class="row g-0">
                        <!-- Left: Image Gallery -->
                        <div class="col-md-5 d-flex flex-column bg-white" style="border-right: 1px solid #f0f0f0;">
                            <div class="ratio ratio-1x1 overflow-hidden" id="quick-view-gallery-container" style="background: #f8f9fa;">
                                <!-- Gallery injected via JS -->
                            </div>
                            <div class="p-3" id="quick-view-thumbnails-container" style="display: none; border-top: 1px solid #f0f0f0;">
                                <div class="d-flex align-items-center gap-2 overflow-x-auto py-1" id="quick-view-thumbnails">
                                    <!-- Thumbnails injected via JS -->
                                </div>
                            </div>
                        </div>
                        <!-- Right: Product Details -->
                        <div class="col-md-7 d-flex flex-column" style="max-height: 80vh; overflow-y: auto;">
                            <div class="p-4 flex-grow-1">
                                <!-- Product Title -->
                                <h5 class="fw-bold mb-3 lh-base pe-4" id="quick-view-title" style="font-size: 1.05rem; color: #212529;"></h5>
                                
                                <!-- Price Section -->
                                <div class="mb-3 p-3 rounded-3" style="background: linear-gradient(135deg, #fff5f5 0%, #fef3ec 100%);">
                                    <div class="d-flex align-items-baseline gap-2 flex-wrap">
                                        <span class="fw-bolder" id="quick-view-price" style="font-size: 1.5rem; color: #ee4d2d;"></span>
                                        <small class="text-muted text-decoration-line-through" id="quick-view-original-price" style="display: none; font-size: 0.85rem;"></small>
                                    </div>
                                    <div id="quick-view-discount-badge" style="display: none;" class="mt-1">
                                        <span class="badge text-white px-2 py-1" style="background: #ee4d2d; font-size: 0.7rem;" id="quick-view-discount-text"></span>
                                    </div>
                                </div>

                                <!-- Description with Read More -->
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fa-solid fa-file-lines me-2" style="font-size: 0.75rem; color: #ee4d2d;"></i>
                                        <span class="fw-bold" style="font-size: 0.85rem; color: #333;">Deskripsi Produk</span>
                                    </div>
                                    <div id="quick-view-desc-wrapper" class="p-3 rounded-3 mb-1" style="position: relative; background: #fafafa; border: 1px solid #e9ecef;">
                                        <div id="quick-view-desc" style="font-size: 0.82rem; line-height: 1.8; color: #555; overflow: hidden; max-height: 4.5em; transition: max-height 0.4s ease; white-space: pre-line;"></div>
                                        <div id="quick-view-desc-fade" style="position: absolute; bottom: 0; left: 0; right: 0; height: 40px; background: linear-gradient(to top, #fafafa 20%, transparent); pointer-events: none;"></div>
                                    </div>
                                    <button type="button" id="quick-view-read-more" class="btn btn-link p-0 text-decoration-none fw-bold" style="font-size: 0.8rem; color: #ee4d2d;" onclick="toggleQvDesc()">
                                        Selengkapnya <i class="fa-solid fa-chevron-down ms-1" style="font-size: 0.6rem;"></i>
                                    </button>
                                </div>

                                <!-- Variant Pills -->
                                <div id="quick-view-variants-container" style="display: none;" class="mb-3 mt-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fa-solid fa-swatchbook me-2" style="font-size: 0.75rem; color: #ee4d2d;"></i>
                                        <span class="fw-bold" style="font-size: 0.85rem; color: #333;">Pilih Varian</span>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2" id="quick-view-variants">
                                        <!-- Variant buttons injected via JS -->
                                    </div>
                                </div>

                                <!-- Marketplace Links -->
                                <div id="quick-view-marketplace" class="px-3 pb-2" style="display:none;">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fa-solid fa-store text-muted me-2" style="font-size: 0.75rem;"></i>
                                        <span class="text-muted fw-semibold" style="font-size: 0.75rem;">Beli juga di:</span>
                                    </div>
                                    <div id="quick-view-marketplace-buttons" class="d-flex flex-wrap gap-2"></div>
                                </div>
                            </div>
                            
                            <!-- Sticky Bottom: Add to Cart & Qty Selector -->
                            <div class="p-3 border-top bg-white">
                                <div class="d-flex align-items-center justify-content-between mb-3 bg-light p-2 rounded-3" style="border: 1px solid #eaeaea;">
                                    <div class="d-flex align-items-center">
                                        <i class="fa-solid fa-boxes-stacked text-muted me-2" style="font-size: 0.8rem;"></i>
                                        <span class="fw-bold text-secondary" style="font-size: 0.82rem;">Jumlah Pembelian</span>
                                    </div>
                                    <div class="d-flex align-items-center border rounded-pill bg-white px-1 py-0.5" style="border-color: #ddd !important; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
                                        <button type="button" class="btn p-0 d-flex align-items-center justify-content-center" onclick="changeQvQty(-1)" style="width: 28px; height: 28px; font-size: 0.95rem; font-weight: bold; color: #555; background: none; border: none; transition: all 0.2s;">
                                            <i class="fa-solid fa-minus" style="font-size: 0.75rem;"></i>
                                        </button>
                                        <input type="number" id="quick-view-qty" class="form-control text-center border-0 p-0 fw-bold" value="1" min="1" readonly style="width: 40px; height: 28px; background: transparent; font-size: 0.9rem; pointer-events: none; color: #212529;">
                                        <button type="button" class="btn p-0 d-flex align-items-center justify-content-center" onclick="changeQvQty(1)" style="width: 28px; height: 28px; font-size: 0.95rem; font-weight: bold; color: #555; background: none; border: none; transition: all 0.2s;">
                                            <i class="fa-solid fa-plus" style="font-size: 0.75rem;"></i>
                                        </button>
                                    </div>
                                </div>
                                <button type="button" class="btn w-100 py-3 fw-bold shadow-sm" id="quick-view-add-btn" onclick="addToCartFromQuickView()" style="border-radius: 12px; font-size: 1rem; background: linear-gradient(135deg, #ee4d2d 0%, #ff6633 100%); color: white; border: none; transition: all 0.2s ease;">
                                    <i class="fa-solid fa-cart-plus me-2"></i> Tambah Keranjang
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const SHOP_WA_NUMBER = "{{ $lp->wa_number ?? '' }}";
        const STORE_URL = "{{ $lp->url }}";
        const SHIPPING_CONFIG = @json($lp->design['shipping'] ?? null);
        const STORE_COUPONS = @json($lp->design['coupons'] ?? []);
        let cart = JSON.parse(localStorage.getItem('aiwhat_cart_{{ $lp->id }}')) || [];
        let currentShippingCost = 0;
        let currentShippingSubsidy = 0;
        let appliedCoupon = null;
        let discountAmount = 0;

        // Live Search & Category Filter
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('live-search-input');
            const catButtons = document.querySelectorAll('.btn-category-filter');
            const items = document.querySelectorAll('.product-item-col');
            
            let currentSearch = '';
            let currentCat = 'all';

            function filterItems() {
                let visibleCount = 0;
                items.forEach(item => {
                    const itemName = item.getAttribute('data-name');
                    const itemCat = item.getAttribute('data-category');
                    
                    const matchSearch = itemName.includes(currentSearch);
                    const matchCat = currentCat === 'all' || itemCat === currentCat;
                    
                    if (matchSearch && matchCat) {
                        item.style.display = '';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });

                // Show/hide empty state
                const emptyState = document.getElementById('product-empty-state');
                if (emptyState) {
                    emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    currentSearch = e.target.value.toLowerCase();
                    filterItems();
                });
            }

            if (catButtons) {
                catButtons.forEach(btn => {
                    btn.addEventListener('click', function() {
                        catButtons.forEach(b => {
                            b.classList.remove('btn-primary', 'active');
                            b.classList.add('btn-outline-primary', 'bg-white');
                        });
                        this.classList.remove('btn-outline-primary', 'bg-white');
                        this.classList.add('btn-primary', 'active');
                        
                        currentCat = this.getAttribute('data-filter');
                        filterItems();
                    });
                });
            }
        });

        // Reset all product filters (used by empty state button)
        function resetProductFilter() {
            const searchInput = document.getElementById('live-search-input');
            if (searchInput) { searchInput.value = ''; }
            document.querySelectorAll('.btn-category-filter').forEach(b => {
                b.classList.remove('btn-primary', 'active');
                b.classList.add('btn-outline-primary', 'bg-white');
            });
            const allBtn = document.querySelector('.btn-category-filter[data-filter="all"]');
            if (allBtn) { allBtn.classList.add('btn-primary', 'active'); allBtn.classList.remove('btn-outline-primary', 'bg-white'); }
            document.querySelectorAll('.product-item-col').forEach(item => { item.style.display = ''; });
            const emptyState = document.getElementById('product-empty-state');
            if (emptyState) emptyState.style.display = 'none';
        }

        // Quick Add to Cart (single product, no variants — called from card button)
        function quickAddToCart(productId, productName, productPrice, productImage) {
            addToCart(productId, productName, parseFloat(productPrice), productImage, 1);
            // Micro pulse animation on cart FAB
            const fab = document.getElementById('cart-floating-btn');
            if (fab) {
                fab.style.transition = 'transform 0.2s, background 0.2s';
                fab.style.transform = 'scale(1.3)';
                fab.style.background = 'linear-gradient(135deg, #22c55e, #16a34a)';
                setTimeout(() => { fab.style.transform = ''; fab.style.background = ''; }, 400);
            }
        }

        // Quick View
        let currentQvProduct = null;
        let currentQvVariants = [];
        let selectedQvVariantIdx = -1;
        let qvDescExpanded = false;

        function toggleQvDesc() {
            let descEl = document.getElementById('quick-view-desc');
            let fadeEl = document.getElementById('quick-view-desc-fade');
            let btnEl = document.getElementById('quick-view-read-more');
            
            if (!qvDescExpanded) {
                descEl.style.maxHeight = descEl.scrollHeight + 'px';
                fadeEl.style.display = 'none';
                btnEl.innerHTML = 'Sembunyikan <i class="fa-solid fa-chevron-up ms-1" style="font-size: 0.6rem;"></i>';
                qvDescExpanded = true;
            } else {
                descEl.style.maxHeight = '4.5em';
                fadeEl.style.display = 'block';
                btnEl.innerHTML = 'Selengkapnya <i class="fa-solid fa-chevron-down ms-1" style="font-size: 0.6rem;"></i>';
                qvDescExpanded = false;
            }
        }

        function openQuickView(id, name, price, originalPrice, galleryJson, desc, variantsJson, marketplaceLinksJson) {
            currentQvProduct = { id, name, price, image: '' };
            selectedQvVariantIdx = -1;
            
            // Reset quantity to 1
            document.getElementById('quick-view-qty').value = 1;
            
            document.getElementById('quick-view-title').innerText = name;
            
            // Price
            let origPriceEl = document.getElementById('quick-view-original-price');
            let discountBadge = document.getElementById('quick-view-discount-badge');
            if (originalPrice > 0) {
                origPriceEl.innerText = 'Rp' + new Intl.NumberFormat('id-ID').format(originalPrice);
                origPriceEl.style.display = 'inline';
                let discPct = Math.round(((originalPrice - price) / originalPrice) * 100);
                if (discPct > 0) {
                    document.getElementById('quick-view-discount-text').innerText = 'HEMAT ' + discPct + '%';
                    discountBadge.style.display = 'block';
                } else {
                    discountBadge.style.display = 'none';
                }
            } else {
                origPriceEl.style.display = 'none';
                discountBadge.style.display = 'none';
            }
            
            // Description with Read More reset
            let descEl = document.getElementById('quick-view-desc');
            let fadeEl = document.getElementById('quick-view-desc-fade');
            let readMoreBtn = document.getElementById('quick-view-read-more');
            descEl.innerText = desc || 'Tidak ada deskripsi.';
            descEl.style.maxHeight = '4.5em';
            fadeEl.style.display = 'block';
            readMoreBtn.innerHTML = 'Selengkapnya <i class="fa-solid fa-chevron-down ms-1" style="font-size: 0.6rem;"></i>';
            readMoreBtn.style.display = 'inline-block';
            qvDescExpanded = false;
            
            // Auto-hide read more if description is short enough (wait for modal fade in)
            setTimeout(() => {
                if (descEl.scrollHeight <= descEl.clientHeight + 2) {
                    readMoreBtn.style.display = 'none';
                    fadeEl.style.display = 'none';
                } else {
                    readMoreBtn.style.display = 'inline-block';
                    fadeEl.style.display = 'block';
                }
            }, 350);
            
            let gallery = [];
            try { gallery = JSON.parse(galleryJson); } catch(e) {}
            if (gallery.length > 0) currentQvProduct.image = gallery[0];
            
            let container = document.getElementById('quick-view-gallery-container');
            let thumbContainer = document.getElementById('quick-view-thumbnails-container');
            let thumbWrapper = document.getElementById('quick-view-thumbnails');

            if (gallery.length > 1) {
                // Build carousel for quick view
                let items = '';
                let thumbHtml = '';
                gallery.forEach((img, idx) => {
                    items += `<div class="carousel-item h-100 ${idx===0?'active':''}">
                                <img src="${img}" class="d-block w-100 h-100 object-fit-cover">
                              </div>`;
                    
                    thumbHtml += `
                        <button type="button" 
                                data-bs-target="#quickViewCarousel" 
                                data-bs-slide-to="${idx}" 
                                class="qv-thumbnail-btn ${idx===0?'active-thumbnail':''}"
                                style="width: 48px; height: 48px; padding: 0; border: 2px solid ${idx===0?'#ee4d2d':'#e0e0e0'}; border-radius: 6px; overflow: hidden; background: #fff; cursor: pointer; transition: all 0.2s ease; opacity: ${idx===0?'1':'0.6'}; flex-shrink: 0;"
                        >
                            <img src="${img}" style="width: 100%; height: 100%; object-fit: cover;">
                        </button>
                    `;
                });
                
                container.innerHTML = `
                    <div id="quickViewCarousel" class="carousel slide h-100" data-bs-ride="false">
                        <div class="carousel-inner h-100">${items}</div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#quickViewCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark p-2 rounded-circle shadow" style="width: 32px; height: 32px;"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#quickViewCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark p-2 rounded-circle shadow" style="width: 32px; height: 32px;"></span>
                        </button>
                    </div>
                `;

                thumbWrapper.innerHTML = thumbHtml;
                thumbContainer.style.display = 'block';

                // Add event listener to update active thumbnail classes on slide
                let carouselEl = document.getElementById('quickViewCarousel');
                if (carouselEl) {
                    carouselEl.addEventListener('slide.bs.carousel', function (e) {
                        let targetIdx = e.to;
                        let thumbs = thumbWrapper.querySelectorAll('.qv-thumbnail-btn');
                        thumbs.forEach((thumb, idx) => {
                            if (idx === targetIdx) {
                                thumb.style.opacity = '1';
                                thumb.style.borderColor = '#ee4d2d';
                                thumb.style.boxShadow = '0 0 4px rgba(238, 77, 45, 0.4)';
                            } else {
                                thumb.style.opacity = '0.6';
                                thumb.style.borderColor = '#e0e0e0';
                                thumb.style.boxShadow = 'none';
                            }
                        });
                    });
                }
            } else {
                let imgUrl = gallery.length === 1 ? gallery[0] : '';
                container.innerHTML = `<img src="${imgUrl}" class="object-fit-cover w-100 h-100">`;
                thumbWrapper.innerHTML = '';
                thumbContainer.style.display = 'none';
            }

            // Handle Variants
            try { currentQvVariants = JSON.parse(variantsJson || '[]'); } catch(e) { currentQvVariants = []; }
            
            let vContainer = document.getElementById('quick-view-variants-container');
            let vWrapper = document.getElementById('quick-view-variants');
            let addBtn = document.getElementById('quick-view-add-btn');
            
            if (currentQvVariants.length > 0) {
                vContainer.style.display = 'block';
                vWrapper.innerHTML = '';
                
                // Dim add btn initially - make it gray
                addBtn.disabled = true;
                addBtn.innerHTML = '<i class="fa-solid fa-hand-pointer me-2"></i> Pilih Varian Dulu';
                addBtn.style.background = '#ccc';
                addBtn.style.cursor = 'not-allowed';
                addBtn.style.boxShadow = 'none';
                document.getElementById('quick-view-price').innerText = 'Rp' + new Intl.NumberFormat('id-ID').format(price);

                currentQvVariants.forEach((v, idx) => {
                    let isOos = v.stock <= 0;
                    let btn = document.createElement('button');
                    btn.type = 'button';
                    if (isOos) {
                        btn.className = 'btn btn-outline-secondary disabled px-3 py-1 rounded-pill';
                        btn.style.fontSize = '0.8rem';
                    } else {
                        btn.className = 'btn fw-bold px-3 py-1 rounded-pill';
                        btn.style.fontSize = '0.8rem';
                        btn.style.border = '2px solid #ee4d2d';
                        btn.style.color = '#ee4d2d';
                        btn.style.background = 'white';
                    }
                    btn.innerText = v.name + (isOos ? ' (Habis)' : '');
                    
                    if (!isOos) {
                        btn.onclick = function() {
                            // Reset other buttons
                            Array.from(vWrapper.children).forEach(b => {
                                if (!b.classList.contains('disabled')) {
                                    b.style.background = 'white';
                                    b.style.color = '#ee4d2d';
                                }
                            });
                            // Activate this button
                            btn.style.background = '#ee4d2d';
                            btn.style.color = 'white';
                            
                            selectedQvVariantIdx = idx;
                            
                            // Reset qty to 1 when changing variant
                            document.getElementById('quick-view-qty').value = 1;
                            
                            // Update Price & Btn
                            document.getElementById('quick-view-price').innerText = 'Rp' + new Intl.NumberFormat('id-ID').format(v.price);
                            addBtn.disabled = false;
                            addBtn.innerHTML = '<i class="fa-solid fa-cart-plus me-2"></i> Tambah Keranjang';
                            addBtn.style.background = 'linear-gradient(135deg, #ee4d2d 0%, #ff6633 100%)';
                            addBtn.style.cursor = 'pointer';
                            addBtn.style.boxShadow = '0 4px 15px rgba(238, 77, 45, 0.3)';
                        };
                    }
                    vWrapper.appendChild(btn);
                });
            } else {
                vContainer.style.display = 'none';
                document.getElementById('quick-view-price').innerText = 'Rp' + new Intl.NumberFormat('id-ID').format(price);
                addBtn.disabled = false;
                addBtn.innerHTML = '<i class="fa-solid fa-cart-plus me-2"></i> Tambah Keranjang';
                addBtn.style.background = 'linear-gradient(135deg, #ee4d2d 0%, #ff6633 100%)';
                addBtn.style.cursor = 'pointer';
                addBtn.style.boxShadow = '0 4px 15px rgba(238, 77, 45, 0.3)';
            }
            
            // --- Marketplace Links ---
            const mktSection = document.getElementById('quick-view-marketplace');
            const mktBtns = document.getElementById('quick-view-marketplace-buttons');
            let mktLinks = {};
            console.log("Marketplace JSON received:", marketplaceLinksJson);
            try { mktLinks = JSON.parse(marketplaceLinksJson || '{}'); } catch(e) { console.error("Error parsing marketplace JSON:", e); }
            console.log("Parsed marketplace links:", mktLinks);
            
            const mktConfig = [
                { key: 'shopee',     label: 'Shopee',      domain: 'shopee.co.id' },
                { key: 'tokopedia',  label: 'Tokopedia',   domain: 'tokopedia.com' },
                { key: 'lazada',     label: 'Lazada',      domain: 'lazada.co.id' },
                { key: 'blibli',     label: 'Blibli',      domain: 'blibli.com' },
                { key: 'tiktok',     label: 'TikTok Shop', domain: 'tiktok.com' },
            ];
            
            let hasMkt = false;
            mktBtns.innerHTML = '';
            mktConfig.forEach(m => {
                if (mktLinks[m.key] && mktLinks[m.key].trim() !== '') {
                    hasMkt = true;
                    let a = document.createElement('a');
                    a.href = mktLinks[m.key];
                    a.target = '_blank';
                    a.rel = 'noopener noreferrer';
                    a.className = 'text-decoration-none';
                    a.innerHTML = `<span class="badge py-2 px-3 d-inline-flex align-items-center gap-2 shadow-sm hover-lift" 
                        style="background: white; color: #333; font-size: 0.75rem; border: 1px solid #dee2e6; border-radius: 20px; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                        onclick="event.stopPropagation()">
                        <img src="https://www.google.com/s2/favicons?domain=${m.domain}&sz=32" alt="${m.label}" style="width: 16px; height: 16px; object-fit: contain;">
                        ${m.label}
                        </span>`;
                    mktBtns.appendChild(a);
                }
            });
            mktSection.style.display = hasMkt ? 'block' : 'none';
            
            new bootstrap.Modal(document.getElementById('quickViewModal')).show();
        }

        function changeQvQty(change) {
            let qtyInput = document.getElementById('quick-view-qty');
            let currentVal = parseInt(qtyInput.value) || 1;
            let newVal = currentVal + change;
            if (newVal < 1) newVal = 1;
            
            // Limit by variant stock if a variant is selected
            if (currentQvVariants.length > 0 && selectedQvVariantIdx !== -1) {
                let maxStock = currentQvVariants[selectedQvVariantIdx].stock || 999;
                if (newVal > maxStock) {
                    newVal = maxStock;
                    Swal.fire({
                        toast: true, position: 'top-end', showConfirmButton: false, timer: 1500,
                        icon: 'warning', title: `Stok terbatas! Maksimal ${maxStock} item.`
                    });
                }
            }
            qtyInput.value = newVal;
        }

        function addToCartFromQuickView() {
            let qtyInput = document.getElementById('quick-view-qty');
            let qty = parseInt(qtyInput.value) || 1;
            
            if (currentQvVariants.length > 0) {
                if (selectedQvVariantIdx === -1) return; // safety check
                let v = currentQvVariants[selectedQvVariantIdx];
                let finalId = currentQvProduct.id + '_var_' + v.id;
                let finalName = currentQvProduct.name + ' - ' + v.name;
                addToCart(finalId, finalName, v.price, currentQvProduct.image, qty);
            } else {
                addToCart(currentQvProduct.id, currentQvProduct.name, currentQvProduct.price, currentQvProduct.image, qty);
            }
            bootstrap.Modal.getInstance(document.getElementById('quickViewModal')).hide();
        }




        function saveCart() {
            localStorage.setItem('aiwhat_cart_{{ $lp->id }}', JSON.stringify(cart));
            renderCart();
        }

        function addToCart(id, name, price, image, qty = 1) {
            qty = parseInt(qty) || 1;
            const existing = cart.find(item => String(item.id) === String(id));
            if (existing) {
                existing.qty += qty;
            } else {
                cart.push({ id: id, name: name, price: price, image: image, qty: qty });
            }
            saveCart();
            
            // Show toast/notification
            Swal.fire({
                toast: true, position: 'top-end', showConfirmButton: false, timer: 1500,
                icon: 'success', title: 'Dimasukkan ke keranjang!'
            });
            
            // Open cart automatically
            toggleCart();
        }

        function updateQty(id, change) {
            const item = cart.find(item => String(item.id) === String(id));
            if (item) {
                item.qty += change;
                if (item.qty <= 0) {
                    cart = cart.filter(i => String(i.id) !== String(id));
                }
                saveCart();
            }
        }

        function removeFromCart(itemId) {
            cart = cart.filter(item => String(item.id) !== String(itemId));
            saveCart();
        }

        function submitCheckoutForm() {
            const form = document.getElementById('checkout-form');
            if (form) {
                if (form.reportValidity()) {
                    form.requestSubmit();
                }
            }
        }

        function applyCoupon() {
            const codeInput = document.getElementById('checkout-coupon-code');
            const msgEl = document.getElementById('coupon-message');
            const code = codeInput.value.trim().toUpperCase();
            
            if (!code) {
                appliedCoupon = null;
                msgEl.style.display = 'none';
                updateGrandTotal();
                return;
            }

            const coupon = STORE_COUPONS.find(c => c.code.toUpperCase() === code);
            if (!coupon) {
                appliedCoupon = null;
                msgEl.innerText = 'Kode promo tidak valid atau tidak ditemukan.';
                msgEl.className = 'mt-1 text-danger fw-bold';
                msgEl.style.display = 'block';
                updateGrandTotal();
                return;
            }

            const totalItemsPrice = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            if (coupon.min_order && totalItemsPrice < coupon.min_order) {
                appliedCoupon = null;
                msgEl.innerText = `Minimal belanja untuk kode ini adalah Rp${new Intl.NumberFormat('id-ID').format(coupon.min_order)}.`;
                msgEl.className = 'mt-1 text-danger fw-bold';
                msgEl.style.display = 'block';
                updateGrandTotal();
                return;
            }

            appliedCoupon = coupon;
            msgEl.innerText = 'Kupon berhasil digunakan!';
            msgEl.className = 'mt-1 text-success fw-bold';
            msgEl.style.display = 'block';
            updateGrandTotal();
        }

        function renderCart() {
            const btn = document.getElementById('cart-floating-btn');
            const badge = document.getElementById('cart-badge');
            const listContainer = document.getElementById('cart-items-list');
            const emptyState = document.getElementById('cart-empty-state');
            const totalEl = document.getElementById('cart-total-price');
            const formContainer = document.getElementById('checkout-form-container');
            const footerSticky = document.getElementById('cart-footer-sticky');
            const totalItemsCountEl = document.getElementById('cart-total-items-count');
            const headerTitleEl = document.getElementById('cartOffcanvasLabel');
            
            // Update Floating Badge
            const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            if (totalQty > 0) {
                btn.style.display = 'flex';
                badge.innerText = totalQty;
            } else {
                btn.style.display = 'none';
            }

            // Render Items
            const itemsHtml = cart.map(item => `
                <div class="cart-item">
                    <img src="${item.image || 'https://via.placeholder.com/60'}" class="cart-item-img" alt="${item.name}">
                    <div class="flex-grow-1 d-flex flex-column justify-content-between" style="min-width: 0;">
                        <div class="cart-item-title" title="${item.name}">${item.name}</div>
                        <div class="d-flex align-items-center justify-content-between mt-auto">
                            <div class="cart-item-price">Rp${new Intl.NumberFormat('id-ID').format(item.price)}</div>
                            <div class="d-flex align-items-center gap-2">
                                <div class="cart-qty-wrapper shadow-sm">
                                    <button type="button" class="cart-qty-btn" onclick="updateQty('${item.id}', -1)">-</button>
                                    <span class="mx-1 small fw-bold" style="color: #334155; min-width: 14px; text-align: center;">${item.qty}</span>
                                    <button type="button" class="cart-qty-btn" onclick="updateQty('${item.id}', 1)">+</button>
                                </div>
                                <button type="button" onclick="removeFromCart('${item.id}')" title="Hapus item" class="text-danger" style="background: none; border: none; padding: 6px; border-radius: 6px; cursor: pointer; font-size: 1rem; transition: background 0.2s;" onmouseover="this.style.background='#fee2e2'" onmouseout="this.style.background='none'">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');

            // Instead of directly setting totalEl, call updateGrandTotal which handles shipping
            updateGrandTotal();

            if (cart.length > 0) {
                if (emptyState) emptyState.style.display = 'none';
                if (listContainer) listContainer.innerHTML = itemsHtml;
                if (formContainer) formContainer.style.display = 'block';
                if (footerSticky) footerSticky.style.display = 'block';
            } else {
                if (emptyState) emptyState.style.display = 'block';
                if (listContainer) listContainer.innerHTML = '';
                if (formContainer) formContainer.style.display = 'none';
                if (footerSticky) footerSticky.style.display = 'none';
            }
        }

        function toggleCart() {
            const myOffcanvas = document.getElementById('cartOffcanvas');
            const bsOffcanvas = bootstrap.Offcanvas.getInstance(myOffcanvas) || new bootstrap.Offcanvas(myOffcanvas);
            bsOffcanvas.show();
        }

        // Handle Checkout Form
        document.getElementById('checkout-form').addEventListener('submit', function(e) {
            e.preventDefault();
            if(cart.length === 0) return alert('Keranjang kosong!');
            if(!SHOP_WA_NUMBER) return alert('Nomor WA admin toko belum dikonfigurasi!');

            const name = document.getElementById('checkout-name').value;
            const address = document.getElementById('checkout-address').value;
            const provEl = document.getElementById('checkout-province');
            const cityEl = document.getElementById('checkout-city');
            
            const prov = provEl && provEl.selectedIndex > 0 ? provEl.options[provEl.selectedIndex].dataset.name : '';
            const city = cityEl && cityEl.selectedIndex > 0 ? cityEl.options[cityEl.selectedIndex].dataset.name : '';
            
            let dist = '';
            let subdist = '';
            
            if (SHIPPING_CONFIG) {
                dist = document.getElementById('checkout-district-text')?.value || '';
                subdist = document.getElementById('checkout-subdistrict-text')?.value || '';
            } else {
                const distEl = document.getElementById('checkout-district');
                const subdistEl = document.getElementById('checkout-subdistrict');
                dist = distEl && distEl.selectedIndex > 0 ? distEl.options[distEl.selectedIndex].dataset.name : '';
                subdist = subdistEl && subdistEl.selectedIndex > 0 ? subdistEl.options[subdistEl.selectedIndex].dataset.name : '';
            }
            
            const noteInput = document.getElementById('checkout-note');
            const note = noteInput ? noteInput.value : '';
            const totalItemsPrice = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            
            let message = `*PESANAN BARU (Toko Pintar)*\n\n`;
            const deliveryMethod = document.getElementById('btn-ambil')?.classList.contains('active-delivery') ? 'ambil' : 'kirim';
            message += `👤 *Nama:* ${name}\n`;
            message += `📦 *Metode:* ${deliveryMethod === 'ambil' ? '🏪 Ambil Sendiri' : '🚚 Dikirim'}\n`;
            
            if (deliveryMethod === 'kirim') {
                message += `🏠 *Alamat:* ${address}\n`;
                if (subdist) message += `   Kel. ${subdist}\n`;
                if (dist) message += `   Kec. ${dist}\n`;
                if (city) message += `   ${city}\n`;
                if (prov) message += `   ${prov}\n`;
                
                if (SHIPPING_CONFIG && currentShippingCost > 0) {
                    const courierSelect = document.getElementById('checkout-courier');
                    const serviceSelect = document.getElementById('checkout-courier-service');
                    const courierName = courierSelect.options[courierSelect.selectedIndex].text;
                    const serviceName = serviceSelect.options[serviceSelect.selectedIndex].text;
                    message += `\n🚚 *Kurir:* ${courierName} (${serviceName})\n`;
                }
            }
            
            if (note.trim() !== '') {
                message += `📝 *Catatan:* ${note}\n`;
            }
            message += `\n━━━━━━━━━━━━━━━━\n`;
            message += `*Detail Pesanan:*\n`;
            
            cart.forEach((item, index) => {
                message += `${index+1}. ${item.name}\n`;
                message += `   ${item.qty} x Rp${new Intl.NumberFormat('id-ID').format(item.price)} = Rp${new Intl.NumberFormat('id-ID').format(item.qty * item.price)}\n`;
            });
            
            message += `\n💰 *Total Harga Produk: Rp${new Intl.NumberFormat('id-ID').format(totalItemsPrice)}*`;
            
            let grandTotal = totalItemsPrice;
            
            if (appliedCoupon && discountAmount > 0) {
                message += `\n🏷️ *Diskon Kupon (${appliedCoupon.code}): -Rp${new Intl.NumberFormat('id-ID').format(discountAmount)}*`;
                grandTotal -= discountAmount;
            }

            if (deliveryMethod === 'kirim' && SHIPPING_CONFIG && currentShippingCost > 0) {
                message += `\n📦 *Ongkos Kirim: Rp${new Intl.NumberFormat('id-ID').format(currentShippingCost)}*`;
                grandTotal += currentShippingCost;
                
                if (currentShippingSubsidy > 0) {
                    message += `\n🎁 *Subsidi Ongkir: -Rp${new Intl.NumberFormat('id-ID').format(currentShippingSubsidy)}*`;
                    grandTotal -= currentShippingSubsidy;
                }
                
                message += `\n\n💵 *GRAND TOTAL: Rp${new Intl.NumberFormat('id-ID').format(grandTotal)}*`;
                message += `\n\n_Silakan infokan rekening pembayaran kepada saya._`;
            } else {
                message += `\n\n💵 *GRAND TOTAL: Rp${new Intl.NumberFormat('id-ID').format(grandTotal)}*`;
                message += `\n\n_Silakan infokan ongkos kirim dan rekening pembayaran kepada saya._`;
            }

            const waLink = `https://wa.me/${SHOP_WA_NUMBER}?text=${encodeURIComponent(message)}`;
            window.open(waLink, '_blank');
            
            // Clear cart after redirect
            cart = [];
            saveCart();
            document.getElementById('checkout-form').reset();
            const bsOffcanvas = bootstrap.Offcanvas.getInstance(document.getElementById('cartOffcanvas'));
            bsOffcanvas.hide();
        });

        // Delivery Method Toggle
        function setDeliveryMethod(method) {
            const addressSection = document.getElementById('address-section');
            const pickupInfo = document.getElementById('pickup-info');
            const btnKirim = document.getElementById('btn-kirim');
            const btnAmbil = document.getElementById('btn-ambil');
            const addressInputs = addressSection ? addressSection.querySelectorAll('input, select') : [];

            if (method === 'kirim') {
                // Show address, require fields
                addressSection.style.display = 'block';
                pickupInfo.style.display = 'none';
                addressInputs.forEach(el => {
                    if (el.id === 'checkout-address' || el.id === 'checkout-province') {
                        el.required = true;
                    }
                });
                // Style buttons
                btnKirim.style.border = '2px solid #3b82f6';
                btnKirim.style.background = '#eff6ff';
                btnKirim.style.color = '#1d4ed8';
                btnKirim.classList.add('active-delivery');
                btnAmbil.style.border = '2px solid #e2e8f0';
                btnAmbil.style.background = '#f8fafc';
                btnAmbil.style.color = '#64748b';
                btnAmbil.classList.remove('active-delivery');
            } else {
                // Hide address, remove required
                addressSection.style.display = 'none';
                pickupInfo.style.display = 'block';
                addressInputs.forEach(el => { el.required = false; });
                // Style buttons
                btnAmbil.style.border = '2px solid #10b981';
                btnAmbil.style.background = '#ecfdf5';
                btnAmbil.style.color = '#065f46';
                btnAmbil.classList.add('active-delivery');
                btnKirim.style.border = '2px solid #e2e8f0';
                btnKirim.style.background = '#f8fafc';
                btnKirim.style.color = '#64748b';
                btnKirim.classList.remove('active-delivery');
            }
        }

        // Load Provinces
        function loadProvinces() {
            if (SHIPPING_CONFIG && SHIPPING_CONFIG.rajaongkir_api_key) {
                // Hide static dropdowns, show text inputs for dist/subdist
                document.getElementById('district-subdistrict-row').style.display = 'none';
                document.getElementById('ro-district-subdistrict-row').style.display = 'flex';
                document.getElementById('checkout-district').removeAttribute('required');
                document.getElementById('checkout-subdistrict').removeAttribute('required');
                
                // Show Courier Section
                document.getElementById('courier-section').style.display = 'block';
                
                const courierSelect = document.getElementById('checkout-courier');
                SHIPPING_CONFIG.couriers.forEach(c => {
                    const opt = document.createElement('option');
                    opt.value = c;
                    opt.text = c.toUpperCase();
                    courierSelect.add(opt);
                });
                
                // Fetch RajaOngkir Provinces
                fetch(`/shop/${STORE_URL}/rajaongkir/provinces`)
                    .then(r => r.json())
                    .then(data => {
                        const select = document.getElementById('checkout-province');
                        if (data.meta && data.meta.code === 200 && data.data) {
                            data.data.forEach(item => {
                                const option = document.createElement('option');
                                option.value = item.id;
                                option.text = item.name;
                                option.dataset.name = item.name;
                                select.add(option);
                            });
                        }
                    }).catch(e => console.error('Error loading RO provinces:', e));
                    
            } else {
                fetch('/api/v1/regions/provinces')
                    .then(r => r.json())
                    .then(data => {
                        const select = document.getElementById('checkout-province');
                        if (data.status === 'success' && data.data) {
                            data.data.forEach(item => {
                                const option = document.createElement('option');
                                option.value = item.id;
                                option.text = item.name;
                                option.dataset.name = item.name;
                                select.add(option);
                            });
                        }
                    }).catch(e => console.error('Error loading provinces:', e));
            }
        }

        // Region dropdown dependencies
        document.getElementById('checkout-province').addEventListener('change', function() {
            const citySelect = document.getElementById('checkout-city');
            citySelect.innerHTML = '<option value="">Pilih Kota/Kabupaten</option>';
            citySelect.disabled = true;
            
            if (SHIPPING_CONFIG) {
                // RajaOngkir Cities
                if (this.value) {
                    citySelect.disabled = false;
                    citySelect.innerHTML = '<option value="">Memuat...</option>';
                    fetch(`/shop/${STORE_URL}/rajaongkir/cities?province_id=${this.value}`)
                        .then(r => r.json())
                        .then(data => {
                            citySelect.innerHTML = '<option value="">Pilih Kota/Kabupaten</option>';
                            if (data.meta && data.meta.code === 200 && data.data) {
                                data.data.forEach(item => {
                                    const option = document.createElement('option');
                                    option.value = item.id;
                                    option.text = item.name;
                                    option.dataset.name = item.name;
                                    citySelect.add(option);
                                });
                            }
                        });
                }
                
                // Reset Courier
                document.getElementById('checkout-courier').disabled = true;
                document.getElementById('checkout-courier').value = '';
                document.getElementById('checkout-courier-service').style.display = 'none';
                currentShippingCost = 0;
                updateGrandTotal();
            } else {
                // Static Cities
                const distSelect = document.getElementById('checkout-district');
                const subdistSelect = document.getElementById('checkout-subdistrict');
                distSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
                subdistSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';
                distSelect.disabled = true; subdistSelect.disabled = true;
    
                if (this.value) {
                    citySelect.disabled = false;
                    citySelect.innerHTML = '<option value="">Memuat...</option>';
                    fetch(`/api/v1/regions/cities/${this.value}`)
                        .then(r => r.json())
                        .then(data => {
                            citySelect.innerHTML = '<option value="">Pilih Kota/Kabupaten</option>';
                            if (data.status === 'success' && data.data) {
                                data.data.forEach(item => {
                                    const option = document.createElement('option');
                                    option.value = item.id;
                                    option.text = item.name || item.full_name || item.text;
                                    option.dataset.name = option.text;
                                    citySelect.add(option);
                                });
                            }
                        });
                }
            }
        });

        document.getElementById('checkout-city').addEventListener('change', function() {
            if (SHIPPING_CONFIG) {
                const courierSelect = document.getElementById('checkout-courier');
                if (this.value) {
                    courierSelect.disabled = false;
                } else {
                    courierSelect.disabled = true;
                    courierSelect.value = '';
                }
                document.getElementById('checkout-courier-service').style.display = 'none';
                currentShippingCost = 0;
                updateGrandTotal();
                
            } else {
                const distSelect = document.getElementById('checkout-district');
                const subdistSelect = document.getElementById('checkout-subdistrict');
                distSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
                subdistSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';
                distSelect.disabled = true; subdistSelect.disabled = true;
    
                if (this.value) {
                    distSelect.disabled = false;
                    distSelect.innerHTML = '<option value="">Memuat...</option>';
                    fetch(`/api/v1/regions/districts/${this.value}`)
                        .then(r => r.json())
                        .then(data => {
                            distSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
                            if (data.status === 'success' && data.data) {
                                data.data.forEach(item => {
                                    const option = document.createElement('option');
                                    option.value = item.id;
                                    option.text = item.name;
                                    option.dataset.name = item.name;
                                    distSelect.add(option);
                                });
                            }
                        });
                }
            }
        });

        // Only needed for Static Regions
        if (!SHIPPING_CONFIG) {
            document.getElementById('checkout-district').addEventListener('change', function() {
                const subdistSelect = document.getElementById('checkout-subdistrict');
                subdistSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';
                subdistSelect.disabled = true;
    
                if (this.value) {
                    subdistSelect.disabled = false;
                    subdistSelect.innerHTML = '<option value="">Memuat...</option>';
                    fetch(`/api/v1/regions/villages/${this.value}`)
                        .then(r => r.json())
                        .then(data => {
                            subdistSelect.innerHTML = '<option value="">Pilih Kelurahan</option>';
                            if (data.status === 'success' && data.data) {
                                data.data.forEach(item => {
                                    const option = document.createElement('option');
                                    option.value = item.id;
                                    option.text = item.name;
                                    option.dataset.name = item.name;
                                    subdistSelect.add(option);
                                });
                            }
                        });
                }
            });
        }
        
        // RajaOngkir Logic
        let currentServices = [];
        document.getElementById('checkout-courier').addEventListener('change', async function() {
            if (!this.value) return;
            const cityId = document.getElementById('checkout-city').value;
            if (!cityId) return alert('Pilih kota terlebih dahulu.');
            
            // Assume 1kg per checkout for simplicity, can be updated later if products have weight
            const weight = cart.reduce((sum, item) => sum + (item.qty * 1000), 0) || 1000;
            
            this.disabled = true;
            document.getElementById('shipping-cost-info').style.display = 'block';
            document.getElementById('shipping-cost-info').innerHTML = 'Menghitung ongkir... <i class="fa-solid fa-spinner fa-spin"></i>';
            document.getElementById('checkout-courier-service').style.display = 'none';
            currentShippingCost = 0;
            updateGrandTotal();
            
            try {
                const formData = new FormData();
                formData.append('destination_city_id', cityId);
                formData.append('weight', weight);
                formData.append('courier', this.value);
                
                const res = await fetch(`/shop/${STORE_URL}/shipping-cost`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                });
                const data = await res.json();
                
                this.disabled = false;
                
                if (data.meta && data.meta.code === 200 && data.data) {
                    const services = data.data;
                    if (services.length > 0) {
                        currentServices = services;
                        const srvSelect = document.getElementById('checkout-courier-service');
                        srvSelect.innerHTML = '<option value="">Pilih Layanan</option>';
                        services.forEach((s, idx) => {
                            const opt = document.createElement('option');
                            opt.value = idx;
                            opt.text = `${s.service} - Rp${new Intl.NumberFormat('id-ID').format(s.cost)} (Estimasi ${s.etd})`;
                            srvSelect.add(opt);
                        });
                        srvSelect.style.display = 'block';
                        document.getElementById('shipping-cost-info').style.display = 'none';
                        document.getElementById('checkout-courier-service').setAttribute('required', 'required');
                    } else {
                        document.getElementById('shipping-cost-info').innerText = 'Layanan kurir tidak tersedia untuk rute ini.';
                        document.getElementById('checkout-courier-service').removeAttribute('required');
                    }
                } else {
                    document.getElementById('shipping-cost-info').innerText = 'Gagal menghitung tarif.';
                    document.getElementById('checkout-courier-service').removeAttribute('required');
                }
            } catch (e) {
                console.error(e);
                this.disabled = false;
                document.getElementById('shipping-cost-info').innerText = 'Terjadi kesalahan jaringan.';
            }
        });
        
        document.getElementById('checkout-courier-service').addEventListener('change', function() {
            if (this.value !== "") {
                const selectedService = currentServices[parseInt(this.value)];
                if (selectedService) {
                    currentShippingCost = selectedService.cost;
                    document.getElementById('shipping-cost-info').innerHTML = `Ongkir: <strong>Rp${new Intl.NumberFormat('id-ID').format(currentShippingCost)}</strong>`;
                    document.getElementById('shipping-cost-info').style.display = 'block';
                    updateGrandTotal();
                }
            } else {
                currentShippingCost = 0;
                document.getElementById('shipping-cost-info').style.display = 'none';
                updateGrandTotal();
            }
        });
        
        function updateGrandTotal() {
            const totalItemsPrice = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            
            // Re-validate coupon if cart total drops below min_order
            if (appliedCoupon && appliedCoupon.min_order && totalItemsPrice < appliedCoupon.min_order) {
                appliedCoupon = null;
                const msgEl = document.getElementById('coupon-message');
                msgEl.innerText = `Syarat kupon tidak terpenuhi (Min. Rp${new Intl.NumberFormat('id-ID').format(appliedCoupon?.min_order || 0)})`;
                msgEl.className = 'mt-1 text-danger fw-bold';
            }

            // Calculate Discount
            discountAmount = 0;
            if (appliedCoupon) {
                if (appliedCoupon.type === 'percent') {
                    discountAmount = (totalItemsPrice * appliedCoupon.value) / 100;
                } else {
                    discountAmount = parseFloat(appliedCoupon.value);
                }
            }

            // Calculate Free Shipping Subsidy
            currentShippingSubsidy = 0;
            let subsidyVoided = false;
            
            if (SHIPPING_CONFIG && currentShippingCost > 0) {
                // Check for excluded products
                const excludedIds = SHIPPING_CONFIG.free_shipping_excluded_products || [];
                if (excludedIds.length > 0) {
                    for (const item of cart) {
                        if (excludedIds.includes(parseInt(item.id)) || excludedIds.includes(String(item.id))) {
                            subsidyVoided = true;
                            break;
                        }
                    }
                }

                if (!subsidyVoided) {
                    const minOrder = parseFloat(SHIPPING_CONFIG.free_shipping_min_order) || 0;
                    const subsidy = parseFloat(SHIPPING_CONFIG.free_shipping_subsidy) || 0;
                    
                    if (subsidy > 0 && totalItemsPrice >= minOrder) {
                        currentShippingSubsidy = Math.min(subsidy, currentShippingCost);
                    }
                }
            }

            const grandTotal = totalItemsPrice - discountAmount + currentShippingCost - currentShippingSubsidy;
            
            const totalEl = document.getElementById('cart-total-price');
            if (totalEl) {
                let breakdownHTML = '';
                if (discountAmount > 0) {
                    breakdownHTML += `<small class="text-danger fw-bold d-block" style="font-size: 0.75rem;">Diskon: -Rp${new Intl.NumberFormat('id-ID').format(discountAmount)}</small>`;
                }
                if (currentShippingCost > 0) {
                    breakdownHTML += `<small class="text-muted d-block" style="font-size: 0.75rem;">Ongkir: Rp${new Intl.NumberFormat('id-ID').format(currentShippingCost)}</small>`;
                }
                if (currentShippingSubsidy > 0) {
                    breakdownHTML += `<small class="text-success fw-bold d-block" style="font-size: 0.75rem;">Subsidi Ongkir: -Rp${new Intl.NumberFormat('id-ID').format(currentShippingSubsidy)}</small>`;
                } else if (subsidyVoided && (parseFloat(SHIPPING_CONFIG?.free_shipping_subsidy) || 0) > 0) {
                    breakdownHTML += `<small class="text-danger d-block mt-1" style="font-size: 0.7rem;"><i class="fas fa-info-circle"></i> Subsidi ongkir batal karena ada produk pengecualian</small>`;
                }
                
                if (breakdownHTML !== '') {
                    totalEl.innerHTML = `<div class="text-end">${breakdownHTML}Rp${new Intl.NumberFormat('id-ID').format(grandTotal)}</div>`;
                } else {
                    totalEl.innerText = 'Rp' + new Intl.NumberFormat('id-ID').format(totalItemsPrice);
                }
            }
        }

        // Init Cart on load
        document.addEventListener('DOMContentLoaded', () => {
            renderCart();
            loadProvinces();
        });
    </script>
</body>
</html>
