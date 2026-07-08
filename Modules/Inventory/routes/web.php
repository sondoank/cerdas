<?php

use Illuminate\Support\Facades\Route;
use Modules\Inventory\Http\Controllers\InventoryController;

Route::group(['prefix' => 'inventory', 'middleware' => ['auth']], function () {
    Route::get('/', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/products', [InventoryController::class, 'products'])->name('inventory.products');
    Route::get('/transactions', [InventoryController::class, 'transactions'])->name('inventory.transactions');
    Route::get('/promotions', [InventoryController::class, 'promotions'])->name('inventory.promotions');
    Route::get('/suppliers', [InventoryController::class, 'suppliers'])->name('inventory.suppliers');
    Route::get('/settings', [InventoryController::class, 'settings'])->name('inventory.settings');
    Route::post('/settings', [InventoryController::class, 'updateSettings'])->name('inventory.settings.update');

    // Product CRUD
    Route::post('/products/bulk-delete', [InventoryController::class, 'bulkDestroyProducts'])->name('inventory.products.bulk_destroy');
    Route::get('/products/export', [InventoryController::class, 'exportProductsExcel'])->name('inventory.products.export');
    Route::post('/products/import', [InventoryController::class, 'importProductsExcel'])->name('inventory.products.import');
    Route::get('/products/template', [InventoryController::class, 'downloadTemplateExcel'])->name('inventory.products.template');
    Route::get('/products/{id}/print-barcode', [InventoryController::class, 'printBarcode'])->name('inventory.products.print_barcode');
    Route::get('/products/{id}/history', [InventoryController::class, 'productStockHistory'])->name('inventory.products.history');
    Route::post('/products', [InventoryController::class, 'storeProduct'])->name('inventory.products.store');
    Route::post('/products/generate-description', [InventoryController::class, 'generateDescription'])->name('inventory.products.generate_description');
    Route::post('/products/generate-po', [InventoryController::class, 'generatePo'])->name('inventory.products.generate_po');
    Route::post('/products/generate-dead-stock-promo', [InventoryController::class, 'generateDeadStockPromo'])->name('inventory.products.generate_dead_stock_promo');
    Route::put('/products/{id}', [InventoryController::class, 'updateProduct'])->name('inventory.products.update');
    Route::delete('/products/{id}', [InventoryController::class, 'destroyProduct'])->name('inventory.products.destroy');

    // Supplier CRUD
    Route::get('/suppliers/export', [InventoryController::class, 'exportSuppliersExcel'])->name('inventory.suppliers.export');
    Route::post('/suppliers/import', [InventoryController::class, 'importSuppliersExcel'])->name('inventory.suppliers.import');
    Route::get('/suppliers/template', [InventoryController::class, 'downloadSupplierTemplateExcel'])->name('inventory.suppliers.template');
    Route::post('/suppliers', [InventoryController::class, 'storeSupplier'])->name('inventory.suppliers.store');
    Route::put('/suppliers/{id}', [InventoryController::class, 'updateSupplier'])->name('inventory.suppliers.update');
    Route::delete('/suppliers/{id}', [InventoryController::class, 'destroySupplier'])->name('inventory.suppliers.destroy');

    // Transaction Mutations
    Route::get('/transactions/export', [InventoryController::class, 'exportTransactionsExcel'])->name('inventory.transactions.export');
    Route::post('/transactions', [InventoryController::class, 'storeTransaction'])->name('inventory.transactions.store');
    Route::post('/transfer', [InventoryController::class, 'transferStock'])->name('inventory.transfer.store');
    
    // Sync to ADS
    Route::post('/sync-ads', [InventoryController::class, 'syncToAds'])->name('inventory.sync_ads');

    // Warehouse Management
    Route::post('/warehouses', [InventoryController::class, 'storeWarehouse'])->name('inventory.warehouses.store');
    Route::delete('/warehouses/{id}', [InventoryController::class, 'destroyWarehouse'])->name('inventory.warehouses.destroy');
});
