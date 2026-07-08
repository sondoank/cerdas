<template>
    <div class="kitchen-display-wrapper">
        <!-- HEADER -->
        <header class="kitchen-header d-flex justify-content-between align-items-center px-4 py-3 shadow-sm bg-dark text-white">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                </div>
                <div>
                    <h2 class="mb-0 fw-black m-0 p-0 text-white" style="letter-spacing: 1px;">KITCHEN DISPLAY</h2>
                    <div class="small opacity-75 text-white">Order Fulfillment System</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-danger rounded-pill px-3 py-2 text-uppercase fw-bold shadow-sm" style="font-size: 14px;">
                        {{ pendingOrders.length }} MENUNGGU
                    </span>
                    <span class="badge bg-success rounded-pill px-3 py-2 text-uppercase fw-bold shadow-sm" style="font-size: 14px;">
                        {{ completedCount }} SELESAI
                    </span>
                    <button @click="showHistoryModal" class="btn btn-outline-light rounded-pill ms-2 px-3 fw-bold shadow-sm">
                        <i class="fas fa-history me-1"></i>Riwayat
                    </button>
                </div>
                <div class="time-display d-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm" style="background: rgba(255,255,255,0.1);">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="fs-5 fw-bold">{{ currentTime }}</span>
                </div>
                <button @click="toggleFullscreen" class="btn btn-outline-light rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;" :title="isFullscreen ? 'Exit Fullscreen' : 'Fullscreen'">
                    <svg v-if="!isFullscreen" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path></svg>
                    <svg v-else width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 14h4v4m0-4l-5 5m11-5h4v4m-4-4l5 5M4 10h4V6m0 4l-5-5m11 5h4V6m-4 4l5-5"></path></svg>
                </button>
            </div>
        </header>

        <!-- MAIN CONTENT: ORDER GRID -->
        <div class="flex-grow-1 overflow-auto p-4 custom-scrollbar main-bg">
            <div v-if="pendingOrders.length === 0" class="h-100 d-flex flex-column align-items-center justify-content-center text-center opacity-50">
                <svg width="100" height="100" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="mb-4"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                <h2 class="fw-bold text-dark">Belum ada pesanan masuk</h2>
                <p class="text-muted fs-5">Semua pesanan yang dikonfirmasi kasir akan muncul di sini secara real-time.</p>
            </div>
            
            <div v-else class="row g-4">
                <transition-group name="list">
                    <div v-for="order in pendingOrders" :key="order.id" class="col-md-6 col-lg-4 col-xl-3">
                        <div class="order-card card border-0 shadow-lg overflow-hidden" :class="{'bg-danger-subtle': order.elapsedMinutes > 30, 'bg-warning-subtle': order.elapsedMinutes > 15 && order.elapsedMinutes <= 30}">
                            <!-- Order Header -->
                            <div class="card-header border-0 text-white d-flex justify-content-between align-items-center py-3"
                                 :class="order.elapsedMinutes > 30 ? 'bg-danger' : (order.elapsedMinutes > 15 ? 'bg-warning text-dark' : 'bg-success')">
                                <div class="d-flex flex-column">
                                    <span class="fw-black fs-4 m-0 lh-1">#{{ order.id.toString().padStart(4, '0') }}</span>
                                    <span class="small opacity-75 fw-medium">{{ order.time }}</span>
                                </div>
                                <div class="text-end">
                                    <div class="fw-black fs-5 lh-1 mb-1">{{ order.table !== 'Takeaway' ? order.table : (order.cashier_name || 'Takeaway') }}</div>
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        <span class="badge bg-dark bg-opacity-25">{{ order.order_type }}</span>
                                        <div class="d-flex align-items-center gap-1 bg-white bg-opacity-25 px-2 py-0 rounded small">
                                            <i class="far fa-clock"></i>
                                            <span class="fw-bold">{{ order.elapsedMinutes }}m</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Global Order Note -->
                            <div v-if="order.note" class="bg-warning bg-opacity-25 p-2 px-3 border-bottom border-warning">
                                <div class="text-dark small fw-bold"><i class="fas fa-exclamation-triangle me-1 text-warning"></i> Catatan Pesanan:</div>
                                <div class="text-dark small">{{ order.note }}</div>
                            </div>
                            
                            <!-- Order Items -->
                            <div class="card-body p-0">
                                <ul class="list-group list-group-flush">
                                    <li v-for="(item, index) in order.items" :key="index" 
                                        class="list-group-item d-flex justify-content-between align-items-start py-3 border-bottom-dashed"
                                        :class="{'opacity-50 text-decoration-line-through bg-light': checkedItems[`${order.id}-${index}`]}"
                                        @click="toggleItemCheck(order.id, index)"
                                        style="cursor: pointer; transition: all 0.2s;">
                                        <div class="ms-2 me-auto">
                                            <div class="fw-bold fs-5 text-dark">
                                                <i v-if="checkedItems[`${order.id}-${index}`]" class="fas fa-check text-success me-2"></i>
                                                {{ item.name }}
                                            </div>
                                            <div v-if="item.note" class="text-danger small fw-medium mt-1 fst-italic"><i class="fas fa-sticky-note me-1"></i> Catatan: {{ item.note }}</div>
                                        </div>
                                        <span class="badge bg-dark rounded-pill fs-6 px-3 py-2 shadow-sm">{{ item.qty }}x</span>
                                    </li>
                                </ul>
                            </div>
                            
                            <!-- Order Footer / Action -->
                            <div class="card-footer bg-white border-0 p-3 mt-auto">
                                <button @click="markAsDone(order.id)" class="btn btn-success btn-lg w-100 fw-black shadow-sm text-uppercase" style="letter-spacing: 1px;">
                                    <i class="fas fa-check-circle me-2"></i>Selesai Siapkan
                                </button>
                            </div>
                        </div>
                    </div>
                </transition-group>
            </div>
        </div>
        <!-- HISTORY MODAL -->
        <div v-if="isHistoryModalOpen" class="modal-backdrop fade show" style="background: rgba(0,0,0,0.6); z-index: 1040;"></div>
        <div v-if="isHistoryModalOpen" class="modal fade show d-block" tabindex="-1" style="z-index: 1050;">
            <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                <div class="modal-content rounded-4 border-0 shadow-lg">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold"><i class="fas fa-history me-2 text-primary"></i>Riwayat & Menunggu Diambil</h5>
                        <button type="button" class="btn-close" @click="closeHistoryModal"></button>
                    </div>
                    <div class="modal-body py-4">
                        <div v-if="historyOrders.length === 0" class="text-center py-5 opacity-50">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <h5>Belum ada pesanan selesai hari ini</h5>
                        </div>
                        <div v-else class="list-group list-group-flush gap-3">
                            <div v-for="order in historyOrders" :key="order.id" class="list-group-item list-group-item-action rounded-3 border shadow-sm p-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="mb-0 fw-bold">#{{ order.id.toString().padStart(4, '0') }}</h5>
                                    <span class="badge bg-secondary">{{ new Date(order.timestamp).toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'}) }}</span>
                                </div>
                                <div class="mb-3 small">
                                    <span class="me-3"><i class="fas fa-user text-muted me-1"></i>{{ order.cashier_name }}</span>
                                    <span><i class="fas fa-map-marker-alt text-muted me-1"></i>{{ order.table }} ({{ order.order_type }})</span>
                                </div>
                                <ul class="list-unstyled mb-3">
                                    <li v-for="(item, i) in order.items" :key="i" class="small border-bottom pb-1 mb-1">
                                        <span class="fw-bold">{{ item.qty }}x</span> {{ item.name }}
                                        <div v-if="item.note" class="text-danger" style="font-size: 0.8em;"><i class="fas fa-sticky-note me-1"></i>{{ item.note }}</div>
                                    </li>
                                </ul>
                                <button @click="revertOrder(order.id)" class="btn btn-sm btn-outline-warning w-100 fw-bold rounded-pill">
                                    <i class="fas fa-undo me-1"></i>Kembalikan ke Antrean
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

const props = defineProps({
    register: Object,
    posSettings: Object,
});

const pendingOrders = ref([]);
const completedCount = ref(0);
const currentTime = ref('');

const isHistoryModalOpen = ref(false);
const historyOrders = ref([]);
const checkedItems = ref({});

const toggleItemCheck = (orderId, index) => {
    const key = `${orderId}-${index}`;
    checkedItems.value[key] = !checkedItems.value[key];
};

let clockInterval = null;
let orderTimerInterval = null;
let pollingInterval = null;

const updateClock = () => {
    const now = new Date();
    currentTime.value = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
};

const updateElapsedTimes = () => {
    const now = new Date();
    pendingOrders.value.forEach(order => {
        const orderTime = new Date(order.timestamp);
        const diffMs = now - orderTime;
        order.elapsedMinutes = Math.floor(diffMs / 60000);
    });
};

const markAsDone = async (id) => {
    try {
        await axios.post(`/pos/api/kitchen/${props.posSettings.kitchen_token}/status`, {
            order_id: id,
            status: 'completed'
        });
        
        const index = pendingOrders.value.findIndex(o => o.id === id);
        if (index !== -1) {
            pendingOrders.value.splice(index, 1);
            completedCount.value++;
            
            // Undo Toast notification
            Swal.fire({
                toast: true,
                position: 'bottom-end',
                icon: 'success',
                title: `Pesanan #${id.toString().padStart(4, '0')} selesai.`,
                showConfirmButton: true,
                confirmButtonText: '<i class="fas fa-undo me-1"></i>Batalkan',
                confirmButtonColor: '#f39c12',
                timer: 5000,
                timerProgressBar: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    revertOrder(id);
                }
            });
        }
    } catch (e) {
        console.error('Failed to update status', e);
    }
};

const showHistoryModal = async () => {
    isHistoryModalOpen.value = true;
    fetchHistory();
};

const closeHistoryModal = () => {
    isHistoryModalOpen.value = false;
};

const fetchHistory = async () => {
    try {
        const response = await axios.get(`/pos/api/kitchen/${props.posSettings.kitchen_token}/history`);
        if (response.data && response.data.orders) {
            historyOrders.value = response.data.orders;
            completedCount.value = response.data.orders.length;
        }
    } catch (e) {
        console.error('Failed to fetch history', e);
    }
};

const revertOrder = async (id) => {
    try {
        await axios.post(`/pos/api/kitchen/${props.posSettings.kitchen_token}/status`, {
            order_id: id,
            status: 'pending' // Revert to pending
        });
        fetchOrders(); // Refresh pending orders
        if (isHistoryModalOpen.value) {
            fetchHistory(); // Refresh history if open
        }
        Swal.fire({
            toast: true,
            position: 'bottom-end',
            icon: 'info',
            title: `Pesanan #${id.toString().padStart(4, '0')} dikembalikan ke antrean.`,
            showConfirmButton: false,
            timer: 3000
        });
    } catch (e) {
        console.error('Failed to revert status', e);
    }
};

const fetchOrders = async () => {
    try {
        const response = await axios.get(`/pos/api/kitchen/${props.posSettings.kitchen_token}/pending`);
        if (response.data && response.data.orders) {
            const newOrders = response.data.orders;
            
            // Check if there are new orders we didn't have before to play sound
            const currentIds = new Set(pendingOrders.value.map(o => o.id));
            const hasNewOrder = newOrders.some(o => !currentIds.has(o.id));
            
            if (hasNewOrder) {
                playAlertSound();
            }
            
            pendingOrders.value = newOrders.map(order => {
                const orderTime = new Date(order.timestamp);
                const diffMs = new Date() - orderTime;
                return {
                    ...order,
                    time: orderTime.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }),
                    elapsedMinutes: Math.floor(diffMs / 60000)
                };
            });
        }
    } catch (e) {
        console.error('Failed to fetch orders', e);
    }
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

