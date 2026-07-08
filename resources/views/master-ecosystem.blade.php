<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/vavicon_ai.png') }}">
    <title>@yield('title', __('AiWhat Ecosystem - Integrated Digital Business Growth Solution'))</title>
    <meta name="description" content="@yield('meta_description', __('AiWhat is an integrated digital growth ecosystem that helps businesses automate marketing, increase organic visibility, and build reliable API infrastructure.'))">
    <meta name="keywords" content="@yield('meta_keywords', 'Ecosystem Business, AI Marketing, SEO Gateway, API WhatsApp Official, Growth Hacking')">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', __('AiWhat Ecosystem - Integrated Digital Business Growth Solution'))">
    <meta property="og:description" content="@yield('meta_description', __('AiWhat is an integrated digital growth ecosystem that helps businesses automate marketing, increase organic visibility, and build reliable API infrastructure.'))">
    <meta property="og:image" content="@yield('og_image', asset('images/og-preview-ecosystem.png'))">

    <!-- Canonical Tag -->
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- Premium Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --dark-bg: #0b0f1a;
            --dark-card: rgba(23, 37, 84, 0.4);
            --text-light: #f1f5f9;
            --accent-green: #10b981;
            --accent-amber: #f59e0b;
            --accent-pink: #ec4899;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--dark-bg);
            color: var(--text-light);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Animated Background */
        .bg-glow {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(59, 130, 246, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(236, 72, 153, 0.05) 0%, transparent 40%);
            z-index: -1;
        }

        /* Glass Navbar */
        .navbar-ecosystem {
            background: rgba(11, 21, 45, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            padding: 8px 0;
            position: fixed; width: 100%; top: 0; z-index: 1000;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        .logo-img {
            height: 55px; width: auto; object-fit: contain;
            filter: drop-shadow(0 0 12px rgba(163,230,53,0.2));
            transition: all 0.3s;
        }
        .logo-img:hover {
            filter: drop-shadow(0 0 20px rgba(163,230,53,0.4));
            transform: scale(1.02);
        }
        .dark .navbar-ecosystem {
            background: rgba(11, 15, 26, 0.85);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        /* Hero: The Problem Solver */
        .hero-section {
            padding: 180px 0 100px;
            text-align: center;
        }

        .hero-title {
            font-size: 4.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 30px;
            background: linear-gradient(135deg, #fff 30%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .problem-tag {
            background: rgba(236, 72, 153, 0.1);
            color: var(--accent-pink);
            padding: 6px 15px;
            border-radius: 100px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            display: inline-block;
        }

        /* Education: Comparison Section */
        .edu-section {
            padding: 100px 0;
            background: rgba(255,255,255,0.02);
        }

        .comp-card {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 24px;
            padding: 40px;
            height: 100%;
            transition: all 0.3s;
        }
        .comp-card.highlight {
            border-color: var(--primary);
            background: rgba(59, 130, 246, 0.05);
            box-shadow: 0 20px 40px -15px rgba(59, 130, 246, 0.2);
        }

        /* The 3 Pillars: Benefit Driven */
        .pillar-card {
            background: var(--dark-card);
            backdrop-filter: blur(12px);
            border-radius: 32px;
            padding: 50px 40px;
            border: 1px solid rgba(255,255,255,0.08);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        .pillar-card::before {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 5px;
            background: var(--accent); opacity: 0.5;
        }
        .pillar-card:hover {
            transform: translateY(-20px) scale(1.02);
            border-color: var(--accent);
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.6);
        }

        .pillar-icon {
            width: 80px; height: 80px; border-radius: 24px;
            display: flex; align-items: center; justify-content: center;
            font-size: 36px; margin-bottom: 35px;
        }

        /* Journey: Steps to Success */
        .step-circle {
            width: 40px; height: 40px; border-radius: 50%;
            background: var(--primary); color: white;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; margin-bottom: 20px;
        }

        .btn-premium {
            border-radius: 100px; padding: 15px 40px;
            font-weight: 800; text-transform: uppercase;
            font-size: 14px; letter-spacing: 1px;
            transition: all 0.3s;
        }
        .btn-blue { background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border: none; }
        .btn-blue:hover { transform: scale(1.05); box-shadow: 0 10px 25px rgba(59, 130, 246, 0.4); }

        .logo-text { font-weight: 800; font-size: 26px; letter-spacing: -1px; }
        .glow-dot { 
            height: 10px; width: 10px; background-color: var(--primary); 
            border-radius: 50%; display: inline-block; margin-left: 6px;
            box-shadow: 0 0 15px var(--primary);
        }

        @media (max-width: 991px) {
            .hero-title { font-size: 3rem; }
        }
    </style>
</head>
<body>
    <div class="bg-glow"></div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-ecosystem" style="background-color: #0b212d !important; border-bottom: 1px solid rgba(255,255,255,0.1) !important;">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-4">
                <a class="navbar-brand p-0 m-0" href="/universe">
                    <img src="{{ asset('assets/img/new-logo-aiwhat.png') }}" alt="AiWhat Growth Ecosystem" class="logo-img">
                </a>
            </div>
            <div class="ms-auto d-flex align-items-center gap-4">
                <!-- Theme -->
                <button onclick="toggleTheme()" class="btn btn-link text-white-50 hover:text-white p-0 text-decoration-none d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: rgba(255,255,255,0.05); border-radius: 50%; border: 1px solid rgba(255,255,255,0.1);">
                    <i id="theme-icon" class="fas fa-moon" style="font-size: 12px;"></i>
                </button>
                <a href="{{ route('landingpage.index') }}" class="text-white hover:text-primaryColor text-decoration-none small fw-bold">{{ __('Home') }}</a>
                <a href="{{ route('blog.index') }}" class="text-white hover:text-primaryColor text-decoration-none small fw-bold">{{ __('Blog') }}</a>
                <a href="https://aiwhat.in/login" class="text-white hover:text-primaryColor text-decoration-none small fw-bold d-none d-sm-inline">{{ __('Member Area') }}</a>
            </div>
        </div>
    </nav>
    
    <script>
        // Inisialisasi tema
        (function() {
            const savedTheme = localStorage.getItem('theme') || 'dark';
            if (savedTheme === 'light') {
                document.documentElement.classList.add('light');
            } else {
                document.documentElement.classList.add('dark');
            }
        })();

        function toggleTheme() {
            const html = document.documentElement;
            const icon = document.getElementById('theme-icon');
            
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                html.classList.add('light');
                localStorage.setItem('theme', 'light');
                icon.classList.remove('fa-sun'); icon.classList.add('fa-moon');
            } else {
                html.classList.remove('light');
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                icon.classList.remove('fa-moon'); icon.classList.add('fa-sun');
            }
            
            // Reload page is sometimes needed for complex CSS if it lacks dynamic light-mode rules
            // window.location.reload();
        }
    </script>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container">
            <div class="problem-tag" data-aos="fade-down">{{ __('Tired of Replying to Chats & Expensive Ads?') }}</div>
            <h1 class="hero-title" data-aos="fade-up" data-aos-delay="100">
                {{ __('Turn WhatsApp Into an') }}<br><span class="text-primary">{{ __('Automatic Money Machine') }}</span>.
            </h1>
            <p class="lead text-secondary mx-auto mb-5" style="max-width: 800px; font-size: 1.25rem;" data-aos="fade-up" data-aos-delay="200">
                {{ __('Stop exhausting manual methods. AiWhat combines Smart Marketing, Automatic SEO, and Official API to build your business empire 24/7 non-stop.') }}
            </p>
            <div class="d-flex justify-content-center gap-3" data-aos="fade-up" data-aos-delay="300">
                <a href="#pillars" class="btn btn-blue btn-premium shadow-lg">{{ __('Learn 3 Pillars of Success') }}</a>
                <a href="https://wa.me/628112663637" class="btn btn-outline-light btn-premium">{{ __('Free Consultation') }}</a>
            </div>
        </div>
    </header>

    <!-- Education: The Gap -->
    <section class="edu-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-extrabold mb-3">{{ __('Why is Your Business Still Hard to Grow?') }}</h2>
                <p class="text-secondary">{{ __('Compare the old way with the smart way with AiWhat.') }}</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6" data-aos="fade-right">
                    <div class="comp-card">
                        <h4 class="fw-bold mb-4 text-danger"><i class="fas fa-times-circle me-2"></i>{{ __('Traditional Way') }}</h4>
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fas fa-arrow-right mt-1 me-3 text-white-50"></i>
                                <span>{{ __('Replying to chats one by one until morning (Exhausting).') }}</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fas fa-arrow-right mt-1 me-3 text-white-50"></i>
                                <span>{{ __('FB/IG Ads are getting more expensive but failing.') }}</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fas fa-arrow-right mt-1 me-3 text-white-50"></i>
                                <span>{{ __('Forgetting to follow-up potential buyers (Lost revenue).') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6" data-aos="fade-left">
                    <div class="comp-card highlight">
                        <h4 class="fw-bold mb-4 text-primary"><i class="fas fa-check-circle me-2"></i>{{ __('AiWhat Solution') }}</h4>
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fas fa-bolt mt-1 me-3 text-primary"></i>
                                <span>{{ __('AI replies to chats intelligently & closes sales automatically.') }}</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fas fa-bolt mt-1 me-3 text-primary"></i>
                                <span>{{ __('SEO & SMM Gateway brings free traffic from Google.') }}</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="fas fa-bolt mt-1 me-3 text-primary"></i>
                                <span>{{ __('Scheduled follow-up system that never forgets.') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3 Pillars Section: Detailed Education -->
    <section class="pillars-container" id="pillars">
        <div class="container">
            <div class="text-center mb-5 pb-3">
                <h2 class="display-6 fw-extrabold mb-3">{{ __('The 3 Pillars of Growth') }}</h2>
                <p class="text-secondary mx-auto" style="max-width: 600px;">{{ __('Three pillars of technology that we specifically designed to make your business dominate the market.') }}</p>
            </div>
            <div class="row g-4">
                <!-- Pillar 1 -->
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="pillar-card" style="--accent: var(--accent-amber)">
                        <div class="pillar-icon bg-warning bg-opacity-10 text-warning"><i class="fab fa-whatsapp"></i></div>
                        <h3 class="fw-bold mb-3">{{ __('1. Smart Marketing') }}</h3>
                        <p class="text-secondary mb-4 small lh-lg">
                            {{ __('Not just a blast. This is an intelligent leads capture system. Integrate into your Landing Page, let visitors scan the QR, and let our AI do its job.') }}
                        </p>
                        <div class="badge bg-warning bg-opacity-10 text-warning py-2 px-3 rounded-pill mb-4 xxxx-small">{{ __('MARKETING DOMINATION') }}</div>
                        <a href="https://aiwhat.in" class="btn btn-outline-warning btn-premium w-100 py-2">{{ __('Learn Details') }}</a>
                    </div>
                </div>

                <!-- Pillar 2 -->
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="pillar-card" style="--accent: var(--accent-green)">
                        <div class="pillar-icon bg-success bg-opacity-10 text-success"><i class="fas fa-seedling"></i></div>
                        <h3 class="fw-bold mb-3">{{ __('2. Traffic Growth') }}</h3>
                        <p class="text-secondary mb-4 small lh-lg">
                            {{ __('Say goodbye to paid ad dependency. Use our SEO & SMM Gateway module to build organic visibility on Google and Social Media.') }}
                        </p>
                        <div class="badge bg-success bg-opacity-10 text-success py-2 px-3 rounded-pill mb-4 xxxx-small">{{ __('ORGANIC VISIBILITY') }}</div>
                        <a href="https://app.aiwhat.in" class="btn btn-outline-success btn-premium w-100 py-2">{{ __('Start Growing') }}</a>
                    </div>
                </div>

                <!-- Pillar 3 -->
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="pillar-card" style="--accent: var(--primary)">
                        <div class="pillar-icon bg-primary bg-opacity-10 text-primary"><i class="fas fa-network-wired"></i></div>
                        <h3 class="fw-bold mb-3">{{ __('3. API Reliability') }}</h3>
                        <p class="text-secondary mb-4 small lh-lg">
                            {{ __('Official WhatsApp API infrastructure for OTP delivery and transaction notifications. Very fast, stable, and specifically designed for Enterprise needs.') }}
                        </p>
                        <div class="badge bg-primary bg-opacity-10 text-primary py-2 px-3 rounded-pill mb-4 xxxx-small">{{ __('INFRASTRUCTURE ENGINE') }}</div>
                        <a href="https://portal.aiwhat.in" class="btn btn-outline-primary btn-premium w-100 py-2">{{ __('View Documentation') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Advanced AI Capabilities Showcase -->
    <section class="py-5" style="background: rgba(59, 130, 246, 0.02);">
        <div class="container">
            <div class="text-center mb-5 pb-4">
                <div class="problem-tag" data-aos="fade-down">{{ __('The Brain Behind AiWhat') }}</div>
                <h2 class="display-6 fw-extrabold mb-3">{{ __('Unlimited Technology') }}</h2>
                <p class="text-secondary mx-auto" style="max-width: 600px;">{{ __('Advanced features designed to provide the most natural and effective interaction experience.') }}</p>
            </div>
            
            <div class="row g-4">
                <!-- Feature 1: Brain-Based AI -->
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="comp-card h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-stat bg-primary bg-opacity-10 text-primary me-3 d-flex align-items-center justify-content-center rounded-3" style="width: 50px; height: 50px; font-size: 20px;">
                                <i class="fas fa-brain"></i>
                            </div>
                            <h5 class="fw-bold mb-0">Brain-Based AI</h5>
                        </div>
                        <p class="small text-secondary lh-base">{{ __('Our AI does not just reply, but "thinks" using your own business database to provide accurate answers.') }}</p>
                    </div>
                </div>

                <!-- Feature 2: Multimedia Interaction -->
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="comp-card h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-stat bg-accent-pink bg-opacity-10 text-accent-pink me-3 d-flex align-items-center justify-content-center rounded-3" style="width: 50px; height: 50px; font-size: 20px; color: var(--accent-pink);">
                                <i class="fas fa-microphone"></i>
                            </div>
                            <h5 class="fw-bold mb-0">Multimedia Bot</h5>
                        </div>
                        <p class="small text-secondary lh-base">{{ __('Capable of responding to Voice Notes, Images, Videos, to Documents for more real and personal customer interaction.') }}</p>
                    </div>
                </div>

                <!-- Feature 3: Human-like Simulation -->
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="300">
                    <div class="comp-card h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-stat bg-accent-green bg-opacity-10 text-accent-green me-3 d-flex align-items-center justify-content-center rounded-3" style="width: 50px; height: 50px; font-size: 20px; color: var(--accent-green);">
                                <i class="fas fa-keyboard"></i>
                            </div>
                            <h5 class="fw-bold mb-0">Human-like Interaction</h5>
                        </div>
                        <p class="small text-secondary lh-base">{{ __('Typing simulation and natural response time delays, making your bot feel like a real human (Not a stiff robot).') }}</p>
                    </div>
                </div>

                <!-- Feature 4: CRM & Follow-up -->
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="400">
                    <div class="comp-card h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-stat bg-accent-amber bg-opacity-10 text-accent-amber me-3 d-flex align-items-center justify-content-center rounded-3" style="width: 50px; height: 50px; font-size: 20px; color: var(--accent-amber);">
                                <i class="fas fa-users-cog"></i>
                            </div>
                            <h5 class="fw-bold mb-0">Smart Follow-up</h5>
                        </div>
                        <p class="small text-secondary lh-base">{{ __('Automatically chase potential customers who haven\'t closed with scheduled and personalized reminder messages.') }}</p>
                    </div>
                </div>

                <!-- Feature 5: Cloud Infrastructure -->
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="500">
                    <div class="comp-card h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-stat bg-info bg-opacity-10 text-info me-3 d-flex align-items-center justify-content-center rounded-3" style="width: 50px; height: 50px; font-size: 20px; color: #0dcaf0;">
                                <i class="fas fa-cloud"></i>
                            </div>
                            <h5 class="fw-bold mb-0">Cloud Based System</h5>
                        </div>
                        <p class="small text-secondary lh-base">{{ __('Running 24 hours nonstop without burdening your device. Business stays running even while you are sleeping or offline.') }}</p>
                    </div>
                </div>

                <!-- Feature 6: Data Source (ADS) -->
                <div class="col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="600">
                    <div class="comp-card h-100">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon-stat bg-secondary bg-opacity-10 text-secondary me-3 d-flex align-items-center justify-content-center rounded-3" style="width: 50px; height: 50px; font-size: 20px;">
                                <i class="fas fa-database"></i>
                            </div>
                            <h5 class="fw-bold mb-0">AI Data Source</h5>
                        </div>
                        <p class="small text-secondary lh-base">{{ __('Use your own product/service database as a source for very accurate and trusted bot answers.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Journey -->
    <section class="edu-section bg-transparent">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-extrabold mb-3">{{ __('3 Steps to Business Freedom') }}</h2>
            </div>
            <div class="row g-4 text-center">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="step-circle mx-auto">1</div>
                    <h5 class="fw-bold">{{ __('Connection & Setup') }}</h5>
                    <p class="text-secondary small">{{ __('Connect your WA number and setup your business data source to our Brain-Based AI.') }}</p>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="step-circle mx-auto">2</div>
                    <h5 class="fw-bold">{{ __('Activate Automation') }}</h5>
                    <p class="text-secondary small">{{ __('Let the SEO system bring visitors and AI greet them automatically 24/7.') }}</p>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="step-circle mx-auto">3</div>
                    <h5 class="fw-bold">{{ __('Scale Up Revenue') }}</h5>
                    <p class="text-secondary small">{{ __('Monitor your business growth from the analytics dashboard and grow to the next level.') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section class="py-5 my-5">
        <div class="container">
            <div class="pillar-card bg-gradient-indigo text-center py-5 border-0" data-aos="zoom-in" style="--accent: var(--primary)">
                <h2 class="fw-extrabold text-white mb-4">{{ __('Ready to Build Your Business Empire?') }}</h2>
                <p class="text-white-50 mb-5 mx-auto" style="max-width: 600px;">{{ __('Don\'t let your competitors move faster with AI automation. Take your first step today.') }}</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="https://wa.me/628112663637" class="btn btn-light btn-premium text-primary">{{ __('Register Now') }}</a>
                    <a href="#pillars" class="btn btn-outline-light btn-premium">{{ __('Watch Demo Video') }}</a>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-ecosystem border-top border-white border-opacity-10 py-4 mt-5" style="background-color: #0b0f1a !important;">
        <!-- Theme Immunity: Lock Footer to Dark Mode -->
        <style>
            footer, footer a, footer p, footer h6, footer i, footer span {
                color: rgba(255, 255, 255, 0.7) !important;
            }
            footer h6, footer .logo-text {
                color: #ffffff !important;
            }
            footer a:hover {
                color: #fbbf24 !important;
            }
        </style>
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <img src="{{ asset('assets/img/new-logo-aiwhat.png') }}" alt="AiWhat" class="mb-1" style="height: 80px; width: auto; object-fit: contain;">
                    <p class="text-secondary text-justify mb-4" style="font-size: 11px; line-height: 1.6; max-width: 280px; margin-top: -15px; position: relative; z-index: 10;">
                        {{ __('AiWhat is an integrated digital growth ecosystem that helps businesses automate marketing, increase organic visibility, and build reliable API infrastructure.') }}
                    </p>
                </div>
                <div class="col-6 col-lg-2 ms-lg-auto">
                    <h6 class="fw-bold text-white mb-4">{{ __('Solutions') }}</h6>
                    <ul class="list-unstyled text-secondary small">
                        <li class="mb-2"><a href="https://aiwhat.in" class="text-secondary text-decoration-none hover-text-white">{{ __('WA Marketing') }}</a></li>
                        <li class="mb-2"><a href="https://app.aiwhat.in" class="text-secondary text-decoration-none hover-text-white">{{ __('SEO & SMM') }}</a></li>
                        <li class="mb-2"><a href="https://portal.aiwhat.in" class="text-secondary text-decoration-none hover-text-white">{{ __('API Gateway') }}</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="fw-bold text-white mb-4">{{ __('Support') }}</h6>
                    <ul class="list-unstyled text-secondary small">
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">{{ __('Help Center') }}</a></li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">{{ __('API Documentation') }}</a></li>
                        <li class="mb-2"><a href="#" class="text-secondary text-decoration-none">{{ __('Contact Us') }}</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-bold text-white mb-4">{{ __('Stay Connected') }}</h6>
                    <div class="d-flex gap-4 mb-4">
                        <a href="https://www.facebook.com/profile.php?id=61586226917985" target="_blank" class="text-secondary hover-text-white transition-all"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-secondary hover-text-white transition-all"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-secondary hover-text-white transition-all"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                    <p class="xxxx-small text-secondary fw-bold text-uppercase tracking-widest">Semarang, Indonesia</p>
                </div>
            </div>
            <div class="connector-line my-5"></div>
            <div class="text-center">
                <p class="text-secondary xxx-small mb-0">{{ __('© 2026 AiWhat Ecosystem. Powered by Advanced AI Technology.') }}</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
    </script>
</body>
</html>
