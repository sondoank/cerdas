<script setup>
import { ref, onMounted, computed, watch } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import { Link, useForm, } from '@inertiajs/vue3';

const isLoading = ref(false);

onMounted(() => {
    Inertia.on('start', () => {

        isLoading.value = true;
    });
    Inertia.on('finish', () => {
        isLoading.value = false;
    });
});

const props = defineProps({
    diskon: {
        type: Object,
        default: {},
    },
});

const form = useForm({
    kode_diskon: props.diskon?.kode_diskon || '',
    id: props.diskon?.id || '',
    total_diskon: props.diskon?.total_diskon || '',
    status: props.diskon?.status || '',
});

const submitForm = () => {
    form.post('/diskon/store', {
        onSuccess: () => {
            const message = form.id ? 'label berhasil diupdate' : 'label berhasil dibuat';
            Swal.fire({
                title: 'Berhasil!',
                text: message,
                icon: 'success',
                confirmButtonText: 'OK',
            }).then(() => {
                resetForm();
            });
        },
        onError: (errors) => {
            Swal.fire({
                title: 'Error!',
                text: errors.response.data.message,
                icon: 'error',
                confirmButtonText: 'OK',
            });
        },
    });
};

const resetForm = () => {
    form.name = '';
};
</script>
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
                    <h5>Tambah label</h5>
                </div>
            </div>
            <!-- /Page Header -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Tambah label</h5>
                        </div>
                        <div class="card-body row">
                            <form @submit.prevent="submitForm">
                                <input type="text" v-model="form.id" hidden>
                                <div class="input-block mb-3 row">
                                    <div class="col-md-6">
                                        <label class="col-form-label col-md-2">Kode Diskon</label>
                                        <div class="">
                                            <input class="form-control" placeholder="Kode Diskon" type="text"
                                                v-model="form.kode_diskon">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="col-form-label col-md-2">Total Diskon</label>
                                        <div class="">
                                            <input class="form-control" placeholder="Total Diskon" type="number"
                                                v-model="form.total_diskon">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="col-form-label col-md-2">Status</label>
                                        <div class="">
                                            <select class="form-select" v-model="form.status">
                                                <option value="" selected disabled>Pilih Status</option>
                                                <option value="1">Aktif</option>
                                                <option value="2">Tidak Aktif</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <!-- <div class="input-block mb-3 row">
                                    <label class="col-form-label col-md-2">Total Diskon</label>
                                    <div class="col-md-4">
                                        <input class="form-control" placeholder="Total Diskon" type="number"
                                            v-model="form.total_diskon">
                                    </div>
                                </div> -->
                                <div class="input-block mb-3 row">
                                    <div class="">
                                        <button type="submit" class="btn m-1 btn-primary">Submit</button>
                                        <Link href="/diskon" class="btn m-1 btn-secondary">Cancel</Link>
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