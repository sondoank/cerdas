<script setup>
import InventoryTabs from './Components/InventoryTabs.vue';
import { Head, usePage, router } from "@inertiajs/vue3";
import MainLayout from '@/Layouts/MainLayout.vue';
import VueFeather from 'vue-feather';
import Swal from 'sweetalert2';
import axios from 'axios';

const __ = (key) => {
    const page = usePage();
    const translations = page.props.translations || {};
    return translations[key] || key;
};

import { ref, computed } from 'vue';

const props = defineProps({
    deadStock: Array,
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

const filteredDeadStock = computed(() => {
    let result = props.deadStock || [];
    if (search.value) {
        const q = search.value.toLowerCase();
        result = result.filter(item => 
            item.name.toLowerCase().includes(q) || 
            (item.sku && item.sku.toLowerCase().includes(q))
        );
    }
    return result;
});

const totalPages = computed(() => Math.ceil(filteredDeadStock.value.length / perPage.value));

const paginatedDeadStock = computed(() => {
    const start = (currentPage.value - 1) * perPage.value;
    return filteredDeadStock.value.slice(start, start + perPage.value);
});

const goToPage = (page) => {
    if (page >= 1 && page <= totalPages.value) {
        currentPage.value = page;
    }
};

const isPromoModalOpen = ref(false);
const showPromoGuide = ref(false);
const activePromoTab = ref('strategy');
const currentPromoData = ref(null);
const currentPromoItem = ref(null);

const copyToClipboard = (text) => {
    navigator.clipboard.writeText(text).then(() => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Tersalin!',
                text: 'Teks promosi telah disalin ke clipboard.',
                timer: 1500,
                showConfirmButton: false
            });
        }
    });
};

