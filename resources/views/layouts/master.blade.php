<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/vavicon_ai.png') }}">
    <title>@yield('title', __('AiWhat Business Universe - Dominate the Market with AI Automation'))</title>
    <meta name="description"
        content="@yield('meta_description', __('The most complete AI-based business ecosystem platform to help MSMEs to Enterprises automate marketing, customer service, and business operations in one door.'))">
    <meta name="keywords"
        content="@yield('meta_keywords', 'WhatsApp Automation, CRM AI, Social Media Automation, SEO Booster, API Gateway, WA Blast Official, AiWhat')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', __('AiWhat Business Universe - Dominate the Market with AI Automation'))">
    <meta property="og:description"
        content="@yield('meta_description', __('The most complete AI-based business ecosystem platform to help MSMEs to Enterprises automate marketing, customer service, and business operations in one door.'))">
    <meta property="og:image" content="@yield('og_image', asset('images/og-preview.png'))">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title"
        content="{{ __('AiWhat Business Universe - Dominate the Market with AI Automation') }}">
    <meta property="twitter:description"
        content="{{ __('The most complete AI-based business ecosystem platform to help MSMEs to Enterprises automate marketing, customer service, and business operations in one door.') }}">
    <meta property="twitter:image" content="{{ asset('images/og-preview.png') }}">

    <!-- Canonical Tag -->
    <link rel="canonical" href="{{ url()->current() }}">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/tailcast-custom.css') }}">

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primaryColor: '#fbbf24',
                        secondaryColor: '#f59e0b',
                        goldLight: '#fde047',
                        goldDark: '#d97706',
                        bgDark1: '#0f1014',
                        bgDark2: '#0a0b0e',
                        bgDark3: '#1e1f24',
                        heroText: '#e6e6e6',
                        secondaryText: '#94a3b8',
                    }
                }
            }
        }
    </script>
    <script>
            // Immediate theme setup to prevent flash
            (function () {
                const savedTheme = localStorage.getItem('theme') || 'dark';
                if (savedTheme === 'light') {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.classList.add('light');
                } else {
                    document.documentElement.classList.add('dark');
                }
            })();
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@700;800;900&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }

        h1,
        h2,
        h3,
        .font-outfit {
            font-family: 'Outfit', sans-serif;
        }

        .text-gradient-premium {
            background: linear-gradient(135deg, #fde047 0%, #fbbf24 50%, #d97706 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .dark .text-gradient-premium {
            background: linear-gradient(135deg, #fde047 0%, #fbbf24 50%, #d97706 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .contained-button {
            background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
            color: #0a0b0e;
            border-radius: 9999px;
            font-weight: 800;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 25px -5px rgba(251, 191, 36, 0.5);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(253, 224, 71, 0.3);
        }

        .contained-button:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 20px 40px -10px rgba(251, 191, 36, 0.7);
            background: linear-gradient(135deg, #fde047 0%, #fbbf24 100%);
        }

        .outlined-button {
            background: transparent;
            color: #fbbf24;
            border: 2px solid #fbbf24;
            border-radius: 9999px;
            font-weight: 700;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .dark .outlined-button {
            color: white;
            border-color: rgba(251, 191, 36, 0.5);
        }

        .outlined-button:hover {
            background: rgba(251, 191, 36, 0.08);
            border-color: #fde047;
            transform: translateY(-2px);
        }

        .hero-mesh {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 50% 0%, rgba(251, 191, 36, 0.12) 0%, transparent 50%),
                radial-gradient(circle at 100% 100%, rgba(217, 119, 6, 0.08) 0%, transparent 40%);
            pointer-events: none;
        }

        .card-premium {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 28px;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .light .card-premium {
            background: rgba(255, 255, 255, 0.7);
            border-color: rgba(99, 102, 241, 0.15);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        }

        .card-premium:hover {
            transform: translateY(-8px);
            border-color: rgba(99, 102, 241, 0.4);
            box-shadow: 0 30px 60px -12px rgba(99, 102, 241, 0.25);
        }

        .card-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
            transition: 0.5s;
        }

        .card-premium:hover::before {
            left: 100%;
        }

        .icon-sphere {
            width: 64px;
            height: 64px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 24px;
            transition: all 0.4s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
        }

        .light .icon-sphere {
            background: rgba(99, 102, 241, 0.05);
            border-color: rgba(99, 102, 241, 0.1);
        }

        .card-premium:hover .icon-sphere {
            transform: scale(1.1) rotate(5deg);
            border-color: rgba(255, 255, 255, 0.3);
        }

        /* SPECIFIC SELECTORS TO PREVENT LEAKING */
        .card-premium h3 {
            color: white !important;
        }

        .light .card-premium h3 {
            color: #0f172a !important;
        }

        .card-premium p.text-white {
            color: white !important;
        }

        .light .card-premium p.text-white {
            color: #1e293b !important;
        }

        .card-premium p.text-sm {
            color: #94a3b8 !important;
        }

        .light .card-premium p.text-sm {
            color: #475569 !important;
        }

        /* Navbar text MUST be white as background is always dark */
        nav a,
        nav button,
        nav span {
            color: #cbd5e1 !important;
        }

        nav a:hover,
        nav button:hover,
        nav a:hover span {
            color: white !important;
        }

        nav i.fa-chevron-down {
            color: #94a3b8 !important;
        }

        /* Sub-menu spans inside dropdowns */
        .bg-bgDark2 span {
            color: white !important;
        }

        /* Highlight text (b tags) color */
        p b, h1 b, h2 b, h3 b, span b {
            color: #fbbf24 !important;
        }

        /* Mobile Menu Styles */
        #mobile-menu-overlay.active {
            display: block !important;
            opacity: 1;
        }
        #mobile-menu-drawer.active {
            transform: translateX(0) !important;
        }
        #mobile-menu-drawer::-webkit-scrollbar {
            width: 4px;
        }
        #mobile-menu-drawer::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.1);
            border-radius: 99px;
        }
        .accordion-arrow.open {
            transform: rotate(180deg);
        }
        .accordion-body {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.35s ease;
        }
        .accordion-body.open {
            display: block !important;
            max-height: 600px;
        }

        /* Ensure mobile drawer links override nav styling */
        #mobile-menu-drawer a,
        #mobile-menu-drawer button,
        #mobile-menu-drawer span {
            color: rgba(255,255,255,0.8) !important;
        }
        #mobile-menu-drawer a:hover {
            color: white !important;
        }
        #mobile-menu-drawer .accordion-body a {
            color: rgba(255,255,255,0.6) !important;
        }
        #mobile-menu-drawer .accordion-body a:hover {
            color: white !important;
        }
    </style>

    <!-- Schema.org Markup -->
    @hasSection('schema_markup')
        @yield('schema_markup')
    @else
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@graph": [
            {
              "@type": "Organization",
              "@id": "{{ url('/') }}#organization",
              "name": "AiWhat",
              "url": "{{ url('/') }}",
              "logo": {
                "@type": "ImageObject",
                "url": "{{ asset('assets/img/new-logo-aiwhat.png') }}"
              },
              "description": "{{ __('The most complete AI-based business ecosystem platform to help MSMEs to Enterprises automate marketing, customer service, and business operations in one door.') }}",
              "sameAs": [
                "https://www.facebook.com/profile.php?id=61586226917985"
              ]
            },
            {
              "@type": "WebSite",
              "@id": "{{ url('/') }}#website",
              "url": "{{ url('/') }}",
              "name": "{{ __('AiWhat Business Universe - Dominate the Market with AI Automation') }}",
              "publisher": {
                "@id": "{{ url('/') }}#organization"
              }
            }
          ]
        }
        </script>
    @endif
