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
                    <h5>{{ __('Buat Pesan Terjadwal') }}</h5>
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
                        <h5>{{ __('Pesan Terjadwal') }}</h5>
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
                                    <label for="category">{{ labels.categoryLabel }}</label>
                                    <select
                                        class="form-select"
                                        v-model="form.category"
                                        id="category"
                                        required
                                    >
                                        <option selected disabled value="">
                                            {{ __('Pilih Kategori') }}
                                        </option>
                                        <option value="all_categori">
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
                                    <label for="type">{{ __('Type') }}</label>
                                    <select
                                        v-model="form.type"
                                        class="form-select"
                                        id="type"
                                        required
                                    >
                                        <option selected disabled value="">
                                            {{ __('Pilih type') }}
                                        </option>
                                        <option value="Mingguan">
                                            {{ __('Mingguan') }}
                                        </option>
                                        <option value="Bulanan">{{ __('Bulanan') }}</option>
                                        <option value="Tahunan">{{ __('Tahunan') }}</option>
                                        <option value="Ulang Tahun">
                                            {{ __('Ulang Tahun') }}
                                        </option>
                                        <option value="Hari Besar">
                                            {{ __('Hari Besar') }}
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
                                class="col-md-4 col-6 mt-2"
                                v-if="form.type !== 'Ulang Tahun'"
                            >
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
                            <div
                                class="col-md-4 col-6 mt-2"
                                v-if="form.type !== 'Ulang Tahun'"
                            >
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
                            <div
                                class="col-md-4 mt-2"
                                v-if="form.type !== 'Ulang Tahun'"
                            >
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
                            <div
                                class="col-md-4 mt-2"
                                v-if="form.type !== 'Ulang Tahun'"
                            >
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
                            <div
                                class="col-md-4 mt-2"
                                v-if="form.type !== 'Ulang Tahun'"
                            >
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
                            <div
                                class="col-md-4 mt-2"
                                v-if="form.type !== 'Ulang Tahun'"
                            >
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
                                class="col-md-4 mt-2"
                                v-if="form.type === 'Mingguan'"
                            >
                                <div class="form-group mt-2">
                                    <label for="Hari">{{ __('Hari') }}</label>
                                    <select
                                        v-model="form.hari"
                                        class="form-select"
                                        id="Hari"
                                        required
                                    >
                                        <option selected disabled value="">
                                            {{ __('Pilih Hari') }}
                                        </option>
                                        <option
                                            v-for="hari in hariList"
                                            :key="hari"
                                            :value="hari"
                                        >
                                            {{ __(hari) }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div
                                v-if="form.type === 'Bulanan'"
                                class="col-md-4 mt-2"
                            >
                                <div class="form-group mt-2">
                                    <label for="tanggal">{{ __('Tanggal') }}</label>
                                    <select
                                        v-model="form.tanggal"
                                        class="form-select"
                                        id="tanggal"
                                        required
                                    >
                                        <option selected disabled value="">
                                            {{ __('Pilih Tanggal') }}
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
                                        <label for="tanggal">{{ __('Tanggal') }}</label>
                                        <select
                                            v-model="form.tanggal"
                                            class="form-select"
                                            id="tanggal"
                                            required
                                        >
                                            <option selected disabled value="">
                                                {{ __('Pilih Tanggal') }}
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
                                        <label for="bulan">{{ __('Bulan') }}</label>
                                        <select
                                            v-model="form.bulan"
                                            class="form-select"
                                            id="bulan"
                                            required
                                        >
                                            <option selected disabled value="">
                                                {{ __('Pilih Bulan') }}
                                            </option>
                                            <option
                                                v-for="bulan in bulanList"
                                                :key="bulan"
                                                :value="bulan"
                                            >
                                                {{ __(bulan) }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mt-2">
                                <div class="form-group mt-2">
                                    <label for="jam">{{ __('Jam') }}</label>
                                    <select
                                        v-model="form.jam"
                                        class="form-select"
                                        id="Jam"
                                        required
                                    >
                                        <option selected disabled value="">
                                            {{ __('Pilih Jam') }}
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
                            <div class="col-md-8 mt-2">
                                <div class="form-group mt-2">
                                    <label for="image">{{ __('Gambar') }}</label>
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
                                        <h4>{{ __('Pesan') }}</h4>
                                    </label>
                                    <textarea
                                        class="form-control"
                                        v-model="form.message"
                                        required
                                        rows="20"
                                        id="message"
                                    ></textarea>
                                    <div class="mt-2 text-end">
                                        <TemplateSelector @selected="onTemplateSelected" />
                                    </div>
                                    <div class="mt-2 text-start">
                                        <button type="button" @click="addText('[name]')" class="btn btn-xs btn-outline-info me-1 mb-1">+ Nama</button>
                                        <button type="button" @click="addText('[phone]')" class="btn btn-xs btn-outline-info me-1 mb-1">+ Nomor</button>
                                        <button type="button" @click="addText('[kota]')" class="btn btn-xs btn-outline-info me-1 mb-1">+ Kota</button>
                                        <button type="button" @click="addText('[provinsi]')" class="btn btn-xs btn-outline-info me-1 mb-1">+ Provinsi</button>
                                        <button type="button" @click="addText('[kecamatan]')" class="btn btn-xs btn-outline-info me-1 mb-1">+ Kecamatan</button>
                                        <button type="button" @click="addText('[salam]')" class="btn btn-xs btn-outline-info me-1 mb-1">+ Salam Waktu</button>
                                        <button type="button" @click="addText(labels.spintaxPekerjaanTag)" class="btn btn-xs btn-outline-info me-1 mb-1">+ {{ labels.spintaxPekerjaan }}</button>
                                        <button type="button" @click="addText('[agama]')" class="btn btn-xs btn-outline-info me-1 mb-1">+ Agama</button>
                                    </div>
                                </div>
                            </div>
                            <h4 class="mt-5" style="margin-bottom: 0px">
                                {{ __('Interval') }}
                            </h4>
                            <div class="form-group mt-2 col-md-6 col-12">
                                <label for="interval">{{ __('Interval') }}</label>
                                <div class="input-group">
                                    <select
                                        v-model="form.interval"
                                        class="form-select"
                                        id="interval"
                                        required
                                    >
                                        <option value="" disabled selected>
                                            {{ __('Pilih Interval') }}
                                        </option>
                                        <option value="Sekali">{{ __('Sekali') }}</option>
                                        <option value="Berulang">
                                            {{ __('Berulang') }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div
                                class="form-group mt-2 col-md-6 col-12"
                                v-if="$page.props.auth.role_id === 1"
                            >
                                <label for="notif"
                                    >{{ __('Notifikasi (Input ini hanya untuk generate pesan, tidak masuk ke dalam database)') }}</label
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
                                            {{ __('Pilih Notif') }}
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
                            {{ __('Kembali') }}
                        </Link>
                        &nbsp; &nbsp;
                        <button type="submit" class="btn btn-success">
                            {{ __('Buat Pesan Terjadwal') }}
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
                                <i class="fas fa-calendar-check me-2"></i>{{ __('Panduan Pesan Terjadwal') }}
                            </h4>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">{{ labels.introDesc }}</p>
                            
                            <div class="row g-4">
                                <!-- 1. Ulang Tahun -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-danger">
                                            <i class="fas fa-birthday-cake fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Otomatis Ulang Tahun') }}</h6>
                                            <p class="small text-secondary mb-0">{{ labels.birthdayDesc }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Pesan Berulang -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-primary">
                                            <i class="fas fa-sync-alt fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Laporan Berulang') }}</h6>
                                            <p class="small text-secondary mb-0">{{ labels.repeatingDesc }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Hari Besar -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-success">
                                            <i class="fas fa-mosque fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Momen Hari Besar') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Siapkan pesan ucapan Hari Raya jauh-jauh hari. Sistem akan mengirimkannya tepat waktu meskipun kamu sedang berlibur.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info mt-4 mb-0 border-0 bg-soft-info rounded-3">
                                <div class="d-flex">
                                    <i class="fas fa-info-circle mt-1 me-3"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1 small text-info-emphasis">{{ __('Tips Efisiensi') }}</h6>
                                        <p class="small mb-0 text-info-emphasis" v-html="__('Pastikan &lt;strong&gt;Device&lt;/strong&gt; yang kamu pilih selalu dalam keadaan online saat waktu pengiriman tiba agar pesan tidak tertunda.')"></p>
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
import { ref, onMounted, computed, watch, nextTick } from "vue";
import { Link, useForm, usePage } from "@inertiajs/vue3";
import { Inertia } from "@inertiajs/inertia";
import MainLayout from "@/Layouts/MainLayout.vue";
import TemplateSelector from "./Components/TemplateSelector.vue";

const __ = window.__ || ((key) => key);

const isLoading = ref(false);

const systemMode = ref(localStorage.getItem('attendance_system_mode') || 'corporate');

const labels = computed(() => {
    const mode = systemMode.value || 'corporate';
    if (mode === 'school') {
        return {
            metodeKontak: __('Siswa / Wali Murid'),
            categoryLabel: __('Kelas / Angkatan'),
            objectName: __('Siswa / Wali'),
            spintaxPekerjaan: __('Kelas'),
            spintaxPekerjaanTag: '[kelas]',
            introDesc: __('Fitur ini memungkinkan sekolah mengirim pesan pengumuman atau rapor secara otomatis berdasarkan waktu tertentu secara presisi.'),
            birthdayDesc: __('Sistem akan memantau tanggal lahir siswa/wali murid dan mengirimkan ucapan secara otomatis saat hari H. Sangat efektif untuk menjaga silaturahmi.'),
            repeatingDesc: __('Gunakan tipe Mingguan atau Bulanan untuk mengirim pengingat SPP atau laporan rutin ke wali murid atau kelas.'),
            guideName: __('Nama Siswa / Wali'),
            guideTag: '[nama]'
        };
    } else if (mode === 'healthcare') {
        return {
            metodeKontak: __('Pasien / Rekam Medis'),
            categoryLabel: __('Keluhan / Poli'),
            objectName: __('Pasien'),
            spintaxPekerjaan: __('Keluhan/Poli'),
            spintaxPekerjaanTag: '[keluhan]',
            introDesc: __('Fitur ini memungkinkan klinik mengirim pesan pengingat kontrol pasien secara otomatis berdasarkan waktu tertentu secara presisi.'),
            birthdayDesc: __('Sistem akan memantau tanggal lahir pasien dan mengirimkan ucapan selamat ulang tahun secara otomatis untuk meningkatkan kedekatan emosional.'),
            repeatingDesc: __('Gunakan tipe Mingguan atau Bulanan untuk mengirim pengingat kontrol rutin atau info kesehatan ke pasien Anda.'),
            guideName: __('Nama Pasien'),
            guideTag: '[nama]'
        };
    } else if (mode === 'community') {
        return {
            metodeKontak: __('Anggota / Jemaah'),
            categoryLabel: __('Divisi / Komisi'),
            objectName: __('Anggota'),
            spintaxPekerjaan: __('Grup/Divisi'),
            spintaxPekerjaanTag: '[divisi]',
            introDesc: __('Fitur ini memungkinkan yayasan/komunitas mengirim pesan pengingat kegiatan jemaah secara otomatis secara presisi.'),
            birthdayDesc: __('Sistem akan memantau tanggal lahir anggota dan mengirimkan ucapan selamat secara otomatis untuk mempererat kekeluargaan.'),
            repeatingDesc: __('Gunakan tipe Mingguan atau Bulanan untuk mengirim pengingat iuran kas atau jadwal pertemuan rutin ke anggota.'),
            guideName: __('Nama Anggota'),
            guideTag: '[nama]'
        };
    } else if (mode === 'hospitality') {
        return {
            metodeKontak: __('Tamu / Penyewa Kamar'),
            categoryLabel: __('Kamar / Blok'),
            objectName: __('Tamu / Penyewa'),
            spintaxPekerjaan: __('Nomor Kamar'),
            spintaxPekerjaanTag: '[kamar]',
            introDesc: __('Fitur ini memungkinkan penginapan mengirim pengingat tagihan sewa kamar atau deposit otomatis secara presisi.'),
            birthdayDesc: __('Sistem akan mengirimkan ucapan selamat ulang tahun otomatis kepada tamu loyal Anda untuk mempererat pelayanan prima.'),
            repeatingDesc: __('Gunakan tipe Mingguan atau Bulanan untuk mengirim pengingat tagihan listrik/sewa atau info maintenance bulanan ke penyewa.'),
            guideName: __('Nama Tamu / Penyewa'),
            guideTag: '[nama]'
        };
    } else if (mode === 'automotive') {
        return {
            metodeKontak: __('Pelanggan Bengkel'),
            categoryLabel: __('Tipe Kendaraan'),
            objectName: __('Pelanggan Bengkel'),
            spintaxPekerjaan: __('Plat Kendaraan'),
            spintaxPekerjaanTag: '[plat_nomor]',
            introDesc: __('Fitur ini memungkinkan bengkel mengirim pengingat servis berkala dan masa berlaku plat secara otomatis.'),
            birthdayDesc: __('Sistem akan mengirimkan ucapan selamat ulang tahun otomatis kepada pelanggan bengkel kesayangan Anda.'),
            repeatingDesc: __('Gunakan tipe Mingguan atau Bulanan untuk mengirim pengingat ganti oli rutin atau cek rem ke pelanggan bengkel.'),
            guideName: __('Nama Pelanggan'),
            guideTag: '[nama]'
        };
    } else if (mode === 'wellness') {
        return {
            metodeKontak: __('Member / Pelanggan'),
            categoryLabel: __('Membership / Paket'),
            objectName: __('Member / Pelanggan'),
            spintaxPekerjaan: __('Paket Layanan'),
            spintaxPekerjaanTag: '[paket]',
            introDesc: __('Fitur ini memungkinkan salon/spa mengirim pengingat jadwal booking treatment pelanggan otomatis.'),
            birthdayDesc: __('Sistem akan mengirimkan ucapan selamat ulang tahun otomatis disertai voucher khusus treatment kecantikan ke member.'),
            repeatingDesc: __('Gunakan tipe Mingguan atau Bulanan untuk mengirim pengingat perawatan berkala atau promo bulanan eksklusif ke member.'),
            guideName: __('Nama Member'),
            guideTag: '[nama]'
        };
    } else { // corporate (default)
        return {
            metodeKontak: __('Kontak Pelanggan'),
            categoryLabel: __('Kategori / Tag'),
            objectName: __('Pelanggan / Pembeli'),
            spintaxPekerjaan: __('Pekerjaan'),
            spintaxPekerjaanTag: '[pekerjaan]',
            introDesc: __('Fitur ini memungkinkan kamu mengirim pesan secara otomatis berdasarkan waktu tertentu secara presisi.'),
            birthdayDesc: __('Sistem akan memantau tanggal lahir kontak kamu dan mengirimkan ucapan secara otomatis saat hari H. Sangat efektif untuk menjaga loyalitas pelanggan.'),
            repeatingDesc: __('Gunakan tipe Mingguan atau Bulanan untuk mengirim pengingat pembayaran atau laporan rutin ke grup atau pelanggan kamu.'),
            guideName: __('Nama Pelanggan'),
            guideTag: '[nama]'
        };
    }
});

function onTemplateSelected(content) {
    addText(content);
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
    notif: {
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
    category: props.category.category || "",
    notif: props.notif.notif || "",
    message: "",
    type: "",
    min: 30,
    max: 60,
    device: "",
    interval: "",
    hari: "",
    jam: "",
    tanggal: "",
    bulan: "",
    image: "",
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

function imageUpload(event) {
    const file = event.target.files[0]; // pakai event, bukan e
    if (file && file.type.startsWith("image/")) {
        form.image = file; // langsung assign file
        console.log("File gambar valid:", file);
    } else {
        alert(__("Hanya file gambar yang diperbolehkan."));
        event.target.value = ""; // reset input
    }
}

function addText(text) {
    const textarea = document.getElementById('message');
    if (!textarea) return;

    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const currentMessage = form.message;
    const before = currentMessage.substring(0, start);
    const after = currentMessage.substring(end, currentMessage.length);

    form.message = before + text + after;
    
    nextTick(() => {
        textarea.focus();
        textarea.setSelectionRange(start + text.length, start + text.length);
    });
}

const submitForm = () => {
    form.post("/crm/schedule/store", {
        onSuccess: () => {
            Swal.fire({
                title: __("Berhasil!"),
                text: __("Pesan berhasil dibuat"),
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
    form.min = 30;
    form.max = 60;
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
    border-top: 8px solid #0564a3;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
}

.btn-s {
    padding: 4px 8px;
}
</style>
