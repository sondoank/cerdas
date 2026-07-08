@extends('layouts.solution')

@section('title', __('AiWhat Absensi - Sistem Absensi & Manajemen Kehadiran Cerdas'))
@section('meta_description', __('Sistem absensi terintegrasi dengan GPS, biometrik, dan face recognition. AiWhat Absensi mengotomatisasi pencatatan kehadiran, jadwal shift, cuti, hingga penggajian karyawan dengan akurat.'))
@section('meta_keywords', 'Aplikasi Absensi, Software Kehadiran, Absensi GPS, Absensi Biometrik, Face Recognition, Manajemen Karyawan, Penggajian, AiWhat Absensi')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-10 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-cyan-500/10 border border-cyan-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-cyan-500">{{ __('Smart Attendance System') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('Absensi Modern,') }} <br/>
                    <span class="text-cyan-500">{{ __('Tanpa Antri') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Lupakan mesin absensi konvensional yang mahal dan tidak fleksibel. AiWhat Absensi menghadirkan sistem kehadiran berbasis GPS, face recognition, dan QR Code yang bisa diakses langsung dari smartphone karyawan.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://wa.me/628112663637" class="contained-button h-16 px-12 text-lg font-bold btn-glow" style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); border-color: rgba(6, 182, 212, 0.3); box-shadow: 0 10px 25px -5px rgba(6, 182, 212, 0.5); color: white;">
                        {{ __('Konsultasi Gratis') }}
                    </a>
                </div>
                <div class="flex flex-wrap items-center gap-6 mt-8 opacity-60">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-cyan-500 flex items-center gap-2">
                        <i class="fas fa-map-marker-alt"></i> {{ __('GPS Geofence') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-cyan-500 flex items-center gap-2">
                        <i class="fas fa-camera"></i> {{ __('Face Recognition') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-cyan-500 flex items-center gap-2">
                        <i class="fas fa-qrcode"></i> {{ __('QR Code') }}
                    </span>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl group flex justify-center items-center h-full min-h-[400px]">
                    <img src="{{ asset('images/previews/attendance-hero.webp') }}" alt="AiWhat Absensi - Sistem Kehadiran Cerdas" class="w-full h-full object-cover grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dashboard Preview Section -->
<section class="py-20 border-t border-gray-200 dark:border-white/5 bg-gray-50 dark:bg-bgDark1/30 relative overflow-hidden">
    <div class="absolute top-1/2 right-0 w-64 h-64 bg-cyan-500/5 blur-[100px] rounded-full transform -translate-y-1/2"></div>
    
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            
            <!-- Fake UI Mockup on the left -->
            <div class="relative fade-in flex justify-center md:justify-start">
                <div class="relative rounded-2xl border border-gray-200 dark:border-white/10 shadow-2xl bg-white dark:bg-[#151a24] p-5 w-full transform rotate-1 hover:rotate-0 transition-transform duration-500 z-10">
                    <!-- Top Bar -->
                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-white/5 pb-3 mb-4">
                        <h3 class="font-bold text-gray-800 dark:text-white text-lg">{{ __('Absensi Hari Ini') }}</h3>
                        <div class="text-xs text-gray-500 bg-gray-100 dark:bg-bgDark2 px-3 py-1 rounded-full flex items-center gap-1">
                            <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span> Live
                        </div>
                    </div>
                    
                    <!-- Stats summary -->
                    <div class="grid grid-cols-3 gap-3 mb-5">
                        <div class="bg-gray-50 dark:bg-bgDark2 rounded-xl p-3 border border-gray-100 dark:border-transparent text-center">
                            <div class="text-xs text-gray-500 mb-1">{{ __('Hadir') }}</div>
                            <div class="text-2xl font-black text-cyan-500">42</div>
                        </div>
                        <div class="bg-gray-50 dark:bg-bgDark2 rounded-xl p-3 border border-gray-100 dark:border-transparent text-center">
                            <div class="text-xs text-gray-500 mb-1">{{ __('Terlambat') }}</div>
                            <div class="text-2xl font-black text-amber-500">3</div>
                        </div>
                        <div class="bg-gray-50 dark:bg-bgDark2 rounded-xl p-3 border border-gray-100 dark:border-transparent text-center">
                            <div class="text-xs text-gray-500 mb-1">{{ __('Izin/Cuti') }}</div>
                            <div class="text-2xl font-black text-red-400">5</div>
                        </div>
                    </div>

                    <!-- Live Feed Mockup -->
                    <div class="space-y-3">
                        <div class="flex items-center gap-3 bg-cyan-50 dark:bg-cyan-500/10 p-3 rounded-xl border border-cyan-100 dark:border-cyan-500/20">
                            <div class="w-8 h-8 bg-cyan-500 rounded-full flex items-center justify-center text-white text-xs font-bold">AS</div>
                            <div class="flex-1">
                                <div class="text-sm font-semibold text-gray-800 dark:text-white">Ahmad Sudirman</div>
                                <div class="text-xs text-gray-500">Clock In — 08:02</div>
                            </div>
                            <span class="text-xs font-bold text-cyan-600 bg-cyan-100 dark:bg-cyan-500/20 px-2 py-0.5 rounded-full">{{ __('Tepat Waktu') }}</span>
                        </div>
                        <div class="flex items-center gap-3 bg-amber-50 dark:bg-amber-500/10 p-3 rounded-xl border border-amber-100 dark:border-amber-500/20">
                            <div class="w-8 h-8 bg-amber-500 rounded-full flex items-center justify-center text-white text-xs font-bold">MR</div>
                            <div class="flex-1">
                                <div class="text-sm font-semibold text-gray-800 dark:text-white">Maya Rahayu</div>
                                <div class="text-xs text-gray-500">Clock In — 08:35</div>
                            </div>
                            <span class="text-xs font-bold text-amber-600 bg-amber-100 dark:bg-amber-500/20 px-2 py-0.5 rounded-full">{{ __('Terlambat') }}</span>
                        </div>
                        <div class="flex items-center gap-3 bg-emerald-50 dark:bg-emerald-500/10 p-3 rounded-xl border border-emerald-100 dark:border-emerald-500/20">
                            <div class="w-8 h-8 bg-emerald-500 rounded-full flex items-center justify-center text-white text-xs font-bold">DW</div>
                            <div class="flex-1">
                                <div class="text-sm font-semibold text-gray-800 dark:text-white">Dewi Wijaya</div>
                                <div class="text-xs text-gray-500">Clock Out — 17:05</div>
                            </div>
                            <span class="text-xs font-bold text-emerald-600 bg-emerald-100 dark:bg-emerald-500/20 px-2 py-0.5 rounded-full">{{ __('Sudah Pulang') }}</span>
                        </div>
                    </div>
                </div>
                <!-- Decorative elements behind image -->
                <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-cyan-500/20 rounded-full blur-2xl z-0"></div>
            </div>

            <!-- Text on the right -->
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-cyan-500/10 border border-cyan-500/20 px-3 py-1.5 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-cyan-600 dark:text-cyan-400">{{ __('Real-Time Monitoring') }}</span>
                </div>
                <h2 class="text-3xl md:text-5xl font-black mb-6 text-gray-900 dark:text-white">{{ __('Pantau Kehadiran Tim Secara Real-Time') }}</h2>
                <p class="text-gray-600 dark:text-secondaryText text-lg leading-relaxed mb-8">
                    {{ __('Tidak perlu menunggu laporan akhir bulan. Lihat siapa yang sudah clock in, siapa yang terlambat, dan siapa yang izin — semuanya langsung dari dashboard Anda secara live.') }}
                </p>
                
                <div class="space-y-6">
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 rounded-2xl bg-white dark:bg-cyan-500/10 shadow-sm border border-gray-100 dark:border-cyan-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-satellite-dish text-cyan-500 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-lg mb-2">{{ __('GPS Geofence Anti-Cheat') }}</h4>
                            <p class="text-sm text-gray-500 dark:text-secondaryText leading-relaxed">{{ __('Pastikan karyawan benar-benar hadir di lokasi kerja. Sistem mendeteksi lokasi GPS dan menolak absensi jika di luar radius yang sudah ditentukan. Dilengkapi anti-fake GPS.') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 rounded-2xl bg-white dark:bg-cyan-500/10 shadow-sm border border-gray-100 dark:border-cyan-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-user-check text-cyan-500 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-lg mb-2">{{ __('Face Recognition & Selfie Verification') }}</h4>
                            <p class="text-sm text-gray-500 dark:text-secondaryText leading-relaxed">{{ __('Karyawan wajib mengambil selfie saat clock in. Sistem akan mencocokkan wajah secara otomatis untuk mencegah titip absen atau kecurangan lainnya.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 border-t border-white/5 bg-bgDark1/30 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-96 h-96 bg-cyan-500/5 blur-[120px] rounded-full"></div>
    <div class="content-container relative z-10 text-center">
        <h2 class="text-4xl md:text-5xl font-black mb-4">{{ __('Fitur Unggulan AiWhat Absensi') }}</h2>
        <p class="text-secondaryText mb-12 max-w-3xl mx-auto">{{ __('Solusi lengkap untuk mengelola kehadiran, jadwal shift, cuti, lembur, hingga penggajian karyawan — semuanya dalam satu platform terintegrasi.') }}</p>
        
        <div class="grid md:grid-cols-3 gap-6 text-left">
            <!-- Absensi Mobile GPS -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(6,182,212,0.2)] transition-all duration-500 border-cyan-500/20">
                <div class="w-12 h-12 bg-cyan-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-mobile-alt text-cyan-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Absensi Mobile GPS') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Karyawan cukup membuka browser HP dan tap absen. Tidak perlu install aplikasi apapun. Lokasi GPS dicatat otomatis sebagai bukti kehadiran yang sah.') }}
                </p>
            </div>

            <!-- QR Code Attendance -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(6,182,212,0.2)] transition-all duration-500 border-cyan-500/20">
                <div class="w-12 h-12 bg-cyan-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-qrcode text-cyan-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('QR Code Anti-Proxy') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Tampilkan QR Code dinamis yang berubah setiap menit di monitor kantor. Karyawan cukup scan untuk absen. QR Code kedaluwarsa otomatis sehingga tidak bisa di-screenshot dan dibagikan.') }}
                </p>
            </div>

            <!-- Jadwal & Shift -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(6,182,212,0.2)] transition-all duration-500 border-cyan-500/20">
                <div class="w-12 h-12 bg-cyan-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-calendar-alt text-cyan-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Jadwal & Shift Fleksibel') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Atur jadwal kerja reguler maupun multi-shift dengan mudah. Sistem otomatis menghitung jam kerja, lembur, dan keterlambatan berdasarkan shift yang berlaku.') }}
                </p>
            </div>

            <!-- Izin & Cuti -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(6,182,212,0.2)] transition-all duration-500 border-cyan-500/20">
                <div class="w-12 h-12 bg-cyan-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-file-alt text-cyan-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Pengajuan Izin & Cuti Online') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Karyawan dapat mengajukan izin sakit, cuti tahunan, atau izin lainnya langsung dari HP. Manager menerima notifikasi dan bisa approve/reject dengan satu klik.') }}
                </p>
            </div>

            <!-- Payroll -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(6,182,212,0.2)] transition-all duration-500 border-cyan-500/20">
                <div class="w-12 h-12 bg-cyan-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-money-check-alt text-cyan-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Gaji & Payroll Otomatis') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Hitung gaji pokok, tunjangan, potongan, lembur, dan bonus berdasarkan data kehadiran aktual. Slip gaji digital dikirim langsung ke WhatsApp karyawan.') }}
                </p>
            </div>

            <!-- KPI & Laporan -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(6,182,212,0.2)] transition-all duration-500 border-cyan-500/20">
                <div class="w-12 h-12 bg-cyan-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-chart-bar text-cyan-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('KPI & Laporan Kehadiran') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Pantau performa kehadiran setiap karyawan dengan skor KPI otomatis. Ekspor laporan absensi bulanan ke Excel untuk keperluan audit, evaluasi, atau penggajian.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-20 border-t border-gray-200 dark:border-white/5 bg-gray-50 dark:bg-bgDark1/30 relative overflow-hidden">
    <div class="content-container relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-black mb-4 text-gray-900 dark:text-white">{{ __('Cara Kerja AiWhat Absensi') }}</h2>
            <p class="text-gray-600 dark:text-secondaryText max-w-2xl mx-auto">{{ __('Hanya 3 langkah sederhana untuk memulai sistem absensi digital di perusahaan Anda.') }}</p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center fade-in">
                <div class="w-20 h-20 bg-cyan-500/10 border border-cyan-500/20 rounded-3xl flex items-center justify-center mx-auto mb-6">
                    <span class="text-3xl font-black text-cyan-500">1</span>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('Daftarkan Karyawan') }}</h3>
                <p class="text-gray-500 dark:text-secondaryText text-sm leading-relaxed">{{ __('Input data karyawan, atur jadwal shift, dan tentukan radius GPS geofence untuk setiap lokasi kantor atau cabang Anda.') }}</p>
            </div>
            <div class="text-center fade-in">
                <div class="w-20 h-20 bg-cyan-500/10 border border-cyan-500/20 rounded-3xl flex items-center justify-center mx-auto mb-6">
                    <span class="text-3xl font-black text-cyan-500">2</span>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('Karyawan Tap Absen') }}</h3>
                <p class="text-gray-500 dark:text-secondaryText text-sm leading-relaxed">{{ __('Karyawan membuka link absensi dari HP, mengambil selfie, dan tap tombol Clock In. Sistem mencatat waktu, lokasi, dan foto secara otomatis.') }}</p>
            </div>
            <div class="text-center fade-in">
                <div class="w-20 h-20 bg-cyan-500/10 border border-cyan-500/20 rounded-3xl flex items-center justify-center mx-auto mb-6">
                    <span class="text-3xl font-black text-cyan-500">3</span>
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900 dark:text-white">{{ __('Monitor & Kelola') }}</h3>
                <p class="text-gray-500 dark:text-secondaryText text-sm leading-relaxed">{{ __('HRD memantau kehadiran live dari dashboard. Atur cuti, hitung payroll, dan ekspor laporan — semua terintegrasi dalam satu platform.') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-12 border-t border-white/5">
    <div class="content-container text-center fade-in">
        <h2 class="text-4xl md:text-6xl font-black mb-6">{{ __('Mulai Digitalisasi Absensi Sekarang') }}</h2>
        <p class="text-secondaryText text-xl mb-8 max-w-2xl mx-auto">{{ __('Tinggalkan cara lama yang rentan kecurangan. Beralih ke AiWhat Absensi dan kelola kehadiran tim Anda secara modern, akurat, dan efisien.') }}</p>
        <a href="https://wa.me/628112663637" class="contained-button h-20 px-20 text-2xl font-bold btn-glow" style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); border-color: rgba(6, 182, 212, 0.3); box-shadow: 0 10px 25px -5px rgba(6, 182, 212, 0.5); color: white;">
            {{ __('Hubungi Kami Sekarang') }}
        </a>
    </div>
</section>
@endsection
