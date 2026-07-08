<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from 'axios';
import Swal from 'sweetalert2';
import i18n from '@/i18n';

defineOptions({ layout: MainLayout });

const mode = ref('keyword'); // keyword or radius
const locationType = ref('gps'); // gps or manual
const keyword = ref('');
const locationStr = ref('');
const latitude = ref('');
const longitude = ref('');
const radius = ref(5);
const isScraping = ref(false);
const isDetectingLocation = ref(false);
const showGuide = ref(false);

const setRadiusMode = () => {
    mode.value = 'radius';
    if (locationType.value === 'gps' && !latitude.value) {
        getCurrentLocation();
    }
};

// Progressive scraping states
const totalPending = ref(0);
const processedPending = ref(0);
const foundCount = ref(0);
const activeStep = ref('idle'); // idle, initial, enriching, completed

const handleSearch = async () => {
    if (!keyword.value) {
        Swal.fire({
            title: i18n.global.t('alert.search_keyword_required.title'),
            text: i18n.global.t('alert.search_keyword_required.text'),
            icon: 'warning',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }

    if (mode.value === 'radius') {
        if (!latitude.value || !longitude.value) {
            Swal.fire({
                title: i18n.global.t('alert.location_required.title'),
                text: locationType.value === 'gps'
                    ? i18n.global.t('alert.location_required.gps')
                    : i18n.global.t('alert.location_required.manual'),
                icon: 'warning',
                confirmButtonColor: '#f59e0b'
            });
            return;
        }
    }

    isScraping.value = true;
    activeStep.value = 'initial';
    totalPending.value = 0;
    processedPending.value = 0;
    foundCount.value = 0;

    try {
        // Step 1: Initial OSM / Google
        const sessionStart = new Date(new Date().getTime() - (new Date().getTimezoneOffset() * 60000)).toISOString().slice(0, 19).replace('T', ' '); // format YYYY-MM-DD HH:mm:ss in local time
        
        const response = await axios.post(route('data_jelajah.search.submit'), {
            keyword: keyword.value,
            location: locationStr.value || null,
            latitude: latitude.value || null,
            longitude: longitude.value || null,
            radius: radius.value || 5
        });

        if (response.data.success) {
            foundCount.value = response.data.scraped_count;
            const pendingPlaces = response.data.pending_places || [];

            // Generate billing HTML breakdown
            let billingHtml = '';
            if (response.data.billing) {
                const b = response.data.billing;
                if (b.is_free) {
                    billingHtml = `
                        <div class="mt-3 p-3 bg-slate-900 border border-slate-700 rounded-3 text-start small">
                            <div class="text-gold fw-bold mb-1"><i class="feather feather-zap me-1"></i> ${i18n.global.t('billing.mode_admin')}:</div>
                            <div class="text-slate-300">${i18n.global.t('billing.free')}</div>
                        </div>
                    `;
                } else {
                    billingHtml = `
                        <div class="mt-3 p-3 rounded-3 text-start small" style="background: rgba(15, 23, 42, 0.75); border: 1px solid rgba(245, 158, 11, 0.25);">
                            <div class="fw-bold mb-2 pb-1 border-bottom border-slate-700" style="color: #f59e0b; font-size: 13px;">
                                <i class="feather feather-credit-card me-1"></i> ${i18n.global.t('billing.initial_cost')}
                            </div>
                            <div class="d-flex justify-content-between mb-1" style="color: #cbd5e1;">
                                <span>${i18n.global.t('billing.submit_cost')}:</span>
                                <span class="fw-bold" style="color: #fff;">Rp ${b.submit_cost.toLocaleString('id-ID')}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1" style="color: #cbd5e1;">
                                <span>${i18n.global.t('billing.mobile_count', { count: b.mobile_count })}:</span>
                                <span class="fw-bold" style="color: #4ade80;">+ Rp ${b.mobile_cost.toLocaleString('id-ID')}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2" style="color: #cbd5e1;">
                                <span>${i18n.global.t('billing.landline_count', { count: b.landline_count })}:</span>
                                <span class="fw-bold" style="color: #4ade80;">+ Rp ${b.landline_cost.toLocaleString('id-ID')}</span>
                            </div>
                            <div class="d-flex justify-content-between fw-bold pt-1 border-top border-slate-700" style="color: #f59e0b; font-size: 14px;">
                                <span>${i18n.global.t('billing.total_initial')}:</span>
                                <span>Rp ${b.total_cost.toLocaleString('id-ID')}</span>
                            </div>
                            ${pendingPlaces.length > 0 ? `
                                <div class="mt-2 pt-2 border-top border-slate-800" style="color: #94a3b8; font-size: 11px; line-height: 1.4;">
                                    <i class="feather feather-info me-1" style="color: #f59e0b;"></i> ${i18n.global.t('billing.pending_info', { count: pendingPlaces.length })}
                                </div>
                            ` : ''}
                            <div class="mt-2 pt-2 border-top border-slate-800 text-center" style="color: #94a3b8; font-size: 11px;">
                                ${i18n.global.t('billing.remaining_balance')}: <strong style="color: #fff;">Rp ${b.current_balance.toLocaleString('id-ID')}</strong>
                            </div>
                        </div>
                    `;
                }
            }

            if (pendingPlaces.length > 0) {
                activeStep.value = 'enriching';
                totalPending.value = pendingPlaces.length;

                // Step 2: Start background enrichment and poll status
                totalPending.value = pendingPlaces.length;
                processedPending.value = 0;

                // Kick off background job (already dispatched in controller)
                // Begin polling the server for status updates
                const pollInterval = setInterval(async () => {
                    try {
                        const statusRes = await axios.get(route('data_jelajah.search.enrich_status'));
                        const counts = statusRes.data;
                        // counts may have keys: pending, processing, success, failed, deep_searching
                        const pending = counts.pending || 0;
                        const processing = counts.processing || 0;
                        const success = counts.success || 0;
                        const failed = counts.failed || 0;
                        const deepSearching = counts.deep_searching || 0;

                        // Dynamically update total pending because DeepSearchJob can insert 100+ items later!
                        // If deep search is running, we just show 0 / 1.
                        if (deepSearching > 0) {
                            totalPending.value = deepSearching;
                            processedPending.value = 0;
                        } else {
                            // Deep search finished, real items are now in pending/processing/success/failed
                            const currentTotal = pending + processing + success + failed;
                            if (currentTotal > totalPending.value) {
                                totalPending.value = currentTotal;
                            }
                            processedPending.value = success + failed;
                        }

                        foundCount.value = success; // number of successfully enriched entries
                        if (counts.global_running === 0) {
                            clearInterval(pollInterval);
                        }
                    } catch (pollErr) {
                        console.error('Polling error:', pollErr);
                    }
                }, 3000); // poll every 3 seconds

                // Wait until background enrichment finishes before showing final message
                const waitForCompletion = () => new Promise(resolve => {
                    const check = setInterval(async () => {
                        const statusRes = await axios.get(route('data_jelajah.search.enrich_status'), { params: { since: sessionStart } }).catch(() => ({ data: {} }));
                        const c = statusRes.data || {};
                        const pending = c.pending || 0;
                        const processing = c.processing || 0;
                        const deepSearching = c.deep_searching || 0;

                        if (c.global_running === 0) {
                            clearInterval(check);
                            resolve(c);
                        }
                    }, 2000);
                });
                const finalData = await waitForCompletion();
                activeStep.value = 'completed';

                // Rebuild billingHtml if final_cost is returned
                if (finalData && finalData.final_cost !== undefined) {
                    const fc = finalData.final_cost;
                    const fsc = finalData.final_success_count || foundCount.value;
                    foundCount.value = fsc; // sync found count

                    if (response.data.billing && response.data.billing.is_free) {
                        billingHtml = `
                            <div class="mt-3 p-3 bg-slate-900 border border-slate-700 rounded-3 text-start small">
                                <div class="text-gold fw-bold mb-1"><i class="feather feather-zap me-1"></i> ${i18n.global.t('billing.mode_admin')}:</div>
                                <div class="text-slate-300">Gratis (Super Admin) - Ditemukan: ${fsc} Data</div>
                            </div>
                        `;
                    } else {
                        billingHtml = `
                            <div class="mt-3 p-3 rounded-3 text-start small" style="background: rgba(15, 23, 42, 0.75); border: 1px solid rgba(16, 185, 129, 0.3);">
                                <div class="fw-bold mb-2 pb-1 border-bottom border-slate-700 text-success" style="font-size: 13px;">
                                    <i class="feather feather-check-circle me-1"></i> Rincian Akhir Penarikan Saldo
                                </div>
                                <div class="d-flex justify-content-between mb-1" style="color: #cbd5e1;">
                                    <span>Total Data Sukses:</span>
                                    <span class="fw-bold" style="color: #fff;">${fsc} Tempat</span>
                                </div>
                                <div class="d-flex justify-content-between fw-bold pt-1 border-top border-slate-700" style="color: #10b981; font-size: 14px;">
                                    <span>Total Biaya Keseluruhan:</span>
                                    <span>Rp ${fc.toLocaleString('id-ID')}</span>
                                </div>
                                <div class="mt-2 pt-2 border-top border-slate-800 text-center" style="color: #94a3b8; font-size: 11px;">
                                    Cek menu Riwayat Pembayaran untuk melihat rincian pemotongan per data.
                                </div>
                            </div>
                        `;
                    }
                }

                Swal.fire({
                    title: i18n.global.t('alert.extraction_done.title'),
                    html: i18n.global.t('alert.extraction_done.html', { billingHtml }),
                    icon: 'success',
                    confirmButtonColor: '#f59e0b',
                    confirmButtonText: i18n.global.t('alert.btn_view_temp')
                }).then(() => {
                    window.location.href = route('data_jelajah.temp');
                });
            } else {
                activeStep.value = 'completed';
                Swal.fire({
                    title: i18n.global.t('alert.extraction_done.title'),
                    html: i18n.global.t('alert.extraction_done.html_no_found', { foundCount: foundCount.value, billingHtml }),
                    icon: 'success',
                    confirmButtonColor: '#f59e0b',
                    confirmButtonText: i18n.global.t('alert.btn_view_temp')
                }).then(() => {
                    window.location.href = route('data_jelajah.temp');
                });
            }
        }
    } catch (err) {
        const errorMessage = err.response?.data?.message || i18n.global.t('alert.search_failed.text');

        if (errorMessage.includes('Saldo AI tidak mencukupi')) {
            Swal.fire({
                title: '<i class="feather feather-alert-triangle text-warning mb-2 d-block" style="font-size: 3.5rem; filter: drop-shadow(0 0 10px rgba(245, 158, 11, 0.5));"></i>Extraction Failed',
                html: `
                    <div class="text-slate-300 mb-2" style="font-size: 0.95rem; line-height: 1.6;">
                        <p class="mb-4">Oops! Saldo AI Anda saat ini tidak cukup untuk melakukan proses ekstraksi data otomatis ini.</p>
                        
                        <div class="bg-slate-900 border border-slate-700 p-3 rounded-4 mb-4 text-start shadow-sm position-relative overflow-hidden">
                            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: radial-gradient(circle at top right, rgba(245, 158, 11, 0.1), transparent 70%); pointer-events: none;"></div>
                            <h6 class="text-gold fw-bold mb-3 border-bottom border-slate-700 pb-2"><i class="feather feather-info me-1"></i> Mengapa Butuh Saldo AI?</h6>
                            <ul class="mb-0 text-slate-300 ps-3 small" style="list-style-type: disc; gap: 8px; display: flex; flex-direction: column;">
                                <li>Biaya dasar pencarian data (<em>Scraping</em>) ditarik dari Saldo AI.</li>
                                <li>Setiap <em>Lead</em> kontak valid yang ditemukan akan diproses oleh AI agar siap digunakan untuk <em>campaign</em> Anda.</li>
                                <li>Pastikan saldo Anda memenuhi batas minimum <strong class="text-white">(Mulai dari Rp 500)</strong> sebelum melakukan pencarian.</li>
                            </ul>
                        </div>
                        
                        <p class="mb-0 fw-semibold text-white">Segera <span class="text-gold">Top Up Saldo</span> Anda agar bisa kembali mencari Leads berharga tanpa batas!</p>
                    </div>
                `,
                background: '#0f172a',
                color: '#fff',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#334155',
                confirmButtonText: '<i class="feather feather-credit-card me-1"></i> Top Up Sekarang',
                cancelButtonText: '<i class="feather feather-message-circle me-1"></i> Hubungi Admin',
                customClass: {
                    popup: 'border border-warning rounded-4 shadow-lg p-3',
                    title: 'fw-bold mb-0',
                    confirmButton: 'btn btn-gold px-4 py-2 rounded-pill fw-bold shadow-sm',
                    cancelButton: 'btn btn-outline-secondary px-4 py-2 rounded-pill'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/finance/billing';
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    window.open('https://wa.me/628112663637', '_blank');
                }
            });
        } else {
            Swal.fire({
                title: i18n.global.t('alert.search_failed.title'),
                text: errorMessage,
                icon: 'error',
                confirmButtonColor: '#ef4444'
            });
        }
    } finally {
        isScraping.value = false;
        // Keep activeStep as is to allow UI to reflect completion before navigation
    }
};

const getCurrentLocation = () => {
    if (!navigator.geolocation) {
        Swal.fire({
            title: i18n.global.t('alert.geolocation.not_supported.title'),
            text: i18n.global.t('alert.geolocation.not_supported.text'),
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
        return;
    }

    isDetectingLocation.value = true;

    const onSuccess = (position) => {
        latitude.value = position.coords.latitude.toFixed(6);
        longitude.value = position.coords.longitude.toFixed(6);
        isDetectingLocation.value = false;

        Swal.fire({
            title: i18n.global.t('alert.geolocation.detected.title'),
            text: i18n.global.t('alert.geolocation.detected.text', { lat: latitude.value, lng: longitude.value }),
            icon: 'success',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true
        });
    };

    const onFinalError = (error) => {
        isDetectingLocation.value = false;
        let errMsg = i18n.global.t('alert.geolocation.failed.default');
        if (error.code === error.PERMISSION_DENIED) {
            errMsg = i18n.global.t('alert.geolocation.failed.permission_denied');
        } else if (error.code === error.POSITION_UNAVAILABLE) {
            errMsg = i18n.global.t('alert.geolocation.failed.position_unavailable');
        } else if (error.code === error.TIMEOUT) {
            errMsg = i18n.global.t('alert.geolocation.failed.timeout');
        }

        Swal.fire({
            title: i18n.global.t('alert.geolocation.failed.title'),
            text: errMsg,
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    };

    // Percobaan 1: High accuracy (GPS hardware) — timeout 15 detik
    navigator.geolocation.getCurrentPosition(
        onSuccess,
        (error) => {
            // Jika timeout atau posisi tidak tersedia, coba fallback tanpa high accuracy (Wi-Fi / IP)
            if (error.code === error.TIMEOUT || error.code === error.POSITION_UNAVAILABLE) {
                navigator.geolocation.getCurrentPosition(
                    onSuccess,
                    onFinalError,
                    { enableHighAccuracy: false, timeout: 15000, maximumAge: 300000 }
                );
            } else {
                onFinalError(error);
            }
        },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
    );
};
</script>

<template>

    <Head :title="$t('DataJelajah.search_page.head_title')" />
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">{{ $t('DataJelajah.search_page.page_title') }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <Link href="/dashboard">{{ $t('DataJelajah.search_page.breadcrumb_dashboard') }}</Link>
                            </li>
                            <li class="breadcrumb-item">{{ $t('DataJelajah.search_page.breadcrumb_parent') }}</li>
                            <li class="breadcrumb-item active">{{ $t('DataJelajah.search_page.breadcrumb_active') }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Obsidian Gold Glassmorphic Card -->
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden glow-card position-relative mb-5">
                        <!-- Radar wave background animations when scraping -->
                        <div v-if="isScraping" class="radar-container">
                            <div class="radar-circle circle1"></div>
                            <div class="radar-circle circle2"></div>
                            <div class="radar-circle circle3"></div>
                            <div class="radar-sweep"></div>
                        </div>

                        <div class="card-body p-5 position-relative z-index-2">
                            <div class="text-center mb-5">
                                <div
                                    class="badge bg-gold-light text-gold rounded-pill px-3 py-2 mb-3 fw-bold tracking-wider">
                                    <i class="feather feather-compass me-1 spin-slow"></i> {{
                                        $t('DataJelajah.search_page.card_badge') }}
                                </div>
                                <h2 class="fw-bold text-white mb-2">{{ $t('DataJelajah.search_page.card_title') }}</h2>
                                <p class="text-slate-300 mx-auto" style="max-width: 580px;">
                                    {{ $t('DataJelajah.search_page.card_description') }}
                                </p>
                            </div>

                            <!-- Progress Dashboard when Scraping -->
                            <div v-if="isScraping"
                                class="text-center my-4 p-4 rounded-4 bg-slate-900 border border-slate-700 position-relative z-index-2 animate__animated animate__fadeIn">
                                <div class="spinner-border text-gold mb-4"
                                    style="width: 3.5rem; height: 3.5rem; color: #f59e0b;" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>

                                <h4 class="fw-bold text-white mb-2">
                                    <span v-if="activeStep === 'initial'">{{
                                        $t('DataJelajah.search_page.progress.step_initial') }}</span>
                                    <span v-else-if="activeStep === 'enriching'">{{
                                        $t('DataJelajah.search_page.progress.step_enriching') }}</span>
                                    <span v-else-if="activeStep === 'completed'">{{
                                        $t('DataJelajah.search_page.progress.step_completed') }}</span>
                                </h4>

                                <div class="text-slate-300 mb-4 px-3" style="font-size: 15px;">
                                    <span v-if="activeStep === 'initial'">
                                        {{ $t('DataJelajah.search_page.progress.desc_initial') }}
                                    </span>
                                    <span v-else-if="activeStep === 'enriching'">
                                        <span
                                            v-html="$t('DataJelajah.search_page.progress.desc_enriching', { processed: `<strong class='text-gold'>${processedPending}</strong>`, total: `<strong class='text-gold'>${totalPending}</strong>` })"></span>
                                        <br>
                                        <span class="small text-slate-400 mt-2 d-inline-block">
                                            <span
                                                v-html="$t('DataJelajah.search_page.progress.desc_enriching_sub', { count: `<strong class='text-gold'>${foundCount}</strong>` })"></span>
                                        </span>
                                    </span>
                                    <span v-else-if="activeStep === 'completed'">
                                        {{ $t('DataJelajah.search_page.progress.desc_completed') }}
                                    </span>
                                </div>

                                <!-- Progress Bar -->
                                <div v-if="activeStep === 'enriching'" class="px-4">
                                    <div class="progress bg-slate-800 rounded-pill mb-2"
                                        style="height: 12px; overflow: hidden; border: 1px solid rgba(255,255,255,0.05);">
                                        <div class="progress-bar bg-gold progress-bar-striped progress-bar-animated rounded-pill"
                                            role="progressbar"
                                            :style="{ width: `${(processedPending / totalPending) * 100}%`, background: 'linear-gradient(90deg, #f59e0b, #d97706)' }"
                                            :aria-valuenow="processedPending" aria-valuemin="0"
                                            :aria-valuemax="totalPending">
                                        </div>
                                    </div>
                                    <div class="text-gold small fw-bold mt-2" style="font-size: 14px;">
                                        {{ $t('DataJelajah.search_page.progress.percent_done', {
                                            percent:
                                                Math.round((processedPending / totalPending) * 100)
                                        }) }}
                                    </div>
                                </div>
                            </div>

                            <div v-else>
                                <!-- Mode Selector -->
                                <div class="d-flex justify-content-center gap-3 mb-4">
                                    <button type="button" @click="mode = 'keyword'"
                                        class="btn rounded-pill px-4 py-2 text-sm transition-all"
                                        :class="mode === 'keyword' ? 'btn-gold' : 'btn-outline-gold'">
                                        <i class="feather feather-type me-2"></i> {{
                                            $t('DataJelajah.search_page.modes.keyword') }}
                                    </button>
                                    <button type="button" @click="setRadiusMode"
                                        class="btn rounded-pill px-4 py-2 text-sm transition-all"
                                        :class="mode === 'radius' ? 'btn-gold' : 'btn-outline-gold'">
                                        <i class="feather feather-map-pin me-2"></i> {{
                                            $t('DataJelajah.search_page.modes.radius') }}
                                    </button>
                                </div>

                                <!-- Sub-Selector for Coordinates: GPS vs Manual -->
                                <Transition name="fade-slide">
                                    <div v-if="mode === 'radius'"
                                        class="d-flex justify-content-center gap-2 mb-4 p-1 rounded-pill border border-slate-700"
                                        style="max-width: 420px; margin: 0 auto; background: rgba(15, 23, 42, 0.85);">
                                        <button type="button"
                                            @click="locationType = 'gps'; if (!latitude) getCurrentLocation();"
                                            class="btn btn-xs rounded-pill flex-fill transition-all py-2 border-0"
                                            :class="locationType === 'gps' ? 'btn-gold-sm shadow' : 'text-slate-400 bg-transparent'">
                                            <i class="feather feather-navigation me-1"></i> {{
                                                $t('DataJelajah.search_page.modes.gps') }}
                                        </button>
                                        <button type="button" @click="locationType = 'manual'"
                                            class="btn btn-xs rounded-pill flex-fill transition-all py-2 border-0"
                                            :class="locationType === 'manual' ? 'btn-gold-sm shadow' : 'text-slate-400 bg-transparent'">
                                            <i class="feather feather-edit-2 me-1"></i> {{
                                                $t('DataJelajah.search_page.modes.manual') }}
                                        </button>
                                    </div>
                                </Transition>

                                <!-- Scraping Form -->
                                <form @submit.prevent="handleSearch" class="mt-4">
                                    <div class="mb-4 form-group">
                                        <label class="form-label fw-bold text-slate-300 small">{{
                                            $t('DataJelajah.search_page.fields.keyword_label') }}</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-slate-900 border-slate-700 text-gold"><i
                                                    class="feather feather-search"></i></span>
                                            <input v-model="keyword" type="text"
                                                class="form-control bg-slate-900 border-slate-700 text-white rounded-end-3"
                                                :placeholder="$t('DataJelajah.search_page.fields.keyword_placeholder')"
                                                required :disabled="isScraping">
                                        </div>
                                    </div>

                                    <!-- Mode: Keyword -->
                                    <Transition name="fade-slide">
                                        <div v-if="mode === 'keyword'" class="mb-4 form-group">
                                            <label class="form-label fw-bold text-slate-300 small">{{
                                                $t('DataJelajah.search_page.fields.city_label') }}</label>
                                            <div class="input-group">
                                                <span
                                                    class="input-group-text bg-slate-900 border-slate-700 text-gold"><i
                                                        class="feather feather-map"></i></span>
                                                <input v-model="locationStr" type="text"
                                                    class="form-control bg-slate-900 border-slate-700 text-white rounded-end-3"
                                                    :placeholder="$t('DataJelajah.search_page.fields.city_placeholder')"
                                                    :disabled="isScraping">
                                            </div>
                                        </div>
                                    </Transition>

                                    <!-- Mode: Radius -> GPS Auto-Detect HUD -->
                                    <Transition name="fade-slide">
                                        <div v-if="mode === 'radius' && locationType === 'gps'"
                                            class="mb-4 animate__animated animate__fadeIn">
                                            <!-- GPS Loading State -->
                                            <div v-if="isDetectingLocation"
                                                class="text-center p-4 rounded-4 bg-slate-900 border border-slate-800 animate__animated animate__pulse animate__infinite">
                                                <span class="spinner-border text-gold mb-3"
                                                    style="width: 2rem; height: 2rem;" role="status"></span>
                                                <div class="text-white fw-bold mb-1">{{
                                                    $t('DataJelajah.search_page.fields.gps_detecting') }}</div>
                                                <div class="text-slate-400 small">{{
                                                    $t('DataJelajah.search_page.fields.gps_allow_permission') }}</div>
                                            </div>

                                            <!-- GPS Detected HUD Box -->
                                            <div v-else-if="latitude && longitude"
                                                class="p-4 rounded-4 text-center border position-relative overflow-hidden"
                                                style="border-color: rgba(245, 158, 11, 0.35); background: rgba(15, 23, 42, 0.85); backdrop-filter: blur(10px);">
                                                <!-- Ambient Neon Glow -->
                                                <div class="position-absolute top-50 start-50 translate-middle bg-gold"
                                                    style="width: 120px; height: 120px; border-radius: 50%; opacity: 0.08; filter: blur(35px); pointer-events: none;">
                                                </div>

                                                <div
                                                    class="d-flex align-items-center justify-content-center gap-2 text-gold mb-2 fw-bold">
                                                    <i class="feather feather-map-pin animate__animated animate__bounce animate__infinite"
                                                        style="--animate-duration: 2.5s;"></i>
                                                    <span>{{ $t('DataJelajah.search_page.fields.gps_locked') }}</span>
                                                </div>

                                                <div class="row g-2 justify-content-center my-3"
                                                    style="max-width: 460px; margin: 0 auto;">
                                                    <div class="col-6">
                                                        <div class="p-2 rounded-3 border border-slate-800"
                                                            style="background: rgba(5, 8, 17, 0.85);">
                                                            <span class="d-block text-slate-400 small fw-bold"
                                                                style="font-size: 10px; letter-spacing: 0.05em;">LATITUDE</span>
                                                            <span class="text-white fw-bold font-monospace"
                                                                style="font-size: 14px;">{{ latitude }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="p-2 rounded-3 border border-slate-800"
                                                            style="background: rgba(5, 8, 17, 0.85);">
                                                            <span class="d-block text-slate-400 small fw-bold"
                                                                style="font-size: 10px; letter-spacing: 0.05em;">LONGITUDE</span>
                                                            <span class="text-white fw-bold font-monospace"
                                                                style="font-size: 14px;">{{ longitude }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="d-flex justify-content-center gap-3 align-items-center">
                                                    <button type="button" @click="getCurrentLocation"
                                                        class="btn btn-xs btn-outline-gold rounded-pill px-3 py-1 text-xs transition-all">
                                                        <i class="feather feather-refresh-cw me-1"></i> {{
                                                            $t('DataJelajah.search_page.fields.gps_redetect') }}
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- GPS Failed / Empty State -->
                                            <div v-else
                                                class="text-center p-4 rounded-4 bg-slate-900 border border-slate-800">
                                                <i
                                                    class="feather feather-alert-circle text-warning fs-3 mb-2 d-block"></i>
                                                <div class="text-slate-300 mb-3 small">{{
                                                    $t('DataJelajah.search_page.fields.gps_not_detected') }}</div>
                                                <button type="button" @click="getCurrentLocation"
                                                    class="btn btn-sm btn-gold rounded-pill px-4 py-2">
                                                    <i class="feather feather-navigation me-1"></i> {{
                                                        $t('DataJelajah.search_page.fields.gps_detect_btn') }}
                                                </button>
                                            </div>

                                            <!-- Radius Kilometer (Single Row) -->
                                            <div class="mt-4 form-group text-center">
                                                <label class="form-label fw-bold text-slate-300 small mb-2 d-block">{{
                                                    $t('DataJelajah.search_page.fields.radius_label') }}</label>
                                                <div class="input-group mx-auto" style="max-width: 220px;">
                                                    <input v-model="radius" type="number" min="1" max="50"
                                                        class="form-control bg-slate-900 border-slate-700 text-white text-center rounded-start-3"
                                                        :disabled="isScraping">
                                                    <span
                                                        class="input-group-text bg-slate-900 border-slate-700 text-gold rounded-end-3">{{
                                                            $t('DataJelajah.search_page.fields.km') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </Transition>

                                    <!-- Mode: Radius -> Coordinate & Radius Manual -->
                                    <Transition name="fade-slide">
                                        <div v-if="mode === 'radius' && locationType === 'manual'"
                                            class="row mb-4 animate__animated animate__fadeIn">
                                            <div class="col-md-4 mb-3 form-group">
                                                <label class="form-label fw-bold text-slate-300 small">{{
                                                    $t('DataJelajah.search_page.fields.latitude_label') }}</label>
                                                <input v-model="latitude" type="number" step="any"
                                                    class="form-control bg-slate-900 border-slate-700 text-white rounded-3"
                                                    :placeholder="$t('DataJelajah.search_page.fields.latitude_placeholder')"
                                                    :disabled="isScraping">
                                            </div>
                                            <div class="col-md-4 mb-3 form-group">
                                                <label class="form-label fw-bold text-slate-300 small">{{
                                                    $t('DataJelajah.search_page.fields.longitude_label') }}</label>
                                                <input v-model="longitude" type="number" step="any"
                                                    class="form-control bg-slate-900 border-slate-700 text-white rounded-3"
                                                    :placeholder="$t('DataJelajah.search_page.fields.longitude_placeholder')"
                                                    :disabled="isScraping">
                                            </div>
                                            <div class="col-md-4 mb-3 form-group">
                                                <label class="form-label fw-bold text-slate-300 small">{{
                                                    $t('DataJelajah.search_page.fields.radius_label_short') }}</label>
                                                <div class="input-group">
                                                    <input v-model="radius" type="number" min="1" max="50"
                                                        class="form-control bg-slate-900 border-slate-700 text-white"
                                                        :disabled="isScraping">
                                                    <span
                                                        class="input-group-text bg-slate-900 border-slate-700 text-gold">{{
                                                            $t('DataJelajah.search_page.fields.km') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </Transition>

                                    <div class="d-grid mt-5">
                                        <button type="submit"
                                            class="btn btn-gold-lg py-3 rounded-pill fw-bold text-uppercase tracking-wider shadow-lg"
                                            :disabled="isScraping">
                                            <span v-if="isScraping" class="spinner-border spinner-border-sm me-2"
                                                role="status"></span>
                                            <i class="feather feather-compass me-2" v-else></i>
                                            {{ isScraping ? $t('DataJelajah.search_page.fields.submit_btn_scraping') :
                                                $t('DataJelajah.search_page.fields.submit_btn_idle') }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Guide & Workflow Cards -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-slate-800 border-slate-700">
                        <div class="card-header bg-slate-900 border-0 pt-4 px-4 d-flex justify-content-between align-items-center"
                            style="cursor: pointer;" @click="showGuide = !showGuide">
                            <div>
                                <h5 class="fw-bold mb-0 text-gold">
                                    <i class="fas fa-lightbulb me-2"></i> {{ $t('DataJelajah.search_page.guide.title')
                                    }}
                                </h5>
                                <p class="text-slate-400 small mt-1 mb-0">{{
                                    $t('DataJelajah.search_page.guide.subtitle') }}</p>
                            </div>
                            <button class="btn btn-sm btn-outline-secondary border-0 text-slate-400 p-1">
                                <i class="feather fs-4"
                                    :class="showGuide ? 'feather-chevron-up' : 'feather-chevron-down'"></i>
                            </button>
                        </div>
                        <div v-show="showGuide" class="card-body px-4 pb-4 bg-slate-900 pt-4">
                            <div class="row g-4">
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><i
                                                class="feather feather-filter text-gold me-2"></i> {{
                                                    $t('DataJelajah.search_page.guide.card1_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">
                                            {{ $t('DataJelajah.search_page.guide.card1_desc') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><i
                                                class="feather feather-layers text-gold me-2"></i> {{
                                                    $t('DataJelajah.search_page.guide.card2_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">
                                            <span v-html="$t('DataJelajah.search_page.guide.card2_desc')"></span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><i
                                                class="feather feather-folder text-gold me-2"></i> {{
                                                    $t('DataJelajah.search_page.guide.card3_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">
                                            <span v-html="$t('DataJelajah.search_page.guide.card3_desc')"></span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><i
                                                class="feather feather-globe text-gold me-2"></i> {{
                                                    $t('DataJelajah.search_page.guide.card4_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">
                                            {{ $t('DataJelajah.search_page.guide.card4_desc') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Divider -->
                            <hr style="border-color: rgba(245,158,11,0.15); margin: 1.5rem 0;">

                            <!-- Rincian Biaya Scraper -->
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div class="d-flex align-items-center justify-content-center rounded-3" style="width:36px;height:36px;background:rgba(245,158,11,0.15);flex-shrink:0;">
                                    <i class="fas fa-receipt text-gold" style="font-size:0.95rem;"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0 text-white">Rincian Biaya Scraper</h6>
                                    <div class="text-slate-400" style="font-size:11px;">Biaya dipotong otomatis dari <span class="text-gold fw-semibold">Saldo AI</span> setelah ekstraksi selesai.</div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <!-- Card 1: Pencarian Awal -->
                                <div class="col-md-6 col-lg-4">
                                    <div class="h-100 p-3 rounded-3 d-flex align-items-center gap-3" style="background:rgba(245,158,11,0.07);border:1px solid rgba(245,158,11,0.18);">
                                        <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3" style="width:40px;height:40px;background:rgba(245,158,11,0.15);">
                                            <i class="feather feather-compass" style="color:#f59e0b;font-size:1rem;"></i>
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <div class="fw-semibold text-white small lh-sm mb-1">Pencarian Awal</div>
                                            <div class="text-slate-400" style="font-size:11px;">Per submit pencarian</div>
                                        </div>
                                        <div class="text-end flex-shrink-0">
                                            <div class="fw-bold" style="color:#f59e0b;font-size:1rem;">Rp 500</div>
                                            <div class="text-slate-400" style="font-size:10px;">/ pencarian</div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 2: Kontak HP -->
                                <div class="col-md-6 col-lg-4">
                                    <div class="h-100 p-3 rounded-3 d-flex align-items-center gap-3" style="background:rgba(74,222,128,0.06);border:1px solid rgba(74,222,128,0.18);">
                                        <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3" style="width:40px;height:40px;background:rgba(74,222,128,0.12);">
                                            <i class="feather feather-phone" style="color:#4ade80;font-size:1rem;"></i>
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <div class="fw-semibold text-white small lh-sm mb-1">Kontak HP / WA</div>
                                            <div class="text-slate-400" style="font-size:11px;">Jika ada nomor HP aktif</div>
                                        </div>
                                        <div class="text-end flex-shrink-0">
                                            <div class="fw-bold" style="color:#4ade80;font-size:1rem;">Rp 50</div>
                                            <div class="text-slate-400" style="font-size:10px;">/ data</div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 3: Kontak Kantor -->
                                <div class="col-md-6 col-lg-4">
                                    <div class="h-100 p-3 rounded-3 d-flex align-items-center gap-3" style="background:rgba(96,165,250,0.06);border:1px solid rgba(96,165,250,0.18);">
                                        <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3" style="width:40px;height:40px;background:rgba(96,165,250,0.12);">
                                            <i class="feather feather-phone-call" style="color:#60a5fa;font-size:1rem;"></i>
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <div class="fw-semibold text-white small lh-sm mb-1">Kontak Kantor</div>
                                            <div class="text-slate-400" style="font-size:11px;">Telepon rumah/kantor</div>
                                        </div>
                                        <div class="text-end flex-shrink-0">
                                            <div class="fw-bold" style="color:#60a5fa;font-size:1rem;">Rp 25</div>
                                            <div class="text-slate-400" style="font-size:10px;">/ data</div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 4: Sosial Media -->
                                <div class="col-md-6 col-lg-4">
                                    <div class="h-100 p-3 rounded-3 d-flex align-items-center gap-3" style="background:rgba(192,132,252,0.06);border:1px solid rgba(192,132,252,0.18);">
                                        <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3" style="width:40px;height:40px;background:rgba(192,132,252,0.12);">
                                            <i class="feather feather-share-2" style="color:#c084fc;font-size:1rem;"></i>
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <div class="fw-semibold text-white small lh-sm mb-1">Ekstraksi Sosial Media</div>
                                            <div class="text-slate-400" style="font-size:11px;">Link IG / FB / TikTok</div>
                                        </div>
                                        <div class="text-end flex-shrink-0">
                                            <div class="fw-bold" style="color:#c084fc;font-size:1rem;">Rp 10</div>
                                            <div class="text-slate-400" style="font-size:10px;">/ link</div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 5: Rute Kanvas -->
                                <div class="col-md-6 col-lg-4">
                                    <div class="h-100 p-3 rounded-3 d-flex align-items-center gap-3" style="background:rgba(251,146,60,0.06);border:1px solid rgba(251,146,60,0.18);">
                                        <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3" style="width:40px;height:40px;background:rgba(251,146,60,0.12);">
                                            <i class="feather feather-map" style="color:#fb923c;font-size:1rem;"></i>
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <div class="fw-semibold text-white small lh-sm mb-1">Rute Kanvas</div>
                                            <div class="text-slate-400" style="font-size:11px;">Rute otomatis sales</div>
                                        </div>
                                        <div class="text-end flex-shrink-0">
                                            <div class="fw-bold" style="color:#fb923c;font-size:1rem;">Rp 100</div>
                                            <div class="text-slate-400" style="font-size:10px;">/ rute</div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Card 6: Deep Scan -->
                                <div class="col-md-6 col-lg-4">
                                    <div class="h-100 p-3 rounded-3 d-flex align-items-center gap-3" style="background:rgba(45,212,191,0.06);border:1px solid rgba(45,212,191,0.18);">
                                        <div class="flex-shrink-0 d-flex align-items-center justify-content-center rounded-3" style="width:40px;height:40px;background:rgba(45,212,191,0.12);">
                                            <i class="feather feather-globe" style="color:#2dd4bf;font-size:1rem;"></i>
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <div class="fw-semibold text-white small lh-sm mb-1">Deep Scan Website</div>
                                            <div class="text-slate-400" style="font-size:11px;">Live Ping URL prospek</div>
                                        </div>
                                        <div class="text-end flex-shrink-0">
                                            <div class="fw-bold" style="color:#2dd4bf;font-size:1rem;">Rp 5</div>
                                            <div class="text-slate-400" style="font-size:10px;">/ domain</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Info Kalkulasi -->
                            <div class="mt-3 p-3 rounded-3 d-flex align-items-start gap-3" style="background:rgba(245,158,11,0.07);border:1px solid rgba(245,158,11,0.18);">
                                <i class="fas fa-info-circle text-gold mt-1" style="font-size:0.9rem;flex-shrink:0;"></i>
                                <div class="small text-slate-300 lh-base">
                                    <strong class="text-white">Contoh:</strong>
                                    Cari <em>"Apotek Semarang"</em> → <strong class="text-gold">20 prospek</strong> dengan HP
                                    = <span class="text-gold fw-bold">Rp 500</span> + <span class="text-gold fw-bold">20 × Rp 50</span>
                                    = <strong class="text-white">Total Rp 1.500</strong> dari Saldo AI.
                                    <span class="d-block mt-1 text-slate-400">Fitur lain (HRD, Kasir, dll) <strong style="color:#4ade80;">Gratis</strong>.</span>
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
    background: linear-gradient(45deg, #f59e0b, #d97706);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}

.glow-card {
    background: #0f172a !important;
    border: 1px solid rgba(245, 158, 11, 0.25) !important;
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4) !important;
}

.text-gold {
    color: #f59e0b !important;
}

.bg-gold-light {
    background-color: rgba(245, 158, 11, 0.15) !important;
}

.bg-slate-900 {
    background-color: #0b0f19 !important;
}

.bg-slate-800 {
    background-color: #0f172a !important;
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

/* Custom Gold Buttons */
.btn-gold {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
    color: #ffffff !important;
    border: none !important;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3) !important;
}

.btn-outline-gold {
    border: 2px solid #f59e0b !important;
    color: #f59e0b !important;
    background: transparent !important;
    font-weight: 600;
}

.btn-outline-gold:hover {
    background: rgba(245, 158, 11, 0.1) !important;
    color: #ffffff !important;
}

.btn-gold-lg {
    background: linear-gradient(135deg, #f59e0b 0%, #b45309 100%) !important;
    color: #ffffff !important;
    border: none !important;
    font-weight: 700;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

.btn-gold-lg:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(245, 158, 11, 0.45) !important;
}

/* Small gold pill button for sub-selector */
.btn-gold-sm {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
    color: #ffffff !important;
    font-weight: 600;
    font-size: 13px;
}

.border-slate-800 {
    border-color: #1e293b !important;
}

.font-monospace {
    font-family: 'SF Mono', 'Fira Code', 'Cascadia Code', monospace !important;
}

.spin-slow {
    animation: spin 8s linear infinite;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }

    100% {
        transform: rotate(360deg);
    }
}

/* Transitions */
.fade-slide-enter-active,
.fade-slide-leave-active {
    transition: all 0.3s ease;
}

.fade-slide-enter-from,
.fade-slide-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}

/* Radar Scan Animations */
.radar-container {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    overflow: hidden;
    pointer-events: none;
    z-index: 1;
}

.radar-circle {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    border: 1px solid rgba(245, 158, 11, 0.3);
    border-radius: 50%;
}

.circle1 {
    width: 200px;
    height: 200px;
    animation: pulse 3s infinite linear;
}

.circle2 {
    width: 400px;
    height: 400px;
    animation: pulse 3s infinite linear 1s;
}

.circle3 {
    width: 600px;
    height: 600px;
    animation: pulse 3s infinite linear 2s;
}

.radar-sweep {
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: conic-gradient(from 0deg, rgba(245, 158, 11, 0.15) 0deg, transparent 90deg);
    border-radius: 50%;
    animation: sweep 4s infinite linear;
    transform-origin: center center;
}

@keyframes pulse {
    0% {
        transform: translate(-50%, -50%) scale(0.5);
        opacity: 0.8;
    }

    100% {
        transform: translate(-50%, -50%) scale(1.5);
        opacity: 0;
    }
}

@keyframes sweep {
    0% {
        transform: rotate(0deg);
    }

    100% {
        transform: rotate(360deg);
    }
}

.z-index-2 {
    z-index: 2;
}



.text-gradient {
    background: linear-gradient(45deg, #f59e0b, #d97706);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}


.glow-card {
    background: #0f172a !important;
    border: 1px solid rgba(245, 158, 11, 0.25) !important;
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4) !important;
}

.text-gold {
    color: #f59e0b !important;
}

.bg-gold-light {
    background-color: rgba(245, 158, 11, 0.15) !important;
}

.bg-slate-900 {
    background-color: #0b0f19 !important;
}

.bg-slate-800 {
    background-color: #0f172a !important;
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

/* Custom Gold Buttons */
.btn-gold {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
    color: #ffffff !important;
    border: none !important;
    font-weight: 600;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3) !important;
}

.btn-outline-gold {
    border: 2px solid #f59e0b !important;
    color: #f59e0b !important;
    background: transparent !important;
    font-weight: 600;
}

.btn-outline-gold:hover {
    background: rgba(245, 158, 11, 0.1) !important;
    color: #ffffff !important;
}

.btn-gold-lg {
    background: linear-gradient(135deg, #f59e0b 0%, #b45309 100%) !important;
    color: #ffffff !important;
    border: none !important;
    font-weight: 700;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

.btn-gold-lg:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(245, 158, 11, 0.45) !important;
}

/* Small gold pill button for sub-selector */
.btn-gold-sm {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
    color: #ffffff !important;
    font-weight: 600;
    font-size: 13px;
}

.border-slate-800 {
    border-color: #1e293b !important;
}

.font-monospace {
    font-family: 'SF Mono', 'Fira Code', 'Cascadia Code', monospace !important;
}

.spin-slow {
    animation: spin 8s linear infinite;
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }

    100% {
        transform: rotate(360deg);
    }
}

/* Transitions */
.fade-slide-enter-active,
.fade-slide-leave-active {
    transition: all 0.3s ease;
}

.fade-slide-enter-from,
.fade-slide-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}

/* Radar Scan Animations */
.radar-container {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    overflow: hidden;
    pointer-events: none;
    z-index: 1;
}

.radar-circle {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    border: 1px solid rgba(245, 158, 11, 0.3);
    border-radius: 50%;
}

.circle1 {
    width: 200px;
    height: 200px;
    animation: pulse 3s infinite linear;
}

.circle2 {
    width: 400px;
    height: 400px;
    animation: pulse 3s infinite linear 1s;
}

.circle3 {
    width: 600px;
    height: 600px;
    animation: pulse 3s infinite linear 2s;
}

.radar-sweep {
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: conic-gradient(from 0deg, rgba(245, 158, 11, 0.15) 0deg, transparent 90deg);
    border-radius: 50%;
    animation: sweep 4s infinite linear;
    transform-origin: center center;
}

@keyframes pulse {
    0% {
        transform: translate(-50%, -50%) scale(0.5);
        opacity: 0.8;
    }

    100% {
        transform: translate(-50%, -50%) scale(1.5);
        opacity: 0;
    }
}

@keyframes sweep {
    0% {
        transform: rotate(0deg);
    }

    100% {
        transform: rotate(360deg);
    }
}

.z-index-2 {
    z-index: 2;
}
</style>
