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
                    <h5>Edit Order</h5>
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
                                    Simpan Order
                                </button>
                            </div>
                            <div class="col-md-4">
                                <!-- Input Sapaan -->
                                <div class="form-group mt-2">
                                    <label for="sapaan">Sapaan</label>
                                    <select v-model="form.sapaan" class="form-select" id="sapaan">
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
                                        required placeholder="Masukkan Nama Panggilan" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <!-- Input Nama -->
                                <div class="form-group mt-2">
                                    <label for="name">Nama Lengkap</label>
                                    <input v-model="form.name" type="text" class="form-control" id="name" required
                                        placeholder="Masukkan Nama Lengkap" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <!-- Input JK -->
                                <div class="form-group mt-2">
                                    <label for="jenis_kelamin">Jenis Kelamin</label>
                                    <select v-model="form.jenis_kelamin" class="form-select" id="jenis_kelamin"
                                        required>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <!-- Input Email -->
                                <div class="form-group mt-2">
                                    <label for="phone">Nomor WhatsApp</label>
                                    <input v-model="form.phone" type="number" class="form-control" id="phone" required
                                        placeholder="Masukkan Nomor WhatsApp" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <!-- Input Email -->
                                <div class="form-group mt-2">
                                    <label for="email">Email</label>
                                    <input v-model="form.email" type="email" class="form-control" id="email" required
                                        placeholder="Masukkan Email" />
                                </div>
                            </div>
                            <div class="col-md-12">
                                <!-- Input Alamat -->
                                <div class="form-group mt-2">
                                    <label for="alamat">Alamat</label>
                                    <textarea v-model="form.alamat" class="form-control" id="alamat" rows="3" required
                                        placeholder="Masukkan Alamat"></textarea>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mt-2">
                                    <label for="paket">Jenis paket</label>
                                    <select v-model="form.paket" class="form-select" id="paket" required>
                                        <option value="" selected disabled>Pilih Jenis paket</option>
                                        <option value="Trial">Trial</option>
                                        <option value="Pro">Pro</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4" v-if="form.paket == 'Pro'">
                                <div class="form-group mt-2">
                                    <label for="produk">produk</label>
                                    <select v-model="selectedProduk" class="form-select" id="produk">
                                        <option value="" selected disabled>Pilih produk</option>
                                        <option v-for="produk in produks" :key="produk.id" :value="produk.id">
                                            {{ produk.name }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4" v-if="form.paket == 'Pro'">
                                <div class="form-group mt-2">
                                    <label for="sewa">Sewa</label>
                                    <select v-model="form.sewa" class="form-select" id="sewa">
                                        <option value="" selected disabled>Pilih Jenis sewa</option>
                                        <option value="1">1 Bulan</option>
                                        <option value="6">6 Bulan</option>
                                        <option value="12">12 Bulan</option>
                                    </select>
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
        produks: Object,
    },
    data() {
        return {
            isLoading: false,
            // Data form untuk menampung input pengguna
            form: {
                sapaan: this.setting ? this.setting.sapaan : "",
                panggilan: this.setting ? this.setting.panggilan : "",
                name: this.setting ? this.setting.name : "",
                email: this.setting ? this.setting.email : "",
                jenis_kelamin: this.setting ? this.setting.jenis_kelamin : "",
                phone: this.setting ? this.setting.phone : "",
                alamat: this.setting ? this.setting.alamat : "",
                paket: this.setting ? this.setting.paket : "",
                produk: this.setting ? this.setting.produk : "",
                sewa: this.setting ? this.setting.sewa : "",
            },
        };
    },

    methods: {
        // Menangani submit form menggunakan Inertia.js untuk edit
        onSubmit() {
            // Kirim data ke backend menggunakan Inertia
            this.$inertia
                .put(`/order/${this.setting.id}`, this.form) // Menggunakan PUT untuk update data
                .then(() => {
                    // Jika berhasil, beri tahu user dan reset form
                    alert("Order berhasil diperbarui!");
                })
                .catch((error) => {
                    console.error("Error submitting form:", error);
                    alert("Gagal memperbarui Order.");
                });
        },

        goBack() {
            this.$inertia.get("/order");
        },
    },
    computed: {
        selectedProduk: {
            get() {
                // Jika form.produk sudah berupa id yang terdapat dalam produks, kembalikan nilainya
                const foundById = this.produks.find(
                    (p) => p.id === this.form.produk
                );
                if (foundById) {
                    return this.form.produk;
                }
                // Jika tidak, coba cari produk yang sesuai berdasarkan nama
                const foundByName = this.produks.find(
                    (p) => p.name === this.form.produk
                );
                if (foundByName) {
                    // Update nilai form.produk menjadi id sehingga kedepannya akan sesuai
                    this.form.produk = foundByName.id;
                    return foundByName.id;
                }
                return "";
            },
            set(value) {
                this.form.produk = value;
            },
        },
    },
    mounted() {
        Inertia.on("start", () => {
            this.isLoading = true;
        });

        // console.log(this.produks, this.setting);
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
