<script>
import { Head, Link } from '@inertiajs/vue3';
export default {
    components: {
        Head, Link
    },
    props: {
        purchaseOrder: Object
    },
    data() {
        return {
            receiptForm: {
                purchase_order_id: this.purchaseOrder.id,
                receive_date: new Date().toISOString().slice(0, 10),
                receiver_name: '',
                notes: '',
                items: this.purchaseOrder.items.map(item => ({
                    purchase_order_item_id: item.id,
                    received_quantity: 0
                }))
            },
            docForm: {
                invoice_file: null,
                surat_jalan_file: null
            },
            processing: false
        };
    },
    methods: {
        getProductName(itemId) {
            const item = this.purchaseOrder.items.find(i => i.id === itemId);
            return item && item.inventory_product ? item.inventory_product.name : this.__('Produk') + ' ' + itemId;
        },
        getProductOrderedQty(itemId) {
            const item = this.purchaseOrder.items.find(i => i.id === itemId);
            return item ? item.quantity : 0;
        },
        openReceiptModal() {
            // Reset form
            this.receiptForm = {
                purchase_order_id: this.purchaseOrder.id,
                receive_date: new Date().toISOString().slice(0, 10),
                receiver_name: '',
                notes: '',
                items: this.purchaseOrder.items.map(item => ({
                    purchase_order_item_id: item.id,
                    received_quantity: item.quantity // default to full receive
                }))
            };
            const modal = new bootstrap.Modal(document.getElementById('receiptModal'));
            modal.show();
        },
        submitReceipt() {
            this.processing = true;
            this.$inertia.post('/procurement/goods-receipt', this.receiptForm, {
                onSuccess: () => {
                    const closeBtn = document.getElementById('closeReceiptModalBtn');
                    if (closeBtn) closeBtn.click();
                    if (window.Swal) window.Swal.fire(this.__('Berhasil'), this.__('Penerimaan barang berhasil disimpan!'), 'success');
                },
                onError: (errors) => {
                    let errorMsg = Object.values(errors).join('<br>');
                    if (window.Swal) window.Swal.fire(this.__('Gagal'), errorMsg, 'error');
                    else alert(errorMsg);
                },
                onFinish: () => this.processing = false
            });
        },
        formatCurrency(value) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(value);
        },
        updateStatus(status) {
            this.processing = true;
            this.$inertia.put(`/procurement/${this.purchaseOrder.id}`, {
                status: status,
                payment_status: this.purchaseOrder.payment_status
            }, {
                onSuccess: () => {
                    if (window.Swal) window.Swal.fire(this.__('Berhasil'), this.__('Status PO diperbarui'), 'success');
                },
                onError: (errors) => {
                    let errorMsg = Object.values(errors).join('<br>');
                    if (window.Swal) window.Swal.fire(this.__('Gagal'), errorMsg, 'error');
                },
                onFinish: () => this.processing = false
            });
        },
        updatePaymentStatus(status) {
            this.processing = true;
            this.$inertia.put(`/procurement/${this.purchaseOrder.id}`, {
                status: this.purchaseOrder.status,
                payment_status: status
            }, {
                onSuccess: () => {
                    if (window.Swal) window.Swal.fire(this.__('Berhasil'), this.__('Status Pembayaran diperbarui'), 'success');
                },
                onError: (errors) => {
                    let errorMsg = Object.values(errors).join('<br>');
                    if (window.Swal) window.Swal.fire(this.__('Gagal'), errorMsg, 'error');
                },
                onFinish: () => this.processing = false
            });
        },
        printPO() {
            window.print();
        },
        getStatusLabel(status) {
            const labels = {
                draft: this.__('Draft'),
                pending: this.__('Menunggu'),
                approved: this.__('Disetujui'),
                received: this.__('Diterima'),
                cancelled: this.__('Dibatalkan')
            };
            return labels[status] || status;
        },
        getPaymentStatusLabel(status) {
            const labels = {
                unpaid: this.__('Belum Dibayar'),
                partial: this.__('Dibayar Sebagian'),
                paid: this.__('Lunas')
            };
            return labels[status] || status;
        },
        approvePO() {
            if (window.Swal) {
                window.Swal.fire({
                    title: this.__('Setujui PO?'),
                    text: this.__('Apakah Anda yakin ingin menyetujui Purchase Order ini?'),
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: this.__('Ya, Setujui'),
                    cancelButtonText: this.__('Batal')
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.processing = true;
                        this.$inertia.post(`/procurement/${this.purchaseOrder.id}/approve`, {}, {
                            onSuccess: () => window.Swal.fire(this.__('Berhasil'), this.__('PO disetujui!'), 'success'),
                            onFinish: () => this.processing = false
                        });
                    }
                });
            } else {
                if (confirm(this.__('Apakah Anda yakin ingin menyetujui Purchase Order ini?'))) {
                    this.processing = true;
                    this.$inertia.post(`/procurement/${this.purchaseOrder.id}/approve`, {}, {
                        onFinish: () => this.processing = false
                    });
                }
            }
        },
        uploadDoc(type) {
            this.processing = true;
            const formData = new FormData();
            formData.append(type, this.docForm[type]);
            this.$inertia.post(`/procurement/${this.purchaseOrder.id}/upload-docs`, formData, {
                onSuccess: () => {
                    this.docForm[type] = null;
                    if (window.Swal) window.Swal.fire(this.__('Berhasil'), this.__('Dokumen berhasil diunggah!'), 'success');
                },
                onError: (errors) => {
                    let errorMsg = Object.values(errors).join('<br>');
                    if (window.Swal) window.Swal.fire(this.__('Gagal'), errorMsg, 'error');
                    else alert(errorMsg);
                },
                onFinish: () => this.processing = false
            });
        },
        getItemReceivedQty(itemId) {
            if (!this.purchaseOrder.goods_receipts) return 0;
            return this.purchaseOrder.goods_receipts.reduce((total, gr) => {
                const item = gr.items.find(i => i.purchase_order_item_id === itemId);
                return total + (item ? item.received_quantity : 0);
            }, 0);
        },
        getStatusClass(status) {
            const classes = {
                draft: 'bg-secondary',
                pending: 'bg-warning text-dark',
                approved: 'bg-primary',
                received: 'bg-success',
                cancelled: 'bg-danger'
            };
            return 'ms-2 badge ' + (classes[status] || 'bg-secondary');
        }
    }
};
</script>

