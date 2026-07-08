<?php

use Illuminate\Support\Facades\Route;
use Modules\Production\Http\Controllers\ProductionController;
use Modules\Production\Http\Controllers\ProductionBomController;

Route::middleware(['web', 'auth'])->group(function () {
    Route::resource('production', ProductionController::class)->names('production');
    Route::post('production/{production}/status', [ProductionController::class, 'updateStatus'])->name('production.updateStatus');
    Route::post('production/sync-ads', [ProductionController::class, 'syncToAds'])->name('production.sync_ads');
    
    Route::resource('production-boms', ProductionBomController::class)->names('production.boms');
});
