<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PortalLayout from '@/Layouts/PortalLayout.vue';

const props = defineProps({
    details: Object, // Paginated object
    campaign_name: String,
    user: Object
});

const getStatusBadge = (status) => {
    switch(Number(status)) {
        case 2: return 'bg-success-subtle text-success border-success-subtle';
        case 3: return 'bg-danger-subtle text-danger border-danger-subtle';
        default: return 'bg-warning-subtle text-warning border-warning-subtle';
    }
};

const getStatusLabel = (status) => {
    switch(Number(status)) {
        case 2: return __('Sent');
        case 3: return __('Failed');
        default: return __('Pending');
    }
};
</script>

<template>
    <PortalLayout>
        <Head :title="'Detail: ' + campaign_name" />

        <div class="container-fluid py-4 px-0">
            <!-- Header Section (Hide on print) -->
            <div class="d-flex justify-content-between align-items-center mb-4 px-3 d-print-none">
                <div class="d-flex align-items-center">
                    <Link :href="route('client.portal.campaign.history')" class="btn btn-icon-v2 me-3 rounded-circle shadow-sm">
                        <vue-feather type="arrow-left" size="18"></vue-feather>
                    </Link>
                    <div>
                        <h4 class="fw-bold text-dark mb-1">{{ campaign_name || __('Detail Kampanye') }}</h4>
                        <p class="text-muted x-small mb-0">{{ __('Laporan pengiriman pesan untuk kampanye ini') }}</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button @click="window.print()" class="btn btn-sm btn-light rounded-pill px-4 fw-bold border shadow-sm">
                        <vue-feather type="printer" size="14" class="me-2"></vue-feather>
                        {{ __('PRINT REPORT') }}
                    </button>
                    <a :href="route('client.portal.campaign.export', { judul: campaign_name })" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold shadow-sm">
                        <vue-feather type="download" size="14" class="me-2"></vue-feather>
                        {{ __('DOWNLOAD CSV') }}
                    </a>
                </div>
            </div>

            <!-- Print-Only Header -->
            <div class="d-none d-print-block px-3 mb-5">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3">
                    <div>
                        <h2 class="fw-bold text-dark mb-1">{{ __('LAPORAN KAMPANYE BLAST') }}</h2>
                        <h4 class="text-primary mb-0">{{ campaign_name }}</h4>
                    </div>
                    <div class="text-end">
                        <div class="fw-bold h5 mb-0">AiWhat</div>
                        <div class="xxx-small text-muted text-uppercase tracking-widest">Premium Blast Service</div>
                    </div>
                </div>
                <p class="mt-3 x-small text-muted">{{ __('Dicetak pada') }}: {{ new Date().toLocaleString() }}</p>
            </div>

            <!-- Stats Dashboard Section -->
            <div class="px-3 mb-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                            <div class="card-body p-3">
                                <div class="xxx-small fw-bold text-muted text-uppercase tracking-wider mb-2">{{ __('Total Target') }}</div>
                                <div class="d-flex align-items-end justify-content-between">
                                    <h3 class="fw-bold mb-0 text-dark">{{ stats.total }}</h3>
                                    <div class="p-2 bg-light rounded-3">
                                        <vue-feather type="users" size="16" class="text-muted"></vue-feather>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 bg-white border-start border-4 border-success">
                            <div class="card-body p-3">
                                <div class="xxx-small fw-bold text-success text-uppercase tracking-wider mb-2">{{ __('Sukses Terkirim') }}</div>
                                <div class="d-flex align-items-end justify-content-between">
                                    <h3 class="fw-bold mb-0 text-success">{{ stats.success }}</h3>
                                    <div class="p-2 bg-success-subtle rounded-3">
                                        <vue-feather type="check-circle" size="16" class="text-success"></vue-feather>
                                    </div>
                                </div>
                                <div class="progress mt-2" style="height: 4px;">
                                    <div class="progress-bar bg-success" :style="{ width: (stats.success / stats.total * 100) + '%' }"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 bg-white border-start border-4 border-danger">
                            <div class="card-body p-3">
                                <div class="xxx-small fw-bold text-danger text-uppercase tracking-wider mb-2">{{ __('Gagal Kirim') }}</div>
                                <div class="d-flex align-items-end justify-content-between">
                                    <h3 class="fw-bold mb-0 text-danger">{{ stats.failed }}</h3>
                                    <div class="p-2 bg-danger-subtle rounded-3">
                                        <vue-feather type="x-circle" size="16" class="text-danger"></vue-feather>
                                    </div>
                                </div>
                                <div class="progress mt-2" style="height: 4px;">
                                    <div class="progress-bar bg-danger" :style="{ width: (stats.failed / stats.total * 100) + '%' }"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 h-100 bg-white border-start border-4 border-warning">
                            <div class="card-body p-3">
                                <div class="xxx-small fw-bold text-warning text-uppercase tracking-wider mb-2">{{ __('Masih Antri') }}</div>
                                <div class="d-flex align-items-end justify-content-between">
                                    <h3 class="fw-bold mb-0 text-warning">{{ stats.pending }}</h3>
                                    <div class="p-2 bg-warning-subtle rounded-3">
                                        <vue-feather type="clock" size="16" class="text-warning"></vue-feather>
                                    </div>
                                </div>
                                <div class="progress mt-2" style="height: 4px;">
                                    <div class="progress-bar bg-warning" :style="{ width: (stats.pending / stats.total * 100) + '%' }"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="px-3">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white py-3 border-bottom border-light d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0 small">{{ __('Daftar Penerima') }}</h6>
                        <span class="badge bg-light text-muted xx-small fw-bold border">{{ details.total }} {{ __('Total Pesan') }}</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="px-4 py-3 xxx-small fw-bold text-muted uppercase tracking-wider">{{ __('No. Telp') }}</th>
                                    <th class="py-3 xxx-small fw-bold text-muted uppercase tracking-wider">{{ __('Waktu') }}</th>
                                    <th class="py-3 xxx-small fw-bold text-muted uppercase tracking-wider">{{ __('Status') }}</th>
                                    <th class="px-4 py-3 xxx-small fw-bold text-muted uppercase tracking-wider">{{ __('Keterangan') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(row, index) in details.data" :key="index">
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-xxx-sm me-2 rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center">
                                                <vue-feather type="phone" size="10"></vue-feather>
                                            </div>
                                            <span class="xx-small fw-bold text-dark">{{ row.phone }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <span class="xxx-small text-muted">{{ new Date(row.created_at).toLocaleString('id-ID') }}</span>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge rounded-pill border px-2 py-1 xxx-small fw-bold" :class="getStatusBadge(row.status)">
                                            {{ getStatusLabel(row.status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="xxx-small text-muted text-truncate d-block" style="max-width: 250px;">
                                            {{ row.error_log || '-' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr v-if="details.data.length === 0">
                                    <td colspan="4" class="text-center py-5 text-muted small">{{ __('Tidak ada data ditemukan.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination Footer -->
                    <div v-if="details.links.length > 3" class="card-footer bg-white py-3 border-top border-light">
                        <nav class="d-flex justify-content-center">
                            <ul class="pagination pagination-sm mb-0">
                                <li v-for="(link, lIndex) in details.links" :key="lIndex" 
                                    class="page-item" :class="{ 'active': link.active, 'disabled': !link.url }">
                                    <Link class="page-link rounded-pill mx-1 px-3 border-0 shadow-sm" 
                                          :href="link.url || '#'" 
                                          v-html="link.label"></Link>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>

<style scoped>
.btn-icon-v2 {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border: 1px solid #e2e8f0;
    color: #64748b;
    transition: all 0.2s;
}

.btn-icon-v2:hover {
    background: #f8fafc;
    color: #3b82f6;
}

.avatar-xxx-sm {
    width: 24px;
    height: 24px;
}

.bg-primary-subtle { background-color: #eff6ff; }
.text-primary { color: #3b82f6; }

.bg-success-subtle { background-color: #f0fdf4; }
.text-success { color: #166534; }
.border-success-subtle { border-color: #dcfce7; }

.bg-danger-subtle { background-color: #fef2f2; }
.text-danger { color: #991b1b; }
.border-danger-subtle { border-color: #fee2e2; }

.bg-warning-subtle { background-color: #fffbeb; }
.text-warning { color: #d97706; }
.border-warning-subtle { border-color: #fef3c7; }

.tracking-wider { letter-spacing: 0.05em; }
.x-small { font-size: 12px; }
.xx-small { font-size: 11px; }
.xxx-small { font-size: 10px; }

.page-link {
    color: #64748b;
    font-size: 11px;
    font-weight: 600;
}

.page-item.active .page-link {
    background-color: #3b82f6;
    color: white;
}
</style>
