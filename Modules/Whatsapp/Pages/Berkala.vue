<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div class="page-wrapper">
        <div class="content container-fluid">
            <CrmTabs current="berkala" />
            
            <!-- HERO HEADER -->
            <div class="rounded-4 mb-4 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
                 style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                         <i class="fas fa-sync-alt" style="color:#c7d2fe;font-size:1.15rem;"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-white">{{ __('Pesan Berkala') }}</h4>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap align-items-center">
                    <button
                        type="button"
                        class="btn btn-sm fw-semibold d-flex align-items-center justify-content-center gap-2 px-3 px-md-4 py-2"
                        style="background:#6366f1;color:#fff;border:none;border-radius:10px;box-shadow:0 4px 14px rgba(99,102,241,0.4);"
                        @click="openCreateModal"
                        :title="__('Buat Baru')"
                    >
                        <i class="fa fa-plus"></i> <span class="d-none d-md-inline">{{ __('Buat Baru') }}</span>
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card-table border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4 bg-white">
                            <div class="table-responsive">
                                <a-input 
                                    v-model:value="searchTerm" 
                                    :placeholder="__('Cari pesan berkala...')"
                                    class="mb-3 col-md-3 search-input" 
                                    style="height: 40px; border-radius: 8px;"
                                />
                                <a-table class="stripped table-hover" :columns="columns" :data-source="filteredData"
                                    :row-key="'proses_id'" :pagination="{
                                        current: currentPage,
                                        pageSize: pageSize,
                                        total: berkala.length,
                                        showSizeChanger: true,
                                        showQuickJumper: true
                                    }" @change="handleTableChange">
                                    <template #bodyCell="{ column, record, index }">
                                        <template class="" v-if="column.key === 'no'">
                                            <div class="text-center">{{ index + 1 }}</div>
                                        </template>

                                        <template v-if="column.key === 'next_send'">
                                            <div class="text-center">
                                                <span v-if="record.next_send" class="badge bg-soft-info text-info" style="font-size:0.75rem;">
                                                    <i class="fa fa-clock me-1"></i>
                                                    {{ formatDateTime(record.next_send) }}
                                                </span>
                                                <span v-else class="badge bg-soft-success text-success" style="font-size:0.75rem;">
                                                    <i class="fa fa-check-circle me-1"></i>
                                                    {{ __('Selesai') }}
                                                </span>
                                            </div>
                                        </template>

                                        <template v-if="column.key === 'sending_mode'">
                                            <div class="text-center">
                                                <span v-if="record.sending_mode === 'mobile'" class="badge bg-soft-success text-success" style="font-size:0.75rem;">
                                                    <i class="fas fa-mobile-alt me-1"></i>
                                                    {{ __('Mobile Agent') }}
                                                </span>
                                                <span v-else class="badge bg-soft-primary text-primary" style="font-size:0.75rem;">
                                                    <i class="fas fa-cloud me-1"></i>
                                                    {{ __('Server Cloud') }}
                                                </span>
                                            </div>
                                        </template>

                                        <template v-if="column.key === 'action'">
                                            <div class="d-flex justify-content-center align-items-center gap-1">
                                                <button 
                                                    class="btn btn-warning btn-sm d-flex align-items-center gap-1"
                                                    style="border-radius: 8px;"
                                                    @click="openEditModal(record)"
                                                >
                                                    <i class="fa fa-edit"></i> {{ __('Edit') }}
                                                </button>
                                                <button 
                                                    class="btn btn-danger btn-sm d-flex align-items-center gap-1"
                                                    style="border-radius: 8px;"
                                                    @click="deleteSchedule(record.proses_id)"
                                                >
                                                    <i class="fa fa-trash"></i> {{ __('Hapus') }}
                                                 </button>
                                            </div>
                                        </template>
                                    </template>
                                </a-table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panduan Penggunaan Section -->
            <div class="row mt-4 mb-5">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-4">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center" style="cursor: pointer;" @click="showGuide = !showGuide">
                            <h4 class="card-title text-primary fw-bold mb-0">
                                <i class="fas fa-sync-alt me-2"></i>{{ __('Mengenal Pesan Berkala (Continous)') }}
                            </h4>
                            <button class="btn btn-sm btn-outline-secondary border-0 text-muted p-1">
                                <i class="fas" :class="showGuide ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                            </button>
                        </div>
                        <div v-show="showGuide" class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">{{ __('Pesan Berkala adalah fitur kampanye progresif. Kamu bisa membuat urutan pesan yang akan dikirim secara otomatis dalam rentang waktu tertentu kepada kategori kontak yang kamu pilih.') }}</p>
                            
                            <div class="row g-4">
                                <!-- 1. Kampanye Progresif -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-primary">
                                            <i class="fas fa-layer-group fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Pesan Beruntun') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Atur pesan 1 dikirim hari ini, pesan 2 dikirim 3 hari kemudian, dan seterusnya secara otomatis tanpa kamu perlu repot mengirim manual.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Target Kategori -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3 text-warning">
                                            <i class="fas fa-user-tag fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Target Spesifik') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Tentukan kategori kontak mana yang akan menerima rangkaian pesan ini. Sangat efektif untuk edukasi pelanggan baru (Onboarding).') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Efisiensi Waktu -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3 text-success">
                                            <i class="fas fa-clock fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Sekali Set, Jalan Terus') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Cukup buat rangkaian pesannya sekali, dan sistem akan mengirimkannya kepada setiap kontak baru yang masuk ke kategori tersebut secara konsisten.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
 
                            <div class="alert alert-info mt-4 mb-0 border-0 bg-info-subtle text-info-emphasis rounded-3">
                                <i class="fas fa-lightbulb me-2"></i><strong>{{ __('Tips Kampanye:') }}</strong> {{ __('Gunakan fitur ini untuk Follow Up penawaran yang belum closing agar peluang terjadinya penjualan semakin tinggi!') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- POPUP MODAL CREATE/EDIT -->
    <Teleport to="body">
        <div v-if="isFormModalOpen" class="modal fade show" tabindex="-1" style="display: block; background-color: rgba(0,0,0,0.6); z-index: 1060; overflow-y: auto;" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 850px; margin: 30px auto;">
                <div class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden">
                    <!-- Header -->
                    <div class="modal-header border-0 px-4 pt-4 pb-3" style="background:linear-gradient(135deg,#1e1b4b 0%,#16213e 100%)">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:42px;height:42px;background:rgba(99,102,241,0.15);flex-shrink:0;">
                                <i class="fa fa-sync-alt" style="color:#818cf8;font-size:1.15rem;"></i>
                            </div>
                            <div>
                                <h5 class="modal-title mb-0 text-white fw-bold">{{ isEdit ? __('Edit Rangkaian Pesan Berkala') : __('Buat Rangkaian Pesan Berkala') }}</h5>
                                <small class="text-secondary">{{ __('Kirim rangkaian pesan progresif terjadwal secara berkala') }}</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close btn-close-white" @click="closeFormModal"></button>
                    </div>

                    <!-- Loading overlay when fetching series details -->
                    <div v-if="isFetchingDetails" class="text-center py-5" style="background: #f8fafc;">
                        <div class="spinner-border text-primary mb-3" role="status"></div>
                        <p class="text-muted small">{{ __('Memuat detail kampanye...') }}</p>
                    </div>

                    <form v-else @submit.prevent="submitForm">
                        <!-- Body -->
                        <div class="modal-body px-4 py-4" style="background:#f8fafc; max-height: 70vh; overflow-y: auto;">
                            <!-- Campaign Configuration -->
                            <div class="row g-3 mb-4 p-3 rounded-3 bg-white border border-light shadow-sm">
                                <div class="col-12 border-bottom pb-2 mb-1">
                                    <h6 class="fw-bold text-primary mb-0 d-flex align-items-center gap-2">
                                        <i class="fas fa-cog"></i> {{ __('1. Pengaturan Kampanye') }}
                                    </h6>
                                </div>
                                
                                <!-- Device -->
                                <div class="col-md-4">
                                    <label for="device" class="form-label fw-semibold small">{{ __('Device') }} <span class="text-danger">*</span></label>
                                    <select v-model="form.device" class="form-select shadow-sm" id="device" required style="border-radius:8px;">
                                        <option value="" disabled selected>{{ __('Pilih Device') }}</option>
                                        <option v-for="device in props.devices" :key="device.id" :value="device.id">
                                            {{ device.phone }} - {{ device.name }} ({{ device.status }})
                                        </option>
                                    </select>
                                </div>

                                <!-- Category -->
                                <div class="col-md-4">
                                    <label for="category" class="form-label fw-semibold small">{{ __('Kategori Penerima') }} <span class="text-danger">*</span></label>
                                    <select v-model="form.category" class="form-select shadow-sm" id="category" required style="border-radius:8px;">
                                        <option selected disabled value="">{{ __('Pilih Kategori') }}</option>
                                        <option value="all_category">{{ __('Semua Kategori') }}</option>
                                        <option v-for="item in props.category" :value="item.category" :key="item.category">
                                            {{ item.category }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Agama -->
                                <div class="col-md-4">
                                    <label for="agama" class="form-label fw-semibold small">{{ __('Agama') }}</label>
                                    <select v-model="form.agama" id="agama" class="form-select shadow-sm" style="border-radius:8px;">
                                        <option value="" selected>{{ __('Semua') }}</option>
                                        <option v-for="item in props.agama" :value="item.agama" :key="item.agama">
                                            {{ item.agama }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Jenis Kelamin -->
                                <div class="col-md-4">
                                    <label for="jenis_kelamin" class="form-label fw-semibold small">{{ __('Jenis Kelamin') }}</label>
                                    <select v-model="form.jenis_kelamin" id="jenis_kelamin" class="form-select shadow-sm" style="border-radius:8px;">
                                        <option value="" selected>{{ __('Semua') }}</option>
                                        <option v-for="item in props.jenisKelamin" :value="item.jenis_kelamin" :key="item.jenis_kelamin">
                                            {{ item.jenis_kelamin }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Pekerjaan -->
                                <div class="col-md-4">
                                    <label for="pekerjaan" class="form-label fw-semibold small">{{ __('Pekerjaan') }}</label>
                                    <select v-model="form.pekerjaan" id="pekerjaan" class="form-select shadow-sm" style="border-radius:8px;">
                                        <option value="" selected>{{ __('Semua') }}</option>
                                        <option v-for="item in props.formPekerjaan" :value="item.pekerjaan" :key="item.pekerjaan">
                                            {{ item.pekerjaan }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Provinsi -->
                                <div class="col-md-4">
                                    <label for="provinsi" class="form-label fw-semibold small">{{ __('Provinsi') }}</label>
                                    <select v-model="form.provinsi" class="form-select shadow-sm" style="border-radius:8px;">
                                        <option value="" selected>{{ __('Semua') }}</option>
                                        <option v-for="item in props.provinsi" :value="item.id" :key="item.id">
                                            {{ item.name }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Kabupaten -->
                                <div class="col-md-4">
                                    <label for="kabupaten" class="form-label fw-semibold small">{{ __('Kabupaten') }}</label>
                                    <select v-model="form.kabupaten" class="form-select shadow-sm" style="border-radius:8px;">
                                        <option value="" selected>{{ __('Semua') }}</option>
                                        <option v-for="item in filteredKabupaten" :value="item.id" :key="item.id">
                                            {{ item.full_name }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Kecamatan -->
                                <div class="col-md-4">
                                    <label for="kecamatan" class="form-label fw-semibold small">{{ __('Kecamatan') }}</label>
                                    <select v-model="form.kecamatan" class="form-select shadow-sm" style="border-radius:8px;">
                                        <option value="" selected>{{ __('Semua') }}</option>
                                        <option v-for="item in filteredKecamatan" :value="item.id" :key="item.id">
                                            {{ item.name }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <!-- Stepper Message Sequence -->
                            <div class="col-12 mb-2">
                                <h6 class="fw-bold text-primary mb-3 d-flex align-items-center justify-content-between">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="fas fa-layer-group"></i> {{ __('2. Rangkaian Urutan Pesan') }}
                                    </span>
                                    <!-- Dynamic Action Buttons -->
                                    <div class="d-flex gap-1">
                                        <button @click="tambahForm" type="button" class="btn btn-xs btn-primary d-flex align-items-center gap-1 fw-bold" style="border-radius:6px;padding:4px 10px;">
                                            <i class="fa fa-plus"></i> {{ __('Tambah Pesan') }}
                                        </button>
                                        <button @click="hapusForm" type="button" class="btn btn-xs btn-outline-danger d-flex align-items-center gap-1 fw-bold" style="border-radius:6px;padding:4px 10px;">
                                            <i class="fa fa-trash"></i> {{ __('Hapus Terakhir') }}
                                        </button>
                                    </div>
                                </h6>
                            </div>

                            <!-- Rangkaian Cards -->
                            <div class="d-flex flex-column gap-3">
                                <div
                                    v-for="(formItem, index) in dynamicForms"
                                    :key="index"
                                    class="p-3 border rounded-3 bg-white shadow-sm border-light position-relative"
                                >
                                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                        <h6 class="mb-0 fw-bold text-secondary d-flex align-items-center gap-2">
                                            <span class="rounded-circle bg-soft-primary text-primary d-flex align-items-center justify-content-center" style="width:24px;height:24px;font-size:0.75rem;">
                                                {{ index + 1 }}
                                            </span>
                                            {{ __('Pesan Ke') }}.{{ index + 1 }}
                                        </h6>
                                    </div>

                                    <div class="row g-3">
                                        <!-- Hari delay -->
                                        <div class="col-md-6">
                                            <label :for="'hari-' + index" class="form-label fw-semibold small">
                                                {{ __('Dikirim pada hari ke') }} 
                                                <span class="text-primary fw-bold">({{ formItem.formattedDate }})</span>
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                                <input
                                                    type="number"
                                                    v-model="formItem.hari"
                                                    class="form-control border-end-0"
                                                    :id="'hari-' + index"
                                                    @input="updateDate(index)"
                                                    required
                                                    min="0"
                                                />
                                                <span class="input-group-text bg-white text-secondary small border-start-0">{{ __('Hari Delay') }}</span>
                                            </div>
                                        </div>

                                        <!-- Jam -->
                                        <div class="col-md-6">
                                            <label :for="'jam-' + index" class="form-label fw-semibold small">{{ __('Jam Pengiriman') }} <span class="text-danger">*</span></label>
                                            <input
                                                type="time"
                                                v-model="formItem.jam"
                                                class="form-control shadow-sm"
                                                :id="'jam-' + index"
                                                required
                                                style="border-radius:8px;"
                                            />
                                        </div>

                                        <!-- Image Preview & File Upload -->
                                        <div class="col-md-12">
                                            <div class="row align-items-center">
                                                <div class="col-md-4" v-if="formItem.imageUrl">
                                                    <div class="p-2 border rounded-3 bg-white text-center shadow-sm">
                                                        <img :src="formItem.imageUrl" alt="Preview" style="max-height: 80px; max-width: 100%; border-radius: 6px; object-fit: contain;" />
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <label :for="'image-' + index" class="form-label fw-semibold small">{{ __('Gambar (Opsional)') }}</label>
                                                    <input
                                                        type="file"
                                                        class="form-control shadow-sm"
                                                        :id="'image-' + index"
                                                        accept="image/*"
                                                        @change="handleImageUpload($event, index)"
                                                        style="border-radius:8px;"
                                                    />
                                                    <small class="text-muted small" style="font-size:0.72rem;">{{ __('Maksimal 2MB. Gambar akan otomatis dikompres.') }}</small>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Message content -->
                                        <div class="col-md-12">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <label :for="'message-' + index" class="form-label fw-semibold small mb-0">{{ __('Isi Pesan') }} <span class="text-danger">*</span></label>
                                                <div class="d-flex gap-1.5 align-items-center">
                                                    <div class="dropdown">
                                                        <button class="btn btn-xs btn-outline-primary dropdown-toggle fw-semibold" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size:0.75rem;border-radius:6px;padding:3px 8px;">
                                                            + {{ __('Variabel') }}
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li><a class="dropdown-item" href="javascript:void(0)" @click="addVariable('[name]', index)">{{ __('Nama') }}</a></li>
                                                            <li><a class="dropdown-item" href="javascript:void(0)" @click="addVariable('[phone]', index)">{{ __('Nomor') }}</a></li>
                                                            <li><a class="dropdown-item" href="javascript:void(0)" @click="addVariable('[kota]', index)">{{ __('Kota') }}</a></li>
                                                            <li><a class="dropdown-item" href="javascript:void(0)" @click="addVariable('[provinsi]', index)">{{ __('Provinsi') }}</a></li>
                                                            <li><a class="dropdown-item" href="javascript:void(0)" @click="addVariable('[kecamatan]', index)">{{ __('Kecamatan') }}</a></li>
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li><a class="dropdown-item" href="javascript:void(0)" @click="addVariable('[salam]', index)">{{ __('Salam Waktu') }}</a></li>
                                                        </ul>
                                                    </div>
                                                    <TemplateSelector @selected="(content) => onTemplateSelected(content, index)" />
                                                </div>
                                            </div>
                                            <textarea
                                                class="form-control shadow-sm"
                                                v-model="formItem.message"
                                                required
                                                rows="5"
                                                :id="'message-' + index"
                                                :placeholder="__('Tulis pesan template anda disini...')"
                                                style="border-radius:12px;border:1px solid #cbd5e1;font-size:0.9rem;"
                                            ></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="modal-footer border-0 px-4 py-3 d-flex justify-content-end gap-2" style="background:#f1f5f9;">
                            <button type="button" class="btn btn-secondary px-4" style="border-radius:10px;font-size:0.9rem;" @click="closeFormModal">{{ __('Batal') }}</button>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm" style="border-radius:10px;font-size:0.9rem;background:#6366f1;border:none;" :disabled="form.processing">
                                <i class="fa fa-save me-1"></i> {{ __('Simpan') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { ref, onMounted, watch, computed, nextTick } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import axios from 'axios';
import CrmTabs from "@/Components/CrmTabs.vue";
import TemplateSelector from "./Components/TemplateSelector.vue";
import Swal from 'sweetalert2';

const __ = (key) => {
    const translations = usePage().props.translations || {};
    return translations[key] || key;
};

const isLoading = ref(false);
const showGuide = ref(false);

onMounted(() => {
    Inertia.on('start', () => {
        isLoading.value = true;
    });
    Inertia.on('finish', () => {
        isLoading.value = false;
    });
});

const props = defineProps({
    berkala: Object,
    category: {
        type: Array,
        default: () => [],
    },
    devices: {
        type: Array,
        default: () => [],
    },
    jenisKelamin: {
        type: Array,
        default: () => [],
    },
    agama: {
        type: Array,
        default: () => [],
    },
    formPekerjaan: {
        type: Array,
        default: () => [],
    },
    provinsi: {
        type: Array,
        default: () => [],
    },
    kabupaten: {
        type: Array,
        default: () => [],
    },
    kecamatan: {
        type: Array,
        default: () => [],
    },
});

const berkala = ref(props.berkala);
const searchTerm = ref('');
const currentPage = ref(1);
const pageSize = ref(10);

const columns = computed(() => [
    {
        title: __('No'),
        key: 'no',
        width: '5%',
    },
    {
        title: __('Tujuan'),
        dataIndex: 'category',
        key: 'category',
        width: '20%',
        className: 'text-center',
    },
    {
        title: __('Jalur Pengiriman'),
        dataIndex: 'sending_mode',
        key: 'sending_mode',
        width: '15%',
        className: 'text-center',
    },
    {
        title: __('Total Pesan'),
        dataIndex: 'total',
        key: 'total',
        width: '20%',
        className: 'text-center',
    },
    {
        title: __('Jadwal Berikutnya'),
        dataIndex: 'next_send',
        key: 'next_send',
        width: '25%',
        className: 'text-center',
    },
    {
        title: __('Action'),
        key: 'action',
        width: '25%',
    },
]);

watch(
    () => props.berkala,
    (newBerkala) => {
        berkala.value = [...newBerkala];
    }
);

const filteredData = computed(() => {
    if (!searchTerm.value) {
        return berkala.value;
    }
    const lowerSearchTerm = searchTerm.value.toLowerCase();
    return berkala.value.filter((item) =>
        Object.values(item).some(
            (value) => String(value).toLowerCase().includes(lowerSearchTerm)
        )
    );
});

const handleTableChange = (pagination) => {
    currentPage.value = pagination.current;
    pageSize.value = pagination.pageSize;
};

const deleteSchedule = (id) => {
    Swal.fire({
        title: __('Apakah Anda Yakin?'),
        text: __('Anda akan menghapus data ini'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: __('Ya, Hapus'),
        cancelButtonText: __('Batal'),
    }).then((result) => {
        if (result.value) {
            axios.get(`/crm/continous/delete?id=${id}`)
                .then((response) => {
                    if (response.status === 200) {
                        Swal.fire({
                            title: __('Berhasil!'),
                            text: __('Pesan berhasil dihapus'),
                            icon: 'success',
                            confirmButtonText: 'OK',
                        });
                        berkala.value = berkala.value.filter(berkala => berkala.proses_id !== id);
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: __('Terjadi kesalahan'),
                            icon: 'error',
                            confirmButtonText: 'OK',
                        });
                    }
                });
        }
    });
};

const formatDateTime = (dateTimeString) => {
    if (!dateTimeString) return '-';
    try {
        const date = new Date(dateTimeString);
        const locale = typeof document !== 'undefined' && document.documentElement.lang === 'en' ? 'en-US' : 'id-ID';
        return date.toLocaleString(locale, {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    } catch (e) {
        return dateTimeString;
    }
};

// ================= FORM MODAL LOGIC =================
const isEdit = ref(false);
const isFormModalOpen = ref(false);
const isFetchingDetails = ref(false);

const form = useForm({
    category: "",
    device: "",
    agama: "",
    jenis_kelamin: "",
    pekerjaan: "",
    provinsi: "",
    kabupaten: "",
    kecamatan: "",
});

const filteredKabupaten = computed(() => {
    return (props.kabupaten || []).filter((item) => item.province_id === form.provinsi);
});

const filteredKecamatan = computed(() => {
    return (props.kecamatan || []).filter((item) => item.regency_id === form.kabupaten);
});

// Reset kabupaten & kecamatan jika provinsi berubah
watch(
    () => form.provinsi,
    () => {
        form.kabupaten = "";
        form.kecamatan = "";
    }
);

// Reset kecamatan jika kabupaten berubah
watch(
    () => form.kabupaten,
    () => {
        form.kecamatan = "";
    }
);

const originalDate = new Date();
const dynamicForms = ref([]);

function resetDynamicForms() {
    dynamicForms.value = [
        {
            id: "",
            hari: 0,
            jam: "",
            message: "",
            image: null,
            imageUrl: "",
            formattedDate: originalDate.toLocaleDateString('id-ID', {
                weekday: "short",
                day: "2-digit",
                month: "short",
                year: "numeric",
            }),
        },
    ];
}

function openCreateModal() {
    isEdit.value = false;
    form.reset();
    resetDynamicForms();
    isFormModalOpen.value = true;
}

function openEditModal(record) {
    isEdit.value = true;
    form.reset();
    isFormModalOpen.value = true;
    isFetchingDetails.value = true;

    axios.get(`/crm/continous/edit?id=${record.proses_id}`)
        .then((response) => {
            const list = response.data;
            if (list.length > 0) {
                const first = list[0];
                form.category = first.category || "";
                form.device = first.device_id || "";
                form.agama = first.agama || "";
                form.jenis_kelamin = first.jenis_kelamin || "";
                form.pekerjaan = first.pekerjaan || "";
                form.provinsi = first.provinsi || "";
                
                nextTick(() => {
                    form.kabupaten = first.kabupaten || "";
                    nextTick(() => {
                        form.kecamatan = first.kecamatan || "";
                    });
                });

                dynamicForms.value = list.map(item => {
                    const itemDate = new Date(originalDate);
                    itemDate.setDate(itemDate.getDate() + parseInt(item.hari || 0));
                    return {
                        id: item.id,
                        hari: item.hari,
                        jam: item.jam ? item.jam.substring(0, 5) : "",
                        message: item.message || "",
                        image: null,
                        imageUrl: item.file || "",
                        formattedDate: itemDate.toLocaleDateString('id-ID', {
                            weekday: "short",
                            day: "2-digit",
                            month: "short",
                            year: "numeric",
                        }),
                    };
                });
            }
        })
        .catch(() => {
            Swal.fire("Error", __("Gagal memuat detail pesan berkala."), "error");
            isFormModalOpen.value = false;
        })
        .finally(() => {
            isFetchingDetails.value = false;
        });
}

function closeFormModal() {
    isFormModalOpen.value = false;
}

function tambahForm() {
    const newForm = {
        id: "",
        hari: 0,
        jam: "",
        message: "",
        image: null,
        imageUrl: "",
        formattedDate: originalDate.toLocaleDateString('id-ID', {
            weekday: "short",
            day: "2-digit",
            month: "short",
            year: "numeric",
        }),
    };
    dynamicForms.value.push(newForm);
}

function hapusForm() {
    if (dynamicForms.value.length > 1) {
        dynamicForms.value.pop();
    } else {
        Swal.fire({
            title: __("Peringatan!"),
            text: __("Minimal harus ada satu formulir."),
            icon: "warning",
            confirmButtonText: "OK",
        });
    }
}

function updateDate(index) {
    const formItem = dynamicForms.value[index];
    const updatedDate = new Date(originalDate);
    updatedDate.setDate(
        originalDate.getDate() + parseInt(formItem.hari || 0, 10)
    );
    formItem.formattedDate = updatedDate.toLocaleDateString('id-ID', {
        weekday: "short",
        day: "2-digit",
        month: "short",
        year: "numeric",
    });
}

function handleImageUpload(event, index) {
    const file = event.target.files[0];
    if (file) {
        if (!file.type.match("image.*")) {
            Swal.fire("Error", __("File harus berupa gambar."), "error");
            event.target.value = "";
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            compressImage(file, (compressedFile) => {
                dynamicForms.value[index].image = compressedFile;
                dynamicForms.value[index].imageUrl = URL.createObjectURL(compressedFile);
            });
        } else {
            dynamicForms.value[index].image = file;
            dynamicForms.value[index].imageUrl = URL.createObjectURL(file);
        }
    }
}

function compressImage(file, callback) {
    const reader = new FileReader();
    reader.readAsDataURL(file);
    reader.onload = (event) => {
        const img = new Image();
        img.src = event.target.result;
        img.onload = () => {
            const canvas = document.createElement("canvas");
            const ctx = canvas.getContext("2d");
            const maxWidth = 1920;
            const maxHeight = 1080;
            let width = img.width;
            let height = img.height;

            if (width > height) {
                if (width > maxWidth) {
                    height *= maxWidth / width;
                    width = maxWidth;
                }
            } else {
                if (height > maxHeight) {
                    width *= maxHeight / height;
                    height = maxHeight;
                }
            }

            canvas.width = width;
            canvas.height = height;
            ctx.drawImage(img, 0, 0, width, height);
            canvas.toBlob(
                (blob) => {
                    const compressedFile = new File([blob], file.name, {
                        type: file.type,
                        lastModified: Date.now(),
                    });
                    callback(compressedFile);
                },
                file.type,
                0.8
            );
        };
    };
}

function addVariable(text, index) {
    const textarea = document.getElementById(`message-${index}`);
    if (!textarea) return;

    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const currentMessage = dynamicForms.value[index].message;
    const before = currentMessage.substring(0, start);
    const after = currentMessage.substring(end, currentMessage.length);

    dynamicForms.value[index].message = before + text + after;
    
    nextTick(() => {
        textarea.focus();
        textarea.setSelectionRange(start + text.length, start + text.length);
    });
}

function onTemplateSelected(content, index) {
    addVariable(content, index);
}

function submitForm() {
    const formData = new FormData();
    formData.append("category", form.category);
    formData.append("device", form.device);
    formData.append("agama", form.agama);
    formData.append("jenis_kelamin", form.jenis_kelamin);
    formData.append("pekerjaan", form.pekerjaan);
    formData.append("provinsi", form.provinsi);
    formData.append("kabupaten", form.kabupaten);
    formData.append("kecamatan", form.kecamatan);

    dynamicForms.value.forEach((item, index) => {
        formData.append(`dynamicForms[${index}][hari]`, item.hari);
        formData.append(`dynamicForms[${index}][jam]`, item.jam);
        formData.append(`dynamicForms[${index}][message]`, item.message);
        formData.append(`dynamicForms[${index}][formattedDate]`, item.formattedDate);
        if (item.id) {
            formData.append(`dynamicForms[${index}][id]`, item.id);
        }
        if (item.image) {
            formData.append(`dynamicForms[${index}][image]`, item.image);
        }
    });

    axios.post("/crm/continous/store", formData, {
        headers: {
            "Content-Type": "multipart/form-data",
        },
    })
    .then((response) => {
        if (response.data.status === 200) {
            isFormModalOpen.value = false;
            Swal.fire({
                title: __("Berhasil!"),
                text: __("Data berhasil disimpan."),
                icon: "success",
                confirmButtonText: "OK",
            }).then(() => {
                // Trigger page refresh via Inertia
                Inertia.visit('/crm/continous');
            });
        } else {
            Swal.fire("Error!", __("Terjadi kesalahan saat menyimpan data."), "error");
        }
    })
    .catch((error) => {
        Swal.fire("Error!", error.response?.data?.message || __("Terjadi kesalahan saat menyimpan data."), "error");
    });
}
</script>

<style scoped>
th.ant-table-cell {
  text-align: center !important;
}
.search-input:focus {
  border-color: #6366f1 !important;
  box-shadow: 0 0 0 2px rgba(99,102,241,0.2) !important;
}
.bg-soft-primary {
    background-color: rgba(99,102,241,0.1) !important;
}
.spinner-border {
    width: 2.5rem;
    height: 2.5rem;
}
</style>