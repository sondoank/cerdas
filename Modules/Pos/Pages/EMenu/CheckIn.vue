<template>
    <div class="checkin-container d-flex flex-column align-items-center justify-content-center min-vh-100 p-4" :style="backgroundStyle">
        <!-- Overlay for better readability if banner is set -->
        <div class="overlay" v-if="settings.emenu_banner"></div>

        <div class="checkin-card bg-white rounded-4 shadow-lg p-4 p-md-5 text-center position-relative w-100" style="max-width: 400px; z-index: 10;">
            <div class="mb-4">
                <i class="ti ti-users text-primary mb-3 d-inline-block" style="font-size: 3rem;"></i>
                <h3 class="fw-bold text-dark mb-1">Selamat Datang</h3>
                <p class="text-muted small">{{ settings.store_name || 'Restoran Kami' }}</p>
            </div>

            <div class="mb-4 text-start">
                <label class="form-label fw-bold text-secondary text-center w-100">Berapa orang yang akan makan?</label>
                <div class="d-flex align-items-center justify-content-center border rounded-3 p-2 bg-light">
                    <button class="btn btn-outline-secondary rounded-circle p-2 d-flex align-items-center justify-content-center bg-white shadow-sm" style="width: 40px; height: 40px; border:none;" @click="decrementPax" :disabled="isLoading || pax <= 1">
                        <i class="ti ti-minus"></i>
                    </button>
                    
                    <div class="px-4 text-center" style="min-width: 100px;">
                        <span class="fs-1 fw-bold" :style="{ color: settings.emenu_primary_color || '#f59e0b' }">{{ pax }}</span>
                        <div class="small text-muted" style="margin-top:-5px;">Orang</div>
                    </div>
                    
                    <button class="btn btn-outline-secondary rounded-circle p-2 d-flex align-items-center justify-content-center bg-white shadow-sm" style="width: 40px; height: 40px; border:none;" @click="incrementPax" :disabled="isLoading || pax >= 50">
                        <i class="ti ti-plus"></i>
                    </button>
                </div>
            </div>

            <div v-if="errorMessage" class="alert alert-danger py-2 small mb-4 text-start" role="alert">
                <i class="ti ti-alert-circle me-1"></i> {{ errorMessage }}
            </div>

            <button 
                class="btn btn-primary w-100 rounded-pill py-3 fw-bold shadow-sm d-flex justify-content-center align-items-center gap-2 text-white border-0" 
                @click="processCheckIn" 
                :disabled="isLoading"
                :style="{ backgroundColor: settings.emenu_primary_color || '#f59e0b' }">
                
                <span v-if="isLoading" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                <i v-else class="ti ti-search fs-5"></i>
                <span class="fs-6">{{ isLoading ? 'Mencari Meja...' : 'Cari Meja' }}</span>
            </button>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import axios from 'axios';

const props = defineProps({
    storeToken: String,
    settings: Object,
    appUrl: String
});

const pax = ref(2);
const isLoading = ref(false);
const errorMessage = ref('');

const backgroundStyle = computed(() => {
    if (props.settings?.emenu_banner) {
        return {
            backgroundImage: `url(/storage/${props.settings.emenu_banner})`,
            backgroundSize: 'cover',
            backgroundPosition: 'center',
            backgroundRepeat: 'no-repeat'
        };
    }
    return {
        backgroundColor: '#f8fafc'
    };
});

const incrementPax = () => {
    if (pax.value < 50) pax.value++;
};

const decrementPax = () => {
    if (pax.value > 1) pax.value--;
};

const processCheckIn = async () => {
    if (pax.value < 1) return;
    
    isLoading.value = true;
    errorMessage.value = '';

    try {
        const response = await axios.post(`/pos/api/checkin/${props.storeToken}`, {
            pax: pax.value
        });

        if (response.data.success && response.data.redirect) {
            window.location.href = response.data.redirect;
        } else {
            errorMessage.value = "Terjadi kesalahan yang tidak diketahui.";
            isLoading.value = false;
        }
    } catch (error) {
        isLoading.value = false;
        if (error.response && error.response.data && error.response.data.message) {
            errorMessage.value = error.response.data.message;
        } else {
            errorMessage.value = "Koneksi terputus. Silakan coba lagi.";
        }
    }
};
</script>

<style scoped>
.checkin-container {
    position: relative;
}
.overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.5);
    z-index: 1;
}
.checkin-card {
    transition: all 0.3s ease;
}
</style>
