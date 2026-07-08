<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <!-- Placeholder Lazy Loading -->
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper">
        <div class="content container-fluid">
            <CrmTabs current="perangkat" />
            <!-- HERO HEADER -->
            <div class="rounded-4 mb-4 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
                 style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                         <i class="fas fa-qrcode" style="color:#c7d2fe;font-size:1.15rem;"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-white">{{ __('Scan Device') }}</h4>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap align-items-center">
                    <Link
                        href="/device"
                        class="btn btn-sm fw-semibold d-flex align-items-center gap-2"
                        style="background:rgba(255,255,255,0.2);color:#fff;border:none;border-radius:10px;padding:8px 16px;box-shadow:0 4px 14px rgba(0,0,0,0.1);"
                    >
                        <i class="fas fa-arrow-left"></i> {{ __('Kembali') }}
                    </Link>
                </div>
            </div>
            <div class="container px-1 px-md-3" id="device-app">
                <div class="row">
                    <div class="col-lg-12 px-1 px-md-3">
                        <div class="row g-2 g-md-5">
                            <div
                                class="rbt-dashboard-content bg-color-white rbt-shadow-box p-2 p-md-4"
                            >
                                <div class="content">
                                    <div class="row">
                                        <div class="col-12">
                                            <h4
                                                class="rbt-title-style-3 mb-2 mb-md-4"
                                                style="
                                                    display: flex;
                                                    align-items: center;
                                                    justify-content: space-between;
                                                "
                                            >
                                                {{ __('Detail Device') }} ID {{ setting.id }}
                                            </h4>
                                        </div>
                                    </div>
                                    <br class="d-none d-md-block" />
                                    <br class="d-none d-md-block" />
                                    <br class="d-none d-md-block" />
                                    <div class="card-body px-0 px-md-4">
                                        <div class="row g-3 g-md-4 mb-4 mb-md-5">
                                            <!-- Kolom Kiri: QR Code & Status -->
                                            <div class="col-lg-5">
                                                <div class="card shadow-sm border-0 h-100 rounded-4">
                                                    <div class="card-body text-center d-flex flex-column justify-content-center align-items-center p-4">
                                                        <img
                                                            :src="qrCodeUrl"
                                                            id="qr-code"
                                                            class="img-fluid rounded-3 mb-4"
                                                            style="max-width: 250px;"
                                                            alt="QR Code"
                                                        />
                                                        <h4 id="name" class="fw-bold text-dark mb-1">
                                                            {{ setting?.name || device?.value?.name || setting?.label || "" }}
                                                        </h4>
                                                        <p id="phone" class="text-muted mb-3">
                                                            {{ setting?.phone ?? device?.value?.phone ?? setting?.label ?? "" }}
                                                        </p>
                                                        <span id="status" :class="['badge', 'px-3', 'py-2', 'rounded-pill', (setting?.status || device?.value?.status) === 'ONLINE' ? 'bg-success' : 'bg-danger']" style="font-size: 0.85rem;">
                                                            <span v-if="(setting?.status || device?.value?.status) === 'ONLINE'" class="status-dot"></span>
                                                            {{ setting?.status || device?.value?.status }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Kolom Kanan: Panduan & Kontrol -->
                                            <div class="col-lg-7">
                                                <div class="row g-3">
                                                    <!-- Panduan Singkat -->
                                                    <div class="col-12 d-none d-md-block">
                                                        <div class="alert alert-info border-0 shadow-sm d-flex align-items-start gap-3 mb-0 rounded-4">
                                                            <i class="fas fa-info-circle fs-4 mt-1 text-info"></i>
                                                            <div>
                                                                <h6 class="fw-bold mb-1 text-info-emphasis">Cara Menghubungkan WhatsApp</h6>
                                                                <p class="mb-0 small text-dark">1. Buka aplikasi WhatsApp di HP Anda &gt; 2. Pilih menu <strong>Perangkat Tertaut</strong> &gt; 3. Scan QR Code di samping.</p>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Kontrol Utama -->
                                                    <div class="col-6 col-md-6">
                                                        <div class="card shadow-sm border-0 rounded-4 h-100 bg-light">
                                                            <div class="card-body p-2 p-md-4">
                                                                <h6 class="fw-bold mb-3 text-secondary border-bottom border-secondary-subtle pb-2" style="font-size: 0.9rem;"><i class="fas fa-sliders-h me-2"></i>Kontrol Utama</h6>
                                                                
                                                                <!-- Start/Restart -->
                                                                <div class="mb-3">
                                                                    <div class="d-flex align-items-center gap-1 gap-md-2">
                                                                        <a class="btn btn-warning btn-rounded text-white flex-grow-1 shadow-sm px-1 px-md-3 py-2 d-flex justify-content-center align-items-center" @click="restartDevice" style="font-size: 0.8rem;">
                                                                            <i class="icon ni ni-reload me-1"></i><span class="d-none d-sm-inline">Start/</span>Restart
                                                                        </a>
                                                                        <i class="fas fa-question-circle text-warning help-icon" title="Segarkan koneksi ke server jika status OFFLINE." style="cursor: help;"></i>
                                                                    </div>
                                                                </div>

                                                                <!-- Logout -->
                                                                <div class="mb-0">
                                                                    <div class="d-flex align-items-center gap-1 gap-md-2">
                                                                        <a class="btn btn-danger btn-rounded text-white flex-grow-1 shadow-sm px-1 px-md-3 py-2 d-flex justify-content-center align-items-center" @click="logoutDevice(setting.id || device.value.id)" style="font-size: 0.8rem;">
                                                                            <i class="icon ni ni-signout me-1"></i>Logout
                                                                        </a>
                                                                        <i class="fas fa-question-circle text-danger help-icon" title="Keluar dan putuskan koneksi WhatsApp dari device ini." style="cursor: help;"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Utilitas -->
                                                    <div class="col-6 col-md-6">
                                                        <div class="card shadow-sm border-0 rounded-4 h-100 bg-light">
                                                            <div class="card-body p-2 p-md-4">
                                                                <h6 class="fw-bold mb-3 text-secondary border-bottom border-secondary-subtle pb-2" style="font-size: 0.9rem;"><i class="fas fa-tools me-2"></i>Utilitas</h6>
                                                                
                                                                <!-- Test Kirim -->
                                                                <div class="mb-3">
                                                                    <div class="d-flex align-items-center gap-1 gap-md-2">
                                                                        <a class="btn btn-success btn-rounded text-white flex-grow-1 shadow-sm px-1 px-md-3 py-2 d-flex justify-content-center align-items-center" style="cursor: pointer; font-size: 0.8rem;" @click="sendTestMessage">
                                                                            <i class="icon ni ni-send me-1"></i>Test<span class="d-none d-sm-inline">&nbsp;Kirim</span>
                                                                        </a>
                                                                        <i class="fas fa-question-circle text-success help-icon" title="Coba mengirim pesan ke nomor tertentu untuk memastikan koneksi berjalan lancar." style="cursor: help;"></i>
                                                                    </div>
                                                                </div>

                                                                <!-- Scrape Group -->
                                                                <div class="mb-0">
                                                                    <div class="d-flex align-items-center gap-1 gap-md-2">
                                                                        <a class="btn btn-info btn-rounded text-white flex-grow-1 shadow-sm px-1 px-md-3 py-2 d-flex justify-content-center align-items-center" style="cursor: pointer; font-size: 0.8rem;" @click="scrapeGroup">
                                                                            <i class="icon ni ni-users me-1"></i>Scrape
                                                                        </a>
                                                                        <i class="fas fa-question-circle text-info help-icon" title="Ambil daftar anggota dari grup WhatsApp tempat Anda bergabung (Download TXT/CSV)." style="cursor: help;"></i>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Fitur AI & Pengaturan -->
                                                    <div class="col-12">
                                                        <div class="card shadow-sm border-0 rounded-4 bg-light">
                                                            <div class="card-body p-4">
                                                                <h6 class="fw-bold mb-3 text-secondary border-bottom border-secondary-subtle pb-2"><i class="fas fa-robot me-2"></i>Fitur AI & Story</h6>
                                                                <div class="row g-3">
                                                                    <!-- Nomor Dikecualikan -->
                                                                    <div class="col-md-4">
                                                                        <div class="d-flex align-items-center gap-2 h-100">
                                                                            <a class="btn btn-secondary btn-rounded text-white flex-grow-1 shadow-sm d-flex justify-content-center align-items-center" @click="exceptPhone(setting.id || device.value.id)" style="height: 42px;">
                                                                                <i class="icon ni ni-block"></i>&nbsp;Pengecualian
                                                                                <span v-if="exceptCount > 0" class="badge bg-danger ms-1">{{ exceptCount }}</span>
                                                                            </a>
                                                                            <i class="fas fa-question-circle text-secondary help-icon" title="Mengecualikan nomor tertentu agar tidak dibalas oleh AI." style="cursor: help;"></i>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Auto Read Story -->
                                                                    <div class="col-md-4">
                                                                        <div class="d-flex align-items-center gap-2 h-100">
                                                                            <div class="btn border border-success text-success bg-white btn-rounded flex-grow-1 d-flex align-items-center justify-content-between px-3 shadow-sm" style="cursor: default; height: 42px; border-width: 1px !important;">
                                                                                <div class="d-flex align-items-center gap-1">
                                                                                    <i class="fas fa-eye"></i>
                                                                                    <span class="fw-bold small">Auto Read</span>
                                                                                </div>
                                                                                <div class="form-check form-switch p-0 m-0">
                                                                                    <input class="form-check-input" type="checkbox" style="cursor: pointer; float: none; margin-left: 0; box-shadow: none;" v-model="device.read_story" @change="toggleReadStory">
                                                                                </div>
                                                                            </div>
                                                                            <i class="fas fa-question-circle text-success help-icon" title="Otomatis centang biru Story/Status kontak tanpa membalas." style="cursor: help;"></i>
                                                                        </div>
                                                                    </div>

                                                                    <!-- AI Reply Story -->
                                                                    <div class="col-md-4">
                                                                        <div class="d-flex align-items-center gap-2 h-100">
                                                                            <div class="btn border border-primary text-primary bg-white btn-rounded flex-grow-1 d-flex align-items-center justify-content-between px-3 shadow-sm" style="cursor: default; height: 42px; border-width: 1px !important;">
                                                                                <div class="d-flex align-items-center gap-1">
                                                                                    <i class="fas fa-robot"></i>
                                                                                    <span class="fw-bold small">AI Reply</span>
                                                                                </div>
                                                                                <div class="form-check form-switch p-0 m-0">
                                                                                    <input class="form-check-input" type="checkbox" style="cursor: pointer; float: none; margin-left: 0; box-shadow: none;" v-model="device.status_reply" @change="toggleStatusReply">
                                                                                </div>
                                                                            </div>
                                                                            <i class="fas fa-question-circle text-primary help-icon" title="AI menganalisa dan membalas Story kontak (Memotong Saldo AI)." style="cursor: help;"></i>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Panduan Section -->
            <div class="row mt-4 mt-md-5 mb-4 mb-md-5">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-4">
                         <div class="card-header bg-light border-0 pt-3 pt-md-4 pb-2 px-3 px-md-4">
                            <h4 class="card-title text-primary fw-bold mb-0" style="font-size: 1.1rem;">
                                <i class="fas fa-sync-alt me-2"></i>Panduan Menyambungkan WhatsApp Kamu
                            </h4>
                        </div>
                        <div class="card-body px-2 px-md-4 pb-3 pb-md-4">
                            <p class="text-muted mb-3 mb-md-4 small px-2 px-md-0">Ikuti langkah mudah di bawah ini untuk menghubungkan nomor WhatsApp Kamu ke sistem AiWhat.</p>
                            
                            <div class="row g-3 g-md-4 px-2 px-md-0">
                                <!-- Step 1 -->
                                <div class="col-lg-4">
                                    <div class="card h-100 border-dashed rounded-3 overflow-hidden bg-light-subtle">
                                        <div class="card-header bg-transparent border-bottom-0 pt-3 px-3 pb-1">
                                            <span class="badge bg-primary rounded-pill px-3 mb-2">Langkah 1</span>
                                            <h6 class="fw-bold text-dark mb-0">Persiapan QR Code</h6>
                                        </div>
                                        <div class="card-body p-3 p-md-4 text-center d-flex align-items-center justify-content-center" style="min-height: 120px;">
                                            <i class="fas fa-qrcode fa-4x text-primary opacity-50"></i>
                                        </div>
                                        <div class="card-footer bg-transparent border-top-0 p-3">
                                            <p class="small text-secondary mb-0">
                                                Jika QR Code belum muncul, klik tombol kuning <strong>Start/Restart</strong>. Tunggu 5-10 detik sampai gambar QR muncul di layar Kamu.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step 2 -->
                                <div class="col-lg-4">
                                    <div class="card h-100 border-dashed rounded-3 overflow-hidden bg-light-subtle">
                                        <div class="card-header bg-transparent border-bottom-0 pt-3 px-3 pb-1">
                                            <span class="badge bg-primary rounded-pill px-3 mb-2">Langkah 2</span>
                                            <h6 class="fw-bold text-dark mb-0">Tautkan Perangkat</h6>
                                        </div>
                                        <div class="card-body p-3 p-md-4 text-center d-flex align-items-center justify-content-center" style="min-height: 120px;">
                                            <i class="fas fa-mobile-alt fa-4x text-primary opacity-50"></i>
                                        </div>
                                        <div class="card-footer bg-transparent border-top-0 p-3">
                                            <p class="small text-secondary mb-0">
                                                Buka WhatsApp di HP Kamu > Klik Menu (titik tiga atau setting) > <strong>Perangkat Tertaut > Tautkan Perangkat</strong>. Lalu arahkan kamera HP ke QR Code.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                 <!-- Step 3 -->
                                <div class="col-lg-4">
                                    <div class="card h-100 border-dashed rounded-3 overflow-hidden bg-light-subtle">
                                        <div class="card-header bg-transparent border-bottom-0 pt-3 px-3 pb-1">
                                            <span class="badge bg-success rounded-pill px-3 mb-2">Langkah 3</span>
                                            <h6 class="fw-bold text-dark mb-0">Selesai & Online!</h6>
                                        </div>
                                        <div class="card-body p-3 p-md-4 text-center d-flex align-items-center justify-content-center" style="min-height: 120px;">
                                            <i class="fas fa-check-circle fa-4x text-success opacity-50"></i>
                                        </div>
                                        <div class="card-footer bg-transparent border-top-0 p-3">
                                            <p class="small text-secondary mb-0">
                                                Setelah scan berhasil, status akan berubah jadi <strong>ONLINE</strong>. Sekarang akun WhatsApp Kamu sudah siap digunakan untuk automasi!
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- New Tips Section -->
                            <div class="card border-0 shadow-sm rounded-4 mt-3 mt-md-4 mx-2 mx-md-0 overflow-hidden border-start border-4 border-info">
                                <div class="card-header bg-info bg-opacity-10 border-0 py-2 py-md-3 px-3 px-md-4">
                                    <h5 class="card-title text-info-emphasis fw-bold mb-0" style="font-size: 1rem;">
                                        <i class="fas fa-lightbulb me-2"></i> Tips Agar Tetap Lancar
                                    </h5>
                                </div>
                                <div class="card-body p-3 p-md-4 bg-white">
                                    <p class="text-secondary mb-3 small">Jika di kemudian hari Anda merasa respon AI melambat atau berhenti (padahal koneksi internet aman), Anda bisa melakukan langkah sederhana berikut:</p>
                                    <div class="row g-2">
                                        <div class="col-md-4 mb-2 mb-md-0">
                                            <div class="d-flex align-items-center mb-1">
                                                <div class="bg-info bg-opacity-10 text-info rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px;">
                                                    <span class="small fw-bold" style="font-size: 0.8rem;">1</span>
                                                </div>
                                                <h6 class="fw-bold mb-0" style="font-size: 0.9rem;">Masuk ke halaman ini</h6>
                                            </div>
                                            <p class="small text-muted ps-4 ms-1 mb-0">Kembali ke menu Device dan klik tombol Scan pada nomor.</p>
                                        </div>
                                        <div class="col-md-4 mb-2 mb-md-0">
                                            <div class="d-flex align-items-center mb-1">
                                                <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px;">
                                                    <span class="small fw-bold" style="font-size: 0.8rem;">2</span>
                                                </div>
                                                <h6 class="fw-bold mb-0" style="font-size: 0.9rem;">Klik Logout</h6>
                                            </div>
                                            <p class="small text-muted ps-4 ms-1 mb-0">Klik tombol merah <strong>Logout</strong> untuk memutuskan sesi yang bermasalah.</p>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="d-flex align-items-center mb-1">
                                                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 24px; height: 24px;">
                                                    <span class="small fw-bold" style="font-size: 0.8rem;">3</span>
                                                </div>
                                                <h6 class="fw-bold mb-0" style="font-size: 0.9rem;">Scan QR Ulang</h6>
                                            </div>
                                            <p class="small text-muted ps-4 ms-1 mb-0">Tunggu 10 detik, lalu lakukan scan ulang agar jalur komunikasi kembali segar.</p>
                                        </div>
                                    </div>
                                    <div class="mt-3 ps-2 border-start border-3 border-light">
                                        <p class="text-muted mb-0 italic" style="font-size: 0.75rem;"><em>*Langkah ini biasanya sangat ampuh untuk menyegarkan jalur komunikasi antara WhatsApp dan server Anda agar AI selalu aktif merespon.</em></p>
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
import { ref, onMounted, computed, watch, onUnmounted } from "vue";
import { Inertia } from "@inertiajs/inertia";
import { Link, useForm } from "@inertiajs/vue3";
import Swal from "sweetalert2";
import axios from "axios";
import CrmTabs from "@/Components/CrmTabs.vue";
// import { json } from "express";

const isLoading = ref(false);
let intervalId;
onMounted(() => {
    Inertia.on("start", () => {
        isLoading.value = true;
    });
    Inertia.on("finish", () => {
        isLoading.value = false;
    });
    intervalId = setInterval(fetchData, 3000); // 3 detik
    // fetchData();
});

onUnmounted(() => {
    clearInterval(intervalId);
});

const props = defineProps({
    setting: {
        type: Object,
        default: () => ({}),
    },
    req: {
        type: [Object, String],
        default: () => ({}),
    },
    user_tier: {
        type: String,
        default: "Personal",
    },
    credit_balance: {
        type: Number,
        default: 0,
    },
});

// 🔧 Inisialisasi data awal
const device = ref({ ...props.setting, status_reply: !!props.setting.status_reply, read_story: !!props.setting.read_story });
const reqData = ref(parseReq(props.req));
const except_number = ref(props.setting.except_number);
// console.log(device.value);

// 🔧 Parsing req
function parseReq(req) {
    if (!req) return {};
    if (typeof req === "string") {
        try {
            return JSON.parse(req);
        } catch (e) {
            console.error("Failed to parse req:", e);
            return {};
        }
    }
    return req;
}

// 🔧 Tentukan gambar yang ditampilkan
const qrCodeUrl = computed(() => {
    if (reqData.value?.qrcode && reqData.value.qrcode !== 'NOT AUTHENTICATED' && reqData.value.qrcode !== 'undefined') {
        return reqData.value.qrcode;
    }
    return device.value?.pic_url || "";
});

const exceptCount = computed(() => {
    if (!except_number.value) return 0;
    return except_number.value.split(',').filter(n => n.trim() !== '').length;
});

async function toggleMainHelp(id) {
    const el = document.getElementById(`help-${id}`);
    if (el) el.classList.toggle('d-none');
}

// 🔁 Polling hanya kalau OFFLINE
// let intervalId;

async function fetchData() {
    console.log("Device ID:", device.value?.id);
    if (!device.value || !device.value.id) {
        console.warn("Device ID not available");
        return;
    }

    // ✅ Hanya fetch jika status OFFLINE
    if (device.value.status !== "OFFLINE") {
        console.log("Device is ONLINE, stop fetching");
        clearInterval(intervalId); // Stop polling kalau sudah online
        // Inertia.reload();
        return;
    }

    try {
        const res = await axios.get(`/device/${device.value.id}/status`);
        console.log("Status API Response:", res.data);
        const reqObj = parseReq(res.data.req);
        console.log("Parsed reqObj:", reqObj);

        // Jika device sudah AUTHENTICATED (sudah scan QR dan login), reload halaman
        if (reqObj.message === 'AUTHENTICATED' || (res.data.setting && res.data.setting.status === 'ONLINE')) {
            console.log("Device is ONLINE, reloading...");
            Inertia.reload();
            return;
        }

        // Preserve local UI state
        const currentStatusReply = !!device.value.status_reply;
        const currentReadStory = !!device.value.read_story;
        device.value = res.data.setting;
        device.value.status_reply = currentStatusReply;
        device.value.read_story = currentReadStory;

        // Update QR code jika ada
        if (reqObj?.qrcode && reqObj.qrcode !== 'NOT AUTHENTICATED' && reqObj.qrcode !== 'undefined') {
            console.log("Updating reqData with new QR code");
            reqData.value = reqObj;
        } else {
            console.log("No valid QR code in response, current:", reqObj?.qrcode);
            reqData.value = reqObj;
        }
    } catch (e) {
        console.error("Fetch failed", e);
    }
}

function sendTestMessage() {
    const currentStatus = props.setting?.status || device.value?.status;
    if (currentStatus !== 'ONLINE') {
        Swal.fire("Gagal", "Device sedang OFFLINE. Silakan Start/Restart device Anda terlebih dahulu.", "warning");
        return;
    }
    // console.log(id);
    // Send the data via Inertia POST phone from input box
    Swal.fire({
        title: "Kirim Pesan",
        input: "text",
        inputPlaceholder: "Masukkan nomor tujuan",
        showCancelButton: true,
        confirmButtonText: "Kirim",
        cancelButtonText: "Batal",
        showLoaderOnConfirm: true,
        preConfirm: (phone) => {
            if (!phone) {
                Swal.showValidationMessage('Nomor tujuan tidak boleh kosong');
                return false;
            }
            const deviceId = device.value.id || props.setting?.id;
            return axios.post(`/device/${deviceId}/option`, {
                test_kirim: true,
                phone: phone
            })
                .then(response => {
                    let data = response.data;
                    if (typeof data === 'string') {
                        try { data = JSON.parse(data); } catch(e) {}
                    }
                    if (data.status === false || (typeof data !== 'object')) {
                        throw new Error(data.message || 'Gagal mengirim pesan (Respons tidak valid atau Device terputus)');
                    }
                    return { value: phone };
                })
                .catch(error => {
                    Swal.showValidationMessage(
                        `Gagal: ${error.response?.data?.message || error.message || 'Terjadi kesalahan'}`
                    );
                });
        },
        allowOutsideClick: () => !Swal.isLoading(),
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: `Berhasil mengirim pesan ke ${result.value.value}`,
                icon: "success",
            });
        }
    });
}

