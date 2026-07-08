<template>
  <Head title="Loyalty Program" />
  
  <layout-header></layout-header>
  <layout-sidebar></layout-sidebar>

  <div class="page-wrapper loyalty-page" style="background: #0f172a; min-height: 100vh;">
    <div class="pos-admin-container" style="min-height: calc(100vh - 60px);">
      
      <!-- Header -->
      <div class="admin-header d-flex flex-wrap align-items-center justify-content-between mb-4">
        <div class="header-left d-flex align-items-center gap-3">
            <div class="header-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                <i class="fas fa-gift"></i>
            </div>
            <div>
                <h1 class="header-title text-white mb-0">{{ __('Loyalty Program') }}</h1>
                <p class="header-sub text-muted mb-0">{{ __('Kelola program poin loyalitas, peringkat pelanggan, dan histori penukaran poin.') }}</p>
            </div>
        </div>
        
        <div class="d-flex align-items-center gap-2 mt-3 mt-md-0">
            <div v-if="form.is_active" class="badge rounded-pill bg-transparent border border-success text-success px-3 py-2">
              <i class="fas fa-check-circle me-1"></i> {{ __('Program Aktif') }}
            </div>
            <div v-else class="badge rounded-pill bg-transparent border border-danger text-danger px-3 py-2">
              <i class="fas fa-times-circle me-1"></i> {{ __('Program Nonaktif') }}
            </div>
        </div>
      </div>

      <!-- Tab Navigation -->
      <div class="d-flex mb-4 p-1 rounded-pill shadow-sm" style="width: max-content; border: 1px solid #334155; background: #1e293b !important;">
        <button @click="activeTab = 'dashboard'" class="btn tab-btn rounded-pill px-4 py-2 fw-bold  transition-all" :class="activeTab === 'dashboard' ? 'active-tab' : 'inactive-tab'">
          <i class="fas fa-crown me-2"></i> {{ __('Leaderboard') }}
        </button>
        <button @click="activeTab = 'history'" class="btn tab-btn rounded-pill px-4 py-2 fw-bold  transition-all" :class="activeTab === 'history' ? 'active-tab' : 'inactive-tab'">
          <i class="fas fa-history me-2"></i> {{ __('Histori Transaksi') }}
        </button>
        <button @click="activeTab = 'settings'" class="btn tab-btn rounded-pill px-4 py-2 fw-bold  transition-all" :class="activeTab === 'settings' ? 'active-tab' : 'inactive-tab'">
          <i class="fas fa-cog me-2"></i> {{ __('Pengaturan Program') }}
        </button>
      </div>

      <!-- TAB: DASHBOARD -->
      <div v-if="activeTab === 'dashboard'">
        <!-- Quick Stats -->
        <div class="row g-4 mb-4">
          <div class="col-md-4">
            <div class="card border-0 rounded-4 shadow-sm h-100 text-white premium-card bg-primary text-white overflow-hidden position-relative h-100 shadow">
              <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <p class="mb-1 text-white-50 fw-bold" style="color: #94a3b8 !important;">{{ __('Total Pelanggan') }}</p>
                    <h2 class="mb-0 fw-bolder text-white" style="color: white !important;">{{ totalCustomers }}</h2>
                  </div>
                  <div class="bg-transparent bg-opacity-25 rounded-circle p-3 d-flex justify-content-center align-items-center" style="width: 60px; height: 60px;">
                    <i class="fas fa-users fa-2x text-white"></i>
                  </div>
                </div>
              </div>
              <div class="position-absolute" style="right: -20px; bottom: -20px; opacity: 0.1;">
                <i class="fas fa-users" style="font-size: 100px;"></i>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 rounded-4 shadow-sm h-100 text-white premium-card text-white overflow-hidden position-relative h-100 shadow" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
              <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <p class="mb-1 text-white-50 fw-bold" style="color: #94a3b8 !important;">{{ __('Poin Tertinggi') }}</p>
                    <h2 class="mb-0 fw-bolder text-white" style="color: white !important;">{{ highestPoints }} {{ __('Pts') }}</h2>
                  </div>
                  <div class="bg-transparent bg-opacity-25 rounded-circle p-3 d-flex justify-content-center align-items-center" style="width: 60px; height: 60px;">
                    <i class="fas fa-star fa-2x text-white"></i>
                  </div>
                </div>
              </div>
              <div class="position-absolute" style="right: -20px; bottom: -20px; opacity: 0.1;">
                <i class="fas fa-star" style="font-size: 100px;"></i>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card border-0 rounded-4 shadow-sm h-100 text-white premium-card text-white overflow-hidden position-relative h-100 shadow" style="background: linear-gradient(135deg, #0ea5e9, #0284c7);">
              <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <p class="mb-1 text-white-50 fw-bold" style="color: #94a3b8 !important;">{{ __('Total Transaksi') }}</p>
                    <h2 class="mb-0 fw-bolder text-white" style="color: white !important;">{{ totalTransactions }}</h2>
                  </div>
                  <div class="bg-transparent bg-opacity-25 rounded-circle p-3 d-flex justify-content-center align-items-center" style="width: 60px; height: 60px;">
                    <i class="fas fa-receipt fa-2x text-white"></i>
                  </div>
                </div>
              </div>
              <div class="position-absolute" style="right: -20px; bottom: -20px; opacity: 0.1;">
                <i class="fas fa-receipt" style="font-size: 100px;"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <!-- Top Customers -->
            <div class="card border-0 rounded-4 shadow-sm h-100 text-white mb-4" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255,255,255,0.05) !important;">
              <div class="card-header bg-transparent pt-4 pb-3 px-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                <h5 class="fw-bold d-flex align-items-center text-white mb-0">
                  <div class="icon-box bg-transparent border border-warning text-warning me-3">
                    <i class="fas fa-crown"></i>
                  </div>
                  {{ __('Leaderboard Pelanggan') }}
                </h5>
              </div>
              <div class="card-body p-0 rounded-4">
                <div class="table-responsive">
                  <table class="table table-borderless table-sm align-middle mb-0 custom-table">
                    <thead class="small border-bottom" style="color: #94a3b8; border-color: rgba(255,255,255,0.1) !important;">
                      <tr>
                        <th class="ps-4 " style="width: 80px;">{{ __('Peringkat') }}</th>
                        <th class="">{{ __('Pelanggan (Nomor Telepon)') }}</th>
                        <th class=" text-center">
                          <span class="has-tooltip">
                            {{ __('Total Poin Terkumpul') }} <i class="fas fa-info-circle text-muted ms-1" style="font-size: 14px;"></i>
                            <span class="tooltip-content text-start text-white">{{ __('Total poin saat ini yang belum ditukarkan oleh pelanggan.') }}</span>
                          </span>
                        </th>
                        <th class=" text-end pe-4">
                          <span class="has-tooltip">
                            {{ __('Nilai Tukar Rupiah') }} <i class="fas fa-info-circle text-muted ms-1" style="font-size: 14px;"></i>
                            <span class="tooltip-content text-start text-white">{{ __('Estimasi nominal uang (diskon) dari total poin yang dimiliki pelanggan.') }}</span>
                          </span>
                        </th>
                        <th class="text-center" style="width: 150px;">{{ __('AI Action') }}</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-if="balances.length === 0">
                        <td colspan="4" class="text-center py-5">
                          <div class="empty-state">
                            <i class="fas fa-users-slash fa-4x text-muted mb-3 opacity-25"></i>
                            <h5 class="text-muted mb-0 fw-bold">{{ __('Belum ada data pelanggan') }}</h5>
                            <p class="text-muted">{{ __('Pelanggan yang mendapatkan poin akan muncul di sini.') }}</p>
                          </div>
                        </td>
                      </tr>
                      <tr v-for="(balance, index) in balances" :key="balance.id">
                        <td class="ps-4 fw-bold text-white">
                          <span v-if="index === 0" class="badge rounded-pill bg-warning text-white p-2 px-3 shadow-sm" style="font-size: 14px;"><i class="fas fa-trophy me-1"></i> #1</span>
                          <span v-else-if="index === 1" class="badge rounded-pill bg-secondary text-white p-2 px-3 shadow-sm" style="font-size: 14px;"><i class="fas fa-medal me-1"></i> #2</span>
                          <span v-else-if="index === 2" class="badge rounded-pill text-white p-2 px-3 shadow-sm" style="background-color: #cd7f32; font-size: 14px;"><i class="fas fa-medal me-1"></i> #3</span>
                          <span v-else class="text-muted ms-3" style="font-size: 16px;">#{{ index + 1 }}</span>
                        </td>
                        <td>
                          <div class="d-flex align-items-center py-1">
                            <div class="avatar-sm me-3" style="width: 48px; height: 48px;">
                              <span class="avatar-title rounded-circle bg-transparent border border-primary text-primary fw-bold" style="font-size: 18px;">
                                {{ balance.customer_phone.substring(0, 2) }}
                              </span>
                            </div>
                            <div>
                              <h6 class="mb-1 fw-bold text-white" style="font-size: 16px;">{{ balance.customer_phone }}</h6>
                              <span class="text-muted small"><i class="fas fa-mobile-alt me-1"></i> {{ __('Pelanggan Setia') }}</span>
                            </div>
                          </div>
                        </td>
                        <td class="text-center">
                          <span class="badge bg-transparent border border-primary text-primary px-4 py-2 rounded-pill fw-bold border border-primary-subtle shadow-sm" style="font-size: 14px;">
                            <i class="fas fa-star text-warning me-1"></i> {{ balance.total_points }} {{ __('Pts') }}
                          </span>
                        </td>
                        <td class="text-end pe-4 fw-bold text-success" style="font-size: 16px;">
                          {{ formatCurrency(balance.total_points * form.currency_per_point) }}
                        </td>
                        <td class="text-center">
                            <button @click="generateLoyaltyInsight(balance)" class="btn btn-outline-light btn-sm rounded-pill shadow-sm d-flex align-items-center gap-1 mx-auto" :disabled="isGeneratingInsight[balance.id]">
                                <span v-if="isGeneratingInsight[balance.id]" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                <i v-else class="fas fa-magic text-warning"></i>
                                <span class="small fw-bold">Insight</span>
                            </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Info Banner Dashboard -->
        <!-- <div class="alert border-0 rounded-4 d-flex align-items-center p-3 mt-4 mb-4 shadow-sm" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255,255,255,0.05) !important; color: #94a3b8;">
          <i class="fas fa-info-circle fa-2x me-3"></i>
          <div>
            <h6 class="fw-bold mb-1">{{ __('Panduan Peringkat Pelanggan') }}</h6>
            <p class="mb-0 small" style="line-height: 1.5;">{{ __('Halaman ini menampilkan peringkat pelanggan setia berdasarkan total poin yang mereka kumpulkan. Pelanggan otomatis masuk ke daftar ini setiap kali mereka mendapatkan poin dari transaksi di Kasir (POS).') }}</p>
          </div>
        </div> -->
      </div>
          
      <!-- TAB: HISTORY -->
      <div v-if="activeTab === 'history'">
        <div class="row">
          <div class="col-12">
            <!-- Recent Transactions -->
            <div class="card border-0 rounded-4 shadow-sm h-100 text-white min-vh-100 mb-4" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255,255,255,0.05) !important;">
              <div class="card-header bg-transparent pt-4 pb-3 px-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                <h5 class="fw-bold d-flex align-items-center text-white mb-0">
                  <div class="icon-box bg-transparent border border-info text-info me-3">
                    <i class="fas fa-history"></i>
                  </div>
                  {{ __('Histori Transaksi Poin Lengkap') }}
                </h5>
              </div>
              <div class="card-body p-0 rounded-4">
                <div class="table-responsive">
                  <table class="table table-borderless table-sm align-middle mb-0 custom-table">
                    <thead class="small border-bottom" style="color: #94a3b8; border-color: rgba(255,255,255,0.1) !important;">
                      <tr>
                        <th class="ps-4 " style="width: 200px;">{{ __('Waktu Transaksi') }}</th>
                        <th class="">{{ __('Pelanggan') }}</th>
                        <th class=" text-center">
                          <span class="has-tooltip">
                            {{ __('Aktivitas Poin') }} <i class="fas fa-info-circle text-muted ms-1" style="font-size: 14px;"></i>
                            <span class="tooltip-content text-start text-white">{{ __('(+) Pelanggan mendapat poin baru dari transaksi belanja. (-) Pelanggan menukarkan poin untuk diskon di Kasir.') }}</span>
                          </span>
                        </th>
                        <th class=" pe-4">{{ __('Deskripsi / Detail') }}</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-if="transactions.length === 0">
                        <td colspan="4" class="text-center py-5">
                          <div class="empty-state">
                            <i class="fas fa-receipt fa-4x text-muted mb-3 opacity-25"></i>
                            <h5 class="text-muted mb-0 fw-bold">{{ __('Belum ada transaksi') }}</h5>
                            <p class="text-muted">{{ __('Setiap poin yang didapatkan atau ditukar akan dicatat di sini.') }}</p>
                          </div>
                        </td>
                      </tr>
                      <tr v-for="t in transactions" :key="t.id">
                        <td class="ps-4">
                          <span class="d-block text-white fw-bold">{{ new Date(t.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) }}</span>
                          <span class="text-muted small"><i class="far fa-clock me-1"></i> {{ new Date(t.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) }}</span>
                        </td>
                        <td>
                          <div class="d-flex align-items-center py-1">
                            <div class="avatar-sm me-3" style="width: 40px; height: 40px;">
                              <span class="avatar-title rounded-circle bg-transparent text-white text-white fw-bold">
                                <i class="fas fa-user"></i>
                              </span>
                            </div>
                            <div>
                              <h6 class="mb-0 fw-bold text-white">{{ t.customer_phone }}</h6>
                            </div>
                          </div>
                        </td>
                        <td class="text-center">
                          <span v-if="t.points_earned > 0" class="badge bg-transparent border border-success text-success px-3 py-2 rounded-pill fw-bold shadow-sm" style="font-size: 13px;">
                            <i class="fas fa-arrow-up me-1"></i> +{{ t.points_earned }} {{ __('Poin') }}
                          </span>
                          <span v-if="t.points_redeemed > 0" class="badge bg-transparent border border-danger text-danger px-3 py-2 rounded-pill fw-bold shadow-sm" style="font-size: 13px;">
                            <i class="fas fa-arrow-down me-1"></i> -{{ t.points_redeemed }} {{ __('Poin') }}
                          </span>
                        </td>
                        <td class="pe-4">
                          <p class="mb-1 text-white">{{ t.description }}</p>
                          <div v-if="t.cart_total" class="d-inline-block px-2 py-1 bg-transparent text-white rounded text-white small fw-bold mt-1 border">
                            <i class="fas fa-shopping-cart me-1"></i> {{ __('Total Belanja:') }} {{ formatCurrency(t.cart_total) }}
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Info Banner History -->
        <div class="alert border-0 rounded-4 d-flex align-items-center p-3 mt-4 mb-4 shadow-sm" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255,255,255,0.05) !important; color: #94a3b8;">
          <i class="fas fa-history fa-2x me-3"></i>
          <div>
            <h6 class="fw-bold mb-1">{{ __('Cara Membaca Histori Transaksi') }}</h6>
            <p class="mb-0 small" style="line-height: 1.5;">{{ __('Semua riwayat perolehan dan penukaran poin tercatat di sini. Anda dapat melacak poin masuk (warna hijau) yang didapat dari berbelanja, dan poin keluar (warna merah) saat ditukarkan menjadi diskon.') }}</p>
          </div>
        </div>
      </div>
      
      <!-- TAB: PENGATURAN -->
      <div v-if="activeTab === 'settings'">
        <div class="row">
          <!-- Form Card -->
          <div class="col-lg-12">
            <div class="card border-0 rounded-4 shadow-sm h-100 text-white mb-4" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255,255,255,0.05) !important;">
              <div class="card-header bg-transparent pt-4 pb-3 px-4 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                <h5 class="fw-bold d-flex align-items-center text-white mb-3">
                  <div class="icon-box bg-transparent border border-primary text-primary me-3">
                    <i class="fas fa-cog"></i>
                  </div>
                  {{ __('Pengaturan Poin Loyalti') }}
                </h5>
              </div>
              <div class="card-body p-4 p-md-5">
                <form @submit.prevent="saveSettings">
                  
                  <div class="row mb-4">
                    <div class="col-md-6 mb-4 mb-md-0">
                      <div class="setting-group h-100 p-4 rounded-4 text-white border-0 shadow-sm position-relative overflow-hidden">
                        <div class="position-absolute" style="right: -10px; top: -10px; opacity: 0.05;">
                          <i class="fas fa-coins" style="font-size: 80px;"></i>
                        </div>
                        <label class="form-label fw-bold text-white mb-3">
                          <span class="has-tooltip">
                            <i class="fas fa-coins text-warning me-2"></i> {{ __('Rasio Perolehan Poin') }} <i class="fas fa-info-circle text-muted ms-1" style="font-size: 14px;"></i>
                            <span class="tooltip-content text-start fw-normal text-white">{{ __('Syarat minimal belanja (Rp) agar pelanggan mendapat 1 Poin. Misal: Belanja 10.000 = 1 Poin.') }}</span>
                          </span>
                        </label>
                        <div class="d-flex align-items-center gap-2 mb-2">
                          <div class="input-group shadow-sm">
                            <span class="input-group-text bg-transparent border-end-0 text-muted">Rp</span>
                            <input type="number" class="form-control bg-transparent text-white border-secondary border-start-0 fw-bold" v-model="form.points_per_currency" required min="1" placeholder="10000">
                          </div>
                          <span class="fw-bold text-muted">=</span>
                          <div class="input-group shadow-sm" style="width: 130px;">
                            <input type="number" class="form-control bg-transparent text-white border-secondary fw-bold" v-model="form.points_earned" required min="1" placeholder="1">
                            <span class="input-group-text bg-transparent text-muted">{{ __('Poin') }}</span>
                          </div>
                        </div>
                        <small class="text-muted d-block mt-2" style="font-size: 12px;"><i class="fas fa-info-circle me-1"></i>{{ __('Misal: Belanja Rp 10.000 = 1 Poin') }}</small>
                      </div>
                    </div>

                    <div class="col-md-6">
                      <div class="setting-group h-100 p-4 rounded-4 text-white border-0 shadow-sm position-relative overflow-hidden">
                        <div class="position-absolute" style="right: -10px; top: -10px; opacity: 0.05;">
                          <i class="fas fa-gift" style="font-size: 80px;"></i>
                        </div>
                        <label class="form-label fw-bold text-white mb-3">
                          <span class="has-tooltip">
                            <i class="fas fa-gift text-danger me-2"></i> {{ __('Nilai Tukar Poin') }} <i class="fas fa-info-circle text-muted ms-1" style="font-size: 14px;"></i>
                            <span class="tooltip-content text-start fw-normal text-white">{{ __('Nilai uang (Rupiah) dari 1 Poin. Misal: 1 Poin bernilai Rp 100, jadi saat menukar 10 poin mereka mendapat diskon Rp 1.000.') }}</span>
                          </span>
                        </label>
                        <div class="d-flex align-items-center gap-2 mb-2">
                          <div class="input-group shadow-sm" style="width: 130px;">
                            <span class="input-group-text bg-transparent text-muted border-end-0">1</span>
                            <span class="input-group-text bg-transparent text-muted">{{ __('Poin') }}</span>
                          </div>
                          <span class="fw-bold text-muted">=</span>
                          <div class="input-group shadow-sm">
                            <span class="input-group-text bg-transparent border-end-0 text-muted">Rp</span>
                            <input type="number" class="form-control bg-transparent text-white border-secondary border-start-0 fw-bold" v-model="form.currency_per_point" required min="1" placeholder="100">
                          </div>
                        </div>
                        <small class="text-muted d-block mt-2" style="font-size: 12px;"><i class="fas fa-info-circle me-1"></i>{{ __('Misal: 1 Poin = Diskon Rp 100') }}</small>
                      </div>
                    </div>
                  </div>

                  <div class="setting-group mb-4 p-4 rounded-4 d-flex justify-content-between align-items-center text-white">
                    <div>
                      <h6 class="mb-1 fw-bold text-white d-flex align-items-center">
                        <span class="has-tooltip">
                          <i class="fas fa-power-off me-2" :class="form.is_active ? 'text-success' : 'text-muted'"></i> {{ __('Status Program') }} <i class="fas fa-info-circle text-muted ms-1" style="font-size: 14px;"></i>
                          <span class="tooltip-content text-start fw-normal text-white" style="bottom: 150%;">{{ __('Jika dimatikan, pelanggan tidak akan mendapatkan poin, dan fitur poin akan hilang dari halaman Kasir.') }}</span>
                        </span>
                      </h6>
                      <small class="text-muted" style="font-size: 13px;">{{ __('Aktifkan untuk mulai membagikan poin ke pelanggan di kasir.') }}</small>
                    </div>
                    <div class="form-check form-switch form-switch-lg mb-0" dir="ltr">
                      <input type="checkbox" class="form-check-input" id="isActiveSwitch" v-model="form.is_active" style="cursor: pointer;">
                    </div>
                  </div>

                  <hr class="my-4 text-muted opacity-25">

                  <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary btn-lg px-5 fw-bold rounded-pill shadow-sm btn-save" :disabled="form.processing">
                      <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                      <i v-else class="fas fa-save me-2"></i>
                      {{ form.processing ? __('Menyimpan...') : __('Simpan Konfigurasi') }}
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        <!-- Info Banner Settings -->
        <div class="alert border-0 rounded-4 d-flex align-items-center p-3 mt-4 mb-4 shadow-sm" style="background: rgba(30, 41, 59, 0.7); border: 1px solid rgba(255,255,255,0.05) !important; color: #94a3b8;">
          <i class="fas fa-lightbulb fa-2x me-3 text-warning"></i>
          <div>
            <h6 class="fw-bold mb-1">{{ __('Konfigurasi Program & Tips Marketing') }}</h6>
            <p class="mb-0 small" style="line-height: 1.5;">{{ __('Atur nilai tukar poin dan rasio perolehan poin pelanggan Anda. Pastikan nilai tukar sudah sesuai dengan budget marketing toko Anda. Rasio yang mudah dihitung (seperti 1 Poin = Rp 100) akan membuat pelanggan lebih antusias dalam mengumpulkan poin di toko Anda.') }}</p>
          </div>
        </div>
      </div>

      <!-- Edukasi & Panduan Banner -->
      <div class="mt-4 mb-4 p-4 rounded-4 shadow-sm" style="background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.9)); border: 1px solid rgba(250, 204, 21, 0.3);">
          <div class="d-flex align-items-start justify-content-between gap-3">
              <div class="d-flex align-items-start gap-3">
                  <div class="flex-shrink-0 shadow-sm"
                      style="width: 40px; height: 40px; border-radius: 12px; background: rgba(250, 204, 21, 0.15); border: 1px solid rgba(250, 204, 21, 0.3); display: flex; align-items: center; justify-content: center; color: #facc15;">
                      <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M12 11a4 4 0 100-8 4 4 0 000 8zm-6 2a4 4 0 100-8 4 4 0 000 8zm12 0a4 4 0 100-8 4 4 0 000 8zm-6 2c-3.31 0-10 1.66-10 5v2h20v-2c0-3.34-6.69-5-10-5zm-8-3c-.26 0-.52.01-.78.04 1.34 1.25 2.78 3.01 2.78 4.96v3h-4v-3c0-3.34 3.69-5 7-5z" />
                          <path d="M22 17c0-1.95-1.44-3.71-2.78-4.96.26-.03.52-.04.78-.04 3.31 0 7 1.66 7 5v3h-4v-3z" />
                      </svg>
                  </div>
                  <div>
                      <div style="background: rgba(250, 204, 21, 0.2); color: #facc15; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 6px; display: inline-block; margin-bottom: 8px; letter-spacing: 0.5px;">
                          EDUKASI & PANDUAN
                      </div>
                      <h2 style="color: #facc15; font-size: 18px; font-weight: 700; margin-bottom: 8px;">
                          Loyalty Program
                      </h2>
                  </div>
              </div>
              <div class="flex-shrink-0">
                  <button type="button" @click="showGuide = !showGuide" class="btn fw-bold d-flex align-items-center justify-content-center p-0"
                      style="background: transparent; color: #facc15; border: none; box-shadow: none;">
                      <svg :style="{ transform: showGuide ? 'rotate(180deg)' : 'rotate(0)' }" style="transition: transform 0.3s;" width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                      </svg>
                  </button>
              </div>
          </div>

          <!-- Expanded Content -->
          <div v-show="showGuide" class="mt-4 pt-4" style="border-top: 1px solid rgba(255,255,255,0.1); color: #e2e8f0; font-size: 14px; line-height: 1.6;">
              <p>Halaman Loyalty Program ini adalah fitur khusus untuk <span class="text-warning fw-bold">merawat dan menghargai pelanggan setia</span> Anda. Ibarat <span class="badge bg-success-light text-success px-2 py-0">"Buku Tabungan"</span> bagi pelanggan, di mana setiap mereka berbelanja, mereka akan mendapat <span class="text-info fw-bold">poin</span> yang nantinya bisa ditukar menjadi <span class="text-danger fw-bold">diskon</span>.</p>
              <p>Halaman ini dibagi menjadi 3 bagian utama (Tab) yang bisa Anda klik di bagian atas. Berikut adalah penjelasan lengkap dan detail dari setiap bagiannya:</p>
              
              <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-crown me-2"></i>1. Tab "Leaderboard" (Papan Peringkat Pelanggan)</h5>
              <p>Ini adalah halaman utama saat Anda membuka Loyalty Program. Di sini Anda bisa melihat pelanggan mana saja yang <span class="text-warning fw-bold">paling rajin</span> mengumpulkan poin.</p>
              <ul class="mb-4 ps-3" style="list-style-type: none;">
                  <li class="mb-2"><i class="fas fa-chart-bar text-secondary me-2"></i><strong class="text-white">3 Kotak Angka Utama:</strong>
                      <ul class="ps-4 mt-2 mb-2" style="list-style-type: circle;">
                          <li class="mb-1"><strong class="text-purple">Total Pelanggan:</strong> Jumlah pelanggan yang sudah terdaftar dan pernah mendapatkan poin.</li>
                          <li class="mb-1"><strong class="text-warning">Poin Tertinggi:</strong> Rekor jumlah poin terbanyak yang saat ini dimiliki oleh seorang pelanggan.</li>
                          <li><strong class="text-info">Total Transaksi:</strong> Total keseluruhan jumlah transaksi yang melibatkan poin (baik penambahan maupun penukaran).</li>
                      </ul>
                  </li>
                  <li class="mb-2"><i class="fas fa-list-ol text-secondary me-2"></i><strong class="text-white">Tabel Leaderboard Pelanggan:</strong> Daftar peringkat pelanggan Anda dari yang poinnya paling banyak hingga paling sedikit. Anda bisa melihat <span class="text-info">Nomor HP pelanggan</span>, <span class="text-warning">Total Poin</span> mereka saat ini, dan estimasi <span class="text-success fw-bold">Nilai Tukar Rupiah</span> (berapa nilai diskon yang bisa mereka dapat jika menukarkan semua poinnya).</li>
                  <li class="mb-2"><i class="fas fa-robot text-secondary me-2"></i><strong class="text-white">Tombol "AI Action (Insight)":</strong> Tombol pintar ini sangat canggih. Jika Anda mengkliknya, AI akan membuatkan <span class="text-purple fw-bold">draft pesan WhatsApp</span> yang menarik (dengan pilihan gaya bahasa sopan, santai, atau jualan) untuk dikirimkan ke pelanggan tersebut. Sangat cocok digunakan untuk mengingatkan pelanggan agar segera menukarkan poinnya sebelum hangus.</li>
              </ul>

              <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-history me-2"></i>2. Tab "Histori Transaksi" (Riwayat Keluar Masuk Poin)</h5>
              <p>Halaman ini ibarat buku mutasi rekening. Anda bisa melacak secara detail aliran poin dari setiap pelanggan.</p>
              <ul class="mb-4 ps-3" style="list-style-type: none;">
                  <li class="mb-2"><i class="far fa-clock text-secondary me-2"></i><strong class="text-white">Waktu Transaksi:</strong> Kapan transaksi itu terjadi (Tanggal dan Jam).</li>
                  <li class="mb-2"><i class="fas fa-user text-secondary me-2"></i><strong class="text-white">Pelanggan:</strong> Nomor HP pelanggan yang bersangkutan.</li>
                  <li class="mb-2"><i class="fas fa-exchange-alt text-secondary me-2"></i><strong class="text-white">Aktivitas Poin:</strong> Menunjukkan perubahan poin. Jika warnanya <span class="badge bg-success-light text-success fw-bold">Hijau (+)</span> berarti pelanggan berbelanja dan mendapat poin. Jika warnanya <span class="badge bg-danger-light text-danger fw-bold">Merah (-)</span> berarti pelanggan baru saja menukarkan poinnya menjadi diskon.</li>
                  <li class="mb-2"><i class="fas fa-align-left text-secondary me-2"></i><strong class="text-white">Deskripsi/Detail:</strong> Penjelasan singkat tentang transaksi tersebut (misalnya "Penukaran 50 Poin pada pesanan #12345").</li>
              </ul>

              <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-cog me-2"></i>3. Tab "Pengaturan Program" (Aturan Main)</h5>
              <p>Di halaman ini Anda sebagai pemilik bisnis mengatur <span class="text-warning">"Aturan Main"</span> dari program poin ini. Anda memegang kendali penuh di sini:</p>
              <ul class="mb-4 ps-3" style="list-style-type: none;">
                  <li class="mb-2"><i class="fas fa-coins text-secondary me-2"></i><strong class="text-white">Rasio Perolehan Poin:</strong> Menentukan berapa Rupiah uang yang harus dihabiskan pelanggan untuk mendapatkan 1 Poin. (Contoh: Setiap belanja <span class="text-info fw-bold">Rp 10.000 = 1 Poin</span>).</li>
                  <li class="mb-2"><i class="fas fa-gift text-secondary me-2"></i><strong class="text-white">Nilai Tukar Poin:</strong> Menentukan seberapa berharga 1 Poin saat ditukarkan menjadi diskon uang. (Contoh: 1 Poin bernilai <span class="text-success fw-bold">Rp 100</span>, sehingga jika pelanggan punya 50 Poin, mereka bisa dapat diskon Rp 5.000).</li>
                  <li class="mb-2"><i class="fas fa-power-off text-success me-2"></i><strong class="text-white">Status Program (Tombol Nyala/Mati):</strong> Jika Anda sedang tidak ingin mengadakan program loyalitas, Anda cukup mematikan tombol ini. <span class="text-danger fw-bold">Pelanggan tidak akan bisa mendapat atau menukar poin lagi di kasir.</span></li>
              </ul>

              <div class="mt-4 p-4 rounded-4 shadow-sm" style="background: rgba(250, 204, 21, 0.1); border-left: 4px solid #facc15;">
                  <h6 class="fw-bold text-warning mb-2"><i class="fas fa-lightbulb me-2"></i>Saran Penggunaan</h6>
                  <p class="mb-0" style="color: #cbd5e1;">Fitur ini sangat ampuh untuk membuat pelanggan yang sudah pernah datang agar <span class="text-success fw-bold">mau kembali lagi</span> (Retensi Pelanggan), karena mereka tahu ada poin yang bisa dikumpulkan dan ditukar.</p>
              </div>
          </div>
      </div>

    </div>
  </div>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { ref, computed } from 'vue';
