<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import PortalLayout from '@/Layouts/PortalLayout.vue';
import Swal from 'sweetalert2';
import { ref, computed } from 'vue';
import VueApexCharts from 'vue3-apexcharts';
import VueFeather from 'vue-feather';

const props = defineProps({
    user: Object,
    devices: Array,
    metaTemplates: Array,
    credits: Number,
    stats: Object,
    logs: Array
});

const activeTab = ref('monitoring');

// ApexCharts Configuration
const chartOptions = {
    chart: {
        id: 'otp-trend',
        toolbar: { show: false },
        sparkline: { enabled: false },
    },
    stroke: { curve: 'smooth', width: 3 },
    fill: {
        type: 'gradient',
        gradient: {
            shadeIntensity: 1,
            opacityFrom: 0.45,
            opacityTo: 0.05,
            stops: [20, 100, 100, 100]
        }
    },
    colors: ['#3b82f6'],
    xaxis: {
        categories: props.stats.chart_labels,
        axisBorder: { show: false },
        axisTicks: { show: false },
    },
    yaxis: { show: false },
    grid: { show: false },
    dataLabels: { enabled: false },
    tooltip: { x: { show: true }, marker: { show: false } }
};

const chartSeries = [{
    name: 'OTP Terkirim',
    data: props.stats.chart_data
}];

const form = useForm({
    otp_device_id: props.user.otp_device_id || '',
    otp_template_id: props.user.otp_template_id || '',
    otp_rate_limit: props.user.otp_rate_limit || 5,
    otp_expiry: props.user.otp_expiry || 5,
    otp_length: props.user.otp_length || 6,
    webhook_url: props.user.webhook_url || '',
});

const isVisible = ref(false);
const isSeeding = ref(false);

const seedTemplates = () => {
    Swal.fire({
        title: __('Buat 8 Template OTP Lengkap?'),
        text: __("Sistem akan mendaftarkan 8 variasi template OTP resmi (Login, Registrasi, Transaksi, Lupa Password, dll) ke akun Anda."),
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        confirmButtonText: __('Ya, Buat Paket Lengkap!'),
        cancelButtonText: __('Batal')
    }).then((result) => {
        if (result.isConfirmed) {
            isSeeding.value = true;
            router.post(route('client.portal.otp.seed'), {}, {
                onSuccess: () => {
                    isSeeding.value = false;
                    Swal.fire(__('Berhasil!'), __('8 Template OTP Premium telah ditambahkan.'), 'success');
                },
                onError: () => {
                    isSeeding.value = false;
                }
            });
        }
    });
};

const generateKey = () => {
    Swal.fire({
        title: __('Generate API Key Baru?'),
        text: __("Key lama tidak akan bisa digunakan lagi!"),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3b82f6',
        cancelButtonColor: '#6b7280',
        confirmButtonText: __('Ya, Generate!'),
        cancelButtonText: __('Batal')
    }).then((result) => {
        if (result.isConfirmed) {
            router.post(route('client.portal.otp.key'), {}, {
                onSuccess: () => {
                    Swal.fire(__('Berhasil!'), __('API Key baru telah aktif.'), 'success');
                }
            });
        }
    });
};

