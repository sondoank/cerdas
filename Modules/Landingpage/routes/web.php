<?php

use Illuminate\Support\Facades\Route;
use Modules\Landingpage\Http\Controllers\LandingpageController;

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

Route::group(['middleware' => ['web', 'auth'], 'prefix' => 'landingpage'], function () {
    // Route::resource('landingpage', LandingpageController::class)->names('landingpage');
    Route::get('/', [LandingpageController::class, 'index'])->name('landingpage.index');
    Route::get('/form', [LandingpageController::class, 'form'])->name('landingpage.form');
    Route::post('/store', [LandingpageController::class, 'store'])->name('landingpage.store');
    Route::any('/delete', [LandingpageController::class, 'delete'])->name('landingpage.delete');
    Route::get('/{url}', [LandingpageController::class, 'lp'])->name('landingpage.lp');
    Route::get('/form/{url}', [LandingpageController::class, 'lpForm'])->name('landingpage.lpform');
});

// LANDING PAGE PRO ROUTES
Route::group(['middleware' => ['web', 'auth'], 'prefix' => 'landingpage-pro'], function () {
    Route::get('/', [\Modules\Landingpage\Http\Controllers\LandingpageProController::class, 'index'])->name('landingpage-pro.index');
    Route::get('/create', [\Modules\Landingpage\Http\Controllers\LandingpageProController::class, 'create'])->name('landingpage-pro.create');
    Route::post('/', [\Modules\Landingpage\Http\Controllers\LandingpageProController::class, 'store'])->name('landingpage-pro.store');
    Route::get('/{id}/edit', [\Modules\Landingpage\Http\Controllers\LandingpageProController::class, 'edit'])->name('landingpage-pro.edit');
    Route::post('/{id}/ai-design', [\Modules\Landingpage\Http\Controllers\LandingpageProController::class, 'generateAiDesign'])->name('landingpage-pro.ai-design');
    Route::match(['put', 'patch'], '/{id}', [\Modules\Landingpage\Http\Controllers\LandingpageProController::class, 'update'])->name('landingpage-pro.update');
    Route::delete('/{id}', [\Modules\Landingpage\Http\Controllers\LandingpageProController::class, 'destroy'])->name('landingpage-pro.destroy');
    Route::get('/{id}/duplicate', [\Modules\Landingpage\Http\Controllers\LandingpageProController::class, 'duplicate'])->name('landingpage-pro.duplicate');
});
// Public View for Pro Pages (Short URL)
Route::get('/p/{url}', [\Modules\Landingpage\Http\Controllers\LandingpageProController::class, 'publicView'])->name('landingpage-pro.public');
Route::post('/p/{url}/submit', [\Modules\Landingpage\Http\Controllers\LandingpageProFormController::class, 'submit'])->name('landingpage-pro.submit');

// Public View for Toko Pintar (Shop URL)
Route::get('/shop/{url}', [\Modules\Landingpage\Http\Controllers\LandingpageProController::class, 'publicView'])->name('toko-pintar.public');
Route::post('/shop/{url}/submit', [\Modules\Landingpage\Http\Controllers\LandingpageProFormController::class, 'submit'])->name('toko-pintar.submit');
Route::post('/shop/{url}/shipping-cost', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'calculateShippingCost'])->name('toko-pintar.shipping-cost');
Route::get('/shop/{url}/rajaongkir/provinces', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'getPublicRajaOngkirProvinces']);
Route::get('/shop/{url}/rajaongkir/cities', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'getPublicRajaOngkirCities']);
Route::post('/contact/save', [LandingpageController::class, 'contact']);

// TOKO PINTAR ROUTES
Route::group(['middleware' => ['web', 'auth'], 'prefix' => 'toko-pintar'], function () {
    Route::get('/', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'index'])->name('toko-pintar.index');
    Route::get('/design', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'design'])->name('toko-pintar.design');
    Route::get('/settings', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'settings'])->name('toko-pintar.settings');
    Route::post('/setup', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'setup'])->name('toko-pintar.setup');
    Route::post('/update', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'updateInfo'])->name('toko-pintar.update');
    Route::post('/wa-settings', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'updateWaSettings'])->name('toko-pintar.wa-settings');
    Route::post('/shipping-settings', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'updateShippingSettings'])->name('toko-pintar.shipping-settings');
    Route::post('/coupons-settings', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'updateCoupons'])->name('toko-pintar.coupons-settings');
    Route::get('/rajaongkir/provinces', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'getRajaOngkirProvinces']);
    Route::get('/rajaongkir/cities', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'getRajaOngkirCities']);
    Route::get('/theme/{id}', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'theme'])->name('toko-pintar.theme');
    Route::post('/theme/{id}', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'updateTheme'])->name('toko-pintar.theme.update');
    Route::post('/theme/preview/{id}', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'previewTheme'])->name('toko-pintar.theme.preview');
    
    // Simple Product Management
    Route::get('/products', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'products'])->name('toko-pintar.products');
    Route::post('/products', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'storeProduct'])->name('toko-pintar.products.store');
    Route::match(['post', 'put'], '/products/{id}', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'updateProduct'])->name('toko-pintar.products.update');
    Route::delete('/products/{id}', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'destroyProduct'])->name('toko-pintar.products.destroy');
    Route::post('/categories', [\Modules\Landingpage\Http\Controllers\TokoPintarController::class, 'storeCategory'])->name('toko-pintar.categories.store');
});
