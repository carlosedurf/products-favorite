<?php

namespace App\Interfaces\Repositories;

use App\Models\FavoriteProduct;
use App\Models\User;
use Illuminate\Support\Collection;

interface ProductRepositoryInterface
{
    public function getProductById(User $user, int $productId): ?FavoriteProduct;

    public function getFavoriteProductByUser(User $user): Collection;
}
