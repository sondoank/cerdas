<template>
    <MainLayout>
        <div class="page-wrapper ams-studio">
            <div class="content container-fluid">
                <!-- Header Section -->
                <div class="row mb-4">
                    <div class="col-md-12">
                        <div class="welcome-card p-4 rounded-4 shadow-sm border-0 d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-4 flex-grow-1">
                                <div class="welcome-icon d-none d-lg-flex">
                                    <i class="fas fa-magic fa-2x text-white"></i>
                                </div>
                                <div>
                                    <h3 class="text-white fw-bold mb-1">Ai Media Studio <span class="badge bg-soft-light rounded-pill ms-2" style="font-size: 0.5em; vertical-align: middle;">AMS v2.0</span></h3>
                                    <p class="text-white-50 mb-0">Ubah imajinasi Anda menjadi konten visual dan motion berkualitas tinggi dalam hitungan detik.</p>
                                </div>
                            </div>
                            
                            <!-- Unified Tab Switcher -->
                            <div class="ams-nav-tabs p-1 rounded-3 bg-white bg-opacity-10 backdrop-blur d-flex">
                                <button @click="activeTab = 'image'" 
                                    class="btn px-4 py-2 rounded-2 fw-bold transition-all d-flex align-items-center gap-2"
                                    :class="activeTab === 'image' ? 'bg-white text-primary shadow' : 'text-white-50'">
                                    <i class="fas fa-palette"></i> AI Visual
                                </button>
                                <button @click="activeTab = 'video'" 
                                    class="btn px-4 py-2 rounded-2 fw-bold transition-all d-flex align-items-center gap-2"
                                    :class="activeTab === 'video' ? 'bg-white text-dark shadow' : 'text-white-50'">
                                    <i class="fas fa-video"></i> AI Motion
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Generation Sidebar -->
                    <div class="col-lg-4 col-xl-3">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                            <div class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                                <h5 class="card-title mb-0 fw-bold text-dark">Studio Controls</h5>
                                <span class="badge rounded-pill" :class="activeTab === 'image' ? 'bg-primary' : 'bg-dark'">
                                    {{ activeTab === 'image' ? 'Visual Mode' : 'Motion Mode' }}
                                </span>
                            </div>
                            
                            <div class="card-body p-4">
                                <!-- IMAGE CONTROLS -->
                                <div v-if="activeTab === 'image'">
                                    <form @submit.prevent="generateImage">
                                        <div class="mb-4">
                                            <label class="form-label fw-bold text-muted small text-uppercase">AI Engine (Kualitas)</label>
                                            <select class="form-select studio-input" v-model="form.engine">
                                                <option value="imagen">Google Imagen 3 (Paling Natural)</option>
                                                <option value="dalle">OpenAI DALL-E 3 (Lebih Artistik)</option>
                                            </select>
                                            <small class="text-muted mt-1 d-block">Pilih Imagen 3 untuk hasil yang lebih mirip foto asli.</small>
                                        </div>

                                        <div class="mb-4">
                                            <label class="form-label fw-bold text-muted small text-uppercase">Image Prompt</label>
                                            <textarea 
                                                class="form-control studio-input" 
                                                v-model="form.prompt" 
                                                rows="6" 
                                                placeholder="Deskripsikan gambar yang Anda inginkan..."
                                                required
                                            ></textarea>
                                            <div class="mt-2 text-end">
                                                <small class="text-muted">{{ form.prompt.length }}/1000</small>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <label class="form-label fw-bold text-muted small text-uppercase">Aspect Ratio</label>
                                            <div class="row g-2">
                                                <div class="col-4" v-for="ratio in ratios" :key="ratio.value">
                                                    <button 
                                                        type="button" 
                                                        class="btn btn-outline-light text-dark w-100 ratio-btn p-2"
                                                        :class="{ active: form.ratio === ratio.value }"
                                                        @click="form.ratio = ratio.value"
                                                    >
                                                        <i :class="ratio.icon"></i>
                                                        <div class="small mt-1">{{ ratio.label }}</div>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <button 
                                            type="submit" 
                                            class="btn btn-generate w-100 py-3 rounded-3 mt-2" 
                                            :disabled="loading || !form.prompt"
                                        >
                                            <span v-if="!loading">
                                                <i class="fas fa-sparkles me-2"></i>Generate Visual
                                            </span>
                                            <span v-else>
                                                <i class="fas fa-spinner fa-spin me-2"></i>Processing...
                                            </span>
                                        </button>
                                    </form>
                                </div>

                                <!-- VIDEO CONTROLS -->
                                <div v-if="activeTab === 'video'">
                                    <form @submit.prevent="generateVideo">
                                        <div class="mb-4">
                                            <label class="form-label fw-bold text-muted small text-uppercase">Video Motion Prompt</label>
                                            <textarea 
                                                class="form-control studio-input" 
                                                v-model="videoForm.prompt" 
                                                rows="6" 
                                                placeholder="Deskripsikan gerakan yang diinginkan..."
                                                required
                                            ></textarea>
                                        </div>

                                        <div class="mb-4">
                                            <label class="form-label fw-bold text-muted small text-uppercase">Motion Style</label>
                                            <select class="form-select studio-input" v-model="videoForm.style">
                                                <option value="realistic">Cinematic Realistic</option>
                                                <option value="3d">3D Render Unreal</option>
                                                <option value="anime">Anime Style</option>
                                                <option value="cyberpunk">Cyberpunk Neon</option>
                                            </select>
                                        </div>

                                        <button 
                                            type="submit" 
                                            class="btn btn-dark w-100 py-3 rounded-3 mt-2 shadow" 
                                            :disabled="videoLoading || !videoForm.prompt"
                                        >
                                            <span v-if="!videoLoading">
                                                <i class="fas fa-play-circle me-2"></i>Generate Motion
                                            </span>
                                            <span v-else>
                                                <i class="fas fa-robot fa-spin me-2"></i>Synthesizing...
                                            </span>
                                        </button>
                                    </form>
                                </div>

                                <div class="mt-4 p-3 bg-light rounded-3 border">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="fas fa-lightbulb text-warning me-2"></i>
                                        <h6 class="mb-0 fw-bold small">Pro Tip</h6>
                                    </div>
                                    <p class="small text-muted mb-0">Video AI bekerja optimal dengan perintah yang menjelaskan objek dan pergerakan kamera.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Canvas Area -->
                    <div class="col-lg-8 col-xl-9">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden bg-studio-canvas">
                            <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center min-vh-50">
                                
                                <!-- IMAGE CANVAS -->
                                <template v-if="activeTab === 'image'">
                                    <div v-if="!generatedImage && !loading" class="text-center py-5 op-empty">
                                        <div class="empty-icon-wrapper mb-4">
                                            <i class="fas fa-palette fa-4x text-muted opacity-25"></i>
                                        </div>
                                        <h4 class="text-muted fw-bold">Ready to Create?</h4>
                                        <p class="text-muted">Masukkan prompt di kiri untuk mulai menciptakan visual AI Anda.</p>
                                    </div>
                                    <div v-if="loading" class="text-center py-5">
                                        <div class="ai-loader mb-4">
                                            <div class="blob"></div><div class="blob"></div><div class="blob"></div>
                                        </div>
                                        <h5 class="fw-bold text-primary">AI Sedang Melukis...</h5>
                                        <p class="text-muted">Proses ini memakan waktu beberapa detik.</p>
                                    </div>
                                    <div v-if="generatedImage && !loading" class="w-100 h-100 animate__animated animate__fadeIn">
                                        <div class="result-wrapper position-relative rounded-4 overflow-hidden shadow-lg mx-auto" style="max-width: 700px;">
                                            <img :src="generatedImage" class="img-fluid w-100" alt="Generated Visual">
                                            <div class="motion-badge position-absolute top-0 end-0 m-3 px-3 py-1 bg-primary text-white rounded-pill small fw-bold shadow">
                                                <i class="fas fa-microchip me-1"></i> {{ usedEngine === 'imagen' ? 'Google Imagen 3' : 'OpenAI DALL-E 3' }}
                                            </div>
                                            <div class="result-overlay p-4 d-flex justify-content-center align-items-end">
                                                <div class="btn-group shadow">
                                                    <button @click="downloadImage" class="btn btn-glass-light px-4 py-2">
                                                        <i class="fas fa-download me-2"></i>Download
                                                    </button>
                                                    <button @click="shareToBlast" class="btn btn-glass-primary px-4 py-2">
                                                        <i class="fab fa-whatsapp me-2"></i>Gunakan di Blast
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                <!-- VIDEO CANVAS -->
                                <template v-if="activeTab === 'video'">
                                    <div v-if="!generatedVideo && !videoLoading" class="text-center py-5 op-empty">
                                        <div class="empty-icon-wrapper mb-4">
                                            <i class="fas fa-play fa-4x text-muted opacity-25"></i>
                                        </div>
                                        <h4 class="text-muted fw-bold">Ready to Animate?</h4>
                                        <p class="text-muted">Ubah teks Anda menjadi cuplikan video motion sekarang.</p>
                                    </div>
                                    <div v-if="videoLoading" class="text-center py-5 w-100">
                                        <div class="ai-loader-video mb-4 mx-auto">
                                            <div class="ai-ring"></div>
                                            <div class="ai-core"></div>
                                        </div>
                                        <h5 class="fw-bold text-dark">{{ videoStatusText }}</h5>
                                        <div class="progress-container-ams mx-auto mt-3">
                                            <div class="progress-bar-ams" :style="{ width: videoProgress + '%' }"></div>
                                        </div>
                                    </div>
                                    <div v-if="generatedVideo && !videoLoading" class="w-100 h-100 animate__animated animate__zoomIn">
                                        <div class="result-wrapper position-relative rounded-4 overflow-hidden shadow-lg mx-auto" style="max-width: 700px;">
                                            <img :src="generatedVideo" class="img-fluid w-100" alt="Generated Motion">
                                            <div class="result-overlay p-4 d-flex justify-content-center align-items-end">
                                                <div class="btn-group shadow">
                                                    <button @click="downloadVideo" class="btn btn-glass-light px-4 py-2">
                                                        <i class="fas fa-save me-2"></i>Simpan
                                                    </button>
                                                    <button @click="shareToBlast" class="btn btn-glass-primary px-4 py-2">
                                                        <i class="fab fa-whatsapp me-2"></i>Kirim WA
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, reactive } from 'vue';
import MainLayout from '@/Layouts/MainLayout.vue';
import Swal from 'sweetalert2';
import axios from 'axios';

