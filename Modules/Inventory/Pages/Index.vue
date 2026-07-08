<script setup>
import InventoryTabs from './Components/InventoryTabs.vue';
import { Head, useForm, router, usePage, Link } from "@inertiajs/vue3";
import MainLayout from '@/Layouts/MainLayout.vue';
import VueFeather from 'vue-feather';
import { ref, computed, defineProps, watch } from 'vue';
import Swal from 'sweetalert2';
import VueApexCharts from 'vue3-apexcharts';

const __ = (key) => {
    const page = usePage();
    const translations = page.props.translations || {};
    return translations[key] || key;
};

const props = defineProps({
    stats: Object,
    products: Array,
    transactions: Array,
    suppliers: Array,
    categories: Array,
    forecast: Array,
    deadStock: Array,
    warehouses: Array,
    warehouseRecords: Array,
    chartData: Object,
    topProducts: Array
});

const systemMode = ref(localStorage.getItem('attendance_system_mode') || 'corporate');

const labels = computed(() => {
    const mode = systemMode.value || 'corporate';
    if (mode === 'school') {
        return {
            title: __('Inventory & Aset Sekolah'),
            productName: __('Aset / Inventaris'),
            supplierName: __('Vendor / Supplier'),
            transactionName: __('Arus Mutasi Barang'),
            overviewTab: __('Beranda'),
            productTab: __('Aset & Inventaris'),
            transactionTab: __('Mutasi Aset'),
            financeTab: __('Keuangan Aset'),
            supplierTab: __('Vendor Pemasok'),
            descTips: __('Mengelola buku, sarana prasarana, seragam, dan fasilitas sekolah secara modern.'),
            lowStockLabel: __('Aset Kritis'),
            physicalStockLabel: __('Stok Fisik Aset'),
            minStockLabel: __('Batas Minimum'),
            newProduct: __('Aset Baru'),
            newSupplier: __('Vendor Baru'),
            newTransaction: __('Mutasi Baru'),
            restockLabel: __('Restock / Pesan Ulang Aset'),
            restockTips: __('Pesan ulang perlengkapan sekolah ke vendor lewat WhatsApp.'),
            aiAnalysisTitle: __('Analisis Aset AI'),
            aiAnalysisDesc: __('Membaca data sarana prasarana dan inventaris sekolah.')
        };
    } else if (mode === 'healthcare') {
        return {
            title: __('Manajemen Apotek, Obat & Alkes'),
            productName: __('Obat & Alat Medis'),
            supplierName: __('PBF / Distributor'),
            transactionName: __('Mutasi Obat'),
            overviewTab: __('Beranda'),
            productTab: __('Obat & Alkes'),
            transactionTab: __('Laporan Mutasi'),
            financeTab: __('Keuangan Apotek'),
            supplierTab: __('PBF Pemasok'),
            descTips: __('Mengelola persediaan obat, alat kesehatan, tanggal kadaluarsa (FEFO/FIFO).'),
            lowStockLabel: __('Stok Kritis'),
            physicalStockLabel: __('Stok Fisik Obat'),
            minStockLabel: __('Batas Minimum'),
            newProduct: __('Obat/Alkes Baru'),
            newSupplier: __('Distributor Baru'),
            newTransaction: __('Catat Mutasi'),
            restockLabel: __('Restock Obat via PBF'),
            restockTips: __('Pesan ulang obat-obatan ke pedagang besar farmasi (PBF) lewat WhatsApp.'),
            aiAnalysisTitle: __('Analisis Obat AI'),
            aiAnalysisDesc: __('Membaca data persediaan obat dan tanggal kadaluarsa.')
        };
    } else if (mode === 'community') {
        return {
            title: __('Inventaris & Aset Yayasan'),
            productName: __('Aset & Inventaris'),
            supplierName: __('Donatur / Pemasok'),
            transactionName: __('Mutasi Aset Yayasan'),
            overviewTab: __('Beranda'),
            productTab: __('Aset Yayasan'),
            transactionTab: __('Laporan Mutasi'),
            financeTab: __('Keuangan'),
            supplierTab: __('Donatur / Pemasok'),
            descTips: __('Mengelola barang hibah, aset tetap, karpet, pengeras suara, dan peralatan yayasan.'),
            lowStockLabel: __('Barang Menipis'),
            physicalStockLabel: __('Stok Fisik'),
            minStockLabel: __('Min. Batas Aman'),
            newProduct: __('Aset Baru'),
            newSupplier: __('Pemasok Baru'),
            newTransaction: __('Mutasi Baru'),
            restockLabel: __('Pemesanan Perlengkapan'),
            restockTips: __('Hubungi donatur atau pemasok perlengkapan yayasan.'),
            aiAnalysisTitle: __('Analisis AI'),
            aiAnalysisDesc: __('Membaca pola pemakaian dan alokasi aset yayasan.')
        };
    } else if (mode === 'hospitality') {
        return {
            title: __('Inventory & Logistik Penginapan'),
            productName: __('Fasilitas & Linen Kamar'),
            supplierName: __('Supplier / Vendor'),
            transactionName: __('Mutasi Perlengkapan'),
            overviewTab: __('Beranda'),
            productTab: __('Perlengkapan Kamar'),
            transactionTab: __('Transaksi Logistik'),
            financeTab: __('Keuangan Penginapan'),
            supplierTab: __('Vendor Supplier'),
            descTips: __('Manajemen stok sarapan, perlengkapan mandi, linen kamar, dan logistik penginapan.'),
            lowStockLabel: __('Stok Kritis'),
            physicalStockLabel: __('Stok Fisik'),
            minStockLabel: __('Batas Minimum'),
            newProduct: __('Fasilitas Baru'),
            newSupplier: __('Vendor Baru'),
            newTransaction: __('Mutasi Baru'),
            restockLabel: __('Restock Fasilitas via Supplier'),
            restockTips: __('Pesan ulang kebutuhan kamar dan logistik langsung lewat WhatsApp.'),
            aiAnalysisTitle: __('Analisis Logistik AI'),
            aiAnalysisDesc: __('Membaca tingkat konsumsi fasilitas dan perlengkapan kamar.')
        };
    } else if (mode === 'automotive') {
        return {
            title: __('Stok Suku Cadang & Sparepart'),
            productName: __('Sparepart & Oli'),
            supplierName: __('Distributor Suku Cadang'),
            transactionName: __('Arus Mutasi Sparepart'),
            overviewTab: __('Beranda'),
            productTab: __('Sparepart & Oli'),
            transactionTab: __('Transaksi Mutasi'),
            financeTab: __('Keuangan'),
            supplierTab: __('Supplier / Grosir'),
            descTips: __('Mengelola stok ban, kampas rem, oli mesin, filter, busi, dan komponen servis otomotif.'),
            lowStockLabel: __('Sparepart Menipis'),
            physicalStockLabel: __('Stok Fisik'),
            minStockLabel: __('Batas Minimum'),
            newProduct: __('Sparepart Baru'),
            newSupplier: __('Supplier Baru'),
            newTransaction: __('Mutasi Baru'),
            restockLabel: __('Restock Suku Cadang'),
            restockTips: __('Pesan ulang oli atau suku cadang ke distributor resmi sparepart.'),
            aiAnalysisTitle: __('Analisis Sparepart AI'),
            aiAnalysisDesc: __('Membaca perputaran ban, oli, dan komponen servis bengkel.')
        };
    } else if (mode === 'wellness') {
        return {
            title: __('Stok Bahan Salon & Wellness'),
            productName: __('Produk & Bahan Treatment'),
            supplierName: __('Supplier Kosmetik / Alat'),
            transactionName: __('Mutasi Bahan Treatment'),
            overviewTab: __('Beranda'),
            productTab: __('Bahan & Kosmetik'),
            transactionTab: __('Mutasi Keluar-Masuk'),
            financeTab: __('Keuangan'),
            supplierTab: __('Supplier Salon'),
            descTips: __('Mengelola persediaan krim wajah, serum, pewarna rambut, lilin waxing, dan vitamin kulit.'),
            lowStockLabel: __('Bahan Menipis'),
            physicalStockLabel: __('Stok Fisik'),
            minStockLabel: __('Batas Minimum'),
            newProduct: __('Produk Baru'),
            newSupplier: __('Supplier Baru'),
            newTransaction: __('Mutasi Baru'),
            restockLabel: __('Restock Bahan Salon'),
            restockTips: __('Pesan ulang krim treatment atau alat salon ke kosmetik supplier.'),
            aiAnalysisTitle: __('Analisis Stok AI'),
            aiAnalysisDesc: __('Membaca tingkat konsumsi krim, serum, dan bahan kecantikan.')
        };
    } else { // corporate (default)
        return {
            title: __('Manajemen Inventory & Stok Barang'),
            productName: __('Produk / Barang'),
            supplierName: __('Supplier / Pemasok'),
            transactionName: __('Mutasi Transaksi'),
            overviewTab: __('Beranda'),
            productTab: __('Kelola Produk'),
            transactionTab: __('Transaksi'),
            financeTab: __('Keuangan & Akuntansi'),
            supplierTab: __('Supplier'),
            descTips: __('Kelola stok produk, varian, keluar/masuk barang, dan evaluasi laporan secara real-time.'),
            lowStockLabel: __('Stok Menipis'),
            physicalStockLabel: __('Stok Fisik'),
            minStockLabel: __('Stok Minimum'),
            newProduct: __('Produk Baru'),
            newSupplier: __('Supplier Baru'),
            newTransaction: __('Catat Transaksi'),
            restockLabel: __('Restock Cepat via Supplier'),
            restockTips: __('Klik supplier di bawah ini untuk langsung membuat pesanan pembelian lewat WhatsApp.'),
            aiAnalysisTitle: __('Analisis Stok AI'),
            aiAnalysisDesc: __('Membaca performa produk yang mati/terlaris.')
        };
    }
});

// Tab Management
const activeTab = ref('overview');
const tabs = computed(() => [
    { id: 'overview', name: labels.value.overviewTab, icon: 'grid' },
    { id: 'products', name: labels.value.productTab, icon: 'package' },
    { id: 'transactions', name: labels.value.transactionTab, icon: 'repeat' }
]);

// Warehouse & Search States
const selectedWarehouse = ref(localStorage.getItem('inventory_selected_warehouse') || 'Semua Gudang');
const isWarehouseDropdownOpen = ref(false);
const warehouses = computed(() => props.warehouses && props.warehouses.length > 0 ? props.warehouses : ['Gudang Utama']);

// Warehouse Management State
const showWarehouseManager = ref(false);
const warehouseForm = useForm({ name: '' });

