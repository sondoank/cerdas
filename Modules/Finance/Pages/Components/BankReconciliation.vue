<template>
    <div>
        <div class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
        <div class="card-header bg-white border-0 py-4 px-4 d-flex flex-wrap justify-content-between align-items-center gap-3" style="border-radius: 16px 16px 0 0;">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="fas fa-university text-primary me-2"></i>{{ __('Rekonsiliasi Bank (Mutasi)') }}
            </h5>
            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-sm text-white shadow-sm transition-all" style="background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); border-radius: 40px; box-shadow: 0 4px 15px rgba(79, 70, 229, 0.4); font-size: 13px; border: 1px solid #6366f1;" @click="auditAiRecon">
                    <i class="fas fa-robot me-1"></i> {{ __('Audit AI Mutasi') }}
                </button>
                <button class="btn btn-sm shadow-sm transition-all" style="background: linear-gradient(135deg, #d97706 0%, #b45309 100%); color: #fff; border-radius: 40px; box-shadow: 0 4px 15px rgba(217, 119, 6, 0.4); font-size: 13px; border: 1px solid #f59e0b;" @click="openScanImageModal">
                    <i class="fas fa-camera me-1"></i> {{ __('Pindai Mutasi AI') }}
                </button>
                <button class="btn btn-sm shadow-sm transition-all" style="background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 40px; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.5); font-size: 13px; border: 1px solid #14b8a6;" @click="openModal">
                    <i class="fas fa-upload me-1"></i> {{ __('Unggah CSV Mutasi') }}
                </button>
            </div>
        </div>
        
        <div class="card-body bg-white p-4 px-4 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-5">
                <div class="text-center">
                    <h3 class="mb-0 fw-bold text-success">{{ stats.matched }}</h3>
                    <small class="text-muted text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 0.5px;">{{ __('MATCHED') }}</small>
                </div>
                <div class="text-center">
                    <h3 class="mb-0 fw-bold text-danger">{{ stats.unmatched }}</h3>
                    <small class="text-muted text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 0.5px;">{{ __('UNMATCHED') }}</small>
                </div>
                <div class="text-center">
                    <h3 class="mb-0 fw-bold text-dark">{{ recons.length }}</h3>
                    <small class="text-muted text-uppercase fw-semibold" style="font-size: 11px; letter-spacing: 0.5px;">{{ __('TOTAL') }}</small>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <button v-if="stats.unmatched > 0" class="btn btn-sm text-white fw-bold shadow-sm" style="background: linear-gradient(135deg, #ec4899 0%, #be185d 100%); border-radius: 40px; font-size: 13px; border: none; padding: 6px 16px;" @click="runSmartMatch">
                    <i class="fas fa-magic me-1"></i> AI Smart Match ({{ stats.unmatched }})
                </button>
                <a href="/csv-template.csv" download class="btn btn-sm btn-outline-secondary fw-semibold shadow-sm" style="border-radius: 40px; font-size: 13px; padding: 6px 16px; background: white;">
                    <i class="fas fa-download me-1"></i> {{ __('Format CSV') }}
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 text-muted small fw-semibold py-3 px-4">{{ __('TANGGAL') }}</th>
                            <th class="border-0 text-muted small fw-semibold py-3">{{ __('KETERANGAN BANK') }}</th>
                            <th class="border-0 text-muted small fw-semibold py-3">{{ __('TIPE') }}</th>
                            <th class="border-0 text-muted small fw-semibold py-3">{{ __('NOMINAL') }}</th>
                            <th class="border-0 text-muted small fw-semibold py-3">{{ __('STATUS MATCH') }}</th>
                            <th class="border-0 text-muted small fw-semibold py-3 px-4">{{ __('JURNAL SISTEM') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="recons.length === 0">
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-file-csv fa-3x mb-3 opacity-50"></i>
                                <h6>{{ __('Belum ada mutasi bank') }}</h6>
                                <p class="small mb-0">{{ __('Unggah file CSV mutasi dari internet banking Anda.') }}</p>
                            </td>
                        </tr>
                        <tr v-for="recon in recons" :key="recon.id" :class="recon.status === 'matched' ? 'bg-success bg-opacity-10' : ''">
                            <td class="px-4">{{ formatDate(recon.transaction_date) }}</td>
                            <td>{{ recon.description }}</td>
                            <td>
                                <span :class="['badge', recon.type === 'credit' ? 'bg-success' : 'bg-danger']">
                                    {{ recon.type === 'credit' ? 'IN (KREDIT)' : 'OUT (DEBIT)' }}
                                </span>
                            </td>
                            <td class="fw-bold">{{ formatCurrency(recon.amount) }}</td>
                            <td>
                                <span v-if="recon.status === 'matched'" class="badge bg-success"><i class="fas fa-check-circle me-1"></i>{{ __('MATCHED') }}</span>
                                <span v-else class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>{{ __('UNMATCHED') }}</span>
                            </td>
                            <td class="px-4">
                                <div v-if="recon.journal" class="small">
                                    <strong class="text-dark">{{ recon.journal.reference_number }}</strong><br>
                                    <span class="text-muted">{{ recon.journal.description }}</span>
                                </div>
                                <div v-else class="d-flex gap-1 flex-column">
                                    <button class="btn btn-sm text-white" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); font-size: 11px; border: none; border-radius: 4px;" @click="suggestJournalAi(recon)">
                                        <i class="fas fa-robot me-1"></i> {{ __('Jurnal AI') }}
                                    </button>
                                    <button class="btn btn-sm btn-outline-primary" style="font-size: 11px; border-radius: 4px;" @click="openManualMatch(recon)">{{ __('Manual Match') }}</button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

        <!-- Panduan Rekonsiliasi Bank - Collapsible -->
        <div class="mt-3">
            <div class="d-flex align-items-center justify-content-between gap-3 px-4 py-3 guide-banner"
                 style="border-radius: 14px; background: linear-gradient(135deg, #0d2137 0%, #0f2744 50%, #0a1f38 100%); cursor: pointer; user-select: none;"
                 @click="showReconGuide = !showReconGuide">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" style="width: 44px; height: 44px; background: rgba(251,191,36,0.15); border: 1px solid rgba(251,191,36,0.3);">
                        <i class="fas fa-book-open" style="color: #fbbf24;"></i>
                    </div>
                    <div>
                        <div style="font-size: 10px; font-weight: 700; letter-spacing: 1.5px; color: #fbbf24; text-transform: uppercase; margin-bottom: 2px;">{{ __('Edukasi & Panduan') }}</div>
                        <h6 class="fw-bold mb-0" style="color: #fbbf24; font-size: 15px;">{{ __('Panduan Rekonsiliasi Bank') }}</h6>
                        <p class="mb-0" style="font-size: 12px; color: rgba(255,255,255,0.55);">{{ __('Cocokkan data sistem dengan mutasi bank asli.') }}</p>
                    </div>
                </div>
                <button type="button" class="btn fw-bold d-flex align-items-center gap-2 flex-shrink-0"
                        style="background: #fbbf24; color: #1e293b; border-radius: 40px; font-size: 13px; padding: 8px 18px; border: none; box-shadow: 0 4px 12px rgba(251,191,36,0.4); transition: all 0.2s ease;"
                        @click.stop="showReconGuide = !showReconGuide">
                    {{ showReconGuide ? __('Sembunyikan') : __('Lihat Panduan') }}
                    <i :class="showReconGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="font-size: 11px;"></i>
                </button>
            </div>

            <!-- Collapsible Content -->
            <div v-show="showReconGuide" class="guide-content mt-4 bg-white p-4" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                <div class="row">
                    <div class="col-12 mb-4">
                        <h6 class="fw-bold mb-2" style="color: #0ea5e9; font-size: 15px;"><i class="fas fa-balance-scale me-2"></i>{{ __('1. Apa itu Rekonsiliasi Bank?') }}</h6>
                        <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Bayangkan Anda mencatat pengeluaran di buku catatan pribadi, lalu membandingkannya dengan struk ATM asli. Nah, Rekonsiliasi Bank adalah proses <strong class=\'text-slate-800\'>&quot;cross-check&quot;</strong> antara catatan transaksi sistem dengan laporan mutasi asli dari rekening bank Anda. Tujuannya: memastikan <span class=\'fw-bold text-success\'>tidak ada satu sen pun uang yang terlewat atau salah catat</span>.')"></p>
                    </div>

                    <div class="col-12 mb-4">
                        <h6 class="fw-bold mb-2" style="color: #10b981; font-size: 15px;"><i class="fas fa-magic me-2"></i>{{ __('2. Cara Mengisi Data Mutasi') }}</h6>
                        <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Anda dapat mengisi data mutasi ke dalam sistem ini dengan dua cara:<br>• <strong class=\'text-slate-800\'>Unggah CSV Mutasi (Klasik):</strong> Download mutasi berformat CSV dari internet banking Anda, lalu unggah.<br>• <strong class=\'text-warning\'>Pindai Mutasi AI (Otomatis):</strong> Unggah foto/screenshot mutasi Anda, dan <span class=\'badge bg-warning-light text-warning px-1 py-0\'>AI akan otomatis mengetik ulang</span> seluruh baris transaksi tersebut untuk Anda!')"></p>
                    </div>

                    <div class="col-12 mb-4">
                        <h6 class="fw-bold mb-2" style="color: #8b5cf6; font-size: 15px;"><i class="fas fa-robot me-2"></i>{{ __('3. Fitur Pencocokan & AI (Tabel Daftar Tagihan)') }}</h6>
                        <p class="small text-muted mb-3" style="line-height: 1.7; text-align: justify;" v-html="__('Setelah data mutasi masuk, sistem otomatis memberikan stempel <span class=\'badge bg-success-light text-success px-1 py-0\'>MATCHED</span> jika data klop dengan sistem, atau <span class=\'badge bg-danger-light text-danger px-1 py-0\'>UNMATCHED</span> jika ada selisih/belum ada jurnalnya. Berikut panduan tombol-tombol yang tersedia:')"></p>
                        
                        <div class="row text-muted small" style="line-height: 1.7;">
                            <div class="col-12 mb-3" v-html="__('<strong><i class=\'fas fa-bolt\' style=\'color: #ec4899;\'></i> AI Smart Match:</strong> Tombol sakti (warna pink) untuk menjodohkan sisa baris <em>Unmatched</em> dengan jurnal sistem yang mungkin beda nama/keterangannya namun memiliki korelasi.')">
                            </div>
                            <div class="col-12 mb-3" v-html="__('<strong><i class=\'fas fa-search-dollar text-primary\'></i> Audit AI Mutasi:</strong> Fitur auditor forensik (warna ungu) yang memindai seluruh riwayat Anda untuk <span class=\'fw-bold text-danger\'>mendeteksi transaksi anomali, ganda, atau mencurigakan</span>.')">
                            </div>
                            <div class="col-12 mb-3" v-html="__('<strong><i class=\'fas fa-robot text-primary\'></i> Tombol Jurnal AI:</strong> Tombol biru di tiap baris <em>Unmatched</em>. Jika transaksi belum ada jurnalnya (misal: Bunga Bank / Admin Bank), <span class=\'fw-bold text-success\'>AI akan membuatkan draf jurnal secara instan!</span>')">
                            </div>
                            <div class="col-12 mb-2" v-html="__('<strong><i class=\'fas fa-hand-pointer text-secondary\'></i> Manual Match:</strong> Anda juga bisa menjodohkan transaksi bank dengan jurnal sistem secara manual jika tidak ingin menggunakan asisten AI.')">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Upload CSV -->
    <div class="modal fade" id="uploadCsvModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 16px;">
                <div class="modal-header border-0 bg-light" style="border-radius: 16px 16px 0 0;">
                    <h5 class="modal-title fw-bold text-dark">
                        <i class="fas fa-upload me-2 text-primary"></i>{{ __('Unggah CSV Mutasi Bank') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form @submit.prevent="submitUpload">
                    <div class="modal-body p-4">
                        <div class="alert alert-info small">
                            {{ __('Format CSV harus berisi 4 kolom:') }} <strong>{{ __('Tanggal (YYYY-MM-DD), Keterangan, Nominal, Tipe (debit/kredit)') }}</strong> {{ __('tanpa header.') }}
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-muted">{{ __('File CSV') }}</label>
                            <input type="file" @change="e => form.csv_file = e.target.files[0]" class="form-control" accept=".csv" required />
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 8px;">{{ __('Batal') }}</button>
                        <button type="submit" class="btn px-4 fw-bold transition-all" style="background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 40px; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.5); font-size: 13px; border: 1px solid #14b8a6;" :disabled="form.processing">
                            <span v-if="form.processing" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            {{ __('Proses Auto-Match') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import * as bootstrap from 'bootstrap';
import axios from 'axios';
import Swal from 'sweetalert2';

const props = defineProps({
    recons: {
        type: Array,
        default: () => []
    },
    journals: {
        type: Array,
        default: () => []
    },
    stats: {
        type: Object,
        default: () => ({ matched: 0, unmatched: 0 })
    }
});

let modalInstance = null;
const showReconGuide = ref(false);

const form = useForm({
    csv_file: null,
});

onMounted(() => {
    modalInstance = new bootstrap.Modal(document.getElementById('uploadCsvModal'));
});

const stats = computed(() => {
    const matched = props.recons.filter(r => r.status === 'matched').length;
    const unmatched = props.recons.length - matched;
    return { matched, unmatched };
});

const formatDate = (dateString) => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }).format(date);
};

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(value || 0);
};

