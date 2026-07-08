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
                        <h5>Tutorial</h5>
                    </div>
                    <!-- Tombol Add -->
                    <div>
                        <Link href="/tutorial/create" v-if="role_id == 1" class="btn btn-primary me-3 btn-sm">
                        <i class="fa fa-plus"></i>Tutorial Baru
                        </Link>
                    </div>
                </div>
            </div>
            <!-- End of Card Row -->
            <!-- Table -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card-table">
                        <div class="card-body">
                            <!-- <div v-if="$page.props.flash.success" class="alert alert-success">
                                  {{ $page.props.flash.success }}                           </div>
                              <div v-if="$page.props.flash.error" class="alert alert-danger">
                                  {{ $page.props.flash.error }}
                              </div> -->
                            <!-- <div class="table-responsive">
                                <a-input v-model:value="searchTerm" placeholder="Search..."
                                    class="mb-3 col-md-2 end-0" />
                                <a-table class="stripped table-hover" :columns="columns" :data-source="filteredData"
                                    :row-key="'id'" :pagination="{
                                        current: currentPage,
                                        pageSize: pageSize,
                                        total: filteredData.length,
                                        showSizeChanger: true,
                                        showQuickJumper: true,
                                    }" @change="handleTableChange">
                                    <template #bodyCell="{ column, record, index }">
                                        <template class="" v-if="column.key === 'no'">
                                            <div class="text-center">{{ index + 1 }}</div>
                                        </template>
<template v-if="column.key === 'url'">
                                            <div class="text-center">
                                                <a :href="record.url" target="_blank">{{ record.url }}</a>
                                            </div>
                                        </template>
<template v-if="column.key === 'aksi' && role_id == 1">
                                            <div class="d-flex justify-content-center align-items-center">
                                                <Link :href="`/tutorial/create?id=${record.id}`"
                                                    class="btn btn-warning btn-sm me-2">
                                                <i class="fa fa-edit me-1"></i>Edit
                                                </Link>
                                                <button class="btn text-white btn-danger btn-sm me-2"
                                                    @click="deleteTutorial(record.id)">
                                                    <i class="fa fa-trash me-1"></i>Delete
                                                </button>
                                            </div>
                                        </template>
