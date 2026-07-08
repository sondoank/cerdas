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

Route::group(['auth' => 'landingpage', 'prefix' => 'landingpage'], function () {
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
    Route::match(['put', 'patch'], '/{id}', [\Modules\Landingpage\Http\Controllers\LandingpageProController::class, 'update'])->name('landingpage-pro.update');
    Route::delete('/{id}', [\Modules\Landingpage\Http\Controllers\LandingpageProController::class, 'destroy'])->name('landingpage-pro.destroy');
    Route::get('/{id}/duplicate', [\Modules\Landingpage\Http\Controllers\LandingpageProController::class, 'duplicate'])->name('landingpage-pro.duplicate');
});
// Public View for Pro Pages (Short URL)
Route::get('/p/{url}', [\Modules\Landingpage\Http\Controllers\LandingpageProController::class, 'publicView'])->name('landingpage-pro.public');

// API route for form submission (Landing Page Pro)
Route::post('/p/{url}/submit', [\Modules\Landingpage\Http\Controllers\LandingpageProFormController::class, 'submit'])->name('landingpage-pro.submit');

Route::post('/contact/save', [LandingpageController::class, 'contact']);
