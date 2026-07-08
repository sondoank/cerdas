<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import PortalLayout from '@/Layouts/PortalLayout.vue';
import Swal from 'sweetalert2';
import { ref } from 'vue';
import VueFeather from 'vue-feather';

const props = defineProps({
    user: Object,
    credits: Number
});

const activeTab = ref('profile');

const form = useForm({
    name: props.user.name,
    phone: props.user.phone,
    company_name: props.user.company_name,
    position: props.user.position,
    industry: props.user.industry,
    website: props.user.website,
    alamat: props.user.alamat,
    avatar: null,
    company_logo: null,
});

const passwordForm = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const avatarPreview = ref(props.user.avatar ? '/' + props.user.avatar : null);
const logoPreview = ref(props.user.company_logo ? '/' + props.user.company_logo : null);

const handleAvatarChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.avatar = file;
        avatarPreview.value = URL.createObjectURL(file);
    }
};

const handleLogoChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.company_logo = file;
        logoPreview.value = URL.createObjectURL(file);
    }
};

const submit = () => {
    form.post(route('client.portal.profile.update'), {
        preserveScroll: true,
        onSuccess: () => {
            Swal.fire({
                title: __('Berhasil!'),
                text: __('Data profil Anda telah diperbarui.'),
                icon: 'success',
                confirmButtonColor: '#3b82f6'
            });
        },
    });
};

const showCurrent = ref(false);
const showNew = ref(false);
const showConfirm = ref(false);

const updatePassword = () => {
    passwordForm.post(route('client.portal.profile.password'), {
        preserveScroll: true,
        onSuccess: () => {
            passwordForm.reset();
            Swal.fire({
                title: __('Berhasil!'),
                text: __('Kata sandi Anda telah diperbarui.'),
                icon: 'success',
                confirmButtonColor: '#3b82f6'
            });
        },
    });
};
</script>

