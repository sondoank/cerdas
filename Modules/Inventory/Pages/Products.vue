<script setup>
import InventoryTabs from './Components/InventoryTabs.vue';
import { Head, Link, useForm, router, usePage } from "@inertiajs/vue3";
import MainLayout from '@/Layouts/MainLayout.vue';
import VueFeather from 'vue-feather';
import CustomDropdown from './Components/CustomDropdown.vue';

import { defineProps, ref, watch, computed } from 'vue';
import JsBarcode from 'jsbarcode';
import axios from 'axios';

const props = defineProps({
    products: Object,
    categories: Array,
    filters: Object,
    skuGenerationType: String,
    customUnits: String
});

const page = usePage();

const __ = (key) => {
    const translations = page.props.translations || {};
    return translations[key] || key;
};

const standardUnitsList = computed(() => {
    let units = ['pcs', 'kg', 'gram', 'liter', 'ml', 'box', 'pack', 'lusin', 'kodi'];
    if (props.customUnits) {
        units = props.customUnits.split(',').map(s => s.trim()).filter(s => s);
    }
    
    // Toleransi Masa Lalu: Jika form sudah memiliki satuan (dari database lama) yg tidak ada di list pengaturan,
    // tambahkan sementara ke dalam dropdown agar opsi tetap muncul dan data tidak hilang saat diedit.
    if (productForm.unit && !units.includes(productForm.unit)) {
        units.push(productForm.unit);
    }
    
    return units;
});

const unitDropdownOptions = computed(() => {
    return standardUnitsList.value.map(u => ({ value: u, label: u }));
});

const typeOptions = computed(() => [
    { value: 'goods', label: __('Barang Fisik') },
    { value: 'service', label: __('Jasa / Layanan') },
    { value: 'raw_material', label: __('Bahan Baku') }
]);

const isSyncModalOpen = ref(false);
const isSyncing = ref(false);
const syncForm = useForm({});

// Filtering & Sorting
const search = ref(props.filters?.search || '');
const categoryId = ref(props.filters?.category_id || '');
const stockStatus = ref(props.filters?.stock_status || '');
const sortBy = ref(props.filters?.sort_by || 'created_at');

const categoryOptions = computed(() => {
    let opts = [{ value: '', label: 'Semua Kategori' }];
    if (props.categories) {
        props.categories.forEach(cat => {
            opts.push({ value: cat.id, label: cat.name });
        });
    }
    return opts;
});

const statusOptions = [
    { value: '', label: 'Semua Status' },
    { value: 'low', label: 'Stok Menipis' },
    { value: 'safe', label: 'Stok Aman' }
];

const sortOptions = [
    { value: 'created_at', label: 'Terbaru' },
    { value: 'name', label: 'Nama (A-Z)' },
    { value: 'stock', label: 'Stok' },
    { value: 'price', label: 'Harga' }
];

const applyFilters = () => {
    router.get('/inventory/products', {
        search: search.value,
        category_id: categoryId.value,
        stock_status: stockStatus.value,
        sort_by: sortBy.value
    }, { preserveState: true, preserveScroll: true });
};

// Bulk Actions
const selectedProducts = ref([]);
const toggleSelectAll = (e) => {
    if (e.target.checked) {
        selectedProducts.value = props.products.data.map(p => p.id);
    } else {
        selectedProducts.value = [];
    }
};

const deleteSelected = () => {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: __('Apakah Anda yakin?'),
            text: __('Menghapus ' + selectedProducts.value.length + ' produk secara permanen!'),
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: __('Ya, Hapus')
        }).then((result) => {
            if (result.isConfirmed) {
                router.post('/inventory/products/bulk-delete', { ids: selectedProducts.value }, {
                    preserveScroll: true,
                    onSuccess: () => {
                        selectedProducts.value = [];
                        Swal.fire('Terhapus!', 'Produk berhasil dihapus.', 'success');
                    }
                });
            }
        });
    }
};

// Export/Import
const exportExcel = () => {
    window.location.href = '/inventory/products/export';
};

const downloadTemplate = () => {
    window.location.href = '/inventory/products/template';
};

const isUploadModalOpen = ref(false);
const showUploadGuide = ref(false);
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
    
    axios.post('/inventory/products/import', formData, {
        headers: { 'Content-Type': 'multipart/form-data' }
    }).then(res => {
        if (typeof Swal !== 'undefined') Swal.fire('Berhasil!', 'Produk berhasil diunggah dari Excel.', 'success');
        router.reload({ preserveScroll: true });
    }).catch(err => {
        if (typeof Swal !== 'undefined') Swal.fire('Error', 'Gagal mengunggah file Excel.', 'error');
    });
};

// Barcode Modal
const isBarcodeModalOpen = ref(false);
const currentBarcodeProduct = ref(null);
const printQuantity = ref(1);
const openBarcode = (product) => {
    currentBarcodeProduct.value = product;
    printQuantity.value = 1;
    isBarcodeModalOpen.value = true;
    setTimeout(() => {
        JsBarcode("#barcode", product.sku, {
            format: "CODE128",
            lineColor: "#0f172a",
            width: 2,
            height: 60,
            displayValue: true
        });
    }, 100);
};

// History Modal
const isHistoryModalOpen = ref(false);
const currentHistory = ref([]);
const isLoadingHistory = ref(false);
const openHistory = (product) => {
    isHistoryModalOpen.value = true;
    isLoadingHistory.value = true;
    currentHistory.value = [];
    axios.get(`/inventory/products/${product.id}/history`).then(res => {
        currentHistory.value = res.data.history;
        isLoadingHistory.value = false;
    });
};

// Product CRUD Modal
const isProductModalOpen = ref(false);
const showProductGuide = ref(false);
const productForm = useForm({
    id: null,
    name: '',
    sku: '',
    category_id: '',
    price: 0,
    cost_price: 0,
    stock: 0,
    min_stock: 5,
    unit: 'pcs',
    description: '',
    product_type: 'goods',
    batch_number: '',
    product_type: 'goods',
    batch_number: '',
    expiry_date: '',
    image: null,
    primary_image_path: null,
    gallery: [],
    retained_gallery: [],
});

const galleryPreviews = ref([]);

const compressImage = (file) => {
    return new Promise((resolve) => {
        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onload = (event) => {
            const img = new Image();
            img.src = event.target.result;
            img.onload = () => {
                const canvas = document.createElement('canvas');
                const MAX_WIDTH = 1000;
                const MAX_HEIGHT = 1000;
                let width = img.width;
                let height = img.height;

                if (width > height) {
                    if (width > MAX_WIDTH) { height *= MAX_WIDTH / width; width = MAX_WIDTH; }
                } else {
                    if (height > MAX_HEIGHT) { width *= MAX_HEIGHT / height; height = MAX_HEIGHT; }
                }
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, width, height);
                
                canvas.toBlob((blob) => {
                    const newFile = new File([blob], file.name, { type: 'image/jpeg', lastModified: Date.now() });
                    resolve(newFile);
                }, 'image/jpeg', 0.85);
            };
        };
    });
};

