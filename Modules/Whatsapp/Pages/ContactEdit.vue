<script setup>
import { ref, onMounted, computed, watch } from "vue";
import { Inertia } from "@inertiajs/inertia";
import { Link, useForm, usePage } from "@inertiajs/vue3";

const __ = (key) => {
    const translations = usePage().props.translations || {};
    return translations[key] || key;
};

const isLoading = ref(false);

const props = defineProps({
    contact: {
        type: Object,
        default: {},
    },
    provinsi: {
        type: Array,
        default: [],
    },
    kabupaten: {
        type: Array,
        default: [],
    },
    kecamatan: {
        type: Array,
        default: [],
    },
    category: {
        type: Array,
        default: [],
    },
});

onMounted(() => {
    Inertia.on("start", () => {
        isLoading.value = true;
    });
    Inertia.on("finish", () => {
        isLoading.value = false;
    });
});

const form = useForm({
    id: props.contact?.id || "",
    sapaan: props.contact?.sapaan || "",
    panggilan: props.contact?.panggilan || "",
    name: props.contact?.name || "",
    phone: props.contact?.phone || "",
    email: props.contact?.email || "",
    alamat: props.contact?.alamat || "",
    category: props.contact?.category || "",
    tgl_lahir: props.contact?.tgl_lahir || "",
    provinsi: props.contact?.provinsi || "",
    kabupaten: props.contact?.kabupaten || "",
    kecamatan: props.contact?.kecamatan || "",
    agama: props.contact?.agama || "",
    jenis_kelamin: props.contact?.jenis_kelamin || "",
    pekerjaan: props.contact?.pekerjaan || "",
    parameter_1: props.contact?.parameter_1 || "",
    parameter_2: props.contact?.parameter_2 || "",
    parameter_3: props.contact?.parameter_3 || "",
    parameter_4: props.contact?.parameter_4 || "",
    parameter_5: props.contact?.parameter_5 || "",
});

const filteredKabupaten = computed(() => {
    return props.kabupaten.filter((item) => item.province_id === form.provinsi);
});

const filteredKecamatan = computed(() => {
    return props.kecamatan.filter((item) => item.regency_id === form.kabupaten);
});

watch(
    () => form.provinsi,
    (newValue) => {
        form.kabupaten = ""; // Reset kabupaten saat provinsi berubah
        form.kecamatan = ""; // Reset kecamatan juga
    }
);

watch(
    () => form.kabupaten,
    (newValue) => {
        form.kecamatan = ""; // Reset kecamatan saat kabupaten berubah
    }
);

const day = ref("");
const month = ref("");
const year = ref("");

// daftar tahun
const currentYear = new Date().getFullYear();
const years = Array.from(
    { length: currentYear - 1899 },
    (_, i) => currentYear - i
);

onMounted(() => {
    if (form.tgl_lahir) {
        const [y, m, d] = form.tgl_lahir.split("-");
        year.value = y;
        month.value = m;
        day.value = d;
    }
});

// update otomatis form.tgl_lahir saat user pilih ulang
watch([day, month, year], () => {
    if (day.value && month.value && year.value) {
        form.tgl_lahir = `${year.value}-${month.value}-${day.value}`;
    } else {
        form.tgl_lahir = "";
    }
});

const submitForm = () => {
    form.post("/crm/contact/store", {
        onSuccess: () => {
            Swal.fire({
                title: __("Berhasil!"),
                text: __("Kontak berhasil diubah"),
                icon: "success",
                confirmButtonText: "OK",
            }).then(() => {
                resetForm();
            });
        },
        onError: (errors) => {
            Swal.fire({
                title: "Error!",
                text: errors.response.data.message,
                icon: "error",
                confirmButtonText: "OK",
            });
        },
    });
};

