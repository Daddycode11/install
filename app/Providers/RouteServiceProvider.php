<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/home';

    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(
                $request->user()?->id ?: $request->ip()
            );
        });

        $this->routes(function () {

            /** -------------------------
             * API ROUTES
             * -------------------------*/
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            /** Rider API */
            Route::middleware('api')
                ->prefix('api/rider')
                ->group(base_path('routes/rider.php'));

            /** Seller API */
            Route::middleware('api')
                ->prefix('api/seller')
                ->group(base_path('routes/seller.php'));

            /** -------------------------
             * WEB ROUTES (Shop + Admin + Main Web)
             * -------------------------*/

            // SHOP
            Route::middleware(['web', 'check_root_user'])
                ->prefix('shop')
                ->group(base_path('routes/shop.php'));
         // ADMIN
            Route::middleware(['web', 'check_root_user'])
                ->prefix('admin')
                ->group(base_path('routes/admin.php'));

            // WEB
            Route::middleware(['web', 'check_root_user'])
                ->group(base_path('routes/web.php'));
        });
    }
}
