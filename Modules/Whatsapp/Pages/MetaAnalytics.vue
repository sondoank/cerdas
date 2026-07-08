<script setup>
import { Head, usePage } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref, computed } from 'vue';
import VueApexCharts from "vue3-apexcharts";

const props = defineProps({
    stats: Object,
    daily: Array,
    health: Object
});

const page = usePage();
const __ = (key) => {
    const translations = page.props.translations || {};
    return translations[key] || key;
};

// Chart Configuration
const chartOptions = {
    chart: {
        id: 'wom-activity',
        toolbar: { show: false },
        animations: { enabled: true, easing: 'easeinout', speed: 800 },
        fontFamily: 'Inter, sans-serif'
    },
    colors: ['#6366f1'],
    xaxis: {
        categories: props.daily.map(d => d.date),
        labels: { style: { colors: '#747d8c', fontWeight: 500 } },
        axisBorder: { show: false },
        axisTicks: { show: false }
    },
    yaxis: {
        labels: { style: { colors: '#747d8c', fontWeight: 500 } }
    },
    grid: {
        borderColor: '#f1f2f6',
        strokeDashArray: 4,
        xaxis: { lines: { show: true } }
    },
    stroke: { curve: 'smooth', width: 3 },
    dataLabels: { enabled: false },
    tooltip: { theme: 'light', x: { show: true } },
    fill: {
        type: 'gradient',
        gradient: {
            shadeIntensity: 1,
            opacityFrom: 0.45,
            opacityTo: 0.05,
            stops: [20, 100]
        }
    }
};

const chartSeries = computed(() => [{
    name: __('Pesan Terkirim'),
    data: props.daily.map(d => d.count)
}]);

// Percentage calculator
const getPercentage = (count) => {
    if (!props.stats.total) return 0;
    return Math.round((count / props.stats.total) * 100);
};
</script>

