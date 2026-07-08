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
    tutorial: {
        type: Object,
        default: {},
    },

});

const form = useForm({
    judul: props.tutorial?.judul || '',
    url: props.tutorial?.url || '',
    page_path: props.tutorial?.page_path || '',
    id: props.tutorial?.id || '',
});

const submitForm = () => {
    form.post('/tutorial/store', {
        onSuccess: () => {
            const message = form.id ? 'Tutorial berhasil diupdate' : 'Tutorial berhasil dibuat';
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
    form.judul = '';
    form.url = '';
    form.page_path = '';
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
                    <h5>Tambah Tutorial</h5>
                </div>
            </div>
            <!-- /Page Header -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title">Tambah Tutorial</h5>
                        </div>
                        <div class="card-body row">
                            <form @submit.prevent="submitForm">
                                <input type="text" v-model="form.id" hidden>
                                <div class="input-block mb-3 row">
                                    <label class="col-form-label col-md-2">Judul</label>
                                    <div class="col-md-10">
                                        <input class="form-control" placeholder="Judul" type="text"
                                            v-model="form.judul">
                                    </div>
                                </div>
                                <div class="input-block mb-3 row">
                                    <label class="col-form-label col-md-2">URL</label>
                                    <div class="col-md-10">
                                        <input class="form-control" placeholder="URL" type="text" v-model="form.url">
                                    </div>
                                </div>
                                <div class="input-block mb-3 row">
                                    <label class="col-form-label col-md-2">Target Halaman</label>
                                    <div class="col-md-10">
                                        <input class="form-control" placeholder="URL halaman tujuan (misal: /device)" type="text" v-model="form.page_path">
                                        <small class="text-muted">Kosongkan jika tidak ditautkan ke halaman khusus.</small>
                                    </div>
                                </div>
                                <div class="input-block mb-3 row">
                                    <div class="col-md-10 offset-md-2">
                                        <button type="submit" class="btn m-1 btn-primary">Submit</button>
                                        <Link href="/tutorial" class="btn m-1 btn-secondary">Cancel</Link>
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