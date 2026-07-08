<template>
    <MainLayout>
        <div class="page-wrapper">
            <div class="content container-fluid">
                <CrmTabs current="logs" />
                <!-- HERO HEADER -->
                <div class="rounded-4 mb-4 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
                     style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                             <i class="fas fa-history" style="color:#c7d2fe;font-size:1.15rem;"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold text-white">{{ __('Log Aktivitas CRM') }}</h4>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <!-- Filters -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <select class="form-select" v-model="filters.type" @change="applyFilters">
                                    <option value="">{{ __('Semua Tipe') }}</option>
                                    <option value="blast">{{ __('Blast') }}</option>
                                    <option value="schedule">{{ __('Schedule') }}</option>
                                    <option value="periodic">{{ __('Periodic') }}</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select class="form-select" v-model="filters.status" @change="applyFilters">
                                    <option value="">{{ __('Semua Status') }}</option>
                                    <option value="sent">{{ __('Terkirim') }}</option>
                                    <option value="failed">{{ __('Gagal') }}</option>
                                    <option value="pending">{{ __('Pending') }}</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" v-model="filters.search" @keyup.enter="applyFilters" :placeholder="__('Cari nomor / pesan...')">
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-primary w-100" @click="applyFilters">{{ __('Filter') }}</button>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('Waktu') }}</th>
                                        <th>{{ __('Tipe') }}</th>
                                        <th>{{ __('Target') }}</th>
                                        <th>{{ __('Pesan') }}</th>
                                        <th>{{ __('Status') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="log in logs.data" :key="log.id">
                                        <td>{{ formatDate(log.created_at) }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ log.type }}</span>
                                        </td>
                                        <td>{{ log.target }}</td>
                                        <td>
                                            <div class="text-truncate" style="max-width: 250px;" :title="log.message">
                                                {{ log.message }}
                                            </div>
                                        </td>
                                        <td>
                                            <span v-if="log.status === 'sent'" class="badge bg-success">{{ __('Terkirim') }}</span>
                                            <span v-else-if="log.status === 'failed'" class="badge bg-danger">{{ __('Gagal') }}</span>
                                            <span v-else class="badge bg-warning text-dark">{{ __('Pending') }}</span>
                                        </td>
                                    </tr>
                                    <tr v-if="logs.data.length === 0">
                                        <td colspan="5" class="text-center">{{ __('Tidak ada log aktivitas.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-3 d-flex justify-content-end">
                            <nav aria-label="Page navigation">
                                <ul class="pagination">
                                    <li class="page-item" :class="{ disabled: !link.url, active: link.active }" v-for="link in logs.links" :key="link.label">
                                        <button class="page-link" @click="goToPage(link.url)" v-html="link.label"></button>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>

                <!-- Guide Section -->
                <div class="row mt-4 mb-5 mx-2">
                    <div class="col-md-12">
                        <div class="card bg-white shadow-sm border-0 rounded-4">
                            <div class="card-header bg-light border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center" style="cursor: pointer;" @click="showGuide = !showGuide">
                                <h4 class="card-title text-primary fw-bold mb-0">
                                    <i class="fas fa-history me-2"></i>{{ __('Mengenal Log Aktivitas') }}
                                </h4>
                                <i class="fas" :class="showGuide ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                            </div>
                            <div v-show="showGuide" class="card-body px-4 pb-4">
                                <p class="text-muted mb-4">
                                    {{ __('Pantau semua riwayat pengiriman pesan dari berbagai modul di satu tempat. Gunakan filter untuk mempermudah pencarian log spesifik.') }}
                                </p>

                                <div class="row g-4">
                                    <!-- 1. Tipe Pengiriman -->
                                    <div class="col-lg-4">
                                        <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                            <div class="flex-shrink-0 me-3 text-info">
                                                <i class="fas fa-layer-group fa-2x"></i>
                                            </div>
                                            <div>
                                                <h6 class="fw-bold text-dark mb-1">{{ __('Tipe Pengiriman') }}</h6>
                                                <p class="small text-secondary mb-0">
                                                    {{ __('Kenali dari mana pesan berasal: ') }} <b>Blast</b> {{ __('(Pesan massal), ') }} <b>Schedule</b> {{ __('(Pesan terjadwal), atau ') }} <b>Periodic</b> {{ __('(Pesan berkala/rutin).') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 2. Status Pesan -->
                                    <div class="col-lg-4">
                                        <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                            <div class="flex-shrink-0 me-3 text-success">
                                                <i class="fas fa-check-double fa-2x"></i>
                                            </div>
                                            <div>
                                                <h6 class="fw-bold text-dark mb-1">{{ __('Status Pesan') }}</h6>
                                                <p class="small text-secondary mb-0">
                                                    {{ __('Status pengiriman real-time: ') }} <b>Terkirim</b> {{ __('(Berhasil diterima), ') }} <b>Pending</b> {{ __('(Sedang dalam antrean), atau ') }} <b>Gagal</b> {{ __('(Koneksi perangkat terputus/nomor tidak valid).') }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 3. Pencarian & Filter -->
                                    <div class="col-lg-4">
                                        <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                            <div class="flex-shrink-0 me-3 text-primary">
                                                <i class="fas fa-search fa-2x"></i>
                                            </div>
                                            <div>
                                                <h6 class="fw-bold text-dark mb-1">{{ __('Pencarian & Filter') }}</h6>
                                                <p class="small text-secondary mb-0">
                                                    {{ __('Gunakan form filter di atas untuk mencari pesan berdasarkan nomor tujuan atau sebagian isi pesan dengan cepat.') }}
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
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import CrmTabs from '@/Components/CrmTabs.vue';

const __ = (key) => {
    const translations = usePage().props.translations || {};
    return translations[key] || key;
};

const props = defineProps({
    logs: Object,
    filters: Object
});

const showGuide = ref(false);

const filters = ref({
    type: props.filters?.type || '',
    status: props.filters?.status || '',
    search: props.filters?.search || ''
});

function applyFilters() {
    router.get(route('logs.index'), filters.value, {
        preserveState: true,
        replace: true
    });
}

function goToPage(url) {
    if (url) {
        router.get(url, filters.value, {
            preserveState: true,
            replace: true
        });
    }
}

function formatDate(dateString) {
    const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
    const locale = typeof document !== 'undefined' && document.documentElement.lang === 'en' ? 'en-US' : 'id-ID';
    return new Date(dateString).toLocaleDateString(locale, options);
}
</script>
