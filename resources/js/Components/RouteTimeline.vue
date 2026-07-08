<template>
  <div class="timeline-container position-relative ps-4 py-3">
    <!-- Vertical Track Line -->
    <div class="timeline-track position-absolute start-0 h-100"></div>

    <!-- Timeline Items -->
    <div
      v-for="(p, index) in orderedRoute"
      :key="'ord-' + p.id"
      class="timeline-item position-relative mb-3 hover-timeline"
    >
      <!-- Transit Distance Indicator (Between points, shown above card for index > 0) -->
      <div v-if="index > 0" class="transit-connector my-2">
        <div class="transit-badge d-inline-flex align-items-center">
          <i class="feather feather-navigation text-slate-400 me-1_5" style="font-size: 10px;"></i>
          <span class="transit-text text-slate-500">Perjalanan: <strong>{{ getDistance(orderedRoute[index - 1], p) }} km</strong></span>
        </div>
      </div>

      <!-- Timeline Badge (Step Number) -->
      <div
        class="timeline-badge rounded-circle d-flex align-items-center justify-content-center fw-bold position-absolute start-0 translate-middle-x cursor-pointer shadow-sm transition-all"
        :class="getBadgeColorClass(p.visit_status)"
        @click="$emit('focus', p.latitude, p.longitude, p.id)"
        :title="'Fokus ke peta: ' + p.name"
      >
        <span class="badge-number">{{ index + 1 }}</span>
      </div>

      <!-- Timeline Content Card -->
      <div class="timeline-card bg-glass-card rounded-4 border border-light-2 p-3 d-flex align-items-center justify-content-between transition-all">
        <div class="cursor-pointer overflow-hidden flex-grow-1 me-2" @click="$emit('focus', p.latitude, p.longitude, p.id)">
          <!-- Top Line: Name & Status Badge -->
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-1_5">
            <h6 class="fw-bold text-slate-800 mb-0 text-truncate timeline-title">{{ p.name }}</h6>
            <span class="badge-status" :class="getStatusClass(p.visit_status)">
              {{ getStatusLabel(p.visit_status) }}
            </span>
          </div>
          
          <!-- Middle Line: Address -->
          <div class="d-flex align-items-start text-slate-500 mt-1">
            <i class="feather feather-map-pin me-1_5 mt-0_5 flex-shrink-0" style="font-size: 11px;"></i>
            <p class="small mb-0 text-address">{{ p.address || '-' }}</p>
          </div>

          <!-- Bottom Line: Phone Number pill if available -->
          <div v-if="p.phone" class="d-flex align-items-center">
            <span class="phone-badge">
              <i class="feather feather-phone me-1" style="font-size: 9px;"></i>
              {{ p.phone }}
            </span>
          </div>
        </div>

        <!-- Action Button -->
        <button 
          @click="$emit('open-visit', p)" 
          class="btn-visit rounded-circle border-0 d-flex align-items-center justify-content-center flex-shrink-0 transition-all shadow-xs"
          :class="p.visit_status === 'in_progress' ? 'pulse-button' : ''"
          title="Detail Kunjungan"
        >
          <i class="feather feather-briefcase" :class="p.visit_status === 'completed' ? 'text-emerald' : 'text-slate-500'"></i>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue';

const props = defineProps({
  orderedRoute: { type: Array, required: true }
});

const emit = defineEmits(['focus', 'open-visit']);

function getDistance(a, b) {
  if (!a || !b) return '0.00';
  const R = 6371; // Earth's radius in km
  const dLat = (b.latitude - a.latitude) * Math.PI / 180;
  const dLon = (b.longitude - a.longitude) * Math.PI / 180;
  const lat1 = a.latitude * Math.PI / 180;
  const lat2 = b.latitude * Math.PI / 180;
  
  const h = Math.sin(dLat/2) * Math.sin(dLat/2) +
            Math.cos(lat1) * Math.cos(lat2) * 
            Math.sin(dLon/2) * Math.sin(dLon/2);
  const c = 2 * Math.atan2(Math.sqrt(h), Math.sqrt(1-h)); 
  const distance = R * c;
  return distance.toFixed(2);
}

function getBadgeColorClass(status) {
  if (status === 'completed') return 'badge-completed';
  if (status === 'in_progress') return 'badge-in-progress';
  if (status === 'cancelled' || status === 'pending') return 'badge-cancelled';
  return 'badge-queued';
}

function getStatusClass(status) {
  if (status === 'completed') return 'status-completed';
  if (status === 'in_progress') return 'status-in-progress';
  if (status === 'cancelled') return 'status-cancelled';
  return 'status-queued';
}

function getStatusLabel(status) {
  switch (status) {
    case 'completed': return 'Selesai';
    case 'in_progress': return 'Sedang Jalan';
    case 'cancelled': return 'Dibatalkan';
    default: return 'Menunggu';
  }
}
</script>

