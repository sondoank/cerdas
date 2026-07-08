<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PortalLayout from '@/Layouts/PortalLayout.vue';
import VueFeather from 'vue-feather';

const props = defineProps({
  stats: Object,
  user: Object
});
</script>

<template>
  <Head title="Client Portal - Dashboard" />

  <PortalLayout>
    <div class="container-fluid py-4 px-0">
        <div class="px-4 mb-4 d-flex justify-content-between align-items-end flex-wrap gap-3">
            <div>
                <h4 class="fw-bold text-dark mb-1">{{ __('Gateway & Notification Analytics') }}</h4>
                <p class="text-muted x-small mb-0">{{ __('Monitoring performa API Gateway dan infrastruktur notifikasi secara real-time.') }}</p>
            </div>
            <div class="d-flex align-items-center bg-white px-3 py-2 rounded-pill shadow-sm border border-success-subtle">
                <div class="status-pulse-green me-2"></div>
                <span class="xxxx-small fw-bold text-success text-uppercase tracking-wider">{{ __('Gateway Status: Operational') }}</span>
            </div>
        </div>

        <div class="px-4">
            <!-- Ultra-Compact Stats Cards -->
            <div class="row g-3 mb-4">
          <!-- Total Blast -->
          <div class="col-md-6 col-lg-3">
              <div class="card border-0 shadow-sm rounded-4 p-2 h-100 transition-all hover-translate-y bg-gradient-indigo text-white">
                  <div class="card-body d-flex align-items-center p-3">
                      <div class="icon-stat-wrap bg-white bg-opacity-20 me-3 shadow-sm d-flex align-items-center justify-content-center">
                          <vue-feather type="send" size="18" class="text-white"></vue-feather>
                      </div>
                      <div>
                          <p class="text-white-50 xxx-small mb-1 fw-bold text-uppercase tracking-widest d-flex align-items-center custom-tooltip" :data-tooltip="__('Akumulasi seluruh pesan yang pernah Anda kirim.')">
                              {{ __('Total Blast') }}
                          </p>
                          <h4 class="fw-extrabold mb-0 mt-0 text-white">{{ stats.total_blast?.toLocaleString() }}</h4>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Success Rate -->
          <div class="col-xl-3 col-md-6">
              <div class="card border-0 shadow-sm rounded-4 h-100 bg-gradient-emerald text-white transition-all hover-translate-y">
                  <div class="card-body p-3 d-flex align-items-center">
                      <div class="icon-stat me-3 bg-white bg-opacity-20 shadow-sm d-flex align-items-center justify-content-center">
                          <vue-feather type="trending-up" size="20" class="text-white"></vue-feather>
                      </div>
                      <div>
                          <p class="text-white-50 xxx-small mb-1 fw-bold text-uppercase tracking-widest d-flex align-items-center custom-tooltip" :data-tooltip="__('Persentase keberhasilan pengiriman pesan.')">
                              {{ __('Success Rate') }}
                          </p>
                          <h4 class="fw-extrabold mb-0 mt-0 text-white">{{ stats.success_rate }}%</h4>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Sent Today -->
          <div class="col-xl-3 col-md-6">
              <div class="card border-0 shadow-sm rounded-4 h-100 bg-gradient-blue text-white transition-all hover-translate-y">
                  <div class="card-body p-3 d-flex align-items-center">
                      <div class="icon-stat me-3 bg-white bg-opacity-20 shadow-sm d-flex align-items-center justify-content-center">
                          <vue-feather type="activity" size="20" class="text-white"></vue-feather>
                      </div>
                      <div>
                          <p class="text-white-50 xxx-small mb-1 fw-bold text-uppercase tracking-widest d-flex align-items-center custom-tooltip" :data-tooltip="__('Jumlah pesan yang terkirim sejak pukul 00:00 hari ini.')">
                              {{ __('Terkirim Hari Ini') }}
                          </p>
                          <h4 class="fw-extrabold mb-0 mt-0 text-white">{{ stats.sent_today || 0 }}</h4>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Credit Balance -->
          <div class="col-xl-3 col-md-6">
              <div class="card border-0 shadow-sm rounded-4 h-100 bg-gradient-amber text-white transition-all hover-translate-y">
                  <div class="card-body p-3 d-flex align-items-center">
                      <div class="icon-stat me-3 bg-white bg-opacity-20 shadow-sm d-flex align-items-center justify-content-center">
                          <vue-feather type="credit-card" size="20" class="text-white"></vue-feather>
                      </div>
                      <div>
                          <p class="text-white-50 xxx-small mb-1 fw-bold text-uppercase tracking-widest d-flex align-items-center">
                              {{ __('Saldo Kredit') }}
                          </p>
                          <h4 class="fw-extrabold mb-0 mt-0 text-white">Rp {{ new Intl.NumberFormat('id-ID').format(stats.remaining_credit || 0) }}</h4>
                      </div>
                  </div>
              </div>
          </div>
      </div>

      <!-- Service Features -->
      <div class="row">
          <div class="col-12">
              <div class="card border-0 shadow-sm rounded-4 overflow-visible bg-white">
                  <div class="card-body p-4 p-md-5">
                      <div class="d-flex align-items-center justify-content-between mb-5 flex-wrap gap-3">
                          <div>
                              <h5 class="fw-bold mb-1 text-dark">{{ __('Ringkasan Layanan AiWhat') }}</h5>
                              <p class="text-muted x-small mb-0">{{ __('Infrastruktur Managed WhatsApp Official untuk kebutuhan bisnis Anda.') }}</p>
                          </div>
                          <span class="badge badge-official px-3 py-2 rounded-pill shadow-sm border custom-tooltip" :data-tooltip="__('AiWhat bekerja sama langsung dengan penyedia infrastruktur WhatsApp resmi.')">
                              <vue-feather type="award" size="10" class="me-1"></vue-feather>
                              {{ __('Official Partner') }}
                          </span>
                      </div>
                      
                      <div class="row g-4">
                          <!-- Feature 1 -->
                          <div class="col-md-4">
                              <div class="feature-card-premium p-4 rounded-4 h-100 bg-indigo-soft border-indigo-subtle shadow-sm transition-all hover-translate-y">
                                  <div class="icon-feat-v2 mb-3 bg-white shadow-sm d-flex align-items-center justify-content-center">
                                      <vue-feather type="layers" size="24" class="text-indigo"></vue-feather>
                                  </div>
                                  <h6 class="fw-bold text-dark mb-2 d-flex align-items-center">
                                      {{ __('Kapasitas Blast Tinggi') }}
                                      <vue-feather type="help-circle" size="12" class="ms-1 text-muted"></vue-feather>
                                  </h6>
                                  <p class="small text-muted mb-0 lh-base">
                                      {{ __('Dukungan pengiriman hingga 10.000 pesan per hari secara stabil dan aman.') }}
                                  </p>
                              </div>
                          </div>
                          <!-- Feature 2 -->
                          <div class="col-md-4">
                              <div class="feature-card-premium p-4 rounded-4 h-100 bg-emerald-soft border-emerald-subtle shadow-sm transition-all hover-translate-y">
                                  <div class="icon-feat-v2 mb-3 bg-white shadow-sm d-flex align-items-center justify-content-center">
                                      <vue-feather type="zap" size="24" class="text-emerald"></vue-feather>
                                  </div>
                                  <h6 class="fw-bold text-dark mb-2 d-flex align-items-center">
                                      {{ __('Akselerasi OTP Real-time') }}
                                      <vue-feather type="help-circle" size="12" class="ms-1 text-muted"></vue-feather>
                                  </h6>
                                  <p class="small text-muted mb-0 lh-base">
                                      {{ __('Pengiriman kode verifikasi dengan latensi rendah, rata-rata sampai dalam < 3 detik.') }}
                                  </p>
                              </div>
                          </div>
                          <!-- Feature 3 -->
                          <div class="col-md-4">
                              <div class="feature-card-premium p-4 rounded-4 h-100 bg-blue-soft border-blue-subtle shadow-sm transition-all hover-translate-y">
                                  <div class="icon-feat-v2 mb-3 bg-white shadow-sm d-flex align-items-center justify-content-center">
                                      <vue-feather type="shield" size="24" class="text-blue"></vue-feather>
                                  </div>
                                  <h6 class="fw-bold text-dark mb-2 d-flex align-items-center">
                                      {{ __('Jalur Resmi Terjamin') }}
                                      <vue-feather type="help-circle" size="12" class="ms-1 text-muted"></vue-feather>
                                  </h6>
                                  <p class="small text-muted mb-0 lh-base">
                                      {{ __('Gunakan layanan kami dengan tenang tanpa khawatir blokir (Official Route Implementation).') }}
                                  </p>
                              </div>
                          </div>
                      </div>

                      <div class="mt-5">
                          <div class="alert bg-gradient-purple-soft border-0 rounded-4 p-4 shadow-sm mb-0">
                              <div class="d-flex align-items-center">
                                  <div class="icon-stat-wrap bg-white me-3 shadow-sm d-flex align-items-center justify-content-center">
                                      <vue-feather type="info" size="20" class="text-purple"></vue-feather>
                                  </div>
                                  <div>
                                      <span class="small fw-bold text-purple-dark lh-sm">
                                          {{ __('Butuh dokumentasi integrasi API lebih lanjut? Silakan hubungi grup support atau kunjungi menu') }} 
                                          <Link :href="route('client.portal.otp.settings')" class="text-decoration-none fw-extrabold text-purple underline-offset-4 border-bottom border-purple border-2 ms-1">
                                              {{ __('Seting OTP') }}
                                          </Link>.
                                      </span>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
        </div>

        <!-- API Gateway Quick Access - hidden -->
        <div class="px-4 mt-4" v-if="false">
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 bg-white h-100 overflow-hidden">
                        <div class="card-header bg-dark p-3 d-flex justify-content-between align-items-center border-0">
                            <div class="d-flex align-items-center">
                                <vue-feather type="code" size="16" class="text-info me-2"></vue-feather>
                                <span class="small fw-bold text-white opacity-75">Quick API Integration</span>
                            </div>
                            <div class="d-flex gap-2">
                                <span class="badge bg-white bg-opacity-10 xxx-small">PHP</span>
                                <span class="badge bg-white bg-opacity-10 xxx-small">Node.js</span>
                            </div>
                        </div>
                        <div class="card-body p-0 bg-dark position-relative">
                            <pre class="m-0 p-4 text-info x-small custom-scrollbar" style="max-height: 250px; overflow-y: auto;"><code>// Example Send Notification API
