<template>
    <Head :title="$t('tokoPintar.theme.title')" />
    <div class="main-wrapper">
        <Header />
        <Sidebar />
        <div class="page-wrapper">
            <div class="content container-fluid">
                
                <!-- Header -->
                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="page-title fw-bold text-dark">
                                <i class="fas fa-magic text-primary me-2"></i> {{ $t('tokoPintar.theme.quick_settings') }}
                            </h3>
                            <p class="text-muted mb-0">{{ $t('tokoPintar.theme.quick_settings_desc') }}</p>
                        </div>
                        <div class="col-auto d-none d-md-block">
                            <Link href="/toko-pintar" class="btn btn-outline-secondary rounded-pill fw-medium">
                                <i class="fas fa-arrow-left me-2"></i> {{ $t('tokoPintar.theme.back_to_dashboard') }}
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-center mt-3 mt-md-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4">
                            <div class="card-body p-3 p-md-4">
                                <div class="alert alert-info border-0 rounded-4 mb-4 p-3 d-flex align-items-start">
                                    <div class="bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center me-2 me-sm-3 flex-shrink-0" style="width: 36px; height: 36px;">
                                        <i class="fas fa-info-circle text-info" style="font-size: 1.1rem;"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold text-info mb-1">{{ $t('tokoPintar.theme.fast_auto_mode') }}</h5>
                                        <p class="mb-0 text-dark opacity-75">{{ $t('tokoPintar.theme.fast_auto_mode_desc') }} <strong class="text-danger">{{ $t('tokoPintar.theme.note') }}</strong> {{ $t('tokoPintar.theme.note_desc') }}</p>
                                    </div>
                                </div>

                                <form @submit.prevent="submitTheme">
                                    
                                    <!-- Warna Tema -->
                                    <h5 class="fw-bold text-dark mb-3">{{ $t('tokoPintar.theme.step_1') }}</h5>
                                    <div class="mb-4">
                                        <div class="d-flex flex-wrap gap-2 align-items-center">
                                            <div v-for="(color, index) in predefinedColors" :key="index" 
                                                 @click="form.theme_color = color.hex"
                                                 class="color-picker-box rounded-circle shadow-sm position-relative cursor-pointer"
                                                 :style="{ backgroundColor: color.hex, width: '40px', height: '40px', border: form.theme_color === color.hex ? '3px solid #1e293b' : '2px solid white' }"
                                                 data-bs-toggle="tooltip" :title="color.name">
                                                <i v-if="form.theme_color === color.hex" class="fas fa-check text-white position-absolute top-50 start-50 translate-middle"></i>
                                            </div>
                                            
                                            <div class="d-flex align-items-center mt-2 mt-sm-0">
                                                <label class="form-label me-2 mb-0 fw-medium">{{ $t('tokoPintar.theme.other_colors') }}</label>
                                                <input type="color" v-model="form.theme_color" class="form-control form-control-color border-0 p-0 rounded-3 shadow-sm" style="width: 40px; height: 40px; cursor: pointer;">
                                            </div>
                                        </div>
                                    </div>

                                    <hr class="my-4 border-light">

                                    <!-- Teks Sambutan -->
                                    <h5 class="fw-bold text-dark mb-2">{{ $t('tokoPintar.theme.step_2') }}</h5>
                                    <div class="mb-4">
                                        <label class="form-label text-muted small">{{ $t('tokoPintar.theme.step_2_desc') }}</label>
                                        <input type="text" v-model="form.welcome_text" class="form-control form-control-lg bg-light border-0 rounded-3 px-4 py-3" :placeholder="$t('tokoPintar.theme.step_2_placeholder')">
                                    </div>

                                    <hr class="my-4 border-light">

                                    <!-- Banner Image -->
                                    <h5 class="fw-bold text-dark mb-2">{{ $t('tokoPintar.theme.step_3') }}</h5>
                                    <div class="mb-4">
                                        <div class="mb-3">
                                            <label class="form-label text-muted small d-block mb-2">{{ $t('tokoPintar.theme.step_3_desc') }}</label>
                                            <span class="badge bg-warning text-dark"><i class="fas fa-info-circle me-1"></i> {{ $t('tokoPintar.theme.recommendation') }}</span>
                                        </div>
                                        
                                        <div class="upload-area border border-2 border-dashed rounded-4 p-4 p-md-5 text-center position-relative" 
                                             :class="{'bg-light': !previewImage, 'bg-white': previewImage}">
                                            
                                            <input type="file" @change="handleFileUpload" class="position-absolute top-0 start-0 w-100 h-100 opacity-0 cursor-pointer" accept="image/*">
                                            
                                            <div v-if="previewImage" class="preview-container">
                                                <img :src="previewImage" class="img-fluid rounded-3 shadow-sm mb-3" style="max-height: 200px; object-fit: cover; width: 100%;">
                                                <div class="text-primary fw-medium"><i class="fas fa-sync-alt me-2"></i>{{ $t('tokoPintar.theme.click_to_change') }}</div>
                                            </div>
                                            
                                            <div v-else-if="isCompressing" class="empty-state py-4">
                                                <div class="spinner-border text-primary mb-3" role="status" style="width: 3rem; height: 3rem;">
                                                    <span class="visually-hidden">Loading...</span>
                                                </div>
                                                <h5 class="fw-bold text-primary">{{ $t('tokoPintar.theme.compressing') }}</h5>
                                                <p class="text-muted small mb-0">{{ $t('tokoPintar.theme.compressing_desc') }}</p>
                                            </div>

                                            <div v-else class="empty-state">
                                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 70px; height: 70px;">
                                                    <i class="fas fa-cloud-upload-alt fs-2"></i>
                                                </div>
                                                <h5 class="fw-bold text-dark">{{ $t('tokoPintar.theme.upload_banner') }}</h5>
                                                <p class="text-muted small mb-0" v-html="$t('tokoPintar.theme.upload_banner_desc')"></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end mt-4 pt-3 border-top gap-2">
                                        <button type="button" class="btn btn-outline-primary rounded-pill px-4 fw-bold w-100 w-sm-auto" data-bs-toggle="modal" data-bs-target="#previewThemeModal" @click="loadPreview">
                                            <i class="fas fa-eye me-2"></i>
                                            {{ $t('tokoPintar.theme.preview') }}
                                        </button>
                                        <Link href="/toko-pintar" class="btn btn-light rounded-pill px-4 fw-bold text-muted text-center d-none d-sm-block">{{ $t('tokoPintar.theme.cancel') }}</Link>
                                        <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm w-100 w-sm-auto" :disabled="form.processing">
                                            <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                            <i v-else class="fas fa-save me-2"></i>
                                            <span class="d-inline d-sm-none">{{ $t('tokoPintar.theme.save') }}</span>
                                            <span class="d-none d-sm-inline">{{ $t('tokoPintar.theme.save_and_apply') }}</span>
                                        </button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EDUKASI & PANDUAN -->
                <div class="row justify-content-center mt-4 mb-5">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: linear-gradient(to bottom, #059669 0%, #10b981 100px, rgba(16, 185, 129, 0.12) 150px, rgba(16, 185, 129, 0.03) 100%);">
                            <!-- Header -->
                            <div class="d-flex align-items-center justify-content-between p-3 p-md-4 bg-transparent border-0" style="cursor: pointer;" @click="showGuide = !showGuide">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px;">
                                        <i class="fas fa-book-open fs-5"></i>
                                    </div>
                                    <div class="d-flex flex-column align-items-start text-start">
                                        <span class="badge rounded-1 fw-bold mb-1" style="background-color: rgba(255, 193, 7, 0.2); color: #ffc107; font-size: 10px; letter-spacing: 0.5px; padding: 4px 8px;">EDUKASI & PANDUAN</span>
                                        <h5 class="fw-bolder mb-1 text-warning" style="font-size: 18px; letter-spacing: -0.3px;" v-html="$t('tokoPintar.theme.guide_title')"></h5>
                                        <p class="mb-0 text-white-50 small d-none d-sm-block" style="font-size: 13px;" v-html="$t('tokoPintar.theme.guide_subtitle')"></p>
                                    </div>
                                </div>
                                <vue-feather type="chevron-down" size="20" class="text-white-50 ms-3 flex-shrink-0" :class="{'d-none': showGuide}"></vue-feather>
                                <vue-feather type="chevron-up" size="20" class="text-white-50 ms-3 flex-shrink-0" :class="{'d-none': !showGuide}"></vue-feather>
                            </div>
                            
                            <!-- Body -->
                            <div v-show="showGuide" class="card-body p-4 p-md-5 bg-white" style="border-top: 1px solid rgba(0,0,0,0.05);">
                                <p class="text-dark mb-4" v-html="$t('tokoPintar.theme.guide_p1')"></p>

                                <div class="mb-4">
                                    <h6 class="fw-bold text-success mb-2"><i class="fas fa-palette me-2 text-success"></i><span v-html="$t('tokoPintar.theme.guide_sec1_title')"></span></h6>
                                    <p class="text-muted small mb-1" v-html="$t('tokoPintar.theme.guide_sec1_l1')"></p>
                                    <p class="text-muted small mb-0" v-html="$t('tokoPintar.theme.guide_sec1_l2')"></p>
                                </div>

                                <div class="mb-4">
                                    <h6 class="fw-bold text-primary mb-2"><i class="fas fa-comment-dots me-2 text-primary"></i><span v-html="$t('tokoPintar.theme.guide_sec2_title')"></span></h6>
                                    <p class="text-muted small mb-1" v-html="$t('tokoPintar.theme.guide_sec2_l1')"></p>
                                    <p class="text-muted small mb-0" v-html="$t('tokoPintar.theme.guide_sec2_l2')"></p>
                                </div>

                                <div class="mb-0">
                                    <h6 class="fw-bold text-warning mb-2"><i class="fas fa-image me-2 text-warning"></i><span v-html="$t('tokoPintar.theme.guide_sec3_title')"></span></h6>
                                    <p class="text-muted small mb-1" v-html="$t('tokoPintar.theme.guide_sec3_l1')"></p>
                                    <p class="text-muted small mb-0" v-html="$t('tokoPintar.theme.guide_sec3_l2')"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Modal Preview Theme -->
    <div class="modal fade" id="previewThemeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
            <div class="modal-content border-0 rounded-4 shadow-lg bg-dark" style="overflow: hidden; margin: auto; height: 80vh; max-height: 800px;">
                <div class="d-flex justify-content-between align-items-center px-3 py-2 text-white border-bottom border-secondary">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-mobile-alt me-2"></i> {{ $t('tokoPintar.theme.live_preview') }}</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="w-100 h-100 bg-light position-relative">
                    <div v-if="isPreviewLoading" class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center bg-white z-3">
                        <div class="spinner-border text-primary mb-3" role="status"></div>
                        <span class="text-muted fw-medium">{{ $t('tokoPintar.theme.loading_preview') }}</span>
                    </div>
                    <div v-else-if="!previewIframeUrl" class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column align-items-center justify-content-center bg-white z-3">
                        <i class="fas fa-exclamation-triangle text-warning fs-1 mb-3"></i>
                        <span class="text-danger fw-medium">{{ $t('tokoPintar.theme.preview_failed') }}</span>
                    </div>
                    <iframe v-if="previewIframeUrl" :src="previewIframeUrl" class="w-100 h-100 border-0 bg-white" @load="isPreviewLoading = false"></iframe>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import Header from '@/Layouts/header.vue';
import Sidebar from '@/Layouts/sidebar.vue';
import axios from 'axios';

const showGuide = ref(true);

const props = defineProps({
    storeLp: Object,
    themeConfig: Object
});

const form = useForm({
    theme_color: props.themeConfig?.theme_color || '#3b82f6',
    welcome_text: props.themeConfig?.welcome_text || 'Selamat datang di toko kami!',
    banner_image: null,
    banner_image_existing: props.themeConfig?.banner_image || null,
});

const previewImage = ref(props.themeConfig?.banner_image || null);
const isCompressing = ref(false);
const isPreviewLoading = ref(false);
const previewIframeUrl = ref(null);

const predefinedColors = [
    { name: 'Blue', hex: '#3b82f6' },
    { name: 'Indigo', hex: '#6366f1' },
    { name: 'Purple', hex: '#a855f7' },
    { name: 'Pink', hex: '#ec4899' },
    { name: 'Rose', hex: '#f43f5e' },
    { name: 'Orange', hex: '#f97316' },
    { name: 'Amber', hex: '#f59e0b' },
    { name: 'Emerald', hex: '#10b981' },
    { name: 'Teal', hex: '#14b8a6' },
    { name: 'Cyan', hex: '#06b6d4' },
    { name: 'Slate', hex: '#475569' },
    { name: 'Dark', hex: '#1e293b' },
];

const compressImage = (file, callback) => {
    // If file is less than 2MB, no need to compress
    if (file.size <= 2 * 1024 * 1024) {
        callback(file);
        return;
    }

    const reader = new FileReader();
    reader.readAsDataURL(file);
    reader.onload = (event) => {
        const img = new Image();
        img.src = event.target.result;
        img.onload = () => {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');

            // Set max width/height to 1920 (Full HD) to maintain decent quality but reduce size
            const MAX_WIDTH = 1920;
            const MAX_HEIGHT = 1080;
            let width = img.width;
            let height = img.height;

            if (width > height) {
                if (width > MAX_WIDTH) {
                    height *= MAX_WIDTH / width;
                    width = MAX_WIDTH;
                }
            } else {
                if (height > MAX_HEIGHT) {
                    width *= MAX_HEIGHT / height;
                    height = MAX_HEIGHT;
                }
            }

            canvas.width = width;
            canvas.height = height;
            ctx.drawImage(img, 0, 0, width, height);

            // Compress to JPEG with 0.7 quality
            canvas.toBlob((blob) => {
                const compressedFile = new File([blob], file.name.replace(/\.[^/.]+$/, "") + "_compressed.jpg", {
                    type: 'image/jpeg',
                    lastModified: Date.now()
                });
                callback(compressedFile);
            }, 'image/jpeg', 0.7);
        };
    };
};

const handleFileUpload = (e) => {
    const file = e.target.files[0];
    if (file) {
        isCompressing.value = true;
        previewImage.value = null;

        compressImage(file, (processedFile) => {
            form.banner_image = processedFile;
            
            // Generate preview from the processed file
            const reader = new FileReader();
            reader.onload = (evt) => {
                previewImage.value = evt.target.result;
                isCompressing.value = false;
            };
            reader.readAsDataURL(processedFile);
        });
    }
};

const submitTheme = () => {
    form.post(`/toko-pintar/theme/${props.storeLp.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            // Optional: Toast notification can be added here if global flash isn't enough
        }
    });
};

const loadPreview = async () => {
    isPreviewLoading.value = true;
    try {
        const response = await axios.post(`/toko-pintar/theme/preview/${props.storeLp.id}`, {
            theme_color: form.theme_color,
            welcome_text: form.welcome_text,
            banner_image: previewImage.value // send base64 or url
        });
        if (response.data && response.data.preview_url) {
            previewIframeUrl.value = response.data.preview_url;
        }
    } catch (error) {
        console.error("Gagal memuat pratinjau", error);
        isPreviewLoading.value = false;
    }
};
</script>

<style scoped>
.cursor-pointer {
    cursor: pointer;
}
.color-picker-box {
    transition: transform 0.2s;
}
.color-picker-box:hover {
    transform: scale(1.1);
}
.upload-area {
    transition: all 0.3s ease;
}
.upload-area:hover {
    border-color: #3b82f6 !important;
    background-color: rgba(59, 130, 246, 0.05) !important;
}
</style>
