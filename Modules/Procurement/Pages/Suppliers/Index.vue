<script>
import { Head, Link } from '@inertiajs/vue3';
import * as bootstrap from 'bootstrap';

export default {
    components: { Head, Link },
    props: {
        suppliers: Array,
        provinces: {
            type: Array,
            default: () => []
        }
    },
    data() {
        return {
            activeTab: 'info',
            editMode: false,
            editId: null,
            form: this.emptyForm(),
            // Local deep-cloned copy of suppliers to prevent extension interference
            localSuppliers: JSON.parse(JSON.stringify(this.suppliers || [])),
            // Search and filtering states
            search: '',
            filterType: '',
            filterStatus: '',
            availableCategories: ['Bahan Baku','Spare Parts','Elektronik','Kemasan','Alat Kantor','Makanan & Minuman','Tekstil','Kimia','Logistik','Lainnya'],
            newCategory: '',
            // Delete Modal states
            deleteModalOpen: false,
            supplierToDelete: null,
            deletePassword: '',
            processing: false
        };
    },
    mounted() {
        // Force reset filters after Chrome autocomplete fires (it triggers on first interaction)
        // This ensures autocomplete doesn't change filter values
        this.$nextTick(() => {
            this.search = '';
            this.filterType = '';
            this.filterStatus = '';
        });
        // Double-ensure after a delay (Chrome autocomplete can be delayed)
        setTimeout(() => {
            this.search = '';
            this.filterType = '';
            this.filterStatus = '';
        }, 500);
    },
    watch: {
        suppliers: {
            deep: true,
            handler(newVal) {
                if (newVal) {
                    this.localSuppliers = JSON.parse(JSON.stringify(newVal));
                }
            }
        }
    },
    computed: {
        availableCities() {
            if (!this.form.province || !this.provinces) return [];
            const province = this.provinces.find(p => p.name === this.form.province);
            return province && province.kabupatens ? province.kabupatens : [];
        },
        filteredSuppliers() {
            if (!this.localSuppliers || this.localSuppliers.length === 0) return [];
            return this.localSuppliers.filter(supplier => {
                const matchesSearch = !this.search || 
                    (supplier.name && supplier.name.toLowerCase().includes(this.search.toLowerCase())) ||
                    (supplier.email && supplier.email.toLowerCase().includes(this.search.toLowerCase())) ||
                    (supplier.city && supplier.city.toLowerCase().includes(this.search.toLowerCase())) ||
                    (supplier.contact_person && supplier.contact_person.toLowerCase().includes(this.search.toLowerCase()));

                const matchesType = !this.filterType || supplier.supplier_type === this.filterType;
                
                let matchesStatus = true;
                if (this.filterStatus !== '') {
                    const statusBool = this.filterStatus === 'active';
                    matchesStatus = supplier.status === statusBool || supplier.status == (statusBool ? 1 : 0);
                }

                return matchesSearch && matchesType && matchesStatus;
            });
        },
        totalSuppliersCount() {
            return this.localSuppliers ? this.localSuppliers.length : 0;
        },
        activeSuppliersCount() {
            return this.localSuppliers ? this.localSuppliers.filter(s => s.status == 1 || s.status === true).length : 0;
        },
        avgRating() {
            if (!this.localSuppliers || this.localSuppliers.length === 0) return 0;
            const rated = this.localSuppliers.filter(s => s.rating > 0);
            if (rated.length === 0) return 0;
            const sum = rated.reduce((acc, s) => acc + s.rating, 0);
            return (sum / rated.length).toFixed(1);
        },
        uniqueCategoriesCount() {
            if (!this.localSuppliers) return 0;
            const cats = new Set();
            this.localSuppliers.forEach(s => {
                let list = s.product_categories;
                if (typeof list === 'string') {
                    try {
                        list = JSON.parse(list);
                    } catch(e) {}
                }
                if (Array.isArray(list)) {
                    list.forEach(c => cats.add(c));
                }
            });
            return cats.size;
        }
    },
    methods: {
        emptyForm() {
            return {
                name: '', contact_person: '', contact_position: '',
                email: '', phone: '', phone_secondary: '', whatsapp: '', website: '',
                supplier_type: '', npwp: '', nib_siup: '',
                address: '', city: '', province: '', postal_code: '', country: 'Indonesia',
                bank_name: '', bank_account_number: '', bank_account_name: '',
                payment_terms: 'net_30', credit_limit: '',
                rating: 0, product_categories: [],
                partnership_day: '', partnership_month: '', partnership_year: '',
                partnership_since: '',
                internal_notes: '',
                status: true,
                npwp_file: null,
                siup_file: null,
                existing_npwp_file: null,
                existing_siup_file: null,
                npwp_preview: null,
                siup_preview: null
            };
        },
        formatNPWP() {
            let val = this.form.npwp ? this.form.npwp.toString().replace(/[^0-9]/g, '') : '';
            val = val.substring(0, 16);
            let formatted = '';
            for (let i = 0; i < val.length; i++) {
                if (i === 2) formatted += '.';
                if (i === 5) formatted += '.';
                if (i === 8) formatted += '.';
                if (i === 9) formatted += '-';
                if (i === 12) formatted += '.';
                formatted += val[i];
            }
            this.form.npwp = formatted;
        },
        buildPartnershipDate() {
            if (this.form.partnership_year && this.form.partnership_month && this.form.partnership_day) {
                this.form.partnership_since = `${this.form.partnership_year}-${String(this.form.partnership_month).padStart(2,'0')}-${String(this.form.partnership_day).padStart(2,'0')}`;
            } else {
                this.form.partnership_since = '';
            }
        },
        async compressImage(file, maxSizeKB = 5120) {
            if (file.type === 'application/pdf') return file;
            if (file.size <= maxSizeKB * 1024) return file;
            return new Promise((resolve) => {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const img = new Image();
                    img.onload = () => {
                        const canvas = document.createElement('canvas');
                        let { width, height } = img;
                        const maxDim = 1920;
                        if (width > maxDim || height > maxDim) {
                            const ratio = Math.min(maxDim / width, maxDim / height);
                            width = Math.round(width * ratio);
                            height = Math.round(height * ratio);
                        }
                        canvas.width = width;
                        canvas.height = height;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, width, height);
                        let quality = 0.8;
                        const tryCompress = () => {
                            canvas.toBlob((blob) => {
                                if (blob.size > maxSizeKB * 1024 && quality > 0.1) {
                                    quality -= 0.1;
                                    tryCompress();
                                } else {
                                    const compressed = new File([blob], file.name, { type: 'image/jpeg' });
                                    resolve(compressed);
                                }
                            }, 'image/jpeg', quality);
                        };
                        tryCompress();
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            });
        },
        async handleFileUpload(event, field) {
            const file = event.target.files[0];
            if (!file) return;
            const compressed = await this.compressImage(file);
            this.form[field] = compressed;
            // Generate preview
            const previewField = field === 'npwp_file' ? 'npwp_preview' : 'siup_preview';
            if (compressed.type === 'application/pdf') {
                this.form[previewField] = { type: 'pdf', name: compressed.name, size: (compressed.size / 1024).toFixed(1) };
            } else {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.form[previewField] = { type: 'image', url: e.target.result, name: compressed.name, size: (compressed.size / 1024).toFixed(1) };
                };
                reader.readAsDataURL(compressed);
            }
        },
        saveSupplier() {
            this.buildPartnershipDate();
            this.processing = true;
            const skipKeys = ['partnership_day','partnership_month','partnership_year','npwp_preview','siup_preview','existing_npwp_file','existing_siup_file'];
            const options = { 
                onSuccess: () => {
                    const closeBtn = document.getElementById('closeSupplierModalBtn');
                    if (closeBtn) closeBtn.click();
                    else this.closeModal();
                    
                    if (this.$swal) {
                        this.$swal.fire(this.__('Berhasil'), this.__('Data supplier berhasil disimpan!'), 'success');
                    } else if (window.Swal) {
                        window.Swal.fire(this.__('Berhasil'), this.__('Data supplier berhasil disimpan!'), 'success');
                    } else {
                        alert(this.__('Data supplier berhasil disimpan!'));
                    }
                },
                onError: (errors) => {
                    let errorMsg = Object.values(errors).join('<br>');
                    if (window.Swal) window.Swal.fire(this.__('Gagal Menyimpan'), errorMsg, 'error');
                    else alert(this.__('Gagal menyimpan data. Silakan periksa isian Anda:\\n') + Object.values(errors).join('\\n'));
                },
                onFinish: () => {
                    this.processing = false;
                }
            };
            if (this.editMode) {
                const formData = new FormData();
                for (const key in this.form) {
                    if (skipKeys.includes(key)) continue;
                    if (this.form[key] === null || this.form[key] === undefined) {
                        continue;
                    }
                    if (key === 'product_categories') {
                        this.form[key].forEach(cat => formData.append('product_categories[]', cat));
                    } else if (key === 'npwp_file' || key === 'siup_file') {
                        if (this.form[key] instanceof File) {
                            formData.append(key, this.form[key]);
                        }
                    } else if (typeof this.form[key] === 'boolean') {
                        formData.append(key, this.form[key] ? 1 : 0);
                    } else {
                        formData.append(key, this.form[key]);
                    }
                }
                formData.append('_method', 'PUT');
                this.$inertia.post(`/suppliers/${this.editId}`, formData, options);
            } else {
                const formData = new FormData();
                for (const key in this.form) {
                    if (skipKeys.includes(key)) continue;
                    if (this.form[key] === null || this.form[key] === undefined) {
                        continue;
                    }
                    if (key === 'product_categories') {
                        this.form[key].forEach(cat => formData.append('product_categories[]', cat));
                    } else if (key === 'npwp_file' || key === 'siup_file') {
                        if (this.form[key] instanceof File) {
                            formData.append(key, this.form[key]);
                        }
                    } else if (typeof this.form[key] === 'boolean') {
                        formData.append(key, this.form[key] ? 1 : 0);
                    } else {
                        formData.append(key, this.form[key]);
                    }
                }
                this.$inertia.post('/suppliers', formData, options);
            }
        },

        editSupplier(supplier) {
            this.editMode = true;
            this.editId = supplier.id;
            
            let categories = supplier.product_categories;
            if (typeof categories === 'string') {
                try {
                    categories = JSON.parse(categories);
                } catch(e) {
                    categories = [];
                }
            }
            if (!Array.isArray(categories)) {
                categories = [];
            }

            let p_day = '', p_month = '', p_year = '';
            if (supplier.partnership_since) {
                const parts = supplier.partnership_since.slice(0, 10).split('-');
                if (parts.length === 3) {
                    p_year = parts[0];
                    p_month = parseInt(parts[1], 10);
                    p_day = parseInt(parts[2], 10);
                }
            }

            this.form = {
                name: supplier.name || '',
                contact_person: supplier.contact_person || '',
                contact_position: supplier.contact_position || '',
                email: supplier.email || '',
                phone: supplier.phone || '',
                phone_secondary: supplier.phone_secondary || '',
                whatsapp: supplier.whatsapp || '',
                website: supplier.website || '',
                supplier_type: supplier.supplier_type || '',
                npwp: supplier.npwp || '',
                nib_siup: supplier.nib_siup || '',
                address: supplier.address || '',
                city: supplier.city || '',
                province: supplier.province || '',
                postal_code: supplier.postal_code || '',
                country: supplier.country || 'Indonesia',
                bank_name: supplier.bank_name || '',
                bank_account_number: supplier.bank_account_number || '',
                bank_account_name: supplier.bank_account_name || '',
                payment_terms: supplier.payment_terms || 'net_30',
                credit_limit: supplier.credit_limit || '',
                rating: supplier.rating || 0,
                product_categories: categories,
                partnership_since: supplier.partnership_since ? supplier.partnership_since.slice(0, 10) : '',
                partnership_day: p_day,
                partnership_month: p_month,
                partnership_year: p_year,
                internal_notes: supplier.internal_notes || '',
                status: supplier.status == 1 || supplier.status === true,
                npwp_file: null,
                siup_file: null,
                existing_npwp_file: supplier.npwp_file || null,
                existing_siup_file: supplier.siup_file || null,
                npwp_preview: null,
                siup_preview: null
            };
            this.activeTab = 'info';
        },
        openAddModal() {
            this.editMode = false;
            this.editId = null;
            this.form = this.emptyForm();
            this.activeTab = 'info';
        },
        deleteSupplier(id) {
            this.supplierToDelete = id;
            this.deletePassword = '';
            this.deleteModalOpen = true;
        },
        closeDeleteModal() {
            this.deleteModalOpen = false;
            this.supplierToDelete = null;
            this.deletePassword = '';
            const el = document.getElementById('deleteSupplierModal');
            if (el) {
                const instance = bootstrap.Modal.getInstance(el);
                if (instance) instance.hide();
            }
        },
        confirmDelete() {
            if (!this.deletePassword) {
                if (window.Swal) window.Swal.fire(this.__('Peringatan'), this.__('Masukkan password untuk melanjutkan penghapusan.'), 'warning');
                else alert(this.__('Masukkan password untuk melanjutkan penghapusan.'));
                return;
            }
            if (this.supplierToDelete) {
                this.$inertia.delete(`/suppliers/${this.supplierToDelete}`, {
                    data: { password: this.deletePassword },
                    onSuccess: () => {
                        this.closeDeleteModal();
                        if (window.Swal) window.Swal.fire(this.__('Terhapus!'), this.__('Supplier berhasil dihapus.'), 'success');
                    },
                    onError: (errors) => {
                        if (errors.password) {
                            if (window.Swal) window.Swal.fire(this.__('Gagal'), errors.password, 'error');
                            else alert(errors.password);
                        }
                    }
                });
            }
        },
        closeModal() {
            this.editMode = false;
            this.editId = null;
            this.form = this.emptyForm();
            const el = document.getElementById('supplierModal');
            if (el) {
                const instance = bootstrap.Modal.getInstance(el);
                if (instance) instance.hide();
            }
        },
        setRating(val) {
            this.form.rating = val;
        },
        toggleCategory(cat) {
            if (!this.form.product_categories) this.form.product_categories = [];
            const idx = this.form.product_categories.indexOf(cat);
            if (idx >= 0) {
                this.form.product_categories.splice(idx, 1);
            } else {
                this.form.product_categories.push(cat);
            }
        },
        addCustomCategory() {
            const cat = this.newCategory.trim();
            if (cat && !this.availableCategories.includes(cat)) {
                this.availableCategories.push(cat);
            }
            if (cat && !this.hasCategory(cat)) {
                this.toggleCategory(cat);
            }
            this.newCategory = '';
        },
        hasCategory(cat) {
            return this.form.product_categories && this.form.product_categories.includes(cat);
        },
        formatCurrency(val) {
            if (!val) return '-';
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val);
        },
        supplierTypeBadge(type) {
            const map = {
                manufacturer: 'badge-manufacturer',
                distributor: 'badge-distributor',
                agent: 'badge-agent',
                importer: 'badge-importer',
                retailer: 'badge-retailer'
            };
            return map[type] || 'badge-secondary';
        },
        supplierTypeLabel(type) {
            const map = {
                manufacturer: this.__('Manufaktur'),
                distributor: this.__('Distributor'),
                agent: this.__('Agen'),
                importer: this.__('Importir'),
                retailer: this.__('Retailer')
            };
            return map[type] || type;
        },
        paymentTermLabel(term) {
            const map = {
                cod: 'COD',
                net_7: 'Net 7',
                net_14: 'Net 14',
                net_30: 'Net 30',
                net_60: 'Net 60'
            };
            return map[term] || term;
        },
        getRatingLabel(rating) {
            const labels = [
                this.__('Belum dinilai'),
                this.__('Sangat Buruk'),
                this.__('Buruk'),
                this.__('Cukup'),
                this.__('Baik'),
                this.__('Sangat Baik')
            ];
            return labels[rating] || '';
        }
    }
};
</script>

