<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        Paginator::useBootstrapFive();

        View::composer(['partials.header', 'components.product-card'], function ($view): void {
            $request = request();
            $wishlistData = $request->attributes->get('zyvora_wishlist_data');

            if ($wishlistData === null) {
                $wishlistIds = auth()->check() && ! auth()->user()->is_admin
                    ? auth()->user()->wishlistProducts()->pluck('products.id')->all()
                    : [];

                $wishlistData = [
                    'ids' => $wishlistIds,
                    'count' => count($wishlistIds),
                ];

                $request->attributes->set('zyvora_wishlist_data', $wishlistData);
            }

            $view->with([
                'wishlistProductIds' => $wishlistData['ids'],
                'wishlistCount' => $wishlistData['count'],
            ]);
        });
    }
}
