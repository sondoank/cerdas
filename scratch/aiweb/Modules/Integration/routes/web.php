<?php

use Illuminate\Support\Facades\Route;
use Modules\Integration\Http\Controllers\IntegrationController;
use Modules\Integration\Http\Controllers\DeveloperController;

Route::group(['middleware' => 'auth'], function () {
    Route::get('/integrasi', [IntegrationController::class, 'index'])->name('integration.index');
    Route::post('/integrasi', [IntegrationController::class, 'store'])->name('integration.store');
    Route::put('/integrasi/{id}', [IntegrationController::class, 'update'])->name('integration.update');
    Route::delete('/integrasi/{id}', [IntegrationController::class, 'destroy'])->name('integration.destroy');

    Route::get('/apikey', [DeveloperController::class, 'index'])->name('developer.index');
    Route::post('/apikey', [DeveloperController::class, 'store'])->name('developer.store');
    Route::delete('/apikey/{id}', [DeveloperController::class, 'destroy'])->name('developer.destroy');
});
