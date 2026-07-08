
<template>
    <Head title="Buat Postingan Baru" />
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">Buat Postingan Baru</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">Social Media</li>
                            <li class="breadcrumb-item active">Buat Postingan</li>
                        </ul>
                    </div>
                    <div class="col-auto d-none d-md-block">
                        <a :href="route('sm_panel.index')" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Editor Section -->
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <form @submit.prevent="submit">
                                <!-- Platform Selection -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Pilih Platform</label>
                                    <div class="d-flex gap-3 flex-wrap">
                                        <div v-for="(platformAccounts, platform) in accounts" :key="platform" 
                                            class="platform-selector p-3 border rounded-4 cursor-pointer"
                                            :class="form.platforms.includes(platform) ? 'border-primary bg-primary-light' : 'border-light'"
                                            @click="togglePlatform(platform)">
                                            <div class="d-flex align-items-center">
                                                <i :class="getPlatformIcon(platform)" :style="{ color: getPlatformColor(platform), fontSize: '24px' }" class="me-2"></i>
                                                <h6 class="mb-0 text-capitalize">{{ platform }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-if="form.errors.platforms" class="text-danger small mt-2">{{ form.errors.platforms }}</div>
                                </div>

                                <!-- Account Selection (appears after platform selected) -->
                                <div v-if="form.platforms.length > 0" class="mb-4 animate__animated animate__fadeIn">
                                    <label class="form-label fw-bold">Pilih Akun untuk Posting</label>
                                    <div class="row g-2">
                                        <template v-for="platform in form.platforms" :key="platform">
                                            <div v-for="account in accounts[platform]" :key="account.id" class="col-md-6">
                                                <div class="form-check p-3 border rounded-3" 
                                                    :class="form.selected_accounts[account.id] ? 'border-primary bg-primary-light' : 'border-light'">
                                                    <input class="form-check-input" type="checkbox" 
                                                        :id="'account-' + account.id"
                                                        :value="account.id"
                                                        v-model="form.selected_accounts[account.id]"
                                                        @change="updateSelectedAccounts(account.id)">
                                                    <label class="form-check-label d-flex align-items-center" :for="'account-' + account.id">
                                                        <img v-if="account.profile_picture" :src="account.profile_picture" 
                                                            class="rounded-circle me-2" width="32" height="32">
                                                        <div v-else class="avatar-sm bg-light rounded-circle me-2 d-flex align-items-center justify-content-center" style="width:32px;height:32px;">
                                                            <i :class="getPlatformIcon(platform)" :style="{ color: getPlatformColor(platform) }"></i>
                                                        </div>
                                                        <span class="fw-medium">{{ account.account_name }}</span>
                                                    </label>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                    <div v-if="form.errors.selected_accounts" class="text-danger small mt-2">{{ form.errors.selected_accounts }}</div>
                                </div>

                                <!-- AI Assistant Section -->
                                <div class="mb-4">
                                    <div class="card border-0 bg-gradient-primary-light rounded-4">
                                        <div class="card-body p-4">
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="ai-icon-wrapper me-3">
                                                    <i class="fas fa-robot fa-lg text-primary"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 fw-bold text-primary">✨ AI Content Assistant</h6>
                                                    <small class="text-muted">Biarkan AI membantu membuat konten Anda</small>
                                                </div>
                                            </div>

                                            <!-- AI Generate from Topic -->
                                            <div class="mb-3">
                                                <div class="input-group">
                                                    <input type="text" v-model="aiTopic" class="form-control rounded-start-4" 
                                                        placeholder="Masukkan topik/produk (misal: diskon 50% skincare)">
                                                    <select v-model="aiStyle" class="form-select" style="max-width: 140px;">
                                                        <option value="casual">😊 Santai</option>
                                                        <option value="formal">👔 Formal</option>
                                                        <option value="persuasive">🎯 Persuasif</option>
                                                        <option value="fun">🎉 Fun</option>
                                                    </select>
                                                    <button type="button" class="btn btn-primary rounded-end-4" @click="generateCaption" :disabled="aiLoading.caption">
                                                        <span v-if="aiLoading.caption" class="spinner-border spinner-border-sm me-1"></span>
                                                        <i v-else class="fas fa-magic me-1"></i>
                                                        Generate
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- AI Action Buttons -->
                                            <div class="d-flex flex-wrap gap-2">
                                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill" 
                                                    @click="improveContent" :disabled="!form.content || aiLoading.improve">
                                                    <span v-if="aiLoading.improve" class="spinner-border spinner-border-sm me-1"></span>
                                                    <i v-else class="fas fa-wand-magic-sparkles me-1"></i>
                                                    Tingkatkan Konten
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" 
                                                    @click="generateHashtags" :disabled="!form.content || aiLoading.hashtags">
                                                    <span v-if="aiLoading.hashtags" class="spinner-border spinner-border-sm me-1"></span>
                                                    <i v-else class="fas fa-hashtag me-1"></i>
                                                    Generate Hashtag
                                                </button>
                                                <button type="button" class="btn btn-outline-info btn-sm rounded-pill" 
                                                    @click="suggestTime" :disabled="aiLoading.time">
                                                    <span v-if="aiLoading.time" class="spinner-border spinner-border-sm me-1"></span>
                                                    <i v-else class="fas fa-clock me-1"></i>
                                                    Waktu Terbaik
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Content Editor -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Konten Postingan</label>
                                    <textarea 
                                        v-model="form.content" 
                                        class="form-control rounded-4 p-3" 
                                        rows="6" 
                                        placeholder="Tulis apa yang ingin Anda bagikan..."
                                        :class="{ 'is-invalid': form.errors.content }"
                                    ></textarea>
                                    <div v-if="form.errors.content" class="invalid-feedback">{{ form.errors.content }}</div>
                                    <div class="mt-2 text-end small text-muted">
                                        {{ form.content.length }} karakter
                                    </div>
                                </div>

                                <!-- Media Upload -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Media (Opsional)</label>
                                    <input type="file" ref="fileInput" class="d-none" @change="handleFileUpload" accept="image/*,video/*">
                                    
                                    <!-- Upload Placeholder -->
                                    <div v-if="!form.media_urls.length" 
                                        class="media-upload-area p-5 border-2 border-dashed rounded-4 text-center bg-light cursor-pointer" 
                                        @click="triggerUpload"
                                        :class="{ 'opacity-50': uploadingMedia }">
                                        <div v-if="uploadingMedia">
                                            <div class="spinner-border text-primary mb-3" role="status"></div>
                                            <h6>Sedang Mengupload...</h6>
                                        </div>
                                        <div v-else>
                                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                            <h6>Klik atau Seret Gambar/Video ke Sini</h6>
                                            <p class="text-muted small">Mendukung format JPG, PNG, MP4 (Max 50MB)</p>
                                        </div>
                                    </div>

                                    <!-- Media Preview -->
                                    <div v-else class="position-relative">
                                        <div class="preview-wrapper rounded-4 overflow-hidden border">
                                            <img v-if="form.media_type === 'image'" :src="form.media_urls[0]" class="img-fluid w-100">
                                            <video v-else-if="form.media_type === 'video'" :src="form.media_urls[0]" controls class="w-100"></video>
                                        </div>
                                        <button type="button" 
                                            class="btn btn-danger btn-sm rounded-circle position-absolute top-0 end-0 m-2 shadow"
                                            @click="removeMedia">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Scheduling Options -->
                                <div class="card border-light bg-light rounded-4 mb-4">
                                    <div class="card-body">
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" id="postNowSwitch" v-model="form.post_now">
                                            <label class="form-check-label fw-bold" for="postNowSwitch">Posting Sekarang</label>
                                        </div>
                                        
                                        <div v-if="!form.post_now" class="animate__animated animate__fadeIn">
                                            <label class="form-label small fw-bold">Pilih Jadwal</label>
                                            <input type="datetime-local" class="form-control rounded-4" v-model="form.scheduled_at">
                                            <div v-if="form.errors.scheduled_at" class="text-danger small mt-1">{{ form.errors.scheduled_at }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-pill shadow" :disabled="form.processing">
                                        <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                        {{ form.post_now ? 'Posting Sekarang' : 'Jadwalkan Postingan' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Preview Section -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 20px;">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold mb-0">Preview</h5>
                        </div>
                        <div class="card-body p-4">
                            <ul class="nav nav-pills mb-3" id="preview-pills" role="tablist">
                                <li class="nav-item" v-for="platform in (form.platforms.length ? form.platforms : ['facebook'])" :key="platform">
                                    <button class="nav-link rounded-pill btn-sm" :class="{ 'active': activePreview === platform }" @click="activePreview = platform">
                                        <i :class="getPlatformIcon(platform)" class="me-1"></i> {{ platform }}
                                    </button>
                                </li>
                            </ul>

                            <div class="preview-container border rounded-4 p-0 overflow-hidden bg-light">
                                <!-- Facebook Preview -->
                                <div v-if="activePreview === 'facebook'" class="fb-preview bg-white">
                                    <div class="p-3 d-flex align-items-center border-bottom">
                                        <div class="avatar-sm bg-light rounded-circle me-2 d-flex align-items-center justify-content-center">
                                            <i class="fas fa-user text-muted"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold small">Halaman Anda</div>
                                            <div class="text-muted small">Baru saja · <i class="fas fa-globe-americas"></i></div>
                                        </div>
                                    </div>
                                    <div class="p-3">
                                        <p class="mb-0 white-space-pre">{{ form.content || 'Isi konten akan muncul di sini...' }}</p>
                                    </div>
                                    <div class="post-actions p-2 border-top d-flex justify-content-around">
                                        <span class="text-muted small"><i class="far fa-thumbs-up me-1"></i> Like</span>
                                        <span class="text-muted small"><i class="far fa-comment me-1"></i> Comment</span>
                                        <span class="text-muted small"><i class="far fa-share-square me-1"></i> Share</span>
                                    </div>
                                </div>
                                <!-- Other previews can be added here -->
                                <div v-else class="p-5 text-center text-muted">
                                    Preview untuk {{ activePreview }} akan segera hadir.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { useForm, Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import Swal from 'sweetalert2';

defineOptions({ layout: MainLayout });

const props = defineProps({
    accounts: Object
});

const fileInput = ref(null);
const uploadingMedia = ref(false);
const activePreview = ref('facebook');

const form = useForm({
    title: '',
    content: '',
    media_type: 'text',
    media_urls: [],
    platforms: [],
    selected_accounts: {},
    scheduled_at: '',
    post_now: true
});

// AI State
const aiTopic = ref('');
const aiStyle = ref('casual');
const aiLoading = ref({
    caption: false,
    improve: false,
    hashtags: false,
    time: false
});

// AI Functions
const generateCaption = async () => {
    if (!aiTopic.value.trim()) {
        Swal.fire({
            title: 'Topik Diperlukan',
            text: 'Masukkan topik atau kata kunci untuk generate caption.',
            icon: 'warning'
        });
        return;
    }

    aiLoading.value.caption = true;
    try {
        const response = await fetch(route('sm_panel.ai.generate-caption'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                topic: aiTopic.value,
                platform: form.platforms[0] || 'facebook',
                style: aiStyle.value
            })
        });
        const data = await response.json();
        if (data.success) {
            form.content = data.caption;
            Swal.fire({
                title: '✨ Caption Generated!',
                text: 'Caption berhasil dibuat oleh AI.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        } else {
            throw new Error(data.error);
        }
    } catch (error) {
        Swal.fire({
            title: 'Gagal Generate',
            text: error.message || 'Terjadi kesalahan saat generate caption.',
            icon: 'error'
        });
    } finally {
        aiLoading.value.caption = false;
    }
};

const improveContent = async () => {
    aiLoading.value.improve = true;
    try {
        const response = await fetch(route('sm_panel.ai.improve-content'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                content: form.content,
                platform: form.platforms[0] || 'facebook'
            })
        });
        const data = await response.json();
        if (data.success) {
            form.content = data.improved;
            Swal.fire({
                title: '⚡ Konten Ditingkatkan!',
                text: 'Konten Anda sudah diperbaiki oleh AI.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        } else {
            throw new Error(data.error);
        }
    } catch (error) {
        Swal.fire({
            title: 'Gagal Meningkatkan',
            text: error.message || 'Terjadi kesalahan.',
            icon: 'error'
        });
    } finally {
        aiLoading.value.improve = false;
    }
};

const generateHashtags = async () => {
    aiLoading.value.hashtags = true;
    try {
        const response = await fetch(route('sm_panel.ai.generate-hashtags'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                content: form.content,
                count: 10
            })
        });
        const data = await response.json();
        if (data.success) {
            // Append hashtags to content
            form.content = form.content.trim() + '\n\n' + data.hashtags;
            Swal.fire({
                title: '#️⃣ Hashtag Ditambahkan!',
                text: 'Hashtag relevan sudah ditambahkan ke konten Anda.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        } else {
            throw new Error(data.error);
        }
    } catch (error) {
        Swal.fire({
            title: 'Gagal Generate Hashtag',
            text: error.message || 'Terjadi kesalahan.',
            icon: 'error'
        });
    } finally {
        aiLoading.value.hashtags = false;
    }
};

const suggestTime = async () => {
    aiLoading.value.time = true;
    try {
        const response = await fetch(route('sm_panel.ai.suggest-time'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                platform: form.platforms[0] || 'facebook'
            })
        });
        const data = await response.json();
        if (data.success) {
            const suggestion = data.suggestion;
            Swal.fire({
                title: '⏰ Waktu Terbaik Posting',
                html: `
                    <div class="text-start">
                        <p><strong>Platform:</strong> ${data.platform}</p>
                        <p><strong>Hari Terbaik:</strong> ${suggestion.best_days.join(', ')}</p>
                        <p><strong>Jam Terbaik:</strong> ${suggestion.best_hours.join(', ')}</p>
                        <p><strong>Hindari:</strong> ${suggestion.avoid}</p>
                        <hr>
                        <p class="text-primary"><strong>Rekomendasi:</strong> ${data.recommended_time}</p>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Gunakan Waktu Ini',
                showCancelButton: true,
                cancelButtonText: 'Tutup'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.post_now = false;
                    form.scheduled_at = data.recommended_time.replace(' ', 'T');
                }
            });
        } else {
            throw new Error(data.error);
        }
    } catch (error) {
        Swal.fire({
            title: 'Gagal',
            text: error.message || 'Terjadi kesalahan.',
            icon: 'error'
        });
    } finally {
        aiLoading.value.time = false;
    }
};

const togglePlatform = (platform) => {
    const index = form.platforms.indexOf(platform);
    if (index === -1) {
        form.platforms = [...form.platforms, platform];
        activePreview.value = platform;
        // Auto-select all accounts for this platform
        if (props.accounts[platform]) {
            props.accounts[platform].forEach(account => {
                form.selected_accounts[account.id] = true;
            });
        }
    } else {
        form.platforms = form.platforms.filter(p => p !== platform);
        // Deselect all accounts for this platform
        if (props.accounts[platform]) {
            props.accounts[platform].forEach(account => {
                delete form.selected_accounts[account.id];
            });
        }
        if (activePreview.value === platform && form.platforms.length > 0) {
            activePreview.value = form.platforms[0];
        }
    }
};

const updateSelectedAccounts = (accountId) => {
    // This function is called when checkbox changes
    // The v-model handles the state, this is just for any additional logic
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

const triggerUpload = () => {
    fileInput.value.click();
};

const handleFileUpload = async (event) => {
    const file = event.target.files[0];
    if (!file) return;

    // Validate size (50MB)
    if (file.size > 50 * 1024 * 1024) {
        Swal.fire({
            title: 'File Terlalu Besar',
            text: 'Maksimal ukuran file adalah 50MB.',
            icon: 'error'
        });
        return;
    }

    uploadingMedia.value = true;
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
            form.media_urls = [data.url];
            form.media_type = data.type;
        } else {
            throw new Error(data.error);
        }
    } catch (error) {
        Swal.fire({
            title: 'Gagal Upload',
            text: error.message || 'Terjadi kesalahan saat mengupload media.',
            icon: 'error'
        });
    } finally {
        uploadingMedia.value = false;
        // Reset input value to allow uploading same file again
        event.target.value = '';
    }
};

const removeMedia = () => {
    form.media_urls = [];
    form.media_type = 'text';
};

const submit = () => {
    form.post(route('sm_panel.posts.store'), {
        onSuccess: () => {
            Swal.fire({
                title: 'Berhasil!',
                text: form.post_now ? 'Postingan sedang dalam proses pengiriman.' : 'Postingan berhasil dijadwalkan.',
                icon: 'success',
                timer: 3000,
                showConfirmButton: false
            });
        },
        onError: () => {
            Swal.fire({
                title: 'Gagal',
                text: 'Terjadi kesalahan saat menyimpan postingan.',
                icon: 'error'
            });
        }
    });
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

.platform-selector {
    min-width: 120px;
    transition: all 0.2s ease;
}

.bg-primary-light {
    background-color: rgba(37, 99, 235, 0.1);
}

.media-upload-area {
    border-style: dashed !important;
}

.cursor-pointer {
    cursor: pointer;
}

.white-space-pre {
    white-space: pre-wrap;
}

.rounded-4 {
    border-radius: 1rem !important;
}

.sticky-top {
    z-index: 1;
}

.nav-pills .nav-link.active {
    background-color: #2563eb;
}

/* AI Assistant Styles */
.bg-gradient-primary-light {
    background: linear-gradient(135deg, rgba(37, 99, 235, 0.08) 0%, rgba(124, 58, 237, 0.08) 100%);
    border: 1px solid rgba(37, 99, 235, 0.15);
}

.ai-icon-wrapper {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, rgba(37, 99, 235, 0.15) 0%, rgba(124, 58, 237, 0.15) 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: pulse-glow 2s ease-in-out infinite;
}

@keyframes pulse-glow {
    0%, 100% {
        box-shadow: 0 0 5px rgba(37, 99, 235, 0.3);
    }
    50% {
        box-shadow: 0 0 15px rgba(37, 99, 235, 0.5);
    }
}

.rounded-start-4 {
    border-top-left-radius: 1rem !important;
    border-bottom-left-radius: 1rem !important;
}

.rounded-end-4 {
    border-top-right-radius: 1rem !important;
    border-bottom-right-radius: 1rem !important;
}
</style>