import axios from 'axios';

const activeTab = ref('dashboard');
const isGeneratingInsight = ref({});
const showGuide = ref(false);

const props = defineProps({
  settings: Object,
  balances: Array,
  transactions: Array,
});

const totalCustomers = computed(() => props.balances.length);
const totalTransactions = computed(() => props.transactions.length);
const highestPoints = computed(() => props.balances.length > 0 ? Math.max(...props.balances.map(b => b.total_points)) : 0);

const form = useForm({
  points_per_currency: props.settings.points_per_currency,
  points_earned: props.settings.points_earned,
  currency_per_point: props.settings.currency_per_point,
  is_active: props.settings.is_active == 1,
});

const saveSettings = () => {
  form.post('/loyalty/settings', {
    preserveScroll: true,
    onSuccess: () => {
      Swal.fire({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, icon: 'success', title: window.__ ? window.__('Pengaturan berhasil disimpan!') : 'Pengaturan berhasil disimpan!' });
    },
    onError: (errors) => {
      let errorMsg = Object.values(errors).join(', ');
      Swal.fire({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, icon: 'error', title: (window.__ ? window.__('Gagal menyimpan: ') : 'Gagal menyimpan: ') + errorMsg });
    }
  });
};

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0
  }).format(amount);
};

const generateLoyaltyInsight = async (balance) => {
    isGeneratingInsight.value[balance.id] = true;
    try {
        const response = await axios.post('/pos/ai/loyalty-insight', {
            customer: balance
        });
        
        if (response.data.success && response.data.message) {
            const msgs = response.data.message;
            window.__currentAiMsgs = msgs;
            
            Swal.fire({
                title: 'Saran Pesan ke Pelanggan',
                background: '#1e293b',
                color: '#f8fafc',
                html: `
                    <div class="text-start mb-3">
                        <label class="form-label small text-muted mb-1">Gaya Bahasa:</label>
                        <select id="aiToneSelect" class="form-select form-select-sm mb-3" style="background-color: #0f172a; color: #f8fafc; border-color: #334155; cursor: pointer;" onchange="document.getElementById('aiMessage').value = window.__currentAiMsgs[this.value];">
                            <option value="kasual">😊 Kasual & Santai</option>
                            <option value="sopan">👔 Sopan & Profesional</option>
                            <option value="fomo">🔥 Hard-Selling (Promo)</option>
                        </select>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-transparent border border-secondary text-secondary">Draft Pesan WhatsApp</span>
                            <button type="button" class="btn btn-sm btn-link text-info p-0 text-decoration-none" onclick="navigator.clipboard.writeText(document.getElementById('aiMessage').value); this.innerHTML = '<i class=\\'fas fa-check\\'></i> Tersalin!'; setTimeout(() => this.innerHTML = '<i class=\\'fas fa-copy\\'></i> Salin Teks', 2000);">
                                <i class="fas fa-copy"></i> Salin Teks
                            </button>
                        </div>
                        <textarea id="aiMessage" class="form-control" rows="6" style="resize: none; background-color: #0f172a; color: #f8fafc; border-color: #334155;"></textarea>
                    </div>
                `,
                didOpen: () => {
                    document.getElementById('aiMessage').value = msgs.kasual || msgs.kasual_santai || Object.values(msgs)[0];
                },
                showCancelButton: true,
                confirmButtonText: '<i class="fab fa-whatsapp me-1"></i> Kirim WhatsApp',
                cancelButtonText: 'Tutup',
                confirmButtonColor: '#25D366',
                cancelButtonColor: '#475569',
                customClass: {
                    popup: 'rounded-4 shadow-lg border border-secondary'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const msg = document.getElementById('aiMessage').value;
                    const phone = balance.customer_phone.replace(/^0/, '62');
                    window.open(`https://wa.me/${phone}?text=${encodeURIComponent(msg)}`, '_blank');
                }
                delete window.__currentAiMsgs;
            });
        }
    } catch (error) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: error.response?.data?.error || 'Gagal menghasilkan insight AI.',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
    } finally {
        isGeneratingInsight.value[balance.id] = false;
    }
};
</script>