const generateDeadStockPromo = (item) => {
    Swal.fire({
        title: 'Merancang Promosi AI...',
        text: 'AI sedang merancang strategi bundling dan copywriting multi-channel untuk produk ini.',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    axios.post(route('inventory.products.generate_dead_stock_promo'), {
        product_name: item.name,
        sku: item.sku,
        stock: item.stock,
        price: item.price
    })
        .then(res => {
            if (res.data.success && res.data.data) {
                Swal.close();
                currentPromoData.value = res.data.data;
                currentPromoItem.value = item;
                activePromoTab.value = 'strategy';
                isPromoModalOpen.value = true;
            } else {
                throw new Error(res.data.message || 'Gagal membuat kampanye.');
            }
        })
        .catch(err => {
            Swal.fire({
                icon: 'error',
                title: 'Gagal Membuat Kampanye',
                text: err.response?.data?.message || err.message,
                confirmButtonColor: '#059669'
            });
        });
};
</script>

<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper">
        <div class="content container-fluid">
            <Head title="Promosi AI" />

            
            <!-- Horizontal Tabs -->
            <InventoryTabs />

            <!-- Page Header -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-inv-subtle p-2 rounded-3 text-inv-primary d-flex align-items-center justify-content-center">
                                <vue-feather type="zap" size="24"></vue-feather>
                            </div>
                            <div>
                                <h3 class="page-title fw-bold text-dark mb-0">{{ __('Promosi & Kampanye AI') }}</h3>
                                <ul class="breadcrumb bg-transparent p-0 m-0 mt-1 small d-none d-md-flex">
                                    <li class="breadcrumb-item text-muted">{{ __('Gudang & Manufaktur') }}</li>
                                    <li class="breadcrumb-item active text-inv-primary fw-medium">{{ __('Promosi AI') }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

                <!-- AI Dead Stock & Campaign Generator Panel -->
                <div class="row mb-4 animate__animated animate__fadeIn">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                            <div class="d-flex align-items-start align-items-md-center justify-content-between mb-4 flex-column flex-md-row gap-2">
                                <div class="d-flex align-items-start align-items-md-center">
                                    <div class="p-2 rounded-circle me-3 d-none d-md-flex align-items-center justify-content-center animate__animated animate__pulse animate__infinite animate__slow bg-danger-subtle"
                                        style="width: 42px; height: 42px; flex-shrink: 0;">
                                        <vue-feather type="trending-down" size="20" class="text-danger"></vue-feather>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold text-dark mb-1">🪄 <span class="d-none d-md-inline">{{ __('Rekomendasi Kampanye AI (Dead Stock)') }}</span><span class="d-md-none">{{ __('Kampanye AI (Dead Stock)') }}</span></h5>
                                        <p class="small mb-2 mb-md-0 text-muted">{{
                                            __('Deteksi otomatis produk dengan 0 mutasi penjualan dalam 60 hari terakhir. Luncurkan promo bundling/diskon instan via WhatsApp Blast untuk mengosongkan gudang.') }}</p>
                                    </div>
                                </div>
                                <span class="badge rounded-pill px-3 py-2 py-md-1.5 fw-bold bg-danger-subtle text-danger border-0 align-self-start align-self-md-auto"
                                    style="font-size: 11px;">
                                    ⚡ AI Booster Active
                                </span>
                            </div>

                            <div class="row mb-4 align-items-center">
                                <div class="col-12 col-md-6 col-lg-5 mb-3 mb-md-0">
                                    <div class="input-group shadow-sm rounded-pill overflow-hidden">
                                        <span class="input-group-text bg-white border-end-0 pe-2">
                                            <vue-feather type="search" size="18" class="text-muted"></vue-feather>
                                        </span>
                                        <input type="text" class="form-control border-start-0 ps-1" :placeholder="__('Cari Nama Produk / SKU...')" v-model="search">
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-7 d-flex justify-content-md-end justify-content-between align-items-center gap-2">
                                    <div class="d-flex align-items-center gap-2 bg-white px-3 py-1.5 rounded-pill shadow-sm border">
                                        <span class="text-muted small fw-medium">{{ __('Tampil') }}</span>
                                        <div class="position-relative custom-per-page-dropdown">
                                            <button @click="isPerPageDropdownOpen = !isPerPageDropdownOpen" class="btn btn-sm btn-white border-0 fw-bold text-dark p-0 d-flex align-items-center gap-1 shadow-none" type="button">
                                                {{ perPage }} <vue-feather :type="isPerPageDropdownOpen ? 'chevron-up' : 'chevron-down'" size="14"></vue-feather>
                                            </button>
                                            <ul v-if="isPerPageDropdownOpen" class="dropdown-menu show position-absolute border-0 shadow rounded-3 p-1 m-0" style="min-width: 80px; top: 120%; left: 50%; transform: translateX(-50%); z-index: 1050;">
                                                <li v-for="option in perPageOptions" :key="option">
                                                    <a class="dropdown-item fw-medium small rounded-2 px-3 py-1 cursor-pointer transition-all" 
                                                       :class="{'bg-inv-primary text-white': perPage === option, 'text-dark hover-bg-light': perPage !== option}" 
                                                       @click="perPage = option; currentPage = 1; isPerPageDropdownOpen = false;">
                                                        {{ option }}
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <span class="text-muted small fw-medium">{{ __('Baris') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive rounded-0 rounded-md-3 border border-start-0 border-end-0 border-md mx-n4 mx-md-0">
                                <table class="table table-hover align-middle mb-0 bg-white">
                                    <thead style="border-bottom: 2px solid #d1fae5;">
                                        <tr style="--bs-table-bg: #ecfdf5; background-color: #ecfdf5;">
                                            <th class="py-3 px-4 border-0 fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">
                                                <span class="inv-tooltip-header" style="color: #065f46;"
                                                    title="Daftar produk yang penjualannya sangat lambat atau tidak terjual sama sekali.">
                                                    {{ __('Produk Lambat') }} <span class="inv-tooltip-badge" style="border-color: #065f46; color: #065f46;">?</span>
                                                </span>
                                            </th>
                                            <th class="py-3 px-3 border-0 fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">SKU</th>
                                            <th class="py-3 px-3 border-0 text-center fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Stok Aktif') }}</th>
                                            <th class="py-3 px-3 border-0 text-center fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Harga Jual') }}</th>
                                            <th class="py-3 px-3 border-0 text-center fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">
                                                <span class="inv-tooltip-header" style="color: #065f46;"
                                                    title="Jumlah hari produk mengendap di dalam gudang tanpa ada transaksi penjualan atau keluar (outbound) sama sekali.">
                                                    {{ __('Hari Tidak Terjual') }} <span
                                                        class="inv-tooltip-badge" style="border-color: #065f46; color: #065f46;">?</span>
                                                </span>
                                            </th>
                                            <th class="py-3 px-3 border-0 text-center fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Lokasi Gudang') }}</th>
                                            <th class="py-3 px-4 border-0 text-end fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Pemasaran AI') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="item in paginatedDeadStock" :key="item.id" class="border-bottom border-light-subtle">
                                            <td class="py-3 px-4 border-0">
                                                <span class="fw-bold text-dark d-block">{{ item.name }}</span>
                                            </td>
                                            <td class="py-3 px-3 border-0">
                                                <span
                                                    class="badge bg-light text-dark border rounded-pill px-2.5 py-1">{{
                                                    item.sku }}</span>
                                            </td>
                                            <td
                                                class="py-3 px-3 border-0 text-center text-dark font-monospace fw-bold">
                                                {{ item.stock }} {{ item.unit }}
                                            </td>
                                            <td
                                                class="py-3 px-3 border-0 text-center text-dark font-monospace fw-bold">
                                                Rp {{ new Intl.NumberFormat('id-ID').format(item.price) }}
                                            </td>
                                            <td
                                                class="py-3 px-3 border-0 text-center font-monospace text-danger fw-extrabold">
                                                ⚠️ {{ item.days_inactive }} {{ __('hari') }}
                                            </td>
                                            <td class="py-3 px-3 border-0 text-center">
                                                <span
                                                    class="badge bg-light text-dark px-3 py-1 rounded-pill small fw-bold border">
                                                    📍 {{ __(item.warehouse_location) }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 border-0 text-end">
                                                <button @click="generateDeadStockPromo(item)"
                                                    class="btn btn-xs rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1 transition-all border-0 bg-danger text-white hover-opacity-100"
                                                    title="Gunakan AI untuk merancang strategi promosi diskon / paket penjualan bundling kreatif untuk menghabiskan stok mati ini.">
                                                    🪄 {{ __('Bikin Draf Promo AI') }}
                                                </button>
                                            </td>
                                        </tr>
                                        <tr v-if="!paginatedDeadStock || paginatedDeadStock.length === 0">
                                            <td colspan="7" class="text-center py-5 text-muted border-0">
                                                🎉 {{ __('Hebat! Tidak ada produk dengan kategori stok mati atau tidak ditemukan.') }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="card-footer bg-white border-0 py-3 mt-3 rounded-bottom-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="small text-muted fw-medium">
                                        {{ __('Menampilkan') }} <span class="fw-bold text-dark">{{ filteredDeadStock.length > 0 ? ((currentPage - 1) * perPage) + 1 : 0 }}</span>
                                        {{ __('sampai') }} <span class="fw-bold text-dark">{{ Math.min(currentPage * perPage, filteredDeadStock.length) }}</span>
                                        {{ __('dari') }} <span class="fw-bold text-dark">{{ filteredDeadStock.length }}</span> {{ __('data') }}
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
                
                <!-- Edukasi & Panduan Promosi AI -->
                <div class="row mt-4 mb-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: linear-gradient(to bottom, #059669 0%, #10b981 100px, rgba(16, 185, 129, 0.12) 150px, rgba(16, 185, 129, 0.03) 100%);">
                            <div class="card-header bg-transparent border-0 p-4 d-flex justify-content-between align-items-center" 
                                 data-bs-toggle="collapse" data-bs-target="#guideCollapsePromo" aria-expanded="false" aria-controls="guideCollapsePromo" style="cursor: pointer;">
                                <div class="d-flex align-items-center text-start">
                                    <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px; flex-shrink: 0;">
                                        <vue-feather type="trending-up" size="24" class="text-dark" style="stroke-width: 2.5px;"></vue-feather>
                                    </div>
                                    <div class="d-flex flex-column align-items-start justify-content-center">
                                        <span class="badge rounded-1 fw-bold mb-1" style="background-color: rgba(255, 193, 7, 0.2); color: #ffc107; font-size: 10px; letter-spacing: 0.5px; padding: 4px 8px;">EDUKASI & PANDUAN</span>
                                        <h5 class="fw-bolder text-warning mb-1" style="font-size: 18px; letter-spacing: -0.3px;">
                                            <span class="d-none d-md-inline">Promosi & Kampanye AI Help Center</span>
                                            <span class="d-md-none">Promosi</span>
                                        </h5>
                                        <p class="text-white-50 small mb-0 d-none d-md-block" style="font-size: 13px;">Pelajari cara cerdas menghabiskan stok mati menggunakan asisten AI otomatis.</p>
                                    </div>
                                </div>
                                <vue-feather type="chevron-down" size="20" class="text-white-50 ms-3 flex-shrink-0"></vue-feather>
                            </div>
                            <div class="collapse" id="guideCollapsePromo">
                                <div class="card-body p-4 pt-5">
                                    <div class="mb-4">
                                        <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                            <vue-feather type="alert-triangle" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                            1. Apa itu Dead Stock (Stok Mati)?
                                        </h6>
                                        <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                            Ini adalah barang-barang yang sudah <strong class="text-danger fw-bold">mengendap lama di gudang</strong> (lebih dari 60 hari) dan sama sekali tidak ada yang laku terjual. Semakin lama barang diam, semakin banyak uang Anda yang tertahan (mandek). Sistem ini <span class="badge bg-danger-light text-danger px-1 py-0 fw-bold">otomatis melacak</span> dan memunculkan barang-barang tersebut agar segera Anda tindak lanjuti!
                                        </p>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                            <vue-feather type="pie-chart" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                            2. Membaca Informasi Tabel
                                        </h6>
                                        <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                            <strong class="text-primary">Stok Aktif &amp; Harga Jual:</strong> Memperlihatkan sisa fisik barang di gudang beserta nilainya. Jika dikalikan, angka ini adalah potensi jumlah modal Anda yang sedang "mati" tertahan.<br>
                                            <strong class="text-danger">Hari Tidak Terjual (Angka Merah ⚠️):</strong> Jumlah hari barang tersebut "menganggur" tanpa ada transaksi keluar sedikitpun. Ini adalah pengingat darurat (lampu kuning) untuk segera melakukan promosi cuci gudang.
                                        </p>
                                    </div>
    
                                    <div>
                                        <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                            <vue-feather type="zap" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                            3. Keajaiban Tombol "Bikin Draf Promo AI"
                                        </h6>
                                        <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                            Ini adalah <span class="text-success fw-bold">asisten pemasaran pribadi Anda!</span> Jika Anda bingung memikirkan cara menjual stok mati tersebut, cukup klik tombol merah <strong class="text-danger">🪄 Bikin Draf Promo AI</strong>. <br>
                                            Sistem kecerdasan buatan (AI) akan secara otomatis <strong class="text-purple">memikirkan ide promosi kreatif</strong> untuk Anda, seperti merancang paket diskon khusus (bundling) atau merangkai kata-kata iklan jualan (copywriting) yang memikat pelanggan. <span class="text-warning fw-bold">Menyulap stok mati menjadi perputaran uang kembali hanya dengan satu klik!</span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

        </div>
    </div>

        <!-- AI Promo Modal -->
        <div v-if="isPromoModalOpen" class="modal-backdrop-custom d-flex align-items-center justify-content-center z-index-modal" style="z-index: 1060;">
            <div class="modal-dialog-custom modal-wrapper-transition zoom-in-animation" style="max-width: 800px; width: 100%;" :class="{'modal-wrapper-shifted': showPromoGuide}">
                
                <!-- Panduan Panel -->
                <div class="kpi-info-panel border-success" :class="{'show-info': showPromoGuide}">
                    <div class="p-4 h-100 overflow-auto hide-scrollbar">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-success mb-0 d-flex align-items-center"><vue-feather type="info" size="16" class="me-2"></vue-feather>{{ __('Panduan Promosi AI') }}</h6>
                            <button type="button" @click="showPromoGuide = false" class="btn-close" style="font-size: 10px;"></button>
                        </div>
                        
                        <div class="mb-3 p-2 rounded shadow-sm bg-white" style="border-left:3px solid #0d6efd;">
                            <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="target" size="12" class="text-primary me-1"></vue-feather> {{ __('1. Tab Strategi') }}</strong>
                            <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Di sini AI (Kecerdasan Buatan) bertindak sebagai konsultan bisnis Anda. AI akan memikirkan <strong>Ide Bundling</strong> (paket gabungan dengan produk lain agar cepat laku), menghitung <strong>Diskon Optimal</strong>, menebak <strong>Target Pembeli</strong>, dan memprediksi penjualan Anda ke depan.</span>
                        </div>
                        <div class="mb-3 p-2 rounded shadow-sm bg-white" style="border-left:3px solid #10b981;">
                            <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="message-circle" size="12" class="text-success me-1"></vue-feather> {{ __('2. Tab WhatsApp') }}</strong>
                            <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Berisi draf tulisan promosi (*copywriting*) dengan gaya bahasa santai dan personal khas WA. Anda tinggal <em>copy-paste</em> (salin) lalu sebar ke grup pelanggan!</span>
                        </div>
                        <div class="mb-3 p-2 rounded shadow-sm bg-white" style="border-left:3px solid #dc3545;">
                            <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="instagram" size="12" class="text-danger me-1"></vue-feather> {{ __('3. Tab Sosmed') }}</strong>
                            <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Berisi *caption* kekinian yang sudah dilengkapi dengan *hashtag* (tagar). Sangat cocok dipakai kalau Anda mau jualan di postingan Instagram, Facebook, atau Tiktok.</span>
                        </div>
                        <div class="mb-2">
                            <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="mail" size="12" class="text-warning me-1"></vue-feather> {{ __('4. Tab Email') }}</strong>
                            <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Berisi draf surat penawaran bersampul formal. Sangat pas dipakai jika pembeli target Anda adalah instansi, sekolahan, perkantoran, atau perusahaan (B2B).</span>
                        </div>
                    </div>
                </div>

                <div class="modal-content-custom bg-white overflow-hidden shadow-lg border-0 rounded-4 position-relative" style="z-index: 10;">
                    <div class="modal-header border-0 p-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                        <div>
                            <h5 class="fw-bold text-white mb-1 d-flex align-items-center">
                                <vue-feather type="zap" size="20" class="me-2 text-warning"></vue-feather> Strategi Promosi AI
                            </h5>
                            <p class="mb-0 text-white opacity-75 small">Untuk produk: <strong>{{ currentPromoItem?.name }}</strong></p>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" @click="showPromoGuide = !showPromoGuide" class="btn btn-sm btn-outline-light rounded-circle d-flex align-items-center justify-content-center p-0" style="width: 28px; height: 28px; border-color: rgba(255,255,255,0.5);" title="Panduan AI">
                                <vue-feather type="help-circle" size="14"></vue-feather>
                            </button>
                            <button @click="isPromoModalOpen = false" class="btn btn-sm text-white opacity-75 hover-opacity-100">
                                <vue-feather type="x" size="24"></vue-feather>
                            </button>
                        </div>
                    </div>
                    
                    <div class="modal-body p-0">
                        <ul class="nav nav-tabs nav-fill border-bottom-0 bg-light pt-2 px-3" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-bold border-0 border-bottom border-3" :class="activePromoTab === 'strategy' ? 'active border-success text-success bg-white' : 'border-transparent text-muted'" @click="activePromoTab = 'strategy'" type="button">
                                    <vue-feather type="target" size="16" class="me-1 mb-1"></vue-feather> Strategi
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-bold border-0 border-bottom border-3" :class="activePromoTab === 'whatsapp' ? 'active border-success text-success bg-white' : 'border-transparent text-muted'" @click="activePromoTab = 'whatsapp'" type="button">
                                    <vue-feather type="message-circle" size="16" class="me-1 mb-1"></vue-feather> WhatsApp
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-bold border-0 border-bottom border-3" :class="activePromoTab === 'sosmed' ? 'active border-success text-success bg-white' : 'border-transparent text-muted'" @click="activePromoTab = 'sosmed'" type="button">
                                    <vue-feather type="instagram" size="16" class="me-1 mb-1"></vue-feather> Sosmed
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-bold border-0 border-bottom border-3" :class="activePromoTab === 'email' ? 'active border-success text-success bg-white' : 'border-transparent text-muted'" @click="activePromoTab = 'email'" type="button">
                                    <vue-feather type="mail" size="16" class="me-1 mb-1"></vue-feather> Email
                                </button>
                            </li>
                        </ul>

                        <div class="p-4" style="max-height: 60vh; overflow-y: auto;" v-if="currentPromoData">
                            
                            <!-- STRATEGY TAB -->
                            <div v-if="activePromoTab === 'strategy'" class="animation-fade-in">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="p-3 bg-primary bg-opacity-10 rounded-3 border border-primary border-opacity-25 h-100">
                                            <div class="d-flex align-items-center mb-2">
                                                <vue-feather type="package" size="18" class="text-primary me-2"></vue-feather>
                                                <h6 class="fw-bold text-primary mb-0">Ide Bundling Pintar</h6>
                                            </div>
                                            <p class="small text-dark mb-0">{{ currentPromoData.strategy?.bundling_idea || '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 rounded-3 border h-100" style="background-color: #ecfdf5; border-color: #a7f3d0 !important;">
                                            <div class="d-flex align-items-center mb-2">
                                                <vue-feather type="tag" size="18" class="text-success me-2"></vue-feather>
                                                <h6 class="fw-bold text-success mb-0">Diskon Optimal</h6>
                                            </div>
                                            <p class="small text-dark mb-0">{{ currentPromoData.strategy?.dynamic_discount || '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 bg-warning bg-opacity-10 rounded-3 border border-warning border-opacity-25 h-100">
                                            <div class="d-flex align-items-center mb-2">
                                                <vue-feather type="users" size="18" class="text-warning me-2"></vue-feather>
                                                <h6 class="fw-bold text-warning mb-0">Target Audiens</h6>
                                            </div>
                                            <p class="small text-dark mb-0">{{ currentPromoData.strategy?.target_audience || '-' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="p-3 bg-danger bg-opacity-10 rounded-3 border border-danger border-opacity-25 h-100">
                                            <div class="d-flex align-items-center mb-2">
                                                <vue-feather type="trending-up" size="18" class="text-danger me-2"></vue-feather>
                                                <h6 class="fw-bold text-danger mb-0">Prediksi Penjualan</h6>
                                            </div>
                                            <p class="small text-dark mb-0">{{ currentPromoData.strategy?.predictive_impact || '-' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- WHATSAPP TAB -->
                            <div v-if="activePromoTab === 'whatsapp'" class="animation-fade-in">
                                <div class="bg-light rounded-3 p-3 border mb-3 font-monospace small text-dark" style="white-space: pre-wrap;">{{ currentPromoData.copywriting?.whatsapp || '-' }}</div>
                                <div class="d-flex justify-content-end gap-2">
                                    <button @click="copyToClipboard(currentPromoData.copywriting?.whatsapp)" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold d-flex align-items-center">
                                        <vue-feather type="copy" size="14" class="me-1"></vue-feather> Salin Teks
                                    </button>
                                </div>
                            </div>

                            <!-- SOSMED TAB -->
                            <div v-if="activePromoTab === 'sosmed'" class="animation-fade-in">
                                <div class="bg-light rounded-3 p-3 border mb-3 font-monospace small text-dark" style="white-space: pre-wrap;">{{ currentPromoData.copywriting?.social_media || '-' }}</div>
                                <div class="d-flex justify-content-end gap-2">
                                    <button @click="copyToClipboard(currentPromoData.copywriting?.social_media)" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold d-flex align-items-center">
                                        <vue-feather type="copy" size="14" class="me-1"></vue-feather> Salin Teks
                                    </button>
                                </div>
                            </div>

                            <!-- EMAIL TAB -->
                            <div v-if="activePromoTab === 'email'" class="animation-fade-in">
                                <div class="bg-light rounded-3 p-3 border mb-3 font-monospace small text-dark" style="white-space: pre-wrap;">{{ currentPromoData.copywriting?.email || '-' }}</div>
                                <div class="d-flex justify-content-end gap-2">
                                    <button @click="copyToClipboard(currentPromoData.copywriting?.email)" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold d-flex align-items-center">
                                        <vue-feather type="copy" size="14" class="me-1"></vue-feather> Salin Teks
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
.modal-backdrop-custom { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); overflow-y: auto; }
.z-index-modal { z-index: 1050; }
.modal-dialog-custom { margin: auto; }
.modal-content-custom { border-radius: 1rem; }
.zoom-in-animation { animation: zoomIn 0.2s ease-out forwards; }
@keyframes zoomIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
.animation-fade-in { animation: fadeIn 0.3s ease-in-out forwards; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
.hover-opacity-100:hover { opacity: 1 !important; }
.nav-link { transition: all 0.2s ease-in-out; }
.page-link { color: #059669; }
.page-item.active .page-link { background-color: #059669; border-color: #059669; color: white; }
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
