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
                        <h5>Referral</h5>
                    </div>
                    <!-- Tombol Add -->
                    <div></div>
                </div>
            </div>
            <!-- End of Card Row -->
            <div class="row mb-4">
                <!-- Card for Devices -->
                <div class="col-xxl-2 col-md-3 col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="dash-widget-header">
                                <span class="dash-widget-icon bg-3">
                                    <i class="fas fa-users"></i>
                                    <!-- Icon for Device -->
                                </span>
                                <div class="dash-count">
                                    <div class="dash-title">Member Pro</div>
                                    <div class="dash-counts">
                                        <p>{{ format_number(memberPro) }}</p>
                                        <!-- Display device count -->
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="progress progress-sm mt-3">
                <div class="progress-bar bg-5" role="progressbar" :style="{ width: progressDevice + '%' }"
                  aria-valuenow="progressDevice" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
              <p class="text-muted mt-3 mb-0">
                <span class="text-success me-1">
                  <i class="fas fa-arrow-up me-1"></i>{{ deviceProgress }}%
                </span>
                since last week
              </p> -->
                        </div>
                    </div>
                </div>
                <div class="col-xxl-2 col-md-3 col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="dash-widget-header">
                                <span class="dash-widget-icon bg-8">
                                    <i class="fas fa-users"></i>
                                </span>
                                <div class="dash-count">
                                    <div class="dash-title">Trial</div>
                                    <div class="dash-counts">
                                        <p>{{ format_number(memberTrial) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-md-3 col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="dash-widget-header">
                                <span class="dash-widget-icon bg-4">
                                    <i class="fas fa-tachometer"></i>
                                </span>
                                <div class="dash-count">
                                    <div class="dash-title">
                                        Komisi Tersimpan
                                    </div>
                                    <div class="dash-counts">
                                        <p>{{ format_money(komisiPending) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-md-3 col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="dash-widget-header">
                                <span class="dash-widget-icon bg-2">
                                    <i class="fas fa-tachometer"></i>
                                </span>
                                <div class="dash-count">
                                    <div class="dash-title">
                                        Komisi Tertransfer
                                    </div>
                                    <div class="dash-counts">
                                        <p>{{ format_money(komisiSuccess) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-2 col-md-3 col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="dash-widget-header">
                                <span class="dash-widget-icon bg-6">
                                    <i class="fas fa-tachometer"></i>
                                </span>
                                <div class="dash-count">
                                    <div class="dash-title">Total Komisi</div>
                                    <div class="dash-counts">
                                        <p>{{ format_money(komisiTotal) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12" style="margin-left: 30px">
                    <h6>
                        Link Pendaftaran referral :
                        <a
                            :href="'https://aiwhat.in/reg/' + refCode"
                            target="_blank"
                            class="text-blue-500 underline"
                        >
                            {{ "https://aiwhat.in/reg/" + refCode }}
                        </a>
                    </h6>
                </div>
                <div class="col-12" style="margin-left: 30px">
                    <ul style="list-style: decimal">
                        <h5>
                            <strong> Komisi akan di transfer: </strong>
                        </h5>
                        <li>Saldo komisi minimal 50.000</li>
                        <li>Transfer hari Jum'at</li>
                        <li>Rekening valid</li>
                    </ul>
                </div>
            </div>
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
                            <div class="table-responsive">
                                <a-input
                                    v-model:value="searchTerm"
                                    placeholder="Search..."
                                    class="mb-3 col-md-2 end-0"
                                />
                                <a-table
                                    class="stripped table-hover"
                                    :columns="columns"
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
                                                {{ index + 1 }}
                                            </div>
                                        </template>
                                        <template
                                            v-if="column.key === 'status'"
                                        >
                                            <div class="text-center">
                                                <button
                                                    v-if="record.status == 0"
                                                    class="btn btn-warning"
                                                >
                                                    Pending
                                                </button>
                                                <button
                                                    v-else
                                                    class="btn btn-success"
                                                >
                                                    Approved
                                                </button>
                                            </div>
                                        </template>
                                        <template
                                            v-if="column.key === 'komisi'"
                                        >
                                            {{ format_number(record.nominal) }}
                                        </template>
                                        <template
                                            v-if="column.key === 'pengundang'"
                                        >
                                            <div class="text-center">
                                                {{ record.pengundang?.name }}
                                            </div>
                                        </template>
                                        <template v-if="column.key === 'akun'">
                                            <div class="text-center">
                                                {{
                                                    record.order?.paket ??
                                                    "Trial"
                                                }}
                                            </div>
                                        </template>
                                        <template
                                            v-if="column.key === 'produk'"
                                        >
                                            <div class="text-center">
                                                {{ record.produk?.name }}
                                            </div>
                                        </template>
                                        <template v-if="column.key === 'aksi'">
                                            <div class="text-center">
                                                <button
                                                    v-if="record.status == 0"
                                                    class="btn me-2 btn-primary"
                                                    @click="
                                                        approveReferral(
                                                            record.id
                                                        )
                                                    "
                                                >
                                                    Approve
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

            <!-- Referral Guide Section -->
            <div class="row mt-5 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                        <div class="card-header bg-white border-0 pt-4 px-4">
                            <h5 class="fw-bold mb-0 text-primary">
                                <i class="fas fa-handshake me-2"></i> Mengenal Program Referral AiWhat
                            </h5>
                            <p class="text-muted small mt-1">Dapatkan komisi dengan mengajak rekan Anda menggunakan AiWhat</p>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="row g-4">
                                <!-- Guide 1: How it Works -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(59, 130, 246, 0.05); border: 1px dashed rgba(59, 130, 246, 0.2);">
                                        <h6 class="fw-bold mb-2">Cara Kerja</h6>
                                        <p class="small text-muted mb-0">
                                            Bagikan link pendaftaran unik Bapak. Setiap ada orang yang mendaftar dan berlangganan paket <strong>PRO</strong> melalui link tersebut, Bapak akan mendapatkan komisi otomatis.
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 2: Commissions -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(16, 185, 129, 0.05); border: 1px dashed rgba(16, 185, 129, 0.2);">
                                        <h6 class="fw-bold mb-2">Sistem Komisi</h6>
                                        <p class="small text-muted mb-0">
                                            Komisi yang Bapak dapatkan adalah Flat sesuai paket yang diambil oleh referral Bapak. Bapak bisa memantau jumlah member trial maupun pro di atas.
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 3: Payout Rules -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(139, 92, 246, 0.05); border: 1px dashed rgba(139, 92, 246, 0.2);">
                                        <h6 class="fw-bold mb-2">Pencairan Saldo</h6>
                                        <p class="small text-muted mb-0">
                                            Komisi akan ditransfer secara otomatis setiap hari <strong>Jum'at</strong> apabila saldo komisi Bapak sudah mencapai minimal <strong>Rp 50.000</strong>.
                                        </p>
                                    </div>
                                </div>
                                <!-- Guide 4: Requirement -->
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(245, 158, 11, 0.05); border: 1px dashed rgba(245, 158, 11, 0.2);">
                                        <h6 class="fw-bold mb-2">Syarat Utama</h6>
                                        <p class="small text-muted mb-0">
                                            Pastikan Bapak sudah mengisi data rekening yang valid di halaman <strong>Profil</strong> agar tim kami tidak kesulitan saat melakukan proses transfer komisi.
                                        </p>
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
});

const props = defineProps({
    referrals: {
        type: Object,
        default: {},
    },
    role_id: Number,
    memberPro: Number,
    memberTrial: Number,
    komisiPending: Number | String,
    komisiSuccess: Number | String,
    komisiTotal: Number | String,
    refCode: {
        type: String,
        default: "",
    },
    // category: {
    //     type: Array,
    //     default: [],
    // },
});

const role_id = props.role_id;
const referrals = ref(props.referrals);
// console.log("referrals", props.komisiPending);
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
        title: "Nama",
        dataIndex: "nama_undangan",
        key: "nama_undangan",
    },
    {
        title: "Nomor",
        dataIndex: "no_undangan",
        key: "no_undangan",
        className: "text-center",
    },
    {
        title: "Email",
        dataIndex: "email_undangan",
        key: "email_undangan",
        className: "text-center",
    },
    {
        title: "Paket",
        key: "produk",
        className: "text-center",
    },
    {
        title: "Komisi",
        key: "komisi",
        className: "text-center",
    },
    {
        title: "Akun",
        key: "akun",
        className: "text-center",
    },
    {
        title: "Status",
        dataIndex: "status",
        key: "status",
        className: "text-center",
    },
];

const columns = ref([...baseColumns]);

if (role_id === 1) {
    columns.value.push(
        {
            title: "Pengundang",
            key: "pengundang",
            className: "text-center",
        },
        {
            title: "Aksi",
            key: "aksi",
            className: "text-center",
        }
    );
}

// const form = useForm({
//     category: props.category.category || '',
// });

watch(
    () => props.referrals,
    (newreferrals) => {
        referrals.value = [...newreferrals];
    }
);

const filteredData = computed(() => {
    // console.log('value', searchTerm.value);
    if (!searchTerm.value) {
        return referrals.value;
    }
    const lowerSearchTerm = searchTerm.value.toLowerCase();
    return referrals.value.filter((item) =>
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

const format_money = (number) => {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
    }).format(number);
};

const format_number = (number) => {
    return new Intl.NumberFormat("id-ID").format(number);
};

const approveReferral = (id) => {
    // console.log(id);
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, approve it!",
    }).then((result) => {
        if (result.isConfirmed) {
            axios
                .post(`/referral/approve/${id}`)
                .then((response) => {
                    // console.log(response);
                    if (response.data.status == 200) {
                        Swal.fire(
                            "Approved!",
                            "Referral has been approved.",
                            "success"
                        );
                        Inertia.reload();
                    }
                })
                .catch((error) => {
                    console.log(error);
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
