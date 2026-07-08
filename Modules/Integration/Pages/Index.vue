<script setup>
import { ref, reactive } from "vue";
import { Inertia } from "@inertiajs/inertia";
import { useForm } from "@inertiajs/vue3";
import Swal from 'sweetalert2';

const props = defineProps({
    integrations: Array
});

const showModal = ref(false);
const editingIntegration = ref(null);

const form = useForm({
    name: "",
    type: "google_sheets",
    config: {
        webhook_url: "",
    }
});

const openCreateModal = () => {
    editingIntegration.value = null;
    form.reset();
    showModal.value = true;
};

const editIntegration = (integration) => {
    editingIntegration.value = integration;
    form.name = integration.name;
    form.type = integration.type;
    form.config = { ...integration.config };
    showModal.value = true;
};

const copyScript = () => {
    const code = `function doPost(e) {
  var sheet = SpreadsheetApp.getActiveSpreadsheet().getActiveSheet();
  var data = JSON.parse(e.postData.contents);
  sheet.appendRow([new Date(), data.name, data.phone, data.message, data.ai_response]);
  return ContentService.createTextOutput("Success");
}`;
    navigator.clipboard.writeText(code);
    Swal.fire({
        title: 'Copied!',
        text: 'Kode berhasil disalin. Silakan paste di Apps Script.',
        icon: 'success',
        timer: 1500,
        showConfirmButton: false
    });
};

const submit = () => {
    if (editingIntegration.value) {
        form.put(`/integration/${editingIntegration.value.id}`, {
            onSuccess: () => {
                showModal.value = false;
                Swal.fire('Success', 'Integrasi berhasil diperbarui', 'success');
            }
        });
    } else {
        form.post("/integration", {
            onSuccess: () => {
                showModal.value = false;
                Swal.fire('Success', 'Integrasi berhasil ditambahkan', 'success');
            }
        });
    }
};

const deleteIntegration = (id) => {
    Swal.fire({
        title: "Hapus Integrasi?",
        text: "Anda tidak dapat mengembalikan ini!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        confirmButtonText: "Ya, Hapus!"
    }).then((result) => {
        if (result.isConfirmed) {
            Inertia.delete(`/integration/${id}`, {
                onSuccess: () => Swal.fire('Deleted!', 'Integrasi telah dihapus.', 'success')
            });
        }
    });
};
</script>

