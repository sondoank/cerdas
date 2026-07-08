<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="content-page-header d-flex justify-content-between">
                    <div>
                        <h5>{{ labels.title }}</h5>
                    </div>
                    <!-- Tombol Add -->
                    <div>
                        <button
                            class="btn btn-success btn-sm me-3"
                            @click="openExportModal"
                        >
                            <i class="fa fa-download"></i> {{ __('Export') }}
                        </button>
                        <Link
                            href="/crm/contact/create"
                            class="btn btn-primary me-3 btn-sm"
                        >
                            <i class="fa fa-plus"></i>{{ labels.addNew }}
                        </Link>
                        <button
                            class="btn btn-danger btn-sm"
                            @click="openModalDelete"
                        >
                            <i class="fa fa-trash"></i> {{ __('Hapus') }}
                        </button>
                    </div>
                </div>
            </div>
            <!-- End of Card Row -->
            <!-- Table -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card-table">
                        <div class="card-body">
                            <!-- <div v-if="$page.props.flash.success" class="alert alert-success">
                                {{ $page.props.flash.success }}                           </div>
                            <div v-if="$page.props.flash.error" class="alert alert-danger">
                                {{ $page.props.flash.error }}
                            </div> -->
                            {{ __('Data yang diimpor tidak langsung muncul, karena proses berjalan di latar belakang.') }}
                            <div class="mb-3">
                                <label
                                    ><strong
                                        >{{ __('Pilih Kolom yang Ditampilkan:') }}</strong
                                    ></label
                                >
                                <div class="d-flex flex-wrap">
                                    <label
                                        v-for="col in columns"
                                        :key="col.key"
                                        class="me-3"
                                    >
                                        <input
                                            type="checkbox"
                                            v-model="visibleColumns"
                                            :value="col.key"
                                        />
                                        {{ col.title }}
                                    </label>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <a-input
                                    v-model:value="searchTerm"
                                    :placeholder="__('Search...')"
                                    class="mb-3 col-md-2 end-0"
                                />
                                <a-table
                                    class="stripped table-hover"
                                    :columns="displayedColumns"
                                    :data-source="filteredData"
                                    :row-key="'id'"
                                    :pagination="{
                                        current: currentPage,
                                        pageSize: pageSize,
                                        total: filteredData.length,
                                        showSizeChanger: true,
                                        showQuickJumper: true,
                                    }"
                                    @change="handleTableChange"
                                >
                                    <template
                                        #bodyCell="{ column, record, index }"
                                    >
                                        <template
                                            class=""
                                            v-if="column.key === 'no'"
                                        >
                                            <div class="text-center">
                                                {{
                                                    (currentPage - 1) *
                                                        pageSize +
                                                     index +
                                                    1
                                                }}
                                            </div>
                                        </template>
                                        <template
                                            v-if="column.key === 'action'"
                                        >
                                            <div
                                                class="d-flex justify-content-center align-items-center"
                                            >
                                                <Link
                                                    :href="`/crm/contact/edit?id=${record.id}`"
                                                    class="btn btn-warning btn-sm me-2"
                                                >
                                                    <i
                                                        class="fa fa-edit me-1"
                                                    ></i
                                                    >{{ __('Edit') }}
                                                </Link>
                                                <button
                                                    class="btn text-white btn-danger btn-sm me-2"
                                                    @click="
                                                        deleteContact(record.id)
                                                    "
                                                >
                                                    <i
                                                        class="fa fa-trash me-1"
                                                    ></i
                                                    >{{ __('Hapus') }}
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
            <!-- /Table -->

            <!-- Panduan Penggunaan Section -->
            <div class="row mt-4 mb-5">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-3">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center" style="cursor: pointer;" @click="showGuide = !showGuide">
                            <h4 class="card-title text-primary fw-bold mb-0">
                                <i class="fas fa-address-book me-2"></i>{{ labels.introTitle }}
                            </h4>
                            <button class="btn btn-sm btn-outline-secondary border-0 text-muted p-1">
                                <i class="fas" :class="showGuide ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                            </button>
                        </div>
                        <div v-show="showGuide" class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">{{ labels.introDesc }}</p>
                            
                            <div class="row g-4">
                                <!-- 1. Kategori Kontak -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-primary">
                                            <i class="fas fa-tags fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Gunakan') }} {{ labels.categoryLabel }}</h6>
                                            <p class="small text-secondary mb-0">{{ labels.categoryTips }}</p>
                                        </div>
                                    </div>
                                </div>
 
                                 <!-- 2. Sinkronasi Latar Belakang -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3 text-info">
                                            <i class="fas fa-sync fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Upload Tanpa Menunggu') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Jika Anda mengimpor ribuan data, sistem akan memprosesnya di latar belakang. Anda tetap bisa melakukan aktivitas lain sambil menunggu.') }}</p>
                                        </div>
                                    </div>
                                </div>
 
                                 <!-- 3. Keamanan Data -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3 text-success">
                                            <i class="fas fa-file-export fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Ekspor Data Kapan Saja') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Gunakan tombol') }} <strong>Export</strong> {{ __('untuk mengunduh semua database') }} {{ labels.objectName.toLowerCase() }} {{ __('Anda ke file Excel sebagai cadangan atau kebutuhan lainnya.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
 
                             <div class="alert alert-primary mt-4 mb-0 border-0 bg-soft-primary text-primary rounded-3">
                                <i class="fas fa-info-circle me-2"></i><strong>{{ __('Tips Pencarian:') }}</strong> {{ __('Gunakan kolom pencarian di atas tabel untuk menemukan nama atau nomor') }} {{ labels.objectName.toLowerCase() }} {{ __('tertentu secara kilat tanpa perlu scroll berlama-lama.') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div v-if="modalDelete" class="modal" tabindex="-1" style="display: block">
        <div class="modal-dialog" style="margin-top: 10%">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('Hapus Kontak') }}</h5>
                    <button
                        type="button"
                        class="btn-close"
                        @click="closeDeleteModal"
                    ></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="processDelete(form)">
                        <div class="form-group mb-3">
                            <label for="type">{{ __('Pilih Kategori') }}</label>
                            <select
                                class="form-select"
                                v-model="form.category"
                                id="category"
                            >
                                <option selected disabled value="">
                                    {{ __('Pilih Kategori') }}
                                </option>
                                <option
                                    v-for="item in category"
                                    :value="item.category"
                                    :key="item.category"
                                >
                                    {{ item.category }}
                                </option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <button type="submit" class="btn btn-primary">
                                {{ __('Hapus') }}
                            </button>
                            &nbsp;
                            <button
                                type="button"
                                class="btn btn-secondary ml-3"
                                @click="closeDeleteModal"
                            >
                                {{ __('Batal') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== MODAL EXPORT ===== -->
    <div v-if="modalExport" class="modal" tabindex="-1" style="display:block; background:rgba(0,0,0,0.55);">
        <div class="modal-dialog modal-dialog-centered" style="max-width:480px">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden">
                <!-- Header -->
                <div class="modal-header border-0 px-4 pt-4 pb-2" style="background:linear-gradient(135deg,#1a1a2e 0%,#16213e 100%)">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:42px;height:42px;background:rgba(34,197,94,0.15);">
                            <i class="fa fa-file-export" style="color:#22c55e"></i>
                        </div>
                        <div>
                            <h5 class="modal-title mb-0 text-white fw-bold">{{ __('Export Kontak') }}</h5>
                            <small class="text-secondary">{{ __('Pilih kategori yang ingin diekspor') }}</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" @click="closeExportModal"></button>
                </div>

                <!-- Body -->
                <div class="modal-body px-4 pt-3 pb-4" style="background:#f8fafc">
                    <form @submit.prevent="processExport">

                        <!-- Pilih Kategori -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark mb-2">
                                <i class="fa fa-tags me-1 text-primary"></i> {{ __('Pilih Kategori') }}
                            </label>

                            <!-- Semua Kategori -->
                            <div class="form-check mb-2 p-3 rounded-3 border"
                                 :class="exportForm.allCategories ? 'border-success bg-success bg-opacity-10' : 'bg-white'"
                                 style="cursor:pointer" @click="toggleAllCategories">
                                <input class="form-check-input" type="checkbox"
                                       v-model="exportForm.allCategories"
                                       id="cat-all" @change="onAllCategoriesChange">
                                <label class="form-check-label fw-semibold" for="cat-all" style="cursor:pointer">
                                    <i class="fa fa-globe me-1"></i> {{ __('Semua Kategori') }}
                                </label>
                            </div>

                            <!-- List Kategori -->
                            <div class="ps-1" style="max-height:180px;overflow-y:auto">
                                <div
                                    v-for="item in category"
                                    :key="item.category"
                                    class="form-check mb-1 p-2 rounded-2 border"
                                    :class="exportForm.categories.includes(item.category) ? 'border-primary bg-primary bg-opacity-10' : 'bg-white'"
                                    style="cursor:pointer"
                                    @click.stop="toggleCategory(item.category)"
                                >
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        :value="item.category"
                                        v-model="exportForm.categories"
                                        :id="'cat-' + item.category"
                                        :disabled="exportForm.allCategories"
                                        @click.stop
                                    >
                                    <label
                                        class="form-check-label"
                                        :for="'cat-' + item.category"
                                        style="cursor:pointer"
                                    >
                                        <span class="badge bg-secondary me-1" style="font-size:0.7rem">Kategori</span>
                                        {{ item.category || __('(Tanpa Kategori)') }}
                                    </label>
                                </div>
                                <div v-if="!category || category.length === 0" class="text-muted small text-center py-2">
                                    {{ __('Belum ada kategori') }}
                                </div>
                            </div>

                            <div v-if="exportError.categories" class="text-danger small mt-1">
                                <i class="fa fa-exclamation-circle"></i> {{ exportError.categories }}
                            </div>
                        </div>

                        <!-- Divider -->
                        <hr class="my-3">

                        <!-- Input Password -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark mb-2">
                                <i class="fa fa-lock me-1 text-warning"></i> {{ __('Konfirmasi Password') }}
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fa fa-key text-warning"></i></span>
                                <input
                                    :type="showExportPassword ? 'text' : 'password'"
                                    class="form-control border-start-0"
                                    v-model="exportForm.password"
                                    :placeholder="__('Masukkan password akun Anda')"
                                    autocomplete="current-password"
                                >
                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    @click="showExportPassword = !showExportPassword"
                                >
                                    <i :class="showExportPassword ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                                </button>
                            </div>
                            <div v-if="exportError.password" class="text-danger small mt-1">
                                <i class="fa fa-exclamation-circle"></i> {{ exportError.password }}
                            </div>
                        </div>

                        <!-- Footer Buttons -->
                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-outline-secondary" @click="closeExportModal">
                                {{ __('Batal') }}
                            </button>
                            <button
                                type="submit"
                                class="btn btn-success d-flex align-items-center gap-2"
                                :disabled="exportLoading"
                            >
                                <span v-if="exportLoading" class="spinner-border spinner-border-sm"></span>
                                <i v-else class="fa fa-download"></i>
                                {{ exportLoading ? __('Memproses...') : __('Download Excel') }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Backdrop kalau ada modal Export terbuka -->
    <div v-if="modalExport || modalDelete" class="modal-backdrop fade show" style="z-index:-1"></div>

</template>
<script setup>
import { ref, onMounted, computed, watch } from "vue";
import { Inertia } from "@inertiajs/inertia";
import { Link, useForm, usePage } from "@inertiajs/vue3";
import { Button } from "bootstrap";
import Swal from "sweetalert2";
import axios from "axios";

const __ = (key) => {
    const translations = usePage().props.translations || {};
    return translations[key] || key;
};

const isLoading = ref(false);
const showGuide = ref(false);
const modalDelete = ref(false);

// ===== Export Modal State =====
const modalExport = ref(false);
const showExportPassword = ref(false);
const exportLoading = ref(false);
const exportError = ref({ categories: '', password: '' });
const exportForm = ref({
    allCategories: true,
    categories: [],
    password: '',
});

const openExportModal = () => {
    exportForm.value = { allCategories: true, categories: [], password: '' };
    exportError.value = { categories: '', password: '' };
    showExportPassword.value = false;
    modalExport.value = true;
};

const closeExportModal = () => {
    modalExport.value = false;
};

const onAllCategoriesChange = () => {
    if (exportForm.value.allCategories) {
        exportForm.value.categories = [];
    }
};

const toggleAllCategories = (e) => {
    // Hindari double-toggle saat klik langsung pada input
    if (e.target.tagName === 'INPUT') return;
    exportForm.value.allCategories = !exportForm.value.allCategories;
    onAllCategoriesChange();
};

const toggleCategory = (cat) => {
    if (exportForm.value.allCategories) return;
    const idx = exportForm.value.categories.indexOf(cat);
    if (idx > -1) {
        exportForm.value.categories.splice(idx, 1);
    } else {
        exportForm.value.categories.push(cat);
    }
};

const processExport = async () => {
    exportError.value = { categories: '', password: '' };

    // Validasi
    if (!exportForm.value.allCategories && exportForm.value.categories.length === 0) {
        exportError.value.categories = __('Pilih minimal satu kategori atau centang "Semua Kategori"');
        return;
    }
    if (!exportForm.value.password) {
        exportError.value.password = __('Password tidak boleh kosong');
        return;
    }

    exportLoading.value = true;
    try {
        const response = await axios.post('/crm/contact/export', {
            all_categories: exportForm.value.allCategories,
            categories: exportForm.value.categories,
            password: exportForm.value.password,
        }, { responseType: 'blob' });

        // Trigger download
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', 'contacts.xlsx');
        document.body.appendChild(link);
        link.click();
        link.remove();
        window.URL.revokeObjectURL(url);

        closeExportModal();
        Swal.fire({
            icon: 'success',
            title: __('Berhasil!'),
            text: __('Data kontak berhasil diunduh'),
            confirmButtonText: 'OK',
        });
    } catch (err) {
        exportLoading.value = false;
        if (err.response && err.response.status === 401) {
            // Password salah — baca blob sebagai text
            const text = await err.response.data.text();
            let msg = __('Password salah');
            try { msg = JSON.parse(text).message || msg; } catch {}
            exportError.value.password = msg;
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: __('Terjadi kesalahan saat export'),
                confirmButtonText: 'OK',
            });
        }
        return;
    }
    exportLoading.value = false;
};

const openModalDelete = () => {
    modalDelete.value = true;
};

const closeDeleteModal = () => {
    modalDelete.value = false;
};

onMounted(() => {
    Inertia.on("start", () => {
        isLoading.value = true;
    });
    Inertia.on("finish", () => {
        isLoading.value = false;
    });
});

const props = defineProps({
    contacts: {
        type: Object,
        default: {},
    },
    category: {
        type: Array,
        default: [],
    },
});

const contacts = ref(props.contacts);

const searchTerm = ref("");
const currentPage = ref(1);
const pageSize = ref(10);

const systemMode = ref(localStorage.getItem('attendance_system_mode') || 'corporate');

const labels = computed(() => {
    const mode = systemMode.value || 'corporate';
    if (mode === 'school') {
        return {
            title: __('Daftar Siswa / Akademik'),
            addNew: __('Siswa Baru'),
            objectName: __('Siswa'),
            categoryLabel: __('Kelas'),
            introTitle: __('Mengenal Manajemen Siswa'),
            introDesc: __('Simpan semua nomor siswa dan wali murid Anda secara terorganisir di sini. Kontak ini nantinya bisa digunakan untuk fitur Blast atau Pesan Terjadwal dengan sangat mudah.'),
            categoryTips: __('Kelompokkan siswa Anda berdasarkan kelas (misal: "Kelas X-A", "Kelas XI-B"). Ini akan memudahkan Anda saat ingin mengirim pengumuman khusus.')
        };
    } else if (mode === 'healthcare') {
        return {
            title: __('Daftar Pasien / Rekam Medis'),
            addNew: __('Pasien Baru'),
            objectName: __('Pasien'),
            categoryLabel: __('Poli / Jenis Keluhan'),
            introTitle: __('Mengenal Manajemen Pasien'),
            introDesc: __('Simpan semua nomor pasien Anda secara terorganisir di sini. Kontak ini nantinya bisa digunakan untuk fitur Blast atau Pesan Terjadwal dengan sangat mudah.'),
            categoryTips: __('Kelompokkan pasien Anda berdasarkan tipe keluhan atau poli (misal: "Poli Gigi", "Poli Anak"). Ini akan memudahkan Anda saat mengirim info praktek dokter.')
        };
    } else if (mode === 'community') {
        return {
            title: __('Daftar Anggota / Jemaah'),
            addNew: __('Anggota Baru'),
            objectName: __('Anggota'),
            categoryLabel: __('Grup / Komisi'),
            introTitle: __('Mengenal Manajemen Anggota'),
            introDesc: __('Simpan semua nomor anggota secara terorganisir di sini. Kontak ini nantinya bisa digunakan untuk fitur Blast atau Pesan Terjadwal dengan sangat mudah.'),
            categoryTips: __('Kelompokkan anggota Anda berdasarkan divisi atau grup (misal: "Pengurus", "Relawan"). Ini akan memudahkan Anda saat mengoordinasikan kegiatan sosial.')
        };
    } else if (mode === 'hospitality') {
        return {
            title: __('Daftar Tamu / Penyewa Kamar'),
            addNew: __('Tamu Baru'),
            objectName: __('Tamu / Penyewa'),
            categoryLabel: __('No Kamar / Blok'),
            introTitle: __('Mengenal Manajemen Tamu'),
            introDesc: __('Simpan semua nomor tamu atau penyewa kamar secara terorganisir di sini. Kontak ini nantinya bisa digunakan untuk fitur Blast atau Pesan Terjadwal dengan sangat mudah.'),
            categoryTips: __('Kelompokkan tamu Anda berdasarkan nomor kamar atau status (misal: "Kamar 102", "Lunas"). Ini akan memudahkan Anda saat mengirimkan tagihan bulanan.')
        };
    } else if (mode === 'automotive') {
        return {
            title: __('Daftar Pelanggan Bengkel'),
            addNew: __('Pelanggan Baru'),
            objectName: __('Pelanggan'),
            categoryLabel: __('Tipe Kendaraan / Plat'),
            introTitle: __('Mengenal Manajemen Pelanggan Servis'),
            introDesc: __('Simpan semua nomor pemilik kendaraan secara terorganisir di sini. Kontak ini nantinya bisa digunakan untuk fitur Blast atau Pesan Terjadwal dengan sangat mudah.'),
            categoryTips: __('Kelompokkan pelanggan Anda berdasarkan tipe kendaraan atau status (misal: "Servis Rutin", "Toyota"). Ini akan memudahkan Anda saat mengirim pengingat servis berkala.')
        };
    } else if (mode === 'wellness') {
        return {
            title: __('Daftar Member & Pelanggan'),
            addNew: __('Member Baru'),
            objectName: __('Member / Pelanggan'),
            categoryLabel: __('Membership / Paket'),
            introTitle: __('Mengenal Manajemen Member & Pelanggan'),
            introDesc: __('Simpan semua nomor member atau pelanggan salon/gym Anda secara terorganisir di sini. Kontak ini nantinya bisa digunakan untuk fitur Blast atau Pesan Terjadwal dengan sangat mudah.'),
            categoryTips: __('Kelompokkan member Anda berdasarkan paket membership atau favorit stylist/terapis (misal: "Gym Bulanan", "Stylist Budi"). Ini memudahkan promo khusus.')
        };
    } else { // corporate (default)
        return {
            title: __('Daftar Kontak Pelanggan'),
            addNew: __('Kontak Baru'),
            objectName: __('Kontak / Pelanggan'),
            categoryLabel: __('Kategori / Label'),
            introTitle: __('Mengenal Manajemen Kontak'),
            introDesc: __('Simpan semua nomor pelanggan Anda secara terorganisir di sini. Kontak ini nantinya bisa digunakan untuk fitur Blast atau Pesan Terjadwal dengan sangat mudah.'),
            categoryTips: __('Kelompokkan pelanggan Anda berdasarkan minat (misal: "Reseller", "VVIP"). Ini akan memudahkan Anda saat ingin mengeblast promo khusus.')
        };
    }
});

const columns = computed(() => [
    {
        title: __("No"),
        key: "no",
        className: "text-center",
        sorter: (a, b) => a.id - b.id,
    },
    {
        title: __("Sapaan"),
        dataIndex: "sapaan",
        key: "sapaan",
        sorter: (a, b) => (a.sapaan || "").localeCompare(b.sapaan || ""),
    },
    {
        title: __("Panggilan"),
        dataIndex: "panggilan",
        key: "panggilan",
        sorter: (a, b) => (a.panggilan || "").localeCompare(b.panggilan || ""),
    },
    {
        title: __("Nama"),
        dataIndex: "name",
        key: "name",
        sorter: (a, b) => (a.name || "").localeCompare(b.name || ""),
    },
    {
        title: __("Nomor"),
        dataIndex: "phone",
        key: "phone",
        className: "text-center",
        sorter: (a, b) => (a.phone || "").localeCompare(b.phone || ""),
    },
    {
        title: __("Email"),
        dataIndex: "email",
        key: "email",
        className: "text-center",
        sorter: (a, b) => (a.email || "").localeCompare(b.email || ""),
    },
    {
        title: __("Alamat"),
        dataIndex: "alamat",
        key: "alamat",
        className: "text-center",
        sorter: (a, b) => (a.alamat || "").localeCompare(b.alamat || ""),
    },
    {
        title: labels.value.categoryLabel,
        dataIndex: "category",
        key: "category",
        className: "text-center",
        sorter: (a, b) => (a.category || "").localeCompare(b.category || ""),
    },
    {
        title: __("Action"),
        key: "action",
    },
]);

const form = useForm({
    category: props.category.category || "",
});

watch(
    () => props.contacts,
    (newContacts) => {
        contacts.value = [...newContacts];
    }
);

const visibleColumns = ref(
    [
        "no",
        "sapaan",
        "panggilan",
        "name",
        "phone",
        "email",
        "alamat",
        "category",
        "action"
    ].filter((k) => !["sapaan", "panggilan"].includes(k)) // Hilangkan kolom sapaan & panggilan dari default
);

const displayedColumns = computed(() => {
    return columns.value.filter((col) => visibleColumns.value.includes(col.key));
});

const filteredData = computed(() => {
    // console.log('value', searchTerm.value);
    if (!searchTerm.value) {
        return contacts.value;
    }
    const lowerSearchTerm = searchTerm.value.toLowerCase();
    return contacts.value.filter((item) =>
        Object.values(item).some((value) =>
            String(value).toLowerCase().includes(lowerSearchTerm)
        )
    );
});

// const paginatedData = computed(() => {
//     const start = (currentPage.value - 1) * pageSize.value;
//     const end = start + pageSize.value;
//     return filteredData.value.slice(start, end);
// });

// Event handler untuk pagination
const handleTableChange = (pagination) => {
    currentPage.value = pagination.current;
    pageSize.value = pagination.pageSize;
};

// const exportData = () => {
//     console.log('export');
//     Inertia.get('/crm/contact/export');
// };

const deleteContact = (id) => {
    Swal.fire({
        title: __("Apakah Anda Yakin?"),
        text: __("Anda akan menghapus data ini"),
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: __("Ya, Hapus"),
        cancelButtonText: __("Batal"),
    }).then((result) => {
        if (result.value) {
            axios.get(`/crm/contact/delete?id=${id}`).then((response) => {
                if (response.status === 200) {
                    Swal.fire({
                        title: __("Berhasil!"),
                        text: __("Kontak berhasil dihapus"),
                        icon: "success",
                        confirmButtonText: "OK",
                    });
                    contacts.value = contacts.value.filter(
                        (contact) => contact.id !== id
                    );
                } else {
                    Swal.fire({
                        title: "Error!",
                        text: __("Terjadi kesalahan"),
                        icon: "error",
                        confirmButtonText: "OK",
                    });
                }
            });
        }
    });
};

const processDelete = (category) => {
    console.log("category", category.category);
    if (form.category === "") {
        Swal.fire({
            title: "Error!",
            text: __("Pilih kategori terlebih dahulu"),
            icon: "error",
            confirmButtonText: "OK",
        });
    } else {
        axios
            .post("/crm/contact/delete", {
                category: form.category,
            })
            .then((response) => {
                if (response.status === 200) {
                    Swal.fire({
                        title: __("Berhasil!"),
                        text: __("Kontak berhasil dihapus"),
                        icon: "success",
                        confirmButtonText: "OK",
                    });
                    Inertia.reload();
                    // contacts.value = contacts.value.filter(contact => contact.category !== category.category);
                    // closeDeleteModal();
                } else {
                    Swal.fire({
                        title: "Error!",
                        text: __("Terjadi kesalahan"),
                        icon: "error",
                        confirmButtonText: "OK",
                    });
                }
            });
    }
};
</script>
<style>
.spinner {
    border: 8px solid #eaeaea;

    border-top: 8px solid #0564a3;

    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
}

th.ant-table-cell {
    text-align: center !important;
}

.ant-select-selector {
    padding: 0px 10px !important;
}
</style>
