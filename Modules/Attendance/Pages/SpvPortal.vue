<template>
    <div class="min-vh-100" style="background-color: #f8fafc; font-family: 'Inter', sans-serif;">
        <!-- Header -->
        <div class="bg-white shadow-sm p-3 mb-3 d-flex align-items-center justify-content-between sticky-top">
            <div>
                <h5 class="mb-0 fw-bold" style="color: #0f172a;">Portal Supervisor</h5>
                <small class="text-muted">{{ merchantName }} <span v-if="loggedInSupervisor">| {{ loggedInSupervisor.name }}</span></small>
            </div>
            <div class="badge bg-primary px-3 py-2 rounded-pill shadow-sm cursor-pointer" @click="logout" v-if="loggedInSupervisor">
                <i class="fas fa-sign-out-alt me-1"></i> Keluar
            </div>
            <div class="badge bg-secondary px-3 py-2 rounded-pill shadow-sm" v-else>
                <i class="fas fa-lock me-1"></i> Mode Aman
            </div>
        </div>

        <div class="container-fluid pb-5">
            <!-- LOGIN SCREEN -->
            <div v-if="!loggedInSupervisor" class="row justify-content-center mt-5">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="text-center mb-4">
                                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                                    <i class="fas fa-user-tie fa-2x"></i>
                                </div>
                                <h5 class="fw-bold">Login Supervisor</h5>
                                <p class="text-muted small">Pilih nama Anda dan masukkan PIN untuk mengakses portal.</p>
                            </div>
                            <form @submit.prevent="login">
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Nama Supervisor</label>
                                    <select v-model="loginForm.supervisor_id" class="form-select" required>
                                        <option value="">-- Pilih Nama --</option>
                                        <option v-for="spv in supervisors" :key="spv.id" :value="spv.id">{{ spv.name }}</option>
                                    </select>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-bold small">PIN</label>
                                    <input type="password" v-model="loginForm.pin" class="form-control text-center" style="letter-spacing: 5px; font-size: 1.2rem;" placeholder="••••••" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 fw-bold py-2 rounded-3" :disabled="isLoggingIn">
                                    <span v-if="isLoggingIn" class="spinner-border spinner-border-sm me-2"></span>
                                    Masuk Portal
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- DASHBOARD SPV -->
            <div v-else>
                <!-- TABS -->
                <div class="d-flex gap-2 mb-4 overflow-auto px-1" style="white-space: nowrap;">
                    <button @click="activeTab = 'lembur'" 
                            class="btn flex-grow-1 fw-bold rounded-pill shadow-sm"
                            :class="activeTab === 'lembur' ? 'btn-primary' : 'btn-white text-muted'"
                            style="border: 1px solid #e2e8f0;">
                        <i class="fas fa-clock me-1"></i> Persetujuan Lembur
                    </button>
                    <button @click="activeTab = 'cuti'" 
                            class="btn flex-grow-1 fw-bold rounded-pill shadow-sm"
                            :class="activeTab === 'cuti' ? 'btn-primary' : 'btn-white text-muted'"
                            style="border: 1px solid #e2e8f0;">
                        <i class="fas fa-calendar-alt me-1"></i> Persetujuan Cuti
                    </button>
                </div>

                <!-- TAB: LEMBUR -->
                <div v-if="activeTab === 'lembur'">
                    <!-- Button Buat Perintah Lembur -->
                    <button @click="showOrderModal = true" class="btn btn-warning w-100 mb-4 fw-bold py-3 shadow-sm text-dark" style="border-radius: 12px;">
                        <i class="fas fa-bullhorn me-2"></i> Buat Perintah Lembur
                    </button>

                    <h6 class="fw-bold mb-3 text-slate-700">Daftar Pengajuan ({{ overtimes.length }})</h6>
                    
                    <div v-if="overtimes.length === 0" class="text-center p-5 bg-white rounded-4 shadow-sm" style="border: 1px dashed #cbd5e1;">
                        <i class="fas fa-check-circle fa-3x text-success mb-3 opacity-50"></i>
                        <p class="text-muted mb-0">Tidak ada pengajuan lembur yang menunggu persetujuan.</p>
                    </div>

                    <div v-for="ot in overtimes" :key="ot.id" class="card border-0 shadow-sm rounded-4 mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="fw-bold mb-1">{{ ot.employee ? ot.employee.name : 'Unknown' }}</h6>
                                    <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i> Menunggu</span>
                                </div>
                                <div class="text-end text-muted small">
                                    <i class="fas fa-calendar-day me-1"></i> {{ formatDate(ot.date) }}
                                </div>
                            </div>
                            <div class="bg-light p-2 rounded-3 mb-3 small border">
                                <strong>Jam:</strong> {{ ot.expected_start }} - {{ ot.expected_end }}<br>
                                <strong>Alasan:</strong> {{ ot.reason || '-' }}
                            </div>
                            <div class="d-flex gap-2">
                                <button @click="rejectOvertime(ot.id)" class="btn btn-outline-danger flex-grow-1 rounded-3 fw-bold" :disabled="isActioning === ot.id">Tolak</button>
                                <button @click="approveOvertime(ot.id)" class="btn btn-success flex-grow-1 rounded-3 fw-bold" :disabled="isActioning === ot.id">Setujui</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB: CUTI -->
                <div v-if="activeTab === 'cuti'">
                    <h6 class="fw-bold mb-3 text-slate-700">Daftar Pengajuan Cuti ({{ leaves.length }})</h6>
                    
                    <div v-if="leaves.length === 0" class="text-center p-5 bg-white rounded-4 shadow-sm" style="border: 1px dashed #cbd5e1;">
                        <i class="fas fa-check-circle fa-3x text-success mb-3 opacity-50"></i>
                        <p class="text-muted mb-0">Tidak ada pengajuan cuti yang menunggu persetujuan.</p>
                    </div>

                    <div v-for="leave in leaves" :key="leave.id" class="card border-0 shadow-sm rounded-4 mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="fw-bold mb-1">{{ leave.employee ? leave.employee.name : 'Unknown' }}</h6>
                                    <span class="badge bg-warning text-dark"><i class="fas fa-calendar me-1"></i> {{ leave.type || 'Cuti' }}</span>
                                </div>
                                <div class="text-end text-muted small">
                                    {{ formatDate(leave.start_date) }} - {{ formatDate(leave.end_date) }}
                                </div>
                            </div>
                            <div class="bg-light p-2 rounded-3 mb-3 small border">
                                <strong>Alasan:</strong> {{ leave.reason || '-' }}
                            </div>
                            <div class="d-flex gap-2">
                                <button @click="rejectLeave(leave.id)" class="btn btn-outline-danger flex-grow-1 rounded-3 fw-bold" :disabled="isActioning === leave.id">Tolak</button>
                                <button @click="approveLeave(leave.id)" class="btn btn-success flex-grow-1 rounded-3 fw-bold" :disabled="isActioning === leave.id">Setujui</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- MODAL PERINTAH LEMBUR -->
        <div v-if="showOrderModal" class="modal-backdrop fade show" style="background-color: rgba(15,23,42,0.8);"></div>
        <div v-if="showOrderModal" class="modal d-block" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                    <div class="modal-header bg-warning text-dark border-0">
                        <h5 class="modal-title fw-bold"><i class="fas fa-bullhorn me-2"></i> Perintah Lembur</h5>
                        <button type="button" class="btn-close" @click="showOrderModal = false"></button>
                    </div>
                    <div class="modal-body p-4 bg-light">
                        <div class="alert alert-info border-0 shadow-sm rounded-3 small">
                            Lembur ini adalah instruksi langsung dan akan otomatis berstatus <strong>Disetujui</strong>.
                        </div>
                        <form @submit.prevent="submitOrder">
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Pilih Karyawan <span class="text-danger">*</span></label>
                                <select v-model="orderForm.employee_id" class="form-select shadow-sm" required>
                                    <option value="">-- Pilih Karyawan --</option>
                                    <option v-for="emp in employees" :key="emp.id" :value="emp.id">{{ emp.name }}</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Tanggal <span class="text-danger">*</span></label>
                                <input type="date" v-model="orderForm.date" class="form-control shadow-sm" required>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-bold small">Jam Mulai <span class="text-danger">*</span></label>
                                    <input type="time" v-model="orderForm.expected_start" class="form-control shadow-sm" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold small">Jam Selesai <span class="text-danger">*</span></label>
                                    <input type="time" v-model="orderForm.expected_end" class="form-control shadow-sm" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Alasan/Instruksi</label>
                                <textarea v-model="orderForm.reason" class="form-control shadow-sm" rows="2" placeholder="Contoh: Bongkar muat barang masuk"></textarea>
                            </div>
                            <button type="submit" class="btn btn-warning w-100 fw-bold py-2 text-dark shadow-sm rounded-3 mt-2" :disabled="isSubmitting">
                                <span v-if="isSubmitting" class="spinner-border spinner-border-sm me-2" role="status"></span>
                               Kirim Perintah Lembur
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</template>

