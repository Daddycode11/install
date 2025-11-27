<?php

namespace App\Providers;

use App\Enums\OrderStatus;
use App\Enums\Roles;
use App\Models\GeneraleSetting;
use App\Models\Order;
use App\Models\User;
use App\Models\Ewallet; // <-- Added
use App\Repositories\LanguageRepository;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(255);

        /*
        |--------------------------------------------------------------------------
        | ADMIN + SHOP DASHBOARD VIEW COMPOSER
        |--------------------------------------------------------------------------
        */
        view()->composer(['layouts.app', 'admin.dashboard', 'shop.dashboard'], function ($view) {

            // general setting
            $generaleSetting = generaleSetting('setting');
            $businessModel = $generaleSetting?->shop_type ?? 'multi';

            $cacheKeyPrefix = request()->is('admin*') ? 'admin_' : 'shop_';
            $shop = null;

            if ($businessModel === 'single' || request()->is('admin*')) {
                $shop = Cache::remember("{$cacheKeyPrefix}shop", 60 * 24, function () {
                    return User::role(Roles::ROOT->value)->whereHas('shop')->first()?->shop;
                });
            } else {
                $shop = generaleSetting('shop');
            }

            // Order counts
            if (request()->is('admin*') && $businessModel != 'single') {

                $allOrders = Cache::remember("{$cacheKeyPrefix}all_orders", 1440, function () {
                    return Order::count();
                });

                foreach (OrderStatus::cases() as $status) {
                    $statusKey = "{$cacheKeyPrefix}status_" . Str::camel($status->value);

                    $statusOrder = Cache::remember($statusKey, 1440, function () use ($status) {
                        return Order::whereOrderStatus($status->value)->count();
                    });

                    $view->with(Str::camel($status->value), $statusOrder);
                }

            } else {

                $allOrders = Cache::remember("{$cacheKeyPrefix}all_orders", 1440, function () use ($shop) {
                    return $shop?->orders()?->count() ?? Order::count();
                });

                foreach (OrderStatus::cases() as $status) {

                    $statusKey = "{$cacheKeyPrefix}status_" . Str::camel($status->value);

                    $statusOrder = Cache::remember($statusKey, 1440, function () use ($shop, $status) {
                        return $shop?->orders()?->whereOrderStatus($status->value)->count();
                    });

                    $view->with(Str::camel($status->value), $statusOrder);
                }
            }

            $view->with('allOrders', $allOrders);
        });


        /*
        |--------------------------------------------------------------------------
        | GLOBAL VIEW COMPOSER (APPLIES TO ALL VIEWS)
        |--------------------------------------------------------------------------
        */
        view()->composer('*', function ($view) {

            // general settings
            $generaleSetting = Cache::remember('generale_setting', 43200, function () {
                return GeneraleSetting::first();
            });

            $businessModel = $generaleSetting?->shop_type ?? 'multi';

            // languages
            $languages = Cache::remember('languages', 1440, function () {
                return LanguageRepository::getAll();
            });

            $rootUser = Cache::remember('rootUser', 43200, function () {
                return User::role(Roles::ROOT->value)->whereHas('shop')->count();
            });

            $seederRun = $rootUser == 0;
            $storageLink = !file_exists(public_path('storage'));

            /*
            |--------------------------------------------------------------------------
            | EWALLET DATA (NEW)
            |--------------------------------------------------------------------------
            | Shared globally:
            |   $totalEwalletBalance
            |   $ewallets
            |--------------------------------------------------------------------------
            */

            $totalEwalletBalance = Cache::remember('totalEwalletBalance', 60, function () {
                return Ewallet::sum('balance');
            });

            $ewallets = Cache::remember('ewallets_list', 60, function () {
                return Ewallet::with('user')->get();
            });

            // Share with all views
            $view->with('languages', $languages);
            $view->with('seederRun', $seederRun);
            $view->with('storageLink', $storageLink);
            $view->with('generaleSetting', $generaleSetting);
            $view->with('businessModel', $businessModel);

            // EWALLET SHARED DATA
            $view->with('totalEwalletBalance', $totalEwalletBalance);
            $view->with('ewallets', $ewallets);
        });

        // pagination
        Paginator::useBootstrapFive();
    }
}
