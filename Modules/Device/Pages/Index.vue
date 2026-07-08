<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div class="page-wrapper">
        <div class="content container-fluid">
            <CrmTabs current="perangkat" />
            <!-- HERO HEADER -->
            <div class="rounded-4 mb-4 px-3 px-md-4 py-3 d-flex justify-content-between align-items-center flex-nowrap gap-2 gap-md-3"
                 style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                <div class="d-flex align-items-center gap-2 gap-md-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                         <i class="fas fa-laptop" style="color:#c7d2fe;font-size:1.15rem;"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-white fs-5 fs-md-4">{{ __('Device') }}</h4>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-nowrap align-items-center">
                    <!-- Tombol Add (Visible to all, logic handles role) -->
                    <div class="position-relative">
                        <button
                            id="btn-tambah-device"
                            class="btn btn-sm fw-semibold d-flex align-items-center justify-content-center gap-2 px-3 px-md-4 py-2"
                            style="background:#6366f1;color:#fff;border:none;border-radius:10px;box-shadow:0 4px 14px rgba(99,102,241,0.4);"
                            @click="handleAddDevice"
                        >
                            <i class="fas fa-plus-circle"></i> <span class="d-none d-md-inline">{{ __('Tambah Device') }}</span>
                        </button>

                        <!-- Guided Hint Tooltip -->
                        <div v-if="showHint" class="onboarding-hint" style="z-index: 10;">
                            <div class="hint-content">
                                <i class="fas fa-lightbulb text-warning me-1"></i>
                                <span>{{ __('Ingin tambah nomor?') }} <br><b>{{ __('Klik di sini ya!') }}</b></span>
                                <button class="btn-close-hint" @click="showHint = false">×</button>
                            </div>
                            <div class="hint-arrow"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Pemilihan Paket Device -->
            <a-modal
                v-model:visible="showPurchaseModal"
                :title="__('Pilih Paket Slot Device Baru')"
                :footer="null"
                centered
                width="600px"
                class="premium-modal"
            >
                <div class="row g-4 py-4">
                    <!-- Paket Bulanan -->
                    <div class="col-md-6">
                        <div class="pricing-card monthly" @click="initPurchase('monthly')">
                            <div class="card-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <h3>{{ __('Bulanan') }}</h3>
                            <div class="price">
                                <span class="currency">Rp</span>
                                <span class="amount">79.000</span>
                                <span class="period">/{{ __('bln') }}</span>
                            </div>
                            <ul class="features">
                                <li><i class="fas fa-check"></i> {{ __('1 Slot WA Baru') }}</li>
                                <li><i class="fas fa-check"></i> {{ __('24/7 AI Automation') }}</li>
                                <li><i class="fas fa-check"></i> {{ __('Full Support API') }}</li>
                            </ul>
                            <button class="btn btn-outline-primary w-100">{{ __('Pilih Paket') }}</button>
                        </div>
                    </div>

                    <!-- Paket Tahunan -->
                    <div class="col-md-6">
                        <div class="pricing-card yearly popular" @click="initPurchase('yearly')">
                            <div class="badge-popular">{{ __('BEST VALUE') }}</div>
                            <div class="card-icon">
                                <i class="fas fa-gem"></i>
                            </div>
                            <h3>{{ __('Tahunan') }}</h3>
                            <div class="price">
                                <span class="currency">Rp</span>
                                <span class="amount">500.000</span>
                                <span class="period">/{{ __('thn') }}</span>
                            </div>
                            <ul class="features">
                                <li><i class="fas fa-check"></i> {{ __('Hemat Rp 448.000!') }}</li>
                                <li><i class="fas fa-check"></i> {{ __('1 Slot WA Setahun') }}</li>
                                <li><i class="fas fa-check"></i> {{ __('Prioritas Support') }}</li>
                            </ul>
                            <button class="btn btn-primary w-100">{{ __('Beli Sekarang') }}</button>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-2 text-muted small">
                    <i class="fas fa-shield-alt me-1"></i> {{ __('Pembayaran Aman & Otomatis via Midtrans') }}
                </div>
            </a-modal>

            <!-- Modal Tambah / Edit Device -->
            <a-modal
                v-model:visible="showDeviceModal"
                :title="isEditMode ? __('Edit Device') : __('Tambah Device')"
                :footer="null"
                centered
                width="700px"
                class="premium-modal"
            >
                <form @submit.prevent="onSubmitDevice">
                    <div class="row g-3 py-2">
                        <!-- Provider (Admin / Official Subdomain) -->
                        <div class="col-md-6" v-if="$page.props.auth.role_id == 1 || $page.props.auth.email === 'training@gmail.com' || $page.props.is_official_subdomain">
                            <div class="form-group">
                                <label class="form-label fw-bold">{{ __('Provider WhatsApp') }}</label>
                                <select v-model="deviceForm.provider" class="form-control select" required>
                                    <option value="automation">{{ __('WhatsApp Automation (Scan QR)') }}</option>
                                    <option value="official">{{ __('WhatsApp Official (Meta Cloud API)') }}</option>
                                </select>
                            </div>
                        </div>

                        <!-- Label Device -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold">{{ __('Label Device') }}</label>
                                <input
                                    v-model="deviceForm.label"
                                    type="text"
                                    class="form-control"
                                    required
                                    :placeholder="__('Masukkan Nama Label Device')"
                                />
                            </div>
                        </div>

                        <!-- User ID (Admin Only) -->
                        <div class="col-md-6" v-if="$page.props.auth.role_id == 1">
                            <div class="form-group">
                                <label class="form-label fw-bold">{{ __('User ID') }}</label>
                                <select v-model="deviceForm.user_id" class="form-control select" required>
                                    <option value="">{{ __('Pilih User') }}</option>
                                    <option v-for="user in users" :key="user.id" :value="user.id">
                                        {{ user.name }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <!-- Status AI -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold">{{ __('Status Ai') }}</label>
                                <select v-model="deviceForm.ai" class="form-control select" required>
                                    <option value="">{{ __('Status Ai') }}</option>
                                    <option value="1">{{ __('Aktif') }}</option>
                                    <option value="0">{{ __('Tidak Aktif') }}</option>
                                </select>
                            </div>
                        </div>

                        <!-- Server (Only for Automation) -->
                        <div class="col-md-6" v-if="deviceForm.provider === 'automation' && $page.props.auth.role_id === 1">
                            <div class="form-group">
                                <label class="form-label fw-bold">{{ __('Pilih Server') }}</label>
                                <select v-model="deviceForm.server_id" class="form-control select" required>
                                    <option value="">{{ __('Pilih Server') }}</option>
                                    <option v-for="server in servers" :key="server.id" :value="server.id">
                                        {{ server.name }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <!-- Setting AI (Only for Edit Mode) -->
                        <div class="col-md-6" v-if="isEditMode">
                            <div class="form-group">
                                <label class="form-label fw-bold">{{ __('Setting AI') }}</label>
                                <select v-model="deviceForm.setting_ai_id" class="form-control select" required>
                                    <option value="">{{ __('Pilih Setting AI') }}</option>
                                    <option v-for="settingAI in settingAIs" :key="settingAI.id" :value="settingAI.id">
                                        {{ settingAI.title }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Meta Official Fields -->
                    <div class="row g-3 mt-2 border-top pt-3" v-if="deviceForm.provider === 'official' && ($page.props.auth.role_id == 1 || $page.props.auth.email === 'training@gmail.com' || $page.props.is_official_subdomain)">
                        <div class="col-md-12">
                            <h6 class="text-primary fw-bold mb-1">{{ __('Konfigurasi Meta Cloud API') }}</h6>
                            <p class="text-muted small">{{ __('Pastikan kredensial di bawah ini valid dan sesuai dengan dashboard Meta Developer.') }}</p>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold">{{ __('Phone Number ID') }}</label>
                                <input v-model="deviceForm.meta_phone_number_id" type="text" class="form-control" placeholder="Contoh: 123456789012345" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold">{{ __('WhatsApp Business Account ID') }}</label>
                                <input v-model="deviceForm.meta_waba_id" type="text" class="form-control" placeholder="Contoh: 987654321098765" required />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold">{{ __('Nomor WhatsApp (Opsional)') }}</label>
                                <input v-model="deviceForm.phone" type="text" class="form-control" placeholder="Dideteksi otomatis jika kosong" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label fw-bold">{{ __('Webhook Verify Token') }}</label>
                                <input v-model="deviceForm.meta_verify_token" type="text" class="form-control" placeholder="Verify Token bebas" required />
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label fw-bold">{{ __('Permanent Access Token') }}</label>
                                <textarea v-model="deviceForm.meta_access_token" class="form-control" rows="3" placeholder="Masukkan Permanent Access Token dari Meta Developer Portal" required></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-end gap-2 mt-4 border-top pt-3">
                        <button type="button" class="btn btn-secondary px-4" @click="showDeviceModal = false">
                            {{ __('Batal') }}
                        </button>
                        <button type="submit" class="btn btn-primary px-4">
                            {{ __('Simpan Device') }}
                        </button>
                    </div>
                </form>
            </a-modal>

            <!-- Table -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card-table">
                        <div class="card-body">
                            <div
                                v-if="$page.props.flash.success"
                                class="alert alert-success"
                            >
                                {{ $page.props.flash.success }}
                            </div>
                            <div
                                v-if="$page.props.flash.error"
                                class="alert alert-danger"
                            >
                                {{ $page.props.flash.error }}
                            </div>
                            <!-- Premium Modern Tabs (Super Admin Only) -->
                            <div class="premium-tabs-container mb-4" v-if="$page.props.auth.role_id == 1">
                                <div class="premium-tabs">
                                    <button 
                                        class="tab-item" 
                                        :class="{ active: activeTab === 'automation' }" 
                                        @click="activeTab = 'automation'"
                                    >
                                        <div class="tab-icon">
                                            <i class="fas fa-robot"></i>
                                        </div>
                                        <span>WAS Automation</span>
                                    </button>
                                    <button 
                                        class="tab-item official" 
                                        :class="{ active: activeTab === 'official' }" 
                                        @click="activeTab = 'official'"
                                    >
                                        <div class="tab-icon">
                                            <i class="fab fa-facebook-messenger"></i>
                                        </div>
                                        <span>WOM Official Meta</span>
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
                                    <div class="section-title">
                                        <h5 class="fw-bold mb-0 text-dark">
                                            {{ activeTab === 'official' ? __('WhatsApp Business Official') : __('WhatsApp Automation Instance') }}
                                        </h5>
                                        <p class="text-muted small mb-0">{{ activeTab === 'official' ? __('Dikelola langsung via Meta Cloud API') : __('Menggunakan sistem Scan Web QR') }}</p>
                                    </div>
                                    <a-input
                                        v-model:value="searchTerm"
                                        :placeholder="__('Cari device...')"
                                        style="width: 100%; max-width: 250px;"
                                        class="premium-search"
                                    />
                                </div>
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
                                    <template
                                        #bodyCell="{ column, record, index }"
                                    >
                                        <!-- Nomor Urut -->
                                        <template v-if="column.key === 'no'">
                                            <div>
                                                {{
                                                    index +
                                                    1 +
                                                    (currentPage - 1) * 10
                                                }}
                                            </div>
                                        </template>

                                        <!-- User Device (user_id dan device_id) -->
                                        <template
                                            v-if="column.key === 'device_id'"
                                        >
                                            <div class="text-start ps-3">
                                                <div class="fw-bold text-dark">
                                                    {{ record.id }} - {{ record.server_id }}
                                                </div>
                                                <div class="text-muted small mb-1">{{ record.label }}</div>
                                                <div v-if="record.phone" class="phone-display">
                                                    <span class="badge bg-soft-info text-info border border-info-subtle">
                                                        <i class="fab fa-whatsapp me-1"></i> {{ record.phone }}
                                                    </span>
                                                </div>
                                            </div>
                                        </template>
                                        <!-- Info Device -->
                                        <template
                                            v-if="column.key === 'info_device'"
                                        >
                                            <div class="device-info-cell">
                                                <div v-if="record.provider === 'official'">
                                                    <p class="mb-1">
                                                        <strong class="text-primary">{{ __('Meta Business Account') }}</strong>
                                                    </p>
                                                    <p class="small text-muted mb-1"><i class="fas fa-id-card me-1"></i> WABA: {{ record.meta_waba_id || __('Belum Diatur') }}</p>
                                                    <span class="badge badge-premium-meta">
                                                        <i class="fab fa-facebook me-1"></i> {{ __('Official API') }}
                                                    </span>
                                                </div>
                                                <div v-else>
                                                    <p class="mb-1">
                                                        <strong>{{
                                                            record.name ||
                                                            __('Device Belum Tersambung')
                                                        }}</strong>
                                                    </p>
                                                    <p class="mb-1">{{ record.phone }}</p>
                                                    <span class="badge bg-secondary">{{ __('Automation') }}</span>
                                                </div>
                                            </div>
                                        </template>
                                        <template v-if="column.key === 'ai'">
                                            <div
                                                class="form-check form-switch d-flex justify-content-center"
                                            >
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    role="switch"
                                                    v-model="record.ai"
                                                    :true-value="1"
                                                    :false-value="0"
                                                    @change="
                                                        onChangeAI(
                                                            record.id,
                                                            $event.target
                                                                .checked
                                                        )
                                                    "
                                                    id="flexSwitchCheckDefault"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="flexSwitchCheckDefault"
                                                >
                                                    {{
                                                        record.ai ? __('On') : __('Off')
                                                    }}
                                                </label>
                                            </div>
                                        </template>
                                        <!-- Status Device -->
                                        <template
                                            v-if="column.key === 'status'"
                                        >
                                            <div>
                                                <template v-if="record.provider === 'official'">
                                                    <span class="badge badge-pill bg-soft-success text-success border border-success px-3">
                                                        <i class="fas fa-check-circle me-1"></i> READY
                                                    </span>
                                                </template>
                                                <template v-else>
                                                    <span
                                                        v-if="
                                                            record.status ===
                                                            'ONLINE'
                                                        "
                                                        class="badge bg-success"
                                                        >ONLINE</span
                                                    >
                                                    <span
                                                        v-else-if="
                                                            record.status ===
                                                            'OFFLINE'
                                                        "
                                                        class="badge bg-danger"
                                                        >OFFLINE</span
                                                    >
                                                    <span
                                                        v-else
                                                        class="badge bg-secondary"
                                                        >{{ record.status }}</span
                                                    >
                                                </template>
                                            </div>
                                        </template>
                                        <!-- Action (Edit & Delete) -->
                                        <template
                                            v-if="column.key === 'Action'"
                                        >
                                            <!-- kalo admin dan aktif -->
                                            <div
                                                v-if="
                                                    record.exp_status === 1 &&
                                                    $page.props.auth.role_id ===
                                                        1
                                                "
                                            >
                                                <button
                                                    v-if="record.provider !== 'official'"
                                                    class="btn btn-sm btn-info"
                                                    @click="
                                                        goToScanPage(record.id)
                                                    "
                                                >
                                                    <i class="fa fa-qrcode"></i>
                                                </button>
                                                &nbsp;
                                                <button
                                                    class="btn btn-sm btn-warning"
                                                    @click="
                                                        goToEditPage(record.id)
                                                    "
                                                >
                                                    <i class="fa fa-pen"></i>
                                                </button>
                                                &nbsp;
                                                <button
                                                    class="btn btn-sm btn-danger"
                                                    @click="
                                                        deleteSetting(record.id)
                                                    "
                                                >
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                            <!-- kalo admin dan exp -->
                                            <div
                                                v-if="
                                                    record.exp_status === 0 &&
                                                    $page.props.auth.role_id ===
                                                        1
                                                "
                                            >
                                                <button
                                                    class="btn btn-sm btn-success"
                                                    @click="
                                                        goToActived(record.id)
                                                    "
                                                >
                                                    <i class="fa fa-check"></i>
                                                </button>
                                                &nbsp;
                                                <button
                                                    v-if="record.provider !== 'official'"
                                                    class="btn btn-sm btn-info"
                                                    @click="
                                                        goToScanPage(record.id)
                                                    "
                                                >
                                                    <i class="fa fa-qrcode"></i>
                                                </button>
                                                &nbsp;
                                                <button
                                                    class="btn btn-sm btn-warning"
                                                    @click="
                                                        goToEditPage(record.id)
                                                    "
                                                >
                                                    <i class="fa fa-pen"></i>
                                                </button>
                                                &nbsp;
                                                <button
                                                    class="btn btn-sm btn-danger"
                                                    @click="
                                                        deleteSetting(record.id)
                                                    "
                                                >
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                            <!-- kalo bukan admin dan exp -->
                                            <div
                                                v-else-if="
                                                    record.exp_status === 0 &&
                                                    $page.props.auth.role_id ===
                                                        2
                                                "
                                            >
                                                <button
                                                    class="btn btn-sm btn-success"
                                                    @click="callAdmin()"
                                                >
                                                    <i class="fa fa-phone"></i>
                                                    &nbsp;{{ __('Hubungi Admin Untuk Aktivasi') }}
                                                </button>
                                            </div>
                                            <!-- kalo bukan admin dan aktif -->
                                            <div
                                                v-else-if="
                                                    record.exp_status === 1 &&
                                                    $page.props.auth.role_id ===
                                                        2
                                                "
                                            >
                                                <button
                                                    v-if="record.provider !== 'official'"
                                                    class="btn btn-sm btn-info"
                                                    @click="
                                                        goToScanPage(record.id)
                                                    "
                                                >
                                                    <i
                                                        class="fa fa-qrcode"
                                                    ></i></button
                                                >&nbsp;
                                                <button
                                                    class="btn btn-sm btn-warning"
                                                    @click="
                                                        goToEditPage(record.id)
                                                    "
                                                >
                                                    <i class="fa fa-pen"></i>
                                                </button>
                                            </div>
                                        </template>
                                    </template>
                                </a-table>

                                <!-- Pagination -->
                                <!-- <div
                                    class="d-flex justify-content-between mt-3"
                                >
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
                                        <p
                                            class="text-muted mb-0"
                                            :key="currentPage"
                                        >
                                            Page {{ currentPage }} of
                                            {{ Math.ceil(total / 10) }} (Total
                                            {{ total }} records)
                                        </p>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Table -->

            <!-- Panduan Penggunaan Section -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-3">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center" style="cursor: pointer;" @click="showGuide = !showGuide">
                            <h4 class="card-title text-primary fw-bold mb-0">
                                <i class="fas fa-lightbulb me-2"></i>{{ __('Mengenal Halaman Device Kami') }}
                            </h4>
                            <i class="fas" :class="showGuide ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                        </div>
                        <div v-show="showGuide" class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">{{ __('Halaman ini adalah pusat kendali koneksi WhatsApp kamu. Di sini kamu bisa menghubungkan nomor baru, memantau status koneksi, dan mengaktifkan kecerdasan buatan (AI).') }}</p>
                            
                            <div class="row g-4" v-if="activeTab === 'automation'">
                                <!-- 1. ID Device -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">1</div>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('ID & Label Device') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Identitas unik untuk nomor WhatsApp kamu. Gunakan Label untuk menandai kegunaan nomor (misal: "CS Toko").') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Info Device -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">2</div>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Info Profil & Nomor') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Menampilkan nama akun WhatsApp dan nomor telepon yang sedang tersambung ke sistem AiWhat via Scan QR.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Status AI -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">3</div>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Aktivasi AI Otomatis') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Saklar sakti untuk mengaktifkan asisten AI. Jika posisi') }} <strong>ON</strong>, {{ __('AI akan membalas pesan masuk secara otomatis secara instan.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 4. Status -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">4</div>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Status Koneksi') }}</h6>
                                            <p class="small text-secondary mb-0"><strong>ONLINE</strong> {{ __('berarti WhatsApp siap tempur. Jika') }} <strong>OFFLINE</strong>, {{ __('kamu perlu melakukan scan ulang dengan ponselmu.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 5. Action -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">5</div>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Menu Kendali') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Gunakan tombol') }} <strong>QR Scan</strong> (<i class="fa fa-qrcode text-info"></i>) {{ __('untuk menyambungkan nomor, dan tombol') }} <strong>Edit</strong> (<i class="fa fa-pen text-warning"></i>) {{ __('untuk mengubah nama label.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- WOM Guide Content -->
                            <div class="row g-4" v-else>
                                <!-- 1. ID Device -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">1</div>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Label & WABA ID') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Identitas resmi WhatsApp Business Account Anda dari Meta. Label membantu menentukan alokasi asisten AI di tiap nomor resmi.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Meta Business Info -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">2</div>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Validasi Meta API') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Menampilkan ID Akun Bisnis Meta yang terhubung. Koneksi ini stabil 24/7 tanpa perlu menyambungkan ponsel fisik secara terus menerus.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Webhook Real-time -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">3</div>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Status READY') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Status') }} <strong>READY</strong> {{ __('menandakan Webhook antara AiWhat dan Meta sudah tersambung sempurna. Pesan masuk akan langsung diproses AI.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 4. Tanpa Scan QR -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">4</div>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Koneksi Permanen') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Berbeda dengan automation, WOM menggunakan') }} <strong>Permanent Token</strong>. {{ __('Anda tidak perlu khawatir logout atau ponsel mati.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 5. Update Konfigurasi -->
                                <div class="col-lg-4 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">5</div>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Manajemen Token') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Gunakan tombol') }} <strong>Edit</strong> (<i class="fa fa-pen text-warning"></i>) {{ __('untuk memperbaharui Access Token Meta atau mengganti Phone Number ID jika diperlukan.') }}</p>
                                        </div>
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
import axios from "axios";
import { Inertia } from "@inertiajs/inertia";
import CrmTabs from "@/Components/CrmTabs.vue";

