<script>
import { Head, Link } from '@inertiajs/vue3';

export default {
    components: { Head, Link },
    props: {
        supplier: Object
    },
    computed: {
        parsedCategories() {
            let cats = this.supplier.product_categories;
            if (typeof cats === 'string') {
                try { cats = JSON.parse(cats); } catch(e) { cats = []; }
            }
            return Array.isArray(cats) ? cats : [];
        },
        formattedDate() {
            if (!this.supplier.partnership_since) return '-';
            const d = new Date(this.supplier.partnership_since);
            return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
        },
        formattedCreditLimit() {
            if (!this.supplier.credit_limit) return '-';
            return 'Rp ' + Number(this.supplier.credit_limit).toLocaleString('id-ID');
        },
        paymentTermsLabel() {
            const map = {
                'net_30': 'Net 30',
                'net_60': 'Net 60',
                'net_90': 'Net 90',
                'cod': 'COD',
                'cbd': 'CBD',
            };
            return map[this.supplier.payment_terms] || this.supplier.payment_terms || '-';
        },
        supplierTypeLabel() {
            const map = {
                'distributor': 'Distributor',
                'manufacturer': 'Manufaktur',
                'wholesaler': 'Grosir',
                'retailer': 'Retailer',
                'importer': 'Importir',
            };
            return map[this.supplier.supplier_type] || this.supplier.supplier_type || '-';
        }
    }
};
</script>

