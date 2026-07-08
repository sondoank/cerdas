<template>
    <div class="barcode-scanner-container text-center">
        <div id="qr-reader" class="mx-auto bg-light rounded-4 shadow-sm" style="width: 100%; max-width: 400px; overflow: hidden;"></div>
        <div v-if="error" class="text-danger fw-medium small mt-3">{{ error }}</div>
    </div>
</template>

<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import { Html5Qrcode } from 'html5-qrcode';

const emit = defineEmits(['result', 'error']);

const html5QrCode = ref(null);
const error = ref('');

onMounted(() => {
    html5QrCode.value = new Html5Qrcode("qr-reader");
    html5QrCode.value.start(
        { facingMode: "environment" },
        {
            fps: 10,
            qrbox: { width: 250, height: 100 }
        },
        (decodedText, decodedResult) => {
            emit('result', decodedText);
        },
        (errorMessage) => {
            // parse errors are normal (no barcode in frame)
        }
    ).catch((err) => {
        error.value = "Kamera gagal diakses. Pastikan Anda telah memberikan izin kamera pada browser Anda.";
        emit('error', err);
    });
});

onUnmounted(() => {
    if (html5QrCode.value && html5QrCode.value.isScanning) {
        html5QrCode.value.stop().catch(err => console.error("Failed to stop scanner", err));
    }
});
</script>

<style scoped>
#qr-reader {
    border: 3px solid #10b981;
}
</style>
