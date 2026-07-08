<?php

use Illuminate\Support\Facades\Route;
use Modules\Core\Http\Controllers\AuthController;
use Modules\Core\Http\Controllers\CoreController;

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

Route::group([], function () {
    Route::resource('core', CoreController::class)->names('core')->middleware(['auth', 'verified', 'profile.completed']);
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'submitLogin'])->name('login.submit');
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/forgot-password', [AuthController::class, 'forgetPassword'])->name('forget.password');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset.password');
    Route::get('/login/google', [AuthController::class, 'redirectToGoogle'])->name('login.google');
    Route::get('/login/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('login.google.callback');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'submitRegister'])->name('register.submit');

    Route::get('/email/verify', [AuthController::class, 'verificationNotice'])->middleware('auth')->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verificationVerify'])->middleware(['auth', 'signed'])->name('verification.verify');
    Route::post('/email/verification-notification', [AuthController::class, 'verificationSend'])->middleware(['auth', 'throttle:6,1'])->name('verification.send');

    Route::get('/complete-profile', [AuthController::class, 'showCompleteProfile'])->middleware(['auth', 'verified'])->name('complete-profile.show');
    Route::post('/complete-profile', [AuthController::class, 'submitCompleteProfile'])->middleware(['auth', 'verified'])->name('complete-profile.submit');
});
