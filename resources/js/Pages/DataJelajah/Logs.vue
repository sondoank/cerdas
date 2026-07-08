<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Swal from 'sweetalert2';
import i18n from '@/i18n';

defineOptions({ layout: MainLayout });

const logs = ref([]);
const pagination = ref({});
const isLoading = ref(false);
const showGuide = ref(false);

const t = (key, params) => i18n.global.t(key, params);

const fetchLogs = async (page = 1) => {
    isLoading.value = true;
    try {
        const response = await axios.get(route('data_jelajah.logs.list'), {
            params: { page }
        });
        logs.value = response.data.data;
        pagination.value = response.data;
    } catch (err) {
        console.error('Failed to load scraper logs:', err);
    } finally {
        isLoading.value = false;
    }
};

const getPageFromUrl = (url) => {
    if (!url) return 1;
    const match = url.match(/page=(\d+)/);
    return match ? parseInt(match[1]) : 1;
};

const handleClear = async () => {
    const confirm = await Swal.fire({
        title: t('alert.logs.clear_confirm.title'),
        text: t('alert.logs.clear_confirm.text'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6c757d',
        confirmButtonText: t('alert.logs.clear_confirm.confirm_btn'),
        cancelButtonText: t('alert.logs.clear_confirm.cancel_btn')
    });

    if (!confirm.isConfirmed) return;

    isLoading.value = true;
    try {
        const response = await axios.post(route('data_jelajah.logs.clear'));
        if (response.data.success) {
            Swal.fire({
                title: t('alert.logs.clear_success.title'),
                text: response.data.message,
                icon: 'success',
                confirmButtonColor: '#f59e0b'
            });
            fetchLogs(1);
        }
    } catch (err) {
        Swal.fire({
            title: t('alert.logs.clear_failed.title'),
            text: t('alert.logs.clear_failed.text'),
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        isLoading.value = false;
    }
};

const formatDateTime = (dateStr) => {
    const date = new Date(dateStr);
    const locale = i18n.global.locale.value === 'id' ? 'id-ID' : 'en-US';
    return date.toLocaleString(locale, {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
};

onMounted(() => fetchLogs());
</script>

<template>
    <Head :title="$t('DataJelajah.logs_page.head_title')" />
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="d-md-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="page-title text-gradient">{{ $t('DataJelajah.logs_page.page_title') }}</h3>
                        <p class="text-muted small mb-md-0">{{ $t('DataJelajah.logs_page.page_subtitle') }}</p>
                    </div>
                    <div class="mt-3 mt-md-0" v-if="$page.props.auth?.role_id === 1">
                        <button type="button" @click="handleClear" class="btn btn-outline-danger btn-rounded px-4" :disabled="logs.length === 0">
                            <i class="feather feather-trash-2 me-1"></i> {{ $t('DataJelajah.logs_page.btn_clear') }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold mb-0 text-dark">{{ $t('DataJelajah.logs_page.card_title') }}</h5>
                </div>

                <div class="card-body p-4">
                    <div v-if="isLoading" class="text-center py-5">
                        <div class="spinner-border text-gold" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>

                    <div v-else>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ $t('DataJelajah.logs_page.col_user') }}</th>
                                        <th>{{ $t('DataJelajah.logs_page.col_keyword') }}</th>
                                        <th>{{ $t('DataJelajah.logs_page.col_mode') }}</th>
                                        <th>{{ $t('DataJelajah.logs_page.col_source') }}</th>
                                        <th>{{ $t('DataJelajah.logs_page.col_results') }}</th>
                                        <th>{{ $t('DataJelajah.logs_page.col_time') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="l in logs" :key="l.id">
                                        <td>
                                            <div class="fw-bold text-dark">{{ l.user?.name || $t('DataJelajah.logs_page.user_system') }}</div>
                                            <small class="text-muted" v-if="l.user?.email">{{ l.user?.email }}</small>
                                        </td>
                                        <td>
                                            <div class="text-dark fw-medium">{{ l.keyword }}</div>
                                            <small class="text-muted font-monospace" v-if="l.latitude && l.longitude" style="font-size: 10px;">
                                                <i class="feather feather-map-pin me-1"></i>{{ l.latitude }}, {{ l.longitude }} ({{ $t('DataJelajah.logs_page.radius') }} {{ l.radius_km }}Km)
                                            </small>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill text-uppercase px-2" :class="l.search_mode === 'radius' ? 'bg-soft-info text-info' : 'bg-soft-dark text-dark'">
                                                {{ l.search_mode }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill text-uppercase px-2" :class="l.source_used === 'google' ? 'bg-soft-primary text-primary' : 'bg-soft-secondary text-secondary'">
                                                {{ l.source_used }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="fw-bold text-success"><i class="feather feather-plus-circle me-1"></i>{{ l.results_found }} {{ $t('DataJelajah.logs_page.prospects') }}</span>
                                        </td>
                                        <td class="small text-muted">{{ formatDateTime(l.created_at) }}</td>
                                    </tr>
                                    <tr v-if="logs.length === 0">
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <div class="mb-3">
                                                <i class="feather feather-activity text-muted opacity-50" style="font-size: 48px;"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark">{{ $t('DataJelajah.logs_page.empty_title') }}</h6>
                                            <p class="small text-muted">{{ $t('DataJelajah.logs_page.empty_desc') }}</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Laravel Styled Pagination -->
                        <nav v-if="pagination.links && pagination.links.length > 3" class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 gap-3">
                            <div class="small text-muted">
                                {{ $t('DataJelajah.logs_page.showing', { from: pagination.from, to: pagination.to, total: pagination.total }) }}
                            </div>
                            <ul class="pagination pagination-sm mb-0">
                                <li v-for="link in pagination.links" :key="link.label" class="page-item" :class="{ 'active': link.active, 'disabled': !link.url }">
                                    <button class="page-link" @click="fetchLogs(getPageFromUrl(link.url))" v-html="link.label" :disabled="!link.url"></button>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Guide & Workflow Cards -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-slate-800 border-slate-700 text-start">
                        <div class="card-header bg-slate-900 border-0 pt-4 px-4 d-flex justify-content-between align-items-center" style="cursor: pointer;" @click="showGuide = !showGuide">
                            <div>
                                <h5 class="fw-bold mb-0 text-gold">
                                    <i class="feather feather-help-circle me-2"></i> {{ t('DataJelajah.logs_page.guide.title') }}
                                </h5>
                                <p class="text-slate-400 small mt-1 mb-0">{{ t('DataJelajah.logs_page.guide.subtitle') }}</p>
                            </div>
                            <button class="btn btn-sm btn-outline-secondary border-0 text-slate-400 p-1">
                                <i class="feather fs-4" :class="showGuide ? 'feather-chevron-up' : 'feather-chevron-down'"></i>
                            </button>
                        </div>
                        <div v-show="showGuide" class="card-body px-4 pb-4 bg-slate-900 pt-4">
                            <div class="row g-4">
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">1</span> {{ t('DataJelajah.logs_page.guide.card1_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ t('DataJelajah.logs_page.guide.card1_desc') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">2</span> {{ t('DataJelajah.logs_page.guide.card2_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ t('DataJelajah.logs_page.guide.card2_desc') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">3</span> {{ t('DataJelajah.logs_page.guide.card3_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ t('DataJelajah.logs_page.guide.card3_desc') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">4</span> {{ t('DataJelajah.logs_page.guide.card4_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ t('DataJelajah.logs_page.guide.card4_desc') }}</p>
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
    background: linear-gradient(45deg, #1e293b, #d97706);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}

.bg-slate-900 {
    background-color: #0b0f19 !important;
}

.bg-slate-800 {
    background-color: #0f172a !important;
}

.border-slate-700 {
    border-color: #334155 !important;
}

.text-slate-400 {
    color: #94a3b8 !important;
}

.text-gold {
    color: #f59e0b !important;
}

.bg-gold {
    background-color: #f59e0b !important;
}

.btn-outline-danger {
    border-color: #ef4444 !important;
    color: #ef4444 !important;
    transition: all 0.3s ease !important;
}

.btn-outline-danger:hover:not(:disabled) {
    background-color: #ef4444 !important;
    color: #ffffff !important;
}

.border-light-2 {
    border-color: #e2e8f0 !important;
}

.bg-soft-primary {
    background-color: rgba(13, 110, 253, 0.1) !important;
}

.bg-soft-secondary {
    background-color: rgba(108, 117, 125, 0.1) !important;
}

.bg-soft-info {
    background-color: rgba(0, 184, 212, 0.1) !important;
}

.bg-soft-dark {
    background-color: rgba(30, 41, 59, 0.1) !important;
}

.text-dark {
    color: #1e293b !important;
}

/* Pagination custom alignment */
.page-item.active .page-link {
    background-color: #f59e0b !important;
    border-color: #f59e0b !important;
    color: #ffffff !important;
}

.page-link {
    color: #475569;
    border-radius: 4px;
    margin: 0 2px;
}

.page-link:hover {
    color: #d97706;
    background-color: #fffbeb;
}
</style>
