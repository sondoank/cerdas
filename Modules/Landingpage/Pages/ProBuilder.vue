<template>
    <Head title="Landing Page Builder" />
    <div class="builder-wrapper">
        
        <!-- TOP NAVBAR EDITOR -->
        <div class="editor-header d-flex justify-content-between align-items-center px-2 px-lg-4 py-2 bg-white border-bottom shadow-sm fixed-top">
            <div class="d-flex align-items-center">
                <button @click="goBack" class="btn btn-light btn-sm me-2 border d-none d-sm-inline-block">
                    <i class="feather-arrow-left"></i> Kembali
                </button>
                <button @click="goBack" class="btn btn-light btn-sm me-2 border d-sm-none">
                    <i class="feather-arrow-left"></i>
                </button>
                <div class="d-flex flex-column">
                    <input type="text" v-model="form.title" class="form-control form-control-sm border-0 fw-bold px-0 py-0" placeholder="Judul Halaman..." style="font-size: 14px; @media (min-width: 992px) { font-size: 16px; }">
                    <div class="d-flex align-items-center small text-muted d-none d-md-flex">
                        <span class="me-1">aiwhat.in/p/</span>
                        <input type="text" v-model="form.url" class="form-control form-control-sm border-0 px-0 py-0 text-muted bg-transparent h-auto" placeholder="url-halaman" style="width: 100px; font-size: 11px;">
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-1 gap-lg-2">
                <div class="device-switcher btn-group btn-group-sm me-2 d-none d-md-flex">
                    <button class="btn btn-outline-secondary" :class="{active: viewMode === 'mobile'}" @click="toggleView('mobile')"><i class="feather-smartphone"></i></button>
                    <button class="btn btn-outline-secondary" :class="{active: viewMode === 'desktop'}" @click="toggleView('desktop')"><i class="feather-monitor"></i></button>
                </div>
                <!-- <button class="btn btn-outline-primary btn-sm" @click="saveDraft">
                    <i class="feather-save me-1"></i> Simpan Draft
                </button> -->
                <button v-if="form.template_id" class="btn btn-outline-danger btn-sm px-2 px-lg-3" style="font-size: 10px;" @click="resetToTemplate">
                    <i class="feather-rotate-ccw"></i> <span class="d-none d-sm-inline ms-1">RESET</span>
                </button>
                <button class="btn btn-outline-primary btn-sm px-2 px-lg-3" style="font-size: 10px;" @click="openTemplateLibrary">
                    <i class="feather-layout"></i> <span class="d-none d-sm-inline ms-1">TEMPLATES</span>
                </button>
                <button class="btn btn-primary btn-sm px-3 px-lg-4" style="font-size: 10px;" @click="publishPage" :disabled="form.processing">
                    <i class="feather-upload-cloud"></i> <span class="ms-1">{{ form.processing ? '...' : 'PUBLISH' }}</span>
                </button>
            </div>
        </div>

        <!-- MAIN EDITOR WORKSPACE -->
        <div class="editor-body d-flex pt-5 mt-4" style="height: 100vh; overflow: hidden; background: #eaedf2; padding-bottom: 60px;">
            
            <!-- LEFT SIDEBAR: COMPONENTS -->
            <div class="sidebar-components bg-white border-end h-100" 
                 :class="{'d-none d-lg-block': activeMobileTab !== 'components'}"
                 style="width: 300px; max-width: 100vw; overflow-y: auto;">
                <div class="p-3">
                    <h6 class="text-uppercase text-muted small fw-bold mb-3">Pilih Komponen</h6>
                    
                    <div class="row g-2">
                        <!-- Component Item -->
                        <div class="col-6" v-for="comp in availableComponents" :key="comp.type">
                            <div class="component-card p-3 border rounded text-center cursor-pointer mb-2 bg-light h-100" 
                                 @click="addComponent(comp)"
                                 draggable="true"
                                 @dragstart="startDrag($event, comp)">
                                <i :class="comp.icon + ' fs-3 text-primary mb-2 d-block'"></i>
                                <small class="fw-medium">{{ comp.label }}</small>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h6 class="text-uppercase text-muted small fw-bold mb-3 d-flex justify-content-between align-items-center">
                            🎨 Design Global
                            <button class="btn btn-link p-0 text-primary xx-small" @click="showGlobalHelp('design')">
                                <i class="feather-help-circle"></i> Bantuan
                            </button>
                        </h6>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="xx-small fw-bold mb-0">Warna Utama (Primary)</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('primary_color')"></i>
                            </div>
                            <input type="color" class="form-control form-control-color w-100" v-model="form.design.primaryColor">
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="xx-small fw-bold mb-0">Font Family</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('font_family')"></i>
                            </div>
                            <select class="form-select form-select-sm" v-model="form.design.fontFamily">
                                <option value="Inter">Inter (Modern)</option>
                                <option value="'Segoe UI', Tahoma, Geneva, Verdana, sans-serif">System UI</option>
                                <option value="'Montserrat', sans-serif">Montserrat (Elegant)</option>
                                <option value="'Poppins', sans-serif">Poppins (Friendly)</option>
                                <option value="'Roboto', sans-serif">Roboto (Clean)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="xx-small fw-bold mb-0">Radius (Roundness): {{ form.design.borderRadius }}px</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('border_radius')"></i>
                            </div>
                            <input type="range" class="form-range" min="0" max="30" v-model="form.design.borderRadius">
                        </div>
                        <div class="mb-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" v-model="form.design.socialProof">
                                <label class="form-check-label small fw-bold">🔔 Social Proof Bubble</label>
                                <i class="feather-info text-primary cursor-pointer xx-small ms-1" @click="showHelp('social_proof')"></i>
                            </div>
                        </div>
                        <div class="mb-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" v-model="form.design.animations">
                                <label class="form-check-label small fw-bold">✨ Smooth Animations</label>
                                <i class="feather-info text-primary cursor-pointer xx-small ms-1" @click="showHelp('animations')"></i>
                            </div>
                        </div>

                        <div class="mb-2">
                             <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" v-model="form.design.exitIntent.enable">
                                <label class="form-check-label small fw-bold">🚪 Exit Intent Popup</label>
                                <i class="feather-info text-primary cursor-pointer xx-small ms-1" @click="showHelp('exit_intent')"></i>
                            </div>
                            <div v-if="form.design.exitIntent.enable" class="mt-2 p-2 border rounded bg-light">
                                <label class="xx-small">Judul Popup</label>
                                <input type="text" class="form-control form-control-sm mb-1" v-model="form.design.exitIntent.title">
                                <label class="xx-small">Isi Pesan</label>
                                <textarea class="form-control form-control-sm mb-1" rows="2" v-model="form.design.exitIntent.message"></textarea>
                                <label class="xx-small">Teks Tombol</label>
                                <input type="text" class="form-control form-control-sm mb-1" v-model="form.design.exitIntent.buttonText">
                                <label class="xx-small">Gambar URL (Opsional)</label>
                                <input type="text" class="form-control form-control-sm mb-1" v-model="form.design.exitIntent.image">
                                <input type="file" class="form-control form-control-sm" @change="handleImageUpload($event, 'image', form.design.exitIntent)">
                            </div>
                        </div>
                    </div>

                    <!-- Reset Template Button -->
                    <div v-if="form.template_id" class="mt-3 px-3">
                        <button class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-2" @click="resetToTemplate">
                            <i class="feather-rotate-ccw"></i> Reset ke Standart Template
                        </button>
                    </div>

                    <div class="mt-4">
                        <h6 class="text-uppercase text-muted small fw-bold mb-3 d-flex justify-content-between align-items-center">
                            Pengaturan Umum
                            <button class="btn btn-link p-0 text-primary xx-small" @click="showGlobalHelp('settings')">
                                <i class="feather-help-circle"></i> Bantuan
                            </button>
                        </h6>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small mb-0">Integrasi WhatsApp</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('wa_integration')"></i>
                            </div>
                            <select class="form-select form-select-sm" v-model="form.device_id">
                                <option :value="null">-- Pilih Device WA --</option>
                                <option v-for="dev in devices" :key="dev.id" :value="dev.id">{{ dev.name }} ({{ dev.phone }})</option>
                            </select>
                            <small class="text-muted" style="font-size: 10px;">Untuk mengirim notifikasi otomatis.</small>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small mb-0">🛍️ Hubungkan Produk Inventori</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('inventory_product')"></i>
                            </div>
                            <select class="form-select form-select-sm" v-model="form.inventory_product_id">
                                <option :value="null">-- Pilih Produk (Opsional) --</option>
                                <option v-for="prod in inventoryProducts" :key="prod.id" :value="prod.id">{{ prod.name }} (Stok: {{ prod.stock }} - Rp{{ Number(prod.price).toLocaleString('id-ID') }})</option>
                            </select>
                            <small class="text-muted" style="font-size: 10px;">Stok akan berkurang otomatis saat pembeli checkout.</small>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" v-model="form.floating_wa">
                                    <label class="form-check-label small fw-bold">🔘 Floating WA Button</label>
                                </div>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('floating_wa')"></i>
                            </div>
                            <div v-if="form.floating_wa" class="mt-2 p-2 border rounded bg-light">
                                <label class="xx-small">Nomor WA (Kosongkan = default device)</label>
                                <input type="text" class="form-control form-control-sm mb-1" v-model="form.floating_wa_number" placeholder="62812...">
                                <label class="xx-small">Pesan Default</label>
                                <input type="text" class="form-control form-control-sm" v-model="form.floating_wa_text">
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small mb-0">Success Redirect URL</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('redirect_url')"></i>
                            </div>
                            <input type="text" class="form-control form-control-sm" v-model="form.redirect_url" placeholder="https:// ...">
                            <small class="text-muted" style="font-size: 10px;">Link tujuan setelah isi form.</small>
                        </div>

                        <hr>
                        <h6 class="text-uppercase text-muted small fw-bold mb-3 d-flex justify-content-between align-items-center">
                            � Notifikasi & Follow-up
                            <button class="btn btn-link p-0 text-primary xx-small" @click="showGlobalHelp('notifications')">
                                <i class="feather-help-circle"></i> Bantuan
                            </button>
                        </h6>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" v-model="form.enable_auto_reply">
                                    <label class="form-check-label small fw-bold">Instant Auto-Reply</label>
                                </div>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('auto_reply')"></i>
                            </div>
                            <div v-if="form.enable_auto_reply" class="mt-2">
                                <textarea class="form-control form-control-sm" rows="3" v-model="form.auto_reply_message" placeholder="Tulis pesan balasan otomatis..."></textarea>
                                <small class="text-muted" style="font-size: 9px;">Gunakan placeholder: [name], [phone], [email]</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="small fw-bold mb-0">Sequence Follow-up (N Hari)</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('followup_sequence')"></i>
                            </div>
                            
                            <div v-for="(f, idx) in form.followups" :key="idx" class="p-2 border rounded mb-2 bg-light position-relative">
                                <button class="btn btn-link text-danger p-0 position-absolute top-0 end-0 m-1" @click="form.followups.splice(idx,1)"><i class="feather-x xx-small"></i></button>
                                <div class="row g-1 mb-1">
                                    <div class="col-6">
                                        <label class="xx-small">Hari Ke-</label>
                                        <input type="number" class="form-control form-control-sm" v-model="f.hari">
                                    </div>
                                    <div class="col-6">
                                        <label class="xx-small">Jam Kirim</label>
                                        <input type="time" class="form-control form-control-sm" v-model="f.jam">
                                    </div>
                                </div>
                                <textarea class="form-control form-control-sm" rows="2" v-model="f.message" placeholder="Pesan follow up..."></textarea>
                            </div>

                            <button class="btn btn-outline-primary btn-xxs w-100 mb-3" @click="form.followups.push({ hari: form.followups.length + 1, jam: '09:00', message: '' })">
                                + Tambah Urutan Follow-up
                            </button>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" v-model="form.enable_lead_rotator">
                                    <label class="form-check-label small fw-bold">🐍 Lead Rotator (CS)</label>
                                </div>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('lead_rotator')"></i>
                            </div>
                            <div v-if="form.enable_lead_rotator" class="mt-2 p-2 border rounded bg-light">
                                <div v-for="(num, idx) in form.rotator_numbers" :key="idx" class="d-flex gap-1 mb-1">
                                    <input type="text" class="form-control form-control-sm" v-model="form.rotator_numbers[idx]" placeholder="62812...">
                                    <button class="btn btn-link text-danger p-0" @click="form.rotator_numbers.splice(idx,1)"><i class="feather-trash-2"></i></button>
                                </div>
                                <button class="btn btn-outline-secondary btn-xxs w-100" @click="form.rotator_numbers.push('')">+ Tambah No. CS</button>
                                <small class="text-muted d-block mt-1" style="font-size: 9px;">Notifikasi dikirim bergantian ke nomor di atas.</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="small fw-bold mb-0">⚡ Webhook Outbound</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('webhook')"></i>
                            </div>
                            <input type="text" class="form-control form-control-sm" v-model="form.webhook_url" placeholder="https://zapier-url.com/...">
                            <small class="text-muted" style="font-size: 9px;">Kirim data lead ke aplikasi luar (Zapier/Make).</small>
                        </div>

                        <hr>
                        <h6 class="text-uppercase text-muted small fw-bold mb-3 d-flex justify-content-between align-items-center">
                            CRM & Automasi (Sangat Penting!)
                        </h6>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="small fw-bold mb-0">🏷️ Lead Auto-Tagging</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('tagging')"></i>
                            </div>
                            <input type="text" class="form-control form-control-sm" v-model="form.contact_tags" placeholder="Contoh: Skincare, Promo-Januari">
                            <small class="text-muted" style="font-size: 9px;">Pisah dengan koma. Memudahkan filter di CRM.</small>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="small fw-bold mb-0">🤖 Pilih AI Assistant Khusus</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('ai_assistant')"></i>
                            </div>
                            <select class="form-select form-select-sm" v-model="form.ai_assistant_id">
                                <option :value="null">-- Gunakan AI Default --</option>
                                <option v-for="ai in ais" :key="ai.id" :value="ai.id">{{ ai.title }}</option>
                            </select>
                            <small class="text-muted" style="font-size: 9px;">Lead dari page ini akan direspon oleh AI pilihan.</small>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="small fw-bold mb-0">📊 Google Sheet ID (Lead Sync)</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('google_sheet')"></i>
                            </div>
                            <input type="text" class="form-control form-control-sm" v-model="form.google_sheet_id" placeholder="ID dari URL Google Sheet Anda">
                            <small class="text-muted" style="font-size: 9px;">Otomatis simpan setiap pendaftar ke Excel online.</small>
                        </div>

                        <hr>
                        <h6 class="text-uppercase text-muted small fw-bold mb-3 d-flex justify-content-between align-items-center">
                            ��🛠️ SEO & Tracking
                            <button class="btn btn-link p-0 text-primary xx-small" @click="showGlobalHelp('seo')">
                                <i class="feather-help-circle"></i> Bantuan
                            </button>
                        </h6>
                        
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label mb-0" style="font-size: 11px;">Meta Deskripsi</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('meta_description')"></i>
                            </div>
                            <textarea class="form-control form-control-sm" rows="2" v-model="form.meta_description" placeholder="Penjelasan singkat halaman untuk Google..."></textarea>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label mb-0" style="font-size: 11px;">Sharing Image (URL)</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('meta_image')"></i>
                            </div>
                            <input type="text" class="form-control form-control-sm" v-model="form.meta_image" placeholder="https://...">
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label mb-0" style="font-size: 11px;">FB Pixel ID</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('fb_pixel')"></i>
                            </div>
                            <input type="text" class="form-control form-control-sm" v-model="form.fb_pixel" placeholder="ID Pixel">
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label mb-0" style="font-size: 11px;">G-Analytics ID (G-XXXX)</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('google_analytics')"></i>
                            </div>
                            <input type="text" class="form-control form-control-sm" v-model="form.google_analytics" placeholder="G-XXXXXX">
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label mb-0" style="font-size: 11px;">Custom Header Scripts</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('custom_scripts')"></i>
                            </div>
                            <textarea class="form-control form-control-sm" rows="3" v-model="form.header_scripts" placeholder="Paste script di sini (Header)..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label mb-1" style="font-size: 11px;">Custom Footer Scripts</label>
                            <textarea class="form-control form-control-sm" rows="3" v-model="form.footer_scripts" placeholder="Paste script di sini (Footer)..."></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CENTER: PREVIEW CANVAS (Mobile View) -->
            <div class="main-canvas flex-grow-1 d-flex justify-content-center align-items-center bg-secondary bg-opacity-10 py-3 py-lg-5 h-100" 
                 :class="{'d-none d-lg-flex': activeMobileTab !== 'preview'}"
                 style="overflow-y: auto;">
                
                <div class="phone-frame bg-white shadow-lg rounded-4 overflow-hidden position-relative d-flex flex-column" 
                     :style="{ width: viewMode === 'mobile' ? '375px' : '100%', maxWidth: viewMode === 'desktop' ? '1200px' : 'none', height: '80vh', border: viewMode === 'mobile' ? '8px solid #333' : '1px solid #ddd' }">
                    
                    <!-- Phone Status Bar -->
                    <div class="status-bar bg-dark text-white px-3 py-1 d-flex justify-content-between align-items-center" style="font-size: 10px;">
                        <span>09:41</span>
                        <div class="d-flex gap-1">
                            <i class="feather-wifi"></i>
                            <i class="feather-battery-charging"></i>
                        </div>
                    </div>

                    <!-- Canvas Content Area -->
                    <div class="canvas-content flex-grow-1 overflow-auto bg-white scrollbar-hide" ref="canvasArea" 
                         :style="{ fontFamily: form.design.fontFamily, '--primary-color': form.design.primaryColor, '--border-radius': form.design.borderRadius + 'px' }">
                        
                        <!-- Injection Styles for Preview -->
                        <component is="style">
                            .canvas-content .btn, .canvas-content .form-control, .canvas-content .rounded, .canvas-content .border {
                                border-radius: {{ form.design.borderRadius }}px !important;
                            }
                            .canvas-content .text-primary { color: {{ form.design.primaryColor }} !important; }
                        </component>
                        
                        <!-- DROP ZONE PLACEHOLDER -->
                        <div v-if="form.components.length === 0" class="h-100 d-flex flex-column justify-content-center align-items-center text-muted p-4 border border-dashed m-3 rounded bg-light">
                            <i class="feather-move fs-1 mb-2 opacity-50"></i>
                            <p class="text-center small">Drag & Drop komponen di sini<br>untuk mulai menyusun.</p>
                        </div>

                        <!-- RENDERED BLOCKS -->
                        <div v-for="(block, index) in form.components" :key="index" 
                             class="preview-block position-relative group"
                             :class="{'border border-primary': selectedBlockIndex === index}"
                             @click="selectBlock(index)">
                            
                            <!-- Block Actions (Hover) -->
                            <div class="block-actions position-absolute top-0 end-0 m-2 badge bg-primary shadow-sm" style="z-index: 10;" v-if="selectedBlockIndex === index">
                                <button class="btn btn-link text-white p-0 me-2" @click.stop="moveBlock(index, -1)" v-if="index > 0"><i class="feather-arrow-up"></i></button>
                                <button class="btn btn-link text-white p-0 me-2" @click.stop="moveBlock(index, 1)" v-if="index < form.components.length - 1"><i class="feather-arrow-down"></i></button>
                                <button class="btn btn-link text-white p-0" @click.stop="removeBlock(index)"><i class="feather-trash-2"></i></button>
                            </div>

                            <!-- DYNAMIC COMPONENT RENDERER -->
                            <!-- We will iterate component types here -->
                            
                            <!-- 1. HERO HEADER -->
                            <div v-if="block.type === 'hero'" class="p-4 text-center" :style="{ backgroundColor: block.data.bgColor, color: block.data.textColor }">
                                <img v-if="block.data.image" :src="block.data.image" class="img-fluid mb-3 rounded shadow-sm" alt="Hero">
                                <h2 class="fw-bold mb-2" :style="{ fontSize: block.data.headlineSize ? block.data.headlineSize + 'px' : '' }">{{ block.data.headline || 'Headline Menarik' }}</h2>
                                <p class="opacity-75" :style="{ fontSize: block.data.subheadlineSize ? block.data.subheadlineSize + 'px' : '' }">{{ block.data.subheadline || 'Tulis subheadline yang meyakinkan di sini.' }}</p>
                            </div>

                            <!-- 2. TEXT CONTENT -->
                            <div v-if="block.type === 'text'" class="p-3" :style="{ backgroundColor: block.data.bgColor, textAlign: block.data.align }">
                                <div v-html="block.data.content || '<p>Isi konten teks deskripsi produk Anda...</p>'"></div>
                            </div>

                            <!-- 3. BUTTON CTA -->
                            <div v-if="block.type === 'cta'" class="p-3 text-center" :style="{ backgroundColor: block.data.bgColor }">
                                <a href="javascript:void(0)" class="btn w-100 py-3 fw-bold shadow-sm" 
                                   :style="{ backgroundColor: block.data.btnColor, color: block.data.btnTextColor, borderRadius: '50px' }">
                                   {{ block.data.label || 'Beli Sekarang' }} <i class="feather-arrow-right ms-1"></i>
                                </a>
                            </div>

                            <!-- 4. IMAGE -->
                            <div v-if="block.type === 'image'" class="p-0">
                                <img :src="block.data.url || 'https://via.placeholder.com/400x250?text=Preview+Image'" class="w-100 h-auto d-block" alt="Image">
                            </div>

                            <!-- 5. YOUTUBE VIDEO -->
                            <div v-if="block.type === 'video'" class="p-2">
                                <div class="ratio ratio-16x9 rounded overflow-hidden shadow-sm">
                                    <iframe :src="getYoutubeEmbed(block.data.url)" allowfullscreen></iframe>
                                </div>
                            </div>

                            <!-- 6. FEATURES GRID -->
                            <div v-if="block.type === 'features'" class="p-4" :style="{ backgroundColor: block.data.bgColor }">
                                <div class="row g-3">
                                    <div v-for="(item, i) in block.data.items" :key="i" :class="viewMode === 'mobile' ? 'col-12' : 'col-' + (12 / block.data.columns)">
                                        <div class="text-center p-3 border rounded-3 bg-white shadow-sm h-100">
                                            <i :class="item.icon + ' fs-2 text-primary mb-2 d-inline-block'"></i>
                                            <h6 class="fw-bold mb-1">{{ item.title }}</h6>
                                            <p class="small text-muted mb-0" style="line-height: 1.2;">{{ item.text }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 7. CONTACT FORM -->
                            <div v-if="block.type === 'contact_form'" class="p-4" :style="{ backgroundColor: block.data.bgColor }">
                                <div class="p-3 border rounded-3 bg-white shadow-sm">
                                    <h5 class="fw-bold mb-3 text-center" :style="{ fontSize: block.data.titleSize ? block.data.titleSize + 'px' : '' }">{{ block.data.title }}</h5>
                                    <div v-for="(field, fi) in block.data.fields" :key="fi" class="mb-2">
                                        <label class="xx-small text-uppercase fw-bold text-muted">
                                            {{ field.label }} <span v-if="field.required" class="text-danger">*</span>
                                        </label>
                                        <textarea v-if="field.type === 'textarea'" class="form-control form-control-sm" rows="2" :placeholder="field.placeholder"></textarea>
                                        <input v-else :type="field.type" class="form-control form-control-sm" :placeholder="field.placeholder">
                                    </div>
                                    <button class="btn btn-sm w-100 fw-bold py-2 text-white mt-2" :style="{ backgroundColor: block.data.btnColor }">
                                        {{ block.data.btnLabel }}
                                    </button>
                                </div>
                            </div>

                            <!-- 8. SPACER -->
                            <div v-if="block.type === 'spacer'" :style="{ height: block.data.height + 'px', backgroundColor: block.data.bgColor }"></div>

                            <!-- 9. COUNTDOWN -->
                            <div v-if="block.type === 'countdown'" class="p-4 text-center" :style="{ backgroundColor: block.data.bgColor, color: block.data.textColor }">
                                <h6 class="fw-bold mb-3 text-center">{{ block.data.label }}</h6>
                                <div class="d-flex justify-content-center gap-2">
                                    <div class="p-2 border rounded bg-white shadow-sm text-center" style="min-width: 50px;">
                                        <div class="h4 fw-bold mb-0">00</div>
                                        <small class="xx-small text-muted text-uppercase">Hari</small>
                                    </div>
                                    <div class="p-2 border rounded bg-white shadow-sm text-center" style="min-width: 50px;">
                                        <div class="h4 fw-bold mb-0">00</div>
                                        <small class="xx-small text-muted text-uppercase">Jam</small>
                                    </div>
                                    <div class="p-2 border rounded bg-white shadow-sm text-center" style="min-width: 50px;">
                                        <div class="h4 fw-bold mb-0">00</div>
                                        <small class="xx-small text-muted text-uppercase">Min</small>
                                    </div>
                                    <div class="p-2 border rounded bg-white shadow-sm text-center" style="min-width: 50px;">
                                        <div class="h4 fw-bold mb-0">00</div>
                                        <small class="xx-small text-muted text-uppercase">Det</small>
                                    </div>
                                </div>
                            </div>

                            <!-- 10. FAQ -->
                            <div v-if="block.type === 'faq'" class="p-4" :style="{ backgroundColor: block.data.bgColor }">
                                <div v-for="(item, idx) in block.data.items" :key="idx" class="mb-2 p-3 border rounded bg-white d-flex justify-content-between align-items-center">
                                    <span class="fw-bold small">{{ item.q }}</span>
                                    <i class="feather-chevron-down opacity-50"></i>
                                </div>
                            </div>

                            <!-- 11. TESTIMONIAL -->
                            <div v-if="block.type === 'testimonial'" class="p-4" :style="{ backgroundColor: block.data.bgColor }">
                                <div v-for="(item, idx) in block.data.items" :key="idx" class="p-3 bg-white border rounded shadow-sm mb-2">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="bg-primary bg-opacity-10 rounded-circle text-center me-2 d-flex align-items-center justify-content-center" style="width:30px; height:30px;"><i class="feather-user fs-6 text-primary"></i></div>
                                        <div>
                                            <div class="fw-bold xx-small">{{ item.name }}</div>
                                            <div class="text-warning" style="font-size: 8px;">⭐⭐⭐⭐⭐</div>
                                        </div>
                                    </div>
                                    <p class="xx-small text-muted mb-0 italic" style="font-style: italic;">"{{ item.review }}"</p>
                                </div>
                            </div>

                            <!-- 12. PRODUCT LIST -->
                            <div v-if="block.type === 'product_list'" class="p-4" :style="{ backgroundColor: block.data.bgColor }">
                                <div class="row g-2">
                                    <div v-for="(item, idx) in block.data.items" :key="idx" :class="block.data.columns === 1 ? 'col-12' : 'col-6'">
                                        <div class="card h-100 border-0 shadow-sm overflow-hidden text-center rounded-3 bg-white">
                                            <div class="bg-light d-flex align-items-center justify-content-center ratio ratio-1x1 position-relative">
                                                <img v-if="item.image" :src="item.image" class="w-100 h-100 object-fit-cover">
                                                <i v-else class="feather-shopping-bag opacity-25 fs-4"></i>
                                            </div>
                                            <div class="p-2">
                                                <div class="fw-bold xx-small mb-1 text-truncate">{{ item.name }}</div>
                                                <div class="xx-small text-primary fw-bold">Rp{{ Number(item.price).toLocaleString('id-ID') }}</div>
                                                <div class="btn btn-primary w-100 mt-1" style="font-size: 8px; padding: 2px 0;">BELI</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- 13. PROFILE HEADER -->
                            <div v-if="block.type === 'profile_header'" class="p-4 text-center" :style="{ backgroundColor: block.data.bgColor, color: block.data.textColor }">
                                <img v-if="block.data.image" :src="block.data.image" 
                                     class="rounded-circle shadow-sm border mb-3" 
                                     :style="{ width: block.data.imageSize + 'px', height: block.data.imageSize + 'px', objectFit: 'cover' }" alt="Profile">
                                <h4 class="fw-bold mb-1" :style="{ fontSize: block.data.nameSize ? block.data.nameSize + 'px' : '' }">{{ block.data.name }}</h4>
                                <p class="small opacity-75 mb-0" :style="{ fontSize: block.data.titleSize ? block.data.titleSize + 'px' : '' }">{{ block.data.title }}</p>
                            </div>


                        </div>
                        
                        <!-- Add Button at bottom for convenience -->
                        <div v-if="form.components.length > 0" class="p-3 text-center border-top border-dashed m-3 text-muted cursor-pointer hover-bg-light" @click="scrollToSidebar">
                            <small>+ Tambah Komponen Lain</small>
                        </div>
                    </div>

                </div>
            </div>

            <!-- RIGHT SIDEBAR: PROPERTIES EDITOR -->
            <div class="sidebar-properties bg-white border-start h-100" 
                 :class="{'d-none d-lg-block': activeMobileTab !== 'properties'}"
                 style="width: 320px; max-width: 100vw; overflow-y: auto;">
                <div class="p-3" v-if="selectedBlockIndex !== null && form.components[selectedBlockIndex]">
                    <h6 class="text-uppercase text-muted small fw-bold mb-3 border-bottom pb-2">Edit: {{ form.components[selectedBlockIndex].label }}</h6>
                    
                    <!-- Visibility Controls -->
                    <div class="mb-3 border-bottom pb-3">
                        <label class="xx-small fw-bold d-block mb-1">Tampilkan di Perangkat:</label>
                        <div class="btn-group w-100">
                            <button class="btn btn-xs btn-outline-secondary" :class="{active: (form.components[selectedBlockIndex].visibility || 'all') === 'all'}" @click="form.components[selectedBlockIndex].visibility = 'all'"><i class="feather-monitor me-1"></i><i class="feather-smartphone"></i></button>
                            <button class="btn btn-xs btn-outline-secondary" :class="{active: (form.components[selectedBlockIndex].visibility || 'all') === 'desktop_only'}" @click="form.components[selectedBlockIndex].visibility = 'desktop_only'"><i class="feather-monitor me-1"></i> Saja</button>
                            <button class="btn btn-xs btn-outline-secondary" :class="{active: (form.components[selectedBlockIndex].visibility || 'all') === 'mobile_only'}" @click="form.components[selectedBlockIndex].visibility = 'mobile_only'"><i class="feather-smartphone me-1"></i> Saja</button>
                        </div>
                    </div>

                    <!-- PROPERTIES FORM BASED ON TYPE -->
                    <div class="properties-form">
                        
                        <!-- Common: Background Color -->
                        <div class="mb-3" v-if="hasProperty('bgColor')">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small mb-0">Background Color</label>
                                <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('bg_color')"></i>
                            </div>
                            <div class="d-flex gap-2">
                                <input type="color" class="form-control form-control-color" v-model="activeBlockData.bgColor" title="Choose color">
                                <input type="text" class="form-control form-control-sm" v-model="activeBlockData.bgColor">
                            </div>
                        </div>

                        <!-- Type: HERO -->
                        <template v-if="activeBlockType === 'hero'">
                            <div class="mb-3">
                                <label class="form-label small">Headline</label>
                                <input type="text" class="form-control form-control-sm" v-model="activeBlockData.headline">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Ukuran Headline (px)</label>
                                <input type="number" class="form-control form-control-sm" v-model="activeBlockData.headlineSize" placeholder="Bawaan: 24">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Sub-Headline</label>
                                <textarea class="form-control form-control-sm" rows="2" v-model="activeBlockData.subheadline"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Ukuran Sub-Headline (px)</label>
                                <input type="number" class="form-control form-control-sm" v-model="activeBlockData.subheadlineSize" placeholder="Bawaan: 14">
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label small mb-0">Text Color</label>
                                    <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('text_color')"></i>
                                </div>
                                <input type="color" class="form-control form-control-color w-100" v-model="activeBlockData.textColor">
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label small mb-0">Gambar URL (Opsional)</label>
                                    <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('image_url')"></i>
                                </div>
                                <input type="text" class="form-control form-control-sm mb-1" v-model="activeBlockData.image" placeholder="https://...">
                                <input type="file" class="form-control form-control-sm" @change="handleImageUpload($event, 'image')">
                            </div>
                        </template>

                        <!-- Type: CTA BUTTON -->
                        <template v-if="activeBlockType === 'cta'">
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label small mb-0">Label Tombol</label>
                                    <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('btn_label')"></i>
                                </div>
                                <input type="text" class="form-control form-control-sm" v-model="activeBlockData.label">
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label small mb-0">Link Tujuan (URL)</label>
                                    <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('cta_link')"></i>
                                </div>
                                <input type="text" class="form-control form-control-sm" v-model="activeBlockData.link" placeholder="https://wa.me/...">
                                <small class="text-muted xx-small mt-1 d-block">Contoh: https://wa.me/62812... atau https://shopee.co.id/...</small>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label small mb-0">Warna Tombol</label>
                                    <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('btn_color')"></i>
                                </div>
                                <input type="color" class="form-control form-control-color w-100" v-model="activeBlockData.btnColor">
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label small mb-0">Warna Teks Tombol</label>
                                    <i class="feather-info text-primary cursor-pointer xx-small" @click="showHelp('text_color')"></i>
                                </div>
                                <input type="color" class="form-control form-control-color w-100" v-model="activeBlockData.btnTextColor">
                            </div>
                        </template>

                        <!-- Type: TEXT (VISUAL EDITOR) -->
                        <template v-if="activeBlockType === 'text'">
                            <div class="mb-3">
                                <label class="form-label small mb-2">Konten Teks (Visual Editor)</label>
                                
                                <!-- VISUAL TOOLBAR -->
                                <div class="text-editor-toolbar bg-white border rounded-top p-1 d-flex flex-wrap gap-1 sticky-top shadow-sm" style="border-bottom: 1px solid #dee2e6 !important; z-index: 10;">
                                    <select class="form-select form-select-sm border-0 bg-light px-1 py-0" style="width: auto; font-size: 11px; height: 26px;" @change="execCmd('formatBlock', $event.target.value)" title="Format Teks">
                                        <option value="P">Teks Normal</option>
                                        <option value="H1">Judul H1</option>
                                        <option value="H2">Judul H2</option>
                                        <option value="H3">Judul H3</option>
                                        <option value="H4">Judul H4</option>
                                        <option value="H5">Judul H5</option>
                                        <option value="H6">Judul H6</option>
                                    </select>
                                    <select class="form-select form-select-sm border-0 bg-light px-1 py-0" style="width: auto; font-size: 11px; height: 26px;" @change="execCmd('fontSize', $event.target.value)" title="Ukuran Font">
                                        <option value="">Ukuran</option>
                                        <option value="1">1 (Sangat Kecil)</option>
                                        <option value="2">2 (Kecil)</option>
                                        <option value="3">3 (Normal)</option>
                                        <option value="4">4 (Sedang)</option>
                                        <option value="5">5 (Besar)</option>
                                        <option value="6">6 (Sangat Besar)</option>
                                        <option value="7">7 (Raksasa)</option>
                                    </select>
                                    <div class="vr mx-0"></div>
                                    <button type="button" class="btn btn-sm btn-light border-0" @click="execCmd('bold')" title="Bold (Tebal)">
                                        <strong>B</strong>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light border-0" @click="execCmd('italic')" title="Italic (Miring)">
                                        <em>I</em>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light border-0" @click="execCmd('underline')" title="Underline">
                                        <u>U</u>
                                    </button>
                                    <div class="vr mx-1"></div>
                                    <button type="button" class="btn btn-sm btn-light border-0" @click="execCmd('insertUnorderedList')" title="Bullet List">
                                        <i class="feather-list"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light border-0" @click="execCmd('insertOrderedList')" title="Numbered List">
                                        <i class="feather-hash"></i>
                                    </button>
                                    <div class="vr mx-1"></div>
                                    <button type="button" class="btn btn-sm btn-light border-0" @click="execCmd('justifyLeft'); activeBlockData.align='left'" title="Rata Kiri">
                                        <i class="feather-align-left"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light border-0" @click="execCmd('justifyCenter'); activeBlockData.align='center'" title="Rata Tengah">
                                        <i class="feather-align-center"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-light border-0" @click="execCmd('justifyRight'); activeBlockData.align='right'" title="Rata Kanan">
                                        <i class="feather-align-right"></i>
                                    </button>
                                </div>
                                
                                <!-- EDITABLE AREA -->
                                <div 
                                    class="form-control bg-white visual-editor-content" 
                                    contenteditable="true"
                                    @input="updateContentFromVisual"
                                    @focus="isEditing = true"
                                    @blur="isEditing = false"
                                    ref="visualEditor"
                                    style="min-height: 200px; max-height: 400px; overflow-y: auto; border-top-left-radius: 0 !important; border-top-right-radius: 0 !important;"
                                ></div>
                                
                                <small class="text-muted xx-small d-block mt-1">
                                    💡 Ketik langsung seperti di Word. Gunakan toolbar untuk formatting.
                                </small>
                            </div>
                        </template>

                        <!-- CSS FIX FOR VISIBILITY -->
                        <component is="style">
                            .visual-editor-content ul, .visual-editor-content ol,
                            .preview-block ul, .preview-block ol {
                                margin-left: 20px !important;
                                padding-left: 20px !important;
                            }
                            .visual-editor-content ul, .preview-block ul { list-style-type: disc !important; }
                            .visual-editor-content ol, .preview-block ol { list-style-type: decimal !important; }
                        </component>

                        <!-- Type: VIDEO -->
                        <template v-if="activeBlockType === 'video'">
                            <div class="mb-3">
                                <label class="form-label small">Youtube Link</label>
                                <input type="text" class="form-control form-control-sm" v-model="activeBlockData.url" placeholder="https://youtube.com/watch?v=...">
                            </div>
                        </template>

                         <!-- Type: IMAGE -->
                          <template v-if="activeBlockType === 'image'">
                            <div class="mb-3">
                                <label class="form-label small">Image URL</label>
                                <input type="text" class="form-control form-control-sm mb-2" v-model="activeBlockData.url" placeholder="https://...">
                                <p class="text-center small my-1">- ATAU -</p>
                                <input type="file" class="form-control form-control-sm" @change="handleImageUpload($event, 'url')">
                            </div>
                        </template>

                        <!-- Type: FEATURES (GRID) -->
                        <template v-if="activeBlockType === 'features'">
                            <div class="mb-3">
                                <label class="form-label small">Jumlah Kolom (Desktop)</label>
                                <select class="form-select form-select-sm" v-model="activeBlockData.columns">
                                    <option :value="2">2 Kolom</option>
                                    <option :value="3">3 Kolom</option>
                                    <option :value="4">4 Kolom</option>
                                </select>
                            </div>
                            <div class="border rounded p-2 mb-3 bg-light" v-for="(item, i) in activeBlockData.items" :key="i">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="small fw-bold">Item #{{ i+1 }}</span>
                                    <button class="btn btn-link text-danger p-0" @click="activeBlockData.items.splice(i,1)" v-if="activeBlockData.items.length > 1">
                                        <i class="feather-trash-2"></i>
                                    </button>
                                </div>
                                <input type="text" class="form-control form-control-sm mb-2" v-model="item.icon" placeholder="Icon (feather-star)">
                                <input type="text" class="form-control form-control-sm mb-2" v-model="item.title" placeholder="Judul Fitur">
                                <textarea class="form-control form-control-sm" rows="2" v-model="item.text" placeholder="Deskripsi ringkas"></textarea>
                            </div>
                            <button class="btn btn-outline-primary btn-sm w-100" @click="activeBlockData.items.push({icon: 'feather-check', title: 'Fitur Baru', text: 'Deskripsi fitur.'})">
                                + Tambah Item Grid
                            </button>
                        </template>
                        
                        <!-- Type: PROFILE HEADER -->
                        <template v-if="activeBlockType === 'profile_header'">
                            <div class="mb-3 border-bottom pb-2">
                                <label class="form-label small fw-bold">Pengaturan Profil</label>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Foto Profil (URL)</label>
                                <input type="text" class="form-control form-control-sm mb-1" v-model="activeBlockData.image" placeholder="https://...">
                                <input type="file" class="form-control form-control-sm" @change="handleImageUpload($event, 'image')">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Nama / Username</label>
                                <input type="text" class="form-control form-control-sm" v-model="activeBlockData.name" placeholder="Contoh: @AlexCreative">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Ukuran Nama (px)</label>
                                <input type="number" class="form-control form-control-sm" v-model="activeBlockData.nameSize" placeholder="Bawaan: 20">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Deskripsi Singkat</label>
                                <input type="text" class="form-control form-control-sm" v-model="activeBlockData.title" placeholder="Contoh: Digital Studio">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Ukuran Deskripsi (px)</label>
                                <input type="number" class="form-control form-control-sm" v-model="activeBlockData.titleSize" placeholder="Bawaan: 14">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Ukuran Foto ({{ activeBlockData.imageSize }}px)</label>
                                <input type="range" class="form-range" min="50" max="250" step="10" v-model="activeBlockData.imageSize">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Warna Teks</label>
                                <input type="color" class="form-control form-control-color w-100" v-model="activeBlockData.textColor">
                            </div>
                        </template>

                        <!-- Type: CONTACT FORM -->
                        <template v-if="activeBlockType === 'contact_form'">
                            <div class="mb-3">
                                <label class="form-label small">Judul Form</label>
                                <input type="text" class="form-control form-control-sm" v-model="activeBlockData.title">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Ukuran Judul (px)</label>
                                <input type="number" class="form-control form-control-sm" v-model="activeBlockData.titleSize" placeholder="Bawaan: 20">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Label Tombol</label>
                                <input type="text" class="form-control form-control-sm" v-model="activeBlockData.btnLabel">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Warna Tombol</label>
                                <input type="color" class="form-control form-control-color w-100" v-model="activeBlockData.btnColor">
                            </div>
                            
                            <hr class="my-3">
                            <h6 class="small fw-bold mb-2">Custom Fields</h6>
                            <p class="xx-small text-muted mb-3">Atur field form dan pilih kolom database tujuan</p>
                            
                            <div class="border rounded p-2 mb-3 bg-light" v-for="(field, fi) in activeBlockData.fields" :key="fi">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="small fw-bold">Field #{{ fi+1 }}</span>
                                    <button class="btn btn-link text-danger p-0" @click="activeBlockData.fields.splice(fi,1)" v-if="activeBlockData.fields.length > 1">
                                        <i class="feather-trash-2"></i>
                                    </button>
                                </div>
                                
                                <div class="mb-2">
                                    <label class="xx-small fw-bold text-muted">Label Field</label>
                                    <input type="text" class="form-control form-control-sm" v-model="field.label" placeholder="Label (misal: Email)" @blur="autoSuggestMapping(field)">
                                </div>
                                
                                <div class="mb-2">
                                    <label class="xx-small fw-bold text-muted">Type Input</label>
                                    <select class="form-select form-select-sm" v-model="field.type">
                                        <option value="text">Text</option>
                                        <option value="email">Email</option>
                                        <option value="tel">Telepon</option>
                                        <option value="number">Angka</option>
                                        <option value="textarea">Text Area</option>
                                    </select>
                                </div>
                                
                                <div class="mb-2">
                                    <label class="xx-small fw-bold text-muted">Placeholder</label>
                                    <input type="text" class="form-control form-control-sm" v-model="field.placeholder" placeholder="Teks petunjuk...">
                                </div>
                                
                                <!-- DATABASE MAPPING SELECTOR -->
                                <div class="mb-2 p-2 bg-white rounded border">
                                    <label class="xx-small fw-bold text-primary mb-1">
                                        <i class="feather-database"></i> Mapping Database
                                    </label>
                                    <select class="form-select form-select-sm mb-1" v-model="field.dbMapping">
                                        <optgroup v-for="category in ['Standard', 'Demografis', 'Lokasi', 'Custom', 'Extra']" :key="category" :label="category">
                                            <option v-for="opt in databaseMappingOptions.filter(o => o.category === category)" :key="opt.value" :value="opt.value">
                                                {{ opt.label }} {{ opt.badge ? '(' + opt.badge + ')' : '' }}
                                            </option>
                                        </optgroup>
                                    </select>
                                    <small class="xx-small text-muted d-block" v-if="getMappingDescription(field.dbMapping)">
                                        💡 {{ getMappingDescription(field.dbMapping) }}
                                    </small>
                                    <small class="xx-small text-success d-block" v-if="getMappingOption(field.dbMapping)?.recommended">
                                        ✓ Recommended
                                    </small>
                                </div>
                                
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" v-model="field.required">
                                    <label class="form-check-label xx-small">Wajib diisi</label>
                                </div>
                            </div>
                            
                            <button class="btn btn-outline-primary btn-sm w-100" @click="addNewField">
                                + Tambah Field
                            </button>
                            
                            <!-- MAPPING PREVIEW -->
                            <div class="mt-3 p-2 bg-info bg-opacity-10 rounded border border-info" v-if="activeBlockData.fields.length > 0">
                                <div class="xx-small fw-bold text-info mb-1">📊 Preview Mapping:</div>
                                <div class="xx-small" v-for="(field, idx) in activeBlockData.fields" :key="idx">
                                    "{{ field.label }}" → <span class="badge bg-secondary">{{ getMappingLabel(field.dbMapping) }}</span>
                                </div>
                            </div>
                        </template>

                         <!-- Type: SPACER -->
                         <template v-if="activeBlockType === 'spacer'">
                            <div class="mb-3">
                                <label class="form-label small">Tinggi (px)</label>
                                <input type="range" class="form-range" min="10" max="200" v-model="activeBlockData.height">
                                <div class="text-end small">{{ activeBlockData.height }}px</div>
                            </div>
                        </template>

                        <!-- Type: COUNTDOWN -->
                        <template v-if="activeBlockType === 'countdown'">
                            <div class="mb-3">
                                <label class="form-label small">Label Teks</label>
                                <input type="text" class="form-control form-control-sm" v-model="activeBlockData.label">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Waktu Berakhir (Format: YYYY-MM-DD HH:mm:ss)</label>
                                <input type="text" class="form-control form-control-sm" v-model="activeBlockData.endTime" placeholder="2026-12-31 23:59:59">
                                <small class="xx-small text-muted">Jika kosong, akan auto-refresh tiap 24 jam.</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small">Warna Teks</label>
                                <input type="color" class="form-control form-control-color w-100" v-model="activeBlockData.textColor">
                            </div>
                        </template>

                        <!-- Type: FAQ -->
                        <template v-if="activeBlockType === 'faq'">
                            <div class="mb-2 border-bottom pb-2" v-for="(item, idx) in activeBlockData.items" :key="idx">
                                <div class="d-flex justify-content-between">
                                    <label class="xx-small fw-bold">FAQ #{{ idx+1 }}</label>
                                    <button class="btn btn-link text-danger p-0" @click="activeBlockData.items.splice(idx,1)"><i class="feather-trash-2"></i></button>
                                </div>
                                <input type="text" class="form-control form-control-sm mb-1" v-model="item.q" placeholder="Pertanyaan">
                                <textarea class="form-control form-control-sm" rows="2" v-model="item.a" placeholder="Jawaban"></textarea>
                            </div>
                            <button class="btn btn-outline-primary btn-sm w-100 mt-2" @click="addNewFaqItem">
                                + Tambah FAQ
                            </button>
                        </template>

                        <!-- Type: TESTIMONIAL -->
                        <template v-if="activeBlockType === 'testimonial'">
                            <div class="mb-3 border-bottom pb-3" v-for="(item, idx) in activeBlockData.items" :key="idx">
                                <div class="d-flex justify-content-between">
                                    <label class="xx-small fw-bold">Testimoni #{{ idx+1 }}</label>
                                    <button class="btn btn-link text-danger p-0" @click="activeBlockData.items.splice(idx,1)"><i class="feather-trash-2"></i></button>
                                </div>
                                <input type="text" class="form-control form-control-sm mb-1" v-model="item.name" placeholder="Nama Pelanggan">
                                <textarea class="form-control form-control-sm mb-1" rows="2" v-model="item.review" placeholder="Isi Testimonial"></textarea>
                                <div class="d-flex align-items-center">
                                    <label class="xx-small me-2">Rating:</label>
                                    <select class="form-select form-select-sm" style="width: 80px;" v-model="item.rating">
                                        <option v-for="n in 5" :key="n" :value="n">{{ n }} Bintang</option>
                                    </select>
                                </div>
                            </div>
                            <button class="btn btn-outline-primary btn-sm w-100 mt-2" @click="addNewTestimonialItem">
                                + Tambah Testimoni
                            </button>
                        </template>

                        <!-- Type: PRODUCT LIST (TOKO PINTAR) -->
                        <template v-if="activeBlockType === 'product_list'">
                            <div class="mb-3 p-3 border rounded shadow-sm bg-white">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label small mb-0 fw-bold text-primary"><i class="feather-database me-1"></i> Sumber Data Produk</label>
                                </div>
                                <select class="form-select form-select-sm border-primary" v-model="activeBlockData.sourceType">
                                    <option value="manual">Manual (Input Satu per Satu)</option>
                                    <option value="inventory">Otomatis dari Inventory (Toko Pintar)</option>
                                </select>
                                <small class="text-muted xx-small mt-2 d-block" v-if="activeBlockData.sourceType === 'inventory'">
                                    💡 <b>Panduan:</b> Sistem akan otomatis menampilkan produk dari stok Gudang/Inventory Anda. Fitur Keranjang Belanja & Checkout WA otomatis aktif!
                                </small>
                            </div>

                            <div class="mb-3" v-if="activeBlockData.sourceType === 'inventory'">
                                <label class="form-label small fw-bold">Pilih Kategori Inventory</label>
                                <select class="form-select form-select-sm" v-model="activeBlockData.categoryId">
                                    <option :value="null">-- Tampilkan Semua Produk --</option>
                                    <option v-for="cat in props.inventoryCategories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                                </select>
                                <small class="text-muted xx-small mt-1 d-block">Pilih kategori spesifik jika Anda hanya ingin menampilkan produk tertentu di halaman ini.</small>
                            </div>

                             <div class="mb-3">
                                <label class="form-label small fw-bold">Tampilan Kolom Produk</label>
                                <select class="form-select form-select-sm" v-model="activeBlockData.columns">
                                    <option :value="1">1 Kolom (List Panjang)</option>
                                    <option :value="2">2 Kolom (Grid Toko - Direkomendasikan)</option>
                                    <option :value="3">3 Kolom (Desktop Only)</option>
                                </select>
                            </div>

                            <template v-if="activeBlockData.sourceType === 'manual' || !activeBlockData.sourceType">
                                <hr class="my-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small fw-bold">Daftar Produk Manual</span>
                                </div>
                                <div class="mb-3 border-bottom pb-3" v-for="(item, idx) in activeBlockData.items" :key="idx">
                                    <div class="d-flex justify-content-between">
                                        <label class="xx-small fw-bold text-primary">Produk #{{ idx+1 }}</label>
                                        <button class="btn btn-link text-danger p-0" @click="activeBlockData.items.splice(idx,1)" title="Hapus Produk"><i class="feather-trash-2"></i></button>
                                    </div>
                                    <div class="mb-2">
                                        <label class="xx-small">Gambar Produk</label>
                                        <input type="text" class="form-control form-control-sm mb-1" v-model="item.image" placeholder="https://...">
                                        <input type="file" class="form-control form-control-sm" @change="(e) => {
                                            const file = e.target.files[0];
                                            if(file){
                                                const reader = new FileReader();
                                                reader.onload = (res) => item.image = res.target.result;
                                                reader.readAsDataURL(file);
                                            }
                                        }">
                                    </div>
                                    <input type="text" class="form-control form-control-sm mb-1" v-model="item.name" placeholder="Nama Produk">
                                    <div class="row g-2 mb-1">
                                        <div class="col-6">
                                            <label class="xx-small">Harga Promo</label>
                                            <input type="number" class="form-control form-control-sm" v-model="item.price">
                                        </div>
                                        <div class="col-6">
                                            <label class="xx-small">Harga Coret</label>
                                            <input type="number" class="form-control form-control-sm" v-model="item.originalPrice">
                                        </div>
                                    </div>
                                    <div class="mb-2 bg-light p-2 rounded border">
                                        <div class="form-check form-switch mb-1">
                                            <input class="form-check-input" type="checkbox" v-model="item.isWA" :id="'wa-check-'+idx">
                                            <label class="form-check-label xx-small fw-bold" :for="'wa-check-'+idx">Otomatis Checkout WA</label>
                                        </div>
                                        <div v-if="item.isWA">
                                            <label class="xx-small">No. WA Tujuan (628...)</label>
                                            <input type="text" class="form-control form-control-sm" v-model="item.waNumber" placeholder="62812345678">
                                        </div>
                                        <div v-else>
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <label class="xx-small mb-0">Link Tujuan (URL)</label>
                                            </div>
                                            <input type="text" class="form-control form-control-sm" v-model="item.link" placeholder="https://...">
                                            <small class="text-muted xx-small mt-1 d-block">Contoh: https://wa.me/... atau https://shopee.co.id/...</small>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-outline-primary btn-sm w-100 mt-2 fw-bold shadow-sm" @click="activeBlockData.items.push({ image: '', name: 'Produk Baru', price: '0', originalPrice: '0', link: '#', isWA: true, waNumber: props.lp ? props.lp.floating_wa_number : '' })">
                                    + Tambah Produk Manual
                                </button>
                            </template>
                        </template>

                    </div>


                </div>
                <div class="p-3 text-center text-muted mt-5" v-else>
                    <i class="feather-edit-2 fs-1 mb-3 opacity-25"></i>
                    <p class="small">Klik salah satu komponen<br>di layar preview untuk mengedit.</p>
                </div>
            </div>

        </div>

        <!-- MOBILE BOTTOM NAVIGATION -->
        <div class="mobile-bottom-nav d-lg-none fixed-bottom bg-white border-top d-flex justify-content-around py-2 shadow-lg" style="height: 60px;">
            <button class="btn btn-link text-decoration-none d-flex flex-column align-items-center border-0" 
                    :class="activeMobileTab === 'components' ? 'text-primary' : 'text-muted'"
                    @click="activeMobileTab = 'components'">
                <i class="feather-plus-square"></i>
                <span class="mt-1" style="font-size: 10px;">Tambah</span>
            </button>
            <button class="btn btn-link text-decoration-none d-flex flex-column align-items-center border-0" 
                    :class="activeMobileTab === 'preview' ? 'text-primary' : 'text-muted'"
                    @click="activeMobileTab = 'preview'">
                <i class="feather-eye"></i>
                <span class="mt-1" style="font-size: 10px;">Preview</span>
            </button>
            <button class="btn btn-link text-decoration-none d-flex flex-column align-items-center border-0" 
                    :class="activeMobileTab === 'properties' ? 'text-primary' : 'text-muted'"
                    @click="activeMobileTab = 'properties'">
                <i class="feather-edit-2"></i>
                <span class="mt-1" style="font-size: 10px;">Edit</span>
            </button>
        </div>
    </div>
