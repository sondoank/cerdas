<?php
$file = '/www/wwwroot/aiwhat.in/aiweb/lang/en.json';

if (file_exists($file)) {
    $data = json_decode(file_get_contents($file), true);
    if (!is_array($data)) $data = [];
} else {
    $data = [];
}

$newTranslations = [
    // Asset module
    "Total Aset Aktif" => "Total Active Assets",
    "Perlu Perawatan" => "Needs Maintenance",
    "Kondisi Baik" => "Good Condition",
    "Nilai Depresiasi" => "Depreciation Value",
    "Daftarkan Aset" => "Register Asset",
    "Asset & Depreciation System" => "Asset & Depreciation System",
    "Katalog Aset Perusahaan" => "Company Asset Catalog",
    "Tidak ada data aset" => "No asset data",
    "Daftarkan aset tetap bisnis Anda untuk pencatatan nilai dan depresiasi berkala." => "Register your business fixed assets for periodic value and depreciation recording.",

    // Accounting module
    "Sistem Akuntansi Terpadu" => "Integrated Accounting System",
    "Buat Jurnal" => "Create Journal",
    "Total Pemasukan" => "Total Income",
    "Total Pengeluaran" => "Total Expenses",
    "Saldo Berjalan" => "Running Balance",
    "Buku Besar (General Ledger)" => "General Ledger",
    "Data Jurnal Kosong" => "Empty Journal Data",
    "Catat transaksi harian Anda di sini untuk memonitor keuangan bisnis secara real-time." => "Record your daily transactions here to monitor business finances in real-time.",

    // Procurement module
    "Manajemen Pengadaan & Supplier" => "Procurement & Supplier Management",
    "Buat PO Baru" => "Create New PO",
    "Total PO Aktif" => "Total Active POs",
    "Belum Dibayar" => "Unpaid",
    "Diterima" => "Received",
    "Supplier Aktif" => "Active Suppliers",
    "Daftar Purchase Order" => "Purchase Order List",
    "Data PO Kosong" => "Empty PO Data",
    "Mulai buat order pembelian kepada supplier Anda untuk mengisi stok." => "Start creating purchase orders to your suppliers to restock.",

    // Payroll module
    "Sistem Penggajian (Payroll)" => "Payroll System",
    "Jalankan Payroll" => "Run Payroll",
    "Total Gaji (Bulan Ini)" => "Total Salary (This Month)",
    "Pajak & Potongan" => "Taxes & Deductions",
    "Bonus & Tunjangan" => "Bonuses & Allowances",
    "Karyawan Dibayar" => "Paid Employees",
    "Riwayat Penggajian" => "Payroll History",
    "Belum ada riwayat slip gaji" => "No payslip history yet",
    "Jalankan proses payroll untuk menghasilkan slip gaji karyawan secara otomatis." => "Run the payroll process to generate employee payslips automatically.",

    // Production module
    "Manajemen Produksi & Pabrikasi" => "Production & Manufacturing Management",
    "Mulai Batch" => "Start Batch",
    "Sedang Berjalan" => "In Progress",
    "Selesai (Bulan Ini)" => "Completed (This Month)",
    "Produk Gagal/Cacat" => "Failed/Defective Products",
    "Efisiensi Mesin" => "Machine Efficiency",
    "Status Lini Produksi" => "Production Line Status",
    "Belum ada aktivitas produksi" => "No production activity yet",
    "Jadwalkan batch produksi pertama Anda berdasarkan pesanan atau stok gudang." => "Schedule your first production batch based on orders or warehouse stock.",

    // Sidebar Menus (MenuHelpers.php)
    "Toko Pintar" => "Smart Store",
    "POS Kasir" => "POS Cashier",
    "Dashboard Kasir" => "Cashier Dashboard",
    "Loyalty Program" => "Loyalty Program",
    "Kalkulator Pintar" => "Smart Calculator",
    "Kalkulator Pintar (HPP)" => "Smart Calculator (HPP)",
    "Absensi" => "Attendance",
    "Live Feed" => "Live Feed",
    "Jadwal & Shift" => "Schedules & Shifts",
    "Izin & Cuti" => "Leaves",
    "Mesin Absen" => "Attendance Devices",
    "Template Notif" => "Notification Templates",
    "Pengaturan Absensi" => "Attendance Settings",
    "Kelola HRD & Payroll" => "HR & Payroll Management",
    "Dasbor HRD" => "HR Dashboard",
    "Daftar Staf" => "Staff List",
    "Sistem Penggajian" => "Payroll System",
    "Penggajian (Gaji)" => "Payroll",
    "KPI Karyawan" => "Employee KPI",
    "Keuangan & Akuntansi" => "Finance & Accounting",
    "Kas & Keuangan" => "Cash & Finance",
    "Jurnal & Pembukuan" => "Journal & Bookkeeping",
    "Manajemen Aset" => "Asset Management",
    "Gudang & Manufaktur" => "Warehouse & Manufacturing",
    "Inventory (Gudang)" => "Inventory",
    "Procurement" => "Procurement",
    "Production" => "Production",
    "Data Jelajah" => "Data Explorer",
    "Pencarian" => "Search",
    "Bank Data" => "Data Bank",
    "Master Data" => "Master Data",
    "Peta Kanvas" => "Canvas Map",
    "Lead Prospector" => "Lead Prospector"
];

foreach ($newTranslations as $key => $val) {
    if (!isset($data[$key]) || $data[$key] === $key) {
        $data[$key] = $val;
    }
}

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Translations added successfully!\n";