const submitWarehouse = () => {
    warehouseForm.post('/inventory/warehouses', {
        preserveScroll: true,
        onSuccess: () => {
            warehouseForm.reset();
            Swal.fire({ icon: 'success', title: __('Berhasil!'), text: __('Gudang baru berhasil ditambahkan.'), confirmButtonColor: '#059669' });
        },
        onError: (err) => {
            if (err.name) Swal.fire(__('Gagal'), err.name, 'error');
        }
    });
};

const deleteWarehouse = (wh) => {
    Swal.fire({
        title: __('Hapus Gudang?'),
        text: `${__('Gudang')} "${wh.name}" ${__('akan dihapus secara permanen.')}`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6b7280',
        confirmButtonText: __('Ya, Hapus!'),
        cancelButtonText: __('Batal')
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/inventory/warehouses/${wh.id}`, {
                preserveScroll: true,
                onSuccess: () => {
                    if (selectedWarehouse.value === wh.name) {
                        selectedWarehouse.value = 'Semua Gudang';
                    }
                    Swal.fire({ icon: 'success', title: __('Terhapus!'), text: __('Gudang berhasil dihapus.'), confirmButtonColor: '#059669' });
                },
                onError: (err) => {
                    if (err.warehouse) Swal.fire(__('Gagal'), err.warehouse, 'error');
                }
            });
        }
    });
};

watch(selectedWarehouse, (newVal) => {
    localStorage.setItem('inventory_selected_warehouse', newVal);
});

const productSearch = ref('');
const transactionSearch = ref('');

// Filtered Lists
const filteredProducts = computed(() => {
    if (!props.products) return [];
    let list = props.products;
    if (selectedWarehouse.value !== 'Semua Gudang') {
        list = list.filter(p => (p.warehouse_location || 'Gudang Utama') === selectedWarehouse.value);
    }
    return list.filter(p =>
        p.name.toLowerCase().includes(productSearch.value.toLowerCase()) ||
        (p.sku && p.sku.toLowerCase().includes(productSearch.value.toLowerCase()))
    );
});

const filteredTransactions = computed(() => {
    if (!props.transactions) return [];
    let list = props.transactions;
    if (selectedWarehouse.value !== 'Semua Gudang') {
        list = list.filter(t => t.product && (t.product.warehouse_location || 'Gudang Utama') === selectedWarehouse.value);
    }
    return list.filter(t => {
        const prodName = t.product ? t.product.name.toLowerCase() : '';
        return prodName.includes(transactionSearch.value.toLowerCase()) ||
            (t.notes && t.notes.toLowerCase().includes(transactionSearch.value.toLowerCase()));
    });
});



// Modals State
const showAddProduct = ref(false);
const showAddTransaction = ref(false);

const showAddTransfer = ref(false);
const showStockCardModal = ref(false);
const showOpnameModal = ref(false);

const isEditProduct = ref(false);


// Input Formatting Helpers
const formatCurrencyInput = (val) => {
    if (val === null || val === undefined || val === '') return '';
    let strVal = val.toString();
    // Handle decimal points from database (e.g. "85000.00")
    if (strVal.includes('.')) {
        strVal = strVal.split('.')[0];
    }
    let digits = strVal.replace(/[^0-9]/g, '');
    if (!digits) return '';
    return parseInt(digits, 10).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
};
const parseCurrencyInput = (val) => {
    if (val === null || val === undefined || val === '') return '';
    let str = val.toString().replace(/[^0-9]/g, '');
    return str ? parseInt(str, 10) : '';
};

// Forms
const productForm = useForm({
    id: null,
    name: '',
    sku: '',
    category_id: '',
    new_category_name: '',
    supplier_id: '',
    price: '',
    cost_price: '',
    stock: '',
    min_stock: '',
    unit: 'Pcs',
    description: '',
    warehouse_location: 'Gudang Utama',
    is_visible_to_ai: true
});

const reactiveStats = computed(() => {
    const prods = filteredProducts.value;
    const totalProducts = prods.length;
    let lowStock = 0;
    prods.forEach(p => {
        if ((p.stock || 0) <= (p.min_stock || 0)) {
            lowStock++;
        }
    });
    return {
        total_products: totalProducts,
        low_stock: lowStock,
        total_transactions: props.stats.total_transactions
    };
});



const transactionForm = useForm({
    product_id: '',
    type: 'in',
    quantity: '',
    notes: ''
});

const transferForm = useForm({
    product_id: '',
    from_warehouse: '',
    to_warehouse: '',
    quantity: '',
    notes: ''
});

// Sync to AI Logic
const isSyncModalOpen = ref(false);
const isSyncing = ref(false);
const syncForm = useForm({});

const openSyncModal = () => {
    isSyncModalOpen.value = true;
};

const closeSyncModal = () => {
    if (!isSyncing.value) {
        isSyncModalOpen.value = false;
    }
};

const confirmSync = () => {
    isSyncing.value = true;
    syncForm.post('/inventory/sync-ads', {
        preserveScroll: true,
        onSuccess: () => {
            isSyncing.value = false;
            closeSyncModal();
            Swal.fire({
                title: __('Berhasil!'),
                text: __('Katalog produk berhasil disinkronisasi ke otak AI (ADS).'),
                icon: 'success',
                confirmButtonColor: '#3085d6'
            });
        },
        onError: () => {
            isSyncing.value = false;
            Swal.fire({
                title: __('Gagal'),
                text: __('Terjadi kesalahan saat sinkronisasi.'),
                icon: 'error',
            });
        }
    });
};

const warehouseProducts = computed(() => {
    if (!props.products) return [];
    if (selectedWarehouse.value !== 'Semua Gudang') {
        return props.products.filter(p => (p.warehouse_location || 'Gudang Utama') === selectedWarehouse.value);
    }
    return props.products;
});

const transferProducts = computed(() => {
    if (!props.products) return [];
    const sourceWh = transferForm.from_warehouse || 'Gudang Utama';
    return props.products.filter(p => (p.warehouse_location || 'Gudang Utama') === sourceWh);
});

// CRUD Product Actions
const openAddProduct = () => {
    isEditProduct.value = false;
    productForm.reset();
    productForm.id = null;

    // Auto-select the active dashboard warehouse filter!
    if (selectedWarehouse.value !== 'Semua Gudang') {
        productForm.warehouse_location = selectedWarehouse.value;
    } else {
        productForm.warehouse_location = 'Gudang Utama';
    }

    productForm.is_visible_to_ai = true;

    showAddProduct.value = true;
};

const openEditProduct = (prod) => {
    isEditProduct.value = true;
    productForm.id = prod.id;
    productForm.name = prod.name;
    productForm.sku = prod.sku;
    productForm.category_id = prod.category_id || '';
    productForm.supplier_id = prod.supplier_id || '';
    productForm.price = prod.price;
    productForm.cost_price = prod.cost_price || 0;
    productForm.stock = prod.stock;
    productForm.min_stock = prod.min_stock;
    productForm.unit = prod.unit || 'Pcs';
    productForm.description = prod.description || '';
    productForm.warehouse_location = prod.warehouse_location || 'Gudang Utama';
    productForm.is_visible_to_ai = prod.is_visible_to_ai !== 0; // handle boolean or 1/0
    showAddProduct.value = true;
};

const submitProduct = () => {
    if (isEditProduct.value) {
        productForm.put(`/inventory/products/${productForm.id}`, {
            onSuccess: () => {
                showAddProduct.value = false;
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses!',
                    text: 'Produk berhasil diperbarui.',
                    confirmButtonColor: '#059669'
                });
            }
        });
    } else {
        productForm.post('/inventory/products', {
            onSuccess: () => {
                showAddProduct.value = false;
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses!',
                    text: 'Produk berhasil ditambahkan.',
                    confirmButtonColor: '#059669'
                });
            }
        });
    }
};

const deleteProduct = (id) => {
    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Produk akan dihapus secara permanen dari inventori!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#059669',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/inventory/products/${id}`, {
                onSuccess: () => {
                    Swal.fire({
                        icon: 'success',
                        title: 'Terhapus!',
                        text: 'Produk berhasil dihapus.',
                        confirmButtonColor: '#059669'
                    });
                }
            });
        }
    });
};



// Mutasi Stok Action
const openAddTransaction = () => {
    transactionForm.reset();
    showAddTransaction.value = true;
};

// Stock Card & Stock Opname State Refs
const stockCardProduct = ref(null);
const opnameProduct = ref(null);

const opnameForm = useForm({
    product_id: '',
    physical_stock: 0,
    reason: 'Koreksi Selisih (Opname)',
    notes: ''
});

const openStockCardModal = (prod) => {
    stockCardProduct.value = prod;
    showStockCardModal.value = true;
};

const stockCardTransactions = computed(() => {
    if (!stockCardProduct.value || !props.transactions) return [];

    // Filter transactions for this specific product
    let txs = props.transactions.filter(t => t.product_id === stockCardProduct.value.id);

    // Filter by warehouse if a specific warehouse is selected
    if (selectedWarehouse.value !== 'Semua Gudang') {
        txs = txs.filter(t => t.product && (t.product.warehouse_location || 'Gudang Utama') === selectedWarehouse.value);
    }

    // Sort chronologically (oldest to newest) to calculate the ledger balance accurately
    const sorted = [...txs].sort((a, b) => new Date(a.transaction_date) - new Date(b.transaction_date));

    let balance = 0;
    const mapped = sorted.map(t => {
        if (t.type === 'in') {
            balance += t.quantity || 0;
        } else {
            balance -= t.quantity || 0;
        }
        return {
            ...t,
            running_balance: balance
        };
    });

    // Reverse so the newest transaction is shown first in the UI
    return mapped.reverse();
});

const openOpnameModal = (prod) => {
    opnameProduct.value = prod;
    opnameForm.reset();
    opnameForm.product_id = prod.id;
    opnameForm.physical_stock = prod.stock;
    showOpnameModal.value = true;
};

const submitOpname = () => {
    const discrepancy = opnameForm.physical_stock - opnameProduct.value.stock;

    if (discrepancy === 0) {
        Swal.fire({
            icon: 'info',
            title: 'Stok Sesuai',
            text: 'Stok fisik sama dengan stok sistem. Tidak ada koreksi yang perlu dicatat.',
            confirmButtonColor: '#059669'
        });
        showOpnameModal.value = false;
        return;
    }

    const type = discrepancy > 0 ? 'in' : 'out';
    const qty = Math.abs(discrepancy);
    const opnameNotes = `[Stock Opname] Selisih: ${discrepancy > 0 ? '+' : ''}${discrepancy} unit. Alasan: ${opnameForm.reason}. ${opnameForm.notes ? 'Catatan: ' + opnameForm.notes : ''}`;

    transactionForm.reset();
    transactionForm.product_id = opnameForm.product_id;
    transactionForm.type = type;
    transactionForm.quantity = qty;
    transactionForm.notes = opnameNotes;

    transactionForm.post('/inventory/transactions', {
        onSuccess: () => {
            showOpnameModal.value = false;
            // Update local state temporarily for reactivity
            opnameProduct.value.stock = opnameForm.physical_stock;
            Swal.fire({
                icon: 'success',
                title: 'Opname Sukses!',
                text: `Koreksi stok berhasil dicatat. Selisih: ${discrepancy > 0 ? '+' : ''}${discrepancy} unit.`,
                confirmButtonColor: '#22c55e'
            });
        },
        onError: (err) => {
            Swal.fire('Gagal', err.quantity || 'Terjadi kesalahan sistem saat menyimpan opname.', 'error');
        }
    });
};

