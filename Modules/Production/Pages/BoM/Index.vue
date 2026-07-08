<script>
import { Head, Link } from '@inertiajs/vue3';

export default {
    components: { Head, Link },
    props: {
        boms: Object
    }
};
</script>

<template>
    <Head :title="__('Master Bill of Materials')" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title fw-bolder">{{ __('Bill of Materials (Resep)') }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><Link href="/production">{{ __('Production') }}</Link></li>
                            <li class="breadcrumb-item active">{{ __('BoM') }}</li>
                        </ul>
                    </div>
                    <div class="col-auto float-end ms-auto d-flex gap-2">
                        <Link href="/production" class="btn btn-outline-secondary rounded-pill shadow-sm">
                            <i class="feather feather-arrow-left me-2"></i>{{ __('Kembali') }}
                        </Link>
                        <Link href="/production-boms/create" class="btn btn-primary rounded-pill shadow-sm">
                            <i class="feather feather-plus me-2"></i>{{ __('Buat Resep Baru') }}
                        </Link>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div v-if="!boms.data.length" class="text-center py-5 text-muted">
                                <i class="feather feather-book-open fs-1 mb-3 opacity-50"></i>
                                <h5>{{ __('Belum ada Resep Produksi') }}</h5>
                                <p>{{ __('Tambahkan resep untuk mengatur kebutuhan bahan baku produk Anda.') }}</p>
                                <Link href="/production-boms/create" class="btn btn-primary mt-3 rounded-pill">{{ __('Buat Resep Sekarang') }}</Link>
                            </div>

                            <div v-else class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>{{ __('Nama Resep') }}</th>
                                            <th>{{ __('Produk Jadi') }}</th>
                                            <th>{{ __('Jumlah Item Bahan') }}</th>
                                            <th class="text-end">{{ __('Aksi') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="bom in boms.data" :key="bom.id">
                                            <td><span class="fw-bold">{{ bom.name }}</span></td>
                                            <td>
                                                <span class="text-primary fw-semibold">{{ bom.product?.name || __('Produk Terhapus') }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary rounded-pill">{{ bom.items?.length || 0 }} {{ __('Bahan') }}</span>
                                            </td>
                                            <td class="text-end">
                                                <!-- Action buttons placeholder -->
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Pagination -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========== PANDUAN & KETERANGAN ========== -->
            <div class="guide-section mt-4">
                <div class="card border-0 shadow-sm rounded-4" style="background: #ffffff;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="guide-header-icon" style="background: linear-gradient(135deg, #6366f1, #a855f7); width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(99,102,241,0.3);">
                                <i class="feather feather-help-circle text-white" style="font-size: 20px; display: flex; align-items: center; justify-content: center; line-height: 1;"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold" style="color: #1e293b;">{{ __('Panduan & Keterangan Halaman') }}</h5>
                                <p class="text-muted small mb-0">{{ __('Memahami fungsi dan alur kerja Bill of Materials (BoM)') }}</p>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 border h-100" style="background: linear-gradient(135deg, #eff6ff, #dbeafe); border-color: rgba(59,130,246,0.15) !important;">
                                    <h6 class="fw-bold mb-2" style="color: #1e293b; font-size: 0.88rem;"><i class="feather feather-info me-1" style="color: #3b82f6;"></i> {{ __('Apa itu Resep (BoM)?') }}</h6>
                                    <p class="mb-0" style="color: #64748b; font-size: 0.8rem; line-height: 1.6;">{{ __('Resep produksi adalah daftar bahan baku dan kuantitas yang dibutuhkan untuk membuat 1 unit produk jadi secara spesifik.') }}</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 border h-100" style="background: linear-gradient(135deg, #f5f3ff, #ede9fe); border-color: rgba(139,92,246,0.15) !important;">
                                    <h6 class="fw-bold mb-2" style="color: #1e293b; font-size: 0.88rem;"><i class="feather feather-cpu me-1" style="color: #8b5cf6;"></i> {{ __('Fungsi Automasi') }}</h6>
                                    <p class="mb-0" style="color: #64748b; font-size: 0.8rem; line-height: 1.6;">{{ __('Sistem akan menggunakan resep ini untuk menghitung dan memotong stok bahan baku dari gudang secara otomatis saat produksi dijalankan.') }}</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 border h-100" style="background: linear-gradient(135deg, #ecfdf5, #d1fae5); border-color: rgba(16,185,129,0.15) !important;">
                                    <h6 class="fw-bold mb-2" style="color: #1e293b; font-size: 0.88rem;"><i class="feather feather-check-circle me-1" style="color: #10b981;"></i> {{ __('Langkah Awal') }}</h6>
                                    <p class="mb-0" style="color: #64748b; font-size: 0.8rem; line-height: 1.6;">{{ __('Klik "Buat Resep Baru", pilih produk akhir dari Inventory, lalu tambahkan semua komponen bahan baku yang diperlukan.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>
