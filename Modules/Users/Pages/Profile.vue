<template>
  <layout-header></layout-header>
  <layout-sidebar></layout-sidebar>

  <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
    <!-- Placeholder Lazy Loading -->
    <div class="spinner"></div>
  </div>

  <div class="page-wrapper">
    <div class="content container-fluid">
      <!-- Profile Cover Card -->
      <div class="card border-0 mb-4 shadow-sm" style="border-radius:24px; overflow:hidden; background:#ffffff;">
        <div class="profile-cover" style="position:relative; height: 260px; overflow:hidden;">
          <img class="profile-cover-img" src="@assets/logo/bg.jpg" alt="Profile Cover" style="width:100%; height:100%; object-fit:cover; filter: brightness(0.9);" />
          <!-- Custom File Cover -->
          <div class="cover-content" style="position:absolute; right:20px; bottom:20px; z-index:5;">
            <label class="btn btn-dark btn-sm rounded-pill px-3 py-1.5 shadow" for="cover_upload" style="background: rgba(15,23,42,0.75); border:none; backdrop-filter:blur(5px); cursor:pointer;">
              <i class="fas fa-camera me-1.5"></i> Ganti Sampul
              <input type="file" class="custom-file-btn-input d-none" id="cover_upload" @change="handleCoverImageChange" />
            </label>
          </div>
        </div>

        <!-- Profile Hero Avatar & Basic Info -->
        <div class="text-center pb-5" style="position:relative; margin-top:-90px; z-index:10;">
          <!-- Avatar Frame -->
          <div class="d-inline-block position-relative">
            <label class="avatar profile-cover-avatar" for="avatar_upload" style="width:150px; height:150px; border-radius:50%; overflow:hidden; border:6px solid #ffffff; box-shadow:0 12px 30px rgba(0, 0, 0, 0.15); display:inline-block; cursor:pointer;">
              <img class="avatar-img" :src="previewAvatar" alt="Profile Image" style="width:100%; height:100%; object-fit:cover;" />
              <div class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow" style="width:36px; height:36px; border:3px solid #ffffff; margin-bottom:8px; margin-right:8px;">
                <i class="fas fa-camera" style="font-size:0.85rem;"></i>
              </div>
              <input type="file" class="custom-file-btn-input d-none" id="avatar_upload" accept="image/*" @change="handleAvatarChange" />
            </label>
          </div>

          <!-- User Name -->
          <h2 class="fw-extrabold text-dark mt-3 mb-2" style="font-size:2.2rem; letter-spacing:-0.8px;">{{ user.name }}</h2>

          <!-- Badges & Subscription Status -->
          <div class="d-flex flex-wrap align-items-center justify-content-center gap-2 mb-4 px-3">
            <span class="badge bg-soft-primary text-primary px-3.5 py-2 fw-semibold rounded-pill d-inline-flex align-items-center gap-1.5" style="font-size:0.85rem; background:rgba(99,102,241,0.08); color:#6366f1;">
              <i class="fas fa-phone-alt"></i> {{ user.phone }}
            </span>
            <span class="badge bg-soft-info text-info px-3.5 py-2 fw-semibold rounded-pill d-inline-flex align-items-center gap-1.5" style="font-size:0.85rem; background:rgba(14,165,233,0.08); color:#0ea5e9;">
              <i class="far fa-calendar-alt"></i> Joined {{ formattedJoinDate }}
            </span>
            <span class="badge bg-soft-danger text-danger px-3.5 py-2 fw-semibold rounded-pill d-inline-flex align-items-center gap-1.5" style="font-size:0.85rem; background:rgba(239,68,68,0.08); color:#ef4444;">
              <i class="fas fa-calendar-check"></i> Expired {{ formattedExpDate }}
            </span>
            <button class="btn btn-warning rounded-pill px-3 py-1.5 fw-bold shadow-sm d-inline-flex align-items-center gap-1.5 border-0" style="font-size: 0.8rem; background:#d97706; color:#ffffff;" v-if="isExpiringSoon" @click="renewSubscription">
              <i class="fas fa-crown"></i> Perbarui Langganan
            </button>
            <button class="btn btn-warning rounded-pill px-3 py-1.5 fw-bold shadow-sm d-inline-flex align-items-center gap-1.5 border-0" style="font-size: 0.8rem; background:#d97706; color:#ffffff;" v-if="trialButton" @click="renewSubscription">
              <i class="fas fa-crown"></i> Upgrade ke Pro
            </button>
          </div>

          <!-- Primary Actions -->
          <div class="d-flex align-items-center justify-content-center gap-3">
            <button class="btn btn-primary rounded-pill px-4 py-2.5 fw-bold shadow-sm d-inline-flex align-items-center gap-2 border-0" style="background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%); font-size:0.9rem;" @click="editProfile">
              <i class="fas fa-user-cog"></i> Edit Profile
            </button>
            <button class="btn btn-outline-primary rounded-pill px-4 py-2.5 fw-bold shadow-sm d-inline-flex align-items-center gap-2" style="border: 2px solid #6366f1; color: #6366f1; background: transparent; font-size:0.9rem;" @click="changePasswordModal">
              <i class="fas fa-key"></i> Change Password
            </button>
          </div>
        </div>
      </div>

      <!-- Grid detail profil & keamanan -->
      <div v-if="!isEditingProfile" class="row justify-content-center mt-4 g-4" style="max-width: 1050px; margin-left: auto; margin-right: auto;">
        <!-- Detail Profil Card -->
        <div class="col-lg-6">
          <div class="card text-start shadow-sm border-0 h-100" style="border-radius:20px; overflow:hidden; background:#ffffff; transition: all 0.3s ease;">
            <div class="card-body p-4">
              <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="d-flex align-items-center gap-3">
                  <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(99,102,241,0.1);color:#6366f1;">
                    <i class="fas fa-id-card" style="font-size:1.2rem;"></i>
                  </div>
                  <h5 class="fw-bold text-dark mb-0" style="font-size:1.1rem; letter-spacing:-0.3px;">Detail Profil Kamu</h5>
                </div>
                <button class="btn btn-soft-warning btn-sm fw-bold border-0 px-3 py-1.5 d-flex align-items-center gap-1.5" style="border-radius:10px; font-size: 0.8rem; background:rgba(217,119,6,0.1); color:#d97706;" @click="copy(user.kode_referral)" :title="'Salin Kode Referral'">
                  <i class="fas fa-copy"></i>
                  <span>{{ user.kode_referral || "Belum Aktif" }}</span>
                </button>
              </div>
              
              <div class="d-flex flex-column gap-3">
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2.5">
                  <span class="text-muted small">Nama</span>
                  <span class="fw-bold text-dark text-break" style="font-size:0.95rem;">{{ user.name ?? "-" }}</span>
                </div>
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2.5">
                  <span class="text-muted small">Email</span>
                  <span class="fw-semibold text-dark text-break text-end" style="max-width: 250px; font-size:0.95rem;">{{ user.email ?? "-" }}</span>
                </div>
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2.5">
                  <span class="text-muted small">No. Telepon</span>
                  <span class="fw-semibold text-dark text-end" style="font-size:0.95rem;">{{ user.phone ?? "-" }}</span>
                </div>
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2.5">
                  <span class="text-muted small">Domisili</span>
                  <span class="fw-semibold text-dark text-end" style="font-size:0.95rem;">{{ user.alamat || "-" }}</span>
                </div>
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2.5">
                  <span class="text-muted small">Zona Waktu</span>
                  <span class="fw-semibold text-dark text-end" style="font-size:0.95rem;">{{ user.timezone === 'Asia/Makassar' ? 'WITA (Makassar)' : (user.timezone === 'Asia/Jayapura' ? 'WIT (Jayapura)' : 'WIB (Jakarta)') }}</span>
                </div>
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2.5">
                  <span class="text-muted small">Profil Industri</span>
                  <span class="fw-bold text-warning text-end d-flex align-items-center gap-2" style="font-size:0.95rem;">
                    <i :class="getIndustryIcon(industry_profile)"></i>
                    {{ getIndustryName(industry_profile) }}
                  </span>
                </div>
                <div v-if="industry_sub_profile" class="d-flex align-items-center justify-content-between pb-1">
                  <span class="text-muted small">Sub Bisnis</span>
                  <span class="fw-bold text-dark text-end" style="font-size:0.95rem;">
                    {{ availableSubProfiles.find(s => s.value === industry_sub_profile)?.label || industry_sub_profile }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Status & Keamanan Card -->
        <div class="col-lg-6">
          <div class="card text-start shadow-sm border-0 h-100" style="border-radius:20px; overflow:hidden; background:#ffffff; transition: all 0.3s ease;">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex align-items-center gap-3 mb-4">
                  <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:40px;height:40px;background:rgba(16,185,129,0.1);color:#10b981;">
                    <i class="fas fa-shield-alt" style="font-size:1.2rem;"></i>
                  </div>
                  <h5 class="fw-bold text-dark mb-0" style="font-size:1.1rem; letter-spacing:-0.3px;">Status Keamanan & Lisensi</h5>
                </div>
                
                <!-- Subscription Status Block -->
                <div class="p-3 mb-4 border-0 rounded-4 d-flex align-items-center justify-content-between" style="background:#f8fafc; border-left: 5px solid #6366f1 !important;">
                  <div>
                    <div class="small text-muted mb-0.5" style="font-size:0.75rem; font-weight:600; text-transform:uppercase; letter-spacing:0.5px;">Tipe Keanggotaan</div>
                    <div class="fw-extrabold text-dark" style="font-size:1.15rem;">{{ user.role_id == 1 ? "Super Admin" : ((orders && orders.paket) ? orders.paket : ((user.email === 'bchnilamongan@gmail.com' || user.email === 'bchnilamonga@gmail.com') ? 'User' : 'Trial / Gratis')) }}</div>
                  </div>
                  <span class="badge px-3 py-2 fw-bold" style="border-radius:8px; font-size:0.75rem; background:rgba(16,185,129,0.15); color:#10b981;">Aktif</span>
                </div>

                <!-- Security Alert -->
                <div class="alert alert-info border-0 rounded-4 p-3 mb-0" style="background: rgba(14,165,233,0.06); border: 1px solid rgba(14,165,233,0.15) !important;">
                  <div class="d-flex gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:34px;height:34px;background:rgba(14,165,233,0.15);color:#0ea5e9;flex-shrink:0;">
                      <i class="fas fa-lock" style="font-size:0.95rem;"></i>
                    </div>
                    <div>
                      <h6 class="fw-bold mb-1 text-dark" style="font-size:0.85rem;">Keamanan Akun Terjaga</h6>
                      <p class="small mb-0 text-muted" style="line-height:1.45; font-size:0.8rem;">Pastikan kata sandi Anda diperbarui secara berkala dan nomor telepon tetap aktif untuk menjamin enkripsi sinkronisasi WhatsApp berjalan aman.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Panduan Profil Section -->
      <div v-if="!isEditingProfile" class="row justify-content-center mt-5 mb-5" style="max-width: 1050px; margin-left: auto; margin-right: auto;">
        <div class="col-12">
          <div class="card border-0 shadow-sm" style="border-radius:24px; background:#ffffff; overflow:hidden;">
            <div class="card-header border-0 pt-4 pb-2 text-center" style="background:transparent;">
              <h5 class="fw-extrabold text-dark mb-1" style="font-size:1.2rem; letter-spacing:-0.3px;">
                <i class="fas fa-user-shield text-primary me-2"></i>Mengelola Profil & Akun Kamu
              </h5>
              <p class="text-muted small mb-0">Ikuti panduan singkat ini untuk memaksimalkan profil AI Anda</p>
            </div>
            <div class="card-body px-4 pb-4 pt-2">
              <div class="row g-4 mt-1">
                <!-- 1. Foto Profil -->
                <div class="col-md-4">
                  <div class="d-flex flex-column align-items-center text-center p-4 rounded-4 h-100" style="background:#f8fafc; border:1px solid #f1f5f9; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='none'">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; background: rgba(99,102,241,0.1); color:#6366f1;">
                      <i class="fas fa-camera fa-lg"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1" style="font-size:0.95rem;">Foto & Sampul</h6>
                    <p class="small text-muted mb-0 px-2" style="font-size:0.8rem; line-height:1.4;">Klik ikon kamera pada avatar untuk mempersonalisasi foto profil Anda.</p>
                  </div>
                </div>
                <!-- 2. Langganan -->
                <div class="col-md-4">
                  <div class="d-flex flex-column align-items-center text-center p-4 rounded-4 h-100" style="background:#f8fafc; border:1px solid #f1f5f9; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='none'">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; background: rgba(245,158,11,0.1); color:#f59e0b;">
                      <i class="fas fa-crown fa-lg"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1" style="font-size:0.95rem;">Langganan Fitur</h6>
                    <p class="small text-muted mb-0 px-2" style="font-size:0.8rem; line-height:1.4;">Pantau masa aktif paket Anda dan perbarui akses untuk fitur asisten WhatsApp AI.</p>
                  </div>
                </div>
                <!-- 3. Referral -->
                <div class="col-md-4">
                  <div class="d-flex flex-column align-items-center text-center p-4 rounded-4 h-100" style="background:#f8fafc; border:1px solid #f1f5f9; transition: transform 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='none'">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; background: rgba(16,185,129,0.1); color:#10b981;">
                      <i class="fas fa-share-alt fa-lg"></i>
                    </div>
                    <h6 class="fw-bold text-dark mb-1" style="font-size:0.95rem;">Kode Referral</h6>
                    <p class="small text-muted mb-0 px-2" style="font-size:0.8rem; line-height:1.4;">Gunakan kode unik Anda untuk mengundang rekan bisnis lainnya ke platform.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal for Edit Profile -->
  <Teleport to="body">
    <div v-if="isEditingProfile" class="modal fade show" tabindex="-1" style="display: block; background-color: rgba(0,0,0,0.6); z-index: 1060;" aria-modal="true" role="dialog">
      <div class="modal-dialog modal-dialog-centered" style="max-width:800px">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden; padding: 0;">
          <!-- Header -->
          <div class="modal-header border-0 px-4 pt-4 pb-3" style="background:linear-gradient(135deg,#1e1b4b 0%,#16213e 100%)">
            <div class="d-flex align-items-center gap-3">
              <div class="rounded-circle d-flex align-items-center justify-content-center"
                   style="width:42px;height:42px;background:rgba(99,102,241,0.15);flex-shrink:0;">
                <i class="fa fa-user-edit" style="color:#818cf8;font-size:1.15rem;"></i>
              </div>
              <div>
                <h5 class="modal-title mb-0 text-white fw-bold">Edit Profil</h5>
                <small class="text-secondary" style="font-size:0.78rem;">Kelola informasi profil personal dan preferensi akun Anda</small>
              </div>
            </div>
            <button type="button" class="btn-close btn-close-white" @click="cancelEdit" style="box-shadow:none;outline:none;border:none;font-size:1rem;"></button>
          </div>

          <!-- Form -->
          <form @submit.prevent="saveProfile">
            <!-- Body -->
            <div class="modal-body px-4 pt-3 pb-4" style="background:#f8fafc">
              <div class="row">
                <!-- Baris 1: Sapaan, Nama Panggilan, Nama Lengkap -->
                <div class="col-md-3">
                  <div class="form-group mb-3">
                    <label for="sapaan" class="form-label fw-semibold text-dark small mb-1">Sapaan</label>
                    <select id="sapaan" v-model="user.sapaan" class="form-select shadow-sm" style="border-radius:10px;height:42px;font-size:0.9rem;border:1px solid #cbd5e1;">
                      <option value="" selected disabled>Pilih Sapaan</option>
                      <option value="Pak">Pak</option>
                      <option value="Bu">Bu</option>
                      <option value="Mas">Mas</option>
                      <option value="Mbak">Mbak</option>
                      <option value="Bro">Bro</option>
                      <option value="Sis">Sis</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group mb-3">
                    <label for="panggilan" class="form-label fw-semibold text-dark small mb-1">Nama Panggilan</label>
                    <input type="text" id="panggilan" v-model="user.panggilan" class="form-control shadow-sm"
                      placeholder="Nama panggilan kamu" style="border-radius:10px;height:42px;font-size:0.9rem;border:1px solid #cbd5e1;" />
                  </div>
                </div>
                <div class="col-md-5">
                  <div class="form-group mb-3">
                    <label for="name" class="form-label fw-semibold text-dark small mb-1">Nama Lengkap</label>
                    <input type="text" id="name" v-model="user.name" class="form-control shadow-sm" placeholder="Nama lengkap kamu" style="border-radius:10px;height:42px;font-size:0.9rem;border:1px solid #cbd5e1;" />
                  </div>
                </div>
              </div>
              <div class="row">
                <!-- Baris 2: Nomor Telepon, Email, Jenis Kelamin -->
                <div class="col-md-4">
                  <div class="form-group mb-3">
                    <label for="phone" class="form-label fw-semibold text-dark small mb-1">Nomor Telepon</label>
                    <input type="text" id="phone" v-model="user.phone" class="form-control shadow-sm bg-white"
                      :readonly="$page.props.auth.role_id === 2" placeholder="Nomor telepon kamu" style="border-radius:10px;height:42px;font-size:0.9rem;border:1px solid #cbd5e1;" />
                  </div>
                </div>
                <div class="col-md-5">
                  <div class="form-group mb-3">
                    <label for="email" class="form-label fw-semibold text-dark small mb-1">Email</label>
                    <input type="email" id="email" v-model="user.email" class="form-control shadow-sm bg-white"
                      :readonly="$page.props.auth.role_id === 2" placeholder="Alamat email kamu" style="border-radius:10px;height:42px;font-size:0.9rem;border:1px solid #cbd5e1;" />
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group mb-3">
                    <label for="jenis_kelamin" class="form-label fw-semibold text-dark small mb-1">Jenis Kelamin</label>
                    <select id="jenis_kelamin" v-model="user.jenis_kelamin" class="form-select shadow-sm" style="border-radius:10px;height:42px;font-size:0.9rem;border:1px solid #cbd5e1;">
                      <option value="" selected disabled>Pilih Jenis Kelamin</option>
                      <option value="L">Laki-laki</option>
                      <option value="P">Perempuan</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="row">
                <!-- Baris 3: Alamat Domisili, Pilih Bank, No Rekening -->
                <div class="col-md-5">
                  <div class="form-group mb-3">
                    <label for="alamat" class="form-label fw-semibold text-dark small mb-1">Alamat Domisili</label>
                    <div class="position-relative">
                      <input type="text" id="alamat_search" v-model="alamatSearch" class="form-control shadow-sm pe-4"
                        placeholder="Ketik untuk mencari kota..." autocomplete="off"
                        @focus="filterKabupaten" @input="filterKabupaten"
                        style="border-radius:10px;height:42px;font-size:0.9rem;border:1px solid #cbd5e1;cursor:text;" />
                      <i class="fas fa-chevron-down text-muted" style="position:absolute; right:12px; top:14px; font-size:0.8rem; pointer-events:none;"></i>
                      <div v-if="showAlamatDropdown && filteredKabupatens.length > 0" class="alamat-dropdown shadow-lg"
                        style="position:absolute;top:100%;left:0;right:0;z-index:9999;max-height:250px;overflow-y:auto;background:#fff;border:1px solid #e2e8f0;border-radius:0 0 10px 10px;margin-top:-2px;">
                        <div v-for="kab in filteredKabupatens" :key="kab.id"
                          class="px-3 py-2 small" style="cursor:pointer;transition:background 0.15s;"
                          @mousedown.prevent="selectKabupaten(kab)"
                          @mouseover="$event.target.style.background='#f1f5f9'"
                          @mouseleave="$event.target.style.background='#fff'">
                          {{ kab.full_name }}
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group mb-3">
                    <label for="bank" class="form-label fw-semibold text-dark small mb-1">Pilih Bank</label>
                    <select id="bank" v-model="user.bank" class="form-select shadow-sm" style="border-radius:10px;height:42px;font-size:0.9rem;border:1px solid #cbd5e1;">
                      <option value="" selected disabled>Pilih Bank</option>
                      <option value="BCA">BCA</option>
                      <option value="BNI">BNI</option>
                      <option value="BRI">BRI</option>
                      <option value="Mandiri">Mandiri</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-group mb-3">
                    <label for="no_rek" class="form-label fw-semibold text-dark small mb-1">No. Rekening</label>
                    <input type="number" id="no_rek" v-model="no_rek" class="form-control shadow-sm" placeholder="Nomor rekening kamu" style="border-radius:10px;height:42px;font-size:0.9rem;border:1px solid #cbd5e1;" />
                  </div>
                </div>
              </div>

              <!-- Pilihan Profil Industri Adaptif -->
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group mb-2">
                    <label for="industry_profile" class="form-label fw-semibold text-dark small mb-1">🏢 Profil Industri (SaaS Mode)</label>
                    <select id="industry_profile" v-model="industry_profile" class="form-select shadow-sm" style="border-radius:10px;height:42px;font-size:0.9rem;border:1px solid #cbd5e1;" @change="handleIndustryChange">
                      <option value="corporate">🏢 Perusahaan / Bisnis / Dagang</option>
                      <option value="fnb">🍔 F&B / Kuliner / Restoran</option>
                      <option value="service">🔧 Jasa Servis, Reparasi & Maintenance</option>
                      <option value="school">🏫 Pendidikan / Sekolah / Akademi</option>
                      <option value="healthcare">🏥 Jasa Kesehatan / Klinik / Apotek</option>
                      <option value="community">👥 Komunitas / Sosial / Yayasan</option>
                      <option value="hospitality">🏨 Perhotelan & Kos-Kosan</option>
                      <option value="automotive">🚗 Otomotif & Bengkel Kendaraan</option>
                      <option value="wellness">🏋️ Kebugaran, Salon & Kecantikan</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6" v-if="availableSubProfiles.length > 0">
                  <div class="form-group mb-2">
                    <label for="industry_sub_profile" class="form-label fw-semibold text-dark small mb-1">📂 Sub Bisnis</label>
                    <select id="industry_sub_profile" v-model="industry_sub_profile" class="form-select shadow-sm" style="border-radius:10px;height:42px;font-size:0.9rem;border:1px solid #cbd5e1;">
                      <option value="" disabled>Pilih Sub Bisnis</option>
                      <option v-for="sub in availableSubProfiles" :key="sub.value" :value="sub.value">
                        {{ sub.label }}
                      </option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group mb-2">
                    <label for="timezone" class="form-label fw-semibold text-dark small mb-1">🌍 Zona Waktu Operasional</label>
                    <select id="timezone" v-model="user.timezone" class="form-select shadow-sm" style="border-radius:10px;height:42px;font-size:0.9rem;border:1px solid #cbd5e1;">
                      <option value="Asia/Jakarta">WIB (Waktu Indonesia Barat - Jakarta)</option>
                      <option value="Asia/Makassar">WITA (Waktu Indonesia Tengah - Makassar)</option>
                      <option value="Asia/Jayapura">WIT (Waktu Indonesia Timur - Jayapura)</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="form-text text-muted mt-1" style="font-size:0.75rem;">Mengatur secara global seluruh modul POS, CRM, dan Inventory agar menggunakan terminologi & fitur yang sesuai. Zona waktu akan digunakan untuk menyesuaikan jadwal kirim pesan dan absen.</div>
            </div>

            <!-- Footer -->
            <div class="modal-footer border-0 px-4 py-3 d-flex justify-content-end gap-2" style="background:#f1f5f9;">
              <button type="button" class="btn btn-secondary px-4" style="border-radius:10px;font-size:0.9rem;" @click="cancelEdit">Batal</button>
              <button type="submit" class="btn btn-primary px-4 shadow-sm" style="border-radius:10px;font-size:0.9rem;background:#6366f1;border:none;">
                <i class="fa fa-save me-1"></i> Simpan
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </Teleport>

  <!-- Modal for Change Password -->
  <Teleport to="body">
    <div v-if="isChangingPassword" class="modal fade show" tabindex="-1" style="display: block; background-color: rgba(0,0,0,0.6); z-index: 1060;" aria-modal="true" role="dialog">
      <div class="modal-dialog modal-dialog-centered" style="max-width:500px">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px; overflow:hidden; padding: 0;">
          <!-- Header -->
          <div class="modal-header border-0 px-4 pt-4 pb-3" style="background:linear-gradient(135deg,#1e1b4b 0%,#16213e 100%)">
            <div class="d-flex align-items-center gap-3">
              <div class="rounded-circle d-flex align-items-center justify-content-center"
                   style="width:42px;height:42px;background:rgba(99,102,241,0.15);flex-shrink:0;">
                <i class="fa fa-key" style="color:#818cf8;font-size:1.15rem;"></i>
              </div>
              <div>
                <h5 class="modal-title mb-0 text-white fw-bold">Ubah Password</h5>
                <small class="text-secondary" style="font-size:0.78rem;">Perbarui kata sandi akun Anda secara berkala</small>
              </div>
            </div>
            <button type="button" class="btn-close btn-close-white" @click="cancelPasswordChange" style="box-shadow:none;outline:none;border:none;font-size:1rem;"></button>
          </div>

          <!-- Form -->
          <form @submit.prevent="savePasswordChange">
            <!-- Body -->
            <div class="modal-body px-4 pt-3 pb-4" style="background:#f8fafc">
              <div class="form-group mb-3">
                <label for="oldPassword" class="form-label fw-semibold text-dark small mb-1">Password Lama</label>
                <div class="input-group shadow-sm" style="border-radius:10px; overflow:hidden;">
                  <input :type="passwordVisibility.oldPassword ? 'text' : 'password'" id="oldPassword"
                    v-model="oldPassword" class="form-control" placeholder="Masukkan password lama" style="height:42px;font-size:0.9rem;border:1px solid #cbd5e1;border-right:none;" />
                  <span class="input-group-text bg-white" @click="togglePasswordVisibility('oldPassword')" style="cursor: pointer; border:1px solid #cbd5e1; border-left:none;">
                    <i :class="eyeClass('oldPassword')" class="text-secondary"></i>
                  </span>
                </div>
              </div>
              <div class="form-group mb-3">
                <label for="newPassword" class="form-label fw-semibold text-dark small mb-1">Password Baru</label>
                <div class="input-group shadow-sm" style="border-radius:10px; overflow:hidden;">
                  <input :type="passwordVisibility.newPassword ? 'text' : 'password'" id="newPassword"
                    v-model="newPassword" class="form-control" placeholder="Masukkan password baru" style="height:42px;font-size:0.9rem;border:1px solid #cbd5e1;border-right:none;" />
                  <span class="input-group-text bg-white" @click="togglePasswordVisibility('newPassword')" style="cursor: pointer; border:1px solid #cbd5e1; border-left:none;">
                    <i :class="eyeClass('newPassword')" class="text-secondary"></i>
                  </span>
                </div>
              </div>
              <div class="form-group mb-3">
                <label for="confirmNewPassword" class="form-label fw-semibold text-dark small mb-1">Konfirmasi Password Baru</label>
                <div class="input-group shadow-sm" style="border-radius:10px; overflow:hidden;">
                  <input :type="passwordVisibility.confirmNewPassword ? 'text' : 'password'" id="confirmNewPassword"
                    v-model="confirmNewPassword" class="form-control" placeholder="Konfirmasi password baru" style="height:42px;font-size:0.9rem;border:1px solid #cbd5e1;border-right:none;" />
                  <span class="input-group-text bg-white" @click="togglePasswordVisibility('confirmNewPassword')"
                    style="cursor: pointer; border:1px solid #cbd5e1; border-left:none;">
                    <i :class="eyeClass('confirmNewPassword')" class="text-secondary"></i>
                  </span>
                </div>
              </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer border-0 px-4 py-3 d-flex justify-content-end gap-2" style="background:#f1f5f9;">
              <button type="button" class="btn btn-secondary px-4" style="border-radius:10px;font-size:0.9rem;" @click="cancelPasswordChange">Batal</button>
              <button type="submit" class="btn btn-primary px-4 shadow-sm" style="border-radius:10px;font-size:0.9rem;background:#6366f1;border:none;">
                <i class="fa fa-save me-1"></i> Simpan
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </Teleport>

  <!-- modal paket -->
  <div v-if="modalPaket" class="modal" tabindex="-1" style="display: block">
    <div class="modal-dialog" style="max-width: 1500px">
      <div class="modal-content" style="margin-top: -100px">
        <div class="modal-header">
          <h1 class="modal-title fs-3" id="staticBackdropLabel">Paket</h1>
          <button type="button" class="btn-close" @click="modalPaket = false">x</button>
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <div class="row">
              <div class="col-12">
                <h2 class="text-center mt-1 mb-3">Paket</h2>
                <div class="row g-5">
                  <div class="col-4 text-center" v-for="(paket, index) in pakets" :key="paket.id">
                    <div class="card text-center">
                      <div class="card-header" :class="headerClass(index)">
                        <h5>{{ paket.name }}</h5>
                      </div>
                      <div class="card-body text-white" style="min-height: 300px" :class="bodyClass(index)">
                        <h5 class="card-title text-white">Fitur</h5>
                        <div class="text-left d-flex mt-4" style="text-align-last: left" v-html="paket.description">
                        </div>
                      </div>
                      <div class="card-footer text-body-secondary" :class="footerClass(index)">
                        <button @click="langganan(paket.id, paket.perbulan, 1)" class="btn m-1 btn-primary">
                          1 Bulan {{ formatNumber(paket.perbulan) }}
                        </button>
                        <button @click="langganan(paket.id, paket.persemester, 6)" class="btn m-1 btn-primary">
                          6 Bulan {{ formatNumber(paket.persemester) }}
                        </button>
                        <button @click="langganan(paket.id, paket.pertahun, 12)" class="btn btn-primary">
                          12 Bulan {{ formatNumber(paket.pertahun) }}
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer form-group mb-3">
          <!-- <button type="button" class="btn btn-secondary me-3" @click="modalPaket = false">Close</button>
                    <button type="button" class="btn btn-primary ">Understood</button> -->
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios"; // Import axios for HTTP requests

export default {
  props: {
    user: Object, // Receive user data as a prop
    pakets: Array,
    orders: Object,
    kabupatens: {
      type: Array,
      default: () => []
    },
  },
  data() {
    return {
      isLoading: false, // For loading state
      isEditingProfile: false, // Toggle for showing the edit form in modal
      isChangingPassword: false, // Toggle for showing the password change modal
      modalPaket: false,
      oldPassword: "",
      newPassword: "",
      confirmNewPassword: "",
      no_rek: this.user.no_rek || "",
      previewAvatar: this.user.avatar
        ? `/storage/${this.user.avatar}`
        : "assets/img/av.jpg",
      judul: this.pakets.name,
      passwordVisibility: {
        oldPassword: false,
        newPassword: false,
        confirmNewPassword: false,
      },
      trialButton: false,
      industry_profile: this.user.industry_profile || localStorage.getItem('attendance_system_mode') || 'corporate',
      industry_sub_profile: this.user.industry_sub_profile || localStorage.getItem('industry_sub_profile') || '',
      subProfilesMap: {
        fnb: [
          { value: 'quick_service', label: 'Cepat Saji (Kasir Depan)' },
          { value: 'table_service', label: 'Restoran (Kasir + Nomor Meja)' },
          { value: 'cafe', label: 'Kafe / Coffee Shop' },
          { value: 'food_court', label: 'Food Court / Kiosk' },
        ],
        corporate: [
          { value: 'retail', label: 'Retail / Toko Barang' },
          { value: 'distributor', label: 'Distributor / Grosir' },
          { value: 'services', label: 'Jasa Profesional' },
        ],
        service: [
          { value: 'electronic', label: 'Servis Elektronik & Gadget (HP/PC/dll)' },
          { value: 'appliance', label: 'Servis Alat Rumah Tangga (AC/Pompa/dll)' },
          { value: 'installation', label: 'Jasa Pemasangan & Instalasi' },
          { value: 'other_repair', label: 'Jasa Servis Lainnya' },
        ],
        automotive: [
          { value: 'car_repair', label: 'Bengkel Mobil' },
          { value: 'motorcycle_repair', label: 'Bengkel Motor' },
          { value: 'car_wash', label: 'Cuci Mobil / Motor (Auto Detailing)' },
        ]
      },
      alamatSearch: this.user.alamat || '',
      showAlamatDropdown: false,
      filteredKabupatens: [],
    };
  },
  computed: {
    formattedJoinDate() {
      if (this.user.created_at) {
        const date = new Date(this.user.created_at);
        const options = {
          weekday: "short",
          year: "numeric",
          month: "2-digit",
          day: "2-digit",
        };
        return date
          .toLocaleDateString("id-GB", options)
          .replace(/,/g, ",")
          .replace(/\//g, "-");
      }
      return "";
    },
    formattedExpDate() {
      if (this.user.exp_date) {
        const date = new Date(this.user.exp_date);
        const options = {
          weekday: "short",
          year: "numeric",
          month: "2-digit",
          day: "2-digit",
        };
        return date
          .toLocaleDateString("id-GB", options)
          .replace(/,/g, ",")
          .replace(/\//g, "-");
      }
      return "";
    },
    isExpiringSoon() {
      if (this.user.exp_date) {
        const expDate = new Date(this.user.exp_date);
        const today = new Date();
        const timeDiff = expDate.getTime() - today.getTime();
        const daysDiff = Math.ceil(timeDiff / (1000 * 60 * 60 * 24)); // Hitung selisih hari

        return daysDiff <= 3; // True jika kurang dari atau sama dengan 3 hari
      }
      return false;
    },
    username() {
      return this.user.name
        ? this.user.name.toLowerCase().replace(/\s+/g, "") // Remove spaces and convert to lowercase
        : "";
    },
    availableSubProfiles() {
      return this.subProfilesMap[this.industry_profile] || [];
    }
  },
  methods: {
    handleIndustryChange() {
      this.industry_sub_profile = ''; // reset sub profile on change
    },
    filterKabupaten() {
      this.showAlamatDropdown = true;
      const query = this.alamatSearch ? this.alamatSearch.toLowerCase() : '';
      if (query.length < 2) {
        // Tampilkan 20 kota default jika belum mengetik apa-apa
        this.filteredKabupatens = this.kabupatens.slice(0, 20);
        return;
      }
      this.filteredKabupatens = this.kabupatens
        .filter(k => k.full_name.toLowerCase().includes(query))
        .slice(0, 20); // Batasi 20 hasil agar tidak berat
    },
    selectKabupaten(kab) {
      this.alamatSearch = kab.full_name;
      this.user.alamat = kab.full_name;
      this.showAlamatDropdown = false;
      this.filteredKabupatens = [];
    },
    copy(kode) {
      // console.log(kode);
      navigator.clipboard.writeText(kode);
      Swal.fire({
        icon: "success",
        title: "Success",
        text: "Kode Referral berhasil disalin!",
      });
    },
    langganan(id, harga, metode) {
      Swal.fire({
        title: "Apakah anda yakin?",
        text: "Anda akan melakukan langganan paket ini!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Ya, Langganan!",
      }).then((result) => {
        if (result.isConfirmed) {
          this.$inertia.post("/langganan", {
            id: id,
            harga: harga,
            metode: metode,
          }, {
            onSuccess: (page) => {
              const snapToken = page.props.flash?.snap_token || page.props.snap_token;
              if (snapToken) {
                window.snap.pay(snapToken, {
                  onSuccess: (result) => {
                    Swal.fire("Berhasil!", "Pembayaran Anda berhasil diproses.", "success").then(() => {
                      window.location.reload();
                    });
                  },
                  onPending: (result) => {
                    Swal.fire("Pending", "Segera selesaikan pembayaran Anda.", "info");
                  },
                  onError: (result) => {
                    Swal.fire("Gagal", "Pembayaran gagal dilakukan.", "error");
                  }
                });
              }
            }
          });
        }
      });
      // this.$inertia.post("/langganan", {
      //     id: id,
      //     harga: harga,
      //     metode: metode
      // });
    },
    formatNumber(value) {
      if (typeof value !== "number") {
        value = parseFloat(value) || 0;
      }
      return `Rp. ${value.toLocaleString("id-ID")},-`;
    },
    headerClass(index) {
      const colors = ["bg-warning", "bg-info", "bg-success"];
      return colors[index % colors.length];
    },
    // Menentukan kelas body berdasarkan index
    bodyClass(index) {
      return index % 2 === 0 ? "bg-secondary text-white" : "bg-dark text-white";
    },
    // Menentukan kelas footer berdasarkan index
    footerClass(index) {
      const colors = [
        "bg-warning text-body-secondary",
        "bg-info text-body-secondary",
        "bg-success text-body-secondary",
      ];
      return colors[index % colors.length];
    },
    renewSubscription() {
      // Logika untuk memperbarui langganan
      this.modalPaket = true;
    },
    async handleAvatarChange(event) {
      const file = event.target.files[0];
      if (!file) return;

      // Validasi file
      if (!file.type.startsWith("image/")) {
        alert("Please upload a valid image file.");
        return;
      }

      if (file.size > 2 * 1024 * 1024) {
        // 2MB
        alert("File size must be less than 2MB.");
        return;
      }

      let formData = new FormData();
      formData.append("avatar", file);
      formData.append("user_id", this.user.id);

      try {
        this.isLoading = true; // Tampilkan loading state

        // Kirim request upload avatar
        await this.$inertia.post("/save-avatar", formData, {
          headers: {
            "Content-Type": "multipart/form-data",
          },
          forceFormData: true,
          onSuccess: (response) => {
            // console.log("Avatar uploaded successfully:", response);
            // Ambil avatar baru dari flash message di Inertia
            this.previewAvatar = "storage/" + response.props.user.avatar;
            // console.log("New Avatar:", this.previewAvatar);
          },
        });
      } catch (error) {
        console.error("Error uploading avatar:", error);
        alert("Failed to upload avatar. Please try again.");
      } finally {
        this.isLoading = false; // Sembunyikan loading state
      }
    },
    handleCoverImageChange(event) {
      const file = event.target.files[0];
      // console.log("Cover Image Changed", file);
      if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
          this.user.cover_image = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    },
    editProfile() {
      this.isEditingProfile = true;
    },
    cancelEdit() {
      this.isEditingProfile = false;
    },
    async saveProfile() {
      try {
        this.isLoading = true;
        const profileData = {
          id: this.user.id,
          name: this.user.name,
          username: this.username,
          phone: this.user.phone,
          email: this.user.email,
          no_rek: this.no_rek,
          alamat: this.user.alamat,
          bank: this.user.bank,
          sapaan: this.user.sapaan,
          panggilan: this.user.panggilan,
          jenis_kelamin: this.user.jenis_kelamin,
          industry_profile: this.industry_profile,
          industry_sub_profile: this.industry_sub_profile,

          // avatar: this.user.avatar,
          // cover_image: this.user.cover_image,
        };

        const response = await axios.post("/save-profile", profileData);

        if (response.status === 200) {
          localStorage.setItem('attendance_system_mode', this.industry_profile);
          localStorage.setItem('industry_sub_profile', this.industry_sub_profile);
          Swal.fire({
            icon: "success",
            title: "Profil & Mode SaaS Disimpan!",
            text: `Profil berhasil disimpan. Sistem AiWhat kini beradaptasi penuh ke mode ${this.getIndustryName(this.industry_profile)}.`,
            confirmButtonColor: "#d97706"
          });
          this.isEditingProfile = false;
          this.$inertia.reload();
        }
      } catch (error) {
        console.error("Error saving profile:", error);
      } finally {
        this.isLoading = false;
      }
    },
    changePasswordModal() {
      this.isChangingPassword = true;
    },
    cancelPasswordChange() {
      // Reset fields if cancel is clicked
      this.oldPassword = "";
      this.newPassword = "";
      this.confirmNewPassword = "";

      this.isChangingPassword = false;
    },
    async savePasswordChange() {
      if (this.newPassword !== this.confirmNewPassword) {
        alert("Password Baru Tidak Sama!");
        return;
      }

      try {
        this.isLoading = true;

        const passwordData = {
          id: this.user.id,
          old_password: this.oldPassword,
          new_password: this.newPassword,
          // name: this.user.name,
          // username: this.username,
          // phone: this.user.phone,
          // email: this.user.email,
        };

        const response = await axios.post("/change-password", passwordData);

        if (response.status === 200) {
          // console.log("1", response.data.message);
          alert("Password changed successfully!");
          this.cancelPasswordChange();
        }
      } catch (error) {
        // console.error(":", error.response.data.message);
        alert(error.response.data.message);
      } finally {
        this.isLoading = false;
      }
    },
    togglePasswordVisibility(field) {
      // Toggle visibility status
      this.passwordVisibility[field] = !this.passwordVisibility[field];
    },
    eyeClass(field) {
      // Menentukan kelas untuk ikon eye
      return this.passwordVisibility[field] ? "fa fa-eye-slash" : "fa fa-eye";
    },
    getIndustryName(profile) {
      const names = {
        corporate: 'Perusahaan / Bisnis / Dagang',
        fnb: 'F&B / Kuliner / Restoran',
        school: 'Pendidikan / Sekolah / Akademi',
        healthcare: 'Jasa Kesehatan / Klinik / Apotek',
        community: 'Komunitas / Sosial / Yayasan',
        hospitality: 'Perhotelan & Kos-Kosan',
        automotive: 'Ototomotif & Bengkel Servis',
        wellness: 'Kebugaran, Salon & Kecantikan'
      };
      return names[profile] || 'Perusahaan / Bisnis / Dagang';
    },
    getIndustryIcon(profile) {
      const icons = {
        corporate: 'fas fa-building text-primary',
        fnb: 'fas fa-utensils text-warning',
        school: 'fas fa-school text-success',
        healthcare: 'fas fa-hospital text-danger',
        community: 'fas fa-users text-info',
        hospitality: 'fas fa-hotel text-warning',
        automotive: 'fas fa-car text-secondary',
        wellness: 'fas fa-dumbbell text-dark'
      };
      return icons[profile] || 'fas fa-building text-primary';
    },
  },
  mounted() {
    // if (Object.keys(this.pakets).length === 0) {
    //     console.log("Pakets adalah objek kosong.");
    // } else {
    // console.log("Pakets:", this.order);
    // }
    // if (this.order.paket === "Trial") {
    //   this.trialButton = true;
    // }
    if (this.user.role_id == 2) {
      if (this.orders && this.orders.paket === "Trial") {
        this.trialButton = true;
      }
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
      if (!e.target.closest('.position-relative')) {
        this.showAlamatDropdown = false;
      }
    });
  },
  beforeUnmount() {
    document.removeEventListener('click', () => {});
  },
};
</script>

<style>
/* Modal Styles for Change Password */
.modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: none;
}

.modal-dialog {
  max-width: 500px;
  margin-left: auto;
  margin-right: auto;
}

.modal-content {
  background: white;
  border-radius: 8px;
  padding: 20px;
}

.modal-header .btn-close {
  background: transparent;
  border: none;
  font-size: 1.5rem;
  color: #000;
}

.btn-sm {
  padding: 5px 10px;
  font-size: 12px;
  border-radius: 8px;
}

.table td {
  word-wrap: break-word;
  overflow-wrap: break-word;
}

.card-body {
  overflow: auto;
}
</style>