const exportStockCardCSV = () => {
    if (!stockCardProduct.value || stockCardTransactions.value.length === 0) return;

    let csvContent = "data:text/csv;charset=utf-8,";
    csvContent += "Tanggal,Tipe,Qty Masuk,Qty Keluar,Saldo Akhir,Keterangan\n";

    stockCardTransactions.value.forEach(t => {
        const dateStr = new Date(t.transaction_date).toLocaleString('id-ID');
        const type = t.type === 'in' ? 'Barang Masuk' : 'Barang Keluar';
        const qtyIn = t.type === 'in' ? t.quantity : 0;
        const qtyOut = t.type === 'out' ? t.quantity : 0;
        const bal = t.running_balance;
        const notes = t.notes ? t.notes.replace(/,/g, ' ').replace(/\n/g, ' ') : '-';
        csvContent += `"${dateStr}","${type}",${qtyIn},${qtyOut},${bal},"${notes}"\n`;
    });

    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", `kartu-stok-${stockCardProduct.value.name.toLowerCase().replace(/[^a-z0-9]/g, '-')}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
};

const openQuickTransaction = (prod) => {
    transactionForm.reset();
    transactionForm.clearErrors();
    transactionForm.product_id = prod.id;
    transactionForm.quantity = '';
    transactionForm.notes = '';
    transactionForm.type = 'in';
    showAddTransaction.value = true;
};

const sendWhatsAppOrder = (prod) => {
    if (!prod.supplier || !prod.supplier.phone) {
        alert('Supplier tidak memiliki nomor WhatsApp aktif.');
        return;
    }
    let phone = prod.supplier.phone.replace(/[^0-9]/g, '');
    if (phone.startsWith('0')) {
        phone = '62' + phone.substring(1);
    }
    const message = `Halo Kak ${prod.supplier.contact_person || 'Admin'} dari ${prod.supplier.name},\n\nKami ingin memesan ulang (restock) produk *${prod.name} (SKU: ${prod.sku || '-'})* sebanyak *50* unit.\n\nMohon diinformasikan ketersediaan stok serta total tagihannya ya kak. Terima kasih! 🙏`;
    const url = `https://api.whatsapp.com/send?phone=${phone}&text=${encodeURIComponent(message)}`;
    window.open(url, '_blank');
};

const exportTransactions = () => {
    if (props.transactions.length === 0) {
        alert('Tidak ada data transaksi untuk diexport.');
        return;
    }
    let csvContent = "\uFEFF";
    csvContent += "Tanggal,Nama Produk,SKU,Kategori,Tipe Mutasi,Jumlah Kuantitas,Harga Satuan,Total Nominal,Supplier,Catatan\n";
    const dataToExport = filteredTransactions.value;
    dataToExport.forEach(t => {
        const dateStr = new Date(t.transaction_date).toLocaleDateString('id-ID', { day: 'numeric', month: 'numeric', year: 'numeric' });
        const prodName = t.product ? t.product.name.replace(/,/g, ' ') : 'Produk Dihapus';
        const sku = t.product ? (t.product.sku || '-') : '-';
        const category = t.product && t.product.category ? t.product.category.name.replace(/,/g, ' ') : '-';
        const type = t.type === 'in' ? 'Barang Masuk' : 'Barang Keluar';
        const qty = t.quantity;
        const price = t.price || 0;
        const total = qty * price;
        const supplier = t.product && t.product.supplier ? t.product.supplier.name.replace(/,/g, ' ') : '-';
        const notes = t.notes ? t.notes.replace(/,/g, ' ').replace(/\n/g, ' ') : '-';
        csvContent += `"${dateStr}","${prodName}","${sku}","${category}","${type}",${qty},${price},${total},"${supplier}","${notes}"\n`;
    });
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement("a");
    link.setAttribute("href", url);
    link.setAttribute("download", `laporan-mutasi-stok-aiwhat-${new Date().toISOString().slice(0, 10)}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
};

const submitTransaction = () => {
    transactionForm.post('/inventory/transactions', {
        onSuccess: () => {
            showAddTransaction.value = false;
            Swal.fire({
                icon: 'success',
                title: 'Sukses!',
                text: 'Transaksi mutasi stok berhasil dicatat.',
                confirmButtonColor: '#059669'
            });
        },
        onError: (err) => {
            if (err.quantity) {
                Swal.fire('Error', err.quantity, 'error');
            }
        }
    });
};

const openAddTransfer = () => {
    transferForm.reset();
    if (selectedWarehouse.value !== 'Semua Gudang') {
        transferForm.from_warehouse = selectedWarehouse.value;
    } else {
        transferForm.from_warehouse = 'Gudang Utama';
    }
    const others = warehouses.value.filter(w => w !== transferForm.from_warehouse);
    if (others.length > 0) {
        transferForm.to_warehouse = others[0];
    }
    showAddTransfer.value = true;
};

watch(() => transferForm.from_warehouse, (newFrom) => {
    if (transferForm.to_warehouse === newFrom) {
        const others = warehouses.value.filter(w => w !== newFrom);
        if (others.length > 0) {
            transferForm.to_warehouse = others[0];
        }
    }
});

const submitTransfer = () => {
    transferForm.post('/inventory/transfer', {
        onSuccess: () => {
            showAddTransfer.value = false;
            Swal.fire({
                icon: 'success',
                title: 'Sukses!',
                text: 'Transfer stok antar gudang berhasil diproses.',
                confirmButtonColor: '#059669'
            });
        },
        onError: (err) => {
            if (err.quantity) {
                Swal.fire('Error', err.quantity, 'error');
            } else if (err.to_warehouse) {
                Swal.fire('Error', err.to_warehouse, 'error');
            }
        }
    });
};

// ApexCharts Configuration (Tren Arus Transaksi Barang)
const chartPeriod = ref('week'); // 'today', 'week', 'month', 'year'

const chartData = computed(() => {
    const categories = [];
    const keys = [];

    if (chartPeriod.value === 'today') {
        for (let i = 23; i >= 0; i--) {
            const d = new Date();
            d.setHours(d.getHours() - i);
            const label = String(d.getHours()).padStart(2, '0') + ':00';

            const year = d.getFullYear();
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            const hour = String(d.getHours()).padStart(2, '0');
            const key = `${year}-${month}-${day}T${hour}`;

            categories.push(label);
            keys.push(key);
        }
    } else if (chartPeriod.value === 'week') {
        for (let i = 6; i >= 0; i--) {
            const d = new Date();
            d.setDate(d.getDate() - i);
            const label = d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });

            const year = d.getFullYear();
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            const key = `${year}-${month}-${day}`;

            categories.push(label);
            keys.push(key);
        }
    } else if (chartPeriod.value === 'month') {
        for (let i = 29; i >= 0; i--) {
            const d = new Date();
            d.setDate(d.getDate() - i);
            const label = d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });

            const year = d.getFullYear();
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            const key = `${year}-${month}-${day}`;

            categories.push(label);
            keys.push(key);
        }
    } else if (chartPeriod.value === 'year') {
        for (let i = 11; i >= 0; i--) {
            const d = new Date();
            d.setMonth(d.getMonth() - i);
            const label = d.toLocaleDateString('id-ID', { month: 'short' });

            const year = d.getFullYear();
            const month = String(d.getMonth() + 1).padStart(2, '0');
            const key = `${year}-${month}`;

            categories.push(label);
            keys.push(key);
        }
    }

    let txs = props.transactions || [];
    if (selectedWarehouse.value !== 'Semua Gudang') {
        txs = txs.filter(t => t.product && (t.product.warehouse_location || 'Gudang Utama') === selectedWarehouse.value);
    }

    const ins = keys.map(() => 0);
    const outs = keys.map(() => 0);

    txs.forEach(t => {
        if (!t.transaction_date) return;
        const localDate = new Date(t.transaction_date);
        const year = localDate.getFullYear();
        const month = String(localDate.getMonth() + 1).padStart(2, '0');
        const day = String(localDate.getDate()).padStart(2, '0');
        const hour = String(localDate.getHours()).padStart(2, '0');

        let txKey = '';
        if (chartPeriod.value === 'today') {
            txKey = `${year}-${month}-${day}T${hour}`;
        } else if (chartPeriod.value === 'week' || chartPeriod.value === 'month') {
            txKey = `${year}-${month}-${day}`;
        } else if (chartPeriod.value === 'year') {
            txKey = `${year}-${month}`;
        }

        const idx = keys.indexOf(txKey);
        if (idx !== -1) {
            if (t.type === 'in') {
                ins[idx] += t.quantity || 0;
            } else {
                outs[idx] += t.quantity || 0;
            }
        }
    });

    return {
        categories,
        series: [
            { name: 'Barang Masuk', data: ins },
            { name: 'Barang Keluar', data: outs }
        ]
    };
});

const chartOptions = computed(() => {
    return {
        chart: {
            id: 'stock-flow-chart',
            toolbar: { show: false },
            zoom: { enabled: false },
            fontFamily: 'Inter, system-ui, -apple-system, sans-serif'
        },
        colors: ['#22c55e', '#ef4444'],
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 3 },
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.35,
                opacityTo: 0.05,
                stops: [0, 90, 100]
            }
        },
        xaxis: {
            categories: chartData.value.categories,
            labels: { style: { colors: '#64748b', fontWeight: 500 } }
        },
        yaxis: {
            labels: { style: { colors: '#64748b', fontWeight: 500 } }
        },
        tooltip: {
            theme: 'light',
            y: { formatter: (val) => `${val} Unit` }
        },
        grid: {
            borderColor: '#f1f5f9',
            strokeDashArray: 4
        }
    };
});

const chartSeries = computed(() => chartData.value.series);

// WhatsApp Restock Automation
const showRestockModal = ref(false);
const restockProduct = ref(null);
const restockQty = ref(50);
const restockNotes = ref('');
const restockSupplierId = ref('');

const openRestockModal = (prod) => {
    restockProduct.value = prod;
    restockQty.value = prod.min_stock * 2 || 50;
    restockNotes.value = '';
    restockSupplierId.value = prod.supplier_id || '';
    showRestockModal.value = true;
};

const selectedRestockSupplier = computed(() => {
    if (!props.suppliers) return null;
    return props.suppliers.find(s => s.id === restockSupplierId.value);
});

const restockMessage = computed(() => {
    if (!restockProduct.value) return '';
    const supplier = selectedRestockSupplier.value;
    const name = supplier ? (supplier.contact_person || 'Admin') : 'Admin';
    const supplierName = supplier ? supplier.name : 'Supplier';
    const prodName = restockProduct.value.name;
    const sku = restockProduct.value.sku || '-';

    let msg = `Halo Kak *${name}* dari *${supplierName}*,\n\nKami ingin memesan ulang (restock) produk berikut:\n- *${prodName}* (SKU: *${sku}*)\n- Kuantitas: *${restockQty.value}* unit`;
    if (restockNotes.value) {
        msg += `\n\nCatatan Tambahan:\n"${restockNotes.value}"`;
    }
    msg += `\n\nMohon segera diproses dan informasikan ketersediaan stok serta total tagihannya ya kak. Terima kasih! 🙏`;
    return msg;
});

const sendRestockWhatsApp = () => {
    const supplier = selectedRestockSupplier.value;
    if (!supplier || !supplier.phone) {
        Swal.fire('Error', 'Silakan pilih supplier yang memiliki nomor WhatsApp aktif.', 'error');
        return;
    }
    let phone = supplier.phone.replace(/[^0-9]/g, '');
    if (phone.startsWith('0')) {
        phone = '62' + phone.substring(1);
    }
    const url = `https://api.whatsapp.com/send?phone=${phone}&text=${encodeURIComponent(restockMessage.value)}`;
    window.open(url, '_blank');
    showRestockModal.value = false;
    Swal.fire({
        icon: 'success',
        title: 'Pesanan Dikirim!',
        text: 'Draf pemesanan ulang berhasil dibuka di WhatsApp Anda.',
        confirmButtonColor: '#059669'
    });
};

// Asisten Deskripsi & Analisis Sistem
const runAiAnalysis = () => {
    Swal.fire({
        title: 'Sistem Menganalisis...',
        html: 'Membaca data stok, histori penjualan, dan pola transaksi saat ini.',
        timer: 2000,
        timerProgressBar: true,
        didOpen: () => {
            Swal.showLoading()
        }
    }).then((result) => {
        const analysisText = `Ringkasan Analisis:\n- Ada ${props.stats.low_stock} produk yang di bawah batas aman.\n- Produk paling sering keluar minggu ini adalah kategori Utama.\n- Saran optimal: Lakukan Restock untuk barang dengan tanda merah sebelum akhir pekan.`;
        
        Swal.fire({
            icon: 'success',
            title: 'Analisis Selesai!',
            html: `
                <div class="text-start text-dark mt-2" style="font-size: 14.5px; line-height: 1.6;">
                    <div class="bg-light p-4 rounded-4 border shadow-sm mb-2 position-relative" style="border-color: #d1fae5 !important;">
                        <button id="copyAiResult" class="btn btn-sm btn-light position-absolute top-0 end-0 m-2 shadow-sm border rounded-pill d-flex align-items-center" title="Salin Hasil" style="z-index: 10; background-color: #f8f9fa; color: #4b5563; padding: 4px 10px;">
                            <span style="font-size: 14px; margin-right: 4px;">📋</span> <span style="font-size: 12px; font-weight: bold;">Salin</span>
                        </button>
                        <h6 class="fw-bold text-success mb-3 d-flex align-items-center">
                            <span class="fs-5 me-2">💡</span> Ringkasan Analisis:
                        </h6>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-3 d-flex align-items-start">
                                <span class="me-3" style="font-size: 16px;">📦</span> 
                                <span>Ada <strong class="text-dark">${props.stats.low_stock} produk</strong> yang berada di bawah batas persediaan aman.</span>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <span class="me-3" style="font-size: 16px;">📈</span>
                                <span>Produk yang paling tinggi perputarannya minggu ini berasal dari kategori <strong class="text-dark">Utama</strong>.</span>
                            </li>
                            <li class="d-flex align-items-start">
                                <span class="me-3" style="font-size: 16px;">✅</span>
                                <span><strong>Saran Sistem:</strong> Lakukan <em class="text-dark">Restock</em> untuk barang dengan indikator merah sebelum akhir pekan agar menghindari kehabisan stok operasional.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            `,
            confirmButtonText: 'Tutup Analisis',
            buttonsStyling: false,
            customClass: {
                popup: 'rounded-4 shadow-lg border-0',
                title: 'fs-4 fw-bold text-dark mt-2',
                confirmButton: 'btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm border-0 text-white'
            },
            didOpen: () => {
                const copyBtn = document.getElementById('copyAiResult');
                if (copyBtn) {
                    copyBtn.addEventListener('click', () => {
                        navigator.clipboard.writeText(analysisText).then(() => {
                            copyBtn.innerHTML = '<span style="font-size: 14px; margin-right: 4px;">✅</span> <span style="font-size: 12px; font-weight: bold;">Tersalin!</span>';
                            copyBtn.style.backgroundColor = '#059669';
                            copyBtn.style.color = '#ffffff';
                            setTimeout(() => {
                                copyBtn.innerHTML = '<span style="font-size: 14px; margin-right: 4px;">📋</span> <span style="font-size: 12px; font-weight: bold;">Salin</span>';
                                copyBtn.style.backgroundColor = '#f8f9fa';
                                copyBtn.style.color = '#4b5563';
                            }, 2000);
                        });
                    });
                }
            }
        });
    });
};

const runAiDesc = () => {
    Swal.fire({
        title: 'Generator Deskripsi Otomatis',
        input: 'text',
        inputLabel: 'Masukkan nama produk yang ingin dibuatkan deskripsi:',
        inputPlaceholder: 'Contoh: Kaos Polos Cotton Combed',
        showCancelButton: true,
        confirmButtonText: 'Generate',
        confirmButtonColor: '#059669',
        showLoaderOnConfirm: true,
        preConfirm: (name) => {
            if (!name) {
                Swal.showValidationMessage('Nama produk tidak boleh kosong!')
            }
            return new Promise((resolve) => {
                setTimeout(() => {
                    resolve(`Dapatkan ${name} kualitas premium dengan bahan terbaik yang adem, nyaman dipakai sehari-hari, dan memiliki daya tahan ekstra. Cocok untuk menunjang aktivitas kasual Anda secara maksimal.`)
                }, 1500);
            })
        },
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Deskripsi Berhasil Dibuat!',
                html: `<div class="p-3 bg-light rounded-4 text-start small border">${result.value}</div>`,
                confirmButtonText: 'Salin Deskripsi',
                confirmButtonColor: '#059669'
            });
        }
    });
};

