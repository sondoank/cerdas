<template>
  <layout-header></layout-header>
  <layout-sidebar></layout-sidebar>
  <div class="page-wrapper">
    <div class="content container-fluid">
      <CrmTabs current="terjadwal" />
      
      <!-- HERO HEADER -->
      <div class="rounded-4 mb-4 px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
           style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
          <div class="d-flex align-items-center gap-3">
              <div class="rounded-circle d-flex align-items-center justify-content-center"
                   style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                   <i class="fas fa-clock" style="color:#c7d2fe;font-size:1.15rem;"></i>
              </div>
              <div>
                  <h4 class="mb-0 fw-bold text-white">{{ __('Pesan Terjadwal') }}</h4>
              </div>
          </div>
          <div class="d-flex gap-2 flex-wrap align-items-center">
              <button
                  type="button"
                  class="btn btn-sm fw-semibold d-flex align-items-center justify-content-center gap-2 px-3 px-md-4 py-2"
                  style="background:#6366f1;color:#fff;border:none;border-radius:10px;box-shadow:0 4px 14px rgba(99,102,241,0.4);"
                  @click="openCreateModal"
                  :title="__('Buat Baru')"
              >
                  <i class="fa fa-plus"></i> <span class="d-none d-md-inline">{{ __('Buat Baru') }}</span>
              </button>
          </div>
      </div>

      <!-- Table -->
      <div class="row">
        <div class="col-sm-12">
          <div class="card-table border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-4 bg-white">
              <div class="table-responsive">
                <a-input
                  v-model:value="searchTerm"
                  :placeholder="__('Cari pesan terjadwal...')"
                  class="mb-3 col-md-3 search-input"
                  style="height: 40px; border-radius: 8px;"
                />
                <a-table
                  class="stripped table-hover"
                  :columns="columns"
                  :data-source="filteredData"
                  :row-key="'id'"
                  :pagination="{
                    current: currentPage,
                    pageSize: pageSize,
                    total: schedules.length,
                    showSizeChanger: true,
                    showQuickJumper: true,
                  }"
                  @change="handleTableChange"
                >
                  <template #bodyCell="{ column, record, index }">
                    <template class="" v-if="column.key === 'no'">
                      <div class="text-center">{{ index + 1 }}</div>
                    </template>
                    <template v-else-if="column.key === 'sending_mode'">
                      <div class="text-center">
                        <span v-if="record.sending_mode === 'mobile'" class="badge bg-soft-success text-success" style="font-size:0.75rem;">
                            <i class="fas fa-mobile-alt me-1"></i>
                            {{ __('Mobile Agent') }}
                        </span>
                        <span v-else class="badge bg-soft-primary text-primary" style="font-size:0.75rem;">
                            <i class="fas fa-cloud me-1"></i>
                            {{ __('Server Cloud') }}
                        </span>
                      </div>
                    </template>
                    <template v-else-if="column.key === 'status'">
                      <div class="text-center">
                        <a-badge
                          :status="record.status === '1' ? 'success' : 'warning'"
                          :text="record.status === '1' ? __('Selesai') : __('Proses')"
                        >
                        </a-badge>
                      </div>
                    </template>
                    <template v-if="column.key === 'action'">
                      <div class="d-flex justify-content-center align-items-center gap-1">
                        <button
                          class="btn btn-warning btn-sm d-flex align-items-center gap-1"
                          style="border-radius: 8px;"
                          v-if="record.status === '0'"
                          @click="openEditModal(record)"
                        >
                          <i class="fa fa-edit"></i> {{ __('Edit') }}
                        </button>
                        <button
                          class="btn btn-danger btn-sm d-flex align-items-center gap-1"
                          style="border-radius: 8px;"
                          @click="deleteSchedule(record.id)"
                        >
                          <i class="fa fa-trash"></i> {{ __('Hapus') }}
                        </button>
                      </div>
                    </template>
                  </template>
                </a-table>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Panduan Penggunaan Section -->
      <div class="row mt-4 mb-5">
          <div class="col-md-12">
              <div class="card bg-white shadow-sm border-0 rounded-4">
                  <div class="card-header bg-light border-0 pt-4 pb-2 px-4 d-flex justify-content-between align-items-center" style="cursor: pointer;" @click="showGuide = !showGuide">
                      <h4 class="card-title text-primary fw-bold mb-0">
                          <i class="fas fa-calendar-alt me-2"></i>{{ __('Mengenal Pesan Terjadwal') }}
                      </h4>
                      <button class="btn btn-sm btn-outline-secondary border-0 text-muted p-1">
                          <i class="fas" :class="showGuide ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                      </button>
                  </div>
                  <div v-show="showGuide" class="card-body px-4 pb-4">
                      <p class="text-muted mb-4">{{ __('Halaman ini digunakan untuk mengatur pesan yang akan dikirim secara otomatis pada waktu tertentu yang sudah kamu tentukan. Sangat cocok untuk pengingat, ucapan selamat ulang tahun, atau kampanye rutin.') }}</p>
                      
                      <div class="row g-4">
                          <!-- 1. Type Pesan -->
                          <div class="col-lg-4 col-md-6">
                              <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                  <div class="flex-shrink-0 me-3 text-info">
                                      <i class="fas fa-comment-dots fa-2x"></i>
                                  </div>
                                  <div>
                                      <h6 class="fw-bold text-dark mb-1">{{ __('Tipe Pesan') }}</h6>
                                      <p class="small text-secondary mb-0">{{ __('Kamu bisa memilih mengirim') }} <strong>{{ __('Teks Biasa') }}</strong> {{ __('atau') }} <strong>{{ __('Media (Gambar/Dokumen)') }}</strong> {{ __('sesuai kebutuhan target kamu.') }}</p>
                                  </div>
                              </div>
                          </div>

                          <!-- 2. Waktu Eksekusi -->
                          <div class="col-lg-4 col-md-6">
                              <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                   <div class="flex-shrink-0 me-3 text-warning">
                                      <i class="fas fa-history fa-2x"></i>
                                  </div>
                                  <div>
                                      <h6 class="fw-bold text-dark mb-1">{{ __('Jadwal Pengiriman') }}</h6>
                                      <p class="small text-secondary mb-0">{{ __('Sistem akan secara otomatis mengecek jadwal setiap menit dan mengirimkan pesan tepat pada waktu') }} <strong>Run At</strong>.</p>
                                  </div>
                              </div>
                          </div>

                          <!-- 3. Status Selesai -->
                          <div class="col-lg-4 col-md-6">
                              <div class="d-flex align-items-start p-3 border rounded-3 h-100 bg-light-subtle">
                                   <div class="flex-shrink-0 me-3 text-success">
                                      <i class="fas fa-check-double fa-2x"></i>
                                  </div>
                                  <div>
                                      <h6 class="fw-bold text-dark mb-1">{{ __('Status Selesai') }}</h6>
                                      <p class="small text-secondary mb-0">{{ __('Pesan yang sudah berhasil dikirim akan berstatus') }} <strong>{{ __('Selesai') }}</strong>. {{ __('Jika masih') }} <strong>{{ __('Proses') }}</strong>, {{ __('berarti menunggu jadwal tiba.') }}</p>
                                  </div>
                              </div>
                          </div>
                      </div>

                      <div class="alert alert-info mt-4 mb-0 border-0 bg-info-subtle text-info-emphasis rounded-3">
                          <i class="fas fa-lightbulb me-2"></i><strong>{{ __('Tips Penting:') }}</strong> {{ __('Pastikan Device kamu dalam status') }} <strong>ONLINE</strong> {{ __('agar pesan terjadwal bisa terkirim tepat waktu. Jika device offline, sistem akan mencoba mengirim saat device kembali online.') }}
                      </div>
                  </div>
              </div>
          </div>
      </div>
    </div>
  </div>

  <!-- POPUP MODAL CREATE/EDIT -->
  <Teleport to="body">
      <div v-if="isFormModalOpen" class="modal fade show" tabindex="-1" style="display: block; background-color: rgba(0,0,0,0.6); z-index: 1060; overflow-y: auto;" aria-modal="true" role="dialog">
          <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 850px; margin: 30px auto;">
              <div class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden">
                  <!-- Header -->
                  <div class="modal-header border-0 px-4 pt-4 pb-3" style="background:linear-gradient(135deg,#1e1b4b 0%,#16213e 100%)">
                      <div class="d-flex align-items-center gap-3">
                          <div class="rounded-circle d-flex align-items-center justify-content-center"
                               style="width:42px;height:42px;background:rgba(99,102,241,0.15);flex-shrink:0;">
                              <i class="fa fa-clock" style="color:#818cf8;font-size:1.15rem;"></i>
                          </div>
                          <div>
                              <h5 class="modal-title mb-0 text-white fw-bold">{{ isEdit ? __('Edit Pesan Terjadwal') : __('Buat Pesan Terjadwal') }}</h5>
                              <small class="text-secondary">{{ __('Rencanakan kampanye pengiriman pesan otomatis secara berkala') }}</small>
                          </div>
                      </div>
                      <button type="button" class="btn-close btn-close-white" @click="closeFormModal"></button>
                  </div>

                  <form @submit.prevent="submitForm">
                      <!-- Body -->
                      <div class="modal-body px-4 py-4" style="background:#f8fafc; max-height: 70vh; overflow-y: auto;">
                          <div class="row g-3">
                              <!-- Row 1: Jalur, Device, Jam -->
                              <div :class="form.sending_mode === 'cloud' ? 'col-md-3' : 'col-md-6'">
                                  <label for="sending_mode" class="form-label fw-semibold small">{{ __('Jalur Pengiriman') }} <span class="text-danger">*</span></label>
                                  <select v-model="form.sending_mode" class="form-select shadow-sm" id="sending_mode" required style="border-radius:8px;">
                                      <option value="cloud">Server Cloud</option>
                                      <option value="mobile">Mobile Agent</option>
                                  </select>
                              </div>
                              <div class="col-md-6" v-if="form.sending_mode === 'cloud'">
                                  <label for="device" class="form-label fw-semibold small">{{ __('Perangkat') }} <span class="text-danger">*</span></label>
                                  <select v-model="form.device" class="form-select shadow-sm" id="device" :required="form.sending_mode === 'cloud'" style="border-radius:8px;">
                                      <option value="" disabled selected>{{ __('Pilih Device') }}</option>
                                      <option v-for="device in props.devices" :key="device.id" :value="device.id">
                                          {{ device.phone }} - {{ device.name }}
                                      </option>
                                  </select>
                              </div>
                              <div :class="form.sending_mode === 'cloud' ? 'col-md-3 col-6' : 'col-md-6 col-6'">
                                  <label for="jam" class="form-label fw-semibold small">{{ __('Pilih Jam') }} <span class="text-danger">*</span></label>
                                  <select v-model="form.jam" class="form-select shadow-sm" id="jam" required style="border-radius:8px;">
                                      <option selected disabled value="">{{ __('Pilih Jam') }}</option>
                                      <option v-for="jam in jamList" :key="jam" :value="jam">{{ jam }}</option>
                                  </select>
                              </div>

                              <!-- Row 1.5: Kategori Penerima -->
                              <div class="col-md-12 col-6">
                                  <label for="category" class="form-label fw-semibold small">{{ __('Kategori Penerima') }} <span class="text-danger">*</span></label>
                                  <select v-model="form.category" class="form-select shadow-sm" id="category" required style="border-radius:8px;">
                                      <option selected disabled value="">{{ __('Pilih Kategori') }}</option>
                                      <option value="all_category">{{ __('Semua Kategori') }}</option>
                                      <option v-for="item in props.category" :value="item.category" :key="item.category">
                                          {{ item.category }}
                                      </option>
                                  </select>
                              </div>

                              <!-- Row 2: Agama, Jenis Kelamin, Pekerjaan -->
                              <div class="col-md-3 col-6">
                                  <label for="agama" class="form-label fw-semibold small">{{ __('Agama') }}</label>
                                  <select v-model="form.agama" id="agama" class="form-select shadow-sm" style="border-radius:8px;">
                                      <option value="" selected>{{ __('Semua') }}</option>
                                      <option v-for="item in props.agama" :value="item.agama" :key="item.agama">
                                          {{ item.agama }}
                                      </option>
                                  </select>
                              </div>
                              <div class="col-md-3 col-6">
                                  <label for="jenis_kelamin" class="form-label fw-semibold small">{{ __('Jenis Kelamin') }}</label>
                                  <select v-model="form.jenis_kelamin" id="jenis_kelamin" class="form-select shadow-sm" style="border-radius:8px;">
                                      <option value="" selected>{{ __('Semua') }}</option>
                                      <option v-for="item in props.jenisKelamin" :value="item.jenis_kelamin" :key="item.jenis_kelamin">
                                          {{ item.jenis_kelamin }}
                                      </option>
                                  </select>
                              </div>
                              <div class="col-md-6" v-if="form.type !== 'Ulang Tahun'">
                                  <label for="pekerjaan" class="form-label fw-semibold small">{{ __('Pekerjaan') }}</label>
                                  <select v-model="form.pekerjaan" id="pekerjaan" class="form-select shadow-sm" style="border-radius:8px;">
                                      <option value="" selected>{{ __('Semua') }}</option>
                                      <option v-for="item in props.formPekerjaan" :value="item.pekerjaan" :key="item.pekerjaan">
                                          {{ item.pekerjaan }}
                                      </option>
                                  </select>
                              </div>

                              <!-- Row 3: Provinsi, Kabupaten, Kecamatan -->
                              <div class="col-md-4" v-if="form.type !== 'Ulang Tahun'">
                                  <label for="provinsi" class="form-label fw-semibold small">{{ __('Provinsi') }}</label>
                                  <select v-model="form.provinsi" class="form-select shadow-sm" style="border-radius:8px;">
                                      <option value="" selected>{{ __('Semua') }}</option>
                                      <option v-for="item in props.provinsi" :value="item.id" :key="item.id">
                                          {{ item.name }}
                                      </option>
                                  </select>
                              </div>
                              <div class="col-md-4" v-if="form.type !== 'Ulang Tahun'">
                                  <label for="kabupaten" class="form-label fw-semibold small">{{ __('Kabupaten') }}</label>
                                  <select v-model="form.kabupaten" class="form-select shadow-sm" style="border-radius:8px;">
                                      <option value="" selected>{{ __('Semua') }}</option>
                                      <option v-for="item in filteredKabupaten" :value="item.id" :key="item.id">
                                          {{ item.full_name }}
                                      </option>
                                  </select>
                              </div>
                              <div class="col-md-4" v-if="form.type !== 'Ulang Tahun'">
                                  <label for="kecamatan" class="form-label fw-semibold small">{{ __('Kecamatan') }}</label>
                                  <select v-model="form.kecamatan" class="form-select shadow-sm" style="border-radius:8px;">
                                      <option value="" selected>{{ __('Semua') }}</option>
                                      <option v-for="item in filteredKecamatan" :value="item.id" :key="item.id">
                                          {{ item.name }}
                                      </option>
                                  </select>
                              </div>

                              <!-- Row 4: Periode (Tabs) -->
                              <div class="col-md-12 mt-4 mb-3">
                                  <div class="d-flex align-items-center flex-wrap">
                                      <h6 class="mb-0 fw-bold me-4" style="font-size:1.1rem; color:#1e293b;">{{ __('Periode') }}</h6>
                                      <div class="d-flex align-items-center flex-wrap" style="gap: 12px;">
                                          <span @click="form.type = 'Mingguan'" :class="{'text-primary fw-semibold': form.type === 'Mingguan', 'text-muted': form.type !== 'Mingguan'}" class="cursor-pointer transition-all" style="cursor:pointer; font-size:1rem;">Mingguan</span>
                                          <div style="width:1px; height:16px; background:#cbd5e1;"></div>
                                          <span @click="form.type = 'Bulanan'" :class="{'text-primary fw-semibold': form.type === 'Bulanan', 'text-muted': form.type !== 'Bulanan'}" class="cursor-pointer transition-all" style="cursor:pointer; font-size:1rem;">Bulanan</span>
                                          <div style="width:1px; height:16px; background:#cbd5e1;"></div>
                                          <span @click="form.type = 'Tahunan'" :class="{'text-primary fw-semibold': form.type === 'Tahunan', 'text-muted': form.type !== 'Tahunan'}" class="cursor-pointer transition-all" style="cursor:pointer; font-size:1rem;">Tahunan</span>
                                          <div style="width:1px; height:16px; background:#cbd5e1;"></div>
                                          <span @click="form.type = 'Ulang Tahun'" :class="{'text-primary fw-semibold': form.type === 'Ulang Tahun', 'text-muted': form.type !== 'Ulang Tahun'}" class="cursor-pointer transition-all" style="cursor:pointer; font-size:1rem;">Ulang Tahun</span>
                                          <div style="width:1px; height:16px; background:#cbd5e1;"></div>
                                          <span @click="form.type = 'Hari Besar'" :class="{'text-primary fw-semibold': form.type === 'Hari Besar', 'text-muted': form.type !== 'Hari Besar'}" class="cursor-pointer transition-all" style="cursor:pointer; font-size:1rem;">Hari Besar</span>
                                      </div>
                                  </div>
                              </div>

                              <!-- Dynamic Options based on Tipe Pengulangan -->
                              <!-- Mingguan - Hari -->
                              <div class="col-md-4" v-if="form.type === 'Mingguan'">
                                  <label for="hari" class="form-label fw-semibold small">{{ __('Pilih Hari') }} <span class="text-danger">*</span></label>
                                  <select v-model="form.hari" class="form-select shadow-sm" id="hari" required style="border-radius:8px;">
                                      <option selected disabled value="">{{ __('Pilih Hari') }}</option>
                                      <option v-for="hari in hariList" :key="hari" :value="hari">{{ hari }}</option>
                                  </select>
                              </div>

                              <!-- Bulanan - Tanggal -->
                              <div class="col-md-4" v-if="form.type === 'Bulanan'">
                                  <label for="tanggal" class="form-label fw-semibold small">{{ __('Pilih Tanggal') }} <span class="text-danger">*</span></label>
                                  <select v-model="form.tanggal" class="form-select shadow-sm" id="tanggal" required style="border-radius:8px;">
                                      <option selected disabled value="">{{ __('Pilih Tanggal') }}</option>
                                      <option v-for="tgl in tanggalList" :key="tgl" :value="tgl">{{ tgl }}</option>
                                  </select>
                              </div>

                              <!-- Tahunan / Hari Besar - Tanggal & Bulan -->
                              <template v-if="form.type === 'Tahunan' || form.type === 'Hari Besar'">
                                  <div class="col-md-4">
                                      <label for="tanggal" class="form-label fw-semibold small">{{ __('Pilih Tanggal') }} <span class="text-danger">*</span></label>
                                      <select v-model="form.tanggal" class="form-select shadow-sm" id="tanggal" required style="border-radius:8px;">
                                          <option selected disabled value="">{{ __('Pilih Tanggal') }}</option>
                                          <option v-for="tgl in tanggalList" :key="tgl" :value="tgl">{{ tgl }}</option>
                                      </select>
                                  </div>
                                  <div class="col-md-4">
                                      <label for="bulan" class="form-label fw-semibold small">{{ __('Pilih Bulan') }} <span class="text-danger">*</span></label>
                                      <select v-model="form.bulan" class="form-select shadow-sm" id="bulan" required style="border-radius:8px;">
                                          <option selected disabled value="">{{ __('Pilih Bulan') }}</option>
                                          <option v-for="bln in bulanList" :key="bln" :value="bln">{{ bln }}</option>
                                      </select>
                                  </div>
                              </template>

                              <!-- Image Preview & Input -->
                              <div class="col-md-12">
                                  <label class="form-label fw-semibold small mb-2">{{ __('File Lampiran (Opsional)') }}</label>
                                  <div class="d-flex gap-3 align-items-start">
                                      <!-- Preview Box -->
                                      <div v-if="previewImage" class="position-relative" style="width: 120px; height: 120px; flex-shrink: 0;">
                                          <div class="border rounded-3 bg-white shadow-sm d-flex align-items-center justify-content-center p-1 h-100 w-100 overflow-hidden">
                                              <img :src="previewImage" alt="Preview" style="max-height: 100%; max-width: 100%; object-fit: contain; border-radius: 6px;" />
                                          </div>
                                          <button type="button" @click="removeImage" class="btn btn-sm btn-danger position-absolute top-0 start-100 translate-middle rounded-circle shadow" style="width: 24px; height: 24px; padding: 0; display: flex; align-items: center; justify-content: center; z-index: 10;">
                                              <i class="fas fa-times" style="font-size: 10px;"></i>
                                          </button>
                                      </div>
                                      
                                      <!-- Upload Box -->
                                      <div class="flex-grow-1">
                                          <label for="image" class="w-100 d-flex flex-column align-items-center justify-content-center border border-2 rounded-3 p-3 text-center cursor-pointer transition-all" style="cursor: pointer; border-color: #cbd5e1; border-style: dashed; background-color: #f8fafc; min-height: 120px;">
                                              <div class="rounded-circle d-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px; background-color: #e0e7ff;">
                                                  <i class="fas fa-cloud-upload-alt text-primary" style="font-size: 1.2rem;"></i>
                                              </div>
                                              <span class="fw-semibold text-secondary" style="font-size: 0.85rem;">{{ __('Klik untuk upload file') }}</span>
                                              <span class="text-muted" style="font-size: 0.75rem;">JPG, PNG, PDF, DOCX (Max. 5MB)</span>
                                          </label>
                                          <input type="file" @change="imageUpload" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt" class="d-none" id="image" />
                                          <input type="hidden" v-model="form.oldImage" />
                                      </div>
                                  </div>
                              </div>

                              <!-- Message Content Area -->
                              <div class="col-md-12">
                                  <div class="d-flex justify-content-between align-items-center mb-1">
                                      <label for="message" class="form-label fw-semibold small mb-0">{{ __('Isi Pesan') }} <span class="text-danger">*</span></label>
                                      <div class="d-flex gap-1.5 align-items-center">
                                          <div class="dropdown">
                                              <button class="btn btn-xs btn-outline-primary dropdown-toggle fw-semibold" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size:0.75rem;border-radius:6px;padding:3px 8px;">
                                                  + {{ __('Variabel') }}
                                              </button>
                                                <ul class="dropdown-menu">
                                                  <li><a class="dropdown-item" href="javascript:void(0)" @click="addText('[sapaan]')">Sapaan</a></li>
                                                  <li><a class="dropdown-item" href="javascript:void(0)" @click="addText('[panggilan]')">Panggilan</a></li>
                                                  <li><a class="dropdown-item" href="javascript:void(0)" @click="addText('[nama]')">Nama</a></li>
                                                  <li><a class="dropdown-item" href="javascript:void(0)" @click="addText('[alamat]')">Alamat</a></li>
                                                  <li><a class="dropdown-item" href="javascript:void(0)" @click="addText('[phone]')">Nomor</a></li>
                                                  <li><a class="dropdown-item" href="javascript:void(0)" @click="addText('[salam]')">Salam</a></li>
                                              </ul>
                                          </div>
                                          <TemplateSelector @selected="onTemplateSelected" />
                                      </div>
                                  </div>
                                  <textarea class="form-control shadow-sm" v-model="form.message" required rows="6" id="message" :placeholder="__('Tulis pesan template anda disini...')" style="border-radius:12px;border:1px solid #cbd5e1;font-size:0.9rem;"></textarea>
                              </div>

                              <!-- Row 5: Interval and Delays -->
                              <!-- Interval -->
                              <div :class="form.sending_mode !== 'mobile' ? 'col-md-4' : 'col-md-12'">
                                  <label for="interval" class="form-label fw-semibold small">{{ __('Interval') }} <span class="text-danger">*</span></label>
                                  <select v-model="form.interval" class="form-select shadow-sm" id="interval" required style="border-radius:8px;">
                                      <option value="" disabled selected>{{ __('Pilih Interval') }}</option>
                                      <option value="Sekali">{{ __('Sekali') }}</option>
                                      <option value="Berulang">{{ __('Berulang') }}</option>
                                  </select>
                              </div>

                              <!-- Delay Min/Max (hanya untuk Cloud) -->
                              <template v-if="form.sending_mode !== 'mobile'">
                                  <div class="col-md-4">
                                      <label for="min" class="form-label fw-semibold small">{{ __('Delay Minimum (detik)') }} <span class="text-danger">*</span></label>
                                      <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                          <input type="number" class="form-control border-end-0" v-model="form.min" required id="min" style="border-radius: 8px 0 0 8px;" />
                                          <span class="input-group-text bg-white text-secondary small border-start-0">{{ __('detik') }}</span>
                                      </div>
                                  </div>
                                  <div class="col-md-4">
                                      <label for="max" class="form-label fw-semibold small">{{ __('Delay Maksimum (detik)') }} <span class="text-danger">*</span></label>
                                      <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                          <input type="number" class="form-control border-end-0" v-model="form.max" required id="max" style="border-radius: 8px 0 0 8px;" />
                                          <span class="input-group-text bg-white text-secondary small border-start-0">{{ __('detik') }}</span>
                                      </div>
                                  </div>
                              </template>

                              <!-- Notifikasi (Role 1 Only) -->
                              <div class="col-md-12" v-if="$page.props.auth.role_id === 1">
                                  <label for="notif" class="form-label fw-semibold small">{{ __('Notifikasi Template (Generator)') }}</label>
                                  <select v-model="form.notif" class="form-select shadow-sm" id="notif" @change="onNotifChange" style="border-radius:8px;">
                                      <option value="" disabled selected>{{ __('Pilih Notif') }}</option>
                                      <option v-for="item in props.notif" :value="item.notif" :key="item.notif">
                                          {{ item.title }}
                                      </option>
                                  </select>
                              </div>

                              <!-- Info Mobile Agent -->
                              <div v-if="form.sending_mode === 'mobile'" class="col-12">
                                  <div class="alert alert-info border-0 bg-soft-info rounded-3 mb-0 py-2">
                                      <div class="d-flex align-items-start">
                                          <i class="fas fa-mobile-alt mt-1 me-2 text-info"></i>
                                          <div>
                                              <strong class="small">{{ __('Mode Mobile Agent') }}</strong>
                                              <p class="small mb-0 mt-1">{{ __('Delay dikelola langsung oleh aplikasi Mobile Agent di HP Anda.') }}</p>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>

                      <!-- Footer -->
                      <div class="modal-footer border-0 px-4 py-3 d-flex justify-content-end gap-2" style="background:#f1f5f9;">
                          <button type="button" class="btn btn-secondary px-4" style="border-radius:10px;font-size:0.9rem;" @click="closeFormModal">{{ __('Batal') }}</button>
                          <button type="submit" class="btn btn-primary px-4 shadow-sm" style="border-radius:10px;font-size:0.9rem;background:#6366f1;border:none;" :disabled="form.processing">
                              <i class="fa fa-save me-1"></i> {{ __('Simpan') }}
                          </button>
                      </div>
                  </form>
              </div>
          </div>
      </div>
  </Teleport>
