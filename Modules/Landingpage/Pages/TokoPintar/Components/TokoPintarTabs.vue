<template>
    <div class="nav-wrapper mb-2 mb-md-4 text-center">
        <ul class="nav d-inline-flex flex-nowrap align-items-center justify-content-center bg-white border rounded-pill py-1 px-2 shadow-sm custom-scrollbar-hide overflow-x-auto" style="gap: 2px;">
            <li class="nav-item">
                <Link href="/toko-pintar" class="nav-link rounded-pill fw-bold py-1 px-2 px-md-3 custom-tab d-flex align-items-center justify-content-center gap-1" :class="{'active-tab': isActive('/toko-pintar')}">
                    <span v-if="loadingUrl === '/toko-pintar'" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span class="d-inline d-md-none">Dashboard</span>
                    <span class="d-none d-md-inline">Dashboard Toko</span>
                </Link>
            </li>
            <span class="text-muted opacity-25 mx-1" style="font-size: 14px;">|</span>
            <li class="nav-item">
                <Link href="/toko-pintar/products" class="nav-link rounded-pill fw-bold py-1 px-2 px-md-3 custom-tab d-flex align-items-center justify-content-center gap-1" :class="{'active-tab': isActive('/toko-pintar/products')}">
                    <span v-if="loadingUrl === '/toko-pintar/products'" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span class="d-inline d-md-none">Produk</span>
                    <span class="d-none d-md-inline">Kelola Produk</span>
                </Link>
            </li>
            <span class="text-muted opacity-25 mx-1" style="font-size: 14px;">|</span>
            <li class="nav-item">
                <!-- Mobile Only (Disabled Link) -->
                <a href="#" @click.prevent="alertDesktopOnly" class="nav-link rounded-pill fw-bold py-1 px-2 custom-tab d-md-none" :class="{'active-tab': isActive('/toko-pintar/design')}">
                    Desain
                </a>
                <!-- Desktop Only (Active Link) -->
                <Link href="/toko-pintar/design" class="nav-link rounded-pill fw-bold py-1 px-3 custom-tab d-none d-md-block" :class="{'active-tab': isActive('/toko-pintar/design')}">
                    Desain Toko
                </Link>
            </li>
            <span class="text-muted opacity-25 mx-1" style="font-size: 14px;">|</span>
            <li class="nav-item">
                <Link href="/toko-pintar/settings" class="nav-link rounded-pill fw-bold py-1 px-2 px-md-3 custom-tab d-flex align-items-center justify-content-center gap-1" :class="{'active-tab': isActive('/toko-pintar/settings')}">
                    <span v-if="loadingUrl === '/toko-pintar/settings'" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <span class="d-inline d-md-none">Pengaturan</span>
                    <span class="d-none d-md-inline">Pengaturan Toko</span>
                </Link>
            </li>
        </ul>
    </div>
</template>

<script setup>
import { Link, usePage, router } from '@inertiajs/vue3';
import { ref, onMounted, onUnmounted } from 'vue';
import Swal from 'sweetalert2';

const loadingUrl = ref(null);

onMounted(() => {
    const startHandler = router.on('start', (event) => {
        loadingUrl.value = event.detail.visit.url.pathname;
    });
    const finishHandler = router.on('finish', () => {
        loadingUrl.value = null;
    });
    
    onUnmounted(() => {
        startHandler();
        finishHandler();
    });
});

const isActive = (path) => {
    const url = usePage().url;
    if (path === '/toko-pintar') {
        return url === '/toko-pintar' || url === '/toko-pintar/';
    }
    return url.startsWith(path);
};

const alertDesktopOnly = () => {
    Swal.fire({
        icon: 'info',
        title: 'Harus Pakai Komputer / Laptop',
        text: 'Fitur Desain Kustom memerlukan layar yang lebar untuk mengatur tampilan toko Anda. Silakan buka menu ini melalui perangkat Komputer atau Laptop.',
        confirmButtonText: 'Mengerti',
        confirmButtonColor: '#8b5cf6'
    });
};
</script>

<style scoped>
.custom-tab {
    color: #6b7280;
    font-size: 13.5px;
    letter-spacing: 0.2px;
    transition: all 0.2s ease;
    white-space: nowrap;
}
@media (max-width: 767px) {
    .custom-tab {
        font-size: 12.5px;
    }
}
.custom-tab:hover:not(.active-tab) {
    background-color: #f3f4f6;
    color: #374151;
}
.active-tab {
    background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%) !important;
    color: white !important;
    box-shadow: 0 2px 6px rgba(236, 72, 153, 0.25);
}
/* Hide scrollbar for Chrome, Safari and Opera */
.custom-scrollbar-hide::-webkit-scrollbar {
    display: none;
}
/* Hide scrollbar for IE, Edge and Firefox */
.custom-scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
