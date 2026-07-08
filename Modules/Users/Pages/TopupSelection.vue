<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PortalLayout from '@/Layouts/PortalLayout.vue';
import VueFeather from 'vue-feather';
import { ref, computed } from 'vue';
import axios from 'axios';
import Swal from 'sweetalert2';

const props = defineProps({
    history: Array
});

const amounts = [50000, 100000, 250000, 500000, 1000000, 2000000];
const selectedAmount = ref(null);
const customAmount = ref('');
const isLoading = ref(false);

const finalAmount = computed(() => {
    if (selectedAmount.value === 'custom') {
        return parseInt(customAmount.value) || 0;
    }
    return selectedAmount.value || 0;
});

const bonusAmount = computed(() => {
    const amount = finalAmount.value;
    if (amount >= 1000000) return amount * 0.10;
    if (amount >= 500000) return amount * 0.05;
    return 0;
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID').format(value);
};

const formatDate = (dateString) => {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short'
    }).format(date);
};

const statusBadge = (status) => {
    switch (status) {
        case 'success': return 'bg-emerald-soft text-emerald';
        case 'pending': return 'bg-amber-soft text-amber';
        case 'failed': return 'bg-red-soft text-red';
        default: return 'bg-light-v2 text-muted';
    }
};

const selectAmount = (amount) => {
    selectedAmount.value = amount;
    if (amount !== 'custom') customAmount.value = '';
};

const processTopup = async () => {
    if (finalAmount.value < 10000) {
        Swal.fire('Minimal Topup', 'Minimal pengisian saldo adalah Rp 10.000', 'warning');
        return;
    }
    
    isLoading.value = true;
    try {
        const response = await axios.post(route('topup.process'), {
            amount: finalAmount.value
        });

        if (response.data.snap_token) {
            window.snap.pay(response.data.snap_token, {
                onSuccess: (result) => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Topup Berhasil!',
                        text: 'Saldo Anda akan segera diperbarui.',
                        confirmButtonText: 'Kembali ke Dashboard'
                    }).then(() => {
                        window.location.href = '/';
                    });
                },
                onPending: (result) => {
                    Swal.fire({
                        icon: 'info',
                        title: 'Menunggu Pembayaran',
                        text: 'Segera selesaikan pembayaran Anda sebelum kedaluwarsa.',
                    });
                },
                onClose: () => {
                    isLoading.value = false;
                }
            });
        }
    } catch (error) {
        Swal.fire('Gagal', error.response?.data?.error || 'Terjadi kesalahan sistem.', 'error');
    } finally {
        isLoading.value = false;
    }
};

const checkStatus = async (orderId) => {
    isLoading.value = true;
    try {
        const response = await axios.get(route('topup.check.status', { orderId }));
        if (response.data.status === 'success') {
            Swal.fire('Berhasil!', response.data.message, 'success').then(() => window.location.reload());
        } else {
            Swal.fire('Pending', response.data.message, 'warning');
        }
    } catch (error) {
        Swal.fire('Error', 'Gagal mengecek status.', 'error');
    } finally {
        isLoading.value = false;
    }
};

const paymentLogos = [
    { name: 'QRIS', url: '/assets/img/logoqris.png' },
    { name: 'BCA', url: '/assets/img/logo-bca.png' },
    { name: 'Mandiri', url: '/assets/img/logo-mandiri.png' },
    { name: 'BRI', url: '/assets/img/logo-bri.png' },
    { name: 'BNI', url: '/assets/img/logobni.jpg' },
    { name: 'OVO', url: '/assets/img/logoovo.jpg' }
];
</script>

