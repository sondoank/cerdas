<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref } from 'vue';
import { message, Modal } from 'ant-design-vue';

const props = defineProps({
    flows: Array
});

const page = usePage();
const __ = (key) => {
    const translations = page.props.translations || {};
    return translations[key] || key;
};

const isVisible = ref(false);
const flowForm = useForm({
    flow_id: '',
    name: ''
});

const openModal = () => {
    flowForm.reset();
    isVisible.value = true;
};

const submit = () => {
    flowForm.post(route('meta-flows.store'), {
        onSuccess: () => {
            message.success(__('WhatsApp Flow berhasil dihubungkan.'));
            isVisible.value = false;
        }
    });
};

const deleteFlow = (id) => {
    Modal.confirm({
        title: __('Hapus Flow?'),
        content: __('Data Flow akan dihapus dari dashboard.'),
        okText: __('Ya, Hapus'),
        okType: 'danger',
        onOk() {
            const form = useForm({});
            form.delete(route('meta-flows.destroy', id), {
                onSuccess: () => message.success(__('Flow berhasil dihapus.'))
            });
        }
    });
};
</script>

<template>
    <Head title="Manajemen WhatsApp Flows (Official)" />

    <MainLayout>
        <div class="page-wrapper">
            <div class="content container-fluid">
                <!-- HERO HEADER -->
                <div class="rounded-4 mb-4 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
                     style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                             <i class="fas fa-wpforms" style="color:#c7d2fe;font-size:1.15rem;"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold text-white">{{ __('WhatsApp Flows') }}</h4>
                            <div class="x-small text-white-50 mt-0.5">WhatsApp Official &bull; {{ __('Interactive Flows') }}</div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap align-items-center">
                        <button @click="openModal" class="btn btn-sm fw-semibold d-flex align-items-center gap-2"
                                style="background:#6366f1;color:#fff;border:none;border-radius:50px;box-shadow:0 4px 14px rgba(99,102,241,0.4);padding:8px 16px;">
                            <i class="fas fa-plus"></i> {{ __('Tambah Flow') }}
                        </button>
                    </div>
                </div>

                <!-- Feature High-light -->
                <div class="card border-0 bg-primary text-white rounded-4 shadow-lg mb-4 overflow-hidden position-relative" style="background: linear-gradient(135deg, #312e81 0%, #4338ca 100%) !important;">
                    <div class="card-body p-4 position-relative z-10">
                        <div class="row align-items-center">
                            <div class="col-lg-8">
                                <h5 class="fw-bold mb-2 text-white">{{ __('Formulir Interaktif (WhatsApp Flows)') }}</h5>
                                <p class="mb-0 opacity-75 small">{{ __('Gunakan WhatsApp Flows untuk mengumpulkan data pelanggan, survei, atau pemesanan langsung di dalam aplikasi WhatsApp. Daftarkan Flow ID Anda di sini untuk menggunakannya dalam pengiriman pesan.') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="position-absolute top-50 end-0 translate-middle-y opacity-25 me-n4">
                        <i class="fas fa-wpforms" style="font-size: 100px;"></i>
                    </div>
                </div>

                <!-- Logs Grid -->
                <div class="row" v-if="flows.length > 0">
                    <div class="col-xl-4 col-md-6" v-for="flow in flows" :key="flow.id">
                        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="p-2 bg-soft-primary rounded-3 text-primary">
                                        <i class="fas fa-list-alt fs-5"></i>
                                    </div>
                                    <span class="badge bg-success rounded-pill px-3 py-1.5 fw-semibold">{{ flow.status }}</span>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">{{ flow.name }}</h6>
                                <p class="small text-muted mb-3">ID: <code>{{ flow.flow_id }}</code></p>
                                <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                    <button @click="deleteFlow(flow.id)" class="btn btn-link text-danger p-0 small text-decoration-none fw-semibold">
                                        <i class="fas fa-trash me-1"></i> {{ __('Hapus') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <div class="mb-4">
                        <i class="fas fa-clipboard-list text-muted display-1 opacity-25"></i>
                    </div>
                    <h4 class="fw-bold text-dark">{{ __('Belum ada Flow terhubung') }}</h4>
                    <p class="text-muted">{{ __('Daftarkan WhatsApp Flow yang sudah Anda buat di Meta Business Suite.') }}</p>
                </div>
            </div>
        </div>

        <!-- Add Modal -->
        <Modal v-model:visible="isVisible" :title="__('Hubungkan WhatsApp Flow')" :footer="null">
            <form @submit.prevent="submit" class="p-2">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">{{ __('Nama Flow') }}</label>
                    <input type="text" v-model="flowForm.name" class="form-control rounded-pill px-4 py-2" :placeholder="__('Misal: Form Survei Kepuasan')" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-dark">{{ __('Meta Flow ID') }}</label>
                    <input type="text" v-model="flowForm.flow_id" class="form-control rounded-pill px-4 py-2" :placeholder="__('ID Flow dari Meta Business Suite')" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill rounded-pill py-2 fw-bold text-white" :disabled="flowForm.processing">{{ __('Hubungkan') }}</button>
                    <button type="button" @click="isVisible = false" class="btn btn-light flex-fill rounded-pill py-2 text-dark">{{ __('Batal') }}</button>
                </div>
            </form>
        </Modal>
    </MainLayout>
</template>

<style scoped>
.page-wrapper {
    background: #f4f7fe;
    min-height: 100vh;
}
.rounded-4 { border-radius: 1rem !important; }
.bg-soft-primary { background-color: rgba(75, 123, 236, 0.1); }
</style>
