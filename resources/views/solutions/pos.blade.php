@extends('layouts.solution')

@section('title', __('AiWhat POS - Sistem Kasir Cerdas untuk Segala Bisnis'))
@section('meta_description', __('AiWhat POS Kasir mendukung bisnis Retail, F&B, dan Jasa. Terhubung langsung dengan AiWhat Inventory, memberikan Anda kontrol penuh atas penjualan dan stok.'))
@section('meta_keywords', 'Aplikasi Kasir, POS System, Kasir Retail, Kasir Cafe, Kasir Restoran, Point of Sale, Kasir Multi Cabang, AiWhat POS')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-10 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-purple-500/10 border border-purple-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-purple-500">{{ __('Universal POS System') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('Transaksi Cepat,') }} <br/>
                    <span class="text-purple-500">{{ __('Bisnis Melesat') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Tinggalkan kasir tradisional yang lambat. AiWhat POS dirancang untuk beradaptasi dengan segala jenis bisnis Anda—Retail, F&B, hingga Jasa. Terhubung langsung dengan gudang secara real-time.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://wa.me/628112663637" class="contained-button h-16 px-12 text-lg font-bold btn-glow" style="background: linear-gradient(135deg, #a855f7 0%, #7e22ce 100%); border-color: rgba(168, 85, 247, 0.3); box-shadow: 0 10px 25px -5px rgba(168, 85, 247, 0.5); color: white;">
                        {{ __('Coba AiWhat POS') }}
                    </a>
                </div>
                <div class="flex flex-wrap items-center gap-6 mt-8 opacity-60">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-purple-500 flex items-center gap-2">
                        <i class="fas fa-store"></i> {{ __('Retail & Mart') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-purple-500 flex items-center gap-2">
                        <i class="fas fa-coffee"></i> {{ __('F&B / Cafe') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-purple-500 flex items-center gap-2">
                        <i class="fas fa-concierge-bell"></i> {{ __('Service & Jasa') }}
                    </span>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl group flex justify-center items-center h-full min-h-[400px]">
                    <img src="{{ asset('images/previews/pos-hero.webp') }}" alt="AiWhat POS - Point of Sale" class="w-full h-full object-cover grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section (Sub-Menu) -->
<section class="py-20 border-t border-white/5 bg-bgDark1/30 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-purple-500/5 blur-[120px] rounded-full"></div>
    <div class="content-container relative z-10 text-center">
        <h2 class="text-4xl md:text-5xl font-black mb-4">{{ __('Satu Mesin Kasir, Jutaan Potensi') }}</h2>
        <p class="text-secondaryText mb-12 max-w-3xl mx-auto">{{ __('Dilengkapi dengan fitur canggih yang menyederhanakan operasional harian Anda, mengurangi antrean pelanggan, dan memberikan laporan akurat setiap detik.') }}</p>
        
        <div class="grid md:grid-cols-3 gap-6 text-left">
            <!-- Transaksi Cepat -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(168,85,247,0.2)] transition-all duration-500 border-purple-500/20">
                <div class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-bolt text-purple-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Transaksi Super Kilat') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Antarmuka pengguna yang sangat responsif, dirancang agar kasir dapat memproses pesanan dan pembayaran dalam hitungan detik. Mendukung scanner barcode untuk toko retail.') }}
                </p>
            </div>

            <!-- Integrasi Inventory -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(168,85,247,0.2)] transition-all duration-500 border-purple-500/20">
                <div class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-boxes text-purple-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Integrasi AiWhat Inventory') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Setiap barang yang terjual di POS akan langsung memotong stok di sistem Inventory pusat secara real-time. Tidak ada lagi miskomunikasi antara toko depan dan gudang belakang.') }}
                </p>
            </div>

            <!-- Manajemen Varian -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(168,85,247,0.2)] transition-all duration-500 border-purple-500/20">
                <div class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-tags text-purple-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Varian & Ekstra (Topping)') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Sangat cocok untuk F&B! Kelola ukuran (Small/Medium/Large), level pedas, hingga tambahan topping dengan harga kustom dengan mudah langsung dari layar kasir.') }}
                </p>
            </div>

            <!-- Multi Pembayaran -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(168,85,247,0.2)] transition-all duration-500 border-purple-500/20">
                <div class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-wallet text-purple-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Multi-Metode Pembayaran') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Terima segala jenis pembayaran. Uang tunai, kartu kredit/debit, hingga e-wallet (QRIS). Semua tercatat rapi berdasarkan jenis pembayarannya saat penutupan kasir (Shift).') }}
                </p>
            </div>

            <!-- Multi Cabang -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(168,85,247,0.2)] transition-all duration-500 border-purple-500/20">
                <div class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-network-wired text-purple-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Multi-Cabang & Kasir') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Punya banyak outlet? Pantau penjualan semua cabang dari satu dashboard sentral. Buat akun kasir tanpa batas dengan PIN otorisasi yang aman untuk mencegah kecurangan.') }}
                </p>
            </div>

            <!-- Struk Digital & Laporan -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(168,85,247,0.2)] transition-all duration-500 border-purple-500/20">
                <div class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-receipt text-purple-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Struk Digital & Laporan') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Cetak struk fisik atau kirim struk digital langsung ke WhatsApp pelanggan. Laporan penjualan harian ter-generate secara otomatis tanpa perlu rekapan manual.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- UI Preview Section -->
