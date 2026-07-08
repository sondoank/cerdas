<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref } from 'vue';
import { message, Modal } from 'ant-design-vue';

const props = defineProps({
    media: Array
});

const page = usePage();
const __ = (key) => {
    const translations = page.props.translations || {};
    return translations[key] || key;
};

const isUploading = ref(false);
const uploadForm = useForm({
    file: null
});

const handleFileUpload = (event) => {
    uploadForm.file = event.target.files[0];
};

const submitUpload = () => {
    if (!uploadForm.file) {
        message.warning(__('Silakan pilih file terlebih dahulu.'));
        return;
    }

    isUploading.value = true;
    uploadForm.post(route('meta-media.upload'), {
        onSuccess: () => {
            message.success(__('Media berhasil diunggah ke Meta.'));
            uploadForm.reset();
            isUploading.value = false;
        },
        onError: (err) => {
            message.error(err.file || __('Gagal mengunggah media.'));
            isUploading.value = false;
        },
        onFinish: () => {
            isUploading.value = false;
        }
    });
};

const confirmDelete = (item) => {
    Modal.confirm({
        title: __('Hapus Media?'),
        content: `${__('Apakah Anda yakin ingin menghapus')} "${item.file_name}" ${__('dari pustaka lokal? ID Meta akan tetap tersimpan namun file fisik akan dihapus.')}`,
        okText: __('Ya, Hapus'),
        okType: 'danger',
        cancelText: __('Batal'),
        onOk() {
            const deleteForm = useForm({});
            deleteForm.delete(route('meta-media.destroy', item.id), {
                onSuccess: () => message.success(__('Media berhasil dihapus.')),
            });
        },
    });
};

const copyToClipboard = (text) => {
    navigator.clipboard.writeText(text).then(() => {
        message.success(__('Media ID berhasil disalin!'));
    });
};

const formatSize = (bytes) => {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
};
</script>

