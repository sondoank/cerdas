<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div class="page-wrapper">
        <div class="content container-fluid">
            <CrmTabs current="kontak" />

            <!-- HERO HEADER -->
            <div class="rounded-4 mb-4 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
                style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                        style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                        <i class="fa fa-address-book" style="color:#c7d2fe;font-size:1.15rem;"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-white">{{ __('Kontak') }}</h4>
                    </div>
                </div>
                <div class="d-flex gap-2 flex-nowrap">
                    <button class="btn btn-sm fw-semibold d-flex align-items-center justify-content-center gap-2"
                        style="background:rgba(255,255,255,0.12);color:#fff;border:1px solid rgba(255,255,255,0.25);border-radius:10px;"
                        @click="openExportModal"
                        :title="__('Export')">
                        <i class="fa fa-download"></i> <span class="d-none d-md-inline">{{ __('Export') }}</span>
                    </button>
                    <button class="btn btn-sm fw-semibold d-flex align-items-center justify-content-center gap-2"
                        style="background:#6366f1;color:#fff;border:none;border-radius:10px;box-shadow:0 4px 14px rgba(99,102,241,0.4);"
                        @click="openNewContactModal"
                        :title="__('Kontak Baru')">
                        <i class="fa fa-plus"></i> <span class="d-none d-md-inline">{{ __('Kontak Baru') }}</span>
                    </button>
                    <button class="btn btn-sm fw-semibold d-flex align-items-center justify-content-center gap-2"
                        style="background:rgba(239,68,68,0.2);color:#fca5a5;border:1px solid rgba(239,68,68,0.35);border-radius:10px;"
                        @click="openModalDelete"
                        :title="__('Hapus')">
                        <i class="fa fa-trash"></i> <span class="d-none d-md-inline">{{ __('Hapus') }}</span>
                    </button>
                </div>
            </div>

            <!-- Stats Cards Row -->
            <div class="row mb-4">
                <!-- Total Contacts Card -->
                <div class="col-md-4 mb-3 mb-md-0">
                    <div style="
                        background: linear-gradient(135deg, #1e1b4b, #312e81);
                        border: 1px solid rgba(99, 102, 241, 0.2);
                        border-radius: 16px;
                        padding: 20px;
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
                        position: relative;
                        overflow: hidden;
                    ">
                        <div
                            style="position: absolute; right: -10px; bottom: -20px; opacity: 0.15; font-size: 5rem; color: #818cf8; pointer-events: none;">
                            <i class="fa fa-users"></i>
                        </div>
                        <div>
                            <span
                                style="font-size: 0.8rem; font-weight: 600; color: #a5b4fc; text-transform: uppercase; letter-spacing: 0.8px;">
                                {{ __('Total Kontak') }}
                            </span>
                            <h2
                                style="font-size: 1.85rem; font-weight: 800; color: #ffffff; margin: 4px 0 0 0; line-height: 1;">
                                {{ props.stats?.total_contacts || 0 }}
                            </h2>
                        </div>
                        <div style="
                            width: 48px;
                            height: 48px;
                            background: rgba(99, 102, 241, 0.2);
                            border-radius: 12px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 1.3rem;
                            color: #818cf8;
                            border: 1px solid rgba(99, 102, 241, 0.3);
                        ">
                            <i class="fa fa-users"></i>
                        </div>
                    </div>
                </div>

                <!-- Total Categories Card -->
                <div class="col-md-4 mb-3 mb-md-0">
                    <div style="
                        background: linear-gradient(135deg, #022c22, #064e3b);
                        border: 1px solid rgba(16, 185, 129, 0.2);
                        border-radius: 16px;
                        padding: 20px;
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
                        position: relative;
                        overflow: hidden;
                    ">
                        <div
                            style="position: absolute; right: -10px; bottom: -20px; opacity: 0.15; font-size: 5rem; color: #34d399; pointer-events: none;">
                            <i class="fa fa-tags"></i>
                        </div>
                        <div>
                            <span
                                style="font-size: 0.8rem; font-weight: 600; color: #a7f3d0; text-transform: uppercase; letter-spacing: 0.8px;">
                                {{ __('Total Kategori') }}
                            </span>
                            <h2
                                style="font-size: 1.85rem; font-weight: 800; color: #ffffff; margin: 4px 0 0 0; line-height: 1;">
                                {{ props.stats?.total_categories || 0 }}
                            </h2>
                        </div>
                        <div style="
                            width: 48px;
                            height: 48px;
                            background: rgba(16, 185, 129, 0.2);
                            border-radius: 12px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 1.3rem;
                            color: #34d399;
                            border: 1px solid rgba(16, 185, 129, 0.3);
                        ">
                            <i class="fa fa-tags"></i>
                        </div>
                    </div>
                </div>

                <!-- New Contacts Card -->
                <div class="col-md-4">
                    <div style="
                        background: linear-gradient(135deg, #451a03, #78350f);
                        border: 1px solid rgba(245, 158, 11, 0.2);
                        border-radius: 16px;
                        padding: 20px;
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
                        position: relative;
                        overflow: hidden;
                    ">
                        <div
                            style="position: absolute; right: -10px; bottom: -20px; opacity: 0.15; font-size: 5rem; color: #fbbf24; pointer-events: none;">
                            <i class="fa fa-user-plus"></i>
                        </div>
                        <div>
                            <span
                                style="font-size: 0.8rem; font-weight: 600; color: #fde68a; text-transform: uppercase; letter-spacing: 0.8px;">
                                {{ __('Kontak Baru (7 Hari)') }}
                            </span>
                            <h2
                                style="font-size: 1.85rem; font-weight: 800; color: #ffffff; margin: 4px 0 0 0; line-height: 1;">
                                {{ props.stats?.new_contacts_this_week || 0 }}
                            </h2>
                        </div>
                        <div style="
                            width: 48px;
                            height: 48px;
                            background: rgba(245, 158, 11, 0.2);
                            border-radius: 12px;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 1.3rem;
                            color: #fbbf24;
                            border: 1px solid rgba(245, 158, 11, 0.3);
                        ">
                            <i class="fa fa-user-plus"></i>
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
                            <div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
                                <!-- Kiri: Pilih Kolom -->
                                <a-dropdown>
                                    <template #overlay>
                                        <a-menu>
                                            <a-checkbox-group v-model:value="visibleColumns" :options="columnOptions"
                                                style="display:flex;flex-direction:column;padding:8px;" />
                                        </a-menu>
                                    </template>
                                    <a-button>
                                        {{ __('Pilih Kolom') }} <i class="fa fa-filter"></i>
                                    </a-button>
                                </a-dropdown>

                                <!-- Tengah: Filter Kategori -->
                                <div class="d-flex align-items-center gap-2">
                                    <a-dropdown :trigger="['click']">
                                        <a-button class="d-flex align-items-center gap-2"
                                            style="border-radius:8px;height:35px;border:1px solid #d1d5db;">
                                            <i class="fa fa-tag" style="color:#0d9488;"></i>
                                            <span style="font-weight:500; font-size: 0.88rem;">
                                                {{ selectedCategoryFilter ? selectedCategoryFilter : __('Semua Kategori') }}
                                            </span>
                                            <i class="fa fa-chevron-down text-muted" style="font-size:0.7rem;"></i>
                                        </a-button>
                                        <template #overlay>
                                            <a-menu
                                                style="border-radius:12px;box-shadow:0 10px 25px -5px rgba(0,0,0,0.1),0 8px 10px -6px rgba(0,0,0,0.1);padding:6px;min-width:200px;max-height:300px;overflow-y:auto;">
                                                <a-menu-item @click="handleCategoryFilter('')"
                                                    :style="!selectedCategoryFilter ? 'background:#f3f4f6;font-weight:600;' : ''"
                                                    style="border-radius:6px;font-size:0.85rem;padding:8px 12px;margin:2px 0;">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <span>{{ __('Semua Kategori') }}</span>
                                                        <i v-if="!selectedCategoryFilter"
                                                            class="fa fa-check text-success"
                                                            style="font-size:0.75rem;"></i>
                                                    </div>
                                                </a-menu-item>
                                                <a-menu-divider />
                                                <a-menu-item v-for="cat in props.category" :key="cat.category"
                                                    @click="handleCategoryFilter(cat.category)"
                                                    :style="selectedCategoryFilter === cat.category ? 'background:#f3f4f6;font-weight:600;' : ''"
                                                    style="border-radius:6px;font-size:0.85rem;padding:8px 12px;margin:2px 0;">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <span class="badge-category"
                                                            :style="getCategoryStyle(cat.category)">{{ cat.category
                                                            }}</span>
                                                        <i v-if="selectedCategoryFilter === cat.category"
                                                            class="fa fa-check text-success"
                                                            style="font-size:0.75rem;"></i>
                                                    </div>
                                                </a-menu-item>
                                            </a-menu>
                                        </template>
                                    </a-dropdown>

                                    <!-- Pagination PageSize Select -->
                                    <div class="d-flex align-items-center gap-2 ms-2">
                                        <span class="text-muted small fw-medium">{{ __('Tampilkan') }}</span>
                                        <select class="form-select form-select-sm" style="width:75px;border-radius:8px;cursor:pointer;" v-model="pageSize" @change="handlePageSizeChange">
                                            <option :value="10">10</option>
                                            <option :value="50">50</option>
                                            <option :value="100">100</option>
                                            <option :value="500">500</option>
                                            <option :value="1000">1000</option>
                                        </select>
                                        <span class="text-muted small fw-medium">{{ __('Baris') }}</span>
                                    </div>
                                </div>

                                <!-- Kanan: Search (input-group 1 baris) -->
                                <div class="input-group" style="width:auto;">
                                    <input v-model="search" type="text" :placeholder="__('Cari nama atau nomor...')"
                                        class="form-control" style="min-width:200px;" @keyup.enter="handleSearch" />
                                    <button class="btn btn-primary" type="button" @click="handleSearch">
                                        <i class="fa fa-search me-1"></i>{{ __('Cari') }}
                                    </button>
                                </div>
                            </div>
                            <div v-if="$page.props.flash.success" class="alert alert-success">
                                {{ $page.props.flash.success }}
                            </div>
                            <div v-if="$page.props.flash.error" class="alert alert-danger">
                                {{ $page.props.flash.error }}
                            </div>
                            <div>
                                <a-table class="stripped table-hover" :columns="filteredColumns" :data-source="data"
                                    :row-key="'id'" :row-selection="rowSelection" :scroll="{ x: 'max-content' }"
                                    :pagination="{
                                        current: currentPage,
                                        pageSize: pageSize,
                                        total: total,
                                        showSizeChanger: true,
                                        pageSizeOptions: [
                                            '10',
                                            '50',
                                            '100',
                                            '500',
                                            '1000',
                                        ],
                                    }" @change="handleTableChange">
                                    <!-- Header cell custom: eye toggle di kolom Nomor -->
                                    <template #headerCell="{ column }">
                                        <template v-if="column.key === 'phone'">
                                            <span class="d-flex align-items-center justify-content-end gap-2">
                                                <span>{{ __('Nomor') }}</span>
                                                <button type="button" class="btn-eye"
                                                    style="width:22px;height:22px;border-radius:6px;"
                                                    @click.stop="toggleAllPhones"
                                                    :title="revealAllPhones ? __('Sembunyikan Semua') : __('Tampilkan Semua')">
                                                    <i :class="revealAllPhones ? 'fa fa-eye-slash' : 'fa fa-eye'"
                                                        style="font-size:0.7rem;"></i>
                                                </button>
                                            </span>
                                        </template>
                                    </template>
                                    <template #bodyCell="{ column, record, index }">
                                        <template v-if="column.key === 'no'">
                                            <span>{{
                                                (currentPage - 1) * pageSize +
                                                index +
                                                1
                                                }}</span>
                                        </template>
                                        <template v-else-if="column.key === 'category'">
                                            <span v-if="record.category" class="badge-category"
                                                :style="getCategoryStyle(record.category)">{{ record.category }}</span>
                                            <span v-else style="color:#d1d5db;font-size:0.78rem;">—</span>
                                        </template>
                                        <template v-else-if="column.key === 'phone'">
                                            <div class="d-flex align-items-center justify-content-end gap-1"
                                                style="padding-right:8px;">
                                                <span class="phone-masked">
                                                    <template v-if="revealedPhones.has(record.id)">
                                                        {{ record.phone }}
                                                    </template>
                                                    <template v-else>
                                                        <span class="phone-dots">●●●●●●●●</span>
                                                    </template>
                                                </span>
                                                <button type="button" class="btn-eye" @click="togglePhone(record.id)"
                                                    :title="revealedPhones.has(record.id) ? __('Sembunyikan') : __('Lihat Nomor')">
                                                    <i
                                                        :class="revealedPhones.has(record.id) ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                                                </button>

                                                <!-- WhatsApp Quick Chat Button -->
                                                <a :href="'https://api.whatsapp.com/send?phone=' + formatPhoneForWa(record.phone) + '&text=' + encodeURIComponent(__('Halo ') + (record.name || '') + ', ')"
                                                    target="_blank" class="btn-wa-chat"
                                                    :title="__('Hubungi via WhatsApp')" style="
                                                        width: 24px;
                                                        height: 24px;
                                                        background: #25d366;
                                                        color: #ffffff;
                                                        border-radius: 50%;
                                                        display: inline-flex;
                                                        align-items: center;
                                                        justify-content: center;
                                                        font-size: 0.8rem;
                                                        box-shadow: 0 2px 6px rgba(37,211,102,0.3);
                                                        transition: all 0.2s ease;
                                                        border: none;
                                                        margin-left: 2px;
                                                    "
                                                    onmouseover="this.style.transform='scale(1.15)';this.style.boxShadow='0 4px 10px rgba(37,211,102,0.45)';"
                                                    onmouseout="this.style.transform='scale(1)';this.style.boxShadow='0 2px 6px rgba(37,211,102,0.3)';">
                                                    <i class="fab fa-whatsapp"></i>
                                                </a>
                                            </div>
                                        </template>
                                        <template v-else-if="column.key === 'action'">
                                            <!-- Quick Category Switcher Dropdown -->
                                            <a-dropdown :trigger="['click']">
                                                <button type="button" class="btn text-white btn-sm me-1"
                                                    style="width:32px;height:32px;padding:0;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;background:linear-gradient(135deg, #0d9488, #0f766e);border:none;box-shadow: 0 2px 8px rgba(13,148,136,0.3);"
                                                    :title="__('Ubah Kategori')" @click.prevent>
                                                    <i class="fa fa-tags"></i>
                                                </button>
                                                <template #overlay>
                                                    <a-menu
                                                        style="border-radius:12px;box-shadow:0 10px 25px -5px rgba(0,0,0,0.1),0 8px 10px -6px rgba(0,0,0,0.1);padding:6px;min-width:180px;">
                                                        <div class="px-3 py-2 text-muted fw-bold border-bottom"
                                                            style="font-size:0.75rem;letter-spacing:0.5px;text-transform:uppercase;">
                                                            {{ __('Pilih Kategori') }}
                                                        </div>
                                                        <a-menu-item v-for="cat in props.category" :key="cat.category"
                                                            @click="quickUpdateCategory(record, cat.category)"
                                                            style="border-radius:6px;font-size:0.85rem;padding:6px 12px;margin:2px 0;">
                                                            <div
                                                                class="d-flex align-items-center justify-content-between">
                                                                <span class="badge-category"
                                                                    :style="getCategoryStyle(cat.category)">{{
                                                                    cat.category }}</span>
                                                                <i v-if="record.category === cat.category"
                                                                    class="fa fa-check text-success"
                                                                    style="font-size:0.75rem;"></i>
                                                            </div>
                                                        </a-menu-item>
                                                        <a-menu-divider />
                                                        <a-menu-item @click="quickUpdateCategory(record, null)"
                                                            style="border-radius:6px;font-size:0.85rem;padding:6px 12px;color:#ef4444;">
                                                            <div class="d-flex align-items-center gap-2">
                                                                <i class="fa fa-times-circle"></i>
                                                                <span>{{ __('Tanpa Kategori') }}</span>
                                                            </div>
                                                        </a-menu-item>
                                                    </a-menu>
                                                </template>
                                            </a-dropdown>

                                            <button type="button" class="btn btn-warning btn-sm me-1 text-white"
                                                style="width:32px;height:32px;padding:0;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;background:#f59e0b;border:none;"
                                                :title="__('Edit')" @click="openEditContactModal(record)">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button class="btn text-white btn-danger btn-sm"
                                                style="width:32px;height:32px;padding:0;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;"
                                                :title="__('Delete')" @click="deleteContact(record.id)">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </template>
                                    </template>
                                </a-table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Table -->
            <!-- FAQ Section -->
            <div class="row mt-4 mb-5">
                <div class="col-sm-12">
                    <div class="card border-0 shadow-sm"
                        style="border-radius:16px;overflow:hidden;background:linear-gradient(to right bottom, #ffffff, #f8fafc);">
                        <div class="card-body p-4 p-md-5">
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                                    style="width:48px;height:48px;background:linear-gradient(135deg, #3b82f6, #2563eb);">
                                    <i class="fa fa-question-circle text-white" style="font-size:1.4rem;"></i>
                                </div>
                                <div>
                                    <h4 class="mb-0 fw-bold" style="color:#1e293b;">{{ __('Pusat Bantuan & FAQ Kontak') }}</h4>
                                    <small style="color:#64748b;">{{ __('Temukan jawaban untuk pertanyaan yang paling sering ditanyakan seputar manajemen kontak') }}</small>
                                </div>
                            </div>

                            <div class="faq-container" style="display:flex;flex-direction:column;gap:12px;">
                                <div v-for="(faq, index) in faqs" :key="index" class="faq-item"
                                    :class="{ 'active': activeFaq === index }"
                                    style="border:1px solid #e2e8f0;border-radius:12px;background:#ffffff;transition:all 0.3s ease;overflow:hidden;">

                                    <div class="faq-question d-flex align-items-center justify-content-between p-3"
                                        style="cursor:pointer;user-select:none;" @click="toggleFaq(index)">
                                        <h6 class="mb-0 fw-semibold"
                                            :style="{ color: activeFaq === index ? '#2563eb' : '#334155' }">
                                            {{ faq.q }}
                                        </h6>
                                        <div class="faq-icon d-flex align-items-center justify-content-center rounded-circle"
                                            :style="{ background: activeFaq === index ? '#eff6ff' : '#f1f5f9', width: '32px', height: '32px', transition: 'all 0.3s ease', transform: activeFaq === index ? 'rotate(180deg)' : 'rotate(0deg)' }">
                                            <i class="fa fa-chevron-down"
                                                :style="{ color: activeFaq === index ? '#3b82f6' : '#94a3b8', fontSize: '0.8rem' }"></i>
                                        </div>
                                    </div>

                                    <div class="faq-answer px-3"
                                        :style="{ maxHeight: activeFaq === index ? '200px' : '0', opacity: activeFaq === index ? '1' : '0', paddingBottom: activeFaq === index ? '1rem' : '0', transition: 'all 0.3s ease' }">
                                        <div style="width:100%;height:1px;background:#f1f5f9;margin-bottom:12px;"></div>
                                        <p class="mb-0 text-muted" style="font-size:0.95rem;line-height:1.6;">
                                            {{ faq.a }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /FAQ Section -->
        </div>
    </div>

    <!-- ===== MODAL EXPORT PREMIUM ===== -->
    <div v-if="modalExport" class="modal" tabindex="-1"
        style="display:block; background:rgba(0,0,0,0.55); z-index:1050;">
        <div class="modal-dialog modal-dialog-centered" style="max-width:480px">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden">
                <!-- Header -->
                <div class="modal-header border-0 px-4 pt-4 pb-2"
                    style="background:linear-gradient(135deg,#1a1a2e 0%,#16213e 100%)">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                            style="width:42px;height:42px;background:rgba(34,197,94,0.15);">
                            <i class="fa fa-file-export" style="color:#22c55e"></i>
                        </div>
                        <div>
                            <h5 class="modal-title mb-0 text-white fw-bold">{{ __('Export Kontak') }}</h5>
                            <small class="text-secondary">{{ __('Pilih kategori yang ingin diekspor') }}</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" @click="closeExportModal"></button>
                </div>

                <!-- Body -->
                <div class="modal-body px-4 pt-3 pb-4" style="background:#f8fafc">
                    <form @submit.prevent="processExport">

                        <!-- Pilih Kategori -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark mb-2">
                                <i class="fa fa-tags me-1 text-primary"></i> {{ __('Pilih Kategori') }}
                            </label>

                            <!-- Semua Kategori -->
                            <div class="d-flex align-items-center gap-2 mb-2 p-3 rounded-3 border"
                                :class="exportForm.allCategories ? 'border-success bg-success bg-opacity-10' : 'bg-white'"
                                style="cursor:pointer" @click="toggleAllCategories($event)">
                                <input type="checkbox" v-model="exportForm.allCategories" id="exp-cat-all"
                                    @change="onAllCategoriesChange"
                                    style="width:16px;height:16px;flex-shrink:0;cursor:pointer;">
                                <label class="fw-semibold mb-0" for="exp-cat-all" style="cursor:pointer">
                                    <i class="fa fa-globe me-1"></i> {{ __('Semua Kategori') }}
                                </label>
                            </div>

                            <!-- List Kategori -->
                            <div style="max-height:180px;overflow-y:auto">
                                <div v-for="item in props.category" :key="item.category"
                                    class="d-flex align-items-center gap-2 mb-1 p-2 rounded-2 border"
                                    :class="exportForm.categories.includes(item.category) ? 'border-primary bg-primary bg-opacity-10' : 'bg-white'"
                                    style="cursor:pointer" @click.stop="toggleCategory(item.category)">
                                    <input type="checkbox" :value="item.category" v-model="exportForm.categories"
                                        :id="'exp-cat-' + item.category" :disabled="exportForm.allCategories"
                                        @click.stop style="width:16px;height:16px;flex-shrink:0;cursor:pointer;">
                                    <label class="mb-0" :for="'exp-cat-' + item.category" style="cursor:pointer">
                                        <span class="badge bg-secondary me-1" style="font-size:0.7rem">Kategori</span>
                                        {{ item.category || __('(Tanpa Kategori)') }}
                                    </label>
                                </div>
                                <div v-if="!props.category || props.category.length === 0"
                                    class="text-muted small text-center py-2">
                                    {{ __('Belum ada kategori') }}
                                </div>
                            </div>

                            <div v-if="exportError.categories" class="text-danger small mt-1">
                                <i class="fa fa-exclamation-circle"></i> {{ exportError.categories }}
                            </div>
                        </div>

                        <hr class="my-3">

                        <!-- Input Password -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark mb-2">
                                <i class="fa fa-lock me-1 text-warning"></i> {{ __('Konfirmasi Password') }}
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fa fa-key text-warning"></i></span>
                                <input :type="showExportPassword ? 'text' : 'password'"
                                    class="form-control border-start-0" v-model="exportForm.password"
                                    :placeholder="__('Masukkan password akun Anda')" autocomplete="current-password">
                                <button type="button" class="btn btn-outline-secondary"
                                    @click="showExportPassword = !showExportPassword">
                                    <i :class="showExportPassword ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                                </button>
                            </div>
                            <div v-if="exportError.password" class="text-danger small mt-1">
                                <i class="fa fa-exclamation-circle"></i> {{ exportError.password }}
                            </div>
                        </div>

                        <!-- Footer Buttons -->
                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-outline-secondary" @click="closeExportModal">
                                {{ __('Batal') }}
                            </button>
                            <button type="submit" class="btn btn-success d-flex align-items-center gap-2"
                                :disabled="exportLoading">
                                <span v-if="exportLoading" class="spinner-border spinner-border-sm"></span>
                                <i v-else class="fa fa-download"></i>
                                {{ exportLoading ? __('Memproses...') : __('Download Excel') }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== MODAL NEW CONTACT ===== -->
    <div v-if="modalNewContact" class="modal" tabindex="-1"
        style="display:block;background:rgba(0,0,0,0.6);z-index:1055;overflow-y:auto;">
        <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width:680px;margin:24px auto;">
            <div class="modal-content border-0 shadow-lg" style="border-radius:20px;overflow:hidden;">

                <!-- Header -->
                <div class="modal-header border-0 px-4 pt-4 pb-3"
                    style="background:linear-gradient(135deg,#1a1a2e 0%,#0f3460 100%);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                            style="width:46px;height:46px;background:rgba(99,102,241,0.25);flex-shrink:0;">
                            <i class="fa fa-user-plus" style="color:#818cf8;font-size:1.1rem;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold text-white">{{ __('Tambah Kontak Baru') }}</h5>
                            <small style="color:#94a3b8;">{{ __('Isi data kontak atau upload file Excel') }}</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white ms-auto"
                        @click="closeNewContactModal"></button>
                </div>

                <!-- Tab Method Selector -->
                <div class="px-4 pt-3 pb-0" style="background:#f8fafc;border-bottom:1px solid #e5e7eb;">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm px-4 py-2 fw-semibold"
                            :class="newContactMethod === 'manual' ? 'btn-primary' : 'btn-outline-secondary'"
                            @click="newContactMethod = 'manual'">
                            <i class="fa fa-pen me-1"></i> {{ __('Manual') }}
                        </button>
                        <button type="button" class="btn btn-sm px-4 py-2 fw-semibold"
                            :class="newContactMethod === 'file' ? 'btn-success' : 'btn-outline-secondary'"
                            @click="newContactMethod = 'file'">
                            <i class="fa fa-file-excel me-1"></i> {{ __('Upload Excel') }}
                        </button>
                    </div>
                </div>

                <!-- Body -->
                <div class="modal-body px-4 py-4" style="background:#f8fafc;max-height:70vh;overflow-y:auto;">

                    <!-- TAB: MANUAL -->
                    <form v-if="newContactMethod === 'manual'" @submit.prevent="submitNewContact">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-primary small mb-1">
                                    <i class="fa fa-smile me-1 me-1 text-primary"></i>{{ __('Sapaan') }}
                                </label>
                                <div class="input-group">
                                    <select class="form-select" v-model="ncForm.sapaan" style="max-width:110px;">
                                        <option value="">-</option>
                                        <option value="Pak">Pak</option>
                                        <option value="Bu">Bu</option>
                                        <option value="Mas">Mas</option>
                                        <option value="Mbak">Mbak</option>
                                        <option value="Kak">Kak</option>
                                    </select>
                                    <input type="text" class="form-control" v-model="ncForm.sapaan"
                                        :placeholder="__('Atau ketik sapaan baru')">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-info small mb-1">
                                    <i class="fa fa-tag me-1 me-1 text-info"></i>{{ __('Nama Panggilan') }}
                                </label>
                                <input type="text" class="form-control" v-model="ncForm.panggilan"
                                    :placeholder="__('Contoh: Budi, Sari')">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-success small mb-1">
                                    <i class="fa fa-user me-1 me-1 text-success"></i>{{ __('Nama Lengkap') }} <span
                                        class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" v-model="ncForm.name"
                                    :placeholder="__('Nama lengkap kontak')" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-success small mb-1">
                                    <i class="fa fa-phone me-1 me-1 text-success"></i>{{ __('Nomor WA') }} <span
                                        class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">+62</span>
                                    <input type="text" class="form-control" v-model="ncForm.phone"
                                        placeholder="8xx xxxx xxxx" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-warning small mb-1">
                                    <i class="fa fa-envelope me-1 me-1 text-warning"></i>{{ __('Email') }}
                                </label>
                                <input type="email" class="form-control" v-model="ncForm.email"
                                    placeholder="email@contoh.com">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small mb-1" style="color:#8b5cf6;">
                                    <i class="fa fa-tags me-1" style="color:#8b5cf6;""></i>{{ __('Kategori') }}
                                </label>
                                <div class=" input-group">
                                        <select class="form-select" v-model="ncForm.category" style="max-width:50%;">
                                            <option value="">{{ __('Pilih') }}</option>
                                            <option v-for="item in props.category" :value="item.category"
                                                :key="item.category">{{ item.category }}</option>
                                        </select>
                                        <input type="text" class="form-control" v-model="ncForm.category"
                                            :placeholder="__('Atau ketik baru')">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small mb-1" style="color:#ec4899;">
                                <i class="fa fa-venus-mars me-1" style="color:#ec4899;""></i>{{ __('Jenis Kelamin') }}
                                </label>
                                <select class=" form-select" v-model="ncForm.jenis_kelamin">
                                    <option value="">{{ __('Pilih') }}</option>
                                    <option value="Laki-laki">{{ __('Laki-laki') }}</option>
                                    <option value="Perempuan">{{ __('Perempuan') }}</option>
                                    </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-danger small mb-1">
                                <i class="fa fa-birthday-cake me-1 me-1 text-danger"></i>{{ __('Tanggal Lahir') }}
                            </label>
                            <div class="d-flex gap-1">
                                <select class="form-select" v-model="ncDay" style="flex:1">
                                    <option value="">{{ __('Tgl') }}</option>
                                    <option v-for="i in 31" :key="i" :value="String(i).padStart(2, '0')">{{ i }}</option>
                                </select>
                                <select class="form-select" v-model="ncMonth" style="flex:1">
                                    <option value="">{{ __('Bln') }}</option>
                                    <option v-for="i in 12" :key="i" :value="String(i).padStart(2, '0')">{{ i }}</option>
                                </select>
                                <select class="form-select" v-model="ncYear" style="flex:2">
                                    <option value="">{{ __('Thn') }}</option>
                                    <option v-for="y in ncYears" :key="y" :value="y">{{ y }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary small mb-1">
                                <i class="fa fa-briefcase me-1 me-1 text-secondary"></i>{{ __('Pekerjaan') }}
                            </label>
                            <input type="text" class="form-control" v-model="ncForm.pekerjaan"
                                :placeholder="__('Pekerjaan')">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary small mb-1">
                                <i class="fa fa-star me-1 me-1 text-secondary"></i>{{ __('Agama') }}
                            </label>
                            <select class="form-select" v-model="ncForm.agama">
                                <option value="">{{ __('Pilih') }}</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Budha">Budha</option>
                                <option value="Konghucu">Konghucu</option>
                                <option value="Lainnya">{{ __('Lainnya') }}</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-primary small mb-1">
                                <i class="fa fa-map me-1 me-1 text-primary"></i>{{ __('Provinsi') }}
                            </label>
                            <select class="form-select" v-model="ncForm.provinsi">
                                <option value="">{{ __('Pilih Provinsi') }}</option>
                                <option v-for="item in props.provinsi" :value="item.id" :key="'prov-nc-' + item.id">{{
                                    item.name }}</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-info small mb-1">
                                <i class="fa fa-city me-1 me-1 text-info"></i>{{ __('Kabupaten / Kota') }}
                            </label>
                            <select class="form-select" v-model="ncForm.kabupaten">
                                <option value="">{{ __('Pilih Kab / Kota') }}</option>
                                <option v-for="item in ncFilteredKabupaten" :value="item.id" :key="'kab-nc-' + item.id">{{
                                    item.full_name }}</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-success small mb-1">
                                <i class="fa fa-building me-1 me-1 text-success"></i>{{ __('Kecamatan') }}
                            </label>
                            <select class="form-select" v-model="ncForm.kecamatan">
                                <option value="">{{ __('Pilih Kecamatan') }}</option>
                                <option v-for="item in ncFilteredKecamatan" :value="item.id" :key="'kec-nc-' + item.id">{{
                                    item.name }}</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold text-danger small mb-1">
                                <i class="fa fa-map-marker-alt me-1 me-1 text-danger"></i>{{ __('Alamat') }}
                            </label>
                            <input type="text" class="form-control" v-model="ncForm.alamat"
                                :placeholder="__('Alamat lengkap')">
                        </div>

                        <div class="col-12">
                            <button type="button" class="btn btn-link btn-sm p-0 text-secondary"
                                @click="showNcParams = !showNcParams">
                                <i :class="showNcParams ? 'fa fa-chevron-up' : 'fa fa-chevron-down'" class="me-1"></i>
                                {{ showNcParams ? __('Sembunyikan Parameter Tambahan') : __('+ Tampilkan Parameter 1-5')
                                }}
                            </button>
                        </div>

                        <template v-if="showNcParams">
                            <div class="col-md-6" v-for="n in 5" :key="n">
                                <label class="form-label fw-semibold text-secondary small mb-1">
                                    <i class="fa fa-code me-1 me-1 text-secondary"></i>{{ __('Parameter') }} {{ n }}
                                </label>
                                <input type="text" class="form-control" v-model="ncForm['parameter_' + n]"
                                    :placeholder="'Parameter ' + n">
                            </div>
                        </template>

                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3" style="border-top:1px solid #e5e7eb;">
                    <button type="button" class="btn btn-outline-secondary" @click="closeNewContactModal">
                        {{ __('Batal') }}
                    </button>
                    <button type="submit" class="btn btn-primary d-flex align-items-center gap-2" :disabled="ncLoading">
                        <span v-if="ncLoading" class="spinner-border spinner-border-sm"></span>
                        <i v-else class="fa fa-save"></i>
                        {{ ncLoading ? __('Menyimpan...') : __('Simpan Kontak') }}
                    </button>
                </div>
                </form>

                <!-- TAB: UPLOAD FILE -->
                <div v-if="newContactMethod === 'file'">
                    <div class="rounded-3 text-center p-5 mb-4"
                        style="border:2px dashed #22c55e;background:#f0fdf4;cursor:pointer;"
                        @click="$refs.ncFileInput.click()" @dragover.prevent @drop.prevent="handleNcFileDrop">
                        <div style="font-size:2.5rem;color:#22c55e;"><i class="fa fa-cloud-upload-alt"></i></div>
                        <p class="fw-semibold text-dark mt-2 mb-1">{{ __('Klik atau drag file Excel ke sini') }}</p>
                        <p class="small text-muted mb-3">.xlsx / .xls</p>
                        <a href="/kontak_new.xlsx" download class="btn btn-sm btn-outline-success" @click.stop>
                            <i class="fa fa-download me-1"></i>{{ __('Download Template') }}
                        </a>
                        <input ref="ncFileInput" type="file" class="d-none" accept=".xlsx,.xls"
                            @change="handleNcFileChange">
                    </div>

                    <div v-if="ncFile" class="d-flex align-items-center gap-3 p-3 rounded-3 border mb-4"
                        style="background:#fff;">
                        <i class="fa fa-file-excel fa-2x text-success"></i>
                        <div class="flex-grow-1">
                            <div class="fw-semibold text-dark">{{ ncFile.name }}</div>
                            <div class="small text-muted">{{ (ncFile.size / 1024).toFixed(1) }} KB</div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger" @click="ncFile = null">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>

                    <div class="alert border-0 rounded-3 mb-4" style="background:#eff6ff;">
                        <div class="fw-semibold text-primary mb-2"><i class="fa fa-info-circle me-1"></i>{{ __('Aturan Format Excel') }}</div>
                        <ul class="small text-secondary mb-0 ps-3">
                            <li>{{ __('Jangan ubah nama kolom di baris pertama') }}</li>
                            <li>{{ __('Kolom wajib: Nama (C), Nomor HP (D), Kategori (H)') }}</li>
                            <li>{{ __('Kolom sangat dianjurkan: Sapaan (A) & Panggilan (B)') }}</li>
                        </ul>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline-secondary" @click="closeNewContactModal">
                            {{ __('Batal') }}
                        </button>
                        <button type="button" class="btn btn-success d-flex align-items-center gap-2"
                            :disabled="!ncFile || ncLoading" @click="submitNcFile">
                            <span v-if="ncLoading" class="spinner-border spinner-border-sm"></span>
                            <i v-else class="fa fa-upload"></i>
                            {{ ncLoading ? __('Mengupload...') : __('Upload Sekarang') }}
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
    </div>

    <!-- ===== MODAL EDIT CONTACT ===== -->
    <div v-if="modalEditContact" class="modal" tabindex="-1"
        style="display:block;background:rgba(0,0,0,0.6);z-index:1055;overflow-y:auto;">
        <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width:680px;margin:24px auto;">
            <div class="modal-content border-0 shadow-lg" style="border-radius:20px;overflow:hidden;">

                <!-- Header -->
                <div class="modal-header border-0 px-4 pt-4 pb-3"
                    style="background:linear-gradient(135deg,#78350f 0%,#d97706 100%);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                            style="width:46px;height:46px;background:rgba(217,119,6,0.25);flex-shrink:0;">
                            <i class="fa fa-user-edit" style="color:#f59e0b;font-size:1.1rem;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold text-white">{{ __('Edit Detail Kontak') }}</h5>
                            <small style="color:#fde68a;">{{ __('Ubah informasi profil dan kategori kontak') }}</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white ms-auto"
                        @click="closeEditContactModal"></button>
                </div>

                <!-- Body -->
                <div class="modal-body px-4 py-4" style="background:#f8fafc;max-height:70vh;overflow-y:auto;">
                    <form @submit.prevent="submitEditContact">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-primary small mb-1">
                                    <i class="fa fa-smile me-1 me-1 text-primary"></i>{{ __('Sapaan') }}
                                </label>
                                <div class="input-group">
                                    <select class="form-select" v-model="ecForm.sapaan" style="max-width:110px;">
                                        <option value="">-</option>
                                        <option value="Pak">Pak</option>
                                        <option value="Bu">Bu</option>
                                        <option value="Mas">Mas</option>
                                        <option value="Mbak">Mbak</option>
                                        <option value="Kak">Kak</option>
                                    </select>
                                    <input type="text" class="form-control" v-model="ecForm.sapaan"
                                        :placeholder="__('Atau ketik sapaan baru')">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-info small mb-1">
                                    <i class="fa fa-tag me-1 me-1 text-info"></i>{{ __('Nama Panggilan') }}
                                </label>
                                <input type="text" class="form-control" v-model="ecForm.panggilan"
                                    :placeholder="__('Contoh: Budi, Sari')">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-success small mb-1">
                                    <i class="fa fa-user me-1 me-1 text-success"></i>{{ __('Nama Lengkap') }} <span
                                        class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" v-model="ecForm.name"
                                    :placeholder="__('Nama lengkap kontak')" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-success small mb-1">
                                    <i class="fa fa-phone me-1 me-1 text-success"></i>{{ __('Nomor WA') }} <span
                                        class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">+62</span>
                                    <input type="text" class="form-control" v-model="ecForm.phone"
                                        placeholder="8xx xxxx xxxx" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-warning small mb-1">
                                    <i class="fa fa-envelope me-1 me-1 text-warning"></i>{{ __('Email') }}
                                </label>
                                <input type="email" class="form-control" v-model="ecForm.email"
                                    placeholder="email@contoh.com">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold small mb-1" style="color:#8b5cf6;">
                                    <i class="fa fa-tags me-1" style="color:#8b5cf6;""></i>{{ __('Kategori') }}
                                </label>
                                <div class=" input-group">
                                        <select class="form-select" v-model="ecForm.category" style="max-width:50%;">
                                            <option value="">{{ __('Pilih') }}</option>
                                            <option v-for="item in props.category" :value="item.category"
                                                :key="item.category">{{ item.category }}</option>
                                        </select>
                                        <input type="text" class="form-control" v-model="ecForm.category"
                                            :placeholder="__('Atau ketik baru')">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small mb-1" style="color:#ec4899;">
                                <i class="fa fa-venus-mars me-1" style="color:#ec4899;""></i>{{ __('Jenis Kelamin') }}
                                </label>
                                <select class=" form-select" v-model="ecForm.jenis_kelamin">
                                    <option value="">{{ __('Pilih') }}</option>
                                    <option value="Laki-laki">{{ __('Laki-laki') }}</option>
                                    <option value="Perempuan">{{ __('Perempuan') }}</option>
                                    </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-danger small mb-1">
                                <i class="fa fa-birthday-cake me-1 me-1 text-danger"></i>{{ __('Tanggal Lahir') }}
                            </label>
                            <div class="d-flex gap-1">
                                <select class="form-select" v-model="ecDay" style="flex:1">
                                    <option value="">{{ __('Tgl') }}</option>
                                    <option v-for="i in 31" :key="i" :value="String(i).padStart(2, '0')">{{ i }}</option>
                                </select>
                                <select class="form-select" v-model="ecMonth" style="flex:1">
                                    <option value="">{{ __('Bln') }}</option>
                                    <option v-for="i in 12" :key="i" :value="String(i).padStart(2, '0')">{{ i }}</option>
                                </select>
                                <select class="form-select" v-model="ecYear" style="flex:2">
                                    <option value="">{{ __('Thn') }}</option>
                                    <option v-for="y in ncYears" :key="y" :value="y">{{ y }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary small mb-1">
                                <i class="fa fa-briefcase me-1 me-1 text-secondary"></i>{{ __('Pekerjaan') }}
                            </label>
                            <input type="text" class="form-control" v-model="ecForm.pekerjaan"
                                :placeholder="__('Pekerjaan')">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary small mb-1">
                                <i class="fa fa-star me-1 me-1 text-secondary"></i>{{ __('Agama') }}
                            </label>
                            <select class="form-select" v-model="ecForm.agama">
                                <option value="">{{ __('Pilih') }}</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Budha">Budha</option>
                                <option value="Konghucu">Konghucu</option>
                                <option value="Lainnya">{{ __('Lainnya') }}</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-primary small mb-1">
                                <i class="fa fa-map me-1 me-1 text-primary"></i>{{ __('Provinsi') }}
                            </label>
                            <select class="form-select" v-model="ecForm.provinsi">
                                <option value="">{{ __('Pilih Provinsi') }}</option>
                                <option v-for="item in props.provinsi" :value="item.id" :key="'prov-ec-' + item.id">{{
                                    item.name }}</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-info small mb-1">
                                <i class="fa fa-city me-1 me-1 text-info"></i>{{ __('Kabupaten / Kota') }}
                            </label>
                            <select class="form-select" v-model="ecForm.kabupaten">
                                <option value="">{{ __('Pilih Kab / Kota') }}</option>
                                <option v-for="item in ecFilteredKabupaten" :value="item.id" :key="'kab-ec-' + item.id">{{
                                    item.full_name }}</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-success small mb-1">
                                <i class="fa fa-building me-1 me-1 text-success"></i>{{ __('Kecamatan') }}
                            </label>
                            <select class="form-select" v-model="ecForm.kecamatan">
                                <option value="">{{ __('Pilih Kecamatan') }}</option>
                                <option v-for="item in ecFilteredKecamatan" :value="item.id" :key="'kec-ec-' + item.id">{{
                                    item.name }}</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold text-danger small mb-1">
                                <i class="fa fa-map-marker-alt me-1 me-1 text-danger"></i>{{ __('Alamat') }}
                            </label>
                            <input type="text" class="form-control" v-model="ecForm.alamat"
                                :placeholder="__('Alamat lengkap')">
                        </div>

                        <div class="col-12">
                            <button type="button" class="btn btn-link btn-sm p-0 text-secondary"
                                @click="showEcParams = !showEcParams">
                                <i :class="showEcParams ? 'fa fa-chevron-up' : 'fa fa-chevron-down'" class="me-1"></i>
                                {{ showEcParams ? __('Sembunyikan Parameter Tambahan') : __('+ Tampilkan Parameter 1-5')
                                }}
                            </button>
                        </div>

                        <template v-if="showEcParams">
                            <div class="col-md-6" v-for="n in 5" :key="n">
                                <label class="form-label fw-semibold text-secondary small mb-1">
                                    <i class="fa fa-code me-1 me-1 text-secondary"></i>{{ __('Parameter') }} {{ n }}
                                </label>
                                <input type="text" class="form-control" v-model="ecForm['parameter_' + n]"
                                    :placeholder="__('Nilai parameter ') + n">
                            </div>
                        </template>

                </div>

                <!-- Footer Actions -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <button type="button" class="btn btn-outline-secondary" @click="closeEditContactModal">
                        {{ __('Batal') }}
                    </button>
                    <button type="submit" class="btn d-flex align-items-center gap-2 text-white fw-semibold"
                        :disabled="ecLoading"
                        style="background:#d97706;border:none;box-shadow:0 4px 12px rgba(217,119,6,0.35);border-radius:10px;padding:8px 18px;">
                        <span v-if="ecLoading" class="spinner-border spinner-border-sm"></span>
                        <i v-else class="fa fa-save"></i>
                        {{ ecLoading ? __('Menyimpan...') : __('Simpan Perubahan') }}
                    </button>
                </div>
                </form>
            </div>

        </div>
    </div>
    </div>

    <!-- ===== MODAL DELETE ===== -->
    <div v-if="modalDelete" class="modal" tabindex="-1" style="display:block;background:rgba(0,0,0,0.55);z-index:1050;">
        <div class="modal-dialog modal-dialog-centered" style="max-width:460px;">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">

                <!-- Header -->
                <div class="modal-header border-0 px-4 pt-4 pb-3"
                    style="background:linear-gradient(135deg,#1a0a0a 0%,#7f1d1d 100%);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                            style="width:44px;height:44px;background:rgba(239,68,68,0.2);flex-shrink:0;">
                            <i class="fa fa-trash-alt" style="color:#f87171;font-size:1.05rem;"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold text-white">{{ __('Hapus Kontak per Kategori') }}</h5>
                            <small style="color:#fca5a5;">{{ __('Tindakan ini tidak dapat dibatalkan') }}</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white ms-auto" @click="closeDeleteModal"></button>
                </div>

                <!-- Body -->
                <div class="modal-body px-4 py-4" style="background:#fafafa;">

                    <!-- Warning banner -->
                    <div class="d-flex align-items-start gap-2 p-3 rounded-3 mb-4"
                        style="background:#fff1f2;border:1px solid #fecaca;">
                        <i class="fa fa-exclamation-triangle mt-1" style="color:#ef4444;flex-shrink:0;"></i>
                        <p class="mb-0 small" style="color:#991b1b;">
                            {{ __('Semua kontak dalam kategori yang dipilih akan') }}
                            <strong>{{ __('dihapus permanen') }}</strong>.
                            {{ __('Pastikan Anda sudah melakukan export terlebih dahulu.') }}
                        </p>
                    </div>

                    <form @submit.prevent="processDelete(form)">
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark small mb-2">
                                <i class="fa fa-tags me-1 text-danger"></i>
                                {{ __('Pilih Kategori yang Ingin Dihapus') }}
                            </label>

                            <!-- Semua Kategori -->
                            <div class="d-flex align-items-center gap-2 mb-2 p-3 rounded-3 border"
                                :class="deleteForm.allCategories ? 'border-danger bg-danger bg-opacity-10' : 'bg-white'"
                                style="cursor:pointer" @click="toggleDeleteAll($event)">
                                <input type="checkbox" v-model="deleteForm.allCategories" id="del-cat-all"
                                    @change="onDeleteAllChange"
                                    style="width:16px;height:16px;flex-shrink:0;cursor:pointer;accent-color:#dc2626;">
                                <label class="fw-semibold mb-0" for="del-cat-all" style="cursor:pointer">
                                    <i class="fa fa-globe me-1 text-danger"></i> {{ __("Semua Kategori") }}
                                </label>
                            </div>

                            <!-- List Kategori -->
                            <div style="max-height:200px;overflow-y:auto;">
                                <div v-for="item in category" :key="item.category"
                                    class="d-flex align-items-center gap-2 mb-1 p-2 rounded-2 border"
                                    :class="deleteForm.categories.includes(item.category) ? 'border-danger bg-danger bg-opacity-10' : 'bg-white'"
                                    style="cursor:pointer" @click.stop="toggleDeleteCategory(item.category)">
                                    <input type="checkbox" :value="item.category" v-model="deleteForm.categories"
                                        :id="'del-cat-' + item.category" :disabled="deleteForm.allCategories"
                                        @click.stop
                                        style="width:16px;height:16px;flex-shrink:0;cursor:pointer;accent-color:#dc2626;">
                                    <label :for="'del-cat-' + item.category" class="mb-0" style="cursor:pointer">
                                        <span class="badge bg-danger bg-opacity-75 me-1"
                                            style="font-size:0.7rem">Kategori</span>
                                        {{ item.category || __("(Tanpa Kategori)") }}
                                    </label>
                                </div>
                            </div>

                            <div v-if="deleteError" class="text-danger small mt-2">
                                <i class="fa fa-exclamation-circle"></i> {{ deleteError }}
                            </div>
                        </div>

                        <hr class="my-3">

                        <!-- Password Konfirmasi -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark small mb-2">
                                <i class="fa fa-lock me-1 text-danger"></i>
                                {{ __("Konfirmasi Password") }}
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-white"><i class="fa fa-key text-danger"></i></span>
                                <input :type="showDeletePassword ? 'text' : 'password'"
                                    class="form-control border-start-0" v-model="deleteForm.password"
                                    :placeholder="__('Masukkan password akun Anda')" autocomplete="current-password">
                                <button type="button" class="btn btn-outline-secondary"
                                    @click="showDeletePassword = !showDeletePassword">
                                    <i :class="showDeletePassword ? 'fa fa-eye-slash' : 'fa fa-eye'"></i>
                                </button>
                            </div>
                            <div v-if="deletePasswordError" class="text-danger small mt-1">
                                <i class="fa fa-exclamation-circle"></i> {{ deletePasswordError }}
                            </div>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <button type="button" class="btn btn-outline-secondary" @click="closeDeleteModal">
                                {{ __("Batal") }}
                            </button>
                            <button type="submit" class="btn btn-danger d-flex align-items-center gap-2"
                                :disabled="deleteLoading">
                                <span v-if="deleteLoading" class="spinner-border spinner-border-sm"></span>
                                <i v-else class="fa fa-trash-alt"></i>
                                {{ deleteLoading ? __("Menghapus...") : __("Hapus Kategori Terpilih") }}
                                <span v-if="!deleteLoading && deleteForm.allCategories"
                                    class="badge bg-white text-danger ms-1">{{ __("Semua") }}</span>
                                <span v-else-if="!deleteLoading && deleteForm.categories.length > 0"
                                    class="badge bg-white text-danger ms-1">{{ deleteForm.categories.length }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Floating Bulk Actions Bar -->
        <div v-if="selectedRowKeys.length > 0" style="
                    position: fixed;
                    bottom: 24px;
                    left: 50%;
                    transform: translateX(-50%);
                    z-index: 1050;
                    background: rgba(17, 24, 39, 0.95);
                    backdrop-filter: blur(12px);
                    border: 1px solid rgba(99, 102, 241, 0.4);
                    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5), 0 0 20px rgba(99, 102, 241, 0.25);
                    border-radius: 20px;
                    padding: 14px 24px;
                    display: flex;
                    align-items: center;
                    gap: 20px;
                    animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1) both;
                 ">
            <div class="d-flex align-items-center gap-2">
                <div
                    style="width: 10px; height: 10px; background: #818cf8; border-radius: 50%; animation: pulse 1.5s infinite;">
                </div>
                <span style="color: #ffffff; font-weight: 600; font-size: 0.9rem; white-space: nowrap;">
                    {{ selectedRowKeys.length }} {{ __('kontak terpilih') }}
                </span>
            </div>

            <div style="width: 1px; height: 24px; background: rgba(255,255,255,0.15);"></div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                <!-- Bulk Category Switcher Dropdown -->
                <a-dropdown :trigger="['click']">
                    <button type="button" class="btn btn-sm d-flex align-items-center gap-2 fw-semibold"
                        style="background: rgba(13, 148, 136, 0.2); color: #2dd4bf; border: 1px solid rgba(13, 148, 136, 0.4); border-radius: 10px; padding: 6px 14px;">
                        <i class="fa fa-tags"></i> {{ __('Ubah Kategori Massal') }}
                    </button>
                    <template #overlay>
                        <a-menu
                            style="border-radius:12px;box-shadow:0 10px 25px -5px rgba(0,0,0,0.15);padding:6px;min-width:180px;max-height:250px;overflow-y:auto;">
                            <a-menu-item v-for="cat in props.category" :key="cat.category"
                                @click="bulkUpdateCategory(cat.category)"
                                style="border-radius:6px;font-size:0.85rem;padding:8px 12px;margin:2px 0;">
                                <span class="badge-category" :style="getCategoryStyle(cat.category)">{{ cat.category
                                    }}</span>
                            </a-menu-item>
                            <a-menu-divider />
                            <a-menu-item @click="bulkUpdateCategory(null)"
                                style="border-radius:6px;font-size:0.85rem;padding:8px 12px;color:#ef4444;">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa fa-times-circle"></i>
                                    <span>{{ __('Hapus Semua Kategori') }}</span>
                                </div>
                            </a-menu-item>
                        </a-menu>
                    </template>
                </a-dropdown>

                <!-- Bulk Delete Button -->
                <button type="button" @click="bulkDeleteContacts"
                    class="btn btn-sm btn-danger d-flex align-items-center gap-2 fw-semibold"
                    style="border-radius:10px; padding: 6px 14px; background: #dc2626; border: none; box-shadow: 0 4px 12px rgba(220,38,38,0.3);">
                    <i class="fa fa-trash"></i> {{ __('Hapus Terpilih') }}
                </button>

                <!-- Cancel Selection Button -->
                <button type="button" @click="selectedRowKeys = []"
                    class="btn btn-sm btn-secondary d-flex align-items-center gap-2 fw-semibold"
                    style="border-radius:10px; padding: 6px 14px; background: rgba(255,255,255,0.08); color: #d1d5db; border: 1px solid rgba(255,255,255,0.15);">
                    {{ __('Batal') }}
                </button>
            </div>
        </div>

        <!-- Styles for animations -->
        <style>
            @keyframes slideUp {
                from {
                    transform: translate(-50%, 50px);
                    opacity: 0;
                }

                to {
                    transform: translate(-50%, 0);
                    opacity: 1;
                }
            }

            @keyframes pulse {
                0% {
                    transform: scale(0.95);
                    box-shadow: 0 0 0 0 rgba(129, 140, 248, 0.7);
                }

                70% {
                    transform: scale(1);
                    box-shadow: 0 0 0 8px rgba(129, 140, 248, 0);
                }

                100% {
                    transform: scale(0.95);
                    box-shadow: 0 0 0 0 rgba(129, 140, 248, 0);
                }
            }

            .faq-item:hover {
                border-color: #cbd5e1 !important;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            }
        </style>

    </div>
</template>
<script setup>
import { ref, watch, onMounted, computed } from "vue";
import { router, usePage, Link, useForm } from "@inertiajs/vue3";
import { Inertia } from "@inertiajs/inertia";
import { route } from "ziggy-js";
import axios from "axios";
import CrmTabs from "@/Components/CrmTabs.vue";

const isLoading = ref(false);

const escapeHtml = (unsafe) => {
    if (!unsafe) return '';
    return unsafe
         .toString()
         .replace(/&/g, "&amp;")
         .replace(/</g, "&lt;")
         .replace(/>/g, "&gt;")
         .replace(/"/g, "&quot;")
         .replace(/'/g, "&#039;");
};

const modalDelete = ref(false);

const openModalDelete = () => {
    deleteForm.value = { allCategories: false, categories: [], password: '' };
    deleteError.value = '';
    deletePasswordError.value = '';
    showDeletePassword.value = false;
    deleteLoading.value = false;
    modalDelete.value = true;
};

const closeDeleteModal = () => {
    modalDelete.value = false;
};

let modalKontak = ref(false); // kept for compatibility

// ===== New Contact Modal =====
const modalNewContact = ref(false);
const newContactMethod = ref('manual');
const ncLoading = ref(false);
const showNcParams = ref(false);
const ncFile = ref(null);

const ncCurrentYear = new Date().getFullYear();
const ncYears = Array.from({ length: ncCurrentYear - 1899 }, (_, i) => ncCurrentYear - i);
const ncDay = ref('');
const ncMonth = ref('');
const ncYear = ref('');

const ncForm = ref({
    sapaan: '', panggilan: '', name: '', phone: '', email: '',
    alamat: '', category: '', tgl_lahir: '', pekerjaan: '',
    jenis_kelamin: '', agama: '',
    provinsi: '', kabupaten: '', kecamatan: '',
    parameter_1: '', parameter_2: '', parameter_3: '', parameter_4: '', parameter_5: '',
});

watch([ncDay, ncMonth, ncYear], () => {
    if (ncDay.value && ncMonth.value && ncYear.value) {
        ncForm.value.tgl_lahir = `${ncYear.value}-${ncMonth.value}-${ncDay.value}`;
    } else {
        ncForm.value.tgl_lahir = '';
    }
});

const openNewContactModal = () => {
    ncForm.value = {
        sapaan: '', panggilan: '', name: '', phone: '', email: '',
        alamat: '', category: '', tgl_lahir: '', pekerjaan: '',
        jenis_kelamin: '', agama: '',
        provinsi: '', kabupaten: '', kecamatan: '',
        parameter_1: '', parameter_2: '', parameter_3: '', parameter_4: '', parameter_5: '',
    };
    ncDay.value = ''; ncMonth.value = ''; ncYear.value = '';
    ncFile.value = null;
    showNcParams.value = false;
    newContactMethod.value = 'manual';
    modalNewContact.value = true;
};

const closeNewContactModal = () => {
    modalNewContact.value = false;
};

// ===== Edit Contact Modal =====
const modalEditContact = ref(false);
const ecLoading = ref(false);
const showEcParams = ref(false);

const ecDay = ref('');
const ecMonth = ref('');
const ecYear = ref('');

const ecForm = ref({
    id: null,
    sapaan: '', panggilan: '', name: '', phone: '', email: '',
    alamat: '', category: '', tgl_lahir: '', pekerjaan: '',
    jenis_kelamin: '', agama: '',
    provinsi: '', kabupaten: '', kecamatan: '',
    parameter_1: '', parameter_2: '', parameter_3: '', parameter_4: '', parameter_5: '',
});

watch([ecDay, ecMonth, ecYear], () => {
    if (ecDay.value && ecMonth.value && ecYear.value) {
        ecForm.value.tgl_lahir = `${ecYear.value}-${ecMonth.value}-${ecDay.value}`;
    } else {
        ecForm.value.tgl_lahir = '';
    }
});

const openEditContactModal = (contact) => {
    // Populate form data
    ecForm.value = {
        id: contact.id || null,
        sapaan: contact.sapaan || '',
        panggilan: contact.panggilan || '',
        name: contact.name || '',
        phone: contact.phone ? String(contact.phone).replace(/^62/, '').replace(/^\+62/, '') : '',
        email: contact.email || '',
        alamat: contact.alamat || '',
        category: contact.category || '',
        tgl_lahir: contact.tgl_lahir || '',
        pekerjaan: contact.pekerjaan || '',
        jenis_kelamin: contact.jenis_kelamin || '',
        agama: contact.agama || '',
        provinsi: contact.provinsi || '',
        kabupaten: contact.kabupaten || '',
        kecamatan: contact.kecamatan || '',
        parameter_1: contact.parameter_1 || '',
        parameter_2: contact.parameter_2 || '',
        parameter_3: contact.parameter_3 || '',
        parameter_4: contact.parameter_4 || '',
        parameter_5: contact.parameter_5 || '',
    };

    // Parse birthday if set
    if (contact.tgl_lahir) {
        const parts = contact.tgl_lahir.split('-');
        if (parts.length === 3) {
            ecYear.value = parseInt(parts[0]);
            ecMonth.value = parts[1];
            ecDay.value = parts[2];
        }
    } else {
        ecDay.value = ''; ecMonth.value = ''; ecYear.value = '';
    }

    // Check if parameters are filled to open extra params automatically
    showEcParams.value = !!(contact.parameter_1 || contact.parameter_2 || contact.parameter_3 || contact.parameter_4 || contact.parameter_5);

    modalEditContact.value = true;
};

const closeEditContactModal = () => {
    modalEditContact.value = false;
};

const submitEditContact = async () => {
    ecLoading.value = true;
    try {
        await axios.post('/crm/contact/store', ecForm.value);
        closeEditContactModal();
        Swal.fire({
            html: `<div style="text-align:center;padding:8px 0">
                <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#d97706,#f59e0b);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;box-shadow:0 8px 24px rgba(217,119,6,0.35);">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                </div>
                <h4 style="font-weight:700;color:#111827;margin:0 0 6px">${__('Kontak Berhasil Diubah!')}</h4>
                <p style="color:#6b7280;font-size:0.9rem;margin:0">${escapeHtml(ecForm.value.name) || __('Kontak')} ${__('telah diperbarui.')}</p>
            </div>`,
            showConfirmButton: true,
            confirmButtonText: `<i class="fa fa-check me-1"></i> OK`,
            confirmButtonColor: '#d97706',
            width: 380,
            timer: 5000,
            timerProgressBar: true,
        });
        router.reload({ only: ['contacts', 'category'] });
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error!', text: __('Terjadi kesalahan saat memperbarui kontak') });
    }
    ecLoading.value = false;
};

const handleNcFileChange = (event) => {
    ncFile.value = event.target.files[0] || null;
};

const handleNcFileDrop = (event) => {
    ncFile.value = event.dataTransfer.files[0] || null;
};

const submitNewContact = async () => {
    ncLoading.value = true;
    try {
        await axios.post('/crm/contact/store', ncForm.value);
        closeNewContactModal();
        Swal.fire({
            html: `<div style="text-align:center;padding:8px 0">
                <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;box-shadow:0 8px 24px rgba(99,102,241,0.35);">
                    <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                </div>
                <h4 style="font-weight:700;color:#111827;margin:0 0 6px">${__('Kontak Berhasil Ditambahkan!')}</h4>
                <p style="color:#6b7280;font-size:0.9rem;margin:0">${escapeHtml(ncForm.value.name) || __('Kontak baru')} ${__('sudah tersimpan.')}</p>
            </div>`,
            showConfirmButton: true,
            confirmButtonText: `<i class="fa fa-check me-1"></i> OK`,
            confirmButtonColor: '#6366f1',
            width: 380,
            timer: 5000,
            timerProgressBar: true,
        });
        router.reload({ only: ['contacts', 'category'] });
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error!', text: __('Terjadi kesalahan saat menyimpan kontak') });
    }
    ncLoading.value = false;
};

const submitNcFile = async () => {
    if (!ncFile.value) return;
    ncLoading.value = true;
    const fd = new FormData();
    fd.append('file', ncFile.value);
    try {
        await axios.post('/crm/contact/store', fd, { headers: { 'Content-Type': 'multipart/form-data' } });
        closeNewContactModal();
        Swal.fire({
            icon: 'success',
            title: __('Upload Berhasil!'),
            text: __('Data sedang diproses di latar belakang'),
            confirmButtonText: 'OK',
            timer: 8000,
            timerProgressBar: true,
        });
    } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error!', text: __('Gagal mengupload file') });
    }
    ncLoading.value = false;
};

// ===== Export Modal State =====
const modalExport = ref(false);
const showExportPassword = ref(false);
const exportLoading = ref(false);
const exportError = ref({ categories: '', password: '' });
const exportForm = ref({
    allCategories: true,
    categories: [],
    password: '',
});

const openExportModal = () => {
    exportForm.value = { allCategories: true, categories: [], password: '' };
    exportError.value = { categories: '', password: '' };
    showExportPassword.value = false;
    modalExport.value = true;
};

const closeExportModal = () => {
    modalExport.value = false;
};

const onAllCategoriesChange = () => {
    if (exportForm.value.allCategories) {
        exportForm.value.categories = [];
    }
};

const toggleAllCategories = (e) => {
    if (e.target.tagName === 'INPUT') return;
    exportForm.value.allCategories = !exportForm.value.allCategories;
    onAllCategoriesChange();
};

const toggleCategory = (cat) => {
    if (exportForm.value.allCategories) return;
    const idx = exportForm.value.categories.indexOf(cat);
    if (idx > -1) {
        exportForm.value.categories.splice(idx, 1);
    } else {
        exportForm.value.categories.push(cat);
    }
};

const processExport = async () => {
    exportError.value = { categories: '', password: '' };

    if (!exportForm.value.allCategories && exportForm.value.categories.length === 0) {
        exportError.value.categories = __('Pilih minimal satu kategori atau centang "Semua Kategori"');
        return;
    }
    if (!exportForm.value.password) {
        exportError.value.password = __('Password tidak boleh kosong');
        return;
    }

    exportLoading.value = true;
    try {
        const response = await axios.post('/crm/contact/export', {
            all_categories: exportForm.value.allCategories,
            categories: exportForm.value.categories,
            password: exportForm.value.password,
        }, { responseType: 'blob' });

        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', 'contacts.xlsx');
        document.body.appendChild(link);
        link.click();
        link.remove();
        window.URL.revokeObjectURL(url);

        closeExportModal();
        const categoryLabel = exportForm.value.allCategories
            ? __('Semua Kategori')
            : exportForm.value.categories.join(', ');
        Swal.fire({
            html: `
                <div style="text-align:center;padding:8px 0">
                    <div style="
                        width:72px;height:72px;border-radius:50%;
                        background:linear-gradient(135deg,#22c55e,#16a34a);
                        display:flex;align-items:center;justify-content:center;
                        margin:0 auto 16px;
                        box-shadow:0 8px 24px rgba(34,197,94,0.35);
                        animation:pop .4s cubic-bezier(.175,.885,.32,1.275) both;
                    ">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>
                    <h4 style="font-weight:700;color:#111827;margin:0 0 6px">
                        ${__('Export Berhasil!')}
                    </h4>
                    <p style="color:#6b7280;font-size:0.92rem;margin:0 0 14px">
                        ${__('Data kontak berhasil diunduh ke perangkat Anda')}
                    </p>
                    <div style="
                        background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;
                        padding:10px 16px;display:inline-flex;align-items:center;gap:8px;
                        font-size:0.85rem;color:#15803d;font-weight:500;
                    ">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        contacts.xlsx &nbsp;·&nbsp; ${categoryLabel}
                    </div>
                </div>
                <style>
                    @keyframes pop {
                        0%{transform:scale(0);opacity:0}
                        100%{transform:scale(1);opacity:1}
                    }
                .faq-item:hover {
    border-color: #cbd5e1 !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
}
</style>
            `,
            showConfirmButton: true,
            confirmButtonText: `<i class="fa fa-check me-1"></i> ${__('Oke, Terima Kasih!')}`,
            confirmButtonColor: '#16a34a',
            background: '#ffffff',
            customClass: {
                popup: 'rounded-4 shadow-lg',
                confirmButton: 'px-4 py-2 rounded-3 fw-semibold',
            },
            buttonsStyling: true,
            width: 420,
            timer: 20000,
            timerProgressBar: true,
        });
    } catch (err) {
        exportLoading.value = false;
        if (err.response && err.response.status === 401) {
            const text = await err.response.data.text();
            let msg = __('Password salah');
            try { msg = JSON.parse(text).message || msg; } catch { }
            exportError.value.password = msg;
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: __('Terjadi kesalahan saat export'),
                confirmButtonText: 'OK',
            });
        }
        return;
    }
    exportLoading.value = false;
};

const faqs = computed(() => [
    {
        q: __("Format nomor WA yang benar seperti apa?"),
        a: __("Anda bisa menggunakan format 08..., 628..., atau +628... Sistem kami akan secara otomatis membersihkan dan merapikan formatnya menjadi standar internasional (+62) agar pesan Anda siap dikirim tanpa kendala.")
    },
    {
        q: __("Bagaimana jika saya upload kontak dari Excel dengan nomor yang sudah ada?"),
        a: __("Sistem akan secara otomatis mendeteksi nomor yang sama berdasarkan kategori. Kami tidak akan membuat kontak ganda. Sistem hanya akan memperbarui data lama dengan data baru (seperti Nama) yang Anda isi di Excel.")
    },
    {
        q: __("Berapa batas maksimal upload kontak dari file Excel?"),
        a: __("Sistem kami dapat memproses ribuan kontak sekaligus. Namun untuk menjaga kestabilan performa dan menghindari timeout pada koneksi internet Anda, kami sangat menyarankan maksimal 5.000 kontak untuk setiap kali proses upload.")
    },
    {
        q: __("Apakah data kontak pelanggan saya dijamin aman?"),
        a: __("Sangat aman! Privasi dan keamanan data adalah prioritas utama kami. Data kontak Anda tersimpan di database yang terisolasi dan tidak akan pernah dibagikan atau dilihat oleh pihak manapun.")
    },
    {
        q: __("Bagaimana cara menyapa kontak dengan namanya secara otomatis saat broadcast?"),
        a: __("Sangat mudah. Saat menyusun pesan Broadcast atau Auto Reply, Anda cukup menyisipkan variabel [sapaan] dan [nama]. Sistem akan otomatis merubah variabel tersebut dengan nama masing-masing penerima saat pesan terkirim.")
    },
    {
        q: __("Apakah saya bisa mendownload (export) kembali daftar kontak saya?"),
        a: __("Tentu saja. Anda bisa mem-backup atau mengambil data Anda kapan saja dengan menggunakan tombol 'Export' yang ada di atas tabel. Sistem akan mengunduhnya dalam format Excel yang rapi.")
    },
    {
        q: __("Bagaimana cara menghapus banyak kontak sekaligus?"),
        a: __("Anda bisa menggunakan kotak centang (checkbox) di pojok kiri atas tabel untuk memilih semua kontak yang tampil di layar, lalu tekan tombol 'Hapus'.")
    },
    {
        q: __("Kenapa kolom Provinsi, Kota, atau Pekerjaan tidak muncul di tabel saya?"),
        a: __("Untuk menjaga agar tabel tetap rapi dan tidak terlalu padat, beberapa kolom disembunyikan secara bawaan (default). Anda bisa memunculkannya kapan saja dengan mengklik menu 'Pilih Kolom' di sebelah kiri kotak pencarian.")
    },
    {
        q: __("Apakah kontak akan otomatis bertambah jika ada yang chat ke WA kita?"),
        a: __("Ya! Mulai sekarang AiWhat akan secara otomatis menyimpan nomor kontak baru setiap kali ada pesan masuk dari nomor yang belum terdaftar. Kontak tersebut akan otomatis dimasukkan ke dalam kategori bulanan (contoh: Response Juni 2026, Pesponse Agustus 2026, dan seterusnya) sesuai kapan kontak tersebut masuk")
    }
]);

const activeFaq = ref(null);
const toggleFaq = (index) => {
    activeFaq.value = activeFaq.value === index ? null : index;
};

onMounted(() => {
    Inertia.on("start", () => {
        isLoading.value = true;
    });
    Inertia.on("finish", () => {
        isLoading.value = false;
    });

    // Check for edit_id in URL query parameters
    const urlParams = new URLSearchParams(window.location.search);
    const editId = urlParams.get('edit_id');
    if (editId) {
        axios.get('/crm/contact/detail', { params: { id: editId } })
            .then(response => {
                if (response.data.status === 200 && response.data.data) {
                    openEditContactModal(response.data.data);

                    // Clean up URL query parameters seamlessly
                    const newUrl = window.location.pathname;
                    window.history.replaceState({}, document.title, newUrl);
                }
            })
            .catch(err => {
                console.error('Gagal mengambil data kontak detail:', err);
            });
    }
});

const page = usePage();

// Props dari Inertia
const props = defineProps({
    contacts: Object,
    filters: Object,
    category: Array,
    stats: Object,
    provinsi: { type: Array, default: () => [] },
    kabupaten: { type: Array, default: () => [] },
    kecamatan: { type: Array, default: () => [] },
});

const ncFilteredKabupaten = computed(() => {
    return props.kabupaten.filter((item) => item.province_id === ncForm.value.provinsi);
});
const ncFilteredKecamatan = computed(() => {
    return props.kecamatan.filter((item) => item.regency_id === ncForm.value.kabupaten);
});
watch(() => ncForm.value.provinsi, () => {
    ncForm.value.kabupaten = "";
    ncForm.value.kecamatan = "";
});
watch(() => ncForm.value.kabupaten, () => {
    ncForm.value.kecamatan = "";
});

const ecFilteredKabupaten = computed(() => {
    return props.kabupaten.filter((item) => item.province_id === ecForm.value.provinsi);
});
const ecFilteredKecamatan = computed(() => {
    return props.kecamatan.filter((item) => item.regency_id === ecForm.value.kabupaten);
});
watch(() => ecForm.value.provinsi, () => {
    ecForm.value.kabupaten = "";
    ecForm.value.kecamatan = "";
});
watch(() => ecForm.value.kabupaten, () => {
    ecForm.value.kecamatan = "";
});

const form = useForm({
    kategori: "",
    category: props.category.category || "",
});

const data = ref(props.contacts.data || []);
const currentPage = ref(props.contacts.current_page);
const pageSize = ref(props.filters.per_page || 10);
const total = ref(props.contacts.total);
const search = ref(props.filters.search || "");
const selectedCategoryFilter = ref(props.filters.category || "");

const selectedRowKeys = ref([]);
const onSelectChange = (keys) => {
    selectedRowKeys.value = keys;
};
const rowSelection = computed(() => {
    return {
        selectedRowKeys: selectedRowKeys.value,
        onChange: onSelectChange,
    };
});

// ===== Phone Masking =====
const revealAllPhones = ref(false);
const revealedPhones = ref(new Set());

// ===== Category Badge Color =====
const categoryColors = [
    { bg: '#ede9fe', color: '#6d28d9', border: '#c4b5fd' }, // violet
    { bg: '#dbeafe', color: '#1d4ed8', border: '#93c5fd' }, // blue
    { bg: '#dcfce7', color: '#15803d', border: '#86efac' }, // green
    { bg: '#fef3c7', color: '#b45309', border: '#fde68a' }, // amber
    { bg: '#fce7f3', color: '#be185d', border: '#f9a8d4' }, // pink
    { bg: '#e0f2fe', color: '#0369a1', border: '#7dd3fc' }, // sky
    { bg: '#f0fdf4', color: '#166534', border: '#bbf7d0' }, // emerald
    { bg: '#fff7ed', color: '#c2410c', border: '#fed7aa' }, // orange
];
const categoryColorMap = {};
let colorIdx = 0;
const formatPhoneForWa = (phone) => {
    if (!phone) return "";
    let clean = phone.replace(/[^0-9]/g, "");
    if (clean.startsWith("0")) {
        clean = "62" + clean.substr(1);
    }
    return clean;
};

const getCategoryStyle = (cat) => {
    if (!cat) return {};
    if (!categoryColorMap[cat]) {
        categoryColorMap[cat] = categoryColors[colorIdx % categoryColors.length];
        colorIdx++;
    }
    const c = categoryColorMap[cat];
    return `background:${c.bg};color:${c.color};border:1px solid ${c.border};`;
};

const toggleAllPhones = () => {
    revealAllPhones.value = !revealAllPhones.value;
    if (revealAllPhones.value) {
        // Tambahkan semua id data yang sedang tampil
        revealedPhones.value = new Set(data.value.map(r => r.id));
    } else {
        revealedPhones.value = new Set();
    }
};

const togglePhone = (id) => {
    const s = new Set(revealedPhones.value);
    if (s.has(id)) s.delete(id);
    else s.add(id);
    revealedPhones.value = s;
    // Update revealAll state jika semua sudah terbuka / tertutup
    revealAllPhones.value = s.size === data.value.length;
};

// Column table
const __ = (key) => {
    const translations = usePage().props.translations || {};
    return translations[key] || key;
};

// Column table
const columns = computed(() => [
    {
        title: __("No"),
        key: "no",
        className: "text-center",
        width: 50,
        fixed: 'left',
        customRender: ({ index }) => {
            return (currentPage.value - 1) * pageSize.value + index + 1;
        },
        sorter: (a, b) => a.id - b.id,
    },
    {
        title: __("Kategori"),
        dataIndex: "category",
        key: "category",
        className: "text-start",
        width: 170,
        sorter: (a, b) => (a.category || "").localeCompare(b.category || ""),
    },
    {
        title: __("Sapaan"),
        dataIndex: "sapaan",
        key: "sapaan",
        className: "text-start",
        width: 90,
        sorter: (a, b) => (a.sapaan || "").localeCompare(b.sapaan || ""),
    },
    {
        title: __("Panggilan"),
        dataIndex: "panggilan",
        key: "panggilan",
        className: "text-start",
        width: 110,
        sorter: (a, b) => (a.panggilan || "").localeCompare(b.panggilan || ""),
    },
    {
        title: __("Nama"),
        dataIndex: "name",
        key: "name",
        className: "text-start",
        width: 160,
        sorter: (a, b) => (a.name || "").localeCompare(b.name || ""),
    },
    {
        title: __("Nomor"),
        dataIndex: "phone",
        key: "phone",
        className: "text-end",
        width: 200,
        sorter: (a, b) => (a.phone || "").localeCompare(b.phone || ""),
    },
    {
        title: __("Email"),
        dataIndex: "email",
        key: "email",
        className: "text-start",
        width: 220,
        sorter: (a, b) => (a.email || "").localeCompare(b.email || ""),
    },
    {
        title: __("Alamat"),
        dataIndex: "alamat",
        key: "alamat",
        className: "text-start",
        width: 200,
        sorter: (a, b) => (a.alamat || "").localeCompare(b.alamat || ""),
    },
    {
        title: __("Tgl Lahir"),
        dataIndex: "tgl_lahir",
        key: "tgl_lahir",
        className: "text-start",
        width: 120,
        sorter: (a, b) => (a.tgl_lahir || "").localeCompare(b.tgl_lahir || ""),
    },
    {
        title: __("Pekerjaan"),
        dataIndex: "pekerjaan",
        key: "pekerjaan",
        className: "text-start",
        width: 150,
        sorter: (a, b) => (a.pekerjaan || "").localeCompare(b.pekerjaan || ""),
    },
    {
        title: __("Jenis Kelamin"),
        dataIndex: "jenis_kelamin",
        key: "jenis_kelamin",
        className: "text-start",
        width: 130,
        sorter: (a, b) => (a.jenis_kelamin || "").localeCompare(b.jenis_kelamin || ""),
    },
    {
        title: __("Agama"),
        dataIndex: "agama",
        key: "agama",
        className: "text-start",
        width: 120,
        sorter: (a, b) => (a.agama || "").localeCompare(b.agama || ""),
    },
    {
        title: __("Provinsi"),
        key: "provinsi",
        className: "text-start",
        width: 150,
        customRender: ({ record }) => {
            if (!record.provinsi) return "-";
            const p = props.provinsi.find(x => x.id == record.provinsi);
            return p ? p.name : record.provinsi;
        }
    },
    {
        title: __("Kabupaten / Kota"),
        key: "kabupaten",
        className: "text-start",
        width: 170,
        customRender: ({ record }) => {
            if (!record.kabupaten) return "-";
            const k = props.kabupaten.find(x => x.id == record.kabupaten);
            return k ? k.full_name : record.kabupaten;
        }
    },
    {
        title: __("Kecamatan"),
        key: "kecamatan",
        className: "text-start",
        width: 150,
        customRender: ({ record }) => {
            if (!record.kecamatan) return "-";
            const k = props.kecamatan.find(x => x.id == record.kecamatan);
            return k ? k.name : record.kecamatan;
        }
    },
    {
        title: __("Parameter 1"),
        dataIndex: "parameter_1",
        key: "parameter_1",
        className: "text-start",
        width: 150,
        sorter: (a, b) => (a.parameter_1 || "").localeCompare(b.parameter_1 || ""),
    },
    {
        title: __("Parameter 2"),
        dataIndex: "parameter_2",
        key: "parameter_2",
        className: "text-start",
        width: 150,
        sorter: (a, b) => (a.parameter_2 || "").localeCompare(b.parameter_2 || ""),
    },
    {
        title: __("Parameter 3"),
        dataIndex: "parameter_3",
        key: "parameter_3",
        className: "text-start",
        width: 150,
        sorter: (a, b) => (a.parameter_3 || "").localeCompare(b.parameter_3 || ""),
    },
    {
        title: __("Parameter 4"),
        dataIndex: "parameter_4",
        key: "parameter_4",
        className: "text-start",
        width: 150,
        sorter: (a, b) => (a.parameter_4 || "").localeCompare(b.parameter_4 || ""),
    },
    {
        title: __("Parameter 5"),
        dataIndex: "parameter_5",
        key: "parameter_5",
        className: "text-start",
        width: 150,
        sorter: (a, b) => (a.parameter_5 || "").localeCompare(b.parameter_5 || ""),
    },
    {
        title: __("Action"),
        key: "action",
        className: "text-center",
        width: 130,
        fixed: 'right',
    },
]);

const columnOptions = computed(() => columns.value.map((col) => ({
    label: col.title,
    value: col.key,
})));

// State kolom yang tampil (default)
const visibleColumns = ref([
    "no",
    "category",
    "name",
    "phone",
    "action",
]);

// Filter kolom sesuai pilihan user
const filteredColumns = computed(() => {
    return columns.value.filter((col) => visibleColumns.value.includes(col.key));
});

// Handle perubahan halaman dan page size
function handleTableChange(pagination) {
    currentPage.value = pagination.current; // update current page di FE
    pageSize.value = pagination.pageSize; // update page size di FE
    router.get(
        route("contact.index"),
        {
            page: pagination.current,
            per_page: pagination.pageSize,
            search: search.value,
            category: selectedCategoryFilter.value,
        },
        {
            preserveState: true,
            replace: true,
        }
    );
}

function handlePageSizeChange(event) {
    const newSize = parseInt(event.target.value);
    pageSize.value = newSize;
    currentPage.value = 1;
    handleTableChange({ current: 1, pageSize: newSize });
}

function handleSearch() {
    router.get(
        route("contact.index"),
        {
            search: search.value,
            per_page: pageSize.value,
            category: selectedCategoryFilter.value,
        },
        {
            preserveState: true,
            replace: true,
        }
    );
}

function handleCategoryFilter(catName) {
    selectedCategoryFilter.value = catName;
    router.get(
        route("contact.index"),
        {
            search: search.value,
            per_page: pageSize.value,
            category: catName,
        },
        {
            preserveState: true,
            replace: true,
        }
    );
}

const bulkUpdateCategory = (newCat) => {
    Swal.fire({
        html: `<div style="text-align:center;padding:10px 0;">
            <div style="width:68px;height:68px;border-radius:50%;background:rgba(13,148,136,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 8px 24px rgba(13,148,136,0.25);">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#0d9488" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
            </div>
            <h4 style="font-weight:800;color:#111827;margin:0 0 8px;font-size:1.25rem;">${__('Pindahkan Kategori?')}</h4>
            <p style="color:#6b7280;font-size:0.95rem;margin:0;line-height:1.5;">${__('Anda akan memindahkan')} <strong>${selectedRowKeys.value.length}</strong> ${__('kontak terpilih ke kategori')} <strong>"${newCat || 'Tanpa Kategori'}"</strong>.</p>
        </div>`,
        showCancelButton: true,
        confirmButtonText: `<i class="fa fa-check me-1.5"></i> ${__('Ya, Ubah')}`,
        cancelButtonText: __('Batal'),
        confirmButtonColor: '#0d9488',
        cancelButtonColor: '#9ca3af',
        width: 400,
        focusCancel: true,
    }).then((result) => {
        if (result.value) {
            axios.post('/crm/contact/bulk-update-category', {
                ids: selectedRowKeys.value,
                category: newCat
            }).then((response) => {
                if (response.data.status === 200) {
                    Swal.fire({
                        title: __("Berhasil!"),
                        text: response.data.message,
                        icon: "success",
                        confirmButtonText: "OK",
                    });
                    selectedRowKeys.value = [];
                    router.reload({ preserveState: false });
                } else {
                    throw new Error();
                }
            }).catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: __('Error!'),
                    text: __('Gagal memperbarui kategori kontak secara massal'),
                    confirmButtonText: 'OK',
                });
            });
        }
    });
};

const bulkDeleteContacts = () => {
    Swal.fire({
        html: `<div style="text-align:center;padding:10px 0;">
            <div style="width:68px;height:68px;border-radius:50%;background:rgba(239,68,68,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 8px 24px rgba(239,68,68,0.25);">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
            </div>
            <h4 style="font-weight:800;color:#111827;margin:0 0 8px;font-size:1.25rem;">${__('Hapus Kontak Terpilih?')}</h4>
            <p style="color:#6b7280;font-size:0.95rem;margin:0;line-height:1.5;">${__('Anda akan menghapus')} <strong>${selectedRowKeys.value.length}</strong> ${__('kontak terpilih secara permanen. Tindakan ini tidak dapat dibatalkan.')}</p>
        </div>`,
        showCancelButton: true,
        confirmButtonText: `<i class="fa fa-trash-alt me-1.5"></i> ${__('Ya, Hapus Semua')}`,
        cancelButtonText: __('Batal'),
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#9ca3af',
        width: 400,
        focusCancel: true,
    }).then((result) => {
        if (result.value) {
            axios.post('/crm/contact/bulk-delete', {
                ids: selectedRowKeys.value
            }).then((response) => {
                if (response.data.status === 200) {
                    Swal.fire({
                        title: __("Berhasil!"),
                        text: response.data.message,
                        icon: "success",
                        confirmButtonText: "OK",
                    });
                    selectedRowKeys.value = [];
                    router.reload({ preserveState: false });
                } else {
                    throw new Error();
                }
            }).catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: __('Error!'),
                    text: __('Gagal menghapus kontak secara massal'),
                    confirmButtonText: 'OK',
                });
            });
        }
    });
};

