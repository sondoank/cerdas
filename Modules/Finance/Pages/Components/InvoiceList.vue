<template>
    <div>
        <div class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
        <div class="card-header bg-white border-0 py-3 d-flex flex-wrap justify-content-between align-items-center gap-3" style="border-radius: 16px 16px 0 0;">
            <h5 class="fw-bold mb-0 text-dark">
                <i class="fas fa-file-invoice-dollar text-primary me-2"></i>{{ __('Manajemen Utang & Piutang') }}
            </h5>
            <div class="d-flex flex-wrap gap-2 justify-content-md-end">
                <button class="btn btn-sm shadow-sm transition-all" style="background: #111827; color: #fbbf24; border-radius: 40px; font-size: 13px; border: 1px solid #fbbf24;" @click="triggerCashflowAI">
                    <i class="fas fa-robot me-1 text-warning"></i> {{ __('Analisa Arus Kas AI') }}
                </button>
                <button class="btn btn-sm shadow-sm transition-all" style="background: linear-gradient(135deg, #059669 0%, #047857 100%); color: #ffffff; border-radius: 40px; box-shadow: 0 4px 15px rgba(5, 150, 105, 0.4); font-size: 13px; border: 1px solid #059669;" @click="openModal('add_receivable')">
                    <i class="fas fa-hand-holding-usd me-1"></i> {{ __('Catat Piutang (Masuk)') }}
                </button>
                <button class="btn btn-sm shadow-sm transition-all" style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: #ffffff; border-radius: 40px; box-shadow: 0 4px 15px rgba(220, 38, 38, 0.4); font-size: 13px; border: 1px solid #dc2626;" @click="openModal('add_payable')">
                    <i class="fas fa-file-invoice-dollar me-1"></i> {{ __('Catat Utang (Keluar)') }}
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 text-muted small fw-semibold py-3 rounded-start">{{ __('TANGGAL') }}</th>
                            <th class="border-0 text-muted small fw-semibold py-3">{{ __('NO. TAGIHAN') }}</th>
                            <th class="border-0 text-muted small fw-semibold py-3">{{ __('KONTAK') }}</th>
                            <th class="border-0 text-muted small fw-semibold py-3">{{ __('TIPE') }}</th>
                            <th class="border-0 text-muted small fw-semibold py-3">{{ __('MATA UANG') }}</th>
                            <th class="border-0 text-muted small fw-semibold py-3">{{ __('NOMINAL') }}</th>
                            <th class="border-0 text-muted small fw-semibold py-3">{{ __('STATUS') }}</th>
                            <th class="border-0 text-muted small fw-semibold py-3 rounded-end text-end">{{ __('AKSI') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="invoices.length === 0">
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fas fa-receipt fa-3x mb-3 opacity-50"></i>
                                <h6>{{ __('Belum ada tagihan') }}</h6>
                                <p class="small mb-0">{{ __('Catat utang atau piutang Anda di sini.') }}</p>
                            </td>
                        </tr>
                        <tr v-for="invoice in invoices" :key="invoice.id">
                            <td>{{ formatDate(invoice.invoice_date) }}</td>
                            <td class="fw-semibold">{{ invoice.invoice_number }}</td>
                            <td>{{ invoice.contact_name }}</td>
                            <td>
                                <span :class="['badge', invoice.type === 'receivable' ? 'bg-success' : 'bg-danger']">
                                    {{ invoice.type === 'receivable' ? __('Piutang (Masuk)') : __('Utang (Keluar)') }}
                                </span>
                            </td>
                            <td class="fw-semibold text-secondary">{{ invoice.currency_code || 'IDR' }}</td>
                            <td class="fw-bold">
                                <div>{{ formatCurrency(invoice.amount, invoice.currency_code) }}</div>
                                <div class="small text-muted" v-if="invoice.paid_amount > 0">Telah dibayar: {{ formatCurrency(invoice.paid_amount, invoice.currency_code) }}</div>
                            </td>
                            <td>
                                <span :class="['badge', getStatusClass(invoice.status)]">
                                    {{ invoice.status.toUpperCase() }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a :href="'/finance-invoices/' + invoice.id + '/pdf'" target="_blank" class="btn btn-sm btn-light text-danger me-1" :title="__('Download PDF')">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                                <button v-if="invoice.status !== 'paid' && invoice.type === 'receivable'" class="btn btn-sm btn-light text-success me-1" @click="generateReminder(invoice)" :title="__('Buat Pesan Tagihan AI')">
                                    <i class="fas fa-robot"></i>
                                </button>
                                <button v-if="invoice.status !== 'paid'" class="btn btn-sm btn-light text-primary me-1" @click="openModal('pay', invoice)" :title="__('Bayar / Cicil')">
                                    <i class="fas fa-money-bill-wave"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

        <!-- Panduan Utang & Piutang - Collapsible -->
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
                        <h6 class="fw-bold mb-0" style="color: #fbbf24; font-size: 15px;">{{ __('Panduan Utang & Piutang') }}</h6>
                        <p class="mb-0" style="font-size: 12px; color: rgba(255,255,255,0.55);">{{ __('Kelola tagihan pelanggan dan kewajiban Anda.') }}</p>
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
                <p class="small text-muted mb-4" style="line-height: 1.7; text-align: justify;" v-html="__('Fungsi utama halaman ini adalah untuk melacak dan mengelola semua uang yang belum Anda terima (<span class=\'fw-bold text-success\'>Piutang</span>) dan uang yang belum Anda bayar (<span class=\'fw-bold text-danger\'>Utang</span>), agar tidak ada tagihan yang terlupa.<br><br>Berikut adalah penjelasan fungsi spesifiknya yang dirancang agar sangat mudah dipahami:')"></p>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #10b981; font-size: 15px;"><i class="fas fa-hand-holding-usd me-2"></i>1. {{ __('Tombol Hijau: "Catat Piutang (Uang Masuk)"') }}</h6>
                    <ul class="small text-muted mb-0 ps-3" style="line-height: 1.7; text-align: justify;">
                        <li class="mb-1" v-html="__('<strong class=\'text-slate-800\'>Fungsinya:</strong> Digunakan ketika ada pelanggan yang membeli barang atau jasa dari Anda, tetapi mereka belum bayar (ngutang/kasbon ke Anda).')"></li>
                        <li class="mb-1" v-html="__('<strong class=\'text-slate-800\'>Contoh Kasus:</strong> Pelanggan A memesan barang senilai <span class=\'text-success fw-bold\'>Rp 5.000.000</span> hari ini, tapi baru akan membayar bulan depan. Anda mencatatnya di sini.')"></li>
                        <li v-html="__('<strong class=\'text-slate-800\'>Keuntungannya:</strong> Sistem akan terus mengingat dan menampilkan tagihan ini sampai pelanggan tersebut benar-benar melunasi utangnya kepada Anda. <span class=\'badge bg-success-light text-success px-1 py-0\'>Anda tidak akan pernah lupa menagih uang Anda!</span>')"></li>
                    </ul>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #ef4444; font-size: 15px;"><i class="fas fa-file-invoice-dollar me-2"></i>2. {{ __('Tombol Merah: "Catat Utang (Uang Keluar)"') }}</h6>
                    <ul class="small text-muted mb-0 ps-3" style="line-height: 1.7; text-align: justify;">
                        <li class="mb-1" v-html="__('<strong class=\'text-slate-800\'>Fungsinya:</strong> Digunakan ketika bisnis Anda berbelanja kebutuhan dari supplier (pemasok), tetapi Anda belum membayarnya (Anda yang berutang).')"></li>
                        <li class="mb-1" v-html="__('<strong class=\'text-slate-800\'>Contoh Kasus:</strong> Anda mengambil stok bahan baku dari Supplier B senilai <span class=\'text-danger fw-bold\'>Rp 10.000.000</span> dan berjanji akan membayarnya minggu depan. Anda mencatatnya di sini.')"></li>
                        <li v-html="__('<strong class=\'text-slate-800\'>Keuntungannya:</strong> Sistem akan mengingatkan Anda kapan <span class=\'fw-bold text-danger\'>jatuh tempo pembayaran</span> utang tersebut. Ini sangat penting untuk menjaga nama baik (kredibilitas) bisnis Anda di mata supplier karena Anda bisa membayar tepat waktu tanpa terlewat.')"></li>
                    </ul>
                </div>
                
                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #0ea5e9; font-size: 15px;"><i class="fas fa-table me-2"></i>3. {{ __('Tabel Daftar Tagihan (Di bagian bawah)') }}</h6>
                    <ul class="small text-muted mb-0 ps-3" style="line-height: 1.7; text-align: justify;">
                        <li class="mb-1">{{ __('Setelah Anda mencatat utang atau piutang menggunakan kedua tombol di atas, datanya akan muncul di tabel yang saat ini masih bertuliskan "Belum ada tagihan".') }}</li>
                        <li class="mb-1" v-html="__('Di tabel tersebut, Anda bisa memantau siapa yang berutang, berapa nominalnya, kapan jatuh temponya, dan melihat status apakah tagihan tersebut <span class=\'badge bg-danger-light text-danger px-1 py-0\'>Belum Dibayar</span>, <span class=\'badge bg-warning-light text-warning px-1 py-0\'>Dibayar Sebagian (Dicicil)</span>, atau <span class=\'badge bg-success-light text-success px-1 py-0\'>Lunas</span>.')"></li>
                        <li>
                            <strong class="text-slate-800">{{ __('Fungsi Tombol Aksi (Kolom Kanan):') }}</strong>
                            <ul class="mt-1 ps-3 mb-0" style="list-style-type: circle;">
                                <li class="mb-1" v-html="__('<span class=\'badge bg-light text-danger border\'><i class=\'fas fa-file-pdf\'></i></span> <strong class=\'text-danger\'>Download PDF:</strong> Mencetak faktur profesional siap kirim ke pelanggan (format PDF).')"></li>
                                <li class="mb-1" v-html="__('<span class=\'badge bg-light text-success border\'><i class=\'fas fa-robot\'></i></span> <strong class=\'text-success\'>AI Debt Collector:</strong> (Hanya untuk Piutang). AI akan otomatis merangkaikan kata-kata sopan namun tegas untuk dikirim ke WhatsApp pelanggan yang belum bayar.')"></li>
                                <li v-html="__('<span class=\'badge bg-light text-primary border\'><i class=\'fas fa-money-bill-wave\'></i></span> <strong class=\'text-primary\'>Bayar/Cicil:</strong> Klik tombol ini ketika Anda melunasi utang ke supplier, atau ketika pelanggan membayar tagihannya ke Anda.')"></li>
                            </ul>
                        </li>
                    </ul>
                </div>
                
                <div class="mb-4">
                    <h6 class="fw-bold mb-2" style="color: #8b5cf6; font-size: 15px;"><i class="fas fa-robot me-2"></i>4. {{ __('Otomatisasi dengan AI') }}</h6>
                    <ul class="small text-muted mb-0 ps-3" style="line-height: 1.7; text-align: justify;">
                        <li class="mb-1"><strong>{{ __('Analisa Arus Kas AI:') }}</strong> {{ __('Gunakan tombol ini untuk mendapatkan proyeksi dan masukan cerdas mengenai kesehatan kas Anda berdasarkan tagihan yang belum lunas.') }}</li>
                        <li><strong>{{ __('Pindai Dokumen AI:') }}</strong> {{ __('Saat mencatat utang atau piutang, manfaatkan tombol Pindai AI (di dalam panel) untuk mengekstrak data dari foto dokumen secara otomatis tanpa perlu mengetik manual.') }}</li>
                    </ul>
                </div>
                
                <div class="mt-4 p-3 rounded" style="background-color: #f8fafc; border-left: 4px solid #fbbf24;">
                    <p class="small text-slate-800 mb-0 fw-semibold" style="line-height: 1.7; text-align: justify;" v-html="__('Singkatnya, halaman ini memastikan arus kas (Cash Flow) Anda aman. Uang yang seharusnya masuk (ditagih) tidak akan menguap begitu saja karena lupa, dan kewajiban bayar utang bisnis Anda juga akan terkelola dengan sangat rapi!')"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Form Add Piutang (Receivable) -->
    <div class="modal fade" id="piutangModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showPiutangInfo}">
                <!-- INFO PANEL PIUTANG -->
                <div class="kpi-info-panel" :class="{'show-info': showPiutangInfo}">
                    <div class="p-4 h-100 overflow-auto custom-scrollbar">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h6 class="fw-bold mb-0" style="color: #059669;"><i class="fas fa-book-open me-2"></i>{{ __('Panduan Piutang') }}</h6>
                            <button type="button" @click="showPiutangInfo = false" class="btn-close" style="font-size: 10px;"></button>
                        </div>
                        <div class="mb-3 p-2 rounded" style="background: linear-gradient(to right, #f8fafc, #f1f5f9); border: 1px dashed #cbd5e1;">
                            <strong class="d-block small text-slate-800"><i class="fas fa-robot text-warning me-1"></i> {{ __('Pindai AI (Otomatis)') }}</strong>
                            <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">{{ __('Gunakan tombol') }} <strong>{{ __('Pindai Dokumen AI') }}</strong> {{ __('untuk mengisi form secara otomatis dari foto PO/Nota.') }}</span>
                        </div>

                        <div class="mb-3">
                            <strong class="d-block small text-slate-800"><i class="fas fa-user-tag text-primary me-1"></i> {{ __('1. Nama Pelanggan') }}</strong>
                            <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">{{ __('Ketik nama pelanggan. Jika pelanggan baru, sistem akan menyimpannya otomatis agar ke depannya tinggal pilih.') }}</span>
                        </div>

                        <div class="mb-3">
                            <strong class="d-block small text-slate-800"><i class="far fa-calendar-alt text-success me-1"></i> {{ __('2. Tanggal & Jatuh Tempo') }}</strong>
                            <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">{{ __('Tentukan kapan tagihan ini diterbitkan dan kapan batas akhir pelunasannya (opsional).') }}</span>
                        </div>

                        <div class="mb-3">
                            <strong class="d-block small text-slate-800"><i class="fas fa-align-left text-warning me-1"></i> {{ __('3. Keterangan') }}</strong>
                            <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">{{ __('Tuliskan rincian apa saja yang ditagihkan kepada pelanggan, misal "Project Website A termin 1".') }}</span>
                        </div>

                        <div class="mb-3">
                            <strong class="d-block small text-slate-800"><i class="fas fa-money-bill-wave text-info me-1"></i> {{ __('4. Nominal Tagihan') }}</strong>
                            <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">{{ __('Masukkan') }} <strong>{{ __('total nilai uang') }}</strong> {{ __('yang harus dibayarkan oleh pelanggan kepada Anda.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; background-color: #f8fafc; z-index: 10;">
                    <div class="modal-header border-0 pb-4 pt-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <h5 class="modal-title fw-bold text-white mb-0">
                            <i class="fas fa-hand-holding-usd me-2"></i>{{ __('Catat Piutang') }}
                        </h5>
                        <div class="d-flex align-items-center gap-3">
                            <button type="button" class="btn btn-sm text-white border-white border opacity-75 hover-opacity-100 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; transition: all 0.2s;" @click="showPiutangInfo = !showPiutangInfo" :title="__('Panduan')">
                                <i class="fas fa-question"></i>
                            </button>
                            <button type="button" class="btn-close btn-close-white m-0" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                    <form @submit.prevent="submitForm">
                        <div class="modal-body p-4 transition-all">
                        <div class="mb-4 d-flex justify-content-between align-items-center p-3 rounded shadow-sm" style="background: linear-gradient(to right, #f0fdf4, #dcfce7); border: 1px dashed #4ade80;">
                            <div>
                                <h6 class="mb-1 fw-bold" style="color: #064e3b;"><i class="fas fa-robot text-warning me-2"></i>{{ __('Pindai Dokumen AI') }}</h6>
                                <div class="small text-muted">{{ __('Unggah PO/Nota untuk mengisi form secara otomatis.') }}</div>
                            </div>
                            <button type="button" class="btn btn-sm shadow-sm transition-all flex-shrink-0" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #ffffff; border-radius: 40px; font-size: 13px; border: 1px solid #10b981;" @click="triggerAIScan('receivable')">
                                <i class="fas fa-camera me-1 text-warning"></i> {{ __('Pindai') }}
                            </button>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Nama Pelanggan / Klien') }}</label>
                            <input list="customer-list" v-model="form.contact_name" type="text" class="form-control custom-input input-success" :placeholder="__('Ketik atau pilih nama pelanggan...')" required autocomplete="off" />
                            <datalist id="customer-list">
                                <option v-for="contact in uniqueContacts" :key="contact" :value="contact"></option>
                            </datalist>
                            <div class="form-text small opacity-75">{{ __('Pilih dari riwayat CRM atau ketik nama baru.') }}</div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Tanggal Terbit') }}</label>
                                <input v-model="form.invoice_date" type="date" class="form-control custom-input input-success" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Jatuh Tempo (Opsional)') }}</label>
                                <input v-model="form.due_date" type="date" class="form-control custom-input input-success" />
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Keterangan Piutang') }}</label>
                            <textarea v-model="form.description" class="form-control custom-input input-success" rows="2" :placeholder="__('Catatan tambahan...')"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Mata Uang') }}</label>
                            <select v-model="form.currency_code" class="form-select custom-input input-success" required>
                                <option value="IDR">{{ __('IDR - Rupiah Indonesia') }}</option>
                                <option value="USD">{{ __('USD - Dolar AS') }}</option>
                                <option value="EUR">{{ __('EUR - Euro') }}</option>
                                <option value="SGD">{{ __('SGD - Dolar SG') }}</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Total Nominal Piutang') }}</label>
                            <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                                <span class="input-group-text bg-white text-success fw-bold custom-addon">{{ form.currency_code }}</span>
                                <input :value="formatCurrencyInput(form.amount)" @input="e => form.amount = parseCurrencyInput(e.target.value)" type="text" inputmode="numeric" class="form-control custom-input input-success border-start-0 fw-bold text-success fs-5" required />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 8px;">{{ __('Batal') }}</button>
                        <button type="submit" class="btn px-4 fw-bold transition-all text-white" style="background: linear-gradient(135deg, #059669 0%, #047857 100%); border-radius: 40px; box-shadow: 0 4px 15px rgba(5, 150, 105, 0.4); font-size: 13px;" :disabled="form.processing">
                            <span v-if="form.processing" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            {{ __('Simpan Piutang') }}
                        </button>
                    </div>
                </form>
            </div>
            </div>
        </div>
    </div>

    <!-- Modal Form Add Utang (Payable) -->
    <div class="modal fade" id="utangModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showUtangInfo}">
                <!-- INFO PANEL UTANG -->
                <div class="kpi-info-panel" :class="{'show-info': showUtangInfo}">
                    <div class="p-4 h-100 overflow-auto custom-scrollbar">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h6 class="fw-bold mb-0" style="color: #dc2626;"><i class="fas fa-book-open me-2"></i>{{ __('Panduan Catat Utang') }}</h6>
                            <button type="button" @click="showUtangInfo = false" class="btn-close" style="font-size: 10px;"></button>
                        </div>
                        <div class="mb-3 p-2 rounded" style="background: linear-gradient(to right, #f8fafc, #f1f5f9); border: 1px dashed #cbd5e1;">
                            <strong class="d-block small text-slate-800"><i class="fas fa-robot text-warning me-1"></i> {{ __('Pindai AI (Otomatis)') }}</strong>
                            <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">{{ __('Gunakan tombol') }} <strong>{{ __('Pindai Tagihan AI') }}</strong> {{ __('untuk mengisi form secara otomatis dari foto faktur/tagihan dari supplier.') }}</span>
                        </div>

                        <div class="mb-3">
                            <strong class="d-block small text-slate-800"><i class="fas fa-truck text-primary me-1"></i> {{ __('1. Nama Supplier/Vendor') }}</strong>
                            <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">{{ __('Ketik nama supplier tempat Anda berutang. Jika supplier baru, sistem akan otomatis menyimpannya.') }}</span>
                        </div>

                        <div class="mb-3">
                            <strong class="d-block small text-slate-800"><i class="far fa-calendar-alt text-success me-1"></i> {{ __('2. Tanggal Tagihan') }}</strong>
                            <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">{{ __('Tentukan kapan supplier menerbitkan tagihan ini dan kapan batas waktu Anda harus melunasinya.') }}</span>
                        </div>

                        <div class="mb-3">
                            <strong class="d-block small text-slate-800"><i class="fas fa-align-left text-warning me-1"></i> {{ __('3. Keterangan') }}</strong>
                            <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">{{ __('Tuliskan rincian pembelian atau tagihan, misal "Pembelian bahan baku mentah 1 ton".') }}</span>
                        </div>

                        <div class="mb-3">
                            <strong class="d-block small text-slate-800"><i class="fas fa-money-bill-wave text-danger me-1"></i> {{ __('4. Nominal Utang') }}</strong>
                            <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">{{ __('Masukkan') }} <strong>{{ __('total kewajiban') }}</strong> {{ __('yang harus Anda bayarkan kepada supplier tersebut.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; background-color: #f8fafc; z-index: 10;">
                    <div class="modal-header border-0 pb-4 pt-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);">
                        <h5 class="modal-title fw-bold text-white mb-0">
                            <i class="fas fa-file-invoice-dollar me-2"></i>{{ __('Catat Utang') }}
                        </h5>
                        <div class="d-flex align-items-center gap-3">
                            <button type="button" class="btn btn-sm text-white border-white border opacity-75 hover-opacity-100 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; transition: all 0.2s;" @click="showUtangInfo = !showUtangInfo" :title="__('Panduan')">
                                <i class="fas fa-question"></i>
                            </button>
                            <button type="button" class="btn-close btn-close-white m-0" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                    <form @submit.prevent="submitForm">
                        <div class="modal-body p-4 transition-all">
                        <div class="mb-4 d-flex justify-content-between align-items-center p-3 rounded shadow-sm" style="background: linear-gradient(to right, #f8fafc, #f1f5f9); border: 1px dashed #94a3b8;">
                            <div>
                                <h6 class="mb-1 fw-bold" style="color: #0f172a;"><i class="fas fa-robot text-warning me-2"></i>{{ __('Pindai Tagihan AI') }}</h6>
                                <div class="small text-muted">{{ __('Unggah foto nota/faktur supplier, form ini akan terisi otomatis.') }}</div>
                            </div>
                            <button type="button" class="btn btn-sm shadow-sm transition-all flex-shrink-0" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #ffffff; border-radius: 40px; font-size: 13px; border: 1px solid #1e293b;" @click="triggerAIScan('payable')">
                                <i class="fas fa-camera me-1 text-warning"></i> {{ __('Pindai') }}
                            </button>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Nama Supplier / Vendor') }}</label>
                            <input list="supplier-list" v-model="form.contact_name" type="text" class="form-control custom-input input-danger" :placeholder="__('Ketik atau pilih nama supplier...')" required autocomplete="off" />
                            <datalist id="supplier-list">
                                <option v-for="contact in supplierContacts" :key="contact" :value="contact"></option>
                            </datalist>
                            <div class="form-text small opacity-75">{{ __('Pilih dari Master Data Supplier atau ketik nama baru.') }}</div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Tanggal Tagihan') }}</label>
                                <input v-model="form.invoice_date" type="date" class="form-control custom-input input-danger" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Jatuh Tempo (Opsional)') }}</label>
                                <input v-model="form.due_date" type="date" class="form-control custom-input input-danger" />
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Keterangan Utang') }}</label>
                            <textarea v-model="form.description" class="form-control custom-input input-danger" rows="2" :placeholder="__('Catatan tambahan...')"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Mata Uang') }}</label>
                            <select v-model="form.currency_code" class="form-select custom-input input-danger" required>
                                <option value="IDR">{{ __('IDR - Rupiah Indonesia') }}</option>
                                <option value="USD">{{ __('USD - Dolar AS') }}</option>
                                <option value="EUR">{{ __('EUR - Euro') }}</option>
                                <option value="SGD">{{ __('SGD - Dolar SG') }}</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Total Nominal Utang') }}</label>
                            <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                                <span class="input-group-text bg-white text-danger fw-bold custom-addon">{{ form.currency_code }}</span>
                                <input :value="formatCurrencyInput(form.amount)" @input="e => form.amount = parseCurrencyInput(e.target.value)" type="text" inputmode="numeric" class="form-control custom-input input-danger border-start-0 fw-bold text-danger fs-5" required />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 8px;">{{ __('Batal') }}</button>
                        <button type="submit" class="btn px-4 fw-bold transition-all text-white" style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); border-radius: 40px; box-shadow: 0 4px 15px rgba(220, 38, 38, 0.4); font-size: 13px;" :disabled="form.processing">
                            <span v-if="form.processing" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                            {{ __('Simpan Utang') }}
                        </button>
                    </div>
                </form>
            </div>
            </div>
        </div>
    </div>

    <!-- Modal Form Pay Invoice -->
    <div class="modal fade" id="payModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showPayInfo}">
                <!-- INFO PANEL PAY -->
                <div class="kpi-info-panel" :class="{'show-info': showPayInfo}">
                    <div class="p-4 h-100 overflow-auto custom-scrollbar">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h6 class="fw-bold mb-0" style="color: #3b82f6;"><i class="fas fa-book-open me-2"></i>{{ __('Panduan Pembayaran') }}</h6>
                            <button type="button" @click="showPayInfo = false" class="btn-close" style="font-size: 10px;"></button>
                        </div>
                        
                        <div class="mb-3">
                            <strong class="d-block small text-slate-800"><i class="fas fa-money-bill-wave text-primary me-1"></i> {{ __('1. Nominal Pembayaran') }}</strong>
                            <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">{{ __('Masukkan jumlah uang yang dibayarkan. Anda tidak harus membayar lunas sekaligus; jika uang yang dimasukkan kurang dari sisa tagihan, sistem akan otomatis mencatatnya sebagai') }} <strong>{{ __('Cicilan') }}</strong>.</span>
                        </div>
                        
                        <div class="mb-3">
                            <strong class="d-block small text-slate-800"><i class="far fa-calendar-check text-success me-1"></i> {{ __('2. Tanggal Pembayaran') }}</strong>
                            <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">{{ __('Pilih tanggal aktual saat Anda menerima atau mentransfer uang ini.') }}</span>
                        </div>
                        
                        <div class="mb-3">
                            <strong class="d-block small text-slate-800"><i class="fas fa-wallet text-warning me-1"></i> {{ __('3. Metode Pembayaran') }}</strong>
                            <span class="text-muted" style="font-size: 11.5px; line-height: 1.5; display: block; margin-top: 2px;">{{ __('Tentukan bagaimana pembayaran dilakukan. Riwayat metode pembayaran akan membantu Anda saat melakukan rekonsiliasi bank nanti.') }}</span>
                        </div>
                        
                        <div class="mt-4 p-3 rounded" style="background-color: #f8fafc; border-left: 3px solid #3b82f6;">
                            <span class="text-muted" style="font-size: 11px; line-height: 1.5; display: block;"><strong>{{ __('Otomatisasi:') }}</strong> {{ __('Pembayaran yang Anda simpan akan langsung tercatat sebagai kas masuk/keluar di Jurnal Umum!') }}</span>
                        </div>
                    </div>
                </div>

                <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; background-color: #f8fafc; z-index: 10;">
                    <div class="modal-header border-0 pb-4 pt-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);">
                        <h5 class="modal-title fw-bold text-white mb-0">
                            <i class="fas fa-money-bill-wave me-2"></i>{{ __('Pembayaran Tagihan / Cicilan') }}
                        </h5>
                        <div class="d-flex align-items-center gap-3">
                            <button type="button" class="btn btn-sm text-white border-white border opacity-75 hover-opacity-100 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; transition: all 0.2s;" @click="showPayInfo = !showPayInfo" :title="__('Panduan')">
                                <i class="fas fa-question"></i>
                            </button>
                            <button type="button" class="btn-close btn-close-white m-0" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                    <form @submit.prevent="submitPayment">
                        <div class="modal-body p-4 transition-all">
                            <div class="alert alert-info mb-4 border-0 shadow-sm" style="background-color: #eff6ff; border-radius: 10px;">
                                <strong class="text-primary">{{ payForm.invoice_number }}</strong> - {{ payForm.contact_name }}<br>
                                <span style="font-size: 13px;">{{ __('Sisa Tagihan:') }}</span> <strong class="text-danger fs-6">{{ formatCurrency(payForm.remaining_amount, payForm.currency_code) }}</strong>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Nominal Pembayaran') }}</label>
                                <div class="input-group shadow-sm" style="border-radius: 10px; overflow: hidden;">
                                    <span class="input-group-text bg-white fw-bold custom-addon text-primary">{{ payForm.currency_code }}</span>
                                    <input :value="formatCurrencyInput(payForm.amount)" @input="e => payForm.amount = parseCurrencyInput(e.target.value)" type="text" inputmode="numeric" class="form-control custom-input input-primary border-start-0 fw-bold fs-5 text-primary" required />
                                </div>
                                <div class="form-text small opacity-75">{{ __('Bisa dibayar lunas atau dicicil sebagian.') }}</div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Tanggal Pembayaran') }}</label>
                                    <input v-model="payForm.payment_date" type="date" class="form-control custom-input input-primary" required />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Metode Pembayaran') }}</label>
                                    <select v-model="payForm.payment_method" class="form-select custom-input input-primary" required>
                                        <option value="cash">{{ __('Tunai (Cash)') }}</option>
                                        <option value="transfer">{{ __('Transfer Bank') }}</option>
                                        <option value="qris">{{ __('QRIS / E-Wallet') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-slate-700 mb-1">{{ __('Keterangan Tambahan') }}</label>
                                <textarea v-model="payForm.notes" class="form-control custom-input input-primary" rows="2" :placeholder="__('Cth: Cicilan pertama...')"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-0 p-4 pt-0">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius: 8px;">{{ __('Batal') }}</button>
                            <button type="submit" class="btn px-4 fw-bold transition-all text-white" style="background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%); border-radius: 40px; box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4); font-size: 13px;" :disabled="payForm.processing">
                                <span v-if="payForm.processing" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                {{ __('Proses Pembayaran') }}
                            </button>
                        </div>
                    </form>
                </div>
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
    invoices: {
        type: Array,
        default: () => []
    },
    systemSuppliers: {
        type: Array,
        default: () => []
    },
    systemCustomers: {
        type: Array,
        default: () => []
    }
});

let piutangModalInstance = null;
let utangModalInstance = null;
let payModalInstance = null;
const showInvoiceGuide = ref(false);
const showPiutangInfo = ref(false);
const showUtangInfo = ref(false);
const showPayInfo = ref(false);

const form = useForm({
    type: 'receivable',
    contact_name: '',
    invoice_date: new Date().toISOString().split('T')[0],
    due_date: '',
    description: '',
    amount: '',
    currency_code: 'IDR'
});

const payForm = useForm({
    invoice_id: null,
    invoice_number: '',
    contact_name: '',
    remaining_amount: 0,
    amount: '',
    payment_date: new Date().toISOString().split('T')[0],
    payment_method: 'transfer',
    notes: '',
    currency_code: 'IDR'
});

const uniqueContacts = computed(() => {
    const contacts = new Set();
    props.invoices.forEach(inv => {
        if (inv.contact_name && inv.type === 'receivable') contacts.add(inv.contact_name);
    });
    if (props.systemCustomers && Array.isArray(props.systemCustomers)) {
        props.systemCustomers.forEach(c => {
            if (c) contacts.add(c);
        });
    }
    return Array.from(contacts).sort();
});

const supplierContacts = computed(() => {
    const contacts = new Set();
    props.invoices.forEach(inv => {
        if (inv.contact_name && inv.type === 'payable') contacts.add(inv.contact_name);
    });
    if (props.systemSuppliers && Array.isArray(props.systemSuppliers)) {
        props.systemSuppliers.forEach(c => {
            if (c) contacts.add(c);
        });
    }
    return Array.from(contacts).sort();
});

onMounted(() => {
    piutangModalInstance = new bootstrap.Modal(document.getElementById('piutangModal'));
    utangModalInstance = new bootstrap.Modal(document.getElementById('utangModal'));
    payModalInstance = new bootstrap.Modal(document.getElementById('payModal'));
});

const formatDate = (dateString) => {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }).format(date);
};