</template>

<script setup>
import { ref, onMounted, watch, computed, nextTick } from "vue";
import { Inertia } from "@inertiajs/inertia";
import { Link, useForm, usePage } from "@inertiajs/vue3";
import axios from "axios";
import CrmTabs from "@/Components/CrmTabs.vue";
import TemplateSelector from "./Components/TemplateSelector.vue";
import Swal from "sweetalert2";

const __ = (key) => {
  const translations = usePage().props.translations || {};
  return translations[key] || key;
};

const isLoading = ref(false);
const showGuide = ref(false);

onMounted(() => {
  Inertia.on("start", () => {
    isLoading.value = true;
  });
  Inertia.on("finish", () => {
    isLoading.value = false;
  });
});

const props = defineProps({
  schedules: Object,
  category: {
      type: Array,
      default: () => [],
  },
  devices: {
      type: Array,
      default: () => [],
  },
  notif: {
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
      default: () => [],
  },
  kabupaten: {
      type: Array,
      default: () => [],
  },
  kecamatan: {
      type: Array,
      default: () => [],
  },
});

const schedules = ref(props.schedules);
const searchTerm = ref("");
const currentPage = ref(1);
const pageSize = ref(10);

const columns = computed(() => [
  {
    title: __("No"),
    key: "no",
    width: "5%",
  },
  {
    title: __("Type"),
    dataIndex: "type",
    key: "type",
    width: "15%",
    className: "text-center",
  },
  {
    title: __("Kategori"),
    dataIndex: "target",
    key: "target",
    width: "15%",
    className: "text-center",
  },
  {
    title: __("Jalur Pengiriman"),
    dataIndex: "sending_mode",
    key: "sending_mode",
    width: "15%",
    className: "text-center",
  },
  {
    title: __("Pesan"),
    dataIndex: "message",
    key: "message",
    className: "text-center",
    customRender: ({ text }) => {
      const maxLength = 50;
      return text.length > maxLength ? `${text.substring(0, maxLength)}...` : text;
    },
  },
  {
    title: __("Jadwal"),
    dataIndex: "run_at",
    key: "run_at",
    width: "15%",
    className: "text-center",
  },
  {
    title: __("Status"),
    dataIndex: "status",
    key: "status",
    width: "15%",
    className: "text-center",
  },
  {
    title: __("Action"),
    key: "action",
    width: "15%",
  },
]);