function exportContact() {
    modalKontak.value = true;
}

function exportData() {
    if (!form.kategori) {
        alert(__("Pilih kategori terlebih dahulu"));
        return;
    }
    // Buka URL GET untuk download Excel
    window.location.href = `/contact/export?kategori=${encodeURIComponent(
        form.kategori
    )}`;
}

function cancelExport() {
    modalKontak.value = false;
}

watch(
    () => props.contacts,
    (newVal) => {
        data.value = newVal.data;
        currentPage.value = newVal.current_page;
        total.value = newVal.total;
    }
);

const deleteContact = (id) => {
    Swal.fire({
        html: `<div style="text-align:center;padding:10px 0;">
            <div style="width:68px;height:68px;border-radius:50%;background:rgba(239,68,68,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 8px 24px rgba(239,68,68,0.25);">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
            </div>
            <h4 style="font-weight:800;color:#111827;margin:0 0 8px;font-size:1.25rem;">${__('Apakah Anda Yakin?')}</h4>
            <p style="color:#6b7280;font-size:0.95rem;margin:0;line-height:1.5;">${__('Kontak ini akan dihapus secara permanen dari sistem dan tidak dapat dipulihkan.')}</p>
        </div>`,
        showCancelButton: true,
        confirmButtonText: `<i class="fa fa-trash-alt me-1.5"></i> ${__('Ya, Hapus')}`,
        cancelButtonText: __('Batal'),
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#9ca3af',
        width: 400,
        focusCancel: true,
    }).then((result) => {
        if (result.value) {
            axios.post(`/crm/contact/delete`, { id: id }).then((response) => {
                if (response.status === 200) {
                    Swal.fire({
                        title: __("Berhasil!"),
                        text: __("Kontak berhasil dihapus"),
                        icon: "success",
                        confirmButtonText: "OK",
                    });
                    // contacts.value = contacts.value.filter(
                    //     (contact) => contact.id !== id
                    // );
                    // console.log(contacts);

                    Inertia.reload();
                } else {
                    Swal.fire({
                        title: __("Error!"),
                        text: __("Terjadi kesalahan"),
                        icon: "error",
                        confirmButtonText: "OK",
                    });
                }
            });
        }
    });
};

