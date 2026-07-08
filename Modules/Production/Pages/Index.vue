<script>
import { Head, Link } from '@inertiajs/vue3';
import moment from 'moment';

export default {
    components: { Head, Link },
    props: {
        stats: Object,
        batches: Object
    },
    data() {
        return {
            animatedStats: {
                total: 0,
                in_progress: 0,
                completed: 0,
                failed: 0
            },
            searchQuery: '',
            filterStatus: 'all'
        }
    },
    mounted() {
        this.animateCounters();
    },
    computed: {
        filteredBatches() {
            if (!this.batches || !this.batches.data) return [];
            let list = this.batches.data;
            if (this.filterStatus !== 'all') {
                list = list.filter(b => b.status === this.filterStatus);
            }
            if (this.searchQuery) {
                const q = this.searchQuery.toLowerCase();
                list = list.filter(b =>
                    (b.batch_number && b.batch_number.toLowerCase().includes(q)) ||
                    (b.bom && b.bom.product && b.bom.product.name.toLowerCase().includes(q))
                );
            }
            return list;
        },
        completionRate() {
            if (!this.stats || this.stats.total === 0) return 0;
            return Math.round((this.stats.completed / this.stats.total) * 100);
        }
    },
    methods: {
        formatDate(date) {
            return date ? moment(date).format('DD MMM YYYY') : '-';
        },
        animateCounters() {
            const targets = this.stats || { total: 0, in_progress: 0, completed: 0, failed: 0 };
            const duration = 1200;
            const steps = 40;
            const interval = duration / steps;

            Object.keys(targets).forEach(key => {
                if (this.animatedStats[key] === undefined) return;
                const target = targets[key];
                let current = 0;
                const increment = target / steps;
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        this.animatedStats[key] = target;
                        clearInterval(timer);
                    } else {
                        this.animatedStats[key] = Math.floor(current);
                    }
                }, interval);
            });
        },
        statusConfig(status) {
            const map = {
                'draft': {
                    label: this.__('Draft'),
                    icon: 'feather feather-edit-3',
                    bg: 'status-draft',
                    color: '#6366f1'
                },
                'in_progress': {
                    label: this.__('Sedang Diproses'),
                    icon: 'feather feather-loader',
                    bg: 'status-progress',
                    color: '#f59e0b'
                },
                'completed': {
                    label: this.__('Selesai'),
                    icon: 'feather feather-check-circle',
                    bg: 'status-completed',
                    color: '#10b981'
                },
                'failed': {
                    label: this.__('Gagal'),
                    icon: 'feather feather-x-circle',
                    bg: 'status-failed',
                    color: '#ef4444'
                }
            };
            return map[status] || map['draft'];
        },
        progressPercent(batch) {
            if (batch.status === 'completed') return 100;
            if (batch.status === 'in_progress') return 60;
            if (batch.status === 'failed') return 0;
            return 10;
        }
    }
};
</script>

