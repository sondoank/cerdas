<?php

namespace App\Providers;

use App\Models\Antrian;
use App\Models\Chat;
use App\Observers\AntrianObserver;
use App\Observers\ChatObserver;
use App\Observers\ChatsObserver;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Auth\Events\Login;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register Platform Profile System services
        $this->app->singleton(\App\Services\ContentAdapterService::class, function ($app) {
            return new \App\Services\ContentAdapterService(
                $app->make(\App\Services\AiContentService::class)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Antrian::observe(AntrianObserver::class);
        Chat::observe(ChatsObserver::class);

        Event::listen(function (Login $event) {
            $event->user->update([
                'last_login_at' => now(),
            ]);
        });
    }
}