const openModal = () => {
    form.reset();
    modalInstance.show();
};

const openManualMatch = (recon) => {
    alert('Fitur Manual Match sedang dalam pengembangan. Silakan andalkan fitur Auto-Match.');
};

const submitUpload = () => {
    form.post('/finance-recon/upload', {
        preserveScroll: true,
        onSuccess: () => {
            modalInstance.hide();
            form.reset();
        },
    });
};

const openScanImageModal = () => {
    const fileInput = document.createElement('input');
    fileInput.type = 'file';
    fileInput.accept = 'image/*';
    fileInput.onchange = async (e) => {
        const file = e.target.files[0];
        if (!file) return;

        const formData = new FormData();
        formData.append('image', file);

        Swal.fire({
            title: window.__ ? window.__('🤖 Memindai Gambar Mutasi...') : '🤖 Memindai Gambar Mutasi...',
            html: window.__ ? window.__('Sistem OCR Gemini sedang mengekstrak data dari rekening koran Anda...') : 'Sistem OCR Gemini sedang mengekstrak data dari rekening koran Anda...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        try {
            const response = await axios.post('/finance/ai/scan-statement', formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });
            if (response.data.success) {
                Swal.fire({
                    title: window.__ ? window.__('Berhasil!') : 'Berhasil!',
                    text: response.data.message,
                    icon: 'success',
                    confirmButtonColor: '#0f172a'
                }).then(() => {
                    router.reload();
                });
            }
        } catch (error) {
            Swal.fire('Gagal!', error.response?.data?.error || error.message, 'error');
        }
    };
    fileInput.click();
};

