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
                    <div>
                        <h5>Landingpage</h5>
                    </div>
                    <!-- Tombol Add -->
                    <div>
                        <!-- <a class="btn btn-success btn-sm me-3" href="/crm/contact/export">
                            <i class="fa fa-download"></i> Export
                        </a> -->
                        <Link
                            href="/landingpage/form"
                            class="btn-create-custom me-3"
                        >
                            <i class="fa fa-plus-circle" style="font-size: 1.05rem;"></i> <span>Landingpage Baru</span>
                        </Link>
                        <!-- <button class="btn btn-danger btn-sm" @click="openModalDelete">
                            <i class="fa fa-trash"></i> Hapus
                        </button> -->
                    </div>
                </div>
            </div>
            <!-- End of Card Row -->
            <!-- Table -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card-table">
                        <div class="card-body">
                            <div class="mb-3">
                                <!-- <label><strong>Pilih Kolom yang Ditampilkan:</strong></label>
                                <div class="d-flex flex-wrap">
                                    <label v-for="col in columns" :key="col.key" class="me-3">
                                        <input type="checkbox" v-model="visibleColumns" :value="col.key" />
                                        {{ col.title }}
                                    </label>
                                </div> -->
                            </div>
                            <div class="table-responsive">
                                <a-input
                                    v-model:value="searchTerm"
                                    placeholder="Search..."
                                    class="mb-3 col-md-2 end-0"
                                />
                                <a-table
                                    class="stripped table-hover"
                                    :columns="visibleColumns"
                                    :data-source="filteredData"
                                    :row-key="'id'"
                                    :pagination="{
                                        current: currentPage,
                                        pageSize: pageSize,
                                        total: filteredData.length,
                                        showSizeChanger: true,
                                        showQuickJumper: true,
                                    }"
                                    @change="handleTableChange"
                                >
                                    <template
                                        #bodyCell="{ column, record, index }"
                                    >
                                        <template
                                            class=""
                                            v-if="column.key === 'no'"
                                        >
                                            <div class="text-center">
                                                {{
                                                    (currentPage - 1) *
                                                        pageSize +
                                                    index +
                                                    1
                                                }}
                                            </div>
                                        </template>
                                        <template v-if="column.key === 'url'">
                                            <div>
                                                <a
                                                    :href="`/landingpage/${record.url}`"
                                                    target="_blank"
                                                >
                                                    https://aiwhat.in/landingpage/{{
                                                        record.url
                                                    }}
                                                </a>
                                                <br />
                                                <a
                                                    :href="`/landingpage/form/${record.url}`"
                                                    target="_blank"
                                                >
                                                    https://aiwhat.in/landingpage/form/{{
                                                        record.url
                                                    }}
                                                </a>
                                            </div>
                                        </template>
                                        <template v-if="column.key === 'user'">
                                            {{ record.user.name }}
                                        </template>
                                        <template
                                            v-if="column.key === 'action'"
                                        >
                                            <div
                                                class="d-flex justify-content-center align-items-center"
                                            >
                                                <Link
                                                    :href="`/landingpage/form?id=${record.id}`"
                                                    class="btn btn-warning btn-sm me-2"
                                                >
                                                    <i
                                                        class="fa fa-edit me-1"
                                                    ></i
                                                    >Edit
                                                </Link>
                                                <button
                                                    class="btn text-white btn-danger btn-sm me-2"
                                                    @click="
                                                        deleteContact(record.id)
                                                    "
                                                >
                                                    <i
                                                        class="fa fa-trash me-1"
                                                    ></i
                                                    >Delete
                                                </button>
                                            </div>
                                        </template>
                                    </template>
                                </a-table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Table -->

            <!-- Panduan Penggunaan Section -->
            <div class="row mt-4 mb-5">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-3">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4">
                            <h4 class="card-title text-primary fw-bold mb-0">
                                <i class="fas fa-magic me-2"></i>Mengenal Fitur Landingpage
                            </h4>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">Landingpage adalah halaman promosi instan yang bisa kamu gunakan untuk menangkap leads (calon pelanggan) langsung ke WhatsApp kamu. Kamu bisa membuat banyak halaman berbeda untuk setiap produkmu.</p>
                            
                            <div class="row g-4">
                                <!-- 1. Headline Menarik -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-primary">
                                            <i class="fas fa-heading fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Headline & Konten</h6>
                                            <p class="small text-secondary mb-0">Tuliskan penawaran yang menarik di bagian Headline. Jelaskan manfaat produk kamu agar pengunjung tertarik untuk mengklik tombol WhatsApp.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. URL Kustom -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3 text-info">
                                            <i class="fas fa-link fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Link Unik Kamu</h6>
                                            <p class="small text-secondary mb-0">Setiap landingpage memiliki URL unik (misal: <code>aiwhat.in/landingpage/produk-kamu</code>). Kamu bisa membagikan link ini di Bio Instagram atau Iklan Facebook.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Form Data -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3 text-success">
                                            <i class="fas fa-users fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">Tangkap Data Pelanggan</h6>
                                            <p class="small text-secondary mb-0">Gunakan link <strong>Form</strong> untuk mengumpulkan nama dan nomor WhatsApp pelanggan sebelum mereka diarahkan ke chat. Data ini otomatis tersimpan di menu <strong>Kontak</strong>.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-success mt-4 mb-0 border-0 bg-success-subtle text-success-emphasis rounded-3">
                                <i class="fas fa-rocket me-2"></i><strong>Tips Viral:</strong> Hubungkan landingpage kamu dengan <strong>AI Otomatis</strong>. Begitu pelanggan masuk ke WhatsApp dari landingpage, AI akan langsung menyapa dan melayani mereka 24/7 tanpa kamu harus standby!
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script setup>
import { ref, onMounted, computed, watch } from "vue";
import { Inertia } from "@inertiajs/inertia";
import { Link, useForm } from "@inertiajs/vue3";
import Swal from "sweetalert2";
import axios from "axios";

