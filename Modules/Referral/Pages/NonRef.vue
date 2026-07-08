<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper">
        <div class="content container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <div class="card border-0 shadow-lg rounded-4 overflow-hidden mt-0 mt-md-4">
                        <div class="card-body p-3 p-md-5">
                            <div class="mb-3 mb-md-4">
                                <div class="bg-light d-inline-block p-3 p-md-4 rounded-circle mb-3 mb-md-4">
                                    <i class="fas fa-gift text-warning fa-4x animate-bounce"></i>
                                </div>
                                <h2 class="fw-bold text-dark fs-3 fs-md-2">Ups! Akun Referral Kamu Belum Aktif</h2>
                                <p class="text-muted fs-6 fs-md-5 mb-3 mb-md-5">Aktifkan fitur Referral untuk mulai mendapatkan passive income dengan mengajak teman menggunakan AiWhat.</p>
                            </div>

                            <div class="row g-3 g-md-4 text-start">
                                <div class="col-md-6">
                                    <div class="p-3 p-md-4 border rounded-4 h-100 bg-light-subtle">
                                        <div class="d-flex align-items-center mb-2 mb-md-3">
                                            <div class="bg-primary text-white rounded-circle p-2 me-3">
                                                <i class="fas fa-coins fa-lg"></i>
                                            </div>
                                            <h5 class="fw-bold mb-0 fs-6 fs-md-5">Komisi Menarik</h5>
                                        </div>
                                        <p class="small text-secondary mb-0">Dapatkan komisi dari setiap pembayaran langganan yang dilakukan oleh orang yang kamu referensikan.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 p-md-4 border rounded-4 h-100 bg-light-subtle">
                                        <div class="d-flex align-items-center mb-2 mb-md-3">
                                            <div class="bg-success text-white rounded-circle p-2 me-3">
                                                <i class="fas fa-bolt fa-lg"></i>
                                            </div>
                                            <h5 class="fw-bold mb-0 fs-6 fs-md-5">Aktivasi Instan</h5>
                                        </div>
                                        <p class="small text-secondary mb-0">Fitur referral otomatis aktif jika kamu berlangganan paket <strong>PRO 12 Bulan</strong> secara langsung.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 mt-md-5">
                                <h5 class="fw-bold text-primary mb-3">Cara Mengaktifkan Sekarang:</h5>
                                <div class="d-flex justify-content-center gap-2 gap-md-3 flex-column flex-md-row">
                                    <a href="/dashboard" class="btn btn-primary btn-lg px-4 rounded-pill">
                                        <i class="fas fa-shopping-cart me-2"></i>Upgrade ke 12 Bulan
                                    </a>
                                    <a href="https://wa.me/6281228060666?text=Hallo%20*Mas%20Sony*%0ASaya%20ingin%20tau%20tentang%20Referal%20di%20Aplikasi%20AiWhat" target="_blank" class="btn btn-outline-success btn-lg px-4 rounded-pill">
                                        <i class="fab fa-whatsapp me-2"></i>Hubungi Admin
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-soft-primary border-0 py-3">
                            <p class="small text-primary mb-0">
                                <i class="fas fa-info-circle me-1"></i>Bergabunglah dengan ratusan mitra lainnya dan raih penghasilan tambahan setiap bulan!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script setup>
import { ref, onMounted, computed, watch } from "vue";
import { Inertia } from "@inertiajs/inertia";
import { Link, useForm } from "@inertiajs/vue3";
import { Button } from "bootstrap";
import Swal from "sweetalert2";
import axios from "axios";

const isLoading = ref(false);

onMounted(() => {
    Inertia.on("start", () => {
        isLoading.value = true;
    });
    Inertia.on("finish", () => {
        isLoading.value = false;
    });
});


</script>
<style>
.spinner {
    border: 8px solid #eaeaea;

    border-top: 8px solid #0564a3;

    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
}

th.ant-table-cell {
    text-align: center !important;
}

.ant-select-selector {
    padding: 0px 10px !important;
}

@media (max-width: 767.98px) {
    .content {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    .col-lg-8 {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    .card {
        border-radius: 0 !important;
        margin-top: 0 !important;
        border: none !important;
        box-shadow: none !important;
    }
}
</style>