<section class="py-20 border-t border-gray-200 dark:border-white/5 bg-gray-50 dark:bg-bgDark1/30 relative overflow-hidden">
    <div class="absolute top-1/2 left-0 w-64 h-64 bg-purple-500/5 blur-[100px] rounded-full transform -translate-y-1/2"></div>
    
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <!-- Text on the left -->
            <div class="fade-in order-2 md:order-1">
                <div class="inline-flex items-center gap-2 bg-purple-500/10 border border-purple-500/20 px-3 py-1.5 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-purple-600 dark:text-purple-400">{{ __('Universal Application') }}</span>
                </div>
                <h2 class="text-3xl md:text-5xl font-black mb-6 text-gray-900 dark:text-white">{{ __('Bisa Digunakan Untuk Semua Jenis Bisnis') }}</h2>
                <p class="text-gray-600 dark:text-secondaryText text-lg leading-relaxed mb-8">
                    {{ __('Tidak perlu mencari aplikasi yang berbeda-beda. AiWhat POS dirancang agar sangat fleksibel. Pengaturan sistem dapat disesuaikan untuk melayani operasional yang unik di setiap sektor.') }}
                </p>
                
                <div class="space-y-6">
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 rounded-2xl bg-white dark:bg-purple-500/10 shadow-sm border border-gray-100 dark:border-purple-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-shopping-bag text-purple-500 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-lg mb-2">{{ __('Toko Retail & Grosir') }}</h4>
                            <p class="text-sm text-gray-500 dark:text-secondaryText leading-relaxed">{{ __('Mendukung sistem barcode scanner, perhitungan diskon bertingkat, dan sinkronisasi stok gudang otomatis.') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 rounded-2xl bg-white dark:bg-purple-500/10 shadow-sm border border-gray-100 dark:border-purple-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-utensils text-purple-500 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-lg mb-2">{{ __('F&B, Cafe, dan Restoran') }}</h4>
                            <p class="text-sm text-gray-500 dark:text-secondaryText leading-relaxed">{{ __('Manajemen meja pesanan (Dine-in/Takeaway), pencetakan tiket dapur (Kitchen Printer), dan pengaturan topping.') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 rounded-2xl bg-white dark:bg-purple-500/10 shadow-sm border border-gray-100 dark:border-purple-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-cut text-purple-500 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-lg mb-2">{{ __('Salon, Klinik, dan Layanan Jasa') }}</h4>
                            <p class="text-sm text-gray-500 dark:text-secondaryText leading-relaxed">{{ __('Pencatatan komisi untuk staf/karyawan yang melayani (Stylist/Terapis) secara langsung di kasir.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Fake UI Mockup on the right -->
            <div class="relative fade-in flex justify-center md:justify-end order-1 md:order-2">
                <div class="relative rounded-2xl border border-gray-200 dark:border-white/10 shadow-2xl bg-white dark:bg-[#151a24] p-4 w-full transform -rotate-1 hover:rotate-0 transition-transform duration-500 z-10 flex h-[400px]">
                    <!-- Left Sidebar (Cart) -->
                    <div class="w-1/3 border-r border-gray-100 dark:border-white/5 pr-4 flex flex-col">
                        <div class="font-bold text-gray-800 dark:text-white mb-4 border-b border-gray-100 dark:border-white/5 pb-2">{{ __('Pesanan #042') }}</div>
                        <div class="flex-grow space-y-3 overflow-hidden">
                            <div class="flex justify-between text-sm">
                                <div>
                                    <div class="font-semibold text-gray-800 dark:text-white">Kopi Susu Gula Aren</div>
                                    <div class="text-xs text-gray-500">Less Sugar, Ice</div>
                                </div>
                                <div class="font-semibold text-gray-800 dark:text-white">Rp 25.000</div>
                            </div>
                            <div class="flex justify-between text-sm">
                                <div>
                                    <div class="font-semibold text-gray-800 dark:text-white">Croissant Butter</div>
                                    <div class="text-xs text-gray-500">Dine-in</div>
                                </div>
                                <div class="font-semibold text-gray-800 dark:text-white">Rp 30.000</div>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-white/5">
                            <div class="flex justify-between text-sm mb-1 text-gray-600 dark:text-gray-400">
                                <span>Subtotal</span><span>Rp 55.000</span>
                            </div>
                            <div class="flex justify-between font-black text-xl text-gray-900 dark:text-white mb-4">
                                <span>Total</span><span class="text-purple-500">Rp 55.000</span>
                            </div>
                            <div class="bg-purple-600 text-white text-center py-3 rounded-xl font-bold cursor-pointer hover:bg-purple-700 transition">
                                BAYAR SEKARANG
                            </div>
                        </div>
                    </div>
                    <!-- Right Content (Products) -->
                    <div class="w-2/3 pl-4 flex flex-col">
                        <div class="flex gap-2 mb-4 overflow-x-auto pb-2">
                            <span class="px-4 py-1.5 bg-purple-500 text-white rounded-full text-xs font-bold whitespace-nowrap">Coffee</span>
                            <span class="px-4 py-1.5 bg-gray-100 dark:bg-bgDark2 text-gray-600 dark:text-gray-400 rounded-full text-xs font-bold whitespace-nowrap">Pastry</span>
                            <span class="px-4 py-1.5 bg-gray-100 dark:bg-bgDark2 text-gray-600 dark:text-gray-400 rounded-full text-xs font-bold whitespace-nowrap">Main Course</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3 flex-grow">
                            <div class="bg-gray-50 dark:bg-bgDark2 rounded-xl p-3 border border-gray-100 dark:border-transparent hover:border-purple-500/50 cursor-pointer transition">
                                <div class="w-full h-20 bg-gray-200 dark:bg-white/5 rounded-lg mb-2"></div>
                                <div class="font-bold text-gray-800 dark:text-white text-sm">Americano</div>
                                <div class="text-purple-500 font-semibold text-sm mt-1">Rp 20.000</div>
                            </div>
                            <div class="bg-gray-50 dark:bg-bgDark2 rounded-xl p-3 border border-purple-500 rounded-xl">
                                <div class="w-full h-20 bg-gray-200 dark:bg-white/5 rounded-lg mb-2"></div>
                                <div class="font-bold text-gray-800 dark:text-white text-sm">Kopi Susu Gula Aren</div>
                                <div class="text-purple-500 font-semibold text-sm mt-1">Rp 25.000</div>
                            </div>
                            <div class="bg-gray-50 dark:bg-bgDark2 rounded-xl p-3 border border-gray-100 dark:border-transparent hover:border-purple-500/50 cursor-pointer transition">
                                <div class="w-full h-20 bg-gray-200 dark:bg-white/5 rounded-lg mb-2"></div>
                                <div class="font-bold text-gray-800 dark:text-white text-sm">Cappuccino</div>
                                <div class="text-purple-500 font-semibold text-sm mt-1">Rp 30.000</div>
                            </div>
                            <div class="bg-gray-50 dark:bg-bgDark2 rounded-xl p-3 border border-gray-100 dark:border-transparent hover:border-purple-500/50 cursor-pointer transition">
                                <div class="w-full h-20 bg-gray-200 dark:bg-white/5 rounded-lg mb-2"></div>
                                <div class="font-bold text-gray-800 dark:text-white text-sm">Cafe Latte</div>
                                <div class="text-purple-500 font-semibold text-sm mt-1">Rp 30.000</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Decorative elements behind image -->
                <div class="absolute -bottom-8 -right-8 w-32 h-32 bg-purple-500/20 rounded-full blur-2xl z-0"></div>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-12 border-t border-white/5">
    <div class="content-container text-center fade-in">
        <h2 class="text-4xl md:text-6xl font-black mb-6">{{ __('Siap Mempercepat Layanan Anda?') }}</h2>
        <p class="text-secondaryText text-xl mb-8 max-w-2xl mx-auto">{{ __('Jangan buat pelanggan Anda menunggu lama di kasir. Beralih ke AiWhat POS sekarang.') }}</p>
        <a href="https://wa.me/628112663637" class="contained-button h-20 px-20 text-2xl font-bold btn-glow" style="background: linear-gradient(135deg, #a855f7 0%, #7e22ce 100%); border-color: rgba(168, 85, 247, 0.3); box-shadow: 0 10px 25px -5px rgba(168, 85, 247, 0.5); color: white;">
            {{ __('Konsultasi Gratis') }}
        </a>
    </div>
</section>
@endsection