watch(
  () => props.schedules,
  (newSchedules) => {
    schedules.value = [...newSchedules];
  }
);

const filteredData = computed(() => {
  if (!searchTerm.value) {
    return schedules.value;
  }
  const lowerSearchTerm = searchTerm.value.toLowerCase();
  return schedules.value.filter((item) =>
    Object.values(item).some((value) =>
      String(value).toLowerCase().includes(lowerSearchTerm)
    )
  );
});

const handleTableChange = (pagination) => {
  currentPage.value = pagination.current;
  pageSize.value = pagination.pageSize;
};

const deleteSchedule = (id) => {
  Swal.fire({
    title: __("Apakah Anda Yakin?"),
    text: __("Anda akan menghapus data ini"),
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: __("Ya, Hapus"),
    cancelButtonText: __("Batal"),
  }).then((result) => {
    if (result.value) {
      axios.get(`/crm/schedule/delete?id=${id}`).then((response) => {
        if (response.status === 200) {
          Swal.fire({
            title: __("Berhasil!"),
            text: __("Pesan berhasil dihapus"),
            icon: "success",
            confirmButtonText: "OK",
          });
          schedules.value = schedules.value.filter((schedule) => schedule.id !== id);
        } else {
          Swal.fire({
            title: "Error!",
            text: __("Terjadi kesalahan"),
            icon: "error",
            confirmButtonText: "OK",
          });
        }
      });
    }
  });
};