const auditAiRecon = async () => {
    Swal.fire({
        title: window.__ ? window.__('🤖 Memulai Audit Mutasi AI') : '🤖 Memulai Audit Mutasi AI',
        html: window.__ ? window.__('AI sedang memindai baris mutasi bank Anda untuk mencari anomali atau transaksi mencurigakan...') : 'AI sedang memindai baris mutasi bank Anda untuk mencari anomali atau transaksi mencurigakan...',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });
    try {
        const response = await axios.post('/finance/ai/audit-recon');
        if (response.data.success) {
            let reportText = response.data.report;
            let reportHtml = reportText.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
            reportHtml = reportHtml.replace(/^\* (.*$)/gim, '<div class="ms-3 mb-2">• $1</div>');
            reportHtml = reportHtml.replace(/\n/g, '<br>');

            let copyBtn = `<button id="btn-copy-audit" class="btn btn-sm btn-outline-primary mt-4"><i class="fas fa-copy"></i> Salin Laporan</button>`;

            Swal.fire({
                title: window.__ ? window.__('Laporan Audit Mutasi 🤖') : 'Laporan Audit Mutasi 🤖',
                html: window.__ ? window.__('<div class="text-start" style="font-size: 14.5px; line-height: 1.6; color: #334155;">') : '<div class="text-start" style="font-size: 14.5px; line-height: 1.6; color: #334155;">' + reportHtml + '</div>' + copyBtn,
                icon: 'info',
                confirmButtonColor: '#0f172a',
                width: '600px',
                didOpen: () => {
                    const btn = document.getElementById('btn-copy-audit');
                    if(btn) {
                        btn.addEventListener('click', () => {
                            navigator.clipboard.writeText(reportText);
                            btn.innerHTML = '<i class="fas fa-check"></i> Tersalin!';
                            btn.classList.replace('btn-outline-primary', 'btn-success');
                            btn.style.color = '#fff';
                            setTimeout(() => {
                                btn.innerHTML = '<i class="fas fa-copy"></i> Salin Laporan';
                                btn.classList.replace('btn-success', 'btn-outline-primary');
                            }, 2000);
                        });
                    }
                }
            });
        }
    } catch (error) {
        Swal.fire('Gagal!', error.response?.data?.error || error.message, 'error');
    }
};

