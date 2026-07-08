<?php

use Illuminate\Support\Facades\Route;
use Modules\Whatsapp\Http\Controllers\CallbackController;
use Modules\Whatsapp\Http\Controllers\WhatsappController;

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

Route::middleware([])->prefix('v1')->group(function () {
    Route::post('/whatsapp', [CallbackController::class, 'index'])->name('whatsapp.api');
    Route::post('/whatsapp/status', [CallbackController::class, 'status'])->name('whatsapp.status');
    
    // Meta Cloud API Webhooks
    Route::get('/meta/webhook', [\Modules\Whatsapp\Http\Controllers\MetaWebhookController::class, 'verify']);
    Route::post('/meta/webhook', [\Modules\Whatsapp\Http\Controllers\MetaWebhookController::class, 'handle']);
    
    // Public Sending API
    Route::post('/send-template', [\Modules\Whatsapp\Http\Controllers\Api\MessageController::class, 'sendTemplate']);
    
    // Incoming Lead API
    Route::post('/incoming-lead', [\Modules\Whatsapp\Http\Controllers\Api\IncomingLeadController::class, 'store']);
});