// ================= FORM MODAL LOGIC =================
const isEdit = ref(false);
const isFormModalOpen = ref(false);
const previewImage = ref("");

const hariList = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"];
const jamList = Array.from({ length: 24 }, (_, i) => i.toString().padStart(2, "0") + ":00");
const tanggalList = Array.from({ length: 31 }, (_, i) => i + 1);
const bulanList = [
    "Januari", "Februari", "Maret", "April", "Mei", "Juni", 
    "Juli", "Agustus", "September", "Oktober", "November", "Desember"
];

const form = useForm({
    id: "",
    category: "",
    message: "",
    notif: "",
    type: "",
    min: 30,
    max: 60,
    device: "",
    interval: "",
    hari: "",
    jam: "",
    tanggal: "",
    bulan: "",
    oldImage: "",
    image: null,
    agama: "",
    jenis_kelamin: "",
    pekerjaan: "",
    provinsi: "",
    kabupaten: "",
    kecamatan: "",
    sending_mode: "cloud",
});

const filteredKabupaten = computed(() => {
    return (props.kabupaten || []).filter((item) => item.province_id === form.provinsi);
});

const filteredKecamatan = computed(() => {
    return (props.kecamatan || []).filter((item) => item.regency_id === form.kabupaten);
});

// Reset kabupaten & kecamatan jika provinsi berubah
watch(
    () => form.provinsi,
    () => {
        form.kabupaten = "";
        form.kecamatan = "";
    }
);

