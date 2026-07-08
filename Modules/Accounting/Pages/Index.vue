<script>
import { Head, Link } from '@inertiajs/vue3';
export default {
    components: { Head, Link },
    methods: {
        showFeatureModal() {
            this.$swal({
                title: this.__('Buat Jurnal Baru'),
                text: this.__('Fitur pencatatan jurnal akuntansi otomatis sedang dikembangkan.'),
                icon: 'info',
                confirmButtonText: this.__('Tutup'),
                confirmButtonColor: '#6366f1'
            });
        }
    }
};
</script>

<template>
    <Head :title="__('Accounting')" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient fw-bolder">{{ __('Sistem Akuntansi Terpadu') }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><Link href="/dashboard">{{ __('Dashboard') }}</Link></li>
                            <li class="breadcrumb-item active">{{ __('Accounting') }}</li>
                        </ul>
                    </div>
                    <div class="col-auto float-end ms-auto">
                        <button @click="showFeatureModal" class="btn btn-primary rounded-pill shadow-sm gradient-btn">
                            <i class="feather feather-plus-circle me-2"></i>{{ __('Buat Jurnal') }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="row g-4 mb-4">
                <div class="col-xl-4 col-sm-12">
                    <div class="card border-0 shadow-sm rounded-4 ai-card-hover overflow-hidden" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-left: 4px solid #22c55e !important;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-success mb-1 fw-semibold small text-uppercase">{{ __('Total Pemasukan') }}</p>
                                    <h3 class="fw-bolder text-dark mb-0">Rp 125.000.000</h3>
                                </div>
                                <div class="icon-box bg-white text-success shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="feather feather-arrow-up-circle fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-12">
                    <div class="card border-0 shadow-sm rounded-4 ai-card-hover overflow-hidden" style="background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); border-left: 4px solid #ef4444 !important;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-danger mb-1 fw-semibold small text-uppercase">{{ __('Total Pengeluaran') }}</p>
                                    <h3 class="fw-bolder text-dark mb-0">Rp 42.500.000</h3>
                                </div>
                                <div class="icon-box bg-white text-danger shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="feather feather-arrow-down-circle fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-12">
                    <div class="card border-0 shadow-sm rounded-4 ai-card-hover overflow-hidden" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-left: 4px solid #3b82f6 !important;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-primary mb-1 fw-semibold small text-uppercase">{{ __('Saldo Berjalan') }}</p>
                                    <h3 class="fw-bolder text-dark mb-0">Rp 82.500.000</h3>
                                </div>
                                <div class="icon-box bg-white text-primary shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="feather feather-dollar-sign fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">{{ __('Buku Besar (General Ledger)') }}</h5>
                            <div class="text-center py-5 text-muted">
                                <i class="feather feather-file-text fs-1 mb-3 opacity-50"></i>
                                <h5>{{ __('Data Jurnal Kosong') }}</h5>
                                <p>{{ __('Catat transaksi harian Anda di sini untuk memonitor keuangan bisnis secara real-time.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.text-gradient {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.gradient-btn {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    border: none;
    color: white;
    transition: all 0.3s ease;
}
.gradient-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.4);
    color: white;
}
.ai-card-hover {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.ai-card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px -5px rgba(0,0,0,0.1) !important;
}
</style>
