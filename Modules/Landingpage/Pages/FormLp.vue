<script setup>
import { ref, onMounted, computed, watch } from "vue";
import { Inertia } from "@inertiajs/inertia";
import { Link, useForm } from "@inertiajs/vue3";
import axios from "axios";
const isLoading = ref(false);

const systemMode = ref(localStorage.getItem('attendance_system_mode') || 'corporate');

const labels = computed(() => {
    const mode = systemMode.value || 'corporate';
    if (mode === 'school') {
        return {
            formPekerjaan: 'Form Kelas / Angkatan',
            tagPekerjaan: '[kelas]',
            tagPekerjaanLabel: '[kelas]'
        };
    } else if (mode === 'healthcare') {
        return {
            formPekerjaan: 'Form Keluhan / Poli',
            tagPekerjaan: '[keluhan]',
            tagPekerjaanLabel: '[keluhan]'
        };
    } else if (mode === 'community') {
        return {
            formPekerjaan: 'Form Grup / Divisi',
            tagPekerjaan: '[divisi]',
            tagPekerjaanLabel: '[divisi]'
        };
    } else if (mode === 'hospitality') {
        return {
            formPekerjaan: 'Form Nomor Kamar',
            tagPekerjaan: '[kamar]',
            tagPekerjaanLabel: '[kamar]'
        };
    } else if (mode === 'automotive') {
        return {
            formPekerjaan: 'Form Plat Kendaraan',
            tagPekerjaan: '[plat_nomor]',
            tagPekerjaanLabel: '[plat_nomor]'
        };
    } else if (mode === 'wellness') {
        return {
            formPekerjaan: 'Form Membership / Paket',
            tagPekerjaan: '[paket]',
            tagPekerjaanLabel: '[paket]'
        };
    } else { // corporate (default)
        return {
            formPekerjaan: 'Form Pekerjaan',
            tagPekerjaan: '[pekerjaan]',
            tagPekerjaanLabel: '[pekerjaan]'
        };
    }
});

