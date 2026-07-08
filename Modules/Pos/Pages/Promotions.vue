<template>
    <Head title="Kelola Promosi POS" />
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div class="page-wrapper" style="background: #0f172a; min-height: 100vh;">
        <div class="pos-promotions-container" style="min-height: calc(100vh - 60px);">
        <!-- Header -->
        <header class="promotions-header shadow-sm">
            <div class="d-flex align-items-center gap-3">
                <Link href="/pos" class="btn rounded-circle p-2 d-flex align-items-center justify-content-center back-btn" style="width: 40px; height: 40px; background: rgba(255,255,255,0.1); color: white;">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </Link>
                <div>
                    <h1 class="h4 mb-0 fw-bold text-white">Kelola Promosi POS</h1>
                    <p class="mb-0 small" style="color: #94a3b8;">Atur diskon beli 2 gratis 1, free gift, dan promo menarik lainnya</p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button @click="generatePromoWithAi" class="btn btn-outline-light px-4 py-2 fw-bold rounded-pill shadow-sm d-flex align-items-center gap-2 promo-ai-btn" :disabled="isGeneratingPromo">
                    <span v-if="isGeneratingPromo" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                    <svg v-else width="20" height="20" class="text-warning" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    Generate with AI
                </button>
                <button @click="openCreateModal" class="btn btn-primary px-4 py-2 fw-bold rounded-pill shadow-sm d-flex align-items-center gap-2 promo-add-btn">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Promosi Baru
                </button>
            </div>
        </header>

        <div class="promotions-content">
            <!-- Flash Message -->
            <div v-if="$page.props.flash?.success" class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-2">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div class="fw-bold">{{ $page.props.flash.success }}</div>
            </div>

            <!-- Stats/Summary cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 stat-card bg-primary-gradient text-white">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-white-50 text-uppercase small fw-bold mb-1">Total Promosi</h6>
                                    <h3 class="mb-0 fw-bold">{{ promotions.length }}</h3>
                                </div>
                                <div class="stat-icon-wrapper">
                                    <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 stat-card  text-white">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted text-uppercase small fw-bold mb-1">Promosi Aktif</h6>
                                    <h3 class="mb-0 fw-bold text-success">{{ activePromotionsCount }}</h3>
                                </div>
                                <div class="stat-icon-wrapper bg-success-light text-success">
                                    <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 stat-card  text-white">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="text-muted text-uppercase small fw-bold mb-1">Tipe Promosi</h6>
                                    <h3 class="mb-0 fw-bold text-primary">2 Tipe</h3>
                                </div>
                                <div class="stat-icon-wrapper bg-primary-light text-primary">
                                    <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- List View -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4 text-white d-flex align-items-center gap-2">
                        <svg width="20" height="20" class="text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                        Daftar Promosi Tersimpan
                    </h5>

                    <div v-if="promotions.length === 0" class="text-center py-5">
                        <div class="mb-3 text-muted">
                            <svg width="64" height="64" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4M12 4v16m8-8H4"></path></svg>
                        </div>
                        <h6 class="fw-bold text-white">Belum Ada Promosi</h6>
                        <p class="text-muted small">Buat promosi pertamamu untuk meningkatkan minat beli pelanggan.</p>
                        <button @click="openCreateModal" class="btn btn-primary btn-sm rounded-pill px-4 py-2 mt-2 fw-bold">Buat Promosi Sekarang</button>
                    </div>

                    <div v-else class="table-responsive">
                        <table class="table table-borderless table-sm align-middle custom-table">
                            <thead>
                                <tr>
                                    <th>Nama Promosi</th>
                                    <th>Tipe Promo</th>
                                    <th>Syarat Beli</th>
                                    <th>Bonus Gratisan</th>
                                    <th>Periode</th>
                                    <th>Status</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="promo in promotions" :key="promo.id" class="promo-row">
                                    <td>
                                        <div class="fw-bold text-white">{{ promo.name }}</div>
                                    </td>
                                    <td>
                                        <span v-if="promo.type === 'buy_x_get_y_same'" class="badge bg-purple-light text-purple rounded-pill px-3 py-2 text-uppercase small fw-bold">
                                            Beli X Gratis X
                                        </span>
                                        <span v-else class="badge bg-teal-light text-teal rounded-pill px-3 py-2 text-uppercase small fw-bold">
                                            Beli X Gratis Y
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-bold small">{{ promo.buy_qty }}x</div>
                                        <div class="text-muted text-truncate max-w-200 small">{{ promo.product?.name || 'Produk Terhapus' }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-success small">{{ promo.free_qty }}x Gratis</div>
                                        <div class="text-muted text-truncate max-w-200 small">
                                            {{ promo.type === 'buy_x_get_y_same' ? (promo.product?.name || 'Produk Terhapus') : (promo.free_product?.name || '-') }}
                                        </div>
                                    </td>
                                    <td>
                                        <div v-if="promo.start_date || promo.end_date" class="small">
                                            <div v-if="promo.start_date"><span class="text-muted">Mulai:</span> {{ formatDate(promo.start_date) }}</div>
                                            <div v-if="promo.end_date"><span class="text-muted">Selesai:</span> {{ formatDate(promo.end_date) }}</div>
                                        </div>
                                        <span v-else class="text-muted small">Selamanya</span>
                                    </td>
                                    <td>
                                        <div class="form-check form-switch p-0 m-0 d-flex justify-content-start align-items-center">
                                            <input class="form-check-input ms-0 custom-switch" type="checkbox" role="switch" :checked="promo.is_active" @change="toggleStatus(promo)">
                                            <span class="small ms-2 fw-bold" :class="promo.is_active ? 'text-success' : 'text-secondary'">
                                                {{ promo.is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex gap-2 justify-content-end">
                                            <button @click="openEditModal(promo)" class="btn btn-light btn-sm rounded-circle p-2 d-flex align-items-center justify-content-center action-btn hover-primary" style="width: 32px; height: 32px;" title="Edit">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                            </button>
                                            <button @click="deletePromo(promo)" class="btn btn-light btn-sm rounded-circle p-2 d-flex align-items-center justify-content-center action-btn hover-danger" style="width: 32px; height: 32px;" title="Hapus">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Edukasi & Panduan Banner -->
            <div class="mt-4 mb-4 p-4 rounded-4 shadow-sm" style="background: linear-gradient(135deg, rgba(30, 41, 59, 0.8), rgba(15, 23, 42, 0.9)); border: 1px solid rgba(250, 204, 21, 0.3);">
                <div class="d-flex align-items-start justify-content-between gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="flex-shrink-0 shadow-sm"
                            style="width: 40px; height: 40px; border-radius: 12px; background: rgba(250, 204, 21, 0.15); border: 1px solid rgba(250, 204, 21, 0.3); display: flex; align-items: center; justify-content: center; color: #facc15;">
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
                                Kelola Promosi
                            </h2>
                        </div>
                    </div>
                    <div class="flex-shrink-0">
                        <button type="button" @click="showGuide = !showGuide" class="btn fw-bold d-flex align-items-center justify-content-center p-0"
                            style="background: transparent; color: #facc15; border: none; box-shadow: none;">
                            <svg :style="{ transform: showGuide ? 'rotate(180deg)' : 'rotate(0)' }" style="transition: transform 0.3s;" width="26" height="26" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Expanded Content -->
                <div v-show="showGuide" class="mt-4 pt-4" style="border-top: 1px solid rgba(255,255,255,0.1); color: #e2e8f0; font-size: 14px; line-height: 1.6;">
                    <p>Halaman Kelola Promosi ini berfungsi sebagai <span class="text-warning fw-bold">"Senjata Pemasaran"</span> untuk toko atau kafe Anda. Di sinilah Anda bisa membuat strategi diskon atau bonus (seperti <span class="badge bg-success-light text-success">Beli 2 Gratis 1</span>) untuk menarik lebih banyak pelanggan agar mereka berbelanja lebih banyak.</p>
                    <p>Berikut adalah rincian lengkap dari setiap bagian yang ada di halaman Kelola Promosi ini beserta peruntukannya:</p>
                    
                    <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-mouse-pointer me-2"></i>1. Tombol Aksi (Pojok Kanan Atas)</h5>
                    <ul class="mb-4 ps-3" style="list-style-type: none;">
                        <li class="mb-2"><i class="fas fa-robot text-purple me-2"></i><strong class="text-white">Generate with AI:</strong> Ini adalah fitur canggih di mana Anda bisa meminta bantuan AI (Kecerdasan Buatan) untuk membuatkan ide promosi yang <span class="text-warning">menarik secara otomatis</span> tanpa perlu repot memikirkannya sendiri.</li>
                        <li class="mb-2"><i class="fas fa-plus-circle text-primary me-2"></i><strong class="text-white">Tambah Promosi Baru:</strong> Tombol biru ini digunakan jika Anda ingin membuat promosi secara <span class="text-info">manual</span> sesuai dengan keinginan Anda sendiri.</li>
                    </ul>

                    <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-chart-pie me-2"></i>2. Tiga Kotak Angka (Ringkasan Promosi)</h5>
                    <p>Di bagian atas terdapat 3 kotak yang merangkum status promosi Anda saat ini:</p>
                    <ul class="mb-4 ps-3" style="list-style-type: none;">
                        <li class="mb-2"><i class="fas fa-box text-secondary me-2"></i><strong class="text-white">Total Promosi:</strong> Menunjukkan berapa banyak total promosi yang pernah Anda buat dan simpan di dalam sistem.</li>
                        <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i><strong class="text-white">Promosi Aktif (Warna Hijau):</strong> Menunjukkan berapa banyak promosi yang <span class="text-success fw-bold">saat ini sedang berjalan</span> dan bisa dinikmati oleh pelanggan di kasir.</li>
                        <li class="mb-2"><i class="fas fa-tags text-info me-2"></i><strong class="text-white">Tipe Promosi:</strong> Menunjukkan variasi jenis promo yang didukung oleh sistem (saat ini ada 2 tipe).</li>
                    </ul>

                    <h5 class="fw-bold mt-4 mb-3" style="color: #38bdf8;"><i class="fas fa-list me-2"></i>3. Daftar Promosi Tersimpan (Tabel)</h5>
                    <p>Ini adalah daftar lengkap semua promosi yang sudah Anda buat. Di sini Anda bisa melihat dan mengaturnya:</p>
                    <ul class="mb-4 ps-3" style="list-style-type: none;">
                        <li class="mb-2"><i class="fas fa-heading text-secondary me-2"></i><strong class="text-white">Nama Promosi:</strong> Judul promo yang Anda buat (misalnya: <span class="text-warning">"Promo Happy Hour"</span> atau <span class="text-warning">"Jumat Berkah"</span>).</li>
                        <li class="mb-2"><i class="fas fa-th-large text-secondary me-2"></i><strong class="text-white">Tipe Promo:</strong> Ada dua jenis tipe yang bisa Anda pilih:
                            <ul class="ps-4 mt-2 mb-2" style="list-style-type: circle;">
                                <li class="mb-1"><strong class="text-purple">Beli X Gratis X:</strong> Promosi di mana pelanggan mendapat gratisan barang yang <span class="text-info fw-bold">sama</span> (Contoh: Beli 2 Kopi Susu, Gratis 1 Kopi Susu).</li>
                                <li><strong class="text-teal">Beli X Gratis Y:</strong> Promosi di mana pelanggan mendapat gratisan barang yang <span class="text-info fw-bold">berbeda</span> atau <span class="badge bg-warning text-dark px-2 py-0">Free Gift</span> (Contoh: Beli 2 Kopi Susu, Gratis 1 Donat).</li>
                            </ul>
                        </li>
                        <li class="mb-2"><i class="fas fa-shopping-cart text-secondary me-2"></i><strong class="text-white">Syarat Beli & Bonus Gratisan:</strong> Menunjukkan <span class="text-danger">jumlah minimum</span> barang yang harus dibeli pelanggan agar promo aktif, dan apa <span class="text-success fw-bold">bonus</span> yang akan mereka dapatkan.</li>
                        <li class="mb-2"><i class="far fa-calendar-alt text-secondary me-2"></i><strong class="text-white">Periode:</strong> Menunjukkan kapan promo ini berlaku (Mulai - Selesai). Jika tidak diatur tanggalnya, maka akan tertulis <span class="text-success fw-bold">"Selamanya"</span> (promo berlaku terus sampai Anda mematikannya).</li>
                        <li class="mb-2"><i class="fas fa-toggle-on text-success me-2"></i><strong class="text-white">Status (Tombol On/Off):</strong> Anda bisa dengan mudah menyalakan (<span class="text-success">Aktif</span>) atau mematikan (<span class="text-secondary">Nonaktif</span>) sebuah promo kapan saja hanya dengan menggeser tombol ini. <span class="text-danger fw-bold">Kasir tidak akan bisa menggunakan promo yang statusnya nonaktif.</span></li>
                        <li class="mb-2"><i class="fas fa-cog text-secondary me-2"></i><strong class="text-white">Aksi (Tombol Pensil & Tempat Sampah):</strong>
                            <ul class="ps-4 mt-2 mb-2" style="list-style-type: circle;">
                                <li class="mb-1"><strong class="text-primary">Pensil:</strong> Untuk mengedit/mengubah aturan promo jika ada yang salah.</li>
                                <li><strong class="text-danger">Tempat Sampah:</strong> Untuk menghapus promo tersebut secara permanen dari sistem.</li>
                            </ul>
                        </li>
                    </ul>

                    <div class="mt-4 p-4 rounded-4 shadow-sm" style="background: rgba(250, 204, 21, 0.1); border-left: 4px solid #facc15;">
                        <h6 class="fw-bold text-warning mb-2"><i class="fas fa-lightbulb me-2"></i>Kapan Harus Menggunakan Halaman Ini?</h6>
                        <p class="mb-0" style="color: #cbd5e1;">Gunakan halaman ini saat <span class="text-white">penjualan sedang sepi</span> dan Anda butuh mendongkrak omzet, saat ada <span class="text-info fw-bold">hari besar</span> (seperti Lebaran, Tahun Baru, atau Hari Kemerdekaan), atau saat Anda ingin <span class="text-danger fw-bold">menghabiskan stok</span> produk tertentu dengan menjadikannya sebagai hadiah gratis (Free Gift).</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Promotion Modal -->
        <div v-if="isModalOpen" class="custom-modal-overlay d-flex align-items-center justify-content-center" @click.self="closeModal">
            <div class="custom-modal rounded-4 shadow-lg overflow-hidden animate-zoomIn" style="background-color: #1e293b; color: #f8fafc;">
                <!-- Modal Header -->
                <div class="modal-header-custom p-4 d-flex justify-content-between align-items-center" style="background-color: #0f172a; border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <h5 class="fw-bold mb-0 text-white">
                        {{ isEditMode ? 'Edit Promosi' : 'Tambah Promosi Baru' }}
                    </h5>
                    <button @click="closeModal" class="btn text-white p-0 opacity-75 hover-opacity-100">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body-custom p-4 overflow-y-auto" style="max-height: 70vh;">
                    <form @submit.prevent="submitForm">
                        <!-- Nama Promosi -->
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase" style="color: #94a3b8;">Nama Promosi</label>
                            <input v-model="form.name" type="text" class="form-control dark-input" placeholder="Contoh: Beli 2 Gratis 1 Sabun Mandi" required />
                            <div v-if="form.errors.name" class="text-danger small mt-1">{{ form.errors.name }}</div>
                        </div>

                        <!-- Tipe Promosi -->
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase" style="color: #94a3b8;">Tipe Promosi</label>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="promo-type-card text-center p-3 rounded-3 cursor-pointer" :class="{ 'active': form.type === 'buy_x_get_y_same' }" @click="form.type = 'buy_x_get_y_same'" :style="form.type === 'buy_x_get_y_same' ? 'background: rgba(99,102,241,0.15); border: 2px solid #6366f1;' : 'background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);'">
                                        <div class="fs-4 mb-2">🎁</div>
                                        <div class="fw-bold text-white small">Beli X Gratis X (Produk Sama)</div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="promo-type-card text-center p-3 rounded-3 cursor-pointer" :class="{ 'active': form.type === 'buy_x_get_y_other' }" @click="form.type = 'buy_x_get_y_other'" :style="form.type === 'buy_x_get_y_other' ? 'background: rgba(99,102,241,0.15); border: 2px solid #6366f1;' : 'background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);'">
                                        <div class="fs-4 mb-2">🛍️</div>
                                        <div class="fw-bold text-white small">Beli X Gratis Y (Produk Lain)</div>
                                    </div>
                                </div>
                            </div>
                            <div v-if="form.errors.type" class="text-danger small mt-1">{{ form.errors.type }}</div>
                        </div>

                        <!-- Produk Utama (Trigger) -->
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase" style="color: #94a3b8;">Produk Utama (Yang Dibeli)</label>
                            <select v-model="form.product_id" class="form-select dark-input" required>
                                <option value="" disabled>-- Pilih Produk --</option>
                                <option v-for="product in products" :key="product.id" :value="product.id">
                                    {{ product.name }} ({{ formatCurrency(product.price) }})
                                </option>
                            </select>
                            <div v-if="form.errors.product_id" class="text-danger small mt-1">{{ form.errors.product_id }}</div>
                        </div>

                        <!-- Kuantitas Beli dan Gratis -->
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label fw-bold small text-uppercase" style="color: #94a3b8;">Min. Beli (Qty)</label>
                                <input v-model.number="form.buy_qty" type="number" min="1" class="form-control dark-input" required />
                                <div v-if="form.errors.buy_qty" class="text-danger small mt-1">{{ form.errors.buy_qty }}</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small text-uppercase" style="color: #94a3b8;">Jumlah Gratis (Qty)</label>
                                <input v-model.number="form.free_qty" type="number" min="1" class="form-control dark-input" required />
                                <div v-if="form.errors.free_qty" class="text-danger small mt-1">{{ form.errors.free_qty }}</div>
                            </div>
                        </div>

                        <!-- Produk Gratis (Jika beda produk) -->
                        <div v-if="form.type === 'buy_x_get_y_other'" class="mb-4 animate-fadeIn">
                            <label class="form-label fw-bold small text-uppercase" style="color: #94a3b8;">Produk Gratis (Hadiah)</label>
                            <select v-model="form.free_product_id" class="form-select dark-input" required>
                                <option value="" disabled>-- Pilih Produk Gratis --</option>
                                <option v-for="product in products" :key="product.id" :value="product.id">
                                    {{ product.name }} ({{ formatCurrency(product.price) }})
                                </option>
                            </select>
                            <div v-if="form.errors.free_product_id" class="text-danger small mt-1">{{ form.errors.free_product_id }}</div>
                        </div>

                        <!-- Periode Promosi (Opsional) -->
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="form-label fw-bold small text-uppercase" style="color: #94a3b8;">Tanggal Mulai (Opsional)</label>
                                <input v-model="form.start_date" type="date" class="form-control dark-input" />
                                <div v-if="form.errors.start_date" class="text-danger small mt-1">{{ form.errors.start_date }}</div>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold small text-uppercase" style="color: #94a3b8;">Tanggal Selesai (Opsional)</label>
                                <input v-model="form.end_date" type="date" class="form-control dark-input" />
                                <div v-if="form.errors.end_date" class="text-danger small mt-1">{{ form.errors.end_date }}</div>
                            </div>
                        </div>

                        <!-- Switch Aktif -->
                        <div class="mb-2">
                            <div class="form-check form-switch p-0 m-0 d-flex align-items-center">
                                <input class="form-check-input ms-0 custom-switch" type="checkbox" role="switch" v-model="form.is_active" id="modalActiveSwitch" style="width: 44px; height: 22px; cursor: pointer;">
                                <label class="form-check-label fw-bold small text-uppercase ms-3 mt-1" style="color: #94a3b8;" for="modalActiveSwitch">Aktifkan Promosi Sekarang</label>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer-custom p-4 d-flex justify-content-end gap-2" style="background-color: #0f172a; border-top: 1px solid rgba(255,255,255,0.1);">
                    <button @click="closeModal" class="btn btn-outline-secondary px-4 py-2 rounded-pill fw-bold" style="color: #cbd5e1; border-color: rgba(255,255,255,0.2);" :disabled="form.processing">Batal</button>
                    <button @click="submitForm" class="btn btn-primary px-4 py-2 rounded-pill fw-bold shadow-sm d-flex align-items-center gap-2" :disabled="form.processing">
                        <span v-if="form.processing" class="spinner-border spinner-border-sm"></span>
                        {{ isEditMode ? 'Simpan Perubahan' : 'Buat Promosi' }}
                    </button>
                </div>
            </div>
        </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useForm, Link } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import axios from 'axios';

const props = defineProps({
    promotions: { type: Array, default: () => [] },
    products: { type: Array, default: () => [] },
});

// Modal State
const isModalOpen = ref(false);
const isEditMode = ref(false);
const currentPromoId = ref(null);
const isGeneratingPromo = ref(false);
const showGuide = ref(false);

const activePromotionsCount = computed(() => {
    return props.promotions.filter(p => p.is_active).length;
});

// Form Setup
const form = useForm({
    name: '',
    type: 'buy_x_get_y_same',
    product_id: '',
    buy_qty: 2,
    free_qty: 1,
    free_product_id: '',
    start_date: '',
    end_date: '',
    is_active: true,
});

const generatePromoWithAi = async () => {
    isGeneratingPromo.value = true;
    try {
        const response = await axios.post('/pos/ai/generate-promo', {
            products: props.products
        });
        
        if (response.data.success && response.data.promo) {
            const promo = response.data.promo;
            
            // Auto-fill form and open modal
            form.name = promo.title;
            form.type = promo.type; // 'buy_x_get_y_same' or 'buy_x_get_y_other'
            form.buy_qty = promo.buy_qty || 2;
            form.free_qty = promo.free_qty || 1;
            
            // Try to match product name to ID
            const mainProduct = props.products.find(p => p.name.toLowerCase() === promo.product_name?.toLowerCase());
            if (mainProduct) {
                form.product_id = mainProduct.id;
            }
            
            if (promo.type === 'buy_x_get_y_other') {
                const freeProduct = props.products.find(p => p.name.toLowerCase() === promo.free_product_name?.toLowerCase());
                if (freeProduct) {
                    form.free_product_id = freeProduct.id;
                }
            }
            
            isEditMode.value = false;
            currentPromoId.value = null;
            isModalOpen.value = true;
            
            window.Swal.fire({
                icon: 'success',
                title: 'AI Promo Generated!',
                text: 'Draft promosi telah dibuat. Silakan periksa dan simpan.',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        }
    } catch (error) {
        window.Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: error.response?.data?.error || 'Gagal menghasilkan promosi dengan AI.',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000
        });
    } finally {
        isGeneratingPromo.value = false;
    }
};

// Modal Helpers
const openCreateModal = () => {
    isEditMode.value = false;
    currentPromoId.value = null;
    form.reset();
    form.clearErrors();
    form.name = '';
    form.type = 'buy_x_get_y_same';
    form.product_id = '';
    form.buy_qty = 2;
    form.free_qty = 1;
    form.free_product_id = '';
    form.start_date = '';
    form.end_date = '';
    form.is_active = true;
    isModalOpen.value = true;
};

const openEditModal = (promo) => {
    isEditMode.value = true;
    currentPromoId.value = promo.id;
    form.clearErrors();
    form.name = promo.name;
    form.type = promo.type;
    form.product_id = promo.product_id;
    form.buy_qty = promo.buy_qty;
    form.free_qty = promo.free_qty;
    form.free_product_id = promo.free_product_id || '';
    form.start_date = promo.start_date || '';
    form.end_date = promo.end_date || '';
    form.is_active = promo.is_active;
    isModalOpen.value = true;
};

const closeModal = () => {
    isModalOpen.value = false;
};

// Form Actions
const submitForm = () => {
    if (isEditMode.value) {
        form.put(`/pos/promotions/${currentPromoId.value}`, {
            onSuccess: () => {
                isModalOpen.value = false;
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Promosi berhasil diperbarui.', timer: 2000, showConfirmButton: false });
            }
        });
    } else {
        form.post('/pos/promotions', {
            onSuccess: () => {
                isModalOpen.value = false;
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Promosi berhasil ditambahkan.', timer: 2000, showConfirmButton: false });
            }
        });
    }
};

const toggleStatus = (promo) => {
    form.patch(`/pos/promotions/${promo.id}/toggle`, {
        preserveScroll: true,
        onSuccess: () => {
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Status promosi berhasil diubah.', timer: 1500, showConfirmButton: false });
        }
    });
};

const deletePromo = (promo) => {
    Swal.fire({
        title: 'Hapus Promosi?',
        text: `Apakah Anda yakin ingin menghapus promosi "${promo.name}"?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            form.delete(`/pos/promotions/${promo.id}`, {
                onSuccess: () => {
                    Swal.fire({ icon: 'success', title: 'Terhapus!', text: 'Promosi berhasil dihapus.', timer: 2000, showConfirmButton: false });
                }
            });
        }
    });
};

// Format Helpers
const formatCurrency = (val) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(val);
};

const formatDate = (dateStr) => {
    if (!dateStr) return '';
    const date = new Date(dateStr);
    return new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium' }).format(date);
};
</script>

<style scoped>
.pos-promotions-container {
    background: transparent;
    font-family: 'Inter', system-ui, sans-serif;
}
.pos-promotions-container .card {
    background: rgba(30, 41, 59, 0.7) !important;
    border: 1px solid rgba(255,255,255,0.1) !important;
}
.pos-promotions-container .text-white { color: #f8fafc !important; }
.pos-promotions-container .text-muted, .pos-promotions-container .text-secondary { color: #cbd5e1 !important; }
.pos-promotions-container h5, .pos-promotions-container h6 { color: #f8fafc !important; }
.pos-promotions-container .table { color: white !important; background: transparent !important; }
.pos-promotions-container .table thead { background: transparent !important; border-radius: 0 !important; }
.pos-promotions-container .table-responsive { overflow: visible !important; }
.pos-promotions-container .custom-table th { border-color: rgba(255,255,255,0.1) !important; color: #94a3b8 !important; }
.pos-promotions-container .custom-table td { color: #f8fafc !important; }
.pos-promotions-container .promo-row:hover { background-color: rgba(255,255,255,0.05) !important; }
.pos-promotions-container .bg-purple-light { background-color: rgba(139, 92, 246, 0.15) !important; }
.pos-promotions-container .bg-teal-light { background-color: rgba(20, 184, 166, 0.15) !important; }

.promotions-header {
    background: #0f172a;
    padding: 16px 32px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 100;
}

.promotions-content {
    padding: 32px;
    max-width: 1400px;
    margin: 0 auto;
}

.back-btn:hover {
    background: rgba(255,255,255,0.2) !important;
}

.promo-add-btn {
    transition: transform 0.2s, box-shadow 0.2s;
}
.promo-add-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3) !important;
}

.stat-card {
    transition: transform 0.2s;
}
.stat-card:hover {
    transform: translateY(-4px);
}

.bg-primary-gradient {
    background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
}

.stat-icon-wrapper {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255,255,255,0.2);
}

.bg-success-light {
    background-color: #f0fdf4;
}
.bg-primary-light {
    background-color: #e0e7ff;
}

.custom-table th {
    font-weight: 700;
    text-transform: uppercase;
    font-size: 11px;
    letter-spacing: 0.5px;
    background-color: transparent !important;
    background: transparent !important;
    color: #94a3b8 !important;
    border: none !important;
    border-bottom: 1px solid rgba(255,255,255,0.1) !important;
}

.custom-table td {
    color: #cbd5e1 !important;
    background-color: transparent !important;
    background: transparent !important;
    border: none !important;
}



.badge {
    font-weight: 700;
    font-size: 11px;
}

.bg-purple-light {
    background-color: #faf5ff;
}
.text-purple {
    color: #8b5cf6;
}

.bg-teal-light {
    background-color: #f0fdfa;
}
.text-teal {
    color: #0d9488;
}

.max-w-200 {
    max-width: 200px;
}

.custom-switch {
    width: 48px;
    height: 24px;
    cursor: pointer;
}

.action-btn {
    transition: all 0.2s;
}
.hover-primary:hover {
    background-color: #6366f1 !important;
    color: white !important;
}
.hover-danger:hover {
    background-color: #ef4444 !important;
    color: white !important;
}

/* Modal Overlay & Card Styling */
.custom-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(15, 23, 42, 0.6);
    z-index: 1050;
    backdrop-filter: blur(4px);
}

.custom-modal {
    width: 100%;
    max-width: 550px;
    border: none;
    z-index: 1060;
}

.modal-header-custom {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
}

.form-control, .form-select {
    padding: 12px 16px;
    border-radius: 10px;
    font-size: 14px;
    transition: all 0.2s;
}

.form-control:not(.dark-input):focus, .form-select:not(.dark-input):focus {
    background: white !important;
    border: 1px solid #6366f1 !important;
    box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
}

/* Custom Dark Inputs inside Modal */
.dark-input {
    background: rgba(255,255,255,0.05) !important;
    border: 1px solid rgba(255,255,255,0.1) !important;
    color: #f8fafc !important;
    color-scheme: dark;
}
.dark-input:focus {
    background: rgba(15,23,42,0.9) !important;
    border: 1px solid #6366f1 !important;
    box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.2) !important;
    color: #f8fafc !important;
}
.dark-input option {
    background-color: #1e293b;
    color: #f8fafc;
}

.promo-type-card {
    transition: all 0.2s;
}
.promo-type-card:hover {
    border-color: #6366f1;
    background-color: #f8fafc;
}
.promo-type-card.active {
    border-width: 2px;
}

/* Animations */
.animate-zoomIn {
    animation: zoomIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.animate-fadeIn {
    animation: fadeIn 0.2s ease;
}

@keyframes zoomIn {
    from {
        opacity: 0;
        transform: scale(0.9);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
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
