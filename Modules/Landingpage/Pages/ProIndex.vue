<template>
    <Head title="Landing Page Pro" />
    <div class="main-wrapper">
        <Header />
        <Sidebar />
        <div class="page-wrapper">
            <div class="content container-fluid">
                
                <!-- Page Header -->
                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="page-title">Landing Page Pro ✨</h3>
                            <ul class="breadcrumb">
                                <li class="breadcrumb-item"><router-link to="/dashboard">Dashboard</router-link></li>
                                <li class="breadcrumb-item active">Landing Page Pro</li>
                            </ul>
                        </div>
                        <div class="col-auto">
                            <Link href="/landingpage-pro/create" class="btn btn-create-lp d-flex align-items-center gap-2">
                                <i class="fas fa-plus-circle" style="font-size: 1.05rem;"></i>
                                <span>Buat Halaman Baru</span>
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="row">
                    <div class="col-md-12">
                        
                        <!-- Empty State -->
                        <div v-if="lps.length === 0" class="card">
                            <div class="card-body text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" alt="Empty" style="width: 120px; opacity: 0.5" class="mb-3">
                                <h4>Belum ada Landing Page</h4>
                                <p class="text-muted">Mulai buat landing page profesional Anda dengan fitur Drag & Drop baru kami.</p>
                                <Link href="/landingpage-pro/create" class="btn btn-outline-primary mt-2">
                                    <i class="feather-plus me-1"></i> Buat Sekarang
                                </Link>
                            </div>
                        </div>

                        <!-- Data List -->
                        <div v-else class="row">
                            <div class="col-md-4 mb-4" v-for="lp in lps" :key="lp.id">
                                <div class="card h-100 border-0 shadow-sm hover-card">
                                    <!-- Preview Thumbnail (Shows Meta Image if available) -->
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center overflow-hidden" style="height: 160px; position: relative; background: linear-gradient(45deg, #f3f4f6, #ffffff);">
                                        <img v-if="lp.meta_image" :src="lp.meta_image" class="w-100 h-100 object-fit-cover" :alt="lp.title">
                                        <div v-else class="w-100 h-100 p-3.5 d-flex flex-column justify-content-between text-start" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%); position: relative; overflow: hidden;">
                                            <!-- Abstract gradient glow using page color -->
                                            <div class="position-absolute rounded-circle" :style="{ background: lp.design?.primaryColor || '#6366f1', filter: 'blur(25px)', opacity: '0.22', width: '130px', height: '130px', top: '-30px', right: '-30px' }"></div>
                                            
                                            <!-- Mini Header Skeletons -->
                                            <div class="d-flex align-items-center justify-content-between position-relative" style="z-index: 2;">
                                                <span class="fw-bold text-white-50 d-flex align-items-center gap-1" style="font-size: 0.68rem; letter-spacing: -0.2px;">
                                                    <i class="feather-layout" :style="{ color: lp.design?.primaryColor || '#6366f1' }"></i>
                                                    <span>Page Template</span>
                                                </span>
                                                <div class="d-flex gap-1">
                                                    <span class="rounded-pill" style="width: 12px; height: 3px; background: rgba(255,255,255,0.18);"></span>
                                                    <span class="rounded-pill" style="width: 12px; height: 3px; background: rgba(255,255,255,0.18);"></span>
                                                </div>
                                            </div>
                                            
                                            <!-- Mini Hero Skeletons -->
                                            <div class="my-auto position-relative" style="z-index: 2; padding-top: 8px;">
                                                <div class="fw-extrabold text-white text-truncate mb-1" style="font-size: 0.88rem; max-width: 180px; letter-spacing: -0.3px;">
                                                    {{ lp.title }}
                                                </div>
                                                <div class="rounded-pill mb-1" style="width: 75%; height: 3px; background: rgba(255,255,255,0.12);"></div>
                                                <div class="rounded-pill mb-3.5" style="width: 55%; height: 3px; background: rgba(255,255,255,0.08);"></div>
                                                
                                                <!-- Dynamic CTA Button -->
                                                <div class="d-inline-flex align-items-center gap-1 rounded-pill text-white fw-bold px-2.5 py-1 text-center shadow-sm" :style="{ background: lp.design?.primaryColor || '#6366f1', fontSize: '0.55rem', border: 'none' }">
                                                    <span>View Details</span>
                                                    <i class="fas fa-chevron-right" style="font-size: 0.45rem;"></i>
                                                </div>
                                            </div>
                                            
                                            <!-- Phone mockup overlay -->
                                            <div class="position-absolute" style="width: 58px; height: 82px; background: #020617; border: 2.5px solid rgba(255,255,255,0.15); border-bottom: none; border-radius: 8px 8px 0 0; bottom: 0; right: 18px; z-index: 2; padding: 4px; overflow: hidden; box-shadow: 0 -4px 12px rgba(0,0,0,0.45);">
                                                <div class="rounded h-100 w-100 p-1" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.05); overflow: hidden;">
                                                    <div class="rounded-circle mb-1" :style="{ background: lp.design?.primaryColor || '#6366f1', width: '5px', height: '5px' }"></div>
                                                    <div class="rounded-pill mb-0.5" style="width: 75%; height: 1.5px; background: rgba(255,255,255,0.2);"></div>
                                                    <div class="rounded-pill mb-1.5" style="width: 50%; height: 1.5px; background: rgba(255,255,255,0.12);"></div>
                                                    <div class="rounded-pill w-100 mt-2" :style="{ background: lp.design?.primaryColor || '#6366f1', height: '5px' }"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Design Indicator Overlay -->
                                        <div class="position-absolute bottom-0 end-0 p-2">
                                            <div class="rounded-circle shadow-sm" :style="{ background: lp.design?.primaryColor || '#3b82f6', width: '12px', height: '12px', border: '2px solid white' }"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-2">
                                            <div>
                                                <span class="badge bg-success-light me-1" v-if="lp.status">Published</span>
                                                <span class="badge bg-secondary-light me-1" v-else>Draft</span>
                                                <span class="badge text-white" style="background: linear-gradient(135deg, #f59e0b, #d97706)" v-if="lp.is_store">
                                                    <i class="fas fa-shopping-bag me-1"></i> Toko Pintar
                                                </span>
                                            </div>
                                            <div>
                                                <small class="text-muted me-2" title="Views"><i class="feather-eye me-1"></i> {{ lp.view_count }}</small>
                                                <small class="text-primary fw-bold" title="Leads"><i class="feather-users me-1"></i> {{ lp.leads_count || 0 }}</small>
                                            </div>
                                        </div>
                                        <h5 class="card-title text-truncate" :title="lp.title">{{ lp.title }}</h5>
                                        <p class="card-text text-muted small mb-3">
                                            <i class="feather-link me-1"></i> aiwhat.in/p/{{ lp.url }}
                                        </p>
                                        
                                        <div class="d-grid gap-2">
                                            <Link :href="'/landingpage-pro/'+ lp.id +'/edit'" class="btn btn-edit-lp btn-sm">
                                                <i class="feather-edit-2 me-1"></i> Edit Halaman
                                            </Link>
                                            <div class="btn-group action-btn-group mt-1">
                                                <a :href="'/p/' + lp.url" target="_blank" class="btn btn-sm" title="Lihat">
                                                    <i class="feather-external-link"></i>
                                                </a>
                                                <button @click="duplicateLp(lp.id)" class="btn btn-sm" title="Duplikasi">
                                                    <i class="feather-copy"></i>
                                                </button>
                                                <button @click="copyLink(lp.url)" class="btn btn-sm" title="Copy Link">
                                                    <i class="feather-link"></i>
                                                </button>
                                                <button @click="deleteLp(lp.id)" class="btn btn-sm btn-danger-hover" title="Hapus">
                                                    <i class="feather-trash-2"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import Header from '@/Layouts/header.vue';
