<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    
    <div class="page-wrapper">
        <div class="content container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col-sm-12">
                        <h3 class="page-title">Upgrade Paket Layanan</h3>
                        <!-- <ul class="breadcrumb">
                            <li class="breadcrumb-item"><router-link to="/">Dashboard</router-link></li>
                            <li class="breadcrumb-item active">Upgrade</li>
                        </ul> -->
                    </div>
                </div>
            </div>

            <!-- Content Body -->
            <div class="row justification-content-center">
                <div class="col-xl-10 mx-auto">
                    
                    <!-- Current Package Info (Dark Modern Card) -->
                    <div class="card bg-dark text-white border-0 shadow-sm mb-4" style="border-radius: 12px;">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4 d-flex align-items-center text-white">
                                <i class="feather feather-shield me-2 text-primary"></i>Status Paket Saat Ini
                            </h5>
                            <div class="row align-items-center g-4">
                                <div class="col-md-6 border-end border-secondary border-opacity-25">
                                    <div class="mb-3">
                                        <label class="text-secondary text-uppercase x-small fw-bold mb-1">Paket Aktif</label>
                                        <div>
                                            <span class="badge bg-primary fs-6 px-3 py-2">{{ currentInfo.packageName }}</span>
                                        </div>
                                    </div>
                                    <div class="mb-0">
                                        <label class="text-secondary text-uppercase x-small fw-bold mb-1">Berakhir Pada</label>
                                        <h5 class="text-white fw-bold mb-0">{{ currentInfo.expDateFormatted }}</h5>
                                    </div>
                                </div>
                                <div class="col-md-6 ps-md-4">
                                    <div class="p-4 rounded-3 position-relative overflow-hidden" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3);">
                                        <div class="position-relative z-1">
                                            <label class="text-success text-uppercase x-small fw-bold mb-1">Nilai Sisa Hari (Estimasi)</label>
                                            <h3 class="text-success fw-bold mb-1">{{ formatCurrency(currentInfo.remainingValue) }}</h3>
                                            <small class="text-success opacity-75 d-block" style="font-size: 0.8rem;">
                                                (Dari {{ Math.floor(currentInfo.remainingDays) }} hari tersisa)
                                            </small>
                                        </div>
                                        <!-- Watermark Icon (Fixed) -->
                                        <i class="feather feather-calendar position-absolute" style="right: -10px; bottom: -10px; font-size: 5rem; opacity: 0.1; color: #10b981; transform: rotate(-15deg);"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Available Upgrades Section -->
                    <div class="row mb-4">
                        <div class="col-12">
                             <h4 class="fw-bold mb-0 d-flex align-items-center text-dark">
                                <span class="bg-warning text-dark rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
                                    <i class="feather feather-trending-up" style="font-size: 16px;"></i>
                                </span>
                                Pilihan Paket Upgrade
                            </h4>
                        </div>
                    </div>

                    <div class="row g-4 justify-content-center">
                        <div class="col-lg-6 col-md-12" v-for="paket in upgradeOptions" :key="paket.id">
                            <div class="card h-100 border-0 shadow position-relative overflow-hidden hover-elevate" style="min-height: 520px;">
                                <!-- Highlight Ribbon -->
                                <div v-if="paket.name === 'Corporate'" class="ribbon ribbon-warning">
                                    <span class="ribbon-inner">RECOMMENDED</span>
                                </div>

                                <!-- Header -->
                                <div class="card-header bg-dark text-white p-4 text-center border-0">
                                    <h3 class="fw-bold text-white mb-2">{{ paket.name }}</h3>
                                    <div class="text-primary fw-bold fs-3">{{ formatCurrency(paket.perbulan) }}<span class="fs-6 text-white-50">/bln</span></div>
                                </div>

                                <!-- Body -->
                                <div class="card-body p-4 d-flex flex-column bg-light">
                                    <div class="d-flex justify-content-center mb-4">
                                        <span class="badge bg-soft-success text-success border border-success px-3 py-2 rounded-pill">
                                            <i class="feather feather-check-circle me-1"></i> Fitur Lengkap
                                        </span>
                                    </div>
                                    
                                    <ul class="list-unstyled mb-4 px-2 flex-grow-1">
                                        <li class="mb-2 d-flex align-items-start text-secondary" v-for="(feature, idx) in parseFeatures(paket.description)" :key="idx">
                                            <i class="feather feather-check text-success me-2 mt-1 flex-shrink-0" style="font-weight: bold;"></i>
                                            <span style="line-height: 1.4; font-size: 0.95rem;">{{ feature }}</span>
                                        </li>
                                    </ul>
                                    
                                    <!-- Simulation Preview Box -->
                                    <transition name="fade">
                                        <div v-if="selectedDuration[paket.id]" class="alert alert-soft-primary p-3 mb-3 border-primary border-opacity-25 rounded-3">
                                            <div class="d-flex justify-content-between mb-1">
                                                <small class="text-muted">Beli Baru:</small>
                                                <small class="fw-bold text-dark">{{ selectedDuration[paket.id].label }}</small>
                                            </div>
                                            <div class="d-flex justify-content-between mb-2 pb-2 border-bottom border-primary border-opacity-10">
                                                <small class="text-muted">Konversi Sisa:</small>
                                                <small class="text-success fw-bold">+{{ calculateConversion(paket.perbulan, currentInfo.remainingValue) }} Hari</small>
                                            </div>
                                            <div class="pt-1">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="fw-bold small text-dark">Total Masa Aktif:</span>
                                                    <span class="text-primary fw-bold fs-6">{{ calculateTotalDays(selectedDuration[paket.id].days, paket.perbulan, currentInfo.remainingValue) }} Hari</span>
                                                </div>
                                            </div>
                                        </div>
                                    </transition>

                                    <!-- Action Buttons -->
                                    <div class="mt-auto">
                                        <label class="text-muted x-small fw-bold mb-2 d-block text-center text-uppercase tracking-wider">Pilih Durasi</label>
                                        <div class="d-grid gap-2">
                                            <button 
                                                type="button" 
                                                @click="selectDuration(paket, 1, paket.perbulan)" 
                                                class="btn btn-outline-dark btn-sm fw-bold py-2 d-flex justify-content-between align-items-center px-3 hover-scale">
                                                <span>📦 1 Bulan</span>
                                                <span>{{ formatCurrency(paket.perbulan) }}</span>
                                            </button>
                                             <button 
                                                type="button" 
                                                @click="selectDuration(paket, 6, paket.persemester)" 
                                                class="btn btn-outline-dark btn-sm fw-bold py-2 d-flex justify-content-between align-items-center px-3 hover-scale">
                                                <span>🚀 6 Bulan</span>
                                                <span>{{ formatCurrency(paket.persemester) }}</span>
                                            </button>
                                             <button 
                                                type="button" 
                                                @click="selectDuration(paket, 12, paket.pertahun)" 
                                                class="btn btn-primary btn-sm fw-bold py-2 d-flex justify-content-between align-items-center px-3 hover-scale shadow">
                                                <span>💎 12 Bulan</span>
                                                <span>{{ formatCurrency(paket.pertahun) }}</span>
                                            </button>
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
</template>

