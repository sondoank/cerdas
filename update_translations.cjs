const fs = require('fs');
const path = require('path');

const langFile = '/www/wwwroot/aiwhat.in/aiweb/lang/en.json';
let translations = {};

if (fs.existsSync(langFile)) {
    translations = JSON.parse(fs.readFileSync(langFile, 'utf8'));
}

const newTranslations = {
    "Daftarkan Aset": "Register Asset",
    "Cetak Label": "Print Label",
    "Baris": "Rows",
    "Semua Kategori": "All Categories",
    "Elektronik": "Electronics",
    "Kendaraan": "Vehicles",
    "Furnitur": "Furniture",
    "Mesin & Alat Berat": "Machinery & Heavy Equipment",
    "Bangunan": "Buildings",
    "Lainnya": "Others",
    "Semua Kondisi": "All Conditions",
    "Baik": "Good",
    "Perlu Perbaikan": "Needs Repair",
    "Rusak": "Broken",
    "Hilang": "Lost",
    "Cari nama / kode aset...": "Search asset name / code...",
    "Tidak ada data aset": "No asset data found",
    
    // Assignment Modal
    "Serahkan Aset": "Assign Asset",
    "Serahkan Aset (Assignment)": "Assign Asset",
    "Penanggung Jawab Baru": "New Person in Charge",
    "Contoh: Budi Santoso": "e.g., Budi Santoso",
    "Tanggal Diserahkan": "Date Assigned",
    "Catatan / Kondisi Saat Diserahkan": "Notes / Condition When Assigned",
    "Simpan Penyerahan": "Save Assignment",
    
    // Maintenance Modal
    "Catat Servis / Maintenance": "Log Service / Maintenance",
    "Catat Servis (Maintenance)": "Log Service / Maintenance",
    "Tanya AI: Prediksi Kerusakan": "Ask AI: Predict Damage",
    "Menganalisa AI...": "AI Analyzing...",
    "Tanggal Servis": "Service Date",
    "Deskripsi Perbaikan": "Repair Description",
    "Contoh: Ganti Oli & Kampas Rem": "e.g., Change Oil & Brake Pads",
    "Biaya (Rp)": "Cost (Rp)",
    "Update Kondisi Aset (Opsional)": "Update Asset Condition (Optional)",
    "-- Biarkan Kondisi Saat Ini --": "-- Keep Current Condition --",
    "Simpan Servis": "Save Service",
    "Batal": "Cancel",
    
    // Edit Modal (Registrasi Aset Baru)
    "Edit Data Aset": "Edit Asset Data",
    "Registrasi Aset Baru": "Register New Asset",
    "Informasi Dasar": "Basic Information",
    "Nama Aset": "Asset Name",
    "Contoh: Laptop Asus ROG": "e.g., Asus ROG Laptop",
    "Jumlah (Qty)": "Quantity",
    "Kategori Aset": "Asset Category",
    "Tanggal Pembelian": "Purchase Date",
    "Kondisi Fisik": "Physical Condition",
    "Perlu Perawatan": "Needs Maintenance",
    "Penilaian & Depresiasi": "Valuation & Depreciation",
    "Harga Beli (Rp)": "Purchase Price (Rp)",
    "Garansi (Opsional)": "Warranty (Optional)",
    "Bulan": "Months",
    "Umur Aset": "Asset Lifespan",
    "Mis: 12": "e.g., 12",
    "Mis: 48": "e.g., 48",
    "Nilai Residu": "Salvage Value",
    "Hitung AI": "Calculate AI",
    "Dibantu AI berdasarkan kategori & umur ekonomis.": "AI-assisted based on category & economic life.",
    "DOKUMEN & FOTO": "DOCUMENTS & PHOTOS",
    "(Opsional)": "(Optional)",
    "Foto Fisik Aset": "Asset Physical Photo",
    "Pilih Foto Aset": "Select Asset Photo",
    "Ganti Foto": "Change Photo",
    "Nota / Invoice": "Receipt / Invoice",
    "Pilih Nota/PDF": "Select Receipt/PDF",
    "LOKASI & PENEMPATAN": "LOCATION & PLACEMENT",
    "Penanggung Jawab": "Person in Charge",
    "Catatan Tambahan": "Additional Notes",
    "Simpan Perubahan": "Save Changes"
};

for (const [key, value] of Object.entries(newTranslations)) {
    if (!translations[key] || translations[key] === key) {
        translations[key] = value;
    }
}

fs.writeFileSync(langFile, JSON.stringify(translations, null, 4), 'utf8');
console.log('Translations updated successfully.');
