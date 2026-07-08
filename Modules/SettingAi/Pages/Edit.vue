<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <!-- Placeholder Lazy Loading -->
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="content-page-header">
                    <h5 v-if="$page.props.auth.role_id === 1">
                        Edit Setting AiWhat
                    </h5>
                    <h5 v-else>Setting AiWhat</h5>
                    <!-- Ubah judul menjadi Edit -->
                </div>
            </div>

            <div class="row">
                <!-- Kolom kiri (user_id, device_id) -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <!-- Form Edit Setting AI -->
                            <form @submit.prevent="onSubmit">
                                <!-- Judul Prompt & Action Buttons in one row -->
                                <div class="row align-items-end mb-4">
                                    <div class="col-lg-8 col-md-7">
                                        <div class="form-group mb-0">
                                            <label for="title" class="fw-bold mb-2">{{ $t("setting_ai.prompt_title_label") }}</label>
                                            <input v-model="form.title" type="text" class="form-control" id="title" :placeholder="$t('setting_ai.prompt_title_placeholder')" required />
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-5">
                                        <div class="d-flex justify-content-end gap-2">
                                            <button type="button" class="btn btn-secondary px-4" @click="backPage()"
                                                v-if="$page.props.auth.role_id === 1">
                                                {{ $t("setting_ai.btn_back") }}
                                            </button>
                                            <button type="submit" class="btn btn-primary px-4">
                                                {{ $t("setting_ai.btn_save") }}
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- [NEW] AI Reference / Helper Section -->
                                <div class="card bg-light border-dashed mb-4 mt-2">
                                    <div class="card-body p-3">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <label class="fw-bold text-primary mb-0">
                                                <i class="fas fa-lightbulb me-2"></i>{{ $t("setting_ai.ref_title") }}
                                            </label>
                                            <span class="badge bg-soft-info text-info">AiWhat Engine</span>
                                        </div>
                                        <p class="text-muted small mb-3">
                                            Ketik informasi produk/toko Anda di sini (acak tidak apa-apa), lalu klik <b>"{{ $t("setting_ai.btn_optimize") }}"</b> untuk membuat draft instruksi otomatis.
                                        </p>
                                        <textarea 
                                            v-model="reference_text" 
                                            rows="4" 
                                            class="form-control mb-3 border-0 shadow-sm" 
                                            :placeholder="$t('setting_ai.ref_placeholder')"
                                        ></textarea>
                                        <div class="d-flex justify-content-end">
                                            <button 
                                                type="button" 
                                                class="btn btn-outline-primary btn-sm rounded-pill px-3"
                                                @click="optimizePrompt"
                                                :disabled="isOptimizing || !reference_text"
                                            >
                                                <span v-if="isOptimizing" class="spinner-border spinner-border-sm me-2"></span>
                                                <i v-else class="fas fa-magic me-2"></i>
                                                {{ isOptimizing ? $t("setting_ai.btn_optimizing") : $t("setting_ai.btn_optimize") }}
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mt-3">
                                    <label for="prompt_ai" class="fw-bold">{{ $t("setting_ai.prompt_label") }}</label>
                                    <textarea v-model="form.prompt_ai" rows="20" class="form-control" id="prompt_ai"
                                        required></textarea>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panduan Pengeditan Detil -->
            <div class="row mt-4 mb-5">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-4 overflow-hidden">
                        <div class="card-header bg-primary py-3 px-4">
                            <h5 class="card-title text-white mb-0">
                                <i class="fas fa-info-circle me-2"></i>{{ $t("setting_ai.guide_full_title") }}
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <!-- Step 1: Referensi -->
                                <div class="col-lg-3 col-sm-6">
                                    <div class="h-100 p-3 border rounded-4 bg-light shadow-sm transition-hover">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-weight: bold;">1</div>
                                            <h6 class="fw-bold mb-0">{{ $t("setting_ai.step_1_title") }}</h6>
                                        </div>
                                        <p class="small text-muted mb-0">
                                            Ketik informasi produk, jasa, atau aturan toko Anda apa adanya di kotak <strong>"Referensi"</strong>. Tidak perlu rapi, cukup masukkan inti informasinya saja.
                                        </p>
                                    </div>
                                </div>

                                <!-- Step 2: Optimasi -->
                                <div class="col-lg-3 col-sm-6">
                                    <div class="h-100 p-3 border rounded-4 bg-light shadow-sm transition-hover">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-weight: bold;">2</div>
                                            <h6 class="fw-bold mb-0">{{ $t("setting_ai.step_2_title") }}</h6>
                                        </div>
                                        <p class="small text-muted mb-0">
                                            Klik tombol <strong>"{{ $t("setting_ai.btn_optimize") }}"</strong>. AiWhat Engine akan merangkum teks Anda menjadi instruksi yang <strong>Hemat Saldo</strong> namun tetap cerdas dan ramah.
                                        </p>
                                    </div>
                                </div>

                                <!-- Step 3: Review & Simpan -->
                                <div class="col-lg-3 col-sm-6">
                                    <div class="h-100 p-3 border rounded-4 bg-light shadow-sm transition-hover">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-weight: bold;">3</div>
                                            <h6 class="fw-bold mb-0">{{ $t("setting_ai.step_3_title") }}</h6>
                                        </div>
                                        <p class="small text-muted mb-0">
                                            Hasil racikan sistem akan muncul di kotak <strong>"Instruksi Bot"</strong>. Anda masih bisa mengedit manual jika ada yang kurang. Akhiri dengan klik <strong>"{{ $t("setting_ai.btn_save") }}"</strong>.
                                        </p>
                                    </div>
                                </div>

                                <!-- Step 4: Menunggu Sesi -->
                                <div class="col-lg-3 col-sm-6">
                                    <div class="h-100 p-3 border rounded-4 bg-light shadow-sm transition-hover border-danger">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-weight: bold;">4</div>
                                            <h6 class="fw-bold mb-0">Sinkronisasi</h6>
                                        </div>
                                        <p class="small text-muted mb-0">
                                            Tunggu <strong>1-3 menit</strong>. Sistem butuh waktu untuk mempelajari instruksi baru. Setelah itu, bot siap menjawab pesan pelanggan dengan data terbaru Anda.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Tips Row -->
                            <div class="mt-4 pt-3 border-top">
                                <h6 class="fw-bold mb-3 text-dark"><i class="fas fa-lightbulb text-warning me-2"></i>{{ $t("setting_ai.tips_title") }}</h6>
                                <div class="row small text-secondary">
                                    <div class="col-md-6">
                                        <ul class="mb-0">
                                            <li>{{ $t("setting_ai.tips_1") }}</li>
                                            <li>{{ $t("setting_ai.tips_2") }}</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="mb-0">
                                            <li>Fitur <strong>"{{ $t("setting_ai.btn_optimize") }}"</strong> sangat disarankan karena menghasilkan teks yang padat (irit token).</li>
                                            <li>{{ $t("setting_ai.tips_4") }}</li>
                                        </ul>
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
import axios from "axios";

