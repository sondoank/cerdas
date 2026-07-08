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
                    <h5>{{ __('Buat Pesan Berkala') }}</h5>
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
                        <h5>{{ __('Pesan Berkala') }}</h5>
                        <div class="row">
                            <div class="col-md-4 mt-2">
                                <div class="form-group mt-2">
                                    <label for="device">{{ __('Device') }}</label>
                                    <select
                                        v-model="form.device"
                                        class="form-select"
                                        id="device"
                                        required
                                    >
                                        <option value="" disabled selected>
                                            {{ __('Pilih Device') }}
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
                                    <label for="category">{{ __('Category') }}</label>
                                    <select
                                        class="form-select"
                                        v-model="form.category"
                                        id="category"
                                        required
                                    >
                                        <option selected disabled value="">
                                            {{ __('Pilih Kategori') }}
                                        </option>
                                        <option value="all_category">
                                            {{ __('Semua Kategori') }}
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
                                    <label for="agama">{{ __('Agama') }}</label>
                                    <select
                                        v-model="form.agama"
                                        id="agama"
                                        class="form-select"
                                    >
                                        <option value="" selected>{{ __('Semua') }}</option>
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
                                        >{{ __('Jenis Kelamin') }}</label
                                    >
                                    <select
                                        v-model="form.jenis_kelamin"
                                        class="form-select"
                                        id="jenis_kelamin"
                                    >
                                        <option value="" selected>{{ __('Semua') }}</option>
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
                                    <label for="pekerjaan">{{ __('Pekerjaan') }}</label>
                                    <select
                                        v-model="form.pekerjaan"
                                        class="form-select"
                                        id="pekerjaan"
                                    >
                                        <option value="" selected>{{ __('Semua') }}</option>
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
                                    <label for="provinsi">{{ __('Provinsi') }}</label>
                                    <select
                                        class="form-select"
                                        v-model="form.provinsi"
                                    >
                                        <option value="" selected>{{ __('Semua') }}</option>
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
                                    <label for="kabupaten">{{ __('Kabupaten') }}</label>
                                    <select
                                        class="form-select"
                                        v-model="form.kabupaten"
                                    >
                                        <option value="" selected>{{ __('Semua') }}</option>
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
                                    <label for="kecamatan">{{ __('Kecamatan') }}</label>
                                    <select
                                        class="form-select"
                                        v-model="form.kecamatan"
                                    >
                                        <option value="" selected>{{ __('Semua') }}</option>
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
                            
                            <div
                                v-for="(formItem, index) in dynamicForms"
                                :key="index"
                                class="card-body bg-light row mt-3"
                                style="margin-left: 0.1%"
                            >
                                <h4>{{ __('Pesan Ke') }}.{{ index + 1 }}</h4>
                                <div class="col-8 mt-2">
                                    <div class="form-group mt-2">
                                        <label :for="'hari-' + index"
                                            >{{ __('Hari') }}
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
                                <div class="col-4 mt-2">
                                    <div class="form-group mt-2">
                                        <label :for="'jam-' + index">{{ __('Jam') }}</label>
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
                                        <div class="d-flex justify-content-between align-items-center">
                                            <label :for="'message-' + index">
                                                <h4>{{ __('Pesan') }}</h4>
                                            </label>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="dropdown">
                                                    <button class="btn btn-xs btn-outline-info dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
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
                                            class="form-control"
                                            v-model="formItem.message"
                                            required
                                            rows="5"
                                            :id="'message-' + index"
                                        ></textarea>
                                    </div>
                                    <div class="form-group mt-4">
                                        <label :for="'image-' + index">
                                            <h4>{{ __('Gambar (Opsional)') }}</h4>
                                        </label>
                                        <input
                                            type="file"
                                            class="form-control"
                                            :id="'image-' + index"
                                            accept="image/*"
                                            @change="handleImageUpload($event, index)"
                                        />
                                        <small class="text-muted"
                                            >{{ __('Maksimal 2MB. Gambar akan otomatis dikompres jika lebih besar.') }}</small
                                        >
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
                                    <i class="fa fa-plus"></i> {{ __('Tambah') }}
                                </button>
                                <button
                                    @click="hapusForm"
                                    type="button"
                                    class="btn btn-danger m-1"
                                >
                                    <i class="fa fa-trash me-1"></i> {{ __('Hapus') }}
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-start ms-4 mb-3">
                        <Link
                            :href="`/crm/continous`"
                            class="btn btn-secondary"
                        >
                            {{ __('Kembali') }}
                        </Link>
                        &nbsp; &nbsp;
                        <button type="submit" class="btn btn-success">
                            {{ __('Buat Pesan Berkala') }}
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
                                <i class="fas fa-layer-group me-2"></i>{{ __('Panduan Pesan Berkala (Drip Campaign)') }}
                            </h4>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">
                                {{ __('Fitur ini memungkinkan kamu mengirimkan rangkaian pesan secara progresif kepada kontak baru atau kategori tertentu.') }}
                            </p>

                            <div class="row g-4">
                                <!-- 1. Edukasi Berkelanjutan -->
                                <div class="col-lg-4">
                                    <div
                                        class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle"
                                    >
                                        <div
                                            class="flex-shrink-0 me-3 text-info"
                                        >
                                            <i
                                                class="fas fa-graduation-cap fa-2x"
                                            ></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">
                                                {{ __('Edukasi Progresif') }}
                                            </h6>
                                            <p class="small text-secondary mb-0">
                                                {{ __('Kirimkan tutorial atau tips harian secara otomatis. Hari ke-0 (saat mendaftar), Hari ke-3, Hari ke-7, dst. Tanpa perlu kirim manual satu per satu.') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Follow-up Penjualan -->
                                <div class="col-lg-4">
                                    <div
                                        class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle"
                                    >
                                        <div
                                            class="flex-shrink-0 me-3 text-primary"
                                        >
                                            <i
                                                class="fas fa-funnel-dollar fa-2x"
                                            ></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">
                                                {{ __('Follow-up Penjualan') }}
                                            </h6>
                                            <p class="small text-secondary mb-0">
                                                {{ __('Buat alur pesan untuk mengejar calon pembeli yang belum transfer. Kirim pengingat manfaat produk secara berkala agar mereka segera membeli.') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Alur Otomatis -->
                                <div class="col-lg-4">
                                    <div
                                        class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle"
                                    >
                                        <div
                                            class="flex-shrink-0 me-3 text-success"
                                        >
                                            <i class="fas fa-robot fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">
                                                {{ __('Cukup Atur Sekali') }}
                                            </h6>
                                            <p class="small text-secondary mb-0">
                                                {{ __('Sekali diatur, setiap kontak baru yang masuk ke kategori tersebut akan otomatis menerima seluruh rangkaian pesan mulai dari Form 1 hingga selesai.') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="alert alert-primary mt-4 mb-0 border-0 bg-soft-primary rounded-3"
                            >
                                <div class="d-flex">
                                    <i class="fas fa-lightbulb mt-1 me-3"></i>
                                    <div>
                                        <h6
                                            class="fw-bold mb-1 small text-primary-emphasis"
                                        >
                                            {{ __('Cara Kerja Hari (Delay)') }}
                                        </h6>
                                        <p
                                            class="small mb-0 text-primary-emphasis"
                                            v-html="__('&lt;strong&gt;Hari: 0&lt;/strong&gt; berarti dikirim hari ini. &lt;strong&gt;Hari: 1&lt;/strong&gt; dikirim besok, dan seterusnya dihitung dari tanggal kamu membuat campaign ini atau kontak ditambahkan.')"
                                        >
                                        </p>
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
import { ref, onMounted, watch, computed, nextTick } from "vue";
import { Link, useForm, usePage } from "@inertiajs/vue3";
import { Inertia } from "@inertiajs/inertia";
import MainLayout from "@/Layouts/MainLayout.vue";
import TemplateSelector from "./Components/TemplateSelector.vue";
import axios from "axios";

const __ = window.__ || ((key) => key);

const isLoading = ref(false);

function onTemplateSelected(content, index) {
    addVariable(content, index);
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

// console.log(props.category);

const form = useForm({
    category: props.category.category || "",
    device: "",
    agama: props.agama.agama || "",
    jenis_kelamin: props.jenisKelamin.jenis_kelamin || "",
    pekerjaan: props.formPekerjaan.pekerjaan || "",
    provinsi: "",
    kabupaten: "",
    kecamatan: "",
    sending_mode: "cloud",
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

function handleImageUpload(event, index) {
    const file = event.target.files[0];
    if (file) {
        if (!file.type.match("image.*")) {
            Swal.fire({
                title: __("Error!"),
                text: __("File harus berupa gambar."),
                icon: "error",
                confirmButtonText: "OK",
            });
            event.target.value = "";
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            // Compress image if > 2MB
            compressImage(file, (compressedFile) => {
                dynamicForms.value[index].image = compressedFile;
                // console.log("Compressed file:", compressedFile);
            });
        } else {
            dynamicForms.value[index].image = file;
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

const getLocale = () => {
    return document.documentElement.lang || "id-ID";
};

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
        formData.append(
            `dynamicForms[${index}][formattedDate]`,
            item.formattedDate
        );
        if (item.image) {
            formData.append(`dynamicForms[${index}][image]`, item.image);
        }
    });

    axios
        .post("/crm/continous/store", formData, {
            headers: {
                "Content-Type": "multipart/form-data",
            },
        })
        .then((response) => {
            // console.log('Response:', response.data);
            if (response.data.status === 200) {
                Swal.fire({
                    title: __("Berhasil!"),
                    text: __("Data berhasil disimpan."),
                    icon: "success",
                    confirmButtonText: "OK",
                }).then(() => {
                    resetForm();
                });
            } else {
                Swal.fire({
                    title: "Error!",
                    text: __("Terjadi kesalahan saat menyimpan data."),
                    icon: "error",
                    confirmButtonText: "OK",
                });
            }
        })
        .catch((error) => {
            Swal.fire({
                title: "Error!",
                text: response.data.message || __("Terjadi kesalahan saat menyimpan data."),
                icon: "error",
                confirmButtonText: "OK",
            });
        });
}

const originalDate = new Date();
const dynamicForms = ref([
    {
        hari: 0,
        jam: "",
        message: "",
        image: null,
        formattedDate: originalDate.toLocaleDateString(getLocale(), {
            weekday: "short",
            day: "2-digit",
            month: "short",
            year: "numeric",
        }),
    },
]);

function tambahForm() {
    const newForm = {
        hari: 0,
        jam: "",
        message: "",
        image: null,
        formattedDate: originalDate.toLocaleDateString(getLocale(), {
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
    formItem.formattedDate = updatedDate.toLocaleDateString(getLocale(), {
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
    form.agama = "";
    form.pekerjaan = "";
    form.jenis_kelamin = "";
    form.provinsi = "";
    form.kabupaten = "";
    form.kecamatan = "";
    dynamicForms.value = [
        {
            hari: 0,
            jam: "",
            message: "",
            formattedDate: originalDate.toLocaleDateString(getLocale(), {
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