$data = [
    'target' => '628123456789',
    'message' => 'Your OTP code is 123456',
    'delay' => '2-5'
];

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://portal.aiwhat.in/api/send",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $data,
    CURLOPT_HTTPHEADER => ["Authorization: YOUR_API_KEY"]
]);

$response = curl_exec($curl);
curl_close($curl);
echo $response;</code></pre>
                            <button class="btn btn-sm btn-info rounded-pill px-3 py-1 position-absolute top-0 end-0 m-3 shadow-sm xxxx-small fw-bold">
                                COPY CODE
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 bg-gradient-dark text-white h-100 transition-all hover-translate-y">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="icon-stat-wrap bg-info bg-opacity-20 me-3 shadow-sm d-flex align-items-center justify-content-center">
                                        <vue-feather type="shield" size="20" class="text-info"></vue-feather>
                                    </div>
                                    <h6 class="fw-bold mb-0">Security & Webhook</h6>
                                </div>
                                <p class="small text-white-50 mb-4 lh-base">Gunakan Webhook untuk menerima status pesan (Delivered, Read) secara real-time ke server Anda sendiri.</p>
                            </div>
                            <div class="d-grid">
                                <Link :href="route('client.portal.otp.settings')" class="btn btn-outline-info rounded-pill py-2 fw-bold small text-decoration-none text-center">
                                    {{ __('Configure Webhook') }}
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </PortalLayout>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

