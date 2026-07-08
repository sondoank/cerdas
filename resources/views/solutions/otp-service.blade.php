@extends('layouts.solution')

@section('title', __('Layanan Notifikasi OTP - Infrastruktur API WhatsApp Tercepat'))
@section('meta_description', __('Gunakan infrastruktur API AiWhat untuk mengirimkan kode OTP via WhatsApp secara instan dengan keberhasilan 99.9%. Solusi aman untuk developer dan enterprise.'))
@section('meta_keywords', 'Layanan OTP WhatsApp, API OTP Tercepat, WhatsApp OTP Gateway, Infrastruktur Verifikasi Kode, API WhatsApp Enterprise')

@section('content')
<section class="relative pt-24 pb-24 overflow-hidden">
    <!-- Background Glow -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full max-w-4xl bg-primaryColor/10 blur-[150px] rounded-full pointer-events-none"></div>

    <div class="content-container relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-primaryColor/10 border border-primaryColor/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-gradient">{{ __('Enterprise OTP Infrastructure') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight text-white">
                    {{ __('The Ultimate') }} <br/>
                    <span class="text-gradient">{{ __('OTP Gateway') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Tinggalkan SMS konvensional yang mahal dan lambat. Gunakan infrastruktur API AiWhat untuk mengirimkan kode OTP via WhatsApp dalam hitungan detik dengan tingkat keberhasilan 99.9%.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="#how-to-start" class="contained-button h-14 px-10 text-md">{{ __('Cara Integrasi') }}</a>
                    <a href="#comparison" class="outlined-button h-14 px-10 text-md">{{ __('Lihat Perbandingan') }}</a>
                </div>
                
                <div class="mt-12 flex items-center gap-6 border-t border-white/10 pt-8">
                    <div class="flex -space-x-4">
                        <img class="w-12 h-12 rounded-full border-2 border-bgDark1" src="https://i.pravatar.cc/100?img=33" alt="User">
                        <img class="w-12 h-12 rounded-full border-2 border-bgDark1" src="https://i.pravatar.cc/100?img=47" alt="User">
                        <img class="w-12 h-12 rounded-full border-2 border-bgDark1" src="https://i.pravatar.cc/100?img=12" alt="User">
                        <div class="w-12 h-12 rounded-full border-2 border-bgDark1 bg-bgDark3 flex items-center justify-center text-xs font-bold text-white">+10k</div>
                    </div>
                    <div class="text-sm text-secondaryText">
                        <strong class="text-white">{{ __('10,000+ Developer') }}</strong><br>
                        {{ __('mempercayakan infrastruktur AiWhat.') }}
                    </div>
                </div>
            </div>
            
            <!-- Code Mockup & Visual Block -->
            <div class="relative fade-in delay-200 mt-10 lg:mt-0">
                <!-- Glow Effect -->
                <div class="absolute -inset-1 bg-gradient-to-r from-primaryColor to-secondaryColor rounded-[2rem] blur-xl opacity-30"></div>
                
                <!-- Terminal Code (For Developers) -->
                <div class="relative rounded-[2rem] overflow-hidden border border-white/10 bg-bgDark2 shadow-2xl ml-auto w-full md:w-[90%]">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-white/5 bg-bgDark3">
                        <div class="flex gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500"></div>
                        </div>
                        <div class="text-xs text-secondaryText font-mono">send_otp.php</div>
                    </div>
                    <div class="p-6 overflow-x-auto">
<pre class="font-mono text-sm leading-relaxed">
<span class="text-pink-500">&lt;?php</span>

<span class="text-blue-400">$curl</span> = <span class="text-yellow-200">curl_init</span>();
<span class="text-yellow-200">curl_setopt_array</span>(<span class="text-blue-400">$curl</span>, [
  CURLOPT_URL => <span class="text-green-400">'https://api.aiwhat.in/v1/otp'</span>,
  CURLOPT_POSTFIELDS => <span class="text-yellow-200">json_encode</span>([
    <span class="text-green-400">'phone'</span> => <span class="text-green-400">'628123456789'</span>
  ]),
]);
<span class="text-blue-400">$res</span> = <span class="text-yellow-200">curl_exec</span>(<span class="text-blue-400">$curl</span>);
</pre>
                    </div>
                </div>

                <!-- Floating WhatsApp Notification (For Business Owners) -->
                <div class="absolute -bottom-10 -left-4 md:-left-10 bg-white/10 backdrop-blur-2xl border border-white/20 p-5 rounded-2xl shadow-[0_30px_60px_rgba(0,0,0,0.6)] flex items-start gap-4 z-20 w-[280px] md:w-[320px] transition-transform duration-500 hover:-translate-y-2">
                    <div class="w-12 h-12 bg-[#25D366] rounded-full flex items-center justify-center shrink-0 shadow-lg shadow-green-500/30">
                        <i class="fab fa-whatsapp text-white text-2xl"></i>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-1">
                            <h4 class="text-bgDark1 dark:text-white font-bold text-sm">WhatsApp</h4>
                            <span class="text-xs text-secondaryText">{{ __('Baru saja') }}</span>
                        </div>
                        <p class="text-xs text-bgDark1/80 dark:text-white/90 leading-relaxed">
                            {{ __('Kode Verifikasi AiWhat Anda:') }} <br/>
                            <strong class="text-primaryColor text-xl tracking-[0.2em] block mt-1">849201</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Grid (Bento Style) -->
<section class="py-24 relative z-10 border-t border-white/5">
    <div class="content-container">
        <div class="text-center mb-16 fade-in">
            <h2 class="text-3xl md:text-5xl font-black mb-6 text-white">{{ __('Superior') }} <span class="text-gradient">{{ __('Features') }}</span></h2>
            <p class="text-secondaryText text-lg max-w-2xl mx-auto">{{ __('Dibangun untuk kecepatan, keamanan, dan skalabilitas. API kami siap menangani jutaan request tanpa hambatan.') }}</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="card-premium p-10 fade-in text-center group">
                <div class="w-16 h-16 mx-auto bg-primaryColor/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-primaryColor/20 transition-all">
                    <i class="fas fa-bolt text-primaryColor text-3xl"></i>
                </div>
                <h3 class="font-bold mb-4 text-white text-xl">{{ __('Under 3 Seconds') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">{{ __('Kode OTP sampai ke tangan pelanggan dalam hitungan detik. Tingkatkan rasio konversi pendaftaran aplikasi Anda secara maksimal.') }}</p>
            </div>
            <div class="card-premium p-10 fade-in delay-100 text-center group">
                <div class="w-16 h-16 mx-auto bg-primaryColor/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-primaryColor/20 transition-all">
                    <i class="fas fa-globe text-primaryColor text-3xl"></i>
                </div>
                <h3 class="font-bold mb-4 text-white text-xl">{{ __('Global Coverage') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">{{ __('Kirim OTP ke lebih dari 190+ negara di seluruh dunia tanpa khawatir terblokir. Ekspansi bisnis Anda secara global dengan percaya diri.') }}</p>
            </div>
            <div class="card-premium p-10 fade-in delay-200 text-center group">
                <div class="w-16 h-16 mx-auto bg-primaryColor/10 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-primaryColor/20 transition-all">
                    <i class="fas fa-shield-check text-primaryColor text-3xl"></i>
                </div>
                <h3 class="font-bold mb-4 text-white text-xl">{{ __('Bank-Grade Security') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">{{ __('Enkripsi data end-to-end dengan infrastruktur cloud dedicated. Kami menjamin kode verifikasi Anda 100% aman dari penyadapan.') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Comparison Table -->
<section id="comparison" class="py-24 bg-bgDark2 relative z-10 border-t border-white/5">
    <div class="content-container">
        <div class="text-center mb-16 fade-in">
            <h2 class="text-3xl md:text-5xl font-black mb-6 text-white">{{ __('Why') }} <span class="text-gradient">AiWhat?</span></h2>
            <p class="text-secondaryText text-lg max-w-2xl mx-auto">{{ __('Bandingkan sendiri mengapa infrastruktur kami jauh lebih superior dibanding penyedia SMS OTP konvensional maupun virtual number.') }}</p>
        </div>

        <div class="max-w-5xl mx-auto fade-in">
            <div class="card-premium overflow-hidden">
                <div class="grid grid-cols-3 bg-bgDark3/50 border-b border-black/10 dark:border-white/5 p-6 font-bold text-sm md:text-base">
                    <div class="text-white">{{ __('Fitur / Kriteria') }}</div>
                    <div class="text-center text-secondaryText">{{ __('SMS Biasa / Virtual SIM') }}</div>
                    <div class="text-center text-primaryColor">{{ __('AiWhat API WA Gateway') }}</div>
                </div>
                
                <div class="grid grid-cols-3 border-b border-black/10 dark:border-white/5 p-6 text-sm hover:bg-black/5 dark:hover:bg-white/5 transition-colors items-center">
                    <div class="text-white font-medium">{{ __('Kecepatan Pengiriman') }}</div>
                    <div class="text-center text-secondaryText">{{ __('Bisa delay 1 - 5 menit') }}</div>
                    <div class="text-center font-bold text-white">{!! __('&lt; 3 Detik (Instan)') !!}</div>
                </div>
                <div class="grid grid-cols-3 border-b border-black/10 dark:border-white/5 p-6 text-sm hover:bg-black/5 dark:hover:bg-white/5 transition-colors items-center">
                    <div class="text-white font-medium">{{ __('Tingkat Keterbacaan (Open Rate)') }}</div>
                    <div class="text-center text-secondaryText">{{ __('Rendah (Sering diabaikan)') }}</div>
                    <div class="text-center font-bold text-white">{{ __('99% (WhatsApp selalu dibuka)') }}</div>
                </div>
                <div class="grid grid-cols-3 border-b border-black/10 dark:border-white/5 p-6 text-sm hover:bg-black/5 dark:hover:bg-white/5 transition-colors items-center">
                    <div class="text-white font-medium">{{ __('Biaya per Pesan') }}</div>
                    <div class="text-center text-secondaryText">{{ __('Sangat mahal (Rp 400 - Rp 800)') }}</div>
                    <div class="text-center font-bold text-white">{{ __('Sangat Murah (Hampir Gratis)') }}</div>
                </div>
                <div class="grid grid-cols-3 p-6 text-sm hover:bg-black/5 dark:hover:bg-white/5 transition-colors items-center">
                    <div class="text-white font-medium">{{ __('Branding Perusahaan') }}</div>
                    <div class="text-center text-secondaryText">{{ __('Nomor Random') }}</div>
                    <div class="text-center font-bold text-white">{{ __('Nama Bisnis / Nomor Sendiri') }}</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How to Start / Education Block -->
<section id="how-to-start" class="py-24 relative z-10 border-t border-white/5 bg-bgDark1">
    <div class="content-container">
        <div class="text-center mb-16 fade-in">
            <h2 class="text-3xl md:text-5xl font-black mb-6 text-white">{{ __('Cara Mulai') }} <span class="text-gradient">{{ __('Integrasi') }}</span></h2>
            <p class="text-secondaryText text-lg max-w-2xl mx-auto">{{ __('Tidak perlu meeting, tidak perlu kontrak rumit. Sistem kami 100% self-serve dengan skema harga Pay-as-you-go (bayar yang Anda pakai saja).') }}</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 mb-16 relative">
            <!-- Connecting Line -->
            <div class="hidden md:block absolute top-1/2 left-[15%] right-[15%] h-0.5 bg-gradient-to-r from-primaryColor/0 via-primaryColor/30 to-primaryColor/0 -translate-y-1/2 z-0"></div>
            
            <div class="relative z-10 card-premium p-10 fade-in text-center group bg-bgDark2">
                <div class="w-16 h-16 mx-auto bg-bgDark1 border-2 border-primaryColor rounded-full flex items-center justify-center mb-6 text-primaryColor font-black text-2xl shadow-[0_0_30px_rgba(251,191,36,0.3)]">
                    1
                </div>
                <h3 class="font-bold mb-4 text-white text-xl">{{ __('Daftar Portal Mitra') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">{{ __('Buat akun gratis di portal AiWhat. Proses pendaftaran instan tanpa memerlukan verifikasi kartu kredit.') }}</p>
            </div>
            
            <div class="relative z-10 card-premium p-10 fade-in delay-100 text-center group bg-bgDark2">
                <div class="w-16 h-16 mx-auto bg-bgDark1 border-2 border-primaryColor rounded-full flex items-center justify-center mb-6 text-primaryColor font-black text-2xl shadow-[0_0_30px_rgba(251,191,36,0.3)]">
                    2
                </div>
                <h3 class="font-bold mb-4 text-white text-xl">{{ __('Top-Up Saldo') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">{{ __('Isi saldo akun Anda sesuai kebutuhan pengiriman pesan. Bebas biaya langganan bulanan.') }}</p>
            </div>
            
            <div class="relative z-10 card-premium p-10 fade-in delay-200 text-center group bg-bgDark2">
                <div class="w-16 h-16 mx-auto bg-bgDark1 border-2 border-primaryColor rounded-full flex items-center justify-center mb-6 text-primaryColor font-black text-2xl shadow-[0_0_30px_rgba(251,191,36,0.3)]">
                    3
                </div>
                <h3 class="font-bold mb-4 text-white text-xl">{{ __('Generate API Key') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">{{ __('Salin API Key dari dashboard Anda dan integrasikan kode ke dalam sistem/aplikasi Anda dalam hitungan menit.') }}</p>
            </div>
        </div>
        
        <div class="max-w-4xl mx-auto card-premium p-10 border border-primaryColor/30 flex flex-col md:flex-row items-center justify-between fade-in delay-300 relative overflow-hidden">
            <div class="absolute right-0 top-0 w-64 h-64 bg-primaryColor/10 blur-[80px] rounded-full pointer-events-none"></div>
            <div class="relative z-10 text-center md:text-left mb-8 md:mb-0">
                <h4 class="text-2xl font-black text-white mb-3">{{ __('Siap Mengotomatisasi Bisnis Anda?') }}</h4>
                <p class="text-secondaryText">{{ __('Mulai gunakan API Gateway AiWhat hari ini dan nikmati pengiriman pesan tanpa batas.') }}</p>
            </div>
            <div class="relative z-10 shrink-0">
                <a href="{{ route('register') }}" class="contained-button h-16 px-12 text-lg font-bold shadow-[0_0_30px_rgba(251,191,36,0.4)] hover:scale-105 transition-transform duration-300">{{ __('Daftar Sekarang') }}</a>
            </div>
        </div>
    </div>
</section>
@endsection