const submit = () => {
    form.post(route('client.portal.otp.update'), {
        onSuccess: () => {
            Swal.fire({
                title: __('Tersimpan!'),
                text: __('Pengaturan OTP Anda telah diperbarui.'),
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
};

const copyToClipboard = (text) => {
    navigator.clipboard.writeText(text);
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: __('Berhasil disalin!'),
        showConfirmButton: false,
        timer: 1500
    });
};

const testSend = () => {
    if (!form.otp_device_id || !form.otp_template_id) {
        return Swal.fire(__('Oops!'), __('Pilih Device dan Template dulu ya untuk ngetes.'), 'warning');
    }

    Swal.fire({
        title: __('Test Kirim OTP'),
        text: __('Masukkan nomor WhatsApp Anda untuk simulasi pengiriman:'),
        input: 'text',
        inputValue: '62',
        inputAttributes: { autocapitalize: 'off' },
        showCancelButton: true,
        confirmButtonText: __('Kirim Sekarang!'),
        showLoaderOnConfirm: true,
        preConfirm: (phone) => {
            return axios.post(route('client.portal.otp.test'), { phone: phone })
                .then(response => {
                    if (!response.data.success) throw new Error(response.data.message);
                    return response.data;
                })
                .catch(error => {
                    Swal.showValidationMessage(`Request failed: ${error.message}`);
                });
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire(__('Berhasil!'), __('OTP simulasi sedang meluncur ke WA Anda.'), 'success');
        }
    });
};

const getDeviceStatusColor = (id) => {
    const dev = props.devices.find(d => d.id === id);
    if (!dev) return 'bg-secondary';
    return dev.status === 'CONNECTED' || dev.status === 'ONLINE' ? 'bg-success' : 'bg-danger';
};

const selectedTemplateContent = computed(() => {
    if (!form.otp_template_id) return null;
    const template = props.metaTemplates.find(t => t.id === form.otp_template_id);
    if (!template) return null;
    
    const components = typeof template.components === 'string' ? JSON.parse(template.components) : template.components;
    const body = components.find(c => c.type === 'BODY');
    if (!body) return 'Template content not found';

    return body.text.replace(/\*(.*?)\*/g, '<strong>$1</strong>');
});

const formatDate = (dateString) => {
    const d = new Date(dateString);
    return d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' ' + d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' });
};

const maskPhone = (phone) => {
    if (!phone) return '-';
    return phone.substring(0, 5) + 'xxxx' + phone.substring(phone.length - 3);
};

const getStatusBadge = (status) => {
    if (status == 1) return '<span class="badge bg-success-subtle text-success border border-success-subtle xxx-small">SENT</span>';
    if (status == 2) return '<span class="badge bg-danger-subtle text-danger border border-danger-subtle xxx-small">FAILED</span>';
    return '<span class="badge bg-warning-subtle text-warning border border-warning-subtle xxx-small">PENDING</span>';
};
</script>

<template>
    <PortalLayout>
        <Head title="Pengaturan OTP & API" />

        <div v-if="user.is_otp_active" class="container-fluid py-4 px-0">
            <!-- Header Section -->
            <div class="mb-4 d-flex justify-content-between align-items-center px-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1">{{ __('Pengaturan OTP & API Official') }}</h4>
                    <p class="text-muted x-small mb-0">{{ __('Kelola infrastruktur verifikasi WhatsApp Official Anda.') }}</p>
                </div>
                <div class="d-flex align-items-center bg-white shadow-sm rounded-pill px-3 py-2 border animate__animated animate__fadeIn">
                    <span class="status-pulse-green me-2"></span>
                    <span class="xxx-small fw-bold text-success uppercase tracking-wider">{{ __('System Live Monitoring') }}</span>
                </div>
            </div>

            <!-- Tab Navigation -->
            <div class="mb-4 px-4">
                <div class="nav-tabs-wrapper bg-white shadow-sm rounded-4 p-2 d-inline-flex border border-light">
                    <button @click="activeTab = 'monitoring'" 
                        class="tab-btn px-4 py-2 rounded-3 transition-all d-flex align-items-center"
                        :class="activeTab === 'monitoring' ? 'active bg-primary text-white shadow-sm' : 'text-muted'"
                    >
                        <vue-feather type="activity" size="14" class="me-2"></vue-feather>
                        {{ __('Monitor & Riwayat') }}
                    </button>
                    <button @click="activeTab = 'config'" 
                        class="tab-btn px-4 py-2 rounded-3 transition-all d-flex align-items-center"
                        :class="activeTab === 'config' ? 'active bg-primary text-white shadow-sm' : 'text-muted'"
                    >
                        <vue-feather type="settings" size="14" class="me-2"></vue-feather>
                        {{ __('Konfigurasi OTP') }}
                    </button>
                    <button @click="activeTab = 'developer'" 
                        class="tab-btn px-4 py-2 rounded-3 transition-all d-flex align-items-center"
                        :class="activeTab === 'developer' ? 'active bg-primary text-white shadow-sm' : 'text-muted'"
                    >
                        <vue-feather type="code" size="14" class="me-2"></vue-feather>
                        {{ __('Portal Pengembang') }}
                    </button>
                </div>
            </div>

            <div class="">
                <!-- TAB 1: MONITORING & LOGS -->
                <div v-if="activeTab === 'monitoring'" class="animate__animated animate__fadeInUp">
                    <!-- Stat Cards Row Premium -->
                    <div class="row g-3 mb-4">
                        <!-- Total Sent Card -->
                        <div class="col-md-3">
                            <div class="card border-0 rounded-4 overflow-hidden shadow-premium-lg h-100 transition-all hover-translate-y" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
                                <div class="card-body p-3 p-lg-4 position-relative">
                                    <div class="position-absolute top-0 end-0 p-3 opacity-10">
                                        <vue-feather type="send" size="54" class="text-white"></vue-feather>
                                    </div>
                                    <div class="d-flex align-items-center position-relative z-1">
                                        <div class="icon-shape-sm rounded-3 d-flex align-items-center justify-content-center me-3" style="background: rgba(255,255,255,0.2); width: 36px; height: 36px; min-width: 36px;">
                                            <vue-feather type="send" size="18" class="text-white"></vue-feather>
                                        </div>
                                        <div class="overflow-hidden">
                                            <p class="text-white-50 xxx-small mb-0 fw-bold text-uppercase tracking-widest d-flex align-items-center custom-tooltip" :data-tooltip="__('Total akumulasi seluruh pengiriman OTP sejak akun aktif.')">
                                                {{ __('Total OTP Sent') }}
                                            </p>
                                            <h4 class="fw-extrabold mb-0 mt-0 text-white text-truncate">{{ stats.total_sent?.toLocaleString() }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Delivered Card -->
                        <div class="col-md-3">
                            <div class="card border-0 rounded-4 overflow-hidden shadow-premium-lg h-100 transition-all hover-translate-y" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                                <div class="card-body p-3 p-lg-4 position-relative">
                                    <div class="position-absolute top-0 end-0 p-3 opacity-10">
                                        <vue-feather type="check-circle" size="54" class="text-white"></vue-feather>
                                    </div>
                                    <div class="d-flex align-items-center position-relative z-1">
                                        <div class="icon-shape-sm rounded-3 d-flex align-items-center justify-content-center me-3" style="background: rgba(255,255,255,0.2); width: 36px; height: 36px; min-width: 36px;">
                                            <vue-feather type="check-circle" size="18" class="text-white"></vue-feather>
                                        </div>
                                        <div class="overflow-hidden">
                                            <p class="text-white-50 xxx-small mb-0 fw-bold text-uppercase tracking-widest d-flex align-items-center custom-tooltip" :data-tooltip="__('Pesan yang telah berhasil diterima di perangkat pelanggan.')">
                                                {{ __('Delivered (Success)') }}
                                            </p>
                                            <h4 class="fw-extrabold mb-0 mt-0 text-white text-truncate">{{ stats.total_success?.toLocaleString() }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Failed Card -->
                        <div class="col-md-3">
                            <div class="card border-0 rounded-4 overflow-hidden shadow-premium-lg h-100 transition-all hover-translate-y" style="background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%);">
                                <div class="card-body p-3 p-lg-4 position-relative">
                                    <div class="position-absolute top-0 end-0 p-3 opacity-10">
                                        <vue-feather type="alert-circle" size="54" class="text-white"></vue-feather>
                                    </div>
                                    <div class="d-flex align-items-center position-relative z-1">
                                        <div class="icon-shape-sm rounded-3 d-flex align-items-center justify-content-center me-3" style="background: rgba(255,255,255,0.2); width: 36px; height: 36px; min-width: 36px;">
                                            <vue-feather type="alert-circle" size="18" class="text-white"></vue-feather>
                                        </div>
                                        <div class="overflow-hidden">
                                            <p class="text-white-50 xxx-small mb-0 fw-bold text-uppercase tracking-widest d-flex align-items-center custom-tooltip" :data-tooltip="__('Gagal kirim. Umumnya karena nomor tidak valid atau limit tercapai.')">
                                                {{ __('Failed Attempts') }}
                                            </p>
                                            <h4 class="fw-extrabold mb-0 mt-0 text-white text-truncate">{{ stats.total_failed?.toLocaleString() }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Success Rate Card -->
                        <div class="col-md-3">
                            <div class="card border-0 rounded-4 overflow-hidden shadow-premium-lg h-100 transition-all hover-translate-y" style="background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);">
                                <div class="card-body p-3 p-lg-4 position-relative">
                                    <div class="position-absolute top-0 end-0 p-3 opacity-10">
                                        <vue-feather type="percent" size="54" class="text-white"></vue-feather>
                                    </div>
                                    <div class="d-flex align-items-center position-relative z-1">
                                        <div class="icon-shape-sm rounded-3 d-flex align-items-center justify-content-center me-3" style="background: rgba(255,255,255,0.2); width: 36px; height: 36px; min-width: 36px;">
                                            <vue-feather type="percent" size="18" class="text-white"></vue-feather>
                                        </div>
                                        <div class="overflow-hidden">
                                            <p class="text-white-50 xxx-small mb-0 fw-bold text-uppercase tracking-widest d-flex align-items-center custom-tooltip" :data-tooltip="__('Persentase keberhasilan pengiriman dari total upaya.')">
                                                {{ __('Success Rate') }}
                                            </p>
                                            <h4 class="fw-extrabold mb-0 mt-0 text-white text-truncate">{{ stats.success_rate }}%</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mb-4">
                        <!-- Chart Column -->
                        <div class="col-lg-12">
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-header bg-white border-bottom border-light p-4 d-flex align-items-center">
                                    <vue-feather type="bar-chart-2" size="16" class="me-2 text-primary"></vue-feather>
                                    <h6 class="fw-bold mb-0 text-dark">{{ __('Tren Pengiriman 7 Hari Terakhir') }}</h6>
                                    <div class="has-tooltip ms-1">
                                        <vue-feather type="help-circle" size="12" class="text-muted opacity-50 cursor-pointer"></vue-feather>
                                        <span class="tooltip-text">{{ __('Statistik volume harian untuk memantau trafik OTP Anda.') }}</span>
                                    </div>
                                </div>
                                <div class="card-body p-4">
                                    <div style="height: 250px;">
                                        <VueApexCharts 
                                            type="area" 
                                            height="100%" 
                                            :options="chartOptions" 
                                            :series="chartSeries" 
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4">
                        <!-- Riwayat Table -->
                        <div class="col-12">
                            <div class="card border-0 shadow-sm rounded-4">
                                <div class="card-header bg-white border-bottom border-light p-4 d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <vue-feather type="list" size="16" class="me-2 text-primary"></vue-feather>
                                        <h6 class="fw-bold mb-0 text-dark">{{ __('Log Transaksi OTP (Terbaru)') }}</h6>
                                    </div>
                                    <Link :href="route('client.portal.campaign.history')" class="btn btn-link text-primary x-small fw-bold text-decoration-none">{{ __('LIHAT SEMUA DATA') }}</Link>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle mb-0">
                                            <thead class="bg-light">
                                                <tr>
                                                    <th class="ps-4 xxx-small fw-bold text-muted uppercase py-3">{{ __('Waktu Transaksi') }}</th>
                                                    <th class="xxx-small fw-bold text-muted uppercase py-3">{{ __('Tujuan (ID 🇮🇩)') }}</th>
                                                    <th class="xxx-small fw-bold text-muted uppercase py-3">{{ __('Kode OTP') }}</th>
                                                    <th class="xxx-small fw-bold text-muted uppercase py-3">{{ __('Status') }}</th>
                                                    <th class="text-end pe-4 xxx-small fw-bold text-muted uppercase py-3">{{ __('Device Senders') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="log in logs" :key="log.id" class="transition-all hover-row">
                                                    <td class="ps-4 x-small text-dark fw-medium">{{ formatDate(log.created_at) }}</td>
                                                    <td class="x-small text-muted font-monospace d-flex align-items-center">
                                                        {{ maskPhone(log.phone) }}
                                                        <div class="has-tooltip ms-1">
                                                            <vue-feather type="shield" size="10" class="text-muted opacity-50 cursor-pointer"></vue-feather>
                                                            <span class="tooltip-text">{{ __('Nomor disensor sebagian demi privasi dan keamanan data (GDPR Compliance).') }}</span>
                                                        </div>
                                                    </td>
                                                    <td class="x-small"><span class="badge bg-light text-dark border font-monospace px-2">{{ log.otp_code }}</span></td>
                                                    <td v-html="getStatusBadge(log.status)"></td>
                                                    <td class="text-end pe-4 x-small text-muted italic">
                                                        <span :class="getDeviceStatusColor(log.device_id)" class="status-indicator-dot me-1"></span>
                                                        {{ devices.find(d => d.id === log.device_id)?.label || 'System' }}
                                                    </td>
                                                </tr>
                                                <tr v-if="logs.length === 0">
                                                    <td colspan="5" class="p-5 text-center text-muted x-small italic">{{ __('Belum ada pengiriman OTP hari ini.') }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: CONFIGURATION -->
                <div v-if="activeTab === 'config'" class="animate__animated animate__fadeInUp">
                    <div class="row g-4">
                        <div class="col-lg-7">
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-header bg-white border-bottom border-light p-4 d-flex align-items-center">
                                    <vue-feather type="sliders" size="16" class="me-2 text-primary"></vue-feather>
                                    <h6 class="fw-bold mb-0 text-dark">{{ __('Setup Pengiriman & Template') }}</h6>
                                </div>
                                <div class="card-body p-4">
                                    <form @submit.prevent="submit">
                                        <div class="row g-4">
                                            <div class="col-md-6">
                                                <label class="xxx-small fw-bold text-muted uppercase mb-2 d-flex align-items-center">
                                                    {{ __('Pilih Device Pengirim') }}
                                                    <div class="has-tooltip ms-1">
                                                        <vue-feather type="help-circle" size="14" class="text-primary opacity-50 cursor-pointer"></vue-feather>
                                                        <span class="tooltip-text">{{ __('Perangkat yang akan digunakan untuk mengirim pesan.') }}</span>
                                                    </div>
                                                </label>
                                                <div class="position-relative">
                                                    <select v-model="form.otp_device_id" class="form-select form-select-sm rounded-3 bg-light border-light px-3 ps-4">
                                                        <option value="">{{ __('Pilih Device...') }}</option>
                                                        <option v-for="device in devices" :key="device.id" :value="device.id">
                                                            {{ device.label }} ({{ device.status }})
                                                        </option>
                                                    </select>
                                                    <span :class="getDeviceStatusColor(form.otp_device_id)" class="status-indicator-dot position-absolute start-0 top-50 translate-middle-y ms-2"></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="xxx-small fw-bold text-muted uppercase mb-2 d-flex align-items-center">
                                                    {{ __('Pilih Template Meta (AUTH)') }}
                                                    <div class="has-tooltip ms-1">
                                                        <vue-feather type="help-circle" size="14" class="text-primary opacity-50 cursor-pointer"></vue-feather>
                                                        <span class="tooltip-text">{{ __('Template pesan resmi Meta khusus Autentikasi.') }}</span>
                                                    </div>
                                                </label>
                                                <select v-model="form.otp_template_id" class="form-select form-select-sm rounded-3 bg-light border-light px-3" required>
                                                    <option value="" disabled>{{ __('-- Wajib Pilih Template --') }}</option>
                                                    <option v-for="template in metaTemplates" :key="template.id" :value="template.id">
                                                        {{ template.name }}
                                                    </option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="xxx-small fw-bold text-muted uppercase mb-2 d-flex align-items-center">
                                                    {{ __('Panjang Digit OTP') }}
                                                    <div class="has-tooltip ms-1">
                                                        <vue-feather type="help-circle" size="14" class="text-primary opacity-50 cursor-pointer"></vue-feather>
                                                        <span class="tooltip-text">{{ __('Jumlah angka kode verifikasi yang akan dikirim.') }}</span>
                                                    </div>
                                                </label>
                                                <div class="d-flex gap-2">
                                                    <div v-for="len in [4, 5, 6]" :key="len" @click="form.otp_length = len"
                                                        class="flex-grow-1 border rounded-3 p-2 text-center cursor-pointer transition-all digit-box"
                                                        :class="form.otp_length == len ? 'active bg-primary text-white border-primary shadow-sm' : 'bg-light text-muted border-light'"
                                                    >
                                                        <span class="fw-bold x-small">{{ len }} {{ __('DIGIT') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="xxx-small fw-bold text-muted uppercase mb-2 d-block">{{ __('Paket Template Otomatis') }}</label>
                                                <button type="button" @click="seedTemplates" class="btn btn-sm btn-outline-success w-100 rounded-3 fw-bold btn-generator" :disabled="isSeeding">
                                                    <vue-feather type="magic-wand" size="12" class="me-1" v-if="!isSeeding"></vue-feather>
                                                    {{ isSeeding ? __('Mendaftarkan...') : __('BUAT 8 TEMPLATE OTP') }}
                                                </button>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="xxx-small fw-bold text-muted uppercase mb-2 d-flex align-items-center">
                                                    {{ __('Batas OTP / Jam / Nomor') }}
                                                    <div class="has-tooltip ms-1">
                                                        <vue-feather type="help-circle" size="14" class="text-primary opacity-50 cursor-pointer"></vue-feather>
                                                        <span class="tooltip-text">{{ __('Limit pengiriman per nomor HP dalam 1 jam (Security).') }}</span>
                                                    </div>
                                                </label>
                                                <div class="input-group input-group-sm">
                                                    <input v-model="form.otp_rate_limit" type="number" class="form-control rounded-start-3 bg-light border-light">
                                                    <span class="input-group-text bg-light border-light xxx-small fw-bold text-muted">{{ __('KALI') }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="xxx-small fw-bold text-muted uppercase mb-2 d-flex align-items-center">
                                                    {{ __('Masa Berlaku (Menit)') }}
                                                    <div class="has-tooltip ms-1">
                                                        <vue-feather type="help-circle" size="14" class="text-primary opacity-50 cursor-pointer"></vue-feather>
                                                        <span class="tooltip-text">{{ __('Lama kode OTP dapat digunakan sebelum hangus.') }}</span>
                                                    </div>
                                                </label>
                                                <div class="input-group input-group-sm">
                                                    <input v-model="form.otp_expiry" type="number" class="form-control rounded-start-3 bg-light border-light">
                                                    <span class="input-group-text bg-light border-light xxx-small fw-bold text-muted">{{ __('MENIT') }}</span>
                                                </div>
                                            </div>
                                            <div class="col-12 text-end pt-3">
                                                <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm btn-save" :disabled="form.processing || !form.isDirty">
                                                    <vue-feather type="save" size="14" class="me-2"></vue-feather>
                                                    {{ form.processing ? __('Menyimpan...') : __('SIMPAN PENGATURAN') }}
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- PHONE MOCKUP PREVIEW -->
                        <div class="col-lg-5">
                            <div class="phone-mockup-wrapper d-flex justify-content-center">
                                <div class="iphone-x shadow-lg">
                                    <div class="phone-header d-flex justify-content-between align-items-center px-4 pt-4 pb-2">
                                        <span class="fw-bold x-small">9:41</span>
                                        <div class="dynamic-island"></div>
                                        <div class="d-flex gap-1 align-items-center">
                                            <vue-feather type="wifi" size="12"></vue-feather>
                                            <vue-feather type="battery" size="12"></vue-feather>
                                        </div>
                                    </div>
                                    
                                    <div class="wa-app-header bg-dark p-3 d-flex align-items-center">
                                        <vue-feather type="chevron-left" size="18" class="text-white me-2"></vue-feather>
                                        <div class="wa-avatar bg-secondary rounded-circle me-2" style="width: 32px; height: 32px;"></div>
                                        <div class="text-white">
                                            <div class="fw-bold xxx-small mb-0">{{ user.company_name || 'AiWhat Official' }}</div>
                                            <div class="xxx-small opacity-50">{{ __('Online') }}</div>
                                        </div>
                                    </div>

                                    <div class="phone-screen p-3 position-relative">
                                        <div class="wa-chat-bg"></div>
                                        <div v-if="form.otp_template_id" class="wa-message-bubble animate__animated animate__fadeIn">
                                            <div class="wa-message-content p-2">
                                                <div class="x-small text-dark mb-2 whitespace-pre-wrap" v-html="selectedTemplateContent"></div>
                                                <div class="wa-msg-footer d-flex justify-content-end align-items-center">
                                                    <span class="xxx-small text-muted me-1">12:30</span>
                                                    <vue-feather type="check" size="10" class="text-primary"></vue-feather>
                                                </div>
                                            </div>
                                            <div class="wa-action-button border-top d-flex justify-content-center py-2 bg-white">
                                                <div class="text-primary x-small fw-bold">
                                                    <vue-feather type="copy" size="12" class="me-1"></vue-feather>
                                                    {{ __('Salin Kode') }}
                                                </div>
                                            </div>
                                        </div>
                                        <div v-else class="h-100 d-flex align-items-center justify-content-center">
                                            <div class="text-center p-4 bg-white bg-opacity-75 rounded-4 shadow-sm">
                                                <vue-feather type="image" size="32" class="text-muted mb-2"></vue-feather>
                                                <p class="xxx-small text-muted mb-0" v-html="__('Pilih template untuk<br>simulasi pesan HP')"></p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Test Send Button Moved Here -->
                                    <div class="mt-4 text-center animate__animated animate__fadeInUp">
                                        <button @click="testSend" type="button" class="btn btn-outline-primary rounded-pill px-4 fw-bold shadow-sm transition-all hover-scale">
                                            <vue-feather type="smartphone" size="14" class="me-2"></vue-feather>
                                            {{ __('TEST KIRIM KE WA SAYA') }}
                                        </button>
                                        <p class="xxx-small text-muted mt-2 italic">{{ __('Klik untuk mencoba simulasi pengiriman OTP secara real-time.') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: DEVELOPER PORTAL -->
                <div v-if="activeTab === 'developer'" class="animate__animated animate__fadeInUp">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm rounded-4 h-100">
                                <div class="card-header bg-white border-bottom border-light p-4 d-flex align-items-center">
                                    <vue-feather type="key" size="16" class="me-2 text-primary"></vue-feather>
                                    <h6 class="fw-bold mb-0 text-dark">{{ __('Kredensial API') }}</h6>
                                </div>
                                <div class="card-body p-4">
                                    <label class="xxx-small fw-bold text-muted uppercase mb-2 d-flex align-items-center">
                                        {{ __('Public API Key') }}
                                        <div class="has-tooltip ms-1">
                                            <vue-feather type="help-circle" size="14" class="text-primary opacity-50 cursor-pointer"></vue-feather>
                                            <span class="tooltip-text">{{ __('Kunci rahasia untuk otentikasi API backend Anda.') }}</span>
                                        </div>
                                    </label>
                                    <div class="d-flex gap-2 mb-4">
                                        <input :type="isVisible ? 'text' : 'password'" class="form-control form-control-sm rounded-3 bg-light border-light font-monospace px-3" :value="user.api_key || 'No Key'" readonly>
                                        <button @click="isVisible = !isVisible" class="btn btn-sm btn-light border rounded-3 transition-all"><vue-feather :type="isVisible ? 'eye-off' : 'eye'" size="14"></vue-feather></button>
                                        <button @click="copyToClipboard(user.api_key)" class="btn btn-sm btn-light border rounded-3 transition-all"><vue-feather type="copy" size="14"></vue-feather></button>
                                        <button @click="generateKey" class="btn btn-sm btn-primary rounded-3 px-3 fw-bold shadow-sm">{{ __('GENERATE') }}</button>
                                    </div>

                                    <label class="xxx-small fw-bold text-muted uppercase mb-2 d-flex align-items-center">
                                        {{ __('Webhook Status Report (Callback)') }}
                                        <div class="has-tooltip ms-1">
                                            <vue-feather type="help-circle" size="14" class="text-primary opacity-50 cursor-pointer"></vue-feather>
                                            <span class="tooltip-text">{{ __('URL server Anda untuk menerima laporan status terkirim.') }}</span>
                                        </div>
                                    </label>
                                    <input v-model="form.webhook_url" type="url" class="form-control form-control-sm rounded-3 bg-light border-light mb-2 px-3" placeholder="https://your-server.com/webhook">
                                    <div class="alert alert-info border-0 rounded-3 p-2 mb-0 d-flex align-items-center">
                                        <vue-feather type="info" size="12" class="me-2"></vue-feather>
                                        <span class="xxx-small italic">{{ __('URL ini akan menerima callback status (DELIVERED/FAILED) secara otomatis.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="card border-0 shadow-sm rounded-4 bg-dark h-100 dark-documentation">
                                <div class="card-header bg-dark border-bottom border-white border-opacity-10 p-4">
                                    <h6 class="fw-bold mb-0 text-white">{{ __('Dokumentasi API Cepat') }}</h6>
                                </div>
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="xxx-small fw-bold text-white-50 uppercase">cURL Integration (Standard)</span>
                                        <span class="badge bg-success xxx-small">POST</span>
                                    </div>
                                    <pre class="text-info x-small mb-3 overflow-auto code-box"><code>curl -X POST https://portal.aiwhat.in/api/v1/send-otp \
-H "Authorization: Bearer {{ user.api_key ? 'HIDDEN_KEY' : 'YOUR_KEY' }}" \
-d "phone=628123456789" \
-d "otp=123456"</code></pre>

                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="xxx-small fw-bold text-white-50 uppercase">cURL Integration (Specific Template)</span>
                                    </div>
                                    <pre class="text-warning x-small mb-0 overflow-auto code-box"><code>curl -X POST https://portal.aiwhat.in/api/v1/send-otp \
-H "Authorization: Bearer {{ user.api_key ? 'HIDDEN_KEY' : 'YOUR_KEY' }}" \
-d "phone=628123456789" \
-d "otp=123456" \
-d "template=otp_login_auth"</code></pre>
                                    <p class="xxx-small text-white-50 mt-4 italic mb-0">{{ __('Endpoint ini bersifat publik dan aman untuk diintegrasikan pada backend aplikasi Anda.') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edu Landing Page (For Inactive OTP) -->
        <div v-else class="container-fluid py-5 px-4 animate__animated animate__fadeIn">
            <div class="row justify-content-center text-center mb-5">
                <div class="col-lg-8">
                    <div class="mb-4">
                        <div class="icon-shape-lg bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <vue-feather type="shield" size="40"></vue-feather>
                        </div>
                    </div>
                    <h2 class="fw-extrabold text-dark mb-3">{{ __('Layanan Verifikasi OTP Premium') }}</h2>
                    <p class="text-muted fs-5 mb-0">{{ __('Tingkatkan keamanan platform Anda dengan pengiriman kode One-Time Password (OTP) berkecepatan tinggi via WhatsApp Cloud API Official.') }}</p>
                </div>
            </div>

            <div class="row g-4 justify-content-center mb-5">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4 hover-translate-y transition-all">
                        <vue-feather type="zap" size="32" class="text-warning mb-3 mx-auto"></vue-feather>
                        <h5 class="fw-bold text-dark">{{ __('Pengiriman Instan') }}</h5>
                        <p class="text-muted small mb-0">{{ __('Menggunakan jalur resmi Cloud API Meta untuk memastikan OTP sampai dalam hitungan detik tanpa delay antrean.') }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4 hover-translate-y transition-all">
                        <vue-feather type="check-circle" size="32" class="text-success mb-3 mx-auto"></vue-feather>
                        <h5 class="fw-bold text-dark">{{ __('Template Resmi') }}</h5>
                        <p class="text-muted small mb-0">{{ __('Wajib menggunakan template berlabel AUTHENTICATION yang disetujui Meta untuk menjaga kredibilitas nomor WhatsApp pengirim.') }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm rounded-4 text-center p-4 hover-translate-y transition-all">
                        <vue-feather type="lock" size="32" class="text-primary mb-3 mx-auto"></vue-feather>
                        <h5 class="fw-bold text-dark">{{ __('Kustomisasi Batas Keamanan') }}</h5>
                        <p class="text-muted small mb-0">{{ __('Tentukan sendiri berapa banyak percobaan OTP per jam serta masa kadaluwarsa tiap kode demi keamanan ganda.') }}</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-premium-lg rounded-4 overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                        <div class="card-body p-4 p-md-5 text-center text-white">
                            <h4 class="fw-bold text-white mb-3">{{ __('Tertarik Menggunakan Layanan Ini?') }}</h4>
                            <p class="text-white-50 mb-4">{{ __('Fitur ini dikunci secara bawaan untuk menjaga kualitas lalu-lintas pesan. Pastikan Anda telah mengurus koneksi Official Cloud API sebelum mengaktifkannya.') }}</p>
                            <a href="https://wa.me/628123456789" target="_blank" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow">
                                <vue-feather type="message-circle" size="18" class="me-2"></vue-feather>
                                {{ __('Hubungi Admin Untuk Aktivasi') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>

<style scoped>
.nav-tabs-wrapper { border: 1px solid #f1f5f9; }
.tab-btn { border: none; background: transparent; font-size: 0.82rem; font-weight: 600; cursor: pointer; }
.tab-btn.active { pointer-events: none; }

/* Phone Mockup */
.iphone-x {
    width: 280px;
    height: 560px;
    background: #000;
    border-radius: 40px;
    border: 8px solid #333;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
}
.dynamic-island {
    width: 80px;
    height: 20px;
    background: #000;
    border-radius: 15px;
}
.phone-screen {
    flex-grow: 1;
    background: #e5ddd5;
    position: relative;
}
.wa-chat-bg {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background-image: url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png');
    background-size: cover;
    opacity: 0.15;
}
.wa-message-bubble {
    background: #fff;
    border-radius: 10px;
    max-width: 85%;
    margin-left: auto;
    position: relative;
    box-shadow: 0 1px 0.5px rgba(0,0,0,0.13);
    overflow: hidden;
}
.wa-avatar { background-image: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }

/* Status Indicators */
.status-indicator-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
.status-pulse-green {
    width: 8px; height: 8px; background-color: #10b981; border-radius: 50%; display: inline-block;
    box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); animation: pulse-green 2s infinite;
}
@keyframes pulse-green {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(16, 185, 129, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
}

/* Enhancements */
.card-stats { transition: transform 0.3s ease; }
.card-stats:hover { transform: translateY(-5px); }
.hover-row:hover { background-color: #f8fafc !important; }
.digit-box { border: 2px solid transparent; }
.digit-box:not(.active):hover { border-color: #e2e8f0; }
.btn-generator { transition: all 0.3s; border-style: dashed; }
.btn-generator:hover { background: #f0fdf4; border-style: solid; }
.code-box { background: rgba(255,255,255,0.05); padding: 15px; border-radius: 10px; }

/* Tooltips */
.has-tooltip {
    position: relative;
    display: inline-block;
}
.has-tooltip .tooltip-text {
    visibility: hidden;
    width: 200px;
    background-color: #333;
    color: #fff;
    text-align: center;
    border-radius: 6px;
    padding: 8px 10px;
    position: absolute;
    z-index: 1000;
    bottom: 125%;
    left: 50%;
    margin-left: -100px;
    opacity: 0;
    transition: opacity 0.3s;
    font-size: 10px;
    line-height: 1.4;
    text-transform: none;
    letter-spacing: normal;
    pointer-events: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}
.has-tooltip .tooltip-text::after {
    content: "";
    position: absolute;
    top: 100%;
    left: 50%;
    margin-left: -5px;
    border-width: 5px;
    border-style: solid;
    border-color: #333 transparent transparent transparent;
}
.has-tooltip:hover .tooltip-text {
    visibility: visible;
    opacity: 1;
}

.x-small { font-size: 0.8rem; }
.xxx-small { font-size: 0.65rem; }
.uppercase { text-transform: uppercase; }
.tracking-widest { letter-spacing: 0.1em; }
.font-monospace { font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace !important; }
.transition-all { transition: all 0.3s ease; }
.cursor-pointer { cursor: pointer; }
.whitespace-pre-wrap { white-space: pre-wrap; }

.shadow-premium-lg { box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05); }
.hover-translate-y:hover { transform: translateY(-5px); }
.icon-shape-sm { width: 36px; height: 36px; }
.shadow-glow { box-shadow: 0 0 15px rgba(255, 255, 255, 0.3); }
.fw-extrabold { font-weight: 800; }
</style>
