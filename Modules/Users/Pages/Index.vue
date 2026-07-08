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
                    <h5>Users</h5>
                    <!-- Tombol Add -->
                    <button class="btn btn-primary btn-sm" @click="goToAddPage">
                        <i class="fa fa-plus"></i> User Baru
                    </button>
                </div>
            </div>
            <!-- Table -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card-table">
                        <div class="card-body">
                            <div
                                v-if="$page.props.flash.success"
                                class="alert alert-success"
                            >
                                {{ $page.props.flash.success }}
                            </div>
                            <div
                                v-if="$page.props.flash.error"
                                class="alert alert-danger"
                            >
                                {{ $page.props.flash.error }}
                            </div>
                            <div class="table-responsive">
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-3">
                                    <div class="d-flex align-items-center">
                                        <span class="me-2">Show</span>
                                        <select v-model="pageSize" class="form-select form-select-sm me-2" style="width: 70px;">
                                            <option :value="10">10</option>
                                            <option :value="25">25</option>
                                            <option :value="50">50</option>
                                            <option :value="100">100</option>
                                            <option :value="300">300</option>
                                            <option :value="500">500</option>
                                        </select>
                                        <span>entries</span>
                                    </div>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <select v-model="filterTier" class="form-select form-select-sm" style="width: 140px;">
                                            <option value="">Semua Tier</option>
                                            <option value="Trial">Trial</option>
                                            <option value="Personal">Personal</option>
                                            <option value="Office">Office</option>
                                            <option value="Corporate">Corporate</option>
                                        </select>
                                        <select v-model="filterLp" class="form-select form-select-sm" style="width: 160px;">
                                            <option value="">Landingpage (Semua)</option>
                                            <option value="1">LP Aktif</option>
                                            <option value="0">LP Belum Aktif</option>
                                        </select>
                                        <select v-model="filterAffiliate" class="form-select form-select-sm" style="width: 150px;">
                                            <option value="">Affiliate (Semua)</option>
                                            <option value="1">Affiliate Aktif</option>
                                            <option value="0">Affiliate Belum</option>
                                        </select>
                                        <select v-model="filterExpired" class="form-select form-select-sm" style="width: 140px;">
                                            <option value="">Status (Semua)</option>
                                            <option value="aktif">Aktif</option>
                                            <option value="inactive">Expired</option>
                                        </select>
                                        <div style="width: 220px;">
                                            <a-input
                                                v-model:value="searchTerm"
                                                placeholder="Cari nama, email, saldo..."
                                            />
                                        </div>
                                    </div>
                                </div>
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
                                        <!-- Nomor Urut -->
                                        <template v-if="column.key === 'no'">
                                            <div>
                                                {{
                                                    index +
                                                    1 +
                                                    (currentPage - 1) * pageSize
                                                }}
                                            </div>
                                        </template>
                                        <template
                                            v-if="
                                                column.key === 'kode_referral'
                                            "
                                        >
                                            <div
                                                v-if="
                                                    record.kode_referral == null
                                                "
                                            >
                                                <button
                                                    class="btn btn-success"
                                                    @click="
                                                        onActivated(record.id)
                                                    "
                                                >
                                                    Aktifkan Affiliate
                                                </button>
                                            </div>
                                            <div v-else>
                                                {{ record.kode_referral }}
                                            </div>
                                        </template>
                                        <template v-if="column.key === 'lp'">
                                            <div v-if="record.lp == 1">
                                                Aktif
                                            </div>
                                            <div v-else>
                                                <button
                                                    class="btn btn-success"
                                                    @click="
                                                        aktifkanLp(record.id)
                                                    "
                                                >
                                                    Aktifkan Landingpage
                                                </button>
                                            </div>
                                        </template>
                                        <template v-if="column.key === 'credit_balance'">
                                            <div class="fw-bold text-success">
                                                Rp {{ new Intl.NumberFormat('id-ID').format(record.credit_balance || 0) }}
                                            </div>
                                        </template>
                                        
                                        <template v-if="column.key === 'produk'">
                                            <span class="badge" :class="{
                                                'bg-danger': record.exp_date && new Date(record.exp_date) < new Date(),
                                                'bg-info': (!record.exp_date || new Date(record.exp_date) >= new Date()) && (!record.produk || record.produk == 'Trial'),
                                                'bg-secondary': (!record.exp_date || new Date(record.exp_date) >= new Date()) && record.produk == 'Personal',
                                                'bg-primary': (!record.exp_date || new Date(record.exp_date) >= new Date()) && record.produk == 'Office',
                                                'bg-warning': (!record.exp_date || new Date(record.exp_date) >= new Date()) && record.produk == 'Corporate'
                                            }">
                                                {{ (record.produk || 'Trial') + (record.exp_date && new Date(record.exp_date) < new Date() ? '.Ex' : '') }}
                                            </span>
                                        </template>
                                        <!-- Expired Date -->
                                        <template v-if="column.key === 'exp_date'">
                                            <div v-if="record.exp_date">
                                                {{ new Date(record.exp_date).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) }}
                                            </div>
                                            <div v-else>
                                                -
                                            </div>
                                        </template>
                                        <!-- Last Login -->
                                        <template v-if="column.key === 'last_login_at'">
                                            <div v-if="record.last_login_at">
                                                {{ new Date(record.last_login_at).toLocaleString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }) }}
                                            </div>
                                            <div v-else>
                                                -
                                            </div>
                                        </template>
                                        <!-- Action (Edit & Delete) -->
                                        <template
                                            v-if="column.key === 'Action'"
                                        >
                                            <div>
                                                <button
                                                    class="btn btn-sm btn-success me-1"
                                                    title="Topup Saldo AI"
                                                    @click="topupSaldo(record.id, record.name)"
                                                >
                                                    <i class="fa fa-money-bill-wave"></i>
                                                </button>
                                                <button
                                                    class="btn btn-sm btn-warning"
                                                    @click="
                                                        goToEditPage(record.id)
                                                    "
                                                >
                                                    <i class="fa fa-pen"></i>
                                                </button>
                                                &nbsp;
                                                <button
                                                    class="btn btn-sm btn-danger"
                                                    @click="
                                                        deleteSetting(record.id)
                                                    "
                                                >
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                                &nbsp;
                                                <button
                                                    class="btn btn-sm btn-info"
                                                    title="Upgrade Tier"
                                                    @click="upgradeTier(record.id, record.name, record.produk)"
                                                >
                                                    <i class="fa fa-level-up-alt"></i>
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
import Swal from "sweetalert2";
import { Inertia } from "@inertiajs/inertia";
import { onActivated } from "vue";

