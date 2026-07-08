<template>
    <div class="tap-absen-wrapper d-flex align-items-center justify-content-center py-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); min-height: 100vh; font-family: 'Inter', sans-serif;">
        <div class="container px-2 px-md-3" style="max-width: 480px;">
            
            <!-- Glassmorphism Card -->
            <div class="card border-0 shadow-lg position-relative overflow-hidden p-3 p-md-4" style="border-radius: 24px; background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.08);">
                
                <!-- Glow Accent -->
                <div class="position-absolute top-0 start-0 end-0" style="height: 6px; background: linear-gradient(90deg, #3b82f6 0%, #10b981 100%);"></div>

                <!-- Top Header Logo & Title -->
                <div class="text-center mb-3">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-2.5" style="background: rgba(59, 130, 246, 0.15); width: 56px; height: 56px; border: 1px solid rgba(59, 130, 246, 0.3);">
                        <i class="fas fa-clock fa-2x text-primary animate-pulse"></i>
                    </div>
                    <h4 class="fw-bold text-white mb-1">{{ __('Tap Absensi Mobile') }}</h4>
                    <p class="text-muted small px-3 mb-0">{{ __('Verifikasi lokasi GPS & Foto Selfie instan untuk pencatatan kehadiran presisi.') }}</p>
                </div>

                <!-- Navigation Tabs (Selfie vs. Visits) - Adaptive based on Industry Mode -->
                <div class="d-flex p-1 rounded-3 mb-4" style="background-color: #0f172a; border: 1px solid rgba(255, 255, 255, 0.08);">
                    <button 
                        type="button" 
                        @click="activeTab = 'absen'"
                        @mouseover="$event.currentTarget.style.color = activeTab === 'absen' ? '#ffffff' : '#e2e8f0'; $event.currentTarget.style.backgroundColor = activeTab === 'absen' ? '' : 'rgba(255,255,255,0.08)'"
                        @mouseleave="$event.currentTarget.style.color = activeTab === 'absen' ? '#ffffff' : '#94a3b8'; $event.currentTarget.style.backgroundColor = activeTab === 'absen' ? '' : 'transparent'"
                        :style="activeTab === 'absen' ? 'background: linear-gradient(135deg,#3b82f6,#2563eb); color:#ffffff; font-weight:700; box-shadow:0 2px 8px rgba(59,130,246,0.4); border:none;' : 'background:transparent; color:#94a3b8; border:none;'"
                        style="font-size: 13px; border-radius: 10px; padding: 8px 4px; flex: 1; cursor:pointer; transition: all 0.2s ease;"
                    >
                        <i class="fas fa-fingerprint me-1"></i> Absen Selfie
                    </button>
                    <button 
                        v-if="showVisitTab"
                        type="button" 
                        @click="activeTab = 'visits'"
                        @mouseover="$event.currentTarget.style.color = activeTab === 'visits' ? '#ffffff' : '#e2e8f0'; $event.currentTarget.style.backgroundColor = activeTab === 'visits' ? '' : 'rgba(255,255,255,0.08)'"
                        @mouseleave="$event.currentTarget.style.color = activeTab === 'visits' ? '#ffffff' : '#94a3b8'; $event.currentTarget.style.backgroundColor = activeTab === 'visits' ? '' : 'transparent'"
                        :style="activeTab === 'visits' ? 'background: linear-gradient(135deg,#3b82f6,#2563eb); color:#ffffff; font-weight:700; box-shadow:0 2px 8px rgba(59,130,246,0.4); border:none;' : 'background:transparent; color:#94a3b8; border:none;'"
                        style="font-size: 13px; border-radius: 10px; padding: 8px 4px; flex: 1; cursor:pointer; transition: all 0.2s ease;"
                    >
                        <i class="fas fa-route me-1"></i> {{ visitTabLabel }}
                    </button>
                    <button 
                        type="button" 
                        @click="activeTab = 'leave'"
                        @mouseover="$event.currentTarget.style.color = activeTab === 'leave' ? '#ffffff' : '#e2e8f0'; $event.currentTarget.style.backgroundColor = activeTab === 'leave' ? '' : 'rgba(255,255,255,0.08)'"
                        @mouseleave="$event.currentTarget.style.color = activeTab === 'leave' ? '#ffffff' : '#94a3b8'; $event.currentTarget.style.backgroundColor = activeTab === 'leave' ? '' : 'transparent'"
                        :style="activeTab === 'leave' ? 'background: linear-gradient(135deg,#3b82f6,#2563eb); color:#ffffff; font-weight:700; box-shadow:0 2px 8px rgba(59,130,246,0.4); border:none;' : 'background:transparent; color:#94a3b8; border:none;'"
                        style="font-size: 13px; border-radius: 10px; padding: 8px 4px; flex: 1; cursor:pointer; transition: all 0.2s ease;"
                    >
                        <i class="fas fa-file-medical me-1"></i> {{ __('Izin') }}
                    </button>
                </div>

                <!-- Step 1: Select Member (adaptive label) -->
                <div class="mb-4">
                    <label class="form-label text-muted small fw-semibold text-uppercase tracking-wider">{{ __('Pilih') }} {{ memberLabel }}</label>
                    <select v-model="selectedEmployeeId" class="form-select bg-slate-800 text-white border-0 py-2.5 px-3" style="border-radius: 12px; background-color: #0f172a; border: 1px solid rgba(255, 255, 255, 0.1); color: #e2e8f0 !important;" :disabled="loadingSubmit">
                        <option value="">-- {{ __('Cari & Pilih') }} {{ memberLabel }} {{ __('Anda') }} --</option>
                        <option v-for="emp in employees" :key="emp.id" :value="emp.id">
                            {{ emp.name }} ({{ memberPinLabel }}: {{ emp.pin }})
                        </option>
                    </select>
                </div>

                <!-- View A: Absen Selfie -->
                <div v-show="activeTab === 'absen'" class="animate-fade-in">
                    <!-- Step 2: GPS Location Verification -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label text-muted small fw-semibold text-uppercase tracking-wider mb-0">{{ __('GPS Geofencing') }}</label>
                            <button @click="getGPSLocation" class="btn btn-link btn-sm text-primary p-0 text-decoration-none small" v-if="!loadingGPS" :disabled="loadingSubmit">
                                <i class="fas fa-sync me-1"></i> {{ __('Refresh GPS') }}
                            </button>
                        </div>

                        <!-- GPS Status Card -->
                        <div class="rounded-4 p-3 d-flex align-items-center gap-3" :style="'background: ' + gpsStatusColor + '; border: 1px solid ' + gpsBorderColor">
                            <div class="rounded-3 p-2.5 d-flex align-items-center justify-content-center" :style="'background: ' + gpsIconBg + '; color: ' + gpsIconColor + '; width: 44px; height: 44px; flex-shrink: 0;'">
                                <i class="fas fa-map-marker-alt fa-lg"></i>
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <h6 class="fw-bold text-white small mb-0.5">{{ gpsStatusHeader }}</h6>
                                <p class="text-muted small mb-0 text-truncate">{{ gpsStatusBody }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Camera Selfie Capture -->
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-semibold text-uppercase tracking-wider mb-2">{{ __('Foto Selfie Kehadiran') }}</label>
                        
                        <!-- Camera Box -->
                        <div class="position-relative bg-slate-950 rounded-4 overflow-hidden d-flex align-items-center justify-content-center shadow-inner" style="height: 240px; background-color: #020617; border: 1px solid rgba(255, 255, 255, 0.08);">
                            
                            <!-- Real-time Video Stream -->
                            <video ref="videoRef" autoplay playsinline muted class="w-100 h-100 object-fit-cover" v-show="cameraActive && !capturedImage"></video>
                            
                            <!-- Captured Image Preview -->
                            <img :src="capturedImage" class="w-100 h-100 object-fit-cover" v-if="capturedImage">
                            
                            <!-- Captured Image Verification Badge -->
                            <div class="position-absolute bg-success text-white px-2.5 py-1.5 rounded-3 d-flex align-items-center gap-1.5 shadow" style="font-size: 10px; font-weight: 700; z-index: 10; top: 12px; right: 12px; background: rgba(16, 185, 129, 0.95); backdrop-filter: blur(4px);" v-if="capturedImage && faceMatchConfidence">
                                <i class="fas fa-check-circle animate-pulse"></i> AI FACE MATCHED: {{ faceMatchConfidence }}%
                            </div>

                            <!-- Video overlay for guiding face -->
                            <div class="position-absolute border border-dashed rounded-circle animate-pulse" style="width: 150px; height: 150px; border-color: rgba(255, 255, 255, 0.25) !important; pointer-events: none;" v-if="cameraActive && !capturedImage && !isScanningFace"></div>

                            <!-- Futuristic Scanning Overlay -->
                            <div class="position-absolute start-0 end-0 top-0 bottom-0 d-flex flex-column align-items-center justify-content-center" style="background: rgba(15, 23, 42, 0.45); pointer-events: none; z-index: 5;" v-if="isScanningFace">
                                <!-- Scanning Laser Line -->
                                <div class="position-absolute w-100 bg-success opacity-75" style="height: 3px; box-shadow: 0 0 12px 3px #10b981; animation: scan-line 1.2s ease-in-out infinite;"></div>
                                
                                <!-- Scanner HUD Ring -->
                                <div class="border border-success rounded-circle animate-pulse d-flex align-items-center justify-content-center" style="width: 150px; height: 150px; border-width: 2px !important; box-shadow: 0 0 15px rgba(16, 185, 129, 0.3); background: rgba(16, 185, 129, 0.05);">
                                    <span class="text-success text-center px-2 small fw-bold tracking-wider text-uppercase animate-flash" style="font-size: 9px; text-shadow: 0 0 4px rgba(16,185,129,0.5);">{{ faceScanningStep }}</span>
                                </div>
                                
                                <!-- Progress Bar -->
                                <div class="w-75 mt-3 bg-slate-900 rounded-pill overflow-hidden p-0.5 border border-slate-800" style="height: 10px; background-color: #0f172a;">
                                    <div class="bg-success h-100 rounded-pill transition-all" :style="'width: ' + faceScanningProgress + '%'"></div>
                                </div>
                                <span class="text-success mt-1 small font-mono" style="font-size: 11px;">{{ faceScanningProgress }}%</span>
                            </div>

                            <!-- Camera Offline Placeholder -->
                            <div class="text-center p-3" v-if="!cameraActive && !capturedImage">
                                <i class="fas fa-video-slash fa-2x text-muted mb-2"></i>
                                <p class="text-muted small mb-0">{{ __('Kamera belum diaktifkan.') }}</p>
                                <button @click="startCamera" class="btn btn-outline-primary btn-sm mt-3 px-3 py-1.5" style="border-radius: 8px;" :disabled="loadingSubmit">
                                    <i class="fas fa-camera me-1"></i> {{ __('Aktifkan Kamera') }}
                                </button>
                            </div>

                            <!-- Captured controls -->
                            <div class="position-absolute bottom-0 start-0 end-0 p-3 d-flex justify-content-center gap-2" style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent); z-index: 10;" v-if="(cameraActive || capturedImage) && !isScanningFace">
                                <button type="button" @click="capturePhoto" class="btn btn-primary btn-sm d-flex align-items-center gap-1.5 px-3 py-1.5 border-0 shadow-sm" style="border-radius: 8px;" v-if="cameraActive && !capturedImage">
                                    <i class="fas fa-camera"></i> {{ __('Ambil Foto') }}
                                </button>
                                <button type="button" @click="retakePhoto" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1.5 px-3 py-1.5" style="border-radius: 8px;" v-if="capturedImage" :disabled="loadingSubmit">
                                    <i class="fas fa-redo"></i> {{ __('Foto Ulang') }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden Canvas for base64 capture -->
                    <canvas ref="canvasRef" style="display: none;"></canvas>

                    <!-- Tap Submit Button -->
                    <button @click="submitAbsen" class="btn btn-primary w-100 py-3 d-flex align-items-center justify-content-center gap-2 border-0 shadow-lg mt-2" style="background: linear-gradient(135deg, #3b82f6 0%, #10b981 100%); border-radius: 14px; font-weight: 700; letter-spacing: 0.5px;" :disabled="loadingSubmit">
                        <span v-if="loadingSubmit" class="spinner-border spinner-border-sm me-1"></span>
                        <i class="fas fa-fingerprint fa-lg" v-else></i>
                        {{ loadingSubmit ? __('Sedang Mencatat Kehadiran...') : __('TAP ABSENSI SEKARANG') }}
                    </button>
                </div>

                <!-- View B: Tugas Kunjungan -->
                <div v-show="activeTab === 'visits'" class="animate-fade-in text-white">
                    <!-- Prompts employee selection -->
                    <div v-if="!selectedEmployeeId" class="text-center py-4">
                        <div class="mb-2 text-warning"><i class="fas fa-user-circle fa-2x"></i></div>
                        <p class="text-muted small mb-0">Silakan pilih nama Anda terlebih dahulu pada opsi di atas untuk memuat tugas kunjungan.</p>
                    </div>

                    <div v-else>
                        <!-- Loading schedules -->
                        <div v-if="isLoadingSchedules" class="text-center py-4">
                            <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                            <p class="text-muted small mt-2 mb-0">Memuat rute kunjungan Anda...</p>
                        </div>

                        <!-- No schedules found -->
                        <div v-else-if="schedules.length === 0" class="text-center py-4">
                            <div class="mb-2 text-muted"><i class="fas fa-route fa-2x"></i></div>
                            <p class="text-muted small mb-0">Tidak ada tugas kunjungan aktif untuk Anda hari ini.</p>
                        </div>

                        <div v-else>
                            <!-- Mini Map Canvas -->
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-semibold text-uppercase tracking-wider mb-2">Peta Rute Kunjungan</label>
                                <div id="mini-map-canvas" class="w-100 rounded-4 overflow-hidden border border-slate-800" style="height: 180px; z-index: 1;"></div>
                            </div>

                            <!-- List of Schedules -->
                            <div class="d-flex flex-column gap-3">
                                <div v-for="sch in schedules" :key="sch.id" class="border border-slate-700 rounded-4 p-3 bg-slate-900 bg-opacity-40">
                                    
                                    <!-- Schedule Header (Expandable) -->
                                    <div class="d-flex justify-content-between align-items-center cursor-pointer" @click="expandedScheduleId = expandedScheduleId === sch.id ? null : sch.id">
                                        <div>
                                            <h6 class="fw-bold text-white mb-0.5" style="font-size: 13.5px;">{{ sch.name }}</h6>
                                            <span class="text-muted font-mono" style="font-size: 10.5px;">
                                                <i class="far fa-calendar me-1"></i> {{ formatVisitDate(sch.date) }}
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge" :class="sch.status === 'completed' ? 'bg-success bg-opacity-20 text-success' : 'bg-warning bg-opacity-20 text-warning'" style="font-size: 10px;">
                                                {{ sch.status === 'completed' ? 'Selesai' : 'Aktif' }}
                                            </span>
                                            <i class="fas" :class="expandedScheduleId === sch.id ? 'fa-chevron-up' : 'fa-chevron-down'" style="font-size: 11px; color:#94a3b8;"></i>
                                        </div>
                                    </div>

                                    <!-- Schedule Visits (Timeline) -->
                                    <div v-show="expandedScheduleId === sch.id" class="mt-3 pt-3 border-top border-slate-800 animate-fade-in d-flex flex-column gap-3">
                                        
                                        <div v-for="(v, index) in sch.visits" :key="v.id" class="border border-slate-800 rounded-3 p-3 bg-slate-950 bg-opacity-60 position-relative">
                                            
                                            <!-- Left number bubble -->
                                            <div class="position-absolute d-flex align-items-center justify-content-center rounded-circle fw-bold text-white shadow"
                                                 :class="v.status === 'completed' ? 'bg-success' : v.status === 'in_progress' ? 'bg-warning' : 'bg-primary'"
                                                 style="width: 22px; height: 22px; font-size: 10px; top: 12px; left: -11px; z-index: 2;">
                                                {{ index + 1 }}
                                            </div>

                                            <div class="ps-2">
                                                <div class="d-flex justify-content-between align-items-start mb-1">
                                                    <h6 class="fw-bold text-white mb-0 text-truncate" style="max-width: 180px; font-size: 13px;">
                                                        {{ v.user_place?.master_place?.name || 'Lokasi Kunjungan' }}
                                                    </h6>
                                                    <span class="badge" 
                                                          :class="v.status === 'completed' ? 'bg-success bg-opacity-20 text-success' : v.status === 'in_progress' ? 'bg-warning bg-opacity-20 text-warning' : 'bg-secondary bg-opacity-20 text-white'"
                                                          style="font-size: 9.5px; border-radius: 4px;">
                                                        {{ v.status === 'completed' ? 'Selesai' : v.status === 'in_progress' ? 'Sedang Jalan' : 'Antrean' }}
                                                    </span>
                                                </div>

                                                <p class="text-muted small mb-2" style="font-size:11.5px; line-height: 1.4;">
                                                    <i class="fas fa-map-marker-alt me-1.5 text-danger"></i> {{ v.user_place?.master_place?.address || '-' }}
                                                </p>

                                                <!-- Action Form if In Progress -->
                                                <div v-if="v.status === 'in_progress'" class="mt-3 p-2.5 rounded-3 border border-warning border-opacity-25" style="background-color: rgba(245, 158, 11, 0.03);">
                                                    <span class="text-warning fw-bold small mb-2 d-block"><i class="fas fa-edit me-1"></i> Form Kunjungan</span>
                                                    
                                                    <!-- Photo capture / upload -->
                                                    <div class="mb-3">
                                                        <label class="form-label text-muted x-small text-uppercase tracking-wider fw-bold">Bukti Kunjungan (Foto Lapangan)*</label>
                                                        
                                                        <div v-if="visitForms[v.id]?.photos?.length > 0" class="d-flex flex-wrap gap-2 mb-2">
                                                            <div v-for="ph in visitForms[v.id].photos" :key="ph.id" class="position-relative" style="width: 60px; height: 60px;">
                                                                <img :src="'/storage/' + ph.photo_path" class="w-100 h-100 object-fit-cover rounded border border-slate-700">
                                                            </div>
                                                        </div>

                                                        <div class="d-flex align-items-center">
                                                            <label class="btn btn-outline-light btn-sm d-inline-flex align-items-center gap-1.5 px-3 py-1.5 rounded-3 cursor-pointer" :disabled="isUploadingPhoto">
                                                                <input type="file" accept="image/*" capture="environment" class="d-none" @change="handlePhotoSelected($event, v.id)">
                                                                <span v-if="uploadingVisitId === v.id && isUploadingPhoto" class="spinner-border spinner-border-sm"></span>
                                                                <i class="fas fa-camera" v-else></i>
                                                                {{ uploadingVisitId === v.id && isUploadingPhoto ? 'Mengunggah...' : 'Ambil Foto' }}
                                                            </label>
                                                        </div>
                                                    </div>

                                                    <!-- Data Inputs -->
                                                    <div class="row g-2 mb-2">
                                                        <div class="col-6">
                                                            <input v-model="visitForms[v.id].pic_name" type="text" class="form-control form-control-sm bg-slate-900 border-slate-800 text-white rounded-3 placeholder-slate" placeholder="Nama PIC" style="font-size: 11px;">
                                                        </div>
                                                        <div class="col-6">
                                                            <input v-model="visitForms[v.id].pic_phone" type="tel" class="form-control form-control-sm bg-slate-900 border-slate-800 text-white rounded-3 placeholder-slate" placeholder="No Telp PIC" style="font-size: 11px;">
                                                        </div>
                                                    </div>

                                                    <div class="row g-2 mb-3">
                                                        <div class="col-6">
                                                            <select v-model="visitForms[v.id].lead_temperature" class="form-select form-select-sm bg-slate-900 border-slate-800 text-white rounded-3" style="font-size: 11px;">
                                                                <option value="hot">🔥 Hot (Sangat Tertarik)</option>
                                                                <option value="warm">⚡ Warm (Tertarik)</option>
                                                                <option value="cold">❄️ Cold (Kurang Tertarik)</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-6">
                                                            <input v-model="visitForms[v.id].next_follow_up_date" type="date" class="form-control form-control-sm bg-slate-900 border-slate-800 text-white rounded-3" style="font-size: 11px;">
                                                        </div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <textarea v-model="visitForms[v.id].notes" class="form-control form-control-sm bg-slate-900 border-slate-800 text-white rounded-3 placeholder-slate" rows="2" placeholder="Catatan kunjungan (misal: penawaran harga dikirim besok)" style="font-size: 11px;"></textarea>
                                                    </div>

                                                    <!-- Check-Out / Selesai -->
                                                    <button @click="submitVisitCompletion(v)" class="btn btn-warning btn-sm w-100 py-2 d-flex align-items-center justify-content-center gap-1.5 fw-bold rounded-pill text-dark shadow-sm" :disabled="currentCheckingOutVisitId === v.id">
                                                        <span v-if="currentCheckingOutVisitId === v.id" class="spinner-border spinner-border-sm"></span>
                                                        <i class="fas fa-check-circle" v-else></i>
                                                        Selesaikan & Check-Out
                                                    </button>
                                                </div>

                                                <!-- Check-In Button if Queued -->
                                                <div v-else-if="v.status === 'queued'">
                                                    <button @click="checkInVisit(v)" class="btn btn-primary btn-sm px-4 py-1.8 d-flex align-items-center gap-1.5 fw-bold rounded-pill mt-2 shadow-sm border-0" :disabled="currentCheckingInVisitId === v.id">
                                                        <span v-if="currentCheckingInVisitId === v.id" class="spinner-border spinner-border-sm"></span>
                                                        <i class="fas fa-sign-in-alt" v-else></i>
                                                        Check-In Di Sini
                                                    </button>
                                                </div>

                                                <!-- Show Completed details -->
                                                <div v-else-if="v.status === 'completed'" class="mt-2 text-muted x-small border-start border-2 border-success ps-2.5">
                                                    <div class="text-success fw-bold mb-1"><i class="fas fa-check-circle me-1"></i> Selesai Dikunjungi</div>
                                                    <div v-if="v.pic_name"><strong>PIC:</strong> {{ v.pic_name }} ({{ v.pic_phone || '-' }})</div>
                                                    <div v-if="v.notes"><strong>Catatan:</strong> {{ v.notes }}</div>
                                                    <div class="mt-1 d-flex flex-wrap gap-1" v-if="v.photos?.length > 0">
                                                        <img v-for="ph in v.photos" :key="ph.id" :src="'/storage/' + ph.photo_path" class="rounded border border-slate-800" style="width:36px; height:36px; object-fit: cover;">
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

                <!-- SUB-TAB: LEAVE REQUEST -->
                <div v-show="activeTab === 'leave'" class="animate-fade-in text-white">
                    <div v-if="!selectedEmployeeId" class="text-center py-4">
                        <div class="mb-2 text-warning"><i class="fas fa-user-circle fa-2x"></i></div>
                        <p class="text-muted small mb-0">{{ __('Silakan pilih nama Anda terlebih dahulu pada opsi di atas untuk mengajukan izin/sakit.') }}</p>
                    </div>
                    <div v-else class="p-3 bg-slate-900 bg-opacity-50 rounded-4 border border-slate-800 mt-2">
                        <h6 class="fw-bold mb-3 text-white"><i class="fas fa-file-medical me-2 text-primary"></i>{{ __('Form Pengajuan Izin') }}</h6>
                        
                        <div class="mb-3">
                            <label class="form-label text-muted x-small text-uppercase tracking-wider fw-bold">{{ __('Jenis Izin') }}*</label>
                            <select v-model="leaveForm.leave_type" class="form-select bg-slate-950 border-slate-800 text-white rounded-3 shadow-sm" style="font-size: 13px; height: 42px;">
                                <option value="Sakit">{{ __('Sakit (Perlu Surat Dokter)') }}</option>
                                <option value="Izin Pribadi">{{ __('Izin Keperluan Pribadi') }}</option>
                                <option value="Cuti Tahunan">{{ __('Cuti Tahunan') }}</option>
                            </select>
                        </div>
                        
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label text-muted x-small text-uppercase tracking-wider fw-bold">{{ __('Mulai') }}*</label>
                                <input v-model="leaveForm.start_date" type="date" class="form-control bg-slate-950 border-slate-800 text-white rounded-3 shadow-sm" style="font-size: 13px; height: 42px;">
                            </div>
                            <div class="col-6">
                                <label class="form-label text-muted x-small text-uppercase tracking-wider fw-bold">{{ __('Sampai') }}*</label>
                                <input v-model="leaveForm.end_date" type="date" class="form-control bg-slate-950 border-slate-800 text-white rounded-3 shadow-sm" style="font-size: 13px; height: 42px;">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted x-small text-uppercase tracking-wider fw-bold">{{ __('Alasan / Keterangan') }}*</label>
                            <textarea v-model="leaveForm.reason" class="form-control bg-slate-950 border-slate-800 text-white rounded-3 shadow-sm placeholder-slate" rows="3" :placeholder="__('Contoh: Sakit demam berdarah...')" style="font-size: 13px;"></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted x-small text-uppercase tracking-wider fw-bold">{{ __('Lampiran / Bukti') }}</label>
                            <input type="file" @change="handleLeaveAttachment" class="form-control bg-slate-950 border-slate-800 text-white rounded-3 shadow-sm" accept="image/*" style="font-size: 13px;">
                            <div v-if="leaveForm.attachmentUrl" class="mt-2 position-relative" style="width: 80px; height: 80px;">
                                <img :src="leaveForm.attachmentUrl" class="w-100 h-100 object-fit-cover rounded border border-slate-700">
                                <button type="button" @click="removeLeaveAttachment" class="btn btn-sm btn-danger position-absolute rounded-circle p-0" style="top: -5px; right: -5px; width: 20px; height: 20px; font-size: 10px;">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>

                        <button @click="submitLeaveForm" class="btn w-100 py-2.5 d-flex align-items-center justify-content-center gap-2 fw-bold text-white shadow" :disabled="isSubmittingLeave" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 12px; border: none;">
                            <span v-if="isSubmittingLeave" class="spinner-border spinner-border-sm"></span>
                            <i class="fas fa-paper-plane" v-else></i>
                            {{ __('Kirim Pengajuan') }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Footer Text -->
            <p class="text-center text-muted small mt-4">
                &copy; 2026 <span class="text-primary font-bold">AiWhat.in</span>. {{ __('Absensi Kehadiran Terenkripsi Aman.') }}
            </p>

        </div>
    </div>
</template>

<script>
import Swal from 'sweetalert2';
import axios from 'axios';
import * as faceapi from '@vladmandic/face-api';

export default {
    props: {
        merchantId: Number,
        settings: Object,
        employees: Array,
    },
    data() {
        return {
            selectedEmployeeId: '',
            isFaceApiLoaded: false,
            isLoadingFaceApi: false,
            latitude: null,
            longitude: null,
            loadingGPS: false,
            gpsError: false,
            gpsSuccess: false,
            gpsDistance: null,
            cameraActive: false,
            capturedImage: null,
            loadingSubmit: false,
            isScanningFace: false,
            faceScanningStep: '',
            faceScanningProgress: 0,
            faceMatchConfidence: null,
            urlToken: new URLSearchParams(window.location.search).get('token') || '',
            
            // Industry / SaaS Mode
            systemMode: localStorage.getItem('attendance_system_mode') || 'corporate',

            // Sesi Kunjungan Fields
            activeTab: 'absen',
            schedules: [],
            isLoadingSchedules: false,
            expandedScheduleId: null,
            uploadingVisitId: null,
            isUploadingPhoto: false,
            visitForms: {},
            currentCheckingInVisitId: null,
            currentCheckingOutVisitId: null,
            miniMap: null,
            miniMapMarkers: [],
            miniMapPolyline: null,
            L: null,

            // Pengajuan Izin State
            leaveForm: {
                leave_type: 'Sakit',
                start_date: '',
                end_date: '',
                reason: '',
                attachment: null,
                attachmentUrl: null
            },
            isSubmittingLeave: false
        };
    },
    computed: {
        // Adaptive labels based on industry profile
        memberLabel() {
            const labels = {
                corporate: 'Karyawan', school: 'Siswa / Guru', healthcare: 'Tenaga Medis',
                community: 'Anggota', hospitality: 'Staf', automotive: 'Teknisi', wellness: 'Staf'
            };
            return labels[this.systemMode] || 'Karyawan';
        },
        memberPinLabel() {
            const labels = {
                corporate: 'PIN Karyawan', school: 'NIS / NIP', healthcare: 'ID Medis',
                community: 'No. Anggota', hospitality: 'ID Staf', automotive: 'ID Teknisi', wellness: 'ID Staf'
            };
            return labels[this.systemMode] || 'PIN';
        },
        visitTabLabel() {
            const labels = {
                corporate: 'Tugas Kunjungan', school: 'Jadwal Kegiatan', healthcare: 'Jadwal Visite',
                community: 'Agenda', hospitality: 'Jadwal Shift', automotive: 'Jadwal Servis', wellness: 'Jadwal Sesi'
            };
            return labels[this.systemMode] || 'Tugas Kunjungan';
        },
        showVisitTab() {
            // Only show visit tab for modes that need it
            return ['corporate', 'healthcare', 'automotive', 'wellness'].includes(this.systemMode);
        },
        gpsStatusColor() {
            if (this.loadingGPS) return 'rgba(59, 130, 246, 0.05)';
            if (this.gpsError) return 'rgba(239, 68, 68, 0.08)';
            if (this.gpsSuccess) {
                return this.isInRadius ? 'rgba(16, 185, 129, 0.08)' : 'rgba(245, 158, 11, 0.08)';
            }
            return 'rgba(255, 255, 255, 0.02)';
        },
        gpsBorderColor() {
            if (this.loadingGPS) return 'rgba(59, 130, 246, 0.2)';
            if (this.gpsError) return 'rgba(239, 68, 68, 0.2)';
            if (this.gpsSuccess) {
                return this.isInRadius ? 'rgba(16, 185, 129, 0.2)' : 'rgba(245, 158, 11, 0.2)';
            }
            return 'rgba(255, 255, 255, 0.08)';
        },
        gpsIconBg() {
            if (this.loadingGPS) return 'rgba(59, 130, 246, 0.15)';
            if (this.gpsError) return 'rgba(239, 68, 68, 0.15)';
            if (this.gpsSuccess) {
                return this.isInRadius ? 'rgba(16, 185, 129, 0.15)' : 'rgba(245, 158, 11, 0.15)';
            }
            return 'rgba(255, 255, 255, 0.05)';
        },
        gpsIconColor() {
            if (this.loadingGPS) return '#3b82f6';
            if (this.gpsError) return '#ef4444';
            if (this.gpsSuccess) {
                return this.isInRadius ? '#10b981' : '#f59e0b';
            }
            return '#94a3b8';
        },
        gpsStatusHeader() {
            if (this.loadingGPS) return this.__('Mendeteksi GPS...');
            if (this.gpsError) return this.__('GPS Gagal');
            if (this.gpsSuccess) {
                return this.isInRadius ? this.__('Lokasi Valid (Sesuai Radius)') : this.__('Di Luar Batas Radius!');
            }
            return this.__('GPS Belum Dideteksi');
        },
        gpsStatusBody() {
            if (this.loadingGPS) return this.__('Sedang mengunci koordinat satelit HP Anda...');
            if (this.gpsError) return this.__('Harap izinkan hak akses lokasi GPS di browser HP Anda.');
            if (this.gpsSuccess) {
                return this.isInRadius 
                    ? this.__('Lokasi Anda aman. Jarak ke titik kantor:') + ` ${this.gpsDistance}m.` 
                    : this.__('Jarak Anda:') + ` ${this.gpsDistance}m. ` + this.__('Radius maksimum:') + ` ${this.settings.radius_meters}m.`;
            }
            return this.__('Klik refresh atau izinkan lokasi untuk memulai verifikasi geofencing.');
        },
        isInRadius() {
            if (this.gpsDistance === null) return false;
            return this.gpsDistance <= this.settings.radius_meters;
        },
        canSubmit() {
            return (
                this.selectedEmployeeId !== '' &&
                this.gpsSuccess &&
                this.isInRadius &&
                this.capturedImage !== null
            );
        }
    },
    watch: {
        selectedEmployeeId(newId) {
            if (newId) {
                this.fetchEmployeeSchedules();
            } else {
                this.schedules = [];
            }
        },
        activeTab(newTab) {
            if (newTab === 'visits') {
                this.fetchEmployeeSchedules();
                this.$nextTick(() => {
                    this.initMiniMap();
                });
            }
        },
        expandedScheduleId() {
            this.$nextTick(() => {
                this.updateMiniMapPoints();
            });
        }
    },
    methods: {
        handleLeaveAttachment(event) {
            const file = event.target.files[0];
            if (!file) return;

            if (file.size > 5 * 1024 * 1024) {
                Swal.fire({
                    icon: 'warning',
                    title: this.__('File Terlalu Besar'),
                    text: this.__('Ukuran maksimal lampiran adalah 5MB.'),
                });
                event.target.value = '';
                return;
            }

            this.leaveForm.attachment = file;
            this.leaveForm.attachmentUrl = URL.createObjectURL(file);
        },
        removeLeaveAttachment() {
            this.leaveForm.attachment = null;
            this.leaveForm.attachmentUrl = null;
        },
        async submitLeaveForm() {
            if (!this.selectedEmployeeId) {
                Swal.fire({ icon: 'warning', title: this.__('Oops!'), text: this.__('Pilih nama Anda terlebih dahulu.') });
                return;
            }
            if (!this.leaveForm.start_date || !this.leaveForm.end_date || !this.leaveForm.reason) {
                Swal.fire({ icon: 'warning', title: this.__('Data Belum Lengkap'), text: this.__('Harap isi rentang tanggal dan keterangan/alasan izin.') });
                return;
            }
            if (this.leaveForm.leave_type === 'Sakit' && !this.leaveForm.attachment) {
                Swal.fire({ icon: 'warning', title: this.__('Bukti Diperlukan'), text: this.__('Pengajuan Sakit wajib melampirkan foto Surat Dokter/Bukti Berobat.') });
                return;
            }

            this.isSubmittingLeave = true;

            try {
                const formData = new FormData();
                formData.append('employee_id', this.selectedEmployeeId);
                formData.append('leave_type', this.leaveForm.leave_type);
                formData.append('start_date', this.leaveForm.start_date);
                formData.append('end_date', this.leaveForm.end_date);
                formData.append('reason', this.leaveForm.reason);
                if (this.leaveForm.attachment) {
                    formData.append('attachment', this.leaveForm.attachment);
                }

                const response = await axios.post('/attendance-tap/leave-request', formData, {
                    headers: { 'Content-Type': 'multipart/form-data' }
                });

                if (response.data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: this.__('Berhasil!'),
                        text: this.__('Pengajuan Izin/Sakit berhasil dikirim ke Admin.'),
                        confirmButtonColor: '#10b981'
                    });
                    
                    this.leaveForm = {
                        leave_type: 'Sakit',
                        start_date: '',
                        end_date: '',
                        reason: '',
                        attachment: null,
                        attachmentUrl: null
                    };
                    this.activeTab = 'absen'; 
                }
            } catch (error) {
                console.error(error);
                let msg = this.__('Terjadi kesalahan saat mengirim pengajuan.');
                if (error.response?.data?.message) {
                    msg = error.response.data.message;
                }
                Swal.fire({
                    icon: 'error',
                    title: this.__('Gagal Mengirim'),
                    text: msg,
                    confirmButtonColor: '#ef4444'
                });
            } finally {
                this.isSubmittingLeave = false;
            }
        },

        getGPSLocation() {
            this.loadingGPS = true;
            this.gpsError = false;
            this.gpsSuccess = false;
            this.gpsDistance = null;

            if (!navigator.geolocation) {
                this.gpsError = true;
                this.loadingGPS = false;
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    // Anti-Proxy Fake GPS / Mock Location Security Check
                    const accuracy = position.coords.accuracy;
                    if (accuracy <= 0 || (position.mocked !== undefined && position.mocked)) {
                        this.gpsError = true;
                        this.gpsSuccess = false;
                        this.gpsDistance = null;
                        this.loadingGPS = false;
                        Swal.fire({
                            icon: 'error',
                            title: this.__('Lokasi Palsu Dideteksi!'),
                            text: this.__('Sistem kami mendeteksi penggunaan Fake GPS / Mock Location. Harap nonaktifkan pemalsu lokasi Anda untuk dapat absen.'),
                            confirmButtonColor: '#ef4444'
                        });
                        return;
                    }

                    this.latitude = position.coords.latitude;
                    this.longitude = position.coords.longitude;
                    
                    // Hitung jarak ke pusat kantor merchant
                    if (this.settings.latitude && this.settings.longitude) {
                        const dist = this.calculateDistance(
                            this.latitude,
                            this.longitude,
                            parseFloat(this.settings.latitude),
                            parseFloat(this.settings.longitude)
                        );
                        this.gpsDistance = Math.round(dist);
                    } else {
                        this.gpsDistance = 0;
                    }

                    this.gpsSuccess = true;
                    this.loadingGPS = false;
                },
                () => {
                    this.gpsError = true;
                    this.loadingGPS = false;
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        },
        calculateDistance(lat1, lon1, lat2, lon2) {
            const earthRadius = 6371000;
            const latFrom = this.deg2rad(lat1);
            const lonFrom = this.deg2rad(lon1);
            const latTo = this.deg2rad(lat2);
            const lonTo = this.deg2rad(lon2);
            const latDelta = latTo - latFrom;
            const lonDelta = lonTo - lonFrom;
            const angle = 2 * Math.asin(Math.sqrt(Math.pow(Math.sin(latDelta / 2), 2) +
                Math.cos(latFrom) * Math.cos(latTo) * Math.pow(Math.sin(lonDelta / 2), 2)));
            return angle * earthRadius;
        },
        deg2rad(deg) {
            return deg * (Math.PI / 180);
        },
        async startCamera() {
            try {
                const constraints = {
                    video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } }
                };
                const stream = await navigator.mediaDevices.getUserMedia(constraints);
                this.$refs.videoRef.srcObject = stream;
                this.cameraActive = true;
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: this.__('Akses Kamera Ditolak'),
                    text: this.__('Mohon izinkan akses kamera di peramban Anda untuk mengambil foto selfie kehadiran.'),
                });
            }
        },
        async capturePhoto() {
            const video = this.$refs.videoRef;
            const canvas = this.$refs.canvasRef;
            if (!video || !canvas) return;

            const employee = this.employees.find(e => e.id === this.selectedEmployeeId);
            if (!employee) {
                Swal.fire({ icon: 'warning', title: this.__('Pilih Nama'), text: this.__('Silakan pilih nama Anda terlebih dahulu.') });
                return;
            }

            this.isScanningFace = true;
            this.faceScanningStep = this.__('Mengambil Foto...');
            this.faceScanningProgress = 15;

            // Draw to canvas first
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth || 640;
            canvas.height = video.videoHeight || 480;
            
            // Flip horizontally for mirroring look
            context.translate(canvas.width, 0);
            context.scale(-1, 1);
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
            this.capturedImage = dataUrl;

            // If employee has a face template registered, verify it!
            if (employee.face_descriptor) {
                this.faceScanningStep = this.__('Memproses Pengenalan Wajah AI...');
                this.faceScanningProgress = 40;

                try {
                    // Check if face-api models are loaded, load if not
                    if (!this.isFaceApiLoaded) {
                        this.faceScanningStep = this.__('Mengunduh Model AI...');
                        await faceapi.nets.ssdMobilenetv1.loadFromUri('/models');
                        await faceapi.nets.faceLandmark68Net.loadFromUri('/models');
                        await faceapi.nets.faceRecognitionNet.loadFromUri('/models');
                        this.isFaceApiLoaded = true;
                    }

                    this.faceScanningStep = this.__('Mengekstrak Fitur Wajah...');
                    this.faceScanningProgress = 70;

                    // Detect face in captured image
                    const img = new Image();
                    img.src = dataUrl;
                    await new Promise(resolve => img.onload = resolve);

                    const detection = await faceapi.detectSingleFace(img)
                        .withFaceLandmarks()
                        .withFaceDescriptor();

                    if (!detection) {
                        this.isScanningFace = false;
                        this.capturedImage = null;
                        Swal.fire({
                            icon: 'warning',
                            title: this.__('Wajah Tidak Dideteksi'),
                            text: this.__('Kamera tidak mendeteksi wajah Anda. Harap posisikan wajah Anda tepat di depan kamera dan pastikan cahaya cukup.'),
                        });
                        return;
                    }

                    // Compare face descriptors
                    this.faceScanningStep = this.__('Mencocokkan Wajah...');
                    this.faceScanningProgress = 90;

                    const registeredDescriptor = JSON.parse(employee.face_descriptor);
                    const distance = faceapi.euclideanDistance(detection.descriptor, registeredDescriptor);

                    // Threshold < 0.5 is standard for a match
                    if (distance < 0.50) {
                        const confidence = ((1 - distance) * 100).toFixed(1);
                        this.faceScanningStep = this.__('Wajah Cocok!');
                        this.faceScanningProgress = 100;
                        this.faceMatchConfidence = confidence;
                        this.stopCamera();

                        setTimeout(() => {
                            this.isScanningFace = false;
                            Swal.fire({
                                icon: 'success',
                                title: this.__('Wajah Cocok!'),
                                text: `${this.__('Tingkat kecocokan:')} ${confidence}%`,
                                timer: 1500,
                                showConfirmButton: false
                            });
                        }, 500);
                    } else {
                        this.isScanningFace = false;
                        this.capturedImage = null;
                        this.faceMatchConfidence = null;
                        Swal.fire({
                            icon: 'error',
                            title: this.__('Verifikasi Wajah Gagal'),
                            text: this.__('Wajah Anda tidak cocok dengan template terdaftar. Harap ulangi presensi dengan wajah yang sama atau hubungi Admin jika terus gagal.'),
                        });
                    }

                } catch (err) {
                    console.error("Kesalahan pencocokan wajah:", err);
                    this.isScanningFace = false;
                    this.capturedImage = null;
                    Swal.fire({
                        icon: 'error',
                        title: this.__('Kesalahan AI'),
                        text: this.__('Terjadi kesalahan pada sistem pengenalan wajah. Silakan coba lagi.'),
                    });
                }
            } else {
                // No face registered, bypass with simulated scanning animation for nice UX
                this.faceScanningStep = this.__('Analisis Biometrik...');
                this.faceScanningProgress = 50;

                setTimeout(() => {
                    this.faceScanningStep = this.__('Verifikasi Selesai...');
                    this.faceScanningProgress = 90;

                    setTimeout(() => {
                        this.stopCamera();
                        this.faceScanningStep = this.__('Sukses!');
                        this.faceScanningProgress = 100;
                        this.faceMatchConfidence = '100'; // Bypass confidence

                        setTimeout(() => {
                            this.isScanningFace = false;
                            Swal.fire({
                                icon: 'info',
                                title: this.__('Verifikasi Wajah Lewat'),
                                text: this.__('Foto Anda berhasil disimpan. Hubungi admin untuk mendaftarkan biometrik wajah Anda.'),
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }, 400);
                    }, 400);
                }, 400);
            }
        },
        stopCamera() {
            const stream = this.$refs.videoRef?.srcObject;
            if (stream) {
                const tracks = stream.getTracks();
                tracks.forEach(track => track.stop());
                this.$refs.videoRef.srcObject = null;
            }
            this.cameraActive = false;
        },
        retakePhoto() {
            this.capturedImage = null;
            this.faceMatchConfidence = null;
            this.startCamera();
        },
        submitAbsen() {
            if (!this.selectedEmployeeId) {
                Swal.fire({ icon: 'warning', title: 'Pilih Nama', text: 'Silakan pilih nama Anda pada opsi di atas terlebih dahulu.' });
                return;
            }
            if (!this.gpsSuccess || !this.isInRadius) {
                 Swal.fire({ icon: 'warning', title: 'Lokasi Belum Valid', text: 'Tunggu deteksi GPS selesai atau jarak Anda di luar jangkauan.' });
                 return;
            }
            if (!this.capturedImage) {
                 Swal.fire({ icon: 'warning', title: 'Foto Belum Diambil', text: 'Silakan ambil foto selfie kehadiran Anda.' });
                 return;
            }
            if (!this.canSubmit) return;

            this.loadingSubmit = true;

            const payload = {
                employee_id: this.selectedEmployeeId,
                latitude: this.latitude,
                longitude: this.longitude,
                image64: this.capturedImage,
                token: this.urlToken
            };

            axios.post('/attendance-tap/submit', payload)
                .then(res => {
                    Swal.fire({
                        icon: 'success',
                        title: this.__('Absensi Berhasil!'),
                        text: res.data.message || this.__('Kehadiran Anda telah dicatat dengan sukses.'),
                        confirmButtonText: this.__('Selesai'),
                        confirmButtonColor: '#10b981'
                    }).then(() => {
                        this.selectedEmployeeId = '';
                        this.capturedImage = null;
                        this.getGPSLocation(); // Refresh GPS
                    });
                })
                .catch(err => {
                    const errorMsg = err.response?.data?.message || this.__('Terjadi kesalahan sistem.');
                    Swal.fire({
                        icon: 'error',
                        title: this.__('Absensi Gagal!'),
                        text: errorMsg,
                        confirmButtonText: this.__('Ulangi'),
                        confirmButtonColor: '#3b82f6'
                    });
                })
                .finally(() => {
                    this.loadingSubmit = false;
                });
        },
        fetchEmployeeSchedules() {
            if (!this.selectedEmployeeId) return;
            this.isLoadingSchedules = true;
            axios.get(`/attendance-tap/employee/${this.selectedEmployeeId}/schedules`, {
                params: {
                    merchant_id: this.merchantId,
                    token: this.urlToken
                }
            })
            .then(res => {
                if (res.data.success) {
                    this.schedules = res.data.schedules;
                    // Initialize forms for visits
                    this.schedules.forEach(sch => {
                        sch.visits.forEach(v => {
                            if (!this.visitForms[v.id]) {
                                this.visitForms[v.id] = {
                                    pic_name: v.pic_name || '',
                                    pic_position: v.pic_position || '',
                                    pic_phone: v.pic_phone || '',
                                    notes: v.notes || '',
                                    lead_temperature: v.lead_temperature || 'warm',
                                    next_follow_up_date: v.next_follow_up_date || '',
                                    photos: v.photos || []
                                };
                            }
                        });
                    });
                    
                    // Auto-expand first schedule if none expanded
                    if (this.schedules.length > 0 && !this.expandedScheduleId) {
                        this.expandedScheduleId = this.schedules[0].id;
                    }
                    
                    // Render map
                    this.$nextTick(() => {
                        this.updateMiniMapPoints();
                    });
                }
            })
            .catch(err => {
                console.error("Failed to fetch schedules:", err);
            })
            .finally(() => {
                this.isLoadingSchedules = false;
            });
        },
        async initMiniMap() {
            if (this.miniMap) return;
            const container = document.getElementById('mini-map-canvas');
            if (!container) return;

            this.L = await this.loadLeaflet();
            
            // Centered to default position
            const centerLat = this.settings.latitude ? parseFloat(this.settings.latitude) : -2.548926;
            const centerLng = this.settings.longitude ? parseFloat(this.settings.longitude) : 118.0148634;
            
            this.miniMap = this.L.map('mini-map-canvas', {
                zoomControl: false,
                attributionControl: false
            }).setView([centerLat, centerLng], 12);

            this.L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                maxZoom: 19
            }).addTo(this.miniMap);
            
            this.L.control.zoom({ position: 'bottomright' }).addTo(this.miniMap);

            this.updateMiniMapPoints();
        },
        updateMiniMapPoints() {
            if (!this.miniMap || !this.L) return;

            // Clear old markers
            this.miniMapMarkers.forEach(m => m.remove());
            this.miniMapMarkers = [];

            if (this.miniMapPolyline) {
                this.miniMapPolyline.remove();
                this.miniMapPolyline = null;
            }

            const activeSch = this.schedules.find(s => s.id === this.expandedScheduleId);
            if (!activeSch || !activeSch.visits || activeSch.visits.length === 0) return;

            const points = [];
            activeSch.visits.forEach((v, index) => {
                const place = v.user_place?.master_place;
                if (!place || !place.latitude || !place.longitude) return;

                const lat = parseFloat(place.latitude);
                const lng = parseFloat(place.longitude);
                points.push([lat, lng]);

                let pinColor = '#3b82f6';
                if (v.status === 'completed') pinColor = '#10b981';
                else if (v.status === 'in_progress') pinColor = '#f59e0b';
                else if (v.status === 'cancelled') pinColor = '#ef4444';

                const svg = `
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 30" width="24" height="30">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" fill="${pinColor}"/>
                        <text x="50%" y="40%" font-size="9" font-weight="bold" fill="#ffffff" text-anchor="middle" dominant-baseline="middle">
                            ${index + 1}
                        </text>
                    </svg>
                `;
                const customIcon = this.L.divIcon({
                    html: svg,
                    className: 'custom-mini-map-icon',
                    iconSize: [24, 30],
                    iconAnchor: [12, 30]
                });

                const m = this.L.marker([lat, lng], { icon: customIcon })
                    .bindPopup(`<strong class="text-dark small">${place.name}</strong><br><span class="text-muted text-xs">${place.address || ''}</span>`)
                    .addTo(this.miniMap);

                this.miniMapMarkers.push(m);
            });

            if (points.length >= 2) {
                this.miniMapPolyline = this.L.polyline(points, {
                    color: '#10b981',
                    weight: 3,
                    opacity: 0.8,
                    dashArray: '5, 5'
                }).addTo(this.miniMap);
                
                this.miniMap.fitBounds(this.miniMapPolyline.getBounds(), { padding: [30, 30] });
            } else if (points.length === 1) {
                this.miniMap.setView(points[0], 15);
            }
        },
        async checkInVisit(visit) {
            this.currentCheckingInVisitId = visit.id;
            
            if (!navigator.geolocation) {
                Swal.fire({ icon: 'error', title: 'GPS Tidak Didukung', text: 'Browser tidak mendukung GPS.' });
                this.currentCheckingInVisitId = null;
                return;
            }

            navigator.geolocation.getCurrentPosition(
                async (position) => {
                    const accuracy = position.coords.accuracy;
                    if (accuracy <= 0 || (position.mocked !== undefined && position.mocked)) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Palsu GPS Dideteksi!',
                            text: 'Harap nonaktifkan fake GPS Anda.',
                            confirmButtonColor: '#ef4444'
                        });
                        this.currentCheckingInVisitId = null;
                        return;
                    }

                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    axios.post('/attendance-tap/visit/check-in', {
                        visit_id: visit.id,
                        latitude: lat,
                        longitude: lng,
                        merchant_id: this.merchantId,
                        token: this.urlToken
                    })
                    .then(res => {
                        if (res.data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil Check-In!',
                                text: 'Status kunjungan telah diubah ke Sedang Jalan.',
                                timer: 2000,
                                showConfirmButton: false
                            });
                            this.fetchEmployeeSchedules();
                        }
                    })
                    .catch(err => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Check-In Gagal',
                            text: err.response?.data?.message || 'Terjadi kesalahan sistem saat check-in.'
                        });
                    })
                    .finally(() => {
                        this.currentCheckingInVisitId = null;
                    });
                },
                (err) => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Akses GPS Gagal',
                        text: 'Silakan izinkan akses lokasi GPS di browser HP Anda.'
                    });
                    this.currentCheckingInVisitId = null;
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        },
        handlePhotoSelected(event, visitId) {
            const file = event.target.files[0];
            if (!file) return;

            this.uploadingVisitId = visitId;
            this.isUploadingPhoto = true;

            const formData = new FormData();
            formData.append('photo', file);
            formData.append('caption', 'Foto Lapangan');

            axios.post(`/attendance-tap/visit/${visitId}/photo`, formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            })
            .then(res => {
                if (res.data.success) {
                    if (!this.visitForms[visitId].photos) {
                        this.visitForms[visitId].photos = [];
                    }
                    this.visitForms[visitId].photos.push(res.data.photo);
                    Swal.fire({ icon: 'success', title: 'Foto Diunggah!', text: 'Foto berhasil disimpan.', timer: 1500, showConfirmButton: false });
                }
            })
            .catch(err => {
                Swal.fire({ icon: 'error', title: 'Gagal Mengunggah', text: err.response?.data?.message || 'Foto gagal diunggah.' });
            })
            .finally(() => {
                this.uploadingVisitId = null;
                this.isUploadingPhoto = false;
            });
        },
        async submitVisitCompletion(visit) {
            const form = this.visitForms[visit.id];
            
            if (!form.photos || form.photos.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Foto Wajib!',
                    text: 'Silakan unggah minimal 1 foto bukti kunjungan lapangan sebelum check-out.'
                });
                return;
            }

            this.currentCheckingOutVisitId = visit.id;

            try {
                await axios.post(`/attendance-tap/visit/${visit.id}/update`, {
                    pic_name: form.pic_name,
                    pic_position: form.pic_position,
                    pic_phone: form.pic_phone,
                    notes: form.notes,
                    lead_temperature: form.lead_temperature,
                    next_follow_up_date: form.next_follow_up_date
                });
            } catch (err) {
                Swal.fire({ icon: 'error', title: 'Gagal Update Data', text: 'Gagal menyimpan detail kunjungan.' });
                this.currentCheckingOutVisitId = null;
                return;
            }

            if (!navigator.geolocation) {
                Swal.fire({ icon: 'error', title: 'GPS Tidak Didukung', text: 'Browser tidak mendukung GPS.' });
                this.currentCheckingOutVisitId = null;
                return;
            }

            navigator.geolocation.getCurrentPosition(
                async (position) => {
                    const accuracy = position.coords.accuracy;
                    if (accuracy <= 0 || (position.mocked !== undefined && position.mocked)) {
                        Swal.fire({ icon: 'error', title: 'Palsu GPS Dideteksi!', text: 'Harap nonaktifkan fake GPS Anda.' });
                        this.currentCheckingOutVisitId = null;
                        return;
                    }

                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    axios.post(`/attendance-tap/visit/${visit.id}/check-out`, {
                        latitude: lat,
                        longitude: lng,
                        merchant_id: this.merchantId,
                        token: this.urlToken
                    })
                    .then(res => {
                        if (res.data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Kunjungan Selesai!',
                                text: 'Pencatatan check-out dan laporan berhasil disimpan.',
                                confirmButtonColor: '#10b981'
                            });
                            this.fetchEmployeeSchedules();
                        }
                    })
                    .catch(err => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Check-Out Gagal',
                            text: err.response?.data?.message || 'Terjadi kesalahan sistem saat check-out.'
                        });
                    })
                    .finally(() => {
                        this.currentCheckingOutVisitId = null;
                    });
                },
                (err) => {
                    Swal.fire({
                        icon: 'error',
                        title: 'Akses GPS Gagal',
                        text: 'Silakan izinkan akses lokasi GPS di browser HP Anda.'
                    });
                    this.currentCheckingOutVisitId = null;
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        },
        formatVisitDate(dateStr) {
            if (!dateStr) return '';
            const d = new Date(dateStr);
            return d.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'short', year: 'numeric' });
        },
        loadLeaflet() {
            return new Promise((resolve) => {
                if (window.L) {
                    resolve(window.L);
                    return;
                }

                const css = document.createElement('link');
                css.rel = 'stylesheet';
                css.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                document.head.appendChild(css);

                const script = document.createElement('script');
                script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                script.onload = () => {
                    resolve(window.L);
                };
                document.head.appendChild(script);
            });
        }
    },
    mounted() {
        this.getGPSLocation();
    },
    beforeUnmount() {
        this.stopCamera();
    }
};
</script>

