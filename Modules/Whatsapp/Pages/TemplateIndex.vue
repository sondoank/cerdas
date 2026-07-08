<template>
    <MainLayout>
        <div class="page-wrapper">
            <div class="content container-fluid">
                <CrmTabs current="templates" />
                <!-- HERO HEADER -->
                <div class="rounded-4 mb-4 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
                     style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                             <i class="fas fa-file-alt" style="color:#c7d2fe;font-size:1.15rem;"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold text-white">{{ __('Template Pesan') }}</h4>
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap align-items-center">
                        <button
                            class="btn btn-sm fw-semibold d-flex align-items-center justify-content-center gap-2 px-3 px-md-4 py-2"
                            style="background:#6366f1;color:#fff;border:none;border-radius:10px;box-shadow:0 4px 14px rgba(99,102,241,0.4);"
                            @click="openModal()"
                            :title="__('Tambah Template')"
                        >
                            <i class="fa fa-plus"></i> <span class="d-none d-md-inline">{{ __('Tambah Template') }}</span>
                        </button>
                    </div>
                </div>

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>{{ __('No') }}</th>
                                        <th>{{ __('Nama Template') }}</th>
                                        <th>{{ __('Isi Pesan') }}</th>
                                        <th>{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(template, index) in templates" :key="template.id">
                                        <td>{{ index + 1 }}</td>
                                        <td>{{ template.name }}</td>
                                        <td>
                                            <div style="white-space: pre-wrap; max-height: 100px; overflow-y: auto;">
                                                {{ template.content }}
                                            </div>
                                        </td>
                                        <td>
                                            <button class="btn btn-warning btn-sm me-2" @click="openModal(template)">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-sm" @click="deleteTemplate(template.id)">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="templates.length === 0">
                                        <td colspan="4" class="text-center">{{ __('Belum ada template.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Guide Section -->
            <div class="row mt-4 mb-5 mx-2">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-4">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center" style="cursor: pointer;" @click="showGuide = !showGuide">
                            <h4 class="card-title text-primary fw-bold mb-0">
                                <i class="fas fa-book-open me-2"></i>{{ __('Panduan Template Pesan') }}
                            </h4>
                            <i class="fas" :class="showGuide ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                        </div>
                        <div v-show="showGuide" class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">
                                {{ __('Gunakan fitur ini untuk mengelola perpustakaan pesan Anda. Pesan yang disimpan di sini dapat digunakan kembali di berbagai modul CRM lainnya.') }}
                            </p>

                            <div class="row g-4">
                                <!-- 1. Efisiensi & Kecepatan -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-info">
                                            <i class="fas fa-bolt fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Efisiensi & Kecepatan') }}</h6>
                                            <p class="small text-secondary mb-0">
                                                {{ __('Simpan pesan promosi, sapaan, atau instruksi umum. Anda tidak perlu mengetik ulang atau copy-paste dari aplikasi lain.') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Variabel Dinamis -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-primary">
                                            <i class="fas fa-code fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Variabel Dinamis') }}</h6>
                                            <p class="small text-secondary mb-0">
                                                {{ __('Gunakan tag seperti') }} <b>[name]</b>, <b>[kota]</b> {{ __('untuk personalisasi otomatis. Sistem akan menggantinya dengan data pelanggan saat dikirim.') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Integrasi Modul -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-success">
                                            <i class="fas fa-sync fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Integrasi Modul') }}</h6>
                                            <p class="small text-secondary mb-0">
                                                {{ __('Template yang Anda simpan akan muncul secara otomatis di form') }} <b>Blast</b>, <b>{{ __('Pesan Terjadwal') }}</b>, {{ __('dan') }} <b>{{ __('Pesan Berkala') }}</b>.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-primary mt-4 mb-0 border-0 bg-soft-primary rounded-3">
                                <div class="d-flex">
                                    <i class="fas fa-lightbulb mt-1 me-3"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1 small text-primary-emphasis">{{ __('Tips Penggunaan') }}</h6>
                                        <p class="small mb-0 text-primary-emphasis">
                                            {{ __('Berikan nama yang deskriptif pada setiap template (misalnya: "Promo Akhir Bulan") agar Anda lebih mudah menemukannya saat memilih di modul pengiriman.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <Teleport to="body">
            <div v-if="isOpen" class="modal fade show" tabindex="-1" style="display: block; background-color: rgba(0,0,0,0.6); z-index: 1060;" aria-modal="true" role="dialog">
                <div class="modal-dialog modal-dialog-centered" style="max-width:550px">
                    <div class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden">
                        <!-- Header -->
                        <div class="modal-header border-0 px-4 pt-4 pb-3" style="background:linear-gradient(135deg,#1e1b4b 0%,#16213e 100%)">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                     style="width:42px;height:42px;background:rgba(99,102,241,0.15);flex-shrink:0;">
                                    <i class="fa fa-file-alt" style="color:#818cf8;font-size:1.15rem;"></i>
                                </div>
                                <div>
                                    <h5 class="modal-title mb-0 text-white fw-bold">{{ isEdit ? __('Edit Template') : __('Tambah Template') }}</h5>
                                    <small class="text-secondary">{{ __('Kelola template pesan Anda untuk digunakan kembali') }}</small>
                                </div>
                            </div>
                            <button type="button" class="btn-close btn-close-white" @click="closeModal"></button>
                        </div>

                        <!-- Form -->
                        <form @submit.prevent="submitForm">
                            <!-- Body -->
                            <div class="modal-body px-4 pt-3 pb-4" style="background:#f8fafc">
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-semibold text-dark small">{{ __('Nama Template') }} <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control shadow-sm" id="name" v-model="form.name" required :placeholder="__('Contoh: Sapaan Pelanggan Baru')" style="border-radius:10px;height:42px;font-size:0.9rem;border:1px solid #cbd5e1;">
                                </div>
                                <div class="mb-3">
                                    <label for="content" class="form-label fw-semibold text-dark small mb-1">{{ __('Isi Pesan') }} <span class="text-danger">*</span></label>
                                    <div class="mb-2 d-flex flex-wrap gap-1">
                                        <button v-for="variable in availableVariables" :key="variable.key" 
                                            type="button" class="btn btn-outline-primary btn-xs py-1 px-2 d-flex align-items-center gap-1"
                                            style="font-size: 0.72rem; border-radius: 6px; border: 1px solid rgba(99,102,241,0.3); background: rgba(99,102,241,0.05); color: #6366f1; font-weight: 600;"
                                            @click="insertVariable(variable.key)">
                                            <i class="fas fa-plus" style="font-size:0.6rem;"></i> {{ __(variable.label) }}
                                        </button>
                                    </div>
                                    <textarea class="form-control shadow-sm" id="content" v-model="form.content" rows="6" required :placeholder="__('Tulis pesan template anda disini...')" style="border-radius:12px;font-size:0.9rem;border:1px solid #cbd5e1;"></textarea>
                                    <div class="mt-2 d-flex align-items-center gap-1.5 text-muted" style="font-size:0.75rem;">
                                        <i class="fas fa-info-circle text-info"></i>
                                        <span>{{ __('Tips: Gunakan variabel dinamis di atas agar pesan terasa lebih personal.') }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer -->
                            <div class="modal-footer border-0 px-4 py-3 d-flex justify-content-end gap-2" style="background:#f1f5f9;">
                                <button type="button" class="btn btn-secondary px-4" style="border-radius:10px;font-size:0.9rem;" @click="closeModal">{{ __('Batal') }}</button>
                                <button type="submit" class="btn btn-primary px-4 shadow-sm" style="border-radius:10px;font-size:0.9rem;background:#6366f1;border:none;" :disabled="form.processing">
                                    <i class="fa fa-save me-1"></i> {{ __('Simpan') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </Teleport>
    </MainLayout>
</template>

<script setup>
import { ref, onMounted, nextTick } from 'vue';
import { useForm, router, usePage } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import CrmTabs from '@/Components/CrmTabs.vue';
import Swal from 'sweetalert2';

const __ = (key) => {
    const translations = usePage().props.translations || {};
    return translations[key] || key;
};

const props = defineProps({
    templates: Array
});

const isEdit = ref(false);
const isOpen = ref(false);
const showGuide = ref(false);
const form = useForm({
    name: '',
    content: ''
});
let templateId = null;

const availableVariables = [
    { key: '[name]', label: 'Nama' },
    { key: '[phone]', label: 'Nomor' },
    { key: '[kota]', label: 'Kota' },
    { key: '[provinsi]', label: 'Provinsi' },
    { key: '[kecamatan]', label: 'Kecamatan' },
    { key: '[salam]', label: 'Salam Waktu' },
];

function insertVariable(variable) {
    const textarea = document.getElementById('content');
    if (!textarea) return;

    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const text = form.content;
    const before = text.substring(0, start);
    const after = text.substring(end, text.length);

    form.content = before + variable + after;
    
    nextTick(() => {
        textarea.focus();
        textarea.setSelectionRange(start + variable.length, start + variable.length);
    });
}

function openModal(template = null) {
    if (template) {
        isEdit.value = true;
        templateId = template.id;
        form.name = template.name;
        form.content = template.content;
    } else {
        isEdit.value = false;
        templateId = null;
        form.reset();
    }
    isOpen.value = true;
}

function closeModal() {
    isOpen.value = false;
}

function submitForm() {
    if (isEdit.value) {
        form.put(route('templates.update', templateId), {
            onSuccess: () => {
                closeModal();
                Swal.fire(__('Berhasil'), __('Template berhasil diperbarui'), 'success');
            }
        });
    } else {
        form.post(route('templates.store'), {
            onSuccess: () => {
                closeModal();
                Swal.fire(__('Berhasil'), __('Template berhasil dibuat'), 'success');
                form.reset();
            }
        });
    }
}

function deleteTemplate(id) {
    Swal.fire({
        title: __('Apakah anda yakin?'),
        text: __('Data yang dihapus tidak dapat dikembalikan!'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: __('Ya, hapus!')
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('templates.destroy', id), {
                onSuccess: () => {
                    Swal.fire(__('Terhapus!'), __('Template berhasil dihapus.'), 'success');
                }
            });
        }
    });
}
</script>
