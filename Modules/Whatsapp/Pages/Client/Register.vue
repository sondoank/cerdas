<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import VueFeather from 'vue-feather';

const form = useForm({
    name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
    terms: false,
});

const showPassword = ref(false);

const submit = () => {
    form.post(route('client.portal.register.submit'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Pendaftaran Mitra Portal | AiWhat" />

    <div class="auth-premium-wrapper d-flex align-items-center justify-content-center min-vh-100 font-jakarta">
        <!-- Animated Background Elements -->
        <div class="glow-sphere sphere-1"></div>
        <div class="glow-sphere sphere-2"></div>
        <div class="glow-sphere sphere-3"></div>

        <div class="container z-index-10">
            <div class="row justify-content-center">
                <div class="col-md-5" data-aos="fade-up">
                    <!-- Brand Identity -->
                    <div class="text-center mb-5 mt-4">
                        <img :src="'/assets/img/new-logo-aiwhat.png'" alt="AiWhat" class="main-logo">
                        <h2 class="fw-extrabold text-white mb-2 tracking-tight mt-3">Portal <span class="text-gradient">Mitra Bisnis</span></h2>
                        <p class="text-white-50 opacity-75 small px-4">Solusi Cerdas Kelola Data Pelanggan & Notifikasi OTP Official dalam satu ekosistem.</p>
                    </div>

                    <!-- Glass Card -->
                    <div class="glass-card shadow-premium rounded-5 overflow-hidden border-glass animate-fade-in">
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-primary-soft p-2 rounded-3 me-3">
                                    <vue-feather type="user-plus" size="20" class="text-premium"></vue-feather>
                                </div>
                                <h4 class="fw-bold mb-0 text-white">Daftar Mitra Baru</h4>
                            </div>

                            <form @submit.prevent="submit" class="premium-form">
                                <!-- Name -->
                                <div class="mb-4">
                                    <label class="form-label-premium">NAMA LENGKAP</label>
                                    <div class="input-group-premium">
                                        <vue-feather type="user" size="18" class="icon"></vue-feather>
                                        <input v-model="form.name" type="text" class="input-field" placeholder="Masukkan nama Anda..." required autofocus>
                                    </div>
                                    <div v-if="form.errors.name" class="error-msg">{{ form.errors.name }}</div>
                                </div>

                                <!-- Email -->
                                <div class="mb-4">
                                    <label class="form-label-premium">EMAIL BISNIS</label>
                                    <div class="input-group-premium">
                                        <vue-feather type="mail" size="18" class="icon"></vue-feather>
                                        <input v-model="form.email" type="email" class="input-field" placeholder="nama@perusahaan.com" required>
                                    </div>
                                    <div v-if="form.errors.email" class="error-msg">{{ form.errors.email }}</div>
                                </div>

                                <!-- Phone -->
                                <div class="mb-4">
                                    <label class="form-label-premium">WHATSAPP AKTIF</label>
                                    <div class="input-group-premium">
                                        <vue-feather type="phone" size="18" class="icon"></vue-feather>
                                        <input v-model="form.phone" type="text" class="input-field" placeholder="62812..." required>
                                    </div>
                                    <div v-if="form.errors.phone" class="error-msg">{{ form.errors.phone }}</div>
                                </div>

                                <!-- Passwords Row -->
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label-premium">KATA SANDI</label>
                                        <div class="input-group-premium">
                                            <input v-model="form.password" :type="showPassword ? 'text' : 'password'" class="input-field no-icon" placeholder="••••••••" required>
                                            <span class="password-toggle" @click="showPassword = !showPassword">
                                                <vue-feather :type="showPassword ? 'eye-off' : 'eye'" size="16"></vue-feather>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label-premium">KONFIRMASI</label>
                                        <div class="input-group-premium">
                                            <input v-model="form.password_confirmation" :type="showPassword ? 'text' : 'password'" class="input-field no-icon" placeholder="••••••••" required>
                                        </div>
                                    </div>
                                    <div v-if="form.errors.password" class="col-12 error-msg">{{ form.errors.password }}</div>
                                </div>

                                <button type="submit" class="btn btn-premium-primary w-100 py-3 rounded-4 fw-bold mb-4" :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    DAFTAR MITRA SEKARANG
                                    <vue-feather type="arrow-right" size="18" class="ms-2"></vue-feather>
                                </button>

                                <div class="divider-premium mb-4">
                                    <span>ATAU DAFTAR DENGAN</span>
                                </div>

                                <a href="/auth/google?type=portal" class="btn btn-google-glass w-100 py-3 rounded-4 fw-bold d-flex align-items-center justify-content-center gap-3">
                                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google" style="width: 20px;">
                                    Google Account
                                </a>

                                <div class="text-center mt-4">
                                    <p class="text-white-50 small mb-0">Sudah punya akun Mitra? <Link :href="'/login'" class="text-primary fw-bold text-decoration-none hover-glow">Login ke Portal</Link></p>
                                </div>
                            </form>
                        </div>
                        <div class="card-footer-glass text-center pb-4">
                            <p class="text-white-50 x-small px-5">Dengan mendaftar, Anda menyetujui <a href="#" class="text-white">Ketentuan Layanan</a> dan <a href="#" class="text-white">Kebijakan Privasi</a>.</p>
                        </div>
                    </div>

                    <!-- Subtle Footer Links -->
                    <div class="text-center mt-5 mb-5 opacity-50 hover-opacity-100 transition-all">
                        <Link :href="'/'" class="text-white small text-decoration-none mx-3">Website Utama</Link>
                        <a href="#" class="text-white small text-decoration-none mx-3">Pusat Bantuan</a>
                        <a href="#" class="text-white small text-decoration-none mx-3">Dokumentasi API</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }

.auth-premium-wrapper {
    background: #0f172a;
    position: relative;
    overflow: hidden;
}

/* Glow Spheres Background */
.glow-sphere {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    z-index: 1;
    opacity: 0.4;
}
.sphere-1 {
    width: 400px; height: 400px;
    background: radial-gradient(circle, #fbbf24 0%, transparent 70%);
    top: -100px; left: -100px;
    opacity: 0.2;
}
.sphere-2 {
    width: 500px; height: 500px;
    background: radial-gradient(circle, #f59e0b 0%, transparent 70%);
    bottom: -150px; right: -100px;
    opacity: 0.15;
}
.sphere-3 {
    width: 300px; height: 300px;
    background: radial-gradient(circle, #d97706 0%, transparent 70%);
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    opacity: 0.1;
}

.z-index-10 { z-index: 10; position: relative; }

.main-logo {
    height: 60px;
    width: auto;
    display: block;
    margin: 0 auto;
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
}

.text-gradient {
    background: linear-gradient(135deg, #fde047 0%, #fbbf24 50%, #d97706 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.fw-extrabold { font-weight: 800; }
.tracking-tight { letter-spacing: -0.025em; }

/* Glass Card */
.glass-card {
    background: rgba(255, 255, 255, 0.03);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(251, 191, 36, 0.1);
}

.text-premium {
    color: #fbbf24 !important;
}

.shadow-premium {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

.bg-primary-soft {
    background: rgba(251, 191, 36, 0.1);
}

/* Form Styling */
.form-label-premium {
    font-size: 0.65rem;
    font-weight: 800;
    color: rgba(255,255,255,0.5);
    margin-bottom: 8px;
    display: block;
    letter-spacing: 0.1em;
}

.input-group-premium {
    position: relative;
    display: flex;
    align-items: center;
}

.input-group-premium .icon {
    position: absolute;
    left: 16px;
    color: rgba(255,255,255,0.3);
    transition: color 0.3s;
}

.input-field {
    width: 100%;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 12px 16px 12px 48px;
    color: white;
    font-size: 0.9rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.input-field.no-icon { padding-left: 16px; }

.input-field:focus {
    background: rgba(255, 255, 255, 0.08);
    border-color: #fbbf24;
    box-shadow: 0 0 0 4px rgba(251, 191, 36, 0.1);
    outline: none;
}

.input-field:focus + .icon { color: #fbbf24; }

.password-toggle {
    position: absolute;
    right: 16px;
    color: rgba(255,255,255,0.3);
    cursor: pointer;
    transition: color 0.3s;
}
.password-toggle:hover { color: white; }

.error-msg {
    color: #ef4444;
    font-size: 0.75rem;
    margin-top: 6px;
}

/* Buttons */
.btn-premium-primary {
    background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%);
    border: none;
    color: #0b0f1a;
    box-shadow: 0 10px 15px -3px rgba(251, 191, 36, 0.4);
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.btn-premium-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 20px 25px -5px rgba(251, 191, 36, 0.5);
    color: #0b0f1a;
}

.divider-premium {
    display: flex;
    align-items: center;
    text-align: center;
    color: rgba(255,255,255,0.2);
    font-size: 0.65rem;
    font-weight: 700;
}
.divider-premium::before, .divider-premium::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}
.divider-premium span { padding: 0 15px; }

.btn-google-glass {
    background: rgba(255, 255, 255, 0.9);
    border: none;
    color: #1f2937;
    transition: all 0.3s;
}
.btn-google-glass:hover {
    background: white;
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.hover-glow:hover {
    text-shadow: 0 0 10px rgba(251, 191, 36, 0.5);
}

.card-footer-glass {
    background: rgba(255,255,255,0.02);
    border-top: 1px solid rgba(255,255,255,0.05);
    padding-top: 20px;
}

.x-small { font-size: 0.65rem; }

.animate-fade-in {
    animation: fadeInUp 0.8s ease-out forwards;
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.transition-all { transition: all 0.3s ease; }
.hover-opacity-100:hover { opacity: 1 !important; }
</style>
