<?php

use Illuminate\Support\Facades\Route;
use Modules\Diskon\Http\Controllers\DiskonController;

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

Route::group(['middleware' => 'auth', 'prefix' => 'diskon'], function () {
    // Route::resource('diskon', DiskonController::class)->names('diskon');
    Route::get('/', [DiskonController::class, 'index'])->name('diskon.index');
    Route::get('/form', [DiskonController::class, 'form'])->name('diskon.form');
    Route::post('/store', [DiskonController::class, 'store'])->name('diskon.store');
    Route::any('/delete', [DiskonController::class, 'delete'])->name('diskon.delete');
});
