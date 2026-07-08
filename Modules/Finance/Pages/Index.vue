<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper" style="background: #f8fafc; min-height: 100vh;">
        <div class="content container-fluid py-4 finance-theme-wrapper">

            <!-- Breadcrumbs -->
            <div class="mb-3 mb-md-4 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold mb-1 text-slate-800" style="color: #0f172a; font-size: clamp(1.1rem, 3vw, 24px); font-weight: 800;">{{ __('Sistem Keuangan & Akuntansi') }}</h4>
                    <div class="d-flex align-items-center gap-2 small" style="font-size: 13px;">
                        <span class="text-muted">{{ __('Dashboard') }}</span>
                        <span class="text-muted">/</span>
                        <span class="text-primary fw-semibold" style="color: #3b82f6;">{{ __('Sistem Keuangan') }}</span>
                    </div>
                </div>
                <div>
                    <button @click="openJournalModalFromHeader" class="btn px-4 py-2 shadow-lg transition-all text-nowrap d-flex align-items-center justify-content-center gap-2" style="background: linear-gradient(135deg, #10b981 0%, #047857 100%); color: #ffffff; border-radius: 50px; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4); font-size: 15px; border: 2px solid #34d399; font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase;">
                        <i class="fas fa-plus-circle" style="font-size: 18px;"></i> {{ __('Tambah Transaksi') }}
                    </button>
                </div>
            </div>

            <!-- Tab Bar -->
            <div class="mb-3 mb-md-4 p-1 no-scrollbar sticky-tab-bar" style="background: #020617; border-radius: 50px; border: 1px solid #1e293b; display: flex; align-items: center; justify-content: space-around; overflow-x: auto; white-space: nowrap;">
                <button @click="activeTab = 'dashboard'"
                    class="btn py-2 px-3 py-md-2.5 px-md-4 border-0 fw-bold transition-all d-flex align-items-center justify-content-center gap-2 flex-grow-1"
                    :style="activeTab === 'dashboard' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 40px; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.5); font-size: 13px; border: 1px solid #14b8a6;' : 'color: #94a3b8; background: transparent; font-size: 13px;'">
                    <i class="fas fa-chart-line"></i> {{ __('Overview') }}
                </button>
                <button @click="activeTab = 'journals'"
                    class="btn py-2 px-3 py-md-2.5 px-md-4 border-0 fw-bold transition-all d-flex align-items-center justify-content-center gap-2 flex-grow-1"
                    :style="activeTab === 'journals' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 40px; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.5); font-size: 13px; border: 1px solid #14b8a6;' : 'color: #94a3b8; background: transparent; font-size: 13px;'">
                    <i class="fas fa-list-ul me-2"></i> {{ __('Riwayat') }}
                </button>
                <button @click="activeTab = 'invoices'"
                    class="btn py-2 px-3 py-md-2.5 px-md-4 border-0 fw-bold transition-all d-flex align-items-center justify-content-center gap-2 flex-grow-1"
                    :style="activeTab === 'invoices' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 40px; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.5); font-size: 13px; border: 1px solid #14b8a6;' : 'color: #94a3b8; background: transparent; font-size: 13px;'">
                    <i class="fas fa-file-invoice-dollar"></i> {{ __('Utang/Piutang') }}
                </button>
                <button @click="activeTab = 'recon'"
                    class="btn py-2 px-3 py-md-2.5 px-md-4 border-0 fw-bold transition-all d-flex align-items-center justify-content-center gap-2 flex-grow-1"
                    :style="activeTab === 'recon' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 40px; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.5); font-size: 13px; border: 1px solid #14b8a6;' : 'color: #94a3b8; background: transparent; font-size: 13px;'">
                    <i class="fas fa-university"></i> {{ __('Rekon Bank') }}
                </button>
                <button @click="activeTab = 'analytics'"
                    class="btn py-2 px-3 py-md-2.5 px-md-4 border-0 fw-bold transition-all d-flex align-items-center justify-content-center gap-2 flex-grow-1"
                    :style="activeTab === 'analytics' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 40px; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.5); font-size: 13px; border: 1px solid #14b8a6;' : 'color: #94a3b8; background: transparent; font-size: 13px;'">
                    <i class="fas fa-chart-pie"></i> {{ __('Laporan') }}
                </button>
                <button @click="activeTab = 'settings'"
                    class="btn py-2 px-3 py-md-2.5 px-md-4 border-0 fw-bold transition-all d-flex align-items-center justify-content-center gap-2 flex-grow-1"
                    :style="activeTab === 'settings' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 40px; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.5); font-size: 13px; border: 1px solid #14b8a6;' : 'color: #94a3b8; background: transparent; font-size: 13px;'">
                    <i class="fas fa-sliders-h"></i> {{ __('Pengaturan') }}
                </button>
            </div>

            <!-- DASHBOARD TAB -->
            <div v-if="activeTab === 'dashboard'">
                <!-- Dashboard Header with Currency Selector -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-wallet text-primary me-2"></i>{{ __('Ringkasan Keuangan') }}</h5>
                    <div class="d-flex align-items-center bg-white border rounded shadow-sm px-2 py-1">
                        <i class="fas fa-coins text-muted me-2"></i>
                        <select v-model="selectedCurrency" class="form-select border-0 shadow-none fw-bold" style="min-width: 120px; cursor: pointer; background-color: transparent;">
                            <option value="IDR">{{ __('IDR (Rupiah)') }}</option>
                            <option value="USD">{{ __('USD (Dolar AS)') }}</option>
                            <option value="EUR">{{ __('EUR (Euro)') }}</option>
                            <option value="SGD">{{ __('SGD (Dolar SG)') }}</option>
                        </select>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <button @click="activeTab = 'journals'" class="btn bg-white border shadow-sm fw-bold px-3 py-2 transition-all d-flex align-items-center gap-2" style="border-radius: 10px; color: #10b981;">
                        <i class="fas fa-plus-circle"></i> {{ __('Catat Pemasukan') }}
                    </button>
                    <button @click="activeTab = 'journals'" class="btn bg-white border shadow-sm fw-bold px-3 py-2 transition-all d-flex align-items-center gap-2" style="border-radius: 10px; color: #ef4444;">
                        <i class="fas fa-minus-circle"></i> {{ __('Catat Pengeluaran') }}
                    </button>
                    <button @click="activeTab = 'invoices'" class="btn bg-white border shadow-sm fw-bold px-3 py-2 transition-all d-flex align-items-center gap-2" style="border-radius: 10px; color: #3b82f6;">
                        <i class="fas fa-file-invoice"></i> {{ __('Buat Tagihan') }}
                    </button>
                    <button @click="activeTab = 'recon'" class="btn bg-white border shadow-sm fw-bold px-3 py-2 transition-all d-flex align-items-center gap-2" style="border-radius: 10px; color: #8b5cf6;">
                        <i class="fas fa-exchange-alt"></i> {{ __('Mutasi Bank') }}
                    </button>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6 col-lg-3">
                        <div class="card border-0 shadow-sm h-100 position-relative" style="border-radius: 16px; background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); border: 1px solid rgba(255,255,255,0.1);; color: #ffffff; padding: 24px; min-height: 150px;">
                            <span class="text-uppercase fw-semibold d-block mb-1" style="font-size: 13px;">
                                {{ __('Total Saldo Kas') }}
                                <i class="fas fa-question-circle ms-1 opacity-75" data-bs-toggle="tooltip" :title="__('Total saldo dari semua kategori bertipe Aset/Harta (misal: Kas Utama, Rekening Bank).')"></i>
                            </span>
                            <h3 class="fw-bold mb-0 text-white mt-2" :style="{ whiteSpace: 'nowrap', fontSize: dynamicFontSize(formatCurrency(currentTotalKas)) }">{{ formatCurrency(currentTotalKas) }}</h3>
                            <div class="position-absolute" style="right: -10px; bottom: -20px; opacity: 0.15; font-size: 100px;">
                                <i class="fas fa-wallet"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card border-0 shadow-sm h-100 position-relative" style="border-radius: 16px; background: linear-gradient(135deg, #d97706 0%, #92400e 100%); border: 1px solid rgba(255,255,255,0.1);; color: #ffffff; padding: 24px; min-height: 150px;">
                            <span class="text-uppercase fw-semibold d-block mb-1" style="font-size: 13px;">
                                {{ __('Total Pendapatan') }}
                                <i class="fas fa-question-circle ms-1 opacity-75" data-bs-toggle="tooltip" :title="__('Total dari seluruh pencatatan kategori bertipe Pendapatan (misal: Hasil Penjualan).')"></i>
                            </span>
                            <h3 class="fw-bold mb-0 text-white mt-2" :style="{ whiteSpace: 'nowrap', fontSize: dynamicFontSize(formatCurrency(currentTotalPendapatan)) }">{{ formatCurrency(currentTotalPendapatan) }}</h3>
                            <div class="position-absolute" style="right: -10px; bottom: -20px; opacity: 0.15; font-size: 100px;">
                                <i class="fas fa-chart-bar"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card border-0 shadow-sm h-100 position-relative" style="border-radius: 16px; background: linear-gradient(135deg, #9f1239 0%, #4c0519 100%); border: 1px solid rgba(255,255,255,0.1);; color: #ffffff; padding: 24px; min-height: 150px;">
                            <span class="text-uppercase fw-semibold d-block mb-1" style="font-size: 13px;">
                                {{ __('Total Pengeluaran') }}
                                <i class="fas fa-question-circle ms-1 opacity-75" data-bs-toggle="tooltip" :title="__('Total dari seluruh pencatatan kategori bertipe Beban/Biaya (misal: Biaya Gaji, Listrik).')"></i>
                            </span>
                            <h3 class="fw-bold mb-0 text-white mt-2" :style="{ whiteSpace: 'nowrap', fontSize: dynamicFontSize(formatCurrency(currentTotalPengeluaran)) }">{{ formatCurrency(currentTotalPengeluaran) }}</h3>
                            <div class="position-absolute" style="right: -10px; bottom: -20px; opacity: 0.15; font-size: 100px;">
                                <i class="fas fa-receipt"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card border-0 shadow-sm h-100 position-relative" style="border-radius: 16px; background: linear-gradient(135deg, #1e3a8a 0%, #172554 100%); border: 1px solid rgba(255,255,255,0.1);; color: #ffffff; padding: 24px; min-height: 150px;">
                            <span class="text-uppercase fw-semibold d-block mb-1" style="font-size: 13px;">
                                {{ __('Laba / Rugi Bersih') }}
                                <i class="fas fa-question-circle ms-1 opacity-75" data-bs-toggle="tooltip" :title="__('Selisih antara Total Pendapatan dikurangi Total Pengeluaran.')"></i>
                            </span>
                            <h3 class="fw-bold mb-0 text-white mt-2" :style="{ whiteSpace: 'nowrap', fontSize: dynamicFontSize(formatCurrency(currentTotalPendapatan - currentTotalPengeluaran)) }">{{ formatCurrency(currentTotalPendapatan - currentTotalPengeluaran) }}</h3>
                            <div class="position-absolute" style="right: -10px; bottom: -20px; opacity: 0.15; font-size: 100px;">
                                <i class="fas fa-hand-holding-usd"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- AI Advisor Panel -->
                <div class="card border-0 shadow-sm mb-4 position-relative overflow-hidden" style="border-radius: 16px; background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.6) 100%); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.5);">
                    <div class="position-absolute" style="right: -20px; top: -20px; opacity: 0.05; font-size: 150px; color: #10b981; pointer-events: none;">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center gap-4">
                        <div class="flex-shrink-0 bg-white rounded-circle shadow-sm d-flex justify-content-center align-items-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-robot text-success fs-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="fw-bold mb-1" style="color: #064e3b;">{{ __('AI Financial Advisor') }}</h5>
                            <div v-if="aiInsightLoading" class="text-muted small">
                                <i class="fas fa-circle-notch fa-spin me-2"></i>{{ __('AI sedang menganalisis laporan bulan ini...') }}
                            </div>
                            <div v-else-if="aiInsightResult" class="text-dark small fw-medium p-3 mt-2" style="line-height: 1.6; white-space: pre-wrap; background: #f8fafc; border-radius: 8px; border-left: 4px solid #10b981;">{{ aiInsightResult }}</div>
                            <div v-else class="text-muted small">
                                {{ __('Dapatkan ringkasan cerdas dan satu saran bisnis paling krusial untuk arus kas Anda bulan ini langsung dari AI.') }}
                            </div>
                        </div>
                        <div class="flex-shrink-0 mt-3 mt-md-0">
                            <button @click="generateAIInsight" :disabled="aiInsightLoading || aiInsightResult !== ''" class="btn btn-dark rounded-pill px-4 shadow-sm text-nowrap fw-bold" :style="{ background: '#0f172a', fontSize: '13px', opacity: (aiInsightLoading || aiInsightResult !== '') ? '0.5' : '1' }">
                                <i class="fas fa-magic me-2 text-warning"></i>{{ __('Minta Saran AI') }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Row 1: Chart & Breakdown -->
                <div class="row g-3 mb-4">
                    <!-- Chart -->
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                            <div class="card-header bg-white border-0 py-3">
                                <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-chart-line text-primary me-2"></i>{{ __('Tren Pendapatan & Pengeluaran') }}</h6>
                            </div>
                            <div class="card-body pt-0">
                                <apexchart v-if="chartSeries.length > 0" type="bar" height="300" :options="chartOptions" :series="chartSeries"></apexchart>
                                <div v-else class="text-center py-5 text-muted">
                                    <i class="fas fa-spinner fa-spin fa-2x mb-2"></i><br>
                                    {{ __('Memuat grafik...') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Breakdown -->
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                            <div class="card-header bg-white border-0 py-3">
                                <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-piggy-bank text-success me-2"></i>{{ __('Rincian Saldo Rekening') }}</h6>
                            </div>
                            <div class="card-body pt-0 p-0" style="max-height: 300px; overflow-y: auto;">
                                <ul class="list-group list-group-flush">
                                    <li v-for="acc in assetAccounts" :key="acc.id" class="list-group-item d-flex justify-content-between align-items-center py-3">
                                        <div>
                                            <span class="fw-semibold d-block text-dark" style="font-size: 14px;">{{ acc.name }}</span>
                                            <small class="text-muted">{{ acc.code }}</small>
                                        </div>
                                        <span class="fw-bold text-success">{{ formatCurrency(acc.balance, acc.currency_code) }}</span>
                                    </li>
                                    <li v-if="assetAccounts.length === 0" class="list-group-item text-center py-4 text-muted">
                                        {{ __('Belum ada aset terdaftar.') }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Row 2: Recent Transactions & Pending Invoices -->
                <div class="row g-3 mb-4">
                    <!-- Recent Transactions -->
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                                <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-history text-secondary me-2"></i>{{ __('Transaksi Terakhir') }}</h6>
                                <button @click="activeTab = 'journals'" class="btn btn-sm btn-light text-primary" style="border-radius: 6px;">{{ __('Lihat Semua') }}</button>
                            </div>
                            <div class="card-body pt-0 p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <tbody>
                                            <tr v-for="j in recentJournals" :key="j.id">
                                                <td class="ps-3 py-3">
                                                    <div class="fw-semibold text-dark">{{ j.description }}</div>
                                                    <small class="text-muted">{{ formatDate(j.transaction_date) }}</small>
                                                </td>
                                                <td class="text-end pe-3 py-3">
                                                    <span class="fw-bold text-dark">{{ formatCurrency(j.amount, j.currency_code) }}</span>
                                                </td>
                                            </tr>
                                            <tr v-if="recentJournals.length === 0">
                                                <td colspan="2" class="text-center py-4 text-muted">{{ __('Belum ada transaksi.') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Pending Invoices -->
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px;">
                            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                                <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-exclamation-circle text-danger me-2"></i>{{ __('Tagihan Menunggu (Jatuh Tempo)') }}</h6>
                                <button @click="activeTab = 'invoices'" class="btn btn-sm btn-light text-primary" style="border-radius: 6px;">{{ __('Lihat Semua') }}</button>
                            </div>
                            <div class="card-body pt-0 p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <tbody>
                                            <tr v-for="inv in pendingInvoices" :key="inv.id">
                                                <td class="ps-3 py-3">
                                                    <div class="fw-semibold text-dark">{{ inv.contact_name }}</div>
                                                    <small class="text-muted">
                                                        <span :class="['badge me-1', inv.type === 'receivable' ? 'bg-success' : 'bg-danger']">
                                                            {{ inv.type === 'receivable' ? __('Piutang') : __('Utang') }}
                                                        </span>
                                                        {{ inv.invoice_number }}
                                                    </small>
                                                </td>
                                                <td class="text-end pe-3 py-3">
                                                    <div class="fw-bold" style="color: #ef4444;">{{ formatCurrency(inv.amount - inv.paid_amount, inv.currency_code) }}</div>
                                                </td>
                                            </tr>
                                            <tr v-if="pendingInvoices.length === 0">
                                                <td colspan="2" class="text-center py-4 text-muted">{{ __('Semua tagihan sudah lunas.') }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Panduan Dashboard - Collapsible -->
                <div class="mt-3">
                    <div class="d-flex align-items-center justify-content-between gap-3 px-4 py-3 guide-banner"
                         style="border-radius: 14px; background: linear-gradient(135deg, #0d2137 0%, #0f2744 50%, #0a1f38 100%); cursor: pointer; user-select: none;"
                         @click="showDashboardGuide = !showDashboardGuide">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" style="width: 44px; height: 44px; background: rgba(251,191,36,0.15); border: 1px solid rgba(251,191,36,0.3);">
                                <i class="fas fa-book-open" style="color: #fbbf24;"></i>
                            </div>
                            <div>
                                <div style="font-size: 10px; font-weight: 700; letter-spacing: 1.5px; color: #fbbf24; text-transform: uppercase; margin-bottom: 2px;">{{ __('Edukasi & Panduan') }}</div>
                                <h6 class="fw-bold mb-0" style="color: #fbbf24; font-size: 15px;">{{ __('Panduan Lengkap Dashboard') }}</h6>
                                <p class="mb-0" style="font-size: 12px; color: rgba(255,255,255,0.55);">{{ __('Pelajari fungsi dari setiap elemen di halaman pusat kendali ini.') }}</p>
                            </div>
                        </div>
                        <button type="button" class="btn fw-bold d-flex align-items-center gap-2 flex-shrink-0"
                                style="background: #fbbf24; color: #1e293b; border-radius: 40px; font-size: 13px; padding: 8px 18px; border: none; box-shadow: 0 4px 12px rgba(251,191,36,0.4); transition: all 0.2s ease;"
                                @click.stop="showDashboardGuide = !showDashboardGuide">
                            {{ showDashboardGuide ? __('Sembunyikan') : __('Lihat Panduan') }}
                            <i :class="showDashboardGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="font-size: 11px;"></i>
                        </button>
                    </div>

                    <!-- Collapsible Content -->
                    <div v-show="showDashboardGuide" class="guide-content mt-4 bg-white p-4" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                        <p class="text-muted mb-4 small" style="line-height: 1.7; text-align: justify;" v-html="__('Dashboard Keuangan adalah <span class=\'badge bg-primary-light text-primary px-2 py-0\'>Pusat Kendali (Control Center)</span> utama dari bisnis Anda. Di sini, Anda dapat memantau seluruh arus pergerakan uang secara sekilas pandang tanpa harus menggali data terlalu dalam. Sistem bekerja layaknya <strong>Auto-Pilot</strong> yang menyinkronkan data dari kasir dan HRD.')"></p>

                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #10b981; font-size: 15px;"><i class="fas fa-bolt me-2"></i>1. {{ __('Tombol Aksi Cepat (Quick Actions)') }}</h6>
                            <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Deretan tombol di bagian atas berfungsi sebagai jalan pintas. Anda bisa langsung melompat untuk mencatat Pemasukan/Pengeluaran manual, membuat Invoice/Tagihan baru, atau mengelola Mutasi Bank, <span class=\'fw-bold text-success\'>tanpa perlu masuk ke menu yang rumit</span>.')"></p>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #0ea5e9; font-size: 15px;"><i class="fas fa-th-large me-2"></i>2. {{ __('4 Kartu Ringkasan (Metrics)') }}</h6>
                            <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Menyajikan 4 angka paling krusial: Total Saldo Kas (uang yang Anda pegang), Total Pendapatan, Total Pengeluaran, dan Laba Bersih. Anda dapat mengganti mata uang di sudut kanan atas untuk melihat ringkasan dalam <span class=\'badge bg-info-light text-info px-1 py-0\'>mata uang asing</span>.')"></p>
                        </div>
                        
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #d97706; font-size: 15px;"><i class="fas fa-chart-bar me-2"></i>3. {{ __('Tren & Rincian Saldo') }}</h6>
                            <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Grafik akan membantu Anda membandingkan <strong class=\'text-success\'>Pemasukan</strong> vs <strong class=\'text-danger\'>Pengeluaran</strong> secara visual dari bulan ke bulan. Sedangkan Rincian Saldo Rekening memecah &quot;Total Saldo Kas&quot; Anda ke berbagai dompet penyimpanannya (seperti Kasir, Bank BCA, dll).')"></p>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #ef4444; font-size: 15px;"><i class="fas fa-exclamation-triangle me-2"></i>4. {{ __('Tagihan Belum Lunas') }}</h6>
                            <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Tabel peringatan otomatis. Jika ada <em>Invoice</em> yang <span class=\'badge bg-danger-light text-danger px-1 py-0\'>jatuh tempo</span> atau belum dibayar oleh klien, akan selalu muncul di sini agar Anda bisa segera menagihnya sebelum merugikan arus kas (cashflow).')"></p>
                        </div>
                        
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #8b5cf6; font-size: 15px;"><i class="fas fa-robot me-2"></i>5. {{ __('Asisten AI Terintegrasi') }}</h6>
                            <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;">{{ __('Sistem ini telah dilengkapi Kecerdasan Buatan (AI) yang tersebar di beberapa menu. AI dapat membantu Anda memindai nota/faktur (Scan AI), memprediksi kelancaran arus kas, hingga melakukan audit otomatis (AI Audit) pada riwayat transaksi Anda.') }}</p>
                        </div>
                    </div>
                </div>

                <!-- SET PIN ALERT -->
                <div v-if="!props.hasFinancePin && userRole === 1" class="alert alert-warning mt-4 shadow-sm border-0 d-flex align-items-center justify-content-between" style="border-radius: 12px; background: linear-gradient(135deg, #fffbeb, #fef3c7);">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x text-warning me-3"></i>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">{{ __('Keamanan Finansial Belum Aktif!') }}</h6>
                            <p class="mb-0 text-muted small">{{ __('Anda belum mengatur PIN Persetujuan Keuangan. Sistem approval tidak akan berjalan maksimal sebelum PIN diatur.') }}</p>
                        </div>
                    </div>
                    <button class="btn btn-warning fw-bold shadow-sm" @click="openPinModal">
                        {{ __('Atur PIN Sekarang') }}
                    </button>
                </div>
            </div>

            <!-- Modal Set PIN -->
            <div class="modal fade" id="setPinModal" tabindex="-1" aria-hidden="true" ref="setPinModalRef">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                        <div class="modal-header border-0 bg-warning" style="border-radius: 16px 16px 0 0;">
                            <h6 class="modal-title fw-bold text-dark"><i class="fas fa-key me-2"></i>{{ props.hasFinancePin ? 'Ubah PIN Keuangan' : 'Buat PIN Baru' }}</h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form @submit.prevent="submitPinForm">
                            <div class="modal-body p-4 text-center">
                                <template v-if="props.hasFinancePin">
                                    <p class="small text-muted mb-2">{{ __('Untuk alasan keamanan, masukkan PIN lama Anda sebelum membuat PIN baru.') }}</p>
                                    <input type="password" v-model="pinForm.old_pin" class="form-control text-center fs-5 fw-bold mb-3" :placeholder="__('PIN LAMA')" required minlength="4" maxlength="6" style="letter-spacing: 5px; background: #f8fafc;" />
                                    <hr class="text-muted">
                                </template>
                                <p class="small text-muted mb-2">{{ props.hasFinancePin ? __('Masukkan 6 digit PIN Baru:') : __('Buat 6 digit PIN untuk menyetujui setiap transaksi pengeluaran dalam jumlah besar.') }}</p>
                                <input type="password" v-model="pinForm.pin" class="form-control text-center fs-4 fw-bold mb-2" :placeholder="props.hasFinancePin ? __('PIN BARU') : '* * * * * *'" required minlength="4" maxlength="6" style="letter-spacing: 5px;" />
                            </div>
                            <div class="modal-footer border-0 p-3 pt-0 justify-content-center">
                                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">{{ __('Batal') }}</button>
                                <button type="submit" class="btn btn-warning fw-bold btn-sm" :disabled="pinForm.processing">{{ __('Simpan PIN') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- SETTINGS TAB -->
            <div v-if="activeTab === 'settings'">
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <button @click="settingsSubTab = 'accounts'"
                        class="btn fw-bold py-2 px-3 transition-all d-flex align-items-center justify-content-center gap-2"
                        :style="settingsSubTab === 'accounts' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 8px; border: none; box-shadow: 0 4px 10px rgba(15, 118, 110, 0.4);' : 'color: #475569; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px;'">
                        <i class="fas fa-book"></i> <span style="font-size: 13px;">{{ __('Kategori') }}</span>
                    </button>
                    
                    <button @click="settingsSubTab = 'currency'"
                        class="btn fw-bold py-2 px-3 transition-all d-flex align-items-center justify-content-center gap-2"
                        :style="settingsSubTab === 'currency' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 8px; border: none; box-shadow: 0 4px 10px rgba(15, 118, 110, 0.4);' : 'color: #475569; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px;'">
                        <i class="fas fa-coins"></i> <span style="font-size: 13px;">{{ __('Mata Uang') }}</span>
                    </button>
                    
                    <button @click="settingsSubTab = 'mappings'"
                        class="btn fw-bold py-2 px-3 transition-all d-flex align-items-center justify-content-center gap-2"
                        :style="settingsSubTab === 'mappings' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 8px; border: none; box-shadow: 0 4px 10px rgba(15, 118, 110, 0.4);' : 'color: #475569; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px;'">
                        <i class="fas fa-cogs"></i> <span style="font-size: 13px;">{{ __('Mapping') }}</span>
                    </button>
                    
                    <button @click="settingsSubTab = 'tax'"
                        class="btn fw-bold py-2 px-3 transition-all d-flex align-items-center justify-content-center gap-2"
                        :style="settingsSubTab === 'tax' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 8px; border: none; box-shadow: 0 4px 10px rgba(15, 118, 110, 0.4);' : 'color: #475569; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px;'">
                        <i class="fas fa-percent"></i> <span style="font-size: 13px;">{{ __('Pajak') }}</span>
                    </button>
                    
                    <button @click="settingsSubTab = 'invoice'"
                        class="btn fw-bold py-2 px-3 transition-all d-flex align-items-center justify-content-center gap-2"
                        :style="settingsSubTab === 'invoice' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 8px; border: none; box-shadow: 0 4px 10px rgba(15, 118, 110, 0.4);' : 'color: #475569; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px;'">
                        <i class="fas fa-file-invoice-dollar"></i> <span style="font-size: 13px;">{{ __('Faktur') }}</span>
                    </button>
                    
                    <button @click="settingsSubTab = 'period'"
                        class="btn fw-bold py-2 px-3 transition-all d-flex align-items-center justify-content-center gap-2"
                        :style="settingsSubTab === 'period' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 8px; border: none; box-shadow: 0 4px 10px rgba(15, 118, 110, 0.4);' : 'color: #475569; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px;'">
                        <i class="fas fa-calendar-alt"></i> <span style="font-size: 13px;">{{ __('Tutup Buku') }}</span>
                    </button>
                    
                    <button @click="settingsSubTab = 'payment'"
                        class="btn fw-bold py-2 px-3 transition-all d-flex align-items-center justify-content-center gap-2"
                        :style="settingsSubTab === 'payment' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 8px; border: none; box-shadow: 0 4px 10px rgba(15, 118, 110, 0.4);' : 'color: #475569; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px;'">
                        <i class="fas fa-wallet"></i> <span style="font-size: 13px;">{{ __('Rekening') }}</span>
                    </button>
                    
                    <button @click="settingsSubTab = 'budget'"
                        class="btn fw-bold py-2 px-3 transition-all d-flex align-items-center justify-content-center gap-2"
                        :style="settingsSubTab === 'budget' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 8px; border: none; box-shadow: 0 4px 10px rgba(15, 118, 110, 0.4);' : 'color: #475569; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px;'">
                        <i class="fas fa-bullseye"></i> <span style="font-size: 13px;">{{ __('Anggaran') }}</span>
                    </button>
                    
                    <button @click="settingsSubTab = 'security'"
                        class="btn fw-bold py-2 px-3 transition-all d-flex align-items-center justify-content-center gap-2"
                        :style="settingsSubTab === 'security' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 8px; border: none; box-shadow: 0 4px 10px rgba(15, 118, 110, 0.4);' : 'color: #475569; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px;'">
                        <i class="fas fa-shield-alt"></i> <span style="font-size: 13px;">{{ __('Keamanan (PIN)') }}</span>
                    </button>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div v-if="settingsSubTab === 'accounts'">
                            <AccountList :accounts="props.accounts" />
                        </div>
                        <div v-if="settingsSubTab === 'currency'">
                            <div class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
                                <div class="card-header bg-white border-0 py-4" style="border-radius: 16px 16px 0 0;">
                                    <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-coins text-primary me-2"></i>{{ __('Pengaturan Mata Uang') }}</h5>
                                    <p class="text-muted small mb-0 mt-1">{{ __('Atur mata uang utama dan kelola kurs jika menggunakan multi-currency.') }}</p>
                                </div>
                                <div class="card-body p-4 pt-0">
                                    <div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-4" style="border-radius: 12px;">
                                        <i class="fas fa-info-circle fa-2x me-3 text-info"></i>
                                        <div>
                                            <strong class="text-dark">{{ __('Sistem Multi-Currency Aktif (Auto-Pilot)') }}</strong><br>
                                            <span class="small text-muted">{{ __('Berikut adalah daftar mata uang yang otomatis diaktifkan oleh sistem karena sedang Anda gunakan pada Laci Kas (Kategori) saat ini.') }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="fw-bold text-dark mb-0">{{ __('Mata Uang Tersedia:') }}</h6>
                                        <button @click="openAddCurrencyModal" class="btn btn-sm fw-bold shadow-sm" style="background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border: none; border-radius: 8px;">
                                            <i class="fas fa-plus me-1"></i> {{ __('Tambah Mata Uang') }}
                                        </button>
                                    </div>
                                    <div class="d-flex flex-wrap gap-3">
                                        <div v-for="(balances, code) in props.balancesByCurrency" :key="code" class="card border-0 shadow-sm text-center" style="border-radius: 12px; min-width: 120px; background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%);">
                                            <div class="card-body p-3">
                                                <h4 class="fw-bold text-white mb-1">{{ code }}</h4>
                                                <span class="badge bg-white text-success rounded-pill px-2">{{ __('AKTIF') }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-4 pt-4 border-top">
                                        <p class="small text-muted mb-0"><i class="fas fa-lightbulb text-warning me-1"></i> <strong>{{ __('Tips:') }}</strong> {{ __('Untuk menambah mata uang baru (misal: JPY, GBP), Anda cukup membuat') }} <strong>{{ __('Kategori Kas') }}</strong> {{ __('baru di menu "Kategori (Bagan Akun)" dan pilih mata uang tersebut. Mata uang akan otomatis muncul di sini!') }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Panduan Pengaturan Mata Uang - Collapsible -->
                            <div class="mt-3">
                                <div class="d-flex align-items-center justify-content-between gap-3 px-4 py-3 guide-banner"
                                     style="border-radius: 14px; background: linear-gradient(135deg, #0d2137 0%, #0f2744 50%, #0a1f38 100%); cursor: pointer; user-select: none;"
                                     @click="showCurrencyGuide = !showCurrencyGuide">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" style="width: 44px; height: 44px; background: rgba(251,191,36,0.15); border: 1px solid rgba(251,191,36,0.3);">
                                            <i class="fas fa-book-open" style="color: #fbbf24;"></i>
                                        </div>
                                        <div>
                                            <div style="font-size: 10px; font-weight: 700; letter-spacing: 1.5px; color: #fbbf24; text-transform: uppercase; margin-bottom: 2px;">{{ __('Edukasi & Panduan') }}</div>
                                            <h6 class="fw-bold mb-0" style="color: #fbbf24; font-size: 15px;">{{ __('Panduan Mata Uang') }}</h6>
                                            <p class="mb-0" style="font-size: 12px; color: rgba(255,255,255,0.55);">{{ __('Pelajari fungsi dan cara kerja fitur multi-currency di sistem Anda.') }}</p>
                                        </div>
                                    </div>
                                    <button class="btn fw-bold d-flex align-items-center gap-2 flex-shrink-0"
                                            style="background: #fbbf24; color: #1e293b; border-radius: 40px; font-size: 13px; padding: 8px 18px; border: none; box-shadow: 0 4px 12px rgba(251,191,36,0.4); transition: all 0.2s ease;"
                                            @click.stop="showCurrencyGuide = !showCurrencyGuide">
                                        {{ showCurrencyGuide ? __('Sembunyikan') : __('Lihat Panduan') }}
                                        <i :class="showCurrencyGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="font-size: 11px;"></i>
                                    </button>
                                </div>

                                <!-- Collapsible Content -->
                                <div v-show="showCurrencyGuide" class="guide-content mt-4 bg-white p-4" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                                    <p class="text-muted mb-4 small" style="line-height: 1.7; text-align: justify;" v-html="__('Halaman ini berfungsi sebagai pusat kendali untuk mengelola berbagai jenis mata uang yang berlaku di dalam bisnis Anda. Sistem AiWhat menggunakan pendekatan <span class=\'badge bg-primary-light text-primary px-2 py-0\'>Multi-Currency Auto-Pilot</span>, yang artinya sistem dirancang secerdas mungkin agar Anda tidak perlu repot melakukan pengaturan manual yang rumit.')"></p>

                                    <div class="mb-4">
                                        <h6 class="fw-bold mb-2" style="color: #0f766e; font-size: 15px;"><i class="fas fa-robot me-2"></i>{{ __('1. Mode "Auto-Pilot"') }}</h6>
                                        <p class="small text-muted mb-2" style="text-align: justify;" v-html="__('Di bagian atas terdapat panel informasi berwarna biru muda yang menyatakan <strong class=\'text-slate-800\'>&quot;Sistem Multi-Currency Aktif (Auto-Pilot)&quot;</strong>.')"></p>
                                        <p class="small text-muted mb-1" style="line-height: 1.7; text-align: justify;" v-html="__('<strong class=\'text-slate-800\'>Artinya:</strong> Sistem <span class=\'fw-bold text-success\'>secara otomatis mendeteksi</span> mata uang apa saja yang sedang Anda gunakan dalam operasional sehari-hari.')"></p>
                                        <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('<strong class=\'text-slate-800\'>Cara kerjanya:</strong> Jika di halaman sebelumnya (&quot;Kategori / Bagan Akun&quot;) Anda membuat dompet/laci kas baru (misalnya Bank BCA dengan mata uang IDR), maka mata uang IDR akan otomatis terdaftar dan aktif di halaman ini tanpa perlu Anda tambahkan manual.')"></p>
                                    </div>

                                    <div class="mb-4">
                                        <h6 class="fw-bold mb-2" style="color: #0f766e; font-size: 15px;"><i class="fas fa-list me-2"></i>{{ __('2. Daftar Mata Uang (Kartu Hijau)') }}</h6>
                                        <p class="small text-muted mb-2" style="text-align: justify;" v-html="__('Di bagian tengah, terdapat kartu besar berwarna hijau bertuliskan <strong class=\'text-success\'>IDR (AKTIF)</strong>.')"></p>
                                        <p class="small text-muted mb-1" style="line-height: 1.7; text-align: justify;">{{ __('Kartu ini menampilkan semua mata uang yang saat ini "hidup" dan digunakan dalam pembukuan Anda.') }}</p>
                                        <p class="small text-muted mb-1" style="line-height: 1.7; text-align: justify;">{{ __('Karena saat ini semua laci kas (kas utama, rekening bank, dll) menggunakan Rupiah, maka hanya IDR yang muncul.') }}</p>
                                        <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Status <span class=\'badge bg-success-light text-success px-1 py-0\'>AKTIF</span> menandakan bahwa mata uang ini siap digunakan untuk transaksi (Jurnal, Invoice, dll).')"></p>
                                    </div>

                                    <div class="mb-0">
                                        <h6 class="fw-bold mb-2" style="color: #0f766e; font-size: 15px;"><i class="fas fa-plus-circle me-2"></i>{{ __('3. Tombol "+ Tambah Mata Uang"') }}</h6>
                                        <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;">{{ __('Tombol ini disediakan jika sewaktu-waktu Anda ingin mendaftarkan mata uang asing secara manual (misalnya USD untuk persiapan ekspor) tanpa harus membuat laci kasnya terlebih dahulu.') }}</p>
                                    </div>

                                    <div class="mb-4">
                                        <h6 class="fw-bold mb-2" style="color: #d97706; font-size: 15px;"><i class="fas fa-lightbulb me-2"></i>{{ __('4. Tips Pintar') }}</h6>
                                        <p class="small text-muted mb-2" style="text-align: justify;">{{ __('Terdapat tips lampu kuning yang menjelaskan "jalan pintas" cerdas dari sistem ini:') }}</p>
                                        <p class="small text-muted mb-1" style="line-height: 1.7; text-align: justify;">{{ __('Alih-alih Anda capek-capek mengklik "+ Tambah Mata Uang" lalu mengatur kurs, Anda cukup membuat') }} <strong>{{ __('Kategori Kas') }}</strong> {{ __('baru di tab sebelah (tab "Kategori").') }}</p>
                                        <p class="small text-muted mb-1" style="line-height: 1.7; text-align: justify;">{{ __('Misalnya, Anda membuat dompet "Kas PayPal" dan memilih mata uang USD.') }}</p>
                                        <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;">{{ __('Saat itu juga, mata uang USD akan') }} <strong>{{ __('otomatis tercipta') }}</strong>, {{ __('muncul di halaman ini, dan sistem siap memproses transaksi multi-currency Anda!') }}</p>
                                    </div>
                                    
                                    <!-- Kesimpulan -->
                                    <div class="p-4" style="border-radius: 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #3b82f6;">
                                        <h6 class="fw-bold text-primary mb-2">{{ __('Singkatnya:') }}</h6>
                                        <p class="text-muted small mb-0" style="line-height: 1.7;">
                                            {{ __('Halaman ini adalah') }} <strong>"{{ __('layar monitor') }}"</strong> {{ __('untuk melihat mata uang apa saja yang hidup di perusahaan Anda. Berkat fitur auto-pilot, Anda nyaris tidak perlu menyentuh halaman ini kecuali Anda ingin mengelola nilai tukar (kurs) antar mata uang yang lebih advance di kemudian hari.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-if="settingsSubTab === 'mappings'">
                            <MappingSettings :accounts="props.accounts" :mappings="props.mappings" />
                        </div>
                        <div v-if="settingsSubTab === 'tax'">
                            <TaxSettings :finance-settings="props.financeSettings" />
                        </div>
                        <div v-if="settingsSubTab === 'invoice'">
                            <InvoiceSettings :finance-settings="props.financeSettings" />
                        </div>
                        <div v-if="settingsSubTab === 'period'">
                            <PeriodSettings :finance-settings="props.financeSettings" />
                        </div>
                        <div v-if="settingsSubTab === 'security'">
                            <div v-if="props.hasFinancePin && !isSecurityUnlocked" class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
                                <div class="card-body p-5 text-center">
                                    <div class="mb-4">
                                        <i class="fas fa-lock text-warning" style="font-size: 4rem; text-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);"></i>
                                    </div>
                                    <h5 class="fw-bold text-dark mb-2">{{ __('Brankas Terkunci') }}</h5>
                                    <p class="text-muted mb-4">{{ __('Masukkan PIN Keuangan Anda untuk mengakses dan mengubah pengaturan keamanan.') }}</p>
                                    <form @submit.prevent="unlockSecurity" class="d-inline-block" style="max-width: 300px;">
                                        <div class="input-group mb-3" style="box-shadow: 0 2px 8px rgba(0,0,0,0.05); border-radius: 8px;">
                                            <span class="input-group-text bg-white border-end-0 border-light"><i class="fas fa-key text-muted"></i></span>
                                            <input type="password" v-model="unlockPin" class="form-control border-start-0 border-light text-center fw-bold fs-5" placeholder="* * * * * *" required minlength="4" maxlength="6" style="letter-spacing: 5px;">
                                        </div>
                                        <button type="submit" class="btn btn-warning w-100 fw-bold shadow-sm" :disabled="isUnlocking" style="border-radius: 8px;">
                                            <i class="fas" :class="isUnlocking ? 'fa-spinner fa-spin' : 'fa-unlock'"></i> 
                                            {{ isUnlocking ? __('Memverifikasi...') : __('Buka Brankas') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div v-else class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
                                <div class="card-header bg-white border-0 py-4" style="border-radius: 16px 16px 0 0;">
                                    <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-shield-alt text-warning me-2"></i>{{ __('Pengaturan Keamanan & PIN') }}</h5>
                                    <p class="text-muted small mb-0 mt-1">{{ __('Kelola PIN persetujuan ganda Anda untuk menjaga keamanan transaksi besar.') }}</p>
                                </div>
                                <div class="card-body p-4 pt-0">
                                    <div class="alert border-0 shadow-sm d-flex align-items-center justify-content-between mb-4" :class="props.hasFinancePin ? 'alert-success' : 'alert-warning'" style="border-radius: 12px; background: linear-gradient(135deg, #f8fafc, #f1f5f9);">
                                        <div class="d-flex align-items-center">
                                            <i class="fa-2x me-3" :class="props.hasFinancePin ? 'fas fa-check-circle text-success' : 'fas fa-exclamation-triangle text-warning'"></i>
                                            <div>
                                                <h6 class="fw-bold text-dark mb-1">{{ props.hasFinancePin ? __('Keamanan Finansial Aktif') : __('Keamanan Finansial Belum Aktif!') }}</h6>
                                                <p class="mb-0 text-muted small">{{ props.hasFinancePin ? __('PIN Keuangan Anda sudah terdaftar dan siap melindungi akun ini.') : __('Anda belum mengatur PIN Persetujuan Keuangan. Sistem approval tidak akan berjalan maksimal.') }}</p>
                                            </div>
                                        </div>
                                        <button class="btn fw-bold shadow-sm" :class="props.hasFinancePin ? 'btn-outline-success bg-white' : 'btn-warning'" @click="openPinModal">
                                            {{ props.hasFinancePin ? __('Ubah PIN') : __('Atur PIN Sekarang') }}
                                        </button>
                                    </div>
                                    <div class="mt-4 pt-4 border-top">
                                        <h6 class="fw-bold text-dark mb-2">{{ __('Batas Nominal Approval (Rp)') }}</h6>
                                        <p class="small text-muted mb-3">{{ __('Tentukan batas nominal transaksi yang diizinkan tanpa persetujuan. Pengeluaran yang nilainya') }} <b>{{ __('sama dengan atau lebih besar') }}</b> {{ __('dari batas ini akan ditahan (Pending) dan memerlukan PIN Anda.') }}</p>
                                        <div class="input-group mb-4" style="max-width: 350px; border-radius: 8px; overflow: hidden; border: 1px solid #cbd5e1; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                                            <span class="input-group-text bg-light border-0 fw-bold text-secondary">Rp</span>
                                            <input type="text" class="form-control border-0 fw-bold text-dark" v-model="displayThreshold" style="font-size: 15px;">
                                            <button class="btn fw-bold px-4" style="background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border: none;" type="button" @click="saveThresholdSettings" :disabled="settingsForm.processing">
                                                {{ settingsForm.processing ? '...' : __('Simpan') }}
                                            </button>
                                        </div>
                                    </div>
                                    <div class="mt-4 pt-4 border-top">
                                        <p class="small text-muted mb-0"><i class="fas fa-lightbulb text-warning me-1"></i> <strong>{{ __('Tips:') }}</strong> {{ __('Untuk keamanan maksimal, jangan atur batas nominal terlalu tinggi agar aliran kas besar tetap dalam pantauan Anda.') }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Panduan Pengaturan Keamanan - Collapsible -->
                            <div class="mt-3">
                                <div class="d-flex align-items-center justify-content-between gap-3 px-4 py-3 guide-banner"
                                     style="border-radius: 14px; background: linear-gradient(135deg, #0d2137 0%, #0f2744 50%, #0a1f38 100%); cursor: pointer; user-select: none;"
                                     @click="showSecurityGuide = !showSecurityGuide">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" style="width: 44px; height: 44px; background: rgba(251,191,36,0.15); border: 1px solid rgba(251,191,36,0.3);">
                                            <i class="fas fa-book-open" style="color: #fbbf24;"></i>
                                        </div>
                                        <div>
                                            <div style="font-size: 10px; font-weight: 700; letter-spacing: 1.5px; color: #fbbf24; text-transform: uppercase; margin-bottom: 2px;">{{ __('Edukasi & Panduan') }}</div>
                                            <h6 class="fw-bold mb-0" style="color: #fbbf24; font-size: 15px;">{{ __('Panduan Keamanan (PIN)') }}</h6>
                                            <p class="mb-0" style="font-size: 12px; color: rgba(255,255,255,0.55);">{{ __('Pelajari fungsi batas nominal dan sistem otorisasi berlapis.') }}</p>
                                        </div>
                                    </div>
                                    <button class="btn fw-bold d-flex align-items-center gap-2 flex-shrink-0"
                                            style="background: #fbbf24; color: #1e293b; border-radius: 40px; font-size: 13px; padding: 8px 18px; border: none; box-shadow: 0 4px 12px rgba(251,191,36,0.4); transition: all 0.2s ease;"
                                            @click.stop="showSecurityGuide = !showSecurityGuide">
                                        {{ showSecurityGuide ? __('Sembunyikan') : __('Lihat Panduan') }}
                                        <i :class="showSecurityGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="font-size: 11px;"></i>
                                    </button>
                                </div>

                                <!-- Collapsible Content -->
                                <div v-show="showSecurityGuide" class="guide-content mt-4 bg-white p-4" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                                    <p class="text-muted mb-4 small" style="line-height: 1.7; text-align: justify;" v-html="__('Halaman Keamanan berfungsi sebagai <span class=\'badge bg-danger-light text-danger px-2 py-0\'>&quot;Brankas Digital&quot;</span> untuk melindungi arus kas bisnis Anda dari pengeluaran yang tidak terkontrol atau tidak sah.')"></p>

                                    <div class="mb-4">
                                        <h6 class="fw-bold mb-2" style="color: #ef4444; font-size: 15px;"><i class="fas fa-shield-alt me-2"></i>{{ __('1. PIN Keuangan (Double Security)') }}</h6>
                                        <p class="small text-muted mb-1" style="line-height: 1.7; text-align: justify;" v-html="__('PIN ini berfungsi sebagai <span class=\'fw-bold text-danger\'>tanda tangan digital ganda Anda (2FA)</span>. Walaupun ada orang yang tahu <em>password</em> login Anda, mereka tetap tidak bisa menyetujui transaksi jika tidak tahu 6-digit PIN ini.')"></p>
                                        <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('<strong class=\'text-slate-800\'>Catatan:</strong> Sangat disarankan untuk mereset/mengubah PIN ini secara berkala, terutama jika ada pergantian struktur manajemen keuangan.')"></p>
                                    </div>

                                    <div class="mb-0">
                                        <h6 class="fw-bold mb-2" style="color: #0ea5e9; font-size: 15px;"><i class="fas fa-hand-holding-usd me-2"></i>{{ __('2. Batas Nominal (Threshold)') }}</h6>
                                        <p class="small text-muted mb-1" style="line-height: 1.7; text-align: justify;" v-html="__('Ini adalah batas toleransi sistem terhadap transaksi pengeluaran. Anda bisa mempercayakan transaksi harian yang kecil kepada staf kasir, namun <strong class=\'text-danger\'>menahan transaksi besar</strong> untuk wajib meminta persetujuan Anda.')"></p>
                                        <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Contoh: Jika diatur di angka <strong class=\'text-slate-800\'>Rp 1.000.000</strong>, maka pengeluaran beli alat tulis 50 ribu akan otomatis disetujui, tapi pembayaran suplier sebesar 2 juta akan tertahan dan muncul status <span class=\'badge bg-warning text-dark px-1 py-0\'>PENDING</span> sampai Anda masukkan PIN.')"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-if="settingsSubTab === 'payment'">
                            <PaymentMethodsSettings :payment-accounts="props.paymentAccounts" />
                        </div>
                        <div v-if="settingsSubTab === 'budget'">
                            <BudgetingSettings :budgets="props.budgets" :accounts="props.accounts" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Add Currency -->
            <div class="modal fade" id="addCurrencyModal" tabindex="-1" aria-hidden="true" ref="addCurrencyModalRef">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showCurrencyGuide}">
                        <!-- INFO PANEL -->
                        <div class="kpi-info-panel" :class="{'show-info': showCurrencyGuide}">
                            <div class="p-4 h-100 overflow-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold mb-0" style="color: #0f766e;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Mata Uang') }}</h6>
                                    <button type="button" @click="showCurrencyGuide = false" class="btn-close" style="font-size: 10px;"></button>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('1. Tambah Mata Uang') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">{{ __('Gunakan menu ini untuk menambahkan mata uang baru yang belum Anda miliki di sistem.') }}</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('2. Pembuatan Kas Otomatis') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">{{ __('Setelah Anda menyimpannya, sistem akan otomatis membuatkan 1 laci "Kas Utama" dengan mata uang tersebut.') }}</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('3. Mata Uang Terkunci') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">{{ __('Mata uang yang berlabel "AKTIF" dan berwarna abu-abu berarti sudah pernah ditambahkan dan sedang aktif. Anda tidak perlu menambahkannya lagi.') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; z-index: 10;">
                            <div class="modal-header border-0 pb-3 pt-4 d-flex justify-content-between align-items-center" style="background: rgba(15, 118, 110, 0.1); border-radius: 16px 16px 0 0;">
                                <h6 class="modal-title fw-bold d-flex align-items-center gap-2" style="color: #0f766e;">
                                    <i class="fas fa-plus-circle"></i> {{ __('Tambah Mata Uang') }}
                                </h6>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" @click="showCurrencyGuide = !showCurrencyGuide" 
                                        class="btn btn-sm btn-outline-secondary border-0 rounded-circle d-flex align-items-center justify-content-center" 
                                        style="width: 28px; height: 28px; padding: 0;" :title="__('Panduan Form')">
                                        <i class="fas fa-question-circle" style="color: #0f766e;"></i>
                                    </button>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                            </div>
                        <form @submit.prevent="submitAddCurrencyForm">
                            <div class="modal-body p-4">
                                <p class="small text-muted mb-3 text-center">{{ __('Pilih mata uang baru. Sistem otomatis akan membuat Laci "Kas Utama" untuk mata uang ini.') }}</p>
                                <label class="form-label small fw-bold text-muted">{{ __('Pilih Mata Uang') }}</label>
                                <div class="dropdown w-100 mb-2">
                                    <button class="btn bg-light border-0 w-100 text-start d-flex justify-content-between align-items-center shadow-sm fw-bold" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="padding: 10px 16px;">
                                        <span>{{ addCurrencyForm.currency_code ? availableCurrencies[addCurrencyForm.currency_code] : __('-- Pilih Mata Uang --') }}</span>
                                        <i class="fas fa-chevron-down text-muted"></i>
                                    </button>
                                    <ul class="dropdown-menu w-100 border-0 shadow-lg p-2 mt-1" style="border-radius: 12px; max-height: 250px; overflow-y: auto;">
                                        <li v-for="(name, code) in availableCurrencies" :key="code">
                                            <a class="dropdown-item py-2 fw-semibold rounded custom-currency-item mb-1 d-flex justify-content-between align-items-center" href="#" 
                                               @click.prevent="!props.balancesByCurrency[code] ? addCurrencyForm.currency_code = code : null" 
                                               :class="{ 
                                                   'active-currency': addCurrencyForm.currency_code === code,
                                                   'disabled text-muted': props.balancesByCurrency[code],
                                                   'bg-light': props.balancesByCurrency[code]
                                               }">
                                                <span>{{ name }}</span>
                                                <span v-if="props.balancesByCurrency[code]" class="badge bg-secondary" style="font-size: 10px;">{{ __('AKTIF') }}</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="modal-footer border-0 p-3 pt-0 justify-content-center">
                                <button type="button" class="btn btn-light fw-bold text-muted" data-bs-dismiss="modal">{{ __('Batal') }}</button>
                                <button type="submit" class="btn fw-bold shadow-sm" :disabled="addCurrencyForm.processing || !addCurrencyForm.currency_code" style="background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border: none;">{{ __('Simpan') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

            <!-- JOURNALS TAB -->
            <div v-show="activeTab === 'journals'">
                <JournalList ref="journalListRef" :journals="props.journals" :accounts="props.accounts" />
            </div>

            <!-- INVOICES TAB -->
            <div v-if="activeTab === 'invoices'">
                <InvoiceList :invoices="props.invoices" :system-suppliers="props.systemSuppliers" :system-customers="props.systemCustomers" />
            </div>


            <!-- RECON TAB -->
            <div v-if="activeTab === 'recon'">
                <BankReconciliation :recons="props.recons" :journals="props.journals" />
            </div>

            <!-- ANALYTICS TAB -->
            <div v-if="activeTab === 'analytics'">
                <div class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
                    <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center" style="border-radius: 16px 16px 0 0;">
                        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-chart-pie text-primary me-2"></i>{{ __('Laporan Keuangan') }}</h5>
                        <a href="/finance/export-pdf" target="_blank" class="btn btn-danger btn-sm shadow-sm" style="border-radius: 8px;">
                            <i class="fas fa-file-pdf me-1"></i> {{ __('Cetak PDF Laba/Rugi') }}
                        </a>
                    </div>
                    
                    <div class="card-header bg-light p-2 border-bottom d-flex gap-2">
                        <button @click="analyticsTab = 'labarugi'" class="btn btn-sm transition-all" :style="analyticsTab === 'labarugi' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 40px; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.5); font-size: 13px; border: 1px solid #14b8a6;' : 'color: #64748b; border-radius: 40px; border: 1px solid #cbd5e1;'">{{ __('Laba / Rugi') }}</button>
                        <button @click="analyticsTab = 'neraca'" class="btn btn-sm transition-all" :style="analyticsTab === 'neraca' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 40px; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.5); font-size: 13px; border: 1px solid #14b8a6;' : 'color: #64748b; border-radius: 40px; border: 1px solid #cbd5e1;'">{{ __('Neraca (Balance Sheet)') }}</button>
                        <button @click="analyticsTab = 'aruskas'" class="btn btn-sm transition-all" :style="analyticsTab === 'aruskas' ? 'background: linear-gradient(135deg, #0f766e 0%, #064e3b 100%); color: #fcd34d; border-radius: 40px; box-shadow: 0 4px 15px rgba(15, 118, 110, 0.5); font-size: 13px; border: 1px solid #14b8a6;' : 'color: #64748b; border-radius: 40px; border: 1px solid #cbd5e1;'">{{ __('Arus Kas (Cash Flow)') }}</button>
                    </div>

                    <div class="card-body">
                        <!-- LABA RUGI -->
                        <div v-if="analyticsTab === 'labarugi'">
                            <h6 class="fw-bold text-muted mb-4 text-center">{{ __('Grafik Pendapatan vs Pengeluaran Tahunan') }}</h6>
                            <apexchart v-if="chartSeries.length > 0" type="bar" height="350" :options="chartOptions" :series="chartSeries"></apexchart>
                            <div v-else class="text-center py-5 text-muted">
                                <i class="fas fa-spinner fa-spin fa-2x mb-2"></i><br>
                                {{ __('Memuat grafik...') }}
                            </div>
                        </div>

                        <!-- NERACA -->
                        <div v-if="analyticsTab === 'neraca'" class="row g-4">
                            <h6 class="fw-bold text-muted mb-2 text-center">{{ __('Posisi Keuangan (Neraca)') }}</h6>
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded h-100 border">
                                    <h6 class="fw-bold text-success border-bottom pb-2">{{ __('ASET (HARTA)') }}</h6>
                                    <table class="table table-sm table-borderless mt-2">
                                        <tr v-for="asset in balanceSheet.assets" :key="asset.name">
                                            <td>{{ asset.name }}</td>
                                            <td class="text-end fw-semibold">{{ formatCurrency(asset.balance) }}</td>
                                        </tr>
                                    </table>
                                    <div class="d-flex justify-content-between fw-bold text-success border-top pt-2 mt-3">
                                        <span>{{ __('Total Aset') }}</span>
                                        <span>{{ formatCurrency(balanceSheet.total_assets) }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded h-100 border">
                                    <h6 class="fw-bold text-danger border-bottom pb-2">{{ __('KEWAJIBAN & MODAL') }}</h6>
                                    <div class="text-muted small fw-bold mb-1">{{ __('KEWAJIBAN (UTANG)') }}</div>
                                    <table class="table table-sm table-borderless">
                                        <tr v-for="liab in balanceSheet.liabilities" :key="liab.name">
                                            <td>{{ liab.name }}</td>
                                            <td class="text-end fw-semibold">{{ formatCurrency(liab.balance) }}</td>
                                        </tr>
                                    </table>
                                    
                                    <div class="text-muted small fw-bold mt-3 mb-1">{{ __('MODAL (EKUITAS)') }}</div>
                                    <table class="table table-sm table-borderless">
                                        <tr v-for="eq in balanceSheet.equities" :key="eq.name">
                                            <td>{{ eq.name }}</td>
                                            <td class="text-end fw-semibold">{{ formatCurrency(eq.balance) }}</td>
                                        </tr>
                                    </table>

                                    <div class="d-flex justify-content-between fw-bold text-danger border-top pt-2 mt-3">
                                        <span>{{ __('Total Kewajiban & Modal') }}</span>
                                        <span>{{ formatCurrency(balanceSheet.total_liabilities_equities) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ARUS KAS -->
                        <div v-if="analyticsTab === 'aruskas'">
                            <h6 class="fw-bold text-muted mb-4 text-center">{{ __('Laporan Arus Kas (Cash Flow)') }}</h6>
                            <div class="row justify-content-center">
                                <div class="col-md-8">
                                    <ul class="list-group list-group-flush border rounded">
                                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                            <div>
                                                <i class="fas fa-arrow-down text-success me-2"></i>
                                                <span class="fw-semibold">{{ __('Uang Masuk ke Kas') }}</span>
                                            </div>
                                            <span class="fw-bold text-success">+ {{ formatCurrency(cashFlow.in) }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                            <div>
                                                <i class="fas fa-arrow-up text-danger me-2"></i>
                                                <span class="fw-semibold">{{ __('Uang Keluar dari Kas') }}</span>
                                            </div>
                                            <span class="fw-bold text-danger">- {{ formatCurrency(cashFlow.out) }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center py-3 bg-light">
                                            <span class="fw-bold">{{ __('Arus Kas Bersih (Net Cash Flow)') }}</span>
                                            <span class="fw-bold" :class="cashFlow.net >= 0 ? 'text-success' : 'text-danger'">
                                                {{ cashFlow.net >= 0 ? '+' : '' }} {{ formatCurrency(cashFlow.net) }}
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Panduan Laporan Keuangan - Collapsible -->
                <div class="mt-3">
                    <div class="d-flex align-items-center justify-content-between gap-3 px-4 py-3 guide-banner"
                         style="border-radius: 14px; background: linear-gradient(135deg, #0d2137 0%, #0f2744 50%, #0a1f38 100%); cursor: pointer; user-select: none;"
                         @click="showLaporanGuide = !showLaporanGuide">
                        <div class="d-flex align-items-center gap-3">
                            <div class="d-flex align-items-center justify-content-center flex-shrink-0 rounded-circle" style="width: 44px; height: 44px; background: rgba(251,191,36,0.15); border: 1px solid rgba(251,191,36,0.3);">
                                <i class="fas fa-book-open" style="color: #fbbf24;"></i>
                            </div>
                            <div>
                                <div style="font-size: 10px; font-weight: 700; letter-spacing: 1.5px; color: #fbbf24; text-transform: uppercase; margin-bottom: 2px;">{{ __('Edukasi & Panduan') }}</div>
                                <h6 class="fw-bold mb-0" style="color: #fbbf24; font-size: 15px;">{{ __('Panduan Laporan Keuangan') }}</h6>
                                <p class="mb-0" style="font-size: 12px; color: rgba(255,255,255,0.55);">{{ __('Pusat evaluasi bisnis dari 3 laporan utama.') }}</p>
                            </div>
                        </div>
                        <button type="button" class="btn fw-bold d-flex align-items-center gap-2 flex-shrink-0"
                                style="background: #fbbf24; color: #1e293b; border-radius: 40px; font-size: 13px; padding: 8px 18px; border: none; box-shadow: 0 4px 12px rgba(251,191,36,0.4); transition: all 0.2s ease;"
                                @click.stop="showLaporanGuide = !showLaporanGuide">
                            {{ showLaporanGuide ? __('Sembunyikan') : __('Lihat Panduan') }}
                            <i :class="showLaporanGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="font-size: 11px;"></i>
                        </button>
                    </div>

                    <!-- Collapsible Content -->
                    <div v-show="showLaporanGuide" class="guide-content mt-4 bg-white p-4" style="border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                        <p class="text-muted mb-4 small" style="line-height: 1.7; text-align: justify;" v-html="__('Laporan Keuangan adalah <span class=\'badge bg-primary-light text-primary px-2 py-0\'>&quot;Rapor&quot;</span> dari bisnis Anda. Seluruh transaksi dari kasir, penggajian, hingga jurnal manual, pada akhirnya akan dirangkum secara otomatis di halaman ini.')"></p>

                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #0ea5e9; font-size: 15px;"><i class="fas fa-chart-line me-2"></i>1. {{ __('Laba / Rugi (Profit & Loss)') }}</h6>
                            <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Menyajikan rangkuman total <strong class=\'text-success\'>Pendapatan</strong> dikurangi dengan seluruh <strong class=\'text-danger\'>Pengeluaran/Biaya operasional</strong> Anda. Grafik ini membantu Anda melihat secara cepat apakah bisnis Anda menghasilkan untung bersih atau sedang merugi pada bulan/tahun ini.')"></p>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #10b981; font-size: 15px;"><i class="fas fa-balance-scale me-2"></i>2. {{ __('Neraca (Balance Sheet)') }}</h6>
                            <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Menyajikan posisi kekayaan perusahaan Anda. Anda bisa melihat perbandingan antara <span class=\'fw-bold text-success\'>HARTA</span> (kas, bank, piutang, aset) berbanding dengan <span class=\'fw-bold text-danger\'>KEWAJIBAN</span> (utang) dan <span class=\'fw-bold text-primary\'>MODAL</span>. Total Harta harus selalu <span class=\'badge bg-success-light text-success px-1 py-0\'>seimbang (balance)</span> dengan total Utang + Modal.')"></p>
                        </div>
                        
                        <div class="mb-0">
                            <h6 class="fw-bold mb-2" style="color: #d97706; font-size: 15px;"><i class="fas fa-water me-2"></i>3. {{ __('Arus Kas (Cash Flow)') }}</h6>
                            <p class="small text-muted mb-0" style="line-height: 1.7; text-align: justify;" v-html="__('Memantau pergerakan Uang Tunai secara riil. Terkadang bisnis terlihat untung di atas kertas Laba/Rugi, namun uang kasnya tipis karena terlalu banyak piutang macet. Laporan arus kas ini membantu Anda memastikan <span class=\'fw-bold text-warning\'>ketersediaan dana cair (likuiditas)</span>.')"></p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, watch, nextTick, computed } from 'vue';
import { useForm, router, usePage } from '@inertiajs/vue3';
import AccountList from './Components/AccountList.vue';
import JournalList from './Components/JournalList.vue';
import MappingSettings from './Components/MappingSettings.vue';
import TaxSettings from './Components/TaxSettings.vue';
import InvoiceSettings from './Components/InvoiceSettings.vue';
import PeriodSettings from './Components/PeriodSettings.vue';
import PaymentMethodsSettings from './Components/PaymentMethodsSettings.vue';
import BudgetingSettings from './Components/BudgetingSettings.vue';
import InvoiceList from './Components/InvoiceList.vue';
import BankReconciliation from './Components/BankReconciliation.vue';
import apexchart from 'vue3-apexcharts';
import axios from 'axios';
import * as bootstrap from 'bootstrap';
import Swal from 'sweetalert2';

const props = defineProps({
    accounts: {
        type: Array,
        default: () => []
    },
    journals: {
        type: Array,
        default: () => []
    },
    mappings: {
        type: Array,
        default: () => []
    },
    invoices: {
        type: Array,
        default: () => []
    },
    recons: {
        type: Array,
        default: () => []
    },
    balancesByCurrency: {
        type: Object,
        default: () => ({})
    },
    isAutoSeeded: {
        type: Boolean,
        default: false
    },
    hasFinancePin: {
        type: Boolean,
        default: false
    },
    industryProfile: {
        type: String,
        default: 'corporate'
    },
    systemSuppliers: {
        type: Array,
        default: () => []
    },
    systemCustomers: {
        type: Array,
        default: () => []
    },
    financeSettings: {
        type: Object,
        default: () => ({})
    },
    paymentAccounts: {
        type: Array,
        default: () => []
    },
    budgets: {
        type: Array,
        default: () => []
    }
});

const page = usePage();
const userRole = computed(() => page.props.auth?.role_id || 2);
const activeTab = ref(localStorage.getItem('financeActiveTab') || (userRole.value === 1 ? 'dashboard' : 'journals'));
const settingsSubTab = ref(localStorage.getItem('financeSettingsSubTab') || 'accounts');
const showCurrencyGuide = ref(false);
const journalListRef = ref(null);

const openJournalModalFromHeader = () => {
    nextTick(() => {
        setTimeout(() => {
            if (journalListRef.value) {
                journalListRef.value.openModal();
            } else {
                console.warn('journalListRef is still null after timeout');
            }
        }, 150);
    });
};

watch(() => page.url, (newUrl) => {
    const urlParams = new URLSearchParams(newUrl.split('?')[1] || '');
    const tabFromUrl = urlParams.get('tab');
    if (tabFromUrl && activeTab.value !== tabFromUrl) {
        activeTab.value = tabFromUrl;
    }
}, { immediate: true });

watch(activeTab, (newVal) => {
    localStorage.setItem('financeActiveTab', newVal);
    const url = new URL(window.location);
    url.searchParams.set('tab', newVal);
    window.history.replaceState({}, '', url);
});
watch(settingsSubTab, (newVal) => localStorage.setItem('financeSettingsSubTab', newVal));

const availableCurrencies = {
    'IDR': 'IDR (Rupiah Indonesia)',
    'USD': 'USD (Dolar Amerika)',
    'EUR': 'EUR (Euro)',
    'SGD': 'SGD (Dolar Singapura)',
    'MYR': 'MYR (Ringgit Malaysia)',
    'JPY': 'JPY (Yen Jepang)',
    'GBP': 'GBP (Pound Sterling)'
};

const setPinModalRef = ref(null);
let setPinModalInstance = null;
const pinForm = useForm({ pin: '', old_pin: '' });

const settingsForm = useForm({
    approval_threshold: props.financeSettings?.approval_threshold ?? 1000000,
    old_pin: ''
});

const displayThreshold = computed({
    get: () => new Intl.NumberFormat('id-ID').format(settingsForm.approval_threshold || 0),
    set: (val) => {
        const num = parseInt(String(val).replace(/\D/g, ''), 10);
        settingsForm.approval_threshold = isNaN(num) ? 0 : num;
    }
});

const isSecurityUnlocked = ref(false);
const unlockPin = ref('');
const isUnlocking = ref(false);

const unlockSecurity = async () => {
    isUnlocking.value = true;
    try {
        const response = await axios.post('/finance/verify-pin', { pin: unlockPin.value });
        if (response.data.success) {
            isSecurityUnlocked.value = true;
            settingsForm.old_pin = unlockPin.value; // Store the verified pin to bypass the prompt later
        } else {
            Swal.fire({ icon: 'error', title: window.__ ? window.__('Akses Ditolak') : 'Akses Ditolak', text: window.__ ? window.__('PIN Keuangan yang Anda masukkan salah.') : 'PIN Keuangan yang Anda masukkan salah.' });
            unlockPin.value = '';
        }
    } catch (error) {
        Swal.fire({ icon: 'error', title: window.__ ? window.__('Error') : 'Error', text: window.__ ? window.__('Terjadi kesalahan saat memverifikasi PIN.') : 'Terjadi kesalahan saat memverifikasi PIN.' });
    } finally {
        isUnlocking.value = false;
    }
};

const saveThresholdSettings = () => {

    settingsForm.post('/finance/settings', {
        preserveScroll: true,
        onSuccess: () => {
            Swal.fire({ icon: 'success', title: window.__ ? window.__('Berhasil') : 'Berhasil', text: window.__ ? window.__('Batas nominal approval berhasil disimpan.') : 'Batas nominal approval berhasil disimpan.' });
            settingsForm.old_pin = '';
        }
    });
};

const addCurrencyModalRef = ref(null);
let addCurrencyModalInstance = null;
const addCurrencyForm = useForm({
    code: '',
    name: '',
    type: 'asset',
    description: 'Auto-generated base account for currency',
    currency_code: ''
});

const openAddCurrencyModal = () => {
    addCurrencyForm.reset();
    if (!addCurrencyModalInstance) addCurrencyModalInstance = new bootstrap.Modal(addCurrencyModalRef.value);
    addCurrencyModalInstance.show();
};

const submitAddCurrencyForm = () => {
    addCurrencyForm.code = '1100-' + addCurrencyForm.currency_code;
    addCurrencyForm.name = 'Kas Utama (' + addCurrencyForm.currency_code + ')';
    addCurrencyForm.post('/finance/accounts', {
        preserveScroll: true,
        onSuccess: () => {
            addCurrencyModalInstance.hide();
            Swal.fire({ icon: 'success', title: window.__ ? window.__('Berhasil') : 'Berhasil', text: window.__ ? window.__('Mata Uang ') : 'Mata Uang ' + addCurrencyForm.currency_code + ' berhasil ditambahkan!' });
        }
    });
};

const openPinModal = () => {
    pinForm.reset();
    if (!setPinModalInstance) setPinModalInstance = new bootstrap.Modal(setPinModalRef.value);
    setPinModalInstance.show();
};

const submitPinForm = () => {
    pinForm.post('/finance/set-pin', {
        preserveScroll: true,
        onSuccess: () => {
            setPinModalInstance.hide();
            Swal.fire({ icon: 'success', title: window.__ ? window.__('Berhasil') : 'Berhasil', text: window.__ ? window.__('PIN Keuangan berhasil disimpan.') : 'PIN Keuangan berhasil disimpan.' });
        }
    });
};

const chartOptions = ref({
    chart: { type: 'bar', height: 350 },
    xaxis: { categories: [] },
    colors: ['#10b981', '#ef4444'],
    dataLabels: { enabled: false },
    stroke: { show: true, width: 2, colors: ['transparent'] }
});
const chartSeries = ref([]);
const balanceSheet = ref({ assets: [], liabilities: [], equities: [], total_assets: 0, total_liabilities_equities: 0 });
const cashFlow = ref({ in: 0, out: 0, net: 0 });
const analyticsTab = ref('labarugi');
const showLaporanGuide = ref(false);
const showDashboardGuide = ref(false);
const showSecurityGuide = ref(false);
const selectedCurrency = ref('IDR');

const currentTotalKas = computed(() => {
    return props.balancesByCurrency[selectedCurrency.value]?.totalKas || 0;
});
const currentTotalPendapatan = computed(() => {
    return props.balancesByCurrency[selectedCurrency.value]?.totalPendapatan || 0;
});
const currentTotalPengeluaran = computed(() => {
    return props.balancesByCurrency[selectedCurrency.value]?.totalPengeluaran || 0;
});

const recentJournals = computed(() => {
    return props.journals.slice(0, 5);
});

const pendingInvoices = computed(() => {
    return props.invoices.filter(i => i.status !== 'paid').slice(0, 5);
});

const assetAccounts = computed(() => {
    return props.accounts.filter(a => (a.type === 'asset' || a.is_bank === 1) && a.currency_code === selectedCurrency.value);
});


const formatDate = (dateString) => {
    if (!dateString) return '-';
    const d = new Date(dateString);
    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
};

const fetchAnalytics = async () => {
    try {
        const res = await axios.get(`/finance/analytics?currency=${selectedCurrency.value}`);
        chartOptions.value = {
            ...chartOptions.value,
            xaxis: { categories: res.data.months }
        };
        chartSeries.value = [
            { name: 'Pendapatan', data: res.data.revenue },
            { name: 'Pengeluaran', data: res.data.expense }
        ];
        if (res.data.balance_sheet) balanceSheet.value = res.data.balance_sheet;
        if (res.data.cash_flow) cashFlow.value = res.data.cash_flow;
    } catch (e) {
        console.error(e);
    }
};

const initTooltips = () => {
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
};

onMounted(() => {
    initTooltips();
    fetchAnalytics();
    
    if (props.isAutoSeeded) {
        let profileName = props.industryProfile.toUpperCase();
        if (props.industryProfile === 'fnb') profileName = 'F&B / Kuliner';
        if (props.industryProfile === 'school') profileName = 'Pendidikan / Sekolah';
        if (props.industryProfile === 'healthcare') profileName = 'Kesehatan / Klinik';
        
        Swal.fire({
            icon: 'success',
            title: window.__ ? window.__('Bagan Akun Otomatis Dibuat! 🎉') : 'Bagan Akun Otomatis Dibuat! 🎉',
            html: window.__ ? window.__(`Sistem telah menyiapkan Kategori Keuangan standar secara <b>otomatis</b> berdasarkan profil bisnis <b>${profileName}</b> Anda.<br><br>Anda dapat mengubah atau menambah laci uang ini di tab Kategori.`) : 'Sistem telah menyiapkan Kategori Keuangan berdasarkan Profil Industri Anda.',
            confirmButtonColor: '#10b981',
            confirmButtonText: window.__ ? window.__('Mengerti') : 'Mengerti'
        });
    }
});

watch(activeTab, (newTab) => {
    if (newTab === 'analytics') {
        fetchAnalytics();
    }
    nextTick(() => {
        initTooltips();
    });
});

watch(selectedCurrency, () => {
    if (activeTab.value === 'analytics') {
        fetchAnalytics();
    }
});

const formatCurrency = (value, currency = null) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: currency || selectedCurrency.value, minimumFractionDigits: 0 }).format(value || 0);
};

const dynamicFontSize = (amountString) => {
    const len = String(amountString).length;
    if (len > 18) return '1.1rem';
    if (len > 14) return '1.35rem';
    if (len > 11) return '1.55rem';
    return '1.75rem';
};

const aiInsightLoading = ref(false);
const aiInsightResult = ref('');

const generateAIInsight = async () => {
    aiInsightLoading.value = true;
    try {
        const payload = {
            totalKas: currentTotalKas.value,
            totalPendapatan: currentTotalPendapatan.value,
            totalPengeluaran: currentTotalPengeluaran.value,
            labaRugi: currentTotalPendapatan.value - currentTotalPengeluaran.value
        };
        const response = await axios.post('/finance/ai/insight', payload);
        if (response.data.success) {
            aiInsightResult.value = response.data.insight;
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: window.__ ? window.__('Insight AI Berhasil Diperoleh!') : 'Insight AI Berhasil Diperoleh!',
                showConfirmButton: false,
                timer: 3000
            });
        }
    } catch (error) {
        const msg = error.response?.data?.error || error.message || 'Gagal menghubungi server AI.';
        Swal.fire({ icon: 'error', title: window.__ ? window.__('Gagal') : 'Gagal', text: msg });
    } finally {
        aiInsightLoading.value = false;
    }
};
</script>

<style>
.transition-all { transition: all 0.3s ease; }
.no-scrollbar::-webkit-scrollbar {
    display: none;
}
.no-scrollbar {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>

<style scoped>
.custom-currency-item {
    transition: all 0.2s ease;
    color: #475569;
}
.custom-currency-item:hover {
    background-color: rgba(15, 118, 110, 0.08) !important;
    color: #0f766e !important;
}
.active-currency {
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

.sticky-tab-bar {
    position: -webkit-sticky !important;
    position: sticky !important;
    top: 75px;
    z-index: 999 !important;
}
@media (max-width: 767px) {
    .sticky-tab-bar {
        top: 60px !important;
    }
}
</style>
