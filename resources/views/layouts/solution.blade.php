<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/vavicon_ai.png') }}">
    <title>@yield('title') - AiWhat Universe</title>
    <meta name="description" content="@yield('meta_description', __('AiWhat is an integrated digital growth ecosystem that helps businesses automate marketing, increase organic visibility, and build reliable API infrastructure.'))">
    <meta name="keywords" content="@yield('meta_keywords', 'WhatsApp Automation, CRM AI, Social Media Automation, SEO Booster, API Gateway, WA Blast Official, AiWhat')">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title') - AiWhat Universe">
    <meta property="og:description" content="@yield('meta_description', __('AiWhat is an integrated digital growth ecosystem that helps businesses automate marketing, increase organic visibility, and build reliable API infrastructure.'))">
    <meta property="og:image" content="@yield('og_image', asset('images/og-preview.png'))">

    <!-- Canonical Tag -->
    <link rel="canonical" href="{{ url()->current() }}">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter & Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@700;800;900&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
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
                        bgDark1: '#0b0b0b',
                        bgDark2: '#111111',
                        bgDark3: '#1a1a1a',
                        primaryText: '#ffffff',
                        secondaryText: '#94a3b8',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, .font-outfit { font-family: 'Outfit', sans-serif; }
        .text-gradient {
            background: linear-gradient(135deg, #fde047 0%, #fbbf24 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .fade-in { opacity: 0; transform: translateY(20px); transition: all 0.8s ease-out; }
        .fade-in.visible { opacity: 1; transform: translateY(0); }

        /* Highlight text (b tags) color */
        p b, h1 b, h2 b, h3 b, span b, li b {
            color: #fbbf24 !important;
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

        /* Force navbar text to remain white even in light mode, because navbar background is forced dark */
        nav .text-white {
            color: white !important;
        }

        nav a.text-white:hover {
            color: #fbbf24 !important;
        }

        nav button.text-white:hover {
            color: #fbbf24 !important;
        }

        nav i.fa-chevron-down {
            color: #94a3b8 !important;
        }

        /* Sub-menu spans inside dropdowns */
        nav .bg-bgDark2 span {
            color: white !important;
        }
    </style>
    <script>
        // Immediate theme setup to prevent flash
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            if (savedTheme === 'light') {
                document.documentElement.classList.remove('dark');
                document.documentElement.classList.add('light');
            } else {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
</head>
<body class="bg-white text-bgDark1 dark:bg-bgDark2 dark:text-white overflow-x-hidden transition-colors duration-300">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 backdrop-blur-xl border-b border-white/10 shadow-2xl transition-all duration-300" style="background-color: #0b0f1a !important; height: 60px !important;">
        <div class="content-container flex justify-between items-center h-full py-0">
            <!-- Left: Logo & Menu -->
            <div class="flex items-center gap-10 h-full">
                <a href="/universe" class="relative flex items-center shrink-0" style="height: 60px;">
                    <img src="{{ asset('assets/img/new-logo-aiwhat.png') }}" alt="AiWhat Growth Ecosystem" class="w-auto object-contain transition-all duration-300 drop-shadow-[0_10px_20px_rgba(0,0,0,0.5)] drop-shadow-[0_0_15px_rgba(163,230,53,0.3)] hover:scale-110" style="height: 45px; position: absolute; top: 50%; transform: translateY(-50%); z-index: 60; max-width: none;">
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
                        <div class="absolute top-full -left-4 w-64 pt-6 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <div class="bg-bgDark2/95 border border-white/10 rounded-2xl p-3 shadow-2xl backdrop-blur-xl">
                                <a href="{{ url('/whatsapp-automation') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/5 transition">
                                    <i class="fab fa-whatsapp text-green-500"></i>
                                    <span class="text-white text-sm">{{ __('WhatsApp Automation') }}</span>
                                </a>
                                <a href="{{ url('/social-media-automation') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-share-nodes text-blue-500"></i>
                                    <span class="text-white text-sm">{{ __('Social Media Automation') }}</span>
                                </a>
                                <a href="{{ url('/local-seo-booster') }}" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/5 transition">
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
                        <div class="absolute top-full -left-4 w-72 pt-6 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <div class="bg-bgDark2/95 border border-white/10 rounded-2xl p-2 shadow-2xl backdrop-blur-xl">
                                <a href="{{ url('/aiwhat-crm') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-database text-amber-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat CRM') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-social-automator') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-robot text-blue-400"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat Social Automator') }}</span>
                                </a>
                                <a href="{{ url('/ai-cs-automator') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-brain text-amber-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat CS Automator') }}</span>
                                </a>
                                <a href="{{ url('/landing-page-pro') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-layer-group text-pink-400"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat Builder LandingPage') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-local-seo') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-map-location-dot text-amber-600"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat Local Ranking Engine') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-data-prospek') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-compass text-emerald-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat Data Prospek') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-inventory') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-box text-blue-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat Inventory') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-pos') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-cash-register text-purple-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat POS Kasir') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-akuntansi') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-file-invoice-dollar text-emerald-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat Akuntansi') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-absensi') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-fingerprint text-cyan-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat Absensi') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-hrd') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-user-tie text-violet-500"></i>
                                    <span class="text-white text-sm">{{ __('AiWhat HRD') }}</span>
                                </a>
                                <a href="{{ url('/aiwhat-toko-pintar') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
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
                        <div class="absolute top-full -left-4 w-72 pt-6 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                            <div class="bg-bgDark2/95 border border-white/10 rounded-2xl p-2 shadow-2xl backdrop-blur-xl">
                                <a href="{{ url('/otp-service') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-key text-green-400"></i>
                                    <span class="text-white text-sm">{{ __('Layanan Notifikasi OTP') }}</span>
                                </a>
                                <a href="{{ url('/wa-blast-official') }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
                                    <i class="fas fa-bullhorn text-pink-500"></i>
                                    <span class="text-white text-sm">{{ __('Jasa WA Blast Official') }}</span>
                                </a>
                                <a href="{{ '#' }}" class="flex items-center gap-3 p-2 rounded-xl hover:bg-white/5 transition">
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
                <div class="flex items-center bg-white/5 rounded-full border border-white/10 p-1">
                    <button onclick="setLanguage('id')" class="px-3 py-1 rounded-full text-[10px] font-bold transition {{ app()->getLocale() == 'id' ? 'bg-primaryColor text-white' : 'text-white/40 hover:text-white' }}">ID</button>
                    <button onclick="setLanguage('en')" class="px-3 py-1 rounded-full text-[10px] font-bold transition {{ app()->getLocale() == 'en' ? 'bg-primaryColor text-white' : 'text-white/40 hover:text-white' }}">EN</button>
                </div>

                <!-- Theme -->
                <button onclick="toggleTheme()" class="w-9 h-9 flex items-center justify-center bg-white/5 rounded-full border border-white/10 text-white/60 hover:text-white transition">
                    <i id="theme-icon" class="fas fa-moon text-xs"></i>
                </button>

            </div>
        </div>
    </nav>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <footer class="pt-8 pb-4 border-t border-white/10 relative overflow-hidden" style="background-color: #0b0f1a !important;">
        <!-- Force footer text visibility -->
        <style>
            footer, footer a, footer p, footer h4, footer span {
                color: rgba(255, 255, 255, 0.8) !important;
            }
            footer h2, footer h2 span, footer h4 {
                color: #ffffff !important;
            }
            footer a:hover {
                color: #fbbf24 !important;
            }
        </style>
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-primaryColor/5 blur-[120px] rounded-full"></div>
        <div class="content-container relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 mb-8">
                <!-- Brand & Desc -->
                <div class="lg:col-span-1">
                    <img src="{{ asset('assets/img/new-logo-aiwhat.png') }}" alt="AiWhat" class="h-10 w-auto object-contain mb-4">
                    <p class="text-secondaryText text-[11px] leading-relaxed mb-2 text-justify max-w-[240px] relative z-10">
                        {{ __('The most complete AI-based business ecosystem platform to help MSMEs to Enterprises automate marketing, customer service, and business operations in one door.') }}
                    </p>
                    <div class="flex gap-6">
                        <a href="https://www.facebook.com/profile.php?id=61586226917985" target="_blank" class="text-secondaryText hover:text-primaryColor transition-all">
                            <i class="fab fa-facebook-f text-sm"></i>
                        </a>
                        <a href="#" class="text-secondaryText hover:text-primaryColor transition-all">
                            <i class="fab fa-instagram text-sm"></i>
                        </a>
                        <a href="#" class="text-secondaryText hover:text-primaryColor transition-all">
                            <i class="fab fa-linkedin-in text-sm"></i>
                        </a>
                    </div>
                </div>

                <!-- Products -->
                <div class="lg:col-span-2">
                    <h4 class="font-bold mb-3 uppercase text-[9px] tracking-widest text-white/50">{{ __('Products & Software') }}</h4>
                    <div class="grid grid-cols-2 gap-4 sm:gap-8">
                        <div>
                            <h5 class="text-white/40 text-[9px] uppercase font-bold mb-3 tracking-widest">{{ __('Marketing & CS') }}</h5>
                            <ul class="space-y-1">
                                <li><a href="{{ url('/aiwhat-crm') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('AiWhat CRM') }}</a></li>
                                <li><a href="{{ url('/aiwhat-social-automator') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('AiWhat Social Automator') }}</a></li>
                                <li><a href="{{ url('/ai-cs-automator') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('AiWhat CS Automator') }}</a></li>
                                <li><a href="{{ url('/landing-page-pro') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('AiWhat Builder LandingPage') }}</a></li>
                                <li><a href="{{ url('/aiwhat-local-seo') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('AiWhat Local Ranking Engine') }}</a></li>
                                <li><a href="{{ url('/aiwhat-data-prospek') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('AiWhat Data Prospek') }}</a></li>
                                <li><a href="{{ url('/aiwhat-toko-pintar') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('AiWhat Toko Pintar') }}</a></li>
                            </ul>
                        </div>
                        <div>
                            <h5 class="text-white/40 text-[9px] uppercase font-bold mb-3 tracking-widest">{{ __('Operasional & HR') }}</h5>
                            <ul class="space-y-1">
                                <li><a href="{{ url('/aiwhat-inventory') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('AiWhat Inventory') }}</a></li>
                                <li><a href="{{ url('/aiwhat-pos') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('AiWhat POS Kasir') }}</a></li>
                                <li><a href="{{ url('/aiwhat-akuntansi') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('AiWhat Akuntansi') }}</a></li>
                                <li><a href="{{ url('/aiwhat-absensi') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('AiWhat Absensi') }}</a></li>
                                <li><a href="{{ url('/aiwhat-hrd') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('AiWhat HRD') }}</a></li>
                                <li><a href="{{ url('/aiwhat-extension') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('AiWhat Extension') }}</a></li>
                                <li><a href="{{ url('/api-gateway-otp') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('AiWhat API WA Gateway') }}</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Managed Services & Info -->
                <div class="lg:col-span-1">
                    <h4 class="font-bold mb-3 uppercase text-[9px] tracking-widest text-white/50">{{ __('Managed Services & Info') }}</h4>
                    <ul class="space-y-1">
                        <li><a href="{{ url('/otp-service') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('OTP Notification Service') }}</a></li>
                        <li><a href="{{ url('/wa-blast-official') }}" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('Official WA Blast Service') }}</a></li>
                        <li><a href="{{ url('/universe') }}#comparison" class="text-secondaryText hover:text-primaryColor transition text-sm">{{ __('Why Us?') }}</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="lg:col-span-1">
                    <h4 class="font-bold mb-3 uppercase text-[9px] tracking-widest text-white/50">{{ __('Contact Us') }}</h4>
                    <ul class="space-y-1">
                        <li class="flex items-center gap-3 text-secondaryText text-sm">
                            <i class="fas fa-envelope text-primaryColor"></i> support@aiwhat.in
                        </li>
                        <li class="flex items-center gap-3 text-secondaryText text-sm">
                            <i class="fas fa-phone text-primaryColor"></i> +62 811-2663-637
                        </li>
                        <li class="flex items-center gap-3 text-secondaryText text-sm leading-relaxed">
                            <i class="fas fa-map-marker-alt text-primaryColor"></i> Semarang, Jawa Tengah<br/>Indonesia
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-4 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-secondaryText text-[10px]">
                    &copy; 2023 AiWhat Ecosystem. Seluruh Hak Cipta Dilindungi.
                </p>
                <div class="flex gap-8">
                    <a href="#" class="text-secondaryText hover:text-white transition text-[10px] uppercase tracking-widest">{{ __('Kebijakan Privasi') }}</a>
                    <a href="#" class="text-secondaryText hover:text-white transition text-[10px] uppercase tracking-widest">{{ __('Syarat & Ketentuan') }}</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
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
        function setLanguage(lang) { window.location.href = `/set-locale/${lang}`; }
        
        // Initial setup for non-flash elements
        document.addEventListener('DOMContentLoaded', () => {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            const icon = document.getElementById('theme-icon');
            if (savedTheme === 'light' && icon) {
                icon.classList.replace('fa-moon', 'fa-sun');
            }

            // Fade in Animation Logic
            const observerOptions = { threshold: 0.1 };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
        });
    </script>
</body>
</html>