<script setup>
import LayoutHeader from "@/Layouts/header.vue";
import LayoutSidebar from "@/Layouts/sidebar.vue";
import { Link, router, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import Swal from 'sweetalert2';

const props = defineProps({
    pakets: Array,
    currentInfo: Object
});

const upgradeOptions = computed(() => {
    // Filter packages higher than current (simple logic for now or rely on backend filter)
    // Assuming backend passes all packets, we filter here just in case, but controller should handle it ideally.
    // For now, let's assume props.pakets contains only valid upgrade targets or we filter.
    return props.pakets.filter(p => p.name !== props.currentInfo.packageName);
    // Note: Better logic would be checking levels.
});

const selectedDuration = ref({});

const parseFeatures = (html) => {
    // Simple regex or DOM parser to extract list items from HTML description
    const doc = new DOMParser().parseFromString(html, 'text/html');
    return Array.from(doc.querySelectorAll('li')).map(li => li.textContent);
};

const formatCurrency = (value) => {
    return "Rp " + Number(value).toLocaleString("id-ID");
};

const calculateConversion = (newPricePerMonth, remainingValue) => {
    const newDailyRate = newPricePerMonth / 30;
    return Math.floor(remainingValue / newDailyRate);
};

const calculateTotalDays = (newDays, newPricePerMonth, remainingValue) => {
    const converted = calculateConversion(newPricePerMonth, remainingValue);
    return newDays + converted;
};

const selectDuration = (paket, months, price) => {
    // Set simulation preview
    selectedDuration.value = {
        [paket.id]: {
            days: months * 30,
            label: `${months} Bulan`,
            price: price
        }
    };

    // Trigger confirmation
    confirmUpgrade(paket, months, price);
};

const confirmUpgrade = (paket, months, price) => {
    const convertedDays = calculateConversion(paket.perbulan, props.currentInfo.remainingValue);
    const totalDays = (months * 30) + convertedDays;

    Swal.fire({
        title: `Konfirmasi Upgrade ke ${paket.name}`,
        html: `
            <div class="text-start fs-6">
                <p>Anda akan upgrade ke <strong>${paket.name}</strong> selama <strong>${months} Bulan</strong>.</p>
                <ul class="mb-3 text-muted small">
                    <li>Harga Baru: <strong>${formatCurrency(price)}</strong></li>
                    <li>Nilai Sisa Paket Lama: <strong>${formatCurrency(props.currentInfo.remainingValue)}</strong></li>
                    <li>Konversi Bonus: <strong>+${convertedDays} Hari</strong></li>
                </ul>
                <div class="alert alert-success py-2 fw-bold text-center">
                    Total Masa Aktif Baru: ${totalDays} Hari
                </div>
            </div>
        `,
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        confirmButtonText: 'Ya, Upgrade & Bayar',
        cancelButtonText: 'Batal',
        target: 'body'
    }).then((result) => {
        if (result.isConfirmed) {
             router.post("/langganan", {
                id: paket.id,
                harga: price,
                metode: months, 
                // We send simple data, backend handles the PROPER conversion logic we implemented.
            }, {
                onSuccess: (page) => {
                    // Access snap_token from Inertia flash data
                    const pageProps = usePage().props;
                    const snapToken = pageProps.flash?.snap_token;
                    
                    console.log('Page Props:', pageProps);
                    console.log('Flash Data:', pageProps.flash);
                    console.log('Snap Token:', snapToken);
                    
                    if (snapToken) {
                        if (typeof window.snap !== 'undefined') {
                            // Add blur effect to background
                            document.body.classList.add('snap-active');
                            
                            window.snap.pay(snapToken, {
                                onSuccess: function (result) {
                                    document.body.classList.remove('snap-active');
                                    Swal.fire("Berhasil!", "Pembayaran diterima dan paket telah diupgrade.", "success").then(() => location.reload());
                                },
                                onPending: function (result) {
                                    document.body.classList.remove('snap-active');
                                    Swal.fire("Pending", "Silakan selesaikan pembayaran Anda.", "warning");
                                },
                                onError: function (result) {
                                    document.body.classList.remove('snap-active');
                                    Swal.fire("Gagal", "Pembayaran gagal.", "error");
                                },
                                onClose: function () {
                                    document.body.classList.remove('snap-active');
                                    Swal.fire("Dibatalkan", "Anda menutup pop-up tanpa menyelesaikan pembayaran.", "info");
                                }
                            });
                        } else {
                            Swal.fire("Error", "Midtrans Snap belum dimuat. Silakan refresh halaman.", "error");
                        }
                    } else {
                        Swal.fire("Error", "Token pembayaran tidak ditemukan. Silakan coba lagi.", "error");
                    }
                },
                onError: (errors) => {
                    console.error('Inertia Error:', errors);
                    Swal.fire("Error", "Terjadi kesalahan. Silakan coba lagi.", "error");
                }
            });
        }
    });
};

</script>

<style scoped>
.hover-elevate:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2) !important;
}
.transition-all {
    transition: all 0.3s ease;
}
</style>

<style>
/* Midtrans Snap Overlay Blur Effect */
#snap-midtrans {
    backdrop-filter: blur(8px) !important;
    -webkit-backdrop-filter: blur(8px) !important;
}

/* Midtrans backdrop enhancement */
.snap-backdrop {
    backdrop-filter: blur(10px) !important;
    -webkit-backdrop-filter: blur(10px) !important;
    background-color: rgba(0, 0, 0, 0.6) !important;
}

/* Alternative: Target the overlay div directly */
div[id*="snap"] {
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}
</style>
