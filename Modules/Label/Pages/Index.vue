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
                        <h5>Label</h5>
                    </div>
                    <div>
                        <Link href="/label/form" class="btn btn-primary me-3 btn-sm">
                        <i class="fa fa-plus"></i>Label Baru
                        </Link>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="card-table">
                        <div class="card-body">
                            <div class="table-responsive">
                                <a-input v-model:value="searchTerm" placeholder="Search..."
                                    class="mb-3 col-md-2 end-0" />
                                <a-table class="stripped table-hover" :columns="columns" :data-source="filteredData"
                                    :row-key="'id'" :pagination="{
                                        current: currentPage,
                                        pageSize: pageSize,
                                        total: filteredData.length,
                                        showSizeChanger: true,
                                        showQuickJumper: true
                                    }" @change="handleTableChange">
                                    <template #bodyCell="{ column, record, index }">
                                        <template class="" v-if="column.key === 'no'">
                                            <div class="text-center">{{ index + 1 }}</div>
                                        </template>
                                        <template v-if="column.key === 'action'">
                                            <div class="d-flex justify-content-center align-items-center">
                                                <Link :href="`/label/form?id=${record.id}`"
                                                    class="btn btn-warning btn-sm me-2">
                                                <i class="fa fa-edit me-1"></i>Edit
                                                </Link>
                                                <button class="btn text-white btn-danger btn-sm me-2"
                                                    @click="deleteLabel(record.id)">
                                                    <i class="fa fa-trash me-1"></i>Delete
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
        </div>
    </div>
</template>
<script setup>
import { ref, onMounted, computed, watch } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import { Link, useForm, } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import axios from 'axios';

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
    categories: {
        type: Object,
        default: {},
    },
});

const categories = ref(props.categories);



const searchTerm = ref('');
const currentPage = ref(1);
const pageSize = ref(10);

const columns = [
    {
        title: 'No',
        key: 'no',
        className: 'text-center',
        sorter: (a, b) => a.id - b.id,
    },
    {
        title: 'Nama',
        dataIndex: 'name',
        key: 'name',
        className: 'text-center',
    },
    {
        title: 'Action',
        key: 'action',
    },
];


watch(
    () => props.categories,
    (newcategories) => {
        categories.value = [...newcategories];
    }
);

const filteredData = computed(() => {
    // console.log('value', searchTerm.value);
    if (!searchTerm.value) {
        return categories.value;
    }
    const lowerSearchTerm = searchTerm.value.toLowerCase();
    return categories.value.filter((item) =>
        Object.values(item).some(
            (value) => String(value).toLowerCase().includes(lowerSearchTerm)
        )
    );
});


// Event handler untuk pagination
const handleTableChange = (pagination) => {
    currentPage.value = pagination.current;
    pageSize.value = pagination.pageSize;
};


const deleteLabel = (id) => {
    // console.log('id', id);
    Swal.fire({
        title: 'Apakah Anda Yakin?',
        text: 'Anda akan menghapus data ini',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.value) {
            axios.get(`/label/delete?id=${id}`)
                .then((response) => {
                    if (response.status === 200) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: 'Kontak berhasil dihapus',
                            icon: 'success',
                            confirmButtonText: 'OK',
                        });
                        categories.value = categories.value.filter(categorie => categorie.id !== id);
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
