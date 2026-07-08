<?php

namespace Modules\Inventory\Providers;

use Illuminate\Support\ServiceProvider;
use Nwidart\Modules\Traits\PathNamespace;
use Modules\Inventory\Providers\RouteServiceProvider;

class InventoryServiceProvider extends ServiceProvider
{
    use PathNamespace;

    protected string $name = 'Inventory';
    protected string $nameLower = 'inventory';

    public function boot(): void
    {
        $this->registerViews();
        $this->loadMigrationsFrom(base_path('Modules/Inventory/database/migrations'));
        
        \Modules\Inventory\Models\InventoryProduct::observe(\Modules\Inventory\Observers\InventoryProductObserver::class);
    }

    public function register(): void
    {
        $this->app->register(RouteServiceProvider::class);
    }

    public function registerViews(): void
    {
        $sourcePath = base_path('Modules/Inventory/resources/views');
        $this->loadViewsFrom([$sourcePath], $this->nameLower);
    }
}