export default {
    props: {
        setting: Object, // Mendapatkan data setting yang ingin diedit dari props
    },
    data() {
        return {
            isLoading: false,
            // Data form untuk menampung input pengguna
            form: {
                title: this.setting ? this.setting.title : "",
                // user_id: this.setting ? this.setting.user_id : "",
                prompt_ai: this.setting ? this.setting.prompt_ai : "",
            },
            reference_text: "",
            isOptimizing: false,
        };
    },
    methods: {
        // Menangani submit form menggunakan Inertia.js untuk edit
        onSubmit() {
            // Kirim data ke backend menggunakan Inertia
            this.$inertia.put(`/setting-ai/${this.setting.id}`, this.form, {
                onSuccess: () => {
                    // Jika berhasil, beri tahu user dan reset form
                    Swal.fire({
                        title: "Berhasil!",
                        text: this.$t("setting_ai.success_edit"),
                        icon: "success",
                        confirmButtonText: "OK",
                    });
                },
                onError: (errors) => {
                    console.error("Error submitting form:", errors);
                    
                    let errorMessage = this.$t("setting_ai.failed_edit");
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
            this.$inertia.visit("/setting-ai");
        },
        async optimizePrompt() {
            if (!this.reference_text) return;

            this.isOptimizing = true;
            try {
                const response = await axios.post(route('settingai.optimize'), {
                    raw_text: this.reference_text
                });

                if (response.data.optimized_prompt) {
                    this.form.prompt_ai = response.data.optimized_prompt;
                    
                    Swal.fire({
                        title: "Berhasil!",
                        text: this.$t("setting_ai.opt_success_desc"),
                        icon: "success",
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            } catch (error) {
                console.error("Optimization Error:", error);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Merapikan',
                    text: error.response?.data?.error || this.$t('setting_ai.opt_failed_desc')
                });
            } finally {
                this.isOptimizing = false;
            }
        }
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
<style scoped>
.spinner {
    border: 8px solid #eaeaea;
    border-top: 8px solid #0564a3;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.bg-light-guide {
    background-color: #f8f9ff !important;
}

.icon-box {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

.bg-primary-gradient {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.edu-item {
    background: white;
    padding: 20px;
    border-radius: 15px;
    height: 100%;
    transition: transform 0.2s ease;
    box-shadow: 0 4px 6px rgba(0,0,0,0.02);
}

.edu-item:hover {
    transform: translateY(-5px);
}

.text-primary {
    color: #4e73df !important;
}

.italic {
    font-style: italic;
}
</style>
