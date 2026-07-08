<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import { onMounted, ref, computed, nextTick, watch } from 'vue';
import QrcodeVue from 'qrcode.vue';
import JsBarcode from 'jsbarcode';

const props = defineProps({
    assets: Array
});

const __ = (key) => usePage().props.translations ? usePage().props.translations[key] || key : key;

const customCompanyName = ref("");
const displayCompanyName = computed(() => customCompanyName.value.trim() || "AIWHAT.IN");
const codeType = ref('qrcode');
const labelSize = ref('medium');
const barcodeRefs = ref([]);

const labelSizePx = computed(() => {
    switch (labelSize.value) {
        case 'small': return '135px';
        case 'large': return '240px';
        default: return '180px';
    }
});

const qrSize = computed(() => {
    switch (labelSize.value) {
        case 'small': return 55;
        case 'large': return 100;
        default: return 75;
    }
});

const fontSizes = computed(() => {
    switch (labelSize.value) {
        case 'small': return { title: '11px', code: '10px', name: '9px' };
        case 'large': return { title: '18px', code: '16px', name: '13px' };
        default: return { title: '14px', code: '12px', name: '10px' };
    }
});

const getQrUrl = (id) => {
    return window.location.origin + '/scan/asset/' + id;
};

const goBack = () => {
    if (window.history.length > 1 && document.referrer) {
        window.history.back();
    } else {
        window.close();
    }
};

const renderBarcodes = () => {
    if (codeType.value === 'barcode') {
        let bcHeight = 50; let bcWidth = 1.5;
        if (labelSize.value === 'small') { bcHeight = 35; bcWidth = 1.1; }
        if (labelSize.value === 'large') { bcHeight = 70; bcWidth = 2; }

        barcodeRefs.value.forEach((el, index) => {
            if (el && props.assets[index]) {
                JsBarcode(el, props.assets[index].asset_code, {
                    format: "CODE128",
                    displayValue: false,
                    height: bcHeight,
                    width: bcWidth,
                    margin: 0
                });
            }
        });
    }
};

watch([codeType, labelSize], async () => {
    await nextTick();
    renderBarcodes();
});

onMounted(() => {
    renderBarcodes();
});
</script>

