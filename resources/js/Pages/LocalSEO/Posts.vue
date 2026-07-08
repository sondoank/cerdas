<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from 'axios';
import Swal from 'sweetalert2';

defineOptions({ layout: MainLayout });

const props = defineProps({
    accounts: Array
});

const form = useForm({
    account_id: props.accounts.length > 0 ? props.accounts[0].id : '',
    summary: '',
    action_type: '',
    action_url: ''
});

const isGenerating = ref(false);
const isPosting = ref(false);

const generateAiPost = async () => {
    if (!form.summary && !confirm('Generate postingan otomatis berdasarkan topik default?')) return;
    
    isGenerating.value = true;
    try {
        const response = await axios.post(route('sm_panel.generate-caption'), {
            topic: form.summary || 'Promosi bisnis lokal menarik',
            platform: 'Google Maps',
            style: 'persuasive'
        });
        
        if (response.data.success) {
            form.summary = response.data.caption;
        }
    } catch (error) {
        Swal.fire({ title: 'Error', text: 'Gagal generate konten AI', icon: 'error' });
    } finally {
        isGenerating.value = false;
    }
};

const submitPost = () => {
    if (!form.account_id) {
        Swal.fire({ title: 'Error', text: 'Pilih lokasi terlebih dahulu', icon: 'error' });
        return;
    }

    isPosting.value = true;
    form.post(route('local-seo.posts.create'), {
        onSuccess: () => {
            Swal.fire({
                title: 'Berhasil!',
                text: 'Postingan telah diterbitkan ke Google Maps.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
            form.reset('summary', 'action_type', 'action_url');
        },
        onError: (errors) => {
            Swal.fire({
                title: 'Gagal',
                text: Object.values(errors).join('\n') || 'Terjadi kesalahan saat posting',
                icon: 'error'
            });
        },
        onFinish: () => {
            isPosting.value = false;
        }
    });
};

const actionTypes = [
    { value: '', label: 'Tanpa Tombol' },
    { value: 'BOOK', label: 'Book (Reservasi)' },
    { value: 'ORDER', label: 'Order Online' },
    { value: 'SHOP', label: 'Beli Sekarang' },
    { value: 'LEARN_MORE', label: 'Pelajari Lebih Lanjut' },
    { value: 'SIGN_UP', label: 'Daftar' },
    { value: 'CALL', label: 'Hubungi Sekarang' },
];
</script>

<template>
    <Head title="Postingan Google Maps" />
    
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">Google Local Post</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><Link href="/dashboard">Dashboard</Link></li>
                            <li class="breadcrumb-item">Local SEO</li>
                            <li class="breadcrumb-item active">Posts</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <div class="d-flex align-items-center mb-2">
                                <div class="bg-primary-light rounded-circle p-2 me-2">
                                    <i class="fab fa-google text-primary"></i>
                                </div>
                                <h5 class="fw-bold mb-0">Buat Postingan Baru</h5>
                            </div>
                            <p class="text-muted small">Update ini akan muncul di profil Google Maps Anda selama 7 hari atau lebih.</p>
                        </div>
                        
                        <div class="card-body p-4">
                            <form @submit.prevent="submitPost" v-if="accounts.length > 0">
                                <!-- Location Selection -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold">Pilih Lokasi Bisnis</label>
                                    <select v-model="form.account_id" class="form-select form-select-lg rounded-3">
                                        <option v-for="acc in accounts" :key="acc.id" :value="acc.id">
                                            {{ acc.account_name }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Post Content -->
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label fw-bold mb-0">Isi Postingan / Update</label>
                                        <button type="button" @click="generateAiPost" class="btn btn-sm btn-soft-primary rounded-pill px-3" :disabled="isGenerating">
                                            <i class="fas fa-robot me-1" :class="{'fa-spin': isGenerating}"></i>
                                            Bantu Tulis dengan AI
                                        </button>
                                    </div>
                                    <textarea v-model="form.summary" class="form-control rounded-3" rows="6" placeholder="Tulis penawaran, update, atau berita terbaru bisnis Anda di sini..."></textarea>
                                    <small class="text-muted">{{ form.summary.length }} / 1500 karakter</small>
                                </div>

                                <!-- Call to Action -->
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Tombol Aksi (Optional)</label>
                                        <select v-model="form.action_type" class="form-select rounded-3">
                                            <option v-for="type in actionTypes" :key="type.value" :value="type.value">
                                                {{ type.label }}
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-6" v-if="form.action_type && form.action_type !== 'CALL'">
                                        <label class="form-label fw-bold">Link Tujuan</label>
                                        <input v-model="form.action_url" type="url" class="form-control rounded-3" placeholder="https://website-anda.com/promo">
                                    </div>
                                </div>

                                <div class="hr-text text-muted my-4">PREVIEW</div>

                                <!-- Preview Box -->
                                <div class="post-preview p-4 rounded-4 border bg-light mb-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="avatar-sm bg-secondary rounded-circle me-2"></div>
                                        <div>
                                            <div class="fw-bold small">{{ accounts.find(a => a.id === form.account_id)?.account_name || 'Nama Bisnis' }}</div>
                                            <div class="text-muted" style="font-size: 10px;">Baru saja</div>
                                        </div>
                                    </div>
                                    <p class="small mb-3 white-space-pre">{{ form.summary || 'Pratinjau konten postingan Anda di sini...' }}</p>
                                    <button v-if="form.action_type" class="btn btn-primary btn-sm rounded-pill px-4 w-100 fw-bold">
                                        {{ actionTypes.find(t => t.value === form.action_type)?.label }}
                                    </button>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold shadow-sm" :disabled="isPosting">
                                        <i class="fas fa-paper-plane me-2" v-if="!isPosting"></i>
                                        <span class="spinner-border spinner-border-sm me-2" v-else></span>
                                        Terbitkan Postingan
                                    </button>
                                </div>
                            </form>

                            <!-- No accounts state -->
                            <div v-else class="text-center py-5">
                                <div class="mb-4">
                                    <i class="fas fa-exclamation-circle text-warning fa-4x opacity-25"></i>
                                </div>
                                <h5 class="fw-bold">Belum Ada Lokasi Terhubung</h5>
                                <p class="text-muted">Hubungkan Google Business Profile Anda terlebih dahulu untuk mulai memposting.</p>
                                <Link href="/local-seo/profile" class="btn btn-primary rounded-pill px-4">
                                    Hubungkan Sekarang
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.text-gradient {
    background: linear-gradient(45deg, #4285F4, #34A853);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}
.bg-primary-light {
    background-color: rgba(66, 133, 244, 0.1);
}
.btn-soft-primary {
    background-color: rgba(66, 133, 244, 0.1);
    color: #4285F4;
    border: none;
}
.btn-soft-primary:hover {
    background-color: #4285F4;
    color: white;
}
.white-space-pre {
    white-space: pre-wrap;
}
.hr-text {
    display: flex;
    align-items: center;
    text-align: center;
    font-size: 10px;
    font-weight: bold;
    letter-spacing: 1px;
}
.hr-text::before, .hr-text::after {
    content: '';
    flex: 1;
    border-bottom: 1px solid rgba(0,0,0,0.1);
}
.hr-text::before { margin-right: .5em; }
.hr-text::after { margin-left: .5em; }

.post-preview {
    max-width: 400px;
    margin: 0 auto;
}
</style>
