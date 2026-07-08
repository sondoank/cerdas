<script setup>
import InventoryTabs from './Components/InventoryTabs.vue';
import { Head, Link, useForm, usePage } from "@inertiajs/vue3";
import MainLayout from '@/Layouts/MainLayout.vue';
import VueFeather from 'vue-feather';
import { defineProps, ref, computed, watch } from 'vue';
import Swal from 'sweetalert2';
import CustomDropdown from './Components/CustomDropdown.vue';
import BarcodeScanner from '@/Components/BarcodeScanner.vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    transactions: Object,
    products: Array,
    filters: Object
});

const search = ref(props.filters?.search || '');
const type = ref(props.filters?.type || '');
const perPage = ref(props.filters?.per_page || 15);

const applyFilters = () => {
    router.get('/inventory/transactions', {
        search: search.value,
        type: type.value,
        per_page: perPage.value
    }, { preserveState: true, preserveScroll: true });
};

const typeOptions = [
    { value: '', label: 'Semua Tipe' },
    { value: 'in', label: 'Barang Masuk (In)' },
    { value: 'out', label: 'Barang Keluar (Out)' },
    { value: 'adjustment', label: 'Opname / Penyesuaian' }
];

const perPageOptions = [
    { value: 15, label: '15 Baris' },
    { value: 50, label: '50 Baris' },
    { value: 100, label: '100 Baris' },
    { value: 500, label: '500 Baris' }
];

const isModalOpen = ref(false);
const showGuide = ref(false);
const isScannerOpen = ref(false);

const form = useForm({
    product_id: '',
    type: 'in',
    quantity: 1,
    notes: '',
    batch_number: '',
    expiry_date: ''
});

const page = usePage();
const requiresExpiry = computed(() => {
    const industryId = page.props.auth?.user?.industry_category_id;
    return [2, 4, 8].includes(parseInt(industryId));
});

const productOptions = computed(() => {
    return props.products?.map(prod => ({
        value: prod.id,
        label: `${prod.name} (SKU: ${prod.sku || '-'} | Stok: ${prod.stock})`
    })) || [];
});

const submitTransaction = () => {
    form.post('/inventory/transactions', {
        preserveScroll: true,
        onSuccess: () => {
            isModalOpen.value = false;
            form.reset();
            if (typeof Swal !== 'undefined') Swal.fire('Berhasil', 'Transaksi berhasil dicatat', 'success');
        },
        onError: (errors) => {
            if (typeof Swal !== 'undefined' && errors.quantity) {
                Swal.fire('Gagal', errors.quantity, 'error');
            }
        }
    });
};

const handleScanResult = (sku) => {
    isScannerOpen.value = false;
    const matchedProduct = props.products.find(p => p.sku === sku);
    if (matchedProduct) {
        form.product_id = matchedProduct.id;
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Ditemukan!',
                text: `${matchedProduct.name} otomatis dipilih.`,
                icon: 'success',
                timer: 1500,
                showConfirmButton: false,
                backdrop: `rgba(0,0,0,0.4)`
            });
        }
    } else {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Tidak Ditemukan',
                text: `Produk dengan SKU ${sku} tidak ada dalam daftar.`,
                icon: 'warning',
                backdrop: `rgba(0,0,0,0.4)`
            });
        }
    }
};

const handleScanError = (err) => {
    console.error("Scanner Error:", err);
};
</script>

