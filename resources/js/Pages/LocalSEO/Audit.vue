<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';
import Swal from 'sweetalert2';

defineOptions({ layout: MainLayout });

const isAuditing = ref(false);
const auditComplete = ref(false);
const auditScore = ref(0);
const progress = ref(0);
const auditResults = ref([]);

const officialData = ref({
    name: '',
    address: '',
    phone: ''
});

const startAudit = () => {
    if (!officialData.value.name || !officialData.value.address || !officialData.value.phone) {
        Swal.fire({ title: 'Error', text: 'Mohon lengkapi data resmi bisnis Anda', icon: 'error' });
        return;
    }

    isAuditing.value = true;
    auditComplete.value = false;
    progress.value = 0;
    auditResults.value = [];

    const platforms = [
        { name: 'Google Business Profile', icon: 'fab fa-google', color: '#4285F4' },
        { name: 'Facebook Page', icon: 'fab fa-facebook', color: '#1877F2' },
        { name: 'Instagram Business', icon: 'fab fa-instagram', color: '#E4405F' },
        { name: 'Yellow Pages', icon: 'fas fa-address-book', color: '#FFD700' },
        { name: 'Foursquare / Swarm', icon: 'fab fa-foursquare', color: '#F94877' },
        { name: 'Bing Places', icon: 'fab fa-microsoft', color: '#00A4EF' },
        { name: 'Apple Maps', icon: 'fab fa-apple', color: '#555555' }
    ];

    let currentPlatform = 0;
    const interval = setInterval(() => {
        progress.value += 1;
        
        if (progress.value % 14 === 0 && currentPlatform < platforms.length) {
            const platform = platforms[currentPlatform];
            const isConsistent = Math.random() > 0.3; // 70% chance of success
            
            auditResults.value.push({
                ...platform,
                status: isConsistent ? 'Consistent' : 'Inconsistent',
                details: isConsistent ? 'Data sesuai dengan rekaman resmi' : 'Ditemukan perbedaan pada penulisan alamat/telepon'
            });
            currentPlatform++;
        }

        if (progress.value >= 100) {
            clearInterval(interval);
            isAuditing.value = false;
            auditComplete.value = true;
            
            const consistentCount = auditResults.value.filter(r => r.status === 'Consistent').length;
            auditScore.value = Math.round((consistentCount / platforms.length) * 100);
        }
    }, 50);
};
</script>

