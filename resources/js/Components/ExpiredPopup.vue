<script setup>
import { computed, ref, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();

const isExpired = computed(() => {
    const auth = page.props.auth;
    if (!auth || !auth.exp_date) return false;
    
    // Only check for users who are not admin (role_id != 1)
    if (auth.role_id === 1) return false;

    const expDate = new Date(auth.exp_date);
    const now = new Date();
    return expDate < now;
});

const isVisible = ref(false);

onMounted(() => {
    if (isExpired.value) {
        // Add a slight delay to make it feel like a popup ad
        setTimeout(() => {
            isVisible.value = true;
        }, 500);
    }
});
</script>

<template>
    <div v-if="isVisible" class="expired-popup-overlay">
        <div class="expired-popup-content slide-in-bottom">
            <div class="icon-warning mb-3">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <h3 class="fw-bold text-danger mb-2">Akun Kedaluwarsa!</h3>
            <p class="text-muted small mb-4">
                Masa aktif akun AIWhat Anda telah berakhir. Untuk dapat terus menggunakan seluruh fitur dan mengakses Training Zoom, silakan lakukan perpanjangan langganan sekarang.
            </p>
            <div class="d-flex gap-2 w-100 justify-content-center">
                <!-- <button @click="isVisible = false" class="btn btn-light rounded-pill px-4">Tutup</button> -->
                <a href="https://wa.me/6281228060666?text=%F0%9F%86%98%20Halo%20Admin,%20akun%20saya%20expired%20dan%20ingin%20perpanjang" target="_blank" class="btn btn-primary rounded-pill px-5 py-2 fw-bold w-100 pulse-btn">
                    Perpanjang Sekarang
                </a>
            </div>
            <button @click="isVisible = false" class="close-btn mt-3 border-0 bg-transparent text-muted small text-decoration-underline">
                Tutup Peringatan Ini
            </button>
        </div>
    </div>
</template>

<style scoped>
.expired-popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(8px);
    z-index: 99999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.expired-popup-content {
    background: white;
    border-radius: 24px;
    padding: 40px 30px;
    max-width: 450px;
    width: 100%;
    text-align: center;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.icon-warning i {
    font-size: 4rem;
    color: #ef4444;
    filter: drop-shadow(0 0 15px rgba(239, 68, 68, 0.4));
    animation: bounce 2s infinite;
}

.slide-in-bottom {
    animation: slideIn 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94) both;
}

.pulse-btn {
    animation: pulseGlow 2s infinite;
    box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7);
}

@keyframes slideIn {
    0% { transform: translateY(100px); opacity: 0; }
    100% { transform: translateY(0); opacity: 1; }
}

@keyframes bounce {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

@keyframes pulseGlow {
    0% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7); }
    70% { box-shadow: 0 0 0 15px rgba(13, 110, 253, 0); }
    100% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
}
</style>
