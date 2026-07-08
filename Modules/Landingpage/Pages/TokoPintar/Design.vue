<template>
    <Head title="Desain Toko" />
    <div class="main-wrapper">
        <Header />
        <Sidebar />
        <div class="page-wrapper" style="background-color: #f0f2f5; min-height: 100vh; padding-bottom: 2rem;">
            <div class="content container-fluid">
                
                <!-- Header -->
                <div class="page-header mb-3 mb-md-4">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="page-title fw-bold text-dark">
                                <i class="fas fa-paint-brush text-secondary me-2"></i> Desain Toko
                            </h3>
                            <p class="text-muted mb-0">{{ $t('tokoPintar.design.subtitle') }}</p>
                        </div>
                    </div>
                </div>

                <TokoPintarTabs />

                <div v-if="storeLp" class="mb-3 mb-md-4">
                    <div class="row g-3 g-md-4">
                        <!-- Opsi 1: Desain Cepat -->
                        <div class="col-md-4">
                            <Link :href="'/toko-pintar/theme/' + storeLp.id"
                                class="card h-100 border text-decoration-none hover-action shadow-sm border-primary">
                                <div class="card-body p-3 p-md-4 text-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2 mb-md-3"
                                        style="width: 48px; height: 48px;">
                                        <i class="fas fa-layer-group text-primary" style="font-size: 20px;"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1 fs-6 fs-md-5">{{ $t('tokoPintar.dashboard.fast_design') }}</h6>
                                    <span class="badge bg-success text-white mb-2 mb-md-3 px-3 py-2 rounded-pill" style="font-size: 0.7rem;">{{ $t('tokoPintar.dashboard.recommended') }}</span>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;">{{ $t('tokoPintar.dashboard.fast_design_desc') }}</p>
                                </div>
                            </Link>
                        </div>

                        <!-- Opsi 2: AI Designer -->
                        <div class="col-md-4">
                            <button type="button" class="card h-100 border-0 text-decoration-none hover-action w-100"
                                data-bs-toggle="modal" data-bs-target="#aiDesignerModal"
                                style="background: linear-gradient(135deg, #7c3aed 0%, #db2777 100%); color: white; box-shadow: 0 4px 15px rgba(219, 39, 119, 0.2);">
                                <div class="card-body p-3 p-md-4 text-center">
                                    <div class="bg-white bg-opacity-25 rounded-circle d-inline-flex align-items-center justify-content-center mb-2 mb-md-3"
                                        style="width: 48px; height: 48px;">
                                        <i class="fas fa-magic text-white" style="font-size: 20px;"></i>
                                    </div>
                                    <h6 class="fw-bold text-white mb-1 fs-6 fs-md-5">{{ $t('tokoPintar.dashboard.ai_designer_btn') }}</h6>
                                    <span class="badge bg-white bg-opacity-25 text-white mb-2 mb-md-3" style="font-size: 0.7rem;">{{ $t('tokoPintar.design.auto_ai_badge') }}</span>
                                    <p class="text-white opacity-75 mb-0" style="font-size: 0.8rem;">{{ $t('tokoPintar.design.auto_ai_desc') }}</p>
                                </div>
                            </button>
                        </div>

                        <!-- Opsi 3: Builder Kustom (Desktop) -->
                        <div class="col-md-4 d-none d-md-block">
                            <Link :href="'/landingpage-pro/' + storeLp.id + '/edit?source=tokopintar'"
                                class="card h-100 border text-decoration-none hover-action shadow-sm">
                                <div class="card-body p-3 p-md-4 text-center">
                                    <div class="bg-secondary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2 mb-md-3"
                                        style="width: 48px; height: 48px;">
                                        <i class="fas fa-tools text-secondary" style="font-size: 20px;"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1 fs-6 fs-md-5">{{ $t('tokoPintar.dashboard.custom_design') }}</h6>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary mb-2 mb-md-3" style="font-size: 0.7rem;">{{ $t('tokoPintar.dashboard.advanced') }}</span>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;">{{ $t('tokoPintar.dashboard.custom_design_desc') }}</p>
                                </div>
                            </Link>
                        </div>

                        <!-- Opsi 3: Builder Kustom (Mobile Disabled) -->
                        <div class="col-12 d-block d-md-none">
                            <div class="card h-100 border bg-light shadow-none" style="opacity: 0.8; cursor: not-allowed;">
                                <div class="card-body p-3 text-center">
                                    <div class="bg-secondary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2"
                                        style="width: 48px; height: 48px;">
                                        <i class="fas fa-desktop text-secondary" style="font-size: 20px;"></i>
                                    </div>
                                    <h6 class="fw-bold text-muted mb-1 fs-6">{{ $t('tokoPintar.dashboard.custom_design') }}</h6>
                                    <span class="badge bg-danger bg-opacity-10 text-danger mb-2" style="font-size: 0.7rem;"><i class="fas fa-exclamation-circle me-1"></i> Khusus Desktop / Laptop</span>
                                    <p class="text-muted mb-0" style="font-size: 0.8rem;">Fitur ini butuh layar lebar dan akurasi tinggi (mouse) untuk drag & drop. Silakan buka lewat PC/Laptop ya!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Panduan Edukasi -->
                <div class="accordion shadow-sm mt-3 mt-md-4 mb-5" id="accordionGuide">
                    <div class="accordion-item border-0 rounded-3 overflow-hidden bg-dark text-white">
                        <h2 class="accordion-header" id="headingGuide">
                            <button class="accordion-button collapsed bg-dark text-white fw-bold shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGuide" aria-expanded="false" aria-controls="collapseGuide" style="box-shadow: none !important;">
                                <i class="fas fa-book-open me-2 text-warning"></i> {{ $t('tokoPintar.design.guide_title') }}
                            </button>
                        </h2>
                        <div id="collapseGuide" class="accordion-collapse collapse" aria-labelledby="headingGuide" data-bs-parent="#accordionGuide">
                            <div class="accordion-body bg-dark text-light p-3 p-md-4" style="font-size: 0.9rem; line-height: 1.6; text-align: justify;">
                                <p v-html="$t('tokoPintar.design.guide_p1')"></p>
                                <p v-html="$t('tokoPintar.design.guide_p2')"></p>
                                <p v-html="$t('tokoPintar.design.guide_p3')"></p>

                                <hr class="border-secondary my-4">

                                <h6 class="fw-bold text-white mb-2" v-html="$t('tokoPintar.design.guide_box1_title')"></h6>
                                <p class="text-warning small fw-bold mb-2" v-html="$t('tokoPintar.design.guide_box1_subtitle')"></p>
                                <p v-html="$t('tokoPintar.design.guide_box1_desc')"></p>
                                <ul class="text-light opacity-75 mb-3 mb-md-4">
                                    <li v-html="$t('tokoPintar.design.guide_box1_list1')"></li>
                                    <li v-html="$t('tokoPintar.design.guide_box1_list2')"></li>
                                    <li v-html="$t('tokoPintar.design.guide_box1_list3')"></li>
                                </ul>
                                <p v-html="$t('tokoPintar.design.guide_box1_footer')"></p>

                                <hr class="border-secondary my-4">

                                <h6 class="fw-bold text-white mb-2" v-html="$t('tokoPintar.design.guide_box2_title')"></h6>
                                <p class="text-warning small fw-bold mb-2" v-html="$t('tokoPintar.design.guide_box2_subtitle')"></p>
                                <p v-html="$t('tokoPintar.design.guide_box2_desc')"></p>
                                <ul class="text-light opacity-75 mb-3 mb-md-4">
                                    <li v-html="$t('tokoPintar.design.guide_box2_list1')"></li>
                                    <li v-html="$t('tokoPintar.design.guide_box2_list2')"></li>
                                </ul>

                                <hr class="border-secondary my-4">

                                <h6 class="fw-bold text-white mb-2" v-html="$t('tokoPintar.design.guide_box3_title')"></h6>
                                <p class="text-warning small fw-bold mb-2" v-html="$t('tokoPintar.design.guide_box3_subtitle')"></p>
                                <p v-html="$t('tokoPintar.design.guide_box3_desc')"></p>
                                <ul class="text-light opacity-75 mb-3 mb-md-4">
                                    <li v-html="$t('tokoPintar.design.guide_box3_list1')"></li>
                                    <li v-html="$t('tokoPintar.design.guide_box3_list2')"></li>
                                    <li v-html="$t('tokoPintar.design.guide_box3_list3')"></li>
                                    <li v-html="$t('tokoPintar.design.guide_box3_list4')"></li>
                                </ul>
                                <p v-html="$t('tokoPintar.design.guide_box3_footer')"></p>

                                <div class="bg-secondary bg-opacity-25 p-3 rounded-3 mt-3 mt-md-4 border border-secondary">
                                    <h6 class="fw-bold text-white mb-2"><i class="fas fa-info-circle me-2 text-info"></i>{{ $t('tokoPintar.design.guide_summary_title') }}</h6>
                                    <ul class="mb-0 text-light opacity-75 list-unstyled">
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i> <span v-html="$t('tokoPintar.design.guide_summary_1')"></span></li>
                                        <li class="mb-1"><i class="fas fa-check text-success me-2"></i> <span v-html="$t('tokoPintar.design.guide_summary_2')"></span></li>
                                        <li ><i class="fas fa-check text-success me-2"></i> <span v-html="$t('tokoPintar.design.guide_summary_3')"></span></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal AI Designer -->
            <div class="modal fade" id="aiDesignerModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow-lg rounded-4 position-relative modal-wrapper-transition" :class="{'modal-wrapper-shifted': showAiInfo}" style="overflow: visible; z-index: 10;">
                        
                        <!-- SIDE INFO PANEL -->
                        <div class="toko-info-panel" :class="{'show-info': showAiInfo}">
                            <div class="p-3 p-md-4 h-100 bg-white border overflow-auto custom-scrollbar" style="border-radius: 16px 0 0 16px; border-right: none;">
                                <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                    <h6 class="fw-bold mb-0" style="color: #db2777;"><i class="fas fa-magic me-2"></i>{{ $t('tokoPintar.design.ai_modal_guide_title') }}</h6>
                                    <button type="button" @click="showAiInfo = false" class="btn-close" style="font-size: 10px;"></button>
                                </div>
                                
                                <p class="small text-dark fw-bold mb-2">{{ $t('tokoPintar.design.ai_modal_how_it_works') }}</p>
                                <p class="text-muted mb-3" style="font-size: 11.5px;">
                                    {{ $t('tokoPintar.design.ai_modal_how_desc') }}
                                </p>

                                <p class="small text-dark fw-bold mb-2">{{ $t('tokoPintar.design.ai_modal_tips_title') }}</p>
                                <ul class="text-muted ps-3 mb-3" style="font-size: 11px;">
                                    <li class="mb-2" v-html="$t('tokoPintar.design.ai_modal_tips_1')"></li>
                                    <li class="mb-2" v-html="$t('tokoPintar.design.ai_modal_tips_2')"></li>
                                    <li class="mb-1" v-html="$t('tokoPintar.design.ai_modal_tips_3')"></li>
                                </ul>

                                <p class="small text-dark fw-bold mb-1">{{ $t('tokoPintar.design.ai_modal_example_title') }}</p>
                                <div class="p-2 rounded bg-light border text-muted" style="font-size: 11px; font-style: italic;">
                                    {{ $t('tokoPintar.design.ai_modal_example') }}
                                </div>
                            </div>
                        </div>

                        <!-- MAIN MODAL CONTENT -->
                        <div class="modal-header border-0 pb-0 px-3 px-md-4 pt-3 pt-md-4 d-flex justify-content-between align-items-start" style="background: linear-gradient(135deg, #7c3aed 0%, #db2777 100%); border-radius: 16px 16px 0 0;">
                            <h5 class="fw-bold mb-0 text-white pb-4"><i class="fas fa-magic me-2"></i> AI Designer</h5>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" @click="showAiInfo = !showAiInfo" class="btn btn-sm text-white border-0 shadow-none hover-action d-flex align-items-center justify-content-center" style="background: rgba(255,255,255,0.2); border-radius: 50%; width: 28px; height: 28px; padding: 0;" title="Panduan">
                                    <i class="fas fa-question-circle"></i>
                                </button>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="closeAiModal"></button>
                            </div>
                        </div>
                        <div class="modal-body p-3 p-md-4 bg-light" style="border-radius: 0 0 16px 16px;">
                            <p class="text-muted small mb-3">{{ $t('tokoPintar.design.ai_modal_desc') }}</p>
                            <form @submit.prevent="generateAiDesign">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small text-dark">{{ $t('tokoPintar.design.ai_modal_label') }}</label>
                                    <textarea v-model="aiForm.prompt" class="form-control bg-white shadow-sm border-0 rounded-3 p-3" rows="3" :placeholder="$t('tokoPintar.design.ai_modal_placeholder')" required :disabled="aiForm.processing"></textarea>
                                </div>
                                <div v-if="aiForm.errors.prompt" class="alert alert-danger py-2 small mb-3 border-0">
                                    {{ aiForm.errors.prompt }}
                                </div>
                                <div v-if="aiForm.processing" class="text-center py-4">
                                    <div class="spinner-border text-primary mb-3" role="status"></div>
                                    <p class="small text-muted mb-0 fw-medium" v-html="$t('tokoPintar.design.ai_modal_loading')"></p>
                                </div>
                                <div v-else class="d-grid mt-3 mt-md-4">
                                    <button type="submit" class="btn text-white rounded-pill fw-bold shadow-sm py-2 hover-action" style="background: linear-gradient(135deg, #7c3aed 0%, #db2777 100%); border: none;">
                                        <i class="fas fa-wand-magic-sparkles me-2"></i> {{ $t('tokoPintar.design.ai_modal_submit') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import Header from '@/Layouts/header.vue';
import Sidebar from '@/Layouts/sidebar.vue';
import TokoPintarTabs from './Components/TokoPintarTabs.vue';

const showAiInfo = ref(true);

const props = defineProps({
    storeLp: Object
});

const aiForm = useForm({
    prompt: '',
});

const generateAiDesign = () => {
    aiForm.post(`/landingpage-pro/${props.storeLp.id}/ai-design`, {
        preserveScroll: true,
        onSuccess: () => {
            aiForm.reset();
            document.getElementById('closeAiModal').click();
            // Show toast or something if needed
        }
    });
};
</script>

<style scoped>
.modal-wrapper-transition {
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}
.modal-wrapper-shifted {
    transform: translateX(140px);
}
.toko-info-panel {
    position: absolute;
    top: 10px;
    bottom: 10px;
    left: 0;
    width: 280px;
    background: #ffffff;
    border-radius: 16px 0 0 16px;
    z-index: 1;
    box-shadow: -5px 0 15px rgba(0,0,0,0.05);
    border: 1px solid #e2e8f0;
    border-right: none;
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s;
    opacity: 0;
    transform: translateX(20px);
    pointer-events: none;
    overflow: hidden;
}
.toko-info-panel.show-info {
    opacity: 1;
    transform: translateX(-100%);
    pointer-events: auto;
}
@media (max-width: 991px) {
    .modal-wrapper-shifted {
        transform: translateX(0) !important;
    }
    .modal-content {
        display: flex;
        flex-direction: column;
    }
    .toko-info-panel {
        position: relative !important;
        order: 10;
        top: auto !important;
        bottom: auto !important;
        left: auto !important;
        border-radius: 0 0 16px 16px !important;
        border-right: none !important;
        border-top: 1px solid rgba(0,0,0,0.1) !important;
        width: 100% !important;
        transform: none !important;
        max-height: 0;
        margin-top: -10px;
        opacity: 0;
        transition: max-height 0.4s ease, opacity 0.3s ease, margin-top 0.4s ease;
    }
    .toko-info-panel.show-info {
        max-height: 2000px;
        margin-top: 0;
        opacity: 1;
    }
}
.card {
    box-shadow: 0 8px 24px rgba(149, 157, 165, 0.15) !important;
    transition: box-shadow 0.3s ease;
    cursor: pointer;
}
.hover-action:hover {
    transform: translateY(-5px);
}
</style>
