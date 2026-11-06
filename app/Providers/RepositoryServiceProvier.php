<?php

namespace App\Providers;

use App\Repositories\ProductVariationRepository;
use App\Repositories\ProductVariationRepositoryEloquent;
use App\Repositories\SystemIssueRepository;
use App\Repositories\SystemIssueRepositoryEloquent;
use App\Repositories\WalletManagementRepository;
use App\Repositories\WalletManagementRepositoryEloquent;
use Illuminate\Support\ServiceProvider;
use Prettus\Repository\Eloquent\BaseRepository;

class RepositoryServiceProvier extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(SystemIssueRepository::class, SystemIssueRepositoryEloquent::class);
        $this->app->bind(ProductVariationRepository::class, ProductVariationRepositoryEloquent::class);
        $this->app->bind(WalletManagementRepository::class, WalletManagementRepositoryEloquent::class);
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