</template>

<script setup>
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import { ref, computed, watch, nextTick } from 'vue';
import Swal from 'sweetalert2';

const props = defineProps({
    lp: Object, 
    devices: Array,
    ais: Array,
    followups: Array,
    inventoryProducts: Array,
    inventoryCategories: Array
});

const goBack = () => {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('source') === 'tokopintar') {
        router.visit('/toko-pintar/design');
    } else {
        router.visit('/landingpage-pro');
    }
};

// INITIAL STATE
const form = useForm({
    id: props.lp ? props.lp.id : null,
    title: props.lp ? props.lp.title : 'My Landing Page',
    url: props.lp ? props.lp.url : '',
    device_id: props.lp ? props.lp.device_id : null,
    inventory_product_id: props.lp ? props.lp.inventory_product_id : null,
    meta_description: props.lp ? props.lp.meta_description : '',
    meta_image: props.lp ? props.lp.meta_image : '',
    fb_pixel: props.lp ? props.lp.fb_pixel : '',
    google_analytics: props.lp ? props.lp.google_analytics : '',
    header_scripts: props.lp ? props.lp.header_scripts : '',
    footer_scripts: props.lp ? props.lp.footer_scripts : '',
    redirect_url: props.lp ? props.lp.redirect_url : '',
    enable_auto_reply: props.lp ? !!props.lp.enable_auto_reply : false,
    auto_reply_message: props.lp ? props.lp.auto_reply_message : 'Halo [name], terima kasih sudah menghubungi kami. Pesan Anda telah kami terima.',
    followups: props.followups ? props.followups.map(f => ({ id: f.id, hari: f.hari, jam: f.jam, message: f.message })) : [],
    enable_lead_rotator: props.lp ? !!props.lp.enable_lead_rotator : false,
    rotator_numbers: props.lp && props.lp.rotator_numbers ? props.lp.rotator_numbers : [],
    webhook_url: props.lp ? props.lp.webhook_url : '',
    contact_tags: props.lp ? props.lp.contact_tags : '',
    ai_assistant_id: props.lp ? props.lp.ai_assistant_id : null,
    google_sheet_id: props.lp ? props.lp.google_sheet_id : '',
    floating_wa: props.lp ? !!props.lp.floating_wa : false,
    floating_wa_number: props.lp ? props.lp.floating_wa_number : '',
    floating_wa_text: props.lp ? props.lp.floating_wa_text : 'Halo admin, saya ingin bertanya...',
    template_id: props.lp ? props.lp.template_id : null,
    components: props.lp && props.lp.components ? props.lp.components : [],
    design: props.lp && props.lp.design ? {
        primaryColor: props.lp.design.primaryColor || '#3b82f6',
        fontFamily: props.lp.design.fontFamily || 'Inter',
        borderRadius: props.lp.design.borderRadius || 8,
        socialProof: !!props.lp.design.socialProof,
        animations: !!props.lp.design.animations,
        exitIntent: props.lp.design.exitIntent || { enable: false, title: 'Tunggu Sebentar!', message: 'Dapatkan penawaran spesial sebelum Anda pergi.', buttonText: 'Ambil Sekarang', image: '' },
        globalInfo: props.lp.design.globalInfo || {}
    } : { 
        primaryColor: '#3b82f6', 
        fontFamily: 'Inter', 
        borderRadius: 8,
        socialProof: false,
        animations: true,
        exitIntent: { enable: false, title: 'Tunggu Sebentar!', message: 'Dapatkan penawaran spesial sebelum Anda pergi.', buttonText: 'Ambil Sekarang', image: '' },
        globalInfo: {} 
    }
});

