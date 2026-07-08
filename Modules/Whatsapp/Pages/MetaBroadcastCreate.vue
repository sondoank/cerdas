<template>
    <Head :title="__('Buat Broadcast Official')" />

    <MainLayout>
        <div class="page-wrapper">
            <div class="content container-fluid">
                <!-- HERO HEADER -->
                <div class="rounded-4 mb-4 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
                     style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                             <i class="fas fa-bullhorn" style="color:#c7d2fe;font-size:1.15rem;"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold text-white">{{ __('Buat Broadcast Official') }}</h4>
                            <div class="x-small text-white-50 mt-0.5">WhatsApp Official &bull; {{ __('Buat Broadcast') }}</div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap align-items-center">
                        <Link :href="route('wom.broadcast')" class="btn btn-sm btn-light rounded-pill px-3 py-2 fw-semibold text-dark">
                            <i class="fa fa-arrow-left me-1"></i> {{ __('Kembali') }}
                        </Link>
                    </div>
                </div>

                <form @submit.prevent="submit">
                    <div class="row">
                        <!-- Left Column: Settings -->
                        <div class="col-lg-8">
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-body p-4">
                                    <h5 class="fw-bold mb-4 text-dark">{{ __('Konfigurasi Pengiriman') }}</h5>
                                    
                                    <div class="row g-3">
                                        <!-- Device Selection -->
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold text-dark">{{ __('Pilih Device Official') }}</label>
                                            <select v-model="form.device_id" class="form-select rounded-pill px-4 py-2 text-dark" required>
                                                <option value="" disabled>{{ __('Pilih Device') }}</option>
                                                <option v-for="d in devices" :key="d.id" :value="d.id">
                                                    {{ d.name }} ({{ d.phone }})
                                                </option>
                                            </select>
                                        </div>

                                        <!-- Template Selection -->
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold text-dark">{{ __('Pilih Template Meta') }}</label>
                                            <select v-model="form.template_id" class="form-select rounded-pill px-4 py-2 text-dark" required @change="onTemplateChange">
                                                <option value="" disabled>{{ __('Pilih Template') }}</option>
                                                <option v-for="t in templates" :key="t.id" :value="t.id">
                                                    {{ t.name }} ({{ t.language }})
                                                </option>
                                            </select>
                                        </div>

                                        <!-- Scheduling -->
                                        <div class="col-md-12 mb-3">
                                            <div class="p-3 bg-soft-primary border rounded-4 text-primary-emphasis">
                                                <div class="form-check form-switch mb-2">
                                                    <input class="form-check-input cursor-pointer" type="checkbox" v-model="isScheduled" id="schedule_switch">
                                                    <label class="form-check-label fw-bold cursor-pointer" for="schedule_switch">{{ __('Jadwalkan Pengiriman (Opsional)') }}</label>
                                                </div>
                                                <div v-if="isScheduled" class="mt-3">
                                                    <input type="datetime-local" v-model="form.schedule_at" class="form-control rounded-pill px-4 py-2 text-dark" required>
                                                    <div class="form-text small text-muted-emphasis mt-2">{{ __('Pesan akan dikirim otomatis pada waktu yang ditentukan.') }}</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div v-if="requiresMedia" class="col-md-12 mb-3 mt-2">
                                            <div class="p-4 bg-light border border-dashed rounded-4 shadow-sm text-center" style="border-color: #6366f1 !important; border-width: 2px;">
                                                <label class="form-label fw-bold text-dark mb-2">
                                                    <i class="fa fa-paperclip me-1 text-primary"></i> 
                                                    {{ __('Lampirkan File Media') }} ({{ mediaType }})
                                                </label>
                                                <input type="file" @input="form.media_file = $event.target.files[0]" class="form-control rounded-pill px-4" accept="image/*,video/*,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
                                                <div class="form-text text-primary small mt-2 fw-medium">
                                                    * {{ __('Template ini mewajibkan lampiran file') }} {{ mediaType }}.
                                                </div>
                                            </div>
                                        </div>

                                        <hr class="opacity-10 my-4">

                                        <!-- Audience Selection -->
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label fw-bold text-dark">{{ __('Target Audiens') }}</label>
                                            <div class="d-flex gap-4 mt-2 flex-wrap">
                                                <div class="form-check">
                                                    <input class="form-check-input cursor-pointer" type="radio" v-model="form.audience_type" value="category" id="type_category">
                                                    <label class="form-check-label cursor-pointer text-dark small fw-medium" for="type_category">{{ __('Berdasarkan Kategori Kontak') }}</label>
                                                </div>
                                                 <div class="form-check">
                                                    <input class="form-check-input cursor-pointer" type="radio" v-model="form.audience_type" value="manual" id="type_manual">
                                                    <label class="form-check-label cursor-pointer text-dark small fw-medium" for="type_manual">{{ __('Input Manual (Nomor HP)') }}</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input cursor-pointer" type="radio" v-model="form.audience_type" value="excel" id="type_excel">
                                                    <label class="form-check-label cursor-pointer text-dark small fw-medium" for="type_excel">{{ __('Import dari Excel') }}</label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Category Audience -->
                                        <div v-if="form.audience_type === 'category'" class="col-md-6 mb-3">
                                            <label class="form-label text-dark small fw-semibold">{{ __('Pilih Kategori') }}</label>
                                            <select v-model="form.category" class="form-select rounded-pill px-4 py-2 text-dark">
                                                <option value="">{{ __('Semua Kontak') }}</option>
                                                <option v-for="cat in categories" :key="cat.category" :value="cat.category">
                                                    {{ cat.category }}
                                                </option>
                                            </select>
                                        </div>

                                        <!-- Manual Audience -->
                                        <div v-if="form.audience_type === 'manual'" class="col-md-12 mb-3">
                                            <label class="form-label text-dark small fw-semibold">{{ __('Daftar Nomor (Pisahkan dengan koma)') }}</label>
                                            <textarea v-model="form.manual_numbers" class="form-control rounded-4 p-3 text-dark" rows="3" :placeholder="__('62812xxx, 62856xxx')"></textarea>
                                        </div>

                                        <!-- Excel Audience -->
                                        <div v-if="form.audience_type === 'excel'" class="col-md-12 mb-3">
                                            <div class="p-4 border border-dashed rounded-4 bg-light">
                                                <label class="form-label fw-bold text-dark">{{ __('Unggah File Excel (.xlsx)') }}</label>
                                                <div class="input-group gap-2">
                                                    <input type="file" @input="form.excel_file = $event.target.files[0]" class="form-control rounded-pill px-4 py-2" accept=".xlsx">
                                                    <a href="/templates/sample_broadcast_meta.xlsx" target="_blank" class="btn btn-success rounded-pill px-4 py-2 fw-semibold">
                                                        <i class="fa fa-download me-1"></i> {{ __('Contoh Excel') }}
                                                    </a>
                                                </div>
                                                <div class="form-text small text-muted mt-3">
                                                    * {{ __('Pastikan kolom pertama bernama phone. Kolom berikutnya var1, var2, dst sesuai urutan variabel template.') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Variable Mapping -->
                            <div v-if="selectedTemplateVariables.length > 0 && form.audience_type !== 'excel'" class="card border-0 shadow-sm rounded-4">
                                <div class="card-body p-4">
                                    <h5 class="fw-bold mb-4 text-dark">{{ __('Pemetaan Variabel Template') }}</h5>
                                    <p class="text-muted small mb-4">{{ __('Petakan variabel template Meta ke label dinamis (personalisasi).') }}</p>
                                    
                                    <div v-for="(v, index) in selectedTemplateVariables" :key="v" class="row mb-3 align-items-center">
                                        <div class="col-md-3">
                                            <span class="badge bg-secondary px-3 py-2 rounded-pill fw-semibold opacity-75">{{ __('Variabel') }} {{ v }}</span>
                                        </div>
                                        <div class="col-md-9">
                                            <div class="input-group">
                                                <input type="text" v-model="form.variables[index]" class="form-control rounded-start-pill px-4 text-dark" :placeholder="__('Isi teks atau pilih label...')">
                                                <button type="button" class="btn btn-outline-info dropdown-toggle rounded-end-pill px-3" data-bs-toggle="dropdown" aria-expanded="false">
                                                    Tag
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4">
                                                    <li><a class="dropdown-item py-2 px-3 small" href="#" @click.prevent="form.variables[index] = '[nama]'">[nama] - Nama Pelanggan</a></li>
                                                    <li><a class="dropdown-item py-2 px-3 small" href="#" @click.prevent="form.variables[index] = '[hari]'">[hari] - Hari Ini</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Preview -->
                        <div class="col-lg-4">
                            <div class="sticky-top" style="top: 100px; z-index: 10;">
                                <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                                    <div class="card-header bg-success text-white py-3 border-0">
                                        <h6 class="mb-0 fw-bold"><i class="fab fa-whatsapp me-2"></i>{{ __('Live Preview') }}</h6>
                                    </div>
                                     <div class="card-body bg-light p-4">
                                         <div class="whatsapp-card mx-auto shadow-sm" style="border-radius: 12px; overflow: hidden; background: white; border-bottom: 3px solid #ddd; max-width: 280px;">
                                             <!-- Media Preview -->
                                             <div v-if="requiresMedia" class="bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center" style="height: 150px;">
                                                 <div v-if="mediaPreviewUrl" class="w-100 h-100">
                                                     <img v-if="mediaType === 'IMAGE'" :src="mediaPreviewUrl" class="w-100 h-100 object-fit-cover">
                                                     <div v-else class="text-center p-3">
                                                         <i class="fa fa-file-alt fa-3x text-muted"></i>
                                                         <div class="small mt-2 text-muted">{{ mediaType }} File</div>
                                                     </div>
                                                 </div>
                                                 <div v-else class="text-muted small text-center px-4">
                                                     <i class="fa fa-image fa-2x mb-2 d-block"></i>
                                                     {{ __('Media muncul di sini') }}
                                                 </div>
                                             </div>

                                             <div class="p-3">
                                                 <div v-if="!selectedTemplate" class="text-center py-5 opacity-25 italic small text-dark">
                                                     {{ __('Belum ada template dipilih') }}
                                                 </div>
                                                 <div v-else>
                                                     <p class="text-dark" style="white-space: pre-wrap; font-size: 14px;" v-html="previewContent"></p>
                                                 </div>
                                             </div>

                                             <!-- Buttons Preview -->
                                             <div v-if="templateButtons.length > 0" class="border-top bg-light">
                                                 <div v-for="(btn, i) in templateButtons" :key="i" class="py-2 text-center border-bottom text-primary small fw-bold bg-white mx-2 my-1 rounded-2 shadow-sm">
                                                     <i v-if="btn.type === 'PHONE_NUMBER'" class="fa fa-phone me-1"></i>
                                                     <i v-else-if="btn.type === 'URL'" class="fa fa-external-link-alt me-1"></i>
                                                     {{ btn.text }}
                                                 </div>
                                             </div>
                                         </div>
                                         <div class="mt-2 text-center small text-muted">{{ __('Akurasi preview tergantung pada data Meta.') }}</div>
                                     </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 shadow-lg fw-bold text-white" :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                    {{ isScheduled ? __('JADWALKAN BROADCAST') : __('KIRIM BROADCAST SEKARANG') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { useForm, Link, Head, usePage } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import Swal from 'sweetalert2';

const props = defineProps({
    devices: Array,
    templates: Array,
    categories: Array
});

const isScheduled = ref(false);
const mediaPreviewUrl = ref(null);

const page = usePage();
const __ = (key) => {
    const translations = page.props.translations || {};
    return translations[key] || key;
};

const form = useForm({
    device_id: '',
    template_id: '',
    audience_type: 'category',
    category: '',
    manual_numbers: '',
    variables: [],
    media_file: null,
    excel_file: null,
    schedule_at: null
});

watch(() => form.media_file, (file) => {
    if (file && file.type.startsWith('image/')) {
        mediaPreviewUrl.value = URL.createObjectURL(file);
    } else {
        mediaPreviewUrl.value = null;
    }
});

const selectedTemplate = computed(() => {
    return props.templates.find(t => t.id === form.template_id);
});

const templateButtons = computed(() => {
    if (!selectedTemplate.value || !selectedTemplate.value.components) return [];
    const buttons = selectedTemplate.value.components.find(c => c.type.toUpperCase() === 'BUTTONS');
    return buttons ? buttons.buttons : [];
});

const requiresMedia = computed(() => {
    if (!selectedTemplate.value || !selectedTemplate.value.components) return false;
    const header = selectedTemplate.value.components.find(c => c.type.toUpperCase() === 'HEADER');
    return header && ['IMAGE', 'VIDEO', 'DOCUMENT'].includes(header.format.toUpperCase());
});

const mediaType = computed(() => {
    if (!selectedTemplate.value || !selectedTemplate.value.components) return '';
    const header = selectedTemplate.value.components.find(c => c.type.toUpperCase() === 'HEADER');
    return header ? header.format : '';
});

const selectedTemplateVariables = computed(() => {
    if (!selectedTemplate.value || !selectedTemplate.value.components) return [];
    const body = selectedTemplate.value.components.find(c => c.type.toUpperCase() === 'BODY');
    if (!body || !body.text) return [];
    
    const matches = body.text.match(/\{\{\d+\}\}/g);
    return matches ? [...new Set(matches)] : [];
});

function onTemplateChange() {
    form.variables = new Array(selectedTemplateVariables.value.length).fill('');
    form.media_file = null;
}

const previewContent = computed(() => {
    if (!selectedTemplate.value) return '';
    const body = selectedTemplate.value.components.find(c => c.type === 'BODY');
    if (!body) return '';
    
    let text = body.text;
    selectedTemplateVariables.value.forEach((v, i) => {
        let val = form.variables[i] || v;
        if (val === '[nama]') val = '<strong>Budi</strong>';
        text = text.replace(v, `<span class="text-primary fw-bold">${val}</span>`);
    });
    
    return text;
});

function submit() {
    // Validation
    if (form.audience_type !== 'excel' && selectedTemplateVariables.value.length > 0) {
        const emptyVar = form.variables.some(v => !v);
        if (emptyVar) {
            Swal.fire(__('Oops!'), __('Semua variabel template harus diisi atau dipetakan.'), 'warning');
            return;
        }
    }

    if (requiresMedia.value && !form.media_file) {
        Swal.fire(__('Oops!'), __('Template ini mewajibkan lampiran file media.'), 'warning');
        return;
    }

    form.post(route('wom.broadcast.store'), {
        onSuccess: () => {
             Swal.fire({
                title: __('Berhasil!'),
                text: isScheduled.value ? __('Broadcast telah dijadwalkan.') : __('Pesan broadcast sedang diproses.'),
                icon: 'success',
                timer: 3000
            });
        }
    });
}
</script>

<style scoped>
.page-wrapper { background: #f4f7fe; min-height: 100vh; }
.rounded-4 { border-radius: 1.25rem !important; }
.whatsapp-card { box-shadow: 0 1px 0.5px rgba(0,0,0,0.13); }
.italic { font-style: italic; }
.bg-soft-primary { background-color: rgba(75, 123, 236, 0.1); }
</style>
