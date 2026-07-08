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
                    <h5>{{ $t("ads.edit_data_source") }}</h5>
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
                                        {{ $t("ads.btn_save_changes") }}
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
                                            <input class="form-check-input" type="radio" v-model="form.source_type" value="file" id="type_file" :disabled="dataSource.source_type === 'inventory'">
                                            <label class="form-check-label" for="type_file">{{ $t("ads.type_file") }}</label>
                                        </div>
                                        <div class="form-check me-4">
                                            <input class="form-check-input" type="radio" v-model="form.source_type" value="google_sheet" id="type_gsheet" :disabled="dataSource.source_type === 'inventory'">
                                            <label class="form-check-label" for="type_gsheet">{{ $t("ads.type_gsheet") }}</label>
                                        </div>
                                        <div v-if="dataSource.source_type === 'inventory'" class="form-check">
                                            <input class="form-check-input" type="radio" v-model="form.source_type" value="inventory" id="type_inventory" disabled>
                                            <label class="form-check-label text-primary fw-bold" for="type_inventory">
                                                <i class="fa fa-box me-1"></i> {{ $t("ads.type_inventory") }}
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- File Upload Section -->
                                <div v-if="form.source_type === 'file'">
                                    <div class="form-group mt-3">
                                        <label>{{ $t("ads.current_file") }}</label>
                                        <div v-if="dataSource.file_path" class="alert alert-info">
                                            <i class="fa fa-file-excel"></i> {{ $t("ads.file_uploaded") }}
                                        </div>
                                        <div v-else class="alert alert-secondary">
                                            {{ $t("ads.no_file") }}
                                        </div>
                                    </div>

                                    <div class="form-group mt-3">
                                        <label for="data_file"
                                            >Upload File Data Baru (Opsional)</label
                                        >
                                        <input
                                            @change="handleFileUpload"
                                            type="file"
                                            class="form-control"
                                            id="data_file"
                                            accept=".xlsx,.xls,.csv"
                                        />
                                        <small class="form-text text-muted"
                                            >Upload file baru jika ingin mengganti data. Max 10MB</small
                                        >
                                    </div>
                                </div>

                                <!-- Google Sheets Section -->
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
                                        <h5 class="text-primary fw-bold">{{ $t("ads.inventory_managed") }}</h5>
                                        <p class="text-muted small mb-0">
                                            {{ $t("ads.inventory_managed_desc") }}
                                        </p>
                                        <div class="mt-3">
                                            <a href="/inventory/products" class="btn btn-primary rounded-pill px-4">
                                                <i class="fa fa-arrow-right me-1"></i> {{ $t("ads.go_to_inventory") }}
                                            </a>
                                        </div>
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

                    <!-- Template Format Card -->
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5 class="card-title"><i class="fa fa-file-excel me-2"></i> {{ $t("ads.template_format_title") }}</h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted"><span v-html="$t('ads.template_format_desc')"></span></p>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="table-responsive p-3 border rounded bg-white shadow-sm">
                                        <div class="mb-3 text-primary fw-bold"><i class="fa fa-shopping-cart me-1"></i> {{ $t("ads.example_1_title") }}</div>
                                        <table class="table table-sm table-bordered mb-0" style="font-size: 11.5px;">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>{{ $t("ads.col_product") }}</th>
                                                    <th>{{ $t("ads.col_stock") }}</th>
                                                    <th>{{ $t("ads.col_price") }}</th>
                                                    <th>{{ $t("ads.col_desc") }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold">{{ $t("ads.ex_shoe") }}</td>
                                                    <td>5</td>
                                                    <td>750.000</td>
                                                    <td>{{ $t("ads.ex_shoe_desc") }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">{{ $t("ads.ex_shirt") }}</td>
                                                    <td>12</td>
                                                    <td>125.000</td>
                                                    <td>{{ $t("ads.ex_shirt_desc") }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <small class="text-muted mt-2 d-block">{{ $t("ads.example_1_note") }}</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="table-responsive p-3 border rounded bg-white shadow-sm">
                                        <div class="mb-3 text-primary fw-bold"><i class="fa fa-question-circle me-1"></i> {{ $t("ads.example_2_title") }}</div>
                                        <table class="table table-sm table-bordered mb-0" style="font-size: 11.5px;">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th>{{ $t("ads.col_topic") }}</th>
                                                    <th>{{ $t("ads.col_answer") }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="fw-bold">{{ $t("ads.ex_location") }}</td>
                                                    <td>{{ $t("ads.ex_location_desc") }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="fw-bold">{{ $t("ads.ex_hours") }}</td>
                                                    <td>{{ $t("ads.ex_hours_desc") }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                        <small class="text-muted mt-2 d-block">{{ $t("ads.example_2_note") }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cost Estimation Info Card -->
                    <div class="card mt-4 shadow-sm">
                        <div class="card-header bg-light">
                            <h5 class="card-title text-dark"><i class="fa fa-calculator me-2"></i> {{ $t("ads.cost_info_title") }}</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <h6 class="fw-bold text-primary">{{ $t("ads.cost_comp_title") }}</h6>
                                <p class="text-muted small mb-2">{{ $t("ads.cost_comp_desc") }}</p>
                                <ul class="text-muted small">
                                    <li><span v-html="$t('ads.cost_user_input')"></span></li>
                                    <li><span v-html="$t('ads.cost_rag')"></span></li>
                                    <li><span v-html="$t('ads.cost_output')"></span></li>
                                </ul>
                            </div>

                            <hr>

                            <div class="mb-4">
                                <h6 class="fw-bold text-primary mb-3">2. Perbandingan Estimasi Biaya & Model AI</h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped text-center align-middle" style="font-size: 13px;">
                                        <thead class="bg-primary text-white">
                                            <tr>
                                                <th style="width: 25%;">Kategori Engine</th>
                                                <th style="width: 20%;">Harga Input<br><small>(per 1jt token)</small></th>
                                                <th style="width: 20%;">Harga Output<br><small>(per 1jt token)</small></th>
                                                <th style="width: 20%;">Est. per Chat<br><small>(~650 token)</small></th>
                                                <th style="width: 15%;">Sebulan<br><small>(100 chat/hari)</small></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-start">
                                                    <div class="fw-bold text-primary">AI Engine Standard</div>
                                                    <span class="badge bg-success">Default System</span>
                                                    <div class="small text-muted fst-italic mt-1">Sangat Pintar, Cepat, & Termurah</div>
                                                </td>
                                                <td>$0.150</td>
                                                <td>$0.600</td>
                                                <td class="fw-bold text-success">Rp 2,2</td>
                                                <td class="fw-bold text-success">± Rp 6.600</td>
                                            </tr>
                                            <tr>
                                                <td class="text-start">
                                                    <div class="fw-bold">AI Engine Legacy</div>
                                                    <div class="small text-muted fst-italic mt-1">Cukup Cepat, Terjangkau</div>
                                                </td>
                                                <td>$0.50</td>
                                                <td>$1.50</td>
                                                <td class="fw-bold">Rp 6</td>
                                                <td class="fw-bold">± Rp 18.000</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="alert alert-info border-0 shadow-sm mt-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fa fa-info-circle me-3 fs-3"></i>
                                        <div>
                                            <strong>Catatan:</strong> Sistem secara otomatis menggunakan <strong>Engine terbaik</strong> sebagai standar untuk efisiensi biaya terbaik.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="bg-warning-light p-3 border-start border-warning border-3 rounded">
                                <h6 class="fw-bold mb-1">💡 Kesimpulan & Rekomendasi</h6>
                                <p class="text-muted small mb-0">
                                    Sangat disarankan menggunakan <strong>Standard AI Engine</strong>.
                                    Biaya operasionalnya sangat terjangkau dibandingkan merekrut Admin 24 jam atau biaya server konvensional.
                                    AI Data Source memberikan efisiensi maksimal untuk bisnis Anda.
                                </p>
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
                                <div class="col-lg-6">
                                    <div class="p-3 border rounded-3 h-100 bg-light-subtle">
                                        <h6 class="fw-bold text-dark"><i class="fas fa-brain me-2 text-primary"></i>{{ $t("ads.quick_start_1_title") }}</h6>
                                        <p class="small text-secondary mb-0"><span v-html="$t('ads.quick_start_1_desc')"></span></p>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="p-3 border rounded-3 h-100 bg-light-subtle">
                                        <h6 class="fw-bold text-dark"><i class="fas fa-sync me-2 text-success"></i>{{ $t("ads.quick_start_2_title") }}</h6>
                                        <p class="small text-secondary mb-0"><span v-html="$t('ads.quick_start_2_desc')"></span></p>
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
    props: {
        dataSource: Object,
    },
    data() {
        return {
            isLoading: false,
            form: {
                title: this.dataSource.title,
                business_context: this.dataSource.business_context,
                source_type: this.dataSource.source_type || (this.dataSource.google_sheet_url ? "google_sheet" : "file"),
                data_file: null,
                google_sheet_url: this.dataSource.google_sheet_url || "",
                is_active: this.dataSource.is_active,
            },
        };
    },

    methods: {
        handleFileUpload(event) {
            this.form.data_file = event.target.files[0];
        },
        onSubmit() {
            const formData = new FormData();
            formData.append("title", this.form.title);
            if (this.form.business_context !== null) formData.append("business_context", this.form.business_context);
            if (this.form.google_sheet_url) formData.append("google_sheet_url", this.form.google_sheet_url);
            formData.append("is_active", this.form.is_active ? 1 : 0);
            formData.append("_method", "PUT");

            if (this.form.data_file) {
                formData.append("data_file", this.form.data_file);
            }

            this.$inertia.post(`/ai-data-source/${this.dataSource.id}`, formData, {
                onSuccess: () => {
                    Swal.fire({
                        title: "Berhasil!",
                        text: this.$t("ads.success_edit"),
                        icon: "success",
                        confirmButtonText: "OK",
                    });
                },
                onError: (errors) => {
                    console.error("Error submitting form:", errors);

                    let errorMessage = this.$t("ads.failed_edit");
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
