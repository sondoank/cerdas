<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div class="page-wrapper">
        <div class="content container-fluid">
            <CrmTabs current="pesan" />
            <!-- HERO HEADER -->
            <div class="rounded-4 mb-4 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
                 style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                         <i class="fas fa-paper-plane" style="color:#c7d2fe;font-size:1.15rem;"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-white">{{ __('Broadcast / Mass Messages') }}</h4>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap align-items-center">
                    <button
                        class="btn btn-sm fw-semibold d-flex align-items-center gap-2"
                        style="background:#6366f1;color:#fff;border:none;border-radius:10px;box-shadow:0 4px 14px rgba(99,102,241,0.4);padding:8px 16px;"
                        @click="goToAddPage"
                        :disabled="isLoadingNewBlast"
                    >
                        <i class="fa fa-spinner fa-spin" v-if="isLoadingNewBlast"></i>
                        <i class="fa fa-plus" v-else></i> {{ __('Baru') }}
                    </button>
                    <button
                        class="btn btn-sm fw-semibold d-flex align-items-center gap-2"
                        style="background:#f59e0b;color:#fff;border:none;border-radius:10px;box-shadow:0 4px 14px rgba(245,158,11,0.4);padding:8px 16px;"
                        @click="pausePesan"
                    >
                        <i class="fa fa-pause"></i> {{ __('Pause') }}
                    </button>
                    <button
                        class="btn btn-sm fw-semibold d-flex align-items-center gap-2"
                        style="background:#0d9488;color:#fff;border:none;border-radius:10px;box-shadow:0 4px 14px rgba(13,148,136,0.4);padding:8px 16px;"
                        @click="proses"
                    >
                        <i class="fa fa-play"></i> {{ __('Proses') }}
                    </button>
                    <button
                        class="btn btn-sm fw-semibold d-flex align-items-center gap-2"
                        style="background:#ef4444;color:#fff;border:none;border-radius:10px;box-shadow:0 4px 14px rgba(239,68,68,0.4);padding:8px 16px;"
                        @click="deletePesan"
                    >
                        <i class="fa fa-trash"></i> {{ __('Hapus') }}
                    </button>
                </div>
            </div>

            <!-- Trial Quota Indicator -->
            <div v-if="is_trial" class="row mb-4">
                <div class="col-12">
                    <div :class="['alert', quotaClass, 'border-0', 'shadow-sm', 'd-flex', 'align-items-center', 'py-3']" role="alert">
                        <div class="flex-shrink-0 me-3">
                            <i :class="['fas', quotaIcon, 'fa-2x']"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="alert-heading fw-bold mb-0">{{ __('Trial Quota Hari Ini') }}</h6>
                                <span class="badge bg-white text-dark shadow-sm">{{ today_sent }} / {{ trial_limit }} {{ __('pesan') }}</span>
                            </div>
                            <div class="progress shadow-sm" style="height: 10px; background-color: rgba(255,255,255,0.3);">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-white" 
                                     role="progressbar" 
                                     :style="{ width: (today_sent / trial_limit * 100) + '%' }" 
                                     :aria-valuenow="today_sent" 
                                     :aria-valuemin="0" 
                                     :aria-valuemax="trial_limit"></div>
                            </div>
                            <p class="mb-0 mt-2 small opacity-75" v-if="today_sent < trial_limit">
                                <i class="fas fa-info-circle me-1"></i> {{ __('Anda telah menggunakan') }} {{ today_sent }} {{ __('dari jatah') }} {{ trial_limit }} {{ __('pesan harian untuk akun Trial.') }}
                            </p>
                            <p class="mb-0 mt-2 small fw-bold" v-else>
                                <i class="fas fa-exclamation-triangle me-1"></i> {{ __('Batas harian Trial sudah tercapai. Silakan upgrade plan untuk melanjutkan.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <!-- Draft Card -->
                <div class="col-xl-3 col-6">
                    <div style="
                        background: linear-gradient(135deg, #1e1b4b, #312e81);
                        border: 1px solid rgba(99, 102, 241, 0.2);
                        border-radius: 16px;
                        padding: 16px 20px;
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
                        position: relative;
                        overflow: hidden;
                        height: 100%;
                    ">
                        <div style="position: absolute; right: -10px; bottom: -20px; opacity: 0.12; font-size: 5rem; color: #818cf8; pointer-events: none;">
                            <i class="fa fa-envelope-open"></i>
                        </div>
                        <div>
                            <span style="font-size: 0.8rem; font-weight: 600; color: #a5b4fc; text-transform: uppercase; letter-spacing: 0.8px;">
                                {{ __('Draft') }}
                            </span>
                            <h2 style="font-size: 1.85rem; font-weight: 800; color: #ffffff; margin: 4px 0 0 0; line-height: 1;">
                                {{ draft }}
                            </h2>
                        </div>
                        <div style="
                            width: 44px;
                            height: 44px;
                            background: rgba(99, 102, 241, 0.2);
                            border-radius: 12px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 1.25rem;
                            color: #818cf8;
                            border: 1px solid rgba(99, 102, 241, 0.3);
                            z-index: 1;
                        ">
                            <i class="fa fa-envelope-open"></i>
                        </div>
                    </div>
                </div>

                <!-- Pending Card -->
                <div class="col-xl-3 col-6">
                    <div style="
                        background: linear-gradient(135deg, #7c2d12, #78350f);
                        border: 1px solid rgba(245, 158, 11, 0.2);
                        border-radius: 16px;
                        padding: 16px 20px;
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
                        position: relative;
                        overflow: hidden;
                        height: 100%;
                    ">
                        <div style="position: absolute; right: -10px; bottom: -20px; opacity: 0.12; font-size: 5rem; color: #fbbf24; pointer-events: none;">
                            <i class="fa fa-history"></i>
                        </div>
                        <div>
                            <span style="font-size: 0.8rem; font-weight: 600; color: #fef08a; text-transform: uppercase; letter-spacing: 0.8px;">
                                {{ __('Pending') }}
                            </span>
                            <h2 style="font-size: 1.85rem; font-weight: 800; color: #ffffff; margin: 4px 0 0 0; line-height: 1;">
                                {{ pending }}
                            </h2>
                        </div>
                        <div style="
                            width: 44px;
                            height: 44px;
                            background: rgba(245, 158, 11, 0.2);
                            border-radius: 12px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 1.25rem;
                            color: #fbbf24;
                            border: 1px solid rgba(245, 158, 11, 0.3);
                            z-index: 1;
                        ">
                            <i class="fa fa-history"></i>
                        </div>
                    </div>
                </div>

                <!-- Sent Card -->
                <div class="col-xl-3 col-6">
                    <div style="
                        background: linear-gradient(135deg, #022c22, #064e3b);
                        border: 1px solid rgba(16, 185, 129, 0.2);
                        border-radius: 16px;
                        padding: 16px 20px;
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
                        position: relative;
                        overflow: hidden;
                        height: 100%;
                    ">
                        <div style="position: absolute; right: -10px; bottom: -20px; opacity: 0.12; font-size: 5rem; color: #34d399; pointer-events: none;">
                            <i class="fa fa-check-circle"></i>
                        </div>
                        <div>
                            <span style="font-size: 0.8rem; font-weight: 600; color: #a7f3d0; text-transform: uppercase; letter-spacing: 0.8px;">
                                {{ __('Terkirim') }}
                            </span>
                            <h2 style="font-size: 1.85rem; font-weight: 800; color: #ffffff; margin: 4px 0 0 0; line-height: 1;">
                                {{ terkirim }}
                            </h2>
                        </div>
                        <div style="
                            width: 44px;
                            height: 44px;
                            background: rgba(16, 185, 129, 0.2);
                            border-radius: 12px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 1.25rem;
                            color: #34d399;
                            border: 1px solid rgba(16, 185, 129, 0.3);
                            z-index: 1;
                        ">
                            <i class="fa fa-check-circle"></i>
                        </div>
                    </div>
                </div>

                <!-- Failed Card -->
                <div class="col-xl-3 col-6">
                    <div style="
                        background: linear-gradient(135deg, #4c0519, #881337);
                        border: 1px solid rgba(244, 63, 94, 0.2);
                        border-radius: 16px;
                        padding: 16px 20px;
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
                        position: relative;
                        overflow: hidden;
                        height: 100%;
                    ">
                        <div style="position: absolute; right: -10px; bottom: -20px; opacity: 0.12; font-size: 5rem; color: #fb7185; pointer-events: none;">
                            <i class="fa fa-times-circle"></i>
                        </div>
                        <div>
                            <span style="font-size: 0.8rem; font-weight: 600; color: #fecdd3; text-transform: uppercase; letter-spacing: 0.8px;">
                                {{ __('Gagal') }}
                            </span>
                            <h2 style="font-size: 1.85rem; font-weight: 800; color: #ffffff; margin: 4px 0 0 0; line-height: 1;">
                                {{ gagal }}
                            </h2>
                        </div>
                        <div style="
                            width: 44px;
                            height: 44px;
                            background: rgba(244, 63, 94, 0.2);
                            border-radius: 12px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 1.25rem;
                            color: #fb7185;
                            border: 1px solid rgba(244, 63, 94, 0.3);
                            z-index: 1;
                        ">
                            <i class="fa fa-times-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End of Card Row -->
            <!-- Table -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="card border-0 shadow-sm" style="border-radius:16px;overflow:hidden;">
                        <div class="card-body px-4 pt-4 pb-3">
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
                            <div class="table-responsive">
                                <a-table
                                    class="stripped table-hover"
                                    :columns="columns"
                                    :data-source="data"
                                    :pagination="{
                                        pageSize: pageSize,
                                        current: currentPage,
                                        total: total,
                                        showSizeChanger: true,
                                        showQuickJumper: true,
                                    }"
                                    @change="handleTableChange"
                                >
                                    <template
                                        #bodyCell="{ column, record, index }"
                                    >
                                        <template v-if="column.key === 'no'">
                                            <div>
                                                {{
                                                    index +
                                                    1 +
                                                    (currentPage - 1) * pageSize
                                                }}
                                            </div>
                                        </template>
                                        <template
                                            v-if="column.key === 'status'"
                                        >
                                            <div class="text-center">
                                                <span
                                                    v-if="record.status == '1'"
                                                    :class="record.sending_mode === 'mobile' ? 'btn btn-sm btn-info' : 'btn btn-sm btn-warning'"
                                                >
                                                    {{ record.sending_mode === 'mobile' ? __('Menunggu Agent') : __('Proses') }}
                                                </span>
                                                <span
                                                    v-else-if="
                                                        record.status == '2'
                                                    "
                                                    class="btn btn-success"
                                                >
                                                    {{ __('Terkirim') }}
                                                </span>
                                                <span
                                                    v-else-if="
                                                        record.status == '3'
                                                    "
                                                    class="btn btn-danger"
                                                >
                                                    {{ __('Gagal') }}
                                                </span>
                                                <span
                                                    v-else-if="
                                                        record.status == '4'
                                                    "
                                                    :class="record.sending_mode === 'mobile' ? 'btn btn-sm btn-info' : 'btn btn-sm btn-danger'"
                                                >
                                                    {{ record.sending_mode === 'mobile' ? __('Menunggu Agent') : __('Gagal') }}
                                                </span>
                                                <span
                                                    v-else-if="
                                                        record.status == '5'
                                                    "
                                                    class="btn btn-secondary"
                                                >
                                                    {{ __('Pause') }}
                                                </span>
                                                <span
                                                    v-else-if="
                                                        record.status == '0'
                                                    "
                                                    class="btn btn-info"
                                                    >{{ __('Draft') }}</span
                                                >
                                                <span
                                                    v-else-if="
                                                        record.status == '9'
                                                    "
                                                    class="btn btn-sm btn-primary"
                                                >
                                                    {{ __('Sedang Diproses') }}
                                                </span>
                                                <span
                                                    v-else-if="
                                                        record.status == '6'
                                                    "
                                                    class="btn btn-sm btn-warning text-dark"
                                                >
                                                    <i class="fas fa-mobile-alt me-1"></i>{{ __('Diproses (APK)') }}
                                                </span>
                                                <span
                                                    v-else
                                                    class="btn btn-sm btn-outline-secondary"
                                                >
                                                    {{ record.status === null || record.status === '' ? __('Menunggu') : __('Status') + ': ' + record.status }}
                                                </span>
                                            </div>
                                        </template>

                                        <template
                                            v-if="column.key === 'Action'"
                                        >
                                            <div class="text-center">
                                                <button
                                                    v-if="record.status == '1' || record.status == '9'"
                                                    class="btn btn-sm btn-warning"
                                                    @click="
                                                        pausePerPesan(record.id)
                                                    "
                                                >
                                                    <i class="fa fa-pause"></i>
                                                </button>
                                                <button
                                                    v-else-if="
                                                        (record.status == '0') |
                                                            (record.status ==
                                                                '5') |
                                                            (record.status ==
                                                                '3') |
                                                            (record.status ==
                                                                '4')
                                                    "
                                                    class="btn btn-sm btn-success"
                                                    @click="
                                                        prosesPerPesan(
                                                            record.id
                                                        )
                                                    "
                                                >
                                                    <i class="fa fa-play"></i>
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
                                        </template>
                                    </template>
                                </a-table>

                                <!-- <div class="d-flex justify-content-between mt-3">
                                  <div>
                                      <vue-awesome-paginate :total-items="total" v-model="currentPage"
                                          :items-per-page="10" :max-pages-shown="5" @click="onChange" />
                                  </div>
                                  <div>
                                      <p class="text-muted mb-0" :key="currentPage">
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
            <div class="row mt-4 mb-5">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-3">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center" style="cursor: pointer;" @click="showGuide = !showGuide">
                            <h4 class="card-title text-primary fw-bold mb-0">
                                <i class="fas fa-bullhorn me-2"></i>{{ __('Mengenal Fitur Blast Pesan') }}
                            </h4>
                            <button class="btn btn-sm btn-outline-secondary border-0 text-muted p-1">
                                <i class="fas" :class="showGuide ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                            </button>
                        </div>
                        <div v-show="showGuide" class="card-body px-4 pb-4">
                            <p class="text-muted mb-4">{{ __('Fitur Blast memungkinkan kamu mengirim pesan massal ke banyak nomor sekaligus secara otomatis. Kamu bisa memantau prosesnya secara real-time di bawah ini.') }}</p>
                            
                            <div class="row g-4">
                                <!-- 1. Draft -->
                                <div class="col-lg-3 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                        <div class="flex-shrink-0 me-3 text-warning">
                                            <i class="fas fa-file-alt fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Status Draft') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Pesan yang baru kamu buat dan belum dikirim. Klik') }} <strong>{{ __('Proses Pesan') }}</strong> {{ __('untuk mulai mengirim.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 2. Pending -->
                                <div class="col-lg-3 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3 text-info">
                                            <i class="fas fa-clock fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Status Pending') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Pesan sedang mengantri di server untuk dikirim satu per satu agar lebih aman (Anti-Banned).') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Terkirim -->
                                <div class="col-lg-3 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3 text-success">
                                            <i class="fas fa-check-circle fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Status Terkirim') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Pesan sudah berhasil keluar dari sistem kami menuju nomor tujuan kamu.') }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- 4. Gagal -->
                                <div class="col-lg-3 col-md-6">
                                    <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                         <div class="flex-shrink-0 me-3 text-danger">
                                            <i class="fas fa-times-circle fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-dark mb-1">{{ __('Status Gagal') }}</h6>
                                            <p class="small text-secondary mb-0">{{ __('Biasanya terjadi jika nomor tujuan salah atau device kamu sedang terputus (Offline).') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="alert alert-warning mt-4 mb-0 border-0 bg-warning-subtle text-warning-emphasis rounded-3">
                                <i class="fas fa-shield-alt me-2"></i><strong>{{ __('Tips Aman Blast:') }}</strong> {{ __('Gunakan jeda pengiriman (Delay) yang cukup antar pesan untuk menjaga keamanan akun WhatsApp kamu. Jangan mengirim pesan yang sama ke ribuan nomor sekaligus dalam waktu yang sangat singkat.') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Premium Modal: Proses Pesan -->
    <div v-if="modalPesan" class="modal" tabindex="-1" style="display:block; background:rgba(0,0,0,0.55); z-index:1050;">
        <div class="modal-dialog modal-dialog-centered" style="max-width:480px">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden">
                <div class="modal-header border-0 px-4 pt-4 pb-3" style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 100%)">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-play-circle text-info" style="font-size:1.25rem;"></i>
                        <h5 class="modal-title mb-0 text-white fw-bold">{{ __('Proses Pesan') }}</h5>
                    </div>
                    <button
                        type="button"
                        class="btn-close"
                        style="filter: invert(1) grayscale(1) brightness(2); opacity: 0.8;"
                        @click="cancelProcessing"
                    ></button>
                </div>
                <div class="modal-body px-4 pt-3 pb-4" style="background:#f8fafc">
                    <form @submit.prevent="processMessages">
                        <div class="form-group mb-4">
                            <label for="type" class="form-label fw-semibold text-secondary mb-2" style="font-size: 0.85rem;">{{ __('Pilih Pesan') }}</label>
                            <select
                                class="form-select border-0 shadow-sm"
                                style="border-radius:10px; padding:10px 14px; background:#ffffff; border:1px solid #e2e8f0; font-size: 0.9rem;"
                                v-model="form.type"
                                id="type"
                            >
                                <option value="" disabled>{{ __('Pilih Pesan') }}</option>
                                <option value="0">{{ __('Pesan Draft') }} ({{ draft }})</option>
                                <option value="5">{{ __('Pesan Pause') }} ({{ pause }})</option>
                                <option value="3">{{ __('Pesan Gagal') }} ({{ gagal }})</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button
                                type="button"
                                class="btn btn-sm fw-semibold"
                                style="background:#6b7280;color:#fff;border:none;border-radius:10px;box-shadow:0 4px 14px rgba(107,114,128,0.3);padding:8px 20px;"
                                @click="cancelProcessing"
                            >
                                {{ __('Batal') }}
                            </button>
                            <button 
                                type="submit" 
                                class="btn btn-sm fw-semibold"
                                style="background:#0d9488;color:#fff;border:none;border-radius:10px;box-shadow:0 4px 14px rgba(13,148,136,0.4);padding:8px 20px;"
                            >
                                <i class="fa fa-play me-1"></i> {{ __('Proses') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Premium Modal: Hapus Pesan -->
    <div v-if="modalDelete" class="modal" tabindex="-1" style="display:block; background:rgba(0,0,0,0.55); z-index:1050;">
        <div class="modal-dialog modal-dialog-centered" style="max-width:480px">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden">
                <div class="modal-header border-0 px-4 pt-4 pb-3" style="background:linear-gradient(135deg,#4c0519 0%,#881337 100%)">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-trash-alt text-danger-emphasis" style="font-size:1.25rem; color:#fecdd3;"></i>
                        <h5 class="modal-title mb-0 text-white fw-bold">{{ __('Hapus Pesan') }}</h5>
                    </div>
                    <button
                        type="button"
                        class="btn-close"
                        style="filter: invert(1) grayscale(1) brightness(2); opacity: 0.8;"
                        @click="cancelProcessing"
                    ></button>
                </div>
                <div class="modal-body px-4 pt-3 pb-4" style="background:#f8fafc">
                    <form @submit.prevent="processDelete">
                        <div class="form-group mb-4">
                            <label for="type" class="form-label fw-semibold text-secondary mb-2" style="font-size: 0.85rem;">{{ __('Pilih Pesan') }}</label>
                            <select
                                class="form-select border-0 shadow-sm"
                                style="border-radius:10px; padding:10px 14px; background:#ffffff; border:1px solid #e2e8f0; font-size: 0.9rem;"
                                v-model="form.type"
                                id="type"
                            >
                                <option value="" disabled>{{ __('Pilih Pesan') }}</option>
                                <option value="all">{{ __('Semua Pesan') }} ({{ total_pesan }})</option>
                                <option value="0">{{ __('Pesan Draft') }} ({{ draft }})</option>
                                <option value="1">{{ __('Pesan Pending') }} ({{ pending }})</option>
                                <option value="9">{{ __('Pesan Sedang Diproses') }} ({{ diproses }})</option>
                                <option value="2">{{ __('Pesan Terkirim') }} ({{ terkirim }})</option>
                                <option value="3">{{ __('Pesan Gagal') }} ({{ gagal }})</option>
                                <option value="5">{{ __('Pesan Pause') }} ({{ pause }})</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button
                                type="button"
                                class="btn btn-sm fw-semibold"
                                style="background:#6b7280;color:#fff;border:none;border-radius:10px;box-shadow:0 4px 14px rgba(107,114,128,0.3);padding:8px 20px;"
                                @click="cancelProcessing"
                            >
                                {{ __('Batal') }}
                            </button>
                            <button 
                                type="submit" 
                                class="btn btn-sm fw-semibold"
                                style="background:#ef4444;color:#fff;border:none;border-radius:10px;box-shadow:0 4px 14px rgba(239,68,68,0.4);padding:8px 20px;"
                            >
                                <i class="fa fa-trash me-1"></i> {{ __('Hapus') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL NEW BLAST (POPUP STYLE) -->
    <div v-if="modalNewBlast" class="modal" tabindex="-1" style="display:block; background:rgba(0,0,0,0.6); z-index:1050; overflow-y:auto; padding: 20px 0;">
        <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width:900px; margin: 24px auto;">
            <div class="modal-content border-0 shadow-lg" style="border-radius:20px; overflow:hidden;">
                <!-- MODAL HEADER -->
                <div class="modal-header border-0 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2" 
                     style="background:linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:40px; height:40px; background:rgba(255,255,255,0.15); flex-shrink:0;">
                             <i class="fas fa-paper-plane" style="color:#c7d2fe; font-size:1.1rem;"></i>
                        </div>
                        <div>
                            <h4 class="modal-title mb-0 fw-bold text-white" style="font-size:1.2rem;">{{ __('Buat Pesan Massal') }}</h4>
                            <p class="mb-0 text-white-50 small" style="font-size:0.78rem;">{{ __('Kirim pesan blast terprogram dengan personalisasi') }}</p>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white shadow-none" @click="modalNewBlast = false" style="background: none; border: none; color: white; font-size: 1.5rem; line-height: 1;" aria-label="Close">×</button>
                </div>
                
                <!-- MODAL BODY -->
                <form @submit.prevent="submitBlastForm">
                    <div class="modal-body px-4 py-4" style="background:#f8fafc; max-height:70vh; overflow-y:auto;">
                        <div class="row g-3 mb-3">
                            <!-- Jalur Pengiriman -->
                            <div :class="blastForm.sending_mode === 'cloud' ? 'col-md-4' : 'col-md-6'">
                                <label for="sending_mode" class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ __('Jalur Pengiriman') }}</label>
                                <select
                                    v-model="blastForm.sending_mode"
                                    @change="blastForm.sending_mode === 'mobile' ? (blastForm.device = '', blastForm.metode === 'Kontak' ? blastForm.metode = '' : null) : null"
                                    class="form-select border-0 shadow-sm"
                                    style="border-radius:12px; border:1px solid #cbd5e1; background:#ffffff; padding:10px 14px; font-size:0.88rem;"
                                    id="sending_mode"
                                    required
                                >
                                    <option value="cloud">{{ __('Cloud API (Cepat & Praktis)') }}</option>
                                    <option value="mobile">{{ __('Mobile Agent (Paling Aman)') }}</option>
                                </select>
                            </div>

                            <!-- Device Select -->
                            <div class="col-md-4" v-if="blastForm.sending_mode === 'cloud'">
                                <label for="device" class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">
                                    {{ __('Perangkat') }}
                                </label>
                                <select
                                    v-model="blastForm.device"
                                    class="form-select border-0 shadow-sm flex-grow-1"
                                    :style="{ color: blastForm.device === '' ? '#94a3b8' : '#334155' }"
                                    style="border-radius:12px; border:1px solid #cbd5e1; background:#ffffff; padding:10px; font-size:0.88rem;"
                                    id="device"
                                    :required="blastForm.sending_mode === 'cloud'"
                                >
                                    <option value="" disabled selected>{{ __('Pilih Device') }}</option>
                                    <option
                                        v-for="device in devices"
                                        :key="device.id"
                                        :value="device.id"
                                    >
                                        {{ device.phone }} {{ device.name }}
                                    </option>
                                </select>
                            </div>

                            <!-- Metode Input -->
                            <div :class="blastForm.sending_mode === 'cloud' ? 'col-md-4' : 'col-md-6'">
                                <label for="metode" class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ __('Metode Input') }}</label>
                                <select
                                    v-model="blastForm.metode"
                                    class="form-select border-0 shadow-sm"
                                    :style="{ color: blastForm.metode === '' ? '#94a3b8' : '#334155' }"
                                    style="border-radius:12px; border:1px solid #cbd5e1; background:#ffffff; padding:10px 14px; font-size:0.88rem;"
                                    id="metode"
                                    required
                                >
                                    <option value="" disabled selected>{{ __('Pilih Metode') }}</option>
                                    <option value="Manual">{{ __('Manual') }}</option>
                                    <option value="Excel">{{ __('Excel') }}</option>
                                    <option value="Kontak" v-if="blastForm.sending_mode !== 'mobile'">{{ labels.metodeKontak }}</option>
                                </select>
                            </div>
                        </div>

                        <!-- Input Berdasarkan Metode -->
                        <div class="row g-3 mb-3" v-if="blastForm.metode">
                            <!-- Metode Excel -->
                            <div class="col-md-12" v-if="blastForm.metode == 'Excel'">
                                <div class="form-group">
                                    <label for="file" class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ __('Upload File Excel') }}</label>
                                    <input
                                        type="file"
                                        @change="handleFileUpload"
                                        accept=".xlsx,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel"
                                        class="form-control border-0 shadow-sm mb-2"
                                        style="border-radius:12px; border:1px solid #cbd5e1; background:#ffffff; padding:8px 12px; font-size:0.88rem;"
                                        id="file"
                                        required
                                    />
                                    <a href="/File_Kirim_Upload.xlsx" download class="small fw-bold text-primary" style="text-decoration:none;">
                                        <i class="fa fa-download me-1"></i>{{ __('Unduh Contoh Excel') }}
                                    </a>
                                </div>
                            </div>

                            <!-- Metode Manual -->
                            <div class="col-md-12" v-if="blastForm.metode == 'Manual'">
                                <div class="form-group">
                                    <label for="nomor" class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ __('Nomor Penerima') }}</label>
                                    <input
                                        type="text"
                                        v-model="blastForm.nomor"
                                        :placeholder="__('Contoh: 62812345678')"
                                        class="form-control border-0 shadow-sm"
                                        style="border-radius:12px; border:1px solid #cbd5e1; background:#ffffff; padding:10px 14px; font-size:0.88rem;"
                                        id="nomor"
                                        required
                                    />
                                </div>
                            </div>

                            <!-- Metode Kontak -->
                            <div class="col-md-12" v-if="blastForm.metode == 'Kontak'">
                                <div class="form-group">
                                    <label for="category" class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ labels.categoryLabel }}</label>
                                    <select
                                        class="form-select border-0 shadow-sm"
                                        :style="{ color: blastForm.category === '' ? '#94a3b8' : '#334155' }"
                                        style="border-radius:12px; border:1px solid #cbd5e1; background:#ffffff; padding:10px 14px; font-size:0.88rem;"
                                        v-model="blastForm.category"
                                        id="category"
                                        required
                                    >
                                        <option selected disabled value="">{{ __('Pilih Kategori') }}</option>
                                        <option
                                            v-for="item in category"
                                            :value="item.category"
                                            :key="item.category"
                                        >
                                            {{ item.category }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Filter Tambahan Kontak (Agama, Jenis Kelamin, Pekerjaan) -->
                        <div class="row g-3 mb-3" v-if="blastForm.metode == 'Kontak'">
                            <div class="col-md-3 col-6">
                                <div class="form-group">
                                    <label for="agama" class="form-label fw-bold text-secondary mb-1" style="font-size:0.8rem;">{{ __('Agama') }}</label>
                                    <select
                                        v-model="blastForm.agama"
                                        id="agama"
                                        class="form-select border-0 shadow-sm"
                                        :style="{ color: blastForm.agama === '' ? '#94a3b8' : '#334155' }"
                                        style="border-radius:10px; border:1px solid #cbd5e1; font-size:0.85rem;"
                                    >
                                        <option value="" selected>{{ __('Semua') }}</option>
                                        <option v-for="item in agama" :value="item.agama" :key="item.agama">{{ item.agama }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="form-group">
                                    <label for="jenis_kelamin" class="form-label fw-bold text-secondary mb-1" style="font-size:0.8rem;">{{ __('Jenis Kelamin') }}</label>
                                    <select
                                        v-model="blastForm.jenis_kelamin"
                                        id="jenis_kelamin"
                                        class="form-select border-0 shadow-sm"
                                        :style="{ color: blastForm.jenis_kelamin === '' ? '#94a3b8' : '#334155' }"
                                        style="border-radius:10px; border:1px solid #cbd5e1; font-size:0.85rem;"
                                    >
                                        <option value="" selected>{{ __('Semua') }}</option>
                                        <option v-for="item in jenisKelamin" :value="item.jenis_kelamin" :key="item.jenis_kelamin">{{ item.jenis_kelamin }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label for="pekerjaan" class="form-label fw-bold text-secondary mb-1" style="font-size:0.8rem;">{{ __('Pekerjaan') }}</label>
                                    <select
                                        v-model="blastForm.pekerjaan"
                                        id="pekerjaan"
                                        class="form-select border-0 shadow-sm"
                                        :style="{ color: blastForm.pekerjaan === '' ? '#94a3b8' : '#334155' }"
                                        style="border-radius:10px; border:1px solid #cbd5e1; font-size:0.85rem;"
                                    >
                                        <option value="" selected>{{ __('Semua') }}</option>
                                        <option v-for="item in formPekerjaan" :value="item.pekerjaan" :key="item.pekerjaan">{{ item.pekerjaan }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Filter Wilayah (Provinsi, Kabupaten, Kecamatan) -->
                        <div class="row g-3 mb-3" v-if="blastForm.metode == 'Kontak'">
                            <div class="col-md-4 col-12">
                                <div class="form-group">
                                    <label for="provinsi" class="form-label fw-bold text-secondary mb-1" style="font-size:0.8rem;">{{ __('Provinsi') }}</label>
                                    <select
                                        v-model="blastForm.provinsi"
                                        class="form-select border-0 shadow-sm"
                                        :style="{ color: blastForm.provinsi === '' ? '#94a3b8' : '#334155' }"
                                        style="border-radius:10px; border:1px solid #cbd5e1; font-size:0.85rem;"
                                    >
                                        <option value="" selected>{{ __('Semua') }}</option>
                                        <option v-for="item in provinsi" :value="item.id" :key="item.name">{{ item.name }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="form-group">
                                    <label for="kabupaten" class="form-label fw-bold text-secondary mb-1" style="font-size:0.8rem;">{{ __('Kabupaten') }}</label>
                                    <select
                                        v-model="blastForm.kabupaten"
                                        class="form-select border-0 shadow-sm"
                                        :style="{ color: blastForm.kabupaten === '' ? '#94a3b8' : '#334155' }"
                                        style="border-radius:10px; border:1px solid #cbd5e1; font-size:0.85rem;"
                                    >
                                        <option value="" selected>{{ __('Semua') }}</option>
                                        <option v-for="item in filteredKabupaten" :value="item.id" :key="item.id">{{ item.full_name }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 col-12">
                                <div class="form-group">
                                    <label for="kecamatan" class="form-label fw-bold text-secondary mb-1" style="font-size:0.8rem;">{{ __('Kecamatan') }}</label>
                                    <select
                                        v-model="blastForm.kecamatan"
                                        class="form-select border-0 shadow-sm"
                                        :style="{ color: blastForm.kecamatan === '' ? '#94a3b8' : '#334155' }"
                                        style="border-radius:10px; border:1px solid #cbd5e1; font-size:0.85rem;"
                                    >
                                        <option value="" selected>{{ __('Semua') }}</option>
                                        <option v-for="item in filteredKecamatan" :value="item.id" :key="item.id">{{ item.name }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Lampiran Gambar & Tanggal -->
                        <div class="row g-3 mb-3">
                            <div :class="blastForm.category == 'response' ? 'col-md-6' : 'col-md-12'">
                                <div class="form-group">
                                    <label for="image" class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ __('File Lampiran (Opsional)') }}</label>
                                    <div class="modern-file-upload position-relative d-flex align-items-center p-3 shadow-sm" style="border: 2px dashed #cbd5e1; border-radius: 12px; background-color: #f8fafc; transition: all 0.3s ease;">
                                        <input
                                            type="file"
                                            @change="imageUpload"
                                            class="position-absolute w-100 h-100 opacity-0"
                                            style="top: 0; left: 0; cursor: pointer; z-index: 10;"
                                            id="image"
                                            accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt"
                                        />
                                        <div class="d-flex align-items-center w-100">
                                            <div class="icon-wrap bg-white rounded-circle shadow-sm d-flex justify-content-center align-items-center me-3" style="width: 48px; height: 48px;">
                                                <i class="fa fa-cloud-upload-alt text-primary fs-5"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.9rem;" v-if="!blastForm.image">{{ __('Klik atau seret file ke sini') }}</h6>
                                                <h6 class="mb-0 fw-bold text-primary" style="font-size: 0.9rem;" v-else>{{ blastForm.image.name }}</h6>
                                                <p class="mb-0 text-muted" style="font-size: 0.75rem;">{{ __('Mendukung format JPG, PNG, PDF, DOCX') }}</p>
                                            </div>
                                            <div v-if="blastForm.image" class="ms-auto text-success">
                                                <i class="fa fa-check-circle fs-5"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6" v-if="blastForm.category == 'response'">
                                <div class="form-group">
                                    <label class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ __('Mulai Tanggal') }}</label>
                                    <input
                                        v-model="blastForm.dari_tgl"
                                        class="form-control border-0 shadow-sm"
                                        style="border-radius:12px; border:1px solid #cbd5e1; font-size:0.88rem;"
                                        type="date"
                                    />
                                </div>
                            </div>
                            <div class="col-md-3 col-6" v-if="blastForm.category == 'response'">
                                <div class="form-group">
                                    <label class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ __('Sampai Tanggal') }}</label>
                                    <input
                                        v-model="blastForm.ke_tgl"
                                        class="form-control border-0 shadow-sm"
                                        style="border-radius:12px; border:1px solid #cbd5e1; font-size:0.88rem;"
                                        type="date"
                                    />
                                </div>
                            </div>
                        </div>

                        <!-- Konten Pesan Textarea -->
                        <div class="row mb-2">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label for="message" class="form-label fw-bold text-secondary mb-0" style="font-size:0.95rem;">
                                            <i class="far fa-edit text-primary me-1"></i>{{ __('Pesan') }}
                                        </label>
                                        <TemplateSelector @selected="onTemplateSelected" />
                                    </div>
                                    <textarea
                                        ref="messageInput"
                                        class="form-control border-0 shadow-sm"
                                        style="border-radius:12px; border:1px solid #cbd5e1; background:#ffffff; padding:14px; min-height:180px; font-size:0.92rem; line-height:1.5; resize:vertical;"
                                        v-model="blastForm.message"
                                        :placeholder="__('Tulis isi pesan Anda di sini...')"
                                        required
                                        rows="10"
                                        id="message"
                                    ></textarea>
                                    <p class="small text-muted mt-2 mb-2" v-if="blastForm.category == 'response'">
                                        {{ __('Kategori response terkadang belum memiliki data') }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Spintax Badges -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <h6 class="fw-bold text-secondary mb-2" style="font-size:0.8rem; letter-spacing:0.05em; text-transform:uppercase;">
                                    {{ __('Sisipkan Tag Personalisasi') }}
                                </h6>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" @click="addText('[name]')" class="btn btn-sm shadow-sm animate-btn" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff; transition: all 0.2s;">+ {{ __('Nama') }}</button>
                                    <button type="button" @click="addText('[phone]')" class="btn btn-sm shadow-sm animate-btn" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff; transition: all 0.2s;">+ {{ __('Nomor') }}</button>
                                    <button type="button" @click="addText('[kota]')" class="btn btn-sm shadow-sm animate-btn" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff; transition: all 0.2s;">+ {{ __('Kota') }}</button>
                                    <button type="button" @click="addText('[provinsi]')" class="btn btn-sm shadow-sm animate-btn" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff; transition: all 0.2s;">+ {{ __('Provinsi') }}</button>
                                    <button type="button" @click="addText('[kecamatan]')" class="btn btn-sm shadow-sm animate-btn" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff; transition: all 0.2s;">+ {{ __('Kecamatan') }}</button>
                                    <button type="button" @click="addText('[salam]')" class="btn btn-sm shadow-sm animate-btn" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff; transition: all 0.2s;">+ {{ __('Salam Waktu') }}</button>
                                    <button type="button" @click="addText(labels.spintaxPekerjaanTag)" class="btn btn-sm shadow-sm animate-btn" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff; transition: all 0.2s;">+ {{ __('Pekerjaan') }}</button>
                                    <button type="button" @click="addText('[agama]')" class="btn btn-sm shadow-sm animate-btn" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff; transition: all 0.2s;">+ {{ __('Agama') }}</button>
                                </div>
                            </div>
                        </div>

                        <!-- Interval Settings (v-if != Manual && sending_mode != mobile) -->
                        <div v-if="blastForm.metode != 'Manual' && blastForm.metode != '' && blastForm.sending_mode !== 'mobile'" class="pt-3 border-top" style="border-color:#e2e8f0 !important;">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <h5 class="fw-bold text-dark mb-2" style="font-size:0.95rem;">
                                        <i class="fas fa-hourglass-half text-warning me-1"></i>{{ __('Interval Antar Pesan') }}
                                    </h5>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <div class="input-group shadow-sm" style="border-radius:10px; overflow:hidden; border: 1px solid #cbd5e1;">
                                                <input type="number" class="form-control border-0 shadow-none" style="padding:10px; font-size:0.88rem;" v-model="blastForm.min" id="min" required />
                                                <span class="input-group-text border-0 bg-white small text-muted">{{ __('min (s)') }}</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="input-group shadow-sm" style="border-radius:10px; overflow:hidden; border: 1px solid #cbd5e1;">
                                                <input type="number" class="form-control border-0 shadow-none" style="padding:10px; font-size:0.88rem;" v-model="blastForm.max" id="max" required />
                                                <span class="input-group-text border-0 bg-white small text-muted">{{ __('max (s)') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <h5 class="fw-bold text-dark mb-2" style="font-size:0.95rem;">
                                        <i class="fas fa-pause-circle text-danger me-1"></i>{{ __('Jeda Istirahat Blast') }}
                                    </h5>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <div class="input-group shadow-sm" style="border-radius:10px; overflow:hidden; border: 1px solid #cbd5e1;">
                                                <input type="number" class="form-control border-0 shadow-none" style="padding:10px; font-size:0.88rem;" v-model="blastForm.jumlah_pesan" id="jumlah_pesan" required />
                                                <span class="input-group-text border-0 bg-white small text-muted">{{ __('pesan') }}</span>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="input-group shadow-sm" style="border-radius:10px; overflow:hidden; border: 1px solid #cbd5e1;">
                                                <input type="number" class="form-control border-0 shadow-none" style="padding:10px; font-size:0.88rem;" v-model="blastForm.jeda" id="jeda" required />
                                                <span class="input-group-text border-0 bg-white small text-muted">{{ __('detik') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Info untuk Mobile Agent -->
                        <div v-if="blastForm.metode != 'Manual' && blastForm.metode != '' && blastForm.sending_mode === 'mobile'" class="pt-3 border-top" style="border-color:#e2e8f0 !important;">
                            <div class="alert alert-info border-0 bg-soft-info rounded-3 mb-0">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-mobile-alt mt-1 me-2 text-info"></i>
                                    <div>
                                        <strong class="small">{{ __('Mode Mobile Agent') }}</strong>
                                        <p class="small mb-0 mt-1">{{ __('Interval dan jeda istirahat dikelola langsung oleh aplikasi Mobile Agent di HP Anda. Anda tidak perlu mengatur pengaturan tersebut di sini.') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- FOOTER ACTIONS -->
                    <div class="modal-footer border-0 px-4 py-3 d-flex justify-content-end gap-2" style="background:#f1f5f9;">
                        <button
                            type="button"
                            class="btn btn-sm fw-semibold"
                            style="background:#6b7280; color:#fff; border:none; border-radius:10px; box-shadow:0 4px 14px rgba(107,114,128,0.3); padding:8px 20px;"
                            @click="modalNewBlast = false"
                        >
                            {{ __('Batal') }}
                        </button>
                        <button 
                            type="submit" 
                            class="btn btn-sm fw-semibold"
                            style="background:#6366f1; color:#fff; border:none; border-radius:10px; box-shadow:0 4px 14px rgba(99,102,241,0.4); padding:8px 20px;"
                            :disabled="isLoading"
                        >
                            <i v-if="isLoading" class="fa fa-spinner fa-spin me-1"></i>
                            <i v-else class="fa fa-paper-plane me-1"></i> {{ blastForm.sending_mode === 'mobile' ? __('Simpan Pesan') : __('Simpan Draft Pesan') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script>
import Pusher from "pusher-js";
import Swal from "sweetalert2";
import { Inertia } from "@inertiajs/inertia";
import axios from "axios";
import CrmTabs from "@/Components/CrmTabs.vue";
import TemplateSelector from "./Components/TemplateSelector.vue";

export default {
    components: {
        CrmTabs,
        TemplateSelector,
    },
    props: ["settings", "draft", "pending", "terkirim", "gagal", "pause", "diproses", "total_pesan", "uid", "is_trial", "trial_limit", "today_sent", "devices", "category", "jenisKelamin", "formPekerjaan", "provinsi", "agama"],

    data() {
        return {
            isLoading: false,
            showGuide: false,
            total: 0,
            currentPage: 1,
            data: this.settings || [],
            pageSize: 10,
            modalPesan: false,
            form: {
                type: "",
            },
            modalDelete: false,
            modalNewBlast: false,
            isLoadingNewBlast: false,
            systemMode: localStorage.getItem('attendance_system_mode') || 'corporate',
            blastForm: {
                category: "",
                file: null,
                image: "",
                message: "",
                min: 30,
                max: 60,
                device: "",
                metode: "",
                nomor: "",
                dari_tgl: "",
                ke_tgl: "",
                jeda: 120,
                jumlah_pesan: 10,
                agama: "",
                jenis_kelamin: "",
                pekerjaan: "",
                provinsi: "",
                kabupaten: "",
                kecamatan: "",
                sending_mode: "cloud",
            },
            kabupatenList: [],
            kecamatanList: [],
            loadingKabupaten: false,
            loadingKecamatan: false,
        };
    },
    computed: {
        columns() {
            return [
                {
                    title: this.__("No"),
                    key: "no",
                    scopedSlots: { customRender: "no" },
                },
                {
                    title: this.__("Phone"),
                    key: "phone",
                    dataIndex: "phone",
                },
                {
                    title: this.__("Pesan"),
                    key: "message",
                    dataIndex: "message",
                    customRender: ({ text }) => {
                        const maxLength = 50;
                        return text.length > maxLength
                            ? `${text.substring(0, maxLength)}...`
                            : text;
                    },
                },
                {
                    title: this.__("Status"),
                    key: "status",
                    scopedSlots: { customRender: "status" },
                },
                {
                    title: this.__("Action"),
                    key: "Action",
                    scopedSlots: { customRender: "Action" },
                },
            ];
        },
        hasSettingsData() {
            return this.settings && Array.isArray(this.settings.data);
        },
        quotaClass() {
            if (this.today_sent >= this.trial_limit) return 'alert-danger text-white bg-danger';
            if (this.today_sent >= this.trial_limit * 0.8) return 'alert-warning text-dark bg-warning';
            return 'alert-success text-white bg-success';
        },
        quotaIcon() {
            if (this.today_sent >= this.trial_limit) return 'fa-exclamation-circle';
            if (this.today_sent >= this.trial_limit * 0.8) return 'fa-exclamation-triangle';
            return 'fa-check-circle';
        },
        labels() {
            const mode = this.systemMode || 'corporate';
            if (mode === 'school') {
                return {
                    metodeKontak: this.__('Siswa / Wali Murid'),
                    categoryLabel: this.__('Kelas / Angkatan'),
                    objectName: this.__('Siswa / Wali'),
                    spintaxPekerjaan: this.__('Kelas'),
                    spintaxPekerjaanTag: '[kelas]',
                    introDesc: this.__('Gunakan fitur personalisasi agar pesan pengumuman sekolah tidak dianggap spam oleh WhatsApp dan lebih dihargai oleh wali murid atau siswa.'),
                    guideName: this.__('Nama Siswa / Wali'),
                    guideTag: '[nama]'
                };
            } else if (mode === 'healthcare') {
                return {
                    metodeKontak: this.__('Pasien / Rekam Medis'),
                    categoryLabel: this.__('Keluhan / Poli'),
                    objectName: this.__('Pasien'),
                    spintaxPekerjaan: this.__('Keluhan/Poli'),
                    spintaxPekerjaanTag: '[keluhan]',
                    introDesc: this.__('Gunakan fitur personalisasi agar pesan pengingat jadwal tidak dianggap spam oleh WhatsApp dan lebih dihargai oleh pasien Anda.'),
                    guideName: this.__('Nama Pasien'),
                    guideTag: '[nama]'
                };
            } else if (mode === 'community') {
                return {
                    metodeKontak: this.__('Anggota / Jemaah'),
                    categoryLabel: this.__('Divisi / Komisi'),
                    objectName: this.__('Anggota'),
                    spintaxPekerjaan: this.__('Grup/Divisi'),
                    spintaxPekerjaanTag: '[divisi]',
                    introDesc: this.__('Gunakan fitur personalisasi agar pesan undangan kegiatan tidak dianggap spam oleh WhatsApp dan lebih dihargai oleh anggota.'),
                    guideName: this.__('Nama Anggota'),
                    guideTag: '[nama]'
                };
            } else if (mode === 'hospitality') {
                return {
                    metodeKontak: this.__('Tamu / Penyewa Kamar'),
                    categoryLabel: this.__('Kamar / Blok'),
                    objectName: this.__('Tamu / Penyewa'),
                    spintaxPekerjaan: this.__('Nomor Kamar'),
                    spintaxPekerjaanTag: '[kamar]',
                    introDesc: this.__('Gunakan fitur personalisasi agar pesan tagihan bulanan tidak dianggap spam oleh WhatsApp dan lebih direspon oleh penyewa kamar.'),
                    guideName: this.__('Nama Tamu / Penyewa'),
                    guideTag: '[nama]'
                };
            } else if (mode === 'automotive') {
                return {
                    metodeKontak: this.__('Pelanggan Bengkel'),
                    categoryLabel: this.__('Tipe Kendaraan'),
                    objectName: this.__('Pelanggan Bengkel'),
                    spintaxPekerjaan: this.__('Plat Kendaraan'),
                    spintaxPekerjaanTag: '[plat_nomor]',
                    introDesc: this.__('Gunakan fitur personalisasi agar pesan pengingat servis berkala tidak dianggap spam oleh WhatsApp dan lebih dihargai oleh pelanggan bengkel.'),
                    guideName: this.__('Nama Pelanggan'),
                    guideTag: '[nama]'
                };
            } else if (mode === 'wellness') {
                return {
                    metodeKontak: this.__('Member / Pelanggan'),
                    categoryLabel: this.__('Membership / Paket'),
                    objectName: this.__('Member / Pelanggan'),
                    spintaxPekerjaan: this.__('Paket Layanan'),
                    spintaxPekerjaanTag: '[paket]',
                    introDesc: this.__('Gunakan fitur personalisasi agar pesan promo kecantikan tidak dianggap spam oleh WhatsApp dan lebih disukai oleh member Anda.'),
                    guideName: this.__('Nama Member'),
                    guideTag: '[nama]'
                };
            } else { // corporate (default)
                return {
                    metodeKontak: this.__('Kontak Pelanggan'),
                    categoryLabel: this.__('Kategori / Tag'),
                    objectName: this.__('Pelanggan / Pembeli'),
                    spintaxPekerjaan: this.__('Pekerjaan'),
                    spintaxPekerjaanTag: '[pekerjaan]',
                    introDesc: this.__('Gunakan fitur personalisasi agar pesan promosi tidak dianggap spam oleh WhatsApp dan lebih dihargai oleh pelanggan Anda.'),
                    guideName: this.__('Nama Pelanggan'),
                    guideTag: '[nama]'
                };
            }
        },
        filteredKabupaten() {
            return this.kabupatenList;
        },
        filteredKecamatan() {
            return this.kecamatanList;
        },
    },

    watch: {
        settings(newSettings) {
            if (newSettings) {
                this.total = newSettings.total || 0;
                this.currentPage = newSettings.current_page || 1;
                this.data = newSettings.data || [];
            }
        },
        'blastForm.provinsi'(newVal) {
            this.blastForm.kabupaten = "";
            this.blastForm.kecamatan = "";
            this.kabupatenList = [];
            this.kecamatanList = [];
            if (newVal) {
                this.loadingKabupaten = true;
                axios.get('/api/kabupaten', { params: { province_id: newVal } })
                    .then(res => { this.kabupatenList = res.data; })
                    .catch(() => { this.kabupatenList = []; })
                    .finally(() => { this.loadingKabupaten = false; });
            }
        },
        'blastForm.kabupaten'(newVal) {
            this.blastForm.kecamatan = "";
            this.kecamatanList = [];
            if (newVal) {
                this.loadingKecamatan = true;
                axios.get('/api/kecamatan', { params: { regency_id: newVal } })
                    .then(res => { this.kecamatanList = res.data; })
                    .catch(() => { this.kecamatanList = []; })
                    .finally(() => { this.loadingKecamatan = false; });
            }
        }
    },
    methods: {

        handleTableChange(pagination) {
            this.currentPage = pagination.current;
            this.pageSize = pagination.pageSize;
            this.$inertia.get('/crm/blast', {
                page: this.currentPage,
                per_page: this.pageSize
            }, {
                preserveState: true,
                preserveScroll: true,
                only: ['settings']
            });
        },
        onChange(page) {
            // Navigasi dengan pagination
            this.$inertia.get(`/users?page=${page}`);
        },

        proses() {
            this.modalPesan = true;
        },

        cancelProcessing() {
            this.modalPesan = false;
            this.modalDelete = false;
        },

        prosesPerPesan(id) {
            this.$inertia.get(`/blast/proses?id=${id}`);
        },

        deletePesan() {
            this.modalDelete = true;
        },

        processDelete() {
            this.cancelProcessing();
            if (this.form.type == "") {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: this.__("Pilih pesan terlebih dahulu!"),
                });
                return;
            }

            // this.$inertia.post('/blast/hapus', this.form);

            this.$inertia.post("/blast/hapus", this.form, {
                onSuccess: () => {
                    Swal.fire({
                        icon: "success",
                        title: this.__("Berhasil!"),
                        text: this.__("Data berhasil dihapus!"),
                    }).then(() => {
                        this.$inertia.visit("/crm/blast"); // Reload halaman setelah sukses
                    });
                },
                onError: (errors) => {
                    Swal.fire({
                        icon: "error",
                        title: this.__("Gagal!"),
                        text: errors.message || this.__("Terjadi kesalahan!"),
                    });
                },
            });
        },

        pausePesan() {
            Swal.fire({
                title: this.__("Apakah Anda yakin?"),
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: this.__("Ya, pause!"),
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$inertia.post("/blast/pause");
                    Swal.fire(this.__("Paused!"), this.__("Pesan berhasil di pause."), "success");
                }
            });
        },

        pausePerPesan(id) {
            this.$inertia.get(`/blast/pause?id=${id}`);
        },

        processMessages() {
            this.cancelProcessing();
            if (this.form.type == "") {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: this.__("Pilih pesan terlebih dahulu!"),
                });
                return;
            }

            axios
                .post("/blast/proses", {
                    type: this.form.type,
                })
                .then((response) => {
                    if (response.data.status == 200) {
                        this.$inertia.visit("/crm/blast");
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: this.__("Gagal!"),
                            text: this.__("Pesan gagal di proses"),
                        });
                    }
                });
        },

        goToAddPage() {
            this.isLoadingNewBlast = true;
            // Fetch lazy-loaded props needed for the blast form
            this.$inertia.reload({
                only: ['category', 'jenisKelamin', 'formPekerjaan', 'provinsi', 'agama'],
                preserveState: true,
                preserveScroll: true,
                onSuccess: () => {
                    this.isLoadingNewBlast = false;
                    this.modalNewBlast = true;
                },
                onError: (errors) => {
                    this.isLoadingNewBlast = false;
                    console.error("Inertia reload errors:", errors);
                    Swal.fire('Error', 'Gagal memuat data formulir', 'error');
                }
            });
        },

        handleFileUpload(e) {
            const file = e.target.files[0];
            const validTypes = [
                "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                "application/vnd.ms-excel",
            ];

            if (file && validTypes.includes(file.type)) {
                this.blastForm.file = file;
            } else {
                alert(this.__("Hanya file spreadsheet yang diperbolehkan (.xlsx, .xls)"));
                e.target.value = "";
            }
        },

        imageUpload(event) {
            const file = event.target.files[0];
            if (file && file.type.startsWith("image/")) {
                this.blastForm.image = file;
            } else {
                alert(this.__("Hanya file gambar yang diperbolehkan."));
                event.target.value = "";
            }
        },

        addText(text) {
            const textarea = this.$refs.messageInput;
            if (!textarea) return;

            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;

            const before = this.blastForm.message.substring(0, start);
            const after = this.blastForm.message.substring(end);

            this.blastForm.message = before + text + after;

            this.$nextTick(() => {
                textarea.focus();
                const newPos = start + text.length;
                textarea.setSelectionRange(newPos, newPos);
            });
        },

        onTemplateSelected(content) {
            this.addText(content);
        },

        submitBlastForm() {
            const formData = new FormData();
            
            Object.keys(this.blastForm).forEach(key => {
                if (this.blastForm[key] !== null && this.blastForm[key] !== undefined && this.blastForm[key] !== "") {
                    if (key === 'device') {
                        if (Array.isArray(this.blastForm.device)) {
                            this.blastForm.device.forEach(val => {
                                formData.append('device[]', val);
                            });
                        } else {
                            formData.append('device[]', this.blastForm.device);
                        }
                    } else {
                        formData.append(key, this.blastForm[key]);
                    }
                }
            });

            this.isLoading = true;
            Inertia.post("/blast/store", formData, {
                onSuccess: () => {
                    this.isLoading = false;
                    this.modalNewBlast = false;
                    Swal.fire({
                        title: this.__("Berhasil!"),
                        text: this.__("Pesan berhasil dibuat"),
                        icon: "success",
                        confirmButtonText: "OK",
                    }).then(() => {
                        this.resetBlastForm();
                    });
                },
                onError: (errors) => {
                    this.isLoading = false;
                    let errorMsg = "Terjadi kesalahan";
                    if (errors && typeof errors === 'object') {
                        errorMsg = Object.values(errors).join(', ');
                    }
                    Swal.fire({
                        title: "Error!",
                        text: errorMsg,
                        icon: "error",
                        confirmButtonText: "OK",
                    });
                },
            });
        },

        resetBlastForm() {
            this.blastForm = {
                category: "",
                file: null,
                image: "",
                message: "",
                min: 30,
                max: 60,
                device: "",
                metode: "",
                nomor: "",
                dari_tgl: "",
                ke_tgl: "",
                jeda: 120,
                jumlah_pesan: 10,
                agama: "",
                jenis_kelamin: "",
                pekerjaan: "",
                provinsi: "",
                kabupaten: "",
                kecamatan: "",
                sending_mode: "cloud",
            };
        },

        // handlePusherUpdate(newData) {
        //     // Update data antrian untuk ditampilkan di tabel
        //     if (newData && newData.antrian) {
        //         this.data = newData.antrian; // Replace data tabel dengan data baru
        //     }
        // },

        // Fungsi untuk navigasi ke halaman edit
        //   goToEditPage(id) {
        //     this.$inertia.visit(`/users/${id}/edit`); // Ganti dengan URL yang sesuai
        //  },

        // Fungsi untuk menghapus setting dengan Inertia
        deleteSetting(id) {
            Swal.fire({
                title: this.__("Apakah Anda yakin?"),
                text: this.__("Anda tidak akan dapat mengembalikan ini!"),
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: this.__("Ya, hapus!"),
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$inertia.delete(`/blast/hapus?id=${id}`); // Ganti dengan URL yang sesuai
                    Swal.fire(this.__("Deleted!"), this.__("Pesan berhasil dihapus."), "success");
                    this.$inertia.visit("/crm/blast");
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

        // Pusher untuk realtime update
        const pusher = new Pusher("9da7f2c3d0954f045661", {
            cluster: "ap1",
            encrypted: true,
        });

        const channel = pusher.subscribe("antrian");
        // console.log(this.uid, "data dari server");
        channel.bind(
            "App\\Events\\AntrianUpdated",
            function (dataPusher) {
                if (dataPusher.user_id == this.uid) {
                    // Refresh all props (counts and settings table) from server
                    this.$inertia.reload({ 
                        only: ['draft', 'pending', 'terkirim', 'gagal', 'pause', 'diproses', 'total_pesan', 'settings', 'today_sent'],
                        preserveScroll: true
                    });
                }
            }.bind(this)
        );

        // window.Pusher.logToConsole = true;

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
</style>

<style>
/* Ant Design table overrides - must NOT be scoped */

/* Table header premium */
th.ant-table-cell {
    text-align: center !important;
    background: linear-gradient(135deg, #eef2ff, #e0e7ff) !important;
    color: #3730a3 !important;
    font-weight: 600 !important;
    font-size: 0.82rem !important;
    letter-spacing: 0.03em;
    text-transform: uppercase;
    border-bottom: 2px solid #c7d2fe !important;
    padding: 12px 10px !important;
}
th.ant-table-cell.text-end {
    text-align: right !important;
}
th.ant-table-cell.text-start {
    text-align: left !important;
}

/* Table row hover */
.ant-table-tbody > tr:hover > td {
    background: #f0f4ff !important;
    transition: background 0.15s ease;
}

/* Striped rows */
.ant-table-tbody > tr:nth-child(even) > td {
    background: #fafbff;
}

/* Table cell padding - compact */
td.ant-table-cell {
    padding: 12px 12px !important;
    vertical-align: middle;
    font-size: 0.85rem;
    color: #374151;
    border-bottom: 1px solid #f1f5f9 !important;
}

/* Pagination page size selector fix */
.ant-select-selector {
    padding: 0 10px !important;
    height: 36px !important;
    line-height: 34px !important;
    overflow: visible !important;
}

.ant-select-selection-item {
    line-height: 34px !important;
}
</style>

