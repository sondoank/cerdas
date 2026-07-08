<script setup>
import { Head, Link, usePage } from '@inertiajs/vue3';
import PortalLayout from '@/Layouts/PortalLayout.vue';
import VueFeather from 'vue-feather';

const __ = (key) => {
    const translations = usePage().props.translations || {};
    return translations[key] || key;
};

const props = defineProps({
    stats: Object
});
</script>

<template>
    <Head :title="__('Statistik Portal')" />

    <PortalLayout>
        <div class="p-3">
            <div class="mb-4">
                <h3 class="fw-bold text-dark mb-1">{{ __('Statistik Portal') }}</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small">
                        <li class="breadcrumb-item"><Link :href="route('client.portal.dashboard')">{{ __('Dashboard') }}</Link></li>
                        <li class="breadcrumb-item active">{{ __('Statistik') }}</li>
                    </ol>
                </nav>
            </div>

            <div class="row g-4">
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-body p-4 text-center">
                            <div class="avatar-lg bg-primary-subtle text-primary rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center">
                                <vue-feather type="users" size="32"></vue-feather>
                            </div>
                            <h6 class="text-muted small fw-bold mb-1 text-uppercase">{{ __('Total Client') }}</h6>
                            <h3 class="fw-bold mb-0">{{ stats.total_clients }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-body p-4 text-center border-bottom border-success border-4 rounded-4">
                            <div class="avatar-lg bg-success-subtle text-success rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center">
                                <vue-feather type="user-check" size="32"></vue-feather>
                            </div>
                            <h6 class="text-muted small fw-bold mb-1 text-uppercase">{{ __('Client Aktif') }}</h6>
                            <h3 class="fw-bold mb-0 text-success">{{ stats.active_clients }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-body p-4 text-center">
                            <div class="avatar-lg bg-info-subtle text-info rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center">
                                <vue-feather type="gift" size="32"></vue-feather>
                            </div>
                            <h6 class="text-muted small fw-bold mb-1 text-uppercase">{{ __('Paket Trial') }}</h6>
                            <h3 class="fw-bold mb-0 text-info">{{ stats.trial_clients }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-body p-4 text-center">
                            <div class="avatar-lg bg-warning-subtle text-warning rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center">
                                <vue-feather type="award" size="32"></vue-feather>
                            </div>
                            <h6 class="text-muted small fw-bold mb-1 text-uppercase">{{ __('Paket Premium') }}</h6>
                            <h3 class="fw-bold mb-0 text-warning">{{ stats.premium_clients }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <div class="card shadow-sm border-0 rounded-4 p-5 text-center bg-light">
                    <vue-feather type="activity" size="48" class="text-muted mb-3 opacity-25"></vue-feather>
                    <h5 class="text-muted">{{ __('Grafik aktivitas sedang dalam pengembangan.') }}</h5>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>

<style scoped>
.avatar-lg {
    width: 64px;
    height: 64px;
}
</style>
