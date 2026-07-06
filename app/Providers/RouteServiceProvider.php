<?php
namespace App\Providers;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;
class RouteServiceProvider extends ServiceProvider {
    public const HOME='/dashboard';
    public function boot(): void {
        $this->configureRateLimiting();
        $this->routes(function() {
            Route::middleware('api')->prefix('api')->group(base_path('routes/api.php'));
            Route::middleware('web')->group(base_path('routes/web.php'));
        });
    }
    protected function configureRateLimiting(): void {
        \Illuminate\Support\Facades\RateLimiter::for('api',fn(\Illuminate\Http\Request $r)=>\Illuminate\Cache\RateLimiting\Limit::perMinute(120)->by($r->user()?->id??$r->ip()));
        \Illuminate\Support\Facades\RateLimiter::for('ai',fn(\Illuminate\Http\Request $r)=>\Illuminate\Cache\RateLimiting\Limit::perMinute(10)->by($r->user()?->id??$r->ip()));
    }
}
