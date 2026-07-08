<template>
    <div class="pos-container min-vh-100 position-relative"
        :class="[viewPrefs.mode === 'dark' ? 'pos-dark-mode' : '', 'theme-' + viewPrefs.color]">

        <!-- ========================================== -->
        <!-- OVERLAY: BUKA SESI KASIR                   -->
        <!-- ========================================== -->
        <div v-if="!sessionActive" class="session-overlay">
            <div class="session-card shadow-lg">
                <div class="text-center mb-4">
                    <div class="bg-primary text-white p-3 rounded-circle d-inline-block mb-3">
                        <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4">
                            </path>
                        </svg>
                    </div>
                    <h2 class="fw-bold text-white">{{ registerData?.name || 'Terminal Kasir' }}</h2>
                    <p class="text-secondary">Silakan buka sesi untuk mulai melayani pelanggan</p>
                </div>

                <div @keyup.enter="openSession">
                    <div class="mb-3">
                        <label class="form-label fw-bold text-light small">Nama Kasir <span
                                class="text-danger">*</span></label>
                        <input v-model="sessionForm.cashier_name" type="text" class="form-control border-0 text-white"
                            style="background: #0f172a;" placeholder="Masukkan nama Anda" required autocomplete="off">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-light small">Saldo Awal (Kas) <span
                                class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text border-0 fw-bold text-white" style="background: #334155;">Rp</span>
                            <input v-model="displayOpeningAmount" type="text" min="0" inputmode="numeric"
                                @input="$event.target.value = $event.target.value.replace(/[^0-9]/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.'); displayOpeningAmount = $event.target.value"
                                class="form-control border-0 text-white" style="background: #0f172a;" placeholder="0" required autocomplete="off">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-light small">PIN Register (Opsional)</label>
                        <input v-model="sessionForm.pin" type="text" class="form-control border-0 text-center text-white"
                            placeholder="••••••" maxlength="6" autocomplete="off" style="background: #0f172a; -webkit-text-security: disc;">
                    </div>
                    <button type="button" @click="openSession"
                        class="btn btn-primary btn-lg w-100 fw-bold shadow-sm d-flex justify-content-center align-items-center gap-2"
                        :disabled="isOpeningSession">
                        <span v-if="isOpeningSession" class="spinner-border spinner-border-sm"></span>
                        {{ isOpeningSession ? 'Membuka Sesi...' : 'Mulai Sesi Kasir' }}
                        <svg v-if="!isOpeningSession" width="20" height="20" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- POS TERMINAL UI                            -->
        <!-- ========================================== -->
        <template v-else>
            <div class="d-flex min-vh-100 w-100 overflow-hidden">
                <!-- Left side (Header + Main) -->
                <div class="d-flex flex-column flex-grow-1 overflow-hidden" :class="{'pe-0': cart.length > 0}">
                    <!-- Header -->
                    <header
                        class="pos-header bg-white shadow-sm px-4 d-flex justify-content-between align-items-center border-bottom">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary text-white p-2 rounded">
                        <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="h6 mb-0 fw-bold text-dark">{{ registerData?.name }}</h2>
                        <small class="text-success fw-medium d-flex align-items-center gap-1">
                            <span class="status-dot-sm bg-success rounded-circle"></span>
                            Sesi Aktif: {{ cashierName }}
                        </small>
                    </div>
                    <!-- Search -->
                    <div class="position-relative ms-3 d-none d-lg-block">
                        <input v-model="searchQuery" type="text"
                            :placeholder="industryProfile === 'fnb' ? 'Cari menu / hidangan...' : t.search_placeholder"
                            class="form-control rounded-pill ps-5 bg-light border-0" style="min-width: 260px; padding-right: 75px !important;"
                            ref="searchInput">
                        <svg width="18" height="18" class="text-muted position-absolute" style="left: 14px; top: 11px;"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <button @click="openNlpSearch"
                            class="btn btn-sm position-absolute border-0 bg-transparent text-warning"
                            style="right: 42px; top: 5px;" title="Pencarian Cerdas (AI)">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                            </svg>
                        </button>
                        <button @click="startScanner"
                            class="btn btn-sm text-info position-absolute border-0 bg-transparent"
                            style="right: 8px; top: 5px;" title="Scan Barcode (Kamera)">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <!-- Hold Bill / Drafts Button -->
                    <button @click="openDraftsModal"
                        class="btn btn-outline-secondary rounded-pill px-3 py-2 d-flex align-items-center gap-2 fw-medium border-0 bg-light text-secondary"
                        title="Daftar Antrean Tersimpan">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4">
                            </path>
                        </svg>
                        <span class="d-none d-md-inline">Antrean</span>
                        <span v-if="draftsCount > 0" class="badge bg-warning text-dark rounded-pill"
                            style="font-size:10px;">{{ draftsCount }}</span>
                    </button>
                    <!-- Customer Display Button -->
                    <button @click="openCustomerDisplay"
                        class="btn btn-outline-primary rounded-pill px-3 py-2 d-flex align-items-center gap-2 fw-medium border-0 bg-primary bg-opacity-10 text-primary"
                        title="Layar Pelanggan">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                        <span class="d-none d-md-inline">Pelanggan</span>
                    </button>
                    <!-- Kitchen Display Button -->
                    <button @click="openKitchenDisplay"
                        class="btn btn-outline-danger rounded-pill px-3 py-2 d-flex align-items-center gap-2 fw-medium border-0 bg-danger bg-opacity-10 text-danger"
                        title="Layar Dapur">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                            </path>
                        </svg>
                        <span class="d-none d-md-inline">Dapur</span>
                    </button>
                    <!-- Transaction History Button -->
                    <button @click="openHistoryModal"
                        class="btn btn-outline-secondary rounded-pill px-3 py-2 d-flex align-items-center gap-2 fw-medium border-0 bg-light text-secondary">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                        <span class="d-none d-md-inline">Riwayat</span>
                    </button>
                    <!-- Fullscreen -->
                    <button @click="toggleFullscreen"
                        class="btn btn-light rounded-circle p-2 d-flex align-items-center justify-content-center text-secondary"
                        style="width: 38px; height: 38px;" :title="isFullscreen ? 'Exit Fullscreen' : 'Fullscreen'">
                        <svg v-if="!isFullscreen" width="18" height="18" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4">
                            </path>
                        </svg>
                        <svg v-else width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 14h4v4m0-4l-5 5m11-5h4v4m-4-4l5 5M4 10h4V6m0 4l-5-5m11 5h4V6m-4 4l5-5"></path>
                        </svg>
                    </button>
                    <!-- Language -->
                    <button @click="toggleLanguage" class="btn btn-light rounded-pill px-3 fw-medium text-secondary"
                        style="font-size: 13px;">
                        {{ currentLang === 'id' ? 'ID' : 'EN' }}
                    </button>
                    <!-- Settings/View -->
                    <button @click="showViewSettingsModal = true"
                        class="btn btn-light rounded-circle p-2 d-flex align-items-center justify-content-center text-secondary"
                        style="width: 38px; height: 38px;" title="Pengaturan Tampilan">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </button>
                    <!-- Close Session -->
                    <button @click="confirmCloseSession"
                        class="btn btn-danger-soft rounded-pill px-3 py-2 fw-bold d-flex align-items-center gap-2">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                            </path>
                        </svg>
                        <span class="d-none d-md-inline">Tutup Sesi</span>
                    </button>
                </div>
            </header>

            <div class="d-flex flex-column flex-grow-1" style="height: calc(100vh - 65px);">
                <!-- Main Content (Products) -->
                <main class="flex-grow-1 p-3 overflow-auto hide-scrollbar"
                    :class="[viewPrefs.mode === 'dark' ? 'pos-main-dark' : '']" style="background-color: #f8fafc;">
                    <!-- Barcode indicator banner -->
                    <div v-if="barcodeMode"
                        class="alert alert-info d-flex align-items-center gap-2 py-2 mb-3 border-0 rounded-3">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                            </path>
                        </svg>
                        <small class="fw-bold">Mode Barcode Scanner Aktif — Arahkan scanner ke produk</small>
                    </div>
                    <!-- Categories -->
                    <div class="d-flex gap-2 mb-3 overflow-auto pb-2 category-scroll">
                        <button v-for="(cat, index) in categories" :key="cat" @click="activeCategory = cat"
                            class="btn rounded-pill px-3 py-2 fw-bold border-0 category-btn text-nowrap"
                            style="font-size: 13px;" :style="getCategoryStyle(index, cat)">
                            {{ cat }}
                        </button>
                    </div>

                    <!-- Product Grid -->
                    <div v-if="filteredProducts.length === 0" class="text-center py-5 text-muted">
                        <p>Tidak ada produk di kategori ini.</p>
                    </div>
                    <!-- Table Layout -->
                    <div v-else-if="viewPrefs.layout === 'table'" class="table-responsive rounded-3 border"
                        :class="viewPrefs.mode === 'dark' ? 'border-secondary' : 'border-light'">
                        <table class="table table-hover align-middle mb-0"
                            :class="viewPrefs.mode === 'dark' ? 'table-dark' : 'bg-white'" style="cursor: pointer;">
                            <thead :class="viewPrefs.mode === 'dark' ? 'table-dark' : 'table-light'">
                                <tr>
                                    <th class="border-0">Produk</th>
                                    <th v-if="industryProfile !== 'fnb'" class="border-0">SKU</th>
                                    <th class="border-0 text-center">Status / Stok</th>
                                    <th class="border-0 text-end pe-4">Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="product in filteredProducts" :key="product.id" @click="addToCart(product)"
                                    :class="product.stock <= 0 ? 'opacity-50' : ''">
                                    <td class="border-bottom-0 py-2">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="bg-white rounded overflow-hidden d-flex align-items-center justify-content-center text-primary opacity-50 border shadow-sm"
                                                style="width: 44px; height: 44px; min-width: 44px;">
                                                <img v-if="product.image" :src="'/storage/' + product.image"
                                                    class="w-100 h-100 object-fit-cover" :alt="product.name" />
                                                <svg v-else width="24" height="24" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold"
                                                    :class="viewPrefs.mode === 'dark' ? 'text-white' : 'text-dark'"
                                                    style="font-size: 13px;">{{ product.name }}</h6>
                                                <div v-if="getProductPromoLabel(product.id)" class="mt-1">
                                                    <span
                                                        class="badge bg-danger text-danger bg-opacity-10 fw-bold py-1 px-2 rounded-pill d-inline-block"
                                                        style="font-size: 9px;">🎁 {{ getProductPromoLabel(product.id)
                                                        }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td v-if="industryProfile !== 'fnb'" class="border-bottom-0 text-muted"
                                        style="font-size: 12px;">
                                        {{ product.sku || '-' }}
                                    </td>
                                    <td class="border-bottom-0 text-center">
                                        <span v-if="product.stock <= 0" class="badge bg-danger">Habis</span>
                                        <span v-else-if="industryProfile === 'fnb'" class="text-success fw-bold"
                                            style="font-size: 11px;">Tersedia</span>
                                        <span v-else class="text-muted fw-medium" style="font-size: 12px;">{{
                                            product.stock }}</span>
                                    </td>
                                    <td class="border-bottom-0 text-end pe-4 fw-black text-primary"
                                        style="font-size: 14px;">
                                        {{ formatCurrency(product.price) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- Grid/List Layout -->
                    <div v-else class="row g-3">
                        <div v-for="product in filteredProducts" :key="product.id" @click="addToCart(product)"
                            :class="viewPrefs.layout === 'list' ? 'col-12 col-md-6 col-xl-4' : (viewPrefs.size === 'compact' ? 'col-4 col-sm-3 col-md-2 col-xl-2' : (viewPrefs.size === 'medium' ? 'col-6 col-sm-4 col-md-3 col-xl-2' : 'col-6 col-sm-4 col-md-4 col-xl-3'))">
                            <div class="card h-100 border-0 shadow-sm product-card position-relative"
                                :class="[viewPrefs.layout === 'list' ? 'flex-row align-items-center' : '', 'size-' + viewPrefs.size]"
                                style="cursor: pointer; border-radius: 12px; overflow: hidden;">
                                <div v-if="product.stock <= 0"
                                    class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center z-1"
                                    style="background: rgba(255,255,255,0.8);">
                                    <span class="badge bg-danger px-3 py-2">Habis</span>
                                </div>
                                <div class="bg-white d-flex align-items-center justify-content-center overflow-hidden"
                                    :class="[viewPrefs.layout === 'list' ? 'border-end' : 'border-bottom']"
                                    :style="{ width: viewPrefs.layout === 'list' ? '80px' : '100%', height: viewPrefs.layout === 'list' ? '80px' : (viewPrefs.size === 'compact' ? '70px' : '100px') }">
                                    <img v-if="product.image" :src="'/storage/' + product.image"
                                        class="w-100 h-100 object-fit-cover product-icon-wrapper" :alt="product.name" />
                                    <div v-else class="text-primary opacity-25 product-icon-wrapper">
                                        <svg :width="viewPrefs.size === 'compact' ? 32 : 44"
                                            :height="viewPrefs.size === 'compact' ? 32 : 44" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="card-body p-2 bg-white flex-grow-1"
                                    :class="[viewPrefs.layout === 'list' ? 'd-flex justify-content-between align-items-center py-1' : '']">
                                    <div :class="[viewPrefs.layout === 'list' ? 'flex-grow-1' : '']">
                                        <h6 class="mb-0 fw-bold text-dark"
                                            :class="[viewPrefs.layout === 'list' ? '' : 'text-truncate']"
                                            :style="{ fontSize: viewPrefs.size === 'compact' ? '11px' : '12px' }">{{
                                            product.name }}</h6>
                                        <div v-if="getProductPromoLabel(product.id)" class="mt-1">
                                            <span
                                                class="badge bg-danger text-danger bg-opacity-10 fw-bold py-1 px-2 rounded-pill d-inline-block text-truncate"
                                                :style="{ fontSize: viewPrefs.size === 'compact' ? '8px' : '9px', maxWidth: '100%' }">
                                                🎁 {{ getProductPromoLabel(product.id) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div
                                        :class="[viewPrefs.layout === 'list' ? 'text-end ms-2' : 'd-flex justify-content-between align-items-center mt-1']">
                                        <small v-if="industryProfile !== 'fnb'" class="text-muted d-block"
                                            style="font-size: 10px;">Stok: {{ product.stock }}</small>
                                        <small v-else class="text-success fw-bold d-block"
                                            style="font-size: 10px;">Tersedia</small>
                                        <span class="text-primary fw-bold"
                                            :style="{ fontSize: viewPrefs.size === 'compact' ? '11px' : '12px' }">{{
                                            formatCurrency(product.price) }}</span>
                                    </div>
                                    <div v-if="product.sku && industryProfile !== 'fnb' && viewPrefs.layout !== 'list'"
                                        class="mt-1">
                                        <small class="text-muted" style="font-size: 10px;">{{ product.sku }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>

                <!-- Sidebar (Cart) -->
                <aside v-if="cart.length > 0" class="d-flex flex-column z-3 border-start border-3 border-primary" style="background-color: #f1f5f9; width: 380px; min-width: 380px; box-shadow: -15px 0 30px rgba(0,0,0,0.1); height: 100vh;">
                    <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-white">
                        <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
                            <svg width="20" height="20" class="text-primary" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            {{ t.current_order }}
                            <span v-if="cart.length > 0" class="badge bg-primary rounded-pill"
                                style="font-size: 11px;">{{ cart.length }}</span>
                        </h5>
                        <button v-if="cart.length > 0" @click="cart = []"
                            class="btn btn-sm btn-outline-danger border-0 fw-medium"
                            style="font-size: 12px;">Kosongkan</button>
                    </div>

                    <!-- Cart Items -->
                    <div class="flex-grow-1 overflow-auto p-3 hide-scrollbar" style="min-height: 0; background-color: transparent;">
                        <div v-if="cart.length === 0"
                            class="h-100 d-flex flex-column align-items-center justify-content-center text-muted opacity-50 gap-3">
                            <svg width="50" height="50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            <p class="mb-0">{{ industryProfile === 'fnb' ? 'Pesanan Kosong' : t.empty_cart }}</p>
                        </div>

                        <div v-else class="d-flex flex-column gap-2">
                            <div v-for="(item, index) in cart" :key="index"
                                @click="item.is_promo ? null : openEditItemModal(index)"
                                class="d-flex justify-content-between align-items-center bg-white p-2 rounded-3 border border-light shadow-sm"
                                :style="item.is_promo ? 'cursor: default; background-color: #f0fdf4 !important; border: 1px solid #bbf7d0 !important;' : 'cursor: pointer;'">
                                <div class="flex-grow-1 pe-2">
                                    <div class="fw-bold text-dark d-flex align-items-center gap-1"
                                        style="font-size: 13px; line-height: 1.3;">
                                        <span v-if="item.is_promo" class="text-success">🎁</span>
                                        {{ item.name }}
                                    </div>
                                    <div v-if="item.selected_addons && item.selected_addons.length > 0"
                                        class="d-flex flex-wrap gap-1 mt-1">
                                        <span v-for="addon in item.selected_addons" :key="addon.id"
                                            class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25"
                                            style="font-size: 9px; padding: 2px 5px;">+ {{ addon.name }}</span>
                                    </div>
                                    <div v-if="item.note && !(item.selected_addons && item.selected_addons.length > 0)"
                                        class="text-muted fst-italic mt-1" style="font-size: 10.5px;">
                                        <svg width="10" height="10" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                            </path>
                                        </svg>
                                        {{ item.note }}
                                    </div>
                                    <div class="d-flex align-items-center gap-2 mt-1">
                                        <span class="text-primary fw-bold" style="font-size: 12px;">{{
                                            formatCurrency(item.price) }}</span>
                                        <span v-if="item.discount > 0" class="text-danger fw-bold"
                                            style="font-size: 10px; text-decoration: line-through;">{{
                                            formatCurrency(item.original_price) }}</span>
                                        <span v-if="item.is_promo"
                                            class="badge bg-success text-success bg-opacity-10 border border-success border-opacity-10 py-1"
                                            style="font-size: 9px;">Gratis</span>
                                    </div>
                                    <div v-if="item.is_promo" class="text-success small fw-medium mt-1"
                                        style="font-size: 10px;">{{ item.promo_label }}</div>
                                </div>
                                <div v-if="!item.is_promo" class="d-flex align-items-center bg-light rounded-pill"
                                    style="gap: 2px; padding: 2px 6px;" @click.stop>
                                    <button @click.stop="decreaseQty(index)"
                                        class="btn btn-sm rounded-circle border-0 fw-bold text-dark"
                                        style="width: 26px; height: 26px; padding: 0; font-size: 16px; line-height: 1;">-</button>
                                    <span class="fw-bold text-center" style="width: 28px; font-size: 13px;">{{ item.qty
                                        }}</span>
                                    <button @click.stop="increaseQty(index)"
                                        class="btn btn-sm rounded-circle border-0 fw-bold text-dark"
                                        style="width: 26px; height: 26px; padding: 0; font-size: 16px; line-height: 1;">+</button>
                                </div>
                                <div v-else class="d-flex align-items-center" style="padding-right: 12px;">
                                    <span class="badge bg-success text-white fw-bold rounded-pill px-3 py-1"
                                        style="font-size: 12px;">x{{ item.qty }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Form Checkout (scrolls together with cart items) -->
                        <div v-if="cart.length > 0" class="mt-3 bg-white p-2 rounded-3 border shadow-sm">
                            <div class="fw-bold text-dark mb-2" style="font-size: 12px;">Detail Pelanggan & Pesanan
                            </div>

                            <!-- Baris 1: No WA & No Meja -->
                            <div class="row g-2 mb-2">
                                <div class="col-7">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light border-0"><i
                                                class="fab fa-whatsapp text-success"></i></span>
                                        <input v-model="customerPhone" @input="customerPhone = customerPhone.replace(/[^0-9]/g, '')" @blur="checkCustomerSync" type="tel"
                                            class="form-control form-control-sm bg-light border-0 fw-bold"
                                            placeholder="Ketik No WA..." style="font-size:12px;" />
                                    </div>
                                </div>
                                <div class="col-5">
                                    <div v-if="industryProfile === 'fnb' && orderChannel === 'dine_in'"
                                        class="d-flex gap-1">
                                        <input v-model="tableNumber" type="text"
                                            class="form-control form-control-sm bg-light border-0 text-center fw-bold"
                                            placeholder="Meja" readonly style="font-size:12px;" />
                                        <button @click="showTablesModal = true"
                                            class="btn btn-sm btn-primary fw-bold px-2 py-0"
                                            style="font-size:11px;">Pilih</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Baris 2: Sapaan & Nama -->
                            <div class="row g-2 mb-2">
                                <div class="col-4">
                                    <select v-model="customerGreeting"
                                        class="form-select form-select-sm bg-light border-0" style="font-size:12px;">
                                        <option value="">Sapaan</option>
                                        <option value="Bpk">Bpk</option>
                                        <option value="Ibu">Ibu</option>
                                        <option value="Kak">Kak</option>
                                        <option value="Mas">Mas</option>
                                        <option value="Mbak">Mbak</option>
                                    </select>
                                </div>
                                <div class="col-8">
                                    <input v-model="customerName" type="text"
                                        class="form-control form-control-sm bg-light border-0"
                                        placeholder="Nama Pelanggan (Opsional)" style="font-size:12px;" />
                                </div>
                            </div>

                            <!-- Baris 3: Tgl Lahir & Tipe Pesanan -->
                            <div class="row g-2 mb-2">
                                <!-- Kolom Tgl Lahir -->
                                <div :class="industryProfile === 'fnb' ? 'col-7' : 'col-12'"
                                    v-if="!customerBirthdateConfirmed">
                                    <div v-if="!showBirthdateInput" class="h-100 d-grid">
                                        <button @click="showBirthdateInput = true"
                                            class="btn btn-sm btn-danger-soft fw-bold border-danger border-opacity-25 border border-dashed rounded-3 h-100 d-flex align-items-center justify-content-center p-1"
                                            style="font-size: 10px;">
                                            🎁 Mau Discount?
                                        </button>
                                    </div>
                                    <div v-else
                                        class="w-100 d-flex gap-1 bg-danger bg-opacity-10 p-1 rounded-3 border border-danger border-opacity-25 align-items-center justify-content-center">
                                        <input list="tgl-list" v-model="birthDate" type="tel" @input="birthDate = String(birthDate).replace(/[^0-9]/g, '')" placeholder="Tgl"
                                            class="form-control form-control-sm border-0 text-center shadow-sm px-0 py-1 cursor-pointer flex-grow-1"
                                            style="font-size:10px; min-width:30px;" />
                                        <datalist id="tgl-list">
                                            <option v-for="d in 31" :key="'d' + d" :value="d"></option>
                                        </datalist>

                                        <input list="bln-list" v-model="birthMonth" type="text" placeholder="Bulan"
                                            class="form-control form-control-sm border-0 text-center shadow-sm px-0 py-1 cursor-pointer flex-grow-1"
                                            style="font-size:10px; min-width:40px;" />
                                        <datalist id="bln-list">
                                            <option v-for="m in ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']" :key="m" :value="m"></option>
                                        </datalist>

                                        <input list="thn-list" v-model="birthYear" type="tel" @input="birthYear = String(birthYear).replace(/[^0-9]/g, '')" placeholder="Thn"
                                            class="form-control form-control-sm border-0 text-center shadow-sm px-0 py-1 cursor-pointer flex-grow-1"
                                            style="font-size:10px; min-width:40px;" />
                                        <datalist id="thn-list">
                                            <option v-for="y in 100" :key="'y' + y" :value="new Date().getFullYear() - y + 1"></option>
                                        </datalist>
                                        <button
                                            @click="showBirthdateInput = false; birthDate = ''; birthMonth = ''; birthYear = ''"
                                            class="btn btn-sm text-muted p-0 ms-1">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Kolom Tipe Pesanan (Hanya FNB) -->
                                <div :class="(!customerBirthdateConfirmed) ? 'col-5' : 'col-12'"
                                    v-if="industryProfile === 'fnb'">
                                    <div
                                        class="h-100 p-1 bg-light rounded border d-flex flex-column justify-content-center">
                                        <label class="form-label text-muted fw-bold mb-1 ms-1"
                                            style="font-size:9px;">Tipe Pesanan</label>
                                        <select v-model="orderChannel"
                                            class="form-select form-select-sm border-0 shadow-sm fw-bold text-primary px-2 py-1"
                                            style="font-size:10px;">
                                            <option value="dine_in">🍽️ Dine-in</option>
                                            <option value="takeaway">🛍️ Takeaway</option>
                                            <option value="gofood">🛵 GoFood</option>
                                            <option value="grabfood">🛵 GrabFood</option>
                                            <option value="shopeefood">🛵 ShopeeFood</option>
                                            <option value="whatsapp">📱 WhatsApp</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- F&B Mode Additions: Catatan Dapur -->
                            <div v-if="industryProfile === 'fnb'" class="mb-2 p-1 bg-light rounded border">
                                <label class="form-label text-muted fw-bold mb-0 ms-1" style="font-size:10px;">Catatan
                                    Dapur / Pesanan</label>
                                <input v-model="orderNotes" type="text"
                                    class="form-control form-control-sm border-0 bg-transparent shadow-none px-1 py-1"
                                    placeholder="Contoh: Pedas, pisah kuah..." style="font-size:11px;" />
                            </div>


                            <!-- Discount Input -->
                            <div class="d-flex gap-2 mb-3">
                                <div class="input-group input-group-sm flex-grow-1">
                                    <span class="input-group-text bg-light border-0 text-muted fw-bold">Diskon</span>
                                    <input v-model.number="discountValue" type="number" min="0"
                                        class="form-control bg-light border-0" placeholder="0" style="font-size: 13px;">
                                </div>
                                <div class="d-flex rounded p-1" style="background-color: #e2e8f0; min-width: 90px;">
                                    <div @click="discountType = 'fixed'; discountValue = 0"
                                        class="flex-grow-1 text-center rounded d-flex align-items-center justify-content-center"
                                        :style="discountType === 'fixed' ? 'background-color: white; color: #0f172a; font-weight: 800; box-shadow: 0 1px 3px rgba(0,0,0,0.1);' : 'background-color: transparent; color: #64748b; font-weight: 600;'"
                                        style="font-size: 13px; cursor: pointer; transition: all 0.2s; padding: 4px 12px;">
                                        Rp
                                    </div>
                                    <div @click="discountType = 'percent'; discountValue = 0"
                                        class="flex-grow-1 text-center rounded d-flex align-items-center justify-content-center"
                                        :style="discountType === 'percent' ? 'background-color: white; color: #0f172a; font-weight: 800; box-shadow: 0 1px 3px rgba(0,0,0,0.1);' : 'background-color: transparent; color: #64748b; font-weight: 600;'"
                                        style="font-size: 13px; cursor: pointer; transition: all 0.2s; padding: 4px 12px;">
                                        %
                                    </div>
                                </div>
                            </div>
                        </div> <!-- End Form Checkout -->
                    </div> <!-- End Scrollable Area -->

                    <!-- AI Upsell Banner -->
                    <div v-if="cart.length > 0" class="px-3 py-2 bg-light border-top border-bottom">
                        <div v-if="aiUpsellMessage" class="p-2 rounded-3 shadow-sm position-relative overflow-hidden" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(99, 102, 241, 0.1)); border: 1px solid rgba(139, 92, 246, 0.3);">
                            <button @click="aiUpsellMessage = ''" class="btn-close btn-close-sm position-absolute top-0 end-0 m-2" style="font-size: 10px;"></button>
                            <div class="d-flex gap-2">
                                <i class="fas fa-magic text-primary mt-1"></i>
                                <div>
                                    <h6 class="fw-bold text-primary mb-1" style="font-size: 13px;">Sarankan</h6>
                                    <p class="mb-0 text-muted" style="font-size: 12px; line-height: 1.4;">{{ aiUpsellMessage }}</p>
                                </div>
                            </div>
                        </div>
                        <button v-else @click="generateAiUpsell" class="btn btn-sm w-100 fw-bold d-flex align-items-center justify-content-center gap-2" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(99, 102, 241, 0.1)); border: 1px dashed rgba(139, 92, 246, 0.5); color: #6366f1; font-size: 13px; height: 40px;" :disabled="loadingUpsell">
                            <i v-if="loadingUpsell" class="fas fa-spinner fa-spin"></i>
                            <i v-else class="fas fa-magic"></i>
                            <span v-if="loadingUpsell">Sedang Menganalisis...</span>
                            <span v-else>UpSelling</span>
                        </button>
                    </div>

                    <!-- Fixed Bottom Summary & Buttons -->
                    <div class="p-3 border-top bg-white">
                        <!-- Summary Rows -->
                        <div class="d-flex flex-column gap-1 mb-3" style="font-size: 13px;">
                            <div class="d-flex justify-content-between text-secondary">
                                <span>Subtotal</span>
                                <span class="fw-bold text-dark">{{ formatCurrency(subtotal) }}</span>
                            </div>
                            <div v-if="discountAmount > 0" class="d-flex justify-content-between text-success">
                                <span>Diskon{{ discountType === 'percent' ? ` (${discountValue}%)` : '' }}</span>
                                <span class="fw-bold">- {{ formatCurrency(discountAmount) }}</span>
                            </div>
                            <div v-if="birthdayDiscountAmount > 0" class="d-flex justify-content-between"
                                style="color: #f59e0b;">
                                <span>🎂 {{ birthdayDiscount?.label || 'Diskon Ulang Tahun' }}</span>
                                <span class="fw-bold">- {{ formatCurrency(birthdayDiscountAmount) }}</span>
                            </div>
                            <div class="d-flex justify-content-between text-secondary">
                                <span>Pajak{{ taxRate > 0 ? ` (${taxRate}%)` : '' }}</span>
                                <span class="fw-bold text-dark">{{ formatCurrency(tax) }}</span>
                            </div>
                            <div v-if="serviceCharge > 0" class="d-flex justify-content-between text-secondary">
                                <span>Biaya Layanan{{ serviceChargeRate > 0 ? ` (${serviceChargeRate}%)` : '' }}</span>
                                <span class="fw-bold text-dark">{{ formatCurrency(serviceCharge) }}</span>
                            </div>
                            <div class="d-flex justify-content-between pt-2 border-top mt-1">
                                <span class="fw-bold text-secondary">TOTAL</span>
                                <span class="fw-black text-primary" style="font-size: 18px;">{{ formatCurrency(total)
                                    }}</span>
                            </div>
                        </div>
                        <button @click="openPaymentModal" :disabled="cart.length === 0"
                            class="btn w-100 py-2 rounded-3 fw-bold text-white d-flex justify-content-center align-items-center gap-2 checkout-btn mb-2">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                            {{ t.checkout_btn }}
                        </button>
                        <div class="d-flex gap-2">
                            <button @click="holdCurrentBill" :disabled="cart.length === 0"
                                class="btn flex-grow-1 py-1 rounded-3 fw-bold d-flex justify-content-center align-items-center gap-1"
                                style="background:rgba(234,179,8,0.12); color:#ca8a04; border: 1px dashed #fbbf24; font-size:12px;">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 9l-6 6m0 0l6 6m-6-6h16"></path>
                                </svg>
                                {{ t.hold_btn }}
                            </button>
                            <button v-if="industryProfile === 'fnb'" @click="openSplitBillModal"
                                :disabled="cart.length < 2"
                                class="btn py-1 rounded-3 fw-bold d-flex justify-content-center align-items-center gap-1"
                                style="background:rgba(139,92,246,0.12); color:#7c3aed; border: 1px dashed #a78bfa; font-size:12px; white-space:nowrap;">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                </svg>
                                {{ t.split_bill_btn }}
                            </button>
                        </div>
                    </div>
                </aside>
            </div>
        </template>

        <!-- ========================================== -->
        <!-- PAYMENT MODAL                              -->
        <!-- ========================================== -->
        <div v-if="showPaymentModal" class="modal-backdrop-custom" @click.self="showPaymentModal = false">
            <div class="payment-modal shadow-lg">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold mb-0">Pembayaran</h4>
                    <button @click="showPaymentModal = false" class="btn-close"></button>
                </div>

                <!-- Total Display -->
                <div class="bg-primary text-white rounded-3 p-3 text-center mb-4">
                    <div class="small mb-1 opacity-75">Total Tagihan</div>
                    <div class="fw-black" style="font-size: 28px;">{{ formatCurrency(total) }}</div>
                </div>

                <!-- Quick Cash Buttons -->
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary mb-2">Bayar Cepat</label>
                    <div class="d-flex gap-2 flex-wrap">
                        <button v-for="quick in quickCashOptions" :key="quick" @click="amountTendered = quick"
                            :class="amountTendered === quick ? 'btn-primary' : 'btn-outline-secondary'"
                            class="btn btn-sm rounded-pill px-3 fw-bold">
                            {{ formatCurrency(quick) }}
                        </button>
                    </div>
                </div>

                <!-- Cash Input -->
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Uang Diterima</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0 fw-bold">Rp</span>
                        <input v-model="displayAmountTendered" type="text" inputmode="numeric"
                            class="form-control border-0 bg-light fw-bold fs-5" placeholder="0">
                    </div>
                </div>

                <!-- Change Display -->
                <div class="rounded-3 p-3 mb-4 text-center"
                    :style="changeAmount >= 0 ? 'background: #dcfce7; border: 2px solid #86efac;' : 'background: #fee2e2; border: 2px solid #fca5a5;'">
                    <div class="small mb-2 fw-bold text-uppercase"
                        :style="changeAmount >= 0 ? 'color: #15803d;' : 'color: #dc2626;'">
                        {{ changeAmount >= 0 ? '💵 Kembalian' : '⚠️ Kurang Bayar' }}
                    </div>
                    <div class="fw-black"
                        :style="changeAmount >= 0 ? 'color: #16a34a; font-size: 28px;' : 'color: #dc2626; font-size: 28px;'">
                        {{ formatCurrency(Math.abs(changeAmount)) }}
                    </div>
                </div>

                <!-- Payment Type -->
                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Metode Pembayaran</label>
                    <div class="d-flex gap-2">
                        <button @click="paymentMethod = 'cash'"
                            :class="paymentMethod === 'cash' ? 'btn-primary' : 'btn-outline-secondary'"
                            class="btn btn-sm rounded-pill px-3 fw-bold flex-grow-1">
                            💵 Tunai
                        </button>
                        <button @click="paymentMethod = 'qris'"
                            :class="paymentMethod === 'qris' ? 'btn-primary' : 'btn-outline-secondary'"
                            class="btn btn-sm rounded-pill px-3 fw-bold flex-grow-1">
                            📲 QRIS
                        </button>
                        <button @click="paymentMethod = 'transfer'"
                            :class="paymentMethod === 'transfer' ? 'btn-primary' : 'btn-outline-secondary'"
                            class="btn btn-sm rounded-pill px-3 fw-bold flex-grow-1">
                            🏦 Transfer
                        </button>
                    </div>
                </div>

                <!-- Loyalty Points Section -->
                <div class="mb-4" v-if="customerPhone">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label small fw-bold text-secondary mb-0"><i
                                class="fas fa-crown text-warning me-1"></i> Membership / Poin</label>
                        <button @click="checkPoints" :disabled="isLoadingPoints"
                            class="btn btn-sm btn-warning fw-bold py-0 shadow-sm rounded-pill text-dark"
                            style="font-size: 11px;">
                            <i v-if="isLoadingPoints" class="fas fa-spinner fa-spin me-1"></i>
                            <i v-else class="fas fa-sync-alt me-1"></i>
                            {{ isLoadingPoints ? 'Mengecek...' : 'Cek Poin' }}
                        </button>
                    </div>

                    <div v-if="customerPoints > 0"
                        class="membership-card p-3 rounded-4 shadow-sm position-relative overflow-hidden mb-2"
                        style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white; border: 1px solid #334155;">
                        <!-- Background Decoration -->
                        <div class="position-absolute" style="right: -20px; top: -20px; opacity: 0.1;">
                            <i class="fas fa-gem" style="font-size: 100px;"></i>
                        </div>

                        <div class="position-relative z-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-uppercase"
                                    style="font-size: 10px; letter-spacing: 1px; color: #94a3b8;">Saldo
                                    Poin Anda</span>
                                <span class="badge bg-warning text-dark fw-bold rounded-pill"
                                    style="font-size: 10px;"><i class="fas fa-star me-1"></i> Premium</span>
                            </div>

                            <div class="d-flex align-items-baseline gap-2 mb-3">
                                <span class="fw-black text-warning" style="font-size: 24px;">{{ customerPoints }}</span>
                                <span class="fw-medium" style="font-size: 14px;">Pts</span>
                                <span class="ms-auto fw-bold text-success"
                                    style="font-size: 14px; background: rgba(34,197,94,0.2); padding: 2px 8px; border-radius: 6px; border: 1px solid rgba(34,197,94,0.3);">~
                                    {{ formatCurrency(pointsDiscountValue) }}</span>
                            </div>

                            <div class="p-2 rounded-3"
                                style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);">
                                <label class="d-block text-white-50 mb-1" style="font-size: 10px;">Gunakan Poin untuk
                                    Diskon</label>
                                <div class="input-group input-group-sm">
                                    <span
                                        class="input-group-text bg-dark border-secondary text-white-50 border-end-0"><i
                                            class="fas fa-coins text-warning"></i></span>
                                    <input v-model.number="pointsRedeemed" type="number"
                                        class="form-control bg-dark border-secondary text-white fw-bold border-start-0 border-end-0"
                                        min="0" :max="customerPoints" placeholder="0">
                                    <span class="input-group-text bg-dark border-secondary text-white-50">Pts</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="pointDiscountAmount > 0"
                        class="alert alert-success py-2 px-3 border-0 rounded-3 shadow-sm d-flex justify-content-between align-items-center mb-0"
                        style="animation: fadeIn 0.3s ease-in-out;">
                        <span class="fw-bold" style="font-size: 12px;"><i class="fas fa-check-circle me-1"></i> Diskon
                            Aktif</span>
                        <span class="fw-black fs-6">-{{ formatCurrency(pointDiscountAmount) }}</span>
                    </div>
                </div>

                <!-- Customer Info for non-cash -->
                <div v-if="paymentMethod !== 'cash'" class="mb-3">
                    <label class="form-label small fw-bold text-secondary">No. Telp Pelanggan (Opsional)</label>
                    <input v-model="customerPhone" type="text" class="form-control bg-light border-0"
                        placeholder="081234567890" />
                </div>

                <button @click="processCheckout"
                    :disabled="isProcessing || (paymentMethod === 'cash' && amountTendered < total)"
                    class="btn btn-primary btn-lg w-100 fw-bold rounded-3 d-flex justify-content-center align-items-center gap-2 checkout-btn">
                    <span v-if="isProcessing" class="spinner-border spinner-border-sm"></span>
                    {{ isProcessing ? 'Memproses...' : `Konfirmasi Bayar` }}
                    <svg v-if="!isProcessing" width="20" height="20" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- EDIT ITEM MODAL                            -->
        <!-- ========================================== -->
        <div v-if="showEditItemModal" class="modal-backdrop-custom" @click.self="showEditItemModal = false">
            <div class="payment-modal shadow-lg" style="max-width: 320px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Edit Item</h5>
                    <button @click="showEditItemModal = false" class="btn-close"></button>
                </div>

                <div class="fw-bold mb-1">{{ editingItem?.name }}</div>
                <div class="text-muted small mb-3">Harga Asli: {{ formatCurrency(editingItem?.original_price) }}</div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Kuantitas</label>
                    <input v-model.number="editingItem.qty" type="number" min="1"
                        class="form-control bg-light border-0">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Diskon per Item</label>
                    <div class="d-flex gap-2 mb-2">
                        <button @click="editingItemDiscountType = 'fixed'"
                            :class="editingItemDiscountType === 'fixed' ? 'btn-primary' : 'btn-outline-secondary'"
                            class="btn btn-sm w-50">Nominal (Rp)</button>
                        <button @click="editingItemDiscountType = 'percent'"
                            :class="editingItemDiscountType === 'percent' ? 'btn-primary' : 'btn-outline-secondary'"
                            class="btn btn-sm w-50">Persen (%)</button>
                    </div>
                    <input v-model.number="editingItemDiscountValue" type="number" min="0"
                        class="form-control bg-light border-0" placeholder="0">
                </div>

                <div class="mb-3 pt-2 border-top">
                    <label class="form-label small fw-bold text-muted mb-1">Catatan Item (Opsional)</label>
                    <input v-model="editingItemNote" type="text" class="form-control bg-light border-0"
                        placeholder="Contoh: Dibungkus / Tidak pedas">
                </div>

                <div class="d-flex justify-content-between mb-3 pt-2 border-top">
                    <span class="small fw-bold">Harga Akhir:</span>
                    <span class="fw-bold text-primary">{{ formatCurrency(calculatedEditItemPrice) }}</span>
                </div>

                <div class="d-flex gap-2">
                    <button @click="saveEditedItem" class="btn btn-primary w-100 fw-bold">Simpan</button>
                    <button @click="removeEditedItem" class="btn btn-danger px-3"><svg width="18" height="18"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                            </path>
                        </svg></button>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- DRAFTS QUEUE MODAL                         -->
        <!-- ========================================== -->
        <div v-if="showDraftsModal" class="modal-backdrop-custom" @click.self="showDraftsModal = false">
            <div class="payment-modal shadow-lg">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold mb-0">🗂 Daftar Antrean (Hold)</h4>
                    <button @click="showDraftsModal = false" class="btn-close"></button>
                </div>

                <div v-if="isLoadingDrafts" class="text-center py-4 text-muted">
                    <div class="spinner-border spinner-border-sm me-2"></div>Loading...
                </div>
                <div v-else-if="drafts.length === 0" class="text-center py-5 text-muted">
                    <svg width="40" height="40" class="mb-3 opacity-25" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4">
                        </path>
                    </svg>
                    <p>Belum ada pesanan yang tersimpan.</p>
                </div>
                <div v-else class="d-flex flex-column gap-2 overflow-auto" style="max-height: 400px;">
                    <div v-for="draft in drafts" :key="draft.id"
                        class="border rounded-3 p-3 d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="fw-bold text-dark" style="font-size:14px;">
                                {{ draft.customer_name || 'Pelanggan' }}
                                <span v-if="draft.table_number && draft.table_number !== '-'"
                                    class="badge bg-secondary ms-1 px-2 py-1" style="font-size:10px;">Meja {{
                                    draft.table_number
                                    }}</span>
                                <span v-if="draft.order_channel === 'e_menu'" class="badge bg-danger ms-1 px-2 py-1"
                                    style="font-size:10px;"><i class="ti ti-device-mobile"></i> E-Menu</span>
                                <span class="text-muted fw-normal ms-2" style="font-size:11px;">{{ draft.created_at
                                    }}</span>
                            </div>
                            <div class="d-flex flex-wrap gap-1 mt-1">
                                <span v-for="item in draft.items" :key="item.id" class="badge bg-light text-dark border"
                                    style="font-size:10px;">{{ item.qty }}x {{ item.name }}</span>
                            </div>
                            <div class="fw-black text-primary mt-1" style="font-size:15px;">{{
                                formatCurrency(draft.total) }}
                            </div>
                        </div>
                        <div class="d-flex flex-column gap-1 ms-2">
                            <button @click="loadDraftToCart(draft)"
                                class="btn btn-primary btn-sm rounded-pill px-3 fw-bold">Panggil</button>
                            <button @click="deleteDraft(draft.id)"
                                class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold">Hapus</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TABLES MODAL                               -->
        <!-- ========================================== -->
        <div v-if="showTablesModal" class="modal-backdrop-custom" @click.self="showTablesModal = false">
            <div class="payment-modal shadow-lg" style="max-width: 500px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold mb-0">Pilih Meja</h4>
                    <button @click="showTablesModal = false" class="btn-close"></button>
                </div>

                <div v-if="tables.length === 0" class="text-center py-4 text-muted">
                    <p>Belum ada data meja. Silakan tambahkan di pengaturan POS.</p>
                </div>
                <div v-else class="row g-2">
                    <div v-for="table in tables" :key="table.id" class="col-4 col-sm-3">
                        <div @click="selectTable(table)"
                            class="border rounded-3 p-3 text-center cursor-pointer transition-all" :class="{
                                'bg-success text-white border-success': table.status === 'available' && tableNumber !== table.name,
                                'bg-danger text-white border-danger': table.status === 'occupied' && tableNumber !== table.name,
                                'bg-warning text-dark border-warning fw-black': table.status === 'billing' && tableNumber !== table.name,
                                'bg-primary text-white border-primary fw-black border-3': tableNumber === table.name
                            }" style="cursor:pointer;">
                            <h5 class="mb-0 fw-bold">{{ table.name }}</h5>
                            <small v-if="table.status === 'available'"
                                style="font-size:10px; opacity:0.8;">Kosong</small>
                            <small v-else-if="table.status === 'occupied'"
                                style="font-size:10px; opacity:0.8;">Terisi</small>
                            <small v-else-if="table.status === 'billing'"
                                style="font-size:10px; opacity:0.8;">Bayar</small>

                            <div v-if="table.status !== 'available'" class="mt-2">
                                <button type="button" @click.stop="updateTableStatus(table.name, 'available')"
                                    class="btn btn-sm btn-light py-0 px-2" style="font-size: 10px; border-radius: 4px;">
                                    Kosongkan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-3 text-center">
                    <button @click="showTablesModal = false" class="btn btn-secondary px-4 fw-bold">Tutup</button>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- ADDONS MODAL                               -->
        <!-- ========================================== -->
        <div v-if="showAddonsModal" class="modal-backdrop-custom" @click.self="showAddonsModal = false">
            <div class="payment-modal shadow-lg" style="max-width: 400px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">{{ t.addons_title }}</h5>
                    <button @click="showAddonsModal = false" class="btn-close"></button>
                </div>

                <div class="fw-bold mb-3 fs-5">{{ activeProductForAddons?.name }}</div>

                <div class="d-flex flex-column gap-2 mb-4" style="max-height: 300px; overflow-y: auto;">
                    <label v-for="addon in activeProductForAddons?.addons" :key="addon.id"
                        class="d-flex justify-content-between align-items-center p-2 border rounded-3 cursor-pointer"
                        :class="{ 'bg-light border-primary': selectedAddons.includes(addon.id) }">
                        <div class="d-flex align-items-center gap-2">
                            <input type="checkbox" :value="addon.id" v-model="selectedAddons"
                                class="form-check-input mt-0" style="width: 18px; height: 18px;">
                            <span class="fw-bold">{{ addon.name }}</span>
                        </div>
                        <span class="fw-black text-primary">+{{ formatCurrency(addon.price) }}</span>
                    </label>
                </div>

                <div class="d-flex gap-2">
                    <button @click="confirmAddonsAndAddToCart"
                        class="btn btn-primary flex-grow-1 fw-bold py-2 rounded-3">
                        {{ t.addons_confirm }}
                    </button>
                    <button @click="addWithoutAddons" class="btn btn-outline-secondary fw-bold py-2 rounded-3"
                        style="white-space:nowrap;">
                        {{ t.addons_skip }}
                    </button>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- SPLIT BILL MODAL                           -->
        <!-- ========================================== -->
        <div v-if="showSplitBillModal" class="modal-backdrop-custom" @click.self="showSplitBillModal = false">
            <div class="payment-modal shadow-lg" style="max-width: 520px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">✂️ {{ t.split_bill_title }}</h5>
                    <button @click="showSplitBillModal = false" class="btn-close"></button>
                </div>
                <p class="text-muted small mb-3">{{ t.split_bill_desc }}</p>

                <div class="row g-3">
                    <!-- Bill A (Main) -->
                    <div class="col-6">
                        <div class="border rounded-3 p-2 h-100"
                            style="background: #f0fdf4; border-color: #86efac !important;">
                            <div class="fw-bold text-success mb-2 text-center" style="font-size:13px;">{{ t.split_bill_a
                                }}
                            </div>
                            <div class="d-flex flex-column gap-1" style="max-height: 260px; overflow-y: auto;">
                                <div v-for="(item, idx) in splitBillA" :key="'a-' + idx"
                                    class="d-flex justify-content-between align-items-center bg-white p-2 rounded-2 shadow-sm"
                                    style="font-size:12px;">
                                    <div class="flex-grow-1 pe-1">
                                        <div class="fw-bold">{{ item.name }}</div>
                                        <div class="text-muted">{{ item.qty }}x {{ formatCurrency(item.price) }}</div>
                                    </div>
                                    <button @click="moveItemToBillB(idx)"
                                        class="btn btn-sm btn-outline-danger rounded-circle p-0 d-flex align-items-center justify-content-center"
                                        style="width:24px;height:24px;" :title="t.split_move_right">
                                        <svg width="12" height="12" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="border-top mt-2 pt-2 text-center fw-black text-success" style="font-size:14px;">
                                {{
                                formatCurrency(splitBillATotal) }}</div>
                        </div>
                    </div>

                    <!-- Bill B (Split) -->
                    <div class="col-6">
                        <div class="border rounded-3 p-2 h-100"
                            style="background: #fdf2f8; border-color: #f9a8d4 !important;">
                            <div class="fw-bold text-danger mb-2 text-center" style="font-size:13px;">{{ t.split_bill_b
                                }}</div>
                            <div class="d-flex flex-column gap-1" style="max-height: 260px; overflow-y: auto;">
                                <div v-for="(item, idx) in splitBillB" :key="'b-' + idx"
                                    class="d-flex justify-content-between align-items-center bg-white p-2 rounded-2 shadow-sm"
                                    style="font-size:12px;">
                                    <button @click="moveItemToBillA(idx)"
                                        class="btn btn-sm btn-outline-success rounded-circle p-0 d-flex align-items-center justify-content-center"
                                        style="width:24px;height:24px;" :title="t.split_move_left">
                                        <svg width="12" height="12" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                        </svg>
                                    </button>
                                    <div class="flex-grow-1 ps-1 text-end">
                                        <div class="fw-bold">{{ item.name }}</div>
                                        <div class="text-muted">{{ item.qty }}x {{ formatCurrency(item.price) }}</div>
                                    </div>
                                </div>
                                <div v-if="splitBillB.length === 0" class="text-muted text-center py-4"
                                    style="font-size:11px;">
                                    {{ t.split_bill_empty }}</div>
                            </div>
                            <div class="border-top mt-2 pt-2 text-center fw-black text-danger" style="font-size:14px;">
                                {{
                                formatCurrency(splitBillBTotal) }}</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button @click="showSplitBillModal = false"
                        class="btn btn-outline-secondary flex-grow-1 fw-bold py-2 rounded-3">{{ t.cancel }}</button>
                    <button @click="confirmSplitBill" :disabled="splitBillB.length === 0"
                        class="btn btn-primary flex-grow-1 fw-bold py-2 rounded-3">{{ t.split_bill_confirm }}</button>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- HISTORY / RETUR MODAL                      -->
        <!-- ========================================== -->
        <div v-if="showHistoryModal" class="modal-backdrop-custom" @click.self="showHistoryModal = false">
            <div class="history-modal shadow-lg">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold mb-0">Riwayat Transaksi</h4>
                    <button @click="showHistoryModal = false" class="btn-close"></button>
                </div>

                <!-- Session Stats -->
                <div class="d-flex gap-3 mb-3">
                    <div class="rounded-3 p-3 flex-grow-1 text-center" style="background-color: #e7f1ff;">
                        <div class="fw-black" style="font-size: 18px; color: #0c63e4;">{{ historyData.length }}</div>
                        <small class="text-muted">Transaksi</small>
                    </div>
                    <div class="rounded-3 p-3 flex-grow-1 text-center" style="background-color: #d1e7dd;">
                        <div class="fw-black" style="font-size: 18px; color: #0f5132;">{{
                            formatCurrency(historyData.filter(t =>
                                t.status === 'checked_out').reduce((s,t) => s + Number(t.total), 0)) }}</div>
                        <small class="text-muted">Total Penjualan</small>
                    </div>
                </div>

                <div v-if="isLoadingHistory" class="text-center py-4 text-muted">
                    <div class="spinner-border spinner-border-sm me-2"></div>Loading...
                </div>
                <div v-else-if="historyData.length === 0" class="text-center py-5 text-muted">
                    <p>Belum ada transaksi di sesi ini.</p>
                </div>
                <div v-else class="d-flex flex-column gap-2 overflow-auto" style="max-height: 420px;">
                    <div v-for="trx in historyData" :key="trx.id" class="border rounded-3 p-3 bg-light">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <span class="fw-bold text-dark" style="font-size: 14px;">#{{ trx.id }}</span>
                                <span v-if="trx.customer_name" class="text-muted ms-2" style="font-size: 12px;">{{
                                    trx.customer_name }}</span>
                                <div class="text-muted" style="font-size: 11px;">{{ trx.created_at }} &bull; {{
                                    paymentMethodLabel(trx.payment_method) }}</div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-black"
                                    :class="trx.status === 'refunded' ? 'text-danger' : 'text-primary'"
                                    style="font-size: 15px;">{{ formatCurrency(trx.total) }}</span>
                                <span :class="trx.status === 'refunded' ? 'badge bg-danger' : 'badge bg-success'"
                                    style="font-size: 10px;">
                                    {{ trx.status === 'refunded' ? 'RETUR' : 'LUNAS' }}
                                </span>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-1 mb-2">
                            <span v-for="item in trx.items" :key="item.id" class="badge bg-white text-dark border"
                                style="font-size: 10px;">
                                {{ item.qty }}x {{ item.name || '#' + item.id }}
                            </span>
                        </div>
                        <div class="d-flex gap-2">
                            <button v-if="trx.status !== 'refunded'" @click="processRefund(trx)"
                                class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold">
                                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    class="me-1">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                </svg>
                                Retur
                            </button>
                            <button @click="reprintTransaction(trx)"
                                class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold">
                                🖨️ Cetak Ulang
                            </button>
                            <button v-if="trx.status !== 'refunded'" onclick="window.sendWaReceipt(this.dataset.trx)"
                                :data-trx="JSON.stringify(trx)"
                                class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold">
                                <svg width="12" height="12" fill="currentColor" viewBox="0 0 24 24" class="me-1">
                                    <path
                                        d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.082 19.165c-1.03-.001-2.035-.266-2.917-.745l-4.104 1.08 1.1-3.992c-.534-.912-.816-1.96-.816-3.048-.001-3.905 3.178-7.085 7.085-7.085 3.903.001 7.082 3.18 7.082 7.084-.002 3.905-3.18 7.085-7.082 7.086z" />
                                </svg>
                                Struk WA
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- RECEIPT TEMPLATE (PRINT ONLY)              -->
        <!-- ========================================== -->
        <div class="print-receipt d-none d-print-block" :class="receiptTemplateClass">
            <div v-if="lastTransaction" class="receipt-content">
                <div class="text-center mb-3">
                    <div v-if="posSettings?.store_logo" class="mb-2">
                        <img :src="'/storage/' + posSettings.store_logo" class="receipt-logo-print" />
                    </div>
                    <h5 class="fw-bold mb-1">{{ posSettings?.store_name || registerData?.name || 'Terminal Kasir' }}
                    </h5>
                    <div v-if="posSettings?.store_address" class="store-address">{{ posSettings.store_address }}</div>
                    <div class="receipt-meta mt-1">Tanggal: {{ formatTime(lastTransaction.date) }}</div>
                    <div class="receipt-meta">Kasir: {{ cashierName }}</div>
                    <div v-if="lastTransaction.customer_name" style="font-size: 11px;">Plg: {{
                        lastTransaction.customer_name }}
                    </div>

                    <!-- F&B Mode Additions -->
                    <div v-if="lastTransaction.table_number" class="mt-2 mb-1">
                        <div class="fw-black border border-dark rounded d-inline-block px-3 py-1"
                            style="font-size: 20px;">Meja:
                            {{ lastTransaction.table_number }}</div>
                    </div>
                    <div v-if="lastTransaction.order_channel && lastTransaction.order_channel !== 'dine_in'"
                        class="fw-bold text-uppercase mt-1" style="font-size: 14px;">
                        [{{ lastTransaction.order_channel }}]
                    </div>
                    <div v-if="lastTransaction.order_notes" class="text-start mt-2 p-1 border border-dark"
                        style="font-size: 11px; border-style: dashed !important;">
                        <span class="fw-bold">Catatan:</span> {{ lastTransaction.order_notes }}
                    </div>
                </div>

                <div class="border-top border-bottom border-dark py-2 mb-2"
                    style="border-style: dashed !important; border-width: 1px !important;">
                    <div v-for="(item, idx) in lastTransaction.items" :key="idx"
                        class="d-flex justify-content-between mb-1" style="font-size: 11px;">
                        <div style="flex: 1; padding-right: 10px;">
                            <div class="fw-bold">
                                <span v-if="item.is_promo" class="text-success">[GRATIS] </span>
                                {{ item.name }}
                            </div>
                            <div class="text-muted">
                                {{ item.qty }} x <span v-if="!isKitchenPrint">{{ formatCurrency(item.price) }}</span>
                                <span v-if="item.is_promo && item.promo_label" style="font-size: 9px; display: block;"
                                    class="text-success">{{ item.promo_label }}</span>
                            </div>
                            <!-- Show selected addons -->
                            <div v-if="item.selected_addons && item.selected_addons.length > 0" class="mt-1"
                                style="font-size:9px;">
                                <div v-for="addon in item.selected_addons" :key="addon.id">
                                    + {{ addon.name }}<span v-if="!isKitchenPrint"> ({{ formatCurrency(addon.price)
                                        }})</span>
                                </div>
                            </div>
                            <!-- Show item notes if any -->
                            <div v-if="item.note && !(item.selected_addons && item.selected_addons.length > 0)"
                                class="fst-italic mt-1" style="font-size:10px;">
                                Catatan: {{ item.note }}
                            </div>
                        </div>
                        <div v-if="!isKitchenPrint" class="text-end fw-bold align-self-end">{{ formatCurrency(item.qty *
                            item.price) }}</div>
                    </div>
                </div>

                <!-- Hide totals section for Kitchen Print -->
                <template v-if="!isKitchenPrint">
                    <div class="d-flex justify-content-between" style="font-size: 11px;">
                        <span>Subtotal</span>
                        <span>{{ formatCurrency(lastTransaction.subtotal) }}</span>
                    </div>
                    <div v-if="lastTransaction.discount_amount > 0" class="d-flex justify-content-between text-dark"
                        style="font-size: 11px;">
                        <span>Diskon</span>
                        <span>-{{ formatCurrency(lastTransaction.discount_amount) }}</span>
                    </div>
                    <div class="d-flex justify-content-between" style="font-size: 11px;">
                        <span>Pajak</span>
                        <span>{{ formatCurrency(lastTransaction.tax) }}</span>
                    </div>
                    <div v-if="lastTransaction.service_charge > 0" class="d-flex justify-content-between"
                        style="font-size: 11px;">
                        <span>Biaya Layanan</span>
                        <span>{{ formatCurrency(lastTransaction.service_charge) }}</span>
                    </div>

                    <div class="border-top border-dark my-2 pt-1"
                        style="border-style: dashed !important; border-width: 1px !important;">
                        <div class="d-flex justify-content-between fw-bold mb-1" style="font-size: 13px;">
                            <span>TOTAL</span>
                            <span>{{ formatCurrency(lastTransaction.total) }}</span>
                        </div>
                        <div class="d-flex justify-content-between" style="font-size: 11px;">
                            <span>Tunai (Diterima)</span>
                            <span>{{ formatCurrency(lastTransaction.amount_tendered) }}</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold mt-1" style="font-size: 11px;">
                            <span>KEMBALI</span>
                            <span>{{ formatCurrency(lastTransaction.change_amount) }}</span>
                        </div>
                    </div>
                </template>

                <div class="text-center mt-4 receipt-footer-text">
                    <div class="fw-bold mb-1">{{ posSettings?.receipt_footer || 'Terima kasih atas kunjungan Anda!' }}
                    </div>
                </div>
            </div>

            <!-- Z-Report Template -->
            <div v-if="zReportData" class="receipt-content">
                <div class="text-center mb-3">
                    <h5 class="fw-bold mb-1">Z-REPORT (SHIFT)</h5>
                    <div class="receipt-meta mt-1">Ditutup: {{ formatTime(zReportData.closed_at) }}</div>
                    <div class="receipt-meta">Kasir: {{ zReportData.cashier_name }}</div>
                </div>

                <div class="border-top border-bottom border-dark py-2 mb-2"
                    style="border-style: dashed !important; border-width: 1px !important;">
                    <div class="d-flex justify-content-between mb-1" style="font-size: 11px;">
                        <span>Saldo Awal</span>
                        <span class="fw-bold">{{ formatCurrency(zReportData.opening_amount) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1" style="font-size: 11px;">
                        <span>+ Penjualan Tunai</span>
                        <span class="fw-bold">{{ formatCurrency(zReportData.cash_sales) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1" style="font-size: 11px;">
                        <span>+ Penjualan QRIS</span>
                        <span class="fw-bold">{{ formatCurrency(zReportData.qris_sales) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1" style="font-size: 11px;">
                        <span>+ Penjualan Transfer</span>
                        <span class="fw-bold">{{ formatCurrency(zReportData.transfer_sales) }}</span>
                    </div>
                </div>

                <div class="d-flex justify-content-between fw-bold mb-2" style="font-size: 13px;">
                    <span>TOTAL PENJUALAN</span>
                    <span>{{ formatCurrency(zReportData.total_sales) }}</span>
                </div>

                <div class="border-top border-dark my-2 pt-2"
                    style="border-style: dashed !important; border-width: 1px !important;">
                    <div class="d-flex justify-content-between mb-1" style="font-size: 11px;">
                        <span>Tunai Seharusnya di Laci</span>
                        <span class="fw-bold">{{ formatCurrency(zReportData.expected_cash) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1" style="font-size: 11px;">
                        <span>Tunai Aktual (Input)</span>
                        <span class="fw-bold">{{ formatCurrency(zReportData.actual_cash) }}</span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold mt-1" style="font-size: 11px;">
                        <span>SELISIH</span>
                        <span>{{ formatCurrency(zReportData.actual_cash - zReportData.expected_cash) }}</span>
                    </div>
                </div>

                <div class="text-center mt-4 receipt-footer-text">
                    <div class="fw-bold mb-1">Pemeriksa: ______________</div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- VIEW SETTINGS MODAL                        -->
        <!-- ========================================== -->
        <div v-if="showViewSettingsModal" class="modal-backdrop-custom" @click.self="showViewSettingsModal = false">
            <div class="payment-modal shadow-lg"
                :class="viewPrefs.mode === 'dark' ? 'bg-dark text-white border border-secondary' : 'bg-white'"
                style="max-width: 400px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Pengaturan Tampilan</h5>
                    <button @click="showViewSettingsModal = false" class="btn-close"
                        :class="viewPrefs.mode === 'dark' ? 'btn-close-white' : ''"></button>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Mode Tema</label>
                    <div class="d-flex gap-2">
                        <button class="btn flex-grow-1"
                            :class="viewPrefs.mode === 'light' ? 'btn-primary' : 'btn-outline-secondary'"
                            @click="viewPrefs.mode = 'light'">Terang</button>
                        <button class="btn flex-grow-1"
                            :class="viewPrefs.mode === 'dark' ? 'btn-primary' : 'btn-outline-secondary'"
                            @click="viewPrefs.mode = 'dark'">Gelap</button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Tata Letak Produk</label>
                    <div class="d-flex gap-2">
                        <button class="btn flex-grow-1" style="font-size: 12px;"
                            :class="viewPrefs.layout === 'grid' ? 'btn-primary fw-bold' : 'btn-outline-secondary'"
                            @click="viewPrefs.layout = 'grid'">Grid (Kotak)</button>
                        <button class="btn flex-grow-1" style="font-size: 12px;"
                            :class="viewPrefs.layout === 'list' ? 'btn-primary fw-bold' : 'btn-outline-secondary'"
                            @click="viewPrefs.layout = 'list'">List (Baris)</button>
                        <button class="btn flex-grow-1" style="font-size: 12px;"
                            :class="viewPrefs.layout === 'table' ? 'btn-primary fw-bold' : 'btn-outline-secondary'"
                            @click="viewPrefs.layout = 'table'">Tabel</button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Ukuran Kartu Produk</label>
                    <select v-model="viewPrefs.size" class="form-select"
                        :class="viewPrefs.mode === 'dark' ? 'bg-dark text-white border-secondary' : ''">
                        <option value="large">Besar (Default)</option>
                        <option value="medium">Sedang</option>
                        <option value="compact">Kecil (Compact)</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Warna Aksen</label>
                    <div class="d-flex gap-2">
                        <button class="btn rounded-circle p-0" style="width: 32px; height: 32px; background: #3b82f6;"
                            :style="{ border: viewPrefs.color === 'blue' ? '3px solid #fff' : 'none', boxShadow: viewPrefs.color === 'blue' ? '0 0 0 2px #3b82f6' : '' }"
                            @click="viewPrefs.color = 'blue'"></button>
                        <button class="btn rounded-circle p-0" style="width: 32px; height: 32px; background: #8b5cf6;"
                            :style="{ border: viewPrefs.color === 'purple' ? '3px solid #fff' : 'none', boxShadow: viewPrefs.color === 'purple' ? '0 0 0 2px #8b5cf6' : '' }"
                            @click="viewPrefs.color = 'purple'"></button>
                        <button class="btn rounded-circle p-0" style="width: 32px; height: 32px; background: #10b981;"
                            :style="{ border: viewPrefs.color === 'green' ? '3px solid #fff' : 'none', boxShadow: viewPrefs.color === 'green' ? '0 0 0 2px #10b981' : '' }"
                            @click="viewPrefs.color = 'green'"></button>
                        <button class="btn rounded-circle p-0" style="width: 32px; height: 32px; background: #ef4444;"
                            :style="{ border: viewPrefs.color === 'red' ? '3px solid #fff' : 'none', boxShadow: viewPrefs.color === 'red' ? '0 0 0 2px #ef4444' : '' }"
                            @click="viewPrefs.color = 'red'"></button>
                        <button class="btn rounded-circle p-0" style="width: 32px; height: 32px; background: #f97316;"
                            :style="{ border: viewPrefs.color === 'orange' ? '3px solid #fff' : 'none', boxShadow: viewPrefs.color === 'orange' ? '0 0 0 2px #f97316' : '' }"
                            @click="viewPrefs.color = 'orange'"></button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue';
import axios from 'axios';
import { usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';

// Injected props from PosController
const page = usePage();
const registerData = page.props.register || {};
const activeSessionProp = page.props.activeSession || null;
const initialProducts = page.props.initialProducts || [];
const posSettings = page.props.posSettings || {};
const activePromotions = page.props.activePromotions || [];
const tables = ref(page.props.tables || []);
const currentUser = page.props.auth?.user || {};

const showTablesModal = ref(false);

// View Settings State
const showViewSettingsModal = ref(false);
const viewPrefs = ref({
    mode: 'light',
    layout: 'grid',
    size: 'large',
    color: 'blue'
});

const channel = new BroadcastChannel('pos_display_channel');
let bc = null;

onMounted(() => {
    try {
        const savedPrefs = localStorage.getItem('pos_view_prefs');
        if (savedPrefs) {
            viewPrefs.value = { ...viewPrefs.value, ...JSON.parse(savedPrefs) };
        }
    } catch (e) { }
});

const toggleViewSetting = (key, value) => {
    viewPrefs.value[key] = value;
    localStorage.setItem('aiwhat_pos_view_prefs', JSON.stringify(viewPrefs.value));
};

const openCustomerDisplay = () => {
    window.open(`/pos/register/${registerData.token}/display`, 'CustomerDisplay', 'width=1024,height=768');
};

const openKitchenDisplay = () => {
    window.open(`/pos/register/${registerData.token}/kitchen`, 'KitchenDisplay', 'width=1024,height=768');
};

watch(viewPrefs, (newVal) => {
    localStorage.setItem('pos_view_prefs', JSON.stringify(newVal));
}, { deep: true });

const loadingUpsell = ref(false);
const aiUpsellMessage = ref('');
const showAddonsModal = ref(false);
const activeProductForAddons = ref(null);
const selectedAddons = ref([]);

const industryProfile = ref(registerData.ownerIndustryProfile || currentUser.industry_profile || localStorage.getItem('attendance_system_mode') || 'corporate');
const industrySubProfile = ref(registerData.ownerIndustrySubProfile || currentUser.industry_sub_profile || localStorage.getItem('industry_sub_profile') || '');

const receiptTemplateClass = computed(() => {
    return 'template-' + (posSettings.receipt_template || 'thermal_58mm');
});

// Session State
const sessionActive = ref(activeSessionProp !== null);
const sessionId = ref(activeSessionProp?.id || null);
const cashierName = ref(activeSessionProp?.cashier || '');

const isOpeningSession = ref(false);

const checkCustomerSync = async () => {
    if (!customerPhone.value || customerPhone.value.length < 8) return;

    try {
        const response = await axios.post('/pos/api/customer/check', {
            phone: customerPhone.value
        });

        if (response.data && response.data.customer) {
            const cust = response.data.customer;
            if (cust.name) customerName.value = cust.name;
            if (cust.greeting) customerGreeting.value = cust.greeting;
            if (cust.birthdate) {
                customerBirthdateConfirmed.value = true;
                const d = new Date(cust.birthdate);
                birthDate.value = d.getDate();
                birthMonth.value = d.getMonth() + 1;
                birthYear.value = d.getFullYear();

                // === Birthday Promo Check ===
                const today = new Date();
                const isBirthday = d.getDate() === today.getDate() && d.getMonth() === today.getMonth();
                if (isBirthday) {
                    const settings = posSettings;
                    const promoActive = settings?.birthday_promo_active;
                    const promoType = settings?.birthday_promo_type || 'percent';
                    const promoValue = parseFloat(settings?.birthday_promo_value) || 0;

                    const discountLabel = promoType === 'percent'
                        ? `Diskon ${promoValue}%`
                        : `Potongan Rp ${promoValue.toLocaleString('id-ID')}`;

                    const result = await Swal.fire({
                        title: `🎂 Selamat Ulang Tahun, ${cust.name || 'Pelanggan'}!`,
                        html: `<div style="font-size:16px; line-height:1.6;">
                            <p>Hari ini adalah hari ulang tahun pelanggan ini. 🎉</p>
                            ${promoActive && promoValue > 0
                                ? `<p class="fw-bold text-success" style="font-size:18px;">🎁 ${discountLabel} tersedia!</p>
                                   <p class="text-muted" style="font-size:13px;">Klik tombol di bawah untuk menerapkan diskon ke keranjang.</p>`
                                : '<p class="text-muted">Berikan ucapan dan kejutan spesial kepada pelanggan!</p>'
                            }
                        </div>`,
                        icon: 'info',
                        background: '#0f172a',
                        color: '#f8fafc',
                        iconColor: '#f59e0b',
                        showCancelButton: true,
                        confirmButtonColor: promoActive && promoValue > 0 ? '#10b981' : '#6366f1',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: promoActive && promoValue > 0 ? `🎁 Terapkan ${discountLabel}` : '✅ Oke, Mengerti!',
                        cancelButtonText: 'Lewati',
                        customClass: { popup: 'birthday-popup-swal' },
                        showClass: { popup: 'animate__animated animate__bounceIn' },
                        hideClass: { popup: 'animate__animated animate__bounceOut' }
                    });

                    if (result.isConfirmed && promoActive && promoValue > 0) {
                        if (promoType === 'percent') {
                            birthdayDiscount.value = { type: 'percent', value: promoValue, label: discountLabel };
                        } else {
                            birthdayDiscount.value = { type: 'fixed', value: promoValue, label: discountLabel };
                        }
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: `🎁 ${discountLabel} berhasil diterapkan!`,
                            showConfirmButton: false,
                            timer: 2500,
                            background: '#0f172a',
                            color: '#f8fafc'
                        });
                    }
                    // === End Birthday Promo Check ===
                }
            } else {
                customerBirthdateConfirmed.value = false;
            }
            Swal.fire({
                toast: true,
                position: 'bottom-start',
                icon: 'success',
                title: `Pelanggan: ${cust.name}`,
                showConfirmButton: false,
                timer: 2000
            });
        } else {
            customerBirthdateConfirmed.value = false;
        }
    } catch (e) {
        console.error('Customer lookup failed', e);
    }
};

const sessionForm = ref({
    register_token: registerData.token || '',
    cashier_name: '',
    opening_amount: 0,
    pin: ''
});

const displayOpeningAmount = computed({
    get() {
        return sessionForm.value.opening_amount ? sessionForm.value.opening_amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") : '';
    },
    set(val) {
        const num = parseInt(val.replace(/\D/g, ''), 10);
        sessionForm.value.opening_amount = isNaN(num) ? 0 : num;
    }
});

const openSession = async () => {
    isOpeningSession.value = true;
    try {
        const res = await axios.post('/pos/session/open', sessionForm.value);
        if (res.data.success) {
            sessionId.value = res.data.session_id;
            cashierName.value = res.data.cashier_name;
            sessionActive.value = true;
            Swal.fire({ icon: 'success', title: 'Sesi Dibuka', text: `Selamat bertugas, ${cashierName.value}!`, timer: 2000, showConfirmButton: false });
        }
    } catch (error) {
        Swal.fire({ icon: 'error', title: 'Gagal Membuka Sesi', text: error.response?.data?.message || 'Terjadi kesalahan' });
    } finally {
        isOpeningSession.value = false;
    }
};

const confirmCloseSession = async () => {
    const confirm = await Swal.fire({
        title: 'Tutup Sesi Kasir?',
        text: 'Anda yakin ingin menutup sesi kasir ini dan mencetak Z-Report?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Tutup Sesi',
        cancelButtonText: 'Batal'
    });

    if (!confirm.isConfirmed) return;

    try {
        Swal.fire({
            title: 'Menyiapkan Data Shift...',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });
        const summaryRes = await axios.get(`/pos/session/summary?session_id=${sessionId.value}`);
        const data = summaryRes.data.summary;

        Swal.fire({
            title: 'Tutup Shift (Z-Report)',
            html: `
                <div class="text-start mb-3" style="font-size: 14px;">
                    <div class="d-flex justify-content-between mb-1"><span>Saldo Awal:</span> <span class="fw-bold">${formatCurrency(data.opening_amount)}</span></div>
                    <div class="d-flex justify-content-between mb-1 text-success"><span>+ Penjualan Tunai:</span> <span class="fw-bold">${formatCurrency(data.cash_sales)}</span></div>
                    <div class="d-flex justify-content-between mb-1 text-primary"><span>+ Penjualan QRIS:</span> <span class="fw-bold">${formatCurrency(data.qris_sales)}</span></div>
                    <div class="d-flex justify-content-between mb-1 text-info"><span>+ Penjualan Transfer:</span> <span class="fw-bold">${formatCurrency(data.transfer_sales)}</span></div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2"><span>Total Penjualan:</span> <span class="fw-bold">${formatCurrency(data.total_sales)}</span></div>
                    <div class="d-flex justify-content-between p-2 bg-warning bg-opacity-10 rounded text-dark">
                        <span>Uang di Laci Seharusnya:</span> <span class="fw-black">${formatCurrency(data.expected_cash)}</span>
                    </div>
                </div>
                <div class="form-group text-start">
                    <label class="form-label small fw-bold">Uang Aktual di Laci (Rp)</label>
                    <input type="text" inputmode="numeric" id="swal-closing-amount" class="form-control fw-bold fs-5" value="${new Intl.NumberFormat('id-ID').format(data.expected_cash)}" oninput="this.value = this.value.replace(/[^0-9]/g, '').replace(/\\B(?=(\\d{3})+(?!\\d))/g, '.');">
                </div>
                <div class="form-group text-start mt-2">
                    <label class="form-label small fw-bold">Catatan (Opsional)</label>
                    <textarea id="swal-notes" class="form-control" rows="2" placeholder="Cth: Selisih laci Rp2000"></textarea>
                </div>
            `,
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Tutup Shift Sekarang',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                return {
                    closing_amount: document.getElementById('swal-closing-amount').value.replace(/\./g, ''),
                    notes: document.getElementById('swal-notes').value
                }
            }
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const res = await axios.post('/pos/session/close', {
                        session_id: sessionId.value,
                        closing_amount: result.value.closing_amount,
                        notes: result.value.notes
                    });
                    if (res.data.success) {
                        Swal.fire({
                            icon: 'success', title: 'Shift Ditutup',
                            html: `Sesi berhasil ditutup.<br>Total Penjualan: <b>${formatCurrency(res.data.total_sales)}</b>`,
                            showCancelButton: true,
                            confirmButtonText: '🖨️ Cetak Z-Report',
                            cancelButtonText: 'Tutup',
                            confirmButtonColor: '#3b82f6',
                            cancelButtonColor: '#94a3b8'
                        }).then((printResult) => {
                            if (printResult.isConfirmed) {
                                printZReport(data, result.value.closing_amount);
                                setTimeout(() => window.location.reload(), 500);
                            } else {
                                window.location.reload();
                            }
                        });
                    }
                } catch (error) {
                    Swal.fire('Error', error.response?.data?.message || 'Gagal menutup sesi', 'error');
                }
            }
        });
    } catch (error) {
        Swal.fire('Error', 'Gagal memuat ringkasan sesi.', 'error');
    }
};

// i18n Dictionary
const dictionary = {
    id: {
        search_placeholder: 'Cari produk / SKU / Barcode...',
        current_order: 'Pesanan',
        empty_cart: 'Keranjang kosong',
        checkout_btn: 'Bayar Sekarang',
        all_categories: 'Semua',
        checkout_success: 'Pembayaran Berhasil!',
        checkout_error: 'Gagal melakukan pembayaran',
        hold_btn: 'Simpan (Hold)',
        split_bill_btn: 'Split Bill',
        split_bill_title: 'Pisah Tagihan (Split Bill)',
        split_bill_desc: 'Pindahkan item ke Tagihan B. Tagihan B akan disimpan ke Antrean (Hold).',
        split_bill_a: '🅰️ Tagihan Utama',
        split_bill_b: '🅱️ Tagihan Pisahan',
        split_bill_empty: 'Pindahkan item ke sini →',
        split_bill_confirm: 'Konfirmasi Split',
        split_move_right: 'Pindahkan ke Bill B',
        split_move_left: 'Kembalikan ke Bill A',
        cancel: 'Batal',
        addons_title: 'Pilih Tambahan (Add-ons)',
        addons_confirm: 'Tambah ke Pesanan',
        addons_skip: 'Tanpa Tambahan',
        kitchen_ticket: 'Cetak Tiket Dapur',
        print_receipt: 'Cetak Struk',
        close_btn: 'Tutup',
        order_saved: 'Pesanan Disimpan!',
        order_saved_desc: 'Pelanggan masuk daftar antrean.',
        payment_success: 'Pembayaran Berhasil!',
        change_label: 'Kembalian',
        transaction_done: 'Transaksi selesai.'
    },
    en: {
        search_placeholder: 'Search product / SKU / Barcode...',
        current_order: 'Order',
        empty_cart: 'Cart is empty',
        checkout_btn: 'Checkout',
        all_categories: 'All',
        checkout_success: 'Checkout Successful!',
        checkout_error: 'Checkout failed',
        hold_btn: 'Hold Order',
        split_bill_btn: 'Split Bill',
        split_bill_title: 'Split Bill',
        split_bill_desc: 'Move items to Bill B. Bill B will be saved as a Draft (Hold).',
        split_bill_a: '🅰️ Main Bill',
        split_bill_b: '🅱️ Split Bill',
        split_bill_empty: 'Move items here →',
        split_bill_confirm: 'Confirm Split',
        split_move_right: 'Move to Bill B',
        split_move_left: 'Move back to Bill A',
        cancel: 'Cancel',
        addons_title: 'Choose Add-ons',
        addons_confirm: 'Add to Order',
        addons_skip: 'No Add-ons',
        kitchen_ticket: 'Print Kitchen Ticket',
        print_receipt: 'Print Receipt',
        close_btn: 'Close',
        order_saved: 'Order Saved!',
        order_saved_desc: 'Customer added to queue.',
        payment_success: 'Payment Successful!',
        change_label: 'Change',
        transaction_done: 'Transaction completed.'
    }
};
const currentLang = ref('id');
const customerGreeting = ref('');
const showBirthdateInput = ref(false);
const customerBirthdateConfirmed = ref(false);
const birthDate = ref('');
const birthMonth = ref('');
const birthYear = ref('');
const t = computed(() => dictionary[currentLang.value]);
const toggleLanguage = () => { currentLang.value = currentLang.value === 'id' ? 'en' : 'id'; };

const zReportData = ref(null);
const printZReport = (summary, actualCash) => {
    zReportData.value = {
        ...summary,
        actual_cash: actualCash,
        cashier_name: cashierName.value,
        closed_at: new Date().toISOString()
    };
    lastTransaction.value = null; // Hide the normal receipt

    setTimeout(() => {
        window.print();
    }, 200);
};

const categoryColors = {
    0: { active: 'background-color: #6366f1; color: white;', inactive: 'background-color: #e0e7ff; color: #4f46e5;' },
    1: { active: 'background-color: #f97316; color: white;', inactive: 'background-color: #ffedd5; color: #c2410c;' },
    2: { active: 'background-color: #10b981; color: white;', inactive: 'background-color: #d1fae5; color: #047857;' },
    3: { active: 'background-color: #ec4899; color: white;', inactive: 'background-color: #fce7f3; color: #be185d;' },
    4: { active: 'background-color: #06b6d4; color: white;', inactive: 'background-color: #cffafe; color: #0e7490;' },
};
const getCategoryStyle = (index, cat) => {
    const isActive = (activeCategory.value === cat) || (index === 0 && (activeCategory.value === t.value.all_categories));
    const colorObj = categoryColors[index % Object.keys(categoryColors).length];
    return isActive ? colorObj.active : colorObj.inactive;
};

// Products (include addons from backend)
const products = ref(initialProducts.map(p => ({
    id: p.id, name: p.name, sku: p.sku, category: p.category || 'Umum', price: parseFloat(p.price), stock: p.stock,
    addons: p.addons || [], image: p.image || null,
})));

const extractedCategories = [...new Set(initialProducts.map(p => p.category || 'Umum'))];
const categories = ref([t.value.all_categories, ...extractedCategories]);
const activeCategory = ref(t.value.all_categories);
const searchQuery = ref('');

const filteredProducts = computed(() => {
    let list = products.value;
    const catFilter = activeCategory.value;
    if (catFilter !== t.value.all_categories && catFilter !== 'All') {
        list = list.filter(p => p.category === catFilter);
    }
    if (searchQuery.value.trim()) {
        const q = searchQuery.value.toLowerCase();
        list = list.filter(p => p.name.toLowerCase().includes(q) || (p.sku && p.sku.toLowerCase().includes(q)));
    }
    return list;
});

// ===========================
// BARCODE SCANNER LOGIC
// ===========================
const barcodeBuffer = ref('');
const barcodeMode = ref(false);
let barcodeTimeout = null;

const handleKeydown = (e) => {
    if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;

    if (e.key === 'Enter') {
        if (barcodeBuffer.value.length >= 3) {
            const sku = barcodeBuffer.value.trim();
            const found = products.value.find(p => p.sku && p.sku.toLowerCase() === sku.toLowerCase());
            if (found) {
                addToCart(found);
                barcodeMode.value = true;
                setTimeout(() => { barcodeMode.value = false; }, 2000);
            } else {
                Swal.fire({ icon: 'warning', title: 'Produk Tidak Ditemukan', text: `Barcode/SKU "${sku}" tidak terdaftar.`, timer: 2000, showConfirmButton: false });
            }
        }
        barcodeBuffer.value = '';
        clearTimeout(barcodeTimeout);
        return;
    }

    if (e.key.length === 1) {
        barcodeBuffer.value += e.key;
        clearTimeout(barcodeTimeout);
        barcodeTimeout = setTimeout(() => { barcodeBuffer.value = ''; }, 150);
    }
};

// Inject dynamic @page CSS for print based on template
const printReceipt = () => {
    isKitchenPrint.value = false;
    triggerPrint();
};

const printKitchenTicket = () => {
    isKitchenPrint.value = true;
    triggerPrint();
};

const triggerPrint = () => {
    // Remove any existing dynamic print style
    const existingStyle = document.getElementById('pos-print-style');
    if (existingStyle) existingStyle.remove();

    const template = posSettings?.receipt_template || 'thermal_58mm';
    let pageSize = '58mm auto';
    let pageMargin = '0';
    if (template === 'thermal_80mm') { pageSize = '80mm auto'; pageMargin = '0'; }
    if (template === 'invoice_a4') { pageSize = 'A4 portrait'; pageMargin = '15mm'; }

    const style = document.createElement('style');
    style.id = 'pos-print-style';
    style.innerHTML = `@media print { @page { size: ${pageSize}; margin: ${pageMargin}; } }`;
    document.head.appendChild(style);

    setTimeout(() => {
        window.print();
    }, 100);
};

onMounted(() => {
    document.addEventListener('keydown', handleKeydown);
    document.addEventListener('fullscreenchange', () => { isFullscreen.value = !!document.fullscreenElement; });

    // Setup BroadcastChannel for Customer Display
    bc = new BroadcastChannel(`pos_channel_${registerData.token}`);
    bc.onmessage = (event) => {
        if (event.data.type === 'REQUEST_STATE') {
            broadcastState();
        }
    };

    let broadcastTimeout = null;
    const broadcastState = () => {
        if (!bc) return;
        if (broadcastTimeout) clearTimeout(broadcastTimeout);
        broadcastTimeout = setTimeout(() => {
            bc.postMessage({
                type: 'SYNC_STATE',
                payload: {
                    cart: JSON.parse(JSON.stringify(cart.value)),
                    subtotal: subtotal.value,
                    discountAmount: discountAmount.value,
                    tax: tax.value,
                    total: total.value,
                    customerName: customerName.value,
                    customerPhone: customerPhone.value,
                    customerPoints: customerPoints.value,
                }
            });
        }, 300); // 300ms debounce
    };

    // Sync state whenever important properties change
    watch([cart, subtotal, discountAmount, tax, total, customerName, customerPhone, customerPoints], () => {
        broadcastState();
    }, { deep: true });

    // Inject it to window so we can trigger a success flash if needed
    window.broadcastCheckoutSuccess = () => {
        if (bc) bc.postMessage({ type: 'CHECKOUT_SUCCESS' });
    };

    // WA Receipt Logic
    window.sendWaReceipt = (trxParam = null) => {
        let trx = trxParam;
        if (typeof trx === 'string') {
            try { trx = JSON.parse(trxParam); } catch (e) { }
        }
        if (!trx) trx = lastTransaction.value;
        if (!trx) return;

        let phone = trx.customer_phone;
        if (!phone) {
            Swal.fire({
                title: 'Kirim Struk WhatsApp',
                html: `
                    <div class="text-start px-1" style="font-size: 14px;">
                        <!-- Row 1: Nomor WA -->
                        <div class="mb-3">
                            <label class="form-label fw-bold text-secondary mb-1" style="font-size: 12px;">Nomor WhatsApp <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><svg width="18" height="18" fill="none" stroke="#25D366" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg></span>
                                <input type="number" id="swal-input-phone" class="form-control bg-light border-0" placeholder="Contoh: 08123456789">
                            </div>
                        </div>

                        <!-- Row 2: Sapaan | Panggilan -->
                        <div class="row g-2 mb-3">
                            <div class="col-4">
                                <label class="form-label fw-bold text-secondary mb-1" style="font-size: 12px;">Sapaan</label>
                                <select id="swal-input-sapaan" class="form-select bg-light border-0" style="font-size: 13px;">
                                    <option value="">-</option>
                                    <option value="Bapak">Bapak</option>
                                    <option value="Ibu">Ibu</option>
                                    <option value="Kak">Kak</option>
                                    <option value="Sdr">Sdr</option>
                                    <option value="Sdri">Sdri</option>
                                </select>
                            </div>
                            <div class="col-8">
                                <label class="form-label fw-bold text-secondary mb-1" style="font-size: 12px;">Nama / Panggilan</label>
                                <input type="text" id="swal-input-name" class="form-control bg-light border-0" placeholder="Opsional" style="font-size: 13px;">
                            </div>
                        </div>

                        <!-- Row 3: Tgl Lahir -->
                        <div class="mb-2">
                            <label class="form-label fw-bold text-secondary mb-1" style="font-size: 12px;">Tanggal Lahir <small class="fw-normal">(Opsional)</small></label>
                            <div class="row g-2">
                                <div class="col-3">
                                    <input type="number" id="swal-input-tgl" class="form-control bg-light border-0 text-center px-1" placeholder="Tgl" min="1" max="31" style="font-size: 13px;">
                                </div>
                                <div class="col-5">
                                    <select id="swal-input-bln" class="form-select bg-light border-0 px-2 text-center" style="font-size: 13px;">
                                        <option value="">Bulan</option>
                                        <option value="01">Jan</option>
                                        <option value="02">Feb</option>
                                        <option value="03">Mar</option>
                                        <option value="04">Apr</option>
                                        <option value="05">Mei</option>
                                        <option value="06">Jun</option>
                                        <option value="07">Jul</option>
                                        <option value="08">Ags</option>
                                        <option value="09">Sep</option>
                                        <option value="10">Okt</option>
                                        <option value="11">Nov</option>
                                        <option value="12">Des</option>
                                    </select>
                                </div>
                                <div class="col-4">
                                    <input type="number" id="swal-input-thn" class="form-control bg-light border-0 text-center px-1" placeholder="Thn" min="1900" max="2100" style="font-size: 13px;">
                                </div>
                            </div>
                        </div>
                    </div>
                `,
                focusConfirm: false,
                showCancelButton: true,
                confirmButtonText: 'Kirim Struk',
                cancelButtonText: 'Batal',
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn btn-primary fw-bold px-4 me-2 rounded-pill',
                    cancelButton: 'btn btn-light fw-bold px-4 rounded-pill text-dark',
                    popup: 'rounded-4 border-0'
                },
                preConfirm: () => {
                    const phone = document.getElementById('swal-input-phone').value;
                    const sapaan = document.getElementById('swal-input-sapaan').value;
                    const name = document.getElementById('swal-input-name').value;
                    const tgl = document.getElementById('swal-input-tgl').value;
                    const bln = document.getElementById('swal-input-bln').value;
                    const thn = document.getElementById('swal-input-thn').value;

                    if (!phone) {
                        Swal.showValidationMessage('Nomor WhatsApp wajib diisi');
                        return false;
                    }

                    let tgl_lahir = null;
                    if (tgl && bln && thn) {
                        const d = tgl.toString().padStart(2, '0');
                        tgl_lahir = `${thn}-${bln}-${d}`;
                    }

                    return { phone, sapaan, name, tgl_lahir };
                }
            }).then((res) => {
                if (res.isConfirmed && res.value) {
                    if (activeSessionProp && activeSessionProp.id) {
                        axios.post('/pos/save-contact', {
                            session_id: activeSessionProp.id,
                            customer_sapaan: res.value.sapaan,
                            customer_name: res.value.name,
                            customer_phone: res.value.phone,
                            customer_tgl_lahir: res.value.tgl_lahir
                        }).catch(() => { });
                    }
                    trx.customer_sapaan = res.value.sapaan;
                    trx.customer_name = res.value.name;
                    trx.customer_phone = res.value.phone;
                    processSendWa(res.value.phone, trx);
                }
            });
        } else {
            processSendWa(phone, trx);
        }
    };

    const processSendWa = (phone, trx) => {
        let formattedPhone = phone.replace(/\D/g, '');
        if (formattedPhone.startsWith('0')) formattedPhone = '62' + formattedPhone.substring(1);

        let storeName = posSettings.value?.store_name || registerData.value?.name || 'Toko Kami';
        let msg = `Halo ${trx.customer_name || 'Kak'},\n\nTerima kasih telah berbelanja di *${storeName}*! 🎉\n\n`;
        msg += `🧾 *DETAIL TRANSAKSI*\n`;
        msg += `No. Order: ${trx.id}\n`;
        msg += `Tanggal: ${formatTime(trx.date || trx.created_at)}\n`;
        if (trx.order_channel && trx.order_channel !== 'dine_in') {
            msg += `Tipe Pesanan: ${trx.order_channel.toUpperCase()}\n`;
        }
        msg += `\n*Item Belanja:*\n`;
        trx.items.forEach(item => {
            msg += `- ${item.name || '#' + item.id} (${item.qty}x) = Rp ${new Intl.NumberFormat('id-ID').format(item.price * item.qty)}\n`;
        });
        msg += `\n`;
        if (trx.discount_amount > 0) {
            msg += `Diskon: -Rp ${new Intl.NumberFormat('id-ID').format(trx.discount_amount)}\n`;
        }
        msg += `*Total: Rp ${new Intl.NumberFormat('id-ID').format(trx.total)}*\n`;
        msg += `Pembayaran: ${paymentMethodLabel(trx.payment_method)}\n\n`;
        msg += `Semoga harinya menyenangkan! 😊`;

        const url = `https://wa.me/${formattedPhone}?text=${encodeURIComponent(msg)}`;
        window.open(url, '_blank');
    };
});
onUnmounted(() => {
    document.removeEventListener('keydown', handleKeydown);
});

// Cart
const cart = ref([]);
const isKitchenPrint = ref(false);
const customerName = ref('');
const customerPhone = ref('');
const orderChannel = ref('dine_in');
const tableNumber = ref('');
const orderNotes = ref('');
const lastTransaction = ref(null);

const customerPoints = ref(0);
const pointsDiscountValue = ref(0);
const pointsRedeemed = ref(0);
const isLoadingPoints = ref(false);

const generateAiUpsell = async () => {
    loadingUpsell.value = true;
    try {
        const response = await axios.post(route('pos.ai.recommendation'), {
            token: registerData.token,
            items: cart.value.map(item => ({ name: item.name })),
            available_products: products.value.map(p => p.name)
        });
        
        if (response.data.success && response.data.recommendation) {
            aiUpsellMessage.value = response.data.recommendation;
        }
    } catch (error) {
        let msg = error.response?.data?.error || 'Gagal memuat saran AI';
        aiUpsellMessage.value = msg;
    } finally {
        loadingUpsell.value = false;
    }
};

const checkPoints = async () => {
    if (!customerPhone.value) return;
    isLoadingPoints.value = true;
    try {
        const response = await axios.post('/pos/check-customer-points', {
            phone: customerPhone.value,
            register_token: registerData.token
        });
        if (response.data.success) {
            customerPoints.value = response.data.points;
            pointsDiscountValue.value = response.data.discount_value;
            pointsRedeemed.value = 0;
            if (customerPoints.value === 0) {
                Swal.fire({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, icon: 'info', title: 'Pelanggan ini belum memiliki poin.' });
            }
        }
    } catch (error) {
        Swal.fire({ toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, icon: 'error', title: 'Gagal mengecek poin' });
    } finally {
        isLoadingPoints.value = false;
    }
};

const pointDiscountAmount = computed(() => {
    if (pointsRedeemed.value > 0 && customerPoints.value > 0) {
        const valuePerPoint = pointsDiscountValue.value / customerPoints.value;
        return pointsRedeemed.value * valuePerPoint;
    }
    return 0;
});

const isApplyingPromotions = ref(false);

const applyPromotions = () => {
    if (isApplyingPromotions.value) return;

    const promos = activePromotions;
    if (!promos || promos.length === 0) return;

    // Filter out previous system-generated free items and reset triggered normal items to their original prices
    let normalItems = [];
    let hasPromoChanges = false;

    for (const item of cart.value) {
        if (!item.is_promo) {
            const origPrice = item.original_price !== undefined ? item.original_price : item.price;
            if (item.price !== origPrice || item.is_promo || item.promo_id) {
                hasPromoChanges = true;
            }
            normalItems.push({
                ...item,
                price: origPrice,
                original_price: origPrice,
                is_promo: false,
                promo_id: null,
                promo_label: null
            });
        } else {
            hasPromoChanges = true;
        }
    }

    let finalCart = [];
    let tempItems = normalItems.map(item => ({ ...item }));

    for (const promo of promos) {
        if (!promo.is_active) continue;

        if (promo.type === 'buy_x_get_y_same') {
            const matchIndex = tempItems.findIndex(item => item.id === promo.product_id);
            if (matchIndex !== -1) {
                const item = tempItems[matchIndex];
                const buyQty = promo.buy_qty;
                const freeQty = promo.free_qty;
                const totalQty = item.qty;

                const groupSize = buyQty + freeQty;
                const eligibleGroups = Math.floor(totalQty / groupSize);
                const promoFreeQty = eligibleGroups * freeQty;

                if (promoFreeQty > 0) {
                    const normalQty = totalQty - promoFreeQty;
                    item.qty = normalQty;

                    finalCart.push({
                        id: item.id,
                        name: item.name,
                        sku: item.sku,
                        category: item.category,
                        price: 0,
                        original_price: item.original_price,
                        discount: 0,
                        qty: promoFreeQty,
                        stock: item.stock,
                        is_promo: true,
                        promo_id: promo.id,
                        promo_label: `GRATIS: ${promo.name}`
                    });
                }
            }
        } else if (promo.type === 'buy_x_get_y_other') {
            const triggerItem = tempItems.find(item => item.id === promo.product_id);
            if (triggerItem) {
                const buyQty = promo.buy_qty;
                const freeQty = promo.free_qty;
                const triggerQty = triggerItem.qty;

                const eligibleTimes = Math.floor(triggerQty / buyQty);
                const totalFreeQty = eligibleTimes * freeQty;

                if (totalFreeQty > 0) {
                    const freeProduct = initialProducts.find(p => p.id === promo.free_product_id);
                    if (freeProduct) {
                        finalCart.push({
                            id: freeProduct.id,
                            name: freeProduct.name,
                            sku: freeProduct.sku,
                            category: freeProduct.category,
                            price: 0,
                            original_price: freeProduct.price,
                            discount: 0,
                            qty: totalFreeQty,
                            stock: freeProduct.stock,
                            is_promo: true,
                            promo_id: promo.id,
                            promo_label: `GRATIS: ${promo.name}`
                        });
                    }
                }
            }
        }
    }

    const adjustedNormalItems = tempItems.filter(item => item.qty > 0);
    const newCart = [...adjustedNormalItems, ...finalCart];

    // Check if newCart is actually different from current cart to avoid infinite loops
    let isDifferent = false;
    if (newCart.length !== cart.value.length) {
        isDifferent = true;
    } else {
        for (let i = 0; i < newCart.length; i++) {
            const a = newCart[i];
            const b = cart.value[i];
            if (a.id !== b.id || a.qty !== b.qty || a.price !== b.price || a.is_promo !== b.is_promo) {
                isDifferent = true;
                break;
            }
        }
    }

    if (isDifferent || hasPromoChanges) {
        isApplyingPromotions.value = true;
        cart.value = newCart;
        setTimeout(() => {
            isApplyingPromotions.value = false;
        }, 50);
    }
};

watch(cart, () => {
    applyPromotions();
}, { deep: true });

// Beep sound effects
const beepSuccess = () => {
    const ctx = new (window.AudioContext || window.webkitAudioContext)();
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.connect(gain);
    gain.connect(ctx.destination);
    osc.type = 'sine';
    osc.frequency.value = 880;
    gain.gain.setValueAtTime(0.3, ctx.currentTime);
    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.15);
    osc.start(ctx.currentTime);
    osc.stop(ctx.currentTime + 0.15);
};
const beepError = () => {
    const ctx = new (window.AudioContext || window.webkitAudioContext)();
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.connect(gain);
    gain.connect(ctx.destination);
    osc.type = 'square';
    osc.frequency.value = 220;
    gain.gain.setValueAtTime(0.3, ctx.currentTime);
    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.3);
    osc.start(ctx.currentTime);
    osc.stop(ctx.currentTime + 0.3);
};

const isGeneratingNlp = ref(false);

const openNlpSearch = () => {
    Swal.fire({
        title: 'Pencarian Cerdas AI',
        html: `
            <div class="text-start">
                <label class="form-label small text-muted mb-2">Ketik pesanan pelanggan secara bebas:</label>
                <textarea id="nlpQuery" class="form-control" rows="3" placeholder="Contoh: dua kopi susu dingin dan satu roti coklat"></textarea>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-magic me-1"></i> Proses',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#0ea5e9',
        preConfirm: () => {
            const query = document.getElementById('nlpQuery').value;
            if (!query) {
                Swal.showValidationMessage('Teks pesanan tidak boleh kosong');
                return false;
            }
            return query;
        }
    }).then(async (result) => {
        if (result.isConfirmed) {
            const query = result.value;
            try {
                Swal.fire({
                    title: 'Memproses AI...',
                    html: 'Menganalisis pesanan Anda...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                const productsData = props.products.map(p => ({
                    id: p.id,
                    name: p.name
                }));

                const response = await axios.post('/pos/ai/search-nlp', {
                    query: query,
                    products: productsData
                });

                if (response.data.success) {
                    const items = response.data.data;
                    if (items && items.length > 0) {
                        let addedCount = 0;
                        items.forEach(item => {
                            const product = props.products.find(p => p.id == item.id);
                            if (product) {
                                for(let i = 0; i < item.qty; i++){
                                    processAddToCart(product, []);
                                }
                                addedCount += item.qty;
                            }
                        });
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: `${addedCount} item dimasukkan ke keranjang!`,
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                    } else {
                        Swal.fire('Hmm...', 'AI tidak menemukan produk yang cocok di menu Anda.', 'warning');
                    }
                }
            } catch (error) {
                Swal.fire('Gagal', error.response?.data?.error || 'Gagal memproses NLP AI.', 'error');
            }
        }
    });
};

const addToCart = (product) => {
    if (industryProfile !== 'fnb' && product.stock <= 0) {
        beepError();
        Swal.fire({ icon: 'warning', title: 'Stok Habis', text: 'Produk ini sedang kosong.', timer: 1500, showConfirmButton: false });
        return;
    }

    if (product.addons && product.addons.length > 0) {
        activeProductForAddons.value = product;
        selectedAddons.value = [];
        showAddonsModal.value = true;
        return;
    }

    processAddToCart(product, []);
};

const confirmAddonsAndAddToCart = () => {
    if (activeProductForAddons.value) {
        processAddToCart(activeProductForAddons.value, selectedAddons.value);
    }
    showAddonsModal.value = false;
};

const addWithoutAddons = () => {
    if (activeProductForAddons.value) {
        processAddToCart(activeProductForAddons.value, []);
    }
    showAddonsModal.value = false;
};

const processAddToCart = (product, addonIds) => {
    let finalPrice = parseFloat(product.price);
    let addonDetails = [];
    let noteText = '';

    if (addonIds && addonIds.length > 0 && product.addons) {
        const addons = product.addons.filter(a => addonIds.includes(a.id));
        addons.forEach(a => {
            finalPrice += parseFloat(a.price);
            addonDetails.push(a);
        });
        noteText = 'Add-on: ' + addons.map(a => a.name).join(', ');
    }

    const uniqueId = addonIds.length > 0 ? `${product.id}_${addonIds.sort().join('_')}` : product.id;

    const existingItem = cart.value.find(item => item.uniqueId === uniqueId);
    if (existingItem) {
        if (existingItem.qty < product.stock) { existingItem.qty++; beepSuccess(); }
        else { beepError(); Swal.fire({ icon: 'warning', title: 'Stok Terbatas', text: `Hanya ada ${product.stock} stok tersisa.`, timer: 1500, showConfirmButton: false }); }
    } else {
        cart.value.push({
            ...product,
            uniqueId,
            price: finalPrice,
            original_price: finalPrice,
            discount: 0,
            qty: 1,
            note: noteText,
            selected_addons: addonDetails
        });
        beepSuccess();
    }
};
const increaseQty = (index) => {
    const item = cart.value[index];
    const product = products.value.find(p => p.id === item.id);
    if (product && item.qty < product.stock) { item.qty++; beepSuccess(); }
    else { beepError(); Swal.fire({ icon: 'warning', title: 'Stok Terbatas', text: `Hanya ada ${product?.stock} stok tersisa.`, timer: 1500, showConfirmButton: false }); }
};
const decreaseQty = (index) => {
    if (cart.value[index].qty > 1) { cart.value[index].qty--; }
    else { cart.value.splice(index, 1); }
};

// Edit Item feature
const showEditItemModal = ref(false);
const editingItemIndex = ref(-1);
const editingItem = ref(null);
const editingItemDiscountType = ref('fixed');
const editingItemDiscountValue = ref(0);
const editingItemNote = ref('');

const calculatedEditItemPrice = computed(() => {
    if (!editingItem.value) return 0;
    let disc = 0;
    if (editingItemDiscountType.value === 'percent') {
        disc = (editingItem.value.original_price * editingItemDiscountValue.value) / 100;
    } else {
        disc = editingItemDiscountValue.value;
    }
    return Math.max(0, editingItem.value.original_price - disc);
});

const openEditItemModal = (index) => {
    editingItemIndex.value = index;
    editingItem.value = { ...cart.value[index] };
    if (editingItem.value.original_price === undefined) {
        editingItem.value.original_price = editingItem.value.price;
    }
    const diff = editingItem.value.original_price - editingItem.value.price;
    if (diff > 0) {
        editingItemDiscountType.value = 'fixed';
        editingItemDiscountValue.value = diff;
    } else {
        editingItemDiscountType.value = 'fixed';
        editingItemDiscountValue.value = 0;
    }
    editingItemNote.value = editingItem.value.note || '';
    showEditItemModal.value = true;
};

const saveEditedItem = () => {
    if (editingItem.value.qty <= 0) {
        removeEditedItem();
        return;
    }
    const product = products.value.find(p => p.id === editingItem.value.id);
    if (product && editingItem.value.qty > product.stock) {
        Swal.fire({ icon: 'warning', title: 'Stok Terbatas', text: `Hanya ada ${product.stock} stok.`, timer: 1500, showConfirmButton: false });
        editingItem.value.qty = product.stock;
    }

    let disc = editingItemDiscountType.value === 'percent' ?
        (editingItem.value.original_price * editingItemDiscountValue.value / 100) :
        editingItemDiscountValue.value;

    editingItem.value.discount = disc;
    editingItem.value.price = Math.max(0, editingItem.value.original_price - disc);
    editingItem.value.note = editingItemNote.value;

    cart.value[editingItemIndex.value] = { ...editingItem.value };
    showEditItemModal.value = false;
};

const removeEditedItem = () => {
    cart.value.splice(editingItemIndex.value, 1);
    showEditItemModal.value = false;
};

// Discount
const discountValue = ref(0);
const discountType = ref('fixed'); // 'fixed' | 'percent'
const birthdayDiscount = ref(null); // { type: 'percent'|'fixed', value: Number, label: String }

const birthdayDiscountAmount = computed(() => {
    if (!birthdayDiscount.value || !birthdayDiscount.value.value) return 0;
    if (birthdayDiscount.value.type === 'percent') {
        return Math.min(subtotal.value * (birthdayDiscount.value.value / 100), subtotal.value);
    }
    return Math.min(birthdayDiscount.value.value, subtotal.value);
});

const discountAmount = computed(() => {
    if (!discountValue.value || discountValue.value <= 0) return 0;
    if (discountType.value === 'percent') {
        return Math.min(subtotal.value * (discountValue.value / 100), subtotal.value);
    }
    return Math.min(discountValue.value, subtotal.value);
});

const subtotal = computed(() => cart.value.reduce((sum, item) => sum + ((parseFloat(item.price) || 0) * (parseInt(item.qty) || 0)), 0));
const serviceChargeRate = computed(() => parseFloat(posSettings?.service_charge_percentage) || 0);
const serviceCharge = computed(() => industryProfile.value === 'fnb' ? Math.max(0, (subtotal.value - discountAmount.value - birthdayDiscountAmount.value) * (serviceChargeRate.value / 100)) : 0);
const taxRate = computed(() => parseFloat(posSettings?.tax_percentage) || 0);
const tax = computed(() => Math.max(0, (subtotal.value - discountAmount.value - birthdayDiscountAmount.value - pointDiscountAmount.value + serviceCharge.value) * (taxRate.value / 100)));
const total = computed(() => Math.max(0, subtotal.value - discountAmount.value - birthdayDiscountAmount.value - pointDiscountAmount.value + serviceCharge.value + tax.value));

// ===========================
// PAYMENT MODAL
// ===========================
const showPaymentModal = ref(false);
const amountTendered = ref(0);

const displayAmountTendered = computed({
    get() {
        return amountTendered.value ? amountTendered.value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") : '';
    },
    set(val) {
        let numericVal = val.toString().replace(/[^0-9]/g, '');
        amountTendered.value = parseInt(numericVal) || 0;
    }
});

const paymentMethod = ref('cash');
const isProcessing = ref(false);

const changeAmount = computed(() => amountTendered.value - total.value);

const quickCashOptions = computed(() => {
    const t = total.value;
    const options = new Set([
        Math.ceil(t / 1000) * 1000,
        Math.ceil(t / 5000) * 5000,
        Math.ceil(t / 10000) * 10000,
        Math.ceil(t / 50000) * 50000,
        Math.ceil(t / 100000) * 100000,
    ].filter(v => v >= t));
    return [...options].slice(0, 5);
});

const openPaymentModal = () => {
    if (cart.value.length === 0) return;
    amountTendered.value = total.value;
    showPaymentModal.value = true;
};

const processCheckout = async () => {
    if (cart.value.length === 0) return;

    if (pointsRedeemed.value > customerPoints.value) {
        Swal.fire({ icon: 'warning', title: 'Oops!', text: 'Jumlah poin yang ditukar melebihi saldo pelanggan.' });
        return;
    }

    let customerBirthdate = null;
    if (birthYear.value && birthMonth.value && birthDate.value) {
        let m = String(birthMonth.value).toLowerCase().trim();
        const mMap = { 'januari':1,'jan':1,'februari':2,'feb':2,'maret':3,'mar':3,'april':4,'apr':4,'mei':5,'juni':6,'jun':6,'juli':7,'jul':7,'agustus':8,'agu':8,'ags':8,'september':9,'sep':9,'oktober':10,'okt':10,'november':11,'nov':11,'desember':12,'des':12 };
        if (mMap[m]) m = mMap[m];
        customerBirthdate = `${birthYear.value}-${String(m).padStart(2, '0')}-${String(birthDate.value).padStart(2, '0')}`;
    }

    isProcessing.value = true;
    try {
        const payload = {
            session_id: sessionId.value,
            customer_greeting: customerGreeting.value,
            customer_name: customerName.value,
            customer_phone: customerPhone.value,
            customer_birthdate: customerBirthdate,
            order_channel: orderChannel.value,
            table_number: tableNumber.value,
            order_notes: orderNotes.value,
            payment_method: paymentMethod.value,
            cart: cart.value.map(item => ({
                id: item.id, qty: item.qty, price: item.price, name: item.name,
                original_price: item.original_price || item.price, discount: item.discount || 0,
                note: item.note || '', uniqueId: item.uniqueId,
                selected_addons: item.selected_addons || []
            })),
            subtotal: subtotal.value,
            discount_amount: discountAmount.value,
            discount_type: discountType.value,
            tax: tax.value,
            service_charge: serviceCharge.value,
            total: total.value,
            amount_tendered: paymentMethod.value === 'cash' ? amountTendered.value : total.value,
            change_amount: paymentMethod.value === 'cash' ? changeAmount.value : 0,
            points_redeemed: pointsRedeemed.value > 0 ? pointsRedeemed.value : 0,
        };
        const response = await axios.post('/pos/checkout', payload);
        if (response.data.success) {
            const change = response.data.change_amount;

            // Save data for receipt
            lastTransaction.value = {
                id: response.data.order_id,
                date: new Date().toISOString(),
                customer_name: customerName.value,
                customer_phone: customerPhone.value,
                order_channel: orderChannel.value,
                table_number: tableNumber.value,
                order_notes: orderNotes.value,
                payment_method: paymentMethod.value,
                items: JSON.parse(JSON.stringify(cart.value)),
                subtotal: subtotal.value,
                discount_amount: discountAmount.value,
                tax: tax.value,
                service_charge: serviceCharge.value,
                total: total.value,
                amount_tendered: paymentMethod.value === 'cash' ? amountTendered.value : total.value,
                change_amount: paymentMethod.value === 'cash' ? changeAmount.value : 0,
            };

            showPaymentModal.value = false;

            if (bc) {
                // Broadcast for Kitchen Display
                const orderItemsForKitchen = cart.value.map(i => ({
                    id: i.uniqueId,
                    name: i.name,
                    qty: i.qty,
                    note: i.note || ''
                }));
                bc.postMessage({
                    type: 'NEW_ORDER',
                    payload: {
                        id: response.data.order_id || Math.floor(Math.random() * 1000000), // transaction ID
                        items: orderItemsForKitchen,
                        time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
                    }
                });

                // Also broadcast for Customer Display to show Success state
                bc.postMessage({ type: 'CHECKOUT_SUCCESS' });
            }

            let successHtml = change > 0 ? `<div style="font-size:18px;">${t.value.change_label}: <b style="color:#22c55e;">${formatCurrency(change)}</b></div>` : `<div>${t.value.transaction_done}</div>`;
            if (response.data.earned_points > 0) {
                successHtml += `
                    <div style="margin-top:15px; padding:10px; background: linear-gradient(135deg, #fef9c3 0%, #fef08a 100%); border:1px solid #fde047; border-radius:12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                        <span style="font-size:28px; display:block; margin-bottom:5px; animation: bounce 1s infinite;">🎉</span>
                        <strong style="color:#854d0e; font-size:15px;">Hore! Pelanggan dapat ${response.data.earned_points} Poin Baru</strong>
                        <div style="font-size:11px; color:#a16207; margin-top:2px;">Poin langsung masuk ke akun pelanggan</div>
                    </div>
                `;
            }

            // Add WA Button and Payment Link Button!
            successHtml += `
                <div class="mt-4 d-flex gap-2">
                    <button onclick="window.sendWaReceipt()" class="btn btn-success fw-bold flex-grow-1 rounded-3 shadow-sm py-2 d-flex align-items-center justify-content-center" style="background-color: #25D366; border-color: #25D366; color: white;">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24" class="me-2"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm.082 19.165c-1.03-.001-2.035-.266-2.917-.745l-4.104 1.08 1.1-3.992c-.534-.912-.816-1.96-.816-3.048-.001-3.905 3.178-7.085 7.085-7.085 3.903.001 7.082 3.18 7.082 7.084-.002 3.905-3.18 7.085-7.082 7.086z"/></svg>
                        Kirim Struk WA
                    </button>
                </div>
            `;

            Swal.fire({
                icon: 'success',
                title: `✅ ${t.value.payment_success}`,
                html: successHtml,
                showCancelButton: true,
                showDenyButton: true,
                confirmButtonText: `🖨️ ${t.value.print_receipt}`,
                denyButtonText: `🍳 ${t.value.kitchen_ticket}`,
                cancelButtonText: t.value.close_btn,
                confirmButtonColor: '#3b82f6',
                denyButtonColor: '#ea580c',
                cancelButtonColor: '#64748b'
            }).then((result) => {
                if (result.isConfirmed) {
                    setTimeout(() => printReceipt(), 300);
                } else if (result.isDenied) {
                    setTimeout(() => printKitchenTicket(), 300);
                }
            });

            // Notify Customer Display
            if (window.broadcastCheckoutSuccess) window.broadcastCheckoutSuccess();

            cart.value.forEach(item => {
                const p = products.value.find(prod => prod.id === item.id);
                if (p) p.stock -= item.qty;
            });

            // Update table status if applicable
            if (tableNumber.value) {
                updateTableStatus(tableNumber.value, 'available');
            }

            cart.value = [];
            customerName.value = '';
            customerPhone.value = '';
            customerGreeting.value = '';
            showBirthdateInput.value = false;
            customerBirthdateConfirmed.value = false;
            birthDate.value = '';
            birthMonth.value = '';
            birthYear.value = '';
            tableNumber.value = '';
            orderNotes.value = '';
            discountValue.value = 0;
            birthdayDiscount.value = null;
            amountTendered.value = 0;
            paymentMethod.value = 'cash';

            customerPoints.value = 0;
            pointsDiscountValue.value = 0;
            pointsRedeemed.value = 0;
        } else {
            throw new Error(response.data.message);
        }
    } catch (error) {
        Swal.fire({ icon: 'error', title: t.value.checkout_error, text: error.response?.data?.message || error.message });
    } finally {
        isProcessing.value = false;
    }
};

// ===========================
// HISTORY / RETUR MODAL
// ===========================
const showHistoryModal = ref(false);
const historyData = ref([]);
const isLoadingHistory = ref(false);

const openHistoryModal = async () => {
    showHistoryModal.value = true;
    isLoadingHistory.value = true;
    try {
        const res = await axios.get(`/pos/history?session_id=${sessionId.value}`);
        historyData.value = res.data.transactions || [];
    } catch (e) {
        Swal.fire('Error', 'Gagal memuat riwayat transaksi.', 'error');
    } finally {
        isLoadingHistory.value = false;
    }
};

const processRefund = (trx) => {
    Swal.fire({
        title: 'Konfirmasi Retur',
        html: `Retur transaksi <b>#${trx.id}</b>?<br>Total <b>${formatCurrency(trx.total)}</b>.<br><small class="text-muted">Stok barang akan dikembalikan ke Inventory.</small>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Retur',
        cancelButtonText: 'Batal'
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const res = await axios.post(`/pos/refund/${trx.id}`);
                if (res.data.success) {
                    Swal.fire({ icon: 'success', title: 'Retur Berhasil!', text: res.data.message, timer: 2000, showConfirmButton: false });
                    const idx = historyData.value.findIndex(t => t.id === trx.id);
                    if (idx !== -1) historyData.value[idx].status = 'refunded';
                    trx.items.forEach(item => {
                        const p = products.value.find(prod => prod.id === item.id);
                        if (p) p.stock += item.qty;
                    });
                }
            } catch (e) {
                Swal.fire('Error', e.response?.data?.message || 'Gagal melakukan retur.', 'error');
            }
        }
    });
};

const selectTable = (table) => {
    tableNumber.value = table.name;
    showTablesModal.value = false;
};

const updateTableStatus = async (tableName, status) => {
    const table = tables.value.find(t => t.name === tableName);
    if (!table) return;
    try {
        await axios.post(`/pos/tables/${table.id}/status`, { status });
        table.status = status;
    } catch (e) {
        console.error('Failed to update table status', e);
    }
};

// ===========================
// SPLIT BILL LOGIC
// ===========================
const showSplitBillModal = ref(false);
const splitBillA = ref([]);
const splitBillB = ref([]);

const splitBillATotal = computed(() => splitBillA.value.reduce((sum, item) => sum + ((parseFloat(item.price) || 0) * (parseInt(item.qty) || 0)), 0));
const splitBillBTotal = computed(() => splitBillB.value.reduce((sum, item) => sum + ((parseFloat(item.price) || 0) * (parseInt(item.qty) || 0)), 0));

const openSplitBillModal = () => {
    if (cart.value.length < 2) return;
    splitBillA.value = JSON.parse(JSON.stringify(cart.value.filter(item => !item.is_promo)));
    splitBillB.value = [];
    showSplitBillModal.value = true;
};

const moveItemToBillB = (idx) => {
    const item = splitBillA.value[idx];
    if (item.qty > 1) {
        // Move 1 qty at a time
        const movedItem = { ...item, qty: 1 };
        splitBillA.value[idx] = { ...item, qty: item.qty - 1 };
        const existing = splitBillB.value.find(i => i.uniqueId === movedItem.uniqueId);
        if (existing) { existing.qty++; }
        else { splitBillB.value.push(movedItem); }
    } else {
        splitBillA.value.splice(idx, 1);
        const existing = splitBillB.value.find(i => i.uniqueId === item.uniqueId);
        if (existing) { existing.qty += item.qty; }
        else { splitBillB.value.push({ ...item }); }
    }
};

const moveItemToBillA = (idx) => {
    const item = splitBillB.value[idx];
    if (item.qty > 1) {
        const movedItem = { ...item, qty: 1 };
        splitBillB.value[idx] = { ...item, qty: item.qty - 1 };
        const existing = splitBillA.value.find(i => i.uniqueId === movedItem.uniqueId);
        if (existing) { existing.qty++; }
        else { splitBillA.value.push(movedItem); }
    } else {
        splitBillB.value.splice(idx, 1);
        const existing = splitBillA.value.find(i => i.uniqueId === item.uniqueId);
        if (existing) { existing.qty += item.qty; }
        else { splitBillA.value.push({ ...item }); }
    }
};

const confirmSplitBill = async () => {
    if (splitBillB.value.length === 0) return;
    try {
        // Save Bill B as a Hold/Draft
        await axios.post('/pos/cart/hold', {
            session_id: sessionId.value,
            cashier_name: cashierName.value,
            customer_name: customerName.value ? `${customerName.value} (Split B)` : 'Split Bill B',
            customer_phone: customerPhone.value,
            cart: splitBillB.value.map(item => ({
                id: item.id, qty: item.qty, price: item.price, name: item.name,
                original_price: item.original_price || item.price, discount: item.discount || 0,
                note: item.note || '', uniqueId: item.uniqueId
            })),
            subtotal: splitBillBTotal.value,
            discount_amount: 0,
            discount_type: 'fixed',
            tax: 0,
            service_charge: 0,
            total: splitBillBTotal.value,
        });

        // Update main cart to Bill A items only
        cart.value = splitBillA.value;
        draftsCount.value++;
        showSplitBillModal.value = false;

        Swal.fire({
            icon: 'success',
            title: t.value.order_saved,
            html: `<div class="text-muted">${t.value.split_bill_b} ${t.value.order_saved_desc}</div>
                   <div class="mt-2 fw-bold text-primary">${t.value.split_bill_a}: ${formatCurrency(splitBillATotal.value)}</div>`,
            timer: 3000,
            showConfirmButton: false
        });
    } catch (e) {
        Swal.fire('Error', e.response?.data?.message || 'Failed to split bill', 'error');
    }
};

// Reprint a historical transaction
const reprintTransaction = (trx) => {
    lastTransaction.value = {
        id: trx.id,
        date: new Date().toISOString(),
        customer_name: trx.customer_name,
        customer_phone: trx.customer_phone,
        payment_method: trx.payment_method,
        items: trx.items,
        subtotal: parseFloat(trx.subtotal),
        discount_amount: parseFloat(trx.discount_amount),
        tax: parseFloat(trx.tax_amount),
        total: parseFloat(trx.total),
        amount_tendered: parseFloat(trx.amount_tendered),
        change_amount: parseFloat(trx.change_amount),
    };
    showHistoryModal.value = false;
    setTimeout(() => printReceipt(), 300);
};

const paymentMethodLabel = (method) => {
    const map = { cash: '💵 Tunai', qris: '📲 QRIS', transfer: '🏦 Transfer' };
    return map[method] || method;
};

// ===========================
// HOLD BILL / DRAFTS
// ===========================
const showDraftsModal = ref(false);
const drafts = ref([]);
const draftsCount = ref(0);
const isLoadingDrafts = ref(false);

const holdCurrentBill = async () => {
    if (cart.value.length === 0) return;
    try {
        await axios.post('/pos/cart/hold', {
            session_id: sessionId.value,
            cashier_name: cashierName.value,
            customer_name: customerName.value,
            customer_phone: customerPhone.value,
            cart: cart.value.map(item => ({
                id: item.id, qty: item.qty, price: item.price, name: item.name,
                original_price: item.original_price || item.price, discount: item.discount || 0,
                note: item.note || '', uniqueId: item.uniqueId,
                selected_addons: item.selected_addons || []
            })),
            subtotal: subtotal.value,
            discount_amount: discountAmount.value,
            discount_type: discountType.value,
            tax: tax.value,
            service_charge: serviceCharge.value,
            total: total.value,
        });
        lastTransaction.value = {
            id: 'HOLD-' + Date.now(),
            date: new Date().toISOString(),
            customer_name: customerName.value,
            customer_phone: customerPhone.value,
            order_channel: orderChannel.value,
            table_number: tableNumber.value,
            order_notes: orderNotes.value,
            payment_method: 'hold',
            items: JSON.parse(JSON.stringify(cart.value)),
            subtotal: subtotal.value,
            discount_amount: discountAmount.value,
            tax: tax.value,
            service_charge: serviceCharge.value,
            total: total.value,
            amount_tendered: 0,
            change_amount: 0,
        };

        draftsCount.value++;
        cart.value = [];
        customerName.value = '';
        customerPhone.value = '';
        orderChannel.value = 'dine_in';
        orderNotes.value = '';
        discountValue.value = 0;
        birthdayDiscount.value = null;

        // Update table status if applicable
        if (tableNumber.value) {
            updateTableStatus(tableNumber.value, 'occupied');
            tableNumber.value = '';
        }

        Swal.fire({
            icon: 'success',
            title: t.value.order_saved,
            text: t.value.order_saved_desc,
            showCancelButton: true,
            confirmButtonText: `🍳 ${t.value.kitchen_ticket}`,
            cancelButtonText: t.value.close_btn,
            confirmButtonColor: '#ea580c'
        }).then((result) => {
            if (result.isConfirmed) {
                setTimeout(() => printKitchenTicket(), 300);
            }
        });
    } catch (e) {
        Swal.fire('Error', e.response?.data?.message || 'Gagal menyimpan pesanan.', 'error');
    }
};

const openDraftsModal = async () => {
    showDraftsModal.value = true;
    isLoadingDrafts.value = true;
    try {
        const res = await axios.get(`/pos/cart/drafts?session_id=${sessionId.value}`);
        drafts.value = res.data.drafts || [];
        draftsCount.value = drafts.value.length;
    } catch (e) {
        Swal.fire('Error', 'Gagal memuat antrean.', 'error');
    } finally {
        isLoadingDrafts.value = false;
    }
};

const loadDraftToCart = (draft) => {
    if (cart.value.length > 0) {
        Swal.fire({
            title: 'Keranjang Belum Kosong',
            text: 'Keranjang saat ini akan diganti dengan pesanan dari antrean. Lanjutkan?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Ganti',
            cancelButtonText: 'Batal',
        }).then(result => { if (result.isConfirmed) applyDraft(draft); });
    } else {
        applyDraft(draft);
    }
};

const applyDraft = async (draft) => {
    cart.value = draft.items.map(item => ({ ...item, price: parseFloat(item.price) }));
    customerName.value = draft.customer_name || '';
    customerPhone.value = draft.customer_phone || '';
    discountValue.value = parseFloat(draft.discount_amount) || 0;
    discountType.value = draft.discount_type || 'fixed';
    // Remove draft from server and local
    try { await axios.post(`/pos/refund/${draft.id}`); } catch (_) { /* draft deletion via refund endpoint not ideal, but ok */ }
    drafts.value = drafts.value.filter(d => d.id !== draft.id);
    draftsCount.value = drafts.value.length;
    showDraftsModal.value = false;
    Swal.fire({ icon: 'success', title: 'Pesanan Dipanggil!', timer: 1000, showConfirmButton: false });
};

const deleteDraft = async (draftId) => {
    try {
        await axios.post(`/pos/refund/${draftId}`);
        drafts.value = drafts.value.filter(d => d.id !== draftId);
        draftsCount.value = drafts.value.length;
    } catch (_) { }
};

const formatTime = (dt) => {
    return new Date(dt).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
};

// Fullscreen
const isFullscreen = ref(false);
const toggleFullscreen = () => {
    if (!document.fullscreenElement) { document.documentElement.requestFullscreen().catch(err => console.error(err)); }
    else { document.exitFullscreen(); }
};

// Currency formatter
const formatCurrency = (amount) => {
    let val = parseFloat(amount);
    if (isNaN(val)) val = 0;
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(val);
};

const getProductPromoLabel = (productId) => {
    const promo = activePromotions.find(p => p.product_id === productId && p.is_active);
    if (!promo) return null;
    if (promo.type === 'buy_x_get_y_same') {
        return `Beli ${promo.buy_qty} Gratis ${promo.free_qty}`;
    } else if (promo.type === 'buy_x_get_y_other') {
        return `Beli ${promo.buy_qty} Gratis Hadiah`;
    }
    return null;
};
</script>

<style scoped>
.pos-container {
    background-color: #f8f9fa;
    overflow: hidden;
}

/* Check-in Overlay */
.session-overlay {
    position: fixed;
    inset: 0;
    background: linear-gradient(135deg, #1e293b, #0f172a);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
}

.session-card {
    background: #1e293b;
    border: 1px solid rgba(255, 255, 255, 0.1);
    width: 100%;
    max-width: 440px;
    border-radius: 24px;
    padding: 40px;
}

.pos-header {
    height: 65px;
}

/* Status dot */
.status-dot-sm {
    display: inline-block;
    width: 8px;
    height: 8px;
    box-shadow: 0 0 8px #22c55e;
}

/* Danger soft button */
.btn-danger-soft {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
    border: none;
    transition: all 0.2s;
}

.btn-danger-soft:hover {
    background: #ef4444;
    color: white;
}

/* Checkout button */
.checkout-btn {
    background: linear-gradient(135deg, #6366f1, #4f46e5);
    border: none;
    font-size: 15px;
}

.checkout-btn:hover:not(:disabled) {
    background: linear-gradient(135deg, #4f46e5, #3730a3);
    transform: translateY(-1px);
}

.checkout-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

/* Product card */
.product-card {
    transition: transform 0.15s, box-shadow 0.15s;
}

.product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1) !important;
}

.product-icon-wrapper {
    transition: transform 0.2s;
}

.product-card:hover .product-icon-wrapper {
    transform: scale(1.1);
}

/* Category scroll */
.category-scroll::-webkit-scrollbar {
    display: none;
}

.category-scroll {
    -ms-overflow-style: none;
    scrollbar-width: none;
}

/* Modals */
.modal-backdrop-custom {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.6);
    backdrop-filter: blur(4px);
    z-index: 9998;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
}

.payment-modal {
    background: white;
    border-radius: 24px;
    padding: 32px;
    width: 100%;
    max-width: 440px;
    max-height: 90vh;
    overflow-y: auto;
}

.history-modal {
    background: white;
    border-radius: 24px;
    padding: 28px;
    width: 100%;
    max-width: 600px;
    max-height: 90vh;
    overflow-y: auto;
}

/* ===================== */
/* PRINT STYLES          */
/* ===================== */
@media print {

    /* Hide everything inside pos-container except print-receipt */
    .pos-container>*:not(.print-receipt) {
        display: none !important;
    }

    /* Reset pos-container for printing */
    .pos-container {
        height: auto !important;
        min-height: 0 !important;
        background: white !important;
    }

    body,
    html {
        background: white !important;
    }

    /* Show print-receipt correctly */
    .print-receipt {
        display: block !important;
        position: static !important;
        width: 100% !important;
        padding: 0;
        margin: 0;
        visibility: visible !important;
    }

    .print-receipt * {
        visibility: visible !important;
    }

    /* Base receipt font */
    .receipt-content {
        font-family: 'Courier New', Courier, monospace;
        color: black !important;
        padding: 5mm;
        margin: 0 auto;
    }

    /* ---- Thermal 58mm ---- */
    .template-thermal_58mm .receipt-content {
        max-width: 58mm;
        width: 100%;
        font-size: 11px;
    }

    .template-thermal_58mm .receipt-logo-print {
        max-width: 100px;
        max-height: 60px;
        object-fit: contain;
    }

    /* ---- Thermal 80mm ---- */
    .template-thermal_80mm .receipt-content {
        max-width: 80mm;
        width: 100%;
        font-size: 13px;
    }

    .template-thermal_80mm .receipt-logo-print {
        max-width: 150px;
        max-height: 80px;
        object-fit: contain;
    }

    /* ---- Invoice A4 ---- */
    .template-invoice_a4 .receipt-content {
        max-width: 100%;
        width: 100%;
        font-family: 'Inter', system-ui, sans-serif;
        font-size: 14px;
        padding: 0;
    }

    .template-invoice_a4 .receipt-logo-print {
        max-width: 250px;
        max-height: 120px;
        object-fit: contain;
    }

    .template-invoice_a4 h5 {
        font-size: 22px !important;
        text-align: left;
    }

    .template-invoice_a4 .store-address {
        text-align: left;
        margin-bottom: 20px;
        font-size: 13px !important;
    }

    .template-invoice_a4 .receipt-meta {
        font-size: 13px !important;
        text-align: right;
    }

    .template-invoice_a4 .receipt-footer-text {
        margin-top: 40px !important;
        text-align: left !important;
        font-size: 13px !important;
        font-style: italic;
    }

    /* Invoice A4: show items as a proper table */
    .template-invoice_a4 .border-top.border-bottom {
        border-top: 2px solid black !important;
        border-bottom: 2px solid black !important;
        padding: 8px 0 !important;
    }
}

/* ===================== */
/* VIEW SETTINGS (THEMES)*/
/* ===================== */

.theme-purple .bg-primary {
    background-color: #8b5cf6 !important;
}

.theme-purple .text-primary {
    color: #8b5cf6 !important;
}

.theme-purple .btn-primary {
    background-color: #8b5cf6 !important;
    border-color: #8b5cf6 !important;
}

.theme-green .bg-primary {
    background-color: #10b981 !important;
}

.theme-green .text-primary {
    color: #10b981 !important;
}

.theme-green .btn-primary {
    background-color: #10b981 !important;
    border-color: #10b981 !important;
}

.theme-red .bg-primary {
    background-color: #ef4444 !important;
}

.theme-red .text-primary {
    color: #ef4444 !important;
}

.theme-red .btn-primary {
    background-color: #ef4444 !important;
    border-color: #ef4444 !important;
}

.theme-orange .bg-primary {
    background-color: #f97316 !important;
}

.theme-orange .text-primary {
    color: #f97316 !important;
}

.theme-orange .btn-primary {
    background-color: #f97316 !important;
    border-color: #f97316 !important;
}

/* Dark Mode Overrides */
.pos-dark-mode {
    background-color: #0f172a !important;
    color: #f1f5f9;
}

.pos-dark-mode .bg-white,
.pos-dark-mode.bg-white {
    background-color: #1e293b !important;
    border-color: rgba(255, 255, 255, 0.05) !important;
    color: #f1f5f9 !important;
}

.pos-dark-mode .text-dark {
    color: #f1f5f9 !important;
}

.pos-dark-mode .pos-header {
    background-color: #1e293b !important;
    border-color: rgba(255, 255, 255, 0.05) !important;
}

.pos-dark-mode .btn-light {
    background-color: #334155 !important;
    color: #f1f5f9 !important;
    border-color: #334155 !important;
}

.pos-dark-mode .btn-outline-secondary {
    border-color: #475569 !important;
    color: #cbd5e1 !important;
}

.pos-dark-mode .pos-main-dark {
    background-color: #0f172a !important;
}

.pos-dark-mode .card,
.pos-dark-mode .product-card {
    background-color: #1e293b !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
    color: #f1f5f9 !important;
}

.pos-dark-mode .category-btn {
    color: #cbd5e1 !important;
}

.pos-dark-mode .category-btn.bg-white {
    background-color: #334155 !important;
    color: #f1f5f9 !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
}

.pos-dark-mode input.form-control,
.pos-dark-mode select.form-select {
    background-color: #334155 !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
    color: #f1f5f9 !important;
}

.pos-dark-mode aside.bg-white {
    background-color: #1e293b !important;
    border-color: rgba(255, 255, 255, 0.05) !important;
}

.pos-dark-mode .border-start,
.pos-dark-mode .border-end,
.pos-dark-mode .border-bottom {
    border-color: rgba(255, 255, 255, 0.05) !important;
}

/* Hide scrollbar for Chrome, Safari and Opera */
.hide-scrollbar::-webkit-scrollbar {
    display: none;
}

/* Hide scrollbar for IE, Edge and Firefox */
.hide-scrollbar {
    -ms-overflow-style: none;  /* IE and Edge */
    scrollbar-width: none;  /* Firefox */
}
@media (max-width: 767px) {
    .page-title { font-size: 1.15rem !important; margin-bottom: 0.5rem !important; }
    .card .fs-5 { font-size: 1.1rem !important; }
    .card h5.fw-bold, .card .h5.fw-bold { font-size: 1.05rem !important; margin-bottom: 0.25rem !important; }
    .card p.small, .card .small.text-muted, p.small, .text-muted.small { font-size: 0.75rem !important; line-height: 1.3 !important; }
    .card h6.fw-semibold { font-size: 0.7rem !important; }
    .badge { font-size: 0.65rem !important; padding: 0.25rem 0.5rem !important; }
    .small { font-size: 0.75rem !important; }
    td, th { font-size: 0.8rem !important; padding: 0.5rem !important; }
    .btn { font-size: 0.8rem !important; padding: 0.4rem 0.8rem !important; }
    .btn-sm { font-size: 0.7rem !important; padding: 0.25rem 0.5rem !important; }
    .form-label { font-size: 0.8rem !important; margin-bottom: 0.25rem !important; }
    .form-control, .form-select { font-size: 0.85rem !important; padding: 0.4rem 0.75rem !important; }
    h5, .h5 { font-size: 1.05rem !important; }
    h6, .h6 { font-size: 0.9rem !important; }
    .card { margin-bottom: 0.75rem !important; }
    .card-body { padding: 1rem !important; }
    .mb-4, .my-4 { margin-bottom: 1rem !important; }
    .mb-3, .my-3 { margin-bottom: 0.75rem !important; }
    .mt-4, .my-4 { margin-top: 1rem !important; }
    .mt-3, .my-3 { margin-top: 0.75rem !important; }
    .p-3 { padding: 0.75rem !important; }
    .p-4 { padding: 1rem !important; }
}
</style>
