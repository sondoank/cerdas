<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper dashboard-modern">
        <div class="content container-fluid">
            <!-- Header Section -->
            <div class="page-header mb-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title text-gradient">Daftar Biaya Fitur (Saldo AI)</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item active">Super Admin Tools / Daftar Biaya</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Content Section -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-bold mb-0 text-primary">
                                <i class="fas fa-list-ul me-2"></i> Rincian Pemotongan Saldo
                            </h5>
                            <p class="text-muted small mt-2">Daftar lengkap fitur-fitur di sistem AiWhat yang membutuhkan pemotongan saldo (biaya) beserta tarif untuk masing-masing fiturnya.</p>
                        </div>
                        <div class="card-body p-4">

                            <!-- Modul Data Jelajah -->
                            <h6 class="fw-bold text-dark mt-4 mb-3 border-bottom pb-2">
                                <i class="fas fa-compass text-info me-2"></i> 1. Modul Data Jelajah (Lead Prospector & Canvaser)
                            </h6>
                            <div class="table-responsive mb-4">
                                <table class="table table-hover table-bordered custom-table">
                                    <thead class="bg-light">
                                        <tr>
                                            <th style="width: 30%">Nama Fitur / Layanan</th>
                                            <th style="width: 20%">Biaya (Potong Saldo)</th>
                                            <th style="width: 50%">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="fw-semibold">Pencarian Awal (Radar Scraper)</td>
                                            <td><span class="badge bg-danger">Rp 500</span></td>
                                            <td class="text-muted">Dikenakan per satu kali klik/submit pencarian (per keyword).</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">Kontak HP Ditemukan</td>
                                            <td><span class="badge bg-danger">Rp 50</span> / data</td>
                                            <td class="text-muted">Dikenakan hanya jika prospek memiliki nomor Handphone/WA.</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">Kontak Kantor Ditemukan</td>
                                            <td><span class="badge bg-danger">Rp 25</span> / data</td>
                                            <td class="text-muted">Dikenakan hanya jika prospek memiliki telepon rumah/kantor.</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">Ekstraksi Sosial Media</td>
                                            <td><span class="badge bg-danger">Rp 10</span> / link</td>
                                            <td class="text-muted">Dikenakan jika sistem menemukan link IG/FB/TikTok dari website prospek.</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">Pembuatan Rute Kanvas</td>
                                            <td><span class="badge bg-danger">Rp 100</span> / rute</td>
                                            <td class="text-muted">Dikenakan saat membuat rute otomatis untuk kunjungan sales.</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">Deep Scan Website</td>
                                            <td><span class="badge bg-danger">Rp 5</span> / domain</td>
                                            <td class="text-muted">Dikenakan saat melakukan pengecekan status <em>Live Ping</em> URL prospek.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Modul Manajemen Sosial Media -->
                            <h6 class="fw-bold text-dark mt-4 mb-3 border-bottom pb-2">
                                <i class="fas fa-share-alt text-success me-2"></i> 2. Modul Manajemen Sosial Media
                            </h6>
                            <div class="table-responsive mb-4">
                                <table class="table table-hover table-bordered custom-table">
                                    <thead class="bg-light">
                                        <tr>
                                            <th style="width: 30%">Nama Fitur / Layanan</th>
                                            <th style="width: 20%">Biaya (Potong Saldo)</th>
                                            <th style="width: 50%">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="fw-semibold">Generate Caption AI</td>
                                            <td><span class="badge bg-danger">Rp 100</span></td>
                                            <td class="text-muted">Membuat <em>caption</em> baru berdasarkan topik yang diberikan.</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">Improve Konten AI</td>
                                            <td><span class="badge bg-danger">Rp 100</span></td>
                                            <td class="text-muted">Memperbaiki tata bahasa dan membuat konten Anda lebih menarik (engaging).</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">Adaptasi Multi-Platform AI</td>
                                            <td><span class="badge bg-danger">Rp 100</span></td>
                                            <td class="text-muted">Menyesuaikan gaya bahasa 1 konten ke banyak platform sekaligus (IG, FB, TikTok, X).</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">Generate Hashtags AI</td>
                                            <td><span class="badge bg-danger">Rp 50</span></td>
                                            <td class="text-muted">Mencari <em>hashtag</em> yang sedang tren dan relevan dengan konten Anda.</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">Saran Jam Posting Optimal</td>
                                            <td><span class="badge bg-danger">Rp 50</span></td>
                                            <td class="text-muted">AI memberikan rekomendasi waktu posting terbaik berdasarkan industri Anda.</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">Content Bank (Bulk)</td>
                                            <td><span class="badge bg-danger">Rp 100</span> / konten</td>
                                            <td class="text-muted">Memproduksi puluhan konten sekaligus (biaya dikali jumlah konten yang diminta).</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">Generate Gambar AI</td>
                                            <td><span class="badge bg-danger">Rp 500</span> / gambar</td>
                                            <td class="text-muted">Membuat aset gambar / visual menggunakan engine <strong>DALL-E 3</strong>.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Modul Local SEO -->
                            <h6 class="fw-bold text-dark mt-4 mb-3 border-bottom pb-2">
                                <i class="fas fa-map-marker-alt text-warning me-2"></i> 3. Modul Local SEO (Google Profil Bisnis)
                            </h6>
                            <div class="table-responsive mb-4">
                                <table class="table table-hover table-bordered custom-table">
                                    <thead class="bg-light">
                                        <tr>
                                            <th style="width: 30%">Nama Fitur / Layanan</th>
                                            <th style="width: 20%">Biaya (Potong Saldo)</th>
                                            <th style="width: 50%">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="fw-semibold">Balasan Ulasan/Review AI</td>
                                            <td><span class="badge bg-danger">Rp 100</span> / balasan</td>
                                            <td class="text-muted">AI secara otomatis menyusun kalimat balasan atas ulasan pelanggan di Google Maps.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Modul WhatsApp & AI CS Automator -->
                            <h6 class="fw-bold text-dark mt-4 mb-3 border-bottom pb-2">
                                <i class="fab fa-whatsapp text-success me-2"></i> 4. Modul WhatsApp & AI CS Automator
                            </h6>
                            <div class="table-responsive mb-4">
                                <table class="table table-hover table-bordered custom-table">
                                    <thead class="bg-light">
                                        <tr>
                                            <th style="width: 30%">Nama Fitur / Layanan</th>
                                            <th style="width: 20%">Biaya (Potong Saldo)</th>
                                            <th style="width: 50%">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="fw-semibold">WhatsApp Blast (Kampanye)</td>
                                            <td>
                                                <span class="badge bg-danger">Rp 850</span> (Lokal)<br>
                                                <span class="badge bg-danger mt-1">Rp 3.500</span> (Global)
                                            </td>
                                            <td class="text-muted">Dikenakan per nomor tujuan saat mengirim pesan massal/broadcast. Lokal = awalan +62, Global = luar negeri.</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-semibold">AI CS Automator (Auto Reply)</td>
                                            <td><span class="badge bg-secondary">Dinamis</span> (Min: Rp 1)</td>
                                            <td class="text-muted">Dipotong secara <em>Real-Time</em> berdasarkan total jumlah kata/token (Input + Output) setiap kali AI membalas chat. Biaya bervariasi tergantung engine yang digunakan.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="alert alert-primary mt-4 d-flex align-items-center rounded-3 border-0 shadow-sm">
                                <i class="fas fa-info-circle fa-2x me-3"></i>
                                <div>
                                    <strong>Informasi Penting:</strong><br>
                                    Semua fitur selain dari daftar di atas (seperti Kelola HRD, Absensi, POS Kasir, Inventory, Keuangan) adalah <strong>100% Gratis</strong> tanpa memotong Saldo AI pengguna.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import MainLayout from "@/Layouts/MainLayout.vue";

export default {
    components: {
        MainLayout,
    }
};
</script>

<style scoped>
.dashboard-modern {
    background-color: #f8f9fa;
    min-height: 100vh;
}
.text-gradient {
    background: linear-gradient(45deg, #4e54c8, #8f94fb);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 800;
}
.custom-table th {
    font-weight: 600;
    color: #475569;
    font-size: 14px;
}
.custom-table td {
    vertical-align: middle;
    font-size: 14px;
}
.badge {
    font-size: 13px;
    padding: 6px 10px;
    font-weight: 600;
}
</style>
