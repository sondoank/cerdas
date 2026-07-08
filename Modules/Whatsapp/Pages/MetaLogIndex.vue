<script setup>
import { Head, router, Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref } from 'vue';
import { Modal } from 'ant-design-vue';
import debounce from 'lodash/debounce';

const props = defineProps({
    logs: Object,
    filters: Object
});

const search = ref(props.filters.search || '');
const type = ref(props.filters.type || '');
const selectedLog = ref(null);
const isVisible = ref(false);

const handleSearch = debounce(() => {
    router.get(route('meta-logs.index'), { search: search.value, type: type.value }, { preserveState: true, replace: true });
}, 500);

const viewDetails = (log) => {
    selectedLog.value = log;
    isVisible.value = true;
};
</script>

<template>
    <Head :title="__('Log Debugging Meta (Official)')" />

    <MainLayout>
        <div class="page-wrapper">
            <div class="content container-fluid">
                <!-- HERO HEADER -->
                <div class="rounded-4 mb-4 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
                     style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                             <i class="fas fa-terminal" style="color:#c7d2fe;font-size:1.15rem;"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold text-white">{{ __('Log Debugging Meta Official') }}</h4>
                            <div class="x-small text-white-50 mt-0.5">WhatsApp Official &bull; {{ __('Webhook Logs') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="input-group border rounded-pill px-3 py-1">
                                    <span class="input-group-text bg-transparent border-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="text" v-model="search" @input="handleSearch" class="form-control border-0 shadow-none text-dark" :placeholder="__('Cari Meta ID (Message ID)...')">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <select v-model="type" @change="handleSearch" class="form-select border rounded-pill px-4 py-2 text-dark">
                                    <option value="">{{ __('Semua Tipe') }}</option>
                                    <option value="incoming_message">{{ __('Pesan Masuk') }}</option>
                                    <option value="status_update">{{ __('Update Status') }}</option>
                                    <option value="other">{{ __('Lainnya') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Logs Table -->
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4 py-3">{{ __('Waktu') }}</th>
                                    <th>{{ __('Tipe') }}</th>
                                    <th>{{ __('Meta ID') }}</th>
                                    <th class="text-end pe-4">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="log in logs.data" :key="log.id">
                                    <td class="ps-4 small text-muted">{{ new Date(log.created_at).toLocaleString('id-ID') }}</td>
                                    <td>
                                        <span class="badge rounded-pill px-3 py-1.5 fw-semibold" :class="log.type === 'incoming_message' ? 'bg-soft-info text-info border border-info border-opacity-10' : 'bg-soft-secondary text-secondary border border-secondary border-opacity-10'">
                                            {{ log.type === 'incoming_message' ? __('Pesan Masuk') : (log.type === 'status_update' ? __('Update Status') : __(log.type)) }}
                                        </span>
                                    </td>
                                    <td><code class="small text-primary fw-medium">{{ log.meta_id || '-' }}</code></td>
                                    <td class="text-end pe-4">
                                        <button @click="viewDetails(log)" class="btn btn-sm btn-light border rounded-pill px-3 py-1.5 fw-semibold">
                                            <i class="fas fa-eye me-1 text-secondary"></i> {{ __('Detail Raw') }}
                                        </button>
                                    </td>
                                </tr>
                                <tr v-if="logs.data.length === 0">
                                    <td colspan="4" class="text-center py-5 text-muted">{{ __('Belum ada log terekam.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="card-footer bg-white border-0 py-3" v-if="logs.links.length > 3">
                        <nav>
                            <ul class="pagination pagination-sm justify-content-center mb-0">
                                <li class="page-item" v-for="link in logs.links" :key="link.label" :class="{ active: link.active, disabled: !link.url }">
                                    <Link :href="link.url || '#'" class="page-link rounded-pill mx-1" v-html="link.label"></Link>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Modal -->
        <Modal v-model:visible="isVisible" :title="__('Raw Webhook Payload')" width="800px" :footer="null">
            <div v-if="selectedLog" class="p-2">
                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <span class="badge bg-primary px-3 py-1.5 rounded-pill fw-semibold">{{ selectedLog.type === 'incoming_message' ? __('Pesan Masuk') : (selectedLog.type === 'status_update' ? __('Update Status') : __(selectedLog.type)) }}</span>
                    <span class="small text-muted">{{ new Date(selectedLog.created_at).toLocaleString('id-ID') }}</span>
                </div>
                <div class="bg-dark text-success p-4 rounded-4 overflow-auto shadow-inner" style="max-height: 500px; font-family: monospace;">
                    <pre class="mb-0 small"><code class="text-success">{{ JSON.stringify(selectedLog.payload, null, 2) }}</code></pre>
                </div>
            </div>
        </Modal>
    </MainLayout>
</template>

<style scoped>
.page-wrapper {
    background: #f4f7fe;
    min-height: 100vh;
}
.rounded-4 { border-radius: 1rem !important; }
.bg-soft-info { background-color: rgba(13, 202, 240, 0.1); color: #0dcaf0; }
.bg-soft-secondary { background-color: rgba(108, 117, 125, 0.1); color: #6c757d; }
.shadow-inner { box-shadow: inset 0 2px 10px rgba(0,0,0,0.2); }
</style>
