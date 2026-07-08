<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">Pengaturan Sistem Media Sosial</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">Bot Media Sosial</li>
                            <li class="breadcrumb-item active">Pengaturan Admin</li>
                        </ul>
                    </div>
                    <div class="col-auto d-none d-md-block">
                        <a :href="route('sm_panel.index')" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- Facebook Card -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-primary bg-opacity-10 border-0 pt-4 px-4 pb-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="platform-logo bg-primary bg-opacity-10 rounded-3 p-3 me-3">
                                        <i class="fab fa-facebook text-primary" style="font-size: 2.5rem;"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-0">Facebook Integration</h5>
                                        <p class="text-muted small mb-0">Konfigurasi Facebook App untuk posting otomatis</p>
                                    </div>
                                </div>
                                <button @click="facebookLocked = !facebookLocked" class="btn btn-sm" :class="facebookLocked ? 'btn-outline-danger' : 'btn-outline-success'" type="button">
                                    <i class="fas" :class="facebookLocked ? 'fa-lock' : 'fa-lock-open'"></i>
                                    {{ facebookLocked ? 'Terkunci' : 'Terbuka' }}
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Facebook App ID</label>
                                <input type="text" v-model="formFacebook.app_id" class="form-control form-control-lg" placeholder="Contoh: 1234567890" :disabled="facebookLocked">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Facebook App Secret</label>
                                <div class="input-group">
                                    <input :type="showFacebookSecret ? 'text' : 'password'" v-model="formFacebook.app_secret" class="form-control form-control-lg" placeholder="Contoh: a1b2c3d4e5..." :disabled="facebookLocked">
                                    <button class="btn btn-outline-secondary" type="button" @click="showFacebookSecret = !showFacebookSecret">
                                        <i class="fas" :class="showFacebookSecret ? 'fa-eye-slash' : 'fa-eye'"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="alert alert-info rounded-3 mb-0">
                                <small class="fw-bold text-muted">Callback URL:</small>
                                <code class="d-block bg-white p-2 rounded user-select-all mt-1">{{ callbackUrl }}</code>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 px-4 pb-4">
                            <button @click="saveFacebookSettings" class="btn btn-primary rounded-pill px-4" :disabled="formFacebook.processing || facebookLocked">
                                <i class="fas fa-save me-1" v-if="!formFacebook.processing"></i>
                                <span v-else class="spinner-border spinner-border-sm me-1"></span>
                                {{ formFacebook.processing ? 'Menyimpan...' : 'Simpan Facebook' }}
                            </button>
                        </div>
                    </div>

                    <!-- LinkedIn Card -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-info bg-opacity-10 border-0 pt-4 px-4 pb-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="platform-logo bg-info bg-opacity-10 rounded-3 p-3 me-3">
                                        <i class="fab fa-linkedin text-info" style="font-size: 2.5rem;"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-0">LinkedIn Integration</h5>
                                        <p class="text-muted small mb-0">Konfigurasi LinkedIn App untuk posting profesional</p>
                                    </div>
                                </div>
                                <button @click="linkedInLocked = !linkedInLocked" class="btn btn-sm" :class="linkedInLocked ? 'btn-outline-danger' : 'btn-outline-success'" type="button">
                                    <i class="fas" :class="linkedInLocked ? 'fa-lock' : 'fa-lock-open'"></i>
                                    {{ linkedInLocked ? 'Terkunci' : 'Terbuka' }}
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">LinkedIn Client ID</label>
                                <input type="text" v-model="formLinkedIn.linkedin_client_id" class="form-control form-control-lg" placeholder="Contoh: 77x..." :disabled="linkedInLocked">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">LinkedIn Client Secret</label>
                                <div class="input-group">
                                    <input :type="showLinkedInSecret ? 'text' : 'password'" v-model="formLinkedIn.linkedin_client_secret" class="form-control form-control-lg" placeholder="Contoh: ABC..." :disabled="linkedInLocked">
                                    <button class="btn btn-outline-secondary" type="button" @click="showLinkedInSecret = !showLinkedInSecret">
                                        <i class="fas" :class="showLinkedInSecret ? 'fa-eye-slash' : 'fa-eye'"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="alert alert-info rounded-3 mb-0">
                                <small class="fw-bold text-muted">Callback URL:</small>
                                <code class="d-block bg-white p-2 rounded user-select-all mt-1">{{ callbackUrl.replace('/facebook', '/linkedin') }}</code>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 px-4 pb-4">
                            <button @click="saveLinkedInSettings" class="btn btn-info rounded-pill px-4" :disabled="formLinkedIn.processing || linkedInLocked">
                                <i class="fas fa-save me-1" v-if="!formLinkedIn.processing"></i>
                                <span v-else class="spinner-border spinner-border-sm me-1"></span>
                                {{ formLinkedIn.processing ? 'Menyimpan...' : 'Simpan LinkedIn' }}
                            </button>
                        </div>
                    </div>

                    <!-- Google Business Profile Card -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-danger bg-opacity-10 border-0 pt-4 px-4 pb-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <div class="platform-logo bg-danger bg-opacity-10 rounded-3 p-3 me-3">
                                        <i class="fab fa-google text-danger" style="font-size: 2.5rem;"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-0">Google Business Profile Integration</h5>
                                        <p class="text-muted small mb-0">Konfigurasi Google OAuth untuk Local SEO & Review Management</p>
                                    </div>
                                </div>
                                <button @click="googleLocked = !googleLocked" class="btn btn-sm" :class="googleLocked ? 'btn-outline-danger' : 'btn-outline-success'" type="button">
                                    <i class="fas" :class="googleLocked ? 'fa-lock' : 'fa-lock-open'"></i>
                                    {{ googleLocked ? 'Terkunci' : 'Terbuka' }}
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Google Client ID</label>
                                <input type="text" v-model="formGoogle.google_client_id" class="form-control form-control-lg" placeholder="Contoh: 123...apps.googleusercontent.com" :disabled="googleLocked">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Google Client Secret</label>
                                <div class="input-group">
                                    <input :type="showGoogleSecret ? 'text' : 'password'" v-model="formGoogle.google_client_secret" class="form-control form-control-lg" placeholder="Contoh: GOCSPX-..." :disabled="googleLocked">
                                    <button class="btn btn-outline-secondary" type="button" @click="showGoogleSecret = !showGoogleSecret">
                                        <i class="fas" :class="showGoogleSecret ? 'fa-eye-slash' : 'fa-eye'"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="alert alert-info rounded-3 mb-0">
                                <small class="fw-bold text-muted">Callback URL:</small>
                                <code class="d-block bg-white p-2 rounded user-select-all mt-1">{{ callbackUrl.replace('/facebook', '/google') }}</code>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 px-4 pb-4">
                            <button @click="saveGoogleSettings" class="btn btn-danger rounded-pill px-4" :disabled="formGoogle.processing || googleLocked">
                                <i class="fas fa-save me-1" v-if="!formGoogle.processing"></i>
                                <span v-else class="spinner-border spinner-border-sm me-1"></span>
                                {{ formGoogle.processing ? 'Menyimpan...' : 'Simpan Google' }}
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import Swal from 'sweetalert2';

