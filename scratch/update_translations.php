<?php
$file = '/www/wwwroot/aiwhat.in/aiweb/lang/en.json';

// Make sure file exists, otherwise create empty array
if (file_exists($file)) {
    $data = json_decode(file_get_contents($file), true);
    if (!is_array($data)) $data = [];
} else {
    $data = [];
}

$newTranslations = [
    // Accounting
    "Buat Jurnal Baru" => "Create New Journal",
    "Fitur pencatatan jurnal akuntansi otomatis sedang dikembangkan." => "Automatic accounting journal entry feature is under development.",
    "Tutup" => "Close",
    "Accounting" => "Accounting",
    "Sistem Akuntansi Terpadu" => "Integrated Accounting System",
    "Dashboard" => "Dashboard",
    "Buat Jurnal" => "Create Journal",
    "Total Pemasukan" => "Total Income",
    "Total Pengeluaran" => "Total Expenses",
    "Saldo Berjalan" => "Current Balance",
    "Buku Besar (General Ledger)" => "General Ledger",
    "Data Jurnal Kosong" => "Empty Journal Data",
    "Catat transaksi harian Anda di sini untuk memonitor keuangan bisnis secara real-time." => "Record your daily transactions here to monitor your business finances in real-time.",
    
    // Procurement
    "Buat Purchase Order Baru" => "Create New Purchase Order",
    "Fitur ini akan menghubungkan Anda dengan supplier secara otomatis." => "This feature will connect you with suppliers automatically.",
    "Lanjutkan" => "Continue",
    "Batal" => "Cancel",
    "Manajemen Pengadaan" => "Procurement Management",
    "Manajemen Pengadaan & Supplier" => "Procurement & Supplier Management",
    "Procurement" => "Procurement",
    "Buat PO Baru" => "Create New PO",
    "Total PO Aktif" => "Total Active PO",
    "Belum Dibayar" => "Unpaid",
    "Diterima" => "Received",
    "Supplier Aktif" => "Active Suppliers",
    "Daftar Purchase Order" => "Purchase Order List",
    "Data PO Kosong" => "Empty PO Data",
    "Mulai buat order pembelian kepada supplier Anda untuk mengisi stok." => "Start creating purchase orders to your suppliers to restock.",
    
    // Production
    "Mulai Batch Produksi" => "Start Production Batch",
    "Sistem sedang menyiapkan modul resep bahan baku." => "The system is preparing the raw material recipe module.",
    "Manajemen Pabrikasi" => "Manufacturing Management",
    "Manajemen Produksi & Pabrikasi" => "Production & Manufacturing Management",
    "Production" => "Production",
    "Mulai Batch" => "Start Batch",
    "Sedang Berjalan" => "In Progress",
    "Selesai (Bulan Ini)" => "Completed (This Month)",
    "Produk Gagal/Cacat" => "Failed/Defective Products",
    "Efisiensi Mesin" => "Machine Efficiency",
    "Status Lini Produksi" => "Production Line Status",
    "Belum ada aktivitas produksi" => "No production activity yet",
    "Jadwalkan batch produksi pertama Anda berdasarkan pesanan atau stok gudang." => "Schedule your first production batch based on orders or warehouse stock.",
    
    // Payroll
    "Proses Penggajian" => "Process Payroll",
    "Modul kalkulasi pajak dan BPJS sedang disinkronisasi." => "Tax and BPJS calculation module is being synchronized.",
    "Sistem Penggajian" => "Payroll System",
    "Sistem Penggajian (Payroll)" => "Payroll System",
    "Payroll" => "Payroll",
    "Jalankan Payroll" => "Run Payroll",
    "Total Gaji (Bulan Ini)" => "Total Salary (This Month)",
    "Pajak & Potongan" => "Taxes & Deductions",
    "Bonus & Tunjangan" => "Bonuses & Allowances",
    "Karyawan Dibayar" => "Paid Employees",
    "Riwayat Penggajian" => "Payroll History",
    "Belum ada riwayat slip gaji" => "No payslip history yet",
    "Jalankan proses payroll untuk menghasilkan slip gaji karyawan secara otomatis." => "Run the payroll process to generate employee payslips automatically.",
    
    // Asset
    "Registrasi Aset Baru" => "Register New Asset",
    "Sistem barcode dan QR tracking sedang diintegrasikan." => "Barcode and QR tracking system is being integrated.",
    "Manajemen Aset" => "Asset Management",
    "Sistem Manajemen Aset" => "Asset Management System",
    "Asset" => "Asset",
    "Tambah Aset" => "Add Asset",
    "Total Nilai Aset" => "Total Asset Value",
    "Dalam Perbaikan" => "Under Repair",
    "Dipinjam Karyawan" => "Borrowed by Employees",
    "Aset Menganggur" => "Idle Assets",
    "Katalog Aset Perusahaan" => "Company Asset Catalog",
    "Tidak ada data aset" => "No asset data",
    "Mulai inventarisasi laptop, kendaraan, dan mesin perusahaan Anda di sini." => "Start inventorying your company's laptops, vehicles, and machines here."
];

foreach ($newTranslations as $key => $val) {
    if (!isset($data[$key])) {
        $data[$key] = $val;
    }
}

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "Translations added successfully!\n";
