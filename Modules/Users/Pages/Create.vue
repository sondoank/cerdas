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
                    <h5>Tambah User</h5>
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
                                <button type="button" class="btn btn-secondary" @click="backPage()">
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
                                    <select class="form-select" id="sapaan" v-model="form.sapaan">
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
                                    <input v-model="form.panggilan" type="text" class="form-control" id="panggilan" required
                                        placeholder="Masukkan Nama Panggilan User" />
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
                                    <label for="email">Email User</label>
                                    <input v-model="form.email" type="email" class="form-control" id="email" required
                                        placeholder="Masukkan Email User" />
                                </div>
                            </div>
                            <div class="col-md-4">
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
                            <div class="col-md-12">
                                <!-- Input Alamat -->
                                <div class="form-group mt-2">
                                    <label for="alamat">Alamat</label>
                                    <textarea v-model="form.alamat" class="form-control" id="alamat" required
                                        placeholder="Masukkan Alamat User"></textarea>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mt-2">
                                    <label for="paket">Jenis paket</label>
                                    <select v-model="form.paket" class="form-select" id="paket" required>
                                        <option value="" selected disabled>Pilih Jenis Paket</option>
                                        <option value="Trial">Trial</option>
                                        <option value="Pro">Pro</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4" v-if="form.paket == 'Pro'">
                                <div class="form-group mt-2">
                                    <label for="paket">Produk</label>
                                    <select v-model="form.produk" class="form-select" id="produk">
                                        <option value="" selected disabled>Pilih Produk</option>
                                        <option v-for="produk in produks" :key="produk.id" :value="produk.id">
                                            {{ produk.name }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4" v-if="form.paket == 'Pro'">
                                <div class="form-group mt-2">
                                    <label for="sewa">Sewa</label>
                                    <select v-model="form.sewa" class="form-select" id="sewa">
                                        <option value="" selected disabled>Pilih Jenis Sewa</option>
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
        produks: Object,
    },
    data() {
        return {
            isLoading: false,
            // Data form untuk menampung input pengguna
            form: {
                sapaan: "",
                panggilan: "",
                name: "",
                email: "",
                phone: "",
                jenis_kelamin: "",
                alamat: "",
                produk: "",
                paket: "",
                sewa: "",
            },
        };
    },
    methods: {
        // Menangani submit form menggunakan Inertia.js
        onSubmit() {
            // Kirim data ke backend menggunakan Inertia
            this.$inertia
                .post("/users", this.form)
                .then(() => {
                    // Jika berhasil, beri tahu user dan reset form
                    alert("User berhasil ditambahkan!");
                    this.resetForm();
                })
                .catch((error) => {
                    console.error("Error submitting form:", error);
                    alert("Gagal menambahkan User.");
                });
        },

        // Reset form
        resetForm() {
            this.form.sapaan = "";
            this.form.panggilan = "";
            this.form.name = "";
            this.form.email = "";
            this.form.phone = "";
            this.form.jenis_kelamin = "";
            this.form.alamat = "";
            this.form.produk = "";
            this.form.paket = "";
            this.form.sewa = "";
        },

        // Kembali ke halaman sebelumnya
        backPage() {
            this.$inertia.visit("/users");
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