<script>
import axios from 'axios';
import Swal from 'sweetalert2';

export default {
    props: ['merchantId', 'merchantName', 'supervisors'],
    data() {
        return {
            loggedInSupervisor: null,
            loginForm: {
                supervisor_id: '',
                pin: ''
            },
            isLoggingIn: false,
            
            // Dashboard data
            leaves: [],
            overtimes: [],
            employees: [],
            
            activeTab: 'lembur',
            showOrderModal: false,
            isSubmitting: false,
            isActioning: null,
            orderForm: {
                employee_id: '',
                date: '',
                expected_start: '17:00',
                expected_end: '19:00',
                reason: ''
            }
        }
    },
    methods: {
        formatDate(dateString) {
            if (!dateString) return '-';
            const options = { day: 'numeric', month: 'short', year: 'numeric' };
            return new Date(dateString).toLocaleDateString('id-ID', options);
        },
        async login() {
            if (!this.loginForm.supervisor_id || !this.loginForm.pin) return;
            this.isLoggingIn = true;
            try {
                const res = await axios.post('/attendance-spv/login', {
                    merchant_id: this.merchantId,
                    ...this.loginForm
                });
                
                if (res.data.success) {
                    this.loggedInSupervisor = res.data.supervisor;
                    this.leaves = res.data.leaves;
                    this.overtimes = res.data.overtimes;
                    this.employees = res.data.employees;
                    // Keep PIN in memory for actions
                }
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Login Gagal',
                    text: err.response?.data?.message || 'PIN salah atau terjadi kesalahan.'
                });
            } finally {
                this.isLoggingIn = false;
            }
        },
        logout() {
            this.loggedInSupervisor = null;
            this.loginForm.pin = '';
            this.leaves = [];
            this.overtimes = [];
            this.employees = [];
        },
        async performAction(url, id, actionName) {
            this.isActioning = id;
            try {
                await axios.post(url, {
                    merchant_id: this.merchantId,
                    supervisor_id: this.loggedInSupervisor.id,
                    pin: this.loginForm.pin
                });
                // Remove from list
                if (url.includes('overtime')) {
                    this.overtimes = this.overtimes.filter(o => o.id !== id);
                } else {
                    this.leaves = this.leaves.filter(l => l.id !== id);
                }
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: `Pengajuan berhasil ${actionName}.`,
                    timer: 1500,
                    showConfirmButton: false
                });
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: err.response?.data?.message || 'Terjadi kesalahan.'
                });
            } finally {
                this.isActioning = null;
            }
        },
        approveOvertime(id) {
            Swal.fire({
                title: 'Setujui Lembur?',
                text: 'Karyawan akan diberitahu bahwa lembur ini disetujui.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#22c55e',
                confirmButtonText: 'Ya, Setujui!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.performAction(`/attendance-spv/overtime/${id}/approve`, id, 'disetujui');
                }
            });
        },
        rejectOvertime(id) {
            Swal.fire({
                title: 'Tolak Lembur?',
                text: 'Pengajuan lembur ini akan ditolak.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Tolak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.performAction(`/attendance-spv/overtime/${id}/reject`, id, 'ditolak');
                }
            });
        },
        approveLeave(id) {
            Swal.fire({
                title: 'Setujui Cuti/Izin?',
                text: 'Karyawan akan diberitahu bahwa pengajuannya disetujui.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#22c55e',
                confirmButtonText: 'Ya, Setujui!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.performAction(`/attendance-spv/leave/${id}/approve`, id, 'disetujui');
                }
            });
        },
        rejectLeave(id) {
            Swal.fire({
                title: 'Tolak Cuti/Izin?',
                text: 'Pengajuan cuti/izin ini akan ditolak.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Tolak!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.performAction(`/attendance-spv/leave/${id}/reject`, id, 'ditolak');
                }
            });
        },
        async submitOrder() {
            this.isSubmitting = true;
            try {
                await axios.post('/attendance-spv/overtime', {
                    merchant_id: this.merchantId,
                    supervisor_id: this.loggedInSupervisor.id,
                    pin: this.loginForm.pin,
                    ...this.orderForm
                });
                this.showOrderModal = false;
                this.orderForm = { employee_id: '', date: '', expected_start: '17:00', expected_end: '19:00', reason: '' };
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: 'Perintah lembur berhasil dikirim.',
                    timer: 1500,
                    showConfirmButton: false
                });
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: err.response?.data?.message || 'Terjadi kesalahan saat mengirim perintah lembur.'
                });
            } finally {
                this.isSubmitting = false;
            }
        }
    }
}
</script>

<style scoped>
.btn-white {
    background-color: #ffffff;
}
.cursor-pointer {
    cursor: pointer;
}
</style>
