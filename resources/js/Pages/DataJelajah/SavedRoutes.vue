<script setup>
import { onMounted } from 'vue';
import { useRouteStore } from '@/Stores/route.js';
import axios from 'axios';
import Swal from 'sweetalert2';

const routeStore = useRouteStore();

onMounted(() => {
  routeStore.fetchSavedRoutes();
});

function viewRoute(saved) {
  // Load the saved route into the store and navigate to map page
  routeStore.loadSavedRoute(saved);
  // Assuming the map page is at /data-jelajah/map
  window.location.href = route('data_jelajah.map');
}

async function deleteRoute(id) {
  const confirm = await Swal.fire({
    title: 'Hapus Rute?',
    text: 'Apakah Anda yakin ingin menghapus rute tersimpan ini?',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Batal'
  });
  if (!confirm.isConfirmed) return;
  try {
    await axios.delete(route('data_jelajah.saved_routes.delete', { id }));
    Swal.fire({ title: 'Berhasil', text: 'Rute dihapus', icon: 'success' });
    routeStore.fetchSavedRoutes();
  } catch (e) {
    console.error(e);
    Swal.fire({ title: 'Gagal', text: 'Tidak dapat menghapus', icon: 'error' });
  }
}

function exportRoute(saved) {
  // Export saved route as Excel using backend endpoint
  const format = 'excel';
  const id = saved.id;
  axios.get(route('data_jelajah.saved_routes.export', { format, id }), { responseType: 'blob' })
    .then(res => {
      const url = window.URL.createObjectURL(new Blob([res.data]));
      const link = document.createElement('a');
      link.href = url;
      link.setAttribute('download', `saved_route_${id}.${format}`);
      document.body.appendChild(link);
      link.click();
      link.remove();
    })
    .catch(err => {
      console.error(err);
      Swal.fire({ title: 'Export gagal', icon: 'error' });
    });
}
</script>

<template>
  <div class="page-wrapper dashboard-modern p-4">
    <h2 class="fw-bold text-gradient mb-4">Rute Tersimpan</h2>
    <div v-if="routeStore.isLoading" class="text-center py-5">
      <div class="spinner-border text-gold" role="status"></div>
    </div>
    <div v-else-if="!routeStore.savedRoutes.length" class="text-center py-5">
      <p class="text-muted">Tidak ada rute tersimpan.</p>
    </div>
    <table v-else class="table-route">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama</th>
          <th>Total Jarak (km)</th>
          <th>Estimasi Biaya (Rp)</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="saved in routeStore.savedRoutes" :key="saved.id">
          <td>{{ saved.id }}</td>
          <td>{{ saved.name || 'Tanpa Nama' }}</td>
          <td>{{ saved.totalDistance ?? '-' }}</td>
          <td>{{ saved.estimatedCost ?? '-' }}</td>
          <td class="flex gap-2">
            <button @click="viewRoute(saved)" class="btn btn-emerald btn-sm">Lihat</button>
            <button @click="exportRoute(saved)" class="btn btn-gold btn-sm">Export</button>
            <button @click="deleteRoute(saved.id)" class="btn btn-danger btn-sm">Hapus</button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<style scoped>
.table-route th {
  background: var(--gradient-start);
  color: #fff;
}
.table-route td {
  background: var(--bg-glass-light);
}
.dark .table-route td {
  background: var(--bg-glass-dark);
}
</style>
