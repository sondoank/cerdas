<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import axios from 'axios';

const __ = (key) => usePage().props.translations ? usePage().props.translations[key] || key : key;

const props = defineProps({
    assets: Array,
    stats: Object,
    tab: {
        type: String,
        default: 'dashboard'
    },
    allMaintenanceLogs: {
        type: Array,
        default: () => []
    },
    allAssignmentLogs: {
        type: Array,
        default: () => []
    },
    employees: {
        type: Array,
        default: () => []
    },
    assetSettings: Object
});

const purchaseDay = ref('');
const purchaseMonth = ref('');
const purchaseYear = ref('');

const years = computed(() => {
    const currentYear = new Date().getFullYear();
    const arr = [];
    for (let i = currentYear; i >= currentYear - 40; i--) {
        arr.push(i);
    }
    return arr;
});

const defaultCategories = [
    "IT & Elektronik",
    "Kendaraan",
    "Mesin Produksi",
    "Furnitur & Inventaris",
    "Properti & Tanah",
    "Lainnya"
];

const uniqueCategories = computed(() => {
    const categories = new Set(defaultCategories);
    if (props.assets) {
        props.assets.forEach(asset => {
            if (asset.category && asset.category.trim() !== '') {
                categories.add(asset.category);
            }
        });
    }
    return Array.from(categories);
});

const displayAssignmentLogs = computed(() => {
    if (props.allAssignmentLogs && props.allAssignmentLogs.length > 0) {
        return props.allAssignmentLogs;
    }
    
    return [
        {
            id: 'dummy1',
            asset: { name: 'Laptop ASUS ROG Strix' },
            assigned_to: 'Budi Santoso (Tim IT)',
            date_assigned: '2026-05-10',
            date_returned: null,
            notes: 'Serah terima unit baru untuk keperluan render grafis'
        },
        {
            id: 'dummy2',
            asset: { name: 'Printer Epson L3210' },
            assigned_to: 'Siti Rahma (HRD)',
            date_assigned: '2026-06-01',
            date_returned: '2026-06-15',
            notes: 'Peminjaman sementara karena printer divisi rusak'
        },
        {
            id: 'dummy3',
            asset: { name: 'Kamera DSLR Sony A7IV' },
            assigned_to: 'Agus Pratama (Marketing)',
            date_assigned: '2026-07-02',
            date_returned: null,
            notes: 'Untuk dokumentasi event pameran akhir bulan'
        }
    ];
});

const displayMaintenanceLogs = computed(() => {
    if (props.allMaintenanceLogs && props.allMaintenanceLogs.length > 0) {
        return props.allMaintenanceLogs;
    }
    
    return [
        {
            id: 'dummy1',
            asset: { name: 'Mobil Operasional Avanza' },
            maintenance_date: '2026-04-12',
            description: 'Ganti oli rutin dan servis berkala 10.000 KM',
            cost: 850000,
            notes: 'Dilakukan di bengkel resmi Toyota'
        },
        {
            id: 'dummy2',
            asset: { name: 'AC Daikin 2 PK (Ruang Meeting)' },
            maintenance_date: '2026-05-20',
            description: 'Cuci AC dan tambah freon',
            cost: 250000,
            notes: 'Jadwal rutin per 3 bulan'
        },
        {
            id: 'dummy3',
            asset: { name: 'Mesin Fotokopi Fuji Xerox' },
            maintenance_date: '2026-07-01',
            description: 'Perbaikan roller penarik kertas macet',
            cost: 1200000,
            notes: 'Teknisi datang ke kantor, perbaikan memakan waktu 2 jam'
        }
    ];
});

watch([purchaseDay, purchaseMonth, purchaseYear], ([day, month, year]) => {
    if (day && month && year) {
        const formattedDay = day.toString().padStart(2, '0');
        const formattedMonth = month.toString().padStart(2, '0');
        form.purchase_date = `${year}-${formattedMonth}-${formattedDay}`;
    } else {
        form.purchase_date = '';
    }
});

const isModalOpen = ref(false);
const showAssetFormGuide = ref(false);
const isEditMode = ref(false);
const editingId = ref(null);
const selectedAssets = ref([]);

const toggleSelectAll = (e) => {
    if (e.target.checked) {
        selectedAssets.value = props.assets.map(a => a.id);
    } else {
        selectedAssets.value = [];
    }
};

const printSelectedLabels = () => {
    let url = route('asset.print.label');
    if (selectedAssets.value.length > 0) {
        url += '?ids=' + selectedAssets.value.join(',');
    } else {
        Swal.fire({
            title: __('Cetak Semua?'),
            text: __('Anda tidak memilih aset apapun. Cetak SEMUA label?'),
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: __('Ya, Cetak Semua'),
            cancelButtonText: __('Batal')
        }).then((result) => {
            if (result.isConfirmed) {
                window.open(url, '_blank');
            }
        });
        return;
    }
    window.open(url, '_blank');
};

const isPredicting = ref(false);
const predictSalvageValue = async () => {
    if (!form.name || !form.category || !form.purchase_price || !form.estimated_life_months) {
        Swal.fire(__('Oops!'), __('Mohon isi Nama, Kategori, Harga Beli, dan Umur Ekonomis terlebih dahulu agar AI bisa memprediksi dengan akurat.'), 'warning');
        return;
    }
    
    const result = await Swal.fire({
        title: __('Tanya Asisten AI? 🤖'),
        text: __('Fitur kalkulasi otomatis ini akan memotong saldo Anda sebesar Rp 100. Lanjutkan proses?'),
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0ea5e9',
        cancelButtonColor: '#64748b',
        confirmButtonText: __('Ya, Hitung (Rp 100)'),
        cancelButtonText: __('Batal')
    });

    if (!result.isConfirmed) {
        return;
    }
    
    isPredicting.value = true;
    try {
        const response = await axios.post('/asset/predict-salvage', {
            name: form.name,
            category: form.category,
            purchase_price: form.purchase_price,
            estimated_life_months: form.estimated_life_months
        });
        
        if (response.data && response.data.predicted_value !== undefined) {
            form.salvage_value = response.data.predicted_value;
            Swal.fire({
                title: __('Prediksi AI Berhasil 🤖'),
                text: response.data.reason || __('Nilai residu berhasil diestimasi.'),
                icon: 'success'
            });
        } else {
            throw new Error("Format respons tidak sesuai");
        }
    } catch (error) {
        console.error("AI Error:", error.response || error);
        const errMsg = error.response?.data?.error || error.response?.data?.message || error.message;
        Swal.fire(__('Gagal!'), __('Terjadi kesalahan: ') + errMsg, 'error');
    } finally {
        isPredicting.value = false;
    }
};

const form = useForm({
    name: '',
    brand: '',
    location: '',
    category: 'IT & Elektronik',
    condition: 'Baik',
    purchase_date: '',
    purchase_price: 0,
    estimated_life_months: 12,
    salvage_value: 0,
    warranty_months: 0,
    assigned_to: '',
    notes: '',
    photo: null,
    receipt: null,
    qty: 1,
    status: 'Aktif'
});

const isScanningReceipt = ref(false);
const receiptScanInput = ref(null);

const showAssignmentModal = ref(false);
const selectedAssetForAssignment = ref(null);
const assignmentForm = useForm({
    assigned_to: '',
    date_assigned: '',
    date_returned: '',
    notes: ''
});

const showMaintenanceModal = ref(false);
const selectedAssetForMaintenance = ref(null);
const maintenanceForm = useForm({
    maintenance_date: '',
    description: '',
    cost: 0,
    notes: '',
    update_condition: ''
});

const showGuideDashboard = ref(false);
const showGuideMaster = ref(false);
const showGuideAssignment = ref(false);
const showGuideMaintenance = ref(false);
const showGuideSettings = ref(false);
const isPredictingMaintenance = ref(false);
const isPredictingMarketValue = ref(false);

const settingsForm = useForm({
    qr_security_level: props.assetSettings?.qr_security_level || 'public',
    qr_global_pin: props.assetSettings?.qr_global_pin || ''
});

