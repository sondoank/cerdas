<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';
import axios from 'axios';
import Swal from 'sweetalert2';
import { useI18n } from 'vue-i18n';

defineOptions({ layout: MainLayout });

const { t } = useI18n();

const prospects = ref([]);
const isLoading = ref(false);
const isScanning = ref(false);
const showGuide = ref(false);

// Filter checkboxes
const filterNoWebsite = ref(false);
const filterLowRating = ref(false);
const filterNoEmail = ref(false);
const filterNoSocial = ref(false);

// Selection state
const selectedIds = ref([]);

// CRM Sync State
const isSyncModalOpen = ref(false);
const targetCategory = ref('');
const isSyncing = ref(false);

const toggleSelectAll = (event) => {
    if (event.target.checked) {
        selectedIds.value = prospects.value.map(p => p.id);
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
    return prospects.value.length > 0 && selectedIds.value.length === prospects.value.length;
};

const fetchProspects = async () => {
    isLoading.value = true;
    selectedIds.value = [];
    try {
        const response = await axios.post(route('data_jelajah.prospect.filter'), {
            no_website: filterNoWebsite.value,
            low_rating: filterLowRating.value,
            no_email: filterNoEmail.value,
            no_social: filterNoSocial.value
        });
        prospects.value = response.data.prospects;
    } catch (err) {
        console.error('Failed to load prospects:', err);
    } finally {
        isLoading.value = false;
    }
};

const handleDeepScan = async () => {
    const leadsWithWebsite = prospects.value.filter(p => selectedIds.value.includes(p.id) && p.website);
    const count = leadsWithWebsite.length;

    if (count === 0) {
        await Swal.fire({
            html: `
            <div style="padding: 8px 4px;">
                <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#fef3c7,#fde68a);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </div>
                <h3 style="font-size:1.2rem;font-weight:700;color:#1e293b;margin-bottom:8px;">Target Tidak Valid</h3>
                <p style="color:#64748b;font-size:0.9rem;line-height:1.6;margin-bottom:16px;">Prospek yang Anda pilih <b>tidak memiliki URL website</b>. Deep Scan hanya bisa bekerja pada data yang memiliki kolom website terisi.</p>
                <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:12px 16px;text-align:left;">
                    <div style="font-size:0.82rem;color:#92400e;font-weight:600;margin-bottom:8px;">💡 Tips:</div>
                    <ul style="margin:0;padding-left:18px;font-size:0.82rem;color:#78350f;line-height:1.8;">
                        <li>Matikan filter <b>"Tanpa Website"</b> untuk melihat prospek ber-website</li>
                        <li>Pilih ulang target yang memiliki kolom website terisi</li>
                        <li>Deep Scan membutuhkan minimal 1 URL website yang valid</li>
                    </ul>
                </div>
            </div>`,
            showConfirmButton: true,
            confirmButtonText: 'Mengerti',
            confirmButtonColor: '#f59e0b',
            customClass: {
                popup: 'swal-premium-popup',
                confirmButton: 'swal-btn-gold'
            },
            background: '#ffffff'
        });
        return;
    }

    const totalCost = count * 5;
    const confirm = await Swal.fire({
        html: `
        <div style="padding: 4px 0;">
            <!-- Header Icon -->
            <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#ecfdf5,#d1fae5);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;box-shadow:0 8px 25px rgba(16,185,129,0.2);">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
            </div>

            <!-- Title -->
            <h3 style="font-size:1.25rem;font-weight:800;color:#0f172a;margin-bottom:6px;">Konfirmasi Deep Scan</h3>
            <p style="color:#64748b;font-size:0.875rem;margin-bottom:20px;">Verifikasi keaktifan website prospek bisnis Anda secara <i>live</i> & real-time</p>

            <!-- Stats Badge -->
            <div style="display:flex;gap:10px;justify-content:center;margin-bottom:20px;">
                <div style="background:linear-gradient(135deg,#f0fdf4,#dcfce7);border:1px solid #bbf7d0;border-radius:12px;padding:10px 20px;text-align:center;">
                    <div style="font-size:1.6rem;font-weight:800;color:#059669;">${count}</div>
                    <div style="font-size:0.75rem;color:#16a34a;font-weight:600;">Website Target</div>
                </div>
                <div style="background:linear-gradient(135deg,#fff7ed,#ffedd5);border:1px solid #fed7aa;border-radius:12px;padding:10px 20px;text-align:center;">
                    <div style="font-size:1.6rem;font-weight:800;color:#ea580c;">Rp ${totalCost.toLocaleString('id-ID')}</div>
                    <div style="font-size:0.75rem;color:#c2410c;font-weight:600;">Total Biaya</div>
                </div>
            </div>

            <!-- Education Section -->
            <div style="background:#f8fafc;border-radius:14px;padding:16px;text-align:left;margin-bottom:16px;border:1px solid #e2e8f0;">
                <div style="font-size:0.8rem;font-weight:700;color:#475569;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:12px;">🔍 Cara Kerja Deep Scan</div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <div style="display:flex;align-items:flex-start;gap:10px;">
                        <div style="width:22px;height:22px;border-radius:50%;background:#dbeafe;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;">
                            <span style="font-size:0.7rem;font-weight:700;color:#1d4ed8;">1</span>
                        </div>
                        <p style="font-size:0.82rem;color:#475569;margin:0;line-height:1.5;">Sistem mengirim <b>HTTP request</b> langsung ke setiap URL website target</p>
                    </div>
                    <div style="display:flex;align-items:flex-start;gap:10px;">
                        <div style="width:22px;height:22px;border-radius:50%;background:#d1fae5;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;">
                            <span style="font-size:0.7rem;font-weight:700;color:#059669;">2</span>
                        </div>
                        <p style="font-size:0.82rem;color:#475569;margin:0;line-height:1.5;">Website <b>aktif</b> → bisnis berjalan optimal, target ideal untuk ekspansi kerja sama atau upselling produk/jasa.</p>
                    </div>
                    <div style="display:flex;align-items:flex-start;gap:10px;">
                        <div style="width:22px;height:22px;border-radius:50%;background:#fee2e2;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px;">
                            <span style="font-size:0.7rem;font-weight:700;color:#dc2626;">3</span>
                        </div>
                        <p style="font-size:0.82rem;color:#475569;margin:0;line-height:1.5;">Website <b>mati/error</b> → bisnis butuh bantuan, peluang emas menawarkan berbagai solusi atau layanan Anda.</p>
                    </div>
                </div>
            </div>

            <!-- Cost Info -->
            <div style="background:linear-gradient(135deg,#fffbeb,#fef3c7);border:1px solid #fde68a;border-radius:12px;padding:12px 16px;display:flex;align-items:center;gap:12px;text-align:left;">
                <div style="font-size:1.4rem;flex-shrink:0;">💰</div>
                <div>
                    <div style="font-size:0.82rem;font-weight:700;color:#92400e;margin-bottom:2px;">Rincian Biaya Transparan</div>
                    <div style="font-size:0.8rem;color:#78350f;line-height:1.5;">${count} website × <b>Rp 5/data</b> = <b>Rp ${totalCost.toLocaleString('id-ID')}</b> akan dipotong dari saldo AI Anda</div>
                </div>
            </div>
        </div>`,
        showCancelButton: true,
        confirmButtonText: '⚡ Mulai Deep Scan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#059669',
        cancelButtonColor: '#94a3b8',
        reverseButtons: false,
        customClass: {
            popup: 'swal-premium-popup',
            confirmButton: 'swal-btn-emerald',
            cancelButton: 'swal-btn-cancel',
            actions: 'swal-actions-gap'
        },
        background: '#ffffff',
        width: '480px'
    });

    if (!confirm.isConfirmed) return;

    isScanning.value = true;
    try {
        const response = await axios.post(route('data_jelajah.prospect.deep_scan'), {
            ids: leadsWithWebsite.map(l => l.id)
        });

        if (response.data.success) {
            Swal.fire({
                title: t('alert.prospect.scan_success.title'),
                text: response.data.message,
                icon: 'success',
                confirmButtonColor: '#10b981'
            });
            // Update balance on global level if needed, then refetch list
            fetchProspects();
        }
    } catch (err) {
        console.error('Failed to deep scan:', err);
        Swal.fire({
            title: t('alert.prospect.scan_failed.title'),
            text: err.response?.data?.message || t('alert.prospect.scan_failed.default_text'),
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        isScanning.value = false;
    }
};

const handleSyncCrm = async () => {
    if (!targetCategory.value.trim()) {
        Swal.fire({
            title: t('alert.bank.crm_category_required.title'),
            text: t('alert.bank.crm_category_required.text'),
            icon: 'warning',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }

    if (selectedIds.value.length === 0) {
        Swal.fire({
            title: t('alert.bank.no_data.title'),
            text: t('alert.bank.no_data.text'),
            icon: 'warning',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }

    isSyncing.value = true;
    try {
        const response = await axios.post(route('data_jelajah.bank.sync_crm'), {
            ids: selectedIds.value,
            category: targetCategory.value
        });

        if (response.data.success) {
            Swal.fire({
                title: t('alert.bank.sync_success.title'),
                html: `<div class="text-start fs-6">
                    <p class="mb-2 text-success"><i class="feather feather-check-circle me-1"></i> <b>${response.data.synced_count}</b> ${t('alert.bank.sync_success.success_msg')}</p>
                    <p class="mb-0 text-muted"><i class="feather feather-info me-1"></i> <b>${response.data.skipped_count}</b> ${t('alert.bank.sync_success.skipped_msg')}</p>
                </div>`,
                icon: 'success',
                confirmButtonColor: '#10b981'
            });
            isSyncModalOpen.value = false;
            selectedIds.value = [];
            fetchProspects();
        }
    } catch (err) {
        console.error('Failed to sync CRM:', err);
        Swal.fire({
            title: t('alert.bank.sync_failed.title'),
            text: err.response?.data?.message || t('alert.bank.sync_failed.default_text'),
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        isSyncing.value = false;
    }
};

const page = usePage();

onMounted(() => {
    fetchProspects();

    if (window.Echo) {
        window.Echo.channel('data-jelajah')
            .listen('.EnrichmentCompleted', (e) => {
                const currentUserId = page.props.auth?.user?.id;
                console.log('[Echo] Received EnrichmentCompleted event:', e, 'Current User ID:', currentUserId);

                if (currentUserId && Number(e.userId) === Number(currentUserId)) {
                    Swal.fire({
                        title: t('alert.prospect.enrich_complete.title'),
                        html: `<div class="text-start fs-6">
                            <p class="mb-2 text-success"><i class="feather feather-check-circle me-1"></i> <b>${e.successCount}</b> ${t('alert.prospect.enrich_complete.success_msg')}</p>
                            <p class="mb-2 text-danger"><i class="feather feather-alert-triangle me-1"></i> <b>${e.failedCount}</b> ${t('alert.prospect.enrich_complete.failed_msg')}</p>
                            <p class="mb-0 text-muted small"><i class="feather feather-info me-1"></i> ${e.message}</p>
                        </div>`,
                        icon: 'info',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 8000,
                        timerProgressBar: true,
                        background: '#ffffff',
                        customClass: {
                            popup: 'shadow-lg border border-light-2 rounded-3'
                        }
                    });

                    fetchProspects();
                }
            });
    }
});

onUnmounted(() => {
    if (window.Echo) {
        window.Echo.leaveChannel('data-jelajah');
    }
});
</script>

<template>
    <Head :title="t('DataJelajah.prospect_page.head_title')" />
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="d-md-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="page-title text-gradient">{{ t('DataJelajah.prospect_page.page_title') }}</h3>
                        <p class="text-muted small mb-md-0 mb-2">{{ t('DataJelajah.prospect_page.page_subtitle') }}</p>
                    </div>
                    <div class="mt-3 mt-md-0 d-flex gap-2 align-items-center">
                        <button v-if="selectedIds.length > 0" @click="handleDeepScan" :disabled="isScanning" class="btn btn-gold btn-rounded px-4">
                            <span v-if="isScanning">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> {{ t('DataJelajah.prospect_page.btn_scanning') }}
                            </span>
                            <span v-else>
                                <i class="feather feather-zap me-1"></i> {{ t('DataJelajah.prospect_page.btn_scan') }}
                            </span>
                        </button>
                        <button v-if="selectedIds.length > 0" @click="isSyncModalOpen = true" class="btn btn-emerald btn-rounded px-4">
                            <i class="feather feather-send me-1"></i> {{ t('DataJelajah.prospect_page.btn_send_crm', { count: selectedIds.length }) }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Intelligent Filters Card -->
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4 glow-card position-relative">
                <div class="position-absolute top-0 end-0 bg-gold" style="width: 300px; height: 300px; border-radius: 50%; opacity: 0.05; filter: blur(60px); pointer-events: none;"></div>
                
                <div class="card-body p-4 position-relative z-index-2">
                    <h5 class="fw-bold text-white mb-4"><i class="feather feather-filter text-gold me-2"></i>{{ t('DataJelajah.prospect_page.filter_title') }}</h5>
                    <div class="row g-3 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 align-items-stretch">
                        <div class="col">
                            <div class="form-check form-switch card-filter-checkbox p-3 rounded-4 border transition-all cursor-pointer h-100 d-flex flex-column justify-content-center" 
                                 :class="filterNoWebsite ? 'bg-gold-light border-gold shadow-sm' : 'bg-slate-800 border-slate-700'"
                                 @click="filterNoWebsite = !filterNoWebsite; fetchProspects()">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-check-label fw-bold mb-0 d-flex align-items-center cursor-pointer" :class="filterNoWebsite ? 'text-white' : 'text-slate-300'">
                                        <div class="icon-box rounded-circle d-flex align-items-center justify-content-center me-2" :class="filterNoWebsite ? 'bg-gold text-white' : 'bg-slate-700 text-slate-400'" style="width: 32px; height: 32px;">
                                            <i class="feather feather-globe"></i>
                                        </div>
                                        {{ t('DataJelajah.prospect_page.filter_no_web_label') }}
                                    </label>
                                    <input class="form-check-input check-gold m-0 cursor-pointer" type="checkbox" role="switch" v-model="filterNoWebsite" @click.stop="filterNoWebsite = !filterNoWebsite; fetchProspects()">
                                </div>
                                <p class="small mb-0" :class="filterNoWebsite ? 'text-white-50' : 'text-slate-400'" style="line-height: 1.4;">{{ t('DataJelajah.prospect_page.filter_no_web_desc') }}</p>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-check form-switch card-filter-checkbox p-3 rounded-4 border transition-all cursor-pointer h-100 d-flex flex-column justify-content-center" 
                                 :class="filterLowRating ? 'bg-gold-light border-gold shadow-sm' : 'bg-slate-800 border-slate-700'"
                                 @click="filterLowRating = !filterLowRating; fetchProspects()">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-check-label fw-bold mb-0 d-flex align-items-center cursor-pointer" :class="filterLowRating ? 'text-white' : 'text-slate-300'">
                                        <div class="icon-box rounded-circle d-flex align-items-center justify-content-center me-2" :class="filterLowRating ? 'bg-gold text-white' : 'bg-slate-700 text-slate-400'" style="width: 32px; height: 32px;">
                                            <i class="feather feather-star"></i>
                                        </div>
                                        {{ t('DataJelajah.prospect_page.filter_low_rating_label') }}
                                    </label>
                                    <input class="form-check-input check-gold m-0 cursor-pointer" type="checkbox" role="switch" v-model="filterLowRating" @click.stop="filterLowRating = !filterLowRating; fetchProspects()">
                                </div>
                                <p class="small mb-0" :class="filterLowRating ? 'text-white-50' : 'text-slate-400'" style="line-height: 1.4;">{{ t('DataJelajah.prospect_page.filter_low_rating_desc') }}</p>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-check form-switch card-filter-checkbox p-3 rounded-4 border transition-all cursor-pointer h-100 d-flex flex-column justify-content-center" 
                                 :class="filterNoEmail ? 'bg-gold-light border-gold shadow-sm' : 'bg-slate-800 border-slate-700'"
                                 @click="filterNoEmail = !filterNoEmail; fetchProspects()">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-check-label fw-bold mb-0 d-flex align-items-center cursor-pointer" :class="filterNoEmail ? 'text-white' : 'text-slate-300'">
                                        <div class="icon-box rounded-circle d-flex align-items-center justify-content-center me-2" :class="filterNoEmail ? 'bg-gold text-white' : 'bg-slate-700 text-slate-400'" style="width: 32px; height: 32px;">
                                            <i class="feather feather-mail"></i>
                                        </div>
                                        {{ t('DataJelajah.prospect_page.filter_no_email_label') }}
                                    </label>
                                    <input class="form-check-input check-gold m-0 cursor-pointer" type="checkbox" role="switch" v-model="filterNoEmail" @click.stop="filterNoEmail = !filterNoEmail; fetchProspects()">
                                </div>
                                <p class="small mb-0" :class="filterNoEmail ? 'text-white-50' : 'text-slate-400'" style="line-height: 1.4;">{{ t('DataJelajah.prospect_page.filter_no_email_desc') }}</p>
                            </div>
                        </div>

                        <div class="col">
                            <div class="form-check form-switch card-filter-checkbox p-3 rounded-4 border transition-all cursor-pointer h-100 d-flex flex-column justify-content-center" 
                                 :class="filterNoSocial ? 'bg-gold-light border-gold shadow-sm' : 'bg-slate-800 border-slate-700'"
                                 @click="filterNoSocial = !filterNoSocial; fetchProspects()">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-check-label fw-bold mb-0 d-flex align-items-center cursor-pointer" :class="filterNoSocial ? 'text-white' : 'text-slate-300'">
                                        <div class="icon-box rounded-circle d-flex align-items-center justify-content-center me-2" :class="filterNoSocial ? 'bg-gold text-white' : 'bg-slate-700 text-slate-400'" style="width: 32px; height: 32px;">
                                            <i class="feather feather-share-2"></i>
                                        </div>
                                        {{ t('DataJelajah.prospect_page.filter_no_social_label') }}
                                    </label>
                                    <input class="form-check-input check-gold m-0 cursor-pointer" type="checkbox" role="switch" v-model="filterNoSocial" @click.stop="filterNoSocial = !filterNoSocial; fetchProspects()">
                                </div>
                                <p class="small mb-0" :class="filterNoSocial ? 'text-white-50' : 'text-slate-400'" style="line-height: 1.4;">{{ t('DataJelajah.prospect_page.filter_no_social_desc') }}</p>
                            </div>
                        </div>

                        <div class="col d-flex align-items-stretch">
                            <button @click="fetchProspects" class="btn btn-gold-lg w-100 h-100 rounded-4 shadow-lg text-uppercase tracking-wider fw-bold d-flex align-items-center justify-content-center" style="min-height: 60px;">
                                <i class="feather feather-refresh-cw me-2"></i> {{ t('DataJelajah.prospect_page.btn_apply_filter') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Leads Prospect Grid/Table -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <h5 class="fw-bold mb-0 text-dark">{{ t('DataJelajah.prospect_page.table_title') }}</h5>
                    <span class="badge bg-soft-emerald text-emerald fw-bold px-3 py-2 rounded-pill">
                        {{ t('DataJelajah.prospect_page.table_badge', { count: prospects.length }) }}
                    </span>
                </div>

                <div class="card-body p-4">
                    <div v-if="isLoading" class="text-center py-5">
                        <div class="spinner-border text-gold" role="status">
                            <span class="visually-hidden">{{ t('DataJelajah.prospect_page.loading') }}</span>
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
                                        <th>{{ t('DataJelajah.prospect_page.col_business') }}</th>
                                        <th>{{ t('DataJelajah.prospect_page.col_phone') }}</th>
                                        <th>{{ t('DataJelajah.prospect_page.col_website') }}</th>
                                        <th>{{ t('DataJelajah.prospect_page.col_rating') }}</th>
                                        <th>{{ t('DataJelajah.prospect_page.col_social') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="prospects.length === 0">
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <div class="mb-2"><i class="feather feather-filter fs-2"></i></div>
                                            {{ t('DataJelajah.prospect_page.empty_table') }}
                                        </td>
                                    </tr>
                                    <tr v-for="p in prospects" :key="p.id" :class="{ 'table-active-row': selectedIds.includes(p.id) }">
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input check-emerald" :checked="selectedIds.includes(p.id)" @change="toggleSelect(p.id)">
                                        </td>
                                        <td class="fw-bold text-dark">
                                            {{ p.name }}
                                            <div class="small text-muted font-monospace mt-1" v-if="p.email"><i class="feather feather-mail me-1"></i>{{ p.email }}</div>
                                            <div class="small text-muted mt-1"><i class="feather feather-map-pin me-1"></i>{{ p.address || '-' }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-gold text-dark font-monospace px-2 py-1_5 rounded">
                                                <i class="feather feather-phone me-1"></i>{{ p.phone || '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div v-if="p.website">
                                                <a :href="p.website" target="_blank" class="text-decoration-none text-emerald fw-bold d-block mb-1 text-truncate" style="max-width: 180px;">
                                                    <i class="feather feather-link-2 me-1"></i>{{ p.website }}
                                                </a>
                                                <span v-if="p.has_website === true" class="badge bg-success small"><i class="feather feather-check-circle me-1"></i>{{ t('DataJelajah.prospect_page.web_active') }}</span>
                                                <span v-else-if="p.has_website === false" class="badge bg-danger small"><i class="feather feather-x-circle me-1"></i>{{ t('DataJelajah.prospect_page.web_dead') }}</span>
                                                <span v-else class="badge bg-secondary small"><i class="feather feather-help-circle me-1"></i>{{ t('DataJelajah.prospect_page.web_unverified') }}</span>
                                            </div>
                                            <div v-else>
                                                <span class="badge bg-soft-emerald text-emerald px-2 py-1.5 fw-bold border border-emerald border-opacity-25">
                                                    <i class="feather feather-alert-circle me-1"></i>{{ t('DataJelajah.prospect_page.web_target_no') }}
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div v-if="p.rating" class="d-flex align-items-center">
                                                <i class="feather feather-star fill-warning text-warning me-1"></i>
                                                <span class="fw-bold text-slate-800">{{ p.rating }}</span>
                                                <span v-if="p.rating < 3.8" class="badge bg-soft-emerald text-emerald ms-2 small">{{ t('DataJelajah.prospect_page.rating_low') }}</span>
                                            </div>
                                            <div v-else class="text-muted small">{{ t('DataJelajah.prospect_page.rating_none') }}</div>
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
                                                <span v-if="!p.social_instagram && !p.social_facebook && !p.social_tiktok" class="text-muted small">{{ t('DataJelajah.prospect_page.social_empty') }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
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
                                    <i class="feather feather-help-circle me-2"></i> {{ t('DataJelajah.prospect_page.guide.title') }}
                                </h5>
                                <p class="text-slate-400 small mt-1 mb-0">{{ t('DataJelajah.prospect_page.guide.subtitle') }}</p>
                            </div>
                            <button class="btn btn-sm btn-outline-secondary border-0 text-slate-400 p-1">
                                <i class="feather fs-4" :class="showGuide ? 'feather-chevron-up' : 'feather-chevron-down'"></i>
                            </button>
                        </div>
                        <div v-show="showGuide" class="card-body px-4 pb-4 bg-slate-900 pt-4">
                            <div class="row g-4">
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">1</span> {{ t('DataJelajah.prospect_page.guide.card1_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ t('DataJelajah.prospect_page.guide.card1_desc') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">2</span> {{ t('DataJelajah.prospect_page.guide.card2_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ t('DataJelajah.prospect_page.guide.card2_desc') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">3</span> {{ t('DataJelajah.prospect_page.guide.card3_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ t('DataJelajah.prospect_page.guide.card3_desc') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><span class="badge bg-gold text-dark me-2 rounded-circle" style="width: 24px; height: 24px; padding: 0; line-height: 24px; display: inline-block; text-align: center;">4</span> {{ t('DataJelajah.prospect_page.guide.card4_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">{{ t('DataJelajah.prospect_page.guide.card4_desc') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CRM Sync Modal -->
        <div v-if="isSyncModalOpen" class="modal-backdrop fade show"></div>
        <div v-if="isSyncModalOpen" class="modal fade show d-block" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content rounded-4 border-0 shadow-lg bg-glass">
                    <div class="modal-header border-bottom border-light-2 p-4">
                        <h5 class="modal-title fw-bold text-slate-800"><i class="feather feather-send text-emerald me-2"></i>{{ t('DataJelajah.bank_page.modal_crm_title') }}</h5>
                        <button type="button" class="btn-close" @click="isSyncModalOpen = false"></button>
                    </div>
                    <div class="modal-body p-4">
                        <p class="text-muted small mb-3">{{ t('DataJelajah.bank_page.modal_crm_desc') }}</p>
                        <div class="mb-3">
                            <label class="form-label fw-bold text-slate-700">{{ t('DataJelajah.bank_page.modal_crm_cat_label') }}</label>
                            <input v-model="targetCategory" type="text" class="form-control rounded-3 focus-emerald border-light-2" :placeholder="t('DataJelajah.bank_page.modal_crm_cat_placeholder')">
                        </div>
                    </div>
                    <div class="modal-footer border-top border-light-2 p-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" @click="isSyncModalOpen = false">{{ t('DataJelajah.bank_page.modal_crm_btn_cancel') }}</button>
                        <button type="button" class="btn btn-emerald rounded-pill px-4" :disabled="isSyncing" @click="handleSyncCrm">
                            <span v-if="isSyncing">
                                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> {{ t('DataJelajah.prospect_page.btn_sending') }}
                            </span>
                            <span v-else>{{ t('DataJelajah.prospect_page.btn_send_contact') }}</span>
                        </button>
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

.bg-glass {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
}

.border-light-2 {
    border-color: #f1f5f9 !important;
}

.btn-gold {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
    color: #ffffff !important;
    border: none !important;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.25) !important;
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
}

.btn-emerald:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4) !important;
}

.text-emerald {
    color: #10b981 !important;
}

.bg-soft-emerald {
    background-color: rgba(16, 185, 129, 0.05) !important;
}

.border-emerald {
    border-color: #10b981 !important;
}

.bg-gold {
    background-color: #f59e0b !important;
}

.fill-warning {
    fill: #f59e0b;
}

.table-active-row {
    background-color: rgba(16, 185, 129, 0.03) !important;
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

.p-1_5 {
    padding: 0.375rem !important;
}

.x-small {
    font-size: 10px;
}

.card-filter-checkbox {
    transition: all 0.2s ease-in-out;
}

.card-filter-checkbox:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px -4px rgba(0, 0, 0, 0.05);
}

.cursor-pointer {
    cursor: pointer;
}

/* Redesigned Filter Card Styles */
.glow-card {
    background: #0f172a !important;
    border: 1px solid rgba(245, 158, 11, 0.25) !important;
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4) !important;
}

.bg-gold-light {
    background-color: rgba(245, 158, 11, 0.15) !important;
}

.border-gold {
    border-color: rgba(245, 158, 11, 0.5) !important;
}

.text-gold {
    color: #f59e0b !important;
}

.bg-slate-900 {
    background-color: #0b0f19 !important;
}

.bg-slate-800 {
    background-color: #0f172a !important;
}

.bg-slate-700 {
    background-color: #1e293b !important;
}

.border-slate-700 {
    border-color: #1e293b !important;
}

.text-slate-300 {
    color: #cbd5e1 !important;
}

.text-slate-400 {
    color: #94a3b8 !important;
}

.text-white-50 {
    color: rgba(255, 255, 255, 0.5) !important;
}

.btn-gold-lg {
    background: linear-gradient(135deg, #f59e0b 0%, #b45309 100%) !important;
    color: #ffffff !important;
    border: none !important;
    font-weight: 700;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

.btn-gold-lg:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(245, 158, 11, 0.45) !important;
}

.check-gold:checked {
    background-color: #f59e0b !important;
    border-color: #f59e0b !important;
}

.tracking-wider {
    letter-spacing: 0.05em;
}

.z-index-2 { z-index: 2; }

/* ── Premium SweetAlert2 Overrides ── */
:global(.swal-premium-popup) {
    border-radius: 20px !important;
    box-shadow: 0 25px 60px rgba(0,0,0,0.15), 0 8px 25px rgba(0,0,0,0.08) !important;
    padding: 32px 28px 28px !important;
    font-family: inherit !important;
}

:global(.swal-btn-gold) {
    border-radius: 50px !important;
    padding: 10px 28px !important;
    font-weight: 700 !important;
    font-size: 0.9rem !important;
    letter-spacing: 0.02em !important;
    box-shadow: 0 4px 15px rgba(245,158,11,0.35) !important;
    transition: all 0.2s ease !important;
}

:global(.swal-btn-emerald) {
    border-radius: 50px !important;
    padding: 10px 28px !important;
    font-weight: 700 !important;
    font-size: 0.9rem !important;
    letter-spacing: 0.02em !important;
    box-shadow: 0 4px 15px rgba(5,150,105,0.35) !important;
    transition: all 0.2s ease !important;
}

:global(.swal-btn-cancel) {
    border-radius: 50px !important;
    padding: 10px 24px !important;
    font-weight: 600 !important;
    font-size: 0.9rem !important;
    background: #f1f5f9 !important;
    color: #64748b !important;
    border: none !important;
    box-shadow: none !important;
}

:global(.swal-btn-cancel:hover) {
    background: #e2e8f0 !important;
}

:global(.swal-actions-gap) {
    gap: 10px !important;
    margin-top: 20px !important;
}

</style>
