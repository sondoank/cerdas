<script>
import { Head, Link } from '@inertiajs/vue3';

export default {
    components: {
        Head, Link
    },
    props: {
        suppliers: Array,
        produks: Array
    },
    data() {
        return {
            form: {
                supplier_id: '',
                notes: '',
                items: [
                    { produk_id: '', quantity: 1, unit_price: 0 }
                ]
            },
            processing: false
        }
    },
    computed: {
        totalAmount() {
            return this.form.items.reduce((total, item) => {
                return total + (item.quantity * item.unit_price);
            }, 0);
        }
    },
    methods: {
        formatCurrency(value) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(value);
        },
        addItem() {
            this.form.items.push({ produk_id: '', quantity: 1, unit_price: 0 });
        },
        removeItem(index) {
            if (this.form.items.length > 1) {
                this.form.items.splice(index, 1);
            }
        },
        onProductSelect(index) {
            const item = this.form.items[index];
            const product = this.produks.find(p => p.id == item.produk_id);
            if (product) {
                item.unit_price = product.harga_beli || product.harga || 0;
            }
        },
        submitPO() {
            this.processing = true;
            this.$inertia.post('/procurement', this.form, {
                onSuccess: () => {
                    if (window.Swal) window.Swal.fire(this.__('Berhasil'), this.__('PO berhasil dibuat!'), 'success');
                },
                onError: (errors) => {
                    let errorMsg = Object.values(errors).join('<br>');
                    if (window.Swal) window.Swal.fire(this.__('Gagal'), errorMsg, 'error');
                    else alert(errorMsg);
                },
                onFinish: () => this.processing = false
            });
        }
    },
    mounted() {
        const urlParams = new URLSearchParams(window.location.search);
        const supplierId = urlParams.get('supplier_id');
        const productId = urlParams.get('product_id');
        if (supplierId) {
            this.form.supplier_id = supplierId;
        }
        if (productId) {
            this.form.items = [
                { produk_id: productId, quantity: 1, unit_price: 0 }
            ];
            this.onProductSelect(0);
        }
    }
};
</script>

