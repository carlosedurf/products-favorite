<?php

namespace App\Repositories;

use App\Interfaces\Repositories\ProductRepositoryInterface;
use App\Models\FavoriteProduct;

class ProductRepository implements ProductRepositoryInterface
{
    public function getProductById(int $productId): ?FavoriteProduct
    {
        return FavoriteProduct::query()->where('product_id', $productId)->first();
    }
}