const selectedBlockIndex = ref(null);

// ACTIONS UI
const viewMode = ref('mobile'); // 'mobile' | 'desktop'
const activeMobileTab = ref('preview'); // 'components' | 'preview' | 'properties'

const toggleView = (mode) => {
    viewMode.value = mode;
};

// Auto switch tab when selecting a block on mobile
watch(selectedBlockIndex, (newVal) => {
    if (newVal !== null && window.innerWidth < 992) {
        activeMobileTab.value = 'properties';
    }
});

// COMPONENT LIBRARY
const availableComponents = [
    { type: 'hero', label: 'Hero Header', icon: 'feather-layout', visibility: 'all', data: { headline: 'Diskon Spesial 50%', subheadline: 'Hanya hari ini, dapatkan produk terbaik kami.', textColor: '#000000', bgColor: '#ffffff', image: '' } },
    { type: 'text', label: 'Text Block', icon: 'feather-type', visibility: 'all', data: { content: 'Tulis deskripsi produk Anda yang persuasif di sini.', align: 'left', bgColor: '#ffffff' } },
    { type: 'image', label: 'Gambar', icon: 'feather-image', visibility: 'all', data: { url: '', bgColor: 'transparent' } },
    { type: 'video', label: 'Video Youtube', icon: 'feather-youtube', visibility: 'all', data: { url: '', bgColor: 'transparent' } },
    { type: 'cta', label: 'Tombol Beli', icon: 'feather-mouse-pointer', visibility: 'all', data: { label: 'Beli Sekarang via WA', link: '#', btnColor: '#25D366', btnTextColor: '#ffffff', bgColor: 'transparent' } },
    { type: 'features', label: 'Grid / Kolom', icon: 'feather-grid', visibility: 'all', data: { columns: 2, bgColor: '#ffffff', items: [{ icon: 'feather-star', title: 'Fitur 1', text: 'Deskripsi singkat fitur pertama Anda.' }, { icon: 'feather-shield', title: 'Fitur 2', text: 'Deskripsi singkat fitur kedua Anda.' }] } },
    { type: 'contact_form', label: 'Formulir', icon: 'feather-list', visibility: 'all', data: { 
        title: 'Hubungi Kami', 
        btnLabel: 'Kirim Sekarang', 
        btnColor: '#3b82f6', 
        bgColor: '#f8f9fa',
        fields: [
            { label: 'Nama Lengkap', type: 'text', placeholder: 'Contoh: Budi', required: true, dbMapping: 'name' },
            { label: 'No. WhatsApp', type: 'tel', placeholder: '0812...', required: true, dbMapping: 'phone' },
            { label: 'Pesan', type: 'textarea', placeholder: 'Apa yang ingin ditanyakan?', required: false, dbMapping: 'custom_data' }
        ]
    } },
    { type: 'spacer', label: 'Jarak (Spacer)', icon: 'feather-maximize-2', visibility: 'all', data: { height: 30, bgColor: 'transparent' } },
    { type: 'countdown', label: 'Countdown', icon: 'feather-clock', visibility: 'all', data: { endTime: '', label: 'Promo Berakhir Dalam:', bgColor: '#fff4f4', textColor: '#d32f2f' } },
    { type: 'faq', label: 'FAQ / Tanya Jawab', icon: 'feather-help-circle', visibility: 'all', data: { bgColor: '#ffffff', items: [{ q: 'Apakah produk ready?', a: 'Ya, produk selalu ready stok.' }, { q: 'Berapa lama pengiriman?', a: 'Pengiriman memakan waktu 2-3 hari kerja.' }] } },
    { type: 'testimonial', label: 'Testimoni', icon: 'feather-users', visibility: 'all', data: { bgColor: '#f9f9f9', items: [{ name: 'Siska Amelia', review: 'Produknya sangat bagus, pengiriman cepat!', rating: 5, avatar: '' }] } },
    { type: 'profile_header', label: 'Profil / Foto Bulat', icon: 'feather-user', visibility: 'all', data: { name: '@AlexCreative', title: 'Digital Solutions & Creative Studio', image: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop', bgColor: 'transparent', textColor: '#000000', imageSize: 100 } },
    { type: 'product_list', label: 'Toko Pintar (Katalog)', icon: 'feather-shopping-bag', visibility: 'all', data: { sourceType: 'manual', categoryId: null, bgColor: '#ffffff', columns: 2, items: [{ image: '', name: 'Nama Produk', price: '150000', originalPrice: '200000', link: '#', isWA: true, waNumber: props.lp ? props.lp.floating_wa_number : '' }] } },
];

// DATABASE MAPPING OPTIONS (Kolom Contact Database)
const databaseMappingOptions = [
    // Standard Fields (Priority)
    { value: 'name', label: '👤 Nama Kontak', description: 'Nama lengkap customer', category: 'Standard', recommended: true },
    { value: 'phone', label: '📱 WhatsApp/Telepon', description: 'Nomor HP (auto format +62)', category: 'Standard', recommended: true },
    { value: 'email', label: '📧 Email', description: 'Alamat email customer', category: 'Standard', recommended: true },
    { value: 'alamat', label: '🏠 Alamat', description: 'Alamat lengkap pengiriman', category: 'Standard' },
    
    // Demographic
    { value: 'sapaan', label: 'Sapaan', description: 'Bapak/Ibu/Saudara', category: 'Demografis' },
    { value: 'panggilan', label: 'Panggilan', description: 'Nama panggilan', category: 'Demografis' },
    { value: 'tgl_lahir', label: '🎂 Tanggal Lahir', description: 'Format: YYYY-MM-DD', category: 'Demografis' },
    { value: 'jenis_kelamin', label: 'Jenis Kelamin', description: 'L/P', category: 'Demografis' },
    { value: 'agama', label: 'Agama', description: 'Agama customer', category: 'Demografis' },
    { value: 'pekerjaan', label: '💼 Pekerjaan', description: 'Profesi/pekerjaan', category: 'Demografis' },
    
    // Location
    { value: 'provinsi', label: '🗺️ Provinsi', description: 'Provinsi tempat tinggal', category: 'Lokasi' },
    { value: 'kabupaten', label: 'Kabupaten/Kota', description: 'Kab/Kota', category: 'Lokasi' },
    { value: 'kecamatan', label: 'Kecamatan', description: 'Kecamatan', category: 'Lokasi' },
    
    // Custom Parameters
    { value: 'parameter_1', label: '📝 Parameter 1', description: 'Field custom (bisa di-filter di CRM)', category: 'Custom', badge: 'Filterable' },
    { value: 'parameter_2', label: '📝 Parameter 2', description: 'Field custom (bisa di-filter di CRM)', category: 'Custom', badge: 'Filterable' },
    { value: 'parameter_3', label: '📝 Parameter 3', description: 'Field custom (bisa di-filter di CRM)', category: 'Custom', badge: 'Filterable' },
    { value: 'parameter_4', label: '📝 Parameter 4', description: 'Field custom (bisa di-filter di CRM)', category: 'Custom', badge: 'Filterable' },
    { value: 'parameter_5', label: '📝 Parameter 5', description: 'Field custom (bisa di-filter di CRM)', category: 'Custom', badge: 'Filterable' },
    
    // JSON Overflow
    { value: 'custom_data', label: '💾 Extra Data (JSON)', description: 'Data tambahan unlimited (tidak bisa di-filter)', category: 'Extra', badge: 'Unlimited' }
];

// Helper: Auto-suggest mapping based on field label
const suggestMapping = (label) => {
    const labelLower = label.toLowerCase();
    
    // Smart matching
    if (labelLower.includes('nama') || labelLower.includes('name')) return 'name';
    if (labelLower.includes('whatsapp') || labelLower.includes('wa') || labelLower.includes('phone') || labelLower.includes('hp') || labelLower.includes('telepon')) return 'phone';
    if (labelLower.includes('email') || labelLower.includes('e-mail')) return 'email';
    if (labelLower.includes('alamat') || labelLower.includes('address') || labelLower.includes('pengiriman')) return 'alamat';
    if (labelLower.includes('tanggal lahir') || labelLower.includes('tgl lahir') || labelLower.includes('birthday')) return 'tgl_lahir';
    if (labelLower.includes('pekerjaan') || labelLower.includes('profesi') || labelLower.includes('job')) return 'pekerjaan';
    
    // Default to custom_data for unknown fields
    return 'custom_data';
};

// COMPUTED ACTIONS
const activeBlockData = computed({
    get: () => selectedBlockIndex.value !== null ? form.components[selectedBlockIndex.value].data : {},
    set: (val) => { if (selectedBlockIndex.value !== null) form.components[selectedBlockIndex.value].data = val }
});

const activeBlockType = computed(() => selectedBlockIndex.value !== null ? form.components[selectedBlockIndex.value].type : null);

// METHODS
const addComponent = (comp) => {
    // Clone Object to avoid reference issues
    const newBlock = JSON.parse(JSON.stringify(comp)); 
    form.components.push(newBlock);
    selectedBlockIndex.value = form.components.length - 1; // Auto select new block
    
    // Auto scroll bottom
    setTimeout(() => {
        const container = document.querySelector('.canvas-content');
        if(container) container.scrollTop = container.scrollHeight;
    }, 100);
};

const selectBlock = (index) => {
    selectedBlockIndex.value = index;
};

const moveBlock = (index, direction) => {
    const newIndex = index + direction;
    if (newIndex >= 0 && newIndex < form.components.length) {
        // Swap
        const temp = form.components[index];
        form.components[index] = form.components[newIndex];
        form.components[newIndex] = temp;
        selectedBlockIndex.value = newIndex; // Follow selection
    }
};

const removeBlock = (index) => {
    form.components.splice(index, 1);
    selectedBlockIndex.value = null;
};

const hasProperty = (prop) => {
    return activeBlockData.value && activeBlockData.value.hasOwnProperty(prop);
};

const getYoutubeEmbed = (url) => {
    if(!url) return '';
    const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
    const match = url.match(regExp);
    return (match && match[2].length === 11) ? 'https://www.youtube.com/embed/' + match[2] : url;
};

const handleImageUpload = (event, key) => {
    const file = event.target.files[0];
    if (file) {
        // In a real app, upload to server first via separate API, then get URL. 
        // For prototype, we use FileReader for local preview or assume user manually inputs URL.
        // Here we simulate "Uploading..."
        
        // TODO: Create a dedicated upload endpoint if needed.
        // For now, let's just warn user or use base64 (not recommended for large files but ok for prototype)
        const reader = new FileReader();
        reader.onload = (e) => {
            activeBlockData.value[key] = e.target.result; // Base64 Preview
        };
        reader.readAsDataURL(file);
    }
};

const isEditing = ref(false);
const visualEditor = ref(null);

// Execute Visual Command (Native Browser WYSIWYG)
const execCmd = (command, value = null) => {
    document.execCommand(command, false, value);
    // Force sync update
    if(visualEditor.value) {
        activeBlockData.value.content = visualEditor.value.innerHTML;
    }
    // Keep focus
    if(visualEditor.value) visualEditor.value.focus();
};

// Update Data from Visual Div
const updateContentFromVisual = (event) => {
    activeBlockData.value.content = event.target.innerHTML;
};

// Sync Data to Visual Div (Initial Load & Switching Blocks)
// import { watch, nextTick } from 'vue'; // Moved to top

watch(() => selectedBlockIndex.value, async (newVal) => {
    if (newVal !== null && activeBlockType.value === 'text') {
        await nextTick();
        if (visualEditor.value) {
            visualEditor.value.innerHTML = activeBlockData.value.content || '';
        }
    }
});

// Also watch content changes from outside (if needed) but avoid cursor loop
watch(() => activeBlockData.value?.content, (newContent) => {
    if (!isEditing.value && visualEditor.value && visualEditor.value.innerHTML !== newContent) {
        visualEditor.value.innerHTML = newContent || '';
    }
});

const publishPage = () => {
    if (!form.title || !form.url) {
        Swal.fire('Error', 'Judul dan URL Halaman wajib diisi!', 'error');
        return;
    }

    if (form.id) {
        form.put(`/landingpage-pro/${form.id}`, {
            onSuccess: () => Swal.fire('Berhasil', 'Landing Page berhasil diperbarui!', 'success')
        });
    } else {
        form.post('/landingpage-pro', {
            onSuccess: () => Swal.fire('Berhasil', 'Landing Page berhasil dibuat!', 'success')
        });
    }
};

// Drag Logic (Basic)
const startDrag = (evt, item) => {
    evt.dataTransfer.dropEffect = 'copy';
    evt.dataTransfer.effectAllowed = 'copy';
};

const scrollToSidebar = () => {
    // Just a helper
}

// Helper methods for database mapping
const getMappingOption = (value) => {
    return databaseMappingOptions.find(opt => opt.value === value);
};

const getMappingLabel = (value) => {
    const opt = getMappingOption(value);
    return opt ? opt.label : value;
};

const getMappingDescription = (value) => {
    const opt = getMappingOption(value);
    return opt ? opt.description : '';
};

const autoSuggestMapping = (field) => {
    // Auto-suggest mapping if not set or is custom_data
    if (!field.dbMapping || field.dbMapping === 'custom_data') {
        const suggested = suggestMapping(field.label);
        if (suggested) {
            field.dbMapping = suggested;
        }
    }
};

const addNewField = () => {
    const newField = {
        label: 'Field Baru',
        type: 'text',
        placeholder: '',
        required: false,
        dbMapping: 'custom_data' // Default to custom_data
    };
    activeBlockData.value.fields.push(newField);
};

const addNewFaqItem = () => {
    activeBlockData.value.items.push({ q: 'Masukan Pertanyaan?', a: 'Tulis jawaban di sini.' });
};

const addNewTestimonialItem = () => {
    activeBlockData.value.items.push({ name: 'Nama Pelanggan', review: 'Ceritakan pengalaman mereka.', rating: 5, avatar: '' });
};

// HELPERS FOR HELP BUTTONS
const showHelp = (field) => {
    let content = {
        title: '',
        text: '',
        html: ''
    };

    if (field === 'inventory_product') {
        content.title = 'Hubungkan Produk Inventori';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Mengaitkan Landing Page ini dengan salah satu produk aktif di database <b>Inventory</b> Anda.</p>
                <p><b>Kegunaan:</b> Sistem otomatis mengurangi kuantitas/stok barang di inventori Anda seketika setelah pelanggan mengisi form pesanan dan berhasil melakukan pembayaran.</p>
                <p><b>Tips:</b> Pastikan stok barang di menu Inventory terisi agar sistem pelacakan otomatis bekerja dengan akurat.</p>
            </div>
        `;
    } else if (field === 'meta_description') {
        content.title = 'Apa itu Meta Deskripsi?';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Penjelasan singkat yang muncul di hasil pencarian Google di bawah judul halaman Anda.</p>
                <p><b>Kegunaan:</b> Menarik orang untuk klik link Anda saat muncul di Google.</p>
                <p><b>Cara Isi:</b> Tuliskan 1-2 kalimat (max 160 karakter) yang menjelaskan isi promo atau produk Anda secara menarik.</p>
            </div>
        `;
    } else if (field === 'meta_image') {
        content.title = 'Apa itu Sharing Image?';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Gambar yang akan otomatis muncul saat Anda menyebar link landing page ini ke WhatsApp, Facebook, atau Telegram.</p>
                <p><b>Kegunaan:</b> Membuat link Anda terlihat profesional dan menarik (tidak hanya berupa teks polosan).</p>
                <p><b>Cara Mendapatkan:</b> Upload gambar produk Anda ke hosting atau ambil URL gambar dari katalog Anda, lalu copy link gambarnya ke sini.</p>
            </div>
        `;
    } else if (field === 'fb_pixel') {
        content.title = 'Apa itu Facebook Pixel?';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Kode pelacak dari Facebook Ads (Meta Ads).</p>
                <p><b>Kegunaan:</b> Untuk merekam siapa saja yang mengunjungi halaman Anda agar nantinya bisa Anda iklankan ulang (retargeting).</p>
                <p><b>Cara Mendapatkan:</b> Buka Facebook Business Suite -> Events Manager -> Copy angka ID Pixel Anda (misal: 1234567890).</p>
            </div>
        `;
    } else if (field === 'google_analytics') {
        content.title = 'Apa itu Google Analytics?';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Alat analisis statistik pengunjung dari Google.</p>
                <p><b>Kegunaan:</b> Melihat berapa banyak orang yang datang, mereka tinggal di mana, dan jam berapa mereka paling ramai berkunjung.</p>
                <p><b>Cara Mendapatkan:</b> Buka analytics.google.com -> Admin -> Data Streams -> Copy Measurement ID Anda yang berformat <b>G-XXXXX</b>.</p>
            </div>
        `;
    } else if (field === 'primary_color') {
        content.title = 'Warna Utama (Primary Color)';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Menentukan warna dominan untuk tombol, judul, dan aksen di seluruh halaman.</p>
                <p><b>Tips:</b> Gunakan warna branding bisnis Anda (misal: Hijau untuk produk kesehatan, Biru untuk jasa profesional).</p>
            </div>
        `;
    } else if (field === 'font_family') {
        content.title = 'Pilih Karakter Font';
        content.html = `
            <div class="text-start">
                <p>Pilih font yang sesuai dengan kesan bisnis Anda:</p>
                <ul>
                    <li><b>Inter:</b> Modern & Netral.</li>
                    <li><b>Montserrat:</b> Mewah & Tegas.</li>
                    <li><b>Poppins:</b> Ramah & Modern.</li>
                    <li><b>Roboto:</b> Bersih & Formal.</li>
                </ul>
            </div>
        `;
    } else if (field === 'border_radius') {
        content.title = 'Tingkat Kebulatan (Radius)';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Mengatur seberapa membulat sudut-sudut pada tombol, form, dan kotak fitur.</p>
                <p><b>Tips:</b> 0px untuk kesan kaku/profesional, 8-12px untuk kesan modern/lembut.</p>
            </div>
        `;
    } else if (field === 'wa_integration') {
        content.title = 'Integrasi Notifikasi WA';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Menghubungkan landing page dengan nomor WhatsApp Anda.</p>
                <p><b>Kegunaan:</b> Setiap kali ada pembeli mengisi formulir, Anda akan mendapatkan notifikasi instan ke HP Anda melalui device yang dipilih.</p>
            </div>
        `;
    } else if (field === 'floating_wa') {
        content.title = 'Tombol WA Melayang';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Menampilkan icon WhatsApp kecil yang selalu menempel di pojok layar.</p>
                <p><b>Kegunaan:</b> Memudahkan calon pembeli bertanya langsung tanpa harus scroll mencari tombol beli.</p>
            </div>
        `;
    } else if (field === 'redirect_url') {
        content.title = 'Success Redirect URL';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Link tujuan otomatis setelah pengunjung menekan tombol KIRIM pada formulir.</p>
                <p><b>Kegunaan:</b> Sangat penting untuk mengarahkan pembeli ke halaman terima kasih, grup WA, atau link download produk.</p>
            </div>
        `;
    } else if (field === 'custom_scripts') {
        content.title = 'Custom Scripts (Header/Footer)';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Tempat memasang kode pelacak tambahan (seperti TikTok Pixel, Hotjar, atau Live Chat).</p>
                <p><b>Perhatian:</b> Hanya masukkan kode yang valid. Kesalahan kode bisa membuat tampilan halaman berantakan.</p>
            </div>
        `;
    } else if (field === 'social_proof') {
        content.title = '🔔 Social Proof Bubble';
        content.html = `
            <div class="text-start">
                <p><b>Apa ini?</b> Munculan notifikasi kecil di pojok layar yang menginfokan aktivitas pembeli.</p>
                <p><b>Fungsi:</b> Menciptakan efek FOMO (takut ketinggalan) dan meningkatkan kepercayaan pengunjung secara psikologis.</p>
                <p><b>Hasil:</b> Pengunjung akan merasa situs Anda sedang ramai dan banyak peminat.</p>
            </div>
        `;
    } else if (field === 'animations') {
        content.title = '✨ Smooth Animations';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Membuat elemen di website muncul secara perlahan saat di-scroll.</p>
                <p><b>Kenapa pakai ini?</b> Website akan terasa lebih premium, modern, dan tidak kaku.</p>
            </div>
        `;
    } else if (field === 'auto_reply') {
        content.title = '💬 Instant Auto-Reply';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Mengirim pesan WhatsApp otomatis ke pelanggan sesaat setelah mereka mengisi form.</p>
                <p><b>Kegunaan:</b> Memberikan konfirmasi langsung bahwa pesanan/pertanyaan mereka sudah diterima.</p>
                <p><b>Placeholder:</b> Anda bisa gunakan <code class='text-primary'>[name]</code> untuk menyapa nama mereka secara otomatis.</p>
            </div>
        `;
    } else if (field === 'exit_intent') {
        content.title = '🚪 Exit Intent Popup';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Memunculkan penawaran terakhir saat pengunjung ingin menutup halaman atau menekan tombol kembali.</p>
                <p><b>Kenapa pakai ini?</b> Mencegah pengunjung pergi begitu saja tanpa membeli. Seringkali penawaran di detik terakhir (seperti diskon tambahan) bisa merubah keputusan mereka.</p>
                <p><b>Tips:</b> Berikan alasan kuat agar mereka klik tombol di popup tersebut.</p>
            </div>
        `;
    } else if (field === 'lead_rotator') {
        content.title = '🐍 Lead Rotator (Round Robin)';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Membagi notifikasi pesanan masuk secara ADIL dan BERGANTIAN ke tim Customer Service Anda.</p>
                <p><b>Manfaat:</b> Tidak ada CS yang kepenuhan chat, semua dapat jatah yang sama, respon jadi lebih cepat.</p>
                <p><b>Cara Kerja:</b> Jika ada 3 nomor, Lead 1 masuk ke No 1, Lead 2 masuk ke No 2, Lead 3 masuk ke No 3, Lead 4 kembali ke No 1.</p>
            </div>
        `;
    } else if (field === 'webhook') {
        content.title = '⚡ Webhook Outbound';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Mengirimkan data pembeli secara otomatis ke aplikasi lain (Zapier, Make.com, Pabbly, dll).</p>
                <p><b>Advanced:</b> Anda bisa memasukkan data ke Google Sheets, mengaktifkan email marketing, atau mencatat di CRM eksternal secara real-time.</p>
                <p><b>Data:</b> Format data yang dikirim adalah JSON (Contact Info & Form Data).</p>
            </div>
        `;
    } else if (field === 'primary_color') {
        content.title = '🎨 Warna Utama';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Warna dasar yang akan digunakan untuk tombol, link, dan aksen utama di seluruh halaman.</p>
                <p><b>Tips:</b> Gunakan warna yang sesuai dengan brand atau produk Anda agar terlihat profesional.</p>
            </div>
        `;
    } else if (field === 'font_family') {
        content.title = '🔤 Font Halaman';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Menentukan bentuk tulisan di seluruh landing page.</p>
                <p><b>Rekomendasi:</b> <b>Inter</b> (Modern), <b>Poppins</b> (Friendly), atau <b>Montserrat</b> (Elegant).</p>
            </div>
        `;
    } else if (field === 'border_radius') {
        content.title = '📐 Radius Sudut';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Mengatur kebulatan sudut elemen seperti tombol dan kotak input.</p>
                <p><b>Gaya:</b> 0px (Kotak Sempurna), 8px (Modern), 30px (Sangat Bulat/Pill Style).</p>
            </div>
        `;
    } else if (field === 'wa_integration') {
        content.title = '📲 Integrasi WhatsApp';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Menghubungkan Landing Page dengan device WhatsApp Anda yang sudah terhubung di AIWHAT.</p>
                <p><b>Manfaat:</b> Diperlukan jika Anda mengaktifkan Auto-Reply atau notifikasi pesanan ke tim CS.</p>
            </div>
        `;
    } else if (field === 'floating_wa') {
        content.title = '🔘 Tombol WA Mengambang';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Menampilkan tombol WhatsApp yang selalu muncul di pojok layar (tetap diam saat di-scroll).</p>
                <p><b>Kegunaan:</b> Memudahkan pengunjung untuk bertanya kapan saja tanpa harus mencari tombol di body halaman.</p>
            </div>
        `;
    } else if (field === 'bg_color') {
        content.title = '🎨 Background Color';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Mengatur warna latar belakang untuk blok atau komponen ini.</p>
                <p><b>Tips:</b> Anda bisa mengetik 'transparent' jika ingin latar belakang mengikuti warna utama halaman.</p>
            </div>
        `;
    } else if (field === 'text_color') {
        content.title = '✍️ Warna Teks';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Mengatur warna tulisan di dalam blok ini agar kontras dengan warna latar belakang.</p>
            </div>
        `;
    } else if (field === 'btn_label') {
        content.title = '🔘 Label Tombol';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Teks yang muncul di dalam tombol CTA (Call to Action).</p>
                <p><b>Tips:</b> Gunakan kata kerja yang mengajak, seperti "Beli Sekarang", "Daftar Gratis", atau "Hubungi CS".</p>
            </div>
        `;
    } else if (field === 'btn_color') {
        content.title = '🎨 Warna Tombol';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Warna dasar tombol agar terlihat menonjol dan menarik perhatian pengunjung.</p>
            </div>
        `;
    } else if (field === 'image_url') {
        content.title = '🖼️ Gambar / Banner';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Menampilkan foto produk atau banner promosi.</p>
                <p><b>Upload:</b> Anda bisa mengunggah file langsung dari komputer atau memasukkan link gambar dari internet.</p>
            </div>
        `;
    } else if (field === 'meta_description') {
        content.title = '🔍 Meta Deskripsi';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Ringkasan penjelasan halaman yang muncul di bawah judul pada hasil pencarian Google.</p>
                <p><b>Manfaat:</b> Deskripsi yang menarik akan meningkatkan peluang orang mengklik link Anda saat muncul di Google.</p>
            </div>
        `;
    } else if (field === 'meta_image') {
        content.title = '🖼️ Sharing Image (SEO Image)';
        content.html = `
            <div class="text-start">
                <p><b>Apa ini?</b> Gambar yang muncul secara otomatis saat Anda membagikan link Landing Page ini ke WhatsApp, Facebook, atau Twitter.</p>
                <p><b>Tips:</b> Gunakan gambar yang menarik (banner produk) agar orang tertarik untuk mengklik link tersebut.</p>
            </div>
        `;
    } else if (field === 'fb_pixel') {
        content.title = '🔵 Facebook Pixel ID';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Kode pelacak dari Meta/Facebook untuk merekam aktivitas pengunjung di Landing Page Anda.</p>
                <p><b>Manfaat:</b> Sangat penting jika Anda beriklan di FB/IG Ads untuk fitur Retargeting (mengejar orang yang sudah buka web tapi belum beli).</p>
            </div>
        `;
    } else if (field === 'google_analytics') {
        content.title = '📊 Google Analytics ID';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Menghubungkan halaman Anda dengan Google Analytics agar Anda bisa melihat statistik pengunjung secara detail.</p>
                <p><b>Data:</b> Anda bisa tahu berapa orang yang buka, dari kota mana, dan berapa lama mereka membaca halaman Anda.</p>
            </div>
        `;
    } else if (field === 'followup_sequence') {
        content.title = '⏳ Sequence Follow-up';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Mengirimkan pesan WhatsApp secara otomatis beberapa hari setelah pengunjung mengisi form.</p>
                <p><b>Contoh:</b> Hari ke-1 (Sapaan), Hari ke-3 (Edukasi), Hari ke-7 (Promo Terakhir).</p>
                <p><b>Hasil:</b> Meningkatkan penjualan dengan menjaga komunikasi otomatis tanpa harus chat manual satu per satu.</p>
            </div>
        `;
    } else if (field === 'tagging') {
        content.title = '🏷️ Lead Auto-Tagging';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Memberikan label otomatis ke setiap pendaftar dari halaman ini.</p>
                <p><b>Kegunaan:</b> Memudahkan Anda membedakan leads dari promo yang berbeda (misal: 'Promo-Jan' vs 'Promo-Feb') saat mengelola kontak di CRM.</p>
            </div>
        `;
    } else if (field === 'ai_assistant') {
        content.title = '🤖 Pilih AI Assistant';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Menentukan asisten AI mana yang akan membalas pesan dari halaman ini.</p>
                <p><b>Tips:</b> Anda bisa membuat asisten yang berbeda untuk produk yang berbeda agar jawaban AI lebih akurat dan relevan.</p>
            </div>
        `;
    } else if (field === 'google_sheet') {
        content.title = '📊 Sinkronisasi Google Sheets';
        content.html = `
            <div class="text-start">
                <p><b>Fungsi:</b> Mengirim data pendaftar secara real-time ke spreadsheet Google Anda.</p>
                <p><b>Cara Pakai:</b> Masukkan ID yang ada di URL Google Sheet Anda. Pastikan sheet tersebut sudah Anda beri akses 'Editor' ke email service account sistem.</p>
            </div>
        `;
    } else if (field === 'cta_link') {
        content.title = 'Panduan Link Tujuan (URL)';
        content.html = `
            <div class="text-start small">
                <p>Tentukan ke mana pengunjung akan diarahkan saat mengklik tombol ini:</p>
                <ul class="ps-3">
                    <li class="mb-2"><b>WhatsApp:</b> <code class="text-primary">https://wa.me/628123456789</code> (Gunakan kode negara 62).</li>
                    <li class="mb-2"><b>Toko Online:</b> <code class="text-primary">https://shopee.co.id/username</code> atau link Tokopedia Anda.</li>
                    <li class="mb-2"><b>Website:</b> <code class="text-primary">https://namawebsite.com</code></li>
                    <li class="mb-2"><b>Telepon:</b> <code class="text-primary">tel:+628123456789</code> (Langsung panggil nomor).</li>
                </ul>
                <p class="mb-0 text-muted italic">💡 Tips: Selalu awali dengan <b>https://</b> untuk link website.</p>
            </div>
        `;
    }

    Swal.fire({
        title: content.title,
        html: content.html,
        icon: 'info',
        confirmButtonText: 'Paham 👍',
        confirmButtonColor: '#3b82f6'
    });
};

const showGlobalHelp = (section) => {
    if (section === 'seo') {
        Swal.fire({
            title: '🚀 Optimalkan Landing Page Anda!',
            html: `
                <div class="text-start small">
                    <p>Bagian ini membantu halaman Anda agar "dikenali" oleh internet:</p>
                    <ul>
                        <li><b>Google:</b> Gunakan Meta Deskripsi agar muncul di pencarian.</li>
                        <li><b>Media Sosial:</b> Gunakan Sharing Image agar link terlihat cantik saat di-share.</li>
                        <li><b>Iklan Berbayar:</b> Masukkan Pixel atau G-Analytics untuk melacak performa iklan Anda.</li>
                    </ul>
                </div>
            `,
            icon: 'lightbulb',
            confirmButtonText: 'Siap, Laksanakan!',
            confirmButtonColor: '#3b82f6'
        });
    } else if (section === 'design') {
        Swal.fire({
            title: '🎨 Branding Konsisten',
            html: `
                <div class="text-start small">
                    <p>Pengaturan ini berlaku untuk <b>SELURUH HALAMAN</b> secara otomatis:</p>
                    <ul>
                        <li><b>Branding:</b> Sesuaikan warna utama dan font agar sesuai dengan identitas bisnis Anda.</li>
                        <li><b>Radius:</b> Atur tingkat "kebulatan" tombol agar terlihat modern atau profesional.</li>
                    </ul>
                    <p>Membuat landing page Anda terlihat sangat profesional dalam sekejap!</p>
                </div>
            `,
            icon: 'palette',
            confirmButtonText: 'Oke, Saya Mengerti',
            confirmButtonColor: '#3b82f6'
        });
    } else if (section === 'settings') {
        Swal.fire({
            title: '⚙️ Pengaturan Otomatisasi',
            html: `
                <div class="text-start small">
                    <p>Kelola bagaimana sistem merespon pengunjung Anda:</p>
                    <ul>
                        <li><b>Notifikasi:</b> Pastikan device WA aktif agar sales report langsung masuk ke HP.</li>
                        <li><b>Floating Button:</b> Fitur wajib untuk meningkatkan rate konversi chat.</li>
                    </ul>
                </div>
            `,
            icon: 'settings',
            confirmButtonText: 'Lanjutkan',
            confirmButtonColor: '#3b82f6'
        });
    }
};

// TEMPLATE LIBRARY DATA
const templates = [
    {
        id: 'bio_link',
        name: '🔗 Bio Link / Linktree Style',
        description: 'Sangat simpel, elegan, cocok untuk link di bio media sosial.',
        icon: 'feather-link',
        design: { primaryColor: '#000000', fontFamily: 'Montserrat', borderRadius: 30, socialProof: false, animations: true },
        components: [
            { type: 'spacer', data: { height: 40, bgColor: 'transparent' } },
            { type: 'profile_header', data: { name: '@AlexCreative', title: 'Digital Solutions & Creative Studio', image: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=400&auto=format&fit=crop', bgColor: 'transparent', textColor: '#000000', imageSize: 120 } },
            { type: 'cta', data: { label: 'Order via WhatsApp', link: '#', btnColor: '#25D366', btnTextColor: '#ffffff', bgColor: 'transparent' } },
            { type: 'cta', data: { label: 'Kunjungi Website Utama', link: '#', btnColor: '#000000', btnTextColor: '#ffffff', bgColor: 'transparent' } },
            { type: 'cta', data: { label: 'Cek Toko Shopee Kami', link: '#', btnColor: '#ee4d2d', btnTextColor: '#ffffff', bgColor: 'transparent' } },
            { type: 'cta', data: { label: 'Ikuti di Instagram', link: '#', btnColor: '#e1306c', btnTextColor: '#ffffff', bgColor: 'transparent' } }
        ]
    },
    {
        id: 'sales_skincare',
        name: '🚀 Sales Page (Skincare/Herbal)',
        description: 'Cocok untuk jualan produk fisik dengan katalog dan tombol beli WA.',
        icon: 'feather-shopping-bag',
        design: { primaryColor: '#ec4899', fontFamily: 'Poppins', borderRadius: 20, socialProof: true, animations: true },
        components: [
            { type: 'hero', data: { headline: 'Rahasia Kulit Glowing Alami dalam 7 Hari!', subheadline: 'Dapatkan Paket Whitening Serum dengan diskon 50% khusus hari ini.', textColor: '#ffffff', bgColor: '#ec4899', image: '/images/templates_pro/skincare_hero.png' } },
            { type: 'features', data: { columns: 3, bgColor: '#fff1f2', items: [{ icon: 'feather-check-circle', title: 'BPOM RI', text: 'Aman & Teruji' }, { icon: 'feather-heart', title: 'Alami', text: 'Tanpa Merkuri' }, { icon: 'feather-truck', title: 'COD', text: 'Bayar di Rumah' }] } },
            { type: 'product_list', data: { bgColor: '#ffffff', columns: 2, items: [{ image: 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?q=80&w=400&auto=format&fit=crop', name: 'Glowing Serum', price: '150000', originalPrice: '300000', isWA: true, waNumber: '' }, { image: 'https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?q=80&w=400&auto=format&fit=crop', name: 'Night Cream', price: '125000', originalPrice: '250000', isWA: true, waNumber: '' }] } },
            { type: 'testimonial', data: { bgColor: '#f9f9f9', items: [{ name: 'Sarah Devi', review: 'Serumnya enak banget, enteng dan beneran bikin cerah!', rating: 5, avatar: '/images/templates_pro/customer_avatar1.png' }] } },
            { type: 'contact_form', data: { title: 'Konsultasi Gratis', btnLabel: 'Hubungi CS Sekarang', btnColor: '#ec4899', bgColor: '#fff1f2', fields: [{ label: 'Nama', type: 'text', placeholder: '', required: true, dbMapping: 'name' }, { label: 'No. WA', type: 'tel', placeholder: '', required: true, dbMapping: 'phone' }] } }
        ]
    },
    {
        id: 'service_seminar',
        name: '🎫 Jasa / Seminar / Kelas Online',
        description: 'Layout profesional untuk pendaftaran event atau penawaran jasa.',
        icon: 'feather-award',
        design: { primaryColor: '#2563eb', fontFamily: 'Inter', borderRadius: 8, socialProof: true, animations: true },
        components: [
            { type: 'hero', data: { headline: 'Kuasai Digital Marketing di Tahun 2026', subheadline: 'Workshop eksklusif bareng suhu industri. Daftar sekarang sebelum slot habis!', textColor: '#ffffff', bgColor: '#1e3a8a', image: '/images/templates_pro/seminar_hero.png' } },
            { type: 'countdown', data: { endTime: new Date(Date.now() + 86400000 * 2).toISOString(), label: 'Pendaftaran Ditutup Dalam:', bgColor: '#eff6ff', textColor: '#1e40af' } },
            { type: 'text', data: { content: '<h3 style="text-align:center">Apa yang Akan Anda Pelajari?</h3><ul><li>Strategi Iklan Meta Ads 2026</li><li>Copywriting Berbasis AI</li><li>Automasi Sales Funnel</li></ul>', align: 'left', bgColor: '#ffffff' } },
            { type: 'faq', data: { bgColor: '#f8f9fa', items: [{ q: 'Apakah ada rekaman?', a: 'Ya, semua peserta dapat akses rekaman selamanya.' }, { q: 'Untuk pemula bisa?', a: 'Sangat bisa, kita mulai dari dasar.' }] } },
            { type: 'contact_form', data: { title: 'Daftar Sekarang', btnLabel: 'Amankan Slot Saya', btnColor: '#2563eb', bgColor: '#ffffff', fields: [{ label: 'Nama Lengkap', type: 'text', required: true, dbMapping: 'name' }, { label: 'Alamat Email', type: 'email', required: true, dbMapping: 'email' }, { label: 'No. WA', type: 'tel', required: true, dbMapping: 'phone' }] } }
        ]
    },
    {
        id: 'lead_magnet',
        name: '🎁 Lead Magnet (E-Book/Voucher)',
        description: 'Cara terbaik mengumpulkan database WA dengan bagi-bagi hadiah gratis.',
        icon: 'feather-gift',
        design: { primaryColor: '#f59e0b', fontFamily: 'Poppins', borderRadius: 12, socialProof: true, animations: true },
        components: [
            { type: 'hero', data: { headline: 'GRATIS: E-Book Strategi Iklan Toko Online!', subheadline: 'Pelajari cara ribuan seller dapet omset milyaran dari rumah. Masukkan WA untuk download.', textColor: '#000000', bgColor: '#fffbeb', image: '/images/templates_pro/ebook_marketing.png' } },
            { type: 'features', data: { columns: 2, bgColor: '#ffffff', items: [{ icon: 'feather-book-open', title: '68 Halaman', text: 'Materi daging & aplikatif' }, { icon: 'feather-users', title: '10k+ Alumni', text: 'Sudah mempraktekkan' }] } },
            { type: 'contact_form', data: { title: 'Dapatkan Link Download via WA', btnLabel: 'Download Sekarang (Gratis)', btnColor: '#f59e0b', bgColor: '#fffbeb', fields: [{ label: 'Nama Anda', type: 'text', required: true, dbMapping: 'name' }, { label: 'No. WhatsApp', type: 'tel', required: true, dbMapping: 'phone' }] } }
        ]
    },
    {
        id: 'food_menu',
        name: '🍔 Katalog Kuliner / Resto',
        description: 'Tampilkan menu makanan Anda dengan foto yang menggugah selera.',
        icon: 'feather-coffee',
        design: { primaryColor: '#e11d48', fontFamily: 'Outfit', borderRadius: 15, socialProof: true, animations: true },
        components: [
            { type: 'hero', data: { headline: 'Bakso Sultan: Rasa Bintang 5, Harga Kaki 5', subheadline: 'Dibuat dari daging sapi pilihan dengan bumbu rahasia rempah Indonesia.', textColor: '#ffffff', bgColor: '#e11d48', image: '/images/templates_pro/bakso_hero.png' } },
            { type: 'product_list', data: { bgColor: '#ffffff', columns: 2, items: [{ image: 'https://images.unsplash.com/photo-1541529086526-db283c563270?q=80&w=400&auto=format&fit=crop', name: 'Bakso Mercon', price: '25000', originalPrice: '35000', isWA: true, waNumber: '' }, { image: 'https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?q=80&w=400&auto=format&fit=crop', name: 'Bakso Urat Jumbo', price: '30000', originalPrice: '40000', isWA: true, waNumber: '' }, { image: 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=400&auto=format&fit=crop', name: 'Es Teh Manis', price: '5000', originalPrice: '8000', isWA: true, waNumber: '' }] } },
            { type: 'faq', data: { bgColor: '#fff1f2', items: [{ q: 'Ada promo hari ini?', a: 'Beli 3 gratis 1 es jeruk khusus hari Jumat!' }, { q: 'Buka jam berapa?', a: 'Kita buka jam 10.00 sampai 21.00 WIB.' }] } },
            { type: 'contact_form', data: { title: 'Pesan Antar (Delivery)', btnLabel: 'Order via WhatsApp', btnColor: '#e11d48', bgColor: '#ffffff', fields: [{ label: 'Nama', type: 'text', required: true, dbMapping: 'name' }, { label: 'Alamat Lengkap', type: 'textarea', required: true, dbMapping: 'alamat' }, { label: 'No. WA', type: 'tel', required: true, dbMapping: 'phone' }] } }
        ]
    },
    {
        id: 'property_luxury',
        name: '🏠 Properti / Mobil / Umroh (High Ticket)',
        description: 'Tampilan mewah & eksklusif untuk produk bernilai tinggi.',
        icon: 'feather-home',
        design: { primaryColor: '#0f172a', fontFamily: 'Montserrat', borderRadius: 4, socialProof: true, animations: true },
        components: [
            { type: 'hero', data: { headline: 'Hunian Mewah di Jantung Kota Sejuta Harapan', subheadline: 'Dapatkan unit eksklusif dengan view pegunungan dan fasilitas bintang 5. Booking sekarang!', textColor: '#ffffff', bgColor: '#1e293b', image: '/images/templates_pro/luxury_villa.png' } },
            { type: 'features', data: { columns: 2, bgColor: '#f8fafc', items: [{ icon: 'feather-map-pin', title: 'Lokasi Strategis', text: '5 Menit ke Akses Tol & Stasiun' }, { icon: 'feather-shield', title: 'Keamanan Premium', text: 'Sistem Keamanan 24 Jam & Smart Home' }, { icon: 'feather-award', title: 'Legalitas Aman', text: 'Sertifikat SHM & IMB Sudah Pecah' }, { icon: 'feather-star', title: 'Fasilitas Lengkap', text: 'Clubhouse, Gym, dan Kolam Renang' }] } },
            { type: 'text', data: { content: '<div style="padding:20px;border:1px solid #ddd;border-radius:8px"><h5>Spesifikasi Unit:</h5><ul><li>Luas Tanah: 120m2</li><li>Luas Bangunan: 150m2</li><li>Kamar Tidur: 3+1</li><li>Kamar Mendi: 3</li><li>Carport: 2 Mobil</li></ul></div>', align: 'left', bgColor: '#ffffff' } },
            { type: 'faq', data: { bgColor: '#f1f5f9', items: [{ q: 'Apakah bisa KPR?', a: 'Sangat bisa! Kami bekerja sama dengan banyak Bank besar untuk suku bunga rendah.' }, { q: 'Kapan unit bisa serah terima?', a: 'Estimasi serah terima adalah 12 bulan setelah akad.' }] } },
            { type: 'contact_form', data: { title: 'Dapatkan Brosur & Price List Lengkap', btnLabel: 'Download Sekarang via WA', btnColor: '#0f172a', bgColor: '#ffffff', fields: [{ label: 'Nama Lengkap', type: 'text', required: true, dbMapping: 'name' }, { label: 'Nomor WhatsApp', type: 'tel', required: true, dbMapping: 'phone' }] } }
        ]
    },
    {
        id: 'personal_portfolio',
        name: '👤 Personal Portfolio / CV Online',
        description: 'Tunjukkan keahlian dan karya terbaik Anda secara profesional.',
        icon: 'feather-user',
        design: { primaryColor: '#6366f1', fontFamily: 'Inter', borderRadius: 10, socialProof: false, animations: true },
        components: [
            { type: 'hero', data: { headline: 'Halo, Saya Alex. Seorang Creative Designer.', subheadline: 'Membantu brand Anda tampil lebih berkarakter melalui desain yang fungsional dan estetik.', textColor: '#1f2937', bgColor: '#f3f4f6', image: 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?q=80&w=800&auto=format&fit=crop' } },
            { type: 'features', data: { columns: 3, bgColor: '#ffffff', items: [{ icon: 'feather-pen-tool', title: 'Branding', text: 'Logo, Identity, & Guidelines' }, { icon: 'feather-code', title: 'Web Design', text: 'UI/UX & Framer/Webflow' }, { icon: 'feather-video', title: 'Motion', text: 'Explainer & Ads Video' }] } },
            { type: 'text', data: { content: '<h4 style="text-align:center">Pengalaman Kerja</h4><p>Saya telah bekerja dengan 50+ klien internasional dari berbagai industri sejak tahun 2020.</p>', align: 'center', bgColor: '#ffffff' } },
            { type: 'contact_form', data: { title: 'Mari Berkolaborasi', btnLabel: 'Kirim Penawaran Kerja', btnColor: '#6366f1', bgColor: '#f9fafb', fields: [{ label: 'Nama Anda', type: 'text', required: true, dbMapping: 'name' }, { label: 'Alamat Email', type: 'email', required: true, dbMapping: 'email' }, { label: 'Detail Proyek', type: 'textarea', required: true, dbMapping: 'custom_data' }] } }
        ]
    },
    {
        id: 'wedding_invitation',
        name: '💍 Undangan Digital (Wedding)',
        description: 'Bagikan momen bahagia Anda dengan undangan online yang elegan.',
        icon: 'feather-heart',
        design: { primaryColor: '#be185d', fontFamily: 'Poppins', borderRadius: 50, socialProof: false, animations: true },
        components: [
            { type: 'hero', data: { headline: 'Romeo & Juliet', subheadline: 'Save the Date: 20 Agustus 2026. Kami mengundang Anda untuk merayakan cinta kami.', textColor: '#be185d', bgColor: '#fff1f2', image: '/images/templates_pro/wedding_invite.png' } },
            { type: 'countdown', data: { endTime: '2026-08-20T09:00:00', label: 'Menuju Hari Bahagia:', bgColor: 'transparent', textColor: '#be185d' } },
            { type: 'text', data: { content: '<div style="text-align:center"><h3>Akad Nikah</h3><p>Pukul 09.00 - 11.00 WIB<br>Masjid Agung Kota Harapan</p><h3>Resepsi</h3><p>Pukul 12.00 - 15.00 WIB<br>Gedung Grand Ballroom</p></div>', align: 'center', bgColor: '#ffffff' } },
            { type: 'contact_form', data: { title: 'Konfirmasi Kehadiran (RSVP)', btnLabel: 'Kirim Konfirmasi', btnColor: '#be185d', bgColor: '#fff1f2', fields: [{ label: 'Nama Tamu', type: 'text', required: true, dbMapping: 'name' }, { label: 'Jumlah Kehadiran', type: 'number', required: true, dbMapping: 'custom_data' }, { label: 'Pesan untuk Mempelai', type: 'textarea', required: false, dbMapping: 'custom_data' }] } }
        ]
    },
    {
        id: 'charity_campaign',
        name: '🤝 Donasi / Campaign Sosial',
        description: 'Kumpulkan dukungan untuk aksi sosial atau bantuan kemanusiaan.',
        icon: 'feather-heart',
        design: { primaryColor: '#059669', fontFamily: 'Inter', borderRadius: 8, socialProof: true, animations: true },
        components: [
            { type: 'hero', data: { headline: 'Bantu Renovasi Sekolah di Pelosok Negeri', subheadline: 'Setiap Rupiah yang Anda donasikan akan sangat berarti bagi masa depan anak-anak kita.', textColor: '#ffffff', bgColor: '#065f46', image: '/images/templates_pro/charity_school.png' } },
            { type: 'text', data: { content: '<h4>Kisah Sekolah Harapan</h4><p>Sekolah ini sudah berdiri sejak 30 tahun lalu, kini atapnya bocor dan temboknya mulai retak. Mari kita gotong royong memperbaiki ini.</p>', align: 'left', bgColor: '#ffffff' } },
            { type: 'product_list', data: { bgColor: '#f0fdf4', columns: 3, items: [{ image: 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?q=80&w=400&auto=format&fit=crop', name: 'Donasi Ringan', price: '25000', originalPrice: '0', isWA: true, waNumber: '' }, { image: 'https://images.unsplash.com/photo-1532629345422-7515f3d16bb8?q=80&w=400&auto=format&fit=crop', name: 'Donasi Peduli', price: '100000', originalPrice: '0', isWA: true, waNumber: '' }, { image: 'https://images.unsplash.com/photo-1593113598332-cd288d649433?q=80&w=400&auto=format&fit=crop', name: 'Donasi Pejuang', price: '500000', originalPrice: '0', isWA: true, waNumber: '' }] } },
            { type: 'contact_form', data: { title: 'Konfirmasi Donasi', btnLabel: 'Kirim Bukti Transfer', btnColor: '#059669', bgColor: '#ffffff', fields: [{ label: 'Nama Donatur', type: 'text', required: true, dbMapping: 'name' }, { label: 'Nominal Donasi', type: 'text', required: true, dbMapping: 'custom_data' }, { label: 'Upload Bukti Transfer', type: 'file', required: true, dbMapping: 'custom_data' }] } }
        ]
    },
    {
        id: 'coming_soon',
        name: '⏳ Coming Soon / Waiting List',
        description: 'Bangun hype dan kumpulkan calon pembeli sebelum peluncuran resmi.',
        icon: 'feather-clock',
        design: { primaryColor: '#4f46e5', fontFamily: 'Outfit', borderRadius: 10, socialProof: false, animations: true },
        components: [
            { type: 'spacer', data: { height: 60, bgColor: 'transparent' } },
            { type: 'hero', data: { headline: 'Sesuatu yang Besar Akan Segera Hadir!', subheadline: 'Platform otomasi marketing tercanggih untuk UKM Indonesia. Daftar waitlist sekarang untuk harga khusus.', textColor: '#ffffff', bgColor: '#4f46e5', image: 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=800&auto=format&fit=crop' } },
            { type: 'countdown', data: { endTime: new Date(Date.now() + 86400000 * 30).toISOString(), label: 'Launching Dalam:', bgColor: 'transparent', textColor: '#ffffff' } },
            { type: 'contact_form', data: { title: 'Dapatkan Akses Awal', btnLabel: 'Join Exclusive Waitlist', btnColor: '#ffffff', bgColor: '#4338ca', fields: [{ label: 'Nama Lengkap', type: 'text', required: true, dbMapping: 'name' }, { label: 'Alamat Email', type: 'email', required: true, dbMapping: 'email' }, { label: 'No. WA', type: 'tel', required: true, dbMapping: 'phone' }] } }
        ]
    }
];

const openTemplateLibrary = () => {
    let optionsHtml = templates.map(t => `
        <div class="template-option p-3 border rounded mb-3 text-start cursor-pointer" 
             data-id="${t.id}"
             style="transition: all 0.2s; border-left: 4px solid #3b82f6 !important; cursor: pointer;">
            <div class="d-flex align-items-center" style="pointer-events: none;">
                <i class="${t.icon} fs-4 text-primary me-3"></i>
                <div>
                    <div class="fw-bold text-dark">${t.name}</div>
                    <div class="xx-small text-muted">${t.description}</div>
                </div>
            </div>
        </div>
    `).join('');

    Swal.fire({
        title: '🎨 Pilih Template Landing Page',
        html: `<div class="p-2 template-container">${optionsHtml}</div>`,
        showConfirmButton: false,
        showCloseButton: true,
        width: '500px',
        didOpen: () => {
            const container = Swal.getHtmlContainer();
            const options = container.querySelectorAll('.template-option');
            options.forEach(opt => {
                opt.addEventListener('click', () => {
                    const id = opt.getAttribute('data-id');
                    // Langsung panggil applyTemplate, Swal baru akan otomatis menimpa yang lama
                    applyTemplate(id);
                });
                opt.onmouseover = () => { opt.style.backgroundColor = '#f8f9fa'; opt.style.transform = 'translateX(5px)'; };
                opt.onmouseout = () => { opt.style.backgroundColor = ''; opt.style.transform = 'translateX(0)'; };
            });
        }
    });
};

const applyTemplate = (id) => {
    const template = templates.find(t => t.id === id);
    if (!template) return;

    Swal.fire({
        title: 'Konfirmasi Template',
        text: "Seluruh komponen yang Anda susun sekarang akan dihapus dan diganti dengan template ini. Lanjutkan?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3b82f6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Terapkan!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            // Reset selection to prevent errors in computed properties
            selectedBlockIndex.value = null;

            // Apply Design Settings
            Object.keys(template.design).forEach(key => {
                form.design[key] = template.design[key];
            });

            // Set Template ID for reset purpose
            form.template_id = id;

            // Apply Components
            form.components = JSON.parse(JSON.stringify(template.components));

            // Select the first block automatically
            setTimeout(() => {
                if (form.components.length > 0) {
                    selectedBlockIndex.value = 0;
                }
            }, 100);

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Template "' + template.name + '" Berhasil Diterapkan!',
                showConfirmButton: false,
                timer: 3000
            });
        }
    });
};

const resetToTemplate = () => {
    if (!form.template_id) return;
    const template = templates.find(t => t.id === form.template_id);
    if (!template) return;

    Swal.fire({
        title: 'Reset ke Standart?',
        text: "Seluruh perubahan yang Anda buat sejak memilih template ini akan dihapus. Lanjutkan?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3b82f6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Reset!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            selectedBlockIndex.value = null;
            Object.keys(template.design).forEach(key => {
                form.design[key] = template.design[key];
            });
            form.components = JSON.parse(JSON.stringify(template.components));
            
            Swal.fire({
                title: 'Berhasil!',
                text: 'Halaman telah dikembalikan ke pengaturan standart template.',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        }
    });
};

</script>

<style scoped>
.component-card {
    transition: all 0.2s;
    border-style: dashed !important;
}
.component-card:hover {
    border-color: #3b82f6 !important;
    background-color: #eff6ff !important;
    transform: translateY(-2px);
}
.cursor-pointer { cursor: pointer; }
.preview-block:hover {
    outline: 1px dashed #3b82f6;
}
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.xx-small { font-size: 10px; }
</style>
