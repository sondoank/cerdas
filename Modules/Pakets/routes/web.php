<?php

use Illuminate\Support\Facades\Route;
use Modules\Pakets\Http\Controllers\PaketsController;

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

Route::group(['middleware' => 'auth', 'prefix' => 'paket'], function () {
    Route::resource('list', PaketsController::class)->names('paket');
    // Route::post('/store', [PaketsController::class, 'store'])->name('paket.store');
    // Route::get('/edit', [PaketsController::class, 'edit'])->name('paket.edit');
    Route::any('/delete', [PaketsController::class, 'destroy'])->name('paket.delete');
});
