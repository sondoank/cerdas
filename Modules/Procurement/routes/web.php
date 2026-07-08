<?php

use Illuminate\Support\Facades\Route;
use Modules\Procurement\Http\Controllers\ProcurementController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['web', 'auth'])->group(function () {
    Route::prefix('procurement')->group(function() {
        Route::get('/', [ProcurementController::class, 'index'])->name('procurement.index');
        Route::get('/create', [ProcurementController::class, 'create'])->name('procurement.create');
        Route::post('/', [ProcurementController::class, 'store'])->name('procurement.store');
        Route::post('/goods-receipt', [\Modules\Procurement\Http\Controllers\GoodsReceiptController::class, 'store'])->name('procurement.goods_receipt.store');
        Route::get('/{id}', [ProcurementController::class, 'show'])->name('procurement.show');
        Route::put('/{id}', [ProcurementController::class, 'update'])->name('procurement.update');
        Route::post('/{id}/upload-docs', [ProcurementController::class, 'uploadDocuments']);
        Route::post('/{id}/approve', [ProcurementController::class, 'approve']);
    });
    
    Route::resource('suppliers', \Modules\Procurement\Http\Controllers\SupplierController::class)->names('suppliers');
});
