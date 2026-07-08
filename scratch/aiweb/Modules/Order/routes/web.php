<?php

use Illuminate\Support\Facades\Route;
use Modules\Order\Http\Controllers\OrderController;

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

Route::group(['middleware' => 'auth'], function () {
    Route::resource('order', OrderController::class)->names('order');
    Route::post('langganan', [OrderController::class, 'langganan'])->name('order.langganan');
    Route::post('check-diskon', [OrderController::class, 'checkDiskon'])->name('order.check-diskon');
    Route::post('order/{id}/approve', [OrderController::class, 'approve'])->name('order.approve');
    Route::post('order/{id}/approve-upgrade', [OrderController::class, 'renewExtension'])->name('order.approve-upgrade');
    Route::get('/karantina', [OrderController::class, 'karantina'])->name('order.karantina');
    Route::get('/upgrade', [OrderController::class, 'upgradePage'])->name('order.upgrade');
});
Route::get('/order/status/{id}', [OrderController::class, 'status'])->name('order.status');
Route::post('/order/form-store', [OrderController::class, 'formstore'])->name('order.form-store');

use Modules\Order\Http\Controllers\PromoController;
Route::get('/promo-pelanggan-setia', [PromoController::class, 'index'])->name('promo.index');
Route::post('/promo-pelanggan-setia/checkout', [PromoController::class, 'checkout'])->name('promo.checkout');