<template>
    <Head :title="__('Kelola Supplier')" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header -->
            <div class="page-header mb-3">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-2">
                    <div>
                        <h3 class="page-title text-gradient-indigo fw-bolder mb-0">{{ __('Data Supplier') }}</h3>
                        <ul class="breadcrumb mb-0 mt-1">
                            <li class="breadcrumb-item"><Link href="/dashboard">{{ __('Dashboard') }}</Link></li>
                            <li class="breadcrumb-item"><Link href="/procurement">{{ __('Pengadaan') }}</Link></li>
                            <li class="breadcrumb-item active">{{ __('Supplier') }}</li>
                        </ul>
                    </div>
                    <div class="d-flex gap-2 flex-shrink-0">
                        <button type="button"
                                class="btn btn-gradient-primary rounded-pill shadow-glow px-4 py-2"
                                data-bs-toggle="modal"
                                data-bs-target="#supplierModal"
                                @click="openAddModal">
                            <i class="feather feather-plus-circle me-2"></i>{{ __('Tambah Supplier') }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stats Metrics -->
            <div class="row g-2 g-md-4 mb-4">
                <!-- Total Suppliers -->
                <div class="col-6 col-xl-3">
                    <div class="card border-0 card-metric-violet rounded-4 overflow-hidden position-relative shadow-sm">
                        <div class="card-body p-2 p-lg-4 position-relative z-index-2">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-metric-label mb-0" style="font-size: 0.6rem; letter-spacing: 0.05em;">{{ __('Supplier Baru') }}</p>
                                    <h4 class="fw-bolder text-dark mb-0 mt-1" style="font-size: 1.3rem;">{{ totalSuppliersCount }}</h4>
                                </div>
                                <div class="metric-icon-box bg-white rounded-circle shadow-sm flex-shrink-0">
                                    <i class="feather feather-truck text-violet"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Suppliers -->
                <div class="col-6 col-xl-3">
                    <div class="card border-0 card-metric-emerald rounded-4 overflow-hidden position-relative shadow-sm">
                        <div class="card-body p-2 p-lg-4 position-relative z-index-2">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-metric-label mb-0" style="font-size: 0.6rem; letter-spacing: 0.05em;">{{ __('Aktif') }}</p>
                                    <h4 class="fw-bolder text-dark mb-0 mt-1" style="font-size: 1.3rem;">{{ activeSuppliersCount }}</h4>
                                </div>
                                <div class="metric-icon-box bg-white rounded-circle shadow-sm flex-shrink-0">
                                    <i class="feather feather-check-circle text-emerald"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Average Rating -->
                <div class="col-6 col-xl-3">
                    <div class="card border-0 card-metric-amber rounded-4 overflow-hidden position-relative shadow-sm">
                        <div class="card-body p-2 p-lg-4 position-relative z-index-2">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-metric-label mb-0" style="font-size: 0.6rem; letter-spacing: 0.05em;">{{ __('Performa Rating') }}</p>
                                    <h4 class="fw-bolder text-dark mb-0 mt-1" style="font-size: 1.3rem;">{{ avgRating }} / 5.0</h4>
                                </div>
                                <div class="metric-icon-box bg-white rounded-circle shadow-sm flex-shrink-0">
                                    <i class="feather feather-star text-amber"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Unique Categories -->
                <div class="col-6 col-xl-3">
                    <div class="card border-0 card-metric-pink rounded-4 overflow-hidden position-relative shadow-sm">
                        <div class="card-body p-2 p-lg-4 position-relative z-index-2">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="text-metric-label mb-0" style="font-size: 0.6rem; letter-spacing: 0.05em;">{{ __('Kategori Unik') }}</p>
                                    <h4 class="fw-bolder text-dark mb-0 mt-1" style="font-size: 1.3rem;">{{ uniqueCategoriesCount }}</h4>
                                </div>
                                <div class="metric-icon-box bg-white rounded-circle shadow-sm flex-shrink-0">
                                    <i class="feather feather-tag text-pink"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters & Search -->
            <div class="card border-0 filter-card shadow-sm mb-4 rounded-4">
                <div class="card-body p-3">
                    <form autocomplete="off" @submit.prevent>
                    <div class="row g-3 align-items-center">
                        <div class="col-lg-5 col-md-6">
                            <div class="input-group search-input-group rounded-pill overflow-hidden border">
                                <span class="input-group-text bg-transparent border-0 text-muted"><i class="feather feather-search"></i></span>
                                <input type="text" class="form-control border-0 ps-0 shadow-none"
                                       v-model="search" :placeholder="__('Cari nama, email, kota...')" autocomplete="off" name="supplier_search_nofill">
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3">
                            <select class="form-select rounded-pill border shadow-none" v-model="filterType" autocomplete="off" name="supplier_type_nofill">
                                <option value="">{{ __('Semua Jenis') }}</option>
                                <option value="manufacturer">{{ __('Manufaktur') }}</option>
                                <option value="distributor">{{ __('Distributor') }}</option>
                                <option value="agent">{{ __('Agen') }}</option>
                                <option value="importer">{{ __('Importir') }}</option>
                                <option value="retailer">{{ __('Retailer') }}</option>
                            </select>
                        </div>
                        <div class="col-lg-3 col-md-3">
                            <select class="form-select rounded-pill border shadow-none" v-model="filterStatus" autocomplete="off" name="supplier_status_nofill">
                                <option value="">{{ __('Semua Status') }}</option>
                                <option value="active">{{ __('Aktif') }}</option>
                                <option value="inactive">{{ __('Nonaktif') }}</option>
                            </select>
                        </div>
                        <div class="col-lg-1 col-md-12 text-center text-lg-end">
                            <button class="btn btn-light rounded-pill px-3 py-2 border shadow-none" @click="search=''; filterType=''; filterStatus='';" :title="__('Reset Filter')">
                                <i class="feather feather-refresh-cw"></i>
                            </button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>

            <!-- Table Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 main-table-card shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-0">
                            <div v-show="filteredSuppliers && filteredSuppliers.length > 0" class="table-responsive" translate="no">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr class="table-gradient-header">
                                            <th class="ps-4">{{ __('Supplier') }}</th>
                                            <th>{{ __('Kontak') }}</th>
                                            <th>{{ __('Jenis') }}</th>
                                            <th>{{ __('Termin') }}</th>
                                            <th>{{ __('Rating') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th class="text-center pe-4">{{ __('Aksi') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="supplier in filteredSuppliers" :key="supplier.id" class="table-custom-row">
                                            <td class="ps-4 py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="supplier-avatar rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                         :style="`background: linear-gradient(135deg, rgba(99, 102, 241, 0.15), rgba(217, 70, 239, 0.15));` + `border: 1px solid rgba(99, 102, 241, 0.3);` ">
                                                        <span class="fw-bold text-violet">{{ supplier.name.charAt(0).toUpperCase() }}</span>
                                                    </div>
                                                    <div>
                                                        <p class="fw-bold text-dark mb-0">{{ supplier.name }}</p>
                                                        <small class="text-muted d-block"><i class="feather feather-mail me-1 small"></i>{{ supplier.email || '-' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <p class="mb-0 text-dark font-semibold">{{ supplier.contact_person || '-' }}</p>
                                                <small class="text-muted"><i class="feather feather-phone me-1 small"></i>{{ supplier.phone || '-' }}</small>
                                            </td>
                                            <td>
                                                <span v-if="supplier.supplier_type" class="badge" :class="supplierTypeBadge(supplier.supplier_type)">
                                                    {{ supplierTypeLabel(supplier.supplier_type) }}
                                                </span>
                                                <span v-else class="text-muted small">-</span>
                                            </td>
                                            <td>
                                                <span class="badge badge-payment-term border">{{ paymentTermLabel(supplier.payment_terms) }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-1">
                                                    <span v-for="n in 5" :key="n">
                                                        <i class="feather feather-star" 
                                                           :style="n <= supplier.rating ? 'color: #f59e0b; fill: #f59e0b;' : 'color: #d1d5db;'"
                                                           style="font-size: 0.95rem;"></i>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span :class="supplier.status ? 'pulse-dot-active' : 'pulse-dot-inactive'" class="me-2"></span>
                                                    <span class="small font-semibold" :class="supplier.status ? 'text-emerald' : 'text-secondary'">
                                                        {{ supplier.status ? __('Aktif') : __('Nonaktif') }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="text-center pe-4">
                                                <Link :href="`/suppliers/${supplier.id}`" class="btn btn-action btn-action-show rounded-circle me-2" :title="__('Lihat Detail')">
                                                    <i class="feather feather-eye"></i>
                                                </Link>
                                                <button @click="editSupplier(supplier)" data-bs-toggle="modal" data-bs-target="#supplierModal" class="btn btn-action btn-action-edit rounded-circle me-2" :title="__('Edit')">
                                                    <i class="feather feather-edit-2"></i>
                                                </button>
                                                <button @click="deleteSupplier(supplier.id)" data-bs-toggle="modal" data-bs-target="#deleteSupplierModal" class="btn btn-action btn-action-delete rounded-circle" :title="__('Hapus')">
                                                    <i class="feather feather-trash-2"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div v-show="!filteredSuppliers || filteredSuppliers.length === 0" class="text-center py-5 text-muted">
                                <div class="empty-state-icon bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                                    <i class="feather feather-users text-violet fs-1"></i>
                                </div>
                                <h5 class="mt-3 text-dark fw-bold">{{ __('Belum ada data supplier') }}</h5>
                                <p class="text-muted">{{ __('Silakan klik tombol Tambah Supplier untuk mendaftarkan supplier baru.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============= MODAL ============= -->
    <div class="modal fade" id="supplierModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">

                <!-- Modal Header -->
                <div class="modal-header border-0 px-4 pt-4 pb-0 d-flex flex-column align-items-stretch" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.08), rgba(217, 70, 239, 0.08));">
                    <div class="d-flex align-items-center w-100 pb-3 border-bottom">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                             style="width:52px;height:52px;background:linear-gradient(135deg, #6366f1, #d946ef); box-shadow: 0 4px 14px rgba(99, 102, 241, 0.4);">
                            <i class="feather feather-briefcase text-white" style="font-size: 1.6rem; display: flex; align-items: center; justify-content: center;"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="modal-title fw-bold text-dark mb-0">
                                {{ editMode ? __('Edit Data Supplier') : __('Tambah Supplier Baru') }}
                            </h5>
                            <p class="text-muted small mb-0">
                                {{ editMode ? __('Perbarui informasi lengkap supplier') : __('Isi data lengkap untuk mendaftarkan supplier baru ke sistem SRM') }}
                            </p>
                        </div>
                        <button type="button" id="closeSupplierModalBtn" class="btn btn-light rounded-circle d-flex align-items-center justify-content-center shadow-sm ms-3 flex-shrink-0" style="width: 36px; height: 36px;" data-bs-dismiss="modal" @click="closeModal">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-secondary"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                        </button>
                    </div>

                    <!-- Tabs Navigation -->
                    <ul class="nav nav-pills nav-fill gap-2 w-100 mt-3 mb-0 px-1 pb-3">
                        <li class="nav-item">
                            <button class="nav-link py-2 rounded-pill d-flex align-items-center justify-content-center gap-2"
                                    :class="activeTab === 'info' ? 'active' : 'text-muted bg-light border-0'"
                                    @click="activeTab='info'" type="button">
                                <i class="feather feather-info"></i>
                                <span class="small fw-semibold">{{ __('Informasi') }}</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link py-2 rounded-pill d-flex align-items-center justify-content-center gap-2"
                                    :class="activeTab === 'legal' ? 'active' : 'text-muted bg-light border-0'"
                                    @click="activeTab='legal'" type="button">
                                <i class="feather feather-shield"></i>
                                <span class="small fw-semibold">{{ __('Legalitas') }}</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link py-2 rounded-pill d-flex align-items-center justify-content-center gap-2"
                                    :class="activeTab === 'payment' ? 'active' : 'text-muted bg-light border-0'"
                                    @click="activeTab='payment'" type="button">
                                <i class="feather feather-credit-card"></i>
                                <span class="small fw-semibold">{{ __('Pembayaran') }}</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link py-2 rounded-pill d-flex align-items-center justify-content-center gap-2"
                                    :class="activeTab === 'crm' ? 'active' : 'text-muted bg-light border-0'"
                                    @click="activeTab='crm'" type="button">
                                <i class="feather feather-star"></i>
                                <span class="small fw-semibold">{{ __('SRM') }}</span>
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Modal Body -->
                <div class="modal-body p-4 bg-light-soft">
                    <form @submit.prevent="saveSupplier" id="supplierForm" novalidate>

                        <!-- ===== TAB 1: INFORMASI UMUM ===== -->
                        <div v-show="activeTab === 'info'" class="tab-panel-fade animate-fade-in">
                            <div class="form-section-card bg-white rounded-4 p-4 border mb-4">
                                <h6 class="fw-bold text-uppercase text-gradient-indigo small mb-3">
                                    <i class="feather feather-building me-2"></i>{{ __('Data Perusahaan') }}
                                </h6>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('Nama Perusahaan / Supplier') }} <span class="text-danger">*</span></label>
                                        <div class="input-group input-group-lg border rounded-3 overflow-hidden custom-input-group">
                                            <span class="input-group-text bg-transparent border-0 text-muted"><i class="feather feather-briefcase"></i></span>
                                            <input type="text" class="form-control border-0 ps-0 shadow-none font-semibold text-dark fs-6"
                                                   v-model="form.name" :placeholder="__('Contoh: PT. Sumber Makmur')" required>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('Nama Kontak Person (PIC)') }}</label>
                                        <div class="input-group border rounded-3 overflow-hidden custom-input-group">
                                            <span class="input-group-text bg-transparent border-0 text-muted"><i class="feather feather-user"></i></span>
                                            <input type="text" class="form-control border-0 ps-0 shadow-none text-dark"
                                                   v-model="form.contact_person" :placeholder="__('Contoh: Budi Santoso')" @input="form.contact_person = form.contact_person.replace(/[0-9]/g, '')">
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('Jabatan') }}</label>
                                        <div class="input-group border rounded-3 overflow-hidden custom-input-group">
                                            <span class="input-group-text bg-transparent border-0 text-muted"><i class="feather feather-award"></i></span>
                                            <input type="text" class="form-control border-0 ps-0 shadow-none text-dark"
                                                   v-model="form.contact_position" :placeholder="__('Manajer Penjualan')">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('Email') }}</label>
                                        <div class="input-group border rounded-3 overflow-hidden custom-input-group">
                                            <span class="input-group-text bg-transparent border-0 text-muted"><i class="feather feather-mail"></i></span>
                                            <input type="email" class="form-control border-0 ps-0 shadow-none text-dark"
                                                   v-model="form.email" :placeholder="__('email@perusahaan.com')">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('Website') }}</label>
                                        <div class="input-group border rounded-3 overflow-hidden custom-input-group">
                                            <span class="input-group-text bg-transparent border-0 text-muted"><i class="feather feather-globe"></i></span>
                                            <input type="text" class="form-control border-0 ps-0 shadow-none text-dark"
                                                   v-model="form.website" placeholder="https://www.perusahaan.com">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section-card bg-white rounded-4 p-4 border mb-4">
                                <h6 class="fw-bold text-uppercase text-gradient-indigo small mb-3">
                                    <i class="feather feather-phone me-2"></i>{{ __('Kontak & Komunikasi') }}
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('No. Telepon Utama') }}</label>
                                        <div class="input-group border rounded-3 overflow-hidden custom-input-group">
                                            <span class="input-group-text bg-transparent border-0 text-muted"><i class="feather feather-phone"></i></span>
                                            <input type="text" class="form-control border-0 ps-0 shadow-none text-dark"
                                                   v-model="form.phone" placeholder="021xxxxxxx" @input="form.phone = form.phone.replace(/[^0-9]/g, '')">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('No. HP / Alternatif') }}</label>
                                        <div class="input-group border rounded-3 overflow-hidden custom-input-group">
                                            <span class="input-group-text bg-transparent border-0 text-muted"><i class="feather feather-smartphone"></i></span>
                                            <input type="text" class="form-control border-0 ps-0 shadow-none text-dark"
                                                   v-model="form.phone_secondary" placeholder="08xxxxxxxxxx" @input="form.phone_secondary = form.phone_secondary.replace(/[^0-9]/g, '')">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('No. WhatsApp') }}</label>
                                        <div class="input-group border rounded-3 overflow-hidden custom-input-group">
                                            <span class="input-group-text bg-transparent border-0 text-success"><i class="feather feather-message-circle"></i></span>
                                            <input type="text" class="form-control border-0 ps-0 shadow-none text-dark"
                                                   v-model="form.whatsapp" placeholder="08xxxxxxxxxx" @input="form.whatsapp = form.whatsapp.replace(/[^0-9]/g, '')">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section-card bg-white rounded-4 p-4 border mb-4">
                                <h6 class="fw-bold text-uppercase text-gradient-indigo small mb-3">
                                    <i class="feather feather-map-pin me-2"></i>{{ __('Alamat Lengkap') }}
                                </h6>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <div class="input-group border rounded-3 overflow-hidden custom-input-group">
                                            <span class="input-group-text bg-transparent border-0 text-muted align-items-start pt-3"><i class="feather feather-map-pin"></i></span>
                                            <textarea class="form-control border-0 ps-0 shadow-none py-2 text-dark"
                                                      rows="2" v-model="form.address" :placeholder="__('Jl. Nama Jalan No. XX, Kelurahan, Kecamatan')"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('Provinsi') }}</label>
                                        <select class="form-select rounded-3 text-dark border custom-input" v-model="form.province" @change="form.city = ''">
                                            <option value="">{{ __('Pilih Provinsi') }}</option>
                                            <option v-for="prov in provinces" :key="prov.id" :value="prov.name">{{ prov.name }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('Kota / Kabupaten') }}</label>
                                        <select class="form-select rounded-3 text-dark border custom-input" v-model="form.city" :disabled="!form.province">
                                            <option value="">{{ __('Pilih Kota/Kabupaten') }}</option>
                                            <option v-for="city in availableCities" :key="city.id" :value="city.name">{{ city.full_name || city.name }}</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('Kode Pos') }}</label>
                                        <input type="text" class="form-control rounded-3 text-dark border custom-input" v-model="form.postal_code" placeholder="10xxx" maxlength="5" @input="form.postal_code = form.postal_code.replace(/[^0-9]/g, '')">
                                    </div>
                                </div>
                            </div>

                            <!-- Status Switch -->
                            <div class="mt-4 p-3 border rounded-4 d-flex align-items-center justify-content-between position-relative overflow-hidden"
                                 style="background: #fafafa; border: 1px solid #e0e0e0 !important;">
                                <div class="position-relative z-index-2">
                                    <h6 class="fw-bold text-dark mb-1">{{ __('Status Supplier') }}</h6>
                                    <p class="text-muted small mb-0">{{ form.status ? __('Supplier ini aktif dan dapat digunakan dalam PO.') : __('Supplier ini nonaktif dan tidak muncul di pilihan PO.') }}</p>
                                </div>
                                <div class="form-check form-switch mb-0 position-relative z-index-2">
                                    <input class="form-check-input shadow-none custom-switch" type="checkbox" id="statusSwitch" v-model="form.status" style="width:3rem;height:1.5rem;cursor:pointer;">
                                </div>
                            </div>
                        </div>

                        <!-- ===== TAB 2: LEGALITAS ===== -->
                        <div v-show="activeTab === 'legal'" class="tab-panel-fade animate-fade-in">
                            <div class="form-section-card bg-white rounded-4 p-4 border mb-4">
                                <h6 class="fw-bold text-uppercase text-gradient-amber small mb-3">
                                    <i class="feather feather-shield me-2"></i>{{ __('Identitas & Legalitas Usaha') }}
                                </h6>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label fw-semibold small text-secondary d-block mb-2">{{ __('Jenis Supplier') }}</label>
                                        <div class="d-flex flex-wrap gap-2">
                                            <button v-for="type in ['manufacturer','distributor','agent','importer','retailer']" :key="type"
                                                    type="button"
                                                    class="btn btn-pill-type py-2 px-3 fw-semibold transition-all"
                                                    :class="form.supplier_type === type ? 'active active-' + type : 'btn-outline-secondary'"
                                                    @click="form.supplier_type = type">
                                                {{ supplierTypeLabel(type) }}
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('No. NPWP') }}</label>
                                        <div class="input-group border rounded-3 overflow-hidden custom-input-group">
                                            <span class="input-group-text bg-transparent border-0 text-muted"><i class="feather feather-hash"></i></span>
                                            <input type="text" class="form-control border-0 ps-0 shadow-none text-dark"
                                                   v-model="form.npwp" placeholder="00.000.000.0-000.000" @input="formatNPWP">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('No. SIUP / NIB') }}</label>
                                        <div class="input-group border rounded-3 overflow-hidden custom-input-group">
                                            <span class="input-group-text bg-transparent border-0 text-muted"><i class="feather feather-shield"></i></span>
                                            <input type="text" class="form-control border-0 ps-0 shadow-none text-dark"
                                                   v-model="form.nib_siup" :placeholder="__('Nomor izin usaha')">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('Tanggal Mulai Kerjasama') }}</label>
                                        <div class="row g-2 mb-3">
                                            <div class="col-4">
                                                <select class="form-select rounded-3 text-dark border custom-input" v-model="form.partnership_day">
                                                    <option value="">Hari</option>
                                                    <option v-for="d in 31" :key="d" :value="d">{{ d }}</option>
                                                </select>
                                            </div>
                                            <div class="col-4">
                                                <select class="form-select rounded-3 text-dark border custom-input" v-model="form.partnership_month">
                                                    <option value="">Bulan</option>
                                                    <option v-for="m in 12" :key="m" :value="m">{{ m }}</option>
                                                </select>
                                            </div>
                                            <div class="col-4">
                                                <select class="form-select rounded-3 text-dark border custom-input" v-model="form.partnership_year">
                                                    <option value="">Tahun</option>
                                                    <option v-for="y in 50" :key="y" :value="new Date().getFullYear() - y + 10">{{ new Date().getFullYear() - y + 10 }}</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('Dokumen NPWP (PDF / Gambar) - Maks. 5MB') }}</label>
                                        <input type="file" class="form-control custom-input rounded-3 mb-2" accept=".pdf,.jpg,.jpeg,.png" @change="e => handleFileUpload(e, 'npwp_file')">
                                        <div v-if="form.npwp_preview" class="mt-2 text-center bg-light rounded p-2 border">
                                            <img v-if="form.npwp_preview.type === 'image'" :src="form.npwp_preview.url" class="img-fluid rounded" style="max-height: 150px;">
                                            <div v-else class="text-secondary"><i class="feather feather-file-text fs-2 d-block mb-1"></i>{{ form.npwp_preview.name }} ({{ form.npwp_preview.size }}KB)</div>
                                        </div>
                                        <div v-else-if="form.existing_npwp_file" class="mt-1">
                                            <a :href="form.existing_npwp_file" target="_blank" class="text-warning font-semibold small">
                                                <i class="feather feather-file-text me-1"></i>{{ __('Lihat NPWP Saat Ini') }}
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('Dokumen SIUP / NIB (PDF / Gambar) - Maks. 5MB') }}</label>
                                        <input type="file" class="form-control custom-input rounded-3 mb-2" accept=".pdf,.jpg,.jpeg,.png" @change="e => handleFileUpload(e, 'siup_file')">
                                        <div v-if="form.siup_preview" class="mt-2 text-center bg-light rounded p-2 border">
                                            <img v-if="form.siup_preview.type === 'image'" :src="form.siup_preview.url" class="img-fluid rounded" style="max-height: 150px;">
                                            <div v-else class="text-secondary"><i class="feather feather-file-text fs-2 d-block mb-1"></i>{{ form.siup_preview.name }} ({{ form.siup_preview.size }}KB)</div>
                                        </div>
                                        <div v-else-if="form.existing_siup_file" class="mt-1">
                                            <a :href="form.existing_siup_file" target="_blank" class="text-warning font-semibold small">
                                                <i class="feather feather-file-text me-1"></i>{{ __('Lihat SIUP/NIB Saat Ini') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3 rounded-4 border-dashed d-flex align-items-start bg-amber-soft">
                                <div class="metric-icon-box bg-white rounded-circle shadow-sm me-3 flex-shrink-0" style="width:40px; height:40px; min-width:40px;">
                                    <i class="feather feather-info text-amber fs-5"></i>
                                </div>
                                <div>
                                    <span class="d-block fw-bold text-amber-dark mb-1">{{ __('Tips') }}</span>
                                    <p class="small text-muted mb-0">{{ __('Pastikan data NPWP sesuai dengan dokumen resmi untuk keperluan pembuatan faktur pajak dan pelaporan keuangan tahunan.') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- ===== TAB 3: PEMBAYARAN ===== -->
                        <div v-show="activeTab === 'payment'" class="tab-panel-fade animate-fade-in">
                            <div class="form-section-card bg-white rounded-4 p-4 border mb-4">
                                <h6 class="fw-bold text-uppercase text-gradient-emerald small mb-3">
                                    <i class="feather feather-credit-card me-2"></i>{{ __('Info Rekening Bank') }}
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('Nama Bank') }}</label>
                                        <input list="bank-list" class="form-control rounded-3 text-dark border custom-input" v-model="form.bank_name" :placeholder="__('Ketik atau pilih bank...')">
                                        <datalist id="bank-list">
                                            <option value="BCA"></option>
                                            <option value="BNI"></option>
                                            <option value="BRI"></option>
                                            <option value="Bank Mandiri"></option>
                                            <option value="BSI (Bank Syariah Indonesia)"></option>
                                            <option value="CIMB Niaga"></option>
                                            <option value="Permata Bank"></option>
                                            <option value="Bank Danamon"></option>
                                            <option value="Bank Jago"></option>
                                            <option value="SeaBank"></option>
                                        </datalist>
                                    </div>
                                    <div class="col-md-8">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('No. Rekening') }}</label>
                                        <div class="input-group border rounded-3 overflow-hidden custom-input-group">
                                            <span class="input-group-text bg-transparent border-0 text-muted"><i class="feather feather-hash"></i></span>
                                            <input type="text" class="form-control border-0 ps-0 shadow-none text-dark"
                                                   v-model="form.bank_account_number" :placeholder="__('Nomor rekening bank')" @input="form.bank_account_number = form.bank_account_number.replace(/[^0-9]/g, '')">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('Nama Pemilik Rekening') }}</label>
                                        <div class="input-group border rounded-3 overflow-hidden custom-input-group">
                                            <span class="input-group-text bg-transparent border-0 text-muted"><i class="feather feather-user"></i></span>
                                            <input type="text" class="form-control border-0 ps-0 shadow-none text-dark"
                                                   v-model="form.bank_account_name" :placeholder="__('Sesuai buku tabungan / rekening koran')">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section-card bg-white rounded-4 p-4 border mb-4">
                                <h6 class="fw-bold text-uppercase text-gradient-emerald small mb-3">
                                    <i class="feather feather-clock me-2"></i>{{ __('Termin & Batas Kredit') }}
                                </h6>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label fw-semibold small text-secondary d-block mb-2">{{ __('Termin Pembayaran (Payment Terms)') }}</label>
                                        <div class="d-flex flex-wrap gap-2">
                                            <button v-for="term in [{v:'cod',l:'COD'},{v:'net_7',l:'Net 7'},{v:'net_14',l:'Net 14'},{v:'net_30',l:'Net 30'},{v:'net_60',l:'Net 60'}]"
                                                    :key="term.v" type="button"
                                                    class="btn btn-pill-term py-2 px-3 fw-semibold transition-all"
                                                    :class="form.payment_terms === term.v ? 'active' : 'btn-outline-secondary'"
                                                    @click="form.payment_terms = term.v">
                                                {{ term.l }}
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold small text-secondary">{{ __('Batas Kredit (Credit Limit)') }}</label>
                                        <div class="input-group border rounded-3 overflow-hidden custom-input-group">
                                            <span class="input-group-text bg-transparent border-0 text-muted fw-bold">Rp</span>
                                            <input type="number" class="form-control border-0 ps-0 shadow-none text-dark"
                                                   v-model="form.credit_limit" placeholder="0" min="0">
                                        </div>
                                        <small class="text-muted mt-1 d-block">{{ __('Batas maksimum total utang yang diizinkan untuk supplier ini') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ===== TAB 4: CRM ===== -->
                        <div v-show="activeTab === 'crm'" class="tab-panel-fade animate-fade-in">
                            <div class="form-section-card bg-white rounded-4 p-4 border mb-4">
                                <h6 class="fw-bold text-uppercase text-gradient-pink small mb-3">
                                    <i class="feather feather-star me-2"></i>{{ __('Performa & Kategori') }}
                                </h6>
                                <div class="row g-4">
                                    <!-- Rating -->
                                    <div class="col-12 border-bottom pb-3">
                                        <label class="form-label fw-semibold small text-secondary d-block mb-1">{{ __('Rating Supplier') }}</label>
                                        <div class="d-flex align-items-center gap-2 mt-1">
                                            <button v-for="n in 5" :key="n" type="button"
                                                    class="btn p-0 border-0 bg-transparent btn-star-select"
                                                    @click="setRating(n)">
                                                <i class="feather feather-star"
                                                   :class="n <= form.rating ? 'star-filled' : 'star-empty'"
                                                   style="font-size:2rem; transition:all .2s;"></i>
                                            </button>
                                            <span class="ms-3 fw-bold text-amber small bg-amber-soft px-3 py-1 rounded-pill">
                                                {{ getRatingLabel(form.rating) }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Kategori Produk -->
                                    <div class="col-12">
                                        <label class="form-label fw-semibold small text-secondary d-block mb-2">{{ __('Kategori Produk yang Dipasok') }}</label>
                                        <div class="d-flex flex-wrap gap-2 mt-1">
                                            <button v-for="cat in availableCategories"
                                                    :key="cat" type="button"
                                                    class="btn btn-pill-category py-2 px-3 transition-all"
                                                    :class="hasCategory(cat) ? 'active' : 'btn-outline-secondary'"
                                                    @click="toggleCategory(cat)">
                                                <i class="feather feather-check me-1" v-if="hasCategory(cat)"></i>
                                                {{ __(cat) }}
                                            </button>
                                        </div>
                                        <div class="mt-3 d-flex align-items-center gap-2" style="max-width: 350px;">
                                            <input type="text" class="form-control form-control-sm rounded-3 text-dark border shadow-none" 
                                                   v-model="newCategory" :placeholder="__('Tambah kategori baru...')" @keyup.enter="addCustomCategory">
                                            <button type="button" class="btn btn-sm btn-primary rounded-3 px-3 shadow-sm flex-shrink-0" @click="addCustomCategory">
                                                <i class="feather feather-plus me-1"></i>{{ __('Tambah') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section-card bg-white rounded-4 p-4 border mb-4">
                                <h6 class="fw-bold text-uppercase text-gradient-pink small mb-3">
                                    <i class="feather feather-lock me-2"></i>{{ __('Catatan Internal') }}
                                </h6>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="position-relative border rounded-3 overflow-hidden custom-input-group">
                                            <textarea class="form-control border-0 px-3 py-3 shadow-none text-dark"
                                                      rows="4" v-model="form.internal_notes"
                                                      :placeholder="__('Catatan rahasia internal tim (tidak dilihat oleh supplier)...')"></textarea>
                                            <div class="position-absolute top-0 end-0 m-2">
                                                <span class="badge bg-warning text-dark small d-flex align-items-center gap-1 shadow-sm">
                                                    <i class="feather feather-lock"></i>{{ __('Internal') }}
                                                </span>
                                            </div>
                                        </div>
                                        <small class="text-muted mt-2 d-block"><i class="feather feather-info me-1 small"></i>{{ __('Catatan ini bersifat rahasia dan hanya terlihat oleh pengguna internal sistem.') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer border-0 px-4 pb-4 pt-2 d-flex gap-2 justify-content-center justify-content-md-between bg-light-soft">
                    <div class="d-none d-md-flex gap-2">
                        <button v-if="activeTab !== 'info'" type="button" class="btn btn-light border rounded-pill px-4"
                                @click="activeTab = ['info','legal','payment','crm'][['info','legal','payment','crm'].indexOf(activeTab) - 1]">
                            <i class="feather feather-arrow-left me-1"></i>{{ __('Sebelumnya') }}
                        </button>
                        <button v-if="activeTab !== 'crm'" type="button" class="btn btn-gradient-indigo-outline rounded-pill px-4"
                                @click="activeTab = ['info','legal','payment','crm'][['info','legal','payment','crm'].indexOf(activeTab) + 1]">
                            {{ __('Selanjutnya') }}<i class="feather feather-arrow-right ms-1"></i>
                        </button>
                    </div>
                    <div class="d-flex gap-2 w-100 w-md-auto justify-content-center">
                        <button type="submit" form="supplierForm" :disabled="processing" class="btn btn-gradient-primary rounded-pill px-5 fw-bold shadow-glow d-flex justify-content-center align-items-center gap-2 w-100 w-md-auto">
                            <span v-if="processing" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            <i v-else class="feather feather-save"></i>
                            {{ processing ? __('Menyimpan...') : (editMode ? __('Perbarui Data') : __('Simpan Supplier')) }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============= DELETE CONFIRMATION MODAL ============= -->
    <div class="modal fade" id="deleteSupplierModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
                <div class="modal-body p-4 text-center">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                         style="width:64px;height:64px;background:rgba(239, 68, 68, 0.1);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-danger"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">{{ __('Hapus Supplier') }}</h5>
                    <p class="text-muted small mb-4">{{ __('Apakah Anda yakin ingin menghapus data supplier ini? Tindakan ini tidak dapat dibatalkan.') }}</p>
                    
                    <div class="text-start mb-4">
                        <label class="form-label fw-semibold small text-secondary">{{ __('Password Login AIWhat') }} <span class="text-danger">*</span></label>
                        <input type="password" class="form-control rounded-3 text-dark border custom-input" 
                               v-model="deletePassword" :placeholder="__('Masukkan password Anda')" @keyup.enter="confirmDelete">
                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">{{ __('Diperlukan untuk konfirmasi keamanan.') }}</small>
                    </div>

                    <div class="d-flex gap-2 w-100">
                        <button type="button" class="btn btn-light border rounded-pill flex-fill fw-semibold" data-bs-dismiss="modal" @click="closeDeleteModal">
                            {{ __('Batal') }}
                        </button>
                        <button type="button" class="btn btn-danger rounded-pill flex-fill fw-bold shadow-sm d-flex justify-content-center align-items-center gap-2" @click="confirmDelete" :disabled="!deletePassword">
                            <i class="feather feather-trash-2"></i>{{ __('Hapus') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
/* Input Placeholders */
.form-control::placeholder,
.form-select::placeholder {
    color: #9ca3af !important;
    opacity: 0.6;
    font-weight: 400;
}
/* Gradient Text */
.text-gradient-indigo {
    background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}
.text-gradient-amber {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}
.text-gradient-emerald {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}
.text-gradient-pink {
    background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}

/* Primary Button Styling */
.btn-gradient-primary {
    background: linear-gradient(135deg, #6366f1 0%, #d946ef 100%);
    border: none;
    color: white;
    transition: all 0.3s ease;
}
.btn-gradient-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4);
    color: white;
}

/* Secondary Button Outline */
.btn-gradient-indigo-outline {
    border: 2px solid #6366f1;
    background: transparent;
    color: #6366f1;
    transition: all 0.3s ease;
}
.btn-gradient-indigo-outline:hover {
    background: #6366f1;
    color: white;
}

/* Glow Effect */
.shadow-glow {
    box-shadow: 0 4px 14px rgba(99, 102, 241, 0.25);
}

/* Metric Cards */
.card-metric-violet {
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.07) 0%, rgba(168, 85, 247, 0.07) 100%);
    border: 1px solid rgba(99, 102, 241, 0.15) !important;
}
.card-metric-emerald {
    background: linear-gradient(135deg, rgba(16, 185, 129, 0.07) 0%, rgba(5, 150, 105, 0.07) 100%);
    border: 1px solid rgba(16, 185, 129, 0.15) !important;
}
.card-metric-amber {
    background: linear-gradient(135deg, rgba(245, 158, 11, 0.07) 0%, rgba(217, 119, 6, 0.07) 100%);
    border: 1px solid rgba(245, 158, 11, 0.15) !important;
}
.card-metric-pink {
    background: linear-gradient(135deg, rgba(236, 72, 153, 0.07) 0%, rgba(219, 39, 119, 0.07) 100%);
    border: 1px solid rgba(236, 72, 153, 0.15) !important;
}
.text-metric-label {
    text-transform: uppercase;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    color: #4b5563;
}
.metric-icon-box {
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.metric-icon-box i {
    font-size: 1.25rem;
}
.text-violet { color: #6366f1; }
.text-emerald { color: #10b981; }
.text-amber { color: #f59e0b; }
.text-pink { color: #ec4899; }

/* Filter Card */
.filter-card {
    background: rgba(255, 255, 255, 0.85);
    border: 1px solid #e5e7eb !important;
    backdrop-filter: blur(10px);
}
.search-input-group {
    background: #f9fafb;
}
.search-input-group:focus-within {
    border-color: #6366f1 !important;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
}

/* Custom Table Design */
.main-table-card {
    border: 1px solid #e5e7eb !important;
}
.table-gradient-header {
    background: #f9fafb;
    border-bottom: 2px solid #e5e7eb;
}
.table-gradient-header th {
    font-weight: 700;
    color: #374151;
    font-size: 0.82rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding-top: 15px;
    padding-bottom: 15px;
}
.table-custom-row {
    transition: all 0.2s ease;
    border-bottom: 1px solid #f3f4f6;
}
.table-custom-row:hover {
    background-color: rgba(99, 102, 241, 0.02) !important;
}
.supplier-avatar {
    width: 40px;
    height: 40px;
    min-width: 40px;
}
.font-semibold {
    font-weight: 600;
}

/* Rating Stars */
.star-filled {
    color: #f59e0b;
    fill: #f59e0b;
}
.star-empty {
    color: #d1d5db;
}
.btn-star-select:hover i {
    transform: scale(1.2);
}

/* Pulse Status Dots */
.pulse-dot-active {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: #10b981;
    box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    animation: pulse 1.8s infinite;
}
.pulse-dot-inactive {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: #9ca3af;
}
@keyframes pulse {
    0% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
    }
    70% {
        transform: scale(1);
        box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
    }
    100% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
    }
}

/* Type Badges */
.badge {
    padding: 0.45em 0.85em;
    font-weight: 600;
    font-size: 0.75rem;
    border-radius: 30px;
    text-transform: capitalize;
}
.badge-manufacturer { background: linear-gradient(135deg, #c084fc, #818cf8); color: white; }
.badge-distributor { background: linear-gradient(135deg, #60a5fa, #3b82f6); color: white; }
.badge-agent { background: linear-gradient(135deg, #fbbf24, #f59e0b); color: white; }
.badge-importer { background: linear-gradient(135deg, #f472b6, #ec4899); color: white; }
.badge-retailer { background: linear-gradient(135deg, #34d399, #10b981); color: white; }
.badge-payment-term {
    background: #f3f4f6;
    color: #374151;
    font-weight: 600;
}

/* Action Buttons */
.btn-action {
    width: 34px;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #e5e7eb;
    background: white;
    color: #4b5563;
    transition: all 0.2s ease;
    padding: 0;
}
.btn-action:hover {
    transform: translateY(-2px);
}
.btn-action-edit:hover {
    border-color: #6366f1;
    color: white;
    background: linear-gradient(135deg, #6366f1, #a855f7);
    box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3);
}
.btn-action-delete:hover {
    border-color: #ef4444;
    color: white;
    background: linear-gradient(135deg, #f87171, #ef4444);
    box-shadow: 0 4px 10px rgba(239, 68, 68, 0.3);
}
.btn-action-show:hover {
    border-color: #06b6d4;
    color: white;
    background: linear-gradient(135deg, #22d3ee, #06b6d4);
    box-shadow: 0 4px 10px rgba(6, 182, 212, 0.3);
}

/* Empty State */
.empty-state-icon {
    width: 80px;
    height: 80px;
}

/* Form Styling */
.form-section-card {
    border: 1px solid #e5e7eb !important;
}
.custom-input-group {
    background: #f9fafb;
    border: 1px solid #e5e7eb !important;
    transition: all 0.2s ease;
}
.custom-input-group:focus-within {
    border-color: #6366f1 !important;
    background: white;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
}
.custom-input {
    background: #f9fafb;
    border: 1px solid #e5e7eb !important;
    padding: 0.6rem 0.75rem;
    transition: all 0.2s ease;
}
.custom-input:focus {
    border-color: #6366f1 !important;
    background: white;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
}

/* Custom switch */
.custom-switch:checked {
    background-color: #6366f1;
    border-color: #6366f1;
}

/* Type Pills Selectors in Form */
.btn-pill-type {
    background: #f3f4f6;
    border: 1px solid #e5e7eb;
    color: #4b5563;
    border-radius: 30px;
}
.btn-pill-type:hover {
    background: #e5e7eb;
}
.btn-pill-type.active {
    color: white !important;
    border-color: transparent !important;
}
.btn-pill-type.active-manufacturer { background: linear-gradient(135deg, #c084fc, #818cf8); }
.btn-pill-type.active-distributor { background: linear-gradient(135deg, #60a5fa, #3b82f6); }
.btn-pill-type.active-agent { background: linear-gradient(135deg, #fbbf24, #f59e0b); }
.btn-pill-type.active-importer { background: linear-gradient(135deg, #f472b6, #ec4899); }
.btn-pill-type.active-retailer { background: linear-gradient(135deg, #34d399, #10b981); }

/* Term Pills in Form */
.btn-pill-term {
    background: #f3f4f6;
    border: 1px solid #e5e7eb;
    color: #4b5563;
    border-radius: 30px;
}
.btn-pill-term:hover {
    background: #e5e7eb;
}
.btn-pill-term.active {
    background: linear-gradient(135deg, #10b981, #059669) !important;
    border-color: transparent !important;
    color: white !important;
}

/* Category Pills in Form */
.btn-pill-category {
    background: #f3f4f6;
    border: 1px solid #e5e7eb;
    color: #4b5563;
    border-radius: 30px;
}
.btn-pill-category:hover {
    background: #e5e7eb;
}
.btn-pill-category.active {
    background: linear-gradient(135deg, #ec4899, #db2777) !important;
    border-color: transparent !important;
    color: white !important;
}

/* Modal Navigation Active Styles */
.nav-pills .nav-link {
    transition: all 0.2s ease;
}
.nav-pills .nav-link.active {
    background: linear-gradient(135deg, #6366f1, #a855f7) !important;
    color: white !important;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
}
.nav-pills .nav-link:not(.active):hover {
    background: #e5e7eb !important;
    color: #374151 !important;
}

/* Soft BG */
.bg-light-soft {
    background-color: #fafbfc;
}
.bg-amber-soft {
    background-color: rgba(245, 158, 11, 0.05);
    border: 1px dashed rgba(245, 158, 11, 0.3) !important;
}
.text-amber-dark {
    color: #b45309;
}

/* Animations */
.animate-fade-in {
    animation: fadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
