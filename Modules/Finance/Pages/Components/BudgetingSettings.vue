<template>
    <div>
        <div class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
        <div class="card-header bg-white border-0 py-4 d-flex justify-content-between align-items-center" style="border-radius: 16px 16px 0 0;">
            <div>
                <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-bullseye me-2" style="color: #0f766e;"></i>{{ __('Anggaran Bulanan (Budgeting)') }}</h5>
                <p class="text-muted small mb-0 mt-1">{{ __('Anggaran bulan') }} <strong>{{ currentMonthName }} {{ currentYear }}</strong>{{ __('. Sistem akan memperingatkan jika pengeluaran melampaui batas.') }}</p>
            </div>
            <button class="btn btn-sm text-white fw-bold shadow-sm" style="background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); border-radius: 8px; border: none;"
                @click="showAddForm = !showAddForm">
                <i class="fas fa-plus me-1 text-warning"></i> {{ __('Set Anggaran') }}
            </button>
        </div>
        
        <div class="card-body p-4 pt-0">
            <div v-if="flash.success" class="alert border-0 shadow-sm mb-4 d-flex align-items-center" style="background: rgba(16,185,129,0.1); border-left: 4px solid #10b981 !important; border-radius: 10px;">
                <i class="fas fa-check-circle text-success me-2"></i> {{ flash.success }}
            </div>

            <!-- Add form -->
            <div v-if="showAddForm" class="p-4 mb-4 border" style="border-radius: 12px; background: #f0fdf4; border-color: #86efac !important;">
                <h6 class="fw-bold mb-3" style="color: #166534;">{{ __('Set Anggaran Baru') }}</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">{{ __('Kategori Biaya (Expense)') }}</label>
                        <select class="form-select shadow-sm" v-model="addForm.finance_account_id" style="border-radius: 8px;">
                            <option value="">{{ __('-- Pilih Kategori --') }}</option>
                            <option v-for="acc in expenseAccounts" :key="acc.id" :value="acc.id">{{ acc.name }}</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">{{ __('Batas Anggaran (Rp)') }}</label>
                        <input type="text" class="form-control shadow-sm" v-model="displayBudget" :placeholder="__('Misal: 5.000.000')" style="border-radius: 8px; min-width: 0;">
                    </div>
                    <div class="col-12 text-end">
                        <button class="btn btn-light border me-2" @click="showAddForm = false">{{ __('Batal') }}</button>
                        <button class="btn fw-bold text-white shadow-sm" :disabled="addForm.processing"
                            style="background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); border-radius: 8px; border: none;"
                            @click="submitBudget">
                            {{ addForm.processing ? 'Menyimpan...' : 'Simpan Anggaran' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Budget list with progress bars -->
            <div v-if="localBudgets.length > 0">
                <div v-for="b in localBudgets" :key="b.id" class="mb-4">
                    <div class="d-flex justify-content-between align-items-end mb-1">
                        <div>
                            <h6 class="fw-bold mb-0" style="color: #1e293b;">{{ b.account_name }}</h6>
                            <span class="small text-muted">
                                Terpakai: Rp {{ formatNum(b.actual_amount) }} / Rp {{ formatNum(b.budget_amount) }}
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <strong :class="pct(b) > 100 ? 'text-danger' : pct(b) > 80 ? 'text-warning' : 'text-success'">
                                {{ pct(b) }}%
                            </strong>
                            <button class="btn btn-sm btn-light border" :title="__('Hapus')" @click="deleteBudget(b.id)">
                                <i class="fas fa-trash-alt text-danger" style="font-size: 11px;"></i>
                            </button>
                        </div>
                    </div>
                    <div class="progress" style="height: 10px; border-radius: 10px; background: #f1f5f9;">
                        <div class="progress-bar" role="progressbar"
                            :style="`width: ${Math.min(pct(b), 100)}%; border-radius: 10px; background: ${pct(b) > 100 ? '#dc2626' : pct(b) > 80 ? '#f59e0b' : 'linear-gradient(90deg, #10b981, #059669)'};`">
                        </div>
                    </div>
                    <div v-if="pct(b) > 100" class="small text-danger fw-bold mt-1"><i class="fas fa-times-circle me-1"></i>{{ __('Overbudget!') }}</div>
                    <div v-else-if="pct(b) > 80" class="small text-warning mt-1"><i class="fas fa-exclamation-triangle me-1"></i>{{ __('Hampir melebihi batas anggaran.') }}</div>
                </div>
            </div>
            <div v-else class="text-center py-5 text-muted">
                <i class="fas fa-bullseye fa-2x mb-2 opacity-25"></i><br>
                {{ __('Belum ada anggaran yang ditetapkan. Klik') }} <strong>{{ __('"Set Anggaran"') }}</strong> {{ __('di atas untuk memulai.') }}
            </div>
        </div>
    </div>

        <!-- Panduan Anggaran - Collapsible -->
        <div class="mt-3">
            <div class="d-flex align-items-center justify-content-between gap-3 px-4 py-3 guide-banner"
                 style="border-radius: 14px; background: linear-gradient(135deg, #0d2137 0%, #0f2744 50%, #0a1f38 100%); cursor: pointer; user-select: none;"
                 @click="showBudgetGuide = !showBudgetGuide">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" style="width: 44px; height: 44px; background: rgba(251,191,36,0.15); border: 1px solid rgba(251,191,36,0.3);">
                        <i class="fas fa-book-open" style="color: #fbbf24;"></i>
                    </div>
                    <div>
                        <div style="font-size: 10px; font-weight: 700; letter-spacing: 1.5px; color: #fbbf24; text-transform: uppercase; margin-bottom: 2px;">{{ __('Edukasi & Panduan') }}</div>
                        <h6 class="fw-bold mb-0" style="color: #fbbf24; font-size: 15px;">{{ __('Panduan Anggaran Bulanan') }}</h6>
                        <p class="mb-0" style="font-size: 12px; color: rgba(255,255,255,0.55);">{{ __('Kendalikan arus kas keluar agar keuangan tetap sehat.') }}</p>
                    </div>
                </div>
                <button type="button" class="btn fw-bold d-flex align-items-center gap-2 flex-shrink-0"
                        style="background: #fbbf24; color: #1e293b; border-radius: 40px; font-size: 13px; padding: 8px 18px; border: none; box-shadow: 0 4px 12px rgba(251,191,36,0.4); transition: all 0.2s ease;"
                        @click.stop="showBudgetGuide = !showBudgetGuide">
                    {{ showBudgetGuide ? __('Sembunyikan') : __('Lihat Panduan') }}
                    <i :class="showBudgetGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="font-size: 11px;"></i>
                </button>
            </div>

            <!-- Collapsible Content -->
            <div v-show="showBudgetGuide" class="guide-content mt-4 bg-white p-4" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #0ea5e9; font-size: 15px;"><i class="fas fa-bullseye me-2"></i>1. {{ __('Apa itu Budgeting?') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Fitur ini memungkinkan Anda menetapkan <strong class=\'text-danger\'>batas maksimal pengeluaran (budget) bulanan</strong> untuk setiap kategori beban operasional (misalnya: maksimal Rp 1 Juta untuk Biaya Iklan, Rp 500 Ribu untuk Biaya Listrik, dll).')"></p>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #10b981; font-size: 15px;"><i class="fas fa-exclamation-triangle me-2"></i>2. {{ __('Sistem Peringatan Dini (Early Warning)') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Sistem AiWhat bekerja secara <span class=\'fw-bold text-success\'>proaktif</span>. Jika total pengeluaran aktual Anda di bulan ini sudah mencapai <strong class=\'text-slate-800\'>lebih dari 80%</strong> dari batas yang Anda tetapkan, sistem akan memberikan indikator peringatan visual berwarna <span class=\'badge bg-warning-light text-warning px-1 py-0\'>kuning</span>. Jika melebihi batas, akan berwarna <span class=\'badge bg-danger-light text-danger px-1 py-0\'>merah</span>.')"></p>
                </div>
                
                <div class="mb-0">
                    <h6 class="fw-bold mb-2" style="color: #d97706; font-size: 15px;"><i class="fas fa-chart-line me-2"></i>3. {{ __('Kontrol Keuangan Ekstra') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Dengan memonitor halaman ini secara berkala, Anda dapat menekan pengeluaran yang tidak perlu agar terhindar dari kondisi <span class=\'badge bg-primary-light text-primary px-1 py-0\'>&quot;Besar Pasak Daripada Tiang&quot;</span>. Fitur ini adalah kunci utama dalam menjaga <strong class=\'text-success\'>kesehatan arus kas (cashflow)</strong> bisnis Anda.')"></p>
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
    budgets:  { type: Array, default: () => [] },
    accounts: { type: Array, default: () => [] },
});

const page = usePage();
const flash = computed(() => page.props.flash ?? {});
const localBudgets  = computed(() => page.props.budgets  ?? props.budgets);
const showAddForm = ref(false);
const showBudgetGuide = ref(false);

const now = new Date();
const currentYear = now.getFullYear();
const currentMonth = now.getMonth() + 1;
const monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
const currentMonthName = monthNames[now.getMonth()];

const expenseAccounts = computed(() => {
    const accts = page.props.accounts ?? props.accounts;
    return accts.filter(a => a.type === 'expense');
});

const addForm = useForm({
    finance_account_id: '',
    year:   currentYear,
    month:  currentMonth,
    budget_amount: '',
});

const displayBudget = computed({
    get: () => {
        if (!addForm.budget_amount) return '';
        return new Intl.NumberFormat('id-ID').format(addForm.budget_amount);
    },
    set: (val) => {
        let numeric = val.toString().replace(/\D/g, '');
        addForm.budget_amount = numeric ? parseInt(numeric, 10) : '';
    }
});

const submitBudget = () => {
    addForm.post('/finance/budgets', {
        preserveScroll: true,
        onSuccess: () => {
            addForm.reset();
            addForm.year  = currentYear;
            addForm.month = currentMonth;
            showAddForm.value = false;
        }
    });
};

const deleteBudget = (id) => {
    Swal.fire({
        title: window.__ ? window.__('Hapus Anggaran?') : 'Hapus Anggaran?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#e11d48',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: window.__ ? window.__('Ya, Hapus') : 'Ya, Hapus',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/finance/budgets/${id}`, { preserveScroll: true });
        }
    });
};

const pct = (b) => b.budget_amount > 0 ? Math.round((b.actual_amount / b.budget_amount) * 100) : 0;
const formatNum = (n) => new Intl.NumberFormat('id-ID').format(n);
</script>