<template>
    <Head :title="__('Detail PO') + ' ' + purchaseOrder.po_number" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header -->
            <div class="page-header mb-4 d-print-none">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title fw-bolder">{{ __('Detail Pesanan Pembelian') }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><Link href="/dashboard">{{ __('Dashboard') }}</Link></li>
                            <li class="breadcrumb-item"><Link href="/procurement">{{ __('Pengadaan') }}</Link></li>
                            <li class="breadcrumb-item active">{{ purchaseOrder.po_number }}</li>
                        </ul>
                    </div>
                    <div class="col-auto float-end ms-auto d-flex gap-2">
                        <button v-if="purchaseOrder.status === 'draft'" @click="approvePO" class="btn btn-primary rounded-pill shadow-sm gradient-btn">
                            <i class="feather feather-check-circle me-2"></i>{{ __('Setujui PO') }}
                        </button>
                        <button v-if="purchaseOrder.status === 'approved' || purchaseOrder.status === 'pending'" @click="openReceiptModal" class="btn btn-success rounded-pill shadow-sm">
                            <i class="feather feather-package me-2"></i>{{ __('Terima Barang') }}
                        </button>
                        <button @click="printPO" class="btn btn-outline-secondary rounded-pill shadow-sm">
                            <i class="feather feather-printer me-2"></i>{{ __('Cetak') }}
                        </button>
                        <Link href="/procurement" class="btn btn-light rounded-pill shadow-sm">
                            <i class="feather feather-arrow-left me-2"></i>{{ __('Kembali') }}
                        </Link>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 printable-area">
                        <div class="card-body p-4 p-md-5">
                            <div class="row mb-5">
                                <div class="col-sm-6">
                                    <h4 class="fw-bold mb-3 text-primary">{{ purchaseOrder.po_number }}</h4>
                                    <p class="mb-1"><strong>{{ __('Tanggal:') }}</strong> {{ new Date(purchaseOrder.created_at).toLocaleDateString('id-ID') }}</p>
                                    <p class="mb-1">
                                        <strong>{{ __('Status:') }}</strong> 
                                        <span :class="getStatusClass(purchaseOrder.status)">{{ getStatusLabel(purchaseOrder.status).toUpperCase() }}</span>
                                    </p>
                                    <p class="mb-1">
                                        <strong>{{ __('Pembayaran:') }}</strong> 
                                        <span class="ms-2 badge bg-info">{{ getPaymentStatusLabel(purchaseOrder.payment_status).toUpperCase() }}</span>
                                    </p>
                                </div>
                                <div class="col-sm-6 text-sm-end">
                                    <h5 class="fw-bold mb-3">{{ __('Informasi Supplier') }}</h5>
                                    <p class="mb-1 fw-semibold">{{ purchaseOrder.supplier ? purchaseOrder.supplier.name : '-' }}</p>
                                    <p class="mb-1">{{ purchaseOrder.supplier ? purchaseOrder.supplier.address : '-' }}</p>
                                    <p class="mb-1">{{ purchaseOrder.supplier ? purchaseOrder.supplier.phone : '-' }}</p>
                                    <p class="mb-0">{{ purchaseOrder.supplier ? purchaseOrder.supplier.email : '-' }}</p>
                                </div>
                            </div>

                            <div class="table-responsive mb-4">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" width="50">#</th>
                                            <th>{{ __('Produk') }}</th>
                                            <th class="text-center">{{ __('Kuantitas') }}</th>
                                            <th class="text-end">{{ __('Harga Satuan') }}</th>
                                            <th class="text-end">{{ __('Subtotal') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in purchaseOrder.items" :key="item.id">
                                            <td class="text-center">{{ index + 1 }}</td>
                                            <td>
                                                <p class="mb-1 fw-bold">{{ item.produk ? (item.produk.nama_produk || item.produk.name) : __('Produk') + ' ' + item.produk_id }}</p>
                                                <div class="progress rounded-pill mb-1" style="height: 6px; max-width: 250px;">
                                                    <div class="progress-bar bg-success rounded-pill" role="progressbar" 
                                                         :style="`width: ${Math.min((getItemReceivedQty(item.id) / item.quantity) * 100, 100)}%`" 
                                                         :aria-valuenow="getItemReceivedQty(item.id)" aria-valuemin="0" :aria-valuemax="item.quantity">
                                                    </div>
                                                </div>
                                                <small class="text-muted" style="font-size: 0.72rem;">
                                                    {{ __('Diterima:') }} <span class="fw-bold text-success">{{ getItemReceivedQty(item.id) }}</span> / {{ item.quantity }}
                                                </small>
                                            </td>
                                            <td class="text-center">{{ item.quantity }}</td>
                                            <td class="text-end">{{ formatCurrency(item.unit_price) }}</td>
                                            <td class="text-end fw-bold">{{ formatCurrency(item.subtotal) }}</td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" class="text-end fw-bold">{{ __('Total Keseluruhan') }}</td>
                                            <td class="text-end fw-bolder fs-5 text-primary">{{ formatCurrency(purchaseOrder.total_amount) }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div v-if="purchaseOrder.notes" class="mb-4">
                                <h6 class="fw-bold">{{ __('Catatan:') }}</h6>
                                <p class="text-muted bg-light p-3 rounded-3">{{ purchaseOrder.notes }}</p>
                            </div>

                            <div class="row d-print-none mt-5 pt-4 border-top">
                                <div class="col-md-6 mb-3">
                                    <h6 class="fw-bold mb-3">{{ __('Ubah Status Pesanan') }}</h6>
                                    <div class="d-flex gap-2">
                                        <button @click="updateStatus('pending')" class="btn btn-outline-warning" :class="{'active': purchaseOrder.status == 'pending'}">{{ __('Menunggu') }}</button>
                                        <button @click="updateStatus('approved')" class="btn btn-outline-primary" :class="{'active': purchaseOrder.status == 'approved'}">{{ __('Disetujui') }}</button>
                                        <button @click="updateStatus('received')" class="btn btn-outline-success" :class="{'active': purchaseOrder.status == 'received'}">{{ __('Diterima') }}</button>
                                        <button @click="updateStatus('cancelled')" class="btn btn-outline-danger" :class="{'active': purchaseOrder.status == 'cancelled'}">{{ __('Dibatalkan') }}</button>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <h6 class="fw-bold mb-3">{{ __('Ubah Status Pembayaran') }}</h6>
                                    <div class="d-flex gap-2">
                                        <button @click="updatePaymentStatus('unpaid')" class="btn btn-outline-danger" :class="{'active': purchaseOrder.payment_status == 'unpaid'}">{{ __('Belum Dibayar') }}</button>
                                        <button @click="updatePaymentStatus('partial')" class="btn btn-outline-warning text-dark" :class="{'active': purchaseOrder.payment_status == 'partial'}">{{ __('Dibayar Sebagian') }}</button>
                                        <button @click="updatePaymentStatus('paid')" class="btn btn-outline-success" :class="{'active': purchaseOrder.payment_status == 'paid'}">{{ __('Lunas') }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PO Document Upload & Viewing -->
                    <div class="card border-0 shadow-sm rounded-4 mt-4 d-print-none">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4 text-gradient-indigo"><i class="feather feather-file-text me-2"></i>{{ __('Dokumen Pengadaan') }}</h5>
                            <div class="row g-4">
                                <!-- Invoice -->
                                <div class="col-md-6 border-end">
                                    <h6 class="fw-bold text-secondary mb-3">{{ __('Faktur / Invoice Supplier') }}</h6>
                                    <div v-if="purchaseOrder.invoice_file" class="p-3 bg-light rounded-4 d-flex align-items-center justify-content-between mb-3">
                                        <span class="text-truncate me-2 small"><i class="feather feather-file-text me-2 text-primary"></i>{{ __('Faktur / Invoice PO') }}</span>
                                        <a :href="purchaseOrder.invoice_file" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            <i class="feather feather-download-cloud me-1"></i>{{ __('Unduh') }}
                                        </a>
                                    </div>
                                    <div v-else class="text-center py-4 bg-light rounded-4 mb-3 text-muted small">
                                        <i class="feather feather-file-plus fs-2 mb-2 opacity-50"></i>
                                        <p class="mb-0">{{ __('Belum ada invoice diunggah') }}</p>
                                    </div>
                                    <form @submit.prevent="uploadDoc('invoice_file')" class="d-flex align-items-center gap-2">
                                        <input type="file" class="form-control form-control-sm rounded-3 shadow-none border" @change="e => docForm.invoice_file = e.target.files[0]" required>
                                        <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3 gradient-btn text-nowrap"><i class="feather feather-upload me-1"></i>{{ __('Unggah') }}</button>
                                    </form>
                                </div>
                                <!-- Surat Jalan -->
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-secondary mb-3">{{ __('Surat Jalan Pengiriman') }}</h6>
                                    <div v-if="purchaseOrder.surat_jalan_file" class="p-3 bg-light rounded-4 d-flex align-items-center justify-content-between mb-3">
                                        <span class="text-truncate me-2 small"><i class="feather feather-file-text me-2 text-success"></i>{{ __('Surat Jalan PO') }}</span>
                                        <a :href="purchaseOrder.surat_jalan_file" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                            <i class="feather feather-download-cloud me-1"></i>{{ __('Unduh') }}
                                        </a>
                                    </div>
                                    <div v-else class="text-center py-4 bg-light rounded-4 mb-3 text-muted small">
                                        <i class="feather feather-file-plus fs-2 mb-2 opacity-50"></i>
                                        <p class="mb-0">{{ __('Belum ada surat jalan diunggah') }}</p>
                                    </div>
                                    <form @submit.prevent="uploadDoc('surat_jalan_file')" class="d-flex align-items-center gap-2">
                                        <input type="file" class="form-control form-control-sm rounded-3 shadow-none border" @change="e => docForm.surat_jalan_file = e.target.files[0]" required>
                                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 text-nowrap"><i class="feather feather-upload me-1"></i>{{ __('Unggah') }}</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Goods Receipts History -->
                    <div v-if="purchaseOrder.goods_receipts && purchaseOrder.goods_receipts.length > 0" class="card border-0 shadow-sm rounded-4 mt-4 d-print-none">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4 text-gradient-indigo"><i class="feather feather-package me-2"></i>{{ __('Riwayat Penerimaan Barang') }}</h5>
                            <div class="timeline-container ps-3 border-start" style="border-left: 2px solid #e5e7eb !important; margin-left: 10px;">
                                <div v-for="gr in purchaseOrder.goods_receipts" :key="gr.id" class="timeline-item mb-4 position-relative">
                                    <div class="position-absolute rounded-circle bg-success d-flex align-items-center justify-content-center text-white" 
                                         style="width: 24px; height: 24px; left: -25px; top: 0; transform: translateX(-50%); box-shadow: 0 0 0 4px white;">
                                        <i class="feather feather-check" style="font-size: 0.75rem;"></i>
                                    </div>
                                    <div class="ms-3 bg-light p-3 rounded-4">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
                                            <h6 class="fw-bolder mb-0 text-dark">{{ gr.receipt_number }}</h6>
                                            <span class="badge bg-success rounded-pill">{{ new Date(gr.receive_date).toLocaleDateString('id-ID') }}</span>
                                        </div>
                                        <p class="mb-1 text-secondary small"><strong>{{ __('Penerima:') }}</strong> {{ gr.receiver_name || '-' }}</p>
                                        <p v-if="gr.notes" class="mb-2 text-secondary small"><strong>{{ __('Catatan:') }}</strong> {{ gr.notes }}</p>
                                        <div class="table-responsive bg-white rounded-3 border">
                                            <table class="table table-sm table-hover mb-0 align-middle small">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="ps-3">{{ __('Produk') }}</th>
                                                        <th class="text-center" width="120">{{ __('Diterima') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="grItem in gr.items" :key="grItem.id">
                                                        <td class="ps-3">{{ grItem.purchase_order_item && grItem.purchase_order_item.inventory_product ? grItem.purchase_order_item.inventory_product.name : __('Produk') + ' ' + grItem.purchase_order_item_id }}</td>
                                                        <td class="text-center fw-bold text-success">{{ grItem.received_quantity }}</td>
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
            </div>
        </div>
    </div>
    <div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
                <div class="modal-header border-0 bg-light p-4 pb-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                            <i class="feather feather-package fs-4"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0 text-dark">{{ __('Catat Penerimaan Barang') }}</h5>
                            <p class="text-muted small mb-0">{{ __('Masukkan jumlah barang yang telah diterima secara fisik.') }}</p>
                        </div>
                    </div>
                    <button type="button" id="closeReceiptModalBtn" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 pt-3">
                    <form @submit.prevent="submitReceipt">
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary small">{{ __('Tanggal Diterima') }} <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" v-model="receiptForm.receive_date" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-secondary small">{{ __('Nama Penerima') }}</label>
                                <input type="text" class="form-control" v-model="receiptForm.receiver_name" :placeholder="__('Contoh: Budi (Gudang)')">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold text-secondary small">{{ __('Catatan') }}</label>
                                <textarea class="form-control" rows="2" v-model="receiptForm.notes"></textarea>
                            </div>
                        </div>

                        <h6 class="fw-bold mb-3">{{ __('Rincian Barang Diterima') }}</h6>
                        <div class="table-responsive border rounded-3 mb-4">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ __('Produk') }}</th>
                                        <th class="text-center">{{ __('Dipesan') }}</th>
                                        <th class="text-center" style="width: 150px;">{{ __('Jml Diterima') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index) in receiptForm.items" :key="item.purchase_order_item_id">
                                        <td>{{ getProductName(item.purchase_order_item_id) }}</td>
                                        <td class="text-center">{{ getProductOrderedQty(item.purchase_order_item_id) }}</td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm text-center" v-model="item.received_quantity" min="0" :max="getProductOrderedQty(item.purchase_order_item_id)">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="text-end border-top pt-3">
                            <button type="button" class="btn btn-light rounded-pill px-4 me-2" data-bs-dismiss="modal">{{ __('Batal') }}</button>
                            <button type="submit" :disabled="processing" class="btn btn-success rounded-pill px-4">
                                <span v-if="processing" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                <i v-else class="feather feather-save me-2"></i>{{ processing ? __('Menyimpan...') : __('Simpan Penerimaan') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</template>

<style scoped>
@media print {
    .page-wrapper {
        margin: 0 !important;
        padding: 0 !important;
    }
    .printable-area {
        box-shadow: none !important;
        border: none !important;
    }
}
</style>
