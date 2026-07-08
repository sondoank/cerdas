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
                <div class="content-page-header d-flex justify-content-between">
                    <h5>Produk</h5>
                    <!-- Tombol Add -->
                    <button class="btn btn-primary btn-sm" @click="goToAddPage">
                        <i class="fa fa-plus"></i> Produk Baru
                    </button>
                </div>
            </div>
            <!-- Table -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card-table">
                        <div class="card-body">
                            <div v-if="$page.props.flash.success" class="alert alert-success">
                                {{ $page.props.flash.success }}
                            </div>
                            <div v-if="$page.props.flash.error" class="alert alert-danger">
                                {{ $page.props.flash.error }}
                            </div>
                            <div class="table-responsive">
                                <a-table class="stripped table-hover" :columns="columns" :data-source="data">
                                    <template #bodyCell="{ column, record, index }">
                                        <!-- Nomor Urut -->
                                        <template v-if="column.key === 'no'">
                                            <div>
                                                {{
                                                    index +
                                                    1 +
                                                    (currentPage - 1) * 10
                                                }}
                                            </div>
                                        </template>
                                        <!-- Action (Edit & Delete) -->
                                        <template v-if="column.key === 'Action'">
                                            <div>
                                                <button class="btn btn-sm btn-warning" @click="
                                                    goToEditPage(record.id)
                                                    ">
                                                    <i class="fa fa-pen"></i>
                                                </button>
                                                &nbsp;
                                                <button class="btn btn-sm btn-danger" @click="
                                                    deleteSetting(record.id)
                                                    ">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </template>
                                    </template>
                                </a-table>
                                <!-- Pagination -->
                                <div class="d-flex justify-content-between mt-3">
                                    <div>
                                        <vue-awesome-paginate :total-items="total" v-model="currentPage"
                                            :items-per-page="10" :max-pages-shown="5" @click="onChange" />
                                    </div>
                                    <div>
                                        <p class="text-muted mb-0" :key="currentPage">
                                            Page {{ currentPage }} of
                                            {{ Math.ceil(total / 10) }} (Total
                                            {{ total }} records)
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Table -->
        </div>
    </div>
</template>

<script>
import { Inertia } from "@inertiajs/inertia";
export default {
    props: ["settings"], // Data yang diterima dari backend
    data() {
        return {
            isLoading: false,
            columns: [
                {
                    title: "No", // Kolom nomor urut
                    key: "no",
                    scopedSlots: { customRender: "no" },
                },
                {
                    title: "User", // Kolom User ID dan Device ID
                    key: "user_id",
                    dataIndex: "user_id",
                },
                {
                    title: "Limitation",
                    key: "limitation",
                    dataIndex: "limitation",
                },
                {
                    title: "WA Type", // Kolom status device
                    dataIndex: "wa_type",
                    key: "wa_type",
                },
                {
                    title: "Action", // Kolom untuk tombol Edit & Delete
                    key: "Action",
                    scopedSlots: { customRender: "Action" },
                },
            ],
            total: 0, // Default nilai total
            currentPage: 1, // Default nilai halaman pertama
            data: [], // Default data kosong
        };
    },
    computed: {
        // Computed property untuk memeriksa data settings dan mengupdate nilai properti
        hasSettingsData() {
            return this.settings && Array.isArray(this.settings.data);
        },
    },
    watch: {
        // Menangani perubahan pada props 'settings'
        settings(newSettings) {
            if (newSettings) {
                this.total = newSettings.total || 0;
                this.currentPage = newSettings.current_page || 1;
                this.data = newSettings.data || [];
            }
        },
    },
    methods: {
        onChange(page) {
            // Navigasi dengan pagination
            this.$inertia.get(`/produk?page=${page}`);
        },

        // Fungsi untuk navigasi ke halaman tambah
        goToAddPage() {
            this.$inertia.visit("/produk/create"); // Ganti dengan URL yang sesuai
        },

        // Fungsi untuk navigasi ke halaman edit
        goToEditPage(id) {
            this.$inertia.visit(`/produk/${id}/edit`); // Ganti dengan URL yang sesuai
        },

        // Fungsi untuk menghapus setting dengan Inertia
        deleteSetting(id) {
            Swal.fire({
                title: "Apakah Anda yakin?",
                text: "Anda tidak akan dapat mengembalikan ini!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, hapus!",
            }).then((result) => {
                if (result.isConfirmed) {
                    // Mengirim permintaan DELETE ke controller
                    this.$inertia.delete(`/produk/${id}`
                        // ,                 {
                        //     onSuccess: () => {
                        //         // Jika penghapusan berhasil, hapus data dari frontend
                        //         this.data = this.data.filter(
                        //             (record) => record.id !== id
                        //         );
                        //     },
                        //     onError: (error) => {
                        //         console.error("Error deleting setting:", error);
                        //     },
                        // }
                    );
                    Swal.fire("Deleted!", "Produk berhasil dihapus.", "success");
                }
            });
        },
    },
    mounted() {
        if (this.hasSettingsData) {
            this.total = this.settings.total;
            this.currentPage = this.settings.current_page;
            this.data = this.settings.data;
        }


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

th.ant-table-cell {
    text-align: center !important;
}

.ant-select-selector {
    padding: 0px 10px !important;
}
</style>
