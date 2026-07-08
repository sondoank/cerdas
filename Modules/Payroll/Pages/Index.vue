<script>
import { Head, Link } from '@inertiajs/vue3';
export default {
    components: { Head, Link },
    methods: {
        showFeatureModal() {
            this.$swal({
                title: this.__('Proses Penggajian'),
                text: this.__('Fitur ini akan menghitung gaji pokok, tunjangan, potongan pajak, dan lembur secara otomatis.'),
                icon: 'info',
                confirmButtonText: this.__('Tutup'),
                confirmButtonColor: '#8b5cf6'
            });
        }
    }
};
</script>

<template>
    <Head :title="__('Payroll & Kompensasi')" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient fw-bolder">{{ __('Sistem Penggajian') }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><Link href="/dashboard">{{ __('Dashboard') }}</Link></li>
                            <li class="breadcrumb-item active">{{ __('Payroll') }}</li>
                        </ul>
                    </div>
                    <div class="col-auto float-end ms-auto">
                        <button @click="showFeatureModal" class="btn btn-primary rounded-pill shadow-sm gradient-btn text-white">
                            <i class="feather feather-dollar-sign me-2"></i>{{ __('Proses Payroll') }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 ai-card-hover overflow-hidden" style="background: linear-gradient(135deg, #f3e8ff 0%, #e9d5ff 100%); border-left: 4px solid #a855f7 !important;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-purple mb-1 fw-semibold small text-uppercase" style="color: #9333ea;">{{ __('Total Gaji Bulan Ini') }}</p>
                                    <h3 class="fw-bolder text-dark mb-0">Rp 45M</h3>
                                </div>
                                <div class="icon-box bg-white text-purple shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; color: #9333ea;">
                                    <i class="feather feather-pie-chart fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 ai-card-hover overflow-hidden" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-left: 4px solid #3b82f6 !important;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-primary mb-1 fw-semibold small text-uppercase">{{ __('Karyawan Dibayar') }}</p>
                                    <h3 class="fw-bolder text-dark mb-0">120</h3>
                                </div>
                                <div class="icon-box bg-white text-primary shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="feather feather-users fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 ai-card-hover overflow-hidden" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-left: 4px solid #22c55e !important;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-success mb-1 fw-semibold small text-uppercase">{{ __('Pajak & Potongan') }}</p>
                                    <h3 class="fw-bolder text-dark mb-0">Rp 4.5M</h3>
                                </div>
                                <div class="icon-box bg-white text-success shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="feather feather-percent fs-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 ai-card-hover overflow-hidden" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border-left: 4px solid #f59e0b !important;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-warning mb-1 fw-semibold small text-uppercase">{{ __('Lembur & Bonus') }}</p>
                                    <h3 class="fw-bolder text-dark mb-0">Rp 8M</h3>
                                </div>
                                <div class="icon-box bg-white text-warning shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                    <i class="feather feather-gift fs-5"></i>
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
                            <h5 class="fw-bold mb-3">{{ __('Riwayat Penggajian') }}</h5>
                            <div class="text-center py-5 text-muted">
                                <i class="feather feather-credit-card fs-1 mb-3 opacity-50"></i>
                                <h5>{{ __('Belum ada riwayat slip gaji') }}</h5>
                                <p>{{ __('Mulai proses payroll untuk menghasilkan slip gaji karyawan bulan ini.') }}</p>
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
    background: linear-gradient(135deg, #9333ea 0%, #7e22ce 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.gradient-btn {
    background: linear-gradient(135deg, #a855f7 0%, #9333ea 100%);
    border: none;
    transition: all 0.3s ease;
}
.gradient-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(168, 85, 247, 0.4);
}
.ai-card-hover {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.ai-card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px -5px rgba(0,0,0,0.1) !important;
}
</style>
