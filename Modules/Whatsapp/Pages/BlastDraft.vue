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
            <h5>Draft Pesan</h5>
          </div>
          <!-- Tombol Add -->
          <div>
            <button class="btn btn-primary m-1 btn-sm" @click="prosesPesan">
              <i class="fa fa-play"></i> Proses Pesan
            </button>
            <button class="btn btn-danger m-1 btn-sm" @click="hapusPesan">
              <i class="fa fa-trash"></i> Batalkan Pesan
            </button>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="row">
        <div class="col-sm-12">
          <div class="card-table">
            <div class="card-body">
              <div v-if="$page.props.flash.success" class="alert alert-success">
                {{ $page.props.flash.success }}
              </div>
              <div v-if="$page.props.flash.error" class="alert alert-danger">
                {{ $page.props.flash.error }}
              </div>
              <div class="table-responsive">
                <a-table
                  class="stripped table-hover"
                  :columns="columns"
                  :data-source="data"
                >
                  <template #bodyCell="{ column, record, index }">
                    <template v-if="column.key === 'no'">
                      <div>
                        {{ index + 1 + (currentPage - 1) * 10 }}
                      </div>
                    </template>

                    <template v-if="column.key === 'Action'">
                      <div>
                        <!-- <button class="btn btn-sm btn-warning" @click="
                                                    goToEditPage(record.id)
                                                    ">
                                                    <i class="fa fa-pen"></i>
                                                </button> -->
                        &nbsp;
                        <button
                          class="btn btn-sm btn-danger"
                          @click="deleteSetting(record.id)"
                        >
                          <i class="fa fa-trash"></i>
                        </button>
                      </div>
                    </template>
                  </template>
                </a-table>

                <div class="d-flex justify-content-between mt-3">
                  <div>
                    <vue-awesome-paginate
                      :total-items="total"
                      v-model="currentPage"
                      :items-per-page="10"
                      :max-pages-shown="5"
                      @click="onChange"
                    />
                  </div>
                  <div>
                    <p class="text-muted mb-0" :key="currentPage">
                      Page {{ currentPage }} of {{ Math.ceil(total / 10) }} (Total
                      {{ total }} records)
                    </p>
                  </div>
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

<script>
import Swal from "sweetalert2";
import { Inertia } from "@inertiajs/inertia";
import axios from "axios";

export default {
  props: ["settings"], // Data yang diterima dari backend
  data() {
    return {
      isLoading: false,
      columns: [
        {
          title: "No", // Kolom nomor urut
          key: "no",
          scopedSlots: { customRender: "no" },
        },
        {
          title: "Phone", // Kolom User ID dan Device ID
          key: "phone",
          dataIndex: "phone",
        },
        {
          title: "Pesan", // Kolom User ID dan Device ID
          key: "message",
          dataIndex: "message",
        },
        {
          title: "Action", // Kolom untuk tombol Edit & Delete
          key: "Action",
          scopedSlots: { customRender: "Action" },
        },
      ],
      total: 0, // Default nilai total
      currentPage: 1, // Default nilai halaman pertama
      data: [], // Default data kosong
    };
  },
  computed: {
    // Computed property untuk memeriksa data settings dan mengupdate nilai properti
    hasSettingsData() {
      return this.settings && Array.isArray(this.settings.data);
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
    onChange(page) {
      // Navigasi dengan pagination
      this.$inertia.get(`/users?page=${page}`);
    },

    hapusPesan() {
      let ids = this.data.map((item) => item.id);
      // kirim request ke controller
      this.$inertia.post("/blast/hapus", { ids: ids });
    },

    // Fungsi untuk navigasi ke halaman tambah
    // prosesPesan() {
    //   let ids = this.data.map((item) => item.id);
    //   // console.log(ids);
    //   this.$inertia.post("/blast/proses", { ids: ids }); // Ganti dengan URL yang sesuai
    // },

    prosesPesan() {
      let ids = this.data.map((item) => item.id);

      axios
        .post("/blast/proses", { ids: ids })
        .then((response) => {
          if (response.data.status == 200) {
            this.$inertia.visit("/crm/blast");
          } else {
            Swal.fire({
              icon: "error",
              title: "Gagal!",
              text: "Pesan gagal di proses",
            });
          }
        })
        .catch((error) => {
          console.error("Terjadi kesalahan saat memproses:", error);
          // Opsional: tampilkan pesan error ke user
        });
    },

    // Fungsi untuk navigasi ke halaman edit
    //   goToEditPage(id) {
    //     this.$inertia.visit(`/users/${id}/edit`); // Ganti dengan URL yang sesuai
    //  },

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
          this.$inertia.delete(`/blast/hapus?id=${id}`); // Ganti dengan URL yang sesuai
          Swal.fire("Deleted!", "User berhasil dihapus.", "success");
        }
      });
      // Mengirim permintaan DELETE ke controller
    },
  },
  mounted() {
    if (this.hasSettingsData) {
      this.total = this.settings.total;
      this.currentPage = this.settings.current_page;
      this.data = this.settings.data;
    }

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
</style>