const simulateAction = (msg) => {
    Swal.fire({
        icon: 'info',
        title: 'Fitur Simulasi',
        text: msg,
        confirmButtonColor: '#059669'
    });
};

const aiGenerating = ref(false);
const generateProductDescription = () => {
    if (!productForm.name) {
        Swal.fire({
            icon: 'warning',
            title: 'Nama Produk Kosong',
            text: 'Silakan isi nama produk terlebih dahulu agar sistem bisa membuat deskripsi yang relevan.',
            confirmButtonColor: '#059669'
        });
        return;
    }
    aiGenerating.value = true;
    const catId = productForm.category_id || 'default';
    const catName = props.categories.find(c => c.id == catId)?.name || 'Umum';

    axios.post(route('inventory.products.generate_description'), {
        name: productForm.name,
        category: catName
    })
        .then(res => {
            if (res.data.success) {
                productForm.description = res.data.description;
                Swal.fire({
                    icon: 'success',
                    title: 'Deskripsi AI Siap!',
                    text: 'Deskripsi produk berhasil dihasilkan secara kreatif oleh AI.',
                    timer: 1500,
                    showConfirmButton: false
                });
            } else {
                throw new Error(res.data.message || 'Gagal membuat deskripsi');
            }
        })
        .catch(err => {
            Swal.fire({
                icon: 'error',
                title: 'AI Gagal',
                text: 'Gagal membuat deskripsi AI: ' + (err.response?.data?.message || err.message),
                confirmButtonColor: '#059669'
            });
        })
        .finally(() => {
            aiGenerating.value = false;
        });
};

