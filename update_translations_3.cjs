const fs = require('fs');

const langFile = '/www/wwwroot/aiwhat.in/aiweb/lang/en.json';
let translations = {};

if (fs.existsSync(langFile)) {
    translations = JSON.parse(fs.readFileSync(langFile, 'utf8'));
}

const newTranslations = {
    "Kategori Master Aset": "Master Asset Category",
    "Kelola daftar kategori barang (misal: Elektronik, Kendaraan, Mebel) untuk keseragaman data.": "Manage item category list (e.g.: Electronics, Vehicles, Furniture) for data uniformity.",
    "Mebel / Furnitur": "Furniture",
    "Tambah Kategori Baru": "Add New Category",
    "Format Penomoran Otomatis": "Automatic Numbering Format",
    "Tentukan format standar untuk kode aset/barang baru.": "Determine standard format for new asset/item codes.",
    "Prefix (Awalan) Kode": "Code Prefix",
    "Misal: INV- atau AST-": "e.g.: INV- or AST-",
    "Contoh hasil": "Example output",
    "Notifikasi & Pengingat": "Notifications & Reminders",
    "Atur alarm peringatan otomatis dari sistem.": "Set automatic warning alarms from the system.",
    "Peringatan H-7 Garansi Akan Habis": "Warning 7 Days Before Warranty Expires",
    "Peringatan Jadwal Servis Berkala Aset": "Asset Periodic Service Schedule Warning",
    "Format Stiker / Label QR": "Sticker / QR Label Format",
    "Sesuaikan tampilan stiker barcode yang akan dicetak.": "Adjust the appearance of barcode stickers to be printed.",
    "Ukuran Kertas Stiker": "Sticker Paper Size",
    "A4 (Banyak Label)": "A4 (Multiple Labels)",
    "Kertas Thermal (Pencetak Kasir)": "Thermal Paper (Cashier Printer)",
    "Label Standar (50x30mm)": "Standard Label (50x30mm)",
    "Sertakan Nama/Logo Perusahaan di Stiker": "Include Company Name/Logo on Sticker",
    "Fitur penyimpanan pengaturan akan segera diaktifkan!": "Settings save feature will be activated soon!",
    "Simpan Pengaturan": "Save Settings"
};

for (const [key, value] of Object.entries(newTranslations)) {
    if (!translations[key] || translations[key] === key) {
        translations[key] = value;
    }
}

fs.writeFileSync(langFile, JSON.stringify(translations, null, 4), 'utf8');
console.log('Settings translations updated successfully.');
