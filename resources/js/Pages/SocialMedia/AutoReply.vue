<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">Auto-Reply Komentar</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">Sosial Media</li>
                            <li class="breadcrumb-item active">Auto-Reply</li>
                        </ul>
                    </div>
                    <div class="col-auto d-flex gap-2">
                        <button @click="showAddModal" class="btn btn-primary rounded-pill px-4">
                            <i class="fas fa-plus me-1"></i> Tambah Aturan
                        </button>
                        <div class="d-none d-md-block">
                            <a :href="route('sm_panel.index')" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Webhook Info Alert (Super Admin Only) -->
            <div v-if="isSuperAdmin" class="alert alert-info border-0 shadow-sm rounded-4 mb-4">
                <div class="d-flex">
                    <div class="me-3">
                        <i class="fas fa-info-circle fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Informasi Webhook Facebook</h6>
                        <p class="mb-2 small">Untuk mengaktifkan auto-reply otomatis, pastikan Webhook URL berikut sudah terdaftar di Facebook Developer App Anda:</p>
                        <code class="bg-white p-2 rounded d-block user-select-all mb-0">{{ webhookUrl }}</code>
                    </div>
                </div>
            </div>

            <!-- Rules List -->
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-0">
                            <div class="table-responsive" v-if="rules.length > 0">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="px-4">Platform</th>
                                            <th>Trigger</th>
                                            <th>Template Balasan</th>
                                            <th>Fitur AI</th>
                                            <th>Status</th>
                                            <th class="px-4 text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="rule in rules" :key="rule.id" class="border-bottom">
                                            <td class="px-4">
                                                <span class="badge bg-light text-dark border">
                                                    <i :class="getPlatformIcon(rule.platform)" class="me-1"></i> {{ rule.platform }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="small fw-medium">{{ rule.trigger_type.toUpperCase() }}</div>
                                                <div class="text-muted small" v-if="rule.trigger_value">"{{ rule.trigger_value }}"</div>
                                            </td>
                                            <td>
                                                <div class="text-truncate-2 small" style="max-width: 300px;">{{ rule.reply_template }}</div>
                                            </td>
                                            <td>
                                                <span :class="['badge rounded-pill', rule.use_ai ? 'bg-success-light text-success' : 'bg-light text-muted']">
                                                    {{ rule.use_ai ? 'Aktif' : 'Non-aktif' }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" :checked="rule.is_active" @change="toggleRule(rule)">
                                                </div>
                                            </td>
                                            <td class="px-4 text-end">
                                                <div class="btn-group">
                                                    <button @click="editRule(rule)" class="btn btn-sm btn-outline-primary rounded-circle btn-icon me-1 shadow-sm">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button @click="deleteRule(rule.id)" class="btn btn-sm btn-outline-danger rounded-circle btn-icon shadow-sm">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div v-else class="text-center py-5">
                                <div class="mb-3 text-muted opacity-25">
                                    <i class="fas fa-robot fa-4x"></i>
                                </div>
                                <h5 class="text-muted">Belum ada aturan auto-reply</h5>
                                <p class="text-muted small">Buat aturan pertama Anda untuk membalas komentar secara otomatis.</p>
                                <button @click="showAddModal" class="btn btn-primary btn-sm rounded-pill px-4 mt-2">
                                    Tambah Aturan Baru
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rule Modal -->
    <div class="modal fade" id="ruleModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0 px-4 pt-4">
                    <h5 class="modal-title fw-bold">{{ isEditing ? 'Edit Aturan' : 'Tambah Aturan Baru' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <form @submit.prevent="submitForm">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Platform</label>
                            <select v-model="form.platform" class="form-select rounded-3 shadow-none border-light-subtle">
                                <option value="facebook">Facebook</option>
                                <option value="instagram">Instagram</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small">Tipe Trigger</label>
                                <select v-model="form.trigger_type" class="form-select rounded-3 shadow-none border-light-subtle">
                                    <option value="all">Semua Komentar</option>
                                    <option value="keyword">Kata Kunci</option>
                                    <option value="sentiment">Sentimen</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3" v-if="form.trigger_type !== 'all'">
                                <label class="form-label fw-bold small">{{ form.trigger_type === 'keyword' ? 'Kata Kunci' : 'Sentimen' }}</label>
                                <input v-if="form.trigger_type === 'keyword'" v-model="form.trigger_value" type="text" class="form-control rounded-3 shadow-none border-light-subtle" placeholder="e.g. harga, minat">
                                <select v-else v-model="form.trigger_value" class="form-select rounded-3 shadow-none border-light-subtle">
                                    <option value="positive">Positif</option>
                                    <option value="negative">Negatif</option>
                                    <option value="neutral">Netral</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Template Balasan</label>
                            <textarea v-model="form.reply_template" class="form-control rounded-3 shadow-none border-light-subtle" rows="3" placeholder="Gunakan {name} untuk memanggil nama pengirim"></textarea>
                        </div>
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" v-model="form.use_ai" id="useAiSwitch">
                                <label class="form-check-label fw-medium small" for="useAiSwitch">Gunakan AI untuk balasan lebih natural</label>
                            </div>
                            <div class="text-muted small mt-1 ms-4" v-if="form.use_ai">
                                <i class="fas fa-magic me-1"></i> AI akan menyesuaikan balasan berdasarkan konteks komentar.
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary rounded-pill py-2" :disabled="form.processing">
                                {{ isEditing ? 'Simpan Perubahan' : 'Simpan Aturan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref, computed } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import * as bootstrap from 'bootstrap';

const props = defineProps({
    rules: Array,
    isSuperAdmin: Boolean
});

const webhookUrl = computed(() => window.location.origin + '/webhook/facebook');

const isEditing = ref(false);
const editingId = ref(null);

const form = useForm({
    platform: 'facebook',
    trigger_type: 'all',
    trigger_value: '',
    reply_template: 'Halo {name}, terima kasih atas komentarnya!',
    use_ai: false,
    processing: false
});

const showAddModal = () => {
    isEditing.value = false;
    form.reset();
    const modalElement = document.getElementById('ruleModal');
    if (modalElement) {
        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        modal.show();
    }
};

const editRule = (rule) => {
    isEditing.value = true;
    editingId.value = rule.id;
    form.platform = rule.platform;
    form.trigger_type = rule.trigger_type;
    form.trigger_value = rule.trigger_value;
    form.reply_template = rule.reply_template;
    form.use_ai = rule.use_ai;
    
    const modalElement = document.getElementById('ruleModal');
    if (modalElement) {
        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        modal.show();
    }
};

const submitForm = () => {
    if (isEditing.value) {
        form.put(route('sm_panel.auto-reply.update', editingId.value), {
            onSuccess: () => {
                const modalElement = document.getElementById('ruleModal');
                if (modalElement) {
                    bootstrap.Modal.getInstance(modalElement).hide();
                }
                Swal.fire('Berhasil', 'Aturan berhasil diperbarui', 'success');
            }
        });
    } else {
        form.post(route('sm_panel.auto-reply.store'), {
            onSuccess: () => {
                const modalElement = document.getElementById('ruleModal');
                if (modalElement) {
                    bootstrap.Modal.getInstance(modalElement).hide();
                }
                Swal.fire('Berhasil', 'Aturan berhasil disimpan', 'success');
            }
        });
    }
};

const deleteRule = (id) => {
    Swal.fire({
        title: 'Hapus Aturan?',
        text: 'Tindakan ini tidak dapat dibatalkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('sm_panel.auto-reply.destroy', id), {
                onSuccess: () => Swal.fire('Berhasil', 'Aturan telah dihapus', 'success')
            });
        }
    });
};

const toggleRule = (rule) => {
    router.post(route('sm_panel.auto-reply.toggle', rule.id), {}, {
        onSuccess: () => Swal.fire('Berhasil', 'Status aturan diperbarui', 'success'),
        preserveScroll: true
    });
};

const getPlatformIcon = (platform) => {
    const icons = {
        'facebook': 'fab fa-facebook',
        'instagram': 'fab fa-instagram'
    };
    return icons[platform] || 'fas fa-share-alt';
};
</script>

<style scoped>
.text-gradient {
    background: linear-gradient(45deg, #2563eb, #7c3aed);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}

.text-truncate-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.btn-icon {
    width: 32px;
    height: 32px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.bg-primary-light { background-color: rgba(37, 99, 235, 0.1); }
.bg-success-light { background-color: rgba(16, 185, 129, 0.1); }

.rounded-4 {
    border-radius: 1rem !important;
}

.form-check-input:checked {
    background-color: #2563eb;
    border-color: #2563eb;
}
</style>
