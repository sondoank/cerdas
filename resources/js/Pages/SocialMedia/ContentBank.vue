
<template>
    <Head title="Bank Konten" />
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">📅 Bank Konten</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">Social Media</li>
                            <li class="breadcrumb-item active">Bulk Content Generator</li>
                        </ul>
                    </div>
                    <div class="col-auto d-flex gap-2 align-items-center">
                        <div class="badge bg-success px-3 py-2 fs-6" v-if="$page.props.auth?.user">
                            <i class="fas fa-wallet me-2"></i>
                            Saldo AI: Rp {{ Number($page.props.auth.user.credit_balance || 0).toLocaleString('id-ID') }}
                        </div>
                        <a :href="route('sm_panel.index')" class="btn btn-outline-secondary btn-sm d-none d-md-block">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Generator Section -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <div class="icon-wrapper me-3">
                                    <i class="fas fa-magic fa-lg text-primary"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0 fw-bold">Generate Konten Massal</h5>
                                    <small class="text-muted">AI akan membuat variasi konten dari topik Anda</small>
                                </div>
                            </div>

                            <!-- Platform Selection -->
                            <div class="mb-3">
                                <label class="form-label fw-bold">Platform</label>
                                <div class="d-flex gap-2 flex-wrap">
                                    <div v-for="(platformAccounts, platform) in accounts" :key="platform"
                                        class="platform-chip px-3 py-2 rounded-pill border cursor-pointer"
                                        :class="form.platform === platform ? 'bg-primary text-white border-primary' : 'border-light'"
                                        @click="selectPlatform(platform)">
                                        <i :class="getPlatformIcon(platform)" class="me-1"></i>
                                        <span class="text-capitalize">{{ platform }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Account Selection (Multi-Select) -->
                            <div v-if="form.platform && accounts[form.platform]" class="mb-3">
                                <label class="form-label fw-bold">Pilih Akun <small class="text-muted">(bisa pilih lebih dari 1)</small></label>
                                <div class="d-flex gap-2 flex-wrap">
                                    <div v-for="account in accounts[form.platform]" :key="account.id"
                                        class="account-chip px-3 py-2 rounded-3 border cursor-pointer d-flex align-items-center"
                                        :class="form.selectedAccountIds.includes(account.id) ? 'border-primary bg-primary-light' : 'border-light'"
                                        @click="toggleAccount(account.id)">
                                        <i class="far me-2" :class="form.selectedAccountIds.includes(account.id) ? 'fa-check-square text-primary' : 'fa-square text-muted'"></i>
                                        <i :class="getPlatformIcon(form.platform)" class="me-2" :style="{ color: form.selectedAccountIds.includes(account.id) ? '#2563eb' : '#6c757d' }"></i>
                                        <span :class="form.selectedAccountIds.includes(account.id) ? 'fw-bold text-primary' : ''">{{ account.account_name }}</span>
                                    </div>
                                </div>
                                <small v-if="form.selectedAccountIds.length > 0" class="text-success mt-1 d-block">
                                    <i class="fas fa-check-circle me-1"></i>{{ form.selectedAccountIds.length }} akun dipilih
                                </small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold d-flex justify-content-between">
                                    Topik Utama
                                    <small class="text-primary cursor-pointer" @click="form.topic = ''">Hapus</small>
                                </label>
                                <textarea v-model="form.topic" class="form-control rounded-4 shadow-sm border-light" rows="3"
                                    placeholder="Contoh: Promo Ramadhan AiWhat, diskon 50%, fitur AI WhatsApp"></textarea>
                                
                                <!-- Preset Topics -->
                                <div class="mt-2 d-flex flex-wrap gap-1">
                                    <span v-for="preset in presetTopics" :key="preset" 
                                        class="badge bg-light text-dark border rounded-pill cursor-pointer hover-shadow small"
                                        @click="usePreset(preset)">
                                        + {{ preset }}
                                    </span>
                                </div>
                            </div>

                            <!-- Settings Row -->
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-bold">Jumlah Konten</label>
                                    <select v-model="form.count" class="form-select rounded-4">
                                        <option :value="3">3 Konten</option>
                                        <option :value="5">5 Konten</option>
                                        <option :value="7">7 Konten (1 Minggu)</option>
                                        <option :value="14">14 Konten (2 Minggu)</option>
                                        <option :value="30">30 Konten (1 Bulan)</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold">Interval Posting</label>
                                    <select v-model="form.interval" class="form-select rounded-4">
                                        <option :value="1">Setiap Hari</option>
                                        <option :value="2">2 Hari Sekali</option>
                                        <option :value="3">3 Hari Sekali</option>
                                        <option :value="7">Seminggu Sekali</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Start Date & Time -->
                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <label class="form-label fw-bold">Mulai Tanggal</label>
                                    <input type="date" v-model="form.startDate" class="form-control rounded-4">
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold">Jam Posting</label>
                                    <input type="time" v-model="form.postTime" class="form-control rounded-4">
                                </div>
                            </div>

                            <!-- Style Selection -->
                            <div class="mb-4">
                                <label class="form-label fw-bold">Gaya Konten</label>
                                <div class="d-flex gap-2 flex-wrap">
                                    <span v-for="style in styles" :key="style.value"
                                        class="badge rounded-pill px-3 py-2 cursor-pointer"
                                        :class="form.style === style.value ? 'bg-primary' : 'bg-light text-dark'"
                                        @click="form.style = style.value">
                                        {{ style.emoji }} {{ style.label }}
                                    </span>
                                </div>
                            </div>

                            <!-- Bulk Media Section (NEW) -->
                            <div class="mb-4 bg-light p-3 rounded-4 border border-dashed text-center">
                                <label class="form-label fw-bold d-block mb-2">🖼️ Bulk Media (Satu untuk Semua)</label>
                                <div v-if="bulkMediaPreview" class="position-relative mb-2 mx-auto" style="max-width: 200px;">
                                    <img :src="bulkMediaPreview" class="img-fluid rounded-3 shadow-sm">
                                    <button @click="removeBulkMedia" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 rounded-circle">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <div v-else>
                                    <input type="file" id="bulk-media" class="d-none" accept="image/*" @change="handleBulkMedia">
                                    <label for="bulk-media" class="btn btn-sm btn-outline-secondary rounded-pill cursor-pointer">
                                        <i class="fas fa-images me-1"></i> Upload Satu Gambar untuk Semua
                                    </label>
                                </div>
                                <small class="text-muted d-block mt-1">Upload gambar promo yang sama untuk semua konten</small>
                            </div>

                            <!-- Generate Button -->
                            <button type="button" class="btn btn-primary btn-lg w-100 rounded-pill shadow"
                                @click="generateBulkContent" :disabled="generating || !form.topic">
                                <span v-if="generating" class="spinner-border spinner-border-sm me-2"></span>
                                <i v-else class="fas fa-wand-magic-sparkles me-2"></i>
                                {{ generating ? `Generating ${generatingProgress}/${form.count}...` : 'Generate Semua Konten' }}
                            </button>
                        </div>
                    </div>

                    <!-- Tips Card -->
                    <div class="card border-0 bg-light rounded-4">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-3"><i class="fas fa-lightbulb text-warning me-2"></i>Tips</h6>
                            <ul class="mb-0 ps-3">
                                <li class="mb-2">Topik yang spesifik menghasilkan konten lebih relevan</li>
                                <li class="mb-2">Setiap konten akan memiliki angle berbeda</li>
                                <li class="mb-2">Anda bisa edit sebelum menjadwalkan</li>
                                <li>Konten tersimpan sebagai draft sampai dikonfirmasi</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Generated Contents Section -->
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-bold mb-0">Konten Ter-generate</h5>
                                <small class="text-muted">{{ generatedContents.length }} konten siap dijadwalkan</small>
                            </div>
                            <div class="d-flex gap-2">
                                <button v-if="generatedContents.length > 0" type="button" 
                                    class="btn btn-outline-primary btn-sm rounded-pill"
                                    @click="showCalendar">
                                    <i class="fas fa-calendar-alt me-1"></i>
                                    Kalender
                                </button>
                                <button v-if="generatedContents.length > 0" type="button" 
                                    class="btn btn-success btn-sm rounded-pill"
                                    @click="scheduleAll" :disabled="scheduling">
                                    <span v-if="scheduling" class="spinner-border spinner-border-sm me-1"></span>
                                    <i v-else class="fas fa-calendar-check me-1"></i>
                                    Jadwalkan
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-4">
                            <!-- Empty State -->
                            <div v-if="generatedContents.length === 0" class="text-center py-5">
                                <div class="mb-3 opacity-25">
                                    <i class="fas fa-box-open fa-4x"></i>
                                </div>
                                <h5 class="text-muted">Belum ada konten</h5>
                                <p class="text-muted">Generate konten dari topik di sebelah kiri</p>
                            </div>

                            <div v-else class="content-list">
                                <!-- Fallback display if draggable fails -->
                                <VueDraggableNext 
                                    :list="generatedContents" 
                                    handle=".drag-handle" 
                                    @end="onDragEnd"
                                    class="dragArea">
                                    <div v-for="(content, index) in generatedContents" :key="content.id"
                                        class="content-item border rounded-4 p-3 mb-3 position-relative"
                                        :class="content.scheduled ? 'border-success bg-success-light' : 'border-light shadow-sm bg-white'">
                                        
                                        <!-- Drag Handle -->
                                        <div v-if="!content.scheduled" class="drag-handle position-absolute start-0 top-50 translate-middle-y ms-2 cursor-grab opacity-50">
                                            <i class="fas fa-ellipsis-v"></i>
                                            <i class="fas fa-ellipsis-v ms-1"></i>
                                        </div>

                                        <div :class="{'ps-4': !content.scheduled}">
                                            <!-- Header -->
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <div class="d-flex align-items-center flex-wrap gap-1">
                                                    <span class="badge bg-primary rounded-pill">#{{ index + 1 }}</span>
                                                    <span class="badge bg-light text-dark rounded-pill">
                                                        <i class="far fa-calendar me-1"></i>
                                                        {{ content.scheduledDate }}
                                                    </span>
                                                    <span class="badge rounded-pill" :class="getCharCountClass(content.text)">
                                                        {{ content.text?.length || 0 }}/400
                                                    </span>
                                                </div>
                                                <div class="d-flex gap-1">
                                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" 
                                                        title="Preview Post" @click="showMockup(index)">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-warning rounded-pill" 
                                                        title="Regenerate" @click="regenerateContent(index)" :disabled="content.regenerating">
                                                        <i :class="content.regenerating ? 'fas fa-spinner fa-spin' : 'fas fa-sync-alt'"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-info rounded-pill"
                                                        title="Duplikat" @click="duplicateContent(index)">
                                                        <i class="fas fa-copy"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill"
                                                        title="Hapus" @click="removeContent(index)">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            
                                            <!-- Editable Content -->
                                            <div class="content-preview">
                                                <textarea v-model="content.text" 
                                                    class="form-control border-0 bg-transparent p-0" 
                                                    rows="3" style="resize: none;"
                                                    :class="{'text-muted': content.scheduled}"
                                                    :readonly="content.scheduled"
                                                    placeholder="Tulis caption di sini..."></textarea>
                                            </div>
                                            
                                            <!-- Media Upload & AI Section -->
                                            <div class="media-section mt-3">
                                                <div v-if="content.mediaPreview" class="media-preview position-relative mb-2">
                                                    <img :src="content.mediaPreview" class="img-fluid rounded-3" style="max-height: 150px; object-fit: cover;">
                                                    <button v-if="!content.scheduled" type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 rounded-circle"
                                                        @click="removeMedia(index)">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                                
                                                <div v-if="!content.scheduled" class="d-flex flex-wrap gap-2 align-items-center">
                                                    <div class="media-upload-mini">
                                                        <input type="file" :id="'media-' + index" class="d-none" accept="image/*,video/*"
                                                            @change="handleMediaUpload($event, index)">
                                                        <label :for="'media-' + index" class="btn btn-sm btn-outline-secondary rounded-pill cursor-pointer">
                                                            <i class="fas fa-image me-1"></i> Ganti Gambar
                                                        </label>
                                                    </div>
                                                    
                                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" 
                                                        @click="generateAIImage(index)" :disabled="content.regenerating">
                                                        <i class="fas fa-paint-brush me-1"></i> Generate Gambar AI
                                                    </button>
                                                    
                                                    <button type="button" class="btn btn-sm btn-outline-info rounded-pill" 
                                                        @click="suggestHashtags(index)" :disabled="content.regenerating">
                                                        <i class="fas fa-hashtag me-1"></i> Saran Hashtag
                                                    </button>
                                                </div>
                                            </div>

                                            <div v-if="content.scheduled" class="mt-2 text-end">
                                                <span class="badge bg-success rounded-pill px-3 py-1">
                                                    <i class="fas fa-check-circle me-1"></i>Terjadwalkan
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </VueDraggableNext>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editContentModal" tabindex="-1" ref="editModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content rounded-4">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Edit Konten #{{ editingIndex + 1 }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <textarea v-model="editingContent" class="form-control rounded-4" rows="8"></textarea>
                    <div class="mt-3">
                        <label class="form-label fw-bold">Tanggal Posting</label>
                        <input type="datetime-local" v-model="editingDate" class="form-control rounded-4">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary rounded-pill" @click="saveEdit">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Social Mockup Modal -->
    <div class="modal fade" id="mockupModal" tabindex="-1">
        <div class="modal-dialog modal-md">
            <div class="modal-content rounded-4 overflow-hidden border-0 shadow-lg">
                <div class="modal-header border-0 bg-light p-3">
                    <h6 class="modal-title fw-bold mb-0">📱 Mockup Preview (Facebook)</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0 bg-white">
                    <div class="fb-mockup p-3">
                        <!-- Header -->
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px; border-radius: 50%;">
                                <i class="fab fa-facebook-f"></i>
                            </div>
                            <div>
                                <div class="fw-bold small text-dark">Nama Halaman Bapak</div>
                                <div class="text-muted small">Baru Saja · <i class="fas fa-globe-americas"></i></div>
                            </div>
                        </div>
                        
                        <!-- Content -->
                        <div class="fb-text mb-3 small" style="white-space: pre-wrap; color: #050505;">{{ activeMockup?.text }}</div>
                        
                        <!-- Image -->
                        <div v-if="activeMockup?.mediaPreview" class="fb-image-container border-top border-bottom">
                            <img :src="activeMockup.mediaPreview" class="img-fluid w-100">
                        </div>
                        
                        <!-- Interaction -->
                        <div class="p-2 border-top mt-2">
                            <div class="d-flex justify-content-between text-muted small">
                                <span>👍 12</span>
                                <span>3 Komentar · 1 Bagikan</span>
                            </div>
                        </div>
                        <div class="d-flex border-top mt-1 py-1">
                            <div class="flex-grow-1 text-center py-1 text-muted small fw-bold"><i class="far fa-thumbs-up me-1"></i>Suka</div>
                            <div class="flex-grow-1 text-center py-1 text-muted small fw-bold"><i class="far fa-comment me-1"></i>Komentar</div>
                            <div class="flex-grow-1 text-center py-1 text-muted small fw-bold"><i class="far fa-share-square me-1"></i>Bagikan</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar Modal -->
    <div class="modal fade" id="calendarModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content rounded-4 shadow-lg border-0">
                <div class="modal-header border-0 bg-primary text-white p-4">
                    <h5 class="modal-title fw-bold mb-0">📅 Preview Kalender Posting</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="calendar-container">
                        <FullCalendar :options="calendarOptions" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref, onMounted, computed, watch } from 'vue';
