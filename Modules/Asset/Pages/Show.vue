<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { ref, onMounted, watch, nextTick } from 'vue';
import QrcodeVue from 'qrcode.vue';
import JsBarcode from 'jsbarcode';
import Swal from 'sweetalert2';

const __ = (key) => usePage().props.translations ? usePage().props.translations[key] || key : key;

const props = defineProps({
    asset: Object,
    employees: {
        type: Array,
        default: () => []
    }
});

const activeTab = ref('details');
const codeType = ref('qrcode');
const barcodeEl = ref(null);
const showMaintenanceGuide = ref(false);
const showAssignmentGuide = ref(false);

const getQrUrl = (id) => {
    return window.location.origin + '/scan/asset/' + id;
};

const renderBarcode = () => {
    if (codeType.value === 'barcode' && barcodeEl.value) {
        JsBarcode(barcodeEl.value, props.asset.asset_code, {
            format: "CODE128",
            displayValue: false,
            height: 50,
            width: 1.5,
            margin: 0
        });
    }
};

watch(codeType, async () => {
    await nextTick();
    renderBarcode();
});

onMounted(() => {
    renderBarcode();
});

const formatRupiah = (value) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value);
};

const formatDate = (dateString) => {
    if (!dateString) return '-';
    const locale = typeof window !== 'undefined' && window.Laravel?.locale === 'en' ? 'en-US' : 'id-ID';
    return new Date(dateString).toLocaleDateString(locale, { day: '2-digit', month: 'long', year: 'numeric' });
};

// Forms
const maintenanceForm = useForm({
    maintenance_date: '',
    description: '',
    cost: 0,
    notes: '',
    update_condition: props.asset.condition
});

const assignmentForm = useForm({
    assigned_to: '',
    date_assigned: '',
    date_returned: '',
    notes: ''
});

const submitMaintenance = () => {
    maintenanceForm.post(route('asset.maintenance.store', props.asset.id), {
        onSuccess: () => {
            Swal.fire({
                title: __('Berhasil!'),
                text: __('Riwayat servis berhasil ditambahkan.'),
                icon: 'success',
                confirmButtonColor: '#3085d6',
            });
            maintenanceForm.reset();
        }
    });
};

const submitAssignment = () => {
    assignmentForm.post(route('asset.assignment.store', props.asset.id), {
        onSuccess: () => {
            Swal.fire({
                title: __('Berhasil!'),
                text: __('Riwayat penyerahan berhasil dicatat.'),
                icon: 'success',
                confirmButtonColor: '#3085d6',
            });
            assignmentForm.reset();
        }
    });
};

