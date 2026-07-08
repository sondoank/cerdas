<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>
    
    <div class="page-wrapper" style="background: #f8fafc; min-height: 100vh;">
        <div class="content container-fluid py-4">
            
            <!-- Breadcrumbs / Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <router-link to="/attendance" class="text-decoration-none small text-primary fw-medium">{{ __('Sistem Absensi') }}</router-link>
                        <i class="fas fa-chevron-right text-muted x-small"></i>
                        <span class="text-muted small">{{ __('Manajemen Mesin ADMS') }}</span>
                    </div>
                    <h4 class="fw-bold mb-0 text-slate-800" style="color: #1e293b;">📟 {{ __('Mesin Sidik Jari ADMS') }}</h4>
                    <p class="text-muted small mt-1 mb-0">{{ __('Hubungkan dan kelola jaringan mesin biometrik sidik jari/wajah fisik Anda secara cloud terintegrasi.') }}</p>
                </div>
                <div class="d-flex gap-2">
                    <router-link to="/attendance" class="btn btn-light d-flex align-items-center gap-2 border shadow-sm px-3 py-2" style="border-radius: 8px;">
                        <i class="fas fa-arrow-left"></i> {{ __('Kembali ke Dashboard') }}
                    </router-link>
                    <button @click="openCreateModal" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm border-0 px-4 py-2" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 8px;">
                        <i class="fas fa-plus"></i> {{ __('Daftarkan Mesin Baru') }}
                    </button>
                </div>
            </div>

            <!-- Empty State -->
            <div v-if="devices.length === 0" class="card border-0 shadow-sm text-center py-5" style="border-radius: 12px; background: #ffffff;">
                <div class="card-body py-5">
                    <div class="rounded-circle p-4 bg-light d-inline-flex align-items-center justify-content-center mb-3" style="color: #94a3b8; width: 80px; height: 80px;">
                        <i class="fas fa-server fa-2x"></i>
                    </div>
                    <h5 class="fw-bold text-slate-800" style="color: #1e293b;">{{ __('Belum Ada Mesin Terdaftar') }}</h5>
                    <p class="text-muted small mx-auto mb-4" style="max-width: 460px;">
                        {{ __('Hubungkan mesin sidik jari fisik Anda (seperti ZKTeco, BioFinger, dll) ke cloud server kami dengan memasukkan Serial Number resmi mesin Anda di bawah ini.') }}
                    </p>
                    <button @click="openCreateModal" class="btn btn-primary px-4 py-2 border-0" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 8px;">
                        {{ __('Daftarkan Mesin Sekarang') }}
                    </button>
                </div>
            </div>

            <!-- Device Grid Cards -->
            <div v-else class="row g-4">
                <div v-for="dev in devices" :key="dev.id" class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100 position-relative transition-hover" style="border-radius: 16px; background: #ffffff; overflow: hidden;">
                        
                        <!-- Top Accent based on status -->
                        <div class="position-absolute top-0 start-0 end-0" :style="'height: 6px; background: ' + (dev.status === 'Online' ? '#22c55e' : '#64748b')"></div>
                        
                        <div class="card-body p-4 pt-5">
                            
                            <!-- Header Info -->
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1" style="color: #1e293b;">{{ dev.name }}</h5>
                                    <span class="badge bg-secondary font-monospace" style="background: #f1f5f9; color: #475569; font-size: 11px;">
                                        SN: {{ dev.sn }}
                                    </span>
                                </div>
                                <div class="d-flex align-items-center gap-1.5 px-3 py-1.5 rounded-pill shadow-xs" :style="'background: ' + (dev.status === 'Online' ? 'rgba(34, 197, 94, 0.1)' : '#f1f5f9')">
                                    <span class="status-dot" :class="{ 'bg-success pulse': dev.status === 'Online', 'bg-secondary': dev.status !== 'Online' }"></span>
                                    <span class="fw-bold small" :style="'color: ' + (dev.status === 'Online' ? '#16a34a' : '#64748b')">
                                        {{ dev.status }}
                                    </span>
                                </div>
                            </div>

                            <hr class="my-4 text-light">

                            <!-- Details Row -->
                            <div class="row g-2 mb-4 text-muted small">
                                <div class="col-6 d-flex flex-column">
                                    <span class="text-uppercase x-small tracking-wider text-muted mb-0.5">{{ __('Alamat IP Mesin') }}</span>
                                    <span class="fw-semibold text-slate-700" style="color: #334155;">{{ dev.ip || __('Belum Terhubung') }}</span>
                                </div>
                                <div class="col-6 d-flex flex-column">
                                    <span class="text-uppercase x-small tracking-wider text-muted mb-0.5">{{ __('Detak Terakhir (Ping)') }}</span>
                                    <span class="fw-semibold text-slate-700" style="color: #334155;">{{ formatLastPing(dev.last_ping) }}</span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex gap-2">
                                <button @click="triggerResync(dev)" class="btn btn-outline-primary d-flex align-items-center justify-content-center gap-1.5 flex-grow-1 py-2" style="border-radius: 8px; font-size: 13px;" :title="__('Kirim Ulang Seluruh Sidik Jari Karyawan')">
                                    <i class="fas fa-sync"></i> {{ __('Re-Sync Mesin') }}
                                </button>
                                <button @click="openEditModal(dev)" class="btn btn-light border p-2 d-flex align-items-center justify-content-center" style="border-radius: 8px; width: 38px; height: 38px;" :title="__('Edit Mesin')">
                                    <i class="fas fa-edit text-muted"></i>
                                </button>
                                <button @click="deleteDevice(dev)" class="btn btn-light border p-2 d-flex align-items-center justify-content-center" style="border-radius: 8px; width: 38px; height: 38px;" :title="__('Hapus Mesin')">
                                    <i class="fas fa-trash text-danger"></i>
                                </button>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Modals (Create / Edit) -->
            <div class="modal fade" id="deviceModal" tabindex="-1" aria-hidden="true" ref="modalRef">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                        
                        <!-- Modal Header -->
                        <div class="modal-header px-4 py-3 border-0 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
                            <h5 class="modal-title fw-bold text-white mb-0">
                                {{ isEditMode ? '✏️ ' + __('Edit Pengaturan Mesin') : '📟 ' + __('Daftarkan Mesin ADMS Baru') }}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        
                        <!-- Modal Body / Form -->
                        <form @submit.prevent="submitForm">
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-muted">{{ __('Nama Mesin') }} <span class="text-danger">*</span></label>
                                    <input v-model="form.name" type="text" class="form-control shadow-none py-2" required :placeholder="__('Contoh: Mesin Kantor Depan, Pintu Utama')" style="border-radius: 8px;">
                                </div>

                                <div class="mb-2">
                                    <label class="form-label fw-semibold small text-muted">{{ __('Serial Number (SN)') }} <span class="text-danger">*</span></label>
                                    <input v-model="form.sn" type="text" class="form-control shadow-none py-2" required :placeholder="__('Contoh: CCF124356070001')" style="border-radius: 8px;">
                                    <div class="form-text x-small">{{ __('Masukkan nomor Serial Number (SN) unik mesin fisik yang tertera di stiker/menu sistem mesin Anda.') }}</div>
                                </div>
                            </div>
                            
                            <!-- Modal Footer -->
                            <div class="modal-footer px-4 py-3 bg-light border-0 d-flex gap-2">
                                <button type="button" class="btn btn-light px-4 py-2 border flex-grow-1" data-bs-dismiss="modal" style="border-radius: 8px;">{{ __('Batal') }}</button>
                                <button type="submit" class="btn btn-primary px-4 py-2 flex-grow-1" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border: 0; border-radius: 8px;" :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-1"></span>
                                    {{ __('Simpan Mesin') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>

<script>
import { useForm } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import moment from 'moment';
moment.locale('id');

export default {
    props: {
        devices: Array,
    },
    data() {
        return {
            isEditMode: false,
            editId: null,
            modalInstance: null,
            form: useForm({
                name: '',
                sn: '',
            })
        };
    },
    methods: {
        formatLastPing(ping) {
            if (!ping) return this.__('Belum Terkoneksi');
            return moment(ping).fromNow();
        },
        openCreateModal() {
            this.isEditMode = false;
            this.editId = null;
            this.form.reset();
            this.modalInstance.show();
        },
        openEditModal(dev) {
            this.isEditMode = true;
            this.editId = dev.id;
            this.form.name = dev.name;
            this.form.sn = dev.sn;
            this.modalInstance.show();
        },
        submitForm() {
            if (this.isEditMode) {
                this.form.put(`/attendance-devices/${this.editId}`, {
                    onSuccess: () => {
                        this.modalInstance.hide();
                        Swal.fire({
                            icon: 'success',
                            title: this.__('Berhasil!'),
                            text: this.__('Informasi mesin ADMS berhasil diperbarui.'),
                            timer: 2000,
                            showConfirmButton: false,
                        });
                    },
                    onError: (err) => {
                        const errorMsg = Object.values(err).join('\n');
                        Swal.fire({
                            icon: 'error',
                            title: this.__('Gagal!'),
                            text: errorMsg || this.__('Terjadi kesalahan sistem.'),
                        });
                    }
                });
            } else {
                this.form.post('/attendance-devices', {
                    onSuccess: () => {
                        this.modalInstance.hide();
                        Swal.fire({
                            icon: 'success',
                            title: this.__('Berhasil!'),
                            text: this.__('Mesin ADMS baru berhasil didaftarkan.'),
                            timer: 2000,
                            showConfirmButton: false,
                        });
                    },
                    onError: (err) => {
                        const errorMsg = Object.values(err).join('\n');
                        Swal.fire({
                            icon: 'error',
                            title: this.__('Gagal!'),
                            text: errorMsg || this.__('Terjadi kesalahan sistem.'),
                        });
                    }
                });
            }
        },
        deleteDevice(dev) {
            Swal.fire({
                title: this.__('Apakah Anda yakin?'),
                text: this.__('Mesin ADMS') + ` "${dev.name}" (SN: ${dev.sn}) ` + this.__('akan dihapus dari sistem! Seluruh antrean perintah pending untuk mesin ini juga akan ikut dihapus.'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: this.__('Ya, Hapus!'),
                cancelButtonText: this.__('Batal')
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$inertia.delete(`/attendance-devices/${dev.id}`, {
                        onSuccess: () => {
                            Swal.fire({
                                icon: 'success',
                                title: this.__('Terhapus!'),
                                text: this.__('Mesin berhasil dihapus dari sistem.'),
                                timer: 1500,
                                showConfirmButton: false
                            });
                        }
                    });
                }
            });
        },
        triggerResync(dev) {
            Swal.fire({
                title: this.__('Konfirmasi Re-Sync Mesin?'),
                text: this.__('Sistem akan mengirimkan kembali data seluruh karyawan aktif beserta seluruh template sidik jari terdaftar untuk masuk antrean mesin') + ` "${dev.name}"! ` + this.__('Hal ini berguna jika memori mesin terhapus atau diganti baru.'),
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#64748b',
                confirmButtonText: this.__('Ya, Kirim Ulang Sekarang!'),
                cancelButtonText: this.__('Batal')
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: this.__('Memproses Sinkronisasi...'),
                        html: this.__('Harap tunggu sebentar, sistem sedang memaketkan data sidik jari ke antrean mesin.'),
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    this.$inertia.post(`/attendance-devices/${dev.id}/resync`, {}, {
                        onSuccess: () => {
                            Swal.fire({
                                icon: 'success',
                                title: this.__('Antrean Re-Sync Berhasil!'),
                                text: this.__('Seluruh data user & sidik jari telah berhasil dimuat ke antrean mesin dan akan tersinkron otomatis saat mesin terhubung.'),
                                timer: 3000,
                                showConfirmButton: true
                            });
                        },
                        onError: () => {
                            Swal.fire({
                                icon: 'error',
                                title: this.__('Gagal Re-Sync'),
                                text: this.__('Gagal memproses sinkronisasi data.')
                            });
                        }
                    });
                }
            });
        }
    },
    mounted() {
        moment.locale(this.$page.props.locale || 'id');
        const bootstrap = window.bootstrap;
        if (bootstrap && this.$refs.modalRef) {
            this.modalInstance = new bootstrap.Modal(this.$refs.modalRef);
        }
    }
};
</script>

<style scoped>
.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}
.status-dot.pulse {
    box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
    animation: status-pulse 1.6s infinite cubic-bezier(0.66, 0, 0, 1);
}
@keyframes status-pulse {
    to {
        box-shadow: 0 0 0 6px rgba(34, 197, 94, 0);
    }
}
.x-small {
    font-size: 10px;
}
.tracking-wider {
    letter-spacing: 0.05em;
}
</style>
