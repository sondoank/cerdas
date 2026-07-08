<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <!-- Placeholder Lazy Loading -->
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="content-page-header">
                    <h5 v-if="$page.props.auth.role_id === 1">Edit Device</h5>
                    <h5 v-else>Pilih AI</h5>
                    <!-- Ubah judul menjadi Edit -->
                </div>
            </div>

            <!-- Kolom kiri (user_id, device_id) -->
            <form @submit.prevent="onSubmit">
                <div class="card">
                    <div class="card-body">
                        <!-- Form Tambah Setting AI -->
                        <!-- Tombol simpan di pojok kanan atas -->
                        <div class="row">
                            <div class="d-flex justify-content-end mb-3">
                                <button
                                    type="button"
                                    class="btn btn-secondary"
                                    @click="goBack"
                                >
                                    Kembali
                                </button>
                                &nbsp; &nbsp;
                                <button type="submit" class="btn btn-primary">
                                    Simpan Device
                                </button>
                            </div>
                            <div
                                class="col-md-4"
                                v-if="$page.props.auth.role_id === 1"
                            >
                                <!-- Input Nama -->
                                <div class="form-group mt-2">
                                    <label for="label">Label Device</label>
                                    <input
                                        v-model="form.label"
                                        type="text"
                                        class="form-control"
                                        id="label"
                                        required
                                        placeholder="Masukkan Nama Label Device"
                                    />
                                </div>
                            </div>

                            <div
                                class="col-md-4"
                                v-if="$page.props.auth.role_id === 1"
                            >
                                <!-- Select User ID -->
                                <div class="form-group mt-2">
                                    <label for="user_id">User ID</label>
                                    <select
                                        v-model="form.user_id"
                                        class="form-control"
                                        id="user_id"
                                        required
                                    >
                                        <option value="">Pilih User</option>
                                        <option
                                            v-for="user in users"
                                            :key="user.id"
                                            :value="user.id"
                                        >
                                            {{ user.name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div
                                class="col-md-4"
                                v-if="$page.props.auth.role_id === 1"
                            >
                                <!-- Select User ID -->
                                <div class="form-group mt-2">
                                    <label for="ai">Status Ai</label>
                                    <select
                                        v-model="form.ai"
                                        class="form-control"
                                        id="ai"
                                        required
                                    >
                                        <option value="" disabled>
                                            Status Ai
                                        </option>
                                        <option value="1">Aktif</option>
                                        <option value="0">Tidak Aktif</option>
                                    </select>
                                </div>
                            </div>
                            <div
                                class="col-md-4"
                                v-if="$page.props.auth.role_id == 1 || $page.props.auth.email === 'training@gmail.com' || $page.props.is_official_subdomain"
                            >
                                <!-- Select Provider -->
                                <div class="form-group mt-2">
                                    <label for="provider">Provider WhatsApp</label>
                                    <select
                                        v-model="form.provider"
                                        class="form-control"
                                        id="provider"
                                        required
                                    >
                                        <option value="automation">WhatsApp Automation (Scan QR)</option>
                                        <option value="official" v-if="$page.props.auth.role_id == 1 || $page.props.auth.email === 'training@gmail.com' || $page.props.is_official_subdomain">WhatsApp Official (Meta Cloud API)</option>
                                    </select>
                                </div>
                            </div>

                            <div
                                class="col-md-4"
                                v-if="$page.props.auth.role_id == 1 && form.provider === 'automation'"
                            >
                                <!-- Select Server (Only for Automation) -->
                                <div class="form-group mt-2">
                                    <label for="server_id">Server</label>
                                    <select
                                        v-model="form.server_id"
                                        class="form-control"
                                        id="server_id"
                                        :required="form.provider === 'automation'"
                                    >
                                        <option value="" disabled>
                                            Status server
                                        </option>
                                        <option
                                            v-for="server in servers"
                                            :key="server.id"
                                            :value="server.id"
                                        >
                                            {{ server.name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Meta Official Fields -->
                        <div class="row mt-3" v-if="form.provider === 'official' && ($page.props.auth.role_id == 1 || $page.props.auth.email === 'training@gmail.com' || $page.props.is_official_subdomain)">
                            <div class="col-md-12">
                                <h6 class="text-primary fw-bold">Konfigurasi Meta Cloud API</h6>
                                <hr />
                            </div>
                            <div class="col-md-6 mt-2">
                                <label>Phone Number ID</label>
                                <input v-model="form.meta_phone_number_id" type="text" class="form-control" placeholder="Contoh: 123456789012345" required />
                            </div>
                            <div class="col-md-6 mt-2">
                                <label>WhatsApp Business Account ID</label>
                                <input v-model="form.meta_waba_id" type="text" class="form-control" placeholder="Contoh: 987654321098765" required />
                            </div>
                             <div class="col-md-6 mt-2">
                                <label>Nomor WhatsApp (Opsional)</label>
                                <input v-model="form.phone" type="text" class="form-control" placeholder="Biarkan kosong jika ingin dideteksi otomatis" />
                                <small class="text-muted">Sistem akan otomatis mendeteksi nomor asli dari Meta jika dikosongkan.</small>
                             </div>
                            <div class="col-md-12 mt-3">
                                <label>Permanent Access Token</label>
                                <textarea v-model="form.meta_access_token" class="form-control" rows="3" placeholder="Masukkan Permanent Access Token dari Meta Developer Portal" required></textarea>
                            </div>
                            <div class="col-md-6 mt-3">
                                <label>Webhook Verify Token (Custom)</label>
                                <input v-model="form.meta_verify_token" type="text" class="form-control" placeholder="Buat token bebas untuk verifikasi webhook" required />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <!-- Select Setting AI -->
                                <div class="form-group mt-2">
                                    <label for="setting_ai_id"
                                        >Setting AI</label
                                    >
                                    <select
                                        v-model="form.setting_ai_id"
                                        class="form-control"
                                        id="setting_ai_id"
                                        required
                                    >
                                        <option value="">
                                            Pilih Setting AI
                                        </option>
                                        <option
                                            v-for="settingAI in settingAIs"
                                            :key="settingAI.id"
                                            :value="settingAI.id"
                                        >
                                            {{ settingAI.title }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Guide Section -->
            <div class="row mt-4 mb-5">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-4">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4">
                            <h4 class="card-title text-primary fw-bold mb-0">
                                <i class="fas fa-magic me-2"></i>Panduan Memilih AI
                            </h4>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">Pastikan Kamu memilih konfigurasi AI yang tepat agar asisten virtual Kamu bekerja sesuai harapan.</p>
                            
                            <div class="row g-4">
                                <!-- 1. Apa itu Setting AI? -->
                                <div class="col-lg-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-primary">
                                            <i class="fas fa-brain fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Hubungkan "Otak" AI</h6>
                                            <p class="small text-secondary mb-0"><strong>Setting AI</strong> adalah kumpulan aturan dan pengetahuan yang sudah Kamu buat di menu <strong>Setting AI</strong>. Pilih salah satu untuk diterapkan pada nomor WhatsApp ini.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Ganti AI Kapan Saja -->
                                <div class="col-lg-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-success">
                                            <i class="fas fa-sync-alt fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Ganti Sesuai Kebutuhan</h6>
                                            <p class="small text-secondary mb-0">Kamu bisa mengganti profil AI kapan saja. Misalnya, ganti ke profil "Ramadan" saat bulan puasa untuk menyesuaikan gaya bicara asisten Kamu.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info mt-4 mb-0 border-0 bg-soft-info rounded-3">
                                <div class="d-flex">
                                    <i class="fas fa-info-circle mt-1 me-3"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1 small text-info-emphasis">Penting untuk Diketahui</h6>
                                        <p class="small mb-0 text-info-emphasis">Satu device hanya bisa menggunakan satu <strong>Setting AI</strong> dalam satu waktu. Jika Kamu ingin menggunakan AI yang berbeda untuk nomor lain, silakan buat device baru atau ubah pilihan di sini.</p>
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

<script>
import { Inertia } from "@inertiajs/inertia";
export default {
    props: {
        setting: Object, // Mendapatkan data setting yang ingin diedit dari props
        servers: Object,
    },
    data() {
        return {
            isLoading: false,
            // Data form untuk menampung input pengguna
            form: {
                label: this.setting ? this.setting.label : "",
                user_id: this.setting ? this.setting.user_id : "",
                setting_ai_id: this.setting ? this.setting.setting_ai_id : "",
                ai: this.setting ? this.setting.ai : "",
                server_id: this.setting ? this.setting.server_id : "",
                provider: this.setting ? (this.setting.provider || "automation") : "automation",
                phone: this.setting ? (this.setting.phone || "") : "",
                meta_phone_number_id: this.setting ? (this.setting.meta_phone_number_id || "") : "",
                meta_waba_id: this.setting ? (this.setting.meta_waba_id || "") : "",
                meta_access_token: this.setting ? (this.setting.meta_access_token || "") : "",
                meta_verify_token: this.setting ? (this.setting.meta_verify_token || "") : "",
            },
            users: [],
            settingAIs: [],
        };
    },

    mounted() {
        // Menyimpan data users dan settingAIs yang diterima dari server
        this.users = this.$page.props.users || [];
        this.settingAIs = this.$page.props.settingAIs || [];
        // console.log(this.settingAIs);
        Inertia.on("start", () => {
            this.isLoading = true;
        });

        Inertia.on("finish", () => {
            this.isLoading = false;
        });
    },

    methods: {
        // Menangani submit form menggunakan Inertia.js untuk edit
        onSubmit() {
            // Kirim data ke backend menggunakan Inertia
            this.$inertia
                .put(`/device/${this.setting.id}`, this.form) // Menggunakan PUT untuk update data
                .then(() => {
                    // Jika berhasil, beri tahu user dan reset form
                    alert("Device berhasil diperbarui!");
                })
                .catch((error) => {
                    console.error("Error submitting form:", error);
                    alert("Gagal memperbarui Device.");
                });
        },

        goBack() {
            this.$inertia.get("/device");
        },
    },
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
</style>