const handleGalleryUpload = async (e) => {
    const files = Array.from(e.target.files);
    for (const file of files) {
        if (galleryPreviews.value.length >= 5) break;
        
        let processedFile = file;
        if (file.size > 1024 * 1024) {
            processedFile = await compressImage(file);
        }
        
        const isFirst = galleryPreviews.value.length === 0;
        galleryPreviews.value.push({
            id: Date.now() + Math.random().toString(36).substr(2, 9),
            url: URL.createObjectURL(processedFile),
            file: processedFile,
            isPrimary: isFirst,
            isExisting: false,
            path: null
        });
    }
    e.target.value = null;
};

const setPrimaryImage = (id) => {
    galleryPreviews.value.forEach(item => item.isPrimary = (item.id === id));
};

const removeImage = (id) => {
    const index = galleryPreviews.value.findIndex(item => item.id === id);
    if (index > -1) {
        const wasPrimary = galleryPreviews.value[index].isPrimary;
        galleryPreviews.value.splice(index, 1);
        if (wasPrimary && galleryPreviews.value.length > 0) {
            galleryPreviews.value[0].isPrimary = true;
        }
    }
};

const requiresExpiry = computed(() => {
    const industryId = page.props.auth?.user?.industry_category_id;
    return [2, 4, 8].includes(parseInt(industryId));
});
const isService = computed(() => productForm.product_type === 'service');

const openAddProduct = () => {
    productForm.reset();
    productForm.image = null;
    productForm.primary_image_path = null;
    productForm.gallery = [];
    productForm.retained_gallery = [];
    galleryPreviews.value = [];
    productForm.product_type = 'goods';
    isProductModalOpen.value = true;
};
const openEditProduct = (product) => {
    productForm.id = product.id;
    productForm.name = product.name;
    productForm.sku = product.sku;
    productForm.category_id = product.category_id || '';
    productForm.price = product.price;
    productForm.stock = product.stock;
    productForm.min_stock = product.min_stock;
    productForm.unit = product.unit || 'pcs';
    productForm.description = product.description || '';
    productForm.product_type = product.product_type || 'goods';
    productForm.batch_number = product.batch_number || '';
    productForm.expiry_date = product.expiry_date || '';
    
    productForm.image = null;
    productForm.primary_image_path = null;
    productForm.gallery = [];
    productForm.retained_gallery = [];
    galleryPreviews.value = [];
    
    if (product.image) {
        galleryPreviews.value.push({
            id: 'main_' + product.id,
            url: `/storage/${product.image}`,
            file: null,
            isPrimary: true,
            isExisting: true,
            path: product.image
        });
    }
    if (product.gallery && Array.isArray(product.gallery)) {
        product.gallery.forEach((path, idx) => {
            galleryPreviews.value.push({
                id: 'gal_' + idx,
                url: `/storage/${path}`,
                file: null,
                isPrimary: false,
                isExisting: true,
                path: path
            });
        });
    }
    
    isProductModalOpen.value = true;
};
const saveProduct = () => {
    productForm.image = null;
    productForm.primary_image_path = null;
    productForm.gallery = [];
    productForm.retained_gallery = [];

    galleryPreviews.value.forEach(item => {
        if (item.isPrimary) {
            if (item.isExisting) productForm.primary_image_path = item.path;
            else productForm.image = item.file;
        } else {
            if (item.isExisting) productForm.retained_gallery.push(item.path);
            else productForm.gallery.push(item.file);
        }
    });

    if (productForm.id) {
        productForm.transform((data) => ({
            ...data,
            _method: 'put',
        })).post(`/inventory/products/${productForm.id}`, {
            onSuccess: () => {
                isProductModalOpen.value = false;
                galleryPreviews.value = [];
            }
        });
    } else {
        productForm.post('/inventory/products', {
            onSuccess: () => {
                isProductModalOpen.value = false;
                galleryPreviews.value = [];
            }
        });
    }
};

const deleteProduct = (id) => {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: __('Hapus Produk?'),
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: __('Hapus'),
            confirmButtonColor: '#d33'
        }).then((result) => {
            if (result.isConfirmed) {
                router.delete(`/inventory/products/${id}`);
            }
        });
    }
};

// AI Generate Description
const isGeneratingAi = ref(false);
const isCustomUnit = ref(false);

const handleUnitChange = (e) => {
    if (e.target.value === 'custom') {
        isCustomUnit.value = true;
        productForm.unit = '';
    }
};

const formatNumber = (value) => {
    if (value === null || value === undefined) return '';
    return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
};
const parseNumber = (value) => {
    return parseInt(value.toString().replace(/[^0-9]/g, ''), 10) || 0;
};

const generateAiDesc = () => {
    if(!productForm.name) {
        if(typeof Swal !== 'undefined') Swal.fire('Error', 'Silakan isi Nama Produk terlebih dahulu', 'warning');
        return;
    }
    isGeneratingAi.value = true;
    axios.post('/inventory/products/generate-description', {
        name: productForm.name,
        category: props.categories?.find(c => c.id === productForm.category_id)?.name || ''
    }).then(res => {
        if(res.data && res.data.description) {
            productForm.description = res.data.description;
        }
    }).finally(() => {
        isGeneratingAi.value = false;
    });
};

const openSyncModal = () => {
    isSyncModalOpen.value = true;
};

const closeSyncModal = () => {
    if(!isSyncing.value) {
        isSyncModalOpen.value = false;
    }
};

const confirmSync = () => {
    isSyncing.value = true;
    syncForm.post('/inventory/sync-ads', {
        preserveScroll: true,
        onSuccess: () => {
            isSyncing.value = false;
            closeSyncModal();
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: __('Berhasil!'),
                    text: __('Katalog produk berhasil disinkronisasi ke otak AI (ADS).'),
                    icon: 'success',
                    confirmButtonColor: '#3085d6'
                });
            }
        },
        onError: () => {
            isSyncing.value = false;
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: __('Gagal'),
                    text: __('Terjadi kesalahan saat sinkronisasi.'),
                    icon: 'error',
                });
            }
        }
    });
};
</script>

