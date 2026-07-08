<script>
import { Head, Link } from '@inertiajs/vue3';
export default {
    components: {
        Head, Link
    },
    props: {
        totalPoAktif: Number,
        belumDibayar: Number,
        diterima: Number,
        supplierAktif: Number,
        purchaseOrders: Array,
        categorySpend: Array,
        monthlySpend: Array,
        supplierRatings: Array,
        lowStockAlerts: Array
    },
    data() {
        return {
            search: '',
            windowWidth: window.innerWidth,
        }
    },
    mounted() {
        this._resizeHandler = () => { this.windowWidth = window.innerWidth; };
        window.addEventListener('resize', this._resizeHandler);
    },
    beforeUnmount() {
        window.removeEventListener('resize', this._resizeHandler);
    },
    computed: {
        isMobile() {
            return this.windowWidth < 768;
        },
        donutHeight() {
            return this.isMobile ? 200 : 280;
        },
        lineChartHeight() {
            return this.isMobile ? 100 : 130;
        },
        barChartHeight() {
            return this.isMobile ? 100 : 130;
        },
        categoryChartSeries() {
            return this.categorySpend ? this.categorySpend.map(c => parseFloat(c.total) || 0) : [];
        },
        categoryChartOptions() {
            return {
                chart: { 
                    type: 'donut',
                    fontFamily: 'Plus Jakarta Sans, sans-serif'
                },
                labels: this.categorySpend ? this.categorySpend.map(c => c.name) : [],
                colors: ['#10b981', '#f59e0b', '#6366f1', '#ec4899', '#3b82f6', '#8b5cf6'],
                plotOptions: {
                    pie: {
                        donut: {
                            size: '64%',
                            labels: {
                                show: true,
                                name: {
                                    show: true,
                                    fontSize: '11px',
                                    fontWeight: 500,
                                    color: '#6b7280',
                                    offsetY: -4
                                },
                                value: {
                                    show: true,
                                    fontSize: '13px',
                                    fontWeight: 700,
                                    color: '#111827',
                                    offsetY: 4,
                                    formatter: (val) => this.formatCurrency(val).replace(/,00$/, '')
                                },
                                total: {
                                    show: true,
                                    label: this.__('Total'),
                                    fontSize: '10px',
                                    fontWeight: 600,
                                    color: '#4b5563',
                                    formatter: (w) => {
                                        const total = w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                        return this.formatCurrency(total).replace(/,00$/, '');
                                    }
                                }
                            }
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    style: {
                        fontSize: '10px',
                        fontWeight: 'bold'
                    },
                    formatter: function (val) {
                        return val.toFixed(1) + "%";
                    },
                    dropShadow: {
                        enabled: false
                    }
                },
                legend: { 
                    position: 'bottom',
                    fontSize: '11px',
                    markers: {
                        width: 8,
                        height: 8
                    }
                },
                tooltip: {
                    y: {
                        formatter: (val) => this.formatCurrency(val)
                    }
                }
            };
        },
        monthlyChartSeries() {
            return [{
                name: this.__('Total Pengeluaran'),
                data: this.monthlySpend ? this.monthlySpend.map(m => parseFloat(m.total) || 0) : []
            }];
        },
        monthlyChartOptions() {
            return {
                chart: { 
                    type: 'area', 
                    toolbar: { show: false },
                    fontFamily: 'Plus Jakarta Sans, sans-serif'
                },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', colors: ['#6366f1'], width: 3 },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.3,
                        opacityTo: 0.01,
                        stops: [0, 100]
                    }
                },
                xaxis: {
                    categories: this.monthlySpend ? this.monthlySpend.map(m => m.month) : [],
                    labels: {
                        style: {
                            fontSize: '10px',
                            fontWeight: 500
                        }
                    }
                },
                yaxis: {
                    labels: {
                        formatter: (val) => {
                            if (val >= 1000000000) return 'Rp ' + (val / 1000000000).toFixed(1).replace('.0', '') + ' M';
                            if (val >= 1000000) return 'Rp ' + (val / 1000000).toFixed(0) + ' Jt';
                            if (val >= 1000) return 'Rp ' + (val / 1000).toFixed(0) + ' Rb';
                            return 'Rp ' + val;
                        },
                        style: {
                            fontSize: '10px',
                            fontWeight: 500
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: (val) => this.formatCurrency(val)
                    }
                },
                colors: ['#6366f1']
            };
        },
        supplierChartSeries() {
            return [{
                name: this.__('Rating'),
                data: this.supplierRatings ? this.supplierRatings.map(s => s.rating || 0) : []
            }];
        },
        supplierChartOptions() {
            return {
                chart: { 
                    type: 'bar', 
                    toolbar: { show: false },
                    fontFamily: 'Plus Jakarta Sans, sans-serif'
                },
                plotOptions: {
                    bar: {
                        borderRadius: 5,
                        horizontal: true,
                        barHeight: '45%',
                        distributed: true
                    }
                },
                colors: ['#f59e0b', '#3b82f6', '#10b981', '#8b5cf6', '#ec4899'],
                dataLabels: { enabled: false },
                xaxis: {
                    categories: this.supplierRatings ? this.supplierRatings.map(s => s.name) : [],
                    max: 5,
                    tickAmount: 5,
                    labels: {
                        formatter: (val) => Math.round(val),
                        style: {
                            fontSize: '10px',
                            fontWeight: 500
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            fontSize: '10px',
                            fontWeight: 500
                        }
                    }
                },
                tooltip: {
                    y: {
                        formatter: (val) => val + ' / 5'
                    }
                },
                legend: { show: false }
            };
        }
    },
    methods: {
        formatCurrency(value) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(value);
        },
        getStatusBadge(status) {
            const badges = {
                pending: 'badge bg-warning text-dark',
                approved: 'badge bg-primary',
                received: 'badge bg-success',
                cancelled: 'badge bg-danger'
            };
            return badges[status] || 'badge bg-secondary';
        },
        getPaymentBadge(status) {
            const badges = {
                unpaid: 'badge bg-danger',
                partial: 'badge bg-warning text-dark',
                paid: 'badge bg-success'
            };
            return badges[status] || 'badge bg-secondary';
        },
        getStatusLabel(status) {
            const labels = {
                pending: this.__('Menunggu'),
                approved: this.__('Disetujui'),
                received: this.__('Diterima'),
                cancelled: this.__('Dibatalkan')
            };
            return labels[status] || status;
        },
        getPaymentStatusLabel(status) {
            const labels = {
                unpaid: this.__('Belum Dibayar'),
                partial: this.__('Dibayar Sebagian'),
                paid: this.__('Lunas')
            };
            return labels[status] || status;
        }
    }
};
</script>

