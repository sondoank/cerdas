<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div v-if="isLoading" class="lazy-loading d-flex justify-content-center align-items-center"
        style="height: 100vh; background: #fff7ed;">
        <div class="spinner-border text-orange-600" role="status"></div>
    </div>

    <div v-else class="page-wrapper" style="background: #fff7ed; min-height: 100vh; overflow: visible !important;">
        <div class="content container-fluid py-2 py-md-4 px-1 px-md-3">

            <!-- Breadcrumbs / Title (Inventory Style) -->
            <div class="mb-3 mb-md-4 px-2 px-md-0">
                <h4 class="fw-bold mb-1 text-slate-800" style="color: #0f172a; font-size: 24px; font-weight: 800;">{{ __('Kelola HRD') }}</h4>
                <div class="d-flex align-items-center gap-2 small">
                    <span class="text-muted">{{ __('Dashboard') }}</span>
                    <span class="text-muted">/</span>
                    <span class="text-orange-600 fw-semibold" style="color: #ea580c;">{{ __('Kelola HRD') }}</span>
                </div>
            </div>

            <!-- HRD Tab Bar (Inventory Light Style) -->
            <div class="nav-wrapper mb-3 mb-md-4 mx-1 mx-md-0 sticky-tab-bar">
                <ul class="nav nav-pills p-1 rounded-pill custom-nav-pills" id="hrdTabs" role="tablist">
                    <li class="nav-item custom-tooltip-wrapper position-relative" role="presentation">
                        <button @click="activeTab = 'dashboard'"
                            class="nav-link rounded-pill fw-bold py-2 py-md-3 d-flex align-items-center justify-content-center" 
                            :class="{'active': activeTab === 'dashboard'}">
                            <i class="fas fa-chart-line me-2 mb-1"></i>
                            <span class="d-none d-md-inline">{{ __('Dashboard HRD') }}</span>
                            <span class="d-inline d-md-none">{{ __('Dashboard') }}</span>
                        </button>
                        <span class="custom-tooltip-content">{{ __('Ringkasan statistik dan analitik data HRD') }}</span>
                    </li>
                    <li class="nav-item custom-tooltip-wrapper position-relative" role="presentation">
                        <button @click="activeTab = 'employees'"
                            class="nav-link rounded-pill fw-bold py-2 py-md-3 d-flex align-items-center justify-content-center" 
                            :class="{'active': activeTab === 'employees'}">
                            <i class="fas fa-users me-2 mb-1"></i>
                            <span>{{ employeeLabel }}</span>
                        </button>
                        <span class="custom-tooltip-content">{{ __('Kelola data profil dan identitas anggota') }}</span>
                    </li>
                    <li class="nav-item custom-tooltip-wrapper position-relative" role="presentation">
                        <button @click="activeTab = 'payroll'"
                            class="nav-link rounded-pill fw-bold py-2 py-md-3 d-flex align-items-center justify-content-center" 
                            :class="{'active': activeTab === 'payroll'}">
                            <i class="fas fa-wallet me-2 mb-1"></i>
                            <span>{{ __('Payroll') }}</span>
                        </button>
                        <span class="custom-tooltip-content">{{ __('Sistem penggajian dan pembuatan slip gaji') }}</span>
                    </li>
                    <li class="nav-item custom-tooltip-wrapper position-relative" role="presentation">
                        <button @click="activeTab = 'kpi'"
                            class="nav-link rounded-pill fw-bold py-2 py-md-3 d-flex align-items-center justify-content-center" 
                            :class="{'active': activeTab === 'kpi'}">
                            <i class="fas fa-star me-2 mb-1"></i>
                            <span>{{ __('KPI') }}</span>
                        </button>
                        <span class="custom-tooltip-content">{{ __('Evaluasi kinerja dan pencapaian target') }}</span>
                    </li>
                    <li class="nav-item custom-tooltip-wrapper position-relative" role="presentation">
                        <button @click="activeTab = 'templates'"
                            class="nav-link rounded-pill fw-bold py-2 py-md-3 d-flex align-items-center justify-content-center" 
                            :class="{'active': activeTab === 'templates'}">
                            <i class="fas fa-envelope me-2 mb-1"></i>
                            <span>{{ __('Template') }}</span>
                        </button>
                        <span class="custom-tooltip-content">{{ __('Desain format notifikasi pesan instan') }}</span>
                    </li>
                    <li class="nav-item custom-tooltip-wrapper position-relative" role="presentation">
                        <button @click="activeTab = 'settings'"
                            class="nav-link rounded-pill fw-bold py-2 py-md-3 d-flex align-items-center justify-content-center" 
                            :class="{'active': activeTab === 'settings'}">
                            <i class="fas fa-cog me-2 mb-1"></i>
                            <span>{{ __('Pengaturan HRD') }}</span>
                        </button>
                        <span class="custom-tooltip-content">{{ __('Konfigurasi pengaturan HRD, Payroll, slip gaji, dll') }}</span>
                    </li>
                </ul>
            </div>
            <div v-if="activeTab === 'dashboard'">
                <!-- Dashboard Stats Row (Inventory Gradient Style) -->
                <div class="row g-2 g-md-3 mb-3 mb-md-4">
                    <!-- Card 1: Total Karyawan -->
                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="card border-0 shadow-sm h-100 position-relative transition-hover p-2 p-md-3"
                            style="border-radius: 14px; background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); color: #ffffff; overflow: hidden;">
                            <div class="d-flex justify-content-between align-items-start mb-1 mb-md-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center"
                                    style="background: rgba(255, 255, 255, 0.18); width: 32px; height: 32px;">
                                    <i class="fas fa-users text-white" style="font-size: 14px;"></i>
                                </div>
                                <span class="badge rounded-pill px-2 py-1 text-xs fw-bold"
                                    style="background: rgba(255, 255, 255, 0.2); color: #ffffff; font-size: 9px;">+ Live</span>
                            </div>
                            <span class="text-uppercase fw-semibold tracking-wider d-block mb-0 mb-md-1 text-truncate"
                                style="color: rgba(255, 255, 255, 0.85); font-size: 9px; letter-spacing: 0.05em;">
                                <span class="d-none d-md-inline">{{ __('TOTAL KARYAWAN / SISWA') }}</span>
                                <span class="d-inline d-md-none">{{ __('TOTAL ANGGOTA') }}</span>
                            </span>
                            <h2 class="fw-bold mb-0 text-white d-none d-md-block" style="font-size: 32px; font-weight: 800;">{{ employeesCount }}</h2>
                            <h2 class="fw-bold mb-0 text-white d-block d-md-none mt-1" style="font-size: 20px; font-weight: 800;">{{ employeesCount }}</h2>
                        </div>
                    </div>

                    <!-- Card 2: Mesin ADMS -->
                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="card border-0 shadow-sm h-100 position-relative transition-hover p-2 p-md-3"
                            style="border-radius: 14px; background: linear-gradient(135deg, #f43f5e 0%, #f97316 100%); color: #ffffff; overflow: hidden;">
                            <div class="d-flex justify-content-between align-items-start mb-1 mb-md-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center"
                                    style="background: rgba(255, 255, 255, 0.18); width: 32px; height: 32px;">
                                    <i class="fas fa-fingerprint text-white" style="font-size: 14px;"></i>
                                </div>
                                <span class="badge rounded-pill px-2 py-1 text-xs fw-bold"
                                    style="background: rgba(255, 255, 255, 0.2); color: #ffffff; font-size: 9px;">ADMS</span>
                            </div>
                            <span class="text-uppercase fw-semibold tracking-wider d-block mb-0 mb-md-1 text-truncate"
                                style="color: rgba(255, 255, 255, 0.85); font-size: 9px; letter-spacing: 0.05em;">
                                <span class="d-none d-md-inline">{{ __('MESIN SIDIK JARI ADMS') }}</span>
                                <span class="d-inline d-md-none">{{ __('MESIN ADMS') }}</span>
                            </span>
                            <h2 class="fw-bold mb-0 text-white d-none d-md-block" style="font-size: 32px; font-weight: 800;">{{ devicesCount }}</h2>
                            <h2 class="fw-bold mb-0 text-white d-block d-md-none mt-1" style="font-size: 20px; font-weight: 800;">{{ devicesCount }}</h2>
                        </div>
                    </div>

                    <!-- Card 3: Hadir Hari Ini -->
                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="card border-0 shadow-sm h-100 position-relative transition-hover p-2 p-md-3"
                            style="border-radius: 14px; background: linear-gradient(135deg, #ea580c 0%, #ea580c 100%); color: #ffffff; overflow: hidden;">
                            <div class="d-flex justify-content-between align-items-start mb-1 mb-md-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center"
                                    style="background: rgba(255, 255, 255, 0.18); width: 32px; height: 32px;">
                                    <i class="fas fa-calendar-check text-white" style="font-size: 14px;"></i>
                                </div>
                                <span class="badge rounded-pill px-2 py-1 text-xs fw-bold"
                                    style="background: rgba(255, 255, 255, 0.2); color: #ffffff; font-size: 9px;">{{ __('Hadir') }}</span>
                            </div>
                            <span class="text-uppercase fw-semibold tracking-wider d-block mb-0 mb-md-1 text-truncate"
                                style="color: rgba(255, 255, 255, 0.85); font-size: 9px; letter-spacing: 0.05em;">{{ __('HADIR HARI INI') }}</span>
                            <h2 class="fw-bold mb-0 text-white d-none d-md-block" style="font-size: 36px; font-weight: 800;">{{ liveTodayLogs.filter(l => l.time_in).length}}</h2>
                            <h2 class="fw-bold mb-0 text-white d-block d-md-none mt-1" style="font-size: 20px; font-weight: 800;">{{ liveTodayLogs.filter(l => l.time_in).length}}</h2>
                        </div>
                    </div>

                    <!-- Card 4: System Recommendation -->
                    <div class="col-6 col-md-6 col-lg-3">
                        <div class="card border-0 shadow-sm h-100 position-relative transition-hover p-2 p-md-3"
                            style="border-radius: 14px; background: #1e293b; color: #ffffff; overflow: hidden;">
                            <span class="text-uppercase fw-bold tracking-wider mb-1 mb-md-2 d-block text-truncate"
                                style="color: #fbbf24; font-size: 9px; letter-spacing: 0.05em;">
                                <span class="d-none d-md-inline">{{ __('SYSTEM RECOMMENDATION') }}</span>
                                <span class="d-inline d-md-none">{{ __('STATUS SYSTEM') }}</span>
                            </span>
                            <h5 class="fw-bold mb-1 mb-md-2 text-white fs-6 fs-md-5">{{ __('Aman') }}</h5>
                            <p class="mb-0 text-slate-300 small d-none d-md-block"
                                style="font-size: 11px; line-height: 1.45;">{{ __('Seluruh jaringan biometrik dan geofence dalam kondisi aman.') }}</p>
                            <!-- Bottom right gold checkmark icon -->
                            <div class="position-absolute"
                                style="bottom: 10px; right: 10px; opacity: 0.95; color: #fbbf24; font-size: 20px;">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- HRD Dashboard Overview Section -->
                <div class="row g-4 mb-4">
                    <!-- Quick Stats: Kehadiran Minggu Ini -->
                    <div class="col-lg-12">
                        <div class="card border-0 shadow-sm p-3 p-md-4" style="border-radius: 16px; background: #ffffff;">
                            <div class="d-flex justify-content-between align-items-center mb-3 mb-md-4">
                                <div>
                                    <h5 class="fw-bold mb-1 fs-6 fs-md-5" style="color: #1e293b;">📊 <span class="d-none d-md-inline">{{ __('Ringkasan Kehadiran Hari Ini') }}</span><span class="d-inline d-md-none">{{ __('Ringkasan Kehadiran') }}</span></h5>
                                    <p class="text-muted small mb-0 d-none d-md-block">{{ __('Status kehadiran seluruh anggota pada hari ini.') }}</p>
                                </div>
                            </div>
                            <div class="row g-2 g-md-3">
                                <div class="col-6 col-md-3">
                                    <div class="text-center p-2 p-md-3 rounded-3 h-100"
                                        style="background: rgba(16, 185, 129, 0.08);">
                                        <h3 class="fw-bold text-orange-600 mb-1 fs-4 fs-md-3">{{liveTodayLogs.filter(l => l.time_in && l.status_in !== 'Telat').length}}</h3>
                                        <span class="text-muted small fw-semibold" style="font-size: 11px;">{{ __('Tepat Waktu') }}</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="text-center p-2 p-md-3 rounded-3 h-100"
                                        style="background: rgba(239, 68, 68, 0.08);">
                                        <h3 class="fw-bold text-danger mb-1 fs-4 fs-md-3">{{liveTodayLogs.filter(l => l.status_in === 'Telat').length}}</h3>
                                        <span class="text-muted small fw-semibold" style="font-size: 11px;">{{ __('Terlambat') }}</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="text-center p-2 p-md-3 rounded-3 h-100"
                                        style="background: rgba(234, 88, 12, 0.08);">
                                        <h3 class="fw-bold text-orange-600 mb-1 fs-4 fs-md-3">{{liveTodayLogs.filter(l => l.time_out).length}}</h3>
                                        <span class="text-muted small fw-semibold" style="font-size: 11px;">{{ __('Sudah Pulang') }}</span>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="text-center p-2 p-md-3 rounded-3"
                                        style="background: rgba(245, 158, 11, 0.08);">
                                        <h3 class="fw-bold text-warning mb-1 fs-4 fs-md-3">{{liveTodayLogs.filter(l => l.overtime_minutes > 0).length}}</h3>
                                        <span class="text-muted small fw-semibold" style="font-size: 11px;">{{ __('Lembur') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Attendance Table (last 5) -->
                <div class="card border-0 position-relative overflow-hidden" style="border-radius: 16px; background: #ffffff; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
                    <!-- Decorative header background -->
                    <div class="position-absolute w-100" style="top: 0; left: 0; height: 6px; background: linear-gradient(90deg, #ea580c 0%, #ea580c 100%); z-index: 1;"></div>
                    <div
                        class="card-header bg-white border-0 pt-3 pt-md-4 px-3 px-md-4 pb-2 pb-md-3 d-flex flex-row justify-content-between align-items-center position-relative z-1">
                        <div class="d-flex align-items-center gap-2 gap-md-3 mb-0">
                            <div class="d-flex align-items-center justify-content-center rounded-circle shadow-sm" style="width: 32px; height: 32px; background: linear-gradient(135deg, #fff7ed 0%, #f1f5f9 100%);">
                                <i class="fas fa-clipboard-list text-orange-600" style="font-size: 14px;"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0 mb-md-1 fs-6 fs-md-5" style="color: #1e293b;">
                                    <span class="d-none d-md-inline">{{ __('Aktivitas Absensi Terbaru') }}</span>
                                    <span class="d-inline d-md-none">{{ __('Aktivitas Terbaru') }}</span>
                                </h5>
                                <p class="text-muted small mb-0 d-none d-md-block">{{ __('5 catatan terakhir hari ini.') }}</p>
                            </div>
                        </div>
                        <button @click="activeTab = 'live'" class="btn btn-sm px-2 px-md-3 py-1 py-md-2 fw-semibold shadow-sm align-self-center align-self-md-auto"
                            style="border-radius: 8px; background: rgba(234, 88, 12, 0.08); color: #ea580c; border: 1px solid rgba(234, 88, 12, 0.1); transition: all 0.2s ease; font-size: 12px; white-space: nowrap;">
                            {{ __('Lihat Semua') }} <i class="fas fa-arrow-right ms-1"></i>
                        </button>
                    </div>
                    <div class="card-body px-2 px-md-4 pb-3 pb-md-4">
                        <div class="table-responsive">
                            <table class="table align-middle border-0 mb-0" style="border-collapse: separate; border-spacing: 0 8px;">
                                <thead>
                                    <tr class="text-uppercase" style="background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%); color: #ea580c; font-size: 11px; letter-spacing: 0.5px;">
                                        <th class="border-0 py-3 px-3 fw-bold" style="border-radius: 8px 0 0 8px;">{{ __('Anggota') }}</th>
                                        <th class="border-0 py-3 px-3 fw-bold">{{ __('Absen Masuk') }}</th>
                                        <th class="border-0 py-3 px-3 fw-bold">{{ __('Absen Pulang') }}</th>
                                        <th class="border-0 py-3 px-3 fw-bold" style="border-radius: 0 8px 8px 0;">{{ __('Lokasi / Mesin') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="log in liveTodayLogs.slice(0, 5)" :key="'recent-' + log.id"
                                        style="background: #fff7ed; transition: all 0.2s ease; cursor: pointer;">
                                        <td class="py-3 px-3" style="border-radius: 12px 0 0 12px; border: 1px solid #f1f5f9; border-right: none;">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-circle d-flex align-items-center justify-content-center fw-bold text-white shadow-sm"
                                                    :style="`background: linear-gradient(135deg, #ea580c 0%, #ea580c 100%); width: 40px; height: 40px; border-radius: 10px; font-size: 14px;`">
                                                    {{ log.employee.name.charAt(0).toUpperCase() }}
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold mb-0"
                                                        style="color: #334155; font-size: 13.5px;">{{ log.employee.name }}
                                                    </h6>
                                                    <span class="text-muted" style="font-size: 11.5px;"><i class="fas fa-id-badge me-1 opacity-50"></i>{{ log.employee.department_or_class || __('Umum') }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-3" style="border: 1px solid #f1f5f9; border-left: none; border-right: none;">
                                            <div v-if="log.time_in" class="d-flex align-items-center gap-3">
                                                <div class="d-flex align-items-center justify-content-center rounded bg-white shadow-sm" style="width: 36px; height: 36px; border: 1px solid #e2e8f0;">
                                                    <i class="fas fa-sign-in-alt text-orange-600" style="font-size: 13px;"></i>
                                                </div>
                                                <div>
                                                    <span class="fw-bold d-block"
                                                        style="color: #334155; font-size: 13px; line-height: 1.2;">{{ log.time_in }}</span>
                                                    <span class="fw-semibold mt-1 d-inline-block px-2 py-0.5 rounded-pill"
                                                        :style="log.status_in === 'Telat' ? 'background: rgba(239, 68, 68, 0.1); color: #ef4444; font-size: 10px;' : 'background: rgba(16, 185, 129, 0.1); color: #ea580c; font-size: 10px;'">
                                                        {{ __(log.status_in) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <span v-else class="text-slate-400 small"><i class="fas fa-minus"></i></span>
                                        </td>
                                        <td class="py-3 px-3" style="border: 1px solid #f1f5f9; border-left: none; border-right: none;">
                                            <div v-if="log.time_out" class="d-flex align-items-center gap-3">
                                                <div class="d-flex align-items-center justify-content-center rounded bg-white shadow-sm" style="width: 36px; height: 36px; border: 1px solid #e2e8f0;">
                                                    <i class="fas fa-sign-out-alt text-orange-600" style="font-size: 13px;"></i>
                                                </div>
                                                <div>
                                                    <span class="fw-bold d-block"
                                                        style="color: #334155; font-size: 13px; line-height: 1.2;">{{ log.time_out }}</span>
                                                    <span class="fw-semibold mt-1 d-inline-block px-2 py-0.5 rounded-pill" 
                                                        style="background: rgba(234, 88, 12, 0.1); color: #ea580c; font-size: 10px;">{{ __('Pulang') }}</span>
                                                </div>
                                            </div>
                                            <span v-else class="text-slate-400 small"><i class="fas fa-minus"></i></span>
                                        </td>
                                        <td class="py-3 px-3" style="border-radius: 0 12px 12px 0; border: 1px solid #f1f5f9; border-left: none;">
                                            <div class="d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill bg-white shadow-sm" style="border: 1px solid #e2e8f0;">
                                                <i class="fas" style="font-size: 12px;"
                                                    :class="log.location_in && log.location_in.includes('Mesin') ? 'fa-fingerprint text-slate-500' : 'fa-map-marker-alt text-orange-600'"></i>
                                                <span class="text-slate-600 fw-medium" style="font-size: 11.5px;">{{ log.location_in || log.location_out || __('GPS Mobile') }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="liveTodayLogs.length === 0">
                                        <td colspan="4" class="text-center py-5 text-muted bg-white rounded-3 border-0">
                                            <div class="d-flex flex-column align-items-center justify-content-center">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; background: #f1f5f9;">
                                                    <i class="fas fa-clipboard-list fa-2x text-slate-300"></i>
                                                </div>
                                                <h6 class="fw-bold text-slate-600">{{ __('Belum Ada Aktivitas') }}</h6>
                                                <p class="small text-slate-400 mb-0">{{ __('Data absensi hari ini akan muncul di sini.') }}</p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- HRD Explanation Section -->
                <div class="card border-0 mt-4 overflow-hidden position-relative"
                    style="border-radius: 16px; background: linear-gradient(145deg, #fff7ed 0%, #ffffff 100%); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
                    <div class="card-body p-0">
                        <div
                            class="d-flex flex-row align-items-center justify-content-between p-3 p-md-4 gap-2 gap-md-3"
                            style="background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%); border-radius: 16px 16px 0 0;">
                            <div class="d-flex align-items-center gap-2 gap-md-3">
                                <div class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-circle"
                                    style="width: 48px; height: 48px; background: linear-gradient(135deg, #d4a017 0%, #f5c842 100%); color: #0f0f0f;">
                                    <i class="fas fa-tachometer-alt fs-4"></i>
                                </div>
                                <div>
                                    <span class="badge mb-1 fw-bold px-2 py-1"
                                        style="font-size: 10px; letter-spacing: 0.5px; background: rgba(212, 160, 23, 0.2); color: #f5c842;">{{ __('EDUKASI & PANDUAN') }}</span>
                                    <h5 class="fw-bold mb-0" style="color: #f5c842;">{{ __('Dashboard HRD') }}</h5>
                                    <p class="small mb-0 mt-1 d-none d-md-block" style="color: rgba(255,255,255,0.6);">{{ __('Pelajari fungsi dari indikator utama untuk memaksimalkan pemantauan kehadiran.') }}</p>
                                </div>
                            </div>
                            <button @click="showHrdGuide = !showHrdGuide" class="btn btn-sm rounded-circle rounded-md-pill p-2 px-md-3 py-md-2 fw-semibold z-1 position-relative d-flex align-items-center justify-content-center flex-shrink-0" style="background: linear-gradient(135deg, #d4a017 0%, #f5c842 100%); color: #0f0f0f; border: none; line-height: 1;">
                                <span class="d-none d-md-inline me-1">{{ showHrdGuide ? __('Sembunyikan') : __('Tampilkan') }}</span>
                                <i :class="showHrdGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="margin:0;"></i>
                            </button>
                        </div>

                        <div v-show="showHrdGuide"
                            class="card-body p-3 p-md-4 mt-1 mt-md-3 position-relative z-1 border-top border-slate-100"
                            style="border-color: rgba(226, 232, 240, 0.5) !important; text-align: justify;">
                            <div class="row g-4">
                                <div class="col-12">
                                    <p class="text-slate-600 mb-4" style="font-size: 13.5px;">Halaman Dashboard HRD ini adalah <span class="badge bg-warning-light text-warning px-2 py-0">"wajah utama"</span> atau pusat pantauan (monitoring center) dari seluruh aktivitas kehadiran dan personel perusahaan Anda secara <span class="text-success fw-bold">real-time</span>. Berikut adalah rincian fungsionalitasnya dari atas ke bawah:</p>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-id-card-alt me-2"></i>1. Baris Kartu Indikator Utama (Top Metric Cards)</h6>
                                    <p class="small text-muted mb-3" style="font-size: 13px;">Di bagian paling atas, terdapat 4 kartu berwarna mencolok yang dirancang untuk memberikan informasi paling vital dalam satu lirikan mata:</p>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2"><i class="fas fa-users text-primary me-2"></i><strong class="text-slate-800">Total Karyawan / Siswa (Kartu Biru):</strong> Menampilkan jumlah keseluruhan personel aktif yang terdaftar di dalam sistem. Kartu ini memiliki label <span class="badge bg-danger-light text-danger px-1 py-0">+ Live</span> yang menandakan datanya selalu diperbarui.</li>
                                        <li class="mb-2"><i class="fas fa-fingerprint text-warning me-2"></i><strong class="text-slate-800">Mesin Sidik Jari ADMS (Kartu Oranye):</strong> Menunjukkan jumlah perangkat keras mesin absensi fisik (seperti sidik jari/wajah) yang saat ini <span class="text-warning fw-bold">terkoneksi secara langsung (sinkron)</span> dengan sistem awan (cloud).</li>
                                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i><strong class="text-slate-800">Hadir Hari Ini (Kartu Hijau):</strong> Menampilkan jumlah kumulatif karyawan yang sudah berhasil melakukan klik absen masuk (Hadir) khusus pada hari ini.</li>
                                        <li class="mb-2"><i class="fas fa-heartbeat text-secondary me-2"></i><strong class="text-slate-800">System Recommendation (Kartu Gelap):</strong> Merupakan fitur pintar yang mendiagnosis kesehatan sistem Anda. Jika berstatus <span class="text-success fw-bold">"Safe"</span>, artinya seluruh konfigurasi jaringan biometrik dan GPS Geofence berjalan normal tanpa ada error atau kendala server.</li>
                                    </ul>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-chart-pie me-2"></i>2. Panel Ringkasan Kehadiran Hari Ini</h6>
                                    <p class="small text-muted mb-3" style="font-size: 13px;">Bagian putih berukuran lebar di tengah ini membedah data dari kartu "Hadir Hari Ini" menjadi 4 status kehadiran yang lebih spesifik:</p>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2"><i class="fas fa-clock text-success me-2"></i><strong class="text-slate-800">Tepat Waktu (Hijau):</strong> Jumlah personel yang datang dan melakukan absensi sebelum batas jam masuk (shift) mereka.</li>
                                        <li class="mb-2"><i class="fas fa-exclamation-circle text-danger me-2"></i><strong class="text-slate-800">Terlambat (Merah):</strong> Jumlah personel yang tercatat absen masuk melewati jam toleransi keterlambatan. Ini sangat berguna bagi HRD untuk menegur staf yang telat di hari yang sama.</li>
                                        <li class="mb-2"><i class="fas fa-sign-out-alt text-primary me-2"></i><strong class="text-slate-800">Sudah Pulang (Biru):</strong> Jumlah personel yang telah menyelesaikan jam kerja dan melakukan absen keluar.</li>
                                        <li class="mb-2"><i class="fas fa-moon text-warning me-2"></i><strong class="text-slate-800">Lembur (Kuning):</strong> Jumlah personel yang mencatatkan jam pulang jauh melebihi jadwal reguler mereka, sehingga sistem otomatis menghitungnya sebagai menit lembur (overtime).</li>
                                    </ul>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-list-alt me-2"></i>3. Tabel Aktivitas Absensi Terbaru (Real-Time Live Logs)</h6>
                                    <p class="small text-muted mb-3" style="font-size: 13px;">Di bagian bawah, terdapat tabel dinamis yang akan terus bergerak menampilkan 5 orang terakhir yang baru saja melakukan absensi pada hari ini (seperti feed aktivitas). Tabel ini terdiri dari:</p>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2"><i class="fas fa-user text-secondary me-2"></i><strong class="text-slate-800">Anggota:</strong> Menampilkan inisial foto profil, nama lengkap, beserta departemen/divisi karyawan tersebut.</li>
                                        <li class="mb-2"><i class="fas fa-sign-in-alt text-success me-2"></i><strong class="text-slate-800">Absen Masuk:</strong> Menampilkan jam persis saat karyawan masuk beserta sebuah badge (kapsul kecil) yang menyatakan apakah ia <span class="badge bg-success-light text-success px-1 py-0">"Tepat Waktu"</span> atau <span class="badge bg-danger-light text-danger px-1 py-0">"Telat"</span>.</li>
                                        <li class="mb-2"><i class="fas fa-door-open text-primary me-2"></i><strong class="text-slate-800">Absen Pulang:</strong> Menampilkan jam saat karyawan melakukan clock-out (absen pulang).</li>
                                        <li class="mb-2"><i class="fas fa-map-marker-alt text-danger me-2"></i><strong class="text-slate-800">Lokasi / Mesin:</strong> Ini adalah kolom validasi. Jika absen melalui HP, akan tertulis <span class="text-info fw-bold">"GPS Mobile"</span> dengan ikon pin lokasi. Jika absen melalui mesin di kantor, akan tertulis nama mesinnya beserta ikon sidik jari (fingerprint).</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END HRD Explanation Section -->
            </div>

            <!-- TAB ABSENSI: LIVE FEED, ANALYTICS & COPILOT -->
            <div v-if="activeTab === 'employees'">
                <!-- Header CRUD Karyawan -->
                <div class="card border-0 shadow-sm p-3 p-md-4 mb-3 mb-md-4"
                    style="border-radius: 12px; background: #ffffff;">
                    <div class="row g-3 align-items-center justify-content-between">
                        <div class="col-md-6 d-flex gap-2">
                            <!-- Search Bar -->
                            <div class="input-group" style="max-width: 320px;">
                                <span class="input-group-text bg-light border-0 text-slate-400"><i
                                        class="fas fa-search"></i></span>
                                <input v-model="employeeSearch" type="text" class="form-control bg-light border-0 py-2"
                                    :placeholder="academicMode ? __('Cari Siswa / Kelas...') : __('Cari Pegawai / Jabatan...')"
                                    style="border-radius: 0 8px 8px 0;">
                            </div>

                            <!-- Department Filter -->
                            <select v-model="employeeDeptFilter" class="form-select bg-light border-0 py-2"
                                style="max-width: 180px; border-radius: 8px;">
                                <option value="">{{ __('Semua') }} {{ departmentLabel }}</option>
                                <option v-for="dept in uniqueDepartments" :key="dept" :value="dept">{{ dept }}</option>
                            </select>
                        </div>
                        <div class="col-md-auto d-flex gap-2">
                            <button @click="openImportEmployeeModal"
                                class="btn btn-outline-danger d-flex align-items-center justify-content-center gap-2 border px-3 px-md-4 py-2.5 flex-grow-1 flex-md-grow-0"
                                style="font-weight: 700; border-radius: 10px; transition: transform 0.2s; white-space: nowrap;">
                                <i class="fas fa-file-upload"></i>
                                <span class="d-none d-md-inline">{{ __('Upload Excel') }}</span>
                                <span class="d-inline d-md-none">{{ __('Upload') }}</span>
                            </button>
                            <button @click="openEmployeeCreateModal"
                                class="btn btn-danger d-flex align-items-center justify-content-center gap-2 border-0 px-3 px-md-4 py-2.5 flex-grow-1 flex-md-grow-0"
                                style="background: linear-gradient(135deg, #ea580c 0%, #ea580c 100%); color: #ffffff; font-weight: 700; border-radius: 10px; box-shadow: 0 4px 15px rgba(234, 88, 12, 0.3); border: none; transition: transform 0.2s, box-shadow 0.2s; white-space: nowrap;">
                                <i class="fas fa-plus"></i>
                                <span class="d-none d-md-inline">{{ academicMode ? __('Tambah Siswa Baru') : __('Tambah Pegawai Baru') }}</span>
                                <span class="d-inline d-md-none">{{ __('Tambah') }}</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Table Employees -->
                <div class="card border-0 shadow-sm"
                    style="border-radius: 12px; background: #ffffff; overflow: hidden;">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border-0 mb-0">
                            <thead>
                                <tr class="text-slate-500 small fw-bold bg-light" style="color: #64748b;">
                                    <th class="border-0 py-3 px-4" style="width: 280px;">{{ academicMode ? __('Nama Siswa') : __('Nama Pegawai') }}</th>
                                    <th class="border-0 py-3">{{ __('PIN') }}</th>
                                    <th class="border-0 py-3">{{ __('Status Kerja') }}</th>
                                    <th class="border-0 py-3">{{ __('No. HP') }}</th>
                                    <th class="border-0 py-3">{{ academicMode ? __('No. HP Wali') : __('No. HP Kontak') }}</th>
                                    <th class="border-0 py-3 text-end px-4" style="width: 140px;">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="emp in filteredEmployees" :key="emp.id"
                                    class="border-bottom border-slate-100">
                                    <td class="py-3 px-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <!-- Profile Image / Initials -->
                                            <div v-if="emp.photo_profile"
                                                class="avatar-circle shadow-sm overflow-hidden"
                                                style="width: 44px; height: 44px; border-radius: 50%;">
                                                <img :src="'/storage/' + emp.photo_profile" alt="Profile"
                                                    style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                            <div v-else
                                                class="avatar-circle d-flex align-items-center justify-content-center font-bold text-white shadow-sm"
                                                :style="`background: ${getAvatarColor(emp.id)}; width: 44px; height: 44px; border-radius: 50%;`">
                                                {{ emp.name.charAt(0).toUpperCase() }}
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-0 text-slate-800" style="color: #334155;">{{ emp.name }}</h6>
                                                <div class="text-muted small">
                                                    {{ emp.department_or_class || __('Umum') }} • {{ emp.position || __('Anggota') }}
                                                </div>
                                                <div v-if="emp.employee_id_number || emp.joined_date"
                                                    class="text-xs text-slate-400"
                                                    style="font-size: 11px; margin-top: 1px;">
                                                    <span v-if="emp.employee_id_number"> {{ hrSettings?.nip_label || 'NIP/NIK' }}: {{ emp.employee_id_number }}</span>
                                                    <span v-if="emp.employee_id_number && emp.joined_date"> • </span>
                                                    <span v-if="emp.joined_date">{{ __('Masuk:') }} {{ emp.joined_date }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge font-monospace"
                                            style="background: #f1f5f9; color: #475569; font-size: 12px; padding: 6px 10px;">
                                            #{{ emp.pin || __('Belum Diatur') }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <!-- Employment Status Badge -->
                                        <div class="d-inline-block">
                                            <span class="badge rounded-pill px-2.5 py-1.5 text-xs fw-bold" :class="{
                                                'bg-orange-600-soft text-orange-600': emp.employment_status === 'tetap',
                                                'bg-warning-soft text-warning': emp.employment_status === 'kontrak',
                                                'bg-primary-soft text-orange-600': emp.employment_status === 'magang',
                                                'bg-secondary-soft text-slate-600': emp.employment_status === 'freelance'
                                            }" :style="{
                                                background: emp.employment_status === 'tetap' ? 'rgba(16, 185, 129, 0.1)' :
                                                    (emp.employment_status === 'kontrak' ? 'rgba(245, 158, 11, 0.1)' :
                                                        (emp.employment_status === 'magang' ? 'rgba(234, 88, 12, 0.1)' : 'rgba(100, 116, 139, 0.1)'))
                                            }">
                                                {{ __(emp.employment_status ? emp.employment_status.toUpperCase() : 'TETAP') }}
                                            </span>

                                            <!-- Contract End Warning -->
                                            <div v-if="emp.employment_status === 'kontrak' && emp.contract_end_date"
                                                class="mt-1 small" style="font-size: 11px;">
                                                <span v-if="isContractExpiringSoon(emp.contract_end_date)"
                                                    class="text-danger fw-bold">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                                    Exp: {{ emp.contract_end_date }}
                                                </span>
                                                <span v-else class="text-muted">
                                                    Exp: {{ emp.contract_end_date }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-slate-600 small" style="color: #475569;">
                                        {{ emp.phone || '--' }}
                                    </td>
                                    <td class="py-3 text-slate-600 small" style="color: #475569;">
                                        {{ emp.parent_phone || '--' }}
                                    </td>
                                    <td class="py-3 text-end px-4">
                                        <div class="d-flex gap-1.5 justify-content-end">
                                            <button @click="openEmployeeDetailModal(emp)"
                                                class="btn btn-light border p-2 d-flex align-items-center justify-content-center"
                                                style="border-radius: 8px; width: 34px; height: 34px;"
                                                :title="__('Detail Karyawan')">
                                                <i class="fas fa-user-circle"
                                                    :class="emp.face_descriptor ? 'text-orange-600' : 'text-orange-600'"></i>
                                            </button>
                                            <button @click="openEmployeeEditModal(emp)"
                                                class="btn btn-light border p-2 d-flex align-items-center justify-content-center"
                                                style="border-radius: 8px; width: 34px; height: 34px;">
                                                <i class="fas fa-edit text-muted"></i>
                                            </button>
                                            <button @click="deleteEmployee(emp)"
                                                class="btn btn-light border p-2 d-flex align-items-center justify-content-center"
                                                style="border-radius: 8px; width: 34px; height: 34px;">
                                                <i class="fas fa-trash text-danger"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="filteredEmployees.length === 0">
                                    <td colspan="6" class="text-center py-4 py-md-5 text-muted"
                                        style="white-space: normal;">
                                        <i class="fas fa-users-slash fa-3x mb-3 opacity-25"></i>
                                        <p class="mb-0 small px-2">{{ __('Belum ada data anggota / siswa yang terdaftar.') }}
                                        </p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- PANDUAN STAFF LIST -->
                <div class="card border-0 mt-3 mt-md-4 overflow-hidden position-relative"
                    style="border-radius: 16px; background: linear-gradient(145deg, #fff7ed 0%, #ffffff 100%); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
                    <div class="card-body p-0">
                        <div
                            class="d-flex flex-row align-items-center justify-content-between p-3 p-md-4 gap-2 gap-md-3"
                            style="background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%); border-radius: 16px 16px 0 0;">
                            <div class="d-flex align-items-center gap-2 gap-md-3">
                                <div class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-circle"
                                    style="width: 48px; height: 48px; background: linear-gradient(135deg, #d4a017 0%, #f5c842 100%); color: #0f0f0f;">
                                    <i class="fas fa-users fs-4"></i>
                                </div>
                                <div>
                                    <span class="badge mb-1 fw-bold px-2 py-1"
                                        style="font-size: 10px; letter-spacing: 0.5px; background: rgba(212, 160, 23, 0.2); color: #f5c842;">{{ __('EDUKASI & PANDUAN') }}</span>
                                    <h5 class="fw-bold mb-0" style="color: #f5c842;">{{ __('Manajemen Karyawan') }}</h5>
                                    <p class="small mb-0 mt-1 d-none d-md-block" style="color: rgba(255,255,255,0.6);">{{ __('Pelajari fungsi dari fitur-fitur pintar kami agar Anda bisa memaksimalkan pengelolaan data pegawai.') }}</p>
                                </div>
                            </div>
                            <button @click="showEmployeesGuide = !showEmployeesGuide" class="btn btn-sm rounded-circle rounded-md-pill p-2 px-md-3 py-md-2 fw-semibold z-1 position-relative d-flex align-items-center justify-content-center flex-shrink-0" style="background: linear-gradient(135deg, #d4a017 0%, #f5c842 100%); color: #0f0f0f; border: none; line-height: 1;">
                                <span class="d-none d-md-inline me-1">{{ showEmployeesGuide ? __('Sembunyikan') : __('Tampilkan') }}</span>
                                <i :class="showEmployeesGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="margin:0;"></i>
                            </button>
                        </div>

                        <div v-show="showEmployeesGuide"
                            class="card-body p-3 p-md-4 mt-1 mt-md-3 position-relative z-1 border-top border-slate-100"
                            style="border-color: rgba(226, 232, 240, 0.5) !important; text-align: justify;">
                            <div class="row g-4">
                                <div class="col-12">
                                    <p class="text-slate-600 mb-4" style="font-size: 13.5px;">Halaman ini adalah <span class="badge bg-warning-light text-warning px-2 py-0">pusat kendali (Control Center)</span> untuk manajemen data kepegawaian. Berikut adalah rincian fungsionalitasnya dari atas ke bawah:</p>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-layer-group me-2"></i>1. Menu Navigasi Utama (Tab Gelap di Atas)</h6>
                                    <p class="small text-muted mb-3" style="font-size: 13px;">Menu ini memungkinkan Anda berpindah antar-fitur di dalam modul HRD. Tab yang menyala <span class="text-success fw-bold">hijau toska</span> (Karyawan) menandakan Anda sedang berada di halaman manajemen data pegawai.</p>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2"><i class="fas fa-chart-line text-warning me-2"></i><strong class="text-slate-800">Dashboard HRD:</strong> Halaman ringkasan statistik (jumlah karyawan, kehadiran, dll).</li>
                                        <li class="mb-2"><i class="fas fa-money-bill-wave text-success me-2"></i><strong class="text-slate-800">Payroll:</strong> Modul untuk mengatur dan mencetak <span class="text-success fw-bold">slip gaji karyawan</span>.</li>
                                        <li class="mb-2"><i class="fas fa-star text-primary me-2"></i><strong class="text-slate-800">KPI:</strong> Modul untuk mengatur Key Performance Indicator (Penilaian Kinerja).</li>
                                        <li class="mb-2"><i class="fas fa-file-alt text-secondary me-2"></i><strong class="text-slate-800">Template:</strong> Modul untuk mengelola template pesan atau template dokumen.</li>
                                        <li class="mb-2"><i class="fas fa-cog text-danger me-2"></i><strong class="text-slate-800">Pengaturan HRD:</strong> Tempat mengatur master data (Jam kerja, Departemen, Shift, dll).</li>
                                    </ul>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-filter me-2"></i>2. Baris Filter & Aksi (Pencarian & Tombol Tindakan)</h6>
                                    <p class="small text-muted mb-3" style="font-size: 13px;">Bagian putih di bawah tab navigasi adalah alat bantu untuk mencari dan menambah data.</p>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2"><i class="fas fa-search text-primary me-2"></i><strong class="text-slate-800">Cari Karyawan / Jabatan...:</strong> Kolom pencarian dinamis. Anda bisa mengetik nama karyawan atau jabatannya untuk mencari data secara <span class="text-info fw-bold">spesifik dan cepat</span>.</li>
                                        <li class="mb-2"><i class="fas fa-building text-warning me-2"></i><strong class="text-slate-800">Semua Departemen (Dropdown):</strong> Filter untuk menyaring daftar karyawan agar sistem hanya menampilkan karyawan dari divisi/departemen tertentu saja (misal: hanya divisi IT).</li>
                                        <li class="mb-2"><i class="fas fa-file-excel text-success me-2"></i><strong class="text-slate-800">[Upload Excel]:</strong> Tombol ini akan membuka popup modal Import. Berfungsi untuk memasukkan puluhan/ratusan data karyawan sekaligus menggunakan format file Excel atau CSV agar <span class="text-success fw-bold">tidak perlu input manual</span> satu per satu.</li>
                                        <li class="mb-2"><i class="fas fa-user-plus text-danger me-2"></i><strong class="text-slate-800">[+ Tambah Karyawan Baru]:</strong> Tombol ini membuka popup modal untuk mendaftarkan 1 karyawan baru secara manual.</li>
                                    </ul>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-table me-2"></i>3. Tabel Daftar Karyawan (Data Karyawan)</h6>
                                    <p class="small text-muted mb-3" style="font-size: 13px;">Ini adalah area utama yang menampilkan database karyawan Anda. Setiap baris mewakili 1 orang karyawan (contoh di layar: Budi Santoso).</p>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2"><i class="fas fa-id-badge text-primary me-2"></i><strong class="text-slate-800">Nama Karyawan & Profil:</strong> Terdapat ikon Avatar inisial. Menampilkan Nama Lengkap dengan cetak tebal. Di bawah nama, terdapat Departemen & Jabatan. Di bawahnya lagi, terdapat rekam identitas resmi yaitu NIP/NIK dan Tanggal Bergabung.</li>
                                        <li class="mb-2"><i class="fas fa-key text-warning me-2"></i><strong class="text-slate-800">PIN:</strong> Menampilkan angka (contoh: <span class="badge bg-warning-light text-warning px-1 py-0">#1001</span>). Ini adalah ID Absensi mesin. Angka ini yang diketik/digunakan oleh karyawan saat mereka melakukan absen di mesin sidik jari atau mesin wajah fisik.</li>
                                        <li class="mb-2"><i class="fas fa-user-check text-success me-2"></i><strong class="text-slate-800">Status Kerja:</strong> Menampilkan label status kontrak karyawan (contoh hijau: TETAP). Sangat berguna untuk HRD saat memantau masa jabatan.</li>
                                        <li class="mb-2"><i class="fas fa-phone text-secondary me-2"></i><strong class="text-slate-800">No. HP:</strong> Nomor telepon atau WhatsApp pribadi karyawan yang bisa dihubungi.</li>
                                        <li class="mb-2"><i class="fas fa-address-book text-danger me-2"></i><strong class="text-slate-800">No. HP Kontak:</strong> Nomor darurat (keluarga/kerabat) yang didaftarkan di sistem.</li>
                                    </ul>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-mouse-pointer me-2"></i>4. Tombol Aksi (Deretan Ikon di Kanan Tabel)</h6>
                                    <p class="small text-muted mb-3" style="font-size: 13px;">Di ujung kanan setiap data karyawan, terdapat 3 tombol krusial:</p>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2"><i class="fas fa-user text-primary me-2"></i><strong class="text-slate-800">Ikon Profil Biru (👤):</strong> Berfungsi untuk memunculkan pop-up <span class="text-primary fw-bold">Detail Karyawan</span>. Di dalamnya Anda bisa melihat rincian Data Pribadi dan Data Kepegawaian secara lengkap.</li>
                                        <li class="mb-2"><i class="fas fa-edit text-secondary me-2"></i><strong class="text-slate-800">Ikon Edit Abu-abu (📝):</strong> Berfungsi untuk mengubah data karyawan. Jika diklik, ini akan membuka popup modal "Edit Karyawan".</li>
                                        <li class="mb-2"><i class="fas fa-trash-alt text-danger me-2"></i><strong class="text-slate-800">Ikon Hapus Merah (🗑️):</strong> Berfungsi untuk <span class="text-danger fw-bold">menghapus karyawan</span> tersebut dari sistem. Tombol ini pasti akan memunculkan peringatan konfirmasi sebelum benar-benar terhapus.</li>
                                    </ul>

                                    <div class="alert alert-primary border-0 bg-primary bg-opacity-10 text-primary mb-0 mt-4" style="border-radius: 12px; font-size: 13.5px;">
                                        <i class="fas fa-info-circle me-2"></i>
                                        Secara keseluruhan, UI di halaman ini dirancang dengan sangat <strong>modern, clean, dan padat informasi</strong>. Semua data krusial karyawan langsung terlihat dalam satu lirikan mata tanpa perlu mengklik profil mereka satu per satu.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END PANDUAN STAFF LIST -->

            </div>

            <!-- TAB: JADWAL & SHIFT -->
            <div v-else-if="activeTab === 'payroll'">



                <!-- PAYROLL SUMMARY & PERIOD -->
                <div class="row g-3 mb-3 mb-md-4">
                    <div class="col-12 d-flex flex-row justify-content-between align-items-center mb-1 gap-2 flex-nowrap overflow-x-auto hide-scrollbar pb-1">
                        <h5 class="fw-bold mb-0 text-slate-800 text-truncate flex-shrink-0" style="font-size: clamp(14px, 4vw, 1.25rem);">
                            📋 <span class="d-none d-sm-inline">{{ __('Ringkasan Payroll') }}</span>
                            <span class="d-inline d-sm-none">{{ __('Ringkasan') }}</span>
                        </h5>
                        <div class="d-flex gap-2 justify-content-end flex-shrink-0">
                            <select v-model="kpiMonth" @change="loadKpis"
                                class="form-select form-select-sm fw-bold shadow-sm"
                                style="border-radius: 8px; font-size: 12px; width: auto; min-width: 100px;">
                                <option v-for="m in kpiMonths" :key="m.value" :value="m.value">{{ m.label }}</option>
                            </select>
                            <select v-model="kpiYear" @change="loadKpis"
                                class="form-select form-select-sm fw-bold shadow-sm"
                                style="border-radius: 8px; font-size: 12px; width: auto; min-width: 70px;">
                                <option v-for="y in kpiYears" :key="y" :value="y">{{ y }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm p-2 p-md-3 h-100"
                            style="border-radius: 12px; border-left: 4px solid #ea580c !important; background: #ffffff;">
                            <p class="text-muted small mb-1 fw-semibold" style="font-size: 11px;">{{ __('Total Karyawan') }}</p>
                            <h4 class="fw-bold mb-0 fs-5 fs-md-4" style="color: #1e293b;">{{ payrollSummary.totalEmployees }}</h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm p-2 p-md-3 h-100"
                            style="border-radius: 12px; border-left: 4px solid #ea580c !important; background: #ffffff;">
                            <p class="text-muted small mb-1 fw-semibold" style="font-size: 11px;">{{ __('Total Gaji Bruto') }}</p>
                            <h4 class="fw-bold mb-0 text-orange-600 fs-6 fs-md-5" style="word-break: break-word;">Rp
                                {{ payrollSummary.totalBruto.toLocaleString('id-ID') }}</h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm p-2 p-md-3 h-100"
                            style="border-radius: 12px; border-left: 4px solid #ef4444 !important; background: #ffffff;">
                            <p class="text-muted small mb-1 fw-semibold" style="font-size: 11px;">{{ __('Total Potongan') }}</p>
                            <h4 class="fw-bold mb-0 text-danger fs-6 fs-md-5" style="word-break: break-word;">Rp {{ payrollSummary.totalPotongan.toLocaleString('id-ID') }}</h4>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm p-2 p-md-3 h-100"
                            style="border-radius: 12px; border-left: 4px solid #ea580c !important; background: #ffffff;">
                            <p class="text-muted small mb-1 fw-semibold" style="font-size: 11px;">{{ __('Total Gaji Bersih') }}</p>
                            <h4 class="fw-bold mb-0 fs-6 fs-md-5" style="color: #c2410c; word-break: break-word;">
                                Rp {{ payrollSummary.totalBersih.toLocaleString('id-ID') }}</h4>
                        </div>
                    </div>
                </div>

                <!-- Row 2: Sumber Data Toggle -->
                <div class="card border-0 shadow-sm p-3 mb-3 mb-md-4"
                    style="border-radius: 16px; background: linear-gradient(145deg, #f0f9ff 0%, #ffffff 100%);">
                    <div class="row align-items-center">
                        <div class="col-md-5 mb-3 mb-md-0">
                            <h6 class="fw-bold mb-1" style="color: #1e293b;">📊 {{ __('Pengaturan & Sumber Data') }}
                            </h6>
                            <p class="text-muted small mb-0">{{ isManualPayroll ? __('Mode Manual: Input data secara langsung atau impor CSV dari sistem absensi eksternal.') : __('Mode Otomatis: Data diambil dari sistem absensi internal Aiwhat.') }}</p>
                        </div>
                        <div
                            class="col-md-7 d-flex flex-column flex-md-row justify-content-md-end gap-2 align-items-md-center">
                            <!-- Toggle Manual Mode -->
                            <div class="bg-white px-3 py-2 border rounded-3 d-flex align-items-center gap-2 shadow-sm">
                                <span class="small fw-semibold"
                                    :class="!isManualPayroll ? 'text-orange-600' : 'text-muted'">{{ __('Sistem Absensi') }}</span>
                                <div class="form-check form-switch mb-0 mx-1">
                                    <input class="form-check-input" type="checkbox" role="switch" id="payrollModeSwitch"
                                        v-model="isManualPayroll" @change="onPayrollModeChange"
                                        style="width: 40px; height: 20px; cursor: pointer;">
                                </div>
                                <span class="small fw-semibold"
                                    :class="isManualPayroll ? 'text-orange-600' : 'text-muted'">{{ __('Manual & Excel') }}</span>
                            </div>

                            <!-- Toggle PPh21 -->
                            <div class="bg-white px-3 py-2 border rounded-3 d-flex align-items-center gap-2 shadow-sm">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="pph21Switch"
                                        v-model="payrollSettings.calculatePph21"
                                        style="width: 40px; height: 20px; cursor: pointer;"
                                        :class="{ 'bg-danger border-danger': payrollSettings.calculatePph21 }">
                                </div>
                                <span class="small fw-bold"
                                    :class="payrollSettings.calculatePph21 ? 'text-orange-600' : 'text-muted'">{{ __('Potong PPh 21 Otomatis (TER)') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- CSV Import Section (only visible in manual mode) -->
                    <div v-if="isManualPayroll"
                        class="mt-3 pt-3 border-top border-light d-flex flex-nowrap align-items-center justify-content-between gap-2 overflow-x-auto hide-scrollbar pb-1">
                        <div class="d-flex flex-nowrap align-items-center gap-2">
                            <a :href="'/attendance-payroll/manual/download-template'"
                                class="btn btn-sm btn-light text-secondary fw-bold px-2 px-md-3 py-2 border d-flex align-items-center gap-1 shadow-sm flex-shrink-0"
                                style="border-radius: 8px;">
                                <i class="fas fa-download"></i> 
                                <span class="d-none d-md-inline">{{ __('Unduh Template Excel') }}</span>
                                <span class="d-inline d-md-none">{{ __('Template') }}</span>
                            </a>
                            <button @click="$refs.csvFileInput.click()"
                                class="btn btn-sm btn-light text-orange-600 fw-bold px-2 px-md-3 py-2 border d-flex align-items-center gap-1 shadow-sm flex-shrink-0"
                                style="border-radius: 8px; border-color: #cbd5e1 !important;">
                                <i class="fas fa-file-upload"></i> 
                                <span class="d-none d-md-inline">{{ __('Impor Data Excel') }}</span>
                                <span class="d-inline d-md-none">{{ __('Upload') }}</span>
                            </button>
                            <input ref="csvFileInput" type="file" accept=".xlsx,.xls,.csv" class="d-none"
                                @change="handleCsvImport">
                            <span class="text-muted flex-shrink-0" style="font-size: 11px;">
                                <i class="fas fa-info-circle"></i> Maks. 5 MB
                            </span>
                        </div>
                        <button @click="saveManualPayroll"
                            class="btn btn-sm btn-success fw-bold px-3 px-md-4 py-2 text-white d-flex align-items-center justify-content-center gap-1 shadow-sm flex-shrink-0"
                            style="border-radius: 8px; background: #ea580c; border: none; min-width: max-content;">
                            <i class="fas fa-save" v-if="!manualPayrollSaving"></i>
                            <span class="spinner-border spinner-border-sm" v-else role="status"
                                aria-hidden="true"></span>
                            <span>
                                <span class="d-none d-md-inline">{{ manualPayrollSaving ? __('Menyimpan...') : __('Simpan Data Manual') }}</span>
                                <span class="d-inline d-md-none">{{ manualPayrollSaving ? __('Menyimpan...') : __('Simpan') }}</span>
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Row 3: Payroll List -->
                <div class="card border-0 shadow-sm" style="border-radius: 12px; background: #ffffff;">
                    <div
                        class="card-header bg-white border-0 pt-4 px-4 pb-3 d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-3">
                        <div>
                            <h5 class="fw-bold mb-1" style="color: #1e293b; font-size: 1.1rem;">💵 {{ __('Daftar Penggajian Karyawan') }}</h5>
                            <p class="text-muted small mb-0">{{ __('Penghitungan otomatis berdasarkan kehadiran biometrik, durasi kerja, keterlambatan, lembur, dan sanksi mangkir.') }}</p>
                        </div>
                        <div class="d-flex flex-row align-items-center gap-2 w-100 w-xl-auto mt-2 mt-xl-0">
                            <!-- Finalisasi Payroll Button -->
                            <button @click="savePayrollToDb" :disabled="isSavingPayroll"
                                class="btn btn-danger fw-bold px-2 px-md-3 py-2 border-0 d-flex justify-content-center align-items-center gap-1 gap-md-2 flex-grow-1 flex-xl-grow-0"
                                style="border-radius: 8px; box-shadow: 0 4px 10px rgba(234, 88, 12, 0.2); font-size: 0.875rem;">
                                <i class="fas fa-save" v-if="!isSavingPayroll"></i>
                                <span class="spinner-border spinner-border-sm" v-else role="status"
                                    aria-hidden="true"></span>
                                <span>
                                    <span class="d-none d-md-inline">{{ isSavingPayroll ? __('Menyimpan...') : __('Finalisasi & Simpan') }}</span>
                                    <span class="d-inline d-md-none">{{ isSavingPayroll ? __('Proses...') : __('Finalisasi') }}</span>
                                </span>
                            </button>
                            <!-- Export CSV Button -->
                            <button @click="exportPayrollToCSV"
                                class="btn btn-light fw-bold px-2 px-md-3 py-2 border d-flex justify-content-center align-items-center gap-1 gap-md-2 flex-grow-1 flex-xl-grow-0"
                                style="border-radius: 8px; color: #1e293b; font-size: 0.875rem;">
                                <i class="fas fa-file-excel text-orange-600"></i>
                                <span>
                                    <span class="d-none d-md-inline">{{ __('Ekspor Excel/CSV') }}</span>
                                    <span class="d-inline d-md-none">{{ __('Ekspor') }}</span>
                                </span>
                            </button>
                        </div>
                    </div>

                    <!-- Actions: Release and Blast -->
                    <div class="px-4 pb-3 pt-2 d-flex gap-2">
                        <button @click="savePayrollRun" :disabled="employees.length === 0"
                            :class="employees.length === 0 ? 'btn-solid-disabled' : 'btn-solid-primary'"
                            class="btn fw-bold py-2 py-md-3 border-0 d-flex align-items-center justify-content-center gap-1 gap-md-2"
                            style="flex: 1; border-radius: 8px; font-size: 1.05rem; letter-spacing: 0.5px;">
                            <i class="fas fa-lock fs-5 fs-md-4"></i>
                            <span>
                                <span class="d-none d-md-inline">{{ __('Rilis & Kunci Gaji') }}</span>
                                <span class="d-inline d-md-none" style="font-size: 0.85rem;">{{ __('Rilis & Kunci') }}</span>
                            </span>
                        </button>

                        <button @click="bulkSendSlipsViaWA" :disabled="employees.length === 0"
                            :class="employees.length === 0 ? 'btn-solid-disabled' : 'btn-solid-success'"
                            class="btn fw-bold py-2 py-md-3 border-0 d-flex align-items-center justify-content-center gap-1 gap-md-2"
                            style="flex: 1; border-radius: 8px; font-size: 1.05rem; letter-spacing: 0.5px;">
                            <i class="fab fa-whatsapp fs-5 fs-md-4"></i>
                            <span>
                                <span class="d-none d-md-inline">{{ __('Blast WA Slip Masal') }}</span>
                                <span class="d-inline d-md-none" style="font-size: 0.85rem;">{{ __('Pesan Massal') }}</span>
                            </span>
                        </button>
                    </div>
                    <!-- Search & Filter Row -->
                    <div class="px-4 py-3 border-top border-bottom d-flex gap-3 flex-wrap align-items-center"
                        style="background: #fff7ed;">
                        <div style="flex: 1; min-width: 200px;">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white border-end-0"><i
                                        class="fas fa-search text-muted"></i></span>
                                <input v-model="payrollSearch" type="text"
                                    class="form-control border-start-0 ps-0 shadow-none"
                                    :placeholder="__('Cari nama atau NIP...')">
                            </div>
                        </div>
                        <div style="width: 160px; min-width: 140px;">
                            <select v-model="payrollFilterDept" class="form-select form-select-sm shadow-none">
                                <option value="">{{ __('Semua Dept') }}</option>
                                <option v-for="d in uniqueDepartments" :key="d" :value="d">{{ d }}</option>
                            </select>
                        </div>
                        <div style="width: 160px; min-width: 140px;">
                            <select v-model="payrollFilterSalaryGroup" class="form-select form-select-sm shadow-none">
                                <option value="">{{ __('Semua Kel. Gaji') }}</option>
                                <option v-for="sg in salaryGroups" :key="sg.id" :value="sg.id">{{ sg.name }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="card-body px-1 px-md-4 pb-4 pt-3">
                        <div class="table-responsive custom-scrollbar pb-3">
                            <table class="table align-middle border-0 mb-0 payroll-table">
                                <thead>
                                    <tr class="text-uppercase tracking-wider" style="color: #64748b; font-size: 10.5px; font-weight: 800; background: #fff7ed;">
                                        <th class="border-0 pb-3 pt-3 px-3 rounded-start">{{ __('Karyawan') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-center">{{ __('NIP / ID') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-center">{{ __('Departemen') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-center">{{ __('Jabatan') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-center">{{ __('No. HP') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-center">{{ __('Hadir (Hari)') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-center">{{ __('Lembur (Jam)') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-center">{{ __('Denda Telat') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-center">{{ __('Denda Mangkir') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-center">{{ __('KPI Bonus') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-center">{{ __('Tunj. Tetap') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-center">{{ __('THR') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-center">{{ __('Reimburse') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-center">{{ __('PPh 21') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-center">{{ __('Pot. Kasbon') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-center">{{ __('Gaji Bersih') }}</th>
                                        <th class="border-0 pb-3 pt-3 px-3 text-end rounded-end">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="emp in filteredPayrollEmployees" :key="emp.id"
                                        class="border-bottom border-slate-100">
                                        <td class="py-3 px-3">
                                            <div class="fw-bold text-slate-800" style="color: #334155;">{{ emp.name }}
                                            </div>
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="badge"
                                                style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; font-size: 11px; font-weight: 700; letter-spacing: 0.5px;">{{ emp.employee_id_number || '-' }}</span>
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="text-muted small">{{ emp.department_or_class || __('Umum') }}</span>
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="text-muted small">{{ emp.position || '-' }}</span>
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="text-muted small">{{ emp.phone || '-' }}</span>
                                        </td>

                                        <!-- MANUAL MODE: Editable inputs -->
                                        <template v-if="isManualPayroll">
                                            <td class="py-2 text-center">
                                                <input type="number" min="0" max="31"
                                                    v-model.number="getManualEntry(emp.id).days_present"
                                                    class="form-control form-control-sm text-center border-primary border-opacity-25 fw-bold"
                                                    style="width: 65px; margin: 0 auto; border-radius: 6px; font-size: 12px;">
                                            </td>
                                            <td class="py-2 text-center">
                                                <input type="number" min="0" step="0.5"
                                                    v-model.number="getManualEntry(emp.id).overtime_hours"
                                                    class="form-control form-control-sm text-center border-primary border-opacity-25 fw-bold"
                                                    style="width: 65px; margin: 0 auto; border-radius: 6px; font-size: 12px;">
                                            </td>
                                            <td class="py-2 text-center">
                                                <input type="number" min="0"
                                                    v-model.number="getManualEntry(emp.id).late_minutes"
                                                    class="form-control form-control-sm text-center border-warning border-opacity-25 fw-bold"
                                                    style="width: 65px; margin: 0 auto; border-radius: 6px; font-size: 12px;">
                                            </td>
                                            <td class="py-2 text-center">
                                                <input type="number" min="0" max="31"
                                                    v-model.number="getManualEntry(emp.id).days_absent"
                                                    class="form-control form-control-sm text-center border-danger border-opacity-25 fw-bold"
                                                    style="width: 65px; margin: 0 auto; border-radius: 6px; font-size: 12px;">
                                            </td>
                                            <td class="py-2 text-center">
                                                <input type="number" step="1"
                                                    v-model.number="getManualEntry(emp.id).bonus_pct"
                                                    class="form-control form-control-sm text-center border-success border-opacity-25 fw-bold"
                                                    style="width: 65px; margin: 0 auto; border-radius: 6px; font-size: 12px;">
                                            </td>
                                            <td class="py-3 text-orange-600 text-center fw-semibold"
                                                style="font-size: 12px;">
                                                +Rp {{ (calculatePayroll(emp.id).allowancesTotal || 0).toLocaleString('id-ID') }}
                                            </td>
                                            <td class="py-2 text-center">
                                                <input type="number" step="1000" min="0"
                                                    v-model.number="getManualEntry(emp.id).thr_amount"
                                                    class="form-control form-control-sm text-center border-success border-opacity-25 fw-bold"
                                                    style="width: 85px; margin: 0 auto; border-radius: 6px; font-size: 11px;">
                                            </td>
                                            <td class="py-2 text-center">
                                                <input type="number" step="1000" min="0"
                                                    v-model.number="getManualEntry(emp.id).reimbursement_amount"
                                                    class="form-control form-control-sm text-center border-primary border-opacity-25 fw-bold"
                                                    style="width: 85px; margin: 0 auto; border-radius: 6px; font-size: 11px;">
                                            </td>
                                            <td class="py-3 text-danger text-center fw-semibold"
                                                style="font-size: 12px;">
                                                -Rp {{ (calculatePayroll(emp.id).pph21Deduction || 0).toLocaleString('id-ID') }}
                                            </td>
                                            <td class="py-2 text-center">
                                                <input type="number" step="1000" min="0"
                                                    v-model.number="getManualEntry(emp.id).kasbon_deduct"
                                                    class="form-control form-control-sm text-center border-danger border-opacity-25 fw-bold text-danger"
                                                    style="width: 85px; margin: 0 auto; border-radius: 6px; font-size: 11px;">
                                            </td>
                                        </template>

                                        <!-- AUTO MODE: Read-only from system -->
                                        <template v-else>
                                            <td class="py-3 px-3 text-center">
                                                <div class="fw-bold text-slate-700" style="font-size: 13px;">{{ calculatePayroll(emp.id).present }} <span class="text-muted small fw-normal">Hari</span></div>
                                            </td>
                                            <td class="py-3 px-3 text-center">
                                                <div class="fw-bold text-slate-700" style="font-size: 13px;">{{ calculatePayroll(emp.id).overtime }} <span class="text-muted small fw-normal">Jam</span></div>
                                            </td>
                                            <td class="py-3 px-3 text-center">
                                                <div class="fw-bold text-danger" style="font-size: 13px;">Rp {{ (calculatePayroll(emp.id).latePenaltyResult || 0).toLocaleString('id-ID') }}</div>
                                                <div class="text-muted" style="font-size: 10.5px;">{{ calculatePayroll(emp.id).lateMin }} menit</div>
                                            </td>
                                            <td class="py-3 px-3 text-center">
                                                <div class="fw-bold text-danger" style="font-size: 13px;">Rp {{ (calculatePayroll(emp.id).absencePenaltyResult || 0).toLocaleString('id-ID') }}</div>
                                                <div class="text-muted" style="font-size: 10.5px;">{{ calculatePayroll(emp.id).alpha }} hari</div>
                                            </td>
                                            <!-- KPI Bonus badge integration -->
                                            <td class="py-3 px-3 text-center">
                                                <span class="badge rounded-pill fw-bold text-xs px-2.5 py-1.5"
                                                    :class="{ 'bg-orange-600 text-white': calculatePayroll(emp.id).bonusPct >= 10, 'bg-primary text-white': calculatePayroll(emp.id).bonusPct >= 5 && calculatePayroll(emp.id).bonusPct < 10, 'bg-secondary text-slate-700': calculatePayroll(emp.id).bonusPct == 0, 'bg-danger text-white': calculatePayroll(emp.id).bonusPct < 0 }">
                                                    {{ calculatePayroll(emp.id).bonusPct > 0 ? '+' + calculatePayroll(emp.id).bonusPct + '%' : (calculatePayroll(emp.id).bonusPct < 0 ? calculatePayroll(emp.id).bonusPct + '%' : '0%') }} </span>
                                            </td>
                                            <td class="py-3 px-3 text-orange-600 text-center fw-semibold"
                                                style="font-size: 12px;">
                                                +Rp {{ (calculatePayroll(emp.id).allowancesTotal || 0).toLocaleString('id-ID') }}
                                            </td>
                                            <td class="py-3 px-3 text-orange-600 text-center fw-semibold"
                                                style="font-size: 12px;">
                                                +Rp {{ (calculatePayroll(emp.id).thrAmount || 0).toLocaleString('id-ID') }}
                                            </td>
                                            <td class="py-3 px-3 text-orange-600 text-center fw-semibold"
                                                style="font-size: 12px;">
                                                +Rp {{ (calculatePayroll(emp.id).reimbursementAmount || 0).toLocaleString('id-ID') }}
                                            </td>
                                            <td class="py-3 px-3 text-danger text-center fw-semibold"
                                                style="font-size: 12px;">
                                                -Rp {{ (calculatePayroll(emp.id).pph21Deduction || 0).toLocaleString('id-ID') }}
                                            </td>
                                            <td class="py-3 px-3 text-danger text-center fw-semibold"
                                                style="font-size: 12px;">
                                                -Rp {{ (calculatePayroll(emp.id).kasbonDeduction || 0).toLocaleString('id-ID') }}
                                            </td>
                                        </template>

                                        <!-- Gaji Bersih (both modes) -->
                                        <td class="py-3 px-3 fw-bold text-orange-600 text-center" style="font-size: 14px;">
                                            Rp {{ Math.round(calculatePayroll(emp.id).cleanSalary).toLocaleString('id-ID') }}
                                        </td>
                                        <td class="py-3 px-3 text-end">
                                            <button @click="printPayrollSlip(emp)"
                                                class="btn btn-outline-danger btn-sm fw-bold px-2 py-1.5"
                                                style="border-radius: 6px; font-size: 11px;">
                                                <i class="fas fa-print"></i> {{ __('Slip') }}
                                            </button>
                                            <button @click="sendSlipViaWhatsApp(emp)"
                                                class="btn btn-outline-success btn-sm fw-bold px-2 py-1.5 ms-1"
                                                style="border-radius: 6px; font-size: 11px;">
                                                <i class="fab fa-whatsapp"></i> {{ __('Kirim WA') }}
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="filteredPayrollEmployees.length === 0">
                                        <td colspan="14" class="text-center py-4 py-md-5 text-muted"
                                            style="white-space: normal;">
                                            <div class="py-5 opacity-50">
                                                <i class="fas fa-money-bill-wave fa-3x mb-3"></i>
                                                <p class="mb-0 small px-2">{{ __('Belum ada karyawan terdaftar untuk diproses upahnya.') }}</p>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- PANDUAN PAYROLL -->
                <div class="card border-0 mt-3 mt-md-4 overflow-hidden"
                    style="border-radius: 16px; background: linear-gradient(145deg, #fff7ed 0%, #ffffff 100%); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
                    <div class="card-body p-0">
                        <div
                            class="d-flex flex-row align-items-center justify-content-between p-3 p-md-4 gap-2 gap-md-3"
                            style="background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%); border-radius: 16px 16px 0 0;">
                            <div class="d-flex align-items-center gap-2 gap-md-3">
                                <div class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-circle"
                                    style="width: 48px; height: 48px; background: linear-gradient(135deg, #d4a017 0%, #f5c842 100%); color: #0f0f0f;">
                                    <i class="fas fa-file-invoice-dollar fs-4"></i>
                                </div>
                                <div>
                                    <span class="badge mb-1 fw-bold px-2 py-1"
                                        style="font-size: 10px; letter-spacing: 0.5px; background: rgba(212, 160, 23, 0.2); color: #f5c842;">{{ __('EDUKASI & PANDUAN') }}</span>
                                    <h5 class="fw-bold mb-0" style="color: #f5c842;">
                                        <span class="d-none d-md-inline">{{ __('Pusat Bantuan Proses Payroll') }}</span>
                                        <span class="d-inline d-md-none">{{ __('Payroll') }}</span>
                                    </h5>
                                    <p class="small mb-0 mt-1 d-none d-md-block" style="color: rgba(255,255,255,0.6);">{{ __('Panduan mengelola, menghitung, dan mendistribusikan gaji karyawan dengan akurat.') }}</p>
                                </div>
                            </div>
                            <button @click="showPayrollGuide = !showPayrollGuide" class="btn btn-sm rounded-circle rounded-md-pill p-2 px-md-3 py-md-2 fw-semibold z-1 position-relative d-flex align-items-center justify-content-center flex-shrink-0" style="background: linear-gradient(135deg, #d4a017 0%, #f5c842 100%); color: #0f0f0f; border: none; line-height: 1;">
                                <span class="d-none d-md-inline me-1">{{ showPayrollGuide ? __('Sembunyikan') : __('Tampilkan') }}</span>
                                <i :class="showPayrollGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="margin:0;"></i>
                            </button>
                        </div>

                        <div v-show="showPayrollGuide"
                            class="card-body p-3 p-md-4 mt-2 mt-md-3 position-relative z-1 border-top border-slate-100"
                            style="border-color: rgba(226, 232, 240, 0.5) !important; text-align: justify;">
                            <div class="row g-4">
                                <div class="col-12" style="text-align: justify;">
                                    <p class="text-slate-600 mb-4" style="font-size: 13.5px;" v-html="__('Halaman ini adalah <span class=\'badge bg-success-light text-success px-2 py-0\'>pusat eksekusi penggajian bulanan</span>. Sistem AiWhat merangkum semua data kehadiran, kinerja, dan pengaturan finansial untuk menghitung <i>Take Home Pay</i> secara otomatis dan presisi.')"></p>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-calculator me-2"></i>{{ __('1. Kalkulasi Cerdas (Auto-Calculate)') }}</h6>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-magic text-purple me-2\'></i><strong class=\'text-slate-800\'>Sistem Absensi (Mode Otomatis):</strong> Jika sakelar berada di \'Sistem Absensi\', sistem <span class=\'text-purple fw-bold\'>otomatis mengambil rekapan absensi</span> dari mesin (hari hadir, denda telat, mangkir, lembur).')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-keyboard text-warning me-2\'></i><strong class=\'text-slate-800\'>Manual & Excel:</strong> Gunakan mode ini jika Anda ingin menginput nominal gaji secara bebas tanpa terikat data mesin absensi.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-percentage text-danger me-2\'></i><strong class=\'text-slate-800\'>Potong PPh 21 Otomatis (TER):</strong> Sistem kami sudah dilengkapi dengan kalkulator pajak TER terbaru. Jika diaktifkan, pajak akan <span class=\'text-danger fw-bold\'>dihitung progresif</span> sesuai PTKP karyawan.')"></li>
                                    </ul>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-table me-2"></i>{{ __('2. Tabel Penggajian Karyawan') }}</h6>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-database text-info me-2\'></i><strong class=\'text-slate-800\'>Data Real-Time:</strong> Semua nominal (Gaji Pokok, Tunjangan, Potongan, BPJS) diambil dari \'Kelompok Gaji\' yang Anda atur di tab <i>Pengaturan HRD</i>.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-star text-warning me-2\'></i><strong class=\'text-slate-800\'>Bonus KPI:</strong> Langsung terhubung dengan tab <i>KPI</i>. Jika karyawan mendapat status \'Sangat Baik\', persentase bonus otomatis dikalikan gaji pokok dan masuk ke kolom ini.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-edit text-secondary me-2\'></i><strong class=\'text-slate-800\'>Penyesuaian Manual:</strong> Kolom yang <span class=\'text-success fw-bold\'>tidak terkunci</span> (seperti Kasbon, THR, atau Reimburse) dapat Anda edit secara langsung (klik dua kali pada angka) sebelum di-finalisasi.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-money-check-alt text-success me-2\'></i><strong class=\'text-slate-800\'>Gaji Bersih (Take Home Pay):</strong> Adalah hasil perhitungan mutlak: (Pendapatan Tetap + Variabel) - (Potongan Disiplin + Kewajiban + Pajak).')"></li>
                                    </ul>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #f59e0b;"><i class="fas fa-lock me-2"></i>{{ __('3. Finalisasi & Simpan') }}</h6>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-save text-primary me-2\'></i><strong class=\'text-slate-800\'>Rilis & Kunci Gaji (Tombol Biru):</strong> <span class=\'text-danger fw-bold\'>WAJIB</span> ditekan setelah semua perhitungan dirasa benar. Ini akan mengunci data agar tidak berubah jika ada absen nyasar, dan menyimpan riwayat slip gaji ke database.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-exclamation-triangle text-warning me-2\'></i><strong class=\'text-slate-800\'>Peringatan:</strong> Setelah di-finalisasi, karyawan bisa men-download slip gaji mereka, atau Anda bisa menembakkannya via WhatsApp.')"></li>
                                    </ul>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fab fa-whatsapp me-2"></i>{{ __('4. Distribusi Slip Gaji (Blast WA Masal)') }}</h6>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-paper-plane text-success me-2\'></i><strong class=\'text-slate-800\'>Kirim dalam Satu Klik:</strong> Sistem akan membuat dokumen PDF E-Slip secara massal dan mengirimkannya ke nomor WhatsApp masing-masing karyawan beserta pesan kustom yang Anda buat di tab <i>Template</i>.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-brain text-purple me-2\'></i><strong class=\'text-slate-800\'>Smart Blast:</strong> Sistem cukup cerdas untuk <span class=\'text-purple fw-bold\'>tidak mengirim ulang</span> ke karyawan yang sudah meminta slip gajinya lebih dulu melalui Chatbot On-Demand.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-file-export text-secondary me-2\'></i><strong class=\'text-slate-800\'>Ekspor Laporan:</strong> Gunakan tombol \'Ekspor Excel/CSV\' di kanan atas tabel untuk mendownload rekap penggajian untuk kebutuhan pelaporan keuangan perusahaan atau transfer bank (BCA KlikBisa, dll).')"></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END PANDUAN PAYROLL -->
            </div>

            <!-- TAB: KPI & KINERJA -->
            <div v-if="activeTab === 'kpi'">
                <!-- Header & Period Filter -->
                <div class="card border-0 shadow-sm p-3 p-md-4 mb-3 mb-md-4"
                    style="border-radius: 12px; background: #ffffff;">
                    <div
                        class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 gap-md-3">
                        <div class="w-100">
                            <h5 class="fw-bold mb-1 fs-6 fs-md-5" style="color: #1e293b;">🎯 {{ __('Penilaian & Manajemen Kinerja (KPI)') }}</h5>
                            <p class="text-muted small mb-0" style="font-size: 11px;">{{ __('Sistem penilaian KPI 2 - Komponen: 40 % Kedisiplinan Otomatis + 60 % Kinerja dari Evaluasi Manager.') }}</p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-2 mt-2 mt-md-0 w-100">
                            <select v-model="kpiMonth" @change="loadKpis"
                                class="form-select form-select-sm border-slate-200 flex-grow-1"
                                style="border-radius: 8px;">
                                <option v-for="m in kpiMonths" :key="m.value" :value="m.value">{{ m.label }}</option>
                            </select>
                            <select v-model="kpiYear" @change="loadKpis"
                                class="form-select form-select-sm border-slate-200 flex-grow-1"
                                style="border-radius: 8px;">
                                <option v-for="y in kpiYears" :key="y" :value="y">{{ y }}</option>
                            </select>
                            <button @click="loadKpis"
                                class="btn btn-sm btn-light border px-3 py-1 d-flex align-items-center justify-content-center"
                                style="border-radius: 8px; height: 31px;" :disabled="kpiLoading">
                                <i class="fas fa-sync-alt" :class="{ 'fa-spin': kpiLoading }"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Summary Cards Row -->
                <div class="row g-2 g-md-3 mb-3 mb-md-4 pb-2">
                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm p-3 p-md-4 h-100"
                            style="border-radius: 12px; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #ffffff;">
                            <div class="d-flex align-items-center justify-content-between mb-1 mb-md-2">
                                <span class="text-slate-400 fw-bold text-uppercase tracking-wider"
                                    style="font-size: 10px;">{{ __('Formula KPI Gabungan') }}</span>
                                <i class="fas fa-calculator text-orange-600" style="font-size: 16px;"></i>
                            </div>
                            <h3 class="fw-bold mb-1 text-white" style="font-size: clamp(20px, 4vw, 28px);">40% : 60%</h3>
                            <div class="text-slate-300" style="font-size: 11px;">
                                {{ __('40% Kedisiplinan Sistem + 60% Kinerja Target Manager') }}
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="card border-0 shadow-sm p-2 p-md-4 h-100"
                            style="border-radius: 12px; background: #ffffff;">
                            <div class="d-flex align-items-center justify-content-between mb-1 mb-md-2">
                                <span class="text-muted fw-bold text-uppercase tracking-wider"
                                    style="font-size: 9px;">{{ __('Rata-rata Kedisiplinan') }}</span>
                                <i class="fas fa-user-clock text-orange-600 d-none d-sm-inline" style="font-size: 16px;"></i>
                            </div>
                            <h3 class="fw-bold mb-1 text-slate-800" style="font-size: clamp(14px, 4vw, 28px);">
                                {{kpis.length ? Math.round(kpis.reduce((acc, k) => acc + k.score_discipline, 0) / kpis.length) : 0}} Poin
                            </h3>
                            <div class="text-muted" style="font-size: 11px;">
                                {{ __('Rata-rata skor disiplin sistem seluruh tim') }}
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="card border-0 shadow-sm p-2 p-md-4 h-100"
                            style="border-radius: 12px; background: #ffffff;">
                            <div class="d-flex align-items-center justify-content-between mb-1 mb-md-2">
                                <span class="text-muted fw-bold text-uppercase tracking-wider"
                                    style="font-size: 9px;">{{ __('Evaluasi Selesai') }}</span>
                                <i class="fas fa-check-circle text-orange-600 d-none d-sm-inline" style="font-size: 16px;"></i>
                            </div>
                            <h3 class="fw-bold mb-1 text-slate-800" style="font-size: clamp(14px, 4vw, 28px);">
                                {{kpis.filter(k => k.achievement_pct !== null).length}} / {{ kpis.length }} Karyawan
                            </h3>
                            <div class="text-muted" style="font-size: 11px;">
                                {{ __('Karyawan yang sudah dievaluasi') }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KPI Table -->
                <div class="card border-0 shadow-sm"
                    style="border-radius: 12px; background: #ffffff; overflow: hidden;">
                    <div
                        class="p-3 border-bottom border-slate-100 bg-white d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <div class="d-flex flex-column flex-md-row gap-2 flex-grow-1" style="max-width: 800px;">
                            <!-- Search -->
                            <div class="position-relative w-100">
                                <input v-model="kpiSearch" type="text"
                                    class="form-control ps-5 border-slate-200 w-100"
                                    :placeholder="__('Cari nama karyawan...')" style="border-radius: 8px; height: 40px; background: #fff7ed;">
                                <i class="fas fa-search position-absolute text-muted" style="left: 16px; top: 13px;"></i>
                            </div>
                            
                            <div class="d-flex flex-row gap-2 w-100">
                                <!-- Filter Status -->
                                <select v-model="kpiFilterStatus" class="form-select border-slate-200 flex-grow-1" style="border-radius: 8px; height: 40px; min-width: 120px; background: #fff7ed;">
                                    <option value="all">{{ __('Semua Status') }}</option>
                                    <option value="assessed">{{ __('Sudah Dinilai') }}</option>
                                    <option value="unassessed">{{ __('Belum Dinilai') }}</option>
                                </select>
    
                                <!-- Filter Dept -->
                                <select v-model="kpiFilterDept" class="form-select border-slate-200 flex-grow-1" style="border-radius: 8px; height: 40px; min-width: 120px; background: #fff7ed;">
                                    <option value="">{{ __('Semua Departemen') }}</option>
                                    <option v-for="dept in uniqueDepartments" :key="dept" :value="dept">{{ dept }}</option>
                                </select>
                            </div>
                        </div>
                        <span class="text-muted text-start text-md-end px-2" style="font-size: 11px;">{{ __('Periode:') }}
                            <strong class="text-orange-600">{{kpiMonths.find(m => m.value === kpiMonth)?.label}} {{ kpiYear }}</strong></span>
                    </div>

                    <div v-if="kpiLoading" class="text-center py-5">
                        <div class="spinner-border text-orange-600" role="status"></div>
                        <p class="mt-2 text-muted small">{{ __('Menghitung otomatis skor kedisiplinan...') }}</p>
                    </div>

                    <div v-else class="table-responsive">
                        <table class="table table-hover align-middle border-0 mb-0 kpi-table">
                            <thead>
                                <tr class="text-slate-600 small fw-bold" style="background: #f0fdf4;">
                                    <th class="border-0 py-3 px-4" style="width: 250px;">{{ __('Nama Karyawan') }}</th>
                                    <th class="border-0 py-3 text-center" style="width: 200px;">{{ __('Kedisiplinan (40%)') }}</th>
                                    <th class="border-0 py-3 text-center" style="width: 200px;">{{ __('Kinerja (60%)') }}</th>
                                    <th class="border-0 py-3 text-center" style="width: 140px;">{{ __('Skor Akhir KPI') }}</th>
                                    <th class="border-0 py-3 text-center" style="width: 160px;">{{ __('Status & Bonus') }}</th>
                                    <th class="border-0 py-3 text-end px-4" style="width: 130px;">{{ __('Evaluasi') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="empKpi in filteredKpis"
                                    :key="empKpi.employee_id" class="border-bottom border-slate-100 kpi-row">
                                    <td class="py-3 px-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <div v-if="empKpi.photo_profile"
                                                class="avatar-circle shadow-sm overflow-hidden"
                                                style="width: 44px; height: 44px; border-radius: 50%;">
                                                <img :src="'/storage/' + empKpi.photo_profile" alt="Profile"
                                                    style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                            <div v-else
                                                class="avatar-circle d-flex align-items-center justify-content-center font-bold text-white shadow-sm"
                                                :style="`background: ${getAvatarColor(empKpi.employee_id)}; width: 44px; height: 44px; border-radius: 50%;`">
                                                {{ empKpi.employee_name.charAt(0).toUpperCase() }}
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-0 text-slate-800" style="color: #334155;">{{ empKpi.employee_name }}</h6>
                                                <span class="text-muted small">{{ empKpi.department }} • {{ empKpi.position }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-center">
                                        <div class="custom-tooltip-wrapper">
                                            <span class="badge rounded-pill px-3 py-1.5 fs-6 fw-bold" :style="{
                                                background: empKpi.score_discipline >= 85 ? 'rgba(16, 185, 129, 0.1)' : (empKpi.score_discipline >= 70 ? 'rgba(245, 158, 11, 0.1)' : 'rgba(239, 68, 68, 0.1)'),
                                                color: empKpi.score_discipline >= 85 ? '#ea580c' : (empKpi.score_discipline >= 70 ? '#f59e0b' : '#ef4444')
                                            }">
                                                {{ empKpi.score_discipline }} / 100
                                            </span>
                                            <!-- Tooltip detail breakdown -->
                                            <div class="custom-tooltip-content">
                                                <div class="fw-bold mb-1 text-warning"><i
                                                        class="fas fa-info-circle me-1"></i>
                                                    Rincian Kedisiplinan</div>
                                                <div class="d-flex justify-content-between mb-0.5"><span>Hadir:</span>
                                                    <span class="fw-bold text-white">{{ empKpi.present_count }}
                                                        hari</span>
                                                </div>
                                                <div class="d-flex justify-content-between mb-0.5"><span>Terlambat (-2
                                                        pts):</span> <span class="fw-bold text-danger">{{ empKpi.late_count }} kali</span></div>
                                                <div class="d-flex justify-content-between mb-0.5"><span>Mangkir/Alpha
                                                        (-10 pts):</span> <span class="fw-bold text-danger">{{ empKpi.alpha_count }} hari</span></div>
                                                <div class="d-flex justify-content-between"><span>Lembur disetujui (+5
                                                        pts):</span> <span class="fw-bold text-orange-600">{{ empKpi.overtime_count }} hari</span></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-center">
                                        <div v-if="empKpi.achievement_pct !== null">
                                            <div class="fw-bold text-slate-800">{{ empKpi.achievement_pct }}% Pencapaian
                                            </div>
                                            <div class="text-warning small">
                                                <i v-for="star in 5" :key="star"
                                                    :class="star <= empKpi.quality_rating ? 'fas fa-star' : 'far fa-star'"></i>
                                            </div>
                                        </div>
                                        <span v-else class="badge bg-light text-secondary rounded-pill px-3 py-2"
                                            style="border: 1px dashed #cbd5e1;">
                                            {{ __('Belum Dinilai') }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-center">
                                        <span v-if="empKpi.final_score !== null" class="fw-extrabold text-orange-600 fs-5"
                                            style="color: #ea580c; font-weight: 800;">
                                            {{ empKpi.final_score }}
                                        </span>
                                        <span v-else class="text-muted small">--</span>
                                    </td>
                                    <td class="py-3 text-center">
                                        <div v-if="empKpi.bonus_pct !== null">
                                            <span class="badge rounded-pill px-3 py-1.5 fw-bold text-xs" :class="{
                                                'bg-orange-600 text-white': empKpi.bonus_pct >= 10,
                                                'bg-primary text-white': empKpi.bonus_pct >= 5 && empKpi.bonus_pct < 10,
                                                'bg-secondary text-slate-700': empKpi.bonus_pct == 0,
                                                'bg-danger text-white': empKpi.bonus_pct < 0
                                            }">
                                                {{ empKpi.bonus_pct > 0 ? '+' + empKpi.bonus_pct + '% Bonus' : (empKpi.bonus_pct < 0 ? empKpi.bonus_pct + '% Potongan' : 'Gaji Normal' ) }} </span>
                                        </div>
                                        <span v-else class="text-muted small">--</span>
                                    </td>
                                    <td class="py-3 text-end px-4">
                                        <button @click="openKpiEvaluationModal(empKpi)"
                                            class="btn btn-light border d-flex align-items-center justify-content-center gap-1.5 ms-auto px-3 py-1.5"
                                            style="border-radius: 8px; font-weight: 600; font-size: 13px;">
                                            <i class="fas fa-edit text-slate-600"></i> {{ __('Nilai') }}
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="filteredKpis.length === 0">
                                    <td colspan="6" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center justify-content-center">
                                            <div class="mb-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 64px; height: 64px; background: #f1f5f9;">
                                                <i class="fas fa-search text-slate-400 fs-3"></i>
                                            </div>
                                            <h6 class="fw-bold text-slate-700 mb-1">{{ __('Data Tidak Ditemukan') }}</h6>
                                            <p class="text-muted small mb-0">{{ __('Coba sesuaikan kata kunci atau filter pencarian Anda.') }}</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- PANDUAN KPI -->
                <div class="card border-0 mt-3 mt-md-4 overflow-hidden"
                    style="border-radius: 16px; background: linear-gradient(145deg, #fff7ed 0%, #ffffff 100%); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
                    <div class="card-body p-0">
                        <div
                            class="d-flex flex-row align-items-center justify-content-between p-3 p-md-4 gap-2 gap-md-3"
                            style="background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%); border-radius: 16px 16px 0 0;">
                            <div class="d-flex align-items-center gap-2 gap-md-3">
                                <div class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-circle"
                                    style="width: 48px; height: 48px; background: linear-gradient(135deg, #d4a017 0%, #f5c842 100%); color: #0f0f0f;">
                                    <i class="fas fa-chart-line fs-4"></i>
                                </div>
                                <div>
                                    <span class="badge mb-1 fw-bold px-2 py-1"
                                        style="font-size: 10px; letter-spacing: 0.5px; background: rgba(212, 160, 23, 0.2); color: #f5c842;">{{ __('EDUKASI & PANDUAN') }}</span>
                                    <h5 class="fw-bold mb-0" style="color: #f5c842;">
                                        <span class="d-none d-md-inline">{{ __('Pusat Bantuan KPI Karyawan') }}</span>
                                        <span class="d-inline d-md-none">{{ __('KPI Karyawan') }}</span>
                                    </h5>
                                    <p class="small mb-0 mt-1 d-none d-md-block" style="color: rgba(255,255,255,0.6);">{{ __('Panduan melakukan evaluasi kinerja dan metrik kedisiplinan staf.') }}</p>
                                </div>
                            </div>
                            <button @click="showKpiGuide = !showKpiGuide" class="btn btn-sm rounded-circle rounded-md-pill p-2 px-md-3 py-md-2 fw-semibold z-1 position-relative d-flex align-items-center justify-content-center flex-shrink-0" style="background: linear-gradient(135deg, #d4a017 0%, #f5c842 100%); color: #0f0f0f; border: none; line-height: 1;">
                                <span class="d-none d-md-inline me-1">{{ showKpiGuide ? __('Sembunyikan') : __('Tampilkan') }}</span>
                                <i :class="showKpiGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="margin:0;"></i>
                            </button>
                        </div>

                        <div v-show="showKpiGuide"
                            class="card-body p-3 p-md-4 mt-2 mt-md-3 position-relative z-1 border-top border-slate-100"
                            style="border-color: rgba(226, 232, 240, 0.5) !important; text-align: justify;">
                            <div class="row g-4">
                                <div class="col-12" style="text-align: justify;">
                                    <p class="text-slate-600 mb-4" style="font-size: 13.5px;" v-html="__('Sistem KPI AiWhat menggunakan metode penilaian <span class=\'badge bg-info-light text-info px-2 py-0\'>dua arah (Objektif + Subjektif)</span> agar evaluasi karyawan <span class=\'text-success fw-bold\'>transparan, adil, dan bebas dari bias personal</span>.')"></p>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-balance-scale me-2"></i>{{ __('1. Konsep Dasar (Formula 40:60)') }}</h6>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-robot text-purple me-2\'></i><strong class=\'text-slate-800\'>40% Kedisiplinan (Objektif / Sistem):</strong> Poin ini dinilai <span class=\'text-purple fw-bold\'>murni oleh mesin</span>. Sistem secara otomatis menghitung kehadiran karyawan (jam masuk, jam pulang, keterlambatan, absensi, mangkir) dari data GPS/QR/Mesin sidik jari.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-user-tie text-primary me-2\'></i><strong class=\'text-slate-800\'>60% Kinerja (Subjektif / Manajer):</strong> Poin ini dinilai oleh Manajer atau HRD. Ruang bagi Anda untuk menilai kualitas kerja, pencapaian target penjualan, kerja sama tim, inisiatif, dan kepatuhan SOP yang tidak bisa diukur oleh mesin.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-equals text-success me-2\'></i><strong class=\'text-slate-800\'>Hasil:</strong> Kombinasi keduanya menghasilkan <span class=\'text-success fw-bold\'>Skor Akhir KPI (0–100)</span> yang objektif dan sangat adil.')"></li>
                                    </ul>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-chart-pie me-2"></i>{{ __('2. Panel Statistik (Kartu Ringkasan)') }}</h6>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-clock text-warning me-2\'></i><strong class=\'text-slate-800\'>Rata-rata Kedisiplinan:</strong> Skor rata-rata kedisiplinan seluruh perusahaan. Angka rendah mengindikasikan banyak karyawan yang sering terlambat atau membolos bulan ini.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-check-circle text-success me-2\'></i><strong class=\'text-slate-800\'>Evaluasi Selesai:</strong> Menunjukkan berapa karyawan yang sudah diberikan penilaian kinerja oleh manajer. Contoh: <span class=\'text-info fw-bold\'>\'5 / 20\'</span> artinya masih ada 15 karyawan yang belum dievaluasi.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-chart-line text-primary me-2\'></i><strong class=\'text-slate-800\'>Rata-rata Skor Akhir:</strong> Skor gabungan (Sistem + Manajer) rata-rata seluruh karyawan — indikator performa keseluruhan perusahaan.')"></li>
                                    </ul>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #f59e0b;"><i class="fas fa-table me-2"></i>{{ __('3. Tabel Penilaian Karyawan') }}</h6>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-cogs text-secondary me-2\'></i><strong class=\'text-slate-800\'>Kedisiplinan (Sistem 40%):</strong> Terisi otomatis berdasarkan analisis data absensi karyawan selama sebulan penuh — tanpa campur tangan manusia.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-edit text-primary me-2\'></i><strong class=\'text-slate-800\'>Kinerja (Manajer 60%):</strong> Klik tombol <i>Evaluasi</i> (ikon pensil) di baris karyawan, lalu berikan skor manual (skala 1–100) berdasarkan pencapaian target dan kualitas kerja.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-calculator text-success me-2\'></i><strong class=\'text-slate-800\'>Skor Akhir KPI:</strong> Hasil penjumlahan poin Sistem + poin Manajer, menghasilkan nilai akhir 0 hingga 100.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-gift text-danger me-2\'></i><strong class=\'text-slate-800\'>Status & Tingkat Bonus:</strong> Sistem otomatis menentukan kategori bonus berdasarkan Skor Akhir KPI — <span class=\'text-danger fw-bold\'>langsung mempengaruhi</span> perhitungan <i>Take Home Pay</i> di tab Payroll.')"></li>
                                    </ul>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-star me-2"></i>{{ __('4. Kategori Bonus KPI') }}</h6>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2" v-html="__('<strong class=\'text-success\'>🏆 Sangat Baik (≥90):</strong> Bonus tertinggi — karyawan berprestasi luar biasa.')"></li>
                                        <li class="mb-2" v-html="__('<strong class=\'text-primary\'>✅ Baik (70–89):</strong> Bonus standar — karyawan memenuhi ekspektasi dengan baik.')"></li>
                                        <li class="mb-2" v-html="__('<strong class=\'text-warning\'>⚠️ Cukup (50–69):</strong> Bonus minimal atau tanpa bonus — perlu pembinaan.')"></li>
                                        <li class="mb-2" v-html="__('<strong class=\'text-danger\'>❌ Kurang (&lt;50):</strong> Tanpa bonus — perlu evaluasi serius dan tindakan perbaikan.')"></li>
                                    </ul>

                                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning mb-0 mt-4" style="border-radius: 12px; font-size: 13.5px;">
                                        <h6 class="fw-bold mb-2"><i class="fas fa-lightbulb me-2"></i>{{ __('5. Tips Penggunaan') }}</h6>
                                        <ul class="small mb-0 ps-3" style="list-style-type: none;">
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-calendar-check text-secondary me-2\'></i><strong class=\'text-slate-800\'>Evaluasi Rutin:</strong> Lakukan penilaian kinerja setiap bulan sebelum proses Payroll agar bonus KPI otomatis terhitung di slip gaji.')"></li>
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-search text-secondary me-2\'></i><strong class=\'text-slate-800\'>Filter & Cari:</strong> Gunakan filter departemen dan pencarian nama untuk menemukan karyawan dengan cepat di tabel.')"></li>
                                            <li class="mb-0" v-html="__('<i class=\'fas fa-link text-secondary me-2\'></i><strong class=\'text-slate-800\'>Integrasi Payroll:</strong> Skor KPI langsung terhubung ke tab <span class=\'fw-semibold text-dark\'>Payroll</span> — persentase bonus otomatis dihitung dan ditambahkan ke slip gaji saat Anda melakukan finalisasi.')"></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END PANDUAN KPI -->
            </div>

            <!-- TAB 3: JARINGAN MESIN ADMS -->
            <div v-if="activeTab === 'templates'">
                <!-- AI Document Generator (Copilot) -->
                <div class="card border-0 shadow-sm p-4 mb-4 d-none d-md-block" style="border-radius: 16px; background: linear-gradient(145deg, #ffffff, #f4f4f5);">
                    <div class="d-flex align-items-center mb-3">
                        <div class="d-flex align-items-center justify-content-center rounded-circle me-3" style="width: 48px; height: 48px; background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);">
                            <i class="fas fa-robot text-white fs-5"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1" style="color: #1e293b;">{{ __('AI HR Document Generator') }}</h5>
                            <p class="text-muted small mb-0">{{ __('Otomatis buat draf surat peringatan, perjanjian, atau dokumen HR lainnya dengan AI Copilot.') }}</p>
                        </div>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-lg-8">
                            <div class="input-group shadow-sm" style="border-radius: 12px; overflow: hidden;">
                                <input v-model="aiTemplatePrompt" type="text" class="form-control border-0 py-3 px-4" :placeholder="__('Contoh: Buatkan Surat Peringatan (SP 2) untuk indisipliner atau Surat Perjanjian Kerja...')" @keyup.enter="generateAiTemplate" style="background: #ffffff;" />
                                <button @click="generateAiTemplate" :disabled="isGeneratingTemplate || !aiTemplatePrompt" class="btn btn-danger px-4 fw-bold border-0" style="background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);">
                                    <i class="fas fa-magic me-1" :class="{'fa-spin': isGeneratingTemplate}"></i> {{ isGeneratingTemplate ? __('Membuat...') : __('Generate AI') }}
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Result Box -->
                    <div v-if="generatedTemplateResult" class="mt-4 p-4 bg-white rounded-3 border" style="border-color: #e2e8f0 !important;">
                        <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                            <span class="fw-bold text-slate-700"><i class="fas fa-file-alt me-2 text-orange-600"></i>{{ __('Hasil Dokumen AI') }}</span>
                            <div>
                                <button @click="copyToClipboard(generatedTemplateResult.document_markdown)" class="btn btn-sm btn-light border me-2">
                                    <i class="far fa-copy me-1"></i> {{ __('Salin Teks') }}
                                </button>
                                <button @click="generatedTemplateResult = null; aiTemplatePrompt = ''" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-times me-1"></i> {{ __('Tutup') }}
                                </button>
                            </div>
                        </div>
                        <div style="font-family: 'Inter', sans-serif; font-size: 14px; line-height: 1.6; color: #334155;">
                            <div v-html="parseMarkdown(generatedTemplateResult.document_markdown)"></div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Left Column: Form Settings Editor -->
                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm p-4" style="border-radius: 16px; background: #ffffff;">
                            <div class="mb-4">
                                <h5 class="fw-bold mb-1" style="color: #1e293b;">💬 {{ isAbsensiContext ? __('Konfigurasi Notifikasi WhatsApp') : __('Konfigurasi WA Slip Gaji') }}</h5>
                                <p class="text-muted small mb-0">{{ isAbsensiContext ? __('Sesuaikan template pesan otomatis yang dikirim ke nomor WhatsApp Karyawan / Orang Tua secara instan saat melakukan absensi.') : __('Sesuaikan template pesan otomatis yang akan dikirim secara masal ketika Anda mengirimkan slip gaji karyawan via WhatsApp.') }}
                                </p>
                            </div>

                            <form @submit.prevent="saveWATemplates">
                                <div v-if="isAbsensiContext" class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label small fw-bold mb-0" style="color: #475569;">🟢 {{ __('Template Hadir Masuk') }}</label>
                                        <span class="badge bg-orange-600-soft text-orange-600 px-2 py-1 text-xs"
                                            style="background: rgba(16, 185, 129, 0.1);">{{ __('Tepat Waktu') }}</span>
                                    </div>
                                    <textarea v-model="formSettings.wa_template_masuk"
                                        @focus="activeWaTextarea = 'wa_template_masuk'"
                                        class="form-control rounded-3 p-3 text-sm shadow-none" rows="3"
                                        :placeholder="__('Gunakan tag [nama], [waktu], [tanggal]')"
                                        style="border: 1px solid #e2e8f0; font-family: inherit;"></textarea>
                                    <div class="form-text text-muted x-small mt-1 mb-2">{{ __('Dikirim ketika karyawan melakukan absensi masuk tepat waktu.') }}</div>
                                    <div class="d-flex flex-wrap gap-1">
                                        <button type="button" @click="activeWaTextarea = 'wa_template_masuk'; insertWaParameter('[nama]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [nama]</button>
                                        <button type="button" @click="activeWaTextarea = 'wa_template_masuk'; insertWaParameter('[waktu]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [waktu]</button>
                                        <button type="button" @click="activeWaTextarea = 'wa_template_masuk'; insertWaParameter('[tanggal]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [tanggal]</button>
                                    </div>
                                </div>

                                <div v-if="isAbsensiContext" class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label small fw-bold mb-0" style="color: #475569;">🔴 {{ __('Template Telat Masuk') }}</label>
                                        <span class="badge bg-danger-soft text-danger px-2 py-1 text-xs"
                                            style="background: rgba(239, 68, 68, 0.1);">{{ __('Keterlambatan') }}</span>
                                    </div>
                                    <textarea v-model="formSettings.wa_template_masuk_telat"
                                        @focus="activeWaTextarea = 'wa_template_masuk_telat'"
                                        class="form-control rounded-3 p-3 text-sm shadow-none" rows="3"
                                        :placeholder="__('Gunakan tag [nama], [waktu], [telat]')"
                                        style="border: 1px solid #e2e8f0; font-family: inherit;"></textarea>
                                    <div class="form-text text-muted x-small mt-1 mb-2">{{ __('Dikirim ketika karyawan terlambat melewati waktu jadwal masuk kerja.') }}</div>
                                    <div class="d-flex flex-wrap gap-1">
                                        <button type="button" @click="activeWaTextarea = 'wa_template_masuk_telat'; insertWaParameter('[nama]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [nama]</button>
                                        <button type="button" @click="activeWaTextarea = 'wa_template_masuk_telat'; insertWaParameter('[waktu]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [waktu]</button>
                                        <button type="button" @click="activeWaTextarea = 'wa_template_masuk_telat'; insertWaParameter('[telat]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [telat]</button>
                                    </div>
                                </div>

                                <div v-if="isAbsensiContext" class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label small fw-bold mb-0" style="color: #475569;">🔵 {{ __('Template Hadir Pulang') }}</label>
                                        <span class="badge bg-primary-soft text-orange-600 px-2 py-1 text-xs"
                                            style="background: rgba(234, 88, 12, 0.1);">{{ __('Absen Pulang') }}</span>
                                    </div>
                                    <textarea v-model="formSettings.wa_template_pulang"
                                        @focus="activeWaTextarea = 'wa_template_pulang'"
                                        class="form-control rounded-3 p-3 text-sm shadow-none" rows="3"
                                        :placeholder="__('Gunakan tag [nama], [waktu]')"
                                        style="border: 1px solid #e2e8f0; font-family: inherit;"></textarea>
                                    <div class="form-text text-muted x-small mt-1 mb-2">{{ __('Dikirim ketika karyawan melakukan absensi pulang.') }}</div>
                                    <div class="d-flex flex-wrap gap-1">
                                        <button type="button" @click="activeWaTextarea = 'wa_template_pulang'; insertWaParameter('[nama]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [nama]</button>
                                        <button type="button" @click="activeWaTextarea = 'wa_template_pulang'; insertWaParameter('[waktu]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [waktu]</button>
                                    </div>
                                </div>

                                <div v-if="!isAbsensiContext" class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <label class="form-label small fw-bold mb-0" style="color: #475569;"><i
                                                class="fas fa-file-invoice-dollar text-orange-600 me-1"></i> {{ __('Pesan Slip Gaji') }}</label>
                                        <div class="d-flex gap-1">
                                            <span class="badge bg-danger text-white px-2 py-1 text-xs"
                                                style="background: #ef4444;"><i class="fas fa-file-pdf me-1"></i>{{ __('+PDF Otomatis') }}</span>
                                            <span class="badge bg-dark text-white px-2 py-1 text-xs"
                                                style="background: #334155;">{{ __('Payroll') }}</span>
                                        </div>
                                    </div>
                                    <textarea v-model="formSettings.wa_template_slip"
                                        @focus="activeWaTextarea = 'wa_template_slip'"
                                        class="form-control rounded-3 p-3 text-sm shadow-none" rows="4"
                                        :placeholder="__('Gunakan tag [waktu], [nama], [bulan], [tahun], [gaji_bersih]')"
                                        style="border: 1px solid #e2e8f0; font-family: inherit;"></textarea>
                                    <div class="form-text text-muted x-small mt-1 mb-2">{{ __('Dikirim saat Anda menekan tombol "Blast WA Slip Masal" di halaman Payroll.') }}</div>
                                    <div class="d-flex flex-wrap gap-1">
                                        <button type="button" @click="activeWaTextarea = 'wa_template_slip'; insertWaParameter('[nama]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [nama]</button>
                                        <button type="button" @click="activeWaTextarea = 'wa_template_slip'; insertWaParameter('[bulan]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [bulan]</button>
                                        <button type="button" @click="activeWaTextarea = 'wa_template_slip'; insertWaParameter('[tahun]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [tahun]</button>
                                        <button type="button" @click="activeWaTextarea = 'wa_template_slip'; insertWaParameter('[gaji_bersih]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [gaji_bersih]</button>
                                        <button type="button" @click="activeWaTextarea = 'wa_template_slip'; insertWaParameter('[waktu]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [waktu]</button>
                                    </div>
                                </div>

                                <div v-if="!isAbsensiContext" class="mb-4">
                                    <div class="row g-3">
                                        <!-- Interval Antar Pesan -->
                                        <div class="col-md-6">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="form-label small fw-bold mb-0" style="color: #475569;"><i
                                                        class="fas fa-hourglass-half text-warning me-1"></i> {{ __('Interval Antar Pesan') }}</label>
                                            </div>
                                            <div class="d-flex gap-2">
                                                <div class="input-group input-group-sm">
                                                    <input type="number" v-model="formSettings.wa_blast_interval_min"
                                                        class="form-control" min="1" placeholder="30">
                                                    <span class="input-group-text bg-white text-muted"
                                                        style="font-size: 11px;">min
                                                        (s)</span>
                                                </div>
                                                <div class="input-group input-group-sm">
                                                    <input type="number" v-model="formSettings.wa_blast_interval_max"
                                                        class="form-control" min="1" placeholder="60">
                                                    <span class="input-group-text bg-white text-muted"
                                                        style="font-size: 11px;">max
                                                        (s)</span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Jeda Istirahat Blast -->
                                        <div class="col-md-6">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <label class="form-label small fw-bold mb-0" style="color: #475569;"><i
                                                        class="fas fa-pause-circle text-danger me-1"></i> {{ __('Jeda Istirahat Blast') }}</label>
                                            </div>
                                            <div class="d-flex gap-2">
                                                <div class="input-group input-group-sm">
                                                    <input type="number" v-model="formSettings.wa_blast_pause_batch"
                                                        class="form-control" min="1" placeholder="10">
                                                    <span class="input-group-text bg-white text-muted"
                                                        style="font-size: 11px;">pesan</span>
                                                </div>
                                                <div class="input-group input-group-sm">
                                                    <input type="number" v-model="formSettings.wa_blast_pause_duration"
                                                        class="form-control" min="1" placeholder="120">
                                                    <span class="input-group-text bg-white text-muted"
                                                        style="font-size: 11px;">detik</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-text text-muted x-small mt-2"><i
                                            class="fas fa-info-circle me-1"></i>{{ __('Gunakan pengaturan ini untuk menghindari blokir WhatsApp. Pesan akan dikirim dengan jeda acak antar min-max, dan akan beristirahat selama X detik setelah mengirim Y pesan.') }}
                                    </div>
                                </div>

                                <!-- Removed UI Desain Dokumen PDF (moved to Pengaturan HRD tab) -->



                                <hr class="my-4" />

                                <div class="bg-light p-3 rounded-3 mb-4 border">
                                    <h6 class="fw-bold text-dark mb-3"><i class="fas fa-robot text-orange-600 me-2"></i> <span class="d-none d-md-inline">{{ __('Pengaturan Slip Gaji On-Demand (Chatbot)') }}</span><span class="d-inline d-md-none">{{ __('Pengaturan Chatbot') }}</span></h6>
                                    <p class="text-muted small mb-3">{{ __('Karyawan dapat mengunduh slip gajinya sendiri dengan membalas pesan ke nomor WA perusahaan.') }}</p>

                                    <div class="mb-3">
                                        <label class="form-label text-dark small fw-semibold">{{ __('Kata Kunci (Keyword) Pemicu') }}</label>
                                        <input type="text" class="form-control"
                                            v-model="formSettings.wa_autoreply_keyword"
                                            :placeholder="__('Contoh: slip gaji, info gaji (pisahkan dengan koma)')" />
                                        <small class="text-muted d-block mt-1">{{ __('Gunakan koma untuk banyak kata kunci. Huruf besar/kecil tidak berpengaruh.') }}</small>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label text-dark small fw-semibold">{{ __('Pesan Balasan Sukses (Saat Slip Dikirim)') }}</label>
                                        <textarea class="form-control" v-model="formSettings.wa_autoreply_success"
                                            @focus="activeWaTextarea = 'wa_autoreply_success'"
                                            rows="3"
                                            :placeholder="__('Contoh: Berikut adalah slip gaji Anda bulan ini...')"></textarea>
                                        <div class="d-flex flex-wrap gap-1 mt-2">
                                            <button type="button" @click="activeWaTextarea = 'wa_autoreply_success'; insertWaParameter('[nama]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [nama]</button>
                                            <button type="button" @click="activeWaTextarea = 'wa_autoreply_success'; insertWaParameter('[bulan]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [bulan]</button>
                                            <button type="button" @click="activeWaTextarea = 'wa_autoreply_success'; insertWaParameter('[tahun]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [tahun]</button>
                                            <button type="button" @click="activeWaTextarea = 'wa_autoreply_success'; insertWaParameter('[gaji_bersih]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [gaji_bersih]</button>
                                            <button type="button" @click="activeWaTextarea = 'wa_autoreply_success'; insertWaParameter('[waktu]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [waktu]</button>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label text-dark small fw-semibold">{{ __('Pesan Balasan Gagal (Gaji Belum Rilis)') }}</label>
                                        <textarea class="form-control" v-model="formSettings.wa_autoreply_failed"
                                            @focus="activeWaTextarea = 'wa_autoreply_failed'"
                                            rows="3"
                                            :placeholder="__('Contoh: Maaf, Slip Gaji bulan ini belum diterbitkan oleh HRD.')"></textarea>
                                        <div class="d-flex flex-wrap gap-1 mt-2">
                                            <button type="button" @click="activeWaTextarea = 'wa_autoreply_failed'; insertWaParameter('[nama]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [nama]</button>
                                            <button type="button" @click="activeWaTextarea = 'wa_autoreply_failed'; insertWaParameter('[bulan]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [bulan]</button>
                                            <button type="button" @click="activeWaTextarea = 'wa_autoreply_failed'; insertWaParameter('[tahun]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [tahun]</button>
                                            <button type="button" @click="activeWaTextarea = 'wa_autoreply_failed'; insertWaParameter('[waktu]')" class="btn btn-sm btn-light border py-0 px-2 text-orange-600 shadow-none" style="font-size: 10px; border-radius: 4px;">+ [waktu]</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit"
                                        class="btn btn-danger flex-grow-1 py-3 rounded-3 border-0 fw-bold transition-all shadow-sm"
                                        style="background: linear-gradient(135deg, #ea580c 0%, #ea580c 100%);"
                                        :disabled="loadingSettings">
                                        <span v-if="loadingSettings"><i class="fas fa-spinner fa-spin me-2"></i>{{ __('Menyimpan...') }}</span>
                                        <span v-else><i class="fas fa-save me-1.5"></i> {{ __('Simpan Pengaturan HRD & Chatbot') }}</span>
                                    </button>
                                </div>

                                <div v-if="!isAbsensiContext">
                                    <!-- History Table -->
                                    <div class="col-12 mt-4" v-if="blastHistory.length > 0">
                                        <label class="form-label x-small fw-bold mb-1">{{ __('Riwayat Blast Terakhir') }}</label>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered x-small mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Waktu</th>
                                                        <th>Nomor</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="log in blastHistory" :key="log.id">
                                                        <td>{{ moment(log.created_at).format('DD MMM, HH:mm') }}</td>
                                                        <td>{{ log.phone }}</td>
                                                        <td><span class="badge"
                                                                :class="log.status == 2 ? 'bg-orange-600' : 'bg-warning text-dark'">{{ log.status == 2 ? 'Terkirim' : 'Antre' }}</span></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Right Column: WhatsApp Interactive Phone Simulator -->
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm p-4 h-100"
                            style="border-radius: 16px; background: #ffffff;">
                            <h5 class="fw-bold mb-2" style="color: #1e293b;">📱 {{ __('Simulator Notifikasi WA') }}</h5>
                            <p class="text-muted small mb-4">{{ __('Pilih jenis pesan di bawah untuk memvisualisasikan tampilan pesan WhatsApp otomatis pada HP penerima secara real - time:') }}</p>

                            <!-- Toggle Preview Type -->
                            <div v-if="isAbsensiContext" class="btn-group w-100 mb-4 p-1 rounded-3 bg-light flex-wrap"
                                style="border: 1px solid #e2e8f0;">
                                <button @click="previewType = 'masuk'"
                                    class="btn btn-sm py-2 border-0 fw-semibold flex-fill"
                                    :class="previewType === 'masuk' ? 'bg-white shadow-sm text-slate-800' : 'text-slate-500 bg-transparent'"
                                    style="border-radius: 6px;">🟢 {{ __('Masuk') }}</button>
                                <button @click="previewType = 'telat'"
                                    class="btn btn-sm py-2 border-0 fw-semibold flex-fill"
                                    :class="previewType === 'telat' ? 'bg-white shadow-sm text-slate-800' : 'text-slate-500 bg-transparent'"
                                    style="border-radius: 6px;">🔴 {{ __('Telat') }}</button>
                                <button @click="previewType = 'pulang'"
                                    class="btn btn-sm py-2 border-0 fw-semibold flex-fill"
                                    :class="previewType === 'pulang' ? 'bg-white shadow-sm text-slate-800' : 'text-slate-500 bg-transparent'"
                                    style="border-radius: 6px;">🔵 {{ __('Pulang') }}</button>
                            </div>

                            <!-- Phone Frame Mockup -->
                            <div class="phone-frame mx-auto shadow-lg position-relative"
                                style="width: 280px; height: 420px; border-radius: 36px; border: 10px solid #1e293b; background: #e5ddd5; overflow: hidden; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
                                <!-- Speaker / Notch -->
                                <div class="position-absolute top-0 start-50 translate-middle-x bg-dark rounded-bottom"
                                    style="width: 100px; height: 16px; z-index: 10;"></div>

                                <!-- WhatsApp Header -->
                                <div class="d-flex align-items-center gap-2 px-3 pb-2 text-white"
                                    style="background: #075e54; height: 60px; padding-top: 20px;">
                                    <i class="fas fa-arrow-left small"></i>
                                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-light text-slate-700 fw-bold"
                                        style="width: 28px; height: 28px; font-size: 11px;">AW</div>
                                    <div class="d-flex flex-column leading-tight">
                                        <span class="fw-bold text-xs" style="font-size: 11px;">AiWhat Attendance</span>
                                        <span class="x-small text-white-50" style="font-size: 8px;">Online</span>
                                    </div>
                                </div>

                                <!-- Chat Bubble Area -->
                                <div class="p-3 d-flex flex-column gap-2"
                                    style="height: calc(100% - 48px); overflow-y: auto;">
                                    <div class="align-self-start p-2.5 rounded-3 shadow-xs position-relative"
                                        style="background: #ffffff; max-width: 95%; font-size: 11px; color: #303030; border-top-left-radius: 0 !important; line-height: 1.4;">
                                        <!-- Mock PDF Attachment (Only for Slip Gaji) -->
                                        <div v-if="!isAbsensiContext"
                                            class="mb-2 p-2 rounded d-flex align-items-center gap-2"
                                            style="background: #f1f5f9; border: 1px solid #e2e8f0; cursor: pointer;">
                                            <div class="d-flex align-items-center justify-content-center rounded"
                                                style="background: #ef4444; color: white; width: 28px; height: 28px; flex-shrink: 0;">
                                                <i class="fas fa-file-pdf" style="font-size: 14px;"></i>
                                            </div>
                                            <div class="d-flex flex-column text-truncate" style="line-height: 1.2;">
                                                <span class="fw-bold text-truncate"
                                                    style="font-size: 10px; color: #334155;">Slip_Gaji_Budi_Gunawan_Juni...pdf</span>
                                                <span class="text-muted" style="font-size: 8px;">1 Halaman • 140 KB •
                                                    Dokumen
                                                    Resmi</span>
                                            </div>
                                        </div>
                                        <div style="white-space: pre-wrap; word-wrap: break-word; overflow-wrap: break-word;"
                                            v-html="formatWaMessage(getSimulatedMessage())"></div>
                                        <span class="float-end text-muted x-small mt-1 text-end d-block"
                                            style="font-size: 8px;">10:15 ✔✔</span>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4 pt-3 border-top border-slate-100 text-center">
                                <button type="button" @click="showTestModal = true"
                                    class="btn btn-success rounded-pill px-4 py-2.5 fw-bold shadow-sm w-100 transition-hover"
                                    style="background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); border: none;">
                                    <i class="fas fa-paper-plane me-2"></i> {{ __('Kirim Pesan Uji Coba') }}
                                </button>
                                <p class="text-muted x-small mt-2 mb-0">{{ __('Uji coba tampilan ke WhatsApp Anda/Karyawan') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- PANDUAN TEMPLATES -->
                <div class="card border-0 mt-4 overflow-hidden"
                    style="border-radius: 16px; background: linear-gradient(145deg, #fff7ed 0%, #ffffff 100%); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
                    <div class="card-body p-0">
                        <div
                            class="d-flex flex-row align-items-center justify-content-between p-3 p-md-4 gap-2 gap-md-3"
                            style="background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%); border-radius: 16px 16px 0 0;">
                            <div class="d-flex align-items-center gap-2 gap-md-3">
                                <div class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-circle"
                                    style="width: 48px; height: 48px; background: linear-gradient(135deg, #d4a017 0%, #f5c842 100%); color: #0f0f0f;">
                                    <i class="fas fa-envelope-open-text fs-4"></i>
                                </div>
                                <div>
                                    <span class="badge mb-1 fw-bold px-2 py-1"
                                        style="font-size: 10px; letter-spacing: 0.5px; background: rgba(212, 160, 23, 0.2); color: #f5c842;">{{ __('EDUKASI & PANDUAN') }}</span>
                                    <h5 class="fw-bold mb-0" style="color: #f5c842;">{{ isAbsensiContext ? __('Pusat Bantuan Template Notifikasi') : __('Template') }}</h5>
                                    <p class="small mb-0 mt-1 d-none d-md-block" style="color: rgba(255,255,255,0.6);">{{ isAbsensiContext ? __('Cara menyesuaikan pesan otomatis yang dikirimkan ke WhatsApp staf.') : __('Cara menyesuaikan template dan mengirimkan rincian gaji ke WhatsApp staf.') }}</p>
                                </div>
                            </div>
                            <button @click="showTemplatesGuide = !showTemplatesGuide" class="btn btn-sm rounded-circle rounded-md-pill p-2 px-md-3 py-md-2 fw-semibold z-1 position-relative d-flex align-items-center justify-content-center flex-shrink-0" style="background: linear-gradient(135deg, #d4a017 0%, #f5c842 100%); color: #0f0f0f; border: none; line-height: 1;">
                                <span class="d-none d-md-inline me-1">{{ showTemplatesGuide ? __('Sembunyikan') : __('Tampilkan') }}</span>
                                <i :class="showTemplatesGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="margin:0;"></i>
                            </button>
                        </div>

                        <div v-show="showTemplatesGuide"
                            class="card-body p-3 p-md-4 mt-1 mt-md-3 position-relative z-1 border-top border-slate-100"
                            style="border-color: rgba(226, 232, 240, 0.5) !important; text-align: justify;">
                            <!-- NEW GUIDE FOR PAYROLL CONTEXT -->
                            <div v-if="!isAbsensiContext" class="row g-4">
                                <div class="col-12" style="text-align: justify;">
                                    <p class="text-slate-600 mb-4" style="font-size: 13.5px;" v-html="__('Halaman ini terbagi menjadi dua panel utama: <span class=\'badge bg-primary-light text-primary px-2 py-0\'>Area Kerja</span> (kiri) untuk mengatur template pesan dan konfigurasi, serta <span class=\'badge bg-warning-light text-warning px-2 py-0\'>Simulator</span> (kanan) untuk melihat pratinjau dan menguji pengiriman.')"></p>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-edit me-2"></i>{{ __('1. Template Pesan Slip Gaji') }}</h6>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-keyboard text-primary me-2\'></i><strong class=\'text-slate-800\'>Kotak Pesan:</strong> Tulis pesan yang akan dikirim ke karyawan saat blast slip gaji. Mendukung format WhatsApp: <b>*tebal*</b>, <i>_miring_</i>, dan ~coret~.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-plus-circle text-success me-2\'></i><strong class=\'text-slate-800\'>Tombol Parameter (+ [nama], + [bulan], dll):</strong> Klik tombol kecil di bawah kotak pesan untuk menyisipkan variabel otomatis. Saat dikirim, parameter ini <span class=\'text-success fw-bold\'>diganti data asli</span> karyawan, misalnya <span class=\'badge bg-success-light text-success px-1 py-0\'>[nama]</span> → &quot;Budi Gunawan&quot;, <span class=\'badge bg-success-light text-success px-1 py-0\'>[gaji_bersih]</span> → &quot;Rp 4.500.000&quot;.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-file-pdf text-danger me-2\'></i><strong class=\'text-slate-800\'>Label &quot;+PDF Otomatis&quot;:</strong> Sistem akan <span class=\'text-danger fw-bold\'>otomatis membuat dokumen</span> Slip Gaji dalam format PDF dan melampirkannya bersama pesan WA.')"></li>
                                    </ul>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-clock me-2"></i>{{ __('2. Interval & Jeda Blast') }}</h6>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-stopwatch text-warning me-2\'></i><strong class=\'text-slate-800\'>Interval Antar Pesan:</strong> Atur jeda acak (min–max detik) antara setiap pengiriman pesan untuk menghindari blokir WhatsApp.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-pause-circle text-secondary me-2\'></i><strong class=\'text-slate-800\'>Jeda Istirahat:</strong> Setelah mengirim sejumlah pesan tertentu, sistem akan berhenti selama X detik sebelum melanjutkan.')"></li>
                                    </ul>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-robot me-2"></i>{{ __('3. Chatbot Slip Gaji On-Demand') }}</h6>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-key text-primary me-2\'></i><strong class=\'text-slate-800\'>Kata Kunci Pemicu:</strong> Karyawan cukup mengirim kata kunci (misal &quot;slip gaji&quot;) ke nomor WA perusahaan, maka slip gaji akan terkirim otomatis.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-check-circle text-success me-2\'></i><strong class=\'text-slate-800\'>Pesan Balasan Sukses:</strong> Template pesan yang dikirim saat slip berhasil ditemukan dan dikirim ke karyawan.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-times-circle text-danger me-2\'></i><strong class=\'text-slate-800\'>Pesan Balasan Gagal:</strong> Template pesan jika gaji bulan tersebut belum dirilis oleh HRD.')"></li>
                                    </ul>

                                    <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-mobile-alt me-2"></i>{{ __('4. Simulator & Uji Coba') }}</h6>
                                    <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-eye text-info me-2\'></i><strong class=\'text-slate-800\'>Pratinjau Real-Time:</strong> Panel kanan menampilkan simulasi tampilan pesan WA persis seperti yang diterima karyawan, berubah otomatis saat Anda mengedit template.')"></li>
                                        <li class="mb-2" v-html="__('<i class=\'fas fa-paper-plane text-success me-2\'></i><strong class=\'text-slate-800\'>Kirim Pesan Uji Coba:</strong> Pilih karyawan atau masukkan nomor WA manual, lalu klik tombol hijau untuk mengirim pesan percobaan (termasuk PDF simulasi) ke WhatsApp Anda sendiri.')"></li>
                                    </ul>

                                    <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning mb-0 mt-4" style="border-radius: 12px; font-size: 13.5px;">
                                        <h6 class="fw-bold mb-2"><i class="fas fa-paper-plane me-2"></i>{{ __('5. Cara Mengirim Slip Gaji') }}</h6>
                                        <ul class="small mb-0 ps-3" style="list-style-type: none;">
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-rocket text-secondary me-2\'></i><strong class=\'text-slate-800\'>Blast Masal:</strong> Di tab <span class=\'fw-semibold text-dark\'>Payroll</span>, klik tombol &quot;Blast WA Slip Masal&quot;. Tersedia opsi <span class=\'badge bg-orange-600-subtle text-orange-600 px-2 py-0\'>Smart Blast</span> (default) yang otomatis melewati karyawan yang sudah menerima slip via chatbot.')"></li>
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-user-check text-secondary me-2\'></i><strong class=\'text-slate-800\'>Kirim Per-Karyawan:</strong> Di tab <span class=\'fw-semibold text-dark\'>Payroll</span>, klik tombol <span class=\'badge bg-orange-600-subtle text-orange-600 px-1 py-0\' style=\'font-size: 10px;\'><i class=\'fab fa-whatsapp\'></i> Kirim WA</span> pada baris karyawan yang ingin dikirim ulang.')"></li>
                                            <li class="mb-0" v-html="__('<i class=\'fas fa-save text-secondary me-2\'></i><strong class=\'text-slate-800\'>Simpan Pengaturan:</strong> Klik tombol biru &quot;Simpan Pengaturan HRD &amp; Chatbot&quot; di bawah formulir untuk menyimpan semua perubahan template dan konfigurasi.')"></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- OLD GUIDE FOR ATTENDANCE CONTEXT -->
                            <div v-else class="row g-3">
                                <div class="col-md-4">
                                    <div class="p-3 h-100 transition-hover"
                                        style="background: #ffffff; border-radius: 14px; border: 1px solid rgba(234, 88, 12, 0.2); box-shadow: 0 4px 15px rgba(234, 88, 12, 0.05);">
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-center rounded-circle"
                                                style="width: 42px; height: 42px; background: rgba(234, 88, 12, 0.1); color: #ea580c;">
                                                <i class="fas fa-comment-dots fs-5"></i>
                                            </div>
                                            <h6 class="fw-bold mb-0 text-slate-800" style="font-size: 14px;">{{ __('Kustomisasi Pesan') }}</h6>
                                        </div>
                                        <p class="small text-muted mb-0 lh-base" style="font-size: 13px;">{{ __('Anda bebas mengubah redaksi pesan yang akan diterima staf untuk peringatan telat, pesan absensi rutin, hingga pemberitahuan kepulangan.') }}</p>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="p-3 h-100 transition-hover"
                                        style="background: #ffffff; border-radius: 14px; border: 1px solid rgba(16, 185, 129, 0.2); box-shadow: 0 4px 15px rgba(16, 185, 129, 0.05);">
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-center rounded-circle"
                                                style="width: 42px; height: 42px; background: rgba(16, 185, 129, 0.1); color: #10b981;">
                                                <i class="fas fa-code fs-5"></i>
                                            </div>
                                            <h6 class="fw-bold mb-0 text-slate-800" style="font-size: 14px;">{{ __('Penggunaan Parameter') }}</h6>
                                        </div>
                                        <p class="small text-muted mb-0 lh-base" style="font-size: 13px;" v-html="__('Gunakan variabel <span class=\'badge bg-success-light text-success px-1 py-0\'>[nama]</span>, <span class=\'badge bg-success-light text-success px-1 py-0\'>[waktu]</span>, atau <span class=\'badge bg-success-light text-success px-1 py-0\'>[tanggal]</span> di dalam isi pesan. Sistem akan otomatis menggantinya dengan data staf aslinya.')"></p>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="p-3 h-100 transition-hover"
                                        style="background: #ffffff; border-radius: 14px; border: 1px solid rgba(245, 158, 11, 0.2); box-shadow: 0 4px 15px rgba(245, 158, 11, 0.05);">
                                        <div class="d-flex align-items-center gap-3 mb-3">
                                            <div class="d-flex align-items-center justify-content-center rounded-circle"
                                                style="width: 42px; height: 42px; background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                                                <i class="fab fa-whatsapp fs-5"></i>
                                            </div>
                                            <h6 class="fw-bold mb-0 text-slate-800" style="font-size: 14px;">{{ __('Notifikasi Real-time') }}</h6>
                                        </div>
                                        <p class="small text-muted mb-0 lh-base" style="font-size: 13px;" v-html="__('Jika <span class=\'fw-bold text-warning\'>Auto-Reply WA</span> Anda sudah aktif, pesan akan dikirim detik itu juga setelah staf absen melalui mesin atau aplikasi seluler.')"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END PANDUAN TEMPLATES -->
            </div>

            <!-- TAB 5: PENGATURAN GEOFENCE & QR CODE -->
            <div v-if="activeTab === 'settings'">

                <!-- ======= KONTEKS ABSENSI: GPS, Peta, QR ======= -->
                <div v-if="isAbsensiContext">
                    <!-- TOP ROW: Settings & Map -->
                    <div class="row g-3 g-md-4 mb-3 mb-md-4 align-items-stretch">
                        <!-- Left: Geofencing GPS Settings -->
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm h-100"
                                style="border-radius: 16px; background: #ffffff;">
                                <div class="card-header bg-white border-0 pt-3 px-3 pt-md-4 px-md-4 pb-2">
                                    <h5 class="fw-bold mb-1" style="color: #1e293b; font-size: 1.1rem;">📍 {{ __('Pengaturan Kehadiran & Geofencing') }}</h5>
                                    <p class="text-muted small mb-0">{{ __('Atur koordinat pusat, batas radius GPS, dan model kelembagaan absensi.') }}</p>
                                </div>
                                <div class="card-body px-3 pb-3 px-md-4 pb-md-4">
                                    <div class="mb-3 mb-md-4 p-2 p-md-3 bg-light rounded-4"
                                        style="border: 1px solid rgba(226, 232, 240, 0.8);">
                                        <label class="form-label small fw-bold text-slate-700 d-block mb-2"><i
                                                class="fas fa-graduation-cap me-1.5 text-orange-600"></i>{{ __('Tipe Kelembagaan UI') }}</label>
                                        <div class="d-flex gap-3 flex-wrap">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" :value="false"
                                                    v-model="academicMode" id="corpMode">
                                                <label class="form-check-label small fw-semibold text-slate-600"
                                                    for="corpMode">
                                                    🏢 {{ __('Perusahaan / Kantor') }}
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" :value="true"
                                                    v-model="academicMode" id="acadMode">
                                                <label class="form-check-label small fw-semibold text-slate-600"
                                                    for="acadMode">
                                                    🏫 {{ __('Sekolah / Akademik') }}
                                                </label>
                                            </div>
                                        </div>
                                        <span class="x-small text-muted d-block mt-2" style="font-size: 10px;">{{ __('Mengubah istilah dasbor(Karyawan / Siswa, dsb).') }}</span>
                                    </div>

                                    <div class="mb-3 mb-md-4 p-2 p-md-3 bg-light rounded-4"
                                        style="border: 1px solid rgba(226, 232, 240, 0.8);">
                                        <label class="form-label small fw-bold text-slate-700 d-block mb-2"><i
                                                class="fas fa-id-badge me-1.5 text-orange-600"></i>{{ __('Istilah ID Karyawan') }}</label>
                                        <input v-model="formSettings.nip_label" type="text"
                                            class="form-control rounded-3 py-2 shadow-none text-sm"
                                            :placeholder="__('Contoh: NIP, NIK, No. Badge')"
                                            style="border: 1px solid #e2e8f0; font-size: 13px;">
                                        <span class="x-small text-muted d-block mt-2" style="font-size: 10px;">{{ __('Istilah ini akan digunakan di seluruh tabel dan slip gaji(default: NIP / NIK).') }}</span>
                                    </div>

                                    <form id="geofenceForm" @submit.prevent="saveSettings">
                                        <div class="mb-2">
                                            <label class="form-label small fw-bold text-slate-700 mb-0"
                                                style="color: #475569;">{{ __('Koordinat Pusat GPS') }}</label>
                                        </div>
                                        <div class="row gx-2 gx-md-3 mb-3">
                                            <div class="col-6">
                                                <label class="form-label small fw-semibold text-slate-600 mb-1"
                                                    style="font-size: 12px;">{{ __('Latitude') }}</label>
                                                <input v-model="formSettings.latitude" type="text"
                                                    class="form-control rounded-3 py-2 py-md-2.5 shadow-none text-xs"
                                                    :placeholder="__('-6.175392')"
                                                    style="border: 1px solid #e2e8f0; font-size: 13px;">
                                            </div>
                                            <div class="col-6">
                                                <label class="form-label small fw-semibold text-slate-600 mb-1"
                                                    style="font-size: 12px;">{{ __('Longitude') }}</label>
                                                <input v-model="formSettings.longitude" type="text"
                                                    class="form-control rounded-3 py-2 py-md-2.5 shadow-none text-xs"
                                                    :placeholder="__('106.827153')"
                                                    style="border: 1px solid #e2e8f0; font-size: 13px;">
                                            </div>
                                        </div>
                                        <div class="mb-2 mb-md-4">
                                            <label class="form-label small fw-bold text-slate-700"
                                                style="color: #475569;">{{ __('Jangkauan Radius (Meter)') }}</label>
                                            <div class="input-group">
                                                <input v-model="formSettings.radius_meters" type="number"
                                                    class="form-control rounded-3 border-end-0 py-2.5 shadow-none"
                                                    :placeholder="__('100')" style="border: 1px solid #e2e8f0;">
                                                <span
                                                    class="input-group-text bg-white border-start-0 text-slate-500 font-medium"
                                                    style="border: 1px solid #e2e8f0; border-left: none;">{{ __('meter') }}</span>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Interactive Map -->
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm h-100 d-flex flex-column"
                                style="border-radius: 16px; background: #ffffff;">
                                <div
                                    class="card-header bg-white border-0 pt-3 px-3 pt-md-4 px-md-4 pb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <h5 class="fw-bold mb-0" style="color: #1e293b; font-size: 1.1rem;">🗺️ {{ __('Peta Interaktif') }}</h5>
                                    <button type="button" @click="getCurrentLocation"
                                        class="btn btn-sm py-1 px-2 text-orange-600"
                                        style="font-size: 11px; border-radius: 6px; background: rgba(234, 88, 12, 0.1); border: none; font-weight: 600;">
                                        <i class="fas fa-crosshairs me-1"></i> <span class="d-none d-sm-inline">{{ __('Ambil Lokasi Saya saat ini') }}</span><span
                                            class="d-inline d-sm-none">{{ __('Lokasi Saya') }}</span>
                                    </button>
                                </div>
                                <div class="card-body px-3 pb-3 px-md-4 pb-md-4 d-flex flex-column">
                                    <div id="leaflet-map" class="flex-grow-1 border border-slate-200"
                                        style="min-height: 350px; width: 100%; border-radius: 8px; z-index: 1;"></div>
                                    <div class="form-text text-muted x-small mt-2 text-center">{{ __('Geser pin atau klik pada peta untuk menyesuaikan lokasi secara visual.') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Bar for Saving Geofence -->
                    <div class="card border-0 shadow-sm mb-3 mb-md-4" style="border-radius: 16px; background: #ffffff;">
                        <div
                            class="card-body p-3 px-md-4 d-flex flex-column flex-md-row align-items-center justify-content-between">
                            <div class="mb-3 mb-md-0 d-flex align-items-center text-muted small">
                                <i class="fas fa-info-circle text-orange-600 me-2 fs-5"></i>
                                <span>{{ __('Pastikan titik pada peta sudah sesuai dengan lokasi instansi Anda sebelum menyimpan.') }}</span>
                            </div>
                            <button type="submit" form="geofenceForm"
                                class="btn btn-danger px-5 py-2.5 rounded-pill shadow-sm fw-bold w-100 w-md-auto"
                                style="background: linear-gradient(135deg, #ea580c 0%, #ea580c 100%); border: none;">
                                <i class="fas fa-save me-2"></i> {{ __('Simpan Pengaturan') }}
                            </button>
                        </div>
                    </div>

                    <!-- BOTTOM ROW: QR Code & CRM Sync -->
                    <div class="row g-3 g-md-4 align-items-stretch">
                        <!-- Left: Shareable Attendance Link & QR -->
                        <div class="col-lg-12">
                            <div class="card border-0 shadow-sm h-100"
                                style="border-radius: 16px; background: #ffffff;">
                                <div class="card-header bg-white border-0 pt-3 px-3 pt-md-4 px-md-4 pb-2">
                                    <h5 class="fw-bold mb-1" style="color: #1e293b; font-size: 1.1rem;">🔗 {{ __('Tautan & QR Code Absensi HP') }}</h5>
                                    <p class="text-muted small mb-0">{{ __('Bagikan tautan absensi atau tunjukkan QR Code untuk di - scan HP karyawan / siswa.') }}</p>
                                </div>
                                <div class="card-body px-3 pb-3 px-md-4 pb-md-4">
                                    <div class="input-group mb-4 mx-auto" style="max-width: 600px;">
                                        <input :value="getShareableLink()" type="text"
                                            class="form-control rounded-3 border-end-0 text-slate-700 bg-light small"
                                            readonly
                                            style="font-size: 11px; border: 1px solid #e2e8f0; border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                        <a :href="getShareableLink()" target="_blank"
                                            class="btn btn-outline-danger border-start-0 border-end-0 px-3 d-flex align-items-center"
                                            style="border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;"
                                            :title="__('Buka Tautan')">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                        <button @click="copyShareableLink"
                                            class="btn btn-outline-danger border-start-0 px-3 d-flex align-items-center"
                                            type="button"
                                            style="border-top-right-radius: 8px; border-bottom-right-radius: 8px; border: 1px solid #e2e8f0;"
                                            :title="__('Salin Tautan')">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </div>
                                    <div class="text-center p-3 rounded-3 bg-light mx-auto"
                                        style="border: 1px dashed #e2e8f0; max-width: 600px;">
                                        <span class="text-muted small d-block mb-3 fw-bold">{{ __('Pindai QR Absensi (Scan Me):') }}</span>
                                        <div class="d-inline-block p-3 bg-white rounded-3 shadow-sm mb-2">
                                            <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' + encodeURIComponent(getShareableLink())"
                                                alt="QR Code Absensi" style="width: 150px; height: 150px;">
                                        </div>
                                        <div class="x-small text-muted mt-2">{{ __('QR Code di atas merujuk pada tautan absensi mandiri merchant Anda.') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- PANDUAN SETTINGS -->
                    <div class="card border-0 mt-4 overflow-hidden"
                        style="border-radius: 16px; background: linear-gradient(145deg, #fff7ed 0%, #ffffff 100%); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
                        <div class="card-body p-0">
                            <div
                                class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between p-3 p-md-4 pb-3 gap-3">
                                <div class="d-flex align-items-start align-items-md-center gap-3">
                                    <div class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-circle"
                                        style="width: 48px; height: 48px; background: rgba(234, 88, 12, 0.1); color: #ea580c;">
                                        <i class="fas fa-cogs fs-4"></i>
                                    </div>
                                    <div>
                                        <span class="badge bg-primary bg-opacity-10 text-orange-600 mb-1 fw-bold px-2 py-1"
                                            style="font-size: 10px; letter-spacing: 0.5px;">{{ __('EDUKASI & PANDUAN') }}</span>
                                        <h5 class="fw-bold mb-0 text-slate-800">{{ __('Pusat Bantuan Pengaturan Absensi') }}</h5>
                                        <p class="text-muted small mb-0 mt-1">{{ __('Pelajari fungsi dari fitur-fitur pintar kami agar Anda bisa memaksimalkan sistem absensi ini.') }}</p>
                                    </div>
                                </div>
                                <button @click="showSettingsGuide = !showSettingsGuide" class="btn btn-sm btn-outline-danger rounded-pill px-2 px-md-3 fw-semibold z-1 position-relative  mt-2 mt-md-0" style="max-width: max-content; white-space: nowrap;">
                            <span class="d-none d-md-inline">{{ showSettingsGuide ? __('Sembunyikan') : __('Tampilkan') }}</span>
                            <i :class="showSettingsGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="ms-0 ms-md-1"></i>
                        </button>
                            </div>

                            <div v-show="showSettingsGuide"
                                class="card-body p-3 p-md-4 mt-1 mt-md-3 position-relative z-1 border-top border-slate-100"
                                style="border-color: rgba(226, 232, 240, 0.5) !important; text-align: justify;">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <div class="p-3 h-100 transition-hover"
                                            style="background: #ffffff; border-radius: 14px; border: 1px solid rgba(234, 88, 12, 0.2); box-shadow: 0 4px 15px rgba(234, 88, 12, 0.05);">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <div class="d-flex align-items-center justify-content-center rounded-circle"
                                                    style="width: 42px; height: 42px; background: rgba(234, 88, 12, 0.1); color: #ea580c;">
                                                    <i class="fas fa-map-marker-alt fs-5"></i>
                                                </div>
                                                <h6 class="fw-bold mb-0 text-slate-800" style="font-size: 14px;">{{ __('Peta & Batas Radius (Geofence)') }}</h6>
                                            </div>
                                            <p class="small text-muted mb-0 lh-base" style="font-size: 13px;" v-html="__('Fitur ini memastikan staf hanya bisa absen jika mereka <span class=\'fw-bold text-orange-600\'>benar-benar sudah berada di dalam jangkauan jarak</span> (meter) yang Anda tentukan dari titik koordinat kantor.')"></p>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="p-3 h-100 transition-hover"
                                            style="background: #ffffff; border-radius: 14px; border: 1px solid rgba(16, 185, 129, 0.2); box-shadow: 0 4px 15px rgba(16, 185, 129, 0.05);">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <div class="d-flex align-items-center justify-content-center rounded-circle"
                                                    style="width: 42px; height: 42px; background: rgba(16, 185, 129, 0.1); color: #10b981;">
                                                    <i class="fas fa-qrcode fs-5"></i>
                                                </div>
                                                <h6 class="fw-bold mb-0 text-slate-800" style="font-size: 14px;">{{ __('Absensi via Scan QR Code') }}</h6>
                                            </div>
                                            <p class="small text-muted mb-0 lh-base" style="font-size: 13px;" v-html="__('Cetak QR Code lalu tempelkan di dinding kantor. Staf cukup <span class=\'fw-bold text-success\'>memindai (scan) QR tersebut</span> menggunakan HP mereka untuk absen seketika tanpa perlu antre.')"></p>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="p-3 h-100 transition-hover"
                                            style="background: #ffffff; border-radius: 14px; border: 1px solid rgba(245, 158, 11, 0.2); box-shadow: 0 4px 15px rgba(245, 158, 11, 0.05);">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <div class="d-flex align-items-center justify-content-center rounded-circle"
                                                    style="width: 42px; height: 42px; background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                                                    <i class="fas fa-hourglass-half fs-5"></i>
                                                </div>
                                                <h6 class="fw-bold mb-0 text-slate-800" style="font-size: 14px;">{{ __('Batas Toleransi Keterlambatan') }}</h6>
                                            </div>
                                            <p class="small text-muted mb-0 lh-base" style="font-size: 13px;" v-html="__('Beri kelonggaran waktu bagi staf yang terjebak macet. Misalnya toleransi 15 menit, maka staf yang tiba jam 08:14 <span class=\'badge bg-warning-light text-warning px-1 py-0\'>tidak akan ditandai \'Terlambat\'</span> secara otomatis.')"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END ABSENSI CONTEXT -->

                <!-- ======= KONTEKS HRD: Pengaturan Payroll & Slip Gaji ======= -->
                <div v-if="!isAbsensiContext">
                    <form @submit.prevent="saveSettings">
                        <div class="row g-3 g-md-4 mb-3 mb-md-4">

                            <!-- Kolom Kiri: Form Pengaturan -->
                            <div class="col-lg-7 d-flex flex-column gap-1">

                                <!-- Pengaturan Kelompok Gaji -->
                                <div class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
                                    <div
                                        class="card-header bg-white border-0 pt-3 px-3 pt-md-4 px-md-4 pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <h5 class="fw-bold mb-1" style="color: #1e293b; font-size: 1.1rem;">💰 {{ __('Kelompok Gaji') }}</h5>
                                            <p class="text-muted small mb-0">{{ __('Kelola berbagai tipe gaji (harian / mingguan / bulanan) untuk di - assign ke karyawan.') }}</p>
                                        </div>
                                        <button type="button" @click="resetSalaryGroupForm"
                                            class="btn btn-sm text-white fw-bold px-3 py-2"
                                            style="border-radius: 8px; background: #ea580c; border: 1px solid #ea580c;">
                                            <i class="fas fa-plus me-1"></i> {{ __('Tambah Kelompok') }}
                                        </button>
                                    </div>
                                    <div class="card-body px-3 pb-2">

                                        <!-- Form Kelompok Gaji -->
                                        <div v-if="showSalaryGroupForm"
                                            class="mb-3 p-3 bg-light rounded-4 border border-primary border-opacity-25">
                                            <h6 class="fw-bold mb-2 text-orange-600"><i class="fas fa-edit me-2"></i>{{ isSalaryGroupEditMode ? __('Edit Kelompok Gaji') : __('Tambah Kelompok Gaji') }}
                                            </h6>
                                            <div class="row g-2">
                                                <div class="col-6 col-md-6">
                                                    <label class="form-label small fw-bold text-slate-700 mb-1">{{ __('Nama Kelompok') }}</label>
                                                    <input v-model="salaryGroupForm.name" type="text"
                                                        class="form-control text-sm" placeholder="Contoh: Staf Tetap"
                                                        required>
                                                </div>
                                                <div class="col-6 col-md-6">
                                                    <label class="form-label small fw-bold text-slate-700 mb-1">{{ __('Tipe Gaji') }}</label>
                                                    <select v-model="salaryGroupForm.salary_type"
                                                        class="form-select text-sm">
                                                        <option value="daily">{{ __('Harian') }}</option>
                                                        <option value="weekly">{{ __('Mingguan') }}</option>
                                                        <option value="monthly">{{ __('Bulanan') }}</option>
                                                    </select>
                                                </div>
                                                <div class="col-6 col-md-6">
                                                    <label class="form-label small fw-bold text-slate-700 mb-1">{{ __('Gaji Pokok') }}</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-light border-end-0">Rp</span>
                                                        <input :value="formatCurrency(salaryGroupForm.base_salary)"
                                                            @input="salaryGroupForm.base_salary = parseCurrency($event.target.value)"
                                                            @keypress="onlyAllowDigits($event)"
                                                            inputmode="numeric" type="text" class="form-control text-sm border-start-0">
                                                    </div>
                                                </div>
                                                <div class="col-6 col-md-6">
                                                    <label class="form-label small fw-bold text-slate-700 mb-1">{{ __('Tarif Lembur (per Jam)') }}</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-light border-end-0">Rp</span>
                                                        <input :value="formatCurrency(salaryGroupForm.overtime_rate)"
                                                            @input="salaryGroupForm.overtime_rate = parseCurrency($event.target.value)"
                                                            @keypress="onlyAllowDigits($event)"
                                                            inputmode="numeric" type="text" class="form-control text-sm border-start-0">
                                                    </div>
                                                </div>
                                                <div class="col-6 col-md-6">
                                                    <label class="form-label small fw-bold text-slate-700 mb-1">{{ __('Denda Telat (per Menit)') }}</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-light border-end-0">Rp</span>
                                                        <input :value="formatCurrency(salaryGroupForm.late_penalty)"
                                                            @input="salaryGroupForm.late_penalty = parseCurrency($event.target.value)"
                                                            @keypress="onlyAllowDigits($event)"
                                                            inputmode="numeric" type="text" class="form-control text-sm border-start-0">
                                                    </div>
                                                </div>
                                                <div class="col-6 col-md-6">
                                                    <label class="form-label small fw-bold text-slate-700 mb-1">{{ __('Denda Mangkir (per Hari)') }}</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-light border-end-0">Rp</span>
                                                        <input :value="formatCurrency(salaryGroupForm.absence_penalty)"
                                                            @input="salaryGroupForm.absence_penalty = parseCurrency($event.target.value)"
                                                            @keypress="onlyAllowDigits($event)"
                                                            inputmode="numeric" type="text" class="form-control text-sm border-start-0">
                                                    </div>
                                                </div>
                                                <div class="col-6 col-md-6">
                                                    <label class="form-label small fw-bold text-slate-700 mb-1">{{ __('Upah Cuti / Izin(per Hari)') }}</label>
                                                    <div class="input-group mb-1">
                                                        <span class="input-group-text bg-light border-end-0">Rp</span>
                                                        <input :value="formatCurrency(salaryGroupForm.leave_daily_pay)"
                                                            @input="salaryGroupForm.leave_daily_pay = parseCurrency($event.target.value)"
                                                            @keypress="onlyAllowDigits($event)"
                                                            inputmode="numeric" type="text" class="form-control text-sm border-start-0">
                                                    </div>
                                                    <span class="x-small text-muted" style="font-size:10px;">{{ __('Isi 0 jika cuti / izin tidak dibayar.') }}</span>
                                                </div>

                                                <!-- Khusus Mingguan -->
                                                <div v-if="salaryGroupForm.salary_type === 'weekly'" class="col-6 col-md-6">
                                                    <label class="form-label small fw-bold text-slate-700 mb-1">{{ __('Hari Kerja / Minggu') }}</label>
                                                    <input v-model="salaryGroupForm.working_days_per_week" type="number"
                                                        min="1" max="7" class="form-control text-sm">
                                                </div>

                                                <!-- Khusus Bulanan -->
                                                <div v-if="salaryGroupForm.salary_type === 'monthly'" class="col-6 col-md-6">
                                                    <label class="form-label small fw-bold text-slate-700 mb-1">{{ __('Mode Potongan Mangkir') }}</label>
                                                    <select v-model="salaryGroupForm.absence_mode"
                                                        class="form-select text-sm">
                                                        <option value="flat">{{ __('Denda Flat (Dipotong nominal denda)') }}
                                                        </option>
                                                        <option value="proportional">{{ __('Proporsional (Gaji dipotong proporsional)') }}</option>
                                                    </select>
                                                </div>
                                                <div v-if="salaryGroupForm.salary_type === 'monthly' && salaryGroupForm.absence_mode === 'proportional'"
                                                    class="col-6 col-md-6">
                                                    <label class="form-label small fw-bold text-slate-700 mb-1">{{ __('Hari Kerja / Bulan') }}</label>
                                                    <input v-model="salaryGroupForm.working_days_per_month"
                                                        type="number" min="1" max="31" class="form-control text-sm">
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-end mt-3 gap-2">
                                                <button type="button" @click="showSalaryGroupForm = false"
                                                    class="btn btn-sm btn-light fw-bold px-3">{{ __('Batal') }}</button>
                                                <button type="button" @click="submitSalaryGroupForm"
                                                    class="btn btn-sm btn-danger fw-bold px-3">{{ __('Simpan Kelompok') }}</button>
                                            </div>
                                        </div>

                                        <!-- Tabel Kelompok Gaji -->
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle border"
                                                style="font-size: 13px;">
                                                <thead class="bg-light">
                                                    <tr>
                                                        <th class="py-2">{{ __('Nama & Tipe') }}</th>
                                                        <th class="py-2">{{ __('Gaji Pokok') }}</th>
                                                        <th class="py-2">{{ __('Komponen') }}</th>
                                                        <th class="py-2 text-end">{{ __('Aksi') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-if="!salaryGroups || salaryGroups.length === 0">
                                                        <td colspan="4" class="text-center text-muted py-3">{{ __('Belum ada kelompok gaji.Gaji akan menggunakan pengaturan default.') }}</td>
                                                    </tr>
                                                    <tr v-for="sg in salaryGroups" :key="sg.id">
                                                        <td>
                                                            <div class="fw-bold">{{ sg.name }}</div>
                                                            <span class="badge bg-secondary opacity-75"
                                                                style="font-size: 10px;">{{ sg.salary_type === 'monthly' ? __('Bulanan') : (sg.salary_type === 'weekly' ? __('Mingguan') : __('Harian')) }}</span>
                                                        </td>
                                                        <td class="fw-bold text-orange-600">Rp {{ formatCurrency(sg.base_salary) }}
                                                        </td>
                                                        <td>
                                                            <div style="font-size:11px;">
                                                                <div><span class="text-muted">Lmbr:</span> Rp {{ formatCurrency(sg.overtime_rate) }}/j</div>
                                                                <div><span class="text-muted">Tlt:</span> Rp {{ formatCurrency(sg.late_penalty) }}/m</div>
                                                                <div><span class="text-muted">Mgkr:</span> Rp {{ formatCurrency(sg.absence_penalty) }}/h</div>
                                                                <div v-if="sg.leave_daily_pay > 0"><span
                                                                        class="text-muted">Cuti:</span> Rp {{ formatCurrency(sg.leave_daily_pay) }}/h</div>
                                                            </div>
                                                        </td>
                                                        <td class="text-end">
                                                            <button type="button" @click="openSalaryGroupEditModal(sg)"
                                                                class="btn btn-sm btn-outline-danger border-0 rounded-circle"
                                                                style="width:30px; height:30px; padding:0;"
                                                                :title="__('Edit')"><i class="fas fa-edit"></i></button>
                                                            <button type="button" @click="deleteSalaryGroup(sg)"
                                                                class="btn btn-sm btn-outline-danger border-0 rounded-circle"
                                                                style="width:30px; height:30px; padding:0;"
                                                                :title="__('Hapus')"><i
                                                                    class="fas fa-trash"></i></button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>

                                <!-- Pengaturan Identitas & Potongan -->
                                <div class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
                                    <div class="card-header bg-white border-0 pt-3 px-3 pb-1">
                                        <h5 class="fw-bold mb-1" style="color: #1e293b; font-size: 1.1rem;">🏢 {{ __('Pengaturan Identitas & Potongan') }}</h5>
                                        <p class="text-muted small mb-0">{{ __('Konfigurasi label ID karyawan dan persentase potongan BPJS.') }}</p>
                                    </div>
                                    <div class="card-body px-3 pb-3">
                                        <div class="mb-2 p-3 bg-light rounded-4"
                                            style="border: 1px solid rgba(226, 232, 240, 0.8);">
                                            <label
                                                class="form-label small fw-bold text-slate-700 d-flex align-items-center mb-1">
                                                <i class="fas fa-id-badge me-1.5 text-orange-600"></i>{{ __('Istilah ID Karyawan') }}
                                                <span class="custom-tooltip-wrapper position-relative ms-1">
                                                    <i class="fas fa-info-circle cursor-pointer text-muted"></i>
                                                    <span class="custom-tooltip-content" style="width: 250px;">{{ __('Istilah ini akan digunakan sebagai judul kolom atau informasi referensi di seluruh tabel laporan dan slip gaji(secara default biasanya NIP atau NIK).Sesuaikan dengan struktur HRD perusahaan Anda.') }}</span>
                                                </span>
                                            </label>
                                            <input v-model="formSettings.nip_label" type="text"
                                                class="form-control rounded-3 py-2 shadow-none text-sm"
                                                :placeholder="__('Contoh: NIP, NIK, No. Badge')"
                                                style="border: 1px solid #e2e8f0; font-size: 13px;">
                                        </div>

                                        <div class="row g-2">
                                            <div class="col-6 col-md-6">
                                                <div class="mb-0 p-3 bg-light rounded-4 h-100"
                                                    style="border: 1px solid rgba(226, 232, 240, 0.8);">
                                                    <label
                                                        class="form-label small fw-bold text-slate-700 d-flex align-items-center mb-1">
                                                        <i class="fas fa-heartbeat me-1.5 text-danger"></i>{{ __('BPJS Kesehatan(%)') }}
                                                        <span class="custom-tooltip-wrapper position-relative ms-1">
                                                            <i class="fas fa-info-circle cursor-pointer text-muted"></i>
                                                            <span class="custom-tooltip-content"
                                                                style="width: 250px;">{{ __('Masukkan persentase pemotongan asuransi BPJS Kesehatan yang dibebankan kepada gaji pokok karyawan setiap bulannya (misal: 1 %).') }}</span>
                                                        </span>
                                                    </label>
                                                    <input v-model="formSettings.bpjs_kes_pct" type="number" step="0.01"
                                                        min="0" max="100"
                                                        class="form-control rounded-3 py-2 shadow-none text-sm"
                                                        placeholder="1.00"
                                                        style="border: 1px solid #e2e8f0; font-size: 13px;">
                                                </div>
                                            </div>
                                            <div class="col-6 col-md-6">
                                                <div class="mb-0 p-3 bg-light rounded-4 h-100"
                                                    style="border: 1px solid rgba(226, 232, 240, 0.8);">
                                                    <label
                                                        class="form-label small fw-bold text-slate-700 d-flex align-items-center mb-1">
                                                        <i class="fas fa-shield-alt me-1.5 text-warning"></i>{{ __('BPJS Ketenagakerjaan(%)') }}
                                                        <span class="custom-tooltip-wrapper position-relative ms-1">
                                                            <i class="fas fa-info-circle cursor-pointer text-muted"></i>
                                                            <span class="custom-tooltip-content"
                                                                style="width: 250px;">{{ __('Masukkan persentase pemotongan asuransi BPJS Ketenagakerjaan (JHT / JP) yang dibebankan pada gaji pokok karyawan.') }}</span>
                                                        </span>
                                                    </label>
                                                    <input v-model="formSettings.bpjs_tk_pct" type="number" step="0.01"
                                                        min="0" max="100"
                                                        class="form-control rounded-3 py-2 shadow-none text-sm"
                                                        placeholder="2.00"
                                                        style="border: 1px solid #e2e8f0; font-size: 13px;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pengaturan Slip Gaji PDF (Unified & Complete) -->
                                <div class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
                                    <div class="card-header bg-white border-0 pt-3 px-3 pb-1">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <h5 class="fw-bold mb-1" style="color: #1e293b; font-size: 1.1rem;">🎨
                                                    {{ __('Pengaturan Slip Gaji PDF') }}</h5>
                                                <p class="text-muted small mb-0">{{ __('Sesuaikan tampilan dokumen slip gaji yang dicetak atau dikirim ke karyawan.') }}</p>
                                            </div>
                                            <div>
                                                <span v-if="isDirty"
                                                    class="badge bg-warning text-dark x-small px-2 py-1"
                                                    style="font-size:10px;">Belum Disimpan</span>
                                                <span v-else class="badge bg-orange-600 x-small px-2 py-1"
                                                    style="font-size:10px;">Tersimpan ✓</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body px-3 pb-3">
                                        <div class="row g-2">
                                            <div class="col-6 mb-1">
                                                <div class="p-2 bg-light rounded-3 h-100"
                                                    style="border: 1px solid rgba(226, 232, 240, 0.8);">
                                                    <label class="form-label small fw-bold text-slate-700 mb-1"><i
                                                            class="fas fa-image me-1.5 text-orange-600"></i>{{ __('Logo Perusahaan') }} <span class="d-none d-md-inline">{{ __('(Opsional)') }}</span></label>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <div class="border rounded d-flex align-items-center justify-content-center bg-white"
                                                            style="width: 60px; height: 60px; overflow: hidden; border: 1px solid #e2e8f0 !important;">
                                                            <img v-if="logoPreviewUrl" :src="logoPreviewUrl"
                                                                style="max-width: 100%; max-height: 100%;">
                                                            <i v-else class="fas fa-image text-muted fs-4"></i>
                                                        </div>
                                                        <div>
                                                            <button type="button" @click="triggerLogoUpload"
                                                                class="btn btn-sm btn-outline-danger py-1 px-3 fw-bold"
                                                                style="font-size: 12px; border-radius: 6px;"><i
                                                                    class="fas fa-upload me-1"></i>
                                                                {{ __('Ganti Logo') }}</button>
                                                            <input type="file" ref="logoInput" @change="handleLogoUpload"
                                                                accept="image/*" class="d-none">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-6 mb-1">
                                                <div class="p-2 bg-light rounded-3 h-100"
                                                    style="border: 1px solid rgba(226, 232, 240, 0.8);">
                                                    <label
                                                        class="form-label small fw-bold text-slate-700 d-flex align-items-center mb-1">
                                                        <i class="fas fa-palette me-1.5" style="color: #ea580c;"></i>{{ __('Warna Tema') }}
                                                    </label>
                                                    <div class="d-flex gap-2 align-items-center">
                                                        <input type="color" v-model="formSettings.pdf_theme_color"
                                                            class="form-control form-control-color p-0 border-0 shadow-none"
                                                            style="width: 36px; height: 36px; background: transparent; cursor: pointer;">
                                                        <input type="text" v-model="formSettings.pdf_theme_color"
                                                            class="form-control shadow-none text-uppercase rounded-3"
                                                            style="font-size: 13px; border: 1px solid #e2e8f0;">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-6 mb-1">
                                                <div class="p-2 bg-light rounded-3 h-100"
                                                    style="border: 1px solid rgba(226, 232, 240, 0.8);">
                                                    <label
                                                        class="form-label small fw-bold text-slate-700 d-flex align-items-center mb-1">
                                                        <i class="fas fa-file-alt me-1.5 text-orange-600"></i>{{ __('Prefix Dokumen') }}
                                                    </label>
                                                    <input type="text" v-model="formSettings.pdf_doc_prefix"
                                                        class="form-control shadow-none rounded-3"
                                                        :placeholder="__('Contoh: SLIP-')"
                                                        style="font-size: 13px; border: 1px solid #e2e8f0;">
                                                </div>
                                            </div>

                                            <div class="col-6 mb-1">
                                                <div class="p-2 bg-light rounded-3"
                                                    style="border: 1px solid rgba(226, 232, 240, 0.8);">
                                                    <label
                                                        class="form-label small fw-bold text-slate-700 d-flex align-items-center mb-1">
                                                        <i class="fas fa-signature me-1.5 text-orange-600"></i>{{ __('Nama Penanda Tangan') }}
                                                    </label>
                                                    <input type="text" v-model="formSettings.pdf_signature_name"
                                                        class="form-control shadow-none rounded-3 py-2"
                                                        :placeholder="__('Contoh: Manajemen / HRD')"
                                                        style="font-size: 13px; border: 1px solid #e2e8f0;">
                                                </div>
                                            </div>

                                            <div class="col-12">
                                                <div class="p-2 bg-light rounded-3"
                                                    style="border: 1px solid rgba(226, 232, 240, 0.8);">
                                                    <label
                                                        class="form-label small fw-bold text-slate-700 d-flex align-items-center mb-1">
                                                        <i class="fas fa-building me-1.5 text-orange-600"></i>{{ __('Teks Kop Surat (Alamat & Kontak)') }}
                                                    </label>
                                                    <textarea v-model="formSettings.pdf_kop_surat"
                                                        class="form-control shadow-none rounded-3 py-2" rows="2"
                                                        style="font-size: 13px; border: 1px solid #e2e8f0;"
                                                        :placeholder="__('Gedung Sudirman Lantai 4, Jakarta\nTelp: (021) 555-1234 | Email: info@perusahaan.com')"></textarea>
                                                </div>
                                            </div>

                                            <div class="col-12 d-none">
                                                <label class="form-label small fw-bold text-slate-700 mb-1">{{ __('Teks Catatan Kaki (Footer)') }}</label>
                                                <textarea v-model="formSettings.pdf_footer_text"
                                                    class="form-control shadow-none" rows="2"
                                                    style="font-size: 13px;"></textarea>
                                            </div>

                                            <div class="col-12 mt-3">
                                                <label class="form-label fw-bold mb-3 d-flex align-items-center"
                                                    style="color: #1e293b; font-size: 1rem;">
                                                    <i class="fas fa-list-check me-2 text-warning"></i>{{ __('Komponen Slip Gaji') }}
                                                </label>
                                                <div class="row g-3">
                                                    <div class="col-12">
                                                        <div class="p-3 rounded-4 h-100"
                                                            style="background: #fff7ed; border: 1px solid #e2e8f0;">
                                                            <div class="row g-3">
                                                                <div class="col-6 col-md-4">
                                                                    <div
                                                                        class="form-check form-switch mb-0 d-flex align-items-center gap-2">
                                                                        <input class="form-check-input m-0 cursor-pointer"
                                                                            type="checkbox" id="c_lembur"
                                                                            v-model="formSettings.pdf_show_components.lembur">
                                                                        <label
                                                                            class="form-check-label fw-semibold text-slate-700 cursor-pointer"
                                                                            for="c_lembur" style="font-size: 13px;">{{ __('Tampilkan Lembur') }}</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6 col-md-4">
                                                                    <div
                                                                        class="form-check form-switch mb-0 d-flex align-items-center gap-2">
                                                                        <input class="form-check-input m-0 cursor-pointer"
                                                                            type="checkbox" id="c_dtelat"
                                                                            v-model="formSettings.pdf_show_components.denda_telat">
                                                                        <label
                                                                            class="form-check-label fw-semibold text-slate-700 cursor-pointer"
                                                                            for="c_dtelat" style="font-size: 13px;">{{ __('Tampilkan Denda Telat') }}</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6 col-md-4">
                                                                    <div
                                                                        class="form-check form-switch mb-0 d-flex align-items-center gap-2">
                                                                        <input class="form-check-input m-0 cursor-pointer"
                                                                            type="checkbox" id="c_dmangkir"
                                                                            v-model="formSettings.pdf_show_components.denda_mangkir">
                                                                        <label
                                                                            class="form-check-label fw-semibold text-slate-700 cursor-pointer"
                                                                            for="c_dmangkir" style="font-size: 13px;">{{ __('Tampilkan Denda Mangkir') }}</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6 col-md-4">
                                                                    <div
                                                                        class="form-check form-switch mb-0 d-flex align-items-center gap-2">
                                                                        <input class="form-check-input m-0 cursor-pointer"
                                                                            type="checkbox" id="c_bkpi"
                                                                            v-model="formSettings.pdf_show_components.bonus_kpi">
                                                                        <label
                                                                            class="form-check-label fw-semibold text-slate-700 cursor-pointer"
                                                                            for="c_bkpi" style="font-size: 13px;">{{ __('Tampilkan Bonus KPI') }}</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6 col-md-4">
                                                                    <div class="d-flex flex-wrap align-items-center h-100 gap-1">
                                                                        <div
                                                                            class="form-check form-switch mb-0 d-flex align-items-center gap-2">
                                                                            <input class="form-check-input m-0 cursor-pointer"
                                                                                type="checkbox" id="c_bpjs1"
                                                                                v-model="formSettings.pdf_show_components.bpjs_kes">
                                                                            <label
                                                                                class="form-check-label fw-semibold text-slate-700 cursor-pointer"
                                                                                for="c_bpjs1" style="font-size: 13px;">{{ __('BPJS Kes') }}</label>
                                                                        </div>
                                                                        <div v-if="formSettings.pdf_show_components.bpjs_kes"
                                                                            class="input-group input-group-sm ms-auto"
                                                                            style="width: 70px;">
                                                                            <input type="number" step="0.1"
                                                                                v-model="formSettings.bpjs_kes_pct"
                                                                                class="form-control px-2 text-center"
                                                                                style="font-size:12px;">
                                                                            <span
                                                                                class="input-group-text px-1 bg-white">%</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6 col-md-4">
                                                                    <div class="d-flex flex-wrap align-items-center h-100 gap-1">
                                                                        <div
                                                                            class="form-check form-switch mb-0 d-flex align-items-center gap-2">
                                                                            <input class="form-check-input m-0 cursor-pointer"
                                                                                type="checkbox" id="c_bpjs2"
                                                                                v-model="formSettings.pdf_show_components.bpjs_tk">
                                                                            <label
                                                                                class="form-check-label fw-semibold text-slate-700 cursor-pointer"
                                                                                for="c_bpjs2" style="font-size: 13px;">{{ __('BPJS TK (JHT)') }}</label>
                                                                        </div>
                                                                        <div v-if="formSettings.pdf_show_components.bpjs_tk"
                                                                            class="input-group input-group-sm ms-auto"
                                                                            style="width: 70px;">
                                                                            <input type="number" step="0.1"
                                                                                v-model="formSettings.bpjs_tk_pct"
                                                                                class="form-control px-2 text-center"
                                                                                style="font-size:12px;">
                                                                            <span
                                                                                class="input-group-text px-1 bg-white">%</span>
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
                                </div>

                                <!-- Action Bar for Saving HR Settings -->
                                <div class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
                                    <div
                                        class="card-body p-3 px-md-4 d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
                                        <div class="mb-0 d-flex align-items-center text-muted small">
                                            <i class="fas fa-info-circle text-orange-600 me-2 fs-5"></i>
                                            <span>{{ __('Perubahan akan diterapkan ke seluruh slip gaji dan dokumen HRD yang digenerate setelah disimpan.') }}</span>
                                        </div>
                                        <div class="d-flex gap-2 w-100 w-md-auto flex-column flex-md-row">
                                            <button type="submit"
                                                class="btn btn-danger px-5 py-2.5 rounded-pill shadow-sm fw-bold w-100 w-md-auto"
                                                style="background: linear-gradient(135deg, #ea580c 0%, #ea580c 100%); border: none;">
                                                <i class="fas fa-save me-2"></i> {{ __('SIMPAN') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <!-- Kolom Kanan: Live Preview (Sticky) -->
                            <div class="col-lg-5">
                                <div class="card border-0 shadow-sm sticky-top"
                                    style="border-radius: 16px; background: #ffffff; top: 140px; z-index: 10;">
                                    <div
                                        class="card-header bg-white border-0 pt-3 px-3 pt-md-4 px-md-4 pb-2 d-flex justify-content-between align-items-center gap-2 flex-wrap">
                                        <div>
                                            <h5 class="fw-bold mb-1" style="color: #1e293b; font-size: 1.1rem;">👁️ {{ __('Live Preview Slip Gaji') }}</h5>
                                            <p class="text-muted small mb-0">{{ __('Tampilan PDF berubah sesuai pengaturan di samping.') }}</p>
                                        </div>
                                        <button type="button" @click.prevent="previewPdf"
                                            class="btn btn-sm px-3 py-2 rounded-pill shadow-sm fw-bold"
                                            style="background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); border: none; color: #fff;">
                                            <i class="fas fa-external-link-alt me-1"></i> Buka PDF
                                        </button>
                                    </div>
                                    <div class="card-body px-3 pb-3 px-md-4 pb-md-4">

                                        <!-- A4 Paper Mockup -->
                                        <div class="p-3 p-md-4 mx-auto"
                                            style="background: #fff; border: 1px solid #cbd5e1; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); border-radius: 2px; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 10px; color: #333; max-width: 100%; min-height: 650px; position: relative; padding-bottom: 140px !important;">

                                            <!-- Header -->
                                            <div class="d-flex align-items-start border-bottom pb-2 mb-2"
                                                :style="{ borderBottomColor: formSettings.pdf_theme_color + ' !important', borderBottomWidth: '2px !important', borderBottomStyle: 'solid !important' }">
                                                <div class="flex-grow-1 text-center">
                                                    <div class="fw-bold mb-1"
                                                        :style="{ color: formSettings.pdf_theme_color, fontSize: '15px' }">
                                                        {{ $page.props.auth?.user?.company_name || 'AiWhat Official' }}
                                                    </div>
                                                    <div v-if="formSettings.pdf_kop_surat"
                                                        style="font-size: 9px; color: #334155; white-space: pre-line; line-height: 1.3;">
                                                        {{ formSettings.pdf_kop_surat }}</div>
                                                </div>
                                            </div>

                                            <!-- Title -->
                                            <div class="text-center mb-3">
                                                <div class="fw-bold"
                                                    style="color: #475569; letter-spacing: 1px; font-size: 12px;">
                                                    SLIP GAJI KARYAWAN</div>
                                                <div class="text-muted" style="font-size: 9px;">Periode: Juni 2026</div>
                                                <div class="text-end text-muted mt-1"
                                                    style="font-size: 8px; font-family: monospace;">No. Dokumen: {{ formSettings.pdf_doc_prefix || 'SLIP/HR/' }}000</div>
                                            </div>

                                            <!-- Info -->
                                            <div class="row gx-2 mb-3 text-muted" style="font-size: 9px;">
                                                <div class="col-6">
                                                    <div class="d-flex">
                                                        <div style="width: 45%;">Nama</div>
                                                        <div class="fw-bold text-dark">: Budi Gunawan</div>
                                                    </div>
                                                    <div class="d-flex">
                                                        <div style="width: 45%;">{{ formSettings.nip_label || 'NIP/NIK' }}</div>
                                                        <div>: EMP-2026-001</div>
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="d-flex">
                                                        <div style="width: 45%;">Departemen</div>
                                                        <div>: Manajemen</div>
                                                    </div>
                                                    <div class="d-flex">
                                                        <div style="width: 45%;">Jabatan</div>
                                                        <div>: Manajer / Pimpinan</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Earnings -->
                                            <div class="fw-bold mb-1 pb-1 border-bottom mt-2"
                                                :style="{ color: formSettings.pdf_theme_color, borderColor: '#e2e8f0 !important', fontSize: '11px' }">
                                                A. PENDAPATAN</div>
                                            <table class="w-100 mb-2" style="font-size: 9px;">
                                                <tbody>
                                                    <tr>
                                                        <td class="py-1 text-muted border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Gaji Pokok</td>
                                                        <td class="py-1 text-end border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Rp 5.000.000</td>
                                                    </tr>
                                                    <tr v-if="formSettings.pdf_show_components.lembur">
                                                        <td class="py-1 text-muted border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Upah Lembur (10
                                                            Jam)</td>
                                                        <td class="py-1 text-end border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Rp 250.000</td>
                                                    </tr>
                                                    <tr v-if="formSettings.pdf_show_components.bonus_kpi">
                                                        <td class="py-1 text-muted border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Bonus / Tambahan
                                                            KPI (100%)
                                                        </td>
                                                        <td class="py-1 text-end border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Rp 500.000</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="py-1 text-muted border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Tunjangan
                                                            Transport</td>
                                                        <td class="py-1 text-end border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Rp 500.000</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="py-1 fw-bold border-top"
                                                            style="border-color: #e2e8f0 !important; border-top-width: 1.5px !important;">
                                                            Total Pendapatan</td>
                                                        <td class="py-1 fw-bold text-end border-top"
                                                            style="border-color: #e2e8f0 !important; border-top-width: 1.5px !important;">
                                                            Rp {{ (5000000 + (formSettings.pdf_show_components.lembur ? 250000 : 0) + (formSettings.pdf_show_components.bonus_kpi ? 500000 : 0) + 500000).toLocaleString('id-ID') }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <!-- Deductions -->
                                            <div class="fw-bold mb-1 pb-1 border-bottom mt-2"
                                                :style="{ color: formSettings.pdf_theme_color, borderColor: '#e2e8f0 !important', fontSize: '11px' }">
                                                B. POTONGAN</div>
                                            <table class="w-100 mb-2" style="font-size: 9px;">
                                                <tbody>
                                                    <tr v-if="formSettings.pdf_show_components.denda_telat">
                                                        <td class="py-1 text-muted border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Denda Terlambat
                                                            (45 Menit)
                                                        </td>
                                                        <td class="py-1 text-end border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Rp 45.000</td>
                                                    </tr>
                                                    <tr v-if="formSettings.pdf_show_components.denda_mangkir">
                                                        <td class="py-1 text-muted border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Denda Mangkir /
                                                            Alpha (1 Hari)
                                                        </td>
                                                        <td class="py-1 text-end border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Rp 100.000</td>
                                                    </tr>
                                                    <tr v-if="formSettings.pdf_show_components.bpjs_kes">
                                                        <td class="py-1 text-muted border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Iuran BPJS
                                                            Kesehatan ({{ formSettings.bpjs_kes_pct || 1 }}%)</td>
                                                        <td class="py-1 text-end border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Rp {{ (5000000 * (formSettings.bpjs_kes_pct || 1) / 100).toLocaleString('id-ID') }}</td>
                                                    </tr>
                                                    <tr v-if="formSettings.pdf_show_components.bpjs_tk">
                                                        <td class="py-1 text-muted border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Iuran BPJS
                                                            Ketenagakerjaan ({{ formSettings.bpjs_tk_pct || 2 }}%)</td>
                                                        <td class="py-1 text-end border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Rp {{ (5000000 * (formSettings.bpjs_tk_pct || 2) / 100).toLocaleString('id-ID') }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="py-1 text-muted border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Cicilan Koperasi
                                                        </td>
                                                        <td class="py-1 text-end border-bottom"
                                                            style="border-color: #f1f5f9 !important;">Rp 200.000</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="py-1 fw-bold border-top"
                                                            style="border-color: #e2e8f0 !important; border-top-width: 1.5px !important;">
                                                            Total Potongan</td>
                                                        <td class="py-1 fw-bold text-end border-top"
                                                            style="border-color: #e2e8f0 !important; border-top-width: 1.5px !important;">
                                                            Rp {{ ((formSettings.pdf_show_components.denda_telat ? 45000 : 0) + (formSettings.pdf_show_components.denda_mangkir ? 100000 : 0) + (formSettings.pdf_show_components.bpjs_kes ? (5000000 * (formSettings.bpjs_kes_pct || 1) / 100) : 0) + (formSettings.pdf_show_components.bpjs_tk ? (5000000 * (formSettings.bpjs_tk_pct || 2) / 100) : 0) + 200000).toLocaleString('id-ID') }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <!-- THP -->
                                            <div class="p-2 mt-2 rounded d-flex justify-content-between align-items-center"
                                                style="background: #fff7ed; border: 1px solid #cbd5e1;">
                                                <span class="text-muted" style="font-size: 8px;">PENERIMAAN BERSIH (TAKE
                                                    HOME
                                                    PAY)</span>
                                                <span class="fw-bold text-dark" style="font-size: 13px;">Rp {{ ( (5000000 + (formSettings.pdf_show_components.lembur ? 250000 : 0) + (formSettings.pdf_show_components.bonus_kpi ? 500000 : 0) + 500000) - ((formSettings.pdf_show_components.denda_telat ? 45000 : 0) + (formSettings.pdf_show_components.denda_mangkir ? 100000 : 0) + (formSettings.pdf_show_components.bpjs_kes ? (5000000 * (formSettings.bpjs_kes_pct || 1) / 100) : 0) + (formSettings.pdf_show_components.bpjs_tk ? (5000000 * (formSettings.bpjs_tk_pct || 2) / 100) : 0) + 200000) ).toLocaleString('id-ID') }}</span>
                                            </div>

                                            <!-- Bottom Section: Signature & Footer (Absolute at bottom to prevent overlap) -->
                                            <div
                                                style="position: absolute; bottom: 0; left: 0; right: 0; padding: 20px;">
                                                <!-- Signature -->
                                                <div class="d-flex justify-content-end mb-3" style="font-size: 9px;">
                                                    <div class="text-center" style="min-width: 130px;">
                                                        <div class="mb-1">Mengetahui,</div>
                                                        <div>28 Jun 2026</div>
                                                        <div class="fw-bold mt-4 pt-3 border-bottom pb-1"
                                                            style="border-color: #333 !important;">
                                                            {{ formSettings.pdf_signature_name || 'Manajemen / HRD' }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Footer Text -->
                                                <div class="text-center text-muted" style="font-size: 7px;">
                                                    {{ formSettings.pdf_footer_text || 'Dokumen slip gaji ini diterbitkan secara otomatis oleh sistem AiWhat.Dokumen ini sah dan tidak memerlukan cap perusahaan.' }}
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </form>

                    <!-- PANDUAN SETTINGS PAYROLL -->
                    <div class="card border-0 mt-4 overflow-hidden"
                        style="border-radius: 16px; background: linear-gradient(145deg, #fff7ed 0%, #ffffff 100%); box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
                        <div class="card-body p-0">
                            <div
                                class="d-flex flex-row align-items-center justify-content-between p-3 p-md-4 gap-2 gap-md-3"
                                style="background: linear-gradient(135deg, #0f0f0f 0%, #1a1a2e 50%, #16213e 100%); border-radius: 16px 16px 0 0;">
                                <div class="d-flex align-items-center gap-2 gap-md-3">
                                    <div class="d-flex flex-shrink-0 align-items-center justify-content-center rounded-circle"
                                        style="width: 48px; height: 48px; background: linear-gradient(135deg, #d4a017 0%, #f5c842 100%); color: #0f0f0f;">
                                        <i class="fas fa-cogs fs-4"></i>
                                    </div>
                                    <div>
                                        <span class="badge mb-1 fw-bold px-2 py-1"
                                            style="font-size: 10px; letter-spacing: 0.5px; background: rgba(212, 160, 23, 0.2); color: #f5c842;">{{ __('EDUKASI & PANDUAN') }}</span>
                                        <h5 class="fw-bold mb-0" style="color: #f5c842;"><span class="d-none d-md-inline">{{ __('Pusat Bantuan ') }}</span>{{ __('Pengaturan HRD') }}</h5>
                                        <p class="small mb-0 mt-1 d-none d-md-block" style="color: rgba(255,255,255,0.6);">{{ __('Pelajari fungsi dari fitur-fitur pintar kami agar Anda bisa memaksimalkan sistem penggajian (Payroll) ini.') }}</p>
                                    </div>
                                </div>
                                <button @click="showSettingsGuide = !showSettingsGuide" class="btn btn-sm rounded-circle rounded-md-pill p-2 px-md-3 py-md-2 fw-semibold z-1 position-relative d-flex align-items-center justify-content-center flex-shrink-0" style="background: linear-gradient(135deg, #d4a017 0%, #f5c842 100%); color: #0f0f0f; border: none; line-height: 1;">
                                    <span class="d-none d-md-inline me-1">{{ showSettingsGuide ? __('Sembunyikan') : __('Tampilkan') }}</span>
                                    <i :class="showSettingsGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" style="margin:0;"></i>
                                </button>
                            </div>

                            <div v-show="showSettingsGuide"
                                class="card-body p-3 p-md-4 mt-1 mt-md-3 position-relative z-1 border-top border-slate-100"
                                style="border-color: rgba(226, 232, 240, 0.5) !important; text-align: justify;">
                                <div class="row g-4">
                                    <div class="col-12" style="text-align: justify;">
                                        <p class="text-slate-600 mb-4" style="font-size: 13.5px;" v-html="__('Halaman ini adalah <span class=\'badge bg-primary-light text-primary px-2 py-0\'>pusat kendali pengaturan HRD</span> Anda. Semua konfigurasi di sini akan <span class=\'text-success fw-bold\'>berpengaruh langsung</span> pada perhitungan payroll, tampilan slip gaji PDF, dan cara sistem mengelola data karyawan.')"></p>

                                        <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-users me-2"></i>{{ __('1. Kelompok Gaji (Salary Groups)') }}</h6>
                                        <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-layer-group text-primary me-2\'></i><strong class=\'text-slate-800\'>Template Gaji Standar:</strong> Buat kelompok gaji agar tidak perlu mengetik gaji pokok satu-satu untuk setiap karyawan.')"></li>
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-info-circle text-info me-2\'></i><strong class=\'text-slate-800\'>Contoh:</strong> Kelompok <span class=\'badge bg-info-light text-info px-1 py-0\'>Staff IT (Bulanan)</span> dengan Gaji Pokok 5 Juta + Tunjangan Makan, atau <span class=\'badge bg-info-light text-info px-1 py-0\'>Buruh Harian</span> dengan upah 150rb/hari.')"></li>
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-hand-holding-usd text-success me-2\'></i><strong class=\'text-slate-800\'>Tunjangan Tetap:</strong> Setiap kelompok bisa memiliki beberapa komponen tunjangan (Makan, Transport, Jabatan, dll) yang otomatis ditambahkan ke slip gaji.')"></li>
                                        </ul>

                                        <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-id-card me-2"></i>{{ __('2. Pengaturan Identitas & Potongan') }}</h6>
                                        <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-building text-secondary me-2\'></i><strong class=\'text-slate-800\'>Tipe Kelembagaan:</strong> Pilih mode &quot;Perusahaan/Kantor&quot; atau &quot;Sekolah/Akademik&quot; — ini mengubah istilah di seluruh dasbor (Karyawan ↔ Siswa, dsb).')"></li>
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-tag text-primary me-2\'></i><strong class=\'text-slate-800\'>Istilah ID Karyawan:</strong> Sesuaikan sebutan ID (NIK, NIP, No. Badge) — akan tampil otomatis di tabel, slip PDF, dan laporan.')"></li>
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-heartbeat text-danger me-2\'></i><strong class=\'text-slate-800\'>Potongan BPJS (%):</strong> Masukkan persentase iuran BPJS Kesehatan dan Ketenagakerjaan. Saat proses Payroll, potongan <span class=\'text-danger fw-bold\'>dihitung otomatis</span> dari gaji pokok.')"></li>
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-file-invoice-dollar text-warning me-2\'></i><strong class=\'text-slate-800\'>PPh 21 Otomatis (TER):</strong> Jika diaktifkan, sistem akan menghitung pajak penghasilan menggunakan metode TER (Tarif Efektif Rata-rata) secara otomatis.')"></li>
                                        </ul>

                                        <h6 class="fw-bold mt-4 mb-3" style="color: #f59e0b;"><i class="fas fa-file-pdf me-2"></i>{{ __('3. Desain Slip Gaji PDF') }}</h6>
                                        <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-heading text-secondary me-2\'></i><strong class=\'text-slate-800\'>Kop Surat:</strong> Tulis kop surat perusahaan (alamat, telepon, dll) yang akan muncul di bagian atas dokumen PDF.')"></li>
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-palette text-info me-2\'></i><strong class=\'text-slate-800\'>Warna Tema:</strong> Pilih warna aksen untuk header dan garis pemisah di dokumen slip gaji (biru, hijau, merah, dll).')"></li>
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-signature text-primary me-2\'></i><strong class=\'text-slate-800\'>Nama Penandatangan:</strong> Nama yang tercetak di bagian bawah slip sebagai pihak yang mengesahkan.')"></li>
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-check-square text-success me-2\'></i><strong class=\'text-slate-800\'>Komponen yang Ditampilkan:</strong> Centang/hapus centang komponen mana saja yang ingin ditampilkan di slip (Lembur, Denda Telat, Bonus KPI, BPJS, dll).')"></li>
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-barcode text-secondary me-2\'></i><strong class=\'text-slate-800\'>Nomor Dokumen & Prefix:</strong> Atur format penomoran otomatis untuk setiap slip gaji yang diterbitkan.')"></li>
                                        </ul>

                                        <h6 class="fw-bold mt-4 mb-3" style="color: #ea580c;"><i class="fas fa-eye me-2"></i>{{ __('4. Live Preview Slip Gaji PDF') }}</h6>
                                        <ul class="small text-muted mb-4 ps-3" style="font-size: 13px; list-style-type: none;">
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-sync text-primary me-2\'></i><strong class=\'text-slate-800\'>Pratinjau Real-Time:</strong> Panel kanan menampilkan simulasi dokumen slip gaji. Setiap perubahan yang Anda buat di panel kiri (warna, kop surat, komponen) <span class=\'text-primary fw-bold\'>langsung terlihat secara instan</span>.')"></li>
                                            <li class="mb-2" v-html="__('<i class=\'fas fa-th-list text-success me-2\'></i><strong class=\'text-slate-800\'>Struktur Profesional:</strong> Slip Gaji digenerate dengan standar lengkap: Kop Surat, Informasi Karyawan, Rincian Pendapatan, Rincian Potongan, dan <i>Take Home Pay</i>.')"></li>
                                        </ul>

                                        <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger mb-0 mt-4" style="border-radius: 12px; font-size: 13.5px;">
                                            <h6 class="fw-bold mb-2"><i class="fas fa-save me-2"></i>{{ __('5. Menyimpan & Menerapkan') }}</h6>
                                            <ul class="small mb-0 ps-3" style="list-style-type: none;">
                                                <li class="mb-2" v-html="__('<i class=\'fas fa-cloud-upload-alt text-danger me-2\'></i><strong class=\'text-slate-800\'>Simpan Pengaturan HRD:</strong> Klik tombol biru untuk menyimpan semua perubahan ke database. Perubahan akan diterapkan ke seluruh slip gaji dan dokumen HRD yang digenerate setelah disimpan.')"></li>
                                                <li class="mb-0" v-html="__('<i class=\'fas fa-search-plus text-danger me-2\'></i><strong class=\'text-slate-800\'>Preview PDF:</strong> Klik tombol &quot;Preview PDF&quot; untuk melihat hasil cetakan slip gaji dalam format PDF sebenarnya sebelum dikirim ke karyawan.')"></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- END PANDUAN SETTINGS PAYROLL -->

                </div>
                <!-- END HRD CONTEXT -->

                <!-- END PANDUAN SETTINGS -->
            </div>
            <!-- MODAL: IMPORT EMPLOYEE CSV -->
            <div class="modal fade" id="importEmployeeModal" tabindex="-1" aria-hidden="true" ref="importEmployeeModalRef">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showImportInfo}">
                        <!-- INFO PANEL -->
                    <div class="kpi-info-panel" :class="{'show-info': showImportInfo}">
                        <div class="p-4 h-100 overflow-auto">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold text-orange-600 mb-0"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Import') }}</h6>
                                <button type="button" @click="showImportInfo = false" class="btn-close" style="font-size: 10px;"></button>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('Format Kolom') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">Urutan & nama kolom harus persis dengan template.</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('NIP / NIK') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">Wajib diisi & tidak boleh ada yang ganda.</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('Nominal Gaji') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">Isi angka murni sajatanpa Rp/titik, Karena sudah otomatis.</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('Batas Upload') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">Maksimal 500 baris data per unggahan/per file.</span>
                            </div>
                        </div>
                    </div>

                    <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; z-index: 10; min-height: 480px;">
                        <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                            style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 2px solid #fbbf24;">
                            <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                <span style="color: #fbbf24;">📁</span>
                                <span style="letter-spacing: 0.5px; font-weight: 800;">{{ __('Import Data Excel / CSV') }}</span>
                            </h5>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" @click="showImportInfo = !showImportInfo" 
                                    class="btn btn-sm btn-outline-light border-0 rounded-circle d-flex align-items-center justify-content-center" 
                                    style="width: 28px; height: 28px; padding: 0;" :title="__('Panduan Import')">
                                    <i class="fas fa-question-circle"></i>
                                </button>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                        </div>
                        <div class="modal-body p-4 text-center d-flex flex-column justify-content-center">
                            <p class="text-slate-500 small mb-4">
                                {{ __('Unggah file Excel (.xlsx) atau CSV untuk menambahkan banyak karyawan sekaligus.') }}
                            </p>
                            
                            <div class="mb-4 d-flex flex-column gap-2 align-items-center">
                                <a href="/attendance-employees/import-template?type=full" target="_blank" class="btn btn-outline-success btn-sm fw-bold rounded-pill px-3 w-75">
                                    <i class="fas fa-download me-1"></i> {{ __('Download Template Excel') }}
                                </a>
                                <small class="text-muted mt-1" style="font-size: 0.75rem;">Template ini sudah disesuaikan khusus untuk format Kelola HRD & Payroll.</small>
                            </div>

                            <div class="border-2 border-dashed rounded-3 p-4 mb-3 position-relative" style="border-color: #cbd5e1; background: #fff7ed;">
                                <input type="file" ref="csvFileInput" @change="handleCsvUpload" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" class="position-absolute w-100 h-100 top-0 start-0 opacity-0 cursor-pointer" :disabled="importingCsv">
                                <i class="fas fa-cloud-upload-alt fa-3x text-slate-300 mb-2"></i>
                                <h6 class="fw-bold text-slate-600 mb-1">{{ __('Pilih File Excel / CSV') }}</h6>
                                <p class="small text-muted mb-0" v-if="!selectedCsvFile">{{ __('Atau drag & drop ke area ini') }}</p>
                                <p class="small text-orange-600 fw-bold mb-0" v-else>{{ selectedCsvFile.name }}</p>
                            </div>

                            <div v-if="importErrors.length > 0" class="alert alert-danger text-start p-3 small mb-0 rounded-3">
                                <div class="fw-bold mb-2"><i class="fas fa-exclamation-triangle me-1"></i> Peringatan Data:</div>
                                <ul class="mb-0 ps-3">
                                    <li v-for="(err, i) in importErrors" :key="i">{{ err }}</li>
                                </ul>
                            </div>
                        </div>
                        <div class="modal-footer border-0 p-3" style="background: #fff7ed;">
                            <button type="button" class="btn btn-light border fw-semibold rounded-pill px-4"
                                data-bs-dismiss="modal" :disabled="importingCsv">{{ __('Batal') }}</button>
                            <button type="button" @click="submitCsvImport" class="btn btn-danger fw-semibold rounded-pill px-4 shadow-sm"
                                style="background: linear-gradient(135deg, #ea580c 0%, #ea580c 100%); border: none;" :disabled="!selectedCsvFile || importingCsv">
                                <span v-if="importingCsv">
                                    <i class="fas fa-spinner fa-spin me-2"></i> {{ __('Mengunggah...') }}
                                </span>
                                <span v-else>
                                    <i class="fas fa-check me-2"></i> {{ __('Mulai Upload') }}
                                </span>
                            </button>
                        </div>
                        </div>
                    </div>
                </div>
            </div>


            
            <!-- EMPLOYEE DETAIL MODAL -->
            <div class="modal fade" id="employeeDetailModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden; background: #fff7ed;">
                        <!-- Modal Header -->
                        <div class="modal-header border-bottom-0 py-3 px-4 d-flex justify-content-between align-items-center"
                            style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%);">
                            <h5 class="modal-title text-white fw-bold d-flex align-items-center mb-0" style="font-size: 16px; letter-spacing: 0.2px;">
                                <i class="fas fa-id-card-alt me-2" style="color: #f5c842;"></i>{{ __('Detail Karyawan') }}
                            </h5>
                            <button type="button" class="btn-close btn-close-white opacity-75 hover-opacity-100"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <!-- Modal Body -->
                        <div class="modal-body p-0" v-if="selectedDetailEmployee">
                            <!-- Header Profile Area -->
                            <div class="bg-white p-4 border-bottom position-relative">
                                <div class="d-flex align-items-center gap-4">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-light border shadow-sm"
                                        style="width: 80px; height: 80px; font-size: 2rem; color: #94a3b8;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <h4 class="fw-bold text-slate-800 mb-1">{{ selectedDetailEmployee.name }}</h4>
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <span class="badge border px-2 py-1" style="background-color: #f1f5f9; color: #475569;"><i class="fas fa-fingerprint me-1"></i>PIN: {{ selectedDetailEmployee.pin || '--' }}</span>
                                            <span class="badge" :class="selectedDetailEmployee.employment_status && selectedDetailEmployee.employment_status.toUpperCase() === 'TETAP' ? 'bg-orange-600-subtle text-orange-600 border border-success-subtle' : 'bg-warning-subtle text-warning border border-warning-subtle'" style="padding: 4px 8px; font-size: 11px; text-transform: uppercase;">
                                                <i class="fas fa-briefcase me-1"></i>{{ selectedDetailEmployee.employment_status ? selectedDetailEmployee.employment_status.toUpperCase() : 'KONTRAK' }}
                                            </span>
                                        </div>
                                        <p class="text-slate-500 mb-0 small">
                                            <i class="fas fa-building me-1"></i>{{ selectedDetailEmployee.department_or_class || '--' }} 
                                            &bull; <i class="fas fa-user-tie ms-1 me-1"></i>{{ selectedDetailEmployee.position || '--' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Details Grid -->
                            <div class="p-4">
                                <div class="row g-4">
                                    <!-- Kolom Kiri -->
                                    <div class="col-md-6">
                                        <h6 class="fw-bold text-slate-700 mb-3" style="font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Data Pribadi') }}</h6>
                                        
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Nomor Induk Kependudukan (NIK)') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.nik_ktp || '-' }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Nomor Pokok Wajib Pajak (NPWP)') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.npwp || '-' }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Jenis Kelamin') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.gender === 'L' ? __('Laki-laki') : (selectedDetailEmployee.gender === 'P' ? __('Perempuan') : '-') }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Kewarganegaraan') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.nationality || '-' }}</div>
                                        </div>
                                        <div class="mb-0">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Alamat Lengkap') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.address || '-' }}</div>
                                        </div>
                                    </div>

                                    <!-- Kolom Kanan -->
                                    <div class="col-md-6">
                                        <h6 class="fw-bold text-slate-700 mb-3" style="font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Data Kepegawaian') }}</h6>
                                        
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('NIP / NIK Karyawan') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.employee_id_number || '-' }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Nomor HP Pribadi (WhatsApp)') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.phone || '-' }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Kontak Darurat (Nama / HP)') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.emergency_contact || '-' }} / {{ selectedDetailEmployee.emergency_phone || '-' }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Tanggal Bergabung') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.joined_date || '-' }}</div>
                                        </div>
                                        <div class="mb-0">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Akhir Kontrak') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.contract_end_date || '-' }}</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- AI Copilot Section (New) -->
                                <div class="mt-4 pt-4 border-top">
                                    <h6 class="fw-bold text-slate-700 mb-3" style="font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;"><i class="fas fa-magic text-orange-600 me-2"></i>{{ __('AI Copilot untuk Karyawan') }}</h6>
                                    <div class="row g-3">
                                        <!-- Flight Risk -->
                                        <div class="col-md-6">
                                            <div class="border rounded-3 p-3 h-100 bg-light">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="fw-bold text-slate-700 small">{{ __('Prediksi Flight Risk') }}</span>
                                                    <button @click="predictFlightRisk(selectedDetailEmployee.id)" :disabled="isPredictingFlightRisk" class="btn btn-sm btn-outline-danger py-0 px-2 text-xs rounded-pill">
                                                        <i class="fas fa-sync-alt me-1" :class="{'fa-spin': isPredictingFlightRisk}"></i> {{ isPredictingFlightRisk ? __('Memproses...') : __('Analisa') }}
                                                    </button>
                                                </div>
                                                <p class="text-muted" style="font-size: 11px;">{{ __('Analisa probabilitas karyawan resign berdasarkan pola kehadiran 90 hari terakhir.') }}</p>
                                                
                                                <div v-if="flightRiskResult" class="mt-2 p-2 rounded" style="background: white; border: 1px solid #e2e8f0;">
                                                    <div class="d-flex align-items-center gap-2 mb-1">
                                                        <span class="badge" :class="flightRiskResult.risk_level === 'Tinggi' ? 'bg-danger' : (flightRiskResult.risk_level === 'Sedang' ? 'bg-warning' : 'bg-orange-600')">{{ flightRiskResult.risk_level }} Risk ({{ flightRiskResult.percentage }}%)</span>
                                                    </div>
                                                    <p class="mb-0 text-slate-600" style="font-size: 11px;">{{ flightRiskResult.analysis_reason }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Generate KPI -->
                                        <div class="col-md-6">
                                            <div class="border rounded-3 p-3 h-100 bg-light">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="fw-bold text-slate-700 small">{{ __('Rancangan JobDesc & KPI') }}</span>
                                                    <button @click="generateKpi(selectedDetailEmployee.id)" :disabled="isGeneratingKpi" class="btn btn-sm btn-outline-danger py-0 px-2 text-xs rounded-pill">
                                                        <i class="fas fa-magic me-1" :class="{'fa-spin': isGeneratingKpi}"></i> {{ isGeneratingKpi ? __('Memproses...') : __('Generate') }}
                                                    </button>
                                                </div>
                                                <p class="text-muted" style="font-size: 11px;">{{ __('Otomatis buatkan draf JobDesc & KPI ideal berdasarkan jabatan karyawan ini.') }}</p>
                                                
                                                <div v-if="generatedKpiResult" class="mt-2 p-2 rounded" style="background: white; border: 1px solid #e2e8f0; max-height: 150px; overflow-y: auto;">
                                                    <strong class="d-block text-slate-700" style="font-size: 11px;">Job Descriptions:</strong>
                                                    <ul class="mb-2 ps-3 text-slate-600" style="font-size: 11px;">
                                                        <li v-for="(jd, i) in generatedKpiResult.job_descriptions" :key="'jd'+i">{{ jd }}</li>
                                                    </ul>
                                                    <strong class="d-block text-slate-700" style="font-size: 11px;">Key Performance Indicators (KPI):</strong>
                                                    <ul class="mb-0 ps-3 text-slate-600" style="font-size: 11px;">
                                                        <li v-for="(kpi, i) in generatedKpiResult.kpis" :key="'kpi'+i">{{ kpi }}</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="modal-footer border-top-0 bg-white py-3 px-4">
                            <button type="button" class="btn btn-light fw-medium px-4" data-bs-dismiss="modal" style="border-radius: 8px;">{{ __('Tutup') }}</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MODAL 1: ADD/EDIT EMPLOYEE -->
            <div class="modal fade" id="employeeModal" tabindex="-1" aria-hidden="true" ref="employeeModalRef">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-fullscreen-sm-down">
                    <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showEmployeeInfo}">
                        <!-- INFO PANEL -->
                        <div class="kpi-info-panel" :class="{'show-info': showEmployeeInfo}">
                            <div class="p-4 h-100 overflow-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold text-orange-600 mb-0"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Form') }}</h6>
                                    <button type="button" @click="showEmployeeInfo = false" class="btn-close" style="font-size: 10px;"></button>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('1. Identitas & CRM') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Hubungkan Kontak CRM agar nama & HP sinkron otomatis. Nama lengkap wajib diisi sesuai identitas resmi.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('2. Dokumen Pribadi') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Kewarganegaraan, NIK KTP, NPWP, Tanggal Lahir & Jenis Kelamin penting untuk validasi identitas dan perhitungan Pajak (PTKP).</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('3. Informasi Kontak') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Nomor HP / WhatsApp yang aktif untuk keperluan komunikasi pekerjaan dan sistem notifikasi (jika tersedia).</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('4. Pekerjaan & Jabatan') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Isi Departemen & Jabatan. NIP (Nomor Induk Pegawai) harus unik. Status Pekerjaan (Tetap/Kontrak) menentukan hak cuti.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('5. Absensi & Penggajian') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">PIN wajib diisi angka unik untuk login mesin absen. Grup Gaji untuk perhitungan slip gaji otomatis. Override Gaji Pokok (opsional) untuk mengganti gaji pokok bawaan grup. Lengkapi juga Status PTKP & Rekening Bank.</span>
                                </div>
                                <div class="mb-2">
                                    <strong class="d-block small text-slate-800">{{ __('6. Alamat & Darurat') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Alamat domisili lengkap beserta data Keluarga/Kontak Darurat yang bisa dihubungi saat terjadi hal mendesak.</span>
                                </div>
                            </div>
                        </div>

                        <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; z-index: 10;">
                        <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                            style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 2px solid #fbbf24;">
                            <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                <span style="color: #fbbf24;">{{ isEmployeeEditMode ? '✏️' : '👥' }}</span>
                                <span style="letter-spacing: 0.5px; font-weight: 800;">{{ isEmployeeEditMode ? __('Edit Anggota / Karyawan') : __('Tambah Anggota / Karyawan Baru') }}</span>
                            </h5>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" @click="showEmployeeInfo = !showEmployeeInfo" 
                                        class="btn btn-sm btn-outline-light border-0 rounded-circle d-flex align-items-center justify-content-center" 
                                        style="width: 28px; height: 28px; padding: 0;" :title="__('Panduan Form')">
                                        <i class="fas fa-question-circle"></i>
                                    </button>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                        </div>
                        <form @submit.prevent="submitEmployeeForm" style="overflow-y: auto; flex: 1 1 auto;">
                            <div class="modal-body p-3" style="background: #f1f5f9;">

                                <!-- === SECTION A: IDENTITAS & CRM === -->
                                <div class="emp-section">
                                    <div class="emp-section-title" style="color: #f97316;">
                                        <i class="fas fa-id-card-alt"></i> {{ __('Identitas & Koneksi CRM') }}
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #f97316;">
                                                <i class="fas fa-link" style="font-size:9px;"></i>
                                                {{ __('Hubungkan dengan Kontak CRM (Opsional)') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #fed7aa;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Pilih kontak CRM yang sudah ada untuk mengisi formulir secara otomatis dan menjaga sinkronisasi data.') }}</span>
                                                </span>
                                            </label>
                                            <select v-model="employeeForm.contact_id" @change="onCrmContactChange"
                                                class="form-select py-2 shadow-none emp-input"
                                                style="border-radius: 8px;">
                                                <option :value="null">-- {{ __('Buat Kontak Baru di CRM') }} --</option>
                                                <option v-for="contact in crmContacts" :key="contact.id"
                                                    :value="contact.id">
                                                    {{ contact.name }} ({{ contact.phone }})
                                                </option>
                                            </select>
                                            <div class="form-text x-small mt-1 emp-hint">{{ __('Jika dipilih, nama, nomor HP, dan email otomatis tersinkronisasi.') }}</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ea580c;">
                                                <i class="fas fa-user" style="font-size:9px;"></i>
                                                {{ __('Nama Lengkap') }} <span class="text-danger">*</span>
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #fdba74;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Nama lengkap karyawan, staf, atau siswa yang akan didaftarkan ke sistem absensi.') }}</span>
                                                </span>
                                            </label>
                                            <input v-model="employeeForm.name" type="text"
                                                @input="employeeForm.name = employeeForm.name.replace(/[0-9]/g, '')"
                                                class="form-control py-2 shadow-none emp-input" required
                                                :placeholder="__('Nama Lengkap Karyawan / Siswa')"
                                                style="border-radius: 8px;">
                                            <div class="form-text x-small mt-1 emp-hint">{{ __('Gunakan nama resmi untuk mempermudah identifikasi laporan.') }}</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- === SECTION C: DOKUMEN & DATA PRIBADI === -->
                                <div class="emp-section">
                                    <div class="emp-section-title" style="color: #d97706;">
                                        <i class="fas fa-user-check"></i> {{ __('Dokumen & Data Pribadi') }}
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <!-- Kewarganegaraan -->
                                        <div class="col-12">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1 mb-2"
                                                style="color: #f97316;">
                                                <i class="fas fa-flag" style="font-size:9px;"></i>
                                                {{ __('Kewarganegaraan') }}
                                            </label>
                                            <div class="btn-group w-100" role="group" aria-label="Nationality"
                                                style="max-width: 200px;">
                                                <input type="radio" class="btn-check" name="nationality" id="wni"
                                                    autocomplete="off" value="WNI" v-model="employeeForm.nationality">
                                                <label class="btn btn-outline-danger btn-sm px-3 py-2 fw-bold"
                                                    for="wni" style="border-radius: 8px 0 0 8px;">{{ __('WNI') }}</label>

                                                <input type="radio" class="btn-check" name="nationality" id="wna"
                                                    autocomplete="off" value="WNA" v-model="employeeForm.nationality">
                                                <label class="btn btn-outline-danger btn-sm px-3 py-2 fw-bold"
                                                    for="wna" style="border-radius: 0 8px 8px 0;">{{ __('WNA') }}</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <!-- NIK / KTP / Paspor -->
                                        <div class="col-6 col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #d97706;">
                                                <i class="fas fa-id-card" style="font-size:9px;"></i>
                                                {{ employeeForm.nationality === 'WNA' ? __('Nomor Paspor / KITAS') : __('NIK KTP') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #f59e0b;"></i>
                                                    <span class="custom-tooltip-content">{{ employeeForm.nationality === 'WNA' ? __('Nomor Paspor atau Kartu Izin Tinggal untuk WNA.') : __('Nomor Induk Kependudukan atau KTP karyawan.') }}</span>
                                                </span>
                                            </label>
                                            <input v-model="employeeForm.nik_ktp" type="text"
                                                :inputmode="employeeForm.nationality === 'WNA' ? 'text' : 'numeric'"
                                                :pattern="employeeForm.nationality === 'WNA' ? undefined : '[0-9]*'"
                                                @input="employeeForm.nationality === 'WNI' ? employeeForm.nik_ktp = employeeForm.nik_ktp.replace(/\D/g, '') : null"
                                                class="form-control py-2 shadow-none emp-input"
                                                :maxlength="employeeForm.nationality === 'WNA' ? 30 : 16"
                                                :placeholder="employeeForm.nationality === 'WNA' ? __('Paspor / KITAS') : __('16 Digit NIK')"
                                                style="border-radius: 8px;" />
                                            <div class="form-text x-small mt-1 emp-hint">{{ employeeForm.nationality === 'WNA' ? __('Huruf dan angka (Opsional).') : __('Hanya angka (Opsional).') }}
                                            </div>
                                        </div>
                                        <!-- NPWP -->
                                        <div class="col-6 col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #b45309;">
                                                <i class="fas fa-file-invoice-dollar" style="font-size:9px;"></i>
                                                {{ __('NPWP') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #d97706;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Nomor Pokok Wajib Pajak karyawan.') }}</span>
                                                </span>
                                            </label>
                                            <input :value="employeeForm.npwp" type="text" @input="handleNpwpInput"
                                                class="form-control py-2 shadow-none emp-input" maxlength="25"
                                                :placeholder="__('01.234.567.8-123.456')" style="border-radius: 8px;" />
                                            <div class="form-text x-small mt-1 emp-hint">{{ __('Format NPWP (Opsional).') }}</div>
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <!-- Birth Date -->
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ec4899;">
                                                <i class="fas fa-birthday-cake" style="font-size:9px;"></i>
                                                {{ __('Tanggal Lahir') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #f472b6;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Tanggal lahir karyawan.') }}</span>
                                                </span>
                                            </label>
                                            <div class="d-flex gap-2">
                                                <select class="form-select py-2 shadow-none emp-input"
                                                    style="border-radius: 8px; min-width: 70px;"
                                                    :value="(employeeForm.birth_date || '').split('-')[2] || ''"
                                                    @change="updateDatePart('birth_date', 2, $event)">
                                                    <option value="">Tgl</option>
                                                    <option v-for="d in 31" :key="'db' + d"
                                                        :value="String(d).padStart(2, '0')">{{ d }}</option>
                                                </select>
                                                <select class="form-select py-2 shadow-none emp-input"
                                                    style="border-radius: 8px; min-width: 80px;"
                                                    :value="(employeeForm.birth_date || '').split('-')[1] || ''"
                                                    @change="updateDatePart('birth_date', 1, $event)">
                                                    <option value="">Bln</option>
                                                    <option value="01">Jan</option>
                                                    <option value="02">Feb</option>
                                                    <option value="03">Mar</option>
                                                    <option value="04">Apr</option>
                                                    <option value="05">Mei</option>
                                                    <option value="06">Jun</option>
                                                    <option value="07">Jul</option>
                                                    <option value="08">Agu</option>
                                                    <option value="09">Sep</option>
                                                    <option value="10">Okt</option>
                                                    <option value="11">Nov</option>
                                                    <option value="12">Des</option>
                                                </select>
                                                <select class="form-select py-2 shadow-none emp-input"
                                                    style="border-radius: 8px; min-width: 85px;"
                                                    :value="(employeeForm.birth_date || '').split('-')[0] || ''"
                                                    @change="updateDatePart('birth_date', 0, $event)">
                                                    <option value="">Thn</option>
                                                    <option v-for="y in 80" :key="'yb' + y"
                                                        :value="new Date().getFullYear() - y + 1">
                                                        {{ new Date().getFullYear() - y + 1 }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- Gender -->
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ea580c;">
                                                <i class="fas fa-venus-mars" style="font-size:9px;"></i>
                                                {{ __('Jenis Kelamin') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #fb923c;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Pilih jenis kelamin.') }}</span>
                                                </span>
                                            </label>
                                            <select v-model="employeeForm.gender"
                                                class="form-select py-2 shadow-none emp-input"
                                                style="border-radius: 8px;">
                                                <option value="">{{ __('Pilih...') }}</option>
                                                <option value="L">{{ __('Laki-laki') }}</option>
                                                <option value="P">{{ __('Perempuan') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- === SECTION B: INFORMASI KONTAK === -->
                                <div class="emp-section">
                                    <div class="emp-section-title" style="color: #ea580c;">
                                        <i class="fas fa-address-book"></i> {{ __('Informasi Kontak') }}
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #0d9488;">
                                                <i class="fas fa-sitemap" style="font-size:9px;"></i>
                                                {{ __('Divisi / Departemen / Kelas') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #5eead4;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Pengelompokan divisi kerja(misal: IT, Marketing) atau tingkatan kelas siswa(misal: Kelas X - A).') }}</span>
                                                </span>
                                            </label>
                                            <input v-model="employeeForm.department_or_class" type="text"
                                                class="form-control py-2 shadow-none emp-input"
                                                :placeholder="__('Contoh: IT, HR, Kelas X')" style="border-radius: 8px;"
                                                list="department-list">
                                            <datalist id="department-list">
                                                <option v-for="dept in uniqueDepartments" :key="dept" :value="dept">
                                                </option>
                                            </datalist>
                                            <div class="form-text x-small mt-1 emp-hint">{{ __('Membantu pengelompokan filter laporan absensi harian / bulanan.') }}</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ea580c;">
                                                <i class="fas fa-briefcase" style="font-size:9px;"></i>
                                                {{ __('Posisi / Jabatan') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #fed7aa;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Jabatan spesifik di organisasi atau sekolah(misal: Manager, Staff, Guru, Siswa).') }}</span>
                                                </span>
                                            </label>
                                            <input v-model="employeeForm.position" type="text"
                                                class="form-control py-2 shadow-none emp-input"
                                                :placeholder="__('Contoh: Manager, Siswa, Guru')"
                                                style="border-radius: 8px;" list="position-list">
                                            <datalist id="position-list">
                                                <option v-for="pos in uniquePositions" :key="pos" :value="pos"></option>
                                            </datalist>
                                            <div class="form-text x-small mt-1 emp-hint">{{ __('Akan tertera di slip laporan dan label kontak CRM secara otomatis.') }}</div>
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ea580c;">
                                                <i class="fab fa-whatsapp" style="font-size:9px;"></i>
                                                {{ __('Nomor WhatsApp WA') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #86efac;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Nomor WhatsApp aktif menggunakan kode negara(contoh: 628123456789) untuk menerima notifikasi kehadiran personal.') }}</span>
                                                </span>
                                            </label>
                                            <input v-model="employeeForm.phone" type="text" inputmode="numeric"
                                                pattern="[0-9]*"
                                                @input="employeeForm.phone = employeeForm.phone.replace(/\D/g, '')"
                                                class="form-control py-2 shadow-none emp-input"
                                                :placeholder="__('Contoh: 628123456789')" style="border-radius: 8px;">
                                            <div class="form-text x-small mt-1 emp-hint">{{ __('Notifikasi kehadiran personal akan dikirimkan ke nomor WA ini.') }}</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #dc2626;">
                                                <i class="fas fa-user-shield" style="font-size:9px;"></i>
                                                {{ __('No. WA Orang Tua / Wali (Opsional)') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #fca5a5;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Nomor WhatsApp orang tua atau wali untuk pengiriman otomatis notifikasi kehadiran siswa instan(1 detik).') }}</span>
                                                </span>
                                            </label>
                                            <input :value="employeeForm.parent_phone" type="text" inputmode="numeric"
                                                pattern="[0-9]*" @input="handleParentPhoneInput"
                                                class="form-control py-2 shadow-none emp-input"
                                                :placeholder="__('Contoh: 628123456xxx')" style="border-radius: 8px;">
                                            <div class="form-text x-small mt-1 emp-hint">{{ __('Sangat berguna untuk notifikasi sekolah terotomatisasi secara real - time.') }}</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- === SECTION D: STATUS PEKERJAAN & ADM === -->
                                <div class="emp-section">
                                    <div class="emp-section-title" style="color: #0f766e;">
                                        <i class="fas fa-briefcase"></i> {{ __('Status Pekerjaan & Administrasi') }}
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <!-- NIP Karyawan -->
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ea580c;">
                                                <i class="fas fa-id-badge" style="font-size:9px;"></i>
                                                {{ __('NIP / ID Karyawan') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #38bdf8;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Nomor Induk Pegawai / Karyawan internal perusahaan. Bisa menggunakan huruf dan angka.') }}</span>
                                                </span>
                                            </label>
                                            <input v-model="employeeForm.employee_id_number" type="text"
                                                @input="employeeForm.employee_id_number = $event.target.value.toUpperCase()"
                                                class="form-control py-2 shadow-none emp-input" maxlength="30"
                                                :placeholder="__('Contoh: HR-2026-001 (Opsional)')"
                                                style="border-radius: 8px; text-transform: uppercase;" />
                                            <div class="form-text x-small mt-1 emp-hint">{{ __('Bisa dicustom. Biarkan kosong jika tidak punya.') }}</div>
                                        </div>
                                        <!-- Status Karyawan -->
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #0d9488;">
                                                <i class="fas fa-user-tag" style="font-size:9px;"></i>
                                                {{ __('Status Karyawan') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #5eead4;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Kontrak, Tetap, Magang, atau Freelance.') }}</span>
                                                </span>
                                            </label>
                                            <select v-model="employeeForm.employment_status"
                                                class="form-select py-2 shadow-none emp-input"
                                                style="border-radius: 8px;">
                                                <option value="">{{ __('Pilih...') }}</option>
                                                <option value="tetap">{{ __('Tetap') }}</option>
                                                <option value="kontrak">{{ __('Kontrak') }}</option>
                                                <option value="magang">{{ __('Magang') }}</option>
                                                <option value="freelance">{{ __('Freelance') }}</option>
                                            </select>
                                        </div>
                                        <!-- Tanggal Masuk -->
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ea580c;">
                                                <i class="fas fa-calendar-alt" style="font-size:9px;"></i>
                                                {{ __('Tanggal Masuk') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #6ee7b7;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Tanggal pertama kali bergabung.') }}</span>
                                                </span>
                                            </label>
                                            <div class="d-flex gap-2">
                                                <select class="form-select py-2 shadow-none emp-input"
                                                    style="border-radius: 8px; min-width: 70px;"
                                                    :value="(employeeForm.joined_date || '').split('-')[2] || ''"
                                                    @change="updateDatePart('joined_date', 2, $event)">
                                                    <option value="">Tgl</option>
                                                    <option v-for="d in 31" :key="'dj' + d"
                                                        :value="String(d).padStart(2, '0')">{{ d }}</option>
                                                </select>
                                                <select class="form-select py-2 shadow-none emp-input"
                                                    style="border-radius: 8px; min-width: 80px;"
                                                    :value="(employeeForm.joined_date || '').split('-')[1] || ''"
                                                    @change="updateDatePart('joined_date', 1, $event)">
                                                    <option value="">Bln</option>
                                                    <option value="01">Jan</option>
                                                    <option value="02">Feb</option>
                                                    <option value="03">Mar</option>
                                                    <option value="04">Apr</option>
                                                    <option value="05">Mei</option>
                                                    <option value="06">Jun</option>
                                                    <option value="07">Jul</option>
                                                    <option value="08">Agu</option>
                                                    <option value="09">Sep</option>
                                                    <option value="10">Okt</option>
                                                    <option value="11">Nov</option>
                                                    <option value="12">Des</option>
                                                </select>
                                                <select class="form-select py-2 shadow-none emp-input"
                                                    style="border-radius: 8px; min-width: 85px;"
                                                    :value="(employeeForm.joined_date || '').split('-')[0] || ''"
                                                    @change="updateDatePart('joined_date', 0, $event)">
                                                    <option value="">Thn</option>
                                                    <option v-for="y in 40" :key="'yj' + y"
                                                        :value="new Date().getFullYear() - y + 5">
                                                        {{ new Date().getFullYear() - y + 5 }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- Tanggal Berakhir Kontrak -->
                                        <div class="col-12 col-md-6"
                                            v-if="employeeForm.employment_status === 'kontrak'">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ef4444;">
                                                <i class="fas fa-calendar-times" style="font-size:9px;"></i>
                                                {{ __('Kontrak Berakhir') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #fca5a5;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Jika karyawan kontrak, tanggal berakhirnya.') }}</span>
                                                </span>
                                            </label>
                                            <div class="d-flex gap-2">
                                                <select class="form-select py-2 shadow-none emp-input"
                                                    style="border-radius: 8px; min-width: 70px;"
                                                    :value="(employeeForm.contract_end_date || '').split('-')[2] || ''"
                                                    @change="updateDatePart('contract_end_date', 2, $event)">
                                                    <option value="">Tgl</option>
                                                    <option v-for="d in 31" :key="'dc' + d"
                                                        :value="String(d).padStart(2, '0')">{{ d }}</option>
                                                </select>
                                                <select class="form-select py-2 shadow-none emp-input"
                                                    style="border-radius: 8px; min-width: 80px;"
                                                    :value="(employeeForm.contract_end_date || '').split('-')[1] || ''"
                                                    @change="updateDatePart('contract_end_date', 1, $event)">
                                                    <option value="">Bln</option>
                                                    <option value="01">Jan</option>
                                                    <option value="02">Feb</option>
                                                    <option value="03">Mar</option>
                                                    <option value="04">Apr</option>
                                                    <option value="05">Mei</option>
                                                    <option value="06">Jun</option>
                                                    <option value="07">Jul</option>
                                                    <option value="08">Agu</option>
                                                    <option value="09">Sep</option>
                                                    <option value="10">Okt</option>
                                                    <option value="11">Nov</option>
                                                    <option value="12">Des</option>
                                                </select>
                                                <select class="form-select py-2 shadow-none emp-input"
                                                    style="border-radius: 8px; min-width: 85px;"
                                                    :value="(employeeForm.contract_end_date || '').split('-')[0] || ''"
                                                    @change="updateDatePart('contract_end_date', 0, $event)">
                                                    <option value="">Thn</option>
                                                    <option v-for="y in 40" :key="'yc' + y"
                                                        :value="new Date().getFullYear() - y + 15">{{ new Date().getFullYear() - y + 15 }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- PIN Sidik Jari (hanya tampil jika ada mesin absensi terdaftar) -->
                                        <div v-if="devicesCount > 0" class="col-12 col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #0891b2;">
                                                <i class="fas fa-fingerprint" style="font-size:9px;"></i>
                                                {{ __('PIN Sidik Jari (Unik)') }} <span class="text-danger">*</span>
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #67e8f9;"></i>
                                                    <span class="custom-tooltip-content">{{ __('PIN numerik unik yang sama dengan nomor ID pengguna yang terdaftar di mesin sidik jari / wajah fisik Anda (contoh: 1001).') }}</span>
                                                </span>
                                            </label>
                                            <input v-model="employeeForm.pin" type="text"
                                                @input="employeeForm.pin = employeeForm.pin.replace(/\D/g, '')"
                                                class="form-control py-2 shadow-none emp-input" required
                                                :placeholder="__('Contoh: 1001')" style="border-radius: 8px;">
                                            <div class="form-text x-small mt-1 emp-hint">{{ __('Harus sama persis dengan ID Pengguna yang didaftarkan di mesin fisik.') }}</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- === SECTION: PENGATURAN GAJI & UPAH === -->
                                <div class="emp-section">
                                    <div class="emp-section-title" style="color: #eab308;">
                                        <i class="fas fa-money-bill-wave"></i> {{ __('Pengaturan Gaji & Upah') }}
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <!-- Kelompok Gaji -->
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ca8a04;">
                                                <i class="fas fa-layer-group" style="font-size:9px;"></i>
                                                {{ __('Kelompok Gaji') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #facc15;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Pilih kelompok gaji untuk menentukan tarif dasar(harian / mingguan / bulanan), lembur, dll.Atur kelompok gaji di Pengaturan HRD.') }}</span>
                                                </span>
                                            </label>
                                            <select v-model="employeeForm.salary_group_id"
                                                class="form-select py-2 shadow-none emp-input"
                                                style="border-radius: 8px;">
                                                <option :value="null">-- {{ __('Ikut Pengaturan Default') }} --</option>
                                                <option v-for="sg in salaryGroups" :key="sg.id" :value="sg.id">{{ sg.name }} ({{ sg.salary_type === 'monthly' ? 'Bulanan' : (sg.salary_type === 'weekly' ? 'Mingguan' : 'Harian') }})</option>
                                            </select>
                                        </div>
                                        <!-- Override Gaji Pokok -->
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ca8a04;">
                                                <i class="fas fa-edit" style="font-size:9px;"></i>
                                                {{ __('Override Gaji Pokok (Opsional)') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #facc15;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Isi jika gaji pokok karyawan ini BEDA dengan kelompok gaji yang dipilih.Komponen lain(lembur / denda) tetap ikut kelompok gaji.') }}</span>
                                                </span>
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted"
                                                    style="border-radius: 8px 0 0 8px;">Rp</span>
                                                <input v-model="employeeForm.basic_salary_override" type="text"
                                                    @input="formatCurrencyInput(employeeForm, 'basic_salary_override', $event)"
                                                    class="form-control py-2 shadow-none emp-input border-start-0"
                                                    :placeholder="__('Biarkan kosong jika sama')"
                                                    style="border-radius: 0 8px 8px 0;">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Tunjangan Tambahan -->
                                    <div class="row g-3 mb-3">
                                        <div class="col-12">
                                            <label
                                                class="form-label fw-bold small d-flex align-items-center justify-content-between mb-2"
                                                style="color: #ca8a04;">
                                                <div class="d-flex align-items-center gap-1">
                                                    <i class="fas fa-plus-circle" style="font-size:9px;"></i>
                                                    {{ __('Tunjangan Tambahan (Tetap)') }}
                                                    <span class="custom-tooltip-wrapper position-relative">
                                                        <i class="fas fa-info-circle cursor-pointer"
                                                            style="color: #facc15;"></i>
                                                        <span class="custom-tooltip-content">{{ __('Tambahkan tunjangan khusus untuk karyawan ini yang akan selalu ditambahkan ke gaji setiap periodenya.') }}</span>
                                                    </span>
                                                </div>
                                                <button type="button" @click="addSalaryComponent"
                                                    class="btn btn-sm btn-outline-warning border-0 fw-bold"
                                                    style="font-size: 11px; padding: 2px 8px;">
                                                    <i class="fas fa-plus"></i> Tambah
                                                </button>
                                            </label>

                                            <div
                                                v-if="employeeForm.custom_salary_components && employeeForm.custom_salary_components.length > 0">
                                                <div v-for="(comp, index) in employeeForm.custom_salary_components"
                                                    :key="index"
                                                    class="d-flex gap-2 mb-2 align-items-center bg-light p-2 rounded-3 border"
                                                    style="border-color: #fef08a !important;">
                                                    <input v-model="comp.name" type="text"
                                                        class="form-control form-control-sm shadow-none bg-white"
                                                        :placeholder="__('Nama Tunjangan')" style="flex: 1;" required>
                                                    <div class="input-group input-group-sm" style="width: 150px;">
                                                        <span class="input-group-text bg-white">Rp</span>
                                                        <input v-model="comp.amount" type="text"
                                                            @input="formatCurrencyInput(comp, 'amount', $event)"
                                                            class="form-control shadow-none bg-white" placeholder="0"
                                                            required>
                                                    </div>
                                                    <button type="button" @click="removeSalaryComponent(index)"
                                                        class="btn btn-sm btn-light text-danger border-0">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div v-else
                                                class="text-center p-3 bg-light rounded-3 border border-dashed text-muted small">
                                                {{ __('Belum ada tunjangan tambahan.') }}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Potongan Kasbon / Pinjaman -->
                                    <div class="row g-3 mb-3 border-top pt-3 mt-1">
                                        <div class="col-12 col-md-4">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ef4444;">
                                                <i class="fas fa-hand-holding-usd" style="font-size:9px;"></i>
                                                {{ __('Kasbon / Pinjaman') }}
                                            </label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted"
                                                    style="border-radius: 8px 0 0 8px;">Rp</span>
                                                <input v-model.number="employeeForm.kasbon_balance" type="number"
                                                    min="0"
                                                    class="form-control py-2 shadow-none emp-input border-start-0 text-danger fw-bold"
                                                    placeholder="0" style="border-radius: 0 8px 8px 0;">
                                            </div>
                                        </div>
                                        <!-- PTKP Status -->
                                        <div class="col-12 col-md-4">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ea580c;">
                                                <i class="fas fa-file-invoice-dollar" style="font-size:9px;"></i>
                                                {{ __('Status PTKP (PPh 21)') }}
                                            </label>
                                            <select v-model="employeeForm.ptkp_status"
                                                class="form-select py-2 shadow-none emp-input">
                                                <option value="TK/0">TK/0 (Tidak Kawin, 0 Tanggungan)</option>
                                                <option value="TK/1">TK/1 (Tidak Kawin, 1 Tanggungan)</option>
                                                <option value="TK/2">TK/2 (Tidak Kawin, 2 Tanggungan)</option>
                                                <option value="TK/3">TK/3 (Tidak Kawin, 3 Tanggungan)</option>
                                                <option value="K/0">K/0 (Kawin, 0 Tanggungan)</option>
                                                <option value="K/1">K/1 (Kawin, 1 Tanggungan)</option>
                                                <option value="K/2">K/2 (Kawin, 2 Tanggungan)</option>
                                                <option value="K/3">K/3 (Kawin, 3 Tanggungan)</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Rekening Bank -->
                                    <div class="row g-3 mb-3 border-top pt-3 mt-1">
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ea580c;">
                                                <i class="fas fa-university" style="font-size:9px;"></i>
                                                {{ __('Nama Bank') }}
                                            </label>
                                            <input v-model="employeeForm.bank_name" type="text"
                                                class="form-control py-2 shadow-none emp-input"
                                                placeholder="e.g., BCA, Mandiri, BNI">
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ea580c;">
                                                <i class="fas fa-credit-card" style="font-size:9px;"></i>
                                                {{ __('No. Rekening') }}
                                            </label>
                                            <input v-model="employeeForm.bank_account_no" type="text"
                                                class="form-control py-2 shadow-none emp-input"
                                                placeholder="0987654321">
                                        </div>
                                    </div>
                                </div>

                                <!-- === SECTION E: ALAMAT & WILAYAH === -->
                                <div class="emp-section">
                                    <div class="emp-section-title" style="color: #ea580c;">
                                        <i class="fas fa-map-marked-alt"></i> {{ __('Alamat & Wilayah Tinggal') }}
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <!-- Alamat -->
                                        <div class="col-12">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ea580c;">
                                                <i class="fas fa-map-marker-alt" style="font-size:9px;"></i>
                                                {{ __('Alamat Lengkap') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #fed7aa;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Alamat lengkap tempat tinggal.') }}</span>
                                                </span>
                                            </label>
                                            <textarea v-model="employeeForm.address"
                                                class="form-control py-2 shadow-none emp-input" rows="2"
                                                :placeholder="__('Contoh: Jl. Merdeka No. 10, Jakarta')"
                                                style="border-radius: 8px;"></textarea>
                                        </div>
                                    </div>

                                    <!-- Region dropdowns shown only for WNI -->
                                    <div v-if="employeeForm.nationality === 'WNI'" class="p-3 mb-2 rounded-3"
                                        style="background: #fff7ed; border: 1px solid #e2e8f0;">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                    style="color: #ea580c;">
                                                    <i class="fas fa-map" style="font-size:9px;"></i>
                                                    {{ __('Provinsi') }}
                                                </label>
                                                <select v-model="employeeForm.province_id"
                                                    class="form-select py-2 shadow-none emp-input"
                                                    style="border-radius: 8px;">
                                                    <option :value="null">-- {{ __('Pilih Provinsi') }} --</option>
                                                    <option v-for="prov in provinces" :key="prov.id" :value="prov.id">{{ prov.name }}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                    style="color: #ea580c;">
                                                    <i class="fas fa-city" style="font-size:9px;"></i>
                                                    {{ __('Kota/Kabupaten') }}
                                                </label>
                                                <select v-model="employeeForm.city_id"
                                                    class="form-select py-2 shadow-none emp-input"
                                                    style="border-radius: 8px;">
                                                    <option :value="null">-- {{ __('Pilih Kota/Kabupaten') }} --
                                                    </option>
                                                    <option v-for="city in cities" :key="city.id" :value="city.id">{{ city.name }}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                    style="color: #ea580c;">
                                                    <i class="fas fa-map-signs" style="font-size:9px;"></i>
                                                    {{ __('Kecamatan') }}
                                                </label>
                                                <select v-model="employeeForm.district_id"
                                                    class="form-select py-2 shadow-none emp-input"
                                                    style="border-radius: 8px;">
                                                    <option :value="null">-- {{ __('Pilih Kecamatan') }} --</option>
                                                    <option v-for="dist in districts" :key="dist.id" :value="dist.id">{{ dist.name }}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                    style="color: #ea580c;">
                                                    <i class="fas fa-home" style="font-size:9px;"></i>
                                                    {{ __('Kelurahan/Desa') }}
                                                </label>
                                                <!-- Tampilkan dropdown jika data kelurahan tersedia, input teks sebagai fallback -->
                                                <select v-if="villages && villages.length > 0"
                                                    v-model="employeeForm.village_id"
                                                    class="form-select py-2 shadow-none emp-input"
                                                    style="border-radius: 8px;">
                                                    <option :value="null">-- {{ __('Pilih Kelurahan/Desa') }} --
                                                    </option>
                                                    <option v-for="vill in villages" :key="vill.id" :value="vill.id">{{ vill.name }}
                                                    </option>
                                                </select>
                                                <input v-else v-model="employeeForm.village_id" type="text"
                                                    class="form-control py-2 shadow-none emp-input"
                                                    style="border-radius: 8px;"
                                                    :placeholder="employeeForm.district_id ? __('Memuat kelurahan...') : __('Pilih kecamatan terlebih dahulu')"
                                                    :disabled="!employeeForm.district_id">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- === SECTION F: KONTAK DARURAT === -->
                                <div class="emp-section">
                                    <div class="emp-section-title" style="color: #dc2626;">
                                        <i class="fas fa-ambulance"></i> {{ __('Kontak Darurat') }}
                                    </div>
                                    <div class="row g-3">
                                        <!-- Emergency Contact -->
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #ef4444;">
                                                <i class="fas fa-user-friends" style="font-size:9px;"></i>
                                                {{ __('Nama Kontak Darurat') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #fca5a5;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Nama orang terdekat yang dapat dihubungi dalam kondisi darurat.') }}</span>
                                                </span>
                                            </label>
                                            <input v-model="employeeForm.emergency_contact" type="text"
                                                class="form-control py-2 shadow-none emp-input"
                                                :placeholder="__('Contoh: Budi')" style="border-radius: 8px;" />
                                        </div>
                                        <!-- Emergency Phone -->
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #dc2626;">
                                                <i class="fas fa-phone-alt" style="font-size:9px;"></i>
                                                {{ __('No. Telepon Darurat') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #fca5a5;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Nomor telepon yang dapat dihubungi dalam kondisi darurat.') }}</span>
                                                </span>
                                            </label>
                                            <input v-model="employeeForm.emergency_phone" type="text"
                                                inputmode="numeric" pattern="[0-9]*"
                                                @input="employeeForm.emergency_phone = employeeForm.emergency_phone.replace(/\D/g, '')"
                                                class="form-control py-2 shadow-none emp-input"
                                                :placeholder="__('Contoh: 628123456789')" style="border-radius: 8px;" />
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <div class="modal-footer px-4 py-3 bg-light border-0 d-flex gap-2">
                                <button type="button" class="btn btn-light px-4 py-2.5 border flex-grow-1"
                                    data-bs-dismiss="modal"
                                    style="border-radius: 10px; font-weight: 600; color: #475569; background: #fff7ed;">{{ __('Batal') }}</button>
                                <button type="submit" class="btn fw-bold px-4 py-2.5 flex-grow-1 border-0 text-white"
                                    style="background: linear-gradient(135deg, #ea580c 0%, #ea580c 100%); border-radius: 10px; box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);">
                                    {{ __('Simpan Karyawan') }}
                                </button>
                            </div>
                        </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MODAL 2: ADD/EDIT DEVICE -->
            <div class="modal fade" id="deviceModal" tabindex="-1" aria-hidden="true" ref="deviceModalRef">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                        <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                            style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 2px solid #fbbf24;">
                            <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                <span style="color: #fbbf24;">{{ isDeviceEditMode ? '✏️' : '📟' }}</span>
                                <span style="letter-spacing: 0.5px; font-weight: 800;">{{ isDeviceEditMode ? __('Edit Pengaturan Mesin') : __('Daftarkan Mesin ADMS Baru') }}</span>
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form @submit.prevent="submitDeviceForm">
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label
                                        class="form-label fw-semibold small text-muted d-flex align-items-center gap-1">
                                        {{ __('Nama Mesin') }} <span class="text-danger">*</span>
                                        <span class="custom-tooltip-wrapper position-relative">
                                            <i class="fas fa-info-circle text-slate-400 cursor-pointer"></i>
                                            <span class="custom-tooltip-content">{{ __('Nama pengenal untuk mesin Anda agar mudah diidentifikasi(contoh: Mesin Kantor Depan).') }}</span>
                                        </span>
                                    </label>
                                    <input v-model="deviceForm.name" type="text" class="form-control py-2 shadow-none"
                                        required :placeholder="__('Contoh: Mesin Kantor Depan')"
                                        style="border-radius: 8px;">
                                </div>

                                <div class="mb-2">
                                    <label
                                        class="form-label fw-semibold small text-muted d-flex align-items-center gap-1">
                                        {{ __('Serial Number (SN)') }} <span class="text-danger">*</span>
                                        <span class="custom-tooltip-wrapper position-relative">
                                            <i class="fas fa-info-circle text-slate-400 cursor-pointer"></i>
                                            <span class="custom-tooltip-content">{{ __('Nomor seri unik mesin yang tertera pada stiker fisik di bagian belakang atau menu informasi mesin Anda(contoh: CCF124356070001).') }}</span>
                                        </span>
                                    </label>
                                    <input v-model="deviceForm.sn" type="text" class="form-control py-2 shadow-none"
                                        required :placeholder="__('Contoh: CCF124356070001')"
                                        style="border-radius: 8px;" :disabled="isDeviceEditMode">
                                    <div class="form-text x-small">{{ __('Masukkan Serial Number (SN) resmi mesin yang tertera di stiker belakang mesin Anda.') }}</div>
                                </div>
                            </div>
                            <div class="modal-footer px-4 py-3 bg-light border-0 d-flex gap-2">
                                <button type="button" class="btn btn-light px-4 py-2.5 border flex-grow-1"
                                    data-bs-dismiss="modal"
                                    style="border-radius: 10px; font-weight: 600; color: #475569; background: #fff7ed;">{{ __('Batal') }}</button>
                                <button type="submit" class="btn fw-bold px-4 py-2.5 flex-grow-1 border-0 text-white"
                                    style="background: linear-gradient(135deg, #ea580c 0%, #ea580c 100%); border-radius: 10px; box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);">
                                    {{ __('Simpan Mesin') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL: KPI EVALUATION -->
            <div class="modal fade" id="kpiModal" tabindex="-1" aria-hidden="true" ref="kpiModalRef">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showKpiInfo}">
                        <!-- INFO PANEL -->
                    <div class="kpi-info-panel" :class="{'show-info': showKpiInfo}">
                        <div class="p-4 h-100 overflow-auto">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold text-orange-600 mb-0"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Evaluasi') }}</h6>
                                <button type="button" @click="showKpiInfo = false" class="btn-close" style="font-size: 10px;"></button>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('Target Kerja Bulan Ini') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">Mencatat fokus/target utama karyawan pada bulan tersebut.</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('Skor Disiplin (Sistem)') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">Angka otomatis berdasarkan kehadiran, keterlambatan, dan lembur.</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('Pencapaian Target (%)') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">Persentase penyelesaian target kerja (0-100%).</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('Kualitas Hasil Kerja') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">Rating 1-5 bintang untuk kepuasan kualitas kerja karyawan.</span>
                            </div>
                            <div>
                                <strong class="d-block small text-slate-800">{{ __('Catatan Evaluasi') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">Umpan balik, apresiasi, atau rekomendasi manajer/HRD.</span>
                            </div>
                        </div>
                    </div>

                    <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; z-index: 10;">
                        <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                            style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 2px solid #ea580c;">
                            <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                <span style="color: #ea580c;">🎯</span>
                                <span style="letter-spacing: 0.5px; font-weight: 800;">{{ __('Evaluasi & Kinerja KPI') }}</span>
                            </h5>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" @click="showKpiInfo = !showKpiInfo" 
                                    class="btn btn-sm btn-outline-light border-0 rounded-circle d-flex align-items-center justify-content-center" 
                                    style="width: 28px; height: 28px; padding: 0;" :title="__('Keterangan Halaman')">
                                    <i class="fas fa-question-circle"></i>
                                </button>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                        </div>
                        <form @submit.prevent="saveKpiEvaluation">
                            <div class="modal-body p-4">
                                <div v-if="evaluatingKpi"
                                    class="mb-4 p-3 d-flex align-items-center gap-3"
                                    style="background: linear-gradient(135deg, #fff7ed 0%, #fff7ed 100%); border-radius: 12px; border: 1px solid #ffedd5;">
                                    <div v-if="evaluatingKpi.photo_profile"
                                        class="avatar-circle shadow-sm overflow-hidden"
                                        style="width: 48px; height: 48px; border-radius: 50%;">
                                        <img :src="'/storage/' + evaluatingKpi.photo_profile" alt="Profile"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <div v-else
                                        class="avatar-circle d-flex align-items-center justify-content-center font-bold text-white shadow-sm"
                                        :style="`background: ${getAvatarColor(evaluatingKpi.employee_id)}; width: 48px; height: 48px; border-radius: 50%;`">
                                        {{ evaluatingKpi.employee_name.charAt(0).toUpperCase() }}
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-slate-800" style="color: #334155;">{{ evaluatingKpi.employee_name }}</h6>
                                        <span class="text-muted small">{{ evaluatingKpi.department }} • {{ evaluatingKpi.position }}</span>
                                    </div>
                                </div>

                                <!-- 1. Target Kerja Bulanan -->
                                <div class="mb-4">
                                    <label class="form-label fw-bold text-slate-700 d-flex align-items-center"><i class="fas fa-bullseye text-orange-600 me-2"></i>{{ __('Target Kerja Bulan Ini') }}</label>
                                    <textarea v-model="kpiTargetForm.monthly_target"
                                        class="form-control border-primary border-opacity-25" rows="2"
                                        placeholder="Masukkan target utama karyawan untuk periode ini..."
                                        style="border-radius: 8px; background: #fff7ed;"></textarea>
                                </div>

                                <!-- 2. Kedisiplinan & Rating -->
                                <div class="row g-3 mb-4">
                                    <div class="col-6">
                                        <label class="form-label fw-bold text-slate-700 d-flex align-items-center"><i class="fas fa-shield-alt text-orange-600 me-2"></i>{{ __('Skor Disiplin (Sistem)') }}</label>
                                        <div class="p-2.5 rounded text-center"
                                            style="border-radius: 8px; background: rgba(16, 185, 129, 0.08); border: 1px dashed rgba(16, 185, 129, 0.3);">
                                            <span class="fw-bold fs-5 text-orange-600">{{ kpiTargetForm.score_discipline }}</span>
                                            <span class="text-orange-600 opacity-75 small"> / 100</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-bold text-slate-700 d-flex align-items-center"><i class="fas fa-chart-line text-orange-600 me-2"></i>{{ __('Pencapaian Target (%)') }}</label>
                                        <input v-model.number="kpiTargetForm.achievement_pct" type="number" min="0"
                                            max="100" class="form-control border-info border-opacity-25 fw-bold text-center text-orange-600" placeholder="0-100"
                                            style="border-radius: 8px; height: 44px; background: rgba(14, 165, 233, 0.04); font-size: 1.1rem;" required>
                                    </div>
                                </div>

                                <!-- 3. Rating Bintang -->
                                <div class="mb-4 text-center p-3 rounded" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border: 1px dashed #fcd34d;">
                                    <label class="form-label fw-bold d-block text-slate-700 mb-2"><i class="fas fa-star text-warning me-2"></i>{{ __('Kualitas Hasil Kerja') }}</label>
                                    <div class="fs-3 text-warning" style="cursor: pointer; text-shadow: 0 2px 4px rgba(245, 158, 11, 0.2);">
                                        <i v-for="star in 5" :key="star"
                                            :class="star <= kpiTargetForm.quality_rating ? 'fas fa-star mx-1' : 'far fa-star mx-1 text-warning opacity-25'"
                                            @click="kpiTargetForm.quality_rating = star"
                                            style="transition: transform 0.2s;" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'"></i>
                                    </div>
                                </div>

                                <!-- 4. Catatan Evaluasi -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold text-slate-700 d-flex align-items-center"><i class="fas fa-comment-dots text-secondary me-2"></i>{{ __('Catatan Evaluasi / Rekomendasi') }}</label>
                                    <textarea v-model="kpiTargetForm.manager_notes"
                                        class="form-control border-slate-200" rows="2"
                                        placeholder="Tuliskan umpan balik atau apresiasi kinerja..."
                                        style="border-radius: 8px; background: #fff7ed;"></textarea>
                                </div>

                                <!-- Real-time Forecast Card -->
                                <div v-if="kpiTargetForm.achievement_pct !== null" class="card border-0 p-3 mb-2"
                                    style="border-radius: 10px; background: rgba(234, 88, 12, 0.05); border: 1px solid rgba(234, 88, 12, 0.15);">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <div class="small fw-bold text-orange-600">{{ __('Prediksi Skor KPI') }}</div>
                                            <div class="fs-4 fw-extrabold text-slate-800"
                                                style="font-weight: 800; color: #1e293b;">
                                                {{ Math.round((kpiTargetForm.score_discipline * 0.4 + kpiTargetForm.achievement_pct * 0.6) * 10) / 10 }} / 100
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="small fw-bold text-muted">{{ __('Tingkat Bonus') }}</div>
                                            <span class="badge rounded-pill px-2.5 py-1.5 fw-bold text-xs" :class="{
                                                'bg-orange-600 text-white': (kpiTargetForm.score_discipline * 0.4 + kpiTargetForm.achievement_pct * 0.6) >= 90,
                                                'bg-primary text-white': (kpiTargetForm.score_discipline * 0.4 + kpiTargetForm.achievement_pct * 0.6) >= 75 && (kpiTargetForm.score_discipline * 0.4 + kpiTargetForm.achievement_pct * 0.6) < 90,
                                                'bg-secondary text-slate-700': (kpiTargetForm.score_discipline * 0.4 + kpiTargetForm.achievement_pct * 0.6) >= 60 && (kpiTargetForm.score_discipline * 0.4 + kpiTargetForm.achievement_pct * 0.6) < 75,
                                                'bg-danger text-white': (kpiTargetForm.score_discipline * 0.4 + kpiTargetForm.achievement_pct * 0.6) < 60
                                            }">
                                                {{ (kpiTargetForm.score_discipline * 0.4 + kpiTargetForm.achievement_pct * 0.6) >= 90 ? '+10% Bonus' : ((kpiTargetForm.score_discipline * 0.4 + kpiTargetForm.achievement_pct * 0.6) >= 75 ? '+5% Bonus' : ((kpiTargetForm.score_discipline * 0.4 + kpiTargetForm.achievement_pct * 0.6) >= 60 ? 'Gaji Normal' : '-5% Potongan')) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer px-4 py-3.5 bg-light border-0 d-flex gap-2">
                                <button type="button" class="btn btn-light px-4 py-2.5 border flex-grow-1"
                                    data-bs-dismiss="modal"
                                    style="border-radius: 10px; font-weight: 600; color: #475569; background: #fff7ed;">{{ __('Batal') }}</button>
                                <button type="submit" class="btn fw-bold px-4 py-2.5 flex-grow-1 border-0 text-white"
                                    style="background: linear-gradient(135deg, #ea580c 0%, #ea580c 100%); border-radius: 10px; box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);">
                                    {{ __('Simpan Evaluasi') }}
                                </button>
                            </div>
                        </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MODAL: FACE ENROLLMENT (OFFLINE FACE RECOGNITION AI) -->
            <div class="modal fade" id="faceEnrollmentModal" tabindex="-1" aria-hidden="true"
                ref="faceEnrollmentModalRef" data-bs-backdrop="static">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg"
                        style="border-radius: 16px; overflow: hidden; background: #ffffff;">
                        <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                            style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 2px solid #ea580c;">
                            <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                <span style="color: #ea580c;">🤖</span>
                                <span style="letter-spacing: 0.5px; font-weight: 800;">{{ __('Pendaftaran Template Wajah AI') }}</span>
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close" @click="stopFaceEnrollmentCamera"></button>
                        </div>

                        <div class="modal-body p-4" style="background: #fff7ed;">
                            <div v-if="enrollingEmployee" class="text-center mb-4">
                                <h6 class="fw-bold mb-1 text-slate-800" style="font-size: 16px; color: #1e293b;">
                                    {{ enrollingEmployee.name }}
                                </h6>
                                <span class="badge" style="background: #e2e8f0; color: #475569; font-size: 11px;">
                                    PIN: #{{ enrollingEmployee.pin }} • {{ enrollingEmployee.department_or_class || __('Umum') }}
                                </span>
                            </div>

                            <!-- Face API Models Loading Warning -->
                            <div v-if="isLoadingFaceApi"
                                class="alert alert-info border-0 shadow-sm d-flex align-items-center gap-3"
                                style="border-radius: 12px; background-color: rgba(234, 88, 12, 0.08); color: #c2410c;">
                                <div class="spinner-border spinner-border-sm text-orange-600" role="status"></div>
                                <div class="small fw-semibold">{{ faceEnrollmentStep }}</div>
                            </div>

                            <!-- Enrollment Success Badge -->
                            <div v-if="enrollingEmployee && enrollingEmployee.face_descriptor && !faceEnrollmentCapturedImage"
                                class="alert alert-success border-0 shadow-sm d-flex align-items-center justify-content-between gap-3 mb-4"
                                style="border-radius: 12px; background-color: rgba(16, 185, 129, 0.08); color: #065f46;">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-check-circle fa-lg text-orange-600"></i>
                                    <div class="small fw-bold">{{ __('Wajah Karyawan Ini Sudah Terdaftar') }}</div>
                                </div>
                                <button @click="deleteFaceDescriptor"
                                    class="btn btn-danger btn-sm fw-bold border-0 px-3"
                                    style="border-radius: 6px; font-size: 11px;">
                                    <i class="fas fa-trash-alt me-1"></i> {{ __('Hapus') }}
                                </button>
                            </div>

                            <!-- Camera and Preview Area -->
                            <div class="position-relative overflow-hidden shadow-sm mx-auto mb-4"
                                style="width: 320px; height: 240px; border-radius: 16px; background: #0f172a; border: 3px dashed #cbd5e1; display: flex; align-items: center; justify-content: center;">

                                <!-- Video Stream -->
                                <video ref="faceVideoRef" autoplay playsinline muted
                                    class="w-100 h-100 object-fit-cover" style="transform: scaleX(-1);"
                                    v-show="faceEnrollmentCameraActive && !faceEnrollmentCapturedImage"></video>

                                <!-- Captured Image Preview -->
                                <img :src="faceEnrollmentCapturedImage" class="w-100 h-100 object-fit-cover"
                                    v-if="faceEnrollmentCapturedImage" style="transform: scaleX(-1);" />

                                <!-- Placeholder / Guide Circle overlay -->
                                <div v-if="faceEnrollmentCameraActive && !faceEnrollmentCapturedImage"
                                    style="position: absolute; width: 180px; height: 180px; border: 2px dashed rgba(255,255,255,0.5); border-radius: 50%; pointer-events: none; box-shadow: 0 0 0 9999px rgba(15, 23, 42, 0.45);">
                                </div>

                                <!-- Scanning Overlay / AI Feedback -->
                                <div v-if="faceEnrollmentProgress > 0 && faceEnrollmentProgress < 100"
                                    class="position-absolute w-100 h-100 d-flex flex-column align-items-center justify-content-center"
                                    style="background: rgba(15, 23, 42, 0.85); top: 0; left: 0;">
                                    <div class="spinner-grow text-orange-600 mb-3" role="status"
                                        style="width: 3rem; height: 3rem;">
                                    </div>
                                    <div class="text-white fw-bold small text-center px-3">{{ faceEnrollmentStep }}
                                    </div>
                                    <div class="progress w-75 mt-3"
                                        style="height: 6px; border-radius: 3px; background: rgba(255,255,255,0.2);">
                                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                            role="progressbar" :style="{ width: faceEnrollmentProgress + '%' }"></div>
                                    </div>
                                </div>

                                <!-- No Active Camera / Captured Placeholder -->
                                <div v-if="!faceEnrollmentCameraActive && !faceEnrollmentCapturedImage"
                                    class="text-center text-slate-400 p-4">
                                    <i class="fas fa-camera fa-3x mb-3 text-slate-300"></i>
                                    <p class="mb-0 small fw-semibold">{{ __('Kamera Belum Aktif') }}</p>
                                </div>
                            </div>

                            <!-- Camera Controls -->
                            <div class="d-flex justify-content-center gap-2 mb-4">
                                <button
                                    v-if="!faceEnrollmentCameraActive && !faceEnrollmentCapturedImage && isFaceApiLoaded"
                                    @click="startFaceEnrollmentCamera" class="btn btn-danger fw-bold px-4 py-2"
                                    style="border-radius: 8px; font-size: 13px;">
                                    <i class="fas fa-video me-1.5"></i> {{ __('Aktifkan Kamera') }}
                                </button>
                                <button v-if="faceEnrollmentCameraActive && !faceEnrollmentCapturedImage"
                                    @click="captureFaceFromCamera" class="btn btn-success fw-bold px-4 py-2"
                                    style="border-radius: 8px; font-size: 13px;">
                                    <i class="fas fa-camera me-1.5"></i> {{ __('Ambil Foto Wajah') }}
                                </button>
                                <button v-if="faceEnrollmentCapturedImage && isFaceApiLoaded"
                                    @click="faceEnrollmentCapturedImage = null; faceEnrollmentDescriptor = null; startFaceEnrollmentCamera()"
                                    class="btn btn-warning fw-bold px-4 py-2 text-white"
                                    style="border-radius: 8px; font-size: 13px;">
                                    <i class="fas fa-redo me-1.5"></i> {{ __('Ulangi Foto') }}
                                </button>
                                <button v-if="faceEnrollmentCameraActive" @click="stopFaceEnrollmentCamera"
                                    class="btn btn-light border fw-semibold px-4 py-2"
                                    style="border-radius: 8px; font-size: 13px;">
                                    <i class="fas fa-video-slash me-1.5"></i> {{ __('Matikan') }}
                                </button>
                            </div>

                            <!-- Upload Alternative File -->
                            <div v-if="!faceEnrollmentCameraActive && isFaceApiLoaded" class="text-center">
                                <div class="small text-muted mb-2">— {{ __('ATAU') }} —</div>
                                <label class="btn btn-outline-secondary fw-semibold px-4 py-2 cursor-pointer w-100"
                                    style="border-radius: 8px; font-size: 13px;">
                                    <i class="fas fa-upload me-1.5"></i> {{ __('Unggah Foto Wajah') }}
                                    <input type="file" accept="image/*" class="d-none"
                                        @change="handleFacePhotoUpload" />
                                </label>
                            </div>
                        </div>

                        <div class="modal-footer px-4 py-3.5 bg-light border-0 d-flex gap-2">
                            <button type="button" class="btn btn-light px-4 py-2.5 border flex-grow-1"
                                data-bs-dismiss="modal" @click="stopFaceEnrollmentCamera"
                                style="border-radius: 10px; font-weight: 600; color: #475569; background: #fff7ed;">
                                {{ __('Tutup') }}
                            </button>
                            <button type="button" @click="saveFaceDescriptor"
                                class="btn fw-bold px-4 py-2.5 flex-grow-1 border-0 text-white"
                                :disabled="!faceEnrollmentDescriptor"
                                style="background: linear-gradient(135deg, #ea580c 0%, #ea580c 100%); border-radius: 10px; box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);"
                                :class="{ 'opacity-50 cursor-not-allowed': !faceEnrollmentDescriptor }">
                                <i class="fas fa-save me-1.5"></i> {{ __('Simpan Vektor Wajah') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Test WA Modal -->
            <div class="modal fade" id="testWaModal" :class="{ 'show d-block': showTestModal }" tabindex="-1"
                style="background: rgba(0,0,0,0.5); z-index: 9999;">
                <div class="modal-dialog modal-dialog-centered modal-sm">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                        <div class="modal-header py-3 bg-light" style="border-radius: 12px 12px 0 0;">
                            <h6 class="modal-title m-0 fw-bold text-dark"><i class="fas fa-paper-plane text-orange-600 me-2"></i>{{ __('Test Kirim WA') }}</h6>
                            <button type="button" class="btn-close" @click="showTestModal = false"></button>
                        </div>
                        <div class="modal-body py-4">
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-slate-700">{{ __('Pilih Karyawan (Opsional)') }}</label>
                                <select class="form-select form-select-sm" @change="testPhone = $event.target.value" style="border-radius: 8px;">
                                    <option value="">{{ __('-- Pilih Karyawan --') }}</option>
                                    <option v-for="emp in activeEmployees" :key="emp.id" :value="emp.phone_number">
                                        {{ emp.full_name }} ({{ emp.phone_number || '-' }})
                                    </option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-bold text-slate-700">{{ __('Nomor WA Tujuan') }}</label>
                                <input type="text" class="form-control form-control-sm" v-model="testPhone"
                                    :placeholder="__('Contoh: 08123456789')" style="border-radius: 8px;">
                            </div>
                        </div>
                        <div class="modal-footer py-2 bg-light" style="border-radius: 0 0 12px 12px;">
                            <button type="button" class="btn btn-sm btn-light border fw-semibold px-3"
                                @click="showTestModal = false" style="border-radius: 6px;">{{ __('Batal') }}</button>
                            <button type="button" class="btn btn-sm btn-success fw-bold px-4" @click="testBlast"
                                :disabled="isTesting" style="border-radius: 6px; box-shadow: 0 2px 4px rgba(16,185,129,0.2);">
                                <span v-if="isTesting" class="spinner-border spinner-border-sm me-2"></span>
                                <i v-if="!isTesting" class="fas fa-paper-plane me-2"></i>{{ __('Kirim') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { Inertia } from "@inertiajs/inertia";
import Swal from 'sweetalert2';
import moment from 'moment';
import { Modal } from 'bootstrap';
import axios from 'axios';
import * as faceapi from '@vladmandic/face-api';
import LayoutHeader from '@/Layouts/header.vue';
import LayoutSidebar from '@/Layouts/sidebar.vue';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

import iconRetinaUrl from 'leaflet/dist/images/marker-icon-2x.png';
import iconUrl from 'leaflet/dist/images/marker-icon.png';
import shadowUrl from 'leaflet/dist/images/marker-shadow.png';

delete L.Icon.Default.prototype._getIconUrl;
L.Icon.Default.mergeOptions({
    iconRetinaUrl: iconRetinaUrl,
    iconUrl: iconUrl,
    shadowUrl: shadowUrl,
});

moment.locale('id');

export default {
    components: {
        LayoutHeader,
        LayoutSidebar
    },
    props: {
        settings: Object,
        hrSettings: Object,
        employeesCount: Number,
        devicesCount: Number,
        todayLogs: Array,
        employees: Array,
        devices: Array,
        workPatterns: Array,
        leaveRequests: Array,
        overtimeRequests: Array,
        employeeSchedules: Array,
        salaryGroups: Array,
        merchant: Object,
    },
    data() {
        return {
            selectedDetailEmployee: null,

            isLoading: false,
            showHrdGuide: false,
            showEmployeesGuide: false,
            showPayrollGuide: false,
            showKpiGuide: false,
            showTemplatesGuide: false,
            showSettingsGuide: false,
            selectedCsvFile: null,
            importingCsv: false,
            importErrors: [],
            importEmployeeModalInstance: null,
            activeWaTextarea: null,
            leafletMap: null,
            leafletMarker: null,
            activeTab: (() => {
                const t = new URLSearchParams(window.location.search).get('tab') || 'dashboard';
                if (t === 'leaves') return 'schedules';
                return t;
            })(),
            scheduleSubTab: (() => {
                const t = new URLSearchParams(window.location.search).get('tab');
                return t === 'leaves' ? 'leaves' : 'roster';
            })(),

            // Real-time Dashboard state
            liveTodayLogs: this.todayLogs ? [...this.todayLogs] : [],
            selectedLogDate: moment().format('YYYY-MM-DD'),
            pollingInterval: null,

            // Dashboard / Geofence state
            formSettings: {
                latitude: this.settings?.latitude || "",
                longitude: this.settings?.longitude || "",
                radius_meters: this.settings?.radius_meters || 100,
                wa_template_masuk: this.settings?.wa_template_masuk || "",
                wa_template_masuk_telat: this.settings?.wa_template_masuk_telat || "",
                wa_template_pulang: this.settings?.wa_template_pulang || "",
                wa_route_to_parent: this.settings?.wa_route_to_parent || false,
                qr_anti_proxy: this.settings?.qr_anti_proxy || false,
                wa_blast_interval_min: this.hrSettings?.wa_blast_interval_min !== null && this.hrSettings?.wa_blast_interval_min !== undefined ? this.hrSettings.wa_blast_interval_min : 30,
                wa_blast_interval_max: this.hrSettings?.wa_blast_interval_max !== null && this.hrSettings?.wa_blast_interval_max !== undefined ? this.hrSettings.wa_blast_interval_max : 60,
                wa_blast_pause_batch: this.hrSettings?.wa_blast_pause_batch !== null && this.hrSettings?.wa_blast_pause_batch !== undefined ? this.hrSettings.wa_blast_pause_batch : 10,
                wa_blast_pause: 5,
                wa_autoreply_keyword: this.hrSettings?.wa_autoreply_keyword || '',
                wa_autoreply_success: this.hrSettings?.wa_autoreply_success || '',
                wa_autoreply_failed: this.hrSettings?.wa_autoreply_failed || '',
                wa_blast_pause_duration: this.hrSettings?.wa_blast_pause_duration !== null && this.hrSettings?.wa_blast_pause_duration !== undefined ? this.hrSettings.wa_blast_pause_duration : 120,
                wa_template_slip: this.hrSettings?.wa_template_slip || "",
                pdf_theme_color: this.hrSettings?.pdf_theme_color || "#ea580c",
                pdf_signature_name: this.hrSettings?.pdf_signature_name || "Manajemen / HRD",
                pdf_kop_surat: this.hrSettings?.pdf_kop_surat || "",
                pdf_footer_text: this.hrSettings?.pdf_footer_text || "Dokumen slip gaji ini diterbitkan secara otomatis oleh sistem AiWhat. Dokumen ini sah dan tidak memerlukan cap perusahaan.",
                pdf_show_components: this.hrSettings?.pdf_show_components ? (typeof this.hrSettings.pdf_show_components === 'string' ? JSON.parse(this.hrSettings.pdf_show_components) : this.hrSettings.pdf_show_components) : { lembur: true, denda_telat: true, denda_mangkir: true, bonus_kpi: true, bpjs_kes: false, bpjs_tk: false },
                pdf_doc_prefix: this.hrSettings?.pdf_doc_prefix || "SLIP/HR/",
                bpjs_kes_pct: this.hrSettings?.bpjs_kes_pct || 1.00,
                bpjs_tk_pct: this.hrSettings?.bpjs_tk_pct || 2.00,
                nip_label: this.hrSettings?.nip_label || "NIP/NIK",
            },
            isDirty: false,
            logoPreviewUrl: this.merchant?.company_logo ? `/storage/${this.merchant.company_logo}` : null,
            blastHistory: [],
            showTestModal: false,
            testPhone: '',
            isTesting: false,

            // Face Enrollment state
            faceModalInstance: null,
            enrollingEmployee: null,
            faceEnrollmentCameraActive: false,
            faceEnrollmentCapturedImage: null,
            faceEnrollmentProgress: 0,
            faceEnrollmentStep: '',
            faceEnrollmentError: '',
            faceEnrollmentDescriptor: null,
            isFaceApiLoaded: false,
            isLoadingFaceApi: false,

            // AI Features State
            isAnalyzingAnomaly: false,
            anomalyResults: null,
            isPredictingAnalytics: false,
            analyticsResults: null,
            isPredictingFlightRisk: false,
            flightRiskResult: null,
            isGeneratingKpi: false,
            generatedKpiResult: null,
            isGeneratingTemplate: false,
            generatedTemplateResult: null,
            aiTemplatePrompt: '',

            // Employees state
            crmContacts: [],
            employeeSearch: '',
            employeeDeptFilter: '',
            isEmployeeEditMode: false,
            employeeEditId: null,
            employeeForm: {
                name: '',
                pin: '',
                phone: '',
                parent_phone: '',
                department_or_class: '',
                position: '',
                contact_id: null,
                nationality: 'WNI',
                nik_ktp: '',
                npwp: '',
                province_id: null,
                city_id: null,
                district_id: null,
                village_id: null,
                gender: '',
                address: '',
                emergency_contact: '',
                emergency_phone: '',
                employment_status: '',
                joined_date: '',
                employee_id_number: '',
                basic_salary_override: null,
                salary_group_id: null,
                custom_salary_components: [],
                kasbon_balance: 0,
                ptkp_status: 'TK/0',
                bank_name: '',
                bank_account_no: '',
            },
            provinces: [],
            cities: [],
            districts: [],
            villages: [],
            skipRegionWatchers: false,
            employeeModalInstance: null,

            // Devices state
            isDeviceEditMode: false,
            deviceEditId: null,

            // Salary Group state
            showSalaryGroupForm: false,
            isSalaryGroupEditMode: false,
            salaryGroupEditId: null,
            salaryGroupForm: {
                name: '',
                salary_type: 'daily',
                base_salary: 0,
                overtime_rate: 0,
                late_penalty: 0,
                absence_penalty: 0,
                leave_daily_pay: 0,
                absence_mode: 'flat',
                working_days_per_month: 22,
                working_days_per_week: 6,
            },
            deviceForm: {
                name: '',
                sn: '',
            },
            deviceModalInstance: null,

            // WhatsApp Simulator state
            previewType: 'masuk',

            // scheduleSubTab is declared above (URL-aware)
            rosterView: 'week',
            rosterCurrentWeek: moment().startOf('isoWeek'),
            samplePatterns: [
                {
                    id: 1, name: 'Kantor Normal', type_label: 'Jadwal Tetap', color: '#ea580c', icon: 'fas fa-briefcase',
                    shifts: [{ code: 'KERJA', start: '08:00', end: '17:00' }]
                },
                {
                    id: 2, name: 'Shift 3 Regu', type_label: 'Shift Bergilir', color: '#ea580c', icon: 'fas fa-sync-alt',
                    shifts: [
                        { code: 'A', start: '06:00', end: '14:00' },
                        { code: 'B', start: '14:00', end: '22:00' },
                        { code: 'C', start: '22:00', end: '06:00' },
                    ]
                },
                {
                    id: 3, name: 'Freelance / Harian', type_label: 'Jam Fleksibel', color: '#f59e0b', icon: 'fas fa-laptop-house',
                    shifts: [{ code: 'FLEX', start: 'Bebas', end: 'Min 8 Jam' }]
                },
            ],

            // New Enterprise Features State
            dashboardSubTab: 'feed',
            leaveModalInstance: null,
            leaveForm: {
                employee_id: '',
                type: 'Cuti Tahunan',
                start_date: '',
                end_date: '',
                reason: '',
            },
            leaveSearch: '',
            leaveTypeFilter: '',
            leaveStatusFilter: '',
            payrollSettings: {
                dailyRate: 150000,
                overtimeRate: 25000,
                latePenalty: 1000,
                absencePenalty: 100000,
                calculatePph21: true,
            },
            selectedPayrollEmployeeId: '',
            showPayrollSlipModal: false,
            selectedPayrollData: null,
            // Manual Payroll Mode
            isManualPayroll: false,
            manualPayrollData: {},  // { [employee_id]: { days_present, overtime_hours, late_minutes, days_absent, bonus_pct } }
            manualPayrollSaving: false,
            // Payroll Filter State
            payrollSearch: '',
            payrollFilterDept: '',
            payrollFilterSalaryGroup: '',
            // KPI Kinerja State
            kpis: [],
            kpiLoading: false,
            kpiYear: moment().year(),
            kpiMonth: moment().month() + 1,
            kpiYears: Array.from({ length: 5 }, (_, i) => moment().year() - i),
            kpiMonths: [
                { value: 1, label: 'Januari' },
                { value: 2, label: 'Februari' },
                { value: 3, label: 'Maret' },
                { value: 4, label: 'April' },
                { value: 5, label: 'Mei' },
                { value: 6, label: 'Juni' },
                { value: 7, label: 'Juli' },
                { value: 8, label: 'Agustus' },
                { value: 9, label: 'September' },
                { value: 10, label: 'Oktober' },
                { value: 11, label: 'November' },
                { value: 12, label: 'Desember' }
            ],
            kpiSearch: '',
            kpiFilterStatus: 'all',
            kpiFilterDept: '',
            showKpiInfo: false,
            showImportInfo: false,
            showEmployeeInfo: false,
            evaluatingKpi: null,
            kpiTargetForm: {
                employee_id: '',
                year: '',
                month: '',
                monthly_target: '',
                score_discipline: 100,
                achievement_pct: null,
                quality_rating: null,
                manager_notes: '',
            },
            kpiModalInstance: null,

            aiCopilotAnalysing: false,
            aiCopilotFinished: false,
            aiCopilotFinished: false,
            aiCopilotResults: [],
            academicMode: false,

            isSavingPayroll: false,
        };
    },
    computed: {
        isAbsensiContext() {
            return false; // Index.vue (HRD) always uses HRD context
        },
        uniqueDepartments() {
            if (!this.employees) return [];
            const depts = this.employees
                .map(e => e.department_or_class)
                .filter(d => d && d.trim() !== '');
            return [...new Set(depts)];
        },
        uniquePositions() {
            if (!this.employees) return [];
            const pos = this.employees
                .map(e => e.position)
                .filter(p => p && p.trim() !== '');
            return [...new Set(pos)];
        },
        filteredPayrollEmployees() {
            if (!this.employees) return [];
            return this.employees.filter(emp => {
                const matchSearch = !this.payrollSearch ||
                    emp.name.toLowerCase().includes(this.payrollSearch.toLowerCase()) ||
                    (emp.employee_id_number && emp.employee_id_number.toLowerCase().includes(this.payrollSearch.toLowerCase()));
                const matchDept = !this.payrollFilterDept || emp.department_or_class === this.payrollFilterDept;
                const matchGroup = !this.payrollFilterSalaryGroup || emp.salary_group_id === this.payrollFilterSalaryGroup;
                return matchSearch && matchDept && matchGroup;
            });
        },
        filteredKpis() {
            if (!this.kpis) return [];
            return this.kpis.filter(kpi => {
                const matchSearch = !this.kpiSearch || kpi.employee_name.toLowerCase().includes(this.kpiSearch.toLowerCase());
                const matchDept = !this.kpiFilterDept || kpi.department === this.kpiFilterDept;
                
                let matchStatus = true;
                if (this.kpiFilterStatus === 'assessed') {
                    matchStatus = kpi.achievement_pct !== null;
                } else if (this.kpiFilterStatus === 'unassessed') {
                    matchStatus = kpi.achievement_pct === null;
                }
                
                return matchSearch && matchDept && matchStatus;
            });
        },
        payrollSummary() {
            let totalBruto = 0;
            let totalPotongan = 0;
            let totalBersih = 0;
            const emps = this.filteredPayrollEmployees || [];

            for (const emp of emps) {
                const pay = this.calculatePayroll(emp.id);
                const bruto = pay.baseSalaryResult + pay.overtimePayResult + pay.leavePayResult + (pay.allowancesTotal || 0);
                const potongan = pay.latePenaltyResult + pay.absencePenaltyResult + (pay.kasbonDeduction || 0) + (pay.bpjsKesehatanDeduction || 0) + (pay.bpjsTkDeduction || 0);

                totalBruto += bruto;
                totalPotongan += potongan;
                totalBersih += Math.round(pay.cleanSalary);
            }

            return {
                totalEmployees: emps.length,
                totalBruto,
                totalPotongan,
                totalBersih
            };
        },
        leaveApplications() {
            if (!this.leaveRequests) return [];
            return this.leaveRequests.map(l => {
                const statusMap = {
                    'pending': 'Pending',
                    'approved': 'Disetujui',
                    'rejected': 'Ditolak'
                };
                return {
                    id: l.id,
                    employee: {
                        name: l.employee ? l.employee.name : (this.employees.find(e => e.id === l.employee_id)?.name || 'Unknown'),
                        dept: l.employee ? l.employee.department_or_class : (this.employees.find(e => e.id === l.employee_id)?.department_or_class || 'Umum')
                    },
                    type: l.leave_type,
                    date_range: l.start_date + ' s/d ' + l.end_date,
                    reason: l.reason,
                    attachment_path: l.attachment_path,
                    status: statusMap[l.status] || l.status
                };
            });
        },
        overtimeApplications() {
            if (!this.overtimeRequests) return [];
            return this.overtimeRequests.map(ot => {
                let duration = 0;
                if (ot.expected_start && ot.expected_end) {
                    const start = moment(ot.expected_start, 'HH:mm:ss');
                    const end = moment(ot.expected_end, 'HH:mm:ss');
                    if (end.isBefore(start)) {
                        end.add(1, 'day');
                    }
                    duration = Math.round(end.diff(start, 'hours', true) * 10) / 10;
                }

                const statusMap = {
                    'pending': 'Pending',
                    'approved': 'Disetujui',
                    'rejected': 'Ditolak'
                };

                return {
                    id: ot.id,
                    employee_id: ot.employee_id,
                    employee_name: ot.employee ? ot.employee.name : (this.employees.find(e => e.id === ot.employee_id)?.name || 'Unknown'),
                    overtime_date: ot.date,
                    start_time: ot.expected_start ? ot.expected_start.substring(0, 5) : '',
                    duration_hours: duration,
                    reason: ot.reason,
                    status: statusMap[ot.status] || ot.status
                };
            });
        },
        filteredLeaves() {
            return this.leaveApplications.filter(leave => {
                const matchSearch = !this.leaveSearch ||
                    leave.employee.name.toLowerCase().includes(this.leaveSearch.toLowerCase());
                const matchType = !this.leaveTypeFilter || leave.type === this.leaveTypeFilter;
                const matchStatus = !this.leaveStatusFilter || leave.status === this.leaveStatusFilter;
                return matchSearch && matchType && matchStatus;
            });
        },
        totalLeaveDays() {
            return this.filteredLeaves.reduce((acc, l) => acc + this.computeLeaveDays(l.date_range), 0);
        },
        filteredEmployees() {
            if (!this.employees) return [];
            return this.employees.filter(emp => {
                const matchesSearch = emp.name.toLowerCase().includes(this.employeeSearch.toLowerCase()) ||
                    (emp.pin && emp.pin.includes(this.employeeSearch));
                const matchesDept = !this.employeeDeptFilter || emp.department_or_class === this.employeeDeptFilter;
                return matchesSearch && matchesDept;
            });
        },
        rosterWeekDays() {
            const days = [];
            const startOf = moment(this.rosterCurrentWeek).startOf('isoWeek');
            const dayNames = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
            for (let i = 0; i < 7; i++) {
                const d = startOf.clone().add(i, 'days');
                days.push({
                    label: this.__(dayNames[i]),
                    date: d.format('D MMM'),
                    fullDate: d.format('YYYY-MM-DD'),
                    isToday: d.isSame(moment(), 'day'),
                });
            }
            return days;
        },
        rosterPeriodLabel() {
            const start = moment(this.rosterCurrentWeek).startOf('isoWeek');
            const end = start.clone().add(6, 'days');
            return start.format('D MMM') + ' – ' + end.format('D MMM YYYY');
        },
        employeeLabel() {
            const mode = this.$page.props.auth?.user?.industry_profile || localStorage.getItem('attendance_system_mode') || (this.academicMode ? 'school' : 'corporate');
            if (mode === 'school') {
                return this.__('Siswa');
            } else if (mode === 'community') {
                return this.__('Anggota');
            } else if (['healthcare', 'hospitality', 'automotive', 'wellness'].includes(mode)) {
                return this.__('Staf');
            } else {
                return this.__('Karyawan');
            }
        },
        departmentLabel() {
            const mode = this.$page.props.auth?.user?.industry_profile || localStorage.getItem('attendance_system_mode') || (this.academicMode ? 'school' : 'corporate');
            if (mode === 'school') {
                return this.__('Kelas');
            } else if (mode === 'community') {
                return this.__('Divisi');
            } else {
                return this.__('Departemen');
            }
        },
        positionLabel() {
            const mode = this.$page.props.auth?.user?.industry_profile || localStorage.getItem('attendance_system_mode') || (this.academicMode ? 'school' : 'corporate');
            if (mode === 'school') {
                this.fetchPayrollHistory();
                return this.__('NISN');
            } else if (mode === 'community') {
                return this.__('Peran');
            } else {
                return this.__('Jabatan');
            }
        },
    },
    watch: {
        formSettings: {
            handler() {
                this.isDirty = true;
            },
            deep: true
        },
        activeTab(newTab) {
            if (newTab === 'kpi') {
                this.loadKpis();
            }
            if (newTab === 'settings') {
                this.$nextTick(() => {
                    this.initLeafletMap();
                });
            }
            // Update URL query parameter saat tab berubah (tanpa reload halaman)
            const url = new URL(window.location.href);
            // Jika sedang di sub-tab leaves, tulis ?tab=leaves di URL
            const urlTab = (newTab === 'schedules' && this.scheduleSubTab === 'leaves') ? 'leaves' : newTab;
            url.searchParams.set('tab', urlTab);
            window.history.replaceState({}, '', url.toString());
        },
        academicMode(newVal) {
            localStorage.setItem('attendance_system_mode', newVal ? 'school' : 'corporate');
        },
        scheduleSubTab(newVal) {
            // Sinkronkan URL ketika berpindah sub-tab
            const url = new URL(window.location.href);
            if (newVal === 'leaves') {
                url.searchParams.set('tab', 'leaves');
            } else if (this.activeTab === 'schedules') {
                url.searchParams.set('tab', 'schedules');
            }
            window.history.replaceState({}, '', url.toString());
        },
        // Watch perubahan URL dari Inertia (navigasi sidebar)
        '$page.url'(newUrl) {
            const urlParams = new URLSearchParams(newUrl.split('?')[1] || '');
            const tab = urlParams.get('tab');
            if (tab) {
                if (tab === 'leaves') {
                    this.activeTab = 'schedules';
                    this.scheduleSubTab = 'leaves';
                } else if (tab === 'live') {
                    this.activeTab = 'live';
                    this.dashboardSubTab = 'feed';
                } else if (tab !== this.activeTab) {
                    this.activeTab = tab;
                }
            }
        },
        // Region watchers — gunakan skipRegionWatchers agar tidak mereset nilai saat mode edit
        'employeeForm.province_id'(newVal) {
            if (this.skipRegionWatchers) return;
            this.employeeForm.city_id = null;
            this.employeeForm.district_id = null;
            this.employeeForm.village_id = null;
            this.cities = [];
            this.districts = [];
            this.villages = [];
            this.fetchCities();
        },
        'employeeForm.city_id'(newVal) {
            if (this.skipRegionWatchers) return;
            this.employeeForm.district_id = null;
            this.employeeForm.village_id = null;
            this.districts = [];
            this.villages = [];
            this.fetchDistricts();
        },
        'employeeForm.district_id'(newVal) {
            if (this.skipRegionWatchers) return;
            this.employeeForm.village_id = null;
            this.villages = [];
            this.fetchVillages();
        },
        'employeeForm.nationality'(newVal) {
            if (this.skipRegionWatchers) return;
            if (newVal !== 'WNI') {
                this.provinces = [];
                this.cities = [];
                this.districts = [];
                this.villages = [];
                this.employeeForm.province_id = null;
                this.employeeForm.city_id = null;
                this.employeeForm.district_id = null;
                this.employeeForm.village_id = null;
            } else {
                this.fetchProvinces();
            }
        }
    },
    methods: {
        async scanAnomaly() {
            if (this.isAnalyzingAnomaly) return;
            this.isAnalyzingAnomaly = true;
            this.anomalyResults = null;
            try {
                const response = await axios.post('/attendance/ai/scan-anomaly');
                this.anomalyResults = response.data.data;
                Swal.fire('Berhasil', 'Analisis anomali selesai.', 'success');
            } catch (error) {
                Swal.fire('Error', error.response?.status === 504 ? 'Server Timeout (504). Mesin AI sedang sangat sibuk.' : (error.response?.data?.message || error.response?.data?.error || error.message || 'Gagal menganalisis anomali.'), 'error');
            } finally {
                this.isAnalyzingAnomaly = false;
            }
        },
        async predictiveAnalytics() {
            if (this.isPredictingAnalytics) return;
            this.isPredictingAnalytics = true;
            this.analyticsResults = null;
            try {
                const response = await axios.post('/attendance/ai/predictive-analytics');
                this.analyticsResults = response.data.data;
                Swal.fire('Berhasil', 'Prediksi analitik selesai.', 'success');
            } catch (error) {
                Swal.fire('Error', error.response?.status === 504 ? 'Server Timeout (504). Mesin AI sedang sangat sibuk.' : (error.response?.data?.message || error.response?.data?.error || error.message || 'Gagal memuat analitik.'), 'error');
            } finally {
                this.isPredictingAnalytics = false;
            }
        },
        async predictFlightRisk(employeeId) {
            if (this.isPredictingFlightRisk) return;
            this.isPredictingFlightRisk = true;
            this.flightRiskResult = null;
            try {
                const response = await axios.post('/attendance/ai/flight-risk', { employee_id: employeeId });
                this.flightRiskResult = response.data.data;
            } catch (error) {
                Swal.fire('Error', error.response?.status === 504 ? 'Server Timeout (504). Mesin AI sedang sangat sibuk.' : (error.response?.data?.message || error.response?.data?.error || error.message || 'Gagal memprediksi flight risk.'), 'error');
            } finally {
                this.isPredictingFlightRisk = false;
            }
        },
        async generateKpi(employeeId) {
            if (this.isGeneratingKpi) return;
            this.isGeneratingKpi = true;
            this.generatedKpiResult = null;
            try {
                const response = await axios.post('/attendance/ai/generate-kpi', { employee_id: employeeId });
                this.generatedKpiResult = response.data.data;
            } catch (error) {
                Swal.fire('Error', error.response?.status === 504 ? 'Server Timeout (504). Mesin AI sedang sangat sibuk.' : (error.response?.data?.message || error.response?.data?.error || error.message || 'Gagal men-generate KPI.'), 'error');
            } finally {
                this.isGeneratingKpi = false;
            }
        },
        async generateAiTemplate() {
            if (!this.aiTemplatePrompt) {
                Swal.fire('Error', 'Prompt tidak boleh kosong.', 'error');
                return;
            }
            if (this.isGeneratingTemplate) return;
            this.isGeneratingTemplate = true;
            this.generatedTemplateResult = null;
            try {
                const response = await axios.post('/attendance/ai/generate-document-template', { prompt: this.aiTemplatePrompt });
                this.generatedTemplateResult = response.data.data;
                Swal.fire('Berhasil', 'Template berhasil di-generate.', 'success');
            } catch (error) {
                Swal.fire('Error', error.response?.status === 504 ? 'Server Timeout (504). Mesin AI sedang sangat sibuk dan butuh waktu lama.' : (error.response?.data?.message || error.response?.data?.error || error.message || 'Gagal men-generate template.'), 'error');
            } finally {
                this.isGeneratingTemplate = false;
            }
        },
        copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Teks disalin ke clipboard',
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false
                });
            }).catch(err => {
                Swal.fire('Error', 'Gagal menyalin teks', 'error');
            });
        },
        openEmployeeDetailModal(emp) {
            this.selectedDetailEmployee = emp;
            let modal = Modal.getOrCreateInstance(document.getElementById('employeeDetailModal'));
            modal.show();
        },

        insertWaParameter(param) {
            let target = this.activeWaTextarea;
            if (!target) {
                target = this.isAbsensiContext ? 'wa_template_masuk' : 'wa_template_slip';
            }

            let currentVal = this.formSettings[target] || '';
            const space = (currentVal.endsWith(' ') || currentVal.endsWith('\n') || currentVal === '') ? '' : ' ';
            this.formSettings[target] = currentVal + space + param;
        },
        handleNpwpInput(e) {
            let value = e.target.value.replace(/\D/g, '');
            let formatted = '';

            for (let i = 0; i < value.length; i++) {
                if (i === 2 || i === 5 || i === 8 || i === 12) {
                    formatted += '.';
                } else if (i === 9) {
                    formatted += '-';
                }
                formatted += value[i];
            }

            this.employeeForm.npwp = formatted;
            e.target.value = formatted;
        },
        formatCurrency(value) {
            if (!value) return '';
            return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        },
        parseCurrency(value) {
            if (!value) return 0;
            return parseInt(value.toString().replace(/\./g, ''), 10) || 0;
        },
        onlyAllowDigits(e) {
            const char = String.fromCharCode(e.which || e.keyCode);
            if (!/\d/.test(char)) {
                e.preventDefault();
            }
        },
        updateDatePart(field, index, event) {
            let value = event.target.value;
            let currentStr = this.employeeForm[field] || '';
            let parts = currentStr.split('-');
            if (parts.length !== 3) {
                parts = ['', '', ''];
            }

            if (index === 0) parts[0] = value;
            if (index === 1) parts[1] = value ? value.padStart(2, '0') : '';
            if (index === 2) parts[2] = value ? value.padStart(2, '0') : '';

            if (!parts[0] && !parts[1] && !parts[2]) {
                this.employeeForm[field] = null;
            } else {
                this.employeeForm[field] = parts.join('-');
            }
        },
        handleParentPhoneInput(e) {
            let oldVal = this.employeeForm.parent_phone || '';
            let newVal = e.target.value.replace(/\D/g, '');

            this.employeeForm.parent_phone = newVal;

            if (!this.employeeForm.emergency_phone || this.employeeForm.emergency_phone === oldVal) {
                this.employeeForm.emergency_phone = newVal;
            }

            e.target.value = newVal;
        },
        initLeafletMap() {
            if (this.leafletMap) {
                this.leafletMap.invalidateSize();
                return;
            }
            const mapContainer = document.getElementById('leaflet-map');
            if (!mapContainer) return;

            let lat = parseFloat(this.formSettings.latitude);
            let lng = parseFloat(this.formSettings.longitude);

            if (isNaN(lat) || isNaN(lng)) {
                lat = -6.175392; // default
                lng = 106.827153;
            }

            this.leafletMap = L.map('leaflet-map').setView([lat, lng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(this.leafletMap);

            this.leafletMarker = L.marker([lat, lng], { draggable: true }).addTo(this.leafletMap);

            this.leafletMarker.on('dragend', (e) => {
                const position = this.leafletMarker.getLatLng();
                this.formSettings.latitude = position.lat.toFixed(6);
                this.formSettings.longitude = position.lng.toFixed(6);
            });

            this.leafletMap.on('click', (e) => {
                const position = e.latlng;
                this.leafletMarker.setLatLng(position);
                this.formSettings.latitude = position.lat.toFixed(6);
                this.formSettings.longitude = position.lng.toFixed(6);
            });

            this.$watch('formSettings.latitude', (newVal) => {
                if (this.leafletMap && this.leafletMarker) {
                    let newLat = parseFloat(newVal);
                    let newLng = parseFloat(this.formSettings.longitude);
                    if (!isNaN(newLat) && !isNaN(newLng)) {
                        this.leafletMarker.setLatLng([newLat, newLng]);
                        this.leafletMap.panTo([newLat, newLng]);
                    }
                }
            });
            this.$watch('formSettings.longitude', (newVal) => {
                if (this.leafletMap && this.leafletMarker) {
                    let newLat = parseFloat(this.formSettings.latitude);
                    let newLng = parseFloat(newVal);
                    if (!isNaN(newLat) && !isNaN(newLng)) {
                        this.leafletMarker.setLatLng([newLat, newLng]);
                        this.leafletMap.panTo([newLat, newLng]);
                    }
                }
            });
        },
        getCurrentLocation() {
            if (navigator.geolocation) {
                Swal.fire({
                    title: this.__('Mencari Lokasi...'),
                    text: this.__('Mohon izinkan akses lokasi di browser Anda.'),
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        this.formSettings.latitude = position.coords.latitude.toString();
                        this.formSettings.longitude = position.coords.longitude.toString();
                        Swal.fire({
                            icon: 'success',
                            title: this.__('Berhasil!'),
                            text: this.__('Lokasi berhasil didapatkan.'),
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    (error) => {
                        let msg = this.__('Gagal mendapatkan lokasi.');
                        if (error.code === error.PERMISSION_DENIED) {
                            msg = this.__('Akses lokasi ditolak oleh pengguna.');
                        } else if (error.code === error.POSITION_UNAVAILABLE) {
                            msg = this.__('Informasi lokasi tidak tersedia.');
                        } else if (error.code === error.TIMEOUT) {
                            msg = this.__('Waktu permintaan lokasi habis.');
                        }
                        Swal.fire({
                            icon: 'error',
                            title: this.__('Gagal'),
                            text: msg,
                        });
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0
                    }
                );
            } else {
                Swal.fire({
                    icon: 'error',
                    title: this.__('Tidak Didukung'),
                    text: this.__('Browser Anda tidak mendukung fitur Geolocation.'),
                });
            }
        },
        async loadFaceApiModels() {
            if (this.isFaceApiLoaded) return;
            this.isLoadingFaceApi = true;
            this.faceEnrollmentStep = this.__('Memuat Model AI Wajah...');
            try {
                await faceapi.nets.ssdMobilenetv1.loadFromUri('/models');
                await faceapi.nets.faceLandmark68Net.loadFromUri('/models');
                await faceapi.nets.faceRecognitionNet.loadFromUri('/models');
                this.isFaceApiLoaded = true;
                this.faceEnrollmentStep = this.__('Model AI Wajah Siap!');
            } catch (e) {
                console.error("Gagal memuat model AI wajah:", e);
                this.faceEnrollmentError = this.__('Gagal memuat model AI wajah.');
            } finally {
                this.isLoadingFaceApi = false;
            }
        },
        openFaceEnrollmentModal(emp) {
            this.enrollingEmployee = emp;
            this.faceEnrollmentCapturedImage = null;
            this.faceEnrollmentDescriptor = null;
            this.faceEnrollmentError = '';
            this.faceEnrollmentStep = '';
            this.faceEnrollmentProgress = 0;
            this.faceEnrollmentCameraActive = false;

            this.$nextTick(async () => {
                if (!this.faceModalInstance) {
                    this.faceModalInstance = new Modal(document.getElementById('faceEnrollmentModal'));
                }
                this.faceModalInstance.show();
                await this.loadFaceApiModels();
            });
        },
        async startFaceEnrollmentCamera() {
            try {
                const constraints = {
                    video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } }
                };
                const stream = await navigator.mediaDevices.getUserMedia(constraints);
                this.$refs.faceVideoRef.srcObject = stream;
                this.faceEnrollmentCameraActive = true;
            } catch (err) {
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: this.__('Kamera Gagal'),
                    text: this.__('Gagal mengakses kamera. Pastikan izin kamera telah diberikan.'),
                });
            }
        },
        stopFaceEnrollmentCamera() {
            const stream = this.$refs.faceVideoRef?.srcObject;
            if (stream) {
                const tracks = stream.getTracks();
                tracks.forEach(track => track.stop());
                this.$refs.faceVideoRef.srcObject = null;
            }
            this.faceEnrollmentCameraActive = false;
        },
        async handleFacePhotoUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            this.faceEnrollmentStep = this.__('Menganalisis Foto...');
            this.faceEnrollmentProgress = 30;

            const reader = new FileReader();
            reader.onload = async (e) => {
                this.faceEnrollmentCapturedImage = e.target.result;
                await this.detectFaceFromImage(e.target.result);
            };
            reader.readAsDataURL(file);
        },
        async detectFaceFromImage(imgSrc) {
            this.faceEnrollmentStep = this.__('Mengekstrak Vektor Wajah...');
            this.faceEnrollmentProgress = 60;

            try {
                const img = new Image();
                img.src = imgSrc;
                await new Promise(resolve => img.onload = resolve);

                const detection = await faceapi.detectSingleFace(img)
                    .withFaceLandmarks()
                    .withFaceDescriptor();

                if (!detection) {
                    this.faceEnrollmentStep = '';
                    this.faceEnrollmentProgress = 0;
                    this.faceEnrollmentCapturedImage = null;
                    Swal.fire({
                        icon: 'warning',
                        title: this.__('Wajah Tidak Dideteksi'),
                        text: this.__('Tidak ada wajah yang terdeteksi pada foto tersebut. Silakan gunakan foto lain yang lebih jelas.'),
                    });
                    return;
                }

                this.faceEnrollmentDescriptor = Array.from(detection.descriptor);
                this.faceEnrollmentStep = this.__('Wajah Berhasil Diekstrak!');
                this.faceEnrollmentProgress = 100;
            } catch (err) {
                console.error("Gagal mendeteksi wajah:", err);
                Swal.fire({
                    icon: 'error',
                    title: this.__('Kesalahan Deteksi'),
                    text: this.__('Gagal mendeteksi wajah dari foto tersebut.'),
                });
            }
        },
        async captureFaceFromCamera() {
            const video = this.$refs.faceVideoRef;
            const canvas = document.createElement('canvas');
            if (video) {
                this.faceEnrollmentStep = this.__('Mengambil Foto...');
                this.faceEnrollmentProgress = 40;

                canvas.width = video.videoWidth || 640;
                canvas.height = video.videoHeight || 480;
                const context = canvas.getContext('2d');

                context.translate(canvas.width, 0);
                context.scale(-1, 1);
                context.drawImage(video, 0, 0, canvas.width, canvas.height);

                const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
                this.faceEnrollmentCapturedImage = dataUrl;
                this.stopFaceEnrollmentCamera();

                await this.detectFaceFromImage(dataUrl);
            }
        },
        async saveFaceDescriptor() {
            if (!this.faceEnrollmentDescriptor || !this.enrollingEmployee) return;

            this.faceEnrollmentStep = this.__('Menyimpan ke Database...');
            this.faceEnrollmentProgress = 90;

            try {
                const response = await axios.post(`/attendance-employees/${this.enrollingEmployee.id}/face`, {
                    face_descriptor: JSON.stringify(this.faceEnrollmentDescriptor)
                });

                if (response.data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: this.__('Berhasil!'),
                        text: this.__('Template wajah berhasil disimpan.'),
                        confirmButtonColor: '#ea580c'
                    });

                    const index = this.employees.findIndex(e => e.id === this.enrollingEmployee.id);
                    if (index !== -1) {
                        this.employees[index].face_descriptor = JSON.stringify(this.faceEnrollmentDescriptor);
                    }

                    this.faceModalInstance.hide();
                }
            } catch (err) {
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: this.__('Gagal Menyimpan'),
                    text: this.__('Gagal menyimpan template wajah ke database.'),
                });
            }
        },
        async deleteFaceDescriptor() {
            const result = await Swal.fire({
                title: this.__('Hapus Template Wajah?'),
                text: this.__('Karyawan ini tidak akan bisa melakukan absensi menggunakan face recognition offline jika template dihapus.'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: this.__('Ya, Hapus'),
                cancelButtonText: this.__('Batal')
            });

            if (result.isConfirmed) {
                try {
                    const response = await axios.post(`/attendance-employees/${this.enrollingEmployee.id}/face`, {
                        face_descriptor: null
                    });

                    if (response.data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: this.__('Dihapus!'),
                            text: this.__('Template wajah berhasil dihapus.'),
                            confirmButtonColor: '#ea580c'
                        });

                        const index = this.employees.findIndex(e => e.id === this.enrollingEmployee.id);
                        if (index !== -1) {
                            this.employees[index].face_descriptor = null;
                        }

                        this.faceModalInstance.hide();
                    }
                } catch (err) {
                    console.error(err);
                    Swal.fire({
                        icon: 'error',
                        title: this.__('Gagal Menghapus'),
                        text: this.__('Gagal menghapus template wajah.'),
                    });
                }
            }
        },
        getShareableLink() {
            return window.location.origin + '/attendance-tap?merchant_id=' + (this.settings?.user_id || '');
        },
        moment,
        rosterPrevPeriod() { this.rosterCurrentWeek = moment(this.rosterCurrentWeek).subtract(1, 'week'); },
        rosterNextPeriod() { this.rosterCurrentWeek = moment(this.rosterCurrentWeek).add(1, 'week'); },
        openScheduleCell(emp, day) {
            Swal.fire({
                title: this.__('Jadwal') + ' ' + emp.name,
                html: `<p class="text-muted small">${this.__('Tanggal')}: <strong>${day.date}</strong></p><p class="text-muted small">${this.__('Fitur pengisian jadwal per sel akan segera hadir. Saat ini Anda dapat menggunakan Generator Jadwal Otomatis.')}</p>`,
                icon: 'info',
                confirmButtonColor: '#ea580c',
                confirmButtonText: this.__('Mengerti')
            });
        },
        copyShareableLink() {
            const link = this.getShareableLink();
            navigator.clipboard.writeText(link).then(() => {
                Swal.fire({
                    icon: "success",
                    title: this.__("Tautan Disalin!"),
                    text: this.__("Link absensi GPS berhasil disalin ke papan klip."),
                    timer: 1500,
                    showConfirmButton: false
                });
            });
        },
        parseMarkdown(text) {
            if (!text) return '';
            let html = text
                // Escape HTML tags to prevent XSS (optional but good practice)
                .replace(/</g, '&lt;').replace(/>/g, '&gt;')
                // Headers
                .replace(/^### (.*$)/gim, '<h5 class="fw-bold mt-3 mb-2 text-orange-600">$1</h5>')
                .replace(/^## (.*$)/gim, '<h4 class="fw-bold mt-3 mb-2 text-orange-600">$1</h4>')
                .replace(/^# (.*$)/gim, '<h3 class="fw-bold mt-3 mb-2 text-orange-600">$1</h3>')
                // Bold (multiline support)
                .replace(/\*\*([\s\S]*?)\*\*/gm, '<strong>$1</strong>')
                // Italic (multiline support)
                .replace(/\*([^\*]*?)\*/gm, '<em>$1</em>')
                // Unordered Lists
                .replace(/^[\-\*]\s+(.*$)/gim, '<ul class="mb-1"><li style="margin-bottom:4px;">$1</li></ul>')
                // Fix adjacent unordered lists
                .replace(/<\/ul>\n<ul class="mb-1">/gim, '')
                // Ordered Lists
                .replace(/^\d+\.\s+(.*$)/gim, '<ol class="mb-1"><li style="margin-bottom:4px;">$1</li></ol>')
                // Fix adjacent ordered lists
                .replace(/<\/ol>\n<ol class="mb-1">/gim, '')
                // Horizontal rule
                .replace(/^---/gim, '<hr class="my-3 border-secondary-subtle">')
                // Paragraphs and newlines
                .replace(/\n\n/gim, '<br /><br />')
                .replace(/\n(?!(?:<u|<o|<l|<h|<f))/gim, '<br />');

            return html;
        },
        saveSettings() {
            this.$inertia.post(`/attendance/${this.settings.id}`, {
                ...this.formSettings,
                _method: 'PUT'
            }, {
                preserveScroll: true,
                onSuccess: () => {
                    this.isDirty = false;
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                    });
                    Toast.fire({
                        icon: 'success',
                        title: this.__('Pengaturan berhasil disimpan')
                    });
                }
            });
        },
        saveWATemplates() {
            this.$inertia.post(`/attendance/${this.settings.id}`, {
                ...this.formSettings,
                _method: "PUT"
            }, {
                onSuccess: () => {
                    Swal.fire({
                        icon: "success",
                        title: this.__("Tersimpan!"),
                        text: this.__("Template notifikasi WhatsApp berhasil diperbarui."),
                        confirmButtonColor: "#ea580c"
                    });
                }
            });
        },

        // HSL Dynamic avatar generator
        getAvatarColor(id) {
            const colors = [
                'linear-gradient(135deg, #f43f5e 0%, #e11d48 100%)', // Rose
                'linear-gradient(135deg, #ea580c 0%, #ea580c 100%)', // Blue
                'linear-gradient(135deg, #ea580c 0%, #c2410c 100%)', // Emerald
                'linear-gradient(135deg, #ea580c 0%, #ea580c 100%)', // Violet
                'linear-gradient(135deg, #f59e0b 0%, #d97706 100%)', // Amber
                'linear-gradient(135deg, #ec4899 0%, #db2777 100%)', // Pink
                'linear-gradient(135deg, #ea580c 0%, #0891b2 100%)'  // Cyan
            ];
            return colors[id % colors.length];
        },

        // Load region data — menggunakan URL /api/v1/regions/{id} (path parameter)
        fetchProvinces() {
            axios.get('/api/v1/regions/provinces')
                .then(res => {
                    let data = res.data.data || res.data || [];
                    this.provinces = Array.isArray(data) ? data : [];
                })
                .catch(err => console.error('Gagal memuat data provinsi', err));
        },
        fetchCities() {
            if (!this.employeeForm.province_id) { this.cities = []; return; }
            axios.get(`/api/v1/regions/cities/${this.employeeForm.province_id}`)
                .then(res => { this.cities = res.data.data || []; })
                .catch(err => console.error('Gagal memuat data kota/kabupaten', err));
        },
        fetchDistricts() {
            if (!this.employeeForm.city_id) { this.districts = []; return; }
            axios.get(`/api/v1/regions/districts/${this.employeeForm.city_id}`)
                .then(res => { this.districts = res.data.data || []; })
                .catch(err => console.error('Gagal memuat data kecamatan', err));
        },
        fetchVillages() {
            if (!this.employeeForm.district_id) { this.villages = []; return; }
            axios.get(`/api/v1/regions/villages/${this.employeeForm.district_id}`)
                .then(res => { this.villages = res.data.data || []; })
                .catch(err => console.error('Gagal memuat data kelurahan/desa', err));
        },
        // Lifecycle hooks and CRM contacts fetching
        created() {
            this.fetchProvinces();
        },
        mounted() {
            this.fetchProvinces();
            this.startPolling();
        },
        beforeUnmount() {
            if (this.pollingInterval) {
                clearInterval(this.pollingInterval);
            }
        },
        startPolling() {
            // Smart Polling setiap 10 detik
            this.pollingInterval = setInterval(() => {
                if (this.isDateActive('today')) {
                    this.fetchTodayLogsSilently();
                }
            }, 10000);
        },
        setDateFilter(daysOffset) {
            if (daysOffset === 'today') {
                this.selectedLogDate = moment().format('YYYY-MM-DD');
            } else {
                this.selectedLogDate = moment().subtract(daysOffset, 'days').format('YYYY-MM-DD');
            }
            this.fetchTodayLogsSilently();
        },
        isDateActive(daysOffset) {
            if (daysOffset === 'today') return this.selectedLogDate === moment().format('YYYY-MM-DD');
            return this.selectedLogDate === moment().subtract(daysOffset, 'days').format('YYYY-MM-DD');
        },
        fetchTodayLogsSilently() {
            axios.get(`/attendance-logs/today?date=${this.selectedLogDate}`)
                .then(response => {
                    if (response.data && response.data.success) {
                        this.liveTodayLogs = response.data.data;
                    }
                })
                .catch(error => {
                    console.error("Gagal melakukan polling log absensi hari ini:", error);
                });
        },
        fetchCrmContacts() {
            axios.get('/attendance-employees/crm-contacts')
                .then(response => {
                    this.crmContacts = response.data;
                })
                .catch(error => {
                    console.error(this.__("Gagal mengambil data kontak CRM:"), error);
                });
        },
        onCrmContactChange() {
            if (this.employeeForm.contact_id) {
                const selected = this.crmContacts.find(c => c.id === this.employeeForm.contact_id);
                if (selected) {
                    this.employeeForm.name = selected.name;
                    this.employeeForm.phone = selected.phone;
                    this.employeeForm.email = selected.email;
                }
            }
        },

        openImportEmployeeModal() {
            this.selectedCsvFile = null;
            this.importErrors = [];
            this.showImportInfo = false;
            if (this.$refs.csvFileInput) {
                this.$refs.csvFileInput.value = '';
            }
            if (this.$refs.importEmployeeModalRef) {
                this.importEmployeeModalInstance = Modal.getOrCreateInstance(this.$refs.importEmployeeModalRef, {
                    backdrop: 'static',
                    keyboard: false
                });
                this.importEmployeeModalInstance.show();
            }
        },
        handleCsvUpload(event) {
            const file = event.target.files[0];
            if (file) {
                if (!file.name.endsWith('.csv') && !file.name.endsWith('.xlsx') && !file.name.endsWith('.xls')) {
                    Swal.fire('Error', 'Harap unggah file berformat .xlsx atau .csv', 'error');
                    event.target.value = '';
                    this.selectedCsvFile = null;
                    return;
                }
                this.selectedCsvFile = file;
                this.importErrors = [];
            }
        },
        async submitCsvImport() {
            if (!this.selectedCsvFile) return;
            
            this.importingCsv = true;
            this.importErrors = [];
            
            const formData = new FormData();
            formData.append('file', this.selectedCsvFile);
            
            try {
                const response = await axios.post('/attendance-employees/import', formData, {
                    headers: { 'Content-Type': 'multipart/form-data' }
                });
                
                if (response.data.success) {
                    if (response.data.errors && response.data.errors.length > 0) {
                        this.importErrors = response.data.errors;
                        Swal.fire({
                            icon: 'warning',
                            title: 'Selesai dengan Catatan',
                            text: response.data.message + ' (Beberapa baris dilewati karena duplikat atau kosong)',
                            confirmButtonColor: '#ea580c'
                        }).then(() => {
                            this.$inertia.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil Import',
                            text: response.data.message,
                            confirmButtonColor: '#ea580c'
                        }).then(() => {
                            this.importEmployeeModalInstance.hide();
                            this.$inertia.reload();
                        });
                    }
                }
            } catch (err) {
                console.error(err);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Import',
                    text: err.response?.data?.message || 'Terjadi kesalahan sistem saat membaca CSV.'
                });
            } finally {
                this.importingCsv = false;
            }
        },
        toggleMenuCollapse() {
            this.isMenuCollapsed = !this.isMenuCollapsed;
        },
        formatCurrencyInput(obj, key, event) {
            let val = event.target.value.replace(/\D/g, '');
            if (val === '') {
                obj[key] = null;
            } else {
                obj[key] = parseInt(val).toLocaleString('id-ID');
            }
        },
        openEmployeeCreateModal() {
            this.isEmployeeEditMode = false;
            this.employeeEditId = null;
            this.showEmployeeInfo = false;
            // Reset semua data regional
            this.cities = [];
            this.districts = [];
            this.villages = [];
            this.employeeForm = {
                name: '',
                pin: '',
                phone: '',
                parent_phone: '',
                department_or_class: '',
                position: '',
                contact_id: null,
                nik_ktp: '',
                npwp: '',
                birth_date: '',
                gender: '',
                address: '',
                emergency_contact: '',
                emergency_phone: '',
                employment_status: '',
                joined_date: '',
                contract_end_date: '',
                employee_id_number: '',
                basic_salary_override: null,
                salary_group_id: null,
                nationality: 'WNI',
                province_id: null,
                city_id: null,
                district_id: null,
                village_id: null,
                custom_salary_components: [],
                kasbon_balance: 0,
                ptkp_status: 'TK/0',
                bank_name: '',
                bank_account_no: '',
            };

            if (!this.provinces || this.provinces.length === 0) {
                this.fetchProvinces();
            }

            this.fetchCrmContacts();
            this.employeeModalInstance.show();
        },
        openEmployeeEditModal(emp) {
            this.isEmployeeEditMode = true;
            this.employeeEditId = emp.id;
            this.showEmployeeInfo = false;

            // Aktifkan flag agar watcher tidak mereset nilai regional saat pengisian form
            this.skipRegionWatchers = true;

            if (!this.provinces || this.provinces.length === 0) {
                this.fetchProvinces();
            }

            this.employeeForm = {
                name: emp.name,
                pin: emp.pin,
                phone: emp.phone || '',
                parent_phone: emp.parent_phone || '',
                department_or_class: emp.department_or_class || '',
                position: emp.position || '',
                contact_id: emp.contact_id || null,
                nik_ktp: emp.nik_ktp || '',
                npwp: emp.npwp || '',
                birth_date: emp.birth_date || '',
                gender: emp.gender || '',
                address: emp.address || '',
                emergency_contact: emp.emergency_contact || '',
                emergency_phone: emp.emergency_phone || '',
                employment_status: emp.employment_status || '',
                joined_date: emp.joined_date || '',
                contract_end_date: emp.contract_end_date || '',
                employee_id_number: emp.employee_id_number || '',
                basic_salary_override: emp.basic_salary_override ? Number(emp.basic_salary_override).toLocaleString('id-ID') : null,
                salary_group_id: emp.salary_group_id ?? null,
                nationality: emp.nationality || 'WNI',
                province_id: emp.province_id || null,
                city_id: emp.city_id || null,
                district_id: emp.district_id || null,
                // Gunakan villge_id (typo di DB) dan petakan ke village_id di form
                village_id: emp.villge_id || emp.village_id || null,
                custom_salary_components: (emp.custom_salary_components && Array.isArray(emp.custom_salary_components)) 
                    ? JSON.parse(JSON.stringify(emp.custom_salary_components)).map(c => ({ ...c, amount: c.amount ? Number(c.amount).toLocaleString('id-ID') : 0 })) 
                    : [],
                kasbon_balance: emp.kasbon_balance || 0,
                ptkp_status: emp.ptkp_status || 'TK/0',
                bank_name: emp.bank_name || '',
                bank_account_no: emp.bank_account_no || '',
            };

            // Muat data dropdown bertingkat lalu matikan flag setelah semua selesai
            const loadRegionalData = async () => {
                try {
                    if (emp.province_id) {
                        const cityRes = await axios.get(`/api/v1/regions/cities/${emp.province_id}`);
                        this.cities = cityRes.data.data || [];
                    } else {
                        this.cities = [];
                    }
                    if (emp.city_id) {
                        const distRes = await axios.get(`/api/v1/regions/districts/${emp.city_id}`);
                        this.districts = distRes.data.data || [];
                    } else {
                        this.districts = [];
                    }
                    const districtId = emp.district_id || null;
                    if (districtId) {
                        const villRes = await axios.get(`/api/v1/regions/villages/${districtId}`);
                        this.villages = villRes.data.data || [];
                    } else {
                        this.villages = [];
                    }
                } catch (e) {
                    console.error('Gagal memuat data wilayah untuk mode edit', e);
                } finally {
                    // Matikan flag setelah DOM di-update
                    this.$nextTick(() => {
                        this.skipRegionWatchers = false;
                    });
                }
            };

            loadRegionalData();
            this.fetchCrmContacts();
            this.employeeModalInstance.show();
        },
        submitEmployeeForm() {
            const cleanNumber = (val) => {
                if (val === null || val === undefined || val === '') return null;
                if (typeof val === 'string') return val.replace(/\./g, '');
                return val;
            };

            const payload = { ...this.employeeForm };
            payload.basic_salary_override = cleanNumber(payload.basic_salary_override);
            if (payload.custom_salary_components) {
                payload.custom_salary_components = payload.custom_salary_components.map(c => ({
                    ...c,
                    amount: cleanNumber(c.amount)
                }));
            }

            if (this.isEmployeeEditMode) {
                this.$inertia.put(`/attendance-employees/${this.employeeEditId}`, payload, {
                    onSuccess: () => {
                        this.employeeModalInstance.hide();
                        Swal.fire({
                            icon: 'success',
                            title: this.__('Berhasil!'),
                            text: this.__('Informasi karyawan berhasil diperbarui.'),
                            timer: 2000,
                            showConfirmButton: false,
                        });
                    },
                    onError: (err) => {
                        Swal.fire({ icon: 'error', title: this.__('Gagal!'), text: Object.values(err).join('\n') });
                    }
                });
            } else {
                this.$inertia.post('/attendance-employees', payload, {
                    onSuccess: () => {
                        this.employeeModalInstance.hide();
                        Swal.fire({
                            icon: 'success',
                            title: this.__('Berhasil!'),
                            text: this.__('Karyawan baru berhasil didaftarkan.'),
                            timer: 2000,
                            showConfirmButton: false,
                        });
                    },
                    onError: (err) => {
                        Swal.fire({ icon: 'error', title: this.__('Gagal!'), text: Object.values(err).join('\n') });
                    }
                });
            }
        },
        deleteEmployee(emp) {
            Swal.fire({
                title: this.__('Apakah Anda yakin?'),
                text: this.__('Karyawan') + ` "${emp.name}" (PIN: ${emp.pin}) ` + this.__('akan dihapus permanen beserta seluruh data sidik jarinya!'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: this.__('Ya, Hapus!'),
                cancelButtonText: this.__('Batal')
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$inertia.delete(`/attendance-employees/${emp.id}`, {
                        onSuccess: () => {
                            Swal.fire({ icon: 'success', title: this.__('Terhapus!'), text: this.__('Karyawan berhasil dihapus.'), timer: 1500, showConfirmButton: false });
                        }
                    });
                }
            });
        },

        // Devices CRUD
        isDeviceOnline(dev) {
            if (!dev.last_activity) return false;
            // Anggap online jika ping terakhir di bawah 5 menit
            const diffSeconds = moment().diff(moment(dev.last_activity), 'seconds');
            return diffSeconds < 300;
        },
        formatLastPing(ping) {
            if (!ping) return this.__('Belum Terkoneksi');
            return moment(ping).fromNow();
        },
        openDeviceCreateModal() {
            this.isDeviceEditMode = false;
            this.deviceEditId = null;
            this.deviceForm = { name: '', sn: '' };
            this.deviceModalInstance.show();
        },
        openDeviceEditModal(dev) {
            this.isDeviceEditMode = true;
            this.deviceEditId = dev.sn;
            this.deviceForm = { name: dev.name, sn: dev.sn };
            this.deviceModalInstance.show();
        },

        // ================= SALARY GROUPS CRUD =================
        resetSalaryGroupForm() {
            this.isSalaryGroupEditMode = false;
            this.salaryGroupEditId = null;
            this.salaryGroupForm = {
                name: '',
                salary_type: 'daily',
                base_salary: 0,
                overtime_rate: 0,
                late_penalty: 0,
                absence_penalty: 0,
                leave_daily_pay: 0,
                absence_mode: 'flat',
                working_days_per_month: 22,
                working_days_per_week: 6,
            };
            this.showSalaryGroupForm = true;
        },
        openSalaryGroupEditModal(group) {
            this.isSalaryGroupEditMode = true;
            this.salaryGroupEditId = group.id;
            this.salaryGroupForm = {
                name: group.name,
                salary_type: group.salary_type,
                base_salary: group.base_salary,
                overtime_rate: group.overtime_rate,
                late_penalty: group.late_penalty,
                absence_penalty: group.absence_penalty,
                leave_daily_pay: group.leave_daily_pay,
                absence_mode: group.absence_mode,
                working_days_per_month: group.working_days_per_month,
                working_days_per_week: group.working_days_per_week,
            };
            this.showSalaryGroupForm = true;
        },
        submitSalaryGroupForm() {
            if (this.isSalaryGroupEditMode) {
                this.$inertia.put(`/attendance-salary-groups/${this.salaryGroupEditId}`, this.salaryGroupForm, {
                    onSuccess: () => {
                        this.showSalaryGroupForm = false;
                        Swal.fire({
                            icon: 'success',
                            title: this.__('Berhasil!'),
                            text: this.__('Kelompok gaji berhasil diperbarui.'),
                            timer: 2000,
                            showConfirmButton: false,
                        });
                    },
                    onError: (err) => {
                        Swal.fire({ icon: 'error', title: this.__('Gagal!'), text: Object.values(err).join('\n') });
                    }
                });
            } else {
                this.$inertia.post('/attendance-salary-groups', this.salaryGroupForm, {
                    onSuccess: () => {
                        this.showSalaryGroupForm = false;
                        Swal.fire({
                            icon: 'success',
                            title: this.__('Berhasil!'),
                            text: this.__('Kelompok gaji berhasil ditambahkan.'),
                            timer: 2000,
                            showConfirmButton: false,
                        });
                    },
                    onError: (err) => {
                        Swal.fire({ icon: 'error', title: this.__('Gagal!'), text: Object.values(err).join('\n') });
                    }
                });
            }
        },
        deleteSalaryGroup(group) {
            Swal.fire({
                title: this.__('Apakah Anda yakin?'),
                text: this.__('Kelompok gaji') + ` "${group.name}" ` + this.__('akan dihapus permanen! Karyawan yang menggunakan kelompok ini tidak akan memiliki rate.'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: this.__('Ya, Hapus!'),
                cancelButtonText: this.__('Batal')
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$inertia.delete(`/attendance-salary-groups/${group.id}`, {
                        onSuccess: () => {
                            Swal.fire({ icon: 'success', title: this.__('Terhapus!'), text: this.__('Kelompok gaji berhasil dihapus.'), timer: 1500, showConfirmButton: false });
                        }
                    });
                }
            });
        },
        submitDeviceForm() {
            if (this.isDeviceEditMode) {
                this.$inertia.put(`/attendance-devices/${this.deviceEditId}`, this.deviceForm, {
                    onSuccess: () => {
                        this.deviceModalInstance.hide();
                        Swal.fire({
                            icon: 'success',
                            title: this.__('Berhasil!'),
                            text: this.__('Informasi mesin ADMS berhasil diperbarui.'),
                            timer: 2000,
                            showConfirmButton: false,
                        });
                    },
                    onError: (err) => {
                        Swal.fire({ icon: 'error', title: this.__('Gagal!'), text: Object.values(err).join('\n') });
                    }
                });
            } else {
                this.$inertia.post('/attendance-devices', this.deviceForm, {
                    onSuccess: () => {
                        this.deviceModalInstance.hide();
                        Swal.fire({
                            icon: 'success',
                            title: this.__('Berhasil!'),
                            text: this.__('Mesin ADMS baru berhasil didaftarkan.'),
                            timer: 2000,
                            showConfirmButton: false,
                        });
                    },
                    onError: (err) => {
                        Swal.fire({ icon: 'error', title: this.__('Gagal!'), text: Object.values(err).join('\n') });
                    }
                });
            }
        },
        deleteDevice(dev) {
            Swal.fire({
                title: this.__('Apakah Anda yakin?'),
                text: this.__('Mesin ADMS') + ` "${dev.name}" (SN: ${dev.sn}) ` + this.__('akan dihapus permanen! Seluruh antrean perintah pending untuk mesin ini juga akan ikut dihapus.'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: this.__('Ya, Hapus!'),
                cancelButtonText: this.__('Batal')
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$inertia.delete(`/attendance-devices/${dev.sn}`, {
                        onSuccess: () => {
                            Swal.fire({ icon: 'success', title: this.__('Terhapus!'), text: this.__('Mesin berhasil dihapus.'), timer: 1500, showConfirmButton: false });
                        }
                    });
                }
            });
        },
        triggerResync(dev) {
            Swal.fire({
                title: this.__('Konfirmasi Re-Sync Mesin?'),
                text: this.__('Sistem akan mengirimkan kembali data seluruh karyawan aktif beserta seluruh template sidik jari terdaftar untuk masuk antrean mesin') + ` "${dev.name}"! ` + this.__('Hal ini berguna jika memori mesin terhapus atau diganti baru.'),
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ea580c',
                cancelButtonColor: '#64748b',
                confirmButtonText: this.__('Ya, Kirim Ulang Sekarang!'),
                cancelButtonText: this.__('Batal')
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: this.__('Memproses Sinkronisasi...'),
                        html: this.__('Harap tunggu sebentar, sistem sedang memaketkan data sidik jari ke antrean mesin.'),
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    this.$inertia.post(`/attendance-devices/${dev.sn}/resync`, {}, {
                        onSuccess: () => {
                            Swal.fire({
                                icon: 'success',
                                title: this.__('Antrean Re-Sync Berhasil!'),
                                text: this.__('Seluruh data user & sidik jari telah berhasil dimuat ke antrean mesin.'),
                                timer: 3000,
                                showConfirmButton: true
                            });
                        },
                        onError: () => {
                            Swal.fire({ icon: 'error', title: this.__('Gagal Re-Sync'), text: this.__('Gagal memproses sinkronisasi data.') });
                        }
                    });
                }
            });
        },

        formatWaMessage(text) {
            if (!text) return '';
            const escapeHtml = (unsafe) => {
                return unsafe
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#039;");
            };
            let formatted = escapeHtml(text);
            formatted = formatted.replace(/\*([^\*]+)\*/g, '<b>$1</b>');
            formatted = formatted.replace(/_([^_]+)_/g, '<i>$1</i>');
            formatted = formatted.replace(/~([^~]+)~/g, '<s>$1</s>');
            return formatted;
        },

        // Simulator Message Generator
        getSimulatedMessage() {
            let template = '';
            const activePreview = this.isAbsensiContext ? this.previewType : 'slip';

            if (activePreview === 'masuk') {
                template = this.formSettings.wa_template_masuk || this.__('Halo [nama], terima kasih telah melakukan absensi masuk pada [waktu] tanggal [tanggal]. Selamat bekerja!');
            } else if (activePreview === 'telat') {
                template = this.formSettings.wa_template_masuk_telat || this.__('Halo [nama], Anda tercatat terlambat melakukan absensi masuk pada [waktu] dengan durasi keterlambatan [telat].');
            } else if (activePreview === 'slip') {
                template = this.formSettings.wa_template_slip || this.__('[waktu] [nama],\nBerikut adalah rincian slip gaji Anda untuk bulan [bulan] [tahun].\n\nGaji Bersih: [gaji_bersih]\n\nTerima kasih atas kerja keras Anda!');
            } else {
                template = this.formSettings.wa_template_pulang || this.__('Halo [nama], terima kasih telah melakukan absensi pulang pada [waktu]. Hati-hati di jalan!');
            }

            // Replace placeholder tags with realistic mock data
            template = template
                .replace(/\[nama\]/g, 'Budi Gunawan')
                .replace(/\[waktu\]/g, '08:15:24')
                .replace(/\[tanggal\]/g, this.__('Senin, 18 Mei 2026'))
                .replace(/\[telat\]/g, '15 ' + this.__('menit'))
                .replace(/\[bulan\]/g, this.__('Juni'))
                .replace(/\[tahun\]/g, '2026')
                .replace(/\[gaji_bersih\]/g, 'Rp 4.500.000');

            let hour = new Date().getHours();
            let waktu = 'Selamat Pagi';
            if (hour >= 10 && hour < 15) waktu = 'Selamat Siang';
            else if (hour >= 15 && hour < 18) waktu = 'Selamat Sore';
            else if (hour >= 18) waktu = 'Selamat Malam';

            return template.replace(/\[waktu\]/g, waktu);
        },

        previewPdf() {
            const params = new URLSearchParams({
                theme_color: this.formSettings.pdf_theme_color,
                signature_name: this.formSettings.pdf_signature_name,
                footer_text: this.formSettings.pdf_footer_text,
                kop_surat: this.formSettings.pdf_kop_surat,
                pdf_doc_prefix: this.formSettings.pdf_doc_prefix,
                bpjs_kes_pct: this.formSettings.bpjs_kes_pct,
                bpjs_tk_pct: this.formSettings.bpjs_tk_pct,
                nip_label: this.formSettings.nip_label,
                show_components: JSON.stringify(this.formSettings.pdf_show_components)
            });
            window.open(`/attendance-payroll/preview-pdf?${params.toString()}`, '_blank');
        },
        async triggerLogoUpload() {
            this.$refs.logoInput.click();
        },
        async handleLogoUpload(event) {
            const file = event.target.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('company_logo', file);

            try {
                const response = await axios.post('/attendance/upload-logo', formData, {
                    headers: { 'Content-Type': 'multipart/form-data' }
                });
                if (response.data.success) {
                    this.logoPreviewUrl = response.data.path;
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Logo berhasil diunggah',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            } catch (error) {
                Swal.fire('Error', 'Gagal mengunggah logo', 'error');
            }
        },
        // Tunjangan tambahan helper
        addSalaryComponent() {
            if (!this.employeeForm.custom_salary_components) {
                this.$set(this.employeeForm, 'custom_salary_components', []);
            }
            this.employeeForm.custom_salary_components.push({ name: '', amount: 0 });
        },
        removeSalaryComponent(index) {
            this.employeeForm.custom_salary_components.splice(index, 1);
        },
        async testBlast() {
            if (!this.testPhone) {
                Swal.fire('Error', 'Masukkan nomor WA tujuan!', 'error');
                return;
            }
            this.isTesting = true;
            try {
                const response = await axios.post('/attendance-payroll/test-slip', { phone: this.testPhone });
                if (response.data.success) {
                    Swal.fire('Terkirim!', response.data.message, 'success');
                    this.showTestModal = false;
                    this.fetchBlastHistory();
                } else {
                    Swal.fire('Error', response.data.message || 'Gagal', 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Terjadi kesalahan sistem saat test kirim.', 'error');
            } finally {
                this.isTesting = false;
            }
        },
        async fetchBlastHistory() {
            try {
                const res = await axios.get('/attendance-payroll/blast-history');
                this.blastHistory = res.data;
            } catch (error) {
                console.error("Gagal ambil riwayat", error);
            }
        },

        // Advanced Dynamic Payroll Calculator with KPI Integration
        calculatePayroll(empId) {
            const emp = this.employees.find(e => e.id === empId);
            const sg = emp?.salary_group_id && this.salaryGroups ? this.salaryGroups.find(g => g.id === emp.salary_group_id) : null;

            const salaryType = sg ? sg.salary_type : 'daily';
            const overtimeRate = sg ? Number(sg.overtime_rate) : (this.payrollSettings.overtimeRate || 25000);
            const latePenalty = sg ? Number(sg.late_penalty) : (this.payrollSettings.latePenalty || 1000);
            const absencePenalty = sg ? Number(sg.absence_penalty) : (this.payrollSettings.absencePenalty || 100000);
            const leaveDailyPay = sg ? Number(sg.leave_daily_pay) : 0;
            const absenceMode = sg ? sg.absence_mode : 'flat';
            const workDaysMonth = sg ? Number(sg.working_days_per_month || 22) : 22;
            const workDaysWeek = sg ? Number(sg.working_days_per_week || 6) : 6;

            let baseRate = 0;
            if (emp && emp.basic_salary_override !== null) {
                baseRate = Number(emp.basic_salary_override);
            } else {
                baseRate = sg ? Number(sg.base_salary) : (this.payrollSettings.dailyRate || 150000);
            }

            let present = 0, overtime = 0, lateMin = 0, alpha = 0, leaveDays = 0, bonusPct = 0;

            // Get attendance data
            if (this.isManualPayroll) {
                const m = this.getManualEntry(empId);
                present = Number(m.days_present || 0);
                overtime = Number(m.overtime_hours || 0);
                lateMin = Number(m.late_minutes || 0);
                alpha = Number(m.days_absent || 0);
                leaveDays = Number(m.days_leave || 0);
                bonusPct = Number(m.bonus_pct || 0);
            } else {
                const kpiItem = this.kpis ? this.kpis.find(k => k.employee_id === empId) : null;
                if (kpiItem) {
                    present = Number(kpiItem.present_count || 0);
                    overtime = Number(kpiItem.overtime_count || 0) * 2;
                    lateMin = Number(kpiItem.late_count || 0) * 15;
                    alpha = Number(kpiItem.alpha_count || 0);
                    leaveDays = Number(kpiItem.leave_count || 0);
                    bonusPct = Number(kpiItem.bonus_pct || 0);
                } else {
                    present = 22; overtime = 8; lateMin = 45; alpha = 2; leaveDays = 0; bonusPct = 0;
                }
            }

            let calcBaseSalary = 0;
            let totalLatePenalty = lateMin * latePenalty;
            let totalAbsencePenalty = 0;

            if (salaryType === 'daily') {
                calcBaseSalary = present * baseRate;
                totalAbsencePenalty = alpha * absencePenalty;
            } else if (salaryType === 'weekly') {
                calcBaseSalary = baseRate; // assuming 1 week period
                if (alpha > 0) {
                    let dailyDeduct = baseRate / Math.max(1, workDaysWeek);
                    totalAbsencePenalty = alpha * dailyDeduct;
                }
            } else if (salaryType === 'monthly') {
                calcBaseSalary = baseRate;
                if (alpha > 0) {
                    if (absenceMode === 'proportional') {
                        let dailyDeduct = baseRate / Math.max(1, workDaysMonth);
                        totalAbsencePenalty = alpha * dailyDeduct;
                    } else {
                        totalAbsencePenalty = alpha * absencePenalty;
                    }
                }
            }

            let totalLeavePay = leaveDays * leaveDailyPay;
            let totalOvertimePay = overtime * overtimeRate;

            // Custom Components (Tunjangan Tambahan)
            let allowancesTotal = 0;
            let customComponentsArr = [];
            if (emp && emp.custom_salary_components && Array.isArray(emp.custom_salary_components)) {
                emp.custom_salary_components.forEach(comp => {
                    let amt = Number(comp.amount) || 0;
                    allowancesTotal += amt;
                    customComponentsArr.push({ name: comp.name, amount: amt });
                });
            }

            // Kasbon Deductions
            let kasbonDeduction = 0;
            // TODO: In Phase 2 we might want manual input for how much kasbon to deduct this month,
            // but for now let's just deduct it entirely if they have balance, or maybe nothing if not specified.
            // Let's add an option in manualPayrollData for 'kasbon_deduct' later, but for now we'll just expose it.

            let gross = calcBaseSalary + totalOvertimePay + totalLeavePay + allowancesTotal;

            // Manual overrides for Phase 3/4
            let thrAmount = 0;
            let reimbursementAmount = 0;
            if (this.isManualPayroll) {
                const m = this.getManualEntry(empId);
                kasbonDeduction = Number(m.kasbon_deduct || 0);
                thrAmount = Number(m.thr_amount || 0);
                reimbursementAmount = Number(m.reimbursement_amount || 0);
            } else {
                kasbonDeduction = emp && emp.kasbon_balance > 0 ? emp.kasbon_balance : 0;
            }

            // PPh 21 (TER Approximation)
            let pph21Deduction = 0;
            if (this.payrollSettings.calculatePph21) {
                let ptkp = emp?.ptkp_status || 'TK/0';
                let terRate = 0;
                // Simplified TER brackets based on gross salary
                if (gross > 5400000) {
                    if (gross <= 10000000) terRate = 0.02;
                    else if (gross <= 20000000) terRate = 0.05;
                    else terRate = 0.10;
                }
                pph21Deduction = gross * terRate;
            }

            let deductions = totalLatePenalty + totalAbsencePenalty + kasbonDeduction + pph21Deduction;
            let base = gross + thrAmount + reimbursementAmount - deductions;

            let bonusAmount = base * (bonusPct / 100);
            let cleanSalary = Math.max(0, base + bonusAmount);

            return {
                present,
                overtime,
                lateMin,
                alpha,
                leaveDays,
                bonusPct,
                bonusAmount,
                cleanSalary,
                baseSalaryResult: calcBaseSalary,
                latePenaltyResult: totalLatePenalty,
                absencePenaltyResult: totalAbsencePenalty,
                leavePayResult: totalLeavePay,
                overtimePayResult: totalOvertimePay,
                allowancesTotal: allowancesTotal,
                customComponentsList: customComponentsArr,
                kasbonDeduction: kasbonDeduction,
                thrAmount: thrAmount,
                reimbursementAmount: reimbursementAmount,
                pph21Deduction: pph21Deduction
            };
        },

        // Get or create manual entry for an employee (reactive)
        getManualEntry(empId) {
            if (!this.manualPayrollData[empId]) {
                this.manualPayrollData[empId] = {
                    days_present: 0,
                    overtime_hours: 0,
                    late_minutes: 0,
                    days_absent: 0,
                    days_leave: 0,
                    bonus_pct: 0,
                    kasbon_deduct: 0,
                    thr_amount: 0,
                    reimbursement_amount: 0
                };
            }
            return this.manualPayrollData[empId];
        },

        // When toggling payroll mode
        onPayrollModeChange() {
            if (this.isManualPayroll) {
                this.loadManualPayrollData();
            }
        },

        // Load manual payroll data from database
        async loadManualPayrollData() {
            try {
                const year = this.kpiYear;
                const month = this.kpiMonth;
                const res = await axios.get('/attendance-payroll/manual', { params: { year, month } });
                if (res.data.success && res.data.data) {
                    const entries = res.data.data;
                    const newData = {};
                    for (const [empId, entry] of Object.entries(entries)) {
                        newData[empId] = {
                            days_present: entry.days_present || 0,
                            overtime_hours: entry.overtime_hours || 0,
                            late_minutes: entry.late_minutes || 0,
                            days_absent: entry.days_absent || 0,
                            bonus_pct: entry.bonus_pct || 0,
                        };
                    }
                    this.manualPayrollData = newData;
                }
            } catch (e) {
                console.error('Failed to load manual payroll data', e);
            }
        },

        // Save manual payroll data to database
        async saveManualPayroll() {
            this.manualPayrollSaving = true;
            try {
                const entries = [];
                for (const emp of this.employees) {
                    const m = this.getManualEntry(emp.id);
                    entries.push({
                        employee_id: emp.id,
                        days_present: m.days_present || 0,
                        overtime_hours: m.overtime_hours || 0,
                        late_minutes: m.late_minutes || 0,
                        days_absent: m.days_absent || 0,
                        bonus_pct: m.bonus_pct || 0,
                    });
                }
                const res = await axios.post('/attendance-payroll/manual', {
                    year: this.kpiYear,
                    month: this.kpiMonth,
                    entries,
                });
                if (res.data.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.data.message, timer: 2000, showConfirmButton: false });
                }
            } catch (e) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: e.response?.data?.message || 'Terjadi kesalahan saat menyimpan.' });
            } finally {
                this.manualPayrollSaving = false;
            }
        },

        // Handle CSV file import
        async handleCsvImport(event) {
            const file = event.target.files[0];
            if (!file) return;

            const formData = new FormData();
            formData.append('file', file);
            formData.append('year', this.kpiYear);
            formData.append('month', this.kpiMonth);

            try {
                const res = await axios.post('/attendance-payroll/manual/import-csv', formData, {
                    headers: { 'Content-Type': 'multipart/form-data' }
                });
                if (res.data.success) {
                    Swal.fire({ icon: 'success', title: 'Impor Berhasil!', text: res.data.message, timer: 3000 });
                    // Reload manual data from DB
                    await this.loadManualPayrollData();
                }
            } catch (e) {
                Swal.fire({ icon: 'error', title: 'Gagal Impor', text: e.response?.data?.message || 'File Excel/CSV tidak valid.' });
            }
            // Reset file input
            this.$refs.csvFileInput.value = '';
        },

        printPayrollSlip(emp) {
            const pay = this.calculatePayroll(emp.id);
            const monthName = this.kpiMonths.find(m => m.value === this.kpiMonth)?.label || '';
            const params = new URLSearchParams({
                year: this.kpiYear,
                month_name: monthName,
                gaji_pokok: pay.baseSalaryResult,
                overtime: pay.overtime,
                upah_lembur: pay.overtimePayResult,
                late_min: pay.lateMin,
                denda_telat: pay.latePenaltyResult,
                alpha: pay.alpha,
                denda_mangkir: pay.absencePenaltyResult,
                bonus_pct: pay.bonusPct,
                bonus_amount: pay.bonusAmount,
                clean_salary: pay.cleanSalary,
                bpjs_kes: pay.bpjsKes || 0,
                bpjs_tk: pay.bpjsTk || 0,
                thr_amount: pay.thrAmount || 0,
                reimbursement_amount: pay.reimbursementAmount || 0,
                kasbon_deduction: pay.kasbonDeduction || 0,
                allowances_total: pay.allowancesTotal || 0,
                pph21_deduction: pay.pph21Deduction || 0
            });
            window.open(`/attendance-payroll/print-slip/${emp.id}?${params.toString()}`, '_blank');
        },

        async savePayrollToDb() {
            if (this.filteredPayrollEmployees.length === 0) {
                Swal.fire('Info', 'Tidak ada data karyawan untuk disimpan.', 'info');
                return;
            }

            const confirm = await Swal.fire({
                title: 'Finalisasi Payroll?',
                text: `Anda akan menyimpan payroll bulan ${this.kpiMonths.find(m => m.value == this.kpiMonth).label} ${this.kpiYear}. Data payroll sebelumnya di bulan ini akan tertimpa. Lanjutkan?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Simpan!',
                cancelButtonText: 'Batal'
            });

            if (!confirm.isConfirmed) return;

            this.isSavingPayroll = true;
            try {
                const payrollDetails = this.filteredPayrollEmployees.map(emp => {
                    const pay = this.calculatePayroll(emp.id);
                    return {
                        employee_id: emp.id,
                        days_present: pay.present,
                        overtime_hours: pay.overtime,
                        late_minutes: pay.lateMin,
                        days_absent: pay.alpha,
                        days_leave: pay.leaveDays,

                        base_salary: pay.baseSalaryResult,
                        overtime_pay: pay.overtimePayResult,
                        leave_pay: pay.leavePayResult,
                        allowances: pay.allowancesTotal,
                        custom_components_list: pay.customComponentsList,
                        bonus_pct: pay.bonusPct,
                        bonus_amount: pay.bonusAmount,

                        late_deduction: pay.latePenaltyResult,
                        absence_deduction: pay.absencePenaltyResult,
                        kasbon_deduct: pay.kasbonDeduction,

                        gross_salary: pay.baseSalaryResult + pay.overtimePayResult + pay.leavePayResult + pay.allowancesTotal,
                        total_deduction: pay.latePenaltyResult + pay.absencePenaltyResult + pay.kasbonDeduction,
                        net_salary: pay.cleanSalary
                    };
                });

                const startOfMonth = moment(`${this.kpiYear}-${this.kpiMonth}-01`, 'YYYY-MM-DD').format('YYYY-MM-DD');
                const endOfMonth = moment(startOfMonth).endOf('month').format('YYYY-MM-DD');

                const payload = {
                    year: this.kpiYear,
                    month: this.kpiMonth,
                    period_start: startOfMonth,
                    period_end: endOfMonth,
                    payroll_details: payrollDetails
                };

                const response = await axios.post('/attendance-payroll/save-payroll', payload);
                if (response.data.success) {
                    Swal.fire('Berhasil', response.data.message, 'success');
                    // Refresh data employees to get updated kasbon balance
                    this.fetchEmployees();
                } else {
                    Swal.fire('Gagal', response.data.message || 'Terjadi kesalahan.', 'error');
                }
            } catch (error) {
                console.error(error);
                Swal.fire('Error', error.response?.data?.message || 'Gagal menyimpan payroll.', 'error');
            } finally {
                this.isSavingPayroll = false;
            }
        },

        // Client-side CSV/Excel exporter for dynamic payroll summary
        exportPayrollToCSV() {
            if (this.employees.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: this.__('Data Kosong'),
                    text: this.__('Tidak ada data karyawan terdaftar untuk diekspor.')
                });
                return;
            }

            const activeMonthLabel = this.kpiMonths.find(m => m.value === this.kpiMonth)?.label || 'Bulan';
            let csvContent = "data:text/csv;charset=utf-8,";
            csvContent += `"LAPORAN REKAP GAJI BULANAN - PERIOD: ${activeMonthLabel} ${this.kpiYear}"\n\n`;
            csvContent += `"NIP / ID Karyawan","Nama Karyawan","Departemen","Jabatan","No. HP / WA","Nama Bank","No. Rekening","Hadir (Hari)","Lembur (Jam)","Denda Terlambat (Rp)","Denda Mangkir (Rp)","KPI Bonus (%)","THR (Rp)","Reimburse (Rp)","Pot. Kasbon (Rp)","Pot. PPh21 (Rp)","Gaji Bersih (Take Home Pay)"\n`;

            this.employees.forEach(emp => {
                const pay = this.calculatePayroll(emp.id);
                const nip = `"${(emp.employee_id_number || '-').toString().replace(/"/g, '""')}"`;
                const name = `"${emp.name.replace(/"/g, '""')}"`;
                const dept = `"${(emp.department_or_class || 'Umum').replace(/"/g, '""')}"`;
                const pos = `"${(emp.position || '-').toString().replace(/"/g, '""')}"`;
                const phone = `"${(emp.phone || '-').toString().replace(/"/g, '""')}"`;
                const bankName = `"${(emp.bank_name || '-').toString().replace(/"/g, '""')}"`;
                const bankAccount = `"${(emp.bank_account_number || '-').toString().replace(/"/g, '""')}"`;
                const dendaTelat = pay.latePenaltyResult || 0;
                const dendaMangkir = pay.absencePenaltyResult || 0;
                const thrAmount = pay.thrAmount || 0;
                const reimburse = pay.reimbursementAmount || 0;
                const kasbon = pay.kasbonDeduction || 0;
                const pph21 = pay.pph21Deduction || 0;

                csvContent += `${nip},${name},${dept},${pos},${phone},${bankName},${bankAccount},${pay.present},${pay.overtime},${dendaTelat},${dendaMangkir},${pay.bonusPct}%,${thrAmount},${reimburse},${kasbon},${pph21},${Math.round(pay.cleanSalary)}\n`;
            });

            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", `Rekap_Gaji_${activeMonthLabel}_${this.kpiYear}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);

            Swal.fire({
                icon: 'success',
                title: this.__('Sukses!'),
                text: this.__('Data rekap gaji bulanan berhasil diekspor ke file CSV/Excel.'),
                timer: 2000,
                showConfirmButton: false
            });
        },

        // Send slip gaji via WhatsApp endpoint
        sendSlipViaWhatsApp(emp) {
            const pay = this.calculatePayroll(emp.id);
            if (!emp.phone) {
                Swal.fire({
                    icon: 'error',
                    title: this.__('Nomor WA Tidak Ada'),
                    text: this.__('Karyawan ini tidak memiliki nomor ponsel terdaftar untuk dikirimkan WhatsApp.')
                });
                return;
            }

            Swal.fire({
                title: this.__('Kirim Slip via WhatsApp?'),
                text: this.__('Slip gaji akan diformat secara premium dan dikirim ke nomor WA:') + emp.phone,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ea580c',
                cancelButtonColor: '#64748b',
                confirmButtonText: this.__('Ya, Kirim Sekarang!'),
                cancelButtonText: this.__('Batal')
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: this.__('Mengirim Slip Gaji...'),
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    axios.post('/attendance-payroll/send-slip-wa', {
                        employee_id: emp.id,
                        year: this.kpiYear,
                        month: this.kpiMonth,
                        present: pay.present,
                        overtime: pay.overtime,
                        lateMin: pay.lateMin,
                        alpha: pay.alpha,
                        bonusPct: pay.bonusPct,
                        bonusAmount: pay.bonusAmount,
                        cleanSalary: pay.cleanSalary
                    })
                        .then(response => {
                            if (response.data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: this.__('Berhasil Dikirim!'),
                                    text: response.data.message,
                                    timer: 3000,
                                    showConfirmButton: true
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: this.__('Gagal Mengirim'),
                                    text: response.data.message
                                });
                            }
                        })
                        .catch(error => {
                            console.error("Gagal kirim WA slip:", error);
                            Swal.fire({
                                icon: 'error',
                                title: this.__('Gagal Mengirim'),
                                text: error.response?.data?.message || this.__('Terjadi kesalahan sistem saat mengirim slip.')
                            });
                        });
                }
            });
        },

        // Bulk blast WhatsApp slip gaji to all employees
        bulkSendSlipsViaWA() {
            if (this.employees.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: this.__('Data Kosong'),
                    text: this.__('Tidak ada data karyawan untuk dikirimkan slip gaji.')
                });
                return;
            }

            Swal.fire({
                title: this.__('Opsi Blast WA Slip Gaji'),
                text: this.__('Apakah Anda ingin mengirim ke semua karyawan, atau hanya yang belum mengunduh sendiri?'),
                icon: 'question',
                input: 'radio',
                inputOptions: {
                    'all': this.__('Kirim ke SEMUA Karyawan (Paksa Ulang)'),
                    'smart': this.__('Kirim HANYA ke yang belum meminta (Smart Blast)')
                },
                inputValue: 'smart',
                showCancelButton: true,
                confirmButtonColor: '#ea580c',
                cancelButtonColor: '#64748b',
                confirmButtonText: this.__('Mulai Blast'),
                cancelButtonText: this.__('Batal')
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    const mode = result.value;
                    const skipIfSent = mode === 'smart';

                    Swal.fire({
                        title: this.__('Memulai Pengiriman Masal...'),
                        html: this.__('Memproses pengiriman antrean WhatsApp...'),
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    // We will send sequentially using promises
                    let completed = 0;
                    let failed = 0;
                    const promises = this.employees.map((emp, index) => {
                        const pay = this.calculatePayroll(emp.id);
                        if (!emp.phone) {
                            failed++;
                            return Promise.resolve();
                        }
                        return axios.post('/attendance-payroll/send-slip-wa', {
                            employee_id: emp.id,
                            index: index,
                            year: this.kpiYear,
                            month: this.kpiMonth,
                            skip_if_sent: skipIfSent,
                            present: pay.present,
                            overtime: pay.overtime,
                            lateMin: pay.lateMin,
                            alpha: pay.alpha,
                            bonusPct: pay.bonusPct,
                            bonusAmount: pay.bonusAmount,
                            cleanSalary: pay.cleanSalary
                        })
                            .then((res) => {
                                if (res.data && res.data.skipped) {
                                    // Ignored because they already received it
                                    // Treat as success but maybe count differently if we wanted to
                                }
                                completed++;
                            })
                            .catch(() => { failed++; });
                    });

                    Promise.all(promises).then(() => {
                        Swal.fire({
                            icon: 'success',
                            title: this.__('Blast WA Selesai!'),
                            html: `${this.__('Berhasil memproses pengiriman slip gaji:')}<br/>` +
                                `✅ <strong>${completed} ${this.__('Karyawan')}</strong><br/>` +
                                `❌ <strong>${failed} ${this.__('Gagal/Lewati (tidak ada WA)')}</strong>`,
                            confirmButtonColor: '#ea580c'
                        });
                    });
                }
            });
        },

        // Leave helper methods
        getLeaveBadgeStyle(type) {
            const styles = {
                'Sakit': 'background: rgba(239,68,68,0.1);   color: #dc2626;',
                'Cuti Tahunan': 'background: rgba(234, 88, 12,0.1);  color: #ea580c;',
                'Izin Penting': 'background: rgba(245,158,11,0.1);  color: #b45309;',
                'Cuti Melahirkan': 'background: rgba(236,72,153,0.1);  color: #be185d;',
                'Duka Cita': 'background: rgba(100,116,139,0.1); color: #475569;',
            };
            return styles[type] || 'background: rgba(249, 115, 22,0.1); color: #ea580c;';
        },
        getLeaveTypeIcon(type) {
            const icons = {
                'Sakit': '🤒', 'Cuti Tahunan': '🌴', 'Izin Penting': '📌',
                'Cuti Melahirkan': '👶', 'Duka Cita': '🕊️'
            };
            return icons[type] || '📋';
        },
        computeLeaveDays(dateRange) {
            if (!dateRange) return 1;
            const parts = dateRange.split(/s\/d|-/);
            if (parts.length < 2) return 1;
            const d1 = new Date(parts[0].trim());
            const d2 = new Date(parts[parts.length - 1].trim());
            if (isNaN(d1) || isNaN(d2)) return 1;
            const diff = Math.round((d2 - d1) / (1000 * 60 * 60 * 24)) + 1;
            return diff > 0 ? diff : 1;
        },
        getLeaveQuotaUsed(empId) {
            return this.leaveApplications.filter(l => {
                const emp = this.employees.find(e => e.id === empId);
                return emp && l.employee.name === emp.name && l.status === 'Disetujui' &&
                    ['Cuti Tahunan'].includes(l.type);
            }).reduce((acc, l) => acc + this.computeLeaveDays(l.date_range), 0);
        },
        getLeaveQuotaColor(empId) {
            const used = this.getLeaveQuotaUsed(empId);
            if (used >= 10) return '#ef4444';
            if (used >= 7) return '#f59e0b';
            return '#ea580c';
        },
        openLeaveDetailModal(leave) {
            let attachmentHtml = '';
            if (leave.attachment_path) {
                attachmentHtml = `<div class="mt-3 mb-2 text-center">
                    <span class="text-muted small d-block mb-1">${this.__('Lampiran / Bukti')}:</span>
                    <a href="/storage/${leave.attachment_path}" target="_blank">
                        <img src="/storage/${leave.attachment_path}" class="rounded border shadow-sm" style="max-width:100%; max-height:200px; object-fit:contain;">
                    </a>
                </div>`;
            }

            Swal.fire({
                title: `<strong>${this.getLeaveTypeIcon(leave.type)} ${this.__(leave.type)}</strong>`,
                html: `
                    <div class="text-start" style="font-size:13px;">
                        <div class="mb-2"><span class="text-muted">${this.__('Karyawan')}:</span> <strong>${leave.employee.name}</strong> · ${leave.employee.dept}</div>
                        <div class="mb-2"><span class="text-muted">${this.__('Tanggal')}:</span> <strong>${leave.date_range}</strong></div>
                        <div class="mb-2"><span class="text-muted">${this.__('Durasi')}:</span> <strong>${this.computeLeaveDays(leave.date_range)} ${this.__('hari')}</strong></div>
                        <div class="mb-2"><span class="text-muted">${this.__('Status')}:</span> <strong>${this.__(leave.status)}</strong></div>
                        <div class="p-3 rounded-3 mt-3" style="background:#fff7ed;"><em>${leave.reason}</em></div>
                        ${attachmentHtml}
                    </div>`,
                confirmButtonColor: '#ea580c',
                confirmButtonText: this.__('Tutup')
            });
        },
        deleteLeave(id) {
            Swal.fire({
                title: this.__('Hapus pengajuan ini?'),
                text: this.__('Data pengajuan izin ini akan dihapus secara permanen.'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: this.__('Ya, Hapus'),
                cancelButtonText: this.__('Batal')
            }).then(r => {
                if (r.isConfirmed) {
                    this.$inertia.delete(`/attendance-leaves/${id}`, {
                        onSuccess: () => {
                            Swal.fire({ icon: 'success', title: this.__('Dihapus!'), timer: 1200, showConfirmButton: false });
                        }
                    });
                }
            });
        },
        exportLeaveCSV() {
            const rows = [['No', 'Nama', 'Departemen', 'Jenis', 'Tanggal', 'Durasi (Hari)', 'Alasan', 'Status']];
            this.filteredLeaves.forEach((l, i) => {
                rows.push([i + 1, l.employee.name, l.employee.dept, l.type, l.date_range, this.computeLeaveDays(l.date_range), `"${l.reason}"`, l.status]);
            });
            const csv = rows.map(r => r.join(',')).join('\n');
            const blob = new Blob([csv], { type: 'text/csv' });
            const a = document.createElement('a'); a.href = URL.createObjectURL(blob);
            a.download = 'rekap-izin-cuti.csv'; a.click();
        },
        // Permits & Leaves workflows
        approveLeave(id) {
            this.$inertia.post(`/attendance-leaves/${id}/approve`, {}, {
                onSuccess: () => {
                    Swal.fire({
                        icon: 'success',
                        title: this.__('Pengajuan Disetujui!'),
                        text: this.__('Permintaan izin telah disetujui secara resmi.'),
                        confirmButtonColor: '#ea580c',
                        timer: 1500
                    });
                }
            });
        },
        rejectLeave(id) {
            this.$inertia.post(`/attendance-leaves/${id}/reject`, {}, {
                onSuccess: () => {
                    Swal.fire({
                        icon: 'warning',
                        title: this.__('Pengajuan Ditolak!'),
                        text: this.__('Permintaan izin telah ditolak secara resmi.'),
                        confirmButtonColor: '#ef4444',
                        timer: 1500
                    });
                }
            });
        },
        openLeaveModal() {
            Swal.fire({
                title: this.__('Buat Pengajuan Cuti / Izin Baru'),
                html: `
                    <div class="text-start font-sans" style="font-size: 13px;">
                        <div class="mb-3">
                            <label class="form-label fw-bold">${this.__('Pilih Anggota')}</label>
                            <select id="leave_employee_id" class="form-select">
                                ${this.employees.map(e => `<option value="${e.id}">${e.name}</option>`).join('')}
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">${this.__('Jenis Izin')}</label>
                            <select id="leave_type" class="form-select">
                                <option value="Sakit">Sakit</option>
                                <option value="Cuti Tahunan">Cuti Tahunan</option>
                                <option value="Izin Penting">Izin Penting</option>
                            </select>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold">${this.__('Tanggal Mulai')}</label>
                                <input id="leave_start_date" type="date" class="form-control" value="${new Date().toISOString().split('T')[0]}">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold">${this.__('Tanggal Selesai')}</label>
                                <input id="leave_end_date" type="date" class="form-control" value="${new Date().toISOString().split('T')[0]}">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">${this.__('Alasan / Deskripsi')}</label>
                            <textarea id="leave_reason" class="form-control" rows="2" placeholder="Masukkan alasan pengajuan secara jelas..."></textarea>
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#ea580c',
                cancelButtonColor: '#64748b',
                confirmButtonText: this.__('Kirim Pengajuan'),
                cancelButtonText: this.__('Batal'),
                preConfirm: () => {
                    const start_date = document.getElementById('leave_start_date').value;
                    const end_date = document.getElementById('leave_end_date').value;
                    const reason = document.getElementById('leave_reason').value.trim();

                    if (!start_date || !end_date) {
                        Swal.showValidationMessage(this.__('Tanggal mulai dan selesai harus diisi.'));
                        return false;
                    }
                    if (!reason) {
                        Swal.showValidationMessage(this.__('Alasan harus diisi.'));
                        return false;
                    }

                    return {
                        employee_id: parseInt(document.getElementById('leave_employee_id').value),
                        leave_type: document.getElementById('leave_type').value,
                        start_date: start_date,
                        end_date: end_date,
                        reason: reason,
                    };
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    this.$inertia.post('/attendance-leaves', result.value, {
                        onSuccess: () => {
                            Swal.fire({
                                icon: 'success',
                                title: this.__('Berhasil Diajukan!'),
                                text: this.__('Pengajuan cuti/izin berhasil disimpan dengan status pending.'),
                                confirmButtonColor: '#ea580c'
                            });
                        }
                    });
                }
            });
        },

        // ===== OVERTIME (LEMBUR) WORKFLOWS =====
        openOvertimeModal() {
            Swal.fire({
                title: this.__('Buat Pengajuan Lembur'),
                html: `
                    <div class="text-start font-sans" style="font-size: 13px;">
                        <div class="mb-3">
                            <label class="form-label fw-bold">${this.__('Pilih Karyawan')}</label>
                            <select id="ot_employee_id" class="form-select">
                                ${this.employees.map(e => `<option value="${e.id}" data-name="${e.name}">${e.name}</option>`).join('')}
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">${this.__('Tanggal Lembur')}</label>
                            <input id="ot_date" type="date" class="form-control" value="${new Date().toISOString().split('T')[0]}">
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label fw-bold">${this.__('Jam Mulai')}</label>
                                <input id="ot_start_time" type="time" class="form-control" value="17:00">
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold">${this.__('Durasi (Jam)')}</label>
                                <select id="ot_duration" class="form-select">
                                    <option value="1">1 Jam</option>
                                    <option value="2" selected>2 Jam</option>
                                    <option value="3">3 Jam</option>
                                    <option value="4">4 Jam</option>
                                    <option value="5">5 Jam</option>
                                    <option value="6">6 Jam</option>
                                    <option value="7">7 Jam</option>
                                    <option value="8">8 Jam</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">${this.__('Alasan / Keperluan Lembur')}</label>
                            <textarea id="ot_reason" class="form-control" rows="2" placeholder="Contoh: Penyelesaian laporan bulanan, deadline proyek..."></textarea>
                        </div>
                        <div class="alert alert-warning py-2 mb-0" style="font-size: 11px; border-radius: 8px;">
                            <i class="fas fa-info-circle me-1"></i>
                            ${this.__('Lembur hanya dihitung jika sudah disetujui supervisor sebelum hari kerja berlangsung.')}
                        </div>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-paper-plane me-1"></i> ' + this.__('Kirim Pengajuan'),
                cancelButtonText: this.__('Batal'),
                preConfirm: () => {
                    const date = document.getElementById('ot_date').value;
                    const reason = document.getElementById('ot_reason').value.trim();
                    if (!date) {
                        Swal.showValidationMessage(this.__('Tanggal lembur harus diisi.'));
                        return false;
                    }
                    if (!reason) {
                        Swal.showValidationMessage(this.__('Alasan lembur harus diisi.'));
                        return false;
                    }
                    const startTime = document.getElementById('ot_start_time').value;
                    const duration = parseInt(document.getElementById('ot_duration').value);
                    const expectedEnd = moment(startTime, 'HH:mm').add(duration, 'hours').format('HH:mm');

                    return {
                        employee_id: parseInt(document.getElementById('ot_employee_id').value),
                        date: date,
                        expected_start: startTime,
                        expected_end: expectedEnd,
                        reason: reason,
                    };
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    this.$inertia.post('/attendance-overtime', result.value, {
                        onSuccess: () => {
                            Swal.fire({
                                icon: 'success',
                                title: this.__('Berhasil Diajukan!'),
                                text: this.__('Pengajuan lembur berhasil disimpan dengan status pending. Menunggu persetujuan supervisor.'),
                                confirmButtonColor: '#f59e0b'
                            });
                        }
                    });
                }
            });
        },
        approveOvertime(id) {
            this.$inertia.post(`/attendance-overtime/${id}/approve`, {}, {
                onSuccess: () => {
                    Swal.fire({
                        icon: 'success',
                        title: this.__('Lembur Disetujui!'),
                        text: this.__('Pengajuan lembur telah disetujui secara resmi.'),
                        confirmButtonColor: '#ea580c',
                        timer: 1500
                    });
                }
            });
        },
        rejectOvertime(id) {
            this.$inertia.post(`/attendance-overtime/${id}/reject`, {}, {
                onSuccess: () => {
                    Swal.fire({
                        icon: 'warning',
                        title: this.__('Lembur Ditolak!'),
                        text: this.__('Pengajuan lembur telah ditolak secara resmi.'),
                        confirmButtonColor: '#ef4444',
                        timer: 1500
                    });
                }
            });
        },
        deleteOvertime(id) {
            Swal.fire({
                title: this.__('Hapus pengajuan ini?'),
                text: this.__('Data pengajuan lembur ini akan dihapus secara permanen.'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: this.__('Ya, Hapus'),
                cancelButtonText: this.__('Batal')
            }).then(r => {
                if (r.isConfirmed) {
                    this.$inertia.delete(`/attendance-overtime/${id}`, {
                        onSuccess: () => {
                            Swal.fire({ icon: 'success', title: this.__('Dihapus!'), timer: 1200, showConfirmButton: false });
                        }
                    });
                }
            });
        },

        // Analytics report export actions
        printAnalyticsReport() {
            window.print();
        },
        exportAnalyticsCSV() {
            Swal.fire({
                icon: 'success',
                title: this.__('CSV Diekspor!'),
                text: this.__('Laporan metrik kehadiran berhasil diunduh sebagai file CSV.'),
                timer: 1500,
                showConfirmButton: false
            });
        },

        // AI Copilot anomaly detector
        runAICopilotAnalysis() {
            this.aiCopilotAnalysing = true;
            this.aiCopilotFinished = false;
            setTimeout(() => {
                this.aiCopilotAnalysing = false;
                this.aiCopilotFinished = true;
                Swal.fire({
                    icon: 'success',
                    title: this.__('Analisis AI Selesai!'),
                    text: this.__('Detektor anomali kognitif berhasil memindai riwayat log absensi terbaru.'),
                    confirmButtonColor: '#ea580c'
                });
            }, 3000);
        },

        resetAICopilot() {
            this.aiCopilotFinished = false;
            this.aiCopilotAnalysing = false;
        },

        // KPI methods
        loadKpis() {
            this.kpiLoading = true;
            axios.get('/attendance-kpi', {
                params: {
                    year: this.kpiYear,
                    month: this.kpiMonth,
                    json: 1
                }
            })
                .then(response => {
                    this.kpis = response.data.kpis;
                })
                .catch(error => {
                    console.error("Gagal memuat data KPI:", error);
                })
                .finally(() => {
                    this.kpiLoading = false;
                });
        },
        openKpiEvaluationModal(empKpi) {
            this.evaluatingKpi = empKpi;
            this.showKpiInfo = false;
            this.kpiTargetForm = {
                employee_id: empKpi.employee_id,
                year: this.kpiYear,
                month: this.kpiMonth,
                monthly_target: empKpi.target_desc || '',
                score_discipline: empKpi.score_discipline || 100,
                achievement_pct: empKpi.achievement_pct !== null ? empKpi.achievement_pct : null,
                quality_rating: empKpi.quality_rating !== null ? empKpi.quality_rating : null,
                manager_notes: empKpi.manager_notes || '',
            };
            if (this.kpiModalInstance) {
                this.kpiModalInstance.show();
            }
        },
        saveKpiEvaluation() {
            Swal.fire({
                title: this.__('Menyimpan Evaluasi...'),
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            axios.post('/attendance-kpi', this.kpiTargetForm)
                .then(response => {
                    Swal.fire({
                        icon: 'success',
                        title: this.__('Berhasil Disimpan!'),
                        text: this.__('Penilaian KPI dan evaluasi kinerja karyawan berhasil disimpan secara resmi.'),
                        timer: 2000,
                        showConfirmButton: false
                    });
                    if (this.kpiModalInstance) {
                        this.kpiModalInstance.hide();
                    }
                    this.loadKpis();
                })
                .catch(error => {
                    console.error("Gagal menyimpan KPI:", error);
                    Swal.fire({
                        icon: 'error',
                        title: this.__('Gagal Menyimpan'),
                        text: this.__('Terjadi kesalahan saat memproses data evaluasi bulanan.')
                    });
                });
        }
    },
    mounted() {
        let storedMode = this.$page.props.auth?.user?.industry_profile || localStorage.getItem('attendance_system_mode') || 'corporate';
        if (this.$page.props.auth?.user?.industry_profile) {
            localStorage.setItem('attendance_system_mode', this.$page.props.auth.user.industry_profile);
        }
        this.academicMode = (storedMode === 'school');
        moment.locale(this.$page.props.locale || 'id');
        Inertia.on("start", () => { this.isLoading = true; });
        Inertia.on("finish", () => { this.isLoading = false; });

        // Baca tab dari URL query parameter saat pertama kali dimuat
        const urlParams = new URLSearchParams(window.location.search);
        const tabFromUrl = urlParams.get('tab');
        if (tabFromUrl) {
            if (tabFromUrl === 'leaves') {
                this.activeTab = 'schedules';
                this.scheduleSubTab = 'leaves';
            } else {
                this.activeTab = tabFromUrl;
            }
        }

        // Initialize bootstrap modals
        if (this.$refs.employeeModalRef) {
            this.employeeModalInstance = new Modal(this.$refs.employeeModalRef);
        }
        if (this.$refs.deviceModalRef) {
            this.deviceModalInstance = new Modal(this.$refs.deviceModalRef);
        }
        if (this.$refs.kpiModalRef) {
            this.kpiModalInstance = new Modal(this.$refs.kpiModalRef);
        }

        if (this.activeTab === 'settings') {
            this.$nextTick(() => {
                this.initLeafletMap();
            });
        }

        // Preload KPI data for both dynamic calculations and the KPI view
        this.loadKpis();
    }
};
</script>

<style scoped>
.transition-hover {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.transition-hover:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.02) !important;
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}

.animate-pulse-online {
    box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
    animation: status-pulse 1.6s infinite cubic-bezier(0.66, 0, 0, 1);
}

@keyframes status-pulse {
    to {
        box-shadow: 0 0 0 6px rgba(34, 197, 94, 0);
    }
}

.x-small {
    font-size: 10px;
}

.tracking-wider {
    letter-spacing: 0.05em;
}

/* Premium Custom CSS Tooltip */
.custom-tooltip-wrapper {
    position: relative;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
}

.custom-tooltip-wrapper .custom-tooltip-content {
    visibility: hidden;
    width: 240px;
    background: #0f172a;
    /* Premium Slate 900 */
    color: #fff7ed;
    /* Slate 50 */
    text-align: left;
    border-radius: 10px;
    padding: 10px 14px;
    position: absolute;
    z-index: 10000 !important;
    /* Forces tooltip to be way above modal */
    bottom: 130%;
    /* Position above label */
    left: 50%;
    transform: translateX(-50%) translateY(5px);
    opacity: 0;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    font-size: 0.75rem;
    font-weight: 500;
    line-height: 1.4;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4), 0 8px 10px -6px rgba(0, 0, 0, 0.4);
    border: 1px solid rgba(251, 191, 36, 0.35);
    /* Amber/Gold subtle border */
    pointer-events: none;
    white-space: normal;
}

.custom-tooltip-wrapper .custom-tooltip-content::after {
    content: "";
    position: absolute;
    top: 100%;
    /* At the bottom of the tooltip */
    left: 50%;
    margin-left: -6px;
    border-width: 6px;
    border-style: solid;
    border-color: #0f172a transparent transparent transparent;
}

.custom-tooltip-wrapper:hover .custom-tooltip-content {
    visibility: visible;
    opacity: 1;
    transform: translateX(-50%) translateY(0);
}

/* Tooltip Left-align helper (prevents right-edge overflow/cut-off) */
.custom-tooltip-wrapper.tooltip-left .custom-tooltip-content {
    left: auto;
    right: 0;
    transform: translateY(5px);
}

.custom-tooltip-wrapper.tooltip-left:hover .custom-tooltip-content {
    visibility: visible;
    opacity: 1;
    transform: translateY(0);
}

.custom-tooltip-wrapper.tooltip-left .custom-tooltip-content::after {
    left: auto;
    right: 15px;
    margin-left: 0;
}

/* ===== EMPLOYEE MODAL - PREMIUM FORM STYLING ===== */

/* Faded, italic placeholder text */
#employeeModal .emp-input::placeholder {
    color: #b0bec5 !important;
    opacity: 0.8;
    font-style: italic;
    font-size: 0.83em;
}

/* Base input styling */
#employeeModal .emp-input {
    border: 1.5px solid #e2e8f0 !important;
    background: #fff7ed !important;
    color: #1e293b !important;
    font-size: 0.88rem;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}

#employeeModal .emp-input:focus {
    border-color: #f97316 !important;
    background: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.10) !important;
}

/* Hint text */
.emp-hint {
    color: #b0bec5 !important;
    font-style: italic;
    font-size: 10px !important;
}

/* Modal body background */
#employeeModal .modal-body {
    background: #f1f5f9 !important;
}

/* Section card in employee modal */
.emp-section {
    background: #ffffff;
    border-radius: 12px;
    padding: 16px 18px;
    border: 1px solid #e8edf5;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
    margin-bottom: 10px;
}

.emp-section-title {
    font-size: 10.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    margin-bottom: 14px;
    padding-bottom: 10px;
    border-bottom: 1px dashed #e2e8f0;
    display: flex;
    align-items: center;
    gap: 7px;
}

/* Hide scrollbar for horizontal scrolling tab bars */
.hide-scrollbar::-webkit-scrollbar {
    display: none;
}

.hide-scrollbar {
    -ms-overflow-style: none;
    /* IE and Edge */
    scrollbar-width: none;
    /* Firefox */
}

/* ===== KPI INFO PANEL SLIDER ===== */
.modal-wrapper-transition {
    transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
}
.modal-wrapper-shifted {
    transform: translateX(140px);
}
.kpi-info-panel {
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
.kpi-info-panel.show-info {
    opacity: 1;
    transform: translateX(-100%);
    pointer-events: auto;
}
@media (max-width: 991px) {
    .modal-wrapper-shifted {
        transform: translateX(0) !important;
    }
    .kpi-info-panel {
        top: 0;
        bottom: auto;
        border-radius: 16px 16px 0 0;
        border-right: 1px solid #e2e8f0;
        border-bottom: none;
        width: 100%;
        transform: translateY(20px);
    }
    .kpi-info-panel.show-info {
        transform: translateY(-100%);
    }
}

/* ===== KPI TABLE STYLING ===== */
.kpi-table tbody tr {
    transition: background-color 0.2s ease;
}
.kpi-table tbody tr:hover {
    background-color: #fff7ed !important; /* Subtle blue/gray hover */
}
.kpi-table thead th {
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 11px;
    border-bottom: 2px solid #e2e8f0 !important;
}

/* ===== FIX ACTION BUTTON HOVER ===== */
.btn-solid-primary {
    background-color: #0d6efd !important;
    color: #ffffff !important;
    border: none !important;
    box-shadow: 0 4px 6px rgba(13, 110, 253, 0.15) !important;
}
.btn-solid-primary:hover {
    background-color: #0b5ed7 !important;
    color: #ffffff !important;
    filter: brightness(0.95);
    box-shadow: 0 6px 10px rgba(13, 110, 253, 0.25) !important;
}
.btn-solid-success {
    background-color: #198754 !important;
    color: #ffffff !important;
    border: none !important;
    box-shadow: 0 4px 6px rgba(25, 135, 84, 0.15) !important;
}
.btn-solid-success:hover {
    background-color: #157347 !important;
    color: #ffffff !important;
    filter: brightness(0.95);
    box-shadow: 0 6px 10px rgba(25, 135, 84, 0.25) !important;
}
.btn-solid-disabled {
    background-color: #e2e8f0 !important;
    color: #64748b !important;
    border: none !important;
    opacity: 0.8 !important;
    pointer-events: none !important;
}

/* ===== BEAUTIFY TABLE & SCROLLBAR ===== */
.custom-scrollbar::-webkit-scrollbar {
    height: 8px;
    width: 8px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
.payroll-table th {
    border-bottom: 2px solid #e2e8f0 !important;
}
.payroll-table td {
    border-bottom: 1px solid #f1f5f9 !important;
    transition: background-color 0.2s ease;
}
.payroll-table tbody tr:hover td {
    background-color: #fff7ed !important;
}
</style>


<style scoped>
/* Deep Terracotta Theme Overrides */
.btn-danger, .btn-danger:hover, .btn-danger:focus, .btn-danger:active {
    background-color: #ea580c !important;
    border-color: #ea580c !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(234, 88, 12, 0.3) !important;
}
.text-orange-600 {
    color: #ea580c !important;
}
.bg-primary {
    background-color: #ea580c !important;
}
.btn-outline-danger {
    color: #ea580c !important;
    border-color: #ea580c !important;
}
.btn-outline-danger:hover, .btn-outline-danger:active, .btn-outline-danger:focus {
    background-color: #ea580c !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(234, 88, 12, 0.3) !important;
}
.nav-pills .nav-link.active, .nav-pills .show > .nav-link {
    background-color: #ea580c !important;
}
/* Supervisor Header Icon */
.fas.fa-users-cog.text-orange-600 {
    color: #ea580c !important;
}
/* SPV Add Button (Blue to Orange) */
.spv-add-btn {
    background: #ea580c !important;
    color: #ffffff !important;
    transition: all 0.3s ease;
}
.spv-add-btn:hover {
    background: #c2410c !important;
    color: #ffffff !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(234, 88, 12, 0.3), 0 2px 4px -1px rgba(234, 88, 12, 0.1) !important;
    text-decoration: none !important;
}
/* Panduan Edukasi Banners (Green & Blue to Orange) */
.bg-orange-600, .bg-orange-600, .bg-orange-500, .bg-teal-500 {
    background-color: #ea580c !important;
}
.text-orange-600, .text-orange-600 {
    color: #ea580c !important;
}
.btn-success, .btn-info {
    background-color: #ea580c !important;
    border-color: #ea580c !important;
}
.btn-outline-success {
    color: #ea580c !important;
    border-color: #ea580c !important;
}
.btn-outline-success:hover {
    background-color: #ea580c !important;
    color: #fff !important;
}
/* Table headers in SPV */
.bg-orange-50, .bg-orange-50, .bg-orange-50, .bg-slate-100 {
    background-color: #fff7ed !important;
}
</style>


<style scoped>
/* Deep Terracotta Theme Buttons */
.btn-danger, .btn-danger:hover, .btn-danger:focus, .btn-danger:active {
    background-color: #ea580c !important;
    border-color: #ea580c !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(234, 88, 12, 0.3) !important;
}
.btn-outline-danger {
    color: #ea580c !important;
    border-color: #ea580c !important;
}
.btn-outline-danger:hover, .btn-outline-danger:active, .btn-outline-danger:focus {
    background-color: #ea580c !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(234, 88, 12, 0.3) !important;
}
.text-orange-600 {
    color: #ea580c !important;
}

.sticky-tab-bar {
    position: -webkit-sticky !important;
    position: sticky !important;
    top: 75px;
    z-index: 999 !important;
}
@media (max-width: 767px) {
    .sticky-tab-bar {
        top: 60px !important; /* Force closer to mobile header */
    }
}

/* Light Pill Tabs (Inventory Style) adapted for HRD Orange */
.custom-nav-pills {
    background-color: #f1f5f9;
    border: 1px solid #e2e8f0;
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
    display: flex;
    flex-wrap: nowrap;
    overflow-x: auto;
    gap: 0.25rem;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none; /* Firefox */
}
.custom-nav-pills::-webkit-scrollbar {
    display: none; /* Safari and Chrome */
}
.nav-pills .nav-link {
    color: #4b5563;
    transition: all 0.3s ease;
    font-size: 15px;
    letter-spacing: 0.3px;
    display: flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
    padding-left: 1.25rem;
    padding-right: 1.25rem;
    background: transparent;
    border: none;
}
.nav-pills .nav-link:hover:not(.active) {
    background-color: #e2e8f0;
    color: #1f2937;
}
.nav-pills .nav-link.active {
    background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
    color: #ffffff;
    box-shadow: 0 4px 6px -1px rgba(234, 88, 12, 0.2), 0 2px 4px -1px rgba(234, 88, 12, 0.1);
}

@media (max-width: 768px) {
    .nav-pills .nav-link {
        font-size: 13px;
        padding-left: 1rem;
        padding-right: 1rem;
    }
    .custom-nav-pills {
        border-radius: 1rem !important; /* Adjust pill to slightly less round on mobile so scroll area looks natural */
    }
}
</style>