export default {
    components: {
        CrmTabs,
    },
    props: ["settings", "servers", "users", "settingAIs"], // Data yang diterima dari backend

    data() {
        return {
            activeTab: 'automation',
            isLoading: false,
            searchTerm: "",
            currentPage: 1,
            pageSize: 10,
            total: 0,
            data: [],
            showPurchaseModal: false,
            showHint: false,
            showDeviceModal: false,
            isEditMode: false,
            editDeviceId: null,
            deviceForm: {
                label: "",
                user_id: "",
                setting_ai_id: "",
                ai: "",
                server_id: "",
                provider: this.$page.props.is_official_subdomain ? "official" : "automation",
                phone: "",
                meta_phone_number_id: "",
                meta_waba_id: "",
                meta_access_token: "",
                meta_verify_token: "",
            },
            showGuide: false,
        };
    },
    computed: {
        columns() {
            return [
                {
                    title: this.__("No"),
                    key: "no",
                    scopedSlots: { customRender: "no" },
                    className: "text-center",
                },
                {
                    title: this.__("ID Device"),
                    key: "device_id",
                    scopedSlots: { customRender: "device_id" },
                    className: "text-center",
                },
                {
                    title: this.__("Info Device"),
                    key: "info_device",
                    scopedSlots: { customRender: "info_device" },
                    className: "text-center",
                },
                {
                    title: this.__("Status AI"),
                    dataIndex: "ai",
                    key: "ai",
                    className: "text-center",
                },
                {
                    title: this.__("Status"),
                    dataIndex: "status",
                    key: "status",
                    className: "text-center",
                },
                {
                    title: this.__("Action"),
                    key: "Action",
                    scopedSlots: { customRender: "Action" },
                    className: "text-center",
                },
            ];
        },
        filteredData() {
            let data = this.settings;
            
            // Filter based on active tab
            data = data.filter(item => {
                if (this.activeTab === 'official') {
                    return item.provider === 'official';
                }
                // Default or automation
                return item.provider === 'automation' || !item.provider;
            });

            if (!this.searchTerm) {
                return data;
            }
            const term = this.searchTerm.toLowerCase();
            return data.filter((item) =>
                Object.keys(item).some(
                    (key) =>
                        item[key] &&
                        typeof item[key] === "string" &&
                        item[key].toLowerCase().includes(term)
                )
            );
        },
    },
    watch: {
        // Menangani perubahan pada props 'settings'
        settings(newSettings) {
            // console.log("watch");
            if (newSettings) {
                this.total = newSettings.total || 0;
                this.currentPage = newSettings.current_page || 1;
                this.data = newSettings.data || [];
            }
        },
    },
    methods: {
        async onChangeAI(id, isChecked) {
            // console.log(id, isChecked);
            try {
                // Kirim request ke server untuk mengupdate nilai ai
                const response = await axios.post("/update-ai", {
                    id: id,
                    ai: isChecked ? 1 : 0, // Kirim 1 jika On, 0 jika Off
                });

                // Jika berhasil, tampilkan pesan sukses
                if (response.status === 200) {
                    // console.log(response.data);
                    alert(this.__("AI status updated successfully!"));
                } else {
                    alert(response.data.message);
                }
            } catch (error) {
                // console.error('Error updating AI status:', error);
                alert(this.__("An error occurred while updating AI status."));
            }
        },
        handleTableChange(pagination) {
            this.currentPage = pagination.current;
            this.pageSize = pagination.pageSize;
        },
        onChange(page) {
            // Navigasi dengan pagination
            this.$inertia.get(`/device?page=${page}`);
        },

        // Fungsi untuk navigasi ke halaman tambah
        goToAddPage() {
            this.isEditMode = false;
            this.editDeviceId = null;
            this.resetDeviceForm();
            this.showDeviceModal = true;
        },

        resetDeviceForm() {
            this.deviceForm = {
                label: "",
                user_id: "",
                setting_ai_id: "",
                ai: "",
                server_id: "",
                provider: this.$page.props.is_official_subdomain ? "official" : "automation",
                phone: "",
                meta_phone_number_id: "",
                meta_waba_id: "",
                meta_access_token: "",
                meta_verify_token: "",
            };
        },

        onSubmitDevice() {
            if (this.isEditMode) {
                this.$inertia.put(`/device/${this.editDeviceId}`, this.deviceForm, {
                    onSuccess: () => {
                        this.showDeviceModal = false;
                        alert(this.__("Device berhasil diperbarui!"));
                    },
                    onError: (errors) => {
                        alert(this.__("Gagal memperbarui Device."));
                    }
                });
            } else {
                this.$inertia.post("/device", this.deviceForm, {
                    onSuccess: () => {
                        this.showDeviceModal = false;
                        this.resetDeviceForm();
                        alert(this.__("Device berhasil ditambahkan!"));
                    },
                    onError: (errors) => {
                        alert(this.__("Gagal menambahkan Device."));
                    }
                });
            }
        },

        handleAddDevice() {
            if (this.$page.props.auth.role_id === 1) {
                this.goToAddPage();
            } else {
                this.showPurchaseModal = true;
            }
        },

        async initPurchase(duration) {
            try {
                this.showPurchaseModal = false;
                const response = await axios.post("/purchase-device", {
                    duration: duration,
                });

                if (response.data.snap_token) {
                    window.snap.pay(response.data.snap_token, {
                        onSuccess: (result) => {
                            alert(this.__("Pembayaran Berhasil! Slot device Anda sedang diproses."));
                            this.$inertia.reload();
                        },
                        onPending: (result) => {
                            alert(this.__("Menunggu pembayaran Anda."));
                        },
                        onError: (result) => {
                            alert(this.__("Terjadi kesalahan saat pembayaran."));
                        },
                        onClose: () => {
                            alert(this.__("Anda menutup jendela pembayaran."));
                        },
                    });
                }
            } catch (error) {
                console.error("Purchase error:", error);
                alert(this.__("Gagal memproses pembelian:") + " " + (error.response?.data?.error || this.__("Error tidak diketahui")));
            }
        },

        // Fungsi untuk navigasi ke halaman edit
        goToEditPage(id) {
            const record = this.settings.find(item => item.id === id);
            if (record) {
                this.isEditMode = true;
                this.editDeviceId = id;
                this.deviceForm = {
                    label: record.label || "",
                    user_id: record.user_id || "",
                    setting_ai_id: record.setting_ai_id || "",
                    ai: record.ai !== undefined ? record.ai : "",
                    server_id: record.server_id || "",
                    provider: record.provider || "automation",
                    phone: record.phone || "",
                    meta_phone_number_id: record.meta_phone_number_id || "",
                    meta_waba_id: record.meta_waba_id || "",
                    meta_access_token: record.meta_access_token || "",
                    meta_verify_token: record.meta_verify_token || "",
                };
                this.showDeviceModal = true;
            }
        },

        // Fungsi untuk navigasi ke halaman scan
        goToScanPage(id) {
            this.$inertia.visit(`/device/${id}`); // Ganti dengan URL yang sesuai
        },

        // Fungsi untuk menghapus setting dengan Inertia
        deleteSetting(id) {
            if (confirm(this.__("Apakah Anda yakin ingin menghapus device ini?"))) {
                // Mengirim permintaan DELETE ke controller
                this.$inertia.delete(`/device/${id}`, {
                    onSuccess: () => {
                        // Jika penghapusan berhasil, hapus data dari frontend
                        this.data = this.data.filter(
                            (record) => record.id !== id
                        );
                    },
                    onError: (error) => {
                        console.error("Error deleting setting:", error);
                    },
                });
            }
        },

        // Fungsi untuk menghubungi admin
        callAdmin() {
            window.location.href = "https://wa.me/6281228060666";
        },

        // Fungsi untuk mengaktifkan device
        goToActived(id) {
            if (confirm(this.__("Apakah Anda yakin ingin mengaktifkan device ini?"))) {
                this.$inertia.post(`/device/${id}/activate`, {
                    onSuccess: () => {
                        alert(this.__("Device berhasil diaktifkan!"));
                    },
                    onError: (error) => {
                        console.error("Error activating device:", error);
                    },
                });
            }
        },
    },
    mounted() {
        // Detect provider from Inertia URL to sync active tab
        const url = this.$page.url;
        if (url.includes('provider=official')) {
            this.activeTab = 'official';
        } else if (url.includes('provider=automation')) {
            this.activeTab = 'automation';
        }

        Inertia.on("start", () => {
            this.isLoading = true;
        });

        Inertia.on("finish", () => {
            this.isLoading = false;
        });

        // Show hint after a short delay for smooth entrance
        if (this.$page.props.auth.role_id !== 1) {
            setTimeout(() => {
                this.showHint = true;
            }, 1000);
        }
    },
};
</script>
<style scoped>
.bg-soft-info {
    background-color: #e0f2fe;
}

