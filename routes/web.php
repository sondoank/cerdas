<?php

use App\Helpers\Gemini;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\DashboardController;
use App\Models\Menu;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SSOController;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use App\Http\Controllers\Auth\GoogleAuthController;
use Modules\Order\Http\Controllers\OrderController;
use Modules\Whatsapp\Http\Controllers\ClientPortalController;

Route::get('/set-locale/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'id'])) {
        session(['locale' => $locale]);
    }
    return back();
})->name('set-locale');


// Subdomain Routing for Official WA
Route::domain('official.aiwhat.in')->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });
});

// Portal Client for Blast & OTP Service
Route::domain('portal.aiwhat.in')->group(function () {
    Route::middleware(['auth', 'portal.access'])->group(function () {
        Route::get('/', [ClientPortalController::class, 'dashboard'])->name('client.portal.dashboard');
        Route::get('/dashboard', function() {
            return redirect()->route('client.portal.dashboard');
        });
        Route::get('/campaign/create', [ClientPortalController::class, 'createCampaign'])->name('client.portal.campaign.create');
        Route::post('/campaign/store', [ClientPortalController::class, 'storeCampaign'])->name('client.portal.campaign.store');
        
        // Contact Management
        Route::get('/contacts', [ClientPortalController::class, 'contacts'])->name('client.portal.contacts');
        Route::post('/contacts/store', [ClientPortalController::class, 'storeContact'])->name('client.portal.contacts.store');
        Route::post('/contacts/delete', [ClientPortalController::class, 'deleteContact'])->name('client.portal.contacts.delete');
        Route::post('/contacts/import', [ClientPortalController::class, 'importContacts'])->name('client.portal.contacts.import');
    });

    // Public Portal Routes (Registration)
    Route::get('/register', [ClientPortalController::class, 'showRegister'])->name('client.portal.register');
    Route::post('/register', [ClientPortalController::class, 'submitRegister'])->name('client.portal.register.submit');
});


