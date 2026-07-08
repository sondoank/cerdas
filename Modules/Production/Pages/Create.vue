<script>
import { Head, Link, useForm } from '@inertiajs/vue3';

export default {
    components: { Head, Link },
    props: {
        boms: Array,
        errors: Object
    },
    setup() {
        const form = useForm({
            bom_id: '',
            target_quantity: 1,
            start_date: new Date().toISOString().split('T')[0],
            notes: ''
        });
        return { form };
    },
    computed: {
        selectedBom() {
            if (!this.form.bom_id || !this.boms) return null;
            return this.boms.find(b => b.id == this.form.bom_id);
        },
        estimatedMaterials() {
            if (!this.selectedBom || !this.selectedBom.items) return [];
            return this.selectedBom.items.map(item => ({
                name: item.material?.name || 'Unknown',
                per_unit: item.quantity,
                total: (item.quantity * (this.form.target_quantity || 0)).toFixed(2)
            }));
        }
    },
    methods: {
        submit() {
            this.form.post('/production');
        }
    }
};
</script>

<template>
    <Head :title="__('Mulai Produksi Baru')" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper create-production-page">
        <div class="content container-fluid">
            <!-- Hero Header -->
            <div class="create-hero mb-4">
                <div class="hero-pattern"></div>
                <div class="row align-items-center position-relative" style="z-index: 2;">
                    <div class="col">
                        <div class="d-flex align-items-center gap-3">
                            <div class="hero-icon"><i class="feather feather-plus-circle"></i></div>
                            <div>
                                <h2 class="hero-title mb-0">{{ __('Mulai Produksi Baru') }}</h2>
                                <div class="breadcrumb-wrap mt-1">
                                    <Link href="/production" class="bc-link"><i class="feather feather-arrow-left me-1"></i>{{ __('Production') }}</Link>
                                    <span class="bc-sep">/</span>
                                    <span class="bc-current">{{ __('Work Order Baru') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Form Section -->
                <div class="col-lg-7">
                    <div class="glass-card">
                        <div class="glass-card-body">
                            <h5 class="section-title"><i class="feather feather-file-text me-2 text-primary"></i>{{ __('Form Work Order') }}</h5>

                            <form @submit.prevent="submit">
                                <div class="mb-4">
                                    <label class="form-label-custom">{{ __('Pilih Resep / BoM') }} <span class="text-danger">*</span></label>
                                    <div class="select-wrap">
                                        <i class="feather feather-book select-icon"></i>
                                        <select v-model="form.bom_id" class="custom-select" :class="{ 'is-invalid': errors.bom_id }" required>
                                            <option value="" disabled>{{ __('-- Pilih Resep Produksi --') }}</option>
                                            <option v-for="bom in boms" :key="bom.id" :value="bom.id">
                                                {{ bom.product?.name || __('Produk?') }} — {{ bom.name }}
                                            </option>
                                        </select>
                                    </div>
                                    <div v-if="errors.bom_id" class="text-danger small mt-1">{{ errors.bom_id }}</div>
                                    <small class="text-muted d-block mt-1"><i class="feather feather-info me-1" style="font-size:11px;"></i>{{ __('Bahan baku dipotong otomatis dari gudang setelah produksi selesai.') }}</small>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label-custom">{{ __('Target Kuantitas') }} <span class="text-danger">*</span></label>
                                        <div class="input-wrap">
                                            <i class="feather feather-target input-icon"></i>
                                            <input type="number" v-model="form.target_quantity" class="custom-input" min="1" step="1" required :class="{ 'is-invalid': errors.target_quantity }">
                                        </div>
                                        <div v-if="errors.target_quantity" class="text-danger small mt-1">{{ errors.target_quantity }}</div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label-custom">{{ __('Tanggal Mulai') }} <span class="text-danger">*</span></label>
                                        <div class="input-wrap">
                                            <i class="feather feather-calendar input-icon"></i>
                                            <input type="date" v-model="form.start_date" class="custom-input" required :class="{ 'is-invalid': errors.start_date }">
                                        </div>
                                        <div v-if="errors.start_date" class="text-danger small mt-1">{{ errors.start_date }}</div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label-custom">{{ __('Catatan Tambahan') }}</label>
                                    <textarea v-model="form.notes" class="custom-textarea" rows="3" :placeholder="__('Tulis catatan jika ada...')"></textarea>
                                </div>

                                <div class="text-end pt-3 border-top">
                                    <Link href="/production" class="btn btn-outline-secondary rounded-pill px-4 me-2">{{ __('Batal') }}</Link>
                                    <button type="submit" class="btn btn-glow-primary rounded-pill px-5 py-2" :disabled="form.processing">
                                        <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                        <i v-else class="feather feather-check-circle me-2"></i>
                                        {{ __('Buat Work Order') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Preview Section -->
                <div class="col-lg-5">
                    <div class="glass-card sticky-top" style="top: 100px;">
                        <div class="glass-card-body">
                            <h5 class="section-title"><i class="feather feather-eye me-2 text-success"></i>{{ __('Preview Kebutuhan Bahan') }}</h5>

                            <div v-if="!selectedBom" class="text-center py-5">
                                <div class="empty-mini-icon">
                                    <i class="feather feather-package"></i>
                                </div>
                                <p class="text-muted mt-3">{{ __('Pilih resep terlebih dahulu untuk melihat estimasi kebutuhan bahan baku.') }}</p>
                            </div>

                            <div v-else>
                                <div class="preview-product-card mb-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="pp-icon"><i class="feather feather-box"></i></div>
                                        <div>
                                            <p class="mb-0 fw-bold text-dark">{{ selectedBom.product?.name }}</p>
                                            <small class="text-muted">{{ selectedBom.name }}</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="material-list">
                                    <div v-for="(mat, idx) in estimatedMaterials" :key="idx" class="material-item">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="mat-dot" :style="{background: ['#6366f1','#f59e0b','#10b981','#ef4444','#8b5cf6','#ec4899'][idx % 6]}"></div>
                                            <span class="mat-name">{{ mat.name }}</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-3">
                                            <small class="text-muted">{{ mat.per_unit }}/unit</small>
                                            <span class="mat-total">{{ mat.total }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="total-summary mt-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold text-muted">{{ __('Target Produksi') }}</span>
                                        <span class="fw-bold fs-5 text-primary">{{ form.target_quantity }} {{ __('Unit') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========== PANDUAN & KETERANGAN ========== -->
            <div class="guide-section mt-5 mb-5">
                <div class="card border-0 shadow-sm rounded-4" style="background: #ffffff;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="guide-header-icon" style="background: linear-gradient(135deg, #6366f1, #a855f7); width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(99,102,241,0.3);">
                                <i class="feather feather-help-circle text-white" style="font-size: 20px; display: flex; align-items: center; justify-content: center; line-height: 1;"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold" style="color: #1e293b;">{{ __('Panduan & Keterangan Halaman') }}</h5>
                                <p class="text-muted small mb-0">{{ __('Memahami alur pembuatan Work Order Produksi') }}</p>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 border h-100" style="background: linear-gradient(135deg, #eff6ff, #dbeafe); border-color: rgba(59,130,246,0.15) !important;">
                                    <h6 class="fw-bold mb-2" style="color: #1e293b; font-size: 0.88rem;"><i class="feather feather-layers me-1" style="color: #3b82f6;"></i> {{ __('Pemilihan Resep & Target') }}</h6>
                                    <p class="mb-0" style="color: #64748b; font-size: 0.8rem; line-height: 1.6;">{{ __('Pilih resep (BoM) yang sudah Anda buat sebelumnya. Kemudian, tentukan Target Kuantitas untuk jumlah produk yang ingin dihasilkan.') }}</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 border h-100" style="background: linear-gradient(135deg, #f5f3ff, #ede9fe); border-color: rgba(139,92,246,0.15) !important;">
                                    <h6 class="fw-bold mb-2" style="color: #1e293b; font-size: 0.88rem;"><i class="feather feather-pie-chart me-1" style="color: #8b5cf6;"></i> {{ __('Estimasi Kebutuhan') }}</h6>
                                    <p class="mb-0" style="color: #64748b; font-size: 0.8rem; line-height: 1.6;">{{ __('Sistem otomatis menghitung total bahan baku yang diperlukan (Kebutuhan per Unit x Target Kuantitas) dan menampilkannya di sebelah kanan.') }}</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 border h-100" style="background: linear-gradient(135deg, #fffbeb, #fef3c7); border-color: rgba(245,158,11,0.15) !important;">
                                    <h6 class="fw-bold mb-2" style="color: #1e293b; font-size: 0.88rem;"><i class="feather feather-alert-circle me-1" style="color: #f59e0b;"></i> {{ __('Status Gudang') }}</h6>
                                    <p class="mb-0" style="color: #64748b; font-size: 0.8rem; line-height: 1.6;">{{ __('Menyimpan Work Order ini BELUM memotong stok gudang. Stok bahan baku baru akan terpotong setelah produksi diselesaikan.') }}</p>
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
.create-production-page {
    --prd-primary: #6366f1;
}
.create-hero {
    background: linear-gradient(135deg, #059669, #10b981, #34d399);
    border-radius: 20px;
    padding: 24px 28px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 12px 40px rgba(16,185,129,0.25);
}
.hero-pattern {
    position: absolute; inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.07'%3E%3Ccircle cx='20' cy='20' r='3'/%3E%3C/g%3E%3C/svg%3E");
}
.hero-icon {
    width: 48px; height: 48px; border-radius: 14px;
    background: rgba(255,255,255,0.2); backdrop-filter: blur(10px);
    display: flex; align-items: center; justify-content: center;
    border: 1px solid rgba(255,255,255,0.3);
}
.hero-icon i { font-size: 22px; color: #fff; display: flex; align-items: center; justify-content: center; line-height: 0; }
.hero-title { font-size: 1.4rem; font-weight: 800; color: #fff; }
.breadcrumb-wrap { display: flex; align-items: center; gap: 8px; }
.bc-link { color: rgba(255,255,255,0.7); text-decoration: none; font-size: 0.82rem; }
.bc-link:hover { color: #fff; }
.bc-sep { color: rgba(255,255,255,0.4); font-size: 0.82rem; }
.bc-current { color: #fff; font-weight: 600; font-size: 0.82rem; }

.glass-card {
    background: rgba(255,255,255,0.8); backdrop-filter: blur(12px);
    border: 1px solid rgba(255,255,255,0.4); border-radius: 18px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.06);
}
.glass-card-body { padding: 28px; }
.section-title { font-weight: 700; color: #1e293b; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 2px solid #f1f5f9; }

.form-label-custom { font-weight: 600; color: #334155; font-size: 0.88rem; margin-bottom: 8px; display: block; }
.input-wrap, .select-wrap { position: relative; }
.input-icon, .select-icon {
    position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 15px; z-index: 2;
}
.custom-input, .custom-select, .custom-textarea {
    width: 100%; padding: 11px 14px 11px 42px; border: 1.5px solid #e2e8f0; border-radius: 12px;
    font-size: 0.9rem; background: #f8fafc; transition: all 0.3s; outline: none;
}
.custom-textarea { padding-left: 14px; }
.custom-input:focus, .custom-select:focus, .custom-textarea:focus {
    border-color: var(--prd-primary); box-shadow: 0 0 0 3px rgba(99,102,241,0.12); background: #fff;
}
.is-invalid { border-color: #ef4444 !important; }

.btn-glow-primary {
    background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; border: none;
    font-weight: 700; box-shadow: 0 4px 15px rgba(245,158,11,0.35); transition: all 0.3s;
}
.btn-glow-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(245,158,11,0.5); color: #fff; }

.empty-mini-icon {
    width: 64px; height: 64px; border-radius: 50%; margin: 0 auto;
    background: linear-gradient(135deg, rgba(99,102,241,0.1), rgba(168,85,247,0.1));
    display: flex; align-items: center; justify-content: center;
}
.empty-mini-icon i { font-size: 24px; color: #6366f1; display: flex; align-items: center; justify-content: center; line-height: 0; }

.preview-product-card {
    padding: 16px; border-radius: 14px;
    background: linear-gradient(135deg, #ede9fe, #ddd6fe);
}
.pp-icon {
    width: 40px; height: 40px; border-radius: 10px;
    background: linear-gradient(135deg, #7c3aed, #a855f7);
    display: flex; align-items: center; justify-content: center;
}
.pp-icon i { color: #fff; font-size: 16px; display: flex; align-items: center; justify-content: center; line-height: 0; }

.material-list { display: flex; flex-direction: column; gap: 10px; }
.material-item {
    display: flex; justify-content: space-between; align-items: center;
    padding: 10px 14px; border-radius: 10px; background: #f8fafc;
    border: 1px solid #f1f5f9; transition: all 0.2s;
}
.material-item:hover { background: #eef2ff; border-color: #e0e7ff; }
.mat-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.mat-name { font-weight: 600; color: #334155; font-size: 0.88rem; }
.mat-total { font-weight: 800; color: #6366f1; font-size: 0.95rem; }

.total-summary {
    padding: 14px 16px; border-radius: 12px;
    background: linear-gradient(135deg, rgba(99,102,241,0.06), rgba(168,85,247,0.06));
    border: 1px dashed rgba(99,102,241,0.2);
}
</style>