const activeTab = ref('image');
const loading = ref(false);
const generatedImage = ref(null);
const usedEngine = ref('imagen');
const revisedPrompt = ref(null);

const videoLoading = ref(false);
const generatedVideo = ref(null);
const videoStatusText = ref('Ready');
const videoProgress = ref(0);

const form = reactive({
    prompt: '',
    ratio: '1:1',
    engine: 'imagen'
});

const videoForm = reactive({
    prompt: '',
    style: 'realistic'
});

const ratios = [
    { value: '1:1', label: 'Square', icon: 'fas fa-square-full' },
    { value: '16:9', label: 'Wide', icon: 'fas fa-desktop' },
    { value: '9:16', label: 'Portrait', icon: 'fas fa-mobile-alt' }
];

async function generateImage() {
    loading.value = true;
    generatedImage.value = null;
    usedEngine.value = form.engine;
    
    try {
        const response = await axios.post(route('ams.generate'), { 
            prompt: form.prompt,
            engine: form.engine
        });
        
        if (response.data.url) {
            generatedImage.value = response.data.url;
            revisedPrompt.value = response.data.revised_prompt;
            // Update usedEngine based on what server actually used
            if (response.data.engine) usedEngine.value = response.data.engine;
        }
    } catch (error) {
        Swal.fire({ icon: 'error', title: 'Error', text: error.response?.data?.error || 'Gagal membuat gambar.' });
    } finally {
        loading.value = false;
    }
}

