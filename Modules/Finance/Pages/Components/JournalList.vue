<template>
    <div>
        <div class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
            <div class="card-header bg-white border-0 p-3 p-md-3 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2" style="border-radius: 12px 12px 0 0;">
                <h5 class="fw-bold mb-0 fs-6 fs-md-5">{{ __('Riwayat Transaksi') }}</h5>
                <div class="d-flex w-100 w-md-auto gap-2">
                    <button @click="runAIAudit" :disabled="aiAuditLoading" class="btn btn-dark btn-sm px-2 px-md-3 flex-grow-1 flex-md-grow-0 shadow-sm" style="border-radius: 8px; font-size: 12px; background: #0f172a;">
                        <i class="fas fa-search-dollar text-warning me-1"></i> <span v-if="aiAuditLoading">{{ __('Memindai...') }}</span><span v-else>{{ __('Audit AI') }}</span>
                    </button>

                    <div class="dropdown flex-grow-1 flex-md-grow-0">
                        <button class="btn btn-outline-secondary btn-sm px-2 px-md-3 w-100 dropdown-toggle" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 8px; font-size: 12px;">
                            <i class="fas fa-file-export"></i> {{ __('Export Laporan') }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" aria-labelledby="exportDropdown" style="font-size: 13px; border-radius: 8px;">
                            <li><a class="dropdown-item py-2" href="/finance-journals/export?format=xlsx"><i class="fas fa-file-excel text-success me-2"></i>{{ __('Export Excel (.xlsx)') }}</a></li>
                            <li><a class="dropdown-item py-2" href="/finance-journals/export?format=csv"><i class="fas fa-file-csv text-primary me-2"></i>{{ __('Export CSV (.csv)') }}</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="bg-light text-muted text-uppercase" style="font-size: 11px;">
                            <tr>
                                <th class="ps-3 ps-md-4">{{ __('Tanggal') }} <i class="fas fa-question-circle text-secondary ms-1" style="font-size: 10px;" data-bs-toggle="tooltip" :title="__('Waktu terjadinya transaksi.')"></i></th>
                                <th>{{ __('Referensi') }} <i class="fas fa-question-circle text-secondary ms-1" style="font-size: 10px;" data-bs-toggle="tooltip" :title="__('Kode resi/bukti transaksi.')"></i></th>
                                <th class="text-center">{{ __('Struk') }}</th>
                                <th>{{ __('Keterangan') }} <i class="fas fa-question-circle text-secondary ms-1" style="font-size: 10px;" data-bs-toggle="tooltip" :title="__('Penjelasan rinci untuk apa uang ini dipakai/didapat.')"></i></th>
                                <th>{{ __('Kategori / Akun') }} <i class="fas fa-question-circle text-secondary ms-1" style="font-size: 10px;" data-bs-toggle="tooltip" :title="__('Laci/Dompet tujuan uang.')"></i></th>
                                <th class="text-end">{{ __('Debit') }} <i class="fas fa-question-circle text-secondary ms-1" style="font-size: 10px;" data-bs-toggle="tooltip" :title="__('Nilai uang bertambah (untuk aset/beban).')"></i></th>
                                <th class="text-end pe-3 pe-md-4">{{ __('Kredit') }} <i class="fas fa-question-circle text-secondary ms-1" style="font-size: 10px;" data-bs-toggle="tooltip" :title="__('Nilai uang berkurang (untuk aset) atau pendapatan masuk.')"></i></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-if="journals.length === 0">
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-book-open fa-2x mb-2 text-light"></i><br>
                                    {{ __('Belum ada riwayat transaksi') }}
                                </td>
                            </tr>
                            <template v-for="journal in journals" :key="journal.id">
                                <tr v-for="(detail, idx) in journal.transactions" :key="detail.id" :class="{'border-top': idx === 0}">
                                    <td class="ps-3 ps-md-4" v-if="idx === 0" :rowspan="journal.transactions.length" style="font-size: 13px;">
                                        <span class="fw-semibold text-dark">{{ formatDate(journal.date) }}</span>
                                    </td>
                                    <td v-if="idx === 0" :rowspan="journal.transactions.length" style="font-size: 13px;">
                                        <span class="badge bg-light text-secondary border d-block mb-1" style="font-size: 11px;">{{ journal.reference_number }}</span>
                                        <span v-if="journal.approval_status === 'pending'" class="badge bg-warning text-dark"><i class="fas fa-lock me-1"></i>{{ __('PENDING (BUTUH PERSETUJUAN)') }}</span>
                                        <button v-if="journal.approval_status === 'pending'" class="btn btn-sm btn-outline-success mt-1 py-0 px-2 d-block" style="font-size: 10px;" @click="openApproveModal(journal)">
                                            <i class="fas fa-check me-1"></i>{{ __('Setujui') }}
                                        </button>
                                    </td>
                                    <td v-if="idx === 0" :rowspan="journal.transactions.length" class="text-center">
                                        <a v-if="journal.attachment_path" :href="`/storage/${journal.attachment_path}`" target="_blank" class="btn btn-sm btn-light text-primary border rounded-circle" data-bs-toggle="tooltip" :title="__('Lihat Bukti/Struk')" style="padding: 0.2rem 0.4rem; font-size: 12px;">
                                            <i class="fas fa-paperclip"></i>
                                        </a>
                                        <span v-else class="text-muted" style="font-size: 12px;">-</span>
                                    </td>
                                    <td v-if="idx === 0" :rowspan="journal.transactions.length" class="text-muted" style="font-size: 13px;">
                                        {{ journal.description }}
                                    </td>
                                    <td class="fw-semibold" :class="detail.debit > 0 ? 'text-primary' : ''" style="font-size: 13px;">
                                        {{ detail.account?.name || '-' }}
                                    </td>
                                    <td class="text-end fw-bold" :class="detail.debit > 0 ? 'text-dark' : 'text-muted'" style="font-size: 13px;">
                                        {{ detail.debit > 0 ? formatCurrency(detail.debit) : '-' }}
                                    </td>
                                    <td class="text-end pe-3 pe-md-4 fw-bold" :class="detail.kredit > 0 ? 'text-dark' : 'text-muted'" style="font-size: 13px;">
                                        {{ detail.kredit > 0 ? formatCurrency(detail.kredit) : '-' }}
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Panduan Riwayat Transaksi - Collapsible -->
        <div class="mt-3">
            <div class="d-flex align-items-center justify-content-between gap-3 px-4 py-3 guide-banner"
                 style="border-radius: 14px; background: linear-gradient(135deg, #0d2137 0%, #0f2744 50%, #0a1f38 100%); cursor: pointer; user-select: none;"
                 @click="showJournalGuide = !showJournalGuide">
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" style="width: 44px; height: 44px; background: rgba(251,191,36,0.15); border: 1px solid rgba(251,191,36,0.3);">
                        <i class="fas fa-book-open" style="color: #fbbf24;"></i>
                    </div>
                    <div>
                        <div style="font-size: 10px; font-weight: 700; letter-spacing: 1.5px; color: #fbbf24; text-transform: uppercase; margin-bottom: 2px;">{{ __('Edukasi & Panduan') }}</div>
                        <h6 class="fw-bold mb-0" style="color: #fbbf24; font-size: 15px;">{{ __('Panduan Riwayat Transaksi') }}</h6>
                        <p class="mb-0" style="font-size: 12px; color: rgba(255,255,255,0.55);">{{ __('Pahami alur pencatatan keuangan (Debit & Kredit).') }}</p>
                    </div>
                </div>
                <button type="button" class="btn fw-bold d-flex align-items-center gap-2 flex-shrink-0"
                        style="background: #fbbf24; color: #1e293b; border-radius: 40px; font-size: 13px; padding: 8px 18px; border: none; box-shadow: 0 4px 12px rgba(251,191,36,0.4); transition: all 0.2s ease;"
                        @click.stop="showJournalGuide = !showJournalGuide">
                    {{ showJournalGuide ? __('Sembunyikan') : __('Lihat Panduan') }}
                    <i :class="showJournalGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="font-size: 11px;"></i>
                </button>
            </div>

            <!-- Collapsible Content -->
            <div v-show="showJournalGuide" class="guide-content mt-4 bg-white p-4" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                <p class="text-muted mb-4 small" style="line-height: 1.7; text-align: justify;" v-html="__('Halaman Riwayat Transaksi adalah buku harian utama atau <span class=\'badge bg-primary-light text-primary px-2 py-0\'>&quot;Jurnal Umum&quot;</span> dari seluruh lalu lintas uang di bisnis Anda. Semua aktivitas yang bernilai uang, baik itu masuk (pendapatan/modal) maupun keluar (biaya/pajak), akan bermuara dan tercatat secara mendetail di sini menggunakan prinsip <strong class=\'text-slate-800\'>Akuntansi Berpasangan (Double-Entry)</strong>.')"></p>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #0ea5e9; font-size: 15px;"><i class="fas fa-balance-scale me-2"></i>1. {{ __('Prinsip Keseimbangan (Debit & Kredit)') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Setiap transaksi minimal harus melibatkan dua akun (kategori). Satu akun akan dicatat di kolom <strong class=\'text-success\'>Debit</strong>, dan akun lainnya di kolom <strong class=\'text-danger\'>Kredit</strong>. Total angka di Debit <span class=\'fw-bold text-slate-800\'>HARUS SAMA</span> dengan total angka di Kredit agar transaksi dianggap sah dan bisa disimpan (<span class=\'badge bg-success-light text-success px-1 py-0\'>Balance</span>).')"></p>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #10b981; font-size: 15px;"><i class="fas fa-magic me-2"></i>2. {{ __('Pencatatan Otomatis dari Modul Lain') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Jika Anda sudah melakukan integrasi di menu &quot;Mapping&quot;, maka transaksi dari aplikasi Kasir (POS) maupun pembayaran Gaji (HRD Payroll) akan <strong class=\'text-success\'>mengalir secara otomatis</strong> ke halaman ini. Anda tidak perlu lagi menginput ulang transaksi penjualan atau penggajian secara manual setiap harinya!')"></p>
                </div>
                
                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #d97706; font-size: 15px;"><i class="fas fa-edit me-2"></i>3. {{ __('Kapan Harus "Tambah Transaksi Manual"?') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Gunakan tombol hijau di atas untuk <strong class=\'text-slate-800\'>mencatat kejadian luar biasa atau pengeluaran operasional sehari-hari</strong>. Contohnya: membayar tagihan listrik bulanan, membeli alat tulis kantor (ATK), menerima suntikan modal dari investor, atau sekadar memindahkan uang kasir ke rekening bank.')"></p>
                </div>
                
                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #8b5cf6; font-size: 15px;"><i class="fas fa-robot me-2"></i>4. {{ __('Bantuan Asisten AI') }}</h6>
                    <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Gunakan tombol <strong class=\'text-primary\'>&quot;Audit AI&quot;</strong> di atas tabel untuk mendeteksi anomali/kesalahan pencatatan secara otomatis. Anda juga dapat menggunakan tombol <strong class=\'text-primary\'>&quot;Scan AI&quot;</strong> pada form &quot;Tambah Transaksi Manual&quot; untuk membaca struk belanja/nota dengan cerdas tanpa mengetik panjang lebar.')"></p>
                </div>

                <!-- Case Study Box -->
                <div class="p-3 mt-4" style="border-radius: 10px; background: rgba(16, 185, 129, 0.08); border: 1px dashed rgba(16, 185, 129, 0.3);">
                    <p class="fw-bold mb-2 text-success" style="font-size: 13px;"><i class="fas fa-lightbulb me-1"></i> {{ __('Contoh Praktik: Membayar Tagihan Listrik (Rp 500.000)') }}</p>
                    <ol class="small text-muted mb-0 ps-3" style="line-height: 1.7;">
                        <li v-html="__('Klik tombol <strong class=\'text-success\'>&quot;+ Tambah Transaksi Manual&quot;</strong>.')"></li>
                        <li v-html="__('Pada baris pertama: Pilih akun <strong class=\'text-slate-800\'>&quot;Biaya Listrik&quot;</strong>, lalu ketikkan angka <span class=\'text-success fw-bold\'>500.000</span> di kolom Debit.')"></li>
                        <li v-html="__('Pada baris kedua: Pilih akun <strong class=\'text-slate-800\'>&quot;Kas Utama&quot;</strong> (atau rekening sumber dana), lalu ketikkan angka <span class=\'text-danger fw-bold\'>500.000</span> di kolom Kredit.')"></li>
                        <li v-html="__('Simpan. (Logikanya: Biaya <strong class=\'text-success\'>bertambah</strong> di sisi Debit, sedangkan Uang/Harta <strong class=\'text-danger\'>berkurang</strong> di sisi Kredit).')"></li>
                    </ol>
                </div>
            </div>
        </div>

        <!-- Form Modal Transaksi Manual -->
        <Teleport to="body">
        <div class="modal fade" id="journalModal" tabindex="-1" aria-hidden="true" ref="modalRef" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showJournalInfo}">
                    <!-- INFO PANEL -->
                    <div class="kpi-info-panel" :class="{'show-info': showJournalInfo}">
                        <div class="p-4 h-100 overflow-auto custom-scrollbar">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h6 class="fw-bold mb-0" style="color: #059669;"><i class="fas fa-book-open me-2"></i>{{ __('Panduan Tambah Transaksi') }}</h6>
                                <button type="button" @click="showJournalInfo = false" class="btn-close" style="font-size: 10px;"></button>
                            </div>

                            <div class="mb-3 p-2 rounded" style="background-color: #f8fafc; border: 1px dashed #cbd5e1;">
                                <strong class="d-block small" style="color: #6366f1;"><i class="fas fa-magic me-1"></i> Fitur Scan AI (Otomatis)</strong>
                                <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">Gunakan tombol <strong>Scan AI</strong> di bagian atas untuk mengunggah foto struk/nota. AI akan otomatis mengenali total nominal dan mengisikannya ke form, menghemat waktu pengetikan Anda.</span>
                            </div>

                            <div class="mb-3">
                                <strong class="d-block small text-slate-800"><i class="far fa-calendar-alt text-primary me-1"></i> 1. Tanggal & Referensi</strong>
                                <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">Pilih kapan transaksi terjadi. Isi <strong>No Referensi</strong> dengan nomor bon atau resi agar mudah dilacak pencariannya nanti (opsional).</span>
                            </div>

                            <div class="mb-3">
                                <strong class="d-block small text-slate-800"><i class="fas fa-align-left text-success me-1"></i> 2. Keterangan & Struk</strong>
                                <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">Ceritakan singkat tujuan transaksi ini, misalnya "Beli token listrik". Lampirkan juga foto struk pembayaran sebagai bukti valid (gambar akan otomatis diperkecil agar ringan).</span>
                            </div>

                            <div class="mb-3">
                                <strong class="d-block small text-slate-800"><i class="fas fa-list-ul text-warning me-1"></i> 3. Kategori (Laci Uang)</strong>
                                <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">Tentukan dari mana uang keluar dan ke mana uangnya pergi. <strong>Contoh:</strong> Bayar tagihan listrik berarti laci "Biaya Listrik" dan laci "Kas/Bank" terlibat bersamaan.</span>
                            </div>

                            <div class="mb-3">
                                <strong class="d-block small text-slate-800"><i class="fas fa-exchange-alt text-danger me-1"></i> 4. Debit vs Kredit</strong>
                                <div class="mt-2 p-2 bg-light rounded" style="border: 1px dashed #cbd5e1; font-size: 11px;">
                                    <ul class="text-muted ps-3 mb-0" style="line-height: 1.6;">
                                        <li><strong>Debit:</strong> Digunakan jika <strong>Biaya/Pengeluaran</strong> bertambah, atau saat <strong>Uang Masuk</strong> (Kas bertambah).</li>
                                        <li class="mt-1"><strong>Kredit:</strong> Digunakan jika <strong>Uang Keluar</strong> (Kas berkurang), atau saat mencatat <strong>Pendapatan</strong>.</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="mb-2">
                                <strong class="d-block small text-slate-800"><i class="fas fa-balance-scale text-info me-1"></i> 5. Wajib "Balanced"</strong>
                                <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">Nilai total Debit <strong>harus sama persis</strong> dengan total Kredit. Ini adalah prinsip dasar akuntansi agar tidak ada uang yang menguap atau bocor.</span>
                            </div>
                        </div>
                    </div>

                    <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; background-color: #f8fafc; z-index: 10;">
                        <!-- Colorful Header -->
                        <div class="modal-header border-0 pb-4 pt-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                            <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                <div><i class="fas fa-book-open me-2"></i> {{ __('Tambah Transaksi') }}</div>
                                <button @click="triggerAIScan" type="button" class="btn btn-sm btn-light rounded-pill ms-2 fw-bold text-success shadow-sm d-flex align-items-center" style="font-size: 12px; padding: 4px 12px; border: 1px solid rgba(255,255,255,0.8);">
                                    <i class="fas fa-magic me-1"></i> Scan AI
                                </button>
                                <input type="file" ref="aiScanInput" class="d-none" accept="image/*" @change="handleAIScan" />
                            </h5>
                            <div class="d-flex align-items-center gap-3">
                                <button type="button" class="btn btn-sm text-white border-white border opacity-75 hover-opacity-100 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; transition: all 0.2s;" @click="showJournalInfo = !showJournalInfo" :title="__('Panduan Transaksi')">
                                    <i class="fas fa-question"></i>
                                </button>
                                <button type="button" class="btn-close btn-close-white m-0" @click="closeModal" aria-label="Close"></button>
                            </div>
                        </div>
                        
                        <div class="modal-body p-0 d-flex position-relative" style="overflow: hidden; min-height: 500px;">
                            <!-- Form Section -->
                            <div class="w-100 p-4 transition-all" style="flex-shrink: 0;">
                        <form @submit.prevent="submitForm">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-slate-700">
                                        {{ __('Tanggal') }}
                                        <i class="fas fa-question-circle text-success ms-1" data-bs-toggle="tooltip" data-bs-placement="top" :title="__('Pilih tanggal terjadinya transaksi.')"></i>
                                    </label>
                                    <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="far fa-calendar-alt"></i></span>
                                        <input type="date" class="form-control border-start-0 ps-0" v-model="form.date" required style="background-color: #ffffff;">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-slate-700">
                                        {{ __('No Referensi') }} <small class="text-muted">({{ __('Opsional') }})</small>
                                        <i class="fas fa-question-circle text-success ms-1" data-bs-toggle="tooltip" data-bs-placement="top" :title="__('Nomor resi/invoice/bon untuk pelacakan.')"></i>
                                    </label>
                                    <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-barcode"></i></span>
                                        <input type="text" class="form-control border-start-0 ps-0" v-model="form.reference_number" :placeholder="__('Ex: INV-001')" style="background-color: #ffffff;">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-slate-700">
                                        {{ __('Keterangan') }}
                                        <i class="fas fa-question-circle text-success ms-1" data-bs-toggle="tooltip" data-bs-placement="top" :title="__('Jelaskan untuk apa transaksi ini dilakukan.')"></i>
                                    </label>
                                    <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                        <span class="input-group-text bg-white border-end-0 text-muted align-items-start pt-2"><i class="fas fa-align-left"></i></span>
                                        <textarea class="form-control border-start-0 ps-0" v-model="form.description" rows="2" required :placeholder="__('Catatan transaksi...')" style="background-color: #ffffff;"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-slate-700">
                                        {{ __('Bukti Transaksi (Struk)') }} <small class="text-muted">({{ __('Opsional') }})</small>
                                    </label>
                                    <input type="file" class="form-control shadow-sm" style="border-radius: 8px; background-color: #ffffff;" accept=".jpg,.jpeg,.png,.pdf" @change="handleFileUpload">
                                    <small class="text-muted mt-1 d-block" style="font-size: 11px;">Maksimal ukuran file: 2MB</small>
                                </div>
                            </div>

                            <div class="bg-white p-4 rounded shadow-sm border mb-4">
                                <h6 class="fw-bold mb-3 text-dark"><i class="fas fa-list-ul text-success me-2"></i>{{ __('Detail Transaksi') }}</h6>
                                <div class="table-responsive">
                                    <table class="table table-borderless align-middle mb-0">
                                        <thead class="bg-light small text-muted text-uppercase" style="border-radius: 8px;">
                                            <tr>
                                                <th class="ps-3 rounded-start">{{ __('Kategori / Akun') }}</th>
                                                <th style="width: 130px;">{{ __('Tipe') }}</th>
                                                <th style="width: 200px;">{{ __('Jumlah (Rp)') }}</th>
                                                <th style="width: 40px;" class="rounded-end"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(trx, idx) in form.transactions" :key="idx" class="border-bottom border-light">
                                                <td class="ps-0 py-2">
                                                    <select class="form-select bg-light border-0" v-model="trx.account_id" required>
                                                        <option value="" disabled>{{ __('-- Pilih Kategori --') }}</option>
                                                        <option v-for="acc in accounts" :key="acc.id" :value="acc.id">
                                                            {{ acc.code }} - {{ acc.name }}
                                                        </option>
                                                    </select>
                                                </td>
                                                <td class="py-2">
                                                    <div class="d-flex p-1 rounded" style="background: #f1f5f9; border: 1px solid #e2e8f0;">
                                                        <button type="button" class="btn btn-sm flex-fill rounded border-0 py-1" 
                                                                :class="trx.type === 'debit' ? 'bg-white text-primary fw-bold shadow-sm' : 'text-muted fw-normal bg-transparent opacity-75'" 
                                                                @click="trx.type = 'debit'" style="font-size: 12px; transition: all 0.2s;">
                                                            {{ __('Debit') }}
                                                        </button>
                                                        <button type="button" class="btn btn-sm flex-fill rounded border-0 py-1" 
                                                                :class="trx.type === 'credit' ? 'bg-white text-danger fw-bold shadow-sm' : 'text-muted fw-normal bg-transparent opacity-75'" 
                                                                @click="trx.type = 'credit'" style="font-size: 12px; transition: all 0.2s;">
                                                            {{ __('Kredit') }}
                                                        </button>
                                                    </div>
                                                </td>
                                                <td class="py-2">
                                                    <div class="input-group border-0 bg-light rounded" style="overflow: hidden;">
                                                        <span class="input-group-text bg-transparent border-0 text-muted fw-bold">Rp</span>
                                                        <input type="text" inputmode="numeric" class="form-control bg-transparent border-0 text-end fw-bold" :value="formatCurrencyInput(trx.amount)" @input="e => trx.amount = parseCurrencyInput(e.target.value)" required>
                                                    </div>
                                                </td>
                                                <td class="text-center py-2 pe-0">
                                                    <button type="button" class="btn btn-sm btn-light text-danger rounded-circle" @click="removeTransaction(idx)" v-if="form.transactions.length > 2" data-bs-toggle="tooltip" :title="__('Hapus Baris')">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-3">
                                    <button type="button" class="btn btn-sm btn-outline-success border-dashed w-100 py-2 fw-semibold" @click="addTransaction" style="border-style: dashed;">
                                        <i class="fas fa-plus me-1"></i> {{ __('Tambah Baris Kategori') }}
                                    </button>
                                </div>
                            </div>

                            <!-- Validation Box -->
                            <div class="d-flex justify-content-between align-items-center mb-4 p-3 shadow-sm" :style="isBalanced ? 'border-radius: 10px; background: linear-gradient(to right, #ecfdf5, #d1fae5); border-left: 5px solid #10b981;' : 'border-radius: 10px; background: linear-gradient(to right, #fef2f2, #fee2e2); border-left: 5px solid #ef4444;'">
                                <div>
                                    <div class="text-secondary small fw-semibold text-uppercase mb-1">{{ __('Ringkasan Saldo') }}</div>
                                    <div class="fw-bold text-dark d-flex gap-3">
                                        <span :class="{'text-primary': totalDebit > 0}">{{ __('Debit:') }} {{ formatCurrency(totalDebit) }}</span>
                                        <span :class="{'text-danger': totalCredit > 0}">{{ __('Kredit:') }} {{ formatCurrency(totalCredit) }}</span>
                                    </div>
                                </div>
                                <div class="fw-bold fs-5 text-end">
                                    <span v-if="isBalanced" class="text-success"><i class="fas fa-check-circle fa-lg mb-1"></i><br><small class="d-block" style="font-size: 12px;">{{ __('BALANCED') }}</small></span>
                                    <span v-else class="text-danger"><i class="fas fa-exclamation-triangle fa-lg mb-1"></i><br><small class="d-block" style="font-size: 12px;">{{ __('NOT BALANCED') }}</small></span>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success py-2.5 fw-bold text-white border-0 transition-all" style="border-radius: 10px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);" :disabled="form.processing || !isBalanced">
                                    <i class="fas fa-save me-2"></i> {{ form.processing ? __('Menyimpan...') : __('Simpan Transaksi') }}
                                </button>
                            </div>
                        </form>
                    </div>



                </div>
            </div>
        </div>
    </div>
