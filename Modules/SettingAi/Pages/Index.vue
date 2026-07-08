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
                    <h5>{{ $t("setting_ai.title") }}</h5>
                    <!-- Tombol Add & Manage Keys -->
                    <div class="d-flex gap-2 align-items-center">
                        <button v-if="$page.props.auth.role_id === 1" class="btn-manage-custom" @click="$inertia.visit('/ai-api-key')">
                            <i class="fa fa-key"></i> <span>{{ $t("setting_ai.manage_api_keys") }}</span>
                        </button>
                        <button class="btn-create-custom" @click="goToAddPage">
                            <i class="fa fa-plus-circle" style="font-size: 1.05rem;"></i> <span>{{ $t("setting_ai.add_new") }}</span>
                        </button>
                    </div>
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

            <!-- Tutorial Section -->
            <div class="row mt-4 mb-5">
                <div class="col-sm-12">
                    <div class="card bg-white shadow-sm border-0 rounded-3">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4">
                            <h4 class="card-title text-primary fw-bold mb-0">
                                <i class="fas fa-brain me-2"></i>{{ $t("setting_ai.tutorial_title") }}
                            </h4>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">{{ $t("setting_ai.tutorial_desc") }}</p>
                            
                            <div class="row g-4">
                                <!-- Guide 1: Judul -->
                                <div class="col-md-4">
                                    <div class="p-3 border rounded-3 h-100 bg-light-subtle">
                                        <h6 class="fw-bold text-dark mb-3">
                                            <i class="fas fa-tag text-primary me-2"></i>{{ $t("setting_ai.guide_1_title") }}
                                        </h6>
                                        <p class="small text-secondary mb-0"><span v-html="$t('setting_ai.guide_1_desc')"></span></p>
                                    </div>
                                </div>

                                <!-- Guide 2: Prompt AI -->
                                <div class="col-md-4">
                                    <div class="p-3 border rounded-3 h-100 bg-light-subtle">
                                        <h6 class="fw-bold text-dark mb-3">
                                            <i class="fas fa-keyboard text-warning me-2"></i>{{ $t("setting_ai.guide_2_title") }}
                                        </h6>
                                        <p class="small text-secondary mb-0"><span v-html="$t('setting_ai.guide_2_desc')"></span></p>
                                    </div>
                                </div>

                                <!-- Guide 3: Tips Power -->
                                <div class="col-md-4">
                                    <div class="p-3 border rounded-3 h-100 bg-light-subtle">
                                        <h6 class="fw-bold text-dark mb-3">
                                            <i class="fas fa-bolt text-danger me-2"></i>{{ $t("setting_ai.guide_3_title") }}
                                        </h6>
                                        <p class="small text-secondary mb-0"><span v-html="$t('setting_ai.guide_3_desc')"></span></p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="alert alert-info mt-4 mb-0 rounded-4 border-0 bg-info-subtle text-info-emphasis">
                                <div class="d-flex">
                                    <i class="fas fa-magic mt-1 me-3 fs-5"></i>
                                    <div>
                                        <span v-html="$t('setting_ai.pro_tips')"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Tutorial Section -->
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
                    title: this.$t("setting_ai.table_no"), // Kolom nomor urut
                    key: "no",
                    scopedSlots: { customRender: "no" },
                    className: "text-center",
                },
                {
                    title: this.$t("setting_ai.table_user_id"), // Kolom User ID dan Device ID
                    key: "user_id",
                    dataIndex: "user_id",
                    className: "text-center",
                },
                {
                    title: this.$t("setting_ai.table_title"), // Kolom User ID dan Device ID
                    key: "title",
                    dataIndex: "title",
                    className: "text-center",
                },
                // {
                //     title: this.$t("setting_ai.table_prompt"),
                //     dataIndex: "prompt_ai",
                //     key: "prompt_ai",
                // },
                {
                    title: this.$t("setting_ai.table_prompt"),
                    dataIndex: "prompt_ai",
                    key: "prompt_ai",
                    customRender: ({ text }) => {
                        // Mengatur panjang teks maksimal
                        const maxLength = 50;
                        return text.length > maxLength
                            ? `${text.substring(0, maxLength)}...`
                            : text;
                    },
                    className: "text-center",
                },
                {
                    title: this.$t("setting_ai.table_action"), // Kolom untuk tombol Edit & Delete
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
            this.$inertia.get(`/setting-ai?page=${page}`);
        },

        // Fungsi untuk navigasi ke halaman tambah
        goToAddPage() {
            this.$inertia.visit("/setting-ai/create"); // Ganti dengan URL yang sesuai
        },

        // Fungsi untuk navigasi ke halaman edit
        goToEditPage(id) {
            this.$inertia.visit(`/setting-ai/${id}/edit`); // Ganti dengan URL yang sesuai
        },

        // Fungsi untuk menghapus setting dengan Inertia
        deleteSetting(id) {
            Swal.fire({
                title: this.$t("setting_ai.delete_confirm_title"),
                text: this.$t("setting_ai.delete_confirm_desc"),
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: this.$t("setting_ai.btn_delete_confirm"),
            }).then((result) => {
                if (result.isConfirmed) {
                    // Mengirim permintaan DELETE ke controller
                    this.$inertia.delete(
                        `/setting-ai/${id}`
                        // , {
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
                    Swal.fire(
                        this.$t("setting_ai.delete_success_title"),
                        this.$t("setting_ai.delete_success_desc"),
                        "success"
                    );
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
:deep(.ant-table-cell) {
    white-space: normal;
}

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

<style scoped>
.btn-create-custom {
    background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%) !important;
    border: none !important;
    color: white !important;
    border-radius: 50px !important;
    padding: 10px 24px !important;
    font-weight: 700 !important;
    font-size: 0.88rem !important;
    letter-spacing: -0.2px !important;
    box-shadow: 0 4px 15px rgba(79, 70, 229, 0.25) !important;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    text-decoration: none !important;
}

.btn-create-custom:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 25px rgba(79, 70, 229, 0.4) !important;
    filter: brightness(1.08) !important;
    color: white !important;
}

.btn-create-custom:active {
    transform: translateY(0) !important;
}

.btn-manage-custom {
    background: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;
    color: #475569 !important;
    border-radius: 50px !important;
    padding: 10px 24px !important;
    font-weight: 700 !important;
    font-size: 0.88rem !important;
    letter-spacing: -0.2px !important;
    transition: all 0.25s ease !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    box-shadow: 0 2px 5px rgba(0,0,0,0.02) !important;
    text-decoration: none !important;
}

.btn-manage-custom:hover {
    background: #f1f5f9 !important;
    border-color: #cbd5e1 !important;
    color: #1e293b !important;
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05) !important;
}
</style>