const runSmartMatch = async () => {
    Swal.fire({
        title: window.__ ? window.__('🤖 AI Smart Match') : '🤖 AI Smart Match',
        html: window.__ ? window.__('AI sedang menjodohkan data mutasi bank dengan jurnal sistem...') : 'AI sedang menjodohkan data mutasi bank dengan jurnal sistem...',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });
    try {
        const response = await axios.post('/finance/ai/smart-match-recon');
        if (response.data.success) {
            Swal.fire({
                title: window.__ ? window.__('Selesai!') : 'Selesai!',
                text: response.data.message,
                icon: 'success',
                confirmButtonColor: '#0f172a'
            }).then(() => {
                router.reload();
            });
        }
    } catch (error) {
        Swal.fire('Gagal!', error.response?.data?.error || error.message, 'error');
    }
};

const suggestJournalAi = async (recon) => {
    Swal.fire({
        title: window.__ ? window.__('🤖 Menganalisa Mutasi') : '🤖 Menganalisa Mutasi',
        html: window.__ ? window.__('AI sedang menyusun draf jurnal untuk transaksi ini...') : 'AI sedang menyusun draf jurnal untuk transaksi ini...',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });
    try {
        const response = await axios.post('/finance/ai/suggest-recon-journal', { recon_id: recon.id });
        if (response.data.success) {
            Swal.fire({
                title: window.__ ? window.__('Usulan Jurnal AI 🤖') : 'Usulan Jurnal AI 🤖',
                html: response.data.suggestion_html,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: window.__ ? window.__('Ya, Buat Jurnal!') : 'Ya, Buat Jurnal!',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#10b981'
            }).then((result) => {
                if (result.isConfirmed) {
                    saveAiJournal(recon.id, response.data.journal_data);
                }
            });
        }
    } catch (error) {
        Swal.fire('Gagal!', error.response?.data?.error || error.message, 'error');
    }
};

const saveAiJournal = (reconId, journalData) => {
    Swal.fire({
        title: window.__ ? window.__('Menyimpan...') : 'Menyimpan...',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });
    router.post('/finance/ai/save-recon-journal', {
        recon_id: reconId,
        journal_data: journalData
    }, {
        preserveScroll: true,
        onSuccess: () => {
            Swal.fire('Tersimpan!', 'Jurnal otomatis dibuat dan dicocokkan.', 'success');
        },
        onError: (err) => {
            Swal.fire('Gagal!', err.error || 'Terjadi kesalahan saat menyimpan.', 'error');
        }
    });
};
</script>