import Swal from 'sweetalert2';
import FullCalendar from '@fullcalendar/vue3';
import dayGridPlugin from '@fullcalendar/daygrid';
import interactionPlugin from '@fullcalendar/interaction';
import * as bootstrap from 'bootstrap';
import { VueDraggableNext } from 'vue-draggable-next';
import { Head, Link } from '@inertiajs/vue3';

defineOptions({ layout: MainLayout });

const props = defineProps({
    accounts: Object
});


const form = ref({
    platform: '',
    selectedAccountIds: [],
    topic: '',
    count: 7,
    interval: 1,
    startDate: new Date().toISOString().split('T')[0],
    postTime: '09:00',
    style: 'casual'
});

const styles = [
    { value: 'casual', label: 'Santai', emoji: '😊' },
    { value: 'formal', label: 'Formal', emoji: '👔' },
    { value: 'persuasive', label: 'Persuasif', emoji: '🎯' },
    { value: 'fun', label: 'Fun', emoji: '🎉' }
];

const generating = ref(false);
const generatingProgress = ref(0);
const scheduling = ref(false);
const generatedContents = ref([]);
const editingIndex = ref(0);
const editingContent = ref('');
const editingDate = ref('');

const activeMockup = ref(null);
const bulkMediaFile = ref(null);
const bulkMediaPreview = ref(null);
const generatingImage = ref(false);
const suggestingHashtags = ref(false);

