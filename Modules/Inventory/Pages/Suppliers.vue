<script setup>
import InventoryTabs from './Components/InventoryTabs.vue';
import CustomDropdown from './Components/CustomDropdown.vue';
import { Head, Link, useForm, router } from "@inertiajs/vue3";
import MainLayout from '@/Layouts/MainLayout.vue';
import VueFeather from 'vue-feather';
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import axios from 'axios';

const __ = (key) => {
    const page = usePage();
    const translations = page.props.translations || {};
    return translations[key] || key;
};

const props = defineProps({
    suppliers: Array
});

const search = ref('');
const perPage = ref(15);
const currentPage = ref(1);
const perPageOptions = [15, 50, 100, 500];
const isPerPageDropdownOpen = ref(false);

// Close dropdown on click outside
if (typeof window !== 'undefined') {
    window.addEventListener('click', (e) => {
        if (!e.target.closest('.custom-per-page-dropdown')) {
            isPerPageDropdownOpen.value = false;
        }
    });
}

const filteredSuppliers = computed(() => {
    let result = props.suppliers || [];
    if (search.value) {
        const q = search.value.toLowerCase();
        result = result.filter(item => 
            (item.name && item.name.toLowerCase().includes(q)) || 
            (item.contact_person && item.contact_person.toLowerCase().includes(q)) ||
            (item.email && item.email.toLowerCase().includes(q))
        );
    }
    return result;
});

const totalPages = computed(() => Math.ceil(filteredSuppliers.value.length / perPage.value));

const paginatedSuppliers = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;
    return filteredSuppliers.value.slice(start, start + perPage.value);
});

const goToPage = (page) => {
    if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page;
    }
};

const formatPhone = (e) => {
    supplierForm.phone = e.target.value.replace(/[^0-9]/g, '');
};

const formatNPWP = (e) => {
    let val = e.target.value.replace(/[^0-9]/g, '');
    let formatted = '';
    if (val.length > 0) formatted += val.substring(0, 2);
    if (val.length > 2) formatted += '.' + val.substring(2, 5);
    if (val.length > 5) formatted += '.' + val.substring(5, 8);
    if (val.length > 8) formatted += '.' + val.substring(8, 9);
    if (val.length > 9) formatted += '-' + val.substring(9, 12);
    if (val.length > 12) formatted += '.' + val.substring(12, 15);
    supplierForm.tax_id = formatted;
};

// Region State
const activeTab = ref('basic'); // basic, region, finance, operational

const provinces = ref([]);
const cities = ref([]);
const districts = ref([]);

const provinceOptions = computed(() => provinces.value.map(p => ({ label: p.name, value: p.id })));
const cityOptions = computed(() => cities.value.map(c => ({ label: c.name, value: c.id })));
const districtOptions = computed(() => districts.value.map(d => ({ label: d.name, value: d.id })));

const salutationOptions = ['Pak', 'Bu', 'Mas', 'Mbak'].map(s => ({ label: s, value: s }));
const bankOptions = ['BCA', 'BRI', 'BNI', 'Mandiri'].map(b => ({ label: b, value: b }));
const paymentOptions = ['Cash', 'Tempo', 'Konsinyasi'].map(p => ({ label: p, value: p }));


const fetchProvinces = async () => {
    if (provinces.value.length === 0) {
        try {
            const res = await axios.get('/api/v1/regions/provinces');
            if (res.data && res.data.status === 'success') {
                provinces.value = res.data.data;
            }
        } catch (e) {
            console.error(e);
        }
    }
};

const fetchCities = async (provinceId, reset = true) => {
    if (reset) {
        cities.value = [];
        districts.value = [];
        supplierForm.city_id = '';
        supplierForm.district_id = '';
    }
    if (!provinceId) return;
    try {
        const res = await axios.get(`/api/v1/regions/cities/${provinceId}`);
        if (res.data && res.data.status === 'success') {
            cities.value = res.data.data;
        }
    } catch (e) {}
};

const fetchDistricts = async (cityId, reset = true) => {
    if (reset) {
        districts.value = [];
        supplierForm.district_id = '';
    }
    if (!cityId) return;
    try {
        const res = await axios.get(`/api/v1/regions/districts/${cityId}`);
        if (res.data && res.data.status === 'success') {
            districts.value = res.data.data;
        }
    } catch (e) {}
};

// Supplier CRUD Logic
const isSupplierModalOpen = ref(false);
const showSupplierGuide = ref(false);
const supplierForm = useForm({
    id: null,
    code: '',
    name: '',
    contact_person: '',
    phone: '',
    email: '',
    address: '',
    status: true,
    pic_phone: '',
    salutation: '',
    nickname: '',
    payment_type: '',
    term_days: '',
    bank_name: '',
    bank_account: '',
    bank_account_name: '',
    tax_id: '',
    supplier_category: '',
    lead_time_days: '',
    notes: '',
    document_file: '',
    province_id: '',
    city_id: '',
    district_id: ''
});

const openAddSupplier = () => {
    supplierForm.reset();
    activeTab.value = 'basic';
    fetchProvinces();
    isSupplierModalOpen.value = true;
};

