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
                        <span class="text-muted small">{{ __('Manajemen Karyawan / Siswa') }}</span>
                    </div>
                    <h4 class="fw-bold mb-0 text-slate-800" style="color: #1e293b;">👥 {{ __('Manajemen Karyawan / Siswa') }}</h4>
                    <p class="text-muted small mt-1 mb-0">{{ __('Daftarkan dan kelola informasi karyawan/siswa yang terintegrasi langsung dengan mesin sidik jari ADMS & GPS Geofence.') }}</p>
                </div>
                <div class="d-flex gap-2">
                    <router-link to="/attendance" class="btn btn-light d-flex align-items-center gap-2 border shadow-sm px-3 py-2" style="border-radius: 8px;">
                        <i class="fas fa-arrow-left"></i> {{ __('Kembali ke Dashboard') }}
                    </router-link>
                    <button @click="openCreateModal" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm border-0 px-4 py-2" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 8px;">
                        <i class="fas fa-user-plus"></i> {{ __('Tambah Anggota / Siswa') }}
                    </button>
                </div>
            </div>

            <!-- Search and Filter Card -->
            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; background: #ffffff;">
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0" style="border-top-left-radius: 8px; border-bottom-left-radius: 8px; color: #64748b;">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input v-model="searchQuery" type="text" class="form-control bg-light border-0 shadow-none py-2" :placeholder="__('Cari nama karyawan, nomor PIN, departemen, atau no. telepon...')" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <select v-model="selectedDepartment" class="form-select bg-light border-0 shadow-none py-2" style="border-radius: 8px;">
                                <option value="">{{ __('Semua Departemen / Kelas') }}</option>
                                <option v-for="dept in departments" :key="dept" :value="dept">{{ dept }}</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Employees Table Card -->
            <div class="card border-0 shadow-sm" style="border-radius: 12px; background: #ffffff; overflow: hidden;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted uppercase small fw-semibold" style="background: #f8fafc; font-size: 11px; letter-spacing: 0.5px;">
                                <tr>
                                    <th class="px-4 py-3 text-center" style="width: 60px;">{{ __('No') }}</th>
                                    <th class="px-4 py-3">{{ __('Nama Anggota') }}</th>
                                    <th class="px-4 py-3">{{ __('PIN Sidik Jari') }}</th>
                                    <th class="px-4 py-3">{{ __('Departemen / Kelas') }}</th>
                                    <th class="px-4 py-3">{{ __('Nomor WhatsApp') }}</th>
                                    <th class="px-4 py-3">{{ __('Status') }}</th>
                                    <th class="px-4 py-3 text-end" style="width: 150px;">{{ __('Aksi') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="filteredEmployees.length === 0">
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <div class="py-4">
                                            <i class="fas fa-users-slash fa-3x mb-3 text-light"></i>
                                            <p class="mb-0">{{ __('Tidak ada data karyawan/siswa yang cocok.') }}</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-for="(emp, index) in filteredEmployees" :key="emp.id" class="border-bottom">
                                    <td class="px-4 py-3 text-center text-muted fw-semibold">{{ index + 1 }}</td>
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" :style="'background: HSL(' + (emp.id * 47 % 360) + ', 70%, 90%); color: HSL(' + (emp.id * 47 % 360) + ', 80%, 40%); width: 40px; height: 40px; font-size: 14px; flex-shrink: 0;'">
                                                {{ getInitials(emp.name) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold" style="color: #1e293b;">{{ emp.name }}</h6>
                                                <span class="text-muted small">{{ emp.email || '-' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="badge bg-secondary px-2.5 py-1.5 rounded-2 font-monospace" style="background: #e2e8f0 !important; color: #475569 !important; font-size: 12px;">
                                            <i class="fas fa-fingerprint me-1 text-muted"></i> {{ emp.pin }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="text-slate-700 fw-medium" style="color: #475569;">{{ emp.department || __('Umum') }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <a :href="'https://wa.me/' + emp.phone" target="_blank" class="text-decoration-none d-inline-flex align-items-center gap-1.5 fw-medium text-success">
                                            <i class="fab fa-whatsapp"></i> {{ emp.phone }}
                                        </a>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span v-if="emp.active" class="badge rounded-pill bg-success-light text-success px-3 py-1.5" style="background: rgba(34, 197, 94, 0.1); color: #16a34a; font-size: 11px;">{{ __('Aktif') }}</span>
                                        <span v-else class="badge rounded-pill bg-danger-light text-danger px-3 py-1.5" style="background: rgba(239, 68, 68, 0.1); color: #dc2626; font-size: 11px;">{{ __('Nonaktif') }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <div class="d-flex justify-content-end gap-2">
                                            <button @click="openEditModal(emp)" class="btn btn-icon btn-light border btn-sm shadow-sm" style="border-radius: 6px;" :title="__('Edit Karyawan')">
                                                <i class="fas fa-edit text-muted"></i>
                                            </button>
                                            <button @click="deleteEmployee(emp)" class="btn btn-icon btn-light border btn-sm shadow-sm" style="border-radius: 6px;" :title="__('Hapus Karyawan')">
                                                <i class="fas fa-trash text-danger"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Modals (Create / Edit) -->
            <div class="modal fade" id="employeeModal" tabindex="-1" aria-hidden="true" ref="modalRef">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                        
                        <!-- Modal Header -->
                        <div class="modal-header px-4 py-3 border-0 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);">
                            <h5 class="modal-title fw-bold text-white mb-0">
                                {{ isEditMode ? '✏️ ' + __('Edit Anggota / Karyawan') : '➕ ' + __('Tambah Anggota / Karyawan') }}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        
                        <!-- Modal Body / Form -->
                        <form @submit.prevent="submitForm">
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-muted">{{ __('Nama Lengkap') }} <span class="text-danger">*</span></label>
                                    <input v-model="form.name" type="text" class="form-control shadow-none py-2" required :placeholder="__('Masukkan nama lengkap...')" style="border-radius: 8px;">
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-muted">{{ __('PIN Mesin / RFID') }} <span class="text-danger">*</span></label>
                                        <input v-model="form.pin" type="text" class="form-control shadow-none py-2" required :placeholder="__('Contoh: 1001')" style="border-radius: 8px;" :disabled="isEditMode">
                                        <div class="form-text x-small">{{ __('Harus berupa angka/PIN sidik jari unik untuk pemetaan mesin ADMS.') }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small text-muted">{{ __('Departemen / Kelas') }}</label>
                                        <input v-model="form.department" type="text" class="form-control shadow-none py-2" :placeholder="__('Contoh: IT, HR, Kelas X')" style="border-radius: 8px;">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-muted">{{ __('Nomor WhatsApp') }} <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light" style="border-top-left-radius: 8px; border-bottom-left-radius: 8px; color: #475569;">+62</span>
                                        <input v-model="form.phone" type="text" class="form-control shadow-none py-2" required :placeholder="__('81234567890')" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                    </div>
                                    <div class="form-text x-small">{{ __('Nomor telepon WA untuk menerima pengiriman log/notifikasi absensi otomatis.') }}</div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-muted">{{ __('Alamat Email') }}</label>
                                    <input v-model="form.email" type="email" class="form-control shadow-none py-2" :placeholder="__('Contoh: employee@domain.com')" style="border-radius: 8px;">
                                </div>

                                <div class="mb-2" v-if="isEditMode">
                                    <label class="form-label fw-semibold small text-muted">{{ __('Status Keaktifan') }}</label>
                                    <div class="form-check form-switch py-1">
                                        <input v-model="form.active" class="form-check-input shadow-none" type="checkbox" id="activeSwitch" style="cursor: pointer; width: 44px; height: 22px;">
                                        <label class="form-check-label ms-2" for="activeSwitch" style="line-height: 22px;">
                                            {{ form.active ? __('Aktif') : __('Nonaktif') }}
                                        </label>
                                    </div>
                                </div>

                                <!-- Custom Salary Components -->
                                <hr class="my-4 text-muted">
                                <h6 class="fw-bold mb-3" style="color: #1e293b;"><i class="fas fa-file-invoice-dollar text-primary me-2"></i>{{ __('Komponen Gaji Kustom') }}</h6>
                                <p class="small text-muted mb-3">{{ __('Tambahkan tunjangan, cicilan, atau potongan lain secara spesifik untuk karyawan ini (akan muncul di slip gaji).') }}</p>
                                
                                <div v-for="(comp, cIndex) in form.custom_salary_components" :key="cIndex" class="d-flex gap-2 mb-2 align-items-center bg-light p-2 rounded border">
                                    <select v-model="comp.type" class="form-select form-select-sm" style="width: 140px;">
                                        <option value="earning">{{ __('Pendapatan (+)') }}</option>
                                        <option value="deduction">{{ __('Potongan (-)') }}</option>
                                    </select>
                                    <input v-model="comp.name" type="text" class="form-control form-control-sm" :placeholder="__('Contoh: Tunjangan, Cicilan, dll')" required>
                                    <div class="input-group input-group-sm" style="width: 160px;">
                                        <span class="input-group-text">Rp</span>
                                        <input v-model="comp.amount" type="number" class="form-control" required min="0">
                                    </div>
                                    <button type="button" @click="removeCustomComponent(cIndex)" class="btn btn-sm btn-outline-danger border-0">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <div class="d-flex gap-2 mt-3">
                                    <button type="button" @click="addCustomComponent('earning')" class="btn btn-sm btn-light border text-primary">
                                        <i class="fas fa-plus me-1"></i> {{ __('Pendapatan') }}
                                    </button>
                                    <button type="button" @click="addCustomComponent('deduction')" class="btn btn-sm btn-light border text-danger">
                                        <i class="fas fa-plus me-1"></i> {{ __('Potongan') }}
                                    </button>
                                </div>

                            </div>
                            
                            <!-- Modal Footer -->
                            <div class="modal-footer px-4 py-3 bg-light border-0 d-flex gap-2">
                                <button type="button" class="btn btn-light px-4 py-2 border flex-grow-1" data-bs-dismiss="modal" style="border-radius: 8px;">{{ __('Batal') }}</button>
                                <button type="submit" class="btn btn-primary px-4 py-2 flex-grow-1" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border: 0; border-radius: 8px;" :disabled="form.processing">
                                    <span v-if="form.processing" class="spinner-border spinner-border-sm me-1"></span>
                                    {{ __('Simpan Data') }}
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

export default {
    props: {
        employees: Array,
    },
    data() {
        return {
            searchQuery: '',
            selectedDepartment: '',
            isEditMode: false,
            editId: null,
            modalInstance: null,
            form: useForm({
                name: '',
                phone: '',
                email: '',
                pin: '',
                department: '',
                active: true,
                custom_salary_components: [],
            })
        };
    },
    computed: {
        departments() {
            const depts = this.employees
                .map(emp => emp.department)
                .filter(dept => dept !== null && dept !== '');
            return [...new Set(depts)].sort();
        },
        filteredEmployees() {
            return this.employees.filter(emp => {
                const searchLower = this.searchQuery.toLowerCase();
                const matchesSearch = 
                    emp.name.toLowerCase().includes(searchLower) ||
                    emp.pin.toString().includes(searchLower) ||
                    (emp.department && emp.department.toLowerCase().includes(searchLower)) ||
                    emp.phone.includes(searchLower) ||
                    (emp.email && emp.email.toLowerCase().includes(searchLower));
                
                const matchesDept = 
                    this.selectedDepartment === '' || 
                    emp.department === this.selectedDepartment;

                return matchesSearch && matchesDept;
            });
        }
    },
    methods: {
        getInitials(name) {
            if (!name) return '';
            const words = name.split(' ');
            return words.map(w => w[0]).join('').substring(0, 2).toUpperCase();
        },
        openCreateModal() {
            this.isEditMode = false;
            this.editId = null;
            this.form.reset();
            this.modalInstance.show();
        },
        openEditModal(emp) {
            this.isEditMode = true;
            this.editId = emp.id;
            this.form.name = emp.name;
            this.form.phone = emp.phone.startsWith('+62') ? emp.phone.substring(3) : emp.phone.startsWith('62') ? emp.phone.substring(2) : emp.phone;
            this.form.email = emp.email;
            this.form.pin = emp.pin;
            this.form.department = emp.department;
            this.form.active = emp.active === 1 || emp.active === true;
            this.form.custom_salary_components = emp.custom_salary_components || [];
            this.modalInstance.show();
        },
        submitForm() {
            // Clean phone format
            let rawPhone = this.form.phone.trim();
            if (rawPhone.startsWith('0')) {
                rawPhone = rawPhone.substring(1);
            }
            const cleanPhone = '62' + rawPhone;
            
            // Temporary variable for post request
            const postForm = {
                name: this.form.name,
                pin: this.form.pin,
                department: this.form.department,
                phone: cleanPhone,
                email: this.form.email,
                active: this.form.active ? 1 : 0,
                custom_salary_components: this.form.custom_salary_components
            };

            if (this.isEditMode) {
                this.$inertia.put(`/attendance-employees/${this.editId}`, postForm, {
                    onSuccess: () => {
                        this.modalInstance.hide();
                        Swal.fire({
                            icon: 'success',
                            title: this.__('Berhasil!'),
                            text: this.__('Informasi karyawan berhasil diperbarui.'),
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
                this.$inertia.post('/attendance-employees', postForm, {
                    onSuccess: () => {
                        this.modalInstance.hide();
                        Swal.fire({
                            icon: 'success',
                            title: this.__('Berhasil!'),
                            text: this.__('Karyawan baru berhasil ditambahkan.'),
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
        deleteEmployee(emp) {
            Swal.fire({
                title: this.__('Apakah Anda yakin?'),
                text: this.__('Data karyawan') + ` "${emp.name}" ` + this.__('akan dihapus permanen dan perintah hapus user akan dikirimkan ke mesin ADMS!'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: this.__('Ya, Hapus!'),
                cancelButtonText: this.__('Batal')
            }).then((result) => {
                if (result.isConfirmed) {
                    this.$inertia.delete(`/attendance-employees/${emp.id}`, {
                        onSuccess: () => {
                            Swal.fire({
                                icon: 'success',
                                title: this.__('Terhapus!'),
                                text: this.__('Karyawan berhasil dihapus.'),
                                timer: 1500,
                                showConfirmButton: false
                            });
                        }
                    });
                }
            });
        },
        addCustomComponent(type) {
            this.form.custom_salary_components.push({
                type: type,
                name: '',
                amount: 0
            });
        },
        removeCustomComponent(index) {
            this.form.custom_salary_components.splice(index, 1);
        }
    },
    mounted() {
        const bootstrap = window.bootstrap;
        if (bootstrap && this.$refs.modalRef) {
            this.modalInstance = new bootstrap.Modal(this.$refs.modalRef);
        }
    }
};
</script>

<style scoped>
.btn-icon {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
}
.x-small {
    font-size: 10px;
}
</style>