onMounted(() => {
    Inertia.on("start", () => {
        isLoading.value = true;
    });
    Inertia.on("finish", () => {
        isLoading.value = false;
    });

    if (props.berkala.length > 0) {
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

const props = defineProps({
    lp: {
        type: Object,
    },
    devices: {
        type: Object,
    },
    berkala: {
        type: Object,
    },
});

// console.log(props.devices);

const dynamicForms = ref([]);

function tambahForm() {
    const newForm = {
        hari: 0,
        jam: "",
        message: "",
    };
    dynamicForms.value.push(newForm);
}

function hapusForm() {
    dynamicForms.value.pop();
}

const form = useForm({
    id: props.lp?.id || "",
    url: props.lp?.url || "",
    banner: props.lp?.banner || "",
    background_color: props.lp?.background_color || "#353535",
    text_color: props.lp?.text_color || "#ffffff",
    judul: props.lp?.judul || "",
    headline: props.lp?.headline || "",
    yt_link: props.lp?.yt_link || "",
    section_1: props.lp?.section_1 || "",
    section_1_bg: props.lp?.section_1_bg || "#353535",
    section_1_text: props.lp?.section_1_text || "#ffffff",
    section_1_head1: props.lp?.section_1_head1 || "",
    section_1_head2: props.lp?.section_1_head2 || "",
    section_1_foto: null,
    // section_1_foto: props.lp?.section_1_foto || '',
    section_2: props.lp?.section_2 || "",
    section_2_bg: props.lp?.section_2_bg || "#353535",
    section_2_text: props.lp?.section_2_text || "#ffffff",
    section_2_head1: props.lp?.section_2_head1 || "",
    section_2_head2: props.lp?.section_2_head2 || "",
    // section_2_foto: props.lp?.section_2_foto || '',
    section_2_foto: null,
    section_3: props.lp?.section_3 || "",
    section_3_bg: props.lp?.section_3_bg || "#353535",
    section_3_text: props.lp?.section_3_text || "#ffffff",
    section_3_head1: props.lp?.section_3_head1 || "",
    section_3_head2: props.lp?.section_3_head2 || "",
    // section_3_foto: props.lp?.section_3_foto || '',
    section_3_foto: null,
    info: props.lp?.info || "",
    info_bg: props.lp?.info_bg || "#353535",
    info_text: props.lp?.info_text || "#ffffff",
    info_head: props.lp?.info_head || "",
    info_1: props.lp?.info_1 || "",
    info_2: props.lp?.info_2 || "",
    info_3: props.lp?.info_3 || "",
    form_title: props.lp?.form_title || "",
    penutup_1: props.lp?.penutup_1 || "",
    penutup_2: props.lp?.penutup_2 || "",
    form_desc: props.lp?.form_desc || "",
    whatsapp: props.lp?.whatsapp || "",
    phone: props.lp?.phone || "",
    email: props.lp?.email || "",
    form_bg_1: props.lp?.form_bg_1 || "#353535",
    form_text_1: props.lp?.form_text_1 || "#ffffff",
    form_bg_2: props.lp?.form_bg_2 || "#353535",
    form_text_2: props.lp?.form_text_2 || "#ffffff",
    fb: props.lp?.fb || "",
    ig: props.lp?.ig || "",
    twitter: props.lp?.twitter || "",
    message: props.lp?.message || "",
    form_sapaan: props.lp?.form_sapaan || "",
    form_panggilan: props.lp?.form_panggilan || "",
    form_email: props.lp?.form_email || "",
    form_alamat: props.lp?.form_alamat || "",
    form_tgl_lahir: props.lp?.form_tgl_lahir || "",
    form_provinsi: props.lp?.form_provinsi || "",
    form_kabupaten: props.lp?.form_kabupaten || "",
    form_kecamatan: props.lp?.form_kecamatan || "",
    form_pekerjaan: props.lp?.form_pekerjaan || "",
    form_jenis_kelamin: props.lp?.form_jenis_kelamin || "",
    form_agama: props.lp?.form_agama || "",
    form_parameter_1: props.lp?.form_parameter_1 || "",
    nama_form_parameter_1: props.lp?.nama_form_parameter_1 || "",
    form_parameter_2: props.lp?.form_parameter_2 || "",
    nama_form_parameter_2: props.lp?.nama_form_parameter_2 || "",
    form_parameter_3: props.lp?.form_parameter_3 || "",
    nama_form_parameter_3: props.lp?.nama_form_parameter_3 || "",
    form_parameter_4: props.lp?.form_parameter_4 || "",
    nama_form_parameter_4: props.lp?.nama_form_parameter_4 || "",
    form_parameter_5: props.lp?.form_parameter_5 || "",
    nama_form_parameter_5: props.lp?.nama_form_parameter_5 || "",
    type_input: props.lp?.type_input || 1,
    type_pesan: props.lp?.type_pesan || 1,
    devices: props.lp?.device_id || "",
    form_message: props.lp?.message || "",
    // dynamicForms: JSON.stringify(dynamicForms.value) || ''
});

// preview form section_1_foto
//
const imagePreviews = ref({
    section_1_foto: null,
    section_2_foto: null,
    section_3_foto: null,
});

function handleImagePreview(section, event) {
    const file = event.target.files[0];
    form[section] = file; // tetap pakai form dari useForm
    if (file && file.type.startsWith("image/")) {
        imagePreviews.value[section] = URL.createObjectURL(file);
    } else {
        imagePreviews.value[section] = null;
    }
}

function submitForm() {
    const formData = new FormData();

    if (form.section_1_foto)
        formData.append("section_1_foto", form.section_1_foto);
    if (form.section_2_foto)
        formData.append("section_2_foto", form.section_2_foto);
    if (form.section_3_foto)
        formData.append("section_3_foto", form.section_3_foto);

    formData.append("url", form.url);
    formData.append("id", form.id);
    formData.append("banner", form.banner);
    formData.append("judul", form.judul);
    formData.append("text_color", form.text_color);
    formData.append("background_color", form.background_color);
    formData.append("headline", form.headline);
    formData.append("yt_link", form.yt_link);
    formData.append("section_1", form.section_1);
    formData.append("section_1_bg", form.section_1_bg);
    formData.append("section_1_text", form.section_1_text);
    formData.append("section_1_head1", form.section_1_head1);
    formData.append("section_1_head2", form.section_1_head2);
    formData.append("section_2", form.section_2);
    formData.append("section_2_bg", form.section_2_bg);
    formData.append("section_2_text", form.section_2_text);
    formData.append("section_2_head1", form.section_2_head1);
    formData.append("section_2_head2", form.section_2_head2);
    formData.append("section_3", form.section_3);
    formData.append("section_3_bg", form.section_3_bg);
    formData.append("section_3_text", form.section_3_text);
    formData.append("section_3_head1", form.section_3_head1);
    formData.append("section_3_head2", form.section_3_head2);
    formData.append("info", form.info);
    formData.append("info_bg", form.info_bg);
    formData.append("info_text", form.info_text);
    formData.append("info_head", form.info_head);
    formData.append("info_1", form.info_1);
    formData.append("info_2", form.info_2);
    formData.append("info_3", form.info_3);
    formData.append("form_title", form.form_title);
    formData.append("penutup_1", form.penutup_1);
    formData.append("penutup_2", form.penutup_2);
    formData.append("form_desc", form.form_desc);
    formData.append("whatsapp", form.whatsapp);
    formData.append("phone", form.phone);
    formData.append("email", form.email);
    formData.append("form_bg_1", form.form_bg_1);
    formData.append("form_text_1", form.form_text_1);
    formData.append("form_bg_2", form.form_bg_2);
    formData.append("form_text_2", form.form_text_2);
    formData.append("fb", form.fb);
    formData.append("ig", form.ig);
    formData.append("twitter", form.twitter);
    formData.append("message", form.message);
    formData.append("form_sapaan", form.form_sapaan);
    formData.append("form_panggilan", form.form_panggilan);
    formData.append("form_email", form.form_email);
    formData.append("form_alamat", form.form_alamat);
    formData.append("form_tgl_lahir", form.form_tgl_lahir);
    formData.append("form_provinsi", form.form_provinsi);
    formData.append("form_kabupaten", form.form_kabupaten);
    formData.append("form_kecamatan", form.form_kecamatan);
    formData.append("form_pekerjaan", form.form_pekerjaan);
    formData.append("form_jenis_kelamin", form.form_jenis_kelamin);
    formData.append("form_agama", form.form_agama);
    formData.append("form_parameter_1", form.form_parameter_1);
    formData.append("nama_form_parameter_1", form.nama_form_parameter_1);
    formData.append("form_parameter_2", form.form_parameter_2);
    formData.append("nama_form_parameter_2", form.nama_form_parameter_2);
    formData.append("form_parameter_3", form.form_parameter_3);
    formData.append("nama_form_parameter_3", form.nama_form_parameter_3);
    formData.append("form_parameter_4", form.form_parameter_4);
    formData.append("nama_form_parameter_4", form.nama_form_parameter_4);
    formData.append("form_parameter_5", form.form_parameter_5);
    formData.append("nama_form_parameter_5", form.nama_form_parameter_5);
    formData.append("type_input", form.type_input);
    formData.append("type_pesan", form.type_pesan);
    formData.append("devices", form.devices);
    formData.append("form_message", form.form_message);

    formData.append("dynamicForms", JSON.stringify(dynamicForms.value));

    axios
        .post("/landingpage/store", formData, {
            headers: {
                "Content-Type": "multipart/form-data",
            },
        })
        .then((response) => {
            console.log("Response:", response.data);
            if (response.data.status === 200) {
                // console.log(response);
                Swal.fire({
                    title: "Berhasil!",
                    text: "Data berhasil disimpan.",
                    icon: "success",
                    confirmButtonText: "OK",
                }).then(() => {
                    Inertia.visit("/landingpage");
                });
            } else {
                // console.log(response);
                Swal.fire({
                    title: "Error!",
                    text: "Terjadi kesalahan saat menyimpan data.",
                    icon: "error",
                    confirmButtonText: "OK",
                });
            }
        })
        .catch((error) => {
            console.error("Error submitting form:", error);
            let errorMessage = "Terjadi kesalahan pada server.";
            
            if (error.response) {
                if (error.response.status === 422) {
                    // Validation error
                    errorMessage = "Mohon periksa inputan anda. ";
                    if (error.response.data.errors) {
                         const errors = Object.values(error.response.data.errors).flat();
                         errorMessage += errors.join(", ");
                    } else if (error.response.data.message) {
                        errorMessage += error.response.data.message;
                    }
                } else if (error.response.data && error.response.data.message) {
                    errorMessage = error.response.data.message;
                }
            }
            
            Swal.fire({
                title: "Gagal!",
                text: errorMessage,
                icon: "error",
                confirmButtonText: "OK",
            });
        });
}

const textareaRefs = ref([]);

// Fungsi untuk menyimpan ref textarea
function setTextareaRef(el, index) {
    if (el) {
        textareaRefs.value[index] = el;
    }
}

function insertAtCursor(text, index) {
    const textarea = textareaRefs.value[index];
    if (!textarea) return;

    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const currentText = textarea.value;

    // Sisipkan teks
    textarea.value =
        currentText.slice(0, start) + text + currentText.slice(end);

    // Update model v-model jika perlu
    textarea.dispatchEvent(new Event("input"));

    // Pindahkan kursor ke setelah teks yang dimasukkan
    const newPos = start + text.length;
    textarea.setSelectionRange(newPos, newPos);
    textarea.focus();
}

const mainTextareaRef = ref(null);

function insertAtCursorMain(text) {
    const textarea = mainTextareaRef.value;
    if (!textarea) return;

    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const currentText = textarea.value;

    textarea.value =
        currentText.slice(0, start) + text + currentText.slice(end);
    textarea.dispatchEvent(new Event("input"));

    const newPos = start + text.length;
    textarea.setSelectionRange(newPos, newPos);
    textarea.focus();
}

watch(
    () => form.url,
    (url) => {
        // hapus spasi
        form.url = url.replace(/\s+/g, "");
    }
);
</script>
<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper">
        <div class="content container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <div class="content-page-header">
                    <h5>Tambah Landingpage</h5>
                </div>
            </div>
            <!-- /Page Header -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Tambah Landingpage</h5>
                        </div>
                        <div class="card-body row">
                            <form @submit.prevent="submitForm">
                                <input type="hidden" v-model="form.id" />
                                <div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >Url Landingpage</label
                                        >
                                        <div class="col-md-4 input-group">
                                            <span
                                                class="input-group-text"
                                                id="basic-addon1"
                                                >https://aiwhat.in/</span
                                            >
                                            <input
                                                type="text"
                                                class="form-control"
                                                placeholder="Masukkan Url tanpa ada spasi"
                                                v-model="form.url"
                                            />
                                        </div>
                                    </div>
                                    <hr />
                                    <div class="input-block mb-3 row">
                                        <h5 class="mt-5">Banner</h5>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Status Banner</label
                                            >
                                            <select
                                                v-model="form.banner"
                                                id="banner"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mt-3">
                                            <label class="col-form-label"
                                                >Warna Background</label
                                            >
                                            <input
                                                class="form-control"
                                                type="color"
                                                v-model="form.background_color"
                                            />
                                        </div>
                                        <div class="col-md-3 mt-3">
                                            <label for="" class="col-form-label"
                                                >Warna Text</label
                                            >
                                            <input
                                                class="form-control col-md-2"
                                                type="color"
                                                v-model="form.text_color"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Judul</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.judul"
                                                placeholder="Masukkan Judul Banner"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Headline</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.headline"
                                                placeholder="Masukkan Headline"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Link Youtube</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.yt_link"
                                                placeholder="Masukkan Link Youtube"
                                            />
                                        </div>
                                    </div>
                                    <hr />
                                    <div class="input-block mb-3 row">
                                        <h5 class="mt-5">Section 1</h5>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Status Section 1</label
                                            >
                                            <select
                                                v-model="form.section_1"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mt-3">
                                            <label class="col-form-label"
                                                >Warna Background</label
                                            >
                                            <input
                                                class="form-control"
                                                type="color"
                                                v-model="form.section_1_bg"
                                            />
                                        </div>
                                        <div class="col-md-3 mt-3">
                                            <label for="" class="col-form-label"
                                                >Warna Text</label
                                            >
                                            <input
                                                class="form-control col-md-2"
                                                type="color"
                                                v-model="form.section_1_text"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Head 1</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.section_1_head1"
                                                placeholder="Masukkan Head 1"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Head 2</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.section_1_head2"
                                                placeholder="Masukkan Head 2"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Foto</label
                                            >
                                            <!-- <input class="form-control" type="text" v-model="form.section_1_foto"
                                                placeholder="Masukkan Link Foto" /> -->
                                            <!-- <input type="file"
                                                @change="(e) => (form.section_1_foto = e.target.files[0])"
                                                class="form-control" /> -->
                                            <input
                                                class="form-control"
                                                type="file"
                                                @change="
                                                    (e) =>
                                                        handleImagePreview(
                                                            'section_1_foto',
                                                            e
                                                        )
                                                "
                                            />
                                            <img
                                                v-if="
                                                    imagePreviews.section_1_foto
                                                "
                                                :src="
                                                    imagePreviews.section_1_foto
                                                "
                                                alt="Preview"
                                                style="
                                                    max-width: 200px;
                                                    margin-top: 10px;
                                                "
                                            />
                                        </div>
                                    </div>
                                    <hr />
                                    <div class="input-block mb-3 row">
                                        <h5 class="mt-5">Section 2</h5>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Status Section 2</label
                                            >
                                            <select
                                                v-model="form.section_2"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mt-3">
                                            <label class="col-form-label"
                                                >Warna Background</label
                                            >
                                            <input
                                                class="form-control"
                                                type="color"
                                                v-model="form.section_2_bg"
                                            />
                                        </div>
                                        <div class="col-md-3 mt-3">
                                            <label for="" class="col-form-label"
                                                >Warna Text</label
                                            >
                                            <input
                                                class="form-control col-md-2"
                                                type="color"
                                                v-model="form.section_2_text"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Head 1</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.section_2_head1"
                                                placeholder="Masukkan Head 1"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Head 2</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.section_2_head2"
                                                placeholder="Masukkan Head 2"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Foto</label
                                            >
                                            <!-- <input class="form-control" type="text" v-model="form.section_2_foto"
                                                placeholder="Masukkan Link Foto" /> -->
                                            <!-- <input
                                                type="file"
                                                @change="
                                                    (e) =>
                                                        (form.section_2_foto =
                                                            e.target.files[0])
                                                "
                                                class="form-control"
                                            /> -->
                                            <input
                                                class="form-control"
                                                type="file"
                                                @change="
                                                    (e) =>
                                                        handleImagePreview(
                                                            'section_2_foto',
                                                            e
                                                        )
                                                "
                                            />
                                            <img
                                                v-if="
                                                    imagePreviews.section_2_foto
                                                "
                                                :src="
                                                    imagePreviews.section_2_foto
                                                "
                                                alt="Preview"
                                                style="
                                                    max-width: 200px;
                                                    margin-top: 10px;
                                                "
                                            />
                                        </div>
                                    </div>
                                    <hr />
                                    <div class="input-block mb-3 row">
                                        <h5 class="mt-5">Section 3</h5>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Status Section 2</label
                                            >
                                            <select
                                                v-model="form.section_3"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mt-3">
                                            <label class="col-form-label"
                                                >Warna Background</label
                                            >
                                            <input
                                                class="form-control"
                                                type="color"
                                                v-model="form.section_3_bg"
                                            />
                                        </div>
                                        <div class="col-md-3 mt-3">
                                            <label for="" class="col-form-label"
                                                >Warna Text</label
                                            >
                                            <input
                                                class="form-control col-md-2"
                                                type="color"
                                                v-model="form.section_3_text"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Head 1</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.section_3_head1"
                                                placeholder="Masukkan Head 1"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Head 2</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.section_3_head2"
                                                placeholder="Masukkan Head 2"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Foto</label
                                            >
                                            <!-- <input class="form-control" type="text" v-model="form.section_3_foto"
                                                placeholder="Masukkan Link Foto" /> -->
                                            <!-- <input
                                                type="file"
                                                @change="
                                                    (e) =>
                                                        (form.section_3_foto =
                                                            e.target.files[0])
                                                "
                                                class="form-control"
                                            /> -->
                                            <input
                                                class="form-control"
                                                type="file"
                                                @change="
                                                    (e) =>
                                                        handleImagePreview(
                                                            'section_3_foto',
                                                            e
                                                        )
                                                "
                                            />
                                            <img
                                                v-if="
                                                    imagePreviews.section_3_foto
                                                "
                                                :src="
                                                    imagePreviews.section_3_foto
                                                "
                                                alt="Preview"
                                                style="
                                                    max-width: 200px;
                                                    margin-top: 10px;
                                                "
                                            />
                                        </div>
                                    </div>
                                    <hr />
                                    <div class="input-block mb-3 row">
                                        <h5 class="mt-5">List Info</h5>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Status List Info</label
                                            >
                                            <select
                                                v-model="form.info"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 mt-3">
                                            <label class="col-form-label"
                                                >Warna Background</label
                                            >
                                            <input
                                                class="form-control"
                                                type="color"
                                                v-model="form.info_bg"
                                            />
                                        </div>
                                        <div class="col-md-3 mt-3">
                                            <label for="" class="col-form-label"
                                                >Warna Text</label
                                            >
                                            <input
                                                class="form-control col-md-2"
                                                type="color"
                                                v-model="form.info_text"
                                            />
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <label class="col-form-label"
                                                >Head Info</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.info_head"
                                                placeholder="Masukkan Head Info"
                                            />
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <label class="col-form-label"
                                                >Info 1</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.info_1"
                                                placeholder="Masukkan Info 1"
                                            />
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <label class="col-form-label"
                                                >Info 2</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.info_2"
                                                placeholder="Masukkan Info 2"
                                            />
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <label class="col-form-label"
                                                >Info 3</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.info_3"
                                                placeholder="Masukkan Info 3"
                                            />
                                        </div>
                                    </div>
                                    <hr />
                                    <div class="input-block mb-3 row">
                                        <h5 class="mt-5">Info Formulir</h5>
                                        <div class="col-md-3 mt-3">
                                            <label class="col-form-label"
                                                >Background Info</label
                                            >
                                            <input
                                                class="form-control"
                                                type="color"
                                                v-model="form.form_bg_1"
                                            />
                                        </div>
                                        <div class="col-md-3 mt-3">
                                            <label for="" class="col-form-label"
                                                >Warna Text Info</label
                                            >
                                            <input
                                                class="form-control col-md-2"
                                                type="color"
                                                v-model="form.form_text_1"
                                            />
                                        </div>
                                        <div class="col-md-3 mt-3">
                                            <label class="col-form-label"
                                                >Background Form</label
                                            >
                                            <input
                                                class="form-control"
                                                type="color"
                                                v-model="form.form_bg_2"
                                            />
                                        </div>
                                        <div class="col-md-3 mt-3">
                                            <label for="" class="col-form-label"
                                                >Warna Text Form</label
                                            >
                                            <input
                                                class="form-control col-md-2"
                                                type="color"
                                                v-model="form.form_text_2"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Judul Form</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.form_title"
                                                placeholder="Masukkan Judul Form"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Deskripsi Form</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.form_desc"
                                                placeholder="Masukkan Deskripsi Form"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Penutup 1</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.penutup_1"
                                                placeholder="Masukkan Penutup 1"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Penutup 2</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.penutup_2"
                                                placeholder="Masukkan Penutup 2"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Whatsapp</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.whatsapp"
                                                placeholder="Masukkan Nomor Whatsapp"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Nomor Telepon</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.phone"
                                                placeholder="Masukkan Nomor Telepon"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Email</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.email"
                                                placeholder="Masukkan Email"
                                            />
                                        </div>
                                    </div>
                                    <hr />
                                    <div class="input-block mb-3 row">
                                        <h5 class="mt-5">Isi Formulir</h5>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Form sapaan</label
                                            >
                                            <select
                                                v-model="form.form_sapaan"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Form panggilan</label
                                            >
                                            <select
                                                v-model="form.form_panggilan"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Form email</label
                                            >
                                            <select
                                                v-model="form.form_email"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Form tanggal lahir</label
                                            >
                                            <select
                                                v-model="form.form_tgl_lahir"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Form alamat</label
                                            >
                                            <select
                                                v-model="form.form_alamat"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Form provinsi</label
                                            >
                                            <select
                                                v-model="form.form_provinsi"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Form kabupaten</label
                                            >
                                            <select
                                                v-model="form.form_kabupaten"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Form kecamatan</label
                                            >
                                            <select
                                                v-model="form.form_kecamatan"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >{{ labels.formPekerjaan }}</label
                                            >
                                            <select
                                                v-model="form.form_pekerjaan"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Form jenis kelamin</label
                                            >
                                            <select
                                                v-model="
                                                    form.form_jenis_kelamin
                                                "
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Form agama</label
                                            >
                                            <select
                                                v-model="form.form_agama"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-12"></div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Form parameter 1</label
                                            >
                                            <select
                                                v-model="form.form_parameter_1"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label">
                                                Nama Form parameter 1
                                            </label>
                                            <input
                                                type="text"
                                                v-model="
                                                    form.nama_form_parameter_1
                                                "
                                                class="form-control col-md-2"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Form parameter 2</label
                                            >
                                            <select
                                                v-model="form.form_parameter_2"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label">
                                                Nama Form parameter 2
                                            </label>
                                            <input
                                                type="text"
                                                v-model="
                                                    form.nama_form_parameter_2
                                                "
                                                class="form-control col-md-2"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Form parameter 3</label
                                            >
                                            <select
                                                v-model="form.form_parameter_3"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label">
                                                Nama Form parameter 3
                                            </label>
                                            <input
                                                type="text"
                                                v-model="
                                                    form.nama_form_parameter_3
                                                "
                                                class="form-control col-md-2"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Form parameter 4</label
                                            >
                                            <select
                                                v-model="form.form_parameter_4"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label">
                                                Nama Form parameter 4
                                            </label>
                                            <input
                                                type="text"
                                                v-model="
                                                    form.nama_form_parameter_4
                                                "
                                                class="form-control col-md-2"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Form parameter 5</label
                                            >
                                            <select
                                                v-model="form.form_parameter_5"
                                                class="form-select col-md-2"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    Pilih Status
                                                </option>
                                                <option value="1">Aktif</option>
                                                <option value="2">
                                                    Tidak Aktif
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label">
                                                Nama Form parameter 5
                                            </label>
                                            <input
                                                type="text"
                                                v-model="
                                                    form.nama_form_parameter_5
                                                "
                                                class="form-control col-md-2"
                                            />
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <h5 class="mt-5">Info Sosmed</h5>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Facebook</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.fb"
                                                placeholder="Masukkan Link Facebook"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Instagram</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.ig"
                                                placeholder="Masukkan Link Instagram"
                                            />
                                        </div>
                                        <div class="col-md-4 mt-3">
                                            <label class="col-form-label"
                                                >Twitter</label
                                            >
                                            <input
                                                class="form-control"
                                                type="text"
                                                v-model="form.twitter"
                                                placeholder="Masukkan Link Twitter"
                                            />
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <h5 class="mt-5">Pesan</h5>
                                        <div class="col-md-6 mt-3">
                                            <label class="col-form-label"
                                                >Type Input</label
                                            >
                                            <select
                                                v-model="form.type_input"
                                                class="form-select col-md-2"
                                            >
                                                <option value="1">
                                                    Input Sekali
                                                </option>
                                                <option value="2">
                                                    Input Berulang
                                                </option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 mt-3">
                                            <label class="col-form-label"
                                                >Type Pesan</label
                                            >
                                            <select
                                                v-model="form.type_pesan"
                                                class="form-select col-md-2"
                                            >
                                                <option value="1">
                                                    Pesan Sekali
                                                </option>
                                                <option value="2">
                                                    Pesan Berulang
                                                </option>
                                            </select>
                                        </div>
                                        <ul class="mt-3">
                                            <li>
                                                *Input Sekali : landingpage
                                                hanya bisa di input satu kali
                                                dengan nomer dan email yang sama
                                                (tiap landingpage yang sama).
                                            </li>
                                            <li>
                                                *Input Berulang : Landingpage
                                                bisa di input data yang sama,
                                                dan tanggal input akan update
                                                dengan data yang baru.
                                            </li>
                                            <li>
                                                *Pesan Sekali : pesan akan
                                                terkirim hanya satu kali saat
                                                pertama input data.
                                            </li>
                                            <li>
                                                *Pesan Berulang : pesan akan
                                                selalu terkirim saat input data.
                                            </li>
                                        </ul>
                                        <div class="col-md-6 mt-3">
                                            <label for="device">Device</label>
                                            <select
                                                v-model="form.devices"
                                                class="form-select"
                                                id="device"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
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
                                        <div class="col-md-12 mt-3">
                                            <label
                                                for="message"
                                                class="col-form-label"
                                                >Pesan Balasan</label
                                            >
                                            <!-- <textarea
                                                rows="10"
                                                class="form-control"
                                                v-model="form.form_message"
                                                id="message"
                                            ></textarea> -->
                                            <textarea
                                                rows="10"
                                                class="form-control"
                                                v-model="form.form_message"
                                                id="message"
                                                ref="mainTextareaRef"
                                            ></textarea>
                                            <div class="mt-2">
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[sapaan]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[sapaan]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[panggilan]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[panggilan]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[name]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[name]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[phone]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[phone]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[email]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[email]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[alamat]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[alamat]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[tgl_lahir]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[tgl_lahir]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[category]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[category]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[provinsi]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[provinsi]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[kabupaten]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[kabupaten]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[kecamatan]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[kecamatan]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            labels.tagPekerjaan
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >{{ labels.tagPekerjaanLabel }}</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[agama]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[agama]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[parameter_1]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[parameter_1]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[parameter_2]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[parameter_2]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[parameter_3]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[parameter_3]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[parameter_4]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[parameter_4]</span
                                                >
                                                <span
                                                    class="badge bg-primary me-1"
                                                    @click="
                                                        insertAtCursorMain(
                                                            '[parameter_5]'
                                                        )
                                                    "
                                                    style="cursor: pointer"
                                                    >[parameter_5]</span
                                                >
                                            </div>
                                        </div>
                                        <div
                                            v-for="(
                                                formItem, index
                                            ) in dynamicForms"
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
                                                    <label
                                                        :for="'hari-' + index"
                                                        >H+</label
                                                    >
                                                    <input
                                                        type="number"
                                                        v-model="formItem.hari"
                                                        class="form-control"
                                                        :id="'hari-' + index"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-2">
                                                <div class="form-group mt-2">
                                                    <label :for="'jam-' + index"
                                                        >Jam</label
                                                    >
                                                    <input
                                                        type="time"
                                                        v-model="formItem.jam"
                                                        class="form-control"
                                                        :id="'jam-' + index"
                                                    />
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group mt-4">
                                                    <label
                                                        :for="
                                                            'message-' + index
                                                        "
                                                    >
                                                        <h4>Pesan</h4>
                                                    </label>
                                                    <!-- <textarea
                                                        class="form-control"
                                                        v-model="
                                                            formItem.message
                                                        "
                                                        rows="5"
                                                        :id="'message-' + index"
                                                    ></textarea> -->
                                                    <textarea
                                                        :ref="
                                                            (el) =>
                                                                setTextareaRef(
                                                                    el,
                                                                    index
                                                                )
                                                        "
                                                        class="form-control"
                                                        v-model="
                                                            formItem.message
                                                        "
                                                        rows="5"
                                                        :id="'message-' + index"
                                                    ></textarea>
                                                    <div class="mb-2">
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[sapaan]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [sapaan]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[panggilan]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [panggilan]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[name]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [name]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[phone]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [phone]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[email]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [email]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[alamat]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [alamat]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[tgl_lahir]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [tgl_lahir]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[category]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [category]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[provinsi]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [provinsi]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[kabupaten]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [kabupaten]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[kecamatan]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [kecamatan]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    labels.tagPekerjaan,
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            {{ labels.tagPekerjaanLabel }}
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[agama]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [agama]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[parameter_1]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [parameter_1]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[parameter_2]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [parameter_2]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[parameter_3]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [parameter_3]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[parameter_4]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [parameter_4]
                                                        </span>
                                                        <span
                                                            class="badge bg-primary me-1"
                                                            @click="
                                                                insertAtCursor(
                                                                    '[parameter_5]',
                                                                    index
                                                                )
                                                            "
                                                            style="
                                                                cursor: pointer;
                                                            "
                                                        >
                                                            [parameter_5]
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Tombol Tambah dan Hapus -->
                                        <div
                                            class="d-flex justify-content-end mt-3"
                                        >
                                            <button
                                                @click="tambahForm"
                                                type="button"
                                                class="btn btn-primary m-1"
                                            >
                                                <i class="fa fa-plus"></i>
                                                Tambah Pesan Berkala
                                            </button>
                                            <button
                                                @click="hapusForm"
                                                type="button"
                                                class="btn btn-danger m-1"
                                            >
                                                <i class="fa fa-trash me-1"></i>
                                                Hapus
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2 d-flex">
                                        <button
                                            type="submit"
                                            class="btn m-1 btn-primary"
                                        >
                                            Submit
                                        </button>
                                        <Link
                                            href="/landingpage"
                                            class="btn m-1 btn-secondary"
                                            >Cancel</Link
                                        >
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Guide Section -->
            <div class="row mt-4 mb-5">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-4">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4">
                            <h4 class="card-title text-primary fw-bold mb-0">
                                <i class="fas fa-magic me-2"></i>Tips Landing Page Berkonversi Tinggi
                            </h4>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">Landing page adalah ujung tombak penjualan Kamu. Pastikan tampilannya profesional dan pesannya jelas.</p>
                            
                            <div class="row g-4">
                                <!-- 1. Headline yang Menjual -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-danger">
                                            <i class="fas fa-bullhorn fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Headline Memikat</h6>
                                            <p class="small text-secondary mb-0">Gunakan Headline yang langsung menjawab masalah pelanggan. Contoh: "Solusi Cepat Turunkan Berat Badan dalam 30 Hari Tanpa Lapar."</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Visual & Video -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-primary">
                                            <i class="fab fa-youtube fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Kekuatan Visual</h6>
                                            <p class="small text-secondary mb-0">Landing page dengan video demo produk atau testimoni memiliki tingkat konversi 80% lebih tinggi daripada yang hanya berisi teks saja.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Automasi Follow-up -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-success">
                                            <i class="fas fa-paper-plane fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Otomatis Follow-up</h6>
                                            <p class="small text-secondary mb-0">Setiap pengunjung yang mengisi form akan otomatis menerima <strong>Pesan Balasan</strong> dan masuk ke alur <strong>Pesan Berkala</strong> (jika Kamu mengaturnya di bawah).</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-warning mt-4 mb-0 border-0 bg-soft-warning rounded-3">
                                <div class="d-flex">
                                    <i class="fas fa-mouse-pointer mt-1 me-3"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1 small text-warning-emphasis">Saran Penggunaan</h6>
                                        <p class="small mb-0 text-warning-emphasis">Gunakan <strong>Section 1-3</strong> untuk menjelaskan fitur unggulan atau testimoni. Jangan lupa sesuaikan warna background agar sedap dipandang mata.</p>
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

.list-number {
    list-style: decimal;
}
</style>
