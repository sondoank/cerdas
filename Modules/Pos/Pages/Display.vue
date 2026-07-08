<template>
    <div class="customer-display-wrapper">
        <!-- HEADER -->
        <header class="display-header d-flex justify-content-between align-items-center px-4 py-3 shadow-sm">
            <div class="d-flex align-items-center gap-3">
                <div v-if="posSettings?.store_logo" class="logo-container">
                    <img :src="'/storage/' + posSettings.store_logo" alt="Store Logo">
                </div>
                <div v-else class="logo-placeholder bg-primary text-white rounded-circle d-flex align-items-center justify-content-center">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h1 class="mb-0 fw-black store-title">{{ posSettings?.store_name || register.name }}</h1>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="time-display d-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="fs-5 fw-bold">{{ currentTime }}</span>
                </div>
                <button @click="toggleFullscreen" class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center text-secondary" style="width: 42px; height: 42px;" :title="isFullscreen ? 'Exit Fullscreen' : 'Fullscreen'">
                    <svg v-if="!isFullscreen" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path></svg>
                    <svg v-else width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 14h4v4m0-4l-5 5m11-5h4v4m-4-4l5 5M4 10h4V6m0 4l-5-5m11 5h4V6m-4 4l5-5"></path></svg>
                </button>
            </div>
        </header>

        <div class="d-flex flex-grow-1 overflow-hidden main-content-area">
            <!-- LEFT COLUMN: CART & CHECKOUT -->
            <div class="cart-section d-flex flex-column bg-white shadow-lg z-1">
                
                <div v-if="cart.length === 0" class="empty-cart-state flex-grow-1 d-flex flex-column align-items-center justify-content-center text-center p-5">
                    <div class="empty-icon-wrapper mb-4">
                        <svg width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <h3 class="fw-black text-dark mb-2">Keranjang Kosong</h3>
                    <p class="text-muted fs-5">Silakan lakukan pemesanan melalui kasir.</p>
                </div>
                
                <template v-else>
                    <!-- Cart Items -->
                    <div class="cart-items-container flex-grow-1 overflow-auto p-4 custom-scrollbar">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <h4 class="fw-black text-dark mb-0 d-flex align-items-center gap-2">
                                <svg width="24" height="24" class="text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                Daftar Pesanan
                            </h4>
                            <span class="badge bg-primary bg-opacity-10 text-primary fs-6 px-3 py-2 rounded-pill">{{ cart.length }} Item</span>
                        </div>
                        
                        <div class="d-flex flex-column gap-3">
                            <div v-for="item in cart" :key="item.uniqueId" class="cart-item-card d-flex justify-content-between align-items-center p-3 rounded-4 border border-light transition-all">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="qty-badge bg-primary text-white rounded-3 d-flex align-items-center justify-content-center shadow-sm">
                                        <span class="fw-black fs-5">{{ item.qty }}x</span>
                                    </div>
                                    <div>
                                        <h5 class="mb-0 fw-bold text-dark item-name">{{ item.name }}</h5>
                                        <div class="text-muted mt-1 fs-6">{{ formatCurrency(item.price) }} / item</div>
                                        <div v-if="item.discount > 0" class="text-danger small fw-bold mt-1 bg-danger bg-opacity-10 d-inline-block px-2 py-1 rounded">Diskon: {{ formatCurrency(item.discount) }}</div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <h5 class="mb-0 fw-black text-dark item-total">{{ formatCurrency(item.price * item.qty) }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cart Summary Footer -->
                    <div class="cart-footer p-4 bg-white z-2">
                        <div class="summary-details p-3 rounded-4 mb-4">
                            <div class="d-flex justify-content-between mb-2 fs-5">
                                <span class="text-secondary fw-medium">Subtotal</span>
                                <span class="fw-bold text-dark">{{ formatCurrency(subtotal) }}</span>
                            </div>
                            <div v-if="discountAmount > 0" class="d-flex justify-content-between mb-2 fs-5 text-danger">
                                <span class="fw-medium">Diskon</span>
                                <span class="fw-bold">-{{ formatCurrency(discountAmount) }}</span>
                            </div>
                            <div v-if="tax > 0" class="d-flex justify-content-between fs-5">
                                <span class="text-secondary fw-medium">Pajak ({{ posSettings?.tax_rate || 0 }}%)</span>
                                <span class="fw-bold text-dark">{{ formatCurrency(tax) }}</span>
                            </div>
                        </div>
                        
                        <div class="total-box d-flex justify-content-between align-items-center p-4 rounded-4 bg-primary text-white shadow-lg">
                            <div>
                                <span class="text-uppercase fw-bold opacity-75 d-block mb-1" style="font-size: 0.9rem; letter-spacing: 1px;">Total Bayar</span>
                                <span class="fw-black" style="font-size: 2.5rem; line-height: 1;">{{ formatCurrency(total) }}</span>
                            </div>
                            <div class="bg-white bg-opacity-25 rounded-circle p-3">
                                <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                        </div>
                        
                        <div class="text-center mt-3">
                            <p class="text-muted small fw-medium mb-0">Silakan periksa kembali pesanan Anda sebelum membayar.</p>
                        </div>
                    </div>
                </template>
            </div>

            <!-- RIGHT COLUMN: MEDIA / PROMO (DIGITAL SIGNAGE) -->
            <div class="media-section flex-grow-1 position-relative">
                <!-- Dynamic Animated Background -->
                <div class="animated-bg">
                    <div class="gradient-sphere sphere-1"></div>
                    <div class="gradient-sphere sphere-2"></div>
                    <div class="gradient-sphere sphere-3"></div>
                </div>
                
                <div class="media-content h-100 d-flex flex-column align-items-center justify-content-center p-5 position-relative z-1">
                    
                    <!-- Glassmorphism Card -->
                    <div class="glass-card text-center p-5 rounded-5 shadow-2xl w-100" style="max-width: 700px;">
                        
                        <!-- Welcome / Success Message -->
                        <div v-if="cart.length === 0" class="welcome-animation">
                            <div class="display-logo mb-4 mx-auto d-flex align-items-center justify-content-center bg-white rounded-circle shadow-lg" style="width: 120px; height: 120px;">
                                <img v-if="posSettings?.store_logo" :src="'/storage/' + posSettings.store_logo" alt="Logo" style="max-width: 80%; max-height: 80%; object-fit: contain;">
                                <svg v-else width="64" height="64" class="text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <h1 class="display-3 fw-black text-white mb-3 text-shadow">Selamat Datang</h1>
                            <h3 class="fw-normal text-white opacity-75 mb-0">Kami siap melayani Anda dengan sepenuh hati.</h3>
                        </div>
                        
                        <div v-else class="checkout-animation">
                            <div class="qris-placeholder mx-auto mb-4 bg-white p-3 rounded-4 shadow-sm" style="width: 180px; height: 180px;">
                                <div class="w-100 h-100 border border-3 border-dashed border-primary rounded-3 d-flex flex-column align-items-center justify-content-center text-primary">
                                    <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="mb-2"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                    <span class="fw-bold text-uppercase" style="letter-spacing: 2px;">SCAN QRIS</span>
                                </div>
                            </div>
                            <h1 class="display-4 fw-black text-white mb-3 text-shadow">Selesaikan Pembayaran</h1>
                            <h4 class="fw-normal text-white opacity-75 mb-0">Total belanja Anda adalah <strong>{{ formatCurrency(total) }}</strong></h4>
                        </div>
                        
                        <!-- Loyalty / Member Info -->
                        <transition name="slide-up">
                            <div v-if="customerPhone" class="member-info-card bg-white bg-opacity-25 rounded-4 p-4 mt-5 border border-white border-opacity-25 backdrop-blur-md text-start d-flex align-items-center gap-4">
                                <div class="member-avatar bg-white text-primary rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 64px; height: 64px;">
                                    <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <div class="flex-grow-1">
                                    <p class="text-white opacity-75 mb-1 text-uppercase fw-bold" style="letter-spacing: 1px; font-size: 0.8rem;">Member Terdaftar</p>
                                    <h4 class="text-white fw-bold mb-1">{{ customerName || customerPhone }}</h4>
                                    <p class="mb-0 text-white fs-5">Poin Reward Anda: <span class="badge bg-warning text-dark fw-black fs-5 ms-2 shadow-sm">{{ customerPoints }}</span></p>
                                </div>
                            </div>
                        </transition>
                        
                    </div>
                    
                    <!-- Bottom Promo Banner -->
                    <div class="promo-ticker position-absolute bottom-0 w-100 bg-black bg-opacity-50 text-white py-3 px-4 backdrop-blur-md border-top border-white border-opacity-10">
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-danger rounded-pill px-3 py-2 text-uppercase fw-bold" style="letter-spacing: 1px;">PROMO</span>
                            <marquee class="fw-medium fs-5 m-0 p-0" scrollamount="5">
                                Daftarkan nomor WhatsApp Anda saat bertransaksi dan kumpulkan Poin Reward untuk ditukarkan dengan potongan harga menarik! 🌟 Nikmati pengalaman berbelanja terbaik bersama kami.
                            </marquee>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';

const props = defineProps({
    register: Object,
    posSettings: Object,
});

// State
const cart = ref([]);
const subtotal = ref(0);
const discountAmount = ref(0);
const tax = ref(0);
const total = ref(0);
const customerName = ref('');
const customerPhone = ref('');
const customerPoints = ref(0);
const currentTime = ref('');

let clockInterval = null;
let bc = null;

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);
};