<template>
    <Head :title="__('Buat PO Baru')" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient-indigo fw-bolder">{{ __('Buat Pesanan Pembelian Baru') }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><Link href="/dashboard">{{ __('Dashboard') }}</Link></li>
                            <li class="breadcrumb-item"><Link href="/procurement">{{ __('Pengadaan') }}</Link></li>
                            <li class="breadcrumb-item active">{{ __('Buat PO') }}</li>
                        </ul>
                    </div>
                    <div class="col-auto float-end ms-auto d-flex gap-2">
                        <Link href="/procurement" class="btn btn-light rounded-pill border px-4 py-2">
                            <i class="feather feather-x me-2"></i>{{ __('Batal') }}
                        </Link>
                        <button type="submit" form="poForm" :disabled="processing" class="btn btn-gradient-primary rounded-pill px-4 py-2 shadow-glow fw-bold">
                            <span v-if="processing" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            <i v-else class="feather feather-save me-2"></i>{{ processing ? __('Menyimpan...') : __('Simpan PO') }}
                        </button>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4 bg-light-soft">
                            <form id="poForm" @submit.prevent="submitPO">
                                
                                <!-- Supplier & Notes Info Card -->
                                <div class="form-section-card bg-white rounded-4 p-4 border mb-4 shadow-sm">
                                    <h6 class="fw-bold text-uppercase text-gradient-indigo small mb-3">
                                        <i class="feather feather-info me-2"></i>{{ __('Informasi Utama Pesanan') }}
                                    </h6>
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold small text-secondary">{{ __('Pilih Supplier') }} <span class="text-danger">*</span></label>
                                            <div class="input-group border rounded-3 overflow-hidden custom-input-group">
                                                <span class="input-group-text bg-transparent border-0 text-muted"><i class="feather feather-truck"></i></span>
                                                <select class="form-select border-0 ps-0 shadow-none text-dark custom-select" v-model="form.supplier_id" required>
                                                    <option value="" disabled>{{ __('Pilih supplier...') }}</option>
                                                    <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">
                                                        {{ supplier.name }}
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-semibold small text-secondary">{{ __('Catatan') }}</label>
                                            <div class="input-group border rounded-3 overflow-hidden custom-input-group">
                                                <span class="input-group-text bg-transparent border-0 text-muted"><i class="feather feather-file-text"></i></span>
                                                <textarea class="form-control border-0 ps-0 shadow-none text-dark py-2" rows="1" v-model="form.notes" :placeholder="__('Catatan tambahan (opsional)')"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Item List Card -->
                                <div class="form-section-card bg-white rounded-4 p-4 border mb-4 shadow-sm">
                                    <h6 class="fw-bold text-uppercase text-gradient-indigo small mb-4">
                                        <i class="feather feather-shopping-cart me-2"></i>{{ __('Item Pesanan') }}
                                    </h6>
                                    
                                    <div class="table-responsive">
                                        <table class="table align-middle">
                                            <thead>
                                                <tr class="table-gradient-header">
                                                    <th class="ps-3 border-0">{{ __('Produk') }}</th>
                                                    <th width="140" class="border-0">{{ __('Kuantitas') }}</th>
                                                    <th width="240" class="border-0">{{ __('Harga Satuan') }}</th>
                                                    <th width="200" class="border-0">{{ __('Subtotal') }}</th>
                                                    <th width="80" class="text-center border-0 pe-3">{{ __('Aksi') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(item, index) in form.items" :key="index" class="table-custom-row">
                                                    <td class="ps-3">
                                                        <select class="form-select custom-input border rounded-3 text-dark" v-model="item.produk_id" @change="onProductSelect(index)" required>
                                                            <option value="" disabled>{{ __('Pilih produk...') }}</option>
                                                            <option v-for="produk in produks" :key="produk.id" :value="produk.id">
                                                                {{ produk.nama_produk || produk.name || __('Produk ID') + ' ' + produk.id }}
                                                            </option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control custom-input border rounded-3 text-dark text-center" v-model="item.quantity" min="1" required>
                                                    </td>
                                                    <td>
                                                        <div class="input-group custom-input-group border rounded-3 overflow-hidden">
                                                            <span class="input-group-text bg-light text-muted border-0 fw-bold">Rp</span>
                                                            <input type="number" class="form-control border-0 ps-2 shadow-none text-dark" v-model="item.unit_price" min="0" required>
                                                        </div>
                                                    </td>
                                                    <td class="fw-bold text-gradient-indigo fs-6">
                                                        {{ formatCurrency(item.quantity * item.unit_price) }}
                                                    </td>
                                                    <td class="text-center pe-3">
                                                        <button type="button" class="btn btn-action btn-action-delete rounded-circle" @click="removeItem(index)" :disabled="form.items.length <= 1">
                                                            <i class="feather feather-trash-2"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr class="table-light border-top">
                                                    <td colspan="3" class="text-end fw-bold text-secondary py-3">{{ __('Total Keseluruhan:') }}</td>
                                                    <td class="fw-bolder fs-5 text-gradient-indigo py-3">{{ formatCurrency(totalAmount) }}</td>
                                                    <td class="py-3"></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                    
                                    <div class="mt-4">
                                        <button type="button" class="btn btn-outline-indigo rounded-pill px-4 py-2" @click="addItem">
                                            <i class="feather feather-plus-circle me-2"></i> {{ __('Tambah Item') }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Gradient Text */
.text-gradient-indigo {
    background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* Primary Button Styling */
.btn-gradient-primary {
    background: linear-gradient(135deg, #6366f1 0%, #d946ef 100%);
    border: none;
    color: white;
    transition: all 0.3s ease;
}
.btn-gradient-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4);
    color: white;
}

/* Outline Indigo Button */
.btn-outline-indigo {
    border: 2px solid #6366f1;
    background: transparent;
    color: #6366f1;
    font-weight: 600;
    transition: all 0.3s ease;
}
.btn-outline-indigo:hover {
    background: #6366f1;
    color: white;
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(99, 102, 241, 0.2);
}

/* Glow Effect */
.shadow-glow {
    box-shadow: 0 4px 14px rgba(99, 102, 241, 0.25);
}

/* Cards Layout */
.form-section-card {
    border: 1px solid #e5e7eb !important;
}

/* Inputs Styling */
.custom-input-group {
    background: #f9fafb;
    border: 1px solid #e5e7eb !important;
    transition: all 0.2s ease;
}
.custom-input-group:focus-within {
    border-color: #6366f1 !important;
    background: white;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
}
.custom-input {
    background: #f9fafb;
    border: 1px solid #e5e7eb !important;
    padding: 0.6rem 0.75rem;
    transition: all 0.2s ease;
}
.custom-input:focus {
    border-color: #6366f1 !important;
    background: white;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
}
.custom-select {
    cursor: pointer;
    background-color: transparent;
}

/* Table Design */
.table-gradient-header {
    background: #f9fafb;
    border-bottom: 2px solid #e5e7eb;
}
.table-gradient-header th {
    font-weight: 700;
    color: #374151;
    font-size: 0.82rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding-top: 15px;
    padding-bottom: 15px;
}
.table-custom-row {
    transition: all 0.2s ease;
}
.table-custom-row:hover {
    background-color: rgba(99, 102, 241, 0.01) !important;
}

/* Action Delete Button */
.btn-action {
    width: 36px;
    height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e5e7eb;
    background: white;
    color: #4b5563;
    transition: all 0.2s ease;
    padding: 0;
}
.btn-action:hover {
    transform: translateY(-2px);
}
.btn-action-delete:hover {
    border-color: #ef4444;
    color: white;
    background: linear-gradient(135deg, #f87171, #ef4444);
    box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
}

/* Soft BG */
.bg-light-soft {
    background-color: #fafbfc;
}
</style>