// Reset kecamatan jika kabupaten berubah
watch(
    () => form.kabupaten,
    () => {
        form.kecamatan = "";
    }
);

function openCreateModal() {
    isEdit.value = false;
    form.reset();
    previewImage.value = "";
    isFormModalOpen.value = true;
}

function openEditModal(record) {
    isEdit.value = true;
    form.reset();
    
    form.id = record.id;
    form.category = record.target || "";
    form.message = record.message || "";
    form.type = record.type || "";
    
    const delayParts = (record.delay || "5,10").split(",");
    form.min = parseInt(delayParts[0]) || 5;
    form.max = parseInt(delayParts[1]) || 10;
    
    form.device = record.device_id || "";
    form.interval = record.interval || "";
    form.jam = record.jam || "";
    form.oldImage = record.file || "";
    previewImage.value = record.file || "";
    form.image = null;
    form.sending_mode = record.sending_mode || "cloud";
    
    form.agama = record.agama || "";
    form.jenis_kelamin = record.jenis_kelamin || "";
    form.pekerjaan = record.pekerjaan || "";
    form.provinsi = record.provinsi || "";
    
    nextTick(() => {
        form.kabupaten = record.kabupaten || "";
        nextTick(() => {
            form.kecamatan = record.kecamatan || "";
        });
    });
    
    if (record.type === 'Tahunan' || record.type === 'Hari Besar') {
        const cleanedRunAt = (record.run_at || "").trim();
        const parts = cleanedRunAt.split("-");
        form.bulan = parts[0] || "";
        form.tanggal = parts[1] || "";
    } else if (record.type === 'Mingguan') {
        form.hari = record.run_at || "";
    } else {
        form.tanggal = record.run_at || "";
    }
    
    isFormModalOpen.value = true;
}

