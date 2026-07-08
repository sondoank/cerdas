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
                    <h5>Tambah Device</h5>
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
                                    @click="backPage()"
                                >
                                    Kembali
                                </button>
                                &nbsp; &nbsp;
                                <button type="submit" class="btn btn-primary">
                                    Simpan Device
                                </button>
                            </div>
                            <div class="col-md-4" v-if="$page.props.auth.role_id == 1 || $page.props.auth.email === 'training@gmail.com' || $page.props.is_official_subdomain">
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
                            <div class="col-md-4">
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
                            <div class="col-md-4" v-if="$page.props.auth.role_id == 1">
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
                            <div class="col-md-4">
                                <!-- Select Status AI -->
                                <div class="form-group mt-2">
                                    <label for="ai">Status Ai</label>
                                    <select
                                        v-model="form.ai"
                                        class="form-control"
                                        id="ai"
                                        required
                                    >
                                        <option value="">Status Ai</option>
                                        <option value="1">Aktif</option>
                                        <option value="0">Tidak Aktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3" v-if="form.provider === 'automation'">
                            <div class="col-md-4">
                                <!-- Select Server (Only for Automation) -->
                                <div class="form-group mt-2">
                                    <label for="server_id">Pilih Server</label>
                                    <select
                                        v-model="form.server_id"
                                        class="form-control"
                                        id="server_id"
                                        :required="form.provider === 'automation'"
                                    >
                                        <option value="">Pilih Server</option>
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
                            <!-- ... rest of meta fields ... -->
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
                    </div>
                </div>
            </form>

            <!-- Guide Section -->
            <div class="row mt-4 mb-5">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-4">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4">
                            <h4 class="card-title text-primary fw-bold mb-0">
                                <i class="fas fa-server me-2"></i>Panduan Tambah Device
                            </h4>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">Pastikan Kamu mengisi data device dengan benar agar proses koneksi WhatsApp berjalan lancar.</p>
                            
                            <div class="row g-4">
                                <!-- 1. Label Device -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-info">
                                            <i class="fas fa-tag fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Label Device</h6>
                                            <p class="small text-secondary mb-0">Gunakan nama yang mudah diingat, misalnya "CS Support - Jakarta" atau "Admin Sales 2". Ini membantu Kamu membedakan device jika memiliki banyak akun.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Status AI -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-primary">
                                            <i class="fas fa-robot fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Status AI</h6>
                                            <p class="small text-secondary mb-0">Jika diaktifkan, AI akan otomatis memproses pesan masuk menggunakan konfigurasi yang telah diatur oleh user. Pastikan saldo kredit user mencukupi.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Pemilihan Server -->
                                <div class="col-lg-4">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-warning">
                                            <i class="fas fa-microchip fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Pemilihan Server</h6>
                                            <p class="small text-secondary mb-0">Pilih server yang paling dekat atau kinerjanya paling stabil. Server ini yang akan menghandle sesi koneksi WhatsApp ke perangkat user.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-info mt-4 mb-0 border-0 bg-soft-info rounded-3">
                                <div class="d-flex">
                                    <i class="fas fa-lightbulb mt-1 me-3"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1 small text-info-emphasis">Langkah Selanjutnya</h6>
                                        <p class="small mb-0 text-info-emphasis">Setelah disimpan, device akan muncul di daftar. User harus melakukan <strong>Scan QR Code</strong> melalui menu Scan atau Dashboard agar device terhubung.</p>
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
        // users: Object,
        // settingAIs: Array,
        servers: Object,
    },
    data() {
        return {
            isLoading: false,
            // Data form untuk menampung input pengguna
            form: {
                label: "",
                user_id: "",
                setting_ai_id: "",
                ai: "",
                server_id: "",
                provider: this.$page.props.is_official_subdomain ? "official" : "automation",
                phone: "",
                meta_phone_number_id: "",
                meta_waba_id: "",
                meta_access_token: "",
                meta_verify_token: "",
            },
            users: [],
            settingAIs: [],
            tes: "",
        };
    },
    // mounted() {
    //     // Mengambil data dari props yang dikirimkan oleh server
    // },
    methods: {
        // Menangani submit form menggunakan Inertia.js
        onSubmit() {
            console.log(this.form);

            // Kirim data ke backend menggunakan Inertia
            this.$inertia
                .post("/device", this.form)
                .then(() => {
                    // Jika berhasil, beri tahu user dan reset form
                    alert("Device berhasil ditambahkan!");
                    this.resetForm();
                })
                .catch((error) => {
                    console.error("Error submitting form:", error);
                    alert("Gagal menambahkan Device.");
                });
        },

        // Reset form
        resetForm() {
            this.form.label = "";
            this.form.user_id = "";
            this.form.setting_ai_id = "";
            this.form.ai = "";
            this.form.server_id = "";
        },

        // Kembali ke halaman sebelumnya
        backPage() {
            this.$inertia.visit("/device");
        },
    },
    mounted() {
        Inertia.on("start", () => {
            this.isLoading = true;
        });
        this.users = this.$page.props.users;
        this.settingAIs = this.$page.props.settingAIs;
        // this.tes = 'tet';
        // console.log(this.users);
        // console.log('tes =', this.tes);
        Inertia.on("finish", () => {
            this.isLoading = false;
        });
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
