<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pilih Pintu Pendaftaran - AiWhat Ecosystem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus+Jakarta+Sans', sans-serif; background-color: #05070a; color: #ffffff; }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .glass-card:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: #fbbf24;
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 20px rgba(251, 191, 36, 0.1);
        }
        .primary-gradient {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        }
        .text-gradient {
            background: linear-gradient(135deg, #ffffff 0%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .bg-glow {
            position: fixed;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(251, 191, 36, 0.05) 0%, rgba(0, 0, 0, 0) 70%);
            border-radius: 50%; z-index: -1;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center py-20 p-6 relative overflow-y-auto">
    <!-- Ambient Glows -->
    <div class="bg-glow -top-48 -left-48"></div>
    <div class="bg-glow -bottom-48 -right-48"></div>

    <div class="max-w-6xl w-full">
        <!-- Logo Section -->
        <div class="text-center mb-16">
            <img src="{{ asset('assets/img/new-logo-aiwhat.png') }}" alt="AiWhat" class="h-24 mx-auto mb-6 object-contain">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4 text-gradient tracking-tight">Selamat Datang di Ekosistem AiWhat</h1>
            <p class="text-gray-400 text-lg max-w-2xl mx-auto">Silakan pilih pintu pendaftaran yang sesuai dengan kebutuhan Anda untuk memulai pengalaman terbaik.</p>
        </div>

        <!-- Choice Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Option 1: SaaS Ecosystem -->
            <div class="glass-card rounded-[2rem] p-10 flex flex-col group">
                <div class="w-16 h-16 rounded-2xl bg-amber-500/10 flex items-center justify-center mb-8 group-hover:bg-amber-500/20 transition-colors">
                    <i class="fas fa-rocket text-3xl text-amber-500"></i>
                </div>
                <h2 class="text-3xl font-bold mb-4">AiWhat System</h2>
                <p class="text-amber-500 font-bold mb-6 text-sm uppercase tracking-widest">SaaS & Business Automation</p>
                <div class="space-y-4 mb-10 flex-grow">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-amber-500 mt-1"></i>
                        <span class="text-gray-300 text-sm">Akses CRM & Social Media Automation</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-amber-500 mt-1"></i>
                        <span class="text-gray-300 text-sm">Otomasi Layanan Pelanggan (AI CS)</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-amber-500 mt-1"></i>
                        <span class="text-gray-300 text-sm">Program Income & Referral Partner</span>
                    </div>
                </div>
                <p class="text-gray-500 text-xs italic mb-8 border-l-2 border-amber-500/30 pl-4">Cocok untuk pemilik bisnis yang ingin efisiensi & mencari penghasilan tambahan.</p>
                <a href="https://aiwhat.in/register" class="primary-gradient text-black font-bold py-5 px-8 rounded-2xl text-center hover:opacity-90 transition-all flex items-center justify-center gap-3">
                    Mulai Gunakan Sistem <i class="fas fa-arrow-right text-sm"></i>
                </a>
            </div>

            <!-- Option 2: API Portal -->
            <div class="glass-card rounded-[2rem] p-10 flex flex-col group">
                <div class="w-16 h-16 rounded-2xl bg-blue-500/10 flex items-center justify-center mb-8 group-hover:bg-blue-500/20 transition-colors">
                    <i class="fas fa-code text-3xl text-blue-500"></i>
                </div>
                <h2 class="text-3xl font-bold mb-4">AiWhat Portal</h2>
                <p class="text-blue-500 font-bold mb-6 text-sm uppercase tracking-widest">Infrastructure & Developer API</p>
                <div class="space-y-4 mb-10 flex-grow">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-blue-500 mt-1"></i>
                        <span class="text-gray-300 text-sm">Layanan Notifikasi OTP & SMS Gateway</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-blue-500 mt-1"></i>
                        <span class="text-gray-300 text-sm">Official WhatsApp Blast Service</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <i class="fas fa-check-circle text-blue-500 mt-1"></i>
                        <span class="text-gray-300 text-sm">Infrastruktur API Gateway yang Handal</span>
                    </div>
                </div>
                <p class="text-gray-500 text-xs italic mb-8 border-l-2 border-blue-500/30 pl-4">Cocok untuk pengembang & bisnis yang butuh infrastruktur API sistem.</p>
                <a href="https://portal.aiwhat.in/register" class="bg-white/10 hover:bg-white/20 text-white font-bold py-5 px-8 rounded-2xl text-center transition-all flex items-center justify-center gap-3 border border-white/10">
                    Masuk ke Portal API <i class="fas fa-arrow-right text-sm"></i>
                </a>
            </div>
        </div>

        <!-- Back to Home -->
        <div class="text-center mt-12">
            <a href="/" class="text-gray-500 hover:text-white transition-colors text-sm">
                <i class="fas fa-chevron-left mr-2"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>
