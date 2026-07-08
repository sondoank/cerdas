<template>
    <Head :title="$t('tokoPintar.products.title')" />
    <div class="main-wrapper">
        <Header />
        <Sidebar />
        <div class="page-wrapper">
            <div class="content container-fluid">
                
                <!-- Header -->
                <div class="page-header mb-2 mb-md-4">
                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-2 gap-md-0">
                        <div>
                            <h3 class="page-title fw-bold text-dark mobile-page-title mb-1">
                                <i class="fas fa-box-open text-primary me-2"></i> {{ $t('tokoPintar.products.heading') }}
                            </h3>
                            <p class="text-muted mb-0 mobile-page-subtitle">{{ $t('tokoPintar.products.subheading') }}</p>
                        </div>
                        <div class="d-flex gap-2 w-100 w-md-auto mt-1 mt-md-0">
                            <button @click="openAddCategoryModal" data-bs-toggle="modal" data-bs-target="#categoryModal" class="btn btn-light rounded-pill fw-medium text-dark border shadow-sm btn-sm btn-md-normal flex-grow-1 flex-md-grow-0 text-truncate">
                                <i class="fas fa-tags me-1"></i> {{ $t('tokoPintar.products.category') }} {{ $t('tokoPintar.products.new') }}
                            </button>
                            <button @click="openAddModal" data-bs-toggle="modal" data-bs-target="#productModal" class="btn text-white rounded-pill fw-bold shadow-sm btn-sm btn-md-normal hover-action flex-grow-1 flex-md-grow-0 text-truncate" style="background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%); border: none;">
                                <i class="fas fa-plus me-1"></i> {{ $t('tokoPintar.products.add') }} {{ $t('tokoPintar.products.product') }}
                            </button>
                        </div>
                    </div>
                </div>

                <TokoPintarTabs />

                <!-- Empty State -->
                <div v-if="!products.length" class="card border-0 shadow-sm rounded-4 mt-3 mt-md-4">
                    <div class="card-body p-5 text-center">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3 mb-md-4" style="width: 100px; height: 100px;">
                            <i class="fas fa-box-open" style="font-size: 40px;"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-2">{{ $t('tokoPintar.products.empty_title') }}</h4>
                        <p class="text-muted mb-3 mb-md-4">{{ $t('tokoPintar.products.empty_desc') }}</p>
                        <button @click="openAddModal" data-bs-toggle="modal" data-bs-target="#productModal" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">
                            <i class="fas fa-plus me-2"></i> {{ $t('tokoPintar.products.add_first') }}
                        </button>
                    </div>
                </div>

                <!-- Product Grid -->
                <div v-else class="row g-2 g-md-4 mt-1 mt-md-2">
                    <div v-for="product in products" :key="product.id" class="col-6 col-md-4 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm rounded-3 rounded-md-4 overflow-hidden hover-lift">
                            <div class="position-relative bg-light">
                                <img v-if="product.image" :src="resolveImageUrl(product.image)" class="w-100 object-fit-cover product-img" :alt="product.name">
                                <div v-else class="w-100 d-flex align-items-center justify-content-center text-muted product-img" style="background-color: #f8f9fa;">
                                    <i class="fas fa-image fs-3 fs-md-1 opacity-25"></i>
                                </div>
                                <span v-if="product.category" class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-2 m-md-3 rounded-pill px-2 px-md-3 py-1 py-md-2 border border-light shadow-sm" style="font-size: 10px;">
                                    {{ product.category.name }}
                                </span>
                            </div>
                            <div class="card-body p-2 p-md-4 d-flex flex-column">
                                <h6 class="fw-bold text-dark mb-1 text-truncate product-title" :title="product.name">{{ product.name }}</h6>
                                <div class="d-flex justify-content-between align-items-center mb-2 mb-md-3">
                                    <span class="text-primary fw-bold product-price">Rp{{ formatNumber(product.price) }}</span>
                                    <span class="badge bg-light text-dark border product-stock">{{ $t('tokoPintar.products.stock') }}: {{ product.stock }}</span>
                                </div>
                                <div class="mt-auto d-flex gap-1 gap-md-2">
                                    <button @click="openEditModal(product)" data-bs-toggle="modal" data-bs-target="#productModal" class="btn btn-light border flex-grow-1 fw-medium text-dark rounded-3 hover-action btn-sm btn-md-normal btn-product-action">
                                        <i class="fas fa-edit me-1"></i> {{ $t('tokoPintar.products.edit') }}
                                    </button>
                                    <button @click="confirmDelete(product.id)" class="btn btn-light border text-danger rounded-3 hover-action px-2 px-md-3 btn-sm btn-md-normal">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

        <!-- Product Modal -->
        <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg rounded-4 position-relative modal-wrapper-transition" :class="{'modal-wrapper-shifted': showProductInfo}" style="overflow: visible; z-index: 10; background: rgba(30, 30, 35, 0.95);">
                    
                    <!-- SIDE INFO PANEL -->
                    <div class="toko-info-panel" :class="{'show-info': showProductInfo}">
                        <div class="p-3 p-md-4 h-100 border border-secondary text-light overflow-auto custom-scrollbar" style="background: rgba(30, 30, 35, 0.98); border-radius: 16px 0 0 16px; border-right: none;">
                            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary pb-2 mb-3">
                                <h6 class="fw-bold text-info mb-0"><i class="fas fa-info-circle me-2"></i>Panduan Form</h6>
                                <button type="button" @click="showProductInfo = false" class="btn-close btn-close-white" style="font-size: 10px;"></button>
                            </div>
                            
                            <div class="mb-3">
                                <strong class="d-block small text-white">{{ $t('tokoPintar.products.guide_photo') }}</strong>
                                <span class="text-secondary" style="font-size: 11.5px;">{{ $t('tokoPintar.products.guide_photo_desc') }}</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-white">{{ $t('tokoPintar.products.guide_name') }}</strong>
                                <span class="text-secondary" style="font-size: 11.5px;">{{ $t('tokoPintar.products.guide_name_desc') }}</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-white">{{ $t('tokoPintar.products.guide_sell_price') }}</strong>
                                <span class="text-secondary" style="font-size: 11.5px;">{{ $t('tokoPintar.products.guide_sell_price_desc') }}</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-warning">{{ $t('tokoPintar.products.guide_cost_price') }}</strong>
                                <span class="text-secondary" style="font-size: 11.5px;">{{ $t('tokoPintar.products.guide_cost_price_desc') }}</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-white">{{ $t('tokoPintar.products.guide_stock') }}</strong>
                                <span class="text-secondary" style="font-size: 11.5px;">{{ $t('tokoPintar.products.guide_stock_desc') }}</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-white">{{ $t('tokoPintar.products.guide_category') }}</strong>
                                <span class="text-secondary" style="font-size: 11.5px;">{{ $t('tokoPintar.products.guide_category_desc') }}</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-white">{{ $t('tokoPintar.products.guide_desc') }}</strong>
                                <span class="text-secondary" style="font-size: 11.5px;">{{ $t('tokoPintar.products.guide_desc_desc') }}</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-white">{{ $t('tokoPintar.products.guide_badge') }}</strong>
                                <span class="text-secondary" style="font-size: 11.5px;">{{ $t('tokoPintar.products.guide_badge_desc') }}</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-white">{{ $t('tokoPintar.products.guide_upsell') }}</strong>
                                <span class="text-secondary" style="font-size: 11.5px;">{{ $t('tokoPintar.products.guide_upsell_desc') }}</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-white">{{ $t('tokoPintar.products.guide_variant') }}</strong>
                                <span class="text-secondary" style="font-size: 11.5px;">{{ $t('tokoPintar.products.guide_variant_desc') }}</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-white">{{ $t('tokoPintar.products.guide_marketplace') }}</strong>
                                <span class="text-secondary" style="font-size: 11.5px;">{{ $t('tokoPintar.products.guide_marketplace_desc') }}</span>
                            </div>
                            <div class="mt-3 mt-md-4 pt-3 border-top border-secondary">
                                <h6 class="fw-bold text-info" style="font-size: 13px;"><i class="fas fa-calculator me-1"></i> {{ $t('tokoPintar.products.guide_correlation') }}</h6>
                                <p class="text-secondary mb-2" style="font-size: 11.5px;">
                                    {{ $t('tokoPintar.products.guide_formula_title') }} 
                                    <br><strong class="text-white">{{ $t('tokoPintar.products.guide_formula') }}</strong>
                                </p>
                                <ul class="text-secondary ps-3 mb-0" style="font-size: 11px;">
                                    <li ><b>{{ $t('tokoPintar.products.store_cashier') }}</b> {{ $t('tokoPintar.products.guide_correlation_1') }}</li>
                                    <li ><b>{{ $t('tokoPintar.products.analytics') }}</b> {{ $t('tokoPintar.products.guide_correlation_2') }}</li>
                                    <li ><b>{{ $t('tokoPintar.products.finance') }}</b> {{ $t('tokoPintar.products.guide_correlation_3') }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- MAIN MODAL CONTENT -->
                    <div class="modal-header border-0 pb-0 px-3 px-md-4 pt-3 pt-md-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-white">{{ isEditing ? $t('tokoPintar.products.edit_product') : $t('tokoPintar.products.add_new_product') }}</h5>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" @click="showProductInfo = !showProductInfo" class="btn btn-sm text-white border-0 shadow-none hover-action" style="width: 28px; height: 28px; padding: 0;" title="Panduan Form">
                                <i class="fas fa-question-circle fs-5"></i>
                            </button>
                            <button type="button" id="btnCloseProductModal" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="modal-body p-3 p-md-4 text-white" style="overflow-y: auto; max-height: 85vh;">
                        <form @submit.prevent="submitProduct">
                            <div class="mb-3 mb-md-4 text-center">
                                <label class="form-label text-start w-100 fw-medium">{{ $t('tokoPintar.products.product_photos') }}</label>
                                <div class="upload-area border border-2 border-secondary rounded-4 p-3 p-md-4 text-center position-relative hover-action" 
                                        :class="{'bg-dark bg-opacity-25': previewImages.length === 0, 'bg-dark bg-opacity-50': previewImages.length > 0}">
                                    <input type="file" @change="handleFileUpload" multiple class="position-absolute top-0 start-0 w-100 h-100 opacity-0 cursor-pointer" accept="image/*" style="z-index: 10;" :disabled="previewImages.length >= 5">
                                    <div v-if="previewImages.length > 0" class="d-flex flex-wrap gap-2 justify-content-center position-relative" style="z-index: 11;">
                                        <div v-for="(img, idx) in previewImages" :key="idx" class="position-relative">
                                            <img :src="resolveImageUrl(img.url)" class="img-fluid rounded-3 shadow-sm object-fit-cover" style="width: 70px; height: 70px;">
                                            <button type="button" @click.stop.prevent="removeImage(idx)" class="btn btn-sm btn-danger rounded-circle position-absolute top-0 start-100 translate-middle p-0" style="width: 20px; height: 20px; font-size: 10px;">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div v-else>
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                                            <i class="fas fa-camera fs-4"></i>
                                        </div>
                                        <p class="text-secondary small mb-0">{{ $t('tokoPintar.products.upload_photos_desc') }}</p>
                                    </div>
                                </div>
                            </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-medium">{{ $t('tokoPintar.products.product_name') }} <span class="text-danger">*</span></label>
                                        <input type="text" v-model="form.name" class="form-control form-control-lg bg-dark text-light border-secondary rounded-3" :placeholder="$t('tokoPintar.products.product_name_placeholder')" required>
                                        <div v-if="form.errors.name" class="text-danger small mt-1">{{ form.errors.name }}</div>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-6">
                                            <label class="form-label fw-medium text-truncate d-block">{{ $t('tokoPintar.products.selling_price') }} <span class="text-danger">*</span></label>
                                            <input type="text" v-model="displayPrice" @input="handlePriceInput" class="form-control bg-dark text-light border-secondary rounded-3" placeholder="0" required>
                                            <div v-if="form.errors.price" class="text-danger small mt-1">{{ form.errors.price }}</div>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label fw-medium text-truncate d-block">{{ $t('tokoPintar.products.cost_price') }}</label>
                                            <input type="text" v-model="displayCostPrice" @input="handleCostPriceInput" class="form-control bg-dark text-light border-secondary rounded-3" placeholder="0">
                                            <div v-if="form.errors.cost_price" class="text-danger small mt-1">{{ form.errors.cost_price }}</div>
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-3">
                                        <div class="col-5 col-md-6">
                                            <label class="form-label fw-medium text-truncate d-block">{{ $t('tokoPintar.products.stock') }} <i class="fas fa-info-circle text-info ms-1" style="cursor: help;" :title="$t('tokoPintar.products.stock_tooltip')"></i></label>
                                            <input type="number" v-model="form.stock" class="form-control bg-dark text-light border-secondary rounded-3" :placeholder="$t('tokoPintar.products.unlimited')">
                                        </div>
                                        <div class="col-7 col-md-6">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <label class="form-label fw-medium mb-0 text-truncate">{{ $t('tokoPintar.products.category') }}</label>
                                                <button type="button" @click="openAddCategoryModal" data-bs-toggle="modal" data-bs-target="#categoryModal" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold text-info ms-1">
                                                    <i class="fas fa-plus"></i><span class="d-none d-sm-inline ms-1">{{ $t('tokoPintar.products.new') }}</span>
                                                </button>
                                            </div>
                                            <select v-model="form.category_id" class="form-select bg-dark text-light border-secondary rounded-3">
                                                <option :value="null">{{ $t('tokoPintar.products.no_category') }}</option>
                                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-3 mb-md-4">
                                        <div class="d-flex justify-content-between align-items-end mb-1">
                                            <label class="form-label fw-medium mb-0">{{ $t('tokoPintar.products.short_desc') }}</label>
                                            <button type="button" class="btn btn-sm fw-bold px-3 py-1 shadow-sm d-flex align-items-center" style="background: linear-gradient(135deg, #7c3aed 0%, #db2777 100%); color: white; border: none; border-radius: 50rem;">
                                                <i class="fas fa-sparkles me-1"></i> {{ $t('tokoPintar.products.ai_desc_btn') || '✨ Generate Deskripsi AI' }}
                                            </button>
                                        </div>
                                        <textarea v-model="form.description" class="form-control bg-dark text-light border-secondary rounded-3" rows="6" :placeholder="$t('tokoPintar.products.desc_placeholder')" style="margin-top: 0.5rem;"></textarea>
                                    </div>

                                    <div class="row g-3 mb-3 mb-md-4">
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium">{{ $t('tokoPintar.products.badge') }}</label>
                                            <select v-model="form.badge" class="form-select bg-dark text-light border-secondary rounded-3">
                                                <option :value="null">{{ $t('tokoPintar.products.no_badge') }}</option>
                                                <option value="Terlaris">🔥 {{ $t('tokoPintar.products.badge_bestseller') }}</option>
                                                <option value="Baru">✨ {{ $t('tokoPintar.products.badge_new') }}</option>
                                                <option value="Promo">⭐ {{ $t('tokoPintar.products.badge_promo') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-medium">{{ $t('tokoPintar.products.condition') }}</label>
                                            <select v-model="form.condition" class="form-select bg-dark text-light border-secondary rounded-3">
                                                <option value="Baru">{{ $t('tokoPintar.products.condition_new') }}</option>
                                                <option value="Bekas">{{ $t('tokoPintar.products.condition_used') }}</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Bagian Upsell AI -->
                                    <div class="mb-3 mb-md-4 p-3 rounded-3 shadow-sm border border-secondary" style="background-color: rgba(139, 92, 246, 0.05);">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label class="form-label fw-bold mb-0 text-info"><i class="fas fa-project-diagram me-1"></i> Produk Terkait (Upsell)</label>
                                            <button type="button" class="btn btn-sm fw-bold px-3 py-1 shadow-sm d-flex align-items-center" style="background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%); color: white; border: none; border-radius: 50rem;">
                                                <i class="fas fa-magic me-1"></i> {{ $t('tokoPintar.products.ai_upsell_btn') || '✨ Rekomendasi Upsell Otomatis' }}
                                            </button>
                                        </div>
                                        <p class="text-secondary small mb-2">Pilih barang lain yang cocok dibeli bersamaan dengan produk ini agar pembeli semakin borong.</p>
                                        <select class="form-select bg-dark text-light border-secondary rounded-3 text-muted">
                                            <option>-- Klik tombol AI di atas untuk memilih otomatis --</option>
                                        </select>
                                    </div>

                                    <!-- Varian Produk -->
                                    <div class="mb-3 mb-md-4 bg-dark bg-opacity-25 p-3 rounded-4 border border-secondary border-opacity-50">
                                        <div class="d-flex justify-content-between align-items-start align-items-sm-center mb-3 gap-2">
                                            <label class="form-label fw-medium mb-0" style="line-height: 1.4;">
                                                <i class="fas fa-tags me-1 text-info"></i> {{ $t('tokoPintar.products.product_variant') }} <span class="d-none d-sm-inline text-secondary fw-normal" style="font-size: 0.85rem;">{{ $t('tokoPintar.products.variant_hint') }}</span>
                                            </label>
                                            <button type="button" @click="addVariant" class="btn btn-sm btn-outline-info rounded-pill fw-bold text-nowrap">
                                                <i class="fas fa-plus"></i><span class="d-none d-sm-inline ms-1">{{ $t('tokoPintar.products.add_variant') }}</span>
                                            </button>
                                        </div>
                                        <div v-if="form.variants.length === 0" class="text-secondary small text-center py-2">
                                            {{ $t('tokoPintar.products.no_variant') }}
                                        </div>
                                        <div v-else>
                                            <div v-for="(v, idx) in form.variants" :key="idx" class="row g-2 align-items-end mb-2">
                                                <div class="col-12 col-md-5">
                                                    <small class="text-secondary">{{ $t('tokoPintar.products.variant_name') }}</small>
                                                    <input type="text" v-model="v.name" class="form-control form-control-sm bg-dark text-light border-secondary" :placeholder="$t('tokoPintar.products.variant_name_placeholder')" required>
                                                </div>
                                                <div class="col-7 col-md-4">
                                                    <small class="text-secondary">{{ $t('tokoPintar.products.price_rp') }}</small>
                                                    <input type="text" :value="v.displayPrice" @input="handleVariantPriceInput($event, idx)" class="form-control form-control-sm bg-dark text-light border-secondary" :placeholder="$t('tokoPintar.products.price')" required>
                                                </div>
                                                <div class="col-3 col-md-2">
                                                    <small class="text-secondary text-truncate d-block">{{ $t('tokoPintar.products.stock') }}</small>
                                                    <input type="number" v-model="v.stock" class="form-control form-control-sm bg-dark text-light border-secondary" placeholder="0" required>
                                                </div>
                                                <div class="col-2 col-md-1 text-end">
                                                    <button type="button" @click="removeVariant(idx)" class="btn btn-sm btn-danger rounded-circle p-0 mb-1" style="width: 28px; height: 28px;">
                                                        <i class="fas fa-trash-alt" style="font-size: 12px;"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Link Marketplace -->
                                    <div class="mb-3 mb-md-4 bg-dark bg-opacity-25 p-3 rounded-4 border border-secondary border-opacity-50">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-store me-2 text-warning"></i>
                                            <label class="form-label fw-medium mb-0">{{ $t('tokoPintar.products.marketplace_links') }}</label>
                                        </div>
                                        <p class="text-secondary small mb-3">{{ $t('tokoPintar.products.marketplace_hint') }}</p>
                                        
                                        <!-- Shopee -->
                                        <div class="mb-3">
                                            <label class="form-label small fw-medium mb-1 d-flex align-items-center gap-2">
                                                <span class="badge px-2 py-1" style="background: #ee4d2d; font-size: 0.7rem;">Shopee</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-dark border-secondary text-muted">
                                                    <img src="https://www.google.com/s2/favicons?domain=shopee.co.id&sz=32" style="width:16px;height:16px;object-fit:contain;">
                                                </span>
                                                <input type="url" v-model="form.marketplace_links.shopee" class="form-control form-control-sm bg-dark text-light border-secondary" placeholder="https://shopee.co.id/produk-anda...">
                                            </div>
                                        </div>
                                        
                                        <!-- Tokopedia -->
                                        <div class="mb-3">
                                            <label class="form-label small fw-medium mb-1">
                                                <span class="badge px-2 py-1" style="background: #03ac0e; font-size: 0.7rem;">Tokopedia</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-dark border-secondary text-muted">
                                                    <img src="https://www.google.com/s2/favicons?domain=tokopedia.com&sz=32" style="width:16px;height:16px;object-fit:contain;">
                                                </span>
                                                <input type="url" v-model="form.marketplace_links.tokopedia" class="form-control form-control-sm bg-dark text-light border-secondary" placeholder="https://www.tokopedia.com/toko-anda/produk...">
                                            </div>
                                        </div>
                                        
                                        <!-- Lazada -->
                                        <div class="mb-3">
                                            <label class="form-label small fw-medium mb-1">
                                                <span class="badge px-2 py-1" style="background: #f57224; font-size: 0.7rem;">Lazada</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-dark border-secondary text-muted">
                                                    <img src="https://www.google.com/s2/favicons?domain=lazada.co.id&sz=32" style="width:16px;height:16px;object-fit:contain;">
                                                </span>
                                                <input type="url" v-model="form.marketplace_links.lazada" class="form-control form-control-sm bg-dark text-light border-secondary" placeholder="https://www.lazada.co.id/products/...">
                                            </div>
                                        </div>

                                        <!-- Blibli -->
                                        <div class="mb-3">
                                            <label class="form-label small fw-medium mb-1">
                                                <span class="badge px-2 py-1" style="background: #0095DC; font-size: 0.7rem;">Blibli</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-dark border-secondary text-muted">
                                                    <img src="https://www.google.com/s2/favicons?domain=blibli.com&sz=32" style="width:16px;height:16px;object-fit:contain;">
                                                </span>
                                                <input type="url" v-model="form.marketplace_links.blibli" class="form-control form-control-sm bg-dark text-light border-secondary" placeholder="https://www.blibli.com/p/...">
                                            </div>
                                        </div>

                                        <!-- TikTok Shop -->
                                        <div class="mb-0">
                                            <label class="form-label small fw-medium mb-1">
                                                <span class="badge px-2 py-1" style="background: #010101; font-size: 0.7rem;">TikTok Shop</span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-dark border-secondary text-muted">
                                                    <img src="https://www.google.com/s2/favicons?domain=tiktok.com&sz=32" style="width:16px;height:16px;object-fit:contain;">
                                                </span>
                                                <input type="url" v-model="form.marketplace_links.tiktok" class="form-control form-control-sm bg-dark text-light border-secondary" placeholder="https://www.tiktok.com/...">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-grid mt-3 mt-md-4">
                                        <button type="submit" class="btn text-white btn-lg rounded-pill fw-bold shadow-sm hover-action" style="background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%); border: none;" :disabled="form.processing">
                                            <span v-if="form.processing" class="spinner-border spinner-border-sm me-2"></span>
                                            <i v-else class="fas fa-save me-2"></i>
                                            {{ isEditing ? $t('tokoPintar.products.save_changes') : $t('tokoPintar.products.add_product') }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>


        <!-- Category Modal -->
        <div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 600px;">
                <div class="modal-content border-0 shadow-lg rounded-4 position-relative modal-wrapper-transition" :class="{'modal-wrapper-shifted': showCategoryInfo}" style="overflow: visible; z-index: 10; background: rgba(30, 30, 35, 0.95);">
                    <!-- SIDE INFO PANEL -->
                    <div class="toko-info-panel" :class="{'show-info': showCategoryInfo}">
                        <div class="p-3 p-md-4 h-100 border border-secondary text-light overflow-auto custom-scrollbar" style="background: rgba(30, 30, 35, 0.98); border-radius: 16px 0 0 16px; border-right: none;">
                            <div class="d-flex justify-content-between align-items-center border-bottom border-secondary pb-2 mb-3">
                                <h6 class="fw-bold text-info mb-0"><i class="fas fa-info-circle me-2"></i>{{ $t('tokoPintar.products.category_guide') }}</h6>
                                <button type="button" @click="showCategoryInfo = false" class="btn-close btn-close-white" style="font-size: 10px;"></button>
                            </div>
                            
                            <p class="small text-white fw-medium mb-2">{{ $t('tokoPintar.products.guide_what_title') }}</p>
                            <p class="text-secondary mb-3" style="font-size: 11.5px;" v-html="$t('tokoPintar.products.guide_what_desc')"></p>

                            <p class="small text-white fw-medium mb-2">{{ $t('tokoPintar.products.guide_why_title') }}</p>
                            <ul class="text-secondary ps-3 mb-3" style="font-size: 11px;">
                                <li class="mb-1" v-html="$t('tokoPintar.products.guide_why_l1')"></li>
                                <li class="mb-1" v-html="$t('tokoPintar.products.guide_why_l2')"></li>
                                <li class="mb-1" v-html="$t('tokoPintar.products.guide_why_l3')"></li>
                            </ul>

                            <p class="small text-white fw-medium mb-2">{{ $t('tokoPintar.products.guide_tips_title') }}</p>
                            <p class="text-secondary mb-0" style="font-size: 11.5px;" v-html="$t('tokoPintar.products.guide_tips_desc')"></p>
                        </div>
                    </div>

                    <div class="modal-header border-0 pb-0 px-3 px-md-4 pt-3 pt-md-4 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0 text-white">{{ $t('tokoPintar.products.add_new_category') }}</h6>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" @click="showCategoryInfo = !showCategoryInfo" class="btn btn-sm text-white border-0 shadow-none hover-action" style="width: 28px; height: 28px; padding: 0;">
                                <i class="fas fa-question-circle fs-5"></i>
                            </button>
                            <button type="button" id="btnCloseCategoryModal" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                    <div class="modal-body p-3 p-md-4">
                        <form @submit.prevent="submitCategory">
                            <div class="mb-3">
                                <input type="text" v-model="categoryForm.name" class="form-control form-control-lg bg-dark text-light border-secondary rounded-3" :placeholder="$t('tokoPintar.products.category_placeholder')" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn text-white rounded-pill fw-bold shadow-sm hover-action py-2" style="background: linear-gradient(135deg, #8b5cf6 0%, #ec4899 100%); border: none;" :disabled="categoryForm.processing">
                                    {{ $t('tokoPintar.products.save') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useI18n } from 'vue-i18n';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import Header from '@/Layouts/header.vue';
import Sidebar from '@/Layouts/sidebar.vue';
import TokoPintarTabs from './Components/TokoPintarTabs.vue';
import Swal from 'sweetalert2';

const { t } = useI18n();

const props = defineProps({
    products: Array,
    categories: Array
});

const showProductInfo = ref(false);
const showCategoryInfo = ref(false);

const isEditing = ref(false);
const editingId = ref(null);
const previewImages = ref([]); 
const deletedExistingImages = ref([]);
const displayPrice = ref('');
const displayCostPrice = ref('');

const resolveImageUrl = (url) => {
    if (!url) return '';
    if (url.startsWith('http') || url.startsWith('/')) return url;
    return '/storage/' + url;
};

const form = useForm({
    name: '',
    price: '',
    cost_price: '',
    stock: '',
    category_id: null,
    description: '',
    badge: null,
    condition: 'Baru',
    images: [],
    existing_gallery: [],
    variants: [],
    marketplace_links: {
        shopee: '',
        tokopedia: '',
        lazada: '',
        tiktok: '',
        bukalapak: '',
        blibli: ''
    }
});

const categoryForm = useForm({
    name: ''
});

const categoryExistsWarning = computed(() => {
    if (!categoryForm.name || !props.categories) return false;
    return props.categories.some(cat => cat.name.toLowerCase().trim() === categoryForm.name.toLowerCase().trim());
});

const formatNumber = (num) => {
    return new Intl.NumberFormat('id-ID').format(num);
};

const openAddModal = () => {
    isEditing.value = false;
    editingId.value = null;
    form.reset();
    form.clearErrors();
    previewImages.value = [];
    deletedExistingImages.value = [];
    displayPrice.value = '';
    displayCostPrice.value = '';
    form.variants = [];
    form.marketplace_links = { shopee: '', tokopedia: '', lazada: '', tiktok: '', blibli: '' };
};

const openEditModal = (product) => {
    isEditing.value = true;
    editingId.value = product.id;
    form.clearErrors();
    
    form.name = product.name;
    form.price = product.price;
    form.cost_price = product.cost_price;
    form.stock = product.stock;
    form.category_id = product.category_id;
    form.description = product.description;
    form.badge = product.badge;
    form.condition = product.condition || 'Baru';
    form.images = [];
    form.existing_gallery = product.gallery || (product.image ? [product.image] : []);
    
    const links = product.marketplace_links || {};
    form.marketplace_links = {
        shopee: links.shopee || '',
        tokopedia: links.tokopedia || '',
        lazada: links.lazada || '',
        tiktok: links.tiktok || '',
        bukalapak: links.bukalapak || ''
    };
    
    if (product.variants) {
        form.variants = product.variants.map(v => {
            let valStr = v.price ? v.price.toString().split('.')[0].replace(/\D/g, '') : '0';
            return {
                ...v,
                displayPrice: valStr.replace(/\B(?=(\d{3})+(?!\d))/g, ".")
            };
        });
    } else {
        form.variants = [];
    }
    
    let valStr = product.price ? product.price.toString().split('.')[0].replace(/\D/g, '') : '0';
    displayPrice.value = valStr.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    
    let costStr = product.cost_price ? product.cost_price.toString().split('.')[0].replace(/\D/g, '') : '0';
    displayCostPrice.value = costStr.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    
    previewImages.value = form.existing_gallery.map(url => ({
        file: null,
        url: url,
        isExisting: true
    }));
};

const handleFileUpload = (e) => {
    const files = Array.from(e.target.files);
    if (!files.length) return;

    let totalImages = previewImages.value.length + files.length;
    if (totalImages > 5) {
        Swal.fire(t('tokoPintar.products.swal_limit_reached'), t('tokoPintar.products.swal_max_5_photos'), 'warning');
        files.splice(5 - previewImages.value.length);
    }

    files.forEach(file => {
        form.images.push(file);
        const reader = new FileReader();
        reader.onload = (evt) => {
            previewImages.value.push({
                file: file,
                url: evt.target.result,
                isExisting: false
            });
        };
        reader.readAsDataURL(file);
    });
    
    e.target.value = '';
};

const removeImage = (index) => {
    const img = previewImages.value[index];
    if (img.isExisting) {
        form.existing_gallery = form.existing_gallery.filter(url => url !== img.url);
    } else {
        const fileIndex = form.images.findIndex(f => f === img.file);
        if (fileIndex !== -1) {
            form.images.splice(fileIndex, 1);
        }
    }
    previewImages.value.splice(index, 1);
};

const cleanVariants = (variants) => {
    return (variants || []).map(v => ({
        name: v.name,
        price: parseInt(v.price, 10) || 0,
        stock: parseInt(v.stock, 10) || 0
    }));
};

const submitProduct = () => {
    if (isEditing.value) {
        router.post(`/toko-pintar/products/${editingId.value}`, {
            _method: 'put',
            name: form.name,
            price: form.price,
            cost_price: form.cost_price,
            stock: form.stock,
            category_id: form.category_id,
            description: form.description,
            badge: form.badge,
            condition: form.condition,
            images: form.images,
            existing_gallery: form.existing_gallery,
            variants: JSON.stringify(cleanVariants(form.variants)),
            marketplace_links: JSON.stringify(form.marketplace_links)
        }, {
            preserveScroll: true,
            onSuccess: () => {
                document.getElementById('btnCloseProductModal')?.click();
            }
        });
    } else {
        form.transform((data) => ({
            ...data,
            variants: JSON.stringify(cleanVariants(data.variants)),
            marketplace_links: JSON.stringify(data.marketplace_links)
        })).post('/toko-pintar/products', {
            preserveScroll: true,
            onSuccess: () => {
                document.getElementById('btnCloseProductModal')?.click();
            }
        });
    }
};

const confirmDelete = (id) => {
    Swal.fire({
        title: t('tokoPintar.products.swal_delete_title'),
        text: t('tokoPintar.products.swal_delete_text'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: t('tokoPintar.products.swal_delete_confirm'),
        cancelButtonText: t('tokoPintar.products.swal_cancel')
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/toko-pintar/products/${id}`, {
                preserveScroll: true
            });
        }
    });
};

const openAddCategoryModal = () => {
    categoryForm.reset();
    categoryForm.clearErrors();
    // Programmatic show removed, handled by data-bs-target
    setTimeout(() => {
        document.getElementById('categoryNameInput')?.focus();
    }, 500);
};

const submitCategory = () => {
    categoryForm.post('/toko-pintar/categories', {
        preserveScroll: true,
        onSuccess: () => {
            document.getElementById('btnCloseCategoryModal')?.click();
            // Automatically select the new category if in add product modal
            if (props.categories && props.categories.length > 0) {
                // Server returns back(), so props.categories is updated.
                // We find the latest one (or just let the user pick it).
            }
        }
    });
};
</script>

<style scoped>
.glass-modal {
    background: rgba(30, 30, 35, 0.85) !important;
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5) !important;
}

/* Custom placeholder color for dark mode inputs */
.glass-modal input::placeholder, 
.glass-modal textarea::placeholder {
    color: rgba(255, 255, 255, 0.4) !important;
}

/* Modal text input color overrides for dark theme */
.glass-modal input, 
.glass-modal textarea, 
.glass-modal select {
    background-color: rgba(0, 0, 0, 0.2) !important;
    color: white !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
}

.glass-modal input:focus, 
.glass-modal textarea:focus, 
.glass-modal select:focus {
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25) !important;
    border-color: rgba(13, 110, 253, 0.5) !important;
}

/* Fix option styling for select in dark mode */
.glass-modal select option {
    background-color: #212529; /* Dark Bootstrap color */
    color: #ffffff;
    padding: 10px;
}

.hover-lift {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.hover-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
}
.hover-action {
    transition: all 0.2s ease;
}
.hover-action:hover {
    background-color: rgba(255,255,255,0.05) !important;
}
.upload-area {
    transition: border-color 0.3s, background-color 0.3s;
}
.upload-area:hover {
    border-color: var(--bs-primary) !important;
}
.cursor-pointer {
    cursor: pointer;
}

/* Responsive button size: small on mobile, normal on md+ */
@media (min-width: 768px) {
    .btn-sm.btn-md-normal {
        padding: 0.375rem 1rem;
        font-size: 0.95rem;
    }
}

/* Product card responsive sizing */
.product-img {
    height: 120px;
}
.product-title {
    font-size: 13px !important;
}
.product-price {
    font-size: 13px !important;
}
.product-stock {
    font-size: 9px !important;
}

@media (max-width: 767px) {
    .mobile-page-title {
        font-size: 1.15rem !important;
    }
    .mobile-page-subtitle {
        font-size: 0.8rem !important;
    }
    .btn-product-action {
        font-size: 11px !important;
        padding: 0.25rem 0.5rem !important;
    }
    .btn-sm.btn-md-normal {
        font-size: 12px !important;
    }
    /* Mobile Modal Native App Styles */
    .modal h5.fw-bold {
        font-size: 1.1rem !important;
    }
    .modal .form-label {
        font-size: 0.8rem !important;
        margin-bottom: 0.25rem !important;
    }
    .modal .form-control-lg,
    .modal .form-select-lg {
        font-size: 0.9rem !important;
        padding: 0.4rem 0.75rem !important;
        min-height: 38px !important;
    }
    .modal .form-control,
    .modal .form-select {
        font-size: 0.85rem !important;
    }
    .modal .btn {
        font-size: 0.85rem !important;
    }
    .modal .btn-sm {
        font-size: 0.75rem !important;
        padding: 0.35rem 0.75rem !important;
    }
    .modal h6, .modal .h6 {
        font-size: 0.9rem !important;
    }
    .modal p, .modal .small, .modal small, .modal .text-secondary {
        font-size: 0.75rem !important;
    }
    .modal .badge {
        font-size: 0.65rem !important;
        padding: 0.2rem 0.4rem !important;
    }
    .modal .upload-area {
        padding: 1rem !important;
    }
    .modal .input-group-text {
        padding: 0.25rem 0.5rem !important;
    }
    .modal .input-group-text img {
        width: 14px !important;
        height: 14px !important;
    }
    .modal .btn-lg {
        font-size: 0.95rem !important;
        padding: 0.6rem 1rem !important;
    }
}

@media (min-width: 768px) {
    .product-img {
        height: 200px;
    }
    .product-title {
        font-size: 1.1rem;
    }
    .product-price {
        font-size: 1.15rem;
    }
    .product-stock {
        font-size: 0.8rem;
    }
}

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
    background: rgba(30, 30, 35, 0.98);
    border-radius: 16px 0 0 16px;
    z-index: 1;
    box-shadow: -5px 0 15px rgba(0,0,0,0.2);
    border: 1px solid rgba(255, 255, 255, 0.2);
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
        border-top: 1px solid rgba(255,255,255,0.1) !important;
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
</style>