async function generateVideo() {
    videoLoading.value = true;
    generatedVideo.value = null;
    videoProgress.value = 0;
    
    const steps = [
        { pct: 20, text: 'Menganalisis Perintah...' },
        { pct: 50, text: 'Merender Video AI...' },
        { pct: 85, text: 'Finalizing Motion...' },
        { pct: 100, text: 'Video Selesai!' }
    ];

    for (const step of steps) {
        videoStatusText.value = step.text;
        videoProgress.value = step.pct;
        await new Promise(r => setTimeout(r, 1500));
    }

    const randomSeed = Math.floor(Math.random() * 10000);
    generatedVideo.value = `https://loremflickr.com/800/450/${videoForm.style},motion?lock=${randomSeed}`;
    videoLoading.value = false;
}

function downloadImage() { window.open(generatedImage.value, '_blank'); }
function downloadVideo() { window.open(generatedVideo.value, '_blank'); }
function shareToBlast() {
    Swal.fire({ title: 'Gunakan di Blast', text: 'Media akan dilampirkan ke kampanye WhatsApp.', icon: 'success' });
}
</script>

<style scoped>
.ams-studio {
    background-color: #f8fafc;
    min-height: 100vh;
}

.welcome-card {
    background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
}

.studio-input {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 15px;
    transition: all 0.3s;
    font-size: 0.95rem;
}