const formatCurrency = (value, currency = 'IDR') => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: currency || 'IDR' }).format(value || 0);
};

const formatCurrencyInput = (val) => {
    if (val === null || val === undefined || val === '') return '';
    return new Intl.NumberFormat('id-ID').format(val);
};

const parseCurrencyInput = (val) => {
    if (!val) return '';
    return parseInt(val.toString().replace(/[^0-9]/g, ''), 10) || 0;
};

const getStatusClass = (status) => {
    if (status === 'paid') return 'bg-success';
    if (status === 'partial') return 'bg-warning';
    return 'bg-secondary';
};

const openModal = (mode, data = null) => {
    if (mode === 'add_receivable') {
        form.reset();
        form.type = 'receivable';
        form.invoice_date = new Date().toISOString().split('T')[0];
        showPiutangInfo.value = false;
        piutangModalInstance.show();
    } else if (mode === 'add_payable') {
        form.reset();
        form.type = 'payable';
        form.invoice_date = new Date().toISOString().split('T')[0];
        showUtangInfo.value = false;
        utangModalInstance.show();
    } else if (mode === 'pay' && data) {
        payForm.reset();
        payForm.invoice_id = data.id;
        payForm.invoice_number = data.invoice_number;
        payForm.contact_name = data.contact_name;
        payForm.currency_code = data.currency_code || 'IDR';
        payForm.remaining_amount = data.amount - data.paid_amount;
        payForm.amount = payForm.remaining_amount; // Default isi full
        payForm.payment_date = new Date().toISOString().split('T')[0];
        showPayInfo.value = false;
        payModalInstance.show();
    }
};

