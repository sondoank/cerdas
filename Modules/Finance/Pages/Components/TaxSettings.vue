<template>
    <div>
        <div class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
        <div class="card-header bg-white border-0 py-4" style="border-radius: 16px 16px 0 0;">
            <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-percent me-2" style="color: #0f766e;"></i>{{ __('Pengaturan Pajak (Tax)') }}</h5>
            <p class="text-muted small mb-0 mt-1">{{ __('Konfigurasi persentase pajak default untuk transaksi dan tagihan perusahaan.') }}</p>
        </div>
        
        <div class="card-body p-4 pt-0">
            <div v-if="flash.success" class="alert border-0 shadow-sm mb-4 d-flex align-items-center" style="background: rgba(16,185,129,0.1); border-left: 4px solid #10b981 !important; border-radius: 10px;">
                <i class="fas fa-check-circle text-success me-2"></i> {{ flash.success }}
            </div>

            <!-- PPN Section -->
            <div class="p-4 mb-4 border" style="border-radius: 12px; border-color: #e2e8f0; background: #f8fafc;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-1" style="color: #1e293b;">{{ __('Pajak Pertambahan Nilai (PPN)') }}</h6>
                        <span class="text-muted small">{{ __('Aktifkan untuk menerapkan PPN secara otomatis pada setiap Invoice baru.') }}</span>
                    </div>
                    <div class="form-check form-switch custom-switch-teal">
                        <input class="form-check-input shadow-sm" type="checkbox" role="switch" v-model="form.ppn_active" id="ppnSwitch" style="height: 24px; width: 48px; cursor: pointer;">
                    </div>
                </div>
                <div v-if="form.ppn_active" class="row mt-3 pt-3 border-top border-light fade-in">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">{{ __('Persentase PPN (%)') }}</label>
                        <div class="input-group" style="border-radius: 8px; border: 1px solid #cbd5e1; overflow: hidden;">
                            <input type="number" class="form-control border-0" v-model="form.ppn_rate" min="0" max="100" style="background: #fff;">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fas fa-percentage"></i></span>
                        </div>
                        <p class="small text-muted mt-1 mb-0">{{ __('* Standar PPN: 11% atau 12%.') }}</p>
                    </div>
                </div>
            </div>

            <!-- PPh Section -->
            <div class="p-4 mb-4 border" style="border-radius: 12px; border-color: #e2e8f0; background: #f8fafc;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold mb-1" style="color: #1e293b;">{{ __('Pajak Penghasilan (PPh)') }}</h6>
                        <span class="text-muted small">{{ __('Potongan pajak penghasilan untuk pembayaran dari klien tertentu.') }}</span>
                    </div>
                    <div class="form-check form-switch custom-switch-teal">
                        <input class="form-check-input shadow-sm" type="checkbox" role="switch" v-model="form.pph_active" id="pphSwitch" style="height: 24px; width: 48px; cursor: pointer;">
                    </div>
                </div>
                <div v-if="form.pph_active" class="row mt-3 pt-3 border-top border-light fade-in">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small text-muted">{{ __('Tarif PPh (%)') }}</label>
                        <div class="input-group" style="border-radius: 8px; border: 1px solid #cbd5e1; overflow: hidden;">
                            <input type="number" step="0.1" class="form-control border-0" v-model="form.pph_rate" min="0" max="100" style="background: #fff;">
                            <span class="input-group-text bg-white border-0 text-muted"><i class="fas fa-percentage"></i></span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-end mt-4">
                <button type="button" class="btn fw-bold px-4 py-2 shadow-sm text-white" :disabled="form.processing"
                    style="background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); border-radius: 8px; border: none;"
                    @click="saveSettings">
                    <i class="fas fa-save me-2 text-warning"></i>
                    {{ form.processing ? 'Menyimpan...' : 'Simpan Pengaturan Pajak' }}
                </button>
            </div>
        </div>
    </div>

        <!-- Panduan Pengaturan Pajak - Collapsible -->
        <div class="mt-3">
            <div class="d-flex align-items-center justify-content-between gap-3 px-4 py-3 guide-banner"
                 style="border-radius: 14px; background: linear-gradient(135deg, #0d2137 0%, #0f2744 50%, #0a1f38 100%); cursor: pointer; user-select: none;"
                 @click="showTaxGuide = !showTaxGuide">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" style="width: 44px; height: 44px; background: rgba(251,191,36,0.15); border: 1px solid rgba(251,191,36,0.3);">
                        <i class="fas fa-book-open" style="color: #fbbf24;"></i>
                    </div>
                    <div>
                        <div style="font-size: 10px; font-weight: 700; letter-spacing: 1.5px; color: #fbbf24; text-transform: uppercase; margin-bottom: 2px;">{{ __('Edukasi & Panduan') }}</div>
                        <h6 class="fw-bold mb-0" style="color: #fbbf24; font-size: 15px;">{{ __('Panduan Pengaturan Pajak') }}</h6>
                        <p class="mb-0" style="font-size: 12px; color: rgba(255,255,255,0.55);">{{ __('Pahami cara sistem menangani pajak secara otomatis.') }}</p>
                    </div>
                </div>
                <button type="button" class="btn fw-bold d-flex align-items-center gap-2 flex-shrink-0"
                        style="background: #fbbf24; color: #1e293b; border-radius: 40px; font-size: 13px; padding: 8px 18px; border: none; box-shadow: 0 4px 12px rgba(251,191,36,0.4); transition: all 0.2s ease;"
                        @click.stop="showTaxGuide = !showTaxGuide">
                    {{ showTaxGuide ? 'Sembunyikan' : 'Lihat Panduan' }}
                    <i :class="showTaxGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="font-size: 11px;"></i>
                </button>
            </div>

            <!-- Collapsible Content -->
            <div v-show="showTaxGuide" class="guide-content mt-4 bg-white p-4" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                <p class="text-muted mb-4 small" style="line-height: 1.7; text-align: justify;" v-html="__('Halaman ini digunakan untuk mengatur standar nilai pajak (persentase) yang berlaku umum di dalam operasional bisnis Anda. Sistem AiWhat akan menggunakan pengaturan ini sebagai <span class=\'badge bg-primary-light text-primary px-2 py-0\'>&quot;Nilai Default (Bawaan)&quot;</span> untuk <span class=\'fw-bold text-success\'>mempercepat kerja Anda</span>.')"></p>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #0ea5e9; font-size: 15px;"><i class="fas fa-file-invoice-dollar me-2"></i>{{ __('1. Pajak Pertambahan Nilai (PPN)') }}</h6>
                    <p class="small text-muted mb-1" style="line-height: 1.7; text-align: justify;" v-html="__('Pajak yang dibebankan kepada konsumen atas setiap transaksi jual beli (Standar di Indonesia saat ini adalah <strong class=\'text-slate-800\'>11% atau 12%</strong>).')"></p>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('<strong class=\'text-success\'>Efek jika diaktifkan:</strong> Setiap kali Anda membuat Invoice/Tagihan baru, sistem akan <span class=\'text-success fw-bold\'>secara otomatis</span> menambahkan baris tagihan PPN sesuai persentase yang Anda atur di sini.')"></p>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #10b981; font-size: 15px;"><i class="fas fa-hand-holding-usd me-2"></i>{{ __('2. Pajak Penghasilan (PPh)') }}</h6>
                    <p class="small text-muted mb-1" style="line-height: 1.7; text-align: justify;" v-html="__('Pemotongan pajak yang biasanya dilakukan oleh pihak klien (pemungut pajak) atas pembayaran jasa/barang yang kita berikan (misal: PPh Pasal 23 sebesar <strong class=\'text-slate-800\'>2%</strong>).')"></p>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('<strong class=\'text-success\'>Efek jika diaktifkan:</strong> Saat Anda mencatat penerimaan pembayaran (pelunasan) dari klien, sistem akan otomatis menyediakan kolom potongan PPh untuk dicatat sebagai <span class=\'badge bg-warning-light text-warning px-1 py-0\'>Pajak Dibayar di Muka</span>.')"></p>
                </div>
                
                <div class="p-3 mt-3" style="border-radius: 10px; background: rgba(59, 130, 246, 0.08); border: 1px dashed rgba(59, 130, 246, 0.3);">
                    <p class="small mb-0" style="color: #1e3a8a; line-height: 1.7; text-align: justify;" v-html="__('<i class=\'fas fa-check-circle me-1\'></i> <strong class=\'text-primary\'>Sifatnya Fleksibel:</strong> Jangan khawatir! Meskipun Anda sudah mengatur pajaknya di sini, pada saat Anda membuat sebuah Invoice secara satuan nanti, Anda <strong class=\'text-slate-800\'>tetap bebas untuk menonaktifkan atau mengubah besaran pajak secara manual</strong> khusus untuk transaksi/klien tersebut jika dibutuhkan.')"></p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    financeSettings: { type: Object, default: () => ({}) }
});

const page = usePage();
const flash = computed(() => page.props.flash ?? {});

const form = useForm({
    ppn_active: props.financeSettings.ppn_active ?? false,
    ppn_rate:   props.financeSettings.ppn_rate ?? 11,
    pph_active: props.financeSettings.pph_active ?? false,
    pph_rate:   props.financeSettings.pph_rate ?? 2.5,
});

const showTaxGuide = ref(false);

const saveSettings = () => {
    form.post('/finance/settings', {
        preserveScroll: true,
    });
};
</script>

<style scoped>
.custom-switch-teal .form-check-input:checked {
    background-color: #0f766e;
    border-color: #0f766e;
}
.fade-in { animation: fadeIn 0.3s ease-in-out; }
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
