<?php

use Illuminate\Support\Facades\Route;
use Modules\SettingAi\Http\Controllers\SettingAiController;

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
    Route::post('setting-ai/optimize', [SettingAiController::class, 'optimize'])->name('settingai.optimize');
    Route::resource('setting-ai', SettingAiController::class)->names('settingai')->middleware('auth');
    Route::resource('ai-api-key', Modules\SettingAi\Http\Controllers\AiApiKeyController::class)->names('aiapikey')->middleware('auth');
    
    // AMS Routes
    Route::get('ams', [Modules\SettingAi\Http\Controllers\AMSController::class, 'index'])->name('ams.index');
    Route::post('ams/generate', [Modules\SettingAi\Http\Controllers\AMSController::class, 'generate'])->name('ams.generate');
});
