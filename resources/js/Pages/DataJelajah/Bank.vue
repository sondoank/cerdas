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
const perPage = ref(15);
const isLoading = ref(false);
const isDeleting = ref(false);
const showGuide = ref(false);

// Note Editing Modal State
const isModalOpen = ref(false);
const activePlace = ref(null);
const currentNotes = ref('');
const isSavingNote = ref(false);

// CRM Sync Integration State
const selectedIds = ref([]);
const isSyncModalOpen = ref(false);
const targetCategory = ref('');
const isSyncing = ref(false);
const syncMode = ref('bulk'); // 'bulk' or 'single'
const singleSyncId = ref(null);

const toggleSelectAll = (event) => {
    if (event.target.checked) {
        selectedIds.value = places.value.map(p => p.id);
    } else {
        selectedIds.value = [];
    }
};

const toggleSelect = (id) => {
    const idx = selectedIds.value.indexOf(id);
    if (idx > -1) {
        selectedIds.value.splice(idx, 1);
    } else {
        selectedIds.value.push(id);
    }
};

const isAllSelected = () => {
    return places.value.length > 0 && selectedIds.value.length === places.value.length;
};

const openSyncModal = (mode, id = null) => {
    syncMode.value = mode;
    singleSyncId.value = id;
    targetCategory.value = '';
    isSyncModalOpen.value = true;
};

const closeSyncModal = () => {
    isSyncModalOpen.value = false;
    singleSyncId.value = null;
    targetCategory.value = '';
};

