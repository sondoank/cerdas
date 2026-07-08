<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Link } from '@inertiajs/vue3';

defineOptions({ layout: MainLayout });

const props = defineProps({
    accounts: Array,
    recentPosts: Array,
    stats: Object
});

const getPlatformIcon = (platform) => {
    const icons = {
        'facebook': 'fab fa-facebook text-primary',
        'instagram': 'fab fa-instagram text-danger',
        'twitter': 'fab fa-twitter text-info',
        'tiktok': 'fab fa-tiktok text-dark',
        'youtube': 'fab fa-youtube text-danger',
        'telegram': 'fab fa-telegram text-info',
        'linkedin': 'fab fa-linkedin text-primary'
    };
    return icons[platform] || 'fas fa-share-alt';
};
</script>

<template>
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">Monitor Media Sosial</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">Social Media</li>
                            <li class="breadcrumb-item active">Panel Utama</li>
                        </ul>
                    </div>
                    <div class="col-auto">
                        <Link :href="route('sm_panel.posts.create')" class="btn btn-primary rounded-pill shadow-sm">
                            <i class="fas fa-plus me-1"></i> Buat Postingan
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-box bg-primary-light text-primary rounded-3 me-3">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h6 class="text-muted mb-0">Total Akun</h6>
                            </div>
                            <h3 class="fw-bold mb-0">{{ stats.total_accounts }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-box bg-info-light text-info rounded-3 me-3">
                                    <i class="fas fa-paper-plane"></i>
                                </div>
                                <h6 class="text-muted mb-0">Total Post</h6>
                            </div>
                            <h3 class="fw-bold mb-0">{{ stats.total_posts }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-box bg-warning-light text-warning rounded-3 me-3">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <h6 class="text-muted mb-0">Terjadwal</h6>
                            </div>
                            <h3 class="fw-bold mb-0">{{ stats.scheduled_posts }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-box bg-success-light text-success rounded-3 me-3">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <h6 class="text-muted mb-0">Post Hari Ini</h6>
                            </div>
                            <h3 class="fw-bold mb-0">{{ stats.posted_today }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Connected Accounts -->
                <div class="col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold mb-0">Akun Terhubung</h5>
                        </div>
                        <div class="card-body p-4">
                            <div v-if="accounts.length > 0">
                                <div v-for="account in accounts" :key="account.id" class="d-flex align-items-center mb-3 p-3 rounded-3 bg-light-hover">
                                    <div class="account-icon me-3">
                                        <i :class="account.icon" :style="{ color: account.color, fontSize: '24px' }"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0 fw-bold">{{ account.account_name }}</h6>
                                        <small class="text-muted">{{ account.platform }}</small>
                                    </div>
                                    <div v-if="account.is_expired" class="ms-2">
                                        <span class="badge bg-danger rounded-pill">Expired</span>
                                    </div>
                                </div>
                                <div class="text-center mt-4">
                                    <Link :href="route('sm_panel.accounts')" class="btn btn-outline-primary btn-sm rounded-pill px-4">
                                        Kelola Akun
                                    </Link>
                                </div>
                            </div>
                            <div v-else class="text-center py-5">
                                <div class="mb-3 text-muted">
                                    <i class="fas fa-link fa-3x opacity-25"></i>
                                </div>
                                <p class="text-muted">Belum ada akun terhubung</p>
                                <Link :href="route('sm_panel.accounts')" class="btn btn-primary btn-sm rounded-pill px-4">
                                    Hubungkan Sekarang
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Posts -->
                <div class="col-lg-8 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold mb-0">Postingan Terbaru</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive" v-if="recentPosts.length > 0">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Isi Postingan</th>
                                            <th>Platform</th>
                                            <th>Status</th>
                                            <th>Jadwal/Waktu</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="post in recentPosts" :key="post.id">
                                            <td style="max-width: 250px;">
                                                <div class="text-truncate" :title="post.content">{{ post.content }}</div>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <i v-for="platform in post.platforms" :key="platform" :class="getPlatformIcon(platform)" :title="platform"></i>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill" :class="post.status_class">
                                                    {{ post.status_label }}
                                                </span>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ post.status === 'scheduled' ? post.scheduled_at : post.posted_at }}
                                                </small>
                                            </td>
                                            <td>
                                                <Link :href="route('sm_panel.posts')" class="btn btn-sm btn-icon btn-light rounded-circle">
                                                    <i class="fas fa-eye"></i>
                                                </Link>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div v-else class="text-center py-5">
                                <div class="mb-3 text-muted">
                                    <i class="fas fa-newspaper fa-3x opacity-25"></i>
                                </div>
                                <p class="text-muted">Belum ada postingan</p>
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
    background: linear-gradient(45deg, #2563eb, #7c3aed);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}

.icon-box {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}

.bg-primary-light { background-color: rgba(37, 99, 235, 0.1); }
.bg-info-light { background-color: rgba(13, 202, 240, 0.1); }
.bg-warning-light { background-color: rgba(255, 193, 7, 0.1); }
.bg-success-light { background-color: rgba(25, 135, 84, 0.1); }

.bg-light-hover {
    transition: background-color 0.2s;
}

.bg-light-hover:hover {
    background-color: #f8f9fa;
}

.btn-icon {
    width: 32px;
    height: 32px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.rounded-4 {
    border-radius: 1rem !important;
}
</style>
