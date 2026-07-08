<template>
    <div class="nav-wrapper mb-4" style="position: sticky; top: 70px; z-index: 1000;">
        <ul class="nav nav-pills p-1 rounded-pill custom-nav-pills" id="inventoryTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <Link href="/inventory" class="nav-link rounded-pill fw-bold py-2 py-md-3" :class="{'active': isActive('/inventory')}">
                    <vue-feather type="home" size="18" class="me-2 mb-1"></vue-feather> 
                    <span class="d-none d-md-inline">{{ __('Dashboard Inventory') }}</span>
                    <span class="d-inline d-md-none">{{ __('Dashboard') }}</span>
                </Link>
            </li>
            <li class="nav-item" role="presentation">
                <Link href="/inventory/products" class="nav-link rounded-pill fw-bold py-2 py-md-3" :class="{'active': isActive('/inventory/products')}">
                    <vue-feather type="box" size="18" class="me-2 mb-1"></vue-feather> 
                    <span class="d-none d-md-inline">{{ __('Kelola Produk') }}</span>
                    <span class="d-inline d-md-none">{{ __('Produk') }}</span>
                </Link>
            </li>
            <li class="nav-item" role="presentation">
                <Link href="/inventory/transactions" class="nav-link rounded-pill fw-bold py-2 py-md-3" :class="{'active': isActive('/inventory/transactions')}">
                    <vue-feather type="repeat" size="18" class="me-2 mb-1"></vue-feather> <span>{{ __('Transaksi') }}</span>
                </Link>
            </li>
            <li class="nav-item" role="presentation">
                <Link href="/inventory/promotions" class="nav-link rounded-pill fw-bold py-2 py-md-3" :class="{'active': isActive('/inventory/promotions')}">
                    <vue-feather type="zap" size="18" class="me-2 mb-1"></vue-feather> <span>{{ __('Promosi') }}</span>
                </Link>
            </li>
            <li class="nav-item" role="presentation">
                <Link href="/inventory/suppliers" class="nav-link rounded-pill fw-bold py-2 py-md-3" :class="{'active': isActive('/inventory/suppliers')}">
                    <vue-feather type="truck" size="18" class="me-2 mb-1"></vue-feather> <span>{{ __('Supplier') }}</span>
                </Link>
            </li>
            <li class="nav-item" role="presentation">
                <Link href="/inventory/settings" class="nav-link rounded-pill fw-bold py-2 py-md-3" :class="{'active': isActive('/inventory/settings')}">
                    <vue-feather type="settings" size="18" class="me-2 mb-1"></vue-feather> <span>{{ __('Pengaturan') }}</span>
                </Link>
            </li>
        </ul>
    </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import VueFeather from 'vue-feather';

const page = usePage();
const __ = (key) => {
    const translations = page.props.translations || {};
    return translations[key] || key;
};

const isActive = (path) => {
    const url = usePage().url;
    // Exact match for dashboard to prevent matching everything
    if (path === '/inventory') {
        return url === '/inventory' || url === '/inventory/';
    }
    return url.startsWith(path);
};
</script>

<style scoped>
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
}
.nav-pills .nav-link:hover:not(.active) {
    background-color: #e2e8f0;
    color: #1f2937;
}
.nav-pills .nav-link.active {
    background: linear-gradient(135deg, #059669, #10b981);
    color: #ffffff;
    box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2), 0 2px 4px -1px rgba(16, 185, 129, 0.1);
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
