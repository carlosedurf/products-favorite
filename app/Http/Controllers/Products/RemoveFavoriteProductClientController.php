<?php

namespace App\Http\Controllers\Products;

use App\Http\Controllers\Controller;
use App\Interfaces\Services\ClientServiceInterface;

class RemoveFavoriteProductClientController extends Controller
{
    public function __construct(private readonly ClientServiceInterface $service)
    {
    }

    public function __invoke(int $productId)
    {
        $this->service->removeFavoriteProductByLoggedUser($productId);
        return response()->noContent();
    }
}
