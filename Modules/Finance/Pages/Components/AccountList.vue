<template>
    <div>
        <div class="card border-0 shadow-sm" style="border-radius: 12px; background: #ffffff;">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0;">
            <h5 class="fw-bold mb-0">{{ __('Manajemen Kategori Keuangan') }}</h5>
            <button class="btn btn-sm px-3 shadow-sm transition-all" @click="openModal()" style="background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 40px; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.5); font-size: 13px; border: 1px solid #14b8a6;">
                <i class="fas fa-plus"></i> {{ __('Tambah Kategori') }}
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4">{{ __('Kode') }} <i class="fas fa-question-circle text-secondary ms-1" style="font-size: 11px;" data-bs-toggle="tooltip" :title="__('Kode urut unik untuk kategori ini.')"></i></th>
                            <th>{{ __('Nama Kategori') }} <i class="fas fa-question-circle text-secondary ms-1" style="font-size: 11px;" data-bs-toggle="tooltip" :title="__('Nama dompet atau laci uang Anda.')"></i></th>
                            <th>{{ __('Tipe') }} <i class="fas fa-question-circle text-secondary ms-1" style="font-size: 11px;" data-bs-toggle="tooltip" :title="__('Golongan kategori (Aset, Beban, Pendapatan, dll).')"></i></th>
                            <th>{{ __('Mata Uang') }}</th>
                            <th class="text-end">{{ __('Saldo') }} <i class="fas fa-question-circle text-secondary ms-1" style="font-size: 11px;" data-bs-toggle="tooltip" :title="__('Total jumlah uang di kategori ini saat ini.')"></i></th>
                            <th class="text-end pe-4">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="accounts.length === 0">
                            <td colspan="6" class="text-center py-4 text-muted">{{ __('Belum ada data kategori') }}</td>
                        </tr>
                        <tr v-for="account in accounts" :key="account.id">
                            <td class="ps-4 fw-semibold text-primary">{{ account.code }}</td>
                            <td class="fw-bold text-dark">{{ account.name }}</td>
                            <td>
                                <span class="badge" :class="getTypeBadge(account.type)">
                                    {{ __(account.type.toUpperCase()) }}
                                </span>
                            </td>
                            <td class="fw-semibold text-secondary">{{ account.currency_code || 'IDR' }}</td>
                            <td class="text-end fw-bold">{{ formatCurrency(account.balance, account.currency_code) }}</td>
                            <td class="text-end pe-4">
                                <button class="btn btn-light btn-sm text-primary me-1" @click="openModal(account)" data-bs-toggle="tooltip" :title="__('Edit Kategori')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-light btn-sm text-danger" @click="deleteAccount(account.id)" data-bs-toggle="tooltip" :title="__('Hapus Kategori')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- END card body -->
    </div>
    <!-- END main card -->

    <!-- Panduan Penggunaan COA - Collapsible (terpisah di bawah card) -->
    <div class="mt-3">
        <div class="d-flex align-items-center justify-content-between gap-3 px-4 py-3 guide-banner"
                 style="border-radius: 14px; background: linear-gradient(135deg, #0d2137 0%, #0f2744 50%, #0a1f38 100%); cursor: pointer; user-select: none;"
                 @click="showGuide = !showGuide">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" style="width: 44px; height: 44px; background: rgba(251,191,36,0.15); border: 1px solid rgba(251,191,36,0.3);">
                        <i class="fas fa-book-open" style="color: #fbbf24;"></i>
                    </div>
                    <div>
                        <div style="font-size: 10px; font-weight: 700; letter-spacing: 1.5px; color: #fbbf24; text-transform: uppercase; margin-bottom: 2px;">{{ __('Edukasi & Panduan') }}</div>
                        <h6 class="fw-bold mb-0" style="color: #fbbf24; font-size: 15px;">{{ __('Panduan Kategori Keuangan') }}</h6>
                        <p class="mb-0" style="font-size: 12px; color: rgba(255,255,255,0.55);">{{ __('Pelajari fungsi dari setiap kolom untuk memaksimalkan pencatatan keuangan.') }}</p>
                    </div>
                </div>
                <button class="btn fw-bold d-flex align-items-center gap-2 flex-shrink-0"
                        style="background: #fbbf24; color: #1e293b; border-radius: 40px; font-size: 13px; padding: 8px 18px; border: none; box-shadow: 0 4px 12px rgba(251,191,36,0.4); transition: all 0.2s ease;"
                        @click.stop="showGuide = !showGuide">
                    {{ showGuide ? 'Sembunyikan' : 'Lihat Panduan' }}
                    <i :class="showGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="font-size: 11px;"></i>
                </button>
            </div>

            <!-- Collapsible Content -->
            <div v-show="showGuide" class="guide-content mt-4">

                <!-- Apa itu halaman ini? -->
                <div class="p-4 mb-3" style="border-radius: 14px; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 1px solid #bbf7d0;">
                    <div class="d-flex align-items-start gap-3">
                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" style="width: 40px; height: 40px; background: rgba(15,118,110,0.12);">
                            <i class="fas fa-heart" style="color: #0f766e;"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color: #064e3b;">{{ __('Apa itu halaman ini?') }}</h6>
                            <p class="text-muted mb-0 small" style="line-height: 1.7;">
                                {{ __('Ini adalah') }} <strong style="color: #0f766e;">{{ __('jantung / fondasi') }}</strong> {{ __('dari seluruh sistem keuangan Anda. Semua pencatatan transaksi (jurnal, invoice, penggajian) akan') }} <em>{{ __('"menempel"') }}</em> {{ __('ke salah satu kategori yang ada di sini. Tanpa kategori, tidak ada pencatatan keuangan yang bisa dilakukan.') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Penjelasan Kolom -->
                <div class="mb-3">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="rounded-circle" style="width: 6px; height: 6px; background: #0f766e;"></div>
                        <h6 class="fw-bold mb-0" style="color: #064e3b;">{{ __('Penjelasan Kolom') }}</h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle" style="border-radius: 12px; overflow: hidden; border: 1px solid #d1fae5;">
                            <thead>
                                <tr style="background: linear-gradient(135deg, #0f766e 0%, #065f46 100%);">
                                    <th class="text-white fw-semibold ps-4 py-3" style="font-size: 12px; width: 130px;">{{ __('Kolom') }}</th>
                                    <th class="text-white fw-semibold py-3" style="font-size: 12px;">{{ __('Penjelasan') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(row, i) in columnGuide" :key="i" :style="i % 2 === 0 ? 'background: #f0fdf4;' : 'background: #ffffff;'">
                                    <td class="ps-4 py-2">
                                        <span class="badge fw-bold" style="background: rgba(15,118,110,0.12); color: #0f766e; font-size: 11px; border-radius: 6px; padding: 4px 8px;">{{ row.col }}</span>
                                    </td>
                                    <td class="py-2 small text-muted" style="line-height: 1.6;">{{ row.desc }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Penjelasan Tipe (Badge Warna) -->
                <div class="mb-3">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div class="rounded-circle" style="width: 6px; height: 6px; background: #0f766e;"></div>
                        <h6 class="fw-bold mb-0" style="color: #064e3b;">{{ __('Penjelasan Tipe (Badge Warna)') }}</h6>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6" v-for="tipe in typeGuide" :key="tipe.label">
                            <div class="p-3 h-100 d-flex align-items-start gap-3" style="border-radius: 12px; border: 1px solid #e2e8f0; background: #fff;">
                                <span style="font-size: 20px; line-height: 1; flex-shrink: 0;">{{ tipe.icon }}</span>
                                <div>
                                    <div class="fw-bold small mb-1" style="color: #1e293b;">
                                        <span class="badge me-1" :style="`background: ${tipe.bg}; color: ${tipe.color}; border-radius: 6px; font-size: 10px;`">{{ tipe.label }}</span>
                                        {{ tipe.name }}
                                    </div>
                                    <div class="text-muted" style="font-size: 12px; line-height: 1.5;">{{ tipe.desc }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mengapa Kode... & Korelasi - 2 Kolom -->
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-4 h-100" style="border-radius: 14px; background: #fafafa; border: 1px solid #e2e8f0;">
                            <h6 class="fw-bold mb-3" style="color: #064e3b;"><i class="fas fa-hashtag me-2" style="color: #0f766e;"></i>{{ __('Mengapa Kode Dimulai dari 1000, 3000, 4000, 5000?') }}</h6>
                            <p class="small text-muted mb-3">{{ __('Ini mengikuti standar akuntansi') }} <strong>{{ __('Chart of Accounts (COA)') }}</strong> {{ __('yang berlaku internasional:') }}</p>
                            <div class="d-flex flex-column gap-2">
                                <div v-for="coa in coaGuide" :key="coa.code" class="d-flex align-items-center gap-2">
                                    <span class="badge fw-bold" style="background: rgba(15,118,110,0.1); color: #0f766e; font-size: 12px; border-radius: 6px; padding: 4px 10px; min-width: 55px; text-align: center;">{{ coa.code }}</span>
                                    <span class="small text-muted">= {{ coa.label }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-4 h-100" style="border-radius: 14px; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 1px solid #bbf7d0;">
                            <h6 class="fw-bold mb-3" style="color: #064e3b;"><i class="fas fa-project-diagram me-2" style="color: #0f766e;"></i>{{ __('Korelasinya ke Mana?') }}</h6>
                            <p class="small text-muted mb-3">{{ __('Setiap kategori di halaman ini adalah') }} <strong>{{ __('"laci"') }}</strong> {{ __('yang akan diisi oleh transaksi dari:') }}</p>
                            <div class="d-flex flex-column gap-2">
                                <div v-for="corr in correlations" :key="corr.icon" class="d-flex align-items-start gap-2">
                                    <span style="font-size: 16px; flex-shrink: 0; line-height: 1.5;">{{ corr.icon }}</span>
                                    <span class="small text-muted" style="line-height: 1.6;"><strong style="color: #065f46;">{{ corr.source }}</strong> {{ corr.desc }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

        </div><!-- /guide-content -->

    </div>
    <!-- END guide section -->

    <!-- Modal wrapper (needed for bootstrap context) -->
    <div>
        <div class="modal fade" id="accountModal" tabindex="-1" aria-hidden="true" ref="modalRef">
            <div class="modal-dialog modal-dialog-centered">
                <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showAccountInfo}">
                    <!-- INFO PANEL -->
                    <div class="kpi-info-panel" :class="{'show-info': showAccountInfo}">
                        <div class="p-4 h-100 overflow-auto">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0" style="color: #0f766e;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Kategori') }}</h6>
                                <button type="button" @click="showAccountInfo = false" class="btn-close" style="font-size: 10px;"></button>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('1. Kode Kategori') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">{{ __('Nomor urut unik. Gunakan kode urut standar akuntansi (Misal: 1xxx untuk Aset, 4xxx untuk Pendapatan).') }}</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('2. Nama Kategori') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">{{ __('Berikan nama yang mudah dimengerti, karena nama ini akan menjadi "Laci" penampung uang transaksi.') }}</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('3. Tipe Kategori') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">{{ __('Sangat penting! Tipe ini menentukan apakah saldo laci tersebut akan dihitung sebagai Harta, Utang, atau Beban di laporan neraca.') }}</span>
                            </div>
                            <div class="mb-2">
                                <strong class="d-block small text-slate-800">{{ __('4. Mata Uang') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">{{ __('Setiap laci hanya menampung satu mata uang. Jika Anda punya kas Rupiah dan Dolar, buatlah dua kategori yang berbeda.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; z-index: 10;">
                        <!-- Colorful Header -->
                        <div class="modal-header border-0 pb-4 pt-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); border-radius: 16px 16px 0 0;">
                            <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                <i class="fas fa-wallet"></i>
                                <span>{{ form.id ? __('Edit Kategori') : __('Tambah Kategori Baru') }}</span>
                            </h5>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" @click="showAccountInfo = !showAccountInfo" 
                                    class="btn btn-sm btn-outline-light border-0 rounded-circle d-flex align-items-center justify-content-center" 
                                    style="width: 28px; height: 28px; padding: 0;" :title="__('Panduan Form')">
                                    <i class="fas fa-question-circle"></i>
                                </button>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                        </div>
                        
                        <div class="modal-body p-4" style="background-color: #f8fafc;">
                            <form @submit.prevent="submitForm">
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-slate-700">
                                    {{ __('Kode Kategori') }}
                                    <i class="fas fa-question-circle ms-1" data-bs-toggle="tooltip" data-bs-placement="top" :title="__('Masukkan nomor unik untuk identifikasi kategori ini. Contoh: 1101 untuk Kas, 4101 untuk Pendapatan.')" style="cursor: help; color: #0f766e;"></i>
                                </label>
                                <div class="input-group shadow-sm" style="border-radius: 8px;">
                                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;"><i class="fas fa-hashtag"></i></span>
                                    <input type="text" class="form-control border-start-0 ps-0" v-model="form.code" required :placeholder="__('Ex: 1101')" style="background-color: #ffffff; border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-slate-700">
                                    {{ __('Nama Kategori') }}
                                    <i class="fas fa-question-circle ms-1" data-bs-toggle="tooltip" data-bs-placement="top" :title="__('Nama deskriptif untuk laci/dompet ini. Contoh: Kas Laci Kasir, Rekening BCA, Biaya Listrik.')" style="cursor: help; color: #0f766e;"></i>
                                </label>
                                <div class="input-group shadow-sm" style="border-radius: 8px;">
                                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;"><i class="fas fa-tag"></i></span>
                                    <input type="text" class="form-control border-start-0 ps-0" v-model="form.name" required :placeholder="__('Ex: Kas Utama')" style="background-color: #ffffff; border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-slate-700">
                                    {{ __('Tipe Kategori') }}
                                    <i class="fas fa-question-circle ms-1" data-bs-toggle="tooltip" data-bs-placement="top" :title="__('Pilih kategori yang tepat agar laporan neraca dan laba rugi dihitung dengan benar.')" style="cursor: help; color: #0f766e;"></i>
                                </label>
                                <div class="input-group shadow-sm" style="border-radius: 8px; background-color: #ffffff;">
                                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;"><i class="fas fa-layer-group"></i></span>
                                    <div class="dropdown flex-grow-1">
                                        <button class="btn bg-white border-0 w-100 text-start d-flex justify-content-between align-items-center form-control" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="padding-left: 0; border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                            <span>{{ form.type ? accountTypes[form.type] : '-- Pilih Tipe --' }}</span>
                                            <i class="fas fa-chevron-down text-muted"></i>
                                        </button>
                                        <ul class="dropdown-menu w-100 border-0 shadow-lg p-2 mt-1" style="border-radius: 12px; max-height: 250px; overflow-y: auto;">
                                            <li v-for="(label, value) in accountTypes" :key="value">
                                                <a class="dropdown-item py-2 fw-semibold rounded custom-dropdown-item mb-1" href="#" 
                                                   @click.prevent="form.type = value" 
                                                   :class="{ 'active-item': form.type === value }">
                                                    {{ label }}
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-slate-700">{{ __('Mata Uang') }}</label>
                                <div class="input-group shadow-sm" style="border-radius: 8px; background-color: #ffffff;">
                                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;"><i class="fas fa-coins"></i></span>
                                    <div class="dropdown flex-grow-1">
                                        <button class="btn bg-white border-0 w-100 text-start d-flex justify-content-between align-items-center form-control" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="padding-left: 0; border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                            <span>{{ form.currency_code ? availableCurrencies[form.currency_code] : '-- Pilih Mata Uang --' }}</span>
                                            <i class="fas fa-chevron-down text-muted"></i>
                                        </button>
                                        <ul class="dropdown-menu w-100 border-0 shadow-lg p-2 mt-1" style="border-radius: 12px; max-height: 250px; overflow-y: auto;">
                                            <li v-for="(label, value) in availableCurrencies" :key="value">
                                                <a class="dropdown-item py-2 fw-semibold rounded custom-dropdown-item mb-1" href="#" 
                                                   @click.prevent="form.currency_code = value" 
                                                   :class="{ 'active-item': form.currency_code === value }">
                                                    {{ label }}
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" class="btn py-2.5 fw-bold transition-all" style="background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 40px; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.5); font-size: 13px; border: 1px solid #14b8a6;" :disabled="form.processing">
                                    <i class="fas fa-save me-2"></i> {{ form.processing ? __('Menyimpan...') : __('Simpan Kategori') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import * as bootstrap from 'bootstrap';

const props = defineProps({
    accounts: Array
});

const modalRef = ref(null);
let modalInstance = null;
const showGuide = ref(false);
const showAccountInfo = ref(false);

onMounted(() => {
    modalInstance = new bootstrap.Modal(modalRef.value);

    // Inisialisasi tooltip utama
    setTimeout(() => {
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    }, 300);
});

const form = useForm({
    id: null,
    code: '',
    name: '',
    type: 'asset',
    currency_code: 'IDR'
});

const accountTypes = {
    'asset': window.__ ? window.__('Aset (Harta)') : 'Aset (Harta)',
    'liability': window.__ ? window.__('Kewajiban (Hutang)') : 'Kewajiban (Hutang)',
    'equity': window.__ ? window.__('Ekuitas (Modal)') : 'Ekuitas (Modal)',
    'revenue': window.__ ? window.__('Pendapatan') : 'Pendapatan',
    'expense': window.__ ? window.__('Beban (Biaya)') : 'Beban (Biaya)',
};

// --- Guide Data ---
const columnGuide = [
    { col: 'KODE',          desc: 'Nomor unik kategori. Mengikuti standar akuntansi internasional (Chart of Accounts). Bisa diklik untuk melihat detail.' },
    { col: 'NAMA KATEGORI', desc: 'Nama deskriptif dari pos keuangan tersebut.' },
    { col: 'TIPE',          desc: 'Jenis akun — menentukan cara menghitung saldo (lihat penjelasan Tipe di bawah).' },
    { col: 'MATA UANG',     desc: 'Mata uang yang digunakan di kategori ini (IDR, USD, dll).' },
    { col: 'SALDO',         desc: 'Saldo kumulatif yang dihitung otomatis dari semua transaksi yang pernah tercatat di kategori ini.' },
    { col: 'AKSI',          desc: 'Tombol edit (✏️) dan hapus (🗑️) untuk mengelola kategori.' },
];

const typeGuide = [
    { icon: '🟢', label: 'ASSET',     name: 'Harta',          bg: 'rgba(16,185,129,0.12)', color: '#059669', desc: 'Uang/harta yang dimiliki perusahaan. Contoh: Kas Utama, Rekening Bank.' },
    { icon: '🔵', label: 'EQUITY',    name: 'Modal',          bg: 'rgba(14,165,233,0.12)', color: '#0284c7', desc: 'Uang modal dari pemilik. Contoh: Modal Awal.' },
    { icon: '🟣', label: 'REVENUE',   name: 'Pendapatan',     bg: 'rgba(139,92,246,0.12)', color: '#7c3aed', desc: 'Uang masuk dari penjualan/jasa. Contoh: Pendapatan Penjualan.' },
    { icon: '🟡', label: 'EXPENSE',   name: 'Beban/Biaya',    bg: 'rgba(245,158,11,0.12)', color: '#d97706', desc: 'Uang keluar untuk operasional. Contoh: Beban Gaji, Beban Listrik.' },
    { icon: '🔴', label: 'LIABILITY', name: 'Kewajiban/Utang', bg: 'rgba(239,68,68,0.12)',  color: '#dc2626', desc: 'Kewajiban yang harus dibayar. Contoh: Utang Dagang, Hutang PPN.' },
];

const coaGuide = [
    { code: '1xxx', label: 'Aset (Harta)' },
    { code: '2xxx', label: 'Kewajiban (Utang)' },
    { code: '3xxx', label: 'Modal (Ekuitas)' },
    { code: '4xxx', label: 'Pendapatan' },
    { code: '5xxx', label: 'Beban (Pengeluaran)' },
];

const correlations = [
    { icon: '📝', source: 'Tab Riwayat →', desc: 'Saat catat jurnal manual, pilih kategori dari sini.' },
    { icon: '🧾', source: 'Tab Utang/Piutang →', desc: 'Invoice terhubung ke kategori Piutang/Utang.' },
    { icon: '💰', source: 'Laporan Keuangan →', desc: 'Neraca dan Laba/Rugi dihitung dari saldo semua kategori ini.' },
    { icon: '⚙️', source: 'Pengaturan → Anggaran →', desc: 'Batas budget ditetapkan per-kategori Beban (5xxx).' },
];

const availableCurrencies = {
    'IDR': 'IDR (Rupiah Indonesia)',
    'USD': 'USD (Dolar Amerika)',
    'EUR': 'EUR (Euro)',
    'SGD': 'SGD (Dolar Singapura)',
    'MYR': 'MYR (Ringgit Malaysia)',
    'JPY': 'JPY (Yen Jepang)',
    'GBP': 'GBP (Pound Sterling)'
};

const formatCurrency = (value, currency = 'IDR') => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: currency || 'IDR' }).format(value || 0);
};

const getTypeBadge = (type) => {
    const badges = {
        'asset': 'bg-success bg-opacity-10 text-success',
        'liability': 'bg-danger bg-opacity-10 text-danger',
        'equity': 'bg-info bg-opacity-10 text-info',
        'revenue': 'bg-primary bg-opacity-10 text-primary',
        'expense': 'bg-warning bg-opacity-10 text-warning',
    };
    return badges[type] || 'bg-secondary';
};

const openModal = (account = null) => {
    form.clearErrors();
    if (account) {
        form.id = account.id;
        form.code = account.code;
        form.name = account.name;
        form.type = account.type;
        form.currency_code = account.currency_code || 'IDR';
    } else {
        form.reset();
        form.id = null;
    }
    if (modalInstance) {
        modalInstance.show();
        setTimeout(() => {
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
        }, 300);
    }
};

const closeModal = () => {
    if (modalInstance) modalInstance.hide();
};

const submitForm = () => {
    if (form.id) {
        form.put(`/finance-accounts/${form.id}`, {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post('/finance-accounts', {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteAccount = (id) => {
    Swal.fire({
        title: window.__ ? window.__('Hapus Kategori?') : 'Hapus Kategori?',
        text: window.__ ? window.__('Data yang dihapus tidak dapat dikembalikan!') : 'Data akan hilang.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: window.__ ? window.__('Ya, hapus!') : 'Ya, hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/finance-accounts/${id}`);
        }
    });
};
</script>

<style scoped>
.custom-dropdown-item {
    transition: all 0.2s ease;
    color: #475569;
}
.custom-dropdown-item:hover {
    background-color: rgba(15, 118, 110, 0.08) !important;
    color: #0f766e !important;
}
.active-item {
    background-color: rgba(15, 118, 110, 0.15) !important;
    color: #0f766e !important;
}

/* ===== MODAL SLIDER INFO PANEL ===== */
.modal-wrapper-transition {
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}
.modal-wrapper-shifted {
    transform: translateX(140px);
}
.kpi-info-panel {
    position: absolute;
    top: 10px;
    bottom: 10px;
    left: 0;
    width: 280px;
    background: #ffffff;
    border-radius: 16px 0 0 16px;
    z-index: 1;
    box-shadow: -5px 0 15px rgba(0,0,0,0.05);
    border: 1px solid #e2e8f0;
    border-right: none;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s;
    opacity: 0;
    transform: translateX(20px);
    pointer-events: none;
    overflow: hidden;
}
.kpi-info-panel.show-info {
    opacity: 1;
    transform: translateX(-100%);
    pointer-events: auto;
}
@media (max-width: 991px) {
    .modal-wrapper-shifted {
        transform: translateX(0) !important;
    }
    .kpi-info-panel {
        top: 0;
        bottom: auto;
        border-radius: 16px 16px 0 0;
        border-right: 1px solid #e2e8f0;
        border-bottom: none;
        width: 100%;
        transform: translateY(20px);
    }
    .kpi-info-panel.show-info {
        transform: translateY(-100%);
    }
}

</style>
