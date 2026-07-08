<template>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="visitPanelOffcanvas" aria-labelledby="visitPanelLabel" style="width: 400px; z-index: 1060;">
    <div class="offcanvas-header border-bottom">
      <h5 class="offcanvas-title fw-bold text-slate-800 d-flex align-items-center" id="visitPanelLabel">
        <i class="feather feather-briefcase me-2 text-emerald"></i> Detail Kunjungan
      </h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    
    <div class="offcanvas-body position-relative" v-if="place">
      
      <!-- Loading Overlay -->
      <div v-if="isLoading" class="position-absolute top-0 start-0 w-100 h-100 bg-white bg-opacity-75 d-flex justify-content-center align-items-center" style="z-index: 10;">
        <div class="spinner-border text-emerald" role="status"></div>
      </div>

      <!-- Place Info -->
      <div class="mb-4">
        <h6 class="fw-bold mb-1">{{ place.name }}</h6>
        <p class="text-muted small mb-0"><i class="feather feather-map-pin me-1"></i> {{ place.address || '-' }}</p>
      </div>

      <!-- Status Badge -->
      <div class="mb-4 d-flex align-items-center justify-content-between bg-light p-3 rounded-3 border border-light-2">
        <span class="text-slate-700 fw-semibold">Status Kunjungan</span>
        <span class="badge" :class="statusBadgeClass">{{ statusText }}</span>
      </div>

      <!-- Check-in Button -->
      <div v-if="!visit || visit.status === 'queued'" class="mb-4">
        <button @click="checkIn" class="btn btn-emerald w-100 py-3 rounded-3 fw-bold d-flex align-items-center justify-content-center shadow-sm">
          <i class="feather feather-log-in me-2 fs-5"></i> MULAI KUNJUNGAN (CHECK-IN)
        </button>
        <p class="text-muted small mt-2 text-center">Sistem akan mencatat lokasi GPS dan waktu saat ini.</p>
      </div>

      <!-- Visit Details Form (Only if in_progress or completed) -->
      <div v-if="visit && (visit.status === 'in_progress' || visit.status === 'completed')" class="mb-4">
        <h6 class="fw-bold mb-3 border-bottom pb-2">Laporan Kunjungan</h6>
        
        <div class="mb-3">
          <label class="form-label small fw-semibold text-slate-700">Nama PIC (Orang yang ditemui)</label>
          <input type="text" class="form-control" v-model="formData.pic_name" :disabled="isCompleted" placeholder="Misal: Bp. Budi">
        </div>

        <div class="mb-3">
          <label class="form-label small fw-semibold text-slate-700">Jabatan PIC</label>
          <input type="text" class="form-control" v-model="formData.pic_position" :disabled="isCompleted" placeholder="Misal: Manager">
        </div>

        <div class="mb-3">
          <label class="form-label small fw-semibold text-slate-700">No. HP / WA PIC</label>
          <input type="text" class="form-control" v-model="formData.pic_phone" :disabled="isCompleted" placeholder="0812...">
        </div>

        <div class="mb-3">
          <label class="form-label small fw-semibold text-slate-700">Suhu Prospek (Lead Temperature)</label>
          <select class="form-select" v-model="formData.lead_temperature" :disabled="isCompleted">
            <option value="">-- Pilih --</option>
            <option value="hot">🔥 Hot (Peluang Besar)</option>
            <option value="warm">🟡 Warm (Masih Pikir-pikir)</option>
            <option value="cold">❄️ Cold (Tidak Tertarik)</option>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label small fw-semibold text-slate-700">Catatan Kunjungan</label>
          <textarea class="form-control" v-model="formData.notes" :disabled="isCompleted" rows="3" placeholder="Tuliskan hasil diskusi..."></textarea>
        </div>

        <!-- Photos -->
        <div class="mb-3">
          <label class="form-label small fw-semibold text-slate-700">Dokumentasi Foto</label>
          <div class="d-flex gap-2 flex-wrap mb-2">
            <div v-for="photo in visit.photos" :key="photo.id" class="position-relative">
              <img :src="'/storage/' + photo.photo_path" class="rounded object-fit-cover border" width="80" height="80">
            </div>
          </div>
          <div v-if="!isCompleted">
            <input type="file" class="form-control form-control-sm" ref="photoInput" accept="image/*" @change="uploadPhoto">
          </div>
        </div>

        <button v-if="!isCompleted" @click="saveForm" class="btn btn-outline-primary w-100 mb-3 fw-bold">
          <i class="feather feather-save me-1"></i> SIMPAN DRAFT LAPORAN
        </button>

        <button v-if="!isCompleted" @click="checkOut" class="btn btn-danger w-100 py-2 rounded-3 fw-bold shadow-sm mt-4">
          <i class="feather feather-log-out me-2"></i> SELESAIKAN KUNJUNGAN (CHECK-OUT)
        </button>
      </div>

    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, nextTick } from 'vue';
import axios from 'axios';
import Swal from 'sweetalert2';

const props = defineProps({
  place: { type: Object, default: null }
});

const emit = defineEmits(['updated']);

const isLoading = ref(false);
const visit = ref(null);
const photoInput = ref(null);

