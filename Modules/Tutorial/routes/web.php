<?php

use Illuminate\Support\Facades\Route;
use Modules\Tutorial\Http\Controllers\TutorialController;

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

Route::group(['auth' => 'middleware', 'prefix' => 'tutorial'], function () {
    Route::get('/', [TutorialController::class, 'index'])->name('tutorial');
    Route::get('/create', [TutorialController::class, 'create'])->name('tutorial.create');
    Route::post('/store', [TutorialController::class, 'store'])->name('tutorial.store');
    Route::get('/edit', [TutorialController::class, 'edit'])->name('tutorial.edit');
    Route::any('/delete', [TutorialController::class, 'delete'])->name('tutorial.delete');
});