function resetForm() {
    form.sapaan = "";
    form.panggilan = "";
    form.name = "";
    form.phone = "";
    form.email = "";
    form.alamat = "";
    form.category = "";
    form.tgl_lahir = "";
}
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
                    <h5>{{ __('Edit Kontak') }}</h5>
                </div>
            </div>
            <!-- /Page Header -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('Edit Kontak') }}</h5>
                        </div>
                        <div class="card-body row">
                            <form @submit.prevent="submitForm">
                                <div>
                                    <input type="hidden" v-model="form.id" />
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Sapaan') }}</label
                                        >
                                        <div class="col-md-4">
                                            <select
                                                class="form-select"
                                                v-model="form.sapaan"
                                            >
                                                <option
                                                    selected
                                                    disabled
                                                    value=""
                                                >
                                                    {{ __('Pilih Sapaan') }}
                                                </option>
                                                <option value="Pak" key="Pak">
                                                    Pak
                                                </option>
                                                <option value="Bu" key="Bu">
                                                    Bu
                                                </option>
                                                <option value="Mas" key="Mas">
                                                    Mas
                                                </option>
                                                <option value="Mbak" key="Mbak">
                                                    Mbak
                                                </option>
                                                <option value="Kak" key="Kak">
                                                    Kak
                                                </option>
                                            </select>
                                        </div>
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Sapaan Baru (Jika Belum Ada)') }}</label
                                        >
                                        <div class="col-md-4">
                                            <input
                                                class="form-control"
                                                :placeholder="__('Sapaan')"
                                                type="text"
                                                v-model="form.sapaan"
                                            />
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Nama Panggilan') }}</label
                                        >
                                        <div class="col-md-4">
                                            <input
                                                class="form-control"
                                                :placeholder="__('Panggilan')"
                                                type="text"
                                                v-model="form.panggilan"
                                            />
                                        </div>
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Nama Lengkap') }}</label
                                        >
                                        <div class="col-md-4">
                                            <input
                                                class="form-control"
                                                :placeholder="__('Nama')"
                                                type="text"
                                                required
                                                v-model="form.name"
                                            />
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Nomor WA') }}</label
                                        >
                                        <div class="col-md-4">
                                            <input
                                                class="form-control"
                                                :placeholder="__('Nomor Whatsapp')"
                                                type="text"
                                                required
                                                v-model="form.phone"
                                            />
                                        </div>
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Email') }}</label
                                        >
                                        <div class="col-md-4">
                                            <input
                                                class="form-control"
                                                :placeholder="__('Email')"
                                                type="mail"
                                                v-model="form.email"
                                            />
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Tanggal Lahir') }}</label
                                        >
                                        <div class="col-md-4 row me-2 pe-0">
                                            <div class="col-4">
                                                <select
                                                    class="form-select"
                                                    v-model="day"
                                                >
                                                    <option value="">
                                                        {{ __('Tanggal') }}
                                                    </option>
                                                    <option
                                                        v-for="i in 31"
                                                        :key="i"
                                                        :value="
                                                            String(i).padStart(
                                                                2,
                                                                '0'
                                                            )
                                                        "
                                                    >
                                                        {{ i }}
                                                    </option>
                                                </select>
                                            </div>
                                            <!-- Bulan -->
                                            <div class="col-4">
                                                <select
                                                    class="form-select"
                                                    v-model="month"
                                                >
                                                    <option value="">
                                                        {{ __('Bulan') }}
                                                    </option>
                                                    <option
                                                        v-for="i in 12"
                                                        :key="i"
                                                        :value="
                                                            String(i).padStart(
                                                                2,
                                                                '0'
                                                            )
                                                        "
                                                    >
                                                        {{ i }}
                                                    </option>
                                                </select>
                                            </div>
                                            <!-- Tahun -->
                                            <div class="col-4 pe-0">
                                                <select
                                                    class="form-select"
                                                    v-model="year"
                                                >
                                                    <option value="">
                                                        {{ __('Tahun') }}
                                                    </option>
                                                    <option
                                                        v-for="i in years"
                                                        :key="i"
                                                        :value="i"
                                                    >
                                                        {{ i }}
                                                    </option>
                                                </select>
                                            </div>
                                            <input
                                                type="hidden"
                                                name="tgl_lahir"
                                                v-model="form.tgl_lahir"
                                            />
                                        </div>
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Pekerjaan') }}</label
                                        >
                                        <div class="col-md-4">
                                            <input
                                                class="form-control"
                                                :placeholder="__('Pekerjaan')"
                                                type="text"
                                                v-model="form.pekerjaan"
                                            />
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Jenis Kelamin') }}</label
                                        >
                                        <div class="col-md-4">
                                            <select
                                                class="form-select"
                                                v-model="form.jenis_kelamin"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    {{ __('Pilih Jenis Kelamin') }}
                                                </option>
                                                <option value="Laki-laki">
                                                    {{ __('Laki-laki') }}
                                                </option>
                                                <option value="Perempuan">
                                                    {{ __('Perempuan') }}
                                                </option>
                                            </select>
                                        </div>
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Agama') }}</label
                                        >
                                        <div class="col-md-4">
                                            <select
                                                class="form-select"
                                                v-model="form.agama"
                                            >
                                                <option
                                                    value=""
                                                    disabled
                                                    selected
                                                >
                                                    {{ __('Pilih Agama') }}
                                                </option>
                                                <option value="Islam">
                                                    {{ __('Islam') }}
                                                </option>
                                                <option value="Kristen">
                                                    {{ __('Kristen') }}
                                                </option>
                                                <option value="Katolik">
                                                    {{ __('Katolik') }}
                                                </option>
                                                <option value="Hindu">
                                                    {{ __('Hindu') }}
                                                </option>
                                                <option value="Budha">
                                                    {{ __('Budha') }}
                                                </option>
                                                <option value="Konghucu">
                                                    {{ __('Konghucu') }}
                                                </option>
                                                <option value="Lainnya">
                                                    {{ __('Kepercayaan Lainnya') }}
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Kategori') }}</label
                                        >
                                        <div class="col-md-4">
                                            <select
                                                class="form-select"
                                                v-model="form.category"
                                            >
                                                <option
                                                    selected
                                                    disabled
                                                    value=""
                                                >
                                                    {{ __('Pilih Kategori') }}
                                                </option>
                                                <option
                                                    v-for="item in props.category"
                                                    :value="item.category"
                                                    :key="item.category"
                                                >
                                                    {{ item.category }}
                                                </option>
                                            </select>
                                        </div>
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Kategori Baru (Jika Belum Ada)') }}</label
                                        >
                                        <div class="col-md-4">
                                            <input
                                                class="form-control"
                                                :placeholder="__('Kategori')"
                                                type="text"
                                                v-model="form.category"
                                            />
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Provinsi') }}</label
                                        >
                                        <div class="col-md-4">
                                            <select
                                                class="form-select"
                                                v-model="form.provinsi"
                                            >
                                                <option
                                                    selected
                                                    disabled
                                                    value=""
                                                >
                                                    {{ __('Pilih Provinsi') }}
                                                </option>
                                                <option
                                                    v-for="item in props.provinsi"
                                                    :value="item.id"
                                                    :key="item.name"
                                                >
                                                    {{ item.name }}
                                                </option>
                                            </select>
                                        </div>
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Kabupaten / Kota') }}</label
                                        >
                                        <div class="col-md-4">
                                            <select
                                                class="form-select"
                                                v-model="form.kabupaten"
                                            >
                                                <option
                                                    selected
                                                    disabled
                                                    value=""
                                                >
                                                    {{ __('Pilih Kabupaten / Kota') }}
                                                </option>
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
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >{{ __('kecamatan') }}</label
                                        >
                                        <div class="col-md-4">
                                            <select
                                                class="form-select"
                                                v-model="form.kecamatan"
                                            >
                                                <option
                                                    selected
                                                    disabled
                                                    value=""
                                                >
                                                    {{ __('Pilih Kecamatan') }}
                                                </option>
                                                <option
                                                    v-for="item in filteredKecamatan"
                                                    :value="item.id"
                                                    :key="item.id"
                                                >
                                                    {{ item.name }}
                                                </option>
                                            </select>
                                        </div>
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Alamat') }}</label
                                        >
                                        <div class="col-md-4">
                                            <input
                                                class="form-control"
                                                :placeholder="__('Alamat')"
                                                type="text"
                                                v-model="form.alamat"
                                            />
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Parameter 1') }}</label
                                        >
                                        <div class="col-md-4">
                                            <input
                                                class="form-control"
                                                :placeholder="__('Parameter 1')"
                                                type="text"
                                                v-model="form.parameter_1"
                                            />
                                        </div>
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Parameter 2') }}</label
                                        >
                                        <div class="col-md-4">
                                            <input
                                                class="form-control"
                                                :placeholder="__('Parameter 2')"
                                                type="text"
                                                v-model="form.parameter_2"
                                            />
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Parameter 3') }}</label
                                        >
                                        <div class="col-md-4">
                                            <input
                                                class="form-control"
                                                :placeholder="__('Parameter 3')"
                                                type="text"
                                                v-model="form.parameter_3"
                                            />
                                        </div>
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Parameter 4') }}</label
                                        >
                                        <div class="col-md-4">
                                            <input
                                                class="form-control"
                                                :placeholder="__('Parameter 4')"
                                                type="text"
                                                v-model="form.parameter_4"
                                            />
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >{{ __('Parameter 5') }}</label
                                        >
                                        <div class="col-md-4">
                                            <input
                                                class="form-control"
                                                :placeholder="__('Parameter 5')"
                                                type="text"
                                                v-model="form.parameter_5"
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div class="input-block mb-3 row">
                                    <div class="col-md-10 offset-md-2">
                                        <button
                                            type="submit"
                                            class="btn m-1 btn-primary"
                                        >
                                            {{ __('Submit') }}
                                        </button>
                                        <Link
                                            href="/crm/contact"
                                            class="btn m-1 btn-secondary"
                                            >{{ __('Cancel') }}</Link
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
                                <i class="fas fa-address-card me-2"></i>{{ __('Panduan Pengelolaan Kontak') }}
                            </h4>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">{{ __('Gunakan data kontak yang lengkap untuk meningkatkan kualitas interaksi dan personalisasi pesan Kamu.') }}</p>
                            
                            <div class="row g-4">
                                <!-- 1. Sapaan & Panggilan -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-primary">
                                            <i class="fas fa-user-check fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Sapaan & Panggilan') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Gunakan sapaan (Pak/Bu) dan panggilan untuk membuat pesan Blast terasa lebih personal dan akrab bagi penerima.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Parameter Khusus -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-success">
                                            <i class="fas fa-tags fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Parameter Khusus') }}</h6>
                                            <p class="small text-secondary mb-0" v-html="__('Gunakan &lt;strong&gt;Parameter 1-5&lt;/strong&gt; untuk menyimpan data unik pelanggan, seperti Nomor Invoice, Nama Produk, atau Jatuh Tempo.')"></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Keamanan Data -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-info">
                                            <i class="fas fa-shield-alt fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Keamanan Data') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Semua data kontak Kamu tersimpan dengan aman dan terenkripsi. Kami tidak akan pernah menyebarkan data pelanggan Kamu.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info mt-4 mb-0 border-0 bg-soft-info rounded-3">
                                <div class="d-flex">
                                    <i class="fas fa-info-circle mt-1 me-3"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1 small text-info-emphasis">{{ __('Penting') }}</h6>
                                        <p class="small mb-0 text-info-emphasis" v-html="__('Memiliki data yang rapi akan memudahkan Kamu dalam melakukan segmentasi pasar saat melakukan &lt;strong&gt;Broadcast/Blast&lt;/strong&gt;.')"></p>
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
</style>