const props = defineProps({
    settings: Object,
    callbackUrl: String
});

const showFacebookSecret = ref(false);
const showLinkedInSecret = ref(false);
const showGoogleSecret = ref(false);

const facebookLocked = ref(true);  // Default: locked for safety
const linkedInLocked = ref(true);
const googleLocked = ref(true);

const formFacebook = useForm({
    app_id: props.settings.facebook_app_id || '',
    app_secret: props.settings.facebook_app_secret || ''
});

const formLinkedIn = useForm({
    linkedin_client_id: props.settings.linkedin_client_id || '',
    linkedin_client_secret: props.settings.linkedin_client_secret || ''
});

const formGoogle = useForm({
    google_client_id: props.settings.google_client_id || '',
    google_client_secret: props.settings.google_client_secret || ''
});

const saveFacebookSettings = () => {
    formFacebook.post(route('sm_panel.settings.update'), {
        onSuccess: () => {
            Swal.fire({
                title: 'Berhasil',
                text: 'Pengaturan Facebook berhasil disimpan!',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        },
        onError: () => {
            Swal.fire({
                title: 'Gagal',
                text: 'Terjadi kesalahan saat menyimpan pengaturan Facebook.',
                icon: 'error'
            });
        }
    });
};

const saveLinkedInSettings = () => {
    formLinkedIn.post(route('sm_panel.settings.update'), {
        onSuccess: () => {
            Swal.fire({
                title: 'Berhasil',
                text: 'Pengaturan LinkedIn berhasil disimpan!',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        },
        onError: () => {
            Swal.fire({
                title: 'Gagal',
                text: 'Terjadi kesalahan saat menyimpan pengaturan LinkedIn.',
                icon: 'error'
            });
        }
    });
};

const saveGoogleSettings = () => {
    formGoogle.post(route('sm_panel.settings.update'), {
        onSuccess: () => {
            Swal.fire({
                title: 'Berhasil',
                text: 'Pengaturan Google berhasil disimpan!',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        },
        onError: () => {
            Swal.fire({
                title: 'Gagal',
                text: 'Terjadi kesalahan saat menyimpan pengaturan Google.',
                icon: 'error'
            });
        }
    });
};
</script>

<style scoped>
.text-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.platform-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 70px;
    height: 70px;
    transition: transform 0.3s ease;
}

.platform-logo:hover {
    transform: scale(1.05);
}
</style>