</div>

        <!-- Modal Approval PIN -->
        <div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                    <div class="modal-header border-0 bg-warning text-dark" style="border-radius: 16px 16px 0 0;">
                        <h6 class="modal-title fw-bold"><i class="fas fa-lock me-2"></i>Otorisasi Persetujuan</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form @submit.prevent="submitApprove">
                        <div class="modal-body p-4 text-center">
                            <p class="small text-muted mb-3">Masukkan PIN Keuangan Anda untuk menyetujui transaksi senilai besar ini.</p>
                            <input type="password" v-model="approveForm.pin" class="form-control text-center fs-4 fw-bold mb-2" placeholder="* * * * * *" required minlength="4" maxlength="6" style="letter-spacing: 5px;" />
                        </div>
                        <div class="modal-footer border-0 p-3 pt-0 justify-content-center">
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning fw-bold btn-sm" :disabled="approveForm.processing">
                                Setujui Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import * as bootstrap from 'bootstrap';
import axios from 'axios';

const props = defineProps({
    journals: Array,
    accounts: Array
});

const showJournalGuide = ref(false);
const showJournalInfo = ref(false);
const aiScanLoading = ref(false);
const aiScanInput = ref(null);
const aiAuditLoading = ref(false);

const runAIAudit = async () => {
    if (!props.journals || props.journals.length === 0) {
        Swal.fire({ icon: 'warning', title: window.__ ? window.__('Oops...') : 'Oops...', text: window.__ ? window.__('Tidak ada data transaksi untuk diaudit.') : 'Tidak ada data transaksi untuk diaudit.' });
        return;
    }

    aiAuditLoading.value = true;
    
    Swal.fire({
        title: window.__ ? window.__('🤖 Auditor AI Bekerja...') : '🤖 Auditor AI Bekerja...',
        html: window.__ ? window.__('Memeriksa anomali, transaksi ganda, dan kejanggalan...') : 'Memeriksa anomali, transaksi ganda, dan kejanggalan...',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    try {
        const response = await axios.post('/finance/ai/audit', {
            journals: props.journals
        });

        if (response.data.success) {
            Swal.fire({
                title: window.__ ? window.__('Laporan Audit AI 📊') : 'Laporan Audit AI 📊',
                html: `
                    <div style="text-align: justify; font-size: 14px; line-height: 1.6; background: #f8fafc; padding: 20px; border-radius: 8px; border-left: 4px solid #0f172a;">
                        <div class="d-flex justify-content-end mb-3">
                            <button id="copyAuditBtn" class="btn btn-sm btn-light border shadow-sm px-3" style="font-size: 12px; background: white; border-radius: 6px;" title="Salin Teks">
                                <i class="far fa-copy"></i> Copy
                            </button>
                        </div>
                        <div style="white-space: pre-wrap;">${response.data.auditReport}</div>
                    </div>
                `,
                width: '600px',
                confirmButtonText: window.__ ? window.__('Tutup') : 'Tutup',
                confirmButtonColor: '#0f172a',
                didOpen: () => {
                    const btn = document.getElementById('copyAuditBtn');
                    if (btn) {
                        btn.addEventListener('click', () => {
                            navigator.clipboard.writeText(response.data.auditReport).then(() => {
                                btn.innerHTML = '<i class="fas fa-check text-success"></i> Copied!';
                                setTimeout(() => {
                                    btn.innerHTML = '<i class="far fa-copy"></i> Copy';
                                }, 2000);
                            });
                        });
                    }
                }
            });
            router.reload({ only: ['auth'] });
        }
    } catch (error) {
        let msg = 'Gagal melakukan audit.';
        if (error.response && error.response.data && error.response.data.error) {
            msg = error.response.data.error;
        }
        Swal.fire({
            icon: 'error',
            title: window.__ ? window.__('Audit Gagal') : 'Audit Gagal',
            text: msg
        });
    } finally {
        aiAuditLoading.value = false;
    }
};

const triggerAIScan = () => {
    if (aiScanInput.value) aiScanInput.value.click();
};

const handleAIScan = async (event) => {
    const file = event.target.files[0];
    if (!file) return;

    if (file.size > 5 * 1024 * 1024) {
        Swal.fire({ icon: 'error', title: window.__ ? window.__('Ukuran Terlalu Besar') : 'Ukuran Terlalu Besar', text: window.__ ? window.__('Maksimal ukuran file struk adalah 5MB.') : 'Maksimal ukuran file struk adalah 5MB.' });
        return;
    }

    const formData = new FormData();
    formData.append('image', file);

    try {
        Swal.fire({
            title: window.__ ? window.__('🤖 Memindai Struk...') : '🤖 Memindai Struk...',
            html: window.__ ? window.__('AI sedang membaca data dari foto Anda.') : 'AI sedang membaca data dari foto Anda.',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        const response = await axios.post('/finance/ai/scan-receipt', formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });

        if (response.data.success) {
            const data = response.data.data;
            form.date = data.date || form.date;
            form.description = data.description || '';
            
            if (data.amount) {
                if (data.type === 'credit') {
                    form.transactions[0].type = 'debit';
                    form.transactions[0].amount = parseInt(data.amount);
                    form.transactions[1].type = 'credit';
                    form.transactions[1].amount = parseInt(data.amount);
                } else {
                    form.transactions[0].type = 'debit';
                    form.transactions[0].amount = parseInt(data.amount);
                    form.transactions[1].type = 'credit';
                    form.transactions[1].amount = parseInt(data.amount);
                }
            }

            Swal.fire({
                icon: 'success',
                title: window.__ ? window.__('Struk Terbaca!') : 'Struk Terbaca!',
                text: `Berhasil mengekstrak total Rp ${parseInt(data.amount).toLocaleString('id-ID')}`,
                timer: 2500,
                showConfirmButton: false
            });
        }
    } catch (error) {
        const msg = error.response?.data?.error || error.message || 'Gagal menghubungi AI.';
        Swal.fire({ icon: 'error', title: window.__ ? window.__('Gagal Memindai') : 'Gagal Memindai', text: msg });
    }
    
    event.target.value = '';
};

let modalInstance = null;
let approveModalInstance = null;
const modalRef = ref(null);
const selectedJournalId = ref(null);
const approveForm = useForm({ pin: '' });

onMounted(() => {
    modalInstance = new bootstrap.Modal(modalRef.value);
    approveModalInstance = new bootstrap.Modal(document.getElementById('approveModal'));

    // Inisialisasi tooltip utama
    setTimeout(() => {
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    }, 300);
});

const form = useForm({
    date: new Date().toISOString().slice(0, 10),
    reference_number: '',
    description: '',
    attachment: null,
    transactions: [
        { account_id: '', type: 'debit', amount: 0 },
        { account_id: '', type: 'credit', amount: 0 }
    ]
});

const handleFileUpload = async (event) => {
    const file = event.target.files[0];
    if (!file) return;

    if (file.size > 2 * 1024 * 1024 && file.type.startsWith('image/')) {
        try {
            Swal.fire({
                title: window.__ ? window.__('Mengompresi Gambar...') : 'Compressing...',
                text: window.__ ? window.__('Mohon tunggu sebentar, ukuran file sedang dikecilkan.') : 'Please wait.',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });
            const compressedFile = await compressImage(file, 2);
            form.attachment = compressedFile;
            Swal.fire({
                toast: true, position: 'top-end', icon: 'success',
                title: window.__ ? window.__('Gambar berhasil dikompresi!') : 'Compressed!',
                showConfirmButton: false, timer: 2000
            });
        } catch (error) {
            console.error('Compression error:', error);
            Swal.close();
            form.attachment = file;
        }
    } else {
        form.attachment = file;
    }
};

const compressImage = (file, maxMB) => {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onload = (event) => {
            const img = new Image();
            img.src = event.target.result;
            img.onload = () => {
                const canvas = document.createElement('canvas');
                let width = img.width;
                let height = img.height;
                const MAX_WIDTH = 1920;
                const MAX_HEIGHT = 1080;
                if (width > height && width > MAX_WIDTH) {
                    height *= MAX_WIDTH / width;
                    width = MAX_WIDTH;
                } else if (height > MAX_HEIGHT) {
                    width *= MAX_HEIGHT / height;
                    height = MAX_HEIGHT;
                }
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, width, height);
                
                let quality = 0.8;
                const compress = () => {
                    canvas.toBlob((blob) => {
                        if (blob.size > maxMB * 1024 * 1024 && quality > 0.1) {
                            quality -= 0.1;
                            compress();
                        } else {
                            resolve(new File([blob], file.name, { type: 'image/jpeg', lastModified: Date.now() }));
                        }
                    }, 'image/jpeg', quality);
                };
                compress();
            };
            img.onerror = (error) => reject(error);
        };
        reader.onerror = (error) => reject(error);
    });
};

