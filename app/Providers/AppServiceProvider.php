<?php

namespace App\Providers;

use App\Interfaces\Repositories\ClientRepositoryInterface;
use App\Interfaces\Services\ClientServiceInterface;
use App\Repositories\ClientRepository;
use App\Services\ClientService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ClientRepositoryInterface::class, ClientRepository::class);
        $this->app->bind(ClientServiceInterface::class, ClientService::class);
    }

    public function boot(): void
    {
        //
    }
}
