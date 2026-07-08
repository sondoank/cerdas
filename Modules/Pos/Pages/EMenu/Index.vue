<template>
    <Head title="E-Menu | Order Now" />
    <div :style="cssVars" class="emenu-container">
        <!-- Render selected template dynamically -->
        <component 
            :is="templateComponent" 
            :storeSettings="storeSettings"
            :products="products"
            :tables="tables"
            @submit-order="handleOrder"
        />
        
        <!-- Loading overlay during submit -->
        <div v-if="isSubmitting" class="submitting-overlay">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 font-weight-bold text-dark">Sedang mengirim pesanan...</p>
        </div>
    </div>
</template>

<script setup>
import { computed, defineAsyncComponent, ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';
import Swal from 'sweetalert2';

const props = defineProps({
    storeSettings: { type: Object, required: true },
    products: { type: Array, required: true },
    tables: { type: Array, default: () => [] }
});

const isSubmitting = ref(false);

// Dynamically import the chosen template
const templateComponent = computed(() => {
    const templateName = props.storeSettings.emenu_template || 'Template1';
    return defineAsyncComponent(() => import(`./Templates/${templateName}.vue`));
});

// Pass the primary color as a CSS variable to the root container
const cssVars = computed(() => {
    const color = props.storeSettings.emenu_primary_color || '#f59e0b';
    return {
        '--emenu-primary': color,
    };
});

const handleOrder = async (orderData) => {
    isSubmitting.value = true;
    try {
        const response = await axios.post(`/pos/api/menu/${props.storeSettings.kitchen_token}/submit`, orderData);
        if (response.data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Pesanan Diterima!',
                text: 'Pesanan Anda telah berhasil dikirim. Silakan tunggu pesanan Anda diantar atau dipanggil.',
                confirmButtonColor: props.storeSettings.emenu_primary_color || '#f59e0b'
            }).then(() => {
                // Reload the page to clear the cart
                window.location.reload();
            });
        }
    } catch (error) {
        console.error(error);
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: error.response?.data?.message || 'Terjadi kesalahan saat mengirim pesanan.'
        });
    } finally {
        isSubmitting.value = false;
    }
};
</script>

<style scoped>
.emenu-container {
    min-height: 100vh;
    background-color: #f8fafc;
    position: relative;
    font-family: 'Inter', sans-serif;
}

.submitting-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.8);
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    backdrop-filter: blur(4px);
}
</style>