const presetTopics = [
    "Promo Ramadhan Diskon 50%",
    "Tips Jualan di WhatsApp",
    "Produk Terlaris Bulan Ini",
    "Testimoni Customer Puas",
    "Cara Pakai Fitur Baru AI"
];

const usePreset = (topic) => {
    form.value.topic = topic;
};

// Calendar Options
const calendarOptions = computed(() => ({
    plugins: [dayGridPlugin, interactionPlugin],
    initialView: 'dayGridMonth',
    headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,dayGridWeek'
    },
    displayEventTime: true,
    eventDisplay: 'block', // Force as blocks even with time
    events: generatedContents.value.map((c, i) => ({
        title: `Post #${i+1}`,
        start: c.scheduledDateTime,
        backgroundColor: c.scheduled ? '#198754' : '#2563eb',
        borderColor: 'transparent',
        classNames: ['fw-bold', 'border-0', 'shadow-sm', 'p-1'],
        extendedProps: { content: c, index: i }
    })),
    eventClick: (info) => {
        editContent(info.event.extendedProps.index);
        const modalElement = document.getElementById('calendarModal');
        if (modalElement) {
            bootstrap.Modal.getInstance(modalElement).hide();
        }
    },
    contentHeight: 650,
    themeSystem: 'bootstrap5',
    locale: 'id'
}));

