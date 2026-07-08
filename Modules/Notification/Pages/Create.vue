<template>
    <!-- <layout-header></layout-header>
    <layout-sidebar></layout-sidebar> -->
    <MainLayout></MainLayout>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh;">
        <!-- Placeholder Lazy Loading -->
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper">

        <div class="content container-fluid">
            <div class="page-header">
                <div class="content-page-header">
                    <h5>Tambah Notifikasi</h5>
                </div>
            </div>
            <!-- <div v-if="$page.props.flash.success" class="alert alert-success">
                {{ $page.props.flash.success }}
            </div>
            <div v-if="$page.props.flash.error" class="alert alert-danger">
                {{ $page.props.flash.error }}
            </div> -->
            <form @submit.prevent="submitForm">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="d-flex justify-content-end mb-3">
                                <Link :href="`/notification`" class="btn btn-secondary">
                                Kembali
                                </Link>
                                &nbsp; &nbsp;
                                <button type="submit" class="btn btn-primary">
                                    Simpan Notifikasi
                                </button>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mt-2">
                                    <label for="title">Judul</label>
                                    <input v-model="form.title" type="text" class="form-control" id="title" required
                                        placeholder="Masukkan judul Notifikasi" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mt-2">
                                    <label for="hari">Hari</label>
                                    <input v-model="form.hari" type="number" class="form-control" id="hari"
                                        placeholder="Masukkan Hari sebelum expired" />
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mt-2">
                                    <label for="status">Status</label>
                                    <select v-model="form.status" class="form-select" id="status" required>
                                        <option value="">Pilih Status</option>
                                        <option value="1">Aktif</option>
                                        <option value="0">Tidak Aktif</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified">
                                    <li class="nav-item">
                                        <a class="nav-link" :class="{ active: activeTab === 'wa' }" href="#" @click.prevent="activeTab = 'wa'">
                                            WhatsApp Template
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" :class="{ active: activeTab === 'email' }" href="#" @click.prevent="activeTab = 'email'">
                                            Email Template
                                        </a>
                                    </li>
                                </ul>
                                <div class="mt-4 mb-2">
                                    <h6 v-if="activeTab === 'wa'" class="text-primary"><i class="fab fa-whatsapp"></i> Sedang Mengedit: <b>Template WhatsApp</b></h6>
                                    <h6 v-else class="text-info"><i class="fa fa-envelope"></i> Sedang Mengedit: <b>Template Email (HTML)</b></h6>
                                </div>
                                <div class="tab-content mt-3">
                                    <div class="tab-pane" :class="{ 'show active': activeTab === 'wa' }" v-show="activeTab === 'wa'">
                                        <div class="form-group">
                                            <label for="content">Pesan (WhatsApp)</label>
                                            <textarea class="form-control" v-model="form.content" required rows="15"
                                                id="content" placeholder="Gunakan [nama], [panggilan], dll sebagai placeholder"></textarea>
                                        </div>
                                    </div>
                                    <div class="tab-pane" :class="{ 'show active': activeTab === 'email' }" v-show="activeTab === 'email'">
                                        <div class="form-group">
                                            <label for="content_email">Pesan (Email - HTML Allowed)</label>
                                            <textarea class="form-control" v-model="form.content_email" rows="15"
                                                id="content_email" placeholder="Masukkan konten HTML atau teks untuk email"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>
<script setup>
import { ref, onMounted } from 'vue';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { Inertia } from '@inertiajs/inertia';
import MainLayout from '@/Layouts/MainLayout.vue';


const isLoading = ref(false);
const activeTab = ref('wa');


onMounted(() => {
    Inertia.on('start', () => {
        // console.log('start');
        isLoading.value = true;
    });
    Inertia.on('finish', () => {
        // console.log('finish');
        isLoading.value = false;
    });
});


const form = useForm({
    title: '',
    content: '',
    content_email: '',
    status: '',
    hari: '',
});


const submitForm = () => {
    form.post('/notification', {
        onSuccess: () => {
            Swal.fire({
                title: 'Berhasil!',
                text: 'Notifikasi berhasil ditambahkan',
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

// bersihkan form
const resetForm = () => {
    form.title = '';
    form.content = '';
    form.content_email = '';
    form.status = '';
    form.hari = '';
};

</script>
<style>
.spinner {
    border: 8px solid #eaeaea;
    /* Background spinner */
    border-top: 8px solid #0564a3;
    /* Warna spinner */
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
}
</style>