export default {
    props: ["settings"], // Data yang diterima dari backend
    data() {
        return {
            isLoading: false,
            searchTerm: "",
            filterTier: "",
            filterLp: "",
            filterAffiliate: "",
            filterExpired: "",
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
                    className: "text-start",
                },
                {
                    title: "Email", // Kolom User ID dan Device ID
                    key: "email",
                    dataIndex: "email",
                    className: "text-start",
                },
                {
                    title: "Referral",
                    key: "kode_referral",
                    dataIndex: "kode_referral",
                    className: "text-center",
                },
                {
                    title: "Langganan",
                    key: "langganan",
                    dataIndex: "langganan",
                    className: "text-center",
                },
                {
                    title: "Landingpage",
                    key: "lp",
                    dataIndex: "lp",
                    className: "text-center",
                },
                {
                    title: "Saldo AI",
                    key: "credit_balance",
                    dataIndex: "credit_balance",
                    className: "text-center",
                },
                {
                    title: "Tier",
                    key: "produk",
                    dataIndex: "produk",
                    className: "text-start",
                },
                {
                    title: "Expired",
                    key: "exp_date",
                    dataIndex: "exp_date",
                    className: "text-center",
                },
                {
                    title: "Login Terakhir",
                    key: "last_login_at",
                    dataIndex: "last_login_at",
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
            let data = this.settings || [];

            if (this.filterTier) {
                data = data.filter(item => {
                    const produk = item.produk || 'Trial';
                    return produk === this.filterTier;
                });
            }

            if (this.filterLp !== "") {
                data = data.filter(item => {
                    const lp = item.lp == 1 ? "1" : "0";
                    return lp === this.filterLp;
                });
            }

            if (this.filterAffiliate !== "") {
                data = data.filter(item => {
                    const aff = item.kode_referral ? "1" : "0";
                    return aff === this.filterAffiliate;
                });
            }

            if (this.filterExpired !== "") {
                const now = new Date();
                data = data.filter(item => {
                    const isExpired = item.exp_date && new Date(item.exp_date) < now;
                    return this.filterExpired === 'aktif' ? !isExpired : isExpired;
                });
            }

            if (this.searchTerm) {
                const term = this.searchTerm.toLowerCase();
                data = data.filter((item) =>
                    Object.keys(item).some(
                        (key) =>
                            item[key] !== null &&
                            item[key] !== undefined &&
                            String(item[key]).toLowerCase().includes(term)
                    )
                );
            }

            return data;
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
        handleTableChange(pagination) {
            this.currentPage = pagination.current;
            this.pageSize = pagination.pageSize;
        },
        onChange(page) {
            // Navigasi dengan pagination
            this.$inertia.get(`/users?page=${page}`);
        },

        // Fungsi untuk navigasi ke halaman tambah
        goToAddPage() {
            this.$inertia.visit("/users/create"); // Ganti dengan URL yang sesuai
        },

        // Fungsi untuk navigasi ke halaman edit
        goToEditPage(id) {
            this.$inertia.visit(`/users/${id}/edit`); // Ganti dengan URL yang sesuai
        },

        onActivated(id) {
            Swal.fire({
                title: "Apakah Anda yakin?",
                text: "Aktifkan Affiliate untuk akun ini!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, Aktifkan!",
            }).then((result) => {
                // console.log(result);
                if (result.isConfirmed) {
                    this.$inertia
                        .post("/ref/activate", { id: id })
                        .then(() => {
                            Swal.fire(
                                "Activated!",
                                "User berhasil diaktifkan.",
                                "success"
                            );
                        })
                        .catch((error) => {
                            Swal.fire(
                                "Gagal!",
                                "Terjadi kesalahan saat mengaktifkan.",
                                "error"
                            );
                        });
                }
            });
        },
        aktifkanLp(id) {
            Swal.fire({
                title: "Apakah Anda yakin?",
                text: "Aktifkan Landingpage untuk akun ini!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Ya, Aktifkan!",
            }).then((result) => {
                // console.log(result);
                if (result.isConfirmed) {
                    this.$inertia
                        .post("/activate-lp", { id: id })
                        .then(() => {
                            Swal.fire(
                                "Activated!",
                                "Landingpage berhasil diaktifkan.",
                                "success"
                            );
                        })
                        .catch((error) => {
                            Swal.fire(
                                "Gagal!",
                                "Terjadi kesalahan saat mengaktifkan.",
                                "error"
                            );
                        });
                }
            });
        },
        topupSaldo(id, name) {
            Swal.fire({
                title: `Topup Saldo AI: ${name}`,
                text: "Masukkan nominal topup (Rp)",
                input: 'number',
                inputAttributes: {
                    min: 1,
                    step: 1000
                },
                showCancelButton: true,
                confirmButtonText: 'Topup Sekarang',
                showLoaderOnConfirm: true,
                preConfirm: (amount) => {
                    if (!amount) {
                        Swal.showValidationMessage('Nominal harus diisi');
                    }
                    return amount;
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$inertia.post(route('users.topup'), {
                        id: id,
                        amount: result.value
                    }, {
                        onSuccess: () => {
                            Swal.fire('Berhasil!', 'Saldo berhasil ditambahkan.', 'success');
                        },
                        onError: () => {
                            Swal.fire('Gagal!', 'Terjadi kesalahan saat topup.', 'error');
                        }
                    });
                }
            });
        },
        upgradeTier(id, name, currentTier) {
            Swal.fire({
                title: `Upgrade Tier: ${name}`,
                text: "Pilih paket baru untuk user ini",
                input: 'select',
                inputOptions: {
                    'Trial': 'Trial (Free)',
                    'Personal': 'Personal (OpenAI)',
                    'Office': 'Office (Gemini + Data Source)',
                    'Corporate': 'Corporate (Gemini + Data Source)'
                },
                inputValue: currentTier || 'Personal',
                showCancelButton: true,
                confirmButtonText: 'Simpan',
                showLoaderOnConfirm: true,
                preConfirm: (tier) => {
                    return tier;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$inertia.post(route('users.upgrade'), {
                        id: id,
                        produk: result.value
                    }, {
                        onSuccess: () => {
                            Swal.fire('Berhasil!', 'Tier user berhasil diperbarui.', 'success');
                        },
                        onError: () => {
                            Swal.fire('Gagal!', 'Terjadi kesalahan saat update tier.', 'error');
                        }
                    });
                }
            });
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
                    this.$inertia.delete(`/users/${id}`); // Ganti dengan URL yang sesuai
                    Swal.fire("Deleted!", "User berhasil dihapus.", "success");
                }
            });
            // Mengirim permintaan DELETE ke controller
        },
    },
    mounted() {
        // if (this.hasSettingsData) {
        //     this.total = this.settings.total;
        //     this.currentPage = this.settings.current_page;
        //     this.data = this.settings.data;
        // }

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
