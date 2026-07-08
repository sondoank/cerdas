<script setup>
import { Head, useForm, usePage } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { ref } from 'vue';
import { message, Modal } from 'ant-design-vue';

const props = defineProps({
    catalogs: Array
});

const page = usePage();
const __ = (key) => {
    const translations = page.props.translations || {};
    return translations[key] || key;
};

const isVisible = ref(false);
const editMode = ref(false);
const catalogForm = useForm({
    id: null,
    catalog_id: '',
    name: '',
    is_active: true
});

const openModal = (catalog = null) => {
    if (catalog) {
        editMode.value = true;
        catalogForm.id = catalog.id;
        catalogForm.catalog_id = catalog.catalog_id;
        catalogForm.name = catalog.name;
        catalogForm.is_active = !!catalog.is_active;
    } else {
        editMode.value = false;
        catalogForm.reset();
    }
    isVisible.value = true;
};

const submit = () => {
    if (editMode.value) {
        catalogForm.put(route('meta-catalogs.update', catalogForm.id), {
            onSuccess: () => {
                message.success(__('Katalog diperbarui.'));
                isVisible.value = false;
            }
        });
    } else {
        catalogForm.post(route('meta-catalogs.store'), {
            onSuccess: () => {
                message.success(__('Katalog berhasil ditambahkan.'));
                isVisible.value = false;
            }
        });
    }
};

const deleteCatalog = (id) => {
    Modal.confirm({
        title: __('Hapus Katalog?'),
        content: __('Hubungan katalog dengan dashboard akan dihapus.'),
        okText: __('Ya, Hapus'),
        okType: 'danger',
        onOk() {
            const form = useForm({});
            form.delete(route('meta-catalogs.destroy', id), {
                onSuccess: () => message.success(__('Katalog dihapus.'))
            });
        }
    });
};
</script>

<template>
    <Head title="Manajemen Katalog Meta (Official)" />

    <MainLayout>
        <div class="page-wrapper">
            <div class="content container-fluid">
                <!-- HERO HEADER -->
                <div class="rounded-4 mb-4 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
                     style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                             <i class="fas fa-shopping-bag" style="color:#c7d2fe;font-size:1.15rem;"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold text-white">{{ __('Katalog Produk Meta') }}</h4>
                            <div class="x-small text-white-50 mt-0.5">WhatsApp Official &bull; {{ __('Katalog') }}</div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap align-items-center">
                        <button @click="openModal()" class="btn btn-sm fw-semibold d-flex align-items-center gap-2"
                                style="background:#6366f1;color:#fff;border:none;border-radius:50px;box-shadow:0 4px 14px rgba(99,102,241,0.4);padding:8px 16px;">
                            <i class="fas fa-plus"></i> {{ __('Tambah Katalog') }}
                        </button>
                    </div>
                </div>

                <!-- Info Card -->
                <div class="card border-0 bg-soft-primary rounded-4 mb-4 text-primary-emphasis">
                    <div class="card-body p-4">
                        <div class="d-flex">
                            <i class="fas fa-info-circle text-primary fs-3 me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold text-primary-emphasis">{{ __('Tentang Katalog Meta') }}</h6>
                                <p class="mb-0 small opacity-75">{{ __('Hubungkan Catalog ID dari Facebook Business Manager Anda untuk mengaktifkan fitur pengiriman pesan produk interaktif. Dengan katalog, pelanggan bisa melihat detail produk langsung di dalam WhatsApp.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- List Catalogs -->
                <div class="row" v-if="catalogs.length > 0">
                    <div class="col-md-6" v-for="catalog in catalogs" :key="catalog.id">
                        <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h5 class="fw-bold text-dark mb-1">{{ catalog.name }}</h5>
                                        <code class="small text-primary">{{ catalog.catalog_id }}</code>
                                    </div>
                                    <span class="badge rounded-pill px-3 py-1.5 fw-semibold" :class="catalog.is_active ? 'bg-success' : 'bg-secondary'">
                                        {{ catalog.is_active ? __('Aktif') : __('Non-aktif') }}
                                    </span>
                                </div>
                                <div class="d-flex gap-2">
                                    <button @click="openModal(catalog)" class="btn btn-sm btn-light border rounded-pill px-3 py-1.5 fw-semibold">
                                        <i class="fas fa-edit me-1 text-secondary"></i> {{ __('Edit') }}
                                    </button>
                                    <button @click="deleteCatalog(catalog.id)" class="btn btn-sm btn-outline-danger border-0 rounded-pill px-3 py-1.5 fw-semibold">
                                        <i class="fas fa-trash-alt me-1"></i> {{ __('Hapus') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty State -->
                <div v-else class="text-center py-5 bg-white rounded-4 shadow-sm">
                    <div class="mb-4">
                        <i class="fas fa-store-slash text-muted display-1 opacity-25"></i>
                    </div>
                    <h4 class="fw-bold text-dark">{{ __('Belum ada katalog terhubung') }}</h4>
                    <p class="text-muted">{{ __('Tambahkan ID Katalog Meta Anda untuk mulai berjualan via WhatsApp.') }}</p>
                </div>
            </div>
        </div>

        <!-- Add/Edit Modal -->
        <Modal v-model:visible="isVisible" :title="editMode ? __('Edit Katalog') : __('Hubungkan Katalog Baru')" :footer="null">
            <form @submit.prevent="submit" class="p-2">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">{{ __('Nama Katalog') }}</label>
                    <input type="text" v-model="catalogForm.name" class="form-control rounded-pill px-4 py-2" :placeholder="__('Contoh: Katalog Toko Utama')" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-dark">{{ __('Meta Catalog ID') }}</label>
                    <input type="text" v-model="catalogForm.catalog_id" class="form-control rounded-pill px-4 py-2" :placeholder="__('Dapatkan dari Meta Business Suite')" :disabled="editMode" required>
                </div>
                <div class="mb-4" v-if="editMode">
                    <label class="d-flex align-items-center cursor-pointer text-dark">
                        <input type="checkbox" v-model="catalogForm.is_active" class="me-2">
                        <span class="small">{{ __('Katalog Aktif') }}</span>
                    </label>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill rounded-pill py-2 fw-bold text-white" :disabled="catalogForm.processing">
                        {{ editMode ? __('Simpan Perubahan') : __('Hubungkan Katalog') }}
                    </button>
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
.bg-soft-primary { background-color: rgba(75, 123, 236, 0.1); color: #4b7bec; }
.cursor-pointer { cursor: pointer; }
</style>
