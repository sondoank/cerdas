<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">Riwayat Postingan</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">Social Media</li>
                            <li class="breadcrumb-item active">Riwayat</li>
                        </ul>
                    </div>
                    <div class="col-auto d-none d-md-block">
                        <a :href="route('sm_panel.index')" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-3">
                    <div class="d-flex gap-2 flex-wrap">
                        <button class="btn btn-sm rounded-pill px-3" :class="currentStatus === 'all' ? 'btn-primary' : 'btn-light'" @click="filterStatus('all')">Semua</button>
                        <button class="btn btn-sm rounded-pill px-3" :class="currentStatus === 'posted' ? 'btn-success' : 'btn-light'" @click="filterStatus('posted')">Terkirim</button>
                        <button class="btn btn-sm rounded-pill px-3" :class="currentStatus === 'scheduled' ? 'btn-info' : 'btn-light'" @click="filterStatus('scheduled')">Terjadwal</button>
                        <button class="btn btn-sm rounded-pill px-3" :class="currentStatus === 'failed' ? 'btn-danger' : 'btn-light'" @click="filterStatus('failed')">Gagal</button>
                        <button class="btn btn-sm rounded-pill px-3" :class="currentStatus === 'draft' ? 'btn-secondary' : 'btn-light'" @click="filterStatus('draft')">Draft</button>
                    </div>
                </div>
            </div>

            <!-- Posts List -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div v-if="posts.data.length > 0" class="table-responsive">
                        <table class="table table-custom align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4">KONTEN & MEDIA</th>
                                    <th>PLATFORM</th>
                                    <th>STATUS</th>
                                    <th>PENJADWALAN</th>
                                    <th>PERFORMA</th>
                                    <th class="px-4 text-end">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="post in posts.data" :key="post.id">
                                    <td class="px-4 py-4" style="max-width: 350px;">
                                        <div class="d-flex gap-3 align-items-start">
                                            <div v-if="post.media_type === 'image' && post.media_urls && post.media_urls.length > 0" class="flex-shrink-0 position-relative">
                                                <img :src="post.media_urls[0]" class="rounded-4 shadow-sm border border-2 border-white thumb-hover" style="width: 60px; height: 60px; object-fit: cover;" @click="showFullMedia(post.media_urls[0])">
                                                <div class="media-type-overlay mt-1">
                                                    <i class="fas fa-image"></i>
                                                </div>
                                            </div>
                                            <div v-else-if="post.media_type === 'video'" class="flex-shrink-0 position-relative">
                                                <div class="rounded-4 bg-gradient-video d-flex align-items-center justify-content-center shadow-sm border border-2 border-white thumb-hover" style="width: 60px; height: 60px;">
                                                    <i class="fas fa-play text-white opacity-75"></i>
                                                </div>
                                                <div class="media-type-overlay mt-1">
                                                    <i class="fas fa-video"></i>
                                                </div>
                                            </div>
                                            <div v-else class="flex-shrink-0">
                                                <div class="rounded-4 bg-light d-flex align-items-center justify-content-center border border-dashed text-muted" style="width: 60px; height: 60px;">
                                                    <i class="fas fa-align-left opacity-25"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 overflow-hidden pt-1">
                                                <div class="text-truncate-2 small fw-bold text-dark mb-1" v-html="post.content"></div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span v-if="post.media_type !== 'text'" class="badge bg-soft-primary text-primary border-0 small py-1 px-2" style="font-size: 9px; letter-spacing: 0.5px;">
                                                        {{ post.media_type.toUpperCase() }}
                                                    </span>
                                                    <span class="text-muted" style="font-size: 10px;">ID: #{{ post.id }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="platform-chips">
                                            <div v-for="platform in post.platforms" :key="platform" class="platform-chip" :style="{ '--platform-color': getPlatformColor(platform) }">
                                                <i :class="getPlatformIcon(platform)"></i>
                                                <span>{{ platform }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="status-indicator" :class="post.status">
                                            <span class="dot"></span>
                                            <span class="label">{{ post.status_label }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="time-card" :class="{ 'is-scheduled': post.status === 'scheduled' }">
                                            <i class="far fa-calendar-check me-2"></i>
                                            <div class="time-details">
                                                <span class="date">{{ post.scheduled_at || post.posted_at || 'TBD' }}</span>
                                                <span class="relative">{{ post.posted_at ? 'Terkirim' : 'Direncanakan' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div v-if="post.status === 'posted'" class="engagement-stack">
                                            <div class="engagement-item" title="Engagement Total">
                                                <i class="fas fa-bolt text-warning"></i>
                                                <span class="count fw-bold">{{ post.engagement }}</span>
                                            </div>
                                            <div class="engagement-bar">
                                                <div class="bar-fill" :style="{ width: Math.min(100, (post.engagement / 500) * 100) + '%' }"></div>
                                            </div>
                                        </div>
                                        <span v-else class="text-muted opacity-50 small" style="font-style: italic;">Menunggu...</span>
                                    </td>
                                    <td class="px-4 text-end">
                                        <div class="action-buttons">
                                            <button v-if="post.status === 'scheduled' || post.status === 'draft' || post.status === 'failed'" 
                                                @click="editPost(post)" class="btn-action edit" title="Edit Postingan">
                                                <i class="fas fa-pen-nib"></i>
                                            </button>
                                            <button v-if="post.can_retry" @click="retryPost(post.id)" class="btn-action retry" title="Coba Lagi">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                            <button @click="deletePost(post.id)" class="btn-action delete" title="Hapus Permanen">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div v-else class="text-center py-5">
                        <div class="mb-3 text-muted opacity-25">
                            <i class="fas fa-newspaper fa-4x"></i>
                        </div>
                        <h5 class="text-muted">Belum ada riwayat postingan</h5>
                        <Link :href="route('sm_panel.posts.create')" class="btn btn-primary btn-sm rounded-pill px-4 mt-2">
                            Buat Postingan Pertama
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Pagination (Simple) -->
            <div v-if="posts.data.length > 0" class="mt-4 d-flex justify-content-center">
                <nav>
                    <ul class="pagination pagination-sm">
                        <li class="page-item" v-for="link in posts.links" :key="link.label" :class="{ 'active': link.active, 'disabled': !link.url }">
                            <Link class="page-link rounded-pill mx-1" :href="link.url || '#'" v-html="link.label"></Link>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editPostModal" tabindex="-1" aria-hidden="true" ref="editModalRef">
        <div class="modal-dialog modal-lg">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Edit Postingan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label fw-bold">Konten Postingan</label>
                        <textarea v-model="editForm.content" class="form-control rounded-4 shadow-sm border-light" rows="6" placeholder="Tulis konten di sini..."></textarea>
                    </div>

                    <!-- Media Section -->
                    <div class="mb-4">
                        <label class="form-label fw-bold d-flex justify-content-between">
                            <span>Lampiran Media</span>
                            <span v-if="editForm.mediaType" class="badge bg-light text-primary border px-2 py-1 small">{{ editForm.mediaType.toUpperCase() }}</span>
                        </label>
                        
                        <div v-if="editForm.mediaPreview" class="media-preview-container rounded-4 border p-2 bg-light mb-3 position-relative">
                            <img v-if="editForm.mediaType === 'image'" :src="editForm.mediaPreview" class="img-fluid rounded-4 shadow-sm" style="max-height: 250px; width: 100%; object-fit: contain;">
                            <video v-else-if="editForm.mediaType === 'video'" :src="editForm.mediaPreview" controls class="img-fluid rounded-4 shadow-sm" style="max-height: 250px; width: 100%;"></video>
                            
                            <button @click="removeEditMedia" class="btn btn-danger btn-sm rounded-circle position-absolute top-0 end-0 m-3 shadow-sm border-2 border-white" title="Hapus Media">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>

                        <div class="d-flex gap-2">
                            <button @click="$refs.editMediaInput.click()" class="btn btn-outline-primary btn-sm rounded-pill px-3 flex-grow-1" :disabled="editForm.processing">
                                <i class="fas fa-upload me-1"></i> Ganti Media
                            </button>
                            <button @click="generateEditAIImage" class="btn btn-outline-info btn-sm rounded-pill px-3 flex-grow-1" :disabled="editForm.generatingImage || editForm.processing">
                                <span v-if="editForm.generatingImage" class="spinner-border spinner-border-sm me-1"></span>
                                <i v-else class="fas fa-robot me-1"></i> Generate AI
                            </button>
                            <input type="file" ref="editMediaInput" class="d-none" @change="handleEditMedia" accept="image/*,video/*">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-bold">Waktu Penjadwalan</label>
                        <div class="input-group shadow-sm rounded-4 overflow-hidden border">
                            <span class="input-group-text bg-white border-0"><i class="far fa-clock text-primary"></i></span>
                            <input type="datetime-local" v-model="editForm.scheduled_at" class="form-control border-0 px-1">
                        </div>
                        <small class="text-muted mt-2 d-block"><i class="fas fa-info-circle me-1"></i> Biarkan kosong jika tidak ingin mengubah waktu.</small>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm" @click="updatePost" :disabled="editForm.processing">
                        <span v-if="editForm.processing" class="spinner-border spinner-border-sm me-2"></span>
                        <i v-else class="fas fa-save me-2"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Swal from 'sweetalert2';
import * as bootstrap from 'bootstrap';

const props = defineProps({
    posts: Object,
    currentStatus: String
});

const editForm = ref({
    id: null,
    content: '',
    scheduled_at: '',
    media_urls: [],
    mediaPreview: null,
    mediaFile: null,
    mediaType: 'text',
    processing: false,
    generatingImage: false
});

const editModalRef = ref(null);

const filterStatus = (status) => {
    router.visit(route('sm_panel.posts', { status: status }));
};

const getPlatformIcon = (platform) => {
    const icons = {
        'facebook': 'fab fa-facebook',
        'instagram': 'fab fa-instagram',
        'twitter': 'fab fa-twitter',
        'tiktok': 'fab fa-tiktok',
        'youtube': 'fab fa-youtube',
        'telegram': 'fab fa-telegram',
        'linkedin': 'fab fa-linkedin'
    };
    return icons[platform] || 'fas fa-share-alt';
};

const getPlatformColor = (platform) => {
    const colors = {
        'facebook': '#1877F2',
        'instagram': '#E4405F',
        'twitter': '#1DA1F2',
        'tiktok': '#000000',
        'youtube': '#FF0000',
        'telegram': '#0088CC',
        'linkedin': '#0A66C2'
    };
    return colors[platform] || '#6B7280';
};

const retryPost = (id) => {
    Swal.fire({
        title: 'Coba Kirim Ulang?',
        text: 'Sistem akan mencoba mengirim ulang postingan ini.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Kirim!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            router.post(route('sm_panel.posts.retry', id));
        }
    });
};

const deletePost = (id) => {
    Swal.fire({
        title: 'Hapus Riwayat?',
        text: 'Tindakan ini tidak dapat dibatalkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('sm_panel.posts.delete', id));
        }
    });
};

const editPost = (post) => {
    editForm.value.id = post.id;
    editForm.value.content = post.content;
    editForm.value.scheduled_at = post.raw_scheduled_at || '';
    editForm.value.media_urls = post.media_urls || [];
    editForm.value.mediaPreview = post.media_urls && post.media_urls.length > 0 ? post.media_urls[0] : null;
    editForm.value.mediaType = post.media_type || 'text';
    
    // Auto-detect media type if URLs exist but type is text
    if (editForm.value.media_urls.length > 0 && editForm.value.mediaType === 'text') {
        editForm.value.mediaType = 'image';
    }
    
    editForm.value.mediaFile = null;
    
    const modal = new bootstrap.Modal(document.getElementById('editPostModal'));
    modal.show();
};

const handleEditMedia = async (event) => {
    const file = event.target.files[0];
    if (!file) return;

    editForm.value.processing = true;
    const formData = new FormData();
    formData.append('file', file);

    try {
        const response = await fetch(route('sm_panel.upload-media'), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });

        const data = await response.json();
        if (data.success) {
            editForm.value.mediaPreview = data.url;
            editForm.value.mediaType = data.type;
            editForm.value.media_urls = [data.url];
        } else {
            throw new Error(data.error);
        }
    } catch (error) {
        Swal.fire({
            title: 'Gagal Upload',
            text: error.message,
            icon: 'error'
        });
    } finally {
        editForm.value.processing = false;
    }
};

const generateEditAIImage = async () => {
    const { value: prompt } = await Swal.fire({
        title: '🎨 Prompt Gambar AI',
        input: 'textarea',
        inputLabel: 'Deskripsikan gambar yang ingin dibuat',
        inputValue: editForm.value.content,
        showCancelButton: true,
        target: document.getElementById('editPostModal'),
        inputValidator: (value) => {
            if (!value) return 'Prompt tidak boleh kosong!';
        }
    });

    if (!prompt) return;

    editForm.value.generatingImage = true;
    try {
        const response = await fetch(route('sm_panel.ai.generate-image'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ prompt })
        });

        const data = await response.json();
        if (data.success) {
            // Use temp_url for immediate preview if available, fallback to local url
            editForm.value.mediaPreview = data.temp_url || data.url;
            editForm.value.mediaType = 'image';
            editForm.value.media_urls = [data.url];
            
            Swal.fire({
                title: '✅ Gambar Berhasil Dibuat!',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        } else {
            throw new Error(data.error);
        }
    } catch (error) {
        Swal.fire({
            title: 'Gagal Generate Gambar',
            text: error.message,
            icon: 'error'
        });
    } finally {
        editForm.value.generatingImage = false;
    }
};

const removeEditMedia = () => {
    editForm.value.mediaPreview = null;
    editForm.value.mediaType = 'text';
    editForm.value.media_urls = [];
};

const showFullMedia = (url) => {
    Swal.fire({
        imageUrl: url,
        imageAlt: 'Preview Media',
        showConfirmButton: false,
        showCloseButton: true,
        width: 'auto',
        padding: '0',
        background: 'transparent',
    });
};

const updatePost = () => {
    editForm.value.processing = true;
    router.put(route('sm_panel.posts.update', editForm.value.id), {
        content: editForm.value.content,
        scheduled_at: editForm.value.scheduled_at,
        media_urls: editForm.value.media_urls,
        media_type: editForm.value.mediaType
    }, {
        onSuccess: () => {
            editForm.value.processing = false;
            bootstrap.Modal.getInstance(document.getElementById('editPostModal')).hide();
        },
        onError: () => {
            editForm.value.processing = false;
        }
    });
};
</script>

<style scoped>
.table-custom {
    border-collapse: separate;
    border-spacing: 0 12px;
}

.table-custom thead th {
    border: none;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #94a3b8;
    padding-bottom: 0;
}

.table-custom tbody tr {
    background: white;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
    border-radius: 16px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.table-custom tbody tr:hover {
    transform: translateY(-3px) scale(1.005);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.table-custom tbody td {
    border: none;
    padding: 1.25rem 0.5rem;
}

.table-custom tbody td:first-child {
    border-top-left-radius: 16px;
    border-bottom-left-radius: 16px;
}

.table-custom tbody td:last-child {
    border-top-right-radius: 16px;
    border-bottom-right-radius: 16px;
}

.thumb-hover {
    cursor: zoom-in;
    transition: all 0.2s;
}

.thumb-hover:hover {
    transform: scale(1.1);
}

.media-type-overlay {
    position: absolute;
    bottom: -5px;
    right: -5px;
    background: white;
    width: 20px;
    height: 20px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    color: #2563eb;
}

.bg-gradient-video {
    background: linear-gradient(135deg, #ef4444, #b91c1c);
}

.bg-soft-primary {
    background-color: #eff6ff;
}

/* Platform Chips */
.platform-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.platform-chip {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    background: rgba(var(--platform-color-rgb), 0.1);
    border: 1px solid rgba(var(--platform-color-rgb), 0.2);
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
    color: var(--platform-color);
}

/* Status Indicator */
.status-indicator {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 12px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 700;
}

.status-indicator .dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
    box-shadow: 0 0 10px currentColor;
}

.status-indicator.posted { background: #f0fdf4; color: #16a34a; }
.status-indicator.scheduled { background: #eff6ff; color: #2563eb; }
.status-indicator.failed { background: #fef2f2; color: #dc2626; }
.status-indicator.draft { background: #f8fafc; color: #64748b; }

/* Time Card */
.time-card {
    display: flex;
    align-items: center;
    padding: 10px;
    background: #f8fafc;
    border-radius: 12px;
    max-width: fit-content;
}

.time-card.is-scheduled {
    background: #fffbeb;
    color: #d97706;
}

.time-details {
    display: flex;
    flex-direction: column;
}

.time-details .date {
    font-size: 12px;
    font-weight: 700;
}

.time-details .relative {
    font-size: 10px;
    opacity: 0.7;
}

/* Engagement Stack */
.engagement-stack {
    width: 100px;
}

.engagement-item {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 4px;
}

.engagement-bar {
    height: 4px;
    background: #e2e8f0;
    border-radius: 2px;
    overflow: hidden;
}

.bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #f59e0b, #ef4444);
    border-radius: 2px;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 8px;
}

.btn-action {
    width: 36px;
    height: 36px;
    border-radius: 12px;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    transition: all 0.2s;
    background: white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.btn-action.edit { color: #2563eb; background: #eff6ff; }
.btn-action.retry { color: #d97706; background: #fffbeb; }
.btn-action.delete { color: #dc2626; background: #fef2f2; }

.btn-action:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.btn-action:active {
    transform: scale(0.95);
}
</style>