<style scoped>
.pos-admin-container {
    padding: 20px;
    max-width: 1400px;
    margin: 0 auto;
}
.admin-header {
    background: transparent;
    padding: 10px 0;
}
.header-icon {
    width: 48px;
    height: 48px;
    color: white;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    box-shadow: 0 10px 15px -3px rgba(0,0,0, 0.3);
}
.header-title {
    font-size: 1.5rem;
    font-weight: 700;
}
.header-sub {
    font-size: 0.875rem;
}
.has-tooltip {
  position: relative;
  cursor: help;
  display: inline-flex;
  align-items: center;
}
.has-tooltip .tooltip-content {
  visibility: hidden;
  opacity: 0;
  width: max-content;
  max-width: 250px;
  background-color: #1e293b;
  color: #ffffff;
  text-align: left;
  border-radius: 8px;
  padding: 10px 14px;
  position: absolute;
  z-index: 1000;
  bottom: 125%;
  left: 50%;
  transform: translateX(-50%) translateY(10px);
  transition: all 0.3s ease;
  font-size: 12px;
  font-weight: normal !important;
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
  line-height: 1.5;
  white-space: normal;
  letter-spacing: normal;
}
.has-tooltip .tooltip-content::after {
  content: "";
  position: absolute;
  top: 100%;
  left: 50%;
  margin-left: -6px;
  border-width: 6px;
  border-style: solid;
  border-color: #1e293b transparent transparent transparent;
}
.has-tooltip:hover .tooltip-content {
  visibility: visible;
  opacity: 1;
  transform: translateX(-50%) translateY(0);
}

