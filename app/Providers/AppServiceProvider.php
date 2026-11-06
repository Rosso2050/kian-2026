<?php

namespace App\Providers;

use App\Services\ProductPromotionService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer(['site.products.show', 'site.products.category'], function ($view) {
            $view->with('productPromotion', app(ProductPromotionService::class)->promotionContext());
        });
    }
}