const saveSettings = () => {
    settingsForm.post(route('asset.settings.update'), {
        preserveScroll: true,
        onSuccess: () => {
            Swal.fire({
                icon: 'success',
                title: __('Berhasil!'),
                text: __('Pengaturan Manajemen Aset berhasil disimpan.'),
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
};

// Filter & Pagination Logic
const searchQuery = ref('');
const filterCategory = ref('');
const filterCondition = ref('');
const itemsPerPage = ref(10);
const currentPage = ref(1);

const filteredAssets = computed(() => {
    let result = props.assets || [];
    
    // Search Filter
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        result = result.filter(asset => 
            (asset.name && asset.name.toLowerCase().includes(query)) ||
            (asset.asset_code && asset.asset_code.toLowerCase().includes(query))
        );
    }
    
    // Category Filter
    if (filterCategory.value) {
        result = result.filter(asset => asset.category === filterCategory.value);
    }
    
    // Condition Filter
    if (filterCondition.value) {
        result = result.filter(asset => asset.condition === filterCondition.value);
    }
    
    return result;
});

const totalPages = computed(() => Math.ceil(filteredAssets.value.length / itemsPerPage.value) || 1);

const paginatedAssets = computed(() => {
    const start = (currentPage.value - 1) * itemsPerPage.value;
    const end = start + itemsPerPage.value;
    return filteredAssets.value.slice(start, end);
});

const nextPage = () => { if (currentPage.value < totalPages.value) currentPage.value++; };
const prevPage = () => { if (currentPage.value > 1) currentPage.value--; };

watch([searchQuery, filterCategory, filterCondition, itemsPerPage], () => {
    currentPage.value = 1; // reset to page 1 on filter change
});

const photoPreview = ref(null);
const receiptPreview = ref(null);

const handlePhotoUpload = (e) => {
    const file = e.target.files[0];
    form.photo = file;
    if (file && file.type.startsWith('image/')) {
        photoPreview.value = URL.createObjectURL(file);
    } else {
        photoPreview.value = null;
    }
};

const handleReceiptUpload = (e) => {
    const file = e.target.files[0];
    form.receipt = file;
    if (file && file.type.startsWith('image/')) {
        receiptPreview.value = URL.createObjectURL(file);
    } else if (file && file.type === 'application/pdf') {
        receiptPreview.value = 'pdf_mode';
    } else {
        receiptPreview.value = null;
    }
};

const openCreateModal = () => {
    isEditMode.value = false;
    editingId.value = null;
    form.reset();
    photoPreview.value = null;
    receiptPreview.value = null;
    purchaseDay.value = '';
    purchaseMonth.value = '';
    purchaseYear.value = '';
    isModalOpen.value = true;
};

const openEditModal = (asset) => {
    isEditMode.value = true;
    editingId.value = asset.id;
    form.name = asset.name;
    form.brand = asset.brand || '';
    form.location = asset.location || '';
    form.category = asset.category;
    form.condition = asset.condition;
    form.purchase_date = asset.purchase_date;
    if (asset.purchase_date) {
        const parts = asset.purchase_date.split('-');
        if (parts.length === 3) {
            purchaseYear.value = parseInt(parts[0]);
            purchaseMonth.value = parseInt(parts[1]);
            purchaseDay.value = parseInt(parts[2]);
        }
    }
    form.purchase_price = asset.purchase_price;
    form.estimated_life_months = asset.estimated_life_months;
    form.salvage_value = asset.salvage_value;
    form.warranty_months = asset.warranty_months;
    form.assigned_to = asset.assigned_to;
    form.notes = asset.notes;
    form.status = asset.status || 'Aktif';
    form.photo = null;
    form.receipt = null;
    
    photoPreview.value = asset.photo_path ? `/storage/${asset.photo_path}` : null;
    receiptPreview.value = asset.receipt_path ? (asset.receipt_path.endsWith('.pdf') ? 'pdf_mode' : `/storage/${asset.receipt_path}`) : null;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
    form.reset();
    photoPreview.value = null;
    receiptPreview.value = null;
    purchaseDay.value = '';
    purchaseMonth.value = '';
    purchaseYear.value = '';
};

const submitForm = () => {
    if (isEditMode.value) {
        form.transform((data) => ({
            ...data,
            _method: 'put',
        })).post(route('asset.update', editingId.value), {
            onSuccess: () => {
                closeModal();
                Swal.fire(__('Berhasil'), __('Aset berhasil diperbarui'), 'success');
            },
            onError: (err) => {
                Swal.fire(__('Oops!'), __('Gagal menyimpan data.'), 'error');
            }
        });
    } else {
        form.transform((data) => data).post('/asset', {
            onSuccess: () => {
                Swal.fire(__('Berhasil'), __('Aset berhasil didaftarkan'), 'success');
            }
        });
    }
};

const deleteAsset = (id) => {
    Swal.fire({
        title: __('Hapus Aset?'),
        text: __('Data yang dihapus tidak bisa dikembalikan!'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: __('Ya, hapus!'),
        cancelButtonText: __('Batal')
    }).then((result) => {
        if (result.isConfirmed) {
            form.delete(`/asset/${id}`, {
                onSuccess: () => Swal.fire(__('Terhapus!'), __('Aset berhasil dihapus.'), 'success')
            });
        }
    });
};

const triggerScanReceipt = () => {
    if (receiptScanInput.value) {
        receiptScanInput.value.click();
    }
};

const handleScanReceipt = async (e) => {
    const file = e.target.files[0];
    if (!file) return;

    const result = await Swal.fire({
        title: __('AI Auto-Fill (Scan Nota) 🤖'),
        text: __('Fitur ini akan memotong saldo Anda sebesar Rp 150. Lanjutkan pemindaian?'),
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0ea5e9',
        cancelButtonColor: '#64748b',
        confirmButtonText: __('Ya, Scan (Rp 150)'),
        cancelButtonText: __('Batal')
    });

    if (!result.isConfirmed) {
        e.target.value = ''; // reset
        return;
    }

    isScanningReceipt.value = true;
    const formData = new FormData();
    formData.append('receipt', file);

    try {
        const response = await axios.post(route('asset.scan.receipt'), formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });
        
        const data = response.data;
        if (data) {
            if (data.name) form.name = data.name;
            if (data.purchase_price) form.purchase_price = data.purchase_price;
            if (data.category && uniqueCategories.value.includes(data.category)) form.category = data.category;
            if (data.warranty_months) form.warranty_months = data.warranty_months;
            if (data.sn) form.notes = (form.notes ? form.notes + '\n' : '') + 'SN: ' + data.sn;
            
            if (data.purchase_date) {
                form.purchase_date = data.purchase_date;
                const parts = data.purchase_date.split('-');
                if (parts.length === 3) {
                    purchaseYear.value = parseInt(parts[0]);
                    purchaseMonth.value = parseInt(parts[1]);
                    purchaseDay.value = parseInt(parts[2]);
                }
            }
            Swal.fire(__('Berhasil'), __('AI berhasil mengekstrak data dari nota.'), 'success');
        }
    } catch (error) {
        console.error("Scan Error:", error);
        const errMsg = error.response?.data?.error || __('Gagal memindai nota.');
        Swal.fire(__('Error'), errMsg, 'error');
    } finally {
        isScanningReceipt.value = false;
        e.target.value = ''; // reset
    }
};

const openAssignmentModal = (asset) => {
    selectedAssetForAssignment.value = asset;
    assignmentForm.reset();
    assignmentForm.date_assigned = new Date().toISOString().split('T')[0];
    showAssignmentModal.value = true;
};

const submitAssignment = () => {
    if (!selectedAssetForAssignment.value) return;
    assignmentForm.post(route('asset.assignment.store', selectedAssetForAssignment.value.id), {
        onSuccess: () => {
            showAssignmentModal.value = false;
            Swal.fire(__('Berhasil'), __('Penyerahan aset berhasil dicatat.'), 'success');
        }
    });
};

const openMaintenanceModal = (asset) => {
    selectedAssetForMaintenance.value = asset;
    maintenanceForm.reset();
    maintenanceForm.maintenance_date = new Date().toISOString().split('T')[0];
    showMaintenanceModal.value = true;
};

const submitMaintenance = () => {
    if (!selectedAssetForMaintenance.value) return;
    maintenanceForm.post(route('asset.maintenance.store', selectedAssetForMaintenance.value.id), {
        onSuccess: () => {
            showMaintenanceModal.value = false;
            Swal.fire(__('Berhasil'), __('Riwayat servis berhasil dicatat.'), 'success');
        }
    });
};

const predictMarketValue = async (asset) => {
    const result = await Swal.fire({
        title: __('Tanya AI: Harga Pasar? 🤖'),
        text: __('Fitur ini memotong saldo Rp 100 untuk menganalisa harga pasar sekunder saat ini. Lanjutkan?'),
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0ea5e9',
        cancelButtonColor: '#64748b',
        confirmButtonText: __('Ya, Cek (Rp 100)')
    });

    if (!result.isConfirmed) return;

    isPredictingMarketValue.value = true;
    try {
        const response = await axios.post(route('asset.predict.market.value'), {
            name: asset.name,
            category: asset.category,
            purchase_price: asset.purchase_price,
            purchase_date: asset.purchase_date,
            condition: asset.condition
        });
        
        Swal.fire({
            title: __('Estimasi Harga Pasar (AI)'),
            html: `<h3>Rp ${new Intl.NumberFormat('id-ID').format(response.data.market_value)}</h3>
                   <p class="text-muted mt-2">${response.data.reason}</p>`,
            icon: 'info'
        });
    } catch (error) {
        const errMsg = error.response?.data?.error || __('Gagal memprediksi harga pasar.');
        Swal.fire(__('Error'), errMsg, 'error');
    } finally {
        isPredictingMarketValue.value = false;
    }
};

const predictMaintenance = async () => {
    if (!selectedAssetForMaintenance.value) return;
    
    const result = await Swal.fire({
        title: __('Tanya AI: Kapan Servis? 🤖'),
        text: __('Fitur Predictive Maintenance ini memotong saldo Rp 150. AI akan menganalisa riwayat aset ini. Lanjut?'),
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0ea5e9',
        cancelButtonColor: '#64748b',
        confirmButtonText: __('Ya, Prediksi (Rp 150)')
    });

    if (!result.isConfirmed) return;

    isPredictingMaintenance.value = true;
    try {
        const response = await axios.post(route('asset.predict.maintenance'), {
            id: selectedAssetForMaintenance.value.id
        });
        
        Swal.fire({
            title: __('AI Predictive Maintenance'),
            html: `<div class="text-start">
                    <strong>Rekomendasi Servis:</strong> ${response.data.next_date_formatted} <br><br>
                    <strong>Analisa:</strong> ${response.data.recommendation} <br><br>
                    <strong>Estimasi Biaya:</strong> Rp ${new Intl.NumberFormat('id-ID').format(response.data.estimated_cost)}
                   </div>`,
            icon: 'warning'
        });
    } catch (error) {
        const errMsg = error.response?.data?.error || __('Gagal memprediksi maintenance.');
        Swal.fire(__('Error'), errMsg, 'error');
    } finally {
        isPredictingMaintenance.value = false;
    }
};

const formatRupiah = (value) => {
    if (!value) return 'Rp 0';
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value);
};

const formatDate = (dateString) => {
    if (!dateString) return '-';
    return new Date(dateString).toLocaleDateString(typeof window !== 'undefined' && window.Laravel?.locale === 'en' ? 'en-US' : 'id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
};

const formatShortRupiah = (value) => {
    if (value >= 1000000000) return 'Rp ' + (value / 1000000000).toFixed(1) + 'M';
    if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + 'Jt';
    return formatRupiah(value);
};

const formatInputRupiah = (value) => {
    if (value === null || value === undefined) return '';
    let strVal = Math.floor(Number(value)).toString();
    if (strVal === 'NaN') return '';
    return strVal.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
};

const parseRupiah = (value) => {
    if (!value) return 0;
    const parsed = parseInt(value.toString().replace(/\./g, ''), 10);
    return isNaN(parsed) ? 0 : parsed;
};

const getConditionBadge = (condition) => {
    switch (condition) {
        case 'Baik': return 'badge bg-success';
        case 'Perlu Perawatan': 
        case 'Perlu Perbaikan': return 'badge bg-warning text-dark';
        case 'Rusak': return 'badge bg-danger';
        case 'Hilang/Dibuang': 
        case 'Hilang': return 'badge bg-secondary';
        default: return 'badge bg-primary';
    }
};

const getStatusBadge = (status) => {
    switch (status) {
        case 'Aktif': return 'badge bg-success';
        case 'Dalam Perbaikan': return 'badge bg-warning text-dark';
        case 'Lelang': return 'badge bg-primary';
        case 'Terjual': return 'badge bg-info';
        case 'Dihibahkan': return 'badge bg-secondary';
        case 'Afkir / Dibuang': return 'badge bg-danger';
        default: return 'badge bg-secondary';
    }
};

const getWarrantyBadge = (status) => {
    if (!status) return 'badge bg-secondary';
    if (status.includes('Aktif')) return 'badge bg-success';
    if (status.includes('Habis')) return 'badge bg-warning text-dark';
    if (status.includes('Kedaluwarsa')) return 'badge bg-danger';
    return 'badge bg-secondary';
};

const chartOptions = computed(() => {
    return {
        chart: { type: 'area', toolbar: { show: false } },
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2 },
        xaxis: {
            categories: Array.from({length: 12}, (_, i) => {
                const d = new Date();
                d.setMonth(d.getMonth() + i);
                const locale = typeof window !== 'undefined' && window.Laravel?.locale === 'en' ? 'en-US' : 'id-ID';
                return d.toLocaleDateString(locale, { month: 'short', year: '2-digit' });
            })
        },
        yaxis: {
            labels: { formatter: (val) => 'Rp ' + (val/1000000).toFixed(1) + 'M' }
        },
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.1, stops: [0, 90, 100] } },
        colors: ['#0ea5e9']
    };
});

const chartSeries = computed(() => {
    let totalBookValue = props.assets.reduce((sum, a) => sum + parseFloat(a.current_value), 0);
    let monthlyDepr = props.assets.reduce((sum, a) => sum + parseFloat(a.monthly_depreciation || 0), 0);
    
    let data = [];
    for(let i=0; i<12; i++) {
        data.push(Math.max(0, totalBookValue - (monthlyDepr * i)));
    }
    
    return [{
        name: __('Estimasi Nilai Aset'),
        data: data
    }];
});
</script>

<template>

    <Head :title="__('Manajemen Aset')" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient fw-bolder">{{ __('Sistem Manajemen Aset') }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <Link href="/dashboard">{{ __('Dashboard') }}</Link>
                            </li>
                            <li class="breadcrumb-item active">{{ __('Manajemen Aset') }}</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="nav-wrapper mb-4" style="position: sticky; top: 70px; z-index: 1000;">
                <ul class="nav nav-pills nav-fill p-1 rounded-pill bg-white shadow-sm" style="border: 1px solid #e2e8f0; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);">
                    <li class="nav-item" role="presentation">
                        <Link href="/asset?tab=dashboard" class="nav-link rounded-pill fw-bold py-2 d-flex justify-content-center align-items-center" :class="{'active': props.tab === 'dashboard'}" :style="props.tab === 'dashboard' ? 'background-color: #0073bc; color: white;' : 'color: #64748b; background-color: transparent;'">
                            <i class="feather feather-pie-chart me-2 mb-1"></i> {{ __('Dashboard') }}
                        </Link>
                    </li>
                    <li class="nav-item" role="presentation">
                        <Link href="/asset?tab=master" class="nav-link rounded-pill fw-bold py-2 d-flex justify-content-center align-items-center ms-2" :class="{'active': props.tab === 'master'}" :style="props.tab === 'master' ? 'background-color: #0073bc; color: white;' : 'color: #64748b; background-color: transparent;'">
                            <i class="feather feather-box me-2 mb-1"></i> {{ __('Data Aset') }}
                        </Link>
                    </li>
                    <li class="nav-item" role="presentation">
                        <Link href="/asset?tab=assignments" class="nav-link rounded-pill fw-bold py-2 d-flex justify-content-center align-items-center ms-2" :class="{'active': props.tab === 'assignments'}" :style="props.tab === 'assignments' ? 'background-color: #0073bc; color: white;' : 'color: #64748b; background-color: transparent;'">
                            <i class="feather feather-users me-2 mb-1"></i> {{ __('Serah Terima') }}
                        </Link>
                    </li>
                    <li class="nav-item" role="presentation">
                        <Link href="/asset?tab=maintenance" class="nav-link rounded-pill fw-bold py-2 d-flex justify-content-center align-items-center ms-2" :class="{'active': props.tab === 'maintenance'}" :style="props.tab === 'maintenance' ? 'background-color: #0073bc; color: white;' : 'color: #64748b; background-color: transparent;'">
                            <i class="feather feather-tool me-2 mb-1"></i> {{ __('Perawatan Servis') }}
                        </Link>
                    </li>
                    <li class="nav-item" role="presentation">
                        <Link href="/asset?tab=settings" class="nav-link rounded-pill fw-bold py-2 d-flex justify-content-center align-items-center ms-2" :class="{'active': props.tab === 'settings'}" :style="props.tab === 'settings' ? 'background-color: #0073bc; color: white;' : 'color: #64748b; background-color: transparent;'">
                            <i class="feather feather-settings me-2 mb-1"></i> {{ __('Pengaturan') }}
                        </Link>
                    </li>
                </ul>
            </div>
            
            <div v-if="props.tab === 'dashboard'">


            <!-- Stats -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 ai-card-hover overflow-hidden"
                        style="background: #ccecfd; border-left: 4px solid #0073bc !important;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-info mb-1 fw-semibold small text-uppercase"
                                        style="color: #0073bc !important;">{{ __('Total Aset Aktif') }}</p>
                                    <h3 class="fw-bolder text-dark mb-0">{{ stats?.totalActive || 0 }}</h3>
                                </div>
                                <div class="icon-box bg-white text-info shadow-sm rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 48px; height: 48px; color: #0073bc !important;">
                                    <i class="feather feather-server fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 ai-card-hover overflow-hidden"
                        style="background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); border-left: 4px solid #ef4444 !important;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-danger mb-1 fw-semibold small text-uppercase">{{ __('Perlu Perawatan') }}</p>
                                    <h3 class="fw-bolder text-dark mb-0">{{ stats?.needsMaintenance || 0 }}</h3>
                                </div>
                                <div class="icon-box bg-white text-danger shadow-sm rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 48px; height: 48px;">
                                    <i class="fas fa-wrench fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 ai-card-hover overflow-hidden"
                        style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-left: 4px solid #22c55e !important;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-success mb-1 fw-semibold small text-uppercase">{{ __('Kondisi Baik')
                                        }}</p>
                                    <h3 class="fw-bolder text-dark mb-0">{{ stats?.goodCondition || 0 }}</h3>
                                </div>
                                <div class="icon-box bg-white text-success shadow-sm rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 48px; height: 48px;">
                                    <i class="feather feather-check-circle fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 ai-card-hover overflow-hidden"
                        style="background: linear-gradient(135deg, #f3e8ff 0%, #e9d5ff 100%); border-left: 4px solid #a855f7 !important;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-purple mb-1 fw-semibold small text-uppercase"
                                        style="color: #9333ea;">{{ __('Nilai Depresiasi') }}</p>
                                    <h3 class="fw-bolder text-dark mb-0">{{ formatShortRupiah(stats?.totalDepreciation
                                        || 0) }}</h3>
                                </div>
                                <div class="icon-box bg-white text-purple shadow-sm rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 48px; height: 48px; color: #9333ea;">
                                    <i class="feather feather-trending-down fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">{{ __('Prediksi Penyusutan Nilai Aset (12 Bulan Kedepan)') }}</h5>
                            <apexchart type="area" height="300" :options="chartOptions" :series="chartSeries"></apexchart>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Edukasi & Panduan -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                        <!-- Header Toggle -->
                        <div class="p-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background-color: #0073bc; color: white; cursor: pointer;" @click="showGuideDashboard = !showGuideDashboard">
                            <div class="d-flex align-items-center">
                                <div class="icon-box rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px; background-color: rgba(255, 193, 7, 0.15); border: 1px solid rgba(255, 193, 7, 0.5);">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffc107" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="mb-0 fw-bolder small" style="color: #ffc107; letter-spacing: 1px;">{{ __('EDUKASI & PANDUAN') }}</p>
                                    <h5 class="fw-bold mb-1" style="color: #ffc107;">{{ __('Panduan Lengkap Dashboard') }}</h5>
                                    <p class="mb-0 small" style="color: #e0f2fe;">{{ __('Pelajari fungsi dari setiap elemen di halaman pusat kendali ini.') }}</p>
                                </div>
                            </div>
                            <button @click.stop="showGuideDashboard = !showGuideDashboard" class="btn fw-bold px-4 rounded-pill shadow-sm" style="background-color: #ffc107; color: #0073bc; border: none;">
                                {{ showGuideDashboard ? __('Sembunyikan') : __('Tampilkan') }} <i :class="showGuideDashboard ? 'feather feather-chevron-up' : 'feather feather-chevron-down'" class="ms-1"></i>
                            </button>
                        </div>
                        
                        <!-- Gradient Transition Separator -->
                        <div v-show="showGuideDashboard" style="height: 35px; background: linear-gradient(180deg, #0073bc 0%, #ffffff 100%);"></div>

                        <!-- Content (Collapsible) -->
                        <div v-show="showGuideDashboard" class="bg-white">
                            <div class="px-5 pb-5 pt-3">
                                <div class="fs-6 text-muted" style="line-height: 1.7;">
                                <p v-html="__('<strong>Dashboard (Beranda Utama) dari Sistem Manajemen Aset.</strong>')"></p>
                                <p v-html="__('Ibarat kokpit sebuah pesawat, halaman ini dirancang sebagai <span class=\'badge bg-primary-light text-primary px-2 py-0\'>Pusat Kendali Visual</span> agar Anda (atau pihak manajemen) bisa mengetahui kondisi seluruh aset perusahaan secara instan hanya dalam satu kedipan mata, tanpa perlu membuka data satu per satu.')"></p>
                                
                                <p class="mt-4 mb-2">{{ __('Berikut adalah rincian fungsi dari masing-masing bagian di halaman ini:') }}</p>

                                <h5 class="fw-bold mt-5 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                    <i class="feather feather-zap me-2"></i> {{ __('1. Menu Navigasi Tab (Bagian Atas)') }}
                                </h5>
                                <p class="mb-3">{{ __('Ini adalah pintu masuk ke berbagai fitur spesifik terkait aset.') }}</p>
                                <ul class="mb-4" style="list-style-type: none; padding-left: 0;">
                                    <li class="mb-3 d-flex"><i class="feather feather-home text-primary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Dashboard (Sedang Aktif):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Halaman ringkasan yang sedang Anda lihat sekarang.') }}</span></div></li>
                                    <li class="mb-3 d-flex"><i class="feather feather-box text-success me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Manajemen Aset:') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Tempat Anda mendata, menambah, mengedit, menghapus, serta mencetak label QR Code/Barcode untuk barang-barang inventaris.') }}</span></div></li>
                                    <li class="mb-3 d-flex"><i class="feather feather-repeat text-warning me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Serah Terima:') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Fitur untuk mencatat "siapa meminjam/membawa apa". Sangat berguna untuk melacak jejak jika ada karyawan yang dipinjamkan laptop atau kendaraan kantor.') }}</span></div></li>
                                    <li class="mb-3 d-flex"><i class="feather feather-tool text-danger me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Perawatan (Servis):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Fitur untuk mencatat jadwal servis berkala atau riwayat perbaikan (misalnya: AC yang dicuci rutin atau mobil yang ganti oli).') }}</span></div></li>
                                    <li class="mb-3 d-flex"><i class="feather feather-settings text-secondary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Pengaturan:') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Tempat mengatur konfigurasi bawaan modul aset ini.') }}</span></div></li>
                                </ul>

                                <h5 class="fw-bold mt-5 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                    <i class="feather feather-grid me-2"></i> {{ __('2. Kartu Indikator Utama / KPI (4 Kotak Warna-Warni)') }}
                                </h5>
                                <p class="mb-3">{{ __('Kotak-kotak ini menyajikan rangkuman angka (statistik riil) dari data aset Anda saat ini:') }}</p>
                                <ul class="mb-4" style="list-style-type: none; padding-left: 0;">
                                    <li class="mb-3 d-flex align-items-start"><span class="badge bg-primary me-3 mt-1">🟦</span><div><strong class="text-slate-800">{{ __('TOTAL ASET AKTIF (Angka: 9):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Menunjukkan bahwa saat ini perusahaan Anda memiliki total 9 unit barang yang tercatat secara resmi di dalam sistem.') }}</span></div></li>
                                    <li class="mb-3 d-flex align-items-start"><span class="badge bg-danger me-3 mt-1">🟥</span><div><strong class="text-slate-800">{{ __('PERLU PERAWATAN (Angka: 0):') }}</strong> <br><span style="font-size: 13.5px;" v-html="__('Ini adalah <span class=\'text-danger fw-bold\'>indikator peringatan (warning)</span>. Sistem mendeteksi bahwa saat ini tidak ada barang yang butuh diservis atau rusak. Jika ada barang yang jadwal servisnya sudah lewat atau dilaporkan rusak, angkanya akan bertambah dan berubah menjadi peringatan agar Anda segera bertindak.')"></span></div></li>
                                    <li class="mb-3 d-flex align-items-start"><span class="badge bg-success me-3 mt-1">🟩</span><div><strong class="text-slate-800">{{ __('KONDISI BAIK (Angka: 8):') }}</strong> <br><span style="font-size: 13.5px;" v-html="__('Menandakan bahwa dari total aset yang ada, 8 di antaranya dalam keadaan prima dan siap digunakan untuk operasional. <span class=\'text-success fw-bold\'>(Catatan: Karena total aset ada 9, ini mungkin berarti ada 1 aset yang statusnya sedang dipinjam, hilang, atau status lainnya selain &quot;Baik&quot;).</span>')"></span></div></li>
                                    <li class="mb-3 d-flex align-items-start"><span class="badge bg-secondary me-3 mt-1">🟪</span><div><strong class="text-slate-800">{{ __('NILAI DEPRESIASI (Angka: Rp 3.0Jt):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Ini adalah indikator keuangan. Menunjukkan total kerugian nilai jual dari seluruh aset Anda saat ini akibat penyusutan harga/umur pakai.') }}</span></div></li>
                                </ul>

                                <h5 class="fw-bold mt-5 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                    <i class="feather feather-trending-down me-2"></i> {{ __('3. Grafik Prediksi Penyusutan Nilai Aset') }}
                                </h5>
                                <p class="mb-3">{{ __('Grafik garis menurun berwarna biru muda ini adalah fitur pintar (analytics) untuk membantu perusahaan dalam merencanakan keuangan (budgeting).') }}</p>
                                <ul class="mb-4" style="list-style-type: none; padding-left: 0;">
                                    <li class="mb-3 d-flex align-items-start"><i class="feather feather-crosshair text-primary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Fungsinya:') }}</strong> <br><span style="font-size: 13.5px;" v-html="__('Sistem secara otomatis menghitung dan meramalkan bagaimana harga jual atau nilai buku aset Anda akan <span class=\'text-danger fw-bold\'>merosot dalam 12 bulan ke depan</span>.')"></span></div></li>
                                    <li class="mb-3 d-flex align-items-start"><i class="feather feather-eye text-info me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Cara Membacanya:') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Anda bisa melihat garisnya perlahan turun dari kisaran Rp 24 Juta (di bulan September) terus merosot hingga bulan-bulan berikutnya. Hal ini wajar karena barang seperti komputer atau mesin tentu harganya akan semakin turun seiring berjalannya waktu.') }}</span></div></li>
                                    <li class="mb-3 d-flex align-items-start"><i class="feather feather-award text-success me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Manfaatnya:') }}</strong> <br><span style="font-size: 13.5px;" v-html="__('Grafik ini sangat disukai oleh bagian Keuangan/Akuntansi karena mereka bisa <span class=\'badge bg-success-light text-success px-2 py-0\'>bersiap-siap menyiapkan dana cadangan</span> jika sewaktu-waktu umur ekonomis aset habis dan butuh dibelikan yang baru.')"></span></div></li>
                                </ul>

                                <div class="alert alert-info border-0 bg-info bg-opacity-10 text-info mt-5 mb-0" style="border-radius: 12px; font-size: 13.5px;">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="feather feather-info me-2 fs-5"></i>
                                        <strong class="fs-6 text-slate-800">{{ __('Singkatnya') }}</strong>
                                    </div>
                                    <span v-html="__('Halaman ini merangkum <strong>&quot;Berapa aset kita? Bagaimana kondisinya? Dan bagaimana nilai uangnya saat ini?&quot;</strong> tanpa membuat Anda pusing membaca tabel yang panjang.')"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>

            </div>
            <div v-if="props.tab === 'master'">
            <!-- Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold mb-0" style="color: #0073bc;">{{ __('Daftar Aset Perusahaan') }}</h5>
                                <div class="d-flex gap-2">
                                    <button @click="openCreateModal" class="btn btn-sm text-white shadow-sm d-flex align-items-center rounded-3 fw-bold px-3" style="background: #0073bc;">
                                        <i class="feather feather-plus-circle me-1"></i> {{ __('Daftarkan Aset') }}
                                    </button>
                                    <button @click="printSelectedLabels" class="btn btn-sm btn-outline-dark shadow-sm d-flex align-items-center rounded-3 fw-bold">
                                        <i class="feather feather-tag me-1"></i> {{ __('Cetak Label') }}
                                        <span v-if="selectedAssets.length > 0" class="badge bg-dark text-white ms-2">{{ selectedAssets.length }}</span>
                                    </button>
                                    <a :href="route('asset.export.excel')" target="_blank" class="btn btn-sm btn-success shadow-sm d-flex align-items-center rounded-3">
                                        <i class="feather feather-file-text me-1"></i> Excel
                                    </a>
                                    <a :href="route('asset.export.pdf')" target="_blank" class="btn btn-sm btn-danger shadow-sm d-flex align-items-center rounded-3">
                                        <i class="feather feather-download me-1"></i> PDF
                                    </a>
                                </div>
                            </div>

                            <!-- Filter & Search UI -->
                            <div class="row mb-3 g-3">
                                <div class="col-md-2">
                                    <div class="dropdown w-100">
                                        <button class="btn btn-sm border-0 bg-light fw-bold w-100 d-flex justify-content-between align-items-center rounded-3 px-3 py-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #475569;">
                                            <span>{{ itemsPerPage }} {{ __('Baris') }}</span>
                                            <i class="feather feather-chevron-down ms-2"></i>
                                        </button>
                                        <ul class="dropdown-menu w-100 shadow-sm border-0 rounded-3 mt-1 py-2">
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="itemsPerPage = 10" :style="itemsPerPage === 10 ? 'background-color: #0073bc; color: white;' : ''">10 {{ __('Baris') }}</a></li>
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="itemsPerPage = 25" :style="itemsPerPage === 25 ? 'background-color: #0073bc; color: white;' : ''">25 {{ __('Baris') }}</a></li>
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="itemsPerPage = 50" :style="itemsPerPage === 50 ? 'background-color: #0073bc; color: white;' : ''">50 {{ __('Baris') }}</a></li>
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="itemsPerPage = 100" :style="itemsPerPage === 100 ? 'background-color: #0073bc; color: white;' : ''">100 {{ __('Baris') }}</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="dropdown w-100">
                                        <button class="btn btn-sm border-0 bg-light fw-bold w-100 d-flex justify-content-between align-items-center rounded-3 px-3 py-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #475569;">
                                            <span>{{ filterCategory ? __(filterCategory) : __('Semua Kategori') }}</span>
                                            <i class="feather feather-chevron-down ms-2"></i>
                                        </button>
                                        <ul class="dropdown-menu w-100 shadow-sm border-0 rounded-3 mt-1 py-2">
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="filterCategory = ''" :style="filterCategory === '' ? 'background-color: #0073bc; color: white;' : ''">{{ __('Semua Kategori') }}</a></li>
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="filterCategory = 'Elektronik'" :style="filterCategory === 'Elektronik' ? 'background-color: #0073bc; color: white;' : ''">{{ __('Elektronik') }}</a></li>
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="filterCategory = 'Kendaraan'" :style="filterCategory === 'Kendaraan' ? 'background-color: #0073bc; color: white;' : ''">{{ __('Kendaraan') }}</a></li>
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="filterCategory = 'Furnitur'" :style="filterCategory === 'Furnitur' ? 'background-color: #0073bc; color: white;' : ''">{{ __('Furnitur') }}</a></li>
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="filterCategory = 'Mesin & Alat Berat'" :style="filterCategory === 'Mesin & Alat Berat' ? 'background-color: #0073bc; color: white;' : ''">{{ __('Mesin & Alat Berat') }}</a></li>
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="filterCategory = 'Bangunan'" :style="filterCategory === 'Bangunan' ? 'background-color: #0073bc; color: white;' : ''">{{ __('Bangunan') }}</a></li>
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="filterCategory = 'Lainnya'" :style="filterCategory === 'Lainnya' ? 'background-color: #0073bc; color: white;' : ''">{{ __('Lainnya') }}</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="dropdown w-100">
                                        <button class="btn btn-sm border-0 bg-light fw-bold w-100 d-flex justify-content-between align-items-center rounded-3 px-3 py-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #475569;">
                                            <span>{{ filterCondition ? __(filterCondition) : __('Semua Kondisi') }}</span>
                                            <i class="feather feather-chevron-down ms-2"></i>
                                        </button>
                                        <ul class="dropdown-menu w-100 shadow-sm border-0 rounded-3 mt-1 py-2">
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="filterCondition = ''" :style="filterCondition === '' ? 'background-color: #0073bc; color: white;' : ''">{{ __('Semua Kondisi') }}</a></li>
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="filterCondition = 'Baik'" :style="filterCondition === 'Baik' ? 'background-color: #0073bc; color: white;' : ''">{{ __('Baik') }}</a></li>
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="filterCondition = 'Perlu Perbaikan'" :style="filterCondition === 'Perlu Perbaikan' ? 'background-color: #0073bc; color: white;' : ''">{{ __('Perlu Perbaikan') }}</a></li>
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="filterCondition = 'Rusak'" :style="filterCondition === 'Rusak' ? 'background-color: #0073bc; color: white;' : ''">{{ __('Rusak') }}</a></li>
                                            <li><a class="dropdown-item py-2 px-3 small fw-medium" href="#" @click.prevent="filterCondition = 'Hilang'" :style="filterCondition === 'Hilang' ? 'background-color: #0073bc; color: white;' : ''">{{ __('Hilang') }}</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0 text-muted px-3 py-2 rounded-start-3"><i class="feather feather-search"></i></span>
                                        <input type="text" v-model="searchQuery" class="form-control border-0 bg-light fw-bold py-2 rounded-end-3" :placeholder="__('Cari nama / kode aset...')" style="color: #475569;">
                                    </div>
                                </div>
                            </div>

                            <div v-if="!assets || assets.length === 0" class="text-center py-5 text-muted">
                                <i class="feather feather-box fs-1 mb-3 opacity-50"></i>
                                <h5>{{ __('Tidak ada data aset') }}</h5>
                                <p>{{ __('Daftarkan aset tetap bisnis Anda untuk pencatatan nilai dan depresiasi berkala.') }}</p>
                            </div>

                            <div v-else class="table-responsive">
                                <table class="table table-hover align-middle mb-0 text-nowrap">
                                    <thead style="border-bottom: 2px solid #ccecfd;">
                                        <tr style="--bs-table-bg: #e6f6ff; background-color: #e6f6ff;">
                                            <th class="ps-4 py-3" style="width: 50px; background-color: #e6f6ff; border-bottom: none;">
                                                <input type="checkbox" class="form-check-input shadow-sm" @change="toggleSelectAll" :checked="selectedAssets.length === assets.length && assets.length > 0">
                                            </th>
                                            <th class="text-uppercase small fw-bold py-3" style="background-color: #e6f6ff; color: #0073bc; border-bottom: none;">{{ __('Kode') }}</th>
                                            <th class="text-uppercase small fw-bold py-3" style="background-color: #e6f6ff; color: #0073bc; border-bottom: none;">{{ __('Nama Aset') }}</th>
                                            <th class="text-uppercase small fw-bold py-3" style="background-color: #e6f6ff; color: #0073bc; border-bottom: none;">{{ __('Kategori') }}</th>
                                            <th class="text-uppercase small fw-bold py-3" style="background-color: #e6f6ff; color: #0073bc; border-bottom: none;">{{ __('Tgl Beli') }}</th>
                                            <th class="text-uppercase small fw-bold py-3" style="background-color: #e6f6ff; color: #0073bc; border-bottom: none;">{{ __('Harga Beli') }}</th>
                                            <th class="text-uppercase small fw-bold py-3" style="background-color: #e6f6ff; color: #0073bc; border-bottom: none;">{{ __('Estimasi Nilai Terkini') }}</th>
                                            <th class="text-uppercase small fw-bold py-3" style="background-color: #e6f6ff; color: #0073bc; border-bottom: none;">{{ __('Kondisi') }}</th>
                                            <th class="text-uppercase small fw-bold py-3" style="background-color: #e6f6ff; color: #0073bc; border-bottom: none;">{{ __('Status') }}</th>
                                            <th class="text-uppercase small fw-bold py-3" style="background-color: #e6f6ff; color: #0073bc; border-bottom: none;">{{ __('Status Garansi') }}</th>
                                            <th class="text-uppercase small fw-bold py-3" style="background-color: #e6f6ff; color: #0073bc; border-bottom: none;">{{ __('Status Audit') }}</th>
                                            <th class="pe-4 text-end text-uppercase small fw-bold py-3" style="background-color: #e6f6ff; color: #0073bc; border-bottom: none;">{{ __('Aksi') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="item in paginatedAssets" :key="item.id" class="transition-all" :class="{'bg-light': selectedAssets.includes(item.id)}">
                                            <td class="ps-4 py-3">
                                                <input type="checkbox" class="form-check-input shadow-sm" :value="item.id" v-model="selectedAssets">
                                            </td>
                                            <td class="text-dark fw-medium">{{ item.asset_code }}</td>
                                            <td class="fw-bold" style="color: #0073bc;">{{ item.name }}</td>
                                            <td class="text-dark">{{ item.category }}</td>
                                            <td class="text-dark">{{ formatDate(item.purchase_date) }}</td>
                                            <td class="text-dark">{{ formatRupiah(item.purchase_price) }}</td>
                                            <td class="fw-bold text-success">{{ formatRupiah(item.current_value) }}</td>
                                            <td><span :class="getConditionBadge(item.condition)">{{ item.condition }}</span></td>
                                            <td><span :class="getStatusBadge(item.status)">{{ item.status || 'Aktif' }}</span></td>
                                            <td><span :class="getWarrantyBadge(item.warranty_status)">{{ item.warranty_status }}</span></td>
                                            <td>
                                                <span v-if="item.audit_status === 'Ada'" class="badge bg-success-subtle text-success px-3 py-1 rounded-pill small fw-bold">
                                                    <i class="feather feather-check-circle me-1"></i>{{ __('Ada') }} ({{ formatDate(item.last_audited_at) }})
                                                </span>
                                                <span v-else-if="item.audit_status === 'Hilang'" class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill small fw-bold">{{ __('Hilang') }}</span>
                                                <span v-else class="badge bg-secondary-subtle text-secondary px-3 py-1 rounded-pill small fw-bold">{{ __('Belum Audit') }}</span>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <div class="d-flex justify-content-end gap-2">
                                                    <button @click="openAssignmentModal(item)" class="btn btn-icon btn-light rounded-circle p-2 border text-info" :title="__('Serahkan Aset (Assignment)')">
                                                        <i class="feather feather-user-check"></i>
                                                    </button>
                                                    <button @click="openMaintenanceModal(item)" class="btn btn-icon btn-light rounded-circle p-2 border text-secondary" :title="__('Catat Servis (Maintenance)')">
                                                        <i class="fas fa-wrench"></i>
                                                    </button>
                                                    <button @click="predictMarketValue(item)" class="btn btn-icon btn-light rounded-circle p-2 border text-primary" :title="__('Tanya AI: Harga Pasar Saat Ini')">
                                                        <i class="fas fa-robot"></i>
                                                    </button>
                                                    <Link :href="route('asset.show', item.id)" class="btn btn-icon btn-light rounded-circle p-2 border text-primary" :title="__('Lihat Detail')">
                                                        <i class="feather feather-eye"></i>
                                                    </Link>
                                                    <button @click="openEditModal(item)" class="btn btn-icon btn-light rounded-circle p-2 border text-warning" :title="__('Edit')">
                                                        <i class="feather feather-edit-2"></i>
                                                    </button>
                                                    <button @click="deleteAsset(item.id)" class="btn btn-icon btn-light rounded-circle p-2 border text-danger" :title="__('Hapus')">
                                                        <i class="feather feather-trash-2"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Pagination Controls -->
                            <div v-if="filteredAssets.length > 0" class="d-flex justify-content-between align-items-center mt-4">
                                <span class="small fw-bold text-muted">
                                    Menampilkan {{ (currentPage - 1) * itemsPerPage + 1 }} - 
                                    {{ Math.min(currentPage * itemsPerPage, filteredAssets.length) }} 
                                    dari total {{ filteredAssets.length }} data
                                </span>
                                <div class="d-flex gap-2">
                                    <button @click="prevPage" :disabled="currentPage === 1" class="btn btn-sm btn-light border fw-bold px-3 rounded-pill">
                                        <i class="feather feather-chevron-left"></i> Sebelumnya
                                    </button>
                                    <button @click="nextPage" :disabled="currentPage === totalPages" class="btn btn-sm btn-light border fw-bold px-3 rounded-pill">
                                        Selanjutnya <i class="feather feather-chevron-right"></i>
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            <!-- Edukasi & Panduan Manajemen Aset -->
            <div class="row mt-4 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                        <!-- Header Toggle -->
                        <div class="p-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background-color: #0073bc; color: white; cursor: pointer;" @click="showGuideMaster = !showGuideMaster">
                            <div class="d-flex align-items-center">
                                <div class="icon-box rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px; background-color: rgba(255, 193, 7, 0.15); border: 1px solid rgba(255, 193, 7, 0.5);">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffc107" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="mb-0 fw-bolder small" style="color: #ffc107; letter-spacing: 1px;">EDUKASI & PANDUAN</p>
                                    <h5 class="fw-bold mb-1" style="color: #ffc107;">Buku Induk Aset (Manajemen Aset)</h5>
                                    <p class="mb-0 small" style="color: #e0f2fe;">Pelajari cara mendaftar, mengelola, dan melacak seluruh inventaris perusahaan.</p>
                                </div>
                            </div>
                            <button @click.stop="showGuideMaster = !showGuideMaster" class="btn fw-bold px-4 rounded-pill shadow-sm" style="background-color: #ffc107; color: #0073bc; border: none;">
                                {{ showGuideMaster ? 'Sembunyikan' : 'Tampilkan' }} <i :class="showGuideMaster ? 'feather feather-chevron-up' : 'feather feather-chevron-down'" class="ms-1"></i>
                            </button>
                        </div>
                        
                        <!-- Gradient Transition Separator -->
                        <div v-show="showGuideMaster" style="height: 35px; background: linear-gradient(180deg, #0073bc 0%, #ffffff 100%);"></div>

                        <!-- Content (Collapsible) -->
                        <div v-show="showGuideMaster" class="bg-white">
                            <div class="px-5 pb-5 pt-3">
                                <div class="fs-6 text-muted" style="line-height: 1.7;">
                                    <p v-html="__('<strong>Pusat Data Aset (Master Aset).</strong> Halaman ini adalah <span class=\'badge bg-primary-light text-primary px-2 py-0\'>inti dari seluruh sistem</span> Manajemen Aset Anda, di mana Anda bisa melihat, melacak, dan mengelola seluruh barang inventaris perusahaan.')"></p>
                                    
                                    <p class="mt-4 mb-2">{{ __('Mari kita bedah secara sangat mendetail, bagian per bagian, dari atas hingga ke bawah:') }}</p>

                                    <h5 class="fw-bold mt-4 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                        <i class="feather feather-compass me-2"></i> {{ __('1. Navigasi Utama (Menu & Tab)') }}
                                    </h5>
                                    <ul class="mb-4" style="list-style-type: none; padding-left: 0;">
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-menu text-primary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Sidebar Kiri (Menu Manajemen Aset):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Menampilkan menu navigasi cepat ke bagian lain seperti Dashboard (ringkasan statistik), Master Aset (halaman saat ini), Serah Terima (mencatat peminjaman/mutasi), Perawatan (mencatat servis/perbaikan), Audit Aset (stock opname dengan QR), dan Pengaturan.') }}</span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-layout text-success me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Tab Atas (Dashboard, Data Aset, Serah Terima, dsb.):') }}</strong> <br><span style="font-size: 13.5px;" v-html="__('Ini adalah sistem tab untuk berpindah halaman dengan cepat tanpa harus me-load ulang seluruh antarmuka. Saat ini, tab <span class=\'fw-bold text-success\'>&quot;Data Aset&quot; sedang aktif</span> (berwarna biru).')"></span></div></li>
                                    </ul>

                                    <h5 class="fw-bold mt-4 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                        <i class="feather feather-mouse-pointer me-2"></i> {{ __('2. Area Aksi Utama (Tombol Kanan Atas)') }}
                                    </h5>
                                    <p class="mb-3">{{ __('Di sebelah kanan judul "Company Asset List", terdapat 4 tombol krusial:') }}</p>
                                    <ul class="mb-4" style="list-style-type: none; padding-left: 0;">
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-plus-circle text-primary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Register Asset (Tombol Biru):') }}</strong> <br><span style="font-size: 13.5px;" v-html="__('Digunakan untuk mendaftarkan barang baru ke dalam sistem. Saat diklik, ini akan memunculkan formulir pendaftaran aset (yang juga dilengkapi fitur <span class=\'badge bg-primary-light text-primary px-1 py-0\'>AI Auto-Fill</span> untuk mengisi formulir otomatis dari foto nota).')"></span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-printer text-secondary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Print Label (Tombol Putih):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Digunakan untuk mencetak stiker QR Code atau Barcode. Anda bisa mencentang kotak kecil (checkbox) di sebelah kiri nama aset pada tabel, lalu menekan tombol ini untuk mencetak label secara massal.') }}</span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-download text-success me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Excel (Tombol Hijau) & PDF (Tombol Merah):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Berfungsi untuk mengunduh (export) seluruh daftar aset yang sedang ditampilkan di tabel ke dalam format laporan Microsoft Excel atau dokumen PDF.') }}</span></div></li>
                                    </ul>

                                    <h5 class="fw-bold mt-4 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                        <i class="feather feather-filter me-2"></i> {{ __('3. Area Filter & Pencarian (Baris Pencarian)') }}
                                    </h5>
                                    <p class="mb-3">{{ __('Di atas tabel, terdapat alat untuk menyaring jutaan data agar lebih mudah ditemukan:') }}</p>
                                    <ul class="mb-4" style="list-style-type: none; padding-left: 0;">
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-list text-secondary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Dropdown "10 Rows":') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Mengatur seberapa banyak jumlah aset yang ingin ditampilkan dalam satu halaman (10 baris, 25 baris, 50 baris, dsb).') }}</span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-sliders text-info me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Filter "All Categories" & "All Conditions":') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Memungkinkan Anda menampilkan aset berdasarkan kategori tertentu saja (misal: hanya tampilkan "Elektronik") atau berdasarkan kondisi fisiknya (misal: hanya tampilkan yang "Rusak").') }}</span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-search text-primary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Search asset name / code...:') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Kolom pencarian pintar. Anda bisa mengetikkan nama barang (misal: "Kamera") atau kode uniknya (misal: "AST-...") untuk mencari barang secara instan.') }}</span></div></li>
                                    </ul>

                                    <h5 class="fw-bold mt-4 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                        <i class="feather feather-server me-2"></i> {{ __('4. Tabel Data Inventaris (Kolom Tabel)') }}
                                    </h5>
                                    <p class="mb-3">{{ __('Ini adalah inti dari halaman ini. Setiap kolom memiliki fungsi pelacakan yang spesifik:') }}</p>
                                    <ul class="mb-4" style="list-style-type: none; padding-left: 0;">
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-check-square text-secondary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Kotak Centang (Checkbox):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Di sisi paling kiri, digunakan untuk memilih beberapa aset sekaligus (biasanya untuk aksi hapus massal atau cetak label massal).') }}</span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-hash text-primary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('CODE (Kode Aset):') }}</strong> <br><span style="font-size: 13.5px;" v-html="__('Kode unik identitas barang (seperti plat nomor kendaraan). Kode ini <span class=\'fw-bold text-primary\'>di-generate otomatis</span> oleh sistem (contoh: AST-1783187258-350).')"></span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-tag text-info me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('ASSET NAME (Nama Aset):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Nama barang yang didaftarkan (contoh: Komputer Server Backoffice). Jika nama ini diklik, biasanya akan mengarahkan Anda ke halaman Detail Profil Aset.') }}</span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-layers text-warning me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('CATEGORY (Kategori):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Kelompok barang (Elektronik, Furnitur, Mesin, dsb).') }}</span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-calendar text-danger me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('PURCHASE DATE (Tanggal Beli):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Tanggal kapan perusahaan membeli barang tersebut. Ini menjadi titik awal sistem menghitung umur dan penyusutan barang.') }}</span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-dollar-sign text-success me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('PURCHASE PRICE (Harga Beli):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Harga asli barang saat pertama kali dibeli (contoh: Rp 12.000.000).') }}</span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-trending-down text-danger me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('CURRENT EST. VALUE (Estimasi Nilai Terkini):') }}</strong> <br><span style="font-size: 13.5px;" v-html="__('Ini adalah <span class=\'badge bg-danger-light text-danger px-1 py-0\'>fitur AI paling canggih</span> di tabel ini. Angka ini berwarna hijau dan berubah secara otomatis setiap bulan. Sistem menghitung depresiasi (penyusutan) nilai barang berdasarkan harga beli, nilai sisa (residu), dan umur pakainya. Jadi, Anda tahu persis berapa nilai real aset Anda detik ini.')"></span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-activity text-primary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('CONDITION (Kondisi Fisik):') }}</strong> <br><span style="font-size: 13.5px;" v-html="__('Menampilkan status fisik barang dengan indikator warna. <span class=\'text-success fw-bold\'>Hijau (Baik)</span> berarti aman digunakan, <span class=\'text-warning fw-bold\'>Kuning (Perlu Perbaikan)</span> berarti barang sedang bermasalah.')"></span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-shield text-info me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('WARRANTY STATUS (Status Garansi):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Menunjukkan apakah barang masih dalam masa klaim garansi (Aktif) atau sudah habis (Expired).') }}</span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-clipboard text-secondary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('AUDIT STATUS (Status Audit):') }}</strong> <br><span style="font-size: 13.5px;" v-html="__('Menunjukkan apakah barang ini pernah dicek fisiknya ke lapangan menggunakan fitur Scanner (Stock Opname). Jika belum pernah dipindai, statusnya <span class=\'badge bg-secondary text-white px-1 py-0\'>Not Audited</span>.')"></span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-more-vertical text-dark me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Ikon Aksi (Orang & Roda Gigi di paling kanan):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Tombol aksi cepat. Jika diklik, akan muncul menu dropdown untuk mengedit data aset, mencatat penyerahan/mutasi ke karyawan, atau melihat detailnya.') }}</span></div></li>
                                    </ul>
                                    
                                    <div class="alert alert-info border-0 bg-info bg-opacity-10 text-info mt-5 mb-0" style="border-radius: 12px; font-size: 13.5px;">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="feather feather-info me-2 fs-5"></i>
                                            <strong class="fs-6 text-slate-800">{{ __('Ringkasan Fungsi:') }}</strong>
                                        </div>
                                        <span v-html="__('Halaman ini dirancang untuk memberikan <span class=\'fw-bold text-info\'>Visibilitas 360 Derajat</span> terhadap harta perusahaan Anda. Anda tidak perlu lagi menebak-nebak berapa nilai kekayaan perusahaan saat ini atau di mana barang tersebut berada, karena semuanya terpampang nyata dan dikalkulasi secara real-time oleh sistem!')"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            </div>

            </div>
            
            <div v-if="props.tab === 'assignments'">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3" style="color: #0073bc;">{{ __('Riwayat Serah Terima Aset') }}</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle text-nowrap">
                                <thead style="background-color: #ccecfd; color: #0073bc;">
                                    <tr>
                                        <th>{{ __('Aset') }}</th>
                                        <th>{{ __('Diserahkan Kepada') }}</th>
                                        <th>{{ __('Tgl Serah') }}</th>
                                        <th>{{ __('Tgl Kembali') }}</th>
                                        <th>{{ __('Catatan') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="log in displayAssignmentLogs" :key="log.id">
                                        <td class="fw-bold">{{ log.asset?.name || '-' }}</td>
                                        <td>{{ log.assigned_to }}</td>
                                        <td>{{ formatDate(log.date_assigned) }}</td>
                                        <td>
                                            <span v-if="log.date_returned">{{ formatDate(log.date_returned) }}</span>
                                            <span v-else class="badge rounded-pill fw-normal" style="background-color: #ffc107; color: #000;">{{ __('Masih Dipakai') }}</span>
                                        </td>
                                        <td class="text-muted small">{{ log.notes || '-' }}</td>
                                    </tr>
                                    <tr v-if="!displayAssignmentLogs || displayAssignmentLogs.length === 0">
                                        <td colspan="5" class="text-center text-muted py-4">{{ __('Belum ada data serah terima.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <!-- Edukasi & Panduan Serah Terima -->
            <div class="row mt-4 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                        <!-- Header Toggle -->
                        <div class="p-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background-color: #0073bc; color: white; cursor: pointer;" @click="showGuideAssignment = !showGuideAssignment">
                            <div class="d-flex align-items-center">
                                <div class="icon-box rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px; background-color: rgba(255, 193, 7, 0.15); border: 1px solid rgba(255, 193, 7, 0.5);">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffc107" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="mb-0 fw-bolder small" style="color: #ffc107; letter-spacing: 1px;">EDUKASI & PANDUAN</p>
                                    <h5 class="fw-bold mb-1" style="color: #ffc107;">Logistik & Serah Terima (Peminjaman)</h5>
                                    <p class="mb-0 small" style="color: #e0f2fe;">Pelajari cara melacak jejak perpindahan barang agar terhindar dari kehilangan.</p>
                                </div>
                            </div>
                            <button @click.stop="showGuideAssignment = !showGuideAssignment" class="btn fw-bold px-4 rounded-pill shadow-sm" style="background-color: #ffc107; color: #0073bc; border: none;">
                                {{ showGuideAssignment ? 'Sembunyikan' : 'Tampilkan' }} <i :class="showGuideAssignment ? 'feather feather-chevron-up' : 'feather feather-chevron-down'" class="ms-1"></i>
                            </button>
                        </div>
                        
                        <!-- Gradient Transition Separator -->
                        <div v-show="showGuideAssignment" style="height: 35px; background: linear-gradient(180deg, #0073bc 0%, #ffffff 100%);"></div>

                        <!-- Content (Collapsible) -->
                        <div v-show="showGuideAssignment" class="bg-white">
                            <div class="px-5 pb-5 pt-3">
                                <div class="fs-6 text-muted" style="line-height: 1.7;">
                                    <p v-html="__('<strong>Asset Assignment History (Riwayat Serah Terima Aset).</strong>')"></p>
                                    
                                    <p v-html="__('Bagian ini adalah <span class=\'badge bg-primary-light text-primary px-2 py-0\'>Pusat Pelacakan Distribusi Barang</span>. Fungsi utamanya adalah untuk menjawab satu pertanyaan kritis di perusahaan: &quot;Barang ini sekarang ada di tangan siapa, sejak kapan, dan untuk keperluan apa?&quot;')"></p>

                                    <p class="mt-4 mb-2">{{ __('Mari kita bedah secara sangat mendetail setiap kolom dan fungsinya dari kiri ke kanan:') }}</p>

                                    <h5 class="fw-bold mt-4 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                        <i class="feather feather-list me-2"></i> {{ __('1. Judul Tabel: Asset Assignment History') }}
                                    </h5>
                                    <p class="mb-3" v-html="__('Ini adalah panel histori atau rekam jejak. Sistem ini mencatat setiap perpindahan tangan sebuah aset secara abadi. Tidak peduli sebuah barang sudah berpindah tangan 10 kali dalam setahun, semuanya akan <span class=\'fw-bold text-success\'>tercatat rapi di sini</span> sehingga Anda tidak akan pernah kehilangan jejak fisik barang tersebut.')"></p>

                                    <h5 class="fw-bold mt-4 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                        <i class="feather feather-box me-2"></i> {{ __('2. Kolom "Asset" (Nama Barang)') }}
                                    </h5>
                                    <p class="mb-3">{{ __('Menampilkan nama barang inventaris yang sedang atau pernah dipinjamkan.') }}</p>
                                    <ul class="mb-4" style="list-style-type: none; padding-left: 0;">
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-arrow-right text-secondary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Contoh di gambar:') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Laptop ASUS ROG Strix, Printer Epson L3210, Kamera DSLR Sony A7IV.') }}</span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-check-circle text-success me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Fungsi:') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Mengidentifikasi secara jelas barang fisik mana yang sedang dibicarakan dalam log (catatan) tersebut.') }}</span></div></li>
                                    </ul>

                                    <h5 class="fw-bold mt-4 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                        <i class="feather feather-user me-2"></i> {{ __('3. Kolom "Assigned To" (Penanggung Jawab / Peminjam)') }}
                                    </h5>
                                    <p class="mb-3">{{ __('Menunjukkan identitas karyawan, tim, atau divisi yang menerima tanggung jawab penuh atas barang tersebut saat serah terima dilakukan.') }}</p>
                                    <ul class="mb-4" style="list-style-type: none; padding-left: 0;">
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-arrow-right text-secondary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Contoh di gambar:') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Budi Santoso (Tim IT), Siti Rahma (HRD), Agus Pratama (Marketing).') }}</span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-shield text-info me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Fungsi:') }}</strong> <br><span style="font-size: 13.5px;" v-html="__('Jika suatu saat barang tersebut rusak, hilang, atau jadwal servisnya tiba, <span class=\'fw-bold text-danger\'>nama yang tertera di kolom inilah</span> yang akan langsung dihubungi atau dimintai pertanggungjawaban oleh perusahaan.')"></span></div></li>
                                    </ul>

                                    <h5 class="fw-bold mt-4 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                        <i class="feather feather-calendar me-2"></i> {{ __('4. Kolom "Date Assigned" (Tanggal Diserahkan)') }}
                                    </h5>
                                    <p class="mb-3">{{ __('Mencatat tanggal presisi kapan barang tersebut secara fisik dipindahtangankan (diserahkan) dari admin/gudang kepada karyawan yang bersangkutan.') }}</p>
                                    <ul class="mb-4" style="list-style-type: none; padding-left: 0;">
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-arrow-right text-secondary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Contoh di gambar:') }}</strong> <br><span style="font-size: 13.5px;">{{ __('10 Mei 2026, 01 Jun 2026.') }}</span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-clock text-primary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Fungsi:') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Sangat penting untuk menghitung durasi peminjaman dan menjadi bukti otentik kapan tanggung jawab barang beralih ke karyawan tersebut.') }}</span></div></li>
                                    </ul>

                                    <h5 class="fw-bold mt-4 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                        <i class="feather feather-rotate-ccw me-2"></i> {{ __('5. Kolom "Return Date" (Tanggal Pengembalian / Status)') }}
                                    </h5>
                                    <p class="mb-3" v-html="__('Ini adalah indikator status pelacakan <span class=\'badge bg-danger-light text-danger px-1 py-0\'>paling penting</span> di tabel ini. Kolom ini bisa berisi dua hal:')"></p>
                                    <ul class="mb-4" style="list-style-type: none; padding-left: 0;">
                                        <li class="mb-3 d-flex align-items-start"><span class="badge bg-warning text-dark me-3 mt-1">In Use</span><div><strong class="text-slate-800">{{ __('Indikator Kuning "In Use" (Sedang Digunakan):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Jika kolom ini memunculkan badge berwarna kuning bertuliskan "In Use", artinya sampai detik ini barang tersebut masih berada di tangan karyawan bersangkutan (belum dikembalikan ke gudang/perusahaan).') }}</span></div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-calendar text-success me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Tanggal spesifik (Contoh: 15 Jun 2026):') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Jika muncul tanggal, artinya barang tersebut sudah resmi dikembalikan pada tanggal tersebut. Peminjaman telah selesai dan tanggung jawab sudah kembali ke perusahaan.') }}</span></div></li>
                                    </ul>

                                    <h5 class="fw-bold mt-4 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                        <i class="feather feather-file-text me-2"></i> {{ __('6. Kolom "Notes" (Catatan / Keterangan)') }}
                                    </h5>
                                    <p class="mb-3">{{ __('Merupakan ruang untuk memberikan konteks atau alasan mengapa barang tersebut dipinjamkan atau diserahkan.') }}</p>
                                    <ul class="mb-4" style="list-style-type: none; padding-left: 0;">
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-arrow-right text-secondary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Contoh di gambar:') }}</strong> 
                                            <ul style="font-size: 13.5px; padding-left: 15px; margin-top: 5px;">
                                                <li class="mb-1">{{ __('"Serah terima unit baru untuk keperluan render grafis" (Memberikan alasan yang jelas mengapa tim IT butuh laptop spek tinggi).') }}</li>
                                                <li>{{ __('"Peminjaman sementara karena printer divisi rusak" (Mengindikasikan sifat pinjaman darurat).') }}</li>
                                            </ul>
                                        </div></li>
                                        <li class="mb-3 d-flex align-items-start"><i class="feather feather-message-square text-info me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Fungsi:') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Sangat berguna bagi auditor atau manajemen untuk memahami konteks operasional di balik distribusi aset. Catatan ini juga bisa berisi kelengkapan fisik saat diserahkan (misal: "Diserahkan beserta tas dan charger").') }}</span></div></li>
                                    </ul>
                                    
                                    <div class="alert alert-info border-0 bg-info bg-opacity-10 text-info mt-5 mb-0" style="border-radius: 12px; font-size: 13.5px;">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="feather feather-info me-2 fs-5"></i>
                                            <strong class="fs-6 text-slate-800">{{ __('Ringkasan Kehebatan Fitur Ini:') }}</strong>
                                        </div>
                                        <span v-html="__('Tabel ini bertindak sebagai <strong>&quot;CCTV Administratif&quot;</strong>. Dengan halaman ini, perusahaan terbebas dari masalah klasik seperti karyawan yang resign namun lupa mengembalikan inventaris (seperti laptop kantor), atau divisi yang saling lempar tanggung jawab ketika ada barang yang mendadak hilang. Semuanya tercatat dengan jejak audit yang jelas!')"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            
            <div v-if="props.tab === 'maintenance'">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3" style="color: #0073bc;">{{ __('Riwayat Perawatan & Servis') }}</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle text-nowrap">
                                <thead style="background-color: #ccecfd; color: #0073bc;">
                                    <tr>
                                        <th>{{ __('Aset') }}</th>
                                        <th>{{ __('Tanggal Servis') }}</th>
                                        <th>{{ __('Deskripsi Perbaikan') }}</th>
                                        <th>{{ __('Biaya') }}</th>
                                        <th>{{ __('Catatan Tambahan') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="log in displayMaintenanceLogs" :key="log.id">
                                        <td class="fw-bold">{{ log.asset?.name || '-' }}</td>
                                        <td>{{ formatDate(log.maintenance_date) }}</td>
                                        <td>{{ log.description }}</td>
                                        <td class="text-danger fw-bold">{{ formatRupiah(log.cost) }}</td>
                                        <td class="text-muted small">{{ log.notes || '-' }}</td>
                                    </tr>
                                    <tr v-if="!displayMaintenanceLogs || displayMaintenanceLogs.length === 0">
                                        <td colspan="5" class="text-center text-muted py-4">{{ __('Belum ada riwayat servis.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <!-- Edukasi & Panduan Perawatan (Servis) -->
            <div class="row mt-4 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                        <!-- Header Toggle -->
                        <div class="p-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background-color: #0073bc; color: white; cursor: pointer;" @click="showGuideMaintenance = !showGuideMaintenance">
                            <div class="d-flex align-items-center">
                                <div class="icon-box rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px; background-color: rgba(255, 193, 7, 0.15); border: 1px solid rgba(255, 193, 7, 0.5);">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffc107" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="mb-0 fw-bolder small" style="color: #ffc107; letter-spacing: 1px;">EDUKASI & PANDUAN</p>
                                    <h5 class="fw-bold mb-1" style="color: #ffc107;">Riwayat Servis & Perawatan</h5>
                                    <p class="mb-0 small" style="color: #e0f2fe;">Pelajari cara memantau jadwal servis dan melacak biaya perbaikan alat.</p>
                                </div>
                            </div>
                            <button @click.stop="showGuideMaintenance = !showGuideMaintenance" class="btn fw-bold px-4 rounded-pill shadow-sm" style="background-color: #ffc107; color: #0073bc; border: none;">
                                {{ showGuideMaintenance ? 'Sembunyikan' : 'Tampilkan' }} <i :class="showGuideMaintenance ? 'feather feather-chevron-up' : 'feather feather-chevron-down'" class="ms-1"></i>
                            </button>
                        </div>
                        
                        <!-- Gradient Transition Separator -->
                        <div v-show="showGuideMaintenance" style="height: 35px; background: linear-gradient(180deg, #0073bc 0%, #ffffff 100%);"></div>

                        <!-- Content (Collapsible) -->
                        <div v-show="showGuideMaintenance" class="bg-white">
                            <div class="px-5 pb-5 pt-3">
                                <div class="fs-6 text-muted" style="line-height: 1.7;">
                                <p v-html="__('<strong>Selamat Datang di Halaman Rekam Medis Aset!</strong>')"></p>
                                <p v-html="__('Sama seperti manusia yang butuh ke dokter, mesin, kendaraan, hingga AC kantor juga butuh diservis agar umurnya panjang. Halaman ini adalah tempat Anda mencatat <em>&quot;Kapan mobil operasional ganti oli?&quot;</em> atau <em>&quot;Berapa biaya perbaikan AC bulan lalu?&quot;</em>.')"></p>
                                
                                <p class="mt-4 mb-2">{{ __('Manfaat mencatat riwayat perbaikan di halaman ini:') }}</p>

                                <h5 class="fw-bold mt-4 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                    <i class="feather feather-dollar-sign me-2"></i> {{ __('1. Mencegah Boncoss (Kebocoran Biaya)') }}
                                </h5>
                                <p class="mb-3" v-html="__('Setiap kali ada perbaikan, Anda <span class=\'fw-bold text-danger\'>wajib memasukkan Biaya (Rp)</span> perbaikan tersebut di sini. Halaman ini akan menjumlahkan total biaya servis dari waktu ke waktu. Jika biaya servis sebuah motor ternyata sudah melebihi harga beli motor itu sendiri, maka Anda tahu bahwa sudah saatnya motor tersebut dijual saja daripada terus-menerus merugikan kantor!')"></p>

                                <h5 class="fw-bold mt-4 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                    <i class="feather feather-plus-square me-2"></i> {{ __('2. Bagaimana Cara Mencatat Servis Baru?') }}
                                </h5>
                                <p class="mb-3">{{ __('Sama seperti Serah Terima, untuk menambah catatan perbaikan baru:') }}</p>
                                <ul class="mb-4" style="list-style-type: none; padding-left: 0;">
                                    <li class="mb-3 d-flex align-items-start"><i class="feather feather-arrow-right text-secondary me-3 mt-1"></i><div><span style="font-size: 13.5px;" v-html="__('Kembalilah ke halaman tab <strong class=\'text-slate-800\'>&quot;Manajemen Aset&quot;</strong>.')"></span></div></li>
                                    <li class="mb-3 d-flex align-items-start"><i class="feather feather-arrow-right text-secondary me-3 mt-1"></i><div><span style="font-size: 13.5px;">{{ __('Cari nama barang yang rusak atau baru saja selesai diservis.') }}</span></div></li>
                                    <li class="mb-3 d-flex align-items-start"><i class="feather feather-arrow-right text-secondary me-3 mt-1"></i><div><span style="font-size: 13.5px;" v-html="__('Klik ikon obeng/kunci pas (<i class=\'fas fa-wrench text-secondary fw-bold\'></i> <strong class=\'text-slate-800\'>Servis</strong>) di sebelah kanan baris barang tersebut, lalu isi tanggal, keluhan/jenis servis, dan biayanya.')"></span></div></li>
                                </ul>

                                <h5 class="fw-bold mt-4 mb-3 d-flex align-items-center" style="color: #ea580c;">
                                    <i class="feather feather-cpu me-2"></i> {{ __('3. Tanya AI: Prediksi Jadwal Perawatan Otomatis') }}
                                </h5>
                                <p class="mb-3" v-html="__('Capek mengingat jadwal servis rutin seperti AC (tiap 3 bulan) atau Ganti Oli (tiap bulan)? Anda bisa memanfaatkan tombol biru <strong class=\'text-slate-800\'>&quot;Prediksi Perawatan Pakai AI&quot;</strong> di atas. Kecerdasan Buatan kita akan menganalisis nama barang Anda (contoh: &quot;AC Daikin&quot;) dan secara otomatis membuatkan <span class=\'badge bg-primary-light text-primary px-1 py-0\'>jadwal prediksi</span> kapan sebaiknya barang itu diservis lagi agar tidak tiba-tiba rusak total!')"></p>
                                
                                <div class="alert alert-info border-0 bg-info bg-opacity-10 text-info mt-5 mb-0" style="border-radius: 12px; font-size: 13.5px;">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="feather feather-info me-2 fs-5"></i>
                                        <strong class="fs-6 text-slate-800">{{ __('Pesan penting:') }}</strong>
                                    </div>
                                    <span v-html="__('<strong class=\'text-info fw-bold\'>Nota adalah bukti!</strong> Biasakan untuk menulis rincian keluhan dengan jelas, misal: &quot;Ganti Kompresor AC dan tambah Freon&quot;, agar di kemudian hari Anda bisa menuntut garansi tukang servis jika AC kembali rusak di titik yang sama.')"></span>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            
            <div v-if="props.tab === 'settings'">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4" style="color: #0073bc;"><i class="feather feather-settings me-2"></i>{{ __('Pengaturan Manajemen Aset') }}</h5>
                        
                        <form @submit.prevent="saveSettings">
                        <div class="row g-4">
                            <!-- Kategori Aset -->
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light">
                                    <h6 class="fw-bold text-dark mb-3"><i class="feather feather-list text-primary me-2"></i>{{ __('Kategori Master Aset') }}</h6>
                                    <p class="small text-muted mb-3">{{ __('Kelola daftar kategori barang (misal: Elektronik, Kendaraan, Mebel) untuk keseragaman data.') }}</p>
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <span class="badge bg-secondary">{{ __('Elektronik') }}</span>
                                        <span class="badge bg-secondary">{{ __('Kendaraan') }}</span>
                                        <span class="badge bg-secondary">{{ __('Mebel / Furnitur') }}</span>
                                        <span class="badge bg-secondary">{{ __('Mesin & Alat Berat') }}</span>
                                        <span class="badge bg-secondary">{{ __('Bangunan') }}</span>
                                    </div>
                                    <button class="btn btn-sm btn-outline-primary rounded-pill"><i class="feather feather-plus"></i> {{ __('Tambah Kategori Baru') }}</button>
                                </div>
                            </div>

                            <!-- Format Penomoran -->
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light h-100">
                                    <h6 class="fw-bold text-dark mb-3"><i class="feather feather-hash text-success me-2"></i>{{ __('Format Penomoran Otomatis') }}</h6>
                                    <p class="small text-muted mb-3">{{ __('Tentukan format standar untuk kode aset/barang baru.') }}</p>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">{{ __('Prefix (Awalan) Kode') }}</label>
                                        <input type="text" class="form-control form-control-sm" value="INV-" :placeholder="__('Misal: INV- atau AST-')">
                                    </div>
                                    <div class="form-text small">{{ __('Contoh hasil') }}: <strong>INV-2026-0001</strong></div>
                                </div>
                            </div>

                            <!-- Notifikasi & Alarm -->
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light h-100">
                                    <h6 class="fw-bold text-dark mb-3"><i class="feather feather-bell text-warning me-2"></i>{{ __('Notifikasi & Pengingat') }}</h6>
                                    <p class="small text-muted mb-3">{{ __('Atur alarm peringatan otomatis dari sistem.') }}</p>
                                    <div class="form-check form-switch mb-2">
                                        <input class="form-check-input" type="checkbox" id="notifGaransi" checked>
                                        <label class="form-check-label small" for="notifGaransi">{{ __('Peringatan H-7 Garansi Akan Habis') }}</label>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="notifServis" checked>
                                        <label class="form-check-label small" for="notifServis">{{ __('Peringatan Jadwal Servis Berkala Aset') }}</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Pengaturan Cetak Label -->
                            <div class="col-md-6">
                                <div class="p-3 border rounded-3 bg-light h-100">
                                    <h6 class="fw-bold text-dark mb-3"><i class="feather feather-printer text-info me-2"></i>{{ __('Format Stiker / Label QR') }}</h6>
                                    <p class="small text-muted mb-3">{{ __('Sesuaikan tampilan stiker barcode yang akan dicetak.') }}</p>
                                    <div class="mb-3">
                                        <label class="form-label small fw-bold">{{ __('Ukuran Kertas Stiker') }}</label>
                                        <select class="form-select form-select-sm">
                                            <option>{{ __('A4 (Banyak Label)') }}</option>
                                            <option>{{ __('Kertas Thermal (Pencetak Kasir)') }}</option>
                                            <option>{{ __('Label Standar (50x30mm)') }}</option>
                                        </select>
                                    </div>
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" id="includeLogo" checked>
                                        <label class="form-check-label small" for="includeLogo">{{ __('Sertakan Nama/Logo Perusahaan di Stiker') }}</label>
                                    </div>
                                </div>
                            </div>
                            <!-- Keamanan Akses Scan QR -->
                            <div class="col-md-12">
                                <div class="p-3 border rounded-3 bg-light">
                                    <h6 class="fw-bold text-dark mb-3"><i class="feather feather-shield text-danger me-2"></i>{{ __('Keamanan Akses Scan QR') }}</h6>
                                    <div class="alert border-0 shadow-sm rounded-3 mb-4" style="background-color: #fff3cd; border-left: 4px solid #ffc107 !important;">
                                        <strong>Info Penting:</strong> Fitur ini mengatur tingkat privasi data aset Anda ketika stiker QR Code pada barang fisik di-scan menggunakan kamera HP.
                                        <ul>
                                            <li class="mt-1"><strong>Level Publik:</strong> Siapa saja yang men-scan akan langsung melihat spesifikasi aset (cocok untuk barang umum).</li>
                                            <li class="mt-1"><strong>Mode PIN:</strong> Aman! Orang yang men-scan wajib memasukkan PIN Master agar bisa melihat datanya. Berikan PIN ini hanya kepada karyawan/staf internal yang berhak.</li>
                                        </ul>
                                    </div>
                                    
                                    <div class="row">
                                        <div :class="settingsForm.qr_security_level === 'pin' ? 'col-md-6' : 'col-md-12'">
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">{{ __('Tingkat Keamanan') }}</label>
                                                <select class="form-select form-select-sm" v-model="settingsForm.qr_security_level">
                                                    <option value="public">{{ __('Level 1: Publik (Langsung Terbuka Tanpa Password)') }}</option>
                                                    <option value="pin">{{ __('Level 2: Mode PIN Perusahaan') }}</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div v-if="settingsForm.qr_security_level === 'pin'" class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">{{ __('PIN Master Perusahaan (4-6 Digit)') }}</label>
                                                <input type="text" class="form-control form-control-sm" v-model="settingsForm.qr_global_pin" :placeholder="__('Contoh: 123456')">
                                                <div class="form-text small">{{ __('Karyawan harus memasukkan PIN ini saat men-scan QR Code.') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold" :disabled="settingsForm.processing">
                                <span v-if="settingsForm.processing" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                {{ __('Simpan Pengaturan') }}
                            </button>
                        </div>
                        </form>
                    </div>
                </div>
            <!-- Edukasi & Panduan Pengaturan -->
            <div class="row mt-4 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                        <!-- Header Toggle -->
                        <div class="p-4 d-flex align-items-center justify-content-between flex-wrap gap-3" style="background-color: #0073bc; color: white; cursor: pointer;" @click="showGuideSettings = !showGuideSettings">
                            <div class="d-flex align-items-center">
                                <div class="icon-box rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0" style="width: 50px; height: 50px; background-color: rgba(255, 193, 7, 0.15); border: 1px solid rgba(255, 193, 7, 0.5);">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ffc107" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                                        <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="mb-0 fw-bolder small" style="color: #ffc107; letter-spacing: 1px;">{{ __('EDUKASI & PANDUAN') }}</p>
                                    <h5 class="fw-bold mb-1" style="color: #ffc107;">{{ __('Pengaturan Sistem Aset') }}</h5>
                                    <p class="mb-0 small" style="color: #e0f2fe;">{{ __('Pelajari apa saja yang bisa Anda sesuaikan di halaman konfigurasi ini.') }}</p>
                                </div>
                            </div>
                            <button @click.stop="showGuideSettings = !showGuideSettings" class="btn fw-bold px-4 rounded-pill shadow-sm" style="background-color: #ffc107; color: #0073bc; border: none;">
                                {{ showGuideSettings ? __('Sembunyikan') : __('Tampilkan') }} <i :class="showGuideSettings ? 'feather feather-chevron-up' : 'feather feather-chevron-down'" class="ms-1"></i>
                            </button>
                        </div>
                        
                        <!-- Gradient Transition Separator -->
                        <div v-show="showGuideSettings" style="height: 35px; background: linear-gradient(180deg, #0073bc 0%, #ffffff 100%);"></div>

                        <!-- Content (Collapsible) -->
                        <div v-show="showGuideSettings" class="bg-white">
                            <div class="px-5 pb-5 pt-3">
                                <div class="fs-6 text-muted" style="line-height: 1.7;">
                                <p v-html="__('<strong>Halaman Pengaturan (Konfigurasi Sistem)</strong>')"></p>
                                <p v-html="__('Diibaratkan seperti ruang kendali utama, halaman Pengaturan adalah tempat di mana Anda bisa mengubah <span class=\'badge bg-primary-light text-primary px-2 py-0\'>aturan main</span> dan menyesuaikan cara kerja fitur Manajemen Aset agar pas dengan kebutuhan unik perusahaan Anda.')"></p>
                                
                                <p class="mt-4 mb-2">{{ __('Berikut adalah panduan fungsi dari masing-masing panel pengaturan di bawah ini:') }}</p>

                                <ul class="mb-4" style="list-style-type: none; padding-left: 0;">
                                    <li class="mb-3 d-flex align-items-start"><i class="feather feather-folder text-primary me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Kategori Master Aset:') }}</strong> <br><span style="font-size: 13.5px;" v-html="__('Gunakan panel ini untuk menyeragamkan pengelompokan barang (seperti Elektronik, Kendaraan, dll) agar data lebih <span class=\'fw-bold text-success\'>rapi dan mudah difilter</span> saat pencarian.')"></span></div></li>
                                    <li class="mb-3 d-flex align-items-start"><i class="feather feather-hash text-info me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Format Penomoran Otomatis:') }}</strong> <br><span style="font-size: 13.5px;" v-html="__('Anda bisa menentukan kode unik awalan (seperti AST-2026-XXX) yang akan <span class=\'badge bg-info-light text-info px-1 py-0\'>digenerate otomatis</span> oleh sistem setiap kali ada aset baru yang didaftarkan, agar pendataan tidak berantakan.')"></span></div></li>
                                    <li class="mb-3 d-flex align-items-start"><i class="feather feather-bell text-warning me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Notifikasi & Pengingat:') }}</strong> <br><span style="font-size: 13.5px;" v-html="__('Aktifkan fitur ini agar sistem dapat proaktif mengirimkan email peringatan kepada Anda sebelum masa garansi aset habis atau saat jadwal servis berkala sudah dekat. <span class=\'fw-bold text-warning\'>Tidak perlu lagi mengingat-ingat manual!</span>')"></span></div></li>
                                    <li class="mb-3 d-flex align-items-start"><i class="feather feather-printer text-success me-3 mt-1"></i><div><strong class="text-slate-800">{{ __('Pengaturan Cetak Label:') }}</strong> <br><span style="font-size: 13.5px;">{{ __('Sesuaikan ukuran kertas stiker QR Code yang ingin dicetak dan aktifkan opsi untuk menyematkan Logo Perusahaan Anda di dalam stiker tersebut agar aset terlihat lebih profesional.') }}</span></div></li>
                                </ul>
                                
                                <div class="alert alert-info border-0 bg-info bg-opacity-10 text-info mt-5 mb-0" style="border-radius: 12px; font-size: 13.5px;">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="feather feather-info me-2 fs-5"></i>
                                        <strong class="fs-6 text-slate-800">{{ __('Catatan:') }}</strong>
                                    </div>
                                    <span v-html="__('<strong class=\'text-info fw-bold\'>Antarmuka (*UI*) Pengaturan ini sudah mencerminkan fitur-fitur penting yang Anda butuhkan.</strong> Silakan telusuri panel di bawah untuk melihat gambaran cara kerjanya.')"></span>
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

    <!-- Modal Form -->
    <div v-if="isModalOpen" class="custom-modal-backdrop" @click="closeModal"></div>
    <Transition name="modal-pop">
        <div v-if="isModalOpen" class="custom-modal-wrapper d-flex align-items-center justify-content-center">
            <div class="custom-modal-dialog">
                <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showAssetFormGuide}">
                    
                    <!-- INFO PANEL -->
                    <div class="kpi-info-panel" :class="{'show-info': showAssetFormGuide}">
                        <div class="p-4 h-100 overflow-auto">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0" style="color: #0073bc;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Registrasi') }}</h6>
                                <button type="button" @click="showAssetFormGuide = false" class="btn-close" style="font-size: 10px;"></button>
                            </div>
                            
                            <div class="mb-3">
                                <strong class="d-block text-slate-800" style="font-size: 13px;">{{ __('1. Informasi Dasar') }}</strong>
                                <span class="text-muted" style="font-size: 11px; line-height: 1.4; display: block; margin-top: 2px;">
                                    Isi data fisik aset. Manfaatkan fitur <b class="text-primary">AI Auto-Fill</b> di kanan atas untuk langsung mengisi otomatis seluruh form ini hanya dengan mengunggah foto nota!
                                </span>
                            </div>

                            <div class="mb-3">
                                <strong class="d-block text-slate-800" style="font-size: 13px;">{{ __('2. Penilaian & Depresiasi') }}</strong>
                                <span class="text-muted" style="font-size: 11px; line-height: 1.4; display: block; margin-top: 2px;">
                                    Masukkan harga beli dan perkiraan umur pakainya (dalam bulan). Untuk <b>Nilai Residu</b> (harga sisa di akhir masa pakai), cukup klik tombol <b class="text-primary">Hitung AI</b> agar diestimasi otomatis.
                                </span>
                            </div>

                            <div class="mb-3">
                                <strong class="d-block text-slate-800" style="font-size: 13px;">{{ __('3. Dokumen & Foto') }}</strong>
                                <span class="text-muted" style="font-size: 11px; line-height: 1.4; display: block; margin-top: 2px;">
                                    Sangat disarankan mengunggah <b>Foto Fisik Aset</b> dan <b>Nota Pembelian</b> (PDF/Gambar) agar pelacakan dan klaim garansi lebih mudah dan aman.
                                </span>
                            </div>

                            <div class="mb-0">
                                <strong class="d-block text-slate-800" style="font-size: 13px;">{{ __('4. Penempatan') }}</strong>
                                <span class="text-muted" style="font-size: 11px; line-height: 1.4; display: block; margin-top: 2px;">
                                    Tentukan siapa <b>Penanggung Jawab</b> yang saat ini memegang aset tersebut, atau ketikkan lokasi ruangan tempat aset berada.
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- MAIN CONTENT -->
                    <div class="modal-content border-0 shadow-2xl overflow-hidden position-relative" style="border-radius: 24px; z-index: 10;">
                        <div class="modal-header border-bottom px-4 py-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(to right, #f8fafc, #e0f2fe);">
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-white text-info rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 48px; height: 48px;">
                                    <i class="feather feather-monitor fs-5"></i>
                                </div>
                                <div>
                                    <h5 class="modal-title fw-bolder text-dark mb-0">{{ isEditMode ? __('Edit Data Aset') : __('Registrasi Aset Baru') }}</h5>
                                    <p class="text-muted small mb-0">{{ isEditMode ? __('Perbarui rincian dan nilai aset saat ini.') : __('Daftarkan aset perusahaan untuk dilacak nilai depresiasinya.') }}</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" @click="showAssetFormGuide = !showAssetFormGuide" 
                                        class="btn btn-sm btn-outline-primary border-0 rounded-circle d-flex align-items-center justify-content-center bg-white shadow-sm" 
                                        style="width: 36px; height: 36px; padding: 0; color: #0073bc;" :title="__('Panduan Form')">
                                    <i class="fas fa-question-circle"></i>
                                </button>
                                <button type="button" class="btn-close-custom bg-white shadow-sm" @click="closeModal">
                                    <i class="feather feather-x"></i>
                                </button>
                            </div>
                        </div>
                    
                    <form @submit.prevent="submitForm">
                        <div class="modal-body p-4 bg-white" style="max-height: 65vh; overflow-y: auto; overflow-x: hidden;">
                            <div class="row g-4 px-1">
                                <!-- Info Dasar -->
                                <div class="col-12 mb-1 d-flex justify-content-between align-items-center">
                                    <h6 class="fw-bold text-uppercase text-primary small mb-0 ls-1 d-flex align-items-center">
                                        <i class="feather feather-info me-2"></i>{{ __('Informasi Dasar') }}
                                    </h6>
                                    <button v-if="!isEditMode" type="button" @click="triggerScanReceipt" class="btn btn-sm rounded-pill d-flex align-items-center gap-1 border-0 fw-bold" style="background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); color: #4338ca;" :disabled="isScanningReceipt">
                                        <i class="fas fa-magic" :class="{'fa-spin': isScanningReceipt}"></i>
                                        {{ isScanningReceipt ? __('Memindai AI...') : __('AI Auto-Fill (Scan Nota)') }}
                                    </button>
                                    <input type="file" ref="receiptScanInput" @change="handleScanReceipt" accept=".jpg,.jpeg,.png" class="d-none">
                                </div>
                                <div :class="isEditMode ? 'col-md-12' : 'col-md-8'">
                                    <label class="form-label fw-bold">{{ __('Nama Aset') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg border shadow-sm rounded-4" v-model="form.name" required :placeholder="__('Contoh: Macbook Pro M2')">
                                </div>
                                <div class="col-md-4" v-if="!isEditMode">
                                    <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                        <span>{{ __('Jumlah (Qty)') }} <span class="text-danger">*</span></span>
                                        <div class="info-tooltip tooltip-right" :data-tooltip="__('Sistem akan otomatis menggandakan aset ini sesuai jumlah yang diinputkan.')">
                                            <i class="feather feather-help-circle text-primary" style="font-size: 14px;"></i>
                                        </div>
                                    </label>
                                    <input type="text" class="form-control form-control-lg border shadow-sm rounded-4 text-center" :value="form.qty" @input="e => form.qty = e.target.value.replace(/[^0-9]/g, '')" required placeholder="1">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                        <span>{{ __('Merk / Brand') }}</span>
                                        <div class="info-tooltip tooltip-right" :data-tooltip="__('Opsional. Contoh: Apple, Samsung, Epson')">
                                            <i class="feather feather-help-circle text-primary" style="font-size: 14px;"></i>
                                        </div>
                                    </label>
                                    <input type="text" class="form-control form-control-lg border shadow-sm rounded-4" v-model="form.brand" :placeholder="__('Contoh: Apple')">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                        <span>{{ __('Kategori') }} <span class="text-danger">*</span></span>
                                        <div class="info-tooltip" :data-tooltip="__('Pilih atau ketik kategori baru untuk aset Anda.')">
                                            <i class="feather feather-help-circle text-primary" style="font-size: 14px;"></i>
                                        </div>
                                    </label>
                                    <input type="text" list="categoryOptions" class="form-control form-control-lg border shadow-sm rounded-4" v-model="form.category" required :placeholder="__('Pilih atau ketik kategori...')">
                                    <datalist id="categoryOptions">
                                        <option v-for="cat in uniqueCategories" :key="cat" :value="cat"></option>
                                    </datalist>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                        <span>{{ __('Lokasi') }}</span>
                                        <div class="info-tooltip" :data-tooltip="__('Lokasi fisik tempat aset ini berada (contoh: Gudang, Kantor Cabang, Toko A).')">
                                            <i class="feather feather-help-circle text-primary" style="font-size: 14px;"></i>
                                        </div>
                                    </label>
                                    <input type="text" class="form-control form-control-lg border shadow-sm rounded-4" v-model="form.location" :placeholder="__('Contoh: Kantor Utama')">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('Tanggal Beli') }} <span class="text-danger">*</span></label>
                                    <div class="row g-2">
                                        <div class="col-4">
                                            <select class="form-select form-select-lg border shadow-sm rounded-4 text-center px-1" v-model="purchaseDay" required style="font-size: 15px;">
                                                <option value="" disabled>{{ __('Tgl') }}</option>
                                                <option v-for="d in 31" :key="d" :value="d">{{ d }}</option>
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <select class="form-select form-select-lg border shadow-sm rounded-4 text-center px-1" v-model="purchaseMonth" required style="font-size: 15px;">
                                                <option value="" disabled>{{ __('Bulan') }}</option>
                                                <option :value="1">{{ __('Jan') }}</option>
                                                <option :value="2">{{ __('Feb') }}</option>
                                                <option :value="3">{{ __('Mar') }}</option>
                                                <option :value="4">{{ __('Apr') }}</option>
                                                <option :value="5">{{ __('Mei') }}</option>
                                                <option :value="6">{{ __('Jun') }}</option>
                                                <option :value="7">{{ __('Jul') }}</option>
                                                <option :value="8">{{ __('Agu') }}</option>
                                                <option :value="9">{{ __('Sep') }}</option>
                                                <option :value="10">{{ __('Okt') }}</option>
                                                <option :value="11">{{ __('Nov') }}</option>
                                                <option :value="12">{{ __('Des') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <select class="form-select form-select-lg border shadow-sm rounded-4 text-center px-1" v-model="purchaseYear" required style="font-size: 15px;">
                                                <option value="" disabled>{{ __('Tahun') }}</option>
                                                <option v-for="y in years" :key="y" :value="y">{{ y }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <input type="hidden" v-model="form.purchase_date" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                        <span>{{ __('Kondisi Fisik') }} <span class="text-danger">*</span></span>
                                    </label>
                                    <select class="form-select form-select-lg border shadow-sm rounded-4" v-model="form.condition" required>
                                        <option value="Baik" class="text-success">{{ __('Baik') }}</option>
                                        <option value="Perlu Perawatan" class="text-warning">{{ __('Perlu Perawatan') }}</option>
                                        <option value="Rusak" class="text-danger">{{ __('Rusak') }}</option>
                                        <option value="Hilang" class="text-secondary">{{ __('Hilang') }}</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                        <span>{{ __('Status Aset') }} <span class="text-danger">*</span></span>
                                    </label>
                                    <select class="form-select form-select-lg border shadow-sm rounded-4" v-model="form.status" required>
                                        <option value="Aktif" class="text-success">{{ __('Aktif') }}</option>
                                        <option value="Dalam Perbaikan" class="text-warning">{{ __('Dalam Perbaikan') }}</option>
                                        <option value="Lelang" class="text-primary">{{ __('Lelang') }}</option>
                                        <option value="Terjual" class="text-info">{{ __('Terjual') }}</option>
                                        <option value="Dihibahkan" class="text-secondary">{{ __('Dihibahkan') }}</option>
                                        <option value="Afkir / Dibuang" class="text-danger">{{ __('Afkir / Dibuang') }}</option>
                                    </select>
                                </div>

                                <!-- Nilai & Depresiasi -->
                                <div class="col-12 mt-4 mb-1">
                                    <h6 class="fw-bold text-uppercase text-success small mb-0 ls-1 border-top pt-4 d-flex align-items-center">
                                        <i class="feather feather-trending-down me-2"></i>{{ __('Penilaian & Depresiasi') }}
                                    </h6>
                                </div>
                                <div class="col-md-8 mb-3">
                                    <label class="form-label fw-bold">{{ __('Harga Beli (Rp)') }} <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-lg shadow-sm rounded-4 overflow-hidden border">
                                        <span class="input-group-text bg-success-subtle border-0 text-success fw-bold">Rp</span>
                                        <input type="text" class="form-control border-0 fw-semibold text-dark" :value="formatInputRupiah(form.purchase_price)" @input="e => form.purchase_price = parseRupiah(e.target.value)" required placeholder="0">
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                        <span>{{ __('Garansi (Opsional)') }}</span>
                                    </label>
                                    <div class="input-group input-group-lg shadow-sm rounded-4 overflow-hidden border">
                                        <input type="text" class="form-control border-0 fw-semibold text-dark text-center" :value="form.warranty_months" @input="e => form.warranty_months = e.target.value.replace(/[^0-9]/g, '')" :placeholder="__('Mis: 12')">
                                        <span class="input-group-text bg-light border-0 text-muted">{{ __('Bulan') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                        <span>{{ __('Umur Aset') }} <span class="text-danger">*</span></span>
                                        <div class="info-tooltip" :data-tooltip="__('Berapa bulan aset ini diperkirakan dapat digunakan? (Misal: 4 Tahun = 48 Bulan)')">
                                            <i class="feather feather-help-circle text-success" style="font-size: 14px;"></i>
                                        </div>
                                    </label>
                                    <div class="input-group input-group-lg shadow-sm rounded-4 overflow-hidden border">
                                        <input type="text" class="form-control border-0 fw-semibold text-dark text-center" :value="form.estimated_life_months" @input="e => form.estimated_life_months = e.target.value.replace(/[^0-9]/g, '')" required :placeholder="__('Mis: 48')">
                                        <span class="input-group-text bg-light border-0 text-muted">{{ __('Bulan') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label fw-bold d-flex justify-content-between align-items-center">
                                        <span>{{ __('Nilai Residu') }} <span class="text-danger">*</span></span>
                                        <div class="info-tooltip tooltip-right" :data-tooltip="__('Perkiraan harga jual/sisa aset saat masa pakainya habis. Isi 0 jika aset akan tak bernilai.')">
                                            <i class="feather feather-help-circle text-success" style="font-size: 14px;"></i>
                                        </div>
                                    </label>
                                    <div class="input-group input-group-lg shadow-sm rounded-4 overflow-hidden border flex-nowrap" :class="{'border-primary shadow-lg': isPredicting}">
                                        <span class="input-group-text bg-success-subtle border-0 text-success fw-bold">Rp</span>
                                        <input type="text" class="form-control border-0 fw-semibold text-dark" style="min-width: 80px;" :value="formatInputRupiah(form.salvage_value)" @input="e => form.salvage_value = parseRupiah(e.target.value)" required placeholder="0">
                                        <button type="button" @click="predictSalvageValue" :disabled="isPredicting" class="btn btn-primary d-flex align-items-center px-3 gradient-btn flex-shrink-0" style="border-radius: 0;">
                                            <i v-if="!isPredicting" class="feather feather-cpu me-2"></i>
                                            <span v-if="isPredicting" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true" style="width: 14px; height: 14px; border-width: 2px;"></span>
                                            <span class="fw-bold" style="font-size: 14px;">{{ __('Hitung AI') }}</span>
                                        </button>
                                    </div>
                                    <div v-if="form.salvage_value > 0" class="mt-2 text-primary" style="font-size: 12px;">
                                        <i class="feather feather-info me-1"></i> {{ __('Dibantu AI berdasarkan kategori & umur ekonomis.') }}
                                    </div>
                                </div>

                                <!-- Unggah Dokumen & Foto -->
                                <div class="col-12 mt-4 mb-1">
                                    <h6 class="fw-bold mb-0 text-primary d-flex align-items-center">
                                        <i class="feather feather-image me-2 bg-primary text-white p-1 rounded-circle" style="font-size: 14px;"></i>
                                        {{ __('DOKUMEN & FOTO') }} <span class="text-muted small ms-2 fw-normal">{{ __('(Opsional)') }}</span>
                                    </h6>
                                    <hr class="mt-2 mb-3 border-light border-2">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('Foto Fisik Aset') }}</label>
                                    <div class="position-relative overflow-hidden rounded-4">
                                        <input type="file" @change="handlePhotoUpload" class="position-absolute w-100 h-100" accept="image/*" style="opacity: 0; cursor: pointer; z-index: 10; top: 0; left: 0;">
                                        <div class="bg-light p-3 text-center transition-all d-flex flex-column justify-content-center align-items-center" :class="{'bg-primary-subtle border-primary': photoPreview}" style="border: 2px dashed #cbd5e1; min-height: 130px;">
                                            <div v-if="!photoPreview">
                                                <i class="feather feather-upload-cloud fs-2 text-primary mb-2"></i>
                                                <p class="mb-0 small text-muted fw-semibold">{{ __('Pilih Foto Aset') }}</p>
                                            </div>
                                            <div v-else class="position-relative" style="z-index: 1;">
                                                <img :src="photoPreview" class="img-fluid rounded-3 shadow-sm" style="max-height: 90px; object-fit: contain;">
                                                <div class="mt-2 small text-primary fw-bold"><i class="feather feather-edit-2 me-1"></i>{{ __('Ganti Foto') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">{{ __('Nota / Invoice') }}</label>
                                    <div class="position-relative overflow-hidden rounded-4">
                                        <input type="file" @change="handleReceiptUpload" class="position-absolute w-100 h-100" accept=".jpg,.jpeg,.png,.pdf" style="opacity: 0; cursor: pointer; z-index: 10; top: 0; left: 0;">
                                        <div class="bg-light p-3 text-center transition-all d-flex flex-column justify-content-center align-items-center" :class="{'bg-primary-subtle border-primary': receiptPreview}" style="border: 2px dashed #cbd5e1; min-height: 130px;">
                                            <div v-if="!receiptPreview">
                                                <i class="feather feather-file-text fs-2 text-primary mb-2"></i>
                                                <p class="mb-0 small text-muted fw-semibold">{{ __('Pilih Nota/PDF') }}</p>
                                            </div>
                                            <div v-else-if="receiptPreview !== 'pdf_mode'" class="position-relative" style="z-index: 1;">
                                                <img :src="receiptPreview" class="img-fluid rounded-3 shadow-sm" style="max-height: 90px; object-fit: contain;">
                                                <div class="mt-2 small text-primary fw-bold"><i class="feather feather-edit-2 me-1"></i>{{ __('Ganti Nota') }}</div>
                                            </div>
                                            <div v-else class="position-relative text-center" style="z-index: 1;">
                                                <i class="feather feather-file-text fs-1 text-danger mb-1"></i>
                                                <div class="small fw-bold text-dark">{{ __('File PDF Terpilih') }}</div>
                                                <div class="mt-1 small text-primary fw-bold"><i class="feather feather-edit-2 me-1"></i>{{ __('Ganti File') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Lokasi & Penempatan -->
                                <div class="col-12 mt-4 mb-1">
                                    <h6 class="fw-bold text-uppercase text-warning small mb-0 ls-1 border-top pt-4 d-flex align-items-center" style="color: #d97706 !important;">
                                        <i class="feather feather-map-pin me-2"></i>{{ __('Lokasi & Penempatan') }}
                                    </h6>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('Penanggung Jawab') }}</label>
                                    <div class="input-group input-group-lg border shadow-sm rounded-4 overflow-hidden">
                                        <span class="input-group-text bg-white border-0 text-muted"><i class="feather feather-user"></i></span>
                                        <input type="text" list="employeeListIndex1" class="form-control border-0" v-model="form.assigned_to" :placeholder="__('Nama Karyawan atau Departemen')">
                                        <datalist id="employeeListIndex1">
                                            <option v-for="emp in props.employees" :key="emp.name" :value="emp.name">
                                                {{ emp.department_or_class ? emp.department_or_class + (emp.position ? ' - ' + emp.position : '') : '' }}
                                            </option>
                                        </datalist>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold">{{ __('Catatan Tambahan') }}</label>
                                    <textarea class="form-control form-control-lg border shadow-sm rounded-4 bg-light" v-model="form.notes" rows="2" :placeholder="__('Spesifikasi, serial number, lokasi fisik, dsb...')"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer bg-light border-top px-4 py-3 rounded-bottom-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-danger text-white shadow-sm btn-lg rounded-pill px-4 fw-bold" @click="closeModal">{{ __('Batal') }}</button>
                            <button type="submit" class="btn btn-info btn-lg rounded-pill px-5 text-white shadow-sm fw-bolder gradient-btn" :disabled="form.processing">
                                <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                <i v-else class="feather feather-save me-2"></i>
                                {{ isEditMode ? __('Simpan Perubahan') : __('Daftarkan Aset') }}
                            </button>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </div>

        <!-- Modal Assignment (Peminjaman/Penyerahan) -->
        <div v-if="showAssignmentModal" class="custom-modal-backdrop custom-modal-wrapper d-flex justify-content-center align-items-center" style="z-index: 1055;">
            <div class="modal-dialog-custom modal-dialog-centered" style="max-width: 500px; width: 100%;">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden bg-white position-relative">
                    <div class="modal-header px-4 py-3 border-0 d-flex justify-content-between align-items-center bg-info text-white">
                        <h5 class="fw-bold mb-0"><i class="feather feather-user-check me-2"></i>{{ __('Serahkan Aset') }}</h5>
                        <button type="button" class="btn-close btn-close-white" @click="showAssignmentModal = false"></button>
                    </div>
                    <form @submit.prevent="submitAssignment">
                        <div class="modal-body p-4">
                            <div class="mb-3">
                                <label class="form-label">{{ __('Penanggung Jawab Baru') }}</label>
                                <input type="text" list="employeeListIndex2" class="form-control" v-model="assignmentForm.assigned_to" required :placeholder="__('Contoh: Budi Santoso')">
                                <datalist id="employeeListIndex2">
                                    <option v-for="emp in props.employees" :key="emp.name" :value="emp.name">
                                        {{ emp.department_or_class ? emp.department_or_class + (emp.position ? ' - ' + emp.position : '') : '' }}
                                    </option>
                                </datalist>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">{{ __('Tanggal Diserahkan') }} <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" v-model="assignmentForm.date_assigned" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">{{ __('Catatan / Kondisi Saat Diserahkan') }}</label>
                                <textarea class="form-control" v-model="assignmentForm.notes" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer px-4 py-3 bg-light border-0">
                            <button type="button" class="btn btn-light" @click="showAssignmentModal = false">{{ __('Batal') }}</button>
                            <button type="submit" class="btn btn-info text-white fw-bold px-4">{{ __('Simpan Penyerahan') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Maintenance (Catat Servis) -->
        <div v-if="showMaintenanceModal" class="custom-modal-backdrop custom-modal-wrapper d-flex justify-content-center align-items-center" style="z-index: 1055;">
            <div class="modal-dialog-custom modal-dialog-centered" style="max-width: 500px; width: 100%;">
                <div class="modal-content border-0 shadow-lg overflow-hidden bg-white position-relative" style="border-radius: 24px;">
                    <div class="modal-header border-bottom px-4 py-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(to right, #f8fafc, #e0f2fe);">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-white text-info rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 48px; height: 48px;">
                                <i class="fas fa-wrench fs-5" style="color: #6366f1;"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bolder text-dark mb-0">{{ __('Catat Servis / Maintenance') }}</h5>
                            </div>
                        </div>
                        <button type="button" class="btn-close-custom bg-white shadow-sm" @click="showMaintenanceModal = false">
                            <i class="feather feather-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="submitMaintenance">
                        <div class="modal-body p-4">
                            <div class="d-flex justify-content-end mb-3">
                                <button type="button" @click="predictMaintenance" class="btn btn-sm btn-outline-primary rounded-pill d-flex align-items-center fw-bold" :disabled="isPredictingMaintenance">
                                    <i class="fas fa-robot me-1" :class="{'fa-spin': isPredictingMaintenance}"></i>
                                    {{ isPredictingMaintenance ? __('Menganalisa AI...') : __('Tanya AI: Prediksi Kerusakan') }}
                                </button>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">{{ __('Tanggal Servis') }} <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" v-model="maintenanceForm.maintenance_date" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">{{ __('Deskripsi Perbaikan') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" v-model="maintenanceForm.description" required :placeholder="__('Contoh: Ganti Oli & Kampas Rem')">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">{{ __('Biaya (Rp)') }} <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" :value="formatInputRupiah(maintenanceForm.cost)" @input="e => maintenanceForm.cost = parseRupiah(e.target.value)" required placeholder="0">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">{{ __('Update Kondisi Aset (Opsional)') }}</label>
                                <select class="form-select" v-model="maintenanceForm.update_condition">
                                    <option value="">{{ __('-- Biarkan Kondisi Saat Ini --') }}</option>
                                    <option value="Baik">{{ __('Baik') }}</option>
                                    <option value="Perlu Perawatan">{{ __('Perlu Perawatan') }}</option>
                                    <option value="Rusak">{{ __('Rusak') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer px-4 py-3 bg-light border-0">
                            <button type="button" class="btn btn-light" @click="showMaintenanceModal = false">{{ __('Batal') }}</button>
                            <button type="submit" class="btn btn-secondary text-white fw-bold px-4">{{ __('Simpan Servis') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </Transition>
</template>

<style scoped>
.modal-body input::placeholder,
.modal-body textarea::placeholder {
    color: #cbd5e1 !important;
    opacity: 0.8 !important;
    font-weight: 400 !important;
}

.text-gradient {
    background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}

.gradient-btn {
    background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
    border: none;
    transition: all 0.3s ease;
}

.gradient-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.4);
}

.ai-card-hover {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.ai-card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px -5px rgba(0, 0, 0, 0.1) !important;
}

/* Custom Modal Styles */
.custom-modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    z-index: 1040;
}

.custom-modal-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 1050;
    padding: 20px;
}

.custom-modal-dialog {
    width: 100%;
    max-width: 800px;
    margin: auto;
}

.shadow-2xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.btn-close-custom {
    background: #f1f5f9;
    border: none;
    border-radius: 50%;
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    transition: all 0.2s;
}

.btn-close-custom:hover {
    background: #e2e8f0;
    color: #0f172a;
    transform: rotate(90deg);
}

.ls-1 {
    letter-spacing: 1px;
}

.bg-info-subtle {
    background-color: #e0f2fe;
}

/* Modal Animation */
.modal-pop-enter-active,
.modal-pop-leave-active {
    transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.modal-pop-enter-from,
.modal-pop-leave-to {
    opacity: 0;
    transform: scale(0.95) translateY(10px);
}

/* Tooltip Styles */
.info-tooltip {
    position: relative;
    cursor: help;
}

.info-tooltip::after {
    content: attr(data-tooltip);
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%) translateY(-8px);
    background: #1e293b;
    color: white;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: normal;
    white-space: normal;
    width: max-content;
    max-width: 250px;
    opacity: 0;
    visibility: hidden;
    transition: all 0.2s ease;
    z-index: 10;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.info-tooltip::before {
    content: '';
    position: absolute;
    bottom: 100%;
    left: 50%;
    transform: translateX(-50%) translateY(0);
    border-width: 5px;
    border-style: solid;
    border-color: #1e293b transparent transparent transparent;
    opacity: 0;
    visibility: hidden;
    transition: all 0.2s ease;
}

.info-tooltip:hover::after,
.info-tooltip:hover::before {
    opacity: 1;
    visibility: visible;
    transform: translateX(-50%) translateY(-2px);
}

.info-tooltip:hover::before {
    transform: translateX(-50%) translateY(4px);
}

/* Tooltip modifier for elements on the right edge */
.info-tooltip.tooltip-right::after {
    left: auto;
    right: -10px;
    transform: translateX(0) translateY(-8px);
}
.info-tooltip.tooltip-right::before {
    left: auto;
    right: 2px;
    transform: translateX(0) translateY(0);
}
.info-tooltip.tooltip-right:hover::after {
    transform: translateX(0) translateY(-2px);
}
.info-tooltip.tooltip-right:hover::before {
    transform: translateX(0) translateY(4px);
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
    z-index: 1;
    background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
    border: 1px solid rgba(226, 232, 240, 0.8);
    border-radius: 16px 0 0 16px;
    box-shadow: -10px 10px 30px rgba(0, 0, 0, 0.08);
    transform: translateX(0);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    opacity: 0;
    pointer-events: none;
}
.kpi-info-panel.show-info {
    transform: translateX(-100%);
    opacity: 1;
    pointer-events: auto;
}

@media (max-width: 991.98px) {
    .modal-wrapper-shifted {
        transform: translateY(140px);
    }
    .kpi-info-panel {
        top: 0;
        bottom: auto;
        left: 10px;
        right: 10px;
        width: auto;
        height: 280px;
        border-radius: 16px 16px 0 0;
        transform: translateY(0);
        box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.08);
    }
    .kpi-info-panel.show-info {
        transform: translateY(-100%);
    }
}
</style>
