<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
const { t } = useI18n();
import axios from 'axios';
import Swal from 'sweetalert2';

defineOptions({ layout: MainLayout });

const places = ref([]);
const pagination = ref({});
const search = ref('');
const perPage = ref('15');
const isLoading = ref(false);

const fetchMasterList = async (page = 1) => {
    isLoading.value = true;
    try {
        const response = await axios.get(route('data_jelajah.master.list'), {
            params: { page, search: search.value, perPage: perPage.value }
        });
        places.value = response.data.data;
        pagination.value = response.data;
    } catch (err) {
        console.error('Failed to load master list:', err);
    } finally {
        isLoading.value = false;
    }
};

const getPageFromUrl = (url) => {
    if (!url) return 1;
    const match = url.match(/page=(\d+)/);
    return match ? parseInt(match[1]) : 1;
};

const handleDelete = async (id) => {
    const confirm = await Swal.fire({
        title: t('master_page.delete.confirm_title'),
        text: t('master_page.delete.confirm_text'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6c757d',
        confirmButtonText: t('master_page.delete.confirm_btn'),
        cancelButtonText: t('master_page.delete.cancel_btn')
    });

    if (!confirm.isConfirmed) return;

    isLoading.value = true;
    try {
        const response = await axios.delete(route('data_jelajah.master.delete', id));
        if (response.data.success) {
            Swal.fire({
                title: t('master_page.delete.success_title'),
                text: response.data.message,
                icon: 'success',
                confirmButtonColor: '#f59e0b'
            });
            fetchMasterList();
        }
    } catch (err) {
        Swal.fire({
                title: t('master_page.delete.error_title'),
                text: err.response?.data?.message || t('master_page.delete.error_text'),
                icon: 'error',
                confirmButtonColor: '#ef4444'
        });
    } finally {
        isLoading.value = false;
    }
};

onMounted(() => fetchMasterList());
</script>

<template>
    <Head :title="$t('master_page.head_title')" />
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">{{ $t('master_page.page_title') }}</h3>
                        <p class="text-muted small">{{ $t('master_page.page_subtitle') }}</p>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <h5 class="fw-bold mb-0 text-dark">{{ $t('master_page.header_title') }}</h5>
                    <div class="d-flex align-items-center gap-2">
                        <select v-model="perPage" @change="fetchMasterList(1)" class="form-select form-select-sm bg-light border-light-2 rounded-pill px-3 text-muted shadow-none cursor-pointer" style="width: auto; font-size: 0.875rem; min-width: 110px;">
                            <option value="15">{{ $t('DataJelajah.temp_page.show_prefix') }} 15</option>
                            <option value="50">{{ $t('DataJelajah.temp_page.show_prefix') }} 50</option>
                            <option value="100">{{ $t('DataJelajah.temp_page.show_prefix') }} 100</option>
                            <option value="300">{{ $t('DataJelajah.temp_page.show_prefix') }} 300</option>
                            <option value="500">{{ $t('DataJelajah.temp_page.show_prefix') }} 500</option>
                            <option value="all">{{ $t('DataJelajah.temp_page.show_all') }}</option>
                        </select>
                        <div class="search-box">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-light-2"><i class="feather feather-search text-muted"></i></span>
                                <input v-model="search" @input="fetchMasterList(1)" type="text" class="form-control bg-light border-light-2 rounded-end-pill px-3" style="width: 250px;" :placeholder="$t('master_page.search_placeholder')">
                            </div>
                        </div>
                    </div>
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
                                        <th>{{ $t('master_page.table.name') }}</th>
                                        <th>{{ $t('master_page.table.phone') }}</th>
                                        <th>{{ $t('master_page.table.email') }}</th>
                                        <th>{{ $t('master_page.table.rating') }}</th>
                                        <th>{{ $t('master_page.table.social') }}</th>
                                        <th>{{ $t('master_page.table.source') }}</th>
                                        <th>{{ $t('master_page.table.city') }}</th>
                                        <th>{{ $t('master_page.table.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="p in places" :key="p.id">
                                        <td class="fw-bold text-dark">
                                            {{ p.name }}
                                            <div class="small text-muted font-monospace mt-1" v-if="p.place_id" style="font-size: 10px;">ID: {{ p.place_id }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-gold text-dark font-monospace px-2 py-1_5 rounded">
                                                <i class="feather feather-phone me-1"></i>{{ p.phone }}
                                            </span>
                                        </td>
                                        <td>{{ p.email || '-' }}</td>
                                        <td>
                                            <div class="d-flex align-items-center" v-if="p.rating">
                                                <span class="fw-bold me-1 text-gold">{{ p.rating }}</span>
                                                <i class="fas fa-star text-warning"></i>
                                            </div>
                                            <span v-else class="text-muted">-</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a v-if="p.social_instagram" :href="p.social_instagram" target="_blank" class="btn btn-sm btn-outline-danger p-1_5 rounded-circle" title="Instagram">
                                                    <i class="fab fa-instagram"></i>
                                                </a>
                                                <a v-if="p.social_facebook" :href="p.social_facebook" target="_blank" class="btn btn-sm btn-outline-primary p-1_5 rounded-circle" title="Facebook">
                                                    <i class="fab fa-facebook-f"></i>
                                                </a>
                                                <a v-if="p.social_tiktok" :href="p.social_tiktok" target="_blank" class="btn btn-sm btn-outline-dark p-1_5 rounded-circle" title="TikTok">
                                                    <i class="fab fa-tiktok"></i>
                                                </a>
                                                <span v-if="!p.social_instagram && !p.social_facebook && !p.social_tiktok" class="text-muted small">-</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill text-uppercase px-2" :class="p.source === 'google' ? 'bg-soft-primary text-primary' : 'bg-soft-secondary text-secondary'">
                                                {{ p.source }}
                                            </span>
                                        </td>
                                        <td>{{ p.city || '-' }}</td>
                                        <td>
                                            <button type="button" @click="handleDelete(p.id)" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                <i class="feather feather-trash me-1"></i> {{ $t('master_page.delete.btn_text') }}
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="places.length === 0">
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <div class="mb-3">
                                                <i class="feather feather-info text-muted opacity-50" style="font-size: 48px;"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark">{{ $t('master_page.empty.title') }}</h6>
                                            <p class="small text-muted">{{ $t('master_page.empty.desc') }}</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Laravel Styled Pagination -->
                        <nav v-if="pagination.links && pagination.links.length > 3" class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 gap-3">
                            <div class="small text-muted">
                                {{ $t('master_page.pagination', { from: pagination.from, to: pagination.to, total: pagination.total }) }}
                            </div>
                            <ul class="pagination pagination-sm mb-0">
                                <li v-for="link in pagination.links" :key="link.label" class="page-item" :class="{ 'active': link.active, 'disabled': !link.url }">
                                    <button class="page-link" @click="fetchMasterList(getPageFromUrl(link.url))" v-html="link.label" :disabled="!link.url"></button>
                                </li>
                            </ul>
                        </nav>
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

.text-gold {
    color: #f59e0b !important;
}

.bg-gold {
    background-color: #f59e0b !important;
}

.py-1_5 {
    padding-top: 0.375rem !important;
    padding-bottom: 0.375rem !important;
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
