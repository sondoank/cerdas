<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: MainLayout });

const props = defineProps({
    accounts: Array
});
</script>

<template>
    <Head title="Google Maps Profile" />
    
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">Google Business Profile</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><Link href="/dashboard">Dashboard</Link></li>
                            <li class="breadcrumb-item">Local SEO</li>
                            <li class="breadcrumb-item active">Profile</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Stats/Summary (If accounts connected) -->
            <div class="row mb-4" v-if="accounts.length > 0">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 bg-primary text-white">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50 mb-1">Total Lokasi</h6>
                                    <h2 class="fw-bold mb-0">{{ accounts.length }}</h2>
                                </div>
                                <div class="bg-white-20 rounded-circle p-3">
                                    <i class="feather feather-map-pin fs-3"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account List -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden" v-if="accounts.length > 0">
                        <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-end align-items-center">
                            <div class="d-flex gap-2">
                                <a :href="route('sm_panel.connect.google')" class="btn btn-primary btn-sm rounded-pill px-3">
                                    <i class="feather feather-plus me-1"></i> Tambah Lokasi
                                </a>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <div v-for="account in accounts" :key="account.id" class="col-md-6 col-lg-4">
                                    <div class="card border border-light rounded-4 h-100 hover-shadow transition-all">
                                        <div class="card-body p-4">
                                            <div class="d-flex align-items-start justify-content-between mb-3">
                                                <div class="bg-primary-light rounded-circle p-3 text-primary">
                                                    <i class="fab fa-google fs-4"></i>
                                                </div>
                                                <span class="badge bg-success-light text-success rounded-pill" v-if="account.is_active">Aktif</span>
                                                <span class="badge bg-danger-light text-danger rounded-pill" v-else>Nonaktif</span>
                                            </div>
                                            <h5 class="fw-bold mb-2">{{ account.account_name }}</h5>
                                            <p class="text-muted small mb-3 mb-0" style="min-height: 40px;">
                                                <i class="feather feather-map-pin me-1"></i>
                                                {{ account.platform_data?.address?.addressLines?.join(', ') || 'Alamat tidak tersedia' }}
                                            </p>
                                            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                                                <small class="text-muted">Updated {{ account.last_synced_at }}</small>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-light rounded-circle" data-bs-toggle="dropdown">
                                                        <i class="feather feather-more-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3">
                                                        <li><a class="dropdown-item" href="#"><i class="feather feather-refresh-cw me-2"></i> Sync Data</a></li>
                                                        <li><Link :href="route('local-seo.reviews')" class="dropdown-item"><i class="feather feather-message-circle me-2"></i> Lihat Review</Link></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="#"><i class="feather feather-trash me-2"></i> Putuskan</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Placeholder/Empty State -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden" v-else>
                        <div class="card-body p-5 text-center">
                            <div class="mb-4">
                                <div class="badge bg-warning-light text-warning rounded-pill px-3 py-2 mb-3 fw-bold">
                                    <i class="feather feather-star me-1"></i> FITUR BETA
                                </div>
                                <div class="badge bg-info-light text-info rounded-pill px-3 py-2 mb-3 fw-bold ms-2">
                                    <i class="feather feather-clock me-1"></i> DALAM PROSES PENINJAUAN GOOGLE
                                </div>
                                <i class="feather feather-map-pin text-primary mt-2" style="font-size: 80px; opacity: 0.2;"></i>
                            </div>
                            <h2 class="fw-bold mb-3">Google Business Profile</h2>
                            <p class="text-muted mb-4 mx-auto" style="max-width: 600px;">
                                Hubungkan toko atau lokasi bisnis Anda langsung ke Google Maps untuk mulai memposting update, 
                                mengelola foto, dan menaikkan peringkat pencarian lokal Anda dengan bantuan AI.
                            </p>
                            <div class="d-flex flex-column align-items-center gap-3">
                                <div class="d-flex justify-content-center gap-3">
                                    <a :href="route('sm_panel.connect.google')" class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow-sm">
                                        <i class="feather feather-plus-circle me-2"></i> Hubungkan Sekarang
                                    </a>
                                    <button class="btn btn-outline-secondary px-4 py-2 rounded-pill fw-bold">
                                        Pelajari SEO Lokal
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Guide Section -->
            <div class="row mt-5 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0 text-primary">
                                <i class="fas fa-lightbulb me-2"></i> Mengenal Google Business Profile
                            </h5>
                            <p class="text-muted small mt-1">Satu pintu untuk mengelola semua lokasi bisnis Anda di Google Maps</p>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="row g-4">
                                <!-- Guide 1: Connect -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(66, 133, 244, 0.05); border: 1px dashed rgba(66, 133, 244, 0.2);">
                                        <h6 class="fw-bold mb-2">Hubungkan Akun</h6>
                                        <p class="small text-muted mb-0">
                                            Gunakan tombol <strong>Hubungkan Sekarang</strong> untuk mengintegrasikan lokasi bisnis Anda melalui akun Google resmi Anda secara aman.
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 2: Sync -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(52, 168, 83, 0.05); border: 1px dashed rgba(52, 168, 83, 0.2);">
                                        <h6 class="fw-bold mb-2">Sinkronisasi Otomatis</h6>
                                        <p class="small text-muted mb-0">
                                            Sistem akan menarik data alamat, rating, dan ulasan secara berkala untuk memastikan dashboard Anda selalu <i>up-to-date</i>.
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 3: Multi-Location -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(124, 58, 237, 0.05); border: 1px dashed rgba(124, 58, 237, 0.2);">
                                        <h6 class="fw-bold mb-2">Manajemen Banyak Lokasi</h6>
                                        <p class="small text-muted mb-0">
                                            Punya banyak cabang? Anda bisa menghubungkan lebih dari satu lokasi bisnis dan mengelolanya dari satu dashboard pusat ini.
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 4: SEO Ranking -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(251, 188, 5, 0.05); border: 1px dashed rgba(251, 188, 5, 0.2);">
                                        <h6 class="fw-bold mb-2">Peringkat Pencarian</h6>
                                        <p class="small text-muted mb-0">
                                            Dengan profil yang aktif dan terkelola baik, Google akan memberikan prioritas pada bisnis Anda untuk muncul di posisi atas hasil pencarian.
                                        </p>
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
.bg-primary-light {
    background-color: rgba(66, 133, 244, 0.1);
}
.bg-success-light {
    background-color: rgba(52, 168, 83, 0.1);
}
.bg-danger-light {
    background-color: rgba(234, 67, 53, 0.1);
}
.bg-warning-light {
    background-color: rgba(251, 188, 5, 0.1);
}
.bg-white-20 {
    background-color: rgba(255, 255, 255, 0.2);
}
.transition-all {
    transition: all 0.3s ease;
}
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.05);
}
</style>