</head>

<body class="bg-white text-bgDark1 dark:bg-bgDark2 dark:text-white transition-colors duration-300">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 backdrop-blur-xl border-b border-white/10 shadow-2xl transition-all duration-300"
        style="background-color: #0b0f1a !important; height: 60px !important;">
        <div class="content-container flex justify-between items-center h-full py-0">
            <!-- Left: Logo & Menu -->
            <div class="flex items-center gap-10 h-full">
                <a href="/" class="relative flex items-center shrink-0" style="height: 60px;">
                    <img loading="lazy" src="{{ asset('assets/img/new-logo-aiwhat.png') }}" alt="AiWhat Growth Ecosystem"
                        class="w-auto object-contain transition-all duration-300 drop-shadow-[0_10px_20px_rgba(0,0,0,0.5)] drop-shadow-[0_0_15px_rgba(163,230,53,0.3)] hover:scale-110"
                        style="height: 45px; position: absolute; top: 50%; transform: translateY(-50%); z-index: 60; max-width: none;">
                </a>

                <!-- Spacer for the overlapping logo -->
                <div class="w-32 md:w-44"></div>

                <div class="hidden lg:flex items-center gap-8 text-[15px] font-bold tracking-tight h-full">
                    <a href="{{ route('landingpage.index') }}" class="text-white hover:text-primaryColor transition">{{ __('Home') }}</a>

                    <!-- Dropdown Solusi -->
                    <div class="relative group">
                        <button class="text-white hover:text-primaryColor transition flex items-center gap-1">
                            {{ __('Solusi') }} <i class="fas fa-chevron-down text-[10px] opacity-70"></i>
                        </button>
                        <div
                            class="absolute top-full -left-4 w-64 pt-6 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <div
                                class="bg-bgDark2/95 border border-gray-200 dark:border-white/10 rounded-2xl p-3 shadow-2xl backdrop-blur-xl">
                                <a href="{{ url('/whatsapp-automation') }}"
                                    class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/5 transition">
                                    <i class="fab fa-whatsapp text-green-500"></i>
                                    <span class="text-white text-sm">{{ __('WhatsApp Automation') }}</span>
                                </a>
                                <a href="{{ url('/social-media-automation') }}"
                                    class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-share-nodes text-blue-500"></i>
                                    <span class="text-white text-sm">{{ __('Social Media Automation') }}</span>
                                </a>
                                <a href="{{ url('/local-seo-booster') }}"
                                    class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-location-dot text-amber-500"></i>
                                    <span class="text-white text-sm">{{ __('Local SEO Booster') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Produk -->
                    <div class="relative group">
                        <button class="text-white hover:text-primaryColor transition flex items-center gap-1">
                            {{ __('Produk') }} <i class="fas fa-chevron-down text-[10px] opacity-70"></i>
                        </button>
                        <div
                            class="absolute top-full -left-4 w-72 pt-6 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <div
                                class="bg-bgDark2/95 border border-gray-200 dark:border-white/10 rounded-2xl p-2 shadow-2xl backdrop-blur-xl">
                                <a href="{{ url('/aiwhat-crm') }}"
                                    class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-laptop-code text-primaryColor"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat CRM') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-social-automator') }}"
                                    class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-robot text-blue-400"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat Social Automator') }}</span>
                                </a>
                                <a href="{{ url('/ai-cs-automator') }}"
                                    class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-brain text-amber-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat CS Automator') }}</span>
                                </a>
                                <a href="{{ url('/landing-page-pro') }}"
                                    class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-layer-group text-pink-400"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat Builder LandingPage') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-local-seo') }}"
                                    class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-map-location-dot text-amber-600"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat Local Ranking Engine') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-data-prospek') }}"
                                    class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-compass text-emerald-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat Data Prospek') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-inventory') }}"
                                    class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-box text-blue-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat Inventory') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-pos') }}"
                                    class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-cash-register text-purple-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat POS Kasir') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-akuntansi') }}"
                                    class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-file-invoice-dollar text-emerald-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat Akuntansi') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-absensi') }}"
                                    class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-fingerprint text-cyan-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat Absensi') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-hrd') }}"
                                    class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-user-tie text-violet-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat HRD') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-toko-pintar') }}"
                                    class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-shopping-bag text-orange-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat Toko Pintar') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown Jasa -->
                    <div class="relative group">
                        <button class="text-white hover:text-primaryColor transition flex items-center gap-1">
                            {{ __('Jasa') }} <i class="fas fa-chevron-down text-[10px] opacity-70"></i>
                        </button>
                        <div
                            class="absolute top-full -left-4 w-72 pt-6 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <div
                                class="bg-bgDark2/95 border border-gray-200 dark:border-white/10 rounded-2xl p-2 shadow-2xl backdrop-blur-xl">
                                <a href="{{ url('/otp-service') }}"
                                    class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-key text-green-400"></i>
                                    <span class="text-white text-sm">{{ __('Layanan Notifikasi OTP') }}</span>
                                </a>
                                <a href="{{ url('/wa-blast-official') }}"
                                    class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-bullhorn text-pink-500"></i>
                                    <span class="text-white text-sm">{{ __('Jasa WA Blast Official') }}</span>
                                </a>
                                <a href="{{ '#' }}"
                                    class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-graduation-cap text-amber-500"></i>
                                    <span class="text-white text-sm">{{ __('Pelatihan Digital Marketing') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ url('/') }}/#comparison" class="text-white hover:text-primaryColor transition">{{ __('Why Us?') }}</a>

                    <a href="{{ route('blog.index') }}" class="text-white hover:text-primaryColor transition">{{ __('Blog') }}</a>
                </div>
            </div>

            <!-- Right: Actions -->
            <div class="flex items-center gap-4">
                <!-- Language -->
                <div class="flex items-center bg-white/5 rounded-full border border-gray-200 dark:border-white/10 p-1">
                    <button onclick="setLanguage('id')"
                        class="px-3 py-1 rounded-full text-[10px] font-bold transition {{ app()->getLocale() == 'id' ? 'bg-primaryColor text-white' : 'text-white/40 hover:text-white' }}">ID</button>
                    <button onclick="setLanguage('en')"
                        class="px-3 py-1 rounded-full text-[10px] font-bold transition {{ app()->getLocale() == 'en' ? 'bg-primaryColor text-white' : 'text-white/40 hover:text-white' }}">EN</button>
                </div>

                <!-- Theme -->
                <button onclick="toggleTheme()"
                    class="w-9 h-9 flex items-center justify-center bg-white/5 rounded-full border border-gray-200 dark:border-white/10 text-white/60 hover:text-white transition">
                    <i id="theme-icon" class="fas fa-moon text-xs"></i>
                </button>

                <a href="https://aiwhat.in/login"
                    class="hidden sm:block text-sm font-bold text-white/80 hover:text-white transition">Login</a>

                <!-- Mobile Hamburger Button -->
                <button id="mobile-menu-btn" onclick="toggleMobileMenu()" class="lg:hidden w-10 h-10 flex items-center justify-center bg-white/5 rounded-xl border border-gray-200 dark:border-white/10 text-white/70 hover:text-white transition-all">
                    <i id="hamburger-icon" class="fas fa-bars text-lg"></i>
                </button>
            </div>
        </div>
        </div>
    </nav>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu-overlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[998] hidden opacity-0 transition-opacity duration-300" onclick="toggleMobileMenu()"></div>

    <!-- Mobile Menu Drawer -->
    <div id="mobile-menu-drawer" class="fixed top-0 right-0 h-full w-[85%] max-w-[360px] z-[999] translate-x-full transition-transform duration-300 ease-[cubic-bezier(0.4,0,0.2,1)] overflow-y-auto" style="background-color: #0d1120;">
        <!-- Drawer Header -->
        <div class="flex items-center justify-between px-6 py-5 border-b border-white/10">
            <a href="/" class="flex items-center">
                <img loading="lazy" src="{{ asset('assets/img/new-logo-aiwhat.png') }}" alt="AiWhat" class="h-8 w-auto object-contain">
            </a>
            <button onclick="toggleMobileMenu()" class="w-9 h-9 flex items-center justify-center bg-white/5 rounded-xl border border-gray-200 dark:border-white/10 text-white/70 hover:text-white transition">
                <i class="fas fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Drawer Navigation -->
        <div class="px-4 py-6 space-y-1">
            <a href="{{ route('landingpage.index') }}" class="mobile-nav-link block px-4 py-3 rounded-xl text-white/80 font-semibold text-[15px] hover:bg-white/5 transition">
                <i class="fas fa-home mr-3 text-primaryColor w-5 text-center"></i>{{ __('Home') }}
            </a>

            <!-- Solusi Accordion -->
            <div class="mobile-accordion">
                <button onclick="toggleAccordion(this)" class="mobile-nav-link w-full flex items-center justify-between px-4 py-3 rounded-xl text-white/80 font-semibold text-[15px] hover:bg-white/5 transition">
                    <span><i class="fas fa-lightbulb mr-3 text-amber-400 w-5 text-center"></i>{{ __('Solusi') }}</span>
                    <i class="fas fa-chevron-down text-[10px] text-white/40 transition-transform duration-300 accordion-arrow"></i>
                </button>
                <div class="accordion-body hidden pl-6 mt-1 space-y-1">
                    <a href="{{ url('/whatsapp-automation') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fab fa-whatsapp text-green-500 w-5 text-center"></i>{{ __('WhatsApp Automation') }}
                    </a>
                    <a href="{{ url('/social-media-automation') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-share-nodes text-blue-500 w-5 text-center"></i>{{ __('Social Media Automation') }}
                    </a>
                    <a href="{{ url('/local-seo-booster') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-location-dot text-amber-500 w-5 text-center"></i>{{ __('Local SEO Booster') }}
                    </a>
                </div>
            </div>

            <!-- Produk Accordion -->
            <div class="mobile-accordion">
                <button onclick="toggleAccordion(this)" class="mobile-nav-link w-full flex items-center justify-between px-4 py-3 rounded-xl text-white/80 font-semibold text-[15px] hover:bg-white/5 transition">
                    <span><i class="fas fa-cube mr-3 text-blue-400 w-5 text-center"></i>{{ __('Produk') }}</span>
                    <i class="fas fa-chevron-down text-[10px] text-white/40 transition-transform duration-300 accordion-arrow"></i>
                </button>
                <div class="accordion-body hidden pl-6 mt-1 space-y-1">
                    <a href="{{ url('/aiwhat-crm') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-laptop-code text-primaryColor w-5 text-center"></i>{{ __('AiWhat CRM') }}
                    </a>
                    <a href="{{ url('/aiwhat-social-automator') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-robot text-blue-400 w-5 text-center"></i>{{ __('AiWhat Social Automator') }}
                    </a>
                    <a href="{{ url('/ai-cs-automator') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-brain text-amber-500 w-5 text-center"></i>{{ __('AiWhat CS Automator') }}
                    </a>
                    <a href="{{ url('/landing-page-pro') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-layer-group text-pink-400 w-5 text-center"></i>{{ __('AiWhat Builder LandingPage') }}
                    </a>
                    <a href="{{ url('/aiwhat-local-seo') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-map-location-dot text-amber-600 w-5 text-center"></i>{{ __('AiWhat Local Ranking Engine') }}
                    </a>
                    <a href="{{ url('/aiwhat-data-prospek') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-compass text-emerald-500 w-5 text-center"></i>{{ __('AiWhat Data Prospek') }}
                    </a>
                    <a href="{{ url('/aiwhat-inventory') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-box text-blue-500 w-5 text-center"></i>{{ __('AiWhat Inventory') }}
                    </a>
                    <a href="{{ url('/aiwhat-pos') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-cash-register text-purple-500 w-5 text-center"></i>{{ __('AiWhat POS Kasir') }}
                    </a>
                    <a href="{{ url('/aiwhat-akuntansi') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-file-invoice-dollar text-emerald-500 w-5 text-center"></i>{{ __('AiWhat Akuntansi') }}
                    </a>
                    <a href="{{ url('/aiwhat-absensi') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-fingerprint text-cyan-500 w-5 text-center"></i>{{ __('AiWhat Absensi') }}
                    </a>
                    <a href="{{ url('/aiwhat-hrd') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-user-tie text-violet-500 w-5 text-center"></i>{{ __('AiWhat HRD') }}
                    </a>
                    <a href="{{ url('/aiwhat-toko-pintar') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-shopping-bag text-orange-500 w-5 text-center"></i>{{ __('AiWhat Toko Pintar') }}
                    </a>
                </div>
            </div>

            <!-- Jasa Accordion -->
            <div class="mobile-accordion">
                <button onclick="toggleAccordion(this)" class="mobile-nav-link w-full flex items-center justify-between px-4 py-3 rounded-xl text-white/80 font-semibold text-[15px] hover:bg-white/5 transition">
                    <span><i class="fas fa-handshake mr-3 text-green-400 w-5 text-center"></i>{{ __('Jasa') }}</span>
                    <i class="fas fa-chevron-down text-[10px] text-white/40 transition-transform duration-300 accordion-arrow"></i>
                </button>
                <div class="accordion-body hidden pl-6 mt-1 space-y-1">
                    <a href="{{ url('/otp-service') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-key text-green-400 w-5 text-center"></i>{{ __('Layanan Notifikasi OTP') }}
                    </a>
                    <a href="{{ url('/wa-blast-official') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-bullhorn text-pink-500 w-5 text-center"></i>{{ __('Jasa WA Blast Official') }}
                    </a>
                    <a href="{{ '#' }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-white/60 text-sm hover:bg-white/5 hover:text-white transition">
                        <i class="fas fa-graduation-cap text-amber-500 w-5 text-center"></i>{{ __('Pelatihan Digital Marketing') }}
                    </a>
                </div>
            </div>

            <a href="{{ url('/') }}/#comparison" onclick="toggleMobileMenu()" class="mobile-nav-link block px-4 py-3 rounded-xl text-white/80 font-semibold text-[15px] hover:bg-white/5 transition">
                <i class="fas fa-scale-balanced mr-3 text-purple-400 w-5 text-center"></i>{{ __('Why Us?') }}
            </a>

            <a href="{{ route('blog.index') }}" class="mobile-nav-link block px-4 py-3 rounded-xl text-white/80 font-semibold text-[15px] hover:bg-white/5 transition">
                <i class="fas fa-newspaper mr-3 text-orange-400 w-5 text-center"></i>{{ __('Blog') }}
            </a>
        </div>

        <!-- Drawer Footer: Login CTA -->
        <div class="px-6 py-5 border-t border-white/10 mt-auto">
            <a href="https://aiwhat.in/login" class="contained-button w-full h-12 text-sm">
                <i class="fas fa-right-to-bracket mr-2"></i>{{ __('Login / Daftar') }}
            </a>
        </div>
    </div>

    @yield('content')

    <footer style="padding-top: 30px !important; padding-bottom: 20px !important; background-color: #0b0f1a !important;"
        class="border-t border-white/5 relative overflow-hidden text-white">
        <!-- Theme Immunity: Lock Footer to Dark Mode -->
        <style>
            footer, footer a, footer p, footer h4, footer span, footer li {
                color: rgba(255, 255, 255, 0.7) !important;
            }
            footer h2, footer h2 span, footer h4 {
                color: #ffffff !important;
            }
            footer a:hover {
                color: #fbbf24 !important;
            }
        </style>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-primaryColor/10 blur-[120px] rounded-full"></div>
        <div class="content-container relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-2 lg:gap-4 pb-4 border-b border-white/5">
                
                <!-- Brand & Desc -->
                <div class="md:col-span-12 lg:col-span-4">
                    <img loading="lazy" src="{{ asset('assets/img/new-logo-aiwhat.png') }}" alt="AiWhat" class="h-8 w-auto object-contain mb-1">
                    <p class="text-gray-400 text-xs leading-snug mb-2 max-w-sm">
                        {{ __('Platform ekosistem bisnis berbasis AI terlengkap untuk mengotomasi pemasaran, layanan pelanggan, dan operasional dalam satu pintu.') }}
                    </p>
                    <div class="flex gap-2">
                        <a href="https://www.facebook.com/profile.php?id=61586226917985" target="_blank" class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-primaryColor transition-all">
                            <i class="fab fa-facebook-f text-xs"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-primaryColor transition-all">
                            <i class="fab fa-instagram text-xs"></i>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:text-white hover:bg-primaryColor transition-all">
                            <i class="fab fa-linkedin-in text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Products (SEO Links) -->
                <div class="md:col-span-7 lg:col-span-5">
                    <h4 class="font-bold mb-1 uppercase text-[11px] tracking-widest text-white">{{ __('Ekosistem AiWhat') }}</h4>
                    <div class="flex flex-wrap gap-x-3 gap-y-1">
                        <a href="{{ url('/aiwhat-crm') }}" class="text-gray-400 hover:text-primaryColor transition text-[13px]">{{ __('AiWhat CRM') }}</a>
                        <a href="{{ url('/aiwhat-social-automator') }}" class="text-gray-400 hover:text-primaryColor transition text-[13px]">{{ __('Social Automator') }}</a>
                        <a href="{{ url('/ai-cs-automator') }}" class="text-gray-400 hover:text-primaryColor transition text-[13px]">{{ __('CS Automator') }}</a>
                        <a href="{{ url('/landing-page-pro') }}" class="text-gray-400 hover:text-primaryColor transition text-[13px]">{{ __('Builder LandingPage') }}</a>
                        <a href="{{ url('/aiwhat-local-seo') }}" class="text-gray-400 hover:text-primaryColor transition text-[13px]">{{ __('Local Ranking Engine') }}</a>
                        <a href="{{ url('/aiwhat-data-prospek') }}" class="text-gray-400 hover:text-primaryColor transition text-[13px]">{{ __('Data Prospek') }}</a>
                        <a href="{{ url('/aiwhat-toko-pintar') }}" class="text-gray-400 hover:text-primaryColor transition text-[13px]">{{ __('Toko Pintar') }}</a>
                        <a href="{{ url('/aiwhat-inventory') }}" class="text-gray-400 hover:text-primaryColor transition text-[13px]">{{ __('Inventory') }}</a>
                        <a href="{{ url('/aiwhat-pos') }}" class="text-gray-400 hover:text-primaryColor transition text-[13px]">{{ __('POS Kasir') }}</a>
                        <a href="{{ url('/aiwhat-akuntansi') }}" class="text-gray-400 hover:text-primaryColor transition text-[13px]">{{ __('Akuntansi') }}</a>
                        <a href="{{ url('/aiwhat-absensi') }}" class="text-gray-400 hover:text-primaryColor transition text-[13px]">{{ __('Absensi') }}</a>
                        <a href="{{ url('/aiwhat-hrd') }}" class="text-gray-400 hover:text-primaryColor transition text-[13px]">{{ __('HRD') }}</a>
                        <a href="{{ url('/aiwhat-extension') }}" class="text-gray-400 hover:text-primaryColor transition text-[13px]">{{ __('Extension') }}</a>
                        <a href="{{ url('/api-gateway-otp') }}" class="text-gray-400 hover:text-primaryColor transition text-[13px]">{{ __('API WA Gateway') }}</a>
                    </div>
                </div>

                <!-- Contact -->
                <div class="md:col-span-5 lg:col-span-3">
                    <h4 class="font-bold mb-1 uppercase text-[11px] tracking-widest text-white">{{ __('Hubungi Kami') }}</h4>
                    <ul class="space-y-0 text-[13px]">
                        <li class="flex items-center gap-2 text-gray-400">
                            <i class="fas fa-envelope text-primaryColor"></i> support@aiwhat.in
                        </li>
                        <li class="flex items-center gap-2 text-gray-400">
                            <i class="fas fa-phone text-primaryColor"></i> +62 811-2663-637
                        </li>
                        <li class="flex items-start gap-2 text-gray-400 leading-snug mt-1">
                            <i class="fas fa-map-marker-alt text-primaryColor mt-1"></i> Semarang, Jawa Tengah<br />Indonesia
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Footer & Legal Links -->
            <div class="pt-3 flex flex-col md:flex-row justify-between items-center gap-3">
                <p class="text-gray-500 text-[11px]">
                    &copy; 2023 AiWhat Ecosystem. Seluruh Hak Cipta Dilindungi.
                </p>
                <div class="flex flex-wrap justify-center gap-6">
                    <a href="{{ url('/otp-service') }}" class="text-gray-500 hover:text-white transition text-xs">{{ __('Notifikasi OTP') }}</a>
                    <a href="{{ url('/wa-blast-official') }}" class="text-gray-500 hover:text-white transition text-xs">{{ __('Jasa WA Blast') }}</a>
                    <a href="{{ url('/') }}/#comparison" class="text-gray-500 hover:text-white transition text-xs">{{ __('Kenapa Kami?') }}</a>
                    <span class="text-gray-700 hidden md:inline">|</span>
                    <a href="#" class="text-gray-500 hover:text-white transition text-xs">{{ __('Kebijakan Privasi') }}</a>
                    <a href="#" class="text-gray-500 hover:text-white transition text-xs">{{ __('Syarat & Ketentuan') }}</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Theme Toggle Logic
        function toggleTheme() {
            const html = document.documentElement;
            const icon = document.getElementById('theme-icon');

            if (html.classList.contains('dark')) {
                html.classList.remove('dark'); html.classList.add('light');
                icon.classList.remove('fa-moon'); icon.classList.add('fa-sun');
                localStorage.setItem('theme', 'light');
            } else {
                html.classList.remove('light'); html.classList.add('dark');
                icon.classList.remove('fa-sun'); icon.classList.add('fa-moon');
                localStorage.setItem('theme', 'dark');
            }
        }

        // Language Toggle Logic
        function setLanguage(lang) { window.location.href = `/set-locale/${lang}`; }

        // Initial Setup
        document.addEventListener('DOMContentLoaded', () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            const icon = document.getElementById('theme-icon');
            if (savedTheme === 'light' && icon) {
                icon.classList.replace('fa-moon', 'fa-sun');
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
        });

        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const overlay = document.getElementById('mobile-menu-overlay');
            const drawer = document.getElementById('mobile-menu-drawer');
            const icon = document.getElementById('hamburger-icon');
            const isOpen = drawer.classList.contains('active');

            if (isOpen) {
                drawer.classList.remove('active');
                overlay.classList.remove('active');
                icon.classList.remove('fa-xmark');
                icon.classList.add('fa-bars');
                document.body.style.overflow = '';
            } else {
                drawer.classList.add('active');
                overlay.classList.add('active');
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-xmark');
                document.body.style.overflow = 'hidden';
            }
        }

        // Accordion Toggle for mobile sub-menus
        function toggleAccordion(btn) {
            const body = btn.nextElementSibling;
            const arrow = btn.querySelector('.accordion-arrow');
            const isOpen = body.classList.contains('open');

            // Close all other accordions
            document.querySelectorAll('.accordion-body.open').forEach(el => {
                if (el !== body) {
                    el.classList.remove('open');
                    el.previousElementSibling.querySelector('.accordion-arrow').classList.remove('open');
                }
            });

            if (isOpen) {
                body.classList.remove('open');
                arrow.classList.remove('open');
            } else {
                body.classList.add('open');
                arrow.classList.add('open');
            }
        }
    </script>
</body>

</html>