const formData = ref({
  pic_name: '',
  pic_position: '',
  pic_phone: '',
  notes: '',
  lead_temperature: ''
});

const isCompleted = computed(() => visit.value && visit.value.status === 'completed');

const statusBadgeClass = computed(() => {
  if (!visit.value || visit.value.status === 'queued') return 'bg-secondary';
  if (visit.value.status === 'in_progress') return 'bg-warning text-dark';
  if (visit.value.status === 'completed') return 'bg-success';
  if (visit.value.status === 'cancelled') return 'bg-danger';
  return 'bg-secondary';
});

const statusText = computed(() => {
  if (!visit.value || visit.value.status === 'queued') return 'Antrian';
  if (visit.value.status === 'in_progress') return 'Sedang Dikunjungi';
  if (visit.value.status === 'completed') return 'Selesai';
  if (visit.value.status === 'cancelled') return 'Batal';
  return 'Unknown';
});

watch(() => props.place, async (newPlace) => {
  if (newPlace) {
    await fetchVisit();
  }
});

async function fetchVisit() {
  isLoading.value = true;
  try {
    const res = await axios.get(route('visits.details', { user_place_id: props.place.id }));
    if (res.data.visit) {
      visit.value = res.data.visit;
      populateForm();
    } else {
      visit.value = null;
      resetForm();
    }
  } catch (err) {
    console.error(err);
  } finally {
    isLoading.value = false;
  }
}

function populateForm() {
  if (visit.value) {
    formData.value = {
      pic_name: visit.value.pic_name || '',
      pic_position: visit.value.pic_position || '',
      pic_phone: visit.value.pic_phone || '',
      notes: visit.value.notes || '',
      lead_temperature: visit.value.lead_temperature || ''
    };
  }
}

function resetForm() {
  formData.value = { pic_name: '', pic_position: '', pic_phone: '', notes: '', lead_temperature: '' };
}

function getGeolocation() {
  return new Promise((resolve, reject) => {
    if (!navigator.geolocation) {
      reject(new Error('Geolocation tidak didukung browser ini.'));
    } else {
      navigator.geolocation.getCurrentPosition(
        pos => resolve({ lat: pos.coords.latitude, lng: pos.coords.longitude }),
        err => resolve({ lat: null, lng: null }), // Fallback if denied, handle as needed
        { enableHighAccuracy: true, timeout: 5000, maximumAge: 0 }
      );
    }
  });
}

async function checkIn() {
  isLoading.value = true;
  try {
    const coords = await getGeolocation();
    const res = await axios.post(route('visits.checkin'), {
      user_place_id: props.place.id,
      latitude: coords.lat,
      longitude: coords.lng
    });
    visit.value = res.data.visit;
    populateForm();
    emit('updated', props.place.id, 'in_progress');
    Swal.toast({ title: 'Berhasil Check-in', icon: 'success' });
  } catch (err) {
    Swal.fire('Error', err.response?.data?.message || err.message, 'error');
  } finally {
    isLoading.value = false;
  }
}

async function saveForm() {
  if (!visit.value) return;
  isLoading.value = true;
  try {
    const res = await axios.post(route('visits.update', { id: visit.value.id }), formData.value);
    visit.value = res.data.visit;
    Swal.toast({ title: 'Draft Disimpan', icon: 'success' });
  } catch (err) {
    Swal.fire('Error', 'Gagal menyimpan draft', 'error');
  } finally {
    isLoading.value = false;
  }
}

async function uploadPhoto(e) {
  const file = e.target.files[0];
  if (!file || !visit.value) return;

  const fd = new FormData();
  fd.append('photo', file);

  isLoading.value = true;
  try {
    const res = await axios.post(route('visits.photo', { id: visit.value.id }), fd, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });
    visit.value.photos.push(res.data.photo);
    if(photoInput.value) photoInput.value.value = '';
    Swal.toast({ title: 'Foto diunggah', icon: 'success' });
  } catch (err) {
    Swal.fire('Error', 'Gagal upload foto', 'error');
  } finally {
    isLoading.value = false;
  }
}

async function checkOut() {
  const confirm = await Swal.fire({
    title: 'Selesaikan Kunjungan?',
    text: 'Pastikan form sudah diisi. Anda tidak dapat mengubah data setelah check-out.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, Check-Out',
  });
  if(!confirm.isConfirmed) return;

  // Save form first
  await saveForm();

  isLoading.value = true;
  try {
    const coords = await getGeolocation();
    const res = await axios.post(route('visits.checkout', { id: visit.value.id }), {
      latitude: coords.lat,
      longitude: coords.lng
    });
    visit.value = res.data.visit;
    emit('updated', props.place.id, 'completed');
    Swal.fire('Selesai!', 'Kunjungan telah diselesaikan.', 'success');
  } catch (err) {
    Swal.fire('Error', 'Gagal check-out', 'error');
  } finally {
    isLoading.value = false;
  }
}

// Add global toast helper if not exist
Swal.toast = function(options) {
  const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
  });
  Toast.fire(options);
};
</script>

<style scoped>
.btn-emerald {
  background-color: #10b981;
  color: white;
  border: none;
}
.btn-emerald:hover {
  background-color: #059669;
}
</style>
