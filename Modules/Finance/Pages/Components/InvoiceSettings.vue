<template>
    <div>
        <div class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
        <div class="card-header bg-white border-0 py-4" style="border-radius: 16px 16px 0 0;">
            <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-file-invoice-dollar me-2" style="color: #0f766e;"></i>{{ __('Pengaturan Faktur (Invoice)') }}</h5>
            <p class="text-muted small mb-0 mt-1">{{ __('Sesuaikan format penomoran, termin pembayaran, dan catatan kaki untuk semua invoice.') }}</p>
        </div>
        
        <div class="card-body p-4 pt-0">
            <div v-if="flash.success" class="alert border-0 shadow-sm mb-4 d-flex align-items-center" style="background: rgba(16,185,129,0.1); border-left: 4px solid #10b981 !important; border-radius: 10px;">
                <i class="fas fa-check-circle text-success me-2"></i> {{ flash.success }}
            </div>

            <!-- Format Nomor Invoice -->
            <div class="mb-4">
                <label class="form-label fw-bold" style="color: #1e293b;">{{ __('Awalan (Prefix) Nomor Invoice') }}</label>
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="input-group shadow-sm" style="border-radius: 8px; border: 1px solid #cbd5e1; overflow: hidden;">
                            <span class="input-group-text bg-light border-0 text-muted"><i class="fas fa-hashtag"></i></span>
                            <input type="text" class="form-control border-0" v-model="form.invoice_prefix" :placeholder="__('Contoh: INV-2026-')" style="background: #fff;">
                        </div>
                    </div>
                </div>
                <div class="mt-2 text-muted small">
                    {{ __('Contoh hasil nomor invoice:') }} <strong class="fw-bold" style="color: #0f766e;">{{ form.invoice_prefix || 'INV-' }}00001</strong>
                </div>
            </div>

            <!-- Termin Pembayaran -->
            <div class="mb-4">
                <label class="form-label fw-bold" style="color: #1e293b;">{{ __('Jatuh Tempo Default (Termin)') }}</label>
                <div class="row g-3">
                    <div class="col-md-4" v-for="opt in termOptions" :key="opt.value">
                        <label class="radio-card w-100" :class="{ 'active': form.payment_terms == opt.value }">
                            <input type="radio" v-model="form.payment_terms" :value="opt.value" class="d-none">
                            <div class="fw-bold small">{{ opt.label }}</div>
                            <div class="text-muted" style="font-size: 11px;">{{ opt.desc }}</div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Terms and Conditions -->
            <div class="mb-4">
                <label class="form-label fw-bold" style="color: #1e293b;">{{ __('Syarat & Ketentuan (Tercetak di Bawah Invoice)') }}</label>
                <div class="custom-textarea-wrapper">
                    <textarea class="form-control border-0 bg-transparent p-3" v-model="form.invoice_terms" rows="4" :placeholder="__('Misal: 1. Pembayaran tidak dapat dikembalikan...')"></textarea>
                </div>
            </div>
            
            <div class="text-end mt-4">
                <button type="button" class="btn fw-bold px-4 py-2 shadow-sm text-white" :disabled="form.processing"
                    style="background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); border-radius: 8px; border: none;"
                    @click="saveSettings">
                    <i class="fas fa-save me-2 text-warning"></i>
                    {{ form.processing ? 'Menyimpan...' : 'Simpan Pengaturan Faktur' }}
                </button>
            </div>
        </div>
    </div>

        <!-- Panduan Pengaturan Faktur - Collapsible -->
        <div class="mt-3">
            <div class="d-flex align-items-center justify-content-between gap-3 px-4 py-3 guide-banner"
                 style="border-radius: 14px; background: linear-gradient(135deg, #0d2137 0%, #0f2744 50%, #0a1f38 100%); cursor: pointer; user-select: none;"
                 @click="showInvoiceGuide = !showInvoiceGuide">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" style="width: 44px; height: 44px; background: rgba(251,191,36,0.15); border: 1px solid rgba(251,191,36,0.3);">
                        <i class="fas fa-book-open" style="color: #fbbf24;"></i>
                    </div>
                    <div>
                        <div style="font-size: 10px; font-weight: 700; letter-spacing: 1.5px; color: #fbbf24; text-transform: uppercase; margin-bottom: 2px;">{{ __('Edukasi & Panduan') }}</div>
                        <h6 class="fw-bold mb-0" style="color: #fbbf24; font-size: 15px;">{{ __('Panduan Pengaturan Faktur') }}</h6>
                        <p class="mb-0" style="font-size: 12px; color: rgba(255,255,255,0.55);">{{ __('Pelajari cara mengonfigurasi standar penagihan Anda.') }}</p>
                    </div>
                </div>
                <button type="button" class="btn fw-bold d-flex align-items-center gap-2 flex-shrink-0"
                        style="background: #fbbf24; color: #1e293b; border-radius: 40px; font-size: 13px; padding: 8px 18px; border: none; box-shadow: 0 4px 12px rgba(251,191,36,0.4); transition: all 0.2s ease;"
                        @click.stop="showInvoiceGuide = !showInvoiceGuide">
                    {{ showInvoiceGuide ? __('Sembunyikan') : __('Lihat Panduan') }}
                    <i :class="showInvoiceGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="font-size: 11px;"></i>
                </button>
            </div>

            <!-- Collapsible Content -->
            <div v-show="showInvoiceGuide" class="guide-content mt-4 bg-white p-4" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                <p class="text-muted mb-4 small" style="line-height: 1.7; text-align: justify;" v-html="__('Halaman ini digunakan untuk mengatur format baku yang akan terpasang di setiap dokumen <strong class=\'text-slate-800\'>Faktur (Invoice) baru</strong> yang Anda buat. Dengan mengaturnya di sini, Anda <span class=\'fw-bold text-success\'>tidak perlu mengetik ulang</span> aturan dan format yang sama setiap kali menagih klien.')"></p>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #0ea5e9; font-size: 15px;"><i class="fas fa-hashtag me-2"></i>1. {{ __('Awalan (Prefix) Nomor Invoice') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Menentukan format awal nomor seri dokumen Anda. Misalnya, jika Anda mengatur <span class=\'badge bg-primary-light text-primary px-1 py-0\'>&quot;INV-2026-&quot;</span>, sistem akan otomatis mengurutkan faktur berikutnya menjadi INV-2026-00001, INV-2026-00002, dan seterusnya. Ini membuat pembukuan terlihat <strong class=\'text-slate-800\'>rapi dan profesional</strong>.')"></p>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #10b981; font-size: 15px;"><i class="fas fa-calendar-check me-2"></i>2. {{ __('Jatuh Tempo Default (Termin)') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Anda bisa mengatur standar waktu tunggu pembayaran (misalnya: <strong class=\'text-warning\'>Net 30</strong> yang berarti 30 hari). Sistem akan <span class=\'fw-bold text-success\'>otomatis menghitung</span> tanggal jatuh tempo setiap kali Anda menerbitkan faktur baru berdasarkan tanggal penerbitannya, sehingga Anda tidak perlu menghitung hari secara manual.')"></p>
                </div>
                
                <div class="mb-0">
                    <h6 class="fw-bold mb-2" style="color: #d97706; font-size: 15px;"><i class="fas fa-file-contract me-2"></i>3. {{ __('Syarat & Ketentuan (T&C)') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Teks yang Anda masukkan di sini akan <strong class=\'text-slate-800\'>selalu dicetak di bagian paling bawah</strong> pada semua dokumen PDF invoice. Anda dapat memanfaatkannya untuk menuliskan aturan baku seperti: &quot;Barang yang sudah dibeli tidak dapat ditukar&quot;, atau &quot;Denda keterlambatan 2% per bulan&quot;. Kehadiran S&amp;K akan <span class=\'badge bg-success-light text-success px-1 py-0\'>memberikan kekuatan hukum yang jelas</span> bagi tagihan Anda.')"></p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import { computed } from 'vue';

const props = defineProps({
    financeSettings: { type: Object, default: () => ({}) }
});

const page = usePage();
const flash = computed(() => page.props.flash ?? {});

const termOptions = [
    { value: 0,  label: 'Cash On Delivery (COD)', desc: 'Langsung Lunas' },
    { value: 15, label: 'Net 15', desc: '15 Hari Jatuh Tempo' },
    { value: 30, label: 'Net 30', desc: '30 Hari Jatuh Tempo' },
];

const form = useForm({
    invoice_prefix: props.financeSettings.invoice_prefix ?? 'INV-',
    payment_terms:  props.financeSettings.payment_terms ?? 0,
    invoice_terms:  props.financeSettings.invoice_terms ?? '',
});

const showInvoiceGuide = ref(false);

const saveSettings = () => {
    form.post('/finance/settings', { preserveScroll: true });
};
</script>

<style scoped>
.radio-card {
    display: block;
    padding: 12px 16px;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    color: #475569;
}
.radio-card:hover { border-color: #0f766e; background-color: rgba(15,118,110,0.05); }
.radio-card.active { border-color: #0f766e; background-color: rgba(15,118,110,0.1); color: #0f766e; }
.custom-textarea-wrapper {
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    transition: all 0.2s;
}
.custom-textarea-wrapper:focus-within { border-color: #0f766e; }
.custom-textarea-wrapper textarea:focus { outline: none; box-shadow: none; }
</style>
