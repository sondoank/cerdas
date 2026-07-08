<?php

use Illuminate\Support\Facades\Route;
use Modules\Users\Http\Controllers\UsersController;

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
    Route::resource('users', UsersController::class)->names('users');
    Route::get('profile', [UsersController::class, 'profile'])->name('profile');
    Route::post('save-profile', [UsersController::class, 'saveprofile'])->name('save-profile');
    Route::post('save-avatar', [UsersController::class, 'saveAvatar'])->name('save-avatar');
    Route::post('/ref/activate', [UsersController::class, 'activate'])->name('activate');
    Route::post('/change-password', [UsersController::class, 'changePassword'])->name('change-password');
    Route::post('/activate-lp', [UsersController::class, 'aktivLp'])->name('aktiv-lp');
    Route::post('/users/topup', [UsersController::class, 'topup'])->name('users.topup');
    Route::post('/users/upgrade', [UsersController::class, 'upgrade'])->name('users.upgrade');

});
