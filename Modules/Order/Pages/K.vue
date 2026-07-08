<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="content-page-header d-flex justify-content-between">
                    <h5>Order</h5>
                    <!-- Tombol Add -->
                    <button class="btn btn-primary btn-sm" @click="goToAddPage">
                        <i class="fa fa-plus"></i> Order Baru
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
                                <a-input v-model:value="searchTerm" placeholder="Search..."
                                    class="mb-3 col-md-2 end-0" />
                                <a-table class="stripped table-hover" :columns="columns" :data-source="filteredData"
                                    :row-key="'id'" :pagination="{
                                        current: currentPage,
                                        pageSize: pageSize,
                                        total: filteredData.length,
                                        showSizeChanger: true,
                                        showQuickJumper: true
                                    }" @change="handleTableChange">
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
                                        <!-- Info Device -->
                                        <template v-if="column.key === 'approve'">
                                            <div>
                                                <p>
                                                    <strong>{{
                                                        record.approve ||
                                                        "Order belum diapprove"
                                                        }}</strong>
                                                </p>
                                            </div>
                                        </template>
                                        <!-- Status -->
                                        <template v-if="column.key === 'Status'">
                                            <div>
                                                <button class="btn btn-sm btn-success" @click="approve(record.id)"
                                                    v-if="record.status === 0">
                                                    Approve
                                                </button>

                                                <button class="btn btn-sm btn-secondary disabled"
                                                    v-if="record.status === 1">
                                                    Approved
                                                </button>
                                                <!-- <p v-if="record.status == 0">test</p>
                                                <p v-else>test2</p> -->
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
                                                    deleteKarantina(record.id)
                                                    ">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </template>
                                    </template>
                                </a-table>
                                <!-- Pagination -->
                                <!-- <div class="d-flex justify-content-between mt-3">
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
                                </div> -->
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
    props: ["karantina"], // Data yang diterima dari backend
    data() {
        return {
            searchTerm: "",
            currentPage: 1,
            pageSize: 10,
            isLoading: false,
            columns: [
                {
                    title: "No", // Kolom nomor urut
                    key: "no",
                    scopedSlots: { customRender: "no" },
                    className: "text-center",
                },
                {
                    title: "Nama", // Kolom User ID dan Device ID
                    key: "name",
                    dataIndex: "name",

                },
                {
                    title: "Phone", // Kolom User ID dan Device ID
                    key: "phone",
                    dataIndex: "phone",

                },
                {
                    title: "Produk", // Kolom User ID dan Device ID
                    key: "produk",
                    dataIndex: "produk",

                },
                {
                    title: "Email", // Kolom User ID dan Device ID
                    key: "email",
                    dataIndex: "email",
                    className: "text-center",
                },
                {
                    title: "Jenis",
                    key: "paket",
                    dataIndex: "paket",
                    className: "text-center",
                },
                {
                    title: "Bulan",
                    key: "sewa",
                    dataIndex: "sewa",
                    className: "text-center",
                },
                {
                    title: "Status", // Kolom User ID dan Device ID
                    key: "Status",
                    scopedSlots: { customRender: "Status" },
                    className: "text-center",
                },
                {
                    title: "Tanggal Approve",
                    key: "approve",
                    scopedSlots: { customRender: "approve" },
                    className: "text-center",
                },
                {
                    title: "Action", // Kolom untuk tombol Edit & Delete
                    key: "Action",
                    scopedSlots: { customRender: "Action" },
                    className: "text-center",
                },
            ],
            total: 0, // Default nilai total
            currentPage: 1, // Default nilai halaman pertama
            data: [], // Default data kosong
        };
    },
    computed: {
        // Computed property untuk memeriksa data settings dan mengupdate nilai properti
        filteredData() {
            if (!this.searchTerm) {
                return this.karantina;
            }
            const term = this.searchTerm.toLowerCase();
            // Contoh filtering: mencari kecocokan pada semua field string dalam objek
            return this.karantina.filter((item) =>
                Object.keys(item).some(
                    (key) =>
                        item[key] &&
                        typeof item[key] === "string" &&
                        item[key].toLowerCase().includes(term)
                )
            );
        },
    },
    watch: {
        // Menangani perubahan pada props 'settings'
        karantina(newKarantina) {
            if (newKarantina) {
                this.total = newKarantina.total || 0;
                this.currentPage = newKarantina.current_page || 1;
                this.data = newKarantina.data || [];
            }
        },
    },
    methods: {
        handleTableChange(pagination) {
            this.currentPage = pagination.current;
            this.pageSize = pagination.pageSize;
        },
        // Fungsi untuk navigasi ke halaman tambah
        goToAddPage() {
            this.$inertia.visit("/order/create"); // Ganti dengan URL yang sesuai
        },

        // Fungsi untuk navigasi ke halaman edit
        goToEditPage(id) {
            this.$inertia.visit(`/order/${id}/edit`); // Ganti dengan URL yang sesuai
        },

        // Fungsi untuk menghapus setting dengan Inertia
        deleteKarantina(id) {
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
                    this.$inertia.delete(
                        `/order/${id}`

                    );
                    Swal.fire("Deleted!", "User berhasil dihapus.", "success");
                }
            });
        },

        // Fungsi untuk menyetujui order
        approve(id) {
            Swal.fire({
                title: "Apakah Anda yakin?",
                text: "Anda ingin menyetujui order ini!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, Setuju!",
            }).then((result) => {
                if (result.isConfirmed) {
                    // Mengirim permintaan POST ke controller
                    this.$inertia.post(
                        `/order/${id}/approve`
                    );
                    Swal.fire(
                        "Approved!",
                        "Order berhasil disetujui.",
                        "success"
                    );
                }
            });
        },
    },
    mounted() {

        Inertia.on("start", () => {
            this.isLoading = true;
            // console.log("Loading...");
        });

        Inertia.on("finish", () => {
            this.isLoading = false;
            // console.log("Finish...");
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