const addTransaction = () => {
    form.transactions.push({ account_id: '', type: 'debit', amount: 0 });
};

const removeTransaction = (idx) => {
    if (form.transactions.length > 2) {
        form.transactions.splice(idx, 1);
    }
};

const totalDebit = computed(() => {
    return form.transactions.filter(t => t.type === 'debit').reduce((sum, t) => sum + (t.amount || 0), 0);
});

const totalCredit = computed(() => {
    return form.transactions.filter(t => t.type === 'credit').reduce((sum, t) => sum + (t.amount || 0), 0);
});

const isBalanced = computed(() => {
    return totalDebit.value > 0 && totalDebit.value === totalCredit.value;
});

const openModal = () => {
    form.clearErrors();
    form.reset();
    form.reference_number = '';
    form.description = '';
    form.attachment = null;
    form.transactions = [
        { account_id: '', type: 'debit', amount: 0 },
        { account_id: '', type: 'credit', amount: 0 }
    ];
    showJournalInfo.value = false;
    if (modalInstance) {
        modalInstance.show();
        // Inisialisasi tooltip dalam modal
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
    if (!isBalanced.value) {
        Swal.fire({
            icon: 'error',
            title: window.__ ? window.__('Gagal') : 'Gagal',
            text: window.__ ? window.__('Debit dan Kredit tidak seimbang!') : 'Debit dan Kredit tidak seimbang!'
        });
        return;
    }

    form.post('/finance-journals', {
        forceFormData: true,
        onSuccess: () => {
            closeModal();
            Swal.fire({
                icon: 'success',
                title: window.__ ? window.__('Berhasil!') : 'Berhasil!',
                text: window.__ ? window.__('Transaksi manual berhasil disimpan.') : 'Transaksi disimpan.',
                timer: 2000,
                showConfirmButton: false
            });
        },
        onError: () => {
            Swal.fire({
                icon: 'error',
                title: window.__ ? window.__('Gagal') : 'Gagal',
                text: window.__ ? window.__('Periksa kembali inputan Anda.') : 'Periksa input Anda.'
            });
        }
    });
};

const openApproveModal = (journal) => {
    selectedJournalId.value = journal.id;
    approveForm.reset();
    approveModalInstance.show();
};

const submitApprove = () => {
    approveForm.post(`/finance-journals/${selectedJournalId.value}/approve`, {
        preserveScroll: true,
        onSuccess: () => {
            approveModalInstance.hide();
            Swal.fire({ icon: 'success', title: window.__ ? window.__('Berhasil') : 'Berhasil', text: window.__ ? window.__('Transaksi telah disetujui.') : 'Transaksi telah disetujui.' });
        },
        onError: () => {
            Swal.fire({ icon: 'error', title: window.__ ? window.__('Gagal') : 'Gagal', text: window.__ ? window.__('PIN Salah.') : 'PIN Salah.' });
        }
    });
};

const formatCurrency = (value) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(value || 0);
};

const formatCurrencyInput = (val) => {
    if (val === null || val === undefined || val === '') return '';
    return new Intl.NumberFormat('id-ID').format(val);
};

const parseCurrencyInput = (val) => {
    if (!val) return '';
    return parseInt(val.toString().replace(/[^0-9]/g, ''), 10) || 0;
};

const formatDate = (dateString) => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric' });
};
defineExpose({ openModal });
</script>

<style scoped>
/* Transisi Form & Panel */
.transition-all {
    transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

.modal-wrapper-transition {
    transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}

/* ===== MODAL SLIDER INFO PANEL ===== */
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
