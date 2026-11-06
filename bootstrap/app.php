<?php

/*
|--------------------------------------------------------------------------
| Create The Application
|--------------------------------------------------------------------------
|
| The first thing we will do is create a new Laravel application instance
| which serves as the "glue" for all the components of Laravel, and is
| the IoC container for the system binding all of the various parts.
|
*/

$app = new Illuminate\Foundation\Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

/*
|--------------------------------------------------------------------------
| Bind Important Interfaces
|--------------------------------------------------------------------------
|
| Next, we need to bind some important interfaces into the container so
| we will be able to resolve them when needed. The kernels serve the
| incoming requests to this application from both the web and CLI.
|
*/
$app->register(\Baum\BaumServiceProvider::class);

$app->singleton(
    Illuminate\Contracts\Http\Kernel::class,
    App\Http\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Console\Kernel::class,
    App\Console\Kernel::class
);

$app->singleton(
    Illuminate\Contracts\Debug\ExceptionHandler::class,
    App\Exceptions\Handler::class
);





/*
|--------------------------------------------------------------------------
| Return The Application
|--------------------------------------------------------------------------
|
| This script returns the application instance. The instance is given to
| the calling script so we can separate the building of the instances
| from the actual running of the application and sending responses.
|
*/

$app->bind(
    \App\Repositories\SiteOptionRepository::class,
    \App\Repositories\SiteOptionRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\UserRepository::class,
    \App\Repositories\UserRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\RankRepository::class,
    \App\Repositories\RankRepositoryEloquent::class
);


$app->bind(
    \App\Repositories\RoleRepository::class,
    \App\Repositories\RoleRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\PermissionRepository::class,
    \App\Repositories\PermissionRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\UserNodeRepository::class,
    \App\Repositories\UserNodeRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\FwUserNodeRepository::class,
    \App\Repositories\FwUserNodeRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\NodeBvHistoryRepository::class,
    \App\Repositories\NodeBvHistoryRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\TransactionTypeRepository::class,
    \App\Repositories\TransactionTypeRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\TransactionRepository::class,
    \App\Repositories\TransactionRepositoryEloquent::class
);



$app->bind(
    \App\Repositories\InstallmentRepository::class,
    \App\Repositories\InstallmentRepositoryEloquent::class
);


$app->bind(
    \App\Repositories\CategoryRepository::class,
    \App\Repositories\CategoryRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\ProductRepository::class,
    \App\Repositories\ProductRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\ProductVariationRepository::class,
    \App\Repositories\ProductVariationRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\ShopRepository::class,
    \App\Repositories\ShopRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\OrderRepository::class,
    \App\Repositories\OrderRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\OrderItemRepository::class,
    \App\Repositories\OrderItemRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\PromoRepository::class,
    \App\Repositories\PromoRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\VigorMemberRepository::class,
    \App\Repositories\VigorMemberRepositoryEloquent::class
);

$app->bind(
    \App\Repositories\BonusRepository::class,
    \App\Repositories\BonusRepositoryEloquent::class
);

# My Models
$app->bind(
    App\Models\Promo\Promo::class,
    \App\Contracts\PromoContract::class
);

# CMS
$app->bind(
    \App\Contracts\Cms\CustomerRepository::class,
    \App\Repositories\Cms\CustomerRepository::class
);

$app->bind(
    \App\Contracts\Cms\Contacts\ContactRepository::class,
    \App\Repositories\Cms\Contacts\ContactRepository::class
);


return $app;
