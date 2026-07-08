<!DOCTYPE html>
<html lang="id" translate="no" class="notranslate">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
    window.addEventListener('error', function(event) {
        fetch('/log-frontend-error', {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')},
            body: JSON.stringify({message: event.message, filename: event.filename, lineno: event.lineno, colno: event.colno, error: event.error ? event.error.stack : null})
        });
    });
    window.addEventListener('unhandledrejection', function(event) {
        fetch('/log-frontend-error', {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')},
            body: JSON.stringify({message: 'Unhandled Promise Rejection', reason: event.reason ? (event.reason.stack || event.reason) : null})
        });
    });
    </script>
    <!-- CACHE DESTROYER: Hapus semua Service Worker yang tersangkut -->
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.getRegistrations().then(function(registrations) {
                let needsReload = false;
                for(let registration of registrations) {
                    registration.unregister();
                    needsReload = true;
                }
                if (needsReload && !sessionStorage.getItem('sw_destroyed')) {
                    sessionStorage.setItem('sw_destroyed', 'true');
                    window.location.reload(true);
                }
            });
        }
        if ('caches' in window) {
            caches.keys().then(function(names) {
                for (let name of names) {
                    caches.delete(name);
                }
            });
        }
        window.addEventListener("error", function(e){ 
            if (e.target && (e.target.tagName === 'SCRIPT' || e.target.tagName === 'LINK')) {
                console.error("Resource Failed:", e.target.src || e.target.href);
            }
        }, true); 
    </script>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <meta name="google" content="notranslate" />
    @if(isset($meta))
        <title inertia>{{ $meta['title'] }}</title>
        <meta property="og:title" content="{{ $meta['title'] }}">
        <meta property="og:description" content="{{ $meta['description'] }}">
        <meta property="og:image" content="{{ $meta['image'] }}">
        <meta property="og:type" content="website">
    @else
        <title inertia>aiwhat.in - Dashboard</title>
    @endif
    
    <link rel="shortcut icon" href="/assets/img/vavicon_ai.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.24.0/dist/tabler-icons.min.css">
    @vite('resources/js/app.js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
    <script src="https://app.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/44.1.0/ckeditor5.css"> --}}
    
    <style>
        /* Midtrans Snap Blur Background Effect */
        #snap-container {
            backdrop-filter: blur(10px) !important;
            -webkit-backdrop-filter: blur(10px) !important;
        }
        
        .snap-backdrop,
        #snap-midtrans {
            backdrop-filter: blur(12px) !important;
            -webkit-backdrop-filter: blur(12px) !important;
            background-color: rgba(0, 0, 0, 0.65) !important;
        }
        
        /* Blur the main content when Midtrans is active */
        body.snap-active .page-wrapper,
        body.snap-active .header,
        body.snap-active .sidebar {
            filter: blur(8px);
            transition: filter 0.3s ease;
        }
        
        @if(request()->segment(1) == 'pos' || request()->segment(1) == 'loyalty')
        body, html {
            background-color: #0f172a !important;
        }
        @endif
    </style>
    
    @routes
    @inertiaHead
    @include('partials.meta-pixel')
</head>

<body class="notranslate">
    @inertia
</body>
</html>
