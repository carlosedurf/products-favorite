<?php

namespace App\Http\Controllers\Products;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Interfaces\Adapters\ProductAdapterInterface;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductListController extends Controller
{
    public function __construct(private readonly ProductAdapterInterface $productAdapter)
    {
    }

    public function __invoke(): AnonymousResourceCollection
    {
        $result = $this->productAdapter->listAll();
        return ProductResource::collection($result);
    }
}
