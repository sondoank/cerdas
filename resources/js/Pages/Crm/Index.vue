<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            
            <!-- Sleek Tab Bar (Shared Component) -->
            <CrmTabs current="overview" />


            <!-- Premium Quick Actions Hub (Pusat Kendali Aksi Cepat) -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="d-flex align-items-center justify-content-between mb-3" style="cursor:pointer;" @click="showQuickActions = !showQuickActions">
                        <h5 class="fw-bold mb-0 text-dark d-flex align-items-center">
                            <i class="fas fa-bolt text-warning me-2 animate-bounce"></i> 
                            {{ __('Pusat Kendali & Aksi Cepat') }}
                        </h5>
                        <button class="btn btn-sm btn-outline-secondary border-0 text-muted p-1">
                            <i class="fas" :class="showQuickActions ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                        </button>
                    </div>
                    <div v-show="showQuickActions" class="row g-3">
                        <div class="col-xl-3 col-md-6 col-sm-6">
                            <div @click="navigate('/crm/blast')" class="quick-action-card shadow-sm">
                                <div class="action-glow"></div>
                                <div class="action-icon bg-gradient-blue"><i class="fas fa-paper-plane"></i></div>
                                <div class="action-details">
                                    <h6>{{ __('Kirim Blast Pesan') }}</h6>
                                    <p>{{ __('Kirim broadcast massal aman ke ribuan kontak.') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-6">
                            <div @click="navigate('/crm/schedule')" class="quick-action-card shadow-sm">
                                <div class="action-glow"></div>
                                <div class="action-icon bg-gradient-orange"><i class="fas fa-clock"></i></div>
                                <div class="action-details">
                                    <h6>{{ __('Jadwal Pengiriman') }}</h6>
                                    <p>{{ __('Atur otomatisasi pesan di waktu spesifik.') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-6">
                            <div @click="navigate('/crm/continous')" class="quick-action-card shadow-sm">
                                <div class="action-glow"></div>
                                <div class="action-icon bg-gradient-purple"><i class="fas fa-sync-alt"></i></div>
                                <div class="action-details">
                                    <h6>{{ __('Kampanye Berkala') }}</h6>
                                    <p>{{ __('Buat pengiriman pesan berantai teratur.') }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 col-sm-6">
                            <div @click="navigate('/crm/contact')" class="quick-action-card shadow-sm">
                                <div class="action-glow"></div>
                                <div class="action-icon bg-gradient-emerald"><i class="fas fa-address-book"></i></div>
                                <div class="action-details">
                                    <h6>{{ __('Kelola Kontak & Leads') }}</h6>
                                    <p>{{ __('Import database Excel & kelompokkan label.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Section (100% CRM & WhatsApp Focused) -->
            <div class="row section-stats mb-4">
                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-6 mb-4">
                    <div class="stat-card card-gradient-blue h-100">
                        <div class="card-content">
                            <div class="icon-box"><i class="fas fa-mobile-alt"></i></div>
                            <div class="stat-info">
                                <span class="stat-label">{{ __('Device WhatsApp') }}</span>
                                <h2 class="stat-value">{{ deviceCount }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-6 mb-4">
                    <div class="stat-card card-gradient-emerald h-100">
                        <div class="card-content">
                            <div class="icon-box"><i class="fas fa-robot"></i></div>
                            <div class="stat-info">
                                <span class="stat-label">{{ __('Konfigurasi AI') }}</span>
                                <h2 class="stat-value">{{ settingAiCount }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-6 mb-4">
                    <div class="stat-card card-gradient-purple h-100">
                        <div class="card-content">
                            <div class="icon-box"><i class="fas fa-address-book"></i></div>
                            <div class="stat-info">
                                <span class="stat-label">{{ __('Total Kontak CRM') }}</span>
                                <h2 class="stat-value">{{ totalContacts }}</h2>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-6 mb-4">
                    <div class="stat-card card-gradient-orange h-100">
                        <div class="card-content">
                            <div class="icon-box"><i class="fas fa-paper-plane"></i></div>
                            <div class="stat-info">
                                <span class="stat-label">{{ __('Antrian Blast Outbox') }}</span>
                                <h2 class="stat-value">{{ totalBlast }}</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tables Section -->
            <div class="row mt-2">
                <div class="col-lg-6 mb-4">
                    <div class="card modern-table-card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0"><i class="fas fa-list-alt me-2 text-primary"></i> {{ __('Device Active') }}</h5>
                            <span class="badge bg-soft-primary">{{ __('Live Status') }}</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <a-table
                                    class="modern-antd-table Stripped table-hover"
                                    :columns="deviceColumns"
                                    :data-source="deviceData"
                                    :pagination="devicePagination"
                                    @change="(pag) => { devicePagination.current = pag.current; devicePagination.pageSize = pag.pageSize; }"
                                >
                                    <template #bodyCell="{ column, record, index }">
                                        <template v-if="column.key === 'no'">
                                            <span class="fw-bold">{{ (devicePagination.current - 1) * devicePagination.pageSize + index + 1 }}</span>
                                        </template>

                                        <template v-if="column.key === 'device_id'">
                                            <div class="device-cell">
                                                <small class="text-muted d-block">{{ __('Server ID') }}: {{ record.server_id }}</small>
                                                <span class="fw-semibold text-dark">{{ record.label || __('Default Label') }}</span>
                                            </div>
                                        </template>

                                        <template v-if="column.key === 'info_device'">
                                            <div class="info-cell">
                                                <div class="d-flex align-items-center">
                                                    <i v-if="record.phone" class="fab fa-whatsapp text-success me-2"></i>
                                                    <span class="fw-bold me-2">{{ record.name || __('Menunggu...') }}</span>
                                                    <span class="status-indicator-dot" :class="record.phone ? 'status-connected' : 'status-disconnected'"></span>
                                                </div>
                                                <small class="text-muted">{{ record.phone || 'N/A' }}</small>
                                            </div>
                                        </template>

                                        <template v-if="column.key === 'Action'">
                                            <div v-if="record.exp_status === 1">
                                                <button
                                                    class="btn btn-primary btn-icon-round shadow-sm"
                                                    :title="__('Scan QR Code')"
                                                    @click="goToScanPage(record.id)"
                                                >
                                                    <i class="fa fa-qrcode"></i>
                                                </button>
                                            </div>
                                            <span v-else class="text-danger fw-bold"><i class="fa fa-times-circle"></i> {{ __('Expired') }}</span>
                                        </template>
                                    </template>
                                </a-table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card modern-table-card shadow-sm h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0"><i class="fas fa-robot me-2 text-emerald"></i> {{ __('Konfigurasi & Efisiensi AI') }}</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-7">
                                    <div class="ai-list-container">
                                        <div v-for="(record, index) in aiData.slice(0, 5)" :key="record.id || index" class="ai-list-item d-flex align-items-center mb-3">
                                            <div class="ai-avatar me-3">
                                                <i class="fas fa-robot text-emerald"></i>
                                            </div>
                                            <div class="ai-details-list flex-grow-1 min-w-0">
                                                <span class="d-block fw-bold text-dark text-truncate">{{ record.title || __("Konfigurasi Tanpa Nama") }}</span>
                                                <small class="text-muted d-block text-truncate">{{ record.prompt ? record.prompt : __('Respon otomatis asisten AI aktif.') }}</small>
                                            </div>
                                        </div>
                                        <div v-if="aiData.length === 0" class="text-center text-muted py-4">
                                            <i class="fas fa-robot fa-2x mb-2 text-muted"></i>
                                            <p class="small mb-0">{{ __('Belum ada AI yang dikonfigurasi') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5 text-center mt-3 mt-md-0 border-start-md">
                                    <div class="ai-chart-wrapper">
                                        <div class="ai-radial-progress" :style="`background: radial-gradient(closest-side, white 79%, transparent 80% 100%), conic-gradient(#10b981 ${aiEfficiency}%, #e2e8f0 0);`">
                                            <div class="ai-percentage-label">
                                                <span class="percent-num">{{ aiEfficiency }}%</span>
                                                <span class="percent-lbl">{{ __('Efisiensi') }}</span>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <h6 class="fw-bold mb-1 text-dark">{{ __('Respon Otomatis AI') }}</h6>
                                            <p class="small text-muted mb-0">{{ __('AI berhasil membalas secara instan tanpa delay.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dashboard Guide Section -->
            <div class="row mt-5 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                        <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center" style="cursor: pointer;" @click="showGuide = !showGuide">
                            <div>
                                <h5 class="fw-bold mb-0 text-primary">
                                    <i class="fas fa-lightbulb me-2"></i> {{ __('Mengenal CRM Kamu') }}
                                </h5>
                                <p class="text-muted small mt-1 mb-0">{{ __('Panduan singkat untuk memahami pusat kendali CRM & WhatsApp Automation') }}</p>
                            </div>
                            <button class="btn btn-sm btn-outline-secondary border-0 text-muted p-1">
                                <i class="fas" :class="showGuide ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                            </button>
                        </div>
                        <div v-show="showGuide" class="card-body px-4 pb-4">
                            <div class="row g-4">
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(59, 130, 246, 0.05); border: 1px dashed rgba(59, 130, 246, 0.2);">
                                        <h6 class="fw-bold mb-2">{{ __('Pesan & Broadcast') }}</h6>
                                        <p class="small text-muted mb-0">
                                            {{ __('Kirim pesan masal (broadcast/blast) ke ribuan kontak sekaligus dengan cepat dan aman langsung dari tab Pesan.') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(16, 185, 129, 0.05); border: 1px dashed rgba(16, 185, 129, 0.2);">
                                        <h6 class="fw-bold mb-2">{{ __('Penjadwalan Otomatis') }}</h6>
                                        <p class="small text-muted mb-0">
                                            {{ __('Jadwalkan pesan penting Anda agar terkirim otomatis di waktu tertentu atau berulang secara berkala menggunakan tab Terjadwal dan Berkala.') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(139, 92, 246, 0.05); border: 1px dashed rgba(139, 92, 246, 0.2);">
                                        <h6 class="fw-bold mb-2">{{ __('Template & Log') }}</h6>
                                        <p class="small text-muted mb-0">
                                            {{ __('Buat template pesan siap pakai untuk membalas cepat, serta pantau seluruh riwayat pengiriman secara transparan pada tab Log Aktivitas.') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="p-3 rounded-4 h-100" style="background: rgba(245, 158, 11, 0.05); border: 1px dashed rgba(245, 158, 11, 0.2);">
                                        <h6 class="fw-bold mb-2">{{ __('Manajemen Kontak') }}</h6>
                                        <p class="small text-muted mb-0">
                                            {{ __('Kelompokkan leads, import database pelanggan, dan kelola seluruh nomor kontak CRM Anda dengan rapi di tab Kontak.') }}
                                        </p>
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
import MainLayout from "@/Layouts/MainLayout.vue";
import CrmTabs from "@/Components/CrmTabs.vue";
import { router } from "@inertiajs/vue3";

export default {
    components: {
        MainLayout,
        CrmTabs,
    },
    props: [
        "deviceCount",
        "userCount",
        "settingAiCount",
        "productCount",
        "devices",
        "aiSettings",
        "referralCount",
        "totalKomisi",
        "totalContacts",
        "totalBlast",
        "exp",
        "aiEfficiency",
    ],
    data() {
        return {
            isLoading: false,
            showQuickActions: false,
            showGuide: false,
            devicePagination: {
                current: 1,
                pageSize: 5,
                showSizeChanger: false,
            },
            aiPagination: {
                current: 1,
                pageSize: 5,
                showSizeChanger: false,
            },
        };
    },
    computed: {
        deviceColumns() {
            return [
                { title: this.__("No"), key: "no", width: '60px' },
                { title: this.__("Device Info"), key: "device_id" },
                { title: this.__("Connected To"), key: "info_device" },
                { title: this.__("Action"), key: "Action", width: '100px', align: 'center' },
            ];
        },
        aiColumns() {
            return [
                { title: this.__("No"), key: "no", width: '60px' },
                { title: this.__("Configuration Detail"), key: "setting_ai" },
            ];
        },
        deviceData() { return this.devices || []; },
        aiData() { return this.aiSettings || []; },
        formattedKomisi() {
            if (!this.totalKomisi) return "Rp 0";
            if (typeof this.totalKomisi === 'string' && this.totalKomisi.includes('Rp')) return this.totalKomisi;
            return "Rp " + Number(this.totalKomisi).toLocaleString("id-ID");
        },
    },
    methods: {
        navigate(url) {
            router.visit(url);
        },
        goToScanPage(id) {
            router.visit(`/device/${id}`);
        },
    },
    mounted() {
        console.log('CRM Page Loaded');
        router.on("start", () => { this.isLoading = true; });
        router.on("finish", () => { this.isLoading = false; });
    }
};
</script>

<style scoped>
/* Main Dashboard Wrapper */
.dashboard-modern {
    background-color: #f8f9fa;
    min-height: 100vh;
}

/* Quick Actions Hub Styling */
.quick-action-card {
    background: rgba(255, 255, 255, 0.85);
    border: 1px solid rgba(226, 232, 240, 0.8);
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
    backdrop-filter: blur(10px);
}

.quick-action-card:hover {
    transform: translateY(-5px);
    border-color: rgba(59, 130, 246, 0.3);
    box-shadow: 0 12px 24px -5px rgba(59, 130, 246, 0.15) !important;
    background: #ffffff;
}

.action-glow {
    position: absolute;
    width: 100px;
    height: 100px;
    background: radial-gradient(circle, rgba(59, 130, 246, 0.08) 0%, rgba(255, 255, 255, 0) 70%);
    top: -50px;
    right: -50px;
    transition: all 0.4s ease;
}

.quick-action-card:hover .action-glow {
    width: 150px;
    height: 150px;
    top: -30px;
    right: -30px;
}

.action-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: white;
    flex-shrink: 0;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
}

.action-details h6 {
    font-weight: 700;
    margin-bottom: 4px;
    color: #1e293b;
    font-size: 14px;
}

.action-details p {
    font-size: 11px;
    color: #64748b;
    margin: 0;
    line-height: 1.45;
}

/* Gradients for Action Icons */
.bg-gradient-blue { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
.bg-gradient-orange { background: linear-gradient(135deg, #f97316, #c2410c); }
.bg-gradient-purple { background: linear-gradient(135deg, #a855f7, #6b21a8); }
.bg-gradient-emerald { background: linear-gradient(135deg, #10b981, #047857); }

.animate-bounce {
    animation: bounce-subtle 2s infinite;
}

@keyframes bounce-subtle {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-4px); }
}

/* Live Connection Indicator dot styling */
.status-indicator-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
    position: relative;
}
.status-connected {
    background-color: #10b981;
    box-shadow: 0 0 8px #10b981;
}
.status-disconnected {
    background-color: #ef4444;
    box-shadow: 0 0 8px #ef4444;
}

/* AI Radial Progress Styling */
.ai-list-container {
    padding: 5px 0;
}

.ai-list-item {
    background: #f8fafc;
    border: 1px solid #edf2f7;
    border-radius: 12px;
    padding: 10px 14px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.ai-list-item:hover {
    background: #ffffff;
    border-color: rgba(16, 185, 129, 0.3);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.08);
    transform: translateX(4px);
}

.ai-avatar {
    width: 36px;
    height: 36px;
    background: rgba(16, 185, 129, 0.08);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
    transition: all 0.3s ease;
}

.ai-list-item:hover .ai-avatar {
    background: #10b981;
}

.ai-list-item:hover .ai-avatar i {
    color: #ffffff !important;
}

.ai-details-list span {
    font-size: 13px;
    font-weight: 700;
    color: #1e293b;
}

.ai-details-list small {
    font-size: 11px;
    color: #64748b;
}

.ai-chart-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 10px;
}

.ai-radial-progress {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: radial-gradient(closest-side, white 79%, transparent 80% 100%),
                conic-gradient(#10b981 98.4%, #e2e8f0 0);
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 10px rgba(16, 185, 129, 0.1);
    position: relative;
    animation: rotate-in-subtle 1.5s ease-out;
}

.ai-percentage-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.percent-num {
    font-size: 22px;
    font-weight: 800;
    color: #10b981;
    line-height: 1;
}

.percent-lbl {
    font-size: 9px;
    color: #64748b;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-top: 4px;
}

@keyframes rotate-in-subtle {
    from { transform: rotate(-90deg) scale(0.9); opacity: 0; }
    to { transform: rotate(0) scale(1); opacity: 1; }
}

@media (min-width: 768px) {
    .border-start-md {
        border-left: 1px solid #f1f5f9;
    }
}

/* Typography Enhancements */
.text-gradient {
    background: linear-gradient(45deg, #4e54c8, #8f94fb);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}

.text-emerald { color: #10b981 !important; }

/* Expiry Alert (Glassmorphism inspired) */
.expiry-alert {
    background: rgba(255, 255, 255, 0.82);
    border-left: 5px solid #ef4444;
    border-radius: 12px;
    backdrop-filter: blur(8px);
    overflow: hidden;
}

.alert-icon {
    font-size: 1.5rem;
    color: #ef4444;
    padding-right: 15px;
}

/* Stat Cards Styling */
.stat-card {
    border: none;
    border-radius: 16px;
    padding: 24px;
    color: white;
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
    position: relative;
    overflow: hidden;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -20%;
    width: 150px;
    height: 150px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
}

.card-content {
    display: flex;
    align-items: center;
    position: relative;
    z-index: 1;
}

.icon-box {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-right: 18px;
}

.stat-info {
    flex-grow: 1;
}

.stat-label {
    font-size: 0.85rem;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.5px;
    opacity: 0.9;
    display: block;
    margin-bottom: 4px;
}

.stat-value {
    font-size: 1.5rem;
    font-weight: 800;
    margin: 0;
}

/* Gradient Variants */
.card-gradient-blue { background: linear-gradient(135deg, #1e3a8a, #3b82f6); }
.card-gradient-purple { background: linear-gradient(135deg, #581c87, #a855f7); }
.card-gradient-emerald { background: linear-gradient(135deg, #064e3b, #10b981); }
.card-gradient-orange { background: linear-gradient(135deg, #7c2d12, #f97316); }
.card-gradient-indigo { background: linear-gradient(135deg, #312e81, #6366f1); }
.card-gradient-rose { background: linear-gradient(135deg, #881337, #f43f5e); }

/* Table Section Styling */
.modern-table-card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
}

.modern-table-card .card-header {
    background-color: #fff;
    border-bottom: 1px solid #f1f5f9;
    padding: 20px 24px;
}

.bg-soft-primary { background-color: #e0e7ff; color: #4338ca; font-weight: 600; }

.btn-icon-round {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
}

/* Ant Design Table Customization */
:deep(.modern-antd-table .ant-table-thead > tr > th) {
    background-color: #f8fafc;
    font-weight: 700;
    color: #475569;
    border-bottom: 2px solid #e2e8f0;
}

:deep(.modern-antd-table .ant-table-tbody > tr > td) {
    padding: 16px 24px;
}

/* Animations */
.pulse-animation {
    animation: pulse-red 2s infinite;
}

@keyframes pulse-red {
    0% { transform: scale(0.95); opacity: 0.7; }
    50% { transform: scale(1.1); opacity: 1; }
    100% { transform: scale(0.95); opacity: 0.7; }
}

/* Mobile Responsive Adjustments */
@media (max-width: 768px) {
    .page-header { text-align: left; margin-bottom: 20px !important; }
    .stat-card { padding: 12px 10px; margin-bottom: 12px !important; border-radius: 12px; }
    .stat-card::before { width: 80px; height: 80px; }
    .icon-box { width: 32px; height: 32px; font-size: 14px; margin-right: 8px; border-radius: 8px; }
    .stat-label { font-size: 0.65rem; margin-bottom: 2px; }
    .stat-value { font-size: 1.05rem; }
    .text-gradient { font-size: 1.4rem; }
    .content.container-fluid { padding-left: 10px; padding-right: 10px; }
    .section-stats .row { margin-left: -5px; margin-right: -5px; }
    .section-stats [class*="col-"] { padding-left: 5px; padding-right: 5px; }
}
</style>