.phone-display {
    margin-top: 4px;
}

.premium-tabs-container {
    background: #f8f9fa;
    padding: 6px;
    border-radius: 12px;
    display: inline-block;
}

.premium-tabs {
    display: flex;
    gap: 8px;
}

.tab-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 20px;
    border-radius: 10px;
    border: none;
    background: transparent;
    color: #6c757d;
    font-weight: 600;
    transition: all 0.3s ease;
    cursor: pointer;
}

.tab-item:hover {
    background: rgba(0, 0, 0, 0.05);
}

.tab-item.active {
    background: #fff;
    color: #0d6efd;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

.tab-item.official.active {
    color: #4c1d95; /* Purple for Meta */
}

.tab-icon {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #f1f3f5;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}

.active .tab-icon {
    background: #e7f1ff;
    color: #0d6efd;
}

.official.active .tab-icon {
    background: #f3e8ff;
    color: #7c3aed;
}

.badge-premium-meta {
    background: linear-gradient(45deg, #0668E1, #A334FA);
    color: white;
    padding: 5px 12px;
    border-radius: 6px;
    font-weight: 500;
}

.bg-soft-success {
    background-color: #e6fffa;
}

.premium-search input {
    border-radius: 10px !important;
    border: 1px solid #e2e8f0 !important;
    padding: 8px 15px !important;
}

.device-info-cell p {
    margin-bottom: 2px;
}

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

th.ant-table-cell {
    text-align: center !important;
    background: #f8fafc !important;
    color: #64748b !important;
    font-weight: 700 !important;
    text-transform: uppercase;
    font-size: 12px;
}

/* Premium Pricing Cards Style */
.pricing-card {
    background: #fff;
    border-radius: 20px;
    padding: 30px 20px;
    text-align: center;
    border: 2px solid #f1f3f5;
    transition: all 0.3s ease;
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.pricing-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    border-color: #0d6efd;
}

.pricing-card.popular {
    border-color: #0d6efd;
    background: linear-gradient(to bottom, #ffffff, #f0f7ff);
}

.badge-popular {
    position: absolute;
    top: 15px;
    right: -30px;
    background: #ffc107;
    color: #000;
    font-size: 10px;
    font-weight: 800;
    padding: 5px 35px;
    transform: rotate(45deg);
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.card-icon {
    width: 60px;
    height: 60px;
    background: #f8f9fa;
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    font-size: 24px;
    color: #0d6efd;
    transition: all 0.3s ease;
}

.pricing-card:hover .card-icon {
    background: #0d6efd;
    color: #fff;
}

.pricing-card h3 {
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 15px;
}

.price {
    margin-bottom: 25px;
}

.currency {
    font-size: 16px;
    font-weight: 600;
    vertical-align: top;
    color: #64748b;
}

.amount {
    font-size: 32px;
    font-weight: 800;
    color: #0f172a;
}

.period {
    color: #64748b;
    font-size: 14px;
}

.features {
    list-style: none;
    padding: 0;
    margin-bottom: 30px;
    text-align: left;
}

.features li {
    padding: 8px 0;
    font-size: 13px;
    color: #475569;
}

.features li i {
    color: #10b981;
    margin-right: 10px;
}

/* Onboarding Hint Tooltip Styles */
.onboarding-hint {
    position: absolute;
    top: 50px;
    right: 0;
    z-index: 1000;
    background: #1e293b;
    color: white;
    padding: 10px 15px;
    border-radius: 12px;
    width: 200px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    animation: bounceIn 0.8s ease backwards, pulse 2s infinite 1s;
}

.hint-content {
    font-size: 12px;
    line-height: 1.4;
    position: relative;
    padding-right: 15px;
}

.btn-close-hint {
    position: absolute;
    top: -5px;
    right: -5px;
    background: transparent;
    border: none;
    color: #94a3b8;
    font-size: 16px;
    cursor: pointer;
}

.btn-close-hint:hover {
    color: white;
}

.hint-arrow {
    position: absolute;
    top: -8px;
    right: 30px;
    width: 0;
    height: 0;
    border-left: 8px solid transparent;
    border-right: 8px solid transparent;
    border-bottom: 8px solid #1e293b;
}

@keyframes bounceIn {
    0% { transform: translateY(-20px) scale(0.3); opacity: 0; }
    50% { transform: translateY(10px) scale(1.1); }
    70% { transform: translateY(-5px) scale(0.95); }
    100% { transform: translateY(0) scale(1); opacity: 1; }
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(30, 41, 59, 0.4); }
    70% { box-shadow: 0 0 0 10px rgba(30, 41, 59, 0); }
    100% { box-shadow: 0 0 0 0 rgba(30, 41, 59, 0); }
}
</style>
