<template>
    <MainLayout></MainLayout>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper dashboard-modern">
        <div class="content container-fluid">

            <!-- Page Header -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">
                            <i class="fa-brands fa-zoom me-2"></i>Kelola Training Zoom
                        </h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">Dashboard</li>
                            <li class="breadcrumb-item active">Training Zoom</li>
                        </ul>
                    </div>
                    <div class="col-auto">
                        <a href="/training-zoom" target="_blank" class="btn btn-outline-primary me-2 rounded-pill px-4">
                            <i class="fa-solid fa-eye me-1"></i> Lihat Halaman Publik
                        </a>
                        <button class="btn btn-primary rounded-pill px-4" @click="openAddModal">
                            <i class="fa-solid fa-plus me-1"></i> Tambah Training
                        </button>
                    </div>
                </div>
            </div>

            <!-- Flash Message -->
            <div v-if="flashMessage" class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ flashMessage }}
                <button type="button" class="btn-close" @click="flashMessage = null"></button>
            </div>

            <!-- Sessions Table -->
            <div class="card modern-table-card shadow-sm border-0">
                <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold mb-0">
                        <i class="fa-solid fa-calendar-check me-2 text-primary"></i>
                        Daftar Jadwal Training
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div v-if="sessions && sessions.length > 0" class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr class="text-muted small" style="font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;">
                                    <th style="width: 40px;">#</th>
                                    <th>Judul Training</th>
                                    <th style="width: 180px;">Jadwal</th>
                                    <th style="width: 90px; text-align:center;">Durasi</th>
                                    <th style="width: 100px; text-align:center;">Status</th>
                                    <th style="width: 160px; text-align:center;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(session, idx) in sessions" :key="session.id">
                                    <td class="text-muted fw-bold">{{ idx + 1 }}</td>
                                    <td>
                                        <div class="fw-bold mb-1">{{ session.title }}</div>
                                        <small class="text-muted" style="font-size: 0.78rem;">
                                            <i class="fa-solid fa-user-tie me-1"></i>{{ session.host_name || 'Tim AIWhat' }}
                                        </small>
                                        <div class="mt-1">
                                            <a :href="session.zoom_link" target="_blank" class="badge bg-soft-primary text-primary border" style="font-size: 0.7rem; text-decoration: none; font-weight: 500;">
                                                <i class="fa-solid fa-link me-1"></i>Zoom Link
                                            </a>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold" style="font-size: 0.85rem;">{{ formatDate(session.scheduled_at) }}</div>
                                        <small class="text-muted" style="font-size: 0.75rem;">
                                            {{ formatTime(session.scheduled_at) }} WIB
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark border" style="font-size: 0.78rem;">
                                            {{ session.duration_minutes }} menit
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span v-if="session.is_active" class="badge bg-soft-success text-success rounded-pill px-3 py-2" style="font-size: 0.78rem;">
                                            <i class="fa-solid fa-circle me-1" style="font-size: 0.5rem;"></i> Aktif
                                        </span>
                                        <span v-else class="badge bg-soft-secondary text-secondary rounded-pill px-3 py-2" style="font-size: 0.78rem;">
                                            <i class="fa-solid fa-circle me-1" style="font-size: 0.5rem;"></i> Nonaktif
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex gap-2 justify-content-center">
                                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3" @click="openEditModal(session)" title="Edit">
                                                <i class="fa-solid fa-pen"></i>
                                            </button>
                                            <button class="btn btn-sm rounded-pill px-3" :class="session.is_active ? 'btn-outline-warning' : 'btn-outline-success'" @click="toggleSession(session.id)" :title="session.is_active ? 'Nonaktifkan' : 'Aktifkan'">
                                                <i :class="session.is_active ? 'fa-solid fa-pause' : 'fa-solid fa-play'"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger rounded-pill px-3" @click="deleteSession(session.id, session.title)" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div v-else class="text-center py-5">
                        <i class="fa-solid fa-calendar-xmark mb-3" style="font-size: 3rem; color: #d1d5db;"></i>
                        <h6 class="fw-bold text-muted mb-2">Belum ada training terjadwal</h6>
                        <p class="text-muted small mb-3">Klik tombol "Tambah Training" untuk membuat jadwal training baru.</p>
                        <button class="btn btn-primary rounded-pill px-4" @click="openAddModal">
                            <i class="fa-solid fa-plus me-1"></i> Tambah Training Pertama
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ MODAL FORM ============ -->
    <div class="modal fade" id="sessionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="fw-bold">
                        <i class="fa-brands fa-zoom me-2 text-primary"></i>
                        {{ isEditing ? 'Edit Training' : 'Tambah Training Baru' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4 pb-4">
                    <form @submit.prevent="submitForm">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Judul Training <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" v-model="form.title" placeholder="cth: Training Optimasi WhatsApp Marketing" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Deskripsi Singkat</label>
                                <textarea class="form-control" v-model="form.description" rows="3" placeholder="Jelaskan apa yang akan dipelajari peserta..."></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Link Zoom <span class="text-danger">*</span></label>
                                <input type="url" class="form-control" v-model="form.zoom_link" placeholder="https://us06web.zoom.us/j/xxxxx?pwd=xxxxx" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Meeting ID (opsional)</label>
                                <input type="text" class="form-control" v-model="form.zoom_meeting_id" placeholder="cth: 850 1234 5678">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Password Meeting (opsional)</label>
                                <input type="text" class="form-control" v-model="form.zoom_password" placeholder="cth: aiwhat2024">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Tanggal & Waktu <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" v-model="form.scheduled_at" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold small">Durasi (menit)</label>
                                <input type="number" class="form-control" v-model="form.duration_minutes" min="15" max="480" placeholder="90">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold small">Status</label>
                                <select class="form-select" v-model="form.is_active">
                                    <option :value="true">Aktif</option>
                                    <option :value="false">Nonaktif</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Nama Host / Instruktur</label>
                                <input type="text" class="form-control" v-model="form.host_name" placeholder="cth: Budi Santoso — Head of Marketing AIWhat">
                            </div>
                        </div>

                        <div class="d-flex gap-2 justify-content-end mt-4">
                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold" :disabled="isSubmitting">
                                <span v-if="isSubmitting" class="spinner-border spinner-border-sm me-2"></span>
                                {{ isEditing ? 'Simpan Perubahan' : 'Tambah Training' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ CONFIRM DELETE MODAL ============ -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 shadow-lg text-center" style="border-radius: 20px; padding: 24px;">
                <div style="font-size: 2.5rem; margin-bottom: 12px;">🗑️</div>
                <h6 class="fw-bold mb-2">Hapus Training?</h6>
                <p class="text-muted small mb-4">
                    Yakin ingin menghapus <strong>{{ deleteTarget.title }}</strong>? Tindakan ini tidak bisa dibatalkan.
                </p>
                <div class="d-flex gap-2 justify-content-center">
                    <button class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-danger rounded-pill px-4 fw-bold" @click="confirmDelete" :disabled="isSubmitting">
                        <span v-if="isSubmitting" class="spinner-border spinner-border-sm me-1"></span>
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import { router } from "@inertiajs/vue3";
import * as bootstrap from 'bootstrap';

export default {
    components: { MainLayout },
    props: ["sessions"],
    data() {
        return {
            isLoading: false,
            isEditing: false,
            isSubmitting: false,
            flashMessage: null,
            editingId: null,
            form: this.emptyForm(),
            deleteTarget: { id: null, title: '' },
        };
    },
    mounted() {
        router.on("start", () => { this.isLoading = true; });
        router.on("finish", () => { this.isLoading = false; });

        // Flash from Laravel
        const flash = window._inertia_flash;
        if (flash?.success) {
            this.flashMessage = flash.success;
            setTimeout(() => this.flashMessage = null, 5000);
        }
    },
    methods: {
        emptyForm() {
            return {
                title: '',
                description: '',
                zoom_link: '',
                zoom_meeting_id: '',
                zoom_password: '',
                scheduled_at: '',
                duration_minutes: 90,
                host_name: 'Tim AIWhat',
                is_active: true,
            };
        },

        openAddModal() {
            this.isEditing = false;
            this.editingId = null;
            this.form = this.emptyForm();
            this.showModal('sessionModal');
        },

        openEditModal(session) {
            this.isEditing = true;
            this.editingId = session.id;
            this.form = {
                title: session.title,
                description: session.description || '',
                zoom_link: session.zoom_link,
                zoom_meeting_id: session.zoom_meeting_id || '',
                zoom_password: session.zoom_password || '',
                scheduled_at: session.scheduled_at ? session.scheduled_at.substring(0, 16) : '',
                duration_minutes: session.duration_minutes || 90,
                host_name: session.host_name || 'Tim AIWhat',
                is_active: session.is_active,
            };
            this.showModal('sessionModal');
        },

        async submitForm() {
            this.isSubmitting = true;
            const url = this.isEditing
                ? `/admin/training-zoom/${this.editingId}`
                : '/admin/training-zoom';
            const method = this.isEditing ? 'put' : 'post';

            router[method](url, this.form, {
                onSuccess: () => {
                    this.hideModal('sessionModal');
                    this.flashMessage = this.isEditing ? 'Training berhasil diperbarui!' : 'Training berhasil ditambahkan!';
                    setTimeout(() => this.flashMessage = null, 5000);
                },
                onFinish: () => { this.isSubmitting = false; },
            });
        },

        deleteSession(id, title) {
            this.deleteTarget = { id, title };
            this.showModal('deleteModal');
        },

        confirmDelete() {
            this.isSubmitting = true;
            router.delete(`/admin/training-zoom/${this.deleteTarget.id}`, {
                onSuccess: () => {
                    this.hideModal('deleteModal');
                    this.flashMessage = 'Training berhasil dihapus.';
                    setTimeout(() => this.flashMessage = null, 5000);
                },
                onFinish: () => { this.isSubmitting = false; },
            });
        },

        toggleSession(id) {
            router.post(`/admin/training-zoom/${id}/toggle`, {}, {
                onSuccess: () => {
                    this.flashMessage = 'Status training diperbarui.';
                    setTimeout(() => this.flashMessage = null, 5000);
                },
            });
        },

        formatDate(dt) {
            if (!dt) return '-';
            const d = new Date(dt);
            return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
        },

        formatTime(dt) {
            if (!dt) return '-';
            const d = new Date(dt);
            return d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        },

        showModal(id) {
            const el = document.getElementById(id);
            if (el) {
                const m = bootstrap.Modal.getOrCreateInstance(el);
                m.show();
            }
        },

        hideModal(id) {
            const el = document.getElementById(id);
            if (el) {
                const m = bootstrap.Modal.getInstance(el);
                if (m) m.hide();
            }
        },
    },
};
</script>

<style scoped>
.dashboard-modern {
    background-color: #f4f7fe;
    min-height: 100vh;
}
.text-gradient {
    background: linear-gradient(45deg, #2563eb, #7c3aed);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}
.modern-table-card {
    border-radius: 20px;
}
.bg-soft-primary {
    background-color: #eff6ff;
}
.bg-soft-success {
    background-color: #dcfce7;
}
.bg-soft-secondary {
    background-color: #f1f5f9;
}
</style>