// Google Authentication Routes
Route::get('auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
use Modules\Pakets\Models\Paket;

// Route::get('/login', function () {
//     return view('login');
// })->name('login');

// Product Inquiry Redirect (Public)
// Route::get('/inquiry/{slug}', [\App\Http\Controllers\MarketplaceController::class, 'productInquiry'])->name('product.inquiry');

// Extension Download Route
Route::get('/download-extension', function () {
    $path = public_path('start-posting.zip');
    if (file_exists($path)) {
        return response()->download($path, 'aiwhat-autopost.zip');
    }
    // Fallback
    $pathRoot = base_path('aiwhat-extension.zip');
    if (file_exists($pathRoot)) {
        return response()->download($pathRoot, 'aiwhat-autopost.zip');
    }
    abort(404, 'File not found');
});

// Social Media Automation Routes
Route::middleware(['auth'])->prefix('social-media-panel')->name('sm_panel.')->group(function () {
    Route::get('/', [\App\Http\Controllers\SocialMediaController::class, 'index'])->name('index');
    Route::get('/dashboard', [\App\Http\Controllers\SocialMediaController::class, 'index'])->name('dashboard');
    Route::get('/accounts', [\App\Http\Controllers\SocialMediaController::class, 'accounts'])->name('accounts');
    Route::post('/accounts/{id}/toggle', [\App\Http\Controllers\SocialMediaController::class, 'toggleAccount'])->name('accounts.toggle');
    Route::delete('/accounts/{id}', [\App\Http\Controllers\SocialMediaController::class, 'deleteAccount'])->name('accounts.delete');
    
    // OAuth Routes
    Route::get('/auth/facebook', [\App\Http\Controllers\SocialMediaOAuthController::class, 'redirectToFacebook'])->name('connect.facebook');
    Route::get('/auth/facebook/callback', [\App\Http\Controllers\SocialMediaOAuthController::class, 'handleFacebookCallback'])->name('callback.facebook');

    
    Route::get('/auth/linkedin', [\App\Http\Controllers\SocialMediaOAuthController::class, 'redirectToLinkedIn'])->name('connect.linkedin');
    Route::get('/auth/linkedin/callback', [\App\Http\Controllers\SocialMediaOAuthController::class, 'handleLinkedInCallback'])->name('callback.linkedin');

    Route::get('/auth/google', [\App\Http\Controllers\SocialMediaOAuthController::class, 'redirectToGoogle'])->name('connect.google');
    Route::get('/auth/google/callback', [\App\Http\Controllers\SocialMediaOAuthController::class, 'handleGoogleCallback'])->name('callback.google');
    // Telegram Bot Routes
    Route::post('/connect-telegram', [\App\Http\Controllers\SocialMediaController::class, 'connectTelegram'])->name('connect.telegram');
    Route::delete('/disconnect-telegram/{id}', [\App\Http\Controllers\SocialMediaController::class, 'disconnectTelegram'])->name('disconnect.telegram');
    Route::post('/update-telegram-channel/{id}', [\App\Http\Controllers\SocialMediaController::class, 'updateTelegramChannel'])->name('update-telegram-channel');
    Route::post('/duplicate-telegram-channel/{id}', [\App\Http\Controllers\SocialMediaController::class, 'duplicateTelegramAccount'])->name('duplicate-telegram-channel');

    // Admin Settings
    Route::get('/settings', [\App\Http\Controllers\SocialMediaController::class, 'settings'])->name('settings');
    Route::post('/settings', [\App\Http\Controllers\SocialMediaController::class, 'updateSettings'])->name('settings.update');

    Route::get('/posts', [\App\Http\Controllers\SocialMediaController::class, 'posts'])->name('posts');
    Route::get('/posts/create', [\App\Http\Controllers\SocialMediaController::class, 'createPost'])->name('posts.create');
    Route::post('/posts', [\App\Http\Controllers\SocialMediaController::class, 'storePost'])->name('posts.store');
    Route::post('/upload-media', [\App\Http\Controllers\SocialMediaController::class, 'uploadMedia'])->name('upload-media');
    Route::post('/posts/{id}/retry', [\App\Http\Controllers\SocialMediaController::class, 'retryPost'])->name('posts.retry');
    Route::put('/posts/{id}', [\App\Http\Controllers\SocialMediaController::class, 'updatePost'])->name('posts.update');
    Route::delete('/posts/{id}', [\App\Http\Controllers\SocialMediaController::class, 'deletePost'])->name('posts.delete');

    // AI Content Generation Routes
    Route::post('/ai/generate-caption', [\App\Http\Controllers\SocialMediaController::class, 'generateCaption'])->name('ai.generate-caption');
    Route::post('/ai/improve-content', [\App\Http\Controllers\SocialMediaController::class, 'improveContent'])->name('ai.improve-content');
    Route::post('/ai/generate-hashtags', [\App\Http\Controllers\SocialMediaController::class, 'generateHashtags'])->name('ai.generate-hashtags');
    Route::post('/ai/adapt-content', [\App\Http\Controllers\SocialMediaController::class, 'adaptContent'])->name('ai.adapt-content');
    Route::post('/ai/suggest-time', [\App\Http\Controllers\SocialMediaController::class, 'suggestPostingTime'])->name('ai.suggest-time');

    // Content Bank (Bank Konten)
    Route::get('/content-bank', [\App\Http\Controllers\SocialMediaController::class, 'contentBank'])->name('content-bank');
    Route::post('/ai/bulk-generate', [\App\Http\Controllers\SocialMediaController::class, 'bulkGenerateContent'])->name('ai.bulk-generate');
    Route::post('/ai/schedule-bulk', [\App\Http\Controllers\SocialMediaController::class, 'scheduleBulkContent'])->name('ai.schedule-bulk');
    Route::post('/ai/generate-image', [\App\Http\Controllers\SocialMediaController::class, 'generateImage'])->name('ai.generate-image');

    // Advanced Features
    Route::get('/analytics', [\App\Http\Controllers\SocialMediaController::class, 'analytics'])->name('analytics');
    Route::post('/analytics/fetch/{id}', [\App\Http\Controllers\SocialMediaController::class, 'fetchAnalytics'])->name('analytics.fetch');
    
    Route::get('/calendar', [\App\Http\Controllers\SocialMediaController::class, 'calendar'])->name('calendar');
    Route::post('/calendar/reschedule/{id}', [\App\Http\Controllers\SocialMediaController::class, 'reschedulePost'])->name('calendar.reschedule');

    Route::get('/auto-reply', [\App\Http\Controllers\AutoReplyController::class, 'index'])->name('auto-reply');
    Route::post('/auto-reply', [\App\Http\Controllers\AutoReplyController::class, 'store'])->name('auto-reply.store');
    Route::put('/auto-reply/{id}', [\App\Http\Controllers\AutoReplyController::class, 'update'])->name('auto-reply.update');
    Route::delete('/auto-reply/{id}', [\App\Http\Controllers\AutoReplyController::class, 'destroy'])->name('auto-reply.destroy');
    Route::post('/auto-reply/{id}/toggle', [\App\Http\Controllers\AutoReplyController::class, 'toggle'])->name('auto-reply.toggle');
});

Route::middleware(['auth'])->group(function () {
    // Local SEO Routes
    Route::prefix('local-seo')->group(function () {
        Route::get('/profile', [\App\Http\Controllers\LocalSEOController::class, 'profile'])->name('local-seo.profile');
        Route::get('/reviews', [\App\Http\Controllers\LocalSEOController::class, 'reviews'])->name('local-seo.reviews');
        Route::get('/posts', [\App\Http\Controllers\LocalSEOController::class, 'posts'])->name('local-seo.posts');
        Route::post('/posts', [\App\Http\Controllers\LocalSEOController::class, 'createPost'])->name('local-seo.posts.create');
        Route::post('/generate-ai-reply', [\App\Http\Controllers\LocalSEOController::class, 'generateAiReply'])->name('local-seo.generate-ai-reply');
        Route::post('/post-reply', [\App\Http\Controllers\LocalSEOController::class, 'postReply'])->name('local-seo.post-reply');
        Route::get('/audit', [\App\Http\Controllers\LocalSEOController::class, 'audit'])->name('local-seo.audit');
        Route::get('/insights', [\App\Http\Controllers\LocalSEOController::class, 'audit'])->name('local-seo.insights');
    });

    // Marketplace Routes
    // Marketplace Redirects (Migration to app.aiwhat.in)
    Route::prefix('marketplace')->group(function () {
        // Public Catalog Redirect
        Route::get('/catalog/{productId}', function($productId) {
            return redirect("https://app.aiwhat.in/catalog/{$productId}", 301);
        });

        // Protected Marketplace Redirects via SSO
        Route::get('/{any?}', function (Request $request) {
            $path = $request->path(); // e.g., 'marketplace/products'
            return redirect()->route('sso.generate', ['destination' => '/' . $path]);
        })->where('any', '.*');
    });

    // Public Flipbook Viewer
// Route::get('/catalog/{productId}', [\App\Http\Controllers\MarketplaceController::class, 'viewFlipbook'])->name('marketplace.products.flipbook');

    // AI Content Generation Routes
    Route::prefix('api/ai')->group(function () {
        Route::post('/generate-content', [\App\Http\Controllers\AiContentController::class, 'generateContent'])->name('ai.generate.content');
        Route::post('/generate-multi-platform', [\App\Http\Controllers\AiContentController::class, 'generateMultiPlatform'])->name('ai.generate.multiplatform');
        Route::post('/analyze-seo', [\App\Http\Controllers\AiContentController::class, 'analyzeSeo'])->name('ai.analyze.seo');
        Route::post('/optimize-seo', [\App\Http\Controllers\AiContentController::class, 'optimize'])->name('ai.optimize.seo');
    });
});

// Webhook (Public)
Route::match(['get', 'post'], '/webhook/facebook', [\App\Http\Controllers\AutoReplyController::class, 'webhook'])->name('webhook.facebook');

// Meta Cloud API Webhooks
Route::get('/meta/webhook', [\Modules\Whatsapp\Http\Controllers\MetaWebhookController::class, 'verify']);
Route::post('/meta/webhook', [\Modules\Whatsapp\Http\Controllers\MetaWebhookController::class, 'handle']);


Route::get('/', function () {
    return view('master-website');
});

// New Master Ecosystem Landing Page
Route::get('/ecosystem', function () {
    return view('master-website');
})->name('landingpage.ecosystem');

Route::get('/universe', function () {
    return view('master-website');
})->name('landingpage.universe');

// Deep-dive Solution Pages
Route::get('/social-media-automation', function () {
    return view('solutions.social-media');
})->name('solution.social-media');

Route::get('/aiwhat-social-automator', function () {
    return view('solutions.social-automator');
})->name('product.social-automator');

Route::get('/aiwhat-crm', function () {
    return view('solutions.crm');
})->name('solution.crm');

Route::get('/aiwhat-local-seo', function () {
    return view('solutions.local-seo-product');
})->name('product.local-seo');

Route::get('/local-seo-booster', function () {
    return view('solutions.local-seo');
})->name('solution.local-seo');

Route::get('/whatsapp-automation', function () {
    return view('solutions.whatsapp');
})->name('solution.whatsapp');

Route::get('/api-gateway-otp', function () {
    return view('solutions.api-gateway');
})->name('solution.api-gateway');

Route::get('/landing-page-pro', function () {
    return view('solutions.landing-page');
})->name('solution.landing-page');

Route::get('/ai-cs-automator', function () {
    return view('solutions.ai-cs-automator');
})->name('solution.ai-cs-automator');

Route::get('/otp-service', function () {
    return view('solutions.otp-service');
})->name('solution.otp-service');

Route::get('/wa-blast-official', function () {
    return view('solutions.wa-blast');
})->name('solution.wa-blast');

Route::get('/digital-marketing-training', function () {
    return view('solutions.digital-marketing-training');
})->name('solution.digital-marketing-training');

Route::get('/pricing-plans', function () {
    return view('solutions.pricing');
})->name('solution.pricing');

// Registration Gateway
Route::get('/register-path', function () {
    return view('auth.register-gateway');
})->name('register.path');

// Locale Switcher
Route::get('/set-locale/{lang}', function ($lang) {
    if (in_array($lang, ['id', 'en'])) {
        session(['locale' => $lang]);
    }
    return redirect()->back();
})->name('set-locale');

// Blog Routes
Route::get('/blog', [\App\Http\Controllers\BlogController::class, 'publicIndex'])->name('blog.index');

Route::get('/blog-admin', [\App\Http\Controllers\BlogController::class, 'index'])->name('blog.admin')->middleware('auth');

// Specific blog posts
Route::get('/blog/cara-setup-telegram-bot', function () {
    return view('blog-cara-setup-telegram-bot');
});

Route::get('/blog/{slug}', [\App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');




// Legal Routes
Route::get('/kebijakan-privasi', function () {
    return view('legal.privacy-policy');
})->name('legal.privacy');

Route::get('/privacy', function () {
    return redirect()->route('legal.privacy');
});

Route::get('/syarat-dan-ketentuan', function () {
    return view('legal.terms-of-service');
})->name('legal.terms');

Route::get('/kontak', function () {
    return view('contact');
})->name('contact');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');
Route::get('/super-admin/email-broadcast', [DashboardController::class, 'emailBroadcast'])->name('super-admin.email-broadcast')->middleware('auth');
Route::post('/super-admin/email-broadcast/send', [DashboardController::class, 'sendEmailBroadcast'])->name('super-admin.email-broadcast.send')->middleware('auth');
Route::post('/super-admin/email-templates/save', [DashboardController::class, 'saveEmailTemplate'])->name('super-admin.email-templates.save')->middleware('auth');
Route::delete('/super-admin/email-templates/{id}', [DashboardController::class, 'deleteEmailTemplate'])->name('super-admin.email-templates.delete')->middleware('auth');
Route::get('/admin_trial', [DashboardController::class, 'admin_trial'])->name('admin_trial');
Route::get('/reg/{kode}', [DashboardController::class, 'reg']);


// Route::get('/lpx', function () {
//     return view('lp-cgpt-ku');
// });

// Route::get('/lp', function () {
//     return view('lp');
// });
Route::get('/lp', function () {
    return view('test');
});
Route::post('/test', [DashboardController::class, 'test'])->name('test');
// Route::get('/test-upload', function () {
//     Storage::disk('public')->put('imports/test.xlsx', 'Hello, test');
//     return 'Done';
// });
Route::get('/debug-ping', function() {
    return 'pong';
});
// Route::any('/daftar-seminar', [ApiController::class, 'storeSeminar'])->name('store-seminar');
// Topup Routes (Consolidated for reliability)
Route::group(['middleware' => ['web', 'auth']], function () {
    Route::get('/topup', [\Modules\Users\Http\Controllers\TopupController::class, 'index'])->name('topup.index');
    Route::get('/topup/invoice/{orderId}', [\Modules\Users\Http\Controllers\TopupController::class, 'invoice'])->name('topup.invoice');
    Route::post('/topup/process', [\Modules\Users\Http\Controllers\TopupController::class, 'store'])->name('topup.process');
    Route::get('/topup/check/{orderId}', [\Modules\Users\Http\Controllers\TopupController::class, 'checkStatus'])->name('topup.check.status');
    Route::get('/topup/{id}', [\Modules\Users\Http\Controllers\TopupController::class, 'show'])->name('topup.show');
    Route::get('/ai-usage', [\Modules\Users\Http\Controllers\TopupController::class, 'usageLog'])->name('ai.usage');
    Route::get('/billing-history', [\Modules\Users\Http\Controllers\TopupController::class, 'billingHistory'])->name('billing.history');
    Route::post('/purchase-device', [\Modules\Users\Http\Controllers\TopupController::class, 'purchaseDevice'])->name('purchase.device');
    
    // Explicitly Register AiApiKey Route here to ensure it works
    Route::resource('ai-api-key', \Modules\SettingAi\Http\Controllers\AiApiKeyController::class)->names('aiapikey');
});

// Admin: Platform Management
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/platforms', [App\Http\Controllers\Admin\PlatformManagementController::class, 'index'])->name('platforms.index');
    Route::get('/platforms/{id}/edit', [App\Http\Controllers\Admin\PlatformManagementController::class, 'edit'])->name('platforms.edit');
    Route::put('/platforms/{id}', [App\Http\Controllers\Admin\PlatformManagementController::class, 'update'])->name('platforms.update');
    Route::post('/platforms/{id}/toggle', [App\Http\Controllers\Admin\PlatformManagementController::class, 'toggle'])->name('platforms.toggle');

    // Portal Client Management (New)
    Route::get('/portal-clients', [\Modules\Whatsapp\Http\Controllers\AdminPortalController::class, 'clientList'])->name('portal.clients');
    Route::get('/portal-stats', [\Modules\Whatsapp\Http\Controllers\AdminPortalController::class, 'stats'])->name('portal.stats');
    // Template management routes
    Route::resource('templates', App\Http\Controllers\Admin\TemplateController::class);
});

// Platform Workspaces
Route::middleware(['auth'])->group(function () {
    Route::get('/marketplace/platforms/olx', [App\Http\Controllers\PlatformWorkspaceController::class, 'olx'])->name('marketplace.platforms.olx');
    Route::get('/marketplace/platforms/kaskus', [App\Http\Controllers\PlatformWorkspaceController::class, 'kaskus'])->name('marketplace.platforms.kaskus');
    Route::get('/marketplace/platforms/tokopedia', [App\Http\Controllers\PlatformWorkspaceController::class, 'tokopedia'])->name('marketplace.platforms.tokopedia');
});

// SSO Route to new App
Route::get('/sync-blasts', function() {
    $userId = 1;
    $antrianTable = "zu{$userId}_antrians";
    $responseTable = "zu{$userId}_responses";
    
    $antrianCount = \Illuminate\Support\Facades\DB::table($antrianTable)->where('status', 2)->whereNotNull('messageid')->count();
    $responseCount = \Illuminate\Support\Facades\DB::table($responseTable)->count();
    
    return "Antrian: $antrianCount, Response: $responseCount";
});


Route::get('/sso/generate', [\App\Http\Controllers\SSOController::class, 'generate'])->middleware(['auth'])->name('sso.generate');

Route::get('/lp', function () {
    return view('test');
});
Route::post('/test', [DashboardController::class, 'test'])->name('test');

Route::get('/bypass-login-test', function() {
    \Illuminate\Support\Facades\Auth::login(\App\Models\User::first());
    return redirect('/toko-pintar/settings');
});

Route::post('/log-frontend-error', function(\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Log::error('FRONTEND ERROR: ' . json_encode($request->all()));
    return response()->json(['success' => true]);
});

use App\Http\Controllers\DataJelajahController;
use App\Http\Controllers\VisitController;
use App\Http\Controllers\VisitScheduleController;

Route::middleware(['auth', \App\Http\Middleware\DataJelajahDomainCheck::class])->prefix('data-jelajah')->name('data_jelajah.')->group(function () {
    Route::get('/search', [DataJelajahController::class, 'search'])->name('search');
    Route::post('/search/submit', [DataJelajahController::class, 'submitSearch'])->name('search.submit');
    Route::get('/search/enrich-status', [DataJelajahController::class, 'checkEnrichStatus'])->name('search.enrich_status');
    Route::post('/search/enrich-batch', [DataJelajahController::class, 'enrichBatch'])->name('search.enrich_batch');
    
    Route::get('/temp', [DataJelajahController::class, 'temp'])->name('temp');
    Route::get('/temp/list', [DataJelajahController::class, 'listTemp'])->name('temp.list');
    Route::post('/temp/save', [DataJelajahController::class, 'saveSelectedTemp'])->name('temp.save');
    Route::post('/temp/delete', [DataJelajahController::class, 'deleteSelectedTemp'])->name('temp.delete');
    Route::post('/temp/clear', [DataJelajahController::class, 'clearTemp'])->name('temp.clear');
    Route::post('/temp/enrich-phone', [DataJelajahController::class, 'enrichPhone'])->name('temp.enrich_phone');
    
    Route::get('/master', [DataJelajahController::class, 'master'])->name('master');
    Route::get('/master/list', [DataJelajahController::class, 'listMaster'])->name('master.list');
    Route::delete('/master/delete/{id}', [DataJelajahController::class, 'deleteMaster'])->name('master.delete');
    
    Route::get('/bank', [DataJelajahController::class, 'bank'])->name('bank');
    Route::get('/bank/list', [DataJelajahController::class, 'listBank'])->name('bank.list');
    Route::post('/bank/update-note', [DataJelajahController::class, 'updateBankNote'])->name('bank.update_note');
    Route::delete('/bank/delete/{id}', [DataJelajahController::class, 'deleteBank'])->name('bank.delete');
    Route::post('/bank/delete-selected', [DataJelajahController::class, 'deleteSelectedBank'])->name('bank.delete_selected');
    Route::get('/bank/export', [DataJelajahController::class, 'exportBank'])->name('bank.export');
    Route::post('/bank/sync-crm', [DataJelajahController::class, 'syncToCrm'])->name('bank.sync_crm');
    
    Route::get('/map', [DataJelajahController::class, 'mapPage'])->name('map');
    Route::get('/map/data', [DataJelajahController::class, 'mapData'])->name('map.data');
    Route::post('/map/route', [DataJelajahController::class, 'generateRoute'])->name('map.route');
    Route::post('/map/export', [DataJelajahController::class, 'exportMapRoute'])->name('map.export');
    
    Route::get('/settings', [DataJelajahController::class, 'settings'])->name('settings');
    Route::post('/settings/save', [DataJelajahController::class, 'saveSettings'])->name('settings.save');
    
    Route::get('/logs', [DataJelajahController::class, 'logs'])->name('logs');
    Route::get('/logs/list', [DataJelajahController::class, 'listLogs'])->name('logs.list');
    Route::post('/logs/clear', [DataJelajahController::class, 'clearLogs'])->name('logs.clear');
    
    Route::get('/prospect', [DataJelajahController::class, 'prospectPage'])->name('prospect');
    Route::post('/prospect/filter', [DataJelajahController::class, 'filterProspect'])->name('prospect.filter');
    Route::post('/prospect/deep-scan', [DataJelajahController::class, 'deepScanProspect'])->name('prospect.deep_scan');
    
    // Visits
    Route::get('/visits/{user_place_id}', [VisitController::class, 'details'])->name('visits.details');
    Route::post('/visits/check-in', [VisitController::class, 'checkIn'])->name('visits.checkin');
    Route::post('/visits/{id}/update', [VisitController::class, 'updateVisit'])->name('visits.update');
    Route::post('/visits/{id}/photo', [VisitController::class, 'uploadPhoto'])->name('visits.photo');
    Route::post('/visits/{id}/check-out', [VisitController::class, 'checkOut'])->name('visits.checkout');
    
    // Visit Schedules
    Route::post('/visit-schedules', [VisitScheduleController::class, 'store'])->name('visit-schedules.store');
    Route::get('/visit-schedules', [VisitScheduleController::class, 'index'])->name('visit-schedules.index');
    Route::get('/visit-schedules/{id}', [VisitScheduleController::class, 'show'])->name('visit-schedules.show');
    Route::delete('/visit-schedules/{id}', [VisitScheduleController::class, 'destroy'])->name('visit-schedules.destroy');
});