<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper">
        <div class="content container-fluid">
        <Head :title="__('Riwayat Transaksi Inventori')" />
            <!-- Horizontal Tabs -->
            <InventoryTabs />


        <div class="page-header mb-4">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title fw-bold text-dark">{{ __('Riwayat Transaksi') }}</h3>
                    <ul class="breadcrumb border-0 p-0 m-0 bg-transparent d-none d-md-flex">
                        <li class="breadcrumb-item"><a href="/dashboard" class="text-muted">{{ __('Dashboard') }}</a></li>
                        <li class="breadcrumb-item"><a href="/inventory" class="text-muted">{{ __('Inventori') }}</a></li>
                        <li class="breadcrumb-item active text-inv-primary">{{ __('Transaksi') }}</li>
                    </ul>
                </div>
                <div class="col-12 col-md-auto mt-3 mt-md-0">
                    <div class="d-flex justify-content-center justify-content-md-end gap-2">
                        <a href="/inventory/transactions/export" class="btn btn-light rounded-pill px-3 px-md-4 shadow-sm d-flex align-items-center transition-all hover-translate-y fw-bold border text-success">
                            <vue-feather type="download" size="16" class="me-1 me-md-2"></vue-feather>
                            <span class="small">{{ __('Download') }}</span>
                        </a>
                        <button @click="isModalOpen = true" class="btn rounded-pill px-3 px-md-4 shadow-sm d-flex align-items-center transition-all hover-translate-y text-white fw-bold border-0" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                            <vue-feather type="plus" size="16" class="me-1 me-md-2 text-white"></vue-feather>
                            <span class="small">{{ __('Catat Transaksi') }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-2 mb-4 align-items-center">
            <div class="col-12 col-md-6 col-lg-5">
                <div class="input-group shadow-sm rounded-pill overflow-hidden">
                    <span class="input-group-text bg-light border-0 text-muted px-3 rounded-start-pill"><vue-feather type="search" size="18"></vue-feather></span>
                    <input type="text" v-model="search" @keyup.enter="applyFilters" class="form-control bg-light border-0 py-2 ps-0 rounded-end-pill" :placeholder="__('Cari Nama Produk, SKU, atau Catatan...')">
                </div>
            </div>
            <div class="col-8 col-md-3 col-lg-4">
                <CustomDropdown v-model="type" :options="typeOptions" @change="applyFilters" />
            </div>
            <div class="col-4 col-md-3 col-lg-3">
                <CustomDropdown v-model="perPage" :options="perPageOptions" @change="applyFilters" />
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
                                        <th class="ps-4 text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Produk') }}</th>
                                        <th class="text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Tipe') }}</th>
                                        <th class="text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Jumlah') }}</th>
                                        <th class="text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Harga Satuan') }}</th>
                                        <th class="text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Tanggal') }}</th>
                                        <th class="pe-4 text-uppercase small fw-bold py-3" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Catatan') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-if="transactions.data && transactions.data.length > 0">
                                        <tr v-for="transaction in transactions.data" :key="transaction.id" class="transition-all">
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background-color: #d1fae5;">
                                                        <vue-feather type="package" size="20" style="color: #059669; stroke: #059669;"></vue-feather>
                                                    </div>
                                                    <div>
                                                        <h6 class="fw-bold text-dark mb-0">{{ transaction.product ? transaction.product.name : __('Produk Dihapus') }}</h6>
                                                        <span class="text-muted small">SKU: {{ transaction.product ? transaction.product.sku : '-' }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span v-if="transaction.type === 'in'" class="badge bg-success-subtle text-success px-3 py-1 rounded-pill small fw-bold">{{ __('Barang Masuk') }}</span>
                                                <span v-else-if="transaction.type === 'out'" class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill small fw-bold">{{ __('Barang Keluar') }}</span>
                                                <span v-else class="badge bg-warning-subtle text-warning px-3 py-1 rounded-pill small fw-bold">{{ __('Opname') }}</span>
                                            </td>
                                            <td class="text-dark fw-bold">
                                                <span v-if="transaction.type === 'adjustment' && transaction.quantity > 0" class="text-success">+{{ transaction.quantity }}</span>
                                                <span v-else-if="transaction.type === 'adjustment' && transaction.quantity < 0" class="text-danger">{{ transaction.quantity }}</span>
                                                <span v-else>{{ transaction.quantity }}</span>
                                            </td>
                                            <td class="text-dark">Rp {{ new Intl.NumberFormat('id-ID').format(transaction.price || 0) }}</td>
                                            <td class="text-dark">{{ new Date(transaction.transaction_date).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }) }}</td>
                                            <td class="pe-4 text-muted small">{{ transaction.notes || '-' }}</td>
                                        </tr>
                                    </template>
                                    <tr v-else>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <div class="opacity-25 mb-3">
                                                <vue-feather type="inbox" size="48"></vue-feather>
                                            </div>
                                            <p class="mb-0 small">{{ __('Belum ada riwayat transaksi.') }}</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 py-3 rounded-bottom-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Menampilkan {{ transactions.from || 0 }} sampai {{ transactions.to || 0 }} dari {{ transactions.total || 0 }} entri</span>
                            <nav v-if="transactions.links && transactions.links.length > 3">
                                <ul class="pagination pagination-sm mb-0">
                                    <li v-for="(link, index) in transactions.links" :key="index" class="page-item" :class="{ 'active': link.active, 'disabled': link.url === null }">
                                        <Link :href="link.url || '#'" class="page-link" v-html="link.label"></Link>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
        </div>
    </div>

    <!-- Edukasi & Panduan Riwayat Transaksi -->
    <div class="row mt-4 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: linear-gradient(to bottom, #059669 0%, #10b981 100px, rgba(16, 185, 129, 0.12) 150px, rgba(16, 185, 129, 0.03) 100%);">
                <div class="card-header bg-transparent border-0 p-4 d-flex justify-content-between align-items-center" 
                     data-bs-toggle="collapse" data-bs-target="#guideCollapseTransaction" aria-expanded="false" aria-controls="guideCollapseTransaction" style="cursor: pointer;">
                    <div class="d-flex align-items-center text-start">
                        <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px; flex-shrink: 0;">
                            <vue-feather type="refresh-cw" size="24" class="text-dark" style="stroke-width: 2.5px;"></vue-feather>
                        </div>
                        <div class="d-flex flex-column align-items-start justify-content-center">
                            <span class="badge rounded-1 fw-bold mb-1" style="background-color: rgba(255, 193, 7, 0.2); color: #ffc107; font-size: 10px; letter-spacing: 0.5px; padding: 4px 8px;">EDUKASI & PANDUAN</span>
                            <h5 class="fw-bolder text-warning mb-1" style="font-size: 18px; letter-spacing: -0.3px;">
                                <span class="d-none d-md-inline">Riwayat Transaksi Help Center</span>
                                <span class="d-md-none">Transaksi</span>
                            </h5>
                            <p class="text-white-50 small mb-0 d-none d-md-block" style="font-size: 13px;">Pelajari cara membaca dan mencatat lalu lintas keluar-masuk barang di gudang Anda.</p>
                        </div>
                    </div>
                    <vue-feather type="chevron-down" size="20" class="text-white-50 ms-3 flex-shrink-0"></vue-feather>
                </div>
                <div class="collapse" id="guideCollapseTransaction">
                    <div class="card-body p-4 pt-5">
                        <div class="mb-4">
                            <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                <vue-feather type="heart" size="16" class="me-2 text-danger"></vue-feather> 
                                1. Fungsi Utama &amp; Efek Otomatis (Korelasi)
                            </h6>
                            <div class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                <p class="mb-2">Halaman ini adalah <span class="badge bg-danger-light text-danger px-1 py-0 fw-bold">"Jantung"</span> dari sistem inventori. Cukup catat barang masuk/keluar di sini satu kali, maka sistem akan otomatis mengerjakan sisanya untuk Anda:</p>
                                <ul class="mb-0 ps-3">
                                    <li class="mb-1"><strong class="text-primary">Korelasi ke Produk:</strong> Stok barang di menu "Produk" akan langsung bertambah atau berkurang secara otomatis detik itu juga.</li>
                                    <li class="mb-1"><strong class="text-info">Korelasi ke Supplier:</strong> Saat mencatat "Barang Masuk" (kulakan), data akan terhubung ke profil Supplier untuk riwayat belanja Anda.</li>
                                    <li><strong class="text-warning">Korelasi ke Dashboard &amp; Laporan:</strong> Semua nilai uang dari pergerakan barang otomatis direkap menjadi grafik total aset, pengeluaran, dan HPP (Harga Pokok Penjualan) di Dashboard Anda.</li>
                                </ul>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                <vue-feather type="zap" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                2. Tombol Aksi (Kanan Atas)
                            </h6>
                            <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                <strong class="text-success">Ekspor Excel:</strong> Mengunduh semua catatan riwayat transaksi ke dalam file Excel. Sangat berguna jika Anda butuh rekapan untuk laporan bulanan atau audit pembukuan.<br>
                                <strong class="text-primary">Catat Transaksi:</strong> Formulir hijau untuk mencatat pergerakan barang secara <span class="text-info fw-bold">manual</span>. Gunakan ini jika ada barang baru tiba (masuk), barang rusak yang harus dibuang (keluar), atau saat Anda sedang mencocokkan stok (opname).
                            </p>
                        </div>
                        
                        <div class="mb-4">
                            <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                <vue-feather type="search" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                3. Area Pencarian &amp; Filter (Penyaring)
                            </h6>
                            <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                <strong class="text-indigo">Kolom Cari:</strong> Ketik nama produk, kode SKU, atau kata kunci dari catatan (misal: "rusak") untuk langsung menemukan riwayat spesifik tanpa pusing mencari.<br>
                                <strong class="text-warning">Tipe (Semua Tipe):</strong> Menyaring tampilan data. Misalnya, Anda hanya ingin mengecek daftar "Barang Masuk" saja selama bulan ini.
                            </p>
                        </div>

                        <div>
                            <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                <vue-feather type="book" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                4. Cara Membaca Tabel Riwayat
                            </h6>
                            <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                <strong class="text-purple">Tipe (Warna Label):</strong> Ini adalah indikator utama.<br>
                                • <span class="badge bg-success-subtle text-success fw-bold small">Barang Masuk (Hijau)</span> = Stok di sistem bertambah (misal: kiriman supplier).<br>
                                • <span class="badge bg-danger-subtle text-danger fw-bold small">Barang Keluar (Merah)</span> = Stok di sistem berkurang (misal: terjual manual, hilang, atau kedaluwarsa).<br>
                                • <span class="badge bg-warning-subtle text-warning fw-bold small">Opname (Kuning)</span> = Penyesuaian stok. Jika stok asli di gudang ternyata berbeda dengan komputer, ini adalah jejak saat Anda memperbaiki angkanya (koreksi manual).<br><br>
                                <strong class="text-indigo">Jumlah (Warna Angka):</strong> Angka <span class="text-success fw-bold">hijau ber-plus (+)</span> berarti penambahan barang, sedangkan angka <span class="text-danger fw-bold">merah ber-minus (-)</span> berarti pengurangan barang.<br>
                                <strong class="text-info">Catatan:</strong> Alasan mengapa barang tersebut masuk/keluar. Membaca catatan sangat penting untuk menelusuri asal-usul pergerakan barang (contoh: "Retur dari pelanggan A").
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</div>

    <!-- Scanner Modal -->
        <div v-if="isScannerOpen" class="modal-backdrop-custom d-flex align-items-center justify-content-center z-index-modal" style="z-index: 9999;">
            <div class="modal-dialog-custom zoom-in-animation" style="max-width: 450px; width: 100%;">
                <div class="modal-content-custom bg-white overflow-hidden shadow-lg border-0 rounded-4">
                    <div class="modal-header border-0 p-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                        <h6 class="fw-bold text-white mb-0 d-flex align-items-center">
                            <vue-feather type="maximize" size="18" class="me-2"></vue-feather> Scan Barcode / SKU
                        </h6>
                        <button @click="isScannerOpen = false" class="btn btn-sm text-white"><vue-feather type="x" size="18"></vue-feather></button>
                    </div>
                    <div class="modal-body p-4 bg-light">
                        <BarcodeScanner @result="handleScanResult" @error="handleScanError" />
                        <p class="text-center text-muted small mt-3 mb-0">{{ __('Arahkan kamera ke barcode produk.') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction Modal -->
        <div v-if="isModalOpen" class="modal-backdrop-custom d-flex align-items-center justify-content-center z-index-modal">
            <div class="modal-dialog-custom modal-wrapper-transition zoom-in-animation" style="max-width: 500px; width: 100%;" :class="{'modal-wrapper-shifted': showGuide}">
                
                <!-- Panduan Panel -->
                <div class="kpi-info-panel border-success" :class="{'show-info': showGuide}">
                    <div class="p-4 h-100 overflow-auto hide-scrollbar">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-success mb-0 d-flex align-items-center"><vue-feather type="info" size="16" class="me-2"></vue-feather>{{ __('Panduan Transaksi') }}</h6>
                            <button type="button" @click="showGuide = false" class="btn-close" style="font-size: 10px;"></button>
                        </div>
                        
                        <div class="mb-3 p-2 rounded shadow-sm bg-white" style="border-left:3px solid #10b981;">
                            <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="arrow-down-circle" size="12" class="text-success me-1"></vue-feather> {{ __('1. Barang Masuk (In)') }}</strong>
                            <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Gunakan saat Anda <strong>menambah stok</strong> (contoh: kulakan, suplai baru datang, retur dari pelanggan).</span>
                        </div>
                        <div class="mb-3 p-2 rounded shadow-sm bg-white" style="border-left:3px solid #dc3545;">
                            <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="arrow-up-circle" size="12" class="text-danger me-1"></vue-feather> {{ __('2. Barang Keluar (Out)') }}</strong>
                            <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Gunakan saat stok <strong>berkurang tanpa lewat kasir</strong> (contoh: barang rusak, basi, kedaluwarsa, dipakai sendiri, atau hilang). Transaksi kasir sudah otomatis mengurangi stok, jadi jangan diinput ganda di sini.</span>
                        </div>
                        <div class="mb-3 p-2 rounded shadow-sm bg-white" style="border-left:3px solid #ffc107;">
                            <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="refresh-cw" size="12" class="text-warning me-1"></vue-feather> {{ __('3. Opname (Penyesuaian)') }}</strong>
                            <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Gunakan saat stok di komputer <strong>berbeda</strong> dengan yang di gudang nyata. Anda cukup ketik <strong>jumlah asli di gudang</strong> saat ini, dan sistem yang akan menghitung selisih (kurang/lebih) secara otomatis!</span>
                        </div>
                        <div class="mb-2">
                            <strong class="d-block small text-slate-800 d-flex align-items-center"><vue-feather type="edit-3" size="12" class="text-success me-1"></vue-feather> {{ __('Catatan (Opsional)') }}</strong>
                            <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Sangat disarankan untuk diisi dengan alasan yang jelas (contoh: "Kardus penyok waktu pengiriman", "Dimakan tikus"). Ini seperti buku harian yang akan sangat berguna saat Anda mengecek riwayat gudang nanti.</span>
                        </div>
                    </div>
                </div>

                <div class="modal-content-custom bg-white overflow-hidden shadow-lg border-0 rounded-4 border-top border-4 border-success position-relative" style="z-index: 10;">
                    <div class="modal-header border-0 pb-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-success mb-0 d-flex align-items-center">
                            <vue-feather type="file-text" size="20" class="me-2"></vue-feather>
                            {{ __('Catat Transaksi Baru') }}
                        </h5>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" @click="showGuide = !showGuide" class="btn btn-sm btn-outline-success rounded-circle d-flex align-items-center justify-content-center p-0" style="width: 28px; height: 28px;" title="Panduan Form">
                                <vue-feather type="help-circle" size="14"></vue-feather>
                            </button>
                            <button @click="isModalOpen = false" class="btn btn-success-subtle rounded-circle p-2 text-success d-flex align-items-center justify-content-center"><vue-feather type="x" size="16"></vue-feather></button>
                        </div>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label small fw-bold text-success-emphasis mb-0">{{ __('Pilih Produk') }}</label>
                                    <button @click="isScannerOpen = true" type="button" class="btn btn-sm btn-light text-inv-primary border rounded-pill d-flex align-items-center gap-1 px-3 py-1 shadow-sm transition-all hover-translate-y">
                                        <vue-feather type="camera" size="14"></vue-feather> Scan Barcode
                                    </button>
                                </div>
                                <CustomDropdown v-model="form.product_id" :options="productOptions" placeholder="-- Pilih Produk --" :searchable="true" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-success-emphasis">{{ __('Tipe Transaksi') }}</label>
                                <div class="d-flex flex-column gap-2 mt-1">
                                    <div class="form-check custom-radio">
                                        <input v-model="form.type" value="in" class="form-check-input" type="radio" id="typeIn">
                                        <label class="form-check-label fw-medium text-success" for="typeIn">{{ __('Barang Masuk (In)') }}</label>
                                    </div>
                                    <div class="form-check custom-radio">
                                        <input v-model="form.type" value="out" class="form-check-input" type="radio" id="typeOut">
                                        <label class="form-check-label fw-medium text-danger" for="typeOut">{{ __('Barang Keluar (Out)') }}</label>
                                    </div>
                                    <div class="form-check custom-radio">
                                        <input v-model="form.type" value="adjustment" class="form-check-input" type="radio" id="typeAdjustment">
                                        <label class="form-check-label fw-medium text-warning" for="typeAdjustment">{{ __('Penyesuaian Fisik (Opname)') }}</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-success-emphasis">{{ form.type === 'adjustment' ? __('Stok Fisik Aktual') : __('Jumlah') }}</label>
                                <input v-model.number="form.quantity" type="number" class="form-control rounded-3 focus-ring-success no-spinners" :min="form.type === 'adjustment' ? 0 : 1" required>
                                <div v-if="form.errors.quantity" class="text-danger small mt-1">{{ form.errors.quantity }}</div>
                                <div v-if="form.type === 'adjustment'" class="text-muted small mt-1">{{ __('Sistem otomatis menghitung selisih.') }}</div>
                            </div>
                            <div class="col-md-6" v-if="requiresExpiry && form.type === 'in'">
                                <label class="form-label small fw-bold text-success-emphasis">{{ __('Batch Number') }}</label>
                                <input v-model="form.batch_number" type="text" class="form-control rounded-3 focus-ring-success" :placeholder="__('Kosongkan jika tidak ada')">
                            </div>
                            <div class="col-md-6" v-if="requiresExpiry && form.type === 'in'">
                                <label class="form-label small fw-bold text-success-emphasis">{{ __('Expired Date') }}</label>
                                <input v-model="form.expiry_date" type="date" class="form-control rounded-3 focus-ring-success">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-success-emphasis">{{ __('Catatan / Alasan (Opsional)') }}</label>
                                <textarea v-model="form.notes" class="form-control rounded-3 focus-ring-success" rows="2" :placeholder="__('Contoh: Barang dari Supplier A, Rusak, Kadaluarsa, dll')"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 pb-4 px-4 d-flex justify-content-end">
                        <button @click="isModalOpen = false" class="btn btn-light rounded-pill px-4 fw-medium">{{ __('Batal') }}</button>
                        <button @click="submitTransaction" :disabled="form.processing || !form.product_id || (form.type !== 'adjustment' && form.quantity < 1) || (form.type === 'adjustment' && form.quantity < 0)" class="btn rounded-pill px-4 fw-bold text-white border-0 shadow-sm" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                            <span v-if="form.processing" class="spinner-border spinner-border-sm me-1"></span>
                            {{ __('Simpan Transaksi') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
</template>

<style scoped>
.modal-backdrop-custom { position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 1050; overflow-y: auto; }
.z-index-modal { z-index: 1050; }
.modal-dialog-custom { width: 100%; max-width: 500px; margin: auto; }
.modal-content-custom { border-radius: 1rem; }
.zoom-in-animation { animation: zoomIn 0.2s ease-out forwards; }
@keyframes zoomIn { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }
.avatar {
    width: 40px;
    height: 40px;
}
.hover-translate-y:hover {
    transform: translateY(-3px);
}
.transition-all {
    transition: all 0.2s ease-in-out;
}
.no-spinners {
    -moz-appearance: textfield;
    appearance: textfield;
}
.no-spinners::-webkit-outer-spin-button,
.no-spinners::-webkit-inner-spin-button {
    -webkit-appearance: none;
    appearance: none;
    margin: 0;
}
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
