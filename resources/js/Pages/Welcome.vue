<template>
    <MainLayout></MainLayout>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">{{ __('Beranda Overview') }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item active">{{ __('Selamat Datang') }}, <strong>{{ $page.props.auth.name }}</strong></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Modern Expiry Alert -->
            <div v-if="$page.props.auth.id != 28" class="expiry-alert mb-4 shadow-sm">
                <div class="d-flex align-items-center px-3 py-2">
                    <div class="alert-icon mr-3">
                        <i class="fas fa-exclamation-triangle pulse-animation"></i>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <marquee behavior="scroll" direction="left" scrollamount="6">
                            <span>🚀 <strong>{{ __('PENGUMUMAN PENTING') }}:</strong> {{ __('Aiwhat sekarang bermatamorfosis menjadi Aplikasi Saas dengan lebih dari 15 Modul system, dengan teknologi terbaik, untuk lebih mudah digunakan dan lebih cepat.Untuk bisa menggunakan fitur baru AiWhat, Kamu bisa upgrade ke paket yang lebih tinggi sebelum tanggal') }} <strong>{{ exp }}</strong> {{ __('untuk tetap menikmati layanan kami!') }} 🚀</span>
                        </marquee>
                    </div>
                    <div class="ms-3" v-if="false && isNearExpiry">
                        <button class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm fw-bold"
                            @click="modalPaket = true">
                            {{ __('Perpanjang Sekarang') }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stats Section -->
            <div class="row section-stats">
                <!-- Admin View -->
                <template v-if="$page.props.auth.role_id === 1">
                    <div class="col-xl-2 col-lg-4 col-sm-6 col-6 mb-4">
                        <div class="stat-card card-gradient-blue h-100">
                            <div class="card-content">
                                <div class="icon-box"><i class="fas fa-mobile-alt"></i></div>
                                <div class="stat-info">
                                    <span class="stat-label">{{ __('Jumlah Device') }}</span>
                                    <h2 class="stat-value">{{ deviceCount }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-lg-4 col-sm-6 col-6 mb-4">
                        <div class="stat-card card-gradient-purple h-100">
                            <div class="card-content">
                                <div class="icon-box"><i class="fas fa-users"></i></div>
                                <div class="stat-info">
                                    <span class="stat-label">{{ __('Jumlah User') }}</span>
                                    <h2 class="stat-value">{{ userCount }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-lg-4 col-sm-6 col-6 mb-4">
                        <div class="stat-card card-gradient-emerald h-100">
                            <div class="card-content">
                                <div class="icon-box"><i class="fas fa-brain"></i></div>
                                <div class="stat-info">
                                    <span class="stat-label">{{ __('Setting AI') }}</span>
                                    <h2 class="stat-value">{{ settingAiCount }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-lg-4 col-sm-6 col-6 mb-4">
                        <div class="stat-card card-gradient-orange h-100">
                            <div class="card-content">
                                <div class="icon-box"><i class="fas fa-box-open"></i></div>
                                <div class="stat-info">
                                    <span class="stat-label">{{ __('Jumlah Produk') }}</span>
                                    <h2 class="stat-value">{{ productCount }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-lg-4 col-sm-6 col-6 mb-4">
                        <div class="stat-card card-gradient-indigo h-100">
                            <div class="card-content">
                                <div class="icon-box"><i class="fas fa-wallet"></i></div>
                                <div class="stat-info">
                                    <span class="stat-label">{{ __('Komisi') }}</span>
                                    <h2 class="stat-value">{{ formattedKomisi }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-lg-4 col-sm-6 col-6 mb-4">
                        <div class="stat-card card-gradient-rose h-100">
                            <div class="card-content">
                                <div class="icon-box"><i class="fas fa-link"></i></div>
                                <div class="stat-info">
                                    <span class="stat-label">{{ __('Referral') }}</span>
                                    <h2 class="stat-value">{{ referralCount }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- User View (B2B Focus) -->
                <template v-else>
                    <div class="col-xl-3 col-md-6 col-6 mb-4">
                        <div class="stat-card card-gradient-blue h-100 shadow-sm">
                            <div class="card-content">
                                <div class="icon-box"><i class="fas fa-mobile-alt"></i></div>
                                <div class="stat-info">
                                    <span class="stat-label">{{ __('Device Active') }}</span>
                                    <h2 class="stat-value">{{ deviceCount }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-6 mb-4">
                        <div class="stat-card card-gradient-emerald h-100 shadow-sm">
                            <div class="card-content">
                                <div class="icon-box"><i class="fas fa-brain"></i></div>
                                <div class="stat-info">
                                    <span class="stat-label">{{ __('AI Configs') }}</span>
                                    <h2 class="stat-value">{{ settingAiCount }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-6 mb-4">
                        <div class="stat-card card-gradient-purple h-100 shadow-sm">
                            <div class="card-content">
                                <div class="icon-box"><i class="fas fa-database"></i></div>
                                <div class="stat-info">
                                    <span class="stat-label">{{ __('Data Catalog / KB') }}</span>
                                    <h2 class="stat-value">{{ productCount }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 col-6 mb-4">
                        <div class="stat-card card-gradient-orange h-100 shadow-sm">
                            <div class="card-content">
                                <div class="icon-box"><i class="fas fa-bolt"></i></div>
                                <div class="stat-info">
                                    <span class="stat-label">{{ __('Pesan Terlayani AI') }}</span>
                                    <h2 class="stat-value">{{ pesanTerlayaniAi || 0 }}</h2>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Quick Actions Hub -->
            <div class="row mb-4">
                <div class="col-12">
                    <h5 class="fw-bold mb-3 text-dark d-flex align-items-center">
                        <i class="fas fa-rocket text-primary me-2"></i> {{ __('Quick Actions Hub') }}
                    </h5>
                    <div class="row g-3">
                        <div class="col-xl-3 col-md-6 col-sm-6">
                            <div @click="router.visit('/device')" class="quick-action-card shadow-sm">
                                <div class="action-icon bg-gradient-blue"><i class="fab fa-whatsapp"></i></div>
                                <div class="action-details">
                                    <h6>{{ __('Hubungkan WA') }}</h6>
                                    <p>{{ __('Scan QR untuk aktifkan chatbot.') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-6">
                            <div @click="router.visit('/setting-ai')" class="quick-action-card shadow-sm">
                                <div class="action-icon bg-gradient-emerald"><i class="fas fa-robot"></i></div>
                                <div class="action-details">
                                    <h6>{{ __('Latih AI Baru') }}</h6>
                                    <p>{{ __('Buat instruksi & kepribadian AI.') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-6">
                            <div @click="router.visit('/crm/blast')" class="quick-action-card shadow-sm">
                                <div class="action-icon bg-gradient-orange"><i class="fas fa-paper-plane"></i></div>
                                <div class="action-details">
                                    <h6>{{ __('Kirim Blast Pesan') }}</h6>
                                    <p>{{ __('Kirim massal ke ribuan kontak.') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-6">
                            <div @click="router.visit('/pos')" class="quick-action-card shadow-sm">
                                <div class="action-icon bg-gradient-purple"><i class="fas fa-cash-register"></i></div>
                                <div class="action-details">
                                    <h6>{{ __('Buka Kasir POS') }}</h6>
                                    <p>{{ __('Catat transaksi penjualan offline.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Analytics Chart Section -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div
                            class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center flex-wrap">
                            <h5 class="fw-bold mb-2 mb-md-0"><i class="fas fa-chart-line text-primary me-2"></i> {{ __('Kinerja AI & Interaksi Pesan') }}</h5>
                            <select class="form-select form-select-sm w-auto fw-bold text-secondary border-0 shadow-sm"
                                @change="changeFilter($event.target.value)" :value="currentFilter || '7days'">
                                <option value="today">{{ __('Hari Ini') }}</option>
                                <option value="7days">{{ __('7 Hari Terakhir') }}</option>
                                <option value="30days">{{ __('30 Hari Terakhir') }}</option>
                                <option value="this_month">{{ __('Bulan Ini') }}</option>
                            </select>
                        </div>
                        <div class="card-body p-4" style="min-height: 350px;">
                            <apexchart v-if="computedChartSeries && computedChartSeries.length > 0 && computedChartSeries[0].data.length > 0" :key="'chart-v1-' + (currentFilter || 'default')" type="area" height="300" :options="computedChartOptions"
                                :series="computedChartSeries">
                            </apexchart>
                            <div v-else class="d-flex justify-content-center align-items-center h-100 text-muted">
                                <p>Sedang memuat grafik...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tables Section -->
            <div class="row mt-2">
                <div class="col-lg-6 mb-4">
                    <div class="card modern-table-card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0"><i class="fas fa-list-alt me-2 text-primary"></i> Device Active</h5>
                            <span class="badge bg-soft-primary">Live Status</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <a-table class="modern-antd-table Stripped table-hover" :columns="deviceColumns"
                                    :data-source="deviceData" :pagination="devicePagination"
                                    @change="(pag) => { devicePagination.current = pag.current; devicePagination.pageSize = pag.pageSize; }">
                                    <template #bodyCell="{ column, record, index }">
                                        <template v-if="column.key === 'no'">
                                            <span class="fw-bold">{{ (devicePagination.current - 1) * devicePagination.pageSize + index + 1 }}</span>
                                        </template>

                                        <template v-if="column.key === 'device_id'">
                                            <div class="device-cell">
                                                <small class="text-muted d-block">Server ID: {{ record.server_id }}</small>
                                                <span class="fw-semibold text-dark">{{ record.label || 'Default Label' }}</span>
                                            </div>
                                        </template>

                                        <template v-if="column.key === 'info_device'">
                                            <div class="info-cell">
                                                <div class="d-flex align-items-center">
                                                    <i v-if="record.phone"
                                                        class="fab fa-whatsapp text-success me-2"></i>
                                                    <span class="fw-bold">{{ record.name || 'Menunggu...' }}</span>
                                                </div>
                                                <small class="text-muted">{{ record.phone || 'N/A' }}</small>
                                            </div>
                                        </template>

                                        <template v-if="column.key === 'Action'">
                                            <div v-if="record.exp_status === 1">
                                                <button class="btn btn-primary btn-icon-round shadow-sm"
                                                    title="Scan QR Code" @click="goToScanPage(record.id)">
                                                    <i class="fa fa-qrcode"></i>
                                                </button>
                                            </div>
                                            <span v-else class="text-danger fw-bold"><i class="fa fa-times-circle"></i>
                                                Expired</span>
                                        </template>
                                    </template>
                                </a-table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card modern-table-card shadow-sm h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0"><i class="fas fa-bolt me-2 text-warning"></i> {{ __('Live Activity Feed') }}</h5>
                            <span class="badge bg-soft-emerald text-emerald">{{ __('Real-time') }}</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="activity-feed p-3" style="max-height: 400px; overflow-y: auto;">
                                <div v-if="!activityFeeds || activityFeeds.length === 0"
                                    class="text-center py-4 text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3 text-light"></i>
                                    <p>{{ __('Belum ada aktivitas terbaru.') }}</p>
                                </div>
                                <div v-else v-for="feed in activityFeeds" :key="feed.id"
                                    class="feed-item d-flex align-items-start mb-3 pb-3 border-bottom">
                                    <div
                                        :class="`feed-icon bg-soft-${feed.color} text-${feed.color} rounded-circle p-2 me-3`">
                                        <i :class="feed.icon"></i>
                                    </div>
                                    <div class="feed-content">
                                        <p class="mb-1 text-dark fw-semibold">{{ feed.text }}</p>
                                        <small class="text-muted"><i class="fas fa-clock me-1"></i> {{ feed.time }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Guide Section -->
            <div class="row mt-5 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0 text-primary">
                                <i class="fas fa-lightbulb me-2"></i> {{ __('Mengenal Dashboard Kamu') }}
                            </h5>
                            <p class="text-muted small mt-1">{{ __('Panduan singkat untuk memahami pusat kendali AiWhat') }}</p>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="row g-4">
                                <!-- Guide 1: Stats -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100"
                                        style="background: rgba(59, 130, 246, 0.05); border: 1px dashed rgba(59, 130, 246, 0.2);">
                                        <h6 class="fw-bold mb-2">{{ __('Ringkasan Statistik') }}</h6>
                                        <p class="small text-muted mb-0">
                                            {{ __('Di bagian atas, kamu bisa melihat jumlah HP yang aktif (Devices), konfigurasi AI yang sudah kamu buat, saldo yang kamu miliki, dan total komisi dari referral kamu.') }}
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 2: Device List -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100"
                                        style="background: rgba(16, 185, 129, 0.05); border: 1px dashed rgba(16, 185, 129, 0.2);">
                                        <h6 class="fw-bold mb-2">{{ __('Device Active') }}</h6>
                                        <p class="small text-muted mb-0">
                                            {{ __('Tabel ini menunjukkan HP mana saja yang sedang terhubung. Jika ada tombol') }} <strong>{{ __('Scan QR') }}</strong>, {{ __('artinya HP kamu perlu disambungkan ulang ke sistem.') }}
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 3: AI Config -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100"
                                        style="background: rgba(139, 92, 246, 0.05); border: 1px dashed rgba(139, 92, 246, 0.2);">
                                        <h6 class="fw-bold mb-2">{{ __('AI Configurations') }}</h6>
                                        <p class="small text-muted mb-0">
                                            {{ __('Daftar pengaturan AI yang kamu miliki. Di sini kamu bisa cek model AI apa yang sedang aktif digunakan untuk menjawab pesan pelanggan kamu secara otomatis.') }}
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 4: Expiry Info -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100"
                                        style="background: rgba(245, 158, 11, 0.05); border: 1px dashed rgba(245, 158, 11, 0.2);">
                                        <h6 class="fw-bold mb-2">{{ __('Masa Aktif Layanan') }}</h6>
                                        <p class="small text-muted mb-0">
                                            {{ __('Perhatikan teks berjalan di atas. Itu adalah pengingat masa aktif paket kamu. Jangan lupa perpanjang sebelum jatuh tempo agar asisten AI kamu tidak berhenti bekerja!') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="modalPaket" class="modal-renew-overlay" @click.self="modalPaket = false">
            <div class="modal-renew-dialog animate-slide-in" :class="{ 'single-package': filteredPakets.length === 1 }"
                @click.stop>
                <div class="modal-renew-content">
                    <div class="modal-renew-header">
                        <h4 class="fw-bold mb-0">{{ __('Pilih Paket Perpanjangan') }}</h4>
                        <button class="btn-close-custom" @click="modalPaket = false" type="button">&times;</button>
                    </div>
                    <div class="modal-renew-body p-4">
                        <!-- Promo Narration -->
                        <div class="alert alert-info border-0 rounded-4 shadow-sm mb-4 text-center py-3"
                            style="background: linear-gradient(135deg, #eff6ff, #dbeafe);">
                            <h6 class="fw-bold mb-1 text-primary">🎁 {{ __('Promo Special Bulan Ini!') }}</h6>
                            <p class="mb-0 small fw-semibold text-dark">{{ __('Upgrade bulan ini sampai tgl 20 akan otomatis jadi akun office & dapat menggunakan fitur baru AiWhat.') }}</p>
                        </div>

                        <div class="row g-4 justify-content-center">
                            <!-- Voucher Input -->
                            <div class="col-12 mb-2">
                                <div class="bg-light p-3 rounded-4 border">
                                    <label class="small fw-bold text-secondary mb-2 d-block">Punya Kode Voucher?
                                        (Opsional)</label>
                                    <div class="input-group">
                                        <input type="text" v-model="kodeVoucher"
                                            class="form-control border-end-0 rounded-start-3"
                                            placeholder="Masukkan kode..."
                                            :disabled="isCheckingVoucher || appliedVoucher" @keyup.enter="cekVoucher">
                                        <button class="btn btn-primary rounded-end-3 px-4" type="button"
                                            @click="cekVoucher"
                                            :disabled="isCheckingVoucher || appliedVoucher || !kodeVoucher">
                                            <span v-if="isCheckingVoucher"
                                                class="spinner-border spinner-border-sm me-1"></span>
                                            {{ appliedVoucher ? 'Terpasang' : 'Cek' }}
                                        </button>
                                    </div>
                                    <div v-if="voucherError" class="small text-danger mt-2 fw-semibold px-1">❌ {{ voucherError }}</div>
                                    <div v-if="voucherSuccess" class="small text-success mt-2 fw-semibold px-1">✅ {{ voucherSuccess }}</div>
                                </div>
                            </div>

                            <div :class="filteredPakets.length === 1 ? 'col-12' : 'col-md-6 col-lg-4'"
                                v-for="(paket, index) in filteredPakets" :key="paket.id">
                                <div class="renew-card h-100" :class="'card-style-' + index">
                                    <div class="renew-card-header text-center p-3">
                                        <h5 class="fw-bold text-white mb-0">{{ paket.name }}</h5>
                                    </div>
                                    <div class="renew-card-body p-3 flex-grow-1">
                                        <div class="features-list small mb-3" v-html="paket.description"></div>
                                    </div>
                                    <div class="renew-card-footer p-3 d-grid gap-2">
                                        <button type="button"
                                            @click.stop="handleLangganan(paket.name, paket.id, paket.perbulan, 1)"
                                            class="btn btn-outline-light btn-sm fw-bold action-btn">
                                            {{ getButtonLabel(paket.name, 1, paket.perbulan) }}
                                        </button>
                                        <button type="button"
                                            @click.stop="handleLangganan(paket.name, paket.id, paket.persemester, 6)"
                                            class="btn btn-outline-light btn-sm fw-bold action-btn">
                                            {{ getButtonLabel(paket.name, 6, paket.persemester) }}
                                        </button>
                                        <button type="button"
                                            @click.stop="handleLangganan(paket.name, paket.id, paket.pertahun, 12)"
                                            class="btn btn-light btn-sm fw-bold text-primary action-btn">
                                            {{ getButtonLabel(paket.name, 12, paket.pertahun) }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import { router } from "@inertiajs/vue3";
import Swal from "sweetalert2";

export default {
    components: {
        MainLayout,
    },
    props: [
        "deviceCount",
        "userCount",
        "settingAiCount",
        "productCount",
        "pesanTerlayaniAi",
        "chartData",
        "activityFeeds",
        "devices",
        "aiSettings",
        "referralCount",
        "totalKomisi",
        "exp",
        "pakets",
        "currentFilter"
    ],
    data() {
        return {
            chartKey: 0,
            isLoading: false,
            modalPaket: false,
            devicePagination: {
                current: 1,
                pageSize: 5,
            },
            aiPagination: {
                current: 1,
                pageSize: 5,
            },
            deviceColumns: [
                { title: "No", key: "no", width: '60px' },
                { title: "Device Info", key: "device_id" },
                { title: "Connected To", key: "info_device" },
                { title: "Action", key: "Action", width: '100px', align: 'center' },
            ],
            aiColumns: [
                { title: "No", key: "no", width: '60px' },
                { title: "Configuration Detail", key: "setting_ai" },
            ],
            // Voucher System
            kodeVoucher: '',
            appliedVoucher: null, // { code, amount }
            isCheckingVoucher: false,
            voucherError: '',
            voucherSuccess: '',
            router: router, // to expose router to template
        };
    },
    computed: {
        computedChartSeries() {
            const dataArr = Object.values(this.chartData || {});
            if (dataArr.length === 0) return [];
            return [
                { name: this.__('Pesan Terlayani AI'), data: dataArr.map(d => Number(d.total_ai) || 0) },
                { name: this.__('Pesan Masuk Total'), data: dataArr.map(d => Number(d.total_masuk) || 0) },
                { name: this.__('Pesan Terkirim'), data: dataArr.map(d => Number(d.total_terkirim) || 0) },
                { name: this.__('Pesan Gagal'), data: dataArr.map(d => Number(d.total_gagal) || 0) }
            ];
        },
        computedChartOptions() {
            const dataArr = Object.values(this.chartData || {});
            return {
                chart: {
                    type: 'area',
                    fontFamily: 'inherit',
                    toolbar: { show: false },
                    sparkline: { enabled: false },
                    animations: { 
                        enabled: true,
                        easing: 'easeinout',
                        speed: 800,
                        animateGradually: {
                            enabled: true,
                            delay: 150
                        },
                        dynamicAnimation: {
                            enabled: true,
                            speed: 350
                        }
                    }
                },
                colors: ['#10b981', '#3b82f6', '#8b5cf6', '#ef4444'],
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 3 },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.4,
                        opacityTo: 0.05,
                        stops: [0, 100]
                    }
                },
                tooltip: {
                    theme: 'dark',
                    y: {
                        formatter: (val) => {
                            return val + " " + this.__('pesan')
                        }
                    }
                },
                xaxis: {
                    categories: dataArr.map(d => d.date),
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    labels: { style: { colors: '#64748b' } }
                },
                yaxis: {
                    labels: { style: { colors: '#64748b' } }
                },
                grid: {
                    borderColor: '#f1f5f9',
                    strokeDashArray: 4,
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'right'
                }
            };
        },
        deviceData() { return this.devices || []; },
        aiData() { return this.aiSettings || []; },
        formattedKomisi() {
            if (!this.totalKomisi) return "Rp 0";
            if (typeof this.totalKomisi === 'string' && this.totalKomisi.includes('Rp')) return this.totalKomisi;
            return "Rp " + Number(this.totalKomisi).toLocaleString("id-ID");
        },
        isNearExpiry() {
            if (!this.$page.props.auth.exp_date) return false;
            const expDate = new Date(this.$page.props.auth.exp_date);
            const now = new Date();
            const diffTime = expDate - now;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            // Show if 30 days or less remaining
            return diffDays <= 30;
        },
        filteredPakets() {
            // For renewal modal, only show CURRENT package
            if (!this.pakets) return [];
            const currentProduk = this.$page.props.auth.produk || 'Personal';
            return this.pakets.filter(paket => {
                return paket.name === currentProduk;
            });
        },
        levels() {
            return { 'Personal': 1, 'Office': 2, 'Corporate': 3 };
        }
    },
    methods: {
        changeFilter(value) {
            router.get('/dashboard', { chart_filter: value }, { preserveState: false, preserveScroll: true, replace: true });
        },
        goToScanPage(id) {
            router.visit(`/device/${id}`);
        },
        formatCurrency(value) {
            if (typeof value !== "number") value = parseFloat(value) || 0;
            return "Rp " + Number(value).toLocaleString("id-ID");
        },
        getPaketLevel(name) {
            return this.levels[name] || 0;
        },
        async cekVoucher() {
            if (!this.kodeVoucher) return;

            this.isCheckingVoucher = true;
            this.voucherError = '';
            this.voucherSuccess = '';
            this.appliedVoucher = null;

            try {
                const response = await axios.post('/check-diskon', { kode: this.kodeVoucher });
                if (response.data.success) {
                    this.appliedVoucher = {
                        code: this.kodeVoucher,
                        amount: parseInt(response.data.total_diskon)
                    };
                    this.voucherSuccess = response.data.message;
                }
            } catch (error) {
                this.voucherError = error.response?.data?.message || 'Gagal mengecek voucher.';
                this.kodeVoucher = '';
            } finally {
                this.isCheckingVoucher = false;
            }
        },
        getButtonLabel(paketName, duration, price) {
            const userLevel = this.getPaketLevel(this.$page.props.auth.produk);
            const paketLevel = this.getPaketLevel(paketName);
            const type = paketLevel > userLevel ? 'Upgrade' : 'Perpanjang';
            // Emoji mapping based on duration
            const emojis = { 1: '📦', 6: '🚀', 12: '💎' };
            const emoji = emojis[duration] || '👉';

            return `${emoji} ${type} ${duration} Bulan: ${this.formatCurrency(price)}`;
        },
        handleLangganan(name, id, harga, metode) {
            const uniqueCode = Math.floor(Math.random() * 900) + 100; // 100 - 999
            let totalHarga = harga + uniqueCode;

            // Apply discount if exists
            let discountText = "";
            if (this.appliedVoucher) {
                totalHarga = (harga - this.appliedVoucher.amount) + uniqueCode;
                discountText = `<br><span class="text-success fw-bold">Potongan Voucher: -${this.formatCurrency(this.appliedVoucher.amount)}</span>`;
            }

            console.log('Action called for:', { name, id, totalHarga, metode });

            const userLevel = this.getPaketLevel(this.$page.props.auth.produk);
            const paketLevel = this.getPaketLevel(name);
            const actionType = paketLevel > userLevel ? 'UPGRADE' : 'PERPANJANGAN';
            const actionText = paketLevel > userLevel ? 'Upgrade ke' : 'Perpanjang paket';

            Swal.fire({
                title: `Konfirmasi ${actionType}`,
                html: `Anda akan melakukan <b>${actionText} ${name}</b><br>Durasi: <b>${metode} Bulan</b>${discountText}<br>Harga Akhir: <b>${this.formatCurrency(totalHarga)}</b><br><small class="text-muted">(Termasuk kode unik: ${uniqueCode})</small>`,
                icon: "info",
                showCancelButton: true,
                confirmButtonColor: paketLevel > userLevel ? "#10b981" : "#3b82f6", // Green for Upgrade, Blue for Renew
                confirmButtonText: `Ya, ${actionType} Sekarang`,
                cancelButtonText: "Batal",
                target: 'body'
            }).then((result) => {
                if (result.isConfirmed) {
                    router.post("/langganan", {
                        id: id,
                        harga: harga, // Base price
                        total_bayar: totalHarga, // Final price after discount + unique code
                        kode_diskon: this.appliedVoucher?.code || null,
                        metode: metode,
                    }, {
                        onSuccess: (page) => {
                            const snapToken = page.props.flash?.snap_token;
                            if (snapToken) {
                                window.snap.pay(snapToken, {
                                    onSuccess: (result) => {
                                        Swal.fire("Berhasil!", "Pembayaran berhasil. Layanan Anda telah diperpanjang.", "success").then(() => {
                                            window.location.reload();
                                        });
                                    },
                                    onPending: (result) => {
                                        Swal.fire("Pending", "Pembayaran Anda sedang menunggu. Segera selesaikan pembayaran agar layanan aktif kembali.", "info");
                                    },
                                    onError: (result) => {
                                        Swal.fire("Gagal", "Pembayaran gagal diproses.", "error");
                                    }
                                });
                            }
                        }
                    });
                }
            });
        }
    },
    mounted() {
        console.log('Welcome Page Loaded, filter:', this.currentFilter);
        router.on("start", () => { this.isLoading = true; });
        router.on("finish", () => { this.isLoading = false; });
    }
};
</script>

<style scoped>
/* Main Dashboard Wrapper */
.dashboard-modern {
    background-color: #f8f9fa;
    min-height: 100vh;
}

/* Typography Enhancements */
.text-gradient {
    background: linear-gradient(45deg, #4e54c8, #8f94fb);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}

.text-emerald {
    color: #10b981 !important;
}

/* Expiry Alert (Glassmorphism inspired) */
.expiry-alert {
    background: rgba(255, 255, 255, 0.82);
    border-left: 5px solid #ef4444;
    border-radius: 12px;
    backdrop-filter: blur(8px);
    overflow: hidden;
}

.alert-icon {
    font-size: 1.5rem;
    color: #ef4444;
    padding-right: 15px;
}

/* Stat Cards Styling */
.stat-card {
    border: none;
    border-radius: 16px;
    padding: 24px;
    color: white;
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 150px;
    height: 150px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

/* Quick Actions Hub Styling */
.quick-action-card {
    background: #ffffff;
    border: 1px solid rgba(226, 232, 240, 0.8);
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.quick-action-card:hover {
    transform: translateY(-5px);
    border-color: rgba(59, 130, 246, 0.3);
    box-shadow: 0 12px 24px -5px rgba(59, 130, 246, 0.15) !important;
}

.action-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: white;
    flex-shrink: 0;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

.action-details h6 {
    font-weight: 700;
    margin-bottom: 4px;
    color: #1e293b;
    font-size: 14px;
}

.action-details p {
    font-size: 11px;
    color: #64748b;
    margin: 0;
    line-height: 1.3;
}

.card-content {
    display: flex;
    align-items: center;
    position: relative;
    z-index: 1;
}

.icon-box {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-right: 18px;
}

.stat-info {
    flex-grow: 1;
}

.stat-label {
    font-size: 0.85rem;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.5px;
    opacity: 0.9;
    display: block;
    margin-bottom: 4px;
}

.stat-value {
    font-size: 1.5rem;
    font-weight: 800;
    margin: 0;
}

/* Gradient Variants */
.card-gradient-blue {
    background: linear-gradient(135deg, #1e3a8a, #3b82f6);
}

.card-gradient-purple {
    background: linear-gradient(135deg, #581c87, #a855f7);
}

.card-gradient-emerald {
    background: linear-gradient(135deg, #064e3b, #10b981);
}

.card-gradient-orange {
    background: linear-gradient(135deg, #7c2d12, #f97316);
}

.card-gradient-indigo {
    background: linear-gradient(135deg, #312e81, #6366f1);
}

.card-gradient-rose {
    background: linear-gradient(135deg, #881337, #f43f5e);
}

.bg-gradient-blue {
    background: linear-gradient(135deg, #1e3a8a, #3b82f6);
}

.bg-gradient-purple {
    background: linear-gradient(135deg, #581c87, #a855f7);
}

.bg-gradient-emerald {
    background: linear-gradient(135deg, #064e3b, #10b981);
}

.bg-gradient-orange {
    background: linear-gradient(135deg, #7c2d12, #f97316);
}

/* Table Section Styling */
.modern-table-card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
}

.modern-table-card .card-header {
    background-color: #fff;
    border-bottom: 1px solid #f1f5f9;
    padding: 20px 24px;
}

.bg-soft-primary {
    background-color: #e0e7ff;
    color: #4338ca;
    font-weight: 600;
}

.bg-soft-emerald {
    background-color: #d1fae5;
    color: #065f46;
    font-weight: 600;
}

.btn-icon-round {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
}

/* Ant Design Table Customization */
:deep(.modern-antd-table .ant-table-thead > tr > th) {
    background-color: #f8fafc;
    font-weight: 700;
    color: #475569;
    border-bottom: 2px solid #e2e8f0;
}

:deep(.modern-antd-table .ant-table-tbody > tr > td) {
    padding: 16px 24px;
}

/* Animations */
.pulse-animation {
    animation: pulse-red 2s infinite;
}

@keyframes pulse-red {
    0% {
        transform: scale(0.95);
        opacity: 0.7;
    }

    50% {
        transform: scale(1.1);
        opacity: 1;
    }

    100% {
        transform: scale(0.95);
        opacity: 0.7;
    }
}

/* Mobile Responsive Adjustments */
@media (max-width: 768px) {
    .page-header {
        text-align: left;
        margin-bottom: 20px !important;
    }

    .stat-card {
        padding: 12px 10px;
        margin-bottom: 12px !important;
        border-radius: 12px;
    }

    .stat-card::before {
        width: 80px;
        height: 80px;
    }

    .icon-box {
        width: 32px;
        height: 32px;
        font-size: 14px;
        margin-right: 8px;
        border-radius: 8px;
    }

    .stat-label {
        font-size: 0.65rem;
        margin-bottom: 2px;
    }

    .stat-value {
        font-size: 1.05rem;
    }

    .text-gradient {
        font-size: 1.4rem;
    }

    .content.container-fluid {
        padding-left: 10px;
        padding-right: 10px;
    }

    .section-stats .row {
        margin-left: -5px;
        margin-right: -5px;
    }

    .section-stats [class*="col-"] {
        padding-left: 5px;
        padding-right: 5px;
    }
}

/* Renewal Modal Styling - LOWERED Z-INDEX */
.modal-renew-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.7);
    backdrop-filter: blur(8px);
    z-index: 1040;
    /* Standard bootstrap modal level */
    display: flex;
    align-items: flex-start;
    /* Change from center to allow scrolling from top */
    justify-content: center;
    padding: 20px;
    overflow-y: auto;
    /* Enable overlay scrolling if modal is too tall */
}

.modal-renew-dialog {
    width: 100%;
    max-width: 900px;
    z-index: 1041;
}

/* Adjust dialog width if only 1 package */
.modal-renew-dialog.single-package {
    max-width: 450px;
}

.modal-renew-content {
    background: #fff;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    max-height: 100%;
    /* Take full available height in flex container */
    display: flex;
    flex-direction: column;
}

.modal-renew-body {
    overflow-y: auto;
    /* Make body scrollable */
    max-height: calc(90vh - 100px);
    /* Leave room for header */
}

.modal-renew-header {
    background: #f8fafc;
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.btn-close-custom {
    background: none;
    border: none;
    font-size: 2rem;
    line-height: 1;
    color: #94a3b8;
    cursor: pointer;
    padding: 0;
}

.btn-close-custom:hover {
    color: #1e293b;
}

.renew-card {
    border-radius: 16px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    color: white;
    transition: transform 0.3s;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
}

.renew-card:hover {
    transform: translateY(-5px);
}

.card-style-0 {
    background: linear-gradient(135deg, #f59e0b, #d97706);
}

.card-style-1 {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
}

.card-style-2 {
    background: linear-gradient(135deg, #10b981, #059669);
}

.renew-card-header {
    background: rgba(0, 0, 0, 0.1);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.features-list {
    opacity: 0.9;
}

.renew-card-footer {
    background: rgba(0, 0, 0, 0.05);
}

.action-btn {
    cursor: pointer !important;
}

.animate-slide-in {
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from {
        transform: translateY(30px);
        opacity: 0;
    }

    to {
        transform: translateY(0);
        opacity: 1;
    }
}
</style>
