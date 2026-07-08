<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper">
        <div class="content container-fluid">

            <Head :title="__('Pengaturan Inventori')" />

            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title fw-bold text-dark d-flex align-items-center gap-2">
                            <vue-feather type="box" size="24" class="text-success"></vue-feather>
                            {{ __('Pengaturan Inventori') }}
                        </h3>
                        <ul class="breadcrumb border-0 p-0 m-0 bg-transparent d-none d-md-flex">
                            <li class="breadcrumb-item"><a href="/dashboard" class="text-muted">{{ __('Dashboard')
                                    }}</a></li>
                            <li class="breadcrumb-item"><a href="/inventory" class="text-muted">{{ __('Inventori')
                                    }}</a></li>
                            <li class="breadcrumb-item active text-inv-primary">{{ __('Pengaturan') }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <InventoryTabs />

            <!-- Main Content -->
            <div class="row">
                <div class="col-12">
                    <form @submit.prevent="submitSettings">
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-4 d-flex align-items-center gap-2 text-dark">
                                    <vue-feather type="settings" size="20" class="text-success"></vue-feather>
                                    Pengaturan SKU (Stock Keeping Unit)
                                </h5>

                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="mb-4">
                                            <label class="form-label fw-bold text-secondary small text-uppercase">Metode
                                                Auto-Generate SKU</label>
                                            <CustomDropdown v-model="form.sku_generation_type" :options="skuOptions" />

                                            <!-- Input for custom prefix -->
                                            <div v-if="form.sku_generation_type === 'auto_prefix_increment'"
                                                class="mt-3 p-3 bg-light rounded border border-success border-opacity-25">
                                                <label class="form-label fw-bold text-dark small mb-2">Masukkan Prefix
                                                    SKU Anda</label>
                                                <input type="text" v-model="form.sku_custom_prefix" class="form-control"
                                                    placeholder="Contoh: TOKO-, PRD-, BRG-">
                                                <div class="small text-muted mt-1">Sistem akan otomatis menambahkan
                                                    nomor urut di belakangnya (contoh: 0001, 0002, dst).</div>
                                            </div>

                                            <div class="small text-muted mt-4">
                                                Pilih bagaimana sistem memproses kolom SKU saat Anda membuat Produk
                                                Baru.
                                                Jika diatur "Otomatis", kolom SKU akan terkunci dan sistem yang akan
                                                membuatkan serinya secara otomatis.
                                            </div>
                                            <div v-if="form.errors.sku_generation_type" class="text-danger small mt-1">
                                                {{ form.errors.sku_generation_type }}</div>
                                        </div>
                                        <hr class="my-4 text-muted opacity-25">
                                    </div>

                                    <div class="col-md-5 mt-4 mt-md-0 align-self-start">
                                        <!-- Live Preview -->
                                        <div class="p-4 rounded"
                                            style="background-color: #f8f9fa; border: 1px dashed #10b981;">
                                            <div
                                                class="text-success fw-bold small text-uppercase mb-3 d-flex align-items-center gap-2">
                                                <vue-feather type="eye" size="16"></vue-feather>
                                                Live Preview Format
                                            </div>

                                            <div
                                                class="bg-white p-3 rounded border shadow-sm mb-3 d-flex align-items-center gap-3">
                                                <div class="bg-success bg-opacity-10 rounded p-2 text-success">
                                                    <vue-feather type="tag" size="20"></vue-feather>
                                                </div>
                                                <div>
                                                    <div class="text-dark fw-bold"
                                                        style="font-family: 'Courier New', Courier, monospace; font-size: 16px; word-break: break-all;">
                                                        {{ skuPreview }}
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-muted small">
                                                <i class="fas fa-info-circle me-1"></i> Simulasi visual format penomoran
                                                seri (SKU) yang akan diterapkan secara sistem.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h5 class="fw-bold mb-1 d-flex align-items-center gap-2 text-dark">
                                    <vue-feather type="settings" size="20" class="text-success"></vue-feather>
                                    Opsi Satuan Produk
                                </h5>
                                <div class="mb-4">
                                    <label for="satuan-input" class="form-label text-secondary small">Dropdown pilihan untuk formulir tambah produk</label>

                                    <div class="border rounded-3 p-2 d-flex flex-wrap gap-2 align-items-center form-control h-auto focus-ring-success"
                                        @click="focusTagInput" style="cursor: text; min-height: 42px;">
                                        <span v-for="(tag, index) in unitsList" :key="index"
                                            class="badge d-inline-flex align-items-center px-3 py-2 fw-medium shadow-sm"
                                            style="background-color: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; border-radius: 6px; font-size: 14px;">
                                            {{ tag }}
                                            <vue-feather type="x" size="14" class="ms-1" @click.stop="removeTag(index)"
                                                style="cursor: pointer;"></vue-feather>
                                        </span>
                                        <input ref="tagInputRef" id="satuan-input" type="text" v-model="tagInput"
                                            @keydown="handleKeydown" @blur="addTag"
                                            class="border-0 shadow-none flex-grow-1 p-0 m-0 bg-transparent"
                                            style="outline: none; min-width: 150px;"
                                            placeholder="Masukkan satuan baru...">
                                    </div>

                                    
                                    <div class="small text-muted mt-2">
                                        <i class="fas fa-info-circle me-1"></i> Nama satuan baru <strong>"Enter"</strong>, Klik tanda silang <strong>(x)</strong> untuk menghapus.
                                    </div>
                                    <div v-if="form.errors.custom_units" class="text-danger small mt-1">{{
                                        form.errors.custom_units }}</div>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-top-0 p-4 text-end">
                                <button type="submit"
                                    class="btn btn-success px-4 py-2 fw-bold rounded-pill shadow-sm d-inline-flex align-items-center gap-2"
                                    :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm"></span>
                                    <vue-feather v-else type="check" size="18"></vue-feather>
                                    {{ form.processing ? 'Menyimpan...' : 'Simpan Pengaturan' }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Edukasi & Panduan Pengaturan Inventori -->
            <div class="row mt-4 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: linear-gradient(to bottom, #059669 0%, #10b981 100px, rgba(16, 185, 129, 0.12) 150px, rgba(16, 185, 129, 0.03) 100%);">
                        <div class="card-header bg-transparent border-0 p-4 d-flex justify-content-between align-items-center" 
                             data-bs-toggle="collapse" data-bs-target="#guideCollapseSettings" aria-expanded="false" aria-controls="guideCollapseSettings" style="cursor: pointer;">
                            <div class="d-flex align-items-center text-start">
                                <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px; flex-shrink: 0;">
                                    <vue-feather type="sliders" size="24" class="text-dark" style="stroke-width: 2.5px;"></vue-feather>
                                </div>
                                <div class="d-flex flex-column align-items-start justify-content-center">
                                    <span class="badge rounded-1 fw-bold mb-1" style="background-color: rgba(255, 193, 7, 0.2); color: #ffc107; font-size: 10px; letter-spacing: 0.5px; padding: 4px 8px;">EDUKASI & PANDUAN</span>
                                    <h5 class="fw-bolder text-warning mb-1" style="font-size: 18px; letter-spacing: -0.3px;">
                                        <span class="d-none d-md-inline">Pengaturan Inventori Help Center</span>
                                        <span class="d-md-none">Pengaturan</span>
                                    </h5>
                                    <p class="text-white-50 small mb-0 d-none d-md-block" style="font-size: 13px;">Pelajari cara sistem membuatkan nomor seri otomatis dan mengatur standar satuan ukur barang Anda.</p>
                                </div>
                            </div>
                            <vue-feather type="chevron-down" size="20" class="text-white-50 ms-3 flex-shrink-0"></vue-feather>
                        </div>
                        <div class="collapse" id="guideCollapseSettings">
                            <div class="card-body p-4 pt-5">
                                <div class="mb-4">
                                    <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                        <vue-feather type="hash" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                        1. Apa itu SKU (Stock Keeping Unit)?
                                    </h6>
                                    <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                        SKU ibarat <strong class="text-danger fw-bold">"KTP" atau "Plat Nomor" unik</strong> untuk setiap barang di gudang Anda. Sama seperti plat kendaraan, <span class="text-danger fw-bold">tidak boleh ada dua barang berbeda yang memiliki SKU sama</span> agar sistem (dan karyawan Anda) tidak bingung saat mengecek stok, melakukan opname, atau mencatat penjualan.
                                    </p>
                                </div>
                                
                                <div class="mb-4">
                                    <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                        <vue-feather type="cpu" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                        2. Menghemat Waktu dengan Auto-Generate SKU
                                    </h6>
                                    <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                        Daripada capek memikirkan dan mengetik nomor SKU satu per satu secara manual, biarkan sistem yang bekerja! Anda bisa memilih metode <span class="badge bg-primary-light text-primary px-1 py-0 fw-bold">"Otomatis"</span>.<br>
                                        Contoh: Jika Anda memilih "Otomatis: Custom Prefix + Nomor Urut" dan mengetik kata "TOKO-", maka setiap kali Anda menambah produk baru, sistem akan langsung membuatkannya KTP seperti <strong class="text-success bg-success-subtle px-1 rounded">TOKO-0001</strong>, <strong class="text-success bg-success-subtle px-1 rounded">TOKO-0002</strong>, dst.<br>
                                        <em class="text-warning fw-bold"><vue-feather type="info" size="12" class="me-1"></vue-feather> Tips: Selalu lihat area <strong class="text-info">Live Preview Format</strong> di kotak sebelah kanan untuk melihat simulasi hasil jadinya!</em>
                                    </p>
                                </div>

                                <div>
                                    <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                        <vue-feather type="tag" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                        3. Merapikan Opsi Satuan Produk
                                    </h6>
                                    <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                        Bagian ini untuk mendaftarkan pilihan satuan ukuran (seperti <strong class="text-info">pcs, lusin, kg, gram, box</strong>). Tujuannya agar saat karyawan Anda mendaftar barang baru, mereka tinggal pilih dari daftar ini. Kalau tidak dibatasi, nanti ada yang mengetik "PCS", "Pcs", atau "pieces", yang akan membuat <span class="text-danger fw-bold">pencatatan berantakan</span>.<br>
                                        Ketik nama satuan baru di kotak, lalu tekan tombol <strong class="text-primary">Enter</strong> di keyboard Anda untuk menambahkannya.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import InventoryTabs from './Components/InventoryTabs.vue';
import VueFeather from 'vue-feather';
import CustomDropdown from './Components/CustomDropdown.vue';
import { ref, computed } from 'vue';
import Swal from 'sweetalert2';

const tagInputRef = ref(null);
const tagInput = ref('');
const unitsList = computed({
    get() {
        return form.custom_units ? form.custom_units.split(',').map(s => s.trim()).filter(s => s) : [];
    },
    set(val) {
        form.custom_units = val.join(', ');
    }
});

const focusTagInput = () => {
    if (tagInputRef.value) {
        tagInputRef.value.focus();
    }
};

const handleKeydown = (e) => {
    if (e.key === 'Enter' || e.key === ',') {
        e.preventDefault();
        addTag();
    }
};

const addTag = () => {
    const val = tagInput.value.trim().replace(/,/g, '');
    if (val) {
        const isDuplicate = unitsList.value.some(unit => unit.toLowerCase() === val.toLowerCase());
        if (!isDuplicate) {
            unitsList.value = [...unitsList.value, val];
        }
    }
    tagInput.value = '';
};

const removeTag = (index) => {
    const unitName = unitsList.value[index];
    Swal.fire({
        title: 'Hapus Satuan?',
        html: `Apakah Anda yakin ingin menghapus opsi satuan <strong>"${unitName}"</strong>?<br><br><span class="text-muted small">Catatan: Produk yang sudah terlanjur menggunakan satuan ini akan tetap aman (tidak ikut terhapus).</span>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: '<i class="fas fa-trash me-1"></i> Ya, Hapus!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            const current = [...unitsList.value];
            current.splice(index, 1);
            unitsList.value = current;
        }
    });
};

const props = defineProps({
    skuGenerationType: String,
    skuCustomPrefix: String,
    customUnits: String
});

const page = usePage();

const __ = (key) => {
    const translations = page.props.translations || {};
    return translations[key] || key;
};

const form = useForm({
    sku_generation_type: props.skuGenerationType || 'manual',
    sku_custom_prefix: props.skuCustomPrefix || '',
    custom_units: props.customUnits || 'pcs,kg,gram,liter,ml,box,pack,lusin,kodi'
});


const skuOptions = [
    { value: 'manual', label: 'Manual (Input sendiri saat tambah produk)' },
    { value: 'auto_cat_name', label: 'Otomatis: Singkatan Kategori + Singkatan Nama Produk' },
    { value: 'auto_cat_date', label: 'Otomatis: Singkatan Kategori + Tanggal Hari Ini' },
    { value: 'auto_random', label: 'Otomatis: Prefix PRD + Angka Acak Unik' },
    { value: 'auto_prefix_increment', label: 'Otomatis: Custom Prefix + Nomor Urut' }
];

const skuPreview = computed(() => {
    const type = form.sku_generation_type;
    const catName = 'KOS';
    const prodName = 'PRD';
    const date = new Date();
    const ymd = date.getFullYear().toString().substr(-2) +
        String(date.getMonth() + 1).padStart(2, '0') +
        String(date.getDate()).padStart(2, '0');

    if (type === 'manual') return 'Contoh: Kosmetik-001 (Anda mengetik sendiri)';
    if (type === 'auto_cat_name') return `Contoh: ${catName}-${prodName}-123`;
    if (type === 'auto_cat_date') return `Contoh: ${catName}-${ymd}-45`;
    if (type === 'auto_random') return 'Contoh: PRD-A1B2C';
    if (type === 'auto_prefix_increment') {
        const prefix = form.sku_custom_prefix || 'INV-';
        return `Contoh: ${prefix}0001, ${prefix}0002`;
    }
    return '';
});

const submitSettings = () => {
    form.post('/inventory/settings', {
        preserveScroll: true,
        onSuccess: () => {
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Pengaturan inventori berhasil disimpan.', timer: 2000, showConfirmButton: false });
        }
    });
};
</script>

<style scoped>
.inventory-container {
    max-width: 1400px;
    margin: 0 auto;
}

.form-select:focus {
    box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
}
@media (max-width: 767px) {
    .page-title { font-size: 1.15rem !important; }
    .card .fs-5 { font-size: 1.1rem !important; }
    .card h5.fw-bold, .card .h5.fw-bold { font-size: 1.05rem !important; }
    .card p.small, .card .small.text-muted, p.small, .text-muted.small { font-size: 0.75rem !important; line-height: 1.4 !important; }
    .card h6.fw-semibold { font-size: 0.7rem !important; }
    .badge { font-size: 0.65rem !important; padding: 0.25rem 0.5rem !important; }
    .small { font-size: 0.75rem !important; }
    td, th { font-size: 0.8rem !important; }
    .btn { font-size: 0.8rem !important; }
    .btn-sm { font-size: 0.7rem !important; padding: 0.25rem 0.5rem !important; }
    .form-label { font-size: 0.8rem !important; }
    .form-control, .form-select { font-size: 0.85rem !important; }
    h5, .h5 { font-size: 1.05rem !important; }
    h6, .h6 { font-size: 0.9rem !important; }
}
</style>
