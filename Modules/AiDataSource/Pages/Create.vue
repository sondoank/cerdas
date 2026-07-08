<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="content-page-header">
                    <h5>{{ $t("ads.create_data_source") }}</h5>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <form @submit.prevent="onSubmit">
                                <div class="d-flex justify-content-end mb-3">
                                    <button
                                        type="button"
                                        class="btn btn-secondary"
                                        @click="backPage()"
                                    >
                                        {{ $t("ads.btn_back") }}
                                    </button>
                                    &nbsp; &nbsp;
                                    <button type="submit" class="btn btn-primary">
                                        {{ $t("ads.btn_save") }}
                                    </button>
                                </div>

                                <div class="form-group mt-2">
                                    <label for="title"
                                        >{{ $t("ads.title_label") }}
                                        <span class="text-danger">*</span></label
                                    >
                                    <input
                                        v-model="form.title"
                                        type="text"
                                        class="form-control"
                                        id="title"
                                        required
                                        :placeholder="$t('ads.title_placeholder')"
                                    />
                                </div>





                                <div class="form-group mt-3">
                                    <label for="business_context">{{ $t("ads.business_context_label") }}</label>
                                    <textarea
                                        v-model="form.business_context"
                                        class="form-control"
                                        id="business_context"
                                        rows="4"
                                        :placeholder="$t('ads.business_context_placeholder')"
                                    ></textarea>
                                    <small class="form-text text-muted">
                                        {{ $t("ads.business_context_help") }}
                                    </small>
                                </div>

                                <div class="form-group mt-3">
                                    <label>{{ $t("ads.source_type_label") }}</label>
                                    <div class="d-flex mt-2">
                                        <div class="form-check me-4">
                                            <input class="form-check-input" type="radio" v-model="form.source_type" value="file" id="type_file">
                                            <label class="form-check-label" for="type_file">{{ $t("ads.type_file") }}</label>
                                        </div>
                                        <div class="form-check me-4">
                                            <input class="form-check-input" type="radio" v-model="form.source_type" value="google_sheet" id="type_gsheet">
                                            <label class="form-check-label" for="type_gsheet">{{ $t("ads.type_gsheet") }}</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" v-model="form.source_type" value="inventory" id="type_inventory">
                                            <label class="form-check-label text-primary fw-bold" for="type_inventory">
                                                <i class="fa fa-box me-1"></i> {{ $t("ads.type_inventory") }}
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div v-if="form.source_type === 'file'" class="form-group mt-3">
                                    <label class="fw-bold mb-2">Upload File Data (Excel/CSV)</label>
                                    <div class="position-relative" style="min-height: 140px;">
                                        <input
                                            @change="handleFileUpload"
                                            type="file"
                                            id="data_file"
                                            accept=".xlsx,.xls,.csv"
                                            class="position-absolute w-100 h-100 opacity-0 top-0 start-0"
                                            style="cursor: pointer; z-index: 2;"
                                        />
                                        <div class="p-4 rounded-3 text-center transition-all h-100 d-flex flex-column justify-content-center align-items-center" 
                                             style="border: 2px dashed #a5b4fc; background: #f8fafc; position: relative; z-index: 1;">
                                            <i v-if="form.data_file" class="fas fa-file-excel fa-3x text-success mb-2"></i>
                                            <i v-else class="fas fa-cloud-upload-alt fa-3x text-primary mb-2 opacity-75"></i>
                                            
                                            <h6 class="text-dark fw-bold mb-1 mt-2">
                                                <span v-if="form.data_file" class="text-success">{{ form.data_file.name }}</span>
                                                <span v-else>Tarik file ke sini atau klik untuk mencari</span>
                                            </h6>
                                            <p class="small text-muted mb-0">Format didukung: .xlsx, .xls, .csv (Maks. 10MB)</p>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <a 
                                            href="/templates/contoh_data_produk.xlsx?v=1.3" 
                                            download 
                                            class="btn btn-sm btn-outline-success rounded-pill px-3 shadow-sm"
                                        >
                                            <i class="fa fa-download me-1"></i>
                                            {{ $t("ads.download_template") }}
                                        </a>
                                    </div>
                                </div>

                                <div v-if="form.source_type === 'google_sheet'" class="form-group mt-3">
                                    <label for="google_sheet_url">{{ $t("ads.gsheet_label") }}</label>
                                    <div class="d-flex gap-2">
                                        <input
                                            v-model="form.google_sheet_url"
                                            type="url"
                                            class="form-control"
                                            id="google_sheet_url"
                                            placeholder="https://docs.google.com/spreadsheets/d/..."
                                        />
                                        <a href="https://docs.google.com/spreadsheets/u/0/" target="_blank" class="btn btn-outline-primary d-flex align-items-center text-nowrap">
                                            <i class="fa fa-external-link-alt me-1"></i> {{ $t("ads.open_gsheet") }}
                                        </a>
                                    </div>
                                    <div class="alert alert-warning mt-3 border-0 bg-warning-light">
                                        <h6 class="fw-bold"><i class="fa fa-info-circle me-1"></i> {{ $t("ads.gsheet_guide_title") }}</h6>
                                        <ol class="small mb-0 ps-3">
                                            <li>{{ $t("ads.gsheet_guide_1") }}</li>
                                            <li><span v-html="$t('ads.gsheet_guide_2')"></span></li>
                                            <li><span v-html="$t('ads.gsheet_guide_3')"></span></li>
                                            <li>{{ $t("ads.gsheet_guide_4") }}</li>
                                        </ol>
                                        <div class="mt-2 small text-muted fst-italic">
                                            {{ $t("ads.gsheet_sync_info") }}
                                        </div>
                                    </div>
                                </div>

                                <div v-if="form.source_type === 'inventory'" class="form-group mt-3">
                                    <div class="p-4 rounded-3 text-center border border-primary" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.05) 0%, rgba(99, 102, 241, 0.05) 100%);">
                                        <div class="icon-box-custom mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="background: rgba(99, 102, 241, 0.1); width: 60px; height: 60px;">
                                            <i class="fa fa-magic text-primary fa-2x pulse-animation"></i>
                                        </div>
                                        <h5 class="text-primary fw-bold">{{ $t("ads.inventory_title") }}</h5>
                                        <p class="text-muted small mb-0">
                                            Dengan memilih tipe ini, AI Data Source akan dihubungkan secara otomatis dengan modul <strong>Inventori</strong>. <br>
                                            Setiap perubahan stok, harga, dan penambahan produk di menu Inventori akan langsung diupdate ke sistem AI tanpa perlu Anda melakukan apapun.
                                        </p>
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    <label for="is_active">{{ $t("ads.status_label") }}</label>
                                    <div class="form-check">
                                        <input
                                            v-model="form.is_active"
                                            class="form-check-input"
                                            type="checkbox"
                                            id="is_active"
                                        />
                                        <label
                                            class="form-check-label"
                                            for="is_active"
                                        >
                                            {{ $t("ads.activate_datasource") }}
                                        </label>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>


                    <!-- New Rules & Guidelines Card -->
                    <div class="card mt-4 border-primary shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0"><i class="fa fa-info-circle me-2"></i> {{ $t("ads.rules_title") }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 border-end">
                                    <h6 class="fw-bold text-success"><i class="fa fa-check-circle me-1"></i> {{ $t("ads.rules_allowed_title") }}</h6>
                                    <ul class="small text-muted ps-3">
                                        <li class="mb-2"><span v-html="$t('ads.rules_allowed_1')"></span></li>
                                        <li class="mb-2"><span v-html="$t('ads.rules_allowed_2')"></span></li>
                                        <li class="mb-2"><span v-html="$t('ads.rules_allowed_3')"></span></li>
                                        <li class="mb-2"><span v-html="$t('ads.rules_allowed_4')"></span></li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="fw-bold text-danger"><i class="fa fa-exclamation-triangle me-1"></i> {{ $t("ads.rules_avoid_title") }}</h6>
                                    <ul class="small text-muted ps-3">
                                        <li class="mb-2"><span v-html="$t('ads.rules_avoid_1')"></span></li>
                                        <li class="mb-2"><span v-html="$t('ads.rules_avoid_2')"></span></li>
                                        <li class="mb-2"><span v-html="$t('ads.rules_avoid_3')"></span></li>
                                        <li class="mb-2"><span v-html="$t('ads.rules_avoid_4')"></span></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="alert alert-light border mt-3 mb-0">
                                <small><span v-html="$t('ads.rules_tips')"></span></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Start Guide -->
            <div class="row mt-4 mb-5">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-4">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4">
                            <h4 class="card-title text-primary fw-bold mb-0">
                                <i class="fas fa-rocket me-2"></i>{{ $t("ads.quick_start_title") }}
                            </h4>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="row g-4">
                                <div class="col-lg-4">
                                    <div class="p-3 border rounded-3 h-100 bg-light-subtle">
                                        <h6 class="fw-bold text-dark"><i class="fas fa-file-excel me-2 text-primary"></i>{{ $t("ads.quick_start_1_title") }}</h6>
                                        <p class="small text-secondary mb-0"><span v-html="$t('ads.quick_start_1_desc')"></span></p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="p-3 border rounded-3 h-100 bg-light-subtle">
                                        <h6 class="fw-bold text-dark"><i class="fas fa-table me-2 text-success"></i>{{ $t("ads.quick_start_2_title") }}</h6>
                                        <p class="small text-secondary mb-0"><span v-html="$t('ads.quick_start_2_desc')"></span></p>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="p-3 border rounded-3 h-100 bg-light-subtle" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.05) 0%, rgba(99, 102, 241, 0.05) 100%);">
                                        <h6 class="fw-bold text-dark"><i class="fas fa-magic me-2 text-warning"></i>{{ $t("ads.quick_start_3_title") }}</h6>
                                        <p class="small text-secondary mb-0"><span v-html="$t('ads.quick_start_3_desc')"></span></p>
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