const handleSyncCrm = async () => {
    if (!targetCategory.value.trim()) {
        Swal.fire({
            title: i18n.global.t('alert.bank.crm_category_required.title'),
            text: i18n.global.t('alert.bank.crm_category_required.text'),
            icon: 'warning',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }

    const idsToSend = syncMode.value === 'single' ? [singleSyncId.value] : selectedIds.value;

    if (idsToSend.length === 0) {
        Swal.fire({
            title: i18n.global.t('alert.bank.no_data.title'),
            text: i18n.global.t('alert.bank.no_data.text'),
            icon: 'warning',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }

    isSyncing.value = true;
    try {
        const response = await axios.post(route('data_jelajah.bank.sync_crm'), {
            ids: idsToSend,
            category: targetCategory.value
        });

        if (response.data.success) {
            Swal.fire({
                title: i18n.global.t('alert.bank.sync_success.title'),
                html: `<div class="text-start fs-6">
                    <p class="mb-2 text-success"><i class="feather feather-check-circle me-1"></i> <b>${response.data.synced_count}</b> ${i18n.global.t('alert.bank.sync_success.success_msg')}</p>
                    <p class="mb-0 text-muted"><i class="feather feather-info me-1"></i> <b>${response.data.skipped_count}</b> ${i18n.global.t('alert.bank.sync_success.skipped_msg')}</p>
                </div>`,
                icon: 'success',
                confirmButtonColor: '#10b981'
            });
            closeSyncModal();
            selectedIds.value = []; // Reset selection
            fetchBankList(pagination.value.current_page);
        }
    } catch (err) {
        console.error('Failed to sync to CRM:', err);
        Swal.fire({
            title: i18n.global.t('alert.bank.sync_failed.title'),
            text: err.response?.data?.message || i18n.global.t('alert.bank.sync_failed.default_text'),
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        isSyncing.value = false;
    }
};

const fetchBankList = async (page = 1) => {
    isLoading.value = true;
    selectedIds.value = []; // Reset checkboxes on page change
    try {
        const response = await axios.get(route('data_jelajah.bank.list'), {
            params: { page, search: search.value, per_page: perPage.value }
        });
        places.value = response.data.data;
        pagination.value = response.data;
    } catch (err) {
        console.error('Failed to load bank data:', err);
    } finally {
        isLoading.value = false;
    }
};

const getPageFromUrl = (url) => {
    if (!url) return 1;
    const match = url.match(/page=(\d+)/);
    return match ? parseInt(match[1]) : 1;
};

const openNoteModal = (place) => {
    activePlace.value = place;
    currentNotes.value = place.notes || '';
    isModalOpen.value = true;
};

const closeNoteModal = () => {
    isModalOpen.value = false;
    activePlace.value = null;
    currentNotes.value = '';
};

const handleSaveNote = async () => {
    if (!activePlace.value) return;

    isSavingNote.value = true;
    try {
        const response = await axios.post(route('data_jelajah.bank.update_note'), {
            id: activePlace.value.id,
            notes: currentNotes.value
        });

        if (response.data.success) {
            Swal.fire({
                title: i18n.global.t('alert.bank.save_note_success.title'),
                text: i18n.global.t('alert.bank.save_note_success.text'),
                icon: 'success',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
            closeNoteModal();
            fetchBankList(pagination.value.current_page);
        }
    } catch (err) {
        Swal.fire({
            title: i18n.global.t('alert.bank.save_note_failed.title'),
            text: i18n.global.t('alert.bank.save_note_failed.text'),
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        isSavingNote.value = false;
    }
};

const handleDelete = async (id) => {
    const confirm = await Swal.fire({
        title: i18n.global.t('alert.bank.delete_confirm.title'),
        text: i18n.global.t('alert.bank.delete_confirm.text'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6c757d',
        confirmButtonText: i18n.global.t('alert.bank.delete_confirm.confirm_btn'),
        cancelButtonText: i18n.global.t('alert.bank.delete_confirm.cancel_btn')
    });

    if (!confirm.isConfirmed) return;

    isLoading.value = true;
    try {
        const response = await axios.delete(route('data_jelajah.bank.delete', id));
        if (response.data.success) {
            Swal.fire({
                title: i18n.global.t('alert.bank.delete_success.title'),
                text: response.data.message,
                icon: 'success',
                confirmButtonColor: '#f59e0b'
            });
            fetchBankList();
        }
    } catch (err) {
        Swal.fire({
            title: 'Error',
            text: i18n.global.t('alert.bank.delete_failed.text'),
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
        title: 'Hapus Terpilih?',
        text: `Anda yakin ingin menghapus ${selectedIds.value.length} prospek terpilih dari Bank Data?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    });

    if (!confirm.isConfirmed) return;

    isLoading.value = true;
    isDeleting.value = true;
    try {
        const response = await axios.post(route('data_jelajah.bank.delete_selected'), {
            ids: selectedIds.value
        });
        if (response.data.success) {
            Swal.fire({
                title: 'Terhapus!',
                text: response.data.message,
                icon: 'success',
                confirmButtonColor: '#f59e0b'
            });
            selectedIds.value = [];
            fetchBankList(pagination.value.current_page);
        }
    } catch (err) {
        Swal.fire({
            title: 'Error',
            text: 'Gagal menghapus prospek terpilih.',
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        isLoading.value = false;
        isDeleting.value = false;
    }
};

onMounted(() => fetchBankList());
</script>

<template>
    <Head :title="$t('DataJelajah.bank_page.head_title')" />
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="d-md-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="page-title text-gradient">{{ $t('DataJelajah.bank_page.page_title') }}</h3>
                        <p class="text-muted small mb-md-0">{{ $t('DataJelajah.bank_page.page_subtitle') }}</p>
                    </div>
                    <div class="mt-3 mt-md-0 d-flex gap-2 align-items-center">
                        <button v-if="selectedIds.length > 0" @click="handleDeleteSelected" :disabled="isDeleting" class="btn btn-outline-danger btn-rounded px-4 animate__animated animate__fadeIn">
                            <span v-if="isDeleting">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                            </span>
                            <span v-else>
                                <i class="feather feather-trash me-1"></i>
                            </span>
                            Hapus ({{ selectedIds.length }})
                        </button>
                        <button v-if="selectedIds.length > 0" @click="openSyncModal('bulk')" class="btn btn-emerald btn-rounded px-4 animate__animated animate__fadeIn">
                            <i class="feather feather-send me-1"></i> {{ $t('DataJelajah.bank_page.btn_send_crm', { count: selectedIds.length }) }}
                        </button>
                        <a :href="route('data_jelajah.bank.export')" class="btn btn-gold btn-rounded px-4">
                            <i class="feather feather-download me-1"></i> {{ $t('DataJelajah.bank_page.btn_export') }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <div class="d-flex align-items-center">
                        <h5 class="fw-bold mb-0 text-dark">{{ $t('DataJelajah.bank_page.card_title') }}</h5>
                        <div class="d-none d-sm-flex align-items-center ms-4 text-muted small">
                            <span class="me-2">{{ $t('DataJelajah.bank_page.show_entries_prefix') }}</span>
                            <select v-model="perPage" @change="fetchBankList(1)" class="form-select form-select-sm border-light-2 bg-light shadow-none" style="width: 70px;">
                                <option :value="15">15</option>
                                <option :value="25">25</option>
                                <option :value="50">50</option>
                                <option :value="100">100</option>
                                <option :value="250">250</option>
                                <option :value="500">500</option>
                            </select>
                            <span class="ms-2">{{ $t('DataJelajah.bank_page.show_entries_suffix') }}</span>
                        </div>
                    </div>
                    <div class="search-box d-flex align-items-center gap-2">
                        <!-- Mobile Per Page Dropdown -->
                        <div class="d-flex d-sm-none align-items-center text-muted small">
                            <select v-model="perPage" @change="fetchBankList(1)" class="form-select form-select-sm border-light-2 bg-light shadow-none" style="width: 70px;">
                                <option :value="15">15</option>
                                <option :value="25">25</option>
                                <option :value="50">50</option>
                                <option :value="100">100</option>
                                <option :value="250">250</option>
                                <option :value="500">500</option>
                            </select>
                        </div>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-light-2"><i class="feather feather-search text-muted"></i></span>
                            <input v-model="search" @input="fetchBankList(1)" type="text" class="form-control bg-light border-light-2 rounded-end-pill px-3" style="width: 250px;" :placeholder="$t('DataJelajah.bank_page.search_placeholder')">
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
                                        <th style="width: 50px;" class="text-center">
                                            <input type="checkbox" class="form-check-input check-emerald" :checked="isAllSelected()" @change="toggleSelectAll">
                                        </th>
                                        <th>{{ $t('DataJelajah.bank_page.col_name') }}</th>
                                        <th>{{ $t('DataJelajah.bank_page.col_phone') }}</th>
                                        <th>{{ $t('DataJelajah.bank_page.col_source') }}</th>
                                        <th>{{ $t('DataJelajah.bank_page.col_address') }}</th>
                                        <th>{{ $t('DataJelajah.bank_page.col_social') }}</th>
                                        <th>{{ $t('DataJelajah.bank_page.col_notes') }}</th>
                                        <th>{{ $t('DataJelajah.bank_page.col_action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="p in places" :key="p.id" :class="{ 'table-active-row': selectedIds.includes(p.id) }">
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input check-emerald" :checked="selectedIds.includes(p.id)" @change="toggleSelect(p.id)">
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ p.master_place?.name }}</div>
                                            <div class="d-flex flex-wrap gap-2 mt-1 align-items-center">
                                                <small class="text-muted font-monospace" v-if="p.master_place?.email">
                                                    <i class="feather feather-mail me-1"></i>{{ p.master_place?.email }}
                                                </small>
                                                <span v-if="p.master_place?.email && p.master_place?.website" class="text-muted-50">|</span>
                                                <a v-if="p.master_place?.website" :href="p.master_place?.website" target="_blank" class="badge bg-soft-warning text-warning text-decoration-none px-2 py-1 rounded d-inline-flex align-items-center gap-1" :title="$t('DataJelajah.bank_page.visit_website')">
                                                    <i class="feather feather-globe" style="font-size: 10px;"></i> Website
                                                </a>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-gold text-dark font-monospace px-2 py-1_5 rounded">
                                                <i class="feather feather-phone me-1"></i>{{ p.master_place?.phone }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill text-uppercase px-2" :class="p.master_place?.source === 'google' ? 'bg-soft-primary text-primary' : 'bg-soft-secondary text-secondary'">
                                                {{ p.master_place?.source }}
                                            </span>
                                        </td>
                                        <td class="small text-muted" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" :title="p.master_place?.address">
                                            {{ p.master_place?.address || '-' }}
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a v-if="p.master_place?.social_instagram" :href="p.master_place?.social_instagram" target="_blank" class="btn btn-sm btn-outline-danger p-1_5 rounded-circle" title="Instagram">
                                                    <i class="fab fa-instagram"></i>
                                                </a>
                                                <a v-if="p.master_place?.social_facebook" :href="p.master_place?.social_facebook" target="_blank" class="btn btn-sm btn-outline-primary p-1_5 rounded-circle" title="Facebook">
                                                    <i class="fab fa-facebook-f"></i>
                                                </a>
                                                <a v-if="p.master_place?.social_tiktok" :href="p.master_place?.social_tiktok" target="_blank" class="btn btn-sm btn-outline-dark p-1_5 rounded-circle" title="TikTok">
                                                    <i class="fab fa-tiktok"></i>
                                                </a>
                                                <span v-if="!p.master_place?.social_instagram && !p.master_place?.social_facebook && !p.master_place?.social_tiktok" class="text-muted small">-</span>
                                            </div>
                                        </td>
                                        <td class="small text-dark" style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" :title="p.notes">
                                            {{ p.notes || '-' }}
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <button type="button" @click="openSyncModal('single', p.id)" class="btn btn-sm btn-soft-emerald rounded-pill px-3">
                                                    <i class="feather feather-send me-1"></i> {{ $t('DataJelajah.bank_page.btn_crm') }}
                                                </button>
                                                <button type="button" @click="openNoteModal(p)" class="btn btn-sm btn-light rounded-pill px-3">
                                                    <i class="feather feather-edit-2 me-1"></i> {{ $t('DataJelajah.bank_page.btn_notes') }}
                                                </button>
                                                <button type="button" @click="handleDelete(p.id)" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                                    <i class="feather feather-trash me-1"></i> {{ $t('DataJelajah.bank_page.btn_delete') }}
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="places.length === 0">
                                        <td colspan="7" class="text-center py-5">
                                            <div class="py-4">
                                                <div class="mb-4">
                                                    <i class="feather feather-folder text-muted opacity-40"
                                                        style="font-size: 64px; width: 64px; height: 64px; display: inline-flex; align-items: center; justify-content: center;"></i>
                                                </div>
                                                <h5 class="fw-bold text-dark mb-2">{{ $t('DataJelajah.bank_page.empty_title') }}</h5>
                                                <p class="text-muted small mx-auto mb-0"
                                                    style="max-width: 400px; line-height: 1.6;">
                                                    {{ $t('DataJelajah.bank_page.empty_desc') }}
                                                    <Link href="/data-jelajah/search" class="text-gold fw-bold text-decoration-none">{{ $t('DataJelajah.search') }}</Link>
                                                    {{ $t('DataJelajah.bank_page.empty_desc_and') }}
                                                    <Link href="/data-jelajah/temp" class="text-gold fw-bold text-decoration-none">{{ $t('DataJelajah.temp_data') }}</Link>.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Laravel Styled Pagination -->
                        <nav v-if="pagination.links && pagination.links.length > 3" class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 gap-3">
                            <div class="small text-muted">
                                {{ $t('DataJelajah.bank_page.pagination_info', { from: pagination.from, to: pagination.to, total: pagination.total }) }}
                            </div>
                            <ul class="pagination pagination-sm mb-0">
                                <li v-for="link in pagination.links" :key="link.label" class="page-item" :class="{ 'active': link.active, 'disabled': !link.url }">
                                    <button class="page-link" @click="fetchBankList(getPageFromUrl(link.url))" v-html="link.label" :disabled="!link.url"></button>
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
                                    <i class="feather feather-help-circle me-2"></i> {{ $t('DataJelajah.bank_page.guide.title') }}
                                </h5>
                                <p class="text-slate-400 small mt-1 mb-0">{{ $t('DataJelajah.bank_page.guide.subtitle') }}</p>
                            </div>
                            <button class="btn btn-sm btn-outline-secondary border-0 text-slate-400 p-1">
                                <i class="feather fs-4" :class="showGuide ? 'feather-chevron-up' : 'feather-chevron-down'"></i>
                            </button>
                        </div>
                        <div v-show="showGuide" class="card-body px-4 pb-4 bg-slate-900 pt-4">
                            <div class="row g-4">
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">1</span> {{ $t('DataJelajah.bank_page.guide.card1_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ $t('DataJelajah.bank_page.guide.card1_desc') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">2</span> {{ $t('DataJelajah.bank_page.guide.card2_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ $t('DataJelajah.bank_page.guide.card2_desc') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">3</span> {{ $t('DataJelajah.bank_page.guide.card3_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ $t('DataJelajah.bank_page.guide.card3_desc') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">4</span> {{ $t('DataJelajah.bank_page.guide.card4_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ $t('DataJelajah.bank_page.guide.card4_desc') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Notes Editing Modal -->
    <div v-if="isModalOpen" class="modal fade show d-block" tabindex="-1" style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px);">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-0 bg-gold text-white p-4">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="feather feather-edit-2 me-2"></i> {{ $t('DataJelajah.bank_page.modal_notes_title') }}
                    </h5>
                    <button type="button" class="btn-close" @click="closeNoteModal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">{{ $t('DataJelajah.bank_page.modal_notes_name') }}</label>
                        <div class="fw-bold text-dark fs-5">{{ activePlace?.master_place?.name }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-muted small">{{ $t('DataJelajah.bank_page.modal_notes_phone') }}</label>
                        <div>
                            <span class="badge bg-gold text-dark font-monospace">{{ activePlace?.master_place?.phone }}</span>
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label fw-bold text-dark small">{{ $t('DataJelajah.bank_page.modal_notes_label') }}</label>
                        <textarea v-model="currentNotes" class="form-control rounded-3" rows="4" :placeholder="$t('DataJelajah.bank_page.modal_notes_placeholder')"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4 rounded-pill text-dark" @click="closeNoteModal">{{ $t('DataJelajah.bank_page.modal_notes_btn_cancel') }}</button>
                    <button type="button" class="btn btn-gold px-4 rounded-pill fw-bold text-white d-flex align-items-center" :disabled="isSavingNote" @click="handleSaveNote">
                        <span class="spinner-border spinner-border-sm me-2" v-if="isSavingNote"></span>
                        {{ $t('DataJelajah.bank_page.modal_notes_btn_save') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- CRM Sync Category Selection Modal -->
    <div v-if="isSyncModalOpen" class="modal fade show d-block" tabindex="-1" style="background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(8px);">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden bg-glass text-dark">
                <div class="modal-header border-0 bg-emerald text-white p-4">
                    <h5 class="modal-title fw-bold text-white d-flex align-items-center">
                        <i class="feather feather-send me-2 fs-4"></i> {{ $t('DataJelajah.bank_page.modal_crm_title') }}
                    </h5>
                    <button type="button" class="btn-close btn-close-white" @click="closeSyncModal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-4 text-center">
                        <div class="d-inline-flex align-items-center justify-content-center bg-soft-emerald text-emerald rounded-circle p-3 mb-3" style="width: 60px; height: 60px;">
                            <i class="feather feather-users fs-2"></i>
                        </div>
                        <h5 class="fw-bold text-slate-800">{{ $t('DataJelajah.bank_page.modal_crm_subtitle') }}</h5>
                        <p class="text-muted small px-3">
                            {{ $t('DataJelajah.bank_page.modal_crm_desc') }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-slate-700 small">{{ $t('DataJelajah.bank_page.modal_crm_target') }}</label>
                        <div class="p-3 bg-light rounded-3 border border-light-2">
                            <span v-if="syncMode === 'single'" class="fw-semibold text-dark">
                                <i class="feather feather-file-text me-1 text-emerald"></i>
                                {{ places.find(p => p.id === singleSyncId)?.master_place?.name || $t('DataJelajah.bank_page.modal_crm_single_prospect') }}
                            </span>
                            <span v-else class="fw-semibold text-dark">
                                <i class="feather feather-layers me-1 text-emerald"></i>
                                {{ $t('DataJelajah.bank_page.modal_crm_bulk_prospect', { count: selectedIds.length }) }}
                            </span>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="form-label fw-bold text-slate-700 small">{{ $t('DataJelajah.bank_page.modal_crm_cat_label') }} <span class="text-danger">*</span></label>
                        <input v-model="targetCategory" type="text" class="form-control form-control-lg rounded-3 border-light-2 px-3 py-2 fs-6 shadow-sm focus-emerald" :placeholder="$t('DataJelajah.bank_page.modal_crm_cat_placeholder')" required @keyup.enter="handleSyncCrm" />
                        <div class="form-text text-muted small mt-1">
                            <i class="feather feather-info me-1"></i> {{ $t('DataJelajah.bank_page.modal_crm_duplicate_info') }}
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4 rounded-pill text-dark" @click="closeSyncModal">{{ $t('DataJelajah.bank_page.modal_crm_btn_cancel') }}</button>
                    <button type="button" class="btn btn-emerald px-4 rounded-pill fw-bold text-white d-flex align-items-center" :disabled="isSyncing" @click="handleSyncCrm">
                        <span class="spinner-border spinner-border-sm me-2" v-if="isSyncing"></span>
                        {{ $t('DataJelajah.bank_page.modal_crm_btn_send') }}
                    </button>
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

.btn-gold {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
    color: #ffffff !important;
    border: none !important;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.25) !important;
    transition: all 0.3s ease !important;
}

.btn-gold:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4) !important;
}

.btn-emerald {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    color: #ffffff !important;
    border: none !important;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.25) !important;
    transition: all 0.3s ease !important;
}

.btn-emerald:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4) !important;
}

.btn-soft-emerald {
    background-color: rgba(16, 185, 129, 0.1) !important;
    color: #10b981 !important;
    border: 1px solid rgba(16, 185, 129, 0.2) !important;
    font-weight: 500;
    transition: all 0.2s ease !important;
}

.btn-soft-emerald:hover {
    background-color: #10b981 !important;
    color: #ffffff !important;
}

.bg-emerald {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
}

.text-emerald {
    color: #10b981 !important;
}

.bg-soft-emerald {
    background-color: rgba(16, 185, 129, 0.1) !important;
}

.bg-glass {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
}

.text-slate-800 {
    color: #1e293b !important;
}

.text-slate-700 {
    color: #334155 !important;
}

.table-active-row {
    background-color: rgba(16, 185, 129, 0.03) !important;
    transition: background-color 0.2s ease;
}

.check-emerald:checked {
    background-color: #10b981 !important;
    border-color: #10b981 !important;
}

.focus-emerald:focus {
    border-color: #10b981 !important;
    box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.25) !important;
}

.btn-light {
    background-color: #f1f5f9 !important;
    color: #334155 !important;
    border: 1px solid #e2e8f0 !important;
}

.btn-light:hover {
    background-color: #e2e8f0 !important;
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
