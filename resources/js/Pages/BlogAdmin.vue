<template>
    <MainLayout></MainLayout>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">Daftar Artikel</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">Dashboard</li>
                            <li class="breadcrumb-item active">Artikel</li>
                        </ul>
                    </div>
                </div>
            </div>
            


            <!-- Table Section -->
            <div class="row">
                <div class="col-12">
                    <div class="card modern-table-card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold mb-0"><i class="fas fa-newspaper me-2 text-primary"></i> Daftar Blog AiWhat</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="table-responsive" v-if="articles && articles.length > 0">
                                <a-table
                                    class="modern-antd-table table-hover"
                                    :columns="filteredColumns"
                                    :data-source="articles"
                                    :pagination="pagination"
                                    rowKey="id"
                                    @change="handleTableChange"
                                >
                                    <template #bodyCell="{ column, record, index }">
                                        <template v-if="column.key === 'no'">
                                            <span class="fw-bold text-muted">{{ (pagination.current - 1) * pagination.pageSize + index + 1 }}</span>
                                        </template>

                                        <template v-if="column.key === 'title'">
                                            <div class="title-cell py-1">
                                                <span class="fw-bold text-dark d-block mb-1">{{ record.title }}</span>
                                                <small class="text-muted"><i class="fas fa-tag me-1"></i> {{ record.slug }}</small>
                                            </div>
                                        </template>

                                        <template v-if="column.key === 'url'">
                                            <a :href="record.url" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 shadow-sm">
                                                <i class="fas fa-external-link-alt me-1"></i> Lihat Artikel
                                            </a>
                                        </template>

                                        <template v-if="column.key === 'views'">
                                            <div class="views-badge p-2 text-center rounded-3 bg-soft-info" style="min-width: 60px;">
                                                <span class="fw-bold d-block text-primary">{{ record.views }}</span>
                                                <small class="text-muted x-small">Dilihat</small>
                                            </div>
                                        </template>

                                        <template v-if="column.key === 'published_at'">
                                            <span class="text-muted"><i class="far fa-calendar-alt me-1 text-primary"></i> {{ record.published_at }}</span>
                                        </template>

                                        <template v-if="column.key === 'status'">
                                            <span v-if="record.status === 'Published'" class="badge bg-soft-success text-success rounded-pill px-3 py-2">
                                                <i class="fas fa-check-circle me-1"></i> Published
                                            </span>
                                            <span v-else class="badge bg-soft-warning text-warning rounded-pill px-3 py-2">
                                                <i class="fas fa-clock me-1"></i> Scheduled
                                            </span>
                                        </template>
                                    </template>
                                </a-table>
                            </div>
                            <div v-else class="text-center p-5">
                                <p class="text-muted">Tidak ada data artikel untuk ditampilkan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import MainLayout from "@/Layouts/MainLayout.vue";
import { router } from "@inertiajs/vue3";

export default {
    components: {
        MainLayout,
    },
    props: ["articles", "is_superadmin", "is_master_admin"],
    data() {
        return {
            isLoading: false,
            pagination: {
                current: 1,
                pageSize: 10,
                showSizeChanger: true,
                pageSizeOptions: ['10', '20', '50', '100'],
            },
            columns: [
                { title: "No.", key: "no", width: '60px', align: 'center' },
                { title: "Judul Artikel", key: "title", sorter: (a, b) => a.title.localeCompare(b.title) },
                { title: "Alamat Link", key: "url", width: '180px', align: 'center' },
                { title: "Tanggal Terbit", key: "published_at", width: '150px', align: 'center' },
                { title: "Status", key: "status", width: '120px', align: 'center' },
                { title: "View", key: "views", width: '100px', align: 'center' },
            ],
        };
    },
    computed: {
        filteredColumns() {
            return this.columns.filter(col => {
                // Kolom 'views' dan 'status' hanya untuk admin@aiwhat.in
                if (col.key === 'views') return this.is_master_admin;
                if (col.key === 'status') return this.is_master_admin;
                return true;
            });
        }
    },
    methods: {
        handleTableChange(pag) {
            this.pagination.current = pag.current;
            this.pagination.pageSize = pag.pageSize;
        }
    },
    mounted() {
        console.log('Blog admin page loaded');
        router.on("start", () => { this.isLoading = true; });
        router.on("finish", () => { this.isLoading = false; });
    }
};
</script>

<style scoped>
.dashboard-modern {
    background-color: #f4f7fe;
    min-height: 100vh;
}
.text-gradient {
    background: linear-gradient(45deg, #2563eb, #7c3aed);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}
.modern-table-card {
    border-radius: 20px;
}
.bg-soft-info {
    background-color: #e0f2fe;
}
.x-small {
    font-size: 0.7rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.bg-soft-success {
    background-color: #dcfce7;
}
.bg-soft-warning {
    background-color: #fef9c3;
}

/* Ant Design Table Theme Integration */
:deep(.modern-antd-table .ant-table-thead > tr > th) {
    background-color: #fff !important;
    border-bottom: 2px solid #f1f5f9;
    color: #64748b;
    font-weight: 700;
}
:deep(.modern-antd-table .ant-table-tbody > tr > td) {
    padding: 16px 12px;
}
:deep(.modern-antd-table .ant-table-tbody > tr:hover > td) {
    background-color: #f8fafc !important;
}
:deep(.ant-pagination-options .ant-select) {
    min-width: 110px !important;
}
:deep(.ant-pagination-options .ant-select-selector) {
    height: 36px !important;
    line-height: 34px !important;
    display: flex !important;
    align-items: center !important;
}
</style>
