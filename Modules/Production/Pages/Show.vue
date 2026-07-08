<script>
import { Head, Link, useForm } from '@inertiajs/vue3';
import moment from 'moment';

export default {
    components: { Head, Link },
    props: {
        batch: Object,
        errors: Object
    },
    setup(props) {
        const form = useForm({
            status: props.batch.status,
            completed_quantity: props.batch.target_quantity, // default suggestion
            defective_quantity: 0
        });

        return { form };
    },
    methods: {
        formatDate(date) {
            return date ? moment(date).format('DD MMM YYYY') : '-';
        },
        updateStatus(newStatus) {
            this.form.status = newStatus;
            
            if (newStatus !== 'completed') {
                this.submitStatus();
            }
        },
        submitStatus() {
            this.form.post(`/production/${this.batch.id}/status`, {
                preserveScroll: true
            });
        },
        statusBadgeClass(status) {
            const map = {
                'draft': 'bg-secondary text-white',
                'in_progress': 'bg-warning text-dark',
                'completed': 'bg-success text-white',
                'failed': 'bg-danger text-white'
            };
            return map[status] || 'bg-secondary text-white';
        },
        statusLabel(status) {
            const map = {
                'draft': this.__('Draft'),
                'in_progress': this.__('Sedang Diproses'),
                'completed': this.__('Selesai'),
                'failed': this.__('Gagal')
            };
            return map[status] || status;
        }
    }
};
</script>