const showCalendar = () => {
    const modalElement = document.getElementById('calendarModal');
    if (modalElement) {
        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        modal.show();
        
        // Ensure calendar sizes correctly after modal Animation
        modalElement.addEventListener('shown.bs.modal', () => {
             window.dispatchEvent(new Event('resize'));
        }, { once: true });
    }
};

const selectPlatform = (platform) => {
    form.value.platform = platform;
    form.value.selectedAccountIds = [];
    // Auto-select first account of this platform
    if (props.accounts[platform] && props.accounts[platform].length > 0) {
        form.value.selectedAccountIds = [props.accounts[platform][0].id];
    }
};

const toggleAccount = (accountId) => {
    const idx = form.value.selectedAccountIds.indexOf(accountId);
    if (idx > -1) {
        form.value.selectedAccountIds.splice(idx, 1);
    } else {
        form.value.selectedAccountIds.push(accountId);
    }
};

const getPlatformIcon = (platform) => {
    const icons = {
        'facebook': 'fab fa-facebook',
        'instagram': 'fab fa-instagram',
        'twitter': 'fab fa-twitter',
        'tiktok': 'fab fa-tiktok'
    };
    return icons[platform] || 'fas fa-share-alt';
};

const generateBulkContent = async () => {
    if (!form.value.topic.trim()) {
        Swal.fire({ title: 'Topik Diperlukan', text: 'Masukkan topik untuk generate konten.', icon: 'warning' });
        return;
    }

    generating.value = true;
    generatingProgress.value = 0;
    generatedContents.value = [];

    try {
        const response = await fetch(route('sm_panel.ai.bulk-generate'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                topic: form.value.topic,
                platform: form.value.platform,
                count: form.value.count,
                style: form.value.style,
                start_date: form.value.startDate,
                post_time: form.value.postTime,
                interval: form.value.interval
            })
        });

        const data = await response.json();
        
        if (data.success) {
            // Add unique ID for Draggable
            generatedContents.value = data.contents.map((c, i) => ({
                ...c,
                id: Date.now() + '_' + Math.random().toString(36).substr(2, 9)
            }));
            Swal.fire({
                title: '🎉 Selesai!',
                text: `${data.contents.length} konten berhasil di-generate!`,
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        } else {
            throw new Error(data.error);
        }
    } catch (error) {
        const errorMessage = error.message || 'Terjadi kesalahan.';
        const isBalanceError = errorMessage.includes('Saldo AI tidak mencukupi');
        
        Swal.fire({
            title: isBalanceError ? '💰 Saldo Tidak Cukup' : 'Gagal Generate',
            html: isBalanceError 
                ? `${errorMessage}<br><br><small class="text-muted">Biaya: Rp ${form.value.count * 100}</small>`
                : errorMessage,
            icon: isBalanceError ? 'warning' : 'error',
            confirmButtonText: isBalanceError ? 'Top Up Saldo' : 'OK'
        }).then((result) => {
            if (result.isConfirmed && isBalanceError) {
                window.location.href = '/topup';
            }
        });
    } finally {
        generating.value = false;
    }
};

