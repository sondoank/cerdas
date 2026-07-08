const fs = require('fs');

const langFile = '/www/wwwroot/aiwhat.in/aiweb/lang/en.json';
let translations = {};

if (fs.existsSync(langFile)) {
    translations = JSON.parse(fs.readFileSync(langFile, 'utf8'));
}

const newTranslations = {
    // Missing tab titles and headers
    "Lokasi & Penempatan": "Location & Placement",
    "LOKASI & PENEMPATAN": "LOCATION & PLACEMENT",
    "Daftar Aset Perusahaan": "Company Asset List",
    "Riwayat Perawatan & Servis": "Maintenance & Service History",
    "Riwayat Serah Terima Aset": "Asset Assignment History",
    "Pengaturan Manajemen Aset": "Asset Management Settings",
    "Panduan Registrasi": "Registration Guide",
    "Panduan Form": "Form Guide",
    "Daftarkan aset tetap bisnis Anda untuk pencatatan nilai dan depresiasi berkala.": "Register your business fixed assets for value recording and periodic depreciation.",
    "Perbarui rincian dan nilai aset saat ini.": "Update current asset details and value.",
    "Daftarkan aset perusahaan untuk dilacak nilai depresiasinya.": "Register company assets to track their depreciation value.",

    // Table Headers
    "Kode": "Code",
    "Nama Aset": "Asset Name",
    "Kategori": "Category",
    "Tgl Beli": "Purchase Date",
    "Harga Beli": "Purchase Price",
    "Estimasi Nilai Terkini": "Current Est. Value",
    "Kondisi": "Condition",
    "Status Garansi": "Warranty Status",
    "Status Audit": "Audit Status",
    "Aksi": "Actions",
    
    // Assignment and Maintenance History Tables
    "Aset": "Asset",
    "Diserahkan Kepada": "Assigned To",
    "Tgl Serah": "Date Assigned",
    "Tgl Kembali": "Return Date",
    "Catatan": "Notes",
    "Masih Dipakai": "In Use",
    "Belum ada data serah terima.": "No assignment data yet.",
    "Tanggal Servis": "Service Date",
    "Deskripsi Perbaikan": "Repair Description",
    "Biaya": "Cost",
    "Catatan Tambahan": "Additional Notes",
    "Belum ada riwayat servis.": "No service history yet.",

    // Form inputs and hints
    "Nama Karyawan atau Departemen": "Employee or Department Name",
    "Spesifikasi, serial number, lokasi fisik, dsb...": "Specifications, serial number, physical location, etc...",
    
    // Alerts/Confirmations
    "Cetak Semua?": "Print All?",
    "Anda tidak memilih aset apapun. Cetak SEMUA label?": "You haven't selected any asset. Print ALL labels?",
    "Ya, Cetak Semua": "Yes, Print All",
    "Oops!": "Oops!",
    "Mohon isi Nama, Kategori, Harga Beli, dan Umur Ekonomis terlebih dahulu agar AI bisa memprediksi dengan akurat.": "Please fill in Name, Category, Purchase Price, and Economic Life first so AI can predict accurately.",
    "Tanya Asisten AI? 🤖": "Ask AI Assistant? 🤖",
    "Fitur kalkulasi otomatis ini akan memotong saldo Anda sebesar Rp 100. Lanjutkan proses?": "This automatic calculation feature will deduct your balance by Rp 100. Continue process?",
    "Ya, Hitung (Rp 100)": "Yes, Calculate (Rp 100)",
    "Prediksi AI Berhasil 🤖": "AI Prediction Successful 🤖",
    "Nilai residu berhasil diestimasi.": "Salvage value successfully estimated.",
    "Gagal!": "Failed!",
    "Terjadi kesalahan: ": "An error occurred: ",
    "Berhasil": "Success",
    "Aset berhasil diperbarui": "Asset updated successfully",
    "Gagal menyimpan data.": "Failed to save data.",
    "Aset berhasil didaftarkan": "Asset registered successfully",
    "Hapus Aset?": "Delete Asset?",
    "Data yang dihapus tidak bisa dikembalikan!": "Deleted data cannot be recovered!",
    "Ya, hapus!": "Yes, delete it!",
    "Terhapus!": "Deleted!",
    "Aset berhasil dihapus.": "Asset deleted successfully.",
    
    // AI features
    "AI Auto-Fill (Scan Nota) 🤖": "AI Auto-Fill (Scan Receipt) 🤖",
    "Fitur ini akan memotong saldo Anda sebesar Rp 150. Lanjutkan pemindaian?": "This feature will deduct your balance by Rp 150. Continue scanning?",
    "Ya, Scan (Rp 150)": "Yes, Scan (Rp 150)",
    "AI berhasil mengekstrak data dari nota.": "AI successfully extracted data from receipt.",
    "Gagal memindai nota.": "Failed to scan receipt.",
    "Penyerahan aset berhasil dicatat.": "Asset assignment recorded successfully.",
    "Riwayat servis berhasil dicatat.": "Service history recorded successfully.",
    "Tanya AI: Harga Pasar Saat Ini": "Ask AI: Current Market Price",
    "Tanya AI: Harga Pasar? 🤖": "Ask AI: Market Price? 🤖",
    "Fitur ini memotong saldo Rp 100 untuk menganalisa harga pasar sekunder saat ini. Lanjutkan?": "This feature deducts Rp 100 balance to analyze current secondary market price. Continue?",
    "Ya, Cek (Rp 100)": "Yes, Check (Rp 100)",
    "Estimasi Harga Pasar (AI)": "Market Price Estimate (AI)",
    "Gagal memprediksi harga pasar.": "Failed to predict market price.",
    "Tanya AI: Kapan Servis? 🤖": "Ask AI: When to Service? 🤖",
    "Fitur Predictive Maintenance ini memotong saldo Rp 150. AI akan menganalisa riwayat aset ini. Lanjut?": "This Predictive Maintenance feature deducts Rp 150 balance. AI will analyze this asset's history. Continue?",
    "Ya, Prediksi (Rp 150)": "Yes, Predict (Rp 150)",
    "AI Predictive Maintenance": "AI Predictive Maintenance",
    "Gagal memprediksi maintenance.": "Failed to predict maintenance.",
    "Estimasi Nilai Aset": "Asset Value Estimate",
    "Memindai AI...": "AI Scanning...",
    "Sistem akan otomatis menggandakan aset ini sesuai jumlah yang diinputkan.": "The system will automatically duplicate this asset according to the quantity entered.",
    "Pilih atau ketik kategori baru untuk aset Anda.": "Select or type a new category for your asset.",
    "Pilih atau ketik kategori...": "Select or type category...",
    "Kondisi aktual aset saat ini di lapangan.": "Actual condition of the asset currently in the field."
};

for (const [key, value] of Object.entries(newTranslations)) {
    if (!translations[key] || translations[key] === key) {
        translations[key] = value;
    }
}

fs.writeFileSync(langFile, JSON.stringify(translations, null, 4), 'utf8');
console.log('Translations updated successfully.');