</template>
</a-table>
</div> -->

                            <div class="table-responsive" v-if="role_id == 1">
                                <a-input v-model:value="searchTerm" placeholder="Search..."
                                    class="mb-3 col-md-2 end-0" />
                                <a-table class="stripped table-hover" :columns="columns" :data-source="filteredData"
                                    :row-key="'id'" :pagination="{
                                        current: currentPage,
                                        pageSize: pageSize,
                                        total: filteredData.length,
                                        showSizeChanger: true,
                                        showQuickJumper: true,
                                    }" @change="handleTableChange">
                                    <template #bodyCell="{ column, record, index }">
                                        <template v-if="column.key === 'no'">
                                            <div class="text-center">{{ index + 1 }}</div>
                                        </template>

                                        <template v-if="column.key === 'url'">
                                            <div class="text-center">
                                                <!-- If URL exists, show link -->
                                                <a :href="record.url" target="_blank">{{ record.url }}</a>
                                            </div>
                                        </template>

                                        <template v-if="column.key === 'aksi' && role_id == 1">
                                            <div class="d-flex justify-content-center align-items-center">
                                                <Link :href="`/tutorial/create?id=${record.id}`"
                                                    class="btn btn-warning btn-sm me-2">
                                                <i class="fa fa-edit me-1"></i>Edit
                                                </Link>
                                                <button class="btn text-white btn-danger btn-sm me-2"
                                                    @click="deleteTutorial(record.id)">
                                                    <i class="fa fa-trash me-1"></i>Delete
                                                </button>
                                            </div>
                                        </template>
                                    </template>
                                </a-table>
                            </div>
                            <!-- Tampilkan data untuk role_id == 2 -->
                            <template v-if="role_id == 2">
                                <!-- Banner Disclaimer -->
                                <div class="alert alert-warning d-flex align-items-center mb-4 border-0 shadow-sm" style="background-color: #fff3cd; color: #856404; border-radius: 12px;">
                                    <i class="fas fa-exclamation-triangle fa-2x me-3 text-warning"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">Perhatian: Pembaruan Tampilan (UI)</h6>
                                        <p class="mb-0 small">Beberapa tata letak dan desain di dalam video tutorial mungkin terlihat sedikit berbeda dengan versi terbaru aplikasi saat ini. Namun, <b>konsep dasar dan cara kerjanya tetap sama</b>. Kami sedang dalam proses memperbarui video-video ini.</p>
                                    </div>
                                </div>

                                <div class="row d-flex ">
                                    <div v-for="record in filteredData" :key="record.id" class="col-md-4"
                                        style="min-height: 300px;">
                                        <div class="card" style="height: 300px;">
                                            <h6 class="mt-3 pos-center">{{ record.judul }}</h6>
                                            <div class="pos-center text-center">
                                                <a href="javascript:void(0)" @click="copyLink(record.url)">{{
                                                    record.url
                                                    }}</a>
                                            </div>
                                            <br>
                                            <br>
                                            <div class="video-thumbnail pos-center">
                                                <!-- Menampilkan video YouTube berdasarkan link video -->
                                                <!-- <iframe :src="`https://www.youtube.com/embed/${record.link}`"
                                                    frameborder="0"
                                                    allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen>
                                                </iframe> -->
                                                <a :href="`${record.url}`" target="_blank">
                                                    <img style="max-height: 180px;"
                                                        :src="`https://img.youtube.com/vi/${record.link}/hqdefault.jpg`"
                                                        alt="Thumbnail" />
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Table -->

            <!-- Guide Section -->
            <div class="row mt-4 mb-5">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-4">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4">
                            <h5 class="card-title text-primary fw-bold mb-0">
                                <i class="fas fa-video me-2"></i>Pusat Belajar AiWhat
                            </h5>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <p class="text-muted mb-4 small">Kami menyediakan berbagai tutorial video untuk membantu Kamu memaksimalkan penggunaan fitur AiWhat. Tonton dan pelajari langkah-langkahnya!</p>
                            
                            <div class="row g-3">
                                <!-- 1. Langkah Awal -->
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-danger">
                                            <i class="fab fa-youtube fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1 small">Langkah Awal</h6>
                                            <p class="small text-secondary mb-0" style="font-size: 11px;">Pelajari cara menghubungkan device, membuat AI Setting, dan mengirimkan pesan pertama Kamu dalam hitungan menit.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Teknik Advanced -->
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-info">
                                            <i class="fas fa-magic fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1 small">Teknik Advanced</h6>
                                            <p class="small text-secondary mb-0" style="font-size: 11px;">Temukan cara menggunakan AI Data Source, membuat Drip Campaign (Pesan Berkala), hingga optimasi Landing Page.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-warning mt-4 mb-0 border-0 bg-soft-warning rounded-3">
                                <div class="d-flex">
                                    <i class="fas fa-lightbulb mt-1 me-3 text-warning"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1 small text-warning-emphasis">Punya Pertanyaan Spesifik?</h6>
                                        <p class="small mb-0 text-warning-emphasis" style="font-size: 11px;">Jika video tutorial belum menjawab kebutuhan Kamu, jangan ragu untuk menghubungi Customer Service kami melalui WhatsApp Support.</p>
                                    </div>
                                </div>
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
import { Button } from "bootstrap";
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

    // Show Disclaimer Popup for regular users
    if (props.role_id === 2) {
        // Cek localStorage agar popup tidak muncul terus-menerus
        const hasSeenDisclaimer = localStorage.getItem('tutorial_disclaimer_seen');
        if (!hasSeenDisclaimer || true) {
            localStorage.removeItem('tutorial_disclaimer_seen'); // Hapus sementara agar Anda bisa melihatnya berulang kali

            Swal.fire({
                title: '<span style="color: #b91c1c; font-weight: 900; font-size: 1.4rem; text-shadow: 1px 1px 0px rgba(255,255,255,0.5);"><i class="fas fa-bullhorn me-2"></i> Pengumuman Penting</span>',
                html: `
                    <div style="background: rgba(255,255,255,0.85); padding: 20px; border-radius: 12px; text-align: center; color: #dc2626; margin-top: 10px; box-shadow: 0 5px 15px rgba(220, 38, 38, 0.1); border: 2px dashed #fca5a5;">
                        <div style="margin-bottom: 12px;">
                            <i class="fas fa-exclamation-triangle fa-2x" style="color: #ef4444;"></i>
                        </div>
                        <p style="font-size: 0.95rem; line-height: 1.5; margin-bottom: 12px; font-weight: 700;">
                            Tampilan aplikasi AiWhat baru saja mendapatkan <span style="text-decoration: underline;">update desain besar-besaran</span>.
                        </p>
                        <p style="font-size: 0.85rem; line-height: 1.4; color: #991b1b; background: #fee2e2; padding: 10px; border-radius: 8px; border-left: 3px solid #ef4444; margin-bottom: 0;">
                            Beberapa video tutorial mungkin masih menampilkan <b>desain lama</b>, namun <b>fungsi dan cara kerjanya tetap 100% sama</b>.
                        </p>
                    </div>
                `,
                background: 'linear-gradient(135deg, #fde047 0%, #facc15 100%)', // Kuning
                backdrop: `
                    rgba(0, 0, 0, 0.7)
                    left top
                    no-repeat
                `,
                width: '450px', // Perkecil ukuran popup
                showConfirmButton: true,
                confirmButtonText: '<i class="fas fa-check-circle me-1"></i> Siap, Mengerti!',
                confirmButtonColor: '#dc2626', // Merah
                allowOutsideClick: false,
                customClass: {
                    popup: 'rounded-4 shadow-lg border-0',
                    title: 'pt-2',
                    confirmButton: 'btn btn-danger fw-bold px-4 py-2 rounded-pill shadow-sm mb-2 mt-1 border-0'
                },
                buttonsStyling: false,
                padding: '1.5em'
            }).then(() => {
                localStorage.setItem('tutorial_disclaimer_seen', 'true');
            });
        }
    }
});

