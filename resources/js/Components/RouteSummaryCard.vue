<template>
  <div class="route-summary-card bg-glass p-4 rounded-4 shadow-sm border border-light-2 mb-4 animate__animated animate__fadeIn">
    <!-- Header -->
    <div class="d-flex align-items-center mb-4">
      <div class="bg-soft-emerald text-emerald rounded-circle p-2_5 me-3 d-flex align-items-center justify-content-center shadow-xs">
        <i class="feather feather-map fs-5"></i>
      </div>
      <div>
        <h5 class="fw-bold text-slate-800 mb-0">Ringkasan Rute</h5>
        <p class="text-muted small mb-0">Optimasi perjalanan sales</p>
      </div>
    </div>
    
    <!-- Grid Metrics -->
    <div class="row g-3 mb-4">
      <!-- Total Titik Card -->
      <div class="col-6">
        <div class="metric-card d-flex align-items-center p-3 rounded-4 bg-glass-light border border-light-2 h-100 transition-all">
          <div class="icon-wrapper bg-soft-emerald text-emerald rounded-3 p-2 me-2_5 d-flex align-items-center justify-content-center">
            <i class="feather feather-map-pin"></i>
          </div>
          <div class="min-w-0">
            <div class="metric-label text-slate-500 small fw-semibold">Total Titik</div>
            <div class="metric-value fw-bold text-slate-800 text-truncate">{{ totalPoints }} Lokasi</div>
          </div>
        </div>
      </div>
      
      <!-- Jarak Total Card -->
      <div class="col-6">
        <div class="metric-card d-flex align-items-center p-3 rounded-4 bg-glass-light border border-light-2 h-100 transition-all">
          <div class="icon-wrapper bg-soft-blue text-blue rounded-3 p-2 me-2_5 d-flex align-items-center justify-content-center">
            <i class="feather feather-navigation"></i>
          </div>
          <div class="min-w-0">
            <div class="metric-label text-slate-500 small fw-semibold">Jarak Rute</div>
            <div class="metric-value fw-bold text-slate-800 text-truncate">{{ totalDistance }} km</div>
          </div>
        </div>
      </div>
      
      <!-- Estimasi Biaya Card (Full Width) -->
      <div class="col-12">
        <div class="metric-card cost-card d-flex align-items-center justify-content-between p-3 rounded-4 bg-soft-warning border border-warning-subtle transition-all">
          <div class="d-flex align-items-center min-w-0">
            <div class="icon-wrapper bg-warning text-white rounded-3 p-2 me-3 d-flex align-items-center justify-content-center shadow-xs">
              <i class="feather feather-dollar-sign"></i>
            </div>
            <div class="min-w-0">
              <div class="metric-label text-amber-700 small fw-semibold">Estimasi Biaya Operasional</div>
              <div class="text-muted small d-none d-sm-block" style="font-size: 11px;">Rata-rata bensin & akomodasi</div>
            </div>
          </div>
          <div class="metric-value fw-extrabold text-amber-900 fs-5 text-end flex-shrink-0">
            Rp {{ Number(estimatedCost).toLocaleString('id-ID') }}
          </div>
        </div>
      </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="d-flex gap-2">
      <button @click="exportRoute" class="btn btn-export flex-grow-1 py-2_5 fw-bold rounded-pill shadow-xs d-flex align-items-center justify-content-center border transition-all">
        <i class="feather feather-download me-2"></i> Ekspor
      </button>
      <button @click="assignRoute" class="btn btn-gold flex-grow-1 py-2_5 fw-bold rounded-pill shadow-sm d-flex align-items-center justify-content-center transition-all">
        <i class="feather feather-user-plus me-2"></i> Tugaskan
      </button>
    </div>
  </div>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue';

const props = defineProps({
  totalPoints: { type: Number, required: true },
  totalDistance: { type: Number, required: true },
  estimatedCost: { type: Number, required: true }
});

const emit = defineEmits(['export', 'assign']);

function exportRoute() {
  emit('export');
}

function assignRoute() {
  emit('assign');
}
</script>

<style scoped>
.bg-glass {
  background: rgba(255, 255, 255, 0.9);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
}

.bg-glass-light {
  background: rgba(248, 250, 252, 0.65);
}

.border-light-2 {
  border-color: #f1f5f9 !important;
}

.text-slate-800 {
  color: #1e293b !important;
}

.text-slate-500 {
  color: #64748b !important;
}

.bg-soft-emerald {
  background-color: rgba(16, 185, 129, 0.08) !important;
}

.text-emerald {
  color: #10b981 !important;
}

.bg-soft-blue {
  background-color: rgba(59, 130, 246, 0.08) !important;
}

.text-blue {
  color: #3b82f6 !important;
}

.bg-soft-warning {
  background: linear-gradient(135deg, rgba(254, 243, 199, 0.5) 0%, rgba(254, 243, 199, 0.7) 100%) !important;
}

.border-warning-subtle {
  border-color: rgba(252, 211, 77, 0.6) !important;
}

.bg-warning {
  background-color: #f59e0b !important;
}

.text-amber-700 {
  color: #b45309 !important;
}

.text-amber-900 {
  color: #78350f !important;
}

.metric-card {
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
}

.metric-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 16px -4px rgba(0, 0, 0, 0.04);
  background: #ffffff;
}

.cost-card:hover {
  background: linear-gradient(135deg, rgba(254, 243, 199, 0.7) 0%, rgba(254, 243, 199, 0.9) 100%) !important;
}

.icon-wrapper {
  width: 36px;
  height: 36px;
  flex-shrink: 0;
}

.metric-label {
  font-size: 11px;
  letter-spacing: 0.02em;
  text-transform: uppercase;
  margin-bottom: 2px;
}

.metric-value {
  font-size: 13px;
  line-height: 1.2;
}

.fw-extrabold {
  font-weight: 800;
}

.shadow-xs {
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.p-2_5 {
  padding: 0.6rem !important;
}

.py-2_5 {
  padding-top: 0.625rem !important;
  padding-bottom: 0.625rem !important;
}

/* Button Styling */
.btn-export {
  background-color: #ffffff !important;
  border-color: #e2e8f0 !important;
  color: #475569 !important;
}

.btn-export:hover {
  background-color: #f8fafc !important;
  border-color: #cbd5e1 !important;
  color: #1e293b !important;
  transform: translateY(-1.5px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
}

.btn-gold {
  background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
  color: #ffffff !important;
  border: none !important;
  box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2) !important;
}

.btn-gold:hover {
  transform: translateY(-1.5px);
  box-shadow: 0 6px 18px rgba(245, 158, 11, 0.35) !important;
}

.btn-gold:active, .btn-export:active {
  transform: translateY(0);
}
</style>