const quickUpdateCategory = (record, newCategory) => {
    const oldCategory = record.category;
    record.category = newCategory;

    axios.post('/crm/contact/update-category', {
        id: record.id,
        category: newCategory
    }).then((response) => {
        if (response.data.status === 200) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
            Toast.fire({
                icon: 'success',
                title: __('Kategori berhasil diperbarui')
            });
        } else {
            throw new Error('Gagal');
        }
    }).catch((err) => {
        record.category = oldCategory;
        Swal.fire({
            icon: 'error',
            title: __('Error!'),
            text: __('Gagal memperbarui kategori'),
            confirmButtonText: 'OK',
        });
    });
};

// ===== Delete Multi Category State =====
const deleteForm = ref({ allCategories: false, categories: [], password: '' });
const deleteError = ref('');
const deletePasswordError = ref('');
const showDeletePassword = ref(false);
const deleteLoading = ref(false);

const onDeleteAllChange = () => {
    if (deleteForm.value.allCategories) deleteForm.value.categories = [];
};
const toggleDeleteAll = (e) => {
    if (e.target.tagName === 'INPUT') return;
    deleteForm.value.allCategories = !deleteForm.value.allCategories;
    onDeleteAllChange();
};
const toggleDeleteCategory = (cat) => {
    if (deleteForm.value.allCategories) return;
    const idx = deleteForm.value.categories.indexOf(cat);
    if (idx > -1) deleteForm.value.categories.splice(idx, 1);
    else deleteForm.value.categories.push(cat);
};