<template>
    <Head :title="supplier.name + ' - Detail Supplier'" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header -->
            <div class="page-header mb-4">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3">
                    <div>
                        <h3 class="page-title text-gradient-indigo fw-bolder mb-0">{{ __('Detail Supplier') }}</h3>
                        <ul class="breadcrumb mb-0 mt-1">
                            <li class="breadcrumb-item"><Link href="/dashboard">{{ __('Dashboard') }}</Link></li>
                            <li class="breadcrumb-item"><Link href="/procurement">{{ __('Pengadaan') }}</Link></li>
                            <li class="breadcrumb-item"><Link href="/suppliers">{{ __('Supplier') }}</Link></li>
                            <li class="breadcrumb-item active">{{ supplier.name }}</li>
                        </ul>
                    </div>
                    <div class="d-flex gap-2">
                        <Link href="/suppliers" class="btn btn-light border rounded-pill px-4 d-flex align-items-center gap-2">
                            <i class="feather feather-arrow-left"></i>{{ __('Kembali') }}
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Hero Card -->
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4">
                <div class="card-body p-0">
                    <div class="supplier-hero-banner position-relative" style="background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(217, 70, 239, 0.08)); padding: 2rem;">
                        <div class="d-flex flex-column flex-md-row align-items-center gap-4">
                            <div class="supplier-avatar rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width:80px;height:80px;background:linear-gradient(135deg, #6366f1, #d946ef);box-shadow: 0 6px 20px rgba(99,102,241,0.35);font-size:2rem;color:white;font-weight:700;">
                                {{ supplier.name ? supplier.name.charAt(0).toUpperCase() : '?' }}
                            </div>
                            <div class="flex-grow-1 text-center text-md-start">
                                <h3 class="fw-bold text-dark mb-1">{{ supplier.name }}</h3>
                                <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-md-start align-items-center">
                                    <span class="badge rounded-pill px-3 py-2" :class="supplier.status ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary'">
                                        <i class="feather me-1" :class="supplier.status ? 'feather-check-circle' : 'feather-x-circle'"></i>
                                        {{ supplier.status ? __('Aktif') : __('Nonaktif') }}
                                    </span>
                                    <span v-if="supplier.supplier_type" class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                                        <i class="feather feather-tag me-1"></i>{{ supplierTypeLabel }}
                                    </span>
                                    <span v-if="supplier.rating" class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2">
                                        <i class="feather feather-star me-1"></i>{{ supplier.rating }} / 5
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Left Column -->
                <div class="col-lg-8">
                    <!-- Informasi Kontak -->
                    <div class="card border-0 rounded-4 shadow-sm mb-4">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h6 class="fw-bold text-uppercase small mb-0 d-flex align-items-center gap-2" style="color: #6366f1;">
                                <i class="feather feather-user"></i>{{ __('Informasi Kontak') }}
                            </h6>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <small class="text-muted d-block mb-1">{{ __('Contact Person') }}</small>
                                        <span class="fw-semibold text-dark">{{ supplier.contact_person || '-' }}</span>
                                        <small v-if="supplier.contact_position" class="text-muted d-block">{{ supplier.contact_position }}</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <small class="text-muted d-block mb-1">{{ __('Email') }}</small>
                                        <span class="fw-semibold text-dark">
                                            <a v-if="supplier.email" :href="'mailto:'+supplier.email" class="text-decoration-none text-primary">{{ supplier.email }}</a>
                                            <span v-else>-</span>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-item">
                                        <small class="text-muted d-block mb-1">{{ __('Telepon Utama') }}</small>
                                        <span class="fw-semibold text-dark">{{ supplier.phone || '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-item">
                                        <small class="text-muted d-block mb-1">{{ __('Telepon Sekunder') }}</small>
                                        <span class="fw-semibold text-dark">{{ supplier.phone_secondary || '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-item">
                                        <small class="text-muted d-block mb-1">{{ __('WhatsApp') }}</small>
                                        <span class="fw-semibold text-dark">{{ supplier.whatsapp || '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <small class="text-muted d-block mb-1">{{ __('Website') }}</small>
                                        <a v-if="supplier.website" :href="supplier.website" target="_blank" class="fw-semibold text-primary text-decoration-none">
                                            <i class="feather feather-external-link me-1 small"></i>{{ supplier.website }}
                                        </a>
                                        <span v-else class="fw-semibold text-dark">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="card border-0 rounded-4 shadow-sm mb-4">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h6 class="fw-bold text-uppercase small mb-0 d-flex align-items-center gap-2" style="color: #10b981;">
                                <i class="feather feather-map-pin"></i>{{ __('Alamat') }}
                            </h6>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="info-item">
                                        <small class="text-muted d-block mb-1">{{ __('Alamat Lengkap') }}</small>
                                        <span class="fw-semibold text-dark">{{ supplier.address || '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-item">
                                        <small class="text-muted d-block mb-1">{{ __('Kota/Kabupaten') }}</small>
                                        <span class="fw-semibold text-dark">{{ supplier.city || '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-item">
                                        <small class="text-muted d-block mb-1">{{ __('Provinsi') }}</small>
                                        <span class="fw-semibold text-dark">{{ supplier.province || '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="info-item">
                                        <small class="text-muted d-block mb-1">{{ __('Kode Pos') }}</small>
                                        <span class="fw-semibold text-dark">{{ supplier.postal_code || '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="info-item">
                                        <small class="text-muted d-block mb-1">{{ __('Negara') }}</small>
                                        <span class="fw-semibold text-dark">{{ supplier.country || '-' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Legalitas -->
                    <div class="card border-0 rounded-4 shadow-sm mb-4">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h6 class="fw-bold text-uppercase small mb-0 d-flex align-items-center gap-2" style="color: #f59e0b;">
                                <i class="feather feather-shield"></i>{{ __('Legalitas & Dokumen') }}
                            </h6>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <small class="text-muted d-block mb-1">{{ __('No. NPWP') }}</small>
                                        <span class="fw-semibold text-dark font-monospace">{{ supplier.npwp || '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <small class="text-muted d-block mb-1">{{ __('NIB / SIUP') }}</small>
                                        <span class="fw-semibold text-dark">{{ supplier.nib_siup || '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6" v-if="supplier.npwp_file">
                                    <div class="info-item">
                                        <small class="text-muted d-block mb-1">{{ __('Dokumen NPWP') }}</small>
                                        <a :href="supplier.npwp_file" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            <i class="feather feather-file-text me-1"></i>{{ __('Lihat Dokumen') }}
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-6" v-if="supplier.siup_file">
                                    <div class="info-item">
                                        <small class="text-muted d-block mb-1">{{ __('Dokumen SIUP') }}</small>
                                        <a :href="supplier.siup_file" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                            <i class="feather feather-file-text me-1"></i>{{ __('Lihat Dokumen') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-4">
                    <!-- Informasi Bank -->
                    <div class="card border-0 rounded-4 shadow-sm mb-4">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h6 class="fw-bold text-uppercase small mb-0 d-flex align-items-center gap-2" style="color: #8b5cf6;">
                                <i class="feather feather-credit-card"></i>{{ __('Info Rekening') }}
                            </h6>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="info-item mb-3">
                                <small class="text-muted d-block mb-1">{{ __('Nama Bank') }}</small>
                                <span class="fw-semibold text-dark">{{ supplier.bank_name || '-' }}</span>
                            </div>
                            <div class="info-item mb-3">
                                <small class="text-muted d-block mb-1">{{ __('No. Rekening') }}</small>
                                <span class="fw-semibold text-dark font-monospace">{{ supplier.bank_account_number || '-' }}</span>
                            </div>
                            <div class="info-item">
                                <small class="text-muted d-block mb-1">{{ __('Atas Nama') }}</small>
                                <span class="fw-semibold text-dark">{{ supplier.bank_account_name || '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Pembayaran & Kerjasama -->
                    <div class="card border-0 rounded-4 shadow-sm mb-4">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h6 class="fw-bold text-uppercase small mb-0 d-flex align-items-center gap-2" style="color: #ec4899;">
                                <i class="feather feather-briefcase"></i>{{ __('Pembayaran & Kerjasama') }}
                            </h6>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="info-item mb-3">
                                <small class="text-muted d-block mb-1">{{ __('Termin Pembayaran') }}</small>
                                <span class="badge bg-info-subtle text-info rounded-pill px-3 py-2">{{ paymentTermsLabel }}</span>
                            </div>
                            <div class="info-item mb-3">
                                <small class="text-muted d-block mb-1">{{ __('Limit Kredit') }}</small>
                                <span class="fw-bold text-dark fs-6">{{ formattedCreditLimit }}</span>
                            </div>
                            <div class="info-item mb-3">
                                <small class="text-muted d-block mb-1">{{ __('Tanggal Kerjasama') }}</small>
                                <span class="fw-semibold text-dark">{{ formattedDate }}</span>
                            </div>
                            <div class="info-item">
                                <small class="text-muted d-block mb-1">{{ __('Rating') }}</small>
                                <div class="d-flex gap-1">
                                    <i v-for="n in 5" :key="n" class="feather feather-star"
                                       :style="{ color: n <= (supplier.rating || 0) ? '#f59e0b' : '#d1d5db', fontSize: '1.2rem' }"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kategori Produk -->
                    <div class="card border-0 rounded-4 shadow-sm mb-4" v-if="parsedCategories.length > 0">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h6 class="fw-bold text-uppercase small mb-0 d-flex align-items-center gap-2" style="color: #06b6d4;">
                                <i class="feather feather-package"></i>{{ __('Kategori Produk') }}
                            </h6>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="d-flex flex-wrap gap-2">
                                <span v-for="cat in parsedCategories" :key="cat" class="badge bg-light text-dark border rounded-pill px-3 py-2">
                                    {{ cat }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Catatan Internal -->
                    <div class="card border-0 rounded-4 shadow-sm mb-4" v-if="supplier.internal_notes">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                            <h6 class="fw-bold text-uppercase small mb-0 d-flex align-items-center gap-2" style="color: #ef4444;">
                                <i class="feather feather-lock"></i>{{ __('Catatan Internal') }}
                            </h6>
                        </div>
                        <div class="card-body px-4 pb-4">
                            <div class="bg-warning-subtle rounded-3 p-3" style="border-left: 4px solid #f59e0b;">
                                <p class="mb-0 text-dark small" style="white-space: pre-wrap;">{{ supplier.internal_notes }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.text-gradient-indigo {
    background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.info-item {
    padding: 0.75rem;
    border-radius: 0.75rem;
    background: #f9fafb;
    border: 1px solid #f3f4f6;
    transition: all 0.2s ease;
}
.info-item:hover {
    background: #f3f4f6;
    border-color: #e5e7eb;
}
.card {
    transition: all 0.3s ease;
}
.card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.08) !important;
}
.supplier-hero-banner {
    border-bottom: 1px solid #f3f4f6;
}
</style>
