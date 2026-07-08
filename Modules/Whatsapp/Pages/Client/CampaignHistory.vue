<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PortalLayout from '@/Layouts/PortalLayout.vue';
import { computed } from 'vue';

const props = defineProps({
    history: Array,
    user: Object,
    stats: Object
});

import { usePage } from '@inertiajs/vue3';
import VueFeather from 'vue-feather';

// Helper for translation in script
const __ = (key) => {
    const translations = usePage().props.translations || {};
    return translations[key] || key;
};

const getStatusBadgeClass = (item) => {
    if (item.pending_count > 0) return 'bg-warning-subtle text-warning border-warning-subtle';
    if (item.failed_count > 0 && item.success_count === 0) return 'bg-danger-subtle text-danger border-danger-subtle';
    return 'bg-success-subtle text-success border-success-subtle';
};

const getStatusLabel = (item) => {
    if (item.pending_count > 0) return __('Processing');
    return __('Completed');
};

const calculateProgress = (item) => {
    const total = Number(item.total_target);
    if (total === 0) return 0;
    const processed = Number(item.success_count) + Number(item.failed_count);
    return Math.round((processed / total) * 100);
};

const getETA = (item) => {
    const pending = Number(item.pending_count) || 0;
    if (pending === 0) return null;
    
    // Estimate 2 messages per second for Meta Official
    const seconds = Math.ceil(pending / 2);
    if (seconds < 60) return `${seconds} ${__('dtk lagi')}`;
    const minutes = Math.ceil(seconds / 60);
    return `${minutes} ${__('mnt lagi')}`;
};

</script>

