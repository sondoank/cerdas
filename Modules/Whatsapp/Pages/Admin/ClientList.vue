<script setup>
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import PortalLayout from '@/Layouts/PortalLayout.vue';
import { ref, watch, onMounted } from 'vue';
import VueFeather from 'vue-feather';
import Swal from 'sweetalert2';
import { Inertia } from '@inertiajs/inertia';

const __ = (key) => {
    const translations = usePage().props.translations || {};
    return translations[key] || key;
};

const props = defineProps({
    clients: Object,
    filters: Object
});

const search = ref(props.filters.search || '');
const isLoading = ref(false);

const handleSearch = () => {
    router.get(route('admin.portal.clients'), { 
        search: search.value,
        per_page: props.filters.per_page 
    }, {
        preserveState: true,
        replace: true
    });
};

const formatDate = (date) => {
    if (!date) return '-';
    return new Date(date).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric'
    });
};

const getStatusBadge = (expDate) => {
    if (!expDate) return 'bg-secondary';
    return new Date(expDate) >= new Date() ? 'bg-success' : 'bg-danger';
};

const getStatusText = (expDate) => {
    if (!expDate) return __('Unknown');
    return new Date(expDate) >= new Date() ? __('Aktif') : __('Expired');
};

const getTierBadge = (tier) => {
    switch (tier) {
        case 'Corporate': return 'bg-warning';
        case 'Office': return 'bg-primary';
        case 'Personal': return 'bg-info';
        default: return 'bg-light text-dark border';
    }
};

const loginAsClient = (id) => {
    Swal.fire(__('Info'), __('Fitur login sebagai klien dalam pengembangan.'), 'info');
};

const toggleOtp = (client) => {
    Swal.fire({
        title: __('Konfirmasi'),
        text: client.is_otp_active 
            ? __('Nonaktifkan fitur OTP untuk klien ini?') 
            : __('Aktifkan fitur OTP untuk klien ini?'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: client.is_otp_active ? '#dc3545' : '#198754',
        confirmButtonText: __('Ya, Lanjutkan'),
        cancelButtonText: __('Batal')
    }).then((result) => {
        if (result.isConfirmed) {
            router.post(route('portal.clients.toggle-otp', client.id), {}, {
                preserveScroll: true,
                onSuccess: () => {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: __('Status OTP diperbarui'),
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            });
        }
    });
};

onMounted(() => {
    Inertia.on("start", () => isLoading.value = true);
    Inertia.on("finish", () => isLoading.value = false);
});
</script>

<template>
    <Head :title="__('Manajemen Client Portal')" />

    <PortalLayout>
        <div class="p-3">
            <!-- Header Section -->
            <div class="mb-4">
                <h3 class="fw-bold text-dark mb-1">{{ __('Manajemen Client Portal') }}</h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small">
                        <li class="breadcrumb-item"><Link :href="route('client.portal.dashboard')">{{ __('Dashboard') }}</Link></li>
                        <li class="breadcrumb-item active">{{ __('Daftar Client') }}</li>
                    </ol>
                </nav>
            </div>

            <!-- Stats Overview -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small fw-bold mb-1 text-uppercase">{{ __('Total Client') }}</div>
                                    <div class="h2 fw-bold mb-0 text-primary">{{ clients.total }}</div>
                                </div>
                                <div class="icon-shape bg-primary-subtle text-primary rounded-4 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                    <vue-feather type="users" size="24"></vue-feather>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Client Table Card -->
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 py-4 px-4">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="fw-bold mb-0">{{ __('Daftar Pengguna Portal') }}</h5>
                        </div>
                        <div class="col-auto">
                            <div class="input-group input-group-sm" style="width: 280px;">
                                <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3">
                                    <vue-feather type="search" size="14" class="text-muted"></vue-feather>
                                </span>
                                <input v-model="search" type="text" class="form-control bg-light border-start-0 rounded-end-pill py-2" :placeholder="__('Cari nama atau email...')" @keyup.enter="handleSearch">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-uppercase small fw-bold text-muted">
                                <tr>
                                    <th class="ps-4 border-0">{{ __('Nama & Email') }}</th>
                                    <th class="border-0">{{ __('WhatsApp') }}</th>
                                    <th class="border-0">{{ __('Tier Paket') }}</th>
                                    <th class="border-0 text-center">{{ __('Status') }}</th>
                                    <th class="border-0">{{ __('Masa Berlaku') }}</th>
                                    <th class="text-center border-0">{{ __('Akses OTP') }}</th>
                                    <th class="text-end pe-4 border-0">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody class="border-top-0">
                                <tr v-for="client in clients.data" :key="client.id">
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary-subtle text-primary rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold">
                                                {{ client.name.charAt(0) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ client.name }}</div>
                                                <div class="small text-muted">{{ client.email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <vue-feather type="phone" size="12" class="me-2 text-muted"></vue-feather>
                                            <span class="small">{{ client.phone || '-' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill px-3 py-2 fw-medium" :class="getTierBadge(client.produk)">
                                            {{ client.produk || __('Trial') }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill px-3 py-2 fw-medium custom-tooltip" :data-tooltip="__('Status langganan klien saat ini.')" :class="getStatusBadge(client.exp_date)">
                                            {{ getStatusText(client.exp_date) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="small fw-medium">{{ formatDate(client.exp_date) }}</div>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check form-switch d-flex justify-content-center">
                                            <input class="form-check-input cursor-pointer" type="checkbox" role="switch" :checked="client.is_otp_active" @change="toggleOtp(client)">
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button @click="loginAsClient(client.id)" class="btn btn-sm btn-outline-primary rounded-pill px-3 me-2 custom-tooltip" :data-tooltip="__('Lihat dashboard sebagai klien ini.')">
                                            <vue-feather type="eye" size="12" class="me-1"></vue-feather> {{ __('View') }}
                                        </button>
                                        <router-link :to="`/users/${client.id}/edit`" class="btn btn-sm btn-light border rounded-circle p-2 custom-tooltip" :data-tooltip="__('Edit data & paket klien.')">
                                            <vue-feather type="edit-2" size="14" class="text-muted"></vue-feather>
                                        </router-link>
                                    </td>
                                </tr>
                                <tr v-if="clients.data.length === 0">
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        {{ __('Tidak ada data client ditemukan.') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white border-0 py-4 px-4" v-if="clients.links.length > 3">
                    <nav>
                        <ul class="pagination pagination-sm justify-content-center mb-0">
                            <li v-for="link in clients.links" :key="link.label" class="page-item" :class="{ 'active': link.active, 'disabled': !link.url }">
                                <Link class="page-link rounded-pill mx-1 px-3 border-0" :href="link.url || '#'" v-html="link.label"></Link>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>

<style scoped>
.avatar-sm {
    width: 36px;
    height: 36px;
    font-size: 14px;
}
.icon-shape {
    transition: transform 0.2s ease;
}
.card:hover .icon-shape {
    transform: scale(1.1);
}
.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    font-size: 18px;
    line-height: 1;
    vertical-align: middle;
}
</style>

<style scoped>
.avatar-xs {
    width: 32px;
    height: 32px;
    font-size: 12px;
}
.page-wrapper {
    transition: all 0.3s ease;
}
.badge {
    font-weight: 500;
}
</style>
