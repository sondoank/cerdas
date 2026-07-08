<template>

    <Head :title="$t('tokoPintar.dashboard.title')" />
    <div class="main-wrapper">
        <Header />
        <Sidebar />
        <div class="page-wrapper">
            <div class="content container-fluid">

                <!-- Header -->
                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="page-title fw-bold text-dark">
                                <i class="fas fa-store text-primary me-2"></i> {{ $t('tokoPintar.dashboard.heading') }}
                            </h3>
                            <p class="text-muted mb-0">{{ $t('tokoPintar.dashboard.subheading') }}</p>
                        </div>
                    </div>
                </div>

                <TokoPintarTabs v-if="storeLp" />


                <!-- STATE: BELUM PUNYA TOKO -->
                <div v-if="!storeLp" class="row justify-content-center mt-3 mt-md-4 mb-5">
                    <div class="col-md-8">
                        <div class="card border-0 text-center p-5 rounded-4"
                            style="background: #ffffff; border: 1px solid rgba(236, 72, 153, 0.2) !important; box-shadow: 0 15px 35px rgba(139, 92, 246, 0.15);">
                            <div class="mb-3 mb-md-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                    style="width: 100px; height: 100px; background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%); box-shadow: 0 10px 25px rgba(236, 72, 153, 0.4);">
                                    <i class="fas fa-shopping-bag text-white" style="font-size: 40px;"></i>
                                </div>
                            </div>
                            <h2 class="fw-bold mb-3" style="font-size: 2.2rem; background: linear-gradient(135deg, #7c3aed 0%, #db2777 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; color: transparent;">{{ $t('tokoPintar.dashboard.start_selling') }}</h2>
                            <p class="text-muted mb-5 fs-5">
                                <span v-html="$t('tokoPintar.dashboard.start_selling_desc')"></span>
                            </p>
                            <div>
                                <button @click="setupStore" data-bs-toggle="modal" data-bs-target="#storeSetupModal"
                                    class="btn btn-lg rounded-pill px-5 fw-bold text-white hover-action"
                                    style="background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%); border: none; box-shadow: 0 8px 20px rgba(139, 92, 246, 0.3);"
                                    :disabled="loadingSetup">
                                    <span v-if="loadingSetup" class="spinner-border spinner-border-sm me-2"></span>
                                    <i v-else class="fas fa-magic me-2"></i>
                                    {{ loadingSetup ? $t('tokoPintar.dashboard.building_store') : $t('tokoPintar.dashboard.create_store') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STATE: SUDAH PUNYA TOKO -->
                <div v-else>

                    <!-- Top Status Bar -->
                    <div class="card border-0 shadow-sm rounded-4 mb-2"
                        style="background: linear-gradient(135deg, #1e293b, #0f172a);">
                        <div class="card-body p-3 p-md-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <span class="badge bg-success mb-2"><i class="fas fa-circle me-1"
                                            style="font-size: 8px;"></i> {{ $t('tokoPintar.dashboard.active_store') }}</span>
                                    <h4 class="text-white fw-bold mb-1">{{ storeLp.title }}</h4>
                                    <div class="d-flex align-items-center text-white-50 mt-2 gap-2">
                                        <i class="fas fa-link"></i>
                                        <a :href="'/shop/' + storeLp.url" target="_blank"
                                            class="text-info text-decoration-none fw-medium text-truncate" style="max-width: 250px;">
                                            aiwhat.in/shop/{{ storeLp.url }}
                                        </a>
                                        <button @click="copyLink(storeLp.url)"
                                            class="btn btn-sm btn-outline-light rounded-pill px-3 py-1 flex-shrink-0"
                                            style="font-size: 12px;">
                                            <i class="fas fa-copy"></i> {{ $t('tokoPintar.dashboard.copy') }}
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center text-md-end mt-3 mt-md-0">
                                    <a :href="'/shop/' + storeLp.url" target="_blank"
                                        class="btn btn-light rounded-pill fw-bold shadow-sm px-3 px-md-4">
                                        <i class="fas fa-external-link-alt me-2 text-primary"></i> {{ $t('tokoPintar.dashboard.visit_store') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions & Stats -->

                    <!-- STATISTIK ({{ $t('tokoPintar.dashboard.performance_summary') }}) -->
                    <h5 class="fw-bold mb-3 text-muted">{{ $t('tokoPintar.dashboard.performance_summary') }}</h5>
                    <div class="row mb-3 g-2 g-md-3">
                        <div class="col-6 col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 h-100"
                                style="background: linear-gradient(to right, #ecfeff, #cffafe);">
                                <div class="card-body p-3 p-md-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="text-info small mb-1 fw-bold text-uppercase text-truncate"
                                                style="letter-spacing: 0.5px;">{{ $t('tokoPintar.dashboard.web_visits') }}</p>
                                            <h3 class="fw-black text-dark mb-0"
                                                style="font-size: clamp(1.5rem, 5vw, 2.2rem);">{{ viewCount }} <span
                                                    class="fs-6 text-muted fw-normal">{{ $t('tokoPintar.dashboard.times') }}</span></h3>
                                        </div>
                                        <div
                                            class="rounded-circle shadow-sm d-none d-sm-flex align-items-center justify-content-center"
                                            style="width: 50px; height: 50px; background: linear-gradient(135deg, #38bdf8, #0ea5e9);">
                                            <i class="fas fa-eye text-white fs-4"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 h-100"
                                style="background: linear-gradient(to right, #eff6ff, #dbeafe);">
                                <div class="card-body p-3 p-md-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="text-primary small mb-1 fw-bold text-uppercase text-truncate"
                                                style="letter-spacing: 0.5px;">{{ $t('tokoPintar.dashboard.active_products') }}</p>
                                            <h3 class="fw-black text-dark mb-0"
                                                style="font-size: clamp(1.5rem, 5vw, 2.2rem);">{{ totalProducts }} <span
                                                    class="fs-6 text-muted fw-normal">{{ $t('tokoPintar.dashboard.items') }}</span></h3>
                                        </div>
                                        <div
                                            class="rounded-circle shadow-sm d-none d-sm-flex align-items-center justify-content-center"
                                            style="width: 50px; height: 50px; background: linear-gradient(135deg, #818cf8, #6366f1);">
                                            <i class="fas fa-tags text-white fs-4"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 h-100"
                                style="background: linear-gradient(to right, #f0fdf4, #dcfce7);">
                                <div class="card-body p-3 p-md-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <p class="text-success small mb-1 fw-bold text-uppercase"
                                                style="letter-spacing: 0.5px;">{{ $t('tokoPintar.dashboard.total_wa_orders') }}</p>
                                            <h3 class="fw-black text-dark mb-0"
                                                style="font-size: clamp(1.5rem, 5vw, 2.2rem);">{{ leadsCount }} <span
                                                    class="fs-6 text-muted fw-normal">{{ $t('tokoPintar.dashboard.orders') }}</span></h3>
                                        </div>
                                        <div
                                            class="rounded-circle shadow-sm d-flex align-items-center justify-content-center"
                                            style="width: 50px; height: 50px; background: linear-gradient(135deg, #34d399, #10b981);">
                                            <i class="fab fa-whatsapp text-white fs-4"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- CHART & DATA TABLES ROW -->
                    <div class="row mb-3 mb-md-4 g-2 g-md-3">
                        <!-- CHART -->
                        <div class="col-lg-8">
                            <div class="card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-body p-2 p-md-4">
                                    <h5 class="fw-bold text-dark mb-2 mb-md-3 fs-6 fs-md-5"><i
                                            class="fas fa-chart-area text-primary me-2"></i>{{ $t('tokoPintar.dashboard.order_trends') }}</h5>
                                    <div style="min-height: 250px;">
                                        <apexchart type="area" height="250" :options="chartOptions"
                                            :series="chartSeries"></apexchart>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PRODUK TERBARU -->
                        <div class="col-lg-4">
                            <div class="card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-body p-3 p-md-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3 mb-md-4">
                                        <h5 class="fw-bold text-dark mb-0"><i
                                                class="fas fa-boxes-stacked text-warning me-2"></i>{{ $t('tokoPintar.dashboard.latest_products') }}</h5>
                                        <Link href="/toko-pintar/products"
                                            class="btn btn-sm btn-outline-primary rounded-pill px-3">{{ $t('tokoPintar.dashboard.see_all') }}</Link>
                                    </div>

                                    <div v-if="latestProducts && latestProducts.length > 0">
                                        <div v-for="product in latestProducts" :key="product.id"
                                            class="d-flex align-items-center mb-3 p-2 bg-light rounded-3 shadow-sm border border-white">
                                            <div class="rounded-3 overflow-hidden bg-white me-3 flex-shrink-0"
                                                style="width: 55px; height: 55px;">
                                                <img v-if="product.image" :src="resolveImageUrl(product.image)" class="w-100 h-100"
                                                    style="object-fit: cover;" :alt="product.name">
                                                <div v-else
                                                    class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                                    <i class="fas fa-image fs-4 opacity-50"></i>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1" style="min-width: 0;">
                                                <h6 class="fw-bold text-dark mb-1 text-truncate"
                                                    style="font-size: 14px;">{{ product.name }}</h6>
                                                <p class="text-primary fw-bold small mb-0">Rp {{
                                                    Number(product.price).toLocaleString('id-ID') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else class="text-center py-5">
                                        <i class="fas fa-box-open text-muted fs-1 mb-3 d-block opacity-25"></i>
                                        <p class="text-muted mb-0 small">{{ $t('tokoPintar.dashboard.empty_catalog') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PESANAN TERBARU FULL WIDTH -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card border-0 shadow-sm rounded-4 mb-3 mb-md-4">
                                <div class="card-body p-3 p-md-4">
                                    <div
                                        class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 mb-md-4 gap-3">
                                        <h5 class="fw-bold text-dark mb-0"><i
                                                class="fas fa-receipt text-success me-2"></i>{{ $t('tokoPintar.dashboard.latest_wa_orders') }}</h5>
                                        <Link href="/crm/contact"
                                            class="btn btn-sm btn-outline-primary rounded-pill px-3 px-md-4 fw-bold">{{ $t('tokoPintar.dashboard.see_all_orders') }}</Link>
                                    </div>

                                    <div v-if="recentOrders && recentOrders.length > 0"
                                        class="table-responsive border rounded-4">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="table-light text-muted small text-uppercase">
                                                <tr>
                                                    <th class="border-0 px-3 px-md-4 py-3">{{ $t('tokoPintar.dashboard.customer_name') }}</th>
                                                    <th class="border-0 py-3">{{ $t('tokoPintar.dashboard.whatsapp_no') }}</th>
                                                    <th class="border-0 py-3 text-end pe-4">{{ $t('tokoPintar.dashboard.order_time') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="order in recentOrders" :key="order.id">
                                                    <td class="fw-bold text-dark border-bottom-0 px-3 px-md-4 py-3">
                                                        <div class="d-flex align-items-center">
                                                            <div class="bg-secondary bg-opacity-10 text-secondary rounded-circle d-flex align-items-center justify-content-center me-3"
                                                                style="width: 35px; height: 35px;">
                                                                <i class="fas fa-user small"></i>
                                                            </div>
                                                            {{ order.name || $t('tokoPintar.dashboard.new_customer') }}
                                                        </div>
                                                    </td>
                                                    <td class="border-bottom-0 py-3">
                                                        <a :href="'https://wa.me/' + order.phone" target="_blank"
                                                            class="text-success text-decoration-none fw-medium d-inline-flex align-items-center bg-success bg-opacity-10 px-3 py-1 rounded-pill">
                                                            <i class="fab fa-whatsapp me-2 fs-6"></i>{{ order.phone }}
                                                        </a>
                                                    </td>
                                                    <td class="text-end text-muted small border-bottom-0 py-3 pe-4">
                                                        {{ new Date(order.created_at).toLocaleString('id-ID',
                                                            {
                                                                day: 'numeric', month: 'short', hour: '2-digit',
                                                                minute: '2-digit'
                                                            }) }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div v-else class="text-center py-5 bg-light rounded-4 border border-dashed">
                                        <i class="fas fa-inbox text-muted fs-1 mb-3 d-block opacity-25"></i>
                                        <h6 class="fw-bold text-dark">{{ $t('tokoPintar.dashboard.no_orders_yet') }}</h6>
                                        <p class="text-muted small mb-0">{{ $t('tokoPintar.dashboard.no_orders_desc') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Panduan Edukasi Dashboard -->
                    <div class="row mt-2 mb-3 mb-md-4">
                        <div class="col-12">
                            <div class="accordion shadow-sm" id="accordionGuideDashboard">
                                <div class="accordion-item border-0 rounded-4 overflow-hidden bg-dark text-white">
                                    <h2 class="accordion-header" id="headingGuideDashboard">
                                        <button class="accordion-button collapsed bg-dark text-white fw-bold shadow-none p-3 p-md-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGuideDashboard" aria-expanded="false" aria-controls="collapseGuideDashboard" style="box-shadow: none !important;">
                                            <i class="fas fa-book-open me-2 text-warning"></i> {{ $t('tokoPintar.dashboard.edu_guide_db') }}
                                        </button>
                                    </h2>
                                    <div id="collapseGuideDashboard" class="accordion-collapse collapse" aria-labelledby="headingGuideDashboard" data-bs-parent="#accordionGuideDashboard">
                                        <div class="accordion-body bg-dark text-light p-3 p-md-4 pt-0" style="font-size: 0.95rem; line-height: 1.6; text-align: justify;">
                                            <hr class="border-secondary my-4 opacity-25">

                                            <h6 class="fw-bold text-white mb-2"><i class="fas fa-id-card me-2 text-info"></i><span v-html="$t('tokoPintar.dashboard.guide_sec1_title')"></span></h6>
                                            <p v-html="$t('tokoPintar.dashboard.guide_sec1_p')"></p>
                                            <ul class="text-light opacity-75 mb-3 mb-md-4">
                                                <li v-html="$t('tokoPintar.dashboard.guide_sec1_l1')"></li>
                                                <li v-html="$t('tokoPintar.dashboard.guide_sec1_l2')"></li>
                                                <li v-html="$t('tokoPintar.dashboard.guide_sec1_l3')"></li>
                                            </ul>

                                            <hr class="border-secondary my-4 opacity-25">

                                            <h6 class="fw-bold text-white mb-2"><i class="fas fa-chart-pie me-2 text-primary"></i><span v-html="$t('tokoPintar.dashboard.guide_sec2_title')"></span></h6>
                                            <p v-html="$t('tokoPintar.dashboard.guide_sec2_p')"></p>
                                            <ul class="text-light opacity-75 mb-3 mb-md-4">
                                                <li v-html="$t('tokoPintar.dashboard.guide_sec2_l1')"></li>
                                                <li v-html="$t('tokoPintar.dashboard.guide_sec2_l2')"></li>
                                                <li v-html="$t('tokoPintar.dashboard.guide_sec2_l3')"></li>
                                            </ul>

                                            <hr class="border-secondary my-4 opacity-25">

                                            <h6 class="fw-bold text-white mb-2"><i class="fas fa-chart-line me-2 text-warning"></i><span v-html="$t('tokoPintar.dashboard.guide_sec3_title')"></span></h6>
                                            <p class="text-light opacity-75 mb-3 mb-md-4" v-html="$t('tokoPintar.dashboard.guide_sec3_p')"></p>

                                            <hr class="border-secondary my-4 opacity-25">

                                            <h6 class="fw-bold text-white mb-2"><i class="fas fa-box-open me-2 text-success"></i><span v-html="$t('tokoPintar.dashboard.guide_sec4_title')"></span></h6>
                                            <p class="text-light opacity-75 mb-3 mb-md-4" v-html="$t('tokoPintar.dashboard.guide_sec4_p')"></p>

                                            <hr class="border-secondary my-4 opacity-25">

                                            <div class="bg-secondary bg-opacity-25 p-3 p-md-4 rounded-4 border border-secondary border-opacity-25 mt-3 mt-md-4">
                                                <h6 class="fw-bold text-white mb-2"><i class="fab fa-whatsapp me-2 text-success fs-5"></i><span v-html="$t('tokoPintar.dashboard.guide_sec5_title')"></span></h6>
                                                <p class="text-light opacity-75 mb-2" v-html="$t('tokoPintar.dashboard.guide_sec5_p')"></p>
                                                <ul class="text-light opacity-75 mb-0">
                                                    <li v-html="$t('tokoPintar.dashboard.guide_sec5_l1')"></li>
                                                    <li v-html="$t('tokoPintar.dashboard.guide_sec5_l2')"></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- MODAL KUSTOM: PENGATURAN TOKO PINTAR -->
                <div class="modal fade" id="storeSetupModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                            <!-- Header dengan gradien premium -->
                            <div class="modal-header border-0 text-white p-3 p-md-4"
                                style="background: linear-gradient(135deg, #7c3aed 0%, #db2777 100%);">
                                <div>
                                    <h4 class="modal-title fw-bold text-white mb-1">
                                        <i class="fas fa-store me-2"></i> {{ isEditing ? $t('tokoPintar.dashboard.store_setup_title') : $t('tokoPintar.dashboard.start_building_title') }}
                                    </h4>
                                    <p class="text-white-50 mb-0 small" style="font-size: 13px;">
                                        {{ $t('tokoPintar.dashboard.store_setup_desc') }}
                                    </p>
                                </div>
                            </div>

                            <div class="modal-body p-3 p-md-4 bg-light">
                                <div
                                    class="rounded-3 p-3 mb-3 mb-md-4 border d-flex" style="background-color: rgba(219, 39, 119, 0.05); border-color: rgba(219, 39, 119, 0.2) !important;">
                                    <i class="fas fa-lightbulb fs-4 mt-1 me-3" style="color: #db2777;"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1" style="color: #db2777;">{{ $t('tokoPintar.dashboard.important') }}</h6>
                                        <p class="text-muted small mb-0" style="font-size: 13px;">
                                            <span v-html="$t('tokoPintar.dashboard.important_desc')"></span>
                                            <strong class="d-block mt-2" style="color: #db2777;"><i class="fas fa-info-circle me-1"></i> Jangan khawatir, Nama dan Tautan URL ini bisa Anda ubah kapan saja.</strong>
                                            <strong class="d-block mt-2" style="color: #7c3aed;"><i class="fas fa-magic me-1"></i> Sistem akan menyesuaikan tampilan (F&B / Retail) secara otomatis sesuai bidang usaha di profil Anda.</strong>
                                        </p>
                                    </div>
                                </div>

                                <div class="mb-3 mb-md-4">
                                    <label class="form-label fw-bold text-dark">{{ $t('tokoPintar.dashboard.store_name') }}</label>
                                    <input type="text" v-model="formStore.name" @input="generateUrlFromName"
                                        class="form-control form-control-lg rounded-3 shadow-sm border-0"
                                        :placeholder="$t('tokoPintar.dashboard.store_name_placeholder')">
                                    <small class="text-muted mt-2 d-block">{{ $t('tokoPintar.dashboard.store_name_hint') }}</small>
                                </div>

                                <div>
                                    <label class="form-label fw-bold text-dark">{{ $t('tokoPintar.dashboard.store_link') }}</label>
                                    <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden">
                                        <span class="input-group-text bg-white border-0 text-muted ps-3 pe-1 fw-medium"
                                            style="font-size: 14px;">aiwhat.in/shop/</span>
                                        <input type="text" v-model="formStore.url" @input="formatUrl"
                                            class="form-control border-0 px-2 fw-bold text-primary"
                                            placeholder="toko-serba-ada">
                                    </div>
                                    <small class="text-danger mt-2 d-block" v-if="urlError">{{ urlError }}</small>
                                    <small class="text-muted mt-2 d-block" v-else>{{ $t('tokoPintar.dashboard.store_link_hint') }}</small>
                                </div>

                                <div class="mt-3 mt-md-4 p-3 rounded-3 shadow-sm border border-light" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.05) 0%, rgba(219, 39, 119, 0.05) 100%);">
                                    <div class="form-check form-switch d-flex align-items-center mb-0 ps-0">
                                        <input class="form-check-input mt-0 me-3 shadow-sm" type="checkbox" role="switch" id="autoSeoToggle" v-model="formStore.enableAiSeo"
                                            style="width: 2.8rem; height: 1.4rem; cursor: pointer; border-color: #8b5cf6;" :style="formStore.enableAiSeo ? 'background-color: #8b5cf6;' : ''">
                                        <label class="form-check-label fw-bold text-dark" for="autoSeoToggle" style="cursor: pointer; font-size: 14.5px;">
                                            <i class="fas fa-sparkles me-1" style="color: #8b5cf6;"></i> {{ $t('tokoPintar.dashboard.ai_seo_title') }}
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mt-2" style="font-size: 12.5px; padding-left: 3.7rem;">
                                        {{ $t('tokoPintar.dashboard.ai_seo_desc') }}
                                    </small>
                                </div>
                            </div>

                            <div class="modal-footer border-0 p-3 p-md-4 bg-white">
                                <button type="button" class="btn btn-light rounded-pill px-3 px-md-4 fw-bold"
                                    data-bs-dismiss="modal">{{ $t('tokoPintar.dashboard.cancel') }}</button>
                                <button type="button" @click="submitStoreData"
                                    class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm"
                                    :disabled="loadingSetup || urlError || !formStore.name || !formStore.url">
                                    <span v-if="loadingSetup" class="spinner-border spinner-border-sm me-2"></span>
                                    <i v-else class="fas fa-save me-2"></i>
                                    {{ isEditing ? $t('tokoPintar.dashboard.save_changes') : $t('tokoPintar.dashboard.create_store_now') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed, watch, onUnmounted } from 'vue';
import { useI18n } from 'vue-i18n';
import { Head, Link, router } from '@inertiajs/vue3';
import Header from '@/Layouts/header.vue';
import Sidebar from '@/Layouts/sidebar.vue';
import TokoPintarTabs from './Components/TokoPintarTabs.vue';
import Swal from 'sweetalert2';

const { t } = useI18n();

const props = defineProps({
    storeLp: Object,
    totalProducts: Number,
    leadsCount: Number,
    viewCount: Number,
    recentOrders: Array,
    chartData: Object,
    latestProducts: Array,
    allProducts: Array,
    inventoryUrl: String
});

const loadingSetup = ref(false);
const isEditing = ref(false);
const urlError = ref('');
const isUrlManuallyEdited = ref(false);
const showApiKey = ref(false);
const isApiKeyLocked = ref(true);
const isSmartSearchEnabled = ref(true);

const formStore = ref({
    name: '',
    url: '',
    enableAiSeo: true
});

const resolveImageUrl = (url) => {
    if (!url) return '';
    if (url.startsWith('http') || url.startsWith('/')) return url;
    return '/storage/' + url;
};

const isSyncing = ref(false);

const openSyncModal = () => {
    // Just trigger modal via bootstrap data-bs-target
};

const confirmSync = () => {
    isSyncing.value = true;
    router.post('/inventory/sync-ads', {}, {
        preserveScroll: true,
        onSuccess: () => {
            isSyncing.value = false;
            const modalEl = document.getElementById('syncAiModal');
            if (modalEl) {
                const modal = window.bootstrap ? window.bootstrap.Modal.getInstance(modalEl) : null;
                if (modal) modal.hide();
            }
            Swal.fire({
                title: t('tokoPintar.dashboard.swal_sync_success_title'),
                text: t('tokoPintar.dashboard.swal_sync_success_text'),
                icon: 'success',
                confirmButtonColor: '#8b5cf6'
            });
        },
        onError: () => {
            isSyncing.value = false;
            Swal.fire({
                title: t('tokoPintar.dashboard.swal_sync_error_title'),
                text: t('tokoPintar.dashboard.swal_sync_error_text'),
                icon: 'error',
            });
        }
    });
};

// WA Admin settings state
const formWa = ref({ store_id: null, wa_number: '', enableAiAbandoned: true });
const loadingWa = ref(false);

// Shipping (ongkir) settings state
const availableCouriers = [
    { code: 'jne', name: 'JNE' },
    { code: 'pos', name: 'POS Indonesia' },
    { code: 'tiki', name: 'TIKI' },
    { code: 'jnt', name: 'J&T Express' },
    { code: 'sicepat', name: 'SiCepat' },
    { code: 'anteraja', name: 'AnterAja' },
];
const formShipping = ref({
    api_key: '',
    origin_province_id: '',
    origin_city_id: '',
    origin_city_name: '',
    couriers: ['jne', 'pos', 'tiki'],
    free_shipping_min_order: '',
    free_shipping_subsidy: '',
    free_shipping_excluded_products: []
});
const shippingProvinces = ref([]);
const shippingCities = ref([]);
const loadingShippingProvinces = ref(false);
const loadingShipping = ref(false);

// Coupons state
const coupons = ref([]);
const loadingCoupons = ref(false);
let couponModalInstance = null;

// Chart setup
const chartOptions = ref({
    chart: { type: 'area', toolbar: { show: false } },
    colors: ['#3b82f6'],
    dataLabels: { enabled: false },
    stroke: { curve: 'smooth', width: 2 },
    xaxis: {
        categories: props.chartData ? props.chartData.labels : [],
        labels: { style: { colors: '#64748b' } }
    },
    yaxis: {
        labels: { style: { colors: '#64748b' } }
    },
    fill: {
        type: 'gradient',
        gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.1, stops: [0, 90, 100] }
    },
    tooltip: { theme: 'light' }
});

const chartSeries = ref([{
    name: t('tokoPintar.dashboard.chart_incoming_orders'),
    data: props.chartData ? props.chartData.series : []
}]);

onMounted(() => {
    // Initialize tooltips
    if (typeof window.bootstrap !== 'undefined') {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-tooltip="true"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new window.bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
});

const generateUrlFromName = () => {
    if (!isUrlManuallyEdited.value && !isEditing.value) {
        let val = formStore.value.name.toLowerCase();
        val = val.replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
        formStore.value.url = val;
    }
};

const formatUrl = () => {
    isUrlManuallyEdited.value = true;
    let val = formStore.value.url.toLowerCase();
    val = val.replace(/\s+/g, '-').replace(/[^a-z0-9-]/g, '');
    formStore.value.url = val;

    if (val.length < 3 && val.length > 0) {
        urlError.value = t('tokoPintar.dashboard.swal_url_too_short');
    } else {
        urlError.value = "";
    }
};

const setupStore = () => {
    isEditing.value = false;
    isUrlManuallyEdited.value = false;
    formStore.value.name = '';
    formStore.value.url = '';
    urlError.value = '';
};

const openEditModal = () => {
    isEditing.value = true;
    isUrlManuallyEdited.value = false;
    formStore.value.name = props.storeLp.title;
    formStore.value.url = props.storeLp.url;
    urlError.value = '';
};

const openWaModal = () => {
    formWa.value.store_id = props.storeLp.id;
    if (props.storeLp.rotator_numbers) {
        let nums = props.storeLp.rotator_numbers;
        if (typeof nums === 'string') {
            try { nums = JSON.parse(nums); } catch (e) { nums = []; }
        }
        if (Array.isArray(nums) && nums.length > 0) {
            formWa.value.wa_number = nums[0];
        }
    }
};

const showWaInfo = () => {
    Swal.fire({
        icon: 'info',
        title: t('tokoPintar.dashboard.swal_wa_info_title'),
        html: t('tokoPintar.dashboard.swal_wa_info_html'),
        confirmButtonColor: '#3b82f6',
        confirmButtonText: t('tokoPintar.dashboard.swal_understand')
    });
};

const submitWaData = () => {
    loadingWa.value = true;
    router.post('/toko-pintar/wa-settings', formWa.value, {
        onSuccess: () => {
            loadingWa.value = false;
            const modalEl = document.getElementById('waSetupModal');
            if (modalEl) {
                const modal = window.bootstrap ? window.bootstrap.Modal.getInstance(modalEl) : null;
                if (modal) modal.hide();
                else {
                    modalEl.classList.remove('show');
                    document.body.classList.remove('modal-open');
                    const backdrop = document.querySelector('.modal-backdrop');
                    if (backdrop) backdrop.remove();
                }
            }
            Swal.fire({
                icon: 'success',
                title: t('tokoPintar.dashboard.swal_saved_title'),
                text: t('tokoPintar.dashboard.swal_wa_saved_text'),
                confirmButtonColor: '#10b981'
            });
        },
        onError: () => {
            loadingWa.value = false;
        }
    });
};

const submitStoreData = () => {
    if (!formStore.value.name || !formStore.value.url) return;
    if (urlError.value) return;

    loadingSetup.value = true;
    const targetRoute = isEditing.value ? '/toko-pintar/update' : '/toko-pintar/setup';

    router.post(targetRoute, {
        title: formStore.value.name,
        url: formStore.value.url
    }, {
        onSuccess: () => {
            loadingSetup.value = false;

            const modalEl = document.getElementById('storeSetupModal');
            if (modalEl) {
                const modal = window.bootstrap ? window.bootstrap.Modal.getInstance(modalEl) : null;
                if (modal) modal.hide();
                else {
                    modalEl.classList.remove('show');
                    document.body.classList.remove('modal-open');
                    const backdrop = document.querySelector('.modal-backdrop');
                    if (backdrop) backdrop.remove();
                }
            }

            Swal.fire({
                icon: 'success',
                title: t('tokoPintar.dashboard.swal_sync_success_title'),
                text: isEditing.value ? t('tokoPintar.dashboard.swal_store_updated') : t('tokoPintar.dashboard.swal_store_created'),
                confirmButtonColor: '#3b82f6'
            });
        },
        onError: (errors) => {
            loadingSetup.value = false;
            if (errors.url) {
                urlError.value = t('tokoPintar.dashboard.swal_url_exists');
            } else {
                Swal.fire(t('tokoPintar.dashboard.oops'), t('tokoPintar.dashboard.swal_store_error'), 'error');
            }
        }
    });
};

const copyLink = (url) => {
    const fullUrl = `https://aiwhat.in/shop/${url}`;
    navigator.clipboard.writeText(fullUrl);

    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
    });
    Toast.fire({
        icon: 'success',
        title: t('tokoPintar.dashboard.swal_link_copied')
    });
};

// ─── SHIPPING / ONGKIR ────────────────────────────────────────────────────────

const openShippingModal = () => {
    const design = props.storeLp?.design ?? {};
    const saved = design.shipping ?? {};
    if (saved.rajaongkir_api_key) formShipping.value.api_key = saved.rajaongkir_api_key;
    if (saved.origin_province_id) formShipping.value.origin_province_id = saved.origin_province_id;
    if (saved.origin_city_id) formShipping.value.origin_city_id = saved.origin_city_id;
    if (saved.origin_city_name) formShipping.value.origin_city_name = saved.origin_city_name;
    if (saved.couriers) formShipping.value.couriers = saved.couriers;
    if (saved.free_shipping_min_order !== undefined) formShipping.value.free_shipping_min_order = saved.free_shipping_min_order;
    if (saved.free_shipping_subsidy !== undefined) formShipping.value.free_shipping_subsidy = saved.free_shipping_subsidy;
    if (saved.free_shipping_excluded_products) formShipping.value.free_shipping_excluded_products = saved.free_shipping_excluded_products;

    const savedCoupons = props.storeLp.design?.coupons;
    if (Array.isArray(savedCoupons)) {
        coupons.value = JSON.parse(JSON.stringify(savedCoupons));
    }
};

const loadShippingProvinces = async () => {
    loadingShippingProvinces.value = true;
    shippingProvinces.value = [];
    shippingCities.value = [];
    formShipping.value.origin_province_id = '';
    formShipping.value.origin_city_id = '';
    formShipping.value.origin_city_name = '';

    try {
        const url = `/toko-pintar/rajaongkir/provinces?api_key=${encodeURIComponent(formShipping.value.api_key)}`;
        const res = await fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        });
        const data = await res.json();

        if (data.meta && data.meta.code === 200 && data.data) {
            shippingProvinces.value = data.data;
        } else {
            Swal.fire(t('tokoPintar.dashboard.swal_error'), t('tokoPintar.dashboard.swal_api_invalid'), 'error');
        }
    } catch (e) {
        Swal.fire(t('tokoPintar.dashboard.swal_error'), t('tokoPintar.dashboard.swal_rajaongkir_error'), 'error');
    } finally {
        loadingShippingProvinces.value = false;
    }
};

const loadShippingCities = async () => {
    if (!formShipping.value.origin_province_id) {
        shippingCities.value = [];
        return;
    }
    shippingCities.value = [];
    formShipping.value.origin_city_id = '';
    formShipping.value.origin_city_name = '';

    try {
        const url = `/toko-pintar/rajaongkir/cities?province_id=${formShipping.value.origin_province_id}&api_key=${encodeURIComponent(formShipping.value.api_key)}`;
        const res = await fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        });
        const data = await res.json();
        if (data.meta && data.meta.code === 200 && data.data) {
            shippingCities.value = data.data;
        }
    } catch (e) {
        Swal.fire(t('tokoPintar.dashboard.swal_error'), t('tokoPintar.dashboard.swal_city_error'), 'error');
    }
};

const onShippingCityChange = () => {
    const found = shippingCities.value.find(c => String(c.id) === String(formShipping.value.origin_city_id));
    if (found) {
        formShipping.value.origin_city_name = found.name;
    }
};

const submitShippingSettings = async () => {
    if (!formShipping.value.api_key || !formShipping.value.origin_city_id) return;
    loadingShipping.value = true;

    try {
        const payload = {
            rajaongkir_api_key: formShipping.value.api_key,
            origin_province_id: formShipping.value.origin_province_id,
            origin_city_id: formShipping.value.origin_city_id,
            origin_city_name: formShipping.value.origin_city_name,
            couriers: formShipping.value.couriers,
            free_shipping_min_order: formShipping.value.free_shipping_min_order,
            free_shipping_subsidy: formShipping.value.free_shipping_subsidy,
            free_shipping_excluded_products: formShipping.value.free_shipping_excluded_products
        };
        const res = await fetch(`/toko-pintar/shipping-settings`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify(payload)
        });

        if (res.ok) {
            Swal.fire({ icon: 'success', title: t('tokoPintar.dashboard.swal_sync_success_title'), text: t('tokoPintar.dashboard.swal_shipping_saved'), confirmButtonColor: '#f59e0b' });
            let smModal = window.bootstrap.Modal.getInstance(document.getElementById('shippingSetupModal'));
            if (smModal) smModal.hide();
        } else {
            const errData = await res.json();
            Swal.fire(t('tokoPintar.dashboard.oops'), errData.message || t('tokoPintar.dashboard.swal_shipping_error'), 'error');
        }
    } catch (e) {
        Swal.fire(t('tokoPintar.dashboard.oops'), t('tokoPintar.dashboard.swal_network_error'), 'error');
    } finally {
        loadingShipping.value = false;
    }
};

// ─── KUPON PROMO ─────────────────────────────────────────────────────────────
const openCouponModal = () => {
    if (!couponModalInstance) {
        couponModalInstance = new window.bootstrap.Modal(document.getElementById('couponModal'));
    }
    couponModalInstance.show();
};

const addNewCoupon = () => {
    coupons.value.push({ code: '', type: 'fixed', value: '', min_order: '' });
};

const removeCoupon = (index) => {
    coupons.value.splice(index, 1);
};

const submitCoupons = async () => {
    for (let c of coupons.value) {
        if (!c.code) return Swal.fire(t('tokoPintar.dashboard.swal_error'), t('tokoPintar.dashboard.swal_coupon_empty'), 'error');
        if (!c.value || isNaN(c.value) || Number(c.value) <= 0) return Swal.fire(t('tokoPintar.dashboard.swal_error'), t('tokoPintar.dashboard.swal_coupon_invalid'), 'error');
    }

    loadingCoupons.value = true;
    try {
        const payload = { coupons: coupons.value };
        const res = await fetch(`/toko-pintar/coupons-settings`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify(payload)
        });

        if (res.ok) {
            Swal.fire({ icon: 'success', title: t('tokoPintar.dashboard.swal_sync_success_title'), text: t('tokoPintar.dashboard.swal_coupon_saved'), confirmButtonColor: '#dc3545' });
            if (couponModalInstance) couponModalInstance.hide();
        } else {
            const errData = await res.json();
            Swal.fire(t('tokoPintar.dashboard.oops'), errData.message || t('tokoPintar.dashboard.swal_coupon_error'), 'error');
        }
    } catch (e) {
        Swal.fire(t('tokoPintar.dashboard.oops'), t('tokoPintar.dashboard.swal_network_error'), 'error');
    } finally {
        loadingCoupons.value = false;
    }
};
</script>

<style scoped>
.hover-action {
    transition: all 0.3s ease;
    cursor: pointer;
}

.hover-action:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
}

.premium-action-btn {
    background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%);
    color: white !important;
    border: none;
    box-shadow: 0 8px 20px rgba(139, 92, 246, 0.3);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.premium-action-btn:hover {
    transform: scale(1.05) translateY(-2px);
    box-shadow: 0 12px 25px rgba(236, 72, 153, 0.5);
}

.premium-action-btn:active {
    transform: scale(0.98);
}

@media (max-width: 767px) {
    .page-title {
        font-size: 1.15rem !important;
    }
    .page-header p.text-muted {
        font-size: 0.8rem !important;
    }
    /* Toko Aktif Card */
    h4.text-white.fw-bold.mb-1 {
        font-size: 1.15rem !important;
    }
    a.text-info {
        font-size: 13px !important;
    }
    /* Section Titles */
    h5.fw-bold {
        font-size: 1rem !important;
    }
    /* Big Stats Numbers */
    h3.fw-black {
        font-size: 1.35rem !important;
    }
    h3.fw-black span.fs-6 {
        font-size: 12px !important;
    }
    /* Stats Labels */
    p.small.fw-bold.text-uppercase {
        font-size: 10px !important;
    }
    /* Product Titles & Prices */
    h6.fw-bold.text-dark.text-truncate {
        font-size: 13px !important;
    }
    p.text-primary.fw-bold.mb-0 {
        font-size: 12px !important;
    }
    /* Buttons */
    .btn-outline-primary {
        font-size: 11px !important;
        padding: 0.25rem 0.75rem !important;
    }
    .btn-light.rounded-pill {
        font-size: 12px !important;
    }
}
</style>