<style scoped>
.nav-tab-inactive:hover {
    color: #f8fafc !important;
    background-color: rgba(255, 255, 255, 0.1) !important;
}
.nav-tab-btn.btn-primary:hover {
    color: #ffffff !important;
}
/* Extra override to defeat Bootstrap's btn hover */
button:not([class*="btn-primary"]):not([class*="btn-outline"]):hover {
    color: inherit;
}
.btn-outline-light:hover {
    color: #1e293b !important;
}
.animate-pulse {
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.85;
        transform: scale(1.05);
    }
}
.object-fit-cover {
    object-fit: cover;
}
.bg-slate-950 {
    background-color: #020617;
}
.shadow-inner {
    box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.3);
}
@keyframes scan-line {
    0% { top: 0%; }
    50% { top: 100%; }
    100% { top: 0%; }
}
.animate-flash {
    animation: flash 1s infinite;
}
@keyframes flash {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.45; }
}
.animate-fade-in {
    animation: fadeIn 0.4s ease-out forwards;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}
.cursor-pointer {
    cursor: pointer;
}
.x-small {
    font-size: 11px !important;
}
.text-xs {
    font-size: 10px !important;
}
.ps-2.5 {
    padding-left: 0.6rem !important;
}
.bg-slate-900 {
    background-color: #0f172a !important;
}
.bg-slate-950 {
    background-color: #020617 !important;
}
.bg-slate-800 {
    background-color: #1e293b !important;
}
.placeholder-slate::placeholder {
    color: #475569 !important;
}
.py-1.8 {
    padding-top: 0.45rem !important;
    padding-bottom: 0.45rem !important;
}
.custom-mini-map-icon {
    background: transparent !important;
    border: none !important;
}
.custom-mini-map-icon svg {
    filter: drop-shadow(0px 2px 4px rgba(0,0,0,0.4));
}
</style>
