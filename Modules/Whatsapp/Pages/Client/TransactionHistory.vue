<script setup>
import { Head, Link } from '@inertiajs/vue3';
import PortalLayout from '@/Layouts/PortalLayout.vue';
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import VueFeather from 'vue-feather';

const props = defineProps({
    transactions: Array,
    summary: Object,
    user: Object,
});

const __ = (key) => {
    const translations = usePage().props.translations || {};
    return translations[key] || key;
};

const activeTab = ref('all'); // 'all', 'topup', 'usage'

const filtered = computed(() => {
    if (activeTab.value === 'all') return props.transactions;
    return props.transactions.filter(t => t.type === activeTab.value);
});

const formatCurrency = (val) => {
    const num = Number(val) || 0;
    return new Intl.NumberFormat('id-ID').format(num);
};

const formatDate = (dateStr) => {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
};

const statusBadge = (item) => {
    if (item.type === 'usage') return { cls: 'badge-success', label: 'Terpakai' };
    if (item.status === 'success') return { cls: 'badge-success', label: 'Sukses' };
    if (item.status === 'pending') return { cls: 'badge-warning', label: 'Pending' };
    return { cls: 'badge-danger', label: 'Gagal' };
};
</script>

<template>
    <PortalLayout>
        <Head title="Riwayat Transaksi Saldo" />

        <div class="container-fluid py-4 px-0">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-start mb-4 px-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1">{{ __('Riwayat Transaksi') }}</h4>
                    <p class="text-muted x-small mb-0">{{ __('Laporan topup dan penggunaan saldo akun Anda') }}</p>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row g-3 px-4 mb-4">
                <!-- Current Balance -->
                <div class="col-12 col-md-4">
                    <div class="summary-card balance-card-summary rounded-4 p-4 text-white shadow-sm">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="x-small fw-medium opacity-75">{{ __('Saldo Saat Ini') }}</span>
                            <div class="icon-circle">
                                <vue-feather type="credit-card" size="16" />
                            </div>
                        </div>
                        <div class="h3 fw-bold mb-0">Rp {{ formatCurrency(summary?.current_balance) }}</div>
                    </div>
                </div>

                <!-- Total Topup -->
                <div class="col-12 col-md-4">
                    <div class="summary-card topup-card-summary rounded-4 p-4 shadow-sm">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="x-small fw-medium text-muted">{{ __('Total Topup Diterima') }}</span>
                            <div class="icon-circle-green">
                                <vue-feather type="arrow-down-circle" size="16" />
                            </div>
                        </div>
                        <div class="h3 fw-bold text-success mb-0">Rp {{ formatCurrency(summary?.total_topup) }}</div>
                        <div class="x-small text-muted mt-1">{{ __('Hanya transaksi sukses') }}</div>
                    </div>
                </div>

                <!-- Total Usage -->
                <div class="col-12 col-md-4">
                    <div class="summary-card usage-card-summary rounded-4 p-4 shadow-sm">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="x-small fw-medium text-muted">{{ __('Total Pemakaian') }}</span>
                            <div class="icon-circle-red">
                                <vue-feather type="arrow-up-circle" size="16" />
                            </div>
                        </div>
                        <div class="h3 fw-bold text-danger mb-0">Rp {{ formatCurrency(summary?.total_usage) }}</div>
                        <div class="x-small text-muted mt-1">{{ __('Biaya pengiriman kampanye') }}</div>
                    </div>
                </div>
            </div>

            <!-- Filter Tabs -->
            <div class="px-4 mb-3">
                <div class="tab-bar d-flex gap-2">
                    <button @click="activeTab = 'all'" class="tab-btn" :class="{ active: activeTab === 'all' }">
                        <vue-feather type="list" size="13" class="me-1" />
                        {{ __('Semua') }}
                    </button>
                    <button @click="activeTab = 'topup'" class="tab-btn" :class="{ active: activeTab === 'topup' }">
                        <vue-feather type="arrow-down-circle" size="13" class="me-1" />
                        {{ __('Topup') }}
                    </button>
                    <button @click="activeTab = 'usage'" class="tab-btn" :class="{ active: activeTab === 'usage' }">
                        <vue-feather type="send" size="13" class="me-1" />
                        {{ __('Penggunaan') }}
                    </button>
                </div>
            </div>

            <!-- Transaction List -->
            <div class="px-4">
                <div class="tx-list card border-0 shadow-sm rounded-4 overflow-hidden">
                    <template v-if="filtered.length > 0">
                        <div
                            v-for="(item, index) in filtered"
                            :key="index"
                            class="tx-row d-flex align-items-center p-3 border-bottom"
                            :class="{ 'border-bottom-0': index === filtered.length - 1 }"
                        >
                            <!-- Icon -->
                            <div class="tx-icon me-3 flex-shrink-0"
                                :class="item.direction === 'credit' ? 'tx-icon-credit' : 'tx-icon-debit'">
                                <vue-feather
                                    :type="item.direction === 'credit' ? 'arrow-down-left' : 'arrow-up-right'"
                                    size="18"
                                />
                            </div>

                            <!-- Label + Date -->
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold text-dark x-small text-truncate">
                                    {{ item.label || item.campaign_name || 'Transaksi' }}
                                </div>
                                <div class="xx-small text-muted mt-1 d-flex align-items-center gap-2">
                                    <vue-feather type="clock" size="10" />
                                    {{ formatDate(item.created_at) }}
                                    <span v-if="item.type === 'usage' && item.total_messages"
                                        class="badge badge-info-subtle ms-1">
                                        {{ item.total_messages }} pesan
                                    </span>
                                    <span v-if="item.bonus_amount > 0" class="badge badge-green-subtle ms-1">
                                        +Rp {{ formatCurrency(item.bonus_amount) }} bonus
                                    </span>
                                </div>
                            </div>

                            <!-- Status Badge -->
                            <div class="mx-3 flex-shrink-0">
                                <span class="status-badge" :class="statusBadge(item).cls">
                                    {{ statusBadge(item).label }}
                                </span>
                            </div>

                            <!-- Amount -->
                            <div class="text-end flex-shrink-0" style="min-width: 120px;">
                                <div class="fw-bold"
                                    :class="item.direction === 'credit' ? 'text-success' : 'text-danger'"
                                    style="font-size: 14px;">
                                    {{ item.direction === 'credit' ? '+' : '-' }}Rp {{ formatCurrency(item.amount_display) }}
                                </div>
                                <div v-if="item.direction === 'credit' && item.total_transfer" class="xx-small text-muted">
                                    Transfer: Rp {{ formatCurrency(item.total_transfer) }}
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Empty State -->
                    <div v-else class="text-center py-5">
                        <vue-feather type="inbox" size="48" class="text-muted opacity-25 mb-3" />
                        <h6 class="fw-bold text-muted">{{ __('Belum ada transaksi') }}</h6>
                        <p class="x-small text-muted">{{ __('Riwayat topup dan penggunaan saldo akan muncul di sini.') }}</p>
                    </div>
                </div>
            </div>

        </div>
    </PortalLayout>