/* Custom Premium Styling */
.tab-btn {
  transition: all 0.3s ease;
}
.active-tab {
  background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%) !important;
  color: #ffffff !important;
  box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3) !important;
}
.active-tab:hover {
  background: linear-gradient(135deg, #4338ca 0%, #4f46e5 100%) !important;
  color: #ffffff !important;
  box-shadow: 0 6px 12px rgba(79, 70, 229, 0.4) !important;
}
.inactive-tab {
  background-color: transparent !important;
  color: #94a3b8 !important;
}
.inactive-tab:hover {
  background-color: rgba(255,255,255,0.05) !important;
  color: #ffffff !important;
}
/* Card hover effects */
.card {
  transition: all 0.3s ease;
}
.card:hover {
  box-shadow: 0 15px 35px rgba(0,0,0,0.3);
  transform: translateY(-2px);
}
.icon-box {
  width: 42px;
  height: 42px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
}
.setting-group {
  transition: all 0.2s ease;
  background: rgba(30, 41, 59, 0.9);
  border: 1px solid rgba(255,255,255,0.05) !important;
}
.setting-group:hover {
  border-color: rgba(255,255,255,0.2) !important;
  background-color: rgba(30, 41, 59, 1) !important;
}
.btn-save {
  background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
  border: none;
  transition: all 0.3s ease;
}
.btn-save:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3) !important;
}
.form-switch-lg .form-check-input {
  height: 1.5rem;
  width: 2.75rem;
  border-radius: 2rem;
}
.custom-table th {
  font-weight: 600;
  text-transform: uppercase;
  font-size: 11px;
  letter-spacing: 0.5px;
  color: #94a3b8;
  background: transparent !important;
  border: none !important;
}
.custom-table td {
  background: transparent !important;
  border: none !important;
  color: #cbd5e1;
}