<template>
    <Head :title="__('Manufaktur & Produksi')" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper production-page">
        <div class="content container-fluid">

            <!-- ========== HERO HEADER ========== -->
            <div class="production-hero mb-4">
                <div class="hero-bg-pattern"></div>
                <div class="row align-items-center position-relative" style="z-index: 2;">
                    <div class="col-lg-7">
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="hero-icon-wrap">
                                <i class="feather feather-settings"></i>
                            </div>
                            <div>
                                <h2 class="hero-title mb-0">{{ __('Manajemen Produksi') }}</h2>
                                <p class="hero-subtitle mb-0">{{ __('Kontrol pabrik, bahan baku, dan lini produksi Anda secara real-time.') }}</p>
                            </div>
                        </div>
                        <div class="breadcrumb-wrap mt-3">
                            <Link href="/dashboard" class="bc-link">
                                <i class="feather feather-home me-1"></i> {{ __('Dashboard') }}
                            </Link>
                            <span class="bc-sep">/</span>
                            <span class="bc-current">{{ __('Production') }}</span>
                        </div>
                    </div>
                    <div class="col-lg-5 text-lg-end mt-3 mt-lg-0">
                        <div class="d-flex gap-2 justify-content-lg-end flex-wrap">
                            <Link href="/production-boms" class="btn btn-glass-light rounded-pill px-4 py-2">
                                <i class="feather feather-book me-2"></i>{{ __('Resep (BoM)') }}
                            </Link>
                            <Link href="/production/create" class="btn btn-glow-primary rounded-pill px-4 py-2">
                                <i class="feather feather-play-circle me-2"></i>{{ __('Mulai Produksi') }}
                            </Link>
                            <Link href="/production/sync-ads" method="post" as="button" class="btn btn-glass-light rounded-pill px-4 py-2" style="background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%); color: white; border: none; font-weight: 700;">
                                <i class="feather feather-cpu me-2"></i>{{ __('Sync ke Otak AI') }}
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========== STATS CARDS ========== -->
            <div class="row g-3 mb-4">
                <!-- Total Batch -->
                <div class="col-xl-3 col-sm-6">
                    <div class="stat-card stat-total">
                        <div class="stat-card-glow"></div>
                        <div class="stat-card-content">
                            <div class="stat-icon-wrap stat-icon-total">
                                <i class="feather feather-layers"></i>
                            </div>
                            <div class="stat-info">
                                <span class="stat-label">{{ __('Total Batch') }}</span>
                                <h2 class="stat-number">{{ animatedStats.total }}</h2>
                            </div>
                            <div class="stat-trend">
                                <div class="stat-mini-bar">
                                    <div class="stat-mini-fill" style="width: 100%; background: linear-gradient(90deg, #6366f1, #818cf8);"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Sedang Diproses -->
                <div class="col-xl-3 col-sm-6">
                    <div class="stat-card stat-progress">
                        <div class="stat-card-glow"></div>
                        <div class="stat-card-content">
                            <div class="stat-icon-wrap stat-icon-progress">
                                <i class="feather feather-loader spin-icon"></i>
                            </div>
                            <div class="stat-info">
                                <span class="stat-label">{{ __('Sedang Diproses') }}</span>
                                <h2 class="stat-number">{{ animatedStats.in_progress }}</h2>
                            </div>
                            <div class="stat-trend">
                                <div class="stat-mini-bar">
                                    <div class="stat-mini-fill" :style="{width: (stats.total > 0 ? (stats.in_progress / stats.total * 100) : 0) + '%', background: 'linear-gradient(90deg, #f59e0b, #fbbf24)'}"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Selesai -->
                <div class="col-xl-3 col-sm-6">
                    <div class="stat-card stat-completed">
                        <div class="stat-card-glow"></div>
                        <div class="stat-card-content">
                            <div class="stat-icon-wrap stat-icon-completed">
                                <i class="feather feather-check-circle"></i>
                            </div>
                            <div class="stat-info">
                                <span class="stat-label">{{ __('Selesai') }}</span>
                                <h2 class="stat-number">{{ animatedStats.completed }}</h2>
                            </div>
                            <div class="stat-trend">
                                <div class="stat-mini-bar">
                                    <div class="stat-mini-fill" :style="{width: (stats.total > 0 ? (stats.completed / stats.total * 100) : 0) + '%', background: 'linear-gradient(90deg, #10b981, #34d399)'}"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Gagal / Cacat -->
                <div class="col-xl-3 col-sm-6">
                    <div class="stat-card stat-failed">
                        <div class="stat-card-glow"></div>
                        <div class="stat-card-content">
                            <div class="stat-icon-wrap stat-icon-failed">
                                <i class="feather feather-alert-triangle"></i>
                            </div>
                            <div class="stat-info">
                                <span class="stat-label">{{ __('Cacat / Gagal') }}</span>
                                <h2 class="stat-number">{{ animatedStats.failed }}</h2>
                            </div>
                            <div class="stat-trend">
                                <div class="stat-mini-bar">
                                    <div class="stat-mini-fill" :style="{width: (stats.total > 0 ? (stats.failed / stats.total * 100) : 0) + '%', background: 'linear-gradient(90deg, #ef4444, #f87171)'}"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========== EFFICIENCY RING + QUICK INFO ========== -->
            <div class="row g-3 mb-4">
                <div class="col-lg-4">
                    <div class="glass-card h-100">
                        <div class="glass-card-body text-center py-4">
                            <h6 class="glass-card-title mb-3"><i class="feather feather-pie-chart me-2"></i>{{ __('Tingkat Efisiensi') }}</h6>
                            <div class="efficiency-ring-wrap">
                                <svg viewBox="0 0 120 120" class="efficiency-ring">
                                    <circle cx="60" cy="60" r="52" class="ring-bg"/>
                                    <circle cx="60" cy="60" r="52" class="ring-fill" :style="{
                                        'stroke-dasharray': (2 * Math.PI * 52),
                                        'stroke-dashoffset': (2 * Math.PI * 52) - (2 * Math.PI * 52 * completionRate / 100)
                                    }"/>
                                </svg>
                                <div class="ring-value">
                                    <span class="ring-percent">{{ completionRate }}</span>
                                    <span class="ring-symbol">%</span>
                                </div>
                            </div>
                            <p class="text-muted small mt-3 mb-0">{{ __('Rasio batch yang berhasil diselesaikan') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="glass-card h-100">
                        <div class="glass-card-body py-4">
                            <h6 class="glass-card-title mb-3"><i class="feather feather-zap me-2 text-warning"></i>{{ __('Ringkasan Cepat') }}</h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="quick-info-item qi-indigo">
                                        <div class="qi-icon"><i class="feather feather-box"></i></div>
                                        <div>
                                            <p class="qi-label">{{ __('Total Batch') }}</p>
                                            <h4 class="qi-value">{{ stats.total }}</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="quick-info-item qi-emerald">
                                        <div class="qi-icon"><i class="feather feather-trending-up"></i></div>
                                        <div>
                                            <p class="qi-label">{{ __('Sukses Rate') }}</p>
                                            <h4 class="qi-value">{{ completionRate }}%</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="quick-info-item qi-amber">
                                        <div class="qi-icon"><i class="feather feather-clock"></i></div>
                                        <div>
                                            <p class="qi-label">{{ __('Antrian Aktif') }}</p>
                                            <h4 class="qi-value">{{ stats.in_progress }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 p-3 rounded-3" style="background: linear-gradient(135deg, rgba(99,102,241,0.08), rgba(168,85,247,0.08));">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="feather feather-info text-primary"></i>
                                    <p class="mb-0 small text-muted">{{ __('Stok bahan baku akan otomatis berkurang dari gudang saat Work Order diselesaikan. Barang jadi bertambah otomatis.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========== TABLE SECTION ========== -->
            <div class="glass-card">
                <div class="glass-card-body">
                    <!-- Table Header -->
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                        <h5 class="glass-card-title mb-0">
                            <i class="feather feather-clipboard me-2 text-primary"></i>{{ __('Daftar Work Orders') }}
                        </h5>
                        <div class="d-flex gap-2 flex-wrap align-items-center">
                            <!-- Search -->
                            <div class="table-search-wrap">
                                <i class="feather feather-search search-icon"></i>
                                <input type="text" v-model="searchQuery" class="table-search-input" :placeholder="__('Cari batch...')">
                            </div>
                            <!-- Filter -->
                            <select v-model="filterStatus" class="table-filter-select">
                                <option value="all">{{ __('Semua Status') }}</option>
                                <option value="draft">{{ __('Draft') }}</option>
                                <option value="in_progress">{{ __('Diproses') }}</option>
                                <option value="completed">{{ __('Selesai') }}</option>
                                <option value="failed">{{ __('Gagal') }}</option>
                            </select>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div v-if="!batches.data.length" class="empty-state">
                        <div class="empty-icon-ring">
                            <div class="empty-icon-inner">
                                <i class="feather feather-cpu"></i>
                            </div>
                        </div>
                        <h4 class="mt-4 fw-bold">{{ __('Belum Ada Aktivitas Produksi') }}</h4>
                        <p class="text-muted mx-auto" style="max-width: 400px;">{{ __('Buat resep (BoM) terlebih dahulu, lalu jadwalkan produksi pertama Anda untuk memulai.') }}</p>
                        <div class="d-flex gap-2 justify-content-center mt-3">
                            <Link href="/production-boms/create" class="btn btn-outline-primary rounded-pill px-4">
                                <i class="feather feather-book me-2"></i>{{ __('Buat Resep') }}
                            </Link>
                            <Link href="/production/create" class="btn btn-glow-primary rounded-pill px-4">
                                <i class="feather feather-play me-2"></i>{{ __('Mulai Produksi') }}
                            </Link>
                        </div>
                    </div>

                    <!-- Table -->
                    <div v-else class="table-responsive">
                        <table class="table production-table mb-0">
                            <thead>
                                <tr>
                                    <th>{{ __('No. Batch') }}</th>
                                    <th>{{ __('Produk Jadi') }}</th>
                                    <th>{{ __('Tgl Mulai') }}</th>
                                    <th class="text-center">{{ __('Target') }}</th>
                                    <th class="text-center">{{ __('Hasil') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Progress') }}</th>
                                    <th class="text-end">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="batch in filteredBatches" :key="batch.id" class="batch-row">
                                    <td>
                                        <span class="batch-number">#{{ batch.batch_number }}</span>
                                    </td>
                                    <td>
                                        <div class="product-cell">
                                            <div class="product-avatar">
                                                <i class="feather feather-package"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 fw-semibold">{{ batch.bom?.product?.name || __('Produk Terhapus') }}</p>
                                                <small class="text-muted">{{ batch.bom?.name }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="date-cell">
                                            <i class="feather feather-calendar me-1"></i>
                                            {{ formatDate(batch.start_date) }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="qty-badge qty-target">{{ batch.target_quantity }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span v-if="batch.status === 'completed'" class="qty-badge qty-result">{{ batch.completed_quantity }}</span>
                                        <span v-else class="qty-badge qty-pending">-</span>
                                    </td>
                                    <td>
                                        <span class="status-pill" :class="statusConfig(batch.status).bg">
                                            <i :class="statusConfig(batch.status).icon" class="me-1"></i>
                                            {{ statusConfig(batch.status).label }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="progress-bar-wrap">
                                            <div class="progress-bar-fill" :style="{
                                                width: progressPercent(batch) + '%',
                                                background: statusConfig(batch.status).color
                                            }"></div>
                                        </div>
                                        <small class="text-muted">{{ progressPercent(batch) }}%</small>
                                    </td>
                                    <td class="text-end">
                                        <Link :href="`/production/${batch.id}`" class="action-btn" :title="__('Lihat Detail')">
                                            <i class="feather feather-eye"></i>
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ========== PANDUAN & KETERANGAN ========== -->
            <div class="guide-section mt-4">
                <div class="glass-card">
                    <div class="glass-card-body">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="guide-header-icon">
                                <i class="feather feather-help-circle"></i>
                            </div>
                            <div>
                                <h5 class="glass-card-title mb-0">{{ __('Panduan & Keterangan Halaman') }}</h5>
                                <p class="text-muted small mb-0">{{ __('Memahami fungsi dan alur kerja Manajemen Produksi') }}</p>
                            </div>
                        </div>

                        <div class="row g-3">
                            <!-- Step 1: Resep / BoM -->
                            <div class="col-md-6 col-lg-4">
                                <div class="guide-card guide-step-1">
                                    <div class="guide-step-badge">1</div>
                                    <div class="guide-icon-wrap gi-purple">
                                        <i class="feather feather-book"></i>
                                    </div>
                                    <h6 class="guide-card-title">{{ __('Buat Resep (Bill of Materials)') }}</h6>
                                    <p class="guide-card-desc">{{ __('Tentukan formula/resep produksi: 1 produk jadi membutuhkan bahan baku apa saja dan berapa jumlahnya. Resep ini menjadi dasar perhitungan otomatis saat produksi berjalan.') }}</p>
                                    <Link href="/production-boms" class="guide-link">
                                        {{ __('Kelola Resep') }} <i class="feather feather-arrow-right ms-1"></i>
                                    </Link>
                                </div>
                            </div>

                            <!-- Step 2: Work Order -->
                            <div class="col-md-6 col-lg-4">
                                <div class="guide-card guide-step-2">
                                    <div class="guide-step-badge">2</div>
                                    <div class="guide-icon-wrap gi-amber">
                                        <i class="feather feather-play-circle"></i>
                                    </div>
                                    <h6 class="guide-card-title">{{ __('Buat Work Order (Perintah Kerja)') }}</h6>
                                    <p class="guide-card-desc">{{ __('Jadwalkan produksi baru dengan memilih resep, menentukan target kuantitas, dan tanggal mulai. Sistem akan otomatis menghitung estimasi kebutuhan bahan baku.') }}</p>
                                    <Link href="/production/create" class="guide-link">
                                        {{ __('Mulai Produksi') }} <i class="feather feather-arrow-right ms-1"></i>
                                    </Link>
                                </div>
                            </div>

                            <!-- Step 3: Proses & Selesaikan -->
                            <div class="col-md-6 col-lg-4">
                                <div class="guide-card guide-step-3">
                                    <div class="guide-step-badge">3</div>
                                    <div class="guide-icon-wrap gi-emerald">
                                        <i class="feather feather-check-circle"></i>
                                    </div>
                                    <h6 class="guide-card-title">{{ __('Proses & Selesaikan Produksi') }}</h6>
                                    <p class="guide-card-desc">{{ __('Ubah status menjadi "Diproses" saat pabrik berjalan. Saat selesai, masukkan jumlah berhasil & cacat. Stok gudang akan otomatis tersinkron.') }}</p>
                                    <span class="guide-link-muted">
                                        <i class="feather feather-info me-1"></i>{{ __('Tersedia di halaman Detail Batch') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Info Boxes -->
                        <div class="row g-3 mt-3">
                            <div class="col-lg-6">
                                <div class="guide-info-box gib-blue">
                                    <div class="gib-icon"><i class="feather feather-database"></i></div>
                                    <div>
                                        <h6 class="gib-title">{{ __('Integrasi Otomatis dengan Gudang') }}</h6>
                                        <p class="gib-desc mb-0">{{ __('Saat produksi selesai: bahan baku otomatis berkurang dari stok gudang, dan barang jadi otomatis bertambah. Tidak perlu input manual di modul Inventory.') }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="guide-info-box gib-red">
                                    <div class="gib-icon"><i class="feather feather-alert-triangle"></i></div>
                                    <div>
                                        <h6 class="gib-title">{{ __('Pencatatan Barang Cacat (Defective)') }}</h6>
                                        <p class="gib-desc mb-0">{{ __('Barang gagal/cacat saat produksi akan dicatat sebagai kerugian di log gudang. Ini membantu mengukur tingkat kualitas dan efisiensi pabrik Anda.') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status Legend -->
                        <div class="status-legend mt-4">
                            <h6 class="fw-bold text-dark mb-3"><i class="feather feather-tag me-2"></i>{{ __('Keterangan Status Batch') }}</h6>
                            <div class="d-flex flex-wrap gap-3">
                                <div class="legend-item">
                                    <span class="legend-dot" style="background: #6366f1;"></span>
                                    <div>
                                        <span class="legend-label">Draft</span>
                                        <span class="legend-desc">{{ __('Baru dibuat, belum dimulai') }}</span>
                                    </div>
                                </div>
                                <div class="legend-item">
                                    <span class="legend-dot" style="background: #f59e0b;"></span>
                                    <div>
                                        <span class="legend-label">{{ __('Diproses') }}</span>
                                        <span class="legend-desc">{{ __('Pabrik sedang berjalan') }}</span>
                                    </div>
                                </div>
                                <div class="legend-item">
                                    <span class="legend-dot" style="background: #10b981;"></span>
                                    <div>
                                        <span class="legend-label">{{ __('Selesai') }}</span>
                                        <span class="legend-desc">{{ __('Produksi rampung, stok tersinkron') }}</span>
                                    </div>
                                </div>
                                <div class="legend-item">
                                    <span class="legend-dot" style="background: #ef4444;"></span>
                                    <div>
                                        <span class="legend-label">{{ __('Gagal') }}</span>
                                        <span class="legend-desc">{{ __('Dibatalkan atau gagal total') }}</span>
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

<style scoped>
/* ===== ROOT VARIABLES ===== */
.production-page {
    --prd-primary: #6366f1;
    --prd-primary-light: #818cf8;
    --prd-amber: #f59e0b;
    --prd-emerald: #10b981;
    --prd-rose: #ef4444;
    --prd-glass-bg: rgba(255,255,255,0.75);
    --prd-glass-border: rgba(255,255,255,0.3);
    --prd-shadow: 0 8px 32px rgba(0,0,0,0.06);
}

/* ===== HERO HEADER ===== */
.production-hero {
    position: relative;
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 40%, #a855f7 100%);
    border-radius: 20px;
    padding: 28px 32px;
    overflow: hidden;
    box-shadow: 0 12px 40px rgba(99,102,241,0.25);
}
.hero-bg-pattern {
    position: absolute;
    inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    animation: patternScroll 30s linear infinite;
}
@keyframes patternScroll {
    from { background-position: 0 0; }
    to { background-position: 60px 60px; }
}
.hero-icon-wrap {
    width: 56px;
    height: 56px;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255,255,255,0.25);
    animation: gearSpin 8s linear infinite;
}
@keyframes gearSpin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.hero-icon-wrap i {
    font-size: 36px;
    color: #fff;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 0;
}
.hero-title {
    font-size: 1.6rem;
    font-weight: 800;
    color: #fff;
    letter-spacing: -0.5px;
}
.hero-subtitle {
    color: rgba(255,255,255,0.8);
    font-size: 0.9rem;
}
.breadcrumb-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
}
.bc-link {
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    font-size: 0.82rem;
    transition: color 0.2s;
}
.bc-link:hover { color: #fff; }
.bc-sep { color: rgba(255,255,255,0.4); font-size: 0.82rem; }
.bc-current { color: #fff; font-weight: 600; font-size: 0.82rem; }

/* ===== BUTTONS ===== */
.btn-glass-light {
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.3);
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-glass-light:hover {
    background: rgba(255,255,255,0.35);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}
.btn-glow-primary {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff;
    border: none;
    font-weight: 700;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(245,158,11,0.35);
}
.btn-glow-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(245,158,11,0.5);
    color: #fff;
}

/* ===== STAT CARDS ===== */
.stat-card {
    position: relative;
    border-radius: 18px;
    padding: 24px;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(255,255,255,0.5);
}
.stat-card:hover {
    transform: translateY(-6px) scale(1.02);
}
.stat-card-glow {
    position: absolute;
    width: 120px;
    height: 120px;
    border-radius: 50%;
    right: -20px;
    top: -20px;
    filter: blur(40px);
    opacity: 0.4;
    transition: opacity 0.3s;
}
.stat-card:hover .stat-card-glow { opacity: 0.7; }
.stat-card-content {
    position: relative;
    z-index: 2;
}

.stat-total { background: linear-gradient(135deg, #eef2ff, #e0e7ff); box-shadow: 0 6px 25px rgba(99,102,241,0.12); }
.stat-total .stat-card-glow { background: #6366f1; }
.stat-progress { background: linear-gradient(135deg, #fffbeb, #fef3c7); box-shadow: 0 6px 25px rgba(245,158,11,0.12); }
.stat-progress .stat-card-glow { background: #f59e0b; }
.stat-completed { background: linear-gradient(135deg, #ecfdf5, #d1fae5); box-shadow: 0 6px 25px rgba(16,185,129,0.12); }
.stat-completed .stat-card-glow { background: #10b981; }
.stat-failed { background: linear-gradient(135deg, #fef2f2, #fee2e2); box-shadow: 0 6px 25px rgba(239,68,68,0.12); }
.stat-failed .stat-card-glow { background: #ef4444; }

.stat-icon-wrap {
    width: 50px;
    height: 50px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 16px;
}
.stat-icon-wrap i { font-size: 22px; color: #fff; display: flex; align-items: center; justify-content: center; line-height: 0; }
.stat-icon-total { background: linear-gradient(135deg, #6366f1, #818cf8); box-shadow: 0 4px 12px rgba(99,102,241,0.3); }
.stat-icon-progress { background: linear-gradient(135deg, #f59e0b, #fbbf24); box-shadow: 0 4px 12px rgba(245,158,11,0.3); }
.stat-icon-completed { background: linear-gradient(135deg, #10b981, #34d399); box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
.stat-icon-failed { background: linear-gradient(135deg, #ef4444, #f87171); box-shadow: 0 4px 12px rgba(239,68,68,0.3); }

.stat-label {
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #64748b;
}
.stat-number {
    font-size: 2rem;
    font-weight: 800;
    color: #1e293b;
    margin: 2px 0 12px;
    line-height: 1;
}
.stat-mini-bar {
    height: 4px;
    background: rgba(0,0,0,0.06);
    border-radius: 4px;
    overflow: hidden;
}
.stat-mini-fill {
    height: 100%;
    border-radius: 4px;
    transition: width 1.5s cubic-bezier(0.4, 0, 0.2, 1);
}

/* ===== GLASS CARDS ===== */
.glass-card {
    background: var(--prd-glass-bg);
    backdrop-filter: blur(12px);
    border: 1px solid var(--prd-glass-border);
    border-radius: 18px;
    box-shadow: var(--prd-shadow);
    overflow: hidden;
}
.glass-card-body { padding: 24px; }
.glass-card-title {
    font-weight: 700;
    color: #1e293b;
    font-size: 1rem;
}

/* ===== EFFICIENCY RING ===== */
.efficiency-ring-wrap {
    position: relative;
    width: 140px;
    height: 140px;
    margin: 0 auto;
}
.efficiency-ring {
    width: 100%;
    height: 100%;
    transform: rotate(-90deg);
}
.ring-bg {
    fill: none;
    stroke: #e2e8f0;
    stroke-width: 8;
}
.ring-fill {
    fill: none;
    stroke: url(#ringGradient);
    stroke-width: 8;
    stroke-linecap: round;
    transition: stroke-dashoffset 2s cubic-bezier(0.4, 0, 0.2, 1);
    stroke: #10b981;
}
.ring-value {
    position: absolute;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 2px;
}
.ring-percent {
    font-size: 2.2rem;
    font-weight: 800;
    color: #10b981;
    line-height: 1;
}
.ring-symbol {
    font-size: 1rem;
    font-weight: 700;
    color: #10b981;
    margin-top: 6px;
}

/* ===== QUICK INFO ITEMS ===== */
.quick-info-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px;
    border-radius: 14px;
    transition: transform 0.3s, box-shadow 0.3s;
}
.quick-info-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}
.qi-indigo { background: linear-gradient(135deg, #eef2ff, #e0e7ff); }
.qi-emerald { background: linear-gradient(135deg, #ecfdf5, #d1fae5); }
.qi-amber { background: linear-gradient(135deg, #fffbeb, #fef3c7); }
.qi-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.qi-indigo .qi-icon { background: linear-gradient(135deg, #6366f1, #818cf8); color: #fff; }
.qi-emerald .qi-icon { background: linear-gradient(135deg, #10b981, #34d399); color: #fff; }
.qi-amber .qi-icon { background: linear-gradient(135deg, #f59e0b, #fbbf24); color: #fff; }
.qi-label { font-size: 0.78rem; color: #64748b; margin-bottom: 2px; font-weight: 600; }
.qi-value { font-size: 1.4rem; font-weight: 800; color: #1e293b; margin: 0; }

/* ===== TABLE SEARCH & FILTER ===== */
.table-search-wrap {
    position: relative;
}
.search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 14px;
}
.table-search-input {
    padding: 9px 14px 9px 38px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.85rem;
    background: #f8fafc;
    transition: all 0.3s;
    width: 220px;
    outline: none;
}
.table-search-input:focus {
    border-color: var(--prd-primary);
    box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
    background: #fff;
}
.table-filter-select {
    padding: 9px 14px;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    font-size: 0.85rem;
    background: #f8fafc;
    outline: none;
    cursor: pointer;
    transition: all 0.3s;
}
.table-filter-select:focus {
    border-color: var(--prd-primary);
    box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
}

/* ===== EMPTY STATE ===== */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}
.empty-icon-ring {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    background: linear-gradient(135deg, rgba(99,102,241,0.1), rgba(168,85,247,0.1));
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    animation: emptyPulse 3s ease-in-out infinite;
}
@keyframes emptyPulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(99,102,241,0.2); }
    50% { box-shadow: 0 0 0 20px rgba(99,102,241,0); }
}
.empty-icon-inner {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: linear-gradient(135deg, #6366f1, #a855f7);
    display: flex;
    align-items: center;
    justify-content: center;
}
.empty-icon-inner i {
    font-size: 28px;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 0;
}

/* ===== TABLE ===== */
.production-table {
    border-collapse: separate;
    border-spacing: 0;
}
.production-table thead th {
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    border: none;
    padding: 14px 16px;
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #64748b;
}
.production-table thead th:first-child { border-radius: 12px 0 0 12px; }
.production-table thead th:last-child { border-radius: 0 12px 12px 0; }
.production-table tbody td {
    padding: 16px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    font-size: 0.88rem;
}
.batch-row {
    transition: all 0.25s ease;
}
.batch-row:hover {
    background: rgba(99,102,241,0.03);
}
.batch-number {
    font-weight: 700;
    color: var(--prd-primary);
    font-size: 0.85rem;
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    padding: 4px 12px;
    border-radius: 8px;
}
.product-cell {
    display: flex;
    align-items: center;
    gap: 12px;
}
.product-avatar {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.product-avatar i { color: #3b82f6; font-size: 16px; }
.date-cell {
    color: #64748b;
    font-size: 0.83rem;
}
.date-cell i { font-size: 12px; }
.qty-badge {
    display: inline-block;
    padding: 4px 14px;
    border-radius: 8px;
    font-weight: 700;
    font-size: 0.85rem;
}
.qty-target {
    background: linear-gradient(135deg, #ede9fe, #ddd6fe);
    color: #7c3aed;
}
.qty-result {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #059669;
}
.qty-pending { background: #f1f5f9; color: #94a3b8; }

/* Status Pills */
.status-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 5px 14px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 700;
    white-space: nowrap;
}
.status-pill i { font-size: 12px; }
.status-draft { background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: #4338ca; }
.status-progress { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #92400e; }
.status-completed { background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #065f46; }
.status-failed { background: linear-gradient(135deg, #fee2e2, #fecaca); color: #991b1b; }

/* Progress Bars */
.progress-bar-wrap {
    height: 6px;
    background: #e2e8f0;
    border-radius: 6px;
    overflow: hidden;
    margin-bottom: 4px;
}
.progress-bar-fill {
    height: 100%;
    border-radius: 6px;
    transition: width 1s ease;
}

/* Action Button */
.action-btn {
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: linear-gradient(135deg, #eef2ff, #e0e7ff);
    color: var(--prd-primary);
    transition: all 0.3s;
    border: none;
    text-decoration: none;
}
.action-btn:hover {
    background: linear-gradient(135deg, #6366f1, #818cf8);
    color: #fff;
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(99,102,241,0.3);
}

/* Spinner */
.spin-icon {
    animation: spin 2s linear infinite;
}
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

/* ===== GUIDE SECTION ===== */
.guide-header-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: linear-gradient(135deg, #6366f1, #a855f7);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(99,102,241,0.3);
}
.guide-header-icon i {
    font-size: 20px;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 0;
}

.guide-card {
    position: relative;
    padding: 24px;
    border-radius: 16px;
    border: 1px solid #f1f5f9;
    background: #fff;
    height: 100%;
    transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    overflow: hidden;
}
.guide-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    border-radius: 16px 16px 0 0;
}
.guide-step-1::before { background: linear-gradient(90deg, #7c3aed, #a855f7); }
.guide-step-2::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
.guide-step-3::before { background: linear-gradient(90deg, #10b981, #34d399); }

.guide-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    border-color: transparent;
}
.guide-step-badge {
    position: absolute;
    top: 16px;
    right: 16px;
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 0.75rem;
    color: #64748b;
}
.guide-step-1:hover .guide-step-badge { background: #ede9fe; color: #7c3aed; }
.guide-step-2:hover .guide-step-badge { background: #fef3c7; color: #d97706; }
.guide-step-3:hover .guide-step-badge { background: #d1fae5; color: #059669; }

.guide-icon-wrap {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
}
.guide-icon-wrap i { font-size: 20px; color: #fff; display: flex; align-items: center; justify-content: center; line-height: 0; }
.gi-purple { background: linear-gradient(135deg, #7c3aed, #a855f7); box-shadow: 0 4px 10px rgba(124,58,237,0.25); }
.gi-amber { background: linear-gradient(135deg, #f59e0b, #fbbf24); box-shadow: 0 4px 10px rgba(245,158,11,0.25); }
.gi-emerald { background: linear-gradient(135deg, #10b981, #34d399); box-shadow: 0 4px 10px rgba(16,185,129,0.25); }

.guide-card-title {
    font-weight: 700;
    color: #1e293b;
    font-size: 0.95rem;
    margin-bottom: 8px;
}
.guide-card-desc {
    color: #64748b;
    font-size: 0.82rem;
    line-height: 1.6;
    margin-bottom: 14px;
}
.guide-link {
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--prd-primary);
    text-decoration: none;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
}
.guide-link:hover {
    color: #4338ca;
    gap: 4px;
}
.guide-link i { font-size: 12px; transition: transform 0.2s; }
.guide-link:hover i { transform: translateX(3px); }

.guide-link-muted {
    font-size: 0.78rem;
    color: #94a3b8;
    display: inline-flex;
    align-items: center;
}
.guide-link-muted i { font-size: 12px; }

/* Guide Info Boxes */
.guide-info-box {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 18px;
    border-radius: 14px;
    border: 1px solid;
    transition: all 0.3s ease;
}
.guide-info-box:hover { transform: translateY(-2px); }
.gib-blue {
    background: linear-gradient(135deg, #eff6ff, #dbeafe);
    border-color: rgba(59,130,246,0.15);
}
.gib-red {
    background: linear-gradient(135deg, #fef2f2, #fee2e2);
    border-color: rgba(239,68,68,0.15);
}
.gib-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.gib-blue .gib-icon { background: linear-gradient(135deg, #3b82f6, #60a5fa); color: #fff; }
.gib-red .gib-icon { background: linear-gradient(135deg, #ef4444, #f87171); color: #fff; }
.gib-title { font-weight: 700; color: #1e293b; font-size: 0.88rem; margin-bottom: 4px; }
.gib-desc { color: #64748b; font-size: 0.8rem; line-height: 1.6; }

/* Status Legend */
.status-legend {
    padding: 18px;
    border-radius: 14px;
    background: #f8fafc;
    border: 1px solid #f1f5f9;
}
.legend-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 16px;
    border-radius: 10px;
    background: #fff;
    border: 1px solid #f1f5f9;
    flex: 1;
    min-width: 180px;
    transition: all 0.2s;
}
.legend-item:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
.legend-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
}
.legend-label { font-weight: 700; color: #334155; font-size: 0.82rem; display: block; }
.legend-desc { font-size: 0.72rem; color: #94a3b8; display: block; }
</style>
