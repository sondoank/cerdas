<script setup>
import { ref } from "vue";
import { Inertia } from "@inertiajs/inertia";
import { useForm } from "@inertiajs/vue3";
import Swal from 'sweetalert2';

const props = defineProps({
    apiKeys: Array
});

const showModal = ref(false);

const form = useForm({
    name: "",
});

const openCreateModal = () => {
    form.reset();
    showModal.value = true;
};

const submit = () => {
    form.post("/developer", {
        onSuccess: () => {
            showModal.value = false;
            Swal.fire('Success', 'API Key berhasil dibuat', 'success');
        }
    });
};

const deleteKey = (id) => {
    Swal.fire({
        title: "Hapus API Key?",
        text: "Koneksi aplikasi luar yang menggunakan key ini akan terputus!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        confirmButtonText: "Ya, Hapus!"
    }).then((result) => {
        if (result.isConfirmed) {
            Inertia.delete(`/developer/${id}`, {
                onSuccess: () => Swal.fire('Deleted!', 'API Key telah dihapus.', 'success')
            });
        }
    });
};

const copyToClipboard = (text) => {
    navigator.clipboard.writeText(text);
    Swal.fire({
        title: 'Copied!',
        text: 'API Key berhasil disalin ke clipboard.',
        icon: 'success',
        timer: 1500,
        showConfirmButton: false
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
                    <h3 class="page-title text-2xl font-bold text-gray-800">Developer API & Webhook</h3>
                    <p class="text-gray-500">Integrasikan kekuatan AI AiWhat ke dalam aplikasi atau website Anda sendiri.</p>
                </div>
                <div class="col-auto">
                    <button @click="openCreateModal" class="btn btn-dark d-flex align-items-center gap-2 rounded-pill px-4">
                        <i class="feather feather-plus"></i>
                        Generate New API Key
                    </button>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-2xl overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 text-gray-600 fw-bold small">NAMA KONEKSI</th>
                                    <th class="py-3 text-gray-600 fw-bold small">API KEY</th>
                                    <th class="py-3 text-gray-600 fw-bold small">TERAKHIR DIGUNAKAN</th>
                                    <th class="py-3 text-gray-600 fw-bold small text-end pe-4">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="key in apiKeys" :key="key.id">
                                    <td class="ps-4 fw-medium">{{ key.name }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <code class="bg-gray-100 px-2 py-1 rounded text-primary">{{ key.api_key.substring(0, 10) + '...' + key.api_key.substring(35) }}</code>
                                            <button @click="copyToClipboard(key.api_key)" class="btn btn-sm btn-light p-1">
                                                <i class="feather feather-copy" style="font-size: 12px;"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="text-muted small">{{ key.last_used_at || 'Belum pernah' }}</td>
                                    <td class="text-end pe-4">
                                        <button @click="deleteKey(key.id)" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                            <i class="feather feather-trash-2 me-1"></i> Revoke
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="apiKeys.length === 0">
                                    <td colspan="4" class="text-center py-5 text-gray-400 italic">
                                        Anda belum memiliki API Key aktif.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Documentation Preview -->
            <div class="mt-5">
                <h5 class="fw-bold mb-3">API Documentation (v1)</h5>
                <div class="card border-0 shadow-sm rounded-2xl bg-gray-900 text-white">
                    <div class="card-body p-4">
                        <div class="mb-4">
                            <span class="badge bg-success me-2">POST</span>
                            <code>https://aiwhat.in/api/v1/ai/chat</code>
                        </div>
                        
                        <p class="small text-gray-400 mb-2">Headers:</p>
                        <pre class="bg-gray-800 p-3 rounded-lg text-xs">
X-API-KEY: your_api_key_here
Content-Type: application/json</pre>

                        <p class="small text-gray-400 mb-2 mt-3">Body (JSON):</p>
                        <pre class="bg-gray-800 p-3 rounded-lg text-xs">
{
  "message": "Halo, siapa kamu?",
  "phone": "628xxx", // unique user id / session
  "device_id": 1,    // your device id
  "push_name": "John" // optional
}</pre>

                        <p class="small text-gray-400 mb-2 mt-3">Response:</p>
                        <pre class="bg-gray-800 p-3 rounded-lg text-xs">
{
  "status": "success",
  "reply": "Halo John! Saya asisten AI dari AiWhat...",
  "provider": "gemini"
}</pre>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create Modal -->
        <div v-if="showModal" class="modal-backdrop-custom d-flex align-items-center justify-content-center">
            <div class="modal-content-custom bg-white p-5 rounded-3xl shadow-2xl max-w-md w-full mx-4">
                <h4 class="fw-bold mb-4">Generate New API Key</h4>
                <form @submit.prevent="submit">
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-gray-600">Nama Aplikasi / Label</label>
                        <input v-model="form.name" type="text" class="form-control rounded-pill" placeholder="Contoh: My SaaS Website" required />
                        <p class="text-muted x-small mt-2 px-2">Label ini hanya untuk mempermudah Anda mengidentifikasi penggunaan key.</p>
                    </div>

                    <div class="d-flex gap-3 mt-5">
                        <button type="button" @click="showModal = false" class="btn btn-light rounded-pill flex-fill">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill flex-fill" :disabled="form.processing">
                            {{ form.processing ? 'Generating...' : 'Confirm & Generate' }}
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
.rounded-2xl { border-radius: 1rem; }
.rounded-3xl { border-radius: 1.5rem; }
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
.x-small { font-size: 11px; }
pre { margin-bottom: 0; }
</style>
