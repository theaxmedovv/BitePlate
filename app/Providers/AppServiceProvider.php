<?php

namespace App\Providers;

use App\Patterns\Command\KitchenQueue;
use App\Patterns\Facade\BillingFacade;
use App\Services\OrderService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(KitchenQueue::class);
        $this->app->singleton(BillingFacade::class);
        $this->app->bind(OrderService::class, fn($app) => new OrderService($app->make(KitchenQueue::class)));
    }

    public function boot(): void {}
}