const deleteForm = useForm({});
const deleteAsset = () => {
    Swal.fire({
        title: __('Hapus Aset?'),
        text: __('Data yang dihapus tidak dapat dikembalikan!'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: __('Ya, hapus!'),
        cancelButtonText: __('Batal')
    }).then((result) => {
        if (result.isConfirmed) {
            deleteForm.delete(route('asset.destroy', props.asset.id));
        }
    });
};
</script>

<template>
    <Head :title="__('Detail Aset') + ' - ' + asset.name" />

    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title fw-bolder" style="color: #0073bc;">{{ __('Profil Aset') }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <Link href="/dashboard">{{ __('Dashboard') }}</Link>
                            </li>
                            <li class="breadcrumb-item">
                                <Link :href="route('asset.index') + '?tab=master'">{{ __('Manajemen Aset') }}</Link>
                            </li>
                            <li class="breadcrumb-item active">{{ __('Detail') }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Detail Section Header -->
            <div class="row mb-4 align-items-center">
                <div class="col-md-6 d-flex align-items-center">
                    <Link :href="route('asset.index') + '?tab=master'" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="feather feather-arrow-left"></i>
                    </Link>
                    <div>
                        <h4 class="mb-1 fw-bold" style="color: #0073bc;">{{ asset.name }}</h4>
                        <span class="badge fw-bold" style="background-color: #ccecfd; color: #0073bc;">{{ asset.asset_code }}</span>
                    </div>
                </div>
                <div class="col-md-6 d-flex justify-content-md-end justify-content-start mt-3 mt-md-0 gap-2">
                    <a :href="route('asset.print.label') + '?ids=' + asset.id" target="_blank" class="btn btn-white shadow-sm fw-bold border" style="color: #0073bc; border-color: #0073bc !important;">
                        <i class="feather feather-printer me-2"></i>{{ __('Cetak Label') }}
                    </a>
                    <button @click="deleteAsset" class="btn btn-danger shadow-sm fw-bold border-0">
                        <i class="feather feather-trash-2 me-2"></i>{{ __('Hapus') }}
                    </button>
                </div>
            </div>

            <div class="row">
                <!-- Left Panel: Info & QR Code -->
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                        <div class="card-body p-4 text-center">
                            <div v-if="asset.photo_path" class="mb-4">
                                <img :src="'/storage/' + asset.photo_path" alt="Asset Photo" class="img-fluid rounded-3 shadow-sm" style="max-height: 200px; object-fit: cover;">
                            </div>
                            <div v-else class="mb-4 d-flex align-items-center justify-content-center bg-light rounded-3" style="height: 150px;">
                                <i class="feather feather-image text-muted" style="font-size: 40px;"></i>
                            </div>

                            <div class="d-flex justify-content-center align-items-center mb-3">
                                <h5 class="fw-bold mb-0 me-3" style="color: #0073bc;">{{ __('Label Aset') }}</h5>
                                <div class="btn-group btn-group-sm" role="group">
                                    <input type="radio" class="btn-check" name="btnradio" id="btnradio1" autocomplete="off" value="qrcode" v-model="codeType">
                                    <label class="btn fw-bold" :style="codeType === 'qrcode' ? 'background: #0073bc; color: white; border-color: #0073bc;' : 'color: #0073bc; border-color: #0073bc; background: white;'" for="btnradio1"><i class="feather feather-grid me-1"></i>QR</label>
                                  
                                    <input type="radio" class="btn-check" name="btnradio" id="btnradio2" autocomplete="off" value="barcode" v-model="codeType">
                                    <label class="btn fw-bold" :style="codeType === 'barcode' ? 'background: #0073bc; color: white; border-color: #0073bc;' : 'color: #0073bc; border-color: #0073bc; background: white;'" for="btnradio2"><i class="feather feather-align-justify me-1"></i>Barcode</label>
                                </div>
                            </div>
                            <div class="bg-white p-3 d-inline-flex flex-column align-items-center rounded-3 border border-2 shadow-sm" style="min-width: 200px; max-width: 100%; border-color: #ccecfd !important;">
                                <qrcode-vue v-if="codeType === 'qrcode'" :value="getQrUrl(asset.id)" :size="150" level="H" />
                                <svg v-show="codeType === 'barcode'" ref="barcodeEl" style="max-width: 100%; height: auto; display: block; margin-bottom: -5px;"></svg>
                            </div>
                            <p class="text-muted mt-2 small">{{ __('Pindai kode ini untuk melihat detail aset di lapangan.') }}</p>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3"><i class="feather feather-info me-2" style="color: #0073bc;"></i><span style="color: #0073bc;">{{ __('Informasi Nilai') }}</span></h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">{{ __('Harga Beli') }}</span>
                                <span class="fw-semibold">{{ formatRupiah(asset.purchase_price) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">{{ __('Nilai Residu') }}</span>
                                <span class="fw-semibold">{{ formatRupiah(asset.salvage_value) }}</span>
                            </div>
                            <hr class="my-2 border-dashed">
                            <div class="d-flex justify-content-between mb-2 bg-success-subtle p-2 rounded-2">
                                <span class="text-success fw-bold">{{ __('Estimasi Nilai Terkini') }}</span>
                                <span class="text-success fw-bold">{{ formatRupiah(asset.current_value) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mt-3">
                                <span class="text-muted small">{{ __('Penyusutan per Bulan') }}</span>
                                <span class="text-danger small">-{{ formatRupiah(asset.monthly_depreciation) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Panel: Tabs -->
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0">
                            <ul class="nav nav-tabs border-0" id="assetTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link border-0 border-bottom border-3 fw-bold bg-transparent px-4 pb-3 transition-all" :style="activeTab === 'details' ? 'border-color: #0073bc !important; color: #0073bc !important;' : 'border-color: transparent !important; color: #6c757d;'" @click="activeTab = 'details'">{{ __('Detail Aset') }}</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link border-0 border-bottom border-3 fw-bold bg-transparent px-4 pb-3 transition-all" :style="activeTab === 'maintenance' ? 'border-color: #0073bc !important; color: #0073bc !important;' : 'border-color: transparent !important; color: #6c757d;'" @click="activeTab = 'maintenance'">{{ __('Riwayat Servis') }}</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link border-0 border-bottom border-3 fw-bold bg-transparent px-4 pb-3 transition-all" :style="activeTab === 'assignment' ? 'border-color: #0073bc !important; color: #0073bc !important;' : 'border-color: transparent !important; color: #6c757d;'" @click="activeTab = 'assignment'">{{ __('Riwayat Pemakaian') }}</button>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body p-4 bg-light bg-opacity-50">
                            
                            <!-- TAB DETAILS -->
                            <div v-if="activeTab === 'details'">
                                <h6 class="fw-bold mb-3 text-uppercase" style="font-size: 12px; letter-spacing: 1px; color: #0073bc;">{{ __('Spesifikasi') }}</h6>
                                <div class="row g-4 bg-white p-4 rounded-3 shadow-sm mb-4 border border-light">
                                    <div class="col-md-6">
                                        <p class="text-muted mb-1 small">{{ __('Nama Aset') }}</p>
                                        <p class="fw-bold mb-0" style="color: #0073bc;">{{ asset.name }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-muted mb-1 small">{{ __('Kategori') }}</p>
                                        <p class="fw-bold mb-0" style="color: #0073bc;">{{ asset.category }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-muted mb-1 small">{{ __('Tanggal Pembelian') }}</p>
                                        <p class="fw-semibold mb-0">{{ formatDate(asset.purchase_date) }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="text-muted mb-1 small">{{ __('Kondisi Saat Ini') }}</p>
                                        <span class="badge rounded-pill px-3 py-2" 
                                              :class="{
                                                  'bg-success': asset.condition === 'Baik',
                                                  'bg-warning text-dark': asset.condition === 'Perlu Perawatan',
                                                  'bg-danger': asset.condition === 'Rusak',
                                                  'bg-secondary': asset.condition === 'Hilang/Dibuang'
                                              }">
                                            {{ asset.condition }}
                                        </span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="fw-bold mb-3 text-uppercase" style="font-size: 12px; letter-spacing: 1px; color: #0073bc;">{{ __('Dokumen Pembelian') }}</h6>
                                        <div v-if="asset.receipt_path" class="bg-white p-3 rounded-3 shadow-sm d-flex align-items-center">
                                            <i class="feather feather-file-text text-primary me-3" style="font-size: 24px;"></i>
                                            <div>
                                                <h6 class="mb-0 fw-semibold">{{ __('Nota / Invoice') }}</h6>
                                                <a :href="'/storage/' + asset.receipt_path" target="_blank" class="small text-decoration-none">{{ __('Lihat Dokumen') }}</a>
                                            </div>
                                        </div>
                                        <div v-else class="text-muted small fst-italic">{{ __('Tidak ada lampiran dokumen nota.') }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="fw-bold mb-3 text-uppercase" style="font-size: 12px; letter-spacing: 1px; color: #0073bc;">{{ __('Catatan Khusus') }}</h6>
                                        <div class="bg-white p-3 rounded-3 shadow-sm" style="min-height: 80px;">
                                            <p class="mb-0 small text-dark">{{ asset.notes || __('Tidak ada catatan.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TAB MAINTENANCE -->
                            <div v-if="activeTab === 'maintenance'">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h6 class="fw-bold mb-0" style="color: #0073bc;">{{ __('Riwayat Perawatan & Servis') }}</h6>
                                    <button class="btn btn-sm shadow-sm text-white fw-bold" style="background-color: #0073bc;" data-bs-toggle="modal" data-bs-target="#modalMaintenance">
                                        <i class="feather feather-plus me-1"></i> {{ __('Catat Servis Baru') }}
                                    </button>
                                </div>

                                <div v-if="asset.maintenance_logs && asset.maintenance_logs.length > 0" class="table-responsive bg-white rounded-3 shadow-sm border border-light">
                                    <table class="table table-hover mb-0 align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>{{ __('Tanggal') }}</th>
                                                <th>{{ __('Deskripsi Perawatan') }}</th>
                                                <th>{{ __('Biaya') }}</th>
                                                <th>{{ __('Catatan') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="log in asset.maintenance_logs" :key="log.id">
                                                <td>{{ formatDate(log.maintenance_date) }}</td>
                                                <td class="fw-semibold">{{ log.description }}</td>
                                                <td class="text-danger fw-bold">{{ formatRupiah(log.cost) }}</td>
                                                <td>{{ log.notes || '-' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div v-else class="text-center py-5 bg-white rounded-3 shadow-sm border border-light">
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                        <i class="feather feather-tool" style="font-size: 24px; color: #0073bc;"></i>
                                    </div>
                                    <h6 class="fw-bold" style="color: #0073bc;">{{ __('Belum Ada Riwayat Servis') }}</h6>
                                    <p class="text-muted small mb-0">{{ __('Aset ini belum pernah diperbaiki atau di-maintenance.') }}</p>
                                </div>
                            </div>

                            <!-- TAB ASSIGNMENT -->
                            <div v-if="activeTab === 'assignment'">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <h6 class="fw-bold mb-0" style="color: #0073bc;">{{ __('Log Serah Terima & Pemakaian') }}</h6>
                                    <button class="btn btn-sm shadow-sm text-white fw-bold" style="background-color: #0073bc;" data-bs-toggle="modal" data-bs-target="#modalAssignment">
                                        <i class="feather feather-user-plus me-1"></i> {{ __('Mutasi Aset') }}
                                    </button>
                                </div>

                                <div v-if="asset.assignment_logs && asset.assignment_logs.length > 0" class="table-responsive bg-white rounded-3 shadow-sm border border-light">
                                    <table class="table table-hover mb-0 align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>{{ __('Peminjam / Pemakai') }}</th>
                                                <th>{{ __('Tanggal Penyerahan') }}</th>
                                                <th>{{ __('Tanggal Pengembalian') }}</th>
                                                <th>{{ __('Catatan') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="log in asset.assignment_logs" :key="log.id">
                                                <td class="fw-bold text-primary">{{ log.assigned_to }}</td>
                                                <td>{{ formatDate(log.date_assigned) }}</td>
                                                <td>
                                                    <span v-if="log.date_returned" class="badge bg-secondary">{{ formatDate(log.date_returned) }}</span>
                                                    <span v-else class="badge bg-success">{{ __('Sedang Dipakai') }}</span>
                                                </td>
                                                <td>{{ log.notes || '-' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div v-else class="text-center py-5 bg-white rounded-3 shadow-sm border border-light">
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                        <i class="feather feather-users" style="font-size: 24px; color: #0073bc;"></i>
                                    </div>
                                    <h6 class="fw-bold" style="color: #0073bc;">{{ __('Belum Ada Riwayat Serah Terima') }}</h6>
                                    <p class="text-muted small mb-0">{{ __('Catat histori siapa saja yang menggunakan aset ini.') }}</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL MAINTENANCE -->
        <div class="modal fade" id="modalMaintenance" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down" style="max-width: 650px;">
                <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showMaintenanceGuide}">
                    
                    <!-- INFO PANEL -->
                    <div class="kpi-info-panel" :class="{'show-info': showMaintenanceGuide}">
                        <div class="p-4 h-100 overflow-auto">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0" style="color: #0073bc;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Tambah Log Servis') }}</h6>
                                <button type="button" @click="showMaintenanceGuide = false" class="btn-close" style="font-size: 10px;"></button>
                            </div>
                            
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('1. Tanggal Servis') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">{{ __('Pastikan tanggal diisi sesuai dengan riwayat aktual kapan aset diperbaiki atau di-maintenance (sesuaikan dengan nota).') }}</span>
                            </div>

                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('2. Deskripsi Pekerjaan') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">{{ __('Jelaskan secara ringkas tindakan yang dilakukan teknisi (misal: "Ganti baterai UPS" atau "Tune up dan ganti oli").') }}</span>
                            </div>

                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('3. Biaya & Kondisi Aset') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;" v-html="__('Masukkan total biaya pengeluaran. Jangan lupa update status aset (contoh: dari &lt;strong&gt;&quot;Perlu Perawatan&quot;&lt;/strong&gt; menjadi &lt;strong&gt;&quot;Baik&quot;&lt;/strong&gt;) setelah selesai diservis.')"></span>
                            </div>
                            
                            <div class="mb-0">
                                <strong class="d-block small text-slate-800">{{ __('4. Catatan Tambahan') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">{{ __('Gunakan kolom ini untuk mencatat nama teknisi, nama bengkel, atau rekomendasi servis untuk periode berikutnya.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- MAIN CONTENT -->
                    <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; z-index: 10;">
                        <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                             style="background-color: #0073bc;">
                            <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                <i class="fas fa-wrench me-1"></i>
                                <span style="letter-spacing: 0.5px; font-weight: 800;">{{ __('Tambah Log Servis') }}</span>
                            </h5>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" @click="showMaintenanceGuide = !showMaintenanceGuide" 
                                        class="btn btn-sm btn-outline-light border-0 rounded-circle d-flex align-items-center justify-content-center" 
                                        style="width: 28px; height: 28px; padding: 0;" :title="__('Panduan Form')">
                                    <i class="fas fa-question-circle"></i>
                                </button>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                        </div>
                            <form @submit.prevent="submitMaintenance">
                                <div class="modal-body p-4 p-lg-5">
                                    <div class="mb-4">
                                        <label class="form-label fw-bold text-dark">{{ __('Tanggal Servis *') }}</label>
                                        <input type="date" v-model="maintenanceForm.maintenance_date" class="form-control form-control-lg bg-light border-0 shadow-sm fs-6" required>
                                    </div>
                                    <div class="mb-4">
                                        <label class="form-label fw-bold text-dark">{{ __('Deskripsi Pekerjaan *') }}</label>
                                        <input type="text" v-model="maintenanceForm.description" class="form-control form-control-lg bg-light border-0 shadow-sm fs-6" :placeholder="__('Contoh: Ganti Baterai, Tune Up...')" required>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-md-6 mb-4 mb-md-0">
                                            <label class="form-label fw-bold" style="color: #0073bc;">{{ __('Biaya Servis (Rp) *') }}</label>
                                            <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden">
                                                <span class="input-group-text bg-white border-0 text-muted fw-bold">Rp</span>
                                                <input type="number" v-model="maintenanceForm.cost" class="form-control bg-light border-0 fs-6 no-spinners" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold" style="color: #0073bc;">{{ __('Update Kondisi Aset') }}</label>
                                            <select v-model="maintenanceForm.update_condition" class="form-select form-select-lg bg-light border-0 shadow-sm fs-6">
                                                <option value="Baik">{{ __('Baik') }}</option>
                                                <option value="Perlu Perawatan">{{ __('Perlu Perawatan') }}</option>
                                                <option value="Rusak">{{ __('Rusak') }}</option>
                                                <option value="Hilang/Dibuang">{{ __('Hilang/Dibuang') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label fw-bold text-dark">{{ __('Catatan Tambahan') }} <span class="text-muted fw-normal small">(Opsional)</span></label>
                                        <textarea v-model="maintenanceForm.notes" class="form-control bg-light border-0 shadow-sm" rows="3" :placeholder="__('Tuliskan catatan dari teknisi atau rekomendasi perbaikan selanjutnya di sini...')"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer border-top-0 pt-0 px-4 px-lg-5 pb-4 pb-lg-5 justify-content-end">
                                    <button type="button" class="btn btn-light rounded-pill px-4 py-2 fw-bold" data-bs-dismiss="modal">{{ __('Batal') }}</button>
                                    <button type="submit" class="btn rounded-pill px-4 py-2 shadow-sm text-white fw-bold d-flex align-items-center" style="background-color: #0073bc;" data-bs-dismiss="modal">
                                        <i class="feather feather-save me-2"></i> {{ __('Simpan Log Servis') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        <!-- MODAL ASSIGNMENT -->
        <div class="modal fade" id="modalAssignment" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down" style="max-width: 600px;">
                <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showAssignmentGuide}">
                    
                    <!-- INFO PANEL -->
                    <div class="kpi-info-panel" :class="{'show-info': showAssignmentGuide}">
                        <div class="p-4 h-100 overflow-auto">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0" style="color: #0073bc;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Mutasi') }}</h6>
                                <button type="button" @click="showAssignmentGuide = false" class="btn-close" style="font-size: 10px;"></button>
                            </div>
                            
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('1. Penanggung Jawab') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">{{ __('Pilih karyawan atau departemen yang akan menggunakan dan bertanggung jawab penuh atas aset ini selanjutnya.') }}</span>
                            </div>

                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('2. Tanggal Penyerahan') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">{{ __('Masukkan tanggal aktual ketika aset secara fisik dipindahtangankan.') }}</span>
                            </div>

                            <div class="mb-0">
                                <strong class="d-block small text-slate-800">{{ __('3. Catatan Mutasi') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">{{ __('Tuliskan kondisi aset saat diserahkan atau kelengkapan yang menyertai aset (misal: "Diserahkan beserta charger asli").') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- MAIN CONTENT -->
                    <div class="modal-content rounded-4 border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; z-index: 10;">
                        <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center" style="background-color: #0073bc;">
                            <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                <i class="fas fa-exchange-alt me-1"></i>
                                <span style="letter-spacing: 0.5px; font-weight: 800;">{{ __('Mutasi Peminjam Aset') }}</span>
                            </h5>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" @click="showAssignmentGuide = !showAssignmentGuide" 
                                        class="btn btn-sm btn-outline-light border-0 rounded-circle d-flex align-items-center justify-content-center" 
                                        style="width: 28px; height: 28px; padding: 0;" :title="__('Panduan Form')">
                                    <i class="fas fa-question-circle"></i>
                                </button>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                        </div>
                    <form @submit.prevent="submitAssignment">
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-medium">{{ __('Penanggung Jawab Baru *') }}</label>
                                <input type="text" list="employeeListShow" v-model="assignmentForm.assigned_to" class="form-control bg-light border-0 shadow-sm" :placeholder="__('Nama Karyawan / Departemen')" required>
                                <datalist id="employeeListShow">
                                    <option v-for="emp in props.employees" :key="emp.name" :value="emp.name">
                                        {{ emp.department_or_class ? emp.department_or_class + (emp.position ? ' - ' + emp.position : '') : '' }}
                                    </option>
                                </datalist>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-medium">{{ __('Tanggal Penyerahan *') }}</label>
                                <input type="date" v-model="assignmentForm.date_assigned" class="form-control bg-light border-0 shadow-sm" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-medium">{{ __('Catatan Mutasi') }}</label>
                                <textarea v-model="assignmentForm.notes" class="form-control bg-light border-0 shadow-sm" rows="3" :placeholder="__('Keterangan serah terima...')"></textarea>
                            </div>
                            <div class="alert alert-info py-2 small mb-0 rounded-3 border-0">
                                <i class="feather feather-info me-1"></i> {{ __('Menyimpan mutasi baru akan otomatis mengubah status peminjam sebelumnya menjadi "Dikembalikan".') }}
                            </div>
                        </div>
                        <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">{{ __('Batal') }}</button>
                            <button type="submit" class="btn rounded-pill px-4 shadow-sm text-white fw-bold" style="background-color: #0073bc;" data-bs-dismiss="modal">{{ __('Simpan Mutasi') }}</button>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </div>

    </div>
</template>

<style scoped>
.border-dashed {
    border-top: 1px dashed #dee2e6;
}
.nav-tabs .nav-link {
    transition: all 0.2s ease;
}
.nav-tabs .nav-link:hover {
    color: #0d6efd !important;
}

/* Remove up/down spinners from number inputs */
.no-spinners::-webkit-outer-spin-button,
.no-spinners::-webkit-inner-spin-button {
    -webkit-appearance: none;
    appearance: none;
    margin: 0;
}
.no-spinners {
    -moz-appearance: textfield;
    appearance: textfield;
}
/* ===== INFO PANEL SLIDER ===== */
.modal-wrapper-transition {
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}
.modal-wrapper-shifted {
    transform: translateX(140px);
}
.kpi-info-panel {
    position: absolute;
    top: 10px;
    bottom: 10px;
    left: 0;
    width: 280px;
    background: #ffffff;
    border-radius: 16px 0 0 16px;
    z-index: 1;
    box-shadow: -5px 0 15px rgba(0,0,0,0.05);
    border: 1px solid #e2e8f0;
    border-right: none;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s;
    opacity: 0;
    transform: translateX(20px);
    pointer-events: none;
    overflow: hidden;
}
.kpi-info-panel.show-info {
    opacity: 1;
    transform: translateX(-100%);
    pointer-events: auto;
}
@media (max-width: 991px) {
    .modal-wrapper-shifted {
        transform: translateX(0) !important;
    }
    .kpi-info-panel {
        top: 0;
        bottom: auto;
        border-radius: 16px 16px 0 0;
        border-right: 1px solid #e2e8f0;
        border-bottom: none;
        width: 100%;
        transform: translateY(20px);
    }
    .kpi-info-panel.show-info {
        transform: translateY(-100%);
    }
}
</style>