// Listen for audio alert
const playAlertSound = () => {
    try {
        const audio = new Audio('/kitchen-bell.mp3'); // We'll assume they can provide the sound later or we just fallback to beep
        audio.play().catch(e => {
            // Fallback beep using Web Audio API
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            osc.connect(ctx.destination);
            osc.type = 'sine';
            osc.frequency.value = 880;
            osc.start();
            osc.stop(ctx.currentTime + 0.1);
            
            setTimeout(() => {
                const osc2 = ctx.createOscillator();
                osc2.connect(ctx.destination);
                osc2.type = 'sine';
                osc2.frequency.value = 1046;
                osc2.start();
                osc2.stop(ctx.currentTime + 0.2);
            }, 150);
        });
    } catch(e) {}
};

onMounted(() => {
    document.addEventListener('fullscreenchange', () => { isFullscreen.value = !!document.fullscreenElement; });
    
    updateClock();
    fetchOrders(); // Initial fetch
    
    clockInterval = setInterval(updateClock, 60000);
    orderTimerInterval = setInterval(updateElapsedTimes, 60000);
    pollingInterval = setInterval(fetchOrders, 5000); // Poll every 5 seconds
});

onUnmounted(() => {
    clearInterval(clockInterval);
    clearInterval(orderTimerInterval);
    clearInterval(pollingInterval);
});
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700;900&display=swap');

.kitchen-display-wrapper {
    height: 100vh;
    width: 100vw;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    font-family: 'Outfit', system-ui, sans-serif;
}

.main-bg {
    background-color: #f1f5f9;
    background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
    background-size: 20px 20px;
}

.order-card {
    border-radius: 16px;
    transition: all 0.3s ease;
}

.border-bottom-dashed {
    border-bottom: 1px dashed #e2e8f0;
}
.list-group-item:last-child {
    border-bottom: none;
}

/* Animations */
.list-enter-active,
.list-leave-active {
    transition: all 0.5s ease;
}
.list-enter-from {
    opacity: 0;
    transform: translateY(30px) scale(0.95);
}
.list-leave-to {
    opacity: 0;
    transform: scale(0.9);
}

.custom-scrollbar::-webkit-scrollbar {
    width: 8px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: rgba(0,0,0,0.05);
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>