/* Pure CSS Premium Tooltip System */
.custom-tooltip {
  position: relative;
  display: inline-flex;
  align-items: center;
}

.custom-tooltip::after {
  content: attr(data-tooltip);
  position: absolute;
  top: calc(100% + 8px); /* Appear below */
  left: 50%;
  transform: translateX(-50%) translateY(-5px);
  padding: 8px 12px;
  background: rgba(15, 23, 42, 0.98);
  color: #ffffff;
  font-size: 11px;
  font-weight: 500;
  line-height: 1.4;
  border-radius: 8px;
  white-space: normal;
  width: max-content;
  max-width: 200px;
  text-align: center;
  opacity: 0;
  visibility: hidden;
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  z-index: 999999 !important;
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2);
  pointer-events: none;
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.custom-tooltip::before {
  content: '';
  position: absolute;
  top: calc(100% + 1px);
  left: 50%;
  transform: translateX(-50%) translateY(-3px);
  border-width: 5px;
  border-style: solid;
  border-color: transparent transparent rgba(15, 23, 42, 0.98) transparent;
  opacity: 0;
  visibility: hidden;
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  z-index: 999999 !important;
}

.custom-tooltip:hover::after,
.custom-tooltip:hover::before {
  opacity: 1;
  visibility: visible;
  transform: translateX(-50%) translateY(0);
}

