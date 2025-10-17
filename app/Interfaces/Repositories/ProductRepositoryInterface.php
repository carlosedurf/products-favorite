<?php

namespace App\Interfaces\Repositories;

use App\Models\FavoriteProduct;

interface ProductRepositoryInterface
{
    public function getProductById(int $productId): ?FavoriteProduct;
}
