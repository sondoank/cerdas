<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import moment from 'moment';

const __ = (key) => usePage().props.translations ? usePage().props.translations[key] || key : key;

const props = defineProps({
    needs_pin: Boolean,
    asset_id: Number,
    user_id: Number,
    asset: Object,
    errors: Object
});

const pinForm = useForm({
    user_id: props.user_id,
    asset_id: props.asset_id,
    pin: ''
});

const submitPin = () => {
    pinForm.post(route('asset.scan.verify.pin'), {
        preserveScroll: true
    });
};

const formatRupiah = (number) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(number);
};

const formatDate = (date) => {
    if (!date) return '-';
    return moment(date).format('DD MMM YYYY');
};
</script>

<template>
    <Head :title="__('Informasi Aset')" />

    <div class="min-vh-100 bg-light py-5 px-3 d-flex justify-content-center" style="font-family: 'Inter', sans-serif;">
        <div class="w-100" style="max-width: 480px;">
            
            <!-- LOCK SCREEN -->
            <div v-if="props.needs_pin" class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="bg-primary text-white text-center py-5">
                    <i class="feather feather-lock" style="font-size: 3rem;"></i>
                    <h4 class="mt-3 fw-bold">{{ __('Akses Terkunci') }}</h4>
                    <p class="mb-0 text-white-50">{{ __('Data aset ini dilindungi.') }}</p>
                </div>
                <div class="card-body p-4 text-center">
                    <p class="text-muted mb-4">{{ __('Masukkan PIN Perusahaan untuk melihat detail informasi aset ini.') }}</p>
                    
                    <form @submit.prevent="submitPin">
                        <div class="mb-4">
                            <input type="password" 
                                   v-model="pinForm.pin" 
                                   class="form-control form-control-lg text-center fw-bold text-tracking-widest" 
                                   style="letter-spacing: 0.5em; font-size: 1.5rem;" 
                                   placeholder="••••"
                                   maxlength="6"
                                   required
                                   autocomplete="off">
                            <div v-if="props.errors.pin" class="text-danger small mt-2 fw-bold">{{ props.errors.pin }}</div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold" :disabled="pinForm.processing">
                            <span v-if="pinForm.processing" class="spinner-border spinner-border-sm me-2"></span>
                            {{ __('Buka Data Aset') }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- ASSET DETAILS SCREEN -->
            <div v-else-if="props.asset">
                <div class="position-relative text-center mb-4 pt-5 pb-4 overflow-hidden shadow-sm" style="margin-top: -3rem; border-radius: 0 0 1.5rem 1.5rem;">
                    <!-- Background Blur -->
                    <div v-if="props.asset.photo_path" 
                         class="position-absolute top-0 start-0 w-100 h-100" 
                         :style="{
                             backgroundImage: 'url(/storage/' + props.asset.photo_path + ')',
                             backgroundSize: 'cover',
                             backgroundPosition: 'center',
                             filter: 'blur(5px)',
                             transform: 'scale(1.1)',
                             zIndex: 0
                         }">
                    </div>
                    <!-- Overlay Overlay -->
                    <div v-if="props.asset.photo_path" class="position-absolute top-0 start-0 w-100 h-100 bg-white" style="opacity: 0.50; z-index: 1;"></div>
                    <div v-else class="position-absolute top-0 start-0 w-100 h-100 bg-white" style="z-index: 1;"></div>
                    
                    <!-- Content -->
                    <div class="position-relative" style="z-index: 2;">
                        <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow-sm mb-3 overflow-hidden" style="width: 90px; height: 90px; border: 4px solid #fff;">
                            <img v-if="props.asset.photo_path" :src="'/storage/' + props.asset.photo_path" class="w-100 h-100 object-fit-cover" :alt="props.asset.name">
                            <i v-else class="feather feather-box text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-1">{{ props.asset.name }}</h4>
                        <span class="badge bg-primary px-3 py-2 rounded-pill mt-0">{{ props.asset.asset_code }}</span>
                    </div>
                </div>

                <!-- Spesifikasi -->
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                        <h6 class="fw-bold text-muted mb-0"><i class="feather feather-info me-2 text-info"></i>{{ __('Spesifikasi Aset') }}</h6>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center border-0 border-bottom border-light">
                                <span class="text-muted"><i class="feather feather-tag text-primary me-2"></i>{{ __('Merek') }}</span>
                                <span class="fw-bold text-dark">{{ props.asset.brand || '-' }}</span>
                            </li>
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center border-0 border-bottom border-light">
                                <span class="text-muted"><i class="feather feather-grid text-warning me-2"></i>{{ __('Kategori') }}</span>
                                <span class="fw-bold text-dark">{{ props.asset.category || '-' }}</span>
                            </li>
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center border-0 border-bottom border-light">
                                <span class="text-muted"><i class="feather feather-map-pin text-danger me-2"></i>{{ __('Lokasi') }}</span>
                                <span class="fw-bold text-dark">{{ props.asset.location || '-' }}</span>
                            </li>
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center border-0 border-bottom border-light">
                                <span class="text-muted"><i class="feather feather-activity text-success me-2"></i>{{ __('Kondisi') }}</span>
                                <span class="badge rounded-pill px-3" 
                                    :class="{
                                        'bg-success': props.asset.condition === 'Baik',
                                        'bg-warning text-dark': props.asset.condition === 'Perlu Perawatan' || props.asset.condition === 'Perlu Perbaikan',
                                        'bg-danger': props.asset.condition === 'Rusak'
                                    }">
                                    {{ props.asset.condition }}
                                </span>
                            </li>
                            <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center border-0">
                                <span class="text-muted"><i class="feather feather-tag text-info me-2"></i>{{ __('Status Aset') }}</span>
                                <span class="badge rounded-pill px-3" 
                                    :class="{
                                        'bg-success': (props.asset.status || 'Aktif') === 'Aktif',
                                        'bg-warning text-dark': props.asset.status === 'Dalam Perbaikan',
                                        'bg-primary': props.asset.status === 'Lelang',
                                        'bg-info': props.asset.status === 'Terjual',
                                        'bg-secondary': props.asset.status === 'Dihibahkan',
                                        'bg-danger': props.asset.status === 'Afkir / Dibuang'
                                    }">
                                    {{ props.asset.status || 'Aktif' }}
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Pembelian -->
                <div class="card border-0 shadow-sm rounded-4 mb-3" style="background: linear-gradient(135deg, #0073bc 0%, #005a96 100%); color: white;">
                    <div class="card-body p-3 text-center">
                        <h6 class="text-white-50 mb-1"><i class="feather feather-calendar me-1"></i>{{ __('Tanggal Pembelian') }}</h6>
                        <h3 class="fw-bold mb-3">{{ moment(props.asset.purchase_date).format('DD MMMM YYYY') }}</h3>
                        
                        <div class="pt-2 border-top border-light-subtle">
                            <span v-if="!props.asset.warranty_months" class="badge bg-secondary text-white px-3 py-2 rounded-pill shadow-sm">
                                <i class="feather feather-shield-off me-1"></i>{{ __('Tidak Ada Garansi') }}
                            </span>
                            <span v-else-if="moment(props.asset.purchase_date).add(props.asset.warranty_months, 'months').isAfter(moment())" class="badge bg-success text-white px-3 py-2 rounded-pill shadow-sm">
                                <i class="feather feather-shield me-1"></i>{{ __('Garansi s.d') }} {{ moment(props.asset.purchase_date).add(props.asset.warranty_months, 'months').format('DD MMM YYYY') }}
                            </span>
                            <span v-else class="badge bg-danger text-white px-3 py-2 rounded-pill shadow-sm">
                                <i class="feather feather-alert-circle me-1"></i>{{ __('Garansi Habis') }} ({{ moment(props.asset.purchase_date).add(props.asset.warranty_months, 'months').format('DD MMM YYYY') }})
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Peminjaman -->
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                        <h6 class="fw-bold text-muted mb-0"><i class="feather feather-users me-2 text-primary"></i>{{ __('Riwayat Pemakaian') }}</h6>
                    </div>
                    <div class="card-body">
                        <div v-if="!props.asset.assignment_logs || props.asset.assignment_logs.length === 0" class="text-center py-3 text-muted">
                            <i class="feather feather-inbox fs-3 mb-2 d-block text-black-50"></i>
                            <small>{{ __('Belum ada riwayat pemakaian') }}</small>
                        </div>
                        <div v-else class="position-relative ms-3">
                            <div class="border-start border-2 border-primary position-absolute h-100" style="left: 6px; top: 0;"></div>
                            <div v-for="(log, idx) in props.asset.assignment_logs" :key="idx" class="mb-3 position-relative ps-4">
                                <div class="position-absolute bg-primary rounded-circle" style="width: 14px; height: 14px; left: 0; top: 4px; box-shadow: 0 0 0 3px rgba(13,110,253,.25);"></div>
                                <h6 class="fw-bold mb-1">{{ log.assigned_to }}</h6>
                                <p class="small text-muted mb-1"><i class="feather feather-clock me-1"></i>{{ formatDate(log.date_assigned) }} - {{ log.date_returned ? formatDate(log.date_returned) : __('Sekarang') }}</p>
                                <p class="small mb-0 text-dark">{{ log.notes }}</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            
            <div class="text-center mt-3 mb-1">
                <span class="small text-muted fw-bold">Powered by AIWHAT.IN Asset System</span>
            </div>

        </div>
    </div>
</template>