/* Force Bootstrap overrides for dark theme */
.table {
  --bs-table-bg: transparent !important;
  --bs-table-borderless-bg: rgba(255,255,255,0.03) !important;
  --bs-table-striped-bg: transparent !important;
  color: #cbd5e1 !important;
}
.card {
  --bs-card-bg: transparent !important;
}
.input-group-text {
  background: rgba(255,255,255,0.05) !important;
  border-color: rgba(255,255,255,0.1) !important;
  color: #94a3b8 !important;
}
.form-control {
  background: rgba(255,255,255,0.05) !important;
  border-color: rgba(255,255,255,0.1) !important;
  color: #ffffff !important;
}
.form-control:focus {
  background: rgba(255,255,255,0.08) !important;
  border-color: rgba(99, 102, 241, 0.5) !important;
  box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.15) !important;
  color: #ffffff !important;
}

/* Scrollbar dark */
.table-responsive::-webkit-scrollbar {
  height: 6px;
}
.table-responsive::-webkit-scrollbar-track {
  background: rgba(255,255,255,0.05);
  border-radius: 4px;
}
.table-responsive::-webkit-scrollbar-thumb {
  background: rgba(255,255,255,0.15);
  border-radius: 4px;
}

.avatar-sm {
  width: 40px;
  height: 40px;
}
.avatar-title {
  width: 100%;
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}
.empty-state {
  opacity: 0.7;
}
</style>