const editContent = (index) => {
    editingIndex.value = index;
    editingContent.value = generatedContents.value[index].text;
    editingDate.value = generatedContents.value[index].scheduledDateTime;
    
    const modalElement = document.getElementById('editContentModal');
    if (modalElement) {
        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        modal.show();
    }
};

const saveEdit = () => {
    generatedContents.value[editingIndex.value].text = editingContent.value;
    generatedContents.value[editingIndex.value].scheduledDateTime = editingDate.value;
    generatedContents.value[editingIndex.value].scheduledDate = new Date(editingDate.value).toLocaleDateString('id-ID', { 
        day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' 
    });
    
    bootstrap.Modal.getInstance(document.getElementById('editContentModal')).hide();
    
    Swal.fire({ title: 'Tersimpan!', icon: 'success', timer: 1000, showConfirmButton: false });
};

const removeContent = (index) => {
    Swal.fire({
        title: 'Hapus Konten?',
        text: 'Konten ini akan dihapus dari daftar.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            generatedContents.value.splice(index, 1);
        }
    });
};

// Media Upload Functions
const handleMediaUpload = (event, index) => {
    const file = event.target.files[0];
    if (!file) return;
    
    // Validate file size (max 50MB)
    if (file.size > 50 * 1024 * 1024) {
        Swal.fire({
            title: 'File Terlalu Besar',
            text: 'Maksimal ukuran file adalah 50MB',
            icon: 'warning'
        });
        return;
    }
    
    // Create preview
    const reader = new FileReader();
    reader.onload = (e) => {
        generatedContents.value[index].mediaPreview = e.target.result;
        generatedContents.value[index].mediaFile = file;
        generatedContents.value[index].mediaType = file.type.startsWith('video') ? 'video' : 'image';
    };
    reader.readAsDataURL(file);
};