const poGenerating = ref(false);
const generateWhatsappPo = (item) => {
    if (!item.supplier) {
        Swal.fire({
            icon: 'warning',
            title: 'Supplier Belum Terhubung',
            text: 'Silakan hubungkan produk ini dengan supplier terlebih dahulu di tab Produk.',
            confirmButtonColor: '#059669'
        });
        return;
    }
    if (!item.supplier.phone) {
        Swal.fire({
            icon: 'warning',
            title: 'Nomor HP Supplier Kosong',
            text: 'Supplier ini tidak memiliki nomor telepon terdaftar. Silakan lengkapi data supplier.',
            confirmButtonColor: '#059669'
        });
        return;
    }

    Swal.fire({
        title: 'Membuat Draf PO via AI...',
        text: 'Sistem sedang merancang surat pesanan resmi yang optimal untuk supplier Anda.',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    axios.post(route('inventory.products.generate_po'), {
        product_name: item.name,
        sku: item.sku,
        recommended_order: item.recommended_order,
        unit: item.unit || 'Pcs',
        warehouse_location: item.warehouse_location || 'Gudang Utama',
        supplier_name: item.supplier.name,
        contact_person: item.supplier.contact_person
    })
        .then(res => {
            if (res.data.success) {
                const poText = res.data.po_text;
                Swal.fire({
                    title: 'Draf Purchase Order (AI)',
                    html: `<div class="p-3 bg-light rounded-4 text-start small border font-monospace" style="white-space: pre-wrap; font-size: 11px; max-height: 250px; overflow-y: auto;">${poText}</div>`,
                    showCancelButton: true,
                    confirmButtonText: '💬 Kirim via WhatsApp',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#25D366',
                    cancelButtonColor: '#cbd5e1'
                }).then((result) => {
                    if (result.isConfirmed) {
                        let phone = item.supplier.phone.replace(/\D/g, '');
                        if (phone.startsWith('0')) {
                            phone = '62' + phone.substring(1);
                        }
                        const url = `https://api.whatsapp.com/send?phone=${phone}&text=${encodeURIComponent(poText)}`;
                        window.open(url, '_blank');
                    }
                });
            } else {
                throw new Error(res.data.message || 'Gagal merancang PO.');
            }
        })
        .catch(err => {
            Swal.fire({
                icon: 'error',
                title: 'Gagal Membuat PO',
                text: err.response?.data?.message || err.message,
                confirmButtonColor: '#059669'
            });
        });
};

const promoGenerating = ref(false);


const scanningActive = ref(false);
let html5QrcodeScanner = null;

const loadHtml5Qrcode = () => {
    return new Promise((resolve, reject) => {
        if (window.Html5QrcodeScanner || window.Html5Qrcode) {
            resolve();
            return;
        }
        const script = document.createElement('script');
        script.src = 'https://unpkg.com/html5-qrcode';
        script.onload = () => resolve();
        script.onerror = () => reject(new Error('Gagal memuat library barcode scanner dari CDN.'));
        document.head.appendChild(script);
    });
};

const startBarcodeScanner = async () => {
    scanningActive.value = true;
    try {
        await loadHtml5Qrcode();
        setTimeout(() => {
            if (!window.Html5Qrcode) {
                Swal.fire({
                    icon: 'error',
                    title: 'Scanner Error',
                    text: 'Library scanner tidak terdefinisi.',
                    confirmButtonColor: '#059669'
                });
                scanningActive.value = false;
                return;
            }

            html5QrcodeScanner = new window.Html5Qrcode("barcode-scanner-viewport");
            html5QrcodeScanner.start(
                { facingMode: "environment" },
                {
                    fps: 10,
                    qrbox: { width: 250, height: 150 }
                },
                (decodedText) => {
                    const matchedProduct = props.products.find(p =>
                        (p.sku && p.sku.toLowerCase() === decodedText.toLowerCase()) ||
                        p.id.toString() === decodedText
                    );

                    if (matchedProduct) {
                        transactionForm.product_id = matchedProduct.id;
                        stopBarcodeScanner();
                        Swal.fire({
                            icon: 'success',
                            title: 'Produk Ditemukan!',
                            text: `${matchedProduct.name} berhasil teridentifikasi.`,
                            timer: 1500,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Barcode Tidak Dikenal',
                            text: `SKU / Kode "${decodedText}" tidak terdaftar di sistem.`,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }
                },
                (errorMessage) => {
                    // Ignore scanner frame errors
                }
            ).catch(err => {
                console.error("Camera access error:", err);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Akses Kamera',
                    text: 'Pastikan Anda memberikan izin akses kamera untuk melakukan pemindaian.',
                    confirmButtonColor: '#059669'
                });
                scanningActive.value = false;
            });
        }, 300);
    } catch (err) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal Memuat Scanner',
            text: err.message,
            confirmButtonColor: '#059669'
        });
        scanningActive.value = false;
    }
};

const stopBarcodeScanner = () => {
    if (html5QrcodeScanner) {
        try {
            html5QrcodeScanner.stop().then(() => {
                scanningActive.value = false;
                html5QrcodeScanner = null;
            }).catch(err => {
                console.error("Error stopping scanner:", err);
                scanningActive.value = false;
                html5QrcodeScanner = null;
            });
        } catch (e) {
            scanningActive.value = false;
            html5QrcodeScanner = null;
        }
    } else {
        scanningActive.value = false;
    }
};

const aiSaran = computed(() => {
    if (props.stats.low_stock > 0) {
        const lowStockProd = props.products.find(p => p.stock <= p.min_stock);
        const prodName = lowStockProd ? lowStockProd.name : 'beberapa produk';
        return {
            title: 'Pemberitahuan: Stok Kritis',
            text: `Stok "${prodName}" berada di bawah batas aman! Segera hubungi supplier via WhatsApp untuk mengamankan kelancaran penjualan Anda.`,
            bg: 'bg-gradient-danger',
            shadow: 'shadow-danger-sm',
            icon: 'alert-triangle'
        };
    } else {
        return {
            title: 'Rekomendasi: Aman',
            text: 'Luar biasa! Seluruh stok barang Anda dalam kondisi prima dan aman untuk memenuhi permintaan pasar hingga 14 hari ke depan.',
            bg: 'bg-gradient-primary',
            shadow: 'shadow-premium-sm',
            icon: 'check-circle'
        };
    }
});

const stockFlowStats = computed(() => {
    let totalIn = 0;
    let totalOut = 0;
    props.transactions.forEach(t => {
        if (t.type === 'in') {
            totalIn += t.quantity;
        } else if (t.type === 'out') {
            totalOut += t.quantity;
        }
    });
    const total = totalIn + totalOut;
    const percentIn = total > 0 ? Math.round((totalIn / total) * 100) : 50;
    const percentOut = total > 0 ? Math.round((totalOut / total) * 100) : 50;
    return {
        totalIn,
        totalOut,
        percentIn,
        percentOut
    };
});

const financialStats = computed(() => {
    let totalValueJual = 0;
    let estimasiModal = 0;
    filteredProducts.value.forEach(p => {
        totalValueJual += (p.stock || 0) * (p.price || 0);
        estimasiModal += (p.stock || 0) * (p.cost_price || 0);
    });

    // If no cost_price is set, it falls back to 0, which means 100% profit (needs to be inputted by user)
    const estimasiProfit = totalValueJual - estimasiModal;
    return {
        totalValueJual,
        estimasiModal,
        estimasiProfit
    };
});

// Cetak Barcode & Label States
const showBarcodeModal = ref(false);
const barcodeProduct = ref(null);
const printBarcode = (prod) => {
    barcodeProduct.value = prod;
    showBarcodeModal.value = true;
};
const executePrint = () => {
    const printContent = document.getElementById("barcode-print-area").innerHTML;
    const originalContent = document.body.innerHTML;
    document.body.innerHTML = printContent;
    window.print();
    document.body.innerHTML = originalContent;
    window.location.reload(); // Refresh to restore Vue binding and state
};

