<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="content-page-header">
                    <h5>{{ $t("ads.module_name") }}</h5>
                </div>
                <div class="list-btn">
                    <ul class="filter-list">
                        <li>
                            <a
                                class="btn-create-custom"
                                href="/ai-data-source/create"
                            >
                                <i class="fa fa-plus-circle" style="font-size: 1.05rem;"></i> <span>{{ $t("ads.add_data_source") }}</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="card-table">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-stripped table-hover">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>{{ $t("ads.table_no") }}</th>
                                            <th>{{ $t("ads.table_title") }}</th>
                                            <th>{{ $t("ads.table_file_data") }}</th>
                                            <th>{{ $t("ads.table_status") }}</th>
                                            <th>{{ $t("ads.table_action") }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="(item, index) in dataSources.data"
                                            :key="item.id"
                                        >
                                            <td>{{ index + 1 }}</td>
                                            <td>{{ item.title === '📦 Katalog Inventori Otomatis' ? $t('ads.inventory_catalog_title') : item.title }}</td>
                                            <td>
                                                <span
                                                    v-if="item.google_sheet_url"
                                                    class="badge bg-info"
                                                    ><i class="fa fa-link me-1"></i>
                                                    Google Sheets</span
                                                >
                                                <span
                                                    v-else-if="item.file_path"
                                                    class="badge bg-success"
                                                    ><i class="fa fa-file-excel me-1"></i>
                                                    Excel/CSV</span
                                                >
                                                <span v-else-if="item.source_type !== 'inventory'" class="badge bg-secondary"
                                                    >{{ $t("ads.badge_none") }}</span
                                                >
                                                
                                                <div v-if="item.source_type === 'inventory'" class="mt-2">
                                                    <span class="badge" style="background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%); color: white; border-radius: 20px; padding: 4px 8px; font-size: 0.7rem; box-shadow: 0 2px 4px rgba(99,102,241,0.3);">
                                                        <i class="fa fa-refresh fa-spin me-1" style="font-size:0.6rem"></i> {{ $t("ads.badge_inventory") }}
                                                    </span>
                                                    <div v-if="item.last_synced_at" class="text-muted mt-1" style="font-size: 0.65rem;">
                                                        <i class="fa fa-clock me-1"></i> {{ new Date(item.last_synced_at).toLocaleString('id-ID') }}
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span
                                                    v-if="item.is_active"
                                                    class="badge bg-success"
                                                    >{{ $t("ads.badge_active") }}</span
                                                >
                                                <span v-else class="badge bg-danger"
                                                    >{{ $t("ads.badge_inactive") }}</span
                                                >
                                            </td>
                                            <td>
                                                <button
                                                    @click="showPreview(item)"
                                                    class="btn btn-sm btn-info me-2"
                                                    :title="$t('ads.btn_view')"
                                                >
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                                <a
                                                    :href="`/ai-data-source/${item.id}/edit`"
                                                    class="btn btn-sm btn-warning me-2"
                                                >
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <button
                                                    @click="deleteItem(item.id)"
                                                    class="btn btn-sm btn-danger"
                                                >
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr v-if="dataSources.data.length === 0">
                                            <td colspan="5" class="text-center">
                                                {{ $t("ads.empty_data") }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Detailed Explanation Section -->
            <div class="row mt-5 mb-5">
                <div class="col-12">
                    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                        <div class="card-header bg-light border-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0 text-primary">
                                <i class="fas fa-magic me-2"></i>{{ $t("ads.intro_title") }}
                            </h5>
                            <p class="text-muted small mt-1">{{ $t("ads.intro_subtitle") }}</p>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">{{ $t("ads.intro_desc") }}</p>
                            
                            <div class="row g-4">
                                <!-- Step 1 -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(59, 130, 246, 0.05); border: 1px dashed rgba(59, 130, 246, 0.2);">
                                        <div class="d-flex align-items-center mb-3 text-primary">
                                            <i class="fas fa-database fa-lg me-2"></i>
                                            <h6 class="fw-bold mb-0">{{ $t("ads.step_1_title") }}</h6>
                                        </div>
                                        <p class="small text-muted mb-0">
                                            {{ $t("ads.step_1_desc") }}
                                        </p>
                                    </div>
                                </div>
                                <!-- Step 2 -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(16, 185, 129, 0.05); border: 1px dashed rgba(16, 185, 129, 0.2);">
                                        <div class="d-flex align-items-center mb-3 text-success">
                                            <i class="fas fa-file-excel fa-lg me-2"></i>
                                            <h6 class="fw-bold mb-0">{{ $t("ads.step_2_title") }}</h6>
                                        </div>
                                        <p class="small text-muted mb-0">
                                            <span v-html="$t('ads.step_2_desc')"></span>
                                        </p>
                                    </div>
                                </div>
                                <!-- Step 3 -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(139, 92, 246, 0.05); border: 1px dashed rgba(139, 92, 246, 0.2);">
                                        <div class="d-flex align-items-center mb-3 text-purple" style="color: #8b5cf6;">
                                            <i class="fas fa-toggle-on fa-lg me-2"></i>
                                            <h6 class="fw-bold mb-0">{{ $t("ads.step_3_title") }}</h6>
                                        </div>
                                        <p class="small text-muted mb-0">
                                            <span v-html="$t('ads.step_3_desc')"></span>
                                        </p>
                                    </div>
                                </div>
                                <!-- Step 4 -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(245, 158, 11, 0.05); border: 1px dashed rgba(245, 158, 11, 0.2);">
                                        <div class="d-flex align-items-center mb-3 text-warning">
                                            <i class="fas fa-search fa-lg me-2"></i>
                                            <h6 class="fw-bold mb-0">{{ $t("ads.step_4_title") }}</h6>
                                        </div>
                                        <p class="small text-muted mb-0">
                                            <span v-html="$t('ads.step_4_desc')"></span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 p-3 rounded-3 bg-light border-start border-primary border-4">
                                <p class="small mb-0"><span v-html="$t('ads.note_important')"></span></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Preview Data -->
        <div v-if="previewSource" class="modal fade show" style="display: block; background: rgba(0,0,0,0.5)">
            <div class="modal-dialog modal-dialog-centered" :class="isFullScreen ? 'modal-fullscreen' : 'modal-xl'">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">
                            <i class="fa fa-database me-2"></i>
                            {{ $t("ads.preview_title") }}: {{ previewSource.title === '📦 Katalog Inventori Otomatis' ? $t('ads.inventory_catalog_title') : previewSource.title }}
                        </h5>
                        <div class="ms-auto d-flex align-items-center">
                            <button 
                                type="button" 
                                class="btn btn-sm btn-link text-white me-2 p-0" 
                                @click="isFullScreen = !isFullScreen"
                                :title="isFullScreen ? 'Exit Fullscreen' : 'Fullscreen'"
                            >
                                <i class="fa" :class="isFullScreen ? 'fa-compress' : 'fa-expand'"></i>
                            </button>
                            <button type="button" class="btn-close btn-close-white" @click="previewSource = null"></button>
                        </div>
                    </div>
                    <div class="modal-body p-0 d-flex flex-column" :style="isFullScreen ? 'height: calc(100vh - 120px)' : ''">
                        <div class="p-3 bg-light border-bottom">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fa fa-search text-muted"></i>
                                </span>
                                <input 
                                    v-model="searchQuery" 
                                    type="text" 
                                    class="form-control border-start-0" 
                                    :placeholder="$t('ads.search_placeholder')"
                                />
                            </div>
                        </div>
                        <div v-if="filteredRows.length" class="table-responsive flex-grow-1" :style="isFullScreen ? '' : 'max-height: 60vh'">
                            <table class="table table-sm table-bordered table-striped mb-0">
                                <thead class="bg-light sticky-top">
                                    <tr>
                                        <th class="small fw-bold text-center" style="width: 50px">No.</th>
                                        <th v-for="(header, i) in parsedData.headers" :key="i" class="small fw-bold text-nowrap">
                                            {{ header }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(row, i) in filteredRows" :key="i">
                                        <td class="small text-center text-muted">{{ i + 1 }}</td>
                                        <td v-for="(cell, j) in row" :key="j" class="small text-nowrap">
                                            {{ cell }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div v-else class="p-5 text-center text-muted flex-grow-1">
                            <i class="fa fa-search fa-3x mb-3 opacity-25"></i>
                            <p v-if="searchQuery">{{ $t("ads.not_found", { query: searchQuery }) }}</p>
                            <p v-else>{{ $t("ads.empty_preview") }}</p>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <div v-if="filteredRows.length" class="me-auto small text-muted ps-2">
                            {{ $t("ads.showing_rows", { count: filteredRows.length }) }}
                        </div>
                        <button type="button" class="btn btn-secondary" @click="previewSource = null">{{ $t("ads.btn_close") }}</button>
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
        dataSources: Object,
    },
    data() {
        return {
            isLoading: false,
            previewSource: null,
            searchQuery: "",
            isFullScreen: false,
        };
    },
    computed: {
        parsedData() {
            if (!this.previewSource || !this.previewSource.prompt_additional) {
                return { headers: [], rows: [] };
            }

            const rawContent = this.previewSource.prompt_additional;
            const lines = rawContent.split("\n").filter(line => line.includes('|'));
            
            if (lines.length === 0) return { headers: [], rows: [] };

            const headers = lines[0].split("|").map(h => h.trim());
            const rows = lines.slice(1).map(line => line.split("|").map(c => c.trim()));

            return { headers, rows };
        },
        filteredRows() {
            if (!this.searchQuery) return this.parsedData.rows;
            const q = this.searchQuery.toLowerCase();
            return this.parsedData.rows.filter(row => 
                row.some(cell => cell.toString().toLowerCase().includes(q))
            );
        }
    },
    watch: {
        previewSource(newVal) {
            if (!newVal) {
                this.searchQuery = "";
                this.isFullScreen = false;
            }
        }
    },
    methods: {
        showPreview(item) {
            this.previewSource = item;
        },
        deleteItem(id) {
            Swal.fire({
                title: this.$t("ads.delete_confirm_title"),
                text: this.$t("ads.delete_confirm_text"),
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: this.$t("ads.delete_confirm_btn"),
                cancelButtonText: this.$t("ads.delete_cancel_btn"),
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$inertia.delete(`/ai-data-source/${id}`, {
                        onSuccess: () => {
                            Swal.fire(
                                this.$t("ads.deleted_title"),
                                this.$t("ads.deleted_text"),
                                "success"
                            );
                        },
                    });
                }
            });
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
</style>
