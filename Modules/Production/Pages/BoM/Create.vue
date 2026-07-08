<script>
import { Head, Link, useForm } from '@inertiajs/vue3';

export default {
    components: { Head, Link },
    props: {
        products: Array,
        errors: Object
    },
    setup() {
        const form = useForm({
            name: '',
            product_id: '',
            notes: '',
            items: [
                { material_product_id: '', quantity: 1 }
            ]
        });

        return { form };
    },
    methods: {
        addItem() {
            this.form.items.push({ material_product_id: '', quantity: 1 });
        },
        removeItem(index) {
            if (this.form.items.length > 1) {
                this.form.items.splice(index, 1);
            }
        },
        submit() {
            this.form.post('/production-boms');
        }
    }
};
</script>

<template>
    <Head :title="__('Buat Resep (BoM) Baru')" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title fw-bolder">{{ __('Buat Resep (BoM) Baru') }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><Link href="/production">{{ __('Production') }}</Link></li>
                            <li class="breadcrumb-item"><Link href="/production-boms">{{ __('BoM') }}</Link></li>
                            <li class="breadcrumb-item active">{{ __('Create') }}</li>
                        </ul>
                    </div>
                    <div class="col-auto float-end ms-auto">
                        <Link href="/production-boms" class="btn btn-outline-secondary rounded-pill shadow-sm">
                            <i class="feather feather-arrow-left me-2"></i>{{ __('Kembali') }}
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="row">
                <div class="col-12">
                    <form @submit.prevent="submit">
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-body p-4 p-md-5">
                                <h5 class="card-title fw-bold text-primary mb-4 border-bottom pb-3">
                                    <i class="feather feather-info me-2"></i>{{ __('Informasi Resep') }}
                                </h5>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label fw-semibold text-dark">{{ __('Nama Resep') }} <span class="text-danger">*</span></label>
                                        <input type="text" v-model="form.name" class="form-control" :placeholder="__('Misal: Resep Roti Standar')" required :class="{ 'is-invalid': errors.name }">
                                        <div v-if="errors.name" class="text-danger small mt-1">{{ errors.name }}</div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <label class="form-label fw-semibold text-dark">{{ __('Untuk Produk Jadi') }} <span class="text-danger">*</span></label>
                                        <select v-model="form.product_id" class="form-select" required :class="{ 'is-invalid': errors.product_id }">
                                            <option value="" disabled>{{ __('Pilih Produk Jadi') }}</option>
                                            <option v-for="product in products" :key="product.id" :value="product.id">
                                                {{ product.name }}
                                            </option>
                                        </select>
                                        <div v-if="errors.product_id" class="text-danger small mt-1">{{ errors.product_id }}</div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-semibold text-dark">{{ __('Catatan') }}</label>
                                    <textarea v-model="form.notes" class="form-control rounded-3" rows="2"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-body p-4 p-md-5">
                                <h5 class="card-title fw-bold text-warning mb-4 border-bottom pb-3">
                                    <i class="feather feather-list me-2"></i>{{ __('Daftar Bahan Baku (Per 1 Unit Produk Jadi)') }}
                                </h5>
                                
                                <div v-if="errors.items" class="alert alert-danger">{{ errors.items }}</div>

                                <div v-for="(item, index) in form.items" :key="index" class="row align-items-end mb-3 pb-3 border-bottom">
                                    <div class="col-md-7">
                                        <label class="form-label fw-semibold small text-muted">{{ __('Pilih Bahan Baku') }} <span class="text-danger">*</span></label>
                                        <select v-model="item.material_product_id" class="form-select" required :class="{ 'is-invalid': errors[`items.${index}.material_product_id`] }">
                                            <option value="" disabled>{{ __('Pilih Bahan') }}</option>
                                            <option v-for="product in products" :key="product.id" :value="product.id" :disabled="product.id === form.product_id">
                                                {{ product.name }}
                                            </option>
                                        </select>
                                        <div v-if="errors[`items.${index}.material_product_id`]" class="text-danger small mt-1">{{ errors[`items.${index}.material_product_id`] }}</div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold small text-muted">{{ __('Kuantitas') }} <span class="text-danger">*</span></label>
                                        <input type="number" v-model="item.quantity" class="form-control" min="0.01" step="0.01" required :class="{ 'is-invalid': errors[`items.${index}.quantity`] }">
                                        <div v-if="errors[`items.${index}.quantity`]" class="text-danger small mt-1">{{ errors[`items.${index}.quantity`] }}</div>
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <button type="button" @click="removeItem(index)" class="btn btn-outline-danger w-100" :disabled="form.items.length <= 1">
                                            <i class="feather feather-trash-2"></i>
                                        </button>
                                    </div>
                                </div>

                                <button type="button" @click="addItem" class="btn btn-light text-primary fw-bold w-100 mt-2 py-2 border border-primary border-dashed">
                                    <i class="feather feather-plus-circle me-2"></i>{{ __('Tambah Bahan Baku') }}
                                </button>
                            </div>
                        </div>

                        <div class="text-end mb-5">
                            <button type="submit" class="btn btn-primary rounded-pill px-5 py-3 fw-bold text-white shadow" :disabled="form.processing">
                                <span v-if="form.processing" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                <i v-else class="feather feather-save me-2"></i>
                                {{ __('Simpan Resep') }}
                            </button>
                        </div>
                    </form>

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
                                        <p class="text-muted small mb-0">{{ __('Memahami cara membuat Resep (BoM) yang benar') }}</p>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="p-3 rounded-4 border h-100" style="background: linear-gradient(135deg, #eff6ff, #dbeafe); border-color: rgba(59,130,246,0.15) !important;">
                                            <h6 class="fw-bold mb-2" style="color: #1e293b; font-size: 0.88rem;"><i class="feather feather-box me-1" style="color: #3b82f6;"></i> {{ __('Pilih Produk Jadi') }}</h6>
                                            <p class="mb-0" style="color: #64748b; font-size: 0.8rem; line-height: 1.6;">{{ __('Pilih produk akhir yang akan dihasilkan. Produk ini harus sudah terdaftar sebagai item bertipe "Produk" di menu Inventory.') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="p-3 rounded-4 border h-100" style="background: linear-gradient(135deg, #fef2f2, #fee2e2); border-color: rgba(239,68,68,0.15) !important;">
                                            <h6 class="fw-bold mb-2" style="color: #1e293b; font-size: 0.88rem;"><i class="feather feather-layers me-1" style="color: #ef4444;"></i> {{ __('Kebutuhan per Unit') }}</h6>
                                            <p class="mb-0" style="color: #64748b; font-size: 0.8rem; line-height: 1.6;">{{ __('Masukkan daftar bahan baku yang diperlukan HANYA untuk 1 (satu) unit Produk Jadi. Sistem akan mengalikannya secara otomatis nanti.') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="p-3 rounded-4 border h-100" style="background: linear-gradient(135deg, #ecfdf5, #d1fae5); border-color: rgba(16,185,129,0.15) !important;">
                                            <h6 class="fw-bold mb-2" style="color: #1e293b; font-size: 0.88rem;"><i class="feather feather-refresh-cw me-1" style="color: #10b981;"></i> {{ __('Sinkronisasi Gudang') }}</h6>
                                            <p class="mb-0" style="color: #64748b; font-size: 0.8rem; line-height: 1.6;">{{ __('Pastikan item bahan baku valid. Saat produksi dijalankan, stok item-item ini akan dipotong otomatis dari gudang.') }}</p>
                                        </div>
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

<style scoped>
.border-dashed {
    border-style: dashed !important;
}
</style>
