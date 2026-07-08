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
                <div class="content-page-header d-flex justify-content-between">
                    <h5>Notification</h5>
                    <Link :href="`/notification/create`" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus"></i> Notification Baru
                    </Link>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="card-table">
                        <div class="card-body">
                            <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded mb-3">
                                <li class="nav-item">
                                    <a class="nav-link" :class="{ active: activeTab === 'wa' }" href="#" @click.prevent="activeTab = 'wa'">
                                        <i class="fab fa-whatsapp me-1"></i> WhatsApp
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" :class="{ active: activeTab === 'email' }" href="#" @click.prevent="activeTab = 'email'">
                                        <i class="far fa-envelope me-1"></i> Email
                                    </a>
                                </li>
                            </ul>
                            <div v-if="$page.props.flash.success" class="alert alert-success">
                                {{ $page.props.flash.success }}
                            </div>
                            <div v-if="$page.props.flash.error" class="alert alert-danger">
                                {{ $page.props.flash.error }}
                            </div>
                            <div class="table-responsive">

                                <a-table class="stripped table-hover" :columns="columns" :data-source="data" :pagination="false">
                                    <template #bodyCell="{ column, record, index }">
                                        <template v-if="column.key === 'no'">
                                                {{ index + 1 }}
                                        </template>
                                        <template v-if="column.key === 'content'">
                                            <div class="text-truncate" style="max-width: 400px;">
                                                {{ getPreview(record) }}
                                            </div>
                                        </template>
                                        <template v-if="column.key === 'status'">
                                            <div>
                                                <span v-if="record.status === 1" class="text-success">Aktif</span>
                                                <span v-else class="text-danger">Tidak Aktif</span>
                                            </div>
                                        </template>
                                        <template v-if="column.key === 'Action'">
                                            <div>
                                                <Link :href="`/notification/${record.id}/edit?tab=${activeTab}`"
                                                    class="btn btn-sm btn-warning">
                                                <i class="fa fa-pen"></i>
                                                </Link>
                                                &nbsp;
                                                <button class="btn btn-sm btn-danger" @click="deleteSetting(record.id)">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </template>
                                    </template>
                                </a-table>

                                <div class="d-flex justify-content-end mt-3">
                                    <p class="text-muted mb-0">
                                        Total {{ total }} records
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Table -->
        </div>
    </div>
</template>
<script setup>
import { ref, computed, watch, onMounted } from 'vue';
const activeTab = ref('wa');
import { usePage, Link } from '@inertiajs/vue3';
import { Inertia } from '@inertiajs/inertia';
import axios from 'axios';
import MainLayout from '@/Layouts/MainLayout.vue';


const isLoading = ref(false);


onMounted(() => {
    Inertia.on('start', () => {
        // console.log('start');
        isLoading.value = true;
    });
    Inertia.on('finish', () => {
        // console.log('finish');
        // isLoading.value = false;
    });
});

// Data dan properti
// Menangani data dengan fallback untuk mencegah undefined
const props = usePage().props;
const data = ref(props.notifications || []);
const total = computed(() => data.value.length);
// Kolom untuk tabel
const columns = computed(() => [
    { title: 'No', key: 'no', scopedSlots: { customRender: 'no' } },
    { title: 'Judul', key: 'title', dataIndex: 'title' },
    {
        title: activeTab.value === 'wa' ? 'Pesan (WA)' : 'Pesan (Email)', 
        key: 'content',
    },
    {
        title: 'Status',
        key: 'status',
        scopedSlots: { customRender: 'status' }
    },
    { title: 'Action', key: 'Action', scopedSlots: { customRender: 'Action' } },
]);

// console.log(columns);

// Hapus fungsi onChange pagination


// Fungsi untuk menghapus notifikasi
const deleteSetting = (id) => {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: 'Notifikasi akan dihapus',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            axios.delete(`/notification/${id}`)
                .then((response) => {
                    if (response.status === 200) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Notifikasi berhasil dihapus',
                            icon: 'success',
                            confirmButtonText: 'OK',
                        });
                        data.value = data.value.filter(notification => notification.id !== id);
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

// Watcher untuk memperbarui data jika props berubah (Inertia reload)
watch(() => usePage().props.notifications, (newNotifications) => {
    data.value = newNotifications || [];
});

const getPreview = (record) => {
    const text = activeTab.value === 'wa' ? record.content : record.content_email;
    if (!text) return '-';
    // Strip HTML tags
    const stripped = text.replace(/<[^>]*>?/gm, '');
    const maxLength = 80;
    return stripped.length > maxLength ? stripped.substring(0, maxLength) + '...' : stripped;
};
</script>
<style scoped>
:deep(.ant-table-cell) {
    white-space: normal;

}
</style>