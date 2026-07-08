<script setup>
import { ref, onMounted, computed, watch } from "vue";
import { Inertia } from "@inertiajs/inertia";
import { Link, useForm, usePage } from "@inertiajs/vue3";

const __ = (key) => {
    const translations = usePage().props.translations || {};
    return translations[key] || key;
};

const isLoading = ref(false);

onMounted(() => {
    Inertia.on("start", () => {
        isLoading.value = true;
    });
    Inertia.on("finish", () => {
        isLoading.value = false;
    });
});

const props = defineProps({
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
    category: {
        type: Array, // Ubah dari Object ke Array
        default: [],
    },
});

// console.log(props);

const selectedMethod = ref("");

const form = useForm({
    sapaan: "",
    panggilan: "",
    name: "",
    phone: "",
    email: "",
    alamat: "",
    category: "",
    tgl_lahir: "",
    file: null,
    provinsi: "",
    kabupaten: "",
    kecamatan: "",
    pekerjaan: "",
    jenis_kelamin: "",
    agama: "",
    parameter_1: "",
    parameter_2: "",
    parameter_3: "",
    parameter_4: "",
    parameter_5: "",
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

watch(
    () => form.kabupaten,
    (newValue) => {
        form.kecamatan = "";
    }
);

const day = ref("");
const month = ref("");
const year = ref("");

const currentYear = new Date().getFullYear();
const years = Array.from(
    { length: currentYear - 1899 },
    (_, i) => currentYear - i
);

// gabungkan ke format YYYY-MM-DD setiap kali berubah
watch([day, month, year], () => {
    if (day.value && month.value && year.value) {
        form.tgl_lahir = `${year.value}-${month.value}-${day.value}`;
    } else {
        form.tgl_lahir = "";
    }
});

function handleFileUpload(event) {
    form.file = event.target.files[0]; // Ambil file dari input
}

const submitForm = () => {
    form.post("/crm/contact/store", {
        forceFormData: true,
        onSuccess: () => {
            Swal.fire({
                title: __("Berhasil!"),
                text: __("Kontak berhasil dibuat"),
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
    form.file = null;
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
                    <h5>{{ __('Tambah Kontak') }}</h5>
                </div>
            </div>
            <!-- /Page Header -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">{{ __('Tambah Kontak') }}</h5>
                        </div>
                        <div class="card-body row">
                            <div class="input-block mb-3 row">
                                <label class="col-form-label col-md-2"
                                    >{{ __('Metode') }}</label
                                >
                                &nbsp;
                                <div class="col-md-4 col-12">
                                    <select
                                        class="form-select"
                                        v-model="selectedMethod"
                                    >
                                        <option disabled value="">
                                            {{ __('Pilih Metode') }}
                                        </option>
                                        <option value="file">
                                            {{ __('Upload File') }}
                                        </option>
                                        <option value="manual">{{ __('Manual') }}</option>
                                    </select>
                                </div>
                            </div>
                            <form @submit.prevent="submitForm">
                                <div
                                    v-if="selectedMethod === 'file'"
                                    class="input-block mb-3 row"
                                >
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >{{ __('File Input') }}</label
                                        >
                                        <div class="col-md-4">
                                            <input
                                                class="form-control"
                                                @change="handleFileUpload"
                                                type="file"
                                            />
                                            <a href="/kontak_new.xlsx" download
                                                >{{ __('Contoh File') }}</a
                                            >
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label
                                            class="col-form-label col-md-2"
                                        ></label>
                                        <div class="col-md-10">
                                            <p>{{ __('Peringatan') }}</p>
                                            <ul>
                                                <li class="list-number">
                                                    {{ __('Tidak boleh merubah isi kolom yang ada di baris nomor 1 (satu)') }}
                                                </li>
                                                <li class="list-number">
                                                    {{ __('Tidah boleh merubah tatanan urutan kolom mulai dari A-N Harus tetap mengikuti kolom (A) isi sapaan (B) isi panggilan (C) isi name (D) isi phone (E) isi Email dan seterusnya') }}
                                                </li>
                                                <li class="list-number">
                                                    {{ __('Bagian Kolom yang wajib di isi adalah kolom C, D, H yang lainnya boleh di kosongin kalau tidak tau') }}
                                                </li>
                                                <li class="list-number">
                                                    {{ __('Kolom yang sangat dianjurkan untuk diisi adalah kolom A & B') }}
                                                </li>
                                                <li class="list-number">
                                                    {{ __('Pastikan dalam menyusun datanya harus sesuai dengan Format excel ini agar saat proses Upload tidak ERROR') }}
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="selectedMethod === 'manual'">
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
                                                <option value="Pak">Pak</option>
                                                <option value="Bu">Bu</option>
                                                <option value="Mas">Mas</option>
                                                <option value="Mbak">
                                                    Mbak
                                                </option>
                                                <option value="Kak">Kak</option>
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
                                                :placeholder="__('Nama Panggilan')"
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
                                                :placeholder="__('Nama Lengkap')"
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
                            <p class="text-muted mb-4">{{ __('Mengonstruksi database kontak yang rapi adalah kunci sukses automasi WhatsApp kamu.') }}</p>
                            
                            <div class="row g-4">
                                <!-- 1. Keunggulan Upload File -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-success">
                                            <i class="fas fa-file-excel fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Impor Massal (Excel)') }}</h6>
                                            <p class="small text-secondary mb-0" v-html="__('Gunakan metode &lt;strong&gt;Upload File&lt;/strong&gt; jika kamu memiliki ribuan data. Pastikan format kolom sesuai dengan contoh untuk menghindari error saat sistem membaca data.')"></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Sapaan & Panggilan -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-primary">
                                            <i class="fas fa-user-check fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Sapaan & Panggilan') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Isi kolom sapaan (Pak/Bu/Mas) dan nama panggilan. Data ini sangat berguna saat kamu mengirim pesan Blast agar terdengar sangat akrab dan personal.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Parameter Custom -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-warning">
                                            <i class="fas fa-tags fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Parameter Khusus') }}</h6>
                                            <p class="small text-secondary mb-0" v-html="__('Gunakan &lt;strong&gt;Parameter 1-5&lt;/strong&gt; untuk menyimpan data unik lainnya, seperti nomor invoice, nama produk yang dibeli, atau jumlah tagihan pelanggan.')"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-success mt-4 mb-0 border-0 bg-soft-success rounded-3">
                                <div class="d-flex">
                                    <i class="fas fa-shield-alt mt-1 me-3"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1 small text-success-emphasis">{{ __('Keamanan Data') }}</h6>
                                        <p class="small mb-0 text-success-emphasis">{{ __('Semua data kontak yang kamu upload dienkripsi dengan aman dan hanya bisa diakses melalui akun kamu saja.') }}</p>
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