function logoutDevice() {
    // alert("Sementara Logout via HP dulu ya 😊🙏");
    Swal.fire({
        title: "Logout Device",
        text: "Apakah Anda yakin ingin logout device?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya",
        cancelButtonText: "Tidak",
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        allowOutsideClick: () => !Swal.isLoading(),
    }).then((result) => {
        if (result.isConfirmed) {
            // Send the data via Inertia POST
            const deviceId = device.value.id || props.setting?.id;
            axios
                .post(`/device/${deviceId}/option`, { logout_device: true })
                .then((res) => {
                    console.log(res);
                    if (res.status == 200 && (typeof res.data === 'object' && res.data.status !== false)) {
                        Swal.fire({
                            title: "Berhasil logout device",
                            icon: "success",
                        });
                        Inertia.reload();
                    } else {
                         Swal.fire({
                            title: "Gagal logout device",
                            text: res.data?.message || "Respons tidak valid",
                            icon: "error",
                        });
                    }
                })
                .catch(err => {
                    Swal.fire('Error', 'Gagal logout device', 'error');
                });
        }
    });
}

async function toggleStatusReply() {
    try {
        const res = await axios.post(`/device/${device.value.id}/status-reply`, {
            status_reply: device.value.status_reply ? 1 : 0
        });
        
        if (res.status === 200) {
            Swal.fire({
                title: "Berhasil!",
                text: res.data.message,
                icon: "success",
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        }
    } catch (e) {
        console.error("Toggle Status Reply failed", e);
        // Revert UI state on failure
        device.value.status_reply = !device.value.status_reply;
        Swal.fire({
            title: "Gagal!",
            text: "Gagal memperbarui status auto-reply.",
            icon: "error"
        });
    }
}

async function toggleReadStory() {
    try {
        const res = await axios.post(`/device/${device.value.id}/read-story`, {
            read_story: device.value.read_story ? 1 : 0
        });
        
        if (res.status === 200) {
            Swal.fire({
                title: "Berhasil!",
                text: res.data.message,
                icon: "success",
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        }
    } catch (e) {
        console.error("Toggle Read Story failed", e);
        // Revert UI state on failure
        device.value.read_story = !device.value.read_story;
        Swal.fire({
            title: "Gagal!",
            text: "Gagal memperbarui status auto-read story.",
            icon: "error"
        });
    }
}

function restartDevice() {
    Swal.fire({
        title: "Restart Device",
        text: "Apakah Anda yakin ingin restart device?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya",
        cancelButtonText: "Tidak",
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        allowOutsideClick: () => !Swal.isLoading(),
    }).then((result) => {
        if (result.isConfirmed) {
            const deviceId = device.value.id || props.setting?.id;
            axios
                .post(`/device/${deviceId}/option`, { restart_device: true })
                .then((res) => {
                    console.log(res);
                    if (res.status == 200) {
                        Swal.fire({
                            title: "Berhasil restart device",
                            icon: "success",
                        });
                        // Inertia.reload();
                    }
                });
        }
    });
}

function exceptPhone(id) {
    let numbers = except_number.value ? except_number.value.split(',').map(n => n.trim()).filter(n => n !== "") : [];
    
    const renderTags = () => {
        if (numbers.length === 0) return '<p class="text-muted">Belum ada nomor yang dikecualikan.</p>';
        return `
            <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 15px; max-height: 200px; overflow-y: auto; padding: 10px; border: 1px solid #eee; border-radius: 8px;">
                ${numbers.map((num, index) => `
                    <span class="badge bg-info d-flex align-items-center p-2" style="font-size: 14px; font-weight: 500;">
                        ${num}
                        <i class="fas fa-times ms-2 remove-tag" style="cursor: pointer; font-size: 12px;" data-index="${index}"></i>
                    </span>
                `).join('')}
            </div>
        `;
    };

    const showModal = async () => {
        let categories = [];
        try {
            const res = await axios.get(`/device/${id}/get-categories`);
            categories = res.data;
        } catch (e) {
            console.error("Failed to fetch categories:", e);
        }

        Swal.fire({
            title: `Manage Exceptions <i class="fas fa-question-circle text-muted fs-6 help-main" style="cursor: pointer;" title="Klik untuk bantuan"></i>`,
            html: `
                <p class="text-muted small text-start mb-3">Nomor yang ditambahkan di sini <strong>tidak akan dibalas oleh AI</strong>. Cocok untuk mengecualikan nomor pribadi, keluarga, rekan kerja, atau grup agar tidak mendapat balasan otomatis.</p>
                <div id="tags-container">${renderTags()}</div>

                
                <div class="card mt-3 border-dashed">
                    <div class="card-body p-3">
                        <label class="form-label text-start d-block small fw-bold mb-2">Tambah Nomor Baru:</label>
                        <div class="input-group mb-3">
                            <input type="text" id="new-phone" class="form-control" placeholder="628123xxx (Pisahkan dengan koma)">
                            <button type="button" class="btn btn-primary" id="add-btn" style="width: auto;">Tambah</button>
                        </div>

                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label text-start d-block small fw-bold">
                                    Sync dari Kategori CRM: 
                                    <i class="fas fa-info-circle text-info help-sync" style="cursor: pointer;"></i>
                                </label>
                                <select id="category-sync" class="form-select form-select-sm">
                                    <option value="">Pilih Kategori...</option>
                                    ${categories.map(c => `<option value="${c.category}">${c.category} (${c.count})</option>`).join('')}
                                </select>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="button" class="btn btn-info btn-sm w-100" id="sync-btn" style="height: 31px;">Sync Kategori</button>
                            </div>
                        </div>
                        <div id="help-sync-box" class="text-info d-none x-small text-start mt-1" style="font-size: 11px;">
                            *Mencekal seluruh nomor dari satu kategori CRM sekaligus.
                        </div>

                        <div class="mt-3">
                            <label class="form-label text-start d-block small fw-bold">
                                Impor dari File (TXT/CSV):
                                <i class="fas fa-info-circle text-info help-file" style="cursor: pointer;"></i>
                            </label>
                            <input type="file" id="file-import" class="form-control form-control-sm" accept=".txt,.csv">
                        </div>
                        <div id="help-file-box" class="text-info d-none x-small text-start mt-1" style="font-size: 11px;">
                            *Upload file .txt/.csv berisi daftar nomor untuk ditambahkan massal.
                        </div>
                    </div>
                </div>
                <p class="text-muted small mt-2 text-start">*Nomor yang ditambahkan akan muncul sebagai tag di atas sebelum disimpan.</p>
            `,
            showCancelButton: true,
            confirmButtonText: "Simpan Semua",
            cancelButtonText: "Tutup",
            confirmButtonColor: "#28a745",
            width: '550px',
            didOpen: () => {
                const addBtn = document.getElementById('add-btn');
                const nextInput = document.getElementById('new-phone');
                const syncBtn = document.getElementById('sync-btn');
                const categorySelect = document.getElementById('category-sync');
                const fileInput = document.getElementById('file-import');
                const tagsContainer = document.getElementById('tags-container');

                // Help Listeners
                document.querySelector('.help-main').onclick = () => {
                    document.getElementById('help-main-box').classList.toggle('d-none');
                };

                document.querySelector('.help-sync').onclick = () => {
                    document.getElementById('help-sync-box').classList.toggle('d-none');
                };

                document.querySelector('.help-file').onclick = () => {
                    document.getElementById('help-file-box').classList.toggle('d-none');
                };

                const updateTagsView = () => {
                    tagsContainer.innerHTML = renderTags();
                    document.querySelectorAll('.remove-tag').forEach(btn => {
                        btn.onclick = (e) => {
                            const idx = e.target.getAttribute('data-index');
                            numbers.splice(idx, 1);
                            updateTagsView();
                        };
                    });
                };

                updateTagsView();

                addBtn.onclick = () => {
                    const val = nextInput.value;
                    if (val) {
                        const newNumbers = val.split(',').map(n => n.trim()).filter(n => n !== "" && !numbers.includes(n));
                        numbers = [...numbers, ...newNumbers];
                        nextInput.value = '';
                        updateTagsView();
                    }
                };

                syncBtn.onclick = async () => {
                    const cat = categorySelect.value;
                    if (!cat) return Swal.showValidationMessage("Pilih kategori");
                    Swal.showLoading();
                    try {
                        const res = await axios.get(`/chat/chats`); // Dummy wait
                        // Better use the sync-category endpoint to get the numbers directly
                        const resCat = await axios.post(`/device/${id}/sync-category`, { category: cat });
                        if (resCat.data.status === 200) {
                             Inertia.reload({
                                 onSuccess: () => {
                                      // Ideally we refresh numbers here
                                      Swal.fire("Berhasil!", `${resCat.data.count} nomor dari kategori ${cat} telah ditambahkan.`, "success");
                                 }
                             });
                        }
                    } catch (e) {
                        Swal.fire("Gagal", "Gagal sinkronisasi kategori", "error");
                    }
                };

                fileInput.onchange = (e) => {
                    const file = e.target.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = (event) => {
                        const text = event.target.result;
                        const fileNumbers = text.split(/[\n,;]+/).map(n => n.trim()).filter(n => n !== "" && !numbers.includes(n));
                        numbers = [...numbers, ...fileNumbers];
                        updateTagsView();
                    };
                    reader.readAsText(file);
                };

                nextInput.onkeypress = (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        addBtn.onclick();
                    }
                };
            },
            preConfirm: async () => {
                try {
                    const response = await axios.post(`/device/${id}/except-phone`, {
                        numbers: numbers,
                    });
                    return response.data;
                } catch (error) {
                    Swal.showValidationMessage(`Gagal menyimpan: ${error.message}`);
                }
            },
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire("Berhasil!", "Daftar pengecualian telah diperbarui.", "success");
                except_number.value = numbers.join(',');
                // Inertia.reload(); // Tidak perlu reload penuh jika state data sudah diupdate (tapi scan.vue pake props)
                // Sebenarnya props setting akan terupdate kalau di-reload
                Inertia.reload();
            }
        });
    };

    showModal();
}

async function scrapeGroup() {
    const currentStatus = props.setting?.status || device.value?.status;
    if (currentStatus !== 'ONLINE') {
        Swal.fire("Gagal", "Device sedang OFFLINE. Silakan Start/Restart device Anda terlebih dahulu.", "warning");
        return;
    }

    Swal.fire({
        title: "Sedang mengambil daftar grup...",
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        },
    });

    try {
        const res = await axios.get(`/device/${device.value.id}/get-groups`);
        Swal.close();

        if (res.data.status === true) {
            const groups = res.data.data;
            let groupHtml = `<div style="text-align: left; max-height: 400px; overflow-y: auto; padding: 10px; border: 1px solid #eee; border-radius: 5px;">
                <div style="margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee;">
                    <input type="checkbox" id="select-all-groups" style="width: 18px; height: 18px; vertical-align: middle; cursor: pointer;">
                    <label for="select-all-groups" style="font-weight: bold; cursor: pointer; margin-left: 8px;">PILIH SEMUA GRUP</label>
                </div>`;
            
            // Urutkan grup berdasarkan nama
            const sortedGids = Object.keys(groups).sort((a, b) => {
                const nameA = (groups[a].subject || "").toLowerCase();
                const nameB = (groups[b].subject || "").toLowerCase();
                return nameA.localeCompare(nameB);
            });

            for (const gid of sortedGids) {
                const name = groups[gid].subject || gid;
                const memberCount = groups[gid].participants?.length || 0;
                groupHtml += `
                    <div style="margin-bottom: 8px; display: flex; align-items: flex-start;">
                        <input type="checkbox" class="group-checkbox" id="group-${gid}" value="${gid}" style="width: 16px; height: 16px; margin-top: 3px; cursor: pointer;">
                        <label for="group-${gid}" style="cursor: pointer; margin-left: 8px; font-size: 14px; line-height: 1.4;">${name} <span class="text-muted" style="font-size: 12px;">(${memberCount} anggota)</span></label>
                    </div>`;
            }
            groupHtml += `</div>`;

            const { value: selectedGIDs } = await Swal.fire({
                title: "Pilih Grup untuk Scrape",
                html: groupHtml,
                showCancelButton: true,
                confirmButtonText: "Scrape Terpilih",
                cancelButtonText: "Batal",
                confirmButtonColor: "#00cfd5",
                width: '500px',
                didOpen: () => {
                    const selectAll = document.getElementById('select-all-groups');
                    const checkboxes = document.querySelectorAll('.group-checkbox');
                    selectAll.addEventListener('change', (e) => {
                        checkboxes.forEach(cb => cb.checked = e.target.checked);
                    });
                },
                preConfirm: () => {
                    const selected = Array.from(document.querySelectorAll('.group-checkbox:checked'))
                        .map(cb => cb.value);
                    if (selected.length === 0) {
                        Swal.showValidationMessage("Silakan pilih setidaknya satu grup!");
                    }
                    return selected;
                }
            });

            if (selectedGIDs && selectedGIDs.length > 0) {
                let allParticipants = new Set();
                let results = [];
                let groupNames = [];

                // Tampilkan loading saat mengambil detail per-grup
                Swal.fire({
                    title: `Mengambil detail ${selectedGIDs.length} grup...`,
                    html: '<p class="text-muted">Mengambil nomor asli anggota (memerlukan status Admin)...</p><div id="scrape-progress" class="mt-2"></div>',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); },
                });

                for (let i = 0; i < selectedGIDs.length; i++) {
                    const gid = selectedGIDs[i];
                    const groupSubject = groups[gid]?.subject || gid;

                    // Update progress
                    const progressEl = document.getElementById('scrape-progress');
                    if (progressEl) {
                        progressEl.textContent = `Proses grup ${i + 1}/${selectedGIDs.length}: ${groupSubject}`;
                    }

                    try {
                        // Panggil groupMetadata per-grup (request: 'interactive') untuk data lengkap
                        const detailRes = await axios.get(`/device/${device.value.id}/get-group-participants`, { params: { gid } });

                        if (detailRes.data?.status === true && detailRes.data?.data?.participants) {
                            const participants = detailRes.data.data.participants;
                            const subject = detailRes.data.data.subject || groupSubject;

                            participants.forEach(p => {
                                const realPhone = p.phoneNumber || p.pn || p.phone_number;
                                const fullId = realPhone || p.id;
                                let num = fullId.split("@")[0];
                                if (!realPhone && fullId.endsWith('@lid')) {
                                    num += '@lid';
                                }
                                if (num) {
                                    allParticipants.add(num);
                                    results.push({
                                        phone: num,
                                        group: subject
                                    });
                                }
                            });
                            groupNames.push(subject);
                        } else {
                            // Fallback ke data dari groupFetchAllParticipating jika gagal
                            const group = groups[gid];
                            if (group && group.participants) {
                                const subject = group.subject || gid;
                                group.participants.forEach(p => {
                                    const fullId = p.id;
                                    let num = fullId.split("@")[0];
                                    if (fullId.endsWith('@lid')) {
                                        num += '@lid';
                                    }
                                    if (num) {
                                        allParticipants.add(num);
                                        results.push({ phone: num, group: subject });
                                    }
                                });
                                groupNames.push(subject);
                            }
                        }
                    } catch (err) {
                        console.error(`Error fetching detail for group ${gid}:`, err);
                        // Fallback ke data dari groupFetchAllParticipating
                        const group = groups[gid];
                        if (group && group.participants) {
                            const subject = group.subject || gid;
                            group.participants.forEach(p => {
                                const fullId = p.id;
                                let num = fullId.split("@")[0];
                                if (fullId.endsWith('@lid')) {
                                    num += '@lid';
                                }
                                if (num) {
                                    allParticipants.add(num);
                                    results.push({ phone: num, group: subject });
                                }
                            });
                            groupNames.push(subject);
                        }
                    }

                    // Delay kecil antar request agar tidak overload
                    if (i < selectedGIDs.length - 1) {
                        await new Promise(r => setTimeout(r, 500));
                    }
                }

                const numbers = Array.from(allParticipants).join("\n");
                const totalCount = allParticipants.size;

                if (totalCount === 0) {
                    return Swal.fire("Info", "Tidak ada nomor yang ditemukan di grup terpilih.", "info");
                }

                Swal.fire({
                    html: `
                        <p class="text-muted small">Nomor duplikat otomatis dihilangkan dari tampilan kotak di bawah.</p>
                        <textarea id="scraped-numbers" class="swal2-textarea" style="height: 250px; width: 100%; margin: 10px 0; font-family: monospace;">${numbers}</textarea>
                        <button id="exclude-all-scraped" class="btn btn-danger w-100 mt-2 mb-3">
                            <i class="fas fa-ban me-2"></i>Cekal/Kecualikan Semua ${totalCount} Nomor Ini
                        </button>
                    `,
                    showCancelButton: true,
                    showDenyButton: true,
                    confirmButtonText: "Copy ke Clipboard",
                    denyButtonText: "Download Excel",
                    cancelButtonText: "Download TXT",
                    confirmButtonColor: "#28a745",
                    denyButtonColor: "#007bff",
                    cancelButtonColor: "#17a2b8",
                    didOpen: () => {
                        const excludeBtn = document.getElementById('exclude-all-scraped');
                        excludeBtn.onclick = async () => {
                            const confirmed = await Swal.fire({
                                title: 'Apakah Anda yakin?',
                                text: `Anda akan mengecualikan ${totalCount} nomor ini dari respon AI.`,
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonText: 'Ya, Kecualikan!',
                                cancelButtonText: 'Batal'
                            });

                            if (confirmed.isConfirmed) {
                                try {
                                    Swal.showLoading();
                                    const currentExcluded = except_number.value ? except_number.value.split(',') : [];
                                    const scrapedArray = numbers.split('\n').map(n => n.trim()).filter(n => n !== "");
                                    const combined = [...new Set([...currentExcluded, ...scrapedArray])];
                                    
                                    await axios.post(`/device/${device.value.id}/except-phone`, {
                                        numbers: combined,
                                    });
                                    
                                    except_number.value = combined.join(',');
                                    Swal.fire('Berhasil!', `${totalCount} nomor telah ditambahkan ke daftar pengecualian.`, 'success');
                                    Inertia.reload();
                                } catch (error) {
                                    Swal.fire('Gagal', error.message, 'error');
                                }
                            }
                        };
                    },
                    preConfirm: () => {
                        const textArea = document.getElementById("scraped-numbers");
                        textArea.select();
                        document.execCommand("copy");
                        return "copied";
                    },
                }).then((result) => {
                    const dateStr = new Date().toISOString().slice(0, 10);
                    const baseFilename = selectedGIDs.length === 1 ? `scrape_${groupNames[0]}_${dateStr}` : `scrape_gabungan_${selectedGIDs.length}_grup_${dateStr}`;
                    const sanitizedFilename = baseFilename.replace(/[/\\?%*:|"<>]/g, '-');

                    if (result.isConfirmed) {
                        Swal.fire("Berhasil dikopi!", "Nomor telah disalin ke clipboard.", "success");
                    } else if (result.isDenied) {
                        // Download Excel (CSV)
                        let csvContent = "\ufeffno;phone;nama\n"; // Adding BOM for Excel UTF-8 support
                        results.forEach((r, index) => {
                            // Bersihkan nama grup dari simbol/emoji
                            const cleanGroupName = r.group.replace(/[^\x00-\x7F]/g, "").trim();
                            csvContent += `${index + 1};${r.phone};"${cleanGroupName.replace(/"/g, '""')}"\n`;
                        });
                        const blob = new Blob([csvContent], { type: "text/csv;charset=utf-8;" });
                        const url = window.URL.createObjectURL(blob);
                        const a = document.createElement("a");
                        a.href = url;
                        a.download = `${sanitizedFilename}.csv`;
                        document.body.appendChild(a);
                        a.click();
                        window.URL.revokeObjectURL(url);
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        // Download TXT
                        const blob = new Blob([numbers], { type: "text/plain" });
                        const url = window.URL.createObjectURL(blob);
                        const a = document.createElement("a");
                        a.href = url;
                        a.download = `${sanitizedFilename}.txt`;
                        document.body.appendChild(a);
                        a.click();
                        window.URL.revokeObjectURL(url);
                    }
                });
            }
        } else {
            Swal.fire("Gagal", res.data.message || "Gagal mengambil daftar grup", "error");
        }
    } catch (e) {
        Swal.fire("Error", "Masalah: " + e.message, "error");
    }
}

// console.log("setting", props.setting, "req", props.req);
</script>
<style scoped>
/* Scoped styles for your component */
.rbt-dashboard-content {
    background-color: white;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

#qrcode {
    max-width: 200px;
    margin: 10px auto;
}

.btn {
    width: 100%;
    text-align: center;
}

.rbt-btn {
    padding: 10px 20px;
}

.rbt-title-style-3 {
    font-size: 20px;
    font-weight: bold;
}

.spinner {
    border: 8px solid #eaeaea;

    border-top: 8px solid #0564a3;

    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
}

.status-dot {
    display: inline-block;
    width: 8px;
    height: 8px;
    background-color: #fff;
    border-radius: 50%;
    margin-right: 6px;
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(255, 255, 255, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
}
</style>
