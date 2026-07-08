<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import axios from 'axios';
import Swal from 'sweetalert2';
import i18n from '@/i18n';

defineOptions({ layout: MainLayout });

const places = ref([]);
const pagination = ref({});
const search = ref('');
const perPage = ref('15');
const selectedIds = ref([]);
const isLoading = ref(false);
const enrichingIds = ref({});
const showGuide = ref(false);

const enrichPhoneForPlace = async (placeId) => {
    enrichingIds.value[placeId] = true;
    try {
        const response = await axios.post(route('data_jelajah.temp.enrich_phone'), { id: placeId });
        if (response.data.success) {
            // Update the locally stored place with the newly discovered phone details instantly
            const idx = places.value.findIndex(p => p.id === placeId);
            if (idx !== -1) {
                places.value[idx].phone = response.data.phone;
                places.value[idx].email = response.data.email;
                places.value[idx].rating = response.data.rating;
                places.value[idx].source = response.data.source;
            }

            Swal.fire({
                title: i18n.global.t('alert.temp.enrich_success.title'),
                text: i18n.global.t('alert.temp.enrich_success.text'),
                icon: 'success',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        }
    } catch (err) {
        Swal.fire({
            title: i18n.global.t('alert.temp.enrich_failed.title'),
            text: i18n.global.t('alert.temp.enrich_failed.text'),
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        enrichingIds.value[placeId] = false;
    }
};

const fetchTempList = async (page = 1) => {
    isLoading.value = true;
    try {
        const response = await axios.get(route('data_jelajah.temp.list'), {
            params: { page, search: search.value, perPage: perPage.value }
        });
        places.value = response.data.data;
        pagination.value = response.data;
    } catch (err) {
        console.error('Failed to fetch temporary data:', err);
    } finally {
        isLoading.value = false;
    }
};

const getPageFromUrl = (url) => {
    if (!url) return 1;
    const match = url.match(/page=(\d+)/);
    return match ? parseInt(match[1]) : 1;
};

const handleSaveSelected = async () => {
    if (selectedIds.value.length === 0) {
        Swal.fire({
            title: i18n.global.t('alert.temp.select_first.title'),
            text: i18n.global.t('alert.temp.select_first.text'),
            icon: 'info',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }

    isLoading.value = true;
    try {
        const response = await axios.post(route('data_jelajah.temp.save'), { ids: selectedIds.value });
        if (response.data.success) {
            Swal.fire({
                title: i18n.global.t('alert.temp.saved.title'),
                text: response.data.message,
                icon: 'success',
                confirmButtonColor: '#28a745'
            });
            selectedIds.value = [];
            fetchTempList();
        }
    } catch (err) {
        Swal.fire({
            title: i18n.global.t('alert.temp.save_failed.title'),
            text: i18n.global.t('alert.temp.save_failed.text'),
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        isLoading.value = false;
    }
};

const handleDeleteSelected = async () => {
    if (selectedIds.value.length === 0) return;

    const confirm = await Swal.fire({
        title: i18n.global.t('alert.temp.delete_confirm.title'),
        text: i18n.global.t('alert.temp.delete_confirm.text'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6c757d',
        confirmButtonText: i18n.global.t('alert.temp.delete_confirm.confirm_btn'),
        cancelButtonText: i18n.global.t('alert.temp.delete_confirm.cancel_btn')
    });

    if (!confirm.isConfirmed) return;

    isLoading.value = true;
    try {
        await axios.post(route('data_jelajah.temp.delete'), { ids: selectedIds.value });
        selectedIds.value = [];
        fetchTempList();
    } catch (err) {
        Swal.fire({
            title: i18n.global.t('alert.temp.delete_failed.title'),
            text: i18n.global.t('alert.temp.delete_failed.text'),
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        isLoading.value = false;
    }
};

const handleClearAll = async () => {
    const confirm = await Swal.fire({
        title: i18n.global.t('alert.temp.clear_confirm.title'),
        text: i18n.global.t('alert.temp.clear_confirm.text'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6c757d',
        confirmButtonText: i18n.global.t('alert.temp.clear_confirm.confirm_btn'),
        cancelButtonText: i18n.global.t('alert.temp.clear_confirm.cancel_btn')
    });

    if (!confirm.isConfirmed) return;

    isLoading.value = true;
    try {
        await axios.post(route('data_jelajah.temp.clear'));
        selectedIds.value = [];
        fetchTempList(1);
    } catch (err) {
        Swal.fire({
            title: i18n.global.t('alert.temp.clear_failed.title'),
            text: i18n.global.t('alert.temp.clear_failed.text'),
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        isLoading.value = false;
    }
};

const toggleSelectAll = (e) => {
    if (e.target.checked) {
        selectedIds.value = places.value.map(p => p.id);
    } else {
        selectedIds.value = [];
    }
};

// Pilih semua data yang memiliki nomor telepon
const selectAllWithPhone = () => {
    selectedIds.value = places.value.filter(p => p.phone).map(p => p.id);
    if (selectedIds.value.length > 0) {
        Swal.fire({
            title: `${selectedIds.value.length} data terpilih`,
            text: 'Semua data yang memiliki nomor telepon telah di-centang. Klik tombol Simpan untuk menyimpannya ke Bank Data.',
            icon: 'success',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    } else {
        Swal.fire({
            title: 'Tidak ada data bernomor',
            text: 'Tidak ditemukan data dengan nomor telepon di halaman ini.',
            icon: 'info',
            confirmButtonColor: '#f59e0b'
        });
    }
};

// Hapus semua data yang tidak memiliki nomor telepon
const deleteWithoutPhone = async () => {
    const noPhoneItems = places.value.filter(p => !p.phone);
    if (noPhoneItems.length === 0) {
        Swal.fire({
            title: 'Sudah bersih!',
            text: 'Semua data di halaman ini sudah memiliki nomor telepon.',
            icon: 'success',
            confirmButtonColor: '#28a745'
        });
        return;
    }

    const confirm = await Swal.fire({
        title: `Hapus ${noPhoneItems.length} data tanpa nomor?`,
        html: `<p class="mb-2">Data yang <b>tidak memiliki nomor telepon</b> akan dihapus secara permanen dari Data Sementara.</p><p class="text-muted small">Data yang sudah memiliki nomor telepon <b>tidak akan terpengaruh</b>.</p>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6c757d',
        confirmButtonText: `Ya, Hapus ${noPhoneItems.length} Data`,
        cancelButtonText: 'Batal'
    });

    if (!confirm.isConfirmed) return;

    isLoading.value = true;
    try {
        const ids = noPhoneItems.map(p => p.id);
        await axios.post(route('data_jelajah.temp.delete'), { ids });
        selectedIds.value = selectedIds.value.filter(id => !ids.includes(id));
        fetchTempList();
        Swal.fire({
            title: 'Berhasil dihapus!',
            text: `${noPhoneItems.length} data tanpa nomor telepon telah dihapus.`,
            icon: 'success',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    } catch (err) {
        Swal.fire({
            title: 'Gagal menghapus',
            text: 'Terjadi kesalahan saat menghapus data. Silakan coba lagi.',
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        isLoading.value = false;
    }
};

onMounted(() => fetchTempList());
</script>

<template>

    <Head :title="$t('DataJelajah.temp_page.head_title')" />
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col-xl-7 col-lg-6 mb-3 mb-lg-0">
                        <h3 class="page-title text-gradient">{{ $t('DataJelajah.temp_page.page_title') }}</h3>
                        <p class="text-muted small mb-0 pe-xl-5">{{ $t('DataJelajah.temp_page.page_subtitle') }}</p>
                    </div>
                    <div class="col-xl-5 col-lg-6">
                        <div class="d-flex flex-wrap justify-content-start justify-content-lg-end gap-2">
                            <!-- Quick Actions Row -->
                            <button type="button" @click="selectAllWithPhone" class="btn btn-outline-success btn-rounded px-3 flex-grow-1 flex-sm-grow-0"
                                :disabled="places.length === 0">
                                <i class="feather feather-check-circle me-1"></i> Pilih Bernomor
                            </button>
                            <button type="button" @click="deleteWithoutPhone" class="btn btn-outline-secondary btn-rounded px-3 flex-grow-1 flex-sm-grow-0"
                                :disabled="places.length === 0">
                                <i class="feather feather-filter me-1"></i> Hapus Tanpa Nomor
                            </button>
                            <!-- Main Actions Row -->
                            <button type="button" @click="handleSaveSelected" class="btn btn-gold btn-rounded px-4 flex-grow-1 flex-sm-grow-0"
                                :disabled="selectedIds.length === 0">
                                <i class="feather feather-save me-1"></i> {{ $t('DataJelajah.temp_page.btn_save', { count: selectedIds.length }) }}
                            </button>
                            <button type="button" @click="handleDeleteSelected"
                                class="btn btn-outline-danger btn-rounded px-3 flex-grow-1 flex-sm-grow-0" :disabled="selectedIds.length === 0">
                                <i class="feather feather-trash-2 me-1"></i> {{ $t('DataJelajah.temp_page.btn_delete') }}
                            </button>
                            <button type="button" @click="handleClearAll" class="btn btn-danger btn-rounded px-3 flex-grow-1 flex-sm-grow-0"
                                :disabled="places.length === 0">
                                <i class="feather feather-x-circle me-1"></i> {{ $t('DataJelajah.temp_page.btn_clear_all') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div
                    class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <h5 class="fw-bold mb-0 text-dark">{{ $t('DataJelajah.temp_page.card_title') }}</h5>
                    <div class="d-flex align-items-center gap-2">
                        <select v-model="perPage" @change="fetchTempList(1)" class="form-select form-select-sm bg-light border-light-2 rounded-pill px-3 text-muted shadow-none cursor-pointer" style="width: auto; font-size: 0.875rem; min-width: 110px;">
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
                                <input v-model="search" @input="fetchTempList(1)" type="text"
                                    class="form-control bg-light border-light-2 rounded-end-pill px-3 shadow-none" style="width: 230px;"
                                    :placeholder="$t('DataJelajah.temp_page.search_placeholder')" />
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div v-if="isLoading" class="text-center py-5">
                        <div class="spinner-border text-gold" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="text-muted mt-2 small">{{ $t('DataJelajah.temp_page.loading_text') }}</p>
                    </div>

                    <div v-else>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th width="40">
                                            <input type="checkbox" @change="toggleSelectAll"
                                                class="form-check-input check-gold"
                                                :checked="selectedIds.length === places.length && places.length > 0">
                                        </th>
                                        <th width="50" class="text-center">No.</th>
                                        <th>{{ $t('DataJelajah.temp_page.col_name') }}</th>
                                        <th>{{ $t('DataJelajah.temp_page.col_phone') }}</th>
                                        <th>{{ $t('DataJelajah.temp_page.col_source') }}</th>
                                        <th>{{ $t('DataJelajah.temp_page.col_city') }}</th>
                                        <th>{{ $t('DataJelajah.temp_page.col_address') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(p, index) in places" :key="p.id"
                                        :class="{ 'table-active-row': selectedIds.includes(p.id) }">
                                        <td>
                                            <input type="checkbox" v-model="selectedIds" :value="p.id"
                                                class="form-check-input check-gold">
                                        </td>
                                        <td class="text-center text-muted fw-medium">{{ (pagination.from || 1) + index }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ p.name }}</div>
                                            <div class="d-flex flex-wrap gap-2 mt-1 align-items-center">
                                                <small class="text-muted" v-if="p.email">
                                                    <i class="feather feather-mail me-1"></i>{{ p.email }}
                                                </small>
                                                <span
                                                    v-if="p.email && (p.website || p.social_instagram || p.social_facebook || p.social_tiktok)"
                                                    class="text-muted-50">|</span>
                                                <a v-if="p.website" :href="p.website" target="_blank"
                                                    class="badge bg-soft-warning text-warning text-decoration-none px-2 py-1 rounded d-inline-flex align-items-center gap-1"
                                                    :title="$t('DataJelajah.temp_page.visit_website')">
                                                    <i class="feather feather-globe" style="font-size: 10px;"></i>
                                                    Website
                                                </a>
                                                <a v-if="p.social_instagram" :href="p.social_instagram" target="_blank"
                                                    class="badge bg-soft-danger text-danger text-decoration-none px-2 py-1 rounded d-inline-flex align-items-center gap-1"
                                                    :title="'Instagram'">
                                                    <i class="feather feather-instagram" style="font-size: 10px;"></i>
                                                    Instagram
                                                </a>
                                                <a v-if="p.social_facebook" :href="p.social_facebook" target="_blank"
                                                    class="badge bg-soft-primary text-primary text-decoration-none px-2 py-1 rounded d-inline-flex align-items-center gap-1"
                                                    :title="'Facebook'">
                                                    <i class="feather feather-facebook" style="font-size: 10px;"></i>
                                                    Facebook
                                                </a>
                                                <a v-if="p.social_tiktok" :href="p.social_tiktok" target="_blank"
                                                    class="badge bg-soft-dark text-dark text-decoration-none px-2 py-1 rounded d-inline-flex align-items-center gap-1"
                                                    :title="'TikTok'">
                                                    <i class="feather feather-video" style="font-size: 10px;"></i>
                                                    TikTok
                                                </a>
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="p.phone"
                                                class="badge bg-gold text-dark font-monospace px-2 py-1_5 rounded">
                                                <i class="feather feather-phone me-1"></i>{{ p.phone }}
                                            </div>
                                            <div v-else>
                                                <button @click="enrichPhoneForPlace(p.id)"
                                                    class="btn btn-outline-warning btn-sm btn-enrich py-1 px-2 rounded d-inline-flex align-items-center gap-1"
                                                    :disabled="enrichingIds[p.id]"
                                                    :title="$t('DataJelajah.temp_page.enrich_tooltip')">
                                                    <span v-if="enrichingIds[p.id]"
                                                        class="spinner-border spinner-border-sm text-warning"
                                                        role="status" aria-hidden="true"></span>
                                                    <i v-else class="feather feather-phone"></i>
                                                    {{ enrichingIds[p.id] ? $t('DataJelajah.temp_page.enrich_searching')
                                                    : $t('DataJelajah.temp_page.enrich_btn') }}
                                                </button>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill text-uppercase px-2" :class="{
                                                'bg-soft-primary text-primary': p.source === 'google',
                                                'bg-soft-secondary text-secondary': p.source === 'osm',
                                                'bg-soft-success text-success': p.source === 'osm+gmaps',
                                                'bg-soft-info text-info': p.source === 'gmaps'
                                            }">
                                                {{ p.source }}
                                            </span>
                                        </td>
                                        <td>{{ p.city || '-' }}</td>
                                        <td class="small text-muted"
                                            style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"
                                            :title="p.address">
                                            {{ p.address || '-' }}
                                        </td>
                                    </tr>
                                    <tr v-if="places.length === 0">
                                        <td colspan="7" class="py-5 text-center">
                                            <div class="py-4">
                                                <div class="mb-4">
                                                    <i class="feather feather-inbox text-muted opacity-40"
                                                        style="font-size: 64px; width: 64px; height: 64px; display: inline-flex; align-items: center; justify-content: center;"></i>
                                                </div>
                                                <h5 class="fw-bold text-dark mb-2">{{ $t('DataJelajah.temp_page.empty_title') }}</h5>
                                                <p class="text-muted small mx-auto mb-4"
                                                    style="max-width: 380px; line-height: 1.6;">
                                                    {{ $t('DataJelajah.temp_page.empty_desc') }}
                                                </p>
                                                <Link href="/data-jelajah/search"
                                                    class="btn btn-gold btn-rounded px-4 py-2">
                                                    <i class="feather feather-search me-2"></i>{{ $t('DataJelajah.temp_page.empty_link') }}
                                                </Link>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Laravel Styled Pagination -->
                        <nav v-if="pagination.links && pagination.links.length > 3"
                            class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-5 gap-3">
                            <div class="small text-muted">{{ $t('DataJelajah.temp_page.pagination_info', {
                                from:
                                    pagination.from, to: pagination.to, total: pagination.total }) }}</div>
                            <ul class="pagination pagination-sm mb-0">
                                <li v-for="link in pagination.links" :key="link.label" class="page-item"
                                    :class="{ 'active': link.active, 'disabled': !link.url }">
                                    <button class="page-link" @click="fetchTempList(getPageFromUrl(link.url))"
                                        v-html="link.label" :disabled="!link.url"></button>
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
                                    <i class="feather feather-help-circle me-2"></i> {{ $t('DataJelajah.temp_page.guide.title') }}
                                </h5>
                                <p class="text-slate-400 small mt-1 mb-0">{{ $t('DataJelajah.temp_page.guide.subtitle') }}</p>
                            </div>
                            <button class="btn btn-sm btn-outline-secondary border-0 text-slate-400 p-1">
                                <i class="feather fs-4" :class="showGuide ? 'feather-chevron-up' : 'feather-chevron-down'"></i>
                            </button>
                        </div>
                        <div v-show="showGuide" class="card-body px-4 pb-4 bg-slate-900 pt-4">
                            <div class="row g-4">
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">1</span> {{ $t('DataJelajah.temp_page.guide.card1_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ $t('DataJelajah.temp_page.guide.card1_desc') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">2</span> {{ $t('DataJelajah.temp_page.guide.card2_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ $t('DataJelajah.temp_page.guide.card2_desc') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">3</span> {{ $t('DataJelajah.temp_page.guide.card3_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ $t('DataJelajah.temp_page.guide.card3_desc') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">4</span> {{ $t('DataJelajah.temp_page.guide.card4_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ $t('DataJelajah.temp_page.guide.card4_desc') }}</p>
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

.btn-gold {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
    color: #ffffff !important;
    border: none !important;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.25) !important;
    transition: all 0.3s ease !important;
}

.btn-gold:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4) !important;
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

.bg-soft-success {
    background-color: rgba(40, 167, 69, 0.1) !important;
}

.text-success {
    color: #28a745 !important;
}

.bg-soft-info {
    background-color: rgba(23, 162, 184, 0.1) !important;
}

.text-info {
    color: #17a2b8 !important;
}

.bg-soft-warning {
    background-color: rgba(245, 158, 11, 0.1) !important;
}

.text-warning {
    color: #d97706 !important;
}

.bg-soft-danger {
    background-color: rgba(239, 68, 68, 0.1) !important;
}

.text-danger {
    color: #ef4444 !important;
}

.bg-soft-dark {
    background-color: rgba(30, 41, 59, 0.1) !important;
}

.text-dark {
    color: #1e293b !important;
}

.text-muted-50 {
    color: rgba(100, 116, 139, 0.4);
}

.btn-enrich {
    border-color: #f59e0b !important;
    color: #d97706 !important;
    font-size: 0.75rem !important;
    font-weight: 600 !important;
    transition: all 0.2s ease !important;
}

.btn-enrich:hover:not(:disabled) {
    background-color: #f59e0b !important;
    color: #ffffff !important;
}

/* Custom Checkbox Colors */
.check-gold:checked {
    background-color: #f59e0b !important;
    border-color: #f59e0b !important;
}

.table-active-row {
    background-color: rgba(245, 158, 11, 0.03) !important;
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

/* Gold link for empty state */
.text-gold {
    color: #d97706 !important;
    transition: color 0.2s ease;
}

.text-gold:hover {
    color: #f59e0b !important;
    text-decoration: underline !important;
}

/* Empty state action button */
.btn-empty-action {
    color: #d97706;
    border: 1.5px solid #d97706;
    background-color: transparent;
    border-radius: 8px;
    transition: all 0.2s ease;
    font-size: 0.8rem;
}

.btn-empty-action:hover {
    background-color: #d97706;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(217, 119, 6, 0.25);
}
</style>