<!-- UNSCOPED global override to beat style.css .card { background: #fff } -->
<style>
.loyalty-page .card {
  background: rgba(30, 41, 59, 0.7) !important;
  border: 1px solid rgba(255,255,255,0.05) !important;
  box-shadow: 0 10px 30px rgba(0,0,0,0.2) !important;
  color: #cbd5e1 !important;
  display: block !important;
}
.loyalty-page .card .card-header {
  background-color: transparent !important;
  background: transparent !important;
  border-color: rgba(255,255,255,0.1) !important;
}
.loyalty-page .card .card-body {
  background: transparent !important;
}
.loyalty-page .table {
  --bs-table-bg: transparent;
  --bs-table-striped-bg: transparent;
  color: #cbd5e1 !important;
  background: transparent !important;
}
.loyalty-page .table-responsive {
  overflow: visible !important;
}
.loyalty-page .table thead {
  background: transparent !important;
  border-radius: 0 !important;
}
.loyalty-page .table th {
  background: transparent !important;
  border: none !important;
  border-bottom: 1px solid rgba(255,255,255,0.1) !important;
  color: #94a3b8 !important;
}
.loyalty-page .table td {
  background: transparent !important;
  border: none !important;
  color: #cbd5e1 !important;
}
.loyalty-page .input-group-text {
  background: rgba(255,255,255,0.05) !important;
  border-color: rgba(255,255,255,0.1) !important;
  color: #94a3b8 !important;
}
.loyalty-page .form-control {
  background: rgba(255,255,255,0.05) !important;
  border-color: rgba(255,255,255,0.1) !important;
  color: #ffffff !important;
}
.loyalty-page .form-control:focus {
  background: rgba(255,255,255,0.08) !important;
  border-color: rgba(99, 102, 241, 0.5) !important;
  box-shadow: 0 0 0 0.2rem rgba(99, 102, 241, 0.15) !important;
}
.loyalty-page .alert {
  background: rgba(30, 41, 59, 0.7) !important;
  border: 1px solid rgba(255,255,255,0.05) !important;
  color: #94a3b8 !important;
}
.loyalty-page .setting-group {
  background: rgba(30, 41, 59, 0.9) !important;
  border: 1px solid rgba(255,255,255,0.05) !important;
}
.loyalty-page .setting-group:hover {
  border-color: rgba(255,255,255,0.2) !important;
  background-color: rgba(30, 41, 59, 1) !important;
}
</style>