<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper">
        <div class="content mt-4">
            <div class="row items-center mb-4">
                <div class="col">
                    <h3 class="page-title text-2xl font-bold text-gray-800">Automasi & Integrasi</h3>
                    <p class="text-gray-500">Hubungkan AiWhat dengan aplikasi favorit kamu untuk alur kerja otomatis.</p>
                </div>
                <div class="col-auto">
                    <button @click="openCreateModal" class="btn btn-primary d-flex align-items-center gap-2">
                        <i class="feather feather-plus"></i>
                        Tambah Integrasi
                    </button>
                </div>
            </div>

            <div class="row g-4">
                <!-- Google Sheets Card (Preset) -->
                <div v-for="integration in integrations" :key="integration.id" class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm hover-card">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <div class="integration-icon bg-green-100 text-green-600 p-3 rounded-xl">
                                    <i class="feather feather-file-text text-2xl"></i>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" :checked="integration.is_active" @change="() => integration.is_active = !integration.is_active">
                                </div>
                            </div>
                            <h5 class="fw-bold mb-1">{{ integration.name }}</h5>
                            <span class="badge bg-light text-dark mb-3">Google Sheets</span>
                            <p class="text-muted small mb-4">Otomatis simpan prospek ke Google Sheets saat AI mendeteksi minat beli.</p>
                            
                            <div class="d-flex gap-2">
                                <button @click="editIntegration(integration)" class="btn btn-outline-primary btn-sm flex-fill">Edit Setup</button>
                                <button @click="deleteIntegration(integration.id)" class="btn btn-outline-danger btn-sm">
                                    <i class="feather feather-trash-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- Empty State if no integrations -->
            <div v-if="integrations.length === 0" class="col-12 text-center py-5 mb-5">
                <div class="empty-state-icon mb-3">
                    <i class="feather feather-link-2 text-5xl text-gray-300"></i>
                </div>
                <h4 class="text-gray-600">Belum ada integrasi aktif</h4>
                <p class="text-gray-400">Mulailah dengan menghubungkan Google Sheets untuk menangkap lead secara otomatis.</p>
            </div>
        </div> <!-- End of cards row g-4 -->

        <!-- Detailed Explanation Section (Consistent with ADS) -->
        <div class="row mt-5 mb-5 pb-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                    <div class="card-header bg-light border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0 text-primary">
                            <i class="fas fa-plug me-2"></i>Mengenal Automasi & Integrasi
                        </h5>
                        <p class="text-muted small mt-1">Sambungkan data asisten AI kamu dengan ribuan aplikasi lainnya</p>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <p class="text-muted mb-4">Fitur Integrasi memungkinkan AI untuk mengirimkan data secara real-time ke aplikasi luar setiap kali ada aksi tertentu (seperti deteksi minat beli). Ini membantu kamu mengotomatiskan pencatatan data tanpa report manual.</p>
                        
                        <div class="row g-4">
                            <!-- Step 1 -->
                            <div class="col-md-6 col-lg-3">
                                <div class="p-3 rounded-4 h-100" style="background: rgba(59, 130, 246, 0.05); border: 1px dashed rgba(59, 130, 246, 0.2);">
                                    <div class="d-flex align-items-center mb-3 text-primary">
                                        <i class="fas fa-robot fa-lg me-2"></i>
                                        <h6 class="fw-bold mb-0">Google Sheets</h6>
                                    </div>
                                    <p class="small text-muted mb-0">
                                        Integrasi paling populer. Semua data lead (Nama, HP, Pesan) akan otomatis masuk ke baris baru di spreadsheet kamu. Sangat cocok untuk tim admin.
                                    </p>
                                </div>
                            </div>
                            <!-- Step 2 -->
                            <div class="col-md-6 col-lg-3">
                                <div class="p-3 rounded-4 h-100" style="background: rgba(16, 185, 129, 0.05); border: 1px dashed rgba(16, 185, 129, 0.2);">
                                    <div class="d-flex align-items-center mb-3 text-success">
                                        <i class="fas fa-bolt fa-lg me-2"></i>
                                        <h6 class="fw-bold mb-0">Cara Kerja</h6>
                                    </div>
                                    <p class="small text-muted mb-0">
                                        Sistem menggunakan <strong>Webhook</strong>. Saat AI mengidentifikasi pesan penting, sistem akan "menembak" data tersebut ke URL Webhook yang kamu daftarkan.
                                    </p>
                                </div>
                            </div>
                            <!-- Step 3 -->
                            <div class="col-md-6 col-lg-3">
                                <div class="p-3 rounded-4 h-100" style="background: rgba(139, 92, 246, 0.05); border: 1px dashed rgba(139, 92, 246, 0.2);">
                                    <div class="d-flex align-items-center mb-3 text-purple" style="color: #8b5cf6;">
                                        <i class="fas fa-code fa-lg me-2"></i>
                                        <h6 class="fw-bold mb-0">Apps Script</h6>
                                    </div>
                                    <p class="small text-muted mb-0">
                                        Untuk Google Sheets, kamu perlu sedikit kode "Apps Script". Tenang, kami sudah sediakan kodenya, tinggal <strong>copy-paste</strong> saja saat setting modal.
                                    </p>
                                </div>
                            </div>
                            <!-- Step 4 -->
                            <div class="col-md-6 col-lg-3">
                                <div class="p-3 rounded-4 h-100" style="background: rgba(245, 158, 11, 0.05); border: 1px dashed rgba(245, 158, 11, 0.2);">
                                    <div class="d-flex align-items-center mb-3 text-warning">
                                        <i class="fas fa-sync fa-lg me-2"></i>
                                        <h6 class="fw-bold mb-0">Otomatisasi Lanjut</h6>
                                    </div>
                                    <p class="small text-muted mb-0">
                                        Setelah data masuk ke Sheets, kamu bisa hubungkan lagi ke Zapier, Make.com, atau sistem internal perusahaanmu untuk alur kerja yang lebih kompleks.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 p-3 rounded-3 bg-light border-start border-primary border-4">
                            <p class="small mb-0"><strong>Tips:</strong> Daftarkan URL Webhook yang valid dan pastikan status integrasi dalam keadaan <strong>Aktif</strong> agar data terkirim tanpa kendala.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End of content mt-4 -->

        <!-- Create/Edit Modal -->
        <div v-if="showModal" class="modal-backdrop-custom d-flex align-items-center justify-content-center">
            <div class="modal-content-custom bg-white p-5 rounded-3xl shadow-2xl max-w-md w-full mx-4">
                <h4 class="fw-bold mb-4">{{ editingIntegration ? 'Edit Integrasi' : 'Tambah Integrasi Baru' }}</h4>
                <form @submit.prevent="submit">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-gray-600">Nama Integrasi</label>
                        <input v-model="form.name" type="text" class="form-control rounded-pill" placeholder="Contoh: Lead Jualan Kopi" required />
                    </div>
                    
                    <div v-if="form.type === 'google_sheets'">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-gray-600">Google Sheets Webhook URL</label>
                            <input v-model="form.config.webhook_url" type="text" class="form-control rounded-pill" placeholder="https://script.google.com/macros/s/.../exec" required />
                            <div class="alert alert-info border-0 rounded-2xl mt-4 p-4 shadow-sm">
                                <h6 class="fw-bold mb-2"><i class="feather feather-help-circle me-2"></i>Cara Setup:</h6>
                                <ol class="ps-3 mb-0 x-small" style="line-height: 1.6;">
                                    <li>Buka Google Sheets Anda.</li>
                                    <li>Klik <b>Extensions > Apps Script</b>.</li>
                                    <li>Hapus semua kode, lalu paste kode berikut:
                                        <div class="mt-2 position-relative">
                                            <pre class="bg-gray-900 text-green-400 p-2 rounded-lg mb-0 text-xs overflow-x-auto" style="max-height: 100px;">