<template>
    <Head title="Topup Saldo AI" />
    
    <PortalLayout>
        <div class="mb-4">
            <h4 class="fw-bold text-dark mb-1">Billing & Manajemen Saldo</h4>
            <p class="text-muted small mb-0">Kelola amunisi pengiriman pesan Anda. Pastikan ketersediaan saldo untuk menjaga kelancaran operasional Blast & API WhatsApp.</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <!-- Selection Card -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-primary-soft p-2 rounded-3 me-3 text-primary">
                                <vue-feather type="shopping-bag" size="20"></vue-feather>
                            </div>
                            <h5 class="fw-bold mb-0">Pilih Nominal Topup</h5>
                        </div>
                        
                        <div class="row g-3 mb-4">
                            <div v-for="amount in amounts" :key="amount" class="col-6 col-md-4">
                                <div 
                                    class="nominal-card-v2 p-3 text-center cursor-pointer transition-all position-relative" 
                                    :class="{ 'active': selectedAmount === amount }"
                                    @click="selectAmount(amount)"
                                >
                                    <div v-if="amount >= 1000000" class="bonus-badge">Bonus 10%</div>
                                    <div v-else-if="amount >= 500000" class="bonus-badge">Bonus 5%</div>
                                    
                                    <div class="xxx-small text-uppercase tracking-widest text-muted mb-1">Topup</div>
                                    <div class="h6 fw-extrabold mb-0">Rp {{ formatCurrency(amount) }}</div>
                                </div>
                            </div>
                            <!-- Custom Amount Option -->
                            <div class="col-12">
                                <div 
                                    class="nominal-card-v2 p-3 d-flex align-items-center cursor-pointer transition-all"
                                    :class="{ 'active': selectedAmount === 'custom' }"
                                    @click="selectAmount('custom')"
                                >
                                    <div class="me-3 bg-light rounded-circle p-2">
                                        <vue-feather type="edit-3" size="14" class="text-muted"></vue-feather>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div v-if="selectedAmount !== 'custom'" class="fw-bold small">Input Nominal Lainnya...</div>
                                        <div v-else class="d-flex align-items-center">
                                            <span class="fw-bold me-2">Rp</span>
                                            <input 
                                                v-model="customAmount" 
                                                type="number" 
                                                class="form-control form-control-sm border-0 bg-transparent p-0 fw-bold h5 mb-0" 
                                                placeholder="Masukkan jumlah (Min 10.000)"
                                                autofocus
                                            >
                                        </div>
                                    </div>
                                    <div v-if="bonusAmount > 0" class="ms-auto">
                                        <span class="badge bg-emerald-soft text-emerald x-small">+ Bonus Rp {{ formatCurrency(bonusAmount) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="p-4 rounded-4 bg-light-v2 mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted small">Nominal Topup</span>
                                    <span class="fw-bold text-dark">Rp {{ formatCurrency(finalAmount) }}</span>
                                </div>
                                <div v-if="bonusAmount > 0" class="d-flex justify-content-between mb-2 text-emerald">
                                    <span class="small">Bonus Saldo Reward</span>
                                    <span class="fw-bold">+ Rp {{ formatCurrency(bonusAmount) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted small">Biaya Layanan</span>
                                    <span class="fw-bold text-dark">Rp 4.500</span>
                                </div>
                                <hr class="my-3 opacity-10">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold text-dark">Total Pembayaran</span>
                                    <span class="h4 fw-extrabold text-primary mb-0">Rp {{ formatCurrency(finalAmount + (finalAmount > 0 ? 4500 : 0)) }}</span>
                                </div>
                            </div>

                            <button 
                                class="btn btn-primary-premium w-100 py-3 shadow-lg"
                                :disabled="finalAmount < 10000 || isLoading"
                                @click="processTopup"
                            >
                                <span v-if="isLoading" class="spinner-border spinner-border-sm me-2"></span>
                                <vue-feather v-else type="zap" size="16" class="me-2"></vue-feather>
                                <span class="fw-bold text-uppercase tracking-wider">Bayar Sekarang</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- History Card -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="bg-light-v2 p-2 rounded-3 me-3 text-muted">
                                <vue-feather type="clock" size="18"></vue-feather>
                            </div>
                            <h6 class="fw-bold mb-0">Riwayat Transaksi</h6>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle custom-table">
                                <thead>
                                    <tr class="xxx-small text-uppercase tracking-widest text-muted">
                                        <th class="border-0">Tanggal</th>
                                        <th class="border-0">Nominal</th>
                                        <th class="border-0">Status</th>
                                        <th class="border-0 text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="item in history" :key="item.id">
                                        <td>
                                            <div class="fw-medium text-dark small">{{ formatDate(item.created_at) }}</div>
                                            <div class="xxx-small text-muted font-monospace">{{ item.external_id }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark small">Rp {{ formatCurrency(item.amount) }}</div>
                                            <div v-if="item.bonus_amount > 0" class="xxx-small text-emerald fw-bold">+ Bonus Rp {{ formatCurrency(item.bonus_amount) }}</div>
                                        </td>
                                        <td>
                                            <span class="badge-status" :class="statusBadge(item.status)">
                                                {{ item.status.toUpperCase() }}
                                            </span>
                                        </td>
                                        <td class="text-end px-0">
                                            <div class="d-flex align-items-center justify-content-end gap-2">
                                                <Link v-if="item.status === 'success'" :href="route('topup.invoice', item.external_id)" class="btn-action-icon" title="Invoice">
                                                    <vue-feather type="file-text" size="12"></vue-feather>
                                                </Link>
                                                <button v-if="item.status === 'pending'" class="btn-action-icon refresh" @click="checkStatus(item.external_id)" :disabled="isLoading">
                                                    <vue-feather type="refresh-cw" size="12" :class="{'spin-slow': isLoading}"></vue-feather>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Payment Logos Card -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <p class="xxx-small text-uppercase tracking-widest text-muted fw-bold mb-1">Metode Pembayaran</p>
                            <div class="h6 fw-bold text-dark mb-0">Tersedia & Aman</div>
                            <div class="mx-auto mt-2 bg-primary rounded-pill" style="width: 30px; height: 3px; opacity: 0.2;"></div>
                        </div>
                        <div class="payment-logos-grid mb-2">
                            <div v-for="logo in paymentLogos" :key="logo.name" class="payment-logo-item" :title="logo.name">
                                <img :src="logo.url" :alt="logo.name" onerror="this.style.display='none'">
                                <span class="xxx-small fw-bold text-muted logo-fallback">{{ logo.name }}</span>
                            </div>
                        </div>
                        <p class="xxx-small text-center text-muted mb-0 mt-3">Pembayaran Anda dijamin aman 100% oleh sistem enkripsi Midtrans.</p>
                    </div>
                </div>

                <!-- Info Guide Card -->
                <div class="card border-0 shadow-sm rounded-4 bg-indigo-dark text-white mb-4 overflow-hidden position-relative">
                    <div class="card-body p-4 position-relative z-1">
                        <h5 class="fw-bold mb-3 text-white">Reward Bonus</h5>
                        <p class="x-small text-white-50 mb-4">Dapatkan tambahan saldo cuma-cuma untuk setiap pengisian besar.</p>
                        
                        <div class="d-flex align-items-center p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10 mb-3">
                            <div class="bg-emerald-soft text-emerald p-2 rounded-circle me-3">
                                <vue-feather type="award" size="16"></vue-feather>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-white small">Bonus 5%</h6>
                                <p class="xxx-small text-white-50 mb-0">Minimal Topup Rp 500rb</p>
                            </div>
                        </div>

                        <div class="d-flex align-items-center p-3 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-10">
                            <div class="bg-amber-soft text-amber p-2 rounded-circle me-3">
                                <vue-feather type="star" size="16"></vue-feather>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-0 text-white small">Bonus 10%</h6>
                                <p class="xxx-small text-white-50 mb-0">Minimal Topup Rp 1jt</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>

<style scoped>
.fw-extrabold { font-weight: 800; }
.xxx-small { font-size: 0.65rem; }
.x-small { font-size: 0.75rem; }
.tracking-widest { letter-spacing: 0.1em; }

.nominal-card-v2 {
    background: #ffffff;
    border: 2px solid #f1f5f9;
    border-radius: 16px;
    position: relative;
}

.nominal-card-v2:hover {
    border-color: #3b82f6;
    background: #f8fafc;
}

.nominal-card-v2.active {
    border-color: #3b82f6;
    background: #eff6ff;
    color: #3b82f6;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
}

.bonus-badge {
    position: absolute;
    top: -10px;
    right: 10px;
    background: #10b981;
    color: white;
    font-size: 8px;
    font-weight: 800;
    padding: 2px 8px;
    border-radius: 100px;
    text-transform: uppercase;
}

.btn-primary-premium {
    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
    border: none;
    color: white;
    border-radius: 14px;
    transition: all 0.3s ease;
}

.btn-primary-premium:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.4);
}

.bg-indigo-dark { background-color: #1e1b4b; }
.bg-emerald-soft { background-color: #ecfdf5; }
.text-emerald { color: #10b981; }
.bg-amber-soft { background-color: #fffbeb; }
.text-amber { color: #f59e0b; }
.bg-light-v2 { background-color: #f8fafc; }
.bg-primary-soft { background-color: rgba(59, 130, 246, 0.1); }

.badge-status {
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 9px;
    font-weight: 700;
}

.btn-action-icon {
    background: #f1f5f9;
    border: none;
    color: #64748b;
    width: 28px;
    height: 28px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
    text-decoration: none;
}

.btn-action-icon:hover {
    background: #e2e8f0;
    color: #3b82f6;
}

.payment-logos-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
}

.payment-logo-item {
    background: #ffffff;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(0,0,0,0.03);
    height: 56px;
    position: relative;
    overflow: hidden;
    padding: 0;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
}

.payment-logo-item img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: all 0.4s ease;
    z-index: 2;
    padding: 10px;
}

.payment-logo-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 20px -5px rgba(0,0,0,0.08);
    border-color: rgba(59, 130, 246, 0.2);
}

.payment-logo-item:hover img {
    transform: scale(1.05);
}

.logo-fallback {
    position: absolute;
    z-index: 1;
    font-weight: 700;
    color: #cbd5e1;
}

.spin-slow {
    animation: spin 2s linear infinite;
}

@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
</style>