const openEditSupplier = (supplier) => {
    supplierForm.id = supplier.id;
    supplierForm.code = supplier.code || '';
    supplierForm.name = supplier.name;
    supplierForm.contact_person = supplier.contact_person || '';
    supplierForm.phone = supplier.phone || '';
    supplierForm.email = supplier.email || '';
    supplierForm.address = supplier.address || '';
    supplierForm.status = supplier.status !== 0 && supplier.status !== false;
    supplierForm.pic_phone = supplier.pic_phone || '';
    supplierForm.salutation = supplier.salutation || '';
    supplierForm.nickname = supplier.nickname || '';
    supplierForm.payment_type = supplier.payment_type || '';
    supplierForm.term_days = supplier.term_days || '';
    supplierForm.bank_name = supplier.bank_name || '';
    supplierForm.bank_account = supplier.bank_account || '';
    supplierForm.bank_account_name = supplier.bank_account_name || '';
    supplierForm.tax_id = supplier.tax_id || '';
    supplierForm.supplier_category = supplier.supplier_category || '';
    supplierForm.lead_time_days = supplier.lead_time_days || '';
    supplierForm.notes = supplier.notes || '';
    
    // Region Logic
    fetchProvinces();
    supplierForm.province_id = supplier.province_id || '';
    if (supplierForm.province_id) {
        fetchCities(supplierForm.province_id, false);
    }
    supplierForm.city_id = supplier.city_id || '';
    if (supplierForm.city_id) {
        fetchDistricts(supplierForm.city_id, false);
    }
    supplierForm.district_id = supplier.district_id || '';

    activeTab.value = 'basic';
    isSupplierModalOpen.value = true;
};

const saveSupplier = () => {
    if (supplierForm.id) {
        supplierForm.put(`/inventory/suppliers/${supplierForm.id}`, {
            onSuccess: () => isSupplierModalOpen.value = false
        });
    } else {
        supplierForm.post('/inventory/suppliers', {
            onSuccess: () => isSupplierModalOpen.value = false
        });
    }
};

const deleteSupplier = (id) => {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: __('Hapus Supplier?'),
            text: __('Data supplier yang dihapus tidak dapat dikembalikan.'),
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: __('Hapus'),
            confirmButtonColor: '#d33'
        }).then((result) => {
            if (result.isConfirmed) {
                router.delete(`/inventory/suppliers/${id}`);
            }
        });
    }
};

// Export/Import
const exportExcel = () => {
    window.location.href = '/inventory/suppliers/export';
};

const downloadTemplate = () => {
    window.location.href = '/inventory/suppliers/template';
};

const isUploadModalOpen = ref(false);
const showUploadSupplierGuide = ref(false);
const fileInput = ref(null);

const openUploadModal = () => {
    isUploadModalOpen.value = true;
};

const closeUploadModal = () => {
    isUploadModalOpen.value = false;
    if (fileInput.value) fileInput.value.value = '';
};

const handleImportExcel = (e) => {
    const file = e.target.files[0];
    if (!file) return;
    
    const formData = new FormData();
    formData.append('file', file);
    
    closeUploadModal();
    
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: __('Mengunggah...'),
            text: __('Mohon tunggu, sedang memproses file Excel Anda.'),
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }
    
    axios.post('/inventory/suppliers/import', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
    }).then(res => {
        if (typeof Swal !== 'undefined') Swal.fire('Berhasil!', 'Data supplier berhasil diunggah.', 'success');
        router.reload({ preserveScroll: true });
    }).catch(err => {
        if (typeof Swal !== 'undefined') Swal.fire('Error', 'Gagal mengunggah file Excel.', 'error');
    });
};
</script>