function closeFormModal() {
    isFormModalOpen.value = false;
}

function imageUpload(event) {
    const file = event.target.files[0];
    if (file && file.type.startsWith("image/")) {
        form.image = file;
        previewImage.value = URL.createObjectURL(file);
    } else {
        Swal.fire("Warning", __("Hanya file gambar yang diperbolehkan."), "warning");
        event.target.value = "";
    }
}

function removeImage() {
    form.image = null;
    form.oldImage = "";
    previewImage.value = "";
    const el = document.getElementById("image");
    if(el) el.value = "";
}

function addText(text) {
    const textarea = document.getElementById('message');
    if (!textarea) return;

    const start = textarea.selectionStart;
    const end = textarea.selectionEnd;
    const currentMessage = form.message;
    const before = currentMessage.substring(0, start);
    const after = currentMessage.substring(end, currentMessage.length);

    form.message = before + text + after;
    
    nextTick(() => {
        textarea.focus();
        textarea.setSelectionRange(start + text.length, start + text.length);
    });
}

function onTemplateSelected(content) {
    addText(content);
}

function onNotifChange() {
    const selectedNotif = props.notif.find((item) => item.notif === form.notif);
    if (selectedNotif && selectedNotif.content) {
        addText(selectedNotif.content);
    }
}

const submitForm = () => {
    form.post("/crm/schedule/store", {
        onSuccess: () => {
            isFormModalOpen.value = false;
            Swal.fire({
                title: __("Berhasil!"),
                text: isEdit.value ? __("Pesan berhasil diubah") : __("Pesan berhasil dibuat"),
                icon: "success",
                confirmButtonText: "OK",
            });
        },
        onError: (errors) => {
            Swal.fire({
                title: "Error!",
                text: errors.message || __("Terjadi kesalahan saat menyimpan data."),
                icon: "error",
                confirmButtonText: "OK",
            });
        },
    });
};
</script>

<style scoped>
th.ant-table-cell {
  text-align: center !important;
  white-space: normal;
}
.ant-select-selector {
  padding: 0px 10px !important;
}
.search-input:focus {
  border-color: #6366f1 !important;
  box-shadow: 0 0 0 2px rgba(99,102,241,0.2) !important;
}
</style>
