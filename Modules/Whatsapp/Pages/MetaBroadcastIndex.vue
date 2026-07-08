<template>
    <Head :title="__('Riwayat Broadcast Official')" />

    <MainLayout>
        <div class="page-wrapper">
            <div class="content container-fluid">
                <!-- HERO HEADER -->
                <div class="rounded-4 mb-4 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
                     style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                             <i class="fas fa-bullhorn" style="color:#c7d2fe;font-size:1.15rem;"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold text-white">{{ __('Riwayat Broadcast Official') }}</h4>
                            <div class="x-small text-white-50 mt-0.5">WhatsApp Official &bull; {{ __('Riwayat Broadcast') }}</div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap align-items-center">
                        <Link :href="route('wom.broadcast.create')" class="btn btn-sm fw-semibold d-flex align-items-center gap-2"
                                style="background:#6366f1;color:#fff;border:none;border-radius:50px;box-shadow:0 4px 14px rgba(99,102,241,0.4);padding:8px 16px;">
                            <i class="fas fa-plus"></i> {{ __('Baru') }}
                        </Link>
                    </div>
                </div>

                <div v-if="$page.props.flash.success" class="alert alert-success alert-dismissible fade show border-0 rounded-4 shadow-sm mb-4" role="alert">
                    {{ $page.props.flash.success }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

                <div class="row mb-4 g-3">
                    <!-- Total Broadcast -->
                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #312e81 0%, #4338ca 100%) !important;">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(255,255,255,0.15);">
                                        <i class="fas fa-paper-plane text-white" style="font-size: 1.1rem;"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="text-white-50 mb-1 small fw-semibold text-uppercase tracking-wider" style="font-size: 0.7rem;">{{ __('Total') }}</h6>
                                        <h4 class="mb-0 fw-bold text-white">{{ stats?.total || broadcasts.total }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Terkirim -->
                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #064e3b 0%, #10b981 100%) !important;">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(255,255,255,0.2);">
                                        <i class="fas fa-check-circle text-white" style="font-size: 1.1rem;"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="text-white-50 mb-1 small fw-semibold text-uppercase tracking-wider" style="font-size: 0.7rem;">{{ __('Terkirim') }}</h6>
                                        <h4 class="mb-0 fw-bold text-white">{{ stats?.terkirim || 0 }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gagal -->
                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #7f1d1d 0%, #ef4444 100%) !important;">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(255,255,255,0.2);">
                                        <i class="fas fa-times-circle text-white" style="font-size: 1.1rem;"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="text-white-50 mb-1 small fw-semibold text-uppercase tracking-wider" style="font-size: 0.7rem;">{{ __('Gagal') }}</h6>
                                        <h4 class="mb-0 fw-bold text-white">{{ stats?.gagal || 0 }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Proses / Pending -->
                    <div class="col-6 col-md-3">
                        <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #7c2d12 0%, #f59e0b 100%) !important;">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(255,255,255,0.2);">
                                        <i class="fas fa-clock text-white" style="font-size: 1.1rem;"></i>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="text-white-50 mb-1 small fw-semibold text-uppercase tracking-wider" style="font-size: 0.7rem;">{{ __('Proses') }}</h6>
                                        <h4 class="mb-0 fw-bold text-white">{{ (stats?.proses || 0) + (stats?.antre || 0) }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white border-bottom-0 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted small fw-medium">{{ __('Show') }}</span>
                            <select v-model="perPage" class="form-select form-select-sm rounded-pill border-light-subtle shadow-sm ps-3 pe-4" style="width: auto; cursor: pointer;">
                                <option value="15">15</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                                <option value="300">300</option>
                                <option value="all">All</option>
                            </select>
                            <span class="text-muted small fw-medium">{{ __('entries') }}</span>
                        </div>
                        <div class="d-flex align-items-center" style="width: 250px;">
                            <div class="input-group input-group-sm shadow-sm rounded-pill">
                                <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" v-model="search" class="form-control border-start-0 rounded-end-pill bg-white" :placeholder="__('Search...')">
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3">{{ __('Tanggal') }}</th>
                                    <th>{{ __('Penerima') }}</th>
                                    <th>{{ __('Template') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Laporan') }}</th>
                                    <th class="text-end pe-4" width="100">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in broadcasts.data" :key="item.id">
                                    <td class="ps-4 small text-muted">{{ formatDate(item.created_at) }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ item.phone }}</div>
                                    </td>
                                    <td><span class="badge bg-soft-info text-info border border-info border-opacity-10 px-2 py-1.5 fw-semibold">{{ item.message }}</span></td>
                                    <td>
                                        <span v-if="item.status == 2" class="badge bg-success rounded-pill px-3 py-1.5 fw-semibold">{{ __('Terkirim') }}</span>
                                        <span v-else-if="item.status == 3 || item.status == 4" class="badge bg-danger rounded-pill px-3 py-1.5 fw-semibold">{{ __('Gagal') }}</span>
                                        <span v-else-if="item.status == 1 || item.status == 9" class="badge bg-warning rounded-pill px-3 py-1.5 fw-semibold text-dark">{{ __('Proses') }}</span>
                                        <span v-else class="badge bg-secondary rounded-pill px-3 py-1.5 fw-semibold">{{ __('Antre') }}</span>
                                    </td>
                                    <td><small class="text-muted">{{ item.report || '-' }}</small></td>
                                    <td class="text-end pe-4">
                                        <button @click="deleteBroadcast(item.id)" class="btn btn-sm btn-soft-danger rounded-circle p-2 d-flex align-items-center justify-content-center ms-auto" style="width: 32px; height: 32px;" :title="__('Hapus')">
                                            <i class="fa fa-trash-alt" style="font-size: 0.85rem;"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="broadcasts.data.length === 0">
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        {{ __('Belum ada data broadcast.') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div v-if="broadcasts.links && broadcasts.links.length > 3" class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm mb-0">
                                <li v-for="(link, k) in broadcasts.links" :key="k" class="page-item" :class="{ 'active': link.active, 'disabled': !link.url }">
                                    <Link :href="link.url || '#'" class="page-link rounded-pill mx-1" v-html="link.label"></Link>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>

<script setup>
import { ref, watch } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import Swal from 'sweetalert2';

const props = defineProps({
    broadcasts: Object,
    stats: Object,
    filters: Object
});

const search = ref(props.filters?.search || '');
const perPage = ref(props.filters?.perPage || 15);

let searchTimeout = null;

watch([search, perPage], ([newSearch, newPerPage]) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        router.get(route('wom.broadcast'), {
            search: newSearch,
            perPage: newPerPage
        }, { preserveState: true, replace: true });
    }, 300);
});

const page = usePage();
const __ = (key) => {
    const translations = page.props.translations || {};
    return translations[key] || key;
};

function formatDate(dateString) {
    if (!dateString) return '-';
    return new Date(dateString).toLocaleString('id-ID');
}

function deleteBroadcast(id) {
    Swal.fire({
        title: __('Apakah Anda yakin?'),
        text: __('Data broadcast ini akan dihapus permanen!'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: __('Ya, hapus!'),
        cancelButtonText: __('Batal')
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(route('wom.broadcast.destroy', id), {
                onSuccess: () => {
                    Swal.fire(__('Terhapus!'), __('Broadcast telah dihapus.'), 'success');
                }
            });
        }
    });
}
</script>

<style scoped>
.page-wrapper { background: #f4f7fe; min-height: 100vh; }
.rounded-4 { border-radius: 1.25rem !important; }
.bg-soft-info { background-color: rgba(13, 202, 240, 0.1); }
.btn-soft-danger { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }
.btn-soft-danger:hover { background-color: #dc3545; color: #fff; }
</style>
