<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import PortalLayout from '@/Layouts/PortalLayout.vue';
import { ref, computed } from 'vue';
import axios from 'axios';

const props = defineProps({
  templates: Array,
  devices: Array,
  user: Object
});

const isSyncing = ref(false);

const syncDevices = async () => {
    isSyncing.value = true;
    
    // Sync each official device
    const officialDevices = props.devices.filter(d => d.name === 'SonyCRM' || d.name === 'Daftar');
    
    for (const device of officialDevices) {
        try {
            await axios.post(route('client.portal.device.sync'), { device_id: device.id });
        } catch (e) {
            console.error('Sync error:', e);
        }
    }
    
    router.reload({ 
        only: ['devices'],
        onFinish: () => {
            isSyncing.value = false;
        }
    });
};

const urlParams = typeof window !== 'undefined' ? new URLSearchParams(window.location.search) : null;
const prefilledName = urlParams ? urlParams.get('prefill_name') : '';
const prefilledNumbers = urlParams ? urlParams.get('prefill_numbers') : '';

const form = useForm({
  campaign_name: prefilledName || '',
  device_id: props.devices?.[0]?.id || '',
  template_id: '',
  phone_numbers: prefilledNumbers || '',
  csv_file: null,
  image_file: null,
  target_method: 'manual', // manual, csv, contacts
  selected_category: 'MARKETING',
  variables: {}, // Mapping for {{1}}: 'ColumnName'
});

const csvHeaders = ref([]);
const fileInput = ref(null);
const imageInput = ref(null);
const imagePreview = ref(null);
const csvRowCount = ref(0);

const handleFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.csv_file = file;
        
        // Parse CSV headers for mapping
        if (file.name.endsWith('.csv')) {
            const reader = new FileReader();
            reader.onload = (event) => {
                const text = event.target.result;
                const lines = text.split('\n').filter(l => l.trim() !== '');
                const firstLine = lines[0];
                csvHeaders.value = firstLine.split(',').map(h => h.trim().replace(/"/g, ''));
                csvRowCount.value = lines.length - 1; // Exclude header
                
                // Reset variables mapping
                form.variables = {};
            };
            reader.readAsText(file);
        } else {
            csvHeaders.value = [];
        }
    }
};

const getTemplateVariables = (templateId) => {
    const body = getTemplatePart(templateId, 'BODY');
    if (!body || !body.text) return [];
    
    const matches = body.text.match(/{{(\d+)}}/g);
    if (!matches) return [];
    
    return [...new Set(matches.map(m => m.replace(/{{|}}/g, '')))].sort((a, b) => a - b);
};

const handleImageChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.image = file;
        const reader = new FileReader();
        reader.onload = (e) => {
            imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const getTemplatePart = (templateId, partType) => {
    const template = props.templates.find(t => t.id === templateId);
    if (!template || !template.components) return null;
    
    try {
        const components = typeof template.components === 'string' 
            ? JSON.parse(template.components) 
            : template.components;
        return components.find(c => c.type === partType);
    } catch (e) {
        return null;
    }
};

const isFormValid = computed(() => {
    if (!form.device_id) return false;
    const hasNumbers = form.phone_numbers && form.phone_numbers.trim().length > 0;
    const hasCsv = form.csv_file !== null;
    if (!hasNumbers && !hasCsv) return false;
    if (!form.template_id) return false;
    if (form.target_method === 'csv' && getTemplateVariables(form.template_id).length > 0) {
        const requiredVars = getTemplateVariables(form.template_id);
        const mappedVars = Object.keys(form.variables);
        if (!requiredVars.every(v => mappedVars.includes(v) && form.variables[v])) return false;
    }
    if (!form.campaign_name || form.campaign_name.trim().length < 3) return false;
    return true;
});

const costSummary = computed(() => {
    const localRate = props.user?.wa_rate_local || 850;
    const globalRate = props.user?.wa_rate_global || 1500;
    let localCount = 0;
    let globalCount = 0;
    
    if (form.target_method === 'manual' && form.phone_numbers) {
        const numbers = form.phone_numbers.split(',').map(n => n.trim()).filter(n => n !== '');
        numbers.forEach(num => {
            const cleanNum = String(num).replace(/\D/g, '');
            if (cleanNum.startsWith('62') || cleanNum.startsWith('08')) {
                localCount++;
            } else {
                globalCount++;
            }
        });
    } else if (form.target_method === 'csv') {
        localCount = csvRowCount.value;
    }
    
    const totalCost = (localCount * localRate) + (globalCount * globalRate);
    return { localCount, globalCount, totalCost, localRate, globalRate };
});

const submit = () => {
    if (!isFormValid.value) return;
    form.post(route('client.portal.campaign.store'), {
        forceFormData: true,
        onSuccess: () => {
            form.reset();
            imagePreview.value = null;
            csvHeaders.value = [];
        },
    });
};

const testPhone = ref('');
const isSendingTest = ref(false);

const sendTest = async () => {
    if (!form.device_id) {
        Swal.fire(__('Perhatian'), __('Silakan pilih Device pengirim terlebih dahulu di Langkah 1.'), 'warning');
        return;
    }
    if (!form.template_id) {
        Swal.fire(__('Perhatian'), __('Silakan klik salah satu Template pesan di Langkah 3.'), 'warning');
        return;
    }
    if (!testPhone.value) {
        Swal.fire(__('Perhatian'), __('Masukkan nomor HP untuk uji coba.'), 'warning');
        return;
    }

    isSendingTest.value = true;
    try {
        const response = await axios.post(route('client.portal.campaign.test'), {
            device_id: form.device_id,
            template_id: form.template_id,
            phone: testPhone.value,
            variables: form.variables
        });

        if (response.data.success) {
            Swal.fire(__('Berhasil'), __('Pesan uji coba telah dikirim ke :phone', {phone: testPhone.value}), 'success');
        } else {
            Swal.fire(__('Gagal'), response.data.message || __('Gagal mengirim pesan uji coba'), 'error');
        }
    } catch (e) {
        Swal.fire(__('Error'), __('Terjadi kesalahan sistem.'), 'error');
    } finally {
        isSendingTest.value = false;
    }
};
</script>

<template>
  <Head :title="__('Buat Kampanye Blast Baru')" />

  <PortalLayout>
    <div class="container-fluid py-4 px-0 position-relative overflow-hidden">
        <!-- Decorative Background Shapes -->
        <div class="glass-shape-1"></div>
        <div class="glass-shape-2"></div>
        <div class="glass-shape-3"></div>

        <div class="">
            <!-- Header Section -->
            <div class="mb-4">
                <h4 class="fw-bold text-dark mb-1">{{ __('Buat Kampanye Blast Baru') }}</h4>
                <p class="text-muted x-small mb-0">{{ __('Luncurkan kampanye pengiriman pesan massal dalam hitungan menit.') }}</p>
            </div>

            <form @submit.prevent="submit" class="row g-3">
                <!-- STEP 1: PILIH DEVICE -->
                <div class="col-12 z-index-1">
                    <div class="card-premium-glass shadow-premium rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="step-label">
                                    <span class="step-num-premium bg-gradient-indigo shadow-glow">1</span>
                                    <span class="xx-small fw-bold text-uppercase text-dark tracking-wider">{{ __('Pilih Device Pengirim') }}</span>
                                </div>
                                <button type="button" @click="syncDevices" class="btn btn-xs btn-white shadow-sm rounded-pill d-flex align-items-center px-3 border" :disabled="isSyncing">
                                    <vue-feather type="refresh-cw" size="10" class="me-1 text-primary" :class="{'spin-anim': isSyncing}"></vue-feather>
                                    <span class="text-primary">{{ isSyncing ? __('Syncing...') : __('Refresh Status') }}</span>
                                </button>
                            </div>
                            <div class="row g-2">
                                <template v-for="device in devices" :key="device.id">
                                    <div v-if="device.name === 'SonyCRM' || device.name === 'Daftar'" class="col-md-3">
                                        <div 
                                            @click="form.device_id = device.id"
                                            class="device-card p-2 px-3 rounded-3 border-2 cursor-pointer transition-all h-100"
                                            :class="form.device_id === device.id ? 'active' : ''"
                                        >
                                            <div class="d-flex align-items-center">
                                                <div class="device-avatar-container me-2 position-relative">
                                                    <div v-if="device.pic_url" class="device-avatar-img">
                                                        <img :src="device.pic_url" class="rounded-circle w-100 h-100 object-fit-cover" />
                                                    </div>
                                                    <div v-else class="device-avatar-initial rounded-circle d-flex align-items-center justify-content-center fw-bold">
                                                        {{ device.name.charAt(0) }}
                                                    </div>
                                                    <div class="status-indicator" :class="device.status === 'connected' ? 'online' : 'offline'"></div>
                                                </div>
                                                <div class="overflow-hidden">
                                                    <div class="fw-bold x-small text-dark text-truncate">{{ device.name }}</div>
                                                    <div class="xx-small text-primary fw-bold">{{ __('Meta Official Provider') }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 2: TARGET PENERIMA -->
                <div class="col-12 z-index-1">
                    <div class="card-premium-glass-emerald shadow-premium rounded-4">
                        <div class="card-body p-4">
                            <div class="step-label mb-3">
                                <span class="step-num-premium bg-gradient-emerald shadow-glow-emerald">2</span>
                                <span class="xx-small fw-bold text-uppercase text-dark tracking-wider">{{ __('Tentukan Target Penerima') }}</span>
                            </div>
                            
                            <div class="target-tabs-premium mb-3 w-100 p-1 bg-light-soft rounded-pill d-flex">
                                <button type="button" @click="form.target_method = 'manual'" class="tab-btn-premium custom-tooltip" :data-tooltip="__('Ketik nomor tujuan satu per satu.')" :class="{active: form.target_method === 'manual'}">{{ __('Manual') }}</button>
                                <button type="button" @click="form.target_method = 'csv'" class="tab-btn-premium custom-tooltip" :data-tooltip="__('Unggah ribuan nomor sekaligus via file Excel/CSV.')" :class="{active: form.target_method === 'csv'}">{{ __('Excel / CSV') }}</button>
                                <button type="button" @click="form.target_method = 'contacts'" class="tab-btn-premium custom-tooltip" :data-tooltip="__('Pilih nomor dari daftar kontak CRM Anda.')" :class="{active: form.target_method === 'contacts'}">{{ __('Kontak CRM') }}</button>
                            </div>

                            <div v-if="form.target_method === 'manual'" class="fade-in">
                                <textarea 
                                    v-model="form.phone_numbers"
                                    rows="3"
                                    :placeholder="__('Masukkan nomor HP (628...), pisahkan dengan koma')"
                                    class="form-control rounded-3 border-0 bg-light p-3 xx-small shadow-none"
                                ></textarea>
                            </div>

                            <div v-if="form.target_method === 'csv'" class="fade-in">
                                <div 
                                    @click="$refs.fileInput.click()"
                                    class="p-3 text-center rounded-3 border-2 border-dashed bg-light hover-light transition-all cursor-pointer"
                                    style="border-color: #cbd5e1;"
                                >
                                    <input type="file" ref="fileInput" class="d-none" @change="handleFileChange" />
                                    <vue-feather type="upload-cloud" class="text-muted mb-1" size="20"></vue-feather>
                                    <h6 class="fw-bold text-dark mb-0 xx-small">{{ form.csv_file ? form.csv_file.name : __('Klik untuk Upload File Excel/CSV') }}</h6>
                                    <p class="xxx-small text-muted mb-0 custom-tooltip" :data-tooltip="__('Pastikan kolom A berisi nomor WhatsApp (format: 628...)')">{{ __('Kolom pertama wajib berisi nomor HP') }}</p>
                                </div>

                                <!-- Variable Mapping Section -->
                                <div v-if="csvHeaders.length > 0 && form.template_id && getTemplateVariables(form.template_id).length > 0" class="mt-3 p-3 bg-primary-subtle rounded-4 border border-primary-subtle">
                                    <h6 class="xxx-small fw-bold text-primary text-uppercase tracking-wider mb-3">{{ __('Pemetaan Variabel Pesan') }}</h6>
                                    <div class="row g-2">
                                        <div v-for="variable in getTemplateVariables(form.template_id)" :key="variable" class="col-md-6">
                                            <label class="xxxx-small fw-bold text-muted mb-1">
                                                {{ __('Variabel') }} <span v-text="'{{' + variable + '}}'"></span>
                                            </label>
                                            <select v-model="form.variables[variable]" class="form-select form-select-sm xxx-small rounded-3 border-0 shadow-sm">
                                                <option value="">{{ __('Pilih Kolom...') }}</option>
                                                <option v-for="header in csvHeaders" :key="header" :value="header">{{ header }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div v-if="form.target_method === 'contacts'" class="fade-in">
                                <div class="alert alert-info py-2 xx-small mb-0 rounded-3 border-0">
                                    <vue-feather type="info" size="12" class="me-2"></vue-feather>
                                    {{ __('Fitur pilih dari kontak sedang disiapkan.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 3: PILIH TEMPLATE -->
                <div class="col-12 z-index-1">
                    <div class="card-premium-glass-indigo shadow-premium rounded-4">
                        <div class="card-body p-4">
                            <div class="step-label mb-3">
                                <span class="step-num-premium bg-gradient-blue shadow-glow-blue">3</span>
                                <span class="xx-small fw-bold text-uppercase text-dark tracking-wider">{{ __('Pilih Template Pesan & Preview') }}</span>
                            </div>
                            
                            <!-- Category Tabs Full Width -->
                            <div class="target-tabs-premium mb-3 w-100 p-1 bg-light-soft rounded-pill d-flex">
                                <button type="button" @click="form.selected_category = 'MARKETING'" class="tab-btn-premium" :class="{active: form.selected_category === 'MARKETING'}">{{ __('Marketing') }}</button>
                                <button type="button" @click="form.selected_category = 'UTILITY'" class="tab-btn-premium" :class="{active: form.selected_category === 'UTILITY'}">{{ __('Utility') }}</button>
                                <button type="button" @click="form.selected_category = 'AUTHENTICATION'" class="tab-btn-premium" :class="{active: form.selected_category === 'AUTHENTICATION'}">{{ __('Auth') }}</button>
                            </div>

                            <div class="row g-4">
                                <!-- Left: Template List (1 Column) -->
                                <div class="col-md-5">
                                    <div class="template-list-scroll custom-scrollbar pe-2" style="max-height: 400px; overflow-y: auto;">
                                        <div 
                                            v-for="(template, index) in templates.filter(t => t.category === form.selected_category)" 
                                            :key="template.id" 
                                            class="mb-2 fade-in" 
                                            @click="form.template_id = template.id"
                                        >
                                            <div 
                                                class="template-card-row p-2 px-3 rounded-3 border cursor-pointer transition-all d-flex align-items-center"
                                                :class="form.template_id === template.id ? 'active' : ''"
                                            >
                                                <span class="template-index me-3">{{ index + 1 }}</span>
                                                <div class="flex-grow-1 overflow-hidden">
                                                    <h6 class="fw-bold text-dark mb-0 xx-small text-truncate">{{ template.name }}</h6>
                                                    <div class="xxx-small text-muted text-uppercase tracking-wider">{{ __('META OFFICIAL') }}</div>
                                                </div>
                                                <div v-if="form.template_id === template.id" class="check-dot-v2 ms-2">
                                                    <vue-feather type="check" size="10"></vue-feather>
                                                </div>
                                            </div>
                                        </div>
                                        <div v-if="templates.filter(t => t.category === form.selected_category).length === 0" class="text-center py-4 opacity-50">
                                            <vue-feather type="inbox" size="32" class="mb-2 text-muted"></vue-feather>
                                            <p class="xx-small text-muted">{{ __('Tidak ada template.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right: Preview Area -->
                                <div class="col-md-7">
                                    <div class="preview-container h-100 rounded-4 p-3 d-flex flex-column align-items-center justify-content-center bg-light border-0">
                                        <div v-if="form.template_id" class="whatsapp-mockup fade-in shadow-lg">
                                            <div class="wa-header p-2 px-3 d-flex align-items-center">
                                                <vue-feather type="chevron-left" size="14" class="me-2"></vue-feather>
                                                <div class="wa-avatar me-2"></div>
                                                <div class="flex-grow-1 overflow-hidden">
                                                    <div class="fw-bold xxx-small text-white line-height-1 text-truncate">{{ __('Meta Business') }}</div>
                                                    <div class="xxx-small text-white-50">{{ __('Online') }}</div>
                                                </div>
                                                <vue-feather type="video" size="14" class="me-3 opacity-75"></vue-feather>
                                                <vue-feather type="phone" size="14" class="me-1 opacity-75"></vue-feather>
                                            </div>
                                            <div class="wa-body p-3 flex-grow-1 position-relative custom-scrollbar" style="overflow-y: auto;">
                                                <div class="wa-bubble p-2 shadow-sm rounded-3 bg-white position-relative mb-2">
                                                    <!-- Header Media or Text -->
                                                    <div v-if="getTemplatePart(form.template_id, 'HEADER')?.format === 'IMAGE' || imagePreview" class="wa-media mb-2 rounded-2 overflow-hidden border bg-light d-flex align-items-center justify-content-center" style="min-height: 100px;">
                                                        <img v-if="imagePreview" :src="imagePreview" class="img-fluid w-100 h-100 object-fit-cover" />
                                                        <img v-else-if="getTemplatePart(form.template_id, 'HEADER')?.example?.header_handle" :src="getTemplatePart(form.template_id, 'HEADER')?.example?.header_handle[0]" class="img-fluid w-100 h-100 object-fit-cover" />
                                                        <vue-feather v-else type="image" class="text-muted opacity-25" size="24"></vue-feather>
                                                    </div>
                                                    <div v-if="getTemplatePart(form.template_id, 'HEADER')?.text" class="fw-bold xx-small mb-1 text-dark">
                                                        {{ getTemplatePart(form.template_id, 'HEADER').text }}
                                                    </div>

                                                    <!-- Body Text -->
                                                    <div class="xxx-small text-dark mb-1 white-space-pre-line">
                                                        {{ getTemplatePart(form.template_id, 'BODY')?.text || __('Memuat narasi...') }}
                                                    </div>

                                                    <!-- Footer -->
                                                    <div v-if="getTemplatePart(form.template_id, 'FOOTER')?.text" class="xxx-small text-muted mb-2 border-top pt-1 mt-1 opacity-75">
                                                        {{ getTemplatePart(form.template_id, 'FOOTER').text }}
                                                    </div>

                                                    <!-- Buttons Placeholder -->
                                                    <div v-if="getTemplatePart(form.template_id, 'BUTTONS')" class="wa-buttons border-top pt-2 mt-1">
                                                        <div v-for="btn in getTemplatePart(form.template_id, 'BUTTONS').buttons" :key="btn.text" class="wa-btn-fake py-1 text-primary text-center xxx-small fw-bold border rounded-2 mb-1">
                                                            <vue-feather :type="btn.type === 'URL' ? 'external-link' : 'phone'" size="8" class="me-1"></vue-feather>
                                                            <span v-text="btn.text"></span>
                                                        </div>
                                                    </div>

                                                    <div class="text-end mt-1">
                                                        <span class="xxxx-small text-muted opacity-50">09:41 <vue-feather type="check" size="8" class="ms-1 text-primary"></vue-feather></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="wa-footer p-2 px-3 d-flex align-items-center bg-white border-top">
                                                <vue-feather type="plus" size="16" class="text-primary me-2"></vue-feather>
                                                <div class="wa-input-fake flex-grow-1 mx-2"></div>
                                                <vue-feather type="camera" size="16" class="text-primary mx-1"></vue-feather>
                                                <vue-feather type="mic" size="16" class="text-primary ms-2"></vue-feather>
                                            </div>
                                        </div>
                                        <div v-else class="text-center py-5 opacity-25">
                                            <vue-feather type="smartphone" size="48" class="mb-3"></vue-feather>
                                            <p class="xx-small fw-bold text-uppercase tracking-wider">{{ __('Pilih template untuk melihat preview') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 4 & 5: MEDIA & LAUNCH -->
                <div class="col-12 mb-4 z-index-1">
                    <div class="card-premium-glass-purple shadow-premium rounded-4">
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="step-label mb-3">
                                        <span class="step-num-premium bg-gradient-purple shadow-glow-purple">4</span>
                                        <span class="xx-small fw-bold text-uppercase text-dark tracking-wider">{{ __('Unggah Gambar (Opsional)') }}</span>
                                    </div>
                                    <div class="media-upload-area p-3 rounded-3 bg-light border-0 d-flex align-items-center">
                                        <div class="preview-box me-3 rounded-3 overflow-hidden border bg-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                            <img v-if="imagePreview" :src="imagePreview" class="img-fluid object-fit-cover w-100 h-100" />
                                            <vue-feather v-else type="image" class="text-muted-light" size="20"></vue-feather>
                                        </div>
                                        <div>
                                            <input type="file" ref="imageInput" class="d-none" accept="image/*" @change="handleImageChange" />
                                            <button type="button" @click="$refs.imageInput.click()" class="btn btn-outline-primary btn-xs mb-1">{{ __('Pilih Gambar') }}</button>
                                            <p class="xx-small text-muted mb-0">{{ __('Format: JPG, PNG, WEBP. Maks 2MB.') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 border-start ps-md-4">
                                    <div class="step-label mb-3">
                                        <span class="step-num-premium bg-gradient-rose shadow-glow-rose">5</span>
                                        <span class="xx-small fw-bold text-uppercase text-dark tracking-wider">{{ __('Uji Coba & Luncurkan') }}</span>
                                    </div>
                                    <div class="mb-2 custom-tooltip" :data-tooltip="__('Berikan nama unik untuk membedakan riwayat pengiriman Anda.')">
                                        <input 
                                            v-model="form.campaign_name"
                                            type="text" 
                                            :placeholder="__('Nama kampanye (misal: Promo Mei)...')"
                                            class="form-control form-control-sm rounded-2 border-0 bg-light px-3"
                                            required
                                        />
                                    </div>

                                    <!-- Test Send Utility -->
                                    <div class="p-2 bg-light rounded-3 mb-2 border border-dashed">
                                        <div class="d-flex gap-1">
                                            <input v-model="testPhone" type="text" :placeholder="__('No. HP Test (628...)')" class="form-control form-control-sm xxx-small rounded-2 border-0 shadow-none" style="flex: 2;">
                                            <button type="button" @click="sendTest" class="btn btn-dark btn-xs rounded-2 flex-grow-1" :disabled="isSendingTest">
                                                <vue-feather v-if="!isSendingTest" type="send" size="10" class="me-1"></vue-feather>
                                                {{ isSendingTest ? '...' : __('UJI COBA') }}
                                            </button>
                                        </div>
                                    </div>
                                    <!-- Cost Summary -->
                                    <div v-if="costSummary.totalCost > 0" class="p-3 bg-indigo-soft rounded-3 mb-3 border border-indigo-light">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="xx-small fw-bold text-indigo-dark text-uppercase tracking-wider">{{ __('Estimasi Biaya') }}</span>
                                            <vue-feather type="info" size="10" class="text-indigo opacity-50"></vue-feather>
                                        </div>
                                        <div class="d-flex justify-content-between xxx-small mb-1">
                                            <span class="text-muted">{{ __('Nomor Lokal') }} ({{ costSummary.localCount }})</span>
                                            <span class="fw-bold">Rp {{ (costSummary.localCount * costSummary.localRate).toLocaleString() }}</span>
                                        </div>
                                        <div v-if="costSummary.globalCount > 0" class="d-flex justify-content-between xxx-small mb-1">
                                            <span class="text-muted">{{ __('Nomor Int\'l') }} ({{ costSummary.globalCount }})</span>
                                            <span class="fw-bold">Rp {{ (costSummary.globalCount * costSummary.globalRate).toLocaleString() }}</span>
                                        </div>
                                        <div class="border-top mt-2 pt-2 d-flex justify-content-between small">
                                            <span class="fw-bold text-dark">{{ __('Total') }}</span>
                                            <span class="fw-extrabold text-indigo">Rp {{ costSummary.totalCost.toLocaleString() }}</span>
                                        </div>
                                    </div>

                                    <button 
                                        type="submit"
                                        class="btn btn-primary-launch w-100"
                                        :disabled="!isFormValid || form.processing"
                                    >
                                        <template v-if="form.processing">
                                            <span class="spinner-border spinner-border-sm" role="status"></span>
                                        </template>
                                        <template v-else>
                                            <vue-feather type="zap" class="me-1" size="14"></vue-feather>
                                            {{ __('Luncurkan Kampanye') }}
                                        </template>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
  </PortalLayout>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.font-inter { font-family: 'Plus Jakarta Sans', sans-serif; }

.welcome-banner {
    background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%);
    min-height: 80px;
    display: flex;
    align-items: center;
}

.banner-shape-1 { position: absolute; top: -40px; right: -40px; width: 150px; height: 150px; background: rgba(255, 255, 255, 0.1); border-radius: 50%; filter: blur(30px); }
.banner-shape-2 { position: absolute; bottom: -20px; left: 20%; width: 80px; height: 80px; background: rgba(255, 255, 255, 0.05); border-radius: 50%; filter: blur(15px); }

/* Steps */
.step-label { display: flex; align-items: center; }
.step-num-premium { 
    width: 24px; 
    height: 24px; 
    color: white; 
    border-radius: 50%; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    font-size: 11px; 
    font-weight: 800; 
    margin-right: 12px; 
}
.bg-gradient-indigo { background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); }
.bg-gradient-emerald { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
.bg-gradient-blue { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); }
.bg-gradient-purple { background: linear-gradient(135deg, #a855f7 0%, #8b5cf6 100%); }
.bg-gradient-rose { background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%); }

.shadow-glow { box-shadow: 0 0 15px rgba(79, 70, 229, 0.4); }
.shadow-glow-emerald { box-shadow: 0 0 15px rgba(16, 185, 129, 0.4); }
.shadow-glow-blue { box-shadow: 0 0 15px rgba(59, 130, 246, 0.4); }
.shadow-glow-purple { box-shadow: 0 0 15px rgba(168, 85, 247, 0.4); }
.shadow-glow-rose { box-shadow: 0 0 15px rgba(244, 63, 94, 0.4); }

/* Cards */
.device-card { 
    border: 1px solid #e2e8f0; 
    background: #ffffff; 
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
}
.device-avatar-container {
    width: 32px;
    height: 32px;
}

.device-avatar-initial {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
    color: white;
    font-size: 14px;
}

.device-avatar-img {
    width: 100%;
    height: 100%;
}

.status-indicator {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    border: 2px solid white;
}

.status-indicator.online { background: #10b981; }
.status-indicator.offline { background: #ef4444; }

.device-card {
    border-color: #f1f5f9;
    background: #ffffff;
    transition: all 0.2s;
}

.device-card:hover {
    border-color: #3b82f6;
    background: #f8fafc;
}

.device-card.active {
    border-color: #3b82f6;
    background: #eff6ff;
    box-shadow: 0 0 0 1px #3b82f6;
}
.check-circle { width: 14px; height: 14px; background: #4f46e5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; }
.check-dot { width: 12px; height: 12px; background: #4f46e5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; }

/* Tabs */
.template-card-row {
    border: 1px solid #f1f5f9;
    background: #ffffff;
    box-shadow: 0 1px 2px rgba(0,0,0,0.02);
}

.template-card-row:hover {
    border-color: #3b82f6;
    background: #f8fafc;
}

.template-card-row.active {
    border-color: #3b82f6;
    background: #eff6ff;
    box-shadow: 0 0 0 1px #3b82f6;
}

.check-dot-v2 {
    width: 16px;
    height: 16px;
    background: #3b82f6;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

/* WhatsApp Mockup Styling */
.whatsapp-mockup {
    width: 280px;
    height: 480px;
    background: #e5ddd5;
    border-radius: 24px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border: 6px solid #1f2937;
}

.wa-header {
    background: #075e54;
    color: white;
}

.wa-avatar {
    width: 24px;
    height: 24px;
    background: #ddd;
    border-radius: 50%;
}

.wa-bubble {
    max-width: 90%;
    font-size: 11px;
}

.wa-bubble::before {
    content: "";
    position: absolute;
    top: 0;
    left: -8px;
    width: 0;
    height: 0;
    border-style: solid;
    border-width: 0 10px 10px 0;
    border-color: transparent white transparent transparent;
}

.wa-input-fake {
    height: 24px;
    background: #f1f5f9;
    border-radius: 20px;
}

.line-height-1 { line-height: 1; }
.white-space-pre-line { white-space: pre-line; }

.template-index {
    background: #f1f5f9;
    color: #64748b;
    font-size: 8px;
    font-weight: 800;
    width: 16px;
    height: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 4px;
    border: 1px solid #e2e8f0;
}

.template-card-row.active .template-index {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

.btn-primary-launch {
    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
    border: none;
    color: white;
    font-size: 11px;
    font-weight: 700;
    padding: 10px;
    border-radius: 10px;
    transition: all 0.2s;
    box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3);
}

.btn-primary-launch:hover {
    background: #2563eb;
    transform: translateY(-1px);
    box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4);
}

.btn-primary-launch:disabled {
    background: #cbd5e1;
    color: #94a3b8;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
    opacity: 0.6;
    filter: grayscale(0.5);
}

.btn-primary-launch:active {
    transform: translateY(0);
}

.card-premium-glass { background: var(--card-bg); backdrop-filter: blur(10px); border: 1px solid rgba(59, 130, 246, 0.1); }
.card-premium-glass-emerald { background: var(--card-bg); backdrop-filter: blur(10px); border: 1px solid rgba(16, 185, 129, 0.1); }
.card-premium-glass-indigo { background: var(--card-bg); backdrop-filter: blur(10px); border: 1px solid rgba(79, 70, 229, 0.1); }
.card-premium-glass-purple { background: var(--card-bg); backdrop-filter: blur(10px); border: 1px solid rgba(139, 92, 246, 0.1); }

.shadow-premium { box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.05); }

.glass-shape-1 { position: absolute; top: -5%; right: -5%; width: 300px; height: 300px; background: radial-gradient(circle, rgba(59, 130, 246, 0.05) 0%, rgba(255,255,255,0) 70%); border-radius: 50%; z-index: 0; }
.glass-shape-2 { position: absolute; bottom: 10%; left: -5%; width: 250px; height: 250px; background: radial-gradient(circle, rgba(139, 92, 246, 0.05) 0%, rgba(255,255,255,0) 70%); border-radius: 50%; z-index: 0; }
.glass-shape-3 { position: absolute; top: 30%; left: 50%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(16, 185, 129, 0.03) 0%, rgba(255,255,255,0) 70%); border-radius: 50%; z-index: 0; }

.z-index-1 { position: relative; z-index: 1; }

.hover-translate-y:hover {
    transform: translateY(-5px);
}

.btn-xs {
    padding: 4px 10px;
    font-size: 9px;
    font-weight: 700;
}

.media-upload-area {
    border: 1px dashed #cbd5e1 !important;
}

.tab-btn-premium {
    flex: 1;
    border: none;
    background: transparent;
    padding: 6px;
    font-size: 10px;
    font-weight: 700;
    border-radius: 20px;
    transition: all 0.2s;
    color: var(--text-muted);
}

.tab-btn-premium.active {
    background: #3b82f6;
    color: white !important;
    box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
}

.bg-light-soft {
    background-color: var(--bg-main) !important;
}

.device-card, .template-card-row {
    background-color: var(--card-bg) !important;
    border-color: var(--border-color) !important;
    color: var(--text-main) !important;
}

.device-card.active, .template-card-row.active {
    border-color: #3b82f6 !important;
    background-color: rgba(59, 130, 246, 0.05) !important;
    box-shadow: 0 0 15px rgba(59, 130, 246, 0.2) !important;
}
</style>
