<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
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
                $user = Auth::user();
                $wishlistIds = $user instanceof User && ! $user->is_admin
                    ? $user->wishlistProducts()->pluck('products.id')->all()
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

        View::composer('layouts.customer', function ($view): void {
            $request = request();
            $unreadNotificationCount = $request->attributes->get('zyvora_unread_notifications');

            if ($unreadNotificationCount === null) {
                $user = Auth::user();
                $unreadNotificationCount = $user instanceof User && ! $user->is_admin
                    ? $user->customerNotifications()->whereNull('read_at')->count()
                    : 0;

                $request->attributes->set('zyvora_unread_notifications', $unreadNotificationCount);
            }

            $view->with([
                'unreadNotificationCount' => $unreadNotificationCount,
            ]);
        });
    }
}