const updateClock = () => {
    const now = new Date();
    currentTime.value = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
};

const isFullscreen = ref(false);
const toggleFullscreen = () => {
    if (!document.fullscreenElement) {
        document.documentElement.requestFullscreen().catch((err) => {
            console.error(`Error attempting to enable fullscreen: ${err.message}`);
        });
    } else {
        if (document.exitFullscreen) {
            document.exitFullscreen();
        }
    }
};

onMounted(() => {
    document.addEventListener('fullscreenchange', () => { isFullscreen.value = !!document.fullscreenElement; });
    
    updateClock();
    clockInterval = setInterval(updateClock, 60000);
    
    // Connect to BroadcastChannel
    bc = new BroadcastChannel(`pos_channel_${props.register.token}`);
    
    bc.onmessage = (event) => {
        const data = event.data;
        if (data.type === 'SYNC_STATE') {
            cart.value = data.payload.cart;
            subtotal.value = data.payload.subtotal;
            discountAmount.value = data.payload.discountAmount;
            tax.value = data.payload.tax;
            total.value = data.payload.total;
            customerName.value = data.payload.customerName;
            customerPhone.value = data.payload.customerPhone;
            customerPoints.value = data.payload.customerPoints;
        } else if (data.type === 'CHECKOUT_SUCCESS') {
            cart.value = [];
            total.value = 0;
            customerName.value = '';
            customerPhone.value = '';
            customerPoints.value = 0;
            // Tampilkan animasi sukses jika diperlukan
        }
    };
    
    // Request initial state from POS
    bc.postMessage({ type: 'REQUEST_STATE' });
});

