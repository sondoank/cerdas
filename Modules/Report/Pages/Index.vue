<script setup>
import { ref, onMounted, watch } from "vue";
import { Inertia } from "@inertiajs/inertia";
import { Link, useForm } from "@inertiajs/vue3";

const isLoading = ref(false);

onMounted(() => {
  Inertia.on("start", () => {
    isLoading.value = true;
  });
  Inertia.on("finish", () => {
    isLoading.value = false;
  });
});

const props = defineProps({
  pendingCount: {
    type: Number,
  },
  successCount: {
    type: Number,
  },
  failedCount: {
    type: Number,
  },
  cloudSuccessCount: {
    type: Number,
  },
  mobileSuccessCount: {
    type: Number,
  },
  aiCount: {
    type: Array,
  },
});

// console.log(props.aiCount);

const exportReportPesan = () => {
  Inertia.get("/report/export-pesan");
};

const form = useForm({
  date: "",
  total: 0,
});

watch(
  () => form.date,
  async (value) => {
    if (value) {
      const found = props.aiCount.find((item) => item.date === value);
      form.total = found ? found.total : 0; // Jika tidak ditemukan, set kosong
      // console.log(found ? found.total : 0);
    }
  }
);
</script>

<template>
  <layout-header></layout-header>
  <layout-sidebar></layout-sidebar>
  <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
    <div class="spinner"></div>
  </div>
  <div v-else class="page-wrapper">
    <div class="content container-fluid">
      <div class="page-header">
        <br />
        <div class="content-page-header d-flex justify-content-between">
          <div>
            <h5>{{ $t("Report") }}</h5>
          </div>
          <div>
            <button class="btn btn-success me-3 btn-sm" @click="exportReportPesan()">
              <i class="fa fa-file-excel"></i> Export Pesan
            </button>
            <!-- <button class="btn btn-danger me-3 btn-sm">
                            <i class="fa fa-pause"></i> Pause Pesan
                        </button>
                        <button class="btn btn-info btn-sm">
                            <i class="fa fa-play"></i> Proses Pesan
                        </button> -->
          </div>
        </div>
      </div>
      <br />
      <div>
        <div class="row mb-4">
          <!-- Card for Devices -->
          <div class="col-xl-4 col-12">
            <div class="card">
              <div class="card-body">
                <div class="dash-widget-header">
                  <span class="dash-widget-icon bg-1">
                    <i class="fas fa-bell"></i>
                  </span>
                  <div class="dash-count">
                    <div class="dash-title">Pesan Pending</div>
                    <div class="dash-counts">
                      <p>{{ pendingCount }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-12">
            <div class="card">
              <div class="card-body">
                <div class="dash-widget-header">
                  <span class="dash-widget-icon bg-3">
                    <i class="fas fa-check"></i>
                  </span>
                  <div class="dash-count">
                    <div class="dash-title">Pesan Sukses</div>
                    <div class="dash-counts">
                      <p>{{ successCount }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-12">
            <div class="card">
              <div class="card-body">
                <div class="dash-widget-header">
                  <span class="dash-widget-icon bg-8">
                    <i class="fas fa-xmark"></i>
                  </span>
                  <div class="dash-count">
                    <div class="dash-title">Pesan Gagal</div>
                    <div class="dash-counts">
                      <p>{{ failedCount }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <br />

      <!-- NEW: Breakdown Jalur Pengiriman -->
      <div class="row mb-4">
        <div class="col-12">
          <div class="card bg-light border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-body p-4">
              <h6 class="fw-bold mb-3 text-secondary">
                <i class="fas fa-route me-2"></i> Perbandingan Jalur Pengiriman (Sukses)
              </h6>
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="p-3 bg-white rounded-3 shadow-sm d-flex align-items-center">
                    <div class="flex-shrink-0 bg-info-subtle p-3 rounded-3 me-3">
                      <i class="fas fa-cloud text-info fs-4"></i>
                    </div>
                    <div>
                      <div class="text-muted small">Via Cloud API</div>
                      <h4 class="mb-0 fw-bold">{{ cloudSuccessCount }}</h4>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="p-3 bg-white rounded-3 shadow-sm d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success-subtle p-3 rounded-3 me-3">
                      <i class="fas fa-mobile-alt text-success fs-4"></i>
                    </div>
                    <div>
                      <div class="text-muted small">Via Mobile Agent</div>
                      <h4 class="mb-0 fw-bold">{{ mobileSuccessCount }}</h4>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div>
          <h6>Jumlah pesan ai</h6>
        </div>
        <div class="col-md-12">
          <div class="card-table">
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="date">Tanggal</label>
                    <input
                      type="date"
                      v-model="form.date"
                      class="form-control"
                      id="date"
                    />
                  </div>
                </div>
                <div class="col-md-2">
                  <div class="form-group">
                    <label for="jumlah">Jumlah</label>
                    <input
                      type="text"
                      class="form-control"
                      v-model="form.total"
                      readonly
                      id="jumlah"
                    />
                  </div>
                </div>
              </div>
              <br />
              <div class="table-responsive"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Reports Guide Section -->
      <div class="row mt-5 mb-4">
        <div class="col-12">
          <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
            <div class="card-header bg-white border-0 pt-4 px-4">
              <h5 class="fw-bold mb-0 text-primary">
                <i class="fas fa-chart-line me-2"></i> Mengenal Halaman Laporan
              </h5>
              <p class="text-muted small mt-1">Pantau kinerja pengiriman pesan dan aktivitas AI Anda</p>
            </div>
            <div class="card-body px-4 pb-4">
              <div class="row g-4">
                <!-- Guide 1: Message Status -->
                <div class="col-md-6 col-lg-3">
                  <div class="p-3 rounded-4 h-100" style="background: rgba(59, 130, 246, 0.05); border: 1px dashed rgba(59, 130, 246, 0.2);">
                    <h6 class="fw-bold mb-2">Status Pesan</h6>
                    <p class="small text-muted mb-0">
                      <strong>Pending:</strong> Menunggu antrian. <br>
                      <strong>Sukses:</strong> Berhasil terkirim ke WhatsApp. <br>
                      <strong>Gagal:</strong> Terjadi kendala (wa mati/nomor tidak valid).
                    </p>
                  </div>
                </div>
                <!-- Guide 2: AI Activity -->
                <div class="col-md-6 col-lg-3">
                  <div class="p-3 rounded-4 h-100" style="background: rgba(139, 92, 246, 0.05); border: 1px dashed rgba(139, 92, 246, 0.2);">
                    <h6 class="fw-bold mb-2">Jumlah Pesan AI</h6>
                    <p class="small text-muted mb-0">
                      Fitur ini menunjukkan berapa banyak pesan yang dijawab secara otomatis oleh AI pada tanggal tertentu. Pilih tanggal untuk melihat statistiknya.
                    </p>
                  </div>
                </div>
                <!-- Guide 3: Data Export -->
                <div class="col-md-6 col-lg-3">
                  <div class="p-3 rounded-4 h-100" style="background: rgba(16, 185, 129, 0.05); border: 1px dashed rgba(16, 185, 129, 0.2);">
                    <h6 class="fw-bold mb-2">Ekspor Riwayat</h6>
                    <p class="small text-muted mb-0">
                      Gunakan tombol <strong>Export Pesan</strong> untuk mendownload semua riwayat pesan ke file Excel untuk keperluan arsip atau audit bisnis Bapak.
                    </p>
                  </div>
                </div>
                <!-- Guide 4: Optimization -->
                <div class="col-md-6 col-lg-3">
                  <div class="p-3 rounded-4 h-100" style="background: rgba(245, 158, 11, 0.05); border: 1px dashed rgba(245, 158, 11, 0.2);">
                    <h6 class="fw-bold mb-2">Analisa Kinerja</h6>
                    <p class="small text-muted mb-0">
                      Pantau perbandingan Pesan Sukses vs Gagal. Jika angka gagal tinggi, pastikan HP Bapak selalu terkoneksi internet & baterai mencukupi.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<style>
.spinner {
  border: 8px solid #eaeaea;

  border-top: 8px solid #0564a3;

  border-radius: 50%;
  width: 50px;
  height: 50px;
  animation: spin 1s linear infinite;
}

th.ant-table-cell {
  text-align: center !important;
}

.ant-select-selector {
  padding: 0px 10px !important;
}
</style>