/* For Bottom Features (Tooltip appears TOP) */
.col-lg-4 .custom-tooltip::after,
.col-12 .badge .custom-tooltip::after {
  top: auto;
  bottom: calc(100% + 8px);
}
.col-lg-4 .custom-tooltip::before,
.col-12 .badge .custom-tooltip::before {
  top: auto;
  bottom: calc(100% + 1px);
  border-color: rgba(15, 23, 42, 0.98) transparent transparent transparent;
}

/* Dashboard Aesthetics */
.font-inter { font-family: 'Inter', sans-serif; }
.bg-light-v2 { background-color: #f8fafc; }
.bg-primary-soft-v2 { background-color: rgba(59, 130, 246, 0.05); }
.text-muted-v2 { color: #64748b; }
.tracking-widest { letter-spacing: 0.1em; }
.xxx-small { font-size: 0.65rem; }
.icon-stat { 
    width: 44px !important; 
    height: 44px !important; 
    border-radius: 12px !important; 
    background: rgba(255, 255, 255, 0.15) !important; 
    backdrop-filter: blur(4px) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
}
.icon-stat-wrap { 
    width: 40px !important; 
    height: 40px !important; 
    border-radius: 10px !important; 
    background: rgba(255, 255, 255, 0.15) !important; 
    backdrop-filter: blur(4px) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
}
.icon-feat-v2 { width: 52px; height: 52px; border-radius: 16px; }

/* Premium Gradients & Backgrounds */
.bg-gradient-indigo { background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); }
.bg-gradient-emerald { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
.bg-gradient-blue { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); }
.bg-gradient-amber { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
.bg-gradient-purple-soft { background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%); }

.bg-indigo-soft { background-color: #f5f3ff; }
.bg-emerald-soft { background-color: #ecfdf5; }
.bg-blue-soft { background-color: #eff6ff; }
.bg-amber-soft { background-color: #fffbeb; }

.border-indigo-subtle { border: 1px solid #ddd6fe !important; }
.border-emerald-subtle { border: 1px solid #a7f3d0 !important; }
.border-blue-subtle { border: 1px solid #bfdbfe !important; }

.text-purple { color: #8b5cf6; }
.text-purple-dark { color: #5b21b6; }
.text-indigo { color: #6366f1; }
.text-emerald { color: #10b981; }
.text-blue { color: #3b82f6; }

.hover-translate-y:hover {
    transform: translateY(-5px);
}
.text-emerald { color: #10b981; }
.text-emerald-dark { color: #065f46; }
.bg-blue-soft { background-color: #eff6ff; }
.text-blue { color: #3b82f6; }
.bg-amber-soft { background-color: #fffbeb; }
.text-amber { color: #f59e0b; }
.bg-indigo-soft { background-color: #eef2ff; }
.text-indigo { color: #6366f1; }
.bg-primary-soft { background-color: rgba(59, 130, 246, 0.1); }
.text-primary-dark { color: #1e40af; }
.border-primary-light { border-color: rgba(59, 130, 246, 0.2) !important; }
.badge-official { background-color: #fff; color: #1e293b; border-color: #e2e8f0 !important; font-weight: 600; font-size: 10px; }
.transition-all { transition: all 0.3s ease; }
.hover-translate-y:hover { transform: translateY(-5px); }
.cursor-pointer { cursor: pointer; }
.cursor-help { cursor: help; }
.overflow-visible { overflow: visible !important; }

/* Gateway Status Pulse */
.status-pulse-green {
    width: 8px; height: 8px; background: #10b981;
    border-radius: 50%; box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    animation: pulse-green 2s infinite;
}
@keyframes pulse-green {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
}

.bg-gradient-dark {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
}

.text-info { color: #0ea5e9 !important; }
.btn-outline-info { border-color: #0ea5e9; color: #0ea5e9; }
.btn-outline-info:hover { background: #0ea5e9; color: white; }

/* Force visibility on cards to allow tooltips to overflow */
.card, .card-body {
  overflow: visible !important;
}
</style>