<script>
import { Inertia } from "@inertiajs/inertia";

export default {
    data() {
        return {
            isLoading: false,
            form: {
                title: "",
                business_context: "",
                source_type: "file",
                data_file: null,
                google_sheet_url: "",
                is_active: true,
            },
        };
    },
    computed: {

    },
    methods: {
        handleFileUpload(event) {
            this.form.data_file = event.target.files[0];
        },
        onSubmit() {
            const formData = new FormData();
            formData.append("title", this.form.title);
            formData.append("source_type", this.form.source_type);
            if (this.form.business_context) formData.append("business_context", this.form.business_context);
            if (this.form.google_sheet_url) formData.append("google_sheet_url", this.form.google_sheet_url);
            formData.append("is_active", this.form.is_active ? 1 : 0);

            if (this.form.data_file) {
                formData.append("data_file", this.form.data_file);
            }

            this.$inertia.post("/ai-data-source", formData, {
                onSuccess: () => {
                    Swal.fire({
                        title: "Berhasil!",
                        text: this.$t("ads.success_add"),
                        icon: "success",
                        confirmButtonText: "OK",
                    });
                },
                onError: (errors) => {
                    console.error("Error submitting form:", errors);

                    let errorMessage = this.$t("ads.failed_add");
                    if (Object.keys(errors).length > 0) {
                        errorMessage = Object.values(errors).flat().join("\n");
                    }

                    Swal.fire({
                        title: "Gagal!",
                        text: errorMessage,
                        icon: "error",
                        confirmButtonText: "OK",
                    });
                },
            });
        },
        backPage() {
            this.$inertia.visit("/ai-data-source");
        },
    },
    mounted() {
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