<template>
    <PortalLayout>
        <Head title="Riwayat Blast Campaign" />

        <div class="container-fluid py-4 px-0">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4 px-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1">{{ __('Riwayat Blast') }}</h4>
                    <p class="text-muted x-small mb-0">{{ __('Pantau performa dan status pengiriman kampanye Anda') }}</p>
                </div>
                <Link v-if="user?.username !== 'tdwresource'" :href="route('client.portal.campaign.create')" class="btn btn-primary rounded-pill px-4 btn-sm d-flex align-items-center shadow-sm">
                    <vue-feather type="plus" size="16" class="me-2"></vue-feather>
                    {{ __('Buat Blast Baru') }}
                </Link>
            </div>

            <!-- History List -->
            <div class="row g-3">
                <template v-if="history.length > 0">
                    <div v-for="(item, index) in history" :key="index" class="col-12">
                        <div class="campaign-card card border-0 shadow-sm rounded-4 overflow-hidden transition-all hover-shadow">
                            <div class="card-body p-0">
                                <div class="d-flex flex-column flex-md-row">
                                    <!-- Left Section: Basic Info -->
                                    <div class="p-4 flex-grow-1 border-end-md">
                                        <div class="d-flex align-items-start justify-content-between mb-3">
                                            <div>
                                                <span class="badge rounded-pill border px-3 py-1 mb-2 x-small fw-bold" :class="getStatusBadgeClass(item)">
                                                    {{ getStatusLabel(item) }}
                                                </span>
                                                <h5 class="fw-bold text-dark mb-1">{{ item.campaign_name || __('Kampanye Tanpa Nama') }}</h5>
                                                <div class="d-flex align-items-center text-muted xx-small">
                                                    <vue-feather type="calendar" size="10" class="me-1"></vue-feather>
                                                    {{ item.formatted_date }}
                                                </div>
                                            </div>
                                            
                                            <div class="device-mini-profile d-flex align-items-center bg-light rounded-pill px-3 py-2 border">
                                                <div class="avatar-xxx-sm me-2 rounded-circle overflow-hidden">
                                                    <img v-if="item.device_pic" :src="item.device_pic" alt="Device" class="w-100 h-100 object-fit-cover">
                                                    <div v-else class="initials-placeholder w-100 h-100 d-flex align-items-center justify-content-center bg-primary text-white xx-small">
                                                        {{ item.device_name.charAt(0) }}
                                                    </div>
                                                </div>
                                                <span class="xxx-small fw-bold text-muted">{{ item.device_name }}</span>
                                            </div>
                                        </div>

                                        <div class="row g-2 mt-2">
                                            <div class="col-auto">
                                                <div class="p-2 rounded-3 bg-light border d-flex align-items-center">
                                                    <vue-feather type="file-text" size="12" class="text-primary me-2"></vue-feather>
                                                    <span class="xx-small fw-medium text-dark">{{ item.template_name }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Middle Section: Stats -->
                                    <div class="p-4 bg-light-subtle" style="min-width: 280px;">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="xx-small fw-bold text-muted uppercase tracking-wider">{{ __('Progress Pengiriman') }}</span>
                                            <div class="d-flex align-items-center gap-2">
                                                <span v-if="getETA(item)" class="badge bg-info-subtle text-info xxx-small">ETA: {{ getETA(item) }}</span>
                                                <span class="xx-small fw-bold text-primary">{{ calculateProgress(item) }}%</span>
                                            </div>
                                        </div>
                                        <div class="progress rounded-pill mb-4" style="height: 6px;">
                                            <div class="progress-bar progress-bar-animated" role="progressbar" 
                                                :style="{ width: calculateProgress(item) + '%' }" 
                                                :class="item.pending_count > 0 ? 'bg-warning' : 'bg-success'"></div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-4 text-center">
                                                <div class="h5 fw-bold text-dark mb-0">{{ item.total_target }}</div>
                                                <div class="xxx-small text-muted text-uppercase tracking-tighter">{{ __('Target') }}</div>
                                            </div>
                                            <div class="col-4 text-center">
                                                <div class="h5 fw-bold text-success mb-0">{{ item.success_count }}</div>
                                                <div class="xxx-small text-muted text-uppercase tracking-tighter">{{ __('Sukses') }}</div>
                                            </div>
                                            <div class="col-4 text-center">
                                                <div class="h5 fw-bold text-danger mb-0">{{ item.failed_count }}</div>
                                                <div class="xxx-small text-muted text-uppercase tracking-tighter">{{ __('Gagal') }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Section: Actions -->
                                    <div class="p-4 d-flex flex-row flex-md-column justify-content-center gap-2 border-start-md bg-white">
                                        <Link :href="route('client.portal.campaign.detail', { judul: item.campaign_name })" class="btn btn-sm btn-outline-primary rounded-pill px-3 xxx-small fw-bold">
                                            <vue-feather type="eye" size="12" class="me-1"></vue-feather>
                                            {{ __('DETAIL') }}
                                        </Link>
                                        <Link :href="route('chat')" class="btn btn-sm btn-soft-primary rounded-pill px-3 xxx-small fw-bold">
                                            <vue-feather type="message-circle" size="12" class="me-1"></vue-feather>
                                            {{ __('CHAT') }}
                                        </Link>
                                        <button v-if="item.failed_count > 0" 
                                                @click="$inertia.post(route('client.portal.campaign.retry'), { judul: item.campaign_name })"
                                                class="btn btn-sm btn-soft-danger rounded-pill px-3 xxx-small fw-bold">
                                            <vue-feather type="refresh-cw" size="12" class="me-1"></vue-feather>
                                            {{ __('RE-SEND FAILED') }}
                                        </button>
                                        <a :href="route('client.portal.campaign.export', { judul: item.campaign_name })" class="btn btn-sm btn-light rounded-pill px-3 xxx-small fw-bold border">
                                            <vue-feather type="download" size="12" class="me-1"></vue-feather>
                                            {{ __('EXPORT') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Empty State -->
                <div v-else class="col-12 text-center py-5">
                    <div class="empty-state-icon mb-3">
                        <vue-feather type="clipboard" size="48" class="text-muted opacity-25"></vue-feather>
                    </div>
                    <h5 class="fw-bold text-muted">{{ __('Belum ada riwayat blast') }}</h5>
                    <p class="text-muted x-small">{{ __('Kampanye yang Anda buat akan muncul di sini.') }}</p>
                    <Link v-if="user?.username !== 'tdwresource'" :href="route('client.portal.campaign.create')" class="btn btn-primary rounded-pill px-4 mt-2">
                        {{ __('Buat Kampanye Sekarang') }}
                    </Link>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>

<style scoped>
.campaign-card {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(0,0,0,0.05) !important;
}

.hover-shadow:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1) !important;
    border-color: rgba(59, 130, 246, 0.2) !important;
}

.avatar-xxx-sm {
    width: 20px;
    height: 20px;
}

.btn-soft-primary {
    background: #eff6ff;
    color: #3b82f6;
    border: 1px solid #dbeafe;
}

.btn-soft-primary:hover {
    background: #dbeafe;
}

.btn-soft-danger {
    background: #fef2f2;
    color: #dc2626;
    border: 1px solid #fee2e2;
}

.btn-soft-danger:hover {
    background: #fee2e2;
}

.tracking-tighter { letter-spacing: -0.02em; }
.tracking-wider { letter-spacing: 0.05em; }

@media (min-width: 768px) {
    .border-end-md { border-right: 1px solid rgba(0,0,0,0.05) !important; }
    .border-start-md { border-left: 1px solid rgba(0,0,0,0.05) !important; }
}

.progress { background-color: #f1f5f9; }

.bg-warning-subtle { background-color: #fffbeb; }
.text-warning { color: #d97706; }
.border-warning-subtle { border-color: #fef3c7; }

.bg-success-subtle { background-color: #f0fdf4; }
.text-success { color: #166534; }
.border-success-subtle { border-color: #dcfce7; }

.bg-danger-subtle { background-color: #fef2f2; }
.text-danger { color: #991b1b; }
.border-danger-subtle { border-color: #fee2e2; }

.x-small { font-size: 12px; }
.xx-small { font-size: 11px; }
.xxx-small { font-size: 10px; }
</style>
