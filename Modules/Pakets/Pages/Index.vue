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
            <h5>{{ $t("Package") }}</h5>
          </div>
          <!-- Tombol Add -->
          <div>
            <!-- <a class="btn btn-success btn-sm me-3" href="/crm/contact/export">
                            <i class="fa fa-download"></i> Export
                        </a> -->
            <Link href="/paket/create" class="btn btn-primary me-3 btn-sm">
              <i class="fa fa-plus"></i>{{ $t("New Package") }}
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
                  <template #bodyCell="{ column, record, index }">
                    <template class="" v-if="column.key === 'no'">
                      <div class="text-center">{{ index + 1 }}</div>
                    </template>
                    <template class="" v-if="column.key === 'description'">
                      <div
                        class="text-center"
                        style="max-width: 300px; white-space: nowrap; overflow: hidden"
                      >
                        {{ record.description }}
                      </div>
                    </template>
                    <template v-if="column.key === 'action'">
                      <div class="d-flex justify-content-center align-items-center">
                        <Link
                          :href="`/paket/edit?id=${record.id}`"
                          class="btn btn-warning btn-sm me-2"
                        >
                          <i class="fa fa-edit me-1"></i>Edit
                        </Link>
                        <button
                          class="btn text-white btn-danger btn-sm me-2"
                          @click="deletePaket(record.id)"
                        >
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
  <!-- <div v-if="modalDelete" class="modal" tabindex="-1" style="display: block">
        <div class="modal-dialog " style="margin-top: 10%;">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Proses Pesan</h5>
                    <button type="button" class="btn-close" @click="closeDeleteModal"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent="processDelete(form)">
                        <div class="form-group mb-3">
                            <label for="type">Pilih Pesan</label>
                            <select class="form-select" v-model="form.category" id="category">
                                <option selected disabled value="">Pilih Kategori</option>
                                <option v-for="item in category" :value="item.category" :key="item.category">
                                    {{ item.category }}
                                </option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <button type="submit" class="btn btn-primary">
                                Pilih
                            </button>
                            &nbsp;
                            <button type="button" class="btn btn-secondary ml-3" @click="closeDeleteModal">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> -->
</template>
<script setup>
import { ref, onMounted, computed, watch } from "vue";
import { Inertia } from "@inertiajs/inertia";
import { Link, useForm } from "@inertiajs/vue3";
import { Button } from "bootstrap";
import Swal from "sweetalert2";
import axios from "axios";

const isLoading = ref(false);
const modalDelete = ref(false);

const openModalDelete = () => {
  modalDelete.value = true;
};

const closeDeleteModal = () => {
  modalDelete.value = false;
};

onMounted(() => {
  Inertia.on("start", () => {
    isLoading.value = true;
  });
  Inertia.on("finish", () => {
    isLoading.value = false;
  });
});

const props = defineProps({
  pakets: {
    type: Object,
    default: {},
  },
});

const pakets = ref(props.pakets);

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
    title: "Nama",
    dataIndex: "name",
    key: "name",
    className: "text-center",
  },
  {
    title: "Harga Perbulan",
    dataIndex: "perbulan",
    key: "perbulan",
    className: "text-center",
  },
  {
    title: "Harga Persemester",
    dataIndex: "persemester",
    key: "persemester",
    className: "text-center",
  },
  {
    title: "Harga Pertahun",
    dataIndex: "pertahun",
    key: "pertahun",
    className: "text-center",
  },
  {
    title: "Deskripsi",
    dataIndex: "description",
    key: "description",
    className: "text-center",
  },
  {
    title: "Action",
    key: "action",
  },
];

// const form = useForm({
//     category: props.category.category || '',
// });

watch(
  () => props.pakets,
  (newpakets) => {
    pakets.value = [...newpakets];
  }
);

const filteredData = computed(() => {
  // console.log('value', searchTerm.value);
  if (!searchTerm.value) {
    return pakets.value;
  }
  const lowerSearchTerm = searchTerm.value.toLowerCase();
  return pakets.value.filter((item) =>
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

const deletePaket = (id) => {
  Swal.fire({
    title: "Apakah Anda Yakin?",
    text: "Anda akan menghapus data ini",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Ya, Hapus",
    cancelButtonText: "Batal",
  }).then((result) => {
    if (result.value) {
      axios.get(`/paket/delete?id=${id}`).then((response) => {
        // console.log('response', response);
        if (response.status === 200) {
          Swal.fire({
            title: "Berhasil!",
            text: "Kontak berhasil dihapus",
            icon: "success",
            confirmButtonText: "OK",
          });
          pakets.value = pakets.value.filter((paket) => paket.id !== id);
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

// const processDelete = (category) => {
//     console.log('category', category.category);
//     if (form.category === '') {
//         Swal.fire({
//             title: 'Error!',
//             text: 'Pilih kategori terlebih dahulu',
//             icon: 'error',
//             confirmButtonText: 'OK',
//         });
//     } else {
//         axios.post('/crm/contact/delete', {
//             category: form.category,
//         })
//             .then((response) => {
//                 if (response.status === 200) {
//                     Swal.fire({
//                         title: 'Berhasil!',
//                         text: 'Kontak berhasil dihapus',
//                         icon: 'success',
//                         confirmButtonText: 'OK',
//                     });
//                     Inertia.reload();
//                     // pakets.value = pakets.value.filter(contact => contact.category !== category.category);
//                     // closeDeleteModal();
//                 } else {
//                     Swal.fire({
//                         title: 'Error!',
//                         text: 'Terjadi kesalahan',
//                         icon: 'error',
//                         confirmButtonText: 'OK',
//                     });
//                 }
//             });
//     }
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
</style>
