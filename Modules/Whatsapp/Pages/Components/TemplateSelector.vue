<template>
    <div>
        <button type="button" class="btn btn-sm fw-semibold d-flex align-items-center gap-2"
                style="background:rgba(99,102,241,0.15);color:#818cf8;border:1px solid rgba(99,102,241,0.3);border-radius:10px;padding:6px 12px;transition:all 0.3s;"
                @click="openModal">
            <i class="fa fa-list-alt"></i> {{ __('Pilih Template') }}
        </button>

        <!-- Use Teleport to move modal to body end to avoid z-index issues -->
        <Teleport to="body">
            <div v-if="isOpen" class="modal fade show" tabindex="-1" style="display: block; background-color: rgba(0,0,0,0.6); z-index: 1060;" aria-modal="true" role="dialog">
                <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width:650px">
                    <div class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden">
                        <!-- Header -->
                        <div class="modal-header border-0 px-4 pt-4 pb-3" style="background:linear-gradient(135deg,#1e1b4b 0%,#16213e 100%)">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                     style="width:42px;height:42px;background:rgba(99,102,241,0.15);flex-shrink:0;">
                                    <i class="fa fa-list-alt" style="color:#818cf8;font-size:1.15rem;"></i>
                                </div>
                                <div>
                                    <h5 class="modal-title mb-0 text-white fw-bold">{{ __('Pilih Template Pesan') }}</h5>
                                    <small class="text-secondary">{{ __('Klik salah satu template untuk dimasukkan ke pesan') }}</small>
                                </div>
                            </div>
                            <button type="button" class="btn-close btn-close-white" @click="closeModal"></button>
                        </div>

                        <!-- Body -->
                        <div class="modal-body px-4 pt-3 pb-4" style="background:#f8fafc">
                            <div class="mb-3">
                                <div class="input-group shadow-sm" style="border-radius:10px; overflow:hidden;">
                                    <span class="input-group-text bg-white border-0"><i class="fa fa-search text-muted"></i></span>
                                    <input type="text" class="form-control border-0 ps-1" v-model="search" :placeholder="__('Cari template berdasarkan nama atau isi...')" style="font-size:0.9rem;height:42px;">
                                </div>
                            </div>

                            <div class="list-group gap-2" style="max-height: 380px; overflow-y: auto; padding-right: 2px;">
                                <button
                                    v-for="template in filteredTemplates"
                                    :key="template.id"
                                    type="button"
                                    class="list-group-item list-group-item-action border rounded-3 p-3 bg-white template-item-card"
                                    @click="selectTemplate(template)"
                                >
                                    <div class="d-flex w-100 justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                                            <i class="fas fa-file-signature text-primary" style="font-size:0.85rem;"></i>
                                            {{ template.name }}
                                        </h6>
                                        <span class="badge bg-soft-secondary text-secondary" style="font-size:0.7rem;">
                                            <i class="fa fa-calendar-alt me-1"></i> {{ formatDate(template.created_at) }}
                                        </span>
                                    </div>
                                    <p class="mb-0 text-muted small text-truncate" style="max-width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ template.content }}
                                    </p>
                                </button>

                                <div v-if="filteredTemplates.length === 0" class="text-center py-5 text-muted bg-white rounded-3 border">
                                    <div class="mb-3 text-secondary">
                                        <i class="fas fa-file-excel fa-3x opacity-50"></i>
                                    </div>
                                    <span v-if="isLoading" class="fw-semibold">{{ __('Memuat...') }}</span>
                                    <span v-else class="small d-block">
                                        {{ __('Tidak ada template ditemukan.') }}
                                        <a :href="route('templates.index')" target="_blank" class="text-primary fw-bold ms-1 d-inline-flex align-items-center gap-1">
                                            {{ __('Buat template baru') }} <i class="fas fa-external-link-alt" style="font-size:0.75rem;"></i>
                                        </a>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="modal-footer border-0 px-4 py-3 d-flex justify-content-end gap-2" style="background:#f1f5f9;">
                            <button type="button" class="btn btn-secondary px-4" style="border-radius:10px;font-size:0.9rem;" @click="closeModal">{{ __('Batal') }}</button>
                        </div>
                    </div>
                </div>
            </div>
        </Teleport>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

const emit = defineEmits(['selected']);

const isOpen = ref(false);
const templates = ref([]);
const search = ref('');
const isLoading = ref(false);

const __ = (key) => {
    return window.__ ? window.__(key) : key;
};

function openModal() {
    isOpen.value = true;
    if (templates.value.length === 0) {
        fetchTemplates();
    }
}

function closeModal() {
    isOpen.value = false;
}

function fetchTemplates() {
    isLoading.value = true;
    axios.get(route('templates.list'))
        .then(response => {
            templates.value = response.data;
        })
        .finally(() => {
            isLoading.value = false;
        });
}

function selectTemplate(template) {
    emit('selected', template.content);
    closeModal();
}

const filteredTemplates = computed(() => {
    if (!search.value) return templates.value;
    return templates.value.filter(t => 
        t.name.toLowerCase().includes(search.value.toLowerCase()) || 
        t.content.toLowerCase().includes(search.value.toLowerCase())
    );
});

function formatDate(dateString) {
    if (!dateString) return '';
    return new Date(dateString).toLocaleDateString('id-ID');
}
</script>

<style scoped>
.modal {
    z-index: 9999;
}
.template-item-card {
    transition: all 0.25s ease;
    border-color: #e2e8f0 !important;
}
.template-item-card:hover {
    background: #f1f5f9 !important;
    border-color: #6366f1 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(99,102,241,0.08);
}
.bg-soft-secondary {
    background-color: #f1f5f9;
}
</style>
