<template>
    <div>
        <div class="card border-0 shadow-sm" style="border-radius: 12px; background: #ffffff;">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0;">
            <h5 class="fw-bold mb-0">{{ __('Pengaturan Mapping Integrasi') }}</h5>
        </div>
        <div class="card-body p-4">
            <p class="text-muted mb-4">{{ __('Pilih kategori keuangan yang akan digunakan sebagai "jembatan otomatis" saat ada transaksi dari modul lain (seperti POS Kasir atau HRD).') }}</p>

            <form @submit.prevent="saveMappings">
                <div class="row g-4">
                    <!-- Mapping POS -->
                    <div class="col-md-6">
                        <div class="p-3 border rounded bg-light">
                            <h6 class="fw-bold text-primary mb-3"><i class="fas fa-shopping-cart"></i> {{ __('POS Kasir') }}</h6>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">
                                    {{ __('Kategori Penerimaan Kas (Debit)') }}
                                    <i class="fas fa-question-circle text-primary ms-1" data-bs-toggle="tooltip" data-bs-placement="top" :title="__('Pilih laci Kas/Bank yang akan bertambah jika ada pembayaran di Kasir.')"></i>
                                </label>
                                <select class="form-select" v-model="form.pos_cash_account">
                                    <option value="">{{ __('-- Pilih Kategori Kas --') }}</option>
                                    <option v-for="acc in assetAccounts" :key="acc.id" :value="acc.id">
                                        {{ acc.code }} - {{ acc.name }}
                                    </option>
                                </select>
                            </div>

                            <div class="mb-0">
                                <label class="form-label small fw-semibold">
                                    {{ __('Kategori Pendapatan Penjualan (Kredit)') }}
                                    <i class="fas fa-question-circle text-primary ms-1" data-bs-toggle="tooltip" data-bs-placement="top" :title="__('Pilih laci Pendapatan yang akan bertambah jika ada pembayaran di Kasir.')"></i>
                                </label>
                                <select class="form-select" v-model="form.pos_revenue_account">
                                    <option value="">{{ __('-- Pilih Kategori Pendapatan --') }}</option>
                                    <option v-for="acc in revenueAccounts" :key="acc.id" :value="acc.id">
                                        {{ acc.code }} - {{ acc.name }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Mapping HRD -->
                    <div class="col-md-6">
                        <div class="p-3 border rounded bg-light">
                            <h6 class="fw-bold text-success mb-3"><i class="fas fa-users"></i> {{ __('Kelola HRD (Payroll)') }}</h6>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">
                                    {{ __('Kategori Biaya Gaji (Debit)') }}
                                    <i class="fas fa-question-circle text-success ms-1" data-bs-toggle="tooltip" data-bs-placement="top" :title="__('Pilih laci Beban/Biaya yang akan bertambah jika Anda membayar gaji.')"></i>
                                </label>
                                <select class="form-select" v-model="form.hr_expense_account">
                                    <option value="">{{ __('-- Pilih Kategori Biaya --') }}</option>
                                    <option v-for="acc in expenseAccounts" :key="acc.id" :value="acc.id">
                                        {{ acc.code }} - {{ acc.name }}
                                    </option>
                                </select>
                            </div>

                            <div class="mb-0">
                                <label class="form-label small fw-semibold">
                                    {{ __('Kategori Pengeluaran Kas (Kredit)') }}
                                    <i class="fas fa-question-circle text-success ms-1" data-bs-toggle="tooltip" data-bs-placement="top" :title="__('Pilih laci Kas/Bank yang akan berkurang saat Anda membayar gaji.')"></i>
                                </label>
                                <select class="form-select" v-model="form.hr_cash_account">
                                    <option value="">{{ __('-- Pilih Kategori Kas --') }}</option>
                                    <option v-for="acc in assetAccounts" :key="acc.id" :value="acc.id">
                                        {{ acc.code }} - {{ acc.name }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <button type="submit" class="btn px-4 fw-bold transition-all" style="background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 40px; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.5); font-size: 13px; border: 1px solid #14b8a6;" :disabled="form.processing">
                        <i class="fas fa-save me-1"></i> {{ form.processing ? __('Menyimpan...') : __('Simpan Pengaturan') }}
                    </button>
                </div>
            </form>
        </div>


        </div>

        <!-- Panduan Mapping Integrasi - Collapsible -->
        <div class="mt-3">
            <div class="d-flex align-items-center justify-content-between gap-3 px-4 py-3 guide-banner"
                 style="border-radius: 14px; background: linear-gradient(135deg, #0d2137 0%, #0f2744 50%, #0a1f38 100%); cursor: pointer; user-select: none;"
                 @click="showMappingGuide = !showMappingGuide">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" style="width: 44px; height: 44px; background: rgba(251,191,36,0.15); border: 1px solid rgba(251,191,36,0.3);">
                        <i class="fas fa-book-open" style="color: #fbbf24;"></i>
                    </div>
                    <div>
                        <div style="font-size: 10px; font-weight: 700; letter-spacing: 1.5px; color: #fbbf24; text-transform: uppercase; margin-bottom: 2px;">{{ __('Edukasi & Panduan') }}</div>
                        <h6 class="fw-bold mb-0" style="color: #fbbf24; font-size: 15px;">{{ __('Panduan Mapping Integrasi') }}</h6>
                        <p class="mb-0" style="font-size: 12px; color: rgba(255,255,255,0.55);">{{ __('Pelajari cara kerja jembatan otomatis antar modul.') }}</p>
                    </div>
                </div>
                <button type="button" class="btn fw-bold d-flex align-items-center gap-2 flex-shrink-0"
                        style="background: #fbbf24; color: #1e293b; border-radius: 40px; font-size: 13px; padding: 8px 18px; border: none; box-shadow: 0 4px 12px rgba(251,191,36,0.4); transition: all 0.2s ease;"
                        @click.stop="showMappingGuide = !showMappingGuide">
                    {{ showMappingGuide ? 'Sembunyikan' : 'Lihat Panduan' }}
                    <i :class="showMappingGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="font-size: 11px;"></i>
                </button>
            </div>

            <!-- Collapsible Content -->
            <div v-show="showMappingGuide" class="guide-content mt-4 bg-white p-4" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                <p class="text-muted mb-4 small" style="line-height: 1.7; text-align: justify;" v-html="__('<strong class=\'text-slate-800\'>Apa itu Mapping Integrasi?</strong> Fitur ini berfungsi sebagai <span class=\'badge bg-primary-light text-primary px-2 py-0\'>&quot;Jembatan Otomatis&quot;</span>. Alih-alih Anda mencatat manual setiap kali ada penjualan di kasir atau pembayaran gaji karyawan, sistem ini akan mencatatnya <span class=\'text-success fw-bold\'>secara otomatis</span> ke Riwayat Transaksi keuangan Anda. Data dari modul lain (POS Kasir, Payroll HRD) akan secara ajaib masuk ke pembukuan Anda tanpa perlu input dua kali!')"></p>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #0ea5e9; font-size: 15px;"><i class="fas fa-shopping-cart me-2"></i>{{ __('1. POS Kasir') }}</h6>
                    <p class="small text-muted mb-1" style="line-height: 1.7; text-align: justify;" v-html="__('<strong class=\'text-success\'>Kategori Penerimaan Kas (Debit):</strong> Tentukan laci kas atau rekening bank mana yang akan bertambah saldonya setiap kali ada transaksi penjualan tunai di mesin kasir (POS).')"></p>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('<strong class=\'text-success\'>Kategori Pendapatan Penjualan (Kredit):</strong> Tentukan akun pendapatan yang akan digunakan untuk mencatat hasil penjualan dari transaksi kasir tersebut.')"></p>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #10b981; font-size: 15px;"><i class="fas fa-users me-2"></i>{{ __('2. Kelola HRD (Payroll)') }}</h6>
                    <p class="small text-muted mb-1" style="line-height: 1.7; text-align: justify;" v-html="__('<strong class=\'text-danger\'>Kategori Biaya Gaji (Debit):</strong> Tentukan akun beban/biaya yang akan menampung seluruh pengeluaran untuk gaji karyawan saat proses penggajian (payroll) dijalankan.')"></p>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('<strong class=\'text-danger\'>Kategori Pengeluaran Kas (Kredit):</strong> Tentukan laci kas atau rekening bank mana yang saldonya akan berkurang untuk membayar gaji karyawan tersebut.')"></p>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #d97706; font-size: 15px;"><i class="fas fa-lightbulb me-2"></i>{{ __('3. Saran Pengisian / Trik') }}</h6>
                    <ul class="small text-muted ps-3 mb-0" style="line-height: 1.7; text-align: justify;">
                        <li v-html="__('<strong class=\'text-slate-800\'>Penerimaan Kas (POS):</strong> Pilih kategori <span class=\'badge bg-light text-dark border px-1 py-0\'>Kas Utama</span> atau Bank.')"></li>
                        <li v-html="__('<strong class=\'text-slate-800\'>Pendapatan (POS):</strong> Pilih kategori <span class=\'badge bg-light text-dark border px-1 py-0\'>Pendapatan Penjualan</span>.')"></li>
                        <li v-html="__('<strong class=\'text-slate-800\'>Biaya Gaji (HRD):</strong> Pilih kategori <span class=\'badge bg-light text-dark border px-1 py-0\'>Beban Gaji Karyawan</span>.')"></li>
                        <li v-html="__('<strong class=\'text-slate-800\'>Pengeluaran Kas (HRD):</strong> Pilih sumber dana, misal <span class=\'badge bg-light text-dark border px-1 py-0\'>Kas Utama</span> atau Bank Perusahaan.')"></li>
                    </ul>
                </div>
                
                <div class="p-3 mt-3" style="border-radius: 10px; background: rgba(59, 130, 246, 0.08); border: 1px dashed rgba(59, 130, 246, 0.3);">
                    <p class="small mb-0" style="color: #1e3a8a; line-height: 1.7; text-align: justify;">
                        <i class="fas fa-check-circle me-1"></i> <strong>{{ __('Cukup Atur Sekali:') }}</strong> {{ __('Anda hanya perlu mengatur pilihan ini satu kali saja di awal. Setelah itu, biarkan sistem yang bekerja secara cerdas (autopilot) di latar belakang setiap kali transaksi terjadi!') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import * as bootstrap from 'bootstrap';

const props = defineProps({
    accounts: Array,
    mappings: Array
});

// Computed properties for filtering accounts
const assetAccounts = computed(() => props.accounts.filter(a => a.type === 'asset'));
const revenueAccounts = computed(() => props.accounts.filter(a => a.type === 'revenue'));
const expenseAccounts = computed(() => props.accounts.filter(a => a.type === 'expense'));

const form = useForm({
    pos_cash_account: '',
    pos_revenue_account: '',
    hr_expense_account: '',
    hr_cash_account: '',
});

const showMappingGuide = ref(false);

// Load existing mappings
onMounted(() => {
    props.mappings.forEach(m => {
        if (m.module_name === 'pos' && m.event_name === 'sale_cash') form.pos_cash_account = m.account_id;
        if (m.module_name === 'pos' && m.event_name === 'sale_revenue') form.pos_revenue_account = m.account_id;
        if (m.module_name === 'hr' && m.event_name === 'payroll_expense') form.hr_expense_account = m.account_id;
        if (m.module_name === 'hr' && m.event_name === 'payroll_cash') form.hr_cash_account = m.account_id;
    });

    // Initialize Tooltips
    setTimeout(() => {
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    }, 100);
});

const saveMappings = () => {
    form.post('/finance-mappings', {
        preserveScroll: true,
        onSuccess: () => {
            Swal.fire({
                icon: 'success',
                title: window.__ ? window.__('Berhasil!') : 'Berhasil!',
                text: window.__ ? window.__('Pengaturan mapping berhasil disimpan.') : 'Tersimpan.',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
};
</script>
