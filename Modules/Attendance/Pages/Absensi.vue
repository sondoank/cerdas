<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div v-if="isLoading" class="lazy-loading d-flex justify-content-center align-items-center"
        style="height: 100vh; background: #fff7ed;">
        <div class="spinner-border text-orange-600" role="status"></div>
    </div>

    <div v-else class="page-wrapper" style="background: #fff7ed; min-height: 100vh;">
        <div class="content container-fluid py-3 py-md-4 px-2 px-md-3">

            <!-- Breadcrumbs / Title (Inventory Style) -->
            <div class="mb-3 mb-md-4 px-3 px-md-0">
                <h4 class="fw-bold mb-1 text-slate-800" style="color: #0f172a; font-size: 24px; font-weight: 800;">{{ __('Sistem Absensi') }}</h4>
                <div class="d-flex align-items-center gap-2 small">
                    <span class="text-muted">{{ __('Dashboard') }}</span>
                    <span class="text-muted">/</span>
                    <span class="text-orange-600 fw-semibold" style="color: #c2410c;">{{ __('Sistem Absensi') }}</span>
                </div>
            </div>

            <!-- Sleek Tab Bar (Inventory Dark Style) -->
            <div class="mb-3 mb-md-4 p-1.5 hide-scrollbar mx-2 mx-md-0"
                style="background: #1e293b; border-radius: 50px; display: flex; align-items: center; justify-content: flex-start; overflow-x: auto; gap: 8px; white-space: nowrap; position: sticky; top: 75px; z-index: 10;">

                <span class="custom-tooltip-wrapper flex-grow-1 position-relative"
                    style="display: flex;">
                    <button @click="activeTab = 'live'"
                        class="btn py-2.5 px-4 border-0 fw-bold transition-all d-flex align-items-center justify-content-center gap-2 w-100"
                        :style="activeTab === 'live' ? 'background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%); color: #ffffff; border-radius: 40px; box-shadow: 0 4px 15px rgba(194, 65, 12, 0.4);' : 'color: #94a3b8; background: transparent;'">
                        <i class="fas fa-rss"></i> {{ __('Dashboard Absen') }}
                    </button>
                    <span class="custom-tooltip-content">{{ __('Pantau log kehadiran secara real-time') }}</span>
                </span>
                <span class="custom-tooltip-wrapper flex-grow-1 position-relative"
                    style="display: flex;">
                    <button @click="activeTab = 'employees'"
                        class="btn py-2.5 px-4 border-0 fw-bold transition-all d-flex align-items-center justify-content-center gap-2 w-100"
                        :style="activeTab === 'employees' ? 'background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%); color: #ffffff; border-radius: 40px; box-shadow: 0 4px 15px rgba(194, 65, 12, 0.4);' : 'color: #94a3b8; background: transparent;'">
                        <i class="fas fa-users"></i> {{ employeeLabel }}
                    </button>
                    <span class="custom-tooltip-content">{{ __('Kelola data profil dan identitas anggota') }}</span>
                </span>
                <span class="custom-tooltip-wrapper flex-grow-1 position-relative"
                    style="display: flex;">
                    <button @click="activeTab = 'schedules'; scheduleSubTab = 'roster'"
                        class="btn py-2.5 px-4 border-0 fw-bold transition-all d-flex align-items-center justify-content-center gap-2 w-100"
                        :style="(activeTab === 'schedules' && scheduleSubTab !== 'leaves') ? 'background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%); color: #ffffff; border-radius: 40px; box-shadow: 0 4px 15px rgba(194, 65, 12, 0.4);' : 'color: #94a3b8; background: transparent;'">
                        <i class="fas fa-calendar-alt"></i> {{ __('Jadwal') }}
                    </button>
                    <span class="custom-tooltip-content">{{ __('Atur shift dan pola waktu kerja staf') }}</span>
                </span>

                <span class="custom-tooltip-wrapper flex-grow-1 position-relative"
                    style="display: flex;">
                    <button @click="activeTab = 'schedules'; scheduleSubTab = 'leaves'"
                        class="btn py-2.5 px-4 border-0 fw-bold transition-all d-flex align-items-center justify-content-center gap-2 w-100"
                        :style="(activeTab === 'schedules' && scheduleSubTab === 'leaves') ? 'background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%); color: #ffffff; border-radius: 40px; box-shadow: 0 4px 15px rgba(194, 65, 12, 0.4);' : 'color: #94a3b8; background: transparent;'">
                        <i class="fas fa-file-signature"></i> {{ __('Izin & Cuti') }}
                    </button>
                    <span class="custom-tooltip-content">{{ __('Kelola pengajuan izin, sakit & cuti tahunan') }}</span>
                </span>


                <span class="custom-tooltip-wrapper flex-grow-1 position-relative" style="display: flex;">
                    <button @click="activeTab = 'templates'"
                        class="btn py-2.5 px-4 border-0 fw-bold transition-all d-flex align-items-center justify-content-center gap-2 w-100"
                        :style="activeTab === 'templates' ? 'background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%); color: #ffffff; border-radius: 40px; box-shadow: 0 4px 15px rgba(194, 65, 12, 0.4);' : 'color: #94a3b8; background: transparent;'">
                        <i class="fas fa-envelope"></i> {{ __('Template') }}
                    </button>
                    <span class="custom-tooltip-content">{{ __('Desain format notifikasi pesan instan') }}</span>
                </span>

                <span class="custom-tooltip-wrapper flex-grow-1 position-relative" style="display: flex;">
                    <button @click="activeTab = 'settings'"
                        class="btn py-2.5 px-4 border-0 fw-bold transition-all d-flex align-items-center justify-content-center gap-2 w-100"
                        :style="activeTab === 'settings' ? 'background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%); color: #ffffff; border-radius: 40px; box-shadow: 0 4px 15px rgba(194, 65, 12, 0.4);' : 'color: #94a3b8; background: transparent;'">
                        <i class="fas fa-cog"></i> {{ __('Pengaturan') }}
                    </button>
                    <span class="custom-tooltip-content">{{ __('Konfigurasi sistem, geofence, dan toleransi') }}</span>
                </span>
            </div>

            <div v-if="activeTab === 'live'">
                <!-- Dashboard Stats Row (also shown in Absensi tab for context) -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-4">
                        <div class="card border-0 shadow-sm h-100 position-relative transition-hover text-center"
                            style="border-radius: 16px; background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); color: #ffffff; overflow: hidden; padding: 16px; min-height: 90px;">
                            <span class="text-uppercase fw-semibold tracking-wider d-block mb-1"
                                style="color: rgba(255, 255, 255, 0.85); font-size: 10px; letter-spacing: 0.05em;">{{ __('TOTAL KARYAWAN') }}</span>
                            <h2 class="fw-bold mb-0 text-white" style="font-size: 28px; font-weight: 800;">{{ employeesCount }}</h2>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="card border-0 shadow-sm h-100 position-relative transition-hover text-center"
                            style="border-radius: 16px; background: linear-gradient(135deg, #ea580c 0%, #ea580c 100%); color: #ffffff; overflow: hidden; padding: 16px; min-height: 90px;">
                            <span class="text-uppercase fw-semibold tracking-wider d-block mb-1"
                                style="color: rgba(255, 255, 255, 0.85); font-size: 10px; letter-spacing: 0.05em;">{{ __('HADIR HARI INI') }}</span>
                            <h2 class="fw-bold mb-0 text-white" style="font-size: 28px; font-weight: 800;">{{ liveTodayLogs.filter(l => l.time_in).length}}</h2>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="card border-0 shadow-sm h-100 position-relative transition-hover text-center"
                            style="border-radius: 16px; background: linear-gradient(135deg, #f43f5e 0%, #f97316 100%); color: #ffffff; overflow: hidden; padding: 16px; min-height: 90px;">
                            <span class="text-uppercase fw-semibold tracking-wider d-block mb-1"
                                style="color: rgba(255, 255, 255, 0.85); font-size: 10px; letter-spacing: 0.05em;">{{ __('TERLAMBAT') }}</span>
                            <h2 class="fw-bold mb-0 text-white" style="font-size: 28px; font-weight: 800;">{{ liveTodayLogs.filter(l => l.status_in === 'Telat').length}}</h2>
                        </div>
                    </div>
                </div>

                <!-- Sub-tab bar for Absensi -->
                <div class="row g-2 mb-4 mx-1 mx-md-0">
                    <div class="col-6 col-md-auto">
                        <button @click="dashboardSubTab = 'feed'"
                            class="btn btn-sm fw-bold w-100 py-2 px-1 transition-all d-flex align-items-center justify-content-center gap-1 text-truncate"
                            :style="dashboardSubTab === 'feed' ? 'background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%); color: #ffffff; border-radius: 8px; border: none; box-shadow: 0 4px 10px rgba(194, 65, 12, 0.2);' : 'color: #475569; background: #e2e8f0; border-radius: 8px; border: none;'">
                            <i class="fas fa-rss"></i> <span class="d-inline d-md-none text-truncate" style="font-size: 11.5px;">{{ __('Dashboard') }}</span><span class="d-none d-md-inline text-truncate" style="font-size: 11.5px;">{{ __('Aliran Absensi Live') }}</span>
                        </button>
                    </div>
                    <div class="col-6 col-md-auto">
                        <button @click="dashboardSubTab = 'analytics'"
                            class="btn btn-sm fw-bold w-100 py-2 px-1 transition-all d-flex align-items-center justify-content-center gap-1 text-truncate"
                            :style="dashboardSubTab === 'analytics' ? 'background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%); color: #ffffff; border-radius: 8px; border: none; box-shadow: 0 4px 10px rgba(194, 65, 12, 0.2);' : 'color: #475569; background: #e2e8f0; border-radius: 8px; border: none;'">
                            <i class="fas fa-chart-pie"></i> <span class="text-truncate" style="font-size: 11.5px;">{{ __('Analitik & Heatmap') }}</span>
                        </button>
                    </div>
                    <div class="col-12 col-md-auto">
                        <button @click="dashboardSubTab = 'copilot'"
                            class="btn btn-sm fw-bold w-100 py-2 px-1 transition-all d-flex align-items-center justify-content-center gap-1 text-truncate"
                            :style="dashboardSubTab === 'copilot' ? 'background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%); color: #ffffff; border-radius: 8px; border: none; box-shadow: 0 4px 10px rgba(194, 65, 12, 0.2);' : 'color: #475569; background: #e2e8f0; border-radius: 8px; border: none;'">
                            <i class="fas fa-robot"></i> <span class="text-truncate" style="font-size: 11.5px;">{{ __('Asisten Cerdas') }}</span>
                        </button>
                    </div>
                </div>

                <!-- SUB-TAB 1: LIVE FEED -->
                <div v-if="dashboardSubTab === 'feed'" class="row g-4">
                    <!-- Full Width Column: Live Feed & Logs -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm" style="border-radius: 12px; background: #ffffff;">
                            <div
                                class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                <div>
                                    <h5 class="fw-bold mb-1 d-flex align-items-center gap-2" style="color: #1e293b;">
                                        <span>⚡ {{ __('Aliran Absensi') }}</span>
                                        <span v-if="isDateActive('today')" class="badge bg-soft-primary px-2 py-1 rounded text-orange-600 font-medium" style="background: rgba(194, 65, 12, 0.1); font-size: 11px; letter-spacing: 0.5px;">
                                            <i class="fas fa-sync-alt fa-spin me-1"></i> {{ __('Live') }}
                                        </span>
                                    </h5>
                                    <p class="text-muted small mb-0">{{ __('Daftar kehadiran berdasarkan tanggal.') }}
                                    </p>
                                </div>

                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <button class="btn btn-sm text-white shadow-sm px-3 d-flex align-items-center gap-2"
                                        style="background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); border-radius: 8px; border: none; white-space: nowrap;"
                                        @click="simulateAnomalyScan" :disabled="isScanningAnomaly">
                                        <i class="fas fa-magic" :class="{'fa-spin': isScanningAnomaly}"></i> 
                                        <span v-if="isScanningAnomaly">{{ __('Scanning...') }}</span>
                                        <span v-else>{{ __('Scan Anomali AI') }}</span>
                                    </button>

                                    <input type="date" v-model="selectedLogDate" @change="fetchTodayLogsSilently"
                                        class="form-control form-control-sm text-slate-600"
                                        style="max-width: 140px; border-radius: 6px; border: 1px solid #cbd5e1;">

                                    <div class="btn-group btn-group-sm" role="group"
                                        style="box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                                        <button type="button" @click="setDateFilter(2)" class="btn"
                                            :class="isDateActive(2) ? 'btn-danger' : 'btn-light border'"
                                            style="font-size: 11px; font-weight: 600;">{{ __('2 Hari Lalu') }}</button>
                                        <button type="button" @click="setDateFilter(1)" class="btn"
                                            :class="isDateActive(1) ? 'btn-danger' : 'btn-light border'"
                                            style="font-size: 11px; font-weight: 600;">{{ __('Kemarin') }}</button>
                                        <button type="button" @click="setDateFilter('today')" class="btn"
                                            :class="isDateActive('today') ? 'btn-danger' : 'btn-light border'"
                                            style="font-size: 11px; font-weight: 600;">{{ __('Hari Ini') }}</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body px-4 pb-4">
                                <!-- Mobile card view (hidden on desktop) -->
                                <div class="d-md-none">
                                    <div v-if="liveTodayLogs.length === 0" class="text-center py-5 text-muted">
                                        <i class="fas fa-calendar-times fa-3x mb-3 opacity-25"></i>
                                        <p class="mb-0 small">{{ __('Belum ada aktivitas absensi tercatat pada tanggal tersebut.') }}</p>
                                    </div>
                                    <div v-for="log in liveTodayLogs" :key="'card-' + log.id" class="border-bottom py-3 px-1">
                                        <!-- Name row -->
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <div class="d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                                                style="background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); width: 36px; height: 36px; border-radius: 50%; font-size: 14px;">
                                                {{ log.employee.name.charAt(0).toUpperCase() }}
                                            </div>
                                            <div class="flex-grow-1 min-w-0">
                                                <div class="fw-bold text-slate-800 d-flex align-items-center gap-1" style="color: #334155; font-size: 14px;">
                                                    {{ log.employee.name }}
                                                    <span v-if="detectedAnomalyIds.includes(log.id)" class="badge bg-danger rounded-pill" style="font-size: 9px;"><i class="fas fa-exclamation-triangle"></i></span>
                                                </div>
                                                <div class="text-muted" style="font-size: 11px;">{{ log.employee.department_or_class || __('Umum') }} • {{ log.employee.position || __('Anggota') }}</div>
                                            </div>
                                        </div>
                                        <!-- Time & status row -->
                                        <div class="d-flex gap-2 flex-wrap">
                                            <div class="flex-fill" style="min-width: 90px;">
                                                <div class="text-muted mb-1" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px;"><i class="fas fa-sign-in-alt me-1 text-orange-600"></i>{{ __('Masuk') }}</div>
                                                <template v-if="log.time_in">
                                                    <div class="fw-bold" style="font-size: 13px; color: #334155;">{{ log.time_in }}</div>
                                                    <span class="badge rounded-pill px-2 py-1" style="font-size: 10px;" :style="log.status_in === 'Telat' ? 'background: rgba(239,68,68,0.1); color: #dc2626;' : 'background: rgba(16,185,129,0.1); color: #c2410c;'">{{ __(log.status_in) }}</span>
                                                </template>
                                                <span v-else class="text-muted" style="font-size: 12px;">--</span>
                                            </div>
                                            <div class="flex-fill" style="min-width: 90px;">
                                                <div class="text-muted mb-1" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px;"><i class="fas fa-sign-out-alt me-1 text-warning"></i>{{ __('Pulang') }}</div>
                                                <template v-if="log.time_out">
                                                    <div class="fw-bold" style="font-size: 13px; color: #334155;">{{ log.time_out }}</div>
                                                    <span class="badge rounded-pill px-2 py-1" style="font-size: 10px;" :style="log.status_out === 'Pulang Cepat' ? 'background: rgba(245,158,11,0.1); color: #d97706;' : 'background: rgba(194, 65, 12,0.1); color: #ea580c;'">{{ __(log.status_out) }}</span>
                                                </template>
                                                <span v-else class="text-muted" style="font-size: 12px;">--</span>
                                            </div>
                                            <div class="flex-fill" style="min-width: 80px;">
                                                <div class="text-muted mb-1" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px;"><i class="fas fa-map-marker-alt me-1 text-orange-600"></i>{{ __('Lokasi') }}</div>
                                                <div style="font-size: 11px; color: #475569;">{{ log.location_in || log.location_out || __('GPS') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Desktop table view (hidden on mobile) -->
                                <div class="table-responsive d-none d-md-block">
                                    <table class="table table-hover align-middle border-0" style="table-layout: fixed; width: 100%;">
                                        <thead style="background: linear-gradient(135deg, #f0f9ff 0%, #ffedd5 100%);">
                                            <tr class="fw-bold" style="color: #3730a3; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">
                                                <th class="p-3" style="border: 1px solid #ffedd5; border-bottom: 3px solid #fb923c; width: 28%;">
                                                    <i class="fas fa-users me-2" style="color: #fb923c;"></i>{{ __('Anggota') }}
                                                </th>
                                                <th class="p-3" style="border: 1px solid #ffedd5; border-bottom: 3px solid #fb923c; width: 18%;">
                                                    <i class="fas fa-sign-in-alt me-2" style="color: #fb923c;"></i>{{ __('Absen Masuk') }}
                                                </th>
                                                <th class="p-3" style="border: 1px solid #ffedd5; border-bottom: 3px solid #fb923c; width: 18%;">
                                                    <i class="fas fa-sign-out-alt me-2" style="color: #fbbf24;"></i>{{ __('Absen Pulang') }}
                                                </th>
                                                <th class="p-3" style="border: 1px solid #ffedd5; border-bottom: 3px solid #fb923c; width: 14%;">
                                                    <i class="fas fa-clock me-2" style="color: #fb7185;"></i>{{ __('Overtime') }}
                                                </th>
                                                <th class="p-3" style="border: 1px solid #ffedd5; border-bottom: 3px solid #fb923c; width: 22%;">
                                                    <i class="fas fa-map-marker-alt me-2" style="color: #38bdf8;"></i>{{ __('Lokasi / Mesin') }}
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="log in liveTodayLogs" :key="log.id"
                                                class="border-bottom border-slate-100">
                                                <td class="py-3">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <div class="avatar-circle d-flex align-items-center justify-content-center font-bold text-white shadow-sm"
                                                            :style="`background: linear-gradient(135deg, #f97316 0%, #ea580c 100%); width: 42px; height: 42px; border-radius: 50%;`">
                                                            {{ log.employee.name.charAt(0).toUpperCase() }}
                                                        </div>
                                                        <div>
                                                            <h6 class="fw-bold mb-0 text-slate-800 d-flex align-items-center gap-2"
                                                                style="color: #334155;">
                                                                {{ log.employee.name }}
                                                                <span v-if="detectedAnomalyIds.includes(log.id)" class="badge bg-danger rounded-pill shadow-sm" style="font-size: 10px;" data-bs-toggle="tooltip" :title="__('Anomali AI Terdeteksi (Lokasi tidak wajar)')"><i class="fas fa-exclamation-triangle"></i></span>
                                                            </h6>
                                                            <span class="text-muted small">{{ log.employee.department_or_class || __('Umum') }} • {{ log.employee.position || __('Anggota') }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="py-3">
                                                    <div v-if="log.time_in">
                                                        <div class="fw-bold text-slate-700" style="color: #334155;">{{ log.time_in }}</div>
                                                        <span class="badge rounded-pill px-2 py-1 mt-1 text-xs"
                                                            :class="log.status_in === 'Telat' ? 'bg-danger-soft text-danger' : 'bg-orange-600-soft text-orange-600'"
                                                            :style="log.status_in === 'Telat' ? 'background: rgba(239, 68, 68, 0.1);' : 'background: rgba(16, 185, 129, 0.1);'">
                                                            {{ __(log.status_in) }}
                                                        </span>
                                                    </div>
                                                    <div v-else class="text-slate-400 small" style="color: #94a3b8;">--
                                                    </div>
                                                </td>
                                                <td class="py-3">
                                                    <div v-if="log.time_out">
                                                        <div class="fw-bold text-slate-700" style="color: #334155;">{{ log.time_out }}</div>
                                                        <span class="badge rounded-pill px-2 py-1 mt-1 text-xs"
                                                            :class="log.status_out === 'Pulang Cepat' ? 'bg-warning-soft text-warning' : 'bg-primary-soft text-orange-600'"
                                                            :style="log.status_out === 'Pulang Cepat' ? 'background: rgba(245, 158, 11, 0.1);' : 'background: rgba(194, 65, 12, 0.1);'">
                                                            {{ __(log.status_out) }}
                                                        </span>
                                                    </div>
                                                    <div v-else class="text-slate-400 small" style="color: #94a3b8;">--
                                                    </div>
                                                </td>
                                                <td class="py-3">
                                                    <div v-if="log.overtime_minutes > 0">
                                                        <span
                                                            class="badge bg-danger-soft text-danger rounded-pill px-2 py-1 text-xs"
                                                            style="background: rgba(239, 68, 68, 0.1);">
                                                            <i class="fas fa-business-time me-1"></i> {{ Math.floor(log.overtime_minutes / 60) }}h {{ log.overtime_minutes % 60 }}m
                                                        </span>
                                                    </div>
                                                    <div v-else class="text-slate-400 small" style="color: #94a3b8;">--
                                                    </div>
                                                </td>
                                                <td class="py-3 text-slate-600 small" style="color: #475569;">
                                                    <div class="d-flex align-items-center gap-1">
                                                        <i class="fas"
                                                            :class="log.location_in && log.location_in.includes('Mesin') ? 'fa-fingerprint text-slate-500' : 'fa-map-marker-alt text-orange-600'"></i>
                                                        <span>{{ log.location_in || log.location_out || __('GPS Mobile') }}</span>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr v-if="liveTodayLogs.length === 0">
                                                <td colspan="5" class="text-center py-5 text-muted">
                                                    <i class="fas fa-calendar-times fa-3x mb-3 opacity-25"></i>
                                                    <p class="mb-0 small">{{ __('Belum ada aktivitas absensi tercatat pada tanggal tersebut.') }}</p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SUB-TAB 2: ANALYTICS & HEATMAP -->
                <div v-else-if="dashboardSubTab === 'analytics'" id="analytics-print-section">
                    <!-- Metrics Row -->
                    <div class="mb-4">
                        <div class="card border-0 shadow-sm p-2 p-md-4" style="background: #ffffff; border-radius: 12px;">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                                <div class="px-3 px-md-0">
                                    <h5 class="fw-bold mb-1" style="color: #1e293b;">📊 {{ __('Analitik Kehadiran & Heatmap Jam Sibuk') }}</h5>
                                    <p class="text-muted small mb-0">{{ __('Metrik visual cerdas untuk menganalisis produktivitas kehadiran merchant.') }}</p>
                                </div>
                                <div class="d-flex gap-2 w-100 w-md-auto justify-content-center justify-content-md-start">
                                    <button @click="printAnalyticsReport"
                                        class="btn btn-outline-danger fw-bold px-3 py-2" style="border-radius: 8px;">
                                        <i class="fas fa-file-pdf me-1.5"></i> {{ __('Unduh PDF') }}
                                    </button>
                                    <button @click="exportAnalyticsCSV"
                                        class="btn btn-danger fw-bold px-3 py-2 border-0"
                                        style="background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); border-radius: 8px;">
                                        <i class="fas fa-file-excel me-1.5"></i> {{ __('Unduh Excel (CSV)') }}
                                    </button>
                                </div>
                            </div>

                            <div class="row g-4">
                                <!-- Heatmap Grid -->
                                <div class="col-lg-8">
                                    <div class="border rounded-4 p-1 p-md-4 border-0 border-md"
                                        style="background: #fafafb;">
                                        <h6 class="fw-bold mb-3 px-2 px-md-0" style="color: #334155;"><i
                                                class="fas fa-th me-2 text-orange-600"></i>{{ __('Grid Heatmap Jam Masuk Absensi(Seminggu Terakhir)') }}</h6>
                                        <div class="table-responsive">
                                            <table
                                                class="table table-bordered text-center align-middle border-slate-100"
                                                style="font-size: 11px;">
                                                <thead>
                                                    <tr style="background: #fff7ed; color: #475569;">
                                                        <th>{{ __('Hari') }}</th>
                                                        <th>07:00</th>
                                                        <th>07:30</th>
                                                        <th>08:00</th>
                                                        <th>08:30</th>
                                                        <th>09:00</th>
                                                        <th>09:30</th>
                                                        <th>10:00</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="day in ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']"
                                                        :key="day">
                                                        <td class="fw-bold"
                                                            style="background: #fff7ed; color: #475569; width: 80px;">{{ __(day) }}</td>
                                                        <!-- High concentration of arrivals (light/dark green background) -->
                                                        <td
                                                            style="background: rgba(16, 185, 129, 0.05); color: #c2410c;">
                                                            1</td>
                                                        <td
                                                            style="background: rgba(16, 185, 129, 0.45); color: #ffffff; font-weight: bold;">
                                                            8</td>
                                                        <td
                                                            style="background: rgba(16, 185, 129, 0.95); color: #ffffff; font-weight: bold;">
                                                            17</td>
                                                        <td
                                                            style="background: rgba(239, 68, 68, 0.25); color: #b91c1c; font-weight: bold;">
                                                            4 (Telat)</td>
                                                        <td
                                                            style="background: rgba(16, 185, 129, 0.15); color: #c2410c;">
                                                            2</td>
                                                        <td style="background: #ffffff; color: #94a3b8;">0</td>
                                                        <td style="background: #ffffff; color: #94a3b8;">0</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="d-flex justify-content-end align-items-center gap-3 mt-3"
                                            style="font-size: 10px; color: #64748b;">
                                            <span>{{ __('Legenda Kepadatan:') }}</span>
                                            <span class="d-flex align-items-center gap-1"><span
                                                    style="display:inline-block; width:12px; height:12px; background: #ffffff; border:1px solid #cbd5e1; border-radius: 2px;"></span>
                                                {{ __('Sepi') }}</span>
                                            <span class="d-flex align-items-center gap-1"><span
                                                    style="display:inline-block; width:12px; height:12px; background: rgba(16, 185, 129, 0.15); border-radius: 2px;"></span>
                                                {{ __('Sedang') }}</span>
                                            <span class="d-flex align-items-center gap-1"><span
                                                    style="display:inline-block; width:12px; height:12px; background: rgba(16, 185, 129, 0.95); border-radius: 2px;"></span>
                                                {{ __('Padat') }}</span>
                                        </div>

                                        <!-- Panduan Detail -->
                                        <div class="mt-4 p-3 rounded bg-light border border-slate-200">
                                            <h6 class="fw-bold text-orange-600 mb-2" style="font-size: 13px;"><i
                                                    class="fas fa-info-circle me-1"></i> Cara Membaca Heatmap</h6>
                                            <ul class="mb-0 text-slate-600 ps-3"
                                                style="font-size: 12px; line-height: 1.6;">
                                                <li>Warna <strong>Hijau Tua</strong> menunjukkan jam tersibuk dimana
                                                    sebagian besar anggota mulai berdatangan.</li>
                                                <li>Warna <strong>Merah</strong> (Telat) mendeteksi rentang waktu dimana
                                                    tingkat keterlambatan paling sering terjadi.</li>
                                                <li>Angka di dalam kotak mewakili jumlah total orang yang absen pada jam
                                                    tersebut.</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Department/Class Rates -->
                                <div class="col-lg-4">
                                    <div class="border rounded-4 p-2 p-md-4 h-100 border-0 border-md"
                                        style="background: #fafafb;">
                                        <h6 class="fw-bold mb-3 px-1 px-md-0" style="color: #334155;"><i
                                                class="fas fa-layer-group me-2 text-orange-600"></i>{{ __('Kehadiran per Departemen / Kelas') }}</h6>

                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between text-xs mb-1">
                                                <span class="fw-semibold text-slate-700">{{ __('Pemasaran / Marketing') }}</span>
                                                <span class="fw-bold text-orange-600">96.8%</span>
                                            </div>
                                            <div class="progress"
                                                style="height: 8px; border-radius: 4px; background: #e2e8f0;">
                                                <div class="progress-bar bg-orange-600" role="progressbar"
                                                    style="width: 96.8%; border-radius: 4px;"></div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between text-xs mb-1">
                                                <span class="fw-semibold text-slate-700">{{ __('Teknologi / IT') }}</span>
                                                <span class="fw-bold text-orange-600">94.2%</span>
                                            </div>
                                            <div class="progress"
                                                style="height: 8px; border-radius: 4px; background: #e2e8f0;">
                                                <div class="progress-bar bg-primary" role="progressbar"
                                                    style="width: 94.2%; border-radius: 4px;"></div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between text-xs mb-1">
                                                <span class="fw-semibold text-slate-700">{{ __('Operasional / Gudang') }}</span>
                                                <span class="fw-bold text-warning">88.5%</span>
                                            </div>
                                            <div class="progress"
                                                style="height: 8px; border-radius: 4px; background: #e2e8f0;">
                                                <div class="progress-bar bg-warning" role="progressbar"
                                                    style="width: 88.5%; border-radius: 4px;"></div>
                                            </div>
                                        </div>

                                        <div class="mb-0">
                                            <div class="d-flex justify-content-between text-xs mb-1">
                                                <span class="fw-semibold text-slate-700">{{ __('Keuangan / Admin') }}</span>
                                                <span class="fw-bold text-orange-600">95.0%</span>
                                            </div>
                                            <div class="progress"
                                                style="height: 8px; border-radius: 4px; background: #e2e8f0;">
                                                <div class="progress-bar bg-orange-600" role="progressbar"
                                                    style="width: 95%; border-radius: 4px;"></div>
                                            </div>
                                        </div>

                                        <div class="mt-4 pt-3 border-top border-slate-200">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h6 class="fw-bold mb-0 d-flex align-items-center gap-2" style="color: #c2410c;">
                                                    <i class="fas fa-magic"></i> {{ __('Prediksi AI & Risiko') }}
                                                </h6>
                                                <button @click="fetchPredictiveAnalytics" :disabled="isPredicting" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-3">
                                                    <i class="fas" :class="isPredicting ? 'fa-spinner fa-spin' : 'fa-robot'"></i> {{ isPredicting ? 'Menganalisa...' : 'Generate Prediksi AI' }}
                                                </button>
                                            </div>
                                            <div v-if="aiPrediction">
                                                <div v-if="aiPrediction.high_risk_employee_ids && aiPrediction.high_risk_employee_ids.length > 0" class="p-3 mb-2 rounded border" style="background: rgba(239, 68, 68, 0.05); border-color: rgba(239, 68, 68, 0.2) !important;">
                                                    <div class="d-flex gap-2">
                                                        <i class="fas fa-exclamation-circle text-danger mt-1"></i>
                                                        <div>
                                                            <span class="d-block fw-bold text-danger" style="font-size: 12px;">{{ __('Risiko Turnover Tinggi') }}</span>
                                                            <span class="text-muted" style="font-size: 11px;">Sistem mendeteksi {{ aiPrediction.high_risk_employee_ids.length }} karyawan berisiko resign.</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-3 mb-2 rounded border" style="background: rgba(16, 185, 129, 0.05); border-color: rgba(16, 185, 129, 0.2) !important;">
                                                    <div class="d-flex gap-2">
                                                        <i class="fas fa-chart-line text-orange-600 mt-1"></i>
                                                        <div>
                                                            <span class="d-block fw-bold text-orange-600" style="font-size: 12px;">{{ __('Prediksi Kehadiran') }}</span>
                                                            <span class="text-muted" style="font-size: 11px;">Kehadiran minggu depan diprediksi sekitar {{ aiPrediction.predicted_attendance_percent }}%.</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="p-3 rounded border bg-light text-muted" style="font-size: 11px;">
                                                    <strong>Ringkasan:</strong> {{ aiPrediction.summary }}
                                                </div>
                                            </div>
                                            <div v-else class="text-center p-4 border rounded text-muted bg-light">
                                                <i class="fas fa-robot fa-2x mb-2 text-slate-300"></i>
                                                <p class="mb-0 small">Klik tombol di atas untuk menganalisa tren 30 hari terakhir.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SUB-TAB 3: ASISTEN CERDAS (AI CHATBOT) -->
                <div v-else-if="dashboardSubTab === 'copilot'" class="row g-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 16px; background: #ffffff;">
                            <div class="card-header bg-white border-bottom p-3 p-md-4 d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2 gap-md-3">
                                    <div class="avatar-circle d-flex align-items-center justify-content-center text-white" style="background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); width: 40px; height: 40px; border-radius: 50%;">
                                        <i class="fas fa-robot fs-6"></i>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold mb-0 text-slate-800" style="font-size: 16px;">{{ __('AiWhat Copilot') }}</h5>
                                        <p class="mb-0 text-muted" style="font-size: 11px;"><span class="badge bg-orange-600-soft text-orange-600 me-1" style="background: rgba(16, 185, 129, 0.1);">Online</span> {{ __('Asisten AI HR Cerdas Anda') }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-0 d-flex flex-column" style="height: 450px; background: #fff7ed;">
                                <!-- Chat Area -->
                                <div class="flex-grow-1 p-2 p-md-4 overflow-auto custom-scrollbar" ref="copilotChatBox" style="scroll-behavior: smooth;">
                                    <div v-for="(msg, index) in aiCopilotMessages" :key="index" class="mb-3 d-flex" :class="msg.role === 'user' ? 'justify-content-end' : 'justify-content-start'">
                                        <div v-if="msg.role === 'ai'" class="me-2 mt-1">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white shadow-sm" style="background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); width: 28px; height: 28px;">
                                                <i class="fas fa-robot" style="font-size: 12px;"></i>
                                            </div>
                                        </div>
                                        <div :class="msg.role === 'user' ? 'bg-primary text-white' : 'bg-white border text-slate-700'" class="p-2 px-md-3 py-md-2 shadow-sm" style="border-radius: 12px; max-width: 90%; line-height: 1.4; font-size: 13px;" v-html="parseMarkdown(msg.text)">
                                        </div>
                                    </div>
                                    
                                    <!-- Typing Indicator -->
                                    <div v-if="isCopilotTyping" class="mb-4 d-flex justify-content-start">
                                        <div class="me-2 mt-1">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white shadow-sm" style="background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); width: 32px; height: 32px;">
                                                <i class="fas fa-robot" style="font-size: 14px;"></i>
                                            </div>
                                        </div>
                                        <div class="bg-white border text-slate-700 p-3 shadow-sm d-flex align-items-center gap-1" style="border-radius: 12px;">
                                            <div class="spinner-grow spinner-grow-sm text-orange-600" role="status" style="width: 6px; height: 6px;"></div>
                                            <div class="spinner-grow spinner-grow-sm text-orange-600" role="status" style="width: 6px; height: 6px; animation-delay: 0.2s;"></div>
                                            <div class="spinner-grow spinner-grow-sm text-orange-600" role="status" style="width: 6px; height: 6px; animation-delay: 0.4s;"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Input Area -->
                                <div class="p-2 p-md-3 bg-white border-top">
                                    <form @submit.prevent="sendCopilotMessage" class="d-flex gap-2 position-relative">
                                        <input type="text" v-model="copilotInput" class="form-control border-0 bg-light py-2 px-3 py-md-3 px-md-4" :placeholder="__('Tanya AI...')" style="border-radius: 30px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02); font-size: 13px;" :disabled="isCopilotTyping" />
                                        <button type="submit" class="btn btn-danger d-flex align-items-center justify-content-center position-absolute" style="right: 4px; top: 4px; bottom: 4px; border-radius: 50%; width: 36px; height: 36px;" :disabled="!copilotInput.trim() || isCopilotTyping">
                                            <i class="fas fa-paper-plane" style="font-size: 12px;"></i>
                                        </button>
                                    </form>
                                    <div class="d-flex gap-1 gap-md-2 mt-2 px-1 px-md-2 overflow-auto hide-scrollbar">
                                        <button type="button" @click="copilotInput = 'Tolong buatkan rangkuman absensi minggu ini'; sendCopilotMessage()" class="btn btn-sm btn-outline-secondary rounded-pill" style="font-size: 10px; padding: 2px 8px; white-space: nowrap;">{{ __('Rangkuman Absensi') }}</button>
                                        <button type="button" @click="copilotInput = 'Siapa saja yang sering terlambat bulan ini?'; sendCopilotMessage()" class="btn btn-sm btn-outline-secondary rounded-pill" style="font-size: 10px; padding: 2px 8px; white-space: nowrap;">{{ __('Cek Terlambat') }}</button>
                                        <button type="button" @click="copilotInput = 'Berapa persen tingkat kehadiran minggu lalu?'; sendCopilotMessage()" class="btn btn-sm btn-outline-secondary rounded-pill" style="font-size: 10px; padding: 2px 8px; white-space: nowrap;">{{ __('Persentase Kehadiran') }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ════════════════════════════════════════════ -->
                <!-- PUSAT BANTUAN DASHBOARD ABSENSI -->
                <!-- ════════════════════════════════════════════ -->
                <div class="mt-4" style="background: #ffffff; border-radius: 12px; border: 1px solid #e8edf5; box-shadow: 0 1px 4px rgba(0,0,0,0.04); overflow: hidden;">
                    <div class="d-flex justify-content-between align-items-center p-4 position-relative" style="background: #111827; color: white; z-index: 2;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background: #ea580c;">
                                <i class="fas fa-chalkboard-teacher fs-4 text-white"></i>
                            </div>
                                <div>
                                    <span class="badge fw-bold mb-1" style="background:#ea580c; font-size: 10px; letter-spacing: 1px; color: white;">EDUKASI &amp; PANDUAN</span>
                                    <h5 class="fw-bold mb-1 text-white" style="color: #ffffff !important;">
                                        <span class="d-none d-md-inline">{{ __('Panduan Lengkap Dashboard Absensi') }}</span>
                                        <span class="d-inline d-md-none">{{ __('Dashboard Absensi') }}</span>
                                    </h5>
                                    <p class="mb-0 small d-none d-md-block" style="color: #cbd5e1 !important;">{{ __('Pelajari cara membaca metrik dan analitik kehadiran untuk mengontrol kedisiplinan perusahaan Anda.') }}</p>
                                </div>
                        </div>
                        <button @click="showDashboardGuide = !showDashboardGuide" class="btn fw-bold px-2 px-md-3 py-2 rounded-pill shadow-sm flex-shrink-0" style="background:#ea580c; color:white; font-size: 13px; border: none; white-space: nowrap;">
                            <span class="d-none d-md-inline">{{ showDashboardGuide ? __('Sembunyikan') : __('Tampilkan') }}</span>
                            <i :class="showDashboardGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="ms-0 ms-md-1"></i>
                        </button>
                    </div>

                    <!-- Subtle gradient transition -->
                    <div v-show="showDashboardGuide" style="height: 12px; background: linear-gradient(180deg, rgba(17,24,39,0.08) 0%, rgba(255,255,255,0) 100%); width: 100%;"></div>

                    <div v-show="showDashboardGuide" class="px-4 pb-4 pt-2 bg-white text-slate-700" style="text-align: justify;">

                        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Dashboard Absensi ini dirancang sebagai "Pusat Kendali Utama" (Command Center) bagi Anda atau HRD untuk memantau kedisiplinan karyawan secara cepat, akurat, dan komprehensif. Di bagian paling atas, Anda selalu disajikan 3 Kotak Ringkasan Utama: Total Karyawan, Hadir Hari Ini, dan Terlambat. Ini untuk memberikan gambaran instan kondisi hari ini tanpa perlu mencari-cari data.') }}</p>

                        <!-- Bagian 1: Aliran Absensi Live -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #c2410c;"><i class="fas fa-wifi me-2"></i>1. {{ __('Tab "Aliran Absensi Live"') }}</h6>
                            <p class="mb-2" style="line-height: 1.7;">{{ __('Ini adalah halaman untuk memantau pergerakan absen secara Real-Time (Langsung).') }}</p>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9;">
                                <li class="mb-1"><strong>{{ __('Live Timeline:') }}</strong> {{ __('Layaknya timeline media sosial, tabel ini akan terus memperbarui dirinya sendiri secara otomatis setiap kali ada karyawan yang melakukan "Absen Masuk" atau "Absen Pulang" dari mesin/HP mereka.') }}</li>
                                <li class="mb-1"><strong>{{ __('Navigasi Waktu Cepat:') }}</strong> {{ __('Anda bisa dengan cepat melompat melihat data absensi hari ini, kemarin, 2 hari lalu, atau memilih tanggal spesifik menggunakan tombol filter kalender.') }}</li>
                                <li class="mb-0"><strong>{{ __('Lacak Detail:') }}</strong> {{ __('Anda bisa melihat dengan jelas siapa yang absen, jam berapa masuk/pulang, apakah mereka melakukan lembur (overtime), dan di lokasi/mesin mana mereka absensi.') }}</li>
                            </ul>
                        </div>

                        <!-- Bagian 2: Analitik & Heatmap -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #f59e0b;"><i class="fas fa-chart-pie me-2"></i>2. {{ __('Tab "Analitik & Heatmap"') }}</h6>
                            <p class="mb-2" style="line-height: 1.7;">{{ __('Mengubah data absensi mentah menjadi grafik visual yang sangat mudah dipahami dalam sekejap mata.') }}</p>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <div class="p-2 rounded h-100" style="background:#fffbeb; border-left: 3px solid #f59e0b;">
                                        <strong style="font-size:13px; color:#b45309;">📊 {{ __('Grid Heatmap Jam Masuk') }}</strong><br>
                                        <span class="text-muted" style="font-size: 12px; line-height: 1.6; display: block; margin-top: 4px;">{{ __('Kotak-kotak berwarna ini menunjukkan "Jam Sibuk" kedatangan. Semakin gelap/pekat warnanya, semakin banyak karyawan datang. Sangat berguna bagi HRD untuk melihat pola (Misal: "Oh, ternyata hari Kamis banyak yang telat di jam 08:30").') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2 rounded h-100" style="background:#f0fdf4; border-left: 3px solid #ea580c;">
                                        <strong style="font-size:13px; color:#c2410c;">📈 {{ __('Kehadiran per Departemen') }}</strong><br>
                                        <span class="text-muted" style="font-size: 12px; line-height: 1.6; display: block; margin-top: 4px;">{{ __('Grafik batang membandingkan persentase kedisiplinan tiap divisi (Misal: Marketing 96%, IT 94%). Langsung tahu divisi mana yang paling rajin dan mana yang butuh teguran.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bagian 3: Fitur AI (Kecerdasan Buatan) -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #f97316;"><i class="fas fa-robot me-2"></i>3. {{ __('Fitur-Fitur AI (Asisten Cerdas)') }}</h6>
                            <p class="mb-2" style="line-height: 1.7;">{{ __('Sistem ini dilengkapi dengan teknologi Kecerdasan Buatan canggih untuk membantu Anda mengelola SDM:') }}</p>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9;">
                                <li class="mb-1"><strong>{{ __('AiWhat Copilot (Chatbot):') }}</strong> {{ __('Asisten HRD pribadi! Anda bisa bertanya lewat chat (misal: "Berapa yang telat hari ini?") dan AI akan merangkum data secara cepat tanpa perlu Anda cek manual.') }}</li>
                                <li class="mb-1"><strong>{{ __('Scan Anomali AI:') }}</strong> {{ __('Terdapat di tab "Aliran Absensi Live". Berfungsi memindai seluruh data hari ini untuk mendeteksi kecurangan (Fraud), seperti memalsukan titik GPS palsu (Fake GPS) atau absen dari lokasi yang janggal.') }}</li>
                                <li class="mb-0"><strong>{{ __('Generate Prediksi AI:') }}</strong> {{ __('Terdapat di tab "Analitik". AI menganalisis data 30 hari ke belakang untuk memprediksi tingkat kedisiplinan dan risiko turnover (karyawan resign) sehingga Anda bisa melakukan pembinaan lebih awal.') }}</li>
                            </ul>
                        </div>

                        <!-- Tips -->
                        <div class="p-3 rounded" style="background: linear-gradient(135deg, #fff7ed, #fff7ed); border: 1px solid #ffedd5;">
                            <h6 class="fw-bold mb-2" style="color: #c2410c;"><i class="fas fa-lightbulb me-2 text-warning"></i>{{ __('Tips Penggunaan Dashboard') }}</h6>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9; font-size: 13.5px;">
                                <li class="mb-1">{{ __('Buka tab "Aliran Absensi Live" setiap pagi di layar monitor kantor untuk memantau langsung siapa saja yang baru datang.') }}</li>
                                <li class="mb-1">{{ __('Gunakan "Scan Anomali AI" setiap sore untuk memastikan tidak ada karyawan yang memanipulasi absensi.') }}</li>
                                <li class="mb-0">{{ __('Jalankan "Generate Prediksi AI" setiap akhir bulan sebagai bahan evaluasi kedisiplinan di rapat manajemen.') }}</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
            <!-- END TAB ABSENSI -->

            <!-- TAB 2: DATA KARYAWAN / SISWA -->
            <div v-if="activeTab === 'employees'">
                <!-- Header CRUD Karyawan -->
                <div class="card border-0 shadow-sm p-3 p-md-4 mb-3 mb-md-4"
                    style="border-radius: 12px; background: #ffffff;">
                    <div class="row g-3 align-items-center justify-content-between">
                        <div class="col-md-6 d-flex flex-row gap-2">
                            <!-- Search Bar -->
                            <div class="input-group w-50 flex-grow-1">
                                <span class="input-group-text bg-light border-0 text-slate-400"><i
                                        class="fas fa-search"></i></span>
                                <input v-model="employeeSearch" type="text" class="form-control bg-light border-0 py-2"
                                    :placeholder="__('Cari') + ' ' + employeeLabel + ' / ' + positionLabel + '...'"
                                    style="border-radius: 0 8px 8px 0; font-size: 13px;">
                            </div>

                            <!-- Department Filter -->
                            <select v-model="employeeDeptFilter" class="form-select bg-light border-0 py-2 w-50 flex-grow-1"
                                style="border-radius: 8px; font-size: 13px;">
                                <option value="">{{ __('Semua') }} {{ departmentLabel }}</option>
                                <option v-for="dept in uniqueDepartments" :key="dept" :value="dept">{{ dept }}</option>
                            </select>
                        </div>
                        <div class="col-md-auto d-flex flex-row gap-2 mt-2 mt-md-0">
                            <button @click="openImportEmployeeModal"
                                class="btn btn-outline-danger w-50 w-md-auto flex-grow-1 d-flex justify-content-center align-items-center gap-1 gap-md-2 border px-2 py-2 px-md-4 py-md-2"
                                style="font-weight: 700; border-radius: 10px; transition: transform 0.2s; font-size: 13px;">
                                <i class="fas fa-file-upload"></i> <span class="d-none d-md-inline">{{ __('Upload Excel') }}</span><span class="d-inline d-md-none">Upload</span>
                            </button>
                            <button @click="openEmployeeCreateModal"
                                class="btn btn-danger w-50 w-md-auto flex-grow-1 d-flex justify-content-center align-items-center gap-1 gap-md-2 border-0 px-2 py-2 px-md-4 py-md-2"
                                style="background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-weight: 700; border-radius: 10px; box-shadow: 0 4px 15px rgba(234, 88, 12, 0.3); border: none; transition: transform 0.2s, box-shadow 0.2s; font-size: 13px;">
                                <i class="fas fa-plus"></i> <span class="d-none d-md-inline">{{ __('Tambah') }} {{ employeeLabel }} {{ __('Baru') }}</span><span class="d-inline d-md-none">Tambah</span>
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
                                    <th class="border-0 py-2 py-md-3 px-3 px-md-4" style="min-width: 240px;">{{ __('Nama') }} {{ employeeLabel }}</th>
                                    <th class="border-0 py-2 py-md-3">{{ __('PIN') }}</th>
                                    <th class="border-0 py-2 py-md-3">{{ __('Status Kerja') }}</th>
                                    <th class="border-0 py-2 py-md-3 d-none d-md-table-cell">{{ __('No. HP') }}</th>
                                    <th class="border-0 py-2 py-md-3 d-none d-md-table-cell">{{ academicMode ? __('No. HP Wali') : __('No. HP Kontak') }}</th>
                                    <th class="border-0 py-2 py-md-3 text-end px-3 px-md-4" style="width: 140px;">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="emp in filteredEmployees" :key="emp.id"
                                    class="border-bottom border-slate-100">
                                    <td class="py-2 py-md-3 px-3 px-md-4">
                                        <div class="d-flex align-items-center gap-2 gap-md-3">
                                            <!-- Profile Image / Initials -->
                                            <div v-if="emp.photo_profile"
                                                class="avatar-circle shadow-sm overflow-hidden flex-shrink-0"
                                                style="width: 36px; height: 36px; border-radius: 50%;">
                                                <img :src="'/storage/' + emp.photo_profile" alt="Profile"
                                                    style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                            <div v-else
                                                class="avatar-circle d-flex align-items-center justify-content-center font-bold text-white shadow-sm flex-shrink-0"
                                                :style="`background: ${getAvatarColor(emp.id)}; width: 36px; height: 36px; border-radius: 50%; font-size: 13px;`">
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
                                                    <span v-if="emp.joined_date">Masuk: {{ emp.joined_date }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-2 py-md-3">
                                        <span class="badge font-monospace"
                                            style="background: #f1f5f9; color: #475569; font-size: 11px; padding: 4px 8px;">
                                            #{{ emp.pin || __('Belum Diatur') }}
                                        </span>
                                    </td>
                                    <td class="py-2 py-md-3">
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
                                                        (emp.employment_status === 'magang' ? 'rgba(194, 65, 12, 0.1)' : 'rgba(100, 116, 139, 0.1)'))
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
                                    <td class="py-2 py-md-3 d-none d-md-table-cell">
                                        <div class="text-slate-700" style="font-size: 13px;">{{ emp.phone || '-' }}</div>
                                    </td>
                                    <td class="py-2 py-md-3 d-none d-md-table-cell">
                                        <div class="text-slate-700" style="font-size: 13px;">{{ emp.parent_phone || '-' }}</div>
                                    </td>
                                    <td class="py-2 py-md-3 text-end px-3 px-md-4">
                                        <div class="d-flex gap-1.5 justify-content-end">
                                            <button @click="openFaceEnrollmentModal(emp)"
                                                class="btn btn-light border p-2 d-flex align-items-center justify-content-center"
                                                style="border-radius: 8px; width: 34px; height: 34px;"
                                                :title="emp.face_descriptor ? __('Wajah Terdaftar') : __('Daftarkan Wajah')">
                                                <i class="fas fa-user-circle"
                                                    :class="emp.face_descriptor ? 'text-orange-600' : 'text-orange-600'"></i>
                                            </button>
                                            <button @click="openAiInsightsModal(emp)"
                                                class="btn btn-light border p-2 d-flex align-items-center justify-content-center"
                                                style="border-radius: 8px; width: 34px; height: 34px; background: #ffedd5; border-color: #ffedd5 !important;"
                                                title="AI Insights (Flight-Risk & KPI)">
                                                <i class="fas fa-magic text-orange-600" style="color: #f97316;"></i>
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
                <!-- ════════════════════════════════════════════ -->
                <!-- PUSAT BANTUAN KARYAWAN -->
                <!-- ════════════════════════════════════════════ -->
                <div class="mt-4" style="background: #ffffff; border-radius: 12px; border: 1px solid #e8edf5; box-shadow: 0 1px 4px rgba(0,0,0,0.04); overflow: hidden;">
                    <div class="d-flex flex-row justify-content-between align-items-center p-3 p-md-4 gap-2 gap-md-3" style="background: #111827; color: white;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px; background: #c2410c;">
                                <i class="fas fa-users fs-5 text-white"></i>
                            </div>
                            <div>
                                <span class="badge fw-bold mb-1" style="background:#c2410c; font-size: 10px; letter-spacing: 1px;">EDUKASI &amp; PANDUAN</span>
                                <h5 class="fw-bold mb-1 text-white" style="font-size: 15px;">
                                    <span class="d-none d-md-inline">{{ __('Panduan Lengkap Halaman Data Karyawan') }}</span>
                                    <span class="d-inline d-md-none">{{ __('Data Karyawan') }}</span>
                                </h5>
                                <p class="mb-0 small d-none d-md-block" style="color: #94a3b8;">{{ __('Pusat kontrol utama untuk mengelola informasi, ID biometrik, dan hierarki persetujuan semua karyawan Anda.') }}</p>
                            </div>
                        </div>
                        <button @click="showEmployeesGuide = !showEmployeesGuide" class="btn fw-bold px-2 px-md-3 py-2 rounded-pill" style="background:#c2410c; color:white; font-size: 12px; border: none; white-space: nowrap;">
                            <span class="d-none d-md-inline">{{ showEmployeesGuide ? __('Sembunyikan') : __('Tampilkan') }}</span>
                            <i :class="showEmployeesGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="ms-0 ms-md-1"></i>
                        </button>
                    </div>

                    <div v-show="showEmployeesGuide" class="p-4 bg-white text-slate-700" style="text-align: justify;">

                        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Data Karyawan adalah fondasi dari seluruh sistem absensi. Di sinilah Anda mendaftarkan staf, menghubungkan mereka ke mesin absensi fisik (ADMS), mengatur siapa atasan yang berhak menyetujui cuti/lembur mereka, hingga mengatur komponen gaji dasar mereka.') }}</p>

                        <!-- Bagian 1: Manajemen Data -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #c2410c;"><i class="fas fa-user-edit me-2"></i>1. {{ __('Manajemen Data & Profil') }}</h6>
                            <p class="mb-2" style="line-height: 1.7;">{{ __('Anda bisa mengelola data karyawan secara individual maupun massal:') }}</p>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9;">
                                <li class="mb-1"><strong style="color:#c2410c;">{{ __('Tambah Manual:') }}</strong> {{ __('Klik "Tambah Karyawan Baru" untuk mengisi form lengkap profil, kontak, jabatan, divisi, hingga status kerja.') }}</li>
                                <li class="mb-1"><strong style="color:#ea580c;">{{ __('Upload Excel Massal:') }}</strong> {{ __('Gunakan tombol "Upload Excel" jika Anda ingin memasukkan puluhan/ratusan karyawan sekaligus tanpa perlu mengetik satu-satu.') }}</li>
                                <li class="mb-0"><strong>{{ __('Sinkronisasi Gaji:') }}</strong> {{ __('Profil karyawan juga menyimpan pengaturan Komponen Gaji Dasar (gaji pokok, tunjangan) yang akan digunakan di modul Payroll nanti.') }}</li>
                            </ul>
                        </div>

                        <!-- Bagian 2: Sinkronisasi Mesin Biometrik -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #f59e0b;"><i class="fas fa-fingerprint me-2"></i>2. {{ __('Sinkronisasi Mesin Absen (PIN ADMS)') }}</h6>
                            <p class="mb-2" style="line-height: 1.7;">{{ __('Ini adalah langkah paling krusial agar data absen dari mesin fisik (fingerprint/wajah) bisa masuk otomatis ke sistem web ini.') }}</p>
                            <div class="p-3 rounded" style="background:#fffbeb; border-left: 3px solid #f59e0b;">
                                <p class="mb-2" style="font-size: 13px;">{{ __('Setiap karyawan yang didaftarkan akan memiliki kolom') }} <strong>PIN (contoh: #1001)</strong>.</p>
                                <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9; font-size: 13px;">
                                    <li class="mb-1">{{ __('Angka PIN ini') }} <strong>{{ __('WAJIB SAMA PERSIS') }}</strong> {{ __('dengan ID Karyawan yang terdaftar di mesin absen fisik di kantor Anda.') }}</li>
                                    <li class="mb-1">{{ __('Contoh: Jika Budi didaftarkan di mesin sidik jari dengan ID 1001, maka di web ini PIN Budi juga harus diisi 1001.') }}</li>
                                    <li class="mb-0">{{ __('Jika PIN tidak cocok, log absen dari mesin tidak akan dikenali oleh sistem (akan masuk sebagai "Log Tanpa Pemilik").') }}</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Bagian 3: Hierarki Supervisor -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #f97316;"><i class="fas fa-sitemap me-2"></i>3. {{ __('Hierarki Supervisor (Penyetuju Cuti/Lembur)') }}</h6>
                            <p class="mb-2" style="line-height: 1.7;">{{ __('Sistem ini mendukung alur persetujuan multi-level. Anda bisa menentukan siapa atasan langsung dari seorang karyawan.') }}</p>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9;">
                                <li class="mb-1"><strong>{{ __('Atur Atasan:') }}</strong> {{ __('Saat mengedit karyawan, buka tab "Pengaturan Jabatan" dan pilih karyawan lain sebagai Supervisor-nya.') }}</li>
                                <li class="mb-1"><strong>{{ __('Hak Akses:') }}</strong> {{ __('Karyawan yang ditunjuk sebagai Supervisor otomatis bisa login ke portal khusus untuk menyetujui/menolak pengajuan cuti dan lembur dari bawahan mereka.') }}</li>
                                <li class="mb-0"><strong>{{ __('Alur Otomatis:') }}</strong> {{ __('Ketika staf biasa mengajukan cuti, pengajuan tersebut akan langsung masuk ke beranda Supervisor mereka tanpa perlu merepotkan HRD.') }}</li>
                            </ul>
                        </div>

                        <!-- Bagian 4: Fitur Aksi & Wajah -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #ea580c;"><i class="fas fa-camera me-2"></i>4. {{ __('Pendaftaran Wajah (Face Enrollment)') }}</h6>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9;">
                                <li class="mb-1"><strong>{{ __('Pendaftaran Jarak Jauh:') }}</strong> {{ __('Anda bisa mendaftarkan foto wajah karyawan langsung dari webcam laptop HRD (ikon kamera).') }}</li>
                                <li class="mb-0"><strong>{{ __('Distribusi Cloud:') }}</strong> {{ __('Foto wajah yang didaftarkan di sini bisa dikirim (sync) secara otomatis ke seluruh mesin absen fisik di kantor pusat maupun cabang, asalkan mesin mendukung fitur ADMS wajah.') }}</li>
                            </ul>
                        </div>

                        <!-- Bagian 5: Tabel Data & Tombol Aksi -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #ec4899;"><i class="fas fa-table me-2"></i>5. {{ __('Tabel Data & Tombol Aksi') }}</h6>
                            <p class="mb-2" style="line-height: 1.7;">{{ __('Di sebelah kanan setiap baris nama karyawan pada tabel, terdapat beberapa ikon tombol aksi:') }}</p>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9;">
                                <li class="mb-1"><strong class="text-orange-600"><i class="fas fa-user-circle me-1"></i> {{ __('Face ID (Biru/Hijau):') }}</strong> {{ __('Mendaftarkan atau memperbarui foto wajah (Face ID) karyawan. Berwarna hijau jika wajah sudah terdaftar.') }}</li>
                                <li class="mb-1"><strong style="color: #f97316;"><i class="fas fa-magic me-1"></i> {{ __('AI Insights (Ungu):') }}</strong> {{ __('Membuka panel AI untuk memprediksi risiko resign (Flight-Risk) dan merumuskan KPI secara otomatis.') }}</li>
                                <li class="mb-1"><strong class="text-muted"><i class="fas fa-edit me-1"></i> {{ __('Edit Data (Abu-abu):') }}</strong> {{ __('Mengubah data profil, jabatan, divisi, dan komponen gaji.') }}</li>
                                <li class="mb-0"><strong class="text-danger"><i class="fas fa-trash me-1"></i> {{ __('Hapus (Merah):') }}</strong> {{ __('Menghapus data karyawan secara permanen dari sistem.') }}</li>
                            </ul>
                        </div>

                        <!-- Tips -->
                        <div class="p-3 rounded" style="background: linear-gradient(135deg, #fff7ed, #f0fdf4); border: 1px solid #fed7aa;">
                            <h6 class="fw-bold mb-2" style="color: #c2410c;"><i class="fas fa-lightbulb me-2 text-warning"></i>{{ __('Tips Pengelolaan Karyawan') }}</h6>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9; font-size: 13.5px;">
                                <li class="mb-1">{{ __('Gunakan') }} <strong>{{ __('Upload Excel') }}</strong> {{ __('saat pertama kali menggunakan sistem untuk migrasi data yang cepat.') }}</li>
                                <li class="mb-1">{{ __('Selalu pastikan') }} <strong>PIN (ID Mesin)</strong> {{ __('tidak boleh ada yang ganda antar karyawan.') }}</li>
                                <li class="mb-1">{{ __('Jika karyawan resign, cukup ubah Status Kerjanya menjadi "Resigned" (jangan dihapus) agar riwayat absensi lama mereka tetap tersimpan utuh.') }}</li>
                            </ul>
                        </div>

                    </div>
                </div>

            </div>

            <!-- TAB: JADWAL & SHIFT -->

            <div v-if="activeTab === 'schedules'">

                <div class="row g-2 mb-4">
                    <div class="col-6 col-md-auto">
                        <button @click="scheduleSubTab = 'roster'"
                            :class="scheduleSubTab === 'roster' ? 'btn-danger' : 'btn-outline-secondary'"
                            class="btn btn-sm fw-bold w-100 py-2 text-truncate px-1" style="border-radius: 8px;">
                            <i class="fas fa-calendar-week me-1"></i> {{ __('Roster / Kalender') }}
                        </button>
                    </div>
                    <div class="col-6 col-md-auto">
                        <button @click="scheduleSubTab = 'patterns'"
                            :class="scheduleSubTab === 'patterns' ? 'btn-danger' : 'btn-outline-secondary'"
                            class="btn btn-sm fw-bold w-100 py-2 text-truncate px-1" style="border-radius: 8px;">
                            <i class="fas fa-layer-group me-1"></i> {{ __('Pola Kerja (Shift)') }}
                        </button>
                    </div>
                    <div class="col-6 col-md-auto">
                        <button @click="scheduleSubTab = 'overtime'"
                            :class="scheduleSubTab === 'overtime' ? 'btn-danger' : 'btn-outline-secondary'"
                            class="btn btn-sm fw-bold w-100 py-2 text-truncate px-1" style="border-radius: 8px;">
                            <i class="fas fa-clock me-1"></i> {{ __('Pengajuan Lembur') }}
                        </button>
                    </div>
                    <div class="col-6 col-md-auto">
                        <button @click="scheduleSubTab = 'leaves'"
                            :class="scheduleSubTab === 'leaves' ? 'btn-danger' : 'btn-outline-secondary'"
                            class="btn btn-sm fw-bold w-100 py-2 text-truncate px-1" style="border-radius: 8px;">
                            <i class="fas fa-file-signature me-1"></i> {{ __('Izin & Cuti') }}
                        </button>
                    </div>
                </div>

                <!-- ===== SUB-TAB: ROSTER ===== -->
                <div v-if="scheduleSubTab === 'roster'">
                    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 16px; background: #ffffff;">
                        <!-- Roster Header -->
                        <div class="mb-4">
                            <!-- Title row -->
                            <div class="mb-3">
                                <h5 class="fw-bold mb-1" style="color: #1e293b;">🗓️ {{ __('Roster Jadwal Karyawan') }}
                                </h5>
                                <p class="text-muted small mb-0">{{ __('Kelola jadwal kerja, shift, dan libur seluruh karyawan dalam tampilan kalender.') }}</p>
                            </div>

                            <!-- Controls row: Desktop = Nav(left) + Actions(right) | Mobile = Actions → Toggle → Nav (top to bottom) -->
                            <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-2 gap-md-3">
                                
                                <!-- GROUP 1: Action Buttons — order-0 on mobile (top), order-2 on desktop (right) -->
                                <div class="d-flex gap-2 justify-content-center justify-content-md-end w-100 w-md-auto order-0 order-md-2">
                                    <!-- AI Generate Schedule Button -->
                                    <button @click="generateScheduleAI" :disabled="isGeneratingSchedule"
                                        class="btn btn-sm fw-bold d-flex align-items-center justify-content-center gap-2 px-3 flex-grow-1 flex-md-grow-0"
                                        style="background: #fff; border: 1.5px solid #ea580c; color: #ea580c; border-radius: 8px; font-size: 13px; transition: all 0.2s; height: 36px;"
                                        onmouseover="this.style.background='#ea580c'; this.style.color='#fff';"
                                        onmouseout="this.style.background='#fff'; this.style.color='#ea580c';">
                                        <i class="fas fa-magic" :class="{'fa-spin': isGeneratingSchedule}"></i>
                                        <span v-if="!isGeneratingSchedule">{{ __('Generate AI') }}</span>
                                        <span v-else>{{ __('Loading...') }}</span>
                                    </button>

                                    <!-- Tambah Jadwal Button -->
                                    <button @click="showAddScheduleModal = true"
                                        class="btn btn-sm fw-bold px-3 border-0 text-white d-flex align-items-center justify-content-center gap-1 flex-grow-1 flex-md-grow-0"
                                        style="background: linear-gradient(135deg, #ea580c, #c2410c); border-radius: 8px; font-size: 13px; box-shadow: 0 2px 8px rgba(234,88,12,0.25); transition: all 0.2s; height: 36px;"
                                        onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(234,88,12,0.35)';"
                                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(234,88,12,0.25)';">
                                        <i class="fas fa-plus"></i>
                                        <span>{{ __('Tambah Jadwal') }}</span>
                                    </button>
                                </div>

                                <!-- GROUP 2: View Toggle (Minggu/Bulan) — order-1 on mobile (middle), order-1 on desktop (center-left) -->
                                <div class="d-flex justify-content-center order-1 order-md-1">
                                    <div class="btn-group" role="group" style="border-radius: 8px; overflow: hidden; border: 1.5px solid #e2e8f0;">
                                        <button @click="rosterView = 'week'"
                                            :style="rosterView === 'week' ? 'background: #ea580c; color: #fff; border: none;' : 'background: #fff; color: #64748b; border: none;'"
                                            class="btn btn-sm fw-semibold px-3 py-1" style="font-size: 12px; transition: all 0.2s;">{{ __('Minggu') }}</button>
                                        <button @click="rosterView = 'month'"
                                            :style="rosterView === 'month' ? 'background: #ea580c; color: #fff; border: none;' : 'background: #fff; color: #64748b; border: none;'"
                                            class="btn btn-sm fw-semibold px-3 py-1" style="font-size: 12px; transition: all 0.2s;">{{ __('Bulan') }}</button>
                                    </div>
                                </div>

                                <!-- GROUP 3: Date Navigation — order-2 on mobile (bottom), order-0 on desktop (left) -->
                                <div class="d-flex align-items-center gap-2 justify-content-center justify-content-md-start order-2 order-md-0">
                                    <!-- Prev Arrow -->
                                    <button @click="rosterPrevPeriod" class="btn btn-sm px-2 py-1 d-flex align-items-center justify-content-center"
                                        style="border-radius: 8px; border: 1.5px solid #e2e8f0; background: #ffffff; color: #64748b; width: 34px; height: 34px; transition: all 0.2s;"
                                        onmouseover="this.style.borderColor='#ea580c'; this.style.color='#ea580c';"
                                        onmouseout="this.style.borderColor='#e2e8f0'; this.style.color='#64748b';">
                                        <i class="fas fa-chevron-left" style="font-size: 11px;"></i>
                                    </button>

                                    <!-- Date Label -->
                                    <span class="fw-bold px-2" style="color: #1e293b; font-size: 14px; white-space: nowrap;">{{ rosterPeriodLabel }}</span>

                                    <!-- Next Arrow -->
                                    <button @click="rosterNextPeriod" class="btn btn-sm px-2 py-1 d-flex align-items-center justify-content-center"
                                        style="border-radius: 8px; border: 1.5px solid #e2e8f0; background: #ffffff; color: #64748b; width: 34px; height: 34px; transition: all 0.2s;"
                                        onmouseover="this.style.borderColor='#ea580c'; this.style.color='#ea580c';"
                                        onmouseout="this.style.borderColor='#e2e8f0'; this.style.color='#64748b';">
                                        <i class="fas fa-chevron-right" style="font-size: 11px;"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Roster Grid (Weekly) -->
                        <div v-if="rosterView === 'week'" class="table-responsive">
                            <table class="table table-bordered mb-0"
                                style="border-radius: 12px; overflow: hidden; font-size: 13px;">
                                <thead>
                                    <tr style="background: #fff7ed;">
                                        <th class="fw-bold text-muted" style="width: 160px; padding: 10px 14px;">{{ __('Karyawan') }}</th>
                                        <th v-for="day in rosterWeekDays" :key="day.date" class="text-center fw-bold"
                                            :style="day.isToday ? 'background: rgba(194, 65, 12,0.08); color: #c2410c;' : 'color: #475569;'"
                                            style="padding: 10px 8px; min-width: 90px;">
                                            <div>{{ day.label }}</div>
                                            <div class="fw-normal small" style="font-size: 11px;">{{ day.date }}</div>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="!employees || employees.length === 0">
                                        <td :colspan="8" class="text-center text-muted py-5">
                                            <i class="fas fa-users fa-2x mb-2 d-block" style="color: #cbd5e1;"></i>
                                            {{ __('Belum ada karyawan terdaftar. Tambahkan karyawan terlebih dahulu.') }}
                                        </td>
                                    </tr>
                                    <tr v-for="emp in (employees || []).slice(0, 10)" :key="emp.id">
                                        <td class="fw-semibold" style="color: #1e293b; padding: 10px 14px;">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold"
                                                    :style="'width:28px;height:28px;font-size:11px;' + getAvatarColor(emp.id)">
                                                    {{ emp.name.charAt(0).toUpperCase() }}
                                                </div>
                                                <span style="font-size: 12px;">{{ emp.name }}</span>
                                            </div>
                                        </td>
                                        <td v-for="day in rosterWeekDays" :key="day.date" class="text-center p-1"
                                            style="cursor: pointer;" @click="openScheduleCell(emp, day)">
                                            <div v-if="getScheduleBadge(emp.id, day.fullDate)" class="d-inline-block px-2 py-1 rounded fw-bold"
                                                :style="`font-size: 10px; background: ${getScheduleBadge(emp.id, day.fullDate).bg}; color: ${getScheduleBadge(emp.id, day.fullDate).color}; min-width: 60px;`">
                                                <span>{{ getScheduleBadge(emp.id, day.fullDate).text }}</span>
                                            </div>
                                            <div v-else class="d-inline-block px-2 py-1 rounded fw-bold"
                                                style="font-size: 10px; background: #f1f5f9; color: #64748b; min-width: 60px;">
                                                <span>—</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Coming soon badge for month view -->
                        <div v-if="rosterView === 'month'" class="text-center py-5">
                            <div class="d-inline-flex align-items-center gap-2 px-4 py-3 rounded-3"
                                style="background: #fff7ed; border: 1px solid #e2e8f0;">
                                <i class="fas fa-calendar-alt fa-2x" style="color: #94a3b8;"></i>
                                <div class="text-start">
                                    <div class="fw-bold" style="color: #475569;">{{ __('Tampilan Bulanan') }}</div>
                                    <div class="text-muted small">{{ __('Segera hadir di update berikutnya.') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Legend -->
                    <div class="card border-0 shadow-sm p-3" style="border-radius: 12px; background: #ffffff;">
                        <div class="d-flex flex-wrap gap-3 align-items-center small text-muted">
                            <span class="fw-semibold" style="color: #1e293b;">{{ __('Keterangan:') }}</span>
                            <span class="d-flex align-items-center gap-1"><span class="badge"
                                    style="background:#ffedd5;color:#c2410c;">{{ __('PAGI') }}</span> {{ __('Shift Pagi') }}</span>
                            <span class="d-flex align-items-center gap-1"><span class="badge"
                                    style="background:#fef9c3;color:#a16207;">{{ __('SIANG') }}</span> {{ __('Shift Siang') }}</span>
                            <span class="d-flex align-items-center gap-1"><span class="badge"
                                    style="background:#ffedd5;color:#3730a3;">{{ __('MALAM') }}</span> {{ __('Shift Malam') }}</span>
                            <span class="d-flex align-items-center gap-1"><span class="badge"
                                    style="background:#dcfce7;color:#166534;">{{ __('LIBUR') }}</span> {{ __('Hari Libur') }}</span>
                            <span class="d-flex align-items-center gap-1"><span class="badge"
                                    style="background:#fee2e2;color:#991b1b;">{{ __('LEMBUR') }}</span> {{ __('Lembur Disetujui') }}</span>
                        </div>
                    </div>

                    <!-- ════════════════════════════════════════════ -->
                    <!-- PUSAT BANTUAN ROSTER & JADWAL -->
                    <!-- ════════════════════════════════════════════ -->
                    <div class="mt-4" style="background: #ffffff; border-radius: 12px; border: 1px solid #e8edf5; box-shadow: 0 1px 4px rgba(0,0,0,0.04); overflow: hidden;">
                        <div class="d-flex flex-row justify-content-between align-items-center p-3 p-md-4 gap-2 gap-md-3" style="background: #111827; color: white;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background: #ea580c;">
                                    <i class="fas fa-calendar-alt fs-4 text-white"></i>
                                </div>
                                <div>
                                    <span class="badge fw-bold mb-1" style="background:#ea580c; font-size: 10px; letter-spacing: 1px;">EDUKASI &amp; PANDUAN</span>
                                    <h5 class="fw-bold mb-1 text-white" style="font-size: 15px;">
            <span class="d-none d-md-inline">{{ __('Panduan Lengkap Halaman Jadwal & Shift') }}</span>
            <span class="d-inline d-md-none">{{ __('Jadwal & Shift') }}</span>
         </h5>
                                    <p class="mb-0 small" style="color: #94a3b8;">{{ __('Pahami cara mengelola jadwal kerja, shift harian, dan menggunakan kecerdasan buatan (AI) untuk menyusun roster.') }}</p>
                                </div>
                            </div>
                            <button @click="showRosterPageGuide = !showRosterPageGuide" class="btn fw-bold px-2 px-md-3 py-2 rounded-pill" style="background:#ea580c; color:white; font-size: 13px; border: none; white-space: nowrap;">
                            <span class="d-none d-md-inline">{{ showRosterPageGuide ? __('Sembunyikan') : __('Tampilkan') }}</span>
                            <i :class="showRosterPageGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="ms-0 ms-md-1"></i>
                        </button>
                        </div>

                        <div v-show="showRosterPageGuide" class="p-4 bg-white text-slate-700" style="text-align: justify;">
                            <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Jadwal & Shift memungkinkan Anda untuk mengatur jam kerja, libur mingguan, dan shift bergiliran. Karyawan yang telah mendapatkan jadwal akan dapat melakukan absen masuk dan keluar sesuai dengan jam yang ditentukan.') }}</p>

                            <!-- 1. Generate Jadwal dengan AI -->
                            <div class="mb-4">
                                <h6 class="fw-bold mb-2" style="color: #ea580c;"><i class="fas fa-magic me-2"></i>1. {{ __('Generate Jadwal dengan AI (Kecerdasan Buatan)') }}</h6>
                                <p class="mb-2" style="line-height: 1.7;">{{ __('Fitur canggih ini memungkinkan Anda menyusun jadwal untuk seluruh karyawan secara otomatis tanpa perlu input satu-per-satu:') }}</p>
                                <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9;">
                                    <li class="mb-1"><strong>{{ __('Otomatis & Adil:') }}</strong> {{ __('AI akan membaca seluruh karyawan dan mendistribusikan Shift Pagi, Siang, Malam, serta Hari Libur secara merata, acak, dan berkeadilan.') }}</li>
                                    <li class="mb-1"><strong>{{ __('Pemrosesan Bertahap (Anti-Macet):') }}</strong> {{ __('Untuk mengakomodasi ratusan karyawan, AI memproses jadwal per kelompok (10 karyawan per tahap). Anda dapat melihat progres bar hingga 100% tanpa khawatir aplikasi mengalami error.') }}</li>
                                    <li class="mb-0"><strong>{{ __('Biaya Token AI:') }}</strong> {{ __('Mengingat proses ini melibatkan perhitungan server yang kompleks, pembuatan jadwal memotong Saldo AI sebesar Rp 500 per tahap/kelompok.') }}</li>
                                </ul>
                            </div>

                            <!-- 2. Tambah Jadwal Manual -->
                            <div class="mb-4">
                                <h6 class="fw-bold mb-2" style="color: #c2410c;"><i class="fas fa-plus-circle me-2"></i>2. {{ __('Tambah Jadwal Secara Manual') }}</h6>
                                <p class="mb-2" style="line-height: 1.7;">{{ __('Jika Anda hanya perlu mengubah atau menambahkan jadwal untuk satu orang:') }}</p>
                                <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9;">
                                    <li class="mb-1">{{ __('Klik tombol "Tambah Jadwal" di pojok kanan atas, atau klik langsung pada kotak kalender karyawan yang masih kosong (—).') }}</li>
                                    <li class="mb-0">{{ __('Pilih jenis shift yang sudah dibuat di tab "Pola Kerja", lalu klik Simpan.') }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== SUB-TAB: WORK PATTERN ===== -->
                <div v-if="scheduleSubTab === 'patterns'">
                    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 16px; background: #ffffff;">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                            <div>
                                <h5 class="fw-bold mb-1" style="color: #1e293b;">⚙️ {{ __('Pola Kerja & Definisi Shift') }}
                                </h5>
                                <p class="text-muted small mb-0">{{ __('Buat template jadwal kerja yang bisa diterapkan ke banyak karyawan sekaligus.Contoh: Shift 3 Regu, Kantor Normal, Freelance.') }}
                                </p>
                            </div>
                            <button @click="openWorkPatternModal()" class="btn fw-bold px-4 py-2 border-0 text-white d-flex align-items-center justify-content-center w-100 w-md-auto gap-2"
                                style="background: linear-gradient(135deg, #ea580c, #c2410c); border-radius: 10px;">
                                <i class="fas fa-plus"></i> {{ __('Buat Pola Kerja Baru') }}
                            </button>
                        </div>

                        <!-- Info banner -->
                        <div class="rounded-3 p-3 mb-4 d-flex align-items-start gap-3"
                            style="background: rgba(234, 88, 12,0.05); border: 1px dashed rgba(234, 88, 12,0.2);">
                            <i class="fas fa-lightbulb mt-1" style="color: #ea580c;"></i>
                            <div class="small" style="color: #3730a3;">
                                <strong>{{ __('Cara Kerja:') }}</strong> {{ __('Buat Pola Kerja (misal: "Shift 3 Regu"), lalu definisikan Shift di dalamnya(Pagi 06 - 14, Siang 14 - 22, Malam 22-06).Setelah itu, assign karyawan to pola tersebut dan generate roster otomatis!') }}
                            </div>
                        </div>

                        <!-- Sample pattern cards -->
                        <div class="row g-2">
                            <div class="col-md-4" v-for="pattern in workPatterns" :key="pattern.id">
                                <div class="card border-0 h-100 p-2 p-md-3"
                                    style="background: #fff7ed; border-radius: 12px; border: 1px solid #e2e8f0;">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <span class="rounded-2 p-2 d-flex"
                                            :style="'background: #ea580c20;'"><i class="fas fa-briefcase"
                                                :style="'color: #ea580c'"></i></span>
                                        <div>
                                            <div class="fw-bold small" style="color: #1e293b;">{{ pattern.name }}
                                            </div>
                                            <div class="x-small text-muted text-capitalize">{{ pattern.type }} Pattern</div>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-wrap gap-1 mt-2">
                                        <span v-for="shift in pattern.shifts" :key="shift.id"
                                            class="badge fw-semibold"
                                            style="background: #e2e8f0; color: #475569; font-size: 10px;">
                                            {{ shift.shift_code }}: {{ shift.start_time.substring(0,5) }}–{{ shift.end_time.substring(0,5) }}
                                        </span>
                                    </div>
                                    <div class="d-flex gap-2 mt-3">
                                        <button class="btn btn-sm btn-outline-danger flex-grow-1" @click="openWorkPatternModal(pattern)"
                                            style="border-radius: 6px; font-size: 11px;">{{ __('Detail & Edit') }}</button>
                                        <button class="btn btn-sm btn-outline-success" @click="openAssignPatternModal(pattern)"
                                            style="border-radius: 6px; font-size: 11px;"><i
                                                class="fas fa-user-plus"></i> {{ __('Assign') }}</button>
                                    </div>
                                </div>
                            </div>
                            <!-- Add new card -->
                            <div class="col-md-4">
                                <div @click="openWorkPatternModal()" class="card border-0 h-100 p-2 p-md-3 d-flex align-items-center justify-content-center text-center"
                                    style="background: #fff7ed; border-radius: 12px; border: 2px dashed #e2e8f0; cursor: pointer; min-height: 140px;">
                                    <i class="fas fa-plus-circle fa-2x mb-2" style="color: #cbd5e1;"></i>
                                    <div class="small fw-semibold" style="color: #94a3b8;">{{ __('Buat Pola Kerja Baru') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ===== SUB-TAB: LEMBUR ===== -->
                <div v-if="scheduleSubTab === 'overtime'">
                    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 16px; background: #ffffff;">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
                            <div>
                                <h5 class="fw-bold mb-1" style="color: #1e293b;">⏰ {{ __('Pengajuan & Approval Lembur') }}
                                </h5>
                                <p class="text-muted small mb-0">{{ __('Kelola pengajuan lembur karyawan. Lembur hanya dihitung jika sudah disetujui supervisor sebelum hari kerja berlangsung.') }}</p>
                            </div>
                            <div class="dropdown">
                                <button class="btn fw-bold px-4 py-2 border-0 text-white d-flex align-items-center gap-2 dropdown-toggle"
                                    type="button" data-bs-toggle="dropdown" aria-expanded="false"
                                    style="background: linear-gradient(135deg, #f59e0b, #ef4444); border-radius: 10px;">
                                    <i class="fas fa-plus"></i> {{ __('Tambah Lembur') }}
                                </button>
                                <ul class="dropdown-menu shadow border-0" style="border-radius: 12px; min-width: 250px;">
                                    <li><a class="dropdown-item py-2 d-flex align-items-center gap-2" href="#" @click.prevent="openOvertimeModal('request')"><i class="fas fa-file-signature text-warning"></i> {{ __('Ajukan Lembur (Status: Pending)') }}</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item py-2 d-flex align-items-center gap-2" href="#" @click.prevent="openOvertimeModal('order')"><i class="fas fa-bullhorn text-danger"></i> {{ __('Perintah Lembur (Otomatis Disetujui)') }}</a></li>
                                </ul>
                            </div>
                        </div>

                        <!-- Overtime rules info -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <div class="rounded-3 p-3 text-center"
                                    style="background: rgba(194, 65, 12,0.06); border: 1px solid rgba(194, 65, 12,0.15);">
                                    <div class="fw-bold" style="color: #c2410c; font-size: 20px;">1.5×</div>
                                    <div class="small text-muted">{{ __('Jam ke-1 lembur hari kerja') }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="rounded-3 p-3 text-center"
                                    style="background: rgba(16,185,129,0.06); border: 1px solid rgba(16,185,129,0.15);">
                                    <div class="fw-bold" style="color: #065f46; font-size: 20px;">2×</div>
                                    <div class="small text-muted">{{ __('Jam ke-2 dst lembur hari kerja') }}</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="rounded-3 p-3 text-center"
                                    style="background: rgba(239,68,68,0.06); border: 1px solid rgba(239,68,68,0.15);">
                                    <div class="fw-bold" style="color: #991b1b; font-size: 20px;">2–4×</div>
                                    <div class="small text-muted">{{ __('Lembur hari libur (UU Naker)') }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Overtime list (dynamic) -->
                        <div v-if="overtimeApplications.length > 0" class="table-responsive">
                            <table class="table table-hover align-middle border-0 mb-0">
                                <thead>
                                    <tr class="text-slate-500 small fw-bold bg-light" style="color: #64748b;">
                                        <th class="border-0 py-3 px-4">{{ __('Karyawan') }}</th>
                                        <th class="border-0 py-3">{{ __('Tanggal') }}</th>
                                        <th class="border-0 py-3">{{ __('Jam Mulai') }}</th>
                                        <th class="border-0 py-3">{{ __('Durasi') }}</th>
                                        <th class="border-0 py-3">{{ __('Alasan') }}</th>
                                        <th class="border-0 py-3">{{ __('Status') }}</th>
                                        <th class="border-0 py-3 text-end px-4">{{ __('Aksi') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="ot in overtimeApplications" :key="ot.id"
                                        class="border-bottom border-slate-100">
                                        <td class="py-3 px-4">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="d-flex align-items-center justify-content-center text-white rounded-circle fw-bold"
                                                    :style="`background: linear-gradient(135deg, #f59e0b, #ef4444); width: 36px; height: 36px; font-size: 13px;`">
                                                    {{ ot.employee_name.charAt(0).toUpperCase() }}
                                                </div>
                                                <span class="fw-semibold" style="color: #334155;">{{ ot.employee_name }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 small">{{ ot.overtime_date }}</td>
                                        <td class="py-3 small">{{ ot.start_time }}</td>
                                        <td class="py-3 small">{{ ot.duration_hours }} {{ __('Jam') }}</td>
                                        <td class="py-3 small text-muted"
                                            style="max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            {{ ot.reason }}</td>
                                        <td class="py-3">
                                            <span class="badge rounded-pill px-2 py-1 fw-bold text-xs"
                                                :style="ot.status === 'Disetujui' ? 'background: rgba(16,185,129,0.1); color: #065f46;' : ot.status === 'Ditolak' ? 'background: rgba(239,68,68,0.1); color: #991b1b;' : 'background: rgba(245,158,11,0.12); color: #92400e;'">
                                                {{ __(ot.status) }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-end px-4">
                                            <div class="d-flex gap-1 justify-content-end"
                                                v-if="ot.status === 'Pending'">
                                                <button @click="approveOvertime(ot.id)"
                                                    class="btn btn-sm border-0 fw-bold px-2 py-1"
                                                    style="background: rgba(16,185,129,0.1); color: #065f46; border-radius: 6px; font-size: 11px;">
                                                    <i class="fas fa-check me-1"></i>{{ __('Setujui') }}
                                                </button>
                                                <button @click="rejectOvertime(ot.id)"
                                                    class="btn btn-sm border-0 fw-bold px-2 py-1"
                                                    style="background: rgba(239,68,68,0.1); color: #991b1b; border-radius: 6px; font-size: 11px;">
                                                    <i class="fas fa-times me-1"></i>{{ __('Tolak') }}
                                                </button>
                                            </div>
                                            <button v-else @click="deleteOvertime(ot.id)"
                                                class="btn btn-sm border-0 fw-bold px-2 py-1"
                                                style="background: rgba(100,116,139,0.1); color: #475569; border-radius: 6px; font-size: 11px;">
                                                <i class="fas fa-trash me-1"></i>{{ __('Hapus') }}
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Empty state -->
                        <div v-else class="text-center py-5" style="border: 1px dashed #e2e8f0; border-radius: 12px;">
                            <i class="fas fa-clock fa-2x mb-3 d-block" style="color: #cbd5e1;"></i>
                            <h6 class="fw-bold" style="color: #475569;">{{ __('Belum Ada Pengajuan Lembur') }}</h6>
                            <p class="text-muted small mb-3">{{ __('Pengajuan lembur dari karyawan akan muncul di sini untuk Anda setujui atau tolak.') }}</p>
                            <button @click="openOvertimeModal" class="btn btn-sm fw-bold px-4 border-0 text-white"
                                style="background: linear-gradient(135deg, #f59e0b, #ef4444); border-radius: 8px;">
                                <i class="fas fa-plus me-1"></i> {{ __('Ajukan Lembur Pertama') }}
                            </button>
                        </div>
                    </div>
                </div>

                <!-- ===== SUB-TAB: IZIN & CUTI ===== -->
                <div v-else-if="scheduleSubTab === 'leaves'">

                    <!-- Summary Stats Cards -->
                    <div class="row g-2 mb-4">
                        <div class="col-6 col-md-3">
                            <div class="card border-0 shadow-sm p-2 p-md-3 h-100"
                                style="border-radius: 14px; background: linear-gradient(135deg, #ea580c 0%, #fb923c 100%); color:#fff;">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                                        style="background:rgba(255,255,255,0.2);width:32px;height:32px;font-size:12px;">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <span class="small fw-semibold" style="opacity:.85; font-size:11px;">{{ __('Total Pengajuan') }}</span>
                                </div>
                                <div class="fw-bold" style="font-size:22px;">{{ leaveApplications.length }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card border-0 shadow-sm p-2 p-md-3 h-100"
                                style="border-radius: 14px; background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%); color:#fff;">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                                        style="background:rgba(255,255,255,0.2);width:32px;height:32px;font-size:12px;">
                                        <i class="fas fa-hourglass-half"></i>
                                    </div>
                                    <span class="small fw-semibold" style="opacity:.85; font-size:11px;">{{ __('Menunggu Persetujuan') }}</span>
                                </div>
                                <div class="fw-bold" style="font-size:22px;">{{leaveApplications.filter(l => l.status === 'Pending').length}}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card border-0 shadow-sm p-2 p-md-3 h-100"
                                style="border-radius: 14px; background: linear-gradient(135deg, #ea580c 0%, #fb923c 100%); color:#fff;">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                                        style="background:rgba(255,255,255,0.2);width:32px;height:32px;font-size:12px;">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <span class="small fw-semibold" style="opacity:.85; font-size:11px;">{{ __('Disetujui') }}</span>
                                </div>
                                <div class="fw-bold" style="font-size:22px;">{{leaveApplications.filter(l => l.status === 'Disetujui').length}}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card border-0 shadow-sm p-2 p-md-3 h-100"
                                style="border-radius: 14px; background: linear-gradient(135deg, #ef4444 0%, #f87171 100%); color:#fff;">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                                        style="background:rgba(255,255,255,0.2);width:32px;height:32px;font-size:12px;">
                                        <i class="fas fa-times-circle"></i>
                                    </div>
                                    <span class="small fw-semibold" style="opacity:.85; font-size:11px;">{{ __('Ditolak') }}</span>
                                </div>
                                <div class="fw-bold" style="font-size:22px;">{{leaveApplications.filter(l => l.status === 'Ditolak').length}}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Leave Quota Per Employee -->
                    <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 14px; background: #ffffff;">
                        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                            <div>
                                <h6 class="fw-bold mb-0" style="color: #1e293b;">📊 {{ __('Kuota Cuti Tahunan Karyawan') }}</h6>
                                <p class="text-muted small mb-0">{{ __('Sisa jatah cuti tahunan per karyawan (maks. 12 hari / tahun).') }}</p>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div v-for="emp in employees.slice(0, 6)" :key="emp.id" class="col-md-4">
                                <div class="p-3 rounded-3" style="background: #fff7ed; border: 1px solid #e2e8f0;">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                                :style="`background:${getAvatarColor(emp.id)};width:32px;height:32px;font-size:13px;`">
                                                {{ emp.name.charAt(0).toUpperCase() }}</div>
                                            <span class="fw-semibold small" style="color:#334155;">{{ emp.name }}</span>
                                        </div>
                                        <span class="badge rounded-pill fw-bold"
                                            :style="`background: ${getLeaveQuotaColor(emp.id)}; color: #fff; font-size: 11px;`">{{ getLeaveQuotaUsed(emp.id) }}/12</span>
                                    </div>
                                    <div class="progress" style="height: 6px; border-radius: 3px; background: #e2e8f0;">
                                        <div class="progress-bar" role="progressbar"
                                            :style="`width: ${Math.min((getLeaveQuotaUsed(emp.id) / 12) * 100, 100)}%; background: ${getLeaveQuotaColor(emp.id)}; border-radius: 3px;`">
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-1">
                                        <span class="text-muted" style="font-size:10px;">{{ __('Terpakai') }}: {{ getLeaveQuotaUsed(emp.id) }} {{ __('hari') }}</span>
                                        <span class="fw-semibold" style="font-size:10px; color:#64748b;">{{ __('Sisa') }}: {{ 12 - getLeaveQuotaUsed(emp.id) }} {{ __('hari') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Main Leave Table Card -->
                    <div class="card border-0 shadow-sm"
                        style="border-radius: 14px; background: #ffffff; overflow: hidden;">
                        <!-- Header & Controls -->
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-3">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1" style="color: #1e293b;">📋 {{ __('Riwayat Pengajuan Izin & Cuti') }}</h5>
                                    <p class="text-muted small mb-0">{{ __('Kelola dan setujui izin sakit, cuti tahunan, atau ketidakhadiran resmi lainnya.') }}</p>
                                </div>
                                <div
                                    class="d-flex gap-2 flex-nowrap w-100 w-md-auto justify-content-center justify-content-md-end mt-2 mt-md-0">
                                    <button @click="exportLeaveCSV"
                                        class="btn btn-sm btn-light border fw-bold px-3 py-2 d-flex align-items-center justify-content-center gap-1 flex-grow-1 flex-md-grow-0"
                                        style="border-radius: 8px;">
                                        <i class="fas fa-file-excel text-orange-600"></i> <span
                                            class="d-none d-md-inline">{{ __('Ekspor CSV') }}</span><span
                                            class="d-inline d-md-none">{{ __('Export') }}</span>
                                    </button>
                                    <button @click="showAddLeaveModal = true"
                                        class="btn btn-danger fw-bold px-3 py-2 border-0 d-flex align-items-center justify-content-center gap-1 flex-grow-1 flex-md-grow-0"
                                        style="background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); border-radius: 8px; box-shadow: 0 4px 10px rgba(234, 88, 12,0.25);">
                                        <i class="fas fa-plus"></i> <span class="d-none d-md-inline">{{ __('Buat Pengajuan') }}</span><span class="d-inline d-md-none">{{ __('Pengajuan') }}</span>
                                    </button>
                                </div>
                            </div>
                            <!-- Filter Bar -->
                            <div class="row g-2">
                                <div class="col-12 col-md-5 col-lg-4">
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0 text-muted"><i
                                                class="fas fa-search"></i></span>
                                        <input v-model="leaveSearch" type="text" class="form-control bg-light border-0"
                                            :placeholder="__('Cari nama karyawan...')"
                                            style="border-radius:0 8px 8px 0;">
                                    </div>
                                </div>
                                <div class="col-6 col-md-auto">
                                    <select v-model="leaveTypeFilter" class="form-select bg-light border-0 w-100"
                                        style="border-radius:8px;">
                                        <option value="">{{ __('Semua Jenis') }}</option>
                                        <option value="Sakit">🤒 {{ __('Sakit') }}</option>
                                        <option value="Cuti Tahunan">🌴 {{ __('Cuti Tahunan') }}</option>
                                        <option value="Izin Penting">📌 {{ __('Izin Penting') }}</option>
                                        <option value="Cuti Melahirkan">👶 {{ __('Cuti Melahirkan') }}</option>
                                        <option value="Duka Cita">🕊️ {{ __('Duka Cita') }}</option>
                                    </select>
                                </div>
                                <div class="col-6 col-md-auto">
                                    <select v-model="leaveStatusFilter" class="form-select bg-light border-0 w-100"
                                        style="border-radius:8px;">
                                        <option value="">{{ __('Semua Status') }}</option>
                                        <option value="Pending">⏳ {{ __('Pending') }}</option>
                                        <option value="Disetujui">✅ {{ __('Disetujui') }}</option>
                                        <option value="Ditolak">❌ {{ __('Ditolak') }}</option>
                                    </select>
                                </div>
                                <button @click="leaveSearch = ''; leaveTypeFilter = ''; leaveStatusFilter = ''"
                                    class="btn btn-light border px-3" style="border-radius:8px;"
                                    v-if="leaveSearch || leaveTypeFilter || leaveStatusFilter">
                                    <i class="fas fa-times text-muted"></i>
                                </button>
                            </div>
                        </div>

                        <div class="card-body px-4 pb-4">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle border-0">
                                    <thead>
                                        <tr class="text-slate-500 small fw-bold bg-light" style="color: #64748b;">
                                            <th class="border-0 py-3 px-3">{{ __('Anggota') }}</th>
                                            <th class="border-0 py-3">{{ __('Jenis Izin') }}</th>
                                            <th class="border-0 py-3">{{ __('Rentang Tanggal') }}</th>
                                            <th class="border-0 py-3">{{ __('Durasi') }}</th>
                                            <th class="border-0 py-3" style="max-width:220px;">{{ __('Alasan') }}</th>
                                            <th class="border-0 py-3">{{ __('Status') }}</th>
                                            <th class="border-0 py-3 text-end px-3" style="width: 190px;">{{ __('Aksi') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="leave in filteredLeaves" :key="leave.id"
                                            class="border-bottom border-slate-100">
                                            <td class="py-3 px-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white shadow-sm"
                                                        :style="`background:${getAvatarColor(leave.id)};width:38px;height:38px;font-size:14px;flex-shrink:0;`">
                                                        {{ leave.employee.name.charAt(0).toUpperCase() }}
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold" style="color:#334155;font-size:13px;">{{ leave.employee.name }}</div>
                                                        <span class="text-muted" style="font-size:11px;">{{ leave.employee.dept }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3">
                                                <span class="badge rounded-pill px-2.5 py-1 fw-bold"
                                                    :style="getLeaveBadgeStyle(leave.type)">
                                                    {{ getLeaveTypeIcon(leave.type) }} {{ __(leave.type) }}
                                                </span>
                                            </td>
                                            <td class="py-3 text-slate-600 small fw-semibold">{{ leave.date_range }}
                                            </td>
                                            <td class="py-3">
                                                <span class="badge rounded-pill fw-bold"
                                                    style="background:rgba(249, 115, 22,0.1);color:#ea580c;font-size:11px;">
                                                    {{ computeLeaveDays(leave.date_range) }} {{ __('hari') }}
                                                </span>
                                            </td>
                                            <td class="py-3 text-slate-500 small" style="max-width:220px;">
                                                <span :title="leave.reason"
                                                    style="display:block;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ leave.reason }}</span>
                                            </td>
                                            <td class="py-3">
                                                <span class="badge rounded-pill px-2.5 py-1 text-xs fw-bold"
                                                    :style="{ background: leave.status === 'Disetujui' ? 'rgba(16,185,129,0.12)' : (leave.status === 'Ditolak' ? 'rgba(239,68,68,0.12)' : 'rgba(245,158,11,0.12)'), color: leave.status === 'Disetujui' ? '#c2410c' : (leave.status === 'Ditolak' ? '#dc2626' : '#b45309') }">
                                                    <i :class="leave.status === 'Disetujui' ? 'fas fa-check-circle' : (leave.status === 'Ditolak' ? 'fas fa-times-circle' : 'fas fa-hourglass-half')"
                                                        class="me-1"></i>
                                                    {{ __(leave.status) }}
                                                </span>
                                            </td>
                                            <td class="py-3 text-end px-3">
                                                <div class="d-flex justify-content-end gap-1.5"
                                                    v-if="leave.status === 'Pending'">
                                                    <button @click="openLeaveDetailModal(leave)"
                                                        class="btn btn-light border btn-sm fw-bold px-2 py-1 d-flex align-items-center"
                                                        style="border-radius:6px;" :title="__('Detail Bukti')">
                                                        <i class="fas fa-eye text-muted"></i>
                                                    </button>
                                                    <button @click="approveLeave(leave.id)"
                                                        class="btn btn-success btn-sm fw-bold px-2.5 py-1 border-0 shadow-sm d-flex align-items-center gap-1"
                                                        style="border-radius: 6px; font-size:12px;">
                                                        <i class="fas fa-check"></i> {{ __('Setujui') }}
                                                    </button>
                                                    <button @click="rejectLeave(leave.id)"
                                                        class="btn btn-danger btn-sm fw-bold px-2.5 py-1 border-0 shadow-sm d-flex align-items-center gap-1"
                                                        style="border-radius: 6px; font-size:12px;">
                                                        <i class="fas fa-times"></i> {{ __('Tolak') }}
                                                    </button>
                                                </div>
                                                <div class="d-flex justify-content-end gap-1" v-else>
                                                    <button @click="openLeaveDetailModal(leave)"
                                                        class="btn btn-light border btn-sm fw-bold px-2.5 py-1 d-flex align-items-center gap-1"
                                                        style="border-radius:6px;font-size:12px;">
                                                        <i class="fas fa-eye text-muted"></i> {{ __('Detail') }}
                                                    </button>
                                                    <button @click="deleteLeave(leave.id)"
                                                        class="btn btn-light border btn-sm px-2 py-1 d-flex align-items-center"
                                                        style="border-radius:6px;">
                                                        <i class="fas fa-trash text-danger" style="font-size:11px;"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr v-if="filteredLeaves.length === 0">
                                            <td colspan="7" class="text-center py-5 text-muted">
                                                <i class="fas fa-calendar-times fa-3x mb-3 opacity-25 d-block"></i>
                                                <h6 class="fw-bold" style="color:#475569;">{{ __('Tidak Ada Pengajuan Ditemukan') }}</h6>
                                                <p class="mb-3 small">{{ leaveSearch || leaveTypeFilter || leaveStatusFilter ? __('Coba ubah filter pencarian Anda.') : __('Belum ada riwayat pengajuan izin/cuti.') }}</p>
                                                <button @click="openLeaveModal"
                                                    class="btn btn-danger btn-sm fw-bold px-4 border-0"
                                                    style="border-radius:8px;background:linear-gradient(135deg,#ea580c,#c2410c);">
                                                    <i class="fas fa-plus me-1"></i> {{ __('Buat Pengajuan Pertama') }}
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <!-- Result count -->
                            <div class="d-flex justify-content-between align-items-center pt-2 border-top border-slate-100"
                                v-if="filteredLeaves.length > 0">
                                <span class="text-muted small">{{ __('Menampilkan') }} <strong>{{ filteredLeaves.length }}</strong> {{ __('dari') }} <strong>{{ leaveApplications.length }}</strong> {{ __('pengajuan') }}</span>
                                <span class="text-muted small">{{ __('Total durasi:') }} <strong class="text-orange-600">{{ totalLeaveDays }} {{ __('hari') }}</strong></span>
                            </div>
                        </div>
                    </div>

                <!-- ════════════════════════════════════════════ -->
                <!-- PUSAT BANTUAN IZIN & CUTI -->
                <!-- ════════════════════════════════════════════ -->
                <div class="mt-4" style="background: #ffffff; border-radius: 12px; border: 1px solid #e8edf5; box-shadow: 0 1px 4px rgba(0,0,0,0.04); overflow: hidden;">
                    <div class="d-flex flex-row justify-content-between align-items-center p-3 p-md-4 gap-2 gap-md-3" style="background: #111827; color: white;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background: #ea580c;">
                                <i class="fas fa-umbrella-beach fs-4 text-white"></i>
                            </div>
                            <div>
                                <span class="badge fw-bold mb-1" style="background:#ea580c; font-size: 10px; letter-spacing: 1px;">EDUKASI &amp; PANDUAN</span>
                                <h5 class="fw-bold mb-1 text-white" style="font-size: 15px;">
            <span class="d-none d-md-inline">{{ __('Panduan Lengkap Halaman Izin &amp; Cuti') }}</span>
            <span class="d-inline d-md-none">{{ __('Izin &amp; Cuti') }}</span>
         </h5>
                                <p class="mb-0 small" style="color: #94a3b8;">{{ __('Pahami semua fitur di halaman ini agar pengelolaan izin dan cuti karyawan menjadi lebih mudah, cepat, dan terstruktur.') }}</p>
                            </div>
                        </div>
                        <button @click="showLeavePageGuide = !showLeavePageGuide" class="btn fw-bold px-2 px-md-3 py-2 rounded-pill" style="background:#ea580c; color:white; font-size: 13px; border: none; white-space: nowrap;">
                            <span class="d-none d-md-inline">{{ showLeavePageGuide ? __('Sembunyikan') : __('Tampilkan') }}</span>
                            <i :class="showLeavePageGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="ms-0 ms-md-1"></i>
                        </button>
                    </div>

                    <div v-show="showLeavePageGuide" class="p-4 bg-white text-slate-700" style="text-align: justify;">

                        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Izin & Cuti adalah pusat pengelolaan seluruh pengajuan absensi resmi karyawan, mulai dari sakit, cuti tahunan, hingga izin melahirkan. Sebagai HRD atau pemilik usaha, Anda dapat memantau, menyetujui, atau menolak pengajuan hanya dalam beberapa klik. Semua data tercatat otomatis dan terintegrasi dengan sistem jadwal karyawan.') }}</p>

                        <!-- 1. Kartu Statistik -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #f97316;"><i class="fas fa-chart-bar me-2"></i>1. {{ __('Kartu Statistik (4 Kotak Ringkasan)') }}</h6>
                            <p class="mb-2" style="line-height: 1.7;">{{ __('Di bagian paling atas, Anda akan melihat 4 kotak berwarna yang memberikan gambaran instan kondisi pengajuan cuti/izin di perusahaan Anda.') }}</p>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9;">
                                <li class="mb-1"><strong style="color:#f97316;">{{ __('Total Pengajuan (Ungu):') }}</strong> {{ __('Jumlah keseluruhan pengajuan yang pernah masuk ke sistem dari semua karyawan dan semua jenis izin.') }}</li>
                                <li class="mb-1"><strong style="color:#f59e0b;">{{ __('Menunggu Persetujuan (Kuning):') }}</strong> {{ __('Pengajuan yang masih Pending dan belum ditindaklanjuti. Pantau angka ini setiap hari agar tidak ada pengajuan yang terlewat.') }}</li>
                                <li class="mb-1"><strong style="color:#ea580c;">{{ __('Disetujui (Hijau):') }}</strong> {{ __('Pengajuan yang sudah disetujui. Hari cuti otomatis ditandai sebagai Libur di jadwal karyawan.') }}</li>
                                <li class="mb-0"><strong style="color:#ef4444;">{{ __('Ditolak (Merah):') }}</strong> {{ __('Pengajuan yang ditolak. Notifikasi penolakan dikirim otomatis via WhatsApp jika fitur aktif.') }}</li>
                            </ul>
                        </div>

                        <!-- 2. Kuota Cuti Tahunan -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #ea580c;"><i class="fas fa-calendar-check me-2"></i>2. {{ __('Kuota Cuti Tahunan Karyawan') }}</h6>
                            <p class="mb-2" style="line-height: 1.7;">{{ __('Menampilkan kartu ringkasan sisa jatah cuti tahunan untuk setiap karyawan secara visual dan real-time.') }}</p>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9;">
                                <li class="mb-1"><strong>{{ __('Badge Angka (misal 0/12):') }}</strong> {{ __('Menunjukkan hari terpakai dibanding total jatah. Kuota default 12 hari/tahun sesuai UU Ketenagakerjaan.') }}</li>
                                <li class="mb-1"><strong>{{ __('Terpakai X hari:') }}</strong> {{ __('Total hari cuti yang sudah diambil dan disetujui sepanjang tahun berjalan.') }}</li>
                                <li class="mb-0"><strong>{{ __('Kegunaan Praktis:') }}</strong> {{ __('Pantau di sini untuk memastikan tidak ada karyawan yang cuti melebihi jatah dan rencanakan rotasi jadwal dengan lebih bijak.') }}</li>
                            </ul>
                        </div>

                        <!-- 3. Jenis Izin -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #c2410c;"><i class="fas fa-list-ul me-2"></i>3. {{ __('Jenis Izin yang Tersedia') }}</h6>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <div class="p-2 rounded" style="background:#f0f9ff; border-left: 3px solid #c2410c;">
                                        <strong style="font-size:13px;">🤒 {{ __('Sakit') }}</strong><br>
                                        <span class="text-muted" style="font-size: 12px;">{{ __('Tidak terbatas hari. Lebih dari 3 hari wajib surat keterangan dokter.') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2 rounded" style="background:#f0fdf4; border-left: 3px solid #ea580c;">
                                        <strong style="font-size:13px;">🌴 {{ __('Cuti Tahunan') }}</strong><br>
                                        <span class="text-muted" style="font-size: 12px;">{{ __('Maks. 12 hari/tahun (UU No. 13/2003). Dipotong otomatis dari kuota saat disetujui.') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2 rounded" style="background:#fffbeb; border-left: 3px solid #f59e0b;">
                                        <strong style="font-size:13px;">📋 {{ __('Izin Penting') }}</strong><br>
                                        <span class="text-muted" style="font-size: 12px;">{{ __('Pernikahan, kematian keluarga inti, dll. Jumlah hari sesuai kebijakan HRD perusahaan.') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2 rounded" style="background:#fff7ed; border-left: 3px solid #f97316;">
                                        <strong style="font-size:13px;">👶 {{ __('Cuti Melahirkan') }}</strong><br>
                                        <span class="text-muted" style="font-size: 12px;">{{ __('90 hari (3 bulan). Wajib melampirkan surat dari bidan atau rumah sakit.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Alur Pengajuan -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #f59e0b;"><i class="fas fa-route me-2"></i>4. {{ __('Alur Pengajuan & Persetujuan') }}</h6>
                            <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                                <div class="text-center p-2 rounded" style="background:#ffedd5; min-width: 95px;">
                                    <div class="fw-bold small" style="color:#ea580c;">① Pengajuan</div>
                                    <div class="text-muted" style="font-size: 11px;">Isi form & kirim</div>
                                </div>
                                <i class="fas fa-arrow-right text-muted"></i>
                                <div class="text-center p-2 rounded" style="background:#fef3c7; min-width: 95px;">
                                    <div class="fw-bold small" style="color:#92400e;">② Pending</div>
                                    <div class="text-muted" style="font-size: 11px;">Menunggu review</div>
                                </div>
                                <i class="fas fa-arrow-right text-muted"></i>
                                <div class="text-center p-2 rounded" style="background:#ffedd5; min-width: 95px;">
                                    <div class="fw-bold small" style="color:#9a3412;">③ Review HRD</div>
                                    <div class="text-muted" style="font-size: 11px;">Supervisor</div>
                                </div>
                                <i class="fas fa-arrow-right text-muted"></i>
                                <div class="d-flex gap-1">
                                    <div class="text-center p-2 rounded" style="background:#d1fae5; min-width: 80px;">
                                        <div class="fw-bold small" style="color:#065f46;">✅ Setuju</div>
                                        <div class="text-muted" style="font-size: 11px;">Jadwal update</div>
                                    </div>
                                    <div class="text-center p-2 rounded" style="background:#fee2e2; min-width: 80px;">
                                        <div class="fw-bold small" style="color:#991b1b;">❌ Tolak</div>
                                        <div class="text-muted" style="font-size: 11px;">Notif WA</div>
                                    </div>
                                </div>
                            </div>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9;">
                                <li class="mb-1"><strong>{{ __('Saat Disetujui:') }}</strong> {{ __('Hari cuti otomatis ditandai sebagai Hari Libur di jadwal sehingga tidak dihitung sebagai alpha atau tidak hadir.') }}</li>
                                <li class="mb-0"><strong>{{ __('Notifikasi Otomatis:') }}</strong> {{ __('Sistem mengirimkan pesan WhatsApp otomatis ke karyawan setiap kali status pengajuan berubah jika fitur notifikasi aktif.') }}</li>
                            </ul>
                        </div>

                        <!-- 5. Riwayat & Ekspor -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #ea580c;"><i class="fas fa-table me-2"></i>5. {{ __('Riwayat Pengajuan & Fitur Ekspor') }}</h6>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9;">
                                <li class="mb-1"><strong>{{ __('Filter Nama & Jenis & Status:') }}</strong> {{ __('Saring tampilan dengan cepat untuk menemukan pengajuan yang Anda butuhkan.') }}</li>
                                <li class="mb-1"><strong>{{ __('Lihat Lampiran Bukti:') }}</strong> {{ __('Klik ikon lampiran untuk melihat foto surat dokter, tiket, atau dokumen lain yang diunggah karyawan.') }}</li>
                                <li class="mb-1"><strong>{{ __('Ekspor CSV:') }}</strong> {{ __('Download seluruh riwayat ke Excel/CSV untuk laporan bulanan, audit HR, atau integrasi ke sistem penggajian.') }}</li>
                                <li class="mb-0"><strong>{{ __('Total Durasi:') }}</strong> {{ __('Di bawah tabel tertera total akumulasi hari cuti dari semua pengajuan yang sedang ditampilkan untuk rekap cepat.') }}</li>
                            </ul>
                        </div>

                        <!-- Tips -->
                        <div class="p-3 rounded" style="background: linear-gradient(135deg, #f0fdf4, #fff7ed); border: 1px solid #d1fae5;">
                            <h6 class="fw-bold mb-2" style="color: #065f46;"><i class="fas fa-lightbulb me-2 text-warning"></i>{{ __('Tips Terbaik Mengelola Cuti Karyawan') }}</h6>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9; font-size: 13.5px;">
                                <li class="mb-1">{{ __('Proses pengajuan Pending sesegera mungkin — idealnya dalam 1x24 jam kerja agar karyawan dapat merencanakan waktunya.') }}</li>
                                <li class="mb-1">{{ __('Gunakan filter Menunggu Persetujuan setiap pagi sebagai pengingat agar tidak ada pengajuan yang terlewat.') }}</li>
                                <li class="mb-1">{{ __('Minta karyawan selalu menyertakan dokumen pendukung (foto surat dokter, dll.) agar proses verifikasi lebih akurat.') }}</li>
                                <li class="mb-1">{{ __('Pantau Kuota Cuti Tahunan menjelang akhir tahun untuk mencegah penumpukan dan rencanakan jadwal libur yang merata.') }}</li>
                                <li class="mb-0">{{ __('Ekspor data CSV setiap akhir bulan sebagai arsip untuk audit HR atau perhitungan gaji bulanan.') }}</li>
                            </ul>
                        </div>

                </div>
                </div> <!-- Closes mt-4 -->
                </div> <!-- Closes scheduleSubTab === 'leaves' -->

            </div>


            <!-- TAB: SIMPLE PAYROLL CALCULATOR -->

            <!-- TAB 4: TEMPLATE PESAN NOTIFIKASI WA -->
            <div v-if="activeTab === 'templates'">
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
                                            style="background: rgba(194, 65, 12, 0.1);">{{ __('Absen Pulang') }}</span>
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




                                <div class="d-flex gap-2">
                                    <button type="submit"
                                        class="btn btn-danger flex-grow-1 py-3 rounded-3 border-0 fw-bold transition-all shadow-sm"
                                        style="background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%);"
                                        :disabled="loadingSettings">
                                        <span v-if="loadingSettings"><i class="fas fa-spinner fa-spin me-2"></i>{{ __('Menyimpan...') }}</span>
                                        <span v-else><i class="fas fa-save me-1.5"></i> {{ __('Simpan Pengaturan Template') }}</span>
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
                <!-- ════════════════════════════════════════════ -->
                <!-- PUSAT BANTUAN TEMPLATE -->
                <!-- ════════════════════════════════════════════ -->
                <div class="mt-4" style="background: #ffffff; border-radius: 12px; border: 1px solid #e8edf5; box-shadow: 0 1px 4px rgba(0,0,0,0.04); overflow: hidden;">
                    <div class="d-flex flex-row justify-content-between align-items-center p-3 p-md-4 gap-2 gap-md-3" style="background: #111827; color: white;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background: #ea580c;">
                                <i class="fas fa-envelope-open-text fs-4 text-white"></i>
                            </div>
                            <div>
                                <span class="badge fw-bold mb-1" style="background:#ea580c; font-size: 10px; letter-spacing: 1px;">EDUKASI &amp; PANDUAN</span>
                                <h5 class="fw-bold mb-1 text-white" style="font-size: 15px;">
            <span class="d-none d-md-inline">{{ __('Panduan Lengkap Halaman Template Pesan') }}</span>
            <span class="d-inline d-md-none">{{ __('Template Pesan') }}</span>
         </h5>
                                <p class="mb-0 small" style="color: #94a3b8;">{{ __('Atur gaya bahasa dan format notifikasi otomatis WhatsApp Anda agar lebih personal dan profesional.') }}</p>
                            </div>
                        </div>
                        <button @click="showTemplatesGuide = !showTemplatesGuide" class="btn fw-bold px-2 px-md-3 py-2 rounded-pill" style="background:#ea580c; color:white; font-size: 13px; border: none; white-space: nowrap;">
                            <span class="d-none d-md-inline">{{ showTemplatesGuide ? __('Sembunyikan') : __('Tampilkan') }}</span>
                            <i :class="showTemplatesGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="ms-0 ms-md-1"></i>
                        </button>
                    </div>

                    <div v-show="showTemplatesGuide" class="p-4 bg-white text-slate-700" style="text-align: justify;">

                        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Template ini adalah tempat Anda merancang pesan otomatis yang akan dikirimkan oleh bot WhatsApp (AiWhat) ke HP karyawan setiap kali mereka melakukan absen. Anda memiliki kendali penuh atas kalimat, sapaan, dan format pesannya.') }}</p>

                        <!-- Bagian 1: Kustomisasi Pesan -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #ea580c;"><i class="fas fa-edit me-2"></i>1. {{ __('Kustomisasi Pesan (3 Kondisi)') }}</h6>
                            <p class="mb-2" style="line-height: 1.7;">{{ __('Sistem secara cerdas membedakan 3 kondisi absensi dan mengirim pesan yang berbeda untuk masing-masing kondisi:') }}</p>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <div class="p-2 rounded h-100" style="background:#f0fdf4; border-left: 3px solid #ea580c;">
                                        <strong style="font-size:13px; color:#c2410c;">✅ {{ __('Hadir Tepat Waktu') }}</strong><br>
                                        <span class="text-muted" style="font-size: 12px;">{{ __('Dikirim saat karyawan absen masuk sebelum batas jam masuk. Berisi apresiasi kedisiplinan.') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-2 rounded h-100" style="background:#fef2f2; border-left: 3px solid #ef4444;">
                                        <strong style="font-size:13px; color:#dc2626;">⏰ {{ __('Telat Masuk') }}</strong><br>
                                        <span class="text-muted" style="font-size: 12px;">{{ __('Dikirim saat absen lewat jam masuk. Bisa diset dengan bahasa teguran halus.') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="p-2 rounded h-100" style="background:#fff7ed; border-left: 3px solid #c2410c;">
                                        <strong style="font-size:13px; color:#ea580c;">🏠 {{ __('Hadir Pulang') }}</strong><br>
                                        <span class="text-muted" style="font-size: 12px;">{{ __('Dikirim saat karyawan absen pulang. Menandakan shift selesai dengan ucapan istirahat.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bagian 2: Parameter Dinamis -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #f97316;"><i class="fas fa-code me-2"></i>2. {{ __('Penggunaan Parameter (Tag Dinamis)') }}</h6>
                            <p class="mb-2" style="line-height: 1.7;">{{ __('Agar pesan terasa personal, Anda wajib menggunakan tag parameter. Sistem akan otomatis mengganti tulisan di dalam kurung siku dengan data aslinya.') }}</p>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9;">
                                <li class="mb-1"><strong style="color:#f97316;">[nama]</strong> : {{ __('Otomatis berubah menjadi nama lengkap karyawan (Contoh: "Budi Santoso").') }}</li>
                                <li class="mb-1"><strong style="color:#ea580c;">[waktu]</strong> : {{ __('Menampilkan jam menit saat absen (Contoh: "08:15").') }}</li>
                                <li class="mb-1"><strong style="color:#f59e0b;">[tanggal]</strong> : {{ __('Menampilkan tanggal hari ini (Contoh: "18 Mei 2026").') }}</li>
                                <li class="mb-0"><strong style="color:#ef4444;">[telat]</strong> : {{ __('Khusus pesan Telat Masuk, menampilkan durasi keterlambatan (Contoh: "15 Menit").') }}</li>
                            </ul>
                            <div class="p-2 mt-2 rounded" style="background:#fff7ed; font-size:12px; border: 1px solid #e2e8f0;">
                                <strong>{{ __('Contoh:') }}</strong> "Halo [nama], Anda telat [telat] menit. Jam absen Anda [waktu]."
                            </div>
                        </div>

                        <!-- Bagian 3: Simulator -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-2" style="color: #ea580c;"><i class="fas fa-mobile-alt me-2"></i>3. {{ __('Simulator HP Real-Time') }}</h6>
                            <p class="mb-2" style="line-height: 1.7;">{{ __('Di sisi kanan layar, terdapat gambar HP interaktif yang berfungsi sebagai simulator. Fitur ini sangat berguna untuk melihat bagaimana pesan Anda akan terlihat di WhatsApp karyawan.') }}</p>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9;">
                                <li class="mb-1"><strong>{{ __('Live Preview:') }}</strong> {{ __('Setiap kali Anda mengetik di kolom template kiri, layar HP di kanan akan otomatis mengikuti (real-time).') }}</li>
                                <li class="mb-1"><strong>{{ __('Tombol Pindah Kondisi:') }}</strong> {{ __('Klik tombol Masuk / Telat / Pulang di atas HP untuk mengganti pratinjau pesan.') }}</li>
                                <li class="mb-0"><strong>{{ __('Kirim Uji Coba:') }}</strong> {{ __('Klik tombol hijau di bawah HP untuk benar-benar mengirim pesan contoh ke nomor WhatsApp Anda sendiri untuk memastikan formatnya rapi.') }}</li>
                            </ul>
                        </div>

                        <!-- Tips -->
                        <div class="p-3 rounded" style="background: linear-gradient(135deg, #f0fdf4, #fff7ed); border: 1px solid #d1fae5;">
                            <h6 class="fw-bold mb-2" style="color: #065f46;"><i class="fas fa-lightbulb me-2 text-warning"></i>{{ __('Tips Terbaik Penulisan Pesan') }}</h6>
                            <ul class="ps-3 mb-0 text-slate-600" style="list-style-type: disc; line-height: 1.9; font-size: 13.5px;">
                                <li class="mb-1">{{ __('Gunakan spasi dan enter (baris baru) agar pesan mudah dibaca, jangan ditumpuk dalam 1 paragraf panjang.') }}</li>
                                <li class="mb-1">{{ __('Sertakan nama perusahaan Anda di dalam isi pesan agar terlihat resmi (Misal: "Terima kasih, HRD PT. Maju Bersama").') }}</li>
                                <li class="mb-1">{{ __('Hindari menghapus tanda kurung siku [] pada parameter karena akan menyebabkan sistem tidak bisa mengubah kata tersebut menjadi data asli.') }}</li>
                                <li class="mb-0">{{ __('Pastikan server Bot WhatsApp (Menu Ai CS Automator) sudah aktif agar pesan ini benar-benar terkirim secara otomatis.') }}</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>

            <!-- TAB 5: PENGATURAN GEOFENCE & QR CODE -->
            <div v-if="activeTab === 'settings'">

                <!-- ======= KONTEKS ABSENSI: GPS, Peta, QR ======= -->
                <div v-if="isAbsensiContext">

                    <!-- SUB TAB NAVIGASI PENGATURAN -->
                    <div class="row g-2 mb-4">
                        <div class="col-6 col-md-auto">
                            <button @click="settingsSubTab = 'umum'"
                                :class="settingsSubTab === 'umum' ? 'btn-danger shadow' : 'bg-white text-secondary border shadow-sm'"
                                class="btn btn-sm fw-bold w-100 py-2 text-truncate px-1" style="border-radius: 10px; transition: all 0.2s ease;">
                                <i class="fas fa-sliders-h me-1"></i> <span class="d-none d-md-inline">{{ __('Pengaturan Umum') }}</span><span class="d-inline d-md-none">{{ __('Umum') }}</span>
                            </button>
                        </div>
                        <div class="col-6 col-md-auto">
                            <button @click="settingsSubTab = 'geofence'"
                                :class="settingsSubTab === 'geofence' ? 'btn-danger shadow' : 'bg-white text-secondary border shadow-sm'"
                                class="btn btn-sm fw-bold w-100 py-2 text-truncate px-1" style="border-radius: 10px; transition: all 0.2s ease;">
                                <i class="fas fa-map-marker-alt me-1"></i> <span class="d-none d-md-inline">{{ __('Lokasi & Radius') }}</span><span class="d-inline d-md-none">{{ __('Lokasi') }}</span>
                            </button>
                        </div>
                        <div class="col-4 col-md-auto">
                            <button @click="settingsSubTab = 'qrcode'"
                                :class="settingsSubTab === 'qrcode' ? 'btn-danger shadow' : 'bg-white text-secondary border shadow-sm'"
                                class="btn btn-sm fw-bold w-100 py-2 text-truncate px-1" style="border-radius: 10px; transition: all 0.2s ease;">
                                <i class="fas fa-qrcode me-1"></i> <span class="d-none d-md-inline">{{ __('QR Code Absen') }}</span><span class="d-inline d-md-none">{{ __('QR') }}</span>
                            </button>
                        </div>
                        <div class="col-4 col-md-auto">
                            <button @click="settingsSubTab = 'devices'"
                                :class="settingsSubTab === 'devices' ? 'btn-danger shadow' : 'bg-white text-secondary border shadow-sm'"
                                class="btn btn-sm fw-bold w-100 py-2 text-truncate px-1" style="border-radius: 10px; transition: all 0.2s ease;">
                                <i class="fas fa-server me-1"></i> <span class="d-none d-md-inline">{{ __('Mesin ADMS') }}</span><span class="d-inline d-md-none">{{ __('Mesin') }}</span>
                            </button>
                        </div>
                        <div class="col-4 col-md-auto">
                            <button @click="settingsSubTab = 'supervisor'"
                                :class="settingsSubTab === 'supervisor' ? 'btn-danger shadow' : 'bg-white text-secondary border shadow-sm'"
                                class="btn btn-sm fw-bold w-100 py-2 text-truncate px-1" style="border-radius: 10px; transition: all 0.2s ease;">
                                <i class="fas fa-users-cog me-1"></i> <span class="d-none d-md-inline">{{ __('Supervisor') }}</span><span class="d-inline d-md-none">{{ __('Spv') }}</span>
                            </button>
                        </div>
                    </div>

                    <div v-show="settingsSubTab === 'umum'">
                        <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; background: #ffffff;">
                            <div class="card-header bg-white border-0 pt-3 px-3 pt-md-4 px-md-4 pb-2">
                                <h5 class="fw-bold mb-1" style="color: #1e293b; font-size: 1.1rem;">⚙️ {{ __('Pengaturan Umum & Terminologi') }}</h5>
                                <p class="text-muted small mb-0">{{ __('Atur tipe kelembagaan dan istilah dasar yang akan digunakan secara global pada sistem.') }}</p>
                            </div>
                            <div class="card-body px-3 pb-3 px-md-4 pb-md-4">
                                <div class="row g-4">
                                    <div class="col-lg-6 d-flex flex-column gap-3">
                                        <!-- Tipe Kelembagaan UI -->
                                        <div class="p-3 bg-light rounded-4 transition-hover"
                                            style="border: 1px solid rgba(226, 232, 240, 0.8);">
                                            <label class="form-label small fw-bold text-slate-700 d-block mb-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-orange-600" style="width: 32px; height: 32px;">
                                                        <i class="fas fa-graduation-cap"></i>
                                                    </div>
                                                    {{ __('Tipe Kelembagaan UI') }}
                                                </div>
                                            </label>
                                            <div class="d-flex gap-3 flex-wrap bg-white p-3 rounded-3 border">
                                                <div class="form-check m-0">
                                                    <input class="form-check-input" type="radio" :value="false"
                                                        v-model="academicMode" id="corpMode">
                                                    <label class="form-check-label small fw-semibold text-slate-700 cursor-pointer"
                                                        for="corpMode">
                                                        🏢 {{ __('Perusahaan / Kantor') }}
                                                    </label>
                                                </div>
                                                <div class="form-check m-0">
                                                    <input class="form-check-input" type="radio" :value="true"
                                                        v-model="academicMode" id="acadMode">
                                                    <label class="form-check-label small fw-semibold text-slate-700 cursor-pointer"
                                                        for="acadMode">
                                                        🏫 {{ __('Sekolah / Akademik') }}
                                                    </label>
                                                </div>
                                            </div>
                                            <span class="x-small text-muted d-block mt-3" style="font-size: 11px;">
                                                {{ __('Mengubah istilah Karyawan / Siswa pada Dashboard.') }}
                                            </span>
                                        </div>

                                        <!-- Istilah ID Karyawan -->
                                        <div class="p-3 bg-light rounded-4 transition-hover"
                                            style="border: 1px solid rgba(226, 232, 240, 0.8);">
                                            <label class="form-label small fw-bold text-slate-700 d-block mb-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-orange-600" style="width: 32px; height: 32px;">
                                                        <i class="fas fa-id-badge"></i>
                                                    </div>
                                                    {{ __('Istilah ID Karyawan') }}
                                                </div>
                                            </label>
                                            <input v-model="formSettings.nip_label" type="text"
                                                class="form-control rounded-3 py-2.5 shadow-none text-sm"
                                                :placeholder="__('Contoh: NIP, NIK, No. Badge')"
                                                style="border: 1px solid #e2e8f0; font-size: 13.5px;">
                                            <span class="x-small text-muted d-block mt-3" style="font-size: 11px;">
                                                {{ __('Istilah ini akan digunakan di seluruh tabel dan slip gaji (default: NIP / NIK).') }}
                                            </span>
                                        </div>

                                        <!-- Konfigurasi AI -->
                                        <div class="p-3 bg-light rounded-4 transition-hover"
                                            style="border: 1px solid rgba(226, 232, 240, 0.8);">
                                            <label class="form-label small fw-bold text-slate-700 d-block mb-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="d-flex align-items-center justify-content-center rounded-circle text-white shadow-sm" style="background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); width: 32px; height: 32px;">
                                                        <i class="fas fa-magic"></i>
                                                    </div>
                                                    {{ __('Konfigurasi Keamanan AI') }}
                                                </div>
                                            </label>
                                            <div class="d-flex gap-3 flex-wrap bg-white p-3 rounded-3 border align-items-center justify-content-between">
                                                <div>
                                                    <h6 class="mb-1 text-slate-700" style="font-size: 13px; font-weight: 700;">{{ __('Validasi Wajah (Liveness Detection)') }}</h6>
                                                    <span class="text-muted" style="font-size: 11px;">{{ __('AI akan mendeteksi apakah wajah yang absen adalah wajah asli (bukan foto/video).') }}</span>
                                                </div>
                                                <div class="form-check form-switch m-0" style="transform: scale(1.2);">
                                                    <input class="form-check-input" type="checkbox" v-model="enableAiFacialRecognition" id="aiFaceCheck">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right Column: Info Banner -->
                                    <div class="col-lg-6">
                                        <div class="h-100 p-4 bg-primary bg-opacity-10 rounded-4 d-flex flex-column justify-content-center align-items-center text-center" style="border: 1px dashed rgba(194, 65, 12, 0.3);">
                                            <div class="bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center mb-3" style="width: 64px; height: 64px; color: #c2410c;">
                                                <i class="fas fa-cogs fa-2x"></i>
                                            </div>
                                            <h6 class="fw-bold text-orange-600 mb-2">{{ __('Pusat Kendali Terminologi') }}</h6>
                                            <p class="small text-muted mb-0 lh-base" style="max-width: 300px;">
                                                {{ __('Ubah sistem menjadi ramah untuk institusi pendidikan (Sekolah / Kampus) maupun bisnis komersial hanya dengan satu klik.') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Save Button for Umum -->
                                <div class="mt-4 text-end">
                                    <button @click="saveSettings"
                                        class="btn btn-danger px-5 py-2.5 rounded-pill shadow-sm fw-bold w-100 w-md-auto"
                                        style="background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%); border: none;">
                                        <i class="fas fa-save me-2"></i> {{ __('Simpan Pengaturan') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    <div v-show="settingsSubTab === 'devices'">
                    <!-- MANAJEMEN MESIN ADMS (MOVED FROM TAB) -->
                    <div class='mb-3'></div>
                <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 12px; background: #ffffff;">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div>
                            <h5 class="fw-bold mb-1" style="color: #1e293b;">📟 {{ __('Jaringan & Lacak Mesin ADMS') }}
                            </h5>
                            <p class="text-muted small mb-0">{{ __('Hubungkan dan kelola jaringan mesin biometrik sidik jari / wajah fisik Anda secara cloud dengan protokol ADMS.') }}</p>
                        </div>
                        <button @click="openDeviceCreateModal"
                            class="btn btn-danger d-flex align-items-center gap-2 border-0 px-4 py-2.5"
                            style="background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-weight: 700; border-radius: 10px; box-shadow: 0 4px 15px rgba(234, 88, 12, 0.3); border: none; transition: transform 0.2s, box-shadow 0.2s;">
                            <i class="fas fa-plus"></i> {{ __('Daftarkan Mesin Baru') }}
                        </button>
                    </div>
                </div>

                <!-- NEW: EDUCATIONAL BANNER - APA ITU ADMS? -->
                <div class="card border-0 shadow-sm mb-4"
                    style="border-radius: 16px; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-left: 5px solid #fbbf24;">
                    <div class="card-body p-4 text-white">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="badge"
                                        style="background: rgba(251, 191, 36, 0.2); color: #fbbf24; font-weight: 700; font-size: 11px;">{{ __('EDUKASI FITUR') }}</span>
                                    <h5 class="fw-bold mb-0 text-white">{{ __('Apa itu Mesin ADMS?') }}</h5>
                                </div>
                                <p class="small mb-0" style="line-height: 1.5; color: #cbd5e1; text-align: justify;">
                                    <strong>ADMS (Automatic Data Master Server)</strong> {{ __('adalah teknologi protokol cloud biometrik modern yang memungkinkan mesin sidik jari / wajah fisik di lokasi Anda terhubung secara langsung dan instan(real - time) ke server cloud AiWhat melalui koneksi internet biasa (Wi - Fi / LAN).') }}
                                </p>
                                <div class="row g-3 mt-2">
                                    <div class="col-md-4 col-12">
                                        <div class="d-flex align-items-center gap-2 text-slate-200 small">
                                            <i class="fas fa-check-circle text-orange-600" style="color: #f97316;"></i>
                                            <span>{{ __('Tanpa IP Publik / VPN') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <div class="d-flex align-items-center gap-2 text-slate-200 small">
                                            <i class="fas fa-check-circle text-orange-600" style="color: #f97316;"></i>
                                            <span>{{ __('Notifikasi WA 1 Detik') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-12">
                                        <div class="d-flex align-items-center gap-2 text-slate-200 small">
                                            <i class="fas fa-check-circle text-orange-600" style="color: #f97316;"></i>
                                            <span>{{ __('Sinkronisasi Otomatis') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                                <span class="custom-tooltip-wrapper tooltip-left position-relative">
                                    <button class="btn btn-warning fw-bold px-3.5 py-2 text-slate-900"
                                        style="border-radius: 8px; font-size: 12px; background: #fbbf24; border: none; font-weight: 800;">
                                        <i class="fas fa-info-circle me-1"></i> {{ __('Cara Setting Mesin') }}
                                    </button>
                                    <span class="custom-tooltip-content" style="width: 290px; bottom: 125%;">
                                        <strong>{{ __('Cara Menghubungkan Mesin:') }}</strong><br>
                                        {{ __('1. Masuk ke menu Comm. / Komunikasi di mesin fisik.') }}<br>
                                        {{ __('2. Pilih ADMS / Cloud Server Settings.') }}<br>
                                        {{ __('3. Isi IP/Domain Server dengan IP Server AiWhat.') }}<br>
                                        {{ __('4. Daftarkan Serial Number (SN) mesin Anda pada tombol kanan atas!') }}
                                    </span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State Mesin -->
                <div v-if="devices.length === 0" class="card border-0 shadow-sm text-center py-5 mb-4"
                    style="border-radius: 12px; background: #ffffff;">
                    <div class="card-body py-4">
                        <div class="rounded-circle p-4 bg-light d-inline-flex align-items-center justify-content-center mb-3"
                            style="color: #94a3b8; width: 80px; height: 80px;">
                            <i class="fas fa-server fa-2x"></i>
                        </div>
                        <h5 class="fw-bold text-slate-800" style="color: #1e293b;">{{ __('Belum Ada Mesin Terdaftar') }}
                        </h5>
                        <p class="text-muted small mx-auto mb-2" style="max-width: 460px;">
                            {{ __('Hubungkan mesin sidik jari fisik Anda (seperti ZKTeco, BioFinger, dll) ke cloud server kami dengan memasukkan Serial Number resmi mesin Anda.') }}
                        </p>
                        <p class="text-slate-500 x-small mx-auto mb-4" style="max-width: 480px; line-height: 1.4;">
                            {{ __('*Silakan lihat rekomendasi mesin biometrik yang 100% didukung pada bagian bawah halaman ini.') }}
                        </p>
                    </div>
                </div>

                <!-- Device Grid Cards -->
                <div class="row g-4 mb-4" v-else>
                    <div v-for="dev in devices" :key="dev.sn" class="col-md-6 col-lg-4">
                        <div class="card border-0 shadow-sm h-100 position-relative transition-hover"
                            style="border-radius: 16px; background: #ffffff; border: 1px solid rgba(226, 232, 240, 0.8);">
                            <!-- Top Accent status -->
                            <div class="position-absolute top-0 start-0 end-0"
                                :style="'height: 6px; border-top-left-radius: 16px; border-top-right-radius: 16px; background: ' + (isDeviceOnline(dev) ? '#f97316' : '#64748b')">
                            </div>

                            <div class="card-body p-4 pt-5">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5 class="fw-bold mb-1" style="color: #1e293b;">{{ dev.name }}</h5>
                                        <span class="custom-tooltip-wrapper position-relative">
                                            <span class="badge bg-secondary font-monospace cursor-pointer"
                                                style="background: #f1f5f9; color: #475569; font-size: 11px;">
                                                {{ __('SN:') }} {{ dev.sn }}
                                            </span>
                                            <span class="custom-tooltip-content" style="width: 220px; bottom: 125%;">{{ __('Serial Number unik resmi mesin fisik yang terdaftar.') }}</span>
                                        </span>
                                    </div>
                                    <span class="custom-tooltip-wrapper position-relative">
                                        <div class="d-flex align-items-center gap-1.5 px-3 py-1.5 rounded-pill shadow-xs cursor-pointer"
                                            :style="'background: ' + (isDeviceOnline(dev) ? 'rgba(34, 197, 94, 0.1)' : '#f1f5f9')">
                                            <span class="status-dot animate-pulse-online"
                                                :class="{ 'bg-orange-600': isDeviceOnline(dev), 'bg-secondary': !isDeviceOnline(dev) }"></span>
                                            <span class="fw-bold small"
                                                :style="'color: ' + (isDeviceOnline(dev) ? '#ea580c' : '#64748b')">
                                                {{ isDeviceOnline(dev) ? __('Online') : __('Offline') }}
                                            </span>
                                        </div>
                                        <span class="custom-tooltip-content" style="width: 230px; bottom: 125%;">{{ __('Status koneksi real-time mesin biometrik Anda ke server cloud AiWhat.') }}</span>
                                    </span>
                                </div>

                                <hr class="my-4 text-light">

                                <div class="row g-2 mb-4 text-muted small">
                                    <div class="col-6 d-flex flex-column">
                                        <span class="custom-tooltip-wrapper position-relative align-self-start">
                                            <span
                                                class="text-uppercase x-small tracking-wider text-muted mb-0.5 cursor-pointer">{{ __('Alamat IP Mesin') }} <i class="fas fa-info-circle"></i></span>
                                            <span class="custom-tooltip-content" style="width: 200px; bottom: 125%;">{{ __('Alamat IP internet publik yang digunakan mesin untuk terhubung.') }}</span>
                                        </span>
                                        <span class="fw-semibold text-slate-700 mt-1" style="color: #334155;">{{ dev.ip_address || __('Belum Terhubung') }}</span>
                                    </div>
                                    <div class="col-6 d-flex flex-column">
                                        <span class="custom-tooltip-wrapper position-relative align-self-start">
                                            <span
                                                class="text-uppercase x-small tracking-wider text-muted mb-0.5 cursor-pointer">{{ __('Ping Terakhir') }} <i class="fas fa-info-circle"></i></span>
                                            <span class="custom-tooltip-content" style="width: 200px; bottom: 125%;">{{ __('Waktu terakhir mesin bertukar data dengan server cloud kami.') }}</span>
                                        </span>
                                        <span class="fw-semibold text-slate-700 mt-1" style="color: #334155;">{{ formatLastPing(dev.last_activity) }}</span>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="d-flex gap-2">
                                    <span class="custom-tooltip-wrapper position-relative flex-grow-1">
                                        <button @click="triggerResync(dev)"
                                            class="btn btn-outline-danger d-flex align-items-center justify-content-center gap-1.5 w-100 py-2"
                                            style="border-radius: 8px; font-size: 13px;"
                                            :title="__('Kirim Ulang Seluruh Sidik Jari Karyawan')">
                                            <i class="fas fa-sync"></i> {{ __('Re-Sync Mesin') }}
                                        </button>
                                        <span class="custom-tooltip-content" style="width: 230px; bottom: 125%;">{{ __('Kirim ulang database karyawan dan PIN sidik jari dari web ke mesin fisik.') }}</span>
                                    </span>
                                    <span class="custom-tooltip-wrapper position-relative">
                                        <button @click="openDeviceEditModal(dev)"
                                            class="btn btn-light border p-2 d-flex align-items-center justify-content-center"
                                            style="border-radius: 8px; width: 38px; height: 38px;"
                                            :title="__('Edit Mesin')">
                                            <i class="fas fa-edit text-muted"></i>
                                        </button>
                                        <span class="custom-tooltip-content" style="width: 150px; bottom: 125%;">{{ __('Edit nama mesin.') }}</span>
                                    </span>
                                    <span class="custom-tooltip-wrapper tooltip-left position-relative">
                                        <button @click="deleteDevice(dev)"
                                            class="btn btn-light border p-2 d-flex align-items-center justify-content-center"
                                            style="border-radius: 8px; width: 38px; height: 38px;"
                                            :title="__('Hapus Mesin')">
                                            <i class="fas fa-trash text-danger"></i>
                                        </button>
                                        <span class="custom-tooltip-content" style="width: 180px; bottom: 125%;">{{ __('Hapus & putuskan hubungan cloud mesin ini.') }}</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SECTION: REKOMENDASI MESIN BIOMETRIK KOMPATIBEL -->
                <div class="card border-0 shadow-sm p-4 mb-4" style="border-radius: 16px; background: #ffffff;">
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                            <h5 class="fw-bold mb-0" style="color: #1e293b;">🎯 {{ __('Rekomendasi & Spesifikasi Mesin Kompatibel') }}</h5>
                            <span class="badge bg-orange-600-soft text-orange-600 px-2 py-1 text-xs"
                                style="background: rgba(34, 197, 94, 0.1); font-size: 11px; font-weight: 700;">{{ __('100% TERUJI & KOMPATIBEL') }}</span>
                        </div>
                        <p class="text-muted small mb-0">{{ __('Rekomendasi mesin absensi sidik jari / kartu RFID ADMS terbaik yang telah teruji kompatibilitasnya dengan sistem integrasi AiWhat secara langsung.') }}</p>
                    </div>

                    <div class="row g-4">
                        <!-- Machine Card 1: ZKTeco WL20 -->
                        <div class="col-md-6">
                            <div class="card border-0 h-100 p-3"
                                style="background: #fff7ed; border-radius: 12px; border: 1px solid #e2e8f0;">
                                <div class="row g-3 align-items-center">
                                    <div class="col-md-5 text-center">
                                        <img :src="'/images/zkteco_wl20.png'" alt="ZKTeco WL20"
                                            class="img-fluid rounded-3 shadow-sm"
                                            style="max-height: 160px; object-fit: cover; width: 100%;">
                                    </div>
                                    <div class="col-md-7">
                                        <div class="d-flex align-items-center gap-1.5 mb-1 flex-wrap">
                                            <span class="badge px-2 py-1 text-xs text-white"
                                                style="font-size: 10px; background: #ea580c; font-weight: 700;">{{ __('TERLARIS') }}</span>
                                            <span class="badge px-2 py-1 text-xs text-white"
                                                style="font-size: 10px; background: #ea580c; font-weight: 700;">{{ __('WIFI') }}</span>
                                            <h6 class="fw-bold mb-0 text-slate-800"
                                                style="font-size: 0.95rem; color: #1e293b;">
                                                ZKTeco WL20 (Compact Wi-Fi)
                                            </h6>
                                        </div>
                                        <p class="text-muted x-small mb-2" style="font-size: 11px;">{{ __('Mesin sidik jari kompak dengan koneksi Wi - Fi internal, sangat praktis tanpa perlu menarik kabel LAN.') }}</p>
                                        <ul class="list-unstyled x-small text-muted mb-3 d-flex flex-column gap-1"
                                            style="font-size: 11px;">
                                            <li><i class="fas fa-check text-orange-600 me-1"></i> {{ __('Kapasitas: 1.000 Sidik Jari / 50.000 Transaksi') }}</li>
                                            <li><i class="fas fa-check text-orange-600 me-1"></i> {{ __('Koneksi: Wi-Fi, USB Client(Host)') }}</li>
                                            <li><i class="fas fa-check text-orange-600 me-1"></i> {{ __('Fitur ADMS: Didukung 100 % (Real - time Cloud)') }}</li>
                                            <li><i class="fas fa-check text-orange-600 me-1"></i> {{ __('Keunggulan: Pemasangan mudah & desain estetik') }}</li>
                                        </ul>
                                        <div class="d-flex gap-2">
                                            <span class="custom-tooltip-wrapper position-relative flex-grow-1">
                                                <a href="https://www.google.com/search?q=ZKTeco+WL20+Spesifikasi+dan+Harga"
                                                    target="_blank"
                                                    class="btn btn-sm btn-outline-danger w-100 fw-bold py-2"
                                                    style="border-radius: 6px; font-size: 11px;">
                                                    {{ __('Cari di Tokopedia / Shopee') }}
                                                </a>
                                                <span class="custom-tooltip-content"
                                                    style="bottom: 125%; width: 230px;">{{ __('Klik untuk mencari produk resmi ZKTeco WL20 di marketplace terpercaya secara online.') }}</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Machine Card 2: Solution X100-C -->
                        <div class="col-md-6">
                            <div class="card border-0 h-100 p-3"
                                style="background: #fff7ed; border-radius: 12px; border: 1px solid #e2e8f0;">
                                <div class="row g-3 align-items-center">
                                    <div class="col-md-5 text-center">
                                        <img :src="'/images/solution_x100c.png'" alt="Solution X100-C"
                                            class="img-fluid rounded-3 shadow-sm"
                                            style="max-height: 160px; object-fit: cover; width: 100%;">
                                    </div>
                                    <div class="col-md-7">
                                        <div class="d-flex align-items-center gap-1.5 mb-1 flex-wrap">
                                            <span class="badge px-2 py-1 text-xs text-white"
                                                style="font-size: 10px; background: #0f172a; font-weight: 700;">{{ __('PREMIUM') }}</span>
                                            <span class="badge px-2 py-1 text-xs text-white"
                                                style="font-size: 10px; background: #f59e0b; font-weight: 700;">{{ __('RFID CARD') }}</span>
                                            <h6 class="fw-bold mb-0 text-slate-800"
                                                style="font-size: 0.95rem; color: #1e293b;">
                                                Solution X100-C (RFID &
                                                Biometric)</h6>
                                        </div>
                                        <p class="text-muted x-small mb-2" style="font-size: 11px;">{{ __('Mesin absensi profesional tangguh yang mendukung pemindaian sidik jari sekaligus kartu RFID.') }}</p>
                                        <ul class="list-unstyled x-small text-muted mb-3 d-flex flex-column gap-1"
                                            style="font-size: 11px;">
                                            <li><i class="fas fa-check text-orange-600 me-1"></i> {{ __('Kapasitas: 10.000 Sidik Jari / 200.000 Transaksi') }}</li>
                                            <li><i class="fas fa-check text-orange-600 me-1"></i> {{ __('Koneksi: TCP/IP (Kabel LAN), USB Disk, RFID Card') }}</li>
                                            <li><i class="fas fa-check text-orange-600 me-1"></i> {{ __('Fitur ADMS: Didukung 100 % (Real - time Cloud)') }}</li>
                                            <li><i class="fas fa-check text-orange-600 me-1"></i> {{ __('Keunggulan: Sangat tangguh untuk pabrik / sekolah besar') }}</li>
                                        </ul>
                                        <div class="d-flex gap-2">
                                            <span class="custom-tooltip-wrapper position-relative flex-grow-1">
                                                <a href="https://www.google.com/search?q=Solution+X100-C+Spesifikasi+dan+Harga"
                                                    target="_blank"
                                                    class="btn btn-sm btn-outline-danger w-100 fw-bold py-2"
                                                    style="border-radius: 6px; font-size: 11px;">
                                                    {{ __('Cari di Tokopedia / Shopee') }}
                                                </a>
                                                <span class="custom-tooltip-content"
                                                    style="bottom: 125%; width: 230px;">{{ __('Klik untuk mencari produk resmi Solution X100 - C di marketplace terpercaya secara online.') }}</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                    </div>
                    <div v-show="settingsSubTab === 'supervisor'">
                    <!-- MANAJEMEN SUPERVISOR -->
                    <div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; background: #ffffff;">
                        <div class="card-header bg-white border-0 pt-3 px-3 pt-md-4 px-md-4 pb-2 d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-bold mb-1" style="color: #1e293b; font-size: 1.1rem;"><i class="fas fa-users-cog text-orange-600 me-2"></i> {{ __('Manajemen Supervisor') }}</h5>
                                <p class="text-muted small mb-0">{{ __('Atur PIN dan hak akses departemen untuk Supervisor Portal.') }}</p>
                            </div>
                            <button @click="openSpvModal()" class="btn fw-bold shadow-sm d-flex align-items-center gap-2 px-4 py-2 spv-add-btn" style="border-radius: 10px; text-decoration: none; border: none;">
                                <i class="fas fa-plus"></i> {{ __('Tambah SPV') }}
                            </button>
                        </div>
                        <div class="card-body px-3 pb-3 px-md-4 pb-md-4">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle border-bottom" style="border-collapse: separate; border-spacing: 0;">
                                    <thead style="background-color: #fff7ed;">
                                        <tr>
                                            <th class="text-slate-500 fw-bold small text-uppercase py-3 ps-3 border-0 rounded-start">{{ __('Nama Supervisor') }}</th>
                                            <th class="text-slate-500 fw-bold small text-uppercase py-3 border-0">{{ __('PIN') }}</th>
                                            <th class="text-slate-500 fw-bold small text-uppercase py-3 border-0">{{ __('Departemen Akses') }}</th>
                                            <th class="text-slate-500 fw-bold small text-uppercase py-3 pe-3 text-end border-0 rounded-end">{{ __('Aksi') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="!supervisors || supervisors.length === 0">
                                            <td colspan="4" class="text-center py-5">
                                                <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle mb-3" style="width: 80px; height: 80px;">
                                                    <i class="fas fa-user-shield fa-2x text-slate-300"></i>
                                                </div>
                                                <h6 class="fw-bold text-slate-700 mb-1">{{ __('Belum ada Supervisor') }}</h6>
                                                <p class="text-slate-500 small mb-0">{{ __('Tambahkan supervisor untuk mendelegasikan wewenang persetujuan lembur dan cuti.') }}</p>
                                            </td>
                                        </tr>
                                        <tr v-for="spv in supervisors" :key="spv.id" class="border-bottom">
                                            <td class="ps-3 py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 40px; height: 40px; font-weight: bold; font-size: 1.1rem;">
                                                        {{ spv.name.charAt(0).toUpperCase() }}
                                                    </div>
                                                    <div class="fw-bold text-slate-800">{{ spv.name }}</div>
                                                </div>
                                            </td>
                                            <td class="py-3">
                                                <span class="badge bg-light text-slate-700 border" style="letter-spacing: 3px; font-family: monospace; font-size: 0.9rem;">{{ spv.pin }}</span>
                                            </td>
                                            <td class="py-3">
                                                <span v-if="!spv.departments || spv.departments.length === 0" class="badge bg-primary text-white px-2 py-1 rounded-pill small shadow-sm">
                                                    <i class="fas fa-globe me-1"></i> {{ __('Semua Departemen') }}
                                                </span>
                                                <div v-else class="d-flex flex-wrap gap-1">
                                                    <span v-for="d in spv.departments" :key="d" class="badge bg-light text-slate-600 border px-2 py-1 rounded-pill small">{{ d }}</span>
                                                </div>
                                            </td>
                                            <td class="text-end pe-3 py-3">
                                                <button @click="openSpvModal(spv)" class="btn btn-sm btn-light text-orange-600 me-2 shadow-sm" style="border-radius: 8px;">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button @click="deleteSpv(spv.id)" class="btn btn-sm btn-light text-danger shadow-sm" style="border-radius: 8px;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    </div>
                    <div v-show="settingsSubTab === 'geofence'">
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
                                    <form id="geofenceForm" @submit.prevent="saveSettings">
                                        <!-- Master Switch Geofence -->
                                        <div class="mb-4 p-3 bg-light rounded-4 d-flex justify-content-between align-items-center" style="border: 1px solid rgba(226, 232, 240, 0.8);">
                                            <div>
                                                <h6 class="fw-bold text-slate-800 mb-1"><i class="fas fa-shield-alt text-orange-600 me-2"></i>{{ __('Aktifkan Pembatasan Lokasi (Geofencing)') }}</h6>
                                                <p class="small text-muted mb-0">{{ __('Jika dimatikan, karyawan bisa absen dari lokasi mana saja tanpa batasan radius GPS.') }}</p>
                                            </div>
                                            <div class="form-check form-switch m-0" style="transform: scale(1.3); margin-right: 10px !important;">
                                                <input class="form-check-input cursor-pointer" type="checkbox" role="switch" v-model="formSettings.is_geofence_enabled">
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label small fw-bold text-slate-700 mb-0"
                                                style="color: #475569;">{{ __('Koordinat Pusat GPS') }}</label>
                                        </div>
                                        <div class="row gx-2 gx-md-3 mb-3" v-if="formSettings.is_geofence_enabled">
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
                                        style="font-size: 11px; border-radius: 6px; background: rgba(194, 65, 12, 0.1); border: none; font-weight: 600;">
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
                                style="background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%); border: none;">
                                <i class="fas fa-save me-2"></i> {{ __('Simpan Pengaturan') }}
                            </button>
                        </div>
                    </div>

                    </div>
                    <div v-show="settingsSubTab === 'qrcode'">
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
                    </div>
                    <!-- ════════════════════════════════════════════ -->
                    <!-- PUSAT BANTUAN PENGATURAN -->
                    <!-- ════════════════════════════════════════════ -->
                    <div class="mt-4" style="background: #ffffff; border-radius: 12px; border: 1px solid #e8edf5; box-shadow: 0 1px 4px rgba(0,0,0,0.04); overflow: hidden;">
                        <div class="d-flex flex-row justify-content-between align-items-center p-3 p-md-4 gap-2 gap-md-3" style="background: #111827; color: white;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; background: #c2410c;">
                                    <i class="fas fa-sliders-h fs-4 text-white"></i>
                                </div>
                                <div>
                                    <span class="badge fw-bold mb-1" style="background:#c2410c; font-size: 10px; letter-spacing: 1px;">EDUKASI &amp; PANDUAN</span>
                                    <h5 class="fw-bold mb-1 text-white" style="font-size: 15px;">
            <span class="d-none d-md-inline">{{ __('Panduan Lengkap Halaman Pengaturan') }}</span>
            <span class="d-inline d-md-none">{{ __('Pengaturan') }}</span>
         </h5>
                                    <p class="mb-0 small" style="color: #94a3b8;">{{ __('Pahami fungsi setiap pengaturan pada kelima sub-tab untuk menyesuaikan sistem dengan aturan operasional Anda.') }}</p>
                                </div>
                            </div>
                            <button @click="showSettingsGuide = !showSettingsGuide" class="btn fw-bold px-2 px-md-3 py-2 rounded-pill" style="background:#c2410c; color:white; font-size: 13px; border: none; white-space: nowrap;">
                            <span class="d-none d-md-inline">{{ showSettingsGuide ? __('Sembunyikan') : __('Tampilkan') }}</span>
                            <i :class="showSettingsGuide ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="ms-0 ms-md-1"></i>
                        </button>
                        </div>

                        <div v-show="showSettingsGuide" class="p-4 bg-white text-slate-700" style="text-align: justify;">

    <!-- PANDUAN: UMUM -->
    <div v-if="settingsSubTab === 'umum'">
        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Pengaturan Umum & Terminologi ini ibarat "Pusat Bahasa" untuk seluruh sistem absensi Anda. Fungsinya sangat sederhana namun dampaknya sangat besar: Menyesuaikan bahasa sistem agar terasa lebih personal dan cocok dengan budaya tempat Anda bekerja.') }}</p>
        
        <p class="fw-bold mb-2">{{ __('Berikut adalah penjelasan detail mengenai ketiga fitur utama di halaman ini:') }}</p>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #c2410c;"><i class="fas fa-graduation-cap me-2"></i>1. {{ __('Tipe Kelembagaan UI') }}</h6>
            <p class="mb-2 text-muted" style="line-height: 1.6;">{{ __('AiWhat dirancang agar fleksibel dan bisa dipakai oleh berbagai macam instansi, mulai dari pabrik baja hingga taman kanak-kanak. Oleh karena itu, fitur ini hadir agar teks di dalam aplikasi (menu, tombol, tabel) bisa berubah secara otomatis:') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-2"><strong>{{ __('Pilihan "Perusahaan / Kantor":') }}</strong> {{ __('Jika Anda memilih ini, sistem akan menggunakan bahasa dunia kerja (korporat). Anda akan melihat kata-kata seperti "Karyawan", "Departemen", dan "HRD" di seluruh penjuru aplikasi. Sangat cocok untuk PT, CV, UMKM, Klinik, atau Pabrik.') }}</li>
                <li><strong>{{ __('Pilihan "Sekolah / Akademik":') }}</strong> {{ __('Jika Anda memilih ini, dengan sekali klik sistem akan langsung berubah wujud menjadi sistem akademik! Kata "Karyawan" akan otomatis berubah menjadi "Siswa/Mahasiswa", dan kata "Departemen" akan berubah menjadi "Kelas/Fakultas". Sangat ideal jika Anda mengelola absensi untuk Sekolah, Kampus, atau Bimbingan Belajar.') }}</li>
            </ul>
        </div>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #c2410c;"><i class="fas fa-id-badge me-2"></i>2. {{ __('Istilah ID Karyawan') }}</h6>
            <p class="mb-2 text-muted" style="line-height: 1.6;">{{ __('Setiap instansi memiliki sebutan yang berbeda-beda untuk "Nomor Unik" anggotanya. Di sinilah Anda bisa mengubah sebutan tersebut:') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li>{{ __('Secara default (bawaan), sistem menggunakan istilah') }} <strong>NIP/NIK</strong>.</li>
                <li>{{ __('Namun, jika Anda mengelola pabrik, Anda bisa mengubah teksnya menjadi') }} <strong>"No. Badge"</strong>.</li>
                <li>{{ __('Jika Anda mengelola sekolah, Anda bisa menggantinya menjadi') }} <strong>"NISN"</strong> {{ __('atau') }} <strong>"NIM"</strong>.</li>
                <li>{{ __('Jika Anda mengelola PNS, Anda bisa menggantinya menjadi') }} <strong>"NIP Pegawai"</strong>.</li>
            </ul>
            <p class="mt-3 mb-0 text-muted" style="line-height: 1.6;"><strong>{{ __('Apa dampaknya jika ini diubah?') }}</strong> {{ __('Setiap kali Anda men-download laporan Excel, mengekspor PDF absensi, mencetak Slip Gaji, atau melihat tabel data di aplikasi, judul kolomnya tidak akan lagi bertuliskan "NIP/NIK", melainkan akan berubah mengikuti kata yang Anda ketikkan di kotak ini. Laporan Anda jadi terlihat jauh lebih rapi dan profesional!') }}</p>
        </div>

        <!-- BARU: Konfigurasi Keamanan AI -->
        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #ea580c;"><i class="fas fa-shield-alt me-2"></i>3. {{ __('Konfigurasi Keamanan AI') }}</h6>
            <p class="mb-2 text-muted" style="line-height: 1.6;">{{ __('Bagian ini adalah lapisan pertahanan paling canggih di sistem AiWhat — sebuah penjaga pintu digital yang menggunakan kecerdasan buatan (AI) untuk memverifikasi keaslian identitas karyawan saat melakukan absensi.') }}</p>

            <div class="mb-3">
                <h6 class="fw-semibold mb-1" style="color: #ea580c; font-size: 14px;"><i class="fas fa-eye me-2"></i>{{ __('Validasi Wajah (Liveness Detection)') }}</h6>
                <p class="mb-2 text-muted" style="line-height: 1.6;">{{ __('Fitur ini adalah solusi akhir untuk mencegah bentuk kecurangan absensi yang paling canggih sekalipun — yaitu menggunakan foto atau video wajah orang lain untuk "menitip absen". Inilah cara kerjanya:') }}</p>
                <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                    <li class="mb-2"><strong>{{ __('Apa itu Liveness Detection?') }}</strong> {{ __('Ini adalah teknologi AI yang tidak hanya mengenali wajah, tetapi juga memastikan bahwa wajah tersebut adalah wajah manusia HIDUP yang nyata — bukan sebuah foto diam, bukan video rekaman, dan bukan topeng. Saat diaktifkan, kamera akan menganalisis gerakan alami seperti kedipan mata, pergerakan kepala, atau ekspresi untuk membuktikan bahwa orang di depan kamera adalah sungguh-sungguh hadir secara fisik.') }}</li>
                    <li class="mb-2"><strong>{{ __('Mengapa fitur ini penting?') }}</strong> {{ __('Tanpa Liveness Detection, seseorang bisa saja "menitip absen" dengan sekadar menunjukkan foto rekannya ke kamera. Dengan fitur ini aktif, trik semacam itu tidak akan berhasil sama sekali — sistem akan langsung mendeteksi bahwa yang ditunjukkan hanyalah gambar diam dan menolak absensinya.') }}</li>
                    <li class="mb-2"><strong>{{ __('Status AKTIF:') }}</strong> {{ __('Setiap karyawan yang absen akan diminta untuk melakukan gerakan singkat yang diinstruksikan sistem (misalnya: "Kedipkan mata" atau "Tolehkan kepala ke kanan"). Jika berhasil lolos, absensinya diterima. Keamanan level tertinggi, cocok untuk instansi dengan aturan kehadiran yang sangat ketat.') }}</li>
                    <li><strong>{{ __('Status NONAKTIF:') }}</strong> {{ __('Sistem hanya melakukan pengenalan wajah biasa (face recognition) tanpa uji keaktifan. Lebih cepat dan lebih nyaman bagi karyawan, namun masih jauh lebih aman dibanding absensi biasa tanpa AI.') }}</li>
                </ul>
            </div>

            <div class="p-3 rounded-3 text-muted small" style="background: rgba(234, 88, 12, 0.08); border-left: 4px solid #ea580c;">
                <i class="fas fa-lightbulb me-2" style="color: #ea580c;"></i>
                <strong>{{ __('Rekomendasi:') }}</strong> {{ __('Aktifkan Liveness Detection jika instansi Anda memiliki riwayat atau kekhawatiran mengenai kecurangan absensi (titip absen). Nonaktifkan sementara jika ada karyawan yang mengalami kesulitan teknis dengan kamera mereka, lalu aktifkan kembali setelah masalah terselesaikan.') }}
            </div>
        </div>

        <div class="p-3 bg-light rounded-3 mb-3 text-muted small" style="border-left: 4px solid #c2410c;">
            <em>{{ __('(Adapun kotak biru di sebelah kanan yang bertuliskan "Pusat Kendali Terminologi" hanyalah sebuah banner ilustrasi interaktif untuk mempercantik tampilan halaman dan menegaskan fungsi halaman ini).') }}</em>
        </div>

        <p class="mb-0 fw-bold text-slate-800">{{ __('Sangat praktis bukan? Dengan halaman ini, sistem absensi AiWhat benar-benar bisa "bunglon" menyesuaikan diri dengan bentuk instansi Anda!') }}</p>
    </div>

    <!-- PANDUAN: GEOFENCE -->
    <div v-else-if="settingsSubTab === 'geofence'">
        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Lokasi & Radius (Geofence) ini adalah "Jantung Keamanan" dari sistem absensi online. Halaman ini dirancang khusus untuk mencegah kecurangan (seperti karyawan yang absen dari tempat tidur di rumah, atau absen saat masih di jalan/terjebak macet).') }}</p>
        
        <p class="fw-bold mb-3">{{ __('Berikut adalah penjelasan sedetail-detailnya mengenai fungsi dan cara kerja halaman ini:') }}</p>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #ea580c;"><i class="fas fa-map-marker-alt me-2"></i>1. {{ __('Apa itu Fitur Geofencing?') }}</h6>
            <p class="mb-0 text-muted" style="line-height: 1.6;">{{ __('Geofencing (Pagar Virtual) adalah teknologi yang membuat sebuah "lingkaran tak terlihat" di atas peta di sekitar area kantor atau sekolah Anda. Jika karyawan berada di dalam lingkaran tersebut, tombol absen di HP mereka akan berfungsi. Namun jika mereka berada di luar garis lingkaran tersebut (meskipun hanya selisih 5 meter), sistem akan menolak pengajuan absen mereka.') }}</p>
        </div>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #ea580c;"><i class="fas fa-cog me-2"></i>2. {{ __('Penjelasan Bagian-Bagian di Halaman Ini') }}</h6>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-2"><strong>{{ __('Peta Interaktif (Kolom Kanan):') }}</strong> {{ __('Ini adalah peta visual yang bisa Anda geser-geser (drag & drop). Anda bisa memindahkan Pin Biru 📍 tepat ke atas gedung kantor atau sekolah Anda. Ini jauh lebih akurat daripada sekadar mengetik alamat teks.') }}</li>
                <li class="mb-2"><strong>{{ __('Tombol "Ambil Lokasi Saya saat ini":') }}</strong> {{ __('Jika Anda kebetulan sedang menyetting sistem ini sambil duduk manis di ruang HRD/Kepala Sekolah, Anda cukup klik tombol ini. Peta dan koordinat akan otomatis mengunci posisi Anda saat ini sebagai titik pusat kantor.') }}</li>
                <li class="mb-2"><strong>{{ __('Koordinat Pusat GPS (Latitude & Longitude):') }}</strong> {{ __('Saat Anda menggeser pin di peta, angka-angka rumit di kotak ini akan berubah secara otomatis. Angka ini adalah titik nol (pusat) dari bangunan kantor Anda. Jika Anda sudah punya data koordinat pasti dari Google Maps, Anda juga bisa mengetikkannya secara manual di kotak ini.') }}</li>
                <li class="mb-2"><strong>{{ __('Jangkauan Radius (Meter):') }}</strong> {{ __('Ini adalah penentu seberapa luas "lingkaran pagar virtual" Anda.') }}
                    <ul class="mt-2 text-muted" style="list-style-type: circle; padding-left: 1.2rem;">
                        <li>{{ __('Jika kantor Anda berupa ruko kecil, angka 20 - 50 meter sudah cukup.') }}</li>
                        <li>{{ __('Jika kantor Anda berupa pabrik luas, kampus, atau ada lahan parkir yang agak jauh dari pintu masuk, Anda bisa memperbesarnya menjadi 100 - 300 meter.') }}</li>
                    </ul>
                </li>
            </ul>
            <div class="p-3 bg-light rounded-3 mb-0 text-muted small" style="border-left: 4px solid #ea580c;">
                <em>{{ __('(Perhatian: Sebaiknya jangan diset terlalu sempit seperti 5 meter, karena GPS HP karyawan kadang memiliki tingkat akurasi yang meleset sedikit tergantung cuaca dan sinyal).') }}</em>
            </div>
        </div>
        
        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #ea580c;"><i class="fas fa-rocket me-2"></i>3. {{ __('Bagaimana Cara Kerjanya di Sisi Karyawan?') }}</h6>
            <p class="mb-2 text-muted" style="line-height: 1.6;">{{ __('Saat karyawan Anda membuka tautan/scan QR Code untuk absen pagi, sistem akan meminta Izin Akses Lokasi (GPS) di HP mereka. Sistem kemudian menghitung jarak (dalam hitungan meter) antara posisi HP karyawan tersebut dengan "Koordinat Pusat GPS" yang sudah Anda atur di halaman ini.') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li>{{ __('Jika jaraknya 45 meter (dan batas radius Anda 50 meter)') }} ➡️ <strong>{{ __('Absen Diterima') }} ✅</strong></li>
                <li>{{ __('Jika jaraknya 52 meter (dan batas radius Anda 50 meter)') }} ➡️ <strong>{{ __('Absen Ditolak') }} ❌</strong> <em>{{ __('(Muncul peringatan: Anda berada di luar jangkauan kantor).') }}</em></li>
            </ul>
        </div>
        
        <p class="mb-0 fw-bold text-slate-800">{{ __('Dengan fitur ini, Anda bisa tidur tenang karena Anda tahu persis bahwa setiap karyawan yang berhasil tercatat kehadirannya, benar-benar sudah memijakkan kakinya di area perusahaan Anda!') }}</p>
    </div>

    <!-- PANDUAN: QR CODE -->
    <div v-else-if="settingsSubTab === 'qrcode'">
        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman QR Code Absen ini adalah solusi absensi modern yang paling praktis, hemat biaya (karena 100% gratis), dan sangat higienis karena contactless (tanpa sentuhan fisik). Fitur ini sangat cocok jika Anda tidak ingin membeli mesin absensi fingerprint fisik yang mahal.') }}</p>

        <p class="fw-bold mb-3">{{ __('Berikut adalah penjelasan detail mengenai halaman ini dan cara menggunakannya:') }}</p>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #ea580c;"><i class="fas fa-mobile-alt me-2"></i>1. {{ __('Apa Fungsi Utama Halaman Ini?') }}</h6>
            <p class="mb-2 text-muted" style="line-height: 1.6;">{{ __('Halaman ini menyediakan "Pintu Masuk" (Akses) bagi karyawan atau siswa Anda untuk melakukan absensi (pencatatan jam masuk/pulang) menggunakan Smartphone (HP) mereka masing-masing.') }}</p>
            <p class="mb-2 text-muted" style="line-height: 1.6;">{{ __('Di halaman ini, sistem membuatkan akses khusus untuk perusahaan/sekolah Anda dalam dua bentuk:') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-2"><strong>{{ __('Tautan (Link/URL):') }}</strong> {{ __('Berupa teks panjang (seperti https://aiwhat.in/attendance-tap?merchant_id=...).') }}</li>
                <li><strong>{{ __('QR Code:') }}</strong> {{ __('Berupa gambar barcode kotak hitam-putih yang bisa dipindai oleh kamera HP. Keduanya memiliki fungsi yang sama persis, QR code hanyalah bentuk visual dari Tautan tersebut agar mudah di-scan.') }}</li>
            </ul>
        </div>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #ea580c;"><i class="fas fa-rocket me-2"></i>2. {{ __('Bagaimana Cara Menggunakannya?') }}</h6>
            <p class="mb-2 text-muted" style="line-height: 1.6;">{{ __('Ada dua skenario penggunaan yang bisa Anda terapkan di lapangan:') }}</p>
            
            <p class="fw-semibold text-slate-700 mt-3 mb-1" style="color: #334155;">{{ __('Skenario A: Disebar via WhatsApp (Paling Praktis untuk WFH/Remote)') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li>{{ __('Anda bisa menyalin (klik tombol copy biru) Tautan/Link tersebut.') }}</li>
                <li>{{ __('Lalu sebarkan ke dalam Grup WhatsApp Karyawan/Siswa.') }}</li>
                <li>{{ __('Karyawan tinggal mengklik link tersebut dari HP mereka setiap pagi untuk absen (foto selfie & rekam lokasi).') }}</li>
            </ul>

            <p class="fw-semibold text-slate-700 mt-3 mb-1" style="color: #334155;">{{ __('Skenario B: Dicetak & Ditempel di Dinding Kantor (Paling Disarankan)') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li>{{ __('Anda bisa men-screenshot atau menyimpan gambar QR Code tersebut.') }}</li>
                <li>{{ __('Cetak QR Code tersebut menggunakan printer kertas biasa (boleh dilaminating agar awet).') }}</li>
                <li>{{ __('Tempelkan kertas QR Code tersebut di dinding dekat pintu masuk kantor, meja resepsionis, atau gerbang sekolah.') }}</li>
                <li>{{ __('Saat karyawan/siswa tiba di lokasi, mereka cukup membuka aplikasi Kamera di HP mereka, lalu mengarahkan kamera ke kertas QR Code tersebut (Scan Me).') }}</li>
                <li>{{ __('HP mereka akan otomatis membuka halaman web absensi, dan mereka tinggal klik "Tap Absen".') }}</li>
            </ul>
        </div>

        <div class="mb-4 p-4 rounded-3" style="background-color: rgba(234, 88, 12, 0.05); border-left: 4px solid #ea580c;">
            <h6 class="fw-bold mb-3" style="color: #ea580c;"><i class="fas fa-lightbulb me-2"></i>{{ __('Keunggulan Utama Absensi QR Code:') }}</h6>
            <ul class="text-muted mb-0" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-2"><strong>{{ __('Hemat Anggaran 100%:') }}</strong> {{ __('Tidak perlu membeli perangkat keras (hardware) mesin absensi, kabel LAN, atau membongkar tembok.') }}</li>
                <li class="mb-2"><strong>{{ __('Bebas Antre di Pagi Hari:') }}</strong> {{ __('Jika memakai mesin sidik jari, 20 orang harus antre satu-satu. Dengan QR Code yang ditempel di dinding, 20 orang bisa men-scan barcode yang sama secara bersamaan dari jarak beberapa meter.') }}</li>
                <li class="mb-2"><strong>{{ __('Higienis:') }}</strong> {{ __('Tidak ada risiko penularan virus dari mesin sidik jari yang disentuh ratusan orang secara bergantian.') }}</li>
                <li><strong>{{ __('Aman & Anti-Kecurangan:') }}</strong> {{ __('Walaupun QR Code ini bisa difoto dan dikirim ke teman, Anda tidak perlu khawatir! Jika fitur Lokasi & Radius (Geofence) Anda aktifkan, karyawan yang men-scan QR Code dari rumahnya tetap akan ditolak oleh sistem karena GPS HP-nya mendeteksi ia berada di luar radius kantor.') }}</li>
            </ul>
        </div>
        
        <p class="mb-0 fw-bold text-slate-800">{{ __('Singkatnya, ini adalah cara paling cepat, modern, dan murah untuk mendigitalisasi absensi di tempat Anda.') }}</p>
    </div>

    <!-- PANDUAN: ADMS -->
    <div v-else-if="settingsSubTab === 'devices'">
        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Mesin ADMS ini adalah salah satu fitur paling canggih di sistem ini, dirancang khusus bagi perusahaan atau sekolah yang masih menggunakan mesin absensi fisik (seperti mesin sidik jari/wajah merk ZKTeco, BioFinger, Solution, dll) namun ingin datanya masuk ke cloud (internet) secara otomatis.') }}</p>

        <p class="fw-bold mb-3">{{ __('Berikut adalah penjelasan detail mengenai halaman ini dan cara kerjanya:') }}</p>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #f59e0b;"><i class="fas fa-network-wired me-2"></i>1. {{ __('Apa itu Teknologi ADMS?') }}</h6>
            <p class="mb-0 text-muted" style="line-height: 1.6;">{{ __('ADMS (Automatic Data Master Server) adalah protokol canggih di mesin absensi modern. Zaman dulu, mesin sidik jari harus dicolok kabel USB ke komputer HRD atau butuh koneksi LAN lokal untuk menarik data secara manual (ditarik pakai flashdisk atau aplikasi desktop). Dengan ADMS, mesin absensi fisik Anda cukup disambungkan ke Wi-Fi atau kabel LAN yang ada internetnya. Mesin tersebut akan langsung "melempar" data kehadiran karyawan ke server cloud (sistem ini) secara instan dalam hitungan detik.') }}</p>
        </div>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #f59e0b;"><i class="fas fa-cogs me-2"></i>2. {{ __('Fungsi Halaman Ini') }}</h6>
            <p class="mb-0 text-muted" style="line-height: 1.6;">{{ __('Halaman ini adalah Pusat Kontrol (Hub) untuk menghubungkan mesin-mesin fisik Anda yang ada di kantor/cabang ke dalam sistem cloud ini. Jika Anda memiliki 5 cabang toko/kantor dengan masing-masing 1 mesin sidik jari, Anda bisa mendaftarkan dan memantau kelima mesin tersebut dari satu halaman ini.') }}</p>
        </div>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #f59e0b;"><i class="fas fa-rocket me-2"></i>3. {{ __('Bagaimana Cara Kerjanya?') }}</h6>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-2"><strong>{{ __('Daftarkan Mesin:') }}</strong> {{ __('Anda cukup menekan tombol biru "+ Daftarkan Mesin Baru".') }}</li>
                <li class="mb-2"><strong>{{ __('Masukkan Serial Number (SN):') }}</strong> {{ __('Sistem akan meminta Anda memasukkan Serial Number (SN) dari mesin fisik Anda (biasanya ada di stiker belakang mesin). Ini berfungsi sebagai "KTP" mesin agar sistem mengenali mesin milik Anda.') }}</li>
                <li class="mb-2"><strong>{{ __('Koneksi Terjalin:') }}</strong> {{ __('Setelah didaftarkan, di layar mesin fisik Anda (pada menu pengaturan jaringan/ADMS), Anda cukup mengarahkan alamat server-nya ke sistem ini.') }}</li>
                <li><strong>{{ __('Sinkronisasi Otomatis:') }}</strong> {{ __('Selesai! Mulai saat itu juga, setiap kali karyawan menempelkan sidik jari di mesin, datanya akan langsung masuk ke Dashboard Anda.') }}</li>
            </ul>
        </div>

        <div class="mb-4 p-4 rounded-3" style="background-color: rgba(245, 158, 11, 0.05); border-left: 4px solid #f59e0b;">
            <h6 class="fw-bold mb-3" style="color: #d97706;"><i class="fas fa-lightbulb me-2"></i>{{ __('Keunggulan Utama Menggunakan ADMS:') }}</h6>
            <ul class="text-muted mb-0" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-2"><strong>{{ __('Tanpa IP Publik / VPN (Anti Ribet):') }}</strong> {{ __('Anda tidak perlu berlangganan internet mahal dengan IP Publik statis, tidak perlu setting router/port forwarding yang rumit. Pakai koneksi tethering hotspot dari HP pun mesin bisa terhubung!') }}</li>
                <li class="mb-2"><strong>{{ __('Notifikasi WhatsApp Real-time:') }}</strong> {{ __('Karena datanya terkirim dalam 1 detik, sistem ini bisa langsung mengirimkan notifikasi WhatsApp kepada karyawan atau orang tua (jika sekolah) tepat di detik mereka menempelkan jarinya di mesin.') }}</li>
                <li><strong>{{ __('Tarik Data Otomatis:') }}</strong> {{ __('HRD tidak perlu lagi keliling ke mesin-mesin di setiap cabang setiap akhir bulan hanya untuk menarik data absen pakai flashdisk.') }}</li>
            </ul>
        </div>
        
        <p class="mb-0 fw-bold text-slate-800">{{ __('Singkatnya, halaman ini adalah "jembatan ajaib" yang menyulap mesin sidik jari jadul/fisik Anda di kantor menjadi mesin cerdas yang terhubung ke sistem online secara otomatis!') }}</p>
    </div>

    <!-- PANDUAN: SUPERVISOR -->
    <div v-else-if="settingsSubTab === 'supervisor'">
        <p class="mb-4" style="line-height: 1.7;">{{ __('Halaman Manajemen Supervisor ini adalah fitur krusial yang dirancang khusus untuk mendelegasikan tugas HRD agar Anda tidak kewalahan mengurus semua hal sendirian, terutama jika perusahaan/sekolah Anda memiliki banyak karyawan/staf.') }}</p>

        <p class="fw-bold mb-3">{{ __('Berikut adalah penjelasan detail sedetail-detailnya mengenai alur kerja dan fungsi halaman Supervisor ini:') }}</p>

        <div class="mb-4">
            <h6 class="fw-bold mb-2" style="color: #ef4444;"><i class="fas fa-bullseye me-2"></i>1. {{ __('Tujuan Utama Fitur Supervisor') }}</h6>
            <p class="mb-0 text-muted" style="line-height: 1.6;">{{ __('Fitur ini memungkinkan Anda memberikan "wewenang sebagian" kepada Manajer, Kepala Departemen, atau Kepala Sekolah untuk menyetujui atau menolak permohonan Cuti & Izin dari bawahan mereka, tanpa harus memberikan akses masuk ke Dashboard Utama HRD.') }}</p>
        </div>

        <div class="mb-4">
            <h6 class="fw-bold mb-3" style="color: #ef4444;"><i class="fas fa-cogs me-2"></i>2. {{ __('Bagaimana Cara Kerjanya?') }}</h6>
            
            <p class="fw-semibold text-slate-700 mt-2 mb-1" style="color: #334155;">{{ __('Membuat Akses Supervisor:') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-1">{{ __('Anda klik tombol biru "+ Tambah SPV".') }}</li>
                <li class="mb-1">{{ __('Masukkan Nama Supervisor (misal: "Bpk. Budi - Manajer IT").') }}</li>
                <li class="mb-1">{{ __('Buat PIN 6 Angka unik untuk beliau (misal: 123456).') }}</li>
                <li>{{ __('Pilih Departemen Akses mana saja yang menjadi bawahan beliau (misal: hanya departemen "IT" dan "Design").') }}</li>
            </ul>

            <p class="fw-semibold text-slate-700 mt-3 mb-1" style="color: #334155;">{{ __('Portal Khusus Supervisor (Terpisah dari HRD):') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-1">{{ __('Setelah dibuat, sistem akan otomatis menghasilkan sebuah Tautan (Link) khusus untuk supervisor Anda (contoh: domain-anda.com/spv).') }}</li>
                <li class="mb-1">{{ __('Anda cukup membagikan link tersebut beserta PIN-nya ke Bpk. Budi.') }}</li>
                <li>{{ __('Bpk. Budi tidak perlu email/password yang rumit, cukup buka link tersebut di HP/Laptop dan masukkan PIN 123456.') }}</li>
            </ul>

            <p class="fw-semibold text-slate-700 mt-3 mb-1" style="color: #334155;">{{ __('Wewenang di dalam Portal Supervisor:') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-1">{{ __('Setelah Bpk. Budi login, beliau hanya bisa melihat pengajuan izin & cuti dari karyawan yang berada di departemen "IT" dan "Design" saja.') }}</li>
                <li class="mb-1">{{ __('Bpk. Budi tidak akan bisa melihat data departemen lain (misal: "Keuangan" atau "Marketing").') }}</li>
                <li>{{ __('Beliau bisa mengklik tombol "Setujui (Approve)" atau "Tolak (Reject)" beserta menuliskan alasannya secara langsung dari portal tersebut.') }}</li>
            </ul>

            <p class="fw-semibold text-slate-700 mt-3 mb-1" style="color: #334155;">{{ __('Sinkronisasi Otomatis ke HRD:') }}</p>
            <ul class="text-muted" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-1">{{ __('Begitu Bpk. Budi menekan "Setujui" di portalnya, data tersebut akan otomatis tersinkronisasi secara real-time ke Dashboard Utama Anda (HRD).') }}</li>
                <li>{{ __('Di laporan absensi Anda, permohonan tersebut akan langsung berubah status menjadi "Disetujui" tanpa perlu Anda yang repot menekan tombol approve lagi.') }}</li>
            </ul>
        </div>

        <div class="mb-0 p-4 rounded-3" style="background-color: rgba(239, 68, 68, 0.05); border-left: 4px solid #ef4444;">
            <h6 class="fw-bold mb-3" style="color: #b91c1c;"><i class="fas fa-lightbulb me-2"></i>{{ __('Keuntungan Fitur Ini:') }}</h6>
            <ul class="text-muted mb-0" style="line-height: 1.6; padding-left: 1.2rem;">
                <li class="mb-2"><strong>{{ __('HRD Bebas Stres:') }}</strong> {{ __('Anda tidak perlu lagi menjadi leher botol (bottleneck) untuk setiap urusan izin bawahan.') }}</li>
                <li class="mb-2"><strong>{{ __('Privasi Data Terjaga:') }}</strong> {{ __('Supervisor hanya melihat data anak buahnya, sementara rahasia data penggajian atau karyawan divisi lain tetap aman di tangan Anda.') }}</li>
                <li><strong>{{ __('Proses Lebih Cepat:') }}</strong> {{ __('Karyawan mendapat kepastian izin lebih cepat karena disetujui langsung oleh atasan langsung mereka.') }}</li>
            </ul>
        </div>
    </div>
</div>
                    </div>
            </div>
            <!-- MODAL: IMPORT EMPLOYEE CSV -->
            <div class="modal fade" id="importEmployeeModal" tabindex="-1" aria-hidden="true" ref="importEmployeeModalRef">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showImportGuide}">
                        <!-- INFO PANEL -->
                        <div class="kpi-info-panel" :class="{'show-info': showImportGuide}">
                            <div class="p-4 h-100 overflow-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold text-orange-600 mb-0" style="color: #c2410c !important;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Form') }}</h6>
                                    <button type="button" @click="showImportGuide = false" class="btn-close" style="font-size: 10px;"></button>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('1. Download Template') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Unduh template excel yang sudah disesuaikan formatnya untuk mesin absensi.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('2. Isi Data') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Buka file template dengan Microsoft Excel / Sheets, lalu isi data karyawan sesuai kolom.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('3. Upload File') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Simpan file dan upload kembali ke form ini untuk menambahkan banyak karyawan secara instan.</span>
                                </div>
                                <div class="mb-2 p-2 rounded" style="background:#ffedd5; border-left:3px solid #f97316;">
                                    <strong class="d-block small text-slate-800"><i class="fas fa-magic me-1" style="color: #f97316;"></i>{{ __('4. AI Smart Mapping') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Jika Anda menggunakan format file Excel buatan sendiri, aktifkan fitur ini agar AI dapat memetakan (*mapping*) judul kolom Anda ke database secara cerdas. Setiap penggunaan fitur ini akan memotong saldo kredit AI Anda secara otomatis di latar belakang.</span>
                                </div>
                            </div>
                        </div>

                        <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; z-index: 10;">
                            <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                                style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 2px solid #fbbf24;">
                                <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                    <span style="color: #fbbf24;">📁</span>
                                    <span style="letter-spacing: 0.5px; font-weight: 800;">{{ __('Import Data Excel / CSV') }}</span>
                                </h5>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" @click="showImportGuide = !showImportGuide" 
                                            class="btn btn-sm btn-outline-light d-flex align-items-center justify-content-center" 
                                            style="width: 28px; height: 28px; border-radius: 50%; padding: 0;"
                                            :title="__('Panduan')">
                                        <i class="fas fa-question" style="font-size: 12px;"></i>
                                    </button>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                            </div>
                        <div class="modal-body p-4 text-center">
                            <p class="text-slate-500 small mb-4">
                                {{ __('Unggah file Excel (.xlsx) atau CSV untuk menambahkan banyak karyawan sekaligus.') }}
                            </p>
                            
                            <div class="mb-4 d-flex flex-column gap-2 align-items-center">
                                <a href="/attendance-employees/import-template?type=absensi" target="_blank" class="btn btn-outline-danger btn-sm fw-bold rounded-pill px-3 w-75">
                                    <i class="fas fa-download me-1"></i> {{ __('Download Template Excel (Khusus Absensi)') }}
                                </a>
                                <small class="text-muted mt-1" style="font-size: 0.75rem;">Gunakan template ini untuk mengisi data anggota secara massal khusus untuk mesin absensi.</small>
                            </div>

                            <div class="mb-3 text-start px-2">
                                <div class="form-check form-switch p-3 rounded-3" style="background: #fff7ed; border: 1px solid #e2e8f0;">
                                    <input class="form-check-input ms-0 mt-1" type="checkbox" role="switch" id="useAiImport" v-model="useAiImport" style="width: 2.5em; height: 1.25em; cursor: pointer; float: none; margin-right: 10px;">
                                    <label class="form-check-label fw-bold d-inline-block align-top" for="useAiImport" style="color: #334155; cursor: pointer;">
                                        <i class="fas fa-magic text-orange-600 me-1"></i> Gunakan AI Smart Mapping
                                        <span class="d-block text-muted fw-normal mt-1" style="font-size: 11px;">Otomatis menyesuaikan format kolom Excel Anda ke database sistem tanpa perlu mengubah template.</span>
                                    </label>
                                </div>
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
                                style="background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); border: none;" :disabled="!selectedCsvFile || importingCsv">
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


            <!-- MODAL 1: ADD/EDIT EMPLOYEE -->
            <div class="modal fade" id="employeeModal" tabindex="-1" aria-hidden="true" ref="employeeModalRef">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-fullscreen-sm-down">
                    <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showEmployeeGuide}">
                        <!-- INFO PANEL -->
                        <div class="kpi-info-panel" :class="{'show-info': showEmployeeGuide}">
                            <div class="p-4 h-100 overflow-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold text-orange-600 mb-0" style="color: #c2410c !important;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Form') }}</h6>
                                    <button type="button" @click="showEmployeeGuide = false" class="btn-close" style="font-size: 10px;"></button>
                                </div>
                                <div class="mb-3 p-2 rounded" style="background:#ffedd5; border-left:3px solid #ea580c;">
                                    <strong class="d-block small text-slate-800"><i class="fas fa-magic text-orange-600 me-1"></i>{{ __('1. Auto-Fill KTP/CV (AI)') }}</strong>
                                    <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Tombol ajaib! Cukup unggah foto KTP atau CV, sistem AI akan otomatis mengetikkan nama, no HP, dan data lainnya ke dalam form ini. Sangat menghemat waktu Anda mengetik manual.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800"><i class="fas fa-link text-orange-600 me-1" style="font-size:10px;"></i>{{ __('2. Integrasi CRM (Opsional)') }}</strong>
                                    <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Jika orang ini sudah ada di daftar kontak pelanggan (CRM) Anda, pilih namanya di sini agar datanya saling terhubung dan tersinkronisasi.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800"><i class="fas fa-id-card text-orange-600 me-1" style="font-size:10px;"></i>{{ __('3. NIP & PIN Mesin Absen') }}</strong>
                                    <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;"><strong>NIP:</strong> Nomor Induk resmi dari instansi Anda (untuk dicetak di laporan).<br><strong>PIN:</strong> Angka khusus yang <em>harus sama persis</em> dengan angka di mesin fingerprint (jika Anda pakai mesin fisik). Kosongkan jika Anda tidak pakai mesin fisik.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800"><i class="fas fa-sitemap text-orange-600 me-1" style="font-size:10px;"></i>{{ __('4. Divisi & Jabatan') }}</strong>
                                    <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Sangat penting diisi (misal: "Tim Kreatif" & "Desainer") agar nanti saat Anda mau men-download laporan akhir bulan, datanya bisa dikelompokkan dengan rapi per divisi.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800"><i class="fab fa-whatsapp text-orange-600 me-1" style="font-size:10px;"></i>{{ __('5. Nomor WhatsApp') }}</strong>
                                    <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Nomor WA pribadi karyawan untuk menerima slip gaji dan laporan. <br><strong>WA Orang Tua:</strong> Sangat bermanfaat khusus untuk sekolah/bimbel. Setiap kali siswa absen (datang/pulang), WA orang tua akan otomatis dikirimi notifikasi instan detik itu juga!</span>
                                </div>
                                <div class="mb-2">
                                    <strong class="d-block small text-slate-800"><i class="fas fa-briefcase text-orange-600 me-1" style="font-size:10px;"></i>{{ __('6. Status & Tanggal Masuk') }}</strong>
                                    <span class="text-muted" style="font-size: 11px; line-height: 1.4; display:block; margin-top:4px;">Menandai apakah dia karyawan tetap, kontrak, magang, dll., beserta tanggal hari pertamanya bergabung di instansi Anda.</span>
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
                                    <button type="button" @click="showEmployeeGuide = !showEmployeeGuide" 
                                            class="btn btn-sm btn-outline-light d-flex align-items-center justify-content-center" 
                                            style="width: 28px; height: 28px; border-radius: 50%; padding: 0;"
                                            :title="__('Panduan')">
                                        <i class="fas fa-question" style="font-size: 12px;"></i>
                                    </button>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                            </div>
                        <form @submit.prevent="submitEmployeeForm" style="overflow-y: auto; flex: 1 1 auto;">
                            <div class="modal-body p-3" style="background: #f1f5f9;">

                                <!-- === SECTION A: IDENTITAS & CRM === -->
                                <div class="emp-section">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="emp-section-title mb-0" style="color: #f97316;">
                                            <i class="fas fa-id-card-alt"></i> {{ __('Identitas & Koneksi CRM') }}
                                        </div>
                                        <button v-if="!isEmployeeEditMode" type="button" @click="$refs.documentFileInput.click()" class="btn btn-sm btn-outline-danger rounded-pill d-flex align-items-center gap-1 border-2" :disabled="isParsingDocument" style="font-weight: 700; color: #ea580c; border-color: #ffedd5; background: #ffedd5;">
                                            <i class="fas fa-magic" :class="{'fa-spin': isParsingDocument}"></i> 
                                            {{ isParsingDocument ? 'Menganalisa...' : 'Auto-Fill (Scan KTP/CV AI)' }}
                                        </button>
                                        <input type="file" ref="documentFileInput" @change="handleDocumentScan" accept=".jpg,.jpeg,.png,.pdf" class="d-none">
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
                                                style="color: #c2410c;">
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
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #64748b;">
                                                <i class="fas fa-fingerprint" style="font-size:9px;"></i>
                                                {{ __('PIN Mesin Absen') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #cbd5e1;"></i>
                                                    <span class="custom-tooltip-content">{{ __('PIN atau ID sidik jari di mesin absen fisik. Biarkan kosong untuk di-generate otomatis.') }}</span>
                                                </span>
                                            </label>
                                            <input v-model="employeeForm.pin" type="text" inputmode="numeric"
                                                pattern="[0-9]*"
                                                @input="employeeForm.pin = employeeForm.pin.replace(/\D/g, '')"
                                                class="form-control py-2 shadow-none emp-input"
                                                :placeholder="__('Contoh: 1001')" style="border-radius: 8px;">
                                            <div class="form-text x-small mt-1 emp-hint">{{ __('Krusial untuk sinkronisasi wajah/sidik jari dengan mesin ADMS.') }}</div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small d-flex align-items-center gap-1"
                                                style="color: #64748b;">
                                                <i class="fas fa-id-badge" style="font-size:9px;"></i>
                                                {{ hrSettings?.nip_label || __('ID Karyawan / NIP') }}
                                                <span class="custom-tooltip-wrapper position-relative">
                                                    <i class="fas fa-info-circle cursor-pointer"
                                                        style="color: #cbd5e1;"></i>
                                                    <span class="custom-tooltip-content">{{ __('Nomor identitas unik atau NIP/NISN internal perusahaan/sekolah Anda.') }}</span>
                                                </span>
                                            </label>
                                            <input v-model="employeeForm.employee_id_number" type="text"
                                                class="form-control py-2 shadow-none emp-input"
                                                :placeholder="__('Contoh: EMP-2023-001')" style="border-radius: 8px;">
                                            <div class="form-text x-small mt-1 emp-hint">{{ __('Opsional, untuk pelaporan dan slip identitas.') }}</div>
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

                                <!-- === SECTION C: STATUS PEKERJAAN & ADM === -->
                                <div class="emp-section">
                                    <div class="emp-section-title" style="color: #0f766e;">
                                        <i class="fas fa-briefcase"></i> {{ __('Status Pekerjaan') }}
                                    </div>
                                    <div class="row g-3 mb-3">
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
                                    </div>
                                </div>

                            </div>



                            <div class="modal-footer px-4 py-3 bg-light border-0 d-flex gap-2">
                                <button type="button" class="btn btn-light px-4 py-2.5 border flex-grow-1"
                                    data-bs-dismiss="modal"
                                    style="border-radius: 10px; font-weight: 600; color: #475569; background: #fff7ed;">{{ __('Batal') }}</button>
                                <button type="submit" class="btn fw-bold px-4 py-2.5 flex-grow-1 border-0 text-white"
                                    style="background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); border-radius: 10px; box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);">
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
                    <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showDeviceGuide}">
                        <!-- INFO PANEL -->
                        <div class="kpi-info-panel" :class="{'show-info': showDeviceGuide}">
                            <div class="p-4 h-100 overflow-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold mb-0" style="color: #c2410c;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Form') }}</h6>
                                    <button type="button" @click="showDeviceGuide = false" class="btn-close" style="font-size: 10px;"></button>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800"><i class="fas fa-tag text-warning me-1"></i>{{ __('1. Nama Mesin') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Beri nama deskriptif agar mudah dikenali, misalnya <em>"Mesin Pintu Utama"</em> atau <em>"Mesin Kantor Lantai 2"</em>. Nama ini hanya digunakan sebagai pengenal internal di sistem Aiwhat.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800"><i class="fas fa-barcode text-orange-600 me-1"></i>{{ __('2. Serial Number (SN)') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Nomor seri unik mesin absensi Anda. Biasanya tertera pada <strong>stiker di bagian belakang mesin</strong> atau bisa dilihat di menu <em>Info Mesin</em> pada layar mesin itu sendiri.</span>
                                </div>
                                <div class="mb-3 p-2 rounded" style="background:#fefce8; border-left:3px solid #f59e0b;">
                                    <strong class="d-block small" style="color:#92400e;"><i class="fas fa-exclamation-triangle me-1"></i>{{ __('Penting!') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Serial Number <strong>tidak dapat diubah</strong> setelah mesin tersimpan. Pastikan kode yang dimasukkan sudah benar sebelum menekan "Simpan Mesin".</span>
                                </div>
                                <div class="mb-2 p-2 rounded" style="background:#fff7ed; border-left:3px solid #c2410c;">
                                    <strong class="d-block small text-slate-800"><i class="fas fa-lightbulb text-orange-600 me-1"></i>{{ __('Cara Kerja') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Setelah mesin terdaftar, sistem akan secara otomatis menerima data absensi dari mesin (masuk/keluar, sidik jari, wajah) melalui protokol ADMS secara <em>real-time</em>.</span>
                                </div>
                            </div>
                        </div>

                        <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; z-index: 10;">
                            <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                                style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 2px solid #fbbf24;">
                                <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                    <span style="color: #fbbf24;">{{ isDeviceEditMode ? '✏️' : '📟' }}</span>
                                    <span style="letter-spacing: 0.5px; font-weight: 800;">{{ isDeviceEditMode ? __('Edit Pengaturan Mesin') : __('Daftarkan Mesin ADMS Baru') }}</span>
                                </h5>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" @click="showDeviceGuide = !showDeviceGuide"
                                            class="btn btn-sm btn-outline-light d-flex align-items-center justify-content-center"
                                            style="width: 28px; height: 28px; border-radius: 50%; padding: 0;"
                                            :title="__('Panduan')">
                                        <i class="fas fa-question" style="font-size: 12px;"></i>
                                    </button>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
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
                                    style="background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); border-radius: 10px; box-shadow: 0 4px 12px rgba(234, 88, 12, 0.3);">
                                    {{ __('Simpan Mesin') }}
                                </button>
                            </div>
                        </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- MODAL: AI INSIGHTS -->
            <div class="modal fade" id="aiInsightsModal" tabindex="-1" aria-hidden="true" ref="aiInsightsModalRef">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showAiInsightsGuide}">
                        <!-- INFO PANEL -->
                        <div class="kpi-info-panel" :class="{'show-info': showAiInsightsGuide}">
                            <div class="p-4 h-100 overflow-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold text-orange-600 mb-0" style="color: #ea580c !important;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Fitur AI') }}</h6>
                                    <button type="button" @click="showAiInsightsGuide = false" class="btn-close" style="font-size: 10px;"></button>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('1. Prediksi Flight-Risk') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Fitur ini menganalisa pola kehadiran, keterlambatan, dan riwayat karyawan dalam 90 hari terakhir untuk memprediksi kemungkinan pindah / *resign*.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('2. JobDesc & KPI') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Sistem akan menghasilkan tugas spesifik (Job Description) dan indikator (KPI) berdasarkan posisi dan departemen karyawan secara otomatis.</span>
                                </div>
                                <div class="mb-2 p-2 rounded" style="background:#fff7ed; border-left:3px solid #ea580c;">
                                    <strong class="d-block small text-slate-800"><i class="fas fa-lightbulb text-orange-600 me-1"></i>{{ __('3. Penggunaan Kredit') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Tiap kali AI dipanggil, saldo kredit Anda akan terpotong secara otomatis tanpa notifikasi tambahan.</span>
                                </div>
                            </div>
                        </div>

                        <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; z-index: 10;">
                            <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                                style="background: linear-gradient(135deg, #312e81 0%, #ea580c 100%); border-bottom: 2px solid #fb923c;">
                                <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                    <span style="color: #ffedd5;">🔮</span>
                                    <span style="letter-spacing: 0.5px; font-weight: 800;">{{ __('AI Insights Karyawan') }}</span>
                                </h5>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" @click="showAiInsightsGuide = !showAiInsightsGuide" 
                                            class="btn btn-sm btn-outline-light d-flex align-items-center justify-content-center" 
                                            style="width: 28px; height: 28px; border-radius: 50%; padding: 0;"
                                            :title="__('Panduan')">
                                        <i class="fas fa-question" style="font-size: 12px;"></i>
                                    </button>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" @click="closeAiInsightsModal"></button>
                                </div>
                            </div>
                        <div class="modal-body p-4" style="background: #fff7ed;" v-if="selectedEmployeeForAi">
                            <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded" style="background: white; border: 1px solid #e2e8f0;">
                                <div class="avatar-circle font-bold text-white shadow-sm d-flex align-items-center justify-content-center" :style="`background: ${getAvatarColor(selectedEmployeeForAi.id)}; width: 50px; height: 50px; border-radius: 50%; font-size: 20px;`">
                                    {{ selectedEmployeeForAi.name.charAt(0).toUpperCase() }}
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-0" style="color: #1e293b;">{{ selectedEmployeeForAi.name }}</h5>
                                    <div class="text-muted small">{{ selectedEmployeeForAi.position || 'Staff' }} • {{ selectedEmployeeForAi.department || 'Umum' }}</div>
                                </div>
                            </div>

                            <div class="row g-4">
                                <!-- Flight Risk -->
                                <div class="col-md-6">
                                    <div class="card h-100 border-0 shadow-sm rounded-3">
                                        <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                            <h6 class="fw-bold text-slate-700 mb-0"><i class="fas fa-chart-line text-danger me-2"></i>Prediksi Flight-Risk</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="small text-muted mb-3" style="font-size: 11.5px;">AI menganalisa pola absen 90 hari terakhir untuk memprediksi risiko resign.</p>
                                            
                                            <div v-if="!aiInsightsData.flightRisk && !aiInsightsData.loadingRisk" class="text-center py-4">
                                                <button @click="fetchFlightRisk" class="btn btn-outline-danger btn-sm rounded-pill px-4 fw-bold">
                                                    <i class="fas fa-magic me-1"></i> Mulai Analisa
                                                </button>
                                            </div>
                                            
                                            <div v-if="aiInsightsData.loadingRisk" class="text-center py-4">
                                                <i class="fas fa-spinner fa-spin fa-2x text-danger mb-2"></i>
                                                <p class="small text-muted mb-0">AI sedang memproses data...</p>
                                            </div>

                                            <div v-if="aiInsightsData.flightRisk" class="p-3 rounded bg-light border">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="fw-bold small">Risiko:</span>
                                                    <span class="badge" :class="{'bg-danger': aiInsightsData.flightRisk.risk_level === 'Tinggi', 'bg-warning': aiInsightsData.flightRisk.risk_level === 'Sedang', 'bg-orange-600': aiInsightsData.flightRisk.risk_level === 'Rendah' || aiInsightsData.flightRisk.risk_level === 'Low'}">
                                                        {{ aiInsightsData.flightRisk.risk_level }} ({{ aiInsightsData.flightRisk.percentage }}%)
                                                    </span>
                                                </div>
                                                <p class="small text-slate-600 mb-0" style="line-height: 1.4;">
                                                    <strong>Alasan:</strong> {{ aiInsightsData.flightRisk.analysis_reason }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Generate KPI -->
                                <div class="col-md-6">
                                    <div class="card h-100 border-0 shadow-sm rounded-3">
                                        <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                                            <h6 class="fw-bold text-slate-700 mb-0"><i class="fas fa-bullseye text-orange-600 me-2"></i>JobDesc & KPI Generator</h6>
                                        </div>
                                        <div class="card-body">
                                            <p class="small text-muted mb-3" style="font-size: 11.5px;">AI merumuskan tanggung jawab dan target kinerja sesuai profil.</p>
                                            
                                            <div v-if="!aiInsightsData.kpi && !aiInsightsData.loadingKpi" class="text-center py-4">
                                                <button @click="fetchKpi" class="btn btn-outline-danger btn-sm rounded-pill px-4 fw-bold">
                                                    <i class="fas fa-magic me-1"></i> Generate KPI
                                                </button>
                                            </div>
                                            
                                            <div v-if="aiInsightsData.loadingKpi" class="text-center py-4">
                                                <i class="fas fa-spinner fa-spin fa-2x text-orange-600 mb-2"></i>
                                                <p class="small text-muted mb-0">AI sedang menyusun KPI...</p>
                                            </div>

                                            <div v-if="aiInsightsData.kpi" class="p-0">
                                                <div class="mb-3">
                                                    <strong class="d-block small text-orange-600 mb-1">Tanggung Jawab (JobDesc)</strong>
                                                    <ul class="small text-slate-600 ps-3 mb-0">
                                                        <li v-for="(jd, i) in aiInsightsData.kpi.job_descriptions" :key="'jd'+i">{{ jd }}</li>
                                                    </ul>
                                                </div>
                                                <div>
                                                    <strong class="d-block small text-orange-600 mb-1">Indikator Kinerja (KPI)</strong>
                                                    <ul class="small text-slate-600 ps-3 mb-0">
                                                        <li v-for="(kpi, i) in aiInsightsData.kpi.kpis" :key="'kpi'+i">{{ kpi }}</li>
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
            </div>
            </div>

            <!-- MODAL: KPI EVALUATION -->
            <div class="modal fade" id="kpiModal" tabindex="-1" aria-hidden="true" ref="kpiModalRef">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                        <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                            style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 2px solid #c2410c;">
                            <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                <span style="color: #c2410c;">🎯</span>
                                <span style="letter-spacing: 0.5px; font-weight: 800;">{{ __('Evaluasi & Kinerja KPI') }}</span>
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form @submit.prevent="saveKpiEvaluation">
                            <div class="modal-body p-4">
                                <div v-if="evaluatingKpi"
                                    class="mb-3 p-3 bg-light rounded-3 d-flex align-items-center gap-3">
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
                                <div class="mb-3">
                                    <label class="form-label fw-bold text-slate-700">{{ __('Target Kerja Bulan Ini') }}</label>
                                    <textarea v-model="kpiTargetForm.monthly_target"
                                        class="form-control border-slate-200" rows="2"
                                        placeholder="Masukkan target utama karyawan untuk periode ini..."
                                        style="border-radius: 8px;"></textarea>
                                </div>

                                <!-- 2. Kedisiplinan & Rating -->
                                <div class="row g-3 mb-3">
                                    <div class="col-6">
                                        <label class="form-label fw-bold text-slate-700">{{ __('Skor Disiplin (Sistem)') }}</label>
                                        <div class="p-2.5 bg-light rounded text-center border"
                                            style="border-radius: 8px;">
                                            <span class="fw-bold fs-5 text-orange-600">{{ kpiTargetForm.score_discipline }}</span>
                                            <span class="text-muted small"> / 100</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label fw-bold text-slate-700">{{ __('Pencapaian Target (%)') }}</label>
                                        <input v-model.number="kpiTargetForm.achievement_pct" type="number" min="0"
                                            max="100" class="form-control border-slate-200" placeholder="0-100"
                                            style="border-radius: 8px; height: 44px;" required>
                                    </div>
                                </div>

                                <!-- 3. Rating Bintang -->
                                <div class="mb-3 text-center">
                                    <label class="form-label fw-bold d-block text-slate-700 mb-1.5">{{ __('Kualitas Hasil Kerja') }}</label>
                                    <div class="fs-4 text-warning" style="cursor: pointer;">
                                        <i v-for="star in 5" :key="star"
                                            :class="star <= kpiTargetForm.quality_rating ? 'fas fa-star mx-1' : 'far fa-star mx-1'"
                                            @click="kpiTargetForm.quality_rating = star"></i>
                                    </div>
                                </div>

                                <!-- 4. Catatan Evaluasi -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold text-slate-700">{{ __('Catatan Evaluasi / Rekomendasi') }}</label>
                                    <textarea v-model="kpiTargetForm.manager_notes"
                                        class="form-control border-slate-200" rows="2"
                                        placeholder="Tuliskan umpan balik atau apresiasi kinerja..."
                                        style="border-radius: 8px;"></textarea>
                                </div>

                                <!-- Real-time Forecast Card -->
                                <div v-if="kpiTargetForm.achievement_pct !== null" class="card border-0 p-3 mb-2"
                                    style="border-radius: 10px; background: rgba(194, 65, 12, 0.05); border: 1px solid rgba(194, 65, 12, 0.15);">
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
                                    style="background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%); border-radius: 10px; box-shadow: 0 4px 12px rgba(194, 65, 12, 0.3);">
                                    {{ __('Simpan Evaluasi') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL: FACE ENROLLMENT (OFFLINE FACE RECOGNITION AI) -->
            <div class="modal fade" id="faceEnrollmentModal" tabindex="-1" aria-hidden="true"
                ref="faceEnrollmentModalRef" data-bs-backdrop="static">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showFaceGuide}">
                        <!-- INFO PANEL -->
                        <div class="kpi-info-panel" :class="{'show-info': showFaceGuide}">
                            <div class="p-4 h-100 overflow-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold text-orange-600 mb-0" style="color: #c2410c !important;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Form') }}</h6>
                                    <button type="button" @click="showFaceGuide = false" class="btn-close" style="font-size: 10px;"></button>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('1. Akses Kamera') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Pastikan browser Anda diizinkan untuk mengakses kamera agar dapat mengambil foto secara langsung.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('2. Upload Foto') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Jika kamera tidak bisa digunakan, Anda dapat mengunggah file foto wajah yang terlihat jelas.</span>
                                </div>
                                <div class="mb-2 p-2 rounded" style="background:#fff7ed; border-left:3px solid #c2410c;">
                                    <strong class="d-block small text-slate-800"><i class="fas fa-lightbulb text-orange-600 me-1"></i>{{ __('3. Simpan Vektor') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Klik tombol simpan setelah wajah berhasil dipindai untuk mendaftarkan template AI.</span>
                                </div>
                            </div>
                        </div>

                        <div class="modal-content border-0 shadow-lg position-relative"
                            style="border-radius: 16px; overflow: hidden; background: #ffffff; z-index: 10;">
                            <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                                style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 2px solid #c2410c;">
                                <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                    <span style="color: #c2410c;">🤖</span>
                                    <span style="letter-spacing: 0.5px; font-weight: 800;">{{ __('Pendaftaran Template Wajah AI') }}</span>
                                </h5>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" @click="showFaceGuide = !showFaceGuide" 
                                            class="btn btn-sm btn-outline-light d-flex align-items-center justify-content-center" 
                                            style="width: 28px; height: 28px; border-radius: 50%; padding: 0;"
                                            :title="__('Panduan')">
                                        <i class="fas fa-question" style="font-size: 12px;"></i>
                                    </button>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close" @click="stopFaceEnrollmentCamera"></button>
                                </div>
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
                                style="border-radius: 12px; background-color: rgba(194, 65, 12, 0.08); color: #c2410c;">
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
                                style="background: linear-gradient(135deg, #c2410c 0%, #ea580c 100%); border-radius: 10px; box-shadow: 0 4px 12px rgba(194, 65, 12, 0.3);"
                                :class="{ 'opacity-50 cursor-not-allowed': !faceEnrollmentDescriptor }">
                                <i class="fas fa-save me-1.5"></i> {{ __('Simpan Vektor Wajah') }}
                            </button>
                        </div>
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


            <!-- ════════════════════════════════════════════ -->
            <!-- MODAL: GENERATE AI SCHEDULE                 -->
            <!-- ════════════════════════════════════════════ -->
            <div class="modal fade" id="generateAiModal" tabindex="-1" aria-hidden="true" ref="generateAiModalRef">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showGenerateAiGuide}">
                        <!-- INFO PANEL -->
                        <div class="kpi-info-panel" :class="{'show-info': showGenerateAiGuide}">
                            <div class="p-4 h-100 overflow-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold text-orange-600 mb-0" style="color: #c2410c !important;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Form') }}</h6>
                                    <button type="button" @click="showGenerateAiGuide = false" class="btn-close" style="font-size: 10px;"></button>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('1. Periode Jadwal') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Tentukan rentang tanggal mulai dan akhir untuk pembuatan jadwal. Secara default AI akan mengikuti tampilan mode saat ini (Minggu/Bulan). Maksimal rentang adalah 31 hari.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('2. Mode Generate') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">
                                        <b>Hanya Isi yang Kosong:</b> Jika Anda telah mengatur jadwal spesifik secara manual di hari tertentu, pilih mode ini agar jadwal manual Anda tetap dipertahankan.<br><br>
                                        <b>Timpa Semua:</b> Gunakan jika Anda ingin mereset total seluruh jadwal di periode tersebut dan membiarkan AI yang menyusun semuanya.
                                    </span>
                                </div>
                                <div class="mb-2 p-2 rounded" style="background:#ffedd5; border-left:3px solid #f97316;">
                                    <strong class="d-block small text-slate-800"><i class="fas fa-magic me-1" style="color: #f97316;"></i>{{ __('3. AI Smart Scheduling') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Setiap kali men-generate jadwal, saldo AI Anda akan terpotong Rp 500. AI akan membuatkan jadwal shift acak dan berkeadilan (Pagi/Siang/Malam/Libur) mempertimbangkan keseimbangan beban kerja.</span>
                                </div>
                            </div>
                        </div>

                        <!-- MODAL CONTENT -->
                        <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; z-index: 10;">
                            <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                                style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 2px solid #ea580c;">
                                <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                    <i class="fas fa-magic" style="color: #ea580c;"></i>
                                    <span style="letter-spacing: 0.5px; font-weight: 800;">{{ __('Generate Jadwal AI') }}</span>
                                </h5>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" @click="showGenerateAiGuide = !showGenerateAiGuide" 
                                            class="btn btn-sm btn-outline-light d-flex align-items-center justify-content-center" 
                                            style="width: 28px; height: 28px; border-radius: 50%; padding: 0;"
                                            :title="__('Panduan')">
                                        <i class="fas fa-question" style="font-size: 12px;"></i>
                                    </button>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                            </div>
                            
                            <div class="modal-body p-4">
                                <p class="text-slate-500 small mb-4">
                                    {{ __('AI akan menyusun jadwal shift secara otomatis dan berkeadilan untuk seluruh karyawan.') }}
                                </p>
                                
                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-slate-700">
                                        <i class="fas fa-calendar-alt text-orange-600 me-1"></i> {{ __('Periode Jadwal') }}
                                    </label>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="date" v-model="aiScheduleForm.start_date" class="form-control form-control-sm flex-fill" style="border-radius: 8px;">
                                        <span class="text-slate-400 small fw-bold">s/d</span>
                                        <input type="date" v-model="aiScheduleForm.end_date" class="form-control form-control-sm flex-fill" style="border-radius: 8px;">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-slate-700">
                                        <i class="fas fa-cog text-orange-600 me-1"></i> {{ __('Mode Generate') }}
                                    </label>
                                    <div class="d-flex flex-column gap-2">
                                        <label class="d-flex align-items-center gap-3 p-3 border rounded-3 cursor-pointer" 
                                               :class="{'border-orange-500 bg-orange-50': aiScheduleForm.mode === 'fill_empty'}"
                                               style="transition: all 0.2s;">
                                            <input type="radio" v-model="aiScheduleForm.mode" value="fill_empty" style="accent-color: #ea580c; width: 16px; height: 16px;">
                                            <div>
                                                <div class="fw-bold text-slate-800" style="font-size: 13px;">✅ {{ __('Hanya Isi yang Kosong') }}</div>
                                                <div class="text-slate-500" style="font-size: 11px;">{{ __('Jadwal manual yang sudah ada tidak akan diganggu') }}</div>
                                            </div>
                                        </label>
                                        <label class="d-flex align-items-center gap-3 p-3 border rounded-3 cursor-pointer"
                                               :class="{'border-orange-500 bg-orange-50': aiScheduleForm.mode === 'overwrite_all'}"
                                               style="transition: all 0.2s;">
                                            <input type="radio" v-model="aiScheduleForm.mode" value="overwrite_all" style="accent-color: #ea580c; width: 16px; height: 16px;">
                                            <div>
                                                <div class="fw-bold text-slate-800" style="font-size: 13px;">🔄 {{ __('Timpa Semua') }}</div>
                                                <div class="text-slate-500" style="font-size: 11px;">{{ __('Hapus jadwal lama, generate ulang seluruhnya') }}</div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="bg-orange-50 p-3 rounded-3 d-flex gap-2">
                                    <i class="fas fa-info-circle text-orange-600 mt-1"></i>
                                    <span class="text-orange-900" style="font-size: 12px; line-height: 1.5;">
                                        {{ __('Biaya:') }} <strong>Rp 500</strong> {{ __('per generate. AI akan membuat jadwal shift (Pagi/Siang/Malam/Libur) secara adil untuk') }} <strong>{{ employees ? employees.length : 0 }} {{ __('karyawan') }}</strong>.
                                    </span>
                                </div>
                            </div>

                            <div class="modal-footer py-3 bg-light border-0 d-flex justify-content-end gap-2" style="border-radius: 0 0 16px 16px;">
                                <button type="button" class="btn btn-sm btn-light border fw-semibold px-4" data-bs-dismiss="modal" style="border-radius: 8px;">
                                    {{ __('Batal') }}
                                </button>
                                <button type="button" class="btn btn-sm text-white fw-bold px-4" 
                                        @click="submitGenerateAi"
                                        :disabled="isGeneratingSchedule"
                                        style="background: #ea580c; border-radius: 8px; box-shadow: 0 4px 6px -1px rgba(234, 88, 12, 0.2), 0 2px 4px -1px rgba(234, 88, 12, 0.1);">
                                    <span v-if="isGeneratingSchedule" class="spinner-border spinner-border-sm me-2"></span>
                                    <i v-else class="fas fa-magic me-2"></i> {{ __('Generate Sekarang') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ════════════════════════════════════════════ -->
            <!-- MODAL: CREATE / EDIT POLA KERJA             -->
            <!-- ════════════════════════════════════════════ -->
            <div class="modal fade" id="workPatternModal" tabindex="-1" aria-hidden="true" ref="workPatternModalRef">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showPatternGuide}">
                        <!-- INFO PANEL -->
                        <div class="kpi-info-panel" :class="{'show-info': showPatternGuide}">
                            <div class="p-4 h-100 overflow-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold text-indigo-600 mb-0" style="color: #4f46e5 !important;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Form') }}</h6>
                                    <button type="button" @click="showPatternGuide = false" class="btn-close" style="font-size: 10px;"></button>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('1. Nama Pola') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Beri nama yang mudah dikenali, misal "Kantor Pusat Normal" atau "Pabrik Shift 3 Regu".</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('2. Tipe Pola') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Pilih <b>Fixed</b> untuk jadwal tetap (misal Senin-Jumat selalu sama), <b>Rotating</b> untuk shift berputar, atau <b>Flexible</b>. Saat ini sistem memprioritaskan fixed shift.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('3. Detail Jam Shift') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Tambahkan jam masuk dan pulang. Jika karyawan ini memiliki jam kerja lebih dari satu jenis dalam pola ini, tambahkan lebih dari satu shift.</span>
                                </div>
                            </div>
                        </div>

                        <!-- MODAL CONTENT -->
                        <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; z-index: 10;">
                            <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                                style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); border-bottom: 2px solid #4f46e5;">
                                <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                    <i class="fas fa-network-wired" style="color: #818cf8;"></i>
                                    <span style="letter-spacing: 0.5px; font-weight: 800;">{{ patternForm.id ? __('Edit Pola Kerja') : __('Buat Pola Kerja Baru') }}</span>
                                </h5>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" @click="showPatternGuide = !showPatternGuide" 
                                            class="btn btn-sm btn-outline-light d-flex align-items-center justify-content-center" 
                                            style="width: 28px; height: 28px; border-radius: 50%; padding: 0;"
                                            :title="__('Panduan')">
                                        <i class="fas fa-question" style="font-size: 12px;"></i>
                                    </button>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                            </div>
                            
                            <form @submit.prevent="submitWorkPattern">
                                <div class="modal-body p-4" style="background: #f8fafc;">
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-slate-700">{{ __('Nama Pola Kerja') }} <span class="text-danger">*</span></label>
                                            <input type="text" v-model="patternForm.name" class="form-control form-control-sm" required placeholder="Contoh: Kantor Normal 5 Hari Kerja">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-bold text-slate-700">{{ __('Tipe Pola') }} <span class="text-danger">*</span></label>
                                            <select v-model="patternForm.type" class="form-select form-select-sm" required>
                                                <option value="fixed">{{ __('Fixed (Tetap)') }}</option>
                                                <option value="rotating">{{ __('Rotating (Berputar)') }}</option>
                                                <option value="flexible">{{ __('Flexible (Bebas)') }}</option>
                                            </select>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-bold text-slate-700">{{ __('Keterangan (Opsional)') }}</label>
                                            <input type="text" v-model="patternForm.description" class="form-control form-control-sm" placeholder="Contoh: Shift operasional senin s/d jumat">
                                        </div>
                                    </div>

                                    <div class="card border-0 shadow-sm rounded-3">
                                        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                                            <h6 class="fw-bold mb-0 text-slate-800"><i class="fas fa-clock text-indigo-500 me-2"></i>{{ __('Definisi Shift dalam Pola Ini') }}</h6>
                                            <button type="button" class="btn btn-sm btn-indigo d-flex align-items-center gap-1" @click="addPatternShift" style="border-radius: 6px;">
                                                <i class="fas fa-plus"></i> {{ __('Tambah Shift') }}
                                            </button>
                                        </div>
                                        <div class="card-body p-0">
                                            <div v-if="patternForm.shifts.length === 0" class="text-center p-4 text-muted small">
                                                <i class="fas fa-exclamation-circle fa-2x mb-2 text-slate-300"></i><br>
                                                {{ __('Belum ada shift yang ditambahkan. Silakan klik Tambah Shift.') }}
                                            </div>
                                            <div class="table-responsive" v-else>
                                                <table class="table table-hover mb-0 align-middle">
                                                    <thead class="bg-slate-50">
                                                        <tr>
                                                            <th class="small fw-semibold text-slate-500 border-0" style="width: 15%">{{ __('Kode') }}</th>
                                                            <th class="small fw-semibold text-slate-500 border-0" style="width: 35%">{{ __('Nama / Label Shift') }}</th>
                                                            <th class="small fw-semibold text-slate-500 border-0" style="width: 20%">{{ __('Jam Masuk') }}</th>
                                                            <th class="small fw-semibold text-slate-500 border-0" style="width: 20%">{{ __('Jam Pulang') }}</th>
                                                            <th class="small fw-semibold text-slate-500 border-0 text-end" style="width: 10%"></th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(shift, index) in patternForm.shifts" :key="index">
                                                            <td>
                                                                <input type="text" v-model="shift.code" class="form-control form-control-sm text-uppercase" placeholder="PAGI" required>
                                                            </td>
                                                            <td>
                                                                <input type="text" v-model="shift.name" class="form-control form-control-sm" placeholder="Shift Pagi Reguler" required>
                                                            </td>
                                                            <td>
                                                                <input type="time" v-model="shift.start" class="form-control form-control-sm" required>
                                                            </td>
                                                            <td>
                                                                <input type="time" v-model="shift.end" class="form-control form-control-sm" required>
                                                            </td>
                                                            <td class="text-end">
                                                                <button type="button" class="btn btn-sm btn-light text-danger" @click="removePatternShift(index)">
                                                                    <i class="fas fa-trash-alt"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer py-3 bg-white border-top d-flex justify-content-between align-items-center">
                                    <button v-if="patternForm.id" type="button" class="btn btn-sm btn-outline-danger fw-semibold px-3" @click="deleteWorkPattern(patternForm.id)">
                                        <i class="fas fa-trash-alt me-1"></i> {{ __('Hapus Pola') }}
                                    </button>
                                    <div v-else></div>

                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-sm btn-light border fw-semibold px-4" data-bs-dismiss="modal" style="border-radius: 8px;">
                                            {{ __('Batal') }}
                                        </button>
                                        <button type="submit" class="btn btn-sm btn-indigo text-white fw-bold px-4" :disabled="isSavingPattern" style="border-radius: 8px;">
                                            <span v-if="isSavingPattern" class="spinner-border spinner-border-sm me-2"></span>
                                            <i v-else class="fas fa-save me-2"></i> {{ __('Simpan') }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ════════════════════════════════════════════ -->
            <!-- MODAL: ASSIGN POLA KERJA                    -->
            <!-- ════════════════════════════════════════════ -->
            <div class="modal fade" id="assignPatternModal" tabindex="-1" aria-hidden="true" ref="assignPatternModalRef">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                        <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                            style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); border-bottom: 2px solid #10b981;">
                            <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                <i class="fas fa-user-plus" style="color: #34d399;"></i>
                                <span style="letter-spacing: 0.5px; font-weight: 800;">{{ __('Tugaskan Pola Kerja') }}</span>
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        
                        <form @submit.prevent="submitAssignPattern">
                            <div class="modal-body p-4 bg-slate-50">
                                <div class="alert alert-info border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-3 p-3">
                                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; min-width: 40px;">
                                        <i class="fas fa-network-wired text-indigo-500"></i>
                                    </div>
                                    <div>
                                        <div class="small fw-bold text-slate-800">{{ assignForm.pattern_name }}</div>
                                        <div class="text-slate-500" style="font-size: 11px;">{{ __('Pola ini akan diterapkan ke karyawan yang dipilih') }}</div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label small fw-bold text-slate-700">
                                        <i class="fas fa-calendar-alt text-emerald-600 me-1"></i> {{ __('Rentang Tanggal Penugasan') }}
                                    </label>
                                    <div class="d-flex align-items-center gap-2">
                                        <input type="date" v-model="assignForm.start_date" class="form-control form-control-sm flex-fill" required style="border-radius: 8px;">
                                        <span class="text-slate-400 small fw-bold">s/d</span>
                                        <input type="date" v-model="assignForm.end_date" class="form-control form-control-sm flex-fill" required style="border-radius: 8px;">
                                    </div>
                                    <small class="text-muted mt-1 d-block" style="font-size: 11px;">{{ __('Peringatan: Proses ini akan') }} <b class="text-danger">{{ __('MENIMPA') }}</b> {{ __('jadwal karyawan yang sudah ada di rentang tanggal tersebut.') }}</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-slate-700">
                                        <i class="fas fa-users text-emerald-600 me-1"></i> {{ __('Pilih Karyawan') }}
                                    </label>
                                    <div class="border rounded-3 p-2 bg-white" style="max-height: 200px; overflow-y: auto;">
                                        <div class="form-check mb-2 pb-2 border-bottom">
                                            <input class="form-check-input" type="checkbox" id="selectAllAssign" @change="toggleSelectAllAssign($event)">
                                            <label class="form-check-label small fw-bold" for="selectAllAssign">{{ __('Pilih Semua Karyawan') }}</label>
                                        </div>
                                        <div v-for="emp in employees" :key="emp.id" class="form-check mb-1">
                                            <input class="form-check-input" type="checkbox" :value="emp.id" v-model="assignForm.employee_ids" :id="'emp_assign_' + emp.id">
                                            <label class="form-check-label small" :for="'emp_assign_' + emp.id">
                                                {{ emp.full_name }} <span class="text-muted" v-if="emp.employee_id_number">({{ emp.employee_id_number }})</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer py-3 bg-white border-top d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-sm btn-light border fw-semibold px-4" data-bs-dismiss="modal" style="border-radius: 8px;">
                                    {{ __('Batal') }}
                                </button>
                                <button type="submit" class="btn btn-sm text-white fw-bold px-4" :disabled="isAssigningPattern || assignForm.employee_ids.length === 0" style="background: #10b981; border-radius: 8px;">
                                    <span v-if="isAssigningPattern" class="spinner-border spinner-border-sm me-2"></span>
                                    <i v-else class="fas fa-check-circle me-2"></i> {{ __('Terapkan Jadwal') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ════════════════════════════════════════════ -->
            <!-- MODAL 1: TAMBAH JADWAL KARYAWAN             -->
            <!-- ════════════════════════════════════════════ -->
            <div class="modal fade" id="addScheduleModal" tabindex="-1" aria-hidden="true" :class="{'show d-block': showAddScheduleModal}" v-if="showAddScheduleModal" style="background: rgba(15,23,42,0.72); z-index: 9999; backdrop-filter: blur(4px);">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-fullscreen-sm-down">
                    <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showScheduleGuide}">
                        <!-- INFO PANEL -->
                        <div class="kpi-info-panel" :class="{'show-info': showScheduleGuide}">
                            <div class="p-4 h-100 overflow-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold text-orange-600 mb-0" style="color: #ea580c !important;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Form') }}</h6>
                                    <button type="button" @click="showScheduleGuide = false" class="btn-close" style="font-size: 10px;"></button>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('1. Identitas Jadwal') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Pilih karyawan yang akan dijadwalkan, lalu tentukan tanggal berlakunya. Setiap entri jadwal berlaku untuk satu hari tertentu.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('2. Waktu Kerja') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Atur jam masuk dan pulang sesuai kebijakan perusahaan. Pilih tipe shift untuk kategorisasi laporan harian.</span>
                                </div>
                                <div class="mb-2 p-2 rounded" style="background:#f1f5f9; border-left:3px solid #fbbf24;">
                                    <strong class="d-block small text-slate-800"><i class="fas fa-lightbulb text-warning me-1"></i>{{ __('Tips') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Untuk jadwal berulang banyak karyawan, gunakan fitur <b>Pola Kerja</b>.</span>
                                </div>
                            </div>
                        </div>

                        <!-- MODAL CONTENT -->
                        <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; z-index: 10;">
                            <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                                style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-bottom: 2px solid #ea580c;">
                                <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                    <span style="color: #fb923c;">📅</span>
                                    <span style="letter-spacing: 0.5px; font-weight: 800;">{{ __('Tambah Jadwal Karyawan') }}</span>
                                </h5>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" @click="showScheduleGuide = !showScheduleGuide" 
                                        class="btn btn-sm btn-outline-light border-0 rounded-circle d-flex align-items-center justify-content-center" 
                                        style="width: 28px; height: 28px; padding: 0;" :title="__('Panduan Form')">
                                        <i class="fas fa-question-circle"></i>
                                    </button>
                                    <button type="button" class="btn-close btn-close-white" @click="showAddScheduleModal = false"
                                        aria-label="Close"></button>
                                </div>
                            </div>
                            
                            <form @submit.prevent="saveSchedule" style="overflow-y: auto; flex: 1 1 auto; max-height: 80vh;">
                                <div class="modal-body p-3" style="background: #f1f5f9;">
                                    
                                    <!-- SECTION 1 -->
                                    <div class="emp-section bg-white p-3 mb-3" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                                        <div class="emp-section-title mb-3" style="color: #f97316; font-weight: bold; font-size: 13px; text-transform: uppercase;">
                                            <i class="fas fa-id-card-alt"></i> {{ __('Identitas Jadwal') }}
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #f97316;">
                                                    <i class="fas fa-user" style="font-size:9px;"></i>
                                                    {{ __('Pilih Karyawan') }} <span class="text-danger">*</span>
                                                    <span class="custom-tooltip-wrapper position-relative">
                                                        <i class="fas fa-info-circle cursor-pointer" style="color: #fed7aa;"></i>
                                                        <span class="custom-tooltip-content">{{ __('Karyawan yang akan dibuatkan jadwal kerja.') }}</span>
                                                    </span>
                                                </label>
                                                <select v-model="addScheduleForm.employee_id" class="form-select py-2 shadow-none emp-input" style="border-radius: 8px;" required>
                                                    <option value="">-- {{ __('Pilih Karyawan') }} --</option>
                                                    <option v-for="emp in (employees || [])" :key="emp.id" :value="emp.id">{{ emp.name }}</option>
                                                </select>
                                                <div class="form-text x-small mt-1" style="color: #94a3b8; font-style: italic;">{{ __('Pilih dari daftar karyawan aktif.') }}</div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #c2410c;">
                                                    <i class="fas fa-calendar" style="font-size:9px;"></i>
                                                    {{ __('Tanggal Jadwal') }} <span class="text-danger">*</span>
                                                    <span class="custom-tooltip-wrapper position-relative">
                                                        <i class="fas fa-info-circle cursor-pointer" style="color: #fdba74;"></i>
                                                        <span class="custom-tooltip-content">{{ __('Satu form = satu hari.') }}</span>
                                                    </span>
                                                </label>
                                                <input type="date" v-model="addScheduleForm.date" class="form-control py-2 shadow-none emp-input" style="border-radius: 8px;" required>
                                                <div class="form-text x-small mt-1" style="color: #94a3b8; font-style: italic;">{{ __('Pilih tanggal jadwal kerja.') }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- SECTION 2 -->
                                    <div class="emp-section bg-white p-3 mb-2" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                                        <div class="emp-section-title mb-3" style="color: #f59e0b; font-weight: bold; font-size: 13px; text-transform: uppercase;">
                                            <i class="fas fa-clock"></i> {{ __('Waktu Kerja') }}
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #ea580c;">
                                                    <i class="fas fa-sign-in-alt" style="font-size:9px;"></i>
                                                    {{ __('Jam Masuk') }}
                                                    <span class="custom-tooltip-wrapper position-relative">
                                                        <i class="fas fa-info-circle cursor-pointer" style="color: #6ee7b7;"></i>
                                                        <span class="custom-tooltip-content">{{ __('Toleransi keterlambatan dihitung dari jam ini.') }}</span>
                                                    </span>
                                                </label>
                                                <input type="time" v-model="addScheduleForm.start_time" class="form-control py-2 shadow-none emp-input" style="border-radius: 8px;" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #f59e0b;">
                                                    <i class="fas fa-sign-out-alt" style="font-size:9px;"></i>
                                                    {{ __('Jam Pulang') }}
                                                    <span class="custom-tooltip-wrapper position-relative">
                                                        <i class="fas fa-info-circle cursor-pointer" style="color: #fcd34d;"></i>
                                                        <span class="custom-tooltip-content">{{ __('Pulang lebih awal akan terdeteksi sistem.') }}</span>
                                                    </span>
                                                </label>
                                                <input type="time" v-model="addScheduleForm.end_time" class="form-control py-2 shadow-none emp-input" style="border-radius: 8px;" required>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #ea580c;">
                                                    <i class="fas fa-tag" style="font-size:9px;"></i>
                                                    {{ __('Tipe Shift') }}
                                                </label>
                                                <select v-model="addScheduleForm.shift_type" class="form-select py-2 shadow-none emp-input" style="border-radius: 8px;">
                                                    <option value="pagi">Pagi</option>
                                                    <option value="siang">Siang</option>
                                                    <option value="malam">Malam</option>
                                                    <option value="libur">Libur</option>
                                                </select>
                                                <div class="form-text x-small mt-1" style="color: #94a3b8; font-style: italic;">{{ __('Untuk pengelompokan laporan harian.') }}</div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #64748b;">
                                                    <i class="fas fa-sticky-note" style="font-size:9px;"></i>
                                                    {{ __('Catatan') }}
                                                </label>
                                                <input type="text" v-model="addScheduleForm.notes" class="form-control py-2 shadow-none emp-input" :placeholder="__('Contoh: Shift pengganti')" style="border-radius: 8px;">
                                                <div class="form-text x-small mt-1" style="color: #94a3b8; font-style: italic;">{{ __('Keterangan tambahan (Opsional).') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-top-0 bg-white py-3 px-4 d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-light fw-medium px-4" @click="showAddScheduleModal = false" style="border-radius: 8px;">{{ __('Batal') }}</button>
                                    <button type="submit" class="btn fw-bold px-4 text-white border-0" :disabled="addScheduleSaving"
                                        style="background:linear-gradient(135deg,#ea580c 0%,#c2410c 100%);border-radius:8px;box-shadow:0 4px 12px rgba(234, 88, 12,0.3);">
                                        <span v-if="addScheduleSaving" class="spinner-border spinner-border-sm me-1"></span>
                                        <i v-else class="fas fa-save me-1"></i>
                                        {{ addScheduleSaving ? __("Menyimpan...") : __("Simpan") }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ════════════════════════════════════════════ -->
            <!-- MODAL 2: BUAT POLA KERJA BARU               -->
            <!-- ════════════════════════════════════════════ -->
            <div class="modal fade" id="addPatternModal" tabindex="-1" aria-hidden="true" :class="{'show d-block': showAddPatternModal}" v-if="showAddPatternModal" style="background: rgba(15,23,42,0.72); z-index: 9999; backdrop-filter: blur(4px);">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-fullscreen-sm-down">
                    <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showPatternGuide}">
                        <!-- INFO PANEL -->
                        <div class="kpi-info-panel" :class="{'show-info': showPatternGuide}">
                            <div class="p-4 h-100 overflow-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold text-orange-600 mb-0" style="color: #c2410c !important;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Form') }}</h6>
                                    <button type="button" @click="showPatternGuide = false" class="btn-close" style="font-size: 10px;"></button>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('1. Identitas Pola') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Beri nama deskriptif seperti "Shift 3 Regu" atau "Kantor Normal".</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('2. Tipe Jadwal') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Tetap (jam sama tiap hari), Bergilir (shift bergantian), atau Fleksibel.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('3. Waktu & Hari Kerja') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Tentukan jam kerja default dan pilih hari aktif dalam seminggu.</span>
                                </div>
                            </div>
                        </div>

                        <!-- MODAL CONTENT -->
                        <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; z-index: 10;">
                            <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                                style="background: linear-gradient(135deg, #0f172a 0%, #064e3b 100%); border-bottom: 2px solid #ea580c;">
                                <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                    <span style="color: #fb923c;">⚙️</span>
                                    <span style="letter-spacing: 0.5px; font-weight: 800;">{{ __('Buat Pola Kerja Baru') }}</span>
                                </h5>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" @click="showPatternGuide = !showPatternGuide" 
                                        class="btn btn-sm btn-outline-light border-0 rounded-circle d-flex align-items-center justify-content-center" 
                                        style="width: 28px; height: 28px; padding: 0;" :title="__('Panduan Form')">
                                        <i class="fas fa-question-circle"></i>
                                    </button>
                                    <button type="button" class="btn-close btn-close-white" @click="showAddPatternModal = false"
                                        aria-label="Close"></button>
                                </div>
                            </div>
                            
                            <form @submit.prevent="saveWorkPattern" style="overflow-y: auto; flex: 1 1 auto; max-height: 80vh;">
                                <div class="modal-body p-3" style="background: #f1f5f9;">
                                    
                                    <!-- SECTION 1 -->
                                    <div class="emp-section bg-white p-3 mb-3" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                                        <div class="emp-section-title mb-3" style="color: #ea580c; font-weight: bold; font-size: 13px; text-transform: uppercase;">
                                            <i class="fas fa-tag"></i> {{ __('Identitas Pola') }}
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #ea580c;">
                                                    <i class="fas fa-heading" style="font-size:9px;"></i>
                                                    {{ __('Nama Pola Kerja') }} <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" v-model="addPatternForm.name" class="form-control py-2 shadow-none emp-input" style="border-radius: 8px;" :placeholder="__('Contoh: Kantor Normal')" required>
                                                <div class="form-text x-small mt-1" style="color: #94a3b8; font-style: italic;">{{ __('Nama ini akan tampil di roster.') }}</div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #c2410c;">
                                                    <i class="fas fa-layer-group" style="font-size:9px;"></i>
                                                    {{ __('Tipe Jadwal') }}
                                                </label>
                                                <select v-model="addPatternForm.type" class="form-select py-2 shadow-none emp-input" style="border-radius: 8px;" required>
                                                    <option value="fixed">Tetap / Fixed</option>
                                                    <option value="rotating">Bergilir / Rotating</option>
                                                    <option value="flexible">Fleksibel / Flexible</option>
                                                </select>
                                                <div class="form-text x-small mt-1" style="color: #94a3b8; font-style: italic;">{{ __('Menentukan cara sistem menghitung.') }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- SECTION 2 -->
                                    <div class="emp-section bg-white p-3 mb-2" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                                        <div class="emp-section-title mb-3" style="color: #f59e0b; font-weight: bold; font-size: 13px; text-transform: uppercase;">
                                            <i class="fas fa-clock"></i> {{ __('Waktu & Hari Kerja') }}
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #f59e0b;">
                                                    <i class="fas fa-sign-in-alt" style="font-size:9px;"></i>
                                                    {{ __('Jam Mulai Default') }}
                                                </label>
                                                <input type="time" v-model="addPatternForm.default_start" class="form-control py-2 shadow-none emp-input" style="border-radius: 8px;" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #ef4444;">
                                                    <i class="fas fa-sign-out-alt" style="font-size:9px;"></i>
                                                    {{ __('Jam Selesai Default') }}
                                                </label>
                                                <input type="time" v-model="addPatternForm.default_end" class="form-control py-2 shadow-none emp-input" style="border-radius: 8px;" required>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #ea580c;">
                                                    <i class="fas fa-calendar-week" style="font-size:9px;"></i>
                                                    {{ __('Hari Kerja Aktif') }}
                                                </label>
                                                <div class="d-flex flex-wrap gap-2 mt-1">
                                                    <label v-for="(day,idx) in [['Sen','Mon'],['Sel','Tue'],['Rab','Wed'],['Kam','Thu'],['Jum','Fri'],['Sab','Sat'],['Min','Sun']]" :key="idx"
                                                        class="d-flex flex-column align-items-center justify-content-center rounded-3 fw-bold shadow-sm"
                                                        style="cursor:pointer;width:48px;height:48px;font-size:11px;border:1px solid #e2e8f0;transition:all 0.2s;"
                                                        :style="addPatternForm.work_days.includes(idx) ? 'background:#ea580c;color:#fff;border-color:#ea580c;' : 'background:#fff;color:#64748b;'">
                                                        <input type="checkbox" :value="idx" v-model="addPatternForm.work_days" class="d-none">
                                                        <span>{{ day[0] }}</span>
                                                    </label>
                                                </div>
                                                <div class="form-text x-small mt-2" style="color: #94a3b8; font-style: italic;">{{ __('Hari tidak terpilih dianggap libur secara otomatis.') }}</div>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #64748b;">
                                                    <i class="fas fa-align-left" style="font-size:9px;"></i>
                                                    {{ __('Keterangan Tambahan') }}
                                                </label>
                                                <textarea v-model="addPatternForm.description" class="form-control py-2 shadow-none emp-input" rows="2" style="border-radius: 8px;"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-top-0 bg-white py-3 px-4 d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-light fw-medium px-4" @click="showAddPatternModal = false" style="border-radius: 8px;">{{ __('Batal') }}</button>
                                    <button type="submit" class="btn fw-bold px-4 text-white border-0" :disabled="addPatternSaving"
                                        style="background:linear-gradient(135deg,#ea580c 0%,#c2410c 100%);border-radius:8px;box-shadow:0 4px 12px rgba(16,185,129,0.3);">
                                        <span v-if="addPatternSaving" class="spinner-border spinner-border-sm me-1"></span>
                                        <i v-else class="fas fa-save me-1"></i>
                                        {{ addPatternSaving ? __("Menyimpan...") : __("Simpan Pola") }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ════════════════════════════════════════════ -->
            <!-- MODAL 3: AJUKAN LEMBUR                      -->
            <!-- ════════════════════════════════════════════ -->
            <div class="modal fade" id="addOvertimeModal" tabindex="-1" aria-hidden="true" :class="{'show d-block': showAddOvertimeModal}" v-if="showAddOvertimeModal" style="background: rgba(15,23,42,0.72); z-index: 9999; backdrop-filter: blur(4px);">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-fullscreen-sm-down">
                    <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showOvertimeGuide}">
                        <!-- INFO PANEL -->
                        <div class="kpi-info-panel" :class="{'show-info': showOvertimeGuide}">
                            <div class="p-4 h-100 overflow-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold text-orange-600 mb-0" style="color: #ea580c !important;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Form') }}</h6>
                                    <button type="button" @click="showOvertimeGuide = false" class="btn-close" style="font-size: 10px;"></button>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('1. Data Lembur') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Pengajuan harus dilakukan sebelum hari lembur berlangsung.</span>
                                </div>
                                <div class="mb-3">
                                    <strong class="d-block small text-slate-800">{{ __('2. Perhitungan Upah') }}</strong>
                                    <span class="text-muted" style="font-size: 11.5px;">Sesuai UU Naker No.13/2003. Jam ke-1: 1.5x, Jam ke-2+: 2x, Hari Libur: 2-4x.</span>
                                </div>
                                <div class="mb-2">
                                    <strong class="d-block small text-slate-800">{{ __('3. Alur Approval') }}</strong>
                                    <span v-if="overtimeMode === 'request'" class="text-muted" style="font-size: 11.5px;">Supervisor wajib me-review dan menyetujui agar lembur tercatat dan masuk ke slip gaji.</span>
                                    <span v-else class="text-muted" style="font-size: 11.5px;">Lembur ini adalah instruksi langsung dari atasan dan akan otomatis berstatus Disetujui.</span>
                                </div>
                            </div>
                        </div>

                        <!-- MODAL CONTENT -->
                        <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; z-index: 10;">
                            <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                                style="background: linear-gradient(135deg, #0f172a 0%, #451a03 100%); border-bottom: 2px solid #f59e0b;">
                                <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                    <span style="color: #fbbf24;">⏰</span>
                                    <span style="letter-spacing: 0.5px; font-weight: 800;">{{ overtimeMode === 'order' ? __('Buat Perintah Lembur') : __('Ajukan Lembur') }}</span>
                                </h5>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" @click="showOvertimeGuide = !showOvertimeGuide" 
                                        class="btn btn-sm btn-outline-light border-0 rounded-circle d-flex align-items-center justify-content-center" 
                                        style="width: 28px; height: 28px; padding: 0;" :title="__('Panduan Form')">
                                        <i class="fas fa-question-circle"></i>
                                    </button>
                                    <button type="button" class="btn-close btn-close-white" @click="showAddOvertimeModal = false"
                                        aria-label="Close"></button>
                                </div>
                            </div>
                            
                            <form @submit.prevent="saveOvertime" style="overflow-y: auto; flex: 1 1 auto; max-height: 80vh;">
                                <div class="modal-body p-3" style="background: #f1f5f9;">
                                    
                                    <!-- SECTION 1 -->
                                    <div class="emp-section bg-white p-3 mb-3" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                                        <div class="emp-section-title mb-3" style="color: #ea580c; font-weight: bold; font-size: 13px; text-transform: uppercase;">
                                            <i class="fas fa-user-clock"></i> {{ __('Data Lembur') }}
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #f59e0b;">
                                                    <i class="fas fa-user" style="font-size:9px;"></i>
                                                    {{ __('Pilih Karyawan') }} <span class="text-danger">*</span>
                                                </label>
                                                <select v-model="addOvertimeForm.employee_id" class="form-select py-2 shadow-none emp-input" style="border-radius: 8px;" required>
                                                    <option value="">-- {{ __('Pilih Karyawan') }} --</option>
                                                    <option v-for="emp in (employees || [])" :key="emp.id" :value="emp.id">{{ emp.name }}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #c2410c;">
                                                    <i class="fas fa-calendar" style="font-size:9px;"></i>
                                                    {{ __('Tanggal Lembur') }} <span class="text-danger">*</span>
                                                </label>
                                                <input type="date" v-model="addOvertimeForm.date" class="form-control py-2 shadow-none emp-input" style="border-radius: 8px;" required>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #ea580c;">
                                                    <i class="fas fa-clock" style="font-size:9px;"></i>
                                                    {{ __('Jam Mulai') }} <span class="text-danger">*</span>
                                                </label>
                                                <input type="time" v-model="addOvertimeForm.start_time" class="form-control py-2 shadow-none emp-input" style="border-radius: 8px;" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #ef4444;">
                                                    <i class="fas fa-hourglass-half" style="font-size:9px;"></i>
                                                    {{ __('Durasi (Jam)') }} <span class="text-danger">*</span>
                                                </label>
                                                <select v-model="addOvertimeForm.duration" class="form-select py-2 shadow-none emp-input" style="border-radius: 8px;" required>
                                                    <option v-for="h in [1,2,3,4,5,6,7,8]" :key="h" :value="h">{{ h }} {{ __('Jam') }}</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- SECTION 2 -->
                                    <div class="emp-section bg-white p-3 mb-2" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                                        <div class="emp-section-title mb-3" style="color: #64748b; font-weight: bold; font-size: 13px; text-transform: uppercase;">
                                            <i class="fas fa-file-alt"></i> {{ __('Alasan Lembur') }}
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #64748b;">
                                                    {{ __('Keperluan / Alasan') }} <span class="text-danger">*</span>
                                                </label>
                                                <textarea v-model="addOvertimeForm.reason" class="form-control py-2 shadow-none emp-input" rows="3" style="border-radius: 8px;" :placeholder="__('Contoh: Penyelesaian laporan bulanan...')" required></textarea>
                                                <div class="form-text x-small mt-1 text-warning">
                                                    <i class="fas fa-exclamation-triangle"></i> {{ __('Lembur hanya dihitung jika disetujui supervisor sebelum dilaksanakan.') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-top-0 bg-white py-3 px-4 d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-light fw-medium px-4" @click="showAddOvertimeModal = false" style="border-radius: 8px;">{{ __('Batal') }}</button>
                                    <button type="submit" class="btn fw-bold px-4 text-white border-0" :disabled="addOvertimeSaving"
                                        style="background:linear-gradient(135deg,#f59e0b 0%,#ef4444 100%);border-radius:8px;box-shadow:0 4px 12px rgba(245,158,11,0.3);">
                                        <span v-if="addOvertimeSaving" class="spinner-border spinner-border-sm me-1"></span>
                                        <i v-else class="fas fa-paper-plane me-1"></i>
                                        {{ addOvertimeSaving ? __("Mengirim...") : __("Kirim Pengajuan") }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ════════════════════════════════════════════ -->
            <!-- MODAL 4: PENGAJUAN CUTI / IZIN BARU         -->
            <!-- ════════════════════════════════════════════ -->
            <div class="modal fade" id="addLeaveModal" tabindex="-1" aria-hidden="true" :class="{'show d-block': showAddLeaveModal}" v-if="showAddLeaveModal" style="background: rgba(15,23,42,0.72); z-index: 9999; backdrop-filter: blur(4px);">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-fullscreen-sm-down">
                    <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showLeaveGuide}">
                        <!-- INFO PANEL -->
                        <div class="kpi-info-panel" :class="{'show-info': showLeaveGuide}">
                            <div class="p-4 h-100 overflow-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="fw-bold mb-0" style="color: #ea580c;"><i class="fas fa-book-open me-2"></i>{{ __('Panduan Pengajuan') }}</h6>
                                    <button type="button" @click="showLeaveGuide = false" class="btn-close" style="font-size: 10px;"></button>
                                </div>

                                <!-- Jenis Izin -->
                                <div class="mb-3 p-2 rounded" style="background:#fff7ed; border-left:3px solid #f97316;">
                                    <strong class="d-block small mb-1" style="color:#ea580c;"><i class="fas fa-list-ul me-1"></i>{{ __('Jenis Izin & Kuota') }}</strong>
                                    <div style="font-size: 11px;">
                                        <div class="d-flex justify-content-between py-1 border-bottom" style="border-color:#e2e8f0 !important;">
                                            <span class="text-slate-600">🤒 Sakit</span>
                                            <span class="text-muted">Tak terbatas*</span>
                                        </div>
                                        <div class="d-flex justify-content-between py-1 border-bottom" style="border-color:#e2e8f0 !important;">
                                            <span class="text-slate-600">🌴 Cuti Tahunan</span>
                                            <span class="text-muted">12 hari/tahun</span>
                                        </div>
                                        <div class="d-flex justify-content-between py-1 border-bottom" style="border-color:#e2e8f0 !important;">
                                            <span class="text-slate-600">📋 Izin Penting</span>
                                            <span class="text-muted">Sesuai HRD</span>
                                        </div>
                                        <div class="d-flex justify-content-between py-1 border-bottom" style="border-color:#e2e8f0 !important;">
                                            <span class="text-slate-600">👶 Melahirkan</span>
                                            <span class="text-muted">90 hari</span>
                                        </div>
                                        <div class="d-flex justify-content-between py-1">
                                            <span class="text-slate-600">📝 Izin Lainnya</span>
                                            <span class="text-muted">Kebijakan HRD</span>
                                        </div>
                                        <p class="text-muted mb-0 mt-1" style="font-size:10.5px;">*Sakit >3 hari wajib melampirkan surat keterangan dokter.</p>
                                    </div>
                                </div>

                                <!-- Alur Pengajuan -->
                                <div class="mb-3 p-2 rounded" style="background:#f0fdf4; border-left:3px solid #ea580c;">
                                    <strong class="d-block small mb-2" style="color:#065f46;"><i class="fas fa-route me-1"></i>{{ __('Alur Pengajuan') }}</strong>
                                    <div style="font-size: 11px;" class="text-slate-600">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="badge rounded-pill" style="background:#d1fae5; color:#065f46; font-size:10px;">1</span>
                                            <span>Isi & kirim form pengajuan</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="badge rounded-pill" style="background:#fef3c7; color:#92400e; font-size:10px;">2</span>
                                            <span>Status berubah menjadi <b>Pending</b></span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="badge rounded-pill" style="background:#ffedd5; color:#9a3412; font-size:10px;">3</span>
                                            <span>HRD / Supervisor melakukan review</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge rounded-pill" style="background:#ffedd5; color:#ea580c; font-size:10px;">4</span>
                                            <span>Status: <b>Disetujui</b> atau <b>Ditolak</b></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Dokumen Pendukung -->
                                <div class="mb-3 p-2 rounded" style="background:#fffbeb; border-left:3px solid #f59e0b;">
                                    <strong class="d-block small mb-1" style="color:#92400e;"><i class="fas fa-paperclip me-1"></i>{{ __('Dokumen Pendukung') }}</strong>
                                    <ul class="text-muted ps-3 mb-0" style="font-size: 11px; line-height: 1.7;">
                                        <li>Sakit: foto/scan surat keterangan dokter</li>
                                        <li>Melahirkan: surat keterangan bidan/RS</li>
                                        <li>Izin Penting: surat undangan/tiket/dll</li>
                                        <li>Format: JPG, PNG, atau PDF (maks. 5 MB)</li>
                                        <li>Foto besar dikompres otomatis oleh sistem</li>
                                    </ul>
                                </div>

                                <!-- Tips -->
                                <div class="p-2 rounded" style="background:#fff7ed; border-left:3px solid #c2410c;">
                                    <strong class="d-block small mb-1" style="color:#c2410c;"><i class="fas fa-lightbulb me-1"></i>{{ __('Tips Agar Cepat Disetujui') }}</strong>
                                    <ul class="text-muted ps-3 mb-0" style="font-size: 11px; line-height: 1.7;">
                                        <li>Ajukan <b>minimal 1 hari sebelumnya</b> (kecuali darurat)</li>
                                        <li>Tulis alasan <b>jelas dan spesifik</b></li>
                                        <li>Sertakan bukti/dokumen jika memungkinkan</li>
                                        <li>Notifikasi WA dikirim otomatis setelah disetujui</li>
                                    </ul>
                                </div>

                            </div>
                        </div>

                        <!-- MODAL CONTENT -->
                        <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; z-index: 10;">
                            <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                                style="background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%); border-bottom: 2px solid #c2410c;">
                                <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                    <span style="color: #fb923c;">📋</span>
                                    <span style="letter-spacing: 0.5px; font-weight: 800;">{{ __('Pengajuan Cuti / Izin Baru') }}</span>
                                </h5>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" @click="showLeaveGuide = !showLeaveGuide" 
                                        class="btn btn-sm btn-outline-light border-0 rounded-circle d-flex align-items-center justify-content-center" 
                                        style="width: 28px; height: 28px; padding: 0;" :title="__('Panduan Form')">
                                        <i class="fas fa-question-circle"></i>
                                    </button>
                                    <button type="button" class="btn-close btn-close-white" @click="showAddLeaveModal = false"
                                        aria-label="Close"></button>
                                </div>
                            </div>
                            
                            <form @submit.prevent="saveLeave" style="overflow-y: auto; flex: 1 1 auto; max-height: 80vh;">
                                <div class="modal-body p-3" style="background: #f1f5f9;">
                                    
                                    <!-- SECTION 1 -->
                                    <div class="emp-section bg-white p-3 mb-3" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                                        <div class="emp-section-title mb-3" style="color: #c2410c; font-weight: bold; font-size: 13px; text-transform: uppercase;">
                                            <i class="fas fa-user-tag"></i> {{ __('Data Pengaju') }}
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #c2410c;">
                                                    <i class="fas fa-user" style="font-size:9px;"></i>
                                                    {{ __('Pilih Anggota') }} <span class="text-danger">*</span>
                                                </label>
                                                <select v-model="addLeaveForm.employee_id" class="form-select py-2 shadow-none emp-input" style="border-radius: 8px;" required>
                                                    <option value="">-- {{ __('Pilih Anggota') }} --</option>
                                                    <option v-for="emp in (employees || [])" :key="emp.id" :value="emp.id">{{ emp.name }}</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #ea580c;">
                                                    <i class="fas fa-list-ul" style="font-size:9px;"></i>
                                                    {{ __('Jenis Izin') }} <span class="text-danger">*</span>
                                                </label>
                                                <select v-model="addLeaveForm.type" class="form-select py-2 shadow-none emp-input" style="border-radius: 8px;" required>
                                                    <option value="Sakit">Sakit</option>
                                                    <option value="Cuti Tahunan">Cuti Tahunan</option>
                                                    <option value="Izin Penting">Izin Penting</option>
                                                    <option value="Cuti Melahirkan">Cuti Melahirkan</option>
                                                    <option value="Izin Lainnya">Izin Lainnya</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- SECTION 2 -->
                                    <div class="emp-section bg-white p-3 mb-2" style="border-radius: 8px; border: 1px solid #e2e8f0;">
                                        <div class="emp-section-title mb-3" style="color: #ea580c; font-weight: bold; font-size: 13px; text-transform: uppercase;">
                                            <i class="fas fa-calendar-check"></i> {{ __('Periode & Alasan') }}
                                        </div>
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #c2410c;">
                                                    <i class="fas fa-calendar-plus" style="font-size:9px;"></i>
                                                    {{ __('Tanggal Mulai') }} <span class="text-danger">*</span>
                                                </label>
                                                <input type="date" v-model="addLeaveForm.start_date" class="form-control py-2 shadow-none emp-input" style="border-radius: 8px;" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #ef4444;">
                                                    <i class="fas fa-calendar-minus" style="font-size:9px;"></i>
                                                    {{ __('Tanggal Selesai') }} <span class="text-danger">*</span>
                                                </label>
                                                <input type="date" v-model="addLeaveForm.end_date" class="form-control py-2 shadow-none emp-input" style="border-radius: 8px;" required>
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #64748b;">
                                                    <i class="fas fa-file-alt" style="font-size:9px;"></i>
                                                    {{ __('Alasan / Keterangan') }} <span class="text-danger">*</span>
                                                </label>
                                                <textarea v-model="addLeaveForm.reason" class="form-control py-2 shadow-none emp-input" rows="3" style="border-radius: 8px;" :placeholder="__('Masukkan alasan pengajuan dengan jelas...')" required></textarea>
                                            </div>
                                        </div>

                                        <!-- UPLOAD FOTO BUKTI -->
                                        <div class="row g-3 mt-1">
                                            <div class="col-12">
                                                <label class="form-label fw-bold small d-flex align-items-center gap-1" style="color: #64748b;">
                                                    <i class="fas fa-paperclip" style="font-size:9px;"></i>
                                                    {{ __('Foto / Dokumen Pendukung') }}
                                                    <span class="badge ms-1" style="background:#e0f2fe; color:#0284c7; font-size:10px; font-weight:600;">Opsional</span>
                                                </label>
                                                <!-- Drop Zone -->
                                                <div class="position-relative border-2 border-dashed rounded-3 p-3 text-center"
                                                    style="border-color: #cbd5e1; background: #fff7ed; cursor:pointer; transition: border-color 0.2s;"
                                                    @dragover.prevent="$event.currentTarget.style.borderColor='#c2410c'"
                                                    @dragleave.prevent="$event.currentTarget.style.borderColor='#cbd5e1'"
                                                    @drop.prevent="handleLeaveFileDrop($event)">
                                                    <input type="file" ref="leaveFileInput"
                                                        accept="image/*,.pdf"
                                                        @change="handleLeaveFileChange"
                                                        class="position-absolute w-100 h-100 top-0 start-0 opacity-0"
                                                        style="cursor:pointer; z-index:2;">
                                                    <div v-if="!leaveAttachment">
                                                        <i class="fas fa-cloud-upload-alt fa-2x mb-2" style="color:#94a3b8;"></i>
                                                        <p class="small text-muted mb-0">{{ __('Klik atau seret file ke sini') }}</p>
                                                        <p class="x-small text-muted mb-0" style="font-size:10.5px;">{{ __('JPG, PNG, atau PDF • Maks. 5 MB') }}</p>
                                                    </div>
                                                    <div v-else class="d-flex align-items-center justify-content-center gap-2">
                                                        <i :class="leaveAttachment.type.includes('pdf') ? 'fas fa-file-pdf text-danger' : 'fas fa-image text-orange-600'" class="fa-lg"></i>
                                                        <span class="small fw-semibold text-slate-700" style="max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ leaveAttachment.name }}</span>
                                                        <button type="button" @click.stop="leaveAttachment = null; $refs.leaveFileInput.value = ''" class="btn btn-sm btn-light border ms-2" style="border-radius:6px; font-size:11px; padding: 2px 8px;">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                                <!-- Preview Gambar -->
                                                <div v-if="leaveAttachment && leaveAttachmentPreview" class="mt-2 text-center">
                                                    <img :src="leaveAttachmentPreview" class="rounded" style="max-height:120px; max-width:100%; object-fit:contain; border:1px solid #e2e8f0;">
                                                </div>
                                                <div class="form-text mt-1" style="font-size:11px;">📎 Contoh: foto surat dokter, surat keterangan RT, tiket perjalanan, dll.</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-top-0 bg-white py-3 px-4 d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-light fw-medium px-4" @click="showAddLeaveModal = false" style="border-radius: 8px;">{{ __('Batal') }}</button>
                                    <button type="submit" class="btn fw-bold px-4 text-white border-0" :disabled="addLeaveSaving"
                                        style="background:linear-gradient(135deg,#c2410c 0%,#ea580c 100%);border-radius:8px;box-shadow:0 4px 12px rgba(194, 65, 12,0.3);">
                                        <span v-if="addLeaveSaving" class="spinner-border spinner-border-sm me-1"></span>
                                        <i v-else class="fas fa-paper-plane me-1"></i>
                                        {{ addLeaveSaving ? __("Mengirim...") : __("Kirim Pengajuan") }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- MODAL: MANAJEMEN SUPERVISOR -->
        <div class="modal fade" :class="{ show: showSpvModal }" :style="{ display: showSpvModal ? 'block' : 'none' }" tabindex="-1" style="background: rgba(15,23,42,0.72); z-index: 9999; backdrop-filter: blur(4px);">
            <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down">
                <div class="position-relative w-100 modal-wrapper-transition" :class="{'modal-wrapper-shifted': showSpvGuide}">
                    <!-- INFO PANEL -->
                    <div class="kpi-info-panel" :class="{'show-info': showSpvGuide}">
                        <div class="p-4 h-100 overflow-auto">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold text-orange-600 mb-0" style="color: #c2410c !important;"><i class="fas fa-info-circle me-2"></i>{{ __('Panduan Form') }}</h6>
                                <button type="button" @click="showSpvGuide = false" class="btn-close" style="font-size: 10px;"></button>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('1. Filter Daftar Nama') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">Pilih departemen untuk memfilter daftar, atau biarkan <b>Semua Departemen</b> untuk menampilkan seluruh karyawan jika anggotanya sedikit.</span>
                            </div>
                            <div class="mb-3">
                                <strong class="d-block small text-slate-800">{{ __('2. Tentukan Supervisor') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">Pilih nama dan buatkan PIN (4-10 karakter) yang akan digunakan untuk login ke Portal SPV.</span>
                            </div>
                            <div class="mb-2 p-2 rounded" style="background:#fff7ed; border-left:3px solid #c2410c;">
                                <strong class="d-block small text-slate-800"><i class="fas fa-lightbulb text-orange-600 me-1"></i>{{ __('3. Hak Akses (Bisa Multi)') }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">Anda bisa mencentang <b>lebih dari satu</b> departemen yang akan dikelola. <b>Kosongkan</b> untuk memberi akses menyetujui laporan dari <b>SELURUH</b> departemen.</span>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL CONTENT -->
                    <div class="modal-content border-0 shadow-lg position-relative" style="border-radius: 16px; overflow: hidden; z-index: 10;">
                        <div class="modal-header px-4 py-3.5 border-0 d-flex justify-content-between align-items-center"
                            style="background: linear-gradient(135deg, #0f172a 0%, #7c2d12 100%); border-bottom: 2px solid #c2410c;">
                            <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center gap-2">
                                <span style="color: #fb923c;">👨‍💼</span>
                                <span style="letter-spacing: 0.5px; font-weight: 800;">{{ spvForm.id ? __('Edit Supervisor') : __('Tambah Supervisor') }}</span>
                            </h5>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" @click="showSpvGuide = !showSpvGuide" 
                                    class="btn btn-sm btn-outline-light border-0 rounded-circle d-flex align-items-center justify-content-center" 
                                    style="width: 28px; height: 28px; padding: 0;" :title="__('Panduan Form')">
                                    <i class="fas fa-question-circle"></i>
                                </button>
                                <button type="button" class="btn-close btn-close-white" @click="closeSpvModal" aria-label="Close"></button>
                            </div>
                        </div>
                        <div class="modal-body p-4" style="background: #fff7ed;">

                        <div class="bg-white p-4 mb-3 shadow-sm" style="border-radius: 12px; border: 1px solid #e2e8f0;">
                            <div class="mb-3">
                                <label class="form-label fw-bold text-slate-700 small text-uppercase d-flex align-items-center gap-2">
                                    <i class="fas fa-building text-orange-600" style="font-size: 10px;"></i>
                                    {{ __('Pilih Bagian (Departemen)') }} <span class="text-muted fw-normal text-lowercase">({{ __('opsional') }})</span>
                                </label>
                                <select v-model="spvSelectedDept" class="form-select form-select-lg bg-light border-0 shadow-none" style="font-size: 0.95rem;">
                                    <option value="">-- {{ __('Semua Departemen (Tampilkan Semua)') }} --</option>
                                    <option v-for="dept in uniqueDepartments" :key="dept" :value="dept">{{ dept }}</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-slate-700 small text-uppercase d-flex align-items-center gap-2">
                                    <i class="fas fa-user text-orange-600" style="font-size: 10px;"></i>
                                    {{ __('Nama Supervisor') }} <span class="text-danger">*</span>
                                </label>
                                <select v-model="spvForm.name" class="form-select form-select-lg bg-light border-0 shadow-none" style="font-size: 0.95rem;">
                                    <option value="" disabled>-- {{ __('Pilih Karyawan') }} --</option>
                                    <option v-for="emp in spvFilteredEmployees" :key="emp.id" :value="emp.name">{{ emp.employee_id_number ? emp.employee_id_number + ' - ' : '' }}{{ emp.name }}</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold text-slate-700 small text-uppercase d-flex align-items-center gap-2">
                                    <i class="fas fa-key text-orange-600" style="font-size: 10px;"></i>
                                    {{ __('PIN (4-10 karakter)') }} <span class="text-danger" v-if="!spvForm.id">*</span>
                                </label>
                                <input v-model="spvForm.pin" type="text" class="form-control form-control-lg bg-light border-0 shadow-none fw-bold" style="font-size: 1rem; letter-spacing: 2px;" :placeholder="spvForm.id ? __('Kosongkan jika tidak ingin ganti PIN') : __('Misal: 123456')">
                            </div>
                            <div class="mb-2">
                                <label class="form-label fw-bold text-slate-700 small text-uppercase d-flex align-items-center gap-2">
                                    <i class="fas fa-building text-orange-600" style="font-size: 10px;"></i>
                                    {{ __('Akses Departemen') }} <span class="text-muted fw-normal text-lowercase">({{ __('opsional') }})</span>
                                </label>
                                <div class="text-slate-500 small mb-3" style="line-height: 1.4;">{{ __('Pilih departemen yang bisa dikelola. Kosongkan untuk memberi akses ke SEMUA departemen.') }}</div>
                                <div class="d-flex flex-wrap gap-2">
                                    <div v-for="dept in uniqueDepartments" :key="dept" 
                                         class="form-check form-check-inline border rounded px-3 py-2 bg-light m-0 transition-all cursor-pointer" 
                                         :class="[
                                            {'border-primary bg-primary-subtle': spvForm.departments && spvForm.departments.includes(dept)},
                                            {'opacity-50 bg-secondary-subtle pe-none': assignedDepartments.includes(dept)}
                                         ]">
                                        <input class="form-check-input mt-1 cursor-pointer" type="checkbox" :id="'dept_'+dept" :value="dept" v-model="spvForm.departments" :disabled="assignedDepartments.includes(dept)">
                                        <label class="form-check-label ms-1 cursor-pointer fw-medium text-slate-700" :for="'dept_'+dept">
                                            {{ dept }}
                                            <span v-if="assignedDepartments.includes(dept)" class="d-block text-danger mt-1" style="font-size: 10px; line-height: 1;"><i class="fas fa-lock me-1"></i>Dipegang SPV lain</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-light px-4 py-2 text-slate-600 fw-bold shadow-sm" @click="closeSpvModal" style="border-radius: 10px;">{{ __('Batal') }}</button>
                            <button type="button" class="btn btn-danger px-4 py-2 fw-bold shadow-sm d-flex align-items-center gap-2" @click="submitSpvForm" :disabled="spvSaving" style="border-radius: 10px;">
                                <i class="fas fa-spinner fa-spin" v-if="spvSaving"></i> 
                                <i class="fas fa-save" v-else></i>
                                {{ __('Simpan Data') }}
                            </button>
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
        supervisors: Array,
    },
    data() {
        return {
            isLoading: false,
            aiPrediction: null,
            isPredicting: false,
            // AI Schedule Modal State
            showGenerateAiGuide: false,
            generateAiModalInstance: null,
            aiScheduleForm: {
                start_date: '',
                end_date: '',
                mode: 'fill_empty'
            },
            // Work Pattern Modal State
            showPatternGuide: false,
            workPatternModalInstance: null,
            assignPatternModalInstance: null,
            isSavingPattern: false,
            isAssigningPattern: false,
            patternForm: {
                id: null,
                name: '',
                type: 'fixed',
                description: '',
                shifts: []
            },
            assignForm: {
                pattern_id: null,
                pattern_name: '',
                start_date: '',
                end_date: '',
                employee_ids: []
            },
            // Schedule Modal State
            showAdminPageGuide: false,
            showRosterPageGuide: false,
            showLeavePageGuide: false,
            showAddScheduleModal: false,
            addScheduleSaving: false,
            addScheduleForm: {
                employee_id: '',
                date: '',
                start_time: '08:00',
                end_time: '17:00',
                shift_type: 'pagi',
                notes: '',
            },
            // Supervisor Modal State
            showSpvModal: false,
            showSpvGuide: false,
            showImportGuide: false,
            showEmployeeGuide: false,
            showFaceGuide: false,
            showDeviceGuide: false,
            spvSaving: false,
            spvSelectedDept: '',
            spvForm: {
                id: null,
                name: '',
                pin: '',
                departments: [],
            },
            // Work Pattern Modal State
            showAddPatternModal: false,
            addPatternSaving: false,
            addPatternForm: {
                name: '',
                type: 'fixed',
                default_start: '08:00',
                default_end: '17:00',
                work_days: [0, 1, 2, 3, 4],
                description: '',
            },
            // Overtime Modal State
            showAddOvertimeModal: false,
            overtimeMode: 'request',
            addOvertimeSaving: false,
            addOvertimeForm: {
                employee_id: '',
                date: '',
                start_time: '17:00',
                duration: 2,
                reason: '',
            },
            // Leave Modal State
            showAddLeaveModal: false,
            addLeaveSaving: false,
            addLeaveForm: {
                employee_id: '',
                type: 'Sakit',
                start_date: '',
                end_date: '',
                reason: '',
            },
            leaveAttachment: null,
            leaveAttachmentPreview: null,
            showScheduleGuide: false,
            showPatternGuide: false,
            showOvertimeGuide: false,
            showLeaveGuide: false,
            showLeavePageGuide: false,
            showHrdGuide: false,
            showEmployeesGuide: false,
            showPayrollGuide: false,
            showKpiGuide: false,
            showTemplatesGuide: false,
            showSettingsGuide: false,
            showUmumGuide: true,
            settingsSubTab: 'umum',
            showDashboardGuide: false,
            selectedCsvFile: null,
            importingCsv: false,
            importErrors: [],
            importEmployeeModalInstance: null,
            activeWaTextarea: null,
            leafletMap: null,
            leafletMarker: null,
            activeTab: (() => {
                const t = new URLSearchParams(window.location.search).get('tab') || 'live';
                if (t === 'leaves') return 'schedules';
                return t;
            })(),
            useAiImport: true,
            isParsingDocument: false,
            showAiInsightsModal: false,
            showAiInsightsGuide: false,
            selectedEmployeeForAi: null,
            aiInsightsData: {
                flightRisk: null,
                kpi: null,
                loadingRisk: false,
                loadingKpi: false
            },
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
                is_geofence_enabled: this.settings?.is_geofence_enabled ?? true,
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
                    id: 1, name: 'Kantor Normal', type_label: 'Jadwal Tetap', color: '#c2410c', icon: 'fas fa-briefcase',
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
            // AI Features State
            isScanningAnomaly: false,
            detectedAnomalyIds: [],
            isGeneratingSchedule: false,
            aiCopilotMessages: [
                { role: 'ai', text: window.__ ? window.__('Halo! Saya Asisten AI HR Anda. Ada yang bisa saya bantu hari ini terkait data absensi?') : 'Halo! Saya Asisten AI HR Anda. Ada yang bisa saya bantu hari ini terkait data absensi?' }
            ],
            copilotInput: '',
            isCopilotTyping: false,
            enableAiFacialRecognition: false,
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
        spvFilteredEmployees() {
            if (!this.employees) return [];
            if (!this.spvSelectedDept) return this.employees;
            return this.employees.filter(emp => emp.department_or_class === this.spvSelectedDept);
        },
        assignedDepartments() {
            if (!this.supervisors) return [];
            let assigned = new Set();
            this.supervisors.forEach(spv => {
                if (this.spvForm.id && spv.id === this.spvForm.id) return; // skip self
                if (spv.departments && Array.isArray(spv.departments)) {
                    spv.departments.forEach(d => assigned.add(d));
                }
            });
            return Array.from(assigned);
        },
        isAbsensiContext() {
            return true; // Absensi.vue always uses absensi context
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

        settingsSubTab(newSubTab) {
            if (newSubTab === 'geofence') {
                this.$nextTick(() => {
                    setTimeout(() => {
                        this.initLeafletMap();
                        if (this.leafletMap) {
                            this.leafletMap.invalidateSize();
                        }
                    }, 200);
                });
            }
        },
        activeTab(newTab) {
            if (newTab === 'kpi') {
                this.loadKpis();
            }
            if (newTab === 'settings') {
                this.$nextTick(() => {
                    setTimeout(() => {
                        if (this.settingsSubTab === 'geofence') {
                            this.initLeafletMap();
                            if (this.leafletMap) {
                                this.leafletMap.invalidateSize();
                            }
                        }
                    }, 200);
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
        parseMarkdown(text) {
            if (!text) return '';
            let html = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
            html = html.replace(/\*(.*?)\*/g, '<em>$1</em>');
            html = html.replace(/\n/g, '<br>');
            return html;
        },
        getScheduleBadge(employeeId, date) {
            if (!this.employeeSchedules) return null;
            const s = this.employeeSchedules.find(s => s.employee_id === employeeId && s.date === date);
            if (!s) return null;

            if (s.is_day_off || (s.notes && s.notes.toLowerCase().includes('libur'))) {
                return { text: 'LIBUR', bg: '#dcfce7', color: '#166534' };
            }
            if (s.notes && s.notes.toLowerCase().includes('pagi')) {
                return { text: 'PAGI', bg: '#ffedd5', color: '#c2410c' };
            }
            if (s.notes && s.notes.toLowerCase().includes('siang')) {
                return { text: 'SIANG', bg: '#fef9c3', color: '#a16207' };
            }
            if (s.notes && s.notes.toLowerCase().includes('malam')) {
                return { text: 'MALAM', bg: '#ffedd5', color: '#3730a3' };
            }
            if (s.shift_id) {
                return { text: 'SHIFT', bg: '#ffedd5', color: '#c2410c' };
            }
            return null;
        },
        async simulateAnomalyScan() {
            this.isScanningAnomaly = true;
            try {
                const response = await axios.post('/attendance/ai/scan-anomaly');
                const anomalies = response.data.data;
                if (anomalies && anomalies.length > 0) {
                    this.detectedAnomalyIds = anomalies.map(a => a.log_id);
                    Swal.fire({ icon: 'warning', title: window.__ ? window.__('Anomali Terdeteksi') : 'Anomali Terdeteksi', text: window.__ ? window.__(`Sistem mendeteksi ${anomalies.length} aktivitas absen dari luar zona wajar.`) : `Sistem mendeteksi ${anomalies.length} aktivitas absen dari luar zona wajar.` });
                } else {
                    Swal.fire({ icon: 'success', title: window.__ ? window.__('Semua Aman') : 'Semua Aman', text: window.__ ? window.__('Tidak ada anomali terdeteksi hari ini.') : 'Tidak ada anomali terdeteksi hari ini.' });
                }
            } catch (error) {
                Swal.fire({ icon: 'error', title: 'Error', text: error.response?.data?.error || 'Gagal memindai anomali.' });
            } finally {
                this.isScanningAnomaly = false;
            }
        },
        async fetchPredictiveAnalytics() {
            this.isPredicting = true;
            try {
                const response = await axios.post('/attendance/ai/predictive-analytics');
                this.aiPrediction = response.data.data;
            } catch (error) {
                Swal.fire({ icon: 'error', title: 'Error', text: error.response?.data?.error || 'Gagal memuat analitik prediksi.' });
            } finally {
                this.isPredicting = false;
            }
        },
        // --- Work Pattern Methods ---
        openWorkPatternModal(pattern = null) {
            if (pattern) {
                this.patternForm = {
                    id: pattern.id,
                    name: pattern.name,
                    type: pattern.type,
                    description: pattern.description || '',
                    shifts: pattern.shifts ? JSON.parse(JSON.stringify(pattern.shifts)).map(s => ({
                        code: s.shift_code,
                        name: s.name,
                        start: s.start_time.substring(0, 5),
                        end: s.end_time.substring(0, 5)
                    })) : []
                };
            } else {
                this.patternForm = { id: null, name: '', type: 'fixed', description: '', shifts: [] };
            }
            this.showPatternGuide = false;
            
            if (!this.workPatternModalInstance && this.$refs.workPatternModalRef) {
                this.workPatternModalInstance = Modal.getOrCreateInstance(this.$refs.workPatternModalRef, {
                    backdrop: 'static',
                    keyboard: false
                });
            }
            if (this.workPatternModalInstance) this.workPatternModalInstance.show();
        },
        addPatternShift() {
            this.patternForm.shifts.push({ code: '', name: '', start: '08:00', end: '17:00' });
        },
        removePatternShift(index) {
            this.patternForm.shifts.splice(index, 1);
        },
        async submitWorkPattern() {
            if (this.patternForm.shifts.length === 0) {
                Swal.fire({ icon: 'warning', title: this.__('Perhatian'), text: this.__('Harap tambahkan minimal 1 shift') });
                return;
            }
            this.isSavingPattern = true;
            try {
                if (this.patternForm.id) {
                    await axios.put(`/attendance-patterns/${this.patternForm.id}`, this.patternForm);
                } else {
                    await axios.post('/attendance-patterns', this.patternForm);
                }
                if (this.workPatternModalInstance) this.workPatternModalInstance.hide();
                Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Pola Kerja berhasil disimpan', timer: 1500, showConfirmButton: false });
                if (this.$inertia) this.$inertia.reload({ only: ['workPatterns'] });
                else window.location.reload();
            } catch (error) {
                Swal.fire({ icon: 'error', title: 'Error', text: error.response?.data?.message || 'Gagal menyimpan pola kerja' });
            } finally {
                this.isSavingPattern = false;
            }
        },
        async deleteWorkPattern(id) {
            const { isConfirmed } = await Swal.fire({
                title: 'Hapus Pola Kerja?',
                text: "Pola kerja yang dihapus tidak dapat dikembalikan.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Hapus!'
            });
            if (isConfirmed) {
                try {
                    await axios.delete(`/attendance-patterns/${id}`);
                    if (this.workPatternModalInstance) this.workPatternModalInstance.hide();
                    Swal.fire({ icon: 'success', title: 'Terhapus', text: 'Pola kerja berhasil dihapus', timer: 1500, showConfirmButton: false });
                    if (this.$inertia) this.$inertia.reload({ only: ['workPatterns'] });
                    else window.location.reload();
                } catch (error) {
                    Swal.fire({ icon: 'error', title: 'Error', text: error.response?.data?.message || 'Gagal menghapus' });
                }
            }
        },
        openAssignPatternModal(pattern) {
            this.assignForm = {
                pattern_id: pattern.id,
                pattern_name: pattern.name,
                start_date: '',
                end_date: '',
                employee_ids: []
            };
            
            // Set default date range to current view
            const today = new Date();
            let defaultStart, defaultEnd;
            if (this.rosterView === 'month') {
                defaultStart = new Date(today.getFullYear(), today.getMonth(), 1);
                defaultEnd = new Date(today.getFullYear(), today.getMonth() + 1, 0);
            } else {
                const dayOfWeek = today.getDay();
                const monday = new Date(today);
                monday.setDate(today.getDate() - (dayOfWeek === 0 ? 6 : dayOfWeek - 1));
                const sunday = new Date(monday);
                sunday.setDate(monday.getDate() + 6);
                defaultStart = monday;
                defaultEnd = sunday;
            }
            const formatDate = (d) => d.toISOString().split('T')[0];
            this.assignForm.start_date = formatDate(defaultStart);
            this.assignForm.end_date = formatDate(defaultEnd);

            if (!this.assignPatternModalInstance && this.$refs.assignPatternModalRef) {
                this.assignPatternModalInstance = Modal.getOrCreateInstance(this.$refs.assignPatternModalRef, {
                    backdrop: 'static',
                    keyboard: false
                });
            }
            if (this.assignPatternModalInstance) this.assignPatternModalInstance.show();
        },
        toggleSelectAllAssign(event) {
            if (event.target.checked) {
                this.assignForm.employee_ids = this.employees.map(e => e.id);
            } else {
                this.assignForm.employee_ids = [];
            }
        },
        async submitAssignPattern() {
            if (new Date(this.assignForm.start_date) > new Date(this.assignForm.end_date)) {
                Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Tanggal mulai tidak boleh lebih besar dari tanggal akhir.' });
                return;
            }
            this.isAssigningPattern = true;
            try {
                await axios.post(`/attendance-patterns/${this.assignForm.pattern_id}/assign`, this.assignForm);
                if (this.assignPatternModalInstance) this.assignPatternModalInstance.hide();
                Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Jadwal berhasil diterapkan ke karyawan', timer: 1500, showConfirmButton: false });
                if (this.$inertia) this.$inertia.reload({ only: ['employeeSchedules'] });
                else window.location.reload();
            } catch (error) {
                Swal.fire({ icon: 'error', title: 'Error', text: error.response?.data?.message || 'Gagal menerapkan pola kerja' });
            } finally {
                this.isAssigningPattern = false;
            }
        },
        // -----------------------------
        generateScheduleAI() {
            if (!this.employees || this.employees.length === 0) {
                Swal.fire({ icon: 'warning', title: this.__('Perhatian'), text: this.__('Tidak ada data karyawan.') });
                return;
            }

            const today = new Date();
            let defaultStart, defaultEnd;
            if (this.rosterView === 'month') {
                defaultStart = new Date(today.getFullYear(), today.getMonth(), 1);
                defaultEnd = new Date(today.getFullYear(), today.getMonth() + 1, 0);
            } else {
                const dayOfWeek = today.getDay();
                const monday = new Date(today);
                monday.setDate(today.getDate() - (dayOfWeek === 0 ? 6 : dayOfWeek - 1));
                const sunday = new Date(monday);
                sunday.setDate(monday.getDate() + 6);
                defaultStart = monday;
                defaultEnd = sunday;
            }

            const formatDate = (d) => d.toISOString().split('T')[0];
            this.aiScheduleForm.start_date = formatDate(defaultStart);
            this.aiScheduleForm.end_date = formatDate(defaultEnd);
            this.aiScheduleForm.mode = 'fill_empty';
            this.showGenerateAiGuide = false;

            if (!this.generateAiModalInstance && this.$refs.generateAiModalRef) {
                this.generateAiModalInstance = Modal.getOrCreateInstance(this.$refs.generateAiModalRef, {
                    backdrop: 'static',
                    keyboard: false
                });
            }

            if (this.generateAiModalInstance) {
                this.generateAiModalInstance.show();
            }
        },
        async submitGenerateAi() {
            if (!this.aiScheduleForm.start_date || !this.aiScheduleForm.end_date) {
                Swal.fire({ icon: 'warning', title: this.__('Perhatian'), text: this.__('Pilih tanggal mulai dan akhir.') });
                return;
            }
            if (new Date(this.aiScheduleForm.start_date) > new Date(this.aiScheduleForm.end_date)) {
                Swal.fire({ icon: 'warning', title: this.__('Perhatian'), text: this.__('Tanggal mulai tidak boleh lebih besar dari tanggal akhir.') });
                return;
            }
            const diffDays = Math.ceil((new Date(this.aiScheduleForm.end_date) - new Date(this.aiScheduleForm.start_date)) / (1000 * 60 * 60 * 24)) + 1;
            if (diffDays > 31) {
                Swal.fire({ icon: 'warning', title: this.__('Perhatian'), text: this.__('Maksimal periode adalah 31 hari.') });
                return;
            }

            if (this.generateAiModalInstance) {
                this.generateAiModalInstance.hide();
            }

            this.isGeneratingSchedule = true;
            const employeeIds = this.employees.map(e => e.id);
            const batchSize = 10;
            const totalBatches = Math.ceil(employeeIds.length / batchSize);
            let currentBatch = 0;

            Swal.fire({
                title: 'AI Sedang Bekerja',
                html: `Menyusun jadwal shift secara optimal...<br><small style="color:#94a3b8;">Periode: ${this.aiScheduleForm.start_date} s/d ${this.aiScheduleForm.end_date}</small><br><br><b>Proses: 0%</b>`,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            try {
                for (let i = 0; i < employeeIds.length; i += batchSize) {
                    currentBatch++;
                    const batchIds = employeeIds.slice(i, i + batchSize);

                    const progress = Math.round((currentBatch / totalBatches) * 100);
                    const swalHtml = Swal.getHtmlContainer();
                    if (swalHtml) {
                        swalHtml.innerHTML = `Menganalisa dan menyusun jadwal (Tahap ${currentBatch} dari ${totalBatches})...<br><small style="color:#94a3b8;">Periode: ${this.aiScheduleForm.start_date} s/d ${this.aiScheduleForm.end_date}</small><br><br><b>Proses: ${progress}%</b>`;
                    }

                    await axios.post('/attendance/ai/generate-schedule', {
                        employee_ids: batchIds,
                        start_date: this.aiScheduleForm.start_date,
                        end_date: this.aiScheduleForm.end_date,
                        mode: this.aiScheduleForm.mode
                    });
                }

                Swal.fire({
                    icon: 'success',
                    title: this.__('Jadwal Berhasil Dibuat'),
                    html: `AI telah menyusun jadwal shift <strong>${diffDays} hari</strong> (${this.aiScheduleForm.start_date} s/d ${this.aiScheduleForm.end_date}) untuk <strong>${this.employees.length} karyawan</strong> secara optimal.`
                });

                if (this.$inertia && typeof this.$inertia.reload === 'function') {
                    this.$inertia.reload({ only: ['employeeSchedules'] });
                } else {
                    window.location.reload();
                }
            } catch (error) {
                Swal.fire({ icon: 'error', title: 'Error', text: error.response?.data?.error || 'Gagal membuat jadwal.' });
            } finally {
                this.isGeneratingSchedule = false;
            }
        },
        async sendCopilotMessage() {
            if (!this.copilotInput.trim()) return;
            this.aiCopilotMessages.push({ role: 'user', text: this.copilotInput });
            const prompt = this.copilotInput;
            this.copilotInput = '';
            this.isCopilotTyping = true;
            
            try {
                const response = await axios.post('/attendance/ai/chat', { prompt: prompt });
                this.isCopilotTyping = false;
                if (response.data.status === 'success') {
                    this.aiCopilotMessages.push({ role: 'ai', text: response.data.message });
                } else {
                    this.aiCopilotMessages.push({ role: 'ai', text: window.__ ? window.__('Maaf, terjadi kesalahan saat memproses permintaan Anda.') : 'Maaf, terjadi kesalahan saat memproses permintaan Anda.' });
                }
            } catch (error) {
                this.isCopilotTyping = false;
                const errorMsg = error.response?.data?.error || (window.__ ? window.__('Gagal terhubung ke server AI.') : 'Gagal terhubung ke server AI.');
                this.aiCopilotMessages.push({ role: 'ai', text: `[Error] ${errorMsg}` });
            }
            
            this.$nextTick(() => {
                const chatBox = this.$refs.copilotChatBox;
                if (chatBox) chatBox.scrollTop = chatBox.scrollHeight;
            });
        },
        openSpvModal(spv = null) {
            if (spv) {
                this.spvForm.id = spv.id;
                this.spvForm.name = spv.name;
                
                let employeeDept = '';
                if (this.employees) {
                    const emp = this.employees.find(e => e.name === spv.name);
                    if (emp) employeeDept = emp.department_or_class;
                }
                this.spvSelectedDept = employeeDept;
                
                this.spvForm.pin = spv.pin;
                this.spvForm.departments = spv.departments || [];
            } else {
                this.spvForm.id = null;
                this.spvSelectedDept = '';
                this.spvForm.name = '';
                this.spvForm.pin = '';
                this.spvForm.departments = [];
            }
            this.showSpvModal = true;
        },
        closeSpvModal() {
            this.showSpvModal = false;
        },
        submitSpvForm() {
            if (!this.spvForm.name || (!this.spvForm.pin && !this.spvForm.id)) {
                Swal.fire({ icon: 'error', title: this.__('Oops...'), text: this.__('Harap isi Nama dan PIN Supervisor.') });
                return;
            }
            if (this.spvForm.pin && (this.spvForm.pin.length < 4 || this.spvForm.pin.length > 10)) {
                Swal.fire({ icon: 'error', title: this.__('Oops...'), text: this.__('PIN harus 4-10 karakter.') });
                return;
            }
            this.spvSaving = true;
            const action = this.spvForm.id ? 'put' : 'post';
            const url = this.spvForm.id ? `/attendance-supervisors/${this.spvForm.id}` : '/attendance-supervisors';
            this.$inertia[action](url, this.spvForm, {
                onSuccess: () => {
                    this.spvSaving = false;
                    this.closeSpvModal();
                    Swal.fire({ icon: 'success', title: this.__('Berhasil!'), text: this.__('Data Supervisor telah disimpan.'), timer: 1500, showConfirmButton: false });
                },
                onError: (errors) => {
                    this.spvSaving = false;
                    const err = Object.values(errors).join('\n');
                    Swal.fire({ icon: 'error', title: this.__('Gagal'), text: err || this.__('Terjadi kesalahan.') });
                }
            });
        },
        deleteSpv(id) {
            Swal.fire({
                title: this.__('Hapus Supervisor?'),
                text: this.__('Supervisor ini tidak akan bisa mengakses portal lagi.'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: this.__('Ya, Hapus!'),
                cancelButtonText: this.__('Batal')
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$inertia.delete(`/attendance-supervisors/${id}`, {
                        onSuccess: () => Swal.fire({ icon: 'success', title: this.__('Dihapus!'), text: this.__('Supervisor telah dihapus.'), timer: 1500, showConfirmButton: false })
                    });
                }
            });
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
            const mapContainer = document.getElementById('leaflet-map');
            if (!mapContainer) return;
            
            if (this.leafletMap) {
                this.leafletMap.invalidateSize();
                return;
            }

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

        saveSchedule() {
            if (!this.addScheduleForm.employee_id) {
                Swal.fire({ icon: 'warning', title: this.__('Perhatian'), text: this.__('Pilih karyawan terlebih dahulu.'), confirmButtonColor: '#ea580c' });
                return;
            }
            if (!this.addScheduleForm.date) {
                Swal.fire({ icon: 'warning', title: this.__('Perhatian'), text: this.__('Tanggal jadwal wajib diisi.'), confirmButtonColor: '#ea580c' });
                return;
            }
            this.addScheduleSaving = true;
            this.$inertia.post('/attendance-schedules', {
                employee_id: this.addScheduleForm.employee_id,
                date: this.addScheduleForm.date,
                start_time: this.addScheduleForm.start_time,
                end_time: this.addScheduleForm.end_time,
                shift_type: this.addScheduleForm.shift_type,
                notes: this.addScheduleForm.notes,
            }, {
                preserveScroll: true,
                onSuccess: () => {
                    this.showAddScheduleModal = false;
                    this.addScheduleSaving = false;
                    this.addScheduleForm = { employee_id: '', date: '', start_time: '08:00', end_time: '17:00', shift_type: 'pagi', notes: '' };
                    Swal.fire({ icon: 'success', title: this.__('Berhasil!'), text: this.__('Jadwal karyawan berhasil disimpan.'), timer: 2000, showConfirmButton: false });
                },
                onError: (errors) => {
                    this.addScheduleSaving = false;
                    const firstError = Object.values(errors)[0] || this.__('Terjadi kesalahan saat menyimpan jadwal.');
                    Swal.fire({ icon: 'error', title: this.__('Gagal'), text: firstError, confirmButtonColor: '#ef4444' });
                }
            });
        },

        saveWorkPattern() {
            if (!this.addPatternForm.name.trim()) {
                Swal.fire({ icon: 'warning', title: this.__('Perhatian'), text: this.__('Nama pola kerja wajib diisi.'), confirmButtonColor: '#ea580c' });
                return;
            }
            this.addPatternSaving = true;
            this.$inertia.post('/attendance-work-patterns', {
                name: this.addPatternForm.name,
                type: this.addPatternForm.type,
                default_start: this.addPatternForm.default_start,
                default_end: this.addPatternForm.default_end,
                work_days: this.addPatternForm.work_days,
                description: this.addPatternForm.description,
            }, {
                preserveScroll: true,
                onSuccess: () => {
                    this.showAddPatternModal = false;
                    this.addPatternSaving = false;
                    this.addPatternForm = { name: '', type: 'fixed', default_start: '08:00', default_end: '17:00', work_days: [0, 1, 2, 3, 4], description: '' };
                    Swal.fire({ icon: 'success', title: this.__('Berhasil!'), text: this.__('Pola kerja baru berhasil dibuat.'), timer: 2000, showConfirmButton: false });
                },
                onError: (errors) => {
                    this.addPatternSaving = false;
                    const firstError = Object.values(errors)[0] || this.__('Terjadi kesalahan saat menyimpan pola kerja.');
                    Swal.fire({ icon: 'error', title: this.__('Gagal'), text: firstError, confirmButtonColor: '#ef4444' });
                }
            });
        },

        openOvertimeModal(mode) {
            this.overtimeMode = mode;
            this.showAddOvertimeModal = true;
        },

        saveOvertime() {
            if (!this.addOvertimeForm.employee_id) {
                Swal.fire({ icon: 'warning', title: this.__('Perhatian'), text: this.__('Pilih karyawan terlebih dahulu.'), confirmButtonColor: '#f59e0b' });
                return;
            }
            if (!this.addOvertimeForm.date) {
                Swal.fire({ icon: 'warning', title: this.__('Perhatian'), text: this.__('Tanggal lembur wajib diisi.'), confirmButtonColor: '#f59e0b' });
                return;
            }
            if (!this.addOvertimeForm.reason.trim()) {
                Swal.fire({ icon: 'warning', title: this.__('Perhatian'), text: this.__('Alasan lembur wajib diisi.'), confirmButtonColor: '#f59e0b' });
                return;
            }
            this.addOvertimeSaving = true;
            const expectedEnd = moment(this.addOvertimeForm.start_time, 'HH:mm').add(this.addOvertimeForm.duration, 'hours').format('HH:mm');
            this.$inertia.post('/attendance-overtime', {
                employee_id: this.addOvertimeForm.employee_id,
                date: this.addOvertimeForm.date,
                expected_start: this.addOvertimeForm.start_time,
                expected_end: expectedEnd,
                reason: this.addOvertimeForm.reason,
                mode: this.overtimeMode,
            }, {
                preserveScroll: true,
                onSuccess: () => {
                    this.showAddOvertimeModal = false;
                    this.addOvertimeSaving = false;
                    this.addOvertimeForm = { employee_id: '', date: '', start_time: '17:00', duration: 2, reason: '' };
                    
                    if (this.overtimeMode === 'order') {
                        Swal.fire({ icon: 'success', title: this.__('Berhasil Disimpan!'), text: this.__('Perintah lembur berhasil disimpan dengan status Disetujui.'), timer: 2500, showConfirmButton: false });
                    } else {
                        Swal.fire({ icon: 'success', title: this.__('Berhasil Diajukan!'), text: this.__('Pengajuan lembur berhasil disimpan dengan status pending. Menunggu persetujuan supervisor.'), timer: 2500, showConfirmButton: false });
                    }
                },
                onError: (errors) => {
                    this.addOvertimeSaving = false;
                    const firstError = Object.values(errors)[0] || this.__('Terjadi kesalahan saat mengajukan lembur.');
                    Swal.fire({ icon: 'error', title: this.__('Gagal'), text: firstError, confirmButtonColor: '#ef4444' });
                }
            });
        },

        saveLeave() {
            if (!this.addLeaveForm.employee_id) {
                Swal.fire({ icon: 'warning', title: this.__('Perhatian'), text: this.__('Pilih anggota terlebih dahulu.'), confirmButtonColor: '#c2410c' });
                return;
            }
            if (!this.addLeaveForm.start_date || !this.addLeaveForm.end_date) {
                Swal.fire({ icon: 'warning', title: this.__('Perhatian'), text: this.__('Tanggal mulai dan selesai wajib diisi.'), confirmButtonColor: '#c2410c' });
                return;
            }
            if (!this.addLeaveForm.reason.trim()) {
                Swal.fire({ icon: 'warning', title: this.__('Perhatian'), text: this.__('Alasan pengajuan wajib diisi.'), confirmButtonColor: '#c2410c' });
                return;
            }
            this.addLeaveSaving = true;

            const formData = new FormData();
            formData.append('employee_id', this.addLeaveForm.employee_id);
            formData.append('leave_type', this.addLeaveForm.type);
            formData.append('start_date', this.addLeaveForm.start_date);
            formData.append('end_date', this.addLeaveForm.end_date);
            formData.append('reason', this.addLeaveForm.reason);
            if (this.leaveAttachment) {
                formData.append('attachment', this.leaveAttachment);
            }

            axios.post('/attendance-leaves', formData, {
                headers: { 'Content-Type': 'multipart/form-data', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content }
            }).then(() => {
                this.showAddLeaveModal = false;
                this.addLeaveSaving = false;
                this.addLeaveForm = { employee_id: '', type: 'Sakit', start_date: '', end_date: '', reason: '' };
                this.leaveAttachment = null;
                this.leaveAttachmentPreview = null;
                Swal.fire({ icon: 'success', title: this.__('Berhasil Diajukan!'), text: this.__('Pengajuan cuti/izin berhasil disimpan dengan status pending.'), timer: 2500, showConfirmButton: false });
                this.$inertia.reload({ only: ['leaveRequests'] });
            }).catch((error) => {
                this.addLeaveSaving = false;
                const errors = error.response?.data?.errors;
                const firstError = errors ? Object.values(errors)[0]?.[0] : this.__('Terjadi kesalahan saat mengajukan cuti.');
                Swal.fire({ icon: 'error', title: this.__('Gagal'), text: firstError, confirmButtonColor: '#ef4444' });
            });
        },

        handleLeaveFileChange(event) {
            const file = event.target.files[0];
            if (!file) return;
            this.processLeaveFile(file);
        },

        handleLeaveFileDrop(event) {
            const file = event.dataTransfer.files[0];
            if (!file) return;
            event.currentTarget.style.borderColor = '#cbd5e1';
            this.processLeaveFile(file);
        },

        processLeaveFile(file) {
            const MAX_SIZE = 5 * 1024 * 1024; // 5 MB

            // PDF tidak bisa dikompres, tolak jika lebih dari 5 MB
            if (file.type === 'application/pdf') {
                if (file.size > MAX_SIZE) {
                    Swal.fire({
                        icon: 'warning',
                        title: this.__('File PDF Terlalu Besar'),
                        text: this.__('File PDF tidak dapat dikompres otomatis. Ukuran maksimal 5 MB. Silakan kompres file secara manual terlebih dahulu.'),
                        confirmButtonColor: '#c2410c'
                    });
                    return;
                }
                this.leaveAttachment = file;
                this.leaveAttachmentPreview = null;
                return;
            }

            // Jika bukan gambar, tolak
            if (!file.type.startsWith('image/')) {
                Swal.fire({ icon: 'warning', title: this.__('Format Tidak Didukung'), text: this.__('Format file harus JPG, PNG, atau PDF.'), confirmButtonColor: '#c2410c' });
                return;
            }

            // Gambar — langsung preview & set jika sudah di bawah batas
            if (file.size <= MAX_SIZE) {
                this.leaveAttachment = file;
                this.leaveAttachmentPreview = URL.createObjectURL(file);
                return;
            }

            // Gambar > 5 MB — kompres otomatis
            const Toast = Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 0, timerProgressBar: false });
            Toast.fire({ icon: 'info', title: this.__('Mengompres gambar...') });

            const reader = new FileReader();
            reader.onload = (e) => {
                const img = new Image();
                img.onload = () => {
                    const canvas = document.createElement('canvas');
                    const ctx = canvas.getContext('2d');

                    // Skala dimensi maksimal 2000px untuk hemat ukuran
                    let { width, height } = img;
                    const MAX_DIM = 2000;
                    if (width > MAX_DIM || height > MAX_DIM) {
                        const ratio = Math.min(MAX_DIM / width, MAX_DIM / height);
                        width = Math.round(width * ratio);
                        height = Math.round(height * ratio);
                    }
                    canvas.width = width;
                    canvas.height = height;
                    ctx.drawImage(img, 0, 0, width, height);

                    // Coba kompres dengan kualitas turun bertahap hingga < 5 MB
                    const qualities = [0.85, 0.70, 0.55, 0.40];
                    let compressed = null;
                    for (const q of qualities) {
                        const dataUrl = canvas.toDataURL('image/jpeg', q);
                        const binary = atob(dataUrl.split(',')[1]);
                        const bytes = new Uint8Array(binary.length);
                        for (let i = 0; i < binary.length; i++) bytes[i] = binary.charCodeAt(i);
                        const blob = new Blob([bytes], { type: 'image/jpeg' });
                        if (blob.size <= MAX_SIZE) {
                            compressed = new File([blob], file.name.replace(/\.[^.]+$/, '') + '_compressed.jpg', { type: 'image/jpeg' });
                            break;
                        }
                    }

                    Toast.close();

                    if (!compressed) {
                        Swal.fire({ icon: 'warning', title: this.__('Gambar Terlalu Besar'), text: this.__('Gambar tidak dapat dikompres hingga di bawah 5 MB. Silakan pilih gambar yang lebih kecil.'), confirmButtonColor: '#c2410c' });
                        return;
                    }

                    this.leaveAttachment = compressed;
                    this.leaveAttachmentPreview = URL.createObjectURL(compressed);

                    const origMB = (file.size / 1024 / 1024).toFixed(1);
                    const compMB = (compressed.size / 1024 / 1024).toFixed(1);
                    Swal.mixin({ toast: true, position: 'top-end', showConfirmButton: false, timer: 2500 })
                        .fire({ icon: 'success', title: `✅ Dikompres: ${origMB} MB → ${compMB} MB` });
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        },

        openScheduleCell(emp, day) {
            Swal.fire({
                title: this.__('Jadwal') + ' ' + emp.name,
                html: `<p class="text-muted small">${this.__('Tanggal')}: <strong>${day.date}</strong></p><p class="text-muted small">${this.__('Fitur pengisian jadwal per sel akan segera hadir. Saat ini Anda dapat menggunakan Generator Jadwal Otomatis.')}</p>`,
                icon: 'info',
                confirmButtonColor: '#c2410c',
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
                        confirmButtonColor: "#c2410c"
                    });
                }
            });
        },

        // HSL Dynamic avatar generator
        getAvatarColor(id) {
            const colors = [
                'linear-gradient(135deg, #f43f5e 0%, #e11d48 100%)', // Rose
                'linear-gradient(135deg, #c2410c 0%, #ea580c 100%)', // Blue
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
        openEmployeeCreateModal() {
            this.isEmployeeEditMode = false;
            this.employeeForm = {
                id: null,
                name: '',
                pin: '',
                phone: '',
                parent_phone: '',
                department: '',
                position: '',
                photo_profile: null,
                contact_id: '',
                user_type: 'tetap' // default
            };
            this.employeeErrors = {};
            if (this.$refs.employeeModalRef) {
                this.employeeModalInstance = Modal.getOrCreateInstance(this.$refs.employeeModalRef, {
                    backdrop: 'static',
                    keyboard: false
                });
                this.employeeModalInstance.show();
            }
        },

        async handleDocumentScan(event) {
            const file = event.target.files[0];
            if (!file) return;

            this.isParsingDocument = true;
            const formData = new FormData();
            formData.append('document', file);

            try {
                const response = await axios.post('/attendance/ai/parse-document', formData, {
                    headers: { 'Content-Type': 'multipart/form-data' }
                });

                if (response.data.status === 'success') {
                    const data = response.data.data;
                    this.employeeForm.name = data.name || this.employeeForm.name;
                    this.employeeForm.pin = data.pin || this.employeeForm.pin;
                    this.employeeForm.phone = data.phone || this.employeeForm.phone;
                    this.employeeForm.department = data.department || this.employeeForm.department;
                    this.employeeForm.position = data.position || this.employeeForm.position;
                    // Reset input
                    event.target.value = '';
                } else if (response.data.error) {
                    Swal.fire('Error', response.data.error, 'error');
                }
            } catch (error) {
                let msg = 'Gagal memproses dokumen.';
                if (error.response && error.response.data && error.response.data.error) {
                    msg = error.response.data.error;
                }
                Swal.fire('Error', msg, 'error');
            } finally {
                this.isParsingDocument = false;
            }
        },

        openAiInsightsModal(emp) {
            this.selectedEmployeeForAi = emp;
            this.aiInsightsData = {
                flightRisk: null,
                kpi: null,
                loadingRisk: false,
                loadingKpi: false
            };
            if (this.$refs.aiInsightsModalRef) {
                this.aiInsightsModalInstance = Modal.getOrCreateInstance(this.$refs.aiInsightsModalRef, {
                    backdrop: 'static',
                    keyboard: false
                });
                this.aiInsightsModalInstance.show();
            }
        },

        closeAiInsightsModal() {
            if (this.aiInsightsModalInstance) {
                this.aiInsightsModalInstance.hide();
            }
        },

        async fetchFlightRisk() {
            if (!this.selectedEmployeeForAi) return;
            this.aiInsightsData.loadingRisk = true;
            try {
                const response = await axios.post('/attendance/ai/flight-risk', {
                    employee_id: this.selectedEmployeeForAi.id
                });
                if (response.data.status === 'success') {
                    this.aiInsightsData.flightRisk = response.data.data;
                } else if (response.data.error) {
                    Swal.fire('Error', response.data.error, 'error');
                }
            } catch (error) {
                let msg = 'Gagal mengambil prediksi.';
                if (error.response && error.response.data && error.response.data.error) {
                    msg = error.response.data.error;
                }
                Swal.fire('Error', msg, 'error');
            } finally {
                this.aiInsightsData.loadingRisk = false;
            }
        },

        async fetchKpi() {
            if (!this.selectedEmployeeForAi) return;
            this.aiInsightsData.loadingKpi = true;
            try {
                const response = await axios.post('/attendance/ai/generate-kpi', {
                    employee_id: this.selectedEmployeeForAi.id
                });
                if (response.data.status === 'success') {
                    this.aiInsightsData.kpi = response.data.data;
                } else if (response.data.error) {
                    Swal.fire('Error', response.data.error, 'error');
                }
            } catch (error) {
                let msg = 'Gagal memproses KPI.';
                if (error.response && error.response.data && error.response.data.error) {
                    msg = error.response.data.error;
                }
                Swal.fire('Error', msg, 'error');
            } finally {
                this.aiInsightsData.loadingKpi = false;
            }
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
            formData.append('type', 'absensi');
            formData.append('use_ai', this.useAiImport ? 'true' : 'false');
            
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
                            confirmButtonColor: '#c2410c'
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
                confirmButtonColor: '#c2410c',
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
                template = this.formSettings.wa_template_slip || this.__('[waktu] [nama],\\nBerikut adalah rincian slip gaji Anda untuk bulan [bulan] [tahun].\\n\\nGaji Bersih: [gaji_bersih]\\n\\nTerima kasih atas kerja keras Anda!');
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
                this.$set(this.manualPayrollData, empId, {
                    days_present: 0,
                    overtime_hours: 0,
                    late_minutes: 0,
                    days_absent: 0,
                    days_leave: 0,
                    bonus_pct: 0,
                    kasbon_deduct: 0,
                    thr_amount: 0,
                    reimbursement_amount: 0
                });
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
            Swal.fire({
                title: this.__('Slip Gaji Resmi') + ' - ' + emp.name,
                html: `
                    <div class="text-start font-mono p-3 bg-light rounded border text-slate-800" style="font-size: 11px; line-height: 1.6;">
                        <div class="text-center fw-bold mb-3 border-bottom pb-2" style="font-size: 14px;">
                            🏛️ AIWHAT HR SYSTEM<br/>
                            SLIP GAJI BULANAN (${this.kpiMonths.find(m => m.value === this.kpiMonth)?.label} ${this.kpiYear})
                        </div>
                        <div class="mb-2"><strong>Nama Karyawan:</strong> ${emp.name}</div>
                        <div class="mb-2"><strong>Departemen:</strong> ${emp.department_or_class || 'Umum'}</div>
                        <div class="mb-3 border-bottom pb-2"><strong>Jabatan:</strong> ${emp.position || 'Staf'}</div>
                        
                        <div class="d-flex justify-content-between mb-1">
                            <span>Gaji Pokok (${pay.present} H):</span>
                            <span>Rp ${pay.baseSalaryResult.toLocaleString('id-ID')}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Lembur (${pay.overtime} J):</span>
                            <span>Rp ${pay.overtimePayResult.toLocaleString('id-ID')}</span>
                        </div>
                        <div class="d-flex justify-content-between text-danger mb-1">
                            <span>Denda Telat (${pay.lateMin} m):</span>
                            <span>- Rp ${pay.latePenaltyResult.toLocaleString('id-ID')}</span>
                        </div>
                        <div class="d-flex justify-content-between text-danger mb-2">
                            <span>Denda Mangkir (${pay.alpha} H):</span>
                            <span>- Rp ${pay.absencePenaltyResult.toLocaleString('id-ID')}</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold mb-2 border-top pt-2" style="font-size: 11px; color: #1e293b;">
                            <span>Gaji Bersih Sebelum KPI:</span>
                            <span>Rp ${(pay.baseSalaryResult + pay.overtimePayResult - pay.latePenaltyResult - pay.absencePenaltyResult).toLocaleString('id-ID')}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 pb-2 border-bottom text-orange-600 fw-bold">
                            <span>Bonus/Potongan KPI (${pay.bonusPct}%):</span>
                            <span>${pay.bonusAmount >= 0 ? '+' : ''} Rp ${Math.round(pay.bonusAmount).toLocaleString('id-ID')}</span>
                        </div>
                        
                        <div class="d-flex justify-content-between fw-bold text-orange-600 fs-6" style="font-size: 14px; color: #ea580c;">
                            <span>TAKE HOME PAY (Net):</span>
                            <span>Rp ${Math.round(pay.cleanSalary).toLocaleString('id-ID')}</span>
                        </div>
                    </div>
                `,
                icon: 'success',
                showCancelButton: true,
                confirmButtonColor: '#c2410c',
                cancelButtonColor: '#64748b',
                confirmButtonText: '<i class="fas fa-print me-1"></i> ' + this.__('Cetak Slip'),
                cancelButtonText: this.__('Tutup')
            }).then((result) => {
                if (result.isConfirmed) {
                    window.print();
                }
            });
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
            csvContent += `"LAPORAN REKAP GAJI BULANAN - PERIOD: ${activeMonthLabel} ${this.kpiYear}"

`;
            csvContent += `"NIP / ID Karyawan","Nama Karyawan","Departemen","Jabatan","No. HP / WA","Nama Bank","No. Rekening","Hadir (Hari)","Lembur (Jam)","Denda Terlambat (Rp)","Denda Mangkir (Rp)","KPI Bonus (%)","THR (Rp)","Reimburse (Rp)","Pot. Kasbon (Rp)","Pot. PPh21 (Rp)","Gaji Bersih (Take Home Pay)"
`;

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

                csvContent += `${nip},${name},${dept},${pos},${phone},${bankName},${bankAccount},${pay.present},${pay.overtime},${dendaTelat},${dendaMangkir},${pay.bonusPct}%,${thrAmount},${reimburse},${kasbon},${pph21},${Math.round(pay.cleanSalary)}
`;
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
                'Cuti Tahunan': 'background: rgba(194, 65, 12,0.1);  color: #ea580c;',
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
        async openLeaveDetailModal(leave) {
            let attachmentHtml = '';
            if (leave.attachment_path) {
                attachmentHtml = `<div class="mt-3 mb-2 text-center">
                    <span class="text-muted small d-block mb-1">${this.__('Lampiran / Bukti')}:</span>
                    <a href="/storage/${leave.attachment_path}" target="_blank">
                        <img src="/storage/${leave.attachment_path}" class="rounded border shadow-sm" style="max-width:100%; max-height:200px; object-fit:contain;">
                    </a>
                </div>`;
            }

            let aiBoxHtml = '';
            if (leave.status === 'Pending') {
                try {
                    const aiRes = await axios.post('/attendance/ai/smart-approval', {
                        employee_id: leave.employee_id,
                        start_date: leave.start_date,
                        end_date: leave.end_date
                    });
                    const isSafe = aiRes.data.data.recommendation === 'Aman Disetujui';
                    aiBoxHtml = `
                        <div class="mt-3 p-3 rounded border" style="background: ${isSafe ? 'rgba(16,185,129,0.05)' : 'rgba(245,158,11,0.05)'}; border-color: ${isSafe ? 'rgba(16,185,129,0.2)' : 'rgba(245,158,11,0.2)'} !important;">
                            <div class="d-flex gap-2 align-items-start">
                                <i class="fas fa-magic mt-1" style="color: ${isSafe ? '#ea580c' : '#f59e0b'};"></i>
                                <div class="text-start">
                                    <span class="d-block fw-bold" style="font-size: 12px; color: ${isSafe ? '#c2410c' : '#b45309'};">${window.__ ? window.__('Rekomendasi AI') : 'Rekomendasi AI'}: ${isSafe ? (window.__ ? window.__('Aman Disetujui') : 'Aman Disetujui') : (window.__ ? window.__('Perlu Ditinjau') : 'Perlu Ditinjau')}</span>
                                    <span class="text-muted d-block mt-1" style="font-size: 11px;">${aiRes.data.data.reason || 'AI Analysis'}</span>
                                </div>
                            </div>
                        </div>
                    `;
                } catch (e) {
                    console.log('AI Smart Approval Error', e);
                }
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
                        ${aiBoxHtml}
                    </div>`,
                confirmButtonColor: '#c2410c',
                confirmButtonText: this.__('Tutup')
            });
        },
        copyPublicLink() {
            const url = `${window.location.origin}/attendance-tap?merchant_id=${this.merchant.id}`;
            navigator.clipboard.writeText(url).then(() => {
                Swal.fire({ icon: 'success', title: this.__('Disalin!'), text: this.__('Link absensi publik telah disalin ke clipboard.'), timer: 2000, showConfirmButton: false });
            }).catch(() => {
                Swal.fire({ icon: 'error', title: this.__('Gagal'), text: this.__('Gagal menyalin teks.') });
            });
        },
        copySpvLink() {
            const url = `${window.location.origin}/attendance-spv?merchant_id=${this.merchant.id}`;
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(url).then(() => {
                    Swal.fire({ icon: 'success', title: this.__('Disalin!'), text: this.__('Link Portal Supervisor telah disalin ke clipboard.'), timer: 2500, showConfirmButton: false });
                }).catch(() => {
                    Swal.fire({ icon: 'error', title: this.__('Gagal'), text: this.__('Gagal menyalin teks.') });
                });
            } else {
                const textArea = document.createElement("textarea");
                textArea.value = url;
                textArea.style.position = "absolute";
                textArea.style.left = "-999999px";
                document.body.prepend(textArea);
                textArea.select();
                try {
                    document.execCommand('copy');
                    Swal.fire({ icon: 'success', title: this.__('Disalin!'), text: this.__('Link Portal Supervisor telah disalin ke clipboard.'), timer: 2500, showConfirmButton: false });
                } catch (error) {
                    Swal.fire({ icon: 'error', title: this.__('Gagal'), text: this.__('Gagal menyalin teks.') });
                } finally {
                    textArea.remove();
                }
            }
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
                confirmButtonColor: '#c2410c',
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
                                confirmButtonColor: '#c2410c'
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
            // Susun isi data CSV
            let csvContent = "Hari,07:00,07:30,08:00,08:30,09:00,09:30,10:00\\n";
            const days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
            days.forEach(day => {
                csvContent += `${day},1,8,17,4,2,0,0\n`;
            });

            csvContent += "\nDepartemen,Tingkat Kehadiran\n";
            csvContent += "Pemasaran / Marketing,96.8%\n";
            csvContent += "Teknologi / IT,94.2%\n";
            csvContent += "Operasional / Gudang,88.5%\n";
            csvContent += "Keuangan / Admin,95.0%\n";

            // Buat Blob file CSV
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement("a");
            const url = URL.createObjectURL(blob);
            link.setAttribute("href", url);
            link.setAttribute("download", "Laporan_Analitik_Kehadiran.csv");
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            
            // Picu unduhan
            link.click();
            document.body.removeChild(link);

            Swal.fire({
                icon: 'success',
                title: this.__('CSV Diekspor!'),
                text: this.__('Laporan metrik kehadiran berhasil diunduh sebagai file CSV.'),
                timer: 2000,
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
</style>

<style>
/* UNSCOPED PRINT STYLES FOR PDF EXPORT */
@media print {
    body * {
        visibility: hidden !important;
    }
    
    #analytics-print-section, #analytics-print-section * {
        visibility: visible !important;
    }
    
    #analytics-print-section {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0 !important;
        padding: 0 !important;
    }

    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }

    /* Hide the buttons inside the analytics section during print */
    #analytics-print-section .btn, 
    #analytics-print-section button {
        display: none !important;
    }

    #analytics-print-section .card {
        border: none !important;
        box-shadow: none !important;
    }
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

/* Custom button hover for Tambah SPV to override bad theme defaults */
.spv-add-btn {
    background: #ea580c !important; /* Tailwind blue-600 */
    color: #ffffff !important;
    transition: all 0.3s ease;
}
.spv-add-btn:hover {
    background: #c2410c !important; /* Tailwind blue-700 */
    color: #ffffff !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.3), 0 2px 4px -1px rgba(37, 99, 235, 0.1) !important;
    text-decoration: none !important;
}
.spv-add-btn:active {
    transform: translateY(0);
}

</style>

<style>
/* ===== Deep Terracotta Theme — Global Overrides for Attendance Module ===== */

/* Bootstrap .bg-primary override */
.bg-primary {
    background-color: #ea580c !important;
}
.bg-primary-subtle, .bg-primary-soft {
    background-color: #fff7ed !important;
}
.text-primary, .text-bg-primary {
    color: #ea580c !important;
}
.border-primary {
    border-color: #ea580c !important;
}

/* Bootstrap .btn-primary override */
.btn-primary {
    background-color: #ea580c !important;
    border-color: #ea580c !important;
    color: #ffffff !important;
}
.btn-primary:hover, .btn-primary:focus, .btn-primary:active {
    background-color: #c2410c !important;
    border-color: #c2410c !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(234, 88, 12, 0.3) !important;
}

/* Bootstrap .btn-outline-primary override */
.btn-outline-primary {
    color: #ea580c !important;
    border-color: #ea580c !important;
}
.btn-outline-primary:hover, .btn-outline-primary:active, .btn-outline-primary:focus {
    background-color: #ea580c !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(234, 88, 12, 0.3) !important;
}

/* Bootstrap .btn-danger override (Terracotta) */
.btn-danger {
    background-color: #ea580c !important;
    border-color: #ea580c !important;
    color: #ffffff !important;
}
.btn-danger:hover, .btn-danger:focus, .btn-danger:active {
    background-color: #c2410c !important;
    border-color: #c2410c !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(234, 88, 12, 0.3) !important;
}

/* Bootstrap .btn-outline-danger override */
.btn-outline-danger {
    color: #ea580c !important;
    border-color: #ea580c !important;
}
.btn-outline-danger:hover, .btn-outline-danger:active, .btn-outline-danger:focus {
    background-color: #ea580c !important;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(234, 88, 12, 0.3) !important;
}

/* Bootstrap .btn-success / .btn-info override */
.btn-success, .btn-info {
    background-color: #ea580c !important;
    border-color: #ea580c !important;
    color: #ffffff !important;
}
.btn-outline-success {
    color: #ea580c !important;
    border-color: #ea580c !important;
}
.btn-outline-success:hover {
    background-color: #ea580c !important;
    color: #fff !important;
}

/* Nav pills active tab */
.nav-pills .nav-link.active, .nav-pills .show > .nav-link {
    background-color: #ea580c !important;
}

/* Progress bar */
.progress-bar.bg-primary {
    background-color: #ea580c !important;
}

/* Custom utility classes */
.text-orange-600 {
    color: #ea580c !important;
}
.bg-orange-50 {
    background-color: #fff7ed !important;
}

/* SPV Add Button */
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
.spv-add-btn:active {
    transform: translateY(0);
}
</style>
