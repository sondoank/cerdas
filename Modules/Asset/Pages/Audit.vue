<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import PortalLayout from '@/Layouts/PortalLayout.vue';
import Swal from 'sweetalert2';
import axios from 'axios';
import { Html5QrcodeScanner } from 'html5-qrcode';

const scannerResult = ref('');
const scannerError = ref('');
const isScanning = ref(true);
let html5QrcodeScanner = null;

const __ = (key) => usePage().props.translations ? usePage().props.translations[key] || key : key;

onMounted(() => {
    startScanner();
});

onUnmounted(() => {
    if (html5QrcodeScanner) {
        html5QrcodeScanner.clear().catch(error => {
            console.error("Failed to clear html5QrcodeScanner. ", error);
        });
    }
});

const startScanner = () => {
    isScanning.value = true;
    html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        { fps: 10, qrbox: {width: 250, height: 250} },
        /* verbose= */ false
    );
    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
};

const onScanSuccess = (decodedText, decodedResult) => {
    // Handle on success condition with the decoded text or result.
    if (!isScanning.value) return; // Prevent multiple scans
    
    isScanning.value = false;
    scannerResult.value = decodedText;
    html5QrcodeScanner.pause(true); // Pause the scanner

    Swal.fire({
        title: __('Aset Ditemukan!'),
        text: __('Kode Aset:') + ` ${decodedText}. ` + __('Apakah aset ini ada di lokasi dan kondisinya sesuai?'),
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: __('Ya, Ada (Audit)'),
        cancelButtonText: __('Tidak / Hilang'),
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#ef4444',
    }).then((result) => {
        if (result.isConfirmed) {
            submitAudit(decodedText, 'Ada');
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            submitAudit(decodedText, 'Hilang');
        } else {
            // Cancelled or clicked outside
            html5QrcodeScanner.resume();
            isScanning.value = true;
        }
    });
};

const onScanFailure = (error) => {
    // handle scan failure, usually better to ignore and keep scanning.
    // console.warn(`Code scan error = ${error}`);
};

const submitAudit = async (assetCode, status) => {
    try {
        const response = await axios.post(route('asset.audit.submit'), {
            asset_code: assetCode,
            status: status
        });

        if (response.data.success) {
            Swal.fire({
                title: __('Audit Berhasil!'),
                text: response.data.message, // This should be translated from backend
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        }
    } catch (error) {
        Swal.fire({
            title: __('Gagal!'),
            text: error.response?.data?.message || __('Terjadi kesalahan saat memproses audit.'),
            icon: 'error'
        });
    } finally {
        // Resume scanning
        setTimeout(() => {
            html5QrcodeScanner.resume();
            isScanning.value = true;
            scannerResult.value = '';
        }, 2000);
    }
};

</script>

<template>
    <Head :title="__('Audit Aset (Scanner)')" />

    <PortalLayout>
        <div class="container-fluid">
            <!-- Header -->
            <div class="row mb-4 align-items-center">
                <div class="col-md-6 d-flex align-items-center">
                    <Link :href="route('asset.index')" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                        <i class="feather feather-arrow-left"></i>
                    </Link>
                    <div>
                        <h4 class="mb-1 fw-bold text-dark">{{ __('Stock Opname Aset') }}</h4>
                        <p class="text-muted small mb-0">{{ __('Pindai QR Code untuk memperbarui status fisik aset di lapangan.') }}</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                        <div class="card-header bg-dark text-white p-3 text-center border-0">
                            <h6 class="mb-0 fw-bold"><i class="feather feather-camera me-2"></i> {{ __('Kamera Pemindai') }}</h6>
                        </div>
                        <div class="card-body p-0">
                            <div id="reader" width="600px"></div>
                        </div>
                        <div class="card-footer bg-light p-3 text-center border-0">
                            <p v-if="isScanning" class="mb-0 text-primary fw-medium">
                                <span class="spinner-grow spinner-grow-sm me-2" role="status" aria-hidden="true"></span>
                                {{ __('Sedang mencari QR Code...') }}
                            </p>
                            <p v-else class="mb-0 text-success fw-bold">
                                <i class="feather feather-check-circle me-1"></i> {{ __('Aset dipindai:') }} {{ scannerResult }}
                            </p>
                        </div>
                    </div>

                    <div class="alert alert-info border-0 shadow-sm rounded-3">
                        <h6 class="fw-bold"><i class="feather feather-info me-2"></i> {{ __('Petunjuk:') }}</h6>
                        <ol class="small mb-0 ps-3">
                            <li>{{ __('Izinkan akses kamera pada browser Anda.') }}</li>
                            <li>{{ __('Arahkan kamera ke QR Code yang tertempel di fisik aset.') }}</li>
                            <li>{{ __('Sistem akan mendeteksi otomatis dan meminta konfirmasi.') }}</li>
                            <li>{{ __('Konfirmasi apakah aset masih berwujud fisik ("Ada") atau "Hilang".') }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>

<style>
/* Override html5-qrcode default styling to look better */
#reader {
    border: none !important;
}
#reader video {
    object-fit: cover;
    border-radius: 0 0 1rem 1rem;
}
#reader__dashboard_section_csr span {
    color: #333 !important;
}
#reader__dashboard_section_csr button {
    background: #0d6efd !important;
    color: white !important;
    border: none;
    padding: 6px 12px;
    border-radius: 4px;
    margin-top: 10px;
}
</style>