const isLoading = ref(false);

onMounted(() => {
    Inertia.on("start", () => {
        isLoading.value = true;
    });
    Inertia.on("finish", () => {
        isLoading.value = false;
    });
});

const props = defineProps({
    lp: {
        type: Object,
    },
});

// console.log(props.lp)
const lp = ref(props.lp);

const searchTerm = ref("");
const currentPage = ref(1);
const pageSize = ref(10);

const columns = [
    {
        title: "No",
        key: "no",
        className: "text-center",
        sorter: (a, b) => a.id - b.id,
    },
    {
        title: "URL",
        dataIndex: "url",
        key: "url",
    },
    {
        title: "Headline",
        dataIndex: "headline",
        key: "headline",
    },
    {
        title: "User",
        dataIndex: "user",
        key: "user",
    },
    {
        title: "Action",
        key: "action",
    },
];

watch(
    () => props.lp,
    (newLp) => {
        lp.value = [...newLp];
    }
);

const visibleColumns = computed(() => {
    const hasUserWithId1 = lp.value.some((item) => item.user?.id === 1);

    return columns.filter((col) => {
        if (col.key === "user") {
            return hasUserWithId1;
        }
        return true;
    });
});

const filteredData = computed(() => {
    // console.log('value', searchTerm.value);
    if (!searchTerm.value) {
        return lp.value;
    }
    const lowerSearchTerm = searchTerm.value.toLowerCase();
    return lp.value.filter((item) =>
        Object.values(item).some((value) =>
            String(value).toLowerCase().includes(lowerSearchTerm)
        )
    );
});

// // Event handler untuk pagination
const handleTableChange = (pagination) => {
    currentPage.value = pagination.current;
    pageSize.value = pagination.pageSize;
};

const deleteContact = (id) => {
    Swal.fire({
        title: "Apakah Anda Yakin?",
        text: "Anda akan menghapus data ini",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya, Hapus",
        cancelButtonText: "Batal",
    }).then((result) => {
        // console.log(result);
        if (result.value) {
            axios.get(`/landingpage/delete?id=${id}`).then((response) => {
                if (response.status === 200) {
                    Swal.fire({
                        title: "Berhasil!",
                        text: "Kontak berhasil dihapus",
                        icon: "success",
                        confirmButtonText: "OK",
                    });
                    lp.value = lp.value.filter((l) => l.id !== id);
                } else {
                    Swal.fire({
                        title: "Error!",
                        text: "Terjadi kesalahan",
                        icon: "error",
                        confirmButtonText: "OK",
                    });
                }
            });
        }
    });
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
