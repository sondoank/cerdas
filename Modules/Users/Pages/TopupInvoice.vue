<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PortalLayout from '@/Layouts/PortalLayout.vue';
import VueFeather from 'vue-feather';

const props = defineProps({
    topup: Object,
    user: Object
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID').format(value);
};

const formatDate = (dateString) => {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'long',
        timeStyle: 'short'
    }).format(date);
};

const printInvoice = () => {
    window.print();
};
</script>

<template>
    <Head title="Invoice Topup" />
    
    <PortalLayout>
        <div class="mb-4 d-flex justify-content-between align-items-center d-print-none">
            <div>
                <h4 class="fw-bold text-dark mb-1">Invoice Transaksi</h4>
                <p class="text-muted small mb-0">Rincian pembayaran saldo AI Anda.</p>
            </div>
            <div class="d-flex gap-2">
                <Link :href="route('topup.index')" class="btn btn-light rounded-3 px-3">
                    <vue-feather type="arrow-left" size="16" class="me-2"></vue-feather>
                    Kembali
                </Link>
                <button @click="printInvoice" class="btn btn-primary rounded-3 px-3 shadow-sm">
                    <vue-feather type="printer" size="16" class="me-2"></vue-feather>
                    Cetak PDF
                </button>
            </div>
        </div>

        <div class="invoice-container bg-white shadow-sm rounded-4 p-5 mx-auto overflow-hidden position-relative" style="max-width: 800px;">
            <!-- Watermark Status -->
            <div class="invoice-watermark" :class="topup.status">
                {{ topup.status.toUpperCase() }}
            </div>

            <!-- Header -->
            <div class="d-flex justify-content-between mb-5 border-bottom pb-4">
                <div class="d-flex align-items-center">
                    <img :src="'/assets/img/aiwhat2.jpg'" alt="AiWhat" style="height: 40px;" class="me-3 rounded-circle shadow-sm">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">AiWhat</h5>
                        <p class="xxx-small text-muted text-uppercase tracking-widest mb-0">Official WhatsApp Solution</p>
                    </div>
                </div>
                <div class="text-end">
                    <h5 class="fw-bold text-primary mb-1">INVOICE</h5>
                    <p class="small text-muted mb-0">#{{ topup.external_id }}</p>
                </div>
            </div>

            <div class="row mb-5">
                <div class="col-6">
                    <p class="xxx-small text-uppercase tracking-widest text-muted mb-2">Ditujukan Ke:</p>
                    <h6 class="fw-bold text-dark mb-1">{{ user.name }}</h6>
                    <p class="small text-muted mb-0">{{ user.email }}</p>
                    <p class="small text-muted">{{ user.phone || '-' }}</p>
                </div>
                <div class="col-6 text-end">
                    <p class="xxx-small text-uppercase tracking-widest text-muted mb-2">Rincian Waktu:</p>
                    <h6 class="fw-bold text-dark mb-1">Tanggal Transaksi</h6>
                    <p class="small text-muted">{{ formatDate(topup.created_at) }}</p>
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive mb-5">
                <table class="table table-borderless">
                    <thead class="bg-light-v2">
                        <tr class="xxx-small text-uppercase tracking-widest text-muted">
                            <th class="px-3 py-3">Deskripsi Layanan</th>
                            <th class="text-end px-3 py-3">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-bottom">
                            <td class="p-3">
                                <h6 class="fw-bold text-dark mb-1">Topup Saldo AI</h6>
                                <p class="x-small text-muted mb-0">Penambahan saldo untuk penggunaan layanan blast & OTP.</p>
                            </td>
                            <td class="text-end p-3 align-middle">
                                <span class="fw-bold text-dark">Rp {{ formatCurrency(topup.amount) }}</span>
                            </td>
                        </tr>
                        <tr v-if="topup.bonus_amount > 0" class="border-bottom bg-emerald-soft">
                            <td class="p-3">
                                <h6 class="fw-bold text-emerald mb-1">Bonus Saldo Reward</h6>
                                <p class="x-small text-emerald-dark opacity-75 mb-0">Bonus tambahan saldo dari transaksi Anda.</p>
                            </td>
                            <td class="text-end p-3 align-middle">
                                <span class="fw-bold text-emerald">+ Rp {{ formatCurrency(topup.bonus_amount) }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="p-3 text-end text-muted small">Biaya Layanan Gateway</td>
                            <td class="text-end p-3 text-muted small">Rp {{ formatCurrency(topup.unique_code) }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="bg-primary-soft">
                            <td class="p-3 text-end fw-bold text-dark">Total Pembayaran</td>
                            <td class="p-3 text-end fw-bold text-primary h5 mb-0">Rp {{ formatCurrency(topup.total_transfer) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Summary Info -->
            <div class="row mt-5">
                <div class="col-md-7">
                    <div class="p-4 rounded-4 bg-light-v2">
                        <h6 class="fw-bold small text-dark mb-2">Informasi Tambahan:</h6>
                        <ul class="xxx-small text-muted ps-3 mb-0">
                            <li class="mb-1">Saldo yang masuk adalah Nominal Topup + Bonus Saldo.</li>
                            <li class="mb-1">Pembayaran ini sah dan terkonfirmasi secara sistem melalui Midtrans.</li>
                            <li>Simpan invoice ini sebagai bukti pembayaran resmi Anda.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-5 d-flex align-items-end justify-content-end">
                    <div class="text-center">
                        <div class="bg-emerald-soft text-emerald p-3 rounded-circle d-inline-block mb-2 opacity-25">
                            <vue-feather type="shield" size="32"></vue-feather>
                        </div>
                        <p class="xxx-small text-muted text-uppercase mb-0 tracking-tighter">System Generated Invoice</p>
                        <p class="xxx-small text-muted fw-bold">AIWHAT PORTAL ADMIN</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 text-center d-print-none">
            <p class="small text-muted">Butuh bantuan terkait transaksi ini? <a href="#" class="text-primary fw-bold text-decoration-none">Hubungi Support</a></p>
        </div>
    </PortalLayout>
</template>

<style scoped>
.xxx-small { font-size: 0.65rem; }
.x-small { font-size: 0.75rem; }
.tracking-widest { letter-spacing: 0.1em; }
.bg-light-v2 { background-color: #f8fafc; }
.bg-primary-soft { background-color: rgba(59, 130, 246, 0.05); }
.bg-emerald-soft { background-color: #ecfdf5; }
.text-emerald { color: #10b981; }
.text-emerald-dark { color: #065f46; }

.invoice-container {
    border: 1px solid #f1f5f9;
}

.invoice-watermark {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) rotate(-30deg);
    font-size: 8rem;
    font-weight: 900;
    opacity: 0.03;
    pointer-events: none;
    z-index: 0;
    width: 100%;
    text-align: center;
}

.invoice-watermark.success { color: #10b981; opacity: 0.05; }
.invoice-watermark.pending { color: #f59e0b; }
.invoice-watermark.failed { color: #ef4444; }

@media print {
    .invoice-container {
        box-shadow: none !important;
        border: none !important;
        padding: 0 !important;
    }
    .modern-sidebar, .navbar-v2 {
        display: none !important;
    }
    main {
        padding: 0 !important;
        background: white !important;
    }
    .bg-content-v2 {
        background: white !important;
        padding: 0 !important;
    }
}
</style>
