// resources/js/Stores/route.js
import { defineStore } from 'pinia';
import axios from 'axios';
import Swal from 'sweetalert2';

export const useRouteStore = defineStore('route', {
  state: () => ({
    selectedRouteIds: [],
    orderedRoute: [],
    places: [],
    isLoading: false,
    isGenerating: false,
    googleMapsUrl: '',
    totalDistance: 0,
    estimatedCost: 0,
    statistics: {},
    savedRoutes: []
  }),
  getters: {
    hasRoute: (state) => state.orderedRoute.length > 0,
    totalPoints: (state) => state.selectedRouteIds.length,
  },
  actions: {
    async fetchSavedRoutes() {
      this.isLoading = true;
      try {
        const response = await axios.get(route('data_jelajah.saved_routes'));
        // Expect response.data to be array of saved routes
        this.savedRoutes = response.data;
      } catch (e) {
        console.error(e);
        Swal.fire({ title: 'Error', text: 'Gagal mengambil rute tersimpan', icon: 'error' });
      } finally {
        this.isLoading = false;
      }
    },
    toggleSelection(id) {
      const idx = this.selectedRouteIds.indexOf(id);
      if (idx > -1) this.selectedRouteIds.splice(idx, 1);
      else this.selectedRouteIds.push(id);
    },
    clearSelection() {
      this.selectedRouteIds = [];
      this.orderedRoute = [];
      this.googleMapsUrl = '';
    },
    async generateRoute(showAlert = true) {
      if (this.selectedRouteIds.length < 2) {
        Swal.fire({ title: 'Pilih Minimal 2 Lokasi', icon: 'warning' });
        return;
      }
      if (showAlert) {
        const confirm = await Swal.fire({
          title: 'Generate Rute Optimal?',
          icon: 'question',
          showCancelButton: true,
          confirmButtonText: 'Ya',
          cancelButtonText: 'Batal'
        });
        if (!confirm.isConfirmed) return;
      }
      this.isGenerating = true;
      try {
        const resp = await axios.post(route('data_jelajah.map.route'), { ids: this.selectedRouteIds });
        if (resp.data.success) {
          this.orderedRoute = resp.data.route;
          this.googleMapsUrl = resp.data.google_maps_url;
          this.computeMetrics();
          Swal.fire({ title: 'Sukses', text: resp.data.message, icon: 'success', timer: 3000 });
        }
      } catch (e) {
        console.error(e);
        Swal.fire({ title: 'Gagal', text: e.response?.data?.message || 'Error', icon: 'error' });
      } finally {
        this.isGenerating = false;
      }
    },
    computeMetrics() {
      if (!this.orderedRoute.length) {
        this.totalDistance = 0;
        this.estimatedCost = 0;
        return;
      }
      let dist = 0;
      for (let i = 1; i < this.orderedRoute.length; i++) {
        const a = this.orderedRoute[i - 1];
        const b = this.orderedRoute[i];
        const d = Math.sqrt(Math.pow(a.latitude - b.latitude, 2) + Math.pow(a.longitude - b.longitude, 2));
        dist += d;
      }
      this.totalDistance = Number(dist.toFixed(2));
      this.estimatedCost = Math.round(this.totalDistance * 100);
    },
    async exportRoute(format = 'excel') {
      if (!this.orderedRoute.length) return;
      try {
        const res = await axios.get(route('data_jelajah.map.export', { format, id: this.orderedRoute[0].id }), { responseType: 'blob' });
        const url = window.URL.createObjectURL(new Blob([res.data]));
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', `route.${format}`);
        document.body.appendChild(link);
        link.click();
        link.remove();
      } catch (e) {
        console.error(e);
        Swal.fire({ title: 'Export gagal', icon: 'error' });
      }
    },
    async fetchStatistics() {
      try {
        const res = await axios.get(route('data_jelajah.map.stats'));
        this.statistics = res.data;
      } catch (e) {
        console.error(e);
      }
    },
    // Load a saved route into the current session
    async loadSavedRoute(saved) {
      // Expect saved object to contain orderedRoute (array of places) and optionally googleMapsUrl
      this.orderedRoute = saved.orderedRoute || [];
      this.selectedRouteIds = (saved.orderedRoute || []).map(p => p.id);
      this.googleMapsUrl = saved.googleMapsUrl || '';
      this.computeMetrics();
    },
    // Existing actions continue below if any
  }
});
