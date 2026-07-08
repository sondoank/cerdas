<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    projects: Array
});
</script>

<template>
    <Head :title="__('Kalkulator Pintar')" />
    
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">{{ __('Kalkulator Pintar HPP & Laba') }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><Link href="/dashboard">Dashboard</Link></li>
                            <li class="breadcrumb-item">Tools</li>
                            <li class="breadcrumb-item active">{{ __('Kalkulator Pintar') }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Account List -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-0 pt-3 px-3 pt-md-4 px-md-4 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
                            <h5 class="fw-bold mb-0 fs-6 fs-sm-5">{{ __('Daftar Proyek HPP') }}</h5>
                            <Link :href="route('smart-calculator.create')" class="btn btn-primary btn-sm rounded-pill px-3 py-1 text-white custom-btn-hover align-self-stretch align-self-sm-auto text-center" style="font-size: 13px;">
                                <i class="feather feather-plus me-1"></i> Buat Kalkulasi Baru
                            </Link>
                        </div>
                        <div class="card-body p-3 p-md-4">
                            <div class="table-responsive" v-if="projects && projects.length > 0">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr class="small text-muted">
                                            <th>{{ __('Proyek') }}</th>
                                            <th>{{ __('Kategori') }}</th>
                                            <th>{{ __('Target Produksi') }}</th>
                                            <th>{{ __('Total HPP') }}</th>
                                            <th>{{ __('Margin Target') }}</th>
                                            <th>{{ __('Aksi') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="small">
                                        <tr v-for="project in projects" :key="project.id">
                                            <td class="fw-bold text-dark">{{ project.name }}</td>
                                            <td>{{ project.industry_category?.name || '-' }}</td>
                                            <td>{{ project.target_production }}</td>
                                            <td class="text-primary fw-bold">Rp {{ new Intl.NumberFormat('id-ID').format(project.result_hpp) }}</td>
                                            <td>{{ project.target_margin_percent }}%</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <Link :href="route('smart-calculator.edit', project.id)" class="btn btn-sm btn-light border p-1 px-2" style="font-size: 12px;">
                                                        <i class="feather feather-edit text-primary"></i> <span class="d-none d-md-inline">{{ __('Edit') }}</span>
                                                    </Link>
                                                    <Link :href="route('smart-calculator.duplicate', project.id)" method="post" as="button" class="btn btn-sm btn-light border text-success p-1 px-2" style="font-size: 12px;">
                                                        <i class="feather feather-copy"></i> <span class="d-none d-md-inline">{{ __('Duplikat') }}</span>
                                                    </Link>
                                                    <Link :href="route('smart-calculator.destroy', project.id)" method="delete" as="button" class="btn btn-sm btn-light border text-danger p-1 px-2" style="font-size: 12px;">
                                                        <i class="feather feather-trash"></i> <span class="d-none d-md-inline">{{ __('Hapus') }}</span>
                                                    </Link>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div v-else class="text-center py-4 py-md-5">
                                <i class="feather feather-calculator text-muted mb-2 mb-md-3" style="font-size: 40px;"></i>
                                <h6 class="fw-bold fs-6 fs-md-5">{{ __('Belum Ada Proyek HPP') }}</h6>
                                <p class="text-muted small px-2">{{ __('Mulai hitung Harga Pokok Produksi dan margin bisnis Anda dengan bantuan AI.') }}</p>
                                <Link :href="route('smart-calculator.create')" class="btn btn-primary btn-sm mt-2 text-white custom-btn-hover px-4 py-2">
                                    Buat Kalkulasi Sekarang
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Premium Explanation Section -->
            <div class="row mt-4 mt-md-5">
                <div class="col-md-12">
                    <div class="card premium-explainer-card border-0 rounded-4 overflow-hidden position-relative">
                        <!-- Decorative background shapes -->
                        <div class="decoration-circle shape-1"></div>
                        <div class="decoration-circle shape-2"></div>
                        
                        <div class="card-body p-3 p-md-4 p-lg-5 position-relative z-1">
                            <div class="text-center mb-4 mb-md-5">
                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-semibold mb-3" style="font-size: 11px;">
                                    <i class="feather feather-zap me-1"></i> {{ __('Didukung oleh AI') }}
                                </span>
                                <h4 class="fw-bolder mb-2 mb-md-3 fs-5 fs-md-4" style="color: #1e293b;">
                                    {{ __('Apa itu Kalkulator Pintar HPP & Laba?') }}
                                </h4>
                                <p class="text-muted mx-auto" style="max-width: 700px; font-size: clamp(0.85rem, 3vw, 1.05rem); line-height: 1.6;">
                                    {{ __('Kalkulator Pintar HPP & Laba adalah asisten virtual berbasis Kecerdasan Buatan (AI) yang siap membantu Anda merancang perhitungan modal bisnis, Harga Pokok Produksi (HPP), hingga proyeksi margin keuntungan secara presisi dan instan.') }}
                                </p>
                            </div>

                            <div class="row g-3 g-md-4 mt-1 mt-md-2 justify-content-center">
                                <!-- Step 1 -->
                                <div class="col-md-6 col-lg-3 d-flex">
                                    <div class="step-card w-100 p-3 p-md-4 rounded-4 bg-white shadow-sm border border-light position-relative">
                                        <div class="step-number">1</div>
                                        <div class="icon-box bg-primary bg-opacity-10 text-primary mb-2 mb-md-3">
                                            <i class="feather feather-edit-3"></i>
                                        </div>
                                        <h6 class="fw-bold mb-1 mb-md-2 fs-6">{{ __('Ketik Ide Bisnis') }}</h6>
                                        <p class="text-muted mb-0" style="font-size: 12px;">{{ __('Cukup ketikkan produk atau ide bisnis yang ingin Anda buat (misal: "Kopi Susu Aren").') }}</p>
                                    </div>
                                </div>
                                
                                <!-- Step 2 -->
                                <div class="col-md-6 col-lg-3 d-flex">
                                    <div class="step-card w-100 p-3 p-md-4 rounded-4 bg-white shadow-sm border border-light position-relative">
                                        <div class="step-number">2</div>
                                        <div class="icon-box bg-success bg-opacity-10 text-success mb-2 mb-md-3">
                                            <i class="feather feather-list"></i>
                                        </div>
                                        <h6 class="fw-bold mb-1 mb-md-2 fs-6">{{ __('AI Menganalisis') }}</h6>
                                        <p class="text-muted mb-0" style="font-size: 12px;">{{ __('AI akan merincikan Biaya Variabel & Tetap lengkap dengan perkiraan harganya di pasaran saat ini.') }}</p>
                                    </div>
                                </div>

                                <!-- Step 3 -->
                                <div class="col-md-6 col-lg-3 d-flex">
                                    <div class="step-card w-100 p-3 p-md-4 rounded-4 bg-white shadow-sm border border-light position-relative">
                                        <div class="step-number">3</div>
                                        <div class="icon-box bg-warning bg-opacity-10 text-warning mb-2 mb-md-3">
                                            <i class="feather feather-pie-chart"></i>
                                        </div>
                                        <h6 class="fw-bold mb-1 mb-md-2 fs-6">{{ __('Atur Target Margin') }}</h6>
                                        <p class="text-muted mb-0" style="font-size: 12px;">{{ __('Tentukan jumlah target produksi dan persentase keuntungan yang Anda harapkan.') }}</p>
                                    </div>
                                </div>

                                <!-- Step 4 -->
                                <div class="col-md-6 col-lg-3 d-flex">
                                    <div class="step-card w-100 p-3 p-md-4 rounded-4 bg-white shadow-sm border border-light position-relative">
                                        <div class="step-number">4</div>
                                        <div class="icon-box bg-info bg-opacity-10 text-info mb-2 mb-md-3">
                                            <i class="feather feather-check-circle"></i>
                                        </div>
                                        <h6 class="fw-bold mb-1 mb-md-2 fs-6">{{ __('Selesai & Optimal') }}</h6>
                                        <p class="text-muted mb-0" style="font-size: 12px;">{{ __('Sistem memberikan rekomendasi Harga Jual paling optimal yang siap Anda gunakan!') }}</p>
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
.text-gradient {
    background: linear-gradient(45deg, #4285F4, #34A853);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}

/* Premium Explainer Card Styles */
.premium-explainer-card {
    background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
    box-shadow: 0 10px 40px rgba(0,0,0,0.03) !important;
}

.decoration-circle {
    position: absolute;
    border-radius: 50%;
    filter: blur(40px);
    z-index: 0;
}

.shape-1 {
    width: 300px;
    height: 300px;
    background: rgba(59, 130, 246, 0.08);
    top: -100px;
    left: -100px;
}

.shape-2 {
    width: 250px;
    height: 250px;
    background: rgba(16, 185, 129, 0.08);
    bottom: -80px;
    right: -50px;
}

.step-card {
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    z-index: 1;
}

.step-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.08) !important;
    border-color: rgba(59, 130, 246, 0.3) !important;
}

.step-number {
    position: absolute;
    top: -10px;
    right: -10px;
    width: 28px;
    height: 28px;
    background: linear-gradient(45deg, #1e293b, #334155);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 12px;
    box-shadow: 0 4px 10px rgba(30, 41, 59, 0.3);
    z-index: 2;
}

@media (min-width: 768px) {
    .step-number {
        top: -12px;
        right: -12px;
        width: 32px;
        height: 32px;
        font-size: 14px;
    }
}

.icon-box {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}
@media (min-width: 768px) {
    .icon-box {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        font-size: 24px;
    }
}

/* Fix Button Hover */
.custom-btn-hover {
    transition: all 0.3s ease;
}
.custom-btn-hover:hover {
    background-color: #0b5ed7 !important; /* Darker blue */
    color: #ffffff !important;
    border-color: #0a58ca !important;
    box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3) !important;
}
</style>