const removeMedia = (index) => {
    generatedContents.value[index].mediaPreview = null;
    generatedContents.value[index].mediaFile = null;
    generatedContents.value[index].mediaType = null;
};

// Character count helper
const getCharCountClass = (text) => {
    const len = text?.length || 0;
    if (len > 400) return 'bg-danger';
    if (len > 300) return 'bg-warning text-dark';
    return 'bg-light text-dark';
};

// Regenerate single content
const regenerateContent = async (index) => {
    generatedContents.value[index].regenerating = true;
    
    try {
        const response = await fetch(route('sm_panel.ai.generate-caption'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                topic: form.value.topic,
                platform: form.value.platform,
                style: form.value.style
            })
        });

        const data = await response.json();
        
        if (data.success) {
            generatedContents.value[index].text = data.caption;
            Swal.fire({
                title: '✨ Regenerated!',
                icon: 'success',
                timer: 1000,
                showConfirmButton: false
            });
        } else {
            throw new Error(data.error);
        }
    } catch (error) {
        const errorMessage = error.message || 'Terjadi kesalahan.';
        const isBalanceError = errorMessage.includes('Saldo AI tidak mencukupi');
        
        Swal.fire({
            title: isBalanceError ? '💰 Saldo Tidak Cukup' : 'Gagal Regenerate',
            html: isBalanceError 
                ? `${errorMessage}<br><br><small class="text-muted">Biaya: Rp 100</small>`
                : errorMessage,
            icon: isBalanceError ? 'warning' : 'error',
            confirmButtonText: isBalanceError ? 'Top Up Saldo' : 'OK'
        }).then((result) => {
            if (result.isConfirmed && isBalanceError) {
                window.location.href = '/topup';
            }
        });
    } finally {
        generatedContents.value[index].regenerating = false;
    }
};

// Duplicate content
const duplicateContent = (index) => {
    const original = generatedContents.value[index];
    
    // Calculate next schedule date
    const lastContent = generatedContents.value[generatedContents.value.length - 1];
    const lastDate = new Date(lastContent.scheduledDateTime);
    lastDate.setDate(lastDate.getDate() + form.value.interval);
    
    const newContent = {
        id: Date.now() + '_' + Math.random().toString(36).substr(2, 9),
        text: original.text,
        scheduledDate: lastDate.toLocaleDateString('id-ID', { 
            day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' 
        }),
        scheduledDateTime: lastDate.toISOString().slice(0, 16),
        scheduled: false,
        mediaPreview: null,
        mediaFile: null,
        mediaType: null
    };
    
    generatedContents.value.push(newContent);
    
    Swal.fire({
        title: '📋 Diduplikat!',
        text: 'Konten ditambahkan di akhir daftar.',
        icon: 'success',
        timer: 1500,
        showConfirmButton: false
    });
};
// Reorder logic and date re-calculation
const onDragEnd = () => {
    recalculateDates();
};