<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper">
        <div class="content container-fluid">
        <Head :title="__('Daftar Supplier Inventori')" />
            <!-- Horizontal Tabs -->
            <InventoryTabs />


        <div class="page-header mb-4">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title fw-bold text-dark">{{ __('Daftar Supplier') }}</h3>
                    <ul class="breadcrumb border-0 p-0 m-0 bg-transparent d-none d-md-flex">
                        <li class="breadcrumb-item"><a href="/dashboard" class="text-muted">{{ __('Dashboard') }}</a></li>
                        <li class="breadcrumb-item"><a href="/inventory" class="text-muted">{{ __('Inventori') }}</a></li>
                        <li class="breadcrumb-item active text-inv-primary">{{ __('Supplier') }}</li>
                    </ul>
                </div>
                <div class="col-12 col-xl-auto mt-3 mt-xl-0">
                    <div class="d-flex flex-nowrap justify-content-between justify-content-xl-end gap-2 w-100">
                        <button @click="openUploadModal" class="btn btn-light rounded-pill px-2 px-md-4 shadow-sm d-flex align-items-center justify-content-center flex-fill transition-all hover-translate-y fw-bold border text-success">
                            <vue-feather type="upload" size="16" class="me-1 me-md-2"></vue-feather>
                            <span class="small" style="font-size: 13px;">{{ __('Upload') }}</span>
                        </button>
                        <button @click="exportExcel" class="btn btn-light rounded-pill px-2 px-md-4 shadow-sm d-flex align-items-center justify-content-center flex-fill transition-all hover-translate-y fw-bold border text-success">
                            <vue-feather type="download" size="16" class="me-1 me-md-2"></vue-feather>
                            <span class="small" style="font-size: 13px;">{{ __('Download') }}</span>
                        </button>
                        <button @click="openAddSupplier" class="btn rounded-pill px-2 px-md-4 shadow-sm d-flex align-items-center justify-content-center flex-fill transition-all hover-translate-y text-white fw-bold border-0" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                            <vue-feather type="plus" size="16" class="me-1 me-md-2 text-white"></vue-feather>
                            <span class="small d-none d-md-inline">{{ __('Tambah Supplier') }}</span>
                            <span class="small d-md-none" style="font-size: 13px;">{{ __('Tambah') }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                            <div class="row mb-4 align-items-center">
                                <div class="col-12 col-md-6 col-lg-5 mb-3 mb-md-0">
                                    <div class="input-group shadow-sm rounded-pill overflow-hidden">
                                        <span class="input-group-text bg-white border-end-0 pe-2">
                                            <vue-feather type="search" size="18" class="text-muted"></vue-feather>
                                        </span>
                                        <input type="text" class="form-control border-start-0 ps-1" :placeholder="__('Cari Nama / Kontak / Email...')" v-model="search">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-7 d-flex justify-content-md-end justify-content-between align-items-center gap-2">
                                    <div class="d-flex align-items-center gap-2 bg-white px-3 py-1.5 rounded-pill shadow-sm border">
                                        <span class="text-muted small fw-medium">{{ __('Tampil') }}</span>
                                        <div class="position-relative custom-per-page-dropdown">
                                            <button @click="isPerPageDropdownOpen = !isPerPageDropdownOpen" class="btn btn-sm btn-white border-0 fw-bold text-dark p-0 d-flex align-items-center gap-1 shadow-none" type="button">
                                                {{ perPage }} <vue-feather :type="isPerPageDropdownOpen ? 'chevron-up' : 'chevron-down'" size="14"></vue-feather>
                                            </button>
                                            <ul v-if="isPerPageDropdownOpen" class="dropdown-menu show position-absolute border-0 shadow rounded-3 p-2 m-0 text-center" style="min-width: 80px; top: 110%; left: 50%; transform: translateX(-50%); z-index: 1050;">
                                                <li v-for="option in perPageOptions" :key="option" class="mb-1 last-0" style="list-style: none;">
                                                    <div class="fw-bold small rounded-2 px-2 py-1 cursor-pointer transition-all" 
                                                       :class="{'bg-success text-white shadow-sm': perPage === option, 'text-secondary hover-bg-light': perPage !== option}" 
                                                       @click="perPage = option; currentPage = 1; isPerPageDropdownOpen = false;">
                                                        {{ option }}
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <span class="text-muted small fw-medium">{{ __('Baris') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive rounded-3 border">
                                <table class="table table-hover align-middle mb-0">
                                    <thead style="border-bottom: 2px solid #d1fae5;">
                                        <tr style="--bs-table-bg: #ecfdf5; background-color: #ecfdf5;">
                                            <th class="ps-4 text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Nama Supplier') }}</th>
                                            <th class="text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Kontak Person') }}</th>
                                            <th class="text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Telepon') }}</th>
                                            <th class="text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Email') }}</th>
                                            <th class="text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Status') }}</th>
                                            <th class="text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Alamat') }}</th>
                                            <th class="pe-4 text-uppercase small fw-bold py-3 text-end" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Aksi') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="paginatedSuppliers && paginatedSuppliers.length > 0">
                                            <tr v-for="supplier in paginatedSuppliers" :key="supplier.id" class="transition-all border-bottom border-light-subtle">
                                                <td class="ps-4 py-3">
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background-color: #d1fae5;">
                                                            <vue-feather type="truck" size="20" style="color: #059669; stroke: #059669;"></vue-feather>
                                                        </div>
                                                        <div>
                                                            <h6 class="fw-bold text-dark mb-0">{{ supplier.name }}</h6>
                                                            <div class="text-muted small mt-1" v-if="supplier.code"><vue-feather type="hash" size="10" class="me-1"></vue-feather>{{ supplier.code }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-dark">{{ supplier.contact_person || '-' }}</td>
                                                <td class="text-dark">
                                                    <a v-if="supplier.phone" :href="'https://wa.me/' + String(supplier.phone).replace(/[^0-9]/g, '')" target="_blank" class="text-decoration-none d-flex align-items-center gap-1 text-dark hover-text-primary transition-all">
                                                        <vue-feather type="phone" size="14" class="text-success"></vue-feather> {{ supplier.phone }}
                                                    </a>
                                                    <span v-else>-</span>
                                                </td>
                                                <td class="text-dark">
                                                    <a v-if="supplier.email" :href="'mailto:' + supplier.email" class="text-decoration-none d-flex align-items-center gap-1 text-dark hover-text-primary transition-all">
                                                        <vue-feather type="mail" size="14" class="text-primary"></vue-feather> {{ supplier.email }}
                                                    </a>
                                                    <span v-else>-</span>
                                                </td>
                                                <td>
                                                    <span v-if="supplier.status !== 0 && supplier.status !== false" class="badge bg-success-subtle text-success px-3 py-1 rounded-pill small fw-bold">{{ __('Aktif') }}</span>
                                                    <span v-else class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill small fw-bold">{{ __('Non-aktif') }}</span>
                                                </td>
                                                <td class="text-muted small">{{ supplier.address || '-' }}</td>
                                                <td class="pe-4 text-end">
                                                    <div class="d-flex justify-content-end gap-2">
                                                        <button @click="openEditSupplier(supplier)" class="btn btn-icon btn-light rounded-circle p-2 border" :title="__('Edit')">
                                                            <vue-feather type="edit-2" size="14" class="text-muted"></vue-feather>
                                                        </button>
                                                        <button @click="deleteSupplier(supplier.id)" class="btn btn-icon btn-light rounded-circle p-2 border text-danger" :title="__('Hapus')">
                                                            <vue-feather type="trash-2" size="14"></vue-feather>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr v-else>
                                            <td colspan="7" class="text-center py-5 text-muted border-0">
                                                <div class="opacity-25 mb-3">
                                                    <vue-feather type="inbox" size="48"></vue-feather>
                                                </div>
                                                <p class="mb-0 small">{{ __('Belum ada supplier terdaftar atau ditemukan.') }}</p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="card-footer bg-white border-0 py-3 mt-3 rounded-bottom-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="small text-muted fw-medium">
                                        {{ __('Menampilkan') }} <span class="fw-bold text-dark">{{ filteredSuppliers.length > 0 ? ((currentPage - 1) * perPage) + 1 : 0 }}</span>
                                        {{ __('sampai') }} <span class="fw-bold text-dark">{{ Math.min(currentPage * perPage, filteredSuppliers.length) }}</span>
                                        {{ __('dari') }} <span class="fw-bold text-dark">{{ filteredSuppliers.length }}</span> {{ __('data') }}
                                    </div>
                                    <nav v-if="totalPages > 1" aria-label="Page navigation">
                                        <ul class="pagination pagination-sm mb-0 gap-1">
                                            <li class="page-item" :class="{ disabled: currentPage === 1 }">
                                                <button class="page-link rounded-circle d-flex align-items-center justify-content-center shadow-sm border-0" 
                                                    style="width: 32px; height: 32px;"
                                                    @click="goToPage(currentPage - 1)" 
                                                    :disabled="currentPage === 1">
                                                    <vue-feather type="chevron-left" size="14"></vue-feather>
                                                </button>
                                            </li>
                                            
                                            <li v-for="page in totalPages" :key="page" class="page-item" :class="{ active: currentPage === page }">
                                                <button class="page-link rounded-circle d-flex align-items-center justify-content-center shadow-sm border-0 fw-bold" 
                                                    style="width: 32px; height: 32px;"
                                                    @click="goToPage(page)">
                                                    {{ page }}
                                                </button>
                                            </li>
                                            
                                            <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                                                <button class="page-link rounded-circle d-flex align-items-center justify-content-center shadow-sm border-0" 
                                                    style="width: 32px; height: 32px;"
                                                    @click="goToPage(currentPage + 1)" 
                                                    :disabled="currentPage === totalPages">
                                                    <vue-feather type="chevron-right" size="14"></vue-feather>
                                                </button>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
            </div>
        </div>

        <!-- Edukasi & Panduan Manajemen Supplier -->
        <div class="row mt-4 mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: linear-gradient(to bottom, #059669 0%, #10b981 100px, rgba(16, 185, 129, 0.12) 150px, rgba(16, 185, 129, 0.03) 100%);">
                    <div class="card-header bg-transparent border-0 p-4 d-flex justify-content-between align-items-center" 
                         data-bs-toggle="collapse" data-bs-target="#guideCollapseSupplier" aria-expanded="false" aria-controls="guideCollapseSupplier" style="cursor: pointer;">
                        <div class="d-flex align-items-center text-start">
                            <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px; flex-shrink: 0;">
                                <vue-feather type="truck" size="24" class="text-dark" style="stroke-width: 2.5px;"></vue-feather>
                            </div>
                            <div class="d-flex flex-column align-items-start justify-content-center">
                                <span class="badge rounded-1 fw-bold mb-1" style="background-color: rgba(255, 193, 7, 0.2); color: #ffc107; font-size: 10px; letter-spacing: 0.5px; padding: 4px 8px;">EDUKASI & PANDUAN</span>
                                <h5 class="fw-bolder text-warning mb-1" style="font-size: 18px; letter-spacing: -0.3px;">
                                    <span class="d-none d-md-inline">Manajemen Supplier Help Center</span>
                                    <span class="d-md-none">Supplier</span>
                                </h5>
                                <p class="text-white-50 small mb-0 d-none d-md-block" style="font-size: 13px;">Pelajari cara mengelola buku alamat pemasok / mitra tempat Anda kulakan barang dagangan.</p>
                            </div>
                        </div>
                        <vue-feather type="chevron-down" size="20" class="text-white-50 ms-3 flex-shrink-0"></vue-feather>
                    </div>
                    <div class="collapse" id="guideCollapseSupplier">
                        <div class="card-body p-4 pt-5">
                            <div class="mb-4">
                                <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                    <vue-feather type="users" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                    1. Apa itu Supplier?
                                </h6>
                                <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                    Supplier adalah mitra, pabrik, atau orang tempat Anda <strong class="text-primary">membeli (kulakan) stok barang dagangan</strong> Anda. Mencatat kontak mereka secara lengkap di sistem ini akan <span class="text-success fw-bold">memudahkan Anda</span> saat stok habis dan harus segera memesan ulang, tanpa perlu repot mencari-cari nomor telepon mereka lagi.
                                </p>
                            </div>
                            
                            <div class="mb-4">
                                <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                    <vue-feather type="settings" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                    2. Tombol Aksi (Kanan Atas)
                                </h6>
                                <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                    <strong class="text-success">+ Tambah Supplier:</strong> Klik tombol hijau ini jika Anda memiliki kenalan pemasok baru. Anda bisa menyimpan nama perusahaan, nomor WhatsApp, email, hingga alamat lengkapnya.<br>
                                    <strong class="text-info">Upload &amp; Download:</strong> Sangat berguna jika Anda punya data puluhan supplier di Excel. Anda bisa meng-upload file tersebut agar masuk ke sistem secara instan, <span class="text-warning fw-bold">tanpa harus mengetik satu-satu secara manual</span>.
                                </p>
                            </div>

                            <div>
                                <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                    <vue-feather type="book-open" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                    3. Membaca Daftar Supplier
                                </h6>
                                <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                    <strong class="text-indigo">Status (Aktif vs Non-aktif):</strong> <span class="badge bg-success-subtle text-success fw-bold small">Aktif</span> berarti mitra ini masih sering memasok barang ke toko Anda. Sedangkan <span class="badge bg-danger-subtle text-danger fw-bold small">Non-aktif</span> bisa Anda gunakan jika pemasok tersebut sudah tutup atau Anda tidak pernah kulakan lagi di sana.<br>
                                    <strong class="text-primary">Kolom Aksi:</strong> Terdapat logo <strong class="text-warning">Pensil</strong> untuk mengedit (misalnya kalau nomor WA supplier ganti), dan logo <strong class="text-danger">Tong Sampah</strong> merah untuk menghapus nama supplier tersebut <span class="text-danger fw-bold">selamanya</span> dari catatan Anda.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Supplier CRUD Modal -->
        <div v-if="isSupplierModalOpen" class="modal-backdrop-custom d-flex align-items-center justify-content-center z-index-modal">
            <div class="modal-dialog-custom modal-wrapper-transition zoom-in-animation" style="max-width: 800px; width: 100%;" :class="{'modal-wrapper-shifted': showSupplierGuide}">
                
                <!-- Panduan Panel -->
                <div class="kpi-info-panel border-success" :class="{'show-info': showSupplierGuide}">
                    <div class="p-4 h-100 overflow-auto hide-scrollbar">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-success mb-0 d-flex align-items-center"><vue-feather type="info" size="16" class="me-2"></vue-feather>{{ __('Panduan Form') }}</h6>
                            <button type="button" @click="showSupplierGuide = false" class="btn-close" style="font-size: 10px;"></button>
                        </div>
                        
                        <div class="mb-3 p-2 rounded shadow-sm bg-white" style="border-left:3px solid #10b981;">
                            <strong class="d-block small text-slate-800 d-flex align-items-center mb-1"><vue-feather type="truck" size="12" class="text-success me-1"></vue-feather> {{ __('1. Info Dasar & Alamat') }}</strong>
                            <div class="text-muted" style="font-size: 11px; line-height: 1.5;">
                                <ul class="ps-3 mb-0" style="list-style-type: disc;">
                                    <li class="mb-1"><strong>Sapaan:</strong> Anda bisa memilih (Pak, Bu) atau langsung <em>mengetik sapaan baru</em> (contoh: Ko, Cik, Bang) di kotak pencarian jika tidak ada di pilihan.</li>
                                    <li class="mb-1"><strong>Panggilan:</strong> Nama akrab sehari-hari agar lebih santai (contoh: Budi).</li>
                                    <li class="mb-1"><strong>PIC (Person In Charge):</strong> Nama asli/resmi karyawan atau sales dari pihak supplier yang mengurus pesanan Anda.</li>
                                    <li class="mb-1"><strong>Kategori:</strong> Kelompok jenis barang dagangan mereka (contoh: Sembako, Elektronik, Sayuran Segar).</li>
                                    <li><strong>Supplier Aktif (Tombol Geser):</strong> Jika dimatikan (abu-abu), nama supplier ini akan <em>disembunyikan</em> dan tidak bisa dipilih saat Anda mencatat barang masuk di halaman Transaksi.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="mb-3 p-2 rounded shadow-sm bg-white" style="border-left:3px solid #f59e0b;">
                            <strong class="d-block small text-slate-800 d-flex align-items-center mb-1"><vue-feather type="dollar-sign" size="12" class="text-warning me-1"></vue-feather> {{ __('2. Tab Keuangan') }}</strong>
                            <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block;">Catat <strong>nomor rekening</strong> supplier di sini. Sangat membantu agar Anda tidak perlu repot menanyakan nomor rekening lagi saat waktunya melunasi tagihan.</span>
                        </div>
                        <div class="mb-2 p-2 rounded shadow-sm bg-white" style="border-left:3px solid #3b82f6;">
                            <strong class="d-block small text-slate-800 d-flex align-items-center mb-1"><vue-feather type="clock" size="12" class="text-primary me-1"></vue-feather> {{ __('3. Tab Operasional') }}</strong>
                            <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block;">Penting untuk mengetahui <strong>Waktu Pengiriman (Lead Time)</strong> sejak dipesan hingga barang sampai, agar stok Anda tidak keburu kosong. Catat juga batas hari <strong>Jatuh Tempo</strong> bayarnya.</span>
                        </div>
                    </div>
                </div>

                <div class="modal-content-custom bg-white overflow-hidden shadow-lg border-0 rounded-4 border-top border-4 border-success position-relative" style="z-index: 10;">
                    <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-success mb-0 d-flex align-items-center">
                            <vue-feather type="truck" size="20" class="me-2"></vue-feather>
                            {{ supplierForm.id ? __('Edit Supplier') : __('Tambah Supplier') }}
                        </h5>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" @click="showSupplierGuide = !showSupplierGuide" class="btn btn-sm btn-outline-success rounded-circle d-flex align-items-center justify-content-center p-0" style="width: 28px; height: 28px;" title="Panduan Form">
                                <vue-feather type="help-circle" size="14"></vue-feather>
                            </button>
                            <button @click="isSupplierModalOpen = false" class="btn btn-success-subtle rounded-circle p-2 text-success d-flex align-items-center justify-content-center"><vue-feather type="x" size="16"></vue-feather></button>
                        </div>
                    </div>
                    
                    <!-- Tabs Header -->
                    <div class="px-4 mt-3 border-bottom">
                        <ul class="nav nav-tabs border-0 gap-3" style="margin-bottom: -1px;">
                            <li class="nav-item">
                                <a class="nav-link border-0 fw-bold pb-3 px-1 cursor-pointer" :class="{'active text-success border-bottom border-3 border-success': activeTab === 'basic', 'text-muted hover-text-dark': activeTab !== 'basic'}" @click="activeTab = 'basic'">{{ __('Info Dasar & Alamat') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link border-0 fw-bold pb-3 px-1 cursor-pointer" :class="{'active text-success border-bottom border-3 border-success': activeTab === 'finance', 'text-muted hover-text-dark': activeTab !== 'finance'}" @click="activeTab = 'finance'">{{ __('Keuangan') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link border-0 fw-bold pb-3 px-1 cursor-pointer" :class="{'active text-success border-bottom border-3 border-success': activeTab === 'operational', 'text-muted hover-text-dark': activeTab !== 'operational'}" @click="activeTab = 'operational'">{{ __('Operasional') }}</a>
                            </li>
                        </ul>
                    </div>

                    <div class="modal-body p-4 invisible-scrollbar" style="max-height: 60vh; overflow-y: auto;">
                        <div class="row g-3">
                            <!-- Tab: Basic -->
                            <!-- Tab: Basic -->
                            <template v-if="activeTab === 'basic'">
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('Kode Supplier') }}</label>
                                    <input v-model="supplierForm.code" type="text" class="form-control rounded-3" placeholder="Otomatis jika kosong">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('Nama Perusahaan / Bisnis') }} *</label>
                                    <input v-model="supplierForm.name" type="text" class="form-control rounded-3" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('Nomor Perusahaan') }}</label>
                                    <input v-model="supplierForm.phone" type="text" @input="formatPhone" class="form-control rounded-3" placeholder="Contoh: 081234567890">
                                </div>
                                <div class="col-md-12">
                                    <hr class="text-light-subtle my-2">
                                    <h6 class="fw-bold mb-3 mt-2 text-dark">{{ __('Detail PIC / Kontak Person') }}</h6>
                                </div>
                                <div class="col-4 col-md-2">
                                    <label class="form-label small fw-bold text-success-emphasis text-truncate w-100">{{ __('Sapaan (Bpk/Ibu)') }}</label>
                                    <CustomDropdown v-model="supplierForm.salutation" :options="salutationOptions" :taggable="true" :placeholder="__('Pilih')" />
                                </div>
                                <div class="col-8 col-md-4">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('Panggilan') }}</label>
                                    <input v-model="supplierForm.nickname" type="text" class="form-control rounded-3">
                                </div>
                                <div class="col-6 col-md-6">
                                    <label class="form-label small fw-bold text-success-emphasis text-truncate w-100">{{ __('Nama Lengkap PIC') }}</label>
                                    <input v-model="supplierForm.contact_person" type="text" class="form-control rounded-3">
                                </div>
                                <div class="col-6 col-md-6">
                                    <label class="form-label small fw-bold text-success-emphasis text-truncate w-100">{{ __('Nomor HP/WA PIC') }}</label>
                                    <input v-model="supplierForm.pic_phone" type="text" @input="formatPhone" class="form-control rounded-3" placeholder="Contoh: 081234567890">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('Email PIC/Perusahaan') }}</label>
                                    <input v-model="supplierForm.email" type="email" class="form-control rounded-3">
                                </div>
                                <div class="col-md-12">
                                    <hr class="text-light-subtle my-2">
                                    <h6 class="fw-bold mb-3 mt-2 text-dark">{{ __('Lokasi & Alamat') }}</h6>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('Provinsi') }}</label>
                                    <CustomDropdown v-model="supplierForm.province_id" :options="provinceOptions" @change="fetchCities($event)" :placeholder="__('-- Pilih --')" :searchable="true" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('Kota / Kabupaten') }}</label>
                                    <CustomDropdown v-model="supplierForm.city_id" :options="cityOptions" @change="fetchDistricts($event)" :placeholder="__('-- Pilih --')" :searchable="true" />
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('Kecamatan') }}</label>
                                    <CustomDropdown v-model="supplierForm.district_id" :options="districtOptions" :placeholder="__('-- Pilih --')" :searchable="true" />
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('Alamat Lengkap / Jalan') }}</label>
                                    <textarea v-model="supplierForm.address" class="form-control rounded-3" rows="2" placeholder="Contoh: Jl. Sudirman No. 123, Gedung A Lantai 5"></textarea>
                                </div>
                            </template>

                            <!-- Tab: Finance -->
                            <template v-if="activeTab === 'finance'">
                                <div class="col-7 col-md-6">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('Tipe Pembayaran') }}</label>
                                    <CustomDropdown v-model="supplierForm.payment_type" :options="paymentOptions" :placeholder="__('-- Pilih Tipe --')" />
                                </div>
                                <div class="col-5 col-md-6" v-if="supplierForm.payment_type === 'Tempo'">
                                    <label class="form-label small fw-bold text-success-emphasis text-truncate w-100"><span class="d-none d-md-inline">{{ __('Durasi Tempo (Hari)') }}</span><span class="d-md-none">{{ __('Durasi') }}</span></label>
                                    <input v-model="supplierForm.term_days" type="number" class="form-control rounded-3" min="0">
                                </div>
                                <div class="col-md-12 mt-2">
                                    <hr class="text-light-subtle my-2">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('Nama Bank') }}</label>
                                    <CustomDropdown v-model="supplierForm.bank_name" :options="bankOptions" :taggable="true" :placeholder="__('Contoh: BCA / Mandiri')" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('Nomor Rekening') }}</label>
                                    <input v-model="supplierForm.bank_account" type="text" @input="formatPhone" class="form-control rounded-3">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('Atas Nama Rekening') }}</label>
                                    <input v-model="supplierForm.bank_account_name" type="text" class="form-control rounded-3">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('NPWP') }}</label>
                                    <input v-model="supplierForm.tax_id" type="text" @input="formatNPWP" class="form-control rounded-3" placeholder="12.345.678.9-012.000">
                                </div>
                            </template>

                            <!-- Tab: Operational -->
                            <template v-if="activeTab === 'operational'">
                                <div class="col-8 col-md-6">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('Kategori Supplier') }}</label>
                                    <input v-model="supplierForm.supplier_category" type="text" class="form-control rounded-3" placeholder="Contoh: Bahan Baku...">
                                </div>
                                <div class="col-4 col-md-6">
                                    <label class="form-label small fw-bold text-success-emphasis text-truncate w-100"><span class="d-none d-md-inline">{{ __('Lead Time (Estimasi Hari Kirim)') }}</span><span class="d-md-none">{{ __('Lead Time') }}</span></label>
                                    <input v-model="supplierForm.lead_time_days" type="number" class="form-control rounded-3" min="0">
                                </div>
                                <div class="col-12 mt-3">
                                    <label class="form-label small fw-bold text-success-emphasis">{{ __('Catatan Tambahan') }}</label>
                                    <textarea v-model="supplierForm.notes" class="form-control rounded-3" rows="3"></textarea>
                                </div>
                                <div class="col-12 mt-3">
                                    <div class="d-flex align-items-center bg-light p-3 rounded-3 border">
                                        <div class="form-check form-switch mb-0 d-flex align-items-center cursor-pointer px-0">
                                            <input class="form-check-input custom-switch-input m-0 cursor-pointer shadow-none" type="checkbox" role="switch" id="statusSwitch" v-model="supplierForm.status">
                                            <label class="form-check-label fw-bold text-dark ms-3 cursor-pointer mb-0 pt-1" for="statusSwitch">{{ supplierForm.status ? __('Supplier Aktif & Dapat Dipilih di Transaksi') : __('Supplier Non-aktif') }}</label>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 pb-4 px-4 d-flex justify-content-end">
                        <button @click="isSupplierModalOpen = false" class="btn btn-light rounded-pill px-4 fw-medium">{{ __('Batal') }}</button>
                        <button @click="saveSupplier" :disabled="supplierForm.processing || !supplierForm.name" class="btn rounded-pill px-4 fw-bold text-white border-0 shadow-sm" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                            {{ __('Simpan Data') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Excel Modal -->
        <div v-if="isUploadModalOpen" class="modal-backdrop-custom d-flex align-items-center justify-content-center z-index-modal" @click.self="closeUploadModal">
            <div class="modal-dialog-custom modal-wrapper-transition zoom-in-animation" style="max-width: 500px; width: 100%;" :class="{'modal-wrapper-shifted': showUploadSupplierGuide}">
                
                <!-- Panduan Panel -->
                <div class="kpi-info-panel border-success" :class="{'show-info': showUploadSupplierGuide}">
                    <div class="p-4 h-100 overflow-auto hide-scrollbar">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-success mb-0 d-flex align-items-center"><vue-feather type="info" size="16" class="me-2"></vue-feather>{{ __('Panduan Upload Excel') }}</h6>
                            <button type="button" @click="showUploadSupplierGuide = false" class="btn-close" style="font-size: 10px;"></button>
                        </div>
                        
                        <div class="mb-3 p-2 rounded shadow-sm bg-white" style="border-left:3px solid #dc3545;">
                            <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="star" size="12" class="text-danger me-1"></vue-feather> {{ __('Kolom Wajib') }}</strong>
                            <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;"><strong>Nama Supplier:</strong> Wajib diisi! Jika kolom nama ini Anda kosongkan, sistem akan otomatis mengabaikan (melewati) baris tersebut.</span>
                        </div>
                        <div class="mb-3 p-2 rounded shadow-sm bg-white" style="border-left:3px solid #10b981;">
                            <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="check-circle" size="12" class="text-success me-1"></vue-feather> {{ __('Kolom Opsional') }}</strong>
                            <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;"><strong>Kontak Person, Telepon, Email, Alamat:</strong> Semuanya bebas dikosongkan jika Anda memang belum memiliki data lengkap dari supplier tersebut.</span>
                        </div>
                        <div class="mb-2 p-2 rounded shadow-sm bg-white" style="border-left:3px solid #f59e0b;">
                            <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="alert-circle" size="12" class="text-warning me-1"></vue-feather> {{ __('Aturan Status') }}</strong>
                            <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;"><strong>Status:</strong> Biarkan saja kosong (sistem menganggapnya Aktif). Namun, jika Anda sengaja mengetik kata <strong>"non-aktif"</strong>, maka sistem akan mendaftarkannya sebagai supplier non-aktif.</span>
                        </div>
                    </div>
                </div>

                <div class="modal-content-custom bg-white overflow-hidden shadow-lg border-0 rounded-4 border-top border-4 border-success position-relative" style="z-index: 10;">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0">
                            <vue-feather type="file-text" size="18" class="text-success me-2 align-middle"></vue-feather>
                            {{ __('Upload Excel Supplier') }}
                        </h5>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" @click="showUploadSupplierGuide = !showUploadSupplierGuide" class="btn btn-sm btn-outline-success rounded-circle d-flex align-items-center justify-content-center p-0" style="width: 28px; height: 28px;" title="Panduan Upload">
                                <vue-feather type="help-circle" size="14"></vue-feather>
                            </button>
                            <button @click="closeUploadModal" class="btn btn-light rounded-circle p-2"><vue-feather type="x" size="16"></vue-feather></button>
                        </div>
                    </div>
                    <div class="modal-body p-4 text-center">
                        <div class="mb-4">
                            <p class="text-muted mb-2">{{ __('Sebelum mengunggah, pastikan format kolom file Excel Anda sudah sesuai.') }}</p>
                            <button @click="downloadTemplate" class="btn btn-sm btn-outline-success rounded-pill px-4 fw-bold">
                                <vue-feather type="download" size="14" class="me-1"></vue-feather> {{ __('Unduh Template Excel') }}
                            </button>
                        </div>
                        <hr class="border-light" />
                        <div class="mt-4">
                            <input type="file" ref="fileInput" @change="handleImportExcel" accept=".xlsx, .xls" class="d-none" />
                            <button @click="() => fileInput.click()" class="btn btn-success rounded-pill px-5 py-2 fw-bold shadow-sm">
                                <vue-feather type="upload-cloud" size="18" class="me-2"></vue-feather> {{ __('Pilih File Excel (.xlsx)') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        </div>
    </div>
</template>

<style scoped>
.avatar {
    width: 40px;
    height: 40px;
}
.btn-icon { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; }
.hover-translate-y:hover {
    transform: translateY(-3px);
}
.transition-all {
    transition: all 0.2s ease-in-out;
}
.page-link { color: #059669; }
.page-item.active .page-link { background-color: #059669; border-color: #059669; color: white; }

/* Modal Custom Styles */
.modal-backdrop-custom { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 1050; overflow-y: auto; }
.z-index-modal { z-index: 1050; }
.modal-dialog-custom { width: 100%; max-width: 500px; margin: auto; }
.zoom-in-animation { animation: zoomIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
@keyframes zoomIn { 0% { opacity: 0; transform: scale(0.9); } 100% { opacity: 1; transform: scale(1); } }

.hover-bg-light:hover {
    background-color: #f3f4f6 !important;
}

/* Hide scrollbar for Chrome, Safari and Opera */
.invisible-scrollbar::-webkit-scrollbar {
    display: none;
}
/* Hide scrollbar for IE, Edge and Firefox */
.invisible-scrollbar {
    -ms-overflow-style: none;  /* IE and Edge */
    scrollbar-width: none;  /* Firefox */
}

/* Custom Form Styles */
::-webkit-input-placeholder { color: #adb5bd !important; opacity: 0.6 !important; font-weight: normal !important; }
::-moz-placeholder { color: #adb5bd !important; opacity: 0.6 !important; font-weight: normal !important; }
:-ms-input-placeholder { color: #adb5bd !important; opacity: 0.6 !important; font-weight: normal !important; }
::-ms-input-placeholder { color: #adb5bd !important; opacity: 0.6 !important; font-weight: normal !important; }
::placeholder { color: #adb5bd !important; opacity: 0.6 !important; font-weight: normal !important; }

input[type="number"]::-webkit-outer-spin-button,
input[type="number"]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
input[type="number"] {
    -moz-appearance: textfield;
    appearance: textfield;
}

:deep(.custom-v-select .vs__dropdown-toggle) {
    border-radius: 0.5rem;
    padding: 0.25rem 0;
    border: 1px solid #dee2e6;
    background-color: #fff;
}
:deep(.custom-v-select.vs--open .vs__dropdown-toggle) {
    border-color: #10b981;
    box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.25);
}
:deep(.custom-v-select .vs__search::placeholder) {
    color: #6c757d;
}
:deep(.custom-v-select .vs__selected) {
    color: #212529;
}

/* Custom Switch Settings */
.custom-switch-input {
    width: 3rem !important;
    height: 1.5rem !important;
    margin-left: 0 !important;
    background-color: #dee2e6;
    border-color: #dee2e6;
}
.custom-switch-input:focus {
    box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.25) !important;
    border-color: #10b981 !important;
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='3' fill='%2310b981'/%3e%3c/svg%3e") !important;
}
.custom-switch-input:checked {
    background-color: #10b981 !important;
    border-color: #10b981 !important;
}
.custom-switch-input:checked:focus {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='-4 -4 8 8'%3e%3ccircle r='3' fill='%23fff'/%3e%3c/svg%3e") !important;
}
/* ===== MODAL INFO PANEL SLIDER ===== */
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
    background: #f0fdf4;
    border-radius: 16px 0 0 16px;
    z-index: 1;
    box-shadow: -5px 0 15px rgba(0,0,0,0.05);
    border: 1px solid #d1fae5;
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
    .modal-backdrop-custom {
        align-items: flex-start !important;
        padding: 3rem 1rem;
    }
    .modal-dialog-custom {
        margin: auto;
    }
    .modal-wrapper-transition {
        display: flex;
        flex-direction: column;
    }
    .modal-wrapper-shifted {
        transform: translateX(0) !important;
    }
    .kpi-info-panel {
        position: relative !important;
        order: 2;
        top: auto !important;
        bottom: auto !important;
        left: auto !important;
        border-radius: 0 0 16px 16px !important;
        border-right: 1px solid #e2e8f0 !important;
        border-top: none !important;
        width: 100% !important;
        transform: none !important;
        max-height: 0;
        margin-top: -20px;
        opacity: 0;
        transition: max-height 0.4s ease, opacity 0.3s ease, margin-top 0.4s ease;
    }
    .kpi-info-panel.show-info {
        max-height: 2000px;
        margin-top: 0;
        opacity: 1;
    }
    .modal-content-custom {
        order: 1;
        z-index: 10;
        border-bottom-left-radius: 16px !important;
        border-bottom-right-radius: 16px !important;
    }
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