<template>
    <Head :title="__('Analitik WA Official (WOM)')" />

    <MainLayout>
        <div class="page-wrapper">
            <div class="content container-fluid">
                <!-- HERO HEADER -->
                <div class="rounded-4 mb-4 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
                     style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                             <i class="fas fa-chart-line" style="color:#c7d2fe;font-size:1.15rem;"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold text-white">{{ __('Analitik WA Official (WOM)') }}</h4>
                            <div class="x-small text-white-50 mt-0.5">WhatsApp Official &bull; {{ __('Dashboard Analitik') }}</div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap align-items-center">
                        <div v-if="health.connected" class="d-flex align-items-center bg-white bg-opacity-10 border border-white border-opacity-10 rounded-pill px-3 py-2 text-white">
                            <div class="status-dot me-2" :class="health.quality === 'GREEN' ? 'bg-success' : (health.quality === 'YELLOW' ? 'bg-warning' : 'bg-danger')"></div>
                            <span class="small fw-semibold me-2">Quality: {{ health.quality }}</span>
                            <span class="opacity-50">|</span>
                            <span class="small opacity-75 ms-2">Tier: {{ health.limit }}</span>
                        </div>
                        <a href="/crm/meta-templates" class="btn btn-sm fw-semibold d-flex align-items-center gap-2"
                                style="background:#6366f1;color:#fff;border:none;border-radius:50px;box-shadow:0 4px 14px rgba(99,102,241,0.4);padding:8px 16px;">
                            <i class="fas fa-list"></i> {{ __('Template') }}
                        </a>
                    </div>
                </div>

                <div v-if="!health.connected" class="alert alert-warning border-0 rounded-4 shadow-sm mb-4 bg-soft-warning text-warning-emphasis">
                    <i class="fas fa-exclamation-triangle me-2"></i> {{ __('Perangkat Official belum terhubung sepenuhnya atau token Meta tidak valid. Status kualitas tidak dapat ditampilkan.') }}
                </div>

                <!-- Stats Grid -->
                <div class="row g-4 mb-4">
                    <!-- Total -->
                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="p-3 bg-soft-primary rounded-3 text-primary">
                                        <i class="fas fa-paper-plane fs-4"></i>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-soft-primary text-primary rounded-pill px-3 py-1.5 fw-semibold">{{ __('Total') }}</span>
                                    </div>
                                </div>
                                <h2 class="fw-bold mb-1 text-dark">{{ stats.total }}</h2>
                                <p class="text-muted small mb-0 font-medium">{{ __('Seluruh Pesan Official') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Delivered -->
                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="p-3 bg-soft-info rounded-3 text-info">
                                        <i class="fas fa-check-double fs-4"></i>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-soft-info text-info rounded-pill px-3 py-1.5 fw-semibold">{{ getPercentage(stats.delivered) }}%</span>
                                    </div>
                                </div>
                                <h2 class="fw-bold mb-1 text-dark">{{ stats.delivered }}</h2>
                                <p class="text-muted small mb-0 font-medium">{{ __('Sampai (Delivered)') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Read -->
                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="p-3 bg-soft-success rounded-3 text-success">
                                        <i class="fas fa-envelope-open fs-4"></i>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-soft-success text-success rounded-pill px-3 py-1.5 fw-semibold">{{ getPercentage(stats.read) }}%</span>
                                    </div>
                                </div>
                                <h2 class="fw-bold mb-1 text-dark">{{ stats.read }}</h2>
                                <p class="text-muted small mb-0 font-medium">{{ __('Dibaca (Read)') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Failed -->
                    <div class="col-xl-3 col-sm-6 col-12">
                        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="p-3 bg-soft-danger rounded-3 text-danger">
                                        <i class="fas fa-exclamation-triangle fs-4"></i>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-soft-danger text-danger rounded-pill px-3 py-1.5 fw-semibold">{{ getPercentage(stats.failed) }}%</span>
                                    </div>
                                </div>
                                <h2 class="fw-bold mb-1 text-dark">{{ stats.failed }}</h2>
                                <p class="text-muted small mb-0 font-medium">{{ __('Gagal (Failed)') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Chart -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                            <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="fw-bold text-dark mb-1">{{ __('Aktivitas Pengiriman Harian') }}</h5>
                                    <p class="text-muted small mb-0">{{ __('Volume pesan official dalam 7 hari terakhir') }}</p>
                                </div>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light border rounded-pill px-3" type="button">
                                        {{ __('7 Hari Terakhir') }}
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <div class="w-full h-80">
                                    <VueApexCharts width="100%" height="350px" type="area" :options="chartOptions" :series="chartSeries"></VueApexCharts>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Summary Card -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card border-0 bg-primary text-white shadow-lg rounded-4 overflow-hidden position-relative" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%) !important;">
                            <div class="card-body p-5 position-relative z-10">
                                <div class="row align-items-center">
                                    <div class="col-lg-8">
                                        <h3 class="fw-bold mb-2 text-white">{{ __('Monitoring Produksi Berhasil') }}</h3>
                                        <p class="opacity-75 mb-0 fs-6">{{ __('Sistem Webhook Meta Cloud API terus memantau status setiap pesan Anda secara real-time. Data di atas mencakup performa pengiriman dari seluruh template dan kampanye WOM Anda.') }}</p>
                                    </div>
                                    <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                                        <a href="/device?provider=official" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary shadow-sm hover-up">
                                            {{ __('Cek Perangkat') }} <i class="fas fa-arrow-right ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- Background Decoration -->
                            <div class="position-absolute top-50 end-0 translate-middle-y p-5 mt-n3 me-n5 opacity-10">
                                <i class="fab fa-whatsapp" style="font-size: 240px !important;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<style scoped>
.status-dot { width: 10px; height: 10px; border-radius: 50%; }
.page-wrapper {
    background: #f4f7fe;
    min-height: 100vh;
}
.bg-soft-primary { background-color: rgba(75, 123, 236, 0.1); }
.bg-soft-info { background-color: rgba(13, 202, 240, 0.1); }
.bg-soft-success { background-color: rgba(25, 135, 84, 0.1); }
.bg-soft-danger { background-color: rgba(220, 53, 69, 0.1); }
.bg-soft-warning { background-color: rgba(255, 193, 7, 0.15); }

.rounded-4 { border-radius: 1.25rem !important; }
.hover-up:hover {
    transform: translateY(-3px);
    transition: all 0.3s ease;
}

.fs-4 { font-size: 1.5rem !important; }
.card { transition: all 0.3s ease; }
.card:hover { transform: translateY(-5px); }
</style>