const recalculateDates = () => {
    let currentDate = new Date(form.value.startDate + 'T' + form.value.postTime);
    
    generatedContents.value.forEach((content, index) => {
        if (index > 0) {
            currentDate.setDate(currentDate.getDate() + form.value.interval);
        }
        
        content.scheduledDateTime = currentDate.toISOString().slice(0, 16);
        content.scheduledDate = currentDate.toLocaleDateString('id-ID', { 
            day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' 
        });
    });
};

// AI: Generate Image for specific card
const generateAIImage = async (index) => {
    const content = generatedContents.value[index];
    
    const { value: prompt } = await Swal.fire({
        title: '🤖 Prompt Gambar AI',
        input: 'textarea',
        inputLabel: 'Deskripsikan gambar yang ingin dibuat',
        inputValue: content.text,
        showCancelButton: true,
        inputValidator: (value) => {
            if (!value) return 'Prompt tidak boleh kosong!';
        }
    });

    if (!prompt) return;

    content.regenerating = true; // Use same flag for loading state
    try {
        const response = await fetch(route('sm_panel.ai.generate-image'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ prompt })
        });

        const data = await response.json();
        if (data.success) {
            content.mediaPreview = data.temp_url || data.url;
            content.mediaType = 'image';
            // We don't have the File object for generated image, 
            // the backend should handle the URL if it's already on our server
            content.isAiGenerated = true; 
            content.media_urls = [data.url]; // Store the permanent local URL
            
            Swal.fire({
                title: '🎨 Gambar Berhasil Dibuat!',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        } else {
            throw new Error(data.error);
        }
    } catch (error) {
        Swal.fire({
            title: 'Gagal Generate Gambar',
            text: error.message,
            icon: 'error'
        });
    } finally {
        content.regenerating = false;
    }
};

// AI: Suggest Hashtags
const suggestHashtags = async (index) => {
    const content = generatedContents.value[index];
    content.regenerating = true;
    
    try {
        const response = await fetch(route('sm_panel.ai.generate-hashtags'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ 
                content: content.text,
                count: 5
            })
        });

        const data = await response.json();
        if (data.success) {
            content.text = content.text + "\n\n" + data.hashtags;
        } else {
            throw new Error(data.error);
        }
    } catch (error) {
        Swal.fire({
            title: 'Gagal Suggest Hashtag',
            text: error.message,
            icon: 'error'
        });
    } finally {
        content.regenerating = false;
    }
};

// Bulk Media Functions
const handleBulkMedia = (event) => {
    const file = event.target.files[0];
    if (!file) return;
    
    bulkMediaFile.value = file;
    const reader = new FileReader();
    reader.onload = (e) => {
        bulkMediaPreview.value = e.target.result;
        
        // Apply to all existing contents
        generatedContents.value.forEach(content => {
            content.mediaPreview = e.target.result;
            content.mediaFile = file;
            content.mediaType = 'image';
        });
        
        Swal.fire({
            title: '🖼️ Media Diterapkan!',
            text: 'Gambar telah dipasang ke semua konten.',
            icon: 'success',
            timer: 1500,
            showConfirmButton: false
        });
    };
    reader.readAsDataURL(file);
};

const removeBulkMedia = () => {
    bulkMediaFile.value = null;
    bulkMediaPreview.value = null;
    generatedContents.value.forEach(content => {
        content.mediaPreview = null;
        content.mediaFile = null;
        content.mediaType = null;
    });
};

const showMockup = (index) => {
    activeMockup.value = generatedContents.value[index];
    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('mockupModal'));
    modal.show();
};

