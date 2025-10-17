<?php

namespace App\Repositories;

use App\Interfaces\Repositories\ProductRepositoryInterface;
use App\Models\FavoriteProduct;
use App\Models\User;
use Illuminate\Support\Collection;

class ProductRepository implements ProductRepositoryInterface
{
    public function getProductById(int $productId): ?FavoriteProduct
    {
        return FavoriteProduct::query()->where('product_id', $productId)->first();
    }

    public function getFavoriteProductByUser(User $user): Collection
    {
        return $user->favorite()->get();
    }
}
