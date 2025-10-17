<?php

namespace App\Providers;

use App\Adapters\ClientProductCacheAdapter;
use App\Adapters\ProductAdapter;
use App\Interfaces\Adapters\ClientProductCacheAdapterInterface;
use App\Interfaces\Adapters\ProductAdapterInterface;
use App\Interfaces\Repositories\ClientRepositoryInterface;
use App\Interfaces\Repositories\ProductRepositoryInterface;
use App\Interfaces\Services\ClientServiceInterface;
use App\Interfaces\Services\LoginServiceInterface;
use App\Repositories\ClientRepository;
use App\Repositories\ProductRepository;
use App\Services\ClientService;
use App\Services\LoginService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ClientRepositoryInterface::class, ClientRepository::class);
        $this->app->bind(ClientServiceInterface::class, ClientService::class);
        $this->app->bind(LoginServiceInterface::class, LoginService::class);
        $this->app->bind(ProductAdapterInterface::class, ProductAdapter::class);
        $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
        $this->app->bind(ClientProductCacheAdapterInterface::class, ClientProductCacheAdapter::class);
    }

    public function boot(): void {}
}
