<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">Statistik & Analitik</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">Sosial Media</li>
                            <li class="breadcrumb-item active">Analytics</li>
                        </ul>
                    </div>
                    <div class="col-auto d-none d-md-block">
                        <a :href="route('sm_panel.index')" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>

            <!-- Overview Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 analytics-card">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="icon-box bg-primary-light text-primary rounded-3">
                                    <i class="fas fa-thumbs-up"></i>
                                </div>
                            </div>
                            <h6 class="text-muted mb-1">Total Likes</h6>
                            <h3 class="fw-bold mb-0">{{ totalLikes }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 analytics-card">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="icon-box bg-success-light text-success rounded-3">
                                    <i class="fas fa-comments"></i>
                                </div>
                            </div>
                            <h6 class="text-muted mb-1">Total Comments</h6>
                            <h3 class="fw-bold mb-0">{{ totalComments }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 analytics-card">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="icon-box bg-info-light text-info rounded-3">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                            </div>
                            <h6 class="text-muted mb-1">Avg. Engagement Rate</h6>
                            <h3 class="fw-bold mb-0">{{ avgEngagementRate }}%</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 analytics-card">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="icon-box bg-warning-light text-warning rounded-3">
                                    <i class="fas fa-eye"></i>
                                </div>
                            </div>
                            <h6 class="text-muted mb-1">Total Views</h6>
                            <h3 class="fw-bold mb-0">{{ totalViews }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <!-- Engagement Trend Chart -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold mb-0">Tren Interaksi (30 Hari Terakhir)</h5>
                        </div>
                        <div class="card-body p-4">
                            <apexchart type="area" height="350" :options="trendChartOptions" :series="trendSeries"></apexchart>
                        </div>
                    </div>
                </div>
                <!-- Platform Breakdown -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold mb-0">Engagement per Platform</h5>
                        </div>
                        <div class="card-body p-4 d-flex align-items-center">
                            <apexchart type="donut" width="100%" :options="donutOptions" :series="donutSeries"></apexchart>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Top Performing Posts -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0">Postingan Performa Terbaik</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive" v-if="bestPosts.length > 0">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Postingan</th>
                                            <th>Platform</th>
                                            <th>Likes</th>
                                            <th>Comments</th>
                                            <th>Engagement Rate</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="item in bestPosts" :key="item.id">
                                            <td style="max-width: 300px;">
                                                <div class="text-truncate" :title="item.post.content">{{ item.post.content }}</div>
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill bg-light text-dark">
                                                    {{ item.platform }}
                                                </span>
                                            </td>
                                            <td>{{ item.likes }}</td>
                                            <td>{{ item.comments }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="me-2">{{ item.engagement_rate }}%</span>
                                                    <div class="progress flex-grow-1" style="height: 6px; min-width: 50px;">
                                                        <div class="progress-bar bg-primary" :style="{ width: item.engagement_rate + '%' }"></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <button @click="refreshStats(item.post_id)" class="btn btn-sm btn-icon btn-light rounded-circle" title="Refresh Data">
                                                    <i class="fas fa-sync-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div v-else class="text-center py-5">
                                <div class="mb-3 text-muted">
                                    <i class="fas fa-chart-bar fa-3x opacity-25"></i>
                                </div>
                                <p class="text-muted">Belum ada data analitik yang tersedia</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import apexchart from 'vue3-apexcharts';

const props = defineProps({
    trends: Array,
    bestPosts: Array,
    breakdown: Array,
    isSuperAdmin: Boolean
});

// Calculate Totals
const totalLikes = computed(() => props.trends.reduce((sum, item) => sum + parseInt(item.likes), 0));
const totalComments = computed(() => props.trends.reduce((sum, item) => sum + parseInt(item.comments), 0));
const totalViews = computed(() => props.trends.reduce((sum, item) => sum + parseInt(item.views), 0));
const avgEngagementRate = computed(() => {
    if (props.trends.length === 0) return 0;
    const sum = props.trends.reduce((s, item) => s + parseFloat(item.engagement_rate), 0);
    return (sum / props.trends.length).toFixed(2);
});

// Chart Data
const trendSeries = computed(() => {
    return [
        {
            name: 'Likes',
            data: props.trends.map(t => t.likes)
        },
        {
            name: 'Comments',
            data: props.trends.map(t => t.comments)
        }
    ];
});

const trendChartOptions = {
    chart: {
        type: 'area',
        toolbar: { show: false },
        zoom: { enabled: false }
    },
    dataLabels: { enabled: false },
    stroke: { curve: 'smooth', width: 2 },
    colors: ['#2563eb', '#10b981'],
    fill: {
        type: 'gradient',
        gradient: {
            shadeIntensity: 1,
            opacityFrom: 0.45,
            opacityTo: 0.05,
            stops: [20, 100, 100, 100]
        }
    },
    xaxis: {
        categories: props.trends.map(t => new Date(t.fetched_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' })),
        labels: { rotate: -45 }
    },
    tooltip: { x: { format: 'dd MMM yyyy' } }
};

const donutSeries = computed(() => props.breakdown.map(b => parseInt(b.total_engagement)));
const donutOptions = {
    labels: props.breakdown.map(b => b.platform),
    colors: ['#2563eb', '#E4405F', '#1DA1F2', '#000000', '#FF0000'],
    legend: { position: 'bottom' },
    responsive: [{
        breakpoint: 480,
        options: {
            chart: { width: 200 },
            legend: { position: 'bottom' }
        }
    }]
};

const refreshStats = (postId) => {
    router.post(route('sm_panel.analytics.fetch', postId));
};
</script>

<style scoped>
.text-gradient {
    background: linear-gradient(45deg, #2563eb, #7c3aed);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}

.icon-box {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}

.bg-primary-light { background-color: rgba(37, 99, 235, 0.1); }
.bg-success-light { background-color: rgba(16, 185, 129, 0.1); }
.bg-info-light { background-color: rgba(6, 182, 212, 0.1); }
.bg-warning-light { background-color: rgba(245, 158, 11, 0.1); }

.analytics-card {
    transition: transform 0.2s;
}

.analytics-card:hover {
    transform: translateY(-5px);
}

.rounded-4 {
    border-radius: 1rem !important;
}

.btn-icon {
    width: 32px;
    height: 32px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
</style>