function doPost(e) {
  var sheet = SpreadsheetApp.getActiveSpreadsheet().getActiveSheet();
  var data = JSON.parse(e.postData.contents);
  sheet.appendRow([new Date(), data.name, data.phone, data.message, data.ai_response]);
  return ContentService.createTextOutput("Success");
}</pre>
                                            <button type="button" @click="copyScript" class="btn btn-dark btn-sm rounded-pill position-absolute top-0 end-0 m-1" style="font-size: 10px;">Copy</button>
                                        </div>
                                    </li>
                                    <li>Klik <b>Deploy > New Deployment</b>.</li>
                                    <li>Pilih type <b>Web App</b>, set <i>Who has access</i> ke <b>Anyone</b>.</li>
                                    <li>Copy <b>Web App URL</b> dan paste ke kolom di atas.</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mt-5">
                        <button type="button" @click="showModal = false" class="btn btn-light rounded-pill flex-fill">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill flex-fill" :disabled="form.processing">
                            {{ form.processing ? 'Menyimpan...' : 'Simpan Integrasi' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>
.page-wrapper {
    margin-left: 250px;
    padding: 20px;
    background: #f8fafc;
    min-height: 100vh;
}
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}
.modal-backdrop-custom {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    z-index: 9999;
}
.modal-content-custom {
    animation: scaleIn 0.3s ease-out;
}
@keyframes scaleIn {
    from { transform: scale(0.9); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}
.rounded-3xl { border-radius: 1.5rem; }
.rounded-xl { border-radius: 1rem; }
.x-small { font-size: 11px; }
</style>
