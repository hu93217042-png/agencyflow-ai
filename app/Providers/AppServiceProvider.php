<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(\App\Services\AiService::class);
        $this->app->bind(\App\Services\InvoiceService::class);
        $this->app->bind(\App\Services\ProjectService::class);
        $this->app->bind(\App\Services\NotificationService::class);
        $this->app->bind(\App\Services\StripeService::class);
        $this->app->bind(\App\Services\DashboardService::class);
    }

    public function boot(): void
    {
        if (app()->environment('production')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }
    }
}
