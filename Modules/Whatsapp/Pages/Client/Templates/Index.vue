<template>
    <PortalLayout>
        <div class="container-fluid">
            <!-- HERO HEADER -->
            <div class="rounded-4 mb-4 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
                 style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                         <i class="fas fa-file-invoice" style="color:#c7d2fe;font-size:1.15rem;"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-white">{{ __('Template Meta') }}</h4>
                        <div class="x-small text-white-50 mt-0.5">WhatsApp Official &bull; {{ __('Manajemen Template') }}</div>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap align-items-center">
                    <Link v-if="has_official_device" :href="route('client.portal.templates.create')" class="btn btn-sm fw-semibold d-flex align-items-center gap-2 bg-white text-primary rounded-pill px-3 py-2">
                        <i class="fa fa-plus"></i> {{ __('Buat Template Baru') }}
                    </Link>
                    <button v-if="has_official_device" class="btn btn-sm fw-semibold d-flex align-items-center gap-2"
                            style="background:#6366f1;color:#fff;border:none;border-radius:50px;box-shadow:0 4px 14px rgba(99,102,241,0.4);padding:8px 16px;"
                            @click="syncTemplates" :disabled="syncing">
                        <i class="fas fa-sync-alt" :class="{ 'fa-spin': syncing }"></i>
                        <span class="d-none d-md-inline">{{ syncing ? __('Mensinkronkan...') : __('Sinkronisasi dari Meta') }}</span>
                    </button>
                </div>
            </div>

            <div v-if="!has_official_device" class="alert alert-warning border-0 shadow-sm rounded-4 d-flex align-items-center p-4">
                <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                <div>
                    <h5 class="fw-bold mb-1">{{ __('Device Official Meta Belum Terhubung') }}</h5>
                    <p class="mb-0 small">{{ __('Anda harus menghubungkan nomor WhatsApp Official Meta terlebih dahulu untuk menggunakan fitur ini.') }}</p>
                </div>
            </div>

            <div v-else class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0 p-md-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light d-none d-md-table-header-group">
                                <tr>
                                    <th width="50">{{ __('No') }}</th>
                                    <th>{{ __('Nama Template') }}</th>
                                    <th>{{ __('Kategori') }}</th>
                                    <th>{{ __('Bahasa') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(template, index) in templates" :key="template.id" class="d-flex flex-column d-md-table-row border-bottom p-3 p-md-0">
                                    <td class="text-muted d-none d-md-table-cell">{{ index + 1 }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ template.name }}</div>
                                        <small class="text-muted">ID: {{ template.meta_template_id }}</small>
                                    </td>
                                    <td class="pt-2 pt-md-0">
                                        <span class="badge bg-soft-info text-info border border-info border-opacity-10 px-2.5 py-1.5 rounded-pill small fw-semibold">
                                            {{ template.category }}
                                        </span>
                                    </td>
                                    <td class="pt-2 pt-md-0"><span class="text-uppercase fw-medium text-secondary">{{ template.language }}</span></td>
                                    <td class="pt-2 pt-md-0">
                                        <span v-if="template.status === 'APPROVED'" class="badge bg-success rounded-pill px-3 py-1.5 fw-semibold">Approved</span>
                                        <span v-else-if="template.status === 'PENDING'" class="badge bg-warning rounded-pill px-3 py-1.5 fw-semibold text-dark">Pending</span>
                                        <span v-else class="badge bg-danger rounded-pill px-3 py-1.5 fw-semibold">{{ template.status }}</span>
                                    </td>
                                    <td class="pt-3 pt-md-0">
                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3 w-100 w-md-auto" @click="viewDetails(template)">
                                            <i class="fa fa-eye me-1"></i> {{ __('Preview') }}
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="templates.length === 0">
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <div class="mb-3">
                                            <i class="fas fa-layer-group fa-3x opacity-25"></i>
                                        </div>
                                        <p>{{ __('Belum ada template Meta.') }}</p>
                                        <Link :href="route('client.portal.templates.create')" class="btn btn-primary rounded-pill px-4">
                                            <i class="fas fa-plus me-2"></i>{{ __('Buat Template Sekarang') }}
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Preview Modal -->
            <Teleport to="body">
                <div v-if="showModal" class="modal fade show" tabindex="-1" style="display: block; background-color: rgba(0,0,0,0.6);" aria-modal="true" role="dialog" @click.self="showModal = false">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                            <div class="modal-header border-0 bg-primary text-white py-3">
                                <h5 class="modal-title fw-bold">{{ __('Preview') }}: {{ selectedTemplate?.name }}</h5>
                                <button type="button" class="btn-close btn-close-white" @click="showModal = false"></button>
                            </div>
                            <div class="modal-body p-3 p-md-4 bg-light">
                                <div class="whatsapp-card mx-auto shadow-sm" style="max-width: 350px; border-radius: 15px; overflow: hidden; background: white;">
                                    <!-- Header Image placeholder if any -->
                                    <div v-if="hasHeader(selectedTemplate)" class="wa-header p-3 bg-secondary bg-opacity-10 text-center border-bottom border-light">
                                        <i class="fa fa-image fa-2x text-muted opacity-50"></i>
                                        <div class="small mt-1 text-muted">{{ __('Media Header') }}</div>
                                    </div>
                                    
                                    <div class="p-3">
                                        <p v-for="comp in getComponents(selectedTemplate)" :key="comp.type" 
                                           :class="{'wa-body': comp.type === 'BODY', 'wa-footer text-muted small mt-2': comp.type === 'FOOTER'}"
                                           style="white-space: pre-wrap; margin-bottom: 0;">
                                            <span v-if="comp.type === 'BODY' || comp.type === 'FOOTER'">{{ comp.text }}</span>
                                        </p>
                                    </div>

                                    <!-- Buttons -->
                                    <div v-if="hasButtons(selectedTemplate)" class="wa-buttons border-top mt-1">
                                        <div v-for="btn in getButtons(selectedTemplate)" :key="btn.text" 
                                             class="p-2 text-center border-bottom text-primary fw-medium cursor-pointer hover-bg-light">
                                            <i v-if="btn.type === 'URL'" class="fa fa-external-link-alt small me-2"></i>
                                            <i v-if="btn.type === 'PHONE_NUMBER'" class="fa fa-phone small me-2"></i>
                                            {{ btn.text }}
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-4 card border-0 bg-white p-3 rounded-3 shadow-sm">
                                    <h6 class="fw-bold border-bottom pb-2 mb-3">{{ __('Detail Teknis') }}</h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">{{ __('Bahasa') }}</small>
                                            <span class="fw-medium text-uppercase text-dark">{{ selectedTemplate?.language }}</span>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted d-block">{{ __('Kategori') }}</small>
                                            <span class="fw-medium text-dark">{{ selectedTemplate?.category }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-0 bg-white p-3">
                                <button type="button" class="btn btn-light rounded-pill px-4" @click="showModal = false">{{ __('Tutup') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </Teleport>
        </div>
    </PortalLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';
import PortalLayout from '@/Layouts/PortalLayout.vue';
import Swal from 'sweetalert2';

const props = defineProps({
    templates: Array,
    has_official_device: Boolean
});

const page = usePage();
const __ = (key) => {
    const translations = page.props.translations || {};
    return translations[key] || key;
};

const syncing = ref(false);
const showModal = ref(false);
const selectedTemplate = ref(null);

function syncTemplates() {
    syncing.value = true;
    router.post(route('client.portal.templates.sync'), {}, {
        onSuccess: () => {
            syncing.value = false;
            Swal.fire({
                title: __('Berhasil!'),
                text: __('Template resmi Meta telah diperbarui.'),
                icon: 'success',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        },
        onError: () => {
             syncing.value = false;
        }
    });
}

function viewDetails(template) {
    selectedTemplate.value = template;
    showModal.value = true;
}

// Helpers
function getComponents(template) {
    return typeof template?.components === 'string' ? JSON.parse(template.components) : (template?.components || []);
}

function hasHeader(template) {
    return getComponents(template).some(c => c.type === 'HEADER');
}

function hasButtons(template) {
    return getComponents(template).some(c => c.type === 'BUTTONS');
}

function getButtons(template) {
    const comp = getComponents(template).find(c => c.type === 'BUTTONS');
    return comp?.buttons || [];
}
</script>

<style scoped>
.wa-body {
    font-size: 14.5px;
    color: #333;
    line-height: 1.5;
}
.wa-footer {
    font-size: 12px;
}
.hover-bg-light:hover {
    background: #f8f9fa;
}
.bg-soft-info {
    background-color: rgba(13, 202, 240, 0.1);
}
.cursor-pointer {
    cursor: pointer;
}
</style>