const processDelete = (category) => {
    deleteError.value = '';
    deletePasswordError.value = '';
    const isAll = deleteForm.value.allCategories;
    const selected = deleteForm.value.categories;
    if (!isAll && selected.length === 0) {
        deleteError.value = __('Pilih minimal satu kategori atau centang "Semua Kategori"');
        return;
    }
    if (!deleteForm.value.password) {
        deletePasswordError.value = __('Password tidak boleh kosong');
        return;
    }

    const catLabel = isAll ? __('Semua Kategori') : selected.join(', ');
    Swal.fire({
        html: `<div style="text-align:center;padding:4px 0">
            <div style="width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#7f1d1d,#ef4444);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;box-shadow:0 8px 24px rgba(239,68,68,0.35);">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v6"></path><path d="M14 11v6"></path><path d="M9 6V4h6v2"></path></svg>
            </div>
            <h4 style="font-weight:700;color:#111827;margin:0 0 6px">${__("Yakin Hapus Kategori Ini?")}</h4>
            <p style="color:#6b7280;font-size:0.9rem;margin:0 0 10px">
                ${__("Semua kontak dalam kategori:")}
                <strong style="color:#dc2626">"${catLabel}"</strong>
                ${__("akan dihapus permanen.")}
            </p>
            <div style="background:#fff1f2;border:1px solid #fecaca;border-radius:8px;padding:10px;font-size:0.82rem;color:#991b1b;">
                ⚠️ ${__("Tindakan ini tidak dapat dibatalkan!")}
            </div>
        </div>`,
        showCancelButton: true,
        confirmButtonText: `<i class="fa fa-trash-alt me-1"></i> ${__("Ya, Hapus Sekarang")}`,
        cancelButtonText: __("Batal"),
        confirmButtonColor: "#dc2626",
        cancelButtonColor: "#6b7280",
        reverseButtons: true,
        width: 420,
    }).then((result) => {
        if (!result.isConfirmed) return;
        deleteLoading.value = true;
        axios.post("/crm/contact/delete", {
            all_categories: isAll,
            categories: selected,
            password: deleteForm.value.password,
        }).then((response) => {
            deleteLoading.value = false;
            if (response.status === 200) {
                closeDeleteModal();
                deleteForm.value = { allCategories: false, categories: [], password: '' };
                Swal.fire({
                    html: `<div style="text-align:center;padding:8px 0">
                        <div style="width:72px;height:72px;border-radius:50%;
                            background:linear-gradient(135deg,#22c55e,#16a34a);
                            display:flex;align-items:center;justify-content:center;
                            margin:0 auto 16px;
                            box-shadow:0 8px 24px rgba(34,197,94,0.35);
                            animation:pop .4s cubic-bezier(.175,.885,.32,1.275) both;">
                            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        </div>
                        <h4 style="font-weight:700;color:#111827;margin:0 0 6px">${__("Berhasil Dihapus!")}</h4>
                        <p style="color:#6b7280;font-size:0.92rem;margin:0 0 14px">
                            ${__("Data kontak berhasil dihapus dari sistem")}
                        </p>
                        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:10px 16px;display:inline-flex;align-items:center;gap:8px;font-size:0.85rem;color:#15803d;font-weight:500;">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6l-1 14H6L5 6"></path></svg>
                            ${catLabel}
                        </div>
                        <style>@keyframes pop{0%{transform:scale(0);opacity:0}100%{transform:scale(1);opacity:1}}.faq-item:hover {
    border-color: #cbd5e1 !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
}
</style>
                    </div>`,
                    showConfirmButton: true,
                    confirmButtonText: `<i class="fa fa-check me-1"></i> ${__("Oke, Terima Kasih!")}`,
                    confirmButtonColor: "#16a34a",
                    background: "#ffffff",
                    customClass: { popup: "rounded-4 shadow-lg", confirmButton: "px-4 py-2 rounded-3 fw-semibold" },
                    width: 420,
                    timer: 20000,
                    timerProgressBar: true,
                });
                Inertia.reload();
            } else {
                Swal.fire({ icon: "error", title: "Error!", text: __("Terjadi kesalahan"), confirmButtonText: "OK" });
            }
        }).catch((err) => {
            deleteLoading.value = false;
            if (err.response && err.response.status === 401) {
                deletePasswordError.value = err.response.data.message || __("Password salah");
            } else {
                Swal.fire({ icon: "error", title: "Error!", text: __("Terjadi kesalahan"), confirmButtonText: "OK" });
            }
        });
    });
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
.ant-table-tbody>tr:hover>td {
    background: #f0f4ff !important;
    transition: background 0.15s ease;
}

/* Striped rows */
.ant-table-tbody>tr:nth-child(even)>td {
    background: #fafbff;
}

/* Table cell padding - compact */
td.ant-table-cell {
    padding: 8px 12px !important;
    vertical-align: middle;
    font-size: 0.85rem;
    color: #374151;
    border-bottom: 1px solid #f1f5f9 !important;
}

/* Category badge pill */
.badge-category {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.02em;
    white-space: nowrap;
    max-width: 160px;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Phone masked text */
.phone-masked {
    font-family: monospace;
    font-size: 0.85rem;
    color: #1e1b4b;
    font-weight: 500;
    letter-spacing: 1px;
}

.phone-dots {
    letter-spacing: 3px;
    color: #374151;
    font-size: 0.75rem;
}

/* Action buttons */
.btn-warning.btn-sm {
    background: linear-gradient(135deg, #f59e0b, #d97706) !important;
    border: none !important;
    border-radius: 8px !important;
    color: #fff !important;
    font-size: 0.78rem !important;
    padding: 4px 10px !important;
    box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
    transition: transform 0.15s, box-shadow 0.15s;
}

.btn-warning.btn-sm:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
}

.btn-danger.btn-sm {
    background: linear-gradient(135deg, #ef4444, #dc2626) !important;
    border: none !important;
    border-radius: 8px !important;
    font-size: 0.78rem !important;
    padding: 4px 10px !important;
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
    transition: transform 0.15s, box-shadow 0.15s;
}

.btn-danger.btn-sm:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
}

/* Card table styling */
.ant-table {
    border-radius: 12px;
    overflow: hidden;
}

.ant-table-container {
    border-radius: 12px;
}

/* ===== PAGINATION PREMIUM ===== */

/* Wrapper utama */
.ant-pagination {
    display: flex !important;
    align-items: center !important;
    gap: 4px !important;
    padding: 16px 4px 4px !important;
}

/* Semua item pagination */
.ant-pagination-item {
    min-width: 36px !important;
    height: 36px !important;
    border-radius: 10px !important;
    border: 1.5px solid #e0e7ff !important;
    background: #fff !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.2s ease !important;
    box-shadow: 0 1px 4px rgba(99, 102, 241, 0.07) !important;
    font-size: 0.85rem !important;
    font-weight: 500 !important;
}

.ant-pagination-item:hover {
    border-color: #6366f1 !important;
    background: #eef2ff !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15) !important;
}

.ant-pagination-item a {
    color: #4338ca !important;
    line-height: 34px !important;
    padding: 0 !important;
}

.ant-pagination-item:hover a {
    color: #4f46e5 !important;
}

/* Halaman aktif */
.ant-pagination-item-active {
    background: linear-gradient(135deg, #4f46e5, #6366f1) !important;
    border-color: transparent !important;
    box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4) !important;
    transform: translateY(-1px) !important;
}

.ant-pagination-item-active a {
    color: #fff !important;
    font-weight: 700 !important;
}

/* Tombol Prev & Next */
.ant-pagination-prev,
.ant-pagination-next {
    min-width: 36px !important;
    height: 36px !important;
    border-radius: 10px !important;
    border: 1.5px solid #e0e7ff !important;
    background: #fff !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: all 0.2s ease !important;
    box-shadow: 0 1px 4px rgba(99, 102, 241, 0.07) !important;
}

.ant-pagination-prev:hover,
.ant-pagination-next:hover {
    border-color: #6366f1 !important;
    background: #eef2ff !important;
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15) !important;
}

.ant-pagination-prev .ant-pagination-item-link,
.ant-pagination-next .ant-pagination-item-link {
    border: none !important;
    background: transparent !important;
    color: #4338ca !important;
    font-size: 0.85rem !important;
}

/* Ellipsis (...) */
.ant-pagination-jump-prev,
.ant-pagination-jump-next {
    min-width: 36px !important;
    height: 36px !important;
    color: #6b7280 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
}

/* Dropdown per-page */
.ant-pagination-options {
    margin-left: 8px !important;
}

.ant-pagination-options .ant-select-selector {
    height: 36px !important;
    border-radius: 10px !important;
    border: 1.5px solid #e0e7ff !important;
    background: #fff !important;
    display: flex !important;
    align-items: center !important;
    padding: 0 12px !important;
    font-size: 0.85rem !important;
    color: #4338ca !important;
    font-weight: 500 !important;
    box-shadow: 0 1px 4px rgba(99, 102, 241, 0.07) !important;
    transition: all 0.2s !important;
}

.ant-pagination-options .ant-select-selector:hover {
    border-color: #6366f1 !important;
}

.ant-select-selector {
    padding: 0px 10px !important;
}

/* ===== FIXED COLUMN Z-INDEX ===== */
.ant-table-cell-fix-left,
.ant-table-cell-fix-right {
    z-index: 3 !important;
    background: #fff !important;
}

/* Striped row - fixed cell ikut warna */
.ant-table-tbody>tr:nth-child(even)>td.ant-table-cell-fix-left,
.ant-table-tbody>tr:nth-child(even)>td.ant-table-cell-fix-right {
    background: #fafbff !important;
}

.ant-table-tbody>tr:hover>td.ant-table-cell-fix-left,
.ant-table-tbody>tr:hover>td.ant-table-cell-fix-right {
    background: #f0f4ff !important;
}

/* Shadow separator fixed left - sangat tipis */
.ant-table-cell-fix-left-last::after {
    box-shadow: inset -4px 0 6px -4px rgba(99, 102, 241, 0.08) !important;
}

/* Shadow separator fixed right - sangat tipis */
.ant-table-cell-fix-right-first::after {
    box-shadow: inset 4px 0 6px -4px rgba(99, 102, 241, 0.08) !important;
}

/* Ensure table container overflow handled by antd not bootstrap */
.ant-table-wrapper {
    overflow: hidden;
}

.ant-table-container {
    overflow-x: auto !important;
}

/* Phone masking eye button */
.btn-eye {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 26px;
    height: 26px;
    border: 1.5px solid #e0e7ff;
    border-radius: 8px;
    background: #f5f7ff;
    color: #6366f1;
    cursor: pointer;
    flex-shrink: 0;
    transition: all 0.15s ease;
    padding: 0;
}

.btn-eye:hover {
    background: #eef2ff;
    border-color: #6366f1;
    color: #4338ca;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(99, 102, 241, 0.2);
}

/* Custom placeholder styling for forms to make them look faded */
.modal-content .form-control::placeholder {
    color: #9ca3af !important;
    opacity: 0.8 !important;
    font-weight: 400;
}

.modal-content .form-select {
    color: #334155;
}

.modal-content .form-select:has(option[value=""]:checked),
.modal-content .form-select:invalid {
    color: #9ca3af !important;
}

.modal-content .form-select option {
    color: #334155 !important;
}

.modal-content .form-select option[value=""] {
    color: #9ca3af !important;
}

.faq-item:hover {
    border-color: #cbd5e1 !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
}
</style>
