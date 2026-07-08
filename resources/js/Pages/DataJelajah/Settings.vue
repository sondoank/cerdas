<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from 'axios';
import Swal from 'sweetalert2';
import i18n from '@/i18n';

defineOptions({ layout: MainLayout });

const props = defineProps({
    isGoogleEnabled: Boolean,
    cacheTtlHours: Number,
    maxRadius: Number,
    maxResults: Number,
    autoCleanDays: Number,
    countryCode: String,
    hasApiKey: Boolean
});

const isGoogleEnabled = ref(props.isGoogleEnabled);
const googleApiKey = ref('');
const cacheTtlHours = ref(props.cacheTtlHours || 24);
const maxRadius = ref(props.maxRadius || 5);
const maxResults = ref(props.maxResults || 100);
const autoCleanDays = ref(props.autoCleanDays || 3);
const countryCode = ref(props.countryCode || 'ID');
const hasApiKey = ref(props.hasApiKey);
const isSaving = ref(false);

const t = (key) => i18n.global.t(key);

const handleSaveSettings = async () => {
    if (isGoogleEnabled.value && !hasApiKey.value && !googleApiKey.value) {
        Swal.fire({
            title: t('alert.settings.validation_failed.title'),
            text: t('alert.settings.validation_failed.text'),
            icon: 'warning',
            confirmButtonColor: '#f59e0b'
        });
        return;
    }

    isSaving.value = true;
    try {
        const response = await axios.post(route('data_jelajah.settings.save'), {
            is_google_enabled: isGoogleEnabled.value ? 1 : 0,
            google_api_key: googleApiKey.value || null,
            cache_ttl_hours: cacheTtlHours.value || 24,
            max_radius: maxRadius.value || 5,
            max_results: maxResults.value || 100,
            auto_clean_days: autoCleanDays.value || 3,
            country_code: countryCode.value || 'ID'
        });

        if (response.data.success) {
            Swal.fire({
                title: t('alert.settings.save_success.title'),
                text: response.data.message,
                icon: 'success',
                confirmButtonColor: '#28a745'
            });
            if (googleApiKey.value) {
                hasApiKey.value = true;
                googleApiKey.value = '';
            }
        }
    } catch (err) {
        Swal.fire({
            title: t('alert.settings.save_failed.title'),
            text: err.response?.data?.message || t('alert.settings.save_failed.text'),
            icon: 'error',
            confirmButtonColor: '#ef4444'
        });
    } finally {
        isSaving.value = false;
    }
};
</script>

