<?php

use App\Http\Controllers\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('/v1')->group(function () {
    Route::any('/daftar-seminar', [ApiController::class, 'storeSeminar'])->name('store-seminar');
    Route::any('/daftar-order', [ApiController::class, 'dataOrder'])->name('data-order');

    Route::get('/data-paket', [ApiController::class, 'dataPaket'])->name('data-paket');
    Route::get('/cek-seminar', [ApiController::class, 'cekSeminar'])->name('cek-seminar');
    Route::post('/send-otp', [\Modules\Whatsapp\Http\Controllers\Api\OtpController::class, 'sendOtp'])->name('api.send-otp');
});

// Platform Profile System API Routes
Route::middleware('auth:sanctum')->group(function () {
    // Content Adaptation
    Route::post('/content/adapt', [App\Http\Controllers\API\ContentAdapterController::class, 'adapt']);
    
    // Platform Profiles
    Route::get('/platforms', [App\Http\Controllers\API\PlatformProfileController::class, 'index']);
    Route::get('/platforms/{key}', [App\Http\Controllers\API\PlatformProfileController::class, 'show']);
    Route::get('/platforms/{key}/recipe', [App\Http\Controllers\API\PlatformProfileController::class, 'getRecipe']);

});

Route::post('/midtrans/callback', [\Modules\Users\Http\Controllers\TopupController::class, 'callback']);

// Mobile Agent API Routes
Route::post('/login', [App\Http\Controllers\API\MobileAgentController::class, 'login']);
Route::post('/v1/agent/login', [App\Http\Controllers\API\MobileAgentController::class, 'login']);

Route::middleware('auth:sanctum')->prefix('/v1/agent')->group(function () {
    Route::get('/tasks', [App\Http\Controllers\API\MobileAgentController::class, 'getTasks']);
    Route::post('/report', [App\Http\Controllers\API\MobileAgentController::class, 'reportTask']);
});
Route::prefix('/v1')->group(function () {
    Route::get('/regions/provinces', [App\Http\Controllers\Api\RegionController::class, 'provinces']);
    Route::get('/regions/cities/{province_id}', [App\Http\Controllers\Api\RegionController::class, 'cities']);
    Route::get('/regions/districts/{city_id}', [App\Http\Controllers\Api\RegionController::class, 'districts']);
    Route::get('/regions/villages/{district_id}', [App\Http\Controllers\Api\RegionController::class, 'villages']);
});

Route::get('/tutorials/all', function () {
    return response()->json(\Modules\Tutorial\Models\Tutorial::all());
});