onUnmounted(() => {
    clearInterval(clockInterval);
    if (bc) bc.close();
});

</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700;900&display=swap');

.customer-display-wrapper {
    height: 100vh;
    width: 100vw;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    font-family: 'Outfit', system-ui, sans-serif; /* Premium modern font */
    background: #f8fafc;
}

/* Header Styles */
.display-header {
    background: white;
    border-bottom: 1px solid rgba(0,0,0,0.05);
    z-index: 10;
}
.logo-container img {
    height: 42px;
    object-fit: contain;
}
.logo-placeholder {
    width: 42px;
    height: 42px;
}
.store-title {
    font-size: 1.5rem;
    letter-spacing: -0.5px;
    color: #0f172a;
}
.time-display {
    background: #f1f5f9;
    color: #475569;
}

/* Left Column: Cart */
.cart-section {
    width: 35%;
    min-width: 400px;
    max-width: 500px;
    border-right: 1px solid rgba(0,0,0,0.05);
}
.empty-icon-wrapper {
    color: #cbd5e1;
}
.cart-item-card {
    background: #ffffff;
    border-color: #f1f5f9 !important;
}
.cart-item-card:hover {
    transform: translateX(4px);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    border-color: #e2e8f0 !important;
}
.qty-badge {
    width: 48px;
    height: 48px;
    background: #2563eb !important;
}
.item-name {
    font-size: 1.1rem;
    letter-spacing: -0.2px;
}
.summary-details {
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
}
.cart-footer {
    box-shadow: 0 -10px 20px -10px rgba(0,0,0,0.05);
}

/* Right Column: Digital Signage */
.media-section {
    background: #0f172a;
    overflow: hidden;
}

/* Animated Gradient Background */
.animated-bg {
    position: absolute;
    inset: 0;
    overflow: hidden;
    z-index: 0;
    background: #0f172a;
}
.gradient-sphere {
    position: absolute;
    border-radius: 50%;
    filter: blur(100px);
    opacity: 0.6;
    animation: float 20s infinite alternate;
}
.sphere-1 {
    width: 600px;
    height: 600px;
    background: #4338ca;
    top: -100px;
    left: -100px;
    animation-delay: 0s;
}
.sphere-2 {
    width: 500px;
    height: 500px;
    background: #2563eb;
    bottom: -50px;
    right: -100px;
    animation-delay: -5s;
}
.sphere-3 {
    width: 400px;
    height: 400px;
    background: #db2777;
    top: 40%;
    left: 40%;
    animation-delay: -10s;
}

@keyframes float {
    0% { transform: translate(0, 0) scale(1); }
    33% { transform: translate(30px, -50px) scale(1.1); }
    66% { transform: translate(-20px, 20px) scale(0.9); }
    100% { transform: translate(0, 0) scale(1); }
}

/* Glassmorphism Card */
.glass-card {
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

.text-white {
    color: #ffffff !important;
}
.text-shadow {
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

.backdrop-blur-md {
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
}

/* Animations */
.slide-up-enter-active,
.slide-up-leave-active {
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}
.slide-up-enter-from,
.slide-up-leave-to {
    opacity: 0;
    transform: translateY(20px);
}

/* Custom Scrollbar */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>