<style scoped>
.timeline-container {
  margin-left: 10px;
}

.timeline-track {
  width: 2px;
  background: linear-gradient(to bottom, #10b981 0%, #cbd5e1 100%);
  opacity: 0.25;
  left: 0px;
  top: 15px;
  height: calc(100% - 30px) !important;
}

.timeline-item {
  padding-left: 20px;
}

/* Timeline Badge styling */
.timeline-badge {
  width: 26px;
  height: 26px;
  left: 0px;
  top: 18px; /* Align badge to top line of the card content */
  transform: translateX(-50%) !important;
  z-index: 2;
  border: 2px solid #ffffff;
  font-size: 11px;
}

.badge-number {
  line-height: 1;
}

/* Badge Color Variations */
.badge-queued {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
  color: #ffffff !important;
  box-shadow: 0 0 10px rgba(16, 185, 129, 0.4);
}

.badge-completed {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
  color: #ffffff !important;
  box-shadow: 0 0 10px rgba(16, 185, 129, 0.4);
}

.badge-in-progress {
  background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
  color: #ffffff !important;
  box-shadow: 0 0 10px rgba(245, 158, 11, 0.4);
}

.badge-cancelled {
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
  color: #ffffff !important;
  box-shadow: 0 0 10px rgba(239, 68, 68, 0.4);
}

/* Card Styling */
.timeline-card {
  background: #ffffff;
  border-radius: 12px;
  transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
}

.timeline-card:hover {
  transform: translateX(4px);
  box-shadow: 0 8px 20px -6px rgba(0, 0, 0, 0.06);
  background: #ffffff;
  border-color: rgba(16, 185, 129, 0.2) !important;
}

.timeline-title {
  font-size: 13.5px;
  color: #1e293b;
  transition: color 0.2s ease;
}

.hover-timeline:hover .timeline-title {
  color: #10b981 !important;
}

.text-address {
  font-size: 11px;
  line-height: 1.4;
  color: #64748b;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Transit Connector styling */
.transit-connector {
  position: relative;
  margin-top: 8px !important;
  margin-bottom: 8px !important;
}

.transit-badge {
  background-color: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 20px;
  padding: 2.5px 10px;
  box-shadow: 0 1px 2px rgba(0,0,0,0.02);
}

.transit-text {
  font-size: 10.5px;
  font-weight: 500;
}

/* Status badge styling */
.badge-status {
  font-size: 10px;
  font-weight: 700;
  padding: 2.5px 8px;
  border-radius: 20px;
  text-transform: uppercase;
  letter-spacing: 0.03em;
}

.status-queued {
  background-color: #f1f5f9;
  color: #64748b;
  border: 1px solid #e2e8f0;
}

.status-in-progress {
  background-color: #fffbeb;
  color: #d97706;
  border: 1px solid #fde68a;
  animation: pulse-amber 2s infinite;
}

.status-completed {
  background-color: #ecfdf5;
  color: #10b981;
  border: 1px solid #a7f3d0;
}

.status-cancelled {
  background-color: #fef2f2;
  color: #ef4444;
  border: 1px solid #fca5a5;
}

/* Phone Badge */
.phone-badge {
  display: inline-flex;
  align-items: center;
  background-color: #f8fafc;
  color: #475569;
  font-size: 10.5px;
  font-weight: 600;
  padding: 2px 8px;
  border-radius: 20px;
  border: 1px solid #e2e8f0;
  font-family: monospace;
  margin-top: 8px;
}

/* Action button on the right */
.btn-visit {
  width: 32px;
  height: 32px;
  background-color: rgba(148, 163, 184, 0.08);
  transition: all 0.2s ease;
}

.btn-visit i {
  font-size: 12px;
  color: #64748b;
}

.btn-visit:hover {
  background-color: #10b981;
  transform: scale(1.08);
}

.btn-visit:hover i {
  color: #ffffff;
}

.pulse-button {
  background-color: rgba(245, 158, 11, 0.1) !important;
}

.pulse-button i {
  color: #f59e0b !important;
}

.pulse-button:hover {
  background-color: #f59e0b !important;
}

.pulse-button:hover i {
  color: #ffffff !important;
}

/* Scoped Animations */
@keyframes pulse-amber {
  0% {
    box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.4);
  }
  70% {
    box-shadow: 0 0 0 6px rgba(245, 158, 11, 0);
  }
  100% {
    box-shadow: 0 0 0 0 rgba(245, 158, 11, 0);
  }
}

/* Utilities */
.me-1_5 {
  margin-right: 0.375rem !important;
}

.mb-1_5 {
  margin-bottom: 0.375rem !important;
}

.mt-0_5 {
  margin-top: 0.125rem !important;
}

.shadow-xs {
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.border-light-2 {
  border-color: #f1f5f9 !important;
}
</style>
