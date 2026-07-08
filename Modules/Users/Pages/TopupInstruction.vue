<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div class="page-wrapper">
        <div class="content container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">Instruksi Pembayaran</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active">Topup</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body text-center">
                            <h4 class="card-title mb-4">Scan QRIS di Bawah Ini</h4>
                            
                            <!-- QRIS Image -->
                            <div class="mb-4">
                            <img :src="'/images/qris_sony_crm.png'" alt="QRIS Payment" class="img-fluid rounded shadow-sm border p-2" style="max-width: 300px;">
                            </div>

                            <div class="alert alert-info mb-4 text-start">
                                <h5 class="alert-heading text-center fw-bold mb-3">INSTRUKSI</h5>
                                <p class="mb-0">Mohon lakukan pembayaran sesuai nominal total di bawah ini agar verifikasi dapat diproses secara otomatis oleh sistem.</p>
                            </div>

                            <div class="mb-4">
                                <p class="text-muted mb-1">Total yang Harus Dibayar:</p>
                                <h2 class="text-primary fw-bold display-4">Rp {{ formatCurrency(topup.total_transfer) }}</h2>
                                <small class="text-muted">Nominal sudah termasuk biaya layanan Xendit: <strong>Rp {{ formatCurrency(topup.unique_code) }}</strong></small>
                            </div>

                            <hr>

                            <p class="mb-3">Sudah melakukan transfer? Silakan konfirmasi ke Admin.</p>

                            <div class="d-grid gap-2">
                                <a :href="whatsappLink" target="_blank" class="btn btn-success btn-lg">
                                    <i class="fab fa-whatsapp me-2"></i> Konfirmasi ke WhatsApp
                                </a>
                                <Link href="/topup" class="btn btn-outline-secondary">
                                    Kembali
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { Link } from "@inertiajs/vue3";

export default {
    components: {
        Link
    },
    props: {
        topup: Object
    },
    methods: {
        formatCurrency(value) {
            return new Intl.NumberFormat('id-ID').format(value);
        }
    },
    computed: {
        whatsappLink() {
            const phone = "628112663637"; // Ganti dengan nomor Admin yang sesuai
            const text = `Halo Admin, saya sudah melakukan transfer sebesar Rp ${this.formatCurrency(this.topup.total_transfer)} untuk Topup Saldo AI.\n\nID Request: #${this.topup.id}\nEmail: ${this.$page.props.auth.email}`;
            return `https://wa.me/${phone}?text=${encodeURIComponent(text)}`;
        }
    }
};
</script>
