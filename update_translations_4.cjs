const fs = require('fs');
const path = require('path');

const langFile = '/www/wwwroot/aiwhat.in/aiweb/lang/en.json';
let translations = {};
if (fs.existsSync(langFile)) {
    translations = JSON.parse(fs.readFileSync(langFile, 'utf8'));
}

const walkSync = (dir, filelist = []) => {
    fs.readdirSync(dir).forEach(file => {
        const filepath = path.join(dir, file);
        if (fs.statSync(filepath).isDirectory()) {
            filelist = walkSync(filepath, filelist);
        } else {
            filelist.push(filepath);
        }
    });
    return filelist;
};

const moduleDir = '/www/wwwroot/aiwhat.in/aiweb/Modules/Asset';
const files = walkSync(moduleDir).filter(f => f.endsWith('.vue') || f.endsWith('.php'));

let newKeysCount = 0;

files.forEach(file => {
    const content = fs.readFileSync(file, 'utf8');
    
    // Find all occurrences of __('string') or __("string")
    const regex = /__\(\s*['"](.*?)['"]\s*\)/g;
    let match;
    while ((match = regex.exec(content)) !== null) {
        const key = match[1];
        if (!translations[key]) {
            // Very rudimentary translation by AI
            // We'll leave it as key if we don't know, but we know most of these.
            translations[key] = key; // fallback
            newKeysCount++;
        }
    }
});

// Hardcoded translations for the ones we just added to ensure good english
const aiTranslations = {
    "EDUKASI & PANDUAN": "EDUCATION & GUIDE",
    "Pengaturan Sistem Aset": "Asset System Settings",
    "Pelajari apa saja yang bisa Anda sesuaikan di halaman konfigurasi ini.": "Learn what you can customize on this configuration page.",
    "Halaman Pengaturan (Konfigurasi Sistem)": "Settings Page (System Configuration)",
    "Diibaratkan seperti ruang kendali utama, halaman Pengaturan adalah tempat di mana Anda bisa mengubah \"aturan main\" dan menyesuaikan cara kerja fitur Manajemen Aset agar pas dengan kebutuhan unik perusahaan Anda.": "Functioning like a main control room, the Settings page is where you can change the rules and adjust how Asset Management works to fit your company's unique needs.",
    "Berikut adalah panduan fungsi dari masing-masing panel pengaturan di bawah ini:": "Below is a functional guide for each settings panel:",
    "Kategori Master Aset:": "Master Asset Categories:",
    "Gunakan panel ini untuk menyeragamkan pengelompokan barang (seperti Elektronik, Kendaraan, dll) agar data lebih rapi dan mudah difilter saat pencarian.": "Use this panel to standardize item groupings (like Electronics, Vehicles, etc.) so data is neater and easier to filter when searching.",
    "Format Penomoran Otomatis:": "Auto-Numbering Format:",
    "Anda bisa menentukan kode unik awalan (seperti AST-2026-XXX) yang akan digenerate otomatis oleh sistem setiap kali ada aset baru yang didaftarkan, agar pendataan tidak berantakan.": "You can define a unique prefix (like AST-2026-XXX) that the system will auto-generate whenever a new asset is registered, preventing messy data.",
    "Notifikasi & Pengingat:": "Notifications & Reminders:",
    "Aktifkan fitur ini agar sistem dapat proaktif mengirimkan email peringatan kepada Anda sebelum masa garansi aset habis atau saat jadwal servis berkala sudah dekat. Tidak perlu lagi mengingat-ingat manual!": "Enable this feature so the system can proactively send email alerts before an asset's warranty expires or when a scheduled service is near. No need to remember manually!",
    "Pengaturan Cetak Label:": "Label Printing Settings:",
    "Sesuaikan ukuran kertas stiker QR Code yang ingin dicetak dan aktifkan opsi untuk menyematkan Logo Perusahaan Anda di dalam stiker tersebut agar aset terlihat lebih profesional.": "Adjust the size of the QR Code sticker paper you want to print and enable the option to embed your Company Logo in the sticker so assets look more professional.",
    "Catatan:": "Note:",
    "Antarmuka (*UI*) Pengaturan ini sudah mencerminkan fitur-fitur penting yang Anda butuhkan.": "This Settings Interface (*UI*) already reflects the essential features you need.",
    "Silakan telusuri panel di bawah untuk melihat gambaran cara kerjanya.": "Please explore the panels below to see how they work.",
    
    "Cetak Label Aset": "Print Asset Label",
    "Pratinjau Cetak Label": "Label Print Preview",
    "Siapkan kertas stiker Anda. Grid menyesuaikan ukuran label.": "Prepare your sticker paper. The grid adjusts to the label size.",
    "Cetak Sekarang": "Print Now",
    "Pilih Tipe Kode:": "Select Code Type:",
    "QR Code": "QR Code",
    "Barcode": "Barcode",
    "Ukuran Cetak:": "Print Size:",
    "Kecil": "Small",
    "Sedang": "Medium",
    "Besar": "Large",
    "Nama Instansi:": "Institution Name:",
    
    "Audit Aset (Scanner)": "Asset Audit (Scanner)",
    "Stock Opname Aset": "Asset Stocktaking",
    "Pindai QR Code untuk memperbarui status fisik aset di lapangan.": "Scan the QR Code to update the physical status of the asset in the field.",
    "Kamera Pemindai": "Scanner Camera",
    "Sedang mencari QR Code...": "Searching for QR Code...",
    "Aset dipindai:": "Asset scanned:",
    "Petunjuk:": "Instructions:",
    "Izinkan akses kamera pada browser Anda.": "Allow camera access in your browser.",
    "Arahkan kamera ke QR Code yang tertempel di fisik aset.": "Point the camera at the QR Code attached to the physical asset.",
    "Sistem akan mendeteksi otomatis dan meminta konfirmasi.": "The system will automatically detect and request confirmation.",
    "Konfirmasi apakah aset masih berwujud fisik (\"Ada\") atau \"Hilang\".": "Confirm whether the asset physically exists (\"Present\") or is \"Missing\".",
    "Aset Ditemukan!": "Asset Found!",
    "Kode Aset:": "Asset Code:",
    "Apakah aset ini ada di lokasi dan kondisinya sesuai?": "Is this asset on location and its condition appropriate?",
    "Ya, Ada (Audit)": "Yes, Present (Audit)",
    "Tidak / Hilang": "No / Missing",
    "Audit Berhasil!": "Audit Successful!",
    "Gagal!": "Failed!",
    "Terjadi kesalahan saat memproses audit.": "An error occurred while processing the audit.",
    
    "1. Tanggal Servis": "1. Service Date",
    "Pastikan tanggal diisi sesuai dengan riwayat aktual kapan aset diperbaiki atau di-maintenance (sesuaikan dengan nota).": "Ensure the date is filled according to the actual history of when the asset was repaired or maintained (match with receipt).",
    "2. Deskripsi Pekerjaan": "2. Job Description",
    "Jelaskan secara ringkas tindakan yang dilakukan teknisi (misal: \"Ganti baterai UPS\" atau \"Tune up dan ganti oli\").": "Briefly explain the actions taken by the technician (e.g., \"Replace UPS battery\" or \"Tune up and oil change\").",
    "3. Biaya & Kondisi Aset": "3. Cost & Asset Condition",
    "Masukkan total biaya pengeluaran. Jangan lupa update status aset (contoh: dari <strong>\"Perlu Perawatan\"</strong> menjadi <strong>\"Baik\"</strong>) setelah selesai diservis.": "Enter the total expenditure. Don't forget to update the asset status (e.g., from <strong>\"Needs Maintenance\"</strong> to <strong>\"Good\"</strong>) after service is complete.",
    "4. Catatan Tambahan": "4. Additional Notes",
    "Gunakan kolom ini untuk mencatat nama teknisi, nama bengkel, atau rekomendasi servis untuk periode berikutnya.": "Use this column to record the technician's name, workshop name, or service recommendations for the next period.",
    "Tuliskan catatan dari teknisi atau rekomendasi perbaikan selanjutnya di sini...": "Write notes from the technician or further repair recommendations here...",
    
    "1. Penanggung Jawab": "1. Person in Charge",
    "Pilih karyawan atau departemen yang akan menggunakan dan bertanggung jawab penuh atas aset ini selanjutnya.": "Select the employee or department that will use and be fully responsible for this asset next.",
    "2. Tanggal Penyerahan": "2. Handover Date",
    "Masukkan tanggal aktual ketika aset secara fisik dipindahtangankan.": "Enter the actual date when the asset is physically handed over.",
    "3. Catatan Mutasi": "3. Mutation Notes",
    "Tuliskan kondisi aset saat diserahkan atau kelengkapan yang menyertai aset (misal: \"Diserahkan beserta charger asli\").": "Write the asset condition when handed over or accessories accompanying the asset (e.g., \"Handed over with original charger\").",
    
    "Aset berhasil didaftarkan.": "Asset registered successfully.",
    "Aset berhasil diperbarui.": "Asset updated successfully.",
    "Aset berhasil dihapus.": "Asset deleted successfully.",
    "Riwayat servis berhasil ditambahkan.": "Service history added successfully.",
    "Riwayat penyerahan berhasil dicatat.": "Handover history recorded successfully."
};

for (const [id, en] of Object.entries(aiTranslations)) {
    translations[id] = en;
}

fs.writeFileSync(langFile, JSON.stringify(translations, null, 4));
console.log(`Extraction complete. Added translations for newly found texts.`);
