<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div class="page-wrapper">
        <div class="content container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">Riwayat Pemakaian AI</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                            <li class="breadcrumb-item active">Usage AI</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-md-11">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <h5 class="card-title mb-0 fw-bold"><i class="fas fa-robot me-2 text-primary"></i>Detail Penggunaan AI</h5>
                                <div class="text-muted small">Menampilkan 50 transaksi terakhir</div>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Waktu</th>
                                            <th>Model AI</th>
                                            <th>Input (Token)</th>
                                            <th>Output (Token)</th>
                                            <th>Total Biaya</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="log in logs" :key="log.id">
                                            <td class="small">{{ formatDate(log.created_at) }}</td>
                                            <td>
                                                <span class="badge bg-soft-primary text-primary border border-primary-light">
                                                    {{ log.model }}
                                                </span>
                                            </td>
                                            <td class="small">{{ formatNumber(log.input_tokens) }}</td>
                                            <td class="small">{{ formatNumber(log.output_tokens) }}</td>
                                            <td class="fw-bold text-danger">
                                                -Rp {{ formatCurrency(log.cost) }}
                                            </td>
                                        </tr>
                                        <tr v-if="logs.length === 0">
                                            <td colspan="5" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="fas fa-info-circle mb-2 fa-2x"></i>
                                                    <p>Belum ada riwayat penggunaan AI.</p>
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

            <!-- Guide Section -->
            <div class="row mt-4 mb-5 justify-content-center">
                <div class="col-md-11">
                    <div class="card bg-white shadow-sm border-0 rounded-4">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4">
                            <h5 class="card-title text-primary fw-bold mb-0">
                                <i class="fas fa-microchip me-2"></i>Memahami Biaya AI
                            </h5>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <p class="text-muted mb-4 small">Setiap interaksi dengan AI membutuhkan daya komputasi yang dihitung berdasarkan jumlah karakter (Token).</p>
                            
                            <div class="row g-3">
                                <!-- 1. Input Token -->
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-info">
                                            <i class="fas fa-arrow-alt-circle-right fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1 small">Input Token</h6>
                                            <p class="small text-secondary mb-0" style="font-size: 11px;">Ini adalah jumlah teks yang dikirimkan ke AI, termasuk <strong>Pesan Pelanggan</strong>, <strong>Prompt/Instruksi</strong>, dan <strong>Data Source</strong> yang Kamu gunakan.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Output Token -->
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-success">
                                            <i class="fas fa-arrow-alt-circle-left fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1 small">Output Token</h6>
                                            <p class="small text-secondary mb-0" style="font-size: 11px;">Ini adalah panjang teks balasan yang dihasilkan oleh AI. Semakin panjang jawaban AI, semakin banyak token yang digunakan.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-success mt-4 mb-0 border-0 bg-soft-success rounded-3">
                                <div class="d-flex">
                                    <i class="fas fa-lightbulb mt-1 me-3 text-success"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1 small text-success-emphasis">Tips Hemat Saldo</h6>
                                        <p class="small mb-0 text-success-emphasis" style="font-size: 11px;">Gunakan instruksi yang padat dan jelas. Hindari memasukkan data source yang terlalu panjang dan tidak relevan untuk menghemat <strong>Input Token</strong> setiap kali AI merespon.</p>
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
export default {
    props: {
        logs: Array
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
            return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0 }).format(value);
        },
        formatNumber(value) {
            return new Intl.NumberFormat('id-ID').format(value);
        }
    }
}
</script>

<style scoped>
.bg-soft-primary {
    background-color: rgba(59, 130, 246, 0.1);
}
.border-primary-light {
    border-color: rgba(59, 130, 246, 0.2) !important;
}
</style>
