<template>

    <Head title="Manajemen Kasir POS" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper" style="background: #0f172a; min-height: 100vh;">
        <div class="pos-admin-container" style="min-height: calc(100vh - 60px);">
            <!-- Header -->
            <div class="admin-header">
                <div class="header-left d-flex align-items-center gap-3">
                    <Link href="/pos" class="btn btn-outline-light rounded-circle p-2 border-0 shadow-sm d-none d-md-inline-block" style="background: rgba(255,255,255,0.1);">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                    </Link>
                    <div class="header-icon d-none d-md-flex">
                        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="header-title">Manajemen Kasir POS</h1>
                        <p class="header-sub">Kelola terminal kasir & link akses unik tiap kasir</p>
                    </div>
                </div>
                <div class="d-flex gap-2 header-action-btns">
                    <button @click="showCreateModal = true" class="btn-create">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Kasir
                    </button>
                </div>
            </div>

            <div class="global-kds-box mb-4 shadow-sm" v-if="settings?.kitchen_token"
                style="background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3); border-radius: 12px; padding: 20px;">
                <div class="d-flex flex-column flex-xl-row align-items-xl-center justify-content-between gap-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="flex-shrink-0 shadow-sm"
                            style="background: #f59e0b; color: white; padding: 12px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <div
                                style="font-size: 15px; color: #f59e0b; font-weight: 800; margin-bottom: 4px; letter-spacing: 0.5px;">
                                KITCHEN DISPLAY SYSTEM
                            </div>
                            <div style="font-size: 13px; color: #94a3b8; line-height: 1.5; max-width: 400px;">
                                Link ini fungsinya untuk dapur agar bisa memantau seluruh antrean pesanan dari semua
                                kasir.
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 w-100"
                        style="max-width: 650px;">
                        <div class="flex-grow-1 overflow-hidden"
                            style="background: rgba(0,0,0,0.25); padding: 12px 16px; border-radius: 8px; font-family: 'Courier New', Courier, monospace; font-size: 13px; color: #cbd5e1; border: 1px dashed rgba(245, 158, 11, 0.4); white-space: nowrap; text-overflow: ellipsis;">
                            {{ getGlobalKitchenUrl() }}
                        </div>
                        <div class="d-flex gap-2 flex-shrink-0 kds-action-btns">
                            <button @click="copyLink(getGlobalKitchenUrl(), 'global_kitchen')"
                                class="btn-copy d-flex align-items-center justify-content-center gap-2"
                                style="background: #f59e0b; color: #fff; padding: 12px 20px; border-radius: 8px; font-size: 14px; font-weight: 700; border: none; cursor: pointer; transition: all 0.2s; white-space: nowrap;">
                                <svg v-if="copiedId === 'global_kitchen'" width="18" height="18" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <svg v-else width="18" height="18" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                    </path>
                                </svg>
                                {{ copiedId === 'global_kitchen' ? 'Tersalin!' : 'Salin Link' }}
                            </button>
                            <a :href="getGlobalKitchenUrl()" target="_blank"
                                class="d-flex align-items-center justify-content-center gap-2"
                                style="background: rgba(245, 158, 11, 0.1); color: #f59e0b; padding: 12px 20px; border-radius: 8px; font-size: 14px; font-weight: 700; border: 1px solid #f59e0b; cursor: pointer; text-decoration: none; transition: all 0.2s; white-space: nowrap;">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                    </path>
                                </svg>
                                Buka Layar
                            </a>
                        </div>
                    </div>
                </div>
            </div>



            <!-- Registers Grid -->
            <div v-if="registers.length === 0" class="empty-state">
                <svg width="80" height="80" fill="none" stroke="currentColor" viewBox="0 0 24 24" class="empty-icon">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                        d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <h3>Belum Ada Register Kasir</h3>
                <p>Tambah register kasir pertama Anda dan bagikan link uniknya ke kasir.</p>
                <button @click="showCreateModal = true" class="btn-create">Tambah Register Sekarang</button>
            </div>

            <div v-else class="registers-grid">
                <div v-for="reg in registers" :key="reg.id" class="register-card"
                    :class="{ 'card-active': reg.active_session }">
                    <!-- Status Badge -->
                    <div class="card-status-badge" :class="reg.active_session ? 'badge-open' : 'badge-closed'">
                        <span class="status-dot"></span>
                        {{ reg.active_session ? 'Sesi Aktif' : 'Tutup' }}
                    </div>

                    <!-- Card Header -->
                    <div class="card-header-section">
                        <div class="register-icon" :class="reg.active_session ? 'icon-active' : 'icon-idle'">
                            <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 11h.01M12 11h.01M15 11h.01M4 19h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="register-info">
                            <h3 class="register-name">{{ reg.name }}</h3>
                            <p class="register-desc">{{ reg.description || 'Terminal kasir' }}</p>
                        </div>
                    </div>

                    <!-- Active Session Info -->
                    <div v-if="reg.active_session" class="session-info-box">
                        <div class="session-row">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <span>Kasir: <strong>{{ reg.active_session.cashier || 'Tidak diketahui' }}</strong></span>
                        </div>
                        <div class="session-row">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Buka: {{ formatTime(reg.active_session.opened_at) }}</span>
                        </div>
                        <div class="session-row">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                            </svg>
                            <span>{{ reg.active_session.transaction_count }} transaksi · {{
                                formatCurrency(reg.active_session.total_sales) }}</span>
                        </div>
                    </div>
                    <div v-else class="session-idle-box">
                        <span>Tidak ada sesi aktif saat ini</span>
                    </div>

                    <!-- Link Section -->
                    <div class="link-section">
                        <div class="link-label">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                            </svg>
                            Link Akses Kasir
                        </div>
                        <div class="link-box mb-2">
                            <span class="link-text">{{ truncateUrl(reg.pos_url) }}</span>
                            <button @click="copyLink(reg.pos_url, reg.id)" class="btn-copy"
                                :class="{ copied: copiedId === reg.id }">
                                <svg v-if="copiedId !== reg.id" width="14" height="14" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                </svg>
                                <svg v-else width="14" height="14" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                {{ copiedId === reg.id ? 'Tersalin!' : 'Salin' }}
                            </button>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card-actions">
                        <a :href="reg.pos_url" target="_blank" class="btn-action btn-open">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                            Kasir
                        </a>
                        <button @click="openHistory(reg)" class="btn-action btn-history" title="Riwayat Shift">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </button>
                        <button @click="confirmRegenerate(reg)" class="btn-action btn-refresh" title="Buat ulang link">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                        </button>
                        <button @click="confirmDelete(reg)" class="btn-action btn-delete" title="Hapus register">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Edukasi & Panduan Section -->
            <div class="global-kds-box mt-4 mb-5 shadow-sm"
                style="background: #1a1f2c; border-radius: 16px; padding: 24px; position: relative; overflow: hidden;">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="flex-shrink-0 shadow-sm"
                            style="background: #facc15; color: #1a1f2c; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 11a4 4 0 100-8 4 4 0 000 8zm-6 2a4 4 0 100-8 4 4 0 000 8zm12 0a4 4 0 100-8 4 4 0 000 8zm-6 2c-3.31 0-10 1.66-10 5v2h20v-2c0-3.34-6.69-5-10-5zm-8-3c-.26 0-.52.01-.78.04 1.34 1.25 2.78 3.01 2.78 4.96v3h-4v-3c0-3.34 3.69-5 7-5z" />
                                <path d="M22 17c0-1.95-1.44-3.71-2.78-4.96.26-.03.52-.04.78-.04 3.31 0 7 1.66 7 5v3h-4v-3z" />
                            </svg>
                        </div>
                        <div>
                            <div style="background: rgba(250, 204, 21, 0.2); color: #facc15; font-size: 11px; font-weight: 800; padding: 4px 10px; border-radius: 6px; display: inline-block; margin-bottom: 8px; letter-spacing: 0.5px;">
                                EDUKASI & PANDUAN
                            </div>
                            <h2 style="color: #facc15; font-size: 18px; font-weight: 700; margin-bottom: 8px;">
                                Manajemen Kasir
                            </h2>
                            <!-- <p style="color: #94a3b8; font-size: 13px; margin: 0;">
                                Pelajari fungsi dari fitur-fitur pintar kami agar Anda bisa memaksimalkan pengelolaan terminal kasir.
                            </p> -->
                        </div>
                    </div>
                    <div class="flex-shrink-0">
                        <button @click="showGuide = !showGuide" class="btn fw-bold d-flex align-items-center justify-content-center p-0"
                            style="background: transparent; color: #facc15; border: none; box-shadow: none;">
                            <svg :style="{ transform: showGuide ? 'rotate(180deg)' : 'rotate(0)' }" style="transition: transform 0.3s;" width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Expanded Content -->
                <div v-show="showGuide" class="mt-4 pt-4" style="border-top: 1px solid rgba(255,255,255,0.1); color: #cbd5e1; font-size: 14px; line-height: 1.6; text-align: justify;">
                    <p v-html="__('Halaman yang sedang Anda buka ini adalah <strong class=\'text-success\'>Manajemen Kasir POS (Point of Sales)</strong>. Ini adalah <span class=\'badge bg-primary-light text-primary px-2 py-0\'>&quot;pusat kendali&quot;</span> atau <span class=\'badge bg-warning-light text-warning px-2 py-0\'>&quot;dapur utama&quot;</span> bagi pemilik bisnis atau manajer untuk mengelola semua perangkat/titik kasir yang ada di tokonya.')"></p>
                    <p>{{ __('Mari kita bedah satu per satu setiap fungsinya dengan sangat mendetail dari atas ke bawah:') }}</p>
                    
                    <h5 class="fw-bold mt-4 mb-2" style="color: #f59e0b;"><i class="fas fa-plus-circle me-2"></i>1. {{ __('Tombol "+ Tambah Kasir"') }} </h5>
                    <p v-html="__('Tombol <strong class=\'text-indigo\'>ungu</strong> ini digunakan jika Anda ingin <strong class=\'text-slate-200\'>menambah titik kasir baru</strong> di toko Anda. Misalnya, toko Anda semakin ramai dan Anda memutuskan untuk buka kasir baru (Kasir 2, 3, dan eterusnya). Anda tinggal klik tombol ini, beri nama (contoh: &quot;Kasir 2&quot;), lalu sistem akan membuatkan satu <span class=\'badge bg-info-light text-info px-1 py-0\'>&quot;Terminal Kasir&quot;</span> baru lengkap dengan link aksesnya. Anda juga bisa mengatur PIN rahasia untuk masing-masing kasir agar lebih aman.')"></p>
                    
                    <h5 class="fw-bold mt-4 mb-2" style="color: #f59e0b;"><i class="fas fa-tv me-2"></i>2. {{ __('Kotak Oranye: "KITCHEN DISPLAY SYSTEM" (KDS)') }}</h5>
                    <p v-html="__('Ini adalah fitur khusus jika Bisnis Anda adalah <strong class=\'text-warning\'>F &amp; B (Food &amp; Beverage)</strong>. Fitur ini dapat menghubungkan pesanan dari kasir langsung ke layar di dapur secara <span class=\'text-success fw-bold\'>real-time</span>.')"></p>
                    <ul class="mb-3 ps-3">
                        <li class="mb-1" v-html="__('<strong class=\'text-slate-200\'>Fungsi Utama:</strong> Jika Anda memiliki bisnis makanan/minuman (F&amp;B), layar dapur (tablet atau monitor di dapur) cukup membuka link KDS ini. Setiap kali ada kasir yang menekan tombol &quot;Bayar&quot; atau &quot;Kirim Pesanan&quot;, daftar menu yang harus dimasak akan <span class=\'text-success fw-bold\'>otomatis muncul</span> di layar dapur tersebut, lengkap dengan urutan antreannya.')"></li>
                        <li class="mb-1" v-html="__('<strong class=\'text-slate-200\'>Tombol &quot;Salin Link&quot;:</strong> Untuk mengopi link KDS dan mengirimkannya ke tablet dapur.')"></li>
                        <li class="mb-1" v-html="__('<strong class=\'text-slate-200\'>Tombol &quot;Buka Layar&quot;:</strong> Untuk membuka langsung tampilan layar dapur di perangkat yang sedang Anda gunakan sekarang.')"></li>
                    </ul>

                    <h5 class="fw-bold mt-4 mb-2" style="color: #f59e0b;"><i class="fas fa-cash-register me-2"></i>3. {{ __('Kartu Register "KASIR 1" (Kotak Abu-abu Gelap di Bawah)') }}</h5>
                    <p v-html="__('Setiap kali Anda menekan <span class=\'text-success fw-bold\'>&quot;+ Tambah Kasir&quot;</span>, satu kotak profil seperti ini akan tercipta. Ini ibarat <span class=\'badge bg-secondary-light text-secondary px-1 py-0\'>&quot;mesin kasir virtual&quot;</span> Anda. Berikut penjelasan detail isi kartu ini:')"></p>
                    <ul class="mb-3 ps-3">
                        <li class="mb-1" v-html="__('<strong class=\'text-slate-200\'>Status Tutup (Titik Abu-abu):</strong> Menandakan bahwa saat ini mesin kasir tersebut sedang tidak aktif. Tidak ada staf/karyawan yang sedang melakukan sesi login (jaga shift) di kasir ini. Jika ada yang sedang login, statusnya akan berubah menjadi hijau (&quot;Sesi Aktif&quot;) dan menampilkan nama staf yang sedang bertugas, kapan dia mulai jaga, dan total penjualannya sejauh ini.')"></li>
                        <li class="mb-1" v-html="__('<strong class=\'text-slate-200\'>KASIR 1 &amp; Deskripsi (Kasir 1 /Lantai.2):</strong> Ini adalah nama dan lokasi mesin kasir untuk membedakannya dengan kasir lain.')"></li>
                        <li class="mb-1" v-html="__('<strong class=\'text-slate-200\'>Link Akses Kasir (Kotak biru gelap dengan teks link):</strong> Ini adalah kunci akses <strong class=\'text-danger\'>paling penting!</strong> Setiap mesin kasir (misal Kasir 1 dan Kasir 2) memiliki URL (link) yang berbeda-beda. Karyawan kasir <strong class=\'text-warning\'>tidak akan melakukan login dari halaman tempat Anda berada sekarang ini</strong> (halaman dashboard admin). Sebaliknya, Anda cukup menekan tombol &quot;Salin&quot;, dan mengirimkan link tersebut ke karyawan Kasir 1 via WhatsApp. Karyawan Anda cukup membuka link tersebut di tablet/komputer kasirnya dan akan langsung diarahkan ke tampilan operasional kasir untuk mulai berjualan.')"></li>
                    </ul>

                    <h5 class="fw-bold mt-4 mb-2" style="color: #f59e0b;"><i class="fas fa-hand-pointer me-2"></i>4. {{ __('Tombol Aksi di Bagian Bawah Kartu:') }}</h5>
                    <ul class="mb-3 ps-3">
                        <li class="mb-1" v-html="__('<strong class=\'text-indigo\'>Tombol Ungu &quot;Kasir&quot; (Ada ikon kotak keluar):</strong> Jika Anda tekan, akan membuka link kasir tersebut di tab browser baru Anda saat ini juga. Berguna untuk <span class=\'text-success fw-bold\'>mengetes apakah kasir berfungsi normal</span>.')"></li>
                        <li class="mb-1" v-html="__('<strong class=\'text-slate-200\'>Tombol Ikon Jam / Waktu:</strong> Ini adalah <span class=\'badge bg-primary-light text-primary px-1 py-0\'>Riwayat Shift/Sesi</span>. Jika diklik, akan memunculkan laporan historis kapan saja kasir ini pernah buka-tutup sesi, siapa yang jaga, berapa uang modal awalnya, dan total pendapatannya tiap shift. (<strong class=\'text-warning\'>Sangat cocok untuk pencocokan uang fisik dengan uang di sistem</strong>).')"></li>
                        <li class="mb-1" v-html="__('<strong class=\'text-warning\'>Tombol Ikon Segarkan / Refresh (Kuning):</strong> Ini berfungsi untuk <span class=\'badge bg-warning-light text-warning px-1 py-0\'>Regenerate Link</span>. Apabila link kasir sebelumnya dirasa sudah tersebar ke pihak yang tidak bertanggung jawab, Anda bisa klik ini untuk mengganti link aksesnya secara acak (link lama tidak akan bisa dipakai lagi).')"></li>
                        <li class="mb-1" v-html="__('<strong class=\'text-danger\'>Tombol Tong Sampah (Merah):</strong> Untuk menghapus mesin kasir ini secara <strong class=\'text-danger\'>permanen</strong> dari sistem (misalnya jika kasir tersebut sudah tidak dioperasikan lagi).')"></li>
                    </ul>

                    <div class="mt-4 p-3 rounded" style="background: rgba(250, 204, 21, 0.1); border-left: 4px solid #facc15;">
                        <strong class="text-warning"><i class="fas fa-lightbulb me-2"></i>{{ __('Intisari Cara Kerja Halaman Ini:') }}</strong> <span v-html="__('Sebagai manajer, Anda <strong class=\'text-slate-200\'>tambahkan data kasirnya di sini</strong> &rarr; <strong class=\'text-slate-200\'>Salin link aksesnya</strong> &rarr; <strong class=\'text-slate-200\'>Kirim ke karyawan</strong> &rarr; Karyawan klik link tersebut, masukkan modal awal, dan mulai memproses pelanggan.')"></span>
                    </div>
                </div>
            </div>

            <!-- Create Register Modal -->
            <Transition name="modal">
                <div v-if="showCreateModal" class="modal-overlay" @click.self="showCreateModal = false">
                    <div class="modal-box">
                        <div class="modal-header">
                            <h3>Tambah Register Kasir</h3>
                            <button @click="showCreateModal = false" class="modal-close">×</button>
                        </div>
                        <form @submit.prevent="submitCreate" class="modal-body" autocomplete="off">
                            <div class="form-group">
                                <label>Nama Register <span class="text-red">*</span></label>
                                <input v-model="form.name" type="text" placeholder="cth: Kasir 1, Kasir Depan" required
                                    class="form-input" autocomplete="off" />
                            </div>
                            <div class="form-group">
                                <label>Deskripsi</label>
                                <input v-model="form.description" type="text" placeholder="cth: Meja kasir lantai 1"
                                    class="form-input" autocomplete="off" />
                            </div>
                            <div class="form-group">
                                <label>PIN Kasir (6 digit)</label>
                                <input v-model="form.pin" type="password" maxlength="6" class="form-input"
                                    autocomplete="new-password" />
                                <small class="form-hint">Kasir harus memasukkan PIN ini saat membuka sesi.</small>
                            </div>
                            <div class="modal-actions">
                                <button type="button" @click="showCreateModal = false" class="btn-cancel">Batal</button>
                                <button type="submit" class="btn-submit" :disabled="isSubmitting">
                                    <span v-if="isSubmitting" class="spinner"></span>
                                    {{ isSubmitting ? 'Menyimpan...' : 'Buat Register' }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </Transition>

            <!-- Shift History Modal -->
            <Transition name="modal">
                <div v-if="showHistoryModal" class="modal-overlay" @click.self="showHistoryModal = false">
                    <div class="modal-box" style="width: 800px !important; max-width: 95vw !important;">
                        <div class="modal-header">
                            <h3>Riwayat Shift - {{ historyRegister?.name }}</h3>
                            <button @click="showHistoryModal = false" class="modal-close">×</button>
                        </div>
                        <div class="modal-body p-0">
                            <div v-if="isLoadingHistory" class="p-5 text-center text-muted">
                                <span class="spinner" style="border-top-color:#6366f1;"></span>
                                Memuat data...
                            </div>
                            <div v-else-if="historySessions.length === 0" class="p-5 text-center text-muted">
                                Belum ada riwayat shift yang ditutup.
                            </div>
                            <div v-else class="overflow-auto" style="max-height: 400px;">
                                <table class="w-100 table-history text-white"
                                    style="font-size: 13px; text-align: left; border-collapse: collapse;">
                                    <thead class="sticky-top" style="background-color: #0f172a; color: #94a3b8; border-bottom: 1px solid rgba(255,255,255,0.1);">
                                        <tr>
                                            <th class="p-3" style="border-bottom: 1px solid rgba(255,255,255,0.1);">Kasir</th>
                                            <th class="p-3" style="border-bottom: 1px solid rgba(255,255,255,0.1);">Waktu Buka & Tutup</th>
                                            <th class="p-3 text-end" style="border-bottom: 1px solid rgba(255,255,255,0.1);">Saldo Awal</th>
                                            <th class="p-3 text-end" style="border-bottom: 1px solid rgba(255,255,255,0.1);">Total Penjualan</th>
                                            <th class="p-3 text-center" style="border-bottom: 1px solid rgba(255,255,255,0.1);">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="ses in historySessions" :key="ses.id"
                                            style="border-bottom: 1px solid rgba(255,255,255,0.05); transition: background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.03)'" onmouseout="this.style.background='transparent'">
                                            <td class="p-3 fw-bold">{{ ses.cashier_name }}</td>
                                            <td class="p-3">
                                                <div class="text-success" style="font-size:11px;">Buka: {{
                                                    formatTime(ses.opened_at) }}</div>
                                                <div class="text-danger" style="font-size:11px;">Tutup: {{
                                                    formatTime(ses.closed_at) }}</div>
                                            </td>
                                            <td class="p-3 text-end">{{ formatCurrency(ses.opening_amount) }}</td>
                                            <td class="p-3 text-end fw-bold text-primary">{{
                                                formatCurrency(ses.total_sales) }}</td>
                                            <td class="p-3 text-center">
                                                <button @click="printZReport(ses)"
                                                    class="btn-action btn-refresh px-2 py-1"
                                                    style="font-size:12px; width:auto; border-radius:4px;">
                                                    🖨️ Z-Report
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </Transition>

            <!-- Z-Report Template (Print Only) -->
            <div v-if="zReportData" class="print-receipt d-none d-print-block">
                <div class="receipt-content">
                    <div class="text-center mb-3">
                        <h5 class="fw-bold mb-1">Z-REPORT (SHIFT)</h5>
                        <div class="receipt-meta mt-1">Ditutup: {{ formatTime(zReportData.closed_at) }}</div>
                        <div class="receipt-meta">Kasir: {{ zReportData.cashier_name }}</div>
                    </div>

                    <div class="border-top border-bottom border-dark py-2 mb-2"
                        style="border-style: dashed !important; border-width: 1px !important;">
                        <div class="d-flex justify-content-between mb-1" style="font-size: 11px;">
                            <span>Saldo Awal</span>
                            <span class="fw-bold">{{ formatCurrency(zReportData.opening_amount) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1" style="font-size: 11px;">
                            <span>+ Penjualan Tunai</span>
                            <span class="fw-bold">{{ formatCurrency(zReportData.cash_sales) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1" style="font-size: 11px;">
                            <span>+ Penjualan QRIS</span>
                            <span class="fw-bold">{{ formatCurrency(zReportData.qris_sales) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1" style="font-size: 11px;">
                            <span>+ Penjualan Transfer</span>
                            <span class="fw-bold">{{ formatCurrency(zReportData.transfer_sales) }}</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between fw-bold mb-2" style="font-size: 13px;">
                        <span>TOTAL PENJUALAN</span>
                        <span>{{ formatCurrency(zReportData.total_sales) }}</span>
                    </div>

                    <div class="border-top border-dark my-2 pt-2"
                        style="border-style: dashed !important; border-width: 1px !important;">
                        <div class="d-flex justify-content-between mb-1" style="font-size: 11px;">
                            <span>Tunai Seharusnya Uang di Laci</span>
                            <span class="fw-bold">{{ formatCurrency(zReportData.expected_cash) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1" style="font-size: 11px;">
                            <span>Tunai Aktual (Input)</span>
                            <span class="fw-bold">{{ formatCurrency(zReportData.actual_cash) }}</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold mt-1" style="font-size: 11px;">
                            <span>SELISIH</span>
                            <span>{{ formatCurrency(zReportData.actual_cash - zReportData.expected_cash) }}</span>
                        </div>
                    </div>
                    <div class="text-center mt-4 receipt-footer-text">
                        <div class="fw-bold mb-1">Pemeriksa: ______________</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useForm, router, Link, Head } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import axios from 'axios';

const showGuide = ref(false);

const props = defineProps({
    registers: { type: Array, default: () => [] },
    settings: { type: Object, default: () => ({}) }
});

const showCreateModal = ref(false);
const isSubmitting = ref(false);
const copiedId = ref(null);

const getGlobalKitchenUrl = () => {
    return `${window.location.origin}/pos/kitchen/${props.settings?.kitchen_token}`;
};

const form = ref({ name: '', description: '', pin: '' });

const activeCount = computed(() => props.registers.filter(r => r.active_session).length);
const totalSalesAll = computed(() => props.registers.reduce((sum, r) => sum + (r.active_session?.total_sales || 0), 0));

const submitCreate = () => {
    isSubmitting.value = true;
    router.post('/pos/registers', form.value, {
        onSuccess: () => {
            showCreateModal.value = false;
            form.value = { name: '', description: '', pin: '' };
            isSubmitting.value = false;
            Swal.fire({ icon: 'success', title: 'Register berhasil dibuat!', timer: 2000, showConfirmButton: false });
        },
        onError: () => { isSubmitting.value = false; }
    });
};



const confirmRegenerate = async (reg) => {
    const result = await Swal.fire({
        icon: 'warning',
        title: 'Buat Ulang Link?',
        html: `Link lama untuk <strong>${reg.name}</strong> akan tidak berfungsi. Kasir harus menggunakan link baru.<br><br>Lanjutkan?`,
        showCancelButton: true,
        confirmButtonText: 'Ya, buat ulang',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#f97316',
    });
    if (result.isConfirmed) {
        router.post(`/pos/registers/${reg.id}/regenerate-token`, {}, {
            onSuccess: () => Swal.fire({ icon: 'success', title: 'Link berhasil diperbarui!', timer: 2000, showConfirmButton: false })
        });
    }
};

const confirmDelete = async (reg) => {
    const result = await Swal.fire({
        icon: 'warning',
        title: 'Konfirmasi Hapus Register',
        html: `Semua data sesi dan transaksi untuk <strong>${reg.name}</strong> akan ikut terhapus.<br><br><span style="font-size:14px;color:#ef4444;font-weight:bold;">Tindakan ini membutuhkan verifikasi.</span>`,
        input: 'password',
        inputPlaceholder: 'Masukkan password login Anda',
        inputAttributes: {
            autocapitalize: 'off',
            autocorrect: 'off'
        },
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#ef4444',
        preConfirm: (password) => {
            if (!password) {
                Swal.showValidationMessage('Password wajib diisi!');
                return false;
            }
            return password;
        }
    });
    if (result.isConfirmed && result.value) {
        router.delete(`/pos/registers/${reg.id}`, {
            data: { password: result.value },
            onSuccess: () => Swal.fire({ icon: 'success', title: 'Register dihapus!', timer: 1500, showConfirmButton: false }),
            onError: (errors) => {
                if (errors.password) {
                    Swal.fire({ icon: 'error', title: 'Verifikasi Gagal', text: errors.password });
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan saat menghapus register.' });
                }
            }
        });
    }
};

const copyLink = async (url, id) => {
    await navigator.clipboard.writeText(url);
    copiedId.value = id;
    setTimeout(() => { copiedId.value = null; }, 2000);
};

// Shift History
const showHistoryModal = ref(false);
const isLoadingHistory = ref(false);
const historyRegister = ref(null);
const historySessions = ref([]);

const openHistory = async (reg) => {
    historyRegister.value = reg;
    showHistoryModal.value = true;
    isLoadingHistory.value = true;
    try {
        const res = await axios.get(`/pos/registers/${reg.id}/sessions`);
        if (res.data.success) {
            historySessions.value = res.data.sessions;
        }
    } catch (error) {
        Swal.fire('Error', 'Gagal memuat riwayat shift.', 'error');
    } finally {
        isLoadingHistory.value = false;
    }
};

// Print Z-Report
const zReportData = ref(null);
const printZReport = (sessionData) => {
    zReportData.value = { ...sessionData };

    setTimeout(() => {
        const existingStyle = document.getElementById('pos-print-style');
        if (existingStyle) existingStyle.remove();

        const style = document.createElement('style');
        style.id = 'pos-print-style';
        style.innerHTML = `
            @media print { 
                @page { size: 58mm auto; margin: 0; } 
                body * { visibility: hidden !important; }
                .print-receipt, .print-receipt * { visibility: visible !important; }
                .print-receipt { 
                    display: block !important; 
                    position: absolute !important; 
                    left: 0; top: 0; 
                    width: 58mm; 
                    margin: 0; 
                    padding: 10px; 
                    font-family: monospace; 
                    color: #000 !important; 
                    background: #fff !important;
                }
                .print-receipt .d-none { display: block !important; }
                .print-receipt .fw-bold { font-weight: bold !important; color: #000 !important; }
                .print-receipt span, .print-receipt div, .print-receipt h5 { color: #000 !important; }
                .border-dark { border-color: #000 !important; }
            }
        `;
        document.head.appendChild(style);

        window.print();

        window.addEventListener('afterprint', function cleanUp() {
            zReportData.value = null;
            window.removeEventListener('afterprint', cleanUp);
        });

        // Fallback for browsers that don't support afterprint
        setTimeout(() => {
            if (zReportData.value) zReportData.value = null;
        }, 5000);
    }, 500);
};

const truncateUrl = (url) => url.length > 45 ? url.substring(0, 45) + '...' : url;

const formatTime = (dt) => dt ? new Date(dt).toLocaleString('id-ID', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' }) : '-';

const formatCurrency = (amount) => new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', minimumFractionDigits: 0
}).format(amount || 0);
</script>

<style scoped>
.pos-admin-container {
    min-height: 100vh;
    background: #0f172a;
    padding: 32px;
    font-family: 'Inter', system-ui, sans-serif;
}

/* Header */
.admin-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 32px;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 16px;
}

.header-icon {
    width: 56px;
    height: 56px;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
}

.header-title {
    font-size: 24px;
    font-weight: 800;
    color: #f1f5f9;
    margin: 0 0 4px;
}

.header-sub {
    font-size: 14px;
    color: #64748b;
    margin: 0;
}

.btn-create {
    display: flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.2s;
    box-shadow: 0 4px 16px rgba(99, 102, 241, 0.4);
}

.btn-create:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(99, 102, 241, 0.5);
}

/* Stats */
.stats-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 32px;
}

.stat-card {
    background: #1e293b;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    border: 1px solid rgba(255, 255, 255, 0.05);
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-blue .stat-icon {
    background: rgba(99, 102, 241, 0.2);
    color: #818cf8;
}

.stat-green .stat-icon {
    background: rgba(16, 185, 129, 0.2);
    color: #34d399;
}

.stat-purple .stat-icon {
    background: rgba(168, 85, 247, 0.2);
    color: #c084fc;
}

.stat-value {
    font-size: 24px;
    font-weight: 800;
    color: #f1f5f9;
}

.stat-label {
    font-size: 13px;
    color: #64748b;
    margin-top: 2px;
}

/* Empty State */
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 80px 20px;
    color: #475569;
}

.empty-icon {
    color: #1e293b;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-state h3 {
    font-size: 20px;
    color: #64748b;
    margin: 0 0 8px;
}

.empty-state p {
    font-size: 14px;
    margin: 0 0 24px;
}

/* Registers Grid */
.registers-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
    gap: 24px;
}

.register-card {
    background: #1e293b;
    border-radius: 20px;
    padding: 24px;
    border: 1px solid rgba(255, 255, 255, 0.06);
    position: relative;
    transition: all 0.3s;
}

.register-card:hover {
    border-color: rgba(99, 102, 241, 0.3);
    transform: translateY(-4px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}

.card-active {
    border-color: rgba(16, 185, 129, 0.25) !important;
    box-shadow: 0 0 30px rgba(16, 185, 129, 0.08);
}

.card-status-badge {
    position: absolute;
    top: 16px;
    right: 16px;
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
}

.badge-open {
    background: rgba(16, 185, 129, 0.15);
    color: #34d399;
}

.badge-closed {
    background: rgba(100, 116, 139, 0.15);
    color: #94a3b8;
}

.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.badge-open .status-dot {
    animation: pulse 2s infinite;
}

@keyframes pulse {

    0%,
    100% {
        opacity: 1;
    }

    50% {
        opacity: 0.4;
    }
}

.card-header-section {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 20px;
    margin-top: 8px;
}

.register-icon {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.icon-active {
    background: linear-gradient(135deg, #059669, #10b981);
    color: white;
    box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
}

.icon-idle {
    background: #334155;
    color: #64748b;
}

.register-name {
    font-size: 18px;
    font-weight: 800;
    color: #f1f5f9;
    margin: 0 0 4px;
}

.register-desc {
    font-size: 13px;
    color: #64748b;
    margin: 0;
}

.session-info-box {
    background: rgba(16, 185, 129, 0.08);
    border: 1px solid rgba(16, 185, 129, 0.15);
    border-radius: 12px;
    padding: 14px;
    margin-bottom: 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.session-row {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #94a3b8;
}

.session-row svg {
    color: #34d399;
    flex-shrink: 0;
}

.session-row strong {
    color: #e2e8f0;
}

.session-idle-box {
    background: #0f172a;
    border-radius: 12px;
    padding: 12px 14px;
    margin-bottom: 16px;
    font-size: 13px;
    color: #475569;
    text-align: center;
}

.link-section {
    margin-bottom: 16px;
}

.link-label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
}

.link-label svg {
    color: #6366f1;
}

.link-box {
    background: #0f172a;
    border: 1px solid rgba(99, 102, 241, 0.2);
    border-radius: 10px;
    padding: 10px 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.link-text {
    font-size: 12px;
    color: #818cf8;
    font-family: monospace;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.btn-copy {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 6px;
    border: none;
    cursor: pointer;
    transition: all 0.2s;
    flex-shrink: 0;
    background: rgba(99, 102, 241, 0.2);
    color: #818cf8;
}

.btn-copy.copied {
    background: rgba(16, 185, 129, 0.2);
    color: #34d399;
}

.btn-copy:hover {
    opacity: 0.8;
}

.card-actions {
    display: flex;
    gap: 8px;
}

.btn-action {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 10px 14px;
    border-radius: 10px;
    border: none;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
}

.btn-open {
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: white;
    flex: 1;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
}

.btn-open:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(99, 102, 241, 0.4);
}

.btn-refresh {
    background: rgba(251, 191, 36, 0.1);
    color: #fbbf24;
}

.btn-refresh:hover {
    background: rgba(251, 191, 36, 0.2);
}

.btn-delete {
    background: rgba(239, 68, 68, 0.1);
    color: #f87171;
}

.btn-delete:hover {
    background-color: #fef2f2;
    color: #dc2626;
    border-color: #dc2626;
}

/* Modal */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.75);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
}

.modal-box {
    background: #1e293b;
    border-radius: 24px;
    width: 460px;
    max-width: 90vw;
    border: 1px solid rgba(255, 255, 255, 0.08);
    box-shadow: 0 40px 80px rgba(0, 0, 0, 0.5);
}

.modal-header {
    padding: 24px 28px 16px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
}

.modal-header h3 {
    color: #f1f5f9;
    font-size: 18px;
    font-weight: 800;
    margin: 0;
}

.modal-close {
    background: none;
    border: none;
    color: #64748b;
    font-size: 24px;
    cursor: pointer;
    line-height: 1;
    padding: 0;
}

.modal-body {
    padding: 24px 28px 28px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: #94a3b8;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-input {
    width: 100%;
    background: #0f172a;
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 10px;
    padding: 12px 16px;
    color: #f1f5f9;
    font-size: 14px;
    box-sizing: border-box;
    transition: border-color 0.2s;
}

.form-input:focus {
    outline: none;
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

.form-hint {
    font-size: 12px;
    color: #475569;
    margin-top: 6px;
    display: block;
}

.text-red {
    color: #f87171;
}

.modal-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 24px;
}

.btn-cancel {
    padding: 10px 20px;
    border-radius: 10px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    background: transparent;
    color: #94a3b8;
    font-weight: 600;
    cursor: pointer;
    font-size: 14px;
}

.btn-submit {
    padding: 10px 24px;
    border-radius: 10px;
    border: none;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: white;
    font-weight: 700;
    cursor: pointer;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
}

.btn-submit:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.spinner {
    width: 14px;
    height: 14px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-top-color: white;
    border-radius: 50%;
    animation: spin 0.6s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* Modal Transition */
.modal-enter-active,
.modal-leave-active {
    transition: all 0.2s;
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}

.modal-enter-from .modal-box,
.modal-leave-to .modal-box {
    transform: scale(0.95) translateY(20px);
}

@media (max-width: 768px) {
    .pos-admin-container {
        padding: 16px;
    }

    .stats-row {
        grid-template-columns: 1fr;
    }

    .admin-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
    }

    .header-action-btns {
        width: 100%;
        justify-content: center;
    }

    .kds-action-btns {
        width: 100%;
        justify-content: center;
    }
}
@media (max-width: 767px) {
    .page-title { font-size: 1.15rem !important; margin-bottom: 0.5rem !important; }
    .card .fs-5 { font-size: 1.1rem !important; }
    .card h5.fw-bold, .card .h5.fw-bold { font-size: 1.05rem !important; margin-bottom: 0.25rem !important; }
    .card p.small, .card .small.text-muted, p.small, .text-muted.small { font-size: 0.75rem !important; line-height: 1.3 !important; }
    .card h6.fw-semibold { font-size: 0.7rem !important; }
    .badge { font-size: 0.65rem !important; padding: 0.25rem 0.5rem !important; }
    .small { font-size: 0.75rem !important; }
    td, th { font-size: 0.8rem !important; padding: 0.5rem !important; }
    .btn { font-size: 0.8rem !important; padding: 0.4rem 0.8rem !important; }
    .btn-sm { font-size: 0.7rem !important; padding: 0.25rem 0.5rem !important; }
    .form-label { font-size: 0.8rem !important; margin-bottom: 0.25rem !important; }
    .form-control, .form-select { font-size: 0.85rem !important; padding: 0.4rem 0.75rem !important; }
    h5, .h5 { font-size: 1.05rem !important; }
    h6, .h6 { font-size: 0.9rem !important; }
    .card { margin-bottom: 0.75rem !important; }
    .card-body { padding: 1rem !important; }
    .mb-4, .my-4 { margin-bottom: 1rem !important; }
    .mb-3, .my-3 { margin-bottom: 0.75rem !important; }
    .mt-4, .my-4 { margin-top: 1rem !important; }
    .mt-3, .my-3 { margin-top: 0.75rem !important; }
    .p-3 { padding: 0.75rem !important; }
    .p-4 { padding: 1rem !important; }
}
</style>