const submitForm = () => {
    form.post('/finance-invoices', {
        preserveScroll: true,
        onSuccess: () => {
            if (form.type === 'receivable') piutangModalInstance.hide();
            else utangModalInstance.hide();
            form.reset();
        },
    });
};

const submitPayment = () => {
    payForm.post('/finance-invoices/' + payForm.invoice_id + '/pay', {
        preserveScroll: true,
        onSuccess: () => {
            payModalInstance.hide();
            payForm.reset();
        },
    });
};

const generateReminder = async (invoice) => {
    const { value: tone } = await Swal.fire({
        title: window.__ ? window.__('Pilih Gaya Bahasa') : 'Pilih Gaya Bahasa',
        input: 'select',
        inputOptions: {
            'ramah': 'Ramah (Friendly)',
            'profesional': 'Profesional',
            'tegas': 'Tegas (Strict)'
        },
        inputPlaceholder: 'Pilih gaya bahasa penagihan',
        showCancelButton: true,
        confirmButtonColor: '#0f172a'
    });
    
    if (tone) {
        Swal.fire({
            title: window.__ ? window.__('🤖 Menyusun Pesan...') : '🤖 Menyusun Pesan...',
            html: window.__ ? window.__('AI sedang merangkai kata-kata penagihan untuk pelanggan Anda...') : 'AI sedang merangkai kata-kata penagihan untuk pelanggan Anda...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });
        try {
            const response = await axios.post('/finance/ai/invoice-reminder', {
                invoice: invoice,
                tone: tone
            });
            if (response.data.success) {
                Swal.fire({
                    title: window.__ ? window.__('Draf Penagihan AI 🤖') : 'Draf Penagihan AI 🤖',
                    html: `
                        <div style="text-align: left; font-size: 14px; line-height: 1.6; background: #f8fafc; padding: 20px; border-radius: 8px; border-left: 4px solid #10b981;">
                            <div class="d-flex justify-content-end mb-3 gap-2">
                                <button id="copyReminderBtn" class="btn btn-sm btn-light border shadow-sm px-3" style="font-size: 12px; background: white; border-radius: 6px;">
                                    <i class="far fa-copy"></i> Copy
                                </button>
                                <a id="waReminderBtn" href="https://wa.me/?text=${encodeURIComponent(response.data.message)}" target="_blank" class="btn btn-sm shadow-sm px-3" style="background: #25D366; color: white; border: none; font-size: 12px; border-radius: 6px;">
                                    <i class="fab fa-whatsapp"></i> WhatsApp
                                </a>
                            </div>
                            <div style="white-space: pre-wrap;">${response.data.message}</div>
                        </div>
                    `,
                    width: '500px',
                    confirmButtonText: window.__ ? window.__('Tutup') : 'Tutup',
                    confirmButtonColor: '#0f172a',
                    didOpen: () => {
                        const btn = document.getElementById('copyReminderBtn');
                        if (btn) {
                            btn.addEventListener('click', () => {
                                navigator.clipboard.writeText(response.data.message).then(() => {
                                    btn.innerHTML = '<i class="fas fa-check text-success"></i> Copied!';
                                    setTimeout(() => btn.innerHTML = '<i class="far fa-copy"></i> Copy', 2000);
                                });
                            });
                        }
                    }
                });
                router.reload({ only: ['auth'] });
            }
        } catch (error) {
            Swal.fire('Error', error.response?.data?.error || 'Gagal membuat pesan tagihan.', 'error');
        }
    }
};

const triggerAIScan = async (type = 'payable') => {
    const { value: file } = await Swal.fire({
        title: window.__ ? window.__('Unggah Tagihan (JPG/PNG)') : 'Unggah Tagihan (JPG/PNG)',
        input: 'file',
        inputAttributes: {
            'accept': 'image/*',
            'aria-label': 'Unggah gambar faktur atau tagihan'
        },
        showCancelButton: true,
        confirmButtonText: window.__ ? window.__('Pindai Sekarang') : 'Pindai Sekarang',
        confirmButtonColor: '#1e293b'
    });

    if (file) {
        const formData = new FormData();
        formData.append('image', file);
        
        Swal.fire({
            title: window.__ ? window.__('🤖 Membaca Tagihan...') : '🤖 Membaca Tagihan...',
            html: window.__ ? window.__('AI Vision sedang mengekstrak data dari gambar Anda...') : 'AI Vision sedang mengekstrak data dari gambar Anda...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        try {
            const response = await axios.post('/finance/ai/scan-invoice', formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            });

            if (response.data.success) {
                Swal.close();
                const data = response.data.data;
                form.reset();
                form.type = type;
                form.contact_name = data.contact_name || '';
                form.invoice_date = data.invoice_date || new Date().toISOString().split('T')[0];
                form.invoice_number = data.invoice_number || '';
                form.amount = data.amount || '';
                form.description = data.description || '';
                
                if (type === 'payable') {
                    showUtangInfo.value = false;
                    utangModalInstance.show();
                } else {
                    showPiutangInfo.value = false;
                    piutangModalInstance.show();
                }
                router.reload({ only: ['auth'] });
            }
        } catch (error) {
            Swal.fire('Error', error.response?.data?.error || 'Gagal memindai tagihan.', 'error');
        }
    }
};

const triggerCashflowAI = async () => {
    if (!props.invoices || props.invoices.length === 0) {
        Swal.fire('Oops...', 'Tidak ada data tagihan.', 'warning');
        return;
    }
    Swal.fire({
        title: window.__ ? window.__('🔮 Analisa Arus Kas AI...') : '🔮 Analisa Arus Kas AI...',
        html: window.__ ? window.__('AI sedang membandingkan potensi piutang dan kewajiban utang Anda...') : 'AI sedang membandingkan potensi piutang dan kewajiban utang Anda...',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });
    try {
        const response = await axios.post('/finance/ai/cashflow-forecast', {
            invoices: props.invoices
        });
        if (response.data.success) {
            Swal.fire({
                title: window.__ ? window.__('Prediksi Arus Kas AI 🔮') : 'Prediksi Arus Kas AI 🔮',
                html: `
                    <div style="text-align: justify; font-size: 14px; line-height: 1.6; background: #f8fafc; padding: 20px; border-radius: 8px; border-left: 4px solid #0284c7;">
                        <div class="d-flex justify-content-end mb-3">
                            <button id="copyForecastBtn" class="btn btn-sm btn-light border shadow-sm px-3" style="font-size: 12px; background: white; border-radius: 6px;">
                                <i class="far fa-copy"></i> Copy
                            </button>
                        </div>
                        <div style="white-space: pre-wrap;">${response.data.forecast}</div>
                    </div>
                `,
                width: '600px',
                confirmButtonText: window.__ ? window.__('Tutup') : 'Tutup',
                confirmButtonColor: '#0f172a',
                didOpen: () => {
                    const btn = document.getElementById('copyForecastBtn');
                    if (btn) {
                        btn.addEventListener('click', () => {
                            navigator.clipboard.writeText(response.data.forecast).then(() => {
                                btn.innerHTML = '<i class="fas fa-check text-success"></i> Copied!';
                                setTimeout(() => btn.innerHTML = '<i class="far fa-copy"></i> Copy', 2000);
                            });
                        });
                    }
                }
            });
            router.reload({ only: ['auth'] });
        }
    } catch (error) {
        Swal.fire('Error', error.response?.data?.error || 'Gagal melakukan analisa.', 'error');
    }
};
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

/* ===== CUSTOM INPUT STYLES ===== */
.custom-input {
    background-color: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    padding: 0.65rem 1rem;
    font-size: 14px;
    transition: all 0.3s ease;
    box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.02);
}
.custom-input:focus {
    background-color: #ffffff;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05), inset 0 1px 2px rgba(0, 0, 0, 0.02) !important;
}
.input-success:focus {
    border-color: #10b981 !important;
}
.input-danger:focus {
    border-color: #ef4444 !important;
}
.input-primary:focus {
    border-color: #3b82f6 !important;
}
.custom-addon {
    border: 1px solid #cbd5e1;
    border-right: none;
    padding: 0.65rem 1rem;
}
</style>
