<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh;">
        <!-- Placeholder Lazy Loading -->
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="content-page-header">
                    <h5>Edit User</h5>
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
                                <button type="button" class="btn btn-secondary" @click="goBack">
                                    Kembali
                                </button>
                                &nbsp; &nbsp;
                                <button type="submit" class="btn btn-primary">
                                    Simpan User
                                </button>
                            </div>
                            <div class="col-md-4">
                                <!-- Input Sapaan -->
                                <div class="form-group mt-2">
                                    <label for="sapaan">Sapaan</label>
                                    <select class="form-control" id="sapaan" v-model="form.sapaan">
                                        <option value="" selected disabled>Pilih Sapaan</option>
                                        <option value="Pak">Pak</option>
                                        <option value="Bu">Bu</option>
                                        <option value="Mas">Mas</option>
                                        <option value="Mbak">Mbak</option>
                                        <option value="Bro">Bro</option>
                                        <option value="Sis">Sis</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <!-- Input Panggilan -->
                                <div class="form-group mt-2">
                                    <label for="panggilan">Nama Panggilan</label>
                                    <input v-model="form.panggilan" type="text" class="form-control" id="panggilan"
                                        required placeholder="Masukkan Nama Panggilan User" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <!-- Input Nama -->
                                <div class="form-group mt-2">
                                    <label for="name">Nama Lengkap</label>
                                    <input v-model="form.name" type="text" class="form-control" id="name" required
                                        placeholder="Masukkan Nama User" />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <!-- Input Nama -->
                                <div class="form-group mt-2">
                                    <label for="phone">Nomor WhatsApp</label>
                                    <input v-model="form.phone" type="text" class="form-control" id="phone" required
                                        placeholder="Masukkan Nomor WhatsApp" />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <!-- Input Email -->
                                <div class="form-group mt-2">
                                    <label for="email">Email User</label>
                                    <input v-model="form.email" type="email" class="form-control" id="email" required
                                        placeholder="Masukkan Email User" />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <!-- Input Jenis Kelamin -->
                                <div class="form-group mt-2">
                                    <label for="jenis_kelamin">Jenis Kelamin</label>
                                    <select class="form-control" id="jenis_kelamin" v-model="form.jenis_kelamin">
                                        <option value="" selected disabled>Pilih Satu</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mt-2">
                                    <label for="lp">Landingpage</label>
                                    <select class="form-control" id="lp" v-model="form.lp">
                                        <option value="" selected disabled>Pilih Satu</option>
                                        <option value="1">Aktif</option>
                                        <option value="2">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <!-- Input Alamat -->
                                <div class="form-group mt-2">
                                    <label for="alamat">Alamat</label>
                                    <textarea v-model="form.alamat" class="form-control" id="alamat" required
                                        placeholder="Masukkan Alamat User"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mt-2">
                                    <label for="industry_profile">Profil Bisnis / SaaS Mode</label>
                                    <select id="industry_profile" v-model="form.industry_profile" class="form-control" @change="handleIndustryChange">
                                        <option value="" disabled>Pilih Profil Bisnis</option>
                                        <option value="corporate">🏢 Perusahaan / Bisnis / Dagang</option>
                                        <option value="fnb">🍔 F&B / Kuliner / Restoran</option>
                                        <option value="service">🔧 Jasa Servis, Reparasi & Maintenance</option>
                                        <option value="school">🏫 Pendidikan / Sekolah / Akademi</option>
                                        <option value="healthcare">🏥 Jasa Kesehatan / Klinik / Apotek</option>
                                        <option value="community">👥 Komunitas / Sosial / Yayasan</option>
                                        <option value="hospitality">🏨 Perhotelan & Kos-Kosan</option>
                                        <option value="automotive">🚗 Otomotif & Bengkel Kendaraan</option>
                                        <option value="wellness">🏋️ Kebugaran, Salon & Kecantikan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mt-2">
                                    <label for="industry_sub_profile">Sub Bisnis</label>
                                    <select id="industry_sub_profile" v-model="form.industry_sub_profile" class="form-control">
                                        <option value="" disabled>Pilih Sub Bisnis</option>
                                        <option v-for="sub in availableSubProfiles" :key="sub.value" :value="sub.value">
                                            {{ sub.label }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 mt-4">
                                <h6 class="fw-bold mb-3 border-bottom pb-2">Paket & Hak Akses Aplikasi</h6>
                                
                                <!-- EKOSISTEM -->
                                <p class="text-muted small fw-bold mb-2">EKOSISTEM</p>
                                <div class="row mb-3">
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="access_toko_pintar" v-model="form.access_toko_pintar">
                                            <label class="form-check-label fw-medium ms-2" for="access_toko_pintar">Toko Pintar</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="access_pos" v-model="form.access_pos">
                                            <label class="form-check-label fw-medium ms-2" for="access_pos">POS Kasir</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="access_calculator" v-model="form.access_calculator">
                                            <label class="form-check-label fw-medium ms-2" for="access_calculator">Kalkulator Pintar</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="access_attendance" v-model="form.access_attendance">
                                            <label class="form-check-label fw-medium ms-2" for="access_attendance">Absensi</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="access_hrd_payroll" v-model="form.access_hrd_payroll">
                                            <label class="form-check-label fw-medium ms-2" for="access_hrd_payroll">Kelola HRD & Payroll</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="access_finance" v-model="form.access_finance">
                                            <label class="form-check-label fw-medium ms-2" for="access_finance">Keuangan & Akuntansi</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="access_manajemen_aset" v-model="form.access_manajemen_aset">
                                            <label class="form-check-label fw-medium ms-2" for="access_manajemen_aset">Manajemen Aset</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="access_inventory" v-model="form.access_inventory">
                                            <label class="form-check-label fw-medium ms-2" for="access_inventory">Gudang & Manufaktur</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="access_crm" v-model="form.access_crm">
                                            <label class="form-check-label fw-medium ms-2" for="access_crm">Data Jelajah / CRM</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- TOOLS -->
                                <p class="text-muted small fw-bold mb-2">TOOLS</p>
                                <div class="row mb-3">
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="access_ams" v-model="form.access_ams">
                                            <label class="form-check-label fw-medium ms-2" for="access_ams">Ai Media Studio</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="access_apk" v-model="form.access_apk">
                                            <label class="form-check-label fw-medium ms-2" for="access_apk">APK Mobile Agen</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- WHATSAPP OFFICIAL -->
                                <p class="text-muted small fw-bold mb-2">WHATSAPP OFFICIAL</p>
                                <div class="row mb-3">
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="access_wom" v-model="form.access_wom">
                                            <label class="form-check-label fw-medium ms-2" for="access_wom">WA Official (WOM)</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- SEO & MARKETPLACE -->
                                <p class="text-muted small fw-bold mb-2">SEO & MARKETPLACE</p>
                                <div class="row mb-3">
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="access_seo" v-model="form.access_seo">
                                            <label class="form-check-label fw-medium ms-2" for="access_seo">SEO & Marketplace</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="access_sosial_media" v-model="form.access_sosial_media">
                                            <label class="form-check-label fw-medium ms-2" for="access_sosial_media">Sosial Media Manajemen</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="access_local_seo" v-model="form.access_local_seo">
                                            <label class="form-check-label fw-medium ms-2" for="access_local_seo">Local SEO & Review</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>

<script>
import { Inertia } from "@inertiajs/inertia";

export default {
    props: {
        setting: Object, // Mendapatkan data setting yang ingin diedit dari props
    },
    data() {

        return {
            isLoading: false,
            // Data form untuk menampung input pengguna
            form: {
                name: this.setting ? this.setting.name : "",
                email: this.setting ? this.setting.email : "",
                phone: this.setting ? this.setting.phone : "",
                jenis_kelamin: this.setting ? this.setting.jenis_kelamin : "",
                alamat: this.setting ? this.setting.alamat : "",
                sapaan: this.setting ? this.setting.sapaan : "",
                panggilan: this.setting ? this.setting.panggilan : "",
                lp: this.setting ? this.setting.lp : "",
                industry_profile: this.setting ? (this.setting.industry_profile || "") : "",
                industry_sub_profile: this.setting ? (this.setting.industry_sub_profile || "") : "",
                access_toko_pintar: this.setting && this.setting.access_toko_pintar !== undefined ? !!this.setting.access_toko_pintar : false,
                access_pos: this.setting && this.setting.access_pos !== undefined ? !!this.setting.access_pos : false,
                access_calculator: this.setting && this.setting.access_calculator !== undefined ? !!this.setting.access_calculator : false,
                access_attendance: this.setting && this.setting.access_attendance !== undefined ? !!this.setting.access_attendance : false,
                access_hrd_payroll: this.setting && this.setting.access_hrd_payroll !== undefined ? !!this.setting.access_hrd_payroll : false,
                access_finance: this.setting && this.setting.access_finance !== undefined ? !!this.setting.access_finance : false,
                access_manajemen_aset: this.setting && this.setting.access_manajemen_aset !== undefined ? !!this.setting.access_manajemen_aset : false,
                access_inventory: this.setting && this.setting.access_inventory !== undefined ? !!this.setting.access_inventory : false,
                access_crm: this.setting && this.setting.access_crm !== undefined ? !!this.setting.access_crm : false,
                access_ams: this.setting && this.setting.access_ams !== undefined ? !!this.setting.access_ams : false,
                access_apk: this.setting && this.setting.access_apk !== undefined ? !!this.setting.access_apk : false,
                access_wom: this.setting && this.setting.access_wom !== undefined ? !!this.setting.access_wom : false,
                access_seo: this.setting && this.setting.access_seo !== undefined ? !!this.setting.access_seo : false,
                access_sosial_media: this.setting && this.setting.access_sosial_media !== undefined ? !!this.setting.access_sosial_media : false,
                access_local_seo: this.setting && this.setting.access_local_seo !== undefined ? !!this.setting.access_local_seo : false
            },
            subProfilesMap: {
                fnb: [
                    { value: 'quick_service', label: 'Cepat Saji (Kasir Depan)' },
                    { value: 'table_service', label: 'Restoran (Kasir + Nomor Meja)' },
                    { value: 'cafe', label: 'Kafe / Coffee Shop' },
                    { value: 'food_court', label: 'Food Court / Kiosk' },
                ],
                corporate: [
                    { value: 'retail', label: 'Retail / Toko Barang' },
                    { value: 'distributor', label: 'Distributor / Grosir' },
                    { value: 'manufacturing', label: 'Manufaktur / Pabrik' },
                    { value: 'b2b_service', label: 'Jasa B2B / Konsultan' },
                ],
                service: [
                    { value: 'repair', label: 'Reparasi Elektronik / Gadget' },
                    { value: 'home_service', label: 'Jasa Panggilan (AC, Ledeng, dll)' },
                    { value: 'cleaning', label: 'Cleaning Service / Laundry' },
                ],
                school: [
                    { value: 'kindergarten', label: 'TK / PAUD' },
                    { value: 'primary', label: 'SD / SMP / SMA' },
                    { value: 'university', label: 'Universitas / Perguruan Tinggi' },
                    { value: 'course', label: 'Bimbel / Kursus' },
                ],
                healthcare: [
                    { value: 'clinic', label: 'Klinik Umum / Gigi' },
                    { value: 'pharmacy', label: 'Apotek' },
                    { value: 'hospital', label: 'Rumah Sakit' },
                    { value: 'lab', label: 'Laboratorium Medik' },
                ],
                community: [
                    { value: 'foundation', label: 'Yayasan / Panti Asuhan' },
                    { value: 'club', label: 'Klub Hobi / Olahraga' },
                    { value: 'religious', label: 'Rumah Ibadah' },
                ],
                hospitality: [
                    { value: 'hotel', label: 'Hotel / Resort' },
                    { value: 'guest_house', label: 'Guest House / Kos-Kosan' },
                    { value: 'villa', label: 'Villa / Penginapan' },
                ],
                automotive: [
                    { value: 'workshop', label: 'Bengkel Mobil / Motor' },
                    { value: 'car_wash', label: 'Cuci Mobil / Motor' },
                    { value: 'dealership', label: 'Dealer Kendaraan' },
                ],
                wellness: [
                    { value: 'salon', label: 'Salon / Barbershop' },
                    { value: 'gym', label: 'Gym / Fitness Center' },
                    { value: 'spa', label: 'Spa / Pijat Refleksi' },
                ],
            }
        };
    },
    computed: {
        availableSubProfiles() {
            if (!this.form.industry_profile) return [];
            return this.subProfilesMap[this.form.industry_profile] || [];
        }
    },

    methods: {
        handleIndustryChange() {
            this.form.industry_sub_profile = '';
        },
        // Menangani submit form menggunakan Inertia.js untuk edit
        onSubmit() {
            // Kirim data ke backend menggunakan Inertia
            this.$inertia
                .put(`/users/${this.setting.id}`, this.form) // Menggunakan PUT untuk update data
                .then(() => {
                    // Jika berhasil, beri tahu user dan reset form
                    alert("User berhasil diperbarui!");
                })
                .catch((error) => {
                    console.error("Error submitting form:", error);
                    alert("Gagal memperbarui User.");
                });
        },

        goBack() {
            this.$inertia.get("/users");
        },
    },
    mounted() {
        Inertia.on("start", () => {
            this.isLoading = true;

        });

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