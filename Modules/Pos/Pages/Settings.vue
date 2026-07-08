<template>

    <Head title="Pengaturan Kasir" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper" style="background: #0f172a; min-height: 100vh;">
        <div class="pos-settings-container" style="min-height: calc(100vh - 60px);">
            <!-- Header -->
            <header class="settings-header shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div>
                        <h1 class="h4 mb-0 fw-bold text-white">Pengaturan Kasir</h1>
                        <p class="mb-0 small" style="color: #94a3b8;">Atur tampilan struk yang akan dicetak oleh kasir
                        </p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <Link href="/pos"
                        class="btn d-none d-md-flex align-items-center gap-2 px-3 py-2 rounded-pill shadow-sm transition-all"
                        style="background: rgba(255,255,255,0.15); color: white; border: 1px solid rgba(255,255,255,0.2);">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        <span class="fw-bold">Kembali</span>
                    </Link>
                    <button @click="submitSettings"
                        class="btn btn-primary px-4 py-2 fw-bold rounded-pill shadow-sm d-flex align-items-center gap-2"
                        :disabled="form.processing">
                        <span v-if="form.processing" class="spinner-border spinner-border-sm"></span>
                        <svg v-else width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ form.processing ? 'Menyimpan...' : 'Simpan Pengaturan' }}
                    </button>
                </div>
            </header>

            <div class="settings-content">
                <div class="row g-4">
                    <!-- Form Section (Kiri) -->
                    <div class="col-lg-7 col-xl-6">
                        <form @submit.prevent="submitSettings">


                            <!-- Kartu Pengaturan Umum & Struk -->
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-body p-4">
                                    <h5 class="fw-bold mb-4 d-flex align-items-center gap-2 text-dark">
                                        <svg width="20" height="20" class="text-primary" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                                            </path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        Detail Pengaturan
                                    </h5>

                                    <!-- Logo Toko -->
                                    <div class="mb-4">
                                        <label class="form-label fw-bold text-secondary small text-uppercase">Logo Toko
                                            (Opsional)</label>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="logo-preview-box rounded-3 border bg-light d-flex align-items-center justify-content-center overflow-hidden flex-shrink-0"
                                                style="width: 80px; height: 80px;">
                                                <img v-if="logoPreviewUrl" :src="logoPreviewUrl"
                                                    class="w-100 h-100 object-fit-contain" />
                                                <svg v-else width="24" height="24" class="text-muted opacity-50"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div>
                                                <input type="file" ref="logoInput" class="d-none"
                                                    accept="image/jpeg,image/png,image/jpg,image/svg+xml"
                                                    @change="handleLogoChange">
                                                <button type="button" @click="$refs.logoInput.click()"
                                                    class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold mb-1">Pilih
                                                    Logo</button>
                                                <div class="small text-muted" style="font-size: 11px;">Maksimal 2MB.
                                                    Format JPG, PNG, atau SVG.</div>
                                                <button v-if="logoPreviewUrl" type="button" @click="removeLogo"
                                                    class="btn btn-link text-danger p-0 mt-1"
                                                    style="font-size: 12px; text-decoration: none;">Hapus Logo</button>
                                            </div>
                                        </div>
                                        <div v-if="form.errors.store_logo" class="text-danger small mt-1">{{
                                            form.errors.store_logo }}</div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-bold text-secondary small text-uppercase">Nama
                                            Toko</label>
                                        <input v-model="form.store_name" type="text"
                                            class="form-control bg-light border-0" placeholder="Masukkan nama toko" />
                                        <div v-if="form.errors.store_name" class="text-danger small mt-1">{{
                                            form.errors.store_name }}</div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-bold text-secondary small text-uppercase">Alamat /
                                            Kontak Toko</label>
                                        <textarea v-model="form.store_address" class="form-control bg-light border-0"
                                            rows="3" placeholder="Jalan Raya No. 1, Kota..."></textarea>
                                        <div v-if="form.errors.store_address" class="text-danger small mt-1">{{
                                            form.errors.store_address }}</div>
                                    </div>

                                    <div class="row g-3 mb-4">
                                        <div class="col-md-7">
                                            <label class="form-label fw-bold text-secondary small text-uppercase">Ukuran
                                                Struk</label>
                                            <select v-model="form.receipt_template" class="form-select border-0"
                                                style="background: rgba(255,255,255,0.08); color: #e2e8f0; border: 1px solid rgba(255,255,255,0.15) !important;">
                                                <option value="thermal_58mm"
                                                    style="background: #1e293b; color: #e2e8f0;">Printer Thermal 58mm
                                                    (Kecil)</option>
                                                <option value="thermal_80mm"
                                                    style="background: #1e293b; color: #e2e8f0;">Printer Thermal 80mm
                                                    (Sedang)</option>
                                                <option value="invoice_a4" style="background: #1e293b; color: #e2e8f0;">
                                                    Kertas A4 / Letter (Invoice)</option>
                                            </select>
                                            <div v-if="form.errors.receipt_template" class="text-danger small mt-1">{{
                                                form.errors.receipt_template }}</div>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label fw-bold text-secondary small text-uppercase">Pajak
                                                (PPn)</label>
                                            <div class="input-group">
                                                <input v-model.number="form.tax_percentage" type="number" min="0"
                                                    max="100" step="0.5" class="form-control bg-light border-0"
                                                    placeholder="0" />
                                                <span
                                                    class="input-group-text bg-light border-0 fw-bold text-muted">%</span>
                                            </div>
                                            <small class="text-muted" style="font-size: 11px;">Isi 0 jika tidak ada
                                                pajak.</small>
                                            <div v-if="form.errors.tax_percentage" class="text-danger small mt-1">{{
                                                form.errors.tax_percentage }}</div>
                                        </div>
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label fw-bold text-secondary small text-uppercase">Pesan
                                            Penutup (Footer Struk)</label>
                                        <textarea v-model="form.receipt_footer" class="form-control bg-light border-0"
                                            rows="3"
                                            placeholder="Terima kasih, barang tidak dapat ditukar..."></textarea>
                                        <div v-if="form.errors.receipt_footer" class="text-danger small mt-1">{{
                                            form.errors.receipt_footer }}</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Kartu Pengaturan E-Menu -->
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-body p-4">
                                    <h5 class="fw-bold mb-4 d-flex align-items-center gap-2 text-dark">
                                        <i class="ti ti-device-mobile text-primary fs-4"></i> Mode Layanan & E-Menu
                                    </h5>

                                    <div class="alert alert-info py-2 px-3 mb-4 text-dark"
                                        style="background: rgba(14,165,233,0.1); border: 1px solid rgba(14,165,233,0.2); font-size: 13px;">
                                        <strong>Pilih Tipe Layanan Anda:</strong>
                                        Pengaturan di bawah akan menyesuaikan dengan pilihan Anda.
                                    </div>

                                    <!-- Pilihan Mode -->
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-4">
                                            <div class="card h-100 cursor-pointer border-2 transition-all"
                                                :class="form.service_mode === 'kasir' ? 'border-primary bg-primary-subtle' : 'border-light bg-light'"
                                                @click="form.service_mode = 'kasir'">
                                                <div class="card-body text-center p-3">
                                                    <i class="ti ti-user-scan fs-1 mb-2"
                                                        :class="form.service_mode === 'kasir' ? 'text-primary' : 'text-muted'"></i>
                                                    <h6 class="fw-bold mb-1"
                                                        :class="form.service_mode === 'kasir' ? 'text-primary' : 'text-dark'">
                                                        Mode Kasir</h6>
                                                    <p class="small text-muted mb-0" style="font-size:11px;">Kasir
                                                        melayani & input pesanan manual.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card h-100 cursor-pointer border-2 transition-all"
                                                :class="form.service_mode === 'qr_meja' ? 'border-primary bg-primary-subtle' : 'border-light bg-light'"
                                                @click="form.service_mode = 'qr_meja'">
                                                <div class="card-body text-center p-3">
                                                    <i class="ti ti-qrcode fs-1 mb-2"
                                                        :class="form.service_mode === 'qr_meja' ? 'text-primary' : 'text-muted'"></i>
                                                    <h6 class="fw-bold mb-1"
                                                        :class="form.service_mode === 'qr_meja' ? 'text-primary' : 'text-dark'">
                                                        QR di Meja</h6>
                                                    <p class="small text-muted mb-0" style="font-size:11px;">Pelanggan
                                                        scan QR unik di setiap meja.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card h-100 cursor-pointer border-2 transition-all"
                                                :class="form.service_mode === 'kios_depan' ? 'border-primary bg-primary-subtle' : 'border-light bg-light'"
                                                @click="form.service_mode = 'kios_depan'">
                                                <div class="card-body text-center p-3">
                                                    <i class="ti ti-device-ipad-horizontal fs-1 mb-2"
                                                        :class="form.service_mode === 'kios_depan' ? 'text-primary' : 'text-muted'"></i>
                                                    <h6 class="fw-bold mb-1"
                                                        :class="form.service_mode === 'kios_depan' ? 'text-primary' : 'text-dark'">
                                                        Kios Depan</h6>
                                                    <p class="small text-muted mb-0" style="font-size:11px;">Scan Master
                                                        QR di depan, sistem carikan meja.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Mode Kios Depan -->
                                    <div class="mb-4 bg-light p-3 rounded border"
                                        v-show="form.service_mode === 'kios_depan'">
                                        <label
                                            class="form-label fw-bold text-secondary small text-uppercase d-flex align-items-center gap-2 mb-1">
                                            <i class="ti ti-users"></i> Mode Kios Depan (Self-Service Check-in)
                                        </label>
                                        <p class="small text-muted mb-2">Cetak 1 QR Code Utama ini dan letakkan di pintu
                                            masuk. Pelanggan memindai, mengisi jumlah orang, dan sistem akan mencarikan
                                            meja otomatis lalu diarahkan ke E-Menu.</p>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control text-white" readonly
                                                :value="`${fullAppUrl}/pos/checkin/${settings.kitchen_token}`"
                                                id="checkin-link"
                                                style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);">
                                            <button class="btn btn-outline-secondary" type="button"
                                                onclick="navigator.clipboard.writeText(document.getElementById('checkin-link').value); alert('Tautan Check-in disalin!')"
                                                style="border-color: rgba(255,255,255,0.1); color: #94a3b8;">Salin</button>
                                            <a :href="`/pos/checkin/${settings.kitchen_token}`" target="_blank"
                                                class="btn btn-primary"
                                                style="border-color: rgba(255,255,255,0.1);">Buka</a>
                                        </div>
                                        <div class="text-center p-3 rounded"
                                            style="background: rgba(255,255,255,0.02); border: 1px dashed rgba(255,255,255,0.1);">
                                            <h6 class="fw-bold mb-3 text-white">Master QR Code Check-in</h6>
                                            <div
                                                class="emenu-qr-wrapper min-h-[180px] d-flex align-items-center justify-content-center">
                                                <img v-if="qrCheckinDataUrl" :src="qrCheckinDataUrl"
                                                    alt="Master QR Code" class="mb-3 mx-auto d-block"
                                                    style="width: 180px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                                <div v-else class="spinner-border text-primary mb-3" role="status"><span
                                                        class="visually-hidden">Loading...</span></div>
                                            </div>
                                            <div>
                                                <button type="button" class="btn btn-sm btn-outline-primary"
                                                    @click="downloadMasterQR">
                                                    <i class="ti ti-download me-1"></i> Download Master QR
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Banner & Desain E-Menu -->
                                    <div class="mb-4 bg-light p-3 rounded border"
                                        v-show="form.service_mode !== 'kasir'">
                                        <label
                                            class="form-label fw-bold text-secondary small text-uppercase d-flex align-items-center gap-2 mb-1">
                                            <i class="ti ti-photo"></i> Banner E-Menu (Opsional)
                                        </label>
                                        <p class="small text-muted mb-3">Unggah foto menarik sebagai latar belakang
                                            (banner) halaman E-Menu restoran Anda.</p>

                                        <div class="d-flex align-items-center gap-3">
                                            <div class="border rounded bg-white p-1 d-flex align-items-center justify-content-center"
                                                style="width: 150px; height: 80px; overflow: hidden; position: relative;">
                                                <img v-if="bannerPreviewUrl" :src="bannerPreviewUrl" class="img-fluid"
                                                    style="object-fit: cover; width: 100%; height: 100%;" />
                                                <i v-else class="ti ti-photo fs-1 text-muted opacity-50"></i>
                                                <div v-if="bannerPreviewUrl"
                                                    class="position-absolute top-0 end-0 p-1 cursor-pointer"
                                                    @click="removeBanner"
                                                    style="background: rgba(255,255,255,0.8); border-radius: 0 0 0 8px;">
                                                    <i class="ti ti-x text-danger"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <input type="file" class="d-none" ref="bannerInput"
                                                    accept="image/jpeg,image/png,image/jpg,image/webp"
                                                    @change="handleBannerChange">
                                                <button type="button" class="btn btn-outline-primary btn-sm"
                                                    @click="bannerInput.click()">
                                                    <i class="ti ti-upload me-1"></i> Unggah Banner
                                                </button>
                                                <div class="small text-muted mt-1">Format: JPG/PNG/WEBP.<br>Rekomendasi
                                                    rasio: 16:9 (Lanskap)</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4" v-show="form.service_mode !== 'kasir'">
                                        <label class="form-label fw-bold text-secondary small text-uppercase">Pilih Tema
                                            / Desain E-Menu</label>
                                        <div class="row g-2">
                                            <div class="col-4">
                                                <div class="rounded p-2 text-center cursor-pointer template-choice text-white"
                                                    :class="form.emenu_template === 'Template1' ? 'border-primary border-2' : 'border'"
                                                    @click="form.emenu_template = 'Template1'"
                                                    style="border-style: solid; background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);">
                                                    <i class="ti ti-layout-sidebar fs-1 text-primary"></i>
                                                    <div class="small fw-bold mt-1">Modern</div>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="rounded p-2 text-center cursor-pointer template-choice text-white"
                                                    :class="form.emenu_template === 'Template2' ? 'border-primary border-2' : 'border'"
                                                    @click="form.emenu_template = 'Template2'"
                                                    style="border-style: solid; background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);">
                                                    <i class="ti ti-layout-grid fs-1 text-primary"></i>
                                                    <div class="small fw-bold mt-1">Grid <span class="d-none d-md-inline">(E-Commerce)</span></div>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="rounded p-2 text-center cursor-pointer template-choice text-white"
                                                    :class="form.emenu_template === 'Template3' ? 'border-primary border-2' : 'border'"
                                                    @click="form.emenu_template = 'Template3'"
                                                    style="border-style: solid; background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1);">
                                                    <i class="ti ti-list fs-1 text-primary"></i>
                                                    <div class="small fw-bold mt-1">List (Klasik)</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-4" v-show="form.service_mode !== 'kasir'">
                                        <label class="form-label fw-bold text-secondary small text-uppercase">Warna
                                            Dominan Toko</label>
                                        <div class="d-flex align-items-center gap-3">
                                            <input type="color" v-model="form.emenu_primary_color"
                                                class="form-control form-control-color bg-light border-0"
                                                style="width: 60px;">
                                            <span class="fw-bold small text-white">{{ form.emenu_primary_color }}</span>
                                        </div>
                                        <small class="text-muted" style="font-size: 11px;">Warna ini akan digunakan
                                            untuk tombol dan elemen utama E-Menu Anda.</small>
                                    </div>

                                    <div class="mb-2" v-show="form.service_mode !== 'kasir'">
                                        <div
                                            class="form-check form-switch p-0 d-flex justify-content-between align-items-center bg-light p-3 rounded">
                                            <div>
                                                <label class="form-check-label fw-bold m-0"
                                                    for="autoKitchenToggle">Otomatis Teruskan Pesanan ke Dapur</label>
                                                <div class="small text-muted mt-1">Jika aktif, pesanan E-Menu langsung
                                                    dikerjakan dapur tanpa menunggu kasir mengklik "Terima".</div>
                                            </div>
                                            <input class="form-check-input ms-3 mt-0" type="checkbox" role="switch"
                                                id="autoKitchenToggle" v-model="form.emenu_auto_kitchen"
                                                style="width: 40px; height: 20px;">
                                        </div>
                                    </div>

                                    <!-- Manajemen Meja -->
                                    <div class="mb-4 p-3 rounded"
                                        style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);"
                                        v-show="form.service_mode !== 'kasir'">
                                        <label
                                            class="form-label fw-bold small text-uppercase d-flex align-items-center gap-2 mb-2"
                                            style="color: #94a3b8;">
                                            <i class="ti ti-armchair"></i> Manajemen Meja
                                        </label>
                                        <p class="small text-muted mb-3" v-if="form.service_mode === 'qr_meja'">Daftar
                                            meja restoran Anda. Unduh QR unik masing-masing meja dan letakkan di atas
                                            meja. Pelanggan memesan mandiri (E-Menu) dan otomatis terikat ke meja
                                            tersebut.</p>
                                        <p class="small text-muted mb-3" v-else-if="form.service_mode === 'kios_depan'">
                                            Daftar meja restoran Anda. Tambahkan meja dan atur kapasitasnya agar sistem
                                            otomatis merekomendasikan meja saat pelanggan check-in.</p>
                                        <p class="small text-muted mb-3" v-else>Daftar meja restoran Anda untuk
                                            memudahkan kasir mencatat nomor/nama meja.</p>
                                        <!-- Daftar meja -->
                                        <div class="row g-2 mb-3">
                                            <div v-for="(tbl, idx) in tableList" :key="idx" class="col-6">
                                                <div class="d-flex align-items-center gap-2 p-2 rounded"
                                                    style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1);">
                                                    <i class="ti ti-armchair-2 text-primary"></i>
                                                    <div class="fw-bold flex-grow-1 text-white"
                                                        style="font-size: 13px;">{{ tbl.name }}</div>
                                                    <div class="d-flex align-items-center gap-1"
                                                        v-if="form.service_mode === 'kios_depan'">
                                                        <input type="number" v-model="tbl.capacity"
                                                            class="form-control form-control-sm text-center p-0"
                                                            style="width: 35px; font-size:11px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15); color: #e2e8f0;"
                                                            min="1" max="50" title="Max Pax">
                                                    </div>
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-primary p-1 d-flex align-items-center gap-1"
                                                        @click="downloadTableQR(tbl.name)" title="Download QR Meja Ini"
                                                        v-if="form.service_mode === 'qr_meja'"
                                                        style="font-size: 10px; line-height: 1;">
                                                        <i class="ti ti-qrcode" style="font-size: 14px;"></i> QR
                                                    </button>
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-danger p-1 border-0"
                                                        @click="removeTable(idx)" style="line-height: 1;"><i
                                                            class="ti ti-trash" style="font-size: 14px;"></i></button>
                                                </div>
                                            </div>
                                            <div v-if="tableList.length === 0" class="col-12">
                                                <span class="text-muted small fst-italic">Belum ada meja.</span>
                                            </div>
                                        </div>
                                        <!-- Tambah meja -->
                                        <div class="d-flex gap-2 mb-3">
                                            <input type="text" v-model="newTableName"
                                                class="form-control form-control-sm"
                                                style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15); color: #e2e8f0;"
                                                placeholder="Nama (cth: Meja 11)" @keyup.enter="addTable">
                                            <input type="number" v-model="newTableCapacity"
                                                class="form-control form-control-sm"
                                                style="width: 70px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15); color: #e2e8f0;"
                                                placeholder="Pax" @keyup.enter="addTable"
                                                v-if="form.service_mode === 'kios_depan'">
                                            <button type="button" class="btn btn-primary btn-sm text-nowrap"
                                                @click="addTable"><i class="ti ti-plus"></i> Tambah</button>
                                        </div>
                                        <div class="mt-4">
                                            <button type="button" class="btn btn-success btn-sm" @click="saveTables"
                                                :disabled="isSavingTables">
                                                <i class="ti ti-device-floppy me-1"></i> {{ isSavingTables ?
                                                'Menyimpan...' : 'Simpan Daftar Meja' }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Kartu Promo Ulang Tahun -->
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-body p-4">
                                    <h5 class="fw-bold mb-1 d-flex align-items-center gap-2 text-white">
                                        <span style="font-size: 22px;">🎂</span> Promo Ulang Tahun
                                    </h5>
                                    <p class="text-muted small mb-3">Popup khusus akan muncul di layar kasir saat
                                        pelanggan yang sedang berbelanja berulang tahun hari ini. Kasir dapat langsung
                                        menerapkan diskon spesial.</p>

                                    <div class="alert alert-info py-2 px-3 mb-4 d-flex align-items-center gap-2"
                                        style="background: rgba(14,165,233,0.1); border: 1px solid rgba(14,165,233,0.2); color: #38bdf8; font-size: 13px;">
                                        <i class="ti ti-info-circle fs-4 flex-shrink-0"></i>
                                        <div>
                                            Fitur ini bekerja mandiri di mesin kasir (POS). Untuk mengirim ucapan WA
                                            otomatis ke pelanggan, silakan gunakan fitur <strong>Pesan
                                                Terjadwal</strong> di menu CRM.
                                        </div>
                                    </div>

                                    <!-- Toggle Aktif/Nonaktif -->
                                    <div class="mb-4">
                                        <div class="d-flex justify-content-between align-items-center p-3 rounded-3"
                                            style="background: rgba(99,102,241,0.1); border: 1px solid rgba(99,102,241,0.2);">
                                            <div>
                                                <div class="fw-bold text-white">Aktifkan Promo Ulang Tahun</div>
                                                <div class="small text-muted mt-1">Jika aktif, sistem akan mendeteksi
                                                    otomatis saat pelanggan berulang tahun</div>
                                            </div>
                                            <div class="form-check form-switch mb-0 ms-3">
                                                <input class="form-check-input" type="checkbox" role="switch"
                                                    id="birthdayPromoToggle" v-model="form.birthday_promo_active"
                                                    style="width: 44px; height: 22px; cursor: pointer;">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tipe & Nilai Diskon -->
                                    <div v-if="form.birthday_promo_active">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold text-secondary small text-uppercase">Jenis
                                                Diskon</label>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <div class="p-3 rounded-3 text-center cursor-pointer"
                                                        :class="form.birthday_promo_type === 'percent' ? 'border-primary border-2' : 'border'"
                                                        style="border-style: solid; cursor: pointer; background: rgba(255,255,255,0.05);"
                                                        @click="form.birthday_promo_type = 'percent'">
                                                        <div style="font-size: 24px;">%</div>
                                                        <div class="fw-bold small text-white">Persentase</div>
                                                        <div class="text-muted" style="font-size: 11px;">Misal: 10%
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="p-3 rounded-3 text-center cursor-pointer"
                                                        :class="form.birthday_promo_type === 'fixed' ? 'border-primary border-2' : 'border'"
                                                        style="border-style: solid; cursor: pointer; background: rgba(255,255,255,0.05);"
                                                        @click="form.birthday_promo_type = 'fixed'">
                                                        <div style="font-size: 24px;">Rp</div>
                                                        <div class="fw-bold small text-white">Nominal</div>
                                                        <div class="text-muted" style="font-size: 11px;">Misal: Rp
                                                            10.000</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-2">
                                            <label class="form-label fw-bold text-secondary small text-uppercase">
                                                Nilai Diskon {{ form.birthday_promo_type === 'percent' ? '(%)' : '(Rp)'
                                                }}
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text"
                                                    style="background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: #94a3b8;">
                                                    {{ form.birthday_promo_type === 'percent' ? '%' : 'Rp' }}
                                                </span>
                                                <input v-model.number="form.birthday_promo_value" type="number" min="0"
                                                    :max="form.birthday_promo_type === 'percent' ? 100 : 9999999"
                                                    class="form-control"
                                                    :placeholder="form.birthday_promo_type === 'percent' ? '10' : '10000'" />
                                            </div>
                                            <small class="text-muted" style="font-size: 11px;">
                                                {{ form.birthday_promo_type === 'percent' ? 'Maks 100%. Diskon akan dikalikan dari total belanja.' : 'Potongan harga tetap dalam Rupiah.' }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        
                            <!-- Kartu Pengaturan Inventori -->
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-body p-4">
                                    <h5 class="fw-bold mb-4 d-flex align-items-center gap-2 text-dark">
                                        <svg width="20" height="20" class="text-success" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4">
                                            </path>
                                        </svg>
                                        Pengaturan Inventori (Produk)
                                    </h5>

                                    <div class="mb-4">
                                        <label class="form-label fw-bold text-secondary small text-uppercase">Metode Auto-Generate SKU</label>
                                        <select v-model="form.sku_generation_type" class="form-select bg-light border-0 py-2">
                                            <option value="manual">Manual (Input sendiri saat tambah produk)</option>
                                            <option value="auto_cat_name">Singkatan Kategori + Singkatan Nama Produk</option>
                                            <option value="auto_cat_date">Singkatan Kategori + Tanggal Hari Ini</option>
                                            <option value="auto_random">Prefix PRD + Angka Acak Unik</option>
                                        </select>
                                        <div class="small text-muted mt-2">
                                            Pilih bagaimana sistem memproses kolom SKU saat Anda membuat Produk Baru. 
                                            Jika diatur "Otomatis", kolom SKU akan terkunci dan sistem yang akan membuatkan serinya.
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>

                    <!-- Live Preview Section (Kanan) -->
                    <div class="col-lg-5 col-xl-6">
                        <div class="sticky-top" style="top: 100px;">
                            <h5 class="fw-bold mb-3 d-flex align-items-center gap-2 text-dark">
                                <svg width="20" height="20" class="text-primary" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg>
                                Live Preview
                            </h5>

                            <!-- Preview Container -->
                            <div class="preview-container d-flex justify-content-center p-4 rounded-4"
                                style="background-color: #f1f5f9; border: 1px dashed #cbd5e1; min-height: 500px;">

                                <!-- Struk Mockup -->
                                <div class="receipt-mockup bg-white shadow-sm" :class="previewClass">
                                    <!-- Logo -->
                                    <div v-if="logoPreviewUrl" class="text-center mb-2">
                                        <img :src="logoPreviewUrl" class="receipt-logo" />
                                    </div>

                                    <!-- Header -->
                                    <div class="text-center mb-3">
                                        <h5 class="fw-bold mb-1 receipt-title">{{ form.store_name || 'Nama Toko Anda' }}
                                        </h5>
                                        <div class="receipt-address text-muted">{{ form.store_address || 'Alamat toko akan tampil di sini' }}</div>
                                        <div class="receipt-meta mt-1">Tanggal: 23 Mei 2026 14:00</div>
                                        <div class="receipt-meta">Kasir: Nama Kasir</div>
                                    </div>

                                    <!-- Items Dummy -->
                                    <div class="receipt-divider py-2 mb-2">
                                        <div class="d-flex justify-content-between mb-1 receipt-item">
                                            <div style="flex: 1; padding-right: 10px;">
                                                <div class="fw-bold">Produk Contoh A</div>
                                                <div class="text-muted">2 x Rp 25.000</div>
                                            </div>
                                            <div class="text-end fw-bold align-self-end">Rp 50.000</div>
                                        </div>
                                        <div class="d-flex justify-content-between mb-1 receipt-item">
                                            <div style="flex: 1; padding-right: 10px;">
                                                <div class="fw-bold">Produk Contoh B</div>
                                                <div class="text-muted">1 x Rp 75.000</div>
                                            </div>
                                            <div class="text-end fw-bold align-self-end">Rp 75.000</div>
                                        </div>
                                    </div>

                                    <!-- Totals -->
                                    <div class="d-flex justify-content-between receipt-item">
                                        <span>Subtotal</span>
                                        <span>Rp 125.000</span>
                                    </div>
                                    <div class="d-flex justify-content-between receipt-item text-dark">
                                        <span>Diskon</span>
                                        <span>-Rp 0</span>
                                    </div>
                                    <div class="d-flex justify-content-between receipt-item">
                                        <span>Pajak (10%)</span>
                                        <span>Rp 12.500</span>
                                    </div>

                                    <div class="receipt-divider-solid my-2 pt-1">
                                        <div class="d-flex justify-content-between fw-bold mb-1 receipt-total">
                                            <span>TOTAL</span>
                                            <span>Rp 137.500</span>
                                        </div>
                                        <div class="d-flex justify-content-between receipt-item">
                                            <span>Tunai (Diterima)</span>
                                            <span>Rp 150.000</span>
                                        </div>
                                        <div class="d-flex justify-content-between fw-bold mt-1 receipt-item">
                                            <span>KEMBALI</span>
                                            <span>Rp 12.500</span>
                                        </div>
                                    </div>

                                    <!-- Footer -->
                                    <div class="text-center mt-4 receipt-footer">
                                        <div class="fw-bold mb-1">{{ form.receipt_footer || 'Terima kasih atas kunjungan Anda!' }}</div>
                                    </div>
                                </div>

                            </div>
                            <div class="text-center mt-3 text-muted small">
                                Tampilan aktual mungkin sedikit berbeda tergantung merek printer dan pengaturan margin
                                browser.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edukasi & Panduan Banner -->
                <div class="mb-4 p-4 rounded-4 shadow-sm" style="background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.9)); border: 1px solid rgba(250, 204, 21, 0.3);">
                    <div class="d-flex align-items-start justify-content-between gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <div class="flex-shrink-0 shadow-sm"
                                style="width: 40px; height: 40px; border-radius: 12px; background: rgba(250, 204, 21, 0.15); border: 1px solid rgba(250, 204, 21, 0.3); display: flex; align-items: center; justify-content: center; color: #facc15;">
                                <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 11a4 4 0 100-8 4 4 0 000 8zm-6 2a4 4 0 100-8 4 4 0 000 8zm12 0a4 4 0 100-8 4 4 0 000 8zm-6 2c-3.31 0-10 1.66-10 5v2h20v-2c0-3.34-6.69-5-10-5zm-8-3c-.26 0-.52.01-.78.04 1.34 1.25 2.78 3.01 2.78 4.96v3h-4v-3c0-3.34 3.69-5 7-5z" />
                                    <path d="M22 17c0-1.95-1.44-3.71-2.78-4.96.26-.03.52-.04.78-.04 3.31 0 7 1.66 7 5v3h-4v-3z" />
                                </svg>
                            </div>
                            <div>
                                <div style="background: rgba(250, 204, 21, 0.2); color: #facc15; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 6px; display: inline-block; margin-bottom: 8px; letter-spacing: 0.5px;">
                                    EDUKASI & PANDUAN
                                </div>
                                <h2 style="color: #facc15; font-size: 18px; font-weight: 700; margin-bottom: 8px;">
                                    Pengaturan Kasir
                                </h2>
                            </div>
                        </div>
                        <div class="flex-shrink-0">
                            <button type="button" @click="showGuide = !showGuide" class="btn fw-bold d-flex align-items-center justify-content-center p-0"
                                style="background: transparent; color: #facc15; border: none; box-shadow: none;">
                                <svg :style="{ transform: showGuide ? 'rotate(180deg)' : 'rotate(0)' }" style="transition: transform 0.3s;" width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Expanded Content -->
                    <div v-show="showGuide" class="mt-4 pt-4" style="border-top: 1px solid rgba(255,255,255,0.1); color: #e2e8f0; font-size: 14px; line-height: 1.6;">
                        <p>Halaman Pengaturan Kasir ini dibuat dengan bahasa yang <span class="text-success fw-bold">sederhana</span> agar sangat <span class="text-info fw-bold">mudah dipahami</span>, layaknya Anda sedang mengatur toko fisik Anda sendiri.</p>
                        <p>Halaman ini pada dasarnya adalah <span class="badge bg-warning-light text-warning px-2 py-0">"Pusat Kendali"</span> untuk menentukan bagaimana toko Anda beroperasi, bagaimana tampilan struk yang diterima pelanggan, dan bagaimana bentuk buku menu digital (E-Menu) Anda.</p>
                        <p>Berikut adalah rincian lengkap dari setiap bagiannya:</p>
                        
                        <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-receipt me-2"></i>1. Detail Pengaturan (Tampilan Struk & Info Dasar)</h5>
                        <p>Bagian ini murni untuk mengatur apa saja yang akan <span class="text-info fw-bold">tercetak pada kertas struk</span> saat pelanggan membayar di kasir.</p>
                        <ul class="mb-4 ps-3" style="list-style-type: none;">
                            <li class="mb-2"><i class="fas fa-image text-secondary me-2"></i><strong class="text-white">Logo Toko:</strong> Anda bisa memasukkan gambar logo kafe atau toko Anda di sini. Logo ini nanti akan muncul paling atas di kertas struk pelanggan. (Sifatnya opsional, boleh dikosongkan).</li>
                            <li class="mb-2"><i class="fas fa-store text-secondary me-2"></i><strong class="text-white">Nama Toko:</strong> Masukkan nama bisnis Anda (contoh: <span class="text-warning">"Ning Cafee"</span>). Ini yang akan terbaca besar di struk.</li>
                            <li class="mb-2"><i class="fas fa-map-marker-alt text-secondary me-2"></i><strong class="text-white">Alamat / Kontak Toko:</strong> Anda bisa mengisi jalan, nomor telepon, atau bahkan link Instagram toko Anda.</li>
                            <li class="mb-2"><i class="fas fa-print text-secondary me-2"></i><strong class="text-white">Ukuran Struk:</strong> Pilih jenis printer kasir yang Anda miliki. Apakah printer kecil (58mm), printer sedang (80mm), atau printer kertas HVS biasa (A4). <span class="text-success fw-bold">Live Preview</span> (kotak putih di sebelah kanan layar) akan otomatis menyesuaikan bentuknya berdasarkan ukuran yang Anda pilih.</li>
                            <li class="mb-2"><i class="fas fa-percentage text-secondary me-2"></i><strong class="text-white">Pajak (PPn):</strong> Jika toko Anda membebankan pajak tambahan (misalnya Pajak Resto 10% atau 11%), masukkan angkanya di sini. Sistem akan <span class="text-purple fw-bold">otomatis menghitung pajaknya</span> setiap kali ada pesanan. Jika tidak ada pajak, cukup isi angka 0.</li>
                            <li class="mb-2"><i class="fas fa-comment-alt text-secondary me-2"></i><strong class="text-white">Pesan Penutup (Footer):</strong> Ini adalah teks yang muncul paling bawah pada struk. Biasanya diisi dengan kata-kata manis seperti "Terima kasih atas kunjungannya!" atau "Barang yang sudah dibeli tidak dapat ditukar".</li>
                        </ul>
                        
                        <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-mobile-alt me-2"></i>2. Mode Layanan & E-Menu (Cara Pelanggan Memesan)</h5>
                        <p>Ini adalah salah satu fitur tercanggih. Anda bisa memilih bagaimana cara toko Anda melayani pelanggan:</p>
                        <ul class="mb-4 ps-3" style="list-style-type: none;">
                            <li class="mb-2"><i class="fas fa-cash-register text-info me-2"></i><strong class="text-white">Mode Kasir:</strong> Cara tradisional. Pelanggan datang ke meja kasir, sebutkan pesanan, dan kasir yang menginput/mengetiknya ke sistem.</li>
                            <li class="mb-2"><i class="fas fa-qrcode text-success me-2"></i><strong class="text-white">QR di Meja:</strong> Cara kekinian. Setiap meja di restoran Anda akan ditempeli stiker Barcode (QR Code) yang berbeda-beda. Pelanggan yang duduk tinggal scan pakai kamera HP mereka, lalu buku menu (E-Menu) akan terbuka dan mereka bisa langsung pesan dari meja tersebut.</li>
                            <li class="mb-2"><i class="fas fa-sign-in-alt text-purple me-2"></i><strong class="text-white">Kios Depan (Check-in):</strong> Cocok untuk tempat yang ramai. Hanya ada 1 QR Code besar di pintu masuk. Pelanggan scan saat datang, memasukkan jumlah rombongan (misal: 4 orang), lalu sistem akan <span class="text-warning fw-bold">mencarikan meja yang kosong secara otomatis</span> dan mengarahkan mereka ke meja tersebut.</li>
                        </ul>
                        <p class="mb-2"><strong class="text-warning"><i class="fas fa-book-open me-2"></i>Pengaturan Khusus E-Menu (Buku Menu Digital):</strong></p>
                        <ul class="mb-4 ps-3" style="list-style-type: none;">
                            <li class="mb-2"><i class="fas fa-image text-secondary me-2"></i><strong class="text-white">Banner E-Menu:</strong> Anda bisa mengunggah foto makanan paling menggoda atau foto interior kafe Anda. Foto ini akan menjadi background cantik saat pelanggan membuka menu di HP mereka.</li>
                            <li class="mb-2"><i class="fas fa-palette text-secondary me-2"></i><strong class="text-white">Pilih Tema:</strong> Anda bisa memilih gaya tampilan menu di HP pelanggan. Apakah bergaya Modern, bergaya kotak-kotak ala Shopee/Tokopedia (Grid), atau gaya daftar menu biasa ke bawah (List).</li>
                            <li class="mb-2"><i class="fas fa-fill-drip text-secondary me-2"></i><strong class="text-white">Warna Dominan:</strong> Pilih warna tombol atau garis yang sesuai dengan ciri khas (warna brand) kafe Anda.</li>
                            <li class="mb-2"><i class="fas fa-fire text-danger me-2"></i><strong class="text-white">Otomatis Teruskan Pesanan ke Dapur:</strong> Jika tombol ini diaktifkan (warna biru), pesanan pelanggan dari HP akan <span class="text-danger fw-bold">langsung masuk ke layar dapur</span> (atau otomatis dicetak di dapur) tanpa perlu dikonfirmasi atau di-klik "Terima" oleh kasir terlebih dahulu. Ini membuat pelayanan jauh lebih cepat.</li>
                        </ul>
                        
                        <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-chair me-2"></i>3. Manajemen Meja</h5>
                        <p>Di sinilah Anda mendaftarkan meja-meja fisik yang ada di kafe Anda (misal: Meja 1, Meja 2, Meja VIP, Meja Taman).</p>
                        <ul class="mb-4 ps-3" style="list-style-type: none;">
                            <li class="mb-2"><i class="fas fa-plus text-primary me-2"></i><strong class="text-white">+ Tambah:</strong> Ketik nama meja di kolom, lalu tekan tombol ini untuk memasukkan meja ke sistem.</li>
                            <li class="mb-2"><i class="fas fa-qrcode text-secondary me-2"></i><strong class="text-white">Tombol "QR":</strong> Jika Anda menggunakan mode "QR di Meja", Anda bisa mengklik tombol ini untuk mendownload/mengunduh gambar Barcode meja tersebut untuk nantinya Anda cetak dan tempel di meja fisiknya.</li>
                            <li class="mb-2"><i class="fas fa-save text-success me-2"></i><strong class="text-white">Simpan Daftar Meja:</strong> Ingat! Selalu klik tombol <span class="text-success fw-bold">hijau</span> ini setiap kali Anda selesai menambah atau menghapus meja agar tersimpan ke dalam sistem.</li>
                        </ul>
                        
                        <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-birthday-cake text-pink me-2"></i>4. Promo Ulang Tahun 🎂</h5>
                        <p>Sistem ini punya fitur kejutan yang canggih! Jika Anda mengaktifkannya, sistem akan mendeteksi (berdasarkan data pelanggan) jika ada pelanggan yang sedang berulang tahun hari ini saat ia berbelanja di kasir.</p>
                        <ul class="mb-4 ps-3" style="list-style-type: none;">
                            <li class="mb-2"><i class="fas fa-tags text-secondary me-2"></i><strong class="text-white">Jenis Diskon:</strong> Anda bisa memilih apakah Anda ingin memberi diskon berupa potongan harga langsung (contoh: dipotong Rp 15.000) atau berupa persenan (contoh: diskon 10%).</li>
                            <li class="mb-2"><i class="fas fa-gift text-danger me-2"></i><strong class="text-white">Nilai Diskon:</strong> Masukkan angka diskonnya di sini. Saat pelanggan tersebut membayar, layar kasir akan memunculkan pop-up <span class="badge bg-danger-light text-danger">"Selamat Ulang Tahun!"</span> dan kasir bisa langsung menekan tombol terapkan diskon.</li>
                        </ul>
                        
                        <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-barcode me-2"></i>5. Pengaturan Inventori (Pembuatan Kode Produk)</h5>
                        <ul class="mb-4 ps-3" style="list-style-type: none;">
                            <li class="mb-2"><i class="fas fa-cogs text-secondary me-2"></i><strong class="text-white">Metode Auto-Generate SKU:</strong> SKU itu ibarat Barcode unik atau kode unik untuk setiap barang dagangan Anda (Misal kodenya: <span class="text-info fw-bold">MKN-NSGR-01</span>). Di bagian ini, Anda bisa mengatur apakah Anda ingin mengetik kodenya sendiri secara manual setiap kali menambahkan barang baru, atau membiarkan komputer (sistem) yang membuatkan kodenya secara <span class="text-success fw-bold">otomatis (Auto)</span> agar Anda tidak pusing memikirkannya.</li>
                        </ul>
                        
                        <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-eye me-2"></i>Live Preview (Sebelah Kanan Layar)</h5>
                        <p>Ini adalah simulasi layar kasir. Apapun yang Anda ubah di bagian "Detail Pengaturan" (seperti mengganti nama toko atau logo), akan <span class="text-success fw-bold">langsung terlihat perubahannya</span> di gambar struk sebelah kanan. Ini berguna agar Anda bisa melihat hasil cetakannya sebelum benar-benar di-print.</p>
                        
                        <div class="mt-4 p-4 rounded-4 shadow-sm" style="background: rgba(250, 204, 21, 0.1); border-left: 4px solid #facc15;">
                            <h6 class="fw-bold text-warning mb-2"><i class="fas fa-lightbulb me-2"></i>Tips</h6>
                            <p class="mb-0" style="color: #cbd5e1;">Jangan lupa untuk mengklik tombol <span class="text-purple fw-bold">ungu</span> "Simpan Pengaturan" di pojok kanan atas layar jika Anda sudah selesai mengutak-atik semuanya!</p>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import { useForm, Link, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import axios from 'axios';
import QRCode from 'qrcode';

const page = usePage();

const props = defineProps({
    settings: { type: Object, default: () => ({}) },
    tables: { type: Array, default: () => [] }
});

const form = useForm({
    store_name: props.settings?.store_name || '',
    store_address: props.settings?.store_address || '',
    receipt_template: props.settings?.receipt_template || 'thermal_58mm',
    receipt_footer: props.settings?.receipt_footer || '',
    tax_percentage: props.settings?.tax_percentage ?? 0,
    store_logo: null,
    emenu_banner: null,
    emenu_template: props.settings?.emenu_template || 'Template1',
    emenu_primary_color: props.settings?.emenu_primary_color || '#f59e0b',
    emenu_auto_kitchen: props.settings?.emenu_auto_kitchen ? true : false,
    birthday_promo_active: props.settings?.birthday_promo_active ? true : false,
    birthday_promo_type: props.settings?.birthday_promo_type || 'percent',
    birthday_promo_value: props.settings?.birthday_promo_value ?? 0,
    service_mode: props.settings?.service_mode || 'kasir',
    sku_generation_type: props.settings?.sku_generation_type || 'manual',
});

const fullAppUrl = computed(() => {
    return typeof window !== 'undefined' ? window.location.origin : (page.props.appUrl || '');
});

// ---- Table Management ----
const tableList = ref(props.tables.map(t => ({ name: t.name, capacity: t.capacity || 4 })));
const newTableName = ref('');
const newTableCapacity = ref(4);
const isSavingTables = ref(false);
const showGuide = ref(false);

const addTable = () => {
    const name = newTableName.value.trim();
    const capacity = parseInt(newTableCapacity.value) || 4;
    
    if (!name) {
        Swal.fire({ icon: 'warning', title: 'Oops...', text: 'Nama meja tidak boleh kosong.' });
        return;
    }
    
    if (tableList.value.find(t => t.name.toLowerCase() === name.toLowerCase())) {
        Swal.fire({ icon: 'warning', title: 'Oops...', text: 'Nama meja sudah ada di daftar.' });
        return;
    }
    
    tableList.value.push({ name, capacity });
    newTableName.value = '';
    newTableCapacity.value = 4;
};

const removeTable = (idx) => {
    tableList.value.splice(idx, 1);
};

const saveTables = async () => {
    isSavingTables.value = true;
    try {
        await axios.post('/pos/tables/sync', { tables: tableList.value });
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Daftar meja berhasil disimpan.', timer: 2000, showConfirmButton: false });
    } catch (e) {
        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan saat menyimpan meja.' });
    } finally {
        isSavingTables.value = false;
    }
};

const qrCheckinDataUrl = ref('');

const renderQR = async () => {
    if (!props.settings?.kitchen_token) return;
    const url = `${fullAppUrl.value}/pos/checkin/${props.settings.kitchen_token}`;
    try {
        qrCheckinDataUrl.value = await QRCode.toDataURL(url, {
            width: 300,
            margin: 2,
            errorCorrectionLevel: 'H'
        });
    } catch (err) {
        console.error('QR render error:', err);
    }
};

onMounted(() => renderQR());
watch(fullAppUrl, () => renderQR());

const downloadMasterQR = () => {
    if (!qrCheckinDataUrl.value) {
        Swal.fire({ icon: 'error', title: 'Oops', text: 'QR Code belum siap, coba lagi.' });
        return;
    }
    const storeName = props.settings?.store_name || 'EMenu';
    const link = document.createElement('a');
    link.download = `MasterQR-CheckIn-${storeName}.png`;
    link.href = qrCheckinDataUrl.value;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
};

const downloadTableQR = async (tableName) => {
    if (!props.settings?.kitchen_token) return;
    const url = `${fullAppUrl.value}/pos/menu/${props.settings.kitchen_token}?table=${encodeURIComponent(tableName)}`;
    try {
        const dataUrl = await QRCode.toDataURL(url, {
            width: 300,
            margin: 2,
            errorCorrectionLevel: 'H'
        });
        const link = document.createElement('a');
        link.download = `QR-Meja-${tableName}.png`;
        link.href = dataUrl;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    } catch (err) {
        console.error('QR render error:', err);
        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal membuat QR untuk meja ini.' });
    }
};

const logoInput = ref(null);
const localLogoPreview = ref(null);
const bannerInput = ref(null);
const localBannerPreview = ref(null);

// Get initial logo URL if exists in DB
const getInitialLogoUrl = () => {
    if (props.settings?.store_logo) {
        return `/storage/${props.settings.store_logo}`;
    }
    return null;
};

// Get initial banner URL if exists in DB
const getInitialBannerUrl = () => {
    if (props.settings?.emenu_banner) {
        return `/storage/${props.settings.emenu_banner}`;
    }
    return null;
};

// Computed property to display either local preview or existing DB logo
const logoPreviewUrl = computed(() => {
    return localLogoPreview.value || getInitialLogoUrl();
});

const bannerPreviewUrl = computed(() => {
    return localBannerPreview.value || getInitialBannerUrl();
});

const handleLogoChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        // Validate file size and type
        const isValidType = ['image/jpeg', 'image/png', 'image/jpg', 'image/svg+xml'].includes(file.type);
        const isValidSize = file.size / 1024 / 1024 <= 2; // 2MB max

        if (!isValidType) {
            Swal.fire({ icon: 'error', title: 'Format Tidak Valid', text: 'Gunakan format JPG, PNG, atau SVG.' });
            removeLogo();
            return;
        }
        if (!isValidSize) {
            Swal.fire({ icon: 'error', title: 'File Terlalu Besar', text: 'Ukuran maksimal file adalah 2MB.' });
            removeLogo();
            return;
        }

        form.store_logo = file;
        localLogoPreview.value = URL.createObjectURL(file);
    }
};

const handleBannerChange = (event) => {
    const file = event.target.files[0];
    if (file) {
        const isValidType = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'].includes(file.type);

        if (!isValidType) {
            Swal.fire({ icon: 'error', title: 'Format Tidak Valid', text: 'Gunakan format JPG, PNG, atau WEBP.' });
            removeBanner();
            return;
        }

        // Auto Compress Image using Canvas
        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onload = (e) => {
            const img = new Image();
            img.src = e.target.result;
            img.onload = () => {
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');

                // Rekomendasi dimensi maksimal untuk banner E-Menu
                const MAX_WIDTH = 1200;
                const MAX_HEIGHT = 800;
                let width = img.width;
                let height = img.height;

                if (width > height) {
                    if (width > MAX_WIDTH) {
                        height *= MAX_WIDTH / width;
                        width = MAX_WIDTH;
                    }
                } else {
                    if (height > MAX_HEIGHT) {
                        width *= MAX_HEIGHT / height;
                        height = MAX_HEIGHT;
                    }
                }

                canvas.width = width;
                canvas.height = height;
                ctx.drawImage(img, 0, 0, width, height);

                // Konversi menjadi WebP (terkompresi 80%)
                canvas.toBlob((blob) => {
                    const compressedFile = new File([blob], file.name.replace(/\.[^/.]+$/, "") + ".webp", {
                        type: "image/webp",
                        lastModified: Date.now()
                    });

                    form.emenu_banner = compressedFile;
                    localBannerPreview.value = URL.createObjectURL(compressedFile);
                }, 'image/webp', 0.8);
            };
        };
    }
};

const removeLogo = () => {
    form.store_logo = null;
    localLogoPreview.value = null;
    if (logoInput.value) logoInput.value.value = '';
};

const removeBanner = () => {
    form.emenu_banner = null;
    localBannerPreview.value = null;
    if (bannerInput.value) bannerInput.value.value = '';
    // To clear existing banner from DB on save, we might need an explicit field, but for now this clears the preview and replaces with null in the form.
};

// Determine CSS class based on selected template
const previewClass = computed(() => {
    return 'preview-' + form.receipt_template;
});

const submitSettings = () => {
    form.post('/pos/settings', {
        preserveScroll: true,
        onSuccess: () => {
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Pengaturan toko berhasil disimpan.', timer: 2000, showConfirmButton: false });
        },
    });
};
</script>

<style scoped>
.pos-settings-container {
    background: transparent;
    font-family: 'Inter', system-ui, sans-serif;
}

.pos-settings-container .text-dark {
    color: #f8fafc !important;
}

.pos-settings-container .text-secondary {
    color: #cbd5e1 !important;
}

.pos-settings-container .bg-light {
    background-color: rgba(255, 255, 255, 0.05) !important;
}

.pos-settings-container .form-control,
.pos-settings-container .form-select {
    background-color: rgba(255, 255, 255, 0.05) !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
    color: white !important;
}

.pos-settings-container .form-control:focus,
.pos-settings-container .form-select:focus {
    background-color: rgba(255, 255, 255, 0.1) !important;
}

.pos-settings-container .card {
    background: rgba(30, 41, 59, 0.7) !important;
    border: 1px solid rgba(255, 255, 255, 0.1) !important;
}

.pos-settings-container .card-body h5 {
    color: white !important;
}

.pos-settings-container label {
    color: #cbd5e1 !important;
}

.settings-header {
    background: #0f172a;
    padding: 16px 32px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 999;
}

.settings-content {
    padding: 32px;
    max-width: 1400px;
    margin: 0 auto;
}

.form-control,
.form-select {
    padding: 12px 16px;
    border-radius: 10px;
    font-size: 14px;
    transition: all 0.2s;
}

.form-control:focus,
.form-select:focus {
    background: white !important;
    border: 1px solid #6366f1 !important;
    box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
}

/* ================================== */
/* RECEIPT MOCKUP (LIVE PREVIEW)      */
/* ================================== */

.receipt-mockup {
    font-family: 'Courier New', Courier, monospace;
    color: black;
    padding: 20px;
    margin: 0 auto;
    transition: all 0.3s ease;
}

/* 58mm Template (Small width, small font) */
.preview-thermal_58mm {
    width: 250px;
    /* ~58mm scaled up slightly for web preview */
    font-size: 11px;
}

.preview-thermal_58mm .receipt-logo {
    max-width: 150px;
    max-height: 80px;
    object-fit: contain;
}

.preview-thermal_58mm .receipt-title {
    font-size: 16px;
}

.preview-thermal_58mm .receipt-item {
    font-size: 11px;
}

/* 80mm Template (Medium width, normal font) */
.preview-thermal_80mm {
    width: 320px;
    /* ~80mm scaled up */
    font-size: 13px;
}

.preview-thermal_80mm .receipt-logo {
    max-width: 200px;
    max-height: 100px;
    object-fit: contain;
}

.preview-thermal_80mm .receipt-title {
    font-size: 18px;
}

.preview-thermal_80mm .receipt-item {
    font-size: 13px;
}

/* A4 Invoice Template (Full width, sans-serif font) */
.preview-invoice_a4 {
    width: 100%;
    max-width: 600px;
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 14px;
    padding: 30px;
}

.preview-invoice_a4 .receipt-logo {
    max-width: 250px;
    max-height: 120px;
    object-fit: contain;
}

.preview-invoice_a4 .text-center {
    text-align: left !important;
}

.preview-invoice_a4 .receipt-title {
    font-size: 24px;
    text-align: left;
}

.preview-invoice_a4 .receipt-address {
    font-size: 13px;
    text-align: left;
    margin-bottom: 20px;
}

.preview-invoice_a4 .receipt-meta {
    font-size: 13px;
    text-align: right;
}

.preview-invoice_a4 .receipt-divider {
    border-top: 2px solid black !important;
    border-bottom: 2px solid black !important;
    border-style: solid !important;
}

.preview-invoice_a4 .receipt-divider-solid {
    border-top: 1px dashed black !important;
    border-style: dashed !important;
}

.preview-invoice_a4 .receipt-footer {
    margin-top: 40px;
    text-align: left !important;
    font-style: italic;
}

/* Shared Utilities */
.receipt-divider {
    border-top: 1px dashed #333;
    border-bottom: 1px dashed #333;
}

.receipt-divider-solid {
    border-top: 1px dashed #333;
}

.template-choice {
    transition: all 0.2s;
    background: white;
}

.template-choice:hover {
    border-color: #6366f1 !important;
    background: #f8fafc;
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
    
    .settings-header {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 12px;
        padding: 16px !important;
    }
    .settings-header > .d-flex:last-child {
        width: 100%;
    }
    .settings-header > .d-flex:last-child > .btn {
        flex: 1;
        justify-content: center;
        padding-left: 0.5rem !important;
        padding-right: 0.5rem !important;
    }
    .settings-content {
        padding: 16px 0 !important;
        overflow-x: hidden;
    }
    .settings-content .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    .settings-content .col-lg-7, 
    .settings-content .col-xl-6, 
    .settings-content .col-12 {
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    form > .card, .settings-content > .row > .col-lg-5 > .card { 
        margin-bottom: 0.75rem !important; 
        border-radius: 0 !important;
        border-left: 0 !important;
        border-right: 0 !important;
    }
}
</style>