<template>
    <Head :title="__('Detail Batch') + ' #' + batch.batch_number" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title fw-bolder">
                            {{ __('Detail Work Order') }} <span class="text-primary">#{{ batch.batch_number }}</span>
                        </h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><Link href="/production">{{ __('Production') }}</Link></li>
                            <li class="breadcrumb-item active">{{ batch.batch_number }}</li>
                        </ul>
                    </div>
                    <div class="col-auto float-end ms-auto">
                        <Link href="/production" class="btn btn-outline-secondary rounded-pill shadow-sm">
                            <i class="feather feather-arrow-left me-2"></i>{{ __('Kembali') }}
                        </Link>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Info Section -->
                <div class="col-xl-8">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                                <h5 class="fw-bold mb-0 text-dark"><i class="feather feather-info text-primary me-2"></i>{{ __('Informasi Produksi') }}</h5>
                                <span class="badge rounded-pill px-3 py-2 fs-6 shadow-sm" :class="statusBadgeClass(batch.status)">
                                    {{ statusLabel(batch.status) }}
                                </span>
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3 border-start border-4 border-primary">
                                        <p class="text-muted small fw-semibold mb-1">{{ __('Produk Jadi (Target)') }}</p>
                                        <h6 class="fw-bold mb-0 text-dark">{{ batch.bom?.product?.name }}</h6>
                                        <p class="text-muted small mb-0 mt-1">{{ __('Resep:') }} {{ batch.bom?.name }}</p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="p-3 border rounded-3 text-center h-100">
                                        <p class="text-muted small fw-semibold mb-1">{{ __('Target Qty') }}</p>
                                        <h5 class="fw-bolder text-primary mb-0">{{ batch.target_quantity }}</h5>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="p-3 border rounded-3 text-center h-100">
                                        <p class="text-muted small fw-semibold mb-1">{{ __('Tgl Mulai') }}</p>
                                        <h6 class="fw-bold text-dark mb-0 mt-2">{{ formatDate(batch.start_date) }}</h6>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4" v-if="batch.notes">
                                <h6 class="fw-semibold text-dark mb-2">{{ __('Catatan:') }}</h6>
                                <p class="text-muted bg-light p-3 rounded-3">{{ batch.notes }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Bill of Materials Used -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3 text-dark"><i class="feather feather-list text-warning me-2"></i>{{ __('Bahan Baku Dibutuhkan (Berdasarkan Target)') }}</h5>
                            
                            <div class="table-responsive">
                                <table class="table table-bordered mb-0 rounded overflow-hidden">
                                    <thead class="table-light">
                                        <tr>
                                            <th>{{ __('Item Bahan Baku') }}</th>
                                            <th class="text-end">{{ __('Kebutuhan per Unit') }}</th>
                                            <th class="text-end text-primary fw-bold">{{ __('Total Kebutuhan') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="item in batch.bom?.items" :key="item.id">
                                            <td>{{ item.material?.name || __('Material Dihapus') }}</td>
                                            <td class="text-end">{{ item.quantity }}</td>
                                            <td class="text-end fw-bold text-primary">{{ (item.quantity * batch.target_quantity).toFixed(2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <small class="text-muted mt-2 d-block">* {{ __('Stok bahan baku ini akan dipotong secara otomatis setelah status menjadi Selesai.') }}</small>
                        </div>
                    </div>
                </div>

                <!-- Action Section -->
                <div class="col-xl-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: linear-gradient(to bottom, #ffffff, #fafafa);">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4 text-dark border-bottom pb-3"><i class="feather feather-activity text-success me-2"></i>{{ __('Proses Manufaktur') }}</h5>
                            
                            <div v-if="batch.status === 'draft'">
                                <p class="text-muted">{{ __('Mulai jalankan mesin dan proses produksi untuk work order ini.') }}</p>
                                <button @click="updateStatus('in_progress')" class="btn btn-warning w-100 rounded-pill py-3 fw-bold shadow-sm gradient-btn text-white">
                                    <i class="feather feather-play me-2"></i> {{ __('Mulai Diproses') }}
                                </button>
                                <button @click="updateStatus('failed')" class="btn btn-outline-danger w-100 rounded-pill py-2 mt-3 fw-bold">
                                    <i class="feather feather-x me-2"></i> {{ __('Batalkan / Gagal') }}
                                </button>
                            </div>

                            <div v-else-if="batch.status === 'in_progress'">
                                <div class="alert border-warning bg-warning bg-opacity-10 rounded-3 mb-4">
                                    <div class="d-flex">
                                        <i class="feather feather-loader text-warning me-2 mt-1 spinner"></i>
                                        <div>
                                            <h6 class="fw-bold text-warning mb-1">{{ __('Sedang Dikerjakan') }}</h6>
                                            <p class="small mb-0 text-dark">{{ __('Pabrik sedang memproduksi batch ini. Masukkan hasil saat selesai.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <form @submit.prevent="submitStatus">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-success">{{ __('Kuantitas Berhasil (Selesai)') }}</label>
                                        <div class="input-group">
                                            <input type="number" v-model="form.completed_quantity" class="form-control form-control-lg border-success border-end-0 bg-success bg-opacity-10" min="0" step="0.01" required>
                                            <span class="input-group-text bg-success text-white border-success"><i class="feather feather-check"></i></span>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label class="form-label fw-bold text-danger">{{ __('Kuantitas Cacat / Gagal') }}</label>
                                        <div class="input-group">
                                            <input type="number" v-model="form.defective_quantity" class="form-control border-danger border-end-0 bg-danger bg-opacity-10" min="0" step="0.01" required>
                                            <span class="input-group-text bg-danger text-white border-danger"><i class="feather feather-alert-triangle"></i></span>
                                        </div>
                                        <small class="text-danger mt-1 d-block">{{ __('Barang cacat akan dicatat di gudang sebagai kerugian.') }}</small>
                                    </div>

                                    <button type="button" @click="updateStatus('completed')" class="btn btn-success w-100 rounded-pill py-3 fw-bold shadow">
                                        <i class="feather feather-save me-2"></i> {{ __('Selesaikan Produksi') }}
                                    </button>
                                </form>
                            </div>

                            <div v-else-if="batch.status === 'completed'">
                                <div class="text-center py-4">
                                    <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle mb-3" style="width: 80px; height: 80px;">
                                        <i class="feather feather-check fs-1"></i>
                                    </div>
                                    <h4 class="fw-bold text-success">{{ __('Produksi Rampung') }}</h4>
                                    <p class="text-muted mb-4">{{ __('Stok barang jadi dan mutasi bahan baku telah disinkronisasi dengan Gudang.') }}</p>
                                    
                                    <div class="d-flex justify-content-around border-top pt-4">
                                        <div>
                                            <p class="text-muted small mb-0">{{ __('Berhasil') }}</p>
                                            <h4 class="fw-bold text-success mb-0">{{ batch.completed_quantity }}</h4>
                                        </div>
                                        <div class="border-start"></div>
                                        <div>
                                            <p class="text-muted small mb-0">{{ __('Cacat') }}</p>
                                            <h4 class="fw-bold text-danger mb-0">{{ batch.defective_quantity }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                             <div v-else-if="batch.status === 'failed'">
                                <div class="text-center py-4">
                                    <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle mb-3" style="width: 80px; height: 80px;">
                                        <i class="feather feather-x fs-1"></i>
                                    </div>
                                    <h4 class="fw-bold text-danger">{{ __('Dibatalkan / Gagal') }}</h4>
                                    <p class="text-muted mb-0">{{ __('Proses produksi ini tidak dilanjutkan dan dibatalkan sebelum selesai.') }}</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.gradient-btn {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    border: none;
    transition: all 0.3s ease;
}
.gradient-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 15px -3px rgba(245, 158, 11, 0.4);
}
@keyframes spin {
    100% {
        transform: rotate(360deg);
    }
}
.spinner {
    animation: spin 2s linear infinite;
}
.form-control:focus {
    box-shadow: none;
}
</style>
