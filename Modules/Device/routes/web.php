<?php

use Illuminate\Support\Facades\Route;
use Modules\Device\Http\Controllers\DeviceController;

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
    Route::resource('device', DeviceController::class)->names('device');
    Route::get('/device/{id}/status', [DeviceController::class, 'getStatus'])->name('device.status');
    Route::match(['get', 'post'], '/device/{id}/option', [DeviceController::class, 'option'])->name('device.option');
    Route::post('/device/{id}/except-phone', [DeviceController::class, 'exceptNumber'])->name('device.except-number');
    Route::get('/device/{id}/get-categories', [DeviceController::class, 'getCategories'])->name('device.get-categories');
    Route::post('/device/{id}/sync-category', [DeviceController::class, 'syncCategory'])->name('device.sync-category');
    Route::post('/device/{id}/ban-contact', [DeviceController::class, 'banContact'])->name('device.ban-contact');
    Route::get('/device/{id}/get-groups', [DeviceController::class, 'getGroups'])->name('device.get-groups');
    Route::get('device/{id}/get-group-participants', [DeviceController::class, 'getGroupParticipants'])->name('device.get-group-participants');
    Route::post('device/{id}/status-reply', [DeviceController::class, 'updateStatusReply'])->name('device.status-reply');
    Route::post('device/{id}/read-story', [DeviceController::class, 'updateReadStory'])->name('device.read-story');

    // route activate
    Route::post('device/{id}/activate', [DeviceController::class, 'activate'])->name('device.activate');
    Route::post('update-ai', [DeviceController::class, 'updateAI'])->name('device.update-ai');
    Route::post('update-all-ai', [DeviceController::class, 'updateGlobalAi'])->name('device.update-all-ai');
    Route::post('update-all-ads', [DeviceController::class, 'updateGlobalAds'])->name('device.update-all-ads');
    Route::post('update-all-media', [DeviceController::class, 'updateGlobalMedia'])->name('device.update-all-media');
});
