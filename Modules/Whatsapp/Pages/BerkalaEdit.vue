<template>
    <!-- <layout-header></layout-header>
    <layout-sidebar></layout-sidebar> -->
    <MainLayout></MainLayout>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <!-- Placeholder Lazy Loading -->
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="content-page-header">
                    <h5>Buat Pesan Berkala</h5>
                </div>
            </div>
            <div v-if="$page.props.flash.success" class="alert alert-success">
                {{ $page.props.flash.success }}
            </div>
            <div v-if="$page.props.flash.error" class="alert alert-danger">
                {{ $page.props.flash.error }}
            </div>
            <form @submit.prevent="submitForm">
                <div class="card">
                    <div class="card-body">
                        <h5>Pesan Berkala</h5>
                        <div class="row">
                            <div class="col-md-4 mt-2">
                                <div class="form-group mt-2">
                                    <label for="device">Device</label>
                                    <select
                                        v-model="form.device"
                                        class="form-select"
                                        id="device"
                                        required
                                    >
                                        <option value="" disabled selected>
                                            Pilih Device
                                        </option>
                                        <option
                                            v-for="device in devices"
                                            :key="device.id"
                                            :value="device.id"
                                        >
                                            {{ device.phone }}
                                            {{ device.name }}
                                            {{ device.status }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mt-2">
                                <div class="form-group mt-2">
                                    <label for="category">Category</label>
                                    <select
                                        class="form-select"
                                        v-model="form.category"
                                        id="category"
                                        required
                                    >
                                        <option selected disabled value="">
                                            Pilih Kategori
                                        </option>
                                        <option value="all_category">
                                            Semua Kategory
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
                            </div>
                            <div class="col-md-4 mt-2">
                                <div class="form-group mt-2">
                                    <label for="sending_mode">{{ __('Jalur Pengiriman') }}</label>
                                    <select
                                        v-model="form.sending_mode"
                                        class="form-select"
                                        id="sending_mode"
                                        required
                                    >
                                        <option value="cloud">Server Cloud</option>
                                        <option value="mobile">Mobile Agent</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mt-2">
                                <div class="form-group mt-2">
                                    <label for="agama">Agama</label>
                                    <select
                                        v-model="form.agama"
                                        id="agama"
                                        class="form-select"
                                    >
                                        <option value="" selected>Semua</option>
                                        <option
                                            v-for="item in agama"
                                            :value="item.agama"
                                            :key="item.agama"
                                        >
                                            {{ item.agama }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mt-2">
                                <div class="form-group mt-2">
                                    <label for="jenis_kelamin"
                                        >Jenis Kelamin</label
                                    >
                                    <select
                                        v-model="form.jenis_kelamin"
                                        class="form-select"
                                        id="jenis_kelamin"
                                    >
                                        <option value="" selected>Semua</option>
                                        <option
                                            v-for="item in jenisKelamin"
                                            :value="item.jenis_kelamin"
                                            :key="item.jenis_kelamin"
                                        >
                                            {{ item.jenis_kelamin }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mt-2">
                                <div class="form-group mt-2">
                                    <label for="pekerjaan">Pekerjaan</label>
                                    <select
                                        v-model="form.pekerjaan"
                                        class="form-select"
                                        id="pekerjaan"
                                    >
                                        <option value="" selected>Semua</option>
                                        <option
                                            v-for="item in formPekerjaan"
                                            :value="item.pekerjaan"
                                            :key="item.pekerjaan"
                                        >
                                            {{ item.pekerjaan }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mt-2">
                                <div class="form-group mt-2">
                                    <label for="provinsi">Provinsi</label>
                                    <select
                                        class="form-select"
                                        v-model="form.provinsi"
                                    >
                                        <option value="" selected>Semua</option>
                                        <option
                                            v-for="item in props.provinsi"
                                            :value="item.id"
                                            :key="item.name"
                                        >
                                            {{ item.name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mt-2">
                                <div class="form-group mt-2">
                                    <label for="kabupaten">Kabupaten</label>
                                    <select
                                        class="form-select"
                                        v-model="form.kabupaten"
                                    >
                                        <option value="" selected>Semua</option>
                                        <option
                                            v-for="item in filteredKabupaten"
                                            :value="item.id"
                                            :key="item.id"
                                        >
                                            {{ item.full_name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mt-2">
                                <div class="form-group mt-2">
                                    <label for="kecamatan">Kecamatan</label>
                                    <select
                                        class="form-select"
                                        v-model="form.kecamatan"
                                    >
                                        <option value="" selected>Semua</option>
                                        <option
                                            v-for="item in filteredKecamatan"
                                            :value="item.id"
                                            :key="item.id"
                                        >
                                            {{ item.name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <!-- <div class="col-md-8">
                                <div class="form-group mt-4">
                                    <label for="image">Gambar</label>
                                    <input type="file" @change="imageUpload" class="form-control" id="image" />
                                </div>
                            </div> -->
                            <div
                                v-for="(formItem, index) in dynamicForms"
                                :key="index"
                                class="card-body bg-light row mt-3"
                                style="margin-left: 0.1%"
                            >
                                <h4>Form {{ index + 1 }}</h4>
                                <input
                                    type="text"
                                    v-model="formItem.id"
                                    hidden
                                />
                                <div class="col-md-6 mt-2">
                                    <div class="form-group mt-2">
                                        <label :for="'hari-' + index"
                                            >Hari
                                            {{ formItem.formattedDate }}</label
                                        >
                                        <input
                                            type="number"
                                            v-model="formItem.hari"
                                            class="form-control"
                                            :id="'hari-' + index"
                                            @input="updateDate(index)"
                                            required
                                        />
                                    </div>
                                </div>
                                <div class="col-md-6 mt-2">
                                    <div class="form-group mt-2">
                                        <label :for="'jam-' + index">Jam</label>
                                        <input
                                            type="time"
                                            v-model="formItem.jam"
                                            class="form-control"
                                            :id="'jam-' + index"
                                            required
                                        />
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group mt-4">
                                        <label :for="'message-' + index">
                                            <h4>Pesan</h4>
                                        </label>
                                        <textarea
                                            class="form-control"
                                            v-model="formItem.message"
                                            required
                                            rows="5"
                                            :id="'message-' + index"
                                        ></textarea>
                                    </div>
                                </div>
                            </div>
                            <!-- Tombol Tambah dan Hapus -->
                            <div class="d-flex justify-content-end mt-3">
                                <button
                                    @click="tambahForm"
                                    type="button"
                                    class="btn btn-primary m-1"
                                >
                                    <i class="fa fa-plus"></i> Tambah
                                </button>
                                <button
                                    @click="hapusForm"
                                    type="button"
                                    class="btn btn-danger m-1"
                                >
                                    <i class="fa fa-trash me-1"></i> Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-start ms-4 mb-3">
                        <Link
                            :href="`/crm/continous`"
                            class="btn btn-secondary"
                        >
                            Kembali
                        </Link>
                        &nbsp; &nbsp;
                        <button type="submit" class="btn btn-success">
                            <!-- Buat {{ $t('Schedules Message') }} -->
                            Buat Pesan Berkala
                        </button>
                    </div>
                </div>
            </form>

            <!-- Guide Section -->
            <div class="row mt-4 mb-5">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-4">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4">
                            <h4 class="card-title text-primary fw-bold mb-0">
                                <i class="fas fa-layer-group me-2"></i>Panduan Pesan Berkala (Drip Campaign)
                            </h4>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">Pesan berkala memungkinkan Kamu mengirimkan rangkaian pesan otomatis kepada kontak berdasarkan kategori tertentu.</p>
                            
                            <div class="row g-4">
                                <!-- 1. Edukasi Progresif -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-primary">
                                            <i class="fas fa-graduation-cap fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Edukasi Progresif</h6>
                                            <p class="small text-secondary mb-0">Kirimkan tutorial atau tips harian secara berurutan. Misalnya, Hari 1: Kenalan, Hari 2: Cara Pakai Dasar, Hari 3: Fitur Pro.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Follow-up Penjualan -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-success">
                                            <i class="fas fa-funnel-dollar fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Follow-up Penjualan</h6>
                                            <p class="small text-secondary mb-0">Jangan biarkan prospek dingin. Atur rangkaian pesan penawaran atau testimoni untuk meyakinkan mereka melakukan pembelian.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Cukup Atur Sekali -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-warning">
                                            <i class="fas fa-robot fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Cukup Atur Sekali</h6>
                                            <p class="small text-secondary mb-0">Sekali diatur, setiap kontak baru yang masuk ke kategori tersebut akan otomatis menerima rangkaian pesan ini dari awal.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info mt-4 mb-0 border-0 bg-soft-info rounded-3">
                                <div class="d-flex">
                                    <i class="fas fa-lightbulb mt-1 me-3 text-info"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1 small text-info-emphasis">Cara Kerja Hari (Delay)</h6>
                                        <p class="small mb-0 text-info-emphasis"><strong>Hari 0:</strong> Dikirim di hari yang sama saat kontak masuk kategori. <br><strong>Hari 1:</strong> Dikirim besok harinya, dan seterusnya.</p>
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
<script setup>
import { ref, onMounted, watch, computed } from "vue";
import { Link, useForm, usePage } from "@inertiajs/vue3";
import { Inertia } from "@inertiajs/inertia";
import MainLayout from "@/Layouts/MainLayout.vue";
import axios from "axios";
import Berkala from "./Berkala.vue";

const isLoading = ref(false);

onMounted(() => {
    Inertia.on("start", () => {
        // console.log('start');
        isLoading.value = true;
    });
    Inertia.on("finish", () => {
        // console.log('finish');
        isLoading.value = false;
    });
});

const props = defineProps({
    devices: {
        type: Array,
        default: () => [],
    },
    category: {
        type: Array,
        default: () => [],
    },
    berkala: {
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
        type: Array, // Ubah dari Object ke Array
        default: [],
    },
    kabupaten: {
        type: Array, // Ubah dari Object ke Array
        default: [],
    },
    kecamatan: {
        type: Array, // Ubah dari Object ke Array
        default: [],
    },
});

const firstBerkala = props.berkala[0] || {};
// console.log(firstBerkala.agama);

const form = useForm({
    category: props.berkala.category || "",
    device: "",
    agama: firstBerkala.agama || "",
    jenis_kelamin: firstBerkala.jenis_kelamin || "",
    pekerjaan: firstBerkala.pekerjaan || "",
    provinsi: firstBerkala.provinsi ? String(firstBerkala.provinsi) : "",
    kabupaten: firstBerkala.kabupaten ? String(firstBerkala.kabupaten) : "",
    kecamatan: firstBerkala.kecamatan ? String(firstBerkala.kecamatan) : "",
    sending_mode: firstBerkala.sending_mode || "cloud",
});

const filteredKabupaten = computed(() => {
    return props.kabupaten.filter((item) => item.province_id === form.provinsi);
});

const filteredKecamatan = computed(() => {
    return props.kecamatan.filter((item) => item.regency_id === form.kabupaten);
});

// Reset kabupaten & kecamatan jika provinsi berubah
watch(
    () => form.provinsi,
    (newValue) => {
        form.kabupaten = "";
        form.kecamatan = "";
    }
);

// Reset kecamatan jika kabupaten berubah
watch(
    () => form.kabupaten,
    (newValue) => {
        form.kecamatan = "";
    }
);

function imageUpload(event) {
    form.image = event.target.files[0]; // Ambil file dari input
}

function addText(text) {
    form.message += text;
}

function submitForm() {
    // console.log('Form data:', {
    //     ...form,
    //     dynamicForms: dynamicForms.value,
    // });
    axios
        .post("/crm/continous/store", {
            ...form,
            dynamicForms: dynamicForms.value,
        })
        .then((response) => {
            // console.log('Response:', response.data);
            if (response.data.status === 200) {
                Swal.fire({
                    title: "Berhasil!",
                    text: "Data berhasil disimpan.",
                    icon: "success",
                    confirmButtonText: "OK",
                }).then(() => {
                    Inertia.visit("/crm/continous");
                });
            } else {
                Swal.fire({
                    title: "Error!",
                    text: "Terjadi kesalahan saat menyimpan data.",
                    icon: "error",
                    confirmButtonText: "OK",
                });
            }
        })
        .catch((error) => {
            Swal.fire({
                title: "Error!",
                text: "Terjadi kesalahan saat menyimpan data.",
                icon: "error",
                confirmButtonText: "OK",
            });
        });
}

const originalDate = new Date();
const dynamicForms = ref([]);

onMounted(() => {
    if (props.berkala.length > 0) {
        // Inisialisasi form dengan data berkala pertama
        form.category = props.berkala[0]?.category || "";
        form.device = props.berkala[0]?.device_id || "";

        // Inisialisasi dynamicForms
        dynamicForms.value = props.berkala.map((item) => ({
            id: item.id,
            hari: item.hari,
            jam: item.jam,
            message: item.message,
            formattedDate: new Date(item.tanggal).toLocaleDateString("id-ID", {
                weekday: "short",
                day: "2-digit",
                month: "short",
                year: "numeric",
            }),
        }));
    }
});

function tambahForm() {
    const newForm = {
        hari: 0,
        jam: "",
        message: "",
        formattedDate: originalDate.toLocaleDateString("id-ID", {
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
            title: "Peringatan!",
            text: "Minimal harus ada satu formulir.",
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
    formItem.formattedDate = updatedDate.toLocaleDateString("id-ID", {
        weekday: "short",
        day: "2-digit",
        month: "short",
        year: "numeric",
    });
}

// bersihkan form
function resetForm() {
    form.category = "";
    form.device = "";
    form.image = null;
    dynamicForms.value = [
        {
            hari: 0,
            jam: "",
            message: "",
            formattedDate: originalDate.toLocaleDateString("id-ID", {
                weekday: "short",
                day: "2-digit",
                month: "short",
                year: "numeric",
            }),
        },
    ];
}
</script>
<style>
.spinner {
    border: 8px solid #eaeaea;
    /* Background spinner */
    border-top: 8px solid #0564a3;
    /* Warna spinner */
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
}
</style>
