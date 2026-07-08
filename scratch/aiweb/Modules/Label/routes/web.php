<?php

use Illuminate\Support\Facades\Route;
use Modules\Label\Http\Controllers\LabelController;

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

Route::group(['auth' => 'middleware', 'prefix' => 'label'], function () {
    // Route::get('/', [LabelController::class, 'index'])->name('label.index');
    // Route::get('/form', [LabelController::class, 'form'])->name('label.form');
    // Route::post('/store', [LabelController::class, 'store'])->name('label.store');
    // Route::any('/delete', [LabelController::class, 'destroy'])->name('label.destroy');
    //
    Route::post('/change', [LabelController::class, 'change'])->name('label.change');
    Route::get('/edit', [LabelController::class, 'edit'])->name('label.edit');
});