<template>
    <Head :title="__('Cetak Label Aset')" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Hide this button when printing -->
            <div class="no-print mb-4 p-4 bg-white rounded-4 shadow-sm border w-100">
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                        <div class="d-flex align-items-center">
                            <button @click="goBack" class="btn btn-white border shadow-sm rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; color: #64748b;">
                                <i class="feather feather-arrow-left"></i>
                            </button>
                            <div>
                                <h5 class="mb-0 fw-bold" style="color: #0073bc;">{{ __('Pratinjau Cetak Label') }}</h5>
                                <small class="text-muted">{{ __('Siapkan kertas stiker Anda. Grid menyesuaikan ukuran label.') }}</small>
                            </div>
                        </div>
                        <button onclick="window.print()" class="btn rounded-pill px-4 shadow-sm fw-bold text-white" style="background-color: #0073bc;"><i class="feather feather-printer me-2"></i>{{ __('Cetak Sekarang') }}</button>
                    </div>
                    <div class="d-flex flex-wrap align-items-start bg-white p-3 rounded-3 border shadow-sm mx-0 w-100 gap-4">
                        <div class="d-flex flex-column">
                            <span class="fw-bold mb-2" style="color: #0073bc;"><i class="feather feather-settings me-2"></i>{{ __('Pilih Tipe Kode:') }}</span>
                            <div class="d-flex align-items-center">
                                <div class="form-check form-check-inline mb-0">
                                    <input class="form-check-input" type="radio" name="codeTypeOptions" id="radioQR" value="qrcode" v-model="codeType">
                                    <label class="form-check-label fw-medium cursor-pointer" for="radioQR">{{ __('QR Code') }}</label>
                                </div>
                                <div class="form-check form-check-inline mb-0">
                                    <input class="form-check-input" type="radio" name="codeTypeOptions" id="radioBarcode" value="barcode" v-model="codeType">
                                    <label class="form-check-label fw-medium cursor-pointer" for="radioBarcode">{{ __('Barcode') }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column border-start ps-4">
                            <span class="fw-bold mb-2" style="color: #0073bc;"><i class="feather feather-maximize me-2"></i>{{ __('Ukuran Cetak:') }}</span>
                            <div class="d-flex align-items-center">
                                <div class="form-check form-check-inline mb-0">
                                    <input class="form-check-input" type="radio" name="sizeOptions" id="sizeSmall" value="small" v-model="labelSize">
                                    <label class="form-check-label fw-medium cursor-pointer" for="sizeSmall">{{ __('Kecil') }}</label>
                                </div>
                                <div class="form-check form-check-inline mb-0">
                                    <input class="form-check-input" type="radio" name="sizeOptions" id="sizeMedium" value="medium" v-model="labelSize">
                                    <label class="form-check-label fw-medium cursor-pointer" for="sizeMedium">{{ __('Sedang') }}</label>
                                </div>
                                <div class="form-check form-check-inline mb-0">
                                    <input class="form-check-input" type="radio" name="sizeOptions" id="sizeLarge" value="large" v-model="labelSize">
                                    <label class="form-check-label fw-medium cursor-pointer" for="sizeLarge">{{ __('Besar') }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column border-start ps-4 flex-grow-1">
                            <span class="fw-bold mb-2" style="color: #0073bc;"><i class="feather feather-type me-2"></i>{{ __('Nama Instansi:') }}</span>
                            <input type="text" v-model="customCompanyName" class="form-control form-control-sm border shadow-sm fw-bold w-100" style="color: #0073bc; max-width: 250px;" placeholder="AIWHAT.IN">
                        </div>
                    </div>
                </div>

            <div class="print-container">
                <div class="label-grid" :class="{ 'grid-cols-4': labelSize === 'small', 'grid-cols-3': labelSize === 'medium', 'grid-cols-2': labelSize === 'large' }">
                    <div v-for="(asset, index) in assets" :key="asset.id" class="asset-label border border-2 border-dark rounded p-2 text-center d-flex flex-column align-items-center justify-content-center" :style="{ width: labelSizePx, height: labelSizePx }">
                        <div class="fw-bolder mb-1 text-truncate w-100" :style="{ fontSize: fontSizes.title, letterSpacing: '1px', lineHeight: '1' }">{{ displayCompanyName }}</div>
                        <hr class="w-100 my-1 border-dark border-2">
                        
                        <div class="mt-1 code-wrapper d-flex align-items-center justify-content-center" style="width: 100%; overflow: hidden;">
                            <qrcode-vue v-if="codeType === 'qrcode'" :value="getQrUrl(asset.id)" :size="qrSize" level="H" />
                            <svg v-else :ref="el => { if (el) barcodeRefs[index] = el }" style="max-width: 100%; height: auto; display: block;"></svg>
                        </div>
                        
                        <div class="fw-bold mt-1" :style="{ fontSize: fontSizes.code, lineHeight: '1' }">{{ asset.asset_code }}</div>
                        <div class="text-truncate w-100 mt-1" :style="{ fontSize: fontSizes.name, maxWidth: '95%' }">
                            {{ asset.name }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style>
/* Reset body styles for print */
body {
    background-color: #f8f9fa;
    margin: 0;
    padding: 0;
}

.print-container {
    padding: 20px;
    max-width: 800px;
    margin: 0 auto;
    background: white;
}

.label-grid {
    display: grid;
    gap: 15px;
    justify-content: center;
}

.grid-cols-2 { grid-template-columns: repeat(2, max-content); }
.grid-cols-3 { grid-template-columns: repeat(3, max-content); }
.grid-cols-4 { grid-template-columns: repeat(4, max-content); }

.asset-label {
    page-break-inside: avoid;
    background: white;
}

@media print {
    @page { margin: 1cm; }
    body { background-color: white; }
    
    /* Hide layout elements during print */
    body * {
        visibility: hidden;
    }
    .print-container, .print-container * {
        visibility: visible;
    }
    .print-container {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        padding: 0;
        max-width: none;
    }
    
    .no-print { display: none !important; }
    
    .label-grid {
        gap: 10px;
    }
    .asset-label {
        border-color: #000 !important;
    }
}
</style>
