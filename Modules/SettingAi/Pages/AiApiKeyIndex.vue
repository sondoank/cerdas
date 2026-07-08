
<style scoped>
.premium-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    transition: all 0.3s ease;
    background: #fff;
}

.premium-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
}

.glass-alert {
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(10px);
}

.progress-premium {
    height: 12px !important;
    border-radius: 10px;
    background-color: #f0f0f0;
    overflow: hidden;
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
}

.progress-bar-vibrant {
    border-radius: 10px;
    transition: width 0.6s ease;
}

.bg-vibrant-info {
    background: linear-gradient(45deg, #00d2ff, #3a7bd5) !important;
}

.bg-vibrant-primary {
    background: linear-gradient(45deg, #6a11cb, #2575fc) !important;
}

.bg-vibrant-success {
    background: linear-gradient(45deg, #11998e, #38ef7d) !important;
}

.bg-vibrant-warning {
    background: linear-gradient(45deg, #f09819, #edde5d) !important;
}

.bg-vibrant-danger {
    background: linear-gradient(45deg, #ff416c, #ff4b2b) !important;
}

.section-title {
    font-weight: 800;
    letter-spacing: -0.5px;
}

.table th {
    text-transform: uppercase;
    font-size: 11px;
    letter-spacing: 1px;
    font-weight: 700;
    color: #6c757d;
}

.badge-soft-info {
    background-color: rgba(0, 210, 255, 0.1);
    color: #00d2ff;
}

.badge-soft-primary {
    background-color: rgba(106, 17, 203, 0.1);
    color: #6a11cb;
}
</style>

<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    <div class="page-wrapper">
        <div class="content container-fluid">
            <!-- Page Header -->
            <div class="page-header mb-4">
                <div class="content-page-header d-flex justify-content-between align-items-center">
                    <h4 class="section-title mb-0">Manajemen API Key</h4>
                    <button class="btn btn-primary d-flex align-items-center gap-2" style="border-radius: 10px; padding: 10px 20px;" @click="$inertia.visit('/ai-api-key/create')">
                        <i class="fa fa-plus-circle"></i> Tambah Key
                    </button>
                </div>
            </div>

            <!-- Main Card -->
            <div class="card premium-card">
                <div class="card-body p-4">
                    <div v-if="$page.props.flash.success" class="alert alert-success glass-alert">
                        <i class="fa fa-check-circle me-2"></i> {{ $page.props.flash.success }}
                    </div>

                    <!-- Info Groups -->
                    <div class="row mb-5">
                        <div class="col-md-6">
                            <div class="alert alert-info border-0 shadow-sm glass-alert d-flex align-items-center p-3" style="background: rgba(0, 210, 255, 0.05);">
                                <div class="bg-vibrant-info p-3 rounded-circle me-3 shadow-sm">
                                    <i class="fa fa-comments text-white fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold text-info">AI Percakapan (OpenAI)</h6>
                                    <small class="text-muted">Khusus chat teks ringan & Akun Personal</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-primary border-0 shadow-sm glass-alert d-flex align-items-center p-3" style="background: rgba(106, 17, 203, 0.05);">
                                <div class="bg-vibrant-primary p-3 rounded-circle me-3 shadow-sm">
                                    <i class="fa fa-brain text-white fa-lg"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold text-primary">AI Multimodal (Gemini)</h6>
                                    <small class="text-muted">Untuk gambar, voice, data & konten premium</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- OpenAI Section -->
                    <div class="mb-5">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="section-title mb-0 text-info">
                                <i class="fa fa-comments me-2"></i>AI Percakapan (OpenAI)
                            </h5>
                            <span class="badge bg-vibrant-info shadow-sm">{{ openaiKeys.length }} Keys</span>
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No.</th>
                                        <th>Provider</th>
                                        <th>API Key</th>
                                        <th>Status</th>
                                        <th>Space Used</th>
                                        <th>Usage/Limit</th>
                                        <th>Errors</th>
                                        <th>Last Used</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(key, index) in openaiKeys" :key="'openai-' + key.id">
                                        <td><span class="text-muted fw-bold">#{{ index + 1 }}</span></td>
                                        <td>
                                            <span class="badge badge-soft-info px-3 py-2" style="border-radius: 8px;">{{ key.provider }}</span>
                                        </td>
                                        <td>
                                            <code class="text-dark bg-light px-2 py-1 rounded">{{ key.api_key.substring(0, 8) }}...{{ key.api_key.substring(key.api_key.length - 4) }}</code>
                                        </td>
                                        <td>
                                            <span v-if="key.is_active" class="badge bg-success" style="border-radius: 20px;">Active</span>
                                            <span v-else class="badge bg-danger" style="border-radius: 20px;">Inactive</span>
                                        </td>
                                        <td style="min-width: 200px;">
                                            <div class="progress progress-premium mb-1">
                                                <div 
                                                    class="progress-bar progress-bar-vibrant" 
                                                    :class="{
                                                        'bg-vibrant-success': (key.usage_count/key.max_usage) < 0.7, 
                                                        'bg-vibrant-warning': (key.usage_count/key.max_usage) >= 0.7 && (key.usage_count/key.max_usage) < 0.9, 
                                                        'bg-vibrant-danger': (key.usage_count/key.max_usage) >= 0.9
                                                    }"
                                                    role="progressbar" 
                                                    :style="{width: Math.max(2, (key.usage_count/key.max_usage)*100) + '%'}"
                                                ></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between px-1">
                                                <small class="fw-bold" style="font-size: 10px; color: #555;">
                                                    {{ Math.round((key.usage_count/key.max_usage)*100) }}% Digunakan
                                                </small>
                                                <span v-if="key.error_count > 0" class="badge bg-danger rounded-pill" style="font-size: 9px; padding: 2px 6px;">
                                                    <i class="fa fa-warning"></i> {{ key.error_count }}
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold text-dark">{{ key.usage_count }}</span>
                                                <small class="text-muted" style="font-size: 10px;">Limit: {{ key.max_usage }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span :class="key.error_count > 0 ? 'text-danger fw-bold' : 'text-muted'">
                                                {{ key.error_count }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ key.last_used_at ? new Date(key.last_used_at).toLocaleString() : '-' }}</small>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-light shadow-sm me-1" style="border-radius: 8px;" title="Edit" @click="$inertia.visit(`/ai-api-key/${key.id}/edit`)">
                                                    <i class="fa fa-edit text-warning"></i>
                                                </button>
                                                <button class="btn btn-sm btn-light shadow-sm" style="border-radius: 8px;" title="Hapus" @click="deleteKey(key.id)">
                                                    <i class="fa fa-trash text-danger"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="openaiKeys.length === 0">
                                        <td colspan="9" class="text-center py-4">
                                            <div class="text-muted d-flex flex-column align-items-center">
                                                <i class="fa fa-info-circle fa-2x mb-2 opacity-50"></i>
                                                <span>Belum ada API Key OpenAI yang terdaftar di database.</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Separator -->
                    <div class="position-relative my-5">
                        <hr style="border-top: 1px solid #eee;">
                        <span class="position-absolute top-50 start-50 translate-middle px-4 bg-white text-muted small fw-bold" style="letter-spacing: 2px; text-transform: uppercase;">AI Source Separator</span>
                    </div>

                    <!-- Gemini Section -->
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="section-title mb-0 text-primary">
                                <i class="fa fa-brain me-2"></i>AI Multimodal (Gemini)
                            </h5>
                            <span class="badge bg-vibrant-primary shadow-sm">{{ geminiKeys.length }} Keys</span>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No.</th>
                                        <th>Provider</th>
                                        <th>API Key</th>
                                        <th>Status</th>
                                        <th>Space Used</th>
                                        <th>Usage/Limit</th>
                                        <th>Errors</th>
                                        <th>Last Used</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(key, index) in geminiKeys" :key="'gemini-' + key.id">
                                        <td><span class="text-muted fw-bold">#{{ index + 1 }}</span></td>
                                        <td>
                                            <span class="badge badge-soft-primary px-3 py-2" style="border-radius: 8px;">{{ key.provider }}</span>
                                        </td>
                                        <td>
                                            <code class="text-dark bg-light px-2 py-1 rounded">{{ key.api_key.substring(0, 8) }}...{{ key.api_key.substring(key.api_key.length - 4) }}</code>
                                        </td>
                                        <td>
                                            <span v-if="key.is_active" class="badge bg-success" style="border-radius: 20px;">Active</span>
                                            <span v-else class="badge bg-danger" style="border-radius: 20px;">Inactive</span>
                                        </td>
                                        <td style="min-width: 200px;">
                                            <div class="progress progress-premium mb-1">
                                                <div 
                                                    class="progress-bar progress-bar-vibrant" 
                                                    :class="{
                                                        'bg-vibrant-success': (key.usage_count/key.max_usage) < 0.7, 
                                                        'bg-vibrant-warning': (key.usage_count/key.max_usage) >= 0.7 && (key.usage_count/key.max_usage) < 0.9, 
                                                        'bg-vibrant-danger': (key.usage_count/key.max_usage) >= 0.9
                                                    }"
                                                    role="progressbar" 
                                                    :style="{width: Math.max(2, (key.usage_count/key.max_usage)*100) + '%'}"
                                                ></div>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between px-1">
                                                <small class="fw-bold" style="font-size: 10px; color: #555;">
                                                    {{ Math.round((key.usage_count/key.max_usage)*100) }}% Digunakan
                                                </small>
                                                <span v-if="key.error_count > 0" class="badge bg-danger rounded-pill" style="font-size: 9px; padding: 2px 6px;">
                                                    <i class="fa fa-warning"></i> {{ key.error_count }}
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold text-dark">{{ key.usage_count }}</span>
                                                <small class="text-muted" style="font-size: 10px;">Limit: {{ key.max_usage }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span :class="key.error_count > 0 ? 'text-danger fw-bold' : 'text-muted'">
                                                {{ key.error_count }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ key.last_used_at ? new Date(key.last_used_at).toLocaleString() : '-' }}</small>
                                        </td>
                                        <td class="text-end">
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-light shadow-sm me-1" style="border-radius: 8px;" title="Edit" @click="$inertia.visit(`/ai-api-key/${key.id}/edit`)">
                                                    <i class="fa fa-edit text-warning"></i>
                                                </button>
                                                <button class="btn btn-sm btn-light shadow-sm" style="border-radius: 8px;" title="Hapus" @click="deleteKey(key.id)">
                                                    <i class="fa fa-trash text-danger"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="geminiKeys.length === 0">
                                        <td colspan="9" class="text-center py-4">
                                            <div class="text-muted d-flex flex-column align-items-center">
                                                <i class="fa fa-info-circle fa-2x mb-2 opacity-50"></i>
                                                <span>Belum ada API Key Gemini yang terdaftar di database.</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>


<script>
import { Inertia } from "@inertiajs/inertia";
import Swal from 'sweetalert2';

export default {
    props: ['keys'],
    computed: {
        openaiKeys() {
            return this.keys.data.filter(key => key.provider === 'openai');
        },
        geminiKeys() {
            return this.keys.data.filter(key => key.provider === 'gemini');
        }
    },
    methods: {
        deleteKey(id) {
            Swal.fire({
                title: 'Yakin hapus?',
                text: "Data tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$inertia.delete(`/ai-api-key/${id}`);
                }
            })
        }
    }
}
</script>
