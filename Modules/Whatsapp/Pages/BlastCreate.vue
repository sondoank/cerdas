<template>
    <MainLayout></MainLayout>
    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <div class="spinner"></div>
    </div>
    <div v-else class="page-wrapper" style="background:#f1f5f9; min-height:100vh; padding: 40px 16px;">
        <div class="content container-fluid d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 120px);">
            <div class="w-100" style="max-width: 900px; margin: 0 auto;">
                
                <!-- Flash Notification Banner -->
                <div v-if="$page.props.flash.success" class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4 px-4 py-3" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-check-circle text-success" style="font-size:1.15rem;"></i>
                        <div class="fw-semibold">{{ $page.props.flash.success }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <div v-if="$page.props.flash.error" class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4 px-4 py-3" role="alert">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-exclamation-circle text-danger" style="font-size:1.15rem;"></i>
                        <div class="fw-semibold">{{ $page.props.flash.error }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

                <!-- FLOATING PREMIUM MODAL-STYLE CARD -->
                <div class="card border-0 shadow-lg" style="border-radius:20px; overflow:hidden; background:#ffffff; box-shadow:0 15px 35px rgba(30,27,75,0.12) !important;">
                    
                    <!-- MODAL HEADER gradasi Navy/Indigo -->
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 px-4 py-3" 
                         style="background:linear-gradient(135deg, #1e1b4b 0%, #312e81 100%); border-bottom:1px solid rgba(255,255,255,0.08);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                 style="width:40px; height:40px; background:rgba(255,255,255,0.15); flex-shrink:0;">
                                 <i class="fas fa-paper-plane" style="color:#c7d2fe; font-size:1.1rem;"></i>
                            </div>
                            <div>
                                <h4 class="mb-0 fw-bold text-white" style="font-size:1.2rem;">{{ __('Buat Pesan Massal') }}</h4>
                                <p class="mb-0 text-white-50 small" style="font-size:0.78rem;">{{ __('Kirim pesan blast terprogram dengan personalisasi') }}</p>
                            </div>
                        </div>
                        <div>
                            <Link :href="`/crm/blast`" class="btn btn-sm fw-semibold d-flex align-items-center gap-2 px-3 py-2"
                                  style="background:rgba(255,255,255,0.12); color:#ffffff; border:1px solid rgba(255,255,255,0.2); border-radius:10px; font-size:0.8rem;">
                                <i class="fa fa-arrow-left"></i> {{ __('Kembali') }}
                            </Link>
                        </div>
                    </div>

                    <!-- MODAL BODY -->
                    <form @submit.prevent="submitForm">
                        <div class="card-body px-4 py-4" style="background:#f8fafc;">
                            <div class="row g-3">
                                
                                <!-- Kolom Kiri: Device Select -->
                                <div class="col-md-4">
                                    <div class="form-group h-100 d-flex flex-column">
                                        <label for="device" class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">
                                            {{ __('Device') }}
                                            <span v-if="form.sending_mode === 'mobile'" class="badge bg-soft-info text-info ms-2" style="font-size:0.7rem;">
                                                {{ __('Opsional untuk Mobile') }}
                                            </span>
                                        </label>
                                        <select
                                            v-model="form.device"
                                            class="form-select border-0 shadow-sm flex-grow-1"
                                            :style="{ color: form.device === '' ? '#94a3b8' : '#334155' }"
                                            style="border-radius:12px; border:1px solid #cbd5e1; background:#ffffff; padding:10px; font-size:0.88rem;"
                                            id="device"
                                            :required="form.sending_mode === 'cloud'"
                                        >
                                            <option value="" disabled selected>{{ __('Pilih Device') }}</option>
                                            <option
                                                v-for="device in devices"
                                                :key="device.id"
                                                :value="device.id"
                                            >
                                                {{ device.phone }} {{ device.name }}
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Kolom Tengah: Metode & Jalur Pengiriman -->
                                <div class="col-md-4">
                                    <div class="form-group d-flex flex-column h-100 justify-content-between">
                                        <div class="w-100 mb-3">
                                            <label for="metode" class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ __('Metode Input') }}</label>
                                            <select
                                                v-model="form.metode"
                                                class="form-select border-0 shadow-sm"
                                                :style="{ color: form.metode === '' ? '#94a3b8' : '#334155' }"
                                                style="border-radius:12px; border:1px solid #cbd5e1; background:#ffffff; padding:10px 14px; font-size:0.88rem;"
                                                id="metode"
                                                required
                                            >
                                                <option value="" disabled selected>{{ __('Pilih Metode') }}</option>
                                                <option value="Manual">{{ __('Manual') }}</option>
                                                <option value="Excel">{{ __('Excel') }}</option>
                                                <option value="Kontak" v-if="form.sending_mode !== 'mobile'">{{ labels.metodeKontak }}</option>
                                            </select>
                                        </div>

                                        <div class="w-100">
                                            <label for="sending_mode" class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ __('Jalur Pengiriman') }}</label>
                                            <select
                                                v-model="form.sending_mode"
                                                class="form-select border-0 shadow-sm"
                                                style="border-radius:12px; border:1px solid #cbd5e1; background:#ffffff; padding:10px 14px; font-size:0.88rem;"
                                                id="sending_mode"
                                                required
                                            >
                                                <option value="cloud">{{ __('Cloud API (Cepat & Praktis)') }}</option>
                                                <option value="mobile">{{ __('Mobile Agent (Paling Aman)') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Kolom Kanan: Input Berdasarkan Metode -->
                                <div class="col-md-4 d-flex flex-column justify-content-end">
                                    <!-- Metode Excel -->
                                    <div v-if="form.metode == 'Excel'" class="form-group">
                                        <label for="file" class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ __('Upload File Excel') }}</label>
                                        <input
                                            type="file"
                                            @change="handleFileUpload"
                                            accept=".xlsx,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel"
                                            class="form-control border-0 shadow-sm mb-2"
                                            style="border-radius:12px; border:1px solid #cbd5e1; background:#ffffff; padding:8px 12px; font-size:0.88rem;"
                                            id="file"
                                        />
                                        <a href="/File_Kirim_Upload.xlsx" download class="small fw-bold text-primary" style="text-decoration:none;">
                                            <i class="fa fa-download me-1"></i>{{ __('Unduh Contoh Excel') }}
                                        </a>
                                    </div>

                                    <!-- Metode Manual -->
                                    <div v-if="form.metode == 'Manual'" class="form-group">
                                        <label for="nomor" class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ __('Nomor Penerima') }}</label>
                                        <input
                                            type="text"
                                            v-model="form.nomor"
                                            :placeholder="__('Contoh: 62812345678')"
                                            class="form-control border-0 shadow-sm"
                                            style="border-radius:12px; border:1px solid #cbd5e1; background:#ffffff; padding:10px 14px; font-size:0.88rem;"
                                            id="nomor"
                                        />
                                    </div>

                                    <!-- Metode Kontak -->
                                    <div v-if="form.metode == 'Kontak'" class="form-group">
                                        <label for="category" class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ labels.categoryLabel }}</label>
                                        <select
                                            class="form-select border-0 shadow-sm"
                                            :style="{ color: form.category === '' ? '#94a3b8' : '#334155' }"
                                            style="border-radius:12px; border:1px solid #cbd5e1; background:#ffffff; padding:10px 14px; font-size:0.88rem;"
                                            v-model="form.category"
                                            id="category"
                                            required
                                        >
                                            <option selected disabled value="">{{ __('Pilih Kategori') }}</option>
                                            <option
                                                v-for="item in category"
                                                :value="item.category"
                                                :key="item.category"
                                            >
                                                {{ item.category }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Filter Tambahan Kontak (Agama, Provinsi, Kabupaten, Kecamatan) -->
                            <div class="row g-3 mt-1" v-if="form.metode == 'Kontak'">
                                <div class="col-md-3 col-6">
                                    <div class="form-group">
                                        <label for="agama" class="form-label fw-bold text-secondary mb-1" style="font-size:0.8rem;">{{ __('Agama') }}</label>
                                        <select
                                            v-model="form.agama"
                                            id="agama"
                                            class="form-select border-0 shadow-sm"
                                            :style="{ color: form.agama === '' ? '#94a3b8' : '#334155' }"
                                            style="border-radius:10px; border:1px solid #cbd5e1; font-size:0.85rem;"
                                        >
                                            <option value="" selected>{{ __('Semua') }}</option>
                                            <option v-for="item in agama" :value="item.agama" :key="item.agama">{{ item.agama }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="form-group">
                                        <label for="jenis_kelamin" class="form-label fw-bold text-secondary mb-1" style="font-size:0.8rem;">{{ __('Jenis Kelamin') }}</label>
                                        <select
                                            v-model="form.jenis_kelamin"
                                            id="jenis_kelamin"
                                            class="form-select border-0 shadow-sm"
                                            :style="{ color: form.jenis_kelamin === '' ? '#94a3b8' : '#334155' }"
                                            style="border-radius:10px; border:1px solid #cbd5e1; font-size:0.85rem;"
                                        >
                                            <option value="" selected>{{ __('Semua') }}</option>
                                            <option v-for="item in jenisKelamin" :value="item.jenis_kelamin" :key="item.jenis_kelamin">{{ item.jenis_kelamin }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="form-group">
                                        <label for="pekerjaan" class="form-label fw-bold text-secondary mb-1" style="font-size:0.8rem;">{{ __('Pekerjaan') }}</label>
                                        <select
                                            v-model="form.pekerjaan"
                                            id="pekerjaan"
                                            class="form-select border-0 shadow-sm"
                                            :style="{ color: form.pekerjaan === '' ? '#94a3b8' : '#334155' }"
                                            style="border-radius:10px; border:1px solid #cbd5e1; font-size:0.85rem;"
                                        >
                                            <option value="" selected>{{ __('Semua') }}</option>
                                            <option v-for="item in formPekerjaan" :value="item.pekerjaan" :key="item.pekerjaan">{{ item.pekerjaan }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="form-group">
                                        <label for="provinsi" class="form-label fw-bold text-secondary mb-1" style="font-size:0.8rem;">{{ __('Provinsi') }}</label>
                                        <select
                                            v-model="form.provinsi"
                                            class="form-select border-0 shadow-sm"
                                            :style="{ color: form.provinsi === '' ? '#94a3b8' : '#334155' }"
                                            style="border-radius:10px; border:1px solid #cbd5e1; font-size:0.85rem;"
                                        >
                                            <option value="" selected>{{ __('Semua') }}</option>
                                            <option v-for="item in props.provinsi" :value="item.id" :key="item.name">{{ item.name }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 col-6">
                                    <div class="form-group">
                                        <label for="kabupaten" class="form-label fw-bold text-secondary mb-1" style="font-size:0.8rem;">{{ __('Kabupaten') }}</label>
                                        <select
                                            v-model="form.kabupaten"
                                            class="form-select border-0 shadow-sm"
                                            :style="{ color: form.kabupaten === '' ? '#94a3b8' : '#334155' }"
                                            style="border-radius:10px; border:1px solid #cbd5e1; font-size:0.85rem;"
                                        >
                                            <option value="" selected>{{ __('Semua') }}</option>
                                            <option v-for="item in filteredKabupaten" :value="item.id" :key="item.id">{{ item.full_name }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 col-6">
                                    <div class="form-group">
                                        <label for="kecamatan" class="form-label fw-bold text-secondary mb-1" style="font-size:0.8rem;">{{ __('Kecamatan') }}</label>
                                        <select
                                            v-model="form.kecamatan"
                                            class="form-select border-0 shadow-sm"
                                            :style="{ color: form.kecamatan === '' ? '#94a3b8' : '#334155' }"
                                            style="border-radius:10px; border:1px solid #cbd5e1; font-size:0.85rem;"
                                        >
                                            <option value="" selected>{{ __('Semua') }}</option>
                                            <option v-for="item in filteredKecamatan" :value="item.id" :key="item.id">{{ item.name }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Lampiran Gambar & Tanggal -->
                            <div class="row g-3 mt-1">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="image" class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ __('File Lampiran (Opsional)') }}</label>
                                        <input
                                            type="file"
                                            @change="imageUpload"
                                            class="form-control border-0 shadow-sm"
                                            style="border-radius:12px; border:1px solid #cbd5e1; background:#ffffff; padding:8px 12px; font-size:0.88rem;"
                                            id="image"
                                            accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt"
                                        />
                                    </div>
                                </div>
                                <div class="col-md-3 col-6" v-if="form.category == 'response'">
                                    <div class="form-group">
                                        <label class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ __('Mulai Tanggal') }}</label>
                                        <input
                                            v-model="form.dari_tgl"
                                            class="form-control border-0 shadow-sm"
                                            style="border-radius:12px; border:1px solid #cbd5e1; font-size:0.88rem;"
                                            type="date"
                                        />
                                    </div>
                                </div>
                                <div class="col-md-3 col-6" v-if="form.category == 'response'">
                                    <div class="form-group">
                                        <label class="form-label fw-bold text-secondary mb-2" style="font-size:0.85rem;">{{ __('Sampai Tanggal') }}</label>
                                        <input
                                            v-model="form.ke_tgl"
                                            class="form-control border-0 shadow-sm"
                                            style="border-radius:12px; border:1px solid #cbd5e1; font-size:0.88rem;"
                                            type="date"
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Konten Pesan Textarea -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <label for="message" class="form-label fw-bold text-secondary mb-0" style="font-size:0.95rem;">
                                                <i class="far fa-edit text-primary me-1"></i>{{ __('Pesan') }}
                                            </label>
                                            <TemplateSelector @selected="onTemplateSelected" />
                                        </div>
                                        <textarea
                                            ref="messageInput"
                                            class="form-control border-0 shadow-sm"
                                            style="border-radius:12px; border:1px solid #cbd5e1; background:#ffffff; padding:14px; min-height:220px; font-size:0.92rem; line-height:1.5; resize:vertical;"
                                            v-model="form.message"
                                            :placeholder="__('Tulis isi pesan Anda di sini...')"
                                            required
                                            rows="12"
                                            id="message"
                                        ></textarea>
                                        <p class="small text-muted mt-2 mb-2" v-if="form.category == 'response'">
                                            {{ __('Kategori response terkadang belum memiliki data') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Spintax Badges -->
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <h6 class="fw-bold text-secondary mb-2" style="font-size:0.8rem; letter-spacing:0.05em; text-transform:uppercase;">
                                        {{ __('Sisipkan Tag Personalisasi') }}
                                    </h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button" @click="addText('[name]')" class="btn btn-sm shadow-sm" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff;">+ {{ __('Nama') }}</button>
                                        <button type="button" @click="addText('[phone]')" class="btn btn-sm shadow-sm" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff;">+ {{ __('Nomor') }}</button>
                                        <button type="button" @click="addText('[kota]')" class="btn btn-sm shadow-sm" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff;">+ {{ __('Kota') }}</button>
                                        <button type="button" @click="addText('[provinsi]')" class="btn btn-sm shadow-sm" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff;">+ {{ __('Provinsi') }}</button>
                                        <button type="button" @click="addText('[kecamatan]')" class="btn btn-sm shadow-sm" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff;">+ {{ __('Kecamatan') }}</button>
                                        <button type="button" @click="addText('[salam]')" class="btn btn-sm shadow-sm" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff;">+ {{ __('Salam Waktu') }}</button>
                                        <button type="button" @click="addText(labels.spintaxPekerjaanTag)" class="btn btn-sm shadow-sm" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff;">+ {{ __('Pekerjaan') }}</button>
                                        <button type="button" @click="addText('[agama]')" class="btn btn-sm shadow-sm" style="border-radius:30px; font-size:0.75rem; font-weight:600; padding:5px 12px; border:1px solid #c7d2fe; color:#4338ca; background:#f5f3ff;">+ {{ __('Agama') }}</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Interval Settings (v-if != Manual && sending_mode != mobile) -->
                            <div v-if="form.metode != 'Manual' && form.sending_mode !== 'mobile'" class="mt-4 pt-3 border-top" style="border-color:#e2e8f0 !important;">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <h5 class="fw-bold text-dark mb-2" style="font-size:0.95rem;">
                                            <i class="fas fa-hourglass-half text-warning me-1"></i>{{ __('Interval Antar Pesan') }}
                                        </h5>
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <div class="input-group shadow-sm" style="border-radius:10px; overflow:hidden;">
                                                    <input type="number" class="form-control border-0" style="padding:10px; font-size:0.88rem;" v-model="form.min" id="min" />
                                                    <span class="input-group-text border-0 bg-white small text-muted">{{ __('min (detik)') }}</span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="input-group shadow-sm" style="border-radius:10px; overflow:hidden;">
                                                    <input type="number" class="form-control border-0" style="padding:10px; font-size:0.88rem;" v-model="form.max" id="max" />
                                                    <span class="input-group-text border-0 bg-white small text-muted">{{ __('max (detik)') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <h5 class="fw-bold text-dark mb-2" style="font-size:0.95rem;">
                                            <i class="fas fa-pause-circle text-danger me-1"></i>{{ __('Jeda Istirahat Blast') }}
                                        </h5>
                                        <div class="row g-2">
                                            <div class="col-6">
                                                <div class="input-group shadow-sm" style="border-radius:10px; overflow:hidden;">
                                                    <input type="number" class="form-control border-0" style="padding:10px; font-size:0.88rem;" v-model="form.jumlah_pesan" id="jumlah_pesan" />
                                                    <span class="input-group-text border-0 bg-white small text-muted">{{ __('pesan') }}</span>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="input-group shadow-sm" style="border-radius:10px; overflow:hidden;">
                                                    <input type="number" class="form-control border-0" style="padding:10px; font-size:0.88rem;" v-model="form.jeda" id="jeda" />
                                                    <span class="input-group-text border-0 bg-white small text-muted">{{ __('detik') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Info untuk Mobile Agent -->
                            <div v-if="form.metode != 'Manual' && form.sending_mode === 'mobile'" class="mt-4 pt-3 border-top" style="border-color:#e2e8f0 !important;">
                                <div class="alert alert-info border-0 bg-soft-info rounded-3 mb-0">
                                    <div class="d-flex align-items-start">
                                        <i class="fas fa-mobile-alt mt-1 me-2 text-info"></i>
                                        <div>
                                            <strong class="small">{{ __('Mode Mobile Agent') }}</strong>
                                            <p class="small mb-0 mt-1">{{ __('Interval dan jeda istirahat dikelola langsung oleh aplikasi Mobile Agent di HP Anda. Anda tidak perlu mengatur pengaturan tersebut di sini.') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Footer Buttons inside Floating Card -->
                            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top" style="border-color:#e2e8f0 !important;">
                                <Link :href="`/crm/blast`" class="btn fw-semibold"
                                      style="background:#6b7280; color:#fff; border:none; border-radius:12px; box-shadow:0 4px 14px rgba(107,114,128,0.25); padding:10px 24px;">
                                    {{ __('Batal') }}
                                </Link>
                                <button type="submit" class="btn fw-semibold"
                                        style="background:#6366f1; color:#fff; border:none; border-radius:12px; box-shadow:0 4px 14px rgba(99,102,241,0.4); padding:10px 28px;">
                                    <i class="fa fa-paper-plane me-1"></i> {{ form.sending_mode === 'mobile' ? __('Simpan Pesan') : __('Simpan Draft Pesan') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Premium Guide Section (Floating Style) -->
                <div class="card bg-white shadow-lg border-0 rounded-4 mt-4" style="box-shadow:0 10px 30px rgba(30,27,75,0.08) !important;">
                    <div class="card-header bg-light border-0 pt-4 pb-2 px-4">
                        <h5 class="card-title text-primary fw-bold mb-0">
                            <i class="fas fa-magic me-2"></i>{{ __('Tips Membuat Pesan Blast yang Aman & Efektif') }}
                        </h5>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <p class="text-muted mb-4" style="font-size:0.88rem;">{{ labels.introDesc }}</p>
                        
                        <div class="row g-3">
                            <div class="col-lg-4">
                                <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                    <div class="flex-shrink-0 me-3 text-warning">
                                        <i class="fas fa-random fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1" style="font-size:0.9rem;">{{ __('Selalu Pakai Spintax') }}</h6>
                                        <p class="small text-secondary mb-0" style="font-size:0.75rem;" v-html="__('Variasikan kata pembuka atau isi pesan. Contoh: &lt;code&gt;{Halo|Hai|Selamat pagi}&lt;/code&gt;.')"></p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                    <div class="flex-shrink-0 me-3 text-primary">
                                        <i class="fas fa-user-tag fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1" style="font-size:0.9rem;">{{ __('Gunakan Tag [nama]') }}</h6>
                                        <p class="small text-secondary mb-0" style="font-size:0.75rem;">{{ __('Pesan yang menyebutkan nama asli terasa lebih personal dan dihargai oleh penerima.') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                    <div class="flex-shrink-0 me-3 text-success">
                                        <i class="fas fa-hourglass-half fa-2x"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1" style="font-size:0.9rem;">{{ __('Atur Jeda yang Manusiawi') }}</h6>
                                        <p class="small text-secondary mb-0" style="font-size:0.75rem;" v-html="__('Kami menyarankan jeda &lt;strong&gt;10-30 detik&lt;/strong&gt; antar pesan demi meniru perilaku manusia.')"></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning mt-4 mb-0 border-0 bg-soft-warning rounded-3 px-4 py-3">
                            <div class="d-flex">
                                <i class="fas fa-exclamation-triangle mt-1 me-3 text-warning" style="font-size:1.1rem;"></i>
                                <div>
                                    <h6 class="fw-bold mb-1 small text-warning-emphasis">{{ __('Peringatan Anti-Banned') }}</h6>
                                    <p class="small mb-0 text-warning-emphasis" style="font-size:0.78rem;" v-html="__('Gunakan fitur &lt;strong&gt;Jeda Istirahat Blast&lt;/strong&gt; untuk memberikan jeda aman bagi akun WhatsApp Anda agar terhindar dari pemblokiran.')"></p>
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
import { ref, onMounted, computed, watch, nextTick } from "vue";
import { Link, useForm, usePage } from "@inertiajs/vue3";
import { Inertia } from "@inertiajs/inertia";
import MainLayout from "@/Layouts/MainLayout.vue";
import TemplateSelector from "./Components/TemplateSelector.vue";
import axios from "axios";

const __ = window.__ || ((key) => key);

const isLoading = ref(false);

const systemMode = ref(localStorage.getItem('attendance_system_mode') || 'corporate');

const labels = computed(() => {
    const mode = systemMode.value || 'corporate';
    if (mode === 'school') {
        return {
            metodeKontak: __('Siswa / Wali Murid'),
            categoryLabel: __('Kelas / Angkatan'),
            objectName: __('Siswa / Wali'),
            spintaxPekerjaan: __('Kelas'),
            spintaxPekerjaanTag: '[kelas]',
            introDesc: __('Gunakan fitur personalisasi agar pesan pengumuman sekolah tidak dianggap spam oleh WhatsApp dan lebih dihargai oleh wali murid atau siswa.'),
            guideName: __('Nama Siswa / Wali'),
            guideTag: '[nama]'
        };
    } else if (mode === 'healthcare') {
        return {
            metodeKontak: __('Pasien / Rekam Medis'),
            categoryLabel: __('Keluhan / Poli'),
            objectName: __('Pasien'),
            spintaxPekerjaan: __('Keluhan/Poli'),
            spintaxPekerjaanTag: '[keluhan]',
            introDesc: __('Gunakan fitur personalisasi agar pesan pengingat jadwal tidak dianggap spam oleh WhatsApp dan lebih dihargai oleh pasien Anda.'),
            guideName: __('Nama Pasien'),
            guideTag: '[nama]'
        };
    } else if (mode === 'community') {
        return {
            metodeKontak: __('Anggota / Jemaah'),
            categoryLabel: __('Divisi / Komisi'),
            objectName: __('Anggota'),
            spintaxPekerjaan: __('Grup/Divisi'),
            spintaxPekerjaanTag: '[divisi]',
            introDesc: __('Gunakan fitur personalisasi agar pesan undangan kegiatan tidak dianggap spam oleh WhatsApp dan lebih dihargai oleh anggota.'),
            guideName: __('Nama Anggota'),
            guideTag: '[nama]'
        };
    } else if (mode === 'hospitality') {
        return {
            metodeKontak: __('Tamu / Penyewa Kamar'),
            categoryLabel: __('Kamar / Blok'),
            objectName: __('Tamu / Penyewa'),
            spintaxPekerjaan: __('Nomor Kamar'),
            spintaxPekerjaanTag: '[kamar]',
            introDesc: __('Gunakan fitur personalisasi agar pesan tagihan bulanan tidak dianggap spam oleh WhatsApp dan lebih direspon oleh penyewa kamar.'),
            guideName: __('Nama Tamu / Penyewa'),
            guideTag: '[nama]'
        };
    } else if (mode === 'automotive') {
        return {
            metodeKontak: __('Pelanggan Bengkel'),
            categoryLabel: __('Tipe Kendaraan'),
            objectName: __('Pelanggan Bengkel'),
            spintaxPekerjaan: __('Plat Kendaraan'),
            spintaxPekerjaanTag: '[plat_nomor]',
            introDesc: __('Gunakan fitur personalisasi agar pesan pengingat servis berkala tidak dianggap spam oleh WhatsApp dan lebih dihargai oleh pelanggan bengkel.'),
            guideName: __('Nama Pelanggan'),
            guideTag: '[nama]'
        };
    } else if (mode === 'wellness') {
        return {
            metodeKontak: __('Member / Pelanggan'),
            categoryLabel: __('Membership / Paket'),
            objectName: __('Member / Pelanggan'),
            spintaxPekerjaan: __('Paket Layanan'),
            spintaxPekerjaanTag: '[paket]',
            introDesc: __('Gunakan fitur personalisasi agar pesan promo kecantikan tidak dianggap spam oleh WhatsApp dan lebih disukai oleh member Anda.'),
            guideName: __('Nama Member'),
            guideTag: '[nama]'
        };
    } else { // corporate (default)
        return {
            metodeKontak: __('Kontak Pelanggan'),
            categoryLabel: __('Kategori / Tag'),
            objectName: __('Pelanggan / Pembeli'),
            spintaxPekerjaan: __('Pekerjaan'),
            spintaxPekerjaanTag: '[pekerjaan]',
            introDesc: __('Gunakan fitur personalisasi agar pesan promosi tidak dianggap spam oleh WhatsApp dan lebih dihargai oleh pelanggan Anda.'),
            guideName: __('Nama Pelanggan'),
            guideTag: '[nama]'
        };
    }
});

function onTemplateSelected(content) {
    addText(content);
}

onMounted(() => {
    Inertia.on("start", () => {
        isLoading.value = true;
    });
    Inertia.on("finish", () => {
        isLoading.value = false;
    });
});

const props = defineProps({
    devices: {
        type: Array,
        default: () => [],
    },
    category: {
        type: Array,
        default: () => [],
    },
    jenisKelamin: {
        type: Array,
        default: () => [],
    },
    agama: {
        type: Array,
        default: () => [],
    },
    formPekerjaan: {
        type: Array,
        default: () => [],
    },
    provinsi: {
        type: Array,
        default: [],
    },
});

const form = useForm({
    category: props.category.category || "",
    file: null,
    image: "",
    message: "",
    min: 30,
    max: 60,
    device: "",
    metode: "",
    nomor: "",
    dari_tgl: "",
    ke_tgl: "",
    jeda: 120,
    jumlah_pesan: 10,
    agama: props.agama.agama || "",
    jenis_kelamin: props.jenisKelamin.jenis_kelamin || "",
    pekerjaan: props.formPekerjaan.pekerjaan || "",
    provinsi: "",
    kabupaten: "",
    kecamatan: "",
    sending_mode: "cloud",
});

const kabupatenList = ref([]);
const kecamatanList = ref([]);

const filteredKabupaten = computed(() => {
    return kabupatenList.value;
});

const filteredKecamatan = computed(() => {
    return kecamatanList.value;
});

watch(
    () => form.provinsi,
    (newValue) => {
        form.kabupaten = "";
        form.kecamatan = "";
        kabupatenList.value = [];
        kecamatanList.value = [];
        if (newValue) {
            axios.get('/api/kabupaten', { params: { province_id: newValue } })
                .then(res => { kabupatenList.value = res.data; })
                .catch(() => { kabupatenList.value = []; });
        }
    }
);

watch(
    () => form.kabupaten,
    (newValue) => {
        form.kecamatan = "";
        kecamatanList.value = [];
        if (newValue) {
            axios.get('/api/kecamatan', { params: { regency_id: newValue } })
                .then(res => { kecamatanList.value = res.data; })
                .catch(() => { kecamatanList.value = []; });
        }
    }
);

watch(
    () => form.sending_mode,
    () => {
        form.device = "";
        form.metode = "";
        form.category = "";
        form.nomor = "";
        form.provinsi = "";
        form.kabupaten = "";
        form.kecamatan = "";
        form.agama = "";
        form.jenis_kelamin = "";
        form.pekerjaan = "";
    }
);

const handleFileUpload = (e) => {
    const file = e.target.files[0];
    const validTypes = [
        "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
        "application/vnd.ms-excel",
    ];

    if (file && validTypes.includes(file.type)) {
        console.log("Spreadsheet valid:", file);
        form.file = e.target.files[0];
    } else {
        alert(__("Hanya file spreadsheet yang diperbolehkan (.xlsx, .xls)"));
        e.target.value = "";
    }
};

function imageUpload(event) {
    const file = event.target.files[0];
    if (file && file.type.startsWith("image/")) {
        form.image = file;
        console.log("File gambar valid:", file);
    } else {
        alert(__("Hanya file gambar yang diperbolehkan."));
        event.target.value = "";
    }
}

const messageInput = ref(null);

function addText(text) {
    const textarea = messageInput.value;
    if (!textarea) return;

    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;

    const before = form.message.substring(0, start);
    const after = form.message.substring(end);

    form.message = before + text + after;

    nextTick(() => {
        textarea.focus();
        const newPos = start + text.length;
        textarea.setSelectionRange(newPos, newPos);
    });
}

const submitForm = () => {
    form.post("/blast/store", {
        onSuccess: () => {
            Swal.fire({
                title: __("Berhasil!"),
                text: __("Pesan berhasil dibuat"),
                icon: "success",
                confirmButtonText: "OK",
            }).then(() => {
                resetForm();
            });
        },
        onError: (errors) => {
            Swal.fire({
                title: "Error!",
                text: errors.response.data.message,
                icon: "error",
                confirmButtonText: "OK",
            });
        },
    });
};

const resetForm = () => {
    form.file = null;
    form.message = "";
    form.image = null;
    form.min = 5;
    form.max = 10;
    form.device = [];
};
</script>

<style>
.spinner {
    border: 8px solid #eaeaea;
    border-top: 8px solid #0564a3;
    border-radius: 50%;
    width: 50px;
    height: 50px;
    animation: spin 1s linear infinite;
}

th.ant-table-cell {
    text-align: center !important;
}

.ant-select-selector {
    padding: 0px 10px !important;
}

.list-number {
    list-style: decimal;
}
</style>