import Sidebar from '@/Layouts/sidebar.vue';
import { onMounted } from 'vue';
import Swal from 'sweetalert2';

const props = defineProps({
    lps: Array
});

const copyLink = (url) => {
    const fullUrl = `https://aiwhat.in/p/${url}`;
    navigator.clipboard.writeText(fullUrl);
    
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000
    });
    Toast.fire({
        icon: 'success',
        title: 'Link berhasil disalin!'
    });
};

const duplicateLp = (id) => {
    Swal.fire({
        title: 'Duplikasi halaman?',
        text: "Halaman akan disalin dengan link baru.",
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, duplikasi!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            router.get(`/landingpage-pro/${id}/duplicate`);
        }
    });
};

const deleteLp = (id) => {
    Swal.fire({
        title: 'Yakin hapus?',
        text: "Halaman yang dihapus tidak bisa dikembalikan.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/landingpage-pro/${id}`, {
                onSuccess: () => {
                    Swal.fire('Terhapus!', 'Halaman berhasil dihapus.', 'success');
                }
            });
        }
    });
}
</script>

<style scoped>
.hover-card {
    transition: transform 0.25s, box-shadow 0.25s;
    border-radius: 16px !important;
    overflow: hidden;
}
.hover-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08) !important;
}

/* Premium Button Styling */
.btn-create-lp {
    background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%) !important;
    border: none !important;
    color: white !important;
    border-radius: 50px !important;
    padding: 10px 24px !important;
    font-weight: 700 !important;
    font-size: 0.88rem !important;
    letter-spacing: -0.2px !important;
    box-shadow: 0 4px 15px rgba(79, 70, 229, 0.25) !important;
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1) !important;
}

.btn-create-lp:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 8px 25px rgba(79, 70, 229, 0.4) !important;
    filter: brightness(1.08) !important;
}

.btn-create-lp:active {
    transform: translateY(0) !important;
}

.btn-edit-lp {
    background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%) !important;
    border: none !important;
    color: white !important;
    border-radius: 50px !important;
    font-weight: 700 !important;
    font-size: 0.82rem !important;
    padding: 8px 16px !important;
    transition: all 0.25s ease !important;
    box-shadow: 0 2px 8px rgba(79, 70, 229, 0.15) !important;
}

.btn-edit-lp:hover {
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 12px rgba(79, 70, 229, 0.28) !important;
    filter: brightness(1.05) !important;
}

.action-btn-group {
    border-radius: 50px !important;
    overflow: hidden !important;
    padding: 2px !important;
    background: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 2px 6px rgba(0,0,0,0.03) !important;
    display: flex !important;
    justify-content: space-around;
}

.action-btn-group .btn {
    border: none !important;
    background: transparent !important;
    color: #64748b !important;
    font-size: 0.85rem !important;
    padding: 6px 14px !important;
    transition: all 0.2s ease !important;
    border-radius: 50px !important;
}

.action-btn-group .btn:hover {
    background: rgba(0, 0, 0, 0.04) !important;
    color: #1e293b !important;
}

.action-btn-group .btn-danger-hover:hover {
    background: rgba(239, 68, 68, 0.08) !important;
    color: #ef4444 !important;
}
</style>
