<?php

namespace App\Http\Controllers\Products;

use App\Http\Controllers\Controller;
use App\Models\FavoriteProduct;

class RemoveFavoriteProductClientController extends Controller
{
    public function __invoke(int $productId)
    {
        $user = auth()->user();
        $favoriteProduct = $user->favorite()->where('product_id', $productId)->firstOrFail();
        $favoriteProduct->delete();
        return response()->noContent();
    }
}