</template>

<style scoped>
/* Summary Cards */
.summary-card {
    border: 1px solid rgba(0,0,0,0.06);
    transition: all 0.3s ease;
}
.summary-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08) !important;
}

.balance-card-summary {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
}

.topup-card-summary {
    background: #f0fdf4;
    border-color: #d1fae5 !important;
}

.usage-card-summary {
    background: #fff1f2;
    border-color: #ffe4e6 !important;
}

.icon-circle {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: rgba(255,255,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.icon-circle-green {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #dcfce7;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #16a34a;
}

.icon-circle-red {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #fee2e2;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #dc2626;
}

/* Tabs */
.tab-bar {
    border-bottom: 2px solid #f1f5f9;
    padding-bottom: 0;
}

.tab-btn {
    background: none;
    border: none;
    padding: 8px 16px;
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    margin-bottom: -2px;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    border-radius: 6px 6px 0 0;
}

.tab-btn:hover {
    color: #3b82f6;
    background: #eff6ff;
}

.tab-btn.active {
    color: #2563eb;
    border-bottom-color: #2563eb;
    background: #eff6ff;
}

/* Transaction List */
.tx-list {
    border: 1px solid rgba(0,0,0,0.06) !important;
}

.tx-row {
    transition: background 0.15s ease;
    border-bottom-color: #f8fafc !important;
}

.tx-row:hover {
    background: #f8fafc;
}

.tx-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.tx-icon-credit {
    background: #f0fdf4;
    color: #16a34a;
    border: 1px solid #d1fae5;
}

.tx-icon-debit {
    background: #fff1f2;
    color: #dc2626;
    border: 1px solid #ffe4e6;
}

/* Status Badges */
.status-badge {
    font-size: 10px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.badge-success {
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.badge-warning {
    background: #fffbeb;
    color: #92400e;
    border: 1px solid #fde68a;
}

.badge-danger {
    background: #fff1f2;
    color: #9f1239;
    border: 1px solid #fecdd3;
}

.badge-info-subtle {
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    font-size: 9px;
    padding: 2px 8px;
    border-radius: 20px;
    font-weight: 600;
}

.badge-green-subtle {
    background: #f0fdf4;
    color: #166534;
    border: 1px solid #bbf7d0;
    font-size: 9px;
    padding: 2px 8px;
    border-radius: 20px;
    font-weight: 600;
}

.x-small { font-size: 12px; }
.xx-small { font-size: 11px; }
.min-w-0 { min-width: 0; }
</style>
