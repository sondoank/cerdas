@extends('layouts.solution')

@section('title', __('AiWhat HRD - Sistem Manajemen SDM & Karyawan Terpadu'))
@section('meta_description', __('Kelola seluruh siklus karyawan dari satu platform. AiWhat HRD menyederhanakan manajemen data karyawan, jadwal shift, payroll, KPI, cuti, dan evaluasi performa secara otomatis.'))
@section('meta_keywords', 'Aplikasi HRD, Software HRIS, Manajemen Karyawan, Payroll, KPI Karyawan, Jadwal Shift, Evaluasi Performa, AiWhat HRD')

@section('content')
<!-- Hero Section -->
<section class="relative pt-24 pb-10 overflow-hidden section-glow-amber">
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-violet-500/10 border border-violet-500/20 px-4 py-2 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-violet-500">{{ __('Human Resource Management') }}</span>
                </div>
                <h1 class="text-5xl md:text-7xl font-black mb-8 leading-tight">
                    {{ __('Kelola SDM,') }} <br/>
                    <span class="text-violet-500">{{ __('Satu Platform') }}</span>
                </h1>
                <p class="text-secondaryText text-xl leading-relaxed mb-10">
                    {{ __('Dari rekrutmen hingga pensiun, AiWhat HRD menyatukan seluruh proses manajemen sumber daya manusia dalam satu ekosistem digital yang cerdas dan terintegrasi penuh.') }}
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="https://wa.me/628112663637" class="contained-button h-16 px-12 text-lg font-bold btn-glow" style="background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%); border-color: rgba(139, 92, 246, 0.3); box-shadow: 0 10px 25px -5px rgba(139, 92, 246, 0.5); color: white;">
                        {{ __('Konsultasi HRD') }}
                    </a>
                </div>
                <div class="flex flex-wrap items-center gap-6 mt-8 opacity-60">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-violet-500 flex items-center gap-2">
                        <i class="fas fa-users-cog"></i> {{ __('Employee Management') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-violet-500 flex items-center gap-2">
                        <i class="fas fa-chart-line"></i> {{ __('Performance KPI') }}
                    </span>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-violet-500 flex items-center gap-2">
                        <i class="fas fa-money-bill-wave"></i> {{ __('Auto Payroll') }}
                    </span>
                </div>
            </div>
            <div class="relative fade-in">
                <div class="relative rounded-3xl overflow-hidden border border-white/10 shadow-2xl group flex justify-center items-center h-full min-h-[400px]">
                    <img src="{{ asset('images/previews/hrd-hero.webp') }}" alt="AiWhat HRD - Sistem Manajemen SDM" class="w-full h-full object-cover grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-bgDark2 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dashboard Preview Section -->
<section class="py-20 border-t border-gray-200 dark:border-white/5 bg-gray-50 dark:bg-bgDark1/30 relative overflow-hidden">
    <div class="absolute top-1/2 right-0 w-64 h-64 bg-violet-500/5 blur-[100px] rounded-full transform -translate-y-1/2"></div>
    
    <div class="content-container relative z-10">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            
            <!-- Fake UI Mockup on the left -->
            <div class="relative fade-in flex justify-center md:justify-start">
                <div class="relative rounded-2xl border border-gray-200 dark:border-white/10 shadow-2xl bg-white dark:bg-[#151a24] p-5 w-full transform rotate-1 hover:rotate-0 transition-transform duration-500 z-10">
                    <!-- Top Bar -->
                    <div class="flex items-center justify-between border-b border-gray-100 dark:border-white/5 pb-3 mb-4">
                        <h3 class="font-bold text-gray-800 dark:text-white text-lg">{{ __('Dashboard HRD') }}</h3>
                        <div class="text-xs text-gray-500 bg-gray-100 dark:bg-bgDark2 px-3 py-1 rounded-full">{{ __('Mei 2026') }}</div>
                    </div>
                    
                    <!-- Stats summary -->
                    <div class="grid grid-cols-4 gap-3 mb-5">
                        <div class="bg-gray-50 dark:bg-bgDark2 rounded-xl p-3 border border-gray-100 dark:border-transparent text-center">
                            <div class="text-[10px] text-gray-500 mb-1">{{ __('Total Staf') }}</div>
                            <div class="text-xl font-black text-violet-500">128</div>
                        </div>
                        <div class="bg-gray-50 dark:bg-bgDark2 rounded-xl p-3 border border-gray-100 dark:border-transparent text-center">
                            <div class="text-[10px] text-gray-500 mb-1">{{ __('Aktif') }}</div>
                            <div class="text-xl font-black text-emerald-500">120</div>
                        </div>
                        <div class="bg-gray-50 dark:bg-bgDark2 rounded-xl p-3 border border-gray-100 dark:border-transparent text-center">
                            <div class="text-[10px] text-gray-500 mb-1">{{ __('Cuti') }}</div>
                            <div class="text-xl font-black text-amber-500">5</div>
                        </div>
                        <div class="bg-gray-50 dark:bg-bgDark2 rounded-xl p-3 border border-gray-100 dark:border-transparent text-center">
                            <div class="text-[10px] text-gray-500 mb-1">{{ __('Resign') }}</div>
                            <div class="text-xl font-black text-red-400">3</div>
                        </div>
                    </div>

                    <!-- Employee List Mockup -->
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center gap-3 bg-violet-50 dark:bg-violet-500/10 p-3 rounded-xl border border-violet-100 dark:border-violet-500/20">
                            <div class="w-9 h-9 bg-violet-500 rounded-full flex items-center justify-center text-white text-xs font-bold">BP</div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-semibold text-gray-800 dark:text-white">Budi Prasetyo</div>
                                <div class="text-xs text-gray-500">IT Manager — KPI: 92%</div>
                            </div>
                            <div class="w-16 h-2 bg-gray-200 dark:bg-bgDark2 rounded-full overflow-hidden">
                                <div class="h-full bg-violet-500 rounded-full" style="width: 92%"></div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 bg-emerald-50 dark:bg-emerald-500/10 p-3 rounded-xl border border-emerald-100 dark:border-emerald-500/20">
                            <div class="w-9 h-9 bg-emerald-500 rounded-full flex items-center justify-center text-white text-xs font-bold">SN</div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-semibold text-gray-800 dark:text-white">Sari Nurhayati</div>
                                <div class="text-xs text-gray-500">Finance Lead — KPI: 88%</div>
                            </div>
                            <div class="w-16 h-2 bg-gray-200 dark:bg-bgDark2 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-500 rounded-full" style="width: 88%"></div>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 bg-amber-50 dark:bg-amber-500/10 p-3 rounded-xl border border-amber-100 dark:border-amber-500/20">
                            <div class="w-9 h-9 bg-amber-500 rounded-full flex items-center justify-center text-white text-xs font-bold">RH</div>
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-semibold text-gray-800 dark:text-white">Reza Hakim</div>
                                <div class="text-xs text-gray-500">Sales Executive — KPI: 75%</div>
                            </div>
                            <div class="w-16 h-2 bg-gray-200 dark:bg-bgDark2 rounded-full overflow-hidden">
                                <div class="h-full bg-amber-500 rounded-full" style="width: 75%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Payroll Summary -->
                    <div class="flex justify-between items-center bg-violet-50 dark:bg-violet-500/10 p-4 rounded-xl border border-violet-100 dark:border-violet-500/20">
                        <span class="font-bold text-gray-700 dark:text-gray-200">{{ __('Total Payroll Bulan Ini') }}</span>
                        <span class="font-black text-xl text-violet-600 dark:text-violet-400">Rp 456.800.000</span>
                    </div>
                </div>
                <!-- Decorative elements behind image -->
                <div class="absolute -bottom-8 -left-8 w-32 h-32 bg-violet-500/20 rounded-full blur-2xl z-0"></div>
            </div>

            <!-- Text on the right -->
            <div class="fade-in">
                <div class="inline-flex items-center gap-2 bg-violet-500/10 border border-violet-500/20 px-3 py-1.5 rounded-full mb-6">
                    <span class="text-[10px] font-bold tracking-widest uppercase text-violet-600 dark:text-violet-400">{{ __('Complete HR Suite') }}</span>
                </div>
                <h2 class="text-3xl md:text-5xl font-black mb-6 text-gray-900 dark:text-white">{{ __('Semua Data Karyawan dalam Satu Genggaman') }}</h2>
                <p class="text-gray-600 dark:text-secondaryText text-lg leading-relaxed mb-8">
                    {{ __('Tidak perlu lagi mengelola spreadsheet yang berantakan. AiWhat HRD menyimpan seluruh data karyawan, riwayat kerja, dokumen penting, dan performa dalam satu database terpusat yang aman dan mudah diakses.') }}
                </p>
                
                <div class="space-y-6">
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 rounded-2xl bg-white dark:bg-violet-500/10 shadow-sm border border-gray-100 dark:border-violet-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-id-card text-violet-500 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-lg mb-2">{{ __('Profil Karyawan Digital') }}</h4>
                            <p class="text-sm text-gray-500 dark:text-secondaryText leading-relaxed">{{ __('Simpan data pribadi, kontak darurat, dokumen kontrak, sertifikasi, dan riwayat jabatan setiap karyawan secara digital dan terenkripsi.') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 rounded-2xl bg-white dark:bg-violet-500/10 shadow-sm border border-gray-100 dark:border-violet-500/20 flex items-center justify-center shrink-0">
                            <i class="fas fa-sitemap text-violet-500 text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 dark:text-white text-lg mb-2">{{ __('Struktur Organisasi Otomatis') }}</h4>
                            <p class="text-sm text-gray-500 dark:text-secondaryText leading-relaxed">{{ __('Buat dan visualisasikan struktur organisasi perusahaan secara otomatis. Atur departemen, divisi, dan hierarki pelaporan dengan drag & drop.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 border-t border-white/5 bg-bgDark1/30 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-96 h-96 bg-violet-500/5 blur-[120px] rounded-full"></div>
    <div class="content-container relative z-10 text-center">
        <h2 class="text-4xl md:text-5xl font-black mb-4">{{ __('Fitur Lengkap Manajemen HRD') }}</h2>
        <p class="text-secondaryText mb-12 max-w-3xl mx-auto">{{ __('Semua tools yang dibutuhkan oleh tim HR profesional untuk mengelola sumber daya manusia dari rekrutmen, penggajian, evaluasi performa, hingga pengembangan karyawan.') }}</p>
        
        <div class="grid md:grid-cols-3 gap-6 text-left">
            <!-- Data Karyawan -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(139,92,246,0.2)] transition-all duration-500 border-violet-500/20">
                <div class="w-12 h-12 bg-violet-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-users text-violet-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Manajemen Data Karyawan') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Database karyawan terpusat dengan profil lengkap: data pribadi, kontrak, jabatan, departemen, dan dokumen pendukung. Semua terorganisir dan mudah dicari.') }}
                </p>
            </div>

            <!-- Jadwal & Shift -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(139,92,246,0.2)] transition-all duration-500 border-violet-500/20">
                <div class="w-12 h-12 bg-violet-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-calendar-check text-violet-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Penjadwalan & Multi-Shift') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Atur jadwal kerja reguler, shift pagi/siang/malam, dan rotasi dengan kalender visual. Notifikasi otomatis dikirim ke karyawan via WhatsApp saat ada perubahan jadwal.') }}
                </p>
            </div>

            <!-- Payroll -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(139,92,246,0.2)] transition-all duration-500 border-violet-500/20">
                <div class="w-12 h-12 bg-violet-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-money-check-alt text-violet-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Payroll & Slip Gaji Digital') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Hitung gaji otomatis berdasarkan kehadiran, lembur, tunjangan, dan potongan. Slip gaji digital dikirim langsung ke WhatsApp setiap karyawan di tanggal gajian.') }}
                </p>
            </div>

            <!-- KPI -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(139,92,246,0.2)] transition-all duration-500 border-violet-500/20">
                <div class="w-12 h-12 bg-violet-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-trophy text-violet-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('KPI & Evaluasi Performa') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Tetapkan target KPI per karyawan atau per tim. Lacak pencapaian secara real-time dengan dashboard visual. Lakukan review performa berkala dengan form evaluasi digital.') }}
                </p>
            </div>

            <!-- Cuti & Izin -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(139,92,246,0.2)] transition-all duration-500 border-violet-500/20">
                <div class="w-12 h-12 bg-violet-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-plane-departure text-violet-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Manajemen Cuti & Izin') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Karyawan mengajukan cuti/izin dari HP. Approval berjenjang otomatis sesuai hierarki organisasi. Saldo cuti terhitung otomatis dan terintegrasi dengan kalender kehadiran.') }}
                </p>
            </div>

            <!-- Notifikasi Template -->
            <div class="card-premium p-6 group hover:shadow-[0_0_30px_rgba(139,92,246,0.2)] transition-all duration-500 border-violet-500/20">
                <div class="w-12 h-12 bg-violet-500/10 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-bell text-violet-500 text-xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">{{ __('Notifikasi WhatsApp Otomatis') }}</h3>
                <p class="text-sm text-secondaryText leading-relaxed">
                    {{ __('Kirim pengingat jadwal, pemberitahuan gajian, reminder cuti, dan pengumuman perusahaan langsung ke WhatsApp karyawan menggunakan template yang bisa dikustomisasi.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Section -->
<section class="py-20 border-t border-gray-200 dark:border-white/5 bg-gray-50 dark:bg-bgDark1/30 relative overflow-hidden">
    <div class="content-container relative z-10">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-black mb-4 text-gray-900 dark:text-white">{{ __('Mengapa Memilih AiWhat HRD?') }}</h2>
            <p class="text-gray-600 dark:text-secondaryText max-w-2xl mx-auto">{{ __('Solusi HRD yang dirancang khusus untuk bisnis Indonesia — dari UMKM hingga enterprise.') }}</p>
        </div>
        
        <div class="grid md:grid-cols-4 gap-6">
            <div class="text-center fade-in">
                <div class="w-20 h-20 bg-violet-500/10 border border-violet-500/20 rounded-3xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-plug text-violet-500 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold mb-3 text-gray-900 dark:text-white">{{ __('Terintegrasi Penuh') }}</h3>
                <p class="text-gray-500 dark:text-secondaryText text-sm leading-relaxed">{{ __('Terhubung langsung dengan modul Absensi, POS, Inventory, dan Akuntansi AiWhat. Data mengalir otomatis tanpa input ulang.') }}</p>
            </div>
            <div class="text-center fade-in">
                <div class="w-20 h-20 bg-violet-500/10 border border-violet-500/20 rounded-3xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-shield-alt text-violet-500 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold mb-3 text-gray-900 dark:text-white">{{ __('Data Aman & Terenkripsi') }}</h3>
                <p class="text-gray-500 dark:text-secondaryText text-sm leading-relaxed">{{ __('Data karyawan sensitif dilindungi dengan enkripsi tingkat enterprise. Akses dibatasi sesuai peran (role-based access control).') }}</p>
            </div>
            <div class="text-center fade-in">
                <div class="w-20 h-20 bg-violet-500/10 border border-violet-500/20 rounded-3xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-mobile-alt text-violet-500 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold mb-3 text-gray-900 dark:text-white">{{ __('Akses dari Mana Saja') }}</h3>
                <p class="text-gray-500 dark:text-secondaryText text-sm leading-relaxed">{{ __('Dashboard HRD bisa diakses dari browser manapun — laptop, tablet, atau smartphone. Tidak perlu install aplikasi apapun.') }}</p>
            </div>
            <div class="text-center fade-in">
                <div class="w-20 h-20 bg-violet-500/10 border border-violet-500/20 rounded-3xl flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-headset text-violet-500 text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold mb-3 text-gray-900 dark:text-white">{{ __('Support Responsif') }}</h3>
                <p class="text-gray-500 dark:text-secondaryText text-sm leading-relaxed">{{ __('Tim support AiWhat siap membantu Anda via WhatsApp. Konsultasi setup, migrasi data, dan training untuk tim HR Anda.') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-12 border-t border-white/5">
    <div class="content-container text-center fade-in">
        <h2 class="text-4xl md:text-6xl font-black mb-6">{{ __('Transformasi HRD Anda Sekarang') }}</h2>
        <p class="text-secondaryText text-xl mb-8 max-w-2xl mx-auto">{{ __('Beralih dari cara manual yang memakan waktu ke sistem HRD digital yang efisien. Mulai kelola karyawan Anda dengan lebih cerdas hari ini.') }}</p>
        <a href="https://wa.me/628112663637" class="contained-button h-20 px-20 text-2xl font-bold btn-glow" style="background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%); border-color: rgba(139, 92, 246, 0.3); box-shadow: 0 10px 25px -5px rgba(139, 92, 246, 0.5); color: white;">
            {{ __('Hubungi Kami Sekarang') }}
        </a>
    </div>
</section>
@endsection