const scheduleAll = async () => {
    const result = await Swal.fire({
        title: 'Jadwalkan Semua?',
        html: `<p>${generatedContents.value.length} konten akan dijadwalkan untuk posting otomatis.</p>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Jadwalkan',
        cancelButtonText: 'Batal'
    });

    if (!result.isConfirmed) return;

    scheduling.value = true;

    try {
        // Use FormData for file upload support
        const formData = new FormData();
        formData.append('platform', form.value.platform);
        
        // Send multiple account IDs
        form.value.selectedAccountIds.forEach((id, i) => {
            formData.append(`selectedAccountIds[${i}]`, id);
        });
        
        generatedContents.value.forEach((content, index) => {
            formData.append(`contents[${index}][text]`, content.text);
            formData.append(`contents[${index}][scheduledDateTime]`, content.scheduledDateTime);
            
            if (content.mediaFile) {
                formData.append(`contents[${index}][media]`, content.mediaFile);
                formData.append(`contents[${index}][mediaType]`, content.mediaType);
            } else if (content.mediaPreview && content.isAiGenerated) {
                formData.append(`contents[${index}][aiImageUrl]`, content.mediaPreview);
                formData.append(`contents[${index}][mediaType]`, 'image');
            }
        });

        const response = await fetch(route('sm_panel.ai.schedule-bulk'), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });

        const data = await response.json();
        
        if (data.success) {
            generatedContents.value.forEach(c => c.scheduled = true);
            Swal.fire({
                title: '✅ Berhasil!',
                text: data.message || `${data.scheduled_count} konten berhasil dijadwalkan!`,
                icon: 'success'
            });
        } else {
            throw new Error(data.error);
        }
    } catch (error) {
        Swal.fire({
            title: 'Gagal Menjadwalkan',
            text: error.message || 'Terjadi kesalahan.',
            icon: 'error'
        });
    } finally {
        scheduling.value = false;
    }
};

onMounted(() => {
    // Set default start date to tomorrow
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    form.value.startDate = tomorrow.toISOString().split('T')[0];
    
    // Auto-select first platform and account if available
    if (props.accounts) {
        const platforms = Object.keys(props.accounts);
        if (platforms.length > 0) {
            const firstPlatform = platforms[0];
            form.value.platform = firstPlatform;
            
            // Auto-select first account
            if (props.accounts[firstPlatform] && props.accounts[firstPlatform].length > 0) {
                form.value.selectedAccountIds = [props.accounts[firstPlatform][0].id];
            }
        }
    }
});
</script>

<style scoped>
.text-gradient {
    background: linear-gradient(45deg, #2563eb, #7c3aed);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}

.icon-wrapper {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, rgba(37, 99, 235, 0.15) 0%, rgba(124, 58, 237, 0.15) 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.platform-chip {
    transition: all 0.2s ease;
}

.platform-chip:hover {
    transform: translateY(-2px);
}

.cursor-pointer {
    cursor: pointer;
}

.rounded-4 {
    border-radius: 1rem !important;
}

.content-item {
    transition: all 0.2s ease;
}

.content-item:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.bg-success-light {
    background-color: rgba(25, 135, 84, 0.1);
}

.content-preview {
    max-height: 120px;
    overflow-y: auto;
    font-size: 0.9rem;
}

.account-chip {
    transition: all 0.2s ease;
}

.account-chip:hover {
    background-color: rgba(37, 99, 235, 0.05);
}

.cursor-grab {
    cursor: grab;
}
.cursor-grab:active {
    cursor: grabbing;
}
.content-item {
    transition: all 0.3s ease;
}
.content-item.scheduled {
    background-color: #e9f7ef;
}
.sortable-ghost {
    opacity: 0.5;
    background: #f8f9fa;
    border: 2px dashed #ccc !important;
}

.bg-primary-light {
    background-color: rgba(37, 99, 235, 0.1);
}

.hover-shadow:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    background-color: #f8f9fa !important;
}

/* FullCalendar Premium Styles */
:deep(.fc) {
    --fc-border-color: #f1f3f5;
    --fc-button-bg-color: #2563eb;
    --fc-button-border-color: #2563eb;
    --fc-button-hover-bg-color: #1d4ed8;
    --fc-event-bg-color: #2563eb;
    --fc-today-bg-color: #f8fbff;
    font-family: inherit;
}

:deep(.fc .fc-toolbar-title) {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1e293b;
}

:deep(.fc .fc-button) {
    border-radius: 30px;
    padding: 0.5rem 1.25rem;
    font-weight: 600;
    text-transform: capitalize;
}

:deep(.fc-event) {
    cursor: pointer;
    transition: transform 0.2s;
}

:deep(.fc-event:hover) {
    transform: scale(1.02);
}

:deep(.fc-daygrid-event-dot) {
    display: none;
}

.calendar-container {
    min-height: 500px;
}
</style>
