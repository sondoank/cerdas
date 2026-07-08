<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from 'axios';
import Swal from 'sweetalert2';

defineOptions({ layout: MainLayout });

const props = defineProps({
    reviews: Array,
    accounts: Array
});

const activeReview = ref(null);
const aiReplyModal = ref(false);
const isGenerating = ref(false);
const generatedReply = ref('');
const isPosting = ref(false);

const openAiReply = (review) => {
    activeReview.value = review;
    generatedReply.value = '';
    aiReplyModal.value = true;
};

const generateAiReply = async () => {
    if (!activeReview.value) return;
    
    isGenerating.value = true;
    try {
        const response = await axios.post(route('local-seo.generate-ai-reply'), {
            review_text: activeReview.value.comment || '(Tidak ada teks ulasan)',
            reviewer_name: activeReview.value.reviewer?.displayName || 'Pelanggan',
            star_rating: activeReview.value.starRating
        });
        
        if (response.data.success) {
            generatedReply.value = response.data.reply;
        }
    } catch (error) {
        Swal.fire({
            title: 'Error',
            text: error.response?.data?.error || 'Gagal generate balasan AI',
            icon: 'error'
        });
    } finally {
        isGenerating.value = false;
    }
};

const postReply = async () => {
    if (!activeReview.value || !generatedReply.value) return;
    
    isPosting.value = true;
    try {
        const response = await axios.post(route('local-seo.post-reply'), {
            account_id: activeReview.value.account_id,
            review_name: activeReview.value.name,
            reply_text: generatedReply.value
        });
        
        if (response.data.success) {
            Swal.fire({
                title: 'Berhasil!',
                text: response.data.message,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
            aiReplyModal.value = false;
            router.reload();
        }
    } catch (error) {
        Swal.fire({
            title: 'Gagal',
            text: error.response?.data?.error || 'Gagal kirim balasan ke Google',
            icon: 'error'
        });
    } finally {
        isPosting.value = false;
    }
};

const formatRating = (rating) => {
    const r = rating === 'FIVE' ? 5 : (rating === 'FOUR' ? 4 : (rating === 'THREE' ? 3 : (rating === 'TWO' ? 2 : 1)));
    return r;
};

const formatDate = (dateStr) => {
    const date = new Date(dateStr);
    return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
};
</script>

<template>
    <Head title="Manajemen Review AI" />
    
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">AI Review Manager</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><Link href="/dashboard">Dashboard</Link></li>
                            <li class="breadcrumb-item">Local SEO</li>
                            <li class="breadcrumb-item active">Reviews</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row" v-if="reviews.length > 0">
                <!-- Review Summary Cards -->
                <div class="col-md-3 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <h6 class="text-muted mb-3">Total Reviews</h6>
                            <h3 class="fw-bold mb-0">{{ reviews.length }}</h3>
                            <div class="mt-3 progress" style="height: 6px;">
                                <div class="progress-bar bg-primary" style="width: 100%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <h6 class="text-muted mb-3">Perlu Balasan</h6>
                            <h3 class="fw-bold mb-0 text-warning">{{ reviews.filter(r => !r.reviewReply).length }}</h3>
                            <div class="mt-3 progress" style="height: 6px;">
                                <div class="progress-bar bg-warning" :style="{ width: (reviews.filter(r => !r.reviewReply).length / reviews.length * 100) + '%' }"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden" v-if="reviews.length > 0">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold mb-0">Ulasan Google Maps Terbaru</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Pelanggan</th>
                                            <th>Rating</th>
                                            <th>Ulasan</th>
                                            <th>Lokasi</th>
                                            <th>Status Balasan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="review in reviews" :key="review.name">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm me-2">
                                                        <img :src="review.reviewer?.profilePhotoUrl" class="rounded-circle" width="32" v-if="review.reviewer?.profilePhotoUrl">
                                                        <div class="avatar-title rounded-circle bg-soft-primary text-primary" v-else>
                                                            {{ review.reviewer?.displayName?.charAt(0) }}
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ review.reviewer?.displayName }}</div>
                                                        <small class="text-muted">{{ formatDate(review.createTime) }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-warning">
                                                    <template v-for="n in 5" :key="n">
                                                        <i class="fas fa-star" v-if="n <= formatRating(review.starRating)"></i>
                                                        <i class="far fa-star" v-else></i>
                                                    </template>
                                                </div>
                                            </td>
                                            <td style="max-width: 300px;">
                                                <p class="mb-0 text-truncate-2" :title="review.comment">
                                                    {{ review.comment || '(Tanpa ulasan teks)' }}
                                                </p>
                                            </td>
                                            <td>
                                                <span class="badge bg-soft-info text-info rounded-pill">{{ review.location_name }}</span>
                                            </td>
                                            <td>
                                                <span v-if="review.reviewReply" class="badge bg-soft-success text-success rounded-pill">
                                                    <i class="fas fa-check-circle me-1"></i> Sudah Dibalas
                                                </span>
                                                <span v-else class="badge bg-soft-warning text-warning rounded-pill">
                                                    <i class="fas fa-clock me-1"></i> Belum Dibalas
                                                </span>
                                            </td>
                                            <td>
                                                <button v-if="!review.reviewReply" @click="openAiReply(review)" class="btn btn-sm btn-primary rounded-pill px-3">
                                                    <i class="fas fa-robot me-1"></i> Balas AI
                                                </button>
                                                <button v-else class="btn btn-sm btn-outline-secondary rounded-pill px-3" disabled>
                                                    Telah Dibalas
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Placeholder/Empty State -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden" v-else>
                        <div class="card-body p-5 text-center">
                            <div class="mb-4">
                                <div class="avatar-xxl bg-primary-light rounded-circle mx-auto d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                    <i class="feather feather-message-circle text-primary fs-1"></i>
                                </div>
                            </div>
                            <h2 class="fw-bold mb-3">Belum Ada Ulasan</h2>
                            <p class="text-muted mb-4 mx-auto" style="max-width: 600px;">
                                Belum ada ulasan yang ditarik dari Google Business Profile Anda. 
                                Pastikan Anda telah menghubungkan lokasi bisnis Anda.
                            </p>
                            <Link href="/local-seo/profile" class="btn btn-primary px-5 py-2 rounded-pill fw-bold shadow-sm">
                                Periksa Profil Google
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Guide Section -->
            <div class="row mt-5 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0 text-primary">
                                <i class="fas fa-lightbulb me-2"></i> Mengelola Ulasan dengan AI
                            </h5>
                            <p class="text-muted small mt-1">Gunakan kekuatan AI untuk membangun reputasi bisnis yang luar biasa</p>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="row g-4">
                                <!-- Guide 1: Auto Pull -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(66, 133, 244, 0.05); border: 1px dashed rgba(66, 133, 244, 0.2);">
                                        <h6 class="fw-bold mb-2">Tarik Ulasan Otomatis</h6>
                                        <p class="small text-muted mb-0">
                                            Sistem secara otomatis menarik semua ulasan terbaru dari Google Maps Anda tanpa perlu input manual satu per satu.
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 2: AI Reply -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(52, 168, 83, 0.05); border: 1px dashed rgba(52, 168, 83, 0.2);">
                                        <h6 class="fw-bold mb-2">Balasan Cerdas AI</h6>
                                        <p class="small text-muted mb-0">
                                            Klik tombol <strong>Balas AI</strong> untuk membiarkan asisten cerdas kami menyusun draf balasan yang sopan dan relevan sesuai rating pelanggan.
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 3: Review & Edit -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(124, 58, 237, 0.05); border: 1px dashed rgba(124, 58, 237, 0.2);">
                                        <h6 class="fw-bold mb-2">Kebebasan Mengedit</h6>
                                        <p class="small text-muted mb-0">
                                            Anda memegang kendali penuh. Anda dapat meninjau dan mengedit hasil draf AI sebelum benar-benar mempostingnya ke publik.
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 4: Fast Response -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(251, 188, 5, 0.05); border: 1px dashed rgba(251, 188, 5, 0.2);">
                                        <h6 class="fw-bold mb-2">Respon Cepat</h6>
                                        <p class="small text-muted mb-0">
                                            Membalas ulasan dengan cepat meningkatkan nilai bisnis Anda di mata Google dan calon pelanggan baru di masa depan.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Reply Modal -->
    <div v-if="aiReplyModal" class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 bg-primary text-white p-4">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-robot me-2"></i> AI Review Assistant
                    </h5>
                    <button type="button" class="btn-close btn-close-white" @click="aiReplyModal = false"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="review-box mb-4 p-3 bg-light rounded-3 border">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold">{{ activeReview?.reviewer?.displayName }}</span>
                            <div class="text-warning">
                                <template v-for="n in 5" :key="n">
                                    <i class="fas fa-star" v-if="n <= formatRating(activeReview?.starRating)"></i>
                                </template>
                            </div>
                        </div>
                        <p class="mb-0 text-muted italic">"{{ activeReview?.comment || '(Tidak ada teks)' }}"</p>
                    </div>

                    <div class="form-group mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="fw-bold">Balasan AI (Bisa diedit)</label>
                            <button @click="generateAiReply" class="btn btn-sm btn-outline-primary" :disabled="isGenerating">
                                <i class="fas fa-sync-alt me-1" :class="{'fa-spin': isGenerating}"></i>
                                {{ generatedReply ? 'Generate Ulang' : 'Generate Sekarang' }}
                            </button>
                        </div>
                        <textarea v-model="generatedReply" class="form-control" rows="5" placeholder="Gunakan tombol generate untuk membuat balasan otomatis..." :readonly="isGenerating"></textarea>
                    </div>

                    <div class="alert alert-info small" v-if="generatedReply">
                        <i class="feather feather-info me-1"></i> Tips: Anda dapat mengedit teks di atas sebelum mengirimkannya ke Google Maps.
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light px-4 rounded-pill" @click="aiReplyModal = false">Batal</button>
                    <button type="button" class="btn btn-primary px-4 rounded-pill fw-bold" :disabled="!generatedReply || isPosting" @click="postReply">
                        <i class="fas fa-paper-plane me-2" v-if="!isPosting"></i>
                        <span class="spinner-border spinner-border-sm me-2" v-else></span>
                        Kirim Balasan
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.text-gradient {
    background: linear-gradient(45deg, #4285F4, #7c3aed);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}
.bg-soft-primary { background-color: rgba(66, 133, 244, 0.1); }
.bg-soft-success { background-color: rgba(52, 168, 83, 0.1); }
.bg-soft-warning { background-color: rgba(251, 188, 5, 0.1); }
.bg-soft-info { background-color: rgba(0, 184, 212, 0.1); }
.text-truncate-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.bg-primary-light { background-color: rgba(66, 133, 244, 0.1); }
.avatar-title {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}
</style>