<template>
    <Head :title="__('Manajemen Pengadaan')" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient fw-bolder">{{ __('Manajemen Pengadaan & Supplier') }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><Link href="/dashboard">{{ __('Dashboard') }}</Link></li>
                            <li class="breadcrumb-item active">{{ __('Pengadaan') }}</li>
                        </ul>
                    </div>
                    <div class="col-auto float-end ms-auto d-flex gap-2">
                        <Link href="/suppliers" class="btn btn-outline-primary rounded-pill shadow-sm">
                            <i class="feather feather-users me-2"></i>{{ __('Kelola Supplier') }}
                        </Link>
                        <Link href="/procurement/create" class="btn btn-primary rounded-pill shadow-sm gradient-btn">
                            <i class="feather feather-plus-circle me-2"></i>{{ __('Buat PO Baru') }}
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="row g-2 g-md-3 mb-3">
                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 ai-card-hover overflow-hidden" style="background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%); border-left: 4px solid #3b82f6 !important;">
                        <div class="card-body p-2 p-lg-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-primary mb-0 fw-semibold text-uppercase" style="font-size: 0.6rem; letter-spacing: 0.05em;">{{ __('Total PO Aktif') }}</p>
                                    <h4 class="fw-bolder text-dark mb-0 mt-1" style="font-size: 1.3rem;">{{ totalPoAktif }}</h4>
                                </div>
                                <div class="icon-box bg-white text-primary shadow-sm rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                                    <i class="feather feather-shopping-cart" style="font-size: 14px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 ai-card-hover overflow-hidden" style="background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); border-left: 4px solid #ef4444 !important;">
                        <div class="card-body p-2 p-lg-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-danger mb-0 fw-semibold text-uppercase" style="font-size: 0.6rem; letter-spacing: 0.05em;">{{ __('Belum Dibayar') }}</p>
                                    <h4 class="fw-bolder text-dark mb-0 mt-1" style="font-size: 1.3rem;">{{ belumDibayar }}</h4>
                                </div>
                                <div class="icon-box bg-white text-danger shadow-sm rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                                    <i class="feather feather-alert-circle" style="font-size: 14px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 ai-card-hover overflow-hidden" style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-left: 4px solid #22c55e !important;">
                        <div class="card-body p-2 p-lg-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-success mb-0 fw-semibold text-uppercase" style="font-size: 0.6rem; letter-spacing: 0.05em;">{{ __('Diterima') }}</p>
                                    <h4 class="fw-bolder text-dark mb-0 mt-1" style="font-size: 1.3rem;">{{ diterima }}</h4>
                                </div>
                                <div class="icon-box bg-white text-success shadow-sm rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                                    <i class="feather feather-check-circle" style="font-size: 14px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 ai-card-hover overflow-hidden" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border-left: 4px solid #f59e0b !important;">
                        <div class="card-body p-2 p-lg-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-warning mb-0 fw-semibold text-uppercase" style="font-size: 0.6rem; letter-spacing: 0.05em;">{{ __('Supplier Aktif') }}</p>
                                    <h4 class="fw-bolder text-dark mb-0 mt-1" style="font-size: 1.3rem;">{{ supplierAktif }}</h4>
                                </div>
                                <div class="icon-box bg-white text-warning shadow-sm rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 36px; height: 36px;">
                                    <i class="feather feather-truck" style="font-size: 14px;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Analytics Charts -->
            <div class="row g-3 mb-3">
                <!-- Left Column: Spend by Category (Donut) -->
                <div class="col-xl-4 col-lg-5 col-md-12">
                    <div class="card border-0 shadow-sm rounded-4 h-100 mb-0">
                        <div class="card-body p-3 p-lg-4 d-flex flex-column justify-content-center">
                            <div>
                                <h5 class="fw-bold mb-4"><i class="feather feather-pie-chart text-violet me-2"></i>{{ __('Pengeluaran per Kategori') }}</h5>
                                <div v-if="categorySpend && categorySpend.length > 0" class="d-flex justify-content-center">
                                    <apexchart type="donut" :height="donutHeight" width="100%" :options="categoryChartOptions" :series="categoryChartSeries"></apexchart>
                                </div>
                                <div v-else class="text-center py-5 text-muted small">
                                    <i class="feather feather-pie-chart fs-1 mb-2 opacity-50"></i>
                                    <p>{{ __('Belum ada data pengeluaran') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column: Stacked Monthly Spend (Area) and Supplier Performance (Bar) -->
                <div class="col-xl-8 col-lg-7 col-md-12 d-flex">
                    <div class="w-100 d-flex flex-column" style="min-height: 100%;">
                        <!-- Monthly Spend Trend -->
                        <div class="card border-0 shadow-sm rounded-4 mb-3" style="flex: 1 1 0%; display: flex; flex-direction: column;">
                            <div class="card-body p-3 p-lg-4 d-flex flex-column justify-content-center" style="flex: 1;">
                                <h5 class="fw-bold mb-2 fs-6"><i class="feather feather-trending-up text-emerald me-2"></i>{{ __('Tren Pengeluaran Bulanan') }}</h5>
                                <div v-if="monthlySpend && monthlySpend.length > 0" class="flex-grow-1 d-flex flex-column justify-content-center">
                                    <apexchart type="area" :height="lineChartHeight" :options="monthlyChartOptions" :series="monthlyChartSeries"></apexchart>
                                </div>
                                <div v-else class="text-center py-3 text-muted small flex-grow-1 d-flex flex-column justify-content-center">
                                    <i class="feather feather-trending-up fs-1 mb-2 opacity-50"></i>
                                    <p>{{ __('Belum ada data pengeluaran') }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Supplier Performance -->
                        <div class="card border-0 shadow-sm rounded-4 mb-0" style="flex: 1 1 0%; display: flex; flex-direction: column;">
                            <div class="card-body p-3 p-lg-4 d-flex flex-column justify-content-center" style="flex: 1;">
                                <h5 class="fw-bold mb-2 fs-6"><i class="feather feather-award text-amber me-2"></i>{{ __('Rating Performa Supplier') }}</h5>
                                <div v-if="supplierRatings && supplierRatings.length > 0" class="flex-grow-1 d-flex flex-column justify-content-center">
                                    <apexchart type="bar" :height="barChartHeight" :options="supplierChartOptions" :series="supplierChartSeries"></apexchart>
                                </div>
                                <div v-else class="text-center py-3 text-muted small flex-grow-1 d-flex flex-column justify-content-center">
                                    <i class="feather feather-star fs-1 mb-2 opacity-50"></i>
                                    <p>{{ __('Belum ada data supplier') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table & Alerts -->
            <div class="row g-3">
                <!-- Low Stock Alerts -->
                <div class="col-xl-4 col-md-12">
                    <div class="card border-0 shadow-sm rounded-4 h-100" style="background-color: #fafbfc;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold mb-0 text-danger"><i class="feather feather-alert-triangle me-2"></i>{{ __('Stok Menipis (Alert)') }}</h5>
                                <span class="badge bg-danger rounded-pill">{{ lowStockAlerts ? lowStockAlerts.length : 0 }}</span>
                            </div>
                            <p class="text-muted small mb-4">{{ __('Sistem mendeteksi produk berikut berada di bawah stok minimum. Disarankan untuk segera melakukan pemesanan.') }}</p>
                            
                            <div v-if="lowStockAlerts && lowStockAlerts.length > 0" class="list-group list-group-flush gap-3">
                                <div v-for="product in lowStockAlerts" :key="product.id" class="list-group-item border-0 p-3 bg-white rounded-4 shadow-sm d-flex align-items-center justify-content-between">
                                    <div class="me-2 text-truncate">
                                        <h6 class="fw-bold text-dark mb-1 text-truncate" :title="product.name">{{ product.name }}</h6>
                                        <span class="badge bg-light text-secondary small">{{ product.category ? product.category.name : __('Lainnya') }}</span>
                                        <p class="mb-0 mt-2 text-danger small">
                                            <strong>{{ __('Stok:') }}</strong> {{ product.stock }} {{ product.unit }} 
                                            <span class="text-muted">({{ __('Min:') }} {{ product.min_stock }})</span>
                                        </p>
                                    </div>
                                    <Link :href="`/procurement/create?supplier_id=${product.supplier_id || ''}&product_id=${product.id}`" class="btn btn-sm btn-outline-danger rounded-pill px-3 text-nowrap">
                                        <i class="feather feather-shopping-bag me-1"></i>{{ __('Buat PO') }}
                                    </Link>
                                </div>
                            </div>
                            <div v-else class="text-center py-5 text-muted small">
                                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 48px; height: 48px;">
                                    <i class="feather feather-check-circle fs-4"></i>
                                </div>
                                <h6 class="fw-bold text-dark">{{ __('Stok Aman') }}</h6>
                                <p class="mb-0">{{ __('Tidak ada produk di bawah stok minimum saat ini.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Purchase Orders List -->
                <div class="col-xl-8 col-md-12">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">{{ __('Daftar Pesanan Pembelian') }}</h5>
                            
                            <div v-if="purchaseOrders && purchaseOrders.length > 0" class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>{{ __('No PO') }}</th>
                                            <th>{{ __('Supplier') }}</th>
                                            <th>{{ __('Tanggal') }}</th>
                                            <th>{{ __('Total') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Pembayaran') }}</th>
                                            <th>{{ __('Aksi') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="po in purchaseOrders" :key="po.id">
                                            <td class="fw-bold text-primary">{{ po.po_number }}</td>
                                            <td>{{ po.supplier ? po.supplier.name : '-' }}</td>
                                            <td>{{ new Date(po.created_at).toLocaleDateString('id-ID') }}</td>
                                            <td class="fw-bold">{{ formatCurrency(po.total_amount) }}</td>
                                            <td><span :class="getStatusBadge(po.status)">{{ getStatusLabel(po.status).toUpperCase() }}</span></td>
                                            <td><span :class="getPaymentBadge(po.payment_status)">{{ getPaymentStatusLabel(po.payment_status).toUpperCase() }}</span></td>
                                            <td>
                                                <Link :href="`/procurement/${po.id}`" class="btn btn-sm btn-outline-info rounded-circle me-1" :title="__('Detail')">
                                                    <i class="feather feather-eye"></i>
                                                </Link>
                                                <Link v-if="po.status == 'pending' || po.status == 'draft'" :href="`/procurement/${po.id}/edit`" class="btn btn-sm btn-outline-warning rounded-circle" :title="__('Edit')">
                                                    <i class="feather feather-edit"></i>
                                                </Link>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div v-else class="text-center py-5 text-muted">
                                <i class="feather feather-inbox fs-1 mb-3 opacity-50"></i>
                                <h5>{{ __('Belum ada data pengadaan') }}</h5>
                                <p>{{ __('Silakan klik tombol Buat PO Baru untuk memulai pemesanan stok ke supplier.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.text-gradient {
    background: linear-gradient(135deg, #4f46e5 0%, #ec4899 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}
.gradient-btn {
    background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    border: none;
    color: white;
    transition: all 0.3s ease;
}
.gradient-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.4);
    color: white;
}
.ai-card-hover {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.ai-card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px -5px rgba(0,0,0,0.1) !important;
}
</style>
