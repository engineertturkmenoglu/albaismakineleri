<?php

namespace App\Providers;

use App\Models\Category;
use App\Services\Cart;
use App\Support\Site;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Cart::class);
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        View::composer('*', function ($view) {
            $cart = app(Cart::class);
            $view->with('cartCount', $cart->count());
            $view->with('cartSummary', $cart->summary());
            $view->with('shoppingEnabled', Site::shoppingEnabled());

            $view->with('menuCategories', Category::query()
                ->where('is_active', true)
                ->roots()
                ->with(['children' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get());
        });
    }
}
