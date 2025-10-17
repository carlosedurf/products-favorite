<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Interfaces\Services\ClientServiceInterface;

class ClientFavoriteProductController extends Controller
{
    public function __construct(private readonly ClientServiceInterface $service) {}

    public function __invoke()
    {
        $result = $this->service->getFavoriteLoggedUser();
        return ProductResource::collection($result);
    }
}