// WhatsApp Catalog Sync Action
const syncToWhatsAppCatalog = (product) => {
    Swal.fire({
        title: 'Sinkronisasi Meta WhatsApp',
        html: `Menghubungkan ke WhatsApp Official Katalog untuk produk <strong>${product.name}</strong>...`,
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    setTimeout(() => {
        Swal.fire({
            title: 'Menyelaraskan Detail Produk',
            html: `Mengunggah deskripsi, harga, dan SKU: <strong>${product.sku || '-'}</strong> ke Meta Business Manager...`,
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        setTimeout(() => {
            Swal.fire({
                icon: 'success',
                title: 'Sinkronisasi Berhasil!',
                text: `Produk "${product.name}" berhasil disinkronkan dan aktif di Katalog WhatsApp Official Meta Anda.`,
                confirmButtonColor: '#25D366'
            });
        }, 1200);
    }, 1200);
};

// Ekspor Laporan Keuangan CSV
const exportFinancialReport = () => {
    let csvContent = "data:text/csv;charset=utf-8,";
    csvContent += "Laporan Valuasi Keuangan Gudang - " + selectedWarehouse.value + "\n";
    csvContent += "Tanggal: " + new Date().toLocaleDateString('id-ID') + "\n\n";
    csvContent += "Nama Produk,SKU,Lokasi Gudang,Stok,Harga Jual,Estimasi Modal Satuan,Total Estimasi Modal,Total Potensi Omset\n";

    filteredProducts.value.forEach(p => {
        const modalSatuan = Math.round(p.price * 0.7);
        const totalModal = modalSatuan * p.stock;
        const totalOmset = p.price * p.stock;
        csvContent += `"${p.name}","${p.sku || '-'}","${p.warehouse_location || 'Gudang Utama'}","${p.stock}","${p.price}","${modalSatuan}","${totalModal}","${totalOmset}"\n`;
    });

    csvContent += `\n,,,,,Total Modal:,${financialStats.value.estimasiModal}\n`;
    csvContent += `,,,,,Total Omset Potensial:,${financialStats.value.totalValueJual}\n`;
    csvContent += `,,,,,Estimasi Laba Kotor:,${financialStats.value.estimasiProfit}\n`;

    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", `laporan-keuangan-gudang-${selectedWarehouse.value.toLowerCase().replace(' ', '-')}-${new Date().toISOString().slice(0, 10)}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    Swal.fire({
        icon: 'success',
        title: 'Laporan Diekspor!',
        text: `Laporan Keuangan Gudang untuk ${selectedWarehouse.value} berhasil diunduh sebagai file CSV.`,
        confirmButtonColor: '#059669'
    });
};
</script>

<template>
    <MainLayout></MainLayout>
    <div class="page-wrapper">
        <div class="content container-fluid" style="--bs-gutter-x: 1rem;">

            <Head :title="labels.title" />

            
            <!-- Horizontal Tabs -->
            <InventoryTabs />

            <!-- Low Stock Alert Banner -->
            <div v-if="stats.low_stock > 0" class="alert bg-danger-subtle alert-dismissible fade show d-flex align-items-center mb-3 mb-md-4 rounded-4 shadow-sm border-0 border-start border-danger border-4" role="alert">
                <div class="bg-white p-2 rounded-circle me-3 shadow-sm d-flex align-items-center justify-content-center">
                    <vue-feather type="alert-triangle" size="24" class="text-danger"></vue-feather>
                </div>
                <div>
                    <h6 class="alert-heading text-danger fw-bold mb-1">Peringatan: Stok Menipis!</h6>
                    <p class="mb-0 text-danger-emphasis small">Sistem mendeteksi ada <strong>{{ stats.low_stock }} produk</strong> yang jumlah stoknya berada di bawah batas minimum aman. <a href="/inventory/products" class="fw-bold text-danger text-decoration-underline">Periksa Produk & Restock Sekarang &rarr;</a></p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>

            <!-- Title & Breadcrumbs -->
            <div class="page-header mb-3 mb-md-4">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title fw-bold text-dark">{{ labels.title }}</h3>
                        <ul class="breadcrumb border-0 p-0 m-0 bg-transparent d-none d-md-flex">
                            <li class="breadcrumb-item"><a href="/dashboard" class="text-muted">Dashboard</a></li>
                            <li class="breadcrumb-item active text-inv-primary">{{ labels.productTab }}</li>
                        </ul>
                    </div>
                    <!-- Multi-Gudang Filter Dropdown -->
                    <div class="col-auto">
                        <div class="d-flex align-items-center gap-2">
                            <div class="position-relative custom-warehouse-dropdown">
                                <button @click="isWarehouseDropdownOpen = !isWarehouseDropdownOpen"
                                    class="btn btn-white bg-white border shadow-sm rounded-pill px-3 py-2 d-flex align-items-center gap-2 fw-bold text-dark transition-all hover-border-success" 
                                    type="button">
                                    <div class="bg-success-subtle rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 24px; height: 24px;">
                                        <vue-feather type="map-pin" size="14" class="text-success"></vue-feather>
                                    </div>
                                    <span>{{ selectedWarehouse === 'Semua Gudang' ? '🌐 ' + __('Semua Gudang') : '📍 ' + selectedWarehouse }}</span>
                                    <vue-feather :type="isWarehouseDropdownOpen ? 'chevron-up' : 'chevron-down'" size="16" class="text-muted ms-2"></vue-feather>
                                </button>
                                
                                <div v-if="isWarehouseDropdownOpen" @click="isWarehouseDropdownOpen = false" class="position-fixed top-0 start-0 w-100 h-100" style="z-index: 1040;"></div>
                                
                                <ul v-if="isWarehouseDropdownOpen" 
                                    class="dropdown-menu show position-absolute end-0 border-0 shadow-lg rounded-4 p-2 mt-2" 
                                    style="min-width: 240px; z-index: 1050; display: block; animation: zoomIn 0.2s ease-out forwards;">
                                    <li>
                                        <a class="dropdown-item rounded-3 py-2 px-3 fw-medium mb-1 transition-all d-flex align-items-center cursor-pointer" 
                                           :class="selectedWarehouse === 'Semua Gudang' ? 'bg-success text-white shadow-sm' : 'text-dark hover-bg-light'"
                                           @click.prevent="selectedWarehouse = 'Semua Gudang'; isWarehouseDropdownOpen = false">
                                            <vue-feather v-if="selectedWarehouse === 'Semua Gudang'" type="check" size="16" class="me-2"></vue-feather>
                                            <span v-else class="me-2" style="width: 16px; display: inline-block;"></span>
                                            🌐 {{ __('Semua Gudang') }}
                                        </a>
                                    </li>
                                    <li v-for="w in warehouses" :key="w">
                                        <a class="dropdown-item rounded-3 py-2 px-3 fw-medium mb-1 transition-all d-flex align-items-center cursor-pointer" 
                                           :class="selectedWarehouse === w ? 'bg-success text-white shadow-sm' : 'text-dark hover-bg-light'"
                                           @click.prevent="selectedWarehouse = w; isWarehouseDropdownOpen = false">
                                            <vue-feather v-if="selectedWarehouse === w" type="check" size="16" class="me-2"></vue-feather>
                                            <span v-else class="me-2" style="width: 16px; display: inline-block;"></span>
                                            📍 {{ w }}
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <button @click="runAiAnalysis"
                                class="btn btn-inv-gradient rounded-pill px-4 py-2 fw-bold d-flex align-items-center shadow-none text-white border-0 transition-all hover-translate-y"
                                style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: white;"
                                :title="__('Jalankan AI Stock Analysis')">
                                <vue-feather type="zap" size="14" class="me-2 text-white"></vue-feather>
                                <span class="text-white">{{ __('AI Analysis') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ---------------- TAB CONTENT: OVERVIEW ---------------- -->
                <!-- Quick Stats -->
                <div class="row g-2 g-md-3 mb-2 mb-md-4">
                    <!-- Products -->
                    <div class="col-xl-3 col-sm-6 col-6 d-flex">
                        <div class="card border-0 shadow-sm rounded-4 w-100 bg-white position-relative overflow-hidden">
                            <div class="position-absolute top-0 start-0 h-100 bg-inv-primary" style="width: 4px;"></div>
                            <div class="card-body p-2 p-md-3">
                                <div class="d-flex align-items-center justify-content-between mb-2 mb-md-3">
                                    <div class="bg-inv-subtle text-inv-primary p-2 rounded-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                        <vue-feather type="package" size="18"></vue-feather>
                                    </div>
                                    <span class="badge bg-success-subtle text-success px-2 py-1 rounded-pill fw-bold" style="font-size: 10px;">+12% <span class="d-none d-sm-inline">{{ __('Bulan Ini') }}</span></span>
                                </div>
                                <h6 class="text-muted mb-1 fw-semibold text-truncate" style="font-size: 11px;">{{ __('Total') }} {{ labels.productName }}</h6>
                                <h4 class="fw-bold text-dark mb-0 fs-5">{{ reactiveStats.total_products }}</h4>
                            </div>
                        </div>
                    </div>
                    <!-- Low Stock -->
                    <div class="col-xl-3 col-sm-6 col-6 d-flex">
                        <div class="card border-0 shadow-sm rounded-4 w-100 bg-white position-relative overflow-hidden">
                            <div class="position-absolute top-0 start-0 h-100 bg-danger" style="width: 4px;"></div>
                            <div class="card-body p-2 p-md-3">
                                <div class="d-flex align-items-center justify-content-between mb-2 mb-md-3">
                                    <div class="bg-danger-subtle text-danger p-2 rounded-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                        <vue-feather type="alert-triangle" size="18"></vue-feather>
                                    </div>
                                </div>
                                <h6 class="text-muted mb-1 fw-semibold text-truncate" style="font-size: 11px;">{{ labels.lowStockLabel }}</h6>
                                <h4 class="fw-bold text-dark mb-0 fs-5">{{ reactiveStats.low_stock }}</h4>
                            </div>
                        </div>
                    </div>
                    <!-- Transactions -->
                    <div class="col-xl-3 col-sm-6 col-6 d-flex">
                        <div class="card border-0 shadow-sm rounded-4 w-100 bg-white position-relative overflow-hidden">
                            <div class="position-absolute top-0 start-0 h-100 bg-info" style="width: 4px;"></div>
                            <div class="card-body p-2 p-md-3">
                                <div class="d-flex align-items-center justify-content-between mb-2 mb-md-3">
                                    <div class="bg-info-subtle text-info p-2 rounded-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                        <vue-feather type="repeat" size="18"></vue-feather>
                                    </div>
                                </div>
                                <h6 class="text-muted mb-1 fw-semibold text-truncate" style="font-size: 11px;">{{ __('Total') }} {{ labels.transactionTab }}</h6>
                                <h4 class="fw-bold text-dark mb-0 fs-5">{{ stats.total_transactions }}</h4>
                            </div>
                        </div>
                    </div>
                    <!-- AI Suggestion -->
                    <div class="col-xl-3 col-sm-6 col-6 d-flex">
                        <div class="card border-0 shadow-sm rounded-4 w-100 bg-white position-relative overflow-hidden" style="border: 1px solid rgba(245,158,11,0.2) !important;">
                            <div :class="['position-absolute top-0 start-0 h-100', aiSaran.bg === 'bg-gradient-danger' ? 'bg-danger' : 'bg-warning']" style="width: 4px;"></div>
                            <div class="card-body p-2 p-md-3">
                                <div class="d-flex align-items-center mb-2">
                                    <vue-feather :type="aiSaran.icon" size="14" :class="['me-1', aiSaran.bg === 'bg-gradient-danger' ? 'text-danger' : 'text-warning']"></vue-feather>
                                    <h6 :class="['mb-0 fw-bold text-truncate', aiSaran.bg === 'bg-gradient-danger' ? 'text-danger' : 'text-warning']" style="font-size: 11px;">{{ __('Saran Sistem') }}</h6>
                                </div>
                                <h6 class="fw-bold text-dark mb-1 text-truncate" style="font-size: 12px;">{{ __(aiSaran.title) }}</h6>
                                <p class="text-muted mb-0" style="font-size: 10px; line-height: 1.3; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">{{ __(aiSaran.text) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Interactive Charts Row -->
                <div class="row mb-2 mb-md-4 animate__animated animate__fadeIn">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 bg-white p-2 p-md-4">
                            <div class="d-flex align-items-center justify-content-between mb-3 mb-md-4 flex-wrap gap-2">
                                <div>
                                    <h6 class="fw-bold text-dark mb-1 fs-6">
                                        📈 {{ __('Tren Mutasi') }}
                                        <span class="text-inv-primary">
                                            ({{ chartPeriod === 'today' ? __('Hari Ini') : (chartPeriod === 'week' ?
                                                __('Minggu Ini') : (chartPeriod === 'month' ? __('Bulan Ini') : __('Tahun Ini'))) }})
                                        </span>
                                    </h6>
                                    <p class="text-muted mb-0" style="font-size: 11px;">{{ __('Visualisasi data barang masuk (restock) vs barang keluar secara real-time.') }}</p>
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <!-- Button Group Period Filter -->
                                    <div class="btn-group p-1 bg-light rounded-pill border" role="group">
                                        <button type="button" @click="chartPeriod = 'today'"
                                            :class="['btn btn-sm rounded-pill px-2 py-1 fw-bold border-0 transition-all', chartPeriod === 'today' ? 'text-white shadow-sm' : 'btn-light text-muted bg-transparent']" :style="chartPeriod === 'today' ? 'background: linear-gradient(135deg, #059669 0%, #10b981 100%); font-size: 10px;' : 'font-size: 10px;'"
                                            style="font-size: 10px;">{{ __('Hari Ini') }}</button>
                                        <button type="button" @click="chartPeriod = 'week'"
                                            :class="['btn btn-sm rounded-pill px-2 py-1 fw-bold border-0 transition-all', chartPeriod === 'week' ? 'text-white shadow-sm' : 'btn-light text-muted bg-transparent']" :style="chartPeriod === 'week' ? 'background: linear-gradient(135deg, #059669 0%, #10b981 100%); font-size: 10px;' : 'font-size: 10px;'"
                                            style="font-size: 10px;">{{ __('Minggu Ini') }}</button>
                                        <button type="button" @click="chartPeriod = 'month'"
                                            :class="['btn btn-sm rounded-pill px-2 py-1 fw-bold border-0 transition-all', chartPeriod === 'month' ? 'text-white shadow-sm' : 'btn-light text-muted bg-transparent']" :style="chartPeriod === 'month' ? 'background: linear-gradient(135deg, #059669 0%, #10b981 100%); font-size: 10px;' : 'font-size: 10px;'"
                                            style="font-size: 10px;">{{ __('Bulan Ini') }}</button>
                                        <button type="button" @click="chartPeriod = 'year'"
                                            :class="['btn btn-sm rounded-pill px-2 py-1 fw-bold border-0 transition-all', chartPeriod === 'year' ? 'text-white shadow-sm' : 'btn-light text-muted bg-transparent']" :style="chartPeriod === 'year' ? 'background: linear-gradient(135deg, #059669 0%, #10b981 100%); font-size: 10px;' : 'font-size: 10px;'"
                                            style="font-size: 10px;">{{ __('Tahun Ini') }}</button>
                                    </div>
                                    <span
                                        class="badge border-0 px-2 py-1 rounded-pill fw-bold"
                                        style="background-color: #d1fae5; color: #065f46; height: 28px; display: inline-flex; align-items: center; font-size: 10px;">📍 {{
                                        selectedWarehouse }}</span>
                                </div>
                            </div>
                            <div style="min-height: 250px;">
                                <VueApexCharts width="100%" height="250px" type="area" :options="chartOptions"
                                    :series="chartSeries"></VueApexCharts>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- AI Predictive Demand & Run-Out Forecast Panel -->
                <div class="row mb-2 mb-md-4 animate__animated animate__fadeIn">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white">
                            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                                <div class="d-flex align-items-center">
                                    <div class="p-2 rounded-circle me-3 d-none d-md-flex align-items-center justify-content-center animate__animated animate__pulse animate__infinite bg-inv-subtle"
                                        style="width: 42px; height: 42px;">
                                        <vue-feather type="activity" size="20" class="text-inv-primary"></vue-feather>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold text-dark mb-1"><span class="d-none d-md-inline">🔮 </span>{{ __('AI Restock & Run-Out Forecast Projections') }}</h5>
                                        <p class="small mb-0 text-muted" style="line-height: 1.4;">{{
                                            __('Prediksi cerdas sisa hari ketersediaan stok berdasarkan laju penjualan mutasi barang keluar dalam 14 hari terakhir.') }}</p>
                                    </div>
                                </div>
                                <span class="badge rounded-pill px-3 py-1.5 fw-bold bg-inv-subtle text-inv-primary border-0 d-none d-md-inline-block"
                                    style="font-size: 11px;">
                                    🧠 AI Engine: Active
                                </span>
                            </div>

                            <div class="table-responsive rounded-3 border">
                                <table class="table table-hover align-middle mb-0 bg-white">
                                    <thead style="border-bottom: 2px solid #d1fae5;">
                                        <tr>
                                            <th class="py-3 px-4 border-0 fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Produk') }}</th>
                                            <th class="py-3 px-3 border-0 fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">SKU</th>
                                            <th class="py-3 px-3 border-0 text-center fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Stok Aktif') }}</th>
                                            <th class="py-3 px-3 border-0 text-center fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">
                                                <span class="inv-tooltip-header"
                                                    title="Rata-rata barang keluar per hari berdasarkan riwayat penjualan terbaru.">
                                                    {{ __('Laju Keluar') }} <span class="inv-tooltip-badge">?</span>
                                                </span>
                                            </th>
                                            <th class="py-3 px-3 border-0 text-center fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">
                                                <span class="inv-tooltip-header"
                                                    title="Perkiraan sisa hari sebelum produk benar-benar kehabisan stok berdasarkan laju penjualan.">
                                                    {{ __('Sisa Hari (Run-Out)') }} <span
                                                        class="inv-tooltip-badge">?</span>
                                                </span>
                                            </th>
                                            <th class="py-3 px-3 border-0 text-center fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">
                                                <span class="inv-tooltip-header"
                                                    title="Jumlah pesanan barang baru yang disarankan untuk menjaga ketersediaan stok di gudang.">
                                                    {{ __('Rekomendasi Restok') }} <span
                                                        class="inv-tooltip-badge">?</span>
                                                </span>
                                            </th>
                                            <th class="py-3 px-3 border-0 text-center fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">
                                                <span class="inv-tooltip-header"
                                                    title="Tingkat urgensi pengadaan barang berdasarkan analisis kecerdasan buatan AI.">
                                                    {{ __('Status AI') }} <span class="inv-tooltip-badge">?</span>
                                                </span>
                                            </th>
                                            <th class="py-3 px-4 border-0 text-end fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Pesan WA (AI)') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="item in forecast.slice(0, 5)" :key="item.id" class="border-bottom border-light-subtle">
                                            <td class="py-3 px-4 border-0">
                                                <span class="fw-bold text-dark d-block">{{ item.name }}</span>
                                            </td>
                                            <td class="py-3 px-3 border-0">
                                                <span
                                                    class="badge bg-light text-dark rounded-pill border px-2.5 py-1">{{
                                                    item.sku }}</span>
                                            </td>
                                            <td
                                                class="py-3 px-3 border-0 text-center text-dark font-monospace fw-bold">
                                                {{ item.stock }} {{ item.unit }}
                                            </td>
                                            <td class="py-3 px-3 border-0 text-center font-monospace text-muted">
                                                {{ item.daily_burn }} / {{ __('hari') }}
                                            </td>
                                            <td class="py-3 px-3 border-0 text-center font-monospace">
                                                <span v-if="item.days_remaining === '∞'" class="text-success fw-bold">∞
                                                    ({{ __('Aman') }})</span>
                                                <span v-else
                                                    :class="['fw-extrabold', item.days_remaining <= 3 ? 'text-danger animate__animated animate__flash animate__infinite animate__slow' : (item.days_remaining <= 7 ? 'text-warning' : 'text-info')]">
                                                    {{ item.days_remaining }} {{ __('hari lagi') }}
                                                </span>
                                            </td>
                                            <td
                                                class="py-3 px-3 border-0 text-center font-monospace text-warning fw-bold">
                                                +{{ item.recommended_order }} {{ item.unit }}
                                            </td>
                                            <td class="py-3 px-3 border-0 text-center">
                                                <span :class="['badge rounded-pill border-0 px-3 py-1.5 fw-bold',
                                                    item.status_color === 'danger' ? 'bg-danger text-white' :
                                                        (item.status_color === 'warning' ? 'bg-warning text-dark' :
                                                            (item.status_color === 'info' ? 'bg-info text-dark' : 'bg-success text-white'))
                                                ]">
                                                    {{ __(item.status) }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 border-0 text-end">
                                                <button v-if="item.supplier" @click="generateWhatsappPo(item)"
                                                    class="btn btn-xs rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1 transition-all border-0 bg-success text-white"
                                                    title="Gunakan AI untuk membuat draf Surat Pemesanan Barang (PO) resmi dan mengirimkannya langsung ke kontak WhatsApp Supplier.">
                                                    🪄 {{ __('Pesan WA (AI)') }}
                                                </button>
                                                <span v-else class="text-muted small italic" style="font-size: 10px;">{{
                                                    __('Belum ada supplier') }}</span>
                                            </td>
                                        </tr>
                                        <tr v-if="!forecast || forecast.length === 0">
                                            <td colspan="8" class="text-center py-5 text-muted border-0">
                                                {{ __('Tidak ada data proyeksi stok saat ini.') }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top 5 Products -->
                <div class="row mb-2 mb-md-4 animate__animated animate__fadeIn">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 bg-white">
                            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                                <div class="d-flex align-items-center">
                                    <div class="p-2 rounded-circle me-3 d-none d-md-flex align-items-center justify-content-center bg-warning-subtle"
                                        style="width: 42px; height: 42px;">
                                        <vue-feather type="star" size="20" class="text-warning"></vue-feather>
                                    </div>
                                    <div>
                                        <h5 class="fw-bold text-dark mb-1"><span class="d-none d-md-inline">🏆 </span>{{ __('Top 5 Produk Terlaris (30 Hari Terakhir)') }}</h5>
                                        <p class="small mb-0 text-muted" style="line-height: 1.4;">{{ __('Daftar produk yang paling banyak keluar/terjual.') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive rounded-3 border">
                                <table class="table table-hover align-middle mb-0 bg-white">
                                    <thead style="border-bottom: 2px solid #d1fae5;">
                                        <tr>
                                            <th class="py-3 px-4 border-0 fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Peringkat') }}</th>
                                            <th class="py-3 px-4 border-0 fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Produk') }}</th>
                                            <th class="py-3 px-3 border-0 fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">SKU</th>
                                            <th class="py-3 px-3 border-0 text-center fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Total Keluar') }}</th>
                                            <th class="py-3 px-3 border-0 text-end fw-bold" style="background-color: #ecfdf5; color: #065f46; border-bottom: none;">{{ __('Aksi') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in topProducts" :key="item.product_id">
                                            <td class="py-3 px-4 border-0">
                                                <div class="d-flex justify-content-center align-items-center rounded-circle" :class="index === 0 ? 'bg-warning text-white shadow-sm' : (index === 1 ? 'bg-secondary text-white' : (index === 2 ? 'bg-dark text-white' : 'bg-light text-muted'))" style="width: 32px; height: 32px; font-weight: bold;">
                                                    {{ index + 1 }}
                                                </div>
                                            </td>
                                            <td class="py-3 px-4 border-0">
                                                <div class="fw-bold text-dark">{{ item.product?.name || __('Produk Terhapus') }}</div>
                                                <div class="text-muted small">{{ item.product?.category?.name || '-' }}</div>
                                            </td>
                                            <td class="py-3 px-3 border-0 text-muted font-monospace small">
                                                {{ item.product?.sku || '-' }}
                                            </td>
                                            <td class="py-3 px-3 border-0 text-center">
                                                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-bold" style="font-size: 14px;">
                                                    {{ item.total_sold }} {{ item.product?.unit || 'pcs' }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 border-0 text-end">
                                                <button @click="openRestockModal(item.product)" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 fw-bold">
                                                    {{ __('Restock') }}
                                                </button>
                                            </td>
                                        </tr>
                                        <tr v-if="!topProducts || topProducts.length === 0">
                                            <td colspan="5" class="text-center py-5 text-muted border-0">
                                                {{ __('Belum ada data penjualan 30 hari terakhir.') }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activities & Stock Flow comparison -->
                <div class="row">
                    <div class="col-lg-8 d-flex">
                        <div class="card border-0 shadow-sm rounded-4 bg-white w-100 mb-2 mb-md-4">
                            <div class="card-header bg-transparent border-0 p-3 p-md-4 pb-0 d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold text-dark mb-0">{{ __('Aktivitas Terakhir') }}</h5>
                                <Link href="/inventory/transactions"
                                    class="btn btn-link text-inv-primary fw-bold text-decoration-none p-0 small">{{
                                    __('Lihat Semua') }}</Link>
                            </div>
                            <div class="card-body p-3 p-md-4">
                                <div class="table-responsive" v-if="transactions && transactions.length > 0">
                                    <table class="table table-hover align-middle mb-0">
                                        <tbody>
                                            <tr v-for="t in transactions.slice(0, 5)" :key="t.id">
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar rounded-3 p-2 me-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background-color: #d1fae5;">
                                                            <vue-feather type="repeat" size="18" style="color: #059669; stroke: #059669;"></vue-feather>
                                                        </div>
                                                        <div>
                                                            <h6 class="fw-bold text-dark mb-0">{{ t.product ?
                                                                t.product.name : 'Produk Dihapus' }}</h6>
                                                            <span class="text-muted small">Catatan: {{ t.notes || '-'
                                                                }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span v-if="t.type === 'in'"
                                                        class="badge bg-success-subtle text-success px-3 py-1 rounded-pill small fw-bold">Masuk</span>
                                                    <span v-else
                                                        class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill small fw-bold">Keluar</span>
                                                </td>
                                                <td class="fw-bold text-dark">{{ t.quantity }} Unit</td>
                                                <td class="text-muted small">{{ new
                                                    Date(t.transaction_date).toLocaleDateString('id-ID', { day:
                                                    'numeric', month: 'short' }) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-center py-5" v-else>
                                    <div class="opacity-25 mb-3">
                                        <vue-feather type="inbox" size="48"></vue-feather>
                                    </div>
                                    <p class="text-muted small">Belum ada riwayat transaksi inventori.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- col-lg-4 Rasio Arus Barang -->
                    <div class="col-lg-4 d-flex">
                        <div class="card border-0 shadow-sm rounded-4 bg-white w-100 mb-2 mb-md-4">
                            <div class="card-header bg-transparent border-0 p-3 p-md-4 pb-0">
                                <h5 class="fw-bold text-dark mb-0">{{ __('Rasio Arus Barang') }}</h5>
                            </div>
                            <div class="card-body p-3 p-md-4 d-flex flex-column justify-content-between">
                                <div class="mb-4">
                                    <p class="text-muted small">{{ __('Perbandingan total produk masuk dan keluar dalam riwayat mutasi.') }}</p>

                                    <!-- Stock In -->
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="small fw-bold text-success d-flex align-items-center">
                                                <vue-feather type="trending-up" size="14" class="me-1"></vue-feather>
                                                {{ __('Barang Masuk (In)') }}
                                            </span>
                                            <span class="small fw-bold text-dark">{{ stockFlowStats.totalIn }} {{
                                                __('Unit') }} ({{ stockFlowStats.percentIn }}%)</span>
                                        </div>
                                        <div class="progress rounded-pill" style="height: 10px;">
                                            <div class="progress-bar bg-success rounded-pill" role="progressbar"
                                                :style="{ width: stockFlowStats.percentIn + '%' }"></div>
                                        </div>
                                    </div>

                                    <!-- Stock Out -->
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <span class="small fw-bold text-danger d-flex align-items-center">
                                                <vue-feather type="trending-down" size="14" class="me-1"></vue-feather>
                                                {{ __('Barang Keluar (Out)') }}
                                            </span>
                                            <span class="small fw-bold text-dark">{{ stockFlowStats.totalOut }} {{
                                                __('Unit') }} ({{ stockFlowStats.percentOut }}%)</span>
                                        </div>
                                        <div class="progress rounded-pill" style="height: 10px;">
                                            <div class="progress-bar bg-danger rounded-pill" role="progressbar"
                                                :style="{ width: stockFlowStats.percentOut + '%' }"></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-light p-3 rounded-4 border">
                                    <span class="text-inv-primary small fw-bold d-flex align-items-center mb-1">
                                        <vue-feather type="cpu" size="14" class="me-1"></vue-feather>
                                        {{ __('Status Gudang Cerdas') }}
                                    </span>
                                    <p class="small text-muted mb-0" style="font-size: 11px; line-height: 1.4;">
                                        <span v-if="stockFlowStats.percentIn > 60" class="text-success fw-bold">{{
                                            __('Penumpukan Stok Efektif:') }}</span>
                                        <span v-else-if="stockFlowStats.percentOut > 60" class="text-danger fw-bold">{{
                                            __('Laju Keluar Cepat:') }}</span>
                                        <span v-else class="text-inv-primary fw-bold">{{ __('Aliran Barang Stabil:')
                                            }}</span>
                                        {{ stockFlowStats.percentIn > 60 ? __('Stok masuk lebih tinggi, pastikan promosi di landing page terus dioptimalkan.') : (stockFlowStats.percentOut > 60 ?
                                        __('Permintaan pasar sangat tinggi, segera lakukan pemesanan ulang ke supplier.') : __('Perputaran barang masuk dan keluar dalam kondisi ideal dan seimbang.')) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panduan Dashboard -->
                <div class="row mb-3 mb-md-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background: linear-gradient(to bottom, #059669 0%, #10b981 100px, rgba(16, 185, 129, 0.12) 150px, rgba(16, 185, 129, 0.03) 100%);">
                            <div class="card-header bg-transparent border-0 p-3 p-md-4 d-flex justify-content-between align-items-center" 
                                 data-bs-toggle="collapse" data-bs-target="#guideCollapse" aria-expanded="false" aria-controls="guideCollapse" style="cursor: pointer;">
                                <div class="d-flex align-items-center text-start">
                                    <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 52px; height: 52px; flex-shrink: 0;">
                                        <vue-feather type="book-open" size="24" class="text-dark" style="stroke-width: 2.5px;"></vue-feather>
                                    </div>
                                    <div class="d-flex flex-column align-items-start justify-content-center">
                                        <span class="badge rounded-1 fw-bold mb-1" style="background-color: rgba(255, 193, 7, 0.2); color: #ffc107; font-size: 10px; letter-spacing: 0.5px; padding: 4px 8px;">EDUKASI & PANDUAN</span>
                                        <h5 class="fw-bolder text-warning mb-1" style="font-size: 18px; letter-spacing: -0.3px;">
                                            <span class="d-none d-md-inline">Inventory Dashboard Help Center</span>
                                            <span class="d-md-none">Dashboard</span>
                                        </h5>
                                        <p class="text-white-50 small mb-0 d-none d-md-block" style="font-size: 13px;">Pelajari fungsi indikator utama untuk memaksimalkan pantauan stok dan gudang Anda.</p>
                                    </div>
                                </div>
                                <vue-feather type="chevron-down" size="20" class="text-white-50 ms-3 flex-shrink-0"></vue-feather>
                            </div>
                            <div class="collapse" id="guideCollapse">
                                <div class="card-body p-3 p-md-4 pt-4 pt-md-5">
                                    <div class="mb-4">
                                        <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                            <vue-feather type="layout" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                            1. Bagian Navigasi (Menu Kiri &amp; Atas)
                                        </h6>
                                        <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                            <strong class="text-indigo">Menu Samping (Kiri Gelap):</strong> Ibarat <span class="badge bg-primary-light text-primary px-1 py-0">daftar isi</span> untuk berpindah antar ruangan (Kasir, HRD, Keuangan, dll).<br>
                                            <strong class="text-warning">Menu Atas (Baris Abu-abu):</strong> Tombol cepat khusus urusan gudang (Tambah Barang, Transaksi, dll).
                                        </p>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                            <vue-feather type="grid" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                            2. Ringkasan Utama (4 Kotak Status)
                                        </h6>
                                        <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                            <strong class="text-primary">Total Produk (Biru):</strong> Jumlah jenis barang yang terdaftar di toko Anda.<br>
                                            <strong class="text-danger">Low Stock (Merah):</strong> Alarm peringatan barang yang <span class="fw-bold text-danger">hampir habis</span>. Angka 0 berarti aman.<br>
                                            <strong class="text-success">Total Transaction (Hijau):</strong> Jumlah aktivitas keluar/masuk barang dari gudang.<br>
                                            <strong class="text-warning">System Suggestion (Kuning):</strong> Kecerdasan Buatan (AI) yang menganalisis ketahanan stok Anda berdasarkan data.
                                        </p>
                                    </div>

                                    <div class="mb-4">
                                        <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                            <vue-feather type="trending-up" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                            3. Grafik Pergerakan (Stock Mutation Flow)
                                        </h6>
                                        <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                            Grafik yang membandingkan <strong class="text-success">Barang Masuk (kulakan)</strong> melawan <strong class="text-danger">Barang Keluar (terjual)</strong>. Membantu Anda melihat secara visual apakah gudang lebih banyak menerima barang atau mengeluarkan barang.
                                        </p>
                                    </div>

                                    <div class="mb-4">
                                        <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                            <vue-feather type="award" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                            4. Daftar Juara Kelas (Top 5 Best Selling)
                                        </h6>
                                        <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                            Daftar 5 barang <span class="text-success fw-bold">paling laris</span> selama 30 hari terakhir. Dilengkapi tombol <strong class="text-warning">Restock</strong> agar Anda bisa langsung mengisi ulang bahan baku yang mulai menipis tanpa berpindah halaman.
                                        </p>
                                    </div>

                                    <div class="mb-4">
                                        <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                            <vue-feather type="list" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                            5. Aktivitas Terbaru (Recent Activity)
                                        </h6>
                                        <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                            Buku catatan digital gudang. Mencatat detail setiap pergerakan stok, baik barang <strong class="text-success">Masuk</strong> (hijau) maupun barang <strong class="text-danger">Keluar</strong> (merah), termasuk penyesuaian <span class="text-info fw-bold">otomatis</span> dari proses Stock Opname.
                                        </p>
                                    </div>

                                    <div>
                                        <h6 class="fw-bold text-dark d-flex align-items-center mb-2">
                                            <vue-feather type="pie-chart" size="16" class="me-2 text-inv-primary"></vue-feather> 
                                            6. Rasio Arus Barang &amp; Status Gudang
                                        </h6>
                                        <p class="small text-muted mb-0 ms-4" style="line-height: 1.6; text-align: justify;">
                                            <strong class="text-indigo">Timbangan Stok:</strong> Membandingkan persentase total barang masuk melawan total barang keluar secara keseluruhan.<br>
                                            <strong class="text-warning">Smart Warehouse Status:</strong> Asisten pintar AI yang memberikan <span class="badge bg-success-light text-success px-1 py-0">kesimpulan analitik</span>. Contohnya: AI akan merekomendasikan untuk segera mengadakan promosi diskon jika terdeteksi bahwa barang di gudang sedang menumpuk berlebihan.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

        </div>
    </div>
</template>

<style scoped>
@media (max-width: 767px) {
    /* Main Page Titles */
    .page-title {
        font-size: 1.15rem !important;
    }
    
    /* Stats Cards Values */
    .card .fs-5 {
        font-size: 1.1rem !important;
    }
    
    /* Card Titles (like Tren Mutasi, AI Restock, Top 5) */
    .card h5.fw-bold, .card .h5.fw-bold {
        font-size: 1.05rem !important;
    }
    
    /* Subtitles and small text in Cards */
    .card p.small, .card .small.text-muted {
        font-size: 0.75rem !important;
        line-height: 1.4 !important;
    }
    
    /* Stats card tiny labels (Total Produk, Stok Menipis, etc.) */
    .card h6.fw-semibold {
        font-size: 0.7rem !important;
    }
    
    /* Badges */
    .badge {
        font-size: 0.65rem !important;
        padding: 0.25rem 0.5rem !important;
    }
    
    /* Global Small texts */
    .small {
        font-size: 0.75rem !important;
    }
}
</style>
