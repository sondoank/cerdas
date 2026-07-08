<?php

use Illuminate\Support\Facades\Route;
use Modules\Asset\Http\Controllers\AssetController;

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

Route::group(['middleware' => ['web', 'auth']], function () {
    Route::get('asset/export/excel', [AssetController::class, 'exportExcel'])->name('asset.export.excel');
    Route::get('asset/export/pdf', [AssetController::class, 'exportPdf'])->name('asset.export.pdf');
    Route::get('asset/print/label', [AssetController::class, 'printLabel'])->name('asset.print.label');
    Route::get('asset/api/labels', [AssetController::class, 'getLabels'])->name('asset.api.labels');
    Route::get('asset/audit', [AssetController::class, 'auditPage'])->name('asset.audit.page');
    Route::post('asset/audit/submit', [AssetController::class, 'auditAsset'])->name('asset.audit.submit');
    Route::post('asset/{id}/maintenance', [AssetController::class, 'storeMaintenance'])->name('asset.maintenance.store');
    Route::post('asset/{id}/assignment', [AssetController::class, 'storeAssignment'])->name('asset.assignment.store');
    Route::post('asset/predict-salvage', [AssetController::class, 'predictSalvageValue'])->name('asset.predict.salvage');
    Route::post('asset/scan-receipt', [AssetController::class, 'scanReceipt'])->name('asset.scan.receipt');
    Route::post('asset/predict-market-value', [AssetController::class, 'predictMarketValue'])->name('asset.predict.market.value');
    Route::post('asset/predict-maintenance', [AssetController::class, 'predictMaintenance'])->name('asset.predict.maintenance');
    Route::post('asset/settings', [AssetController::class, 'updateSettings'])->name('asset.settings.update');
    Route::resource('asset', AssetController::class)->names('asset');
});

Route::group(['middleware' => ['web']], function () {
    Route::get('scan/asset/{id}', [AssetController::class, 'scanResult'])->name('asset.scan.result');
    Route::post('scan/asset/verify-pin', [AssetController::class, 'verifyScanPin'])->name('asset.scan.verify.pin');
});
