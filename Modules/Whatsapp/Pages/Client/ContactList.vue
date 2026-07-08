<script setup>
import { Head, Link, useForm, usePage, router } from '@inertiajs/vue3';
import PortalLayout from '@/Layouts/PortalLayout.vue';
import { ref, watch, computed } from 'vue';
import VueFeather from 'vue-feather';
import axios from 'axios';
import Swal from 'sweetalert2';

const props = defineProps({
    contacts: Object,
    categories: Array,
    filters: Object,
    user: Object,
    stats: Object
});

const search = ref(props.filters.search || '');
const pipelineFilter = ref(props.filters.pipeline_status || '');
const showAddModal = ref(false);
const showImportModal = ref(false);
const isProcessing = ref(false);
const activeTab = ref('profile');
const selectedContactNotes = ref([]);

const __ = (key) => {
    const translations = usePage().props.translations || {};
    return translations[key] || key;
};

const contactForm = useForm({
    id: null,
    sapaan: '',
    panggilan: '',
    name: '',
    phone: '',
    email: '',
    category: '',
    alamat: '',
    pipeline_status: 'Lead',
    tags: '',
    source: '',
    tgl_lahir: '',
    provinsi: '',
    kabupaten: '',
    kecamatan: ''
});

const noteForm = useForm({
    id: null,
    note: ''
});

const importForm = useForm({
    file: null,
    category: ''
});

const handleSearch = () => {
    router.get(route('client.portal.contacts'), { 
        search: search.value,
        pipeline_status: pipelineFilter.value,
        per_page: props.filters.per_page 
    }, {
        preserveState: true,
        replace: true
    });
};

const openAddModal = (contact = null) => {
    activeTab.value = 'profile';
    if (contact) {
        contactForm.id = contact.id;
        contactForm.sapaan = contact.sapaan || '';
        contactForm.panggilan = contact.panggilan || '';
        contactForm.name = contact.name || '';
        contactForm.phone = contact.phone || '';
        contactForm.email = contact.email || '';
        contactForm.category = contact.category || '';
        contactForm.alamat = contact.alamat || '';
        contactForm.pipeline_status = contact.pipeline_status || 'Lead';
        contactForm.tags = contact.tags || '';
        contactForm.source = contact.source || '';
        contactForm.tgl_lahir = contact.tgl_lahir || '';
        contactForm.provinsi = contact.provinsi || '';
        contactForm.kabupaten = contact.kabupaten || '';
        contactForm.kecamatan = contact.kecamatan || '';
        
        noteForm.id = contact.id;
        
        try {
            const cd = JSON.parse(contact.custom_data || '{}');
            selectedContactNotes.value = cd.notes || [];
        } catch (e) {
            selectedContactNotes.value = [];
        }
    } else {
        contactForm.reset();
        contactForm.id = null;
        contactForm.pipeline_status = 'Lead';
        noteForm.id = null;
        selectedContactNotes.value = [];
    }
    showAddModal.value = true;
};

const submitContact = () => {
    contactForm.post(route('client.portal.contacts.store'), {
        onSuccess: () => {
            showAddModal.value = false;
            contactForm.reset();
            Swal.fire('Berhasil', 'Kontak berhasil disimpan', 'success');
        }
    });
};

const submitNote = () => {
    if (!noteForm.note.trim()) return;
    
    noteForm.post(route('client.portal.contacts.note'), {
        onSuccess: () => {
            noteForm.reset('note');
            // Optimistically add to UI
            selectedContactNotes.value.push({
                date: new Date().toLocaleString(),
                note: noteForm.note,
                author: props.user.name
            });
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Catatan ditambahkan',
                showConfirmButton: false,
                timer: 1500
            });
        }
    });
};

const deleteContact = (id) => {
    Swal.fire({
        title: __('Apakah Anda yakin?'),
        text: __('Kontak ini akan dihapus permanen'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: __('Ya, Hapus'),
        cancelButtonText: __('Batal')
    }).then((result) => {
        if (result.isConfirmed) {
            router.post(route('client.portal.contacts.delete'), { id }, {
                onSuccess: () => Swal.fire('Dihapus!', 'Kontak telah dihapus.', 'success')
            });
        }
    });
};

const submitImport = () => {
    if (!importForm.file) {
        Swal.fire('Error', 'Silakan pilih file terlebih dahulu', 'error');
        return;
    }
    
    isProcessing.value = true;
    importForm.post(route('client.portal.contacts.import'), {
        onSuccess: () => {
            showImportModal.value = false;
            importForm.reset();
            isProcessing.value = false;
            Swal.fire('Berhasil', 'Proses impor sedang berjalan di latar belakang.', 'success');
        },
        onError: () => isProcessing.value = false
    });
};

const getInitials = (name) => {
    if (!name) return 'U';
    return name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0, 2);
};

