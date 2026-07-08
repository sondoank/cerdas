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
                    <h5>Edit Produk</h5>
                </div>
            </div>

            <!-- Kolom kiri (user_id, device_id) -->
            <form @submit.prevent="onSubmit">
                <div class="card">
                    <div class="card-body">
                        <!-- Tombol simpan di pojok kanan atas -->
                        <div class="row">
                            <div class="d-flex justify-content-end mb-3">
                                <button type="button" class="btn btn-secondary" @click="backPage()">
                                    Kembali
                                </button>
                                &nbsp; &nbsp;
                                <button type="submit" class="btn btn-primary">
                                    Simpan Produk
                                </button>
                            </div>

                            <!-- User Select -->
                            <div class="col-md-4">
                                <div class="form-group mt-2">
                                    <label for="user_id">User</label>
                                    <select v-model="form.user_id" class="form-control" id="user_id" required>
                                        <option value="">Pilih User</option>
                                        <option v-for="user in users" :key="user.id" :value="user.id">
                                            {{ user.name }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <!-- Limitation Input -->
                            <div class="col-md-4">
                                <div class="form-group mt-2">
                                    <label for="limitation">Limitation</label>
                                    <input v-model="form.limitation" type="number" class="form-control" id="limitation"
                                        required placeholder="Masukkan Limitation" />
                                </div>
                            </div>

                            <!-- WA Type Select -->
                            <div class="col-md-4">
                                <div class="form-group mt-2">
                                    <label for="wa_type">WA Type</label>
                                    <select v-model="form.wa_type" class="form-control" id="wa_type" required>
                                        <option value="">Pilih WA Type</option>
                                        <option v-for="type in waTypes" :key="type.id" :value="type.id">
                                            {{ type.title }}
                                        </option>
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
        // Kirim data produk yang ingin diedit melalui props
        setting: Object,
    },
    data() {
        return {
            isLoading: false,
            // Data form untuk menampung input pengguna
            form: {
                user_id: this.setting ? this.setting.user_id : "",
                limitation: this.setting ? this.setting.limitation : "",
                wa_type: this.setting ? this.setting.wa_type : "",
            },
            users: [],
            waTypes: [],
        };
    },
    mounted() {
        // Ambil data user dan waType dari backend

        if (this.setting && this.setting.id) {
            this.form.id = this.setting.id; // Pastikan form.id di-set dengan benar
        }

        this.users = this.$page.props.users || [];
        this.waTypes = this.$page.props.waTypes || [];
    },
    methods: {
        onSubmit() {
            // Kirim data ke backend menggunakan Inertia
            this.$inertia
                .put(`/produk/${this.form.id}`, this.form)
                .then(() => {
                    // Jika berhasil, beri tahu user dan reset form
                    alert("Produk berhasil diperbarui!");
                    this.resetForm();
                })
                .catch((error) => {
                    console.error("Error submitting form:", error);
                    alert("Gagal memperbarui Produk.");
                });
        },
        // Kembali ke halaman sebelumnya
        backPage() {
            this.$inertia.visit("/produk");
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
