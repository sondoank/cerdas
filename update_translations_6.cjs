const fs = require('fs');

const langFile = '/www/wwwroot/aiwhat.in/aiweb/lang/en.json';
let translations = {};
if (fs.existsSync(langFile)) {
    translations = JSON.parse(fs.readFileSync(langFile, 'utf8'));
}

const aiTranslations = {
    "Asset Assignment History (Riwayat Serah Terima Aset).": "Asset Assignment History.",
    "Bagian ini adalah Pusat Pelacakan Distribusi Barang. Fungsi utamanya adalah untuk menjawab satu pertanyaan kritis di perusahaan: \"Barang ini sekarang ada di tangan siapa, sejak kapan, dan untuk keperluan apa?\"": "This section is the Goods Distribution Tracking Center. Its main function is to answer one critical question in the company: \"In whose hands is this item now, since when, and for what purpose?\"",
    "Mari kita bedah secara sangat mendetail setiap kolom dan fungsinya dari kiri ke kanan:": "Let's break down in great detail each column and its function from left to right:",
    "1. Judul Tabel: Asset Assignment History": "1. Table Title: Asset Assignment History",
    "Ini adalah panel histori atau rekam jejak. Sistem ini mencatat setiap perpindahan tangan sebuah aset secara abadi. Tidak peduli sebuah barang sudah berpindah tangan 10 kali dalam setahun, semuanya akan tercatat rapi di sini sehingga Anda tidak akan pernah kehilangan jejak fisik barang tersebut.": "This is a history or track record panel. This system permanently records every change of hands of an asset. Regardless if an item has changed hands 10 times in a year, everything will be neatly recorded here so you will never lose physical track of the item.",
    "2. Kolom \"Asset\" (Nama Barang)": "2. \"Asset\" Column (Item Name)",
    "Menampilkan nama barang inventaris yang sedang atau pernah dipinjamkan.": "Displays the name of the inventory item that is currently or has been loaned.",
    "Contoh di gambar:": "Example in the image:",
    "Laptop ASUS ROG Strix, Printer Epson L3210, Kamera DSLR Sony A7IV.": "ASUS ROG Strix Laptop, Epson L3210 Printer, Sony A7IV DSLR Camera.",
    "Fungsi:": "Function:",
    "Mengidentifikasi secara jelas barang fisik mana yang sedang dibicarakan dalam log (catatan) tersebut.": "Clearly identifies which physical item is being discussed in the log (record).",
    "3. Kolom \"Assigned To\" (Penanggung Jawab / Peminjam)": "3. \"Assigned To\" Column (Person in Charge / Borrower)",
    "Menunjukkan identitas karyawan, tim, atau divisi yang menerima tanggung jawab penuh atas barang tersebut saat serah terima dilakukan.": "Shows the identity of the employee, team, or division receiving full responsibility for the item when the handover is carried out.",
    "Budi Santoso (Tim IT), Siti Rahma (HRD), Agus Pratama (Marketing).": "Budi Santoso (IT Team), Siti Rahma (HRD), Agus Pratama (Marketing).",
    "Jika suatu saat barang tersebut rusak, hilang, atau jadwal servisnya tiba, nama yang tertera di kolom inilah yang akan langsung dihubungi atau dimintai pertanggungjawaban oleh perusahaan.": "If at some point the item is damaged, lost, or its service schedule arrives, the name listed in this column is the one who will be immediately contacted or held accountable by the company.",
    "4. Kolom \"Date Assigned\" (Tanggal Diserahkan)": "4. \"Date Assigned\" Column (Date Assigned)",
    "Mencatat tanggal presisi kapan barang tersebut secara fisik dipindahtangankan (diserahkan) dari admin/gudang kepada karyawan yang bersangkutan.": "Records the precise date when the item is physically transferred (handed over) from the admin/warehouse to the concerned employee.",
    "10 Mei 2026, 01 Jun 2026.": "May 10, 2026, Jun 01, 2026.",
    "Sangat penting untuk menghitung durasi peminjaman dan menjadi bukti otentik kapan tanggung jawab barang beralih ke karyawan tersebut.": "Very important to calculate the loan duration and serves as authentic proof when the responsibility for the item shifted to the employee.",
    "5. Kolom \"Return Date\" (Tanggal Pengembalian / Status)": "5. \"Return Date\" Column (Return Date / Status)",
    "Ini adalah indikator status pelacakan paling penting di tabel ini. Kolom ini bisa berisi dua hal:": "This is the most important tracking status indicator in this table. This column can contain two things:",
    "Indikator Kuning \"In Use\" (Sedang Digunakan):": "Yellow Indicator \"In Use\" (Currently Used):",
    "Jika kolom ini memunculkan badge berwarna kuning bertuliskan \"In Use\", artinya sampai detik ini barang tersebut masih berada di tangan karyawan bersangkutan (belum dikembalikan ke gudang/perusahaan).": "If this column displays a yellow badge reading \"In Use\", it means that up to this second, the item is still in the hands of the concerned employee (not yet returned to the warehouse/company).",
    "Tanggal spesifik (Contoh: 15 Jun 2026):": "Specific date (Example: Jun 15, 2026):",
    "Jika muncul tanggal, artinya barang tersebut sudah resmi dikembalikan pada tanggal tersebut. Peminjaman telah selesai dan tanggung jawab sudah kembali ke perusahaan.": "If a date appears, it means the item was officially returned on that date. The loan is completed and responsibility has returned to the company.",
    "6. Kolom \"Notes\" (Catatan / Keterangan)": "6. \"Notes\" Column (Notes / Remarks)",
    "Merupakan ruang untuk memberikan konteks atau alasan mengapa barang tersebut dipinjamkan atau diserahkan.": "A space to provide context or the reason why the item was loaned or handed over.",
    "\"Serah terima unit baru untuk keperluan render grafis\" (Memberikan alasan yang jelas mengapa tim IT butuh laptop spek tinggi).": "\"Handover of new unit for graphic rendering purposes\" (Provides a clear reason why the IT team needs a high-spec laptop).",
    "\"Peminjaman sementara karena printer divisi rusak\" (Mengindikasikan sifat pinjaman darurat).": "\"Temporary loan due to broken division printer\" (Indicates an emergency loan nature).",
    "Sangat berguna bagi auditor atau manajemen untuk memahami konteks operasional di balik distribusi aset. Catatan ini juga bisa berisi kelengkapan fisik saat diserahkan (misal: \"Diserahkan beserta tas dan charger\").": "Very useful for auditors or management to understand the operational context behind asset distribution. This note can also contain physical completeness when handed over (e.g., \"Handed over along with bag and charger\").",
    "Ringkasan Kehebatan Fitur Ini:": "Summary of This Feature's Greatness:",
    "Tabel ini bertindak sebagai \"CCTV Administratif\". Dengan halaman ini, perusahaan terbebas dari masalah klasik seperti karyawan yang resign namun lupa mengembalikan inventaris (seperti laptop kantor), atau divisi yang saling lempar tanggung jawab ketika ada barang yang mendadak hilang. Semuanya tercatat dengan jejak audit yang jelas!": "This table acts as an \"Administrative CCTV\". With this page, the company is free from classic problems such as resigning employees forgetting to return inventory (like office laptops), or divisions throwing responsibility at each other when an item suddenly goes missing. Everything is recorded with a clear audit trail!"
};

for (const [id, en] of Object.entries(aiTranslations)) {
    translations[id] = en;
}

fs.writeFileSync(langFile, JSON.stringify(translations, null, 4));
console.log(`Extraction complete. Added translations for newly found assignment guide texts.`);
