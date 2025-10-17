<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Http\Resources\ErrorResource;
use App\Http\Resources\ProductResource;
use App\Interfaces\Services\ClientServiceInterface;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ClientAddFavoriteProductController extends Controller
{
    public function __construct(private readonly ClientServiceInterface $service) {}

    public function __invoke(int $productId): ProductResource|ErrorResource
    {
        try {
            $product = $this->service->addFavoriteProduct($productId);
            return new ProductResource($product);
        } catch (Throwable $error) {
            return new ErrorResource($error->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
}
