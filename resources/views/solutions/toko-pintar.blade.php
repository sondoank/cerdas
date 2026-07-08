@extends('layouts.solution')

@section('title', __('AiWhat Toko Pintar - Buat Toko Online Sendiri dengan Cepat'))
@section('meta_description', __('Tingkatkan konversi penjualan Anda dengan Toko Online cerdas dari AiWhat. Terintegrasi langsung dengan WhatsApp, pembayaran otomatis, dan perhitungan ongkir.'))
@section('meta_keywords', 'Toko Online WhatsApp, Website Toko Online, E-commerce Otomatis, Pembuat Toko Online Cepat, AiWhat Toko Pintar')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-10 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-orange-500/10 border border-orange-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-orange-500">{{ __('Smart Online Store') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('Buka Toko 24 Jam') }} <br/>
                    <span class="text-orange-500">{{ __('Tanpa Ribet') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Hadirkan pengalaman belanja modern bagi pelanggan Anda. Toko Pintar dari AiWhat memungkinkan Anda memiliki website e-commerce sendiri yang terhubung langsung dengan sistem otomasi dan WhatsApp') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://portal.aiwhat.in/register" class="contained-button h-16 px-12 text-lg font-bold btn-glow bg-orange-600 border-orange-500">
                        {{ __('Buat Toko Sekarang') }}
                    </a>
                </div>
                <div class="flex flex-wrap items-center gap-6 mt-8 opacity-60">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-orange-500 flex items-center gap-2">
                        <i class="fas fa-shopping-cart"></i> {{ __('Katalog Digital') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-orange-500 flex items-center gap-2">
                        <i class="fas fa-credit-card"></i> {{ __('Integrasi Pembayaran') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-orange-500 flex items-center gap-2">
                        <i class="fas fa-truck-fast"></i> {{ __('Hitung Ongkir Otomatis') }}
                    </span>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl group">
                    <img src="/images/previews/toko-pintar-hero.webp?v={{ time() }}" alt="AiWhat Toko Pintar" class="w-full grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Showcase: Tampilan Toko Online -->
<section class="py-20 border-t border-white/5 bg-bgDark1/30 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-orange-500/5 blur-[120px] rounded-full"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500/5 blur-[100px] rounded-full"></div>
    <div class="content-container relative z-10">
        <div class="text-center mb-12 fade-in">
            <h2 class="text-4xl md:text-5xl font-black mb-4">{{ __('Tampilan Toko Online Anda') }}</h2>
            <p class="text-secondaryText max-w-2xl mx-auto">{{ __('Desain modern dan profesional yang siap pakai. Pelanggan Anda bisa langsung melihat katalog produk, memilih varian, dan berbelanja dengan mudah.') }}</p>
        </div>
        <div class="max-w-5xl mx-auto fade-in">
            <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-[0_20px_60px_-15px_rgba(249,115,22,0.2)] group">
                <img src="{{ asset('assets/img/toko-online.png') }}?v={{ time() }}" alt="Tampilan AiWhat Toko Online" class="w-full grayscale-[0.1] group-hover:grayscale-0 transition-all duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-bgDark2/80 via-transparent to-transparent"></div>
                <div class="absolute bottom-6 left-6 right-6">
                    <div class="flex flex-wrap gap-3">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-white bg-orange-500/80 px-3 py-1.5 rounded-full backdrop-blur-sm">
                            <i class="fas fa-tags mr-1"></i> {{ __('Label Produk Otomatis') }}
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-white bg-blue-500/80 px-3 py-1.5 rounded-full backdrop-blur-sm">
                            <i class="fas fa-filter mr-1"></i> {{ __('Filter Kategori') }}
                        </span>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-white bg-green-500/80 px-3 py-1.5 rounded-full backdrop-blur-sm">
                            <i class="fas fa-link mr-1"></i> {{ __('Link Marketplace') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kenapa Toko Pintar? -->
<section class="py-20 border-t border-white/5 relative overflow-hidden">
    <div class="content-container relative z-10">
        <div class="text-center mb-14 fade-in">
            <h2 class="text-4xl md:text-5xl font-black mb-4">{{ __('Kenapa Harus Punya Toko Online Sendiri?') }}</h2>
            <p class="text-secondaryText max-w-3xl mx-auto text-lg">{{ __('Marketplace memang ramai, tapi Anda tidak punya kontrol penuh. Dengan Toko Pintar dari AiWhat, Anda punya toko sendiri yang bisa dikustomisasi sepenuhnya dan data pelanggan 100% milik Anda') }}</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="card-premium p-8 group hover:shadow-[0_0_30px_rgba(249,115,22,0.2)] transition-all duration-500 fade-in">
                <div class="w-14 h-14 rounded-2xl bg-orange-500/10 border border-orange-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-crown text-orange-500 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold mb-3">{{ __('Brand Anda Sendiri') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">{{ __('Tampilkan nama toko, logo, banner, dan tema warna sesuai identitas brand Anda. Bukan sekadar lapak di marketplace orang lain') }}</p>
            </div>

            <div class="card-premium p-8 group hover:shadow-[0_0_30px_rgba(59,130,246,0.2)] transition-all duration-500 fade-in delay-100">
                <div class="w-14 h-14 rounded-2xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-database text-blue-500 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold mb-3">{{ __('Data Pelanggan Milik Anda') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">{{ __('Setiap transaksi dan data pelanggan tersimpan di sistem Anda. Tidak terkunci di platform pihak ketiga dan bisa digunakan untuk remarketing') }}</p>
            </div>

            <div class="card-premium p-8 group hover:shadow-[0_0_30px_rgba(34,197,94,0.2)] transition-all duration-500 fade-in delay-200">
                <div class="w-14 h-14 rounded-2xl bg-green-500/10 border border-green-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i class="fab fa-whatsapp text-green-500 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold mb-3">{{ __('Terhubung ke WhatsApp') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">{{ __('Pelanggan bisa langsung chat via WhatsApp untuk bertanya atau checkout. Notifikasi pesanan masuk otomatis ke WhatsApp Anda') }}</p>
            </div>

            <div class="card-premium p-8 group hover:shadow-[0_0_30px_rgba(168,85,247,0.2)] transition-all duration-500 fade-in delay-300">
                <div class="w-14 h-14 rounded-2xl bg-purple-500/10 border border-purple-500/20 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <i class="fas fa-chart-line text-purple-500 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold mb-3">{{ __('Tanpa Biaya Komisi') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">{{ __('Tidak ada potongan komisi per transaksi seperti marketplace. Semua keuntungan dari penjualan 100% masuk ke kantong Anda') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Cara Kerja -->
<section class="py-20 border-t border-white/5 bg-bgDark1/30 relative overflow-hidden">
    <div class="content-container relative z-10">
        <div class="text-center mb-14 fade-in">
            <h2 class="text-4xl md:text-5xl font-black mb-4">{{ __('Cara Membuat Toko Online') }}</h2>
            <p class="text-secondaryText max-w-2xl mx-auto">{{ __('Cukup 3 langkah sederhana, toko online Anda sudah siap menerima pesanan') }}</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8 max-w-4xl mx-auto">
            <div class="text-center fade-in">
                <div class="w-20 h-20 bg-orange-500/10 rounded-3xl border border-orange-500/20 flex items-center justify-center mx-auto mb-6 shadow-[0_0_30px_rgba(249,115,22,0.1)] hover:scale-110 transition-transform duration-500">
                    <span class="text-3xl font-black text-orange-500">1</span>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Daftarkan Toko') }}</h3>
                <p class="text-secondaryText text-sm leading-relaxed px-2">{{ __('Masukkan nama toko, upload logo, dan atur tampilan awal. Prosesnya kurang dari 5 menit') }}</p>
            </div>
            <div class="text-center fade-in delay-200">
                <div class="w-20 h-20 bg-blue-500/10 rounded-3xl border border-blue-500/20 flex items-center justify-center mx-auto mb-6 shadow-[0_0_30px_rgba(59,130,246,0.1)] hover:scale-110 transition-transform duration-500">
                    <span class="text-3xl font-black text-blue-500">2</span>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Upload Produk') }}</h3>
                <p class="text-secondaryText text-sm leading-relaxed px-2">{{ __('Tambahkan produk lengkap dengan foto, harga, varian, dan kategori. Bisa import dari spreadsheet juga') }}</p>
            </div>
            <div class="text-center fade-in delay-400">
                <div class="w-20 h-20 bg-green-500/10 rounded-3xl border border-green-500/20 flex items-center justify-center mx-auto mb-6 shadow-[0_0_30px_rgba(34,197,94,0.1)] hover:scale-110 transition-transform duration-500">
                    <span class="text-3xl font-black text-green-500">3</span>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Mulai Jualan') }}</h3>
                <p class="text-secondaryText text-sm leading-relaxed px-2">{{ __('Bagikan link toko Anda ke pelanggan. Pesanan masuk, notifikasi WhatsApp terkirim, dan stok ter-update otomatis') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Features Bento -->
<section class="py-20 border-t border-white/5">
    <div class="content-container">
        <div class="text-center mb-12 fade-in">
            <h2 class="text-4xl md:text-5xl font-black mb-4">{{ __('Fitur Unggulan Toko Pintar') }}</h2>
            <p class="text-secondaryText max-w-2xl mx-auto">{{ __('Semua yang Anda butuhkan untuk berjualan online secara profesional dan otomatis') }}</p>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="card-premium p-8">
                <i class="fas fa-images text-orange-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Katalog Produk Elegan') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Tampilkan produk Anda dengan desain yang profesional dan memukau. Lengkap dengan foto, varian, harga, dan label badge seperti "Terlaris", "Promo", atau "Baru"') }}
                </p>
            </div>
            <div class="card-premium p-8">
                <i class="fas fa-wallet text-orange-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Pembayaran Terintegrasi') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Terima pembayaran dari berbagai metode seperti e-wallet, virtual account, dan kartu kredit secara otomatis dan aman') }}
                </p>
            </div>
            <div class="card-premium p-8">
                <i class="fas fa-route text-orange-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Kurir & Ongkir Otomatis') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Pelanggan bisa langsung melihat biaya ongkos kirim berdasarkan lokasi mereka dengan pilihan kurir terlengkap di Indonesia') }}
                </p>
            </div>
            <div class="card-premium p-8">
                <i class="fas fa-store text-orange-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Link ke Marketplace') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Setiap produk bisa ditautkan langsung ke Shopee, Tokopedia, Lazada, Blibli, dan TikTok Shop. Pelanggan bebas memilih tempat belanja favorit mereka') }}
                </p>
            </div>
            <div class="card-premium p-8">
                <i class="fab fa-whatsapp text-orange-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Checkout via WhatsApp') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Pelanggan bisa langsung menghubungi Anda via WhatsApp untuk konfirmasi pesanan. CS Automator AiWhat bisa memproses orderan secara otomatis') }}
                </p>
            </div>
            <div class="card-premium p-8">
                <i class="fas fa-boxes-stacked text-orange-500 text-3xl mb-6"></i>
                <h3 class="text-xl font-bold mb-4">{{ __('Sinkronisasi Stok Otomatis') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Stok di Toko Pintar terhubung langsung dengan modul Inventory AiWhat. Barang terjual di toko online, stok berkurang otomatis di seluruh channel penjualan') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-12 border-t border-white/5">
    <div class="content-container text-center fade-in">
        <h2 class="text-4xl md:text-6xl font-black mb-6">{{ __('Siap Mendominasi Penjualan Online?') }}</h2>
        <p class="text-secondaryText text-xl mb-8 max-w-2xl mx-auto">{{ __('Jangan biarkan pelanggan menunggu balasan chat. Beri mereka kemudahan berbelanja kapan saja dengan AiWhat Toko Pintar') }}</p>
        <a href="https://portal.aiwhat.in/register" class="contained-button h-20 px-20 text-2xl font-bold btn-glow bg-orange-600 border-orange-500">
            {{ __('Buka Toko Pintar') }}
        </a>
    </div>
</section>
@endsection
