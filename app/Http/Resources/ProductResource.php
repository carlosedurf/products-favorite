<?php

namespace App\Http\Resources;

use App\Entities\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function __construct(Product $product)
    {
        parent::__construct($product);
        self::$wrap = 'data';
    }

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'title' => $this->resource->title,
            'price' => $this->resource->price,
            'image' => $this->resource->image,
            'review' => $this->resource->review,
        ];
    }
}
