<?php

use Illuminate\Support\Facades\Route;
use Modules\SmartCalculator\Http\Controllers\SmartCalculatorController;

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

Route::middleware(['auth'])->group(function () {
    Route::prefix('smart-calculator')->name('smart-calculator.')->group(function () {
        Route::get('/', [SmartCalculatorController::class, 'index'])->name('index');
        Route::get('/create', [SmartCalculatorController::class, 'create'])->name('create');
        Route::post('/', [SmartCalculatorController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [SmartCalculatorController::class, 'edit'])->name('edit');
        Route::put('/{id}', [SmartCalculatorController::class, 'update'])->name('update');
        Route::delete('/{id}', [SmartCalculatorController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/duplicate', [SmartCalculatorController::class, 'duplicate'])->name('duplicate');
        
        // AI route
        Route::post('/ai-template', [SmartCalculatorController::class, 'generateAiTemplate'])->name('ai-template');
    });
});
