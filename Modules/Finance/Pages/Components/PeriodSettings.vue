<template>
    <div>
        <div class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
        <div class="card-header bg-white border-0 py-4" style="border-radius: 16px 16px 0 0;">
            <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-calendar-alt me-2" style="color: #0f766e;"></i>{{ __('Periode & Tutup Buku') }}</h5>
            <p class="text-muted small mb-0 mt-1">{{ __('Atur rentang tahun buku dan lakukan penguncian laporan keuangan tahunan.') }}</p>
        </div>

        <div class="card-body p-4 pt-0">
            <div v-if="flash.success" class="alert border-0 shadow-sm mb-4 d-flex align-items-center" style="background: rgba(16,185,129,0.1); border-left: 4px solid #10b981 !important; border-radius: 10px;">
                <i class="fas fa-check-circle text-success me-2"></i> {{ flash.success }}
            </div>
            <div v-if="flash.error" class="alert border-0 shadow-sm mb-4 d-flex align-items-center" style="background: rgba(220,38,38,0.1); border-left: 4px solid #dc2626 !important; border-radius: 10px;">
                <i class="fas fa-times-circle text-danger me-2"></i> {{ flash.error }}
            </div>

            <div class="row g-4">
                <!-- Fiscal Year Settings -->
                <div class="col-md-6">
                    <div class="p-4 border h-100" style="border-radius: 12px; border-color: #e2e8f0; background: #f8fafc;">
                        <h6 class="fw-bold mb-3" style="color: #1e293b;"><i class="fas fa-clock text-muted me-2"></i>{{ __('Tahun Buku Berjalan') }}</h6>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">{{ __('Bulan Awal') }}</label>
                            <select class="form-select shadow-sm" style="border-radius: 8px; border-color: #cbd5e1;" v-model="periodForm.fiscal_year_start">
                                <option v-for="m in months" :key="m.value" :value="m.value">{{ m.label }}</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">{{ __('Bulan Akhir') }}</label>
                            <select class="form-select shadow-sm" style="border-radius: 8px; border-color: #cbd5e1;" v-model="periodForm.fiscal_year_end">
                                <option v-for="m in months" :key="m.value" :value="m.value">{{ m.label }}</option>
                            </select>
                        </div>
                        <button type="button" class="btn fw-bold w-100 mt-2" :disabled="periodForm.processing"
                            style="background: rgba(15, 118, 110, 0.1); color: #0f766e; border-radius: 8px; border: 1px solid rgba(15,118,110,0.3);"
                            @click="savePeriod">
                            {{ periodForm.processing ? 'Menyimpan...' : 'Simpan Periode' }}
                        </button>
                    </div>
                </div>

                <!-- Close Books -->
                <div class="col-md-6">
                    <div class="p-4 border h-100 text-center d-flex flex-column justify-content-center" style="border-radius: 12px; border-color: #fecdd3; background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%);">
                        <div class="mb-3">
                            <div class="d-inline-flex align-items-center justify-content-center bg-white text-danger rounded-circle shadow-sm" style="width: 70px; height: 70px;">
                                <i class="fas fa-lock fa-2x"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold text-danger mb-2">{{ __('Tutup Buku Tahun Ini') }}</h5>
                        <p class="small text-danger opacity-75 mb-3">{{ __('Mengunci seluruh transaksi tahun') }} <strong>{{ currentYear }}</strong>{{ __('. Jurnal yang dikunci tidak bisa diubah atau dihapus.') }}</p>
                        <div class="mb-3">
                            <input type="password" class="form-control text-center border-0 shadow-sm" v-model="closeForm.pin" :placeholder="__('Masukkan PIN Keuangan')" style="border-radius: 8px; letter-spacing: 4px;">
                            <div v-if="closeFormErrors.pin" class="text-danger small mt-1">{{ closeFormErrors.pin }}</div>
                        </div>
                        <button type="button" class="btn fw-bold py-2 shadow-sm" :disabled="closeForm.processing"
                            style="background: linear-gradient(135deg, #e11d48 0%, #9f1239 100%); color: white; border-radius: 8px; border: none;"
                            @click="closePeriod">
                            <i class="fas fa-key me-2 text-warning"></i>
                            {{ closeForm.processing ? 'Mengunci...' : 'Lakukan Tutup Buku' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <!-- Panduan Tutup Buku - Collapsible -->
        <div class="mt-3">
            <div class="d-flex align-items-center justify-content-between gap-3 px-4 py-3 guide-banner"
                 style="border-radius: 14px; background: linear-gradient(135deg, #0d2137 0%, #0f2744 50%, #0a1f38 100%); cursor: pointer; user-select: none;"
                 @click="showPeriodGuide = !showPeriodGuide">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" style="width: 44px; height: 44px; background: rgba(251,191,36,0.15); border: 1px solid rgba(251,191,36,0.3);">
                        <i class="fas fa-book-open" style="color: #fbbf24;"></i>
                    </div>
                    <div>
                        <div style="font-size: 10px; font-weight: 700; letter-spacing: 1.5px; color: #fbbf24; text-transform: uppercase; margin-bottom: 2px;">{{ __('Edukasi & Panduan') }}</div>
                        <h6 class="fw-bold mb-0" style="color: #fbbf24; font-size: 15px;">{{ __('Panduan Tutup Buku') }}</h6>
                        <p class="mb-0" style="font-size: 12px; color: rgba(255,255,255,0.55);">{{ __('Pelajari konsep penguncian periode keuangan.') }}</p>
                    </div>
                </div>
                <button type="button" class="btn fw-bold d-flex align-items-center gap-2 flex-shrink-0"
                        style="background: #fbbf24; color: #1e293b; border-radius: 40px; font-size: 13px; padding: 8px 18px; border: none; box-shadow: 0 4px 12px rgba(251,191,36,0.4); transition: all 0.2s ease;"
                        @click.stop="showPeriodGuide = !showPeriodGuide">
                    {{ showPeriodGuide ? __('Sembunyikan') : __('Lihat Panduan') }}
                    <i :class="showPeriodGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="font-size: 11px;"></i>
                </button>
            </div>

            <!-- Collapsible Content -->
            <div v-show="showPeriodGuide" class="guide-content mt-4 bg-white p-4" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                <p class="text-muted mb-4 small" style="line-height: 1.7; text-align: justify;" v-html="__('Halaman ini adalah pusat kendali untuk mengamankan data keuangan Anda. Dalam dunia akuntansi profesional, data masa lalu yang sudah dilaporkan <span class=\'fw-bold text-danger\'>tidak boleh diubah lagi secara sembarangan</span>.')"></p>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #0ea5e9; font-size: 15px;"><i class="fas fa-lock me-2"></i>1. {{ __('Apa itu Tutup Buku?') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Tutup Buku adalah proses <strong class=\'text-slate-800\'>&quot;mengunci&quot;</strong> seluruh pencatatan transaksi keuangan pada periode atau tahun yang sedang berjalan. Setelah dikunci, semua jurnal, faktur, dan kas di tahun tersebut akan bersifat hanya-baca (<span class=\'badge bg-primary-light text-primary px-1 py-0\'>read-only</span>).')"></p>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #10b981; font-size: 15px;"><i class="fas fa-shield-alt me-2"></i>2. {{ __('Tujuan Utama') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Fitur ini <strong class=\'text-success\'>sangat krusial untuk mencegah terjadinya perubahan</strong> (baik disengaja maupun tidak disengaja seperti edit atau hapus) pada data transaksi di masa lalu. Perubahan pada data lama dapat merusak keakuratan <strong class=\'text-slate-800\'>Laporan Keuangan (Laba Rugi &amp; Neraca)</strong> yang mungkin sudah Anda finalisasi atau serahkan ke pihak pajak/investor.')"></p>
                </div>
                
                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #d97706; font-size: 15px;"><i class="fas fa-clock me-2"></i>3. {{ __('Kapan Dilakukan?') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Proses ini biasanya dilakukan <strong class=\'text-warning\'>setahun sekali</strong>, tepatnya pada akhir tahun pembukuan (akhir Desember) setelah semua pencocokan data (rekonsiliasi) dan audit internal selesai dikerjakan. Oleh karena sifatnya yang sensitif, tindakan ini memerlukan <span class=\'badge bg-danger-light text-danger px-1 py-0\'><i class=\'fas fa-key me-1\'></i> PIN Keuangan</span> khusus.')"></p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import Swal from 'sweetalert2';

const props = defineProps({
    financeSettings: { type: Object, default: () => ({}) }
});

const page = usePage();
const flash = computed(() => page.props.flash ?? {});
const closeFormErrors = ref({});

const showPeriodGuide = ref(false);

const currentYear = new Date().getFullYear();

const months = [
    { value: 1, label: 'Januari' }, { value: 2, label: 'Februari' }, { value: 3, label: 'Maret' },
    { value: 4, label: 'April' },   { value: 5, label: 'Mei' },       { value: 6, label: 'Juni' },
    { value: 7, label: 'Juli' },    { value: 8, label: 'Agustus' },   { value: 9, label: 'September' },
    { value: 10, label: 'Oktober' },{ value: 11, label: 'November' }, { value: 12, label: 'Desember' },
];

const periodForm = useForm({
    fiscal_year_start: props.financeSettings.fiscal_year_start ?? 1,
    fiscal_year_end:   props.financeSettings.fiscal_year_end ?? 12,
});

const closeForm = useForm({
    year: currentYear,
    pin: '',
});

const savePeriod = () => {
    periodForm.post('/finance/settings', { preserveScroll: true });
};

const closePeriod = () => {
    Swal.fire({
        title: `Tutup Buku Tahun ${currentYear}?`,
        text: window.__ ? window.__('Seluruh jurnal tahun ini akan dikunci permanen dan tidak bisa dihapus atau diubah!') : 'Seluruh jurnal tahun ini akan dikunci permanen dan tidak bisa dihapus atau diubah!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: window.__ ? window.__('Ya, Kunci Sekarang') : 'Ya, Kunci Sekarang',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            closeFormErrors.value = {};
            closeForm.post('/finance/close-period', {
                preserveScroll: true,
                onError: (errors) => { closeFormErrors.value = errors; },
            });
        }
    });
};
</script>
