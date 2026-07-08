const fs = require('fs');

const langFile = '/www/wwwroot/aiwhat.in/aiweb/lang/en.json';
let translations = {};
if (fs.existsSync(langFile)) {
    translations = JSON.parse(fs.readFileSync(langFile, 'utf8'));
}

const aiTranslations = {
    "Pusat Data Aset (Master Aset).": "Asset Data Center (Master Asset).",
    "Halaman ini adalah inti dari seluruh sistem Manajemen Aset Anda, di mana Anda bisa melihat, melacak, dan mengelola seluruh barang inventaris perusahaan.": "This page is the core of your entire Asset Management system, where you can view, track, and manage all company inventory items.",
    "Mari kita bedah secara sangat mendetail, bagian per bagian, dari atas hingga ke bawah:": "Let's break it down in extreme detail, section by section, from top to bottom:",
    "1. Navigasi Utama (Menu & Tab)": "1. Main Navigation (Menu & Tab)",
    "Sidebar Kiri (Menu Manajemen Aset):": "Left Sidebar (Asset Management Menu):",
    "Menampilkan menu navigasi cepat ke bagian lain seperti Dashboard (ringkasan statistik), Master Aset (halaman saat ini), Serah Terima (mencatat peminjaman/mutasi), Perawatan (mencatat servis/perbaikan), Audit Aset (stock opname dengan QR), dan Pengaturan.": "Displays a quick navigation menu to other sections like Dashboard (statistical summary), Master Asset (current page), Handover (recording borrowing/mutation), Maintenance (recording service/repair), Asset Audit (stocktaking with QR), and Settings.",
    "Tab Atas (Dashboard, Data Aset, Serah Terima, dsb.):": "Top Tab (Dashboard, Asset Data, Handover, etc.):",
    "Ini adalah sistem tab untuk berpindah halaman dengan cepat tanpa harus me-load ulang seluruh antarmuka. Saat ini, tab \"Data Aset\" sedang aktif (berwarna biru).": "This is a tab system to switch pages quickly without having to reload the entire interface. Currently, the \"Asset Data\" tab is active (colored blue).",
    "2. Area Aksi Utama (Tombol Kanan Atas)": "2. Main Action Area (Top Right Buttons)",
    "Di sebelah kanan judul \"Company Asset List\", terdapat 4 tombol krusial:": "To the right of the \"Company Asset List\" title, there are 4 crucial buttons:",
    "Register Asset (Tombol Biru):": "Register Asset (Blue Button):",
    "Digunakan untuk mendaftarkan barang baru ke dalam sistem. Saat diklik, ini akan memunculkan formulir pendaftaran aset (yang juga dilengkapi fitur AI Auto-Fill untuk mengisi formulir otomatis dari foto nota).": "Used to register new items into the system. When clicked, it will bring up an asset registration form (which is also equipped with an AI Auto-Fill feature to automatically fill out the form from a receipt photo).",
    "Print Label (Tombol Putih):": "Print Label (White Button):",
    "Digunakan untuk mencetak stiker QR Code atau Barcode. Anda bisa mencentang kotak kecil (checkbox) di sebelah kiri nama aset pada tabel, lalu menekan tombol ini untuk mencetak label secara massal.": "Used to print QR Code or Barcode stickers. You can check the small box (checkbox) to the left of the asset name in the table, then press this button to print labels en masse.",
    "Excel (Tombol Hijau) & PDF (Tombol Merah):": "Excel (Green Button) & PDF (Red Button):",
    "Berfungsi untuk mengunduh (export) seluruh daftar aset yang sedang ditampilkan di tabel ke dalam format laporan Microsoft Excel atau dokumen PDF.": "Serves to download (export) the entire list of assets currently displayed in the table into a Microsoft Excel report format or PDF document.",
    "3. Area Filter & Pencarian (Baris Pencarian)": "3. Filter & Search Area (Search Bar)",
    "Di atas tabel, terdapat alat untuk menyaring jutaan data agar lebih mudah ditemukan:": "Above the table, there are tools to filter millions of data to make them easier to find:",
    "Dropdown \"10 Rows\":": "Dropdown \"10 Rows\":",
    "Mengatur seberapa banyak jumlah aset yang ingin ditampilkan dalam satu halaman (10 baris, 25 baris, 50 baris, dsb).": "Sets how many assets you want to display on one page (10 rows, 25 rows, 50 rows, etc.).",
    "Filter \"All Categories\" & \"All Conditions\":": "Filter \"All Categories\" & \"All Conditions\":",
    "Memungkinkan Anda menampilkan aset berdasarkan kategori tertentu saja (misal: hanya tampilkan \"Elektronik\") atau berdasarkan kondisi fisiknya (misal: hanya tampilkan yang \"Rusak\").": "Allows you to display assets based only on certain categories (e.g., only show \"Electronics\") or based on physical condition (e.g., only show those that are \"Broken\").",
    "Search asset name / code...:": "Search asset name / code...:",
    "Kolom pencarian pintar. Anda bisa mengetikkan nama barang (misal: \"Kamera\") atau kode uniknya (misal: \"AST-...\") untuk mencari barang secara instan.": "Smart search column. You can type the item name (e.g., \"Camera\") or its unique code (e.g., \"AST-...\") to instantly search for items.",
    "4. Tabel Data Inventaris (Kolom Tabel)": "4. Inventory Data Table (Table Columns)",
    "Ini adalah inti dari halaman ini. Setiap kolom memiliki fungsi pelacakan yang spesifik:": "This is the core of this page. Each column has a specific tracking function:",
    "Kotak Centang (Checkbox):": "Checkbox:",
    "Di sisi paling kiri, digunakan untuk memilih beberapa aset sekaligus (biasanya untuk aksi hapus massal atau cetak label massal).": "On the far left, used to select multiple assets at once (usually for mass delete or mass label printing actions).",
    "CODE (Kode Aset):": "CODE (Asset Code):",
    "Kode unik identitas barang (seperti plat nomor kendaraan). Kode ini di-generate otomatis oleh sistem (contoh: AST-1783187258-350).": "Unique identity code of the item (like a vehicle license plate). This code is auto-generated by the system (example: AST-1783187258-350).",
    "ASSET NAME (Nama Aset):": "ASSET NAME:",
    "Nama barang yang didaftarkan (contoh: Komputer Server Backoffice). Jika nama ini diklik, biasanya akan mengarahkan Anda ke halaman Detail Profil Aset.": "Name of the registered item (example: Backoffice Server Computer). If this name is clicked, it will usually direct you to the Asset Profile Details page.",
    "CATEGORY (Kategori):": "CATEGORY:",
    "Kelompok barang (Elektronik, Furnitur, Mesin, dsb).": "Item grouping (Electronics, Furniture, Machinery, etc.).",
    "PURCHASE DATE (Tanggal Beli):": "PURCHASE DATE:",
    "Tanggal kapan perusahaan membeli barang tersebut. Ini menjadi titik awal sistem menghitung umur dan penyusutan barang.": "The date when the company purchased the item. This becomes the starting point for the system to calculate the age and depreciation of the item.",
    "PURCHASE PRICE (Harga Beli):": "PURCHASE PRICE:",
    "Harga asli barang saat pertama kali dibeli (contoh: Rp 12.000.000).": "Original price of the item when first purchased (example: Rp 12,000,000).",
    "CURRENT EST. VALUE (Estimasi Nilai Terkini):": "CURRENT EST. VALUE:",
    "Ini adalah fitur AI paling canggih di tabel ini. Angka ini berwarna hijau dan berubah secara otomatis setiap bulan. Sistem menghitung depresiasi (penyusutan) nilai barang berdasarkan harga beli, nilai sisa (residu), dan umur pakainya. Jadi, Anda tahu persis berapa nilai real aset Anda detik ini.": "This is the most advanced AI feature in this table. This number is colored green and changes automatically every month. The system calculates the depreciation of the item's value based on purchase price, salvage value, and lifespan. So, you know exactly how much your real asset value is this exact second.",
    "CONDITION (Kondisi Fisik):": "CONDITION (Physical Condition):",
    "Menampilkan status fisik barang dengan indikator warna. Hijau (Baik) berarti aman digunakan, Kuning (Perlu Perbaikan) berarti barang sedang bermasalah.": "Displays the physical status of the item with color indicators. Green (Good) means safe to use, Yellow (Needs Repair) means the item is currently problematic.",
    "WARRANTY STATUS (Status Garansi):": "WARRANTY STATUS:",
    "Menunjukkan apakah barang masih dalam masa klaim garansi (Aktif) atau sudah habis (Expired).": "Indicates whether the item is still within the warranty claim period (Active) or has run out (Expired).",
    "AUDIT STATUS (Status Audit):": "AUDIT STATUS:",
    "Menunjukkan apakah barang ini pernah dicek fisiknya ke lapangan menggunakan fitur Scanner (Stock Opname). Jika belum pernah dipindai, statusnya \"Not Audited\".": "Indicates whether this item has ever been physically checked in the field using the Scanner (Stocktaking) feature. If never scanned, the status is \"Not Audited\".",
    "Ikon Aksi (Orang & Roda Gigi di paling kanan):": "Action Icons (Person & Gear on the far right):",
    "Tombol aksi cepat. Jika diklik, akan muncul menu dropdown untuk mengedit data aset, mencatat penyerahan/mutasi ke karyawan, atau melihat detailnya.": "Quick action buttons. When clicked, a dropdown menu will appear to edit asset data, record handovers/mutations to employees, or view details.",
    "Ringkasan Fungsi:": "Function Summary:",
    "Halaman ini dirancang untuk memberikan Visibilitas 360 Derajat terhadap harta perusahaan Anda. Anda tidak perlu lagi menebak-nebak berapa nilai kekayaan perusahaan saat ini atau di mana barang tersebut berada, karena semuanya terpampang nyata dan dikalkulasi secara real-time oleh sistem!": "This page is designed to provide 360 Degree Visibility into your company's wealth. You no longer need to guess the current value of the company's wealth or where the items are located, because everything is clearly displayed and calculated in real-time by the system!"
};

for (const [id, en] of Object.entries(aiTranslations)) {
    translations[id] = en;
}

fs.writeFileSync(langFile, JSON.stringify(translations, null, 4));
console.log(`Extraction complete. Added translations for newly found texts.`);
