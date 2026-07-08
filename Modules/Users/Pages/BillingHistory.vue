<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div class="page-wrapper">
        <div class="content container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">Riwayat Transaksi & Penggunaan</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active">Billing</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body p-0">
                            <!-- Custom Tabs -->
                            <ul class="nav nav-tabs nav-tabs-solid nav-justified mb-0">
                                <li class="nav-item">
                                    <a class="nav-link" :class="{ 'active': activeTab === 'topup' }" href="#" @click.prevent="activeTab = 'topup'">
                                        <i class="fas fa-file-invoice-dollar me-2"></i>Riwayat Topup
                                    </a>
                                </li>
                                 <li class="nav-item">
                                    <a class="nav-link" :class="{ 'active': activeTab === 'usage' }" href="#" @click.prevent="activeTab = 'usage'">
                                        <i class="fas fa-robot me-2"></i>Penggunaan System
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" :class="{ 'active': activeTab === 'feature' }" href="#" @click.prevent="activeTab = 'feature'">
                                        <i class="fas fa-layer-group me-2"></i>Fitur Tambahan
                                    </a>
                                </li>
                            </ul>

                            <div class="p-4">
                                <!-- Topup History Tab -->
                                <div v-if="activeTab === 'topup'" class="tab-pane fade show active">
                                    <div class="alert alert-info border-0 bg-soft-info mb-4" style="border-radius: 12px;">
                                        <div class="d-flex border-info">
                                            <i class="fas fa-info-circle mt-1 me-3 text-info"></i>
                                            <div>
                                                <h6 class="fw-bold mb-1 text-info">Tentang Riwayat Topup</h6>
                                                <p class="small mb-0 text-muted">Halaman ini mencatat semua transaksi pengisian saldo System Anda. Jika status masih <strong>PENDING</strong> setelah membayar, klik tombol <strong>CEK STATUS</strong> untuk sinkronasi manual.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Tanggal</th>
                                                    <th>ID Transaksi</th>
                                                    <th>Nominal</th>
                                                    <th>Status</th>
                                                    <th class="text-end">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="item in topup_history" :key="item.id">
                                                    <td class="small">{{ formatDate(item.created_at) }}</td>
                                                    <td class="small font-monospace text-muted">{{ item.external_id || '-' }}</td>
                                                    <td class="fw-medium">Rp {{ formatCurrency(item.amount) }}</td>
                                                    <td>
                                                        <span class="badge" :class="statusBadge(item.status)">
                                                            {{ item.status.toUpperCase() }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <button 
                                                            v-if="item.status === 'pending' && item.external_id"
                                                            class="btn btn-sm btn-outline-primary"
                                                            @click="checkStatus(item.external_id)"
                                                            :disabled="isLoading"
                                                        >
                                                            <i class="fas fa-sync-alt me-1" :class="{'fa-spin': isLoading}"></i> Cek Status
                                                        </button>
                                                    </td>
                                                </tr>
                                                <tr v-if="topup_history.length === 0">
                                                    <td colspan="5" class="text-center py-5 text-muted">Belum ada riwayat topup.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- AI Usage Tab -->
                                <div v-if="activeTab === 'usage'" class="tab-pane fade show active">
                                    <div class="alert alert-primary border-0 bg-soft-primary mb-4" style="border-radius: 12px;">
                                        <div class="d-flex">
                                            <i class="fas fa-robot mt-1 me-3 text-primary"></i>
                                            <div>
                                                <h6 class="fw-bold mb-1 text-primary">Tentang Penggunaan System</h6>
                                                <p class="small mb-0 text-muted">Berikut adalah rincian konsumsi saldo untuk setiap interaksi chat. Saldo dipotong secara <strong>Real-Time</strong> berdasarkan total token (Input + Output) yang diproses oleh sistem.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Waktu</th>
                                                    <th>Sistem</th>
                                                    <th>Input (Token)</th>
                                                    <th>Output (Token)</th>
                                                    <th>Penyusutan Saldo</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="log in usage_logs" :key="log.id">
                                                    <td class="small">{{ formatDate(log.created_at) }}</td>
                                                    <td>
                                                        <span class="badge bg-soft-primary text-primary border border-primary-light">
                                                            {{ log.model.includes('gemini') ? 'Standard Core' : 'Turbo Engine' }}
                                                        </span>
                                                    </td>
                                                    <td class="small">{{ formatNumber(log.input_tokens) }}</td>
                                                    <td class="small">{{ formatNumber(log.output_tokens) }}</td>
                                                    <td class="fw-bold text-danger">
                                                        -Rp {{ formatCurrency(log.cost) }}
                                                    </td>
                                                </tr>
                                                <tr v-if="usage_logs.length === 0">
                                                    <td colspan="5" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="fas fa-robot mb-2 fa-2x opacity-25"></i>
                                                            <p>Belum ada riwayat penggunaan System.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                
                                <!-- Feature Transactions Tab -->
                                <div v-if="activeTab === 'feature'" class="tab-pane fade show active">
                                    <div class="alert alert-warning border-0 mb-4" style="border-radius: 12px; background-color: rgba(245, 158, 11, 0.1);">
                                        <div class="d-flex">
                                            <i class="fas fa-layer-group mt-1 me-3" style="color: #f59e0b;"></i>
                                            <div>
                                                <h6 class="fw-bold mb-1" style="color: #d97706;">Riwayat Transaksi Fitur Tambahan & AI Keuangan</h6>
                                                <p class="small mb-0 text-muted">Berikut adalah rincian pemotongan saldo untuk penggunaan fungsi cerdas spesifik seperti AI Pemindai Struk, AI Penasihat Keuangan, maupun pencarian Data Jelajah.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Waktu</th>
                                                    <th>Fitur</th>
                                                    <th>Keterangan</th>
                                                    <th>Penyusutan Saldo</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="trx in feature_transactions" :key="trx.id">
                                                    <td class="small">{{ formatDate(trx.created_at) }}</td>
                                                    <td>
                                                        <span class="badge" style="background-color: rgba(245, 158, 11, 0.1); color: #d97706; border: 1px solid rgba(245, 158, 11, 0.2);">
                                                            {{ trx.feature }}
                                                        </span>
                                                    </td>
                                                    <td class="small text-muted" style="max-width: 300px; white-space: normal;">{{ trx.description }}</td>
                                                    <td class="fw-bold text-danger">
                                                        -Rp {{ formatCurrency(trx.cost) }}
                                                    </td>
                                                </tr>
                                                <tr v-if="feature_transactions.length === 0">
                                                    <td colspan="4" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="fas fa-layer-group mb-2 fa-2x opacity-25"></i>
                                                            <p>Belum ada riwayat transaksi fitur tambahan.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Billing Guide & Estimation Section -->
            <div class="row mt-5 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0 text-primary">
                                <i class="fas fa-info-circle me-2"></i> Panduan Saldo & Estimasi Penggunaan
                            </h5>
                            <p class="text-muted small mt-1">Informasi transparan mengenai pemotongan saldo System Anda</p>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="row g-4">
                                <!-- Guide 1: Token Concept -->
                                <div class="col-md-4">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(59, 130, 246, 0.05); border: 1px dashed rgba(59, 130, 246, 0.2);">
                                        <h6 class="fw-bold mb-2">Apa itu Token?</h6>
                                        <p class="small text-muted mb-0">
                                            AI bekerja menggunakan "Token" (satuan kata/karakter). 1.000 token setara dengan kurang lebih 750 kata. Saldo Anda dipotong berdasarkan jumlah token yang dikirim (Input) dan yang dijawab oleh AI (Output).
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 2: Cost Estimation -->
                                <div class="col-md-4">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(16, 185, 129, 0.05); border: 1px dashed rgba(16, 185, 129, 0.2);">
                                        <h6 class="fw-bold mb-2">Estimasi Biaya</h6>
                                        <div class="small text-muted">
                                            <div class="d-flex justify-content-between mb-1">
                                                <span>Standard Core:</span>
                                                <span class="fw-bold text-dark">±Rp 8 - 12 / 1k Token</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span>Turbo Engine:</span>
                                                <span class="fw-bold text-dark">±Rp 4 - 6 / 1k Token</span>
                                            </div>
                                            <hr class="my-2 opacity-25">
                                            <p class="mb-0 x-small fst-italic">* Biaya sangat bergantung pada panjang instruksi dan data source Anda.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Guide 3: Tips for Saving -->
                                <div class="col-md-4">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(245, 158, 11, 0.05); border: 1px dashed rgba(245, 158, 11, 0.2);">
                                        <h6 class="fw-bold mb-2">Tips Hemat Saldo</h6>
                                        <ul class="small text-muted ps-3 mb-0">
                                            <li>Gunakan <strong>Turbo Engine</strong> untuk tugas chat harian yang ringan.</li>
                                            <li>Pastikan instruksi AI (Prompt) padat dan tidak bertele-tele.</li>
                                            <li>Gunakan file data source yang rapi untuk efisiensi input.</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
import Swal from 'sweetalert2';

export default {
    props: {
        topup_history: Array,
        usage_logs: Array,
        feature_transactions: Array,
        initialTab: {
            type: String,
            default: 'topup'
        }
    },
    data() {
        return {
            activeTab: this.initialTab,
            isLoading: false
        };
    },
    methods: {
        formatDate(dateString) {
            const date = new Date(dateString);
            return new Intl.DateTimeFormat('id-ID', {
                dateStyle: 'medium',
                timeStyle: 'medium'
            }).format(date);
        },
        formatCurrency(value) {
            return new Intl.NumberFormat('id-ID').format(value);
        },
        formatNumber(value) {
            return new Intl.NumberFormat('id-ID').format(value);
        },
        statusBadge(status) {
            switch (status) {
                case 'success': return 'bg-success-light text-success';
                case 'pending': return 'bg-warning-light text-warning';
                case 'failed': return 'bg-danger-light text-danger';
                default: return 'bg-secondary-light text-secondary';
            }
        },
        async checkStatus(orderId) {
            this.isLoading = true;
            try {
                const response = await axios.get(route('topup.check.status', { orderId }));
                
                if (response.data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.data.message,
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'info',
                        title: 'Info',
                        text: response.data.message,
                    });
                }
            } catch (error) {
                console.error("Check Status Error:", error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error.response?.data?.error || 'Gagal mengecek status.',
                });
            } finally {
                this.isLoading = false;
            }
        }
    }
}
</script>

<style scoped>
.nav-tabs-solid {
    background-color: #f8fafc;
    border-bottom: 0;
}
.nav-tabs-solid .nav-link {
    border: 0;
    color: #64748b;
    font-weight: 500;
    padding: 1rem;
    border-bottom: 2px solid transparent;
}
.nav-tabs-solid .nav-link.active {
    background-color: #fff;
    color: #3b82f6;
    border-bottom: 2px solid #3b82f6;
}
.bg-soft-primary {
    background-color: rgba(59, 130, 246, 0.1);
}
.border-primary-light {
    border-color: rgba(59, 130, 246, 0.2) !important;
}
</style>
