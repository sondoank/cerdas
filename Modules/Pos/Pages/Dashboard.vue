<template>
    <Head title="Dashboard Kasir POS" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper" style="background: #0f172a; min-height: 100vh;">
        <div class="pos-admin-container" style="min-height: calc(100vh - 60px);">
            <!-- Header -->
            <div class="admin-header d-flex flex-wrap align-items-center justify-content-between mb-4">
                <div class="header-left d-flex align-items-center gap-3">
                    <div class="header-icon">
                        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="header-title text-white mb-0">Dashboard Kasir</h1>
                        <p class="header-sub text-muted mb-0">Ringkasan transaksi kasir dan pesanan</p>
                    </div>
                </div>
                
                <div class="d-flex align-items-center gap-2 mt-3 mt-md-0">
                    <select v-model="selectedRange" @change="fetchData" class="form-select form-select-sm bg-dark text-white border-secondary fw-bold shadow-sm ms-2" style="width: auto;">
                        <option value="today">Hari Ini</option>
                        <option value="yesterday">Kemarin</option>
                        <option value="7days">7 Hari Terakhir</option>
                        <option value="30days">30 Hari Terakhir</option>
                    </select>
                </div>
            </div>

            <!-- Loader -->
            <div v-if="loading" class="d-flex justify-content-center align-items-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>

            <div v-else>
                <!-- AI Insight Card -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-0 rounded-4 shadow-sm" style="background: linear-gradient(135deg, rgba(30, 41, 59, 0.9), rgba(15, 23, 42, 0.9)); border: 1px solid rgba(139, 92, 246, 0.3) !important;">
                            <div class="card-body p-4 d-flex align-items-start gap-3">
                                <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-none d-md-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                    <i class="fas fa-magic text-primary fs-4"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h5 class="fw-bold text-white mb-0">{{ __('ai.insight_title', 'AI Business Insight') }}</h5>
                                        <button @click="generateAiInsight" class="btn btn-sm btn-outline-primary rounded-pill px-3" :disabled="loadingAi">
                                            <span v-if="loadingAi"><i class="fas fa-spinner fa-spin me-1"></i> {{ __('ai.analyzing', 'Menganalisis...') }}</span>
                                            <span v-else><i class="fas fa-sync-alt me-1"></i> {{ __('ai.refresh', 'Perbarui') }}</span>
                                        </button>
                                    </div>
                                    <div v-if="aiInsight" class="text-white opacity-75 lh-lg" style="font-size: 0.95rem;">
                                        {{ aiInsight }}
                                    </div>
                                    <div v-else class="text-white opacity-50 fst-italic">
                                        {{ __('ai.insight_empty', 'Klik perbarui untuk mendapatkan analisis cerdas dari data hari ini.') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KPI Cards -->
                <div class="row g-3 mb-4">
                    <!-- Revenue -->
                    <div class="col-md-6 col-lg-3">
                        <div class="kpi-card p-3 rounded-4 shadow-sm border-0 position-relative overflow-hidden h-100" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255,255,255,0.05) !important;">
                            <div class="position-absolute" style="top:-20px; right:-20px; opacity:0.03; color: white;">
                                <i class="fas fa-wallet" style="font-size: 8rem;"></i>
                            </div>
                            <div class="fw-bold mb-1 small text-uppercase" style="color: #94a3b8;">Total Omzet</div>
                            <h3 class="fw-bolder mb-1 text-white">{{ formatCurrency(summary.revenue.value) }}</h3>
                            <div class="d-flex align-items-center gap-1 small fw-bold" :class="summary.revenue.growth >= 0 ? 'text-success' : 'text-danger'">
                                <i class="fas" :class="summary.revenue.growth >= 0 ? 'fa-arrow-up' : 'fa-arrow-down'"></i>
                                <span>{{ Math.abs(summary.revenue.growth) }}%</span>
                                <span class="fw-normal ms-1" style="color: #64748b;">vs periode sblmnya</span>
                            </div>
                        </div>
                    </div>
                    <!-- Transactions -->
                    <div class="col-md-6 col-lg-3">
                        <div class="kpi-card p-3 rounded-4 shadow-sm border-0 position-relative overflow-hidden h-100" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255,255,255,0.05) !important;">
                            <div class="position-absolute" style="top:-20px; right:-20px; opacity:0.03; color: white;">
                                <i class="fas fa-receipt" style="font-size: 8rem;"></i>
                            </div>
                            <div class="fw-bold mb-1 small text-uppercase" style="color: #94a3b8;">Jumlah Transaksi</div>
                            <h3 class="fw-bolder mb-1 text-white">{{ summary.transactions.value }}</h3>
                            <div class="d-flex align-items-center gap-1 small fw-bold" :class="summary.transactions.growth >= 0 ? 'text-success' : 'text-danger'">
                                <i class="fas" :class="summary.transactions.growth >= 0 ? 'fa-arrow-up' : 'fa-arrow-down'"></i>
                                <span>{{ Math.abs(summary.transactions.growth) }}%</span>
                                <span class="fw-normal ms-1" style="color: #64748b;">vs periode sblmnya</span>
                            </div>
                        </div>
                    </div>
                    <!-- Average -->
                    <div class="col-md-6 col-lg-3">
                        <div class="kpi-card p-3 rounded-4 shadow-sm border-0 position-relative overflow-hidden h-100" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255,255,255,0.05) !important;">
                            <div class="position-absolute" style="top:-20px; right:-20px; opacity:0.03; color: white;">
                                <i class="fas fa-chart-line" style="font-size: 8rem;"></i>
                            </div>
                            <div class="fw-bold mb-1 small text-uppercase" style="color: #94a3b8;">Rata-rata Transaksi</div>
                            <h3 class="fw-bolder mb-1 text-white">{{ formatCurrency(summary.average.value) }}</h3>
                            <div class="d-flex align-items-center gap-1 small fw-bold" :class="summary.average.growth >= 0 ? 'text-success' : 'text-danger'">
                                <i class="fas" :class="summary.average.growth >= 0 ? 'fa-arrow-up' : 'fa-arrow-down'"></i>
                                <span>{{ Math.abs(summary.average.growth) }}%</span>
                                <span class="fw-normal ms-1" style="color: #64748b;">vs periode sblmnya</span>
                            </div>
                        </div>
                    </div>
                    <!-- Customers -->
                    <div class="col-md-6 col-lg-3">
                        <div class="kpi-card p-3 rounded-4 shadow-sm border-0 position-relative overflow-hidden h-100" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255,255,255,0.05) !important;">
                            <div class="position-absolute" style="top:-20px; right:-20px; opacity:0.03; color: white;">
                                <i class="fas fa-users" style="font-size: 8rem;"></i>
                            </div>
                            <div class="fw-bold mb-1 small text-uppercase" style="color: #94a3b8;">Pelanggan Unik</div>
                            <h3 class="fw-bolder mb-1 text-white">{{ summary.customers.value }}</h3>
                            <div class="small" style="color: #64748b;">Berdasarkan No. WA tercatat</div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row g-3 mb-4">
                    <!-- Line Chart Revenue -->
                    <div class="col-lg-8">
                        <div class="card border-0 rounded-4 shadow-sm h-100" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255,255,255,0.05) !important;">
                            <div class="card-body">
                                <h6 class="fw-bold text-white mb-3">Grafik Penjualan ({{ periodLabel }})</h6>
                                <apexchart v-if="chartData.length" type="area" height="300" :options="lineChartOptions" :series="lineChartSeries"></apexchart>
                                <div v-else class="text-center py-5" style="color: #64748b;">
                                    <i class="fas fa-chart-bar fs-2 mb-2 opacity-50"></i>
                                    <p>Belum ada data penjualan pada periode ini.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Donut Chart Channels -->
                    <div class="col-lg-4">
                        <div class="card border-0 rounded-4 shadow-sm h-100" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255,255,255,0.05) !important;">
                            <div class="card-body">
                                <h6 class="fw-bold text-white mb-3">Sumber Pesanan</h6>
                                <apexchart v-if="channelData.length" type="donut" height="300" :options="donutChartOptions" :series="donutChartSeries"></apexchart>
                                <div v-else class="text-center py-5" style="color: #64748b;">
                                    <i class="fas fa-chart-pie fs-2 mb-2 opacity-50"></i>
                                    <p>Belum ada data pesanan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top Items Row -->
                <div class="row g-3">
                    <div class="col-lg-6">
                        <div class="card border-0 rounded-4 shadow-sm h-100" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255,255,255,0.05) !important;">
                            <div class="card-body">
                                <h6 class="fw-bold text-white mb-3"><i class="fas fa-trophy text-warning me-2"></i> 10 Menu Terlaris</h6>
                                <div v-if="topItems.length === 0" class="text-center py-4" style="color: #64748b;">Belum ada data penjualan</div>
                                <div v-else class="table-responsive">
                                    <table class="table table-borderless table-sm align-middle">
                                        <thead class="small border-bottom" style="color: #94a3b8; border-color: rgba(255,255,255,0.1) !important;">
                                            <tr>
                                                <th>Nama Item</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-end">Omzet</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(item, index) in topItems" :key="index">
                                                <td class="fw-bold text-white">{{ item.name }}</td>
                                                <td class="text-center"><span class="badge" style="background: rgba(255,255,255,0.1); color: #fff;">{{ item.qty }}</span></td>
                                                <td class="text-end text-success fw-bold">{{ formatCurrency(item.revenue) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="card border-0 rounded-4 shadow-sm h-100" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255,255,255,0.05) !important;">
                            <div class="card-body">
                                <h6 class="fw-bold text-white mb-3"><i class="fas fa-arrow-trend-down text-danger me-2"></i> Menu Paling Sedikit Dipesan</h6>
                                <div v-if="bottomItems.length === 0" class="text-center py-4" style="color: #64748b;">Belum ada data penjualan</div>
                                <div v-else class="table-responsive">
                                    <table class="table table-borderless table-sm align-middle">
                                        <thead class="small border-bottom" style="color: #94a3b8; border-color: rgba(255,255,255,0.1) !important;">
                                            <tr>
                                                <th>Nama Item</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-end">Omzet</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(item, index) in bottomItems" :key="index">
                                                <td class="fw-bold text-white">{{ item.name }}</td>
                                                <td class="text-center"><span class="badge" style="background: rgba(255,255,255,0.1); color: #fff;">{{ item.qty }}</span></td>
                                                <td class="text-end text-success fw-bold">{{ formatCurrency(item.revenue) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Edukasi & Panduan Banner -->
                <div class="mt-5 mb-4 p-4 rounded-4 shadow-sm" style="background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.9)); border: 1px solid rgba(250, 204, 21, 0.3);">
                    <div class="d-flex align-items-start justify-content-between gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <div class="flex-shrink-0 shadow-sm"
                                style="width: 40px; height: 40px; border-radius: 12px; background: rgba(250, 204, 21, 0.15); border: 1px solid rgba(250, 204, 21, 0.3); display: flex; align-items: center; justify-content: center; color: #facc15;">
                                <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 11a4 4 0 100-8 4 4 0 000 8zm-6 2a4 4 0 100-8 4 4 0 000 8zm12 0a4 4 0 100-8 4 4 0 000 8zm-6 2c-3.31 0-10 1.66-10 5v2h20v-2c0-3.34-6.69-5-10-5zm-8-3c-.26 0-.52.01-.78.04 1.34 1.25 2.78 3.01 2.78 4.96v3h-4v-3c0-3.34 3.69-5 7-5z" />
                                    <path d="M22 17c0-1.95-1.44-3.71-2.78-4.96.26-.03.52-.04.78-.04 3.31 0 7 1.66 7 5v3h-4v-3z" />
                                </svg>
                            </div>
                            <div>
                                <div style="background: rgba(250, 204, 21, 0.2); color: #facc15; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 6px; display: inline-block; margin-bottom: 8px; letter-spacing: 0.5px;">
                                    EDUKASI & PANDUAN
                                </div>
                                <h2 style="color: #facc15; font-size: 18px; font-weight: 700; margin-bottom: 8px;">
                                    Dashboard Kasir
                                </h2>
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <button type="button" @click="showGuide = !showGuide" class="btn fw-bold d-flex align-items-center justify-content-center p-0"
                                style="background: transparent; color: #facc15; border: none; box-shadow: none;">
                                <svg :style="{ transform: showGuide ? 'rotate(180deg)' : 'rotate(0)' }" style="transition: transform 0.3s;" width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Expanded Content -->
                    <div v-show="showGuide" class="mt-4 pt-4" style="border-top: 1px solid rgba(255,255,255,0.1); color: #e2e8f0; font-size: 14px; line-height: 1.6;">
                        <p>Halaman Dashboard Kasir ini ibarat <span class="badge bg-info-light text-info px-2 py-0">"Buku Rapor"</span> atau <span class="badge bg-danger-light text-danger px-2 py-0">"Monitor Detak Jantung"</span> untuk bisnis Anda. Di sini, Anda bisa melihat seberapa <span class="text-success fw-bold">sehat</span> dan seberapa <span class="text-warning fw-bold">ramai</span> toko/kafe Anda berjalan pada hari ini atau pada hari-hari sebelumnya.</p>
                        <p>Semua angka dan grafik di halaman ini dihitung <span class="text-purple fw-bold">secara otomatis</span> oleh sistem, jadi Anda tidak perlu lagi repot merekap nota secara manual.</p>
                        <p>Berikut adalah rincian lengkap isi dari halaman Dashboard Kasir ini dengan bahasa yang sangat sederhana:</p>
                        
                        <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="far fa-calendar-alt me-2"></i>1. Filter Waktu (Pojok Kanan Atas)</h5>
                        <p>Di pojok kanan atas, ada tombol pilihan waktu (contoh: <span class="text-warning">"Hari Ini"</span>). Jika Anda mengkliknya, Anda bisa melihat data penjualan untuk Hari Ini, Kemarin, 7 Hari Terakhir, atau 30 Hari Terakhir. Semua data di bawahnya akan otomatis berubah menyesuaikan waktu yang Anda pilih.</p>

                        <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-robot text-purple me-2"></i>2. AI Business Insight (Asisten Pintar)</h5>
                        <p>Ini adalah asisten virtual pintar Anda! Daripada Anda pusing membaca angka-angka, cukup klik tombol <span class="text-success">"Perbarui"</span>, maka sistem AI (Kecerdasan Buatan) akan membaca semua data penjualan Anda dan memberikan kesimpulan berupa kata-kata layaknya seorang konsultan bisnis. Misalnya AI akan bilang: <span class="text-info fw-bold">"Penjualan hari ini naik 20% karena menu Kopi Susu sangat laris, sebaiknya perbanyak stok susu besok."</span></p>
                        
                        <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-th-large me-2"></i>3. Empat Kotak Angka Utama (Ringkasan Cepat)</h5>
                        <p>Di bawah AI, ada 4 kotak besar yang langsung menunjukkan nyawa bisnis Anda:</p>
                        <ul class="mb-4 ps-3" style="list-style-type: none;">
                            <li class="mb-2"><i class="fas fa-money-bill-wave text-success me-2"></i><strong class="text-white">Total Omzet:</strong> Jumlah total uang (kotor) yang berhasil masuk ke laci kasir atau rekening Anda pada periode tersebut. Di bawahnya juga ada indikator panah <span class="text-success">hijau</span>/<span class="text-danger">merah</span> yang menunjukkan apakah omzet Anda naik atau turun dibanding hari/periode sebelumnya.</li>
                            <li class="mb-2"><i class="fas fa-receipt text-info me-2"></i><strong class="text-white">Jumlah Transaksi:</strong> Ini menunjukkan berapa kali mesin kasir mencetak struk, atau dengan kata lain, berapa banyak rombongan/pelanggan yang melakukan pembayaran.</li>
                            <li class="mb-2"><i class="fas fa-calculator text-warning me-2"></i><strong class="text-white">Rata-rata Transaksi:</strong> Ini adalah rata-rata uang yang dihabiskan oleh satu pelanggan saat jajan di tempat Anda. (Dihitung dari Total Omzet dibagi Jumlah Transaksi).</li>
                            <li class="mb-2"><i class="fas fa-users text-purple me-2"></i><strong class="text-white">Pelanggan Unik:</strong> Angka ini menunjukkan berapa banyak "Orang Berbeda" yang datang berbelanja. Sistem mengenali ini dari Nomor WhatsApp pelanggan yang diinput di kasir. Jadi kalau si Budi belanja 3 kali dalam sehari, Budi hanya akan dihitung sebagai 1 Pelanggan Unik.</li>
                        </ul>
                        
                        <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-chart-line me-2"></i>4. Grafik Penjualan</h5>
                        <p>Ini adalah grafik garis (seperti grafik detak jantung) yang menunjukkan pergerakan penjualan Anda dari jam ke jam (jika melihat data 'Hari Ini') atau dari hari ke hari (jika melihat data '7 Hari Terakhir'). Grafik ini sangat berguna untuk melihat di <span class="text-warning fw-bold">jam berapa atau hari apa toko Anda paling ramai</span>.</p>
                        
                        <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-chart-pie me-2"></i>5. Sumber Pesanan (Diagram Lingkaran)</h5>
                        <p>Diagram berbentuk seperti donat ini menunjukkan dari mana saja pelanggan Anda memesan. Anda bisa langsung tahu mana yang lebih besar persentasenya: Apakah pelanggan lebih suka pesan <span class="text-info fw-bold">langsung di depan meja kasir</span>, atau lebih suka pesan <span class="text-purple fw-bold">mandiri lewat HP (QR E-Menu di meja)</span>.</p>
                        
                        <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-trophy text-warning me-2"></i>6. 10 Menu Terlaris (Piala Kuning)</h5>
                        <p>Ini adalah daftar <span class="text-warning fw-bold">"Bintang Utama"</span> di toko Anda. Tabel ini akan mengurutkan 10 makanan atau minuman yang <span class="text-success fw-bold">paling sering dibeli</span> oleh pelanggan. Anda bisa melihat total porsi (Qty) yang terjual dan seberapa besar uang (Omzet) yang dihasilkan dari menu tersebut. <span class="text-danger fw-bold">Menu-menu ini harus selalu Anda pastikan stok bahan bakunya aman!</span></p>

                        <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-arrow-down text-danger me-2"></i>7. Menu Paling Sedikit Dipesan (Panah Merah)</h5>
                        <p>Ini kebalikannya dari menu terlaris. Tabel ini menunjukkan makanan atau minuman apa saja yang <span class="text-danger fw-bold">paling tidak laku atau jarang sekali dipesan</span> oleh pelanggan. Data ini sangat penting bagi pemilik bisnis untuk mengambil keputusan: Apakah menu ini harus dihapus saja dari daftar, atau harus diberi <span class="text-info fw-bold">diskon promo</span> agar orang mau mencoba membelinya.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import VueApexCharts from 'vue3-apexcharts';
import axios from 'axios';
import Swal from 'sweetalert2';

const props = defineProps({
    settings: Object,
    summary: Object,
    chartData: Array,
    channelData: Array,
    topItems: Array,
    bottomItems: Array,
    range: String,
    periodLabel: String
});

const selectedRange = ref(props.range);
const loading = ref(false);
const aiInsight = ref('');
const loadingAi = ref(false);
const showGuide = ref(false);

const fetchData = () => {
    loading.value = true;
    router.get('/pos', { range: selectedRange.value }, {
        preserveState: true,
        preserveScroll: true,
        onFinish: () => loading.value = false
    });
};

const generateAiInsight = async () => {
    loadingAi.value = true;
    try {
        const response = await axios.post(route('pos.ai.dashboard_insight'), {
            revenue: props.summary.revenue.value,
            transactions: props.summary.transactions.value,
            topItems: props.topItems,
            bottomItems: props.bottomItems
        });
        
        if (response.data.success) {
            aiInsight.value = response.data.insight;
        }
    } catch (error) {
        let msg = error.response?.data?.error || 'Gagal memuat AI Insight';
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: msg,
            background: '#1e293b',
            color: '#fff',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        loadingAi.value = false;
    }
};

const formatCurrency = (val) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(val || 0);
};

// Line Chart Config (Vue ApexCharts)
const lineChartSeries = computed(() => {
    return [{
        name: 'Omzet',
        data: props.chartData.map(d => d.value)
    }];
});

const lineChartOptions = computed(() => {
    return {
        theme: { mode: 'dark' },
        chart: { type: 'area', toolbar: { show: false }, fontFamily: 'inherit', background: 'transparent' },
        colors: ['#4f46e5'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.1,
                stops: [0, 90, 100]
            }
        },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 3 },
        xaxis: {
            categories: props.chartData.map(d => d.label),
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        yaxis: {
            labels: {
                formatter: (value) => {
                    if (value >= 1000000) return (value / 1000000).toFixed(1) + 'M';
                    if (value >= 1000) return (value / 1000).toFixed(0) + 'K';
                    return value;
                }
            }
        },
        grid: { borderColor: '#f1f1f1', strokeDashArray: 4 },
        tooltip: {
            y: { formatter: (val) => formatCurrency(val) }
        }
    };
});

// Donut Chart Config
const donutChartSeries = computed(() => {
    return props.channelData.map(d => d.value);
});

const donutChartOptions = computed(() => {
    return {
        theme: { mode: 'dark' },
        chart: { type: 'donut', fontFamily: 'inherit', background: 'transparent' },
        labels: props.channelData.map(d => d.label),
        colors: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4', '#64748b'],
        dataLabels: { enabled: true, formatter: (val) => val.toFixed(0) + '%' },
        legend: { position: 'bottom' },
        stroke: { show: false },
        plotOptions: {
            pie: {
                donut: {
                    size: '70%',
                    labels: {
                        show: true,
                        name: { show: true },
                        value: { show: true, formatter: (val) => val + ' trx' },
                        total: { show: true, label: 'Total', formatter: () => props.summary.transactions.value + ' trx' }
                    }
                }
            }
        }
    };
});
</script>

<script>
export default {
    components: {
        apexchart: VueApexCharts
    }
}
</script>

<style scoped>
.pos-admin-container {
    padding: 20px;
    max-width: 1400px;
    margin: 0 auto;
}

.admin-header {
    background: transparent;
    padding: 10px 0;
}

.header-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);
}