<template>
    <PortalLayout>
        <Head title="Pengaturan Akun & Keamanan" />

        <div class="container-fluid py-4 px-0">
            <!-- Header -->
            <div class="px-3 mb-4 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="fw-bold text-dark mb-1">{{ __('Pengaturan Akun & Keamanan') }}</h4>
                    <p class="text-muted x-small mb-0">{{ __('Kelola identitas bisnis dan amankan akses akun Anda.') }}</p>
                </div>
                <div class="badge bg-soft-primary text-primary rounded-pill px-3 py-2 fw-bold xxx-small tracking-wider uppercase shadow-sm border border-primary border-opacity-10">
                    <vue-feather type="zap" size="10" class="me-1"></vue-feather>
                    {{ user.produk || 'Professional Member' }}
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="px-3 mb-4">
                <div class="nav-tabs-wrapper bg-white shadow-sm rounded-4 p-2 d-inline-flex border border-light">
                    <button @click="activeTab = 'profile'" 
                        class="tab-btn px-4 py-2 rounded-3 transition-all d-flex align-items-center"
                        :class="activeTab === 'profile' ? 'active bg-primary text-white shadow-sm' : 'text-muted'"
                    >
                        <vue-feather type="user" size="14" class="me-2"></vue-feather>
                        {{ __('Identitas Bisnis') }}
                    </button>
                    <button @click="activeTab = 'security'" 
                        class="tab-btn px-4 py-2 rounded-3 transition-all d-flex align-items-center"
                        :class="activeTab === 'security' ? 'active bg-primary text-white shadow-sm' : 'text-muted'"
                    >
                        <vue-feather type="shield" size="14" class="me-2"></vue-feather>
                        {{ __('Keamanan Akun') }}
                    </button>
                </div>
            </div>

            <div class="px-3">
                <!-- TAB 1: PROFILE INFO -->
                <div v-if="activeTab === 'profile'" class="animate__animated animate__fadeInUp">
                    <form @submit.prevent="submit">
                        <div class="row g-4">
                            <!-- Left: PIC Info -->
                            <div class="col-md-5">
                                <div class="card border-0 shadow-sm rounded-4 h-100">
                                    <div class="card-header bg-white border-bottom border-light p-4">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-wrap-sm bg-primary-subtle text-primary me-3">
                                                <vue-feather type="user" size="18"></vue-feather>
                                            </div>
                                            <h6 class="fw-bold mb-0 text-dark">{{ __('Informasi PIC') }}</h6>
                                        </div>
                                    </div>
                                    <div class="card-body p-4">
                                         <div class="mb-4 text-center">
                                             <div class="avatar-xl mx-auto mb-3 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center h1 fw-bold position-relative overflow-hidden shadow-sm">
                                                 <img v-if="avatarPreview" :src="avatarPreview" class="w-100 h-100 object-fit-cover">
                                                 <span v-else>{{ user.name?.charAt(0) }}</span>
                                                 
                                                 <label for="avatar-upload" class="avatar-edit-overlay position-absolute bottom-0 start-0 w-100 bg-dark bg-opacity-50 text-white p-1 cursor-pointer transition-all">
                                                     <vue-feather type="camera" size="12"></vue-feather>
                                                     <input id="avatar-upload" type="file" class="d-none" @change="handleAvatarChange" accept="image/*">
                                                 </label>
                                             </div>
                                             <p class="xxx-small fw-bold text-muted uppercase tracking-widest mb-0">ID: #{{ user.id }}</p>
                                         </div>
                                        
                                        <div class="mb-3">
                                            <label class="xxx-small fw-bold text-muted uppercase tracking-wider mb-2 d-block">{{ __('Nama Lengkap PIC') }}</label>
                                            <input v-model="form.name" type="text" class="form-control form-control-sm rounded-3 border-light bg-light px-3" :placeholder="__('Nama lengkap Anda...')">
                                            <div v-if="form.errors.name" class="text-danger xx-small mt-1">{{ form.errors.name }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="xxx-small fw-bold text-muted uppercase tracking-wider mb-2 d-block">{{ __('Jabatan / Posisi') }}</label>
                                            <input v-model="form.position" type="text" class="form-control form-control-sm rounded-3 border-light bg-light px-3" :placeholder="__('Misal: Marketing Manager...')">
                                        </div>
                                        <div class="mb-3">
                                            <label class="xxx-small fw-bold text-muted uppercase tracking-wider mb-2 d-block">{{ __('WhatsApp PIC') }}</label>
                                            <input v-model="form.phone" type="text" class="form-control form-control-sm rounded-3 border-light bg-light px-3" :placeholder="__('Nomor WA aktif...')">
                                        </div>
                                        <div class="mb-0">
                                            <label class="xxx-small fw-bold text-muted uppercase tracking-wider mb-2 d-block">{{ __('Email Akun') }}</label>
                                            <div class="p-2 px-3 bg-light-subtle rounded-3 text-muted small border">{{ user.email }}</div>
                                            <span class="xxx-small text-muted-light mt-1 d-block italic">{{ __('Email tidak dapat diubah demi keamanan.') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right: Company Info -->
                            <div class="col-md-7">
                                <div class="card border-0 shadow-sm rounded-4 h-100">
                                    <div class="card-header bg-white border-bottom border-light p-4">
                                        <div class="d-flex align-items-center">
                                            <div class="icon-wrap-sm bg-success-subtle text-success me-3">
                                                <vue-feather type="briefcase" size="18"></vue-feather>
                                            </div>
                                            <h6 class="fw-bold mb-0 text-dark">{{ __('Identitas Perusahaan / Brand') }}</h6>
                                        </div>
                                    </div>
                                    <div class="card-body p-4">
                                         <div class="row g-3">
                                             <div class="col-12 mb-3">
                                                 <label class="xxx-small fw-bold text-muted uppercase tracking-wider mb-2 d-block">{{ __('Logo Perusahaan / Brand') }}</label>
                                                 <div class="d-flex align-items-center bg-light p-3 rounded-4 border border-dashed">
                                                     <div class="logo-preview-box me-3 bg-white border rounded-3 d-flex align-items-center justify-content-center overflow-hidden" style="width: 80px; height: 80px;">
                                                         <img v-if="logoPreview" :src="logoPreview" class="w-100 h-100 object-fit-contain p-1">
                                                         <vue-feather v-else type="image" size="24" class="text-muted-light"></vue-feather>
                                                     </div>
                                                     <div>
                                                         <label for="logo-upload" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold xx-small cursor-pointer shadow-sm">
                                                             <vue-feather type="upload" size="12" class="me-2"></vue-feather>
                                                             {{ __('UNGGAH LOGO') }}
                                                             <input id="logo-upload" type="file" class="d-none" @change="handleLogoChange" accept="image/*">
                                                         </label>
                                                         <p class="xxx-small text-muted mt-2 mb-0 italic text-opacity-50">{{ __('Maksimal 2MB (JPG/PNG)') }}</p>
                                                     </div>
                                                 </div>
                                             </div>
                                             <div class="col-md-7">
                                                 <label class="xxx-small fw-bold text-muted uppercase tracking-wider mb-2 d-block">{{ __('Nama Perusahaan / Bisnis') }}</label>
                                                 <input v-model="form.company_name" type="text" class="form-control form-control-sm rounded-3 border-light bg-light px-3" :placeholder="__('Nama PT / Toko / Brand...')">
                                             </div>
                                            <div class="col-md-6">
                                                <label class="xxx-small fw-bold text-muted uppercase tracking-wider mb-2 d-block">{{ __('Bidang Industri') }}</label>
                                                <select v-model="form.industry" class="form-select form-select-sm rounded-3 border-light bg-light px-3">
                                                    <option value="">{{ __('Pilih Industri...') }}</option>
                                                    <option value="Retail">{{ __('Retail / E-commerce') }}</option>
                                                    <option value="F&B">{{ __('F&B / Kuliner') }}</option>
                                                    <option value="Properti">{{ __('Properti') }}</option>
                                                    <option value="Pendidikan">{{ __('Pendidikan') }}</option>
                                                    <option value="Kesehatan">{{ __('Kesehatan') }}</option>
                                                    <option value="Layanan">{{ __('Jasa / Layanan') }}</option>
                                                    <option value="Lainnya">{{ __('Lainnya') }}</option>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label class="xxx-small fw-bold text-muted uppercase tracking-wider mb-2 d-block">{{ __('Website Resmi (Opsional)') }}</label>
                                                <input v-model="form.website" type="text" class="form-control form-control-sm rounded-3 border-light bg-light px-3" placeholder="https://www.perusahaan.com">
                                            </div>
                                            <div class="col-12">
                                                <label class="xxx-small fw-bold text-muted uppercase tracking-wider mb-2 d-block">{{ __('Alamat Lengkap Kantor') }}</label>
                                                <textarea v-model="form.alamat" rows="3" class="form-control form-control-sm rounded-3 border-light bg-light px-3" :placeholder="__('Alamat lengkap perusahaan...')"></textarea>
                                            </div>
                                        </div>

                                        <div class="mt-4 pt-4 border-top d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm transition-all hover-scale" :disabled="form.processing">
                                                <vue-feather v-if="!form.processing" type="save" size="14" class="me-2"></vue-feather>
                                                {{ form.processing ? __('Menyimpan...') : __('SIMPAN PERUBAHAN') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- TAB 2: SECURITY / PASSWORD -->
                <div v-if="activeTab === 'security'" class="animate__animated animate__fadeInUp">
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-header bg-white border-bottom border-light p-4 d-flex align-items-center">
                                    <div class="icon-wrap-sm bg-danger-subtle text-danger me-3">
                                        <vue-feather type="lock" size="18"></vue-feather>
                                    </div>
                                    <h6 class="fw-bold mb-0 text-dark">{{ __('Ganti Kata Sandi') }}</h6>
                                </div>
                                <div class="card-body p-4">
                                    <form @submit.prevent="updatePassword">
                                        <div class="mb-4">
                                            <label class="xxx-small fw-bold text-muted uppercase tracking-wider mb-2 d-block">{{ __('Kata Sandi Saat Ini') }}</label>
                                            <div class="input-group input-group-sm">
                                                <input v-model="passwordForm.current_password" :type="showCurrent ? 'text' : 'password'" class="form-control rounded-start-3 border-light bg-light px-3" :placeholder="__('Masukkan sandi lama...')">
                                                <button type="button" @click="showCurrent = !showCurrent" class="input-group-text bg-light border-light text-muted px-3 rounded-end-3 transition-all">
                                                    <vue-feather :type="showCurrent ? 'eye-off' : 'eye'" size="14"></vue-feather>
                                                </button>
                                            </div>
                                            <div v-if="passwordForm.errors.current_password" class="text-danger xx-small mt-1">{{ passwordForm.errors.current_password }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="xxx-small fw-bold text-muted uppercase tracking-wider mb-2 d-block">{{ __('Kata Sandi Baru') }}</label>
                                            <div class="input-group input-group-sm">
                                                <input v-model="passwordForm.password" :type="showNew ? 'text' : 'password'" class="form-control rounded-start-3 border-light bg-light px-3" :placeholder="__('Minimal 8 karakter...')">
                                                <button type="button" @click="showNew = !showNew" class="input-group-text bg-light border-light text-muted px-3 rounded-end-3 transition-all">
                                                    <vue-feather :type="showNew ? 'eye-off' : 'eye'" size="14"></vue-feather>
                                                </button>
                                            </div>
                                            <div v-if="passwordForm.errors.password" class="text-danger xx-small mt-1">{{ passwordForm.errors.password }}</div>
                                        </div>
                                        <div class="mb-4">
                                            <label class="xxx-small fw-bold text-muted uppercase tracking-wider mb-2 d-block">{{ __('Konfirmasi Kata Sandi Baru') }}</label>
                                            <div class="input-group input-group-sm">
                                                <input v-model="passwordForm.password_confirmation" :type="showConfirm ? 'text' : 'password'" class="form-control rounded-start-3 border-light bg-light px-3" :placeholder="__('Ulangi sandi baru...')">
                                                <button type="button" @click="showConfirm = !showConfirm" class="input-group-text bg-light border-light text-muted px-3 rounded-end-3 transition-all">
                                                    <vue-feather :type="showConfirm ? 'eye-off' : 'eye'" size="14"></vue-feather>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="alert alert-warning border-0 rounded-3 p-3 mb-4 d-flex">
                                            <vue-feather type="alert-triangle" size="16" class="me-2 flex-shrink-0 mt-1"></vue-feather>
                                            <div class="xxx-small">{{ __('Pastikan Anda menggunakan kombinasi huruf dan angka agar akun Anda tetap aman.') }}</div>
                                        </div>
                                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm transition-all hover-scale" :disabled="passwordForm.processing">
                                            <vue-feather v-if="!passwordForm.processing" type="shield" size="14" class="me-2"></vue-feather>
                                            {{ passwordForm.processing ? __('Memproses...') : __('PERBARUI KATA SANDI') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>

<style scoped>
.nav-tabs-wrapper { border: 1px solid #f1f5f9; }
.tab-btn { border: none; background: transparent; font-size: 0.82rem; font-weight: 600; cursor: pointer; }
.tab-btn.active { pointer-events: none; }

.avatar-xl {
    width: 80px;
    height: 80px;
    font-size: 32px;
}

.avatar-edit-overlay {
    opacity: 0;
    visibility: hidden;
}

.avatar-xl:hover .avatar-edit-overlay {
    opacity: 1;
    visibility: visible;
}

.icon-wrap-sm {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
}

.bg-primary-subtle { background-color: #eff6ff; }
.bg-success-subtle { background-color: #f0fdf4; }
.bg-danger-subtle { background-color: #fef2f2; }
.bg-soft-primary { background-color: #eff6ff; }

.x-small { font-size: 12px; }
.xx-small { font-size: 11px; }
.xxx-small { font-size: 10px; }
.tracking-wider { letter-spacing: 0.05em; }
.tracking-widest { letter-spacing: 0.1em; }

.form-control:focus, .form-select:focus {
    background-color: white !important;
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1) !important;
}
.hover-scale:hover { transform: scale(1.02); }
.transition-all { transition: all 0.3s ease; }
</style>