<template>

    <Head :title="$t('DataJelajah.settings_page.head_title')" />
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">{{ $t('DataJelajah.settings_page.page_title') }}</h3>
                        <p class="text-muted small">{{ $t('DataJelajah.settings_page.page_subtitle') }}</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-6 mb-4">
                    <!-- Config Form Card: Google Premium -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 h-100">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold mb-0 text-dark"><i class="feather feather-star text-gold me-2"></i> Mesin
                                Google Premium</h5>
                            <p class="text-muted small mt-1">Pengaturan mesin utama pencarian tempat.</p>
                        </div>
                        <div class="card-body p-4">
                            <form @submit.prevent="handleSaveSettings" id="settingsForm">
                                <!-- Engine Toggle -->
                                <div class="mb-4 bg-light p-3 rounded-3 border">
                                    <div
                                        class="form-check form-switch d-flex align-items-center justify-content-between p-0 m-0">
                                        <div>
                                            <label class="form-check-label fw-bold text-orange-dark fs-6"
                                                for="toggleGoogle">{{ $t('DataJelajah.settings_page.engine_label')
                                                }}</label>
                                            <div class="form-text text-muted small mt-1">{{
                                                $t('DataJelajah.settings_page.engine_desc') }}</div>
                                        </div>
                                        <input v-model="isGoogleEnabled" class="form-check-input check-gold"
                                            type="checkbox" id="toggleGoogle"
                                            style="width: 2.8em; height: 1.5em; cursor: pointer; float: none; margin-left: 10px;">
                                    </div>
                                </div>

                                <!-- API Key Input -->
                                <Transition name="fade-slide">
                                    <div v-if="isGoogleEnabled" class="mb-4 form-group">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="form-label fw-bold text-orange-dark small m-0">{{
                                                $t('DataJelajah.settings_page.api_key_label') }}</label>
                                            <span v-if="hasApiKey"
                                                class="badge bg-soft-success text-success rounded-pill px-2">
                                                <i class="feather feather-lock me-1"></i> {{
                                                    $t('DataJelajah.settings_page.api_key_valid') }}
                                            </span>
                                        </div>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-light-2"><i
                                                    class="feather feather-key text-muted"></i></span>
                                            <input v-model="googleApiKey" type="password"
                                                class="form-control bg-white border-light-2 rounded-end-3"
                                                :placeholder="hasApiKey ? '••••••••••••••••••••••••••••••••••••' : $t('DataJelajah.settings_page.api_key_placeholder')"
                                                autocomplete="new-password">
                                        </div>
                                        <div class="form-text text-muted small mt-2">
                                            <span class="text-danger fw-bold"><i
                                                    class="feather feather-shield me-1"></i> {{
                                                        $t('DataJelajah.settings_page.api_key_encrypt_title') }}</span>
                                            {{ $t('DataJelajah.settings_page.api_key_encrypt_desc') }}
                                        </div>
                                    </div>
                                </Transition>
                            </form>

                            <!-- Detailed API Key Setup Guide -->
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mt-4 bg-slate-900">
                                <div class="card-header bg-slate-900 border-0 pt-3 px-4">
                                    <h6 class="fw-bold mb-0 text-gold fs-6">
                                        <i class="feather feather-book-open me-2"></i> {{
                                            $t('DataJelajah.settings_page.guide_title') }}
                                    </h6>
                                    <p class="text-slate-400 small mt-1 mb-0">{{
                                        $t('DataJelajah.settings_page.guide_subtitle') }}</p>
                                </div>
                                <div class="card-body px-4 pb-4 bg-slate-900 text-slate-300 pt-2">
                                    <ol class="lh-lg small mb-0 ps-3">
                                        <li>{{ $t('DataJelajah.settings_page.guide_step1_1') }} <a
                                                href="https://console.cloud.google.com/" target="_blank"
                                                class="text-gold fw-bold text-decoration-none">Google Cloud Console</a>.
                                        </li>
                                        <li>{{ $t('DataJelajah.settings_page.guide_step2') }}</li>
                                        <li>{{ $t('DataJelajah.settings_page.guide_step3_1') }} <strong>"API &amp;
                                                Services"</strong> &gt; <strong>"Library"</strong>, {{
                                                    $t('DataJelajah.settings_page.guide_step3_5') }}
                                            <ul class="ps-3 mt-1 mb-1">
                                                <li><i class="feather feather-check text-success me-1"></i>
                                                    <strong>Places API</strong></li>
                                                <li><i class="feather feather-check text-success me-1"></i>
                                                    <strong>Geocoding API</strong> {{
                                                    $t('DataJelajah.settings_page.guide_step3_8') }}</li>
                                            </ul>
                                        </li>
                                        <li>{{ $t('DataJelajah.settings_page.guide_step4_1') }}
                                            <strong>"Credentials"</strong> &gt; {{
                                                $t('DataJelajah.settings_page.guide_step4_3') }} <strong>"+ Create
                                                Credentials"</strong> &gt; {{
                                                    $t('DataJelajah.settings_page.guide_step4_5') }} <strong>"API Key"</strong>.
                                        </li>
                                        <li>{{ $t('DataJelajah.settings_page.guide_step5_1') }} <strong>"Places
                                                API"</strong>.</li>
                                        <li>{{ $t('DataJelajah.settings_page.guide_step6') }}</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <!-- Config Form Card: Parameters -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold mb-0 text-dark"><i class="feather feather-sliders text-primary me-2"></i>
                                Parameter & Aturan Scraper</h5>
                            <p class="text-muted small mt-1">Konfigurasi batas pencarian dan penyimpanan lokal.</p>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">

                            <!-- Cache TTL -->
                            <div class="mb-4 form-group bg-light p-3 rounded-3 border">
                                <label class="form-label fw-bold text-orange-dark small mb-2"><i
                                        class="feather feather-hard-drive me-1 text-primary"></i> {{
                                            $t('DataJelajah.settings_page.cache_label') }}</label>
                                <div class="input-group">
                                    <input v-model="cacheTtlHours" type="number" min="1" max="168"
                                        class="form-control border-light-2 text-dark bg-white" required
                                        form="settingsForm">
                                    <span class="input-group-text bg-white border-light-2 text-muted fw-bold">{{
                                        $t('DataJelajah.settings_page.cache_unit') }}</span>
                                </div>
                                <div class="form-text text-muted small mt-2"><i class="feather feather-info me-1"></i>
                                    {{ $t('DataJelajah.settings_page.cache_desc') }}</div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <!-- Max Radius -->
                                    <div class="mb-4 form-group">
                                        <label class="form-label fw-bold text-orange-dark small mb-2">{{
                                            $t('DataJelajah.settings_page.radius_label') }}</label>
                                        <div class="input-group shadow-sm">
                                            <span class="input-group-text bg-white border-light-2"><i
                                                    class="feather feather-map text-muted"></i></span>
                                            <input v-model="maxRadius" type="number" min="1" max="50"
                                                class="form-control border-light-2 text-dark" required
                                                form="settingsForm">
                                            <span
                                                class="input-group-text bg-light border-light-2 text-muted fw-bold">Km</span>
                                        </div>
                                        <div class="form-text text-muted small mt-1">{{
                                            $t('DataJelajah.settings_page.radius_desc') }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <!-- Max Results -->
                                    <div class="mb-4 form-group">
                                        <label class="form-label fw-bold text-orange-dark small mb-2">{{
                                            $t('DataJelajah.settings_page.results_label') }}</label>
                                        <div class="input-group shadow-sm">
                                            <span class="input-group-text bg-white border-light-2"><i
                                                    class="feather feather-list text-muted"></i></span>
                                            <input v-model="maxResults" type="number" min="10" max="1000"
                                                class="form-control border-light-2 text-dark" required
                                                form="settingsForm">
                                            <span class="input-group-text bg-light border-light-2 text-muted fw-bold">{{
                                                $t('DataJelajah.settings_page.results_unit') }}</span>
                                        </div>
                                        <div class="form-text text-muted small mt-1">{{
                                            $t('DataJelajah.settings_page.results_desc') }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <!-- Auto Clean -->
                                    <div class="mb-4 form-group">
                                        <label class="form-label fw-bold text-orange-dark small mb-2">{{
                                            $t('DataJelajah.settings_page.autoclean_label') }}</label>
                                        <div class="input-group shadow-sm">
                                            <span class="input-group-text bg-white border-light-2"><i
                                                    class="feather feather-trash-2 text-muted"></i></span>
                                            <input v-model="autoCleanDays" type="number" min="1" max="30"
                                                class="form-control border-light-2 text-dark" required
                                                form="settingsForm">
                                            <span class="input-group-text bg-light border-light-2 text-muted fw-bold">{{
                                                $t('DataJelajah.settings_page.autoclean_unit') }}</span>
                                        </div>
                                        <div class="form-text text-muted small mt-1">{{
                                            $t('DataJelajah.settings_page.autoclean_desc') }}</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <!-- Country Code -->
                                    <div class="mb-4 form-group">
                                        <label class="form-label fw-bold text-orange-dark small mb-2">{{
                                            $t('DataJelajah.settings_page.country_label') }}</label>
                                        <div class="input-group shadow-sm">
                                            <span class="input-group-text bg-white border-light-2"><i
                                                    class="feather feather-globe text-muted"></i></span>
                                            <select v-model="countryCode" class="form-select border-light-2 text-dark"
                                                required form="settingsForm">
                                                <option value="ID">Indonesia (ID)</option>
                                                <option value="US">United States (US)</option>
                                                <option value="MY">Malaysia (MY)</option>
                                                <option value="SG">Singapore (SG)</option>
                                            </select>
                                        </div>
                                        <div class="form-text text-muted small mt-1">{{
                                            $t('DataJelajah.settings_page.country_desc') }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-grid mt-auto pt-3">
                                <button type="submit" form="settingsForm"
                                    class="btn btn-gold py-3 rounded-pill fw-bold text-uppercase tracking-wider shadow-sm d-flex align-items-center justify-content-center"
                                    :disabled="isSaving" style="font-size: 1rem;">
                                    <span class="spinner-border spinner-border-sm me-2" v-if="isSaving"></span>
                                    <i class="feather feather-save me-2" v-else></i>
                                    {{ $t('DataJelajah.settings_page.btn_save') }}
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Guide & Workflow Cards -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-slate-800 border-slate-700">
                        <div class="card-header bg-slate-900 border-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0 text-gold">
                                <i class="fas fa-lightbulb me-2"></i> {{ $t('DataJelajah.settings_page.features.title')
                                }}
                            </h5>
                            <p class="text-slate-400 small mt-1">{{ $t('DataJelajah.settings_page.features.subtitle') }}
                            </p>
                        </div>
                        <div class="card-body px-4 pb-4 bg-slate-900">
                            <div class="row g-4">
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><i
                                                class="feather feather-cpu text-gold me-2"></i> {{
                                                    $t('DataJelajah.settings_page.features.card1_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">
                                            {{ $t('DataJelajah.settings_page.features.card1_desc') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><i
                                                class="feather feather-list text-gold me-2"></i> {{
                                                    $t('DataJelajah.settings_page.features.card2_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">
                                            <span v-html="$t('DataJelajah.settings_page.features.card2_desc')"></span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><i
                                                class="feather feather-hard-drive text-gold me-2"></i> {{
                                                    $t('DataJelajah.settings_page.features.card3_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">
                                            <span v-html="$t('DataJelajah.settings_page.features.card3_desc')"></span>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100 bg-slate-800 border border-slate-700">
                                        <h6 class="fw-bold mb-2 text-white"><i
                                                class="feather feather-trash-2 text-gold me-2"></i> {{
                                                    $t('DataJelajah.settings_page.features.card4_title') }}</h6>
                                        <p class="small text-slate-400 mb-0">
                                            {{ $t('DataJelajah.settings_page.features.card4_desc') }}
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
</template>

<style scoped>
.text-orange-dark {
    color: #d97706 !important;
    /* Dark orange */
}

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

.bg-slate-900 {
    background-color: #0b0f19 !important;
}

.bg-slate-800 {
    background-color: #0f172a !important;
}

.border-slate-700 {
    border-color: #334155 !important;
}

.text-slate-300 {
    color: #cbd5e1 !important;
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

.border-light-2 {
    border-color: #e2e8f0 !important;
}

.bg-soft-success {
    background-color: rgba(40, 167, 69, 0.1) !important;
}

.py-2_5 {
    padding-top: 0.625rem !important;
    padding-bottom: 0.625rem !important;
}

/* Custom switch coloring */
.check-gold:checked {
    background-color: #f59e0b !important;
    border-color: #f59e0b !important;
}

.fade-slide-enter-active,
.fade-slide-leave-active {
    transition: all 0.3s ease;
}

.fade-slide-enter-from,
.fade-slide-leave-to {
    opacity: 0;
    transform: translateY(-10px);
}
</style>
