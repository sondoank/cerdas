<?php

use App\Events\ChatUpdated;
use Illuminate\Support\Facades\Route;
use Modules\Whatsapp\Http\Controllers\ContactController;
use Modules\Whatsapp\Http\Controllers\CrmController;
use Modules\Whatsapp\Http\Controllers\WhatsappController;
use Modules\Whatsapp\Http\Controllers\MetaTemplateController;
use Modules\Whatsapp\Http\Controllers\MetaMediaController;
use Modules\Whatsapp\Http\Controllers\MetaLogController;
use Modules\Whatsapp\Http\Controllers\MetaCatalogController;
use Modules\Whatsapp\Http\Controllers\MetaFlowController;
use Modules\Whatsapp\Http\Controllers\MetaBroadcastController;
use Modules\Whatsapp\Http\Controllers\ClientPortalController;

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
    Route::get('/crm', [\App\Http\Controllers\CrmController::class, 'index'])->name('crm.index');
    Route::resource('whatsapp', WhatsappController::class)->names('whatsapp');
    Route::get('/crm/chat', [WhatsappController::class, 'chat'])->name('chat');
    Route::post('chat/store', [WhatsappController::class, 'storeChat'])->name('chat.store');
    Route::post('chat/send-template', [WhatsappController::class, 'sendCrmTemplate'])->name('chat.send-template');
    Route::post('chat/upload', [WhatsappController::class, 'uploadFile'])->name('chat.upload');
    Route::get('/chat/chats', [WhatsappController::class, 'chatsData']);
    Route::get('/chat/messages', [WhatsappController::class, 'messagesData']);
    Route::post('/chat/delete', [WhatsappController::class, 'deleteChat'])->name('chat.delete');
    Route::post('/chat/reminder/store', [WhatsappController::class, 'storeReminder'])->name('chat.reminder.store');
    Route::post('/chat/bulk-action', [WhatsappController::class, 'bulkAction'])->name('chat.bulk-action');
    Route::post('/chat/toggle-ai', [WhatsappController::class, 'toggleAi'])->name('chat.toggle-ai');
    Route::post('/chat/save-note', [WhatsappController::class, 'saveNote'])->name('chat.save-note');
    // Route::get('message', [WhatsappController::class, 'message'])->name('message');
    // Route::get('platform', [WhatsappController::class, 'platform'])->name('platform');
    Route::get('/crm/blast', [WhatsappController::class, 'blast'])->name('blast');
    Route::get('/crm/blast/create', [WhatsappController::class, 'createBlast'])->name('blast.create');
    Route::post('blast/store', [WhatsappController::class, 'storeBlast'])->name('blast.store');
    Route::get('/crm/blast/draft', [WhatsappController::class, 'draftBlast'])->name('blast.draft');
    Route::any('blast/hapus', [WhatsappController::class, 'hapusBlast'])->name('blast.hapus');
    Route::any('blast/proses', [WhatsappController::class, 'prosesBlast'])->name('blast.proses');
    Route::any('blast/pause', [WhatsappController::class, 'pauseBlast'])->name('blast.pause');
    // Route::get('/test-broadcast', function () {
    //     event(new ChatUpdated(8));
    //     return 'Broadcast sent';
    // });
    Route::get('/crm/contact', [ContactController::class, 'index'])->name('contact.index');
    Route::get('/crm/contact/create', [ContactController::class, 'create'])->name('contact.create');
    Route::post('/crm/contact/store', [ContactController::class, 'store'])->name('contact.store');
    Route::get('/crm/contact/edit', [ContactController::class, 'edit'])->name('contact.edit');
    Route::get('/crm/contact/detail', [ContactController::class, 'getDetail'])->name('contact.detail');
    Route::post('/crm/contact/delete', [ContactController::class, 'delete'])->name('contact.delete');
    Route::post('/crm/contact/update-category', [ContactController::class, 'updateCategory'])->name('contact.updateCategory');
    Route::post('/crm/contact/bulk-delete', [ContactController::class, 'bulkDelete'])->name('contact.bulkDelete');
    Route::post('/crm/contact/bulk-update-category', [ContactController::class, 'bulkUpdateCategory'])->name('contact.bulkUpdateCategory');
    Route::get('/crm/contact/export', [ContactController::class, 'export'])->name('contact.export');
    Route::post('/crm/contact/export', [ContactController::class, 'exportPost'])->name('contact.export.post');
    // schedules
    Route::get('/crm/schedule', [CrmController::class, 'schedule'])->name('schedule');
    Route::get('/crm/schedule/create', [CrmController::class, 'createSchedule'])->name('schedule.create');
    Route::post('/crm/schedule/store', [CrmController::class, 'storeSchedule'])->name('schedule.store');
    Route::get('/crm/schedule/edit', [CrmController::class, 'editSchedule'])->name('schedule.edit');
    Route::any('/crm/schedule/delete', [CrmController::class, 'deleteSchedule'])->name('schedule.delete');
    // berkala
    Route::get('/crm/continous', [CrmController::class, 'continous'])->name('continous');
    Route::get('/crm/continous/create', [CrmController::class, 'createContinous'])->name('continous.create');
    Route::post('/crm/continous/store', [CrmController::class, 'storeContinous'])->name('continous.store');
    Route::get('/crm/continous/edit', [CrmController::class, 'editContinous'])->name('continous.edit');
    Route::any('/crm/continous/delete', [CrmController::class, 'deleteContinous'])->name('continous.delete');

    // Message Templates
    Route::get('/crm/templates/list', [\Modules\Whatsapp\Http\Controllers\TemplateController::class, 'list'])->name('templates.list');
    Route::get('/crm/templates', [\Modules\Whatsapp\Http\Controllers\TemplateController::class, 'index'])->name('templates.index');
    Route::post('/crm/templates/store', [\Modules\Whatsapp\Http\Controllers\TemplateController::class, 'store'])->name('templates.store');
    Route::put('/crm/templates/update/{id}', [\Modules\Whatsapp\Http\Controllers\TemplateController::class, 'update'])->name('templates.update');
    Route::delete('/crm/templates/delete/{id}', [\Modules\Whatsapp\Http\Controllers\TemplateController::class, 'destroy'])->name('templates.destroy');

    // Meta (Official) WOM Menu & Analytics
    Route::get('/wom/analytics', [MetaTemplateController::class, 'analytics'])->name('wom.analytics');

    // Meta (Official) Templates
    Route::get('/crm/meta-templates', [MetaTemplateController::class, 'index'])->name('meta-templates.index');
    Route::post('/crm/meta-templates/sync', [MetaTemplateController::class, 'sync'])->name('meta-templates.sync');

    // Meta Media
    Route::get('/crm/meta-media', [MetaMediaController::class, 'index'])->name('meta-media.index');
    Route::post('/crm/meta-media/upload', [MetaMediaController::class, 'upload'])->name('meta-media.upload');
    Route::delete('/crm/meta-media/{id}', [MetaMediaController::class, 'destroy'])->name('meta-media.destroy');

    // Meta Logs
    Route::get('/crm/meta-logs', [MetaLogController::class, 'index'])->name('meta-logs.index');
    Route::get('/crm/meta-logs/{id}', [MetaLogController::class, 'show'])->name('meta-logs.show');

    // Meta Catalogs
    Route::get('/crm/meta-catalogs', [MetaCatalogController::class, 'index'])->name('meta-catalogs.index');
    Route::post('/crm/meta-catalogs', [MetaCatalogController::class, 'store'])->name('meta-catalogs.store');
    Route::put('/crm/meta-catalogs/{id}', [MetaCatalogController::class, 'update'])->name('meta-catalogs.update');
    Route::delete('/crm/meta-catalogs/{id}', [MetaCatalogController::class, 'destroy'])->name('meta-catalogs.destroy');

    // Meta Flows
    Route::get('/crm/meta-flows', [MetaFlowController::class, 'index'])->name('meta-flows.index');
    Route::post('/crm/meta-flows', [MetaFlowController::class, 'store'])->name('meta-flows.store');
    Route::delete('/crm/meta-flows/{id}', [MetaFlowController::class, 'destroy'])->name('meta-flows.destroy');

    // Meta Broadcast (Official)
    Route::get('/wom/broadcast', [MetaBroadcastController::class, 'index'])->name('wom.broadcast');
    Route::get('/wom/broadcast/create', [MetaBroadcastController::class, 'create'])->name('wom.broadcast.create');
    Route::post('/wom/broadcast/store', [MetaBroadcastController::class, 'store'])->name('wom.broadcast.store');
    Route::delete('/wom/broadcast/{id}', [MetaBroadcastController::class, 'destroy'])->name('wom.broadcast.destroy');

    Route::get('/crm/analytics', [MetaTemplateController::class, 'analytics'])->name('meta.analytics');

    // Activity Logs
    Route::get('/crm/logs', [\Modules\Whatsapp\Http\Controllers\ActivityLogController::class, 'index'])->name('logs.index');

    // Mobile Agent Management
    Route::get('/crm/mobile-agent', [WhatsappController::class, 'mobileAgent'])->name('mobile-agent.index');
    Route::post('/crm/mobile-agent/delete', [WhatsappController::class, 'deleteMobileAgent'])->name('mobile-agent.delete');

    // Dynamic region loading for blast form
    Route::get('/api/kabupaten', function () {
        $provinceId = request('province_id');
        if (!$provinceId) return response()->json([]);
        $userId = \Illuminate\Support\Facades\Auth::id();
        $regions = \App\Models\Contact::getActiveRegions($userId);
        return response()->json($regions['kabupaten']->where('province_id', $provinceId)->values());
    })->name('api.kabupaten');
    
    Route::get('/api/kecamatan', function () {
        $regencyId = request('regency_id');
        if (!$regencyId) return response()->json([]);
        $userId = \Illuminate\Support\Facades\Auth::id();
        $regions = \App\Models\Contact::getActiveRegions($userId);
        return response()->json($regions['kecamatan']->where('regency_id', $regencyId)->values());
    })->name('api.kecamatan');

    // Client Portal Sync
    Route::get('/client/portal/templates', [ClientPortalController::class, 'templates'])->name('client.portal.templates');
    Route::get('/client/portal/templates/create', [ClientPortalController::class, 'createTemplate'])->name('client.portal.templates.create');
    Route::post('/client/portal/templates/store', [ClientPortalController::class, 'storeTemplate'])->name('client.portal.templates.store');
    Route::post('/client/portal/templates/sync', [ClientPortalController::class, 'syncTemplates'])->name('client.portal.templates.sync');
    Route::post('/client/portal/device/sync', [ClientPortalController::class, 'syncDevice'])->name('client.portal.device.sync');
    Route::get('/client/portal/campaign/history', [ClientPortalController::class, 'campaignHistory'])->name('client.portal.campaign.history');
    Route::get('/client/portal/campaign/detail', [ClientPortalController::class, 'campaignDetail'])->name('client.portal.campaign.detail');
    Route::post('/client/portal/campaign/retry', [ClientPortalController::class, 'retryFailed'])->name('client.portal.campaign.retry');
    Route::get('/client/portal/campaign/export', [ClientPortalController::class, 'exportReport'])->name('client.portal.campaign.export');
    Route::get('/client/portal/transactions', [ClientPortalController::class, 'transactionHistory'])->name('client.portal.transactions');

    Route::post('/client/portal/campaign/test', [ClientPortalController::class, 'campaignTest'])->name('client.portal.campaign.test');
    Route::get('/client/portal/profile', [ClientPortalController::class, 'profile'])->name('client.portal.profile');
    Route::post('/client/portal/profile/update', [ClientPortalController::class, 'updateProfile'])->name('client.portal.profile.update');
    Route::post('/client/portal/profile/password', [ClientPortalController::class, 'updatePassword'])->name('client.portal.profile.password');
    Route::get('/client/portal/otp', [ClientPortalController::class, 'otpSettings'])->name('client.portal.otp.settings');
    Route::post('/client/portal/otp/update', [ClientPortalController::class, 'updateOtpSettings'])->name('client.portal.otp.update');
    Route::post('/client/portal/otp/key', [ClientPortalController::class, 'generateApiKey'])->name('client.portal.otp.key');
    Route::post('/client/portal/otp/seed-templates', [ClientPortalController::class, 'seedOtpTemplates'])->name('client.portal.otp.seed');
    Route::post('/client/portal/otp/test-send', [ClientPortalController::class, 'testSendOtp'])->name('client.portal.otp.test');
});

