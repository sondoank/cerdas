<?php

use Illuminate\Support\Facades\Route;
use Modules\Landingpage\Http\Controllers\LandingpageController;

/*
 *--------------------------------------------------------------------------
 * API Routes
 *--------------------------------------------------------------------------
 *
 * Here is where you can register API routes for your application. These
 * routes are loaded by the RouteServiceProvider within a group which
 * is assigned the "api" middleware group. Enjoy building your API!
 *
*/

// Route::middleware(['auth:sanctum'])->group(function () {
// Route::apiResource('landingpage', LandingpageController::class)->names('landingpage');
Route::get('/prov', [LandingpageController::class, 'prov']);
Route::get('/kab', [LandingpageController::class, 'kab']);
Route::get('/kec', [LandingpageController::class, 'kec']);
// });
