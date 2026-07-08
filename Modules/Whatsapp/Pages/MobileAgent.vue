<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="content-page-header">
                    <h5>Mobile Agent Management</h5>
                </div>
            </div>

            <div v-if="$page.props.flash.success" class="alert alert-success">
                {{ $page.props.flash.success }}
            </div>

            <!-- Download APK Section -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card bg-primary-subtle border-0 rounded-4 shadow-sm">
                        <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap">
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-primary text-white rounded-circle p-3 me-3">
                                    <i class="fas fa-download fa-2x"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">Siap menggunakan Mobile Agent?</h5>
                                    <p class="text-muted mb-0">Download aplikasi Android terbaru untuk mulai mengirim pesan via HP.</p>
                                </div>
                            </div>
                            <div class="mt-3 mt-md-0">
                                <a href="/downloads/AiWhat-Agent.apk" class="btn btn-primary btn-lg rounded-pill px-4 shadow">
                                    <i class="fab fa-android me-2"></i> Download APK v1.2
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-4">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4">
                            <h4 class="card-title text-primary fw-bold mb-0">
                                <i class="fas fa-mobile-alt me-2"></i>Daftar HP Terhubung (Mobile Agent)
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Nama Device</th>
                                            <th>Model</th>
                                            <th>Status</th>
                                            <th>Terakhir Terlihat</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="agent in agents" :key="agent.id">
                                            <td>{{ agent.device_name }}</td>
                                            <td>{{ agent.device_model }}</td>
                                            <td>
                                                <span v-if="agent.is_online" class="badge bg-success">Online</span>
                                                <span v-else class="badge bg-danger">Offline</span>
                                            </td>
                                            <td>{{ agent.last_seen_at }}</td>
                                            <td>
                                                <button @click="deleteAgent(agent.id)" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </td>
                                        </tr>
                                        <tr v-if="agents.length === 0">
                                            <td colspan="5" class="text-center text-muted py-5">
                                                <div class="mb-3">
                                                    <i class="fas fa-mobile-slash fa-3x opacity-25"></i>
                                                </div>
                                                <h6 class="fw-bold">Belum ada HP yang terhubung</h6>
                                                <p class="small mb-0 text-muted">Silakan ikuti panduan di bawah untuk menghubungkan HP Android Anda.</p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Professional Tutorial Section (Consistent with other pages) -->
            <div class="row mt-5 mb-5">
                <div class="col-md-12">
                    <div class="card bg-white shadow-sm border-0 rounded-4">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    <i class="fas fa-robot"></i>
                                </div>
                                <h4 class="fw-bold text-dark mb-0">Panduan Menjalankan Mobile Agent</h4>
                            </div>
                            
                            <p class="text-muted mb-4 fs-6">
                                Mobile Agent adalah asisten pengirim pesan yang berjalan langsung di HP Android Anda. Ikuti 3 langkah mudah di bawah ini untuk memulai pengiriman otomatis.
                            </p>

                            <div class="row g-4 mb-4">
                                <!-- Step 1 -->
                                <div class="col-lg-4">
                                    <div class="p-4 border rounded-4 h-100 bg-light-subtle transition-hover">
                                        <div class="text-primary mb-3">
                                            <i class="fas fa-cloud-download-alt fa-2x"></i>
                                        </div>
                                        <h5 class="fw-bold mb-3">1. Install & Login</h5>
                                        <p class="text-secondary small mb-0">
                                            Unduh file APK melalui tombol di atas, lalu pasang di HP Android Anda. Masuk menggunakan <strong>Email & Password</strong> akun AiWhat Anda yang sedang aktif saat ini.
                                        </p>
                                    </div>
                                </div>

                                <!-- Step 2 -->
                                <div class="col-lg-4">
                                    <div class="p-4 border rounded-4 h-100 bg-light-subtle transition-hover">
                                        <div class="text-warning mb-3">
                                            <i class="fas fa-key fa-2x"></i>
                                        </div>
                                        <h5 class="fw-bold mb-3">2. Izin Aksesibilitas</h5>
                                        <p class="text-secondary small mb-0">
                                            Ini langkah paling krusial! Klik tombol <strong>"Buka Pengaturan Aksesibilitas"</strong> di aplikasi HP, cari nama <strong>AiWhat Agent</strong>, dan ubah statusnya menjadi <strong>Aktif (ON)</strong>.
                                        </p>
                                    </div>
                                </div>

                                <!-- Step 3 -->
                                <div class="col-lg-4">
                                    <div class="p-4 border rounded-4 h-100 bg-light-subtle transition-hover">
                                        <div class="text-success mb-3">
                                            <i class="fas fa-paper-plane fa-2x"></i>
                                        </div>
                                        <h5 class="fw-bold mb-3">3. Mulai Mengirim</h5>
                                        <p class="text-secondary small mb-0">
                                            Buat kampanye blast di web dengan memilih jalur <strong>Mobile Agent</strong>. Klik tombol <strong>"Start Agent"</strong> di aplikasi HP, dan biarkan HP Anda otomatis bekerja mengirimkan pesan.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Pro Tip Section -->
                            <div class="alert alert-info border-0 rounded-4 p-4 mb-0 bg-info-subtle">
                                <div class="d-flex align-items-center">
                                    <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; min-width: 32px;">
                                        <i class="fas fa-lightbulb"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-info-emphasis mb-1">Tips Pro: Performa Anti-Putus</h6>
                                        <p class="text-info-emphasis small mb-0">
                                            Pastikan HP selalu terhubung internet. Nonaktifkan fitur <strong>"Optimasi Baterai"</strong> khusus untuk aplikasi AiWhat Agent di pengaturan HP agar sistem Android tidak menghentikan robot saat layar mati.
                                        </p>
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
import { ref } from "vue";
import { useForm } from "@inertiajs/vue3";
import MainLayout from "@/Layouts/MainLayout.vue";
import Swal from "sweetalert2";

const props = defineProps({
    agents: Array
});

const form = useForm({
    id: null
});

const deleteAgent = (id) => {
    Swal.fire({
        title: 'Hapus Agent?',
        text: "Koneksi dari HP ini akan terputus.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            form.id = id;
            form.post('/crm/mobile-agent/delete', {
                onSuccess: () => {
                    Swal.fire('Terhapus!', 'Agent berhasil dihapus.', 'success');
                }
            });
        }
    });
};
</script>

<style scoped>
.icon-box {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.bg-primary-subtle {
    background-color: #e7f1ff;
}
.bg-info-subtle {
    background-color: #e1f5fe;
}
.bg-light-subtle {
    background-color: #f8f9fa;
}
.transition-hover {
    transition: all 0.3s ease;
}
.transition-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    border-color: #0d6efd !important;
}
</style>