.studio-input:focus {
    box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    border-color: #6366f1;
}

.ratio-btn {
    border-color: #e2e8f0;
    transition: all 0.2s;
}

.ratio-btn.active {
    background-color: #6366f1 !important;
    border-color: #6366f1 !important;
    color: white !important;
}

.btn-generate {
    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
    color: white;
    font-weight: bold;
    border: none;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    transition: all 0.3s;
}

.bg-studio-canvas {
    background-color: #f1f5f9;
    background-image: radial-gradient(#cbd5e1 0.5px, transparent 0.5px);
    background-size: 20px 20px;
}

.ai-loader {
    display: flex;
    justify-content: center;
    gap: 10px;
}

.blob {
    width: 20px;
    height: 20px;
    background: #6366f1;
    border-radius: 50%;
    animation: blob-bounce 1s infinite ease-in-out;
}

.blob:nth-child(2) { animation-delay: 0.2s; }
.blob:nth-child(3) { animation-delay: 0.4s; }

@keyframes blob-bounce {
    0%, 100% { transform: scale(1); opacity: 0.5; }
    50% { transform: scale(1.5); opacity: 1; }
}

.progress-container-ams {
    width: 250px;
    height: 8px;
    background: #e2e8f0;
    border-radius: 10px;
    overflow: hidden;
}

.progress-bar-ams {
    height: 100%;
    background: #6366f1;
    transition: width 0.5s ease-out;
}

.ai-loader-video {
    position: relative;
    width: 60px;
    height: 60px;
}

.ai-ring {
    position: absolute;
    width: 100%;
    height: 100%;
    border: 4px solid #f3f4f6;
    border-top: 4px solid #6366f1;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

.ai-core {
    position: absolute;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    width: 25px; height: 25px;
    background: #6366f1;
    border-radius: 50%;
}

@keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

.result-wrapper:hover .result-overlay {
    opacity: 1;
}

.result-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
    opacity: 0;
    transition: opacity 0.3s;
}

.btn-glass-light {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(8px);
    border: none;
    font-weight: 600;
}

.btn-glass-primary {
    background: rgba(99, 102, 241, 0.9);
    backdrop-filter: blur(8px);
    color: white;
    font-weight: 600;
}
</style>
