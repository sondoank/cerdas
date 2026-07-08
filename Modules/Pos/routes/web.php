<?php

use Illuminate\Support\Facades\Route;
use Modules\Pos\Http\Controllers\PosController;

/*
|--------------------------------------------------------------------------
| Web Routes - POS Module
|--------------------------------------------------------------------------
|
| Admin routes: manage registers, view history
| Public cashier routes: access via unique token
|
*/

// Admin Routes (authenticated users manage their registers)
Route::middleware(['auth', 'verified'])->group(function () {
    // POS AI Admin Routes
    Route::post('/pos/ai/dashboard-insight', [\Modules\Pos\Http\Controllers\PosAiController::class, 'dashboardInsight'])->name('pos.ai.dashboard_insight');
    Route::post('/pos/ai/generate-promo', [\Modules\Pos\Http\Controllers\PosAiController::class, 'generatePromo'])->name('pos.ai.generate_promo');
    Route::post('/pos/ai/loyalty-insight', [\Modules\Pos\Http\Controllers\PosAiController::class, 'loyaltyInsight'])->name('pos.ai.loyalty_insight');
    Route::post('/pos/ai/search-nlp', [\Modules\Pos\Http\Controllers\PosAiController::class, 'searchNlp'])->name('pos.ai.search_nlp');
    
    // POS Reporting Dashboard (Landing Page)
    Route::get('/pos', [PosController::class, 'dashboard'])->name('pos.dashboard');
    
    // Registers Management
    Route::get('/pos/registers', [PosController::class, 'index'])->name('pos.index');

    // Create new register
    Route::post('/pos/registers', [PosController::class, 'store'])->name('pos.registers.store');

    // Delete a register
    Route::delete('/pos/registers/{register}', [PosController::class, 'destroy'])->name('pos.registers.destroy');

    // Regenerate token/link for a register
    Route::post('/pos/registers/{register}/regenerate-token', [PosController::class, 'regenerateToken'])->name('pos.registers.regenerate-token');

    // Register closed sessions history
    Route::get('/pos/registers/{register}/sessions', [PosController::class, 'registerSessions'])->name('pos.registers.sessions');

    // Session history (AJAX)
    Route::get('/pos/sessions/{sessionId}/history', [PosController::class, 'sessionHistory'])->name('pos.session.history');

    // Close session (admin can also close)
    Route::get('/pos/session/summary', [PosController::class, 'sessionSummary'])->name('pos.session.summary');
    Route::post('/pos/session/close', [PosController::class, 'closeSession'])->name('pos.session.close');

    // Global POS settings page
    Route::get('/pos/settings', [PosController::class, 'settings'])->name('pos.settings.index');

    // Update global POS settings
    Route::post('/pos/settings', [PosController::class, 'updateSettings'])->name('pos.settings.update');

    // Promotions management
    Route::get('/pos/promotions', [PosController::class, 'promotions'])->name('pos.promotions.index');
    Route::post('/pos/promotions', [PosController::class, 'storePromotion'])->name('pos.promotions.store');
    Route::put('/pos/promotions/{promotion}', [PosController::class, 'updatePromotion'])->name('pos.promotions.update');
    Route::delete('/pos/promotions/{promotion}', [PosController::class, 'destroyPromotion'])->name('pos.promotions.destroy');
    Route::patch('/pos/promotions/{promotion}/toggle', [PosController::class, 'togglePromotion'])->name('pos.promotions.toggle');
});

// Cashier Routes (accessed via unique token — no auth required)
Route::group([], function () {
    // The unique terminal URL for each register
    Route::get('/pos/register/{token}', [PosController::class, 'terminal'])->name('pos.terminal');
    
    // Customer Facing Display for a register
    Route::get('/pos/register/{token}/display', [PosController::class, 'customerDisplay'])->name('pos.customer_display');

    // Kitchen / Order Fulfillment Display for a register (Legacy/Per Register)
    Route::get('/pos/register/{token}/kitchen', [PosController::class, 'kitchenDisplay'])->name('pos.kitchen_display');

    // Global Centralized Kitchen Display
    Route::get('/pos/kitchen/{kitchenToken}', [PosController::class, 'globalKitchenDisplay'])->name('pos.global_kitchen');
    Route::get('/pos/api/kitchen/{kitchenToken}/pending', [PosController::class, 'getPendingKitchenOrders'])->name('pos.kitchen.api.pending');
    Route::post('/pos/api/kitchen/{kitchenToken}/status', [PosController::class, 'updateKitchenOrderStatus'])->name('pos.kitchen.api.status');
    
    Route::post('/pos/api/customer/check', [PosController::class, 'checkCustomerByPhone'])->name('pos.customer.check');

    // POS AI Cashier Routes
    Route::post('/pos/ai/recommendation', [\Modules\Pos\Http\Controllers\PosAiController::class, 'recommendation'])->name('pos.ai.recommendation');

    // Open a session (cashier checks in)
    Route::post('/pos/session/open', [PosController::class, 'openSession'])->name('pos.session.open');

    // Checkout (requires active session_id sent from frontend)
    Route::post('/pos/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
    Route::post('/pos/save-contact', [PosController::class, 'saveCustomerContact'])->name('pos.save_contact');
    Route::post('/pos/check-customer-points', [PosController::class, 'checkCustomerPoints'])->name('pos.check_points');

    // Hold Bill (Save to Draft)
    Route::post('/pos/cart/hold', [PosController::class, 'holdBill'])->name('pos.cart.hold');

    // Load Drafts (Queue)
    Route::get('/pos/cart/drafts', [PosController::class, 'loadDrafts'])->name('pos.cart.drafts');

    // Transaction History for active session (Reprint)
    Route::get('/pos/history', [PosController::class, 'transactionHistory'])->name('pos.history');

    // Manage Table Status
    Route::post('/pos/tables/{table}/status', [PosController::class, 'updateTableStatus'])->name('pos.tables.update-status');
    Route::post('/pos/tables/sync', [PosController::class, 'syncTables'])->name('pos.tables.sync');

    // Refund a transaction
    Route::post('/pos/refund/{cartId}', [PosController::class, 'refund'])->name('pos.refund');

    // E-Menu (QR Ordering)
    Route::get('/pos/checkin/{storeToken}', [PosController::class, 'checkInPage'])->name('pos.emenu.checkin_page');
    Route::post('/pos/api/checkin/{storeToken}', [PosController::class, 'processCheckIn'])->name('pos.emenu.checkin_process');
    Route::get('/pos/menu/{storeToken}', [PosController::class, 'eMenu'])->name('pos.emenu');
    Route::get('/pos/api/menu/{storeToken}/customer/{phone}', [PosController::class, 'getCustomerByPhone'])->name('pos.emenu.customer');
    Route::post('/pos/api/menu/{storeToken}/submit', [PosController::class, 'submitEMenuOrder'])->name('pos.emenu.submit');
});