<template>
    <Head title="Pustaka Media Meta (Official)" />

    <MainLayout>
        <div class="page-wrapper">
            <div class="content container-fluid">
                <!-- HERO HEADER -->
                <div class="rounded-4 mb-4 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
                     style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                             <i class="fas fa-photo-video" style="color:#c7d2fe;font-size:1.15rem;"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold text-white">{{ __('Pustaka Media Meta Official') }}</h4>
                            <div class="x-small text-white-50 mt-0.5">WhatsApp Official &bull; {{ __('Media Library') }}</div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap align-items-center">
                        <label class="btn btn-sm fw-semibold d-flex align-items-center gap-2 mb-0 cursor-pointer"
                               style="background:#6366f1;color:#fff;border:none;border-radius:50px;box-shadow:0 4px 14px rgba(99,102,241,0.4);padding:8px 16px;">
                            <i class="fas fa-upload"></i> {{ isUploading ? __('Memproses...') : __('Unggah Media') }}
                            <input type="file" class="d-none" @change="handleFileUpload" :disabled="isUploading">
                        </label>
                        <button v-if="uploadForm.file && !isUploading" @click="submitUpload" class="btn btn-sm btn-success rounded-pill px-3 py-2 fw-semibold">
                            {{ __('Konfirmasi Unggah') }}
                        </button>
                    </div>
                </div>

                <div v-if="uploadForm.file" class="small text-muted mb-3 mt-n2 px-2 text-start">
                    {{ __('File terpilih:') }} <strong>{{ uploadForm.file.name }}</strong>
                </div>

                <!-- Info Alert -->
                <div class="alert alert-info border-0 rounded-4 shadow-sm mb-4 bg-soft-primary text-primary-emphasis">
                    <div class="d-flex align-items-center">
                        <div class="p-2 bg-white rounded-circle me-3">
                            <i class="fas fa-info-circle text-primary"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-primary-emphasis">{{ __('Informasi Penting') }}</h6>
                            <p class="mb-0 small opacity-75">{{ __('Media yang diunggah di sini akan mendapatkan Media ID dari Meta. ID ini diperlukan untuk mengirim pesan template yang berisi gambar, video, atau dokumen. Media akan otomatis dihapus oleh Meta setelah 30 hari jika tidak digunakan.') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Media Grid -->
                <div class="row g-4" v-if="media.length > 0">
                    <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12" v-for="item in media" :key="item.id">
                        <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden media-card">
                            <!-- Preview Area -->
                            <div class="media-preview bg-light d-flex align-items-center justify-content-center">
                                <template v-if="item.file_type === 'image'">
                                    <img :src="item.path" :alt="item.file_name" class="img-fluid h-100 w-100 object-fit-cover">
                                </template>
                                <template v-else-if="item.file_type === 'video'">
                                    <video :src="item.path" class="w-100 h-100"></video>
                                    <div class="position-absolute">
                                        <i class="fas fa-play-circle text-white display-4 opacity-75"></i>
                                    </div>
                                </template>
                                <template v-else>
                                    <div class="text-center p-4">
                                        <i class="fas fa-file-alt text-secondary display-4 mb-2"></i>
                                        <div class="small fw-bold text-uppercase">{{ item.mime_type.split('/')[1] }}</div>
                                    </div>
                                </template>
                            </div>

                            <!-- Content -->
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="fw-bold text-truncate mb-0 flex-grow-1 me-2 text-dark" :title="item.file_name">{{ item.file_name }}</h6>
                                    <span class="badge bg-soft-primary px-2 rounded-pill small">{{ item.file_type }}</span>
                                </div>
                                
                                <div class="media-details mb-3">
                                    <div class="d-flex justify-content-between small text-muted mb-1">
                                        <span>{{ __('Ukuran:') }}</span>
                                        <span class="text-dark fw-medium">{{ formatSize(item.size) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between small text-muted">
                                        <span>{{ __('Tanggal:') }}</span>
                                        <span class="text-dark fw-medium">{{ new Date(item.created_at).toLocaleDateString('id-ID') }}</span>
                                    </div>
                                </div>

                                <div class="bg-light p-2 rounded-3 mb-3 d-flex align-items-center justify-content-between">
                                    <code class="small text-primary text-truncate me-2">{{ item.meta_media_id }}</code>
                                    <button @click="copyToClipboard(item.meta_media_id)" class="btn btn-sm btn-white border-0 shadow-none p-1" :title="__('Salin ID')">
                                        <i class="far fa-copy text-secondary"></i>
                                    </button>
                                </div>

                                <div class="d-flex gap-2">
                                    <a :href="item.path" target="_blank" class="btn btn-sm btn-outline-primary flex-fill rounded-pill px-3">
                                        <i class="fas fa-external-link-alt me-1"></i> {{ __('Lihat') }}
                                    </a>
                                    <button @click="confirmDelete(item)" class="btn btn-sm btn-soft-danger rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                        <i class="fas fa-trash-alt" style="font-size: 0.85rem;"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <div class="mb-4">
                        <i class="fas fa-photo-video text-muted display-1 opacity-25"></i>
                    </div>
                    <h4 class="fw-bold text-dark">{{ __('Belum ada media terdaftar') }}</h4>
                    <p class="text-muted">{{ __('Mulai unggah aset gambar, video, atau dokumen Anda untuk digunakan dalam template pesan.') }}</p>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<style scoped>
.page-wrapper {
    background: #f4f7fe;
    min-height: 100vh;
}
.rounded-4 { border-radius: 1rem !important; }
.bg-soft-primary { background-color: rgba(75, 123, 236, 0.1); color: #4b7bec; }
.btn-soft-danger { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }
.btn-soft-danger:hover { background-color: #dc3545; color: #fff; }

.media-card {
    transition: all 0.3s ease;
}
.media-card:hover { 
    transform: translateY(-5px);
}

.media-preview {
    height: 180px;
    overflow: hidden;
    position: relative;
    border-bottom: 1px solid #eee;
}

.object-fit-cover {
    object-fit: cover;
}

.cursor-pointer { cursor: pointer; }
</style>