<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper">
        <div class="content container-fluid">
        <Head :title="__('Daftar Produk Inventori')" />
            
            <InventoryTabs />

        <div class="page-header mb-3 mb-md-4">
            <div class="row align-items-center g-2 g-md-3">
                <div class="col-12 col-xl">
                    <h3 class="page-title fw-bold text-dark text-truncate">{{ __('Daftar Produk') }}</h3>
                    <ul class="breadcrumb border-0 p-0 m-0 bg-transparent d-none d-md-flex">
                        <li class="breadcrumb-item"><a href="/dashboard" class="text-muted">{{ __('Dashboard') }}</a></li>
                        <li class="breadcrumb-item"><a href="/inventory" class="text-muted">{{ __('Inventori') }}</a></li>
                        <li class="breadcrumb-item active text-inv-primary">{{ __('Produk') }}</li>
                    </ul>
                </div>
                <div class="col-12 col-xl-auto">
                    <div class="row g-2 justify-content-xl-end">
                        <div class="col-12 col-md-auto order-md-1">
                            <div class="d-flex gap-2 h-100">
                                <button @click="openSyncModal" class="btn btn-ads-sync flex-fill rounded-pill px-2 px-md-4 shadow-sm d-flex align-items-center justify-content-center transition-all hover-translate-y text-white fw-bold border-0" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                                    <vue-feather type="cpu" size="14" class="me-1 me-md-2 text-white"></vue-feather>
                                    <span class="small d-none d-md-inline">{{ __('Sinkronkan ke ADS') }}</span>
                                    <span class="d-inline d-md-none" style="font-size: 11px;">Sync To ADS</span>
                                </button>
                                
                                <button @click="openUploadModal" class="btn btn-light flex-fill rounded-pill px-2 px-md-4 shadow-sm d-flex align-items-center justify-content-center transition-all hover-translate-y fw-bold border text-success">
                                    <vue-feather type="upload" size="14" class="me-1 me-md-2"></vue-feather>
                                    <span class="small d-none d-md-inline">{{ __('Upload') }}</span>
                                    <span class="d-inline d-md-none" style="font-size: 11px;">Upload</span>
                                </button>
                                
                                <button @click="exportExcel" class="btn btn-light flex-fill rounded-pill px-2 px-md-4 shadow-sm d-flex align-items-center justify-content-center transition-all hover-translate-y fw-bold border text-success">
                                    <vue-feather type="download" size="14" class="me-1 me-md-2"></vue-feather>
                                    <span class="small d-none d-md-inline">{{ __('Download') }}</span>
                                    <span class="d-inline d-md-none" style="font-size: 11px;">Download</span>
                                </button>
                            </div>
                        </div>
                        <div class="col-12 col-md-auto order-md-2">
                            <button @click="openAddProduct" class="btn w-100 rounded-pill px-3 px-md-4 shadow-sm d-flex align-items-center justify-content-center transition-all hover-translate-y text-white fw-bold border-0" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                                <vue-feather type="plus" size="16" class="me-1 me-md-2 text-white"></vue-feather>
                                <span class="small d-none d-md-inline">{{ __('Tambah Produk') }}</span>
                                <span class="small d-inline d-md-none">Tambah</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="card border-0 shadow-sm rounded-4 mb-2 mb-md-4 bg-white">
            <div class="card-body p-3 p-md-4">
                <div class="row g-2 g-md-3 align-items-center">
                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="input-group shadow-none">
                            <span class="input-group-text bg-light border-0 text-muted px-2 px-md-3 rounded-start-pill"><vue-feather type="search" size="14"></vue-feather></span>
                            <input type="text" v-model="search" @keyup.enter="applyFilters" class="form-control bg-light border-0 py-2 ps-0 rounded-end-pill" :placeholder="__('Cari...')" style="font-size: 12px;">
                        </div>
                    </div>
                    <div class="col-6 col-md-6 col-lg-3">
                        <CustomDropdown v-model="categoryId" :options="categoryOptions" @change="applyFilters" />
                    </div>
                    <div class="col-6 col-md-6 col-lg-3">
                        <CustomDropdown v-model="stockStatus" :options="statusOptions" @change="applyFilters" />
                    </div>
                    <div class="col-6 col-md-6 col-lg-3">
                        <CustomDropdown v-model="sortBy" :options="sortOptions" @change="applyFilters" />
                    </div>
                </div>
                
                <!-- Bulk Actions -->
                <div v-if="selectedProducts.length > 0" class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center animate__animated animate__fadeIn">
                    <span class="text-muted fw-bold bg-danger bg-opacity-10 text-danger px-3 py-1 rounded-pill small">
                        {{ selectedProducts.length }} produk dipilih
                    </span>
                    <button @click="deleteSelected" class="btn btn-danger rounded-pill px-4 py-2 shadow-sm d-inline-flex align-items-center transition-all hover-translate-y fw-bold">
                        <vue-feather type="trash-2" size="18" class="me-2"></vue-feather>
                        {{ __('Hapus Pilihan') }}
                    </button>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded-4 bg-white">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead style="border-bottom: 2px solid #d1fae5;">
                                    <tr style="--bs-table-bg: #ecfdf5; background-color: #ecfdf5;">
                                        <th class="ps-4 py-3" style="width: 50px; background-color: #ecfdf5; border-bottom: none;">
                                            <input class="form-check-input shadow-sm" type="checkbox" @change="toggleSelectAll" :checked="selectedProducts.length === products?.data?.length && products?.data?.length > 0">
                                        </th>
                                        <th class="text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Nama Produk') }}</th>
                                        <th class="text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('SKU') }}</th>
                                        <th class="text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Kategori') }}</th>
                                        <th class="text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Harga') }}</th>
                                        <th class="text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Stok') }}</th>
                                        <th class="text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Status') }}</th>
                                        <th class="pe-4 text-end text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="products?.data && products.data.length > 0">
                                        <tr v-for="product in products.data" :key="product.id" class="transition-all" :class="{'bg-light': selectedProducts.includes(product.id)}">
                                            <td class="ps-4">
                                                <input class="form-check-input shadow-sm" type="checkbox" :value="product.id" v-model="selectedProducts">
                                            </td>
                                            <td class="py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="background-color: #d1fae5; color: #059669;">
                                                        <vue-feather type="package" size="20"></vue-feather>
                                                    </div>
                                                    <div>
                                                        <div class="d-flex align-items-center gap-2 mb-1">
                                                            <h6 class="fw-bold text-dark mb-0">{{ product.name }}</h6>
                                                            <span v-if="product.is_visible_to_ai" class="badge rounded-pill px-2 py-1 d-flex align-items-center" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: white; font-size: 10px;">
                                                                <vue-feather type="cpu" size="10" class="me-1"></vue-feather> AI Sync
                                                            </span>
                                                        </div>
                                                        <span class="text-muted small">{{ product.description ? product.description.substring(0, 50) + '...' : __('Tidak ada deskripsi') }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-dark fw-medium">{{ product.sku || '-' }}</td>
                                            <td class="text-dark">{{ product.category ? product.category.name : '-' }}</td>
                                            <td class="text-dark fw-bold">Rp {{ new Intl.NumberFormat('id-ID').format(product.price) }}</td>
                                            <td>
                                                <a href="#" @click.prevent="openHistory(product)" class="text-decoration-none fw-bold d-inline-flex align-items-center gap-1 hover-translate-y d-inline-block transition-all" :class="product.stock <= product.min_stock ? 'text-danger' : 'text-inv-primary'" title="Lihat Mutasi">
                                                    {{ product.stock }} {{ product.unit || 'pcs' }}
                                                    <vue-feather type="external-link" size="12"></vue-feather>
                                                </a>
                                            </td>
                                            <td>
                                                <span v-if="product.stock <= product.min_stock" class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill small fw-bold">{{ __('Stok Menipis') }}</span>
                                                <span v-else class="badge bg-success-subtle text-success px-3 py-1 rounded-pill small fw-bold">{{ __('Aman') }}</span>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <button @click="openBarcode(product)" class="btn btn-icon btn-light rounded-circle p-2 border text-dark" :title="__('Barcode')">
                                                        <vue-feather type="tag" size="14"></vue-feather>
                                                    </button>
                                                    <button @click="openEditProduct(product)" class="btn btn-icon btn-light rounded-circle p-2 border" :title="__('Edit')">
                                                        <vue-feather type="edit-2" size="14" class="text-muted"></vue-feather>
                                                    </button>
                                                    <button @click="deleteProduct(product.id)" class="btn btn-icon btn-light rounded-circle p-2 border text-danger" :title="__('Hapus')">
                                                        <vue-feather type="trash-2" size="14"></vue-feather>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr v-else>
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <div class="opacity-25 mb-3">
                                                <vue-feather type="inbox" size="48"></vue-feather>
                                            </div>
                                            <p class="mb-0 small">{{ __('Belum ada produk terdaftar.') }}</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <div v-if="products?.links?.length > 3" class="mt-4 d-flex justify-content-center">
                    <nav>
                        <ul class="pagination pagination-sm mb-0">
                            <li class="page-item" v-for="(link, key) in products.links" :key="key" :class="{ 'active': link.active, 'disabled': !link.url }">
                                <Link class="page-link shadow-sm border-0" :href="link.url || '#'" v-html="link.label"></Link>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Edukasi & Panduan Manajemen Produk -->
        <div class="row mb-3 mb-md-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: linear-gradient(to bottom, #059669 0%, #10b981 100px, rgba(16, 185, 129, 0.12) 150px, rgba(16, 185, 129, 0.03) 100%);">
                    <div class="card-header bg-transparent border-0 p-3 p-md-4 d-flex justify-content-between align-items-center" 
                         data-bs-toggle="collapse" data-bs-target="#guideCollapseProduct" aria-expanded="false" aria-controls="guideCollapseProduct" style="cursor: pointer;">
                        <div class="d-flex align-items-center text-start">
                            <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px; flex-shrink: 0;">
                                <vue-feather type="package" size="24" class="text-dark" style="stroke-width: 2.5px;"></vue-feather>
                            </div>
                            <div class="d-flex flex-column align-items-start justify-content-center">
                                <span class="badge rounded-1 fw-bold mb-1" style="background-color: rgba(255, 193, 7, 0.2); color: #ffc107; font-size: 10px; letter-spacing: 0.5px; padding: 4px 8px;">EDUKASI & PANDUAN</span>
                                <h5 class="fw-bolder text-warning mb-1" style="font-size: 18px; letter-spacing: -0.3px;">
                                    <span class="d-none d-md-inline">Manajemen Produk Help Center</span>
                                    <span class="d-md-none">Produk</span>
                                </h5>
                                <p class="text-white-50 small mb-0 d-none d-md-block" style="font-size: 13px;">Pelajari cara cerdas mengelola daftar barang jualan Anda dengan mudah.</p>
                            </div>
                        </div>
                        <vue-feather type="chevron-down" size="20" class="text-white-50 ms-3 flex-shrink-0"></vue-feather>
                    </div>
                    <div class="collapse" id="guideCollapseProduct">
                        <div class="card-body p-3 p-md-4 pt-4 pt-md-5">
                            <div class="mb-4">
                                <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                    <vue-feather type="zap" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                    1. Tombol Pintas (Kanan Atas)
                                </h6>
                                <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                    <strong class="text-primary">Sync to ADS:</strong> Mengirimkan daftar produk Anda ke asisten cerdas AI. Ibarat <span class="badge bg-primary-light text-primary px-1 py-0">menyekolahkan AI</span> agar hafal barang jualan Anda dan bisa membantu merekomendasikan strategi promosi.<br>
                                    <strong class="text-success">Upload &amp; Download:</strong> Memasukkan ratusan produk sekaligus lewat file Excel. <span class="text-success fw-bold">Sangat menghemat waktu</span> ketimbang mengetik satu per satu!<br>
                                    <strong class="text-warning">Tambah Produk:</strong> Formulir standar untuk memasukkan barang baru ke etalase toko Anda.
                                </p>
                            </div>
                            
                            <div class="mb-4">
                                <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                    <vue-feather type="search" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                    2. Area Pencarian &amp; Filter (Penyaring)
                                </h6>
                                <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                    Tidak perlu repot mencari barang dengan menggulir layar jauh ke bawah. Cukup <strong class="text-info">ketik nama barang</strong> di kotak pencarian. Anda juga bisa menyaring khusus kategori tertentu (misal: "Hanya tampilkan Minuman") agar daftar tidak terlalu sesak.
                                </p>
                            </div>

                            <div class="mb-4">
                                <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                    <vue-feather type="book" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                    3. Membaca Informasi Tabel
                                </h6>
                                <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                    <strong class="text-indigo">SKU (Kode Barang):</strong> Identitas unik seperti nomor KTP untuk setiap barang. Sangat berguna agar sistem tidak bingung jika Anda punya barang dengan nama mirip (misal: Kopi Bubuk 100gr vs Kopi Bubuk 200gr).<br>
                                    <strong class="text-primary">Stok (Angka Biru):</strong> Sisa fisik barang. Karena angkanya berwarna biru, Anda bisa langsung <strong class="text-primary">mengkliknya</strong> untuk memperbaiki jumlah stok tanpa harus masuk ke halaman yang rumit.<br>
                                    <strong class="text-warning">Status (Aman / Menipis):</strong> Lampu indikator otomatis. <span class="text-success fw-bold">Hijau</span> berarti persediaan cukup untuk dijual, <span class="text-danger fw-bold">Merah</span> mengingatkan Anda untuk segera kulakan (belanja stok).
                                </p>
                            </div>

                            <div>
                                <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                    <vue-feather type="edit-3" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                    4. Mengubah &amp; Menghapus Barang
                                </h6>
                                <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                    Di paling kanan setiap barang terdapat tombol aksi. Klik <strong class="text-warning">Logo Pensil</strong> untuk memperbaiki informasi barang (seperti harga yang naik), dan klik <strong class="text-danger">Logo Tong Sampah</strong> jika barang sudah tidak diproduksi/dijual lagi.<br>
                                    <em class="text-primary">*Tips Pintar: Anda bisa mencentang beberapa kotak di sebelah kiri nama barang untuk menghapus banyak produk secara serentak (bersamaan).</em>
                                </p>
                            </div>

                            <div class="mt-4 pt-3 border-top border-light-subtle">
                                <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                    <vue-feather type="layout" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                    5. Penjelasan Kolom Formulir Produk
                                </h6>
                                <div class="small text-muted ms-4" style="line-height: 1.6;">
                                    Saat Anda menekan tombol <strong class="text-warning">Tambah Produk</strong>, Anda akan melihat beberapa isian penting yang sangat membantu pencatatan:
                                    <ul class="mb-0 mt-2 ps-3" style="line-height: 1.7;">
                                        <li><strong class="text-indigo">SKU (Kode):</strong> "Plat nomor" untuk barang. Biarkan kosong agar sistem otomatis membuatkannya, sehingga tidak ada barang yang kodenya kembar.</li>
                                        <li><strong class="text-primary">Tipe (Fisik vs Jasa):</strong> <em class="text-success">Barang Fisik</em> adalah barang berwujud (punya stok &amp; modal). <em class="text-info">Jasa / Layanan</em> (seperti servis mesin atau ongkir) tidak memakai sistem stok dan modal.</li>
                                        <li><strong class="text-success">Harga Modal &amp; Jual:</strong> Sangat penting! Masukkan harga asli kulakan Anda di <em>Harga Modal</em> agar aplikasi bisa otomatis menghitung <span class="badge bg-success-light text-success px-1 py-0">Laporan Keuntungan/Laba</span> Anda setiap bulannya.</li>
                                        <li><strong class="text-danger">Min Stok:</strong> Batas peringatan. Jika barang tersisa di bawah angka ini, aplikasinya akan memberikan tanda warna merah (Stok Menipis) agar Anda tidak kehabisan barang jualan.</li>
                                        <li><strong class="text-purple">Tombol Generate with AI:</strong> Tombol ungu super canggih! Anda cukup mengisi Nama Produk, tekan tombol ini, dan Asisten AI akan otomatis memikirkan serta menuliskan <span class="text-purple fw-bold">kalimat promosi/deskripsi yang menarik pelanggan</span>.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Custom Sync Modal -->
        <div v-if="isSyncModalOpen" class="modal-backdrop-custom d-flex align-items-center justify-content-center z-index-modal">
            <div class="modal-dialog-custom zoom-in-animation">
                <div class="modal-content-custom bg-white overflow-hidden shadow-lg position-relative border-0 rounded-4">
                    <div class="ads-glow position-absolute top-0 start-50 translate-middle-x"></div>
                    <div class="modal-body text-center p-5 position-relative z-1">
                        <div class="icon-box-custom mx-auto mb-4 d-flex align-items-center justify-content-center rounded-circle" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(99, 102, 241, 0.1) 100%); width: 80px; height: 80px;">
                            <vue-feather type="database" size="32" class="text-indigo pulse-animation"></vue-feather>
                        </div>
                        <h4 class="fw-bold text-dark mb-2">{{ __('Sinkronisasi Inventori ke Otak AI') }}</h4>
                        <p class="text-muted mb-4 px-3">
                            {{ __('Semua data produk, harga, dan stok yang ada di halaman ini akan diunggah (sync) ke AI Data Source (ADS).') }}
                        </p>
                        <div class="d-flex justify-content-center gap-3 mt-4">
                            <button @click="closeSyncModal" :disabled="isSyncing" class="btn btn-light rounded-pill px-5 fw-medium">
                                {{ __('Batal') }}
                            </button>
                            <button @click="confirmSync" :disabled="isSyncing" class="btn btn-ads-sync rounded-pill px-5 fw-bold text-white border-0" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                                <span v-if="isSyncing" class="spinner-border spinner-border-sm me-2"></span>
                                <vue-feather v-else type="refresh-cw" size="18" class="me-2"></vue-feather>
                                {{ isSyncing ? __('Menyinkronkan...') : __('Ya, Sinkronkan') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product CRUD Modal -->
        <div v-if="isProductModalOpen" class="modal-backdrop-custom d-flex align-items-center justify-content-center z-index-modal">
            <div class="modal-dialog-custom zoom-in-animation" style="max-width: 800px; width: 95%;">
                <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showProductGuide}">
                    
                    <!-- INFO PANEL (Side Guide) -->
                    <div class="kpi-info-panel border-success" :class="{'show-info': showProductGuide}">
                        <div class="p-4 h-100 overflow-auto hide-scrollbar">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold text-success mb-0 d-flex align-items-center"><vue-feather type="info" size="16" class="me-2"></vue-feather>{{ __('Panduan Form') }}</h6>
                                <button type="button" @click="showProductGuide = false" class="btn-close" style="font-size: 10px;"></button>
                            </div>
                            
                            <div class="mb-3 p-2 rounded shadow-sm bg-white" style="border-left:3px solid #10b981;">
                                <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="image" size="12" class="text-success me-1"></vue-feather> {{ __('1. Galeri Pintar') }}</strong>
                                <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Upload hingga 5 foto. Klik ikon bintang (⭐) pada salah satu foto untuk menjadikannya Foto Utama (Thumbnail). File berukuran besar otomatis terkompresi.</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="hash" size="12" class="text-success me-1"></vue-feather> {{ __('2. SKU (Otomatis)') }}</strong>
                                <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Biarkan kosong agar sistem otomatis membuatkan kode unik. Jika punya barcode sendiri, silakan scan/ketik.</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="box" size="12" class="text-success me-1"></vue-feather> {{ __('3. Tipe Jasa') }}</strong>
                                <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Khusus untuk layanan (seperti servis mesin). Jika tipe Jasa dipilih, kolom Stok dan Harga Modal akan disembunyikan otomatis.</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="dollar-sign" size="12" class="text-success me-1"></vue-feather> {{ __('4. Harga Modal') }}</strong>
                                <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Sangat penting diisi! Jika tidak diisi, sistem tidak bisa menghitung Laporan Keuntungan (Laba/Rugi) Anda setiap akhir bulan.</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="alert-circle" size="12" class="text-success me-1"></vue-feather> {{ __('5. Min Stok') }}</strong>
                                <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Batas peringatan. Jika barang tersisa menyentuh angka ini atau lebih rendah, sistem akan memberikan label merah peringatan (Stok Menipis).</span>
                            </div>
                            <div class="mb-2">
                                <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="zap" size="12" class="text-success me-1"></vue-feather> {{ __('6. Generate AI') }}</strong>
                                <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Isi Nama Produk, klik tombol ajaib <strong style="color: #6366f1;">Generate with AI ✨</strong>, lalu biarkan Asisten Cerdas menuliskan deskripsi jualan yang memikat.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Main Modal Content -->
                    <div class="modal-content-custom bg-white overflow-hidden shadow-lg border-0 rounded-4 border-top border-4 border-success position-relative" style="z-index: 10;">
                        <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold text-success mb-0 d-flex align-items-center">
                                <vue-feather type="box" size="20" class="me-2"></vue-feather>
                                {{ productForm.id ? __('Edit Produk') : __('Tambah Produk') }}
                            </h5>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" @click="showProductGuide = !showProductGuide" class="btn btn-sm btn-outline-success rounded-circle d-flex align-items-center justify-content-center p-0" style="width: 28px; height: 28px;" title="Panduan Form">
                                    <vue-feather type="help-circle" size="14"></vue-feather>
                                </button>
                                <button @click="isProductModalOpen = false" class="btn btn-success-subtle rounded-circle p-2 text-success d-flex align-items-center justify-content-center"><vue-feather type="x" size="16"></vue-feather></button>
                            </div>
                        </div>
                    <div class="modal-body p-4 hide-scrollbar" style="max-height: 65vh; overflow-y: auto;">
                        <div class="row g-3">
                            <!-- Galeri Foto Produk -->
                            <div class="col-12 mb-2">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label small fw-bold text-success-emphasis mb-0">{{ __('Galeri Foto Produk') }}</label>
                                    <span class="badge bg-success-subtle text-success">{{ galleryPreviews.length }}/5 Foto</span>
                                </div>
                                
                                <div class="d-flex flex-wrap gap-3">
                                    <!-- Previews -->
                                    <div v-for="item in galleryPreviews" :key="item.id" class="position-relative" style="width: 80px; height: 80px;">
                                        <div class="rounded-3 overflow-hidden border" :class="{'border-warning border-2': item.isPrimary, 'border-light': !item.isPrimary}" style="width: 100%; height: 100%; cursor: pointer;" @click="setPrimaryImage(item.id)">
                                            <img :src="item.url" class="w-100 h-100" style="object-fit: cover;">
                                            
                                            <!-- Primary Overlay -->
                                            <div v-if="item.isPrimary" class="position-absolute bottom-0 start-0 w-100 bg-warning text-white text-center" style="font-size: 9px; padding: 2px 0; font-weight: bold;">
                                                UTAMA
                                            </div>
                                        </div>
                                        
                                        <!-- Star Button -->
                                        <button @click.prevent="setPrimaryImage(item.id)" type="button" class="btn btn-sm position-absolute top-0 start-0 translate-middle p-0 rounded-circle shadow-sm" :class="item.isPrimary ? 'btn-warning text-white' : 'btn-light text-muted'" style="width: 22px; height: 22px; z-index: 2; border: 1px solid #e5e7eb; display:flex; align-items:center; justify-content:center;" title="Jadikan Foto Utama">
                                            <vue-feather type="star" size="12" :fill="item.isPrimary ? 'currentColor' : 'none'"></vue-feather>
                                        </button>

                                        <!-- Delete Button -->
                                        <button @click.prevent="removeImage(item.id)" type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 translate-middle p-0 rounded-circle shadow-sm" style="width: 20px; height: 20px; z-index: 2; display:flex; align-items:center; justify-content:center;" title="Hapus Foto">
                                            <vue-feather type="x" size="10"></vue-feather>
                                        </button>
                                    </div>

                                    <!-- Add Button -->
                                    <div v-if="galleryPreviews.length < 5" class="bg-light border border-2 border-dashed border-success rounded-3 d-flex align-items-center justify-content-center overflow-hidden shadow-sm hover-translate-y" style="width: 80px; height: 80px; cursor: pointer; transition: all 0.2s;" @click="$refs.galleryInput.click()">
                                        <div class="text-success text-center">
                                            <vue-feather type="plus" size="24"></vue-feather>
                                        </div>
                                    </div>
                                    <input ref="galleryInput" type="file" class="d-none" accept="image/*" multiple @change="handleGalleryUpload">
                                </div>
                                <div class="small text-muted mt-2" style="font-size: 11px;">
                                    <vue-feather type="info" size="10" class="me-1"></vue-feather> Klik ikon ⭐ untuk memilih gambar utama. Ukuran file besar akan otomatis terkompresi.
                                </div>
                            </div>
                            
                            <!-- Baris 1: Informasi Dasar -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-success-emphasis">{{ __('Nama Produk') }}</label>
                                <input v-model="productForm.name" type="text" class="form-control rounded-3" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-success-emphasis">
                                    {{ (props.skuGenerationType !== 'manual' && !productForm.id) ? 'SKU (Otomatis)' : 'SKU (Opsional)' }}
                                </label>
                                <input v-model="productForm.sku" type="text" class="form-control rounded-3"
                                    :disabled="props.skuGenerationType !== 'manual' && !productForm.id"
                                    :placeholder="(props.skuGenerationType !== 'manual' && !productForm.id) ? 'Otomatis dibuat oleh sistem' : ''">
                            </div>

                            <!-- Baris 2: Klasifikasi -->
                            <div class="col-6 col-md-6">
                                <label class="form-label small fw-bold text-success-emphasis">{{ __('Tipe') }}</label>
                                <CustomDropdown v-model="productForm.product_type" :options="typeOptions" placeholder="Pilih" />
                            </div>
                            <div class="col-6 col-md-6">
                                <label class="form-label small fw-bold text-success-emphasis">{{ __('Kategori') }}</label>
                                <CustomDropdown v-model="productForm.category_id" :options="categoryOptions" placeholder="Pilih" :searchable="true" />
                            </div>

                            <!-- Baris 3: Keuangan -->
                            <div class="col-6 col-md-6">
                                <label class="form-label small fw-bold text-success-emphasis text-truncate w-100">{{ __('Harga Jual') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-success-subtle text-success fw-bold border-end-0">Rp</span>
                                    <input :value="formatNumber(productForm.price)" @input="productForm.price = parseNumber($event.target.value)" type="text" class="form-control rounded-end-3 focus-ring-success border-start-0" required>
                                </div>
                            </div>
                            <div class="col-6 col-md-6" v-if="!isService">
                                <label class="form-label small fw-bold text-success-emphasis text-truncate w-100">{{ __('Harga Modal') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-success-subtle text-success fw-bold border-end-0">Rp</span>
                                    <input :value="formatNumber(productForm.cost_price)" @input="productForm.cost_price = parseNumber($event.target.value)" type="text" class="form-control rounded-end-3 focus-ring-success border-start-0" required>
                                </div>
                            </div>

                            <!-- Baris 4: Inventarisasi Fisik -->
                            <div class="col-4 col-md-4" v-if="!isService">
                                <label class="form-label small fw-bold text-success-emphasis">{{ __('Stok') }}</label>
                                <input :value="formatNumber(productForm.stock)" @input="productForm.stock = parseNumber($event.target.value)" type="text" class="form-control rounded-3 focus-ring-success px-2" required>
                            </div>
                            <div class="col-4 col-md-4" v-if="!isService">
                                <label class="form-label small fw-bold text-success-emphasis text-truncate w-100">{{ __('Min Stok') }}</label>
                                <input :value="formatNumber(productForm.min_stock)" @input="productForm.min_stock = parseNumber($event.target.value)" type="text" class="form-control rounded-3 focus-ring-success px-2" required>
                            </div>
                            <div class="col-4 col-md-4" v-if="!isService">
                                <label class="form-label small fw-bold text-success-emphasis">{{ __('Satuan') }}</label>
                                <CustomDropdown v-model="productForm.unit" :options="unitDropdownOptions" placeholder="Pilih" :searchable="true" />
                            </div>

                            <!-- Baris 5: Batch & Kedaluwarsa (Jika ada) -->
                            <div class="col-md-6" v-if="requiresExpiry && !isService">
                                <label class="form-label small fw-bold text-success-emphasis">{{ __('Batch Number') }}</label>
                                <input v-model="productForm.batch_number" type="text" class="form-control rounded-3 focus-ring-success" :placeholder="__('Kosongkan jika tidak ada')">
                            </div>
                            <div class="col-md-6" v-if="requiresExpiry && !isService">
                                <label class="form-label small fw-bold text-success-emphasis">{{ __('Expired Date') }}</label>
                                <input v-model="productForm.expiry_date" type="date" class="form-control rounded-3 focus-ring-success">
                            </div>
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-end mb-2">
                                    <label class="form-label small fw-bold text-muted mb-0">{{ __('Deskripsi Produk') }}</label>
                                    <button @click="generateAiDesc" type="button" class="btn btn-sm text-white rounded-pill px-3 fw-bold d-flex align-items-center" :disabled="!productForm.name || isGeneratingAi" :class="{'opacity-50 cursor-not-allowed': !productForm.name}" style="background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); border: none;">
                                        <vue-feather v-if="!isGeneratingAi" type="zap" size="12" class="me-1"></vue-feather>
                                        <span v-if="isGeneratingAi" class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                        {{ isGeneratingAi ? 'AI Generating...' : 'Generate with AI ✨' }}
                                    </button>
                                </div>
                                <textarea v-model="productForm.description" class="form-control rounded-3" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 pb-4 px-4 d-flex justify-content-end">
                        <button @click="isProductModalOpen = false" class="btn btn-light rounded-pill px-4 fw-medium">{{ __('Batal') }}</button>
                        <button @click="saveProduct" :disabled="productForm.processing || !productForm.name || productForm.price === '' || productForm.price === null || productForm.cost_price === '' || productForm.cost_price === null || productForm.stock === '' || productForm.stock === null || productForm.min_stock === '' || productForm.min_stock === null" class="btn rounded-pill px-4 fw-bold text-white border-0 shadow-sm" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                            {{ __('Simpan Produk') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
        </div>
        
        <!-- Barcode Modal -->
        <div v-if="isBarcodeModalOpen" class="modal-backdrop-custom d-flex align-items-center justify-content-center z-index-modal" @click.self="isBarcodeModalOpen = false">
            <div class="modal-dialog-custom zoom-in-animation text-center">
                <div class="modal-content-custom bg-white p-5 rounded-4 shadow-lg border-0 d-inline-block position-relative" style="min-width: 350px;">
                    <button @click="isBarcodeModalOpen = false" class="btn btn-light rounded-circle p-2 position-absolute top-0 end-0 m-3"><vue-feather type="x" size="16"></vue-feather></button>
                    <h5 class="fw-bold mb-4">{{ currentBarcodeProduct?.name }}</h5>
                    <div class="bg-light p-3 rounded-4 border d-inline-block">
                        <svg id="barcode"></svg>
                    </div>
                    <div class="mt-4 pt-4 border-top text-start">
                        <label class="form-label small fw-bold text-muted mb-2">Cetak Label Barcode Massal</label>
                        <div class="d-flex align-items-center gap-2">
                            <input v-model.number="printQuantity" type="number" class="form-control text-center no-spinners" min="1" max="500" style="width: 80px;" title="Jumlah stiker label">
                            <a :href="`/inventory/products/${currentBarcodeProduct?.id}/print-barcode?qty=${printQuantity}`" target="_blank" class="btn text-white fw-bold d-flex align-items-center justify-content-center flex-grow-1" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                                <vue-feather type="printer" size="16" class="me-2"></vue-feather> Print PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- History Modal -->
        <div v-if="isHistoryModalOpen" class="modal-backdrop-custom d-flex align-items-center justify-content-center z-index-modal" @click.self="isHistoryModalOpen = false">
            <div class="modal-dialog-custom zoom-in-animation" style="max-width: 600px;">
                <div class="modal-content-custom bg-white rounded-4 shadow-lg border-0 overflow-hidden">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0">
                            <vue-feather type="clock" size="18" class="text-inv-primary me-2 align-middle"></vue-feather>
                            {{ __('Riwayat Mutasi Stok') }}
                        </h5>
                        <button @click="isHistoryModalOpen = false" class="btn btn-light rounded-circle p-2"><vue-feather type="x" size="16"></vue-feather></button>
                    </div>
                    <div class="modal-body p-4">
                        <div v-if="isLoadingHistory" class="text-center py-5">
                            <div class="spinner-border text-success" role="status"></div>
                            <p class="text-muted mt-3 mb-0">{{ __('Memuat riwayat...') }}</p>
                        </div>
                        <div v-else-if="currentHistory.length === 0" class="text-center py-5 text-muted">
                            <vue-feather type="file-text" size="32" class="opacity-25 mb-3"></vue-feather>
                            <p class="mb-0">{{ __('Belum ada transaksi untuk produk ini.') }}</p>
                        </div>
                        <div v-else>
                            <div class="timeline-custom">
                                <div v-for="hist in currentHistory" :key="hist.id" class="d-flex mb-3 border-bottom pb-3">
                                    <div class="me-3 mt-1">
                                        <div class="avatar rounded-circle d-flex align-items-center justify-content-center" :class="hist.type === 'in' ? 'bg-success-subtle text-success' : (hist.type === 'adjustment' ? 'bg-warning-subtle text-warning' : 'bg-danger-subtle text-danger')">
                                            <vue-feather :type="hist.type === 'in' ? 'arrow-down-left' : (hist.type === 'adjustment' ? 'edit-2' : 'arrow-up-right')" size="16"></vue-feather>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="mb-1 fw-bold" :class="hist.type === 'in' ? 'text-success' : (hist.type === 'adjustment' ? 'text-warning' : 'text-danger')">
                                                    {{ hist.type === 'in' ? 'Masuk' : (hist.type === 'adjustment' ? 'Penyesuaian' : 'Keluar') }} 
                                                    {{ hist.type === 'adjustment' && hist.quantity > 0 ? '+' : '' }}{{ hist.quantity }} {{ hist.product?.unit || 'pcs' }}
                                                </h6>
                                                <p class="mb-0 text-muted small">{{ hist.notes || 'Tidak ada catatan' }}</p>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-dark mb-1 d-block">{{ new Date(hist.created_at).toLocaleDateString() }}</span>
                                                <span class="small fw-bold text-inv-primary bg-inv-subtle px-2 py-1 rounded">Saldo: {{ hist.running_balance }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Excel Modal -->
        <div v-if="isUploadModalOpen" class="modal-backdrop-custom d-flex align-items-center justify-content-center z-index-modal" @click.self="closeUploadModal">
            <div class="modal-dialog-custom modal-wrapper-transition zoom-in-animation" style="max-width: 500px;" :class="{'modal-wrapper-shifted': showUploadGuide}">
                
                <!-- Panduan Panel -->
                <div class="kpi-info-panel border-success" :class="{'show-info': showUploadGuide}">
                    <div class="p-4 h-100 overflow-auto hide-scrollbar">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-success mb-0 d-flex align-items-center"><vue-feather type="info" size="16" class="me-2"></vue-feather>{{ __('Panduan Upload') }}</h6>
                            <button type="button" @click="showUploadGuide = false" class="btn-close" style="font-size: 10px;"></button>
                        </div>
                        
                        <div class="mb-3 p-2 rounded shadow-sm bg-white" style="border-left:3px solid #dc3545;">
                            <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="star" size="12" class="text-danger me-1"></vue-feather> {{ __('Kolom Wajib Isi') }}</strong>
                            <ul class="text-muted ps-3 mb-0" style="font-size: 11px; line-height: 1.5; margin-top:4px;">
                                <li><strong>Nama Produk:</strong> Wajib. Jika kosong, data di baris tersebut gagal disimpan (diabaikan).</li>
                                <li><strong>Harga & Stok:</strong> Wajib angka murni (tanpa titik/koma/Rp). Jika dikosongkan otomatis bernilai 0.</li>
                                <li><strong>Min Stok:</strong> Wajib angka. Jika dikosongkan otomatis bernilai 5.</li>
                            </ul>
                        </div>
                        <div class="mb-3 p-2 rounded shadow-sm bg-white" style="border-left:3px solid #10b981;">
                            <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="check-circle" size="12" class="text-success me-1"></vue-feather> {{ __('Kolom Opsional (Boleh Kosong)') }}</strong>
                            <ul class="text-muted ps-3 mb-0" style="font-size: 11px; line-height: 1.5; margin-top:4px;">
                                <li><strong>SKU:</strong> Jika kosong, sistem otomatis membuatkan kode unik. Pastikan tidak ada SKU kembar.</li>
                                <li><strong>Deskripsi:</strong> Boleh diisi penjelasan bebas.</li>
                            </ul>
                        </div>
                        <div class="mb-3">
                            <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="grid" size="12" class="text-success me-1"></vue-feather> {{ __('Aturan Kategori & Satuan') }}</strong>
                            <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Bebas mengetik nama baru. Jika nama belum ada di database, sistem otomatis menambahkannya. Satuan yang kosong akan otomatis terisi 'pcs'.</span>
                        </div>
                        <div class="mb-2">
                            <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="alert-triangle" size="12" class="text-warning me-1"></vue-feather> {{ __('Catatan Penting') }}</strong>
                            <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Gunakan template unduhan. Dilarang mengubah nama kolom pada baris pertama agar sistem tidak error saat membaca data.</span>
                        </div>
                    </div>
                </div>

                <!-- Main Modal Content -->
                <div class="modal-content-custom bg-white overflow-hidden shadow-lg border-0 rounded-4 border-top border-4 border-success position-relative" style="z-index: 10;">
                    <div class="modal-header border-bottom-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0 d-flex align-items-center">
                            <vue-feather type="file-text" size="18" class="text-success me-2 align-middle"></vue-feather>
                            {{ __('Upload Excel') }}
                        </h5>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" @click="showUploadGuide = !showUploadGuide" class="btn btn-sm btn-outline-success rounded-circle d-flex align-items-center justify-content-center p-0" style="width: 28px; height: 28px;" title="Panduan Upload">
                                <vue-feather type="help-circle" size="14"></vue-feather>
                            </button>
                            <button @click="closeUploadModal" class="btn btn-light rounded-circle p-2 d-flex align-items-center justify-content-center"><vue-feather type="x" size="16"></vue-feather></button>
                        </div>
                    </div>
                    <div class="modal-body p-4 text-center">
                        <div class="mb-4">
                            <p class="text-muted mb-2">{{ __('Sebelum mengunggah, pastikan format kolom file Excel Anda sudah benar.') }}</p>
                            <button @click="downloadTemplate" class="btn btn-sm btn-outline-success rounded-pill px-4 fw-bold">
                                <vue-feather type="download" size="14" class="me-1"></vue-feather> {{ __('Unduh Contoh Template Excel') }}
                            </button>
                        </div>
                        <hr class="border-light" />
                        <div class="mt-4">
                            <input type="file" ref="fileInput" @change="handleImportExcel" accept=".xlsx, .xls" class="d-none" />
                            <button @click="() => fileInput.click()" class="btn btn-success rounded-pill px-5 py-2 fw-bold shadow-sm">
                                <vue-feather type="upload-cloud" size="18" class="me-2"></vue-feather> {{ __('Pilih File Excel (.xlsx)') }}
                            </button>
                            <p class="text-muted small mt-2">{{ __('Kolom Harga & Stok hanya boleh diisi dengan angka (tanpa titik pemisah ribuan).') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
</template>

<style scoped>
.avatar { width: 40px; height: 40px; }
.btn-icon { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; }
.hover-translate-y:hover { transform: translateY(-3px); }
.transition-all { transition: all 0.2s ease-in-out; }

/* Modal Custom Styles */
.modal-backdrop-custom { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 1050; overflow-y: auto; }
.z-index-modal { z-index: 1050; }
.modal-dialog-custom { width: 100%; max-width: 500px; margin: auto; }
.zoom-in-animation { animation: zoomIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
@keyframes zoomIn { 0% { opacity: 0; transform: scale(0.9); } 100% { opacity: 1; transform: scale(1); } }
.ads-glow { width: 100%; height: 100px; background: radial-gradient(ellipse at top, rgba(5, 150, 105, 0.4), transparent 70%); filter: blur(20px); pointer-events: none; }
.text-indigo { color: #059669; }
.pulse-animation { animation: pulse 2s infinite; }
@keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.1); } 100% { transform: scale(1); } }
.btn-ads-sync:hover { box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.5) !important; filter: brightness(1.1); }
.hover-bg-gray:hover { background-color: #f1f5f9 !important; }
.timeline-custom { max-height: 400px; overflow-y: auto; padding-right: 10px; }
.page-link { color: #059669; }
.page-item.active .page-link { background-color: #059669; border-color: #059669; color: white; }
.no-spinners {
    -moz-appearance: textfield;
    appearance: textfield;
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
.no-spinners::-webkit-outer-spin-button,
.no-spinners::-webkit-inner-spin-button {
    -webkit-appearance: none;
    appearance: none;
    margin: 0;
}
.hide-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.hide-scrollbar::-webkit-scrollbar {
    display: none;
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
</style>