.kpi-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.kpi-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1) !important;
}

/* Scrollbar table */
.table-responsive::-webkit-scrollbar {
    height: 6px;
}
.table-responsive::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
}
.table-responsive::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
@media (max-width: 767px) {
    .page-title { font-size: 1.15rem !important; margin-bottom: 0.5rem !important; }
    .card .fs-5 { font-size: 1.1rem !important; }
    .card h5.fw-bold, .card .h5.fw-bold { font-size: 1.05rem !important; margin-bottom: 0.25rem !important; }
    .card p.small, .card .small.text-muted, p.small, .text-muted.small { font-size: 0.75rem !important; line-height: 1.3 !important; }
    .card h6.fw-semibold { font-size: 0.7rem !important; }
    .badge { font-size: 0.65rem !important; padding: 0.25rem 0.5rem !important; }
    .small { font-size: 0.75rem !important; }
    td, th { font-size: 0.8rem !important; padding: 0.5rem !important; }
    .btn { font-size: 0.8rem !important; padding: 0.4rem 0.8rem !important; }
    .btn-sm { font-size: 0.7rem !important; padding: 0.25rem 0.5rem !important; }
    .form-label { font-size: 0.8rem !important; margin-bottom: 0.25rem !important; }
    .form-control, .form-select { font-size: 0.85rem !important; padding: 0.4rem 0.75rem !important; }
    h5, .h5 { font-size: 1.05rem !important; }
    h6, .h6 { font-size: 0.9rem !important; }
    .card { margin-bottom: 0.75rem !important; }
    .card-body { padding: 1rem !important; }
    .mb-4, .my-4 { margin-bottom: 1rem !important; }
    .mb-3, .my-3 { margin-bottom: 0.75rem !important; }
    .mt-4, .my-4 { margin-top: 1rem !important; }
    .mt-3, .my-3 { margin-top: 0.75rem !important; }
    .p-3 { padding: 0.75rem !important; }
    .p-4 { padding: 1rem !important; }
}
</style>
