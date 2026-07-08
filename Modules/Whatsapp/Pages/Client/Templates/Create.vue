<template>
    <PortalLayout>
        <div class="container-fluid pb-5">
            <!-- HERO HEADER -->
            <div class="rounded-4 mb-4 px-3 px-md-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-3"
                 style="background:linear-gradient(135deg,#1e1b4b 0%,#312e81 50%,#4338ca 100%);box-shadow:0 8px 32px rgba(67,56,202,0.25);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:42px;height:42px;background:rgba(255,255,255,0.15);flex-shrink:0;">
                         <i class="fas fa-magic" style="color:#c7d2fe;font-size:1.15rem;"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold text-white">{{ __('Buat Template Baru') }}</h4>
                        <div class="x-small text-white-50">{{ __('Kirim pengajuan ke Meta API — Sesuai Standar Resmi WhatsApp Business') }}</div>
                    </div>
                </div>
                <div>
                    <Link :href="route('client.portal.templates')" class="btn btn-sm btn-outline-light rounded-pill px-3 py-2 fw-semibold d-flex align-items-center gap-1 border-opacity-50">
                        <i class="fa fa-arrow-left"></i> {{ __('Kembali') }}
                    </Link>
                </div>
            </div>

            <div class="row g-4">
                <!-- =========== Form Builder =========== -->
                <div class="col-lg-7 col-xl-8">
                    <form @submit.prevent="submitTemplate">

                        <!-- 1. Pengaturan Dasar -->
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-3 border-bottom pb-2 d-flex align-items-center gap-2">
                                    <span class="step-badge">1</span>
                                    {{ __('Pengaturan Dasar') }}
                                </h6>
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label fw-medium small text-muted d-flex align-items-center gap-1">
                                            {{ __('Nama Template') }} <span class="text-danger">*</span>
                                            <span class="tip" data-tip="Nama unik yang didaftarkan ke Meta. Format: huruf_kecil_tanpa_spasi. Contoh: tagihan_bulanan_01. TIDAK bisa diubah setelah diajukan."><i class="fas fa-question-circle text-primary" style="font-size:11px;cursor:help;"></i></span>
                                        </label>
                                        <input type="text" v-model="form.name" class="form-control form-control-lg rounded-3 bg-light"
                                               placeholder="contoh: tagihan_bulanan_01" required @input="validateName">
                                        <div class="form-text x-small text-muted">Huruf kecil, angka, underscore (_) — tanpa spasi.</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-medium small text-muted d-flex align-items-center gap-1">
                                            {{ __('Kategori') }} <span class="text-danger">*</span>
                                            <span class="tip" data-tip="Marketing: promosi & penawaran. Utility: notifikasi transaksi. Authentication: kirim OTP. Mempengaruhi tarif per pesan Meta."><i class="fas fa-question-circle text-primary" style="font-size:11px;cursor:help;"></i></span>
                                        </label>
                                        <select v-model="form.category" class="form-select form-select-lg rounded-3 bg-light" required @change="onCategoryChange">
                                            <option value="MARKETING">Marketing</option>
                                            <option value="UTILITY">Utility (Notifikasi)</option>
                                            <option value="AUTHENTICATION">Authentication (OTP)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-medium small text-muted d-flex align-items-center gap-1">
                                            {{ __('Bahasa') }} <span class="text-danger">*</span>
                                            <span class="tip" data-tip="Pastikan isi pesan sesuai bahasa yang dipilih agar lolos review Meta."><i class="fas fa-question-circle text-primary" style="font-size:11px;cursor:help;"></i></span>
                                        </label>
                                        <select v-model="form.language" class="form-select form-select-lg rounded-3 bg-light" required>
                                            <option value="id">Indonesian (id)</option>
                                            <option value="en_US">English (en_US)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ======= AUTHENTICATION MODE ======= -->
                        <template v-if="form.category === 'AUTHENTICATION'">
                            <!-- Auth Info Banner -->
                            <div class="alert border-0 rounded-4 mb-4 d-flex align-items-start gap-3" style="background:linear-gradient(135deg,#fef3c7,#fde68a);">
                                <i class="fas fa-shield-alt text-amber mt-1" style="font-size:1.4rem;color:#d97706;"></i>
                                <div>
                                    <div class="fw-bold" style="color:#92400e;">Mode Authentication (OTP)</div>
                                    <div class="small" style="color:#78350f;">Template OTP memiliki format khusus dari Meta. Anda hanya perlu mengisi teks body, lalu pilih tipe tombol OTP. Header dan Footer tidak diperlukan.</div>
                                </div>
                            </div>

                            <!-- Auth Body -->
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3 border-bottom pb-2 d-flex align-items-center gap-2">
                                        <span class="step-badge">2</span>
                                        Isi Pesan OTP <span class="text-danger">*</span>
                                        <span class="tip" data-tip="Teks yang muncul sebelum kode OTP. Gunakan {{1}} sebagai placeholder kode OTP. Contoh: Kode verifikasi Anda adalah {{1}}. Berlaku 5 menit."><i class="fas fa-question-circle text-primary" style="font-size:11px;cursor:help;"></i></span>
                                    </h6>
                                    <textarea v-model="form.body" class="form-control rounded-3 bg-light" rows="4" required
                                              placeholder="Kode verifikasi Anda adalah {{1}}. Jangan bagikan kode ini kepada siapapun."></textarea>
                                    <div class="d-flex justify-content-between mt-1">
                                        <div class="form-text x-small text-muted">Gunakan {{1}} sebagai placeholder kode OTP.</div>
                                        <div class="form-text x-small" :class="bodyLength > 1024 ? 'text-danger fw-bold' : 'text-muted'">{{ bodyLength }}/1024</div>
                                    </div>

                                    <!-- Auth Options -->
                                    <div class="mt-3 p-3 bg-white rounded-3 border">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" v-model="form.authAddSecurity" id="authSecurity">
                                            <label class="form-check-label small fw-medium" for="authSecurity">
                                                Tambahkan rekomendasi keamanan
                                                <span class="tip" data-tip="Menambahkan kalimat 'Jangan bagikan kode ini dengan siapapun' secara otomatis di akhir pesan."><i class="fas fa-question-circle text-muted" style="font-size:10px;cursor:help;"></i></span>
                                            </label>
                                        </div>
                                        <div class="row g-2 mt-1">
                                            <div class="col-md-6">
                                                <label class="form-label x-small fw-medium text-muted d-flex align-items-center gap-1">
                                                    Masa Berlaku Kode (menit)
                                                    <span class="tip" data-tip="Berapa menit kode OTP ini masih berlaku. Akan ditampilkan di pesan. Isi 0 untuk tidak menampilkan."><i class="fas fa-question-circle text-muted" style="font-size:10px;cursor:help;"></i></span>
                                                </label>
                                                <input type="number" v-model="form.authExpiryMinutes" class="form-control form-control-sm rounded-3 bg-light" min="0" max="90" placeholder="5">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Auth Button -->
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3 border-bottom pb-2 d-flex align-items-center gap-2">
                                        <span class="step-badge">3</span>
                                        Tipe Tombol OTP <span class="text-danger">*</span>
                                        <span class="tip" data-tip="Copy Code: pengguna tap tombol untuk menyalin kode. One Tap: Android bisa otomatis mengisi kode (membutuhkan konfigurasi app). Zero Tap: kode otomatis terisi tanpa interaksi (advanced)."><i class="fas fa-question-circle text-primary" style="font-size:11px;cursor:help;"></i></span>
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <div class="d-flex flex-wrap gap-2">
                                                <div v-for="ot in otpTypes" :key="ot.value"
                                                     @click="form.authOtpType = ot.value"
                                                     :class="['otp-type-card p-3 rounded-3 border flex-grow-1 cursor-pointer text-center', form.authOtpType === ot.value ? 'border-primary bg-primary-subtle' : 'bg-light border-light']"
                                                     style="min-width:120px;">
                                                    <i :class="ot.icon + ' mb-1 d-block'" style="font-size:1.3rem;"></i>
                                                    <div class="fw-bold small">{{ ot.label }}</div>
                                                    <div class="x-small text-muted mt-1">{{ ot.desc }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label x-small fw-medium text-muted">Teks Tombol OTP</label>
                                            <input type="text" v-model="form.authButtonText" class="form-control form-control-sm rounded-3 bg-light"
                                                   placeholder="Salin Kode" maxlength="25">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- ======= MARKETING / UTILITY MODE ======= -->
                        <template v-else>
                            <!-- 2. Header -->
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3 border-bottom pb-2 d-flex align-items-center gap-2">
                                        <span class="step-badge">2</span>
                                        {{ __('Header') }}
                                        <span class="badge bg-light text-muted fw-normal" style="font-size:10px;">Opsional</span>
                                        <span class="tip" data-tip="Bagian pertama pesan. Bisa berupa teks, gambar, video, atau dokumen PDF. Header media meningkatkan keterbacaan pesan."><i class="fas fa-question-circle text-primary" style="font-size:11px;cursor:help;"></i></span>
                                    </h6>

                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        <button type="button" v-for="fmt in headerFormats" :key="fmt.value"
                                                @click="form.headerFormat = fmt.value"
                                                :class="['btn btn-sm rounded-pill px-3', form.headerFormat === fmt.value ? 'btn-primary' : 'btn-outline-secondary']">
                                            <i :class="fmt.icon + ' me-1'"></i> {{ fmt.label }}
                                        </button>
                                    </div>

                                    <!-- TEXT header — supports variables -->
                                    <div v-if="form.headerFormat === 'TEXT'">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="form-label fw-medium small text-muted mb-0">Teks Header</span>
                                            <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none x-small" @click="addHeaderVariable">
                                                <i class="fas fa-plus-circle"></i> Tambah Variabel
                                            </button>
                                        </div>
                                        <input type="text" v-model="form.headerText" class="form-control rounded-3 bg-light"
                                               placeholder="Contoh: Tagihan {{1}} Anda" maxlength="60">
                                        <div class="form-text x-small">Maks. 60 karakter. Bisa menggunakan variabel {{1}}.</div>
                                        <div v-if="headerHasVariable" class="mt-2">
                                            <label class="form-label x-small fw-medium text-muted">Contoh nilai variabel header</label>
                                            <input type="text" v-model="form.headerExample" class="form-control form-control-sm rounded-3 bg-light" placeholder="Bulan Juni" required>
                                        </div>
                                    </div>

                                    <!-- IMAGE / VIDEO / DOCUMENT header -->
                                    <div v-if="['IMAGE','VIDEO','DOCUMENT'].includes(form.headerFormat)">
                                        <label class="form-label small fw-medium text-muted d-flex align-items-center gap-1">
                                            URL {{ form.headerFormat === 'IMAGE' ? 'Gambar' : form.headerFormat === 'VIDEO' ? 'Video' : 'Dokumen (PDF)' }}
                                            <span class="badge bg-warning text-dark fw-normal" style="font-size:9px;">Wajib — contoh untuk review Meta</span>
                                            <span class="tip" data-tip="Meta membutuhkan URL media publik sebagai contoh untuk proses review. Saat blast, media bisa diganti. Gunakan link direct dari Google Drive, Dropbox, atau server Anda."><i class="fas fa-question-circle text-primary" style="font-size:11px;cursor:help;"></i></span>
                                        </label>
                                        <input type="url" v-model="form.headerMediaUrl" class="form-control rounded-3 bg-light"
                                               :placeholder="form.headerFormat === 'IMAGE' ? 'https://example.com/image.jpg' : form.headerFormat === 'VIDEO' ? 'https://example.com/video.mp4' : 'https://example.com/file.pdf'"
                                               required>
                                        <div class="form-text x-small text-warning">
                                            <i class="fas fa-exclamation-triangle me-1"></i>
                                            URL harus dapat diakses publik (tanpa login).
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 3. Body -->
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3 border-bottom pb-2 d-flex align-items-center gap-2">
                                        <span class="step-badge">3</span>
                                        Body / Isi Pesan <span class="text-danger">*</span>
                                        <span class="tip" data-tip="Isi utama pesan. Gunakan {{1}}, {{2}}, dst. sebagai variabel dinamis. Contoh: Halo {{1}}, tagihan Anda sebesar {{2}} jatuh tempo hari ini."><i class="fas fa-question-circle text-primary" style="font-size:11px;cursor:help;"></i></span>
                                    </h6>
                                    <div class="d-flex justify-content-end mb-1">
                                        <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none" @click="addVariable">
                                            <i class="fas fa-plus-circle"></i> Tambah Variabel <span v-text="nextVarLabel"></span>
                                        </button>
                                    </div>
                                    <textarea v-model="form.body" class="form-control rounded-3 bg-light" rows="5" required
                                              placeholder="Halo {{1}}, tagihan Anda sebesar {{2}} telah jatuh tempo pada {{3}}..."
                                              maxlength="1024"></textarea>
                                    <div class="d-flex justify-content-between mt-1">
                                        <div class="form-text x-small text-muted">Mendukung bold (*teks*), italic (_teks_), strikethrough (~teks~).</div>
                                        <div class="form-text x-small fw-semibold" :class="bodyLength > 900 ? (bodyLength > 1024 ? 'text-danger' : 'text-warning') : 'text-muted'">
                                            {{ bodyLength }}/1024
                                        </div>
                                    </div>

                                    <!-- Variable Examples -->
                                    <div v-if="bodyVariables.length > 0" class="mt-3">
                                        <div class="alert alert-info border-0 rounded-3 x-small mb-2" style="background:#eff6ff;">
                                            <i class="fas fa-info-circle me-1"></i>
                                            <strong>Meta mewajibkan contoh nilai</strong> untuk setiap variabel agar template bisa direview.
                                        </div>
                                        <div class="row g-2">
                                            <div v-for="(v, i) in bodyVariables" :key="i" class="col-md-6">
                                                <label class="form-label x-small fw-medium text-muted mb-1">Contoh nilai <code>{{ varLabel(v) }}</code></label>
                                                <input type="text" v-model="form.bodyExamples[i]" class="form-control form-control-sm rounded-3 bg-light"
                                                       :placeholder="i === 0 ? 'Budi Santoso' : i === 1 ? 'Rp 500.000' : 'Contoh nilai ' + v" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 4. Footer -->
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-3 border-bottom pb-2 d-flex align-items-center gap-2">
                                        <span class="step-badge bg-secondary">4</span>
                                        Footer
                                        <span class="badge bg-light text-muted fw-normal" style="font-size:10px;">Opsional</span>
                                        <span class="tip" data-tip="Teks kecil abu-abu di bagian bawah pesan. Tidak mendukung variabel dinamis."><i class="fas fa-question-circle text-primary" style="font-size:11px;cursor:help;"></i></span>
                                    </h6>
                                    <input type="text" v-model="form.footer" class="form-control rounded-3 bg-light"
                                           placeholder="Contoh: AiWhat — Solusi Komunikasi Bisnis" maxlength="60">
                                    <div class="d-flex justify-content-between mt-1">
                                        <div class="form-text x-small">Tidak mendukung variabel.</div>
                                        <div class="form-text x-small text-muted">{{ form.footer.length }}/60</div>
                                    </div>
                                </div>
                            </div>

                            <!-- 5. Buttons -->
                            <div class="card border-0 shadow-sm rounded-4 mb-4">
                                <div class="card-body p-4">
                                    <h6 class="fw-bold mb-1 d-flex align-items-center gap-2">
                                        <span class="step-badge bg-secondary">5</span>
                                        Tombol Aksi (Buttons)
                                        <span class="badge bg-light text-muted fw-normal" style="font-size:10px;">Opsional — Maks. 3</span>
                                        <span class="tip" data-tip="Tambahkan hingga 3 tombol. PENTING: Tidak boleh mencampur Quick Reply dengan CTA (URL/Telepon). Pilih salah satu jenis saja."><i class="fas fa-question-circle text-primary" style="font-size:11px;cursor:help;"></i></span>
                                    </h6>
                                    <p class="small text-muted border-bottom pb-2 mb-3">Tombol akan tampil di bawah pesan dan bisa diklik langsung penerima.</p>

                                    <!-- Mixing Warning -->
                                    <div v-if="buttonMixWarning" class="alert alert-warning border-0 rounded-3 x-small mb-3">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        <strong>Perhatian:</strong> Meta tidak mengizinkan mencampur tombol <strong>Quick Reply</strong> dengan tombol <strong>CTA (URL/Telepon)</strong> dalam satu template. Hapus salah satu jenis tombol.
                                    </div>

                                    <!-- Existing Buttons -->
                                    <div v-for="(btn, idx) in form.buttons" :key="idx" class="border rounded-3 p-3 mb-3 bg-light position-relative">
                                        <button type="button" @click="removeButton(idx)" class="btn btn-sm btn-outline-danger rounded-circle position-absolute" style="top:8px;right:8px;width:26px;height:26px;padding:0;line-height:1;">
                                            <i class="fas fa-times" style="font-size:10px;"></i>
                                        </button>
                                        <div class="row g-2 align-items-end">
                                            <div class="col-md-4">
                                                <label class="form-label x-small fw-medium text-muted mb-1">Tipe Tombol</label>
                                                <select v-model="btn.type" class="form-select form-select-sm rounded-3" @change="onButtonTypeChange(idx)">
                                                    <option value="QUICK_REPLY" :disabled="hasCtaButton">⚡ Quick Reply</option>
                                                    <option value="URL" :disabled="hasQuickReply">🔗 Buka URL</option>
                                                    <option value="PHONE_NUMBER" :disabled="hasQuickReply">📞 Telepon</option>
                                                    <option value="COPY_CODE" :disabled="hasQuickReply">📋 Copy Kode</option>
                                                </select>
                                            </div>
                                            <div class="col-md-8" v-if="btn.type !== 'COPY_CODE'">
                                                <label class="form-label x-small fw-medium text-muted mb-1">Teks Tombol <span class="text-muted fw-normal">(maks. 25 karakter)</span></label>
                                                <input type="text" v-model="btn.text" class="form-control form-control-sm rounded-3" :placeholder="btnTextPlaceholder(btn.type)" maxlength="25" required>
                                            </div>
                                            <!-- URL fields -->
                                            <template v-if="btn.type === 'URL'">
                                                <div class="col-md-8">
                                                    <label class="form-label x-small fw-medium text-muted mb-1">
                                                        URL Tujuan
                                                        <span class="tip" data-tip="Bisa dinamis dengan {{1}} di akhir. Contoh: https://tokosaya.com/invoice/{{1}}"><i class="fas fa-question-circle text-muted" style="font-size:10px;cursor:help;"></i></span>
                                                    </label>
                                                    <input type="text" v-model="btn.url" class="form-control form-control-sm rounded-3" placeholder="https://example.com/{{1}}" required>
                                                </div>
                                                <div class="col-md-4" v-if="btn.url && btn.url.includes('{{1}}')">
                                                    <label class="form-label x-small fw-medium text-muted mb-1">Contoh Nilai URL</label>
                                                    <input type="text" v-model="btn.urlExample" class="form-control form-control-sm rounded-3" placeholder="INV-001" required>
                                                </div>
                                            </template>
                                            <!-- Phone fields -->
                                            <template v-if="btn.type === 'PHONE_NUMBER'">
                                                <div class="col-md-8">
                                                    <label class="form-label x-small fw-medium text-muted mb-1">Nomor Telepon (format internasional)</label>
                                                    <input type="text" v-model="btn.phone_number" class="form-control form-control-sm rounded-3" placeholder="+6281234567890" required>
                                                </div>
                                            </template>
                                            <!-- Copy Code fields -->
                                            <template v-if="btn.type === 'COPY_CODE'">
                                                <div class="col-md-8">
                                                    <label class="form-label x-small fw-medium text-muted mb-1">
                                                        Contoh Kode
                                                        <span class="tip" data-tip="Contoh kode promo/voucher yang akan ditampilkan di tombol."><i class="fas fa-question-circle text-muted" style="font-size:10px;cursor:help;"></i></span>
                                                    </label>
                                                    <input type="text" v-model="btn.example" class="form-control form-control-sm rounded-3" placeholder="PROMO50" required>
                                                </div>
                                            </template>
                                        </div>
                                    </div>

                                    <!-- Add Button — smart: hide types that would cause mixing -->
                                    <div v-if="form.buttons.length < 3" class="d-flex flex-wrap gap-2">
                                        <button type="button" @click="addButton('QUICK_REPLY')" :disabled="hasCtaButton" class="btn btn-sm rounded-pill" :class="hasCtaButton ? 'btn-outline-secondary' : 'btn-outline-primary'">
                                            <i class="fas fa-plus me-1"></i> Quick Reply
                                        </button>
                                        <button type="button" @click="addButton('URL')" :disabled="hasQuickReply" class="btn btn-sm rounded-pill" :class="hasQuickReply ? 'btn-outline-secondary' : 'btn-outline-success'">
                                            <i class="fas fa-plus me-1"></i> Buka URL
                                        </button>
                                        <button type="button" @click="addButton('PHONE_NUMBER')" :disabled="hasQuickReply" class="btn btn-sm rounded-pill" :class="hasQuickReply ? 'btn-outline-secondary' : 'btn-outline-info'">
                                            <i class="fas fa-plus me-1"></i> Telepon
                                        </button>
                                        <button type="button" @click="addButton('COPY_CODE')" :disabled="hasQuickReply" class="btn btn-sm rounded-pill" :class="hasQuickReply ? 'btn-outline-secondary' : 'btn-outline-warning'">
                                            <i class="fas fa-plus me-1"></i> Copy Kode
                                        </button>
                                    </div>
                                    <div v-else class="text-muted x-small"><i class="fas fa-info-circle me-1"></i> Maksimum 3 tombol telah ditambahkan.</div>
                                </div>
                            </div>
                        </template>

                        <!-- Info Box -->
                        <div class="alert border-0 rounded-3 small mb-3" style="background:#fffbeb;">
                            <i class="fas fa-exclamation-triangle me-1 text-warning"></i>
                            <strong>Proses Review Meta:</strong> Template direview dalam <strong>beberapa menit — 24 jam</strong>. Status <em>PENDING</em> = sedang antri. Template baru bisa digunakan setelah status menjadi <strong>APPROVED</strong>.
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold" :disabled="form.processing || buttonMixWarning || bodyLength > 1024">
                                <span v-if="form.processing"><i class="fas fa-spinner fa-spin me-2"></i> Mengajukan ke Meta...</span>
                                <span v-else><i class="fas fa-paper-plane me-2"></i> Simpan & Ajukan ke Meta</span>
                            </button>
                            <div v-if="bodyLength > 1024" class="text-danger text-center x-small mt-2"><i class="fas fa-exclamation-circle me-1"></i>Isi pesan melebihi 1024 karakter.</div>
                        </div>
                    </form>
                </div>

                <!-- =========== Live Preview =========== -->
                <div class="col-lg-5 col-xl-4">
                    <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 20px;">
                        <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                            <h6 class="fw-bold text-center mb-0"><i class="fab fa-whatsapp text-success me-2"></i>Live Preview</h6>
                        </div>
                        <div class="card-body p-4 bg-light d-flex justify-content-center" style="border-radius: 0 0 1rem 1rem; min-height: 200px;">
                            <div class="wa-bubble w-100" style="max-width: 300px;">
                                <!-- Authentication Preview -->
                                <template v-if="form.category === 'AUTHENTICATION'">
                                    <div class="wa-body" style="white-space:pre-wrap;word-break:break-word;">
                                        <span v-if="form.body">{{ otpPreviewBody }}</span>
                                        <span v-else class="text-muted fst-italic" style="font-size:13px;">Ketik pesan OTP...</span>
                                    </div>
                                    <div v-if="form.authAddSecurity" class="wa-footer text-muted mt-1">Jangan bagikan kode ini dengan siapapun.</div>
                                    <div v-if="form.authExpiryMinutes > 0" class="wa-footer text-muted">Kode berlaku {{ form.authExpiryMinutes }} menit.</div>
                                    <div class="text-end" style="font-size:10px;color:#aaa;margin-top:4px;">08:45 ✓✓</div>
                                    <div class="border-top mt-2 pt-2">
                                        <div class="btn btn-sm w-100 btn-outline-primary rounded-2 d-flex align-items-center justify-content-center gap-1" style="font-size:12px;pointer-events:none;">
                                            <i class="fas fa-copy"></i>
                                            <span>{{ form.authButtonText || 'Salin Kode' }}</span>
                                        </div>
                                    </div>
                                </template>

                                <!-- Normal Template Preview -->
                                <template v-else>
                                    <div v-if="form.headerFormat === 'TEXT' && form.headerText" class="wa-header">{{ previewHeaderText }}</div>
                                    <div v-if="form.headerFormat === 'IMAGE'" class="wa-media-placeholder bg-secondary text-white d-flex align-items-center justify-content-center rounded-3 mb-2" style="height:110px;">
                                        <div class="text-center"><i class="fas fa-image fa-2x mb-1"></i><br><span class="x-small">Gambar</span></div>
                                    </div>
                                    <div v-if="form.headerFormat === 'VIDEO'" class="wa-media-placeholder bg-dark text-white d-flex align-items-center justify-content-center rounded-3 mb-2" style="height:110px;">
                                        <div class="text-center"><i class="fas fa-play-circle fa-2x mb-1"></i><br><span class="x-small">Video</span></div>
                                    </div>
                                    <div v-if="form.headerFormat === 'DOCUMENT'" class="wa-media-placeholder bg-danger text-white d-flex align-items-center justify-content-center rounded-3 mb-2" style="height:80px;">
                                        <div class="text-center"><i class="fas fa-file-pdf fa-2x mb-1"></i><br><span class="x-small">Dokumen PDF</span></div>
                                    </div>
                                    <div class="wa-body" style="white-space:pre-wrap;word-break:break-word;">
                                        <span v-if="previewBody">{{ previewBody }}</span>
                                        <span v-else class="text-muted fst-italic" style="font-size:13px;">Ketik pesan di sebelah kiri...</span>
                                    </div>
                                    <div v-if="form.footer" class="wa-footer text-muted mt-1">{{ form.footer }}</div>
                                    <div class="text-end" style="font-size:10px;color:#aaa;margin-top:4px;">08:45 ✓✓</div>
                                    <template v-if="form.buttons.length > 0">
                                        <div class="border-top mt-2 pt-2">
                                            <div v-for="(btn, i) in form.buttons" :key="i"
                                                 class="btn btn-sm w-100 mb-1 rounded-2 d-flex align-items-center justify-content-center gap-1"
                                                 :class="btnPreviewClass(btn.type)" style="font-size:12px;pointer-events:none;">
                                                <i :class="btnPreviewIcon(btn.type)"></i>
                                                <span>{{ btn.type === 'COPY_CODE' ? ('Salin ' + (btn.example || 'Kode')) : (btn.text || btnTextPlaceholder(btn.type)) }}</span>
                                            </div>
                                        </div>
                                    </template>
                                </template>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0 p-3 text-center rounded-bottom-4">
                            <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Tampilan bisa sedikit berbeda di perangkat asli.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </PortalLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import PortalLayout from '@/Layouts/PortalLayout.vue';
import Swal from 'sweetalert2';

const headerFormats = [
    { value: 'NONE',     label: 'Tanpa Header', icon: 'fas fa-ban' },
    { value: 'TEXT',     label: 'Teks',         icon: 'fas fa-heading' },
    { value: 'IMAGE',    label: 'Gambar',        icon: 'fas fa-image' },
    { value: 'VIDEO',    label: 'Video',         icon: 'fas fa-video' },
    { value: 'DOCUMENT', label: 'Dokumen',       icon: 'fas fa-file-pdf' },
];

const otpTypes = [
    { value: 'COPY_CODE', label: 'Copy Code',  icon: 'fas fa-copy',       desc: 'Tap untuk menyalin kode' },
    { value: 'ONE_TAP',   label: 'One Tap',    icon: 'fas fa-hand-point-up', desc: 'Otomatis isi (Android)' },
    { value: 'ZERO_TAP',  label: 'Zero Tap',   icon: 'fas fa-bolt',       desc: 'Tanpa interaksi (advanced)' },
];

const form = useForm({
    name: '',
    category: 'MARKETING',
    language: 'id',
    // Normal template fields
    headerFormat: 'NONE',
    headerText: '',
    headerExample: '',
    headerMediaUrl: '',
    body: '',
    bodyExamples: [],
    footer: '',
    buttons: [],
    // Authentication specific fields
    authOtpType: 'COPY_CODE',
    authButtonText: 'Salin Kode',
    authAddSecurity: true,
    authExpiryMinutes: 5,
});

// ===== Validation =====
const validateName = () => {
    form.name = form.name.toLowerCase().replace(/[^a-z0-9_]/g, '_');
};

const onCategoryChange = () => {
    // Reset buttons and some fields when switching category
    form.buttons = [];
    form.body = '';
    form.bodyExamples = [];
};

// ===== Body character count =====
const bodyLength = computed(() => form.body.length);

// ===== Body Variables =====
const bodyVariables = computed(() => {
    const matches = form.body.match(/\{\{(\d+)\}\}/g);
    if (!matches) return [];
    return [...new Set(matches.map(m => m.replace(/[{}]/g, '')))].sort((a, b) => a - b);
});

watch(bodyVariables, (vars) => {
    while (form.bodyExamples.length < vars.length) form.bodyExamples.push('');
    if (form.bodyExamples.length > vars.length) form.bodyExamples.splice(vars.length);
});

const nextVarLabel = computed(() => `{{${bodyVariables.value.length + 1}}}`);
const addVariable = () => { form.body += ` {{${bodyVariables.value.length + 1}}}`; };
const varLabel = (v) => `\u007b\u007b${v}\u007d\u007d`;

// ===== Header variable =====
const headerHasVariable = computed(() => form.headerText.includes('{{1}}'));
const addHeaderVariable = () => { form.headerText += ' {{1}}'; };

// ===== Preview =====
// OTP preview: replace variable safely
const otpPreviewBody = computed(() => {
    const pattern = /\{\{1\}\}/g;
    return form.body.replace(pattern, '123456');
});

const previewHeaderText = computed(() => {
    if (!form.headerText) return '';
    const pattern = /\{\{1\}\}/g;
    return form.headerText.replace(pattern, form.headerExample || '[Header Var]');
});

const previewBody = computed(() => {
    let text = form.body;
    bodyVariables.value.forEach((v, i) => {
        const example = form.bodyExamples[i] || `[Contoh ${v}]`;
        text = text.replace(new RegExp(`\\{\\{${v}\\}\\}`, 'g'), example);
    });
    return text;
});

// ===== Button helpers =====
const hasQuickReply = computed(() => form.buttons.some(b => b.type === 'QUICK_REPLY'));
const hasCtaButton  = computed(() => form.buttons.some(b => ['URL','PHONE_NUMBER','COPY_CODE'].includes(b.type)));
const buttonMixWarning = computed(() => hasQuickReply.value && hasCtaButton.value);

const addButton = (type) => {
    if (form.buttons.length >= 3) return;
    form.buttons.push({ type, text: '', url: '', urlExample: '', phone_number: '', example: '' });
};
const removeButton = (idx) => form.buttons.splice(idx, 1);
const onButtonTypeChange = (idx) => {
    form.buttons[idx] = { ...form.buttons[idx], text: '', url: '', urlExample: '', phone_number: '', example: '' };
};

const btnTextPlaceholder = (type) => {
    if (type === 'QUICK_REPLY') return 'Ya, saya tertarik';
    if (type === 'URL') return 'Kunjungi Website';
    if (type === 'PHONE_NUMBER') return 'Hubungi Kami';
    return '';
};
const btnPreviewClass = (type) => {
    if (type === 'QUICK_REPLY') return 'btn-outline-primary';
    if (type === 'URL') return 'btn-outline-success';
    if (type === 'PHONE_NUMBER') return 'btn-outline-info';
    if (type === 'COPY_CODE') return 'btn-outline-warning';
    return 'btn-outline-secondary';
};
const btnPreviewIcon = (type) => {
    if (type === 'QUICK_REPLY') return 'fas fa-reply';
    if (type === 'URL') return 'fas fa-external-link-alt';
    if (type === 'PHONE_NUMBER') return 'fas fa-phone';
    if (type === 'COPY_CODE') return 'fas fa-copy';
    return '';
};

// ===== Build Meta API components =====
const buildComponents = () => {
    const components = [];

    if (form.category === 'AUTHENTICATION') {
        // Authentication template
        const bodyComp = { type: 'BODY', text: form.body.trim(), add_security_recommendation: form.authAddSecurity };
        if (form.authExpiryMinutes > 0) bodyComp.code_expiration_minutes = parseInt(form.authExpiryMinutes);
        components.push(bodyComp);

        components.push({
            type: 'BUTTONS',
            buttons: [{
                type: 'OTP',
                otp_type: form.authOtpType,
                text: form.authButtonText || 'Salin Kode',
            }]
        });
    } else {
        // Header
        if (form.headerFormat === 'TEXT' && form.headerText.trim()) {
            const hComp = { type: 'HEADER', format: 'TEXT', text: form.headerText.trim() };
            if (headerHasVariable.value && form.headerExample) {
                hComp.example = { header_text: [form.headerExample] };
            }
            components.push(hComp);
        } else if (['IMAGE','VIDEO','DOCUMENT'].includes(form.headerFormat) && form.headerMediaUrl.trim()) {
            components.push({ type: 'HEADER', format: form.headerFormat, example: { header_url: [form.headerMediaUrl.trim()] } });
        }

        // Body
        if (form.body.trim()) {
            const bodyComp = { type: 'BODY', text: form.body.trim() };
            if (bodyVariables.value.length > 0) {
                bodyComp.example = { body_text: [form.bodyExamples.map((e, i) => e || `Contoh ${i+1}`)] };
            }
            components.push(bodyComp);
        }

        // Footer
        if (form.footer.trim()) {
            components.push({ type: 'FOOTER', text: form.footer.trim() });
        }

        // Buttons
        if (form.buttons.length > 0) {
            const buttons = form.buttons.map(btn => {
                if (btn.type === 'QUICK_REPLY') return { type: 'QUICK_REPLY', text: btn.text };
                if (btn.type === 'URL') {
                    const b = { type: 'URL', text: btn.text, url: btn.url };
                    if (btn.url.includes('{{1}}') && btn.urlExample) b.example = [btn.urlExample];
                    return b;
                }
                if (btn.type === 'PHONE_NUMBER') return { type: 'PHONE_NUMBER', text: btn.text, phone_number: btn.phone_number };
                if (btn.type === 'COPY_CODE') return { type: 'COPY_CODE', example: [btn.example] };
                return btn;
            });
            components.push({ type: 'BUTTONS', buttons });
        }
    }

    return components;
};

const submitTemplate = () => {
    if (buttonMixWarning.value) {
        Swal.fire('Perhatian', 'Tidak boleh mencampur tombol Quick Reply dengan CTA (URL/Telepon). Hapus salah satu jenis tombol terlebih dahulu.', 'warning');
        return;
    }
    if (bodyLength.value > 1024) {
        Swal.fire('Perhatian', 'Isi pesan melebihi batas 1024 karakter Meta.', 'warning');
        return;
    }

    const components = buildComponents();

    form.transform((data) => ({
        name: data.name.toLowerCase().replace(/[^a-z0-9_]/g, ''),
        category: data.category,
        language: data.language,
        components,
    })).post(route('client.portal.templates.store'), {
        preserveScroll: true,
        onSuccess: () => {
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Template berhasil diajukan dan sedang direview oleh Meta.', showConfirmButton: false, timer: 3500 });
        },
        onError: (err) => {
            Swal.fire('Gagal', Object.values(err).join('\n'), 'error');
        }
    });
};
</script>

<style scoped>
.wa-bubble { background:#fff; border-radius:12px; padding:12px 14px; box-shadow:0 2px 8px rgba(0,0,0,0.1); font-family:-apple-system,sans-serif; }
.wa-header { font-size:15px; font-weight:700; color:#000; margin-bottom:6px; }
.wa-body { font-size:14px; color:#333; line-height:1.55; }
.wa-footer { font-size:12px; color:#8696a0; }
.wa-media-placeholder { width:100%; }

.step-badge { display:inline-flex; align-items:center; justify-content:center; width:22px; height:22px; font-size:11px; border-radius:50%; background:#0d6efd; color:#fff; flex-shrink:0; }
.step-badge.bg-secondary { background:#6c757d !important; }

.otp-type-card { transition: all 0.2s ease; }
.otp-type-card:hover { border-color: #0d6efd !important; background: #eff6ff !important; }
.cursor-pointer { cursor: pointer; }

/* Tooltip */
.tip { position:relative; display:inline-flex; align-items:center; }
.tip::after {
    content:attr(data-tip); position:absolute; bottom:calc(100% + 8px); left:50%; transform:translateX(-50%);
    background:rgba(15,23,42,0.95); color:#fff; font-size:11px; font-weight:400; line-height:1.5;
    padding:8px 12px; border-radius:8px; white-space:normal; width:230px; text-align:left;
    opacity:0; visibility:hidden; transition:all 0.2s ease; z-index:9999;
    box-shadow:0 8px 24px rgba(0,0,0,0.2); pointer-events:none;
}
.tip::before {
    content:''; position:absolute; bottom:calc(100% + 2px); left:50%; transform:translateX(-50%);
    border:5px solid transparent; border-top-color:rgba(15,23,42,0.95);
    opacity:0; visibility:hidden; transition:all 0.2s ease; z-index:9999;
}
.tip:hover::after, .tip:hover::before { opacity:1; visibility:visible; }
.x-small { font-size:0.72rem; }
</style>