const props = defineProps({
    tutorials: {
        type: Object,
        default: {},
    },
    role_id: Number,
});
const role_id = props.role_id;
// console.log('role_id', role_id);
const tutorials = ref(props.tutorials);

const searchTerm = ref("");
const currentPage = ref(1);
const pageSize = ref(10);

const baseColumns = [
    {
        title: "No",
        key: "no",
        className: "text-center",
        sorter: (a, b) => a.id - b.id,
    },
    {
        title: "Judul",
        dataIndex: "judul",
        key: "judul",
        className: "text-center",
    },
    {
        title: "URL",
        dataIndex: "url",
        key: "url",
        className: "text-center",
    },
];

// Tambahkan kolom "Aksi" hanya jika role_id == 1
const columns = ref([...baseColumns]);

if (role_id === 1) {
    columns.value.push({
        title: "Aksi",
        key: "aksi",
        className: "text-center",
    });
}

// const form = useForm({
//     category: props.category.category || '',
// });

watch(
    () => props.tutorials,
    (newtutorials) => {
        tutorials.value = [...newtutorials];
    }
);

const filteredData = computed(() => {
    // console.log('value', searchTerm.value);
    if (!searchTerm.value) {
        return tutorials.value;
    }
    const lowerSearchTerm = searchTerm.value.toLowerCase();
    return tutorials.value.filter((item) =>
        Object.values(item).some((value) =>
            String(value).toLowerCase().includes(lowerSearchTerm)
        )
    );
});

// Event handler untuk pagination
const handleTableChange = (pagination) => {
    currentPage.value = pagination.current;
    pageSize.value = pagination.pageSize;
};

const deleteTutorial = (id) => {
    Swal.fire({
        title: 'Apakah Anda Yakin?',
        text: 'Anda akan menghapus data ini',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.value) {
            axios.get(`/tutorial/delete?id=${id}`)
                .then((response) => {
                    if (response.status === 200) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Kontak berhasil dihapus',
                            icon: 'success',
                            confirmButtonText: 'OK',
                        });
                        tutorials.value = tutorials.value.filter(tutorial => tutorial.id !== id);
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Terjadi kesalahan',
                            icon: 'error',
                            confirmButtonText: 'OK',
                        });
                    }
                });
        }
    });
};

// Copy Link function
const copyLink = (url) => {
    navigator.clipboard.writeText(url).then(() => {
        Swal.fire({
            title: 'URL Disalin!',
            text: 'Link berhasil disalin ke clipboard',
            icon: 'success',
            confirmButtonText: 'OK',
        });
    }).catch((err) => {
        Swal.fire({
            title: 'Error!',
            text: 'Gagal menyalin link',
            icon: 'error',
            confirmButtonText: 'OK',
        });
    });
};

// const exportData = () => {
//     console.log('export');
//     Inertia.get('/crm/tutorial/export');
// };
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

.pos-center {
    display: flex;
    justify-content: center;
    align-items: center;
}
</style>