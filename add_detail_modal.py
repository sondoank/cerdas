import re

with open('Modules/Attendance/Pages/Index.vue', 'r') as f:
    content = f.read()

modal_template = """
            <!-- EMPLOYEE DETAIL MODAL -->
            <div class="modal fade" id="employeeDetailModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 16px; border: none; overflow: hidden; background: #f8fafc;">
                        <!-- Modal Header -->
                        <div class="modal-header border-bottom-0 py-3 px-4 d-flex justify-content-between align-items-center"
                            style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%);">
                            <h5 class="modal-title text-white fw-bold d-flex align-items-center mb-0" style="font-size: 16px; letter-spacing: 0.2px;">
                                <i class="fas fa-id-card-alt me-2" style="color: #f5c842;"></i>{{ __('Detail Karyawan') }}
                            </h5>
                            <button type="button" class="btn-close btn-close-white opacity-75 hover-opacity-100"
                                data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <!-- Modal Body -->
                        <div class="modal-body p-0" v-if="selectedDetailEmployee">
                            <!-- Header Profile Area -->
                            <div class="bg-white p-4 border-bottom position-relative">
                                <div class="d-flex align-items-center gap-4">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-light border shadow-sm"
                                        style="width: 80px; height: 80px; font-size: 2rem; color: #94a3b8;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <h4 class="fw-bold text-slate-800 mb-1">{{ selectedDetailEmployee.name }}</h4>
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <span class="badge bg-slate-100 text-slate-600 border px-2 py-1"><i class="fas fa-fingerprint me-1"></i>PIN: {{ selectedDetailEmployee.pin || '--' }}</span>
                                            <span class="badge" :class="selectedDetailEmployee.employment_status === 'TETAP' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning-subtle text-warning border border-warning-subtle'" style="padding: 4px 8px; font-size: 11px;">
                                                <i class="fas fa-briefcase me-1"></i>{{ selectedDetailEmployee.employment_status || 'KONTRAK' }}
                                            </span>
                                        </div>
                                        <p class="text-slate-500 mb-0 small">
                                            <i class="fas fa-building me-1"></i>{{ selectedDetailEmployee.department_or_class || '--' }} 
                                            &bull; <i class="fas fa-user-tie ms-1 me-1"></i>{{ selectedDetailEmployee.position || '--' }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Details Grid -->
                            <div class="p-4">
                                <div class="row g-4">
                                    <!-- Kolom Kiri -->
                                    <div class="col-md-6">
                                        <h6 class="fw-bold text-slate-700 mb-3" style="font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Data Pribadi') }}</h6>
                                        
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Nomor Induk Kependudukan (NIK)') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.nik_ktp || '-' }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Nomor Pokok Wajib Pajak (NPWP)') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.npwp || '-' }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Jenis Kelamin') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.gender === 'L' ? __('Laki-laki') : (selectedDetailEmployee.gender === 'P' ? __('Perempuan') : '-') }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Kewarganegaraan') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.nationality || '-' }}</div>
                                        </div>
                                        <div class="mb-0">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Alamat Lengkap') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.address || '-' }}</div>
                                        </div>
                                    </div>

                                    <!-- Kolom Kanan -->
                                    <div class="col-md-6">
                                        <h6 class="fw-bold text-slate-700 mb-3" style="font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('Data Kepegawaian') }}</h6>
                                        
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('NIP / NIK Karyawan') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.employee_id_number || '-' }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Nomor HP Pribadi (WhatsApp)') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.phone || '-' }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Kontak Darurat (Nama / HP)') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.emergency_contact || '-' }} / {{ selectedDetailEmployee.emergency_phone || '-' }}</div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Tanggal Bergabung') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.joined_date || '-' }}</div>
                                        </div>
                                        <div class="mb-0">
                                            <label class="small text-slate-400 d-block mb-1">{{ __('Akhir Kontrak') }}</label>
                                            <div class="fw-medium text-slate-700">{{ selectedDetailEmployee.contract_end_date || '-' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="modal-footer border-top-0 bg-white py-3 px-4">
                            <button type="button" class="btn btn-light fw-medium px-4" data-bs-dismiss="modal" style="border-radius: 8px;">{{ __('Tutup') }}</button>
                        </div>
                    </div>
                </div>
            </div>
"""

insert_idx = content.find('<!-- MODAL 1: ADD/EDIT EMPLOYEE -->')
if insert_idx != -1:
    content = content[:insert_idx] + modal_template + "\n            " + content[insert_idx:]
    with open('Modules/Attendance/Pages/Index.vue', 'w') as f:
        f.write(content)
    print("Modal successfully injected.")
else:
    print("Could not find insertion point!")

