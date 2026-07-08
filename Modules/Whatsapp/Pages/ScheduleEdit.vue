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
                    <h5>Buat Pesan Terjadwal</h5>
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
                        <h5>Pesan Terjadwal</h5>
                        <div class="row">
                            <input type="hidden" v-model="form.id" />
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
                                        <option value="all_categori">
                                            Semua Kategori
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
                            <div class="col-md-4 col-6">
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
                            <div class="col-md-4 col-6">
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
                            <div
                                class="col-md-4 mt-2"
                                v-if="form.type !== 'Ulang Tahun'"
                            >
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
                            <div
                                class="col-md-4 mt-2"
                                v-if="form.type !== 'Ulang Tahun'"
                            >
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
                            <div
                                class="col-md-4 mt-2"
                                v-if="form.type !== 'Ulang Tahun'"
                            >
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
                            <div
                                class="col-md-4 mt-2"
                                v-if="form.type !== 'Ulang Tahun'"
                            >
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
                            <div class="col-md-4 mt-2">
                                <div class="form-group mt-2">
                                    <label for="type">Type</label>
                                    <select
                                        v-model="form.type"
                                        class="form-select"
                                        id="type"
                                        required
                                    >
                                        <option selected disabled value="">
                                            Pilih type
                                        </option>
                                        <option value="Mingguan">
                                            Mingguan
                                        </option>
                                        <option value="Bulanan">Bulanan</option>
                                        <option value="Tahunan">Tahunan</option>
                                        <option value="Ulang Tahun">
                                            Ulang Tahun
                                        </option>
                                        <option value="Hari Besar">
                                            Hari Besar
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
                            <div
                                class="col-md-4 mt-2"
                                v-if="form.type === 'Mingguan'"
                            >
                                <div class="form-group mt-2">
                                    <label for="Hari">Hari</label>
                                    <select
                                        v-model="form.hari"
                                        class="form-select"
                                        id="Hari"
                                        required
                                    >
                                        <option selected disabled value="">
                                            Pilih Hari
                                        </option>
                                        <option
                                            v-for="hari in hariList"
                                            :key="hari"
                                            :value="hari"
                                        >
                                            {{ hari }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div
                                v-if="form.type === 'Bulanan'"
                                class="col-md-4 mt-2"
                            >
                                <div class="form-group mt-2">
                                    <label for="tanggal">Tanggal</label>
                                    <select
                                        v-model="form.tanggal"
                                        class="form-select"
                                        id="tanggal"
                                        required
                                    >
                                        <option selected disabled value="">
                                            Pilih Tanggal
                                        </option>
                                        <option
                                            v-for="tanggal in tanggalList"
                                            :key="tanggal"
                                            :value="tanggal"
                                        >
                                            {{ tanggal }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div
                                class="row col-md-8 col-12"
                                v-if="
                                    form.type === 'Tahunan' ||
                                    form.type === 'Hari Besar'
                                "
                            >
                                <div class="col-md-6 mt-2">
                                    <div class="form-group mt-2">
                                        <label for="tanggal">Tanggal</label>
                                        <select
                                            v-model="form.tanggal"
                                            class="form-select"
                                            id="tanggal"
                                            required
                                        >
                                            <option selected disabled value="">
                                                Pilih Tanggal
                                            </option>
                                            <option
                                                v-for="tanggal in tanggalList"
                                                :key="tanggal"
                                                :value="tanggal"
                                            >
                                                {{ tanggal }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 mt-2">
                                    <div class="form-group mt-2">
                                        <label for="bulan">Bulan</label>
                                        <select
                                            v-model="form.bulan"
                                            class="form-select"
                                            id="bulan"
                                            required
                                        >
                                            <option selected disabled value="">
                                                Pilih Bulan
                                            </option>
                                            <option
                                                v-for="bulan in bulanList"
                                                :key="bulan"
                                                :value="bulan"
                                            >
                                                {{ bulan }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mt-2">
                                <div class="form-group mt-2">
                                    <label for="jam">Jam</label>
                                    <select
                                        v-model="form.jam"
                                        class="form-select"
                                        id="Jam"
                                        required
                                    >
                                        <option selected disabled value="">
                                            Pilih Jam
                                        </option>
                                        <option
                                            v-for="jam in jamList"
                                            :key="jam"
                                            :value="jam"
                                        >
                                            {{ jam }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group mt-4">
                                    <img :src="previewImage" alt="" />
                                    <!-- <img :src="props.schedule.file" alt="" /> -->
                                    <input
                                        type="hidden"
                                        v-model="form.oldImage"
                                    />
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group mt-4">
                                    <label for="image">Gambar</label>
                                    <input
                                        type="file"
                                        @change="imageUpload"
                                        accept="image/*"
                                        class="form-control"
                                        id="image"
                                    />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group mt-4">
                                    <label for="message">
                                        <h4>Pesan</h4>
                                    </label>
                                    <textarea
                                        class="form-control"
                                        v-model="form.message"
                                        required
                                        rows="20"
                                        id="message"
                                    ></textarea>
                                    <div style="display: flow">
                                        <button
                                            type="button"
                                            @click="addText('[salam]')"
                                            class="btn btn-s m-1 btn-primary"
                                        >
                                            salam
                                        </button>
                                        <button
                                            type="button"
                                            @click="addText('[sapaan]')"
                                            class="btn btn-s m-1 btn-primary"
                                        >
                                            Sapaan
                                        </button>
                                        <button
                                            type="button"
                                            @click="addText('[panggilan]')"
                                            class="btn btn-s m-1 btn-primary"
                                        >
                                            panggilan
                                        </button>
                                        <button
                                            type="button"
                                            @click="addText('[nama]')"
                                            class="btn btn-s m-1 btn-primary"
                                        >
                                            nama
                                        </button>
                                        <button
                                            type="button"
                                            @click="addText('[alamat]')"
                                            class="btn btn-s m-1 btn-primary"
                                        >
                                            alamat
                                        </button>
                                        <button
                                            type="button"
                                            @click="addText('[email]')"
                                            class="btn btn-s m-1 btn-primary"
                                        >
                                            email
                                        </button>
                                        <button
                                            type="button"
                                            @click="addText('[phone]')"
                                            class="btn btn-s m-1 btn-primary"
                                        >
                                            phone
                                        </button>
                                        <button
                                            type="button"
                                            @click="addText('[bayar]')"
                                            v-if="
                                                $page.props.auth.role_id === 1
                                            "
                                            class="btn btn-s m-1 btn-danger"
                                        >
                                            bayar
                                        </button>
                                        <button
                                            type="button"
                                            @click="addText('[paket]')"
                                            v-if="
                                                $page.props.auth.role_id === 1
                                            "
                                            class="btn btn-s m-1 btn-danger"
                                        >
                                            paket
                                        </button>
                                        <button
                                            type="button"
                                            @click="addText('[produk]')"
                                            v-if="
                                                $page.props.auth.role_id === 1
                                            "
                                            class="btn btn-s m-1 btn-danger"
                                        >
                                            produk
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <h4 class="mt-5" style="margin-bottom: 0px">
                                Interval
                            </h4>
                            <div class="form-group mt-2 col-md-6 col-12">
                                <label for="interval">Interval</label>
                                <div class="input-group">
                                    <select
                                        v-model="form.interval"
                                        class="form-select"
                                        id="interval"
                                        required
                                    >
                                        <option value="" disabled selected>
                                            Pilih Interval
                                        </option>
                                        <option value="Sekali">Sekali</option>
                                        <option value="Berulang">
                                            Berulang
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div
                                class="form-group mt-2 col-md-6 col-12"
                                v-if="$page.props.auth.role_id === 1"
                            >
                                <label for="notif"
                                    >Notifikasi (Input ini hanya untuk generate
                                    pesan, tidak masuk ke dalam database)</label
                                >
                                <div class="input-group">
                                    <select
                                        v-model="form.notif"
                                        class="form-select"
                                        id="notif"
                                        @change="
                                            addText(
                                                notif.find(
                                                    (item) =>
                                                        item.notif ===
                                                        form.notif
                                                )?.content
                                            )
                                        "
                                    >
                                        <option value="" disabled selected>
                                            Pilih Notif
                                        </option>
                                        <option
                                            v-for="item in notif"
                                            :value="item.notif"
                                            :key="item.notif"
                                        >
                                            {{ item.title }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <template v-if="form.sending_mode !== 'mobile'">
                            <div class="row mt-4">
                                <div class="form-group mt-2 col-md-6 col-12">
                                    <label for="min">{{ __('Delay Minimum (detik)') }} <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input
                                            type="number"
                                            class="form-control border-end-0"
                                            v-model="form.min"
                                            required
                                            id="min"
                                        /><span class="input-group-text bg-white text-secondary">{{ __('detik') }}</span>
                                    </div>
                                </div>
                                <div class="form-group mt-2 col-md-6 col-12">
                                    <label for="max">{{ __('Delay Maksimum (detik)') }} <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input
                                            type="number"
                                            class="form-control border-end-0"
                                            v-model="form.max"
                                            required
                                            id="max"
                                        /><span class="input-group-text bg-white text-secondary">{{ __('detik') }}</span>
                                    </div>
                                </div>
                            </div>
                            </template>

                            <!-- Info Mobile Agent -->
                            <div v-if="form.sending_mode === 'mobile'" class="mt-3">
                                <div class="alert alert-info border-0 bg-soft-info rounded-3 mb-0 py-2">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-mobile-alt mt-1 me-2 text-info"></i>
                                        <div>
                                            <strong class="small">{{ __('Mode Mobile Agent') }}</strong>
                                            <p class="small mb-0 mt-1">{{ __('Delay dikelola langsung oleh aplikasi Mobile Agent di HP Anda.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-start ms-4 mb-3">
                        <Link :href="`/crm/schedule`" class="btn btn-secondary">
                            Kembali
                        </Link>
                        &nbsp; &nbsp;
                        <button type="submit" class="btn btn-success">
                            <!-- Buat {{ $t('Schedules Message') }} -->
                            Buat Pesan Terjadwal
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
                                <i class="fas fa-calendar-alt me-2"></i>Panduan Pesan Terjadwal
                            </h4>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">Pesan terjadwal membantu Kamu mengirimkan informasi rutin secara otomatis tanpa perlu mengetik ulang setiap saat.</p>
                            
                            <div class="row g-4">
                                <!-- 1. Pengingat Ulang Tahun -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-danger">
                                            <i class="fas fa-birthday-cake fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Ulang Tahun Otomatis</h6>
                                            <p class="small text-secondary mb-0">Atur pesan ucapan selamat ulang tahun sekali saja. Sistem akan otomatis mengirimkannya kepada kontak yang berulang tahun setiap tahunnya.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Laporan & Rutinitas -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-primary">
                                            <i class="fas fa-calendar-check fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Laporan & Rutinitas</h6>
                                            <p class="small text-secondary mb-0">Gunakan tipe <strong>Mingguan</strong> atau <strong>Bulanan</strong> untuk mengirimkan laporan rutin, pengingat iuran, atau jadwal meeting berkala.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Hari Besar & Promo -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-success">
                                            <i class="fas fa-mosque fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Hari Besar & Promo</h6>
                                            <p class="small text-secondary mb-0">Siapkan pesan jauh-jauh hari untuk hari besar seperti Idul Fitri, Natal, atau promo tanggal kembar (1.1, 2.2, dst).</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-warning mt-4 mb-0 border-0 bg-soft-warning rounded-3">
                                <div class="d-flex">
                                    <i class="fas fa-clock mt-1 me-3 text-warning"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1 small text-warning-emphasis">Saran Pengaturan</h6>
                                        <p class="small mb-0 text-warning-emphasis">Gunakan <strong>Interval Berulang</strong> jika ingin pesan dikirim setiap periode tersebut. Gunakan <strong>Sekali</strong> jika hanya untuk satu kali kirim saja.</p>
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
    schedule: {
        type: Object,
        default: () => {},
    },
    notif: {
        type: Object,
        default: () => {},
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

const hariList = [
    "Senin",
    "Selasa",
    "Rabu",
    "Kamis",
    "Jumat",
    "Sabtu",
    "Minggu",
];
const jamList = Array.from(
    { length: 24 },
    (_, i) => i.toString().padStart(2, "0") + ":00"
);
const tanggalList = Array.from({ length: 31 }, (_, i) => i + 1);
const bulanList = [
    "Januari",
    "Februari",
    "Maret",
    "April",
    "Mei",
    "Juni",
    "Juli",
    "Agustus",
    "September",
    "Oktober",
    "November",
    "Desember",
];

const form = useForm({
    id: props.schedule.id || "",
    category: props.schedule.target || "",
    message: props.schedule.message || "",
    notif: props.notif.notif || "",
    type: props.schedule.type || "",
    min: 5,
    max: 10,
    device: props.schedule.device_id || "",
    interval: props.schedule.interval || "",
    hari: props.schedule.run_at || "",
    jam: props.schedule.jam || "",
    tanggal: props.schedule.run_at || "",
    bulan: "",
    oldImage: props.schedule.file || "",
    image: "",
    agama: props.schedule.agama || "",
    jenis_kelamin: props.schedule.jenis_kelamin || "",
    pekerjaan: props.schedule.pekerjaan || "",
    provinsi: props.schedule.provinsi || "",
    kabupaten: props.schedule.kabupaten || "",
    kecamatan: props.schedule.kecamatan || "",
    sending_mode: props.schedule.sending_mode || "cloud",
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

const previewImage = ref(props.schedule.file || "");

if (form.type === "Tahunan" || form.type === "Hari Besar") {
    const cleanedRunAt = (props.schedule.run_at || "").trim();
    const [bulan, tanggal] = cleanedRunAt.split("-");
    // console.log('Initial bulan:', bulan, 'Initial tanggal:', tanggal);
    form.bulan = bulan || "";
    form.tanggal = tanggal || "";
}

watch(
    () => props.schedule.run_at,
    (newRunAt) => {
        const cleanedRunAt = (newRunAt || "").trim();
        const [bulan, tanggal] = cleanedRunAt.split("-");
        // console.log('Updated bulan:', bulan, 'Updated tanggal:', tanggal);
        form.bulan = bulan || "";
        form.tanggal = tanggal || "";
    }
);

function imageUpload(event) {
    const file = event.target.files[0]; // pakai event, bukan e
    if (file && file.type.startsWith("image/")) {
        form.image = file; // langsung assign file
        previewImage.value = URL.createObjectURL(file);
        // console.log("File gambar valid:", file);
    } else {
        alert("Hanya file gambar yang diperbolehkan.");
        event.target.value = ""; // reset input
    }
}

function addText(text) {
    form.message += text;
}

const submitForm = () => {
    form.post("/crm/schedule/store", {
        onSuccess: () => {
            Swal.fire({
                title: "Berhasil!",
                text: "Pesan berhasil diubah",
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

// bersihkan form
const resetForm = () => {
    form.category = "";
    form.message = "";
    form.type = "";
    form.min = 5;
    form.max = 10;
    form.device = "";
    form.interval = "";
    form.hari = "";
    form.jam = "";
    form.tanggal = "";
    form.bulan = "";
    form.image = null;
};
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

.btn-s {
    padding: 4px 8px;
}
</style>