const getStatusColor = (status) => {
    switch (status) {
        case 'Customer': return 'success';
        case 'Prospect': return 'primary';
        case 'Churned': return 'danger';
        default: return 'dark';
    }
};

const openWhatsApp = (phone) => {
    let formattedPhone = phone.replace(/\D/g, '');
    if (formattedPhone.startsWith('0')) {
        formattedPhone = '62' + formattedPhone.substring(1);
    }
    window.open(`https://wa.me/${formattedPhone}`, '_blank');
};
</script>

<template>
    <Head title="Manajemen Kontak & CRM" />

    <PortalLayout>
        <div class="container-fluid py-4">
            <!-- Header Section -->
            <div class="row mb-4 align-items-center">
                <div class="col-md-6">
                    <h4 class="fw-bold text-dark mb-1">{{ __('Sales Pipeline & Kontak') }}</h4>
                    <p class="text-muted mb-0">{{ __('Pantau database prospek dan progres penjualan Anda secara terukur') }}</p>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <button @click="showImportModal = true" class="btn btn-outline-primary rounded-pill px-4 me-2">
                        <vue-feather type="download" size="16" class="me-2"></vue-feather>
                        {{ __('Impor Excel') }}
                    </button>
                    <button @click="openAddModal()" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <vue-feather type="plus" size="16" class="me-2"></vue-feather>
                        {{ __('Tambah Data') }}
                    </button>
                </div>
            </div>

            <!-- CRM Stats Dashboard -->
            <div class="row g-3 mb-4" v-if="stats">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                        <div class="card-body p-3 d-flex align-items-center">
                            <div class="avatar-md bg-dark-subtle text-dark rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                                <vue-feather type="users" size="24"></vue-feather>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1 fs-xs fw-bold text-uppercase">Total Kontak</h6>
                                <h3 class="mb-0 fw-bold text-dark">{{ stats.total || 0 }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                        <div class="card-body p-3 d-flex align-items-center">
                            <div class="avatar-md bg-secondary text-white rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                                <vue-feather type="target" size="24"></vue-feather>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1 fs-xs fw-bold text-uppercase">Leads (Baru)</h6>
                                <h3 class="mb-0 fw-bold text-dark">{{ stats.lead || 0 }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                        <div class="card-body p-3 d-flex align-items-center">
                            <div class="avatar-md bg-primary text-white rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                                <vue-feather type="message-circle" size="24"></vue-feather>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1 fs-xs fw-bold text-uppercase">Prospect (Follow Up)</h6>
                                <h3 class="mb-0 fw-bold text-dark">{{ stats.prospect || 0 }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                        <div class="card-body p-3 d-flex align-items-center">
                            <div class="avatar-md bg-success text-white rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                                <vue-feather type="check-circle" size="24"></vue-feather>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1 fs-xs fw-bold text-uppercase">Customers (Closing)</h6>
                                <h3 class="mb-0 fw-bold text-dark">{{ stats.customer || 0 }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search & Filters -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="input-group input-group-merge border rounded-pill px-3">
                                <span class="input-group-text bg-transparent border-0">
                                    <vue-feather type="search" size="18" class="text-muted"></vue-feather>
                                </span>
                                <input 
                                    v-model="search" 
                                    type="text" 
                                    class="form-control bg-transparent border-0 py-2" 
                                    placeholder="Cari nama, nomor WhatsApp, atau kategori..."
                                    @keyup.enter="handleSearch"
                                >
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select v-model="pipelineFilter" class="form-select border rounded-pill py-2 text-muted" @change="handleSearch">
                                <option value="">Semua Status Pipeline</option>
                                <option value="Lead">Lead</option>
                                <option value="Prospect">Prospect</option>
                                <option value="Customer">Customer</option>
                                <option value="Churned">Churned</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button @click="handleSearch" class="btn btn-dark rounded-pill w-100 py-2">
                                {{ __('Cari Data') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contacts Table -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4 py-3 text-uppercase fs-xs fw-bold text-muted">{{ __('Nama Prospek/Klien') }}</th>
                                <th class="py-3 text-uppercase fs-xs fw-bold text-muted">{{ __('Status Sales') }}</th>
                                <th class="py-3 text-uppercase fs-xs fw-bold text-muted">{{ __('Segmen / Tags') }}</th>
                                <th class="py-3 text-uppercase fs-xs fw-bold text-muted">{{ __('Kontak WA') }}</th>
                                <th class="pe-4 py-3 text-end text-uppercase fs-xs fw-bold text-muted">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="contact in contacts.data" :key="contact.id">
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold me-3">
                                            {{ getInitials(contact.name) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">
                                                <span v-if="contact.sapaan" class="text-primary me-1">{{ contact.sapaan }}</span>
                                                {{ contact.name || __('Tanpa Nama') }}
                                                <span v-if="contact.panggilan" class="text-muted small ms-1">({{ contact.panggilan }})</span>
                                            </div>
                                            <div class="small text-muted">
                                                <vue-feather type="map-pin" size="10" class="me-1"></vue-feather>
                                                {{ contact.provinsi || contact.alamat || '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <span :class="`badge bg-${getStatusColor(contact.pipeline_status || 'Lead')}-subtle text-${getStatusColor(contact.pipeline_status || 'Lead')} border border-${getStatusColor(contact.pipeline_status || 'Lead')}-subtle rounded-pill px-3`">
                                        {{ contact.pipeline_status || 'Lead' }}
                                    </span>
                                </td>
                                <td class="py-3">
                                    <div class="d-flex flex-column gap-1">
                                        <span class="badge bg-light text-dark border rounded-pill px-3 w-fit-content">
                                            {{ contact.category || 'General' }}
                                        </span>
                                        <span v-if="contact.tags" class="small text-muted"><vue-feather type="tag" size="10" class="me-1"></vue-feather> {{ contact.tags }}</span>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="small text-dark fw-bold mb-1 d-flex align-items-center cursor-pointer" @click="openWhatsApp(contact.phone)">
                                        <div class="bg-success rounded-circle d-flex align-items-center justify-content-center me-2" style="width:20px; height:20px;">
                                            <vue-feather type="message-circle" size="12" class="text-white"></vue-feather>
                                        </div>
                                        {{ contact.phone }}
                                    </div>
                                    <div class="small text-muted">
                                        <vue-feather type="mail" size="10" class="me-1"></vue-feather>
                                        {{ contact.email || '-' }}
                                    </div>
                                </td>
                                <td class="pe-4 py-3 text-end">
                                    <button @click="openWhatsApp(contact.phone)" class="btn btn-sm btn-success rounded-pill me-2 px-3 shadow-sm d-inline-flex align-items-center">
                                        <vue-feather type="message-circle" size="14" class="me-1"></vue-feather> Chat WA
                                    </button>
                                    <button @click="openAddModal(contact)" class="btn btn-icon btn-sm btn-soft-warning rounded-circle me-1" title="Edit & Catatan">
                                        <vue-feather type="edit-3" size="14"></vue-feather>
                                    </button>
                                    <button @click="deleteContact(contact.id)" class="btn btn-icon btn-sm btn-soft-danger rounded-circle" title="Hapus">
                                        <vue-feather type="trash-2" size="14"></vue-feather>
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="contacts.data.length === 0">
                                <td colspan="5" class="text-center py-5">
                                    <div class="py-4">
                                        <vue-feather type="users" size="48" class="text-muted mb-3"></vue-feather>
                                        <h5 class="text-muted">{{ __('Belum ada kontak ditemukan') }}</h5>
                                        <button @click="openAddModal()" class="btn btn-link">{{ __('Mulai tambahkan kontak baru') }}</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="card-footer bg-white border-0 py-3" v-if="contacts.links.length > 3">
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-sm justify-content-center mb-0">
                            <li v-for="link in contacts.links" :key="link.label" class="page-item" :class="{ 'active': link.active, 'disabled': !link.url }">
                                <Link class="page-link rounded-pill mx-1 border-0 shadow-none" :href="link.url || '#'" v-html="link.label"></Link>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Add/Edit Modal (CRM Style) -->
        <div v-if="showAddModal" class="modal fade show d-block" style="background: rgba(0,0,0,0.5); z-index: 1050;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header border-bottom pb-3">
                        <h5 class="fw-bold mb-0">{{ contactForm.id ? __('Detail & Riwayat Klien') : __('Tambah Prospek Baru') }}</h5>
                        <button @click="showAddModal = false" class="btn-close shadow-none"></button>
                    </div>
                    
                    <!-- Tabs Navigation -->
                    <div class="px-3 pt-3" v-if="contactForm.id">
                        <ul class="nav nav-tabs nav-tabs-custom border-bottom-0" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-bold" :class="{ 'active': activeTab === 'profile' }" @click="activeTab = 'profile'">
                                    <vue-feather type="user" size="14" class="me-1"></vue-feather> Profil Data
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-bold" :class="{ 'active': activeTab === 'notes' }" @click="activeTab = 'notes'">
                                    <vue-feather type="list" size="14" class="me-1"></vue-feather> Riwayat Interaksi
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="modal-body p-4 bg-light rounded-bottom-4">
                        
                        <!-- TAB: PROFILE -->
                        <div v-show="activeTab === 'profile'">
                            <form @submit.prevent="submitContact">
                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="card border-0 shadow-sm rounded-4 mb-3">
                                            <div class="card-body">
                                                <h6 class="fw-bold text-muted mb-3 fs-xs text-uppercase">Informasi Dasar</h6>
                                                <div class="row">
                                                    <div class="col-md-4 mb-3">
                                                        <label class="form-label small fw-bold d-flex align-items-center">{{ __('Sapaan') }} <vue-feather type="help-circle" size="12" class="text-muted ms-1 cursor-pointer" title="Sapaan default saat mengirim pesan otomatis (Contoh: Halo Pak, Halo Bu)"></vue-feather></label>
                                                        <select v-model="contactForm.sapaan" class="form-select rounded-3 bg-light border-0">
                                                            <option value="">- {{ __('Pilih') }} -</option>
                                                            <option value="Pak">Pak</option>
                                                            <option value="Bu">Bu</option>
                                                            <option value="Mas">Mas</option>
                                                            <option value="Mbak">Mbak</option>
                                                            <option value="Bang">Bang</option>
                                                            <option value="Om">Om</option>
                                                            <option value="Tante">Tante</option>
                                                            <option value="Chi">Chi</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-8 mb-3">
                                                        <label class="form-label small fw-bold d-flex align-items-center">{{ __('Nama Lengkap') }} <span class="text-danger ms-1">*</span> <vue-feather type="help-circle" size="12" class="text-muted ms-1 cursor-pointer" title="Nama panggilan atau nama lengkap prospek"></vue-feather></label>
                                                        <input v-model="contactForm.name" type="text" class="form-control rounded-3 bg-light border-0" placeholder="Contoh: John Doe" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label small fw-bold d-flex align-items-center">{{ __('Nomor WhatsApp') }} <span class="text-danger ms-1">*</span> <vue-feather type="help-circle" size="12" class="text-muted ms-1 cursor-pointer" title="Sistem otomatis memformat awalan 0 menjadi 62"></vue-feather></label>
                                                        <input v-model="contactForm.phone" type="text" class="form-control rounded-3 bg-light border-0" placeholder="Contoh: 628123456789" required @input="contactForm.phone = contactForm.phone.replace(/\D/g, '')">
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label small fw-bold d-flex align-items-center">{{ __('Email') }} <vue-feather type="help-circle" size="12" class="text-muted ms-1 cursor-pointer" title="Alamat email aktif untuk keperluan database cadangan"></vue-feather></label>
                                                        <input v-model="contactForm.email" type="email" class="form-control rounded-3 bg-light border-0" placeholder="email@example.com">
                                                    </div>
                                                </div>
                                                <div class="mb-0">
                                                    <label class="form-label small fw-bold d-flex align-items-center">{{ __('Alamat / Wilayah') }} <vue-feather type="help-circle" size="12" class="text-muted ms-1 cursor-pointer" title="Berguna jika Anda ingin menargetkan broadcast spesifik ke kota tertentu"></vue-feather></label>
                                                    <textarea v-model="contactForm.alamat" class="form-control rounded-3 bg-light border-0 mb-2" rows="2" placeholder="Alamat lengkap..."></textarea>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <input v-model="contactForm.provinsi" type="text" class="form-control form-control-sm rounded-3 bg-light border-0" placeholder="Provinsi">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <input v-model="contactForm.kabupaten" type="text" class="form-control form-control-sm rounded-3 bg-light border-0" placeholder="Kota/Kabupaten">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="card border-0 shadow-sm rounded-4 mb-3">
                                            <div class="card-body">
                                                <h6 class="fw-bold text-muted mb-3 fs-xs text-uppercase">Pengaturan Sales Tracker</h6>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold text-primary d-flex align-items-center">{{ __('Status Pipeline') }} <vue-feather type="help-circle" size="12" class="text-primary ms-1 cursor-pointer" title="Lacak sejauh mana tahapan negosiasi prospek ini agar mudah difollow-up"></vue-feather></label>
                                                    <select v-model="contactForm.pipeline_status" class="form-select rounded-3 border-primary bg-primary-subtle text-primary fw-bold">
                                                        <option value="Lead">Lead (Prospek Baru)</option>
                                                        <option value="Prospect">Prospect (Dihubungi)</option>
                                                        <option value="Customer">Customer (Klien)</option>
                                                        <option value="Churned">Churned (Hilang/Batal)</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold d-flex align-items-center">{{ __('Segmen Market') }} <vue-feather type="help-circle" size="12" class="text-muted ms-1 cursor-pointer" title="Kategori utama (Contoh: Reseller, Retail, VIP) agar mudah di-blast"></vue-feather></label>
                                                    <input v-model="contactForm.category" type="text" class="form-control rounded-3 bg-light border-0" placeholder="Contoh: Reseller">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold d-flex align-items-center">{{ __('Tags (Koma)') }} <vue-feather type="help-circle" size="12" class="text-muted ms-1 cursor-pointer" title="Label tambahan bebas, pisahkan dengan koma (Contoh: promo1, komplain)"></vue-feather></label>
                                                    <input v-model="contactForm.tags" type="text" class="form-control rounded-3 bg-light border-0" placeholder="VIP, PromoA">
                                                </div>
                                                <div class="mb-0">
                                                    <label class="form-label small fw-bold d-flex align-items-center">{{ __('Sumber Platform') }} <vue-feather type="help-circle" size="12" class="text-muted ms-1 cursor-pointer" title="Dari mana kontak ini berasal? (Contoh: FB Ads, IG Ads, TikTok)"></vue-feather></label>
                                                    <input v-model="contactForm.source" type="text" class="form-control rounded-3 bg-light border-0" placeholder="FB Ads, Referal">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-end mt-2">
                                    <button type="button" @click="showAddModal = false" class="btn btn-light rounded-pill px-4 me-2">{{ __('Tutup') }}</button>
                                    <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm" :disabled="!contactForm.name || !contactForm.phone || contactForm.processing">
                                        <vue-feather type="save" size="16" class="me-2"></vue-feather>
                                        {{ contactForm.processing ? __('Menyimpan...') : __('Simpan Profil') }}
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- TAB: NOTES / HISTORY -->
                        <div v-show="activeTab === 'notes'">
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="card border-0 shadow-sm rounded-4 h-100">
                                        <div class="card-body p-0">
                                            <div class="p-3 border-bottom bg-white rounded-top-4">
                                                <h6 class="fw-bold mb-0 text-dark">Riwayat Interaksi via WA Official</h6>
                                            </div>
                                            <div class="p-3" style="max-height: 400px; overflow-y: auto; background: #f8fafc;">
                                                <div v-if="selectedContactNotes.length === 0" class="text-center py-5">
                                                    <vue-feather type="message-square" size="32" class="text-muted mb-2 opacity-50"></vue-feather>
                                                    <p class="text-muted small mb-0">Belum ada catatan interaksi. Hubungi pelanggan via WA lalu catat di sini.</p>
                                                </div>
                                                
                                                <div class="timeline" v-else>
                                                    <div v-for="(note, index) in selectedContactNotes" :key="index" class="mb-4 position-relative ps-4 border-start border-2 border-primary border-opacity-25">
                                                        <div class="position-absolute bg-primary rounded-circle" style="width: 10px; height: 10px; left: -6px; top: 5px;"></div>
                                                        <div class="card border-0 shadow-sm">
                                                            <div class="card-body p-3">
                                                                <div class="d-flex justify-content-between mb-2">
                                                                    <span class="badge bg-light text-dark">{{ note.author || 'Tim Sales' }}</span>
                                                                    <small class="text-muted fs-xs">{{ note.date }}</small>
                                                                </div>
                                                                <p class="mb-0 text-dark small" style="white-space: pre-wrap;">{{ note.note }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="card border-0 shadow-sm rounded-4 mb-3">
                                        <div class="card-body text-center">
                                            <p class="small text-muted mb-2">Hubungi Pelanggan ini via WhatsApp Web Desktop / Aplikasi:</p>
                                            <button @click="openWhatsApp(contactForm.phone)" class="btn btn-success rounded-pill px-4 shadow-sm w-100">
                                                <vue-feather type="message-circle" size="16" class="me-2"></vue-feather> Mulai Chat WA Official
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card border-0 shadow-sm rounded-4">
                                        <div class="card-body">
                                            <h6 class="fw-bold mb-3 text-dark">Tambah Catatan Manual</h6>
                                            <form @submit.prevent="submitNote">
                                                <div class="mb-3">
                                                    <textarea v-model="noteForm.note" class="form-control rounded-4 bg-light border-0 p-3" rows="4" placeholder="Contoh: 'Sudah dihubungi tgl 12, tertarik tapi minta tunggu gajian.'" required></textarea>
                                                </div>
                                                <button type="submit" class="btn btn-primary rounded-pill w-100 shadow-sm" :disabled="noteForm.processing || !noteForm.note">
                                                    <vue-feather type="send" size="14" class="me-2"></vue-feather>
                                                    Simpan Catatan Interaksi
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Import Modal -->
        <div v-if="showImportModal" class="modal fade show d-block" style="background: rgba(0,0,0,0.5)">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="fw-bold">{{ __('Impor Data Pelanggan (Excel)') }}</h5>
                        <button @click="showImportModal = false" class="btn-close shadow-none"></button>
                    </div>
                    <form @submit.prevent="submitImport">
                        <div class="modal-body">
                            <div class="alert alert-info border-0 rounded-4 small mb-4">
                                <div class="d-flex align-items-center mb-2">
                                    <vue-feather type="info" size="14" class="me-2"></vue-feather>
                                    <span class="fw-bold">{{ __('Informasi Format') }}</span>
                                </div>
                                <p class="mb-2">{{ __('Pastikan file Anda memiliki kolom "name" dan "phone". Sistem akan memproses data di latar belakang.') }}</p>
                                <a href="/kontak_new.xlsx" download class="btn btn-sm btn-info text-white rounded-pill px-3 py-1 text-decoration-none">
                                    <vue-feather type="download" size="12" class="me-1"></vue-feather>
                                    {{ __('Download Contoh Format') }}
                                </a>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">{{ __('Pilih File (Excel/CSV)') }}</label>
                                <input type="file" @input="importForm.file = $event.target.files[0]" class="form-control rounded-3" accept=".xlsx,.xls,.csv" required>
                            </div>
                            <div class="mb-0">
                                <label class="form-label small fw-bold">{{ __('Beri Nama Segmen / Kategori Impor') }}</label>
                                <input v-model="importForm.category" type="text" class="form-control rounded-3" placeholder="Contoh: Database_Event_Mei">
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" @click="showImportModal = false" class="btn btn-light rounded-pill px-4">{{ __('Batal') }}</button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4" :disabled="isProcessing">
                                {{ isProcessing ? __('Sedang Mengunggah...') : __('Mulai Impor') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>

<style scoped>
.avatar-sm {
    width: 40px;
    height: 40px;
    font-size: 14px;
}
.cursor-pointer {
    cursor: pointer;
}
.btn-icon {
    width: 32px;
    height: 32px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.fs-xs {
    font-size: 0.75rem;
}
.w-fit-content {
    width: fit-content;
}
.nav-tabs-custom {
    border-bottom: 2px solid #e9ecef;
}
.nav-tabs-custom .nav-link {
    border: none;
    color: #6c757d;
    padding: 0.75rem 1.5rem;
    position: relative;
    background: transparent;
}
.nav-tabs-custom .nav-link:hover {
    color: #0d6efd;
}
.nav-tabs-custom .nav-link.active {
    color: #0d6efd;
    background: transparent;
}
.nav-tabs-custom .nav-link.active::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0;
    right: 0;
    height: 2px;
    background-color: #0d6efd;
}
.btn-soft-warning {
    background-color: rgba(255, 193, 7, 0.15);
    color: #ffc107;
}
.btn-soft-warning:hover {
    background-color: #ffc107;
    color: #fff;
}
.btn-soft-danger {
    background-color: rgba(220, 53, 69, 0.15);
    color: #dc3545;
}
.btn-soft-danger:hover {
    background-color: #dc3545;
    color: #fff;
}
.input-group-merge .form-control:focus {
    box-shadow: none;
}
.btn-primary:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    filter: blur(0.5px);
}
</style>