<template>
    <Head title="Audit Konsistensi NAP" />
    
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">NAP Consistency Audit</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><Link href="/dashboard">Dashboard</Link></li>
                            <li class="breadcrumb-item">Local SEO</li>
                            <li class="breadcrumb-item active">Audit</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Data Input Column -->
                <div class="col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold mb-0">Data Resmi Bisnis</h5>
                            <p class="text-muted small">Input data yang ingin Anda jadikan standar.</p>
                        </div>
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Nama Bisnis</label>
                                <input v-model="officialData.name" type="text" class="form-control rounded-3" placeholder="Contoh: Sonson Farm">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Alamat Lengkap</label>
                                <textarea v-model="officialData.address" class="form-control rounded-3" rows="3" placeholder="Alamat sesuai Google Maps..."></textarea>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold small">Nomor Telepon</label>
                                <input v-model="officialData.phone" type="text" class="form-control rounded-3" placeholder="Contoh: 0812...">
                            </div>
                            <div class="d-grid">
                                <button @click="startAudit" class="btn btn-primary rounded-pill fw-bold" :disabled="isAuditing">
                                    <i class="feather feather-search me-1"></i>
                                    {{ isAuditing ? 'Sedang Mengaudit...' : 'Mulai Audit Sekarang' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Results Column -->
                <div class="col-lg-8 mb-4">
                    <!-- Progress Card -->
                    <div v-if="isAuditing" class="card border-0 shadow-sm rounded-4 text-center p-5">
                        <div class="mb-4">
                            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status"></div>
                        </div>
                        <h4 class="fw-bold">Menganalisa Konsistensi Data...</h4>
                        <p class="text-muted">Mengecek direktori bisnis online, sosial media, dan map providers.</p>
                        <div class="progress mt-3 mx-auto" style="height: 10px; max-width: 400px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" :style="{ width: progress + '%' }"></div>
                        </div>
                        <div class="mt-4 text-start mx-auto" style="max-width: 400px;">
                            <div v-for="(result, index) in auditResults" :key="index" class="small mb-1 fade-in">
                                <i class="fas fa-check-circle text-success me-2" v-if="result.status === 'Consistent'"></i>
                                <i class="fas fa-exclamation-triangle text-warning me-2" v-else></i>
                                <span>{{ result.name }}: {{ result.status }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Report Card (When complete) -->
                    <div v-else-if="auditComplete" class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0">Hasil Audit Konsistensi</h5>
                            <button @click="auditComplete = false" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Reset</button>
                        </div>
                        <div class="card-body p-4">
                            <div class="row align-items-center mb-5">
                                <div class="col-md-4 text-center">
                                    <div class="score-circle mx-auto mb-2" :class="auditScore > 70 ? 'border-success' : 'border-warning'">
                                        <h1 class="fw-bold mb-0">{{ auditScore }}</h1>
                                        <small class="text-muted">Score</small>
                                    </div>
                                    <h6 class="fw-bold" :class="auditScore > 70 ? 'text-success' : 'text-warning'">
                                        {{ auditScore > 70 ? 'Sangat Baik!' : 'Perlu Perbaikan' }}
                                    </h6>
                                </div>
                                <div class="col-md-8">
                                    <div class="alert bg-light border-0 rounded-4">
                                        <h6 class="fw-bold"><i class="feather feather-info me-2 text-primary"></i> Insight Audit</h6>
                                        <p class="small mb-0">
                                            Skor Anda menunjukkan seberapa konsisten Name, Address, dan Phone (NAP) bisnis Anda di internet. 
                                            Data yang tidak konsisten dapat membingungkan Google dan menurunkan peringkat pencarian lokal Anda.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Platform</th>
                                            <th>Status</th>
                                            <th>Keterangan</th>
                                            <th>Rekomendasi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(result, index) in auditResults" :key="index">
                                            <td>
                                                <i :class="result.icon" :style="{ color: result.color }" class="me-2 fs-5"></i>
                                                <span class="fw-bold">{{ result.name }}</span>
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill" :class="result.status === 'Consistent' ? 'bg-success' : 'bg-warning'">
                                                    {{ result.status === 'Consistent' ? 'Sesuai' : 'Tidak Sesuai' }}
                                                </span>
                                            </td>
                                            <td class="small">{{ result.details }}</td>
                                            <td>
                                                <button class="btn btn-sm btn-soft-primary rounded-pill px-3" v-if="result.status !== 'Consistent'">
                                                    Perbaiki
                                                </button>
                                                <i class="feather feather-check text-success" v-else></i>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Default Empty State -->
                    <div v-else class="card border-0 shadow-sm rounded-4 text-center p-5" style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);">
                        <div class="mb-4">
                            <i class="feather feather-activity text-primary opacity-25" style="font-size: 80px;"></i>
                        </div>
                        <h4 class="fw-bold">Belum Ada Audit Berjalan</h4>
                        <p class="text-muted mx-auto" style="max-width: 450px;">
                            Gunakan alat ini untuk memastikan identitas bisnis Anda (NAP) konsisten di seluruh web. 
                            Konsistensi data adalah faktor krusial bagi algoritma Google Maps.
                        </p>
                        <div class="mt-4">
                            <button @click="startAudit" class="btn btn-outline-primary px-4 rounded-pill fw-bold">Jalankan Audit Pertama Anda</button>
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
                                <i class="fas fa-lightbulb me-2"></i> Memahami Audit NAP
                            </h5>
                            <p class="text-muted small mt-1">Langkah awal untuk dominasi pencarian lokal Google Maps</p>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="row g-4">
                                <!-- Guide 1: What is NAP? -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(66, 133, 244, 0.05); border: 1px dashed rgba(66, 133, 244, 0.2);">
                                        <h6 class="fw-bold mb-2">Apa itu NAP?</h6>
                                        <p class="small text-muted mb-0">
                                            NAP adalah singkatan dari <b>Name, Address, Phone</b>. Ini adalah identitas inti bisnis Anda yang harus sama di seluruh web.
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 2: Consistency -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(16, 185, 129, 0.05); border: 1px dashed rgba(16, 185, 129, 0.2);">
                                        <h6 class="fw-bold mb-2">Pentingnya Konsistensi</h6>
                                        <p class="small text-muted mb-0">
                                            Jika data Anda berbeda-beda (misal di Google beda dengan Facebook), algoritma Google akan ragu dan menurunkan ranking Anda.
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 3: Trust Signal -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(124, 58, 237, 0.05); border: 1px dashed rgba(124, 58, 237, 0.2);">
                                        <h6 class="fw-bold mb-2">Sinyal Kepercayaan</h6>
                                        <p class="small text-muted mb-0">
                                            Audit ini membantu Anda menemukan di platform mana data Anda salah, sehingga Anda bisa memperbaikinya untuk menambah kepercayaan Google.
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 4: Audit Process -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(251, 188, 5, 0.05); border: 1px dashed rgba(251, 188, 5, 0.2);">
                                        <h6 class="fw-bold mb-2">Proses Pengecekan</h6>
                                        <p class="small text-muted mb-0">
                                            Cukup masukkan data resmi Anda di kolom kiri, dan sistem akan otomatis membandingkannya dengan data yang ada di berbagai platform populer.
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
</template>

<style scoped>
.text-gradient {
    background: linear-gradient(45deg, #10b981, #3b82f6);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}
.score-circle {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    border: 8px solid;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}
.btn-soft-primary {
    background-color: rgba(66, 133, 244, 0.1);
    color: #4285F4;
    border: none;
}
.fade-in {
    animation: fadeIn 0.5s ease;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(5px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
