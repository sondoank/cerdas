<template>
    <div>
        <div class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
        <div class="card-header bg-white border-0 py-4 d-flex justify-content-between align-items-center" style="border-radius: 16px 16px 0 0;">
            <div>
                <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-wallet me-2" style="color: #0f766e;"></i>{{ __('Metode Pembayaran (Rekening Bank)') }}</h5>
                <p class="text-muted small mb-0 mt-1">{{ __('Rekening yang aktif akan tampil otomatis di Invoice PDF untuk petunjuk pembayaran klien.') }}</p>
            </div>
            <button class="btn btn-sm text-white fw-bold shadow-sm" style="background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); border-radius: 8px; border: none;"
                @click="showAddForm = !showAddForm">
                <i class="fas fa-plus me-1 text-warning"></i> {{ __('Tambah Rekening') }}
            </button>
        </div>
        
        <div class="card-body p-4 pt-0">
            <div v-if="flash.success" class="alert border-0 shadow-sm mb-4 d-flex align-items-center" style="background: rgba(16,185,129,0.1); border-left: 4px solid #10b981 !important; border-radius: 10px;">
                <i class="fas fa-check-circle text-success me-2"></i> {{ flash.success }}
            </div>

            <!-- Add form -->
            <div v-if="showAddForm" class="p-4 mb-4 border" style="border-radius: 12px; background: #f0fdf4; border-color: #86efac !important;" >
                <h6 class="fw-bold mb-3" style="color: #166534;">{{ __('Tambah Rekening Baru') }}</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">{{ __('Nama Bank / E-Wallet') }}</label>
                        <input type="text" class="form-control shadow-sm" v-model="addForm.bank_name" :placeholder="__('Misal: Bank BCA')" style="border-radius: 8px;">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">{{ __('Nomor Rekening / No. VA') }}</label>
                        <input type="text" class="form-control shadow-sm" v-model="addForm.account_number" :placeholder="__('Misal: 1234567890')" style="border-radius: 8px;">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">{{ __('Nama Pemilik Rekening (a/n)') }}</label>
                        <input type="text" class="form-control shadow-sm" v-model="addForm.account_holder" :placeholder="__('Misal: PT Maju Mundur')" style="border-radius: 8px;">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">{{ __('Jenis') }}</label>
                        <select class="form-select shadow-sm" v-model="addForm.type" style="border-radius: 8px;">
                            <option value="bank">{{ __('Bank') }}</option>
                            <option value="ewallet">{{ __('E-Wallet (OVO, Dana, dll)') }}</option>
                            <option value="gateway">{{ __('Payment Gateway') }}</option>
                        </select>
                    </div>
                    <div class="col-12 text-end">
                        <button class="btn btn-light border me-2" @click="showAddForm = false">{{ __('Batal') }}</button>
                        <button class="btn fw-bold text-white shadow-sm" :disabled="addForm.processing"
                            style="background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); border-radius: 8px; border: none;"
                            @click="submitAdd">
                            {{ addForm.processing ? 'Menyimpan...' : 'Simpan Rekening' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- List -->
            <div v-if="localAccounts.length > 0" class="row g-3 mt-1">
                <div v-for="acc in localAccounts" :key="acc.id" class="col-md-6">
                    <div class="p-3 border d-flex align-items-center position-relative bank-card" style="border-radius: 12px; border-color: #e2e8f0; background: linear-gradient(120deg, #f8fafc 0%, #f1f5f9 100%);">
                        <div class="position-absolute top-0 end-0 mt-2 me-2">
                            <span class="badge rounded-pill" :class="acc.is_active ? 'bg-success' : 'bg-secondary'" style="font-size: 10px;">
                                {{ acc.is_active ? 'AKTIF' : 'NONAKTIF' }}
                            </span>
                        </div>
                        <div class="d-flex align-items-center justify-content-center me-3 text-white fw-bold shadow-sm" style="width: 48px; height: 48px; border-radius: 12px; background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); font-size: 11px; text-align: center; flex-shrink: 0;">
                            {{ acc.bank_name.substring(0,3).toUpperCase() }}
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <h6 class="fw-bold mb-0 text-truncate" style="font-size: 14px;">{{ acc.bank_name }}</h6>
                            <div class="text-muted fw-semibold small" style="letter-spacing: 1px;">{{ acc.account_number }}</div>
                            <div class="text-muted" style="font-size: 11px;">a/n {{ acc.account_holder }}</div>
                        </div>
                        <div class="ms-2 d-flex gap-1 flex-shrink-0">
                            <button class="btn btn-sm btn-light border" :title="__('Aktif/Nonaktif')" @click="toggleAccount(acc.id)">
                                <i :class="acc.is_active ? 'fas fa-toggle-on text-success' : 'fas fa-toggle-off text-muted'"></i>
                            </button>
                            <button class="btn btn-sm btn-light border" :title="__('Hapus')" @click="deleteAccount(acc.id)">
                                <i class="fas fa-trash-alt text-danger"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div v-else class="text-center py-5 text-muted">
                <i class="fas fa-credit-card fa-2x mb-2 opacity-25"></i><br>
                {{ __('Belum ada rekening yang terdaftar. Klik') }} <strong>{{ __('"Tambah Rekening"') }}</strong> {{ __('di atas.') }}
            </div>
        </div>
    </div>

        <!-- Panduan Rekening Bank - Collapsible -->
        <div class="mt-3">
            <div class="d-flex align-items-center justify-content-between gap-3 px-4 py-3 guide-banner"
                 style="border-radius: 14px; background: linear-gradient(135deg, #0d2137 0%, #0f2744 50%, #0a1f38 100%); cursor: pointer; user-select: none;"
                 @click="showPaymentGuide = !showPaymentGuide">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" style="width: 44px; height: 44px; background: rgba(251,191,36,0.15); border: 1px solid rgba(251,191,36,0.3);">
                        <i class="fas fa-book-open" style="color: #fbbf24;"></i>
                    </div>
                    <div>
                        <div style="font-size: 10px; font-weight: 700; letter-spacing: 1.5px; color: #fbbf24; text-transform: uppercase; margin-bottom: 2px;">{{ __('Edukasi & Panduan') }}</div>
                        <h6 class="fw-bold mb-0" style="color: #fbbf24; font-size: 15px;">{{ __('Panduan Rekening Bank') }}</h6>
                        <p class="mb-0" style="font-size: 12px; color: rgba(255,255,255,0.55);">{{ __('Pahami alur pencetakan nomor rekening di invoice.') }}</p>
                    </div>
                </div>
                <button type="button" class="btn fw-bold d-flex align-items-center gap-2 flex-shrink-0"
                        style="background: #fbbf24; color: #1e293b; border-radius: 40px; font-size: 13px; padding: 8px 18px; border: none; box-shadow: 0 4px 12px rgba(251,191,36,0.4); transition: all 0.2s ease;"
                        @click.stop="showPaymentGuide = !showPaymentGuide">
                    {{ showPaymentGuide ? __('Sembunyikan') : __('Lihat Panduan') }}
                    <i :class="showPaymentGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="font-size: 11px;"></i>
                </button>
            </div>

            <!-- Collapsible Content -->
            <div v-show="showPaymentGuide" class="guide-content mt-4 bg-white p-4" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #0ea5e9; font-size: 15px;"><i class="fas fa-university me-2"></i>1. {{ __('Fungsi Halaman Rekening') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Halaman ini digunakan untuk mendaftarkan nomor rekening bank, Virtual Account (VA), atau e-wallet resmi milik perusahaan Anda (seperti <span class=\'fw-bold text-slate-800\'>BCA, Mandiri, PayPal, dll</span>). Anda dapat menambahkan lebih dari satu rekening.')"></p>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #10b981; font-size: 15px;"><i class="fas fa-print me-2"></i>2. {{ __('Integrasi ke Invoice (Faktur)') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Setiap rekening yang Anda daftarkan dan aktifkan (toggle warna <span class=\'text-success fw-bold\'>hijau menyala</span>) di sini akan secara otomatis tercetak di bagian <span class=\'badge bg-primary-light text-primary px-1 py-0\'>&quot;Informasi Pembayaran&quot;</span> pada setiap dokumen PDF Invoice/Faktur tagihan yang Anda kirimkan ke klien.')"></p>
                </div>
                
                <div class="mb-0">
                    <h6 class="fw-bold mb-2" style="color: #d97706; font-size: 15px;"><i class="fas fa-smile-beam me-2"></i>3. {{ __('Kemudahan Klien') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Dengan tercetaknya nomor rekening di dokumen tagihan, Anda akan <strong class=\'text-warning\'>sangat memudahkan klien/pelanggan Anda</strong> untuk mengetahui ke mana mereka harus mentransfer dana. Hal ini akan <span class=\'badge bg-success-light text-success px-1 py-0\'>mempercepat proses pelunasan piutang Anda</span>.')"></p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useForm, usePage, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import Swal from 'sweetalert2';

const props = defineProps({
    paymentAccounts: { type: Array, default: () => [] }
});

const page = usePage();
const flash = computed(() => page.props.flash ?? {});

const showPaymentGuide = ref(false);
const localAccounts = computed(() => page.props.paymentAccounts ?? props.paymentAccounts);
const showAddForm = ref(false);

const addForm = useForm({
    bank_name: '',
    account_number: '',
    account_holder: '',
    type: 'bank',
});

const submitAdd = () => {
    addForm.post('/finance/payment-accounts', {
        preserveScroll: true,
        onSuccess: () => {
            addForm.reset();
            showAddForm.value = false;
        }
    });
};

const toggleAccount = (id) => {
    router.patch(`/finance/payment-accounts/${id}/toggle`, {}, { preserveScroll: true });
};

const deleteAccount = (id) => {
    Swal.fire({
        title: window.__ ? window.__('Hapus Rekening?') : 'Hapus Rekening?',
        text: window.__ ? window.__('Rekening ini akan dihapus permanen dari daftar.') : 'Rekening ini akan dihapus permanen dari daftar.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: window.__ ? window.__('Ya, Hapus') : 'Ya, Hapus',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/finance/payment-accounts/${id}`, { preserveScroll: true });
        }
    });
};
</script>

<style scoped>
.bank-card { transition: all 0.2s ease; }
.bank-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.08) !important; border-color: #0f766e !important; }
</style>
