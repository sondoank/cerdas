<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper">
        <div class="content container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <div class="content-page-header">
                    <h5>Edit Paket</h5>
                </div>
            </div>
            <!-- /Page Header -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Edit Paket</h5>
                        </div>
                        <div class="card-body row">
                            <form @submit.prevent="submitForm">
                                <div>
                                    <input type="hidden" v-model="form.id" />
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >Nama</label
                                        >
                                        <div class="col-md-10">
                                            <input
                                                class="form-control"
                                                placeholder="Nama"
                                                type="text"
                                                required
                                                v-model="form.name"
                                            />
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >Perbulan</label
                                        >
                                        <div class="col-md-10">
                                            <input
                                                class="form-control"
                                                placeholder="harga perbulan"
                                                type="number"
                                                required
                                                v-model="form.perbulan"
                                            />
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >Persemester</label
                                        >
                                        <div class="col-md-10">
                                            <input
                                                class="form-control"
                                                placeholder="harga persemester"
                                                type="number"
                                                required
                                                v-model="form.persemester"
                                            />
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >Pertahun</label
                                        >
                                        <div class="col-md-10 col-12">
                                            <input
                                                class="form-control"
                                                placeholder="harga pertahun"
                                                type="number"
                                                required
                                                v-model="form.pertahun"
                                            />
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >Komisi 1 Bulan</label
                                        >
                                        <div class="col-md-2 col-12">
                                            <div class="input-group mb-3">
                                                <input
                                                    type="number"
                                                    class="form-control"
                                                    placeholder="Jumlah Komisi"
                                                    required
                                                    v-model="form.komisi"
                                                    aria-describedby="komisi"
                                                />
                                                <span
                                                    class="input-group-text"
                                                    id="komisi"
                                                    >%</span
                                                >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >Komisi 6 Bulan</label
                                        >
                                        <div class="col-md-2 col-12">
                                            <div class="input-group mb-3">
                                                <input
                                                    type="number"
                                                    class="form-control"
                                                    placeholder="Jumlah Komisi"
                                                    required
                                                    v-model="form.komisi_6"
                                                    aria-describedby="komisi"
                                                />
                                                <span
                                                    class="input-group-text"
                                                    id="komisi"
                                                    >%</span
                                                >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >Komisi 12 Bulan</label
                                        >
                                        <div class="col-md-2 col-12">
                                            <div class="input-group mb-3">
                                                <input
                                                    type="number"
                                                    class="form-control"
                                                    placeholder="Jumlah Komisi"
                                                    required
                                                    v-model="form.komisi_12"
                                                    aria-describedby="komisi"
                                                />
                                                <span
                                                    class="input-group-text"
                                                    id="komisi"
                                                    >%</span
                                                >
                                            </div>
                                        </div>
                                    </div>

                                    <div class="input-block mb-3 row">
                                        <label class="col-form-label col-md-2"
                                            >Deskripsi</label
                                        >
                                        <div class="col-md-10">
                                            <!-- <CkEditor v-model="form.description" /> -->
                                            <textarea
                                                class="form-control"
                                                placeholder="Deskripsi"
                                                required
                                                rows="15"
                                                v-model="form.description"
                                            ></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="input-block mb-3 row">
                                    <div class="col-md-10 offset-md-2">
                                        <button
                                            type="submit"
                                            class="btn m-1 btn-primary"
                                        >
                                            Submit
                                        </button>
                                        <Link
                                            href="/paket"
                                            class="btn m-1 btn-secondary"
                                            >Cancel</Link
                                        >
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from "vue";
import CkEditor from "@/Components/CkEditor.vue";
import { Inertia } from "@inertiajs/inertia";
import { Link, useForm } from "@inertiajs/vue3";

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
    paket: {
        type: Array,
        default: [],
    },
});

const form = useForm({
    id: props.paket?.id || "",
    name: props.paket?.name || "",
    perbulan: props.paket?.perbulan || "",
    persemester: props.paket?.persemester || "",
    pertahun: props.paket?.pertahun || "",
    description: props.paket?.description || "",
    // file: null,
    komisi: props.paket?.komisi || "",
    komisi_6: props.paket?.komisi_6 || "",
    komisi_12: props.paket?.komisi_12 || "",
});

function handleFileUpload(event) {
    form.file = event.target.files[0]; // Ambil file dari input
}

const submitForm = () => {
    console.log(form);
    form.post("/paket/store", {
        onSuccess: () => {
            Swal.fire({
                title: "Berhasil!",
                text: "Paket Berhasil diubah",
                icon: "success",
                confirmButtonText: "OK",
            }).then(() => {
                resetForm();
            });
        },
        onError: (errors) => {
            Swal.fire({
                title: "Error!",
                text: errors.response.data.message,
                icon: "error",
                confirmButtonText: "OK",
            });
        